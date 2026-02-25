@extends('layouts.app')
@section('content')

    <div class="container mb-5">
        <div class="row">

            <div class="col-lg-3 mb-4">
                <div class="filter-section p-4 mb-4">
                    <form method="GET" action="{{route('pastries')}}">
                        <h4 class="mb-4">Фильтры</h4>


                        <div class="mb-4">
                            <h6 class="text-danger mb-3">Категории</h6>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach($categories as $category)
                                    <input type="radio" name="category" value="{{$category->id}}" class="btn btn-outline-danger active-category rounded-pill" data-category="all">
                                    {{$category->name}}


                                @endforeach
                            </div>
                        </div>


                        <div class="mb-4">
                            <h6 class="text-danger mb-3">Цена</h6>
                            <div class="mb-3">
                                <div class="input-group mb-3">
                                    <span class="input-group-text">₽</span>
                                    <input type="number" name="price_from" class="form-control" placeholder="От" min="0">
                                </div>

                                <div class="input-group">
                                    <span class="input-group-text">₽</span>
                                    <input type="number" name="price_to" class="form-control" placeholder="До" min="0">
                                </div>
                            </div>
                        </div>


                        <div class="mb-4">
                            <h6 class="text-danger mb-3">Начинка</h6>
                            @foreach($flavors as $flavor)
                                <div class="form-check mb-2">
                                    <input class="form-check-input checkbox-danger" name="flavor[]" value="{{$flavor->id}}" type="checkbox" id="flavor{{$flavor->id}}" >
                                    <label class="form-check-label" for="flavor{{$flavor->id}}">
                                        {{$flavor->name}}
                                    </label>
                                </div>
                            @endforeach

                        </div>

                        <button class="btn btn-danger w-100 rounded-pill mb-3" type="submit" >
                            Применить
                        </button>

                        <button class="btn btn-danger w-100 rounded-pill" id="resetFilters">
                            Сбросить фильтры
                        </button>
                    </form>

                </div>


            </div>


            <div class="col-lg-9 mt-5">
                <div class="row row-cols-1 row-cols-md-3 g-4">
                    @foreach($array as $a)
                        <div class="col">
                            <a href="{{ route('card', ['id'=>$a->id]) }}" class="text-decoration-none">
                                <div class="card h-100">
                                    <img src="../public/{{$a->img}}" class="card-img-top" alt="...">
                                    <div class="card-body bg-danger text-light text-center">
                                        <h5 class="card-title">{{$a->titile}}</h5>
                                        <p class="card-text">{{$a->price}}₽</p>

                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach

                </div>
            </div>
        </div>
    </div>



@endsection
