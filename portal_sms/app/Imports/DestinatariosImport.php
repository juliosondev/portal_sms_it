<?php

namespace App\Imports;

use App\Models\Destinatario;
use App\Models\DadosSMS;
use App\Models\Mensagens;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class DestinatariosImport implements ToModel, WithHeadingRow
{
    /**
     * Converte cada linha do Excel em um Model
     */
    private function limparTelefone($numero)
    {
        return preg_replace('/\D/', '', $numero);
    }

    private function telefoneValido($numero)
    {
        return $numero && preg_match('/^\d{9}$/', $numero);
    }
    public function model(array $row)
    {
        // dd($row);
        $codEstudante = $row['cod_aluno'] ?? 'ALUNO-' . strtoupper(Str::random(8));
        $destinatario = Destinatario::where('cod_estudante', $row['cod_aluno'])->first();
        if (!$destinatario) {
            $destinatario = Destinatario::create([
                'cod_estudante'        => $codEstudante,
                'nome'                 => $row['nome'] ?? null,
                'telefone'             => $row['no_telefone'] ?? null,
                'curso'                => $row['nome_curso_aluno'] ?? null,
                'telefone_alternativo' => $row['no_telemovel'] ?? null,
                'status'               => 'ativo',
            ]);
        } else {
            $destinatario->update([
                'nome'                 => $row['nome'] ?? $destinatario->nome,
                'telefone'             => $row['no_telefone'] ?? $destinatario->telefone,
                'curso'                => $row['nome_curso_aluno'] ?? $destinatario->curso,
                'telefone_alternativo' => $row['no_telemovel'] ?? $destinatario->telefone_alternativo,
            ]);
        }

        // Criar DadosSMS associados
        $dados_s_m_S = DadosSMS::create([
            'destinatario_id'   => $destinatario->id,
            'campo_mensagem_1'  => $row['ref_multibanco'] ?? null,
            'campo_mensagem_2'  => $row['propina'] ?? null,
            'status'            => 'processando',
        ]);

        // $nomeCompleto = $row['nome'] ?? null;
        // $primeiroNome = null;
        // $ultimoNome = null;

        // if ($nomeCompleto) {
        //     $partes = explode(' ', $nomeCompleto);
        //     $primeiroNome = $partes[0]; // primeira palavra
        //     $ultimoNome = end($partes); // última palavra
        // }

        // $tel1 = $this->limparTelefone($row['no_telefone'] ?? '');
        // $tel2 = $this->limparTelefone($row['no_telemovel'] ?? '');

        // // tenta no_telefone
        // if ($this->telefoneValido($tel1)) {
        //     $telefone = $tel1;
        // }
        // // caso contrário tenta no_telemovel
        // elseif ($this->telefoneValido($tel2)) {
        //     $telefone = $tel2;
        // }
        // // nenhum válido → não envia sms
        // else {
        //     $telefone = null;
        // }


        // // $telefone = $row['no_telefone'] ?? $row['no_telemovel'] ?? null;
        // $mensagem = "🔔 NOTIFICAÇÃO\nCaro(a) ".$primeiroNome." ".$ultimoNome.", enviamos as coordenadas para o pagamento até ao dia 15 do mês em curso.\nEntidade: 237\nReferencia: ".$row['ref_multibanco']."\nValor: ".$row['propina']." Kz";
        // if (!empty($telefone)) {
        //     if ($telefone && preg_match('/^\d{9}$/', $telefone)):
        //         $response = Http::withHeaders([
        //             'Content-Type' => 'application/json',
        //         ])->post('https://api.smsillico-ao.com/sendsms/json', [
        //             'authentification' => [
        //                 'username' => 'grupo',
        //                 'password' => 'smsillico',
        //             ],
        //             'message' => [[
        //                 'sender' => 'ISPAJ',
        //                 'text' => $mensagem,
        //                 'recipients' => [
        //                     ['gsm' => $telefone],
        //                 ],
        //             ]],
        //         ]);
        //         // Criar Mensagem associada
        //         Mensagens::create([
        //             'destinatario_id' => $destinatario->id,
        //             'dados_s_m_s_id'  => $dados_s_m_S->id,
        //             'mensagem'        => $mensagem,
        //             'status'          => 'Enviado',
        //         ]);
        //     else:
        //         // Criar Mensagem associada
        //         Mensagens::create([
        //             'destinatario_id' => $destinatario->id,
        //             'dados_s_m_s_id'  => $dados_s_m_S->id,
        //             'mensagem'        => $mensagem,
        //             'status'          => 'Não Enviado - Telefone Inválido',
        //         ]);
        //     endif;
            
            
        // } else {
        //     // Criar Mensagem associada
        //     Mensagens::create([
        //         'destinatario_id' => $destinatario->id,
        //         'dados_s_m_s_id'  => $dados_s_m_S->id,
        //         'mensagem'        => $mensagem,
        //         'status'          => 'Não Enviado - Sem Telefone Registado',
        //     ]);
        // }

        return $destinatario;
    }
    public function chunkSize(): int
    {
        return 300; // processa 100 linhas por vez
    }
}
