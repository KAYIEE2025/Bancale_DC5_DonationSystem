<script setup>
import { Head, Link } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'

defineProps({
    stats: {
        type: Object,
        required: true
    },
    recent_donations: {
        type: Array,
        required: true
    },
    monthly_trends: {
        type: Array,
        required: true
    },
    top_donors: {
        type: Array,
        required: true
    },
    campaign_performance: {
        type: Array,
        required: true
    },
    payment_methods: {
        type: Array,
        required: true
    }
})

const formatCurrency = (amount) => {
    return new Intl.NumberFormat('en-PH', {
        style: 'currency',
        currency: 'PHP'
    }).format(amount)
}

const formatDate = (dateString) => {
    if (!dateString) return 'N/A'
    const date = new Date(dateString)
    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    })
}
</script>

<template>
    <Head>
        <title>Reports - DonationMS</title>
        <meta name="description" content="Comprehensive reports and analytics dashboard." />
    </Head>

    <AppLayout>
        <div>
            <!-- Page Header -->
            <div class="mb-8">
                <div class="flex items-center gap-3">
                    <div class="w-1 h-8 bg-gradient-to-b from-blue-500 to-blue-600 rounded-full"></div>
                    <h1 class="text-3xl font-bold text-black">Reports & Analytics</h1>
                </div>
                <p class="text-gray-700 text-sm mt-2 font-medium ml-4">Comprehensive insights into your donation ecosystem</p>
            </div>

            <!-- Quick Stats -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-5 mb-8">
                <div class="bg-gradient-to-br from-white to-gray-50 border border-gray-200 rounded-2xl p-6 shadow-lg">
                    <div class="text-center">
                        <p class="text-xs text-gray-600 uppercase tracking-wider mb-2 font-semibold">Total Donations</p>
                        <p class="text-2xl font-bold text-blue-600">{{ formatCurrency(stats.total_donations) }}</p>
                    </div>
                </div>
                <div class="bg-gradient-to-br from-white to-gray-50 border border-gray-200 rounded-2xl p-6 shadow-lg">
                    <div class="text-center">
                        <p class="text-xs text-gray-600 uppercase tracking-wider mb-2 font-semibold">Total Donors</p>
                        <p class="text-2xl font-bold text-green-600">{{ stats.total_donors.toLocaleString() }}</p>
                    </div>
                </div>
                <div class="bg-gradient-to-br from-white to-gray-50 border border-gray-200 rounded-2xl p-6 shadow-lg">
                    <div class="text-center">
                        <p class="text-xs text-gray-600 uppercase tracking-wider mb-2 font-semibold">Campaigns</p>
                        <p class="text-2xl font-bold text-purple-600">{{ stats.total_campaigns.toLocaleString() }}</p>
                    </div>
                </div>
                <div class="bg-gradient-to-br from-white to-gray-50 border border-gray-200 rounded-2xl p-6 shadow-lg">
                    <div class="text-center">
                        <p class="text-xs text-gray-600 uppercase tracking-wider mb-2 font-semibold">Active Campaigns</p>
                        <p class="text-2xl font-bold text-orange-600">{{ stats.active_campaigns.toLocaleString() }}</p>
                    </div>
                </div>
            </div>

            <!-- Report Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                <!-- Donation Summary Card -->
                <Link :href="route('reports.donation-summary')" 
                    class="group bg-gradient-to-br from-blue-50 to-indigo-50 border border-blue-200 rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-md">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <svg class="w-5 h-5 text-blue-400 group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-black mb-2">Donation Summary</h3>
                    <p class="text-sm text-gray-600 mb-4">Detailed analysis of all donations with filtering options</p>
                    <div class="flex items-center text-blue-600 text-sm font-medium">
                        <span>View Report</span>
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </div>
                </Link>

                <!-- Donor Analytics Card -->
                <Link :href="route('reports.donor-analytics')" 
                    class="group bg-gradient-to-br from-green-50 to-emerald-50 border border-green-200 rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center shadow-md">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                        </div>
                        <svg class="w-5 h-5 text-green-400 group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-black mb-2">Donor Analytics</h3>
                    <p class="text-sm text-gray-600 mb-4">Insights into donor behavior and retention patterns</p>
                    <div class="flex items-center text-green-600 text-sm font-medium">
                        <span>View Report</span>
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </div>
                </Link>

                <!-- Campaign Performance Card -->
                <Link :href="route('reports.campaign-performance')" 
                    class="group bg-gradient-to-br from-purple-50 to-pink-50 border border-purple-200 rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center shadow-md">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        <svg class="w-5 h-5 text-purple-400 group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-black mb-2">Campaign Performance</h3>
                    <p class="text-sm text-gray-600 mb-4">Track goal achievement and campaign effectiveness</p>
                    <div class="flex items-center text-purple-600 text-sm font-medium">
                        <span>View Report</span>
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </div>
                </Link>
            </div>

            <!-- Recent Donations -->
            <div class="bg-gradient-to-br from-white to-gray-50 border border-gray-200 rounded-2xl shadow-lg overflow-hidden mb-6">
                <div class="px-6 py-4 bg-gradient-to-r from-gray-50 to-white border-b border-gray-200">
                    <h2 class="text-sm font-bold text-black uppercase tracking-wider">Recent Donations</h2>
                </div>
                <div class="p-6">
                    <div v-if="recent_donations.length === 0" class="text-center py-8">
                        <p class="text-gray-500">No recent donations found</p>
                    </div>
                    <div v-else class="space-y-3">
                        <div v-for="donation in recent_donations" :key="donation.id" 
                            class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center text-white text-sm font-bold">
                                    {{ donation.donor?.name?.charAt(0) || '?' }}
                                </div>
                                <div>
                                    <p class="font-medium text-black">{{ donation.donor?.name || 'Unknown' }}</p>
                                    <p class="text-xs text-gray-600">{{ donation.campaign?.name || 'No Campaign' }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="font-bold text-green-600">{{ formatCurrency(donation.amount) }}</p>
                                <p class="text-xs text-gray-500">{{ formatDate(donation.donated_at) }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Top Donors -->
            <div class="bg-gradient-to-br from-white to-gray-50 border border-gray-200 rounded-2xl shadow-lg overflow-hidden mb-6">
                <div class="px-6 py-4 bg-gradient-to-r from-yellow-50 to-orange-50 border-b border-gray-200">
                    <h2 class="text-sm font-bold text-black uppercase tracking-wider">Top Donors</h2>
                </div>
                <div class="p-6">
                    <div v-if="top_donors.length === 0" class="text-center py-8">
                        <p class="text-gray-500">No donors found</p>
                    </div>
                    <div v-else class="space-y-3">
                        <div v-for="(donor, index) in top_donors" :key="donor.id" 
                            class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-gradient-to-br from-yellow-400 to-yellow-600 rounded-full flex items-center justify-center text-white text-xs font-bold">
                                    {{ index + 1 }}
                                </div>
                                <div>
                                    <p class="font-medium text-black">{{ donor.name }}</p>
                                    <p class="text-xs text-gray-600">{{ donor.email }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="font-bold text-green-600">{{ formatCurrency(donor.donations_sum_amount || 0) }}</p>
                                <p class="text-xs text-gray-500">{{ donor.donations_count || 0 }} donations</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
