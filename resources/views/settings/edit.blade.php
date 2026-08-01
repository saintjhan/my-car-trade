<x-app-layout title="Settings">
    <x-layouts.main-layout title="Settings">
        <div class="p-4 max-w-3xl">
            <h1 class="text-2xl font-bold text-gray-700 mb-6">Settings</h1>

            @if (session('success'))
                <div class="mb-4 p-3 rounded-md bg-green-50 text-green-700 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-700 mb-4">Change Password</h2>

                <form action="{{ route('settings.password') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="flex flex-col gap-5">
                        <x-input-field name="current_password" type="password" label="Current Password"
                            placeholder="Current Password" />
                        <x-input-field name="new_password" type="password" label="New Password"
                            placeholder="New Password" />
                        <x-input-field name="new_password_confirmation" type="password" label="Repeat Password"
                            placeholder="Repeat Password" />
                    </div>

                    <div class="flex justify-end mt-6">
                        <x-button type="submit" title="Update Password"
                            customClass="rounded-md py-3 px-6 text-sm font-semibold text-white bg-main-600 hover:bg-main-700" />
                    </div>
                </form>
            </div>
        </div>
    </x-layouts.main-layout>
</x-app-layout>