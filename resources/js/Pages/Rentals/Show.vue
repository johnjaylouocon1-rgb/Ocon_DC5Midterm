<template>
    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">{{ rental.title }}</h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg p-6">
                    <div v-if="rental.image_url" class="mb-4">
                        <img :src="rental.image_url" class="w-full h-64 object-cover rounded-md" />
                    </div>

                    <p class="text-gray-700">{{ rental.description }}</p>

                    <div class="mt-4 flex justify-between items-end">
                        <div>
                            <p class="text-2xl font-bold text-blue-600">₱{{ parseFloat(rental.price).toFixed(2) }}</p>
                            <p class="text-gray-500 mt-1">📍 {{ rental.location }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-gray-600">Posted by</p>
                            <p class="font-semibold text-gray-800">{{ rental.user.name }}</p>
                            <p class="text-sm text-gray-500">{{ rental.user.email }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'

const props = defineProps({ rental: Object })
const rental = props.rental
</script>
