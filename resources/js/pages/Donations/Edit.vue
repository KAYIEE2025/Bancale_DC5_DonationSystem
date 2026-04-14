<script setup>
import { Head, useForm } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'

const props = defineProps({
    donation: Object,
    donors: Array,
    campaigns: Array,
})

const form = useForm({
    donor_id: props.donation.donor_id,
    campaign_id: props.donation.campaign_id ?? '',
    amount: props.donation.amount,
    payment_method: props.donation.payment_method,
    status: props.donation.status,
    donated_at: props.donation.donated_at,
    notes: props.donation.notes ?? '',
})

const submit = () => {
    form.put(`/donations/${props.donation.id}`)
}
</script>

<template>
    <Head>
        <title>Edit Donation - DonationMS</title>
        <meta name="description" content="Edit donation details." />
        <meta name="keywords" content="edit donation, update donation" />
    </Head>

    <AppLayout>
        <div class="max-w-2xl mx-auto">
            <h1 class="text-2xl font-bold text-gray-800 mb-6">Edit Donation</h1>

            <div class="bg-white rounded-xl shadow p-6">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Donor *</label>
                    <select v-model="form.donor_id"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm text-gray-800 bg-white focus:outline-none focus:ring-2 focus:ring-green-500">
                        <option value="">Select a donor</option>
                        <option v-for="donor in donors" :key="donor.id" :value="donor.id">
                            {{ donor.name }}
                        </option>
                    </select>
                    <p v-if="form.errors.donor_id" class="text-red-500 text-xs mt-1">{{ form.errors.donor_id }}</p>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Campaign</label>
                    <select v-model="form.campaign_id"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm text-gray-800 bg-white focus:outline-none focus:ring-2 focus:ring-green-500">
                        <option value="">No Campaign</option>
                        <option v-for="campaign in campaigns" :key="campaign.id" :value="campaign.id">
                            {{ campaign.name }}
                        </option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Amount *</label>
                    <input v-model="form.amount" type="number" min="1"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm text-gray-800 bg-white focus:outline-none focus:ring-2 focus:ring-green-500" />
                    <p v-if="form.errors.amount" class="text-red-500 text-xs mt-1">{{ form.errors.amount }}</p>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Payment Method *</label>
                    <select v-model="form.payment_method"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm text-gray-800 bg-white focus:outline-none focus:ring-2 focus:ring-green-500">
                        <option value="cash">Cash</option>
                        <option value="bank_transfer">Bank Transfer</option>
                        <option value="gcash">GCash</option>
                        <option value="credit_card">Credit Card</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status *</label>
                    <select v-model="form.status"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm text-gray-800 bg-white focus:outline-none focus:ring-2 focus:ring-green-500">
                        <option value="completed">Completed</option>
                        <option value="pending">Pending</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date *</label>
                    <input v-model="form.donated_at" type="date"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm text-gray-800 bg-white focus:outline-none focus:ring-2 focus:ring-green-500" />
                    <p v-if="form.errors.donated_at" class="text-red-500 text-xs mt-1">{{ form.errors.donated_at }}</p>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                    <textarea v-model="form.notes" rows="2"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm text-gray-800 bg-white focus:outline-none focus:ring-2 focus:ring-green-500"
                        placeholder="Optional notes..." />
                </div>

                <div class="flex gap-3">
                    <button @click="submit" :disabled="form.processing"
                        class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 text-sm">
                        Update Donation
                    </button>
                    <a href="/donations" class="px-6 py-2 border border-gray-300 rounded-lg text-sm text-gray-700 hover:bg-gray-50">Cancel</a>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
