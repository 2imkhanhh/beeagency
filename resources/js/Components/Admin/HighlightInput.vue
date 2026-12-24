<script setup>
import { onMounted, ref, watch } from 'vue';

const props = defineProps({
    modelValue: {
        type: String,
        default: '',
    },
    label: {
        type: String,
        default: '',
    },
    multiline: {
        type: Boolean,
        default: false,
    },
    rows: {
        type: Number,
        default: 3,
    },
    placeholder: {
        type: String,
        default: '',
    },
});

const emit = defineEmits(['update:modelValue']);
const editorRef = ref(null);
const lastEmitted = ref(null);

const escapeHtml = (str) =>
    String(str ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;');

const markupToHtml = (text) => {
    const raw = String(text ?? '');
    const lines = props.multiline ? raw.split('\n') : [raw.replace(/\n+/g, ' ')];

    return lines
        .map((line) => {
            const escaped = escapeHtml(line).replace(
                /\[\[(.+?)\]\]/g,
                '<mark data-hl="1" style="background-color: transparent; color: #D49B00; font-weight: 500;">$1</mark>'
            );
            return `<div>${escaped || '<br>'}</div>`;
        })
        .join('');
};

const extractInline = (node) => {
    if (node.nodeType === Node.TEXT_NODE) {
        return node.textContent || '';
    }
    if (node.nodeType !== Node.ELEMENT_NODE) {
        return '';
    }

    const tag = node.tagName;
    if (tag === 'BR') {
        return '\n';
    }

    let inner = '';
    node.childNodes.forEach((child) => {
        inner += extractInline(child);
    });

    if (tag === 'MARK' || node.dataset?.hl === '1') {
        const clean = inner.replace(/\n/g, '');
        return clean ? `[[${clean}]]` : '';
    }

    return inner;
};

const domToMarkup = (root) => {
    if (!root) return '';

    const parts = [];
    let currentLine = '';

    const flushLine = () => {
        parts.push(currentLine);
        currentLine = '';
    };

    root.childNodes.forEach((child) => {
        if (child.nodeType === Node.ELEMENT_NODE && (child.tagName === 'DIV' || child.tagName === 'P')) {
            if (currentLine !== '') {
                flushLine();
            }
            // Empty block with only <br> represents an empty line
            if (child.childNodes.length === 1 && child.firstChild.tagName === 'BR') {
                parts.push('');
            } else {
                let blockText = '';
                child.childNodes.forEach((grand) => {
                    if (grand.nodeType === Node.ELEMENT_NODE && grand.tagName === 'BR') return;
                    blockText += extractInline(grand);
                });
                parts.push(blockText);
            }
        } else {
            currentLine += extractInline(child);
        }
    });

    if (currentLine !== '' || parts.length === 0) {
        parts.push(currentLine);
    }

    const joined = parts.join('\n').replace(/\u00A0/g, ' ');
    return props.multiline ? joined : joined.replace(/\n+/g, ' ');
};

const renderFromProp = (val) => {
    if (!editorRef.value) return;
    editorRef.value.innerHTML = markupToHtml(val);
    lastEmitted.value = val ?? '';
};

onMounted(() => {
    renderFromProp(props.modelValue);
});

watch(
    () => props.modelValue,
    (newVal) => {
        const normalized = newVal ?? '';
        if (normalized !== lastEmitted.value && editorRef.value) {
            const currentDom = domToMarkup(editorRef.value);
            if (currentDom !== normalized) {
                renderFromProp(normalized);
            }
        }
    }
);

const syncFromDom = () => {
    if (!editorRef.value) return;
    const val = domToMarkup(editorRef.value);
    lastEmitted.value = val;
    emit('update:modelValue', val);
};

const handleKeydown = (event) => {
    if (!props.multiline && event.key === 'Enter') {
        event.preventDefault();
    }
};

const handlePaste = (event) => {
    event.preventDefault();
    const text = event.clipboardData?.getData('text/plain') || '';
    const cleaned = props.multiline ? text : text.replace(/\r?\n/g, ' ');
    document.execCommand('insertText', false, cleaned);
    syncFromDom();
};

const wrapHighlight = () => {
    const el = editorRef.value;
    if (!el) return;
    el.focus();

    const selection = window.getSelection();
    if (!selection || selection.rangeCount === 0) return;

    const range = selection.getRangeAt(0);
    if (!el.contains(range.commonAncestorContainer)) return;

    // If cursor/selection is inside an existing <mark>, toggle it off (unwrap)
    let ancestor = range.commonAncestorContainer;
    if (ancestor.nodeType === Node.TEXT_NODE) ancestor = ancestor.parentElement;
    const existingMark = ancestor?.closest?.('mark[data-hl="1"]');

    if (existingMark && el.contains(existingMark)) {
        const textNode = document.createTextNode(existingMark.textContent || '');
        existingMark.replaceWith(textNode);
        const nextRange = document.createRange();
        nextRange.selectNodeContents(textNode);
        selection.removeAllRanges();
        selection.addRange(nextRange);
        syncFromDom();
        return;
    }

    if (range.collapsed) {
        const mark = document.createElement('mark');
        mark.setAttribute('data-hl', '1');
        mark.setAttribute('style', 'background-color: transparent; color: #D49B00; font-weight: 500;');
        mark.textContent = 'từ nhấn mạnh';
        range.insertNode(mark);
        const nextRange = document.createRange();
        nextRange.selectNodeContents(mark);
        selection.removeAllRanges();
        selection.addRange(nextRange);
        syncFromDom();
        return;
    }

    const selectedText = range.toString();
    if (!selectedText.trim()) return;

    const mark = document.createElement('mark');
    mark.setAttribute('data-hl', '1');
    mark.setAttribute('style', 'background-color: transparent; color: #D49B00; font-weight: 800;');
    mark.textContent = selectedText;

    range.deleteContents();
    range.insertNode(mark);

    const nextRange = document.createRange();
    nextRange.setStartAfter(mark);
    nextRange.collapse(true);
    selection.removeAllRanges();
    selection.addRange(nextRange);

    syncFromDom();
};
</script>

<template>
    <div>
        <div v-if="label" class="mb-1.5 flex items-center justify-between gap-2">
            <label class="text-sm font-semibold text-[#0A0A0A]">{{ label }}</label>
            <button
                type="button"
                @mousedown.prevent="wrapHighlight"
                class="rounded-full bg-[#FCE98B] px-3 py-1 text-[11px] font-bold text-[#0A0A0A] transition hover:bg-[#F4C414]"
                title="Bôi đen cụm từ rồi nhấn để chuyển chữ màu vàng nổi bật (nhấn lại để bỏ)"
            >
                Đánh dấu vàng
            </button>
        </div>

        <div
            ref="editorRef"
            contenteditable="true"
            @input="syncFromDom"
            @keydown="handleKeydown"
            @paste="handlePaste"
            :data-placeholder="placeholder"
            :style="multiline ? { minHeight: `${Math.max(rows, 2) * 1.75 + 1}rem` } : {}"
            class="w-full rounded-xl border border-[#D8D5CA] bg-white px-3.5 py-2.5 text-sm leading-relaxed text-[#0A0A0A] outline-none transition focus:border-[#0A0A0A] [&_div]:min-h-[1.4em]"
        />
    </div>
</template>
