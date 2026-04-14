<script setup>
import { Head, useForm } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import InputError from '@/components/InputError.vue'
import { LoaderCircle } from 'lucide-vue-next'

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
})

const submit = () => {
    form.post(route('users.store'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    })
}
</script>

<template>
    <Head title="Add User" />

    <AppLayout>
        <div class="max-w-2xl mx-auto">
            <!-- Page Header -->
            <div class="mb-8">
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-1 h-8 bg-gradient-to-b from-blue-500 to-blue-600 rounded-full"></div>
                    <h1 class="text-3xl font-bold text-black">Add New User</h1>
                </div>
                <p class="text-gray-700 text-sm mt-2 font-medium ml-4">Create a new user account for the donation management system</p>
            </div>

            <!-- Form Card -->
            <div class="bg-gradient-to-br from-white to-gray-50 border border-gray-200 rounded-2xl shadow-lg overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-gray-50 to-white border-b border-gray-200">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center shadow-md">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                            </svg>
                        </div>
                        <h2 class="text-sm font-bold text-black uppercase tracking-wider">User Information</h2>
                    </div>
                </div>

                <form @submit.prevent="submit" class="p-6 space-y-6">
                    <div class="grid gap-6">
                        <!-- Name Field -->
                        <div class="grid gap-2">
                            <Label for="name">Full Name</Label>
                            <Input
                                id="name"
                                type="text"
                                required
                                autofocus
                                v-model="form.name"
                                placeholder="Enter user's full name"
                                :class="{ 'border-red-300': form.errors.name }"
                            />
                            <InputError :message="form.errors.name" />
                        </div>

                        <!-- Email Field -->
                        <div class="grid gap-2">
                            <Label for="email">Email Address</Label>
                            <Input
                                id="email"
                                type="email"
                                required
                                v-model="form.email"
                                placeholder="user@example.com"
                                :class="{ 'border-red-300': form.errors.email }"
                            />
                            <InputError :message="form.errors.email" />
                        </div>

                        <!-- Password Field -->
                        <div class="grid gap-2">
                            <Label for="password">Password</Label>
                            <Input
                                id="password"
                                type="password"
                                required
                                v-model="form.password"
                                placeholder="Enter password"
                                :class="{ 'border-red-300': form.errors.password }"
                            />
                            <InputError :message="form.errors.password" />
                        </div>

                        <!-- Password Confirmation Field -->
                        <div class="grid gap-2">
                            <Label for="password_confirmation">Confirm Password</Label>
                            <Input
                                id="password_confirmation"
                                type="password"
                                required
                                v-model="form.password_confirmation"
                                placeholder="Confirm password"
                                :class="{ 'border-red-300': form.errors.password_confirmation }"
                            />
                            <InputError :message="form.errors.password_confirmation" />
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center gap-4 pt-4 border-t border-gray-200">
                        <Button
                            type="submit"
                            :disabled="form.processing"
                            class="flex-1 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white"
                        >
                            <LoaderCircle v-if="form.processing" class="w-4 h-4 mr-2 animate-spin" />
                            Create User
                        </Button>
                        
                        <Button
                            type="button"
                            variant="outline"
                            @click="form.get(route('users.index'))"
                            :disabled="form.processing"
                            class="flex-1"
                        >
                            Cancel
                        </Button>
                    </div>
                </form>
            </div>
        </div>
    </AppLayout>
</template>
