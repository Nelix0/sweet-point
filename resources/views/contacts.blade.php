@extends('layouts.app')
@section('content')


			<div class=" p-3 pt-5 pb-5  mb-2 bg-danger text-light">
				<h1 class="text-light text-center mt-4 ">Наши адреса</h1>
				<div class="container mt-3 text-center">

					<div class="row justify-content-around mt-5 mb-5">
						<div class="col-4">
								<h4 class=""> Пушкинская, д. 268</h4>
								<p>+7 (3412) 56-77-01</p>
								<p>Будни, с 8:00 до 20:00</p>
								<p>Выходные, с 9:00 до 20:00</p>
						</div>
						<div class="col-4">
							<h4 class="">Ленина, д. 34</h4>
								<p>+7 (3412) 56-77-01</p>
								<p>Будни, с 8:00 до 21:00</p>
								<p>Выходные, с 10:00 до 21:00</p>
						</div>
						<div class="col-4">
							<h4 class="">Кирова, д. 53</h4>
								<p>+7 (3412) 56-77-01</p>
								<p>Будни, с 8:00 до 21:00</p>
								<p>Выходные, с 8:00 до 21:00</p>
						</div>
					</div>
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
