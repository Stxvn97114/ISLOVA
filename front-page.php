<?php get_header(); ?>

<section class="hero">
  <div class="hero-bg"></div>
  <div class="hero-content">
    <h1>Chaque charm raconte<br>une histoire</h1>
    <p>Des charms inspirés de l'âme culturelle de la Guadeloupe. Scannez son QR code, et laissez-le vous conter lui-même son histoire.</p>
    <div class="hero-btns">
      <a class="btn-yellow" href="<?php echo esc_url(get_post_type_archive_link('lumi')); ?>">Découvrir les Lumis</a>
      <span class="btn-ghost" onclick="openQRModal()">Scanner mon charm</span>
    </div>
  </div>
</section>

<section class="story-section">
  <div class="story-grid">
    <div class="story-text">
      <h2>Notre Histoire</h2>
      <p>ISLOVA est née d'une passion profonde pour la Guadeloupe — ses paysages envoûtants, ses traditions ancestrales et son âme créole unique.</p>
      <p>Nos créations s'inspirent des éléments naturels, des légendes et des symboles qui font battre le cœur de l'archipel.</p>
    </div>
    <div class="story-img">
      <img src="https://images.unsplash.com/photo-1598472142296-b9e8f89bd9a5?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=800" alt="Bracelet ISLOVA"/>
    </div>
  </div>
</section>

<section class="featured-section">
  <div class="featured-inner">
    <div class="section-head">
      <h2>Nos Lumis Phares</h2>
      <p>Découvrez quelques-uns de nos charms les plus appréciés</p>
    </div>
    
    <div class="lumis-grid">
      <?php
      $args = array('post_type' => 'lumi', 'posts_per_page' => 3);
      $query = new WP_Query($args);
      if ($query->have_posts()) : while ($query->have_posts()) : $query->the_post();
      ?>
        <div class="lumi-card" onclick="window.location.href='<?php the_permalink(); ?>'">
          <div class="lumi-img">
            <?php if (has_post_thumbnail()) { the_post_thumbnail('medium_large'); } ?>
            <div class="lumi-overlay">
                <h3><?php the_title(); ?></h3>
                <p><?php echo esc_html(get_post_meta(get_the_ID(), 'lumi_subtitle', true)); ?></p>
            </div>
          </div>
          <div class="lumi-footer"><span class="btn-green">Découvrir l'histoire</span></div>
        </div>
      <?php 
      endwhile; wp_reset_postdata(); endif; 
      ?>
    </div>
  </div>
</section>

<?php get_footer(); ?>