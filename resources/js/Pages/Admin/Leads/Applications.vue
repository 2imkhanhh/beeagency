<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import StatusBadge from '@/Components/Admin/StatusBadge.vue';
import ConfirmModal from '@/Components/Admin/ConfirmModal.vue';
import Pagination from '@/Components/Admin/Pagination.vue';

defineProps({
    applications: { type: Object, required: true },
    activeStatus: { type: String, default: 'all' },
});

const selected = ref(null);
const editState = ref({ status: 'new', admin_notes: '' });
const saving = ref(false);

const statuses = [
    { value: 'all', label: 'Tất cả' },
    { value: 'new', label: 'Mới nộp' },
    { value: 'reviewing', label: 'Đang xem xét' },
    { value: 'interview', label: 'Mời phỏng vấn' },
    { value: 'accepted', label: 'Đã nhận' },
    { value: 'rejected', label: 'Từ chối' },
];

const openDetail = (item) => {
    selected.value = item;
    editState.value = {
        status: item.status,
        admin_notes: item.admin_notes || '',
    };
};

const saveDetail = () => {
    if (!selected.value) return;
    saving.value = true;
    router.put(`/admin/applications/${selected.value.id}`, editState.value, {
        preserveScroll: true,
        onSuccess: () => {
            selected.value = null;
        },
        onFinish: () => {
            saving.value = false;
        },
    });
};

const confirmDelete = ref({ open: false, id: null });
const doDelete = () => {
    router.delete(`/admin/applications/${confirmDelete.value.id}`, {
        preserveScroll: true,
        onFinish: () => {
            confirmDelete.value.open = false;
        },
    });
};

const formatDate = (iso) => new Date(iso).toLocaleString('vi-VN');
</script>

<template>
    <Head title="Hồ sơ ứng tuyển" />

    <AdminLayout title="Hồ sơ ứng tuyển" subtitle="Theo dõi và đánh giá ứng viên nộp hồ sơ từ trang Tuyển dụng.">
        <div class="mb-6 flex flex-wrap gap-2">
            <Link
                v-for="st in statuses"
                :key="st.value"
                :href="st.value === 'all' ? '/admin/applications' : `/admin/applications?status=${st.value}`"
                :class="[
                    'rounded-full px-4 py-2 text-xs font-semibold transition',
                    activeStatus === st.value ? 'bg-[#0A0A0A] text-white' : 'bg-white text-[#4A4A4A] ring-1 ring-[#E6E4DC]',
                ]"
            >
                {{ st.label }}
            </Link>
        </div>

        <div v-if="applications.data.length === 0" class="rounded-3xl bg-white p-10 text-center text-sm text-[#727067] ring-1 ring-[#E6E4DC]">
            Chưa có hồ sơ ứng tuyển nào trong mục này.
        </div>

        <div v-else class="overflow-hidden rounded-3xl bg-white shadow-xs ring-1 ring-[#E6E4DC]">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-[#E6E4DC] bg-[#FAF9F5] text-xs uppercase text-[#727067]">
                        <tr>
                            <th class="px-5 py-3.5">Ứng viên</th>
                            <th class="px-5 py-3.5">Vị trí ứng tuyển</th>
                            <th class="px-5 py-3.5">CV / Portfolio</th>
                            <th class="px-5 py-3.5">Trạng thái</th>
                            <th class="px-5 py-3.5">Ngày nộp</th>
                            <th class="px-5 py-3.5 text-right">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F0EEE6]">
                        <tr v-for="item in applications.data" :key="item.id" class="hover:bg-[#FAF9F5]/60">
                            <td class="px-5 py-4">
                                <p class="font-bold">{{ item.name }}</p>
                                <p class="text-xs text-[#727067]">{{ item.email }} • {{ item.phone }}</p>
                            </td>
                            <td class="px-5 py-4 text-xs font-semibold">{{ item.role_title }}</td>
                            <td class="px-5 py-4">
                                <div class="flex flex-wrap items-center gap-2">
                                    <a
                                        v-if="item.cv_path"
                                        :href="`/admin/applications/${item.id}/cv`"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="rounded-md bg-[#FCE98B] px-2 py-0.5 text-xs font-semibold text-[#0A0A0A] hover:bg-[#F4C414]"
                                    >
                                        Xem PDF
                                    </a>
                                    <a
                                        v-if="item.portfolio_url"
                                        :href="item.portfolio_url"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="text-xs font-semibold text-blue-700 underline"
                                    >
                                        Mở liên kết ↗
                                    </a>
                                </div>
                            </td>
                            <td class="px-5 py-4"><StatusBadge :status="item.status" /></td>
                            <td class="px-5 py-4 text-xs text-[#727067]">{{ formatDate(item.created_at) }}</td>
                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex gap-2">
                                    <button type="button" @click="openDetail(item)" class="rounded-lg border border-[#D8D5CA] px-3 py-1 text-xs font-semibold">Chi tiết</button>
                                    <button type="button" @click="confirmDelete = { open: true, id: item.id }" class="rounded-lg border border-red-200 px-3 py-1 text-xs font-semibold text-red-600">Xóa</button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <Pagination :links="applications.links" />

        <!-- Detail Modal -->
        <div v-if="selected" class="fixed inset-0 z-50 flex items-center justify-center bg-black/45 p-4">
            <div class="w-full max-w-lg rounded-3xl bg-white p-6 shadow-xl ring-1 ring-[#E6E4DC]">
                <div class="flex items-start justify-between gap-4 border-b border-[#F0EEE6] pb-3">
                    <div>
                        <h3 class="text-lg font-extrabold">{{ selected.name }}</h3>
                        <p class="text-xs text-[#727067]">{{ selected.role_title }} • {{ selected.phone }} • {{ selected.email }}</p>
                    </div>
                    <button type="button" @click="selected = null" class="text-sm text-[#727067] hover:text-[#0A0A0A]">✕</button>
                </div>

                <div class="mt-4 space-y-4">
                    <div class="flex flex-wrap gap-2">
                        <a
                            v-if="selected.cv_path"
                            :href="`/admin/applications/${selected.id}/cv`"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-2 rounded-full bg-[#FCE98B] px-4 py-2 text-xs font-bold text-[#0A0A0A]"
                        >
                            Xem file CV (PDF) ↗
                        </a>
                        <a
                            v-if="selected.portfolio_url"
                            :href="selected.portfolio_url"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-2 rounded-full border border-[#D8D5CA] px-4 py-2 text-xs font-bold text-[#0A0A0A]"
                        >
                            Mở Link Portfolio ↗
                        </a>
                    </div>

                    <div v-if="selected.message" class="rounded-2xl bg-[#FAF9F5] p-4">
                        <p class="text-xs font-bold uppercase text-[#727067]">Lời nhắn ứng viên</p>
                        <p class="mt-1 whitespace-pre-line text-sm">{{ selected.message }}</p>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold">Trạng thái tuyển dụng</label>
                        <select v-model="editState.status" class="mt-1 w-full rounded-xl border border-[#D8D5CA] bg-white px-3 py-2 text-sm">
                            <option value="new">Mới tiếp nhận</option>
                            <option value="reviewing">Đang xem xét</option>
                            <option value="interview">Mời phỏng vấn</option>
                            <option value="accepted">Đã nhận</option>
                            <option value="rejected">Từ chối</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold">Ghi chú phỏng vấn</label>
                        <textarea v-model="editState.admin_notes" rows="3" class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3 py-2 text-sm" />
                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-2">
                    <button type="button" @click="selected = null" class="rounded-full border border-[#D8D5CA] px-4 py-2 text-xs font-semibold">Đóng</button>
                    <button type="button" @click="saveDetail" :disabled="saving" class="rounded-full bg-[#0A0A0A] px-5 py-2 text-xs font-bold text-white">
                        {{ saving ? 'Đang lưu...' : 'Lưu cập nhật' }}
                    </button>
                </div>
            </div>
        </div>

        <ConfirmModal :open="confirmDelete.open" @close="confirmDelete.open = false" @confirm="doDelete" />
    </AdminLayout>
</template>

