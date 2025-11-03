<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';

const props = defineProps({
    sale: Object
});

const formatPrice = (price) => {
    return new Intl.NumberFormat('en-PH', {
        style: 'currency',
        currency: 'PHP'
    }).format(price);
};

const printReceipt = () => {
    window.print();
};
</script>

<template>
    <Head title="Receipt" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Receipt #{{ sale.receipt_number }}
                </h2>
                <button
                    @click="printReceipt"
                    class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700"
                >
                    Print Receipt
                </button>
            </div>
        </template>

        <div class="py-6">
            <div class="mx-auto max-w-2xl sm:px-6 lg:px-8">
                <div class="bg-white rounded-lg shadow-lg">
                    <!-- Receipt Header -->
                    <div class="p-6 text-center border-b border-gray-200">
                        <h1 class="text-2xl font-bold text-gray-900">{{ sale.branch?.name || "Icy's Simplicitea" }}</h1>
                        <p class="text-gray-600">{{ sale.branch?.address }}</p>
                        <p class="text-gray-600">{{ sale.branch?.phone }}</p>
                    </div>

                    <!-- Receipt Details -->
                    <div class="p-6">
                        <div class="mb-6 grid grid-cols-2 gap-4 text-sm">
                            <div>
                                <p><strong>Receipt #:</strong> {{ sale.receipt_number }}</p>
                                <p><strong>Date:</strong> {{ new Date(sale.sale_date).toLocaleString() }}</p>
                                <p><strong>Cashier:</strong> {{ sale.user?.name }}</p>
                            </div>
                            <div class="text-right">
                                <p><strong>Payment Method:</strong> {{ sale.payment_method.toUpperCase() }}</p>
                                <p><strong>Branch:</strong> {{ sale.branch?.code }}</p>
                            </div>
                        </div>

                        <!-- Items -->
                        <div class="mb-6">
                            <h3 class="text-lg font-semibold mb-4">Items</h3>
                            <div class="space-y-2">
                                <div class="flex justify-between font-semibold text-sm border-b pb-2">
                                    <span>Item</span>
                                    <span>Qty</span>
                                    <span>Price</span>
                                    <span>Total</span>
                                </div>
                                <div
                                    v-for="item in sale.sale_items"
                                    :key="item.id"
                                    class="flex justify-between text-sm"
                                >
                                    <span class="flex-1">{{ item.product?.name }}</span>
                                    <span class="w-12 text-center">{{ item.quantity }}</span>
                                    <span class="w-20 text-right">{{ formatPrice(item.unit_price) }}</span>
                                    <span class="w-20 text-right">{{ formatPrice(item.total_price) }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Totals -->
                        <div class="border-t pt-4">
                            <div class="space-y-2 text-right">
                                <div class="flex justify-between text-lg font-semibold">
                                    <span>Subtotal:</span>
                                    <span>{{ formatPrice(sale.total_amount) }}</span>
                                </div>
                                <div class="flex justify-between text-lg font-semibold">
                                    <span>Amount Paid:</span>
                                    <span>{{ formatPrice(sale.amount_paid) }}</span>
                                </div>
                                <div class="flex justify-between text-lg font-bold text-green-600">
                                    <span>Change:</span>
                                    <span>{{ formatPrice(sale.change_amount) }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Footer -->
                        <div class="mt-8 text-center text-sm text-gray-600">
                            <p>Thank you for visiting Icy's Simplicitea!</p>
                            <p>Follow us on social media for updates and promotions</p>
                            <p class="mt-2">This serves as your official receipt</p>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="mt-6 flex space-x-4">
                    <a
                        href="/pos"
                        class="flex-1 bg-blue-600 text-white text-center py-3 px-4 rounded-lg hover:bg-blue-700 transition-colors"
                    >
                        Back to POS
                    </a>
                    <a
                        href="/dashboard"
                        class="flex-1 bg-gray-600 text-white text-center py-3 px-4 rounded-lg hover:bg-gray-700 transition-colors"
                    >
                        Dashboard
                    </a>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style>
@media print {
    body * {
        visibility: hidden;
    }
    .print-area, .print-area * {
        visibility: visible;
    }
    .print-area {
        position: absolute;
        left: 0;
        top: 0;
    }
}
</style>