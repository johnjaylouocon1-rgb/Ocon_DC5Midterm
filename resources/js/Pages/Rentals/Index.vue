<template>
    <div class="bg-gray-100 min-h-screen p-10">
        <div class="max-w-7xl mx-auto">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-4xl font-bold">Available Rentals</h2>
                <Link href="/rentals/create" class="btn-primary">
                    + New Listing
                </Link>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <div
                    v-for="rental in rentals"
                    :key="rental.id"
                    class="bg-white shadow-lg rounded-xl overflow-hidden"
                >
                    <div class="p-6">
                        <h3 class="font-bold text-xl mb-2">{{ rental.title }}</h3>
                        <p class="text-gray-600 mb-4">{{ rental.description }}</p>

                        <div class="flex justify-between text-sm mb-3">
                            <span>📍 {{ rental.location }}</span>
                            <span class="font-semibold">₱{{ rental.price }}</span>
                        </div>

                        <span
                            class="text-xs font-semibold px-2 py-1 rounded"
                            :class="rental.is_available ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'"
                        >
                            {{ rental.is_available ? 'Available' : 'Unavailable' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'
defineProps({ rentals: Array })
</script>

<style>
.btn-primary {
    background: #4f46e5;
    color: white;
    padding: 12px 24px;
    border-radius: 10px;
}
</style>
