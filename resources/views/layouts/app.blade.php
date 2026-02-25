<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Bootstrap demo</title>
    <link href="{{asset('public/assets/css/bootstrap.css')}}" rel="stylesheet">
    <link href="{{asset('public/assets/css/style.css')}}" rel="stylesheet" >
    <script src= "{{asset('public/assets/js/bootstrap.js')}}" defer></script>
    <link rel="icon" type="image/png" sizes="32x32" href="../public/{{ asset('favicon.png') }}">

</head>
    <body class="d-flex flex-column min-vh-100">
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container">

                <a class="navbar-brand" href="{{route('index')}}">Sweet point</a>
                <button
                    class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav position-absolute top-50 start-50 translate-middle fs-5">
                        <li class="nav-item mx-4">
                            <a class="nav-link text-danger active" aria-current="page" href="{{route('cakes')}}">Торты</a>
                        </li>
                        <li class="nav-item mx-4">
                            <a class="nav-link text-danger" href="{{route('pastries')}}">Пирожные</a>
                        </li>
                        <li class="nav-item mx-4">
                            <a class="nav-link text-danger" href="{{route('desserts')}}">{{('Десерты')}}</a>
                        </li>
                        <li class="nav-item mx-4">
                            <a class="nav-link text-danger" href="{{route('contacts')}}">Контакты</a>
                        </li>

                        <div class="d-block  align-content-center ">
                            <a href="{{route('cart')}}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="27" height="27" fill="red" class="bi bi-bag-heart-fill me-5" viewBox="0 0 16 16">
                                    <path d="M11.5 4v-.5a3.5 3.5 0 1 0-7 0V4H1v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V4zM8 1a2.5 2.5 0 0 1 2.5 2.5V4h-5v-.5A2.5 2.5 0 0 1 8 1m0 6.993c1.664-1.711 5.825 1.283 0 5.132-5.825-3.85-1.664-6.843 0-5.132"/>
                                </svg>
                            </a>

                            <a href="{{route('register')}}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="27" height="27" fill="red" class="bi bi-person-circle me-5" viewBox="0 0 16 16">
                                    <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0"/>
                                    <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1"/>
                                </svg>
                            </a>
                        </div>


                    </ul>
                </div>

            </div>


        </nav>
        <main >
            @yield('content')
        </main>
        <div class="footer mt-auto">
            @include('layouts.footer')
        </div>
    </body>

</html>


