@extends('layouts.master')

@section('title') Pharmacy Inventory | Dashboard @endsection

@section('contents')
    <!-- Page Header -->
    <div class="md:flex block items-center justify-between mb-6 mt-[2rem] page-header-breadcrumb">
        <div class="my-auto">
            <h5 class="page-title text-[1.3125rem] font-medium text-defaulttextcolor mb-0">Pharmacy Dashboard</h5>
            <nav>
                <ol class="flex items-center min-w-0 whitespace-nowrap">
                    <li class="text-[12px]">
                        <a class="flex items-center text-primary hover:text-primary" href="{{ route('dashboard') }}">
                            Dashboard <i class="flex-shrink-0 mx-3 overflow-visible ti ti-chevrons-right text-textmuted"></i>
                        </a>
                    </li>
                    <li class="text-[12px] text-textmuted">Overview</li>
                </ol>
            </nav>
        </div>

        <div class="flex xl:my-auto right-content align-items-center gap-2 mt-3 md:mt-0">
            <a href="{{ route('sales.create') }}" class="ti-btn ti-btn-primary-full text-white !mb-0">
                <i class="ri-shopping-cart-2-line me-1"></i> Open POS Terminal
            </a>
            @can('manage-inventory')
                <a href="{{ route('batches.create') }}" class="ti-btn ti-btn-success-full text-white !mb-0">
                    <i class="ri-inbox-archive-line me-1"></i> Receive Stock
                </a>
            @endcan
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-12 gap-x-6">
        <div class="col-span-12 xxl:col-span-3 md:col-span-6">
            <div class="box">
                <div class="box-body">
                    <div class="flex">
                        <div>
                            <p class="mb-1 font-medium text-textmuted">Sales Today</p>
                            <h4 class="mb-0 font-medium">&#8369;{{ number_format($salesTodayTotal, 2) }}</h4>
                        </div>
                        <div class="rounded-md avatar avatar-lg ms-auto">
                            <div class="avatar !h-[2.5rem] !w-[2.5rem] !mb-0 rounded-md bg-primary-gradient flex items-center justify-center">
                                <i class="bi bi-cart-check text-[1.2rem] !text-white"></i>
                            </div>
                        </div>
                    </div>
                    <div class="flex mt-2 items-center">
                        <span class="badge !text-primary !text-xs bg-primary/10 !rounded-full">{{ $salesTodayCount }} txn(s) today</span>
                        <a href="{{ route('sales.index') }}" class="mt-auto underline text-textmuted ms-auto text-xs">view sales</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-span-12 xxl:col-span-3 md:col-span-6">
            <div class="box">
                <div class="box-body">
                    <div class="flex">
                        <div>
                            <p class="mb-1 font-medium text-textmuted">Monthly Revenue</p>
                            <h4 class="mb-0 font-medium">&#8369;{{ number_format($salesMonthTotal, 2) }}</h4>
                        </div>
                        <div class="rounded-md avatar avatar-lg ms-auto">
                            <div class="avatar !h-[2.5rem] !w-[2.5rem] !mb-0 rounded-md bg-success-gradient flex items-center justify-center">
                                <i class="bi bi-cash-coin text-[1.2rem] !text-white"></i>
                            </div>
                        </div>
                    </div>
                    <div class="flex mt-2 items-center">
                        <span class="badge !text-success !text-xs bg-success/10 !rounded-full">{{ now()->format('F Y') }}</span>
                        @can('view-reports')
                            <a href="{{ route('reports.sales') }}" class="mt-auto underline text-textmuted ms-auto text-xs">sales report</a>
                        @endcan
                    </div>
                </div>
            </div>
        </div>

        <div class="col-span-12 xxl:col-span-3 md:col-span-6">
            <div class="box">
                <div class="box-body">
                    <div class="flex">
                        <div>
                            <p class="mb-1 font-medium text-textmuted">Expiring Within 30d</p>
                            <h4 class="mb-0 font-medium">{{ $expiringBatches->count() }}</h4>
                        </div>
                        <div class="rounded-md avatar avatar-lg ms-auto">
                            <div class="avatar !h-[2.5rem] !w-[2.5rem] !mb-0 rounded-md bg-warning-gradient flex items-center justify-center">
                                <i class="bi bi-clock-history text-[1.2rem] !text-white"></i>
                            </div>
                        </div>
                    </div>
                    <div class="flex mt-2 items-center">
                        <span class="badge bg-warning/10 !text-warning !text-xs !rounded-full">{{ $expiredWithStockCount }} expired batch(es)</span>
                        <a href="{{ route('batches.index', ['status' => 'expiring']) }}" class="mt-auto underline text-textmuted ms-auto text-xs">view batches</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-span-12 xxl:col-span-3 md:col-span-6">
            <div class="box">
                <div class="box-body">
                    <div class="flex">
                        <div>
                            <p class="mb-1 font-medium text-textmuted">Low-Stock Alerts</p>
                            <h4 class="mb-0 font-medium">{{ $lowStockMedicines->count() }}</h4>
                        </div>
                        <div class="rounded-md avatar avatar-lg ms-auto">
                            <div class="avatar !h-[2.5rem] !w-[2.5rem] !mb-0 rounded-md bg-danger-gradient flex items-center justify-center">
                                <i class="bi bi-exclamation-triangle text-[1.2rem] !text-white"></i>
                            </div>
                        </div>
                    </div>
                    <div class="flex mt-2 items-center">
                        <span class="badge bg-danger/10 !text-danger !text-xs !rounded-full">{{ $activeMedicinesCount }} active medicines</span>
                        <a href="{{ route('medicines.index') }}" class="mt-auto underline text-textmuted ms-auto text-xs">view catalog</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tables Row -->
    <div class="grid grid-cols-12 gap-x-6">
        <!-- Expiring Batches -->
        <div class="col-span-12 xl:col-span-6">
            <div class="box">
                <div class="box-header flex justify-between items-center">
                    <div>
                        <div class="box-title">Batches Expiring Soon (30 Days)</div>
                        <p class="text-[.75rem] mb-0 text-textmuted font-normal">FEFO prioritizes these batches automatically during sales.</p>
                    </div>
                    <a href="{{ route('batches.index', ['status' => 'expiring']) }}" class="ti-btn ti-btn-sm ti-btn-light">View All</a>
                </div>
                <div class="box-body">
                    <div class="table-responsive">
                        <table class="table ti-custom-table table-bordered w-full text-nowrap mb-0">
                            <thead class="bg-light dark:bg-black/20">
                                <tr>
                                    <th>Medicine</th>
                                    <th>Batch #</th>
                                    <th>Expiry</th>
                                    <th>Qty</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($expiringBatches as $batch)
                                    <tr>
                                        <td class="font-medium">{{ $batch->medicine->name }}</td>
                                        <td><span class="badge bg-light text-defaulttextcolor">{{ $batch->batch_number }}</span></td>
                                        <td><span class="badge bg-warning/10 text-warning">{{ $batch->expiry_date->format('M d, Y') }}</span></td>
                                        <td>{{ $batch->quantity }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-textmuted">No batches expiring within 30 days.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Low Stock Medicines -->
        <div class="col-span-12 xl:col-span-6">
            <div class="box">
                <div class="box-header flex justify-between items-center">
                    <div>
                        <div class="box-title">Low-Stock Medicines</div>
                        <p class="text-[.75rem] mb-0 text-textmuted font-normal">Active medicines at or below reorder level (excluding expired stock).</p>
                    </div>
                    <a href="{{ route('medicines.index') }}" class="ti-btn ti-btn-sm ti-btn-light">Catalog</a>
                </div>
                <div class="box-body">
                    <div class="table-responsive">
                        <table class="table ti-custom-table table-bordered w-full text-nowrap mb-0">
                            <thead class="bg-light dark:bg-black/20">
                                <tr>
                                    <th>Medicine</th>
                                    <th>Category</th>
                                    <th>Sellable Stock</th>
                                    <th>Reorder Level</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($lowStockMedicines->take(8) as $med)
                                    <tr>
                                        <td class="font-medium">{{ $med->name }}</td>
                                        <td>{{ $med->category }}</td>
                                        <td><span class="badge bg-danger/10 text-danger">{{ $med->totalSellableStock() }}</span></td>
                                        <td>{{ $med->reorder_level }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-textmuted">All active medicines are adequately stocked.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Sales -->
        <div class="col-span-12">
            <div class="box">
                <div class="box-header flex justify-between items-center">
                    <div>
                        <div class="box-title">Recent Sales Transactions</div>
                        <p class="text-[.75rem] mb-0 text-textmuted font-normal">Latest point-of-sale activity</p>
                    </div>
                    <a href="{{ route('sales.index') }}" class="ti-btn ti-btn-sm ti-btn-primary">All Sales</a>
                </div>
                <div class="box-body">
                    <div class="table-responsive">
                        <table class="table ti-custom-table table-bordered w-full text-nowrap mb-0">
                            <thead class="bg-light dark:bg-black/20">
                                <tr>
                                    <th>Sale #</th>
                                    <th>Cashier</th>
                                    <th>Payment</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recentSales as $sale)
                                    <tr>
                                        <td class="font-semibold">{{ $sale->sale_number }}</td>
                                        <td>{{ $sale->user->name }}</td>
                                        <td class="uppercase text-xs">{{ $sale->payment?->method ?? 'N/A' }}</td>
                                        <td>&#8369;{{ number_format((float) $sale->total, 2) }}</td>
                                        <td>
                                            @if ($sale->status === 'completed')
                                                <span class="badge bg-success/10 text-success">Completed</span>
                                            @elseif ($sale->status === 'cancelled')
                                                <span class="badge bg-danger/10 text-danger">Cancelled</span>
                                            @else
                                                <span class="badge bg-warning/10 text-warning">{{ ucfirst($sale->status) }}</span>
                                            @endif
                                        </td>
                                        <td>{{ $sale->created_at->format('M d, Y h:i A') }}</td>
                                        <td>
                                            <a href="{{ route('sales.show', $sale) }}" class="ti-btn ti-btn-sm ti-btn-primary">View</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4 text-textmuted">No sales recorded yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
