<?php

namespace App\Http\Controllers;

use App\Models\Audiencias;
use App\Models\Processo;
use App\Services\GoogleCalendarService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Throwable;

class AudienciaController extends Controller
{
    /**
     * Lista as audiências do advogado logado.
     */
    public function index()
    {
        $audiencias = Audiencias::with('processo')
            ->where('id_advg', Auth::id())
            ->orderBy('data_audiencia')
            ->paginate(15);

        return view('audiencias.index', compact('audiencias'));
    }

    /**
     * Exibe o formulário de cadastro.
     */
    public function create()
    {
        $processos = Processo::where('id_advg', Auth::id())
            ->orderBy('num_processo')
            ->get();

        return view('audiencias.create', compact('processos'));
    }

    /**
     * Cadastra e sincroniza automaticamente.
     */
    public function store(
        Request $request,
        GoogleCalendarService $calendar
    ) {
        $dados = $this->validarDados($request);

        $processo = Processo::where('id_advg', Auth::id())
            ->findOrFail($dados['id_processo']);

        $audiencia = Audiencias::create([
            ...$dados,
            'id_advg' => Auth::id(),
        ]);

        try {
            $eventId = $calendar->createEvent($audiencia);

            $audiencia->update([
                'google_event_id' => $eventId,
            ]);

            return redirect()
                ->route('audiencias.index')
                ->with('success', 'Audiência cadastrada e sincronizada com o Google Calendar!');
        } catch (Throwable $e) {
            Log::error('Erro ao criar evento Google Calendar', [
                'audiencia_id' => $audiencia->id,
                'erro' => $e->getMessage(),
            ]);

            return redirect()
                ->route('audiencias.index')
                ->with('warning', 'Audiência cadastrada no sistema, mas não foi possível sincronizar com o Google Calendar. Verifique a configuração.');
        }
    }

    /**
     * Exibe uma audiência.
     */
    public function show(string $id)
    {
        $audiencia = $this->minhaAudiencia($id);

        return view('audiencias.show', compact('audiencia'));
    }

    /**
     * Exibe o formulário de edição.
     */
    public function edit(string $id)
    {
        $audiencia = $this->minhaAudiencia($id);

        $processos = Processo::where('id_advg', Auth::id())
            ->orderBy('num_processo')
            ->get();

        return view(
            'audiencias.edit',
            compact('audiencia', 'processos')
        );
    }

    /**
     * Atualiza a audiência e o evento Google.
     */
    public function update(
        Request $request,
        string $id,
        GoogleCalendarService $calendar
    ) {
        $audiencia = $this->minhaAudiencia($id);

        $dados = $this->validarDados($request);

        Processo::where('id_advg', Auth::id())
            ->findOrFail($dados['id_processo']);

        $audiencia->update($dados);

        try {
            if ($audiencia->google_event_id) {
                $calendar->updateEvent(
                    $audiencia->google_event_id,
                    $audiencia
                );
            } else {
                $eventId = $calendar->createEvent($audiencia);

                $audiencia->update([
                    'google_event_id' => $eventId,
                ]);
            }

            return redirect()
                ->route('audiencias.index')
                ->with('success', 'Audiência atualizada e sincronizada!');
        } catch (Throwable $e) {
            Log::error('Erro ao atualizar evento Google Calendar', [
                'audiencia_id' => $audiencia->id,
                'erro' => $e->getMessage(),
            ]);

            return redirect()
                ->route('audiencias.index')
                ->with('warning', 'Audiência atualizada no sistema, mas houve falha na sincronização com o Google Calendar.');
        }
    }

    /**
     * Exclui o evento Google e a audiência.
     */
    public function destroy(
        string $id,
        GoogleCalendarService $calendar
    ) {
        $audiencia = $this->minhaAudiencia($id);

        try {
            if ($audiencia->google_event_id) {
                $calendar->deleteEvent(
                    $audiencia->google_event_id
                );
            }

            $audiencia->delete();

            return redirect()
                ->route('audiencias.index')
                ->with('success', 'Audiência excluída com sucesso!');
        } catch (Throwable $e) {
            Log::error('Erro ao excluir audiência do Google Calendar', [
                'audiencia_id' => $audiencia->id,
                'erro' => $e->getMessage(),
            ]);

            return back()->with(
                'error',
                'Não foi possível excluir a audiência. Verifique a sincronização com o Google Calendar.'
            );
        }
    }

    /**
     * Busca somente audiências do advogado logado.
     */
    private function minhaAudiencia(string $id): Audiencias
    {
        return Audiencias::where('id_advg', Auth::id())
            ->findOrFail($id);
    }

    /**
     * Valida os dados do formulário.
     */
    private function validarDados(Request $request): array
    {
        return $request->validate([
            'id_processo' => [
                'required',
                'integer',
                'exists:processos,id',
            ],

            'data_audiencia' => [
                'required',
                'date',
            ],

            'duracao_minutos' => [
                'required',
                'integer',
                'min:5',
                'max:1440',
            ],

            'tipo_audiencia' => [
                'required',
                'string',
                'max:255',
            ],

            'local_audiencia' => [
                'nullable',
                'string',
                'max:255',
            ],

            'status_audiencia' => [
                'required',
                'string',
                'max:100',
            ],

            'obs_audiencia' => [
                'nullable',
                'string',
            ],

            'link_virtual' => [
                'nullable',
                'url',
                'max:2000',
            ],
        ]);
    }
}
