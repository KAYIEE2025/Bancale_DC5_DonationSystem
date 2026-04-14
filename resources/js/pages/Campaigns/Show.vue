<script setup>
import { Head, Link, router } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'

const props = defineProps({
    campaign: Object,
})

const destroy = () => {
    if (confirm('Are you sure you want to delete this campaign?')) {
        router.delete(`/campaigns/${props.campaign.id}`)
    }
}

const percentage = () => {
    const raised = props.campaign.donations?.reduce((sum, d) => sum + Number(d.amount), 0) ?? 0
    return Math.min(Math.round((raised / props.campaign.goal_amount) * 100), 100)
}

const totalRaised = () => {
    return props.campaign.donations?.reduce((sum, d) => sum + Number(d.amount), 0) ?? 0
}
</script>

<template>
    <Head>
        <title>{{ campaign.name }} - DonationMS</title>
        <meta name="description" content="View campaign details and donations." />
        <meta name="keywords" content="campaign details, donations" />
    </Head>

    <AppLayout>
        <div class="max-w-4xl mx-auto">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold text-gray-800">{{ campaign.name }}</h1>
                <div class="flex gap-2">
                    <Link :href="`/campaigns/${campaign.id}/edit`"
                        class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600 text-sm">
                        Edit
                    </Link>
                    <button @click="destroy"
                        class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 text-sm">
                        Delete
                    </button>
                </div>
            </div>

            <!-- Campaign Info -->
            <div class="bg-white rounded-xl shadow p-6 mb-6">
                <div class="grid grid-cols-2 gap-4 text-sm mb-4">
                    <div>
                        <p class="text-gray-500">Description</p>
                        <p class="font-medium">{{ campaign.description ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Status</p>
                        <span class="px-2 py-1 rounded-full text-xs"
                            :class="campaign.status === 'active' ? 'bg-green-100 text-green-700' : campaign.status === 'completed' ? 'bg-blue-100 text-blue-700' : 'bg-red-100 text-red-700'">
                            {{ campaign.status }}
                        </span>
                    </div>
                    <div>
                        <p class="text-gray-500">Start Date</p>
                        <p class="font-medium">{{ campaign.start_date ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">End Date</p>
                        <p class="font-medium">{{ campaign.end_date ?? '—' }}</p>
                    </div>
                </div>

                <!-- Progress Bar -->
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-gray-500">Progress</span>
                        <span class="font-semibold">₱{{ Number(totalRaised()).toLocaleString() }} / ₱{{ Number(campaign.goal_amount).toLocaleString() }}</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-3">
                        <div class="bg-green-500 h-3 rounded-full transition-all"
                            :style="`width: ${percentage()}%`"></div>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">{{ percentage() }}% of goal reached</p>
                </div>
            </div>

            <!-- Donations Table -->
            <div class="bg-white rounded-xl shadow p-6">
                <h2 class="text-lg font-bold text-gray-700 mb-4">Donations</h2>
                <table class="w-full text-sm">
                    <thead class="text-left text-gray-500 border-b">
                        <tr>
                            <th class="pb-2">Donor</th>
                            <th class="pb-2">Amount</th>
                            <th class="pb-2">Method</th>
                            <th class="pb-2">Date</th>
                            <th class="pb-2">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="donation in campaign.donations" :key="donation.id"
                            class="border-t hover:bg-gray-50">
                            <td class="py-2">{{ donation.donor?.name }}</td>
                            <td class="py-2 text-green-700 font-semibold">₱{{ Number(donation.amount).toLocaleString() }}</td>
                            <td class="py-2">{{ donation.payment_method }}</td>
                            <td class="py-2">{{ donation.donated_at }}</td>
                            <td class="py-2">
                                <span class="px-2 py-1 rounded-full text-xs"
                                    :class="donation.status === 'completed' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700'">
                                    {{ donation.status }}
                                </span>
                            </td>
                        </tr>
                        <tr v-if="campaign.donations.length === 0">
                            <td colspan="5" class="py-4 text-center text-gray-400">No donations yet.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                <Link href="/campaigns" class="text-sm text-gray-500 hover:underline">← Back to Campaigns</Link>
            </div>
        </div>
    </AppLayout>
</template>
