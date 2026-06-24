@extends('layouts.app')

@section('content')
    <div class="space-y-8">
        <div class="grid gap-4 md:grid-cols-2">
            <div class="glass-panel p-6">
                <p class="text-sm uppercase tracking-[0.35em] text-cyan-200">Total sales</p>
                <p class="mt-3 text-4xl font-bold text-white">₱{{ number_format((float) $totalSales, 2) }}</p>
            </div>
            <div class="glass-panel p-6">
                <p class="text-sm uppercase tracking-[0.35em] text-cyan-200">Total orders</p>
                <p class="mt-3 text-4xl font-bold text-white">{{ $orders->count() }}</p>
            </div>
        </div>

        <div class="glass-panel p-6">
            <div class="flex gap-1 border-b border-white/10 pb-0">
                <button class="tab-btn rounded-t-2xl px-5 py-3 text-sm font-semibold transition" data-tab="products" data-active="true">Products sold</button>
                <button class="tab-btn rounded-t-2xl px-5 py-3 text-sm font-semibold transition" data-tab="orders">Orders</button>
            </div>

            <div id="tab-products" class="tab-content mt-5">
                <table id="products-table" class="min-w-full divide-y divide-white/10 text-left text-sm">
                    <thead class="bg-white/5 text-slate-300">
                        <tr>
                            <th class="px-4 py-3">Product</th>
                            <th class="px-4 py-3">Quantity</th>
                            <th class="px-4 py-3">Sales</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10">
                        @forelse ($salesByProduct as $item)
                            <tr>
                                <td class="px-4 py-3 text-white">{{ $item['product']?->name ?? 'Unknown product' }}</td>
                                <td class="px-4 py-3 text-slate-200">{{ $item['quantity'] }}</td>
                                <td class="px-4 py-3 text-slate-200">₱{{ number_format((float) $item['sales'], 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-8 text-center text-slate-300">No sales yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div id="tab-orders" class="tab-content mt-5 hidden">
                <table id="orders-table" class="min-w-full divide-y divide-white/10 text-left text-sm">
                    <thead class="bg-white/5 text-slate-300">
                        <tr>
                            <th class="px-4 py-3">Date</th>
                            <th class="px-4 py-3">Customer</th>
                            <th class="px-4 py-3">Product</th>
                            <th class="px-4 py-3">Type</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10">
                        @forelse ($orders as $order)
                            <tr>
                                <td class="px-4 py-3 text-slate-200">{{ $order->created_at->format('M d, Y h:i A') }}</td>
                                <td class="px-4 py-3 text-white">{{ $order->customer_name }}</td>
                                <td class="px-4 py-3 text-slate-200">{{ $order->product?->name }}</td>
                                <td class="px-4 py-3 text-slate-200">{{ ucfirst($order->order_type) }}</td>
                                <td class="px-4 py-3 text-slate-200">{{ ucfirst($order->status) }}</td>
                                <td class="px-4 py-3 text-slate-200">₱{{ number_format((float) $order->total_price, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-slate-300">No orders.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.dataTables.css">
    <style>
        .glass-panel table.dataTable {
            border-collapse: collapse !important;
        }
        .glass-panel table.dataTable thead th,
        .glass-panel table.dataTable thead td {
            border-bottom: 1px solid rgba(255,255,255,0.1) !important;
            color: #cbd5e1;
            background: rgba(255,255,255,0.05);
        }
        .glass-panel table.dataTable tbody td {
            border-bottom: 1px solid rgba(255,255,255,0.05) !important;
            padding: 12px 16px;
        }
        .glass-panel table.dataTable.no-footer {
            border-bottom: 1px solid rgba(255,255,255,0.1) !important;
        }
        .glass-panel .dt-layout-row {
            margin: 0 0 12px 0;
        }
        .glass-panel .dt-search input {
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 9999px;
            background: rgba(2,6,23,0.6);
            color: #e2e8f0;
            padding: 8px 16px;
            outline: none;
        }
        .glass-panel .dt-search input:focus {
            border-color: #22d3ee;
        }
        .glass-panel .dt-length select {
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 9999px;
            background: rgba(2,6,23,0.6);
            color: #e2e8f0;
            padding: 8px 12px;
            outline: none;
        }
        .glass-panel .dt-length select:focus {
            border-color: #22d3ee;
        }
        .glass-panel .dt-paging-button {
            border-radius: 9999px !important;
            color: #cbd5e1 !important;
            background: transparent !important;
            border: 1px solid rgba(255,255,255,0.1) !important;
            margin: 0 2px;
        }
        .glass-panel .dt-paging-button:hover {
            background: rgba(255,255,255,0.1) !important;
        }
        .glass-panel .dt-paging-button.current {
            background: #22d3ee !important;
            color: #0f172a !important;
            border-color: #22d3ee !important;
        }
        .glass-panel .dt-info {
            color: #94a3b8;
            font-size: 0.875rem;
        }
        .glass-panel label {
            color: #cbd5e1;
            font-size: 0.875rem;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.2.2/js/dataTables.min.js"></script>
    <style>
        .tab-btn[data-active="true"] {
            background: rgba(255,255,255,0.08);
            color: #22d3ee;
            border: 1px solid rgba(255,255,255,0.1);
            border-bottom-color: transparent;
        }
        .tab-btn:not([data-active="true"]) {
            color: #94a3b8;
            background: transparent;
            border: 1px solid transparent;
            border-bottom-color: rgba(255,255,255,0.1);
            cursor: pointer;
        }
        .tab-btn:not([data-active="true"]):hover {
            background: rgba(255,255,255,0.04);
            color: #cbd5e1;
        }
    </style>
    <script>
        $(document).ready(function() {
            let productsTable = null;
            let ordersTable = null;

            function initProductsTable() {
                if (!productsTable) {
                    productsTable = $('#products-table').DataTable({
                        pageLength: 10,
                        language: { search: 'Filter:' },
                    });
                }
            }

            function initOrdersTable() {
                if (!ordersTable) {
                    ordersTable = $('#orders-table').DataTable({
                        order: [[0, 'desc']],
                        pageLength: 25,
                        language: { search: 'Filter:' },
                    });
                }
            }

            function switchTab(tab) {
                $('.tab-btn').attr('data-active', 'false');
                $(`.tab-btn[data-tab="${tab}"]`).attr('data-active', 'true');
                $('.tab-content').addClass('hidden');
                $(`#tab-${tab}`).removeClass('hidden');

                if (tab === 'products') {
                    initProductsTable();
                    if (productsTable) productsTable.columns.adjust().draw();
                } else {
                    initOrdersTable();
                    if (ordersTable) ordersTable.columns.adjust().draw();
                }
            }

            $('.tab-btn').on('click', function() {
                const tab = $(this).data('tab');
                switchTab(tab);
            });

            switchTab('products');
        });
    </script>
@endpush