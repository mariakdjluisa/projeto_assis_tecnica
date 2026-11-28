<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    // Campos que podem ser preenchidos pelo formulário (create/update com $request->all())
    protected $fillable = ['nome', 'email', 'endereco', 'contato'];

    // Um cliente pode ter várias ordens de serviço (FK cliente_id na tabela ordens_servico)
    public function ordensServico()
    {
        return $this->hasMany(OrdemServico::class);
    }
}
