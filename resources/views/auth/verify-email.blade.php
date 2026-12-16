<x-guest-layout>
    <h2 class="mb-2 text-center text-lg font-semibold text-gray-800">Verifikasi Email</h2>
    <p class="mb-4 text-center text-sm text-gray-600">
        Terima kasih sudah mendaftar. Sebelum mulai, verifikasi alamat email Anda melalui tautan yang sudah kami kirim.
        Jika belum menerima email, kami dapat mengirimkannya kembali.
    </p>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
            Tautan verifikasi baru telah dikirim ke alamat email yang Anda gunakan saat mendaftar.
        </div>
    @endif

    <div class="mt-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button>
                Kirim Ulang Email
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="rounded-md text-sm text-gray-600 underline hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                Keluar
            </button>
        </form>
    </div>
</x-guest-layout>
