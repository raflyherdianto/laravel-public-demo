<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Product;

class TestDatabaseConnection extends Command
{
    protected $signature = 'test:database';
    protected $description = 'Test database connection and CRUD operations';

    public function handle()
    {
        $this->info('Testing database connection...');

        try {
            // Test connection
            DB::connection()->getPdo();
            $this->info('✅ Database connection successful!');

            // Test table exists
            $exists = DB::table('products')->exists();
            $this->info($exists ? '✅ Products table exists!' : '❌ Products table missing!');

            // Test CRUD
            $product = Product::create([
                'name' => 'Test Product CLI',
                'description' => 'Created from command line test',
                'price' => 99.99,
                'stock' => 1
            ]);

            $this->info("✅ Product created with ID: {$product->id}");

            // Count products
            $count = Product::count();
            $this->info("📊 Total products in database: {$count}");

            // Database info
            $driver = DB::connection()->getDriverName();
            $database = DB::connection()->getDatabaseName();
            $this->info("🗄️ Database: {$driver} - {$database}");

        } catch (\Exception $e) {
            $this->error('❌ Database connection failed!');
            $this->error($e->getMessage());
        }
    }
}
