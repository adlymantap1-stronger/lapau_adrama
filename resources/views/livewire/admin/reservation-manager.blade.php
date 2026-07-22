<div class="p-6">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Kelola Reservasi</h1>
        <div class="flex gap-2">
            <button wire:click="filterByStatus('')" class="px-4 py-2 rounded-lg text-sm {{ !$statusFilter ? 'bg-[#8B1E1E] text-white' : 'bg-gray-100 text-gray-600' }}">Semua</button>
            <button wire:click="filterByStatus('pending')" class="px-4 py-2 rounded-lg text-sm {{ $statusFilter === 'pending' ? 'bg-yellow-500 text-white' : 'bg-gray-100 text-gray-600' }}">Pending</button>
            <button wire:click="filterByStatus('confirmed')" class="px-4 py-2 rounded-lg text-sm {{ $statusFilter === 'confirmed' ? 'bg-green-500 text-white' : 'bg-gray-100 text-gray-600' }}">Confirmed</button>
            <button wire:click="filterByStatus('completed')" class="px-4 py-2 rounded-lg text-sm {{ $statusFilter === 'completed' ? 'bg-blue-500 text-white' : 'bg-gray-100 text-gray-600' }}">Completed</button>
            <button wire:click="filterByStatus('cancelled')" class="px-4 py-2 rounded-lg text-sm {{ $statusFilter === 'cancelled' ? 'bg-red-500 text-white' : 'bg-gray-100 text-gray-600' }}">Cancelled</button>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-[#F8F5F0]">
                <tr>
                    <th class="text-left px-4 py-3 text-sm font-semibold text-gray-700">Nama</th>
                    <th class="text-left px-4 py-3 text-sm font-semibold text-gray-700">Telepon</th>
                    <th class="text-left px-4 py-3 text-sm font-semibold text-gray-700">Tanggal</th>
                    <th class="text-left px-4 py-3 text-sm font-semibold text-gray-700">Waktu</th>
                    <th class="text-left px-4 py-3 text-sm font-semibold text-gray-700">Tamu</th>
                    <th class="text-left px-4 py-3 text-sm font-semibold text-gray-700">Status</th>
                    <th class="text-left px-4 py-3 text-sm font-semibold text-gray-700">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach($reservations as $res)
                <tr>
                    <td class="px-4 py-3">{{ $res->name }}</td>
                    <td class="px-4 py-3">{{ $res->phone }}</td>
                    <td class="px-4 py-3">{{ $res->date->format('d M Y') }}</td>
                    <td class="px-4 py-3">{{ $res->time?->format('H:i') ?? $res->time }}</td>
                    <td class="px-4 py-3">{{ $res->guests }}</td>
                    <td class="px-4 py-3">
                        @if($editingId === $res->id)
                            <select wire:model="editStatus" class="text-sm border rounded px-2 py-1">
                                <option value="pending">Pending</option>
                                <option value="confirmed">Confirmed</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        @else
                            <span class="px-2 py-1 rounded text-xs font-semibold
                                {{ $res->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                {{ $res->status === 'confirmed' ? 'bg-green-100 text-green-800' : '' }}
                                {{ $res->status === 'completed' ? 'bg-blue-100 text-blue-800' : '' }}
                                {{ $res->status === 'cancelled' ? 'bg-red-100 text-red-800' : '' }}">
                                {{ ucfirst($res->status) }}
                            </span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        @if($editingId === $res->id)
                            <button wire:click="save" class="text-green-600 hover:text-green-800 text-sm mr-2">Simpan</button>
                            <button wire:click="cancelEdit" class="text-gray-500 hover:text-gray-700 text-sm">Batal</button>
                        @else
                            <button wire:click="edit({{ $res->id }})" class="text-[#8B1E1E] hover:text-[#6B1515] text-sm">Edit</button>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $reservations->links() }}</div>
</div>
