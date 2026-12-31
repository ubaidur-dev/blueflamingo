<?php

namespace App\Console\Commands;

use CmsBuilder\Services\Models\Service;
use CmsBuilder\Services\Services\PaymentGatewayService;
use Illuminate\Console\Command;
use Illuminate\Support\Str;
use Stripe\Price;
use Stripe\Product;
use Stripe\Stripe;

class SyncServicesStripeProducts extends Command
{
    protected $signature = 'services:sync-stripe';

    protected $description = 'Create the missing Stripe Product/Price for every migrated service + package, using the admin-configured (dashboard) Stripe credentials, so their checkout/subscribe flow works';

    public function handle(PaymentGatewayService $gateways): int
    {
        if (!$gateways->stripeConfigured()) {
            $this->error('Stripe is not configured in Settings (Third Party Credentials). Nothing to sync.');

            return self::FAILURE;
        }

        $credentials = $gateways->stripeCredentials();
        Stripe::setApiKey($credentials['secret']);

        Service::with('packages')->get()->each(function (Service $service) {
            if (!$service->stripe_product_id) {
                $product = Product::create([
                    'name' => $service->name,
                    'description' => $service->description ? Str::limit($service->description, 500) : null,
                ]);
                $service->stripe_product_id = $product->id;
                $service->saveQuietly();
            }

            $service->packages->each(function ($package) use ($service) {
                if ($package->stripe_price_id) {
                    return;
                }

                $price = Price::create([
                    'product' => $service->stripe_product_id,
                    'unit_amount' => (int) round($package->price * 100),
                    'currency' => 'gbp',
                    'recurring' => [
                        'interval' => $package->billing_interval,
                        'interval_count' => $package->billing_interval_count,
                    ],
                ]);
                $package->stripe_price_id = $price->id;
                $package->saveQuietly();
            });

            $this->info("Synced: {$service->name}");
        });

        return self::SUCCESS;
    }
}
