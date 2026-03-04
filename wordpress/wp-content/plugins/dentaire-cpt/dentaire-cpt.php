<?php
/**
 * Plugin Name: Dentaire CPT
 * Description: Custom Post Types for Centre Dentaire du Léman (services + team members)
 * Version: 1.0
 * Author: Ruben
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'init', 'dentaire_register_post_types' );

function dentaire_register_post_types() {

    // Dental Service CPT
    register_post_type( 'dental_service', [
        'labels' => [
            'name'               => 'Services dentaires',
            'singular_name'      => 'Service dentaire',
            'add_new'            => 'Ajouter un service',
            'add_new_item'       => 'Ajouter un nouveau service',
            'edit_item'          => 'Modifier le service',
            'view_item'          => 'Voir le service',
            'all_items'          => 'Tous les services',
            'search_items'       => 'Rechercher un service',
            'not_found'          => 'Aucun service trouvé',
        ],
        'public'       => false,
        'show_ui'      => true,
        'show_in_rest' => true,
        'menu_icon'    => 'dashicons-heart',
        'supports'     => [ 'title', 'editor', 'thumbnail', 'custom-fields', 'page-attributes' ],
        'has_archive'  => false,
        'rewrite'      => false,
    ] );

    // Team Member CPT
    register_post_type( 'team_member', [
        'labels' => [
            'name'               => 'Équipe',
            'singular_name'      => 'Membre',
            'add_new'            => 'Ajouter un membre',
            'add_new_item'       => 'Ajouter un nouveau membre',
            'edit_item'          => 'Modifier le membre',
            'view_item'          => 'Voir le membre',
            'all_items'          => 'Toute l\'équipe',
            'search_items'       => 'Rechercher un membre',
            'not_found'          => 'Aucun membre trouvé',
        ],
        'public'       => false,
        'show_ui'      => true,
        'show_in_rest' => true,
        'menu_icon'    => 'dashicons-groups',
        'supports'     => [ 'title', 'editor', 'thumbnail', 'custom-fields', 'page-attributes' ],
        'has_archive'  => false,
        'rewrite'      => false,
    ] );
}
