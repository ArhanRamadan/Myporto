<form method="POST" action="{{ route('auth.otp.check') }}" class="space-y-4">
    @csrf

    <div>
        <label class="block text-sm font-medium text-gray-700">Masukkan Kode OTP</label>
        <input type="text" name="otp" maxlength="6"
            class="mt-1 block w-full px-3 py-2 border rounded-md shadow-sm
                      focus:ring-indigo-500 focus:border-indigo-500
                      @error('otp') border-red-500 @enderror"
            required>
    </div>

    @error('otp')
    <span class="text-red-500 text-sm">{{ $message }}</span>
    @enderror

    <button type="submit"
        class="w-full bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
        Verifikasi
    </button>
</form>