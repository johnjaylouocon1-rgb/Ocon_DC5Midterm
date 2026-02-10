<template>
    <div class="bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 min-h-screen p-10">
        <div class="max-w-7xl mx-auto">
            <!-- Header Section -->
            <div class="mb-12">
                <div class="flex justify-between items-start mb-8">
                    <div>
                        <h1 class="text-5xl font-extrabold text-white mb-2">
                            Dashboard
                        </h1>
                        <p class="text-lg text-gray-400">
                            Welcome back, <span class="text-indigo-400 font-semibold">{{ user.name }}</span>
                        </p>
                    </div>
                    <div class="text-right">
                        <p class="text-gray-500 text-sm">Account Status</p>
                        <span class="inline-block bg-green-500/20 text-green-300 px-4 py-2 rounded-full text-sm font-semibold border border-green-500/30">
                            ✓ Active
                        </span>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <div class="flex gap-4 mb-10">
                <Link href="/my-rentals" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-lg font-semibold transition">
                    My Rentals
                </Link>
                <Link href="/rentals/create" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition">
                    Post New Rental
                </Link>
                <Link href="/rentals" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-3 rounded-lg font-semibold transition">
                    Browse All
                </Link>
                <form method="POST" action="/logout" class="inline">
                    <input type="hidden" name="_token" :value="csrf_token" />
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-lg font-semibold transition">
                        Logout
                    </button>
                </form>
            </div>

            <!-- Stats Grid -->
            <div class="grid md:grid-cols-4 gap-6 mb-10">
                <div class="bg-white/10 backdrop-blur border border-white/20 rounded-xl p-6 hover:bg-white/15 transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-400 text-sm mb-2">Total Listings</p>
                            <p class="text-4xl font-bold text-white">0</p>
                        </div>
                        <div class="text-4xl text-indigo-400">📋</div>
                    </div>
                </div>

                <div class="bg-white/10 backdrop-blur border border-white/20 rounded-xl p-6 hover:bg-white/15 transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-400 text-sm mb-2">Active Rentals</p>
                            <p class="text-4xl font-bold text-white">0</p>
                        </div>
                        <div class="text-4xl text-green-400">✓</div>
                    </div>
                </div>

                <div class="bg-white/10 backdrop-blur border border-white/20 rounded-xl p-6 hover:bg-white/15 transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-400 text-sm mb-2">Member Since</p>
                            <p class="text-2xl font-bold text-white">Feb 2026</p>
                        </div>
                        <div class="text-4xl">🎓</div>
                    </div>
                </div>

                <div class="bg-white/10 backdrop-blur border border-white/20 rounded-xl p-6 hover:bg-white/15 transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-400 text-sm mb-2">Profile</p>
                            <p class="text-2xl font-bold text-white">{{ user.email.split('@')[0] }}</p>
                        </div>
                        <div class="text-4xl">👤</div>
                    </div>
                </div>
            </div>

            <!-- User Info Section -->
            <div class="grid md:grid-cols-2 gap-6 mb-10">
                <!-- User Profile Card -->
                <div class="bg-white/10 backdrop-blur border border-white/20 rounded-xl p-8">
                    <h2 class="text-2xl font-bold text-white mb-6">Profile Information</h2>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center pb-4 border-b border-white/10">
                            <span class="text-gray-400">Full Name</span>
                            <span class="text-white font-semibold">{{ user.name }}</span>
                        </div>
                        <div class="flex justify-between items-center pb-4 border-b border-white/10">
                            <span class="text-gray-400">Email Address</span>
                            <span class="text-white font-semibold">{{ user.email }}</span>
                        </div>
                        <div class="flex justify-between items-center pb-4 border-b border-white/10">
                            <span class="text-gray-400">Account Type</span>
                            <span class="text-indigo-300 font-semibold">Student</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-400">Verification</span>
                            <span class="bg-green-500/20 text-green-300 px-3 py-1 rounded-full text-sm border border-green-500/30">
                                Verified
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white/10 backdrop-blur border border-white/20 rounded-xl p-8">
                    <h2 class="text-2xl font-bold text-white mb-6">Quick Actions</h2>
                    <div class="space-y-3">
                        <Link
                            href="/rentals/create"
                            class="flex items-center justify-between w-full bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-lg font-semibold transition"
                        >
                            <span>Post New Rental</span>
                            <span>→</span>
                        </Link>
                        <Link
                            href="/my-rentals"
                            class="flex items-center justify-between w-full bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition"
                        >
                            <span>Manage My Rentals</span>
                            <span>→</span>
                        </Link>
                        <Link
                            href="/rentals"
                            class="flex items-center justify-between w-full bg-purple-600 hover:bg-purple-700 text-white px-6 py-3 rounded-lg font-semibold transition"
                        >
                            <span>Browse All Listings</span>
                            <span>→</span>
                        </Link>
                        <Link
                            href="/profile"
                            class="flex items-center justify-between w-full border border-gray-500 hover:bg-white/5 text-gray-300 px-6 py-3 rounded-lg font-semibold transition"
                        >
                            <span>Edit Profile</span>
                            <span>→</span>
                        </Link>
                    </div>
                </div>
            </div>

            <!-- Getting Started -->
            <div class="bg-white/10 backdrop-blur border border-white/20 rounded-xl p-8">
                <h2 class="text-2xl font-bold text-white mb-6">📚 Getting Started</h2>
                <div class="grid md:grid-cols-3 gap-4">
                    <div class="bg-gradient-to-br from-indigo-600/30 to-indigo-900/20 border border-indigo-500/30 rounded-lg p-4">
                        <h3 class="text-indigo-300 font-semibold mb-2">1. Post Your First Rental</h3>
                        <p class="text-gray-400 text-sm">Share your dorm or apartment with other students.</p>
                    </div>
                    <div class="bg-gradient-to-br from-blue-600/30 to-blue-900/20 border border-blue-500/30 rounded-lg p-4">
                        <h3 class="text-blue-300 font-semibold mb-2">2. Manage Listings</h3>
                        <p class="text-gray-400 text-sm">Edit, update, or remove your rental properties anytime.</p>
                    </div>
                    <div class="bg-gradient-to-br from-purple-600/30 to-purple-900/20 border border-purple-500/30 rounded-lg p-4">
                        <h3 class="text-purple-300 font-semibold mb-2">3. Connect with Students</h3>
                        <p class="text-gray-400 text-sm">Help students find the perfect housing near campus.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { usePage, Link } from '@inertiajs/vue3'

const page = usePage()
const user = page.props.auth.user
const csrf_token = page.props.csrf_token
</script>

<style scoped>
/* Gradient background animation */
</style>
