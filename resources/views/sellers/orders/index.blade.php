@extends('layouts.seller')


@section('content')

<h4>Đơn hàng</h4>

<table class="table">
    <thead>
        <tr>
            <th>Số đơn hàng</th>
            <th>Trạng thái</th>
            <th>Số lượng sản phẩm</th>
            <th>Địa chỉ giao hàng</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($orders as $subOrder)
        <tr>
            <td scope="row">
                {{$subOrder->order->order_number}}
            </td>
            <td>
                {{$subOrder->status}}

                @if($subOrder->status != 'completed')

                <a href=" {{route('seller.order.delivered', $subOrder)}} " class="btn btn-primary btn-sm">Đánh dấu là đã giao</button>
                    @endif
            </td>

            <td>
                {{$subOrder->item_count}}
            </td>

            <td>
                {!! $subOrder->order->shipping_address !!}
            </td>

            <td>
                <a name="" id="" class="btn btn-primary btn-sm" href="{{route('seller.orders.show', $subOrder)}}" role="button">Xem</a>
            </td>
        </tr>
        @empty

        @endforelse


    </tbody>
</table>


@endsection