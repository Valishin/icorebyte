<script setup lang="ts">
  import { usePage } from '@inertiajs/vue3'
  import { onMounted, ref } from 'vue'

  const props = defineProps<{
    id            : number
    title?        : string
    description?  : string
    image?        : string
    ctaLabel?     : string
    ctaLink?      : string
    delaySeconds? : number
    showFrequency?: 'once' | 'session' | 'always'
    showPages?    : 'all' | 'home'
  }>()

  const LS_KEY   = `banner_modal_dismissed_${props.id}`
  const SS_KEY   = `banner_modal_seen_${props.id}`
  const visible  = ref(false)

  const isCurrentPageAllowed = (): boolean => {
    if (props.showPages !== 'home') return true
    return usePage().url === '/' || usePage().url === ''
  }

  const hasAlreadySeen = (): boolean => {
    const freq = props.showFrequency ?? 'once'
    try {
      if (freq === 'once')    return !!localStorage.getItem(LS_KEY)
      if (freq === 'session') return !!sessionStorage.getItem(SS_KEY)
    } catch { /* storage blocked */ }
    return false
  }

  const markSeen = () => {
    const freq = props.showFrequency ?? 'once'
    try {
      if (freq === 'once')    localStorage.setItem(LS_KEY, '1')
      if (freq === 'session') sessionStorage.setItem(SS_KEY, '1')
    } catch { /* noop */ }
  }

  onMounted(() => {
    if (!isCurrentPageAllowed() || hasAlreadySeen()) return
    const delay = (props.delaySeconds ?? 3) * 1000
    setTimeout(() => { visible.value = true }, delay)
  })

  const dismiss = () => {
    visible.value = false
    markSeen()
  }
</script>

<template>
  <Transition name="modal">
    <div v-if="visible" class="c-banner-modal" role="dialog" aria-modal="true" :aria-labelledby="`bm-title-${id}`" @click.self="dismiss">
      <div class="c-banner-modal__box">

        <div class="c-banner-modal__handle" aria-hidden="true" />

        <button class="c-banner-modal__close" aria-label="Cerrar" @click="dismiss">
          <svg viewBox="0 0 24 24" fill="none" width="18" height="18" stroke="currentColor" stroke-width="2" stroke-linecap="round">
            <path d="M18 6 6 18M6 6l12 12"/>
          </svg>
        </button>

        <img v-if="image" :src="image" alt="" aria-hidden="true" class="c-banner-modal__image" />

        <div class="c-banner-modal__body">
          <p v-if="title" :id="`bm-title-${id}`" class="c-banner-modal__title">{{ title }}</p>
          <p v-if="description" class="c-banner-modal__description">{{ description }}</p>
          <a
            v-if="ctaLink && ctaLabel"
            :href="ctaLink"
            class="c-banner-modal__cta"
            :target="ctaLink.startsWith('http') ? '_blank' : undefined"
            :rel="ctaLink.startsWith('http') ? 'noopener noreferrer' : undefined"
            @click="dismiss"
          >
            {{ ctaLabel }}
          </a>
        </div>

      </div>
    </div>
  </Transition>
</template>

<style lang="scss" scoped>
  .c-banner-modal {
    position: fixed;
    inset: 0;
    z-index: 200;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 1rem;
    background: rgba(0, 0, 0, 0.6);
    backdrop-filter: blur(6px);

    // ── Mobile: bottom sheet ─────────────────────────────────
    @media (max-width: 600px) {
      align-items: flex-end;
      padding: 0;
    }

    &__box {
      // Fija colores claros independientemente del tema global
      --color-text:      #111827;
      --color-text-muted: #4b5563;

      position: relative;
      background: #fff;
      color: var(--color-text);
      border-radius: 20px;
      box-shadow:
        0 2px 4px rgba(0,0,0,0.04),
        0 8px 24px rgba(0,0,0,0.12),
        0 32px 64px rgba(0,0,0,0.18);
      max-width: 580px;
      max-height: calc(100dvh - 2rem);
      width: 100%;
      overflow-y: auto;
      overflow-x: hidden;
      display: flex;
      flex-direction: column;

      @media (max-width: 600px) {
        max-height: 92dvh;
        border-radius: 20px 20px 0 0;
      }
    }

    // ── Handle decorativo en móvil ───────────────────────────
    &__handle {
      display: none;

      @media (max-width: 600px) {
        display: block;
        width: 36px;
        height: 4px;
        background: rgba(0, 0, 0, 0.15);
        border-radius: 2px;
        margin: 10px auto 0;
        flex-shrink: 0;
      }
    }

    &__close {
      position: absolute;
      top: 14px;
      right: 14px;
      z-index: 2;
      display: flex;
      align-items: center;
      justify-content: center;
      width: 34px;
      height: 34px;
      border-radius: 50%;
      background: rgba(0, 0, 0, 0.35);
      backdrop-filter: blur(4px);
      color: #fff;
      border: none;
      cursor: pointer;
      transition: background 0.15s, transform 0.15s;

      &:hover {
        background: rgba(0, 0, 0, 0.55);
        transform: scale(1.08);
      }

      @media (max-width: 600px) {
        // Con imagen el close queda sobre ella; sin imagen lo ponemos dentro del body
        background: rgba(0, 0, 0, 0.12);
        color: var(--color-text, #111);
        top: 10px;
        right: 10px;
      }
    }

    &__image {
      width: 100%;
      height: auto;
      display: block;
      flex-shrink: 0;
    }

    &__body {
      padding: 1.75rem 2rem 2rem;
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;

      @media (max-width: 600px) {
        padding: 1.25rem 1.5rem calc(1.5rem + env(safe-area-inset-bottom, 0px));
      }
    }

    &__title {
      font-size: 1.5rem;
      font-weight: 800;
      line-height: 1.2;
      color: var(--color-text, #111);
      margin: 0 0 0.625rem;
      letter-spacing: -0.02em;

      @media (max-width: 600px) {
        font-size: 1.25rem;
      }
    }

    &__description {
      font-size: 1rem;
      color: var(--color-text-muted, #555);
      margin: 0 0 1.5rem;
      line-height: 1.6;

      @media (max-width: 600px) {
        font-size: 0.9375rem;
        margin-bottom: 1.25rem;
      }
    }

    &__cta {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
      padding: 12px 24px;
      border: 1px solid var(--color-primary);
      border-radius: 8px;
      font-size: 0.9rem;
      font-weight: 600;
      text-decoration: none;
      cursor: pointer;
      background-color: var(--color-primary);
      color: #fff;
      transition:
        background-color 0.22s ease,
        color            0.22s ease,
        border-color     0.22s ease,
        transform        0.18s ease;

      @media (max-width: 600px) {
        width: 100%;
        padding: 14px 24px;
        font-size: 1rem;
      }

      &:hover {
        background-color: var(--color-secondary, var(--color-primary));
        border-color: var(--color-secondary, var(--color-primary));
        transform: translateY(-1px);
      }

      &:active {
        transform: translateY(0);
      }
    }
  }

  // ── Animación escritorio: escala ─────────────────────────
  @media (min-width: 601px) {
    .modal-enter-active {
      transition: opacity 0.3s ease;
      .c-banner-modal__box {
        transition: transform 0.35s cubic-bezier(0.34, 1.4, 0.64, 1), opacity 0.3s ease;
      }
    }
    .modal-leave-active {
      transition: opacity 0.2s ease;
      .c-banner-modal__box {
        transition: transform 0.2s ease, opacity 0.2s ease;
      }
    }
    .modal-enter-from {
      opacity: 0;
      .c-banner-modal__box { transform: scale(0.88) translateY(16px); opacity: 0; }
    }
    .modal-leave-to {
      opacity: 0;
      .c-banner-modal__box { transform: scale(0.94) translateY(8px); opacity: 0; }
    }
  }

  // ── Animación móvil: slide-up ────────────────────────────
  @media (max-width: 600px) {
    .modal-enter-active {
      transition: opacity 0.25s ease;
      .c-banner-modal__box {
        transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
      }
    }
    .modal-leave-active {
      transition: opacity 0.2s ease;
      .c-banner-modal__box {
        transition: transform 0.22s ease;
      }
    }
    .modal-enter-from {
      opacity: 0;
      .c-banner-modal__box { transform: translateY(100%); }
    }
    .modal-leave-to {
      opacity: 0;
      .c-banner-modal__box { transform: translateY(100%); }
    }
  }
</style>
