<x-guest-layout>
    <h2 class="mb-2 text-center text-lg font-semibold text-gray-800">Konfirmasi Kata Sandi</h2>
    <p class="mb-5 text-center text-sm text-gray-600">
        Area ini dilindungi. Masukkan kata sandi Anda untuk melanjutkan.
    </p>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Kata Sandi')" />

            <x-text-input id="password" class="mt-1 block w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-5 flex justify-end">
            <x-primary-button>
                Konfirmasi
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
