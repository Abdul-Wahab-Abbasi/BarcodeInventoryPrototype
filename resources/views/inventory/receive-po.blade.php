@extends('layouts.app', ['title' => 'PO Receiving'])

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-box-arrow-in-down me-2"></i>Purchase Order Receiving</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('receive.po.submit') }}">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="po_barcode" class="form-label">
                                    <i class="bi bi-receipt me-1"></i>PO Barcode
                                </label>
                                <input type="text" class="form-control barcode-input @error('po_barcode') is-invalid @enderror" 
                                       id="po_barcode" name="po_barcode" value="{{ old('po_barcode') }}" 
                                       placeholder="Scan PO barcode..." required autofocus>
                                @error('po_barcode')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Available: PO-2024-001, PO-2024-002</div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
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
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="quantity" class="form-label">
                                    <i class="bi bi-hash me-1"></i>Quantity Received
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
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="bi bi-check-circle me-2"></i>Receive Items
                        </button>
                    </div>
                </form>
            </div>
        </div>

        @if(session('po_details'))
            <div class="card mt-4">
                <div class="card-header">
                    <h6 class="mb-0"><i class="bi bi-file-earmark-text me-2"></i>PO Details</h6>
                </div>
                <div class="card-body">
                    @php $po = session('po_details'); @endphp
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>PO Number:</strong> {{ $po['po_number'] }}</p>
                            <p><strong>Supplier:</strong> {{ $po['supplier'] }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Status:</strong> 
                                <span class="badge bg-{{ $po['status'] === 'Pending' ? 'warning' : 'info' }}">
                                    {{ $po['status'] }}
                                </span>
                            </p>
                        </div>
                    </div>
                    
                    <h6>Expected Items:</h6>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>SKU</th>
                                    <th>Expected</th>
                                    <th>Received</th>
                                    <th>Remaining</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($po['items'] as $sku => $item)
                                    <tr>
                                        <td><code>{{ $sku }}</code></td>
                                        <td>{{ $item['expected'] }}</td>
                                        <td>{{ $item['received'] }}</td>
                                        <td>
                                            <span class="badge bg-{{ $item['expected'] - $item['received'] > 0 ? 'warning' : 'success' }}">
                                                {{ $item['expected'] - $item['received'] }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-list-check me-2"></i>Available POs</h6>
            </div>
            <div class="card-body">
                @foreach(['PO-2024-001' => ['supplier' => 'ABC Suppliers Inc.', 'status' => 'Pending'], 'PO-2024-002' => ['supplier' => 'XYZ Manufacturing', 'status' => 'Partial']] as $po => $details)
                    <div class="mb-3 p-2 border rounded">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="mb-1"><code>{{ $po }}</code></h6>
                                <small class="text-muted">{{ $details['supplier'] }}</small>
                            </div>
                            <span class="badge bg-{{ $details['status'] === 'Pending' ? 'warning' : 'info' }}">
                                {{ $details['status'] }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection