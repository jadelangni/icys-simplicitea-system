<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

const props = defineProps({
    categories: Array,
    user: Object,
    branch: Object
});

// POS State
const selectedCategory = ref(null);
const cart = ref([]);
const searchQuery = ref('');

// Computed properties
const filteredProducts = computed(() => {
    if (!selectedCategory.value) {
        return props.categories.flatMap(cat => cat.products || []);
    }
    return selectedCategory.value.products || [];
});

const searchedProducts = computed(() => {
    if (!searchQuery.value) return filteredProducts.value;
    return filteredProducts.value.filter(product => 
        product.name.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
        product.description?.toLowerCase().includes(searchQuery.value.toLowerCase())
    );
});

const cartTotal = computed(() => {
    return cart.value.reduce((total, item) => total + (item.price * item.quantity), 0);
});

const cartItemCount = computed(() => {
    return cart.value.reduce((total, item) => total + item.quantity, 0);
});

// POS Functions
const selectCategory = (category) => {
    selectedCategory.value = category;
};

const addToCart = (product) => {
    const existingItem = cart.value.find(item => item.id === product.id);
    if (existingItem) {
        existingItem.quantity += 1;
    } else {
        cart.value.push({
            id: product.id,
            name: product.name,
            price: product.price,
            quantity: 1,
            product: product
        });
    }
};

const removeFromCart = (index) => {
    cart.value.splice(index, 1);
};

const updateQuantity = (index, quantity) => {
    if (quantity <= 0) {
        removeFromCart(index);
    } else {
        cart.value[index].quantity = quantity;
    }
};

const clearCart = () => {
    cart.value = [];
};

const processPayment = async () => {
    if (cart.value.length === 0) {
        alert('Cart is empty!');
        return;
    }

    const paymentMethod = prompt('Payment Method (cash/card/digital_wallet):', 'cash');
    if (!paymentMethod || !['cash', 'card', 'digital_wallet'].includes(paymentMethod)) {
        alert('Invalid payment method!');
        return;
    }

    const amountPaid = parseFloat(prompt(`Total: ${formatPrice(cartTotal.value)}\nAmount Paid:`));
    if (isNaN(amountPaid) || amountPaid < cartTotal.value) {
        alert('Invalid payment amount!');
        return;
    }

    try {
        const response = await fetch('/api/pos/sales', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                items: cart.value.map(item => ({
                    product_id: item.id,
                    quantity: item.quantity,
                    price: item.price
                })),
                payment_method: paymentMethod,
                amount_paid: amountPaid
            })
        });

        const result = await response.json();

        if (response.ok) {
            alert(`Sale completed successfully!\nReceipt: ${result.sale.receipt_number}\nChange: ${formatPrice(result.sale.change_amount)}`);
            clearCart();
            // Optionally redirect to receipt page
            // window.location.href = `/api/pos/sales/${result.sale.id}/receipt`;
        } else {
            alert(`Error: ${result.error}`);
        }
    } catch (error) {
        alert('Payment processing failed. Please try again.');
        console.error('Payment error:', error);
    }
};

const formatPrice = (price) => {
    return new Intl.NumberFormat('en-PH', {
        style: 'currency',
        currency: 'PHP'
    }).format(price);
};
</script>

<template>
    <Head title="POS System" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Point of Sale System
                </h2>
                <div class="text-sm text-gray-600">
                    {{ branch?.name }} | {{ user?.name }} ({{ user?.roles?.[0]?.name }})
                </div>
            </div>
        </template>

        <div class="py-6">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Products Section (Left Side) -->
                    <div class="lg:col-span-2">
                        <!-- Search Bar -->
                        <div class="mb-4">
                            <div class="relative">
                                <input
                                    v-model="searchQuery"
                                    type="text"
                                    placeholder="Search products..."
                                    class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                >
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Categories -->
                        <div class="mb-4">
                            <div class="flex flex-wrap gap-2">
                                <button
                                    @click="selectCategory(null)"
                                    :class="[
                                        'px-4 py-2 rounded-lg text-sm font-medium transition-colors',
                                        !selectedCategory 
                                            ? 'bg-blue-600 text-white' 
                                            : 'bg-gray-200 text-gray-700 hover:bg-gray-300'
                                    ]"
                                >
                                    All Products
                                </button>
                                <button
                                    v-for="category in categories"
                                    :key="category.id"
                                    @click="selectCategory(category)"
                                    :class="[
                                        'px-4 py-2 rounded-lg text-sm font-medium transition-colors',
                                        selectedCategory?.id === category.id 
                                            ? 'text-white' 
                                            : 'bg-gray-200 text-gray-700 hover:bg-gray-300'
                                    ]"
                                    :style="selectedCategory?.id === category.id ? { backgroundColor: category.color } : {}"
                                >
                                    {{ category.name }}
                                </button>
                            </div>
                        </div>

                        <!-- Products Grid -->
                        <div class="bg-white rounded-lg shadow-sm border">
                            <div class="p-4">
                                <h3 class="text-lg font-medium text-gray-900 mb-4">
                                    {{ selectedCategory ? selectedCategory.name : 'All Products' }}
                                    ({{ searchedProducts.length }} items)
                                </h3>
                                <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4">
                                    <div
                                        v-for="product in searchedProducts"
                                        :key="product.id"
                                        @click="addToCart(product)"
                                        class="bg-gray-50 rounded-lg p-4 cursor-pointer hover:bg-gray-100 transition-colors border-2 border-transparent hover:border-blue-300"
                                    >
                                        <div class="text-sm font-medium text-gray-900 mb-1">{{ product.name }}</div>
                                        <div class="text-xs text-gray-600 mb-2">{{ product.description }}</div>
                                        <div class="text-sm font-bold text-blue-600">{{ formatPrice(product.price) }}</div>
                                        <div v-if="product.stock_quantity <= 5" class="text-xs text-red-500 mt-1">
                                            Low stock: {{ product.stock_quantity }}
                                        </div>
                                    </div>
                                </div>

                                <div v-if="searchedProducts.length === 0" class="text-center py-8 text-gray-500">
                                    No products found
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Cart Section (Right Side) -->
                    <div class="lg:col-span-1">
                        <div class="bg-white rounded-lg shadow-sm border sticky top-6">
                            <!-- Cart Header -->
                            <div class="p-4 border-b border-gray-200">
                                <div class="flex justify-between items-center">
                                    <h3 class="text-lg font-medium text-gray-900">
                                        Cart ({{ cartItemCount }})
                                    </h3>
                                    <button
                                        v-if="cart.length > 0"
                                        @click="clearCart"
                                        class="text-sm text-red-600 hover:text-red-800"
                                    >
                                        Clear All
                                    </button>
                                </div>
                            </div>

                            <!-- Cart Items -->
                            <div class="p-4 max-h-96 overflow-y-auto">
                                <div v-if="cart.length === 0" class="text-center py-8 text-gray-500">
                                    <svg class="mx-auto h-12 w-12 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                    </svg>
                                    Cart is empty
                                </div>

                                <div v-else class="space-y-3">
                                    <div
                                        v-for="(item, index) in cart"
                                        :key="item.id"
                                        class="flex items-center justify-between bg-gray-50 rounded-lg p-3"
                                    >
                                        <div class="flex-1 min-w-0">
                                            <div class="text-sm font-medium text-gray-900 truncate">{{ item.name }}</div>
                                            <div class="text-sm text-gray-600">{{ formatPrice(item.price) }}</div>
                                        </div>
                                        <div class="flex items-center space-x-2">
                                            <button
                                                @click="updateQuantity(index, item.quantity - 1)"
                                                class="w-6 h-6 rounded-full bg-gray-200 flex items-center justify-center hover:bg-gray-300"
                                            >
                                                <span class="text-sm">-</span>
                                            </button>
                                            <span class="text-sm font-medium w-8 text-center">{{ item.quantity }}</span>
                                            <button
                                                @click="updateQuantity(index, item.quantity + 1)"
                                                class="w-6 h-6 rounded-full bg-gray-200 flex items-center justify-center hover:bg-gray-300"
                                            >
                                                <span class="text-sm">+</span>
                                            </button>
                                            <button
                                                @click="removeFromCart(index)"
                                                class="w-6 h-6 rounded-full bg-red-100 text-red-600 flex items-center justify-center hover:bg-red-200"
                                            >
                                                <span class="text-sm">×</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Cart Total & Checkout -->
                            <div v-if="cart.length > 0" class="p-4 border-t border-gray-200">
                                <div class="space-y-3">
                                    <div class="flex justify-between items-center text-lg font-bold">
                                        <span>Total:</span>
                                        <span class="text-blue-600">{{ formatPrice(cartTotal) }}</span>
                                    </div>
                                    <button
                                        @click="processPayment"
                                        class="w-full bg-blue-600 text-white py-3 px-4 rounded-lg hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors font-medium"
                                    >
                                        Process Payment
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>