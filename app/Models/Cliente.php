
<?php

namespace App\Models\Cliente;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Cliente extends Model
{
    protected $table = 'clientes';

    protected $primaryKey = 'id_cliente';

    protected $fillable = [
        'id_advg',
        'nome_cli',
        'cpf_cnpj_cli',
        'tel_cli',
        'email_cli',
    ];

    public function advogado()
    {
        return $this->belongsTo(User::class, 'id_advg');
    }
}
