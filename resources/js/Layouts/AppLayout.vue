<script setup>
import { computed } from "vue";
import { Head, Link, usePage } from "@inertiajs/vue3";

defineProps({
    title: {
        type: String,
        default: "Dashboard",
    },
});

const page = usePage();

const user = computed(() => page.props.auth?.user ?? {});
const flash = computed(() => page.props.flash ?? {});

const isAdmin = computed(() => user.value.role === "admin");

const menu = computed(() => {
    const items = [
        {
            label: "Dashboard",
            href: "/dashboard",
            icon: "⌂",
        },
    ];

    if (isAdmin.value) {
        items.push(
            {
                label: "Data Layanan",
                href: "/services",
                icon: "▤",
            },
            {
                label: "Lokasi Usaha",
                href: "/admin/lokasi",
                icon: "⌖",
            },
            {
                label: "Semua Pesanan",
                href: "/admin/orders",
                icon: "▣",
            },
            {
                label: "Buat Pesanan",
                href: "/admin/orders/create",
                icon: "+",
            },
        );
    } else {
        items.push(
            {
                label: "Buat Pesanan",
                href: "/pesanan/buat",
                icon: "+",
            },
            {
                label: "Riwayat Pesanan",
                href: "/pesanan",
                icon: "▣",
            },
        );
    }

    items.push({
        label: "Profil Saya",
        href: "/profile",
        icon: "◎",
    });

    return items;
});

const isActive = (href) => {
    if (href === "/dashboard") {
        return page.url === "/dashboard";
    }

    // Supaya menu Buat Pesanan tidak aktif ketika membuka detail pesanan.
    if (href === "/admin/orders/create") {
        return page.url === href;
    }

    return page.url === href || page.url.startsWith(href + "/");
};
</script>

<template>
    <Head :title="`${title} - LaundryKu`" />

    <div class="min-h-screen bg-slate-50 md:flex">
        <!-- SIDEBAR -->
        <aside
            class="w-full bg-white border-r border-slate-200 md:min-h-screen md:w-64 md:flex-shrink-0"
        >
            <!-- LOGO -->
            <div class="border-b border-slate-100 px-6 py-6">
                <div class="flex items-center gap-3">
                    <div
                        class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-600 text-xl font-bold text-white"
                    >
                        L
                    </div>

                    <div>
                        <h2 class="text-lg font-bold text-slate-800">
                            LaundryKu
                        </h2>

                        <p class="text-xs text-slate-500">
                            Laundry Management System
                        </p>
                    </div>
                </div>
            </div>

            <!-- INFORMASI USER -->
            <div class="mx-4 mt-5 rounded-xl bg-blue-50 p-4">
                <p class="text-xs text-slate-500">Selamat datang,</p>

                <p class="mt-1 truncate font-semibold text-slate-800">
                    {{ user.name }}
                </p>

                <span
                    class="mt-2 inline-block rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700"
                >
                    {{ isAdmin ? "Administrator" : "Customer" }}
                </span>
            </div>

            <!-- MENU UTAMA -->
            <nav class="space-y-1 px-4 py-6">
                <p
                    class="mb-3 px-3 text-xs font-bold uppercase tracking-wider text-slate-400"
                >
                    Menu Utama
                </p>

                <Link
                    v-for="item in menu"
                    :key="item.href"
                    :href="item.href"
                    class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition"
                    :class="
                        isActive(item.href)
                            ? 'bg-blue-600 text-white shadow-sm'
                            : 'text-slate-600 hover:bg-blue-50 hover:text-blue-700'
                    "
                >
                    <span class="w-5 text-center text-lg">
                        {{ item.icon }}
                    </span>

                    {{ item.label }}
                </Link>
            </nav>

            <!-- LOGOUT -->
            <div class="border-t border-slate-100 p-4">
                <Link
                    href="/logout"
                    method="post"
                    as="button"
                    class="w-full rounded-xl px-4 py-3 text-left text-sm font-semibold text-red-600 transition hover:bg-red-50"
                >
                    ↪ Keluar dari Akun
                </Link>
            </div>
        </aside>

        <!-- KONTEN UTAMA -->
        <main class="min-w-0 flex-1">
            <!-- HEADER -->
            <header
                class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 bg-white px-5 py-5 md:px-8"
            >
                <div>
                    <h1 class="text-xl font-bold text-slate-800">
                        {{ title }}
                    </h1>

                    <p class="mt-1 text-sm text-slate-500">
                        Sistem Informasi Pemesanan Jasa Laundry
                    </p>
                </div>

                <div class="text-right">
                    <p class="text-sm font-semibold text-slate-700">
                        {{ user.name }}
                    </p>

                    <p class="text-xs text-slate-500">
                        {{ isAdmin ? "Admin" : "Customer" }}
                    </p>
                </div>
            </header>

            <!-- ISI HALAMAN -->
            <div class="p-5 md:p-8">
                <!-- PESAN SUKSES -->
                <div
                    v-if="flash.success"
                    class="mb-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700"
                >
                    {{ flash.success }}
                </div>

                <!-- PESAN ERROR -->
                <div
                    v-if="flash.error"
                    class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"
                >
                    {{ flash.error }}
                </div>

                <slot />
            </div>
        </main>
    </div>
</template>
