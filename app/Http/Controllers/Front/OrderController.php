<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use CmsBuilder\Services\Models\Service;
use CmsBuilder\Services\Models\ServiceSubscription;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function create(Request $request, string $slug)
    {
        $service = Service::with(['packages' => fn ($query) => $query->where('is_active', true)])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $package = $this->resolvePackage($service, $request->query('package'));

        if (!$package) {
            return redirect()->route('front.service.show', $slug)
                ->with('error', 'This service has no bookable packages yet. Please contact us for a custom quote.');
        }

        // A package only gets a stripe_price_id/paypal_plan_id once a
        // gateway is configured in Admin > Settings and the package has
        // been saved (see ServicePackageController::syncGatewayPricing) —
        // until then it stays on the lead-capture "request" flow.
        $checkoutReady = (bool) ($package->stripe_price_id || $package->paypal_plan_id);

        return view('front.order-create', [
            'service' => $service,
            'package' => $package,
            'cycle' => $package->billing_label,
            'amount' => (float) $package->price,
            'checkoutReady' => $checkoutReady,
        ]);
    }

    public function storeRequest(Request $request, string $slug)
    {
        $service = Service::where('slug', $slug)->where('is_active', true)->firstOrFail();

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => ['required', 'string', 'max:20', 'regex:/^[0-9+]+$/'],
            'address' => 'nullable|string|max:255',
            'message' => 'nullable|string',
            'consent' => 'accepted',
            'package_id' => 'required|integer',
        ]);

        $package = $service->packages()->where('is_active', true)->findOrFail($data['package_id']);

        $subscription = new ServiceSubscription([
            'user_id' => auth()->id(),
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'address' => $data['address'] ?? null,
            'service_id' => $service->id,
            'service_package_id' => $package->id,
            'status' => 'pending',
        ]);
        $subscription->message = $data['message'] ?? null;
        $subscription->consent = true;
        $subscription->save();

        return redirect()->route('front.order.thankyou');
    }

    /**
     * Landing page after <x-services::checkout> confirms payment client-side.
     * The actual ServiceSubscription row is only ever written by that
     * package's Stripe/PayPal webhook (so a closed tab mid-payment can't
     * leave a stray "paid" record) — it may not exist yet the instant the
     * buyer lands here, so this renders from the service/package the buyer
     * just bought rather than looking up that row.
     */
    public function paid(Request $request)
    {
        $service = Service::where('slug', $request->query('slug'))->first();
        $package = $service?->packages()->find($request->query('package_id'));

        $order = (object) [
            'total_amount' => $package->price ?? 0,
            'items' => collect($service && $package ? [
                (object) [
                    'product_name' => $service->name,
                    'plan_label' => "{$package->name} | Billed {$package->billing_label}",
                    'price' => $package->price,
                ],
            ] : []),
        ];

        return view('front.order-success', compact('order'));
    }

    /**
     * Guest order lookup — no login needed, they just enter the email they
     * checked out / submitted a request with. Weaker than an account (same
     * email, same results, no password) but it's the standard trade-off
     * "track my order" pages make for guests.
     */
    public function trackOrder(Request $request)
    {
        $email = $request->query('email');
        $subscriptions = collect();
        $searched = false;

        if ($email) {
            $request->validate(['email' => 'required|email']);
            $searched = true;
            $subscriptions = ServiceSubscription::with(['service', 'package'])
                ->where('email', $email)
                ->latest()
                ->limit(50)
                ->get();
        }

        return view('front.track-order', compact('subscriptions', 'searched', 'email'));
    }

    public function myOrders()
    {
        $subscriptions = ServiceSubscription::with(['service', 'package'])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('front.my-orders', compact('subscriptions'));
    }

    private function resolvePackage(Service $service, $packageId)
    {
        if ($packageId) {
            $package = $service->packages->firstWhere('id', (int) $packageId);
            if ($package) {
                return $package;
            }
        }

        return $service->packages->first();
    }
}
