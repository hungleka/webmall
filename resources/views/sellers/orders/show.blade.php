@extends('layouts.seller')


@section('content')
<h3>Tóm tắt đơn hàng</h3>

<table class="table">
    <thead>
        <tr>
            <th>Tên sản phẩm</th>
            <th>Số lượng</th>
            <th>Giá</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($items as $item)
        <tr>
            <td scope="row">
                {{$item->name}}
            </td>
            <td>
                {{$item->pivot->quantity}}
            </td>e
            <td>
                {{$item->pivot->price}}
            </td>
        </tr>
        @endforeach


    </tbody>
</table>

@endsection