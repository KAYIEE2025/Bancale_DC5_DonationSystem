<script setup>
import { Head, useForm } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'

const props = defineProps({
    campaign: Object,
})

const form = useForm({
    name: props.campaign.name,
    description: props.campaign.description ?? '',
    goal_amount: props.campaign.goal_amount,
    start_date: props.campaign.start_date ?? '',
    end_date: props.campaign.end_date ?? '',
    status: props.campaign.status,
})

const submit = () => {
    form.put(`/campaigns/${props.campaign.id}`)
}
</script>

<template>
    <Head>
        <title>Edit Campaign - DonationMS</title>
        <meta name="description" content="Edit campaign details." />
        <meta name="keywords" content="edit campaign, update campaign" />
    </Head>

    <AppLayout>
        <div class="max-w-2xl mx-auto">
            <h1 class="text-2xl font-bold text-gray-800 mb-6">Edit Campaign</h1>

            <div class="bg-white rounded-xl shadow p-6">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Name *</label>
                    <input v-model="form.name" type="text"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm text-gray-800 bg-white focus:outline-none focus:ring-2 focus:ring-green-500"
                        placeholder="Campaign name" />
                    <p v-if="form.errors.name" class="text-red-500 text-xs mt-1">{{ form.errors.name }}</p>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                    <textarea v-model="form.description" rows="3"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm text-gray-800 bg-white focus:outline-none focus:ring-2 focus:ring-green-500"
                        placeholder="Describe the campaign..." />
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Goal Amount *</label>
                    <input v-model="form.goal_amount" type="number" min="1"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm text-gray-800 bg-white focus:outline-none focus:ring-2 focus:ring-green-500" />
                    <p v-if="form.errors.goal_amount" class="text-red-500 text-xs mt-1">{{ form.errors.goal_amount }}</p>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Start Date</label>
                        <input v-model="form.start_date" type="date"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm text-gray-800 bg-white focus:outline-none focus:ring-2 focus:ring-green-500" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">End Date</label>
                        <input v-model="form.end_date" type="date"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm text-gray-800 bg-white focus:outline-none focus:ring-2 focus:ring-green-500" />
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status *</label>
                    <select v-model="form.status"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm text-gray-800 bg-white focus:outline-none focus:ring-2 focus:ring-green-500">
                        <option value="active">Active</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>

                <div class="flex gap-3">
                    <button @click="submit" :disabled="form.processing"
                        class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 text-sm">
                        Update Campaign
                    </button>
                    <a href="/campaigns" class="px-6 py-2 border border-gray-300 rounded-lg text-sm text-gray-700 hover:bg-gray-50">Cancel</a>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
