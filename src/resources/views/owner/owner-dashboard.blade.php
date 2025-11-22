@extends('owner.layouts.owner')
@section('title', 'ダッシュボード')

@section('content')
<div class="owner-dashboard">

    {{-- パスワード変更成功メッセージ --}}
    @if (session('success'))
    <p style="color:green; text-align:center;">{{ session('success') }}</p>
    @endif

    <h2>ようこそ、{{ Auth::guard('owner')->user()->name }} さん</h2>
    <p>この画面から店舗情報や予約の確認ができます。</p>

    <div class="dashboard__links">
        <a href="{{ route('owner.shop.edit') }}" class="dashboard__card">
            <h3>店舗情報の登録・変更</h3>
        </a>
        <p>店舗情報を登録・変更できます</p>

        <a href="{{ route('owner.password.edit') }}" class="dashboard__card">
            <h3>パスワードの変更</h3>
        </a>
        <p>初回パスワードは変更してください</p>

        <a href="{{ route('owner.reservations.index') }}" class="dashboard__card">
            <h3>予約者一覧</h3>
        </a>
        <p>登録されている予約者を確認</p>
    </div>

</div>
@endsection