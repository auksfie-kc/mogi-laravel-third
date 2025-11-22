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

    {{-- 左側：予約状況 --}}
    <div class="mypage__left">
        <h2>予約状況</h2>

        {{-- タブ移動 --}}
        <div>
            <a href="{{ route('mypage.arrived') }}" class="tab-link">▶ 来店済一覧へ</a>
        </div>


        @if ($reservations->isEmpty())
        <p class="empty">現在、予約はありません。</p>
        @else
        @foreach ($reservations as $index => $reservation)
        <div class="reservation-card">
            <div class="reservation-card__header">
                <span class="reservation-number">予約{{ $index + 1 }}</span>
                <button type="button" class="close-btn" onclick="openDeleteModal({{ $reservation->id }})">✕</button>
            </div>
            <div class="reservation-card__body">
                <p><strong>Shop</strong> {{ $reservation->shop->name }}</p>
                <p><strong>Date</strong> {{ $reservation->reservation_date }}</p>
                <p><strong>Time</strong> {{ \Carbon\Carbon::parse($reservation->reservation_time)->format('H:i') }}</p>
                <p><strong>Number</strong> {{ $reservation->people }}人</p>

                {{--予約変更ボタン --}}
                <button class="btn-edit" onclick="openModal({{ $reservation->id }})">変更する</button>

                <!--  QRコード付きの予約詳細ページへ飛ぶボタン -->
                <a href="{{ route('reservations.detail', $reservation->id) }}"
                    class="mypage-detail-button">
                    詳細（QRコード表示）
                </a>
            </div>

        </div>


        {{--モーダル（予約変更フォーム） --}}
        <div id="modal-{{ $reservation->id }}" class="modal">
            <div class="modal-content">
                <span class="close" onclick="closeModal({{ $reservation->id }})">&times;</span>
                <h3>予約内容の変更</h3>

                @if ($errors->any())
                <div class="error-message">
                    <ul>
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('reservations.update', $reservation->id) }}" method="POST" novalidate>
                    @csrf
                    @method('PATCH')

                    <input type="hidden" name="reservation_id" value="{{ $reservation->id }}">

                    <div class="form-group">
                        <label for="reservation_date">日付</label>
                        <input type="date" name="reservation_date" value="{{ $reservation->reservation_date }}" required>
                    </div>

                    <div class="form-group">
                        <label for="reservation_time">時間</label>
                        <input type="time" name="reservation_time" value="{{ \Carbon\Carbon::parse($reservation->reservation_time)->format('H:i') }}" required>
                    </div>

                    <div class="form-group">
                        <label for="people">人数</label>
                        <input type="number" name="people" value="{{ $reservation->people }}" min="1" required>
                    </div>

                    <button type="submit" class="btn-update">変更を保存</button>
                </form>
            </div>
        </div>
        @endforeach
        @endif
    </div>

    {{-- キャンセル確認モーダル --}}
    <div id="delete-modal-{{ $reservation->id }}" class="delete-modal">
        <div class="delete-modal__content">
            <p>この予約をキャンセルしますか？</p>

            <div class="delete-modal__buttons">
                <form action="{{ route('reservations.destroy', $reservation->id) }}" method="POST" class="delete-form">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-yes">はい</button>
                </form>
                <button type="button" class="btn-no" onclick="closeDeleteModal({{ $reservation->id }})">いいえ</button>
            </div>
        </div>
    </div>

    {{-- 右側：ユーザー情報・お気に入り --}}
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
                        class="favorite-card__button">詳しく見る</a>
                    <span class="favorite-heart">&#10084;</span>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>

</div>

{{--モーダル制御用スクリプト --}}
<script>
    function openModal(id) {
        document.getElementById('modal-' + id).style.display = 'block';
    }

    function closeModal(id) {
        document.getElementById('modal-' + id).style.display = 'none';
    }

    // キャンセル（削除）確認モーダル
    function openDeleteModal(id) {
        document.getElementById('delete-modal-' + id).style.display = 'block';
    }

    function closeDeleteModal(id) {
        document.getElementById('delete-modal-' + id).style.display = 'none';
    }

    // 背景クリックで閉じる
    window.addEventListener('click', function(event) {
        const modals = document.getElementsByClassName('delete-modal');
        for (let modal of modals) {
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        }
    });

    // 🔹 エラーがある場合、自動でモーダルを再表示
    @if($errors -> any())
    // Laravelのold()で渡されたreservation_idがあれば、そのモーダルを開く
    const errorModalId = "{{ old('reservation_id') }}";
    if (errorModalId) {
        openModal(errorModalId);
    }
    @endif
</script>
@endsection