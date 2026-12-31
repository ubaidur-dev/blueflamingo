<?php

namespace App\Console\Commands;

use App\Models\Product;
use CmsBuilder\Services\Models\Service;
use CmsBuilder\Services\Models\ServicePackage;
use Illuminate\Console\Command;
use Spatie\MediaLibrary\MediaCollections\Exceptions\FileUnacceptableForCollection;

class MigrateProductsToServicesPackage extends Command
{
    protected $signature = 'services:migrate-products';

    protected $description = 'Copy blueflamingo\'s native products (services) into the cms-builder/services package tables, including images';

    public function handle(): int
    {
        Product::all()->each(function (Product $product) {
            $service = Service::updateOrCreate(
                ['slug' => $product->slug],
                [
                    'name' => $product->name,
                    'description' => $product->description,
                    'is_active' => $product->is_active,
                ]
            );

            if ($service->getMedia('services')->isEmpty()) {
                $product->getMedia('products')->each(function ($media) use ($service) {
                    try {
                        $media->copy($service, 'services');
                    } catch (FileUnacceptableForCollection $e) {
                        $this->warn("  Skipped broken image \"{$media->file_name}\" for {$service->name}: {$e->getMessage()}");
                    }
                });
            }

            if ($service->packages()->count() === 0) {
                ServicePackage::create([
                    'service_id' => $service->id,
                    'name' => 'Standard',
                    'price' => $product->sale_price ?? $product->base_price,
                    'billing_interval' => 'month',
                    'billing_interval_count' => 1,
                    'is_active' => true,
                ]);
            }

            $this->info("Migrated: {$product->name}");
        });

        return self::SUCCESS;
    }
}
