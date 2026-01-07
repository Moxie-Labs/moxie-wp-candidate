<?php
declare(strict_types=1);

if (!defined('ABSPATH')) { exit; }

function moxie_cs_enqueue_assets(): void {
  // Base styles (shared for both paths)
  wp_enqueue_style(
    'moxie-cs-styles',
    plugins_url('../assets/styles.css', __FILE__),
    [],
    MOXIE_CS_PLUGIN_VERSION
  );

  // React path assets (only required if using path="react")
  if (MOXIE_VITE_DEV) {
    wp_enqueue_script('moxie-cs-vite-client', MOXIE_VITE_DEV_SERVER . '/@vite/client', [], null, true);
    wp_enqueue_script('moxie-cs-app', MOXIE_VITE_DEV_SERVER . '/src/main.tsx', [], null, true);
    return;
  }

  // Production build: frontend/dist is copied into plugin assets (manifest.json + assets/)
  $manifest_path = __DIR__ . '/../assets/manifest.json';
  if (!file_exists($manifest_path)) return;

  $manifest = json_decode((string) file_get_contents($manifest_path), true);
  if (!is_array($manifest) || empty($manifest['src/main.tsx']['file'])) return;

  $file = $manifest['src/main.tsx']['file'];
  wp_enqueue_script(
    'moxie-cs-app',
    plugins_url('../assets/' . $file, __FILE__),
    [],
    MOXIE_CS_PLUGIN_VERSION,
    true
  );
}
