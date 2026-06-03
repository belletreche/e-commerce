

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// resources/js/app.js

window.addToCart = function(product) {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    let found = cart.find(item => item.id === product.id);
    
    if (found) {
        found.quantity++;
    } else {
        cart.push({ id: product.id, name: product.name, price: product.price, quantity: 1 });
    }
    localStorage.setItem('cart', JSON.stringify(cart));
    
    // تنبيه بسيط للمستخدم للتأكيد (اختياري ولكنه ممتاز للـ UX)
    alert('تم إضافة المنتج للسلة بنجاح!'); 
    
    if (typeof updateCartUI === 'function') {
        updateCartUI();
    }
}