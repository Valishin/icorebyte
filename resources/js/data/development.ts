import { images } from '@/constants/images'

export interface DevelopmentService {
  slug      : string
  title     : string
  image     : string
  shortDesc : string
  features  : string[]
  chips     : string[]
  pageRoute?: string
  cta       : string
}

export const developmentServices: DevelopmentService[] = [
  {
    slug: 'paginas-web',
    title: 'Páginas web a medida',
    image: images.imageAppMobile,
    shortDesc: 'Webs corporativas, landing pages, multidioma y autogestionables. Diseño propio sin plantillas.',
    features: [
      'Diseño único adaptado a tu marca',
      'Panel para gestionar contenidos tú mismo',
      'Optimización para móvil y velocidad',
      'Multidioma (es / ca / en / ...)',
    ],
    chips: ['Vue.js', 'Laravel', 'WordPress', 'PHP'],
    cta: 'Pedir presupuesto',
  },
  {
    slug: 'tiendas-online',
    title: 'Tiendas online',
    image: images.imageEcommerce,
    shortDesc: 'Comercio electrónico con WooCommerce o Bagisto, pasarelas de pago integradas y gestión de catálogo.',
    features: [
      'Carrito de compra y pasarela de pago',
      'Gestión de catálogo, stock y pedidos',
      'Integración con ERP o TPV',
      // TODO: confirmar más funciones disponibles
    ],
    chips: ['WooCommerce', 'Bagisto', 'Laravel', 'Vue.js'],
    cta: 'Pedir presupuesto',
  },
  {
    slug: 'crm-dashboards',
    title: 'CRM y dashboards empresariales',
    image: images.imageDevelopment,
    shortDesc: 'Paneles de gestión a medida: clientes, informes, automatización de procesos internos.',
    features: [
      'Panel de administración personalizado',
      'Informes y estadísticas en tiempo real',
      'Automatización de procesos repetitivos',
      'Control de acceso por roles',
    ],
    chips: ['Laravel', 'Filament', 'MySQL', 'Vue.js'],
    cta: 'Pedir presupuesto',
  },
  {
    slug: 'tpv-hosteleria',
    title: 'TPV para hostelería',
    image: images.tpvMockup,
    shortDesc: 'Punto de venta para bares y restaurantes. Gestión de mesas, cobro por separado y domicilio. Sin internet.',
    features: [
      'Funciona offline (sin depender de internet)',
      'Gestión de mesas y comandas por sala',
      'Cobro por separado por comensal o a partes iguales',
      'Pedidos a domicilio integrados',
    ],
    chips: ['Laravel', 'Vue.js', 'SQLite'],
    pageRoute: '/tpv-hosteleria',
    cta: 'Pedir demo',
  },
  {
    slug: 'icb-sat',
    title: 'iCoreGest',
    image: images.icoregestMockup,
    shortDesc: 'Software de gestión para autónomos y pequeñas empresas: talleres mecánicos, informática, electricistas, fontaneros y más.',
    features: [
      'Órdenes de trabajo con estados y seguimiento',
      'Facturación, presupuestos y clientes',
      'Adaptable a cualquier tipo de taller o servicio',
    ],
    chips: ['Laravel', 'Vue.js', 'MySQL'],
    pageRoute: '/icb-sat',
    cta: 'Ver más',
  },
  {
    slug: 'woogest',
    title: 'WooGest',
    image: images.woogestMockup,
    shortDesc: 'Panel de gestión de productos WooCommerce: edición masiva, filtros avanzados, varias tiendas en un panel.',
    features: [
      'Edición masiva de productos',
      'Filtros por marca, categoría y etiqueta',
      'Gestión de varias tiendas desde un único panel',
    ],
    chips: ['Vue.js', 'Laravel', 'REST API'],
    pageRoute: undefined, // TODO Fase 2: '/woogest'
    cta: 'Pedir demo',
  },
  {
    slug: 'chat-en-vivo',
    title: 'Chat en vivo para tu web',
    image: images.imageDevelopment,
    shortDesc: 'Tus clientes escriben desde la web; tú respondes desde el móvil vía Telegram o desde un panel. Sin cuotas de terceros.',
    features: [
      'Sin suscripciones a servicios externos',
      'Notificaciones en Telegram o panel propio',
      'Cumple RGPD (datos en tu servidor)',
    ],
    chips: ['Laravel', 'Vue.js', 'Telegram'],
    cta: 'Pedir presupuesto',
  },
  {
    slug: 'seo',
    title: 'SEO y posicionamiento local',
    image: images.seoMockup,
    shortDesc: 'SEO técnico, Google Business Profile, velocidad web y datos estructurados para posicionarte en la Costa Brava.',
    features: [
      'Auditoría técnica y de contenido',
      'Optimización de Google Business Profile',
      'Datos estructurados (Schema.org)',
      'Mejora de velocidad (Core Web Vitals)',
    ],
    chips: ['SEO técnico', 'Schema.org', 'Core Web Vitals'],
    cta: 'Pedir presupuesto',
  },
  {
    slug: 'mantenimiento-web',
    title: 'Mantenimiento web',
    image: images.imageSupportItReal,
    shortDesc: 'Actualizaciones, copias de seguridad, seguridad, cambios de contenido y monitorización de tu web.',
    features: [
      'Actualizaciones de seguridad',
      'Copias de seguridad automáticas',
      'Cambios de contenido incluidos',
      'Monitorización de caídas',
    ],
    chips: ['Laravel', 'WordPress', 'PHP'],
    cta: 'Ver planes',
  },
]

export const ownProducts = ['icb-sat', 'tpv-hosteleria', 'woogest']
