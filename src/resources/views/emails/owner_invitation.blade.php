<p>{{ $owner->name }} 様</p>

<p>ShopReserve運営よりご案内です。</p>

<p>店舗代表者アカウントが作成されました。以下の情報でログインしてください。</p>

<hr>

<p><strong>ログインURL：</strong>
    <a href="{{ url('/owner/login') }}">{{ url('/owner/login') }}</a>
</p>

<p><strong>メールアドレス：</strong> {{ $owner->email }}</p>
<p><strong>仮パスワード：</strong> {{ $tempPassword }}</p>

<hr>

<p>ログイン後、すぐにパスワードを変更してください。</p>
<p>今後ともShopReserveをよろしくお願いいたします。</p>