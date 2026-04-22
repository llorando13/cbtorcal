<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session as StripeSession;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderConfirmedMail;

class CartController extends Controller
{
    public function show()
    {
        $cart = session()->get('cart', []);
        return view('store.cart', compact('cart'));
    }

    public function add(Request $request)
    {
        $product = Product::findOrFail($request->product_id);
        $size = $request->size ?? null;

        // Validar talla si el producto tiene tallas
        if ($product->sizes->isNotEmpty() && !$size) {
            return back()->with('error', 'Por favor selecciona una talla antes de añadir al carrito.');
        }

        $cart = session()->get('cart', []);

        $key = $product->id . '-' . ($size ?? 'unique');

        if (isset($cart[$key])) {
            $cart[$key]['quantity']++;
        } else {
            $cart[$key] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'size' => $size,
                'quantity' => 1,
                'image' => $product->image_url
            ];
        }

        session()->put('cart', $cart);

        return back()->with('success', 'Producto añadido al carrito.');
    }
    
    
    
    public function checkoutForm()
    {
        $cart = session('cart', []);
    
        if (empty($cart)) {
            return redirect()->route('store.index')->with('error', 'Tu carrito está vacío.');
        }
    
        return view('store.checkout', compact('cart'));
    }
    
    public function processCheckout(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'dni' => 'nullable|string|max:20', // 👈 añadir
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'postal_code' => 'required|string|max:20',
        ]);
    
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('store.index')->with('error', 'Tu carrito está vacío.');
        }
    
        // Obtener tipo de cliente
        $tipoCliente = $request->input('tipo_cliente');
        
        // Calcular total base
        $totalAmount = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);
        
        // Aplicar descuento o ajuste según tipo
        if ($tipoCliente === 'niño') {
            // Precio base del familiar: 37 → niño: 25
            // Si el precio original es 37, lo ajustamos proporcionalmente
            $cart = collect($cart)->map(function ($item) {
                if ($item['price'] == 37) {
                    $item['price'] = 25;
                }
                return $item;
            })->toArray();
        
            $totalAmount = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);
        }

    
        // Crear pedido con estado pendiente
       $order = Order::create([
            'name' => $request->name,
            'email' => $request->email,
            'dni' => $request->dni,
            'address' => $request->address,
            'city' => $request->city,
            'postal_code' => $request->postal_code,
            'dorsal' => $request->dorsal ?? null,
            'nombre_personalizado' => $request->nombre_personalizado ?? null,
            'cart' => $cart,
            'amount' => $totalAmount,
            'status' => 'pending',
            'tipo_cliente' => $tipoCliente, // 🔹 nuevo campo
        ]);

    
        Stripe::setApiKey(env('STRIPE_SECRET'));
    
        $lineItems = [];
        foreach ($cart as $item) {
            $lineItems[] = [
                'price_data' => [
                    'currency' => 'eur',
                    'product_data' => [
                        'name' => $item['name'],
                    ],
                    'unit_amount' => intval($item['price'] * 100),
                ],
                'quantity' => $item['quantity'],
            ];
        }
    
        $checkoutSession = StripeSession::create([
            'payment_method_types' => ['card'],
            'line_items' => $lineItems,
            'mode' => 'payment',
            'customer_email' => $request->email,
            'success_url' => route('checkout.success') . '?session_id={CHECKOUT_SESSION_ID}&order=' . $order->id,
            'cancel_url' => route('cart.show'),
        ]);
    
        // Guardar el payment_id de Stripe
        $order->stripe_payment_id = $checkoutSession->id;
        $order->save();
    
        return redirect($checkoutSession->url);
    }
    


public function success(Request $request)
{
    $orderId = $request->query('order');
    $sessionId = $request->query('session_id');

    $order = Order::findOrFail($orderId);

    // Si ya está pagado, no repetir
    if ($order->status === 'paid') {
        return view('store.success', compact('order'));
    }

    Stripe::setApiKey(env('STRIPE_SECRET'));

    try {
        $session = StripeSession::retrieve($sessionId);

        // 🔐 Verificación real con Stripe
        if ($session && $session->payment_status === 'paid') {

            $order->status = 'paid';
            $order->save();

            // 📧 Email
            Mail::to($order->email)
                ->bcc([
                    'clubbaloncestotorcal@gmail.com',
                    'antoniocrack09@gmail.com'
                ])
                ->send(new OrderConfirmedMail($order));
        }

    } catch (\Exception $e) {
        \Log::error('Error Stripe success()', [
            'error' => $e->getMessage()
        ]);
    }

    session()->forget('cart');

    return view('store.success', compact('order'));
}
    
//   public function success(Request $request)
//     {
//         $orderId = $request->query('order');
//         $order = Order::findOrFail($orderId);
    
//         // Aquí idealmente se verifica con Stripe que el pago está confirmado
//         $order->status = 'paid';
//         $order->save();
    
//         // Limpia el carrito
//         session()->forget('cart');
    
//         return view('store.success', compact('order'));
//     }
    
    
    public function remove(Request $request)
    {
        $key = $request->input('key'); // clave del producto en el carrito
    
        $cart = session()->get('cart', []);
    
        if(isset($cart[$key])) {
            unset($cart[$key]);
            session()->put('cart', $cart);
            return back()->with('success', 'Producto eliminado del carrito.');
        }
    
        return back()->with('error', 'El producto no se encontró en el carrito.');
    }


}
