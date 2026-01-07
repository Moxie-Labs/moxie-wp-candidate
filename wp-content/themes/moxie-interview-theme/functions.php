<?php
add_action('wp_enqueue_scripts', function () {
  wp_enqueue_style('moxie-interview-theme', get_stylesheet_uri(), [], '0.1.0');
});
