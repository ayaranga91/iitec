# Design System IITEC

## Vision
Sistema visual para una tienda tecnologica moderna inspirada en proporciones y ritmo comercial tipo TechMarket, adaptado a IITEC con identidad propia.

## Tipografia
- Fuente principal: `Instrument Sans, ui-sans-serif, system-ui, sans-serif`
- Hero title: `text-4xl` en mobile, `text-5xl` en desktop, `font-black`, `leading-tight`
- Section title: `text-xl` a `text-[2rem]`, `font-black`
- Product title: `text-sm` a `text-base`, `font-medium`, `leading-6`
- Price: `text-lg` en cards, `text-2xl` a `text-3xl` en oferta semanal
- Textos secundarios: `text-sm`, `leading-6`, `text-slate-500`
- Badges: `text-xs`, `font-black`, alto contraste
- Botones: `text-sm`, `font-semibold`, radios completos

## Colores
- Azul principal: `#0284c7` (`sky-600`)
- Azul hover: `#0369a1` (`sky-700`)
- Verde descuento: `#84cc16` (`lime-500`)
- Gris texto principal: `#0f172a` (`slate-950`)
- Gris texto secundario: `#64748b` (`slate-500`)
- Gris borde: `#e2e8f0` (`slate-200`)
- Fondo blanco: `#ffffff`
- Fondo suave: `#f8fafc` (`slate-50`)

## Botones
- Primario: azul lleno, `rounded-full`, `px-5 py-2.5`
- Secundario: blanco con borde neutro
- Outline: borde azul, `px-4 py-2`, hover con relleno azul
- Agregar al carrito: variante outline compacta
- Radios: siempre `rounded-full` en acciones principales

## Cards
- Producto: borde suave, fondo blanco, padding `p-4`, hover con sombra ligera
- Categoria: radio amplio `1.75rem`, placeholder centrado, titulo abajo
- Banner: full width, sin radio cuando sea bloque principal
- Beneficio: caja blanca con borde fino, iconografia azul
- Oferta semanal: card elegante compacta, jerarquia clara de precio y contador

## Espaciados
- Container publico: `max-w-[1380px]`, `px-4 sm:px-6 lg:px-8`
- Secciones normales: `py-8 lg:py-10`
- Gap base: `gap-4`
- Gap amplio: `gap-6` a `gap-8`
- Separacion entre bloques destacados: `py-10`
- Hero: `min-h-[420px]` mobile/tablet, `min-h-[450px]` desktop
- Cards producto: imagen `h-36`, padding `p-4`

## Iconos
- Tamano estandar: `20px` o `24px`
- Color principal: azul para acciones/comunicacion
- Color secundario: gris para estados decorativos

## Componentes reutilizables
- `.iitec-container`
- `.iitec-section`
- `.iitec-section-title`
- `.iitec-card`
- `.iitec-product-card`
- `.iitec-btn-primary`
- `.iitec-btn-outline`
- `.iitec-price`
- `.iitec-old-price`
- `.iitec-badge-sale`

## Alcance actual
Aplicado solo a:
- Home
- Banner principal
- Benefits bar
- Oferta de la semana
- Product tabs
- Categorias destacadas

## Reglas de implementacion
- Evitar sombras pesadas
- Evitar padding excesivo
- Mantener titulos compactos y comerciales
- Priorizar grids limpios y ritmo visual consistente
- Reutilizar clases antes de crear variantes nuevas
