<script setup lang="ts">
  import { Head } from '@inertiajs/vue3'
  import CCtaBanner from '@/Components/CCtaBanner.vue'
  import CFaqAccordion from '@/Components/CFaqAccordion.vue'
  import CPricing from '@/Components/CPricing.vue'
  import CProcessSteps from '@/Components/CProcessSteps.vue'
  import CProjects from '@/Components/CProjects.vue'
  import CServiceCard from '@/Components/CServiceCard.vue'
  import CTitle from '@/Components/CTitle.vue'
  import CTrustBar from '@/Components/CTrustBar.vue'
  import PublicLayout from '@/Layouts/PublicLayout.vue'
  import { developmentServices, ownProducts as ownProductSlugs } from '@/data/development'
  import type { PricingPlan } from '@/Components/CPricing.vue'

  const ownProductsList = developmentServices.filter(s => ownProductSlugs.includes(s.slug))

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

  // ── Planes de mantenimiento ──────────────────────────────
  const maintenancePlans: PricingPlan[] = [
    {
      name: 'Básico',
      description: 'Para webs informativas que necesitan estar al día y seguras.',
      price: 'TODO',
      priceSuffix: '/mes',
      features: [
        'Actualizaciones de seguridad',
        'Copia de seguridad mensual',
        'Monitorización de caídas',
        'Soporte por email',
      ],
      cta: { label: 'Elegir plan', href: '#contacto', variant: 'ghost' },
    },
    {
      name: 'Profesional',
      description: 'Para tiendas online y webs con contenido que cambia con frecuencia.',
      price: 'TODO',
      priceSuffix: '/mes',
      badge: '⚡ Más popular',
      highlighted: true,
      features: [
        'Todo lo del plan Básico',
        'Cambios de contenido incluidos',
        'Copia de seguridad semanal',
        'Soporte prioritario',
        'Informe mensual de rendimiento',
      ],
      cta: { label: 'Elegir plan', href: '#contacto', variant: 'primary' },
    },
    {
      name: 'Premium',
      description: 'Para proyectos complejos con necesidades de desarrollo continuo.',
      price: 'TODO',
      priceSuffix: '/mes',
      features: [
        'Todo lo del plan Profesional',
        'Horas de desarrollo incluidas',
        'Revisión SEO trimestral',
        'Acceso directo al desarrollador',
        'SLA tiempo de respuesta garantizado',
      ],
      cta: { label: 'Contactar', href: '#contacto', variant: 'ghost' },
    },
  ]

  // ── FAQ ───────────────────────────────────────────────────
  const faqItems = [
    {
      question: '¿Cuánto cuesta una página web?',
      answer:
        'El precio depende del tipo de proyecto y las funcionalidades necesarias. // TODO: añadir rangos orientativos una vez definidos. Te damos presupuesto gratuito y sin compromiso.',
    },
    {
      question: '¿Cuánto tiempo tarda en estar lista mi web?',
      answer:
        '// TODO: añadir plazos orientativos según tipo de proyecto. En cualquier caso, te damos una estimación en la propuesta y puedes seguir el progreso durante todo el desarrollo.',
    },
    {
      question: '¿Puedo gestionar los contenidos yo mismo?',
      answer:
        'Sí. Según el tipo de proyecto, integramos un panel de administración (CMS) para que puedas actualizar textos, imágenes, productos o entradas de blog sin conocimientos técnicos.',
    },
    {
      question: '¿Incluís el hosting y el dominio?',
      answer:
        'Podemos gestionar el dominio y el hosting por ti, o trabajar con tu proveedor actual. En el presupuesto especificamos qué está incluido y qué va aparte.',
    },
    {
      question: '¿Hacéis webs en catalán, castellano e inglés?',
      answer:
        'Sí, desarrollamos webs multidioma. Podemos integrar sistemas de traducción automática o gestionar las traducciones manualmente según tus necesidades.',
    },
    {
      question: '¿Qué pasa si necesito cambios después de entregar el proyecto?',
      answer:
        'Ofrecemos planes de mantenimiento mensual que incluyen cambios de contenido y mejoras. También puedes contratarnos para cambios puntuales por horas.',
    },
    {
      question: '¿Vuestros proyectos son compatibles con dispositivos móviles?',
      answer:
        'Siempre. Todos nuestros proyectos se diseñan con enfoque mobile-first y se prueban en múltiples dispositivos y navegadores antes de la entrega.',
    },
    {
      question: '¿Estáis en la Costa Brava o trabajáis en remoto?',
      answer:
        'Estamos en Sant Feliu de Guíxols (Girona). Trabajamos con clientes de la comarca y también en remoto para proyectos de cualquier parte de España. Para proyectos locales podemos reunirnos en persona.',
    },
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
      {
        '@type': 'FAQPage',
        mainEntity: faqItems.map(item => ({
          '@type': 'Question',
          name: item.question,
          acceptedAnswer: { '@type': 'Answer', text: item.answer },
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
    <section class="dev-hero">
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
          <a href="#contacto" class="dev-hero__cta dev-hero__cta--primary">Pedir presupuesto gratis</a>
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
          v-for="service in developmentServices"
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
          <!-- TODO: reemplazar por captura con datos de demo cuando esté disponible -->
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
            <a
              v-else
              href="#contacto"
              class="dev-products__card-cta dev-products__card-cta--ghost"
            >
              {{ product.cta }}
            </a>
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
      <CProcessSteps :steps="devSteps" />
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
    <CProjects id="portfolio" />

    <!-- ── 7. Planes de mantenimiento ───────────────────────── -->
    <section id="mantenimiento" class="dev-pricing">
      <CPricing
        overline="Mantenimiento web"
        title="Planes para mantener tu web al día"
        description="Actualizaciones, seguridad, copias de seguridad y soporte incluidos."
        title-color="primary"
        :plans="maintenancePlans"
      />
    </section>

    <!-- ── 8. FAQ ─────────────────────────────────────────────── -->
    <section id="faq" class="dev-faq">
      <CTitle
        overline="Dudas frecuentes"
        title="Preguntas frecuentes"
        color="primary"
      />
      <CFaqAccordion :items="faqItems" />
    </section>

    <!-- ── 9. CTA final ───────────────────────────────────────── -->
    <div id="contacto">
      <CCtaBanner
        title="¿Tienes un proyecto en mente?"
        subtitle="Cuéntanos qué necesitas. Te damos presupuesto gratuito y sin compromiso."
        cta-label="Solicitar presupuesto gratis"
        cta-href="mailto:info@icorebyte.com"
      />
    </div>

  </PublicLayout>
</template>

<style lang="scss" scoped>
  // ── Hero ────────────────────────────────────────────────
  .dev-hero {
    padding: 100px 0 72px;
    text-align: center;

    @media (max-width: 640px) {
      padding: 72px 0 48px;
    }

    &__inner {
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
      color: var(--color-text);
      margin: 0 0 20px;
    }

    &__title-highlight {
      color: var(--color-primary);
    }

    &__description {
      font-size: 1.125rem;
      color: var(--color-text-muted);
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
        color: var(--color-primary);
        border: 1px solid var(--color-primary);

        &:hover {
          background: var(--color-primary);
          color: #fff;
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
      background: var(--color-black);
      border: 1px solid var(--color-border-subtle);
      border-radius: 16px;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      transition: box-shadow 0.2s, transform 0.2s;

      &:hover {
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.12);
        transform: translateY(-2px);
      }
    }

    &__card-image {
      aspect-ratio: 16 / 9;
      overflow: hidden;
      flex-shrink: 0;

      img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
      }
    }

    &__card-body {
      padding: 1.5rem;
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
</style>
