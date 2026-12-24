<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import ImagePicker from '@/Components/Admin/ImagePicker.vue';
import HighlightInput from '@/Components/Admin/HighlightInput.vue';

const props = defineProps({
    settings: { type: Array, default: () => [] },
});

const tab = ref('brand');

const initialMap = {};
props.settings.forEach((s) => {
    initialMap[s.key] = s.value;
});

const form = useForm({
    settings: initialMap,
});

const groups = [
    { key: 'brand', label: 'Thương hiệu & Logo' },
    { key: 'header', label: 'Header & Menu' },
    { key: 'prefooter', label: 'Pre-footer CTA' },
    { key: 'footer', label: 'Footer & Liên hệ' },
    { key: 'consult_modal', label: 'Modal Tư vấn' },
];

const settingsByGroup = computed(() => {
    return props.settings.filter((s) => s.group === tab.value && s.key !== 'nav_items' && s.key !== 'prefooter_headline');
});

const addNavItem = () => {
    if (!Array.isArray(form.settings.nav_items)) form.settings.nav_items = [];
    form.settings.nav_items.push({ label: 'Mục mới', route: '', url: '/', visible: true });
};

const removeNavItem = (idx) => {
    form.settings.nav_items.splice(idx, 1);
};

const moveNav = (idx, dir) => {
    const arr = form.settings.nav_items;
    const target = idx + dir;
    if (target < 0 || target >= arr.length) return;
    [arr[idx], arr[target]] = [arr[target], arr[idx]];
};

const save = () => {
    form.put('/admin/settings', { preserveScroll: true });
};
</script>

<template>
    <Head title="Cấu hình Chung & Giao diện" />

    <AdminLayout
        title="Cấu hình Chung & Giao diện"
        subtitle="Chỉnh sửa Logo, Menu điều hướng, Pre-footer, Footer, thông tin liên hệ và Modal Tư vấn."
    >
        <div class="mb-6 flex flex-wrap gap-2">
            <button
                v-for="g in groups"
                :key="g.key"
                type="button"
                @click="tab = g.key"
                :class="[
                    'rounded-full px-4 py-2 text-sm font-semibold transition',
                    tab === g.key ? 'bg-[#0A0A0A] text-white' : 'bg-white text-[#4A4A4A] ring-1 ring-[#E6E4DC]',
                ]"
            >
                {{ g.label }}
            </button>
        </div>

        <form @submit.prevent="save" class="space-y-6">
            <section class="space-y-4 rounded-3xl bg-white p-6 shadow-xs ring-1 ring-[#E6E4DC]">
                <template v-for="item in settingsByGroup" :key="item.key">
                    <ImagePicker
                        v-if="item.type === 'image'"
                        v-model="form.settings[item.key]"
                        :label="item.label"
                        folder="brand"
                    />
                    <div v-else-if="item.type === 'textarea'">
                        <label class="block text-sm font-semibold text-[#0A0A0A]">{{ item.label }}</label>
                        <textarea
                            v-model="form.settings[item.key]"
                            rows="3"
                            class="mt-1.5 w-full rounded-xl border border-[#D8D5CA] px-3.5 py-2.5 text-sm outline-none focus:border-[#0A0A0A]"
                        />
                    </div>
                    <div v-else>
                        <label class="block text-sm font-semibold text-[#0A0A0A]">{{ item.label }}</label>
                        <input
                            v-model="form.settings[item.key]"
                            type="text"
                            class="mt-1.5 w-full rounded-xl border border-[#D8D5CA] px-3.5 py-2.5 text-sm outline-none focus:border-[#0A0A0A]"
                        />
                    </div>
                </template>

                <!-- Special: Prefooter highlight input -->
                <HighlightInput
                    v-if="tab === 'prefooter'"
                    v-model="form.settings.prefooter_headline"
                    label="Tiêu đề Pre-footer (dùng [[...]] để tô vàng)"
                />

                <!-- Special: Header Navigation Menu Builder -->
                <div v-if="tab === 'header'" class="pt-2">
                    <div class="mb-3 flex items-center justify-between">
                        <div>
                            <h3 class="text-sm font-bold">Menu điều hướng (Header, Mobile & Footer)</h3>
                            <p class="text-xs text-[#727067]">Thay đổi tên hiển thị, đường dẫn hoặc ẩn/hiện từng mục menu.</p>
                        </div>
                        <button type="button" @click="addNavItem" class="rounded-full border border-[#0A0A0A] px-3 py-1 text-xs font-bold">
                            + Thêm mục
                        </button>
                    </div>

                    <div class="space-y-2">
                        <div
                            v-for="(nav, idx) in form.settings.nav_items"
                            :key="idx"
                            class="grid items-center gap-2 rounded-2xl border border-[#E6E4DC] bg-[#FAF9F5] p-3 sm:grid-cols-12"
                        >
                            <input v-model="nav.label" type="text" placeholder="Tên mục" class="rounded-xl border border-[#D8D5CA] bg-white px-3 py-2 text-xs font-semibold sm:col-span-4" />
                            <input v-model="nav.url" type="text" placeholder="/duong-dan" class="rounded-xl border border-[#D8D5CA] bg-white px-3 py-2 text-xs sm:col-span-4" />
                            <label class="flex items-center gap-1.5 text-xs font-medium sm:col-span-2">
                                <input v-model="nav.visible" type="checkbox" class="h-4 w-4 accent-[#0A0A0A]" />
                                Hiển thị
                            </label>
                            <div class="flex justify-end gap-1 sm:col-span-2">
                                <button type="button" @click="moveNav(idx, -1)" class="rounded-lg border border-[#D8D5CA] bg-white px-2 py-1 text-xs">↑</button>
                                <button type="button" @click="moveNav(idx, 1)" class="rounded-lg border border-[#D8D5CA] bg-white px-2 py-1 text-xs">↓</button>
                                <button type="button" @click="removeNavItem(idx)" class="rounded-lg border border-red-200 bg-white px-2 py-1 text-xs text-red-600">✕</button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <div class="flex justify-end">
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="rounded-full bg-[#0A0A0A] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#222] disabled:opacity-60"
                >
                    {{ form.processing ? 'Đang lưu...' : 'Lưu tất cả cấu hình' }}
                </button>
            </div>
        </form>
    </AdminLayout>
</template>

