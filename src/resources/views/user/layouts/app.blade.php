<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Shop App')</title>
    <link rel="stylesheet" href="{{ asset('css/common.css') }}">
    @stack('styles')
</head>

<body>
    <header class="header">
        <!-- ハンバーガーボタン -->
        <div class="header-left">
            <button id="menuButton" class="menu-button">☰</button>
            <h1 class="app-title">Rese</h1>
        </div>

    </header>

    <!-- モーダルメニュー -->
    <div id="menuModal" class="menu-modal">
        <div class="menu-content">
            <button id="closeMenu" class="close-button">&times;</button>
            <ul>
                <li><a href="{{ route('shops.index') }}">Home</a></li>
                {{-- ログインしている時だけ表示 --}}
                @auth
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="logout-btn">Logout</button>
                    </form>
                </li>
                <li><a href="{{ route('mypage.index') }}">Mypage</a></li>

                @else
                <li><a href="{{ route('register') }}">Registration</a></li>
                <li><a href="{{ route('login') }}">Login</a></li>
                @endauth
            </ul>
        </div>
    </div>

    <main>
        @yield('content')
    </main>

    <script>
        const menuButton = document.getElementById('menuButton');
        const closeMenu = document.getElementById('closeMenu');
        const menuModal = document.getElementById('menuModal');

        menuButton.addEventListener('click', () => {
            menuModal.style.display = 'flex';
        });

        closeMenu.addEventListener('click', () => {
            menuModal.style.display = 'none';
        });

        // モーダル外クリックで閉じる
        window.addEventListener('click', (e) => {
            if (e.target === menuModal) {
                menuModal.style.display = 'none';
            }
        });
    </script>
</body>

</html>