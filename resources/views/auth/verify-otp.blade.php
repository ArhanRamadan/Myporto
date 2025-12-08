<x-guest-layout>
    <div class="bg-white shadow-md rounded-lg p-8 max-w-md mx-auto mt-10">

        <h1 class="text-2xl font-bold text-center mb-6">
            Verifikasi OTP
        </h1>

        @if (session('error'))
        <div class="bg-red-100 text-red-800 p-3 rounded mb-4">
            {{ session('error') }}
        </div>
        @endif

        {{-- Panggil form OTP yang sudah dipisah --}}
        @include('auth.otp')

        <p class="text-center mt-4 text-gray-600">
            Tidak menerima kode?
            <a href="#" class="text-indigo-600 underline">Kirim ulang</a>
        </p>
    </div>
</x-guest-layout>