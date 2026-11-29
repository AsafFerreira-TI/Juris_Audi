<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Google\Client as GoogleClient;
use Google\Service\Calendar;
use Google\Service\Calendar\CalendarListEntry;
use Throwable;

class GoogleCalendarSubscribe extends Command
{
    protected $signature = 'google:calendar-subscribe {calendarId}';
    protected $description = 'Insere um calendário partilhado na CalendarList da conta de serviço';

    public function handle(): int
    {
        $calendarId = $this->argument('calendarId');

        // 1. Construir o cliente (mesma lógica do Service)
        $relativePath = config(
            'services.google_calendar.credentials',
            'storage/app/google-calendar/credentials.json'
        );
        $path = str_starts_with($relativePath, DIRECTORY_SEPARATOR)
            ? $relativePath
            : base_path($relativePath);

        if (!is_file($path)) {
            $this->error("Ficheiro de credenciais não encontrado: {$path}");
            return self::FAILURE;
        }

        $client = new GoogleClient();
        $client->setApplicationName(config('app.name', 'Laravel'));
        $client->setAuthConfig($path);
        // Insira na CalendarList requer scope de escrita (calendar ou calendar.calendarlist)
        $client->setScopes([Calendar::CALENDAR]);

        $service = new Calendar($client);

        // 2. Construir entrada CalendarList e inserir
        $entry = new CalendarListEntry();
        $entry->setId($calendarId);
        // Opcional: definir um nome de exibição
        // $entry->setSummaryOverride('A Minha Agenda Principal');

        try {
            $created = $service->calendarList->insert($entry);
            $this->info("Inserção bem-sucedida: {$created->getSummary()} ({$created->getId()})");
            return self::SUCCESS;
        } catch (Throwable $e) {
            // Se já existir, o Google devolve erro; pode tratar como "já inserido"
            $this->error("Falha na inserção: " . $e->getMessage());
            return self::FAILURE;
        }
    }
}
