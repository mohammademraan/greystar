@extends('user.layout.app-master')
@section('title', 'Transaction History - Greystar')
@section('body_class', 'wallet-dashboard-body')

@section('content')
<!-- ==========================================================================
     TRANSACTION HISTORY APP (Matching Dashboard Visual Architecture & Blue Theme)
     ========================================================================== -->
<div class="gs-wallet-app-wrapper">
    <div class="gs-wallet-app-container">

        <!-- 1. Top Header Bar -->
        <header class="gs-wallet-header">
            <div class="d-flex align-items-center gap-2">
                <a href="{{ url('/dashboard') }}" class="gs-wallet-btn-icon gs-back-btn" aria-label="Back to Dashboard" title="Back to Dashboard">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="15 18 9 12 15 6"></polyline>
                    </svg>
                </a>
                <div class="gs-wallet-user-info">
                    <h1 class="gs-wallet-greeting" style="font-size: 21px;">History</h1>
                    <p class="gs-wallet-subgreeting">Allocation & Transaction Records</p>
                </div>
            </div>

            <div class="gs-wallet-header-actions">
                <!-- Support Link Button -->
                <a href="{{ url('/support') }}" class="gs-wallet-btn-icon" aria-label="Customer Support" title="Customer Support">
                    <svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 18v-6a9 9 0 0 1 18 0v6"></path>
                        <path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"></path>
                    </svg>
                </a>

                <!-- User Profile Link Button -->
                <a href="{{ url('/profile') }}" class="gs-wallet-btn-icon" aria-label="User Profile" title="View Profile">
                    @include('user.layout.profile-photo-icon', ['size' => 21, 'stroke' => 2.2])
                </a>
            </div>
        </header>

        <!-- Flash Messages -->
        @if (session('success'))
            <div class="gs-modern-toast gs-toast-success alert alert-dismissible fade show" role="alert">
                <div class="gs-toast-inner">
                    <div class="gs-toast-icon-wrap">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                    </div>
                    <div class="gs-toast-content">
                        <div class="gs-toast-kicker">Success</div>
                        <div class="gs-toast-msg">{{ session('success') }}</div>
                    </div>
                    <button type="button" class="gs-toast-close" data-bs-dismiss="alert" aria-label="Close">
                        <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </div>
            </div>
        @endif
        @if (session('error'))
            <div class="gs-modern-toast gs-toast-danger alert alert-dismissible fade show" role="alert">
                <div class="gs-toast-inner">
                    <div class="gs-toast-icon-wrap">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                            <line x1="12" y1="9" x2="12" y2="13"></line>
                            <line x1="12" y1="17" x2="12.01" y2="17"></line>
                        </svg>
                    </div>
                    <div class="gs-toast-content">
                        <div class="gs-toast-kicker">Attention</div>
                        <div class="gs-toast-msg">{{ session('error') }}</div>
                    </div>
                    <button type="button" class="gs-toast-close" data-bs-dismiss="alert" aria-label="Close">
                        <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </div>
            </div>
        @endif

        <!-- Quick Summary & Short-Cut Chips -->
        <div class="gs-history-chips-row mb-3">
            <a href="{{ url('/recharge-history') }}" class="gs-history-chip">
                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                Deposit History
            </a>
            <a href="{{ url('/redemption-history') }}" class="gs-history-chip">
                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"></rect><line x1="2" y1="10" x2="22" y2="10"></line></svg>
                Withdrawal History
            </a>
            <a href="{{ url('/data-optimization') }}" class="gs-history-chip">
                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><polygon points="5 3 19 12 5 21 5 3"></polygon></svg>
                Property Optimization
            </a>
        </div>

        <!-- 2. Segmented Pill Tabs Navigation -->
        <div class="gs-history-tabs-wrap mb-3">
            <button class="gs-history-tab active" onclick="switchHistoryTab('all', this)">All</button>
            <button class="gs-history-tab" onclick="switchHistoryTab('pending', this)">
                Pending
                @if ($oneIncompleteOrder)
                    <span class="gs-tab-count-badge">1</span>
                @endif
            </button>
            <button class="gs-history-tab" onclick="switchHistoryTab('completed', this)">
                Completed
                @if ($completedOrders->isNotEmpty())
                    <span class="gs-tab-count-badge">{{ $completedOrders->count() }}</span>
                @endif
            </button>
            <button class="gs-history-tab" onclick="switchHistoryTab('undone', this)">Undone</button>
        </div>

        <!-- 3. Tab Contents -->
        <div class="gs-history-content-area">

            <!-- TAB 1: ALL RECORDS -->
            <div id="tabAll" class="gs-history-tab-pane active">
                @if ($oneIncompleteOrder || $completedOrders->isNotEmpty() || $onHoldOrders->isNotEmpty())

                    {{-- Pending Order Card --}}
                    @if ($oneIncompleteOrder)
                        @php
                            $commissionRate = in_array($oneIncompleteOrder->orderList->id, $selectedOrderIds ?? []) ? 0.19 : (($membership->commission ?? 0.9) / 100);
                            $commission = ($oneIncompleteOrder->orderList->price ?? 0) * $commissionRate;
                            $orderPrice = $oneIncompleteOrder->orderList->price ?? 0;
                            $totalSettlement = $orderPrice + $commission;
                            $isOverpriced = ($orderPrice > $funds);
                        @endphp
                        <div class="gs-order-item-wrap mb-3">
                            <div class="gs-order-item-header">
                                <span class="gs-order-time">
                                    <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                                    {{ $oneIncompleteOrder->created_at->format('Y-m-d H:i') }}
                                </span>
                                <span class="gs-status-badge gs-status-pending">
                                    <span class="gs-badge-pulse"></span>
                                    Pending Evaluation
                                </span>
                            </div>

                            <div class="gs-order-card">
                                <div class="gs-order-card-body">
                                    <div class="gs-order-thumb-wrap">
                                        @if(isset($oneIncompleteOrder->orderList->image))
                                            <img src="{{ asset('OrderImages/' . $oneIncompleteOrder->orderList->image) }}" alt="Order" class="gs-order-thumb" onerror="this.onerror=null; this.src='{{ asset('assets/images/photos/blog/1.jpg') }}';">
                                        @else
                                            <img src="{{ asset('assets/images/photos/blog/1.jpg') }}" alt="Order" class="gs-order-thumb">
                                        @endif
                                        <span class="gs-thumb-lot-badge">#{{ $oneIncompleteOrder->order_id }}</span>
                                    </div>
                                    <div class="gs-order-info">
                                        <div class="d-flex align-items-center justify-content-between gap-1 mb-1">
                                            <h3 class="gs-order-title">{{ $oneIncompleteOrder->orderList->title ?? 'Property Asset' }}</h3>
                                        </div>
                                        <div class="gs-order-stars mb-2">
                                            <i class="fa fa-star text-warning"></i>
                                            <i class="fa fa-star text-warning"></i>
                                            <i class="fa fa-star text-warning"></i>
                                            <i class="fa fa-star text-warning"></i>
                                            <i class="fa fa-star text-warning"></i>
                                            <span class="gs-stars-text">5.0 Algorithm Score</span>
                                        </div>
                                        <div class="gs-order-metrics-grid">
                                            <div class="gs-order-metric">
                                                <span class="gs-metric-caption">Asset Price</span>
                                                <span class="gs-metric-figure">${{ number_format($orderPrice, 2) }}</span>
                                            </div>
                                            <div class="gs-order-metric">
                                                <span class="gs-metric-caption">Yield Profit</span>
                                                <span class="gs-metric-figure text-success">+${{ number_format($commission, 2) }}</span>
                                            </div>
                                            <div class="gs-order-metric">
                                                <span class="gs-metric-caption">Total Return</span>
                                                <span class="gs-metric-figure" style="color: #0077D4;">${{ number_format($totalSettlement, 2) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="gs-order-card-footer">
                                    <form method="POST" action="{{ $isOverpriced ? route('support') : route('submit.order') }}" class="w-100">
                                        @csrf
                                        <input type="hidden" name="order_id" value="{{ $oneIncompleteOrder->order_id }}">
                                        <input type="hidden" name="commission" value="{{ $commission }}">
                                        <button type="submit" class="gs-btn-card-submit {{ $isOverpriced ? 'gs-btn-card-warning' : '' }}">
                                            <span>{{ $isOverpriced ? 'Contact Support to Top Up' : 'Submit Evaluation & Settle' }}</span>
                                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Completed Orders --}}
                    @foreach ($completedOrders as $order)
                        <div class="gs-order-item-wrap mb-3">
                            <div class="gs-order-item-header">
                                <span class="gs-order-time">
                                    <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                                    {{ $order['created_at'] }}
                                </span>
                                <span class="gs-status-badge gs-status-completed">
                                    <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.8"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                    Settled & Paid
                                </span>
                            </div>

                            <div class="gs-order-card">
                                <div class="gs-order-card-body">
                                    <div class="gs-order-thumb-wrap">
                                        @if(isset($order['image']))
                                            <img src="{{ asset('OrderImages/' . $order['image']) }}" alt="Order" class="gs-order-thumb" onerror="this.onerror=null; this.src='{{ asset('assets/images/photos/blog/1.jpg') }}';">
                                        @else
                                            <img src="{{ asset('assets/images/photos/blog/1.jpg') }}" alt="Order" class="gs-order-thumb">
                                        @endif
                                    </div>
                                    <div class="gs-order-info">
                                        <h3 class="gs-order-title">{{ $order['title'] ?? 'Verified Asset' }}</h3>
                                        <div class="gs-order-stars mb-2">
                                            <i class="fa fa-star text-warning"></i>
                                            <i class="fa fa-star text-warning"></i>
                                            <i class="fa fa-star text-warning"></i>
                                            <i class="fa fa-star text-warning"></i>
                                            <i class="fa fa-star text-warning"></i>
                                            <span class="gs-stars-text">5.0 Appraisal</span>
                                        </div>
                                        <div class="gs-order-metrics-grid">
                                            <div class="gs-order-metric">
                                                <span class="gs-metric-caption">Asset Price</span>
                                                <span class="gs-metric-figure">${{ number_format($order['price'] ?? 0, 2) }}</span>
                                            </div>
                                            <div class="gs-order-metric">
                                                <span class="gs-metric-caption">Yield Profit</span>
                                                <span class="gs-metric-figure text-success">+${{ number_format($order['commission'] ?? 0, 2) }}</span>
                                            </div>
                                            <div class="gs-order-metric">
                                                <span class="gs-metric-caption">Total Value</span>
                                                <span class="gs-metric-figure" style="color: #0A2245;">${{ number_format($order['totalPrice'] ?? 0, 2) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    {{-- On-Hold / Undone Orders --}}
                    @foreach ($onHoldOrders as $order)
                        <div class="gs-order-item-wrap mb-3">
                            <div class="gs-order-item-header">
                                <span class="gs-order-time">
                                    <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                                    {{ $order['created_at'] }}
                                </span>
                                <span class="gs-status-badge gs-status-undone">
                                    <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.8"><rect x="6" y="4" width="4" height="16"></rect><rect x="14" y="4" width="4" height="16"></rect></svg>
                                    Undone
                                </span>
                            </div>

                            <div class="gs-order-card">
                                <div class="gs-order-card-body">
                                    <div class="gs-order-thumb-wrap">
                                        @if(isset($order['image']))
                                            <img src="{{ asset('OrderImages/' . $order['image']) }}" alt="Order" class="gs-order-thumb" onerror="this.onerror=null; this.src='{{ asset('assets/images/photos/blog/1.jpg') }}';">
                                        @else
                                            <img src="{{ asset('assets/images/photos/blog/1.jpg') }}" alt="Order" class="gs-order-thumb">
                                        @endif
                                    </div>
                                    <div class="gs-order-info">
                                        <h3 class="gs-order-title">{{ $order['title'] ?? 'Asset' }}</h3>
                                        <div class="gs-order-metrics-grid mt-2">
                                            <div class="gs-order-metric">
                                                <span class="gs-metric-caption">Asset Price</span>
                                                <span class="gs-metric-figure">${{ number_format($order['price'] ?? 0, 2) }}</span>
                                            </div>
                                            <div class="gs-order-metric">
                                                <span class="gs-metric-caption">Commission</span>
                                                <span class="gs-metric-figure text-success">+${{ number_format($order['commission'] ?? 0, 2) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                @else
                    <div class="gs-history-empty-card">
                        <div class="gs-history-empty-icon">
                            <svg viewBox="0 0 24 24" width="40" height="40" fill="none" stroke="#94A3B8" stroke-width="1.8"><rect x="3" y="4" width="18" height="16" rx="2"></rect><line x1="8" y1="9" x2="16" y2="9"></line><line x1="8" y1="13" x2="14" y2="13"></line><line x1="8" y1="17" x2="11" y2="17"></line></svg>
                        </div>
                        <h4 class="gs-history-empty-title">No Records Found</h4>
                        <p class="gs-history-empty-desc">You do not have any property allocations or completed records at this time.</p>
                        <a href="{{ url('/data-optimization') }}" class="gs-btn-empty-action">
                            <span>Go to Properties Optimization</span>
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
                        </a>
                    </div>
                @endif
            </div>

            <!-- TAB 2: PENDING ONLY -->
            <div id="tabPending" class="gs-history-tab-pane" style="display: none;">
                @if ($oneIncompleteOrder)
                    @php
                        $commissionRate = in_array($oneIncompleteOrder->orderList->id, $selectedOrderIds ?? []) ? 0.19 : (($membership->commission ?? 0.9) / 100);
                        $commission = ($oneIncompleteOrder->orderList->price ?? 0) * $commissionRate;
                        $orderPrice = $oneIncompleteOrder->orderList->price ?? 0;
                        $totalSettlement = $orderPrice + $commission;
                        $isOverpriced = ($orderPrice > $funds);
                    @endphp
                    <div class="gs-order-item-wrap mb-3">
                        <div class="gs-order-item-header">
                            <span class="gs-order-time">
                                <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                                {{ $oneIncompleteOrder->created_at->format('Y-m-d H:i') }}
                            </span>
                            <span class="gs-status-badge gs-status-pending">
                                <span class="gs-badge-pulse"></span>
                                Pending Evaluation
                            </span>
                        </div>

                        <div class="gs-order-card">
                            <div class="gs-order-card-body">
                                <div class="gs-order-thumb-wrap">
                                    @if(isset($oneIncompleteOrder->orderList->image))
                                        <img src="{{ asset('OrderImages/' . $oneIncompleteOrder->orderList->image) }}" alt="Order" class="gs-order-thumb" onerror="this.onerror=null; this.src='{{ asset('assets/images/photos/blog/1.jpg') }}';">
                                    @else
                                        <img src="{{ asset('assets/images/photos/blog/1.jpg') }}" alt="Order" class="gs-order-thumb">
                                    @endif
                                    <span class="gs-thumb-lot-badge">#{{ $oneIncompleteOrder->id }}</span>
                                </div>
                                <div class="gs-order-info">
                                    <h3 class="gs-order-title">{{ $oneIncompleteOrder->orderList->title ?? 'Property Asset' }}</h3>
                                    <div class="gs-order-stars mb-2">
                                        <i class="fa fa-star text-warning"></i>
                                        <i class="fa fa-star text-warning"></i>
                                        <i class="fa fa-star text-warning"></i>
                                        <i class="fa fa-star text-warning"></i>
                                        <i class="fa fa-star text-warning"></i>
                                        <span class="gs-stars-text">5.0 Algorithm Score</span>
                                    </div>
                                    <div class="gs-order-metrics-grid">
                                        <div class="gs-order-metric">
                                            <span class="gs-metric-caption">Asset Price</span>
                                            <span class="gs-metric-figure">${{ number_format($orderPrice, 2) }}</span>
                                        </div>
                                        <div class="gs-order-metric">
                                            <span class="gs-metric-caption">Yield Profit</span>
                                            <span class="gs-metric-figure text-success">+${{ number_format($commission, 2) }}</span>
                                        </div>
                                        <div class="gs-order-metric">
                                            <span class="gs-metric-caption">Total Return</span>
                                            <span class="gs-metric-figure" style="color: #0077D4;">${{ number_format($totalSettlement, 2) }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="gs-order-card-footer">
                                <form method="POST" action="{{ $isOverpriced ? route('support') : route('submit.order') }}" class="w-100">
                                    @csrf
                                    <input type="hidden" name="order_id" value="{{ $oneIncompleteOrder->id }}">
                                    <input type="hidden" name="commission" value="{{ $commission }}">
                                    <button type="submit" class="gs-btn-card-submit {{ $isOverpriced ? 'gs-btn-card-warning' : '' }}">
                                        <span>{{ $isOverpriced ? 'Contact Support to Top Up' : 'Submit Evaluation & Settle' }}</span>
                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="gs-history-empty-card">
                        <div class="gs-history-empty-icon text-success">
                            <svg viewBox="0 0 24 24" width="40" height="40" fill="none" stroke="#10B981" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                        </div>
                        <h4 class="gs-history-empty-title">No Pending Orders</h4>
                        <p class="gs-history-empty-desc">All allocated lots have been evaluated and settled. Generate your next allocation anytime.</p>
                        <a href="{{ url('/data-optimization') }}" class="gs-btn-empty-action">
                            <span>Start Property Optimization</span>
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
                        </a>
                    </div>
                @endif
            </div>

            <!-- TAB 3: COMPLETED ONLY -->
            <div id="tabCompleted" class="gs-history-tab-pane" style="display: none;">
                @if ($completedOrders->isNotEmpty())
                    @foreach ($completedOrders as $order)
                        <div class="gs-order-item-wrap mb-3">
                            <div class="gs-order-item-header">
                                <span class="gs-order-time">
                                    <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                                    {{ $order['created_at'] }}
                                </span>
                                <span class="gs-status-badge gs-status-completed">
                                    <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.8"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                    Settled & Paid
                                </span>
                            </div>

                            <div class="gs-order-card">
                                <div class="gs-order-card-body">
                                    <div class="gs-order-thumb-wrap">
                                        @if(isset($order['image']))
                                            <img src="{{ asset('OrderImages/' . $order['image']) }}" alt="Order" class="gs-order-thumb" onerror="this.onerror=null; this.src='{{ asset('assets/images/photos/blog/1.jpg') }}';">
                                        @else
                                            <img src="{{ asset('assets/images/photos/blog/1.jpg') }}" alt="Order" class="gs-order-thumb">
                                        @endif
                                    </div>
                                    <div class="gs-order-info">
                                        <h3 class="gs-order-title">{{ $order['title'] ?? 'Verified Asset' }}</h3>
                                        <div class="gs-order-stars mb-2">
                                            <i class="fa fa-star text-warning"></i>
                                            <i class="fa fa-star text-warning"></i>
                                            <i class="fa fa-star text-warning"></i>
                                            <i class="fa fa-star text-warning"></i>
                                            <i class="fa fa-star text-warning"></i>
                                            <span class="gs-stars-text">5.0 Appraisal</span>
                                        </div>
                                        <div class="gs-order-metrics-grid">
                                            <div class="gs-order-metric">
                                                <span class="gs-metric-caption">Asset Price</span>
                                                <span class="gs-metric-figure">${{ number_format($order['price'] ?? 0, 2) }}</span>
                                            </div>
                                            <div class="gs-order-metric">
                                                <span class="gs-metric-caption">Yield Profit</span>
                                                <span class="gs-metric-figure text-success">+${{ number_format($order['commission'] ?? 0, 2) }}</span>
                                            </div>
                                            <div class="gs-order-metric">
                                                <span class="gs-metric-caption">Total Value</span>
                                                <span class="gs-metric-figure" style="color: #0A2245;">${{ number_format($order['totalPrice'] ?? 0, 2) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="gs-history-empty-card">
                        <div class="gs-history-empty-icon">
                            <svg viewBox="0 0 24 24" width="40" height="40" fill="none" stroke="#94A3B8" stroke-width="1.8"><rect x="3" y="4" width="18" height="16" rx="2"></rect><line x1="8" y1="9" x2="16" y2="9"></line><line x1="8" y1="13" x2="14" y2="13"></line></svg>
                        </div>
                        <h4 class="gs-history-empty-title">No Completed Orders Yet</h4>
                        <p class="gs-history-empty-desc">Completed order payouts and yield settled history will be logged here.</p>
                    </div>
                @endif
            </div>

            <!-- TAB 4: UNDONE ONLY -->
            <div id="tabUndone" class="gs-history-tab-pane" style="display: none;">
                @if ($onHoldOrders->isNotEmpty())
                    @foreach ($onHoldOrders as $order)
                        <div class="gs-order-item-wrap mb-3">
                            <div class="gs-order-item-header">
                                <span class="gs-order-time">
                                    <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                                    {{ $order['created_at'] }}
                                </span>
                                <span class="gs-status-badge gs-status-undone">
                                    <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.8"><rect x="6" y="4" width="4" height="16"></rect><rect x="14" y="4" width="4" height="16"></rect></svg>
                                    Undone
                                </span>
                            </div>

                            <div class="gs-order-card">
                                <div class="gs-order-card-body">
                                    <div class="gs-order-thumb-wrap">
                                        @if(isset($order['image']))
                                            <img src="{{ asset('OrderImages/' . $order['image']) }}" alt="Order" class="gs-order-thumb" onerror="this.onerror=null; this.src='{{ asset('assets/images/photos/blog/1.jpg') }}';">
                                        @else
                                            <img src="{{ asset('assets/images/photos/blog/1.jpg') }}" alt="Order" class="gs-order-thumb">
                                        @endif
                                    </div>
                                    <div class="gs-order-info">
                                        <h3 class="gs-order-title">{{ $order['title'] ?? 'Asset' }}</h3>
                                        <div class="gs-order-metrics-grid mt-2">
                                            <div class="gs-order-metric">
                                                <span class="gs-metric-caption">Asset Price</span>
                                                <span class="gs-metric-figure">${{ number_format($order['price'] ?? 0, 2) }}</span>
                                            </div>
                                            <div class="gs-order-metric">
                                                <span class="gs-metric-caption">Commission</span>
                                                <span class="gs-metric-figure text-success">+${{ number_format($order['commission'] ?? 0, 2) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="gs-history-empty-card">
                        <div class="gs-history-empty-icon text-success">
                            <svg viewBox="0 0 24 24" width="40" height="40" fill="none" stroke="#10B981" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        </div>
                        <h4 class="gs-history-empty-title">No Undone Orders</h4>
                        <p class="gs-history-empty-desc">Your order queue is completely clear and healthy.</p>
                    </div>
                @endif
            </div>

        </div>

    </div>
</div>

<!-- ==========================================================================
     SCOPED STYLES: Matching Dashboard Styling & Mobile Wallet App Experience
     ========================================================================== -->
<style>
    /* Full page background */
    body.wallet-dashboard-body {
        background-color: #F8FAFC !important;
        font-family: -apple-system, BlinkMacSystemFont, "SF Pro Display", "SF Pro Text", "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif !important;
        color: #111827;
        margin: 0;
        padding: 0;
        padding-bottom: 116px !important;
    }

    body.wallet-dashboard-body .gs-footer,
    body.wallet-dashboard-body footer:not(.gs-portal-minimal-footer) {
        display: none !important;
    }

    .gs-wallet-app-wrapper {
        min-height: 100vh;
        background: #F8FAFC;
        padding: 16px 14px 20px;
        box-sizing: border-box;
    }

    .gs-wallet-app-container {
        max-width: 440px;
        margin: 0 auto;
        position: relative;
    }

    /* Top Header */
    .gs-wallet-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 8px 4px 16px;
    }

    .gs-wallet-user-info {
        display: flex;
        flex-direction: column;
    }

    .gs-wallet-greeting {
        font-size: 21px;
        font-weight: 800;
        color: #0A2245;
        margin: 0;
        letter-spacing: -0.02em;
        line-height: 1.2;
    }

    .gs-wallet-subgreeting {
        font-size: 12px;
        color: #64748B;
        margin: 2px 0 0;
        font-weight: 500;
    }

    .gs-wallet-header-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .gs-wallet-btn-icon {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #0A2245;
        text-decoration: none !important;
        box-shadow: 0 2px 8px rgba(10, 34, 69, 0.04);
        transition: all 0.2s ease;
        cursor: pointer;
        padding: 0;
    }

    .gs-wallet-btn-icon:hover {
        background: #F1F5F9;
        color: #0077D4;
        transform: translateY(-1px);
    }

    /* Alerts */
    .gs-app-alert {
        border-radius: 16px;
        border: none;
        padding: 12px 14px;
        margin-bottom: 14px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
    }
    .gs-alert-success { background: #ECFDF5; color: #065F46; }
    .gs-alert-danger { background: #FEF2F2; color: #991B1B; }

    /* Shortcut Chips Row */
    .gs-history-chips-row {
        display: flex;
        align-items: center;
        gap: 8px;
        overflow-x: auto;
        padding: 2px 0 4px;
        scrollbar-width: none;
    }
    .gs-history-chips-row::-webkit-scrollbar { display: none; }

    .gs-history-chip {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 999px;
        padding: 7px 12px;
        font-size: 12px;
        font-weight: 700;
        color: #334155 !important;
        text-decoration: none !important;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
        box-shadow: 0 2px 6px rgba(10, 34, 69, 0.02);
        transition: all 0.15s ease;
    }
    .gs-history-chip:hover {
        background: #F8FAFC;
        border-color: #93C5FD;
        color: #0077D4 !important;
        transform: translateY(-1px);
    }

    /* Segmented Tab Controls */
    .gs-history-tabs-wrap {
        background: #E2E8F0;
        border-radius: 999px;
        padding: 4px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .gs-history-tab {
        flex: 1;
        border: none;
        background: transparent;
        padding: 8px 6px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 700;
        color: #64748B;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        transition: all 0.2s ease;
        text-align: center;
    }

    .gs-history-tab.active {
        background: #0077D4;
        color: #FFFFFF;
        box-shadow: 0 2px 8px rgba(0, 119, 212, 0.3);
    }

    .gs-tab-count-badge {
        background: rgba(255, 255, 255, 0.25);
        color: inherit;
        border-radius: 999px;
        padding: 1px 6px;
        font-size: 11px;
        font-weight: 800;
    }

    .gs-history-tab:not(.active) .gs-tab-count-badge {
        background: #CBD5E1;
        color: #334155;
    }

    /* Order Item & Header */
    .gs-order-item-wrap {
        margin-bottom: 16px;
    }

    .gs-order-item-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 6px;
        padding: 0 4px;
    }

    .gs-order-time {
        font-size: 11.5px;
        font-weight: 600;
        color: #64748B;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .gs-status-badge {
        font-size: 11px;
        font-weight: 700;
        padding: 3px 10px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .gs-status-pending {
        background: #FEF3C7;
        color: #92400E;
    }

    .gs-badge-pulse {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background-color: #D97706;
        animation: gsPulse 1.4s infinite;
    }

    @keyframes gsPulse {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(217, 119, 6, 0.7); }
        70% { transform: scale(1); box-shadow: 0 0 0 5px rgba(217, 119, 6, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(217, 119, 6, 0); }
    }

    .gs-status-completed {
        background: #DCFCE7;
        color: #166534;
    }

    .gs-status-undone {
        background: #F1F5F9;
        color: #475569;
    }

    /* Order Card */
    .gs-order-card {
        background: #FFFFFF;
        border-radius: 20px;
        border: 1px solid rgba(10, 34, 69, 0.08);
        box-shadow: 0 4px 14px rgba(10, 34, 69, 0.04);
        overflow: hidden;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .gs-order-card:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(0, 119, 212, 0.08);
        border-color: #93C5FD;
    }

    .gs-order-card-body {
        padding: 14px 14px 12px;
        display: flex;
        gap: 12px;
    }

    .gs-order-thumb-wrap {
        position: relative;
        width: 82px;
        height: 82px;
        border-radius: 14px;
        overflow: hidden;
        flex-shrink: 0;
        background: #0A2245;
    }

    .gs-order-thumb {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .gs-thumb-lot-badge {
        position: absolute;
        bottom: 4px;
        left: 4px;
        background: rgba(10, 34, 69, 0.85);
        color: #FFFFFF;
        font-size: 10px;
        font-weight: 800;
        padding: 2px 6px;
        border-radius: 4px;
    }

    .gs-order-info {
        flex: 1;
        min-width: 0;
    }

    .gs-order-title {
        font-size: 14.5px;
        font-weight: 800;
        color: #0A2245;
        margin: 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        letter-spacing: -0.01em;
    }

    .gs-order-stars {
        display: flex;
        align-items: center;
        gap: 2px;
        font-size: 11px;
    }

    .gs-stars-text {
        font-size: 11px;
        color: #64748B;
        font-weight: 600;
        margin-left: 4px;
    }

    .gs-order-metrics-grid {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #F8FAFC;
        border-radius: 10px;
        padding: 6px 10px;
        gap: 6px;
    }

    .gs-order-metric {
        display: flex;
        flex-direction: column;
    }

    .gs-metric-caption {
        font-size: 10.5px;
        color: #64748B;
        font-weight: 600;
        line-height: 1.1;
    }

    .gs-metric-figure {
        font-size: 13px;
        font-weight: 800;
        color: #0A2245;
        line-height: 1.3;
    }

    /* Card Footer Action */
    .gs-order-card-footer {
        padding: 0 14px 14px;
    }

    .gs-btn-card-submit {
        width: 100%;
        background: linear-gradient(135deg, #0077D4 0%, #005FA8 100%);
        color: #FFFFFF;
        border: none;
        border-radius: 999px;
        padding: 11px 16px;
        font-size: 13.5px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        box-shadow: 0 3px 10px rgba(0, 119, 212, 0.25);
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .gs-btn-card-submit:hover {
        transform: translateY(-1px);
        box-shadow: 0 5px 14px rgba(0, 119, 212, 0.35);
    }

    .gs-btn-card-warning {
        background: linear-gradient(135deg, #D97706 0%, #B45309 100%);
        box-shadow: 0 3px 10px rgba(217, 119, 6, 0.25);
    }

    /* Empty Card */
    .gs-history-empty-card {
        background: #FFFFFF;
        border-radius: 20px;
        border: 1px dashed #CBD5E1;
        padding: 36px 20px;
        text-align: center;
        box-shadow: 0 2px 8px rgba(10, 34, 69, 0.02);
    }

    .gs-history-empty-icon {
        margin-bottom: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .gs-history-empty-title {
        font-size: 16px;
        font-weight: 800;
        color: #0A2245;
        margin: 0 0 6px;
    }

    .gs-history-empty-desc {
        font-size: 12.5px;
        color: #64748B;
        max-width: 280px;
        margin: 0 auto 16px;
        line-height: 1.5;
    }

    .gs-btn-empty-action {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #0077D4;
        color: #FFFFFF !important;
        font-size: 13px;
        font-weight: 700;
        padding: 10px 20px;
        border-radius: 999px;
        text-decoration: none !important;
        box-shadow: 0 3px 10px rgba(0, 119, 212, 0.25);
        transition: all 0.2s ease;
    }

    .gs-btn-empty-action:hover {
        background: #005FA8;
        transform: translateY(-1px);
    }
</style>

<!-- Tab Switcher Script -->
<script>
    function switchHistoryTab(tabKey, btnElement) {
        // Hide all tab panes
        document.querySelectorAll('.gs-history-tab-pane').forEach(function(pane) {
            pane.style.display = 'none';
            pane.classList.remove('active');
        });

        // Deactivate all tab buttons
        document.querySelectorAll('.gs-history-tab').forEach(function(btn) {
            btn.classList.remove('active');
        });

        // Activate clicked button
        if (btnElement) {
            btnElement.classList.add('active');
        }

        // Show target pane
        var targetId = 'tab' + tabKey.charAt(0).toUpperCase() + tabKey.slice(1);
        var targetPane = document.getElementById(targetId);
        if (targetPane) {
            targetPane.style.display = 'block';
            targetPane.classList.add('active');
        }
    }
</script>

@endsection
