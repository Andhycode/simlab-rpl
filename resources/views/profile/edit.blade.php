<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Profil Saya</h2>
            <p class="mt-1 text-sm text-gray-500">Kelola informasi akun dan keamanan kata sandi.</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-4xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="rounded-xl border-l-4 border-blue-500 bg-white p-6 shadow-sm ring-1 ring-gray-200">
                @include('profile.partials.update-profile-information-form')
            </div>

            <div class="rounded-xl border-l-4 border-amber-500 bg-white p-6 shadow-sm ring-1 ring-gray-200">
                @include('profile.partials.update-password-form')
            </div>

            <div class="rounded-xl border-l-4 border-rose-500 bg-white p-6 shadow-sm ring-1 ring-gray-200">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
