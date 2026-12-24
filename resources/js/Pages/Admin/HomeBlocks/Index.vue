<script setup>
import { Head, router, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import ConfirmModal from '@/Components/Admin/ConfirmModal.vue';
import StatusBadge from '@/Components/Admin/StatusBadge.vue';

defineProps({
    metrics: {
        type: Array,
        default: () => [],
    },
    keywords: {
        type: Array,
        default: () => [],
    },
});

const editingMetricId = ref(null);
const metricForm = useForm({
    target_value: '',
    prefix: '',
    suffix: '+',
    label: '',
    sort_order: 1,
    is_active: true,
});

const startCreateMetric = () => {
    editingMetricId.value = null;
    metricForm.reset();
    metricForm.clearErrors();
};

const editMetric = (m) => {
    editingMetricId.value = m.id;
    metricForm.target_value = m.target_value;
    metricForm.prefix = m.prefix || '';
    metricForm.suffix = m.suffix || '';
    metricForm.label = m.label;
    metricForm.sort_order = m.sort_order;
    metricForm.is_active = Boolean(m.is_active);
};

const submitMetric = () => {
    if (editingMetricId.value) {
        metricForm.put(`/admin/home-blocks/metrics/${editingMetricId.value}`, {
            preserveScroll: true,
            onSuccess: () => startCreateMetric(),
        });
    } else {
        metricForm.post('/admin/home-blocks/metrics', {
            preserveScroll: true,
            onSuccess: () => startCreateMetric(),
        });
    }
};

const editingKeywordId = ref(null);
const keywordForm = useForm({
    word: '',
    sort_order: 1,
    is_active: true,
});

const startCreateKeyword = () => {
    editingKeywordId.value = null;
    keywordForm.reset();
    keywordForm.clearErrors();
};

const editKeyword = (k) => {
    editingKeywordId.value = k.id;
    keywordForm.word = k.word;
    keywordForm.sort_order = k.sort_order;
    keywordForm.is_active = Boolean(k.is_active);
};

const submitKeyword = () => {
    if (editingKeywordId.value) {
        keywordForm.put(`/admin/home-blocks/keywords/${editingKeywordId.value}`, {
            preserveScroll: true,
            onSuccess: () => startCreateKeyword(),
        });
    } else {
        keywordForm.post('/admin/home-blocks/keywords', {
            preserveScroll: true,
            onSuccess: () => startCreateKeyword(),
        });
    }
};

const confirmDelete = ref({ open: false, url: '' });
const askDelete = (url) => {
    confirmDelete.value = { open: true, url };
};
const doDelete = () => {
    router.delete(confirmDelete.value.url, {
        preserveScroll: true,
        onFinish: () => {
            confirmDelete.value.open = false;
        },
    });
};
</script>

<template>
    <Head title="Trang chủ: Chỉ số & Từ khóa" />

    <AdminLayout
        title="Trang chủ: Chỉ số & Dải từ khóa"
        subtitle="Quản lý 4 con số thống kê đếm động và dải chữ chạy ngang (Kinetic Marquee) trên Trang chủ."
    >
        <div class="grid gap-8 lg:grid-cols-12">
            <!-- Metrics -->
            <section class="space-y-4 lg:col-span-7">
                <div class="rounded-3xl bg-white p-6 shadow-xs ring-1 ring-[#E6E4DC]">
                    <h2 class="text-base font-bold">
                        {{ editingMetricId ? 'Cập nhật Chỉ số' : 'Thêm Chỉ số Hiệu suất' }}
                    </h2>

                    <form @submit.prevent="submitMetric" class="mt-4 grid gap-3 sm:grid-cols-4">
                        <div>
                            <label class="block text-xs font-semibold">Tiền tố</label>
                            <input v-model="metricForm.prefix" type="text" placeholder="vd: +" class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3 py-2 text-sm" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold">Số mục tiêu *</label>
                            <input v-model="metricForm.target_value" type="text" required placeholder="150 hoặc 3.8" class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3 py-2 text-sm" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold">Hậu tố</label>
                            <input v-model="metricForm.suffix" type="text" placeholder="+, x, %" class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3 py-2 text-sm" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold">Thứ tự</label>
                            <input v-model.number="metricForm.sort_order" type="number" class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3 py-2 text-sm" />
                        </div>
                        <div class="sm:col-span-4">
                            <label class="block text-xs font-semibold">Mô tả chỉ số *</label>
                            <input v-model="metricForm.label" type="text" required class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3 py-2 text-sm" />
                        </div>
                        <div class="flex items-center justify-between sm:col-span-4">
                            <label class="flex items-center gap-2 text-sm">
                                <input v-model="metricForm.is_active" type="checkbox" class="h-4 w-4 accent-[#0A0A0A]" />
                                Hiển thị ngoài trang chủ
                            </label>
                            <div class="flex gap-2">
                                <button v-if="editingMetricId" type="button" @click="startCreateMetric" class="rounded-full border border-[#D8D5CA] px-4 py-2 text-xs font-semibold">
                                    Hủy sửa
                                </button>
                                <button type="submit" :disabled="metricForm.processing" class="rounded-full bg-[#0A0A0A] px-5 py-2 text-xs font-bold text-white">
                                    {{ editingMetricId ? 'Cập nhật' : 'Thêm chỉ số' }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="rounded-3xl bg-white p-6 shadow-xs ring-1 ring-[#E6E4DC]">
                    <h3 class="mb-4 text-sm font-bold uppercase tracking-wider text-[#727067]">Danh sách chỉ số ({{ metrics.length }})</h3>
                    <div class="divide-y divide-[#F0EEE6]">
                        <div v-for="m in metrics" :key="m.id" class="flex items-center justify-between gap-4 py-3">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="text-xl font-extrabold">{{ m.prefix }}{{ m.target_value }}{{ m.suffix }}</span>
                                    <StatusBadge :status="Boolean(m.is_active)" />
                                    <span class="text-xs text-[#8E8B80]">#{{ m.sort_order }}</span>
                                </div>
                                <p class="mt-0.5 text-xs text-[#4A4A4A]">{{ m.label }}</p>
                            </div>
                            <div class="flex shrink-0 gap-2">
                                <button type="button" @click="editMetric(m)" class="rounded-lg border border-[#D8D5CA] px-3 py-1.5 text-xs font-semibold hover:border-[#0A0A0A]">Sửa</button>
                                <button type="button" @click="askDelete(`/admin/home-blocks/metrics/${m.id}`)" class="rounded-lg border border-red-200 px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-50">Xóa</button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Ticker Keywords -->
            <section class="space-y-4 lg:col-span-5">
                <div class="rounded-3xl bg-white p-6 shadow-xs ring-1 ring-[#E6E4DC]">
                    <h2 class="text-base font-bold">
                        {{ editingKeywordId ? 'Cập nhật Từ khóa' : 'Thêm Từ khóa chạy chữ' }}
                    </h2>

                    <form @submit.prevent="submitKeyword" class="mt-4 space-y-3">
                        <div class="grid gap-3 sm:grid-cols-3">
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-semibold">Từ khóa *</label>
                                <input v-model="keywordForm.word" type="text" required placeholder="Chiến lược..." class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3 py-2 text-sm" />
                            </div>
                            <div>
                                <label class="block text-xs font-semibold">Thứ tự</label>
                                <input v-model.number="keywordForm.sort_order" type="number" class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3 py-2 text-sm" />
                            </div>
                        </div>
                        <div class="flex items-center justify-between">
                            <label class="flex items-center gap-2 text-sm">
                                <input v-model="keywordForm.is_active" type="checkbox" class="h-4 w-4 accent-[#0A0A0A]" />
                                Hiển thị
                            </label>
                            <div class="flex gap-2">
                                <button v-if="editingKeywordId" type="button" @click="startCreateKeyword" class="rounded-full border border-[#D8D5CA] px-3 py-1.5 text-xs font-semibold">
                                    Hủy
                                </button>
                                <button type="submit" :disabled="keywordForm.processing" class="rounded-full bg-[#0A0A0A] px-4 py-2 text-xs font-bold text-white">
                                    {{ editingKeywordId ? 'Lưu' : 'Thêm' }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="rounded-3xl bg-white p-6 shadow-xs ring-1 ring-[#E6E4DC]">
                    <h3 class="mb-4 text-sm font-bold uppercase tracking-wider text-[#727067]">Dải từ khóa ({{ keywords.length }})</h3>
                    <div class="divide-y divide-[#F0EEE6]">
                        <div v-for="k in keywords" :key="k.id" class="flex items-center justify-between gap-3 py-2.5">
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-bold">{{ k.word }}</span>
                                <StatusBadge :status="Boolean(k.is_active)" />
                            </div>
                            <div class="flex gap-2">
                                <button type="button" @click="editKeyword(k)" class="rounded-lg border border-[#D8D5CA] px-2.5 py-1 text-xs font-semibold">Sửa</button>
                                <button type="button" @click="askDelete(`/admin/home-blocks/keywords/${k.id}`)" class="rounded-lg border border-red-200 px-2.5 py-1 text-xs font-semibold text-red-600">Xóa</button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <ConfirmModal :open="confirmDelete.open" @close="confirmDelete.open = false" @confirm="doDelete" />
    </AdminLayout>
</template>

