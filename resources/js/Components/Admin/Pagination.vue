<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    links: {
        type: Array,
        default: () => [],
    },
});

const isPrevious = (label, idx) =>
    idx === 0 || String(label).toLowerCase().includes('previous');

const isNext = (label, idx, total) =>
    idx === total - 1 || String(label).toLowerCase().includes('next');
</script>

<template>
    <nav v-if="links && links.length > 3" class="mt-8 flex flex-wrap items-center justify-center gap-2" aria-label="Phân trang">
        <template v-for="(link, idx) in links" :key="idx">
            <Link
                v-if="link.url"
                :href="link.url"
                preserve-scroll
                :aria-label="isPrevious(link.label, idx) ? 'Trang trước' : isNext(link.label, idx, links.length) ? 'Trang sau' : `Trang ${link.label}`"
                :class="[
                    'inline-flex h-11 min-w-[44px] items-center justify-center rounded-full border px-3.5 text-sm font-semibold transition duration-200',
                    link.active
                        ? 'border-[#0A0A0A] bg-[#0A0A0A] text-white'
                        : 'border-[#CFCCC0] bg-white text-[#0A0A0A] hover:-translate-y-0.5 hover:border-[#0A0A0A] hover:bg-[#0A0A0A] hover:text-white',
                ]"
            >
                <svg v-if="isPrevious(link.label, idx)" class="h-4 w-4" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                    <path d="M13 8H3m0 0 4-4M3 8l4 4" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                <svg v-else-if="isNext(link.label, idx, links.length)" class="h-4 w-4" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                    <path d="M3 8h10m0 0L9 4m4 4-4 4" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                <span v-else>{{ link.label }}</span>
            </Link>

            <span
                v-else
                aria-disabled="true"
                class="inline-flex h-11 min-w-[44px] cursor-not-allowed items-center justify-center rounded-full border border-[#CFCCC0] bg-white px-3.5 text-sm font-semibold text-[#0A0A0A] opacity-35"
            >
                <svg v-if="isPrevious(link.label, idx)" class="h-4 w-4" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                    <path d="M13 8H3m0 0 4-4M3 8l4 4" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                <svg v-else-if="isNext(link.label, idx, links.length)" class="h-4 w-4" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                    <path d="M3 8h10m0 0L9 4m4 4-4 4" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                <span v-else>{{ link.label }}</span>
            </span>
        </template>
    </nav>
</template>

