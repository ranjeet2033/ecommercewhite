@extends('layouts.admin')

@section('title', 'Dashboard Overview')

@section('content')
<!-- Quick Actions Toolbar -->
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Store Performance</h4>
        <p class="text-muted small mb-0">Real-time overview of orders, revenue, catalog inventory, and customer activity.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-sky btn-sm rounded-3 px-3 py-2">
            <i class="fas fa-bag-shopping me-1"></i> Manage Orders
        </a>
        <a href="{{ route('admin.banners.index') }}" class="btn btn-outline-secondary btn-sm rounded-3 px-3 py-2">
            <i class="fas fa-panorama me-1"></i> Hero Banners
        </a>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm rounded-3 px-3 py-2">
            <i class="fas fa-plus me-1"></i> Add Streetwear Item
        </a>
    </div>
</div>

<!-- Key Performance Metrics (Top Row) -->
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card h-100 mb-0">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <span class="text-uppercase text-muted fw-semibold" style="font-size: 0.72rem; letter-spacing: 0.05em;">Today's Revenue</span>
                        <h3 class="fw-bold mb-0 mt-1 text-gold">₹{{ number_format($todaySales, 2) }}</h3>
                    </div>
                    <div class="rounded-3 d-flex align-items-center justify-content-center" style="width:42px;height:42px;background:rgba(56,189,248,0.12);color:#38bdf8;">
                        <i class="fas fa-indian-rupee-sign"></i>
                    </div>
                </div>
                <span class="badge bg-success bg-opacity-15 text-success px-2 py-1" style="font-size: 0.7rem;"><i class="fas fa-arrow-up me-1"></i>Live Storefront Feed</span>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card h-100 mb-0">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <span class="text-uppercase text-muted fw-semibold" style="font-size: 0.72rem; letter-spacing: 0.05em;">Monthly Revenue</span>
                        <h3 class="fw-bold mb-0 mt-1">₹{{ number_format($monthlySales, 2) }}</h3>
                    </div>
                    <div class="rounded-3 d-flex align-items-center justify-content-center" style="width:42px;height:42px;background:rgba(37,99,235,0.15);color:#60a5fa;">
                        <i class="fas fa-chart-area"></i>
                    </div>
                </div>
                <span class="text-muted small">Yearly: <strong>₹{{ number_format($yearlySales, 0) }}</strong></span>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card h-100 mb-0">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <span class="text-uppercase text-muted fw-semibold" style="font-size: 0.72rem; letter-spacing: 0.05em;">Avg. Order Value</span>
                        <h3 class="fw-bold mb-0 mt-1">₹{{ number_format($averageOrderValue, 2) }}</h3>
                    </div>
                    <div class="rounded-3 d-flex align-items-center justify-content-center" style="width:42px;height:42px;background:rgba(16,185,129,0.14);color:#34d399;">
                        <i class="fas fa-receipt"></i>
                    </div>
                </div>
                <span class="text-muted small">Paid Revenue: <strong>₹{{ number_format($totalRevenue, 0) }}</strong></span>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card h-100 mb-0">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <span class="text-uppercase text-muted fw-semibold" style="font-size: 0.72rem; letter-spacing: 0.05em;">Conversion Rate</span>
                        <h3 class="fw-bold mb-0 mt-1">{{ $conversionRate }}%</h3>
                    </div>
                    <div class="rounded-3 d-flex align-items-center justify-content-center" style="width:42px;height:42px;background:rgba(139,92,246,0.15);color:#a78bfa;">
                        <i class="fas fa-bolt"></i>
                    </div>
                </div>
                <span class="text-muted small">Catalog: <strong>{{ $productsCount }}</strong> active products</span>
            </div>
        </div>
    </div>
</div>

<!-- Men / Women Catalog Section Breakdown -->
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card mb-0 border-primary border-opacity-25">
            <div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-2 py-3">
                <div>
                    <span class="badge bg-primary mb-1">MEN SECTION</span>
                    <div class="fw-bold fs-6">{{ $menProductsCount ?? 0 }} Drops · {{ $menCategoriesCount ?? 0 }} Categories</div>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.section.switch', 'men') }}" class="btn btn-sm {{ ($adminGender ?? 'all') === 'men' ? 'btn-primary' : 'btn-outline-primary' }} rounded-pill px-3">Filter Men Admin</a>
                    <a href="{{ route('home', ['gender' => 'men']) }}" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill px-3"><i class="fas fa-external-link-alt"></i></a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card mb-0 border-danger border-opacity-25">
            <div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-2 py-3">
                <div>
                    <span class="badge bg-danger mb-1">WOMEN SECTION</span>
                    <div class="fw-bold fs-6">{{ $womenProductsCount ?? 0 }} Drops · {{ $womenCategoriesCount ?? 0 }} Categories</div>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.section.switch', 'women') }}" class="btn btn-sm {{ ($adminGender ?? 'all') === 'women' ? 'btn-danger' : 'btn-outline-danger' }} rounded-pill px-3">Filter Women Admin</a>
                    <a href="{{ route('home', ['gender' => 'women']) }}" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill px-3"><i class="fas fa-external-link-alt"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Order Statuses & Inventory Strip -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-xl-2">
        <a href="{{ route('admin.orders.index') }}" class="card text-center py-3 mb-0 text-decoration-none">
            <div class="card-body py-1">
                <h4 class="fw-bold mb-1 text-info">{{ $ordersCount }}</h4>
                <span class="text-muted small text-uppercase fw-semibold" style="font-size:0.68rem;">Total Orders</span>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <a href="{{ route('admin.orders.index') }}" class="card text-center py-3 mb-0 text-decoration-none">
            <div class="card-body py-1">
                <h4 class="fw-bold mb-1 text-warning">{{ $pendingOrders }}</h4>
                <span class="text-muted small text-uppercase fw-semibold" style="font-size:0.68rem;">Pending</span>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <a href="{{ route('admin.orders.index') }}" class="card text-center py-3 mb-0 text-decoration-none">
            <div class="card-body py-1">
                <h4 class="fw-bold mb-1 text-success">{{ $deliveredOrders }}</h4>
                <span class="text-muted small text-uppercase fw-semibold" style="font-size:0.68rem;">Delivered</span>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <a href="{{ route('admin.orders.index') }}" class="card text-center py-3 mb-0 text-decoration-none">
            <div class="card-body py-1">
                <h4 class="fw-bold mb-1 text-danger">{{ $cancelledOrders }}</h4>
                <span class="text-muted small text-uppercase fw-semibold" style="font-size:0.68rem;">Cancelled</span>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <a href="{{ route('admin.customers.index') }}" class="card text-center py-3 mb-0 text-decoration-none">
            <div class="card-body py-1">
                <h4 class="fw-bold mb-1 text-primary">{{ $customersCount }}</h4>
                <span class="text-muted small text-uppercase fw-semibold" style="font-size:0.68rem;">Customers</span>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <a href="{{ route('admin.products.index') }}" class="card text-center py-3 mb-0 text-decoration-none">
            <div class="card-body py-1">
                <h4 class="fw-bold mb-1 {{ $lowStockCount > 0 ? 'text-danger' : 'text-secondary' }}">{{ $lowStockCount }}</h4>
                <span class="text-muted small text-uppercase fw-semibold" style="font-size:0.68rem;">Low Stock SKU</span>
            </div>
        </a>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-4 mb-4">
    <div class="col-xl-8">
        <div class="card h-100 mb-0">
            <div class="card-header d-flex align-items-center justify-content-between">
                <div>
                    <h5 class="card-title mb-0 fw-bold">Revenue &amp; Order Volume</h5>
                    <small class="text-muted">Monthly breakdown for {{ date('Y') }}</small>
                </div>
                <span class="badge bg-primary bg-opacity-15 text-info px-3 py-2 rounded-pill font-monospace">Annual Analytics</span>
            </div>
            <div class="card-body">
                <div style="height: 330px;">
                    <canvas id="performanceChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card h-100 mb-0">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0 fw-bold">Low Stock Alerts</h5>
                <a href="{{ route('admin.products.index') }}" class="small text-info text-decoration-none fw-semibold">Catalog →</a>
            </div>
            <div class="card-body">
                @if($lowStockProducts->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($lowStockProducts as $variant)
                            <div class="list-group-item bg-transparent d-flex justify-content-between align-items-center px-0 border-secondary border-opacity-25">
                                <div class="pe-2">
                                    <h6 class="mb-0 fw-semibold" style="font-size: 0.86rem;">{{ $variant->product->name ?? 'Unknown Product' }}</h6>
                                    <small class="text-muted font-monospace" style="font-size: 0.72rem;">{{ $variant->sku }} · Size {{ $variant->size }}</small>
                                </div>
                                <span class="badge bg-danger bg-opacity-20 text-danger rounded-pill px-2 py-1">{{ $variant->stock }} left</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5 text-muted">
                        <i class="fas fa-circle-check text-success fs-1 mb-3"></i>
                        <p class="mb-0 small">All streetwear SKUs are well stocked.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Tables & Activity Row -->
<div class="row g-4">
    <div class="col-xl-7">
        <div class="card h-100 mb-0">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0 fw-bold">Recent Orders</h5>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-sky rounded-3 px-3">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Order #</th>
                                <th>Customer</th>
                                <th>Status</th>
                                <th>Total</th>
                                <th class="pe-4 text-end">View</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentOrders as $order)
                                <tr>
                                    <td class="ps-4 fw-semibold font-monospace text-gold">{{ $order->order_number }}</td>
                                    <td>
                                        <div class="fw-medium">{{ $order->customer->first_name ?? 'Guest' }} {{ $order->customer->last_name ?? '' }}</div>
                                        <small class="text-muted">{{ $order->customer->email ?? '' }}</small>
                                    </td>
                                    <td>
                                        @if($order->status === 'delivered')
                                            <span class="badge bg-success bg-opacity-20 text-success px-2 py-1 rounded-pill">Delivered</span>
                                        @elseif($order->status === 'pending')
                                            <span class="badge bg-warning bg-opacity-20 text-warning px-2 py-1 rounded-pill">Pending</span>
                                        @elseif($order->status === 'cancelled')
                                            <span class="badge bg-danger bg-opacity-20 text-danger px-2 py-1 rounded-pill">Cancelled</span>
                                        @else
                                            <span class="badge bg-info bg-opacity-20 text-info px-2 py-1 rounded-pill">{{ ucfirst($order->status) }}</span>
                                        @endif
                                    </td>
                                    <td class="fw-bold">₹{{ number_format($order->total, 2) }}</td>
                                    <td class="pe-4 text-end">
                                        <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-outline-secondary rounded-circle" title="View Order">
                                            <i class="fas fa-eye text-info"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">No orders recorded yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-5">
        <div class="card h-100 mb-0">
            <div class="card-header">
                <h5 class="card-title mb-0 fw-bold">Customers &amp; Audit Activity</h5>
            </div>
            <div class="card-body">
                <ul class="nav nav-pills mb-3 gap-2" id="pills-tab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active btn-sm py-1 px-3" id="pills-customers-tab" data-bs-toggle="pill" data-bs-target="#pills-customers" type="button">Recent Customers</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link btn-sm py-1 px-3" id="pills-logs-tab" data-bs-toggle="pill" data-bs-target="#pills-logs" type="button">System Logs</button>
                    </li>
                </ul>
                <div class="tab-content" id="pills-tabContent">
                    <div class="tab-pane fade show active" id="pills-customers" role="tabpanel">
                        <div class="d-flex flex-column gap-3 mt-2">
                            @forelse($recentCustomers as $customer)
                                <div class="d-flex align-items-center justify-content-between p-2 rounded-3 border border-secondary border-opacity-10">
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($customer->first_name . ' ' . $customer->last_name) }}&background=2563eb&color=fff&bold=true" alt="Avatar" class="rounded-circle" width="38" height="38">
                                        <div>
                                            <h6 class="mb-0 fw-semibold" style="font-size: 0.88rem;">{{ $customer->first_name }} {{ $customer->last_name }}</h6>
                                            <small class="text-muted">{{ $customer->email }}</small>
                                        </div>
                                    </div>
                                    <span class="badge bg-primary bg-opacity-15 text-info font-monospace">{{ $customer->reward_points }} pts</span>
                                </div>
                            @empty
                                <div class="text-center py-4 text-muted">No customers found.</div>
                            @endforelse
                        </div>
                    </div>
                    
                    <div class="tab-pane fade" id="pills-logs" role="tabpanel">
                        <div class="mt-2">
                            @forelse($recentActivity as $log)
                                <div class="mb-3 d-flex gap-3 align-items-start pb-2 border-bottom border-secondary border-opacity-10">
                                    <div class="mt-1"><i class="fas fa-circle-dot text-info"></i></div>
                                    <div>
                                        <h6 class="mb-0 fw-semibold" style="font-size: 0.84rem;">{{ $log->user->name ?? 'System' }} — {{ $log->action }}</h6>
                                        <small class="text-muted d-block" style="font-size: 0.75rem;">{{ $log->details }} · {{ $log->ip_address }}</small>
                                        <span class="text-muted" style="font-size: 0.7rem;">{{ $log->created_at->diffForHumans() }}</span>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-4 text-muted">No system activity logs yet.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('performanceChart').getContext('2d');
        const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
        const gridColor = isDark ? 'rgba(148, 163, 184, 0.08)' : 'rgba(15, 23, 42, 0.06)';
        const textColor = isDark ? '#94a3b8' : '#475569';

        const gradient = ctx.createLinearGradient(0, 0, 0, 320);
        gradient.addColorStop(0, 'rgba(56, 189, 248, 0.28)');
        gradient.addColorStop(1, 'rgba(56, 189, 248, 0.0)');
        
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [
                    {
                        type: 'line',
                        label: 'Sales Revenue (₹)',
                        data: {!! json_encode($chartSales) !!},
                        borderColor: '#38bdf8',
                        backgroundColor: gradient,
                        borderWidth: 2.5,
                        pointBackgroundColor: '#38bdf8',
                        pointRadius: 3,
                        tension: 0.35,
                        fill: true,
                        yAxisID: 'y'
                    },
                    {
                        type: 'bar',
                        label: 'Order Count',
                        data: {!! json_encode($chartOrders) !!},
                        backgroundColor: 'rgba(37, 99, 235, 0.35)',
                        hoverBackgroundColor: '#2563eb',
                        borderRadius: 6,
                        borderWidth: 0,
                        yAxisID: 'y1'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        labels: { color: textColor, font: { family: 'Inter', size: 12 } }
                    }
                },
                scales: {
                    x: {
                        grid: { color: gridColor },
                        ticks: { color: textColor, font: { family: 'Inter' } }
                    },
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        grid: { color: gridColor },
                        ticks: { color: textColor, font: { family: 'Inter' } }
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        grid: { drawOnChartArea: false },
                        ticks: { color: textColor, font: { family: 'Inter' } }
                    }
                }
            }
        });
    });
</script>
@endpush
