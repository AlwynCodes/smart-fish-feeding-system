<?php

namespace App\Http\Controllers;

use App\Models\FarmerConversation;
use App\Models\FarmerMessage;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FarmerMessageController extends Controller
{
    /**
     * Display the authenticated farmer's full conversations inbox.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $this->ensureActiveFarmer($user);

        $conversations = $this->conversationQuery($user)
            ->paginate(15);

        return view('messages.index', compact('conversations'));
    }

    /**
     * Return recent conversations for the floating messenger.
     */
    public function widgetIndex(Request $request): JsonResponse
    {
        $user = $request->user();

        $this->ensureActiveFarmer($user);

        $conversations = $this->conversationQuery($user)
            ->limit(30)
            ->get();

        $items = $conversations->map(function ($conversation) use ($user) {
            $otherFarmer = $this->getOtherFarmer($user, $conversation);
            $profile = $otherFarmer->farmerProfile;
            $latestMessage = $conversation->latestMessage;

            $displayName = $profile?->display_name ?: $otherFarmer->name;

            return [
                'id' => $conversation->id,
                'name' => $displayName,
                'farm_name' => $profile?->farm_name ?: 'Aquaculture Farmer',
                'initial' => mb_strtoupper(mb_substr($displayName, 0, 1)),
                'avatar_url' => $profile?->profile_photo_path
                    ? asset('storage/' . $profile->profile_photo_path)
                    : null,
                'profile_url' => $profile?->is_public
                    ? route('farmers.show', $otherFarmer)
                    : null,
                'last_message' => $latestMessage?->body,
                'last_message_by_me' => $latestMessage
                    ? $latestMessage->sender_id === $user->id
                    : false,
                'last_message_at' => $latestMessage
                    ? $latestMessage->created_at->diffForHumans()
                    : null,
                'unread_count' => (int) $conversation->unread_count,
            ];
        });

        return response()->json([
            'conversations' => $items,
            'unread_count' => $this->unreadCount($user),
        ]);
    }

    /**
     * Start a conversation or open an existing one.
     */
    public function startConversation(
        Request $request,
        User $farmer
    ): RedirectResponse|JsonResponse {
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

        // Normalize the participant pair to avoid duplicate conversations.
        $firstFarmerId = min($viewer->id, $farmer->id);
        $secondFarmerId = max($viewer->id, $farmer->id);

        $conversation = FarmerConversation::firstOrCreate([
            'first_farmer_id' => $firstFarmerId,
            'second_farmer_id' => $secondFarmerId,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'conversation_id' => $conversation->id,
                'conversation_url' => route('messages.show', $conversation),
            ]);
        }

        return redirect()->route('messages.show', $conversation);
    }

    /**
     * Display a full-page conversation.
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
            ->latest('id')
            ->take(100)
            ->get()
            ->reverse()
            ->values();

        $conversation->messages()
            ->where('sender_id', '!=', $viewer->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return view('messages.show', compact(
            'conversation',
            'otherFarmer',
            'messages'
        ));
    }

    /**
     * Load a conversation and mark incoming messages as read
     * for the floating messenger.
     */
    public function widgetShow(
        Request $request,
        FarmerConversation $conversation
    ): JsonResponse {
        $viewer = $request->user();

        $this->ensureActiveFarmer($viewer);
        $this->ensureParticipant($viewer, $conversation);

        $conversation->load([
            'firstFarmer.farmerProfile',
            'secondFarmer.farmerProfile',
        ]);

        $otherFarmer = $this->getOtherFarmer($viewer, $conversation);

        abort_unless(
            $otherFarmer->isFarmer() && $otherFarmer->is_active,
            404
        );

        // Mark received messages as read.
        $conversation->messages()
            ->where('sender_id', '!=', $viewer->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $messages = $conversation->messages()
            ->with('sender')
            ->latest('id')
            ->take(60)
            ->get()
            ->reverse()
            ->values();

        $profile = $otherFarmer->farmerProfile;
        $displayName = $profile?->display_name ?: $otherFarmer->name;

        return response()->json([
            'conversation' => [
                'id' => $conversation->id,
                'name' => $displayName,
                'farm_name' => $profile?->farm_name ?: 'Aquaculture Farmer',
                'initial' => mb_strtoupper(mb_substr($displayName, 0, 1)),
                'avatar_url' => $profile?->profile_photo_path
                    ? asset('storage/' . $profile->profile_photo_path)
                    : null,
                'profile_url' => $profile?->is_public
                    ? route('farmers.show', $otherFarmer)
                    : null,
            ],

            'messages' => $messages->map(function ($message) use ($viewer) {
                return [
                    'id' => $message->id,
                    'sender_id' => $message->sender_id,
                    'is_mine' => $message->sender_id === $viewer->id,
                    'body' => $message->body,
                    'created_at_label' => $message->created_at->format('M j, g:i A'),
                ];
            }),

            'unread_count' => $this->unreadCount($viewer),
        ]);
    }

    /**
     * Send a message from either the full page or floating messenger.
     */
    public function store(
        Request $request,
        FarmerConversation $conversation
    ): RedirectResponse|JsonResponse {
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

        $message = $conversation->messages()->create([
            'sender_id' => $viewer->id,
            'body' => trim($validated['body']),
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => [
                    'id' => $message->id,
                    'sender_id' => $message->sender_id,
                    'is_mine' => true,
                    'body' => $message->body,
                    'created_at_label' => $message->created_at->format('M j, g:i A'),
                ],
            ]);
        }

        return redirect()
            ->route('messages.show', $conversation)
            ->with('success', 'Your message has been sent.');
    }

    /**
     * Build the shared conversation query.
     */
    private function conversationQuery(User $user)
    {
        return FarmerConversation::query()
            ->where(function ($query) use ($user) {
                $query->where('first_farmer_id', $user->id)
                    ->orWhere('second_farmer_id', $user->id);
            })
            ->whereHas('firstFarmer', function ($query) {
                $query->where('role', 'farmer')
                    ->where('is_active', true);
            })
            ->whereHas('secondFarmer', function ($query) {
                $query->where('role', 'farmer')
                    ->where('is_active', true);
            })
            ->with([
                'firstFarmer.farmerProfile',
                'secondFarmer.farmerProfile',
                'latestMessage',
            ])
            ->withCount([
                'messages as unread_count' => function ($query) use ($user) {
                    $query->whereNull('read_at')
                        ->where('sender_id', '!=', $user->id);
                },
            ])
            ->withMax('messages', 'created_at')
            ->orderByDesc('messages_max_created_at')
            ->orderByDesc('id');
    }

    /**
     * Count unread messages in the farmer's own conversations.
     */
    private function unreadCount(User $user): int
    {
        return FarmerMessage::query()
            ->whereNull('read_at')
            ->where('sender_id', '!=', $user->id)
            ->whereHas('conversation', function ($query) use ($user) {
                $query->where(function ($participantQuery) use ($user) {
                    $participantQuery
                        ->where('first_farmer_id', $user->id)
                        ->orWhere('second_farmer_id', $user->id);
                });
            })
            ->count();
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
     * Ensure the current farmer belongs to this conversation.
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
     * Get the other participant in a conversation.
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