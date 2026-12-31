@extends('front.include.app')

@section('content')
    @if ($stripeConfigured)
        <script src="https://js.stripe.com/v3/"></script>
    @endif

    
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />

    <style>
        .ecom-checkout-wrap { max-width: 1140px; }
        .ecom-checkout-wrap .ecom-heading { font-weight: 700; letter-spacing: -.01em; }
        .ecom-checkout-card {
            background: #fff;
            border: 1px solid rgba(0,0,0,.08);
            border-radius: .75rem;
            box-shadow: 0 .5rem 1.5rem rgba(0,0,0,.08);
            padding: 1.5rem;
        }
        .ecom-checkout-card + .ecom-checkout-card { margin-top: 1.25rem; }
        .ecom-checkout-card h5 { font-weight: 700; margin-bottom: 1rem; }
        .ecom-checkout-wrap label.form-label { font-weight: 600; font-size: .9rem; color: #495057; }
        .ecom-pay-btn {
            border: 0; border-radius: .5rem; padding: .85rem 1rem; font-weight: 600;
            font-size: 1rem; width: 100%; margin-top: 1.25rem;
        }
        .ecom-summary-card {
            background: #fff;
            border: 1px solid rgba(0,0,0,.08);
            border-radius: .75rem;
            box-shadow: 0 .5rem 1.5rem rgba(0,0,0,.08);
            padding: 1.75rem;
            position: sticky;
            top: 1.5rem;
        }
        .ecom-summary-card h4 { font-weight: 700; }
        .ecom-summary-row { color: #495057; font-size: .95rem; }
        .ecom-summary-total { font-size: 1.35rem; font-weight: 700; }
        .ecom-gateway-tabs { display: flex; gap: .5rem; margin-bottom: 1rem; }
        .ecom-gateway-tab {
            flex: 1; text-align: center; padding: .6rem .75rem; border: 1px solid rgba(0,0,0,.12);
            border-radius: .5rem; cursor: pointer; font-weight: 600; font-size: .9rem; color: #495057;
            background: #f8f9fa;
        }
        .ecom-gateway-tab.active { border-color: #212529; background: #212529; color: #fff; }
    </style>

    <div class="container ecom-checkout-wrap my-5">
        <h2 class="mb-4 ecom-heading">Checkout</h2>
        <div class="row g-4">
            <div class="col-lg-7">
                <form id="payment-form" action="{{ route('checkout.store') }}" method="POST">
                    @csrf

                    <div class="ecom-checkout-card">
                        <h5>Contact &amp; Shipping Address</h5>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="name" class="form-control" required
                                    value="{{ old('name', $authUser->name ?? '') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" required
                                    value="{{ old('email', $authUser->email ?? '') }}">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Shipping Address</label>
                            <textarea name="address" class="form-control" rows="3" required>{{ old('address') }}</textarea>
                        </div>
                        <div class="mb-0">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="phone" class="form-control" required value="{{ old('phone') }}">
                        </div>
                    </div>

                    <div class="ecom-checkout-card">
                        <h5>Shipping Details</h5>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Country</label>
                                <select class="form-select ecom-select2" name="country_id" id="checkoutCountry" required>
                                    <option value="">Select country</option>
                                    @foreach ($countries as $country)
                                        <option value="{{ $country->id }}">{{ $country->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">State</label>
                                <select class="form-select ecom-select2" name="state_id" id="checkoutState" disabled>
                                    <option value="">Select country first</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">City</label>
                                <select class="form-select ecom-select2" name="city_id" id="checkoutCity" disabled>
                                    <option value="">Select state first</option>
                                </select>
                            </div>
                        </div>
                        <div id="shippingError" class="alert alert-warning mt-3 mb-0 d-none small"></div>
                    </div>

                    <div class="ecom-checkout-card">
                        <h5>Payment Method</h5>

                        @if (!$stripeConfigured && !$paypalConfigured)
                            <div class="alert alert-warning mb-0">
                                Payment isn't available right now. Please contact the site owner.
                            </div>
                        @else
                            @if ($stripeConfigured && $paypalConfigured)
                                <div class="ecom-gateway-tabs">
                                    <div class="ecom-gateway-tab active" id="tabStripe" data-method="stripe">
                                        <i class="fab fa-cc-stripe"></i> Card
                                    </div>
                                    <div class="ecom-gateway-tab" id="tabPaypal" data-method="paypal">
                                        <i class="fab fa-paypal"></i> PayPal
                                    </div>
                                </div>
                            @endif

                            @if ($stripeConfigured)
                                <div id="stripePane">
                                    <div id="card-element"></div>
                                    <div id="card-errors" role="alert" class="text-danger mt-2 small"></div>
                                </div>
                            @endif

                            @if ($paypalConfigured)
                                <div id="paypalPane" style="{{ $stripeConfigured ? 'display:none;' : '' }}">
                                    <div id="paypalNotice" class="text-muted small mb-2">Select a shipping country above to continue.</div>
                                    <div id="paypal-button-container"></div>
                                    <div id="paypal-errors" role="alert" class="text-danger mt-2 small"></div>
                                </div>
                            @endif
                        @endif
                    </div>

                    <input type="hidden" name="payment_method" id="payment_method" value="{{ $stripeConfigured ? 'stripe' : 'paypal' }}">
                    <input type="hidden" name="payment_intent_id" id="payment_intent_id">
                    <input type="hidden" name="paypal_order_id" id="paypal_order_id">

                    @if ($stripeConfigured || $paypalConfigured)
                        <button id="submit-button" class="btn btn-dark ecom-pay-btn" disabled>
                            Select a country to continue
                        </button>
                    @endif
                </form>
            </div>

            <div class="col-lg-5">
                <div class="ecom-summary-card">
                    <h4 class="mb-3">Order Summary</h4>
                    <div class="d-flex justify-content-between mb-2 ecom-summary-row">
                        <span>Subtotal</span>
                        <span id="summarySubtotal">${{ number_format($total, 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2 ecom-summary-row">
                        <span>Shipping</span>
                        <span id="summaryShipping">—</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2 ecom-summary-row">
                        <span>Tax</span>
                        <span id="summaryTax">—</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <span class="fw-semibold">Total</span>
                        <span class="ecom-summary-total" id="summaryTotal">${{ number_format($total, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        
        
        
        const _stripeConfigured = @json($stripeConfigured);
        const _paypalConfigured = @json($paypalConfigured);

        let stripe, elements, cardElement;
        if (_stripeConfigured) {
            stripe = Stripe("{{ $stripeKey }}");
            elements = stripe.elements();
            cardElement = elements.create('card');
            cardElement.mount('#card-element');
        }

        const _csrf = "{{ csrf_token() }}";
        const _paymentIntentId = "{{ $paymentIntentId }}";
        const _clientSecret = "{{ $clientSecret }}";
        const _statesByCountryUrl = "{{ route('checkout.states-by-country', ':id') }}";
        const _citiesByStateUrl = "{{ route('checkout.cities-by-state', ':id') }}";
        const _paypalClientIdUrl = "{{ route('checkout.paypal.client-id') }}";
        const _paypalOrderUrl = "{{ route('checkout.paypal.order') }}";
        const _paypalCaptureUrl = "{{ route('checkout.paypal.capture') }}";

        let _calculated = false;
        let _activeMethod = _stripeConfigured ? 'stripe' : 'paypal';
        let _paypalButtonsRendered = false;

        function _fmt(n) {
            return '$' + Number(n).toFixed(2);
        }

        function _showShippingError(message) {
            const el = document.getElementById('shippingError');
            el.textContent = message;
            el.classList.remove('d-none');
        }

        function _hideShippingError() {
            document.getElementById('shippingError').classList.add('d-none');
        }

        function _setSubmitEnabled(enabled, label) {
            const btn = document.getElementById('submit-button');
            if (!btn) return;
            btn.disabled = !enabled;
            btn.textContent = label;
        }

        

        function _selectMethod(method) {
            _activeMethod = method;
            document.getElementById('payment_method').value = method;

            const tabStripe = document.getElementById('tabStripe');
            const tabPaypal = document.getElementById('tabPaypal');
            const stripePane = document.getElementById('stripePane');
            const paypalPane = document.getElementById('paypalPane');

            if (tabStripe) tabStripe.classList.toggle('active', method === 'stripe');
            if (tabPaypal) tabPaypal.classList.toggle('active', method === 'paypal');
            if (stripePane) stripePane.style.display = method === 'stripe' ? 'block' : 'none';
            if (paypalPane) paypalPane.style.display = method === 'paypal' ? 'block' : 'none';

            const paypalNotice = document.getElementById('paypalNotice');

            if (method === 'paypal') {
                if (_calculated) {
                    if (paypalNotice) paypalNotice.style.display = 'none';
                    _renderPaypalButtons();
                    const btn = document.getElementById('submit-button');
                    if (btn) btn.style.display = 'none'; 
                } else {
                    if (paypalNotice) paypalNotice.style.display = 'block';
                    const btn = document.getElementById('submit-button');
                    if (btn) btn.style.display = 'none';
                }
            } else {
                const btn = document.getElementById('submit-button');
                if (btn) btn.style.display = '';
                _setSubmitEnabled(_calculated, _calculated ? 'Pay & Place Order' : 'Select a country to continue');
            }
        }

        document.getElementById('tabStripe')?.addEventListener('click', () => _selectMethod('stripe'));
        document.getElementById('tabPaypal')?.addEventListener('click', () => _selectMethod('paypal'));

        

        async function _renderPaypalButtons() {
            if (_paypalButtonsRendered || !_paypalConfigured) return;

            const res = await fetch(_paypalClientIdUrl, { headers: { 'Accept': 'application/json' } });
            const data = await res.json().catch(() => null);

            if (!res.ok || !data || data.error) {
                document.getElementById('paypal-errors').textContent = (data && data.error) || 'PayPal is unavailable.';
                return;
            }

            await new Promise((resolve, reject) => {
                const s = document.createElement('script');
                s.src = `https://www.paypal.com/sdk/js?client-id=${data.client_id}&currency=USD`;
                s.onload = resolve;
                s.onerror = reject;
                document.head.appendChild(s);
            });

            _paypalButtonsRendered = true;

            paypal.Buttons({
                createOrder: async () => {
                    const r = await fetch(_paypalOrderUrl, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': _csrf, 'Accept': 'application/json' },
                        body: JSON.stringify({}),
                    });
                    const o = await r.json();
                    if (o.error) throw new Error(o.error);
                    return o.order_id;
                },
                onApprove: async (orderData) => {
                    const r = await fetch(_paypalCaptureUrl, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': _csrf, 'Accept': 'application/json' },
                        body: JSON.stringify({ order_id: orderData.orderID }),
                    });
                    const c = await r.json();
                    if (c.success) {
                        document.getElementById('paypal_order_id').value = orderData.orderID;
                        document.getElementById('payment-form').submit();
                    } else {
                        document.getElementById('paypal-errors').textContent = 'Payment was not completed.';
                    }
                },
                onError: (err) => {
                    document.getElementById('paypal-errors').textContent = 'PayPal error: ' + (err.message || 'Please try again.');
                },
            }).render('#paypal-button-container');
        }

        async function _loadStatesInto(selectId, countryId, selectedStateId = null) {
            const select = document.getElementById(selectId);
            if (!countryId) {
                select.innerHTML = '<option value="">Select country first</option>';
                select.disabled = true;
                return;
            }
            select.disabled = true;
            select.innerHTML = '<option value="">Loading...</option>';
            const res = await fetch(_statesByCountryUrl.replace(':id', countryId), {
                headers: { 'Accept': 'application/json' },
            });
            const states = await res.json().catch(() => []);
            select.innerHTML = '<option value="">Select state (optional)</option>' +
                states.map(s => `<option value="${s.id}">${s.name}</option>`).join('');
            select.disabled = false;
            if (selectedStateId) {
                select.value = selectedStateId;
            }
        }

        async function _loadCitiesInto(selectId, stateId, selectedCityId = null) {
            const select = document.getElementById(selectId);
            if (!stateId) {
                select.innerHTML = '<option value="">Select state first</option>';
                select.disabled = true;
                return;
            }
            select.disabled = true;
            select.innerHTML = '<option value="">Loading...</option>';
            const res = await fetch(_citiesByStateUrl.replace(':id', stateId), {
                headers: { 'Accept': 'application/json' },
            });
            const cities = await res.json().catch(() => []);
            select.innerHTML = '<option value="">Select city (optional)</option>' +
                cities.map(c => `<option value="${c.id}">${c.name}</option>`).join('');
            select.disabled = false;
            if (selectedCityId) {
                select.value = selectedCityId;
            }
        }

        async function _calculate() {
            const countryId = document.getElementById('checkoutCountry').value;
            if (!countryId) {
                _calculated = false;
                _setSubmitEnabled(false, 'Select a country to continue');
                return;
            }

            _setSubmitEnabled(false, 'Calculating...');
            _hideShippingError();

            const stateId = document.getElementById('checkoutState').value;
            const cityId = document.getElementById('checkoutCity').value;

            const res = await fetch("{{ route('checkout.calculate') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': _csrf,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    country_id: countryId,
                    state_id: stateId || null,
                    city_id: cityId || null,
                    payment_intent_id: _paymentIntentId || null,
                }),
            });

            const data = await res.json().catch(() => null);

            if (!res.ok || !data || data.error) {
                _calculated = false;
                _showShippingError((data && data.error) || 'Failed to calculate shipping. Please try again.');
                _setSubmitEnabled(false, 'Select a country to continue');
                return;
            }

            document.getElementById('summarySubtotal').textContent = _fmt(data.subtotal);
            document.getElementById('summaryShipping').textContent = _fmt(data.shipping);
            document.getElementById('summaryTax').textContent = _fmt(data.tax);
            document.getElementById('summaryTotal').textContent = _fmt(data.total);

            _calculated = true;
            _selectMethod(_activeMethod);
        }

        
        
        
        $(function () {
            $('.ecom-select2').select2({
                theme: 'bootstrap-5',
                width: '100%',
            });
        });

        $('#checkoutCountry').on('change', async function () {
            document.getElementById('checkoutCity').innerHTML = '<option value="">Select state first</option>';
            document.getElementById('checkoutCity').disabled = true;
            await _loadStatesInto('checkoutState', this.value);
            await _calculate();
        });

        $('#checkoutState').on('change', async function () {
            await _loadCitiesInto('checkoutCity', this.value);
            await _calculate();
        });

        $('#checkoutCity').on('change', _calculate);

        const form = document.getElementById('payment-form');

        form.addEventListener('submit', async (event) => {
            if (_activeMethod !== 'stripe') {
                
                if (!document.getElementById('paypal_order_id').value) {
                    event.preventDefault();
                }
                return;
            }

            event.preventDefault();

            if (!_calculated) {
                _showShippingError('Please select a country first.');
                return;
            }

            _setSubmitEnabled(false, 'Processing...');

            const {
                paymentIntent,
                error
            } = await stripe.confirmCardPayment(_clientSecret, {
                payment_method: {
                    card: cardElement,
                    billing_details: {
                        name: document.querySelector('[name="name"]').value,
                        email: document.querySelector('[name="email"]').value,
                    }
                }
            });

            if (error) {
                const errorElement = document.getElementById('card-errors');
                errorElement.textContent = error.message;
                _setSubmitEnabled(true, 'Pay & Place Order');
            } else {
                if (paymentIntent.status === 'succeeded') {
                    document.getElementById('payment_intent_id').value = paymentIntent.id;
                    form.submit();
                }
            }
        });
    </script>
    @endpush
@endsection
