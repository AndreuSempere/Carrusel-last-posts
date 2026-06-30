<?php
/**
 * Plugin Name: Carrusel Últimas Entradas
 * Description: Muestra un carrusel con las últimas entradas del blog incluyendo meta descripción de Yoast SEO.
 * Version: 2.1
 * Author: Andreu Sempere Mico
 */

if (!defined('ABSPATH')) exit;

function cue_mostrar_carrusel() {
    ob_start();

   $args = array(
    'post_type'      => 'post',
    'posts_per_page' => 5,
    'post_status'    => 'publish',
    'lang'           => function_exists('pll_current_language') ? pll_current_language() : ''
    );

    $query = new WP_Query($args);

    if ($query->have_posts()) {
            echo '<div class="contenedor-limpio-astra">'; // <-- CONTENEDOR ANTI-ASTRA
            echo '<div class="swiper-container cue-carrusel">';
            echo '<div class="swiper-wrapper">';

            while ($query->have_posts()) {
                $query->the_post();
                $meta_desc = get_post_meta(get_the_ID(), '_yoast_wpseo_metadesc', true);
                echo '<div class="swiper-slide cue-slide">';
                echo '<a href="' . get_permalink() . '">';
                if (has_post_thumbnail()) {
                    the_post_thumbnail('medium');
                }
                echo '<h3>' . get_the_title() . '</h3>';
                echo '<p class="cue-fecha">' . get_the_date() . '</p>';

                if (!empty($meta_desc)) {
                    echo '<p class="cue-meta-desc">' . esc_html($meta_desc) . '</p>';
                } else {
                    echo '<p class="cue-meta-desc">No hay descripción disponible.</p>';
                }
                echo '</a>';
                echo '</div>'; // .cue-slide
            }
            
            wp_reset_postdata();

            echo '</div>'; // .swiper-wrapper
            echo '<div class="swiper-button-next"></div>';
            echo '<div class="swiper-button-prev"></div>';
            echo '<div class="swiper-pagination"></div>';
            echo '</div>'; // .cue-carrusel

        echo '</div>'; // .contenedor-limpio-astra
    }

    wp_reset_postdata();

    return ob_get_clean();
}

add_shortcode('carrusel_entradas', 'cue_mostrar_carrusel');

function cue_enqueue_scripts() {
    wp_enqueue_style('swiper-css', 'https://unpkg.com/swiper/swiper-bundle.min.css');
    wp_enqueue_script('swiper-js', 'https://unpkg.com/swiper/swiper-bundle.min.js', array(), null, true);
    wp_enqueue_script('cue-custom', plugin_dir_url(__FILE__) . 'carrusel.js', array('swiper-js'), null, true);
    wp_enqueue_style('cue-style', plugin_dir_url(__FILE__) . 'carrusel.css');
}
add_action('wp_enqueue_scripts', 'cue_enqueue_scripts');
