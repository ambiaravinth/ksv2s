<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Favicon -->
    <meta name="theme-color" content="#000000">
    <meta name="msapplication-TileColor" content="#000000">
    <!-- <meta name="msapplication-TileImage" content="{{ asset('styles/images/favicon_io/mstile-150x150.png') }}"> -->
    <link rel="icon" href="{{ asset('styles/images/favicon_io/favicon.ico') }}">
    <link rel="shortcut icon" href="{{ asset('styles/images/favicon_io/favicon.ico') }}">
    <link rel="manifest" href="{{ asset('styles/images/favicon_io/site.webmanifest') }}">
    <!-- <link rel="mask-icon" href="{{ asset('styles/images/favicon_io/safari-pinned-tab.svg') }}" color="#000000"> -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('styles/images/favicon_io/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('styles/images/favicon_io/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('styles/images/favicon_io/favicon-16x16.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('styles/images/favicon_io/android-chrome-192x192.png') }}">
    <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('styles/images/favicon_io/android-chrome-512x512.png') }}">

    <!-- Title -->
    <title>{{ env('APP_NAME') }}</title>

    <!-- Bootstrap css -->
    <link href="{{ asset('styles/bootstrap/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="{{ asset('styles/bootstrap/bootstrap-icons.css') }}" rel="stylesheet">

    <!-- Bootstrap Js -->
    <script src="{{ asset('styles/bootstrap/bootstrap.bundle.min.js') }}"></script>

    <!-- Google Font Domine -->
    <link href="{{ asset('styles/fonts/Domine.css') }}" rel="stylesheet">

    <!-- Jquery min -->
    <!-- <script src="{{ asset('styles/jquery/jquery.min.js') }}"></script> -->

    <!-- Jquery full -->
    <script src="{{ asset('styles/jquery/jquery.js') }}"></script>

    <!-- Datatable -->
    {{-- <link href="{{ asset('styles/DataTables/datatables.min.css') }}" rel="stylesheet"> --}}
    {{-- <script src="{{ asset('styles/DataTables/datatables.min.js') }}"></script> --}}

    <!-- Custom Style -->
    <link href="{{ asset('styles/style.css') }}" rel="stylesheet">
    <link href="{{ asset('styles/tabstyle.css') }}" rel="stylesheet">
    <link href="{{ asset('styles/mobilestyle.css') }}" rel="stylesheet">

</head>

<body>
    <header>
        <div class="d-flex align-items-center justify-content-between p-2">

            <!-- Mobile Menu -->
            <button class="menu-btn btn btn-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobile-menu">
                <i class="bi bi-list"></i>
            </button>
            <div class="mobile-menu offcanvas offcanvas-start bg-dark text-light" tabindex="-1" id="mobile-menu">
                <div class="offcanvas-header">
                    <div class="logo d-flex align-items-center me-3">
                        <img src="./styles/images/logo-tr.png" alt="No img" class="header-logo">
                        <h1 class="ms-2">KV2S</h1>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                <div class="offcanvas-body">
                    <ul class="list-group bg-dark text-light">
                        <a href="./index.html" class="list-group-item list-group-item-action bg-dark text-light active">Home</a>
                        <a href="./products.html" class="list-group-item list-group-item-action bg-dark text-light">Products</a>
                        <a href="./about.html" class="list-group-item list-group-item-action bg-dark text-light">About Us</a>
                    </ul>
                </div>
            </div>

            <!-- Lab Menu -->
            <div class="lab-menu logo align-items-center">
                <img src="./styles/images/logo-tr.png" alt="No img" class="header-logo">
                <h1 class="ms-2">KV2S</h1>
            </div>

            <div class="nav-bar">
                <a href="./index.html" class="nav-item m-2">Home</a>
                <a href="./products.html" class="nav-item m-2">Products</a>
                <a href="./about.html" class="nav-item m-2">About Us</a>
            </div>

            <!-- Account info -->
            <div class="account-info d-flex align-items-center pe-1">
                <!-- <div class="active d-flex">
                    <div class="d-flex align-items-center">
                        <button class="btn btn-primary me-3"><span class="cart">My Cart </span><i
                                class="bi bi-cart-check-fill"></i></button>
                    </div>
                    <a href="#" class="user dropdown-toggle d-flex align-items-center ms-2" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <img src="./styles/images/logo.jpeg" class="dp rounded" alt="">
                        <span class="username ms-2">Username</span>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#">Profile</a></li>
                        <li><a class="dropdown-item" href="#">My Address</a></li>
                        <li><a class="dropdown-item" href="#">My Orders</a></li>
                        <li><a class="dropdown-item" href="#">My Wallet</a></li>
                    </ul>
                </div> -->

                <div class="inactive d-flex">
                    <a href="{{ route('login') }}" class="user d-flex align-items-center ms-1">
                        <span>Sign in</span>
                    </a>
                </div>
            </div>
        </div>

    </header>

    <div class="banner">
        <div class="banner-content">
            <h1>Wellcome to Kavin's home based masala...</h1><br>
            <h5>A Taste of Tradition, Made with Love.</h5>
            <h6>“Bringing you the authentic flavours of Tamil Nadu with homemade masalas, carefully crafted using
                natural spices and traditional goodness.”</h6>
        </div>
    </div>

    <section class="mt-3 mb-3">

        <div class="special-offers mt-3 mb-3">
            <h1>Special Offers</h1>

            <div class="scroll-window mt-3 mb-3 autoScroll" id="autoScroll1">

                <section class="card ms-1 me-1 ">
                    <div class="card-header">
                        <img src="./styles/images/product/p1.png" class="card-img-top" alt="...">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-currency-rupee"></i>500</h5>
                        <p class="card-text">Black Powder</p>
                        <a href="#" class="btn btn-success m-1">
                            <span>Buy now </span><i class="bi bi-bag-fill"></i>
                        </a>
                        <a href="#" class="btn btn-warning m-1">
                            <span>Add to cart </span><i class="bi bi-cart-plus-fill"></i>
                        </a>
                    </div>
                </section>

                <section class="card ms-1 me-1 ">
                    <div class="card-header">
                        <img src="./styles/images/product/p2.png" class="card-img-top" alt="...">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-currency-rupee"></i>500</h5>
                        <p class="card-text">Black Powder</p>
                        <a href="#" class="btn btn-success m-1">
                            <span>Buy now </span><i class="bi bi-bag-fill"></i>
                        </a>
                        <a href="#" class="btn btn-warning m-1">
                            <span>Add to cart </span><i class="bi bi-cart-plus-fill"></i>
                        </a>
                    </div>
                </section>

                <section class="card ms-1 me-1 ">
                    <div class="card-header">
                        <img src="./styles/images/product/p3.png" class="card-img-top" alt="...">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-currency-rupee"></i>500</h5>
                        <p class="card-text">Black Powder</p>
                        <a href="#" class="btn btn-success m-1">
                            <span>Buy now </span><i class="bi bi-bag-fill"></i>
                        </a>
                        <a href="#" class="btn btn-warning m-1">
                            <span>Add to cart </span><i class="bi bi-cart-plus-fill"></i>
                        </a>
                    </div>
                </section>

                <section class="card ms-1 me-1 ">
                    <div class="card-header">
                        <img src="./styles/images/product/p4.png" class="card-img-top" alt="...">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-currency-rupee"></i>500</h5>
                        <p class="card-text">Black Powder</p>
                        <a href="#" class="btn btn-success m-1">
                            <span>Buy now </span><i class="bi bi-bag-fill"></i>
                        </a>
                        <a href="#" class="btn btn-warning m-1">
                            <span>Add to cart </span><i class="bi bi-cart-plus-fill"></i>
                        </a>
                    </div>
                </section>

                <section class="card ms-1 me-1 ">
                    <div class="card-header">
                        <img src="./styles/images/product/p5.png" class="card-img-top" alt="...">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-currency-rupee"></i>500</h5>
                        <p class="card-text">Black Powder</p>
                        <a href="#" class="btn btn-success m-1">
                            <span>Buy now </span><i class="bi bi-bag-fill"></i>
                        </a>
                        <a href="#" class="btn btn-warning m-1">
                            <span>Add to cart </span><i class="bi bi-cart-plus-fill"></i>
                        </a>
                    </div>
                </section>

                <section class="card ms-1 me-1 ">
                    <div class="card-header">
                        <img src="./styles/images/product/p1.png" class="card-img-top" alt="...">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-currency-rupee"></i>500</h5>
                        <p class="card-text">Black Powder</p>
                        <a href="#" class="btn btn-success m-1">
                            <span>Buy now </span><i class="bi bi-bag-fill"></i>
                        </a>
                        <a href="#" class="btn btn-warning m-1">
                            <span>Add to cart </span><i class="bi bi-cart-plus-fill"></i>
                        </a>
                    </div>
                </section>

                <section class="card ms-1 me-1 ">
                    <div class="card-header">
                        <img src="./styles/images/product/p2.png" class="card-img-top" alt="...">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-currency-rupee"></i>500</h5>
                        <p class="card-text">Black Powder</p>
                        <a href="#" class="btn btn-success m-1">
                            <span>Buy now </span><i class="bi bi-bag-fill"></i>
                        </a>
                        <a href="#" class="btn btn-warning m-1">
                            <span>Add to cart </span><i class="bi bi-cart-plus-fill"></i>
                        </a>
                    </div>
                </section>

                <section class="card ms-1 me-1 ">
                    <div class="card-header">
                        <img src="./styles/images/product/p3.png" class="card-img-top" alt="...">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-currency-rupee"></i>500</h5>
                        <p class="card-text">Black Powder</p>
                        <a href="#" class="btn btn-success m-1">
                            <span>Buy now </span><i class="bi bi-bag-fill"></i>
                        </a>
                        <a href="#" class="btn btn-warning m-1">
                            <span>Add to cart </span><i class="bi bi-cart-plus-fill"></i>
                        </a>
                    </div>
                </section>

                <section class="card ms-1 me-1 ">
                    <div class="card-header">
                        <img src="./styles/images/product/p4.png" class="card-img-top" alt="...">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-currency-rupee"></i>500</h5>
                        <p class="card-text">Black Powder</p>
                        <a href="#" class="btn btn-success m-1">
                            <span>Buy now </span><i class="bi bi-bag-fill"></i>
                        </a>
                        <a href="#" class="btn btn-warning m-1">
                            <span>Add to cart </span><i class="bi bi-cart-plus-fill"></i>
                        </a>
                    </div>
                </section>

                <section class="card ms-1 me-1 ">
                    <div class="card-header">
                        <img src="./styles/images/product/p5.png" class="card-img-top" alt="...">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-currency-rupee"></i>500</h5>
                        <p class="card-text">Black Powder</p>
                        <a href="#" class="btn btn-success m-1">
                            <span>Buy now </span><i class="bi bi-bag-fill"></i>
                        </a>
                        <a href="#" class="btn btn-warning m-1">
                            <span>Add to cart </span><i class="bi bi-cart-plus-fill"></i>
                        </a>
                    </div>
                </section>

            </div>
        </div>

        <div class="special-offers mt-3 mb-3">
            <h1>Special Combo</h1>

            <div class="scroll-window mt-3 mb-3 autoScroll" id="autoScroll2">

                <section class="card ms-1 me-1 ">
                    <div class="card-header">
                        <img src="./styles/images/product/p1.png" class="card-img-top" alt="...">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-currency-rupee"></i>500</h5>
                        <p class="card-text">Black Powder</p>
                        <a href="#" class="btn btn-success m-1">
                            <span>Buy now </span><i class="bi bi-bag-fill"></i>
                        </a>
                        <a href="#" class="btn btn-warning m-1">
                            <span>Add to cart </span><i class="bi bi-cart-plus-fill"></i>
                        </a>
                    </div>
                </section>

                <section class="card ms-1 me-1 ">
                    <div class="card-header">
                        <img src="./styles/images/product/p2.png" class="card-img-top" alt="...">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-currency-rupee"></i>500</h5>
                        <p class="card-text">Black Powder</p>
                        <a href="#" class="btn btn-success m-1">
                            <span>Buy now </span><i class="bi bi-bag-fill"></i>
                        </a>
                        <a href="#" class="btn btn-warning m-1">
                            <span>Add to cart </span><i class="bi bi-cart-plus-fill"></i>
                        </a>
                    </div>
                </section>

                <section class="card ms-1 me-1 ">
                    <div class="card-header">
                        <img src="./styles/images/product/p3.png" class="card-img-top" alt="...">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-currency-rupee"></i>500</h5>
                        <p class="card-text">Black Powder</p>
                        <a href="#" class="btn btn-success m-1">
                            <span>Buy now </span><i class="bi bi-bag-fill"></i>
                        </a>
                        <a href="#" class="btn btn-warning m-1">
                            <span>Add to cart </span><i class="bi bi-cart-plus-fill"></i>
                        </a>
                    </div>
                </section>

                <section class="card ms-1 me-1 ">
                    <div class="card-header">
                        <img src="./styles/images/product/p4.png" class="card-img-top" alt="...">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-currency-rupee"></i>500</h5>
                        <p class="card-text">Black Powder</p>
                        <a href="#" class="btn btn-success m-1">
                            <span>Buy now </span><i class="bi bi-bag-fill"></i>
                        </a>
                        <a href="#" class="btn btn-warning m-1">
                            <span>Add to cart </span><i class="bi bi-cart-plus-fill"></i>
                        </a>
                    </div>
                </section>

                <section class="card ms-1 me-1 ">
                    <div class="card-header">
                        <img src="./styles/images/product/p5.png" class="card-img-top" alt="...">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-currency-rupee"></i>500</h5>
                        <p class="card-text">Black Powder</p>
                        <a href="#" class="btn btn-success m-1">
                            <span>Buy now </span><i class="bi bi-bag-fill"></i>
                        </a>
                        <a href="#" class="btn btn-warning m-1">
                            <span>Add to cart </span><i class="bi bi-cart-plus-fill"></i>
                        </a>
                    </div>
                </section>

                <section class="card ms-1 me-1 ">
                    <div class="card-header">
                        <img src="./styles/images/product/p1.png" class="card-img-top" alt="...">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-currency-rupee"></i>500</h5>
                        <p class="card-text">Black Powder</p>
                        <a href="#" class="btn btn-success m-1">
                            <span>Buy now </span><i class="bi bi-bag-fill"></i>
                        </a>
                        <a href="#" class="btn btn-warning m-1">
                            <span>Add to cart </span><i class="bi bi-cart-plus-fill"></i>
                        </a>
                    </div>
                </section>

                <section class="card ms-1 me-1 ">
                    <div class="card-header">
                        <img src="./styles/images/product/p2.png" class="card-img-top" alt="...">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-currency-rupee"></i>500</h5>
                        <p class="card-text">Black Powder</p>
                        <a href="#" class="btn btn-success m-1">
                            <span>Buy now </span><i class="bi bi-bag-fill"></i>
                        </a>
                        <a href="#" class="btn btn-warning m-1">
                            <span>Add to cart </span><i class="bi bi-cart-plus-fill"></i>
                        </a>
                    </div>
                </section>

                <section class="card ms-1 me-1 ">
                    <div class="card-header">
                        <img src="./styles/images/product/p3.png" class="card-img-top" alt="...">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-currency-rupee"></i>500</h5>
                        <p class="card-text">Black Powder</p>
                        <a href="#" class="btn btn-success m-1">
                            <span>Buy now </span><i class="bi bi-bag-fill"></i>
                        </a>
                        <a href="#" class="btn btn-warning m-1">
                            <span>Add to cart </span><i class="bi bi-cart-plus-fill"></i>
                        </a>
                    </div>
                </section>

                <section class="card ms-1 me-1 ">
                    <div class="card-header">
                        <img src="./styles/images/product/p4.png" class="card-img-top" alt="...">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-currency-rupee"></i>500</h5>
                        <p class="card-text">Black Powder</p>
                        <a href="#" class="btn btn-success m-1">
                            <span>Buy now </span><i class="bi bi-bag-fill"></i>
                        </a>
                        <a href="#" class="btn btn-warning m-1">
                            <span>Add to cart </span><i class="bi bi-cart-plus-fill"></i>
                        </a>
                    </div>
                </section>

                <section class="card ms-1 me-1 ">
                    <div class="card-header">
                        <img src="./styles/images/product/p5.png" class="card-img-top" alt="...">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-currency-rupee"></i>500</h5>
                        <p class="card-text">Black Powder</p>
                        <a href="#" class="btn btn-success m-1">
                            <span>Buy now </span><i class="bi bi-bag-fill"></i>
                        </a>
                        <a href="#" class="btn btn-warning m-1">
                            <span>Add to cart </span><i class="bi bi-cart-plus-fill"></i>
                        </a>
                    </div>
                </section>

            </div>
        </div>

        <div class="special-products mt-3 mb-3">
            <h1>Speical Products</h1>

            <div class="list-window row mt-3 mb-3 ms-2 me-2">

                <div class="card col m-1 ">
                    <div class="card-header">
                        <img src="./styles/images/product/p1.png" class="card-img-top" alt="...">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-currency-rupee"></i>500</h5>
                        <p class="card-text">Black Powder</p>
                        <a href="#" class="btn btn-success m-1">
                            <span>Buy now </span><i class="bi bi-bag-fill"></i>
                        </a>
                        <a href="#" class="btn btn-warning m-1">
                            <span>Add to cart </span><i class="bi bi-cart-plus-fill"></i>
                        </a>
                    </div>
                </div>

                <div class="card col m-1 ">
                    <div class="card-header">
                        <img src="./styles/images/product/p2.png" class="card-img-top" alt="...">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-currency-rupee"></i>500</h5>
                        <p class="card-text">Black Powder</p>
                        <a href="#" class="btn btn-success m-1">
                            <span>Buy now </span><i class="bi bi-bag-fill"></i>
                        </a>
                        <a href="#" class="btn btn-warning m-1">
                            <span>Add to cart </span><i class="bi bi-cart-plus-fill"></i>
                        </a>
                    </div>
                </div>

                <div class="card col m-1 ">
                    <div class="card-header">
                        <img src="./styles/images/product/p3.png" class="card-img-top" alt="...">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-currency-rupee"></i>500</h5>
                        <p class="card-text">Black Powder</p>
                        <a href="#" class="btn btn-success m-1">
                            <span>Buy now </span><i class="bi bi-bag-fill"></i>
                        </a>
                        <a href="#" class="btn btn-warning m-1">
                            <span>Add to cart </span><i class="bi bi-cart-plus-fill"></i>
                        </a>
                    </div>
                </div>

                <div class="card col m-1 ">
                    <div class="card-header">
                        <img src="./styles/images/product/p4.png" class="card-img-top" alt="...">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-currency-rupee"></i>500</h5>
                        <p class="card-text">Black Powder</p>
                        <a href="#" class="btn btn-success m-1">
                            <span>Buy now </span><i class="bi bi-bag-fill"></i>
                        </a>
                        <a href="#" class="btn btn-warning m-1">
                            <span>Add to cart </span><i class="bi bi-cart-plus-fill"></i>
                        </a>
                    </div>
                </div>

                <div class="card col m-1 ">
                    <div class="card-header">
                        <img src="./styles/images/product/p5.png" class="card-img-top" alt="...">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-currency-rupee"></i>500</h5>
                        <p class="card-text">Black Powder</p>
                        <a href="#" class="btn btn-success m-1">
                            <span>Buy now </span><i class="bi bi-bag-fill"></i>
                        </a>
                        <a href="#" class="btn btn-warning m-1">
                            <span>Add to cart </span><i class="bi bi-cart-plus-fill"></i>
                        </a>
                    </div>
                </div>

                <div class="card col m-1 ">
                    <div class="card-header">
                        <img src="./styles/images/product/p1.png" class="card-img-top" alt="...">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-currency-rupee"></i>500</h5>
                        <p class="card-text">Black Powder</p>
                        <a href="#" class="btn btn-success m-1">
                            <span>Buy now </span><i class="bi bi-bag-fill"></i>
                        </a>
                        <a href="#" class="btn btn-warning m-1">
                            <span>Add to cart </span><i class="bi bi-cart-plus-fill"></i>
                        </a>
                    </div>
                </div>

                <div class="card col m-1 ">
                    <div class="card-header">
                        <img src="./styles/images/product/p2.png" class="card-img-top" alt="...">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-currency-rupee"></i>500</h5>
                        <p class="card-text">Black Powder</p>
                        <a href="#" class="btn btn-success m-1">
                            <span>Buy now </span><i class="bi bi-bag-fill"></i>
                        </a>
                        <a href="#" class="btn btn-warning m-1">
                            <span>Add to cart </span><i class="bi bi-cart-plus-fill"></i>
                        </a>
                    </div>
                </div>

                <div class="card col m-1 ">
                    <div class="card-header">
                        <img src="./styles/images/product/p3.png" class="card-img-top" alt="...">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-currency-rupee"></i>500</h5>
                        <p class="card-text">Black Powder</p>
                        <a href="#" class="btn btn-success m-1">
                            <span>Buy now </span><i class="bi bi-bag-fill"></i>
                        </a>
                        <a href="#" class="btn btn-warning m-1">
                            <span>Add to cart </span><i class="bi bi-cart-plus-fill"></i>
                        </a>
                    </div>
                </div>

                <div class="card col m-1 ">
                    <div class="card-header">
                        <img src="./styles/images/product/p4.png" class="card-img-top" alt="...">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-currency-rupee"></i>500</h5>
                        <p class="card-text">Black Powder</p>
                        <a href="#" class="btn btn-success m-1">
                            <span>Buy now </span><i class="bi bi-bag-fill"></i>
                        </a>
                        <a href="#" class="btn btn-warning m-1">
                            <span>Add to cart </span><i class="bi bi-cart-plus-fill"></i>
                        </a>
                    </div>
                </div>

                <div class="card col m-1 ">
                    <div class="card-header">
                        <img src="./styles/images/product/p5.png" class="card-img-top" alt="...">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-currency-rupee"></i>500</h5>
                        <p class="card-text">Black Powder</p>
                        <a href="#" class="btn btn-success m-1">
                            <span>Buy now </span><i class="bi bi-bag-fill"></i>
                        </a>
                        <a href="#" class="btn btn-warning m-1">
                            <span>Add to cart </span><i class="bi bi-cart-plus-fill"></i>
                        </a>
                    </div>
                </div>

                <div class="card col m-1 ">
                    <div class="card-header">
                        <img src="./styles/images/product/p5.png" class="card-img-top" alt="...">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-currency-rupee"></i>500</h5>
                        <p class="card-text">Black Powder</p>
                        <a href="#" class="btn btn-success m-1">
                            <span>Buy now </span><i class="bi bi-bag-fill"></i>
                        </a>
                        <a href="#" class="btn btn-warning m-1">
                            <span>Add to cart </span><i class="bi bi-cart-plus-fill"></i>
                        </a>
                    </div>
                </div>

                <div class="card col m-1 ">
                    <div class="card-header">
                        <img src="./styles/images/product/p5.png" class="card-img-top" alt="...">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-currency-rupee"></i>500</h5>
                        <p class="card-text">Black Powder</p>
                        <a href="#" class="btn btn-success m-1">
                            <span>Buy now </span><i class="bi bi-bag-fill"></i>
                        </a>
                        <a href="#" class="btn btn-warning m-1">
                            <span>Add to cart </span><i class="bi bi-cart-plus-fill"></i>
                        </a>
                    </div>
                </div>

                <div class="card col m-1 ">
                    <div class="card-header">
                        <img src="./styles/images/product/p5.png" class="card-img-top" alt="...">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-currency-rupee"></i>500</h5>
                        <p class="card-text">Black Powder</p>
                        <a href="#" class="btn btn-success m-1">
                            <span>Buy now </span><i class="bi bi-bag-fill"></i>
                        </a>
                        <a href="#" class="btn btn-warning m-1">
                            <span>Add to cart </span><i class="bi bi-cart-plus-fill"></i>
                        </a>
                    </div>
                </div>

            </div>
        </div>

    </section>


    <footer>
        <div class="footer-cont w-100 text-light p-3">
            <div class="address m-1">
                <h5>Address</h5>
                <p class="ms-2">12, xxxxxxxxxxxxxxxxx,
                    <br>xxxxxxxxxxxxxxxxxxx,
                    <br>xxxxxxxxxxxxxxxxxx
                    <br>xxxxxxxx - 638 112.
                </p>
            </div>
            <div class="contact m-1">
                <h5>Contact us</h5>
                <p class="ms-2">Email: xxxxxxxx@xxxx.com</p>
                <p class="ms-2">Phone: 9876543210</p>
            </div>
            <div class="social m-1">
                <h5>Social</h5>
                <div class="ms-2">
                    <a href="#" class="m-2"><i class="bi bi-whatsapp"></i></a>
                    <a href="#" class="m-2"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="m-2"><i class="bi bi-threads"></i></a>
                    <a href="#" class="m-2"><i class="bi bi-youtube"></i></a>
                    <a href="#" class="m-2"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="m-2"><i class="bi bi-messenger"></i></a>
                    <a href="#" class="m-2"><i class="bi bi-signal"></i></a>
                    <a href="#" class="m-2"><i class="bi bi-skype"></i></a>
                    <a href="#" class="m-2"><i class="bi bi-snapchat"></i></a>
                    <a href="#" class="m-2"><i class="bi bi-telegram"></i></a>
                    <a href="#" class="m-2"><i class="bi bi-tiktok"></i></a>
                    <a href="#" class="m-2"><i class="bi bi-twitter"></i></a>
                    <a href="#" class="m-2"><i class="bi bi-twitter-x"></i></a>
                </div>
            </div>
            <div class="get-in-touch m-1">
                <h5>Get in Touch</h5>
                <div class="ms-2">
                    <form action="#" method="post">
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Enter email"
                                aria-label="Email Address">
                            <button class="btn btn-outline-info" type="button">Subscribe</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="rights-cont w-100">
            <div class="copyright mt-2 text-light">
                <p>Copyright © 2026 <a href="./index.html">KV2S</a>. All rights reserved.</p>
            </div>
            <div class="developer mt-2 text-light">
                <p class="me-4">Web Designed by <a href="#">ambiaravinth</a></p>
            </div>
        </div>
    </footer>

</body>


<script>
    // const container = document.getElementById('autoScroll');
    document.querySelectorAll('.autoScroll').forEach((container) => {

        let scrollDirection = 1;
        let speed = 2;
        let animationId;

        function autoScroll() {
            const maxScroll = container.scrollWidth - container.clientWidth;

            if (maxScroll <= 0) return;

            container.scrollLeft += speed * scrollDirection;

            // Reached right end
            if (container.scrollLeft >= maxScroll - 1) {
                container.scrollLeft = maxScroll;
                scrollDirection = -1;
            }
            // Reached left end
            else if (container.scrollLeft <= 0) {
                container.scrollLeft = 0;
                scrollDirection = 1;
            }

            animationId = requestAnimationFrame(autoScroll);
        }

        // Start scrolling
        autoScroll();

        // Pause on mouse hover
        container.addEventListener('mouseenter', () => {
            cancelAnimationFrame(animationId);
        });

        // Resume on mouse leave
        container.addEventListener('mouseleave', () => {
            cancelAnimationFrame(animationId);
            autoScroll();
        });

    });
</script>

</html>