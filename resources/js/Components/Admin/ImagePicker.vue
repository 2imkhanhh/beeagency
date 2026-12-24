<script setup>
import { ref } from 'vue';

const props = defineProps({
    modelValue: {
        type: String,
        default: '',
    },
    label: {
        type: String,
        default: 'Hình ảnh',
    },
    folder: {
        type: String,
        default: 'general',
    },
    hint: {
        type: String,
        default: 'Tải ảnh lên (JPG, PNG, WebP, SVG tối đa 5MB) hoặc dán đường dẫn URL ảnh.',
    },
});

const emit = defineEmits(['update:modelValue']);

const uploading = ref(false);
const errorMsg = ref('');
const fileInput = ref(null);

const handleFileChange = async (event) => {
    const file = event.target.files?.[0];
    if (!file) return;

    errorMsg.value = '';
    uploading.value = true;

    try {
        const formData = new FormData();
        formData.append('file', file);
        formData.append('folder', props.folder);

        const response = await window.axios.post('/admin/media/upload', formData, {
            headers: { 'Content-Type': 'multipart/form-data' },
        });

        emit('update:modelValue', response.data.path);
    } catch (err) {
        errorMsg.value = err?.response?.data?.message || 'Không thể tải ảnh lên. Vui lòng thử lại.';
    } finally {
        uploading.value = false;
        if (fileInput.value) fileInput.value.value = '';
    }
};
</script>

<template>
    <div>
        <label class="block text-sm font-semibold text-[#0A0A0A]">{{ label }}</label>
        <div class="mt-2 flex flex-col gap-3 rounded-2xl border border-[#E6E4DC] bg-[#FAF9F5] p-3 sm:flex-row sm:items-center">
            <div class="flex h-20 w-28 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-[#E6E4DC] bg-white">
                <img
                    v-if="modelValue"
                    :src="modelValue"
                    alt="Preview"
                    class="h-full w-full object-cover"
                />
                <span v-else class="text-xs text-[#8E8B80]">Chưa có ảnh</span>
            </div>

            <div class="min-w-0 flex-1 space-y-2">
                <input
                    type="text"
                    :value="modelValue || ''"
                    @input="$emit('update:modelValue', $event.target.value)"
                    placeholder="https://... hoặc /storage/uploads/..."
                    class="w-full rounded-xl border border-[#D8D5CA] bg-white px-3 py-2 text-xs outline-none focus:border-[#0A0A0A]"
                />
                <div class="flex flex-wrap items-center gap-2">
                    <label class="cursor-pointer rounded-full bg-[#0A0A0A] px-3.5 py-1.5 text-xs font-semibold text-white transition hover:bg-[#222]">
                        {{ uploading ? 'Đang tải...' : 'Chọn ảnh tải lên' }}
                        <input
                            ref="fileInput"
                            type="file"
                            accept="image/*,.svg"
                            class="hidden"
                            :disabled="uploading"
                            @change="handleFileChange"
                        />
                    </label>
                    <button
                        v-if="modelValue"
                        type="button"
                        @click="$emit('update:modelValue', '')"
                        class="rounded-full border border-[#D8D5CA] bg-white px-3 py-1.5 text-xs font-medium text-[#4A4A4A] hover:border-red-400 hover:text-red-600"
                    >
                        Xóa ảnh
                    </button>
                </div>
                <p v-if="errorMsg" class="text-xs font-medium text-red-600">{{ errorMsg }}</p>
                <p v-else-if="hint" class="text-[11px] text-[#727067]">{{ hint }}</p>
            </div>
        </div>
    </div>
</template>

