@extends('user.layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/done.css') }}">
@endpush

@section('content')
<div class="done__container">
    <div class="done__card">
        <h2 class="done__message">ご予約ありがとうございます</h2>
        <div class="done__button">
            <a href="{{ url('/') }}">戻る</a>
        </div>
    </div>
</div>
@endsection