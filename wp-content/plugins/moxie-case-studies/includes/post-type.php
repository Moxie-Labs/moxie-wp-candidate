<?php
declare(strict_types=1);

if (!defined('ABSPATH')) { exit; }

function moxie_cs_register_post_type(): void {
  // TODO (Part A): Register CPT: case_study
  // Requirements:
  // - public
  // - supports: title, editor, thumbnail
  // - has_archive true
  // - show_in_rest true
}

function moxie_cs_register_taxonomy(): void {
  // TODO (Part A): Register taxonomy: case_study_category for case_study
  // Requirements:
  // - public
  // - hierarchical true
  // - show_in_rest true
}
