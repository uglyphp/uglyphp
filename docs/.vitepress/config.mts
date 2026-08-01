import { defineConfig } from 'vitepress'

// https://vitepress.dev/reference/site-config
export default defineConfig({
  title: 'UglyPHP',
  description: 'A PHP-first styling engine for Laravel. Write ugly. Ship beautiful.',
  lang: 'en-US',
  cleanUrls: true,
  lastUpdated: true,

  // Contributor notes that ship in the repo but are not site pages.
  srcExclude: ['art/README.md'],

  head: [
    ['link', { rel: 'icon', type: 'image/png', href: '/art/uglyphp-mark.png' }],
    ['meta', { name: 'theme-color', content: '#6D4AFF' }],
    ['meta', { property: 'og:type', content: 'website' }],
    ['meta', { property: 'og:title', content: 'UglyPHP' }],
    ['meta', { property: 'og:description', content: 'A typed, zero-runtime design-system engine for Laravel.' }],
    ['meta', { property: 'og:url', content: 'https://uglyphp.dev/' }],
    ['meta', { property: 'og:image', content: 'https://uglyphp.dev/art/uglyphp-logo.png' }],
    ['meta', { name: 'twitter:card', content: 'summary_large_image' }],
    ['meta', { name: 'twitter:site', content: '@uglyphp' }],
  ],

  themeConfig: {
    // https://vitepress.dev/reference/default-theme-config
    logo: {
      light: '/art/uglyphp-mark.png',
      dark: '/art/uglyphp-mark-dark.png',
    },
    siteTitle: 'UglyPHP',

    nav: [
      { text: 'Guide', link: '/guide/getting-started', activeMatch: '/guide/' },
      { text: 'Roadmap', link: '/guide/roadmap' },
    ],

    socialLinks: [
      { icon: 'x', link: 'https://x.com/uglyphp' },
    ],

    sidebar: {
      '/guide/': [
        {
          text: 'Introduction',
          collapsed: false,
          items: [
            { text: 'Getting started', link: '/guide/getting-started' },
          ],
        },
        {
          text: 'Writing styles',
          collapsed: false,
          items: [
            { text: 'Styles', link: '/guide/styles' },
            { text: 'States', link: '/guide/states' },
            { text: 'Responsive', link: '/guide/responsive' },
            { text: 'Error handling', link: '/guide/errors' },
          ],
        },
        {
          text: 'Design system',
          collapsed: false,
          items: [
            { text: 'Tokens', link: '/guide/tokens' },
            { text: 'Themes', link: '/guide/themes' },
            { text: 'Recipes', link: '/guide/recipes' },
          ],
        },
        {
          text: 'UI kit',
          collapsed: false,
          items: [
            { text: 'Components', link: '/guide/components' },
          ],
        },
        {
          text: 'Under the hood',
          collapsed: false,
          items: [
            { text: 'How compilation works', link: '/guide/compilation' },
            { text: 'Architecture', link: '/guide/architecture' },
          ],
        },
        {
          text: 'Laravel',
          collapsed: false,
          items: [
            { text: 'Laravel integration', link: '/guide/laravel' },
            { text: 'The blueprint', link: '/guide/blueprint' },
            { text: 'Building a stylesheet', link: '/guide/build' },
          ],
        },
        {
          text: 'Project',
          collapsed: false,
          items: [
            { text: 'Roadmap', link: '/guide/roadmap' },
          ],
        },
      ],
    },

    // Built-in local search (no external service required).
    search: {
      provider: 'local',
    },

    outline: {
      level: [2, 3],
      label: 'On this page',
    },

    // editLink is intentionally omitted until the public repository exists.

    footer: {
      message:
        'Released under the MIT License. · <a href="https://uglyphp.dev/">uglyphp.dev</a> · <a href="https://x.com/uglyphp">@uglyphp</a>',
      copyright: 'Copyright © 2026 UglyPHP',
    },

    docFooter: {
      prev: 'Previous',
      next: 'Next',
    },
  },
})
