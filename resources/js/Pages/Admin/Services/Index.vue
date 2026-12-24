<script setup>
import { Head, router, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import ImagePicker from '@/Components/Admin/ImagePicker.vue';
import ConfirmModal from '@/Components/Admin/ConfirmModal.vue';
import StatusBadge from '@/Components/Admin/StatusBadge.vue';

defineProps({
    services: { type: Array, default: () => [] },
    processSteps: { type: Array, default: () => [] },
});

const tab = ref('services');

// Services
const editingServiceId = ref(null);
const serviceForm = useForm({
    number_label: '01',
    title: '',
    short_description: '',
    description: '',
    image: '',
    show_on_home: true,
    show_in_consult_modal: true,
    sort_order: 1,
    is_active: true,
});

const resetService = () => {
    editingServiceId.value = null;
    serviceForm.reset();
    serviceForm.clearErrors();
};

const editService = (s) => {
    editingServiceId.value = s.id;
    serviceForm.number_label = s.number_label;
    serviceForm.title = s.title;
    serviceForm.short_description = s.short_description || '';
    serviceForm.description = s.description;
    serviceForm.image = s.image || '';
    serviceForm.show_on_home = Boolean(s.show_on_home);
    serviceForm.show_in_consult_modal = Boolean(s.show_in_consult_modal);
    serviceForm.sort_order = s.sort_order;
    serviceForm.is_active = Boolean(s.is_active);
};

const submitService = () => {
    if (editingServiceId.value) {
        serviceForm.put(`/admin/services/${editingServiceId.value}`, { preserveScroll: true, onSuccess: resetService });
    } else {
        serviceForm.post('/admin/services', { preserveScroll: true, onSuccess: resetService });
    }
};

// Process Steps
const editingStepId = ref(null);
const stepForm = useForm({ step_number: '01', title: '', description: '', sort_order: 1, is_active: true });
const resetStep = () => { editingStepId.value = null; stepForm.reset(); };
const editStep = (st) => {
    editingStepId.value = st.id;
    stepForm.step_number = st.step_number;
    stepForm.title = st.title;
    stepForm.description = st.description;
    stepForm.sort_order = st.sort_order;
    stepForm.is_active = Boolean(st.is_active);
};
const submitStep = () => {
    if (editingStepId.value) {
        stepForm.put(`/admin/services/steps/${editingStepId.value}`, { preserveScroll: true, onSuccess: resetStep });
    } else {
        stepForm.post('/admin/services/steps', { preserveScroll: true, onSuccess: resetStep });
    }
};

const confirmDelete = ref({ open: false, url: '' });
const askDelete = (url) => { confirmDelete.value = { open: true, url }; };
const doDelete = () => {
    router.delete(confirmDelete.value.url, {
        preserveScroll: true,
        onFinish: () => { confirmDelete.value.open = false; },
    });
};
</script>

<template>

    <Head title="Dịch vụ & Quy trình" />

    <AdminLayout title="Dịch vụ & Quy trình">
        <div class="mb-6 flex gap-2">
            <button type="button" @click="tab = 'services'"
                :class="['rounded-full px-4 py-2 text-sm font-semibold', tab === 'services' ? 'bg-[#0A0A0A] text-white' : 'bg-white ring-1 ring-[#E6E4DC]']">
                Dịch vụ cốt lõi
            </button>
            <button type="button" @click="tab = 'steps'"
                :class="['rounded-full px-4 py-2 text-sm font-semibold', tab === 'steps' ? 'bg-[#0A0A0A] text-white' : 'bg-white ring-1 ring-[#E6E4DC]']">
                Quy trình các bước
            </button>
        </div>

        <!-- Tab 1: Services -->
        <div v-if="tab === 'services'" class="grid gap-6 lg:grid-cols-12">
            <form @submit.prevent="submitService"
                class="space-y-3 rounded-3xl bg-white p-6 shadow-xs ring-1 ring-[#E6E4DC] lg:col-span-5">
                <h2 class="text-base font-semibold">{{ editingServiceId ? 'Sửa Dịch vụ' : 'Thêm Dịch vụ mới' }}</h2>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-semibold">Số hiệu *</label>
                        <input v-model="serviceForm.number_label" type="text" required placeholder="01"
                            class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3 py-2 text-sm" />
                    </div>
                    <div class="col-span-2">
                        <label class="block text-xs font-semibold">Thứ tự sắp xếp</label>
                        <input v-model.number="serviceForm.sort_order" type="number"
                            class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3 py-2 text-sm" />
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold">Tên dịch vụ *</label>
                    <input v-model="serviceForm.title" type="text" required
                        class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3 py-2 text-sm" />
                    <p v-if="serviceForm.errors.title" class="mt-1 text-xs text-red-600">{{ serviceForm.errors.title }}
                    </p>
                </div>

                <ImagePicker v-model="serviceForm.image" label="Ảnh minh họa" folder="services" />

                <div>
                    <label class="block text-xs font-semibold">Mô tả trên Trang chủ (nếu để trống sẽ dùng mô tả chi
                        tiết)</label>
                    <textarea v-model="serviceForm.short_description" rows="2"
                        class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3 py-2 text-sm" />
                </div>

                <div>
                    <label class="block text-xs font-semibold">Mô tả chi tiết trên trang Dịch vụ *</label>
                    <textarea v-model="serviceForm.description" rows="3" required
                        class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3 py-2 text-sm" />
                </div>

                <div class="space-y-1.5 pt-1 text-xs font-medium">
                    <label class="flex items-center gap-2"><input v-model="serviceForm.is_active" type="checkbox"
                            class="h-4 w-4 accent-[#0A0A0A]" /> Hiển thị</label>
                    <label class="flex items-center gap-2"><input v-model="serviceForm.show_on_home" type="checkbox"
                            class="h-4 w-4 accent-[#0A0A0A]" /> Hiển thị ở Trang chủ (Năng lực cốt lõi)</label>
                    <label class="flex items-center gap-2"><input v-model="serviceForm.show_in_consult_modal"
                            type="checkbox" class="h-4 w-4 accent-[#0A0A0A]" /> Hiển thị trong lựa chọn Modal Tư
                        vấn</label>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button v-if="editingServiceId" type="button" @click="resetService"
                        class="rounded-full border border-[#D8D5CA] px-4 py-2 text-xs font-semibold">Hủy</button>
                    <button type="submit" :disabled="serviceForm.processing"
                        class="rounded-full bg-[#0A0A0A] px-5 py-2 text-xs font-bold text-white">
                        {{ editingServiceId ? 'Cập nhật dịch vụ' : 'Thêm dịch vụ' }}
                    </button>
                </div>
            </form>

            <div class="space-y-3 lg:col-span-7">
                <div v-for="s in services" :key="s.id"
                    class="flex items-start justify-between gap-4 rounded-2xl bg-white p-5 shadow-xs ring-1 ring-[#E6E4DC]">
                    <div class="flex items-start gap-3 min-w-0">
                        <img v-if="s.image" :src="s.image" :alt="s.title"
                            class="h-14 w-14 shrink-0 rounded-full object-cover ring-1 ring-black/10" />
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-xs font-bold text-[#727067]">{{ s.number_label }}</span>
                                <h3 class="text-sm font-semibold">{{ s.title }}</h3>
                                <StatusBadge :status="Boolean(s.is_active)" />
                            </div>
                            <p class="mt-1.5 text-xs leading-relaxed text-[#4A4A4A]">{{ s.description }}</p>
                        </div>
                    </div>
                    <div class="flex shrink-0 gap-2">
                        <button type="button" @click="editService(s)"
                            class="rounded-lg border border-[#D8D5CA] px-3 py-1.5 text-xs font-semibold">Sửa</button>
                        <button type="button" @click="askDelete(`/admin/services/${s.id}`)"
                            class="rounded-lg border border-red-200 px-3 py-1.5 text-xs font-semibold text-red-600">Xóa</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab 2: Process Steps -->
        <div v-if="tab === 'steps'" class="grid gap-6 lg:grid-cols-12">
            <form @submit.prevent="submitStep"
                class="space-y-3 rounded-3xl bg-white p-6 shadow-xs ring-1 ring-[#E6E4DC] lg:col-span-5">
                <h2 class="text-base font-semibold">{{ editingStepId ? 'Sửa Bước quy trình' : 'Thêm Bước quy trình' }}</h2>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold">Số bước *</label>
                        <input v-model="stepForm.step_number" type="text" required placeholder="01"
                            class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3 py-2 text-sm" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold">Thứ tự</label>
                        <input v-model.number="stepForm.sort_order" type="number"
                            class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3 py-2 text-sm" />
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold">Tiêu đề *</label>
                    <input v-model="stepForm.title" type="text" required
                        class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3 py-2 text-sm" />
                </div>
                <div>
                    <label class="block text-xs font-semibold">Mô tả *</label>
                    <textarea v-model="stepForm.description" rows="3" required
                        class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3 py-2 text-sm" />
                </div>
                <div class="flex items-center justify-between pt-1">
                    <label class="flex items-center gap-2 text-sm">
                        <input v-model="stepForm.is_active" type="checkbox" class="h-4 w-4 accent-[#0A0A0A]" />
                        Hiển thị
                    </label>
                    <div class="flex gap-2">
                        <button v-if="editingStepId" type="button" @click="resetStep"
                            class="rounded-full border border-[#D8D5CA] px-4 py-2 text-xs font-semibold">Hủy</button>
                        <button type="submit" :disabled="stepForm.processing"
                            class="rounded-full bg-[#0A0A0A] px-5 py-2 text-xs font-bold text-white">Lưu</button>
                    </div>
                </div>
            </form>

            <div class="space-y-3 lg:col-span-7">
                <div v-for="st in processSteps" :key="st.id"
                    class="flex items-start justify-between gap-4 rounded-2xl bg-white p-5 shadow-xs ring-1 ring-[#E6E4DC]">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold text-[#727067]">{{ st.step_number }}</span>
                            <h3 class="text-sm font-semibold">{{ st.title }}</h3>
                            <StatusBadge :status="Boolean(st.is_active)" />
                        </div>
                        <p class="mt-1.5 text-xs text-[#4A4A4A]">{{ st.description }}</p>
                    </div>
                    <div class="flex shrink-0 gap-2">
                        <button type="button" @click="editStep(st)"
                            class="rounded-lg border border-[#D8D5CA] px-3 py-1.5 text-xs font-semibold">Sửa</button>
                        <button type="button" @click="askDelete(`/admin/services/steps/${st.id}`)"
                            class="rounded-lg border border-red-200 px-3 py-1.5 text-xs font-semibold text-red-600">Xóa</button>
                    </div>
                </div>
            </div>
        </div>

        <ConfirmModal :open="confirmDelete.open" @close="confirmDelete.open = false" @confirm="doDelete" />
    </AdminLayout>
</template>
