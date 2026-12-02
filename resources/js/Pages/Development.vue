<script setup lang="ts">
  import { ref, onMounted, onBeforeUnmount } from 'vue'
  import { Head, useForm } from '@inertiajs/vue3'
  import CProcessSteps from '@/Components/CProcessSteps.vue'
  import CProjects from '@/Components/CProjects.vue'
  import CServiceCard from '@/Components/CServiceCard.vue'
  import CTitle from '@/Components/CTitle.vue'
  import CTrustBar from '@/Components/CTrustBar.vue'
  import PublicLayout from '@/Layouts/PublicLayout.vue'
  import { developmentServices, ownProducts as ownProductSlugs } from '@/data/development'
  import { registerParallax, type ParallaxEntry } from '@/composables/useParallaxLoop'
  import devHeroImg from '@assets/images/dev-hero-laptop2.jpg'

  // ── Parallax hero ─────────────────────────────────────────
  const heroBgInnerEl = ref<HTMLElement | null>(null)
  const heroSectionEl = ref<HTMLElement | null>(null)
  const PARALLAX_SPEED = 0.22
  let targetParallax  = 0
  let currentParallax = 0

  const devParallaxEntry: ParallaxEntry = {
    updateTarget() { targetParallax = window.scrollY * PARALLAX_SPEED },
    lerp() {
      currentParallax += (targetParallax - currentParallax) * 0.12
      const y = currentParallax | 0
      if (heroBgInnerEl.value) heroBgInnerEl.value.style.transform = `translate3d(0,${y}px,0)`
      if (Math.abs(currentParallax - targetParallax) > 0.1) return true
      currentParallax = targetParallax
      return false
    },
  }

  let unregisterParallax: (() => void) | null = null
  let heroObserver: IntersectionObserver | null = null

  onMounted(() => {
    heroObserver = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          if (!unregisterParallax) unregisterParallax = registerParallax(devParallaxEntry)
        } else {
          unregisterParallax?.()
          unregisterParallax = null
        }
      })
    }, { threshold: 0 })
    if (heroSectionEl.value) heroObserver.observe(heroSectionEl.value)
  })

  onBeforeUnmount(() => {
    heroObserver?.disconnect()
    unregisterParallax?.()
    unregisterParallax = null
  })

  const ownProductsList = developmentServices.filter(s => ownProductSlugs.includes(s.slug))

  // ── Modal de presupuesto ──────────────────────────────────
  const contactOpen = ref(false)
  const contactSent = ref(false)
  const contactForm = useForm({ name: '', email: '', phone: '', service: 'Páginas web a medida', message: '' })
  const devServices = [
    'Páginas web a medida',
    'Tiendas online',
    'CRM y dashboards empresariales',
    'TPV para hostelería',
    'iCoreGest (gestión talleres / autónomos)',
    'WooGest (gestión WooCommerce)',
    'SEO y posicionamiento local',
    'Mantenimiento web',
    'Otro',
  ]
  const sendContact = () => {
    contactForm.post(route('contact.send'), {
      preserveScroll: true,
      onSuccess: () => { contactSent.value = true; contactForm.reset() },
    })
  }
  const openModal  = () => { contactOpen.value = true;  document.body.style.overflow = 'hidden' }
  const closeModal = () => { contactOpen.value = false; document.body.style.overflow = ''; contactSent.value = false }

  const servicesGrid = developmentServices.filter(
    s => !['tpv-hosteleria', 'icb-sat', 'woogest', 'chat-en-vivo'].includes(s.slug)
  )

  // ─────────────────────────────────────────────────────────
  // ── Trust bar ─────────────────────────────────────────────
  const trustItems = [
    { icon: 'IconSoftware'    as const, label: 'Código propio, sin plantillas' },
    { icon: 'IconPhone'       as const, label: 'Contacto directo con el desarrollador' },
    { icon: 'IconLocation'    as const, label: 'Empresa local Costa Brava' },
    { icon: 'IconSupport'     as const, label: 'Soporte continuo post-entrega' },
    { icon: 'IconDesktop'     as const, label: 'Stack moderno: Vue 3 + Laravel' },
  ]

  // ── Proceso de desarrollo ────────────────────────────────
  const devSteps = [
    {
      number: '01',
      title: 'Consulta gratuita',
      description: 'Hablamos sobre tu proyecto, objetivos y presupuesto. Sin compromiso.',
    },
    {
      number: '02',
      title: 'Propuesta y diseño',
      description: 'Preparamos un presupuesto detallado y los primeros wireframes o bocetos.',
    },
    {
      number: '03',
      title: 'Desarrollo iterativo',
      description: 'Construimos tu proyecto en sprints; puedes ver el avance en cada fase.',
    },
    {
      number: '04',
      title: 'Pruebas y revisiones',
      description: 'Testamos en diferentes dispositivos y navegadores. Tú apruebas antes de publicar.',
    },
    {
      number: '05',
      title: 'Lanzamiento',
      description: 'Publicamos tu proyecto con dominio, hosting y configuración inicial incluidos.',
    },
    {
      number: '06',
      title: 'Mantenimiento y soporte',
      description: 'Ofrecemos planes de mantenimiento continuos para que tu web siempre esté actualizada.',
    },
  ]

  // ── Stack tecnológico ────────────────────────────────────
  const techChips = [
    'Vue.js 3', 'Laravel 11', 'TypeScript', 'PHP 8.3',
    'MySQL', 'SQLite', 'Inertia.js', 'Vite',
    'WooCommerce', 'WordPress', 'Filament', 'Tailwind CSS',
  ]

  const jsonLd = {
    '@context': 'https://schema.org',
    '@graph': [
      {
        '@type': 'ComputerStore',
        name: 'iCOREBYTE',
        url: 'https://icorebyte.com',
        address: {
          '@type': 'PostalAddress',
          streetAddress: 'Carretera de Palamós 57, local',
          addressLocality: 'Sant Feliu de Guíxols',
          addressRegion: 'Girona',
          postalCode: '17220',
          addressCountry: 'ES',
        },
      },
      {
        '@type': 'ItemList',
        name: 'Servicios de desarrollo web de iCOREBYTE',
        itemListElement: developmentServices.map((s, i) => ({
          '@type': 'ListItem',
          position: i + 1,
          name: s.title,
          url: `https://icorebyte.com/desarrollo#${s.slug}`,
        })),
      },
    ],
  }
</script>

<template>
  <PublicLayout>
    <Head>
      <title>Desarrollo web y software a medida en la Costa Brava | iCOREBYTE</title>
      <meta name="description" content="Desarrollo web y software a medida en Sant Feliu de Guíxols. Páginas web, tiendas online, CRM, TPV hostelería, SEO y mantenimiento. Trato directo con el desarrollador, sin intermediarios." />
      <link rel="canonical" href="https://icorebyte.com/desarrollo" />
      <meta property="og:title" content="Desarrollo web y software a medida en la Costa Brava | iCOREBYTE" />
      <meta property="og:description" content="Páginas web, tiendas online, CRM, TPV hostelería y software a medida en Sant Feliu de Guíxols. Trato directo, sin intermediarios." />
      <meta property="og:url" content="https://icorebyte.com/desarrollo" />
      <meta property="og:type" content="website" />
      <meta name="twitter:card" content="summary_large_image" />
      <meta name="twitter:title" content="Desarrollo web y software a medida en la Costa Brava | iCOREBYTE" />
      <meta name="twitter:description" content="Páginas web, tiendas online, CRM, TPV hostelería y software a medida en Sant Feliu de Guíxols." />
      <component :is="'script'" type="application/ld+json" v-html="JSON.stringify(jsonLd)" />
    </Head>

    <!-- ── 1. Hero ─────────────────────────────────────────── -->
    <section ref="heroSectionEl" class="dev-hero">
      <div class="dev-hero__bg-img" aria-hidden="true">
        <div ref="heroBgInnerEl" class="dev-hero__bg-inner" :style="{ backgroundImage: `url(${devHeroImg})` }"></div>
      </div>
      <div class="dev-hero__overlay" aria-hidden="true" />
      <div class="dev-hero__inner o-container">
        <span class="dev-hero__overline o-font-display-section">Desarrollo web &amp; software</span>
        <h1 class="dev-hero__title o-font-display-2">
          Desarrollo web y software<br />
          <span class="dev-hero__title-highlight">a medida en la Costa Brava</span>
        </h1>
        <p class="dev-hero__description">
          Creamos webs, tiendas online, paneles de gestión y software a medida para empresas
          y autónomos. Código propio, diseño único y soporte cercano.
        </p>
        <div class="dev-hero__actions">
          <button class="dev-hero__cta dev-hero__cta--primary" @click="openModal">Pedir presupuesto gratis</button>
          <a href="#servicios" class="dev-hero__cta dev-hero__cta--ghost">Ver servicios</a>
        </div>
      </div>
    </section>

    <!-- ── 2. Trust bar ───────────────────────────────────── -->
    <CTrustBar :items="trustItems" />

    <!-- ── 3. Servicios de desarrollo ───────────────────────── -->
    <section id="servicios" class="dev-services">
      <CTitle
        overline="Qué hacemos"
        title="Soluciones de desarrollo web"
        description="Desde la web más sencilla hasta un sistema de gestión a medida, desarrollamos lo que tu negocio necesita."
        color="primary"
      />
      <div class="dev-services__grid o-container">
        <CServiceCard
          v-for="service in servicesGrid"
          :key="service.slug"
          :title="service.title"
          :description="service.shortDesc"
          :image="service.image"
          :items="service.chips"
          :link="service.pageRoute"
        />
      </div>
    </section>

    <!-- ── 4. Productos propios ──────────────────────────────── -->
    <section id="productos-propios" class="dev-products">
      <CTitle
        overline="Software propio"
        title="Productos desarrollados en iCOREBYTE"
        description="Soluciones listas para usar o adaptar a tu negocio, desarrolladas íntegramente en nuestro estudio."
        color="primary"
      />
      <div class="dev-products__grid o-container">
        <article
          v-for="product in ownProductsList"
          :key="product.slug"
          :id="product.slug"
          class="dev-products__card"
          style="scroll-margin-top: 100px"
        >
          <div class="dev-products__card-image">
            <img :src="product.image" :alt="product.title" />
          </div>
          <div class="dev-products__card-body">
            <div class="dev-products__card-chips">
              <span v-for="chip in product.chips" :key="chip" class="dev-products__chip">{{ chip }}</span>
            </div>
            <h3 class="dev-products__card-title">{{ product.title }}</h3>
            <p class="dev-products__card-desc">{{ product.shortDesc }}</p>
            <ul class="dev-products__card-features">
              <li v-for="f in product.features" :key="f">
                <svg viewBox="0 0 16 16" fill="none" width="14" height="14" aria-hidden="true">
                  <path d="M3 8l3.5 3.5L13 4" stroke="var(--color-primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                {{ f }}
              </li>
            </ul>
            <a
              v-if="product.pageRoute"
              :href="product.pageRoute"
              class="dev-products__card-cta"
            >
              {{ product.cta }}
            </a>
            <button
              v-else
              class="dev-products__card-cta dev-products__card-cta--ghost"
              @click="openModal"
            >
              {{ product.cta }}
            </button>
          </div>
        </article>
      </div>
    </section>

    <!-- ── 5. Proceso de desarrollo ──────────────────────────── -->
    <section id="proceso" class="dev-process">
      <CTitle
        overline="Cómo trabajamos"
        title="De la idea al lanzamiento"
        description="Un proceso claro y transparente para que siempre sepas en qué fase estamos."
        color="primary"
      />
      <CProcessSteps :steps="devSteps" :columns="3" />
    </section>

    <!-- ── 5. Stack tecnológico ───────────────────────────────── -->
    <section class="dev-stack">
      <div class="dev-stack__inner o-container">
        <CTitle
          overline="Nuestro stack"
          title="Tecnologías que usamos"
          description="Herramientas modernas, ampliamente soportadas y con mantenimiento a largo plazo."
          color="primary"
        />
        <ul class="dev-stack__chips">
          <li
            v-for="tech in techChips"
            :key="tech"
            class="dev-stack__chip"
          >
            {{ tech }}
          </li>
        </ul>
      </div>
    </section>

    <!-- ── 6. Portfolio ───────────────────────────────────────── -->
    <CProjects id="portfolio" title="Proyectos web realizados" />

    <!-- ── 9. CTA final ───────────────────────────────────────── -->
    <div id="contacto" class="dev-cta-banner">
      <div class="dev-cta-banner__inner o-container">
        <h2 class="dev-cta-banner__title">¿Tienes un proyecto en mente?</h2>
        <p class="dev-cta-banner__subtitle">Cuéntanos qué necesitas. Te damos presupuesto gratuito y sin compromiso.</p>
        <button class="dev-cta-banner__cta" @click="openModal">Solicitar presupuesto gratis</button>
      </div>
    </div>

    <!-- ── Modal de presupuesto ───────────────────────────────── -->
    <Teleport to="body">
      <Transition name="dev-modal">
        <div v-if="contactOpen" class="dev-modal-overlay" @click.self="closeModal">
          <div class="dev-modal" role="dialog" aria-modal="true" aria-label="Formulario de presupuesto">

            <button class="dev-modal__close" @click="closeModal" aria-label="Cerrar">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6L6 18M6 6l12 12"/></svg>
            </button>

            <div v-if="!contactSent" class="dev-modal__body">
              <p class="dev-modal__overline">// DESARROLLO WEB</p>
              <h3 class="dev-modal__title">Pide tu presupuesto</h3>
              <p class="dev-modal__desc">Cuéntanos qué necesitas y te enviamos un presupuesto sin compromiso en menos de 24 horas.</p>

              <form @submit.prevent="sendContact" novalidate class="dev-modal__form">
                <div class="dev-modal__row">
                  <div class="dev-modal__field">
                    <label class="dev-modal__label">Nombre</label>
                    <input v-model="contactForm.name" type="text" placeholder="Tu nombre o empresa" class="dev-modal__input" />
                    <p v-if="contactForm.errors.name" class="dev-modal__error">{{ contactForm.errors.name }}</p>
                  </div>
                  <div class="dev-modal__field">
                    <label class="dev-modal__label">Email</label>
                    <input v-model="contactForm.email" type="email" placeholder="tu@email.com" class="dev-modal__input" />
                    <p v-if="contactForm.errors.email" class="dev-modal__error">{{ contactForm.errors.email }}</p>
                  </div>
                </div>

                <div class="dev-modal__row">
                  <div class="dev-modal__field">
                    <label class="dev-modal__label">Teléfono (opcional)</label>
                    <input v-model="contactForm.phone" type="tel" placeholder="+34 XXX XXX XXX" class="dev-modal__input" />
                  </div>
                  <div class="dev-modal__field">
                    <label class="dev-modal__label">Servicio</label>
                    <div class="dev-modal__select-wrapper">
                      <select v-model="contactForm.service" class="dev-modal__input dev-modal__input--select">
                        <option v-for="s in devServices" :key="s" :value="s">{{ s }}</option>
                      </select>
                      <svg class="dev-modal__select-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                      </svg>
                    </div>
                  </div>
                </div>

                <div class="dev-modal__field">
                  <label class="dev-modal__label">Mensaje</label>
                  <textarea v-model="contactForm.message" placeholder="Describe tu proyecto o lo que necesitas..." rows="4" class="dev-modal__input dev-modal__input--textarea"></textarea>
                  <p v-if="contactForm.errors.message" class="dev-modal__error">{{ contactForm.errors.message }}</p>
                </div>

                <p class="dev-modal__privacy">
                  Al enviar aceptas el tratamiento de tus datos para gestionar tu consulta.
                  <a href="/politica-de-privacidad" class="dev-modal__privacy-link" target="_blank">Política de Privacidad</a>.
                </p>

                <button type="submit" class="dev-modal__submit" :disabled="contactForm.processing">
                  {{ contactForm.processing ? 'Enviando…' : 'Enviar mensaje' }}
                </button>
              </form>
            </div>

            <div v-else class="dev-modal__success">
              <svg viewBox="0 0 48 48" fill="none" class="dev-modal__success-icon">
                <circle cx="24" cy="24" r="22" stroke="currentColor" stroke-width="2"/>
                <path d="M14 24l7 7 13-14" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
              <h3 class="dev-modal__title">¡Mensaje enviado!</h3>
              <p class="dev-modal__desc">Te contactamos en menos de 24h. ¡Hasta pronto!</p>
              <button class="dev-modal__submit" @click="closeModal">Cerrar</button>
            </div>

          </div>
        </div>
      </Transition>
    </Teleport>

  </PublicLayout>
</template>

<style lang="scss" scoped>
  // ── Hero ────────────────────────────────────────────────
  .dev-hero {
    position: relative;
    overflow: hidden;
    padding: 220px 0 160px;
    text-align: center;

    @media (max-width: 640px) {
      padding: 150px 0 100px;
    }

    &__bg-img {
      position: absolute;
      inset: 0;
      overflow: hidden;
    }

    &__bg-inner {
      position: absolute;
      inset: -10% 0;
      background-size: cover;
      background-position: center 30%;
      background-repeat: no-repeat;
      will-change: transform;
    }

    &__overlay {
      position: absolute;
      inset: 0;
      background: linear-gradient(
        to bottom,
        rgba(0, 0, 0, 0.60) 0%,
        rgba(0, 0, 0, 0.72) 60%,
        rgba(0, 0, 0, 0.82) 100%
      );
    }

    &__inner {
      position: relative;
      z-index: 1;
      max-width: 760px;
      margin: 0 auto;
    }

    &__overline {
      display: inline-block;
      text-transform: uppercase;
      color: var(--color-primary);
      margin-bottom: 16px;
    }

    &__title {
      color: #fff;
      margin: 0 0 20px;
    }

    &__title-highlight {
      color: var(--color-primary);
    }

    &__description {
      font-size: 1.125rem;
      color: rgba(255, 255, 255, 0.82);
      line-height: 1.7;
      margin: 0 auto 36px;
      max-width: 600px;

      @media (max-width: 640px) {
        font-size: 1rem;
      }
    }

    &__actions {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 12px;
      flex-wrap: wrap;
    }

    &__cta {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 13px 28px;
      border-radius: 8px;
      font-size: 0.9375rem;
      font-weight: 600;
      text-decoration: none;
      transition: background 0.2s, border-color 0.2s, transform 0.18s;

      &--primary {
        background: var(--color-primary);
        color: #fff;
        border: 1px solid var(--color-primary);

        &:hover {
          background: var(--color-secondary, var(--color-primary));
          border-color: var(--color-secondary, var(--color-primary));
          transform: translateY(-1px);
        }
      }

      &--ghost {
        background: transparent;
        color: #fff;
        border: 1px solid rgba(255, 255, 255, 0.6);

        &:hover {
          background: rgba(255, 255, 255, 0.12);
          border-color: #fff;
          transform: translateY(-1px);
        }
      }
    }
  }

  // ── Services grid ────────────────────────────────────────
  .dev-services {
    padding: 72px 0;

    &__grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 1.25rem;
      margin-top: 2rem;

      @media (max-width: 1024px) {
        grid-template-columns: repeat(2, 1fr);
      }

      @media (max-width: 640px) {
        grid-template-columns: 1fr;
      }
    }
  }

  // ── Productos propios ────────────────────────────────────
  .dev-products {
    padding: 72px 0;
    background: var(--color-bg);

    &__grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 1.5rem;
      margin-top: 2rem;

      @media (max-width: 768px) {
        grid-template-columns: 1fr;
      }
    }

    &__card {
      display: flex;
      flex-direction: column;
      transition: transform 0.2s;

      &:hover {
        transform: translateY(-3px);

        .dev-products__card-image img {
          filter: drop-shadow(0 20px 40px rgba(0, 0, 0, 0.42));
        }
      }
    }

    &__card-image {
      position: relative;
      z-index: 1;
      margin-bottom: -32px;
      padding: 0 24px;
      height: 260px;
      display: flex;
      align-items: flex-end;
      justify-content: center;

      img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        display: block;
        filter: drop-shadow(0 10px 28px rgba(0, 0, 0, 0.30));
        transition: filter 0.2s;
      }
    }

    &__card-body {
      position: relative;
      z-index: 0;
      background: var(--color-black);
      border: 1px solid var(--color-border-subtle);
      border-radius: 16px;
      padding: 2.5rem 1.5rem 1.5rem;
      display: flex;
      flex-direction: column;
      flex: 1;
    }

    &__card-chips {
      display: flex;
      flex-wrap: wrap;
      gap: 6px;
      margin-bottom: 0.75rem;
    }

    &__chip {
      font-size: 0.75rem;
      font-weight: 500;
      padding: 3px 10px;
      border-radius: 20px;
      border: 1px solid var(--color-border-subtle);
      color: var(--color-text-muted);
    }

    &__card-title {
      font-size: 1.25rem;
      font-weight: 700;
      color: var(--color-text);
      margin: 0 0 0.5rem;
    }

    &__card-desc {
      font-size: 0.9375rem;
      color: var(--color-text-muted);
      line-height: 1.6;
      margin: 0 0 1rem;
    }

    &__card-features {
      list-style: none;
      padding: 0;
      margin: 0 0 1.25rem;
      display: flex;
      flex-direction: column;
      gap: 6px;

      li {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        font-size: 0.875rem;
        color: var(--color-text);

        svg { flex-shrink: 0; margin-top: 1px; }
      }
    }

    &__card-cta {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 10px 20px;
      border-radius: 8px;
      font-size: 0.875rem;
      font-weight: 600;
      text-decoration: none;
      transition: background 0.2s, border-color 0.2s;
      margin-top: auto;
      background: var(--color-primary);
      color: #fff;
      border: 1px solid var(--color-primary);

      &:hover {
        background: var(--color-secondary, var(--color-primary));
        border-color: var(--color-secondary, var(--color-primary));
      }

      &--ghost {
        background: transparent;
        color: var(--color-primary);
        border-color: var(--color-primary);

        &:hover {
          background: var(--color-primary);
          color: #fff;
        }
      }
    }
  }

  // ── Process ──────────────────────────────────────────────
  .dev-process {
    padding: 72px 0;
    background: var(--color-bg);
  }

  // ── Tech stack ───────────────────────────────────────────
  .dev-stack {
    padding: 72px 0;

    &__chips {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      justify-content: center;
      list-style: none;
      padding: 0;
      margin: 2rem auto 0;
      max-width: 720px;
    }

    &__chip {
      padding: 7px 16px;
      border-radius: 20px;
      border: 1px solid var(--color-border-subtle);
      font-size: 0.875rem;
      font-weight: 500;
      color: var(--color-text);
      background: var(--color-black);
      transition: border-color 0.15s, color 0.15s;

      &:hover {
        border-color: var(--color-primary);
        color: var(--color-primary);
      }
    }
  }

  // ── Pricing ──────────────────────────────────────────────
  .dev-pricing {
    padding: 72px 0;
    background: var(--color-bg);
  }

  // ── FAQ ──────────────────────────────────────────────────
  .dev-faq {
    padding: 72px 0;
  }

  // ── CTA banner ───────────────────────────────────────────
  .dev-cta-banner {
    background: linear-gradient(135deg, var(--color-primary) 0%, #0047a8 100%);
    padding: 72px 0;

    &__inner {
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      gap: 20px;
    }

    &__title {
      font-size: clamp(1.6rem, 4vw, 2.4rem);
      font-weight: 800;
      color: #fff;
      margin: 0;
      line-height: 1.2;
    }

    &__subtitle {
      font-size: 1rem;
      color: rgba(255, 255, 255, 0.82);
      margin: 0;
      max-width: 520px;
      line-height: 1.6;
    }

    &__cta {
      display: inline-flex;
      align-items: center;
      padding: 14px 32px;
      border-radius: 999px;
      background: #fff;
      color: var(--color-primary);
      font-weight: 700;
      font-size: 0.95rem;
      border: none;
      cursor: pointer;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
      margin-top: 8px;

      &:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
      }
    }
  }

  // ── Modal ────────────────────────────────────────────────
  .dev-modal-overlay {
    position: fixed;
    inset: 0;
    z-index: 9000;
    background: rgba(0, 0, 0, 0.75);
    backdrop-filter: blur(6px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 1rem;
  }

  .dev-modal {
    // Fija siempre los valores del modo claro para que el modal no cambie de tema
    --color-primary-dark: #f1f5f9;
    --color-white:        #0f172a;
    --color-gray:         #1e293b;
    --color-gray-dark:    #475569;
    --color-black:        #ffffff;

    position: relative;
    width: 100%;
    max-width: 540px;
    max-height: 90dvh;
    overflow-y: auto;
    background: var(--color-primary-dark);
    border: 1px solid var(--color-gray-dark);
    border-radius: 20px;
    padding: 40px 36px 36px;

    @media (max-width: 480px) { padding: 32px 20px 24px; }

    &__close {
      position: absolute;
      top: 16px;
      right: 16px;
      width: 32px;
      height: 32px;
      display: flex;
      align-items: center;
      justify-content: center;
      background: transparent;
      border: 1px solid var(--color-gray-dark);
      border-radius: 50%;
      cursor: pointer;
      color: var(--color-gray-dark);
      transition: color 0.2s, border-color 0.2s;
      svg { width: 14px; height: 14px; }
      &:hover { color: var(--color-white); border-color: var(--color-white); }
    }

    &__overline {
      font-family: 'Courier New', monospace;
      font-size: 0.72rem;
      font-weight: 700;
      letter-spacing: 0.12em;
      color: var(--color-primary);
      margin-bottom: 8px;
    }

    &__title {
      font-size: 1.6rem;
      font-weight: 800;
      color: var(--color-white);
      margin: 0 0 10px;
    }

    &__desc {
      font-size: 0.9rem;
      color: var(--color-gray-dark);
      line-height: 1.6;
      margin: 0 0 28px;
    }

    &__form { display: flex; flex-direction: column; gap: 16px; }

    &__row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px;
      @media (max-width: 480px) { grid-template-columns: 1fr; }
    }

    &__field { display: flex; flex-direction: column; gap: 6px; }

    &__label {
      font-size: 0.72rem;
      font-weight: 600;
      color: var(--color-gray);
      text-transform: uppercase;
      letter-spacing: 0.1em;
    }

    &__input {
      width: 100%;
      background: var(--color-black);
      border: 1px solid var(--color-gray-dark);
      border-radius: 10px;
      padding: 12px 14px;
      color: var(--color-white);
      font-size: 0.95rem;
      transition: border-color 0.2s;

      &::placeholder { color: var(--color-gray-dark); }
      &:focus { outline: none; border-color: var(--color-primary); }
      &--textarea { resize: none; }
      &--select { appearance: none; cursor: pointer; }
      option { background: var(--color-black); color: var(--color-white); }
    }

    &__select-wrapper { position: relative; }

    &__select-arrow {
      position: absolute;
      right: 1rem;
      top: 50%;
      transform: translateY(-50%);
      width: 1rem;
      height: 1rem;
      color: var(--color-gray-dark);
      pointer-events: none;
    }

    &__error { color: #f87171; font-size: 0.75rem; margin: 0; }

    &__privacy {
      font-size: 0.75rem;
      color: var(--color-gray-dark);
      line-height: 1.5;
      margin: 0;
    }

    &__privacy-link {
      color: var(--color-primary);
      text-decoration: none;
      &:hover { text-decoration: underline; }
    }

    &__submit {
      margin-top: 4px;
      width: 100%;
      padding: 14px 24px;
      border-radius: 10px;
      border: none;
      background: var(--color-primary);
      color: #fff;
      font-size: 1rem;
      font-weight: 700;
      cursor: pointer;
      transition: filter 0.2s ease;
      &:hover:not(:disabled) { filter: brightness(1.15); }
      &:disabled { opacity: 0.6; cursor: not-allowed; }
    }

    &__success {
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      gap: 16px;
      padding: 16px 0;
    }

    &__success-icon { width: 56px; height: 56px; color: var(--color-primary); }
  }

  .dev-modal-enter-active,
  .dev-modal-leave-active {
    transition: opacity 0.25s ease;
    .dev-modal { transition: transform 0.25s ease, opacity 0.25s ease; }
  }
  .dev-modal-enter-from,
  .dev-modal-leave-to {
    opacity: 0;
    .dev-modal { transform: translateY(16px); opacity: 0; }
  }
</style>
