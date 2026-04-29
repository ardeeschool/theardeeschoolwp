<?php get_header(); ?>

<?php while (have_posts()) : the_post(); ?>

<main class="relative z-[1] pt-[120px] pb-24 max-w-[1320px] mx-auto
             px-10 max-md:px-5 max-md:pt-[96px]">

  <!-- Reading progress bar -->
  <div id="readProgress"></div>

  <!-- ── Back link ── -->
  <a href="<?php echo esc_url(get_post_type_archive_link('post')); ?>"
     class="back-link mb-8 inline-flex items-center gap-2 text-[12px] font-semibold text-ink-mid
            no-underline transition-colors hover:text-ardee">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
         stroke-linecap="round" class="w-3.5 h-3.5">
      <path d="M19 12H5M12 19l-7-7 7-7"/>
    </svg>
    Back to Blog
  </a>

  <!-- ── Post header ── -->
  <div class="max-w-[780px] mb-10">

    <!-- Category + date + read time -->
    <div class="flex items-center gap-3 flex-wrap mb-5">

      <?php
        $categories = get_the_category();
        if ($categories) :
          $cat = $categories[0];
      ?>
      <a href="<?php echo esc_url(get_category_link($cat->term_id)); ?>"
         class="inline-flex items-center gap-1.5 text-[9px] font-bold tracking-[2px] uppercase
                bg-ardee-soft text-ardee rounded-full px-[13px] py-[6px] no-underline
                hover:bg-ardee hover:text-white transition-colors">
        <span class="w-[5px] h-[5px] rounded-full bg-ardee flex-shrink-0"></span>
        <?php echo esc_html($cat->name); ?>
      </a>
      <?php endif; ?>

      <span class="text-[12px] text-ink-light font-medium">
        <?php echo get_the_date('F j, Y'); ?>
      </span>

      <span class="w-1 h-1 rounded-full bg-ink-light/40"></span>

      <span class="text-[12px] text-ink-light font-medium">
        <?php echo esc_html(ardee_reading_time()); ?> min read
      </span>

    </div>

    <!-- Title -->
    <h1 class="font-display text-[52px] max-md:text-[38px] max-sm:text-[30px]
               font-light text-ardee-deep leading-[1.08] tracking-[-1.5px] mb-5">
      <?php the_title(); ?>
    </h1>

    <!-- Excerpt / standfirst -->
    <?php if (has_excerpt()) : ?>
    <p class="text-[17px] font-light leading-[1.75] text-ink-mid max-w-[680px]">
      <?php echo wp_kses_post(get_the_excerpt()); ?>
    </p>
    <?php endif; ?>

  </div>

  <!-- ── Hero image ── -->
  <?php if (has_post_thumbnail()) : ?>
  <div class="post-hero mb-10">
    <?php the_post_thumbnail('full', [
      'alt'   => get_the_title(),
      'class' => 'w-full h-full object-cover',
    ]); ?>
  </div>
  <?php endif; ?>

  <!-- ── Author bar ── -->
  <div class="flex items-center justify-between gap-4 flex-wrap mb-12
              py-5 px-6 bg-white rounded-2xl border border-ardee/[0.08]
              shadow-[0_2px_12px_rgba(13,42,66,0.05)]">

    <div class="flex items-center gap-4">
      <!-- Avatar -->
      <div class="w-11 h-11 rounded-full overflow-hidden bg-ardee-soft border border-ardee/20
                  flex items-center justify-center flex-shrink-0">
        <?php
          $author_id     = get_the_author_meta('ID');
          $author_avatar = get_avatar_url($author_id, ['size' => 88]);
          $author_gravatar_default = "https://www.gravatar.com/avatar/?d=mp";
          if ($author_avatar && $author_avatar !== $author_gravatar_default) :
        ?>
          <img src="<?php echo esc_url($author_avatar); ?>"
               alt="<?php echo esc_attr(get_the_author()); ?>"
               class="w-full h-full object-cover">
        <?php else : ?>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"
               class="w-5 h-5 text-ardee">
            <circle cx="12" cy="8" r="4"/>
            <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/>
          </svg>
        <?php endif; ?>
      </div>

      <div>
        <div class="text-[13px] font-semibold text-ink">
          <?php echo esc_html(get_the_author()); ?>
        </div>
        <div class="text-[11px] text-ink-light font-light">
          <?php echo esc_html(get_the_author_meta('description') ?: get_bloginfo('name') . ' Communications Team'); ?>
        </div>
      </div>
    </div>

    <!-- Share buttons -->
    <div class="flex items-center gap-2.5">
      <span class="text-[11px] font-semibold text-ink-light tracking-[0.5px] uppercase mr-1">Share</span>

      <!-- Copy link -->
      <button class="share-btn" title="Copy link" onclick="copyLink()">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4">
          <path d="M10 13a5 5 0 007.54.54l3-3a5 5 0 00-7.07-7.07l-1.72 1.71"/>
          <path d="M14 11a5 5 0 00-7.54-.54l-3 3a5 5 0 007.07 7.07l1.71-1.71"/>
        </svg>
      </button>

      <!-- X / Twitter -->
      <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode(get_permalink()); ?>&text=<?php echo urlencode(get_the_title()); ?>"
         target="_blank" rel="noopener" class="share-btn" title="Share on X">
        <svg viewBox="0 0 24 24" fill="currentColor" class="w-3.5 h-3.5">
          <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
        </svg>
      </a>

      <!-- LinkedIn -->
      <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo urlencode(get_permalink()); ?>&title=<?php echo urlencode(get_the_title()); ?>"
         target="_blank" rel="noopener" class="share-btn" title="Share on LinkedIn">
        <svg viewBox="0 0 24 24" fill="currentColor" class="w-3.5 h-3.5">
          <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
        </svg>
      </a>

      <!-- WhatsApp -->
      <a href="https://wa.me/?text=<?php echo urlencode(get_the_title() . ' ' . get_permalink()); ?>"
         target="_blank" rel="noopener" class="share-btn" title="Share on WhatsApp">
        <svg viewBox="0 0 24 24" fill="currentColor" class="w-3.5 h-3.5">
          <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
        </svg>
      </a>
    </div>
  </div>

  <!-- ── Two-column layout: article + sidebar ── -->
  <div class="post-layout" style="display:grid;grid-template-columns:1fr 300px;gap:56px;align-items:start;">

    <!-- ── ARTICLE BODY ── -->
    <article id="articleBody">
      <div class="prose-ardee">
        <?php the_content(); ?>
      </div>

      <!-- ── Post Tags ── -->
      <?php
        $tags = get_the_tags();
        if ($tags) :
      ?>
      <div class="flex items-center gap-2 flex-wrap mt-10 pt-8 border-t border-ardee/[0.08]">
        <span class="text-[11px] font-semibold text-ink-light uppercase tracking-[1px] mr-1">Tags</span>
        <?php foreach ($tags as $tag) : ?>
          <a href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>"
             class="post-tag no-underline hover:bg-ardee hover:text-white transition-colors">
            <?php echo esc_html($tag->name); ?>
          </a>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>

    </article>

    <!-- ── SIDEBAR ── -->
    <aside class="sidebar sidebar-col" aria-label="Article sidebar">

      <!-- Related posts -->
      <?php
        $related = ardee_get_related_posts(get_the_ID(), 3);
        if ($related->have_posts()) :
      ?>
      <div class="bg-white rounded-2xl border border-ardee/[0.08] p-5
                  shadow-[0_2px_12px_rgba(13,42,66,0.05)]">
        <div class="text-[10px] font-bold tracking-[2px] uppercase text-ink-light mb-4">Related Posts</div>
        <div class="space-y-3">
          <?php while ($related->have_posts()) : $related->the_post(); ?>
          <a href="<?php the_permalink(); ?>"
             class="related-card no-underline block">
            <?php if (has_post_thumbnail()) : ?>
              <?php the_post_thumbnail('thumbnail', [
                'class' => 'w-[72px] h-[52px] object-cover rounded-[8px] flex-shrink-0',
              ]); ?>
            <?php else : ?>
              <div class="w-[72px] h-[52px] rounded-[8px] bg-ardee-soft flex-shrink-0"></div>
            <?php endif; ?>
            <div>
              <?php $rel_cats = get_the_category(); ?>
              <?php if ($rel_cats) : ?>
                <div class="text-[9px] font-bold tracking-[1.5px] uppercase text-ardee mb-1">
                  <?php echo esc_html($rel_cats[0]->name); ?>
                </div>
              <?php endif; ?>
              <div class="font-display text-[14px] font-normal text-ardee-deep leading-[1.25]">
                <?php the_title(); ?>
              </div>
              <div class="text-[10px] text-ink-light mt-1">
                <?php echo get_the_date('M j'); ?> &middot; <?php echo esc_html(ardee_reading_time()); ?> min
              </div>
            </div>
          </a>
          <?php endwhile; wp_reset_postdata(); ?>
        </div>
      </div>
      <?php endif; ?>

    </aside>
  </div>

  <!-- ── More posts ── -->
  <?php
    $more_posts = new WP_Query([
      'posts_per_page'      => 3,
      'post__not_in'        => [get_the_ID()],
      'orderby'             => 'date',
      'order'               => 'DESC',
      'ignore_sticky_posts' => 1,
    ]);
    if ($more_posts->have_posts()) :
  ?>
  <div class="mt-16">
    <div class="flex items-center gap-3 mb-8">
      <span class="text-[10px] font-bold tracking-[2.5px] uppercase text-ink-light">More from the blog</span>
      <div class="flex-1 h-px bg-gradient-to-r from-ardee/15 to-transparent"></div>
    </div>

    <div class="grid grid-cols-3 max-md:grid-cols-2 max-sm:grid-cols-1 gap-6">
      <?php while ($more_posts->have_posts()) : $more_posts->the_post(); ?>
      <?php $mp_cats = get_the_category(); ?>
      <article class="bg-white rounded-[18px] overflow-hidden border border-ardee/[0.08] cursor-pointer
                      transition-all duration-300 hover:-translate-y-1.5 hover:shadow-[0_16px_40px_rgba(13,42,66,0.10)]">
        <a href="<?php the_permalink(); ?>" class="no-underline block">
          <div class="relative overflow-hidden" style="aspect-ratio:16/10;">
            <?php if (has_post_thumbnail()) : ?>
              <?php the_post_thumbnail('medium_large', [
                'class' => 'w-full h-full object-cover transition-transform duration-500 hover:scale-[1.04]',
              ]); ?>
            <?php else : ?>
              <div class="w-full h-full bg-ardee-soft"></div>
            <?php endif; ?>
            <?php if ($mp_cats) : ?>
            <span class="absolute top-3 left-3 text-[9px] font-bold tracking-[1.5px] uppercase
                         bg-white/90 backdrop-blur-sm text-ardee rounded-full px-3 py-1.5
                         flex items-center gap-1.5">
              <span class="w-[5px] h-[5px] rounded-full bg-ardee flex-shrink-0"></span>
              <?php echo esc_html($mp_cats[0]->name); ?>
            </span>
            <?php endif; ?>
          </div>
          <div class="p-5">
            <h3 class="font-display text-[20px] font-normal text-ardee-deep leading-[1.2] tracking-[-0.2px] mb-2">
              <?php the_title(); ?>
            </h3>
            <p class="text-[12px] text-ink-mid font-light leading-[1.7] mb-4">
              <?php echo wp_trim_words(get_the_excerpt(), 18, '…'); ?>
            </p>
            <div class="flex items-center justify-between text-[11px] text-ink-light
                        pt-3 border-t border-ardee/[0.07]">
              <span><?php echo get_the_date('M j, Y'); ?> &middot; <?php echo esc_html(ardee_reading_time()); ?> min</span>
              <span class="text-ardee font-semibold">Read &rarr;</span>
            </div>
          </div>
        </a>
      </article>
      <?php endwhile; wp_reset_postdata(); ?>
    </div>
  </div>
  <?php endif; ?>

  <!-- ── Back to blog ── -->
  <div class="flex justify-center mt-14">
    <a href="<?php echo esc_url(get_post_type_archive_link('post')); ?>"
       class="inline-flex items-center gap-2.5 bg-ardee-deep text-white text-[13px] font-semibold
              px-7 py-[13px] rounded-full no-underline cursor-pointer transition-all duration-300
              shadow-[0_8px_28px_rgba(13,42,66,0.25)] border border-white/10
              hover:-translate-y-0.5 hover:shadow-[0_12px_36px_rgba(13,42,66,0.32)]">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
           stroke-linecap="round" class="w-3.5 h-3.5">
        <path d="M19 12H5M12 19l-7-7 7-7"/>
      </svg>
      All blog posts
    </a>
  </div>

</main>

<script>
/* ── Reading progress ── */
window.addEventListener('scroll', () => {
  const scrollTop = window.scrollY;
  const docH = Math.max(document.body.scrollHeight, document.documentElement.scrollHeight) - window.innerHeight;
  document.getElementById('readProgress').style.width = (docH > 0 ? (scrollTop / docH) * 100 : 0) + '%';
});

/* ── Copy link ── */
function copyLink() {
  navigator.clipboard.writeText(window.location.href).then(() => {
    const btn = document.querySelector('[title="Copy link"]');
    if (!btn) return;
    btn.style.background = '#194264';
    btn.style.color = 'white';
    setTimeout(() => { btn.style.background = ''; btn.style.color = ''; }, 1500);
  });
}
</script>

<?php endwhile; ?>

<?php get_footer(); ?>