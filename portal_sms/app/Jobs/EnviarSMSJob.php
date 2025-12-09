<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use App\Models\Mensagens;

class EnviarSMSJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $registro;

    public function __construct($registro)
    {
        $this->registro = (object) $registro;
    }

    public function handle()
    {
        $row = $this->registro;

        // Buscar dados SMS
        $dados = DB::table('dados_s_m_s')
            ->where('destinatario_id', $row->dest_id)
            ->first();

        if (!$dados) {
            Mensagens::create([
                'destinatario_id' => $row->dest_id,
                'dados_s_m_s_id' => null,
                'mensagem' => 'N/A',
                'status' => 'Falha API',
                'api_response' => 'Dados SMS ausentes'
            ]);
            return;
        }

        // Preparar nome
        $partes = explode(" ", $row->nome);
        $primeiro = $partes[0];
        $ultimo = end($partes);

        // Mensagem final
        $mensagem = "🔔 NOTIFICAÇÃO\nCaro(a) $primeiro $ultimo, enviamos as coordenadas para o pagamento até ao dia 15 do mês em curso.\nEntidade: 237\nReferencia: $dados->campo_mensagem_1\nValor: $dados->campo_mensagem_2 Kz";

        // Validar telefone
        $telefone = preg_replace('/\D/', '', $row->telefone);

        if (!preg_match('/^\d{9}$/', $telefone)) {
            Mensagens::create([
                'destinatario_id' => $row->dest_id,
                'dados_s_m_s_id' => $dados->id,
                'mensagem' => $mensagem,
                'status' => 'Falha API',
                'api_response' => 'Telefone inválido'
            ]);
            return;
        }

        /**
         * NOVO:
         * Trata erros de API sem falhar o Job
         */
        try {

            $response = Http::timeout(10)->post('https://api.smsillico-ao.com/sendsms/json', [
                'authentification' => [
                    'username' => 'grupo',
                    'password' => 'smsillico',
                ],
                'message' => [[
                    'sender' => 'ISPAJ',
                    'text' => $mensagem,
                    'recipients' => [
                        ['gsm' => $telefone],
                    ],
                ]],
            ]);

            Mensagens::create([
                'destinatario_id' => $row->dest_id,
                'dados_s_m_s_id' => $dados->id,
                'mensagem' => $mensagem,
                'status' => $response->successful() ? 'Enviado' : 'Falha API',
                'api_response' => $response->body(),
            ]);

        } catch (\Exception $e) {

            // O Job NÃO falha, apenas regista erro
            Mensagens::create([
                'destinatario_id' => $row->dest_id,
                'dados_s_m_s_id' => $dados->id,
                'mensagem' => $mensagem,
                'status' => 'Erro Conexao',
                'api_response' => $e->getMessage(),
            ]);
        }
    }
}
