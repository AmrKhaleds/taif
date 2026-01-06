@extends('admin.layouts.app')

@section('content')
<div class="card h-100">
    <div class="card-body">
        <div class="d-flex flex-wrap align-items-center justify-content-between mb-32">
            <div>
                <h6 class="text-lg mb-8">Order Details #{{ $order->id }}</h6>
                <p class="text-sm text-secondary-light mb-0">Complete information about this order</p>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-light text-secondary-light border-secondary-light px-16 py-8">
                    <iconify-icon icon="solar:arrow-left-linear" class="icon text-xl line-height-1 me-8"></iconify-icon>
                    Back to Orders
                </a>
                <button class="btn btn-primary-600 px-16 py-8" onclick="window.print()">
                    <iconify-icon icon="solar:printer-2-bold" class="icon text-xl line-height-1 me-8"></iconify-icon>
                    Print Order
                </button>
            </div>
        </div>
        <!-- Order Status -->
        <div class="row mb-24">
            <div class="col-12">
                <div class="bg-success-focus border border-success-main radius-8 px-24 py-16">
                    <div class="d-flex align-items-center">
                        <div class="w-40-px h-40-px bg-success-main rounded-circle d-flex align-items-center justify-content-center me-16">
                            <iconify-icon icon="solar:check-circle-bold" class="text-white text-xl"></iconify-icon>
                        </div>
                        <div>
                            <h6 class="text-md mb-0 fw-semibold text-primary-light">Order Confirmed</h6>
                            <span class="text-sm text-secondary-light">Order placed on {{ $order->created_at->format('M d, Y \\\\a\\\\t H:i A') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row gy-4">
            <div class="col-lg-8">
                <!-- Customer Information -->
                <div class="card border border-neutral-200 mb-24">
                    <div class="card-body p-24">
                        <h6 class="text-md mb-16 fw-semibold">Customer Information</h6>
                        <div class="row gy-3">
                            <div class="col-sm-6">
                                <label class="form-label fw-semibold text-primary-light text-sm mb-8">Full Name</label>
                                <p class="text-sm text-secondary-light mb-0">{{ $order->full_name }}</p>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label fw-semibold text-primary-light text-sm mb-8">Phone Number</label>
                                <p class="text-sm text-secondary-light mb-0">{{ $order->phone }}</p>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold text-primary-light text-sm mb-8">Email Address</label>
                                <p class="text-sm text-secondary-light mb-0">{{ $order->email }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Delivery Information -->
                <div class="card border border-neutral-200">
                    <div class="card-body p-24">
                        <h6 class="text-md mb-16 fw-semibold">Delivery Information</h6>
                        <div class="row gy-3">
                            <div class="col-sm-6">
                                <label class="form-label fw-semibold text-primary-light text-sm mb-8">Country</label>
                                <p class="text-sm text-secondary-light mb-0">{{ $order->countryPricing->country_name ?? 'N/A' }}</p>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label fw-semibold text-primary-light text-sm mb-8">State/Province</label>
                                <p class="text-sm text-secondary-light mb-0">{{ $order->governorate }}</p>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold text-primary-light text-sm mb-8">Full Address</label>
                                <p class="text-sm text-secondary-light mb-0">{{ $order->address }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- Order Summary -->
                <div class="card border border-neutral-200">
                    <div class="card-body p-24">
                        <h6 class="text-md mb-16 fw-semibold">Order Summary</h6>

                        <div class="bg-neutral-50 p-16 radius-8 mb-20">
                            <div class="d-flex align-items-center justify-content-between mb-12">
                                <span class="text-sm text-secondary-light">Order ID:</span>
                                <span class="text-sm fw-semibold text-primary-light">#{{ $order->id }}</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-12">
                                <span class="text-sm text-secondary-light">Order Date:</span>
                                <span class="text-sm fw-semibold text-primary-light">{{ $order->created_at->format('M d, Y') }}</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="text-sm text-secondary-light">Payment Method:</span>
                                <span class="bg-{{ $order->payment_method === 'cod' ? 'warning' : 'success' }}-focus text-{{ $order->payment_method === 'cod' ? 'warning' : 'success' }}-main px-12 py-4 rounded-pill fw-medium text-xs">
                                    {{ $order->payment_method === 'cod' ? 'Cash on Delivery' : 'Click Pay' }}
                                </span>
                            </div>
                        </div>

                        <div class="border-top border-neutral-200 pt-20">
                            <div class="d-flex align-items-center justify-content-between mb-12">
                                <span class="text-sm text-secondary-light">Service Fee:</span>
                                <span class="text-sm fw-semibold text-primary-light">{{ number_format($order->total_amount, 2) }} {{ $order->countryPricing->country_code ?? '$' }}</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-12">
                                <span class="text-sm text-secondary-light">Delivery:</span>
                                <span class="text-sm fw-semibold text-success-main">Free</span>
                            </div>
                            <div class="border-top border-neutral-200 pt-12 mt-12">
                                <div class="d-flex align-items-center justify-content-between">
                                    <span class="text-md fw-semibold text-primary-light">Total Amount:</span>
                                    <span class="text-lg fw-bold text-primary-600">{{ number_format($order->total_amount, 2) }} {{ $order->countryPricing->country_code ?? '$' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>        <!-- Action Buttons -->
        <div class="row mt-24">
            <div class="col-12">
                <div class="bg-neutral-50 p-24 radius-8">
                    <div class="d-flex flex-wrap align-items-center justify-content-center gap-3">
                        <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger-600 px-20 py-11" onclick="return confirm('Are you sure you want to delete this order? This action cannot be undone.')">
                                <iconify-icon icon="mingcute:delete-2-line" class="icon text-xl line-height-1 me-8"></iconify-icon>
                                Delete Order
                            </button>
                        </form>
                        <button class="btn btn-outline-primary-600 px-20 py-11" onclick="window.print()">
                            <iconify-icon icon="solar:printer-2-bold" class="icon text-xl line-height-1 me-8"></iconify-icon>
                            Print Order
                        </button>
                        <button class="btn btn-outline-success-600 px-20 py-11">
                            <iconify-icon icon="fluent:mail-24-regular" class="icon text-xl line-height-1 me-8"></iconify-icon>
                            Email Customer
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
