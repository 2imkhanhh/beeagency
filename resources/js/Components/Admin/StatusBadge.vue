<script setup>
import { computed } from 'vue';

const props = defineProps({
    status: {
        type: [String, Boolean],
        required: true,
    },
});

const meta = computed(() => {
    if (props.status === true) return { text: 'Hiển thị', cls: 'bg-emerald-50 text-emerald-700 ring-emerald-200' };
    if (props.status === false) return { text: 'Đang ẩn', cls: 'bg-stone-100 text-stone-600 ring-stone-200' };

    const map = {
        new: { text: 'Mới tiếp nhận', cls: 'bg-[#FCE98B] text-[#0A0A0A] ring-[#F4C414]' },
        contacted: { text: 'Đã liên hệ', cls: 'bg-blue-50 text-blue-700 ring-blue-200' },
        in_progress: { text: 'Đang tư vấn', cls: 'bg-purple-50 text-purple-700 ring-purple-200' },
        reviewing: { text: 'Đang xem xét', cls: 'bg-blue-50 text-blue-700 ring-blue-200' },
        interview: { text: 'Mời phỏng vấn', cls: 'bg-purple-50 text-purple-700 ring-purple-200' },
        accepted: { text: 'Đã nhận', cls: 'bg-emerald-50 text-emerald-700 ring-emerald-200' },
        rejected: { text: 'Từ chối', cls: 'bg-red-50 text-red-700 ring-red-200' },
        closed: { text: 'Đã đóng', cls: 'bg-stone-100 text-stone-600 ring-stone-200' },
    };

    return map[props.status] || { text: String(props.status), cls: 'bg-stone-100 text-stone-700 ring-stone-200' };
});
</script>

<template>
    <span :class="['inline-flex items-center whitespace-nowrap rounded-full px-2.5 py-0.5 text-[11px] font-semibold ring-1 ring-inset', meta.cls]">
        {{ meta.text }}
    </span>
</template>

