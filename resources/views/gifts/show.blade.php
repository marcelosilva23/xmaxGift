@extends('layouts.main')

@section('content')
    <h1>Detalhes da Prenda</h1>

    {{-- {{ dd($gift) }} --}}

    <div class="card mt-4">
        <div class="card-body">
            <h5 class="card-title">{{ $gift->name }}</h5>

            <p><strong>ID:</strong> {{ $gift->id }}</p>
            <p><strong>Valor Previsto:</strong> {{ $gift->expected_price }} €</p>
            <p><strong>Valor Gasto:</strong> {{ $gift->spent_amount ?? 'Prenda não comprada' }} €</p>
            <p><strong>Diferença de valor:</strong> {{ $gift->expected_price - $gift->spent_amount}} €</p>
            <p><strong>Para quem:</strong> {{ $gift->user_name }}</p>

            {{-- `method="POST"` → HTML só suporta GET e POST
                - `@method('DELETE')` → Laravel converte POST em DELETE
                - `@csrf` → Proteção de segurança do Laravel (obrigatório!) by chatgpt--}}

            <form action="{{ route('gifts.destroy', $gift->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger mt-3">Excluir Prenda</button>
            </form>

            <a href="{{ route('gifts.index') }}" class="btn btn-secondary mt-3">Voltar à Lista</a>
        </div>
    </div>
@endsection
