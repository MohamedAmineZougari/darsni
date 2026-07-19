<?php
if (!defined('ABSPATH')) exit;

add_action('rest_api_init', function () {
    $ns = 'darsni/v1';

    // GET /cours
    register_rest_route($ns, '/cours', [
        'methods' => 'GET',
        'callback' => function($req) {
            $params = [
                'matiere' => sanitize_text_field($req->get_param('matiere') ?? ''),
                'niveau'  => sanitize_text_field($req->get_param('niveau') ?? ''),
            ];
            return new WP_REST_Response(darsni_get_cours(array_filter($params)), 200);
        },
        'permission_callback' => '__return_true',
    ]);

    // GET /cours/{id}
    register_rest_route($ns, '/cours/(?P<id>\d+)', [
        'methods' => 'GET',
        'callback' => function($req) {
            $cours = darsni_get_cours_by_id((int) $req->get_param('id'));
            if (!$cours) return new WP_REST_Response(['error' => 'Cours introuvable'], 404);
            return new WP_REST_Response($cours, 200);
        },
        'permission_callback' => '__return_true',
    ]);
});
