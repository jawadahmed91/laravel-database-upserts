<?php

declare(strict_types=1);

namespace LaravelExamples\DatabaseUpserts;

use Illuminate\Database\ConnectionInterface;

final class InventorySnapshot
{
    public function __construct(private readonly ConnectionInterface $db)
    {
    }

    public function save(int $warehouse, string $sku, int $quantity): void
    {
        $this->db->table('stock_snapshots')->upsert(
            [['warehouse_id' => $warehouse, 'sku' => $sku, 'quantity' => $quantity]],
            ['warehouse_id', 'sku'],
            ['quantity'],
        );
    }
}
