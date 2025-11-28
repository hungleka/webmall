@component('mail::message')
# Hóa Đơn Đã Thanh Toán

Cảm ơn bạn đã mua hàng.

Dưới đây là biên lai của bạn:

<table class="table">
    <thead>
        <tr>
            <th>Tên sản phẩm</th>
            <th>Số lượng</th>
            <th>Giá</th>
        </tr>
    </thead>
    <tbody>
        @foreach($order->items as $item)
        <tr>
            <td scope="row">{{ $item->name }}</td>
            <td>{{ $item->pivot->quantity }}</td>
            <td>{{ $item->pivot->price }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

Tổng cộng: {{$order->grand_total}}

@component('mail::button', ['url' => ''])
Văn bản nút
@endcomponent

Cảm ơn,<br>
{{ config('app.name') }}
@endcomponent
