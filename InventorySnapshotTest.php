<?php

declare(strict_types=1);

namespace LaravelExamples\DatabaseUpserts\Tests;

use LaravelExamples\DatabaseUpserts\InventorySnapshot;
use Illuminate\Database\ConnectionInterface;
use PHPUnit\Framework\TestCase;

final class InventorySnapshotTest extends TestCase
{
    private \Illuminate\Database\Connection $db;

    protected function setUp(): void
    {
        $manager = new \Illuminate\Database\Capsule\Manager();
        $manager->addConnection(['driver' => 'sqlite', 'database' => ':memory:']);
        $this->db = $manager->getConnection();
        $this->db->getPdo()->exec("CREATE TABLE stock_snapshots (warehouse_id INTEGER NOT NULL, sku TEXT NOT NULL, quantity INTEGER NOT NULL, UNIQUE(warehouse_id, sku))");
    }

    public function test_updates_only_the_matching_composite_key(): void
    {
        $snapshot = new InventorySnapshot($this->db);
        $snapshot->save(1, 'A', 5);
        $snapshot->save(2, 'A', 8);
        $snapshot->save(1, 'A', 2);
        self::assertSame([2, 8], $this->db->table('stock_snapshots')->orderBy('warehouse_id')->pluck('quantity')->all());
    }
}
