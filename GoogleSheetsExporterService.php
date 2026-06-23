<?php

namespace App\Services;

use Google_Client;
use Google_Service_Sheets;
use Google_Service_Sheets_ValueRange;
use Google_Service_Sheets_ClearValuesRequest;
use Illuminate\Support\Facades\Log;

class GoogleSheetsExporterService
{
    private $service;
    private $spreadsheetId;
    private $sheetName;

    public function __construct(string $spreadsheetId, string $sheetName = 'Página1')
    {
        $this->spreadsheetId = $spreadsheetId;
        $this->sheetName = $sheetName;
        
        $client = new Google_Client();
        $client->setApplicationName('Laravel Google Sheets Sync');
        $client->setScopes([Google_Service_Sheets::SPREADSHEETS]);
        $client->setAuthConfig(storage_path('app/google/credentials.json'));
        $client->setAccessType('offline');

        $this->service = new Google_Service_Sheets($client);
    }

    /**
     * Limpa a aba e escreve os novos dados.
     */
    public function export(array $headers, array $data)
    {
        try {
            // 1. Limpa o conteúdo atual da aba (Range A:Z)
            $clearRange = $this->sheetName . '!A:Z';
            $clearRequest = new Google_Service_Sheets_ClearValuesRequest();
            $this->service->spreadsheets_values->clear($this->spreadsheetId, $clearRange, $clearRequest);

            // 2. Prepara os dados (Junta Cabeçalho + Dados)
            $values = [$headers];
            foreach ($data as $row) {
                // Pega apenas os valores ignorando as chaves do array associativo
                $values[] = array_values($row);
            }

            // 3. Monta o objeto de requisição
            $body = new Google_Service_Sheets_ValueRange([
                'values' => $values
            ]);

            $params = [
                'valueInputOption' => 'RAW' // RAW ou USER_ENTERED
            ];

            $insertRange = $this->sheetName . '!A1';

            // 4. Executa a inserção
            $this->service->spreadsheets_values->update(
                $this->spreadsheetId, 
                $insertRange, 
                $body, 
                $params
            );

            Log::info("Dados exportados para o Google Sheets com sucesso!");
            return true;

        } catch (\Exception $e) {
            Log::error("Erro ao exportar para o Google Sheets: " . $e->getMessage());
            return false;
        }
    }
}
