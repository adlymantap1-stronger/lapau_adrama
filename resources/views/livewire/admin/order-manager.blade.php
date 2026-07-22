<div class="p-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Kelola Pesanan</h1>

    <div class="flex gap-2 mb-6">
        <button wire:click="switchTab('takeaway')" class="px-4 py-2 rounded-lg text-sm {{ $tab === 'takeaway' ? 'bg-[#8B1E1E] text-white' : 'bg-gray-100 text-gray-600' }}">
            Take Away ({{ $takeawayOrders->total() }})
        </button>
        <button wire:click="switchTab('delivery')" class="px-4 py-2 rounded-lg text-sm {{ $tab === 'delivery' ? 'bg-[#8B1E1E] text-white' : 'bg-gray-100 text-gray-600' }}">
            Delivery ({{ $deliveryOrders->total() }})
        </button>
    </div>

    @if($tab === 'takeaway')
        <div class="bg-white rounded-xl shadow overflow-hidden">
            <table class="w-full">
                <thead class="bg-[#F8F5F0]">
                    <tr>
                        <th class="text-left px-4 py-3 text-sm font-semibold text-gray-700">Nama</th>
                        <th class="text-left px-4 py-3 text-sm font-semibold text-gray-700">Telepon</th>
                        <th class="text-left px-4 py-3 text-sm font-semibold text-gray-700">Ambil</th>
                        <th class="text-left px-4 py-3 text-sm font-semibold text-gray-700">Total</th>
                        <th class="text-left px-4 py-3 text-sm font-semibold text-gray-700">Status</th>
                        <th class="text-left px-4 py-3 text-sm font-semibold text-gray-700">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($takeawayOrders as $order)
                    <tr>
                        <td class="px-4 py-3">{{ $order->name }}</td>
                        <td class="px-4 py-3">{{ $order->phone }}</td>
                        <td class="px-4 py-3">{{ $order->pickup_time?->format('H:i') ?? $order->pickup_time }}</td>
                        <td class="px-4 py-3">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">
                            @if($editingId === $order->id)
                                <select wire:model="editStatus" class="text-sm border rounded px-2 py-1">
                                    <option value="pending">Pending</option>
                                    <option value="processed">Processed</option>
                                    <option value="completed">Completed</option>
                                    <option value="cancelled">Cancelled</option>
                                </select>
                            @else
                                <span class="px-2 py-1 rounded text-xs font-semibold
                                    {{ $order->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                    {{ $order->status === 'processed' ? 'bg-blue-100 text-blue-800' : '' }}
                                    {{ $order->status === 'completed' ? 'bg-green-100 text-green-800' : '' }}
                                    {{ $order->status === 'cancelled' ? 'bg-red-100 text-red-800' : '' }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @if($editingId === $order->id)
                                <button wire:click="save" class="text-green-600 hover:text-green-800 text-sm mr-2">Simpan</button>
                                <button wire:click="cancelEdit" class="text-gray-500 hover:text-gray-700 text-sm">Batal</button>
                            @else
                                <button wire:click="edit({{ $order->id }})" class="text-[#8B1E1E] hover:text-[#6B1515] text-sm">Edit</button>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $takeawayOrders->links() }}</div>
    @else
        <div class="bg-white rounded-xl shadow overflow-hidden">
            <table class="w-full">
                <thead class="bg-[#F8F5F0]">
                    <tr>
                        <th class="text-left px-4 py-3 text-sm font-semibold text-gray-700">Nama</th>
                        <th class="text-left px-4 py-3 text-sm font-semibold text-gray-700">Telepon</th>
                        <th class="text-left px-4 py-3 text-sm font-semibold text-gray-700">Alamat</th>
                        <th class="text-left px-4 py-3 text-sm font-semibold text-gray-700">Total</th>
                        <th class="text-left px-4 py-3 text-sm font-semibold text-gray-700">Status</th>
                        <th class="text-left px-4 py-3 text-sm font-semibold text-gray-700">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($deliveryOrders as $order)
                    <tr>
                        <td class="px-4 py-3">{{ $order->name }}</td>
                        <td class="px-4 py-3">{{ $order->phone }}</td>
                        <td class="px-4 py-3 max-w-[200px] truncate">{{ $order->address }}</td>
                        <td class="px-4 py-3">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">
                            @if($editingId === $order->id)
                                <select wire:model="editStatus" class="text-sm border rounded px-2 py-1">
                                    <option value="pending">Pending</option>
                                    <option value="preparing">Preparing</option>
                                    <option value="delivering">Delivering</option>
                                    <option value="completed">Completed</option>
                                    <option value="cancelled">Cancelled</option>
                                </select>
                            @else
                                <span class="px-2 py-1 rounded text-xs font-semibold
                                    {{ $order->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                    {{ $order->status === 'preparing' ? 'bg-blue-100 text-blue-800' : '' }}
                                    {{ $order->status === 'delivering' ? 'bg-purple-100 text-purple-800' : '' }}
                                    {{ $order->status === 'completed' ? 'bg-green-100 text-green-800' : '' }}
                                    {{ $order->status === 'cancelled' ? 'bg-red-100 text-red-800' : '' }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @if($editingId === $order->id)
                                <button wire:click="save" class="text-green-600 hover:text-green-800 text-sm mr-2">Simpan</button>
                                <button wire:click="cancelEdit" class="text-gray-500 hover:text-gray-700 text-sm">Batal</button>
                            @else
                                <button wire:click="edit({{ $order->id }})" class="text-[#8B1E1E] hover:text-[#6B1515] text-sm">Edit</button>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $deliveryOrders->links() }}</div>
    @endif
</div>
