<script setup>
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';

defineProps({
    title: {
        type: String,
        default: 'Bảng điều khiển',
    },
    subtitle: {
        type: String,
        default: '',
    },
});

const page = usePage();
const mobileNavOpen = ref(false);
const userMenuOpen = ref(false);
const userMenuRef = ref(null);
const toast = ref({ visible: false, type: 'success', message: '' });
let toastTimer = null;

const user = computed(() => page.props.auth?.user);
const brand = computed(() => page.props.siteBrand ?? { main: 'Bee', accent: 'Agency', logo: '/assets/images/logo.jpg' });
const badges = computed(() => page.props.badges ?? { consultations: 0, applications: 0 });
const currentUrl = computed(() => page.url || '/admin');

const showToast = (type, message) => {
    if (!message) return;
    toast.value = { visible: true, type, message };
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => {
        toast.value.visible = false;
    }, 3800);
};

watch(
    () => page.props.flash,
    (flash) => {
        if (flash?.success) showToast('success', flash.success);
        else if (flash?.error) showToast('error', flash.error);
    },
    { deep: true, immediate: true }
);

const handleClickOutside = (event) => {
    if (userMenuRef.value && !userMenuRef.value.contains(event.target)) {
        userMenuOpen.value = false;
    }
};

const handleKeydown = (event) => {
    if (event.key === 'Escape') {
        userMenuOpen.value = false;
    }
};

onMounted(() => {
    document.addEventListener('click', handleClickOutside);
    document.addEventListener('keydown', handleKeydown);
});

onBeforeUnmount(() => {
    document.removeEventListener('click', handleClickOutside);
    document.removeEventListener('keydown', handleKeydown);
});

const isActive = (prefix) => {
    if (prefix === '/admin') {
        return currentUrl.value === '/admin' || currentUrl.value === '/admin/';
    }
    return currentUrl.value.startsWith(prefix);
};

const navGroups = computed(() => [
    {
        label: 'Tổng quan',
        items: [
            { label: 'Bảng điều khiển', href: '/admin', icon: 'dashboard' },
        ],
    },
    {
        label: 'Nội dung Website',
        items: [
            { label: 'Nội dung trang', href: '/admin/pages', icon: 'pages' },
            { label: 'Dịch vụ & Quy trình', href: '/admin/services', icon: 'services' },
            { label: 'Dự án', href: '/admin/projects', icon: 'projects' },
            { label: 'Tin tức & Chuyên mục', href: '/admin/articles', icon: 'articles' },
            { label: 'Tuyển dụng & Quyền lợi', href: '/admin/careers', icon: 'careers' },
        ],
    },
    {
        label: 'Khách hàng & Ứng viên',
        items: [
            { label: 'Yêu cầu tư vấn', href: '/admin/consultations', icon: 'leads', badge: badges.value.consultations },
            { label: 'Hồ sơ ứng tuyển', href: '/admin/applications', icon: 'applications', badge: badges.value.applications },
        ],
    },
    {
        label: 'Hệ thống',
        items: [
            { label: 'Cấu hình Chung & Giao diện', href: '/admin/settings', icon: 'settings' },
            { label: 'Tài khoản quản trị', href: '/admin/account', icon: 'account' },
        ],
    },
]);

const logout = () => {
    userMenuOpen.value = false;
    router.post('/admin/logout');
};
</script>

<template>
    <div class="min-h-screen bg-[#FAF9F5] text-[#0A0A0A] lg:flex">
        <!-- Mobile backdrop -->
        <div v-if="mobileNavOpen" class="fixed inset-0 z-40 bg-black/40 lg:hidden" @click="mobileNavOpen = false" />

        <!-- Sidebar -->
        <aside :class="[
            'fixed inset-y-0 left-0 z-50 flex w-72 flex-col border-r border-[#E6E4DC] bg-white transition-transform duration-200 lg:static lg:translate-x-0',
            mobileNavOpen ? 'translate-x-0' : '-translate-x-full',
        ]">
            <div class="flex items-center justify-between border-b border-[#E6E4DC] px-5 py-4">
                <Link href="/admin" class="flex items-center gap-3">
                    <img :src="brand.logo || '/assets/images/logo.jpg'" alt="Logo"
                        class="h-10 w-10 rounded-xl border border-black/10 object-cover" />
                    <div>
                        <span class="font-display block text-[1.15rem] leading-none font-extrabold tracking-[-0.03em] text-[#0A0A0A]">
                            {{ brand.main }} <span class="font-medium text-[#4A4A4A]">Admin</span>
                        </span>
                        <span class="mt-1 block text-[11px] font-medium text-[#727067]">Hệ thống quản trị nội dung</span>
                    </div>
                </Link>
                <button type="button" class="rounded-lg p-1.5 text-[#4A4A4A] hover:bg-[#FAF9F5] lg:hidden"
                    @click="mobileNavOpen = false">
                    ✕
                </button>
            </div>

            <nav class="flex-1 space-y-6 overflow-y-auto px-3 py-5">
                <div v-for="group in navGroups" :key="group.label">
                    <p class="mb-2 px-3 text-[11px] font-bold uppercase tracking-[0.12em] text-[#8E8B80]">
                        {{ group.label }}
                    </p>
                    <ul class="space-y-1">
                        <li v-for="item in group.items" :key="item.href">
                            <Link :href="item.href" @click="mobileNavOpen = false" :class="[
                                'flex items-center justify-between gap-2 rounded-xl px-3 py-2.5 text-sm font-medium transition',
                                isActive(item.href)
                                    ? 'bg-[#0A0A0A] text-white shadow-xs'
                                    : 'text-[#3B3A36] hover:bg-[#F3F1E8] hover:text-[#0A0A0A]',
                            ]">
                                <span class="truncate">{{ item.label }}</span>
                                <span v-if="item.badge && item.badge > 0" :class="[
                                    'inline-flex min-w-[22px] items-center justify-center rounded-full px-1.5 py-0.5 text-[11px] font-bold',
                                    isActive(item.href)
                                        ? 'bg-[#F4C414] text-[#0A0A0A]'
                                        : 'bg-[#FCE98B] text-[#0A0A0A]',
                                ]">
                                    {{ item.badge }}
                                </span>
                            </Link>
                        </li>
                    </ul>
                </div>
            </nav>
        </aside>

        <!-- Main content area -->
        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-30 border-b border-[#E6E4DC] bg-white/90 backdrop-blur">
                <div class="flex items-center justify-between gap-4 px-5 py-3.5 lg:px-8">
                    <div class="flex items-center gap-3 min-w-0">
                        <button type="button"
                            class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-[#E6E4DC] text-lg lg:hidden"
                            @click="mobileNavOpen = true" aria-label="Mở menu">
                            ☰
                        </button>
                        <div class="min-w-0">
                            <h1 class="truncate text-xl font-semibold tracking-tight lg:text-2xl">{{ title }}</h1>
                            <p v-if="subtitle" class="truncate text-xs text-[#727067] lg:text-sm">{{ subtitle }}</p>
                        </div>
                    </div>

                    <div class="flex shrink-0 items-center gap-3">
                        <slot name="actions" />

                        <!-- Top-Right Admin Account Menu -->
                        <div ref="userMenuRef" class="relative">
                            <button type="button" @click="userMenuOpen = !userMenuOpen" :aria-expanded="userMenuOpen"
                                class="flex cursor-pointer items-center gap-2.5 rounded-full border border-[#E6E4DC] bg-[#FAF9F5] py-1.5 pr-3 pl-1.5 transition hover:bg-white">
                                <span
                                    class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#FCE98B] text-[#0A0A0A]">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        aria-hidden="true">
                                        <path d="M20 21a8 8 0 0 0-16 0" />
                                        <circle cx="12" cy="8" r="4" />
                                    </svg>
                                </span>
                                <span class="hidden max-w-[160px] truncate text-xs font-bold text-[#0A0A0A] sm:inline">
                                    {{ user?.name || 'Admin' }}
                                </span>
                                <svg :class="['h-3.5 w-3.5 text-[#727067] transition-transform duration-200', userMenuOpen ? 'rotate-180' : '']"
                                    viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd"
                                        d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.168l3.71-3.938a.75.75 0 1 1 1.08 1.04l-4.25 4.5a.75.75 0 0 1-1.08 0l-4.25-4.5a.75.75 0 0 1 .02-1.06Z"
                                        clip-rule="evenodd" />
                                </svg>
                            </button>

                            <Transition enter-active-class="transition duration-150 ease-out"
                                enter-from-class="scale-95 opacity-0" enter-to-class="scale-100 opacity-100"
                                leave-active-class="transition duration-100 ease-in"
                                leave-from-class="scale-100 opacity-100" leave-to-class="scale-95 opacity-0">
                                <div v-if="userMenuOpen"
                                    class="absolute right-0 mt-2 w-56 origin-top-right rounded-2xl bg-white p-1.5 shadow-lg ring-1 ring-[#E6E4DC]">
                                    <div class="border-b border-[#F0EEE6] px-3 py-2 sm:hidden">
                                        <p class="truncate text-xs font-bold">{{ user?.name || 'Admin' }}</p>
                                    </div>
                                    <Link href="/admin/account" @click="userMenuOpen = false"
                                        class="block rounded-xl px-3 py-2 text-xs font-semibold text-[#0A0A0A] transition hover:bg-[#FAF9F5]">
                                        Tài khoản &amp; Bảo mật
                                    </Link>
                                    <div class="my-1 border-t border-[#F0EEE6]" />
                                    <button type="button" @click="logout"
                                        class="block w-full cursor-pointer rounded-xl px-3 py-2 text-left text-xs font-semibold text-red-600 transition hover:bg-red-50">
                                        Đăng xuất
                                    </button>
                                </div>
                            </Transition>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 px-5 py-6 lg:px-8 lg:py-8">
                <slot />
            </main>
        </div>

        <!-- Flash Toast -->
        <Transition enter-active-class="transition duration-200 ease-out" enter-from-class="translate-y-2 opacity-0"
            enter-to-class="translate-y-0 opacity-100" leave-active-class="transition duration-150 ease-in"
            leave-from-class="opacity-100" leave-to-class="opacity-0">
            <div v-if="toast.visible" :class="[
                'fixed bottom-5 right-5 z-50 flex max-w-sm items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold shadow-lg ring-1',
                toast.type === 'error'
                    ? 'bg-red-600 text-white ring-red-700'
                    : 'bg-[#0A0A0A] text-white ring-black/10',
            ]">
                <span :class="[
                    'inline-block h-2.5 w-2.5 shrink-0 rounded-full',
                    toast.type === 'error' ? 'bg-red-200' : 'bg-[#F4C414]',
                ]" />
                <span>{{ toast.message }}</span>
                <button type="button" class="ml-2 text-white/70 hover:text-white" @click="toast.visible = false">
                    ✕
                </button>
            </div>
        </Transition>
    </div>
</template>
