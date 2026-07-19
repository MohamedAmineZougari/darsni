<?php
if (!defined('ABSPATH')) exit;

function darsni_get_cours($params = []) {
    global $wpdb;
    $where = ['1=1'];
    $values = [];

    if (!empty($params['matiere'])) {
        $where[] = 'matiere = %s';
        $values[] = $params['matiere'];
    }
    if (!empty($params['niveau'])) {
        $where[] = 'niveau = %s';
        $values[] = $params['niveau'];
    }

    $sql = "SELECT id, matiere, niveau, titre, description, tags, est_premium, duree_min FROM darsni_cours WHERE " . implode(' AND ', $where);
    if (!empty($values)) { $sql = $wpdb->prepare($sql, ...$values); }
    return $wpdb->get_results($sql, ARRAY_A) ?: [];
}

function darsni_get_cours_by_id($id) {
    global $wpdb;
    return $wpdb->get_row($wpdb->prepare("SELECT * FROM darsni_cours WHERE id = %d", $id), ARRAY_A);
}
