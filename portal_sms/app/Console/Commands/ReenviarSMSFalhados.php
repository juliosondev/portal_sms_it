<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Mensagens;
use App\Jobs\EnviarSMSJob;

class ReenviarSMSFalhados extends Command
{
    protected $signature = 'sms:reenviar-falhados';
    protected $description = 'Reenviar apenas SMS com falha de API ou erro de conexão';

    public function handle()
    {
        $falhados = Mensagens::whereIn('status', ['Falha API', 'Erro Conexao'])->get();

        foreach ($falhados as $row) {
            EnviarSMSJob::dispatch([
                'dest_id' => $row->destinatario_id,
                'telefone' => $row->destinatario->telefone,
                'nome' => $row->destinatario->nome
            ]);
        }

        $this->info("Reenvio concluído.");
    }
}
