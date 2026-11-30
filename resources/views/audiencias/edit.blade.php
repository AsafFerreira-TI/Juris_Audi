@extends('layouts.app')

@section('title', 'Editar audiência')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/audiencias.css') }}">
@endpush

@section('content')

<div class="audiencia-page">
    <div class="audiencia-container">

        <div class="audiencia-header">

            <span class="audiencia-tag">GESTÃO JURÍDICA</span>

            <h1>Editar audiência</h1>

            <p>Atualize as informações da audiência cadastrada.</p>

        </div>

        <form action="{{ route('audiencias.update', $audiencia->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            @include('audiencias.form')

            <div class="audiencia-actions">

                <a href="{{ route('audiencias.index') }}"
                   class="audiencia-btn-secondary">
                    Cancelar
                </a>

                <button type="submit" class="audiencia-btn-primary">
                    <i class="bi bi-check-lg"></i>
                    Salvar alterações
                </button>

            </div>

        </form>

    </div>
</div>

@endsection
