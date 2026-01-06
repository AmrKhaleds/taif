@extends('admin.layouts.app')
@php
    $title = 'Orders';
    $subTitle = 'Orders';
@endphp

@section('content')
    <div class="card h-100 p-0 radius-12">
        <div
            class="card-header border-bottom bg-base py-16 px-24 d-flex align-items-center flex-wrap gap-3 justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <h5 class="mb-0">Orders List</h5>
            </div>
        </div>
        <div class="card-body p-24">

            <div class="table-responsive scroll-sm">
                <table class="table bordered-table sm-table mb-0">
                    <thead>
                        <tr>
                            <th>S.L</th>
                            <th>Order Date</th>
                            <th>Customer</th>
                            <th>Contact</th>
                            <th>Country</th>
                            <th>Payment</th>
                            <th>Amount</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($orders as $order)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $order->created_at->format('d M Y') }}</td>
                                <td>{{ $order->full_name }}</td>
                                <td>{{ $order->email }}</td>
                                <td>{{ $order->countryPricing->country_name ?? 'N/A' }}</td>
                                <td>
                                    <span class="bg-{{ $order->payment_method === 'cod' ? 'warning' : 'success' }}-focus text-{{ $order->payment_method === 'cod' ? 'warning' : 'success' }}-main px-12 py-4 rounded-pill fw-medium text-xs">
                                        {{ $order->payment_method === 'cod' ? 'COD' : 'Online' }}
                                    </span>
                                </td>
                                <td>{{ number_format($order->total_amount, 2) }} {{ $order->countryPricing->country_code ?? '$' }}</td>
                                <td class="text-center">
                                    <div class="d-flex align-items-center gap-10 justify-content-center">
                                        <a href="{{ route('admin.orders.show', $order) }}"
                                            class="bg-success-focus text-success-600 bg-hover-success-200 fw-medium w-40-px h-40-px d-flex justify-content-center align-items-center rounded-circle">
                                            <iconify-icon icon="lucide:eye" class="menu-icon"></iconify-icon>
                                        </a>
                                        <form action="{{ route('admin.orders.destroy', $order) }}" method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this order?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="bg-danger-focus bg-hover-danger-200 text-danger-600 fw-medium w-40-px h-40-px d-flex justify-content-center align-items-center rounded-circle border-0">
                                                <iconify-icon icon="fluent:delete-24-regular" class="menu-icon"></iconify-icon>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted">No orders found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mt-24">
                <span>
                    Showing {{ $orders->firstItem() ?? 0 }} to {{ $orders->lastItem() ?? 0 }} of {{ $orders->total() ?? 0 }} entries
                </span>
                {{ $orders->links() }}
            </div>
        </div>
    </div>
@endsection
