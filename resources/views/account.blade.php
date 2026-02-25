@extends('layouts.app')
@section('content')

    <div class="container mt-5">
        <div class="text-center ">
            @auth
                <img src="{{ asset('public/assets/img/avatar.jpg') }}" class="rounded-circle shadow mb-3" alt="" width="200" height="200">
                <h4>{{ Auth::user()->name }}</h4>
                <p class="text-muted">{{ Auth::user()->email }}</p>
        </div>
    </div>

    <div class="container d-flex justify-content-center mt-4 gap-3">
        <h2 class="text-center text-danger">Заказы</h2>
    </div>

    <div class="container d-flex justify-content-center">
        <div class="col-lg-9 mt-5">
            <div class="row row-cols-1 row-cols-md-4 g-4">
                @foreach($products as $product)
                    <div class="col">
                        <div class="card h-100">
                            <img src="../public/{{ ($product->img) }}" class="card-img-top" alt="{{ $product->titile }}">
                            <div class="card-body bg-danger text-light text-center">
                                <h5 class="card-title">{{ $product->titile }}</h5>
                                <p class="card-text"> {{ $product->price }}₽</p>

                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="container d-flex justify-content-center mt-5 mb-5">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-danger">
                Выйти
            </button>
        </form>
    </div>

    @else
        <div class="alert alert-warning">
            Вы не авторизованы.
            <a href="{{ route('login') }}">Войти</a> или
            <a href="{{ route('register') }}">Зарегистрироваться</a>
        </div>
    @endauth

@endsection
