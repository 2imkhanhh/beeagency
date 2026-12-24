<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import ImagePicker from '@/Components/Admin/ImagePicker.vue';
import RichTextEditor from '@/Components/Admin/RichTextEditor.vue';

const props = defineProps({
    article: { type: Object, default: null },
    categories: { type: Array, default: () => [] },
});

const isEdit = Boolean(props.article);

const form = useForm({
    category_id: props.article?.category_id || (props.categories[0]?.id ?? ''),
    title: props.article?.title || '',
    slug: props.article?.slug || '',
    excerpt: props.article?.excerpt || '',
    content: props.article?.content || '<p></p>',
    image: props.article?.image || '',
    read_time: props.article?.read_time || '5 phút đọc',
    published_label: props.article?.published_label || '',
    published_at: props.article?.published_at ? props.article.published_at.slice(0, 10) : new Date().toISOString().slice(0, 10),
    is_featured: Boolean(props.article?.is_featured ?? false),
    is_published: Boolean(props.article?.is_published ?? true),
    sort_order: props.article?.sort_order ?? 0,
    seo_title: props.article?.seo_title || '',
    seo_description: props.article?.seo_description || '',
});

const submit = () => {
    if (isEdit) {
        form.put(`/admin/articles/${props.article.id}`);
    } else {
        form.post('/admin/articles');
    }
};
</script>

<template>
    <Head :title="isEdit ? 'Sửa Bài viết' : 'Viết bài mới'" />

    <AdminLayout
        :title="isEdit ? 'Chỉnh sửa Bài viết' : 'Viết bài Tin tức mới'"
        subtitle="Soạn thảo nội dung chi tiết, ảnh bìa, chuyên mục và tối ưu SEO."
    >
        <template #actions>
            <Link href="/admin/articles" class="rounded-full border border-[#D8D5CA] px-4 py-2 text-xs font-semibold hover:border-[#0A0A0A]">
                ← Danh sách Bài viết
            </Link>
        </template>

        <form @submit.prevent="submit" class="grid gap-6 lg:grid-cols-12">
            <div class="space-y-6 lg:col-span-8">
                <section class="space-y-4 rounded-3xl bg-white p-6 shadow-xs ring-1 ring-[#E6E4DC]">
                    <div>
                        <label class="block text-xs font-semibold">Tiêu đề bài viết *</label>
                        <input v-model="form.title" type="text" required class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3.5 py-2.5 text-sm" />
                        <p v-if="form.errors.title" class="mt-1 text-xs text-red-600">{{ form.errors.title }}</p>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold">Slug URL (tự tạo nếu để trống)</label>
                        <input v-model="form.slug" type="text" class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3.5 py-2.5 text-sm" />
                        <p v-if="form.errors.slug" class="mt-1 text-xs text-red-600">{{ form.errors.slug }}</p>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold">Mô tả ngắn (Excerpt) *</label>
                        <textarea v-model="form.excerpt" rows="2" required class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3.5 py-2.5 text-sm" />
                    </div>

                    <ImagePicker v-model="form.image" label="Ảnh bìa bài viết" folder="articles" />

                    <RichTextEditor v-model="form.content" label="Nội dung bài viết *" min-height="320px" />
                </section>
            </div>

            <div class="space-y-6 lg:col-span-4">
                <section class="space-y-4 rounded-3xl bg-white p-6 shadow-xs ring-1 ring-[#E6E4DC]">
                    <h2 class="text-base font-bold">Xuất bản & Phân loại</h2>

                    <div>
                        <label class="block text-xs font-semibold">Chuyên mục</label>
                        <select v-model="form.category_id" class="mt-1 w-full rounded-xl border border-[#D8D5CA] bg-white px-3 py-2 text-sm">
                            <option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name }}</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold">Ngày đăng</label>
                            <input v-model="form.published_at" type="date" class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3 py-2 text-sm" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold">Thời gian đọc</label>
                            <input v-model="form.read_time" type="text" placeholder="5 phút đọc" class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3 py-2 text-sm" />
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold">Nhãn ngày hiển thị (tùy chọn)</label>
                        <input v-model="form.published_label" type="text" placeholder="28 Tháng 11, 2026" class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3 py-2 text-sm" />
                    </div>

                    <div class="space-y-2 pt-1 text-sm">
                        <label class="flex items-center gap-2 font-medium">
                            <input v-model="form.is_published" type="checkbox" class="h-4 w-4 accent-[#0A0A0A]" />
                            Xuất bản bài viết
                        </label>
                        <label class="flex items-center gap-2 font-medium">
                            <input v-model="form.is_featured" type="checkbox" class="h-4 w-4 accent-[#0A0A0A]" />
                            Đặt làm Bài viết nổi bật đầu trang Tin tức
                        </label>
                    </div>
                </section>

                <section class="space-y-3 rounded-3xl bg-white p-6 shadow-xs ring-1 ring-[#E6E4DC]">
                    <h2 class="text-base font-bold">SEO Bài viết</h2>
                    <div>
                        <label class="block text-xs font-semibold">SEO Title</label>
                        <input v-model="form.seo_title" type="text" class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3 py-2 text-sm" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold">SEO Description</label>
                        <textarea v-model="form.seo_description" rows="3" class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3 py-2 text-sm" />
                    </div>
                </section>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="w-full rounded-full bg-[#0A0A0A] px-6 py-3.5 text-sm font-bold text-white transition hover:bg-[#222] disabled:opacity-60"
                >
                    {{ form.processing ? 'Đang lưu...' : (isEdit ? 'Cập nhật bài viết' : 'Đăng bài viết') }}
                </button>
            </div>
        </form>
    </AdminLayout>
</template>

