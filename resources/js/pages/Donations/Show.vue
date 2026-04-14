<script setup>
import { Head, Link, router } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'

const props = defineProps({
    donation: Object,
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

const destroy = () => {
    if (confirm('Are you sure you want to delete this donation?')) {
        router.delete(`/donations/${props.donation.id}`)
    }
}
</script>

<template>
    <Head>
        <title>Donation Details - DonationMS</title>
        <meta name="description" content="View donation details." />
        <meta name="keywords" content="donation details, view donation" />
    </Head>

    <AppLayout>
        <div class="max-w-2xl mx-auto">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold text-gray-800">Donation Details</h1>
                <div class="flex gap-2">
                    <Link :href="`/donations/${donation.id}/edit`"
                        class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600 text-sm">
                        Edit
                    </Link>
                    <button @click="destroy"
                        class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 text-sm">
                        Delete
                    </button>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow p-6">
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-gray-500">Donor</p>
                        <p class="font-medium">{{ donation.donor?.name }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Campaign</p>
                        <p class="font-medium">{{ donation.campaign?.name ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Amount</p>
                        <p class="font-bold text-green-700 text-lg">₱{{ Number(donation.amount).toLocaleString() }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Payment Method</p>
                        <p class="font-medium">{{ donation.payment_method }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Date</p>
                        <p class="font-medium">{{ formatDate(donation.donated_at) }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Status</p>
                        <span class="px-2 py-1 rounded-full text-xs"
                            :class="donation.status === 'completed' ? 'bg-green-100 text-green-700' : donation.status === 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700'">
                            {{ donation.status }}
                        </span>
                    </div>
                    <div class="col-span-2">
                        <p class="text-gray-500">Notes</p>
                        <p class="font-medium">{{ donation.notes ?? '—' }}</p>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <Link href="/donations" class="text-sm text-gray-500 hover:underline">← Back to Donations</Link>
            </div>
        </div>
    </AppLayout>
</template>
