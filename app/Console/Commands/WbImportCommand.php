<?php

namespace App\Console\Commands;

use App\Services\WbApiService;
use App\Models\Sale;
use App\Models\Order;
use App\Models\Stock;
use App\Models\Income;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class WbImportCommand extends Command
{
    protected $signature = 'wb:import 
                            {--date-from= : Дата начала периода (Y-m-d)}
                            {--date-to= : Дата окончания периода (Y-m-d)}';

    protected $description = 'Импорт данных с Wildberries API (sales, orders, stocks, incomes)';

    public function handle(WbApiService $wbService)
    {
        $dateFrom = $this->option('date-from') ?: Carbon::now()->subDays(30)->format('Y-m-d');
        $dateTo   = $this->option('date-to')   ?: Carbon::now()->format('Y-m-d');

        $this->info("Начинаем импорт данных с {$dateFrom} по {$dateTo}");

        try {
            // 1. Продажи
            $this->info("Импорт продаж...");
            $sales = $wbService->getData('/api/sales', ['dateFrom' => $dateFrom, 'dateTo' => $dateTo]);
            $this->importSales($sales);

            // 2. Заказы
            $this->info("Импорт заказов...");
            $orders = $wbService->getData('/api/orders', ['dateFrom' => $dateFrom, 'dateTo' => $dateTo]);
            $this->importOrders($orders);

            // 3. Остатки (только за текущий день)
            $this->info("Импорт остатков...");
            $stocks = $wbService->getData('/api/stocks', ['dateFrom' => $dateTo]);
            $this->importStocks($stocks);

            // 4. Доходы
            $this->info("Импорт доходов...");
            $incomes = $wbService->getData('/api/incomes', ['dateFrom' => $dateFrom, 'dateTo' => $dateTo]);
            $this->importIncomes($incomes);

            $this->info("✅ Импорт успешно завершен!");

        } catch (\Exception $e) {
            Log::error("WB Import Error: " . $e->getMessage());
            $this->error("Ошибка импорта: " . $e->getMessage());
        }
    }

    private function importSales(array $data)
    {
        foreach ($data as $item) {
            Sale::updateOrCreate(
                ['srid' => $item['srid'] ?? null],
                [
                    'sale_id' => $item['id'] ?? null,
                    'date' => $item['date'] ?? now(),
                    'nm_id' => $item['nmId'] ?? 0,
                    'name' => $item['name'] ?? '',
                    'brand' => $item['brand'] ?? '',
                    'vendor_code' => $item['vendorCode'] ?? '',
                    'quantity' => $item['quantity'] ?? 0,
                    'total_price' => $item['totalPrice'] ?? 0,
                    'price_with_discount' => $item['priceWithDiscount'] ?? 0,
                    'warehouse_name' => $item['warehouseName'] ?? '',
                    'region' => $item['region'] ?? '',
                ]
            );
        }
        $this->info("   → Загружено продаж: " . count($data));
    }

    private function importOrders(array $data)
    {
        foreach ($data as $item) {
            Order::updateOrCreate(
                ['srid' => $item['srid'] ?? null],
                [
                    'order_id' => $item['id'] ?? null,
                    'date' => $item['date'] ?? now(),
                    'nm_id' => $item['nmId'] ?? 0,
                    'name' => $item['name'] ?? '',
                    'brand' => $item['brand'] ?? '',
                    'vendor_code' => $item['vendorCode'] ?? '',
                    'quantity' => $item['quantity'] ?? 0,
                    'total_price' => $item['totalPrice'] ?? 0,
                    'warehouse_name' => $item['warehouseName'] ?? '',
                    'region' => $item['region'] ?? '',
                ]
            );
        }
        $this->info("   → Загружено заказов: " . count($data));
    }

    private function importStocks(array $data)
    {
        foreach ($data as $item) {
            Stock::updateOrCreate(
                [
                    'date' => Carbon::today()->format('Y-m-d'),
                    'nm_id' => $item['nmId'] ?? 0,
                    'warehouse_name' => $item['warehouseName'] ?? ''
                ],
                [
                    'name' => $item['name'] ?? '',
                    'brand' => $item['brand'] ?? '',
                    'vendor_code' => $item['vendorCode'] ?? '',
                    'quantity' => $item['quantity'] ?? 0,
                ]
            );
        }
        $this->info("   → Загружено остатков: " . count($data));
    }

    private function importIncomes(array $data)
    {
        foreach ($data as $item) {
            Income::updateOrCreate(
                ['date' => $item['date'] ?? now(), 'nm_id' => $item['nmId'] ?? 0],
                [
                    'name' => $item['name'] ?? '',
                    'brand' => $item['brand'] ?? '',
                    'vendor_code' => $item['vendorCode'] ?? '',
                    'quantity' => $item['quantity'] ?? 0,
                    'total_price' => $item['totalPrice'] ?? 0,
                    'warehouse_name' => $item['warehouseName'] ?? '',
                    'status' => $item['status'] ?? '',
                ]
            );
        }
        $this->info("   → Загружено доходов: " . count($data));
    }
}