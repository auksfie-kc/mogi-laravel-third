<!DOCTYPE html>
<html lang="jp">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/owner.css') }}" />
    <title>@yield('title', '店舗代表者画面 | ShopReserve')
    </title>
    @stack('styles')
</head>


<body class="owner-body">
    <header class="owner-header">
        <div class="owner-header__inner">

            <!-- 左：ロゴ -->
            <div class="owner-logo">
                <a href="{{ route('owner.dashboard') }}" class="owner-logo__title">Rese オーナー</a>
            </div>

            <!-- 右：ナビメニュー -->
            <nav class="owner-nav">
                @if (Auth::guard('owner')->check())
                <ul class="owner-nav__list">
                    <li><a href="{{ route('owner.dashboard') }}">ダッシュボード</a></li>
                    <li><a href="{{ route('owner.shop.edit') }}">店舗情報変更</a></li>
                    <li><a href="{{ route('owner.reservations.index') }}">予約者一覧</a></li>
                    <li>
                        <form action="{{ route('owner.logout') }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="logout-btn">ログアウト</button>
                        </form>
                    </li>
                </ul>
                @endif
            </nav>

        </div>
    </header>

    <main class="owner-main">
        @yield('content')
    </main>
</body>

</html>