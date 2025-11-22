@component('mail::message')
# 本日のご予約について

以下の内容でご予約を承っております。

- 店舗：{{ $reservation->shop->name }}
- 日時：{{ \Carbon\Carbon::parse($reservation->reservation_date . ' ' . $reservation->reservation_time)->format('Y/m/d H:i') }}
- 人数：{{ $reservation->people }}

ご来店を心よりお待ちしております。

@endcomponent