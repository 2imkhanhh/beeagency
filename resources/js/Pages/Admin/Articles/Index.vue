<script setup>
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import ConfirmModal from '@/Components/Admin/ConfirmModal.vue';
import StatusBadge from '@/Components/Admin/StatusBadge.vue';
import Pagination from '@/Components/Admin/Pagination.vue';

defineProps({
    articles: { type: Object, required: true },
    categories: { type: Array, default: () => [] },
});

const tab = ref('articles');

const editingCatId = ref(null);
const catForm = useForm({ name: '', slug: '', sort_order: 1, is_active: true });
const resetCat = () => { editingCatId.value = null; catForm.reset(); catForm.clearErrors(); };
const editCat = (c) => {
    editingCatId.value = c.id;
    catForm.name = c.name;
    catForm.slug = c.slug;
    catForm.sort_order = c.sort_order;
    catForm.is_active = Boolean(c.is_active);
};
const submitCat = () => {
    if (editingCatId.value) {
        catForm.put(`/admin/articles/categories/${editingCatId.value}`, { preserveScroll: true, onSuccess: resetCat });
    } else {
        catForm.post('/admin/articles/categories', { preserveScroll: true, onSuccess: resetCat });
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
    <Head title="Quản lý Tin tức" />

    <AdminLayout title="Quản lý Tin tức & Góc nhìn" subtitle="Soạn thảo bài viết, phân loại chuyên mục và chọn bài viết nổi bật.">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div class="flex gap-2">
                <button
                    type="button"
                    @click="tab = 'articles'"
                    :class="['rounded-full px-4 py-2 text-sm font-semibold', tab === 'articles' ? 'bg-[#0A0A0A] text-white' : 'bg-white ring-1 ring-[#E6E4DC]']"
                >
                    Bài viết
                </button>
                <button
                    type="button"
                    @click="tab = 'categories'"
                    :class="['rounded-full px-4 py-2 text-sm font-semibold', tab === 'categories' ? 'bg-[#0A0A0A] text-white' : 'bg-white ring-1 ring-[#E6E4DC]']"
                >
                    Chuyên mục
                </button>
            </div>

            <Link href="/admin/articles/create" class="rounded-full bg-[#0A0A0A] px-4 py-2 text-xs font-bold text-white hover:bg-[#222]">
                + Viết bài mới
            </Link>
        </div>

        <!-- Tab 1: Articles -->
        <div v-if="tab === 'articles'">
            <div class="grid gap-4 md:grid-cols-2">
                <div
                    v-for="a in articles.data"
                    :key="a.id"
                    class="flex flex-col justify-between rounded-3xl bg-white p-5 shadow-xs ring-1 ring-[#E6E4DC]"
                >
                    <div class="flex gap-4">
                        <img
                            :src="a.image || '/assets/images/logo.jpg'"
                            :alt="a.title"
                            class="h-24 w-28 shrink-0 rounded-2xl object-cover bg-[#FAF9F5]"
                        />
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <StatusBadge :status="Boolean(a.is_published)" />
                                <span v-if="a.is_featured" class="rounded-full bg-[#FCE98B] px-2.5 py-0.5 text-[11px] font-bold">
                                    Bài viết nổi bật
                                </span>
                            </div>
                            <h3 class="mt-1 line-clamp-2 text-[13px] font-semibold">{{ a.title }}</h3>
                            <p class="mt-1 line-clamp-2 text-xs text-[#4A4A4A]">{{ a.excerpt }}</p>
                            <div class="mt-2 flex flex-wrap items-center gap-1.5">
                                <span v-if="a.category" class="rounded-md bg-[#FAF9F5] px-2 py-0.5 text-[11px] font-medium text-[#4A4A4A]">
                                    {{ a.category.name }}
                                </span>
                                <span v-if="a.published_label" class="text-[11px] text-[#727067]">
                                    {{ a.published_label }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 flex items-center justify-end border-t border-[#F0EEE6] pt-3">
                        <div class="flex gap-2">
                            <Link :href="`/admin/articles/${a.id}/edit`" class="rounded-lg border border-[#D8D5CA] px-3 py-1.5 text-xs font-semibold hover:border-[#0A0A0A]">
                                Chỉnh sửa
                            </Link>
                            <button type="button" @click="askDelete(`/admin/articles/${a.id}`)" class="rounded-lg border border-red-200 px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-50">
                                Xóa
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <Pagination :links="articles.links" />
        </div>

        <!-- Tab 2: Categories -->
        <div v-else class="grid gap-6 lg:grid-cols-12">
            <form @submit.prevent="submitCat" class="space-y-3 rounded-3xl bg-white p-6 shadow-xs ring-1 ring-[#E6E4DC] lg:col-span-5">
                <h2 class="text-base font-bold">{{ editingCatId ? 'Sửa Chuyên mục' : 'Thêm Chuyên mục Tin tức' }}</h2>
                <div>
                    <label class="block text-xs font-semibold">Tên chuyên mục *</label>
                    <input v-model="catForm.name" type="text" required class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3 py-2 text-sm" />
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold">Slug</label>
                        <input v-model="catForm.slug" type="text" class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3 py-2 text-sm" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold">Thứ tự</label>
                        <input v-model.number="catForm.sort_order" type="number" class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3 py-2 text-sm" />
                    </div>
                </div>
                <div class="flex items-center justify-between pt-1">
                    <label class="flex items-center gap-2 text-sm">
                        <input v-model="catForm.is_active" type="checkbox" class="h-4 w-4 accent-[#0A0A0A]" />
                        Kích hoạt
                    </label>
                    <div class="flex gap-2">
                        <button v-if="editingCatId" type="button" @click="resetCat" class="rounded-full border border-[#D8D5CA] px-4 py-2 text-xs font-semibold">Hủy</button>
                        <button type="submit" :disabled="catForm.processing" class="rounded-full bg-[#0A0A0A] px-5 py-2 text-xs font-bold text-white">Lưu</button>
                    </div>
                </div>
            </form>

            <div class="space-y-2.5 lg:col-span-7">
                <div v-for="c in categories" :key="c.id" class="flex items-center justify-between rounded-2xl bg-white p-4 shadow-xs ring-1 ring-[#E6E4DC]">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-sm font-bold">{{ c.name }}</span>
                            <StatusBadge :status="Boolean(c.is_active)" />
                        </div>
                        <span class="text-xs text-[#727067]">/{{ c.slug }}</span>
                    </div>
                    <div class="flex gap-2">
                        <button type="button" @click="editCat(c)" class="rounded-lg border border-[#D8D5CA] px-3 py-1 text-xs font-semibold">Sửa</button>
                        <button type="button" @click="askDelete(`/admin/articles/categories/${c.id}`)" class="rounded-lg border border-red-200 px-3 py-1 text-xs font-semibold text-red-600">Xóa</button>
                    </div>
                </div>
            </div>
        </div>

        <ConfirmModal :open="confirmDelete.open" @close="confirmDelete.open = false" @confirm="doDelete" />
    </AdminLayout>
</template>
