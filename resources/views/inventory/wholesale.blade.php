@extends('layouts.app', ['title' => 'Wholesale Sales'])

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-building me-2"></i>Wholesale Sale Logging</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('wholesale.submit') }}">
                    @csrf
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="product_barcode" class="form-label">
                                    <i class="bi bi-upc-scan me-1"></i>Product Barcode
                                </label>
                                <input type="text" class="form-control barcode-input @error('product_barcode') is-invalid @enderror" 
                                       id="product_barcode" name="product_barcode" value="{{ old('product_barcode') }}" 
                                       placeholder="Scan product barcode..." required autofocus>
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

                    <div class="mb-3">
                        <label for="customer_name" class="form-label">
                            <i class="bi bi-person me-1"></i>Customer Name (Optional)
                        </label>
                        <input type="text" class="form-control @error('customer_name') is-invalid @enderror" 
                               id="customer_name" name="customer_name" value="{{ old('customer_name') }}" 
                               placeholder="Enter customer name...">
                        @error('customer_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-warning btn-lg text-dark">
                            <i class="bi bi-clipboard-check me-2"></i>Log Wholesale Sale
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-info-circle me-2"></i>Wholesale Products</h6>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <div>
                            <h6 class="mb-1">Super Gadget</h6>
                            <small class="text-muted">PROD-002</small>
                        </div>
                        <span class="badge bg-secondary rounded-pill">75 units</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <div>
                            <h6 class="mb-1">Basic Kit</h6>
                            <small class="text-muted">PROD-004</small>
                        </div>
                        <span class="badge bg-secondary rounded-pill">300 units</span>
                    </div>
                </div>
            </div>
        </div>
        
        @if(session('inventory_logs'))
            <div class="card mt-3">
                <div class="card-header">
                    <h6 class="mb-0"><i class="bi bi-clock-history me-2"></i>Recent Sales</h6>
                </div>
                <div class="card-body">
                    @foreach(array_slice(array_reverse(session('inventory_logs')), 0, 3) as $log)
                        @if($log['type'] === 'Wholesale Sale')
                            <div class="mb-2 p-2 bg-light rounded">
                                <small class="text-muted">{{ \Carbon\Carbon::parse($log['timestamp'])->format('H:i') }}</small>
                                <div><strong>{{ $log['product'] }}</strong></div>
                                <div>Qty: {{ $log['quantity'] }} → {{ $log['to_location'] }}</div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
@endsection