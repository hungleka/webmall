<div>
    {{-- In work, do what you enjoy. --}}

    <div class="cart-main-area pt-95 pb-100">
        <div class="container">

            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h1 class="cart-heading">Giỏ hàng</h1>
                    <div class="table-content table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>Xoá</th>
                                    <th>Hình ảnh</th>
                                    <th>Sản phẩm</th>
                                    <th>Giá</th>
                                    <th>Số lượng</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($cartItems as $item)
                                <tr>
                                    <td class="product-remove">
                                        <a href="{{ route('cart.destroy', $item['id']) }}"><i
                                                class="pe-7s-close"></i></a>
                                    </td>

                                    <td class="product-thumbnail">
                                        <a href="#"><img src="assets/img/cart/1.jpg" alt=""></a>
                                    </td>
                                    <td class="product-name"><a href="#">{{ $item['name'] }} </a></td>
                                    <td class="product-price-cart"><span
                                            class="amount">{{Cart::session(auth()->id())->get($item['id'])->getPriceSum()}} VND</span>
                                    </td>
                                    <td class="product-quantity">
                                        <livewire:cart-update-form :item="$item" :key="$item['id']" />
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    {{-- <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="coupon-all">
                                <div class="coupon">
                                    <form action="{{route('cart.coupon')}}" method='get'>
                                        <input id="coupon_code" class="input-text" name="coupon_code" value=""
                                            placeholder="Mã giảm giá" type="text" required>
                                        <input class="button" name="apply_coupon" value="Áp dụng mã giảm giá" type="submit">
                                    </form>
                                </div>

                            </div>
                        </div>
                    </div> --}}
                    <div class="row">
                        <div class="col-md-5 ml-auto">
                            <div class="cart-page-total">
                                <h2>Tổng giỏ hàng</h2>
                                <ul>
                                    <li>Tạm tính<span>{{\Cart::session(auth()->id())->getSubTotal()}} VND</span></li>
                                    <li>Tổng cộng<span>{{\Cart::session(auth()->id())->getTotal()}} VND</span></li>
                                </ul>
                                <a href="{{route('cart.checkout')}}">Tiến hành thanh toán</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
