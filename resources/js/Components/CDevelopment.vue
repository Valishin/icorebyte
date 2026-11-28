<script setup lang="ts">
  import { useInView } from '@/composables/useInView'
  import { images } from '@/constants/images'
  import CServiceCard from './CServiceCard.vue'
  import CTitle from './CTitle.vue'

  const { el: cardsRef, isVisible: cardsVisible } = useInView(0.1)
</script>

<template>
  <div class="c-development">
    <div class="c-development__inner o-container">
      <div
        class="c-development__col o-col-6@md o-col-push-3@md o-col-6@sm o-col-push-1@sm o-col-4@xs"
      >
        <CTitle
          :overline="'Desarrollo web & software'"
          :title="'Soluciones digitales a medida'"
          :description="'Creamos webs, tiendas online, paneles de gestión y software propio para empresas y autónomos de la Costa Brava. Código hecho a medida, sin plantillas.'"
          :color="'primary'"
          :button="{ title: 'Ver todos los servicios →', href: '/desarrollo', type: 'ghost' }"
        />
      </div>
      <div class="c-development__col o-col-12@md o-col-6@sm o-col-push-1@sm o-col-4@xs">
        <div
          ref="cardsRef"
          class="c-development__wrapper-services"
          :class="{ 'is-visible': cardsVisible }"
        >
          <CServiceCard
            :title="'Tiendas online'"
            :description="'E-commerce con WooCommerce o Bagisto, pasarelas de pago y gestión de catálogo integrada.'"
            :items="['Bagisto', 'Vue.js', 'Laravel', 'WooCommerce']"
            :image="images.imageEcommerce"
            link="/desarrollo#tiendas-online"
          />
          <CServiceCard
            :title="'CRM y paneles de gestión'"
            :description="'Dashboards empresariales a medida: clientes, informes y automatización de procesos.'"
            :items="['MySQL', 'Vue.js', 'Laravel', 'Filament']"
            :image="images.imageDevelopment"
            link="/desarrollo#crm-dashboards"
          />
          <CServiceCard
            :title="'Páginas web a medida'"
            :description="'Webs corporativas y landing pages con diseño propio, multidioma y panel para autogestionarse.'"
            :items="['WordPress', 'Vue.js', 'Laravel', 'PHP']"
            :image="images.imageAppMobile"
            link="/desarrollo#paginas-web"
          />
        </div>
      </div>
    </div>
  </div>
</template>
<style lang="scss" scoped>
  .c-development {
    &__wrapper-services {
      display: grid;
      grid-template-columns: 1fr;
      gap: 1rem;
      align-items: stretch;

      :deep(.c-service-card) {
        opacity: 0;
        transform: translateY(24px);
        transition:
          opacity 0.5s ease,
          transform 0.5s ease;

        @media (prefers-reduced-motion: reduce) {
          opacity: 1;
          transform: none;
          transition: none;
        }
      }

      &.is-visible {
        :deep(.c-service-card:nth-child(1)) { opacity: 1; transform: none; transition-delay: 0s; }
        :deep(.c-service-card:nth-child(2)) { opacity: 1; transform: none; transition-delay: 0.12s; }
        :deep(.c-service-card:nth-child(3)) { opacity: 1; transform: none; transition-delay: 0.24s; }
      }

      @include from-sm {
        grid-template-columns: repeat(2, 1fr);
        gap: 1.5rem;

        > *:last-child:nth-child(2n + 1) {
          grid-column: 1 / -1;
          max-width: calc(50% - 0.75rem);
          margin-inline: auto;
          width: 100%;
        }
      }

      @include from-md {
        grid-template-columns: repeat(3, 1fr);
        gap: 2rem;

        > *:last-child:nth-child(2n + 1) {
          grid-column: unset;
          max-width: unset;
          margin-inline: 0;
        }
      }
    }
  }
</style>
