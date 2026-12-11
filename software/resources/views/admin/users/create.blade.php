
<x-app-layout>
    <div style="max-width: 900px; margin: 0 auto; padding: 30px 24px;">

        <div style="margin-bottom: 25px;">
            <a href="{{ route('admin.users.index') }}"
               style="color: #2563eb; text-decoration: none; font-size: 14px;">
                ← Back to User Management
            </a>

            <h1 style="font-size: 26px; font-weight: 700; color: #111827; margin-top: 12px;">
                Add New User
            </h1>

            <p style="color: #6b7280; margin-top: 5px;">
                Create a new administrator or farmer account.
            </p>
        </div>

        <div style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 28px;">

            <form method="POST" action="{{ route('admin.users.store') }}">
                @csrf

                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 8px;">
                        Full Name
                    </label>

                    <input type="text" name="name" value="{{ old('name') }}"
                           placeholder="Enter full name" required
                           style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 7px;">

                    @error('name')
                        <p style="color: #dc2626; font-size: 13px; margin-top: 5px;">{{ $message }}</p>
                    @enderror
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 8px;">
                        Email Address
                    </label>

                    <input type="email" name="email" value="{{ old('email') }}"
                           placeholder="Enter email address" required
                           style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 7px;">

                    @error('email')
                        <p style="color: #dc2626; font-size: 13px; margin-top: 5px;">{{ $message }}</p>
                    @enderror
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 18px;">

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; font-weight: 600; margin-bottom: 8px;">
                            Password
                        </label>

                        <input type="password" name="password" required
                               placeholder="Minimum 8 characters"
                               style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 7px;">

                        @error('password')
                            <p style="color: #dc2626; font-size: 13px; margin-top: 5px;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; font-weight: 600; margin-bottom: 8px;">
                            Confirm Password
                        </label>

                        <input type="password" name="password_confirmation" required
                               placeholder="Re-enter password"
                               style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 7px;">
                    </div>

                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 8px;">
                        Account Role
                    </label>

                    <select name="role" required
                            style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 7px;">
                        <option value="user" @selected(old('role', 'user') === 'user')>
                            User
                        </option>
                        <option value="admin" @selected(old('role') === 'admin')>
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
                        <option value="1" @selected(old('is_active', '1') == '1')>Active</option>
                        <option value="0" @selected(old('is_active') == '0')>Inactive</option>
                    </select>

                    @error('is_active')
                        <p style="color: #dc2626; font-size: 13px; margin-top: 5px;">{{ $message }}</p>
                    @enderror
                </div>

                <div style="margin-bottom: 20px; padding: 16px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px;">
                    <div style="font-weight: 600; margin-bottom: 4px; color: #0f172a;">
                        Mobile App &amp; Feeder Connection (Optional)
                    </div>
                    <p style="font-size: 13px; color: #64748b; margin-bottom: 12px;">
                        This account works on both the website and the FeedSense Mobile App (APK). Optionally pre-assign a registered ESP32 feeder below, or let the user pair it in the app.
                    </p>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 12px;">
                        <div>
                            <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px;">Assign Feeder (MAC / Device ID)</label>
                            <select name="feeder_id" style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 7px;">
                                <option value="">None (User will pair in App)</option>
                                @foreach ($feeders ?? [] as $feeder)
                                    <option value="{{ $feeder->id }}" @selected(old('feeder_id') == $feeder->id)>
                                        {{ $feeder->name }} ({{ $feeder->device_id }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px;">Pond Name (Optional)</label>
                            <input type="text" name="pond_name" value="{{ old('pond_name') }}" placeholder="e.g., Tilapia Pond 1"
                                   style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 7px;">
                        </div>
                    </div>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 12px; border-top: 1px solid #e5e7eb; padding-top: 20px;">

                    <a href="{{ route('admin.users.index') }}"
                       style="padding: 12px 20px; background: #e5e7eb; color: #374151; border-radius: 7px; text-decoration: none; font-weight: 600;">
                        Cancel
                    </a>

                    <button type="submit"
                            style="padding: 12px 22px; background: #15803d; color: white; border: none; border-radius: 7px; font-weight: 600; cursor: pointer;">
                        Create Account
                    </button>

                </div>

            </form>
        </div>
    </div>
</x-app-layout>
