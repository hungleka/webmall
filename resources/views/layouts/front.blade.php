<!doctype html>
<html class="no-js" lang="vi">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Điện tử - Mẫu eCommerce HTML5</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="/assets/img/favicon.png">

    <!-- all css here -->
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/css/magnific-popup.css">
    <link rel="stylesheet" href="/assets/css/animate.css">
    <link rel="stylesheet" href="/assets/css/owl.carousel.min.css">
    <link rel="stylesheet" href="/assets/css/themify-icons.css">
    <link rel="stylesheet" href="/assets/css/pe-icon-7-stroke.css">
    <link rel="stylesheet" href="/assets/css/icofont.css">
    <link rel="stylesheet" href="/assets/css/meanmenu.min.css">
    <link rel="stylesheet" href="/assets/css/jquery-ui.css">
    <link rel="stylesheet" href="/assets/css/bundle.css">
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/responsive.css">


    @livewireStyles

    <script src="/assets/js/vendor/modernizr-2.8.3.min.js"></script>
</head>

<body>

    <header>
        <div class="header-top-wrapper-2 border-bottom-2">
            <div class="header-info-wrapper pl-200 pr-200">
                <div class="header-contact-info">
                    <ul>
                        <li><i class="pe-7s-call"></i> +0918 231 454</li>
                        <li><i class="pe-7s-mail"></i> <a href="#">congty@gmail.com</a></li>
                    </ul>
                </div>
                <div class="electronics-login-register">
                    <ul>
                        <li><a href="#"><i class="pe-7s-users"></i>Tài khoản của tôi</a></li>
                        <li><a data-toggle="modal" data-target="#exampleCompare" href="#"><i
                                    class="pe-7s-repeat"></i>So sánh</a></li>
                        {{-- <li><a href="wishlist.html"><i class="pe-7s-like"></i>Danh sách yêu thích</a></li> --}}

                        @auth
                        <li>
                            <form action=" {{ url('/logout') }} " method="POST">
                                @csrf
                                <input type="submit" value="Đăng xuất" />
                            </form>
                        </li>
                        @else

                        <li>
                            <a href="{{url('/login')}}">Đăng nhập</a>
                        </li>
                        <li>
                            <a href="{{url('/register')}}">Đăng ký</a>
                        </li>
                        @endauth

                    </ul>
                </div>
            </div>
        </div>
        <div class="header-bottom pt-40 pb-30 clearfix">
            <div class="header-bottom-wrapper pr-200 pl-200">
                <div class="logo-3">
                    <a href="{{route('home')}}">
                        <img src="/assets/img/logo/logo-3.png" alt="">
                    </a>
                </div>
                <div class="categories-search-wrapper">

                    <div class="categories-wrapper">
                        <form action="{{route('products.search')}}" method="GET">
                            <input name="query" placeholder="Nhập từ khóa của bạn" type="text">
                            <button type="submit"> Tìm kiếm </button>
                        </form>
                    </div>
                </div>
                <div class="trace-cart-wrapper">
                    <div class="trace same-style">
                        <div class="same-style-icon">
                            <a href="#"><i class="pe-7s-plane"></i></a>
                        </div>
                        <div class="same-style-text">
                            <a href="#">Sản phẩm <br> theo dõi</a>
                        </div>
                    </div>
                    <div class="categories-cart same-style">
                        <div class="same-style-icon">
                            <a href="{{ route('cart.index') }}"><i class="pe-7s-cart"></i></a>
                        </div>
                        <div class="same-style-text">
                            <a href="{{ route('cart.index') }}">Giỏ hàng của tôi <br>

                                @auth
                                {{Cart::session(auth()->id())->getContent()->count()}}
                                @else
                                0
                                @endauth

                                Mặt hàng</a>
                        </div>
                    </div>
                </div>
                <div class="mobile-menu-area electro-menu d-md-block col-md-12 col-lg-12 col-12 d-lg-none d-xl-none">
                    <div class="mobile-menu">
                        <nav id="mobile-menu-active">
                            <ul class="menu-overflow">
                                <li><a href="{{url('/')}}">TRANG CHỦ</a>

                                </li>
                                <li><a href="#">BLOG</a>

                                </li>
                                <li><a href="#"> Liên hệ </a></li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- header end -->


    @if(session('message'))

    <div class="alert alert-success text-center" role="alert">
        <strong>{{ session('message') }}</strong>
    </div>
    @endif

    @if(session('error'))

    <div class="alert alert-danger text-center" role="alert">
        <strong>{{session('error')}} </strong>
    </div>
    @endif


    @yield('content')



    <footer class="footer-area">
        <div class="footer-top-3 black-bg pt-75 pb-25">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 col-md-6 col-xl-4">
                        <div class="footer-widget mb-40">
                            <h3 class="footer-widget-title-3">Liên hệ với chúng tôi</h3>
                            <div class="footer-info-wrapper-2">
                                <div class="footer-address-electro">
                                    <div class="footer-info-icon2">
                                        <span>Địa chỉ:</span>
                                    </div>
                                    <div class="footer-info-content2">
                                        <p>70 Đường Cộng Hoà
                                            <br>Tân Phú - TP.HCM
                                        </p>
                                    </div>
                                </div>
                                <div class="footer-address-electro">
                                    <div class="footer-info-icon2">
                                        <span>Điện thoại:</span>
                                    </div>
                                    <div class="footer-info-content2">
                                        <p>(+84) 0944 668 899
                                            <br>(+84) 0911 824 777
                                        </p>
                                    </div>
                                </div>
                                <div class="footer-address-electro">
                                    <div class="footer-info-icon2">
                                        <span>Email:</span>
                                    </div>
                                    <div class="footer-info-content2">
                                        <p><a href="#">congty@gmail.com</a>
                                            <br><a href="#">hung@gmail.com</a>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-xl-3">
                        <div class="footer-widget mb-40">
                            <h3 class="footer-widget-title-3">Tài khoản của tôi</h3>
                            <div class="footer-widget-content-3">
                                <ul>
                                    <li><a href="login.html">Đăng nhập tại đây</a></li>
                                    <li><a href="cart.html">Lịch sử giỏ hàng</a></li>
                                    <li><a href="checkout.html"> Lịch sử thanh toán</a></li>
                                    <li><a href="shop.html">Theo dõi sản phẩm</a></li>
                                    <li><a href="register.html">Đăng ký</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-6 col-xl-2">
                        <div class="footer-widget mb-40">
                            <h3 class="footer-widget-title-3">Thông tin</h3>
                            <div class="footer-widget-content-3">
                                <ul>
                                    <li><a href="about-us.html">Giới thiệu về chúng tôi</a></li>
                                    <li><a href="#">Dịch vụ của chúng tôi</a></li>
                                    <li><a href="#">Kế hoạch giá cả</a></li>
                                    <li><a href="#"> Chi tiết nhà cung cấp</a></li>
                                    <li><a href="#">Đối tác liên kết</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-xl-3">
                        <div class="footer-widget widget-right mb-40">
                            <h3 class="footer-widget-title-3">Dịch vụ</h3>
                            <div class="footer-widget-content-3">
                                <ul>
                                    <li><a href="#">Dịch vụ sản phẩm</a></li>
                                    <li><a href="#">Dịch vụ thanh toán</a></li>
                                    <li><a href="#">Dịch vụ giảm giá</a></li>
                                    <li><a href="#">Dịch vụ mua sắm</a></li>
                                    <li><a href="#">Quảng cáo khuyến mãi</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-middle black-bg-2 pt-35 pb-40">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 col-md-4">
                        <div class="footer-services-wrapper mb-30">
                            <div class="footer-services-icon">
                                <i class="pe-7s-car"></i>
                            </div>
                            <div class="footer-services-content">
                                <h3>Miễn phí vận chuyển</h3>
                                <p>Miễn phí vận chuyển tại tp.HCM</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-4">
                        <div class="footer-services-wrapper mb-30">
                            <div class="footer-services-icon">
                                <i class="pe-7s-shield"></i>
                            </div>
                            <div class="footer-services-content">
                                <h3>Bảo đảm tiền bạc</h3>
                                <p>Miễn phí vận chuyển tại tp.HCM</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-4">
                        <div class="footer-services-wrapper mb-30">
                            <div class="footer-services-icon">
                                <i class="pe-7s-headphones"></i>
                            </div>
                            <div class="footer-services-content">
                                <h3>Hỗ trợ trực tuyến</h3>
                                <p>Miễn phí vận chuyển tại tp.HCM</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom  black-bg pt-25 pb-30">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 col-md-5">
                        <div class="footer-menu">
                            <nav>
                                <ul>
                                    <li><a href="#">Chính sách bảo mật</a></li>
                                    <li><a href="blog.html"> Blog</a></li>
                                    <li><a href="#">Trung tâm trợ giúp</a></li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-7">
                        <div class="copyright f-right mrg-5">
                            <p>
                                Bản quyền ©
                                <a href="https://hastech.company/">Ezone</a> 2025 . Tất cả các quyền được bảo lưu.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- modal -->
    <div class="modal fade" id="exampleCompare" tabindex="-1" role="dialog" aria-hidden="true">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span class="pe-7s-close" aria-hidden="true"></span>
        </button>
        <div class="modal-dialog modal-compare-width" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <form action="#">
                        <div class="table-content compare-style table-responsive">
                            <table>
                                <thead>
                                    <tr>
                                        <th></th>
                                        <th>
                                            <a href="#">Xóa <span>x</span></a>
                                            <img src="/assets/img/cart/4.jpg" alt="">
                                            <p>Áo Sequins Blush</p>
                                            <span>đ75.99</span>
                                            <a class="compare-btn" href="#">Thêm vào giỏ hàng</a>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="compare-title">
                                            <h4>Mô tả</h4>
                                        </td>
                                        <td class="compare-dec compare-common">
                                            <p>Lorem Ipsum là văn bản mẫu của ngành in ấn và đánh máy.
                                                Lorem Ipsum đã được sử dụng từ những năm 1500, khi một nhà in chưa biết
                                                đã chọn...</p>
                                        </td>
                                    </tr>
                                    <!-- Các phần khác không thay đổi -->
                                </tbody>
                            </table>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- all js here -->
    <script src="/assets/js/vendor/jquery-1.12.0.min.js"></script>
    <script src="/assets/js/popper.js"></script>
    <script src="/assets/js/bootstrap.min.js"></script>
    <script src="/assets/js/jquery.magnific-popup.min.js"></script>
    <script src="/assets/js/isotope.pkgd.min.js"></script>
    <script src="/assets/js/imagesloaded.pkgd.min.js"></script>
    <script src="/assets/js/jquery.counterup.min.js"></script>
    <script src="/assets/js/waypoints.min.js"></script>
    <script src="/assets/js/ajax-mail.js"></script>
    <script src="/assets/js/owl.carousel.min.js"></script>
    <script src="/assets/js/plugins.js"></script>
    <script src="/assets/js/main.js"></script>

    @livewireScripts
</body>

</html>