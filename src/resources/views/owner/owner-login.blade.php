@extends('owner.layouts.owner')
@section('title', '店舗代表者ログイン')

@section('content')
<div class="owner-login">
    <h2>店舗代表者ログイン</h2>

    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('owner.login.store') }}" class="form" novalidate>
        @csrf

        <div class="form-group">
            <label for="email">メールアドレス</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
        </div>

        <div class="form-group">
            <label for="password">パスワード</label>
            <input id="password" type="password" name="password" required>
        </div>

        <button type="submit" class="btn-primary">ログイン</button>
    </form>
</div>
@endsection