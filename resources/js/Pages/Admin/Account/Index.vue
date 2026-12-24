<script setup>
import { Head, useForm, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const page = usePage();
const me = computed(() => page.props.auth?.user);

const form = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.put('/admin/account/password', {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });
};
</script>

<template>

    <Head title="Đổi mật khẩu" />

    <AdminLayout title="Tài khoản & Bảo mật" subtitle="Cập nhật mật khẩu đăng nhập cho tài khoản quản trị.">
        <div class="max-w-lg">
            <form @submit.prevent="submit" class="space-y-4 rounded-3xl bg-white p-6 shadow-xs ring-1 ring-[#E6E4DC]">
                <div class="border-b border-[#F0EEE6] pb-3">
                    <h2 class="text-base font-semibold">Đổi mật khẩu</h2>
                </div>

                <div>
                    <label class="block text-xs font-semibold">Mật khẩu hiện tại *</label>
                    <input v-model="form.current_password" type="password" required autocomplete="current-password"
                        class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3.5 py-2.5 text-sm outline-none focus:border-[#0A0A0A]" />
                    <p v-if="form.errors.current_password" class="mt-1 text-xs text-red-600">
                        {{ form.errors.current_password }}
                    </p>
                </div>

                <div>
                    <label class="block text-xs font-semibold">Mật khẩu mới *</label>
                    <input v-model="form.password" type="password" required autocomplete="new-password"
                        class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3.5 py-2.5 text-sm outline-none focus:border-[#0A0A0A]" />
                    <p v-if="form.errors.password" class="mt-1 text-xs text-red-600">
                        {{ form.errors.password }}
                    </p>
                </div>

                <div>
                    <label class="block text-xs font-semibold">Nhập lại mật khẩu mới *</label>
                    <input v-model="form.password_confirmation" type="password" required autocomplete="new-password"
                        class="mt-1 w-full rounded-xl border border-[#D8D5CA] px-3.5 py-2.5 text-sm outline-none focus:border-[#0A0A0A]" />
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit" :disabled="form.processing"
                        class="rounded-full bg-[#0A0A0A] px-5 py-2.5 text-xs font-bold text-white transition hover:bg-[#222] disabled:opacity-60">
                        {{ form.processing ? 'Đang lưu...' : 'Đổi mật khẩu' }}
                    </button>
                </div>
            </form>
        </div>
    </AdminLayout>
</template>
