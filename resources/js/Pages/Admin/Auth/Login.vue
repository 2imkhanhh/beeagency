<script setup>
import { Head, useForm, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();
const brand = computed(() => page.props.siteBrand ?? { main: 'Bee', accent: 'Agency', logo: '/assets/images/logo.jpg' });

const form = useForm({
    email: '',
    password: '',
    remember: true,
});

const submit = () => {
    form.post('/admin/login', {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <Head title="Đăng nhập quản trị" />

    <div class="flex min-h-screen items-center justify-center bg-[#FAF9F5] px-4 py-12 text-[#0A0A0A]">
        <div class="w-full max-w-md">
            <div class="mb-8 text-center">
                <img
                    :src="brand.logo || '/assets/images/logo.jpg'"
                    alt="Bee Agency"
                    class="mx-auto h-14 w-14 rounded-2xl border border-black/10 object-cover shadow-sm"
                />
                <h1 class="mt-4 text-2xl font-extrabold tracking-tight">
                    {{ brand.main }} <span class="font-medium text-[#4A4A4A]">{{ brand.accent }} Admin</span>
                </h1>
                <p class="mt-1 text-sm text-[#727067]">Đăng nhập để chỉnh sửa nội dung website</p>
            </div>

            <form
                @submit.prevent="submit"
                class="rounded-3xl bg-white p-7 shadow-sm ring-1 ring-[#E6E4DC]"
            >
                <div class="space-y-4">
                    <div>
                        <label for="email" class="block text-sm font-semibold text-[#0A0A0A]">Email quản trị</label>
                        <input
                            id="email"
                            v-model="form.email"
                            type="email"
                            required
                            autofocus
                            placeholder="admin@beeagency.vn"
                            class="mt-1.5 w-full rounded-xl border border-[#D8D5CA] bg-[#FAF9F5] px-4 py-2.5 text-sm outline-none transition focus:border-[#0A0A0A] focus:bg-white"
                        />
                        <p v-if="form.errors.email" class="mt-1 text-xs font-medium text-red-600">
                            {{ form.errors.email }}
                        </p>
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-semibold text-[#0A0A0A]">Mật khẩu</label>
                        <input
                            id="password"
                            v-model="form.password"
                            type="password"
                            required
                            placeholder="••••••••"
                            class="mt-1.5 w-full rounded-xl border border-[#D8D5CA] bg-[#FAF9F5] px-4 py-2.5 text-sm outline-none transition focus:border-[#0A0A0A] focus:bg-white"
                        />
                        <p v-if="form.errors.password" class="mt-1 text-xs font-medium text-red-600">
                            {{ form.errors.password }}
                        </p>
                    </div>

                    <div class="flex items-center justify-between pt-1">
                        <label class="flex items-center gap-2 text-sm text-[#4A4A4A]">
                            <input
                                v-model="form.remember"
                                type="checkbox"
                                class="h-4 w-4 rounded border-[#D8D5CA] accent-[#0A0A0A]"
                            />
                            Ghi nhớ đăng nhập
                        </label>
                        <a href="/" class="text-xs font-semibold text-[#4A4A4A] hover:text-[#0A0A0A]">
                            ← Về trang chủ
                        </a>
                    </div>
                </div>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="mt-6 w-full rounded-full bg-[#0A0A0A] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#222] disabled:opacity-60"
                >
                    {{ form.processing ? 'Đang đăng nhập...' : 'Đăng nhập vào Admin' }}
                </button>
            </form>
        </div>
    </div>
</template>

