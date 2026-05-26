<?php
function islova_theme_assets() {
    // Chargement du fichier style.css du thème
    wp_enqueue_style('islova-style', get_stylesheet_uri(), array(), '1.0.0');

    // Chargement de la police Google Fonts
    wp_enqueue_style('islova-fonts', 'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap', array(), null);

    // Bibliothèque jsQR depuis le CDN
    wp_enqueue_script('jsqr', 'https://cdnjs.cloudflare.com/ajax/libs/jsQR/1.4.0/jsQR.min.js', array(), null, true);

    // Votre script personnalisé pour le scanner et l'interactivité
    wp_enqueue_script('islova-script', get_template_directory_uri() . '/js/main.js', array('jsqr'), '1.0.0', true);

    // Passer l'URL racine du site au JavaScript pour les redirections du scanner
    wp_localize_script('islova-script', 'islovaData', array(
        'homeUrl' => esc_url(home_url('/'))
    ));
}
add_action('wp_enqueue_scripts', 'islova_theme_assets');

// Enregistrement du Custom Post Type "Lumis"
function islova_register_lumi_cpt() {
    $labels = array(
        'name'               => 'Lumis',
        'singular_name'      => 'Lumi',
        'menu_name'          => 'Lumis (Charms)',
        'add_new_item'       => 'Ajouter un nouveau Lumi',
        'edit_item'          => 'Modifier le Lumi',
        'all_items'          => 'Tous les Lumis',
        'view_item'          => 'Voir le Lumi',
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'has_archive'        => true,
        'menu_icon'          => 'dashicons-awards', // Icône badge dans WP
        'supports'           => array('title', 'editor', 'thumbnail'),
        'rewrite'            => array('slug' => 'lumi'),
        'show_in_rest'       => true, // Active l'éditeur Gutenberg
    );

    register_post_type('lumi', $args);
}
add_action('init', 'islova_register_lumi_cpt');

// Activer le support des images à la une
add_theme_support('post-thumbnails');