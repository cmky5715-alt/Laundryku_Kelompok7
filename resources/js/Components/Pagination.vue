<script setup>
import { Link } from "@inertiajs/vue3";

defineProps({
    links: {
        type: Array,
        default: () => [],
    },
});
</script>

<template>
    <nav v-if="links.length > 3" class="mt-5 flex flex-wrap gap-1">
        <template v-for="(link, index) in links" :key="index">
            <span
                v-if="!link.url"
                class="rounded-lg px-3 py-2 text-sm text-gray-400"
                v-html="link.label"
            />

            <Link
                v-else
                :href="link.url"
                preserve-scroll
                class="rounded-lg border px-3 py-2 text-sm transition"
                :class="
                    link.active
                        ? 'border-blue-600 bg-blue-600 text-white'
                        : 'border-gray-200 bg-white text-gray-600 hover:bg-blue-50'
                "
                v-html="link.label"
            />
        </template>
    </nav>
</template>
