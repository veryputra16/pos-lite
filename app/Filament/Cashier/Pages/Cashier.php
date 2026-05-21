<?php

namespace App\Filament\Cashier\Pages;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\StockMovement;
use Filament\Pages\Page;
use Filament\Notifications\Notification;
use App\Models\Category;

class Cashier extends Page
{
    protected static ?string $slug = '/';

    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';

    protected static string $view = 'filament.cashier.pages.cashier';

    protected static bool $shouldRegisterNavigation = false;

    protected ?string $heading = '';

    public array $cart = [];
    public $barcode = '';
    public $payment = 0;

    // 🔍 ADD PRODUCT BY BARCODE
    public function addByBarcode()
    {
        $product = Product::where('barcode', $this->search)->first();

        if (!$product) {

            Notification::make()
                ->title('Product not found')
                ->danger()
                ->send();

            return;
        }

        $this->addProduct($product->id);
    }
    // public function addByBarcode()
    // {
    //     $product = Product::where('barcode', $this->barcode)->first();

    //     if (!$product) {
    //         Notification::make()
    //             ->title('Product not found')
    //             ->danger()
    //             ->send();

    //         return;
    //     }

    //     if (isset($this->cart[$product->id])) {
    //         $this->cart[$product->id]['qty']++;
    //     } else {
    //         $this->cart[$product->id] = [
    //             'id' => $product->id,
    //             'name' => $product->name,
    //             'price' => $product->selling_price,
    //             'qty' => 1,
    //             'stock' => $product->stock,
    //         ];
    //     }

    //     $this->barcode = '';
    // }

    // ➕ UPDATE QTY
    public function increaseQty($id)
    {
        if (isset($this->cart[$id])) {
            $this->cart[$id]['qty']++;
        }
    }

    public function decreaseQty($id)
    {
        if (isset($this->cart[$id])) {
            $this->cart[$id]['qty']--;

            if ($this->cart[$id]['qty'] <= 0) {
                unset($this->cart[$id]);
            }
        }
    }

    public function removeItem($id)
    {
        unset($this->cart[$id]);
    }

    // 💰 TOTAL
    public function getTotalProperty()
    {
        return collect($this->cart)
            ->sum(fn($item) => $item['price'] * $item['qty']);
    }

    // 💸 CHANGE
    public function getChangeProperty()
    {
        return $this->payment - $this->total;
    }

    // 🧾 CHECKOUT PROCESS
    public function checkout()
    {
        if (empty($this->cart)) {
            Notification::make()
                ->title('Cart is empty')
                ->danger()
                ->send();
            return;
        }

        if ($this->payment < $this->total) {
            Notification::make()
                ->title('Payment not enough')
                ->danger()
                ->send();
            return;
        }

        $sale = Sale::create([
            'invoice_number' => 'INV-' . now()->format('YmdHis'),
            'total' => $this->total,
            'payment' => $this->payment,
            'change_amount' => $this->change,
            'transaction_date' => now(),
            'created_by' => auth()->id(),
        ]);

        foreach ($this->cart as $item) {
            SaleDetail::create([
                'sale_id' => $sale->id,
                'product_id' => $item['id'],
                'qty' => $item['qty'],
                'price' => $item['price'],
                'subtotal' => $item['qty'] * $item['price'],
            ]);

            // 🔻 reduce stock
            Product::where('id', $item['id'])
                ->decrement('stock', $item['qty']);

            // 📦 stock movement
            StockMovement::create([
                'product_id' => $item['id'],
                'type' => 'out',
                'qty' => $item['qty'],
                'note' => 'Sale ' . $sale->invoice_number,
                'created_by' => auth()->id(),
            ]);
        }

        // reset
        $this->cart = [];
        $this->payment = 0;

        Notification::make()
            ->title('Transaction success')
            ->success()
            ->send();
    }

    public $search = '';
    public $categoryFilter = null;
    public $searchResults = [];

    public function updatedSearch()
    {
        if (strlen($this->search) < 1) {
            $this->searchResults = [];
            return;
        }

        $query = Product::query();

        // filter category
        if ($this->categoryFilter) {
            $query->where('category_id', $this->categoryFilter);
        }

        // search by name OR barcode
        $query->where(function ($q) {
            $q->where('name', 'like', '%' . $this->search . '%')
            ->orWhere('barcode', 'like', '%' . $this->search . '%');
        });

        $this->searchResults = $query
            ->limit(10)
            ->get([
                'id',
                'name',
                'barcode',
                'selling_price',
                'stock',
                'image'
            ])
            ->toArray();
    }

    public function addProduct($productId)
    {
        $product = Product::find($productId);

        if (!$product) return;

        // cek stok
        if ($product->stock <= 0) {
            Notification::make()
                ->title('Stock empty')
                ->danger()
                ->send();

            return;
        }

        // jika sudah ada di cart
        if (isset($this->cart[$product->id])) {

            // jangan lebih dari stock
            if ($this->cart[$product->id]['qty'] >= $product->stock) {

                Notification::make()
                    ->title('Stock not enough')
                    ->danger()
                    ->send();

                return;
            }

            $this->cart[$product->id]['qty']++;

        } else {

            $this->cart[$product->id] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->selling_price,
                'qty' => 1,
                'stock' => $product->stock,
                'image' => $product->image,
            ];
        }

        // reset search
        $this->search = '';
        $this->searchResults = [];
    }
}