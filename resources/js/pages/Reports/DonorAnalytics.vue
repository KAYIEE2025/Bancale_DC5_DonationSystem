<script setup>
import { Head, Link } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'

defineProps({
    stats: {
        type: Object,
        required: true
    },
    new_donors_per_month: {
        type: Array,
        required: true
    },
    donor_retention: {
        type: Object,
        required: true
    },
    top_donors: {
        type: Array,
        required: true
    },
    geographic_distribution: {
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

const formatMonth = (monthString) => {
    if (!monthString) return 'N/A'
    const date = new Date(monthString + '-01')
    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short'
    })
}
</script>

<template>
    <Head>
        <title>Donor Analytics Report - DonationMS</title>
        <meta name="description" content="Detailed donor analytics and behavior insights." />
    </Head>

    <AppLayout>
        <div>
            <!-- Page Header -->
            <div class="mb-8">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-3">
                        <div class="w-1 h-8 bg-gradient-to-b from-green-500 to-green-600 rounded-full"></div>
                        <h1 class="text-3xl font-bold text-black">Donor Analytics Report</h1>
                    </div>
                    <Link :href="route('reports.index')" class="text-green-600 hover:text-green-700 text-sm font-medium">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                        Back to Reports
                    </Link>
                </div>
                <p class="text-gray-700 text-sm mt-2 font-medium ml-4">Comprehensive insights into donor behavior and engagement patterns</p>
            </div>

            <!-- Donor Statistics -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">
                <div class="bg-gradient-to-br from-white to-gray-50 border border-gray-200 rounded-2xl p-6 shadow-lg">
                    <div class="text-center">
                        <p class="text-xs text-gray-600 uppercase tracking-wider mb-2 font-semibold">Total Donors</p>
                        <p class="text-2xl font-bold text-blue-600">{{ stats.total_donors.toLocaleString() }}</p>
                    </div>
                </div>
                <div class="bg-gradient-to-br from-white to-gray-50 border border-gray-200 rounded-2xl p-6 shadow-lg">
                    <div class="text-center">
                        <p class="text-xs text-gray-600 uppercase tracking-wider mb-2 font-semibold">Active Donors</p>
                        <p class="text-2xl font-bold text-green-600">{{ stats.active_donors.toLocaleString() }}</p>
                    </div>
                </div>
                <div class="bg-gradient-to-br from-white to-gray-50 border border-gray-200 rounded-2xl p-6 shadow-lg">
                    <div class="text-center">
                        <p class="text-xs text-gray-600 uppercase tracking-wider mb-2 font-semibold">Retention Rate</p>
                        <p class="text-2xl font-bold text-purple-600">{{ stats.retention_rate }}%</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- New Donors Trend -->
                <div class="bg-gradient-to-br from-white to-gray-50 border border-gray-200 rounded-2xl shadow-lg overflow-hidden">
                    <div class="px-6 py-4 bg-gradient-to-r from-green-50 to-emerald-50 border-b border-gray-200">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-gradient-to-br from-green-500 to-green-600 rounded-lg flex items-center justify-center shadow-md">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                </svg>
                            </div>
                            <h2 class="text-sm font-bold text-black uppercase tracking-wider">New Donors Trend</h2>
                        </div>
                    </div>
                    <div class="p-6">
                        <div v-if="new_donors_per_month.length === 0" class="text-center py-8">
                            <p class="text-gray-500">No data available</p>
                        </div>
                        <div v-else class="space-y-3">
                            <div v-for="month in new_donors_per_month" :key="month.month" 
                                class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <span class="text-sm font-medium text-black">{{ formatMonth(month.month) }}</span>
                                <div class="flex items-center gap-2">
                                    <div class="w-24 bg-gray-200 rounded-full h-2">
                                        <div class="bg-gradient-to-r from-green-500 to-green-600 h-2 rounded-full" 
                                            :style="`width: ${(month.count / Math.max(...new_donors_per_month.map(m => m.count))) * 100}%`"></div>
                                    </div>
                                    <span class="text-sm font-bold text-green-600 w-8 text-right">{{ month.count }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Donor Retention -->
                <div class="bg-gradient-to-br from-white to-gray-50 border border-gray-200 rounded-2xl shadow-lg overflow-hidden">
                    <div class="px-6 py-4 bg-gradient-to-r from-blue-50 to-indigo-50 border-b border-gray-200">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center shadow-md">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <h2 class="text-sm font-bold text-black uppercase tracking-wider">Donor Retention</h2>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            <div class="flex items-center justify-between p-4 bg-green-50 rounded-lg">
                                <div>
                                    <p class="text-sm font-medium text-black">Returning Donors</p>
                                    <p class="text-xs text-gray-600">Donors with multiple donations</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-2xl font-bold text-green-600">{{ donor_retention.returning.toLocaleString() }}</p>
                                    <p class="text-xs text-gray-500">{{ Math.round((donor_retention.returning / (donor_retention.returning + donor_retention.one_time)) * 100) }}%</p>
                                </div>
                            </div>
                            <div class="flex items-center justify-between p-4 bg-yellow-50 rounded-lg">
                                <div>
                                    <p class="text-sm font-medium text-black">One-time Donors</p>
                                    <p class="text-xs text-gray-600">Donors with single donation</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-2xl font-bold text-yellow-600">{{ donor_retention.one_time.toLocaleString() }}</p>
                                    <p class="text-xs text-gray-500">{{ Math.round((donor_retention.one_time / (donor_retention.returning + donor_retention.one_time)) * 100) }}%</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Top Donors -->
            <div class="bg-gradient-to-br from-white to-gray-50 border border-gray-200 rounded-2xl shadow-lg overflow-hidden mb-6">
                <div class="px-6 py-4 bg-gradient-to-r from-yellow-50 to-orange-50 border-b border-gray-200">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-lg flex items-center justify-center shadow-md">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                        </div>
                        <h2 class="text-sm font-bold text-black uppercase tracking-wider">Top Donors by Total Amount</h2>
                    </div>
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

            <!-- Geographic Distribution -->
            <div class="bg-gradient-to-br from-white to-gray-50 border border-gray-200 rounded-2xl shadow-lg overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-purple-50 to-pink-50 border-b border-gray-200">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg flex items-center justify-center shadow-md">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        <h2 class="text-sm font-bold text-black uppercase tracking-wider">Geographic Distribution</h2>
                    </div>
                </div>
                <div class="p-6">
                    <div v-if="geographic_distribution.length === 0" class="text-center py-8">
                        <p class="text-gray-500">No geographic data available</p>
                    </div>
                    <div v-else class="space-y-3">
                        <div v-for="location in geographic_distribution" :key="location.location" 
                            class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-gradient-to-br from-purple-400 to-purple-600 rounded-full flex items-center justify-center text-white text-xs font-bold">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    </svg>
                                </div>
                                <span class="text-sm font-medium text-black">{{ location.location }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="w-24 bg-gray-200 rounded-full h-2">
                                    <div class="bg-gradient-to-r from-purple-500 to-purple-600 h-2 rounded-full" 
                                        :style="`width: ${(location.count / Math.max(...geographic_distribution.map(l => l.count))) * 100}%`"></div>
                                </div>
                                <span class="text-sm font-bold text-purple-600 w-8 text-right">{{ location.count }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
