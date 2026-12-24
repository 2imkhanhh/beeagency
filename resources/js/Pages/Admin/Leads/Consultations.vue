<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import StatusBadge from '@/Components/Admin/StatusBadge.vue';
import ConfirmModal from '@/Components/Admin/ConfirmModal.vue';
import Pagination from '@/Components/Admin/Pagination.vue';

const props = defineProps({
    consultations: { type: Object, required: true },
    activeStatus: { type: String, default: 'all' },
});

const selected = ref(null);
const editState = ref({ status: 'new', admin_notes: '' });
const saving = ref(false);

const statuses = [
    { value: 'all', label: 'Tất cả' },
    { value: 'new', label: 'Mới tiếp nhận' },
    { value: 'contacted', label: 'Đã liên hệ' },
    { value: 'in_progress', label: 'Đang tư vấn' },
    { value: 'closed', label: 'Đã đóng' },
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
    router.put(`/admin/consultations/${selected.value.id}`, editState.value, {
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
    router.delete(`/admin/consultations/${confirmDelete.value.id}`, {
        preserveScroll: true,
        onFinish: () => {
            confirmDelete.value.open = false;
            if (selected.value?.id === confirmDelete.value.id) selected.value = null;
        },
    });
};

const formatDate = (iso) => new Date(iso).toLocaleString('vi-VN');
</script>

<template>
    <Head title="Yêu cầu tư vấn" />

    <AdminLayout title="Yêu cầu tư vấn chiến dịch" subtitle="Danh sách khách hàng gửi biểu mẫu tư vấn từ trang web.">
        <div class="mb-6 flex flex-wrap gap-2">
            <Link
                v-for="st in statuses"
                :key="st.value"
                :href="st.value === 'all' ? '/admin/consultations' : `/admin/consultations?status=${st.value}`"
                :class="[
                    'rounded-full px-4 py-2 text-xs font-semibold transition',
                    activeStatus === st.value ? 'bg-[#0A0A0A] text-white' : 'bg-white text-[#4A4A4A] ring-1 ring-[#E6E4DC]',
                ]"
            >
                {{ st.label }}
            </Link>
        </div>

        <div v-if="consultations.data.length === 0" class="rounded-3xl bg-white p-10 text-center text-sm text-[#727067] ring-1 ring-[#E6E4DC]">
            Chưa có yêu cầu tư vấn nào trong mục này.
        </div>

        <div v-else class="overflow-hidden rounded-3xl bg-white shadow-xs ring-1 ring-[#E6E4DC]">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-[#E6E4DC] bg-[#FAF9F5] text-xs uppercase text-[#727067]">
                        <tr>
                            <th class="px-4 py-3.5">Họ và tên</th>
                            <th class="px-4 py-3.5">Thương hiệu / Công ty</th>
                            <th class="px-4 py-3.5">Email</th>
                            <th class="px-4 py-3.5">Số điện thoại</th>
                            <th class="px-4 py-3.5">Hạng mục</th>
                            <th class="whitespace-nowrap px-4 py-3.5">Trạng thái</th>
                            <th class="px-4 py-3.5">Thời gian</th>
                            <th class="px-4 py-3.5 text-right">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F0EEE6]">
                        <tr v-for="item in consultations.data" :key="item.id" class="hover:bg-[#FAF9F5]/60">
                            <td class="px-4 py-4 font-semibold text-[#0A0A0A]">{{ item.name }}</td>
                            <td class="px-4 py-4 text-xs font-medium text-[#4A4A4A]">{{ item.company }}</td>
                            <td class="px-4 py-4 text-xs text-[#4A4A4A]">{{ item.email }}</td>
                            <td class="whitespace-nowrap px-4 py-4 text-xs text-[#4A4A4A]">{{ item.phone || '' }}</td>
                            <td class="px-4 py-4 text-xs font-medium text-[#4A4A4A]">{{ item.service_interest || '' }}</td>
                            <td class="whitespace-nowrap px-4 py-4"><StatusBadge :status="item.status" /></td>
                            <td class="px-4 py-4 text-xs text-[#727067]">{{ formatDate(item.created_at) }}</td>
                            <td class="px-4 py-4 text-right">
                                <div class="inline-flex gap-2">
                                    <button type="button" @click="openDetail(item)" class="rounded-lg border border-[#D8D5CA] px-3 py-1 text-xs font-semibold hover:border-[#0A0A0A]">
                                        Chi tiết
                                    </button>
                                    <button type="button" @click="confirmDelete = { open: true, id: item.id }" class="rounded-lg border border-red-200 px-3 py-1 text-xs font-semibold text-red-600">
                                        Xóa
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <Pagination :links="consultations.links" />

        <!-- Detail Modal -->
        <div v-if="selected" class="fixed inset-0 z-50 flex items-center justify-center bg-black/45 p-4">
            <div class="w-full max-w-lg rounded-3xl bg-white p-6 shadow-xl ring-1 ring-[#E6E4DC]">
                <div class="flex items-start justify-between gap-4 border-b border-[#F0EEE6] pb-3">
                    <div>
                        <h3 class="text-lg font-semibold">{{ selected.name }}</h3>
                        <p class="text-xs text-[#727067]">{{ selected.company }}</p>
                    </div>
                    <button type="button" @click="selected = null" class="text-sm text-[#727067] hover:text-[#0A0A0A]">✕</button>
                </div>

                <div class="mt-4 space-y-4">
                    <div class="grid gap-3 rounded-2xl bg-[#FAF9F5] p-4 sm:grid-cols-3">
                        <div>
                            <p class="text-[11px] font-bold uppercase text-[#727067]">Email</p>
                            <p class="mt-0.5 text-xs font-medium text-[#0A0A0A]">{{ selected.email }}</p>
                        </div>
                        <div>
                            <p class="text-[11px] font-bold uppercase text-[#727067]">Số điện thoại</p>
                            <p class="mt-0.5 text-xs font-medium text-[#0A0A0A]">{{ selected.phone || 'Chưa cung cấp' }}</p>
                        </div>
                        <div>
                            <p class="text-[11px] font-bold uppercase text-[#727067]">Hạng mục</p>
                            <p class="mt-0.5 text-xs font-medium text-[#0A0A0A]">{{ selected.service_interest || 'Không chọn' }}</p>
                        </div>
                    </div>

                    <div class="rounded-2xl bg-[#FAF9F5] p-4">
                        <p class="text-xs font-bold uppercase text-[#727067]">Mục tiêu chiến dịch (Brief)</p>
                        <p class="mt-1 whitespace-pre-line text-sm text-[#0A0A0A]">{{ selected.brief }}</p>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold">Trạng thái xử lý</label>
                        <select v-model="editState.status" class="mt-1 w-full rounded-xl border border-[#D8D5CA] bg-white px-3 py-2 text-sm">
                            <option value="new">Mới tiếp nhận</option>
                            <option value="contacted">Đã liên hệ</option>
                            <option value="in_progress">Đang tư vấn</option>
                            <option value="closed">Đã đóng</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold">Ghi chú nội bộ</label>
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

