<?php

namespace App\Http\Controllers;

use App\Models\FarmerConversation;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FarmerMessageController extends Controller
{
    /**
     * Display the authenticated farmer's conversations.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $this->ensureActiveFarmer($user);

        $conversations = FarmerConversation::query()
            ->where(function ($query) use ($user) {
                $query->where('first_farmer_id', $user->id)
                    ->orWhere('second_farmer_id', $user->id);
            })
            ->with([
                'firstFarmer.farmerProfile',
                'secondFarmer.farmerProfile',
                'latestMessage.sender',
            ])
            ->withCount([
                'messages as unread_count' => function ($query) use ($user) {
                    $query->whereNull('read_at')
                        ->where('sender_id', '!=', $user->id);
                },
            ])
            ->withMax('messages', 'created_at')
            ->orderByDesc('messages_max_created_at')
            ->paginate(15);

        return view('messages.index', compact('conversations'));
    }

    /**
     * Start a conversation or open an existing one.
     */
    public function startConversation(
        Request $request,
        User $farmer
    ): RedirectResponse {
        $viewer = $request->user();

        $this->ensureActiveFarmer($viewer);

        abort_if($viewer->id === $farmer->id, 403);

        $farmer->loadMissing('farmerProfile');

        abort_unless(
            $farmer->isFarmer() &&
            $farmer->is_active &&
            $farmer->farmerProfile?->is_public,
            404
        );

        // Normalize the pair so both farmers share one conversation.
        $firstFarmerId = min($viewer->id, $farmer->id);
        $secondFarmerId = max($viewer->id, $farmer->id);

        $conversation = FarmerConversation::firstOrCreate([
            'first_farmer_id' => $firstFarmerId,
            'second_farmer_id' => $secondFarmerId,
        ]);

        return redirect()
            ->route('messages.show', $conversation);
    }

    /**
     * Display a conversation.
     */
    public function show(
        Request $request,
        FarmerConversation $conversation
    ): View {
        $viewer = $request->user();

        $this->ensureActiveFarmer($viewer);
        $this->ensureParticipant($viewer, $conversation);

        $conversation->load([
            'firstFarmer.farmerProfile',
            'secondFarmer.farmerProfile',
        ]);

        $otherFarmer = $this->getOtherFarmer($viewer, $conversation);

        $messages = $conversation->messages()
            ->with('sender')
            ->latest()
            ->take(100)
            ->get()
            ->reverse()
            ->values();

        // Mark incoming messages as read when the conversation is opened.
        $conversation->messages()
            ->where('sender_id', '!=', $viewer->id)
            ->whereNull('read_at')
            ->update([
                'read_at' => now(),
            ]);

        return view('messages.show', compact(
            'conversation',
            'otherFarmer',
            'messages'
        ));
    }

    /**
     * Send a message in a conversation.
     */
    public function store(
        Request $request,
        FarmerConversation $conversation
    ): RedirectResponse {
        $viewer = $request->user();

        $this->ensureActiveFarmer($viewer);
        $this->ensureParticipant($viewer, $conversation);

        $otherFarmer = $this->getOtherFarmer($viewer, $conversation);

        abort_unless(
            $otherFarmer->isFarmer() && $otherFarmer->is_active,
            404
        );

        $validated = $request->validate([
            'body' => [
                'required',
                'string',
                'max:5000',
            ],
        ]);

        $conversation->messages()->create([
            'sender_id' => $viewer->id,
            'body' => trim($validated['body']),
        ]);

        return redirect()
            ->route('messages.show', $conversation)
            ->with('success', 'Your message has been sent.');
    }

    /**
     * Ensure the current account is an active farmer.
     */
    private function ensureActiveFarmer(User $user): void
    {
        abort_unless(
            $user->isFarmer() && $user->is_active,
            403
        );
    }

    /**
     * Ensure the farmer is one of the conversation participants.
     */
    private function ensureParticipant(
        User $user,
        FarmerConversation $conversation
    ): void {
        abort_unless(
            $conversation->first_farmer_id === $user->id ||
            $conversation->second_farmer_id === $user->id,
            404
        );
    }

    /**
     * Return the other participant.
     */
    private function getOtherFarmer(
        User $viewer,
        FarmerConversation $conversation
    ): User {
        return $conversation->first_farmer_id === $viewer->id
            ? $conversation->secondFarmer
            : $conversation->firstFarmer;
    }
}