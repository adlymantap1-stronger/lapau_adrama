<div class="p-6">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Kelola Menu</h1>
        <button wire:click="create" class="bg-[#8B1E1E] text-white px-4 py-2 rounded-lg text-sm hover:bg-[#6B1515] transition">+ Tambah Menu</button>
    </div>

    @if($editingId)
        <div class="bg-white rounded-xl shadow p-6 mb-6">
            <h3 class="text-lg font-bold mb-4">{{ $editingId === 'new' ? 'Tambah' : 'Edit' }} Menu</h3>
            <form wire:submit="save" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                    <select wire:model="category_id" class="w-full rounded-lg border-gray-300">
                        <option value="">Pilih Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Menu</label>
                    <input wire:model="name" type="text" class="w-full rounded-lg border-gray-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Slug</label>
                    <input wire:model="slug" type="text" class="w-full rounded-lg border-gray-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp)</label>
                    <input wire:model="price" type="number" class="w-full rounded-lg border-gray-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Urutan</label>
                    <input wire:model="order" type="number" class="w-full rounded-lg border-gray-300">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <textarea wire:model="description" rows="3" class="w-full rounded-lg border-gray-300"></textarea>
                </div>
                <div class="flex items-center gap-6">
                    <label class="flex items-center gap-2">
                        <input wire:model="is_best_seller" type="checkbox" class="rounded border-gray-300 text-[#8B1E1E]">
                        <span class="text-sm">Best Seller</span>
                    </label>
                    <label class="flex items-center gap-2">
                        <input wire:model="is_new" type="checkbox" class="rounded border-gray-300 text-[#8B1E1E]">
                        <span class="text-sm">Menu Baru</span>
                    </label>
                    <label class="flex items-center gap-2">
                        <input wire:model="is_spicy" type="checkbox" class="rounded border-gray-300 text-[#8B1E1E]">
                        <span class="text-sm">Pedas</span>
                    </label>
                    <label class="flex items-center gap-2">
                        <input wire:model="is_available" type="checkbox" class="rounded border-gray-300 text-[#8B1E1E]">
                        <span class="text-sm">Tersedia</span>
                    </label>
                </div>
                <div class="md:col-span-2 flex gap-3">
                    <button type="submit" class="bg-[#8B1E1E] text-white px-6 py-2 rounded-lg hover:bg-[#6B1515] transition">Simpan</button>
                    <button type="button" wire:click="resetForm" class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-300 transition">Batal</button>
                </div>
            </form>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-[#F8F5F0]">
                <tr>
                    <th class="text-left px-4 py-3 text-sm font-semibold text-gray-700">Menu</th>
                    <th class="text-left px-4 py-3 text-sm font-semibold text-gray-700">Kategori</th>
                    <th class="text-left px-4 py-3 text-sm font-semibold text-gray-700">Harga</th>
                    <th class="text-left px-4 py-3 text-sm font-semibold text-gray-700">Label</th>
                    <th class="text-left px-4 py-3 text-sm font-semibold text-gray-700">Tersedia</th>
                    <th class="text-left px-4 py-3 text-sm font-semibold text-gray-700">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach($menus as $menu)
                <tr>
                    <td class="px-4 py-3 font-medium">{{ $menu->name }}</td>
                    <td class="px-4 py-3">{{ $menu->category->name }}</td>
                    <td class="px-4 py-3">Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                    <td class="px-4 py-3">
                        <div class="flex gap-1">
                            @if($menu->is_best_seller)<span class="bg-[#D4A017]/20 text-[#D4A017] text-xs px-2 py-0.5 rounded">Best</span>@endif
                            @if($menu->is_new)<span class="bg-green-100 text-green-700 text-xs px-2 py-0.5 rounded">Baru</span>@endif
                            @if($menu->is_spicy)<span class="bg-red-100 text-red-700 text-xs px-2 py-0.5 rounded">Pedas</span>@endif
                        </div>
                    </td>
                    <td class="px-4 py-3">{{ $menu->is_available ? 'Ya' : 'Tidak' }}</td>
                    <td class="px-4 py-3">
                        <button wire:click="edit({{ $menu->id }})" class="text-[#8B1E1E] hover:text-[#6B1515] text-sm mr-2">Edit</button>
                        <button wire:click="delete({{ $menu->id }})" wire:confirm="Hapus menu ini?" class="text-red-500 hover:text-red-700 text-sm">Hapus</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
