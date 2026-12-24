<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import ImagePicker from '@/Components/Admin/ImagePicker.vue';

const props = defineProps({
    project: { type: Object, default: null },
    categories: { type: Array, default: () => [] },
});

const isEdit = Boolean(props.project);

const form = useForm({
    client: props.project?.client || '',
    title: props.project?.title || '',
    slug: props.project?.slug || '',
    summary: props.project?.summary || '',
    image: props.project?.image || '',
    background: props.project?.background || '',
    challenge: props.project?.challenge || '',
    solution: props.project?.solution || '',
    category_ids: props.project?.categories ? props.project.categories.map((c) => c.id) : [],
    is_featured: Boolean(props.project?.is_featured ?? false),
    featured_order: props.project?.featured_order ?? 0,
    is_published: Boolean(props.project?.is_published ?? true),
    sort_order: props.project?.sort_order ?? 0,
    seo_title: props.project?.seo_title || '',
    seo_description: props.project?.seo_description || '',
});

const submit = () => {
    if (isEdit) {
        form.put(`/admin/projects/${props.project.id}`);
    } else {
        form.post('/admin/projects');
    }
};
</script>

<template>

    <Head :title="isEdit ? 'Sửa Dự án' : 'Thêm Dự án mới'" />

    <AdminLayout :title="isEdit ? `Chỉnh sửa: ${project.client}` : 'Thêm Dự án mới'">
        <template #actions>
            <Link href="/admin/projects"
                class="rounded-full border border-[#D8D5CA] px-4 py-2 text-xs font-semibold hover:border-[#0A0A0A]">
                ← Danh sách Dự án
            </Link>
        </template>

        <form @submit.prevent="submit" class="space-y-6">
            <div class="grid gap-6 lg:grid-cols-12">
                <!-- Left Main Form -->
                <div class="space-y-6 lg:col-span-8">
                    <section class="space-y-4 rounded-3xl bg-white p-6 shadow-xs ring-1 ring-[#E6E4DC]">
                        <h2 class="text-base font-bold">Thông tin cơ bản</h2>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="block text-xs font-semibold">Tên khách hàng / Thương hiệu *</label>
                                <input v-model="form.client" type="text" required
                                    class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3.5 py-2.5 text-sm" />
                                <p v-if="form.errors.client" class="mt-1 text-xs text-red-600">{{ form.errors.client }}
                                </p>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold">Đường dẫn Slug (tự tạo nếu để trống)</label>
                                <input v-model="form.slug" type="text" placeholder="solara-skincare"
                                    class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3.5 py-2.5 text-sm" />
                                <p v-if="form.errors.slug" class="mt-1 text-xs text-red-600">{{ form.errors.slug }}</p>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold">Tiêu đề chiến dịch *</label>
                            <input v-model="form.title" type="text" required
                                class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3.5 py-2.5 text-sm" />
                            <p v-if="form.errors.title" class="mt-1 text-xs text-red-600">{{ form.errors.title }}</p>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold">Tóm tắt ngắn (hiển thị ở thẻ Dự án) *</label>
                            <textarea v-model="form.summary" rows="2" required
                                class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3.5 py-2.5 text-sm" />
                            <p v-if="form.errors.summary" class="mt-1 text-xs text-red-600">{{ form.errors.summary }}
                            </p>
                        </div>

                        <ImagePicker v-model="form.image" label="Ảnh bìa dự án" folder="projects" />
                    </section>

                    <section class="space-y-4 rounded-3xl bg-white p-6 shadow-xs ring-1 ring-[#E6E4DC]">
                        <h2 class="text-base font-bold">Nội dung chi tiết Case Study</h2>
                        <div>
                            <label class="block text-xs font-semibold">01. Bối cảnh *</label>
                            <textarea v-model="form.background" rows="3" required
                                class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3.5 py-2.5 text-sm" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold">02. Thách thức *</label>
                            <textarea v-model="form.challenge" rows="3" required
                                class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3.5 py-2.5 text-sm" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold">03. Giải pháp từ Bee Agency *</label>
                            <textarea v-model="form.solution" rows="4" required
                                class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3.5 py-2.5 text-sm" />
                        </div>
                    </section>
                </div>

                <!-- Right Sidebar -->
                <div class="space-y-6 lg:col-span-4">
                    <section class="space-y-4 rounded-3xl bg-white p-6 shadow-xs ring-1 ring-[#E6E4DC]">
                        <h2 class="text-base font-bold">Hiển thị & Phân loại</h2>

                        <div class="space-y-2 text-sm">
                            <label class="flex items-center gap-2 font-medium">
                                <input v-model="form.is_published" type="checkbox" class="h-4 w-4 accent-[#0A0A0A]" />
                                Xuất bản công khai
                            </label>
                            <label class="flex items-center gap-2 font-medium">
                                <input v-model="form.is_featured" type="checkbox" class="h-4 w-4 accent-[#0A0A0A]" />
                                Ghim lên Trang chủ (Carousel thẻ)
                            </label>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold">Thứ tự chung</label>
                                <input v-model.number="form.sort_order" type="number"
                                    class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3 py-2 text-sm" />
                            </div>
                            <div>
                                <label class="block text-xs font-semibold">Thứ tự Trang chủ</label>
                                <input v-model.number="form.featured_order" type="number"
                                    class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3 py-2 text-sm" />
                            </div>
                        </div>

                        <div>
                            <label class="mb-2 block text-xs font-semibold">Danh mục dự án</label>
                            <div class="space-y-1.5">
                                <label v-for="cat in categories" :key="cat.id" class="flex items-center gap-2 text-sm">
                                    <input type="checkbox" :value="cat.id" v-model="form.category_ids"
                                        class="h-4 w-4 accent-[#0A0A0A]" />
                                    {{ cat.name }}
                                </label>
                            </div>
                        </div>
                    </section>

                    <section class="space-y-3 rounded-3xl bg-white p-6 shadow-xs ring-1 ring-[#E6E4DC]">
                        <h2 class="text-base font-bold">SEO riêng cho dự án</h2>
                        <div>
                            <label class="block text-xs font-semibold">SEO Title</label>
                            <input v-model="form.seo_title" type="text"
                                class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3 py-2 text-sm" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold">SEO Description</label>
                            <textarea v-model="form.seo_description" rows="3"
                                class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3 py-2 text-sm" />
                        </div>
                    </section>

                    <button type="submit" :disabled="form.processing"
                        class="w-full rounded-full bg-[#0A0A0A] px-6 py-3.5 text-sm font-bold text-white transition hover:bg-[#222] disabled:opacity-60">
                        {{ form.processing ? 'Đang lưu...' : (isEdit ? 'Cập nhật Dự án' : 'Tạo Dự án mới') }}
                    </button>
                </div>
            </div>
        </form>
    </AdminLayout>
</template>
