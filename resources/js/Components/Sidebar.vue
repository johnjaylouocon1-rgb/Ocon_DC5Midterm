<template>
    <div class="w-64 bg-gray-800 text-white h-screen sticky top-0">
        <!-- Logo -->
        <div class="p-6 border-b border-gray-700">
            <div class="flex items-center gap-2 font-extrabold text-xl">
                <span class="bg-indigo-600 text-white rounded-lg px-2 py-1">DN</span>
                <span>DormNest</span>
            </div>
        </div>

        <!-- Navigation Menu -->
        <nav class="p-6 space-y-4">
            <Link
                href="/dashboard"
                class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-gray-700 transition"
            >
                <span class="text-xl">📊</span>
                <span>Dashboard</span>
            </Link>

            <Link
                href="/rentals"
                class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-gray-700 transition"
            >
                <span class="text-xl">🏠</span>
                <span>All Listings</span>
            </Link>

            <Link
                href="/my-rentals"
                class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-gray-700 transition"
            >
                <span class="text-xl">📋</span>
                <span>My Rentals</span>
            </Link>

            <Link
                href="/rentals/create"
                class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-gray-700 transition"
            >
                <span class="text-xl">➕</span>
                <span>Post Rental</span>
            </Link>

            <Link
                href="/profile"
                class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-gray-700 transition"
            >
                <span class="text-xl">👤</span>
                <span>Profile</span>
            </Link>
        </nav>

        <!-- Logout -->
        <div class="absolute bottom-0 left-0 right-0 p-6 border-t border-gray-700">
            <form method="POST" action="/logout" class="w-full">
                <input type="hidden" name="_token" :value="csrf_token" />
                <button
                    type="submit"
                    class="w-full flex items-center gap-3 px-4 py-2 rounded-lg bg-red-600/20 hover:bg-red-600/40 text-red-400 hover:text-red-300 transition"
                >
                    <span class="text-xl">🚪</span>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </div>
</template>

<script setup>
import { Link, usePage } from '@inertiajs/vue3'

const page = usePage()
const csrf_token = page.props.csrf_token
</script>
