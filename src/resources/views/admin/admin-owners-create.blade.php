@extends('admin.layouts.admin')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/register.css') }}">
@endpush

@section('content')

<div class="admin-owner-create">
    <h2>店舗代表者の登録</h2>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.owners.store') }}" method="POST" class="form" novalidate>
        @csrf

        <div class="form-group">
            <label for="name">代表者名</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}">
            @error('name')
            <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="email">メールアドレス</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}">
            @error('email')
            <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="submit-btn">登録</button>
        <a href="{{ route('admin.dashboard') }}" class="back-link">戻る</a>
    </form>
</div>

@endsection