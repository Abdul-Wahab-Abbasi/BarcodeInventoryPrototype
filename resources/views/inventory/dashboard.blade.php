@extends('layouts.app', ['title' => 'Dashboard'])

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-speedometer2 me-2"></i>Inventory Dashboard</h2>
    <div class="text-muted">{{ now()->format('M j, Y g:i A') }}</div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Total Products</h6>
                        <h3>{{ count($inventory) }}</h3>
                    </div>
                    <i class="bi bi-box-seam display-6"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Total Units</h6>
                        <h3>{{ array_sum(array_column($inventory, 'quantity')) }}</h3>
                    </div>
                    <i class="bi bi-stack display-6"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">DTC Items</h6>
                        <h3>{{ count(array_filter($inventory, fn($item) => $item['location'] === 'DTC')) }}</h3>
                    </div>
                    <i class="bi bi-shop display-6"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-dark">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Wholesale Items</h6>
                        <h3>{{ count(array_filter($inventory, fn($item) => $item['location'] === 'Wholesale')) }}</h3>
                    </div>
                    <i class="bi bi-building display-6"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-table me-2"></i>Current Inventory</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>SKU</th>
                        <th>Product Name</th>
                        <th>Location</th>
                        <th>Quantity</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($inventory as $item)
                        <tr>
                            <td><code>{{ $item['sku'] }}</code></td>
                            <td>{{ $item['name'] }}</td>
                            <td>
                                <span class="badge bg-{{ $item['location'] === 'DTC' ? 'primary' : 'secondary' }}">
                                    {{ $item['location'] }}
                                </span>
                            </td>
                            <td><strong>{{ number_format($item['quantity']) }}</strong></td>
                            <td>
                                @if($item['quantity'] > 100)
                                    <span class="badge bg-success">In Stock</span>
                                @elseif($item['quantity'] > 50)
                                    <span class="badge bg-warning">Low Stock</span>
                                @else
                                    <span class="badge bg-danger">Very Low</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection