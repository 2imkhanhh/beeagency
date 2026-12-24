<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import StatusBadge from '@/Components/Admin/StatusBadge.vue';

defineProps({
    stats: {
        type: Array,
        default: () => [],
    },
    recentConsultations: {
        type: Array,
        default: () => [],
    },
    recentApplications: {
        type: Array,
        default: () => [],
    },
});

const formatDate = (iso) => {
    if (!iso) return '';
    return new Date(iso).toLocaleDateString('vi-VN', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
    });
};
</script>

<template>

    <Head title="Bảng điều khiển" />

    <AdminLayout title="Tổng quan hệ thống"
        subtitle="Quản trị toàn bộ nội dung hiển thị và tương tác khách hàng của Bee Agency">
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <Link v-for="stat in stats" :key="stat.label" :href="stat.href"
                class="group rounded-2xl bg-white p-5 shadow-xs ring-1 ring-[#E6E4DC] transition hover:-translate-y-0.5 hover:ring-[#0A0A0A]">
                <div class="flex items-baseline justify-between">
                    <span class="text-3xl font-extrabold tracking-tight">{{ stat.value }}</span>
                </div>
                <div class="mt-2 flex items-center justify-between text-sm font-medium text-[#4A4A4A]">
                    <span>{{ stat.label }}</span>
                    <span class="opacity-0 transition group-hover:opacity-100">→</span>
                </div>
            </Link>
        </div>

        <div class="mt-8 grid gap-6 lg:grid-cols-2">
            <!-- Recent Consultations -->
            <section class="rounded-3xl bg-white p-6 shadow-xs ring-1 ring-[#E6E4DC]">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="text-base font-bold">Yêu cầu tư vấn mới nhất</h2>
                    <Link href="/admin/consultations"
                        class="text-xs font-semibold text-[#4A4A4A] underline hover:text-[#0A0A0A]">
                        Xem tất cả
                    </Link>
                </div>

                <div v-if="recentConsultations.length === 0"
                    class="rounded-2xl bg-[#FAF9F5] p-6 text-center text-sm text-[#727067]">
                    Chưa có yêu cầu tư vấn nào.
                </div>

                <div v-else class="divide-y divide-[#F0EEE6]">
                    <div v-for="lead in recentConsultations" :key="lead.id"
                        class="flex items-start justify-between gap-3 py-3">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-bold">{{ lead.name }} - <span
                                    class="font-medium text-[#4A4A4A]">{{ lead.company }}</span></p>
                            <p class="truncate text-xs text-[#727067]">{{ lead.service_interest || 'Tư vấn chung' }} •
                                {{ lead.phone || lead.email }}</p>
                        </div>
                        <div class="flex shrink-0 flex-col items-end gap-1">
                            <StatusBadge :status="lead.status" />
                            <span class="text-[11px] text-[#8E8B80]">{{ formatDate(lead.created_at) }}</span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Recent Applications -->
            <section class="rounded-3xl bg-white p-6 shadow-xs ring-1 ring-[#E6E4DC]">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="text-base font-bold">Hồ sơ ứng tuyển mới nhất</h2>
                    <Link href="/admin/applications"
                        class="text-xs font-semibold text-[#4A4A4A] underline hover:text-[#0A0A0A]">
                        Xem tất cả
                    </Link>
                </div>

                <div v-if="recentApplications.length === 0"
                    class="rounded-2xl bg-[#FAF9F5] p-6 text-center text-sm text-[#727067]">
                    Chưa có hồ sơ ứng tuyển nào.
                </div>

                <div v-else class="divide-y divide-[#F0EEE6]">
                    <div v-for="app in recentApplications" :key="app.id"
                        class="flex items-start justify-between gap-3 py-3">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-bold">{{ app.name }}</p>
                            <p class="truncate text-xs text-[#727067]">{{ app.role_title }} • {{ app.phone }}</p>
                        </div>
                        <div class="flex shrink-0 flex-col items-end gap-1">
                            <StatusBadge :status="app.status" />
                            <span class="text-[11px] text-[#8E8B80]">{{ formatDate(app.created_at) }}</span>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <!-- Quick Links to Edit Every Section -->
        <section class="mt-8 rounded-3xl bg-white p-6 shadow-xs ring-1 ring-[#E6E4DC]">
            <h2 class="text-base font-bold">Chỉnh sửa nhanh các khu vực trên Website</h2>
            <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                <Link href="/admin/pages"
                    class="rounded-2xl border border-[#E6E4DC] p-4 transition hover:border-[#0A0A0A] hover:bg-[#FAF9F5]">
                    <p class="text-sm font-bold">Tiêu đề Hero, Tuyên ngôn & SEO</p>
                    <p class="mt-1 text-xs text-[#727067]">Chỉnh sửa chữ, ảnh banner và SEO cho cả 6 trang.</p>
                </Link>
                <Link href="/admin/pages?page=home"
                    class="rounded-2xl border border-[#E6E4DC] p-4 transition hover:border-[#0A0A0A] hover:bg-[#FAF9F5]">
                    <p class="text-sm font-bold">Trang chủ: Hero, Tuyên ngôn, Chỉ số & Từ khóa</p>
                    <p class="mt-1 text-xs text-[#727067]">Chỉnh sửa toàn bộ nội dung Trang chủ, 4 chỉ số nổi bật và dải
                        chữ chạy.</p>
                </Link>
                <Link href="/admin/pages?page=about"
                    class="rounded-2xl border border-[#E6E4DC] p-4 transition hover:border-[#0A0A0A] hover:bg-[#FAF9F5]">
                    <p class="text-sm font-bold">Về chúng tôi: Giá trị, Đội ngũ, Đối tác</p>
                    <p class="mt-1 text-xs text-[#727067]">Quản lý Hero, 3 giá trị cốt lõi, ban điều hành và logo đối
                        tác.</p>
                </Link>
                <Link href="/admin/services"
                    class="rounded-2xl border border-[#E6E4DC] p-4 transition hover:border-[#0A0A0A] hover:bg-[#FAF9F5]">
                    <p class="text-sm font-bold">Dịch vụ & Quy trình</p>
                    <p class="mt-1 text-xs text-[#727067]">Chỉnh sửa 5 năng lực cốt lõi và 4 bước hợp tác.</p>
                </Link>
                <Link href="/admin/projects"
                    class="rounded-2xl border border-[#E6E4DC] p-4 transition hover:border-[#0A0A0A] hover:bg-[#FAF9F5]">
                    <p class="text-sm font-bold">Hồ sơ Dự án (Case Studies)</p>
                    <p class="mt-1 text-xs text-[#727067]">Thêm, sửa, xóa dự án và chọn dự án nổi bật Trang chủ.</p>
                </Link>
                <Link href="/admin/settings"
                    class="rounded-2xl border border-[#E6E4DC] p-4 transition hover:border-[#0A0A0A] hover:bg-[#FAF9F5]">
                    <p class="text-sm font-bold">Header, Footer, Logo & Pre-footer</p>
                    <p class="mt-1 text-xs text-[#727067]">Thay đổi logo, menu, số điện thoại, email, mạng xã hội.</p>
                </Link>
            </div>
        </section>
    </AdminLayout>
</template>
