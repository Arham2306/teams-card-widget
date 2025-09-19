<?php

/**
 * Plugin Name: Team Cards Widget
 */

if (! defined('ABSPATH')) exit;

function register_team_cards_widget($widgets_manager)
{
  require_once(__DIR__ . '/widget-team-cards.php');
  $widgets_manager->register(new \Team_Cards_Widget());
}
add_action('elementor/widgets/register', 'register_team_cards_widget');

// enqueue CSS & JS
function team_cards_enqueue_assets()
{
  wp_enqueue_style('team-cards-style', plugin_dir_url(__FILE__) . 'team-cards.css');
  wp_enqueue_script('team-cards-script', plugin_dir_url(__FILE__) . 'team-cards.js', [], false, true);
}
add_action('wp_enqueue_scripts', 'team_cards_enqueue_assets');

function enqueue_team_cards_scripts() {
    wp_enqueue_script(
        'gsap',
        'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js',
        [],
        '3.12.2',
        true
    );
    wp_enqueue_script(
        'gsap-scrolltrigger',
        'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js',
        ['gsap'],
        '3.12.2',
        true
    );
    wp_enqueue_script(
        'team-cards-animations',
        plugin_dir_url(__FILE__) . 'team-cards-animations.js',
        ['gsap', 'gsap-scrolltrigger'],
        '1.0',
        true
    );
}
add_action('wp_enqueue_scripts', 'enqueue_team_cards_scripts');

