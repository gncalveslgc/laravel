<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class registrarAtividadeModel extends Model
{
    //definir o banco de dados
    use Hasfactory;
    protected $table = 'registro'; //tabela do banco
}//fim da model 
