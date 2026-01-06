@extends('admin.layouts.app')

@php
    $title = 'Dashboard';
    $subTitle = 'Orders Overview';
    $script = '<script src="' . asset('assets/js/homeOneChart.js') . '"></script>';
@endphp

@section('content')
    <div class="row gy-4">
        <div class="col">
            <div class="card shadow-none border bg-gradient-start-1 h-100">
                <div class="card-body p-20">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <div>
                            <p class="fw-medium text-primary-light mb-1">Total Orders</p>
                            <h6 class="mb-0">{{ number_format($totalOrders) }}</h6>
                        </div>
                        <div class="w-50-px h-50-px bg-cyan rounded-circle d-flex justify-content-center align-items-center">
                            <iconify-icon icon="solar:bag-4-bold-duotone" class="text-white text-2xl mb-0"></iconify-icon>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card shadow-none border bg-gradient-start-2 h-100">
                <div class="card-body p-20">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <div>
                            <p class="fw-medium text-primary-light mb-1">Today's Orders</p>
                            <h6 class="mb-0">{{ number_format($todayOrders) }}</h6>
                        </div>
                        <div class="w-50-px h-50-px bg-purple rounded-circle d-flex justify-content-center align-items-center">
                            <iconify-icon icon="solar:calendar-date-bold-duotone" class="text-white text-2xl mb-0"></iconify-icon>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card shadow-none border bg-gradient-start-3 h-100">
                <div class="card-body p-20">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <div>
                            <p class="fw-medium text-primary-light mb-1">This Month</p>
                            <h6 class="mb-0">{{ number_format($thisMonthOrders) }}</h6>
                        </div>
                        <div class="w-50-px h-50-px bg-info rounded-circle d-flex justify-content-center align-items-center">
                            <iconify-icon icon="solar:chart-2-bold-duotone" class="text-white text-2xl mb-0"></iconify-icon>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- <div class="col">
            <div class="card shadow-none border bg-gradient-start-1 h-100">
                <div class="card-body p-20">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <div>
                            <p class="fw-medium text-primary-light mb-1">Total Revenue</p>
                            <h6 class="mb-0">{{ number_format($totalRevenue, 2) }}</h6>
                        </div>
                        <div class="w-50-px h-50-px bg-success rounded-circle d-flex justify-content-center align-items-center">
                            <iconify-icon icon="solar:dollar-minimalistic-bold-duotone" class="text-white text-2xl mb-0"></iconify-icon>
                        </div>
                    </div>
                </div>
            </div>
        </div> --}}

        <div class="col">
            <div class="card shadow-none border bg-gradient-start-5 h-100">
                <div class="card-body p-20">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <div>
                            <p class="fw-medium text-primary-light mb-1">Countries</p>
                            <h6 class="mb-0">{{ number_format($totalCountries) }}</h6>
                        </div>
                        <div class="w-50-px h-50-px bg-warning rounded-circle d-flex justify-content-center align-items-center">
                            <iconify-icon icon="solar:global-bold-duotone" class="text-white text-2xl mb-0"></iconify-icon>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Orders Table -->
    <div class="row gy-4 mt-1">
        <div class="col-12">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex flex-wrap align-items-center justify-content-between">
                        <h6 class="text-lg mb-0">Recent Orders</h6>
                        <a href="{{ route('admin.orders.index') }}" class="text-primary-600 hover-text-primary d-flex align-items-center gap-1">
                            View All
                            <iconify-icon icon="solar:alt-arrow-right-linear" class="icon"></iconify-icon>
                        </a>
                    </div>

                    @if($recentOrders->count() > 0)
                        <div class="table-responsive scroll-sm mt-24">
                            <table class="table bordered-table sm-table mb-0">
                                <thead>
                                    <tr>
                                        <th scope="col">Customer</th>
                                        <th scope="col">Country</th>
                                        <th scope="col">Payment Method</th>
                                        <th scope="col">Amount</th>
                                        <th scope="col">Order Date</th>
                                        <th scope="col" class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentOrders as $order)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="w-40-px h-40-px rounded-circle bg-success-focus d-flex justify-content-center align-items-center me-12">
                                                        <iconify-icon icon="solar:user-bold-duotone" class="text-success-main text-xl"></iconify-icon>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <h6 class="text-md mb-0 fw-medium">{{ $order->full_name }}</h6>
                                                        <span class="text-sm text-secondary-light fw-medium">{{ $order->email }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="text-sm fw-medium">{{ $order->countryPricing->country_name ?? 'N/A' }}</span>
                                            </td>
                                            <td>
                                                <span class="bg-{{ $order->payment_method === 'cod' ? 'warning' : 'success' }}-focus text-{{ $order->payment_method === 'cod' ? 'warning' : 'success' }}-main px-12 py-4 rounded-pill fw-medium text-sm">
                                                    {{ $order->payment_method === 'cod' ? 'Cash on Delivery' : 'Click Pay' }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="text-primary-light text-md fw-semibold">{{ number_format($order->total_amount, 2) }} {{ $order->countryPricing->country_code ?? '' }}</span>
                                            </td>
                                            <td>{{ $order->created_at->format('M d, Y') }}</td>
                                            <td class="text-center">
                                                <div class="d-flex align-items-center justify-content-center gap-1">
                                                    <a href="{{ route('admin.orders.show', $order) }}" class="w-32-px h-32-px bg-primary-light text-primary-600 rounded-circle d-inline-flex align-items-center justify-content-center">
                                                        <iconify-icon icon="iconamoon:eye-light"></iconify-icon>
                                                    </a>
                                                    <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="w-32-px h-32-px bg-danger-light text-danger-600 rounded-circle d-inline-flex align-items-center justify-content-center" onclick="return confirm('Are you sure?')">
                                                            <iconify-icon icon="mingcute:delete-2-line"></iconify-icon>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <iconify-icon icon="solar:inbox-outline" class="fs-48 text-muted"></iconify-icon>
                            <h4 class="text-muted mt-3">No Orders Yet</h4>
                            <p class="text-muted">When customers place orders, they will appear here.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
