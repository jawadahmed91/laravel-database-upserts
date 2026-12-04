# Reconcile inventory quantities with a composite-key upsert

This Laravel 13 example includes a focused implementation and a standalone PHPUnit suite.

~~~sh
composer install
composer test
~~~

## Add this to an existing Laravel project

1. Use a Laravel 13 application on PHP 8.3 or newer. Enable PDO SQLite to run this repository's standalone tests.
2. Copy `InventorySnapshot.php` to `app/Services/InventorySnapshot.php`. Change its namespace to `App\Services` and import `App\Services\InventorySnapshot` wherever you use it.
3. Create `stock_snapshots` with `warehouse_id`, `sku`, and `quantity`. Add a composite unique index on `warehouse_id` and `sku`, then run `php artisan migrate`.
4. Call the service from your inventory import job after validating a row. Treat quantity as the authoritative snapshot, not a delta.
5. Use the example below in the application location described above. Replace model variables with records from your application.

   ~~~php
   app(InventorySnapshot::class)->save(1, 'A-12', 25);
   ~~~

6. Import two snapshots with the same composite key and verify one row remains with the last written quantity. Copy `InventorySnapshotTest.php` to `tests/Unit/InventorySnapshotTest.php`, adapt its namespace and implementation import, and run `php artisan test --filter=InventorySnapshotTest`.

[Laravel documentation](https://laravel.com/docs/13.x/queries)
