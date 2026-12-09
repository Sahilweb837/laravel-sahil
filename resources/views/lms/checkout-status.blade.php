@extends('layouts.lms')

@section('title', 'Enrollment & Order Status | Netcoder Technology')

@push('head')
<style>
    .checkout-status-wrap {
        max-width: 760px;
        margin: 36px auto 60px;
    }
    .order-status-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 36px 32px;
        box-shadow: 0 12px 35px -8px rgba(15, 23, 42, 0.08);
        text-align: center;
    }
    .status-icon-orb {
        width: 68px;
        height: 68px;
        border-radius: 50%;
        margin: 0 auto 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
    }
    .status-icon-orb.success {
        background: #ecfdf5;
        color: #059669;
        border: 2px solid #a7f3d0;
    }
    .status-icon-orb.pending {
        background: #fffbeb;
        color: #d97706;
        border: 2px solid #fde68a;
    }
    .order-status-card h1 {
        font-size: 26px;
        font-weight: 850;
        color: #0f172a;
        margin: 0 0 8px;
        letter-spacing: -0.02em;
    }
    .order-status-card .status-subtext {
        font-size: 14px;
        color: #64748b;
        max-width: 520px;
        margin: 0 auto 24px;
    }
    .purchased-course-preview {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        text-align: left;
        margin-bottom: 24px;
        display: grid;
        grid-template-columns: 140px minmax(0, 1fr);
        gap: 20px;
        align-items: center;
    }
    .purchased-thumb {
        width: 140px;
        height: 95px;
        border-radius: 10px;
        object-fit: cover;
        background: #e2e8f0;
        display: block;
    }
    .purchased-info h3 {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 6px;
        line-height: 1.35;
    }
    .purchased-info p {
        font-size: 12.5px;
        color: #64748b;
        margin: 0 0 10px;
        line-height: 1.45;
    }
    .order-meta-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px 18px;
        margin-bottom: 28px;
        text-align: left;
    }
    .order-meta-item span {
        display: block;
        font-size: 11px;
        font-weight: 750;
        text-transform: uppercase;
        color: #94a3b8;
        letter-spacing: 0.04em;
        margin-bottom: 3px;
    }
    .order-meta-item strong {
        font-size: 13.5px;
        color: #0f172a;
        font-weight: 800;
    }
    .order-actions-flex {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 14px;
        flex-wrap: wrap;
    }
    .btn-status-action {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 24px;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 800;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    .btn-status-action.brand {
        background: linear-gradient(135deg, #ff5532 0%, #ff7354 100%);
        color: #ffffff;
        box-shadow: 0 4px 14px rgba(255, 85, 50, 0.35);
    }
    .btn-status-action.brand:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(255, 85, 50, 0.45);
    }
    .btn-status-action.outline {
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
        color: #334155;
    }
    .btn-status-action.outline:hover {
        border-color: #ff5532;
        color: #ff5532;
    }
    @media (max-width: 640px) {
        .purchased-course-preview {
            grid-template-columns: 1fr;
        }
        .purchased-thumb {
            width: 100%;
            height: 150px;
        }
        .order-meta-grid {
            grid-template-columns: 1fr;
            gap: 10px;
        }
    }
</style>
@endpush

@section('content')
<div class="checkout-status-wrap">
    <div class="order-status-card">
        @if ($order->payment_status === 'paid')
            <div class="status-icon-orb success" aria-hidden="true">✓</div>
            <span class="lms-badge green" style="font-size:11px;padding:4px 12px;">ENROLLMENT CONFIRMED</span>
            <h1>You are Enrolled!</h1>
            <p class="status-subtext">Your transaction was verified successfully. Course access, learning modules, and classroom resources are now activated in your student dashboard.</p>
        @else
            <div class="status-icon-orb pending" aria-hidden="true">⏳</div>
            <span class="lms-badge brand" style="font-size:11px;padding:4px 12px;">PAYMENT PENDING</span>
            <h1>Order Recorded</h1>
            <p class="status-subtext">Your order reference has been saved. Full course access will unlock automatically as soon as the payment gateway confirms your transaction.</p>
        @endif

        {{-- Enrolled Course Info Card --}}
        <div class="purchased-course-preview">
            @php
                $thumbUrl = $order->course_thumbnail
                    ? (str_starts_with($order->course_thumbnail, 'http') ? $order->course_thumbnail : asset($order->course_thumbnail))
                    : asset('images/full-stact-development.webp');
            @endphp
            <img src="{{ $thumbUrl }}" alt="{{ $order->course_title }}" loading="lazy" class="purchased-thumb">
            <div class="purchased-info">
                <h3>{{ $order->course_title }}</h3>
                <p>{{ $order->course_subtitle ?: 'Comprehensive mentor-led curriculum with hands-on capstone projects and verified certification.' }}</p>
                <div>
                    @if ($order->course_duration_weeks)
                        <span class="lms-badge" style="font-size:10px;">{{ $order->course_duration_weeks }} Weeks Program</span>
                    @endif
                    <span class="lms-badge green" style="font-size:10px;">Full Lifetime Access</span>
                </div>
            </div>
        </div>

        {{-- Transaction Details --}}
        <div class="order-meta-grid">
            <div class="order-meta-item">
                <span>Order Reference</span>
                <strong>{{ $order->order_number }}</strong>
            </div>
            <div class="order-meta-item">
                <span>Total Amount</span>
                <strong>₹{{ number_format((float)$order->net_amount, 2) }}</strong>
            </div>
            <div class="order-meta-item">
                <span>Payment Method</span>
                <strong style="text-transform:uppercase;">{{ $order->payment_method ?: 'Online Payment (UPI/Card)' }}</strong>
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="order-actions-flex">
            @if ($order->payment_status === 'paid')
                <a href="{{ route('lms.classroom', ['slug' => $order->course_slug]) }}" class="btn-status-action brand">
                    Open Course Classroom →
                </a>
            @else
                <a href="{{ route('lms.course', ['slug' => $order->course_slug]) }}" class="btn-status-action brand">
                    Return to Course Page
                </a>
            @endif
            <a href="{{ route('lms.dashboard') }}" class="btn-status-action outline">
                Go to My Dashboard
            </a>
            <a href="{{ route('lms.courses') }}" class="btn-status-action outline">
                Browse More Courses
            </a>
        </div>
    </div>
</div>
@endsection
