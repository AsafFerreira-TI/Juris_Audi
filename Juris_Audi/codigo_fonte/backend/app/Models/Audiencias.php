<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Audiencias extends Model
{
    protected $table = 'audiencias';

    public function processo()
{
    return $this->belongsTo(
        Processo::class,
        'id_processo'
    );
}

  protected $fillable = [
    'id_processo',
    'id_advg',
    'data_audiencia',
    'tipo_audiencia',
    'local_audiencia',
    'status_audiencia',
    'obs_audiencia',
    'link_virtual',
    'google_event_id',
    'duracao_minutos',
];

protected $casts = [
    'data_audiencia' => 'datetime',
    'duracao_minutos' => 'integer',
];
}
