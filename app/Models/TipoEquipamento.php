<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoEquipamento extends Model
{
    protected $table = 'tipos_equipamento';
    protected $fillable = ['nome', 'descricao'];

    // Um tipo de equipamento pode estar em várias ordens de serviço (FK tipo_equipamento_id)
    public function ordensServico()
    {
        return $this->hasMany(OrdemServico::class);
    }
}