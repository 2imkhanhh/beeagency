<script setup>
import { Head, router, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import ImagePicker from '@/Components/Admin/ImagePicker.vue';
import ConfirmModal from '@/Components/Admin/ConfirmModal.vue';
import StatusBadge from '@/Components/Admin/StatusBadge.vue';

defineProps({
    coreValues: { type: Array, default: () => [] },
    teamMembers: { type: Array, default: () => [] },
    partners: { type: Array, default: () => [] },
});

const tab = ref('values');

// Core Values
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
    if (editingValueId.value) {
        valueForm.put(`/admin/about/values/${editingValueId.value}`, { preserveScroll: true, onSuccess: resetValue });
    } else {
        valueForm.post('/admin/about/values', { preserveScroll: true, onSuccess: resetValue });
    }
};

// Team Members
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
    if (editingMemberId.value) {
        memberForm.put(`/admin/about/members/${editingMemberId.value}`, { preserveScroll: true, onSuccess: resetMember });
    } else {
        memberForm.post('/admin/about/members', { preserveScroll: true, onSuccess: resetMember });
    }
};

// Partners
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
    if (editingPartnerId.value) {
        partnerForm.put(`/admin/about/partners/${editingPartnerId.value}`, { preserveScroll: true, onSuccess: resetPartner });
    } else {
        partnerForm.post('/admin/about/partners', { preserveScroll: true, onSuccess: resetPartner });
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
    <Head title="Về chúng tôi: Giá trị, Đội ngũ & Đối tác" />

    <AdminLayout
        title="Trang Về chúng tôi"
        subtitle="Quản lý Giá trị cốt lõi (01-03), Ban điều hành và Logo đối tác đồng hành."
    >
        <div class="mb-6 flex flex-wrap gap-2">
            <button
                type="button"
                @click="tab = 'values'"
                :class="['rounded-full px-4 py-2 text-sm font-semibold', tab === 'values' ? 'bg-[#0A0A0A] text-white' : 'bg-white ring-1 ring-[#E6E4DC]']"
            >
                Giá trị cốt lõi ({{ coreValues.length }})
            </button>
            <button
                type="button"
                @click="tab = 'team'"
                :class="['rounded-full px-4 py-2 text-sm font-semibold', tab === 'team' ? 'bg-[#0A0A0A] text-white' : 'bg-white ring-1 ring-[#E6E4DC]']"
            >
                Ban điều hành ({{ teamMembers.length }})
            </button>
            <button
                type="button"
                @click="tab = 'partners'"
                :class="['rounded-full px-4 py-2 text-sm font-semibold', tab === 'partners' ? 'bg-[#0A0A0A] text-white' : 'bg-white ring-1 ring-[#E6E4DC]']"
            >
                Đối tác & Thương hiệu ({{ partners.length }})
            </button>
        </div>

        <!-- Tab 1: Core Values -->
        <div v-if="tab === 'values'" class="grid gap-6 lg:grid-cols-12">
            <form @submit.prevent="submitValue" class="space-y-3 rounded-3xl bg-white p-6 shadow-xs ring-1 ring-[#E6E4DC] lg:col-span-5">
                <h2 class="text-base font-bold">{{ editingValueId ? 'Sửa Giá trị cốt lõi' : 'Thêm Giá trị cốt lõi' }}</h2>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold">Số hiệu *</label>
                        <input v-model="valueForm.number_label" type="text" required placeholder="01" class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3 py-2 text-sm" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold">Thứ tự</label>
                        <input v-model.number="valueForm.sort_order" type="number" class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3 py-2 text-sm" />
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold">Tiêu đề *</label>
                    <input v-model="valueForm.title" type="text" required class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3 py-2 text-sm" />
                </div>
                <div>
                    <label class="block text-xs font-semibold">Mô tả *</label>
                    <textarea v-model="valueForm.description" rows="3" required class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3 py-2 text-sm" />
                </div>
                <div class="flex items-center justify-between pt-1">
                    <label class="flex items-center gap-2 text-sm">
                        <input v-model="valueForm.is_active" type="checkbox" class="h-4 w-4 accent-[#0A0A0A]" />
                        Hiển thị
                    </label>
                    <div class="flex gap-2">
                        <button v-if="editingValueId" type="button" @click="resetValue" class="rounded-full border border-[#D8D5CA] px-4 py-2 text-xs font-semibold">Hủy</button>
                        <button type="submit" :disabled="valueForm.processing" class="rounded-full bg-[#0A0A0A] px-5 py-2 text-xs font-bold text-white">Lưu</button>
                    </div>
                </div>
            </form>

            <div class="space-y-3 lg:col-span-7">
                <div v-for="v in coreValues" :key="v.id" class="flex items-start justify-between gap-4 rounded-2xl bg-white p-5 shadow-xs ring-1 ring-[#E6E4DC]">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="rounded-full bg-[#FCE98B] px-2.5 py-0.5 text-xs font-extrabold">{{ v.number_label }}</span>
                            <h3 class="text-sm font-bold">{{ v.title }}</h3>
                            <StatusBadge :status="Boolean(v.is_active)" />
                        </div>
                        <p class="mt-2 text-xs leading-relaxed text-[#4A4A4A]">{{ v.description }}</p>
                    </div>
                    <div class="flex shrink-0 gap-2">
                        <button type="button" @click="editValue(v)" class="rounded-lg border border-[#D8D5CA] px-3 py-1.5 text-xs font-semibold">Sửa</button>
                        <button type="button" @click="askDelete(`/admin/about/values/${v.id}`)" class="rounded-lg border border-red-200 px-3 py-1.5 text-xs font-semibold text-red-600">Xóa</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab 2: Team Members -->
        <div v-if="tab === 'team'" class="grid gap-6 lg:grid-cols-12">
            <form @submit.prevent="submitMember" class="space-y-3 rounded-3xl bg-white p-6 shadow-xs ring-1 ring-[#E6E4DC] lg:col-span-5">
                <h2 class="text-base font-bold">{{ editingMemberId ? 'Sửa Thành viên' : 'Thêm Thành viên Ban điều hành' }}</h2>
                <ImagePicker v-model="memberForm.photo" label="Ảnh chân dung" folder="team" />
                <div>
                    <label class="block text-xs font-semibold">Họ và tên *</label>
                    <input v-model="memberForm.name" type="text" required class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3 py-2 text-sm" />
                </div>
                <div class="grid grid-cols-3 gap-3">
                    <div class="col-span-2">
                        <label class="block text-xs font-semibold">Chức vụ *</label>
                        <input v-model="memberForm.role" type="text" required class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3 py-2 text-sm" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold">Thứ tự</label>
                        <input v-model.number="memberForm.sort_order" type="number" class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3 py-2 text-sm" />
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold">Tiểu sử ngắn *</label>
                    <textarea v-model="memberForm.bio" rows="3" required class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3 py-2 text-sm" />
                </div>
                <div class="flex items-center justify-between pt-1">
                    <label class="flex items-center gap-2 text-sm">
                        <input v-model="memberForm.is_active" type="checkbox" class="h-4 w-4 accent-[#0A0A0A]" />
                        Hiển thị
                    </label>
                    <div class="flex gap-2">
                        <button v-if="editingMemberId" type="button" @click="resetMember" class="rounded-full border border-[#D8D5CA] px-4 py-2 text-xs font-semibold">Hủy</button>
                        <button type="submit" :disabled="memberForm.processing" class="rounded-full bg-[#0A0A0A] px-5 py-2 text-xs font-bold text-white">Lưu</button>
                    </div>
                </div>
            </form>

            <div class="grid gap-4 sm:grid-cols-2 lg:col-span-7">
                <div v-for="m in teamMembers" :key="m.id" class="flex flex-col justify-between rounded-2xl bg-white p-4 shadow-xs ring-1 ring-[#E6E4DC]">
                    <div class="flex items-start gap-3">
                        <img :src="m.photo || '/assets/images/logo.jpg'" :alt="m.name" class="h-16 w-16 shrink-0 rounded-xl object-cover" />
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <h3 class="truncate text-sm font-bold">{{ m.name }}</h3>
                                <StatusBadge :status="Boolean(m.is_active)" />
                            </div>
                            <p class="text-xs font-semibold text-[#727067]">{{ m.role }}</p>
                            <p class="mt-1.5 line-clamp-3 text-xs text-[#4A4A4A]">{{ m.bio }}</p>
                        </div>
                    </div>
                    <div class="mt-4 flex justify-end gap-2 border-t border-[#F0EEE6] pt-3">
                        <button type="button" @click="editMember(m)" class="rounded-lg border border-[#D8D5CA] px-3 py-1 text-xs font-semibold">Sửa</button>
                        <button type="button" @click="askDelete(`/admin/about/members/${m.id}`)" class="rounded-lg border border-red-200 px-3 py-1 text-xs font-semibold text-red-600">Xóa</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab 3: Partners -->
        <div v-if="tab === 'partners'" class="grid gap-6 lg:grid-cols-12">
            <form @submit.prevent="submitPartner" class="space-y-3 rounded-3xl bg-white p-6 shadow-xs ring-1 ring-[#E6E4DC] lg:col-span-5">
                <h2 class="text-base font-bold">{{ editingPartnerId ? 'Sửa Đối tác' : 'Thêm Đối tác mới' }}</h2>
                <ImagePicker v-model="partnerForm.logo" label="Logo đối tác (SVG / PNG / JPG) *" folder="partners" />
                <div class="grid grid-cols-3 gap-3">
                    <div class="col-span-2">
                        <label class="block text-xs font-semibold">Tên thương hiệu *</label>
                        <input v-model="partnerForm.name" type="text" required class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3 py-2 text-sm" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold">Thứ tự</label>
                        <input v-model.number="partnerForm.sort_order" type="number" class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3 py-2 text-sm" />
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold">Website (tùy chọn)</label>
                    <input v-model="partnerForm.website_url" type="text" placeholder="https://..." class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3 py-2 text-sm" />
                </div>
                <div class="flex items-center justify-between pt-1">
                    <label class="flex items-center gap-2 text-sm">
                        <input v-model="partnerForm.is_active" type="checkbox" class="h-4 w-4 accent-[#0A0A0A]" />
                        Hiển thị
                    </label>
                    <div class="flex gap-2">
                        <button v-if="editingPartnerId" type="button" @click="resetPartner" class="rounded-full border border-[#D8D5CA] px-4 py-2 text-xs font-semibold">Hủy</button>
                        <button type="submit" :disabled="partnerForm.processing" class="rounded-full bg-[#0A0A0A] px-5 py-2 text-xs font-bold text-white">Lưu</button>
                    </div>
                </div>
            </form>

            <div class="grid gap-3 sm:grid-cols-2 lg:col-span-7">
                <div v-for="p in partners" :key="p.id" class="flex items-center justify-between gap-3 rounded-2xl bg-white p-4 shadow-xs ring-1 ring-[#E6E4DC]">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="flex h-12 w-24 shrink-0 items-center justify-center rounded-xl bg-[#FAF9F5] p-2">
                            <img :src="p.logo" :alt="p.name" class="max-h-full max-w-full object-contain" />
                        </div>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-bold">{{ p.name }}</p>
                            <StatusBadge :status="Boolean(p.is_active)" />
                        </div>
                    </div>
                    <div class="flex shrink-0 gap-2">
                        <button type="button" @click="editPartner(p)" class="rounded-lg border border-[#D8D5CA] px-2.5 py-1 text-xs font-semibold">Sửa</button>
                        <button type="button" @click="askDelete(`/admin/about/partners/${p.id}`)" class="rounded-lg border border-red-200 px-2.5 py-1 text-xs font-semibold text-red-600">Xóa</button>
                    </div>
                </div>
            </div>
        </div>

        <ConfirmModal :open="confirmDelete.open" @close="confirmDelete.open = false" @confirm="doDelete" />
    </AdminLayout>
</template>

