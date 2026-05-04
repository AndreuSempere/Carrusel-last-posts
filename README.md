# Carrusel Últimas Entradas

Plugin sencillo que muestra un carrusel con las últimas entradas del blog. Está pensado para insertarse mediante un shortcode y, si está activa la extensión Polylang, filtra automáticamente las entradas por el idioma actual.

**Características**

- Muestra las últimas 5 entradas publicadas (valor por defecto).
- Filtrado por idioma cuando Polylang está disponible (`pll_current_language()`).
- Muestra miniatura, título, fecha y la meta-descripción de Yoast SEO si existe.
- Usa Swiper (CDN) para el carrusel y carga los archivos `carrusel.js` y `carrusel.css` incluidos.

**Requisitos**

- WordPress (plugin desarrollado como bloque independiente/simple shortcode).
- Opcional: Polylang (para filtrado por idioma).
- Opcional: Yoast SEO (para mostrar la meta-descripción almacenada en `_yoast_wpseo_metadesc`).

**Instalación**

1. Copia la carpeta del plugin en `wp-content/plugins/`.
2. Activa el plugin desde el panel de administración de WordPress (Plugins).

**Uso**

- Shortcode (en entradas, páginas o bloques de texto):

  [carrusel_entradas]

- En plantillas PHP puedes renderizarlo con:

<?php echo do_shortcode('[carrusel_entradas]'); ?>

El shortcode no recibe atributos en la versión actual; el número de entradas devueltas está fijado en 5 dentro del código.

**Comportamiento / Personalización rápida**

- Número de entradas: por defecto `posts_per_page` = 5 (fijado en [carrusel-ultimas-entradas.php](carrusel-ultimas-entradas.php#L1-L200)). Para cambiarlo temporalmente, edita ese valor en el archivo PHP.
- Filtrado por idioma: si Polylang está activo, el plugin añade `'lang' => pll_current_language()` a la consulta para obtener sólo las entradas del idioma actual.

**Archivos importantes**

- Código principal: [carrusel-ultimas-entradas.php](carrusel-ultimas-entradas.php#L1-L200)
- Estilos: `carrusel.css`
- Lógica del carrusel: `carrusel.js`
