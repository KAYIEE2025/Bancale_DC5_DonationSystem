<script setup>
import { Head, Link, router } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'

const props = defineProps({
    donations: Object,
})

// Format date function
const formatDate = (dateString) => {
    if (!dateString) return 'N/A'
    const date = new Date(dateString)
    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    })
}

const destroy = (id) => {
    if (confirm('Are you sure you want to delete this donation?')) {
        router.delete(`/donations/${id}`)
    }
}
</script>

<template>
    <Head>
        <title>Donations - DonationMS</title>
        <meta name="description" content="Manage all donations in the system." />
        <meta name="keywords" content="donations, manage, list" />
    </Head>

    <AppLayout>
        <div>
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold text-gray-800">Donations</h1>
                <Link href="/donations/create"
                    class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 text-sm">
                    + Add Donation
                </Link>
            </div>

            <div class="bg-white rounded-xl shadow overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-500 text-left">
                        <tr>
                            <th class="px-4 py-3">Donor</th>
                            <th class="px-4 py-3">Campaign</th>
                            <th class="px-4 py-3">Amount</th>
                            <th class="px-4 py-3">Method</th>
                            <th class="px-4 py-3">Date</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="donation in donations.data" :key="donation.id"
                            class="border-t hover:bg-gray-50">
                            <td class="px-4 py-3 font-medium text-gray-800">{{ donation.donor?.name }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ donation.campaign?.name ?? '—' }}</td>
                            <td class="px-4 py-3 text-green-700 font-semibold">
                                ₱{{ Number(donation.amount).toLocaleString() }}
                            </td>
                            <td class="px-4 py-3 text-gray-700">{{ donation.payment_method }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ formatDate(donation.donated_at) }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 rounded-full text-xs"
                                    :class="donation.status === 'completed' ? 'bg-green-100 text-green-700' : donation.status === 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700'">
                                    {{ donation.status }}
                                </span>
                            </td>
                            <td class="px-4 py-3 flex gap-2">
                                <Link :href="`/donations/${donation.id}`"
                                    class="text-blue-600 hover:underline">View</Link>
                                <Link :href="`/donations/${donation.id}/edit`"
                                    class="text-yellow-600 hover:underline">Edit</Link>
                                <button @click="destroy(donation.id)"
                                    class="text-red-600 hover:underline">Delete</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-4 flex gap-2">
                <Link v-for="link in donations.links" :key="link.label"
                    :href="link.url ?? '#'"
                    class="px-3 py-1 rounded text-sm border"
                    :class="link.active ? 'bg-green-600 text-white' : 'bg-white text-gray-600 hover:bg-gray-50'"
                    v-html="link.label" />
            </div>
        </div>
    </AppLayout>
</template>
