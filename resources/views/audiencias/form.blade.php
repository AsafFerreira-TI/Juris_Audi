@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Verifique os campos informados:</strong>

        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="audiencia-grid">

    {{-- Processo --}}

    <div class="audiencia-field full">

        <label for="id_processo">
            Processo vinculado *
        </label>

        <select name="id_processo" id="id_processo" required>

            <option value="">Selecione um processo</option>

            @foreach ($processos as $processo)

                <option value="{{ $processo->id }}"
                    @selected(old('id_processo', $audiencia->id_processo ?? '') == $processo->id)>

                    {{ $processo->num_processo }}

                </option>

            @endforeach

        </select>

        @if ($processos->isEmpty())
            <small>Nenhum processo cadastrado.</small>
        @endif

    </div>

    {{-- Tipo --}}

    <div class="audiencia-field full">

        <label for="tipo_audiencia">
            Tipo de audiência *
        </label>

        <input
            type="text"
            name="tipo_audiencia"
            id="tipo_audiencia"
            list="tipos-audiencia"
            maxlength="255"
            placeholder="Selecione ou informe o tipo"
            value="{{ old('tipo_audiencia', $audiencia->tipo_audiencia ?? '') }}"
            required
        >

        <datalist id="tipos-audiencia">
            <option value="Conciliação">
            <option value="Mediação">
            <option value="Instrução e julgamento">
            <option value="Custódia">
            <option value="Inicial">
            <option value="Outra">
        </datalist>

    </div>

    {{-- Data e horário --}}

    <div class="audiencia-field">

        <label for="data_audiencia">
            Data e horário *
        </label>

        <input
            type="datetime-local"
            name="data_audiencia"
            id="data_audiencia"
            value="{{ old('data_audiencia', isset($audiencia) ? $audiencia->data_audiencia?->format('Y-m-d\TH:i') : '') }}"
            required
        >

    </div>

    {{-- Duração --}}

    <div class="audiencia-field">

        <label for="duracao_minutos">
            Duração em minutos *
        </label>

        <input
            type="number"
            name="duracao_minutos"
            id="duracao_minutos"
            min="5"
            max="1440"
            step="1"
            value="{{ old('duracao_minutos', $audiencia->duracao_minutos ?? 60) }}"
            required
        >

    </div>

    {{-- Status --}}

    <div class="audiencia-field">

        <label for="status_audiencia">
            Status *
        </label>

        <input
            type="text"
            name="status_audiencia"
            id="status_audiencia"
            list="status-audiencia"
            maxlength="100"
            value="{{ old('status_audiencia', $audiencia->status_audiencia ?? 'Agendada') }}"
            required
        >

        <datalist id="status-audiencia">
            <option value="Agendada">
            <option value="Realizada">
            <option value="Cancelada">
            <option value="Remarcada">
        </datalist>

    </div>

    {{-- Local --}}

    <div class="audiencia-field">

        <label for="local_audiencia">
            Local da audiência
        </label>

        <input
            type="text"
            name="local_audiencia"
            id="local_audiencia"
            maxlength="255"
            placeholder="Fórum, tribunal ou endereço"
            value="{{ old('local_audiencia', $audiencia->local_audiencia ?? '') }}"
        >

    </div>

    {{-- Link virtual --}}

    <div class="audiencia-field full">

        <label for="link_virtual">
            Link da audiência virtual
        </label>

        <input
            type="url"
            name="link_virtual"
            id="link_virtual"
            maxlength="2000"
            placeholder="https://"
            value="{{ old('link_virtual', $audiencia->link_virtual ?? '') }}"
        >

    </div>

    {{-- Observações --}}

    <div class="audiencia-field full">

        <label for="obs_audiencia">
            Observações
        </label>

        <textarea
            name="obs_audiencia"
            id="obs_audiencia"
            rows="4"
            placeholder="Informações adicionais sobre a audiência..."
        >{{ old('obs_audiencia', $audiencia->obs_audiencia ?? '') }}</textarea>

    </div>

</div>

<div class="audiencia-google">

    <i class="bi bi-calendar-event"></i>

    <div>
        <strong>Google Calendar</strong>
        <p>A sincronização será realizada automaticamente ao salvar.</p>
    </div>

</div>
