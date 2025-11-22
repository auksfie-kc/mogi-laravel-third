@extends('admin.layouts.admin')

@section('content')
<div class="container" style="padding: 30px;">
    <h2>オーナー一覧</h2>

    <table style="width:100%; border-collapse: collapse; text-align:left;">
        <thead style="background:#f3f3f3;">
            <tr>
                <th style="padding:8px;">ID</th>
                <th style="padding:8px;">名前</th>
                <th style="padding:8px;">メールアドレス</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($owners as $owner)
            <tr>
                <td style="padding:8px; border-bottom:1px solid #ddd;">{{ $owner->id }}</td>
                <td style="padding:8px; border-bottom:1px solid #ddd;">{{ $owner->name }}</td>
                <td style="padding:8px; border-bottom:1px solid #ddd;">{{ $owner->email }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection