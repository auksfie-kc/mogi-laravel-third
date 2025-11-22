@extends('owner.layouts.owner')

@section('content')
<div class="password-container">

    <h2>パスワード変更</h2>

    {{-- エラーメッセージ --}}
    @if ($errors->any())
    <div style="background:#ffe5e5; border:1px solid #d9534f; color:#a94442; border-radius:6px; padding:10px; margin-bottom:15px;">
        <ul style="margin:0; padding-left:20px;">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- 成功メッセージ --}}
    @if (session('success'))
    <p style="color:green; text-align:center;">{{ session('success') }}</p>
    @endif

    <form method="POST" action="{{ route('owner.password.update') }}" novalidate>
        @csrf
        <div style="margin-bottom:15px;">
            <label for="password">新しいパスワード</label>
            <input type="password" name="password" id="password" class="form-control" required>
        </div>

        <div style="margin-bottom:15px;">
            <label for="password_confirmation">確認用パスワード</label>
            <input type="password" name="password_confirmation" id="password_confirmation" required>
        </div>

        <button type="submit">変更する</button>
    </form>
</div>
@endsection