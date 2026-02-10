<template>
    <div class="bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 min-h-screen p-10">
        <div class="max-w-3xl mx-auto">
            <!-- Back Link -->
            <div class="mb-8">
                <Link href="/my-rentals" class="text-gray-400 hover:text-white transition flex items-center gap-2">
                    ← Back to My Rentals
                </Link>
            </div>

            <!-- Header -->
            <div class="mb-12">
                <h1 class="text-5xl font-extrabold text-white mb-2">
                    Edit Rental
                </h1>
                <p class="text-lg text-gray-400">
                    Update your property information
                </p>
            </div>

            <!-- Form Card -->
            <form @submit.prevent="submit" class="bg-white/10 backdrop-blur border border-white/20 rounded-xl p-10 space-y-8">
                <!-- Title Field -->
                <div>
                    <label class="block text-white font-semibold mb-3">
                        Property Title *
                    </label>
                    <input
                        v-model="form.title"
                        type="text"
                        placeholder="e.g., Cozy 2-Bedroom Dorm"
                        class="w-full bg-white/10 border border-white/20 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-indigo-500 focus:bg-white/20 transition"
                        required
                    />
                    <p v-if="form.errors.title" class="text-red-400 text-sm mt-2">{{ form.errors.title }}</p>
                </div>

                <!-- Location Field -->
                <div>
                    <label class="block text-white font-semibold mb-3">
                        Location *
                    </label>
                    <input
                        v-model="form.location"
                        type="text"
                        placeholder="e.g., Near UP Diliman Campus"
                        class="w-full bg-white/10 border border-white/20 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-indigo-500 focus:bg-white/20 transition"
                        required
                    />
                    <p v-if="form.errors.location" class="text-red-400 text-sm mt-2">{{ form.errors.location }}</p>
                </div>

                <!-- Price Field -->
                <div>
                    <label class="block text-white font-semibold mb-3">
                        Monthly Price (₱) *
                    </label>
                    <div class="relative">
                        <span class="absolute left-4 top-3 text-gray-400 text-lg">₱</span>
                        <input
                            v-model="form.price"
                            type="number"
                            placeholder="15000"
                            min="0"
                            step="0.01"
                            class="w-full bg-white/10 border border-white/20 rounded-lg px-4 py-3 pl-8 text-white placeholder-gray-500 focus:outline-none focus:border-indigo-500 focus:bg-white/20 transition"
                            required
                        />
                    </div>
                    <p v-if="form.errors.price" class="text-red-400 text-sm mt-2">{{ form.errors.price }}</p>
                </div>

                <!-- Description Field -->
                <div>
                    <label class="block text-white font-semibold mb-3">
                        Description *
                    </label>
                    <textarea
                        v-model="form.description"
                        placeholder="Describe your property... (amenities, features, rules, etc.)"
                        rows="6"
                        class="w-full bg-white/10 border border-white/20 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-indigo-500 focus:bg-white/20 transition resize-none"
                        required
                    ></textarea>
                    <p v-if="form.errors.description" class="text-red-400 text-sm mt-2">{{ form.errors.description }}</p>
                    <p class="text-gray-500 text-sm mt-2">
                        {{ form.description.length }}/500 characters
                    </p>
                </div>

                <!-- Availability -->
                <div>
                    <label class="block text-white font-semibold mb-3">
                        Availability Status
                    </label>
                    <div class="flex gap-4">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input
                                type="radio"
                                v-model="form.is_available"
                                :value="true"
                                class="w-4 h-4 cursor-pointer"
                            />
                            <span class="text-green-300">✓ Available</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input
                                type="radio"
                                v-model="form.is_available"
                                :value="false"
                                class="w-4 h-4 cursor-pointer"
                            />
                            <span class="text-red-300">✗ Unavailable</span>
                        </label>
                    </div>
                    <p v-if="form.errors.is_available" class="text-red-400 text-sm mt-2">{{ form.errors.is_available }}</p>
                </div>

                <!-- Form Actions -->
                <div class="flex gap-4 pt-6 border-t border-white/10">
                    <Link
                        href="/my-rentals"
                        class="flex-1 bg-gray-600 hover:bg-gray-700 text-white px-8 py-3 rounded-lg font-semibold text-center transition"
                    >
                        Cancel
                    </Link>
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="flex-1 bg-indigo-600 hover:bg-indigo-700 disabled:bg-gray-600 text-white px-8 py-3 rounded-lg font-semibold transition"
                    >
                        {{ form.processing ? '🔄 Updating...' : '💾 Save Changes' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>

<script setup>
import { useForm, Link } from '@inertiajs/vue3'

const props = defineProps({ rental: Object })

const form = useForm({
    title: props.rental.title,
    description: props.rental.description,
    price: props.rental.price,
    location: props.rental.location,
    is_available: props.rental.is_available
})

function submit() {
    form.put(`/rentals/${props.rental.id}`)
}
</script>

<style scoped>
.input {
    width: 100%;
    border: 1px solid #ddd;
    padding: 10px;
    border-radius: 8px;
}
</style>
