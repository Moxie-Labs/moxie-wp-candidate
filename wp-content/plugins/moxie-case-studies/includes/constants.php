<?php
declare(strict_types=1);

if (!defined('ABSPATH')) { exit; }

define('MOXIE_CS_PLUGIN_VERSION', '0.1.0');

/**
 * Toggle for Vite dev server (Path 1 - React).
 * If true, WP will load scripts from MOXIE_VITE_DEV_SERVER.
 */
if (!defined('MOXIE_VITE_DEV')) {
  define('MOXIE_VITE_DEV', false);
}
if (!defined('MOXIE_VITE_DEV_SERVER')) {
  define('MOXIE_VITE_DEV_SERVER', 'http://localhost:5173');
}
