@extends('layouts.main')

@section('title', 'Pesan Laundry')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">Form Pemesanan Laundry</h5>
            </div>
            <div class="card-body p-4">
                
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <form action="{{ route('customer.order.store') }}" method="POST">
                    @csrf
                    
                    <!-- Section A: Pickup Info -->
                    <h6 class="text-primary fw-bold mb-3"><i class="fas fa-map-marker-alt me-2"></i>Lokasi & Kontak</h6>
                    
                    <div class="mb-3">
                        <label class="form-label">Alamat Penjemputan</label>
                        <textarea name="pickup_address" class="form-control" rows="2" placeholder="Alamat lengkap..." required>{{ auth()->user()->address }}</textarea>
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="diffDelivery" onchange="toggleDeliveryAddress()">
                        <label class="form-check-label text-muted" for="diffDelivery">
                            Alamat antar berbeda?
                        </label>
                    </div>

                    <div class="mb-4 d-none" id="deliveryAddressGroup">
                        <label class="form-label">Alamat Pengantaran</label>
                        <textarea name="delivery_address" class="form-control" rows="2" placeholder="Alamat lengkap..."></textarea>
                    </div>

                    <hr>

                    <!-- Section B: Service Selection -->
                    <h6 class="text-primary fw-bold mb-3"><i class="fas fa-tshirt me-2"></i>Pilih Layanan</h6>
                    <p class="text-muted small">Pilih kategori dan paket layanan yang Anda inginkan. Harga final akan ditentukan setelah penimbangan.</p>

                    <!-- Category Selection -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Kategori Layanan</label>
                        <div class="row g-2">
                            <div class="col-md-4">
                                <input type="radio" class="btn-check" name="category" id="cat_cks" value="CKS" checked onchange="filterServices('CKS')">
                                <label class="btn btn-outline-primary w-100 h-100 py-3" for="cat_cks">
                                    <i class="fas fa-tshirt d-block mb-2 fa-lg"></i> Cuci Kering Setrika
                                </label>
                            </div>
                            <div class="col-md-4">
                                <input type="radio" class="btn-check" name="category" id="cat_ck" value="CK" onchange="filterServices('CK')">
                                <label class="btn btn-outline-info w-100 h-100 py-3" for="cat_ck">
                                    <i class="fas fa-wind d-block mb-2 fa-lg"></i> Cuci Kering
                                </label>
                            </div>
                            <div class="col-md-4">
                                <input type="radio" class="btn-check" name="category" id="cat_ss" value="SS" onchange="filterServices('SS')">
                                <label class="btn btn-outline-warning w-100 h-100 py-3" for="cat_ss">
                                    <i class="fas fa-burn d-block mb-2 fa-lg"></i> Setrika Saja
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Specific Service Selection -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">Pilih Paket / Kecepatan</label>
                        <select name="service_id" id="serviceSelect" class="form-select form-select-lg" required>
                            <option value="" disabled selected>-- Pilih Paket --</option>
                            @foreach($services as $service)
                                @php
                                    // Determine category prefix
                                    $cat = 'CKS';
                                    if(str_contains($service->name, 'CK ')) $cat = 'CK';
                                    if(str_contains($service->name, 'SS ')) $cat = 'SS';
                                    if(str_contains($service->name, 'CKS ')) $cat = 'CKS';
                                @endphp
                                <option value="{{ $service->id }}" data-category="{{ $cat }}">
                                    {{ $service->name }} (Rp {{ number_format($service->price) }}/{{ $service->unit_type }})
                                </option>
                            @endforeach
                        </select>
                        <div class="form-text text-primary" id="pricePreview"></div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Catatan Tambahan (Opsional)</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="Contoh: Tolong dipisah pakaian putih, atau 'Saya butuh besok sore'."></textarea>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg py-3 rounded-3 shadow-sm">
                            Buat Pesanan <i class="fas fa-arrow-right ms-2"></i>
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function toggleDeliveryAddress() {
        const checkbox = document.getElementById('diffDelivery');
        const group = document.getElementById('deliveryAddressGroup');
        if (checkbox.checked) {
            group.classList.remove('d-none');
        } else {
            group.classList.add('d-none');
            group.querySelector('textarea').value = '';
        }
    }

    function filterServices(category) {
        const select = document.getElementById('serviceSelect');
        const options = select.querySelectorAll('option');
        
        // Reset selection
        select.value = "";
        
        options.forEach(opt => {
            if (opt.value === "") return; // Skip placeholder
            
            const optCat = opt.getAttribute('data-category');
            if (optCat === category) {
                opt.style.display = 'block';
            } else {
                opt.style.display = 'none';
            }
        });
        
        // Add "Select..." placeholder back
        options[0].selected = true;
    }

    // Run on load
    document.addEventListener('DOMContentLoaded', function() {
        filterServices('CKS');
    });
</script>
@endsection