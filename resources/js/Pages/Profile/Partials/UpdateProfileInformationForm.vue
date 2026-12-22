<script setup>
import InputError from "@/Components/InputError.vue";
import InputLabel from "@/Components/InputLabel.vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import TextInput from "@/Components/TextInput.vue";
import { Link, useForm, usePage } from "@inertiajs/vue3";

defineProps({
    mustVerifyEmail: {
        type: Boolean,
        default: false,
    },
    status: {
        type: String,
        default: null,
    },
});

const user = usePage().props.auth.user;

const form = useForm({
    name: user.name ?? "",
    email: user.email ?? "",
    no_hp: user.no_hp ?? "",
});

// Memperbarui informasi profil.
const updateProfile = () => {
    form.patch(route("profile.update"), {
        preserveScroll: true,
    });
};
</script>

<template>
    <section class="space-y-5">
        <!-- Judul -->
        <header>
            <h2 class="text-lg font-bold text-slate-800">Informasi Profil</h2>

            <p class="mt-1 text-sm leading-relaxed text-slate-500">
                Perbarui nama lengkap, alamat email, dan nomor WhatsApp yang
                digunakan pada akun LaundryKu.
            </p>
        </header>

        <!-- Form Informasi Profil -->
        <form @submit.prevent="updateProfile" class="mt-6 max-w-3xl space-y-5">
            <!-- Nama Lengkap -->
            <div>
                <InputLabel
                    for="name"
                    value="Nama Lengkap"
                    class="mb-2 font-semibold text-slate-700"
                />

                <TextInput
                    id="name"
                    type="text"
                    class="mt-1 block w-full"
                    v-model="form.name"
                    required
                    autofocus
                    autocomplete="name"
                    placeholder="Masukkan nama lengkap"
                />

                <InputError class="mt-2" :message="form.errors.name" />
            </div>

            <!-- Alamat Email -->
            <div>
                <InputLabel
                    for="email"
                    value="Alamat Email"
                    class="mb-2 font-semibold text-slate-700"
                />

                <TextInput
                    id="email"
                    type="email"
                    class="mt-1 block w-full"
                    v-model="form.email"
                    required
                    autocomplete="username"
                    placeholder="contoh@email.com"
                />

                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <!-- Nomor WhatsApp -->
            <div>
                <InputLabel
                    for="no_hp"
                    value="Nomor WhatsApp"
                    class="mb-2 font-semibold text-slate-700"
                />

                <TextInput
                    id="no_hp"
                    type="tel"
                    class="mt-1 block w-full"
                    v-model="form.no_hp"
                    autocomplete="tel"
                    placeholder="Contoh: 081234567890"
                />

                <InputError class="mt-2" :message="form.errors.no_hp" />

                <p class="mt-2 text-xs text-slate-400">
                    Gunakan nomor WhatsApp aktif agar admin dapat menghubungi
                    Anda terkait pesanan laundry.
                </p>
            </div>

            <!-- Verifikasi Email -->
            <div
                v-if="mustVerifyEmail && user.email_verified_at === null"
                class="rounded-xl border border-amber-200 bg-amber-50 p-4"
            >
                <p class="text-sm text-amber-800">
                    Alamat email Anda belum diverifikasi.
                </p>

                <Link
                    :href="route('verification.send')"
                    method="post"
                    as="button"
                    class="mt-2 text-sm font-semibold text-blue-600 underline hover:text-blue-800"
                >
                    Klik di sini untuk mengirim ulang email verifikasi.
                </Link>

                <div
                    v-show="status === 'verification-link-sent'"
                    class="mt-3 text-sm font-medium text-green-600"
                >
                    Tautan verifikasi baru telah dikirim ke alamat email Anda.
                </div>
            </div>

            <!-- Tombol Simpan -->
            <div class="flex flex-wrap items-center gap-4 pt-2">
                <PrimaryButton
                    :disabled="form.processing"
                    :class="{ 'opacity-50': form.processing }"
                >
                    {{ form.processing ? "Menyimpan..." : "Simpan Perubahan" }}
                </PrimaryButton>

                <Transition
                    enter-active-class="transition ease-in-out duration-300"
                    enter-from-class="opacity-0"
                    leave-active-class="transition ease-in-out duration-300"
                    leave-to-class="opacity-0"
                >
                    <p
                        v-if="form.recentlySuccessful"
                        class="flex items-center gap-2 text-sm font-medium text-green-600"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M5 13l4 4L19 7"
                            />
                        </svg>

                        Profil berhasil diperbarui.
                    </p>
                </Transition>
            </div>
        </form>
    </section>
</template>
