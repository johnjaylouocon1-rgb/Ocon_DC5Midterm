<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <div class="min-h-screen bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 flex items-center justify-center p-4">
        <Head title="Log in" />

        <div class="w-full max-w-md">
            <!-- Logo Section -->
            <div class="text-center mb-8">
                <div class="flex items-center justify-center gap-2 font-extrabold text-3xl text-indigo-400 mb-6">
                    <span class="bg-indigo-600 text-white rounded-lg px-3 py-2">DN</span>
                    <span>DormNest</span>
                </div>
                <h1 class="text-4xl font-extrabold text-white mb-2">Welcome Back</h1>
                <p class="text-gray-400">Sign in to your account to continue</p>
            </div>

            <!-- Status Message -->
            <div v-if="status" class="mb-6 p-4 bg-green-500/20 border border-green-500/30 text-green-300 rounded-lg text-sm font-medium">
                ✓ {{ status }}
            </div>

            <!-- Login Form -->
            <form @submit.prevent="submit" class="bg-white/10 backdrop-blur border border-white/20 rounded-2xl p-8 space-y-6">
                <!-- Email Field -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-white mb-2">
                        Email Address
                    </label>
                    <input
                        id="email"
                        type="email"
                        v-model="form.email"
                        required
                        autofocus
                        autocomplete="username"
                        class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition"
                        placeholder="you@example.com"
                    />
                    <div v-if="form.errors.email" class="mt-2 text-sm text-red-400">
                        {{ form.errors.email }}
                    </div>
                </div>

                <!-- Password Field -->
                <div>
                    <label for="password" class="block text-sm font-semibold text-white mb-2">
                        Password
                    </label>
                    <input
                        id="password"
                        type="password"
                        v-model="form.password"
                        required
                        autocomplete="current-password"
                        class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition"
                        placeholder="Enter your password"
                    />
                    <div v-if="form.errors.password" class="mt-2 text-sm text-red-400">
                        {{ form.errors.password }}
                    </div>
                </div>

                <!-- Remember Me -->
                <div class="flex items-center">
                    <input
                        id="remember"
                        type="checkbox"
                        v-model="form.remember"
                        class="w-4 h-4 rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 cursor-pointer"
                    />
                    <label for="remember" class="ms-2 text-sm text-gray-400 cursor-pointer">
                        Remember me
                    </label>
                </div>

                <!-- Login Button -->
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 disabled:bg-indigo-600/50 text-white font-semibold py-3 px-4 rounded-lg transition flex items-center justify-center gap-2"
                >
                    <span v-if="!form.processing">Sign In</span>
                    <span v-else>Signing in...</span>
                </button>

                <!-- Forgot Password Link -->
                <div v-if="canResetPassword" class="text-center">
                    <Link
                        :href="route('password.request')"
                        class="text-sm text-indigo-400 hover:text-indigo-300 font-medium transition"
                    >
                        Forgot your password?
                    </Link>
                </div>
            </form>

            <!-- Register Link -->
            <div class="mt-6 text-center">
                <p class="text-gray-400">
                    Don't have an account?
                    <Link
                        href="/register"
                        class="text-indigo-400 hover:text-indigo-300 font-semibold transition"
                    >
                        Sign up here
                    </Link>
                </p>
            </div>

            <!-- Features -->
            <div class="mt-8 grid grid-cols-3 gap-4">
                <div class="text-center">
                    <div class="text-2xl mb-2">🏠</div>
                    <p class="text-xs text-gray-400">Easy Listings</p>
                </div>
                <div class="text-center">
                    <div class="text-2xl mb-2">🎓</div>
                    <p class="text-xs text-gray-400">Student Focused</p>
                </div>
                <div class="text-center">
                    <div class="text-2xl mb-2">✓</div>
                    <p class="text-xs text-gray-400">Verified Users</p>
                </div>
            </div>
        </div>
    </div>
</template>
