<script setup>
import { Head, Link, router } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'

const props = defineProps({
    campaigns: Object,
})

const destroy = (id) => {
    if (confirm('Are you sure you want to delete this campaign?')) {
        router.delete(`/campaigns/${id}`)
    }
}
</script>

<template>
    <Head>
        <title>Campaigns - DonationMS</title>
        <meta name="description" content="Manage all donation campaigns." />
        <meta name="keywords" content="campaigns, manage, list" />
    </Head>

    <AppLayout>
        <div>
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold text-gray-800">Campaigns</h1>
                <Link href="/campaigns/create"
                    class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 text-sm">
                    + Add Campaign
                </Link>
            </div>

            <div class="bg-white rounded-xl shadow overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-500 text-left">
                        <tr>
                            <th class="px-4 py-3">Name</th>
                            <th class="px-4 py-3">Goal</th>
                            <th class="px-4 py-3">Raised</th>
                            <th class="px-4 py-3">Donations</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">End Date</th>
                            <th class="px-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="campaign in campaigns.data" :key="campaign.id"
                            class="border-t hover:bg-gray-50">
                            <td class="px-4 py-3 font-medium text-gray-800">{{ campaign.name }}</td>
                            <td class="px-4 py-3 text-gray-700">₱{{ Number(campaign.goal_amount).toLocaleString() }}</td>
                            <td class="px-4 py-3 text-green-700 font-semibold">
                                ₱{{ Number(campaign.donations_sum_amount ?? 0).toLocaleString() }}
                            </td>
                            <td class="px-4 py-3 text-gray-700">{{ campaign.donations_count }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 rounded-full text-xs"
                                    :class="campaign.status === 'active' ? 'bg-green-100 text-green-700' : campaign.status === 'completed' ? 'bg-blue-100 text-blue-700' : 'bg-red-100 text-red-700'">
                                    {{ campaign.status }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-gray-700">{{ campaign.end_date ?? '—' }}</td>
                            <td class="px-4 py-3 flex gap-2">
                                <Link :href="`/campaigns/${campaign.id}`"
                                    class="text-blue-600 hover:underline">View</Link>
                                <Link :href="`/campaigns/${campaign.id}/edit`"
                                    class="text-yellow-600 hover:underline">Edit</Link>
                                <button @click="destroy(campaign.id)"
                                    class="text-red-600 hover:underline">Delete</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-4 flex gap-2">
                <Link v-for="link in campaigns.links" :key="link.label"
                    :href="link.url ?? '#'"
                    class="px-3 py-1 rounded text-sm border"
                    :class="link.active ? 'bg-green-600 text-white' : 'bg-white text-gray-600 hover:bg-gray-50'"
                    v-html="link.label" />
            </div>
        </div>
    </AppLayout>
</template>
