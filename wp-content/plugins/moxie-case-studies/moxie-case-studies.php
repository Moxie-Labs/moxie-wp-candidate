<?php
/**
 * Plugin Name: Moxie Case Studies (Interview Exercise)
 * Description: Interview exercise plugin scaffold. Implements a Case Study CPT and REST endpoint.
 * Version: 0.1.0
 * Author: Moxie Labs
 */

declare(strict_types=1);

if (!defined('ABSPATH')) { exit; }

require_once __DIR__ . '/includes/constants.php';
require_once __DIR__ . '/includes/post-type.php';
require_once __DIR__ . '/includes/rest.php';
require_once __DIR__ . '/includes/shortcode.php';
require_once __DIR__ . '/includes/assets.php';

add_action('init', 'moxie_cs_register_post_type');
add_action('init', 'moxie_cs_register_taxonomy');
add_action('rest_api_init', 'moxie_cs_register_rest_routes');
add_action('init', 'moxie_cs_register_shortcodes');
add_action('wp_enqueue_scripts', 'moxie_cs_enqueue_assets');
