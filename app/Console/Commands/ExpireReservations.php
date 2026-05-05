<?php

namespace App\Console\Commands;

use App\Services\InventoryReservationService;
use Illuminate\Console\Command;

class ExpireReservations extends Command
{
    protected $signature = 'reservations:expire {--chunk=200}';

    protected $description = 'Expire inventory reservations and release held stock';

    public function handle(InventoryReservationService $service): int
    {
        $chunk = (int) $this->option('chunk');
        $count = $service->expireReservations(now(), $chunk > 0 ? $chunk : 200);

        $this->info("Expired reservations: {$count}");
        return self::SUCCESS;
    }
}

