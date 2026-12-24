<script setup>
import { Head, router, useForm } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import HighlightInput from '@/Components/Admin/HighlightInput.vue';
import ImagePicker from '@/Components/Admin/ImagePicker.vue';
import ConfirmModal from '@/Components/Admin/ConfirmModal.vue';
import StatusBadge from '@/Components/Admin/StatusBadge.vue';

const props = defineProps({
    pages: { type: Array, default: () => [] },
    activeKey: { type: String, default: 'home' },
    metrics: { type: Array, default: () => [] },
    keywords: { type: Array, default: () => [] },
    coreValues: { type: Array, default: () => [] },
    teamMembers: { type: Array, default: () => [] },
    partners: { type: Array, default: () => [] },
});

const selectedKey = ref(props.activeKey || 'home');
const openSections = ref({
    hero: false,
    sections: false,
    metrics: false,
    keywords: false,
    values: false,
    team: false,
    partners: false,
    seo: false,
});

const toggleSection = (key) => {
    openSections.value[key] = !openSections.value[key];
};

const toggleLabel = (key) => (openSections.value[key] ? 'Thu gọn −' : 'Chỉnh sửa +');

const currentPage = computed(() => {
    return props.pages.find((p) => p.page_key === selectedKey.value) || props.pages[0];
});

const buildFormData = (p) => {
    const lines = Array.isArray(p?.hero_lines) ? [...p.hero_lines] : ['', '', ''];
    while (lines.length < 3) lines.push('');
    return {
        seo_title: p?.seo_title || '',
        seo_description: p?.seo_description || '',
        hero_lines: lines.slice(0, 3),
        hero_description: p?.hero_description || '',
        hero_image: p?.hero_image || '',
        hero_image_alt: p?.hero_image_alt || '',
        sections: { ...(p?.sections || {}) },
    };
};

const form = useForm(buildFormData(currentPage.value));

const heroTitleText = computed({
    get: () => (form.hero_lines || []).filter((l) => l !== null && l !== undefined).join('\n'),
    set: (val) => {
        form.hero_lines = String(val || '').split('\n');
    },
});

const selectPage = (key) => {
    selectedKey.value = key;
    Object.keys(openSections.value).forEach((k) => {
        openSections.value[k] = false;
    });
    const found = props.pages.find((p) => p.page_key === key);
    const data = buildFormData(found);
    form.defaults(data);
    form.reset();
    form.clearErrors();

    if (typeof window !== 'undefined') {
        window.history.replaceState({}, '', `/admin/pages?page=${encodeURIComponent(key)}`);
    }
};

watch(
    () => props.pages,
    () => {
        const found = props.pages.find((p) => p.page_key === selectedKey.value);
        if (found) {
            const data = buildFormData(found);
            form.defaults(data);
            form.reset();
        }
    }
);

const sectionFieldMap = {
    home: [
        { key: 'manifesto_eyebrow', label: 'Nhãn mục Tuyên ngôn (Eyebrow)' },
        { key: 'manifesto_text', label: 'Nội dung Tuyên ngôn (Scroll-scrub)', type: 'highlight-textarea' },
        { key: 'projects_eyebrow', label: 'Tiêu đề mục Dự án tiêu biểu' },
        { key: 'projects_cta', label: 'Nút xem tất cả Dự án' },
        { key: 'services_eyebrow', label: 'Tiêu đề mục Năng lực cốt lõi' },
        { key: 'services_cta', label: 'Nút khám phá Dịch vụ' },
        { key: 'news_eyebrow', label: 'Tiêu đề mục Góc nhìn & Phân tích' },
        { key: 'news_cta', label: 'Nút xem tất cả bài viết' },
    ],
    about: [
        { key: 'philosophy_eyebrow', label: 'Nhãn mục Triết lý vận hành' },
        { key: 'philosophy_text', label: 'Nội dung Triết lý (Scroll-scrub)', type: 'highlight-textarea' },
        { key: 'team_eyebrow', label: 'Tiêu đề mục Ban điều hành' },
        { key: 'partners_eyebrow', label: 'Nhãn mục Đối tác (Eyebrow)' },
        { key: 'partners_title', label: 'Tiêu đề lớn Đối tác đồng hành' },
    ],
    projects: [
        { key: 'detail_step_1_title', label: 'Tiêu đề mục 01 (Trang chi tiết dự án)' },
        { key: 'detail_step_2_title', label: 'Tiêu đề mục 02 (Trang chi tiết dự án)' },
        { key: 'detail_step_3_title', label: 'Tiêu đề mục 03 (Trang chi tiết dự án)' },
        { key: 'related_eyebrow', label: 'Tiêu đề mục Dự án liên quan' },
        { key: 'related_cta', label: 'Nút Xem tất cả dự án' },
    ],
    services: [
        { key: 'services_eyebrow', label: 'Tiêu đề cột Năng lực cốt lõi' },
        { key: 'process_eyebrow', label: 'Nhãn mục Quy trình làm việc' },
        { key: 'process_title', label: 'Tiêu đề Quy trình hợp tác 4 bước' },
    ],
    news: [
        { key: 'featured_badge', label: 'Nhãn Bài viết nổi bật' },
        { key: 'related_eyebrow', label: 'Tiêu đề mục Bài viết liên quan' },
        { key: 'related_cta', label: 'Nút Xem tất cả bài viết' },
    ],
    careers: [
        { key: 'benefits_eyebrow', label: 'Nhãn mục Quyền lợi' },
        { key: 'benefits_title', label: 'Tiêu đề Quyền lợi & Văn hóa' },
        { key: 'jobs_eyebrow', label: 'Tiêu đề mục Vị trí tuyển dụng' },
        { key: 'apply_button_text', label: 'Chữ trên nút Ứng tuyển' },
        { key: 'apply_modal_eyebrow', label: 'Nhãn đầu Modal Ứng tuyển' },
        { key: 'apply_success_message', label: 'Thông báo gửi hồ sơ thành công', type: 'textarea' },
    ],
};

const activeSectionFields = computed(() => sectionFieldMap[selectedKey.value] || []);

const savePage = () => {
    form.put(`/admin/pages/${selectedKey.value}`, {
        preserveScroll: true,
        preserveState: true,
    });
};

// --- Home: Metrics ---
const editingMetricId = ref(null);
const metricForm = useForm({
    target_value: '',
    prefix: '',
    suffix: '+',
    label: '',
    sort_order: 1,
    is_active: true,
});
const resetMetric = () => { editingMetricId.value = null; metricForm.reset(); metricForm.clearErrors(); };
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
    const opts = { preserveScroll: true, preserveState: true, onSuccess: resetMetric };
    if (editingMetricId.value) {
        metricForm.put(`/admin/home-blocks/metrics/${editingMetricId.value}`, opts);
    } else {
        metricForm.post('/admin/home-blocks/metrics', opts);
    }
};

// --- Home: Keywords ---
const editingKeywordId = ref(null);
const keywordForm = useForm({ word: '', sort_order: 1, is_active: true });
const resetKeyword = () => { editingKeywordId.value = null; keywordForm.reset(); keywordForm.clearErrors(); };
const editKeyword = (k) => {
    editingKeywordId.value = k.id;
    keywordForm.word = k.word;
    keywordForm.sort_order = k.sort_order;
    keywordForm.is_active = Boolean(k.is_active);
};
const submitKeyword = () => {
    const opts = { preserveScroll: true, preserveState: true, onSuccess: resetKeyword };
    if (editingKeywordId.value) {
        keywordForm.put(`/admin/home-blocks/keywords/${editingKeywordId.value}`, opts);
    } else {
        keywordForm.post('/admin/home-blocks/keywords', opts);
    }
};

// --- About: Core Values ---
const editingValueId = ref(null);
const valueForm = useForm({ number_label: '01', title: '', description: '', sort_order: 1, is_active: true });
const resetValue = () => { editingValueId.value = null; valueForm.reset(); };
const editValue = (v) => {
    editingValueId.value = v.id;
    valueForm.number_label = v.number_label;
    valueForm.title = v.title;
    valueForm.description = v.description;
    valueForm.sort_order = v.sort_order;
    valueForm.is_active = Boolean(v.is_active);
};
const submitValue = () => {
    const opts = { preserveScroll: true, preserveState: true, onSuccess: resetValue };
    if (editingValueId.value) {
        valueForm.put(`/admin/about/values/${editingValueId.value}`, opts);
    } else {
        valueForm.post('/admin/about/values', opts);
    }
};

// --- About: Team Members ---
const editingMemberId = ref(null);
const memberForm = useForm({ name: '', role: '', bio: '', photo: '', sort_order: 1, is_active: true });
const resetMember = () => { editingMemberId.value = null; memberForm.reset(); };
const editMember = (m) => {
    editingMemberId.value = m.id;
    memberForm.name = m.name;
    memberForm.role = m.role;
    memberForm.bio = m.bio;
    memberForm.photo = m.photo || '';
    memberForm.sort_order = m.sort_order;
    memberForm.is_active = Boolean(m.is_active);
};
const submitMember = () => {
    const opts = { preserveScroll: true, preserveState: true, onSuccess: resetMember };
    if (editingMemberId.value) {
        memberForm.put(`/admin/about/members/${editingMemberId.value}`, opts);
    } else {
        memberForm.post('/admin/about/members', opts);
    }
};

// --- About: Partners ---
const editingPartnerId = ref(null);
const partnerForm = useForm({ name: '', logo: '', website_url: '', sort_order: 1, is_active: true });
const resetPartner = () => { editingPartnerId.value = null; partnerForm.reset(); };
const editPartner = (p) => {
    editingPartnerId.value = p.id;
    partnerForm.name = p.name;
    partnerForm.logo = p.logo || '';
    partnerForm.website_url = p.website_url || '';
    partnerForm.sort_order = p.sort_order;
    partnerForm.is_active = Boolean(p.is_active);
};
const submitPartner = () => {
    const opts = { preserveScroll: true, preserveState: true, onSuccess: resetPartner };
    if (editingPartnerId.value) {
        partnerForm.put(`/admin/about/partners/${editingPartnerId.value}`, opts);
    } else {
        partnerForm.post('/admin/about/partners', opts);
    }
};

// --- Delete Confirm ---
const confirmDelete = ref({ open: false, url: '' });
const askDelete = (url) => { confirmDelete.value = { open: true, url }; };
const doDelete = () => {
    router.delete(confirmDelete.value.url, {
        preserveScroll: true,
        preserveState: true,
        onFinish: () => { confirmDelete.value.open = false; },
    });
};
</script>

<template>

    <Head title="Nội dung trang" />

    <AdminLayout title="Nội dung trang"
        subtitle="Chỉnh sửa toàn bộ nội dung, các khối thành phần và SEO cho từng trang trên website.">
        <!-- Single Clean Horizontal Page Bar -->
        <div class="mb-6 rounded-2xl bg-white px-5 shadow-xs ring-1 ring-[#E6E4DC]">
            <nav class="flex gap-6 overflow-x-auto" aria-label="Chọn trang">
                <button v-for="p in pages" :key="p.page_key" type="button" @click="selectPage(p.page_key)" :class="[
                    'cursor-pointer shrink-0 border-b-2 py-4 text-sm font-semibold transition',
                    selectedKey === p.page_key
                        ? 'border-[#0A0A0A] text-[#0A0A0A]'
                        : 'border-transparent text-[#727067] hover:text-[#0A0A0A]',
                ]">
                    {{ p.page_name }}
                </button>
            </nav>
        </div>

        <div v-if="currentPage" class="space-y-3">
            <!-- Hero Section -->
            <section class="overflow-hidden rounded-2xl bg-white shadow-xs ring-1 ring-[#E6E4DC]">
                <button type="button" @click="toggleSection('hero')"
                    class="flex w-full cursor-pointer items-center justify-between gap-4 px-6 py-4 text-left transition hover:bg-[#FAF9F5]/60">
                    <h2 class="text-sm font-bold text-[#0A0A0A]">Phần mở đầu</h2>
                    <span class="shrink-0 text-xs font-bold text-[#727067]">{{ toggleLabel('hero') }}</span>
                </button>

                <div v-if="openSections.hero" class="border-t border-[#F0EEE6] px-6 py-5">
                    <p class="mb-4 text-xs text-[#727067]">
                        Bôi đen cụm từ rồi nhấn nút Đánh dấu vàng để chữ chuyển màu vàng nổi bật.
                    </p>
                    <div>
                        <HighlightInput v-model="heroTitleText" label="Tiêu đề Hero" :multiline="true" :rows="3" />
                    </div>

                    <div class="mt-4">
                        <label class="block text-sm font-semibold text-[#0A0A0A]">Đoạn mô tả Hero</label>
                        <textarea v-model="form.hero_description" rows="3"
                            class="mt-1.5 w-full rounded-xl border border-[#D8D5CA] px-3.5 py-2.5 text-sm outline-none focus:border-[#0A0A0A]" />
                    </div>

                    <div v-if="selectedKey === 'home'" class="mt-4 grid gap-4 md:grid-cols-2">
                        <div class="space-y-3 rounded-2xl bg-[#FAF9F5] p-4 ring-1 ring-[#E6E4DC]">
                            <div>
                                <label class="block text-sm font-semibold text-[#0A0A0A]">Nút CTA chính</label>
                                <input v-model="form.sections.hero_primary_cta" type="text"
                                    class="mt-1.5 w-full rounded-xl border border-[#D8D5CA] bg-white px-3.5 py-2.5 text-sm outline-none focus:border-[#0A0A0A]" />
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-[#4A4A4A]">Đường dẫn nút CTA chính (tùy
                                    chọn)</label>
                                <input v-model="form.sections.hero_primary_cta_url" type="text"
                                    placeholder="Để trống để mở Form tư vấn, hoặc /dich-vu, https://..."
                                    class="mt-1 w-full rounded-xl border border-[#D8D5CA] bg-white px-3.5 py-2 text-xs outline-none focus:border-[#0A0A0A]" />
                            </div>
                        </div>
                        <div class="space-y-3 rounded-2xl bg-[#FAF9F5] p-4 ring-1 ring-[#E6E4DC]">
                            <div>
                                <label class="block text-sm font-semibold text-[#0A0A0A]">Nút CTA phụ</label>
                                <input v-model="form.sections.hero_secondary_cta" type="text"
                                    class="mt-1.5 w-full rounded-xl border border-[#D8D5CA] bg-white px-3.5 py-2.5 text-sm outline-none focus:border-[#0A0A0A]" />
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-[#4A4A4A]">Đường dẫn nút CTA phụ (tùy
                                    chọn)</label>
                                <input v-model="form.sections.hero_secondary_cta_url" type="text"
                                    placeholder="Mặc định /du-an (hoặc #consultationModal để mở Form)"
                                    class="mt-1 w-full rounded-xl border border-[#D8D5CA] bg-white px-3.5 py-2 text-xs outline-none focus:border-[#0A0A0A]" />
                            </div>
                        </div>
                    </div>

                    <div v-else class="mt-4 grid gap-4 md:grid-cols-2">
                        <ImagePicker v-model="form.hero_image" label="Ảnh banner Hero" folder="heroes" />
                        <div>
                            <label class="block text-sm font-semibold text-[#0A0A0A]">Mô tả ảnh (Alt Text)</label>
                            <input v-model="form.hero_image_alt" type="text"
                                class="mt-2 w-full rounded-xl border border-[#D8D5CA] px-3.5 py-2.5 text-sm outline-none focus:border-[#0A0A0A]" />
                        </div>
                    </div>
                </div>
            </section>

            <!-- Page Sections (Manifesto, Headings, CTAs) -->
            <section class="overflow-hidden rounded-2xl bg-white shadow-xs ring-1 ring-[#E6E4DC]">
                <button type="button" @click="toggleSection('sections')"
                    class="flex w-full cursor-pointer items-center justify-between gap-4 px-6 py-4 text-left transition hover:bg-[#FAF9F5]/60">
                    <h2 class="text-sm font-bold text-[#0A0A0A]">
                        {{ selectedKey === 'home' ? 'Tuyên ngôn & Tiêu đề các mục' : selectedKey === 'about' ?
                            'Triết lý vận hành & Tiêu đề mục' : 'Nội dung các khối & Nút CTA' }}
                    </h2>
                    <span class="shrink-0 text-xs font-bold text-[#727067]">{{ toggleLabel('sections') }}</span>
                </button>

                <div v-if="openSections.sections" class="border-t border-[#F0EEE6] px-6 py-5">
                    <div class="grid gap-4 md:grid-cols-2">
                        <div v-for="field in activeSectionFields" :key="field.key"
                            :class="field.type === 'highlight-textarea' || field.type === 'textarea' ? 'md:col-span-2' : ''">
                            <HighlightInput v-if="field.type === 'highlight-textarea'"
                                v-model="form.sections[field.key]" :label="field.label" :multiline="true" :rows="3" />
                            <div v-else-if="field.type === 'textarea'">
                                <label class="block text-sm font-semibold text-[#0A0A0A]">{{ field.label }}</label>
                                <textarea v-model="form.sections[field.key]" rows="2"
                                    class="mt-1.5 w-full rounded-xl border border-[#D8D5CA] px-3.5 py-2.5 text-sm outline-none focus:border-[#0A0A0A]" />
                            </div>
                            <div v-else>
                                <label class="block text-sm font-semibold text-[#0A0A0A]">{{ field.label }}</label>
                                <input v-model="form.sections[field.key]" type="text"
                                    class="mt-1.5 w-full rounded-xl border border-[#D8D5CA] px-3.5 py-2.5 text-sm outline-none focus:border-[#0A0A0A]" />
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Home Only: Metrics -->
            <section v-if="selectedKey === 'home'"
                class="overflow-hidden rounded-2xl bg-white shadow-xs ring-1 ring-[#E6E4DC]">
                <button type="button" @click="toggleSection('metrics')"
                    class="flex w-full cursor-pointer items-center justify-between gap-4 px-6 py-4 text-left transition hover:bg-[#FAF9F5]/60">
                    <h2 class="text-sm font-bold text-[#0A0A0A]">Chỉ số hiệu suất</h2>
                    <span class="shrink-0 text-xs font-bold text-[#727067]">{{ toggleLabel('metrics') }}</span>
                </button>

                <div v-if="openSections.metrics" class="border-t border-[#F0EEE6] px-6 py-5">
                    <div class="grid gap-6 lg:grid-cols-12">
                        <form @submit.prevent="submitMetric"
                            class="space-y-3 rounded-2xl bg-[#FAF9F5] p-4 ring-1 ring-[#E6E4DC] lg:col-span-5">
                            <h3 class="text-xs font-bold uppercase tracking-wider text-[#727067]">
                                {{ editingMetricId ? 'Sửa chỉ số' : 'Thêm chỉ số mới' }}
                            </h3>
                            <div class="grid grid-cols-2 gap-2.5">
                                <div>
                                    <label class="block text-xs font-semibold">Tiền tố</label>
                                    <input v-model="metricForm.prefix" type="text" placeholder="+"
                                        class="mt-1 w-full rounded-xl border border-[#D8D5CA] bg-white px-3 py-2 text-sm" />
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold">Số mục tiêu *</label>
                                    <input v-model="metricForm.target_value" type="text" required placeholder="150"
                                        class="mt-1 w-full rounded-xl border border-[#D8D5CA] bg-white px-3 py-2 text-sm" />
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold">Hậu tố</label>
                                    <input v-model="metricForm.suffix" type="text" placeholder="+, x, %"
                                        class="mt-1 w-full rounded-xl border border-[#D8D5CA] bg-white px-3 py-2 text-sm" />
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold">Thứ tự</label>
                                    <input v-model.number="metricForm.sort_order" type="number"
                                        class="mt-1 w-full rounded-xl border border-[#D8D5CA] bg-white px-3 py-2 text-sm" />
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold">Mô tả chỉ số *</label>
                                <textarea v-model="metricForm.label" rows="2" required
                                    class="mt-1 w-full rounded-xl border border-[#D8D5CA] bg-white px-3 py-2 text-sm" />
                            </div>
                            <div class="flex items-center justify-between pt-1">
                                <label class="flex items-center gap-2 text-xs font-medium">
                                    <input v-model="metricForm.is_active" type="checkbox"
                                        class="h-4 w-4 accent-[#0A0A0A]" />
                                    Hiển thị
                                </label>
                                <div class="flex gap-2">
                                    <button v-if="editingMetricId" type="button" @click="resetMetric"
                                        class="rounded-full border border-[#D8D5CA] bg-white px-3.5 py-1.5 text-xs font-semibold">Hủy</button>
                                    <button type="submit" :disabled="metricForm.processing"
                                        class="rounded-full bg-[#0A0A0A] px-4 py-1.5 text-xs font-bold text-white">Lưu</button>
                                </div>
                            </div>
                        </form>

                        <div class="divide-y divide-[#F0EEE6] lg:col-span-7">
                            <div v-for="m in metrics" :key="m.id"
                                class="flex items-center justify-between gap-4 py-3 first:pt-0 last:pb-0">
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        <span class="text-lg font-extrabold">{{ m.prefix }}{{ m.target_value }}{{
                                            m.suffix }}</span>
                                        <StatusBadge :status="Boolean(m.is_active)" />
                                    </div>
                                    <p class="mt-0.5 text-xs text-[#4A4A4A]">{{ m.label }}</p>
                                </div>
                                <div class="flex shrink-0 gap-2">
                                    <button type="button" @click="editMetric(m)"
                                        class="rounded-lg border border-[#D8D5CA] px-2.5 py-1 text-xs font-semibold">Sửa</button>
                                    <button type="button" @click="askDelete(`/admin/home-blocks/metrics/${m.id}`)"
                                        class="rounded-lg border border-red-200 px-2.5 py-1 text-xs font-semibold text-red-600">Xóa</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Home Only: Keywords -->
            <section v-if="selectedKey === 'home'"
                class="overflow-hidden rounded-2xl bg-white shadow-xs ring-1 ring-[#E6E4DC]">
                <button type="button" @click="toggleSection('keywords')"
                    class="flex w-full cursor-pointer items-center justify-between gap-4 px-6 py-4 text-left transition hover:bg-[#FAF9F5]/60">
                    <h2 class="text-sm font-bold text-[#0A0A0A]">Dải từ khóa chạy chữ</h2>
                    <span class="shrink-0 text-xs font-bold text-[#727067]">{{ toggleLabel('keywords') }}</span>
                </button>

                <div v-if="openSections.keywords" class="border-t border-[#F0EEE6] px-6 py-5">
                    <div class="grid gap-6 lg:grid-cols-12">
                        <form @submit.prevent="submitKeyword"
                            class="space-y-3 rounded-2xl bg-[#FAF9F5] p-4 ring-1 ring-[#E6E4DC] lg:col-span-5">
                            <h3 class="text-xs font-bold uppercase tracking-wider text-[#727067]">
                                {{ editingKeywordId ? 'Sửa từ khóa' : 'Thêm từ khóa mới' }}
                            </h3>
                            <div class="grid grid-cols-3 gap-2.5">
                                <div class="col-span-2">
                                    <label class="block text-xs font-semibold">Từ khóa *</label>
                                    <input v-model="keywordForm.word" type="text" required placeholder="Chiến lược..."
                                        class="mt-1 w-full rounded-xl border border-[#D8D5CA] bg-white px-3 py-2 text-sm" />
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold">Thứ tự</label>
                                    <input v-model.number="keywordForm.sort_order" type="number"
                                        class="mt-1 w-full rounded-xl border border-[#D8D5CA] bg-white px-3 py-2 text-sm" />
                                </div>
                            </div>
                            <div class="flex items-center justify-between pt-1">
                                <label class="flex items-center gap-2 text-xs font-medium">
                                    <input v-model="keywordForm.is_active" type="checkbox"
                                        class="h-4 w-4 accent-[#0A0A0A]" />
                                    Hiển thị
                                </label>
                                <div class="flex gap-2">
                                    <button v-if="editingKeywordId" type="button" @click="resetKeyword"
                                        class="rounded-full border border-[#D8D5CA] bg-white px-3.5 py-1.5 text-xs font-semibold">Hủy</button>
                                    <button type="submit" :disabled="keywordForm.processing"
                                        class="rounded-full bg-[#0A0A0A] px-4 py-1.5 text-xs font-bold text-white">Lưu</button>
                                </div>
                            </div>
                        </form>

                        <div class="divide-y divide-[#F0EEE6] lg:col-span-7">
                            <div v-for="k in keywords" :key="k.id"
                                class="flex items-center justify-between py-2.5 first:pt-0 last:pb-0">
                                <div class="flex items-center gap-2">
                                    <span class="text-sm font-bold">{{ k.word }}</span>
                                    <StatusBadge :status="Boolean(k.is_active)" />
                                </div>
                                <div class="flex gap-2">
                                    <button type="button" @click="editKeyword(k)"
                                        class="rounded-lg border border-[#D8D5CA] px-2.5 py-1 text-xs font-semibold">Sửa</button>
                                    <button type="button" @click="askDelete(`/admin/home-blocks/keywords/${k.id}`)"
                                        class="rounded-lg border border-red-200 px-2.5 py-1 text-xs font-semibold text-red-600">Xóa</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- About Only: Core Values -->
            <section v-if="selectedKey === 'about'"
                class="overflow-hidden rounded-2xl bg-white shadow-xs ring-1 ring-[#E6E4DC]">
                <button type="button" @click="toggleSection('values')"
                    class="flex w-full cursor-pointer items-center justify-between gap-4 px-6 py-4 text-left transition hover:bg-[#FAF9F5]/60">
                    <h2 class="text-sm font-bold text-[#0A0A0A]">Giá trị cốt lõi</h2>
                    <span class="shrink-0 text-xs font-bold text-[#727067]">{{ toggleLabel('values') }}</span>
                </button>

                <div v-if="openSections.values" class="border-t border-[#F0EEE6] px-6 py-5">
                    <div class="grid gap-6 lg:grid-cols-12">
                        <form @submit.prevent="submitValue"
                            class="space-y-3 rounded-2xl bg-[#FAF9F5] p-4 ring-1 ring-[#E6E4DC] lg:col-span-5">
                            <h3 class="text-xs font-bold uppercase tracking-wider text-[#727067]">
                                {{ editingValueId ? 'Sửa giá trị' : 'Thêm giá trị cốt lõi' }}
                            </h3>
                            <div class="grid grid-cols-2 gap-2.5">
                                <div>
                                    <label class="block text-xs font-semibold">Số hiệu *</label>
                                    <input v-model="valueForm.number_label" type="text" required placeholder="01"
                                        class="mt-1 w-full rounded-xl border border-[#D8D5CA] bg-white px-3 py-2 text-sm" />
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold">Thứ tự</label>
                                    <input v-model.number="valueForm.sort_order" type="number"
                                        class="mt-1 w-full rounded-xl border border-[#D8D5CA] bg-white px-3 py-2 text-sm" />
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold">Tiêu đề *</label>
                                <input v-model="valueForm.title" type="text" required
                                    class="mt-1 w-full rounded-xl border border-[#D8D5CA] bg-white px-3 py-2 text-sm" />
                            </div>
                            <div>
                                <label class="block text-xs font-semibold">Mô tả *</label>
                                <textarea v-model="valueForm.description" rows="3" required
                                    class="mt-1 w-full rounded-xl border border-[#D8D5CA] bg-white px-3 py-2 text-sm" />
                            </div>
                            <div class="flex items-center justify-between pt-1">
                                <label class="flex items-center gap-2 text-xs font-medium">
                                    <input v-model="valueForm.is_active" type="checkbox"
                                        class="h-4 w-4 accent-[#0A0A0A]" />
                                    Hiển thị
                                </label>
                                <div class="flex gap-2">
                                    <button v-if="editingValueId" type="button" @click="resetValue"
                                        class="rounded-full border border-[#D8D5CA] bg-white px-3.5 py-1.5 text-xs font-semibold">Hủy</button>
                                    <button type="submit" :disabled="valueForm.processing"
                                        class="rounded-full bg-[#0A0A0A] px-4 py-1.5 text-xs font-bold text-white">Lưu</button>
                                </div>
                            </div>
                        </form>

                        <div class="divide-y divide-[#F0EEE6] lg:col-span-7">
                            <div v-for="v in coreValues" :key="v.id"
                                class="flex items-start justify-between gap-4 py-3 first:pt-0 last:pb-0">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="rounded-full bg-[#FCE98B] px-2 py-0.5 text-xs font-extrabold">{{
                                            v.number_label }}</span>
                                        <h4 class="text-sm font-bold">{{ v.title }}</h4>
                                        <StatusBadge :status="Boolean(v.is_active)" />
                                    </div>
                                    <p class="mt-1.5 text-xs leading-relaxed text-[#4A4A4A]">{{ v.description }}</p>
                                </div>
                                <div class="flex shrink-0 gap-2">
                                    <button type="button" @click="editValue(v)"
                                        class="rounded-lg border border-[#D8D5CA] px-2.5 py-1 text-xs font-semibold">Sửa</button>
                                    <button type="button" @click="askDelete(`/admin/about/values/${v.id}`)"
                                        class="rounded-lg border border-red-200 px-2.5 py-1 text-xs font-semibold text-red-600">Xóa</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- About Only: Team Members -->
            <section v-if="selectedKey === 'about'"
                class="overflow-hidden rounded-2xl bg-white shadow-xs ring-1 ring-[#E6E4DC]">
                <button type="button" @click="toggleSection('team')"
                    class="flex w-full cursor-pointer items-center justify-between gap-4 px-6 py-4 text-left transition hover:bg-[#FAF9F5]/60">
                    <h2 class="text-sm font-bold text-[#0A0A0A]">Ban điều hành</h2>
                    <span class="shrink-0 text-xs font-bold text-[#727067]">{{ toggleLabel('team') }}</span>
                </button>

                <div v-if="openSections.team" class="border-t border-[#F0EEE6] px-6 py-5">
                    <div class="grid gap-6 lg:grid-cols-12">
                        <form @submit.prevent="submitMember"
                            class="space-y-3 rounded-2xl bg-[#FAF9F5] p-4 ring-1 ring-[#E6E4DC] lg:col-span-5">
                            <h3 class="text-xs font-bold uppercase tracking-wider text-[#727067]">
                                {{ editingMemberId ? 'Sửa thành viên' : 'Thêm thành viên' }}
                            </h3>
                            <ImagePicker v-model="memberForm.photo" label="Ảnh chân dung" folder="team" />
                            <div>
                                <label class="block text-xs font-semibold">Họ và tên *</label>
                                <input v-model="memberForm.name" type="text" required
                                    class="mt-1 w-full rounded-xl border border-[#D8D5CA] bg-white px-3 py-2 text-sm" />
                            </div>
                            <div class="grid grid-cols-3 gap-2.5">
                                <div class="col-span-2">
                                    <label class="block text-xs font-semibold">Chức vụ *</label>
                                    <input v-model="memberForm.role" type="text" required
                                        class="mt-1 w-full rounded-xl border border-[#D8D5CA] bg-white px-3 py-2 text-sm" />
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold">Thứ tự</label>
                                    <input v-model.number="memberForm.sort_order" type="number"
                                        class="mt-1 w-full rounded-xl border border-[#D8D5CA] bg-white px-3 py-2 text-sm" />
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold">Tiểu sử ngắn *</label>
                                <textarea v-model="memberForm.bio" rows="3" required
                                    class="mt-1 w-full rounded-xl border border-[#D8D5CA] bg-white px-3 py-2 text-sm" />
                            </div>
                            <div class="flex items-center justify-between pt-1">
                                <label class="flex items-center gap-2 text-xs font-medium">
                                    <input v-model="memberForm.is_active" type="checkbox"
                                        class="h-4 w-4 accent-[#0A0A0A]" />
                                    Hiển thị
                                </label>
                                <div class="flex gap-2">
                                    <button v-if="editingMemberId" type="button" @click="resetMember"
                                        class="rounded-full border border-[#D8D5CA] bg-white px-3.5 py-1.5 text-xs font-semibold">Hủy</button>
                                    <button type="submit" :disabled="memberForm.processing"
                                        class="rounded-full bg-[#0A0A0A] px-4 py-1.5 text-xs font-bold text-white">Lưu</button>
                                </div>
                            </div>
                        </form>

                        <div class="grid gap-3 sm:grid-cols-2 lg:col-span-7">
                            <div v-for="m in teamMembers" :key="m.id"
                                class="flex flex-col justify-between rounded-2xl border border-[#E6E4DC] p-4">
                                <div class="flex items-start gap-3">
                                    <img :src="m.photo || '/assets/images/logo.jpg'" :alt="m.name"
                                        class="h-14 w-14 shrink-0 rounded-xl object-cover" />
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2">
                                            <h4 class="truncate text-sm font-bold">{{ m.name }}</h4>
                                            <StatusBadge :status="Boolean(m.is_active)" />
                                        </div>
                                        <p class="text-xs font-semibold text-[#727067]">{{ m.role }}</p>
                                        <p class="mt-1 line-clamp-2 text-xs text-[#4A4A4A]">{{ m.bio }}</p>
                                    </div>
                                </div>
                                <div class="mt-3 flex justify-end gap-2 border-t border-[#F0EEE6] pt-2.5">
                                    <button type="button" @click="editMember(m)"
                                        class="rounded-lg border border-[#D8D5CA] px-2.5 py-1 text-xs font-semibold">Sửa</button>
                                    <button type="button" @click="askDelete(`/admin/about/members/${m.id}`)"
                                        class="rounded-lg border border-red-200 px-2.5 py-1 text-xs font-semibold text-red-600">Xóa</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- About Only: Partners -->
            <section v-if="selectedKey === 'about'"
                class="overflow-hidden rounded-2xl bg-white shadow-xs ring-1 ring-[#E6E4DC]">
                <button type="button" @click="toggleSection('partners')"
                    class="flex w-full cursor-pointer items-center justify-between gap-4 px-6 py-4 text-left transition hover:bg-[#FAF9F5]/60">
                    <h2 class="text-sm font-bold text-[#0A0A0A]">Đối tác & Thương hiệu</h2>
                    <span class="shrink-0 text-xs font-bold text-[#727067]">{{ toggleLabel('partners') }}</span>
                </button>

                <div v-if="openSections.partners" class="border-t border-[#F0EEE6] px-6 py-5">
                    <div class="grid gap-6 lg:grid-cols-12">
                        <form @submit.prevent="submitPartner"
                            class="space-y-3 rounded-2xl bg-[#FAF9F5] p-4 ring-1 ring-[#E6E4DC] lg:col-span-5">
                            <h3 class="text-xs font-bold uppercase tracking-wider text-[#727067]">
                                {{ editingPartnerId ? 'Sửa đối tác' : 'Thêm đối tác mới' }}
                            </h3>
                            <ImagePicker v-model="partnerForm.logo" label="Logo đối tác *" folder="partners" />
                            <div class="grid grid-cols-3 gap-2.5">
                                <div class="col-span-2">
                                    <label class="block text-xs font-semibold">Tên thương hiệu *</label>
                                    <input v-model="partnerForm.name" type="text" required
                                        class="mt-1 w-full rounded-xl border border-[#D8D5CA] bg-white px-3 py-2 text-sm" />
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold">Thứ tự</label>
                                    <input v-model.number="partnerForm.sort_order" type="number"
                                        class="mt-1 w-full rounded-xl border border-[#D8D5CA] bg-white px-3 py-2 text-sm" />
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold">Website (tùy chọn)</label>
                                <input v-model="partnerForm.website_url" type="text" placeholder="https://..."
                                    class="mt-1 w-full rounded-xl border border-[#D8D5CA] bg-white px-3 py-2 text-sm" />
                            </div>
                            <div class="flex items-center justify-between pt-1">
                                <label class="flex items-center gap-2 text-xs font-medium">
                                    <input v-model="partnerForm.is_active" type="checkbox"
                                        class="h-4 w-4 accent-[#0A0A0A]" />
                                    Hiển thị
                                </label>
                                <div class="flex gap-2">
                                    <button v-if="editingPartnerId" type="button" @click="resetPartner"
                                        class="rounded-full border border-[#D8D5CA] bg-white px-3.5 py-1.5 text-xs font-semibold">Hủy</button>
                                    <button type="submit" :disabled="partnerForm.processing"
                                        class="rounded-full bg-[#0A0A0A] px-4 py-1.5 text-xs font-bold text-white">Lưu</button>
                                </div>
                            </div>
                        </form>

                        <div class="grid gap-3 sm:grid-cols-2 lg:col-span-7">
                            <div v-for="p in partners" :key="p.id"
                                class="flex items-center justify-between gap-3 rounded-2xl border border-[#E6E4DC] p-3.5">
                                <div class="flex min-w-0 items-center gap-3">
                                    <div
                                        class="flex h-11 w-20 shrink-0 items-center justify-center rounded-xl bg-[#FAF9F5] p-2">
                                        <img :src="p.logo" :alt="p.name" class="max-h-full max-w-full object-contain" />
                                    </div>
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-bold">{{ p.name }}</p>
                                        <StatusBadge :status="Boolean(p.is_active)" />
                                    </div>
                                </div>
                                <div class="flex shrink-0 gap-1.5">
                                    <button type="button" @click="editPartner(p)"
                                        class="rounded-lg border border-[#D8D5CA] px-2.5 py-1 text-xs font-semibold">Sửa</button>
                                    <button type="button" @click="askDelete(`/admin/about/partners/${p.id}`)"
                                        class="rounded-lg border border-red-200 px-2.5 py-1 text-xs font-semibold text-red-600">Xóa</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Last Section: SEO -->
            <section class="overflow-hidden rounded-2xl bg-white shadow-xs ring-1 ring-[#E6E4DC]">
                <button type="button" @click="toggleSection('seo')"
                    class="flex w-full cursor-pointer items-center justify-between gap-4 px-6 py-4 text-left transition hover:bg-[#FAF9F5]/60">
                    <h2 class="text-sm font-bold text-[#0A0A0A]">Cấu hình SEO</h2>
                    <span class="shrink-0 text-xs font-bold text-[#727067]">{{ toggleLabel('seo') }}</span>
                </button>

                <div v-if="openSections.seo" class="border-t border-[#F0EEE6] px-6 py-5">
                    <div class="grid gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-[#0A0A0A]">Thẻ Title</label>
                            <input v-model="form.seo_title" type="text"
                                class="mt-1.5 w-full rounded-xl border border-[#D8D5CA] px-3.5 py-2.5 text-sm outline-none focus:border-[#0A0A0A]" />
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-[#0A0A0A]">Meta Description</label>
                            <textarea v-model="form.seo_description" rows="2"
                                class="mt-1.5 w-full rounded-xl border border-[#D8D5CA] px-3.5 py-2.5 text-sm outline-none focus:border-[#0A0A0A]" />
                        </div>
                    </div>
                </div>
            </section>

            <div class="flex justify-end pt-3">
                <button type="button" @click="savePage" :disabled="form.processing"
                    class="rounded-full bg-[#0A0A0A] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#222] disabled:opacity-60">
                    {{ form.processing ? 'Đang lưu...' : `Lưu thay đổi trang ${currentPage.page_name}` }}
                </button>
            </div>
        </div>

        <ConfirmModal :open="confirmDelete.open" @close="confirmDelete.open = false" @confirm="doDelete" />
    </AdminLayout>
</template>
