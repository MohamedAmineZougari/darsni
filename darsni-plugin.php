<?php
/**
 * Plugin Name: Darsni – Soutien Scolaire Maroc
 * Description: Plateforme éducative pour élèves marocains. Vue 3 SPA intégrée.
 * Version: 1.0.0
 * Author: Amine
 */

if (!defined('ABSPATH')) exit;

define('DARSNI_PATH', plugin_dir_path(__FILE__));
define('DARSNI_URL',  plugin_dir_url(__FILE__));
define('DARSNI_VERSION', '1.0.0');

require_once DARSNI_PATH . 'includes/db.php';
require_once DARSNI_PATH . 'includes/api.php';

// Fonction infaillible qui scanne directement le dossier généré par Vite
function darsni_get_vite_assets() {
    $assets = ['js' => '', 'css' => ''];
    $dir = DARSNI_PATH . 'dist/assets/';
    
    if (is_dir($dir)) {
        $files = scandir($dir);
        foreach ($files as $file) {
            // On ignore les fichiers inutiles (comme le cache workbox)
            if (str_contains($file, 'workbox') || str_contains($file, '.map')) continue;
            
            if (pathinfo($file, PATHINFO_EXTENSION) === 'js') {
                $assets['js'] = 'dist/assets/' . $file;
            }
            if (pathinfo($file, PATHINFO_EXTENSION) === 'css') {
                $assets['css'] = 'dist/assets/' . $file;
            }
        }
    }
    return $assets;
}

add_action('wp_enqueue_scripts', function () {
    global $post;
    if (!is_a($post, 'WP_Post') || !has_shortcode($post->post_content, 'darsni')) return;

    $assets = darsni_get_vite_assets();

    if (!empty($assets['js'])) {
        wp_enqueue_script('darsni-app', DARSNI_URL . $assets['js'], [], DARSNI_VERSION, true);
        
        wp_localize_script('darsni-app', 'darsniConfig', [
            'apiUrl'   => rest_url('darsni/v1'),
            'nonce'    => wp_create_nonce('wp_rest'),
            'isPremium'=> false,
            'userId'   => get_current_user_id() ?: 'guest'
        ]);
    }

    if (!empty($assets['css'])) {
        wp_enqueue_style('darsni-style', DARSNI_URL . $assets['css'], [], DARSNI_VERSION);
    }
});

// ASTUCE CRUCIALE : On force WordPress à charger le script en tant que "module"
add_filter('script_loader_tag', function($tag, $handle) {
    if ($handle === 'darsni-app') {
        return str_replace('<script ', '<script type="module" crossorigin ', $tag);
    }
    return $tag;
}, 10, 2);

add_shortcode('darsni', function () {
    return '<div id="darsni-app" style="min-height:100vh"></div>';
});