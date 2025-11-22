@extends('owner.layouts.owner')

@section('content')
<div class="reservation-index">

    <h2 style="margin-bottom:20px;">予約一覧</h2>

    @if ($reservations->isEmpty())
    <p>現在、この店舗には予約がありません。</p>
    @else
    <table>
        <thead>
            <tr>
                <th>予約日</th>
                <th>時間</th>
                <th>人数</th>
                <th>ユーザー名</th>
                <th>ステータス</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($reservations as $reservation)
            <tr>
                <td>
                    {{ $reservation->reservation_date }}
                </td>
                <td>
                    {{ \Carbon\Carbon::parse($reservation->reservation_time)->format('H:i') }}
                </td>
                <td>
                    {{ $reservation->people }}人
                </td>
                <td>
                    {{ $reservation->user->name }}
                </td>
                <td>
                    @if ($reservation->status === 'reserved')
                    <span>予約中</span>
                    @elseif ($reservation->status === 'arrived')
                    <span>来店済</span>
                    @elseif ($reservation->status === 'canceled')
                    <span>キャンセル</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

</div>
@endsection