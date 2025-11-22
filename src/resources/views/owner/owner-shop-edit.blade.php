@extends('owner.layouts.owner')

@section('content')
<div class="shop-edit-container">

    <h2>店舗情報変更</h2>

    {{-- 成功メッセージ --}}
    @if (session('success'))
    <p style="color:green; text-align:center; font-weight:bold;">{{ session('success') }}</p>
    @endif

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

    <form method="POST" action="{{ route('owner.shop.update') }}" enctype="multipart/form-data" novalidate>
        @csrf

        <div style="margin-bottom:15px;">
            <label>店舗名</label>
            <input type="text" name="name" value="{{ old('name', $shop->name ?? '') }}" required style="width:100%; padding:8px;">
        </div>

        <div style="margin-bottom:15px;">
            <label>地域</label>
            <input type="text" name="area" value="{{ old('area', $shop->area ?? '') }}" style="width:100%; padding:8px;">
        </div>

        <div style="margin-bottom:15px;">
            <label>ジャンル</label>
            <input type="text" name="genre" value="{{ old('genre', $shop->genre ?? '') }}" style="width:100%; padding:8px;">
        </div>

        <div style="margin-bottom:15px;">
            <label>説明</label>
            <textarea name="description" rows="4" style="width:100%; padding:8px;">{{ old('description', $shop->description ?? '') }}</textarea>
        </div>

        <div style="margin-bottom:15px;">
            <label>住所</label>
            <input type="text" name="address" value="{{ old('address', $shop->address ?? '') }}" style="width:100%; padding:8px;">
        </div>

        <div style="margin-bottom:15px;">
            <label>電話番号</label>
            <input type="text" name="phone" value="{{ old('phone', $shop->phone ?? '') }}" style="width:100%; padding:8px;">
        </div>

        <div style="margin-bottom:15px;">
            <label>店舗画像</label><br>

            {{-- 現在の画像プレビュー --}}
            @if (!empty($shop->image))
            <img id="preview" src="{{ asset($shop->image) }}" alt="店舗画像" style="width:200px; border-radius:8px; margin-bottom:8px;">
            @endif

            <input type="file" name="image" id="image" accept="image/*">
        </div>

        <button type="submit" style="background:#1e63ff; color:#fff; border:none; border-radius:6px; padding:10px 20px; width:100%; cursor:pointer;">登録・更新する</button>
    </form>
</div>


<script>
    document.addEventListener('DOMContentLoaded', () => {
        const input = document.getElementById('image');
        const preview = document.getElementById('preview');

        input.addEventListener('change', (event) => {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = e => {
                    preview.src = e.target.result; // 選択した画像を即時表示
                };
                reader.readAsDataURL(file);
            }
        });
    });
</script>

@endsection