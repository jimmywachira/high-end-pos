<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Support\Facades\DB;



class PointOfSale extends Component
{
    // Reactive public properties
    public $search = '';
    public $cart = [];
    public $subtotal = 0;
    public $total = 0;
    public $paymentMethod = 'cash';
    public $paidAmount = 0;
    public $change = 0;
    public $selectedCustomer;
    public $products=[];

    // ... other properties

    public function updatedSearch()
    {
        // Search products in real-time
        $this->products = Product::where('name', 'like', '%' . $this->search . '%')
                                 ->orWhere('sku', $this->search)
                                 ->get();
    }

    public function addToCart(Product $product)
    {
        // Add product to cart, check for duplicates and update quantity
        if (isset($this->cart[$product->id])) {
            $this->cart[$product->id]['quantity']++;
        } else {
            $this->cart[$product->id] = [
                'product' => $product,
                'quantity' => 1,
                'price' => $product->price,
            ];
        }

        $this->calculateTotals();
    }

    private function calculateTotals()
    {
        $this->subtotal = collect($this->cart)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });
        // Apply discounts, tax here to calculate total
        $this->total = $this->subtotal;
    }

    public function checkout()
    {
        // Use a database transaction for atomicity and data integrity
        DB::transaction(function () {
            $transaction = Transaction::create([
                'user_id' => optional(auth()->user())->id,
                'customer_id' => $this->selectedCustomer ? $this->selectedCustomer->id : null,
                'total_amount' => $this->total,
                'payment_method' => $this->paymentMethod,
                // ... other fields
            ]);

            foreach ($this->cart as $item) {
                // Create transaction items
                $transaction->items()->create([
                    'product_id' => $item['product']->id,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);

                // Update inventory stock
                $item['product']->inventory->decrement('stock', $item['quantity']);
            }

            // Fire off a job for printing/emailing receipts
            // This is crucial for performance. Don't block the UI!
            // Thermal printer commands can be complex, send to a dedicated microservice/API.
            // dispatch(new \App\Jobs\GenerateReceiptJob($transaction));

            // Reset cart
            $this->reset(['cart', 'subtotal', 'total', 'paidAmount']);
        });

        session()->flash('success', 'Sale completed successfully!');
    }
}