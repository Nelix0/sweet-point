@extends('layouts.admin')
@section('content')
<div class="container mt-5">
    <h2 class="text-danger mb-4 text-center">Категории</h2>

    <table class="table table-bordered">
        <thead class="table-danger">
        <tr>
            <th>ID</th>
            <th>Название</th>
            <th>Действия</th>
        </tr>
        </thead>
        <tbody>
        @foreach($categories as $category)
        <tr>
            <td>{{ $category->id }}</td>
            <td>{{ $category->name }}</td>
            <td>
                <button class="btn btn-danger btn-sm"
                        data-bs-toggle="modal"
                        data-bs-target="#editCat{{ $category->id }}">
                    Редактировать
                </button>

                <a href="/admin/categories/delete/{{ $category->id }}"
                   class="btn btn-outline-danger btn-sm">
                    Удалить
                </a>
            </td>
        </tr>


        <div class="modal fade" id="editCat{{ $category->id }}">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-danger text-white">
                        <h5>Редактировать</h5>
                        <button class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <form method="POST" action="/admin/categories/update/{{ $category->id }}">
                        @csrf
                        <div class="modal-body">
                            <input type="text"
                                   name="name"
                                   class="form-control"
                                   value="{{ $category->name }}">
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-danger">Сохранить</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
        @endforeach
        </tbody>
    </table>
    <button class="btn btn-danger mb-3"
            data-bs-toggle="modal"
            data-bs-target="#addCategory">
        Добавить категорию
    </button>
    <div class="modal fade" id="addCategory">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header bg-danger text-white ">
                    <h5>Добавить категорию</h5>
                    <button class="btn-close " data-bs-dismiss="modal"></button>
                </div>

                <form method="POST" action="/admin/categories/add">
                    @csrf
                    <div class="modal-body">
                        <input type="text"
                               name="name"
                               class="form-control"
                               placeholder="Название">
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-danger">Добавить</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection
