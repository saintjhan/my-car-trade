<x-app-layout title="My Profile">
    <x-layouts.main-layout title="My Profile">
        <div class="p-4 max-w-3xl">
            <h1 class="text-2xl font-bold text-gray-700 mb-6">My Profile</h1>

            @if (session('success'))
                <div class="mb-4 p-3 rounded-md bg-green-50 text-green-700 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Profile details --}}
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="flex flex-col gap-5">
                        <x-input-field name="name" label="Name" placeholder="Name" :value="$user->name" />

                        <div class="w-full">
                            <label class="text-sm mb-2 block">Email</label>
                            <input type="text" value="{{ $user->email }}" disabled
                                class="block appearance-none w-full px-4 py-3 border border-gray-300 rounded-md bg-gray-100 text-gray-500" />
                        </div>

                        <x-input-field name="phone" label="Phone" placeholder="Phone" :value="$user->phone" />
                    </div>

                    <div class="flex justify-end gap-3 mt-6">
                        <x-button type="reset" title="Reset"
                            customClass="rounded-md py-3 px-6 text-sm font-semibold bg-gray-100 text-gray-700 hover:bg-gray-200" />
                        <x-button type="submit" title="Update"
                            customClass="rounded-md py-3 px-6 text-sm font-semibold text-white bg-main-600 hover:bg-main-700" />
                    </div>
                </form>
            </div>

        </div>
    </x-layouts.main-layout>
</x-app-layout>
