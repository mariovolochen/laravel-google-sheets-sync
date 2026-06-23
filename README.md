# Laravel Google Sheets Exporter 📊☁️

Este pacote ensina como conectar sua aplicação Laravel à API do Google (via `google/apiclient`) para **exportar dados do seu Banco de Dados diretamente para uma planilha do Google Sheets**.

Muitas empresas pedem que relatórios (Vendas, Leads, Clientes) sejam jogados no Google Sheets automaticamente (ex: todo final do dia). Este Service abstrai essa complexidade.

## 🛠️ Requisitos
- Pacote oficial do Google: `composer require google/apiclient`
- Uma conta de Serviço no Google Cloud Console com acesso ao Google Sheets API.
- Um arquivo `credentials.json` salvo em `storage/app/google/credentials.json`.

## 🚀 Como usar

```php
use App\Services\GoogleSheetsExporterService;
use App\Models\Sale;

// Cria o serviço com o ID da sua planilha e a Aba (Sheet)
$exporter = new GoogleSheetsExporterService('ID_DA_SUA_PLANILHA', 'Vendas');

// Pega os dados do banco
$sales = Sale::all(['id', 'customer_name', 'amount', 'created_at'])->toArray();

// Define os cabeçalhos
$headers = ['ID', 'Cliente', 'Valor', 'Data'];

// Joga tudo pro Google Sheets!
$exporter->export($headers, $sales);
```

Este código vai limpar a aba existente e colocar os dados fresquinhos do seu banco de dados direto no Google Sheets da empresa!
