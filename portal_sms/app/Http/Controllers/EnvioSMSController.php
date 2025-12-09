<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use App\Models\Mensagens;

class EnvioSMSController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    private function limparTelefone($numero)
    {
        // Remove todos os caracteres não-dígitos
        return preg_replace('/\D/', '', $numero);
    }

    private function telefoneValido($numero)
    {
        // Verifica se o número tem 9 dígitos
        return $numero && preg_match('/^\d{9}$/', $numero);
    }
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // // 🚨 SOLUÇÃO TEMPORÁRIA: Remove o limite de tempo de execução do PHP (30s)
        // set_time_limit(0); 

        // // 1. ENCONTRAR O PONTO DE CONTINUAÇÃO (ÚLTIMO REGISTRO ENVIADO)
        // // Usamos 'id' na tabela mensagens para garantir a ordem sequencial do último processado.
        // $ultimoRegisto = Mensagens::latest('id')->first();
        
        // // Define o ID inicial. Se não houver registros anteriores, começa em 0.
        // $startingId = $ultimoRegisto ? $ultimoRegisto->destinatario_id : 0;
        
        // // Esta função itera sobre destinatários e dados SMS e envia as notificações.
        
        //  DB::table('destinatarios')
        //     ->select(
        //         'destinatarios.id as dest_id',
        //         'destinatarios.nome',
        //         'destinatarios.telefone',
        //         'destinatarios.telefone_alternativo'
        //     )
        //     // 2. APLICAÇÃO DO FILTRO: Começa a partir do ID do último destinatário
        //     ->where('destinatarios.id', '>', $startingId) 
        //     ->orderBy('destinatarios.id')
        //     ->chunk(50, function ($registos) {

        //         foreach ($registos as $row):
                
        //         // 3. BUSCA DOS DADOS SMS DO DESTINATÁRIO ATUAL
        //         $selct_dados_sms = DB::table('dados_s_m_s')
        //             ->where('destinatario_id', $row->dest_id)
        //             ->select(
        //                 'dados_s_m_s.id as dados_id',
        //                 'dados_s_m_s.campo_mensagem_1',
        //                 'dados_s_m_s.campo_mensagem_2'
        //             )
        //             ->first();
                
        //         // Variáveis para guardar o registro da mensagem
        //         $destinatarioId = $row->dest_id;
        //         $dadosSMSId = $selct_dados_sms ? $selct_dados_sms->dados_id : null; 

        //         // === VERIFICAÇÃO ANTI-DUPLICAÇÃO: Pula se o log já existir ===
        //         if ($dadosSMSId && Mensagens::where('destinatario_id', $destinatarioId)
        //                                     ->where('dados_s_m_s_id', $dadosSMSId)
        //                                     ->exists()) {
        //             continue; 
        //         }
        //         // =======================================
                
        //         $mensagem = null;
                
        //         // Se não houver dados SMS associados, CRIA O REGISTRO DE LOG e pula para o próximo.
        //         if (!$selct_dados_sms) {
        //             Mensagens::create([
        //                 'destinatario_id' => $destinatarioId,
        //                 'dados_s_m_s_id'  => $dadosSMSId,
        //                 'mensagem'        => 'N/A', // Não há dados para gerar a mensagem
        //                 'status'          => 'Não Enviado - Dados SMS Ausentes',
        //                 'api_response'    => null,
        //             ]);
        //             continue; // Pula para o próximo destinatário
        //         }
                
        //         $nomeCompleto = $row->nome ?? null;
        //         $primeiroNome = null;
        //         $ultimoNome = null;

        //         if ($nomeCompleto) {
        //             $partes = explode(' ', $nomeCompleto);
        //             $primeiroNome = $partes[0]; // primeira palavra
        //             $ultimoNome = end($partes); // última palavra
        //         }

        //         $tel1 = $this->limparTelefone($row->telefone ?? '');
        //         $tel2 = $this->limparTelefone($row->telefone_alternativo ?? '');

        //         // Lógica para determinar qual telefone usar
        //         if ($this->telefoneValido($tel1)) {
        //             $telefone = $tel1;
        //         }
        //         elseif ($this->telefoneValido($tel2)) {
        //             $telefone = $tel2;
        //         }
        //         else {
        //             $telefone = null;
        //         }


        //         // Criação da mensagem com os dados dinâmicos
        //         $mensagem = "🔔 NOTIFICAÇÃO\nCaro(a) ".$primeiroNome." ".$ultimoNome.", enviamos as coordenadas para o pagamento até ao dia 15 do mês em curso.\nEntidade: 237\nReferencia: ".$selct_dados_sms->campo_mensagem_1."\nValor: ".$selct_dados_sms->campo_mensagem_2." Kz";
                
        //         // O $dadosSMSId já foi definido acima
                
        //         $statusFinal = '';
        //         $apiResponseData = null; // Variável para armazenar a resposta da API
                
        //         if (!empty($telefone)) {
        //             if ($telefone && preg_match('/^\d{9}$/', $telefone)) {
                        
        //                 // 1. Envio HTTP para a API SMS
        //                 $response = Http::withHeaders([
        //                     'Content-Type' => 'application/json',
        //                 ])->post('https://api.smsillico-ao.com/sendsms/json', [
        //                     'authentification' => [
        //                         'username' => 'gr',
        //                         'password' => 'smsillico',
        //                     ],
        //                     'message' => [[
        //                         'sender' => 'ISPAJ',
        //                         'text' => $mensagem,
        //                         'recipients' => [
        //                             ['gsm' => $telefone],
        //                         ],
        //                     ]],
        //                 ]);
                        
        //                 // Salvar a resposta bruta da API (corpo JSON ou string)
        //                 $apiResponseData = $response->body(); 

        //                 // Determinar o status baseado na resposta da API
        //                 if ($response->successful()) {
        //                     $statusFinal = 'Enviado';
        //                 } else {
        //                     // Registra falha na comunicação com o código de status
        //                     $statusFinal = 'Não Enviado - Falha na API SMS (Status: ' . $response->status() . ')';
        //                 }
                    
        //             } else {
        //                 // O número não corresponde à regex de 9 dígitos após a limpeza
        //                 $statusFinal = 'Não Enviado - Telefone Inválido';
        //             }
                    
        //         } else {
        //             // Ambos os telefones estavam vazios ou foram limpos para vazios
        //             $statusFinal = 'Não Enviado - Sem Telefone Registado';
        //             $apiResponseData = 'N/A';
        //         }
                
        //         // 2. Criar Mensagem associada (O registo só acontece uma vez por destinatário)
        //         Mensagens::create([
        //             'destinatario_id' => $destinatarioId,
        //             'dados_s_m_s_id'  => $dadosSMSId,
        //             'mensagem'        => $mensagem,
        //             'status'          => $statusFinal,
        //             'api_response'    => $apiResponseData, // Armazena a resposta da API
        //         ]);

        //         endforeach;

        //     });

        // return "Envio concluído em blocos de 50, a partir do último destinatário registado. (Tempo de execução ilimitado)";


        $ultimoRegisto = Mensagens::latest('id')->first();
        
        // Define o ID inicial. Se não houver registros anteriores, começa em 0.
        $startingId = $ultimoRegisto ? $ultimoRegisto->destinatario_id : 0;

        DB::table('destinatarios')
            ->select(
                'destinatarios.id as dest_id',
                'destinatarios.nome',
                'destinatarios.telefone',
                'destinatarios.telefone_alternativo'
            )
            ->where('destinatarios.id', '>', $startingId) 
            ->orderBy('destinatarios.id')
            ->chunk(5000, function ($registos) {
                foreach ($registos as $registo) {
                    dispatch(new \App\Jobs\EnviarSMSJob($registo));
                }
            });

        return "📨 Envio enviado para a fila. Os SMS serão enviados em segundo plano.";
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}