<div>
    <div class="min-h-screen flex items-center justify-center bg-gray-50">
        <div class="w-full max-w-md">
            <div class="bg-white rounded-2xl shadow-xl p-8">
                <div class="text-center mb-8">
                    <img src="{{ asset('image/logoweb.png') }}" alt="LAPAU ADRAMA" class="h-16 mx-auto mb-4">
                    <h1 class="text-2xl font-bold text-gray-800">Admin Login</h1>
                    <p class="text-gray-500 text-sm mt-1">Masuk ke dashboard admin</p>
                </div>

                <form wire:submit="login" class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <input wire:model="email" type="email" class="w-full rounded-lg border-gray-300 focus:border-[#8B1E1E] focus:ring-[#8B1E1E]">
                        @error('email') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                        <input wire:model="password" type="password" class="w-full rounded-lg border-gray-300 focus:border-[#8B1E1E] focus:ring-[#8B1E1E]">
                    </div>
                    <button type="submit" class="w-full bg-[#8B1E1E] text-white py-3 rounded-lg font-semibold hover:bg-[#6B1515] transition">
                        Masuk
                    </button>
                </form>

                <div class="mt-6 text-center">
                    <a href="/" class="text-sm text-[#8B1E1E] hover:text-[#6B1515] transition">
                        &larr; Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
