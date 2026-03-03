@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">{{ $restaurant->name }} Menu</h1>
        <a href="{{ route('restaurants.show', $restaurant->id) }}" class="text-blue-600 hover:underline">← Back to Restaurant</a>
    </div>

    <div class="flex mb-6">
        <div class="flex space-x-4 border-b">
            <button class="px-4 py-2 font-medium text-blue-600 border-b-2 border-blue-600" data-category="all">All</button>
            <button class="px-4 py-2 font-medium text-gray-500 hover:text-blue-600" data-category="appetizer">Appetizers</button>
            <button class="px-4 py-2 font-medium text-gray-500 hover:text-blue-600" data-category="main">Main Courses</button>
            <button class="px-4 py-2 font-medium text-gray-500 hover:text-blue-600" data-category="dessert">Desserts</button>
            <button class="px-4 py-2 font-medium text-gray-500 hover:text-blue-600" data-category="drink">Drinks</button>
        </div>
    </div>

    <div id="menu-items" class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($menus as $menu)
        <div class="menu-item bg-white rounded-lg shadow p-4" data-category="{{ $menu->category }}">
            <div class="flex">
                <img src="{{ $menu->image_url ?? 'https://via.placeholder.com/150x150' }}" alt="{{ $menu->name }}" class="w-24 h-24 object-cover rounded mr-4">
                <div class="flex-1">
                    <h3 class="font-semibold mb-1">{{ $menu->name }}</h3>
                    <p class="text-gray-600 text-sm mb-2">{{ $menu->description }}</p>
                    <p class="text-lg font-bold">${{ number_format($menu->price, 2) }}</p>
                </div>
                <div class="flex items-center">
                    <button class="add-to-cart bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm" 
                            data-id="{{ $menu->id }}" 
                            data-name="{{ $menu->name }}" 
                            data-price="{{ $menu->price }}">
                        Add to Cart
                    </button>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div id="cart" class="fixed bottom-0 right-0 bg-white border-t border-l border-gray-200 p-4 w-80 shadow-lg">
        <h3 class="text-lg font-bold mb-4">Your Order</h3>
        <div id="cart-items" class="space-y-3 mb-4">
            <!-- Cart items will be added here dynamically -->
        </div>
        <div class="border-t pt-4">
            <div class="flex justify-between items-center mb-3">
                <span class="font-semibold">Total:</span>
                <span id="cart-total" class="text-xl font-bold">$0.00</span>
            </div>
            <form id="checkout-form" action="{{ route('orders.store') }}" method="POST">
                @csrf
                <input type="hidden" name="items" id="cart-items-input">
                <div class="mb-3">
                    <input type="text" name="customer_name" placeholder="Your Name" class="w-full border rounded px-3 py-2" required>
                </div>
                <div class="mb-3">
                    <input type="email" name="customer_email" placeholder="Your Email" class="w-full border rounded px-3 py-2" required>
                </div>
                <div class="mb-3">
                    <input type="tel" name="customer_phone" placeholder="Your Phone" class="w-full border rounded px-3 py-2" required>
                </div>
                <button type="submit" class="w-full bg-green-600 text-white py-2 rounded font-semibold hover:bg-green-700">Place Order</button>
            </form>
        </div>
    </div>
</div>

<script>
    // Category filtering
    document.querySelectorAll('[data-category]').forEach(button => {
        button.addEventListener('click', function() {
            const category = this.getAttribute('data-category');
            
            // Update button styles
            document.querySelectorAll('[data-category]').forEach(btn => {
                btn.classList.remove('text-blue-600', 'border-blue-600');
                btn.classList.add('text-gray-500');
            });
            this.classList.add('text-blue-600', 'border-blue-600');
            this.classList.remove('text-gray-500');
            
            // Filter menu items
            const menuItems = document.querySelectorAll('.menu-item');
            menuItems.forEach(item => {
                if (category === 'all' || item.getAttribute('data-category') === category) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });

    // Cart functionality
    let cart = [];
    
    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const name = this.getAttribute('data-name');
            const price = parseFloat(this.getAttribute('data-price'));
            
            // Check if item already in cart
            const existingItem = cart.find(item => item.id === id);
            
            if (existingItem) {
                existingItem.quantity += 1;
            } else {
                cart.push({ id, name, price, quantity: 1 });
            }
            
            updateCart();
        });
    });

    function updateCart() {
        const cartItemsContainer = document.getElementById('cart-items');
        const cartTotal = document.getElementById('cart-total');
        const cartItemsInput = document.getElementById('cart-items-input');
        
        cartItemsContainer.innerHTML = '';
        let total = 0;
        
        cart.forEach(item => {
            const itemTotal = item.price * item.quantity;
            total += itemTotal;
            
            const itemElement = document.createElement('div');
            itemElement.className = 'flex justify-between items-center';
            itemElement.innerHTML = `
                <div>
                    <p class="font-medium">${item.name}</p>
                    <p class="text-sm text-gray-500">$${item.price.toFixed(2)} × ${item.quantity}</p>
                </div>
                <div class="flex items-center">
                    <span class="font-semibold mr-2">$${itemTotal.toFixed(2)}</span>
                    <button class="remove-item text-red-500 hover:text-red-700" data-id="${item.id}">×</button>
                </div>
            `;
            
            cartItemsContainer.appendChild(itemElement);
        });
        
        cartTotal.textContent = `$${total.toFixed(2)}`;
        cartItemsInput.value = JSON.stringify(cart.map(item => ({
            menu_id: item.id,
            quantity: item.quantity
        })));
        
        // Add remove item functionality
        document.querySelectorAll('.remove-item').forEach(button => {
            button.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                cart = cart.filter(item => item.id !== id);
                updateCart();
            });
        });
    }
</script>
@endsection
