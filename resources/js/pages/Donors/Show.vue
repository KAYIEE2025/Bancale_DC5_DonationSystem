<script setup>
import { Head, Link, router } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'

const props = defineProps({
    donor: Object,
})

const destroy = () => {
    if (confirm('Are you sure you want to delete this donor?')) {
        router.delete(`/donors/${props.donor.id}`)
    }
}
</script>

<template>
    <Head>
        <title>{{ donor.name }} - DonationMS</title>
        <meta name="description" content="View donor details and donation history." />
        <meta name="keywords" content="donor details, donation history" />
    </Head>

    <AppLayout>
        <div class="max-w-4xl mx-auto">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold text-gray-800">{{ donor.name }}</h1>
                <div class="flex gap-2">
                    <Link :href="`/donors/${donor.id}/edit`"
                        class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600 text-sm">
                        Edit
                    </Link>
                    <button @click="destroy"
                        class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 text-sm">
                        Delete
                    </button>
                </div>
            </div>

            <!-- Donor Info -->
            <div class="bg-white rounded-xl shadow p-6 mb-6">
                <h2 class="text-lg font-bold text-gray-700 mb-4">Donor Information</h2>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-gray-500">Email</p>
                        <p class="font-medium">{{ donor.email }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Phone</p>
                        <p class="font-medium">{{ donor.phone ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Address</p>
                        <p class="font-medium">{{ donor.address ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Type</p>
                        <span class="px-2 py-1 rounded-full text-xs"
                            :class="donor.type === 'individual' ? 'bg-blue-100 text-blue-700' : 'bg-purple-100 text-purple-700'">
                            {{ donor.type }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Donation History -->
            <div class="bg-white rounded-xl shadow p-6">
                <h2 class="text-lg font-bold text-gray-700 mb-4">Donation History</h2>
                <table class="w-full text-sm">
                    <thead class="text-left text-gray-500 border-b">
                        <tr>
                            <th class="pb-2">Campaign</th>
                            <th class="pb-2">Amount</th>
                            <th class="pb-2">Method</th>
                            <th class="pb-2">Date</th>
                            <th class="pb-2">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="donation in donor.donations" :key="donation.id" class="border-t hover:bg-gray-50">
                            <td class="py-2">{{ donation.campaign?.name ?? 'No Campaign' }}</td>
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
                        <tr v-if="donor.donations.length === 0">
                            <td colspan="5" class="py-4 text-center text-gray-400">No donations yet.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                <Link href="/donors" class="text-sm text-gray-500 hover:underline">← Back to Donors</Link>
            </div>
        </div>
    </AppLayout>
</template>
