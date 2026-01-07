<?php get_header(); ?>
<div class="container">
  <h1><?php bloginfo('name'); ?></h1>
  <p>This is a tiny theme used only for the interview exercise.</p>

  <h2>Exercise Demo</h2>
  <p>Shortcode example (React path):</p>
  <div>
    <?php echo do_shortcode('[case_study_grid limit="6" category="" path="react"]'); ?>
  </div>

  <p>Shortcode example (Classic path):</p>
  <div>
    <?php echo do_shortcode('[case_study_grid limit="6" category="" path="classic"]'); ?>
  </div>
</div>
<?php get_footer(); ?>
