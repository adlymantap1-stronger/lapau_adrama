<div class="p-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Kelola Permintaan Catering</h1>

    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-[#F8F5F0]">
                <tr>
                    <th class="text-left px-4 py-3 text-sm font-semibold text-gray-700">Nama</th>
                    <th class="text-left px-4 py-3 text-sm font-semibold text-gray-700">Tanggal Acara</th>
                    <th class="text-left px-4 py-3 text-sm font-semibold text-gray-700">Tamu</th>
                    <th class="text-left px-4 py-3 text-sm font-semibold text-gray-700">Anggaran</th>
                    <th class="text-left px-4 py-3 text-sm font-semibold text-gray-700">Status</th>
                    <th class="text-left px-4 py-3 text-sm font-semibold text-gray-700">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach($requests as $req)
                <tr>
                    <td class="px-4 py-3">{{ $req->name }}</td>
                    <td class="px-4 py-3">{{ $req->event_date->format('d M Y') }}</td>
                    <td class="px-4 py-3">{{ $req->estimated_guests }}</td>
                    <td class="px-4 py-3">{{ $req->budget ? 'Rp '.number_format($req->budget, 0, ',', '.') : '-' }}</td>
                    <td class="px-4 py-3">
                        @if($editingId === $req->id)
                            <select wire:model="editStatus" class="text-sm border rounded px-2 py-1">
                                <option value="pending">Pending</option>
                                <option value="reviewed">Reviewed</option>
                                <option value="confirmed">Confirmed</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        @else
                            <span class="px-2 py-1 rounded text-xs font-semibold
                                {{ $req->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                {{ $req->status === 'reviewed' ? 'bg-blue-100 text-blue-800' : '' }}
                                {{ $req->status === 'confirmed' ? 'bg-green-100 text-green-800' : '' }}
                                {{ $req->status === 'cancelled' ? 'bg-red-100 text-red-800' : '' }}">
                                {{ ucfirst($req->status) }}
                            </span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        @if($editingId === $req->id)
                            <button wire:click="save" class="text-green-600 hover:text-green-800 text-sm mr-2">Simpan</button>
                            <button wire:click="cancelEdit" class="text-gray-500 hover:text-gray-700 text-sm">Batal</button>
                        @else
                            <button wire:click="edit({{ $req->id }})" class="text-[#8B1E1E] hover:text-[#6B1515] text-sm">Edit</button>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $requests->links() }}</div>
</div>
