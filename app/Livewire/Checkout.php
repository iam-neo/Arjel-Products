<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\SiteSetting;
use App\Models\ActivityLog;
use App\Services\PaymentService;
use Illuminate\Support\Facades\Log;

class Checkout extends Component
{
    // Customer Details
    public $customer_name = '';
    public $customer_phone = '';
    public $customer_email = '';
    public $shipping_address = '';
    public $city = 'Kathmandu';
    public $notes = '';

    // Payment
    public $payment_method = 'cod';

    // Cart Summary
    public $cartItems = [];
    public $subtotal = 0;
    public $shippingFee = 0;
    public $total = 0;

    // City options (Nepal)
    public $cities = [
        'Kathmandu', 'Lalitpur', 'Bhaktapur', 'Pokhara', 'Chitwan', 'Biratnagar',
        'Birgunj', 'Dharan', 'Butwal', 'Hetauda', 'Nepalgunj', 'Janakpur',
        'Dhangadhi', 'Itahari', 'Tulsipur', 'Other'
    ];

    protected $rules = [
        'customer_name' => 'required|string|min:3|max:100',
        'customer_phone' => 'required|string|min:10|max:15',
        'customer_email' => 'nullable|email|max:255',
        'shipping_address' => 'required|string|min:5|max:500',
        'city' => 'required|string|max:100',
        'payment_method' => 'required|in:esewa,khalti,cod',
    ];

    protected $messages = [
        'customer_name.required' => 'Please enter your full name.',
        'customer_phone.required' => 'Please enter your phone number.',
        'customer_phone.min' => 'Phone number must be at least 10 digits.',
        'shipping_address.required' => 'Please enter your delivery address.',
        'city.required' => 'Please select a city.',
    ];

    public function mount()
    {
        $this->loadCart();
    }

    public function loadCart()
    {
        $this->cartItems = session()->get('cart', []);
        $this->calculateTotals();
    }

    public function updatedCity()
    {
        $this->calculateTotals();
    }

    private function calculateTotals()
    {
        $this->subtotal = 0;
        foreach ($this->cartItems as $item) {
            $this->subtotal += $item['price'] * $item['quantity'];
        }

        $freeThreshold = (float) SiteSetting::get('shipping_free_threshold', '2000.00');
        $flatRate = (float) SiteSetting::get('shipping_flat_rate', '150.00');
        $valleyRate = (float) SiteSetting::get('shipping_valley_rate', '100.00');

        if ($this->subtotal >= $freeThreshold) {
            $this->shippingFee = 0;
        } else {
            $valleyCities = ['Kathmandu', 'Lalitpur', 'Bhaktapur'];
            $this->shippingFee = in_array($this->city, $valleyCities) ? $valleyRate : $flatRate;
        }

        $this->total = $this->subtotal + $this->shippingFee;
    }

    public function placeOrder()
    {
        $this->validate();

        if (empty($this->cartItems)) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Your cart is empty!']);
            return redirect()->route('products.index');
        }

        // Create order
        $order = Order::create([
            'customer_name' => $this->customer_name,
            'customer_phone' => $this->customer_phone,
            'customer_email' => $this->customer_email ?: null,
            'shipping_address' => $this->shipping_address,
            'city' => $this->city,
            'subtotal' => $this->subtotal,
            'shipping_fee' => $this->shippingFee,
            'total' => $this->total,
            'payment_method' => $this->payment_method,
            'payment_status' => Order::PAYMENT_PENDING,
            'order_status' => Order::STATUS_PENDING,
            'notes' => $this->notes,
        ]);

        // Create order items
        foreach ($this->cartItems as $productId => $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $productId,
                'product_name' => $item['name'],
                'product_price' => $item['price'],
                'quantity' => $item['quantity'],
                'total' => $item['price'] * $item['quantity'],
            ]);
        }

        ActivityLog::logAction('order_placed', 'Order', $order->id, [
            'method' => $this->payment_method,
            'total' => $this->total,
        ]);

        // Handle payment method routing
        if ($this->payment_method === 'cod') {
            session()->forget('cart');
            return redirect()->route('checkout.confirmation', $order->order_number)
                ->with('success', 'Order placed successfully! Pay upon delivery.');
        }

        if ($this->payment_method === 'esewa') {
            return $this->initiateEsewa($order);
        }

        if ($this->payment_method === 'khalti') {
            return $this->initiateKhalti($order);
        }
    }

    private function initiateEsewa(Order $order)
    {
        $esewa = PaymentService::resolve('esewa');
        $params = $esewa->initiate([
            'amount' => $order->subtotal,
            'tax_amount' => 0,
            'total_amount' => $order->total,
            'transaction_uuid' => $order->order_number,
            'product_code' => config('services.esewa.merchant_code', 'EPAYTEST'),
            'product_service_charge' => 0,
            'product_delivery_charge' => $order->shipping_fee,
            'success_url' => route('payment.esewa.success'),
            'failure_url' => route('payment.esewa.failure'),
        ]);

        // eSewa needs form-based redirect
        return redirect()->away($params['payment_url'] ?? 'https://rc-epay.esewa.com.np/api/epay/main/v2/form');
    }

    private function initiateKhalti(Order $order)
    {
        $khalti = PaymentService::resolve('khalti');
        $response = $khalti->initiate([
            'return_url' => route('payment.khalti.callback'),
            'website_url' => config('app.url'),
            'amount' => (int) ($order->total * 100), // Khalti expects paisa
            'purchase_order_id' => $order->order_number,
            'purchase_order_name' => 'Order ' . $order->order_number,
            'customer_info' => [
                'name' => $order->customer_name,
                'phone' => $order->customer_phone,
                'email' => $order->customer_email ?? '',
            ],
        ]);

        if (isset($response['payment_url'])) {
            return redirect()->away($response['payment_url']);
        }

        Log::error('Khalti initiation failed', $response);
        $this->dispatch('notify', ['type' => 'error', 'message' => 'Failed to connect to Khalti. Please try another payment method.']);
    }

    public function render()
    {
        return view('livewire.checkout');
    }
}
