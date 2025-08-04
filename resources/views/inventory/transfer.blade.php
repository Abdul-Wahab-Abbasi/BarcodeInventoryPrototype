@extends('layouts.app', ['title' => 'Inventory Transfer'])

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-arrow-left-right me-2"></i>Inventory Transfer</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('transfer.submit') }}">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="source_location" class="form-label">
                                    <i class="bi bi-geo-alt me-1"></i>Source Location Barcode
                                </label>
                                <input type="text" class="form-control barcode-input @error('source_location') is-invalid @enderror" 
                                       id="source_location" name="source_location" value="{{ old('source_location') }}" 
                                       placeholder="Scan source location..." required autofocus>
                                @error('source_location')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Available: LOC-A1, LOC-B2, LOC-C3, LOC-DTC, LOC-WS</div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="destination_location" class="form-label">
                                    <i class="bi bi-geo-alt-fill me-1"></i>Destination Location Barcode
                                </label>
                                <input type="text" class="form-control barcode-input @error('destination_location') is-invalid @enderror" 
                                       id="destination_location" name="destination_location" value="{{ old('destination_location') }}" 
                                       placeholder="Scan destination location..." required>
                                @error('destination_location')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="product_barcode" class="form-label">
                                    <i class="bi bi-upc-scan me-1"></i>Product Barcode
                                </label>
                                <input type="text" class="form-control barcode-input @error('product_barcode') is-invalid @enderror" 
                                       id="product_barcode" name="product_barcode" value="{{ old('product_barcode') }}" 
                                       placeholder="Scan product barcode..." required>
                                @error('product_barcode')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Available: PROD-001, PROD-002, PROD-003, PROD-004, PROD-005</div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="quantity" class="form-label">
                                    <i class="bi bi-hash me-1"></i>Quantity
                                </label>
                                <input type="number" class="form-control @error('quantity') is-invalid @enderror" 
                                       id="quantity" name="quantity" value="{{ old('quantity') }}" 
                                       min="1" required>
                                @error('quantity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-arrow-left-right me-2"></i>Execute Transfer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-info-circle me-2"></i>Quick Reference</h6>
            </div>
            <div class="card-body">
                <h6>Available Locations:</h6>
                <ul class="list-unstyled">
                    @foreach(['LOC-A1' => 'Warehouse Section A1', 'LOC-B2' => 'Warehouse Section B2', 'LOC-C3' => 'Warehouse Section C3', 'LOC-DTC' => 'DTC Fulfillment Area', 'LOC-WS' => 'Wholesale Storage'] as $code => $name)
                        <li><code>{{ $code }}</code> - {{ $name }}</li>
                    @endforeach
                </ul>
                
                <h6 class="mt-3">Sample Products:</h6>
                <ul class="list-unstyled">
                    <li><code>PROD-001</code> - Widget Pro Max</li>
                    <li><code>PROD-002</code> - Super Gadget</li>
                    <li><code>PROD-003</code> - Premium Tool</li>
                </ul>
            </div>
        </div>
    </div>
</div>

@if(session('inventory_logs'))
    <div class="card mt-4">
        <div class="card-header">
            <h6 class="mb-0"><i class="bi bi-clock-history me-2"></i>Recent Transfers</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Time</th>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th>From → To</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(array_slice(array_reverse(session('inventory_logs')), 0, 5) as $log)
                            @if($log['type'] === 'Transfer')
                                <tr>
                                    <td><small>{{ \Carbon\Carbon::parse($log['timestamp'])->format('H:i:s') }}</small></td>
                                    <td>{{ $log['product'] }}</td>
                                    <td><span class="badge bg-primary">{{ $log['quantity'] }}</span></td>
                                    <td><small>{{ $log['from_location'] }} → {{ $log['to_location'] }}</small></td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endif
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-focus next field when barcode is scanned (simulated by Enter key)
    const barcodeInputs = document.querySelectorAll('.barcode-input');
    barcodeInputs.forEach((input, index) => {
        input.addEventListener('keypress', function(e) {
                            if (e.key === 'Enter') {
                e.preventDefault();
                const nextInput = barcodeInputs[index + 1] || document.getElementById('quantity');
                if (nextInput) {
                    nextInput.focus();
                }
            }
        });
    });
});
</script>
@endsection