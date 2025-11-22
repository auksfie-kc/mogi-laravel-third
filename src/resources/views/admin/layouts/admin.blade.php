<!DOCTYPE html>
<html lang="jp">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}" />
    <title>@yield('title', '管理者画面 | ShopReserve')
    </title>
    @stack('styles')
</head>


<body class="admin-body">

    <header class="admin-header">
        <div class="admin-header__inner">

            <!-- 左：ロゴ -->
            <div class="admin-logo">
                <a href="{{ route('admin.dashboard') }}" class="admin-logo__title">Rese 管理
                </a>
            </div>

            <!-- 右：ナビメニュー -->
            <nav class="admin-nav">
                @if (Auth::guard('admin')->check())
                <ul class="admin-nav__list">
                    <li><a href="{{ route('admin.dashboard') }}">ダッシュボード</a></li>
                    <li><a href="{{ route('admin.owners.create') }}">店舗代表者登録</a></li>
                    <li><a href="{{ route('admin.owners.index') }}">店舗代表者一覧</a></li>
                    <li><a href="{{ route('admin.notice.index') }}">お知らせ送信</a></li>
                    <li>
                        <form action="{{ route('admin.login.destroy') }}" method="POST">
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
    <main class="admin-main">
        @yield('content')
    </main>

</body>

</html>