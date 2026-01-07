<?php
declare(strict_types=1);

if (!defined('ABSPATH')) { exit; }

function moxie_cs_register_rest_routes(): void {
  // TODO (Part A): Register route GET /moxie/v1/case-studies
  // - args: limit (default 6, max 12), category (optional slug)
  // - permission_callback should allow public reads
  // - callback should return WP_REST_Response
}

function moxie_cs_rest_get_case_studies(WP_REST_Request $request): WP_REST_Response {
  // TODO (Part A): Implement endpoint
  // - sanitize inputs
  // - transient caching for 5 minutes; vary by limit + category
  // - query case_study posts
  // - return array of objects:
  //   id, title, excerpt, permalink, image{src,alt}, categories[]
  // - be careful with missing thumbnails and alt text
  return new WP_REST_Response([], 200);
}

function moxie_cs_build_cache_key(int $limit, string $category): string {
  return 'moxie_cs_v1_' . md5($limit . '|' . $category);
}
