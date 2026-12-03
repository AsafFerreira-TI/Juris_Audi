@extends('layouts.app')
@section('title', 'Processo')
@section('content')

<link rel="stylesheet" href="{{ asset('css/form.css') }}">

    <div class="container mt-4">

    @include('partials.alerts')
     <form action="{{ route('processos.store') }}" method="POST" enctype="multipart/form-data" class="form-processo">
        <h1>Cadastrar Processo</h1>
        @csrf
        @include('processos._form')

    </form>

    </div>

@endsection
