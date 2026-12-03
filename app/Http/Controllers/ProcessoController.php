<?php

namespace App\Http\Controllers;

use App\Models\Processo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Audiencias;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ProcessoController extends Controller
{
    private function meusProcessos()
    {
        return Processo::where('id_advg', Auth::id());
    }

    public function index(Request $request)
    {
        $hoje = Carbon::today();

    $diasComConflito = Audiencias::selectRaw('DATE(data_audiencia) as data, COUNT(*) as total')
        ->where('data_audiencia', '>=', $hoje)
        ->where('data_audiencia', '<=', $hoje->copy()->addDays(7))
        ->groupByRaw('DATE(data_audiencia)')
        ->havingRaw('COUNT(*) >= 2')
        ->get();

    $mensagemConflito = null;
    $datasComConflito = [];

    if ($diasComConflito->isNotEmpty()) {

        $primeiroDia = Carbon::parse($diasComConflito->first()->data)->format('d/m/Y');
        $mensagemConflito = "Atenção: Você tem múltiplas audiências no dia {$primeiroDia}!";

        $datasComConflito = $diasComConflito->pluck('data')->toArray();
    }


     $mensagemProxima = null;

    $proximasAudiencias = Audiencias::where('data_audiencia', '>=', $hoje)
        ->where('data_audiencia', '<=', $hoje->copy()->addDays(14))
        ->whereNotIn(DB::raw('DATE(data_audiencia)'), $datasComConflito)
        ->orderBy('data_audiencia', 'asc')
        ->get()
        ->unique(function ($item) {
            return Carbon::parse($item->data_audiencia)->format('Y-m-d');
        });

    if ($proximasAudiencias->isNotEmpty()) {

        $datasFormatadas = $proximasAudiencias->map(function($audiencia) {
            return Carbon::parse($audiencia->data_audiencia)->format('d/m/Y');
        })->toArray();

        if (count($datasFormatadas) === 1) {
            $textoDatas = $datasFormatadas[0];
        } elseif (count($datasFormatadas) === 2) {
            $textoDatas = $datasFormatadas[0] . ' e ' . $datasFormatadas[1];
        } else {
            $ultimaData = array_pop($datasFormatadas);
            $textoDatas = implode(', ', $datasFormatadas) . ' e ' . $ultimaData;
        }

        $mensagemProxima = "Lembrete: Você tem audiências agendadas nos dias {$textoDatas}.";
    }


        $query = $this->meusProcessos();

        if ($request->filled('busca')) {
            $busca = $request->busca;

            $query->where(function ($q) use ($busca) {
                $q->where('num_processo', 'ILIKE', "%{$busca}%")
                    ->orWhere('desc_processo', 'ILIKE', "%{$busca}%")
                    ->orWhere('comarca', 'ILIKE', "%{$busca}%")
                    ->orWhere('tribunal_processo', 'ILIKE', "%{$busca}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status_processo', $request->status);
        }

        if ($request->filled('tipo')) {
            $query->where('tipo_processo', $request->tipo);
        }

        switch ($request->ordem) {
            case 'antigos':
                $query->orderBy('created_at', 'asc');
                break;
            case 'prazo':
                $query->orderBy('data_abertura_processo', 'asc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        $processos = $query->paginate(10)->withQueryString();

        $totalProcessos = $this->meusProcessos()->count();
        $emAndamento    = $this->meusProcessos()->where('status_processo', 'andamento')->count();
        $concluidos     = $this->meusProcessos()->where('status_processo', 'concluido')->count();
        $vencidos       = $this->meusProcessos()->where('status_processo', 'vencido')->count();

        return view('processos.index', compact(
            'processos',
            'totalProcessos',
            'emAndamento',
            'concluidos',
            'vencidos',
            'mensagemConflito',
            'mensagemProxima'
        ));
    }

    public function create()
    {
        $dadosPrePreenchidos = session('dados_pre_preenchidos', []);

        return view('processos.create', compact('dadosPrePreenchidos'));
    }

    public function createFromConsulta(Request $request)
    {
        return redirect()
            ->route('processos.create')
            ->with('dados_pre_preenchidos', [
                'num_processo'           => $request->input('num_processo'),
                'tribunal_processo'      => $request->input('tribunal_processo'),
                'vara_processo'          => $request->input('vara_processo'),
                'data_abertura_processo' => $request->input('data_abertura_processo'),
                'desc_processo'          => $request->input('desc_processo'),
                'tipo_processo'          => $request->input('tipo_processo'),
                'comarca'                => $request->input('comarca'),
                'status_processo'        => $request->input('status_processo'),
            ]);
    }

    public function store(Request $request)
    {
        if ($request->filled('num_processo')) {
            $request->merge([
                'num_processo' => preg_replace('/\D/', '', $request->num_processo),
            ]);
        }

        $dados = $request->validate([
            'num_processo'           => 'required|string|max:100|unique:processos,num_processo',
            'id_cliente'             => 'required|string|max:100',
            'tipo_processo'          => 'required|string|max:100',
            'desc_processo'          => 'nullable|string|max:500',
            'data_abertura_processo' => 'nullable|date',
            'vara_processo'          => 'nullable|string|max:500',
            'status_processo'        => 'required|string|in:andamento,concluido,vencido',
            'comarca'                => 'nullable|string|max:500',
            'tribunal_processo'      => 'nullable|string|max:500',
        ]);

        $dados['id_advg'] = Auth::id();

        Processo::create($dados);

        return redirect()
            ->route('processos.index')
            ->with('toast', [
                'tipo'     => 'success',
                'titulo'   => 'Processo criado!',
                'mensagem' => 'As informações foram salvas com sucesso.',
            ]);
    }

    public function show(string $id)
    {
        $processo = $this->meusProcessos()->findOrFail($id);

        return view('processos.show', compact('processo'));
    }

    public function edit(string $id)
    {
        $processo = $this->meusProcessos()->findOrFail($id);

        return view('processos.edit', compact('processo'));
    }

    public function update(Request $request, string $id)
    {
        $processo = $this->meusProcessos()->findOrFail($id);

        if ($request->filled('num_processo')) {
            $request->merge([
                'num_processo' => preg_replace('/\D/', '', $request->num_processo),
            ]);
        }

        $dados = $request->validate([
            'num_processo'           => 'required|string|max:100|unique:processos,num_processo,' . $processo->id,
            'id_cliente'             => 'required|string|max:100',
            'tipo_processo'          => 'required|string|max:100',
            'desc_processo'          => 'nullable|string|max:500',
            'data_abertura_processo' => 'nullable|date',
            'vara_processo'          => 'nullable|string|max:500',
            'status_processo'        => 'required|string|in:andamento,concluido,vencido',
            'comarca'                => 'nullable|string|max:500',
            'tribunal_processo'      => 'nullable|string|max:500',
        ]);

        $processo->update($dados);

        return redirect()
            ->route('processos.index')
            ->with('toast', [
                'tipo'     => 'success',
                'titulo'   => 'Processo atualizado!',
                'mensagem' => 'As alterações foram salvas com sucesso.',
            ]);
    }

    public function destroy(string $id)
    {
        $processo = $this->meusProcessos()->findOrFail($id);
        $processo->delete();

        return redirect()
            ->route('processos.index')
            ->with('sucesso', 'Processo excluído com sucesso!');
    }
}
