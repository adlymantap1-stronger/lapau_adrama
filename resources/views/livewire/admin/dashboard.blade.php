<div class="p-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Dashboard Admin</h1>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Reservasi</p>
                    <p class="text-3xl font-bold text-[#8B1E1E]">{{ $reservationsCount }}</p>
                </div>
                <div class="bg-[#8B1E1E]/10 p-3 rounded-lg">
                    <svg class="w-8 h-8 text-[#8B1E1E]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Reservasi Pending</p>
                    <p class="text-3xl font-bold text-[#D4A017]">{{ $pendingReservations }}</p>
                </div>
                <div class="bg-[#D4A017]/10 p-3 rounded-lg">
                    <svg class="w-8 h-8 text-[#D4A017]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Pesanan Pending</p>
                    <p class="text-3xl font-bold text-blue-600">{{ $pendingTakeaway + $pendingDelivery }}</p>
                </div>
                <div class="bg-blue-100 p-3 rounded-lg">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Catering Pending</p>
                    <p class="text-3xl font-bold text-green-600">{{ $pendingCatering }}</p>
                </div>
                <div class="bg-green-100 p-3 rounded-lg">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"/></svg>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6">
        <a href="{{ route('admin.reservations') }}" class="bg-white rounded-xl shadow p-6 hover:shadow-lg transition border-l-4 border-[#8B1E1E]">
            <h3 class="font-bold text-gray-800">Kelola Reservasi</h3>
            <p class="text-sm text-gray-500 mt-1">Lihat dan kelola reservasi pelanggan</p>
        </a>
        <a href="{{ route('admin.menus') }}" class="bg-white rounded-xl shadow p-6 hover:shadow-lg transition border-l-4 border-[#D4A017]">
            <h3 class="font-bold text-gray-800">Kelola Menu</h3>
            <p class="text-sm text-gray-500 mt-1">Tambah, edit, atau hapus menu</p>
        </a>
        <a href="{{ route('admin.orders') }}" class="bg-white rounded-xl shadow p-6 hover:shadow-lg transition border-l-4 border-blue-600">
            <h3 class="font-bold text-gray-800">Kelola Pesanan</h3>
            <p class="text-sm text-gray-500 mt-1">Pesanan take away & delivery</p>
        </a>
        <a href="{{ route('admin.catering') }}" class="bg-white rounded-xl shadow p-6 hover:shadow-lg transition border-l-4 border-green-600">
            <h3 class="font-bold text-gray-800">Kelola Catering</h3>
            <p class="text-sm text-gray-500 mt-1">Permintaan catering</p>
        </a>
    </div>
</div>
