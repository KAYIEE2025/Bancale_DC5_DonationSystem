<script setup>
import { Link, usePage } from '@inertiajs/vue3'
import { computed, ref } from 'vue'

const page = usePage()
const user = computed(() => page.props.auth.user)
const mobileOpen = ref(false)
</script>

<template>
    <div class="min-h-screen bg-gray-50 text-gray-900">
        <!-- Sidebar -->
        <aside class="fixed top-0 left-0 h-full w-64 bg-gradient-to-b from-white to-gray-50 border-r border-gray-200 z-50 flex flex-col shadow-xl">
            <!-- Logo -->
            <div class="px-6 py-6 border-b border-gray-200 bg-gradient-to-r from-green-50 to-blue-50">
                <Link href="/dashboard" class="flex items-center gap-3 group">
                    <div class="w-10 h-10 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center text-white font-bold text-sm shadow-lg group-hover:shadow-xl transition-all duration-300 transform group-hover:scale-105">
                        D
                    </div>
                    <div>
                        <span class="font-bold text-gray-900 text-xl">DonationMS</span>
                        <p class="text-xs text-gray-600 font-medium">Management System</p>
                    </div>
                </Link>
            </div>

            <!-- Nav Links -->
            <nav class="flex-1 px-4 py-6 space-y-2">
                <Link href="/dashboard"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 group"
                    :class="$page.url.startsWith('/dashboard') ? 'bg-gradient-to-r from-green-500 to-green-600 text-white shadow-lg' : 'text-gray-700 hover:bg-gradient-to-r hover:from-gray-100 hover:to-gray-50 hover:text-gray-900 hover:shadow-md'">
                    <div class="w-5 h-5 flex items-center justify-center" :class="$page.url.startsWith('/dashboard') ? 'text-white' : 'text-gray-500'">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                    </div>
                    <span>Dashboard</span>
                    <div v-if="$page.url.startsWith('/dashboard')" class="ml-auto w-2 h-2 bg-white rounded-full animate-pulse"></div>
                </Link>
                <Link href="/donors"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 group"
                    :class="$page.url.startsWith('/donors') ? 'bg-gradient-to-r from-green-500 to-green-600 text-white shadow-lg' : 'text-gray-700 hover:bg-gradient-to-r hover:from-gray-100 hover:to-gray-50 hover:text-gray-900 hover:shadow-md'">
                    <div class="w-5 h-5 flex items-center justify-center" :class="$page.url.startsWith('/donors') ? 'text-white' : 'text-gray-500'">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <span>Donors</span>
                    <div v-if="$page.url.startsWith('/donors')" class="ml-auto w-2 h-2 bg-white rounded-full animate-pulse"></div>
                </Link>
                <Link href="/donations"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 group"
                    :class="$page.url.startsWith('/donations') ? 'bg-gradient-to-r from-green-500 to-green-600 text-white shadow-lg' : 'text-gray-700 hover:bg-gradient-to-r hover:from-gray-100 hover:to-gray-50 hover:text-gray-900 hover:shadow-md'">
                    <div class="w-5 h-5 flex items-center justify-center" :class="$page.url.startsWith('/donations') ? 'text-white' : 'text-gray-500'">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <span>Donations</span>
                    <div v-if="$page.url.startsWith('/donations')" class="ml-auto w-2 h-2 bg-white rounded-full animate-pulse"></div>
                </Link>
                <Link href="/campaigns"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 group"
                    :class="$page.url.startsWith('/campaigns') ? 'bg-gradient-to-r from-green-500 to-green-600 text-white shadow-lg' : 'text-gray-700 hover:bg-gradient-to-r hover:from-gray-100 hover:to-gray-50 hover:text-gray-900 hover:shadow-md'">
                    <div class="w-5 h-5 flex items-center justify-center" :class="$page.url.startsWith('/campaigns') ? 'text-white' : 'text-gray-500'">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                    </div>
                    <span>Campaigns</span>
                    <div v-if="$page.url.startsWith('/campaigns')" class="ml-auto w-2 h-2 bg-white rounded-full animate-pulse"></div>
                </Link>
                <Link href="/users"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 group"
                    :class="$page.url.startsWith('/users') ? 'bg-gradient-to-r from-green-500 to-green-600 text-white shadow-lg' : 'text-gray-700 hover:bg-gradient-to-r hover:from-gray-100 hover:to-gray-50 hover:text-gray-900 hover:shadow-md'">
                    <div class="w-5 h-5 flex items-center justify-center" :class="$page.url.startsWith('/users') ? 'text-white' : 'text-gray-500'">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </div>
                    <span>Users</span>
                    <div v-if="$page.url.startsWith('/users')" class="ml-auto w-2 h-2 bg-white rounded-full animate-pulse"></div>
                </Link>
                <Link href="/reports"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 group"
                    :class="$page.url.startsWith('/reports') ? 'bg-gradient-to-r from-green-500 to-green-600 text-white shadow-lg' : 'text-gray-700 hover:bg-gradient-to-r hover:from-gray-100 hover:to-gray-50 hover:text-gray-900 hover:shadow-md'">
                    <div class="w-5 h-5 flex items-center justify-center" :class="$page.url.startsWith('/reports') ? 'text-white' : 'text-gray-500'">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v1a1 1 0 001 1h4a1 1 0 001-1v-1m3-2V8a2 2 0 00-2-2H8a2 2 0 00-2 2v7m3-2h6"></path>
                        </svg>
                    </div>
                    <span>Reports</span>
                    <div v-if="$page.url.startsWith('/reports')" class="ml-auto w-2 h-2 bg-white rounded-full animate-pulse"></div>
                </Link>
            </nav>

            <!-- User Info -->
            <div class="px-4 py-4 border-t border-gray-200 bg-gradient-to-r from-gray-50 to-white">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-gradient-to-br from-green-500 to-green-600 rounded-full flex items-center justify-center text-white text-sm font-bold shadow-md">
                            {{ user.name.charAt(0).toUpperCase() }}
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-900">{{ user.name }}</p>
                            <p class="text-xs text-gray-600 font-medium">Administrator</p>
                        </div>
                    </div>
                    <Link href="/logout" method="post" as="button"
                        class="text-gray-600 hover:text-red-600 text-xs transition font-medium bg-red-50 px-3 py-2 rounded-lg hover:bg-red-100 flex items-center gap-2">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                        Logout
                    </Link>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="ml-64 flex flex-col min-h-screen">
            <!-- Top Bar -->
            <header class="bg-gradient-to-r from-white to-gray-50 border-b border-gray-200 px-8 py-4 flex items-center justify-between shadow-sm">
                <div v-if="$page.props.flash?.success"
                    class="bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 text-green-700 px-4 py-2 rounded-lg text-sm font-medium shadow-sm flex items-center gap-2">
                    <div class="w-4 h-4 bg-green-500 rounded-full flex items-center justify-center">
                        <svg class="w-2.5 h-2.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    {{ $page.props.flash.success }}
                </div>
                <div v-else class="flex items-center gap-2">
                    <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                    <span class="text-xs text-gray-600 font-medium">System Active</span>
                </div>
                <div class="flex items-center gap-3">
                    <p class="text-xs text-gray-700 font-medium bg-gray-100 px-3 py-1.5 rounded-full">
                        {{ new Date().toLocaleDateString('en-US', { weekday: 'short', month: 'short', day: 'numeric' }) }}
                    </p>
                    <div class="w-8 h-8 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center shadow-md">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 px-8 py-6 bg-gray-50">
                <slot />
            </main>
        </div>
    </div>
</template>