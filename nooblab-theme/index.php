<?php
/**
 * Blog / Insights Archive Template
 */
get_header();
?>
<main class="about-wrap" style="max-width:1200px;margin:0 auto;padding:48px 24px 72px;">
  <div class="ab-eyebrow">INSIGHTS &amp; BLOG</div>
  <h1 class="ab-h1" style="margin-bottom:28px;">Stories, Experiments &amp; <span class="grn" style="display:inline;">Growth Guides.</span></h1>

  <?php if ( have_posts() ) : ?>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:20px;">
      <?php while ( have_posts() ) : the_post(); ?>
        <article class="p-card">
          <?php if ( has_post_thumbnail() ) : ?>
            <div style="margin-bottom:14px;border-radius:12px;overflow:hidden;height:180px;">
              <?php the_post_thumbnail( 'medium_large', array( 'style' => 'width:100%;height:100%;object-fit:cover;' ) ); ?>
            </div>
          <?php endif; ?>
          <div style="font-size:12px;color:#3f850a;font-weight:700;margin-bottom:6px;"><?php echo get_the_date(); ?></div>
          <h2 style="font-size:20px;font-weight:800;margin-bottom:8px;color:#050505;">
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
          </h2>
          <p style="font-size:13.5px;color:#4b5548;line-height:1.55;margin-bottom:16px;flex:1;">
            <?php echo wp_trim_words( get_the_excerpt(), 22 ); ?>
          </p>
          <a href="<?php the_permalink(); ?>" class="p-btn">Read Article ↗</a>
        </article>
      <?php endwhile; ?>
    </div>
  <?php else : ?>
    <p style="color:#4b5548;">No insights published yet. Add your first post from WP Admin → Posts.</p>
  <?php endif; ?>
</main>
<?php get_footer(); ?>
