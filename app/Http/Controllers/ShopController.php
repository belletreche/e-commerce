<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ShopController extends Controller
{
    namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Auth;

class ShopController extends Controller
{
    // عرض المتجر مع البحث والتصفية (Filter)
    public function index(Request $request) {
        $categories = Category::all();
        $query = Product::query();

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $query->where('status', 'available')->get();
        return view('shop.index', compact('products', 'categories'));
    }

    // تفاصيل منتج واحد
    public function show($id) {
        $product = Product::findOrFail($id);
        return view('shop.show', compact('product'));
    }

    // إضافة منتج للسلة (باستخدام الـ Session لتفادي التعقيد وسرعة العمل)
    public function addToCart($id) {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);

        if(isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                "name" => $product->name,
                "quantity" => 1,
                "price" => $product->price,
                "image" => $product->image
            ];
        }
        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'تمت الإضافة للسلة');
    }

    // عرض صفحة السلة وتأكيد الطلب
    public function viewCart() {
        return view('shop.cart');
    }

    // إرسال الطلب النهائي وحفظه في الـ Database
    public function checkout(Request $request) {
        $cart = session()->get('cart');
        if(!$cart) return redirect()->back();

        $total = 0;
        foreach($cart as $item) { $total += $item['price'] * $item['quantity']; }

        // إنشاء الطلب الرئيسي
        $order = Order::create([
            'user_id' => Auth::id(),
            'total_price' => $total,
            'status' => 'pending',
            'phone' => $request->phone,
            'shipping_address' => $request->address
        ]);

        // حفظ تفاصيل المنتجات داخل الطلب
        foreach($cart as $id => $details) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $id,
                'quantity' => $details['quantity'],
                'price' => $details['price']
            ]);
            
            // خصم الكمية من المخزن
            $product = Product::find($id);
            $product->decrement('stock_quantity', $details['quantity']);
            if($product->stock_quantity <= 0) {
                $product->update(['status' => 'out_of_stock']);
            }
        }

        session()->forget('cart'); // تفريغ السلة بعد نجاح العملية
        return redirect()->route('shop.index')->with('success', 'تم تسجيل طلبك بنجاح!');
    }
}
}
