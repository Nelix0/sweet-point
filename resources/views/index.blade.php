@extends('layouts.app')
@section('content')
		<div class="p-3 mb-2 bg-danger text-white">
			<div class="container">


				<div class="py-5 my-5">
					<div class="d-flex align-items-center">
						<div class="w-40 me-5">
							<h4 class=" text-start text-center  ">Добро пожаловать в нашу уютную кондитерскую! Здесь каждый десерт — это история, приготовленная с любовью из самых лучших ингредиентов. Мы бережно храним традиции и добавляем к ним капельку волшебства.</h4>
								<div class="d-flex justify-content-center">
									<button class="btn btn-light rounded-pill text-danger border-danger fs-4 mt-4 ">
										Наша продукция
									</button>
								</div>
						</div>

						<div class="float-end">
							<img src="{{ asset('public/assets/img/pas_straw3.jpg') }}" class="rounded-4 float-end " alt="..." height="500" width="500">
						</div>
					</div>
				</div>
			</div>
		</div>




			<div class="about-chef mt-5 mb-5">
    <div class="container ">
        <div class="row">

            <div class="col-md-6 mt-5">
                <div class="aabout-chef-img position-relative">
                    <img
                        src="{{ asset('public/assets/img/konditer8.jpg') }}"
                        class="rounded-4 float-start img-fluid"
                        alt="Шеф"
                        width="400"
                        height="500"
                    />

                </div>
            </div>


            <div class="col-md-6">
                <div class="ms-auto" style="max-width: 500px;">
                    <h3 class="text-danger mb-4">О нас</h3>
                    <p class="fs-5 mb-4">
                        Мы верим, что десерты — это про тёплые моменты.
                        Про свежую клубнику, домашнее варенье, мягкий крем и спокойный летний пикник.
                    </p>
                    <p class="fs-5 mb-4">
                        Наша пекарня — про простую радость и комфортные вкусы. Мы создаём торты и пирожные, которые не перегружены сладостью, а дарят ощущение уюта и лёгкости.
                    </p>
                    <p class="fs-5">
                        Каждое изделие наши кондитеры готовят вручную, с вниманием к деталям и самым важным ингредиентом — любовью.
                        Потому что её действительно можно почувствовать в каждом кусочке.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>










<div class="container-fluid p-0">



    <div class="bg-danger  py-5">
        <div class="container">
            <section class="mb-5">
                <h2 class="text-center text-light mb-4 display-5">Наши торты</h2>

                <div id="cakesCarousel" class="carousel slide mb-4" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <div class="text-center">
                                <img src="{{ asset('public/assets/img/cake_chary.jpg') }}" class="rounded-circle shadow mb-3" alt=" " width="200" height="200">
                                <h4 class="text-light">Свадебные</h4>
                                <p class="text-muted ">От 5 000 ₽</p>
                            </div>
                        </div>

                        <div class="carousel-item">
                            <div class="text-center">
                                <img src="{{ asset('public/assets/img/cake_stra.jpg') }}" class="rounded-circle shadow mb-3" alt=" " width="200" height="200">
                                <h4 class="text-light">Детские</h4>
                                <p class="text-muted">От 3 500 ₽</p>
                            </div>
                        </div>

                        <div class="carousel-item">
                            <div class="text-center">
                                <img src="{{ asset('public/assets/img/cake_chary2.jpg') }}" class="rounded-circle shadow mb-3" alt=" " width="200" height="200">
                                <h4 class="text-light">Дни рождения</h4>
                                <p class="text-light">От 4 000 ₽</p>
                            </div>
                        </div>
                    </div>

                    <button class="carousel-control-prev" type="button" data-bs-target="#cakesCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon bg-light rounded-circle p-2"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#cakesCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon bg-light rounded-circle p-2"></span>
                    </button>
                </div>

                <div class="text-center">
                    <button class="btn btn-light btn-lg rounded-pill px-5 text-danger border-danger        ">
                        Все торты
                    </button>
                </div>
            </section>
        </div>
    </div>


    <div class="bg-white py-5">
        <div class="container">
            <section class="mb-5">
                <h2 class="text-center text-danger mb-4 display-5">Пирожные</h2>

                <div id="pastriesCarousel" class="carousel slide mb-4" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <div class="text-center">
                                <img src="{{ asset('public/assets/img/pas_straw3.jpg') }}" class="rounded-circle shadow mb-3" alt="" width="200" height="200">
                                <h4 class="text-danger">Макаронс</h4>
                                <p class="text-muted">От 150 ₽/шт</p>
                            </div>
                        </div>

                        <div class="carousel-item">
                            <div class="text-center">
                                <img src="{{ asset('public/assets/img/pas_choco2.jpg') }}" class="rounded-circle shadow mb-3" alt="" width="200" height="200">
                                <h4 class="text-danger">Эклеры</h4>
                                <p class="text-muted">От 180 ₽/шт</p>
                            </div>
                        </div>

                        <div class="carousel-item">
                            <div class="text-center">
                                <img src="{{ asset('public/assets/img/pas_mango.jpg') }}" class="rounded-circle shadow mb-3" alt="" width="200" height="200">
                                <h4 class="text-danger">Меренги</h4>
                                <p class="text-muted">От 120 ₽/шт</p>
                            </div>
                        </div>
                    </div>

                    <button class="carousel-control-prev" type="button" data-bs-target="#pastriesCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon bg-danger rounded-circle p-2"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#pastriesCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon bg-danger rounded-circle p-2"></span>
                    </button>
                </div>

                <div class="text-center">
                    <button class="btn btn-danger btn-lg rounded-pill px-5">
                        Все пирожные
                    </button>
                </div>
            </section>
        </div>
    </div>


    <div class="bg-danger py-5">
            <section>
                <h2 class="text-center text-light mb-4 display-5">Десерты</h2>

                <div id="dessertsCarousel" class="carousel slide mb-4" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <div class="text-center">
                                <img src="{{ asset('public/assets/img/des_straw.jpg') }}" class="rounded-circle shadow mb-3" alt="" width="200" height="200">
                                <h4 class="text-light">Тирамису</h4>
                                <p class="text-muted">От 450 ₽</p>
                            </div>
                        </div>

                        <div class="carousel-item">
                            <div class="text-center">
                                <img src="{{ asset('public/assets/img/des_straw2.jpg') }}" class="rounded-circle shadow mb-3" alt="" width="200" height="200">
                                <h4 class="text-light">Чизкейк</h4>
                                <p class="text-muted">От 380 ₽</p>
                            </div>
                        </div>

                        <div class="carousel-item">
                            <div class="text-center">
                                <img src="{{ asset('public/assets/img/pas_straw3.jpg') }}" class="rounded-circle shadow mb-3" alt="" width="200" height="200">
                                <h4 class="text-light">Муссовые</h4>
                                <p class="text-muted">От 350 ₽</p>
                            </div>
                        </div>
                    </div>

                    <button class="carousel-control-prev" type="button" data-bs-target="#dessertsCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon bg-light rounded-circle p-2"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#dessertsCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon bg-light rounded-circle p-2"></span>
                    </button>
                </div>

                <div class="text-center">
                    <button class="btn btn-light btn-lg rounded-pill px-5 text-danger border-danger">
                        Все десерты
                    </button>
                </div>
            </section>
        </div>
    </div>


        <div class="container mb-5">
            <h2 class="text-center text-danger mb-4 display-5 mt-5 mb-5" >Поможем определиться с выбором</h2>
            <form method="POST" action="{{url('/admin/contacts/send')}}" class="row d-flex align-items-center justify-content-center m-auto text-center w-50  p-5 rounded-5 border border-danger border-3 " >
                @csrf
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label fs-5">Имя</label>
                    <input type="text" name="name" class="form-control border border-danger border-1 rounded" id="exampleInputEmail1" aria-describedby="emailHelp">

                </div>
                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label fs-5">Номер телефона</label>
                    <input type="text" name="number" class="form-control border border-danger border-1" id="exampleInputPassword1">
                </div>

                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label fs-5">Почта</label>
                    <input type="email" name="email" class="form-control border border-danger border-1" id="exampleInputPassword1">
                </div>

                <div class="mb-3">
                    <label for="exampleFormControlTextarea1" class="form-label">Сообщение</label>
                    <textarea name="message" class="form-control border border-danger border-1" id="exampleFormControlTextarea1" rows="3"></textarea>
                </div>

                <button type="submit" class="btn btn-danger btn-lg rounded-pill px-5 mt-3 w-50">Отправить</button>
            </form>
        </div>




@endsection
