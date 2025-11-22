@extends('admin.layouts.admin')
@section('content')

@if(session('success'))
<p class="alert alert-success">{{ session('success') }}</p>
@endif

<div class="admin-notice-send">
    <h2>お知らせメールの入力フォーム</h2>
    <form action="{{ route('admin.notice.send') }}" method="POST">
        @csrf
        <div>
            <label>件名</label>
            <input type="text" name="subject" required>
        </div>
        <div>
            <label>本文</label>
            <textarea name="message" rows="5" required></textarea>
        </div>
        <button type="submit">送信</button>
    </form>

</div>

@endsection