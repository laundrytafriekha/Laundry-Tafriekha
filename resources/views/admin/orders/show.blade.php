@extends('layouts.main')

@section('title', 'Detail Pesanan')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Order #{{ $order->order_number }}</h5>
                <span class="badge bg-primary">{{ ucfirst($order->status) }}</span>
            </div>
            <div class="card-body">
                <!-- Customer Info -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="fw-bold text-muted">PELANGGAN</h6>
                        <p>
                            <strong>{{ $order->user->name }}</strong><br>
                            {{ $order->user->phone }}<br>
                            {{ $order->user->email }}
                        </p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="fw-bold text-muted">ALAMAT JEMPUT/ANTAR</h6>
                        <p>
                            {{ $order->pickup_address }}<br>
                            @if($order->delivery_address && $order->delivery_address != $order->pickup_address)
                                <small class="text-muted">Antar ke:</small><br>
                                {{ $order->delivery_address }}
                            @endif
                        </p>
                    </div>
                </div>
                
                <div class="alert alert-info border-0 rounded-3 mb-4">
                    <h6 class="fw-bold mb-1"><i class="fas fa-info-circle me-2"></i>Catatan / Permintaan Pelanggan:</h6>
                    <p class="mb-0">{{ $order->notes ?? 'Tidak ada catatan.' }}</p>
                </div>

                <!-- Update Status Form -->
                <div class="card bg-light border-0 mb-4">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">Update Order Status</h6>
                        <form action="{{ route('admin.orders.update-status', $order) }}" method="POST">
                            @csrf
                            <div class="row g-2">
                                <div class="col-md-4">
                                    <select name="status" class="form-select" required>
                                        @foreach(['pending', 'picked_up', 'washing', 'drying', 'ironing', 'packing', 'delivering', 'completed', 'cancelled'] as $status)
                                            <option value="{{ $status }}" {{ $order->status == $status ? 'selected' : '' }}>
                                                {{ ucfirst($status) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <input type="text" name="description" class="form-control" placeholder="Catatan status (e.g. Sedang dicuci...)" required>
                                </div>
                                <div class="col-md-2">
                                    <button type="submit" class="btn btn-primary w-100">Update</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Items & Weighing Form -->
                <div class="d-flex justify-content-between align-items-center mt-4 mb-2">
                    <h6 class="fw-bold mb-0">DETAIL ITEM & PENIMBANGAN</h6>
                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="addItemRow()">
                        <i class="fas fa-plus"></i> Tambah Item
                    </button>
                </div>
                
                <form action="{{ route('admin.orders.update-details', $order) }}" method="POST">
                    @csrf
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle" id="itemsTable">
                            <thead class="table-light">
                                <tr>
                                    <th>Layanan</th>
                                    <th width="150">Berat/Qty</th>
                                    <th>Unit</th>
                                    <th>Estimasi Subtotal</th>
                                    <th width="50"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($order->items as $index => $item)
                                    <tr>
                                        <td>
                                            <select name="items[{{ $index }}][service_id]" class="form-select service-select" required onchange="updateUnit(this)">
                                                @foreach($services as $service)
                                                    <option value="{{ $service->id }}" data-unit="{{ $service->unit_type }}" data-price="{{ $service->price }}" 
                                                        {{ $item->service_id == $service->id ? 'selected' : '' }}>
                                                        {{ $service->name }} (Rp {{ number_format($service->price) }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>
                                            <input type="number" step="0.1" name="items[{{ $index }}][quantity]" class="form-control" value="{{ $item->quantity }}" required>
                                        </td>
                                        <td class="unit-label">{{ $item->service->unit_type }}</td>
                                        <td>Rp {{ number_format($item->subtotal) }}</td>
                                        <td><button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)"><i class="fas fa-times"></i></button></td>
                                    </tr>
                                @empty
                                    <!-- Empty row for init -->
                                    <tr>
                                        <td>
                                            <select name="items[0][service_id]" class="form-select service-select" required onchange="updateUnit(this)">
                                                <option value="" disabled selected>Pilih Layanan...</option>
                                                @foreach($services as $service)
                                                    <option value="{{ $service->id }}" data-unit="{{ $service->unit_type }}" data-price="{{ $service->price }}">
                                                        {{ $service->name }} (Rp {{ number_format($service->price) }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>
                                            <input type="number" step="0.1" name="items[0][quantity]" class="form-control" placeholder="0" required>
                                        </td>
                                        <td class="unit-label">-</td>
                                        <td>-</td>
                                        <td><button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)"><i class="fas fa-times"></i></button></td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end fw-bold">Grand Total</td>
                                    <td class="fw-bold fs-5">Rp {{ number_format($order->total_amount) }}</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <div class="text-end">
                        <button type="submit" class="btn btn-success"><i class="fas fa-save me-2"></i>Simpan & Hitung Total</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <div class="col-md-4">
        <!-- Invoice Action -->
         <div class="card shadow-sm mb-4 border-success">
            <div class="card-body">
                <h6 class="fw-bold text-success mb-3"><i class="fab fa-whatsapp me-2"></i>Kirim Tagihan</h6>
                <p class="small text-muted">Kirim notifikasi tagihan ke WhatsApp pelanggan setelah penimbangan selesai.</p>
                @php
                    $waMsg = "Halo kak *{$order->user->name}*! 👋\n";
                    $waMsg .= "Pesanan laundry Anda dengan nomor *#{$order->order_number}* telah selesai kami timbang/proses.\n\n";
                    
                    $waMsg .= "📋 *Rincian Pesanan:*\n";
                    foreach($order->items as $item) {
                        $waMsg .= "• {$item->service->name}: {$item->quantity} {$item->service->unit_type} x Rp " . number_format($item->price_per_unit, 0, ',', '.') . "\n";
                    }
                    $waMsg .= "\n💰 *TOTAL TAGIHAN: Rp " . number_format($order->total_amount, 0, ',', '.') . "*\n\n";
                    
                    $waMsg .= "💳 *Pembayaran via Transfer:*\n";
                    $waMsg .= "BCA: 1234-5678-90 a/n Laundry Digital\n";
                    $waMsg .= "Mandiri: 0987-6543-21 a/n Laundry Digital\n\n";
                    
                    $waMsg .= "🛵 *Atau Bayar Tunai (COD):*\n";
                    $waMsg .= "Anda juga bisa membayar tunai saat kurir mengantar pakaian bersih Anda.\n\n";

                    $waMsg .= "Pantau status pesanan Anda di sini:\n";
                    $waMsg .= route('customer.tracking') . "\n\n";
                    $waMsg .= "Terima kasih telah mempercayakan laundry Anda kepada kami! ✨";
                    
                    // Format phone number (replace 08 with 628)
                    $phone = $order->user->phone;
                    if(str_starts_with($phone, '08')) {
                        $phone = '62' . substr($phone, 1);
                    }
                    
                    $waLink = "https://wa.me/{$phone}?text=" . urlencode($waMsg);
                @endphp
                <a href="{{ $waLink }}" target="_blank" class="btn btn-success w-100">
                    Kirim Invoice WhatsApp <i class="fas fa-paper-plane ms-1"></i>
                </a>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold">Timeline History</div>
            <div class="card-body p-0">
                <div class="status-timeline m-3">
                    @foreach($order->logs as $log)
                        <div class="timeline-item active">
                            <strong>{{ ucfirst($log->status) }}</strong>
                            <p class="text-muted small mb-0">{{ $log->description }}</p>
                            <small class="text-muted">{{ $log->created_at->format('d M H:i') }}</small>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    let itemIndex = {{ $order->items->count() > 0 ? $order->items->count() : 1 }};

    function updateUnit(selectElement) {
        const option = selectElement.options[selectElement.selectedIndex];
        const unit = option.getAttribute('data-unit');
        const row = selectElement.closest('tr');
        row.querySelector('.unit-label').innerText = unit;
    }

    function removeRow(btn) {
        const row = btn.closest('tr');
        if(document.querySelectorAll('#itemsTable tbody tr').length > 1) {
            row.remove();
        } else {
            alert('Minimal satu item harus ada.');
        }
    }

    function addItemRow() {
        const tbody = document.querySelector('#itemsTable tbody');
        const newRow = `
            <tr>
                <td>
                    <select name="items[${itemIndex}][service_id]" class="form-select service-select" required onchange="updateUnit(this)">
                        <option value="" disabled selected>Pilih Layanan...</option>
                        @foreach($services as $service)
                            <option value="{{ $service->id }}" data-unit="{{ $service->unit_type }}" data-price="{{ $service->price }}">
                                {{ $service->name }} (Rp {{ number_format($service->price) }})
                            </option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <input type="number" step="0.1" name="items[${itemIndex}][quantity]" class="form-control" placeholder="0" required>
                </td>
                <td class="unit-label">-</td>
                <td>-</td>
                <td><button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)"><i class="fas fa-times"></i></button></td>
            </tr>
        `;
        tbody.insertAdjacentHTML('beforeend', newRow);
        itemIndex++;
    }

    // Auto-Select Service from Notes (Automation Feature)
    document.addEventListener('DOMContentLoaded', function() {
        // Only run if we are in "initial" state (1 empty row)
        // Check if there are existing items (count > 0 in controller, but here we check DOM)
        const rows = document.querySelectorAll('#itemsTable tbody tr');
        const firstSelect = rows[0]?.querySelector('select');
        
        // Check if order items are empty (meaning we need to weight)
        @if($order->items->count() == 0) 
            const notes = @json($order->notes);
            if(notes && firstSelect) {
                // Regex to find [SID:123]
                const match = notes.match(/\[SID:(\d+)\]/);
                if(match && match[1]) {
                    const sid = match[1];
                    console.log("Auto-selecting Service ID: " + sid);
                    firstSelect.value = sid;
                    updateUnit(firstSelect); // update unit label
                }
            }
        @endif
    });
</script>
@endpush
@endsection