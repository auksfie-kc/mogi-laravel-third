@extends('admin.layouts.admin')
@section('content')

<div class="admin-dashboard">
    <h1>管理者ダッシュボード</h1>

    <div class="dashboard__links">
        <a href="{{ route('admin.owners.create') }}" class="dashboard__card">
            <h3>店舗代表者の登録</h3>
        </a>
        <p>新しい店舗代表者を追加できます</p>

        <a href="{{ route('admin.owners.index') }}" class="dashboard__card">
            <h3>店舗代表者一覧</h3>
        </a>
        <p>登録されている店舗を確認</p>

        <a href="{{ route('admin.notice.index') }}" class="dashboard__card">
            <h3>お知らせ送信</h3>
    </div>
</div>

@endsection