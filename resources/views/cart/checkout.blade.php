@extends('layouts.app')

@section('content')

<h2>Thanh toán</h2>

<h3>Thông tin giao hàng</h3>

<form action="{{route('orders.store')}}" method="post">
    @csrf

    <div class="form-group">
        <label for="">Họ và tên</label>
        <input type="text" name="shipping_fullname" id="" class="form-control">
    </div>

    <div class="form-group">
        <label for="">Tỉnh/Thành phố</label>
        <input type="text" name="shipping_state" id="" class="form-control">
    </div>

    <div class="form-group">
        <label for="">Quận/Huyện</label>
        <input type="text" name="shipping_city" id="" class="form-control">
    </div>

    <div class="form-group">
        <label for="">Mã bưu điện</label>
        <input type="number" name="shipping_zipcode" id="" class="form-control">
    </div>

    <div class="form-group">
        <label for="">Địa chỉ nhận hàng</label>
        <input type="text" name="shipping_address" id="" class="form-control">
    </div>

    <div class="form-group">
        <label for="">Số điện thoại</label>
        <input type="text" name="shipping_phone" id="" class="form-control">
    </div>

    <h4>Phương thức thanh toán</h4>

    <div class="form-check">
        <label class="form-check-label">
            <input type="radio" checked class="form-check-input" name="payment_method" id="" value="cash_on_delivery">
            Thanh toán khi nhận hàng
        </label>
    </div>

    <div class="form-check">
        <label class="form-check-label">
            <input type="radio" class="form-check-input" name="payment_method" id="" value="paypal">
            Thanh toán qua Paypal
        </label>
    </div>

    <button type="submit" class="btn btn-primary mt-3">Đặt hàng</button>

</form>

@endsection
