@extends('layouts.app')

@section('title', 'Cadastrar Cliente')

@section('content')

<div class="container py-5">

    <div class="mb-4">
        <h2 class="fw-bold text-dark">Cadastrar Cliente</h2>
        <p class="text-muted">Preencha os dados para adicionar um novo cliente ao sistema.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-black text-white py-3">
            <h5 class="mb-0">
                <i class="fa-solid fa-user-plus me-2" style="color: #f5b400;"></i>
                Informações do Cliente
            </h5>
        </div>

        <div class="card-body p-4">

            <form action="{{ route('clientes.store') }}" method="POST">
                @csrf

                <div class="row">

                    {{-- Nome --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nome completo *</label>
                        <input
                            type="text"
                            name="nome_cli"
                            class="form-control @error('nome_cli') is-invalid @enderror"
                            value="{{ old('nome_cli') }}"
                            placeholder="Digite o nome completo"
                            required
                        >
                        @error('nome_cli')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- CPF --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">CPF *</label>
                        <input
                            type="text"
                            name="cpf_cli"
                            class="form-control @error('cpf_cli') is-invalid @enderror"
                            value="{{ old('cpf_cli') }}"
                            placeholder="000.000.000-00"
                            required
                        >
                        @error('cpf_cli')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- E-mail --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">E-mail</label>
                        <input
                            type="email"
                            name="email_cli"
                            class="form-control @error('email_cli') is-invalid @enderror"
                            value="{{ old('email_cli') }}"
                            placeholder="exemplo@email.com"
                        >
                        @error('email_cli')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Telefone --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Telefone *</label>
                        <input
                            type="text"
                            name="telefone_cli"
                            class="form-control @error('telefone_cli') is-invalid @enderror"
                            value="{{ old('telefone_cli') }}"
                            placeholder="(11) 99999-9999"
                            required
                        >
                        @error('telefone_cli')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Data de nascimento --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Data de nascimento</label>
                        <input
                            type="date"
                            name="nasc_cli"
                            class="form-control @error('nasc_cli') is-invalid @enderror"
                            value="{{ old('nasc_cli') }}"
                        >
                        @error('nasc_cli')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Endereço --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Endereço</label>
                        <input
                            type="text"
                            name="endereco_cli"
                            class="form-control @error('endereco_cli') is-invalid @enderror"
                            value="{{ old('endereco_cli') }}"
                            placeholder="Rua, número, bairro e cidade"
                        >
                        @error('endereco_cli')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('clientes.index') }}"
                       class="btn btn-outline-secondary">
                        Cancelar
                    </a>

                    <button type="submit" class="btn text-dark fw-bold"
                            style="background-color: #f5b400;">
                        <i class="fa-solid fa-floppy-disk me-1"></i>
                        Cadastrar Cliente
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

@endsection
