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
                    <a class="nav-link text-danger" href="/admin/products">Продукты</a>
                </li>
                <li class="nav-item mx-4">
                    <a class="nav-link text-danger" href="/admin/categories">Категории</a>
                </li>
                <li class="nav-item mx-4">
                    <a class="nav-link text-danger" href="/admin/tastes">Начинки</a>
                </li>
                <li class="nav-item mx-4">
                    <a class="nav-link text-danger active" aria-current="page" href="/admin/contacts">Обратная связь</a>
                </li>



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
