<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Chesservation</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700&family=Open+Sans&display=swap" rel="stylesheet">

    <!-- CSS Files -->
    <link href="{{ asset('template/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('template/css/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('template/css/templatemo-topic-listing.css') }}" rel="stylesheet">

    <!-- Font Awesome for Chess Rook -->
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>
<body id="top">

    <main>
        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <a class="navbar-brand text-white text-uppercase d-flex align-items-center" href="#">
                    <i class="fas fa-chess-rook me-2"></i>
                    <span>CHESSERVATION</span>
                </a>
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="hero-section d-flex justify-content-center align-items-center" id="section_1">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 col-12 mx-auto text-center">
                        <h1 class="text-white">Create and Join Tournaments</h1>
                        <h6 class="text-white mt-2">Experience chess like never before with Chesservation</h6>
                        <div class="mt-4">
                            <a href="{{ route('login') }}" class="btn custom-btn btn-lg me-2">
                                <i class="bi-box-arrow-in-right me-1"></i> Login
                            </a>
                            <a href="{{ route('register') }}" class="btn custom-btn btn-lg">
                                <i class="bi-person-plus me-1"></i> Register
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- JS Files -->
    <script src="{{ asset('template/js/jquery.min.js') }}"></script>
    <script src="{{ asset('template/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('template/js/jquery.sticky.js') }}"></script>
    <script src="{{ asset('template/js/click-scroll.js') }}"></script>
    <script src="{{ asset('template/js/custom.js') }}"></script>

</body>
</html>
