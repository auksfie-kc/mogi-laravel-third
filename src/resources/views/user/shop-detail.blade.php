@extends('user.layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/shop-detail.css') }}">
@endpush

@section('content')
<div class="shop-detail__container">
    <div class="shop-detail__left">
        <a href="{{ url('/') }}" class="back-link">&lt; 戻る</a>
        <h1 class="shop-detail__name">{{ $shop->name }}</h1>
        <img src="{{ asset($shop->image) }}?v={{ time() }}" alt="{{ $shop->name }}" class="shop-detail__image">
        <p class="shop-detail__tags">#{{ $shop->area }} #{{ $shop->genre }}</p>
        <p class="shop-detail__description">{{ $shop->description }}</p>

        {{-- レビュー表示--}}
        <div class="shop-detail__reviews">

            {{-- ★ 平均評価 + 件数 --}}
            <div class="review-summary">
                @if ($averageRating)
                <span class="average-rating">
                    <strong>平均評価：</strong>

                    {{-- 星の表示 --}}
                    @for ($i = 1; $i <= 5; $i++)
                        @if ($i <=round($averageRating))
                        ★
                        @else
                        ☆
                        @endif
                        @endfor

                        <span class="average-number">
                        ({{ number_format($averageRating, 1) }}/5)
                </span>
                </span>

                <span class="review-count">{{ $reviews->count() }}件のレビュー</span>
                @else
                <span class="review-zero">レビューはまだありません</span>
                @endif
            </div>

            {{-- ★ コメント一覧（スクロール） --}}
            @if (!$reviews->isEmpty())
            <div class="review-list">
                @foreach ($reviews as $review)
                <div class="review-card">

                    <div class="review-card__header">
                        <span class="review-stars">
                            @for ($i = 1; $i <= 5; $i++)
                                @if ($i <=$review->rating)
                                ★
                                @else
                                ☆
                                @endif
                                @endfor
                        </span>

                        <span class="review-user">{{ $review->user->name ?? 'ユーザー' }}</span>
                        <span class="review-date">{{ $review->created_at->format('Y/m/d') }}</span>
                    </div>

                    <p class="review-comment">{{ $review->comment }}</p>
                </div>
                @endforeach
            </div>
            @endif

        </div>
    </div>

    <div class="shop-detail__right">
        <div class="reservation-card">
            <h2 class="reservation-card__title">予約</h2>
            <form method="POST" action="{{ route('reservations.store') }}" novalidate>
                @csrf

                <input type="hidden" name="shop_id" value="{{ $shop->id }}">
                <div class="form__error">
                    @error('shop_id')
                    {{ $message }}
                    @enderror
                </div>

                <div class="form-group">
                    <input type="date" name="reservation_date" id="reservation-date"
                        value="{{ old('reservation_date') }}" required>
                    <div class="form__error">
                        @error('reservation_date')
                        {{ $message }}
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <input type="time" name="reservation_time" id="reservation-time"
                        value="{{ old('reservation_time') }}" required>
                    <div class="form__error">
                        @error('reservation_time')
                        {{ $message }}
                        @enderror
                    </div>
                </div>
                <div class="form-group">
                    <label for="people">人数</label>
                    <input type="number" name="people" id="reservation-number" value="{{ old('people') }}" min="1" required>
                    <div class="form__error">
                        @error('people')
                        {{ $message }}
                        @enderror
                    </div>

                </div>
                <div class="reservation-summary">
                    <p><strong>Shop</strong> {{ $shop->name }}</p>
                    <p><strong>Date</strong> <span id="summary-date">未選択</span></p>
                    <p><strong>Time</strong> <span id="summary-time">未選択</span></p>
                    <p><strong>Number</strong> <span id="summary-number">未選択</span></p>
                </div>
                <button type="submit" class="reserve-btn">予約する</button>
            </form>
        </div>
    </div>
</div>

{{-- ▼ JavaScript追加 --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const dateInput = document.getElementById('reservation-date');
        const timeInput = document.getElementById('reservation-time');
        const numberSelect = document.getElementById('reservation-number');

        const summaryDate = document.getElementById('summary-date');
        const summaryTime = document.getElementById('summary-time');
        const summaryNumber = document.getElementById('summary-number');

        // 入力が変わるたびにリアルタイムで反映
        dateInput.addEventListener('change', () => {
            summaryDate.textContent = dateInput.value || '未選択';
        });

        timeInput.addEventListener('change', () => {
            summaryTime.textContent = timeInput.value || '未選択';
        });

        numberSelect.addEventListener('change', () => {
            summaryNumber.textContent = numberSelect.value ? `${numberSelect.value}人` : '未選択';
        });
    });
</script>
@endsection