<?php

namespace App\Http\Controllers\Api;

use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class ShopController
{
    /**
     * Liste des produits
     */
    public function products(Request $request)
    {
        $query = Product::query()->where('is_available', true);

        if ($request->has('category')) {
            $query->where('category', $request->category);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $products = $query->paginate(15);

        return response()->json($products);
    }

    /**
     * Détails d'un produit
     */
    public function product(Product $product)
    {
        return response()->json($product);
    }

    /**
     * Catégories de produits
     */
    public function categories()
    {
        $categories = Product::distinct('category')
            ->pluck('category')
            ->toArray();

        return response()->json($categories);
    }

    /**
     * Créer une commande
     */
    public function createOrder(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'pickup_date' => 'required|date|after:today',
            'notes' => 'nullable|string',
        ]);

        $order = Order::create([
            'user_id' => $request->user()->id,
            'order_number' => Order::generateOrderNumber(),
            'total_amount' => 0,
            'status' => 'pending',
            'pickup_date' => $validated['pickup_date'],
            'ordered_at' => now(),
            'notes' => $validated['notes'] ?? null,
        ]);

        $totalAmount = 0;

        foreach ($validated['items'] as $item) {
            $product = Product::find($item['product_id']);

            if ($product->stock_quantity < $item['quantity']) {
                $order->delete();
                return response()->json([
                    'error' => "Stock insuffisant pour {$product->name}",
                ], 422);
            }

            $subtotal = $product->price * $item['quantity'];
            $totalAmount += $subtotal;

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => $item['quantity'],
                'unit_price' => $product->price,
                'subtotal' => $subtotal,
            ]);

            // Décrémenter le stock
            $product->decrement('stock_quantity', $item['quantity']);
        }

        $order->update(['total_amount' => $totalAmount]);

        return response()->json([
            'message' => 'Commande créée',
            'order' => $order->load('items.product'),
        ], 201);
    }

    /**
     * Mes commandes
     */
    public function myOrders(Request $request)
    {
        $orders = $request->user()->orders()
            ->with('items.product')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return response()->json($orders);
    }

    /**
     * Détails de la commande
     */
    public function orderDetails(Request $request, Order $order)
    {
        if ($order->user_id !== $request->user()->id && !$request->user()->isAdmin()) {
            return response()->json([
                'error' => 'Non autorisé',
            ], 403);
        }

        return response()->json(
            $order->load('items.product', 'user')
        );
    }

    /**
     * Annuler une commande
     */
    public function cancelOrder(Request $request, Order $order)
    {
        if ($order->user_id !== $request->user()->id && !$request->user()->isAdmin()) {
            return response()->json([
                'error' => 'Non autorisé',
            ], 403);
        }

        if (in_array($order->status, ['picked_up', 'cancelled'])) {
            return response()->json([
                'error' => 'Cette commande ne peut pas être annulée',
            ], 422);
        }

        // Restaurer le stock
        foreach ($order->items as $item) {
            $item->product->increment('stock_quantity', $item->quantity);
        }

        $order->update(['status' => 'cancelled']);

        return response()->json([
            'message' => 'Commande annulée',
        ]);
    }

    /**
     * État des produits (admin)
     */
    public function productStatus(Product $product)
    {
        return response()->json([
            'product_id' => $product->id,
            'name' => $product->name,
            'stock_quantity' => $product->stock_quantity,
            'stock_status' => $product->getStockStatus(),
            'reorder_level' => $product->reorder_level,
            'is_available' => $product->is_available,
        ]);
    }
}
