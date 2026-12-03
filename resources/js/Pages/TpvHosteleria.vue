<script setup lang="ts">
  import { ref, computed, onMounted, onBeforeUnmount } from 'vue'
  import { Head, useForm } from '@inertiajs/vue3'
  import PublicLayout from '@/Layouts/PublicLayout.vue'
  import CTitle from '@/Components/CTitle.vue'
  import { useInView } from '@/composables/useInView'
  import { registerParallax, type ParallaxEntry } from '@/composables/useParallaxLoop'
  import { images } from '@/constants/images'
  import { PHONE, PHONE_RAW, EMAIL, WHATSAPP_URL } from '@/constants/contact'

  interface ProductPlan {
    id: number
    product: string
    name: string
    slug: string
    price_monthly_label: string
    price_setup_label: string | null
    setup_label: string | null
    setup_description: string | null
    annual_price: number | null
    annual_note: string | null
    annual_commitment_note: string | null
    contract_months: number
    cta_label: string
    contact_message: string | null
    is_featured: boolean
  }

  interface ProductExtra {
    id: number
    product: string
    name: string
    description: string | null
    price_purchase_label: string | null
    price_monthly_label: string | null
  }

  const props = defineProps<{
    plans?: ProductPlan[]
    extras?: ProductExtra[]
  }>()

  const billingPeriod = ref<'monthly' | 'annual'>('monthly')

  function annualEquivLabel(plan: ProductPlan): string {
    if (!plan.annual_price) return ''
    const equiv = plan.annual_price / 12
    return `${equiv.toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 })} €/mes equivalente`
  }

  function waUrl(plan: ProductPlan): string {
    if (billingPeriod.value === 'annual' && plan.annual_price) {
      const noteStr = plan.annual_note ? `, ${plan.annual_note}` : ''
      const msg = `Hola, me interesa el TPV Hostelería – ${plan.name} con pago anual (${plan.annual_price} €/año + IVA${noteStr}). ¿Me podéis dar más información?`
      return `${WHATSAPP_URL}?text=${encodeURIComponent(msg)}`
    }
    const msg =
      plan.contact_message ??
      `Hola, me interesa el TPV Hostelería – ${plan.name}. ¿Me podéis dar más información?`
    return `${WHATSAPP_URL}?text=${encodeURIComponent(msg)}`
  }

  // ── Parallax hero ─────────────────────────────────────────
  const heroBgInnerEl = ref<HTMLElement | null>(null)
  const heroSectionEl = ref<HTMLElement | null>(null)
  const PARALLAX_SPEED = 0.22
  let targetParallax  = 0
  let currentParallax = 0

  const tpvParallaxEntry: ParallaxEntry = {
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

  const heroWaUrl = `${WHATSAPP_URL}?text=${encodeURIComponent('Hola, me interesa el TPV Hostelería de iCOREBYTE. ¿Me podéis dar más información?')}`
  const demoWaUrl = `${WHATSAPP_URL}?text=${encodeURIComponent('Hola, me interesa una demo del TPV Hostelería de iCOREBYTE. ¿Cuándo podemos quedar?')}`
  const ctaEmail = `mailto:${EMAIL}?subject=${encodeURIComponent('TPV Hostelería – Pedir información')}&body=${encodeURIComponent('Hola,\n\nMe interesa conocer más sobre el TPV Hostelería. ¿Me podéis dar más información?\n\nGracias.')}`

  // ── Modal de contacto ─────────────────────────────────────
  const tpvPlanOptions = ['Solo software', 'Pack en propiedad']

  const contactOpen  = ref(false)
  const contactSent  = ref(false)
  const contactPlan  = ref('Solo software')

  const contactForm = useForm({
    name:    '',
    email:   '',
    phone:   '',
    service: 'TPV Hostelería – Solo software',
    message: '',
  })

  const modalWaUrl = computed(() => {
    const plan = props.plans?.find(p => p.name === contactPlan.value)
    if (plan) return waUrl(plan)
    const msg = `Hola, me interesa el TPV Hostelería – ${contactPlan.value}. ¿Me podéis dar más información?`
    return `${WHATSAPP_URL}?text=${encodeURIComponent(msg)}`
  })

  function openModal(plan?: string) {
    if (plan) contactPlan.value = plan
    contactForm.service = `TPV Hostelería – ${contactPlan.value}`
    contactOpen.value  = true
    document.body.style.overflow = 'hidden'
  }

  function closeModal() {
    contactOpen.value = false
    document.body.style.overflow = ''
    contactSent.value = false
  }

  function selectPlan(plan: string) {
    contactPlan.value  = plan
    contactForm.service = `TPV Hostelería – ${plan}`
  }

  function sendContact() {
    contactForm.service = `TPV Hostelería – ${contactPlan.value}`
    contactForm.post(route('contact.send'), {
      preserveScroll: true,
      preserveState:  true,
      onSuccess: () => {
        contactSent.value = true
        contactForm.reset()
      },
      onError: () => {
        // los errores ya se muestran en los campos vía contactForm.errors
      },
    })
  }

  const mainFeatures = [
    {
      title: 'Mesas y salas',
      description:
        'Diseña el plano de tu local: mesas rectangulares o redondas, agrúpalas por salas y únelas para grupos grandes.',
      svg: `<rect x="3" y="3" width="18" height="18" rx="2" stroke="currentColor" stroke-width="1.5" fill="none"/><line x1="3" y1="9" x2="21" y2="9" stroke="currentColor" stroke-width="1.5"/><line x1="9" y1="9" x2="9" y2="21" stroke="currentColor" stroke-width="1.5"/>`,
    },
    {
      title: 'Comandas desde el móvil',
      description:
        'Cualquier dispositivo con navegador se convierte en terminal: toma comandas desde la sala, la barra o la cocina sin instalar nada.',
      svg: `<rect x="5" y="2" width="14" height="20" rx="2" stroke="currentColor" stroke-width="1.5" fill="none"/><circle cx="12" cy="17" r="1" fill="currentColor"/>`,
    },
    {
      title: 'Impresión en barra y cocina',
      description:
        'Las comandas van automáticamente a la impresora de cocina y los tickets a la impresora de barra. Sin pasos manuales.',
      svg: `<polyline points="6 9 6 2 18 2 18 9" stroke="currentColor" stroke-width="1.5" fill="none" stroke-linejoin="round"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" stroke="currentColor" stroke-width="1.5" fill="none"/><rect x="6" y="14" width="12" height="8" stroke="currentColor" stroke-width="1.5" fill="none"/>`,
    },
    {
      title: 'Domicilio y para llevar',
      description:
        'Gestiona pedidos a domicilio con zonas de reparto, coste de envío y ficha de cliente por número de teléfono.',
      svg: `<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" stroke="currentColor" stroke-width="1.5" fill="none"/><circle cx="12" cy="10" r="3" stroke="currentColor" stroke-width="1.5" fill="none"/>`,
    },
    {
      title: 'Gestión de repartidores',
      description:
        'Asigna pedidos a repartidores, haz seguimiento y liquida al cierre del turno. Todo sin papel.',
      svg: `<circle cx="12" cy="7" r="4" stroke="currentColor" stroke-width="1.5" fill="none"/><path d="M6 21v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2" stroke="currentColor" stroke-width="1.5" fill="none" stroke-linecap="round"/>`,
    },
    {
      title: 'Cierre de caja',
      description:
        'Apertura y cierre de caja con informe X, control de movimientos y copias de seguridad automáticas.',
      svg: `<rect x="2" y="6" width="20" height="14" rx="2" stroke="currentColor" stroke-width="1.5" fill="none"/><path d="M16 6V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v1" stroke="currentColor" stroke-width="1.5" fill="none"/><path d="M12 11v4M10 13h4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>`,
    },
  ]

  const secondaryFeatures = [
    { label: 'Modificadores de producto (extras y opciones)', soon: false },
    { label: 'Variantes y tamaños', soon: false },
    { label: 'Medias (mitad de bebida)', soon: false },
    { label: 'Descuentos por línea e invitaciones', soon: false },
    { label: 'Pre-cuenta a petición del cliente', soon: false },
    { label: 'Venta rápida en barra sin abrir mesa', soon: false },
    { label: 'Ticket PDF y envío por email', soon: false },
    { label: 'Factura completa con datos fiscales', soon: false },
    { label: 'Roles de usuario (Encargado, Sala, Repartidor…)', soon: false },
    { label: 'Autorización de encargado por token', soon: false },
    { label: 'Audit log y trazabilidad', soon: false },
    { label: 'VeriFactu', soon: true },
  ]

  const comparisonRows = [
    { label: 'Pago inicial', values: ['125 € + IVA', '749 € + IVA'] as const },
    { label: 'Cuota mensual', values: ['36,99 €/mes + IVA', '36,99 €/mes + IVA'] as const },
    { label: 'Pago anual', values: ['369 €/año (2 meses gratis)', '369 €/año (2 meses gratis)'] as const },
    { label: 'Software completo (todas las funciones)', values: [true, true] as const },
    { label: 'Mesas, salas y comandas', values: [true, true] as const },
    { label: 'Domicilio, para llevar y repartidores', values: [true, true] as const },
    { label: 'Cobro por separado', values: [true, true] as const },
    { label: 'Impresión térmica en barra y cocina', values: [true, true] as const },
    { label: 'Actualizaciones y soporte', values: [true, true] as const },
    { label: 'Hardware incluido', values: [false, true] as const },
    { label: 'Propiedad del equipo', values: ['del cliente', 'del cliente'] as const },
    { label: 'Sustitución por avería', values: [false, 'garantía 2 años'] as const },
    { label: 'Impresoras', values: ['Hasta 2 (barra + cocina)', '1 incluida, 2ª +125 € + IVA'] as const },
    { label: 'Permanencia', values: ['Sin permanencia', 'Sin permanencia'] as const },
  ]

  const comparisonPlanNames = ['Solo software', 'Pack en propiedad']

  const faqItems = [
    {
      q: '¿El TPV funciona sin internet?',
      a: 'Sí. El software funciona en tu red local: aunque el router se caiga, puedes seguir tomando comandas, cobrando y abriendo la caja. Solo necesitas conexión para las copias de seguridad en la nube.',
    },
    {
      q: '¿Desde qué dispositivos se puede usar?',
      a: 'Desde cualquier dispositivo con navegador web conectado a la misma red: PC con pantalla táctil, tablet, móvil o portátil. No es necesario instalar ninguna aplicación.',
    },
    {
      q: '¿Qué impresoras son compatibles?',
      a: 'Impresoras térmicas USB de 80 mm con protocolo ESC/POS. El pack incluye una impresora compatible. Si ya tienes impresora, consulta la compatibilidad antes de contratar.',
    },
    {
      q: '¿Puedo gestionar sala y domicilio a la vez?',
      a: 'Sí. El mismo TPV gestiona mesas de sala, pedidos para llevar y reparto a domicilio con zonas, coste de envío y liquidación de repartidores, todo desde la misma pantalla.',
    },
    {
      q: '¿Qué incluye el soporte técnico?',
      a: 'Soporte por WhatsApp, correo y teléfono. Las actualizaciones de software están incluidas en la cuota mensual.',
    },
    {
      q: '¿Qué pasa si quiero cancelar?',
      a: 'Ninguno de los planes tiene permanencia: puedes cancelar cuando quieras sin penalización.',
    },
    {
      q: '¿Puedo pagar anualmente?',
      a: 'Sí. Pagando anualmente tienes 10 meses y el año completo (2 meses gratis).',
    },
    {
      q: '¿Puedo emitir facturas con datos fiscales?',
      a: 'Sí. El TPV permite asociar los datos fiscales del cliente y emitir una factura completa en lugar del ticket simplificado.',
    },
    {
      q: '¿Qué es VeriFactu y cuándo estará disponible?',
      a: 'VeriFactu es el sistema de facturación verificada que exigirá la Agencia Tributaria. El TPV ya incorpora el módulo técnico necesario; la activación estará disponible próximamente.',
    },
  ]

  const activeFaq = ref<number | null>(null)
  function toggleFaq(i: number) {
    activeFaq.value = activeFaq.value === i ? null : i
  }

  const { el: featuresRef, isVisible: featuresVisible } = useInView(0.1)
  const { el: plansRef, isVisible: plansVisible } = useInView(0.1)

  // ── Iconos de fondo (página completa) ─────────────────────
  interface BgIcon { d: string; x: number; y: number; size: number; opacity: number; delay: number; dur: number }

  const tpvBgIcons: BgIcon[] = [
    // Monitor/TPV display
    { d: 'M2 3h20v13H2V3zm0 13 2 3h16l2-3M9 19h6',                                               x:  3, y:  4, size: 54, opacity: 0.42, delay: 0.0, dur:  8 },
    // Fork & knife
    { d: 'M11 5h2M11 9h2M11 13h2M5 2v5h1V2h1v5h1V2h1v7a2 2 0 01-2 2v7H6v-7a2 2 0 01-2-2V2h1zM17 2v20',
                                                                                                    x: 88, y:  7, size: 44, opacity: 0.38, delay: 1.4, dur: 11 },
    // Credit card
    { d: 'M2 5h20v14H2V5zm0 5h20M6 15h2',                                                         x: 18, y: 15, size: 46, opacity: 0.35, delay: 3.1, dur:  7 },
    // Ticket/receipt
    { d: 'M4 2l2 2 2-2 2 2 2-2 2 2 2-2v18l-2-2-2 2-2-2-2 2-2-2-2 2V2zM8 8h8M8 12h6',           x: 76, y: 22, size: 48, opacity: 0.40, delay: 0.7, dur: 13 },
    // Mobile/tablet
    { d: 'M7 2h10a2 2 0 012 2v16a2 2 0 01-2 2H7a2 2 0 01-2-2V4a2 2 0 012-2zm5 16v1',            x:  5, y: 32, size: 60, opacity: 0.33, delay: 2.5, dur:  9 },
    // Cloche / plate cover
    { d: 'M12 2a9 9 0 019 9H3a9 9 0 019-9zM2 11h20M5 15h14',                                      x: 90, y: 38, size: 42, opacity: 0.38, delay: 4.2, dur: 12 },
    // Barcode
    { d: 'M2 4h2v16H2zM6 4h1v16H6zM9 4h2v16H9zM13 4h1v16h-1zM16 4h2v16h-2zM20 4h2v16h-2z',     x: 38, y: 44, size: 38, opacity: 0.35, delay: 1.0, dur:  6 },
    // Fork only
    { d: 'M6 2v5h1V2h1v5h1V2h1v7a2 2 0 01-2 2v7H7v-7a2 2 0 01-2-2V2h1z',                       x: 62, y: 50, size: 44, opacity: 0.40, delay: 5.3, dur: 10 },
    // Shopping bag / caja
    { d: 'M6 2 4 6v14a2 2 0 002 2h12a2 2 0 002-2V6l-2-4zM3 6h18M16 10a4 4 0 01-8 0',            x:  7, y: 58, size: 50, opacity: 0.35, delay: 0.3, dur: 14 },
    // WiFi/cloud (sin internet → funciona offline)
    { d: 'M18 10h-1.26A8 8 0 109 20h9a5 5 0 000-10z',                                             x: 83, y: 64, size: 52, opacity: 0.42, delay: 3.7, dur:  8 },
    // Monitor pequeño
    { d: 'M2 3h20v13H2V3zm0 13 2 3h16l2-3M9 19h6',                                               x: 25, y: 72, size: 36, opacity: 0.33, delay: 1.9, dur: 11 },
    // Delivery / moto
    { d: 'M5 17H3a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v9a2 2 0 01-2 2h-2M12 20a2 2 0 100-4 2 2 0 000 4zM7 20a2 2 0 100-4 2 2 0 000 4z',
                                                                                                    x: 70, y: 78, size: 50, opacity: 0.38, delay: 6.0, dur:  7 },
    // Credit card pequeña
    { d: 'M2 5h20v14H2V5zm0 5h20M6 15h2',                                                         x: 44, y: 83, size: 42, opacity: 0.35, delay: 2.2, dur: 15 },
    // Printer
    { d: 'M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2M6 14h12v8H6v-8z',
                                                                                                    x: 55, y: 89, size: 40, opacity: 0.40, delay: 4.8, dur:  9 },
    // Fork & knife big
    { d: 'M11 5h2M11 9h2M11 13h2M5 2v5h1V2h1v5h1V2h1v7a2 2 0 01-2 2v7H6v-7a2 2 0 01-2-2V2h1zM17 2v20',
                                                                                                    x: 14, y: 93, size: 46, opacity: 0.33, delay: 0.6, dur: 13 },
    // Tabla/mesa
    { d: 'M3 6h18M3 10h18M3 14h18M3 18h18',                                                       x: 86, y: 95, size: 44, opacity: 0.38, delay: 2.9, dur:  6 },
  ]

  const compareWrapperRef = ref<HTMLElement | null>(null)
  const compareScrolledEnd = ref(false)

  function onCompareScroll() {
    const el = compareWrapperRef.value
    if (!el) return
    compareScrolledEnd.value = el.scrollLeft + el.clientWidth >= el.scrollWidth - 4
  }

  let compareResizeObserver: ResizeObserver | null = null

  onMounted(() => {
    onCompareScroll()
    if (compareWrapperRef.value) {
      compareResizeObserver = new ResizeObserver(onCompareScroll)
      compareResizeObserver.observe(compareWrapperRef.value)
    }

    // Parallax: registrar solo mientras la hero está visible
    heroObserver = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          if (!unregisterParallax) unregisterParallax = registerParallax(tpvParallaxEntry)
        } else {
          unregisterParallax?.()
          unregisterParallax = null
        }
      })
    }, { threshold: 0 })
    if (heroSectionEl.value) heroObserver.observe(heroSectionEl.value)
  })

  onBeforeUnmount(() => {
    compareResizeObserver?.disconnect()
    heroObserver?.disconnect()
    unregisterParallax?.()
    unregisterParallax = null
  })

  const jsonLd = {
    '@context': 'https://schema.org',
    '@graph': [
      {
        '@type': 'SoftwareApplication',
        name: 'iCOREBYTE TPV Hostelería',
        applicationCategory: 'BusinessApplication',
        operatingSystem: 'Cualquier navegador web',
        description:
          'TPV para restaurantes y bares. Gestión de mesas, domicilio, cobro por separado e impresión térmica. Funciona sin internet.',
        offers: [
          {
            '@type': 'Offer',
            name: 'Solo software',
            price: '39.99',
            priceCurrency: 'EUR',
          },
        ],
        provider: {
          '@type': 'LocalBusiness',
          name: 'iCOREBYTE',
          url: 'https://icorebyte.com',
          address: {
            '@type': 'PostalAddress',
            addressLocality: 'Sant Feliu de Guíxols',
            addressRegion: 'Girona',
            addressCountry: 'ES',
          },
        },
      },
      {
        '@type': 'FAQPage',
        mainEntity: faqItems.map(({ q, a }) => ({
          '@type': 'Question',
          name: q,
          acceptedAnswer: { '@type': 'Answer', text: a },
        })),
      },
    ],
  }
</script>

<template>
  <PublicLayout>
    <div class="tpv-page">
    <!-- ── Iconos de fondo (página completa) ─────────────────── -->
    <div class="tpv-page-bg" aria-hidden="true">
      <svg v-for="(icon, i) in tpvBgIcons" :key="i"
        class="tpv-page-bg__icon"
        :style="{ left: icon.x + '%', top: icon.y + '%', width: icon.size + 'px', height: icon.size + 'px', opacity: icon.opacity, animationDelay: icon.delay + 's', animationDuration: icon.dur + 's' }"
        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"
      ><path :d="icon.d" /></svg>
    </div>

    <Head>
      <title>TPV para restaurantes y bares | iCOREBYTE</title>
      <meta
        name="description"
        content="TPV para restaurantes y bares en la Costa Brava. Gestiona mesas, comandas, domicilio y caja desde cualquier dispositivo, sin depender de internet. Cobro por separado incluido."
      />
      <link rel="canonical" href="https://icorebyte.com/tpv-hosteleria" />
      <meta property="og:title" content="TPV para restaurantes y bares | iCOREBYTE" />
      <meta
        property="og:description"
        content="Gestiona mesas, comandas, domicilio y caja desde cualquier dispositivo, sin depender de internet. Cobro por separado incluido."
      />
      <meta property="og:url" content="https://icorebyte.com/tpv-hosteleria" />
      <meta property="og:type" content="website" />
      <meta property="og:image" content="https://icorebyte.com/og/tpv-hosteleria.jpg" />
      <meta property="og:image:width" content="1200" />
      <meta property="og:image:height" content="630" />
      <meta name="twitter:card" content="summary_large_image" />
      <meta name="twitter:title" content="TPV para restaurantes y bares | iCOREBYTE" />
      <meta
        name="twitter:description"
        content="Gestiona mesas, comandas, domicilio y caja desde cualquier dispositivo, sin depender de internet."
      />
      <meta name="twitter:image" content="https://icorebyte.com/og/tpv-hosteleria.jpg" />
      <component :is="'script'" type="application/ld+json" v-html="JSON.stringify(jsonLd)" />
    </Head>

    <!-- ══════════════════════════════════════════
         HERO
    ══════════════════════════════════════════ -->
    <section ref="heroSectionEl" class="tpv-hero">
      <div class="tpv-hero__bg-img" aria-hidden="true">
        <div ref="heroBgInnerEl" class="tpv-hero__bg-inner" :style="{ backgroundImage: `url(${images.tpvHeroBg})` }"></div>
      </div>
      <div class="tpv-hero__overlay" aria-hidden="true"></div>
      <div class="tpv-hero__bg" aria-hidden="true">
        <!-- Fork -->
        <svg class="tpv-hero__icon tpv-hero__icon--1" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M6 2v5h1V2h1v5h1V2h1v7a2 2 0 0 1-2 2v7H7v-7a2 2 0 0 1-2-2V2h1z" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        <!-- Wine glass -->
        <svg class="tpv-hero__icon tpv-hero__icon--2" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M5 2h14l-2 8a5 5 0 0 1-10 0L5 2z" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
          <path d="M9 20h6M12 15v5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/>
        </svg>
        <!-- Mobile -->
        <svg class="tpv-hero__icon tpv-hero__icon--3" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <rect x="5" y="2" width="14" height="20" rx="2" stroke="currentColor" stroke-width="1.2"/>
          <circle cx="12" cy="17" r="1" fill="currentColor"/>
        </svg>
        <!-- Receipt -->
        <svg class="tpv-hero__icon tpv-hero__icon--4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M4 2l2 2 2-2 2 2 2-2 2 2 2-2v18l-2-2-2 2-2-2-2 2-2-2-2 2V2z" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
          <line x1="8" y1="8" x2="16" y2="8" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/>
          <line x1="8" y1="12" x2="14" y2="12" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/>
        </svg>
        <!-- Cloche/plate -->
        <svg class="tpv-hero__icon tpv-hero__icon--5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M12 3a9 9 0 0 1 9 9H3a9 9 0 0 1 9-9z" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
          <line x1="2" y1="12" x2="22" y2="12" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/>
          <line x1="5" y1="16" x2="19" y2="16" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/>
        </svg>
      </div>

      <div class="tpv-hero__inner o-container">
        <div class="tpv-hero__content">
          <span class="tpv-hero__overline">// TPV para hostelería</span>
          <h1 class="tpv-hero__title">El <span class="tpv-hero__accent">TPV</span> de tu restaurante,<br>siempre <span class="tpv-hero__accent">a punto</span></h1>
          <p class="tpv-hero__desc">
            Gestiona mesas, comandas, domicilio y caja desde cualquier dispositivo, sin depender de internet.
          </p>
          <div class="tpv-hero__actions">
            <button class="tpv-hero__btn tpv-hero__btn--primary" @click="openModal()">
              Pedir información
            </button>
            <a href="#precios" class="tpv-hero__btn tpv-hero__btn--ghost">
              Ver precios
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- ══════════════════════════════════════════
         TRUST BAR
    ══════════════════════════════════════════ -->
    <section class="tpv-trust" aria-label="Características principales">
      <div class="tpv-trust__inner o-container">
        <ul class="tpv-trust__list">
          <li class="tpv-trust__item">Funciona sin internet</li>
          <li class="tpv-trust__item">Sin cuotas por comensal</li>
          <li class="tpv-trust__item">Impresión térmica</li>
          <li class="tpv-trust__item">Domicilio y para llevar</li>
          <li class="tpv-trust__item">Preparado para VeriFactu</li>
        </ul>
      </div>
    </section>

    <!-- ══════════════════════════════════════════
         FEATURES GRID
    ══════════════════════════════════════════ -->
    <section class="tpv-features">
      <div class="tpv-features__inner o-container">
        <CTitle
          color="primary"
          overline="Funcionalidades"
          title="Todo lo que necesita tu local"
          description="Desde las mesas de sala hasta el reparto a domicilio, el TPV cubre todos los flujos de trabajo de tu negocio."
        />
        <div ref="featuresRef" class="tpv-features__grid" :class="{ 'is-visible': featuresVisible }">
          <article v-for="(feature, i) in mainFeatures" :key="i" class="tpv-features__card">
            <div class="tpv-features__card-icon">
              <svg v-html="feature.svg" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" />
            </div>
            <h3 class="tpv-features__card-title">{{ feature.title }}</h3>
            <p class="tpv-features__card-desc">{{ feature.description }}</p>
          </article>
        </div>
      </div>
    </section>

    <!-- ══════════════════════════════════════════
         SPOTLIGHT: MESAS
    ══════════════════════════════════════════ -->
    <section class="tpv-spotlight">
      <div class="tpv-spotlight__inner o-container">
        <div class="tpv-spotlight__image">
          <img
            :src="images.tpvMesas"
            alt="Vista del plano de sala con mesas del TPV Hostelería iCOREBYTE"
            width="1000"
            height="456"
            loading="lazy"
          />
        </div>
        <div class="tpv-spotlight__content">
          <span class="tpv-spotlight__overline">// Gestión de sala</span>
          <h2 class="tpv-spotlight__title">El plano de tu local, siempre en la palma de la mano</h2>
          <p class="tpv-spotlight__desc">
            Configura el mapa de tu local con tus propias salas y mesas. Ve de un vistazo qué mesa está libre, ocupada o esperando la cuenta, y une mesas para grupos grandes con un solo toque.
          </p>
          <ul class="tpv-spotlight__list">
            <li>Mesas rectangulares o redondas con capacidad configurable</li>
            <li>Varias salas: comedor, terraza, barra…</li>
            <li>Unir mesas en tiempo real sin perder las comandas</li>
            <li>Alertas de tiempo configurables</li>
          </ul>
        </div>
      </div>
    </section>

    <!-- ══════════════════════════════════════════
         COBRO POR SEPARADO (highlight)
    ══════════════════════════════════════════ -->
    <section class="tpv-split">
      <div class="tpv-split__inner o-container">
        <div class="tpv-split__content">
          <span class="tpv-split__overline">// Cobro por separado</span>
          <h2 class="tpv-split__title">Cobra a cada comensal lo suyo, sin cálculos a mano</h2>
          <p class="tpv-split__desc">
            Cuando llega el momento de pagar, selecciona qué productos son de cada persona y el TPV genera una cuenta independiente para cada una. Cada comensal paga la suya con el método que prefiera.
          </p>
          <ul class="tpv-split__bullets">
            <li>Selecciona los productos de cada comensal directamente en pantalla</li>
            <li>El TPV genera una cuenta separada para cada persona</li>
            <li>Cada uno paga con efectivo, tarjeta o combinando ambos</li>
            <li>También puedes pagar a partes iguales o mezclar métodos en un mismo ticket</li>
          </ul>
        </div>
        <div class="tpv-split__image">
          <img
            :src="images.tpvCobro"
            alt="Pantalla de selección de productos del TPV Hostelería iCOREBYTE"
            width="1000"
            height="457"
            loading="lazy"
          />
        </div>
      </div>
    </section>

    <!-- ══════════════════════════════════════════
         SPOTLIGHT: DOMICILIO
    ══════════════════════════════════════════ -->
    <section class="tpv-spotlight">
      <div class="tpv-spotlight__inner o-container">
        <div class="tpv-spotlight__image">
          <img
            :src="images.tpvDomicilio"
            alt="Pantalla de nuevo pedido a domicilio del TPV Hostelería iCOREBYTE"
            width="1000"
            height="461"
            loading="lazy"
          />
        </div>
        <div class="tpv-spotlight__content">
          <span class="tpv-spotlight__overline">// Domicilio y reparto</span>
          <h2 class="tpv-spotlight__title">Del pedido telefónico al repartidor, en segundos</h2>
          <p class="tpv-spotlight__desc">
            Busca al cliente por teléfono, selecciona la dirección de entrega y asigna el pedido a un repartidor. Todo desde la misma pantalla, sin papel y con seguimiento en tiempo real.
          </p>
          <ul class="tpv-spotlight__list">
            <li>Ficha de cliente con historial de pedidos</li>
            <li>Zonas de reparto con coste de envío configurable</li>
            <li>Gestión de repartidores y liquidación al cierre</li>
            <li>Pedidos para llevar sin datos de cliente</li>
          </ul>
        </div>
      </div>
    </section>

    <!-- ══════════════════════════════════════════
         SECONDARY FEATURES
    ══════════════════════════════════════════ -->
    <section class="tpv-more">
      <div class="tpv-more__inner o-container">
        <CTitle
          color="primary"
          overline="Y mucho más"
          title="Funcionalidades incluidas en todos los planes"
        />
        <ul class="tpv-more__list">
          <li
            v-for="feature in secondaryFeatures"
            :key="feature.label"
            class="tpv-more__item"
          >
            <svg class="tpv-more__check" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
              <circle cx="10" cy="10" r="9" stroke="currentColor" stroke-width="1.5"/>
              <polyline points="6 10 9 13 14 7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            {{ feature.label }}
            <span v-if="feature.soon" class="tpv-more__soon">Próximamente</span>
          </li>
        </ul>
      </div>
    </section>

    <!-- ══════════════════════════════════════════
         PLANS
    ══════════════════════════════════════════ -->
    <section id="precios" class="tpv-plans">
      <div class="tpv-plans__inner o-container">
        <CTitle
          color="primary"
          overline="Precios"
          title="Elige tu plan"
          description="Sin costes ocultos. Todas las funcionalidades incluidas desde el primer día."
        />
        <!-- Sin planes en BD: mensaje de contacto -->
        <div v-if="!plans || plans.length === 0" class="tpv-plans__empty">
          <p class="tpv-plans__empty-title">Consúltanos precios</p>
          <p class="tpv-plans__empty-desc">Cuéntanos las necesidades de tu local y te preparamos una propuesta.</p>
          <div class="tpv-plans__empty-actions">
            <button class="tpv-cta__btn tpv-cta__btn--primary" @click="openModal()">
              Pedir información
            </button>
          </div>
        </div>

        <!-- Con planes en BD -->
        <template v-else>
          <!-- Toggle mensual / anual -->
          <div class="tpv-plans__billing-toggle" role="group" aria-label="Período de facturación">
            <button
              class="tpv-plans__billing-btn"
              :class="{ 'is-active': billingPeriod === 'monthly' }"
              @click="billingPeriod = 'monthly'"
            >Mensual</button>
            <button
              class="tpv-plans__billing-btn"
              :class="{ 'is-active': billingPeriod === 'annual' }"
              @click="billingPeriod = 'annual'"
            >
              Anual
              <span class="tpv-plans__billing-save">Ahorra 74 €</span>
            </button>
          </div>

          <div ref="plansRef" class="tpv-plans__grid" :class="{ 'is-visible': plansVisible }">
            <article
              v-for="plan in plans"
              :key="plan.id"
              class="tpv-plans__card"
              :class="{ 'tpv-plans__card--featured': plan.is_featured }"
            >
              <!-- Fila 1 del subgrid: slot siempre en flujo; badge absolute dentro para no alterar el auto-placement -->
              <span class="tpv-plans__badge-slot" aria-hidden="true">
                <span v-if="plan.is_featured" class="tpv-plans__badge">Recomendado</span>
              </span>

              <!-- 1) Nombre -->
              <h3 class="tpv-plans__name">{{ plan.name }}</h3>

              <!-- 2) Precio -->
              <div class="tpv-plans__price-block">
                <div class="tpv-plans__price-main">
                  <template v-if="billingPeriod === 'annual' && plan.annual_price">
                    <span class="tpv-plans__monthly">{{ plan.annual_price }}&nbsp;€/año</span>
                    <span class="tpv-plans__iva">+ IVA</span>
                  </template>
                  <template v-else>
                    <span class="tpv-plans__monthly">{{ plan.price_monthly_label }}</span>
                    <span class="tpv-plans__iva">+ IVA</span>
                  </template>
                </div>
                <div
                  class="tpv-plans__annual-detail"
                  :class="{ 'is-open': billingPeriod === 'annual' && plan.annual_price }"
                >
                  <p class="tpv-plans__annual-equiv">{{ annualEquivLabel(plan) }}</p>
                  <p class="tpv-plans__monthly-ref">{{ plan.price_monthly_label }}<span class="tpv-plans__iva"> + IVA</span></p>
                </div>
              </div>

              <!-- 3) Bloque pago inicial -->
              <div class="tpv-plans__init-block">
                <p v-if="plan.price_setup_label" class="tpv-plans__init-label">
                  Pago inicial:
                  <span class="tpv-plans__init-amount">
                    {{ plan.price_setup_label }} <span class="tpv-plans__iva">+ IVA</span>
                  </span>
                </p>
                <p v-else class="tpv-plans__init-label tpv-plans__init-label--free">
                  Sin pago inicial
                </p>
                <p v-if="plan.setup_description" class="tpv-plans__init-desc">{{ plan.setup_description }}</p>
              </div>

              <!-- 4) Permanencia -->
              <p class="tpv-plans__contract">
                <template v-if="billingPeriod === 'annual' && plan.annual_commitment_note">
                  {{ plan.annual_commitment_note }}
                </template>
                <template v-else>
                  {{ plan.contract_months > 0 ? `Permanencia ${plan.contract_months} meses` : 'Sin permanencia' }}
                </template>
              </p>

              <!-- 5) Características -->
              <ul class="tpv-plans__perks">
                <template v-if="plan.slug === 'solo-software'">
                  <li><span class="tpv-plans__perk-check">✓</span> Hasta 2 impresoras (barra + cocina)</li>
                  <li><span class="tpv-plans__perk-check">✓</span> Usa tu propio equipo (revisamos que sea compatible)</li>
                </template>
                <template v-else-if="plan.slug === 'pack-propiedad'">
                  <li><span class="tpv-plans__perk-check">✓</span> 1 impresora incluida</li>
                  <li><span class="tpv-plans__perk-extra">+</span> 2ª impresora: 125 € + IVA</li>
                </template>
                <template v-else>
                  <li><span class="tpv-plans__perk-check">✓</span> 2 impresoras incluidas (barra + cocina)</li>
                  <li><span class="tpv-plans__perk-check">✓</span> Sustitución del equipo en 24–48 h</li>
                  <li><span class="tpv-plans__perk-check">✓</span> Al terminar la permanencia, retiramos el equipo sin coste</li>
                </template>
              </ul>

              <!-- 6) Botón -->
              <button
                class="tpv-plans__cta"
                @click="openModal(plan.name)"
              >
                {{ plan.cta_label }}
              </button>
            </article>
          </div>

          <p class="tpv-plans__support">La cuota mensual incluye actualizaciones, copias de seguridad automáticas y soporte.</p>
          <p v-show="billingPeriod === 'annual'" class="tpv-plans__annual-note">
            Pago anual: sin intereses, sin comisiones. Pagas 10 meses y tienes 12 (2&nbsp;meses gratis).
          </p>
          <p class="tpv-plans__note">Precios sin IVA (21&nbsp;% no incluido). ¿Tienes un local con necesidades especiales? <button class="tpv-plans__note-btn" @click="openModal()">Hablamos.</button></p>
        </template>
      </div>
    </section>

    <!-- ══════════════════════════════════════════
         HARDWARE PACK
    ══════════════════════════════════════════ -->
    <section class="tpv-hardware">
      <div class="tpv-hardware__inner o-container">
        <div class="tpv-hardware__layout">
          <div class="tpv-hardware__image">
            <img
              :src="images.tpvHardware"
              alt="Pack hardware TPV: mini PC BMAX, cajonera aqprox e impresora térmica aqprox"
              width="1376"
              height="768"
              loading="lazy"
            />
          </div>
          <div class="tpv-hardware__content">
            <span class="tpv-hardware__overline">Pack hardware</span>
            <h2 class="tpv-hardware__title">¿Qué incluye el pack?</h2>
            <ul class="tpv-hardware__list">
              <li>Mini PC (Windows)</li>
              <li>Cajonera portamonedas</li>
              <li>Impresora térmica 80 mm (ESC/POS)</li>
              <li>Monitor táctil 17"</li>
              <li>Instalación y configuración inicial incluidas</li>
            </ul>
            <p class="tpv-hardware__note">
              Disponible en el plan <strong>Pack en propiedad</strong> (749 € + IVA equipo, 36,99 €/mes + IVA).
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- ══════════════════════════════════════════
         COMPARISON TABLE
    ══════════════════════════════════════════ -->
    <section class="tpv-compare">
      <div class="tpv-compare__inner o-container">
        <CTitle
          color="primary"
          overline="Comparativa"
          title="¿Qué incluye cada plan?"
        />
        <div
          class="tpv-compare__wrapper"
          ref="compareWrapperRef"
          @scroll.passive="onCompareScroll"
          :class="{ 'is-scrolled-end': compareScrolledEnd }"
        >
          <table class="tpv-compare__table">
            <thead>
              <tr>
                <th class="tpv-compare__th-label"></th>
                <th
                  v-for="(name, i) in comparisonPlanNames"
                  :key="name"
                  class="tpv-compare__th"
                  :class="{ 'tpv-compare__th--featured': i === 2 }"
                >
                  {{ name }}
                </th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="row in comparisonRows" :key="row.label" class="tpv-compare__row">
                <td class="tpv-compare__label">{{ row.label }}</td>
                <td
                  v-for="(val, i) in row.values"
                  :key="i"
                  class="tpv-compare__val"
                  :class="{ 'tpv-compare__val--featured': i === 2 }"
                >
                  <template v-if="val === true">
                    <svg class="tpv-compare__check" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="Incluido">
                      <polyline points="20 6 9 17 4 12" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                  </template>
                  <template v-else-if="val === false">
                    <span class="tpv-compare__dash" aria-label="No incluido">—</span>
                  </template>
                  <template v-else>
                    <span class="tpv-compare__text">{{ val }}</span>
                  </template>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </section>

    <!-- ══════════════════════════════════════════
         FAQ
    ══════════════════════════════════════════ -->
    <section class="tpv-faq">
      <div class="tpv-faq__inner o-container">
        <CTitle
          color="primary"
          overline="Preguntas frecuentes"
          title="¿Tienes alguna duda?"
        />
        <div class="tpv-faq__list">
          <article
            v-for="(item, i) in faqItems"
            :key="i"
            class="tpv-faq__item"
            :class="{ 'tpv-faq__item--open': activeFaq === i }"
          >
            <button
              class="tpv-faq__question"
              :aria-expanded="activeFaq === i"
              @click="toggleFaq(i)"
            >
              {{ item.q }}
              <svg class="tpv-faq__chevron" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <polyline points="6 9 12 15 18 9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </button>
            <div v-show="activeFaq === i" class="tpv-faq__answer">
              <p>{{ item.a }}</p>
            </div>
          </article>
        </div>
      </div>
    </section>

    </div><!-- /tpv-page -->

    <!-- ══════════════════════════════════════════
         MODAL DE CONTACTO
    ══════════════════════════════════════════ -->
    <Teleport to="body">
      <Transition name="tpv-modal">
        <div v-if="contactOpen" class="tpv-contact-modal" role="dialog" aria-modal="true" aria-labelledby="tpv-modal-title" @click.self="closeModal">
          <div class="tpv-contact-modal__box">

            <button class="tpv-contact-modal__close" aria-label="Cerrar" @click="closeModal">
              <svg viewBox="0 0 24 24" fill="none" width="18" height="18" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <path d="M18 6 6 18M6 6l12 12"/>
              </svg>
            </button>

            <!-- Éxito -->
            <div v-if="contactSent" class="tpv-contact-modal__success">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10"/><polyline points="9 12 11 14 15 10"/>
              </svg>
              <p class="tpv-contact-modal__success-title">¡Mensaje enviado!</p>
              <p class="tpv-contact-modal__success-desc">Te respondemos en breve.</p>
              <button class="tpv-contact-modal__submit" @click="closeModal">Cerrar</button>
            </div>

            <!-- Formulario -->
            <template v-else>
              <span class="tpv-contact-modal__overline">// TPV Hostelería</span>
              <h2 id="tpv-modal-title" class="tpv-contact-modal__title">¿Hablamos?</h2>
              <p class="tpv-contact-modal__desc">Cuéntanos qué necesitas para tu local y te preparamos una propuesta personalizada.</p>

              <!-- Tabs de plan -->
              <div class="tpv-contact-modal__tabs" role="group" aria-label="Plan">
                <button
                  v-for="plan in tpvPlanOptions"
                  :key="plan"
                  class="tpv-contact-modal__tab"
                  :class="{ 'is-active': contactPlan === plan }"
                  @click="selectPlan(plan)"
                >{{ plan }}</button>
              </div>

              <form class="tpv-contact-modal__form" @submit.prevent="sendContact">
                <div class="tpv-contact-modal__row">
                  <div class="tpv-contact-modal__field">
                    <label class="tpv-contact-modal__label" for="tpv-name">Nombre</label>
                    <input
                      id="tpv-name"
                      v-model="contactForm.name"
                      type="text"
                      class="tpv-contact-modal__input"
                      :class="{ 'is-error': contactForm.errors.name }"
                      placeholder="Tu nombre"
                      required
                    />
                    <span v-if="contactForm.errors.name" class="tpv-contact-modal__error">{{ contactForm.errors.name }}</span>
                  </div>
                  <div class="tpv-contact-modal__field">
                    <label class="tpv-contact-modal__label" for="tpv-email">Email</label>
                    <input
                      id="tpv-email"
                      v-model="contactForm.email"
                      type="email"
                      class="tpv-contact-modal__input"
                      :class="{ 'is-error': contactForm.errors.email }"
                      placeholder="tu@email.com"
                      required
                    />
                    <span v-if="contactForm.errors.email" class="tpv-contact-modal__error">{{ contactForm.errors.email }}</span>
                  </div>
                </div>

                <div class="tpv-contact-modal__field">
                  <label class="tpv-contact-modal__label" for="tpv-phone">Teléfono <span class="tpv-contact-modal__label--opt">(opcional)</span></label>
                  <input
                    id="tpv-phone"
                    v-model="contactForm.phone"
                    type="tel"
                    class="tpv-contact-modal__input"
                    placeholder="+34 XXX XXX XXX"
                  />
                </div>

                <div class="tpv-contact-modal__field">
                  <label class="tpv-contact-modal__label" for="tpv-message">Mensaje</label>
                  <textarea
                    id="tpv-message"
                    v-model="contactForm.message"
                    class="tpv-contact-modal__textarea"
                    :class="{ 'is-error': contactForm.errors.message }"
                    rows="4"
                    placeholder="Cuéntanos sobre tu local: tipo de negocio, número de terminales, necesidades..."
                    required
                  ></textarea>
                  <span v-if="contactForm.errors.message" class="tpv-contact-modal__error">{{ contactForm.errors.message }}</span>
                </div>

                <!-- WhatsApp directo -->
                <a
                  :href="modalWaUrl"
                  class="tpv-contact-modal__wa"
                  target="_blank"
                  rel="noopener noreferrer"
                >
                  <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/>
                  </svg>
                  Hablar por WhatsApp
                </a>

                <p class="tpv-contact-modal__privacy">
                  Al enviar aceptas el tratamiento de tus datos para gestionar tu consulta.
                  <a href="/politica-privacidad" target="_blank" rel="noopener noreferrer">Política de Privacidad.</a>
                </p>

                <button type="submit" class="tpv-contact-modal__submit" :disabled="contactForm.processing">
                  {{ contactForm.processing ? 'Enviando…' : 'Enviar mensaje' }}
                </button>
              </form>
            </template>

          </div>
        </div>
      </Transition>
    </Teleport>
  </PublicLayout>
</template>

<style lang="scss" scoped>
  // ═══════════════════════════════════════════════
  // HERO
  // ═══════════════════════════════════════════════
  .tpv-hero {
    position: relative;
    min-height: 100svh;
    display: flex;
    align-items: center;
    background: #0f172a;
    overflow: hidden;
    color: #fff;

    &__bg-img {
      position: absolute;
      inset: 0;
      overflow: hidden;
    }

    &__bg-inner {
      position: absolute;
      top: -20%;
      left: 0;
      right: 0;
      bottom: -20%;
      background-size: cover;
      background-repeat: no-repeat;
      background-position: center;
      opacity: 0.5;
      will-change: transform;

      [data-theme="light"] & { opacity: 0.75; }
    }

    &__overlay {
      position: absolute;
      inset: 0;
      // Dark mode: overlay azul oscuro
      background: linear-gradient(
        135deg,
        rgba(10, 15, 40, 0.80) 0%,
        rgba(10, 15, 40, 0.60) 60%,
        rgba(10, 15, 40, 0.35) 100%
      );

      // Light mode: overlay muy ligero, deja ver la foto
      [data-theme="light"] & {
        background: linear-gradient(
          135deg,
          rgba(0, 0, 0, 0.30) 0%,
          rgba(0, 0, 0, 0.18) 60%,
          rgba(0, 0, 0, 0.08) 100%
        );
      }
    }

    &__bg {
      position: absolute;
      inset: 0;
      pointer-events: none;
    }

    &__icon {
      position: absolute;
      color: var(--color-primary-dark);
      opacity: 0.12;

      &--1 { top: 8%; left: 4%; width: 90px; animation: tpv-float 8s ease-in-out infinite; }
      &--2 { bottom: 20%; left: 2%; width: 70px; animation: tpv-float 11s ease-in-out infinite 1.5s; }
      &--3 { top: 15%; right: 6%; width: 76px; animation: tpv-float 9s ease-in-out infinite 0.5s; }
      &--4 { bottom: 15%; right: 4%; width: 60px; animation: tpv-float 10s ease-in-out infinite 2s; }
      &--5 { top: 55%; left: 42%; width: 100px; animation: tpv-float 13s ease-in-out infinite 3s; }
    }

    &__inner {
      position: relative;
      z-index: 1;
      display: grid;
      padding-top: 7rem;
      padding-bottom: 4rem;
      width: 100%;

      @include from-md {
        grid-template-columns: 1fr 1fr;
        padding-top: 9rem;
        padding-bottom: 6rem;
      }
    }

    &__overline {
      display: block;
      font-family: 'Courier New', monospace;
      font-size: 1rem;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: #fff;
      margin-bottom: 1rem;
    }

    &__title {
      font-size: clamp(2rem, 5vw, 3.25rem);
      font-weight: 700;
      line-height: 1.1;
      margin-bottom: 1.5rem;
      color: #fff;
    }

    &__accent {
      color: var(--color-secondary);
    }

    &__desc {
      font-size: 1.1rem;
      color: rgba(255, 255, 255, 0.78);
      max-width: 460px;
      margin-bottom: 2.5rem;
      line-height: 1.65;
    }

    &__actions {
      display: flex;
      gap: 1rem;
      flex-wrap: wrap;
    }

    &__btn {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      padding: 0.875rem 1.75rem;
      border-radius: 999px;
      font-weight: 600;
      font-size: 0.95rem;
      text-decoration: none;
      transition: background 0.2s ease, border-color 0.2s ease, color 0.2s ease, transform 0.18s ease;

      &--primary {
        background: var(--color-primary);
        color: #fff;

        &:hover {
          background: var(--color-secondary);
          transform: translateY(-1px);
        }
      }

      &--ghost {
        border: 1.5px solid var(--color-primary);
        color: var(--color-primary);
        background: transparent;

        [data-theme="light"] & {
          border-color: #fff;
          color: #fff;
        }

        &:hover {
          background: var(--color-secondary);
          border-color: var(--color-secondary);
          color: #fff;
          transform: translateY(-1px);
        }
      }
    }

  }

  @keyframes tpv-float {
    0%   { transform: translate(0px,   0px)  rotate(0deg);   }
    20%  { transform: translate(5px,  -12px) rotate(2deg);   }
    45%  { transform: translate(-4px,  -6px) rotate(-1.5deg);}
    65%  { transform: translate(6px,   8px)  rotate(2.5deg); }
    85%  { transform: translate(-3px,  3px)  rotate(-1deg);  }
    100% { transform: translate(0px,   0px)  rotate(0deg);   }
  }

  // ═══════════════════════════════════════════════
  // PAGE WRAPPER + BACKGROUND ICONS (page-wide)
  // ═══════════════════════════════════════════════
  .tpv-page {
    position: relative;
    overflow: hidden;

    // Sections sit above the floating-icon layer (z-index:0)
    > section {
      position: relative;
      z-index: 1;
    }

    // Hero sits above the grid overlay (z-index:2)
    > .tpv-hero {
      z-index: 3;
    }

    &::before {
      content: '';
      position: absolute;
      inset: 0;
      background-image:
        linear-gradient(rgba(38, 107, 224, 0.06) 1px, transparent 1px),
        linear-gradient(90deg, rgba(38, 107, 224, 0.06) 1px, transparent 1px);
      background-size: 60px 60px;
      pointer-events: none;
      z-index: 2;
    }
  }

  .tpv-page-bg {
    position: absolute;
    left: 0; right: 0; top: 0; bottom: 0;
    pointer-events: none;
    z-index: 0;

    &__icon {
      position: absolute;
      color: #89c2ff;
      filter: drop-shadow(0 0 10px rgba(89 160 255 / 0.65));
      animation: tpv-float 7s ease-in-out infinite;

      @media (prefers-reduced-motion: reduce) { animation: none; }

      @media (max-width: 767px) {
        &:nth-child(n + 9) { display: none; }
      }
    }
  }

  // ═══════════════════════════════════════════════
  // TRUST BAR
  // ═══════════════════════════════════════════════
  .tpv-trust {
    background: var(--color-bg);
    border-top: 1px solid var(--color-primary-dark);
    border-bottom: 1px solid var(--color-primary-dark);
    padding: 1.25rem 0;

    &__list {
      display: flex;
      gap: 1.5rem 2.5rem;
      list-style: none;
      padding: 0;
      margin: 0;
      justify-content: center;
      flex-wrap: wrap;
    }

    &__item {
      font-size: 0.875rem;
      font-weight: 600;
      color: var(--color-text);
      display: flex;
      align-items: center;
      gap: 0.5rem;
      white-space: nowrap;

      &::before {
        content: '✓';
        color: var(--color-primary);
        font-weight: 700;
        font-size: 1rem;
      }
    }
  }

  // ═══════════════════════════════════════════════
  // FEATURES GRID
  // ═══════════════════════════════════════════════
  .tpv-features {
    padding: 5rem 0;
    background: var(--color-bg);

    &__grid {
      display: grid;
      grid-template-columns: 1fr;
      gap: 1.25rem;
      margin-top: 3rem;

      @include from-sm {
        grid-template-columns: repeat(2, 1fr);
        gap: 1.5rem;
      }

      @include from-md {
        grid-template-columns: repeat(3, 1fr);
        gap: 2rem;
      }
    }

    &__card {
      background: var(--color-black);
      border: 1px solid var(--color-primary);
      border-radius: 12px;
      padding: 1.75rem;
      opacity: 0;
      transform: translateY(20px);
      transition: opacity 0.4s ease, transform 0.4s ease;

      @media (prefers-reduced-motion: reduce) {
        opacity: 1;
        transform: none;
        transition: none;
      }
    }

    &__grid.is-visible {
      @for $i from 1 through 6 {
        .tpv-features__card:nth-child(#{$i}) {
          opacity: 1;
          transform: none;
          transition-delay: #{($i - 1) * 0.08}s;
        }
      }
    }

    &__card-icon {
      width: 44px;
      height: 44px;
      color: var(--color-primary);
      margin-bottom: 1.25rem;

      svg {
        width: 100%;
        height: 100%;
      }
    }

    &__card-title {
      font-size: 1.05rem;
      font-weight: 700;
      color: var(--color-white);
      margin-bottom: 0.6rem;
    }

    &__card-desc {
      font-size: 0.875rem;
      color: var(--color-text-muted);
      line-height: 1.65;
    }
  }

  // ═══════════════════════════════════════════════
  // SPOTLIGHT (mesas + domicilio)
  // ═══════════════════════════════════════════════
  .tpv-spotlight {
    padding: 5rem 0;
    background: var(--color-bg);

    + .tpv-spotlight { border-top: 1px solid var(--color-primary-dark); }

    &__inner {
      display: grid;
      gap: 3rem;
      align-items: center;

      // Mobile: text always first, image below
      > .tpv-spotlight__content { order: -1; }

      @include from-md {
        grid-template-columns: 1fr 1fr;
        gap: 4rem;
        // Restore HTML order on desktop
        > .tpv-spotlight__content { order: 0; }
      }
    }

    // Reverse: image right, text left on desktop
    &--reverse &__inner {
      @include from-md {
        > .tpv-spotlight__image { order: 2; }
        > .tpv-spotlight__content { order: 1; }
      }
    }

    &__image {
      img {
        width: 100%;
        border-radius: 12px;
        border: 1px solid var(--color-primary-dark);
        box-shadow: 0 16px 48px rgba(0 0 0 / 0.25);
      }
    }

    &__overline {
      display: block;
      font-family: 'Courier New', monospace;
      font-size: 1rem;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: var(--color-primary);
      margin-bottom: 0.875rem;
    }

    &__title {
      font-size: clamp(1.5rem, 3vw, 2.25rem);
      font-weight: 700;
      line-height: 1.2;
      color: var(--color-primary);
      margin-bottom: 1rem;
    }

    &__desc {
      color: var(--color-text);
      opacity: 0.75;
      line-height: 1.65;
      margin-bottom: 1.5rem;
    }

    &__list {
      list-style: none;
      padding: 0;
      margin: 0;
      display: flex;
      flex-direction: column;
      gap: 0.65rem;

      li {
        display: flex;
        align-items: flex-start;
        gap: 0.65rem;
        font-size: 0.9rem;
        color: var(--color-text);
        opacity: 0.8;

        &::before {
          content: '→';
          color: var(--color-primary);
          font-weight: 700;
          flex-shrink: 0;
          margin-top: 0.05em;
        }
      }
    }
  }

  // ═══════════════════════════════════════════════
  // COBRO POR SEPARADO
  // ═══════════════════════════════════════════════
  .tpv-split {
    padding: 5rem 0;
    background: var(--color-black);
    border-top: 2px solid var(--color-primary-dark);
    border-bottom: 2px solid var(--color-primary-dark);

    &__inner {
      display: grid;
      gap: 3rem;
      align-items: center;

      @include from-md {
        grid-template-columns: 1fr 1fr;
        gap: 4rem;
      }
    }

    &__overline {
      display: block;
      font-family: 'Courier New', monospace;
      font-size: 1rem;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: var(--color-primary);
      margin-bottom: 0.875rem;
    }

    &__title {
      font-size: clamp(1.6rem, 3.5vw, 2.5rem);
      font-weight: 700;
      line-height: 1.2;
      color: var(--color-primary);
      margin-bottom: 1.25rem;
    }

    &__desc {
      color: var(--color-text-muted);
      line-height: 1.65;
      margin-bottom: 1.5rem;
    }

    &__bullets {
      list-style: none;
      padding: 0;
      margin: 0;
      display: flex;
      flex-direction: column;
      gap: 0.75rem;

      li {
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
        font-size: 0.95rem;
        color: var(--color-text-muted);
        line-height: 1.5;

        &::before {
          content: '✓';
          color: var(--color-primary);
          font-weight: 700;
          font-size: 1rem;
          flex-shrink: 0;
          margin-top: 0.1em;
        }
      }
    }

    &__image {
      img {
        width: 100%;
        border-radius: 12px;
        border: 1px solid var(--color-primary-dark);
        box-shadow: 0 20px 56px rgba(0 0 0 / 0.5);
      }
    }
  }

  // ═══════════════════════════════════════════════
  // SECONDARY FEATURES
  // ═══════════════════════════════════════════════
  .tpv-more {
    padding: 5rem 0;
    background: var(--color-bg);

    &__list {
      list-style: none;
      padding: 0;
      margin: 2.5rem 0 0;
      display: grid;
      grid-template-columns: 1fr;
      gap: 0.75rem;

      @include from-sm {
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
      }

      @include from-md {
        grid-template-columns: repeat(3, 1fr);
      }
    }

    &__item {
      display: flex;
      align-items: center;
      gap: 0.65rem;
      font-size: 0.9rem;
      color: var(--color-text);
      padding: 0.6rem 0;
      border-bottom: 1px solid var(--color-primary-dark);
    }

    &__check {
      width: 20px;
      height: 20px;
      flex-shrink: 0;
      color: var(--color-primary);
    }

    &__soon {
      margin-left: auto;
      font-family: 'Courier New', monospace;
      font-size: 0.65rem;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: var(--color-primary);
      border: 1px solid var(--color-primary-dark);
      padding: 0.2rem 0.5rem;
      border-radius: 999px;
      white-space: nowrap;
      flex-shrink: 0;
    }
  }

  // ═══════════════════════════════════════════════
  // PLANS
  // ═══════════════════════════════════════════════
  .tpv-plans {
    padding: 3rem 0;
    background: var(--color-black);
    border-top: 1px solid var(--color-primary-dark);

    @include from-sm {
      padding: 5rem 0;
    }

    &__grid {
      display: grid;
      grid-template-columns: 1fr;
      gap: 1.25rem;
      margin-top: 1.5rem;

      @include from-sm {
        grid-template-columns: repeat(2, minmax(0, 480px));
        gap: 1.5rem;
        margin-top: 3rem;
        justify-content: center;
      }

      @include from-md {
        grid-template-columns: repeat(2, minmax(0, 480px));
        justify-content: center;
        align-items: start;

        @supports (grid-template-rows: subgrid) {
          grid-template-rows: repeat(7, auto);
          align-items: stretch;
        }
      }
    }

    &__card {
      --card-ty: 0px;
      display: grid;
      // filas: badge · nombre · cuota · pago inicial · permanencia · perks · CTA
      grid-template-rows: auto auto auto auto auto 1fr auto;
      position: relative;
      background: var(--color-bg);
      border: 1px solid var(--color-primary);
      border-radius: 12px;
      padding: 1.5rem;
      opacity: 0;
      transform: translateY(20px);
      transition: opacity 0.4s ease, transform 0.4s ease, border-color 0.2s ease, box-shadow 0.2s ease;

      &--featured {
        border: 2px solid var(--color-primary);
        box-shadow: 0 0 0 4px rgba(0, 107, 223, 0.12);
        position: relative;

        [data-theme="light"] & {
          box-shadow: 0 0 0 4px rgba(0, 107, 223, 0.10), 0 8px 32px rgba(0, 107, 223, 0.10);
        }
      }

      @include from-md {
        @supports (grid-template-rows: subgrid) {
          grid-row: span 7;
          grid-template-rows: subgrid;
        }
      }

      @media (prefers-reduced-motion: reduce) {
        opacity: 1;
        transform: translateY(var(--card-ty));
      }
    }

    &__grid.is-visible {
      @for $i from 1 through 3 {
        .tpv-plans__card:nth-child(#{$i}) {
          opacity: 1;
          transform: translateY(var(--card-ty));
          transition-delay: #{($i - 1) * 0.1}s;
        }
      }
    }

    &__badge-slot {
      display: block;
      height: 0;
      overflow: visible;
    }

    &__badge {
      position: absolute;
      top: 0;
      left: 50%;
      transform: translate(-50%, -50%);
      white-space: nowrap;
      font-family: 'Courier New', monospace;
      font-size: 0.65rem;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      background: var(--color-primary);
      color: #fff;
      padding: 0.2rem 0.65rem;
      border-radius: 999px;
      font-weight: 700;
    }

    &__name {
      font-size: 1.05rem;
      font-weight: 700;
      color: var(--color-text);
      margin-bottom: 0.5rem;
    }

    &__billing-toggle {
      display: flex;
      justify-content: center;
      gap: 0;
      margin: 0 auto 2rem;
      background: var(--color-bg);
      border: 1px solid var(--color-primary-dark);
      border-radius: 999px;
      padding: 0.25rem;
      width: fit-content;
      max-width: calc(100% - 2rem);

      @include from-sm {
        margin-bottom: 2.5rem;
      }
    }

    &__billing-btn {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      padding: 0.5rem 1.25rem;
      border-radius: 999px;
      border: none;
      background: transparent;
      color: var(--color-text-muted);
      font-size: 0.9rem;
      font-weight: 600;
      cursor: pointer;
      font-family: inherit;
      transition: background 0.2s, color 0.2s;

      &.is-active {
        background: var(--color-primary);
        color: #fff;
      }
    }

    &__billing-save {
      font-size: 0.6rem;
      font-weight: 700;
      letter-spacing: 0.05em;
      text-transform: uppercase;
      background: var(--color-secondary);
      color: #fff;
      padding: 0.15rem 0.4rem;
      border-radius: 999px;
      white-space: nowrap;
    }

    &__price-block {
      margin-bottom: 0.875rem;
    }

    &__price-main {
      display: flex;
      align-items: baseline;
      gap: 0.4rem;
    }

    &__annual-detail {
      max-height: 0;
      overflow: hidden;
      transition: max-height 0.35s ease;

      @media (prefers-reduced-motion: reduce) { transition: none; }

      &.is-open { max-height: 5rem; }
    }

    &__annual-equiv {
      font-size: 0.8rem;
      color: var(--color-primary);
      font-weight: 600;
      margin: 0.3rem 0 0.15rem;
    }

    &__monthly-ref {
      font-size: 0.75rem;
      color: var(--color-text-muted);
      text-decoration: line-through;
      margin: 0;
    }

    &__annual-note {
      margin-top: 0.75rem;
      text-align: center;
      font-size: 0.8rem;
      color: var(--color-text-muted);
      max-width: 600px;
      margin-inline: auto;
      line-height: 1.6;
    }

    &__monthly {
      font-size: 1.6rem;
      font-weight: 700;
      color: var(--color-text);
      line-height: 1;
    }

    &__iva {
      font-size: 0.7rem;
      font-weight: 400;
      color: var(--color-gray-dark);
    }

    &__init-block {
      margin-bottom: 0.625rem;
    }

    &__init-label {
      font-size: 0.8rem;
      font-weight: 700;
      color: var(--color-text);
      margin-bottom: 0.3rem;
      display: flex;
      align-items: baseline;
      gap: 0.35rem;
      flex-wrap: wrap;

      &--free {
        color: var(--color-primary);
        font-size: 1rem;
      }
    }

    &__init-amount {
      font-weight: 700;
      font-size: 1rem;
      color: var(--color-text);
    }

    &__init-desc {
      font-size: 0.75rem;
      color: var(--color-text-muted);
      line-height: 1.5;
      margin: 0;
    }

    &__contract {
      font-size: 0.8rem;
      font-weight: 600;
      color: var(--color-secondary);
      margin-bottom: 0.625rem;
    }

    &__contract-alt {
      font-weight: 400;
      font-size: 0.75rem;
      opacity: 0.8;
    }

    &__perks {
      list-style: none;
      padding: 0;
      margin: 0 0 1rem;
      font-size: 0.85rem;
      color: var(--color-text-muted);
      display: flex;
      flex-direction: column;
      gap: 0.4rem;
      align-self: start;
    }

    &__perk-check {
      color: var(--color-primary);
      font-weight: 700;
      margin-right: 0.35rem;
    }

    &__perk-extra {
      color: var(--color-text-muted);
      font-weight: 700;
      margin-right: 0.35rem;
    }

    &__cta {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
      padding: 0.875rem 1.25rem;
      border-radius: 999px;
      background: var(--color-primary);
      color: #fff;
      font-weight: 700;
      font-size: 0.95rem;
      text-decoration: none;
      transition: background 0.2s ease, transform 0.18s ease;
      margin-top: auto;

      &:hover {
        background: var(--color-secondary);
        transform: translateY(-1px);
      }

      svg {
        width: 18px;
        height: 18px;
        flex-shrink: 0;
      }
    }

    &__support {
      margin-top: 2rem;
      text-align: center;
      font-size: 0.85rem;
      color: var(--color-text-muted);
    }

    &__note {
      margin-top: 0.5rem;
      text-align: center;
      font-size: 0.85rem;
      color: var(--color-text-muted);
      opacity: 0.7;

      a {
        color: var(--color-primary);
        text-decoration: underline;

        &:hover { opacity: 0.8; }
      }
    }

    // ── Fallback: sin planes en BD ────────────────
    &__empty {
      text-align: center;
      padding: 3rem 1rem;
    }

    &__empty-title {
      font-size: clamp(1.5rem, 4vw, 2.25rem);
      font-weight: 700;
      color: var(--color-white);
      margin-bottom: 0.75rem;
    }

    &__empty-desc {
      font-size: 1rem;
      color: var(--color-text-muted);
      margin-bottom: 2rem;
    }

    &__empty-actions {
      display: flex;
      gap: 1rem;
      justify-content: center;
      flex-wrap: wrap;
    }

    // ── Extras opcionales ─────────────────────────
    &__extras {
      margin-top: 2rem;
      border-top: 1px solid var(--color-primary-dark);
      padding-top: 1.5rem;
    }

    &__extras-label {
      font-size: 0.75rem;
      font-family: 'Courier New', monospace;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: var(--color-primary);
      margin-bottom: 0.75rem;
    }

    &__extras-list {
      list-style: none;
      padding: 0;
      margin: 0;
      display: flex;
      flex-direction: column;
      gap: 0.5rem;
    }

    &__extra-item {
      display: flex;
      align-items: baseline;
      flex-wrap: wrap;
      gap: 0.4rem 0.75rem;
      font-size: 0.875rem;
      color: var(--color-text-muted);

      strong {
        color: var(--color-white);
        font-weight: 600;
      }
    }

    &__extra-desc {
      color: var(--color-text-subtle);
      font-size: 0.8rem;
    }

    &__extra-prices {
      color: var(--color-primary);
      font-size: 0.8rem;
      white-space: nowrap;
    }
  }

  // ═══════════════════════════════════════════════
  // HARDWARE PACK
  // ═══════════════════════════════════════════════
  .tpv-hardware {
    padding: 5rem 0;
    background: var(--color-bg);
    border-top: 1px solid var(--color-primary-dark);

    &__layout {
      display: grid;
      gap: 3rem;
      align-items: center;

      @include from-md {
        grid-template-columns: 1fr 1fr;
        gap: 4rem;
      }
    }

    &__image {
      img {
        width: 100%;
        border-radius: 12px;
      }
    }

    &__overline {
      display: block;
      font-family: 'Courier New', monospace;
      font-size: 0.75rem;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--color-primary);
      margin-bottom: 0.875rem;
    }

    &__title {
      font-size: clamp(1.5rem, 3vw, 2.25rem);
      font-weight: 700;
      color: var(--color-text);
      margin-bottom: 1.5rem;
      line-height: 1.2;
    }

    &__list {
      list-style: none;
      padding: 0;
      margin: 0 0 1.5rem;
      display: flex;
      flex-direction: column;
      gap: 0.65rem;

      li {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 0.95rem;
        color: var(--color-text);

        &::before {
          content: '✓';
          color: var(--color-primary);
          font-weight: 700;
        }
      }
    }

    &__note {
      font-size: 0.875rem;
      color: var(--color-text);
      opacity: 0.65;
      line-height: 1.6;
      border-left: 3px solid var(--color-primary-dark);
      padding-left: 1rem;
    }
  }

  // ═══════════════════════════════════════════════
  // COMPARISON TABLE
  // ═══════════════════════════════════════════════
  .tpv-compare {
    padding: 5rem 0;
    background: var(--color-black);
    border-top: 1px solid var(--color-primary-dark);

    &__wrapper {
      margin-top: 3rem;
      overflow-x: auto;
      -webkit-overflow-scrolling: touch;
      position: relative;

      // Scroll hint: fade shadow on right edge when content overflows
      &::after {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        bottom: 0;
        width: 3rem;
        background: linear-gradient(to left, var(--color-black) 0%, transparent 100%);
        pointer-events: none;
        transition: opacity 0.2s ease;
      }

      &.is-scrolled-end::after {
        opacity: 0;
      }
    }

    &__table {
      width: 100%;
      min-width: 540px;
      border-collapse: collapse;
    }

    &__th-label {
      width: 50%;
      text-align: left;
      padding: 0.75rem 1rem 0.75rem 0;
      font-size: 0.75rem;
      font-family: 'Courier New', monospace;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: var(--color-text-subtle);
      // Sticky: keep labels visible while scrolling
      position: sticky;
      left: 0;
      z-index: 1;
      background: var(--color-black);
    }

    &__th {
      text-align: center;
      padding: 0.75rem 0.5rem;
      font-size: 0.875rem;
      font-weight: 700;
      color: var(--color-white);
      white-space: nowrap;

      &--featured {
        color: var(--color-primary);
      }
    }

    &__row {
      border-bottom: 1px solid var(--color-border-subtle);

      &:last-child { border-bottom: none; }
    }

    &__label {
      padding: 0.875rem 1rem 0.875rem 0;
      font-size: 0.875rem;
      color: var(--color-text-muted);
      // Sticky: keep labels visible while scrolling
      position: sticky;
      left: 0;
      z-index: 1;
      background: var(--color-black);
    }

    &__val {
      text-align: center;
      padding: 0.875rem 0.5rem;

      &--featured {
        background: rgba(255 255 255 / 0.03);
      }
    }

    &__check {
      width: 18px;
      height: 18px;
      color: var(--color-primary);
      display: inline-block;
    }

    &__dash {
      color: var(--color-text-subtle);
      font-size: 1.1rem;
    }

    &__text {
      font-size: 0.8rem;
      color: var(--color-text-muted);
    }
  }

  // ═══════════════════════════════════════════════
  // FAQ
  // ═══════════════════════════════════════════════
  .tpv-faq {
    padding: 5rem 0;
    background: var(--color-bg);
    border-top: 1px solid var(--color-primary-dark);

    &__list {
      margin-top: 3rem;
      display: flex;
      flex-direction: column;
      gap: 0;
    }

    &__item {
      border-bottom: 1px solid var(--color-primary-dark);

      &:first-child { border-top: 1px solid var(--color-primary-dark); }
    }

    &__question {
      width: 100%;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 1rem;
      padding: 1.25rem 0;
      background: none;
      border: none;
      cursor: pointer;
      text-align: left;
      font-size: 1rem;
      font-weight: 600;
      color: var(--color-text);
      font-family: inherit;

      &:hover { color: var(--color-primary); }
    }

    &__chevron {
      width: 20px;
      height: 20px;
      flex-shrink: 0;
      color: var(--color-primary);
      transition: transform 0.25s ease;
    }

    &__item--open &__chevron {
      transform: rotate(180deg);
    }

    &__answer {
      padding: 0 0 1.25rem;

      p {
        font-size: 0.95rem;
        color: var(--color-text);
        opacity: 0.7;
        line-height: 1.65;
        max-width: 760px;
      }
    }
  }

  // ── Botón-enlace inline (nota de precios) ─────────────────
  .tpv-plans__note-btn {
    background: none;
    border: none;
    padding: 0;
    font: inherit;
    font-size: inherit;
    color: var(--color-primary);
    text-decoration: underline;
    cursor: pointer;

    &:hover { opacity: 0.8; }
  }

  // ── Botón primary para empty state ────────────────────────
  .tpv-cta__btn--primary {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.875rem 2rem;
    border-radius: 999px;
    border: none;
    background: var(--color-primary);
    color: #fff;
    font-weight: 700;
    font-size: 0.95rem;
    cursor: pointer;
    transition: background 0.2s ease, transform 0.18s ease;

    &:hover {
      background: var(--color-secondary);
      transform: translateY(-1px);
    }
  }

</style>

<style lang="scss">
  // ═══════════════════════════════════════════════
  // MODAL DE CONTACTO TPV (no scoped — usa Teleport)
  // ═══════════════════════════════════════════════
  .tpv-contact-modal {
    position: fixed;
    inset: 0;
    z-index: 9000;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 1rem;
    background: rgba(0, 0, 0, 0.6);
    backdrop-filter: blur(6px);

    @media (max-width: 600px) {
      align-items: flex-end;
      padding: 0;
    }

    &__box {
      --color-text:       #111827;
      --color-text-muted: #4b5563;
      --color-border:     #e5e7eb;

      position: relative;
      background: #fff;
      color: var(--color-text);
      border-radius: 20px;
      box-shadow: 0 2px 4px rgba(0,0,0,.04), 0 8px 24px rgba(0,0,0,.12), 0 32px 64px rgba(0,0,0,.18);
      max-width: 560px;
      max-height: calc(100dvh - 2rem);
      width: 100%;
      overflow-y: auto;
      overflow-x: hidden;
      padding: 2rem 2rem 2rem;

      @media (max-width: 600px) {
        max-height: 94dvh;
        border-radius: 20px 20px 0 0;
        padding: 1.5rem 1.25rem calc(1.5rem + env(safe-area-inset-bottom, 0px));
      }
    }

    &__close {
      position: absolute;
      top: 14px;
      right: 14px;
      display: flex;
      align-items: center;
      justify-content: center;
      width: 34px;
      height: 34px;
      border-radius: 50%;
      background: rgba(0,0,0,.08);
      color: #374151;
      border: none;
      cursor: pointer;
      transition: background 0.15s;

      &:hover { background: rgba(0,0,0,.14); }
    }

    &__overline {
      display: block;
      font-family: 'Courier New', monospace;
      font-size: 0.8rem;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: #006bdf;
      margin-bottom: 0.5rem;
    }

    &__title {
      font-size: 1.75rem;
      font-weight: 800;
      line-height: 1.1;
      color: var(--color-text);
      margin: 0 0 0.5rem;
      letter-spacing: -0.02em;

      @media (max-width: 600px) { font-size: 1.4rem; }
    }

    &__desc {
      font-size: 0.95rem;
      color: var(--color-text-muted);
      margin: 0 0 1.25rem;
      line-height: 1.55;
    }

    &__tabs {
      display: flex;
      gap: 0.5rem;
      margin-bottom: 1.5rem;
      flex-wrap: wrap;
    }

    &__tab {
      flex: 1;
      min-width: 120px;
      padding: 0.6rem 1rem;
      border-radius: 999px;
      border: 1.5px solid #d1d5db;
      background: #fff;
      color: #374151;
      font-size: 0.875rem;
      font-weight: 600;
      cursor: pointer;
      font-family: inherit;
      transition: border-color 0.15s, background 0.15s, color 0.15s;
      text-align: center;

      &.is-active {
        background: #006bdf;
        border-color: #006bdf;
        color: #fff;
      }

      &:not(.is-active):hover {
        border-color: #006bdf;
        color: #006bdf;
      }
    }

    &__form {
      display: flex;
      flex-direction: column;
      gap: 1rem;
    }

    &__row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 0.75rem;

      @media (max-width: 480px) { grid-template-columns: 1fr; }
    }

    &__field {
      display: flex;
      flex-direction: column;
      gap: 0.35rem;
    }

    &__label {
      font-size: 0.72rem;
      font-weight: 700;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: #374151;
    }

    &__label--opt {
      text-transform: none;
      font-weight: 400;
      font-size: 0.75rem;
      letter-spacing: 0;
      color: #9ca3af;
    }

    &__input,
    &__textarea {
      width: 100%;
      padding: 0.75rem 1rem;
      border: 1.5px solid var(--color-border);
      border-radius: 10px;
      font-size: 0.95rem;
      font-family: inherit;
      color: var(--color-text);
      background: #f9fafb;
      transition: border-color 0.15s, box-shadow 0.15s;
      box-sizing: border-box;

      &::placeholder { color: #9ca3af; }

      &:focus {
        outline: none;
        border-color: #006bdf;
        box-shadow: 0 0 0 3px rgba(0, 107, 223, 0.12);
        background: #fff;
      }

      &.is-error { border-color: #ef4444; }
    }

    &__textarea { resize: vertical; min-height: 90px; }

    &__error {
      font-size: 0.75rem;
      color: #ef4444;
    }

    &__wa {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.6rem;
      padding: 0.7rem 1.25rem;
      border-radius: 10px;
      background: #25d366;
      color: #fff;
      font-weight: 600;
      font-size: 0.9rem;
      text-decoration: none;
      transition: background 0.2s, transform 0.18s;

      svg { width: 18px; height: 18px; flex-shrink: 0; }

      &:hover {
        background: #1ebe5d;
        transform: translateY(-1px);
      }
    }

    &__privacy {
      font-size: 0.78rem;
      color: #6b7280;
      line-height: 1.5;
      margin: 0;

      a {
        color: #006bdf;
        text-decoration: underline;
      }
    }

    &__submit {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 100%;
      padding: 0.95rem 1.5rem;
      border-radius: 10px;
      border: none;
      background: #006bdf;
      color: #fff;
      font-weight: 700;
      font-size: 1rem;
      cursor: pointer;
      font-family: inherit;
      transition: background 0.2s, transform 0.18s;

      &:hover:not(:disabled) {
        background: #9333ea;
        transform: translateY(-1px);
      }

      &:disabled { opacity: 0.6; cursor: not-allowed; }
    }

    &__success {
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      padding: 2rem 1rem;
      gap: 0.75rem;

      svg {
        width: 56px;
        height: 56px;
        color: #22c55e;
      }
    }

    &__success-title {
      font-size: 1.4rem;
      font-weight: 800;
      color: var(--color-text);
      margin: 0;
    }

    &__success-desc {
      font-size: 0.95rem;
      color: var(--color-text-muted);
      margin: 0 0 0.5rem;
    }
  }

  // ── Animaciones ───────────────────────────────────────────
  @media (min-width: 601px) {
    .tpv-modal-enter-active {
      transition: opacity 0.3s ease;
      .tpv-contact-modal__box {
        transition: transform 0.35s cubic-bezier(0.34, 1.4, 0.64, 1), opacity 0.3s ease;
      }
    }
    .tpv-modal-leave-active {
      transition: opacity 0.2s ease;
      .tpv-contact-modal__box {
        transition: transform 0.2s ease, opacity 0.2s ease;
      }
    }
    .tpv-modal-enter-from {
      opacity: 0;
      .tpv-contact-modal__box { transform: scale(0.88) translateY(16px); opacity: 0; }
    }
    .tpv-modal-leave-to {
      opacity: 0;
      .tpv-contact-modal__box { transform: scale(0.94) translateY(8px); opacity: 0; }
    }
  }

  @media (max-width: 600px) {
    .tpv-modal-enter-active {
      transition: opacity 0.25s ease;
      .tpv-contact-modal__box { transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1); }
    }
    .tpv-modal-leave-active {
      transition: opacity 0.2s ease;
      .tpv-contact-modal__box { transition: transform 0.22s ease; }
    }
    .tpv-modal-enter-from {
      opacity: 0;
      .tpv-contact-modal__box { transform: translateY(100%); }
    }
    .tpv-modal-leave-to {
      opacity: 0;
      .tpv-contact-modal__box { transform: translateY(100%); }
    }
  }
</style>
