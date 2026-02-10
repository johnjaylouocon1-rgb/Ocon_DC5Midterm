<template>
    <div class="min-h-screen bg-gradient-to-b from-gray-900 via-gray-800 to-gray-900 relative overflow-hidden">
        <!-- Background Image with Overlay -->
        <div 
            class="absolute inset-0 z-0"
            style="background: linear-gradient(135deg, rgba(79, 70, 229, 0.2) 0%, rgba(99, 102, 241, 0.1) 50%, rgba(139, 92, 246, 0.2) 100%), url('data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 1200 800%22><defs><pattern id=%22dots%22 x=%220%22 y=%220%22 width=%22100%22 height=%220%22 patternUnits=%22userSpaceOnUse%22><circle cx=%2250%22 cy=%2250%22 r=%222%22 fill=%22rgba(255,255,255,0.1)%22/></pattern><pattern id=%22grid%22 x=%220%22 y=%220%22 width=%22200%22 height=%22200%22 patternUnits=%22userSpaceOnUse%22><path d=%22M 200 0 L 0 0 0 200%22 fill=%22none%22 stroke=%22rgba(79,70,229,0.1)%22 stroke-width=%221%22/></pattern></defs><rect width=%221200%22 height=%22800%22 fill=%22url(%23dots)%22/><rect width=%221200%22 height=%22800%22 fill=%22url(%23grid)%22/></svg>'), linear-gradient(to bottom, rgba(15, 23, 42, 0.7), rgba(15, 23, 42, 0.8)); background-attachment: fixed; background-size: cover, auto, cover; background-position: center, center, center;"
        ></div>

        <!-- Content Wrapper -->
        <div class="relative z-10">
            <!-- Navigation -->
            <nav class="max-w-7xl mx-auto px-8 py-6 flex justify-between items-center">
                <div class="flex items-center gap-2 font-extrabold text-2xl text-indigo-400">
                    <span class="bg-indigo-600 text-white rounded-lg px-3 py-2">DN</span>
                    <span>DormNest</span>
                </div>
                <div class="flex gap-4">
                    <Link href="/login" class="text-gray-400 hover:text-white transition font-semibold">
                        Login
                    </Link>
                    <Link href="/register" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg font-semibold transition">
                        Get Started
                    </Link>
                </div>
            </nav>

            <!-- Hero Section -->
            <header class="max-w-7xl mx-auto px-8 py-20 text-center">
                <h1 class="text-6xl font-extrabold text-white mb-6 leading-tight drop-shadow-lg">
                    Student Housing,<br/>
                    <span class="bg-gradient-to-r from-indigo-400 to-purple-400 bg-clip-text text-transparent">
                        Simplified
                    </span>
                </h1>
                
                <p class="max-w-2xl mx-auto text-xl text-gray-300 mb-10 leading-relaxed drop-shadow">
                    Find verified dorms and apartments near your campus. Posted by real students, 
                    managed easily, and optimized for your needs.
                </p>

                <div class="flex justify-center gap-4 mb-16">
                    <Link 
                        href="/register" 
                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-4 rounded-lg font-semibold text-lg transition flex items-center gap-2 shadow-lg hover:shadow-indigo-500/50"
                    >
                        Get Started Free
                        <span>→</span>
                    </Link>
                    <Link 
                        href="/rentals" 
                        class="border border-gray-600 hover:border-gray-400 text-gray-300 hover:text-white px-8 py-4 rounded-lg font-semibold text-lg transition"
                    >
                        Browse Listings
                    </Link>
                </div>

                <!-- Hero Stats -->
                <div class="grid md:grid-cols-3 gap-8 max-w-3xl mx-auto">
                    <div class="bg-white/5 backdrop-blur border border-white/10 rounded-lg p-6">
                        <p class="text-3xl font-bold text-indigo-400">100+</p>
                        <p class="text-gray-400">Student Listings</p>
                    </div>
                    <div class="bg-white/5 backdrop-blur border border-white/10 rounded-lg p-6">
                        <p class="text-3xl font-bold text-purple-400">50+</p>
                        <p class="text-gray-400">Active Users</p>
                    </div>
                    <div class="bg-white/5 backdrop-blur border border-white/10 rounded-lg p-6">
                        <p class="text-3xl font-bold text-pink-400">24/7</p>
                        <p class="text-gray-400">Support</p>
                    </div>
                </div>
            </header>

            <!-- Features Section -->
            <section class="max-w-7xl mx-auto px-8 py-20">
                <h2 class="text-4xl font-extrabold text-white text-center mb-16">
                    Why Choose DormNest?
                </h2>

                <div class="grid md:grid-cols-3 gap-8 mb-12">
                    <div class="bg-white/10 backdrop-blur border border-white/20 rounded-2xl p-8 hover:bg-white/15 transition">
                        <div class="text-5xl mb-4">✓</div>
                        <h3 class="text-xl font-bold text-white mb-3">Student Verified</h3>
                        <p class="text-gray-400">Only real students can post listings. Rest assured you're dealing with verified members.</p>
                    </div>

                    <div class="bg-white/10 backdrop-blur border border-white/20 rounded-2xl p-8 hover:bg-white/15 transition">
                        <div class="text-5xl mb-4">📍</div>
                        <h3 class="text-xl font-bold text-white mb-3">Near Campus</h3>
                        <p class="text-gray-400">Find housing optimized for your campus location. Walkable distances and commute times.</p>
                    </div>

                    <div class="bg-white/10 backdrop-blur border border-white/20 rounded-2xl p-8 hover:bg-white/15 transition">
                        <div class="text-5xl mb-4">⚡</div>
                        <h3 class="text-xl font-bold text-white mb-3">Easy Management</h3>
                        <p class="text-gray-400">Post, edit, and manage your rentals in minutes. Simple and intuitive interface.</p>
                    </div>
                </div>

                <div class="grid md:grid-cols-3 gap-8">
                    <div class="bg-white/10 backdrop-blur border border-white/20 rounded-2xl p-8 hover:bg-white/15 transition">
                        <div class="text-5xl mb-4">🏠</div>
                        <h3 class="text-xl font-bold text-white mb-3">Real Listings</h3>
                        <p class="text-gray-400">Authentic properties shared by students who actually live there.</p>
                    </div>

                    <div class="bg-white/10 backdrop-blur border border-white/20 rounded-2xl p-8 hover:bg-white/15 transition">
                        <div class="text-5xl mb-4">💬</div>
                        <h3 class="text-xl font-bold text-white mb-3">Direct Contact</h3>
                        <p class="text-gray-400">Connect directly with student landlords. No intermediaries or hidden fees.</p>
                    </div>

                    <div class="bg-white/10 backdrop-blur border border-white/20 rounded-2xl p-8 hover:bg-white/15 transition">
                        <div class="text-5xl mb-4">🔒</div>
                        <h3 class="text-xl font-bold text-white mb-3">Safe & Secure</h3>
                        <p class="text-gray-400">Your privacy is protected. All transactions are secure and verified.</p>
                    </div>
                </div>
            </section>

            <!-- CTA Section -->
            <section class="max-w-7xl mx-auto px-8 py-20 text-center">
                <div class="bg-gradient-to-r from-indigo-600/30 to-purple-600/30 border border-indigo-500/40 rounded-2xl p-12 backdrop-blur-sm">
                    <h2 class="text-4xl font-extrabold text-white mb-4">Ready to Find Your Perfect Home?</h2>
                    <p class="text-gray-300 text-lg mb-8">Join hundreds of students finding their ideal housing</p>
                    <div class="flex justify-center gap-4">
                        <Link 
                            href="/register" 
                            class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-3 rounded-lg font-semibold transition shadow-lg hover:shadow-indigo-500/50"
                        >
                            Sign Up Now
                        </Link>
                        <Link 
                            href="/rentals" 
                            class="bg-gray-700 hover:bg-gray-600 text-white px-8 py-3 rounded-lg font-semibold transition"
                        >
                            Browse Listings
                        </Link>
                    </div>
                </div>
            </section>

            <!-- Footer -->
            <footer class="border-t border-gray-700/50 mt-20">
                <div class="max-w-7xl mx-auto px-8 py-8 text-center text-gray-400">
                    <p>&copy; 2026 DormNest. Student Housing Made Simple.</p>
                </div>
            </footer>
        </div>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'
</script>
