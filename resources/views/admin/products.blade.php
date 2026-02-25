@extends('layouts.admin')

@section('content')
    <div class="container mt-5">

        <h2 class="text-danger mb-4 text-center">Продукты</h2>

        <button class="btn btn-danger mb-3"
                data-bs-toggle="modal"
                data-bs-target="#addProduct">
            Добавить товар
        </button>

        <table class="table table-bordered align-middle">
            <thead class="table-danger">
            <tr>
                <th>ID</th>
                <th>Фото</th>
                <th>Название</th>
                <th>Опсиание</th>
                <th>Цена</th>
                <th>Category ID</th>
                <th>Taste ID</th>
                <th>Type ID</th>
                <th>Действия</th>
            </tr>
            </thead>
            <tbody>
            @foreach($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>{{ $product->img }}</td>
                    <td>{{ $product->titile }}</td>
                    <td>{{ $product->description }}</td>
                    <td>{{ $product->price }}</td>
                    <td>{{ $product->category_id }}</td>
                    <td>{{ $product->flavor_id }}</td>
                    <td>{{ $product->type_id }}</td>

                    <td>
                        <button class="btn btn-sm btn-danger"
                                data-bs-toggle="modal"
                                data-bs-target="#edit{{ $product->id }}">
                            Редактировать
                        </button>

                        <a href="/admin/products/delete/{{ $product->id }}"
                           class="btn btn-sm btn-outline-danger">
                            Удалить
                        </a>
                    </td>
                </tr>


                <div class="modal fade" id="edit{{ $product->id }}">
                    <div class="modal-dialog">
                        <div class="modal-content">

                            <div class="modal-header bg-danger text-white">
                                <h5>Редактировать товар</h5>
                                <button class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <form method="POST" action="/admin/products/update/{{ $product->id }}">
                                @csrf

                                <div class="modal-body">

                                    <input type="text" name="titile"
                                           class="form-control mb-2"
                                           value="{{ $product->titile }}">

                                    <input type="text" name="description"
                                           class="form-control mb-2"
                                           value="{{ $product->description }}">

                                    <input type="text" name="price"
                                           class="form-control mb-2"
                                           value="{{ $product->price }}">

                                    <input type="text" name="img"
                                           class="form-control mb-2"
                                           value="{{ $product->img }}">

                                    <input type="number" name="category_id"
                                           class="form-control mb-2"
                                           value="{{ $product->category_id }}">

                                    <input type="number" name="flavor_id"
                                           class="form-control mb-2"
                                           value="{{ $product->flavor_id }}">

                                    <input type="number" name="type_id"
                                           class="form-control mb-2"
                                           value="{{ $product->type_id }}">



                                </div>

                                <div class="modal-footer">
                                    <button class="btn btn-danger">
                                        Сохранить
                                    </button>
                                </div>
</form>

</div>
</div>
</div>

@endforeach
</tbody>
</table>

</div>


<div class="modal fade" id="addProduct">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header bg-danger text-white">
                <h5>Добавить товар</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST" action="/admin/products/add">
                @csrf

                <div class="modal-body">

                    <input type="text" name="titile"
                           class="form-control mb-2"
                           placeholder="Название">

                    <input type="text" name="description"
                           class="form-control mb-2"
                           placeholder="Описание">

                    <input type="text" name="price"
                           class="form-control mb-2"
                           placeholder="Цена">

                    <input type="text" name="img"
                           class="form-control mb-2"
                           placeholder="Путь к фото">

                    <input type="number" name="category_id"
                           class="form-control mb-2"
                           placeholder="Category ID">

                    <input type="number" name="flavor_id"
                           class="form-control mb-2"
                           placeholder="Taste ID">

                    <input type="number" name="type_id"
                           class="form-control mb-2"
                           placeholder="Type ID">

                </div>

                <div class="modal-footer">
                    <button class="btn btn-danger">
                        Добавить
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection
