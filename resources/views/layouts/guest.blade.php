<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CityCare Medical Centre</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}?v=3">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="container min-vh-100 d-flex align-items-center justify-content-center py-4">
    <div class="row shadow-lg rounded-3 overflow-hidden bg-white g-0" style="max-width: 960px; width: 100%;">
        
        <div class="col-md-6 bg-success text-white d-flex flex-column p-0">
            <div class="w-100 bg-success-subtle d-flex justify-content-center align-items-end overflow-hidden" style="height: 450px;">
                <img src="{{ asset('images/doctor2.jpg') }}" alt="CityCare Doctor"
                     style="height: 100%; width: 100%; object-fit: cover; object-position: top center;">
            </div>

            <div class="p-4 flex-grow-1 d-flex flex-column justify-content-center align-items-center text-center">
                <div class="d-flex align-items-center justify-content-center gap-2 mb-3">
                    <i class="fas fa-heart-pulse fs-4"></i>
                    <span class="fw-bold fs-4">CityCare</span>
                </div>

                <div class="text-center px-2">
                    <p class="mb-1 fs-6"><strong class="fs-5">@yield('welcome_heading', 'Welcome Back!')</strong></p>
                    <h5 class="fw-bold mb-2">@yield('welcome_title', 'Your Hospital Management System')</h5>
                    <p class="small opacity-75 mb-0">
                        @yield('welcome_text', "We're glad to have you back. Please sign in to continue.")
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-6 p-4 p-md-5 d-flex flex-column justify-content-center bg-white">
            <div class="mx-auto w-100" style="max-width: 700px;">
                <div class="mb-4">
                    <img src="{{ asset('images/logo.png') }}" alt="CityCare Logo" style="height: 150px; width: auto; object-fit: contain;">
                </div>

                @yield('content')
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
