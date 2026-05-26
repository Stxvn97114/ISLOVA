<?php get_header(); ?>

<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
<div class="detail-page">
  <a class="detail-back" href="<?php echo esc_url(get_post_type_archive_link('lumi')); ?>">← Retour à la collection</a>
  
  <div class="detail-hero">
    <?php if (has_post_thumbnail()) { the_post_thumbnail('full'); } ?>
  </div>
  
  <div class="detail-body">
    <h1><?php the_title(); ?></h1>
    <p class="detail-subtitle"><?php echo esc_html(get_post_meta(get_the_ID(), 'lumi_subtitle', true)); ?></p>
    
    <div class="detail-story">
      <?php the_content(); ?>
    </div>
    
    <div class="detail-box box-cultural">
      <h2>Signification culturelle</h2>
      <p><?php echo esc_html(get_post_meta(get_the_ID(), 'signification_culturelle', true)); ?></p>
    </div>
    
    <div class="detail-box box-fun">
      <h2>Le savais-tu ?</h2>
      <p><?php echo esc_html(get_post_meta(get_the_ID(), 'le_savais_tu', true)); ?></p>
    </div>
  </div>
</div>
<?php endwhile; endif; ?>

<?php get_footer(); ?>