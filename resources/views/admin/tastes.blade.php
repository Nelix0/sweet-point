@extends('layouts.admin')
@section('content')
    <div class="container mt-5">
        <h2 class="text-danger mb-4 text-center">Начинки</h2>

        <table class="table table-bordered">
            <thead class="table-danger">
            <tr>
                <th>ID</th>
                <th>Название</th>
                <th>Действия</th>
            </tr>
            </thead>
            <tbody>
            @foreach($tastes as $taste)
                <tr>
                    <td>{{ $taste->id }}</td>
                    <td>{{ $taste->name }}</td>
                    <td>
                        <button class="btn btn-danger btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#editTaste{{ $taste->id }}">
                            Редактировать
                        </button>

                        <a href="/admin/tastes/delete/{{ $taste->id }}"
                           class="btn btn-outline-danger btn-sm">
                            Удалить
                        </a>
                    </td>
                </tr>


                <div class="modal fade" id="editTaste{{ $taste->id }}">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header bg-danger text-white">
                                <h5>Редактировать</h5>
                                <button class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <form method="POST" action="/admin/tastes/update/{{ $taste->id }}">
                                @csrf
                                <div class="modal-body">
                                    <input type="text"
                                           name="name"
                                           class="form-control"
                                           value="{{ $taste->name }}">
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
                data-bs-target="#addTaste">
            Добавить начинку
        </button>
        <div class="modal fade" id="addTaste">
            <div class="modal-dialog">
                <div class="modal-content">

                    <div class="modal-header bg-danger text-white ">
                        <h5>Добавить категорию</h5>
                        <button class="btn-close " data-bs-dismiss="modal"></button>
                    </div>

                    <form method="POST" action="/admin/tastes/add">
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
