# ARQUITECTURA IITEC

## Vision del sistema

IITEC se plantea como un e-commerce profesional en Laravel orientado a crecimiento sostenido. La base no busca solo vender productos: busca construir una plataforma clara para usuarios, buscadores y motores de IA, con una arquitectura preparada para catalogo, contenido, conversion, operacion y escalabilidad.

Los principios rectores del sistema son:

- separacion clara por contextos: tienda, cliente y administrador
- SEO nativo desde el inicio
- contenido semantico y estructurado para IA
- seguridad por capas
- rendimiento y mantenibilidad
- crecimiento progresivo por modulos sin romper funcionalidades existentes

## Modulos

### 1. Tienda publica

- Inicio moderno
- Catalogo
- Categorias
- Marcas
- Ofertas
- Buscador
- Blog
- Contacto
- Nosotros
- Politicas
- Carrito
- Checkout

### 2. Panel cliente

- Mi cuenta
- Mis pedidos
- Mis direcciones
- Favoritos
- Seguimiento de pedidos

### 3. Panel administrador

- Dashboard
- Productos
- Categorias
- Marcas
- Inventario
- Pedidos
- Clientes
- Cupones
- Banners
- Blog
- SEO
- Configuracion general
- Usuarios y roles

### Dashboard ejecutivo y metricas

El dashboard administrador evoluciona en dos niveles:

- operativo: seguimiento inmediato de pedidos, pagos, inventario y colas
- ejecutivo: lectura de conversion, ventas, comportamiento comercial y ranking de catalogo

El dashboard ejecutivo soporta filtros por:

- hoy
- ultimos 7 dias
- este mes
- mes anterior
- rango personalizado

Las metricas principales incluyen:

- ventas totales por rango
- cantidad de pedidos
- ticket promedio
- pagos aprobados y pendientes
- pedidos cancelados
- conversion de pendiente a pagado
- productos mas vendidos
- categorias mas vendidas
- clientes con mas compras
- productos con stock bajo

Los graficos se renderizan con una capa ligera en frontend y consumen datasets preparados por `AdminDashboardService`, evitando introducir librerias pesadas de reporting en servidor.

La visibilidad se ajusta por rol:

- `super_admin` y `admin`: vista completa
- `ventas`: pedidos, pagos, conversion y ventas
- `almacen`: stock bajo y movimientos
- `marketing`: insights de productos y categorias sin ingresos

### Reportes ejecutivos y exportaciones

El dashboard ejecutivo se extiende con una capa de analitica comparativa y exportacion documental.

La comparacion contra periodo anterior se calcula en el mismo servicio del dashboard para evitar divergencias entre lo que el admin ve en pantalla y lo que exporta. Las variaciones cubren:

- ventas totales
- cantidad de pedidos
- ticket promedio
- pagos aprobados
- pedidos cancelados
- conversion de pedido pendiente a pagado

Los indicadores visuales usan tres estados:

- subio
- bajo
- igual

Las exportaciones disponibles son:

- CSV consolidado por secciones
- PDF ejecutivo con tablas limpias y formato listo para compartir

Ambas exportaciones reutilizan el dataset de `AdminDashboardService` y respetan filtros activos:

- hoy
- ultimos 7 dias
- este mes
- mes anterior
- rango personalizado

La exportacion tambien respeta permisos por rol:

- `super_admin` y `admin`: exportan todo
- `ventas`: exportan ventas, pedidos, pagos y clientes top
- `almacen`: exporta stock bajo y movimientos
- `marketing`: exporta productos y categorias sin montos financieros

## Estructura de rutas

La aplicacion ya no concentra toda la navegacion en un unico `web.php`. El punto de entrada delega a archivos especializados:

- `routes/web.php`
- `routes/store.php`
- `routes/customer.php`
- `routes/admin.php`
- `routes/auth.php`

### Store

Responsable del trafico publico y SEO indexable.

- `/`
- `/catalogo`
- `/categoria/{category:slug}`
- `/producto/{product:slug}`
- `/marca/{brand:slug}`
- `/marcas`
- `/ofertas`
- `/buscar`
- `/blog`
- `/blog/{slug}`
- `/contacto`
- `/nosotros`
- `/politicas/{page}`
- `/carrito`
- `/checkout`
- `/sitemap.xml`

### Customer

Responsable de la autogestion del cliente autenticado.

- `/mi-cuenta`
- `/mi-cuenta/pedidos`
- `/mi-cuenta/pedidos/seguimiento`
- `/mi-cuenta/direcciones`
- `/mi-cuenta/favoritos`

### Admin

Responsable del backoffice y gestion interna.

- `/admin`
- `/admin/dashboard`
- `/admin/productos`
- `/admin/categorias`
- `/admin/marcas`
- `/admin/inventario`
- `/admin/pedidos`
- `/admin/clientes`
- `/admin/cupones`
- `/admin/banners`
- `/admin/blog`
- `/admin/seo`
- `/admin/configuracion`
- `/admin/usuarios-y-roles`

## Estructura de carpetas

### Aplicacion

- `app/Http/Controllers`
- `app/Http/Controllers/Store`
- `app/Http/Controllers/Customer`
- `app/Http/Controllers/Admin`
- `app/Http/Middleware`
- `app/Http/Requests`
- `app/Http/Requests/Admin`
- `app/Policies`
- `app/Services`
- `app/Services/AdminDashboardService.php`
- `app/Services/QueueMonitorService.php`

### Vistas

- `resources/views/store`
- `resources/views/store/catalog`
- `resources/views/store/brands`
- `resources/views/store/offers`
- `resources/views/store/search`
- `resources/views/store/blog`
- `resources/views/store/pages`
- `resources/views/customer`
- `resources/views/customer/orders`
- `resources/views/customer/addresses`
- `resources/views/customer/favorites`
- `resources/views/admin`
- `resources/views/admin/modules`
- `resources/views/components`
- `resources/views/seo`

### Layouts

- `resources/views/layouts/store.blade.php`
- `resources/views/layouts/customer.blade.php`
- `resources/views/layouts/admin.blade.php`

## Estrategia SEO

La estrategia SEO se apoya en estructura, metadatos y entidades comprensibles:

- `slug` amigable en productos, categorias y marcas
- `meta title` y `meta description` por entidad donde aplique
- `canonical URL` centralizada en `SeoService`
- Open Graph y Twitter Cards desde `layouts/store.blade.php`
- `Schema.org Organization` global
- `Schema.org Product` en la vista de producto
- `Schema.org BreadcrumbList` cuando la pagina provee breadcrumbs
- `Schema.org FAQPage` para paginas informativas y contenidos futuros
- `sitemap.xml` dinamico por servicio
- `robots.txt` ya presente
- estructura de contenido por intencion de busqueda

### Estructura SEO y blog

La plataforma ya queda preparada para que el contenido SEO se cargue desde admin sin depender de textos hardcodeados.

#### Blog

- `blog_categories`: taxonomias editoriales publicas
- `blog_articles`: articulos con `draft/published`, fecha de publicacion, autor y metadata SEO
- rutas publicas:
- `/blog`
- `/blog/{slug}`
- `/blog/categoria/{slug}`
- sitemap incluye solo categorias activas y articulos publicados
- los borradores quedan fuera de indexacion y fuera del sitemap
- los articulos soportan `Article`, `BlogPosting` y `FAQPage` como `schema_type`

#### FAQ

- `faqs`: preguntas frecuentes reutilizables por categoria logica
- las FAQs activas pueden inyectarse en paginas publicas y generar `FAQPage`
- la estructura se administra desde `/admin/seo/faqs`

#### Paginas SEO

- `seo_pages`: paginas administrables como `nosotros`, `contacto`, `politica-de-privacidad`, `terminos-y-condiciones`, `envios`, `garantia` y `devoluciones`
- cada pagina soporta:
- contenido
- estado
- meta title
- meta description
- canonical
- og image

#### Servicios

- `BlogService`: consulta de articulos y categorias publicadas
- `FaqService`: preguntas frecuentes activas por categoria
- `SeoPageService`: resolucion de paginas SEO administrables y defaults
- `SeoService`: metadatos, canonicals, Open Graph, Twitter Cards, breadcrumbs y JSON-LD
- `SitemapService`: URLs publicas del catalogo, blog y paginas SEO

## Estrategia IA

La preparacion para IA no se limita a agregar JSON-LD. Se apoya en varios frentes:

- paginas informativas claras: nosotros, contacto, politicas
- estructura editorial para blog y FAQs
- entidad de organizacion visible y consistente
- breadcrumbs y jerarquia semantica
- contenido modular por intencion: comercial, informacional, navegacional, postventa
- lenguaje claro y citable
- separacion entre catalogo, contenido y soporte

Esto facilita que motores como Google AI, ChatGPT Search o Copilot entiendan mejor:

- que vende IITEC
- como se organiza el catalogo
- cual es la entidad detras del sitio
- como contactar la empresa
- que informacion puede citarse con confianza

## Estrategia de seguridad

La seguridad se organiza por capas:

- autenticacion Breeze conservada
- middleware `admin` para rutas internas
- `auth` en panel cliente y checkout
- Policies existentes y preparadas para extenderse
- Form Requests en admin ya presentes como base
- proteccion CSRF nativa de Laravel
- separacion de contextos evita mezclar permisos publicos con privados

Siguiente fase de seguridad:

- definir roles y permisos formales
- ampliar Policies por modulo
- restringir acciones CRUD sensibles por capacidad
- auditar acciones administrativas

## Estrategia de rendimiento

La base queda preparada para optimizacion sin romper la arquitectura:

- Vite ya compilado y separado
- layouts reducidos y reutilizables
- espacio reservado para imagenes modernas WebP/AVIF
- `SeoService` y `SitemapService` centralizan logica repetitiva
- vistas modulares por dominio
- futura capa de cache para menus, paginas informativas y catalogo

Siguiente fase de rendimiento:

- generar derivadas optimizadas de imagen
- lazy loading
- cache de consultas de catalogo
- cache parcial de bloques de navegacion
- medicion de Core Web Vitals

## Fases de desarrollo

### Fase 1. Fundacion

- estructura de rutas por contexto
- layouts store, customer y admin
- middleware admin
- vistas base por modulo
- `SeoService` y `SitemapService`
- documento de arquitectura

### Fase 2. Backoffice real

- CRUD productos
- CRUD categorias
- CRUD marcas
- inventario
- pedidos
- clientes
- cupones

### Fase 3. Contenido y SEO

- blog persistente
- FAQs administrables
- panel SEO
- paginas informativas editables
- breadcrumbs dinamicos avanzados

### Fase 4. Cliente y conversion

- favoritos persistentes
- direcciones completas
- seguimiento de pedidos real
- emails transaccionales
- cupones y promociones avanzadas

### Fase 5. Operacion y escalado

- roles y permisos avanzados
- reportes
- cache estrategica
- optimizacion de imagenes
- analitica y observabilidad

### Estado actual del dashboard

Ya existe una base ejecutiva con:

- filtros por rango
- tarjetas KPI por rol
- graficos de ventas, pedidos, pagos, productos y categorias
- tablas de clientes top y alertas de stock
- bloque de colas con acceso restringido

## Regla de evolucion

No eliminar logica existente. Todo crecimiento debe:

- preservar migraciones
- preservar seeders
- preservar Breeze
- preservar Tailwind
- preservar rutas publicas ya activas
- agregar capas y modulos sin romper compatibilidad
