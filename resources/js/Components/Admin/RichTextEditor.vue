<script setup>
import { onMounted, ref, watch } from 'vue';

const props = defineProps({
    modelValue: {
        type: String,
        default: '',
    },
    label: {
        type: String,
        default: 'Nội dung chi tiết',
    },
    minHeight: {
        type: String,
        default: '260px',
    },
});

const emit = defineEmits(['update:modelValue']);
const editorRef = ref(null);
const htmlMode = ref(false);

onMounted(() => {
    if (editorRef.value) {
        editorRef.value.innerHTML = props.modelValue || '<p></p>';
    }
});

watch(
    () => props.modelValue,
    (newVal) => {
        if (!htmlMode.value && editorRef.value && editorRef.value.innerHTML !== newVal) {
            editorRef.value.innerHTML = newVal || '';
        }
    }
);

const syncContent = () => {
    if (editorRef.value) {
        emit('update:modelValue', editorRef.value.innerHTML);
    }
};

const exec = (command, value = null) => {
    editorRef.value?.focus();
    document.execCommand(command, false, value);
    syncContent();
};

const insertLink = () => {
    const url = window.prompt('Nhập đường dẫn URL (https://...):');
    if (url) exec('createLink', url);
};

const toggleHtmlMode = () => {
    htmlMode.value = !htmlMode.value;
    if (!htmlMode.value) {
        setTimeout(() => {
            if (editorRef.value) {
                editorRef.value.innerHTML = props.modelValue || '';
            }
        }, 0);
    }
};
</script>

<template>
    <div>
        <div class="flex items-center justify-between">
            <label class="block text-sm font-semibold text-[#0A0A0A]">{{ label }}</label>
            <button
                type="button"
                @click="toggleHtmlMode"
                class="text-xs font-semibold text-[#4A4A4A] underline hover:text-[#0A0A0A]"
            >
                {{ htmlMode ? 'Chế độ Trực quan' : 'Xem mã HTML' }}
            </button>
        </div>

        <div class="mt-1.5 overflow-hidden rounded-2xl border border-[#D8D5CA] bg-white">
            <div v-if="!htmlMode" class="flex flex-wrap items-center gap-1 border-b border-[#E6E4DC] bg-[#FAF9F5] px-3 py-2">
                <button type="button" @click="exec('formatBlock', 'P')" class="rounded-lg px-2.5 py-1 text-xs font-semibold hover:bg-[#E6E4DC]">Đoạn</button>
                <button type="button" @click="exec('formatBlock', 'H2')" class="rounded-lg px-2.5 py-1 text-xs font-bold hover:bg-[#E6E4DC]">H2</button>
                <button type="button" @click="exec('formatBlock', 'H3')" class="rounded-lg px-2.5 py-1 text-xs font-bold hover:bg-[#E6E4DC]">H3</button>
                <span class="mx-1 h-4 w-px bg-[#D8D5CA]" />
                <button type="button" @click="exec('bold')" class="rounded-lg px-2.5 py-1 text-xs font-bold hover:bg-[#E6E4DC]">B</button>
                <button type="button" @click="exec('italic')" class="rounded-lg px-2.5 py-1 text-xs italic hover:bg-[#E6E4DC]">I</button>
                <button type="button" @click="exec('underline')" class="rounded-lg px-2.5 py-1 text-xs underline hover:bg-[#E6E4DC]">U</button>
                <span class="mx-1 h-4 w-px bg-[#D8D5CA]" />
                <button type="button" @click="exec('insertUnorderedList')" class="rounded-lg px-2.5 py-1 text-xs font-medium hover:bg-[#E6E4DC]">• Danh sách</button>
                <button type="button" @click="exec('insertOrderedList')" class="rounded-lg px-2.5 py-1 text-xs font-medium hover:bg-[#E6E4DC]">1. Danh sách</button>
                <button type="button" @click="exec('formatBlock', 'BLOCKQUOTE')" class="rounded-lg px-2.5 py-1 text-xs font-medium hover:bg-[#E6E4DC]">“ Trích dẫn</button>
                <button type="button" @click="insertLink" class="rounded-lg px-2.5 py-1 text-xs font-medium hover:bg-[#E6E4DC]">Chèn Link</button>
            </div>

            <textarea
                v-if="htmlMode"
                :value="modelValue"
                @input="$emit('update:modelValue', $event.target.value)"
                :style="{ minHeight }"
                class="w-full p-4 font-mono text-xs outline-none"
            />
            <div
                v-else
                ref="editorRef"
                contenteditable="true"
                @input="syncContent"
                :style="{ minHeight }"
                class="prose max-w-none p-4 text-sm leading-relaxed outline-none [&_blockquote]:border-l-4 [&_blockquote]:border-[#F4C414] [&_blockquote]:pl-3 [&_h2]:mt-4 [&_h2]:mb-2 [&_h2]:text-lg [&_h2]:font-bold [&_h3]:mt-3 [&_h3]:mb-1.5 [&_h3]:text-base [&_h3]:font-bold [&_ol]:list-decimal [&_ol]:pl-5 [&_p]:mb-3 [&_ul]:list-disc [&_ul]:pl-5"
            />
        </div>
    </div>
</template>

