<script setup>
import { Head, router, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import ConfirmModal from '@/Components/Admin/ConfirmModal.vue';
import StatusBadge from '@/Components/Admin/StatusBadge.vue';

const props = defineProps({
    benefits: { type: Array, default: () => [] },
    departments: { type: Array, default: () => [] },
    jobs: { type: Array, default: () => [] },
});

const tab = ref('jobs');

// Jobs
const editingJobId = ref(null);
const jobForm = useForm({
    department_id: props.departments[0]?.id ?? '',
    title: '',
    meta_summary: '2+ năm kinh nghiệm • Toàn thời gian • TP. Hồ Chí Minh',
    description: '',
    sort_order: 1,
    is_active: true,
});
const resetJob = () => { editingJobId.value = null; jobForm.reset(); };
const editJob = (j) => {
    editingJobId.value = j.id;
    jobForm.department_id = j.department_id || '';
    jobForm.title = j.title;
    jobForm.meta_summary = j.meta_summary;
    jobForm.description = j.description || '';
    jobForm.sort_order = j.sort_order;
    jobForm.is_active = Boolean(j.is_active);
};
const submitJob = () => {
    if (editingJobId.value) {
        jobForm.put(`/admin/careers/jobs/${editingJobId.value}`, { preserveScroll: true, onSuccess: resetJob });
    } else {
        jobForm.post('/admin/careers/jobs', { preserveScroll: true, onSuccess: resetJob });
    }
};

// Benefits
const editingBenefitId = ref(null);
const benefitForm = useForm({ number_label: '01', title: '', description: '', sort_order: 1, is_active: true });
const resetBenefit = () => { editingBenefitId.value = null; benefitForm.reset(); };
const editBenefit = (b) => {
    editingBenefitId.value = b.id;
    benefitForm.number_label = b.number_label;
    benefitForm.title = b.title;
    benefitForm.description = b.description;
    benefitForm.sort_order = b.sort_order;
    benefitForm.is_active = Boolean(b.is_active);
};
const submitBenefit = () => {
    if (editingBenefitId.value) {
        benefitForm.put(`/admin/careers/benefits/${editingBenefitId.value}`, { preserveScroll: true, onSuccess: resetBenefit });
    } else {
        benefitForm.post('/admin/careers/benefits', { preserveScroll: true, onSuccess: resetBenefit });
    }
};

// Departments
const editingDeptId = ref(null);
const deptForm = useForm({ name: '', slug: '', sort_order: 1, is_active: true });
const resetDept = () => { editingDeptId.value = null; deptForm.reset(); };
const editDept = (d) => {
    editingDeptId.value = d.id;
    deptForm.name = d.name;
    deptForm.slug = d.slug;
    deptForm.sort_order = d.sort_order;
    deptForm.is_active = Boolean(d.is_active);
};
const submitDept = () => {
    if (editingDeptId.value) {
        deptForm.put(`/admin/careers/departments/${editingDeptId.value}`, { preserveScroll: true, onSuccess: resetDept });
    } else {
        deptForm.post('/admin/careers/departments', { preserveScroll: true, onSuccess: resetDept });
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

    <Head title="Quản lý Tuyển dụng" />

    <AdminLayout title="Tuyển dụng & Quyền lợi">
        <div class="mb-6 flex flex-wrap gap-2">
            <button type="button" @click="tab = 'jobs'"
                :class="['rounded-full px-4 py-2 text-sm font-semibold', tab === 'jobs' ? 'bg-[#0A0A0A] text-white' : 'bg-white ring-1 ring-[#E6E4DC]']">
                Vị trí tuyển dụng
            </button>
            <button type="button" @click="tab = 'departments'"
                :class="['rounded-full px-4 py-2 text-sm font-semibold', tab === 'departments' ? 'bg-[#0A0A0A] text-white' : 'bg-white ring-1 ring-[#E6E4DC]']">
                Phòng ban
            </button>
            <button type="button" @click="tab = 'benefits'"
                :class="['rounded-full px-4 py-2 text-sm font-semibold', tab === 'benefits' ? 'bg-[#0A0A0A] text-white' : 'bg-white ring-1 ring-[#E6E4DC]']">
                Quyền lợi &amp; Văn hóa
            </button>
        </div>

        <!-- Tab 1: Jobs -->
        <div v-if="tab === 'jobs'" class="grid gap-6 lg:grid-cols-12">
            <form @submit.prevent="submitJob"
                class="space-y-3 rounded-3xl bg-white p-6 shadow-xs ring-1 ring-[#E6E4DC] lg:col-span-5">
                <h2 class="text-base font-bold">{{ editingJobId ? 'Sửa Vị trí tuyển dụng' : 'Thêm Vị trí mới' }}</h2>
                <div>
                    <label class="block text-xs font-semibold">Phòng ban</label>
                    <select v-model="jobForm.department_id"
                        class="mt-1 w-full rounded-xl border border-[#D8D5CA] bg-white px-3 py-2 text-sm">
                        <option v-for="d in departments" :key="d.id" :value="d.id">{{ d.name }}</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold">Chức danh tuyển dụng *</label>
                    <input v-model="jobForm.title" type="text" required
                        class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3 py-2 text-sm" />
                </div>
                <div>
                    <label class="block text-xs font-semibold">Thông tin tóm tắt (Kinh nghiệm • Hình thức • Địa điểm)
                        *</label>
                    <input v-model="jobForm.meta_summary" type="text" required
                        class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3 py-2 text-sm" />
                </div>
                <div>
                    <label class="block text-xs font-semibold">Thứ tự</label>
                    <input v-model.number="jobForm.sort_order" type="number"
                        class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3 py-2 text-sm" />
                </div>
                <div class="flex items-center justify-between pt-1">
                    <label class="flex items-center gap-2 text-sm">
                        <input v-model="jobForm.is_active" type="checkbox" class="h-4 w-4 accent-[#0A0A0A]" />
                        Đang tuyển
                    </label>
                    <div class="flex gap-2">
                        <button v-if="editingJobId" type="button" @click="resetJob"
                            class="rounded-full border border-[#D8D5CA] px-4 py-2 text-xs font-semibold">Hủy</button>
                        <button type="submit" :disabled="jobForm.processing"
                            class="rounded-full bg-[#0A0A0A] px-5 py-2 text-xs font-bold text-white">Lưu</button>
                    </div>
                </div>
            </form>

            <div class="space-y-3 lg:col-span-7">
                <div v-for="j in jobs" :key="j.id"
                    class="flex items-center justify-between gap-4 rounded-2xl bg-white p-4 shadow-xs ring-1 ring-[#E6E4DC]">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span v-if="j.department"
                                class="rounded-md bg-[#FAF9F5] px-2 py-0.5 text-[11px] font-semibold">{{
                                    j.department.name }}</span>
                            <StatusBadge :status="Boolean(j.is_active)" />
                        </div>
                        <h3 class="mt-1 text-sm font-bold">{{ j.title }}</h3>
                        <p class="text-xs text-[#727067]">{{ j.meta_summary }}</p>
                    </div>
                    <div class="flex shrink-0 gap-2">
                        <button type="button" @click="editJob(j)"
                            class="rounded-lg border border-[#D8D5CA] px-3 py-1 text-xs font-semibold">Sửa</button>
                        <button type="button" @click="askDelete(`/admin/careers/jobs/${j.id}`)"
                            class="rounded-lg border border-red-200 px-3 py-1 text-xs font-semibold text-red-600">Xóa</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab 2: Departments -->
        <div v-else-if="tab === 'departments'" class="grid gap-6 lg:grid-cols-12">
            <form @submit.prevent="submitDept"
                class="space-y-3 rounded-3xl bg-white p-6 shadow-xs ring-1 ring-[#E6E4DC] lg:col-span-5">
                <h2 class="text-base font-bold">{{ editingDeptId ? 'Sửa Phòng ban' : 'Thêm Phòng ban' }}</h2>
                <div>
                    <label class="block text-xs font-semibold">Tên phòng ban *</label>
                    <input v-model="deptForm.name" type="text" required
                        class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3 py-2 text-sm" />
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold">Slug</label>
                        <input v-model="deptForm.slug" type="text"
                            class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3 py-2 text-sm" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold">Thứ tự</label>
                        <input v-model.number="deptForm.sort_order" type="number"
                            class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3 py-2 text-sm" />
                    </div>
                </div>
                <div class="flex items-center justify-between pt-1">
                    <label class="flex items-center gap-2 text-sm"><input v-model="deptForm.is_active" type="checkbox"
                            class="h-4 w-4 accent-[#0A0A0A]" /> Hiển thị</label>
                    <div class="flex gap-2">
                        <button v-if="editingDeptId" type="button" @click="resetDept"
                            class="rounded-full border border-[#D8D5CA] px-4 py-2 text-xs font-semibold">Hủy</button>
                        <button type="submit" :disabled="deptForm.processing"
                            class="rounded-full bg-[#0A0A0A] px-5 py-2 text-xs font-bold text-white">Lưu</button>
                    </div>
                </div>
            </form>

            <div class="space-y-2.5 lg:col-span-7">
                <div v-for="d in departments" :key="d.id"
                    class="flex items-center justify-between rounded-2xl bg-white p-4 shadow-xs ring-1 ring-[#E6E4DC]">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-sm font-bold">{{ d.name }}</span>
                            <StatusBadge :status="Boolean(d.is_active)" />
                        </div>
                        <span class="text-xs text-[#727067]">{{ d.slug }}</span>
                    </div>
                    <div class="flex gap-2">
                        <button type="button" @click="editDept(d)"
                            class="rounded-lg border border-[#D8D5CA] px-3 py-1 text-xs font-semibold">Sửa</button>
                        <button type="button" @click="askDelete(`/admin/careers/departments/${d.id}`)"
                            class="rounded-lg border border-red-200 px-3 py-1 text-xs font-semibold text-red-600">Xóa</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab 3: Benefits -->
        <div v-else class="grid gap-6 lg:grid-cols-12">
            <form @submit.prevent="submitBenefit"
                class="space-y-3 rounded-3xl bg-white p-6 shadow-xs ring-1 ring-[#E6E4DC] lg:col-span-5">
                <h2 class="text-base font-bold">{{ editingBenefitId ? 'Sửa Quyền lợi' : 'Thêm Quyền lợi mới' }}</h2>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold">Số hiệu *</label>
                        <input v-model="benefitForm.number_label" type="text" required placeholder="01"
                            class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3 py-2 text-sm" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold">Thứ tự</label>
                        <input v-model.number="benefitForm.sort_order" type="number"
                            class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3 py-2 text-sm" />
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold">Tiêu đề *</label>
                    <input v-model="benefitForm.title" type="text" required
                        class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3 py-2 text-sm" />
                </div>
                <div>
                    <label class="block text-xs font-semibold">Mô tả *</label>
                    <textarea v-model="benefitForm.description" rows="3" required
                        class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3 py-2 text-sm" />
                </div>
                <div class="flex items-center justify-between pt-1">
                    <label class="flex items-center gap-2 text-sm"><input v-model="benefitForm.is_active"
                            type="checkbox" class="h-4 w-4 accent-[#0A0A0A]" /> Hiển thị</label>
                    <div class="flex gap-2">
                        <button v-if="editingBenefitId" type="button" @click="resetBenefit"
                            class="rounded-full border border-[#D8D5CA] px-4 py-2 text-xs font-semibold">Hủy</button>
                        <button type="submit" :disabled="benefitForm.processing"
                            class="rounded-full bg-[#0A0A0A] px-5 py-2 text-xs font-bold text-white">Lưu</button>
                    </div>
                </div>
            </form>

            <div class="grid gap-3 sm:grid-cols-2 lg:col-span-7">
                <div v-for="b in benefits" :key="b.id"
                    class="flex flex-col justify-between rounded-2xl bg-white p-4 shadow-xs ring-1 ring-[#E6E4DC]">
                    <div>
                        <div class="flex items-center gap-2">
                            <StatusBadge :status="Boolean(b.is_active)" />
                        </div>
                        <h3 class="mt-2 text-sm font-semibold">{{ b.title }}</h3>
                        <p class="mt-1 text-xs text-[#4A4A4A]">{{ b.description }}</p>
                    </div>
                    <div class="mt-3 flex justify-end gap-2 border-t border-[#F0EEE6] pt-2">
                        <button type="button" @click="editBenefit(b)"
                            class="rounded-lg border border-[#D8D5CA] px-2.5 py-1 text-xs font-semibold">Sửa</button>
                        <button type="button" @click="askDelete(`/admin/careers/benefits/${b.id}`)"
                            class="rounded-lg border border-red-200 px-2.5 py-1 text-xs font-semibold text-red-600">Xóa</button>
                    </div>
                </div>
            </div>
        </div>

        <ConfirmModal :open="confirmDelete.open" @close="confirmDelete.open = false" @confirm="doDelete" />
    </AdminLayout>
</template>
