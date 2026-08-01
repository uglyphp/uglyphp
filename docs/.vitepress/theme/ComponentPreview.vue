<script setup lang="ts">
import { computed, ref } from 'vue'
import previews from '../data/component-previews.json'

interface Showcase {
  title: string
  blade: string
  html: string
  css: string
}

const props = defineProps<{ component: string }>()

const showcases = computed<Showcase[]>(
  () => (previews as Record<string, Showcase[]>)[props.component] ?? [],
)

// Per-showcase active tab ('blade' | 'css') and copy state.
const tabs = ref<Record<number, 'blade' | 'css'>>({})
const copied = ref<Record<number, boolean>>({})

function tabFor(i: number): 'blade' | 'css' {
  return tabs.value[i] ?? 'blade'
}

function setTab(i: number, tab: 'blade' | 'css') {
  tabs.value = { ...tabs.value, [i]: tab }
}

async function copy(i: number, text: string) {
  try {
    await navigator.clipboard.writeText(text)
    copied.value = { ...copied.value, [i]: true }
    setTimeout(() => {
      copied.value = { ...copied.value, [i]: false }
    }, 1500)
  } catch {
    /* clipboard unavailable — ignore */
  }
}
</script>

<template>
  <div class="uphp-preview" v-if="showcases.length">
    <div v-for="(sc, i) in showcases" :key="i" class="uphp-preview__block">
      <div class="uphp-preview__label" v-if="sc.title">{{ sc.title }}</div>

      <!-- The real, engine-rendered component: scoped CSS + true HTML. -->
      <div class="uphp-preview__stage">
        <!-- eslint-disable-next-line vue/no-v-html -->
        <div v-html="`<style>${sc.css}</style>${sc.html}`" class="uphp-preview__render" />
      </div>

      <div class="uphp-preview__code">
        <div class="uphp-preview__tabs">
          <button
            class="uphp-preview__tab"
            :class="{ 'is-active': tabFor(i) === 'blade' }"
            @click="setTab(i, 'blade')"
          >Blade</button>
          <button
            class="uphp-preview__tab"
            :class="{ 'is-active': tabFor(i) === 'css' }"
            @click="setTab(i, 'css')"
          >CSS</button>
          <button
            class="uphp-preview__copy"
            @click="copy(i, tabFor(i) === 'blade' ? sc.blade : sc.css)"
          >{{ copied[i] ? 'Copied' : 'Copy' }}</button>
        </div>
        <pre class="uphp-preview__pre"><code>{{ tabFor(i) === 'blade' ? sc.blade : sc.css }}</code></pre>
      </div>
    </div>
  </div>
  <div class="uphp-preview uphp-preview--empty" v-else>
    No preview available for <code>{{ component }}</code>.
  </div>
</template>

<style scoped>
.uphp-preview {
  margin: 16px 0 24px;
}

.uphp-preview__block {
  border: 1px solid var(--vp-c-border);
  border-radius: 12px;
  overflow: hidden;
  margin-bottom: 20px;
  background-color: var(--vp-c-bg);
}

.uphp-preview__label {
  padding: 8px 16px;
  font-size: 12px;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.04em;
  color: var(--vp-c-text-2);
  border-bottom: 1px solid var(--vp-c-border);
  background-color: var(--vp-c-bg-soft);
}

.uphp-preview__stage {
  padding: 28px 24px;
  /* A neutral, light canvas so components read the same in light and dark. */
  background-color: #ffffff;
  background-image:
    linear-gradient(45deg, #f4f4f5 25%, transparent 25%),
    linear-gradient(-45deg, #f4f4f5 25%, transparent 25%),
    linear-gradient(45deg, transparent 75%, #f4f4f5 75%),
    linear-gradient(-45deg, transparent 75%, #f4f4f5 75%);
  background-size: 16px 16px;
  background-position: 0 0, 0 8px, 8px -8px, -8px 0;
}

.uphp-preview__render {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 12px;
}

.uphp-preview__code {
  border-top: 1px solid var(--vp-c-border);
}

.uphp-preview__tabs {
  display: flex;
  align-items: center;
  gap: 4px;
  padding: 6px 8px;
  background-color: var(--vp-c-bg-soft);
  border-bottom: 1px solid var(--vp-c-border);
}

.uphp-preview__tab {
  padding: 4px 12px;
  font-size: 13px;
  font-weight: 500;
  color: var(--vp-c-text-2);
  border-radius: 6px;
  transition: color 0.2s, background-color 0.2s;
}

.uphp-preview__tab.is-active {
  color: var(--vp-c-brand-1);
  background-color: var(--vp-c-brand-soft);
}

.uphp-preview__copy {
  margin-left: auto;
  padding: 4px 12px;
  font-size: 13px;
  font-weight: 500;
  color: var(--vp-c-text-2);
  border-radius: 6px;
}

.uphp-preview__copy:hover {
  color: var(--vp-c-brand-1);
}

.uphp-preview__pre {
  margin: 0;
  padding: 16px;
  overflow-x: auto;
  font-size: 13px;
  line-height: 1.5;
  background-color: var(--vp-code-block-bg);
}

.uphp-preview__pre code {
  font-family: var(--vp-font-family-mono);
  color: var(--vp-c-text-1);
  white-space: pre;
}

.uphp-preview--empty {
  padding: 16px;
  border: 1px dashed var(--vp-c-border);
  border-radius: 8px;
  color: var(--vp-c-text-2);
  font-size: 14px;
}
</style>
