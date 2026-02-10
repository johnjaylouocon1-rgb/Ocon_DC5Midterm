<template>
    <div class="bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 min-h-screen p-10">
        <div class="max-w-7xl mx-auto">
            <!-- Header -->
            <div class="mb-12">
                <div class="flex justify-between items-start mb-8">
                    <div>
                        <h1 class="text-5xl font-extrabold text-white mb-2">
                            My Rentals
                        </h1>
                        <p class="text-lg text-gray-400">
                            Manage your rental listings
                        </p>
                    </div>
                    <Link
                        href="/rentals/create"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-4 rounded-lg font-semibold transition"
                    >
                        + New Rental
                    </Link>
                </div>
            </div>

            <!-- Empty State -->
            <div v-if="rentals.length === 0" class="bg-white/10 backdrop-blur border border-white/20 rounded-xl p-16 text-center">
                <div class="text-6xl mb-4">🏠</div>
                <h3 class="text-2xl font-bold text-white mb-3">No Rentals Yet</h3>
                <p class="text-gray-400 mb-8">Start by posting your first rental property.</p>
                <Link
                    href="/rentals/create"
                    class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-3 rounded-lg font-semibold transition"
                >
                    Post Your First Rental
                </Link>
            </div>

            <!-- Rentals Grid -->
            <div v-else class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div
                    v-for="rental in rentals"
                    :key="rental.id"
                    class="group bg-white/10 backdrop-blur border border-white/20 rounded-xl overflow-hidden hover:bg-white/15 transition"
                >
                    <!-- Rental Image Placeholder -->
                    <div class="bg-gradient-to-br from-indigo-500/30 to-blue-500/30 h-40 flex items-center justify-center border-b border-white/10">
                        <div class="text-5xl">🏢</div>
                    </div>

                    <!-- Rental Info -->
                    <div class="p-6">
                        <!-- Title -->
                        <h3 class="text-xl font-bold text-white mb-2 truncate">
                            {{ rental.title }}
                        </h3>

                        <!-- Location -->
                        <div class="flex items-center text-gray-400 mb-3">
                            <span class="text-lg mr-2">📍</span>
                            <span class="truncate">{{ rental.location }}</span>
                        </div>

                        <!-- Price -->
                        <div class="mb-4">
                            <p class="text-3xl font-bold text-indigo-400">
                                ₱{{ rental.price.toLocaleString() }}
                            </p>
                            <p class="text-sm text-gray-500">per month</p>
                        </div>

                        <!-- Status Badge -->
                        <div class="mb-6">
                            <span
                                v-if="rental.is_available"
                                class="inline-block bg-green-500/20 text-green-300 px-4 py-2 rounded-full text-sm font-semibold border border-green-500/30"
                            >
                                ✓ Available
                            </span>
                            <span
                                v-else
                                class="inline-block bg-red-500/20 text-red-300 px-4 py-2 rounded-full text-sm font-semibold border border-red-500/30"
                            >
                                ✗ Unavailable
                            </span>
                        </div>

                        <!-- Description Preview -->
                        <p class="text-gray-400 text-sm mb-6 line-clamp-2">
                            {{ rental.description }}
                        </p>

                        <!-- Actions -->
                        <div class="flex gap-3">
                            <Link
                                :href="`/rentals/${rental.id}/edit`"
                                class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-semibold text-center transition"
                            >
                                ✏️ Edit
                            </Link>
                            <button
                                @click="deleteRental(rental.id, rental.title)"
                                class="flex-1 bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-semibold transition"
                            >
                                🗑️ Delete
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Back Link -->
            <div class="mt-12">
                <Link
                    href="/dashboard"
                    class="text-gray-400 hover:text-white transition flex items-center gap-2"
                >
                    ← Back to Dashboard
                </Link>
            </div>
        </div>
    </div>
</template>

<script setup>
import { router, Link, usePage } from '@inertiajs/vue3'

defineProps({ rentals: Array })

const page = usePage()
const csrf_token = page.props.csrf_token

function deleteRental(id, title) {
    if (confirm(`Delete "${title}"? This action cannot be undone.`)) {
        router.delete(`/rentals/${id}`)
    }
}
</script>
