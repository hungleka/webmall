@extends('layouts.app')


@section('content')
<h2>Đăng ký cửa hàng của bạn</h2>

<form action="{{route('shops.store')}}" method="post">
    @csrf

    <div class="form-group">
        <label for="name">Tên cửa hàng</label>
        <input type="text" class="form-control" name="name" id="" aria-describedby="helpId" placeholder="">
    </div>

    <div class="form-group">
        <label for="description">Mô tả</label>
        <textarea class="form-control" name="description" id="" rows="3"></textarea>
    </div>

    <button type="submit" class="btn btn-primary">Đăng ký</button>

</form>

@endsection
