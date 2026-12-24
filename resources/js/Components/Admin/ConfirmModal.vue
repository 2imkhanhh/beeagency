<script setup>
defineProps({
    open: Boolean,
    title: {
        type: String,
        default: 'Xác nhận xóa',
    },
    message: {
        type: String,
        default: 'Bạn có chắc chắn muốn xóa mục này? Hành động này không thể hoàn tác.',
    },
    confirmLabel: {
        type: String,
        default: 'Xóa',
    },
});

defineEmits(['close', 'confirm']);
</script>

<template>
    <div v-if="open" class="fixed inset-0 z-50 flex items-center justify-center bg-black/45 p-4">
        <div class="w-full max-w-md rounded-3xl bg-white p-6 shadow-xl ring-1 ring-[#E6E4DC]">
            <h3 class="text-lg font-extrabold">{{ title }}</h3>
            <p class="mt-2 text-sm text-[#4A4A4A]">{{ message }}</p>
            <div class="mt-6 flex justify-end gap-2">
                <button
                    type="button"
                    @click="$emit('close')"
                    class="rounded-full border border-[#D8D5CA] px-4 py-2 text-sm font-semibold hover:bg-[#FAF9F5]"
                >
                    Hủy
                </button>
                <button
                    type="button"
                    @click="$emit('confirm')"
                    class="rounded-full bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700"
                >
                    {{ confirmLabel }}
                </button>
            </div>
        </div>
    </div>
</template>

