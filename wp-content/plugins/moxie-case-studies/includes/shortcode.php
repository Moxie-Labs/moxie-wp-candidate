<?php
declare(strict_types=1);

if (!defined('ABSPATH')) { exit; }

function moxie_cs_register_shortcodes(): void {
  add_shortcode('case_study_grid', 'moxie_cs_shortcode_case_study_grid');
}

function moxie_cs_shortcode_case_study_grid($atts): string {
  $atts = shortcode_atts([
    'limit' => '6',
    'category' => '',
    'path' => 'react', // 'react' or 'classic'
  ], $atts, 'case_study_grid');

  $limit = max(1, min(12, intval($atts['limit'])));
  $category = sanitize_title((string) $atts['category']);
  $path = ($atts['path'] === 'classic') ? 'classic' : 'react';

  if ($path === 'classic') {
    // TODO (Part B Path 2): Render server-side grid using WP_Query.
    // - semantic HTML (ul/li or section/article)
    // - escape output
    // - responsive layout (basic CSS is provided in plugin)
    // - show empty state if no results
    return '<div class="moxie-cs-status">TODO: classic render</div>';
  }

  // Path 1 (React): mount point for React app; JS reads data-* attributes.
  return sprintf(
    '<div class="moxie-cs-root" data-limit="%s" data-category="%s"></div>',
    esc_attr((string)$limit),
    esc_attr($category)
  );
}
