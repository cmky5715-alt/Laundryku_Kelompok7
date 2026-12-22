<script setup>
import AppLayout from "@/Layouts/AppLayout.vue";
import DeleteUserForm from "./Partials/DeleteUserForm.vue";
import UpdatePasswordForm from "./Partials/UpdatePasswordForm.vue";
import UpdateProfileInformationForm from "./Partials/UpdateProfileInformationForm.vue";
import { Head } from "@inertiajs/vue3";

defineProps({
    user: {
        type: Object,
        required: true,
    },
    mustVerifyEmail: {
        type: Boolean,
        default: false,
    },
    status: {
        type: String,
        default: null,
    },
});
</script>

<template>
    <Head title="Profil Saya" />

    <AppLayout>
        <div class="min-h-screen bg-slate-50 px-4 py-6 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-7xl">
                <!-- Header Halaman -->
                <div class="mb-7">
                    <div class="mb-2 flex items-center gap-3">
                        <div
                            class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-100 text-blue-600"
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-6 w-6"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="1.8"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                                />
                            </svg>
                        </div>

                        <div>
                            <h1 class="text-2xl font-bold text-slate-800">
                                Profil Saya
                            </h1>
                            <p class="text-sm text-slate-500">
                                Atur informasi pribadi dan keamanan akun Anda.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Informasi Akun -->
                <div
                    class="mb-7 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm"
                >
                    <div
                        class="bg-gradient-to-r from-blue-600 to-blue-500 px-6 py-7 sm:px-8"
                    >
                        <div
                            class="flex flex-col items-center gap-5 sm:flex-row"
                        >
                            <div
                                class="flex h-20 w-20 shrink-0 items-center justify-center rounded-full border-4 border-white/30 bg-white text-3xl font-bold text-blue-600 shadow-lg"
                            >
                                {{ user.name?.charAt(0)?.toUpperCase() || "U" }}
                            </div>

                            <div class="text-center sm:text-left">
                                <h2 class="text-2xl font-bold text-white">
                                    {{ user.name }}
                                </h2>

                                <p class="mt-1 text-sm text-blue-100">
                                    {{ user.email }}
                                </p>

                                <div class="mt-3">
                                    <span
                                        class="inline-flex items-center rounded-full bg-white/20 px-3 py-1 text-xs font-semibold text-white"
                                    >
                                        {{
                                            user.role === "admin"
                                                ? "Admin"
                                                : "Pelanggan"
                                        }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Ringkasan Data Akun -->
                    <div
                        class="grid grid-cols-1 divide-y divide-slate-100 sm:grid-cols-3 sm:divide-x sm:divide-y-0"
                    >
                        <div class="px-6 py-5">
                            <p
                                class="text-xs font-semibold uppercase tracking-wide text-slate-400"
                            >
                                Nama Lengkap
                            </p>
                            <p class="mt-2 font-semibold text-slate-700">
                                {{ user.name }}
                            </p>
                        </div>

                        <div class="px-6 py-5">
                            <p
                                class="text-xs font-semibold uppercase tracking-wide text-slate-400"
                            >
                                Alamat Email
                            </p>
                            <p
                                class="mt-2 break-all font-semibold text-slate-700"
                            >
                                {{ user.email }}
                            </p>
                        </div>

                        <div class="px-6 py-5">
                            <p
                                class="text-xs font-semibold uppercase tracking-wide text-slate-400"
                            >
                                Nomor WhatsApp
                            </p>
                            <p class="mt-2 font-semibold text-slate-700">
                                {{ user.no_hp || "Belum diisi" }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Informasi Profil -->
                <div
                    class="mb-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm"
                >
                    <div class="border-b border-slate-100 px-6 py-5 sm:px-8">
                        <div class="flex items-center gap-3">
                            <div
                                class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600"
                            >
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="h-5 w-5"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M15.232 5.232l3.536 3.536M4 20l4.5-1 10.768-10.768a2.5 2.5 0 00-3.536-3.536L4.964 15.464 4 20z"
                                    />
                                </svg>
                            </div>

                            <div>
                                <h3 class="font-bold text-slate-800">
                                    Informasi Profil
                                </h3>
                                <p class="text-sm text-slate-500">
                                    Ubah nama, email, dan nomor WhatsApp Anda.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 sm:p-8">
                        <UpdateProfileInformationForm
                            :must-verify-email="mustVerifyEmail"
                            :status="status"
                            class="max-w-3xl"
                        />
                    </div>
                </div>

                <!-- Keamanan Akun -->
                <div
                    class="mb-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm"
                >
                    <div class="border-b border-slate-100 px-6 py-5 sm:px-8">
                        <div class="flex items-center gap-3">
                            <div
                                class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600"
                            >
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="h-5 w-5"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M16 11V7a4 4 0 00-8 0v4m-2 0h12a2 2 0 012 2v6a2 2 0 01-2 2H6a2 2 0 01-2-2v-6a2 2 0 012-2z"
                                    />
                                </svg>
                            </div>

                            <div>
                                <h3 class="font-bold text-slate-800">
                                    Keamanan Akun
                                </h3>
                                <p class="text-sm text-slate-500">
                                    Ubah kata sandi untuk menjaga keamanan akun
                                    Anda.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 sm:p-8">
                        <UpdatePasswordForm class="max-w-3xl" />
                    </div>
                </div>

                <!-- Hapus Akun -->
                <div
                    class="overflow-hidden rounded-2xl border border-red-200 bg-white shadow-sm"
                >
                    <div
                        class="border-b border-red-100 bg-red-50/70 px-6 py-5 sm:px-8"
                    >
                        <div class="flex items-center gap-3">
                            <div
                                class="flex h-10 w-10 items-center justify-center rounded-xl bg-red-100 text-red-600"
                            >
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="h-5 w-5"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M6 7h12m-10 0l1 13h6l1-13M9 7V4h6v3m-4 4v5m2-5v5"
                                    />
                                </svg>
                            </div>

                            <div>
                                <h3 class="font-bold text-red-700">
                                    Hapus Akun
                                </h3>
                                <p class="text-sm text-red-500">
                                    Penghapusan akun bersifat permanen dan tidak
                                    dapat dibatalkan.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 sm:p-8">
                        <DeleteUserForm class="max-w-3xl" />
                    </div>
                </div>

                <!-- Footer -->
                <div class="py-6 text-center">
                    <p class="text-xs text-slate-400">
                        LaundryKu &copy; {{ new Date().getFullYear() }}
                        · Terima kasih telah menggunakan LaundryKu.
                    </p>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
