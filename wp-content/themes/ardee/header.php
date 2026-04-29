<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php wp_title('&mdash;', true, 'right'); ?><?php bloginfo('name'); ?></title>



<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400;1,500&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<!-- Swiper CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Swiper/11.0.5/swiper-bundle.min.css">
<link rel="stylesheet" href="<?php bloginfo('template_url')?>/style6.css">
<!-- Tailwind CDN -->



<?php wp_head(); ?>



</head>

<body <?php body_class('bg-white text-ink overflow-x-hidden min-h-screen'); ?>>
<?php wp_body_open(); ?>

<header class="relative left-1/2 -translate-x-1/2 w-[calc(100%-3rem)] max-w-[1320px] z-50
               flex items-center justify-between gap-6
               top-6 max-md:top-3.5 max-md:w-[calc(100%-1.5rem)] max-md:gap-2.5">

  <!-- Logo pill -->
  <a href="<?php echo esc_url(home_url('/')); ?>"
     class="flex items-center bg-white/75 backdrop-blur-xl border border-white/60 rounded-full
            py-2 pr-[18px] pl-2.5 shadow-[0_4px_24px_rgba(13,42,66,0.08)] no-underline
            transition-all duration-300 hover:-translate-y-px hover:shadow-[0_6px_28px_rgba(13,42,66,0.12)]">
    <?php
      $logo = get_theme_mod('ardee_logo');
      if ($logo) :
    ?>
      <img src="<?php echo esc_url($logo); ?>" style="width:140px;" alt="<?php bloginfo('name'); ?>">
    <?php else : ?>
      <img src="<?php bloginfo('template_url');?>/images/1.png" style="width:140px;" alt="<?php bloginfo('name'); ?>">
    <?php endif; ?>
  </a>

  <!-- Desktop Nav Menu -->
  <nav class="nav-menu hidden md:flex gap-1 bg-white/75 backdrop-blur-xl border border-white/60
              rounded-full p-1.5 shadow-[0_4px_24px_rgba(13,42,66,0.08)]">
 

 <a data-section="prospect" onclick="setSection('prospect')"
       class="text-[13px] font-medium text-ink-mid no-underline px-[18px] py-[9px] rounded-full
              transition-all duration-200 cursor-pointer hover:text-ardee hover:bg-ardee/[0.06] tracking-[0.2px]">
      Prospectus
    </a>
    <a data-section="media" onclick="setSection('news')"
       class="text-[13px] font-medium text-ink-mid no-underline px-[18px] py-[9px] rounded-full
              transition-all duration-200 cursor-pointer hover:text-ardee hover:bg-ardee/[0.06] tracking-[0.2px]">
      News
    </a>
    <a data-section="atlas" onclick="openAtlas()"
       class="text-[13px] font-medium text-ink-mid no-underline px-[18px] py-[9px] rounded-full
              transition-all duration-200 cursor-pointer hover:text-ardee hover:bg-ardee/[0.06] tracking-[0.2px]">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
           class="inline-block w-3 h-3 align-[-2px] mr-1">
        <circle cx="12" cy="12" r="3"/><circle cx="12" cy="12" r="9"/>
      </svg>Ardee Atlas
    </a>
    
    

  </nav>

  <!-- CTA Button -->
  <a href="/contact-us"
     class="inline-flex items-center gap-[7px] bg-school-red text-white text-[13px] font-semibold
            px-5 py-[11px] rounded-full no-underline cursor-pointer transition-all duration-300
            shadow-[0_4px_20px_rgba(153,39,35,0.3)] border border-white/15 tracking-[0.2px] whitespace-nowrap
            hover:bg-school-red-soft hover:-translate-y-px hover:shadow-[0_6px_24px_rgba(153,39,35,0.4)]
            max-md:px-4 max-md:py-[9px] max-md:text-xs">
    <?php echo esc_html(get_theme_mod('ardee_cta_label', 'Contact Us')); ?>
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" class="w-3 h-3">
      <path d="M5 12h14M12 5l7 7-7 7"/>
    </svg>
  </a>

</header>