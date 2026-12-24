<script setup>
import { Head, Link, useForm } from "@inertiajs/vue3";
import GuestLayout from "@/Layouts/GuestLayout.vue";

defineProps({
    canResetPassword: Boolean,
    status: String,
});

const form = useForm({
    email: "",
    password: "",
    remember: false,
});

const submit = () => {
    form.post(route("login"), {
        onFinish: () => form.reset("password"),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Masuk" />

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
                                Pakaian Bersih, Hidup Lebih Praktis.
                            </h1>

                            <p
                                class="mt-5 max-w-sm text-sm leading-7 text-blue-100"
                            >
                                Nikmati kemudahan layanan laundry tanpa repot.
                                Pesan layanan, jadwalkan penjemputan, dan
                                biarkan kami membantu urusan pakaian Anda.
                            </p>
                        </div>
                    </div>

                    <div
                        class="relative z-10 rounded-xl border border-white/20 bg-white/10 p-5 backdrop-blur-sm"
                    >
                        <p class="text-sm font-semibold">
                            Selamat datang kembali di LaundryKu.
                        </p>
                        <p class="mt-2 text-xs leading-6 text-blue-100">
                            Masuk ke akun Anda dan nikmati layanan laundry yang
                            lebih mudah dan nyaman.
                        </p>
                        <p class="mt-5 text-[11px] text-blue-100/80">
                            © 2026 LaundryKu. Semua hak dilindungi.
                        </p>
                    </div>
                </section>

                <!-- PANEL FORM LOGIN -->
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
                                Selamat Datang Kembali
                            </p>

                            <h2
                                class="mt-2 text-2xl font-extrabold tracking-tight text-slate-800 sm:text-3xl"
                            >
                                Masuk ke Akun
                            </h2>

                            <p class="mt-2 text-sm leading-6 text-slate-500">
                                Masukkan email dan password untuk melanjutkan.
                            </p>
                        </div>

                        <!-- Pesan Status -->
                        <div
                            v-if="status"
                            class="mb-5 rounded-lg bg-green-50 px-4 py-3 text-sm font-medium text-green-700"
                        >
                            {{ status }}
                        </div>

                        <form @submit.prevent="submit" class="space-y-5">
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
                                    autofocus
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
                                <div
                                    class="mb-1.5 flex items-center justify-between"
                                >
                                    <label
                                        for="password"
                                        class="block text-sm font-semibold text-slate-700"
                                    >
                                        Password
                                    </label>

                                    <Link
                                        v-if="canResetPassword"
                                        :href="route('password.request')"
                                        class="text-xs font-semibold text-blue-600 hover:text-blue-800"
                                    >
                                        Lupa Password?
                                    </Link>
                                </div>

                                <input
                                    id="password"
                                    v-model="form.password"
                                    type="password"
                                    autocomplete="current-password"
                                    placeholder="Masukkan password"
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

                            <!-- Ingat Saya -->
                            <div class="flex items-center">
                                <input
                                    id="remember"
                                    v-model="form.remember"
                                    type="checkbox"
                                    class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                                />

                                <label
                                    for="remember"
                                    class="ml-2 text-sm text-slate-600"
                                >
                                    Ingat saya
                                </label>
                            </div>

                            <!-- Tombol Login -->
                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="flex w-full items-center justify-center rounded-lg bg-blue-600 px-4 py-3 text-sm font-bold text-white shadow-md shadow-blue-600/20 transition hover:bg-blue-700 focus:ring-4 focus:ring-blue-100 disabled:cursor-not-allowed disabled:opacity-60"
                            >
                                {{
                                    form.processing
                                        ? "Memproses..."
                                        : "Masuk Sekarang"
                                }}
                            </button>
                        </form>

                        <!-- Link Register -->
                        <div
                            class="mt-6 border-t border-slate-100 pt-5 text-center"
                        >
                            <p class="text-sm text-slate-500">
                                Belum memiliki akun?

                                <Link
                                    :href="route('register')"
                                    class="font-bold text-blue-600 transition hover:text-blue-800"
                                >
                                    Daftar Sekarang
                                </Link>
                            </p>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </GuestLayout>
</template>
