@extends('layouts.main')

@section('content')
    <h1>Gestão de Prendas de Natal</h1>
    
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome da Prenda</th>
                <th>Valor Previsto (€)</th>
                <th>Valor Gasto (€)</th>
                <th>Pessoa</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @foreach($gifts as $gift)
                <tr>
                    <th scope="row">{{ $gift->id }}</th>
                    <td>{{ $gift->name }}</td>
                    <td>{{ $gift->expected_price }}</td>
                    <td>{{ $gift->spent_amount ?? 'Prenda não comprada' }}</td>
                    <td>{{ $gift->user_name }}</td>
                    <td>
                        <a href="{{ route('gifts.show', $gift->id) }}" class="btn btn-info btn-sm">Ver</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    
@endsection