<?php

namespace App\Services;

use App\Models\Audiencias;
use Google\Service\Calendar\Event;
use Carbon\CarbonImmutable;
use Google\Client as GoogleClient;
use Google\Service\Calendar;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;


class GoogleCalendarService
{
    private function client(): GoogleClient
    {
        $relativePath = config(
            'services.google_calendar.credentials',
            'storage/app/google-calendar/credentials.json'
        );
        $path = str_starts_with($relativePath, DIRECTORY_SEPARATOR)
            ? $relativePath
            : base_path($relativePath);

        if (!is_file($path)) {
            throw new RuntimeException(
                'Credencial do Google Calendar não encontrada. Confira GOOGLE_CALENDAR_CREDENTIALS.'
            );
        }

        $client = new GoogleClient();
        $client->setApplicationName(config('app.name', 'Laravel'));
        $client->setAuthConfig($path);
        $client->setScopes([Calendar::CALENDAR]);

        return $client;
    }

    /**
     * Retorna os eventos que começam ou ocorrem durante o mês indicado.
     * O timeMin/timeMax usa o fuso configurado no Laravel.
     */
public function eventsForMonth(int $year, int $month): array
{
    $timezone = config('app.timezone', 'UTC');
    $start = CarbonImmutable::create($year, $month, 1, 0, 0, 0, $timezone)->startOfMonth();
    $end = $start->addMonth();

    $service = new Calendar($this->client());

    // 1. Listar todos os calendários acessíveis
    try {
        $calendarList = $service->calendarList->listCalendarList();
    } catch (Throwable $e) {
        Log::error('Falha ao listar calendários do Google.', [
            'message' => $e->getMessage(),
        ]);

        throw new RuntimeException(
            'Não foi possível listar as agendas do Google Calendar.',
            previous: $e
        );
    }

    $allItems = [];
    $errosPorCalendario = [];

    // 2. Iterar sobre cada calendário — falha em um NÃO derruba os outros
    foreach ($calendarList->getItems() as $calendarEntry) {
        $calendarId = $calendarEntry->getId();
        $calendarName = $calendarEntry->getSummary() ?: $calendarId;

        if ($this->deveIgnorarCalendario($calendarId)) {
            continue;
        }

        try {
            $this->coletarEventosDoCalendario(
                $service,
                $calendarId,
                $calendarName,
                $start,
                $end,
                $timezone,
                $allItems
            );
        } catch (Throwable $e) {
            $errosPorCalendario[$calendarId] = $e->getMessage();

            Log::warning('Falha ao consultar calendário específico do Google.', [
                'calendar_id'   => $calendarId,
                'calendar_name' => $calendarName,
                'message'       => $e->getMessage(),
            ]);

            // Continua para o próximo calendário
        }
    }

    // Se NENHUM calendário retornou eventos E houve erros, sinaliza problema
    if (empty($allItems) && !empty($errosPorCalendario) && count($errosPorCalendario) === count($calendarList->getItems())) {
        throw new RuntimeException(
            'Não foi possível carregar nenhuma agenda do Google Calendar.'
        );
    }

    // 3. Ordenar por data de início (usando CarbonImmutable, robusto para dia inteiro)
    usort($allItems, function (array $a, array $b): int {
        $tsA = $this->timestampDoEvento($a['inicio'], $timezone);
        $tsB = $this->timestampDoEvento($b['inicio'], $timezone);

        return $tsA <=> $tsB;
    });

    return $allItems;
}

/**
 * Coleta os eventos de UM calendário, com paginação, e injeta em $allItems.
 * Lança exceção em caso de erro — quem chama decide se propaga ou ignora.
 */
private function coletarEventosDoCalendario(
    Calendar $service,
    string $calendarId,
    string $calendarName,
    CarbonImmutable $start,
    CarbonImmutable $end,
    string $timezone,
    array &$allItems
): void {
    $pageToken = null;

    do {
        $params = [
            'timeMin'       => $start->toRfc3339String(),
            'timeMax'       => $end->toRfc3339String(),
            'singleEvents'  => true,
            'orderBy'       => 'startTime',
            'maxResults'    => 2500,
            'timeZone'      => $timezone,
        ];

        if ($pageToken) {
            $params['pageToken'] = $pageToken;
        }

        $response = $service->events->listEvents($calendarId, $params);

        foreach ($response->getItems() as $event) {
            $eventStart = $event->getStart();
            $eventEnd   = $event->getEnd();

            $allItems[] = [
                'id'          => $event->getId(),
                'titulo'      => $event->getSummary() ?: 'Evento sem título',
                'descricao'   => $event->getDescription() ?: '',
                'local'       => $event->getLocation() ?: '',
                'inicio'      => $eventStart?->getDateTime() ?: $eventStart?->getDate(),
                'fim'         => $eventEnd?->getDateTime() ?: $eventEnd?->getDate(),
                'dia_inteiro' => (bool) ($eventStart?->getDate() && !$eventStart?->getDateTime()),
                'link'        => $event->getHtmlLink(),
                'status'      => $event->getStatus() ?: 'confirmed',
                'calendario'  => $calendarName,
            ];
        }

        $pageToken = $response->getNextPageToken();
    } while ($pageToken);
}

private function deveIgnorarCalendario(string $calendarId): bool
{
    // Feriados brasileiros (qualquer idioma)
    if (str_contains($calendarId, 'brazilian#holiday@group.v.calendar.google.com')) {
        return true;
    }

    // Semanas de números / contatos / tarefas (não são eventos reais)
    $ignorar = [
        //'#weeknum@group.v.calendar.google.com',
        '#contacts@group.v.calendar.google.com',
        '#holiday@group.v.calendar.google.com',
    ];

    foreach ($ignorar as $sufixo) {
        if (str_ends_with($calendarId, $sufixo)) {
            return true;
        }
    }

    return false;
}

/**
 * Converte uma data (ISO com hora OU data pura) em timestamp, respeitando o fuso.
 */
private function timestampDoEvento(?string $data, string $timezone): int
{
    if (!$data) {
        return 0;
    }

    try {
        // Se for apenas data (Y-m-d), Carbon interpreta como meia-noite no fuso
        return CarbonImmutable::parse($data, $timezone)->getTimestamp();
    } catch (Throwable) {
        return 0;
    }
}
 private function montarEvento(Audiencias $audiencia): Event
    {
        $timezone = 'America/Sao_Paulo';

        $inicio = CarbonImmutable::parse(
            $audiencia->data_audiencia,
            $timezone
        )->setTimezone($timezone);

        $fim = $inicio->addMinutes(
            (int) $audiencia->duracao_minutos
        );

        return new Event([
            'summary' => 'Audiência - ' . $audiencia->tipo_audiencia,

            'description' => 'Audiência cadastrada no sistema.',

            'visibility' => 'private',

            'start' => [
                'dateTime' => $inicio->toRfc3339String(),
                'timeZone' => $timezone,
            ],

            'end' => [
                'dateTime' => $fim->toRfc3339String(),
                'timeZone' => $timezone,
            ],

            'reminders' => [
                'useDefault' => false,
                'overrides' => [
                    [
                        'method' => 'email',
                        'minutes' => 1440,
                    ],
                    [
                        'method' => 'popup',
                        'minutes' => 15,
                    ],
                ],
            ],
        ]);
    }

    /**
     * Cria um evento no Google Calendar.
     */
    public function createEvent(Audiencias $audiencia): string
    {
        $service = new Calendar($this->client());

        $calendarId = config(
            'services.google_calendar.id',
            'primary'
        );

        $evento = $service->events->insert(
            $calendarId,
            $this->montarEvento($audiencia)
        );

        return $evento->getId();
    }

    /**
     * Atualiza um evento existente.
     */
    public function updateEvent(
        string $eventId,
        Audiencias $audiencia
    ): void {
        $service = new Calendar($this->client());

        $calendarId = config(
            'services.google_calendar.id',
            'primary'
        );

        $service->events->patch(
            $calendarId,
            $eventId,
            $this->montarEvento($audiencia)
        );
    }

    /**
     * Exclui um evento do Google Calendar.
     */
    public function deleteEvent(string $eventId): void
    {
        $service = new Calendar($this->client());

        $calendarId = config(
            'services.google_calendar.id',
            'primary'
        );

        $service->events->delete(
            $calendarId,
            $eventId
        );
    }

}
