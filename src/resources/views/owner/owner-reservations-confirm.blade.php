@extends('owner.layouts.owner')

@section('content')
@if (session('success'))
<p style="color: green; font-weight: bold; text-align:center; margin-top: 10px;">
    {{ session('success') }}
</p>
@endif


<div class="confirm-container">

    <h2 class="title">予約確認</h2>

    <div class="confirm-card">

        <p><strong>店舗名：</strong>{{ $reservation->shop->name }}</p>

        <p><strong>予約者：</strong>{{ $reservation->user->name }}</p>

        <p><strong>予約日：</strong>
            {{ \Carbon\Carbon::parse($reservation->reservation_date)->format('Y/m/d') }}
        </p>

        <p><strong>予約時間：</strong>{{ $reservation->reservation_time }}</p>

        <p><strong>人数：</strong>{{ $reservation->people }}</p>

        <p><strong>現在のステータス：</strong>
            <span class="status-badge status-{{ $reservation->status }}">
                {{ $reservation->status }}
            </span>
        </p>

        <hr>

        <form action="{{ route('owner.reservations.arrived', $reservation->id) }}" method="POST">
            @csrf
            @method('PATCH')

            <button class="arrived-btn">来店確認（arrived に変更）</button>
        </form>

    </div>

</div>

<style>
    .confirm-container {
        max-width: 480px;
        margin: 40px auto;
        padding: 20px;
    }

    .title {
        text-align: center;
        margin-bottom: 25px;
        font-size: 24px;
    }

    .confirm-card {
        background: #fff;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .confirm-card p {
        margin: 8px 0;
        font-size: 16px;
    }

    .status-badge {
        padding: 4px 10px;
        border-radius: 6px;
        color: #fff;
        font-size: 14px;
    }

    .status-reserved {
        background: #1e63ff;
    }

    .status-arrived {
        background: #28a745;
    }

    .status-canceled {
        background: #dc3545;
    }

    .arrived-btn {
        width: 100%;
        padding: 12px;
        background: #28a745;
        color: #fff;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;
        margin-top: 20px;
    }

    .arrived-btn:hover {
        opacity: 0.9;
    }
</style>

@endsection