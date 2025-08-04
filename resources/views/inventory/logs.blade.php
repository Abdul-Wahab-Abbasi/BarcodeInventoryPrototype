@extends('layouts.app', ['title' => 'Activity Logs'])

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-journal-text me-2"></i>Activity Logs</h2>
    <span class="badge bg-primary">{{ count($logs) }} Total Actions</span>
</div>

@if(empty($logs))
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="bi bi-journal display-1 text-muted"></i>
            <h4 class="mt-3 text-muted">No Activity Yet</h4>
            <p class="text-muted">Start using the system to see activity logs here.</p>
            <div class="mt-4">
                <a href="{{ route('transfer') }}" class="btn btn-primary me-2">Make Transfer</a>
                <a href="{{ route('receive.po') }}" class="btn btn-success me-2">Receive PO</a>
                <a href="{{ route('wholesale') }}" class="btn btn-warning">Log Sale</a>
            </div>
        </div>
    </div>
@else
    <div class="card">
        <div class="card-header">
            <div class="row align-items-center">
                <div class="col">
                    <h5 class="mb-0">All Activities</h5>
                </div>
                <div class="col-auto">
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <input type="hidden" name="clear_logs" value="1">
                        <button type="button" class="btn btn-outline-danger btn-sm" onclick="if(confirm('Clear all logs?')) { session.clear(); location.reload(); }">
                            <i class="bi bi-trash3 me-1"></i>Clear Logs
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Date/Time</th>
                            <th>Action Type</th>
                            <th>Product</th>
                            <th>SKU</th>
                            <th>Quantity</th>
                            <th>From</th>
                            <th>To</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(array_reverse($logs) as $log)
                            <tr>
                                <td>
                                    <small>
                                        {{ \Carbon\Carbon::parse($log['timestamp'])->format('M j, Y') }}<br>
                                        <strong>{{ \Carbon\Carbon::parse($log['timestamp'])->format('g:i A') }}</strong>
                                    </small>
                                </td>
                                <td>
                                    <span class="badge bg-{{ 
                                        $log['type'] === 'Transfer' ? 'primary' : 
                                        ($log['type'] === 'PO Receipt' ? 'success' : 'warning') 
                                    }}">
                                        {{ $log['type'] }}
                                    </span>
                                </td>
                                <td><strong>{{ $log['product'] }}</strong></td>
                                <td><code>{{ $log['sku'] }}</code></td>
                                <td>
                                    <span class="badge bg-secondary">{{ number_format($log['quantity']) }}</span>
                                </td>
                                <td><small>{{ $log['from_location'] }}</small></td>
                                <td><small>{{ $log['to_location'] }}</small></td>
                                <td><small class="text-muted">{{ $log['notes'] }}</small></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <h3>{{ count(array_filter($logs, fn($log) => $log['type'] === 'Transfer')) }}</h3>
                    <h6>Transfers</h6>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <h3>{{ count(array_filter($logs, fn($log) => $log['type'] === 'PO Receipt')) }}</h3>
                    <h6>PO Receipts</h6>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-warning text-dark">
                <div class="card-body text-center">
                    <h3>{{ count(array_filter($logs, fn($log) => $log['type'] === 'Wholesale Sale')) }}</h3>
                    <h6>Wholesale Sales</h6>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection

@section('scripts')
<script>
// Auto-refresh every 30 seconds if there are logs
@if(!empty($logs))
    setTimeout(() => {
        location.reload();
    }, 30000);
@endif
</script>
@endsection