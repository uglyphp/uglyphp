<script setup lang="ts">
interface Feature {
  title: string
  details: string
  link: string
  linkText: string
  icon: string
}

const features: Feature[] = [
  {
    title: 'Styles in PHP',
    details:
      "Describe a component's appearance with a fluent builder. The definition lives next to your PHP logic, not in a drifting CSS file.",
    link: '/guide/styles',
    linkText: 'Writing styles',
    icon: 'm6.75 7.5 3 2.25-3 2.25m4.5 0h3m-9 8.25h13.5A2.25 2.25 0 0 0 21 18V6a2.25 2.25 0 0 0-2.25-2.25H5.25A2.25 2.25 0 0 0 3 6v12a2.25 2.25 0 0 0 2.25 2.25Z',
  },
  {
    title: 'Scoped & deterministic',
    details:
      'Every style compiles to a content-based class name. Identical styles collapse onto one class, regardless of call order.',
    link: '/guide/compilation',
    linkText: 'How compilation works',
    icon: 'M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z',
  },
  {
    title: 'States & responsive',
    details:
      'Pseudo-classes, pseudo-elements, custom states, and media queries — all expressed as plain PHP closures.',
    link: '/guide/responsive',
    linkText: 'Responsive styles',
    icon: 'M10.5 1.5H8.25A2.25 2.25 0 0 0 6 3.75v16.5a2.25 2.25 0 0 0 2.25 2.25h7.5A2.25 2.25 0 0 0 18 20.25V3.75a2.25 2.25 0 0 0-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3',
  },
  {
    title: 'Laravel-native',
    details:
      'Auto-discovered service provider and publishable config. Use the Style API directly from controllers, actions, or view composers.',
    link: '/guide/laravel',
    linkText: 'Laravel integration',
    icon: 'M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75Z',
  },
]
</script>

<template>
  <section class="uphp-features">
    <div class="uphp-features__grid">
      <a
        v-for="feature in features"
        :key="feature.title"
        class="uphp-feature"
        :href="feature.link"
      >
        <span class="uphp-feature__icon" aria-hidden="true">
          <svg
            xmlns="http://www.w3.org/2000/svg"
            fill="none"
            viewBox="0 0 24 24"
            stroke-width="1.5"
            stroke="currentColor"
          >
            <path stroke-linecap="round" stroke-linejoin="round" :d="feature.icon" />
          </svg>
        </span>
        <h2 class="uphp-feature__title">{{ feature.title }}</h2>
        <p class="uphp-feature__details">{{ feature.details }}</p>
        <span class="uphp-feature__link">
          {{ feature.linkText }}
          <svg
            xmlns="http://www.w3.org/2000/svg"
            fill="none"
            viewBox="0 0 24 24"
            stroke-width="2"
            stroke="currentColor"
            class="uphp-feature__arrow"
          >
            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
          </svg>
        </span>
      </a>
    </div>
  </section>
</template>

<style scoped>
.uphp-features {
  max-width: 1152px;
  margin: 0 auto;
  padding: 0 24px;
}

.uphp-features__grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 24px;
}

@media (max-width: 960px) {
  .uphp-features__grid {
    grid-template-columns: repeat(2, 1fr);
  }
}

@media (max-width: 640px) {
  .uphp-features__grid {
    grid-template-columns: 1fr;
  }
}

.uphp-feature {
  display: block;
  border: 1px solid var(--vp-c-border);
  border-radius: 12px;
  padding: 24px;
  background-color: var(--vp-c-bg-soft);
  transition: border-color 0.25s, background-color 0.25s;
  text-decoration: none;
}

.uphp-feature:hover {
  border-color: var(--vp-c-brand-1);
}

.uphp-feature__icon {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 44px;
  height: 44px;
  border-radius: 10px;
  background-color: var(--vp-c-brand-soft);
  color: var(--vp-c-brand-1);
  margin-bottom: 20px;
}

.uphp-feature__icon svg {
  width: 24px;
  height: 24px;
}

.uphp-feature__title {
  margin: 0 0 8px;
  border: 0;
  padding: 0;
  font-size: 16px;
  font-weight: 600;
  line-height: 1.4;
  color: var(--vp-c-text-1);
  letter-spacing: -0.01em;
}

.uphp-feature__details {
  margin: 0 0 16px;
  font-size: 14px;
  line-height: 1.6;
  color: var(--vp-c-text-2);
}

.uphp-feature__link {
  display: inline-flex;
  align-items: center;
  gap: 4px;
  font-size: 14px;
  font-weight: 500;
  color: var(--vp-c-brand-1);
}

.uphp-feature__arrow {
  width: 15px;
  height: 15px;
  transition: transform 0.25s;
}

.uphp-feature:hover .uphp-feature__arrow {
  transform: translateX(3px);
}
</style>
