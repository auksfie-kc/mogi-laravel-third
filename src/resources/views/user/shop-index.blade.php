@extends('user.layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/shop-index.css') }}">
@endpush

@section('content')
<div class="shop-list__container">


    <form action="{{ route('shops.search') }}" method="GET" class="search-form">

        <select name="area">
            <option value="">All area</option>

            @foreach ($areas as $area)
            <option value="{{ $area }}" {{ request('area') == $area ? 'selected' : '' }}>
                {{ $area }}
            </option>
            @endforeach
        </select>

        <select name="genre">
            <option value="">All genre</option>

            @foreach ($genres as $genre)
            <option value="{{ $genre }}" {{ request('genre') == $genre ? 'selected' : '' }}>
                {{ $genre }}
            </option>
            @endforeach
        </select>

        <div class="search-input-wrapper">
            <button type="submit" class="icon-btn"> 🔍</button>
            <input type="text" name="shop_name" placeholder="Search..." value="{{ request('shop_name') }}">
        </div>

        <a href="{{ url('/') }}" class="search-reset">Reset</a>
    </form>

    <h1 class="shop-list__title">店舗一覧</h1>

    @if($shops->isEmpty())
    <p class="shop-list__no-result">該当する店舗はありません。</p>
    @endif

    <div class="shop-list__grid">
        @foreach ($shops as $shop)
        <div class="shop-card">
            <img src="{{ $shop->image }}" alt="{{ $shop->name }}" class="shop-card__image">
            <div class="shop-card__body">
                <h3 class="shop-card__title">{{ $shop->name }}</h3>
                <p class="shop-card__tag">#{{ $shop->area }} #{{ $shop->genre }}</p>
            </div>

            <div class="shop-card__footer">
                <a href="{{ url('/detail/' . $shop->id) }}" class="shop-card__button">詳しく見る</a>

                <!--userのみお気に入り登録可能。すでにお気に入り登録しているか判定-->
                @if (Auth::check())

                @php
                $isFavorite = \App\Models\Favorite::where('user_id', auth()->id())
                ->where('shop_id', $shop->id)
                ->exists();
                @endphp

                @if ($isFavorite)
                <form action="{{ route('favorites.destroy', $shop->id) }}" method="POST" class="favorite-form">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="favorite-btn active">
                        <span class="heart">&#10084;</span>
                    </button>
                </form>
                @else
                <form action="{{ route('favorites.store', $shop->id) }}" method="POST" class="favorite-form">
                    @csrf
                    <button type="submit" class="favorite-btn {{ $isFavorite ? 'active' : '' }}">
                        <span class="heart">&#10084;</span>
                    </button>
                </form>
                @endif

                @else
                <span class="heart disabled">&#10084;</span>
                @endif
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection