@extends('layouts.app')
@section('content')
    <div class="container mt-5 ">
            <div class="float-start me-5">

                <img src="../public/{{ $card->img }}" alt="" width="300px" class="border ">
            </div>
            <div class="row ">
                <h2 class="text-danger">{{ $card->titile }}</h2>
                <p>{{ $card->price }}₽</p>
                <h4 class="text-danger">Начинка</h4>
                <p>{{ $card->flavor_id }}</p>
                <h4 class="text-danger">Описание</h4>
                <p style="width: 500px;" >{{ $card->description }}</p>
            </div>
            <form class="float-start" method="POST" action="{{route('cart.add')}}">
                @csrf
                <input type="hidden" name="product_id" value="{{$card->id}}">
                <button class="btn btn-danger btn-lg rounded-pill px-5" type="submit">
                    Добавить в корзину
                </button>
            </form>

    </div>

@endsection
