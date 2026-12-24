<script setup>
import { Head } from '@inertiajs/vue3';

defineProps({
    stats: {
        type: Array,
        default: () => [],
    },
    modules: {
        type: Array,
        default: () => [],
    },
});
</script>

<template>
    <Head title="Bảng điều khiển" />

    <div class="min-h-screen bg-[#FAF9F5] text-[#0A0A0A]">
        <header class="border-b border-[#E6E4DC] bg-white">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">
                <div class="flex items-center gap-3">
                    <img
                        src="/assets/images/logo.jpg"
                        alt="Bee Agency"
                        class="h-10 w-10 rounded-xl border border-black/10 object-cover"
                    />
                    <div>
                        <span class="block text-base font-extrabold tracking-tight">
                            Bee <span class="font-medium text-[#4A4A4A]">Admin</span>
                        </span>
                        <span class="block text-xs text-[#727067]">Vue 3 + Inertia.js</span>
                    </div>
                </div>

                <a
                    href="/"
                    class="inline-flex items-center gap-2 rounded-full border border-[#CFCCC0] px-4 py-2 text-sm font-semibold transition hover:border-[#0A0A0A] hover:bg-[#0A0A0A] hover:text-white"
                >
                    Xem trang khách hàng
                </a>
            </div>
        </header>

        <main class="mx-auto max-w-7xl px-6 py-10">
            <div class="mb-8">
                <span
                    class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[0.14em] text-[#0A0A0A]"
                >
                    <span class="h-2 w-2 rounded-full bg-[#F4C414]"></span>
                    Hệ thống quản trị
                </span>
                <h1 class="mt-2 text-3xl font-extrabold tracking-tight">
                    Tổng quan nội dung Bee Agency
                </h1>
                <p class="mt-2 text-sm text-[#4A4A4A]">
                    Khu vực quản trị sử dụng Vue 3 + Inertia.js. Giao diện khách hàng sử dụng Laravel Blade tại các
                    route công khai.
                </p>
            </div>

            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <div
                    v-for="stat in stats"
                    :key="stat.label"
                    class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-[#E6E4DC]"
                >
                    <div class="text-3xl font-extrabold tracking-tight">{{ stat.value }}</div>
                    <div class="mt-1 text-sm text-[#4A4A4A]">{{ stat.label }}</div>
                </div>
            </div>

            <section class="mt-10">
                <h2 class="mb-4 text-lg font-bold">Các phân hệ sẵn sàng phát triển</h2>
                <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                    <div
                        v-for="mod in modules"
                        :key="mod.title"
                        class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-[#E6E4DC]"
                    >
                        <div class="flex items-center justify-between gap-3">
                            <h3 class="text-base font-bold">{{ mod.title }}</h3>
                            <span
                                class="rounded-full bg-[#FCE98B] px-3 py-1 text-xs font-semibold text-[#0A0A0A]"
                            >
                                {{ mod.badge }}
                            </span>
                        </div>
                        <p class="mt-2 text-sm text-[#4A4A4A]">{{ mod.description }}</p>
                    </div>
                </div>
            </section>
        </main>
    </div>
</template>

