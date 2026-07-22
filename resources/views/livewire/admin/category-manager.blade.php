<div class="p-6">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Kelola Kategori</h1>
        <button wire:click="create" class="bg-[#8B1E1E] text-white px-4 py-2 rounded-lg text-sm hover:bg-[#6B1515] transition">+ Tambah Kategori</button>
    </div>

    @if($editingId)
        <div class="bg-white rounded-xl shadow p-6 mb-6">
            <h3 class="text-lg font-bold mb-4">{{ $editingId === 'new' ? 'Tambah' : 'Edit' }} Kategori</h3>
            <form wire:submit="save" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                        <input wire:model="name" type="text" class="w-full rounded-lg border-gray-300">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Slug</label>
                        <input wire:model="slug" type="text" class="w-full rounded-lg border-gray-300">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Urutan</label>
                        <input wire:model="order" type="number" class="w-full rounded-lg border-gray-300">
                    </div>
                    <div class="flex items-center">
                        <label class="flex items-center gap-2">
                            <input wire:model="is_active" type="checkbox" class="rounded border-gray-300 text-[#8B1E1E]">
                            <span class="text-sm">Aktif</span>
                        </label>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <textarea wire:model="description" rows="2" class="w-full rounded-lg border-gray-300"></textarea>
                </div>
                <div class="flex gap-3">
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
                    <th class="text-left px-4 py-3 text-sm font-semibold text-gray-700">Nama</th>
                    <th class="text-left px-4 py-3 text-sm font-semibold text-gray-700">Slug</th>
                    <th class="text-left px-4 py-3 text-sm font-semibold text-gray-700">Menu</th>
                    <th class="text-left px-4 py-3 text-sm font-semibold text-gray-700">Aktif</th>
                    <th class="text-left px-4 py-3 text-sm font-semibold text-gray-700">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach($categories as $cat)
                <tr>
                    <td class="px-4 py-3 font-medium">{{ $cat->name }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ $cat->slug }}</td>
                    <td class="px-4 py-3">{{ $cat->menus->count() }}</td>
                    <td class="px-4 py-3">{{ $cat->is_active ? 'Ya' : 'Tidak' }}</td>
                    <td class="px-4 py-3">
                        <button wire:click="edit({{ $cat->id }})" class="text-[#8B1E1E] hover:text-[#6B1515] text-sm mr-2">Edit</button>
                        <button wire:click="delete({{ $cat->id }})" wire:confirm="Hapus kategori ini?" class="text-red-500 hover:text-red-700 text-sm">Hapus</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
