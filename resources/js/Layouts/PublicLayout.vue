<script setup lang="ts">
  import CBannerFix from '@/Components/CBannerFix.vue'
  import CBannerModal from '@/Components/CBannerModal.vue'
  import CCookieBanner from '@/Components/CCookieBanner.vue'
  import CFooter from '@/Components/CFooter.vue'
  import CHeader from '@/Components/CHeader.vue'
  import CPageLoader from '@/Components/CPageLoader.vue'
  import CToast from '@/Components/CToast.vue'
  import { useTheme } from '@/composables/useTheme'
  import { usePage } from '@inertiajs/vue3'
  import { computed, onMounted } from 'vue'

  const { init } = useTheme()
  onMounted(() => init())

  interface BannerFixedProps {
    title      : string
    description?: string
    cta_label? : string
    cta_link?  : string
    date_start?: string
    date_end?  : string
  }

  interface BannerModalProps {
    id             : number
    title?         : string
    description?   : string
    image?         : string
    cta_label?     : string
    cta_link?      : string
    delay_seconds? : number
    show_frequency?: 'once' | 'session' | 'always'
    show_pages?    : 'all' | 'home'
  }

  const bannerFixed = computed(() => (usePage().props.banner_fixed as BannerFixedProps | null) ?? null)
  const bannerModal = computed(() => (usePage().props.banner_modal as BannerModalProps | null) ?? null)
</script>

<template>
  <div class="l-public">
    <CPageLoader />

    <CBannerFix
      v-if="bannerFixed"
      :title="bannerFixed.title"
      :description="bannerFixed.description"
      :cta-label="bannerFixed.cta_label"
      :cta-link="bannerFixed.cta_link"
      :date-start="bannerFixed.date_start"
      :date-end="bannerFixed.date_end"
    />

    <CBannerModal
      v-if="bannerModal"
      :id="bannerModal.id"
      :title="bannerModal.title"
      :description="bannerModal.description"
      :image="bannerModal.image"
      :cta-label="bannerModal.cta_label"
      :cta-link="bannerModal.cta_link"
      :delay-seconds="bannerModal.delay_seconds"
      :show-frequency="bannerModal.show_frequency"
      :show-pages="bannerModal.show_pages"
    />

    <CHeader />
    <main class="l-public__main">
      <slot />
    </main>
    <CFooter />
    <CToast />
    <CCookieBanner />
  </div>
</template>

<style lang="scss" scoped>
  .l-public {
    display: flex;
    flex-direction: column;
    min-height: 100vh;

    &__main {
      flex: 1;
      // padding-top = header + banner (si existe)
      padding-top: calc(36px + var(--banner-h, 0px));

      @include from-md {
        padding-top: calc(64px + var(--banner-h, 0px));
      }
    }
  }
</style>
