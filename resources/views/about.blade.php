<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Favicon -->
    <meta name="theme-color" content="#000000">
    <meta name="msapplication-TileColor" content="#000000">
    <!-- <meta name="msapplication-TileImage" content="./styles/images/favicon_io/mstile-150x150.png"> -->
    <link rel="icon" href="./styles/images/favicon_io/favicon.ico">
    <link rel="shortcut icon" href="./styles/images/favicon_io/favicon.ico">
    <link rel="manifest" href="./styles/images/favicon_io/site.webmanifest">
    <!-- <link rel="mask-icon" href="./styles/images/favicon_io/safari-pinned-tab.svg" color="#000000"> -->
    <link rel="apple-touch-icon" sizes="180x180" href="./styles/images/favicon_io/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="./styles/images/favicon_io/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="./styles/images/favicon_io/favicon-16x16.png">
    <link rel="icon" type="image/png" sizes="192x192" href="./styles/images/favicon_io/android-chrome-192x192.png">
    <link rel="icon" type="image/png" sizes="512x512" href="./styles/images/favicon_io/android-chrome-512x512.png">

    <!-- Title -->
    <title>KV2S</title>

    <!-- Bootstrap css -->
    <link href="./styles/bootstrap/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="./styles/bootstrap/bootstrap-icons.css" rel="stylesheet">

    <!-- Bootstrap Js -->
    <script src="./styles/bootstrap/bootstrap.bundle.min.js"></script>

    <!-- Google Font Domine -->
    <link href="./styles/fonts/Domine.css" rel="stylesheet">

    <!-- Jquery min -->
    <!-- <script src="./styles/jquery/jquery.min.js"></script> -->

    <!-- Jquery full -->
    <script src="./styles/jquery/jquery.js"></script>

    <!-- Datatable -->
    <link href="./styles/DataTables/datatables.min.css" rel="stylesheet">
    <script src="./styles/DataTables/datatables.min.js"></script>

    <!-- Custom Style -->
    <link href="./styles/style.css" rel="stylesheet">
    <link href="./styles/tabstyle.css" rel="stylesheet">
    <link href="./styles/mobilestyle.css" rel="stylesheet">

</head>

<body>
    <header>
        <div class="d-flex align-items-center justify-content-between p-2">
            <div class="logo d-flex align-items-center">
                <img src="./styles/images/logo-tr.png" alt="No img" class="header-logo">
                <h1 class="ms-2">KV2S</h1>
            </div>
            <div class="nav-bar d-flex">
                <a href="./index.html" class="nav-item m-2">Home</a>
                <a href="./products.html" class="nav-item m-2">Products</a>
                <a href="./about.html" class="nav-item m-2">About Us</a>
                
            </div>
            <div class="account-info d-flex align-items-center pe-1">
                <div class="d-flex align-items-center">
                    <button class="btn btn-primary me-3">My Cart <i class="bi bi-cart-check-fill"></i></button>
                </div>
                <a href="#" class="user dropdown-toggle d-flex align-items-center ms-2" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="./styles/images/logo.jpeg" class="dp rounded me-2" alt="">
                    <span>Username</span>
                </a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#">Profile</a></li>
                    <li><a class="dropdown-item" href="#">My Address</a></li>
                    <li><a class="dropdown-item" href="#">My Orders</a></li>
                    <li><a class="dropdown-item" href="#">My Wallet</a></li>
                </ul>
                <!-- <a href="#" class="user d-flex align-items-center ms-1">
                    <span>SigIn/SignUp</span>
                </a> -->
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

    </section>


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