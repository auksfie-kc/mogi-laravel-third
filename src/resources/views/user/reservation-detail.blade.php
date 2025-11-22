@extends('user.layouts.app')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/reservation-detail.css') }}">
@endpush

@section('content')
<div class="reservation-detail">

    <h2 class="page-title">予約詳細</h2>

    {{-- 完了メッセージ（オーナー確認後に使える） --}}
    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    <div class="detail-card">

        <p><strong>店舗名：</strong>{{ $reservation->shop->name }}</p>

        <p><strong>予約日：</strong>
            {{ \Carbon\Carbon::parse($reservation->reservation_date)->format('Y/m/d') }}
        </p>

        <p><strong>予約時間：</strong>{{ $reservation->reservation_time }}</p>

        <p><strong>人数：</strong>{{ $reservation->guest_count }}</p>

        <p><strong>ステータス：</strong>
            <span class="status-badge status-{{ $reservation->status }}">
                {{ $reservation->status }}
            </span>
        </p>

        <a href="{{ route('checkout', $reservation->id) }}" class="payment-btn">
            お支払いへ進む
        </a>

        <hr>

        {{-- QRコード表示 --}}
        <h4>来店時はこちらのQRを提示してください</h4>

        <div class="qr-box">
            {!! QrCode::size(200)->generate(
            url('/owner/reservations/confirm/' . $reservation->id . '?token=' . $reservation->token)
            ) !!}

        </div>

        <p class="qr-note">※スタッフがQRを読み取ると来店確認されます。</p>

    </div>

</div>

@endsection