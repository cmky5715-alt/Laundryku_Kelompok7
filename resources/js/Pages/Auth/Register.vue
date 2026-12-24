<script setup>
import { Head, Link, useForm } from "@inertiajs/vue3";
import GuestLayout from "@/Layouts/GuestLayout.vue";

const form = useForm({
    name: "",
    email: "",
    password: "",
    password_confirmation: "",
});

const submit = () => {
    form.post(route("register"), {
        onFinish: () => form.reset("password", "password_confirmation"),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Daftar Akun" />

        <div
            class="min-h-screen bg-slate-100 px-4 py-6 sm:px-6 lg:flex lg:items-center lg:justify-center lg:py-8"
        >
            <div
                class="mx-auto grid w-full max-w-5xl overflow-hidden rounded-2xl bg-white shadow-xl lg:min-h-[650px] lg:grid-cols-[40%_60%]"
            >
                <!-- PANEL KIRI -->
                <section
                    class="relative hidden overflow-hidden bg-blue-700 p-10 text-white lg:flex lg:flex-col lg:justify-between xl:p-12"
                >
                    <div
                        class="absolute -right-24 -top-24 h-72 w-72 rounded-full bg-blue-500/40"
                    ></div>
                    <div
                        class="absolute -bottom-28 -left-24 h-80 w-80 rounded-full bg-blue-800/50"
                    ></div>

                    <div class="relative z-10">
                        <Link href="/" class="inline-flex items-center gap-3">
                            <div
                                class="flex h-12 w-12 items-center justify-center rounded-xl bg-white text-blue-700"
                            >
                                <svg
                                    class="h-7 w-7"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="2"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M7 7h10l-1 13H8L7 7Z"
                                    />
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M9 7a3 3 0 0 1 6 0M10 11v3m4-3v3M9 17h6"
                                    />
                                </svg>
                            </div>
                            <span class="text-2xl font-extrabold tracking-tight"
                                >LaundryKu</span
                            >
                        </Link>

                        <div class="mt-20">
                            <span
                                class="rounded-full border border-white/30 bg-white/10 px-4 py-2 text-xs font-medium"
                            >
                                Layanan Laundry Antar-Jemput
                            </span>

                            <h1
                                class="mt-7 text-4xl font-extrabold leading-tight xl:text-[42px]"
                            >
                                Mulai Perjalanan Laundry Lebih Mudah.
                            </h1>

                            <p
                                class="mt-5 max-w-sm text-sm leading-7 text-blue-100"
                            >
                                Pesan layanan laundry dengan mudah, atur
                                penjemputan, dan nikmati pakaian bersih tanpa
                                harus keluar rumah.
                            </p>
                        </div>
                    </div>

                    <div
                        class="relative z-10 rounded-xl border border-white/20 bg-white/10 p-5 backdrop-blur-sm"
                    >
                        <p class="text-sm font-semibold">
                            Semua lebih praktis dalam satu aplikasi.
                        </p>
                        <p class="mt-2 text-xs leading-6 text-blue-100">
                            Daftar sekarang dan nikmati pengalaman layanan
                            laundry yang lebih nyaman.
                        </p>
                        <p class="mt-5 text-[11px] text-blue-100/80">
                            © 2026 LaundryKu. Semua hak dilindungi.
                        </p>
                    </div>
                </section>

                <!-- PANEL FORM -->
                <section
                    class="flex items-center justify-center px-5 py-8 sm:px-10 lg:px-12 xl:px-16"
                >
                    <div class="w-full max-w-md">
                        <!-- Logo untuk HP -->
                        <Link
                            href="/"
                            class="mb-8 flex items-center gap-2 lg:hidden"
                        >
                            <div
                                class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-white"
                            >
                                <svg
                                    class="h-6 w-6"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="2"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M7 7h10l-1 13H8L7 7Z"
                                    />
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M9 7a3 3 0 0 1 6 0M10 11v3m4-3v3M9 17h6"
                                    />
                                </svg>
                            </div>
                            <span class="text-xl font-extrabold text-slate-800"
                                >LaundryKu</span
                            >
                        </Link>

                        <div class="mb-7">
                            <p
                                class="text-xs font-bold uppercase tracking-widest text-blue-600"
                            >
                                Daftar Akun Baru
                            </p>
                            <h2
                                class="mt-2 text-2xl font-extrabold tracking-tight text-slate-800 sm:text-3xl"
                            >
                                Buat Akun Anda
                            </h2>
                            <p class="mt-2 text-sm leading-6 text-slate-500">
                                Lengkapi informasi berikut untuk mulai
                                menggunakan LaundryKu.
                            </p>
                        </div>

                        <form @submit.prevent="submit" class="space-y-4">
                            <!-- Nama -->
                            <div>
                                <label
                                    for="name"
                                    class="mb-1.5 block text-sm font-semibold text-slate-700"
                                >
                                    Nama Lengkap
                                </label>
                                <input
                                    id="name"
                                    v-model="form.name"
                                    type="text"
                                    autofocus
                                    autocomplete="name"
                                    placeholder="Masukkan nama lengkap"
                                    class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                                    :class="{
                                        'border-red-500': form.errors.name,
                                    }"
                                />
                                <p
                                    v-if="form.errors.name"
                                    class="mt-1 text-xs text-red-500"
                                >
                                    {{ form.errors.name }}
                                </p>
                            </div>

                            <!-- Email -->
                            <div>
                                <label
                                    for="email"
                                    class="mb-1.5 block text-sm font-semibold text-slate-700"
                                >
                                    Alamat Email
                                </label>
                                <input
                                    id="email"
                                    v-model="form.email"
                                    type="email"
                                    autocomplete="username"
                                    placeholder="nama@email.com"
                                    class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                                    :class="{
                                        'border-red-500': form.errors.email,
                                    }"
                                />
                                <p
                                    v-if="form.errors.email"
                                    class="mt-1 text-xs text-red-500"
                                >
                                    {{ form.errors.email }}
                                </p>
                            </div>

                            <!-- Password -->
                            <div>
                                <label
                                    for="password"
                                    class="mb-1.5 block text-sm font-semibold text-slate-700"
                                >
                                    Password
                                </label>
                                <input
                                    id="password"
                                    v-model="form.password"
                                    type="password"
                                    autocomplete="new-password"
                                    placeholder="Buat password"
                                    class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                                    :class="{
                                        'border-red-500': form.errors.password,
                                    }"
                                />
                                <p
                                    v-if="form.errors.password"
                                    class="mt-1 text-xs text-red-500"
                                >
                                    {{ form.errors.password }}
                                </p>
                            </div>

                            <!-- Konfirmasi Password -->
                            <div>
                                <label
                                    for="password_confirmation"
                                    class="mb-1.5 block text-sm font-semibold text-slate-700"
                                >
                                    Konfirmasi Password
                                </label>
                                <input
                                    id="password_confirmation"
                                    v-model="form.password_confirmation"
                                    type="password"
                                    autocomplete="new-password"
                                    placeholder="Ulangi password"
                                    class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                                    :class="{
                                        'border-red-500':
                                            form.errors.password_confirmation,
                                    }"
                                />
                                <p
                                    v-if="form.errors.password_confirmation"
                                    class="mt-1 text-xs text-red-500"
                                >
                                    {{ form.errors.password_confirmation }}
                                </p>
                            </div>

                            <!-- Tombol -->
                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="flex w-full items-center justify-center rounded-lg bg-blue-600 px-4 py-3 text-sm font-bold text-white shadow-md shadow-blue-600/20 transition hover:bg-blue-700 focus:ring-4 focus:ring-blue-100 disabled:cursor-not-allowed disabled:opacity-60"
                            >
                                {{
                                    form.processing
                                        ? "Memproses..."
                                        : "Buat Akun Sekarang"
                                }}
                            </button>
                        </form>

                        <div
                            class="mt-6 border-t border-slate-100 pt-5 text-center"
                        >
                            <p class="text-sm text-slate-500">
                                Sudah memiliki akun?
                                <Link
                                    :href="route('login')"
                                    class="font-bold text-blue-600 transition hover:text-blue-800"
                                >
                                    Masuk di Sini
                                </Link>
                            </p>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </GuestLayout>
</template>
