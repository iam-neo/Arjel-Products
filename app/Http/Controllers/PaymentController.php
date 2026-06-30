<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\ActivityLog;
use App\Services\PaymentService;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function esewaSuccess(Request $request)
    {
        $encodedData = $request->query('data');

        if (!$encodedData) {
            Log::error('eSewa callback: Missing data parameter');
            return redirect()->route('products.index')->with('error', 'Invalid payment response from eSewa.');
        }

        $esewa = PaymentService::resolve('esewa');

        if ($esewa->verify(['data' => $encodedData])) {
            // Decode data to extract order details
            $decoded = json_decode(base64_decode($encodedData), true);
            $transactionUuid = $decoded['transaction_uuid'] ?? '';

            // Find order by transaction UUID (which is the order number in our implementation)
            $order = Order::where('order_number', $transactionUuid)->first();

            if ($order) {
                $order->update([
                    'payment_status' => Order::PAYMENT_PAID,
                    'payment_reference' => $decoded['transaction_code'] ?? 'esewa_txn_' . uniqid(),
                    'order_status' => Order::STATUS_PROCESSING, // Automatically move to processing
                ]);

                ActivityLog::logAction(
                    'payment_received',
                    'Order',
                    $order->id,
                    ['gateway' => 'esewa', 'amount' => $order->total, 'ref' => $order->payment_reference]
                );

                // Clear the session cart
                session()->forget('cart');

                return redirect()->route('checkout.confirmation', $order->order_number)
                    ->with('success', 'Payment successful! Your order has been placed.');
            }

            Log::error('eSewa callback: Order not found for UUID: ' . $transactionUuid);
            return redirect()->route('products.index')->with('error', 'Order not found, but payment was successful. Please contact support.');
        }

        Log::error('eSewa callback: Verification failed');
        return redirect()->route('checkout.index')->with('error', 'eSewa payment verification failed.');
    }

    public function esewaFailure(Request $request)
    {
        Log::warning('eSewa callback: Payment failed or cancelled by user');
        return redirect()->route('checkout.index')->with('error', 'eSewa payment was cancelled or failed.');
    }

    public function khaltiCallback(Request $request)
    {
        $pidx = $request->query('pidx');
        $transactionId = $request->query('transaction_id');
        $purchaseOrderId = $request->query('purchase_order_id'); // Order number in our implementation

        if (!$pidx || !$purchaseOrderId) {
            Log::error('Khalti callback: Missing parameters', $request->all());
            return redirect()->route('products.index')->with('error', 'Invalid payment response from Khalti.');
        }

        $khalti = PaymentService::resolve('khalti');

        if ($khalti->verify(['pidx' => $pidx])) {
            $order = Order::where('order_number', $purchaseOrderId)->first();

            if ($order) {
                $order->update([
                    'payment_status' => Order::PAYMENT_PAID,
                    'payment_reference' => $transactionId ?? $pidx,
                    'order_status' => Order::STATUS_PROCESSING,
                ]);

                ActivityLog::logAction(
                    'payment_received',
                    'Order',
                    $order->id,
                    ['gateway' => 'khalti', 'amount' => $order->total, 'ref' => $order->payment_reference]
                );

                // Clear session cart
                session()->forget('cart');

                return redirect()->route('checkout.confirmation', $order->order_number)
                    ->with('success', 'Payment successful! Your order has been placed.');
            }

            Log::error('Khalti callback: Order not found for: ' . $purchaseOrderId);
            return redirect()->route('products.index')->with('error', 'Order not found, but payment was successful. Please contact support.');
        }

        Log::error('Khalti callback: Verification failed');
        return redirect()->route('checkout.index')->with('error', 'Khalti payment verification failed.');
    }
}
