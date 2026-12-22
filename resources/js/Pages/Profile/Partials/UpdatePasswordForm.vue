<script setup>
import InputError from "@/Components/InputError.vue";
import InputLabel from "@/Components/InputLabel.vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import TextInput from "@/Components/TextInput.vue";
import { useForm } from "@inertiajs/vue3";
import { ref } from "vue";

const passwordInput = ref(null);
const currentPasswordInput = ref(null);

const form = useForm({
    current_password: "",
    password: "",
    password_confirmation: "",
});

// Memperbarui kata sandi pengguna.
const updatePassword = () => {
    form.put(route("password.update"), {
        preserveScroll: true,

        onSuccess: () => {
            form.reset();
        },

        onError: () => {
            if (form.errors.password) {
                form.reset("password", "password_confirmation");
                passwordInput.value?.focus();
            }

            if (form.errors.current_password) {
                form.reset("current_password");
                currentPasswordInput.value?.focus();
            }
        },
    });
};
</script>

<template>
    <section class="space-y-5">
        <!-- Judul -->
        <header>
            <h2 class="text-lg font-bold text-slate-800">Ubah Kata Sandi</h2>

            <p class="mt-1 text-sm leading-relaxed text-slate-500">
                Gunakan kata sandi yang kuat dan sulit ditebak untuk menjaga
                keamanan akun LaundryKu Anda.
            </p>
        </header>

        <!-- Form Ubah Kata Sandi -->
        <form @submit.prevent="updatePassword" class="max-w-3xl space-y-5">
            <!-- Kata Sandi Saat Ini -->
            <div>
                <InputLabel
                    for="current_password"
                    value="Kata Sandi Saat Ini"
                    class="mb-2 font-semibold text-slate-700"
                />

                <TextInput
                    id="current_password"
                    ref="currentPasswordInput"
                    v-model="form.current_password"
                    type="password"
                    class="mt-1 block w-full"
                    placeholder="Masukkan kata sandi saat ini"
                    autocomplete="current-password"
                />

                <InputError
                    :message="form.errors.current_password"
                    class="mt-2"
                />
            </div>

            <!-- Kata Sandi Baru -->
            <div>
                <InputLabel
                    for="password"
                    value="Kata Sandi Baru"
                    class="mb-2 font-semibold text-slate-700"
                />

                <TextInput
                    id="password"
                    ref="passwordInput"
                    v-model="form.password"
                    type="password"
                    class="mt-1 block w-full"
                    placeholder="Masukkan kata sandi baru"
                    autocomplete="new-password"
                />

                <InputError :message="form.errors.password" class="mt-2" />

                <p class="mt-2 text-xs text-slate-400">
                    Gunakan kombinasi huruf, angka, dan simbol agar kata sandi
                    lebih aman.
                </p>
            </div>

            <!-- Konfirmasi Kata Sandi -->
            <div>
                <InputLabel
                    for="password_confirmation"
                    value="Konfirmasi Kata Sandi Baru"
                    class="mb-2 font-semibold text-slate-700"
                />

                <TextInput
                    id="password_confirmation"
                    v-model="form.password_confirmation"
                    type="password"
                    class="mt-1 block w-full"
                    placeholder="Ulangi kata sandi baru"
                    autocomplete="new-password"
                />

                <InputError
                    :message="form.errors.password_confirmation"
                    class="mt-2"
                />
            </div>

            <!-- Tombol Simpan -->
            <div class="flex flex-wrap items-center gap-4 pt-2">
                <PrimaryButton
                    :disabled="form.processing"
                    :class="{ 'opacity-50': form.processing }"
                >
                    {{ form.processing ? "Menyimpan..." : "Simpan Kata Sandi" }}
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

                        Kata sandi berhasil diperbarui.
                    </p>
                </Transition>
            </div>
        </form>
    </section>
</template>
