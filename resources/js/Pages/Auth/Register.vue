<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <div class="min-h-screen bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 flex items-center justify-center p-4">
        <Head title="Register" />

        <div class="w-full max-w-md">
            <!-- Logo Section -->
            <div class="text-center mb-8">
                <div class="flex items-center justify-center gap-2 font-extrabold text-3xl text-indigo-400 mb-6">
                    <span class="bg-indigo-600 text-white rounded-lg px-3 py-2">DN</span>
                    <span>DormNest</span>
                </div>
                <h1 class="text-4xl font-extrabold text-white mb-2">Create Account</h1>
                <p class="text-gray-400">Join our student housing community</p>
            </div>

            <!-- Register Form -->
            <form @submit.prevent="submit" class="bg-white/10 backdrop-blur border border-white/20 rounded-2xl p-8 space-y-5">
                <!-- Name Field -->
                <div>
                    <label for="name" class="block text-sm font-semibold text-white mb-2">
                        Full Name
                    </label>
                    <input
                        id="name"
                        type="text"
                        v-model="form.name"
                        required
                        autofocus
                        autocomplete="name"
                        class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition"
                        placeholder="John Doe"
                    />
                    <div v-if="form.errors.name" class="mt-2 text-sm text-red-400">
                        {{ form.errors.name }}
                    </div>
                </div>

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
                        autocomplete="new-password"
                        class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition"
                        placeholder="Create a strong password"
                    />
                    <div v-if="form.errors.password" class="mt-2 text-sm text-red-400">
                        {{ form.errors.password }}
                    </div>
                </div>

                <!-- Confirm Password Field -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-white mb-2">
                        Confirm Password
                    </label>
                    <input
                        id="password_confirmation"
                        type="password"
                        v-model="form.password_confirmation"
                        required
                        autocomplete="new-password"
                        class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition"
                        placeholder="Confirm your password"
                    />
                    <div v-if="form.errors.password_confirmation" class="mt-2 text-sm text-red-400">
                        {{ form.errors.password_confirmation }}
                    </div>
                </div>

                <!-- Register Button -->
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 disabled:bg-indigo-600/50 text-white font-semibold py-3 px-4 rounded-lg transition flex items-center justify-center gap-2"
                >
                    <span v-if="!form.processing">Create Account</span>
                    <span v-else>Creating account...</span>
                </button>

                <!-- Privacy Notice -->
                <p class="text-xs text-gray-500 text-center">
                    By signing up, you agree to our Terms of Service and Privacy Policy
                </p>
            </form>

            <!-- Login Link -->
            <div class="mt-6 text-center">
                <p class="text-gray-400">
                    Already have an account?
                    <Link
                        :href="route('login')"
                        class="text-indigo-400 hover:text-indigo-300 font-semibold transition"
                    >
                        Sign in here
                    </Link>
                </p>
            </div>

            <!-- Features -->
            <div class="mt-8 grid grid-cols-3 gap-4">
                <div class="text-center">
                    <div class="text-2xl mb-2">🏠</div>
                    <p class="text-xs text-gray-400">List Rentals</p>
                </div>
                <div class="text-center">
                    <div class="text-2xl mb-2">🎓</div>
                    <p class="text-xs text-gray-400">For Students</p>
                </div>
                <div class="text-center">
                    <div class="text-2xl mb-2">⚡</div>
                    <p class="text-xs text-gray-400">Quick Setup</p>
                </div>
            </div>
        </div>
    </div>
</template>
