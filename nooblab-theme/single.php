<?php
/**
 * Single Blog Post Template (SEO Articles)
 */
get_header();
?>
<main style="max-width:860px;margin:0 auto;padding:48px 24px 72px;">
  <?php while ( have_posts() ) : the_post(); ?>
    <article>
      <div class="ab-eyebrow" style="margin-bottom:12px;"><?php echo get_the_date(); ?></div>
      <h1 style="font-size:clamp(28px,3.2vw,44px);font-weight:800;letter-spacing:-0.03em;line-height:1.12;color:#050505;margin-bottom:18px;">
        <?php the_title(); ?>
      </h1>
      <?php if ( has_post_thumbnail() ) : ?>
        <div style="border-radius:18px;overflow:hidden;margin-bottom:26px;max-height:420px;">
          <?php the_post_thumbnail( 'large', array( 'style' => 'width:100%;height:auto;object-fit:cover;' ) ); ?>
        </div>
      <?php endif; ?>
      <div style="font-size:16px;line-height:1.75;color:#222222;">
        <?php the_content(); ?>
      </div>
    </article>
  <?php endwhile; ?>
</main>
<?php get_footer(); ?>
