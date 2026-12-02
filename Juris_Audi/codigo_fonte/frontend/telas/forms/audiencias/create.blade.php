@extends('layouts.app')

@section('title', 'Nova audiência')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/audiencias.css') }}">
@endpush

@section('content')

<div class="audiencia-page">
    <div class="audiencia-container">

        <div class="audiencia-header">
            <span class="audiencia-tag">GESTÃO JURÍDICA</span>

            <h1>Nova audiência</h1>

            <p>Cadastre uma audiência vinculada a um processo jurídico.</p>
        </div>

        <form action="{{ route('audiencias.store') }}" method="POST">

            @csrf

            @include('audiencias.form')

            <div class="audiencia-actions">

                <a href="{{ route('audiencias.index') }}"
                   class="audiencia-btn-secondary">
                    Cancelar
                </a>

                <button type="submit" class="audiencia-btn-primary">
                    <i class="bi bi-calendar-check"></i>
                    Cadastrar audiência
                </button>

            </div>

        </form>

    </div>
</div>

@endsection
