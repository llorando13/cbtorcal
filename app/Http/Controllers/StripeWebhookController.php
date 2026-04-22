<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Webhook;
use App\Models\Order;
use Stripe\Stripe;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderConfirmedMail;

class StripeWebhookController extends Controller
{
    public function handle(Request $request)
    {
        Stripe::setApiKey(env('STRIPE_SECRET'));

        $payload = $request->getContent();
        $sig_header = $request->header('Stripe-Signature');
        $secret = env('STRIPE_WEBHOOK_SECRET');

        try {
            $event = Webhook::constructEvent($payload, $sig_header, $secret);
        } catch (\Exception $e) {
            return response('Error', 400);
        }

        if ($event->type === 'checkout.session.completed') {

            $session = $event->data->object;

            $order = Order::where('stripe_payment_id', $session->id)->first();

            if ($order && $order->status !== 'paid') {
                $order->status = 'paid';
                $order->save();

                // 🔥 Aquí sí mandas el email
                Mail::to($order->email)
                    ->bcc([
                        'clubbaloncestotorcal@gmail.com',
                        'antoniocrack09@gmail.com'
                    ])
                    ->send(new OrderConfirmedMail($order));
            }
        }

        return response('OK', 200);
    }
}