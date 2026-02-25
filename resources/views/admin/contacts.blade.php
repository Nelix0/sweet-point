@extends('layouts.admin')
@section('content')
    <div class="container mt-5">
        <h2 class="text-danger mb-4 text-center">Заявки</h2>

        <table class="table table-bordered">
            <thead class="table-danger">
            <tr>
                <th>ID</th>
                <th>Имя</th>
                <th>Телефон</th>
                <th>Почта</th>
                <th>Сообщение</th>

            </tr>
            </thead>
            <tbody>
            @foreach($contacts as $contact)
                <tr>
                    <td>{{ $contact->id }}</td>
                    <td>{{ $contact->name }}</td>
                    <td>{{ $contact->number }}</td>
                    <td>{{ $contact->email }}</td>
                    <td>{{ $contact->message }}</td>

                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
