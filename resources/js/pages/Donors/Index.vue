<script setup>
import { Head, Link, router } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'

const props = defineProps({
    donors: Object,
})

const destroy = (id) => {
    if (confirm('Are you sure you want to delete this donor?')) {
        router.delete(`/donors/${id}`)
    }
}
</script>

<template>
    <Head>
        <title>Donors - DonationMS</title>
        <meta name="description" content="Manage all donors in the system." />
        <meta name="keywords" content="donors, manage, list" />
    </Head>

    <AppLayout>
        <div>
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold text-gray-800">Donors</h1>
                <Link href="/donors/create"
                    class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 text-sm">
                    + Add Donor
                </Link>
            </div>

            <div class="bg-white rounded-xl shadow overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-500 text-left">
                        <tr>
                            <th class="px-4 py-3">Name</th>
                            <th class="px-4 py-3">Email</th>
                            <th class="px-4 py-3">Phone</th>
                            <th class="px-4 py-3">Type</th>
                            <th class="px-4 py-3">Donations</th>
                            <th class="px-4 py-3">Total Given</th>
                            <th class="px-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="donor in donors.data" :key="donor.id"
                            class="border-t hover:bg-gray-50">
                            <td class="px-4 py-3 font-medium text-gray-800">{{ donor.name }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ donor.email }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ donor.phone ?? '—' }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 rounded-full text-xs"
                                    :class="donor.type === 'individual' ? 'bg-blue-100 text-blue-700' : 'bg-purple-100 text-purple-700'">
                                    {{ donor.type }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-gray-700">{{ donor.donations_count }}</td>
                            <td class="px-4 py-3 text-green-700 font-semibold">
                                ₱{{ Number(donor.donations_sum_amount ?? 0).toLocaleString() }}
                            </td>
                            <td class="px-4 py-3 flex gap-2">
                                <Link :href="`/donors/${donor.id}`"
                                    class="text-blue-600 hover:underline">View</Link>
                                <Link :href="`/donors/${donor.id}/edit`"
                                    class="text-yellow-600 hover:underline">Edit</Link>
                                <button @click="destroy(donor.id)"
                                    class="text-red-600 hover:underline">Delete</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-4 flex gap-2">
                <Link v-for="link in donors.links" :key="link.label"
                    :href="link.url ?? '#'"
                    class="px-3 py-1 rounded text-sm border"
                    :class="link.active ? 'bg-green-600 text-white' : 'bg-white text-gray-600 hover:bg-gray-50'"
                    v-html="link.label" />
            </div>
        </div>
    </AppLayout>
</template>
