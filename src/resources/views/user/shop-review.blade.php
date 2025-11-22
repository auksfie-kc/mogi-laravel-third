@extends('user.layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/shop-review.css') }}">
@endpush

@section('content')
<div class="review-container">

    <h2 class="review-title">店舗を評価する</h2>
    <p><strong>{{ $reservation->shop->name }}</strong></p>

    <form action="{{ route('reviews.store') }}" method="POST">
        @csrf

        <input type="hidden" name="reservation_id" value="{{ $reservation->id }}">
        <input type="hidden" name="shop_id" value="{{ $reservation->shop->id }}">
        <input type="hidden" name="rating" id="rating-value" value="0">

 {{-- 星評価 --}}
        <div class="star-rating" id="star-rating">
            @for ($i = 1; $i <= 5; $i++)
                <span class="star" data-value="{{ $i }}">★</span>
            @endfor
        </div>

        {{-- コメント --}}
        <textarea name="comment" placeholder="コメントを入力（任意）">{{ old('comment') }}</textarea>

        {{-- エラー表示 --}}
        @if ($errors->any())
            <div style="color:red; margin-bottom:10px;">
                @foreach ($errors->all() as $error)
                    <p>・{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <button type="submit" class="submit-btn">投稿する</button>
    </form>

</div>

{{-- 星評価のJS --}}
<script>
    const stars = document.querySelectorAll('.star');
    const ratingValue = document.getElementById('rating-value');

    stars.forEach(star => {
        star.addEventListener('click', function () {
            const value = this.getAttribute('data-value');
            ratingValue.value = value;

            stars.forEach(s => s.classList.remove('selected'));
            for (let i = 0; i < value; i++) {
                stars[i].classList.add('selected');
            }
        });

        star.addEventListener('mouseover', function () {
            const value = this.getAttribute('data-value');
            stars.forEach(s => s.classList.remove('hover'));
            for (let i = 0; i < value; i++) {
                stars[i].classList.add('hover');
            }
        });

        star.addEventListener('mouseout', function () {
            stars.forEach(s => s.classList.remove('hover'));
        });
    });
</script>
@endsection
