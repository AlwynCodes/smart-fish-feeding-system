
<x-app-layout>
    <div style="max-width: 900px; margin: 0 auto; padding: 30px 24px;">

        <div style="margin-bottom: 25px;">
            <a href="{{ route('admin.users.index') }}"
               style="color: #2563eb; text-decoration: none; font-size: 14px;">
                ← Back to User Management
            </a>

            <h1 style="font-size: 26px; font-weight: 700; color: #111827; margin-top: 12px;">
                Edit User Account
            </h1>

            <p style="color: #6b7280; margin-top: 5px;">
                Update account information, role, password, and status.
            </p>
        </div>

        <div style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 28px;">

            <div style="background: #f9fafb; padding: 15px; border-radius: 8px; margin-bottom: 24px;">
                <p style="font-size: 13px; color: #6b7280;">Editing account</p>
                <p style="font-weight: 700; color: #111827;">
                    {{ $user->name }}
                </p>
                <p style="font-size: 13px; color: #6b7280;">
                    User ID: #{{ $user->id }}
                </p>
            </div>

            <form method="POST" action="{{ route('admin.users.update', $user) }}">
                @csrf
                @method('PUT')

                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 8px;">
                        Full Name
                    </label>

                    <input type="text" name="name"
                           value="{{ old('name', $user->name) }}" required
                           style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 7px;">

                    @error('name')
                        <p style="color: #dc2626; font-size: 13px; margin-top: 5px;">{{ $message }}</p>
                    @enderror
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 8px;">
                        Email Address
                    </label>

                    <input type="email" name="email"
                           value="{{ old('email', $user->email) }}" required
                           style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 7px;">

                    @error('email')
                        <p style="color: #dc2626; font-size: 13px; margin-top: 5px;">{{ $message }}</p>
                    @enderror
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 18px;">

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; font-weight: 600; margin-bottom: 8px;">
                            New Password
                        </label>

                        <input type="password" name="password"
                               placeholder="Leave blank to keep current password"
                               style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 7px;">

                        @error('password')
                            <p style="color: #dc2626; font-size: 13px; margin-top: 5px;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; font-weight: 600; margin-bottom: 8px;">
                            Confirm New Password
                        </label>

                        <input type="password" name="password_confirmation"
                               placeholder="Re-enter new password"
                               style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 7px;">
                    </div>

                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 8px;">
                        Account Role
                    </label>

                    <select name="role" required
                            style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 7px;">
                        <option value="farmer" @selected(old('role', $user->role) === 'farmer')>
                            Farmer
                        </option>
                        <option value="admin" @selected(old('role', $user->role) === 'admin')>
                            Administrator
                        </option>
                    </select>

                    @error('role')
                        <p style="color: #dc2626; font-size: 13px; margin-top: 5px;">{{ $message }}</p>
                    @enderror
                </div>

                <div style="margin-bottom: 25px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 8px;">
                        Account Status
                    </label>

                    <select name="is_active" required
                            style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 7px;">
                        <option value="1" @selected(old('is_active', (string) (int) $user->is_active) === '1')>
                            Active
                        </option>
                        <option value="0" @selected(old('is_active', (string) (int) $user->is_active) === '0')>
                            Inactive
                        </option>
                    </select>

                    @error('is_active')
                        <p style="color: #dc2626; font-size: 13px; margin-top: 5px;">{{ $message }}</p>
                    @enderror
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 12px; border-top: 1px solid #e5e7eb; padding-top: 20px;">

                    <a href="{{ route('admin.users.index') }}"
                       style="padding: 12px 20px; background: #e5e7eb; color: #374151; border-radius: 7px; text-decoration: none; font-weight: 600;">
                        Cancel
                    </a>

                    <button type="submit"
                            style="padding: 12px 22px; background: #15803d; color: white; border: none; border-radius: 7px; font-weight: 600; cursor: pointer;">
                        Save Changes
                    </button>

                </div>

            </form>
        </div>
    </div>
</x-app-layout>
