<script setup>
import { Head, Link } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'

defineProps({
    donations: {
        type: Array,
        required: true
    },
    summary: {
        type: Object,
        required: true
    },
    filters: {
        type: Object,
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

const getStatusColor = (status) => {
    const colors = {
        'completed': 'from-green-100 to-green-200 text-green-800 border-green-300',
        'pending': 'from-yellow-100 to-yellow-200 text-yellow-800 border-yellow-300',
        'failed': 'from-red-100 to-red-200 text-red-800 border-red-300'
    }
    return colors[status] || 'from-gray-100 to-gray-200 text-gray-800 border-gray-300'
}
</script>

<template>
    <Head>
        <title>Donation Summary Report - DonationMS</title>
        <meta name="description" content="Detailed donation summary report with filtering and analytics." />
    </Head>

    <AppLayout>
        <div>
            <!-- Page Header -->
            <div class="mb-8">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-3">
                        <div class="w-1 h-8 bg-gradient-to-b from-blue-500 to-blue-600 rounded-full"></div>
                        <h1 class="text-3xl font-bold text-black">Donation Summary Report</h1>
                    </div>
                    <Link :href="route('reports.index')" class="text-blue-600 hover:text-blue-700 text-sm font-medium">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                        Back to Reports
                    </Link>
                </div>
                <p class="text-gray-700 text-sm mt-2 font-medium ml-4">Comprehensive analysis of all donation transactions</p>
            </div>

            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-5 gap-5 mb-8">
                <div class="bg-gradient-to-br from-white to-gray-50 border border-gray-200 rounded-2xl p-6 shadow-lg">
                    <div class="text-center">
                        <p class="text-xs text-gray-600 uppercase tracking-wider mb-2 font-semibold">Total Amount</p>
                        <p class="text-2xl font-bold text-blue-600">{{ formatCurrency(summary.total_amount) }}</p>
                    </div>
                </div>
                <div class="bg-gradient-to-br from-white to-gray-50 border border-gray-200 rounded-2xl p-6 shadow-lg">
                    <div class="text-center">
                        <p class="text-xs text-gray-600 uppercase tracking-wider mb-2 font-semibold">Total Count</p>
                        <p class="text-2xl font-bold text-green-600">{{ summary.total_count.toLocaleString() }}</p>
                    </div>
                </div>
                <div class="bg-gradient-to-br from-white to-gray-50 border border-gray-200 rounded-2xl p-6 shadow-lg">
                    <div class="text-center">
                        <p class="text-xs text-gray-600 uppercase tracking-wider mb-2 font-semibold">Average</p>
                        <p class="text-2xl font-bold text-purple-600">{{ formatCurrency(summary.average_amount) }}</p>
                    </div>
                </div>
                <div class="bg-gradient-to-br from-white to-gray-50 border border-gray-200 rounded-2xl p-6 shadow-lg">
                    <div class="text-center">
                        <p class="text-xs text-gray-600 uppercase tracking-wider mb-2 font-semibold">Largest</p>
                        <p class="text-2xl font-bold text-orange-600">{{ formatCurrency(summary.largest_donation) }}</p>
                    </div>
                </div>
                <div class="bg-gradient-to-br from-white to-gray-50 border border-gray-200 rounded-2xl p-6 shadow-lg">
                    <div class="text-center">
                        <p class="text-xs text-gray-600 uppercase tracking-wider mb-2 font-semibold">Smallest</p>
                        <p class="text-2xl font-bold text-red-600">{{ formatCurrency(summary.smallest_donation) }}</p>
                    </div>
                </div>
            </div>

            <!-- Date Filters -->
            <div class="bg-gradient-to-br from-white to-gray-50 border border-gray-200 rounded-2xl p-6 shadow-lg mb-8">
                <div class="flex items-center gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Start Date</label>
                        <input type="date" :value="filters.start_date" 
                            class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">End Date</label>
                        <input type="date" :value="filters.end_date" 
                            class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <button class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors self-end">
                        Apply Filters
                    </button>
                </div>
            </div>

            <!-- Donations Table -->
            <div class="bg-gradient-to-br from-white to-gray-50 border border-gray-200 rounded-2xl shadow-lg overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-blue-50 to-indigo-50 border-b border-gray-200">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center shadow-md">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h2 class="text-sm font-bold text-black uppercase tracking-wider">Donation Details</h2>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="text-left text-gray-600 text-xs uppercase tracking-wider border-b border-gray-200 font-semibold bg-gradient-to-r from-gray-50 to-white">
                                <th class="px-6 py-3">Date</th>
                                <th class="px-6 py-3">Donor</th>
                                <th class="px-6 py-3">Campaign</th>
                                <th class="px-6 py-3">Amount</th>
                                <th class="px-6 py-3">Payment Method</th>
                                <th class="px-6 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-if="donations.length === 0">
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center">
                                        <div class="w-16 h-16 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center mb-4 shadow-inner">
                                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </div>
                                        <p class="text-sm text-gray-800 font-semibold mb-1">No donations found</p>
                                        <p class="text-xs text-gray-600">Try adjusting your date filters</p>
                                    </div>
                                </td>
                            </tr>
                            <tr v-for="donation in donations" :key="donation.id"
                                class="border-b border-gray-100 hover:bg-gradient-to-r hover:from-blue-50 hover:to-transparent transition-all duration-200">
                                <td class="px-6 py-4">
                                    <span class="text-gray-700 font-medium">{{ formatDate(donation.donated_at) }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <div>
                                        <p class="text-black font-medium">{{ donation.donor?.name || 'Unknown' }}</p>
                                        <p class="text-xs text-gray-600">{{ donation.donor?.email || '' }}</p>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-gray-700">{{ donation.campaign?.name || 'No Campaign' }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-green-700 font-bold">{{ formatCurrency(donation.amount) }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-gray-700">{{ donation.payment_method || 'N/A' }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1.5 rounded-full text-xs font-bold shadow-sm" :class="getStatusColor(donation.status)">
                                        {{ donation.status?.toUpperCase() || 'UNKNOWN' }}
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
