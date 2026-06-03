<x-app-layout>
    <div class="py-12 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold mb-6 text-right">لوحة التحكم (الإدارة)</h1>

        <!-- فورم إضافة منتج جديد -->
        <div class="bg-white p-6 rounded-lg shadow mb-8 text-right" dir="rtl">
            <h2 class="text-xl font-semibold mb-4">إضافة منتج جديد</h2>
            <form action="{{ route('admin.product.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-3 gap-4">
                @csrf
                <input type="text" name="name" placeholder="اسم المنتج" class="border p-2 rounded" required>
                <input type="number" step="0.01" name="price" placeholder="السعر" class="border p-2 rounded" required>
                <input type="number" name="stock_quantity" placeholder="الكمية المتوفرة" class="border p-2 rounded" required>
                <select name="category_id" class="border p-2 rounded" required>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
                <textarea name="description" placeholder="الوصف" class="border p-2 rounded col-span-2"></textarea>
                <input type="file" name="image" class="border p-2 rounded">
                <button type="submit" class="bg-blue-600 text-white p-2 rounded col-span-3">حفظ المنتج</button>
            </form>
        </div>

        <!-- جدول إدارة الطلبات وحالتها -->
        <div class="bg-white p-6 rounded-lg shadow text-right" dir="rtl">
            <h2 class="text-xl font-semibold mb-4">إدارة الطلبات المتلقاة</h2>
            <table class="w-full text-center border-collapse">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="p-2 border">رقم الطلب</th>
                        <th class="p-2 border">العميل</th>
                        <th class="p-2 border">السعر الإجمالي</th>
                        <th class="p-2 border">حالة الطلب</th>
                        <th class="p-2 border">تعديل الحالة</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr>
                        <td class="p-2 border">{{ $order->id }}</td>
                        <td class="p-2 border">{{ $order->user->name }}</td>
                        <td class="p-2 border">{{ $order->total_price }} دج</td>
                        <td class="p-2 border font-bold">{{ $order->status }}</td>
                        <td class="p-2 border">
                            <form action="{{ route('admin.order.update', $order->id) }}" method="POST">
                                @csrf @method('PUT')
                                <select name="status" onchange="this.form.submit()" class="border p-1 rounded text-sm">
                                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>قيد المعالجة</option>
                                    <option value="confirmed" {{ $order->status == 'confirmed' ? 'selected' : '' }}>تم التأكيد</option>
                                    <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>تم الشحن</option>
                                    <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>تم التسليم</option>
                                    <option value="canceled" {{ $order->status == 'canceled' ? 'selected' : '' }}>ملغى</option>
                                </select>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>