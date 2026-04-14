<script setup>
import { Head, Link } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'

defineProps({
    campaigns: {
        type: Array,
        required: true
    },
    status_breakdown: {
        type: Array,
        required: true
    },
    goal_achievement: {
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

const getStatusColor = (status) => {
    const colors = {
        'active': 'from-green-100 to-green-200 text-green-800 border-green-300',
        'completed': 'from-blue-100 to-blue-200 text-blue-800 border-blue-300',
        'pending': 'from-yellow-100 to-yellow-200 text-yellow-800 border-yellow-300',
        'cancelled': 'from-red-100 to-red-200 text-red-800 border-red-300'
    }
    return colors[status] || 'from-gray-100 to-gray-200 text-gray-800 border-gray-300'
}

const getProgressColor = (percentage) => {
    if (percentage >= 100) return 'from-green-500 to-green-600'
    if (percentage >= 75) return 'from-blue-500 to-blue-600'
    if (percentage >= 50) return 'from-yellow-500 to-yellow-600'
    return 'from-red-500 to-red-600'
}
</script>

<template>
    <Head>
        <title>Campaign Performance Report - DonationMS</title>
        <meta name="description" content="Detailed campaign performance metrics and goal achievement analysis." />
    </Head>

    <AppLayout>
        <div>
            <!-- Page Header -->
            <div class="mb-8">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-3">
                        <div class="w-1 h-8 bg-gradient-to-b from-purple-500 to-purple-600 rounded-full"></div>
                        <h1 class="text-3xl font-bold text-black">Campaign Performance Report</h1>
                    </div>
                    <Link :href="route('reports.index')" class="text-purple-600 hover:text-purple-700 text-sm font-medium">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                        Back to Reports
                    </Link>
                </div>
                <p class="text-gray-700 text-sm mt-2 font-medium ml-4">Comprehensive analysis of campaign effectiveness and goal achievement</p>
            </div>

            <!-- Status Overview -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-5 mb-8">
                <div v-for="status in status_breakdown" :key="status.status" class="bg-gradient-to-br from-white to-gray-50 border border-gray-200 rounded-2xl p-6 shadow-lg">
                    <div class="text-center">
                        <p class="text-xs text-gray-600 uppercase tracking-wider mb-2 font-semibold">{{ status.status }}</p>
                        <p class="text-2xl font-bold" :class="status.status === 'active' ? 'text-green-600' : status.status === 'completed' ? 'text-blue-600' : 'text-gray-600'">{{ status.count }}</p>
                    </div>
                </div>
            </div>

            <!-- Campaign Performance Table -->
            <div class="bg-gradient-to-br from-white to-gray-50 border border-gray-200 rounded-2xl shadow-lg overflow-hidden mb-8">
                <div class="px-6 py-4 bg-gradient-to-r from-purple-50 to-pink-50 border-b border-gray-200">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg flex items-center justify-center shadow-md">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        <h2 class="text-sm font-bold text-black uppercase tracking-wider">Campaign Performance Details</h2>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="text-left text-gray-600 text-xs uppercase tracking-wider border-b border-gray-200 font-semibold bg-gradient-to-r from-gray-50 to-white">
                                <th class="px-6 py-3">Campaign</th>
                                <th class="px-6 py-3">Goal</th>
                                <th class="px-6 py-3">Raised</th>
                                <th class="px-6 py-3">Progress</th>
                                <th class="px-6 py-3">Donations</th>
                                <th class="px-6 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-if="campaigns.length === 0">
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center">
                                        <div class="w-16 h-16 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center mb-4 shadow-inner">
                                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </div>
                                        <p class="text-sm text-gray-800 font-semibold mb-1">No campaigns found</p>
                                        <p class="text-xs text-gray-600">Start by creating your first campaign</p>
                                    </div>
                                </td>
                            </tr>
                            <tr v-for="campaign in campaigns" :key="campaign.id"
                                class="border-b border-gray-100 hover:bg-gradient-to-r hover:from-purple-50 hover:to-transparent transition-all duration-200">
                                <td class="px-6 py-4">
                                    <div>
                                        <p class="text-black font-medium">{{ campaign.name }}</p>
                                        <p class="text-xs text-gray-600 mt-1">{{ campaign.description?.substring(0, 50) }}...</p>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-gray-700 font-medium">{{ formatCurrency(campaign.goal_amount) }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-green-700 font-bold">{{ formatCurrency(campaign.donations_sum_amount || 0) }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="w-full">
                                        <div class="flex items-center justify-between mb-1">
                                            <span class="text-xs text-gray-600 font-medium">
                                                {{ Math.round(((campaign.donations_sum_amount || 0) / campaign.goal_amount) * 100) }}%
                                            </span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div class="bg-gradient-to-r h-2 rounded-full transition-all duration-300" :class="getProgressColor(((campaign.donations_sum_amount || 0) / campaign.goal_amount) * 100)" :style="`width: ${Math.min(((campaign.donations_sum_amount || 0) / campaign.goal_amount) * 100, 100)}%`"></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-blue-700 font-medium">{{ campaign.donations_count || 0 }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1.5 rounded-full text-xs font-bold shadow-sm" :class="getStatusColor(campaign.status)">
                                        <span class="inline-block w-1.5 h-1.5 rounded-full mr-1.5" :class="campaign.status === 'active' ? 'bg-green-500' : campaign.status === 'completed' ? 'bg-blue-500' : 'bg-gray-500'"></span>
                                        {{ campaign.status }}
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Goal Achievement Overview -->
            <div class="bg-gradient-to-br from-white to-gray-50 border border-gray-200 rounded-2xl shadow-lg overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-orange-50 to-yellow-50 border-b border-gray-200">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-gradient-to-br from-orange-500 to-orange-600 rounded-lg flex items-center justify-center shadow-md">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h2 class="text-sm font-bold text-black uppercase tracking-wider">Goal Achievement Summary</h2>
                    </div>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <div v-for="campaign in goal_achievement" :key="campaign.name" class="p-4 bg-gray-50 rounded-lg border border-gray-200">
                            <div class="flex items-center justify-between mb-3">
                                <h3 class="text-sm font-medium text-black truncate">{{ campaign.name }}</h3>
                                <span class="px-2 py-1 rounded-full text-xs font-medium" :class="getStatusColor(campaign.status)">
                                    {{ campaign.status }}
                                </span>
                            </div>
                            <div class="space-y-2">
                                <div class="flex justify-between text-xs">
                                    <span class="text-gray-600">Goal:</span>
                                    <span class="font-medium">{{ formatCurrency(campaign.goal) }}</span>
                                </div>
                                <div class="flex justify-between text-xs">
                                    <span class="text-gray-600">Raised:</span>
                                    <span class="font-medium text-green-600">{{ formatCurrency(campaign.raised) }}</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-gradient-to-r h-2 rounded-full transition-all duration-300" :class="getProgressColor(campaign.percentage)" :style="`width: ${Math.min(campaign.percentage, 100)}%`"></div>
                                </div>
                                <div class="text-center">
                                    <span class="text-xs font-bold" :class="campaign.percentage >= 100 ? 'text-green-600' : campaign.percentage >= 75 ? 'text-blue-600' : campaign.percentage >= 50 ? 'text-yellow-600' : 'text-red-600'">
                                        {{ Math.round(campaign.percentage) }}% Complete
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
