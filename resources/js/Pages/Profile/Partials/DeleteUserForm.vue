<script setup>
import DangerButton from "@/Components/DangerButton.vue";
import InputError from "@/Components/InputError.vue";
import InputLabel from "@/Components/InputLabel.vue";
import Modal from "@/Components/Modal.vue";
import SecondaryButton from "@/Components/SecondaryButton.vue";
import TextInput from "@/Components/TextInput.vue";
import { useForm } from "@inertiajs/vue3";
import { nextTick, ref } from "vue";

const confirmingUserDeletion = ref(false);
const passwordInput = ref(null);

const form = useForm({
    password: "",
});

// Membuka modal konfirmasi hapus akun.
const confirmUserDeletion = () => {
    confirmingUserDeletion.value = true;

    nextTick(() => passwordInput.value?.focus());
};

// Menghapus akun pengguna.
const deleteUser = () => {
    form.delete(route("profile.destroy"), {
        preserveScroll: true,

        onSuccess: () => closeModal(),

        onError: () => passwordInput.value?.focus(),

        onFinish: () => form.reset(),
    });
};

// Menutup modal konfirmasi.
const closeModal = () => {
    confirmingUserDeletion.value = false;

    form.clearErrors();
    form.reset();
};
</script>

<template>
    <section class="space-y-5">
        <!-- Informasi Hapus Akun -->
        <header>
            <h2 class="text-lg font-bold text-slate-800">Hapus Akun</h2>

            <p class="mt-2 text-sm leading-relaxed text-slate-500">
                Jika akun Anda dihapus, seluruh data dan informasi yang
                tersimpan pada akun tersebut akan dihapus secara permanen.
                Pastikan Anda telah menyimpan informasi penting sebelum
                melanjutkan proses penghapusan akun.
            </p>
        </header>

        <!-- Tombol Hapus Akun -->
        <DangerButton
            @click="confirmUserDeletion"
            class="inline-flex items-center gap-2"
        >
            <svg
                xmlns="http://www.w3.org/2000/svg"
                class="h-4 w-4"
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

            Hapus Akun
        </DangerButton>

        <!-- Modal Konfirmasi -->
        <Modal :show="confirmingUserDeletion" @close="closeModal">
            <div class="p-6">
                <!-- Judul Modal -->
                <div class="mb-4 flex items-center gap-3">
                    <div
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-600"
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
                                d="M6 7h12m-10 0l1 13h6l1-13M9 7V4h6v3m-4 4v5m2-5v5"
                            />
                        </svg>
                    </div>

                    <div>
                        <h2 class="text-lg font-bold text-slate-800">
                            Konfirmasi Penghapusan Akun
                        </h2>

                        <p class="text-xs text-red-500">
                            Tindakan ini tidak dapat dibatalkan.
                        </p>
                    </div>
                </div>

                <!-- Keterangan -->
                <p class="text-sm leading-relaxed text-slate-600">
                    Apakah Anda yakin ingin menghapus akun ini? Seluruh
                    informasi dan data akun akan dihapus secara permanen.
                    Masukkan kata sandi Anda untuk mengonfirmasi penghapusan.
                </p>

                <!-- Input Kata Sandi -->
                <div class="mt-6">
                    <InputLabel
                        for="password"
                        value="Kata Sandi"
                        class="mb-2 font-semibold text-slate-700"
                    />

                    <TextInput
                        id="password"
                        ref="passwordInput"
                        v-model="form.password"
                        type="password"
                        class="mt-1 block w-full"
                        placeholder="Masukkan kata sandi Anda"
                        @keyup.enter="deleteUser"
                    />

                    <InputError :message="form.errors.password" class="mt-2" />
                </div>

                <!-- Tombol Aksi -->
                <div
                    class="mt-7 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end"
                >
                    <SecondaryButton
                        @click="closeModal"
                        class="justify-center"
                        :disabled="form.processing"
                    >
                        Batal
                    </SecondaryButton>

                    <DangerButton
                        class="justify-center"
                        :class="{ 'opacity-50': form.processing }"
                        :disabled="form.processing"
                        @click="deleteUser"
                    >
                        {{
                            form.processing
                                ? "Sedang Menghapus..."
                                : "Ya, Hapus Akun"
                        }}
                    </DangerButton>
                </div>
            </div>
        </Modal>
    </section>
</template>
