@extends('layouts.app')
@section('content')
		<div class="container">
			<div class=" d-flex justify-content-center mt-5  ">
						<div class="cards d-block ">

							<div class="card mb-3" style="max-width: 600px;">
                                @foreach($products as $product)

                                <div class="row g-0">
									<div class="col-md-4">
										<img src="../public/{{($product->img)}}" class="img-fluid rounded-start" alt="...">
									</div>
									<div class="col-md-8">
										<div class="card-body">
											<h4 class="card-title text-danger">{{($product->titile)}}</h4>
											<p class="card-text mb-2">{{($product->price)}} ₽</p>


                                            <form class="float-start" method="POST" action="{{ route('cart.remove') }}">
                                                @csrf
                                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                <button class="btn btn-outline-danger mt-5" type="submit">
                                                    Удалить
                                                </button>
                                            </form>

										</div>
									</div>
								</div>
                                @endforeach
							</div>
                                <form class="text-center"  action="{{ route('account') }}">
                                    <h3 class="text-danger"></h3>
                                    <button class="btn btn-danger btn-lg rounded-pill px-5 mt-2 mb-5">
                                        Заказать
                                    </button>
                                </form>






						</div>

				</div>
		</div>



@endsection
