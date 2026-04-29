<?php /* Template Name: All blogs */

get_header();?>


<style>

.blog-card {
  display: flex; flex-direction: column;
  background: white;
  border-radius: 18px;
  overflow: hidden;
  border: 1px solid rgba(25,66,100,0.08);
  transition: transform .35s cubic-bezier(.2,.9,.3,1),
              box-shadow .35s cubic-bezier(.2,.9,.3,1),
              border-color .35s;
  cursor: pointer;
}
.blog-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 24px 56px rgba(13,42,66,0.13);
  border-color: rgba(25,66,100,0.16);
}
.blog-card:hover .blog-img { transform: scale(1.04); }

/* ── Card image ── */
.blog-img-wrap {
  position: relative; overflow: hidden;
  aspect-ratio: 16/10; flex-shrink: 0;
}
.blog-img {
  width: 100%; height: 100%; object-fit: cover;
  transition: transform .55s cubic-bezier(.2,.9,.3,1);
  display: block;
}
.blog-img-wrap::after {
  content: '';
  position: absolute; inset: 0;
  background: linear-gradient(180deg, transparent 50%, rgba(13,42,66,0.28) 100%);
  pointer-events: none;
}

/* ── Category badge ── */
.cat-badge {
  display: inline-flex; align-items: center; gap: 5px;
  font-size: 9px; font-weight: 700; letter-spacing: 1.8px;
  text-transform: uppercase; padding: 5px 11px;
  border-radius: 99px;
}

/* ── Divider rule ── */
.section-rule {
  display: flex; align-items: center; gap: 14px;
}
.section-rule::after {
  content: ''; flex: 1; height: 1px;
  background: linear-gradient(90deg, rgba(25,66,100,0.15) 0%, transparent 100%);
}

/* ── Featured card (first post — spans 2 cols) ── */
.featured-card {
  display: grid; grid-template-columns: 1.1fr 1fr;
  background: white;
  border-radius: 22px; overflow: hidden;
  border: 1px solid rgba(25,66,100,0.10);
  transition: transform .35s cubic-bezier(.2,.9,.3,1),
              box-shadow .35s cubic-bezier(.2,.9,.3,1);
  cursor: pointer; margin-bottom: 48px;
}
.featured-card:hover { transform: translateY(-5px); box-shadow: 0 28px 64px rgba(13,42,66,0.13); }
.featured-card:hover .feat-img { transform: scale(1.03); }
.feat-img-wrap { position: relative; overflow: hidden; min-height: 380px; }
.feat-img { width: 100%; height: 100%; object-fit: cover;
  transition: transform .55s cubic-bezier(.2,.9,.3,1); display: block; }
.feat-img-wrap::after {
  content: ''; position: absolute; inset: 0;
  background: linear-gradient(180deg, transparent 40%, rgba(13,42,66,0.35) 100%);
  pointer-events: none;
}
@media (max-width: 768px) {
  .featured-card { grid-template-columns: 1fr; }
  .feat-img-wrap { min-height: 260px; }
}

/* ── Read more link ── */
.read-more {
  display: inline-flex; align-items: center; gap-6px;
  font-size: 12px; font-weight: 600; color: #194264;
  text-decoration: none; letter-spacing: 0.3px;
  transition: gap .2s, color .2s;
}
.read-more:hover { color: #992723; }
.read-more .arrow {
  display: inline-flex;
  transition: transform .2s cubic-bezier(.2,.9,.3,1);
}
.read-more:hover .arrow { transform: translateX(4px); }

/* ── Pagination btn ── */
.pg-btn {
  display: inline-flex; align-items: center; justify-content: center;
  width: 38px; height: 38px; border-radius: 10px;
  border: 1px solid rgba(25,66,100,0.15);
  font-size: 13px; font-weight: 500; color: #5a5a5a;
  background: white; cursor: pointer;
  transition: all .2s;
}
.pg-btn:hover, .pg-btn.active {
  background: #194264; color: white; border-color: #194264;
}

/* ── Tag filter ── */
.tag-pill {
  display: inline-flex; align-items: center;
  padding: 7px 16px; border-radius: 99px;
  font-size: 12px; font-weight: 500; cursor: pointer;
  border: 1px solid rgba(25,66,100,0.14);
  background: white; color: #5a5a5a;
  transition: all .2s; white-space: nowrap;
}
.tag-pill:hover, .tag-pill.active {
  background: #194264; color: white; border-color: #194264;
}

/* ── Mobile grid ── */
@media (max-width: 640px) {
  .blog-grid { grid-template-columns: 1fr !important; }
}
@media (min-width: 641px) and (max-width: 1024px) {
  .blog-grid { grid-template-columns: repeat(2, 1fr) !important; }
}

/* ── Skeleton shimmer ── */
@keyframes shimmer {
  from { background-position: -600px 0; }
  to   { background-position:  600px 0; }
}

</style>


<main class="relative z-[1] pt-[120px] px-10 pb-24 max-w-[1320px] mx-auto
             max-md:px-5 max-md:pt-[96px] max-md:pb-16">

  <!-- ── Page heading ── -->
  <div class="mb-12 max-md:mb-8">
    <div class="flex items-center gap-2 text-[10px] font-bold tracking-[2.5px] uppercase text-school-red mb-3">
      <span class="w-[18px] h-px bg-school-red flex-shrink-0"></span>
      From The Ardee Schools
    </div>
    <div class="flex items-end justify-between gap-6 flex-wrap">
      <h1 class="font-display text-[56px] font-light text-ardee-deep leading-[1.0] tracking-[-1.5px]
                 max-md:text-[40px] max-sm:text-[34px]">
        Stories &amp; <em class="italic text-ink-mid">Insights</em>
      </h1>
      <p class="text-[14px] text-ink-mid font-light leading-[1.7] max-w-[380px] mb-1">
        News, pedagogy, campus life, and ideas from across the Ardee Schools network.
      </p>
    </div>
  </div>

  <?php
    // Fetch ALL posts at once — featured (1) + rest
    $all_posts = new WP_Query([
      'posts_per_page'      => -1,
      'orderby'             => 'date',
      'order'               => 'DESC',
      'ignore_sticky_posts' => 0,  // respect sticky posts as featured
    ]);

    $post_index = 0;
  ?>

  <?php if ($all_posts->have_posts()) : ?>

  <!-- ════════════════════════════════
       FEATURED POST — first/sticky post
  ═══════════════════════════════════ -->
  <?php
    $all_posts->the_post();
    $post_index++;
    $feat_cats = get_the_category();
    $feat_cat_name  = $feat_cats ? $feat_cats[0]->name : 'News';
    $feat_cat_color = ardee_cat_color($feat_cats ? $feat_cats[0]->slug : '');
  ?>

  <article class="featured-card mb-14">
    <!-- Image left -->
    <a href="<?php the_permalink(); ?>" class="feat-img-wrap no-underline block">
      <?php if (has_post_thumbnail()) : ?>
        <?php the_post_thumbnail('ardee-hero', ['class' => 'feat-img']); ?>
      <?php else : ?>
        <div class="feat-img bg-ardee-deep w-full h-full"></div>
      <?php endif; ?>
      <!-- FEATURED badge -->
      <div class="absolute top-5 left-5 z-10 flex items-center gap-1.5
                  bg-school-red/90 backdrop-blur-md border border-white/20
                  rounded-full px-3 py-1.5">
        <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse flex-shrink-0"></span>
        <span class="text-[9px] font-bold tracking-[2px] uppercase text-white">Featured</span>
      </div>
    </a>

    <!-- Content right -->
    <div class="flex flex-col justify-between p-10 max-md:p-7 max-sm:p-6">
      <div>
        <?php if ($feat_cats) : ?>
        <a href="<?php echo esc_url(get_category_link($feat_cats[0]->term_id)); ?>"
           class="cat-badge mb-5 inline-flex w-fit no-underline"
           style="background:<?php echo esc_attr($feat_cat_color['bg']); ?>;color:<?php echo esc_attr($feat_cat_color['text']); ?>">
          <span class="w-[5px] h-[5px] rounded-full flex-shrink-0"
                style="background:<?php echo esc_attr($feat_cat_color['dot']); ?>"></span>
          <?php echo esc_html($feat_cat_name); ?>
        </a>
        <?php endif; ?>

        <h2 class="font-display text-[36px] font-light text-ardee-deep leading-[1.1]
                   tracking-[-0.8px] mb-4 max-md:text-[28px]">
          <?php the_title(); ?>
        </h2>

        <p class="text-[14px] text-ink-mid font-light leading-[1.8] mb-6">
          <?php echo wp_trim_words(get_the_excerpt(), 30, '…'); ?>
        </p>
      </div>

      <div class="flex items-center justify-between gap-4 flex-wrap">
        <!-- Author + date -->
        <div class="flex items-center gap-3">
          <div class="w-8 h-8 rounded-full bg-ardee-soft flex items-center justify-center flex-shrink-0 overflow-hidden">
            <?php
              $author_avatar = get_avatar_url(get_the_author_meta('ID'), ['size' => 64]);
            ?>
            <?php if ($author_avatar) : ?>
              <img src="<?php echo esc_url($author_avatar); ?>" alt="" class="w-full h-full object-cover">
            <?php else : ?>
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="w-4 h-4 text-ardee">
                <circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/>
              </svg>
            <?php endif; ?>
          </div>
          <div>
            <div class="text-[12px] font-semibold text-ink"><?php the_author(); ?></div>
            <div class="text-[11px] text-ink-light">
              <?php echo get_the_date('F j, Y'); ?>
              &middot; <?php echo esc_html(ardee_reading_time()); ?> min read
            </div>
          </div>
        </div>

        <!-- Read more -->
        <a class="read-more" href="<?php the_permalink(); ?>">
          Read full story
          <span class="arrow ml-1.5">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                 stroke-linecap="round" class="w-3.5 h-3.5">
              <path d="M5 12h14M12 5l7 7-7 7"/>
            </svg>
          </span>
        </a>
      </div>
    </div>
  </article>


  <!-- ════════════════════════════════
       REMAINING POSTS — 3-col grid
  ═══════════════════════════════════ -->
  <?php if ($all_posts->have_posts()) : ?>

  <div class="flex items-center gap-3 mb-8 section-rule">
    <span class="text-[10px] font-bold tracking-[2.5px] uppercase text-ink-light flex-shrink-0">Latest Posts</span>
  </div>

  <div class="blog-grid grid grid-cols-3 gap-7 mb-14 max-lg:grid-cols-2 max-sm:grid-cols-1"
       id="blogGrid">

    <?php while ($all_posts->have_posts()) : $all_posts->the_post(); ?>
    <?php
      $card_cats      = get_the_category();
      $card_cat_name  = $card_cats ? $card_cats[0]->name : '';
      $card_cat_color = ardee_cat_color($card_cats ? $card_cats[0]->slug : '');
      $card_tags_str  = implode(' ', wp_list_pluck((array) get_the_tags(), 'slug'));
    ?>

    <article class="blog-card" data-tags="<?php echo esc_attr($card_tags_str); ?>">
      <a href="<?php the_permalink(); ?>" class="no-underline block flex flex-col h-full">

        <div class="blog-img-wrap">
          <?php if (has_post_thumbnail()) : ?>
            <?php the_post_thumbnail('ardee-card', ['class' => 'blog-img']); ?>
          <?php else : ?>
            <div class="blog-img bg-ardee-deep"></div>
          <?php endif; ?>

          <?php if ($card_cats) : ?>
          <span class="cat-badge absolute top-3.5 left-3.5 z-10 bg-white/90 backdrop-blur-sm"
                style="color:<?php echo esc_attr($card_cat_color['text']); ?>">
            <span class="w-[5px] h-[5px] rounded-full flex-shrink-0"
                  style="background:<?php echo esc_attr($card_cat_color['dot']); ?>"></span>
            <?php echo esc_html($card_cat_name); ?>
          </span>
          <?php endif; ?>
        </div>

        <div class="flex flex-col flex-1 p-6">
          <h3 class="font-display text-[22px] font-normal text-ardee-deep leading-[1.2]
                     tracking-[-0.3px] mb-3">
            <?php the_title(); ?>
          </h3>
          <p class="text-[13px] text-ink-mid font-light leading-[1.75] mb-5 flex-1">
            <?php echo wp_trim_words(get_the_excerpt(), 20, '…'); ?>
          </p>
          <div class="flex items-center justify-between pt-4 border-t border-ardee/[0.07]">
            <span class="text-[11px] text-ink-light">
              <?php echo get_the_date('M j, Y'); ?>
              &middot; <?php echo esc_html(ardee_reading_time()); ?> min
            </span>
            <span class="read-more">
              Read
              <span class="arrow ml-1">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                     stroke-linecap="round" class="w-3 h-3 inline">
                  <path d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
              </span>
            </span>
          </div>
        </div>

      </a>
    </article>

    <?php endwhile; ?>
  </div>

  <?php endif; // remaining posts ?>
  <?php endif; // have_posts ?>

  <?php wp_reset_postdata(); ?>


  <!-- ── Pagination ── -->
  <!--div class="flex items-center justify-between gap-4 flex-wrap">
    <span class="text-[13px] text-ink-light">Showing <strong class="text-ink">9</strong> of <strong class="text-ink">24</strong> posts</span>
    <div class="flex items-center gap-2">
      <button class="pg-btn" aria-label="Previous">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" class="w-3.5 h-3.5">
          <path d="M15 18l-6-6 6-6"/>
        </svg>
      </button>
      <button class="pg-btn active">1</button>
      <button class="pg-btn">2</button>
      <button class="pg-btn">3</button>
      <span class="text-ink-light text-sm px-1">…</span>
      <button class="pg-btn">8</button>
      <button class="pg-btn" aria-label="Next">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" class="w-3.5 h-3.5">
          <path d="M9 18l6-6-6-6"/>
        </svg>
      </button>
    </div>
  </div-->

</main>

<script>
/* ── Tag filter ── */
function filterTag(btn, tag) {
  document.querySelectorAll('.tag-pill').forEach(p => p.classList.remove('active'));
  btn.classList.add('active');

  const cards = document.querySelectorAll('#blogGrid .blog-card');
  cards.forEach(card => {
    const tags = card.dataset.tags || 'all';
    const show = tag === 'all' || tags.includes(tag);
    card.style.transition = 'opacity .3s, transform .3s';
    if (show) {
      card.style.opacity = '1';
      card.style.transform = '';
      card.style.pointerEvents = '';
    } else {
      card.style.opacity = '0.25';
      card.style.transform = 'scale(0.97)';
      card.style.pointerEvents = 'none';
    }
  });
}

/* ── Open post (placeholder) ── */
function openPost(slug) {
  // In production: window.location.href = `/blog/${slug}`;
  console.log('Navigate to:', slug);
}

/* ── Pagination btns ── */
document.querySelectorAll('.pg-btn[aria-label]').forEach(btn => {
  btn.addEventListener('click', () => {
    console.log(btn.getAttribute('aria-label'), 'page');
  });
});
document.querySelectorAll('.pg-btn:not([aria-label])').forEach(btn => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('.pg-btn:not([aria-label])').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
  });
});
</script>

<?php get_footer();?>