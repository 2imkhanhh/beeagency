<script setup>
import { computed, ref } from 'vue';

const props = defineProps({
    modelValue: {
        type: String,
        default: '',
    },
    label: {
        type: String,
        default: 'Video',
    },
    folder: {
        type: String,
        default: 'general',
    },
    hint: {
        type: String,
        default: 'Tải lên video MP4/WebM/MOV (tối đa 50MB) hoặc dán đường dẫn YouTube, Vimeo.',
    },
});

const emit = defineEmits(['update:modelValue']);

const uploading = ref(false);
const uploadPercent = ref(0);
const errorMsg = ref('');
const fileInput = ref(null);

const resolvedPreview = computed(() => {
    const val = (props.modelValue || '').trim();
    if (!val) return null;

    const ytMatch = val.match(/(?:youtube\.com\/(?:watch\?(?:.*&)?v=|embed\/|shorts\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/i);
    if (ytMatch) {
        return {
            type: 'iframe',
            src: `https://www.youtube.com/embed/${ytMatch[1]}?rel=0`,
        };
    }

    const vimeoMatch = val.match(/vimeo\.com\/(?:video\/)?(\d+)/i);
    if (vimeoMatch) {
        return {
            type: 'iframe',
            src: `https://player.vimeo.com/video/${vimeoMatch[1]}`,
        };
    }

    return {
        type: 'video',
        src: val,
    };
});

const handleFileChange = async (event) => {
    const file = event.target.files?.[0];
    if (!file) return;

    errorMsg.value = '';
    uploading.value = true;
    uploadPercent.value = 0;

    try {
        const formData = new FormData();
        formData.append('file', file);
        formData.append('folder', props.folder);

        const response = await window.axios.post('/admin/media/upload-video', formData, {
            headers: { 'Content-Type': 'multipart/form-data' },
            onUploadProgress: (progressEvent) => {
                if (progressEvent.total) {
                    uploadPercent.value = Math.round((progressEvent.loaded * 100) / progressEvent.total);
                }
            },
        });

        emit('update:modelValue', response.data.path);
    } catch (err) {
        errorMsg.value = err?.response?.data?.message || 'Không thể tải video lên. Kiểm tra dung lượng tối đa 50MB và cấu hình upload của server.';
    } finally {
        uploading.value = false;
        uploadPercent.value = 0;
        if (fileInput.value) fileInput.value.value = '';
    }
};
</script>

<template>
    <div>
        <label class="block text-sm font-semibold text-[#0A0A0A]">{{ label }}</label>
        <div class="mt-2 flex flex-col gap-3 rounded-2xl border border-[#E6E4DC] bg-[#FAF9F5] p-3 sm:flex-row sm:items-center">
            <div class="relative flex aspect-video w-full shrink-0 items-center justify-center overflow-hidden rounded-xl border border-[#E6E4DC] bg-[#0A0A0A] sm:w-44">
                <iframe
                    v-if="resolvedPreview && resolvedPreview.type === 'iframe'"
                    :src="resolvedPreview.src"
                    title="Video preview"
                    class="h-full w-full border-0"
                    referrerpolicy="strict-origin-when-cross-origin"
                    allowfullscreen
                />
                <video
                    v-else-if="resolvedPreview && resolvedPreview.type === 'video'"
                    :src="resolvedPreview.src"
                    controls
                    preload="metadata"
                    class="h-full w-full object-cover"
                />
                <span v-else class="text-xs text-[#8E8B80]">Chưa có video</span>
            </div>

            <div class="min-w-0 flex-1 space-y-2">
                <input
                    type="text"
                    :value="modelValue || ''"
                    @input="$emit('update:modelValue', $event.target.value)"
                    placeholder="https://youtube.com/... hoặc /storage/uploads/videos/..."
                    class="w-full rounded-xl border border-[#D8D5CA] bg-white px-3 py-2 text-xs outline-none focus:border-[#0A0A0A]"
                />
                <div class="flex flex-wrap items-center gap-2">
                    <label class="cursor-pointer rounded-full bg-[#0A0A0A] px-3.5 py-1.5 text-xs font-semibold text-white transition hover:bg-[#222]">
                        {{ uploading ? `Đang tải lên (${uploadPercent}%)...` : 'Chọn video tải lên' }}
                        <input
                            ref="fileInput"
                            type="file"
                            accept="video/mp4,video/webm,video/quicktime,.mp4,.webm,.mov"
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
                        Xóa video
                    </button>
                </div>
                <p v-if="errorMsg" class="text-xs font-medium text-red-600">{{ errorMsg }}</p>
                <p v-else-if="hint" class="text-[11px] text-[#727067]">{{ hint }}</p>
            </div>
        </div>
    </div>
</template>

