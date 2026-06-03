<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // عرض الإحصائيات والمنتجات والطلبات
    public function dashboard() {
        $products = Product::with('category')->get();
        $categories = Category::all();
        $orders = Order::with('user')->orderBy('created_at', 'desc')->get();
        
        return view('admin.dashboard', compact('products', 'categories', 'orders'));
    }

    // إضافة منتج جديد
    public function storeProduct(Request $request) {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'category_id' => 'required',
            'stock_quantity' => 'required|integer',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        Product::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'category_id' => $request->category_id,
            'stock_quantity' => $request->stock_quantity,
            'status' => $request->stock_quantity > 0 ? 'available' : 'out_of_stock',
            'image' => $imagePath,
        ]);

        return redirect()->back()->with('success', 'تم إضافة المنتج بنجاح');
    }

    // تحديث حالة الطلب (الميزة المطلوبة في الورقة)
    public function updateOrderStatus(Request $request, $id) {
        $order = Order::findOrFail($id);
        $order->update(['status' => $request->status]); // pending, confirmed, shipped, delivered, canceled
        return redirect()->back()->with('success', 'تم تحديث حالة الطلب');
    }

    // حذف منتج
    public function deleteProduct($id) {
        Product::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'تم حذف المنتج');
    }
}
}
