@extends('user.layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/mypage.css') }}">
@endpush

@section('content')

@if (session('success'))
<p style="color: green; font-weight: bold; text-align:center; margin-top: 10px;">
    {{ session('success') }}
</p>
@endif


<div class="mypage">

    {{-- 左側：来店済み --}}
    <div class="mypage__left">
        <h2>来店済み</h2>

        {{-- タブ移動 --}}
        <div style="margin-bottom:15px;">
            <a href="{{ route('mypage.index') }}" class="tab-link">▶ 現在の予約へ</a>
        </div>

        @if ($reservations->isEmpty())
        <p class="empty">来店済みの予約はありません。</p>
        @else
        @foreach ($reservations as $reservation)
        <div class="reservation-card">

            <div class="reservation-card__body">
                <p><strong>Shop</strong> {{ $reservation->shop->name }}</p>
                <p><strong>Date</strong> {{ $reservation->reservation_date }}</p>
                <p><strong>Time</strong> {{ \Carbon\Carbon::parse($reservation->reservation_time)->format('H:i') }}</p>
                <p><strong>Number</strong> {{ $reservation->people }}人</p>


                <!--  QRコード付きの予約詳細ページへ飛ぶボタン -->
                <a href="{{ route('reservations.detail', $reservation->id) }}"
                    class="mypage-detail-button">
                    詳細（QRコード表示）
                </a>

                {{-- 評価フォームへ（あとで実装） --}}
                <a href="{{ route('review.create', $reservation->id) }}" class="btn-edit">評価する</a>


                {{-- 再予約 --}}
                <a href="{{ url('/detail/' . $reservation->shop->id) }}"
                    class="mypage-detail-button">
                    もう一度予約する
                </a>
            </div>

        </div>
        @endforeach
        @endif
    </div>

    {{-- 右側：お気に入りは共通 --}}
    <div class="mypage__right">
        <h2>{{ $user->name }} さん</h2>
        <h3>お気に入り店舗</h3>

        @if (empty($favorites))
        <p class="empty">お気に入り登録はまだありません。</p>
        @else
        <div class="favorites">
            @foreach ($favorites as $favorite)
            <div class="favorite-card">
                <div class="favorite-card__image-wrapper">
                    <img src="{{ asset($favorite->shop->image) }}"
                        alt="{{ $favorite->shop->name }}"
                        class="favorite-card__image">
                </div>

                <div class="favorite-card__body">
                    <h4 class="favorite-card__title">{{ $favorite->shop->name }}</h4>
                    <p class="favorite-card__tag">
                        #{{ $favorite->shop->area }} #{{ $favorite->shop->genre }}
                    </p>
                </div>

                <div class="favorite-card__footer">
                    <a href="{{ url('/detail/' . $favorite->shop->id) }}"
                        class="favorite-card__button">
                        詳しく見る
                    </a>
                    <span class="favorite-heart">&#10084;</span>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>

</div>

@endsection