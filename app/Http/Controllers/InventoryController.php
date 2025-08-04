<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
class InventoryController extends Controller
{
    private function getMockInventory(): array
    {
        return [
            'PROD-001' => ['name' => 'Widget Pro Max', 'sku' => 'PROD-001', 'location' => 'DTC', 'quantity' => 150],
            'PROD-002' => ['name' => 'Super Gadget', 'sku' => 'PROD-002', 'location' => 'Wholesale', 'quantity' => 75],
            'PROD-003' => ['name' => 'Premium Tool', 'sku' => 'PROD-003', 'location' => 'DTC', 'quantity' => 200],
            'PROD-004' => ['name' => 'Basic Kit', 'sku' => 'PROD-004', 'location' => 'Wholesale', 'quantity' => 300],
            'PROD-005' => ['name' => 'Advanced Set', 'sku' => 'PROD-005', 'location' => 'DTC', 'quantity' => 85],
        ];
    }

    private function getMockLocations(): array
    {
        return [
            'LOC-A1' => 'Warehouse Section A1',
            'LOC-B2' => 'Warehouse Section B2',
            'LOC-C3' => 'Warehouse Section C3',
            'LOC-DTC' => 'DTC Fulfillment Area',
            'LOC-WS' => 'Wholesale Storage',
        ];
    }

    private function getMockPOs(): array
    {
        return [
            'PO-2024-001' => [
                'po_number' => 'PO-2024-001',
                'supplier' => 'ABC Suppliers Inc.',
                'status' => 'Pending',
                'items' => [
                    'PROD-001' => ['expected' => 100, 'received' => 0],
                    'PROD-003' => ['expected' => 50, 'received' => 0],
                ]
            ],
            'PO-2024-002' => [
                'po_number' => 'PO-2024-002',
                'supplier' => 'XYZ Manufacturing',
                'status' => 'Partial',
                'items' => [
                    'PROD-002' => ['expected' => 200, 'received' => 150],
                    'PROD-004' => ['expected' => 75, 'received' => 0],
                ]
            ],
        ];
    }

    public function dashboard(): View
    {
        $inventory = $this->getMockInventory();
        return view('inventory.dashboard', compact('inventory'));
    }

    public function showTransfer(): View
    {
        $locations = $this->getMockLocations();
        return view('inventory.transfer', compact('locations'));
    }

    public function processTransfer(Request $request): RedirectResponse
    {
        $request->validate([
            'source_location' => 'required',
            'product_barcode' => 'required',
            'destination_location' => 'required',
            'quantity' => 'required|integer|min:1',
        ]);

        $inventory = $this->getMockInventory();
        $locations = $this->getMockLocations();

        // Validate barcodes exist
        if (!isset($inventory[$request->product_barcode])) {
            return back()->withErrors(['product_barcode' => 'Product not found'])->withInput();
        }

        if (!isset($locations[$request->source_location]) || !isset($locations[$request->destination_location])) {
            return back()->withErrors(['location' => 'Invalid location barcode'])->withInput();
        }

        // Log the transfer
        $transfer = [
            'timestamp' => now()->format('Y-m-d H:i:s'),
            'type' => 'Transfer',
            'product' => $inventory[$request->product_barcode]['name'],
            'sku' => $request->product_barcode,
            'quantity' => $request->quantity,
            'from_location' => $locations[$request->source_location],
            'to_location' => $locations[$request->destination_location],
            'notes' => "Transferred {$request->quantity} units from {$locations[$request->source_location]} to {$locations[$request->destination_location]}"
        ];

        $logs = session('inventory_logs', []);
        $logs[] = $transfer;
        session(['inventory_logs' => $logs]);

        return back()->with('success', "Transfer successful: {$request->quantity} units of {$inventory[$request->product_barcode]['name']} from {$locations[$request->source_location]} to {$locations[$request->destination_location]}");
    }

    public function showReceivePO(): View
    {
        $pos = $this->getMockPOs();
        return view('inventory.receive-po', compact('pos'));
    }

    public function processReceivePO(Request $request): RedirectResponse
    {
        $request->validate([
            'po_barcode' => 'required',
            'product_barcode' => 'required',
            'quantity' => 'required|integer|min:1',
        ]);

        $pos = $this->getMockPOs();
        $inventory = $this->getMockInventory();

        if (!isset($pos[$request->po_barcode])) {
            return back()->withErrors(['po_barcode' => 'PO not found'])->withInput();
        }

        if (!isset($inventory[$request->product_barcode])) {
            return back()->withErrors(['product_barcode' => 'Product not found'])->withInput();
        }

        $po = $pos[$request->po_barcode];
        
        if (!isset($po['items'][$request->product_barcode])) {
            return back()->withErrors(['product_barcode' => 'Product not found in this PO'])->withInput();
        }

        // Log the receipt
        $receipt = [
            'timestamp' => now()->format('Y-m-d H:i:s'),
            'type' => 'PO Receipt',
            'product' => $inventory[$request->product_barcode]['name'],
            'sku' => $request->product_barcode,
            'quantity' => $request->quantity,
            'from_location' => $po['supplier'],
            'to_location' => 'Receiving',
            'notes' => "Received {$request->quantity} units for PO {$request->po_barcode}"
        ];

        $logs = session('inventory_logs', []);
        $logs[] = $receipt;
        session(['inventory_logs' => $logs]);

        return back()->with('success', "Receipt successful: {$request->quantity} units of {$inventory[$request->product_barcode]['name']} received for PO {$request->po_barcode}")->with('po_details', $po);
    }

    public function showWholesale(): View
    {
        return view('inventory.wholesale');
    }

    public function processWholesale(Request $request): RedirectResponse
    {
        $request->validate([
            'product_barcode' => 'required',
            'quantity' => 'required|integer|min:1',
            'customer_name' => 'nullable|string|max:255',
        ]);

        $inventory = $this->getMockInventory();

        if (!isset($inventory[$request->product_barcode])) {
            return back()->withErrors(['product_barcode' => 'Product not found'])->withInput();
        }

        // Log the wholesale sale
        $sale = [
            'timestamp' => now()->format('Y-m-d H:i:s'),
            'type' => 'Wholesale Sale',
            'product' => $inventory[$request->product_barcode]['name'],
            'sku' => $request->product_barcode,
            'quantity' => $request->quantity,
            'from_location' => 'Wholesale',
            'to_location' => $request->customer_name ?: 'Wholesale Customer',
            'notes' => "Wholesale sale: {$request->quantity} units" . ($request->customer_name ? " to {$request->customer_name}" : '')
        ];

        $logs = session('inventory_logs', []);
        $logs[] = $sale;
        session(['inventory_logs' => $logs]);

        return back()->with('success', "Wholesale sale logged: {$request->quantity} units of {$inventory[$request->product_barcode]['name']}" . ($request->customer_name ? " to {$request->customer_name}" : ''));
    }

    public function showLogs(): View
    {
        $logs = session('inventory_logs', []);
        return view('inventory.logs', compact('logs'));
    }
}
