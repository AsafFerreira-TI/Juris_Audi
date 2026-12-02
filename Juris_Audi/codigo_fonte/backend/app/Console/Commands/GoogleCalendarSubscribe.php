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

        $client->setScopes([Calendar::CALENDAR]);

        $service = new Calendar($client);


        $entry = new CalendarListEntry();
        $entry->setId($calendarId);


        try {
            $created = $service->calendarList->insert($entry);
            $this->info("Inserção bem-sucedida: {$created->getSummary()} ({$created->getId()})");
            return self::SUCCESS;
        } catch (Throwable $e) {
            $this->error("Falha na inserção: " . $e->getMessage());
            return self::FAILURE;
        }
    }
}
