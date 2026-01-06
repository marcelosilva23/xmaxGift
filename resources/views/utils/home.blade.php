@extends('layouts.main')

@section('content')

<h1>Seja Bem-vindo à Lista de Prendas de Natal!</h1>
<br>

<a href="{{route('gifts.index')}}" class="btn btn-danger">Ver Lista de Prendas</a>
    
@endsection