<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\CurlHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\RequestException;

class ConsultaController extends Controller
{
    private array $mapaTribunais = [
        // Justiça Estadual
        '8.01' => 'tjac', '8.02' => 'tjal', '8.03' => 'tjap', '8.04' => 'tjam',
        '8.05' => 'tjba', '8.06' => 'tjce', '8.07' => 'tjdft', '8.08' => 'tjes',
        '8.09' => 'tjgo', '8.10' => 'tjma', '8.11' => 'tjmt', '8.12' => 'tjms',
        '8.13' => 'tjmg', '8.14' => 'tjpa', '8.15' => 'tjpb', '8.16' => 'tjpr',
        '8.17' => 'tjpe', '8.18' => 'tjpi', '8.19' => 'tjrj', '8.20' => 'tjrn',
        '8.21' => 'tjrs', '8.22' => 'tjro', '8.23' => 'tjrr', '8.24' => 'tjsc',
        '8.25' => 'tjse', '8.26' => 'tjsp', '8.27' => 'tjto',

        // Justiça Federal
        '4.01' => 'trf1', '4.02' => 'trf2', '4.03' => 'trf3',
        '4.04' => 'trf4', '4.05' => 'trf5', '4.06' => 'trf6',

        // Justiça do Trabalho
        '5.01' => 'trt1', '5.02' => 'trt2', '5.03' => 'trt3', '5.04' => 'trt4',
        '5.05' => 'trt5', '5.06' => 'trt6', '5.07' => 'trt7', '5.08' => 'trt8',
        '5.09' => 'trt9', '5.10' => 'trt10', '5.11' => 'trt11', '5.12' => 'trt12',
        '5.13' => 'trt13', '5.14' => 'trt14', '5.15' => 'trt15', '5.16' => 'trt16',
        '5.17' => 'trt17', '5.18' => 'trt18', '5.19' => 'trt19', '5.20' => 'trt20',
        '5.21' => 'trt21', '5.22' => 'trt22', '5.23' => 'trt23', '5.24' => 'trt24',

        // Tribunais Superiores
        '3.00' => 'stj', '5.00' => 'tst', '6.00' => 'tse', '7.00' => 'stm',
    ];

    public function index()
    {
        return view('consulta');
    }

    public function buscar(Request $request)
    {
        $request->validate([
            'numero_processo' => 'required|string',
            'tribunal'        => 'required|string',
        ]);

        $numeroProcesso = preg_replace('/\D/', '', $request->numero_processo);
        $tribunal = strtolower(trim($request->tribunal));

        if (strlen($numeroProcesso) !== 20) {
            return back()->with('error', 'O número do processo deve conter exatamente 20 dígitos numéricos.');
        }


            $j  = $numeroProcesso[13];
            $tr = substr($numeroProcesso, 14, 2);
            $codigoCnj = "{$j}.{$tr}";

            if (!isset($this->mapaTribunais[$codigoCnj])) {
                return back()->with('error', 'Não foi possível identificar automaticamente o tribunal. Selecione manualmente.');
            }
            $tribunal = $this->mapaTribunais[$codigoCnj];
        

        $cacheKey = "datajud:{$tribunal}:{$numeroProcesso}";

        if (Cache::has($cacheKey)) {
            $resultado = Cache::get($cacheKey);
        } else {
            $resultado = $this->executarBusca($numeroProcesso, $tribunal);

            if (!empty($resultado['erro'])) {
                // Erro transitório: cache curto (10s) para evitar duplo-clique
                Cache::put($cacheKey, $resultado, 10);
            } else {
                // Sucesso ou "não encontrado" definitivo: 1h
                Cache::put($cacheKey, $resultado, 3600);
            }
        }

        if (!empty($resultado['erro'])) {
            return back()->with('error', $resultado['mensagem']);
        }

        return view('consulta', [
            'processo'      => $resultado['processo'] ?? null,
            'mensagem'      => $resultado['mensagem'] ?? null,
            'tribunalUsado' => $tribunal,
        ]);
    }

    /**
     * Executa a busca com Guzzle + cURL, retry agressivo e backoff
     * exponencial com jitter para todos os tipos de erro transitório.
     */
        private function executarBusca(string $numeroProcesso, string $tribunal): array
    {
        // Impede que o PHP mate o script durante os sleeps do retry
        set_time_limit(0);

        $apiKey   = env('DATAJUD_API_KEY', 'APIKey cDZHYzlZa0JadVREZDJCendQbXY6SkJlTzNjLV9TRENyQk1RdnFKZGRQdw==');
        $endpoint = "https://api-publica.datajud.cnj.jus.br/api_publica_{$tribunal}/_search";

        $payload = [
            'query' => [
                'match' => [
                    'numeroProcesso' => $numeroProcesso,
                ],
            ],
        ];

        $handler = extension_loaded('curl')
            ? HandlerStack::create(new CurlHandler())
            : HandlerStack::create();

        $client = new Client([
            'handler'         => $handler,
            'timeout'         => 60,
            'connect_timeout' => 15,
            'http_errors'     => false,
        ]);

        $maxAttempts = 5;
        $currentAttempt = 0;
        $ultimoErro = 'Erro desconhecido';

        while ($currentAttempt < $maxAttempts) {
            $currentAttempt++;

            try {
                $response = $client->post($endpoint, [
                    'headers' => [
                        'Authorization' => $apiKey,
                        'Content-Type'  => 'application/json',
                        'Accept'        => 'application/json',
                    ],
                    'json' => $payload,
                ]);

                $status = $response->getStatusCode();
                $body   = (string) $response->getBody();

                if ($status >= 200 && $status < 300) {
                    $dados = json_decode($body, true) ?? [];
                    $hits         = $dados['hits']['hits'] ?? [];
                    $shardsFailed = $dados['_shards']['failed'] ?? 0;
                    $shardsTotal  = $dados['_shards']['total'] ?? 0;
                    $timedOut     = $dados['timed_out'] ?? false;

                    if (!empty($hits)) {
                        return [
                            'erro'     => false,
                            'processo' => $hits[0]['_source'] ?? null,
                            'mensagem' => null,
                        ];
                    }

                    if ($shardsFailed > 0 || $timedOut) {
                        $ultimoErro = 'A base pública do CNJ está instável.';
                        Log::warning('DataJud: resposta inconsistente', [
                            'numero'        => $numeroProcesso,
                            'shards_failed' => $shardsFailed,
                            'shards_total'  => $shardsTotal,
                            'timed_out'     => $timedOut,
                            'attempt'       => $currentAttempt,
                        ]);

                        if ($currentAttempt < $maxAttempts) {
                            $wait = (8 * $currentAttempt) + rand(2, 5);
                            sleep($wait);
                            continue;
                        }
                        break;
                    }

                    return [
                        'erro'     => false,
                        'processo' => null,
                        'mensagem' => 'Nenhum registro encontrado. A base pública pode ter atraso na indexação de processos recentes.',
                    ];
                }

                $retryable = in_array($status, [429, 500, 502, 503, 504], true);

                if ($retryable && $currentAttempt < $maxAttempts) {
                    $base = ($status === 429) ? 10 : 4;
                    $wait = ($base * (2 ** ($currentAttempt - 1))) + rand(2, 5);

                    Log::warning("DataJud HTTP {$status} - retry em {$wait}s", [
                        'numero'   => $numeroProcesso,
                        'tribunal' => $tribunal,
                        'attempt'  => $currentAttempt,
                    ]);

                    sleep($wait);
                    continue;
                }

                if ($status === 429) {
                    $ultimoErro = 'A base pública do CNJ está saturada (429).';
                } else {
                    $ultimoErro = "A base pública do CNJ retornou erro {$status}.";
                }

                Log::error("DataJud HTTP {$status} - desistindo", [
                    'numero'   => $numeroProcesso,
                    'tribunal' => $tribunal,
                    'attempt'  => $currentAttempt,
                ]);
                break;

            // ---------------------------------------------------------
            // CAPTURA UNIFICADA DE ERROS DE REDE (Guzzle)
            // Pega NetworkTimeoutException, ConnectException, etc.
            // ---------------------------------------------------------
            } catch (\GuzzleHttp\Exception\TransferException $e) {
                $ultimoErro = 'A base pública do CNJ não respondeu a tempo.';

                // Tenta extrair o contexto do cURL se for uma exceção que tenha isso
                $context = [];
                if (method_exists($e, 'getHandlerContext')) {
                    $context = $e->getHandlerContext();
                }

                Log::error('DataJud Network/TransferException', [
                    'message'    => $e->getMessage(),
                    'class'      => get_class($e),
                    'numero'     => $numeroProcesso,
                    'attempt'    => $currentAttempt,
                    'curl_errno' => $context['errno'] ?? null,
                    'curl_error' => $context['error'] ?? null,
                ]);

                if ($currentAttempt < $maxAttempts) {
                    // Backoff para timeout: 10s, 20s, 30s, 40s
                    $wait = (10 * $currentAttempt) + rand(2, 5);
                    sleep($wait);
                    continue;
                }
                break;

            } catch (\Throwable $e) {
                // Erro inesperado que NÃO é de rede (ex: bug no código, erro de sintaxe)
                Log::error('DataJud erro inesperado', [
                    'message' => $e->getMessage(),
                    'class'   => get_class($e),
                    'file'    => $e->getFile(),
                    'line'    => $e->getLine(),
                    'numero'  => $numeroProcesso,
                    'attempt' => $currentAttempt,
                ]);

                return [
                    'erro'     => true,
                    'mensagem' => 'Erro inesperado ao consultar o DataJud. Se o problema persistir, contate o suporte.',
                ];
            }
        }

        return [
            'erro'     => true,
            'mensagem' => "A base pública do CNJ está instável no momento ({$ultimoErro}). Isso é um problema do serviço público, não do sistema. Tente novamente em alguns minutos.",
        ];
    }
}
