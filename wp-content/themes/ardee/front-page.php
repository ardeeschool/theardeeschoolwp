<?php

get_header();

?>



<main class="relative z-[1] pt-[108px] px-10 pb-20 max-w-[1320px] mx-auto
             max-md:px-5 max-md:pt-[88px] max-md:pb-16">

  <!-- ──────────────────────────────────────
       HERO — Swiper Fade Slider
  ────────────────────────────────────────── -->
  <section id="heroEl" class="hero-section relative rounded-3xl overflow-hidden mb-16 bg-ardee-deep
                               shadow-[0_24px_60px_rgba(13,42,66,0.15)]
                               max-md:mb-10 max-md:rounded-[18px]">
    <div class="swiper hero-swiper h-full">
      <div class="swiper-wrapper">

        <!-- SLIDE 1: BE THE CHANGE (index 0) -->
        <div class="swiper-slide h-full" data-slide="home">
          <div class="hero-img-fade absolute inset-0 bg-white overflow-hidden">
            <!-- Replace with: <img src="./photos/hero-home.jpg" alt="The Ardee School" class="absolute inset-0 w-full h-full object-cover"> -->
            <!-- Stripe accent -->
            <div class="absolute left-0 inset-y-0 w-[3px] flex flex-col z-[3]">
              <div class="flex-1 bg-white/[0.18]"></div>
              <div class="flex-1 bg-school-red"></div>
              <div class="flex-1 bg-white/[0.32]"></div>
            </div>
            
          </div>
          <!-- Hero content -->
          <div class="absolute top-32 z-[4]  left-[50%] -translate-x-1/2 text-white w-full text-center
                      max-md:bottom-8 max-md:left-7 max-md:right-7
                      max-sm:bottom-6 max-sm:left-5 max-sm:right-5">
            

            <!--div class="anim-badge inline-flex items-center gap-2 px-5 py-[7px] rounded-full mb-8 text-[10px] font-semibold tracking-[2.5px] uppercase border border-black/[.13] bg-white/[.65] backdrop-blur-[14px] text-black/[.52]">
      <span class="anim-dot w-[5px] h-[5px] rounded-full shrink-0 bg-[#992723]"></span>
      Choose the Ardee closest to your home.
    </div-->
    <div class="flex justify-center">
    <img src="<?php bloginfo('template_url');?>/images/1.png" alt="Ardee School" class="w-auto object-contain 
    transition-transform duration-[350ms] ease-in-out hover:scale-[1.03]" style="height:clamp(60px,8vw,80px); filter:drop-shadow(0 2px 16px rgba(0,0,0,.12));" onerror="this.style.display='none'">
    </div>
            <h1 class="font-display font-light text-white mb-[18px] flex flex-wrap items-baseline
                       leading-[0.95] tracking-[-3px] text-[clamp(64px,8vw,128px)]
                       max-sm:text-[48px] max-sm:tracking-[-1.5px] justify-center mt-4">
              <span class="anim-be italic text-[#992723] font-normal mr-[0.12em] ">Be</span>
              <span class="anim-the mr-[0.12em] text-[#0f2540]">The</span>
              <span class="anim-chg text-[#0f2540]">Change</span>
            </h1>
            <p class="text-[15px] font-light leading-[1.65] text-[#0f2540] max-w-[540px] m-auto">
              Five campuses across India. One philosophy. From pure Montessori to Cambridge A Levels &mdash; education designed to develop confident, conscientious citizen-leaders.
            </p>
          </div>
        </div><!-- /slide 1 -->

        <!-- SLIDE 2: NEWS (index 1) -->
        <div class="swiper-slide h-full" data-slide="news">
          <div class="hero-img-fade absolute inset-0 bg-[#0a1f31] overflow-hidden">
            <!-- Replace with: <img src="./photos/hero-news.jpg" alt="What's New" class="absolute inset-0 w-full h-full object-cover"> -->
            <div class="absolute left-0 inset-y-0 w-[3px] flex flex-col z-[3]">
              <div class="flex-1 bg-white/[0.18]"></div>
              <div class="flex-1 bg-school-red"></div>
              <div class="flex-1 bg-white/[0.32]"></div>
            </div>
           
          </div>
          <div class="absolute bottom-12 left-12 right-12 z-[4] max-w-[680px] text-white
                      max-md:bottom-8 max-md:left-7 max-md:right-7
                      max-sm:bottom-6 max-sm:left-5 max-sm:right-5">
            <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md border border-white/20
                        rounded-full px-[14px] py-[7px] text-[10px] font-bold tracking-[2px] uppercase
                        text-white/85 mb-[18px]">
              <span class="w-1.5 h-1.5 rounded-full bg-school-red flex-shrink-0"></span>
              What's New &middot; April 2026
            </div>
            <h1 class="font-display font-light text-white mb-[14px] leading-[1.05] tracking-[-1.5px]
                       text-[clamp(38px,5vw,64px)] max-sm:text-[32px]">
         

              The 25th Batch Ardee Montessori Teacher Training – <em class="italic text-white/70">Selection Reception</em>
            </h1>
            <p class="text-[15px] font-light leading-[1.65] text-white/78 max-w-[540px] mb-[22px]">
              It was successfully hosted, marking an inspiring beginning for a new group of aspiring educators. The event reflected the enthusiasm and commitment of individuals stepping into their Montessori journey,
            </p>
            <div class="flex gap-2.5 flex-wrap items-center">
              <a class="inline-flex items-center gap-2 bg-white/[0.14] backdrop-blur-xl border border-white/[0.22]
                             text-white text-[13px] font-semibold px-[22px] py-3 rounded-full cursor-pointer
                             transition-all duration-200 hover:bg-white/[0.22] hover:-translate-y-px
                             shadow-[0_4px_16px_rgba(0,0,0,0.18)] font-sans" href="/the-25th-batch-ardee-montessori-teacher-training.html">
                Read the Story
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" class="w-3 h-3">
                  <path d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
            </a>
              <a class="inline-flex items-center gap-2 bg-white/[0.14] backdrop-blur-xl border border-white/[0.22]
                             text-white text-[13px] font-semibold px-[22px] py-3 rounded-full cursor-pointer
                             transition-all duration-200 hover:bg-white/[0.22] hover:-translate-y-px
                             shadow-[0_4px_16px_rgba(0,0,0,0.18)] font-sans" href="/blog">
                All News
            </a>
            </div>
          </div>
        </div><!-- /slide 2 -->

        <!-- SLIDE 3: PROSPECTUS (index 2) -->
        <div class="swiper-slide h-full" data-slide="prospect">
          <div class="hero-img-fade absolute inset-0 bg-ardee overflow-hidden">
            <!-- Replace with: <img src="./photos/hero-prospect.jpg" alt="Prospectus 2026-27" class="absolute inset-0 w-full h-full object-cover"> -->
            <div class="absolute left-0 inset-y-0 w-[3px] flex flex-col z-[3]">
              <div class="flex-1 bg-white/[0.18]"></div>
              <div class="flex-1 bg-school-red"></div>
              <div class="flex-1 bg-white/[0.32]"></div>
            </div>
            
          </div>
          <div class="absolute bottom-12 left-12 right-12 z-[4] max-w-[680px] text-white
                      max-md:bottom-8 max-md:left-7 max-md:right-7
                      max-sm:bottom-6 max-sm:left-5 max-sm:right-5">
            <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md border border-white/20
                        rounded-full px-[14px] py-[7px] text-[10px] font-bold tracking-[2px] uppercase
                        text-white/85 mb-[18px]">
              <span class="w-1.5 h-1.5 rounded-full bg-school-red flex-shrink-0"></span>
              Prospectus &middot; 2026&ndash;27
            </div>
            <h1 class="font-display font-light text-white mb-[14px] leading-[1.05] tracking-[-1.5px]
                       text-[clamp(38px,5vw,64px)] max-sm:text-[32px]">
              Everything you need,<br>in <em class="italic text-white/70">one place</em>.
            </h1>
            <p class="text-[15px] font-light leading-[1.65] text-white/78 max-w-[540px] mb-[22px]">
              Curriculum, campuses, fee structure, admissions process, university outcomes &mdash; download the 2026&ndash;27 prospectus or browse online.
            </p>
            <div class="flex gap-2.5 flex-wrap items-center">
              <a href="https://theardeeschool0-my.sharepoint.com/personal/graphicsdesigner_theardeegroup_com/_layouts/15/onedrive.aspx?id=%2Fpersonal%2Fgraphicsdesigner%5Ftheardeegroup%5Fcom%2FDocuments%2FProspectus%20AMH%20%26%20TAS%2FProspectus%202024%2D2025%28delhi%20%26%20goa%292%20%282%29%2Epdf&parent=%2Fpersonal%2Fgraphicsdesigner%5Ftheardeegroup%5Fcom%2FDocuments%2FProspectus%20AMH%20%26%20TAS&ga=1" class="inline-flex items-center gap-2 bg-school-red border border-white/15
                                text-white text-[13px] font-semibold px-[22px] py-3 rounded-full no-underline
                                cursor-pointer transition-all duration-200 hover:bg-school-red-soft hover:-translate-y-px
                                shadow-[0_4px_20px_rgba(153,39,35,0.4)]" target="_blank">
                Download K-12 Schools
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" class="w-3 h-3">
                  <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M7 10l5 5 5-5M12 15V3"/>
                </svg>
              </a>
              <a href="https://theardeeschool0-my.sharepoint.com/:b:/g/personal/graphicsdesigner_theardeegroup_com/IQAkDl2HaEr0SrIYs0K6_QFJAdBau0KAH8W_GcziFE-xVDE?e=TdnOu5" class="inline-flex items-center gap-2 bg-white/[0.14] backdrop-blur-xl border border-white/[0.22]
                                text-white text-[13px] font-semibold px-[22px] py-3 rounded-full no-underline
                                cursor-pointer transition-all duration-200 hover:bg-white/[0.22] hover:-translate-y-px
                                shadow-[0_4px_16px_rgba(0,0,0,0.18)]" target="_blank">
                Download Montessori School
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" class="w-3 h-3">
                  <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M7 10l5 5 5-5M12 15V3"/>
                </svg>
              </a>
            </div>
          </div>
        </div><!-- /slide 3 -->

      </div><!-- /swiper-wrapper -->

      <!-- Hero Prev/Next arrows (custom) -->
      <button id="heroPrev" aria-label="Previous slide"
              class="hero-arrow-btn absolute left-6 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full
                     bg-white backdrop-blur-md border border-[#992723]/[0.22]
                     flex items-center justify-center text-[#992723] opacity-0"
              style="z-index:10">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" class="w-[18px] h-[18px]">
          <path d="M15 18l-6-6 6-6"/>
        </svg>
      </button>
      <button id="heroNext" aria-label="Next slide"
              class="hero-arrow-btn absolute right-6 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full
                     bg-white backdrop-blur-md border border-[#992723]/[0.22]
                     flex items-center justify-center text-[#992723] opacity-0"
              style="z-index:10">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" class="w-[18px] h-[18px]">
          <path d="M9 18l6-6-6-6"/>
        </svg>
      </button>

      <!-- Swiper Pagination -->
      <div class="swiper-pagination" style="z-index:10;"></div>
    </div><!-- /hero-swiper -->
  </section><!-- /hero-section -->


  <!-- ──────────────────────────────────────
       ROW 1 — K-12 Schools
  ────────────────────────────────────────── -->
  <section class="mb-14 relative" data-row="k12">
    <!-- Row Header -->
    <div class="flex items-end justify-between mb-5 gap-4 max-sm:flex-col max-sm:items-start max-sm:gap-2">
      <div class="flex flex-col gap-1.5">
        <div class="flex items-center gap-2 text-[10px] font-bold tracking-[2.5px] uppercase text-school-red">
          <span class="w-[18px] h-px bg-school-red flex-shrink-0"></span>
          Cambridge IGCSE &middot; A Level
        </div>
        <div class="font-display text-[32px] font-normal text-ardee leading-[1.1] tracking-[-0.5px]">
          K&ndash;12 <em class="italic text-ink-mid">Schools</em>
        </div>
      </div>
      <div class="text-xs text-ink-light font-medium tracking-[0.3px] whitespace-nowrap">
        <strong class="text-ardee font-semibold">2 campuses</strong> &middot; Pre-Primary to Year 12
      </div>
    </div>
    <!-- Card Row -->
    <div class="poster-row">

        <!-- NFC -->
          <button class="poster-card" data-school="nfc" onclick="openSchool('nfc')">
            <div class="poster-img-fade absolute inset-0 bg-ardee-deep overflow-hidden z-0">
              <img src="<?php bloginfo('template_url');?>/images/five.jpg" alt="Ardee NFC"
                   class="absolute inset-0 w-full h-full object-cover">
            </div>
            <!-- Badge top-left -->
            <div class="absolute top-3.5 left-3.5 right-3.5 z-[3] flex items-center justify-between gap-2.5">
              <span class="text-[9px] font-bold tracking-[1.5px] uppercase text-white/85
                           bg-white/[0.12] backdrop-blur-md border border-white/18 rounded-full px-[11px] py-[5px]">
                K&ndash;12 School
              </span>
            </div>
            <!-- Icon top-right -->
            <div class="absolute top-[5%] right-[3%] z-[1] pointer-events-none">
              <div class="w-9 h-9 flex items-center justify-center bg-white/[0.06] border border-white/14 rounded-[11px] backdrop-blur-md">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" class="w-[22px] h-[22px] text-white/90">
                  <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>
                </svg>
              </div>
            </div>
            <!-- Title bottom -->
            <div class="absolute bottom-0 left-0 right-0 z-[3] p-[18px] pb-4 flex flex-col gap-[3px]">
              <div class="font-display text-2xl font-normal text-white leading-[1.1] tracking-[-0.3px]">
                New Friends <em class="italic text-white/65">Colony</em>
              </div>
              <div class="flex items-center gap-[5px] text-[11px] text-white/60 font-medium">
                <span class="w-[3px] h-[3px] rounded-full bg-white/40 flex-shrink-0"></span>
                New Delhi &mdash; 110025
              </div>
            </div>
          </button>

        <!-- GOA -->
          <button class="poster-card" data-school="goa" onclick="openSchool('goa')">
            <div class="poster-img-fade absolute inset-0 bg-ardee-deep overflow-hidden z-0">
              <img src="<?php bloginfo('template_url');?>/images/goa.jpg " alt="Ardee Goa"
                   class="absolute inset-0 w-full h-full object-cover">
            </div>
            <div class="absolute top-3.5 left-3.5 right-3.5 z-[3]">
              <span class="text-[9px] font-bold tracking-[1.5px] uppercase text-white/85
                           bg-white/[0.12] backdrop-blur-md border border-white/18 rounded-full px-[11px] py-[5px]">
                K&ndash;12 School
              </span>
            </div>
            <div class="absolute top-[5%] right-[3%] z-[1] pointer-events-none">
              <div class="w-9 h-9 flex items-center justify-center bg-white/[0.06] border border-white/14 rounded-[11px] backdrop-blur-md">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" class="w-[22px] h-[22px] text-white/90">
                  <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>
                </svg>
              </div>
            </div>
            <div class="absolute bottom-0 left-0 right-0 z-[3] p-[18px] pb-4 flex flex-col gap-[3px]">
              <div class="font-display text-2xl font-normal text-white leading-[1.1] tracking-[-0.3px]">
                Ardee <em class="italic text-white/65">Goa</em>
              </div>
              <div class="flex items-center gap-[5px] text-[11px] text-white/60 font-medium">
                <span class="w-[3px] h-[3px] rounded-full bg-white/40 flex-shrink-0"></span>
                Sangolda, Bardez &mdash; 403511
              </div>
            </div>
          </button>

    </div>
  </section>


  <!-- ──────────────────────────────────────
       ROW 2 — Montessori Houses
  ────────────────────────────────────────── -->
  <section class="mb-14 relative" data-row="montessori">
    <div class="flex items-end justify-between mb-5 gap-4 max-sm:flex-col max-sm:items-start max-sm:gap-2">
      <div class="flex flex-col gap-1.5">
        <div class="flex items-center gap-2 text-[10px] font-bold tracking-[2.5px] uppercase text-school-red">
          <span class="w-[18px] h-px bg-school-red flex-shrink-0"></span>
          Pure Montessori &middot; 18 months &mdash; 6 years
        </div>
        <div class="font-display text-[32px] font-normal text-ardee leading-[1.1] tracking-[-0.5px]">
          Montessori <em class="italic text-ink-mid">Houses</em>
        </div>
      </div>
      <div class="text-xs text-ink-light font-medium tracking-[0.3px] whitespace-nowrap">
        <strong class="text-ardee font-semibold">3 houses</strong> &middot; Early years prepared environments
      </div>
    </div>
    <!-- Card Row -->
    <div class="poster-row">

        <!-- NOIDA -->
          <button class="poster-card" data-school="noida" onclick="openSchool('noida')">
            <div class="poster-img-fade absolute inset-0 bg-ardee-deep overflow-hidden z-0">
              <img src="<?php bloginfo('template_url');?>/images/noida-montessori.jpg" alt="Ardee Noida"
                   class="absolute inset-0 w-full h-full object-cover">
            </div>
            <div class="absolute top-3.5 left-3.5 right-3.5 z-[3]">
              <span class="text-[9px] font-bold tracking-[1.5px] uppercase text-white/85
                           bg-white/[0.12] backdrop-blur-md border border-white/18 rounded-full px-[11px] py-[5px]">
                Montessori House
              </span>
            </div>
            <div class="absolute bottom-0 left-0 right-0 z-[3] p-[18px] pb-4 flex flex-col gap-[3px]">
              <div class="font-display text-2xl font-normal text-white leading-[1.1] tracking-[-0.3px]">
                Ardee <em class="italic text-white/65">Noida</em>
              </div>
              <div class="flex items-center gap-[5px] text-[11px] text-white/60 font-medium">
                <span class="w-[3px] h-[3px] rounded-full bg-white/40 flex-shrink-0"></span>
                Sector 100 &mdash; 201301
              </div>
            </div>
          </button>

        <!-- MUNIRKA -->
          <button class="poster-card" data-school="munirka" onclick="openSchool('munirka')">
            <div class="poster-img-fade absolute inset-0 bg-ardee-deep overflow-hidden z-0">
              <img src="<?php bloginfo('template_url');?>/images/munrika.png" alt="Ardee Munirka"
                   class="absolute inset-0 w-full h-full object-cover">
            </div>
            <div class="absolute top-3.5 left-3.5 right-3.5 z-[3]">
              <span class="text-[9px] font-bold tracking-[1.5px] uppercase text-white/85
                           bg-white/[0.12] backdrop-blur-md border border-white/18 rounded-full px-[11px] py-[5px]">
                Montessori House
              </span>
            </div>
            <div class="absolute bottom-0 left-0 right-0 z-[3] p-[18px] pb-4 flex flex-col gap-[3px]">
              <div class="font-display text-2xl font-normal text-white leading-[1.1] tracking-[-0.3px]">
                Ardee <em class="italic text-white/65">Munirka</em>
              </div>
              <div class="flex items-center gap-[5px] text-[11px] text-white/60 font-medium">
                <span class="w-[3px] h-[3px] rounded-full bg-white/40 flex-shrink-0"></span>
                New Delhi
              </div>
            </div>
          </button>

        <!-- GURUGRAM — Coming Soon -->
          <button class="poster-card soon" data-school="gurugram" aria-disabled="true">
            <div class="poster-img-fade absolute inset-0 bg-ardee-deep overflow-hidden z-0">
              <!--img src="<?php bloginfo('template_url');?>/images/goa.jpg" alt="Ardee Gurugram"
                   class="absolute inset-0 w-full h-full object-cover"-->
            </div>
            <div class="absolute top-3.5 left-3.5 right-3.5 z-[3] flex items-center justify-between gap-2.5">
              <span class="text-[9px] font-bold tracking-[1.5px] uppercase text-white/85
                           bg-white/[0.12] backdrop-blur-md border border-white/18 rounded-full px-[11px] py-[5px]">
                Montessori House
              </span>
              <span class="text-[9px] font-bold tracking-[1.8px] text-white bg-school-red border border-white/20 rounded-full px-[11px] py-[5px]">
                SOON
              </span>
            </div>
            <div class="absolute bottom-0 left-0 right-0 z-[3] p-[18px] pb-4 flex flex-col gap-[3px]">
              <div class="font-display text-2xl font-normal text-white leading-[1.1] tracking-[-0.3px]">
                Ardee <em class="italic text-white/65">Gurugram</em>
              </div>
              <div class="flex items-center gap-[5px] text-[11px] text-white/60 font-medium">
                <span class="w-[3px] h-[3px] rounded-full bg-white/40 flex-shrink-0"></span>
                Gurugram
              </div>
            </div>
          </button>

    </div>
  </section>


  <!-- ──────────────────────────────────────
       ROW 3 — Teacher Training Centre
  ────────────────────────────────────────── -->
  <section class="mb-14 relative" data-row="ttc">
    <div class="flex items-end justify-between mb-5 gap-4 max-sm:flex-col max-sm:items-start max-sm:gap-2">
      <div class="flex flex-col gap-1.5">
        <div class="flex items-center gap-2 text-[10px] font-bold tracking-[2.5px] uppercase text-school-red">
          <span class="w-[18px] h-px bg-school-red flex-shrink-0"></span>
          Professional Development
        </div>
        <div class="font-display text-[32px] font-normal text-ardee leading-[1.1] tracking-[-0.5px]">
          Teacher <em class="italic text-ink-mid">Training</em>
        </div>
      </div>
      <div class="text-xs text-ink-light font-medium tracking-[0.3px] whitespace-nowrap">
        <strong class="text-ardee font-semibold">1 centre</strong> &middot; Educator certification &amp; pedagogy
      </div>
    </div>
    <!-- Card Row -->
    <div class="poster-row">
        <button class="poster-card" style="width:480px;" data-school="ttc" onclick="openSchool('ttc')">
           
            <div class="poster-img-fade absolute inset-0 bg-ardee-deep overflow-hidden z-0">
              <img src="<?php bloginfo('template_url');?>/images/teachers.JPG" alt="Ardee Teacher Training Centre"
                   class="absolute inset-0 w-full h-full object-cover">
            </div>
            <div class="absolute top-3.5 left-3.5 right-3.5 z-[3]">
              <span class="text-[9px] font-bold tracking-[1.5px] uppercase text-white/85
                           bg-white/[0.12] backdrop-blur-md border border-white/18 rounded-full px-[11px] py-[5px]">
                Training Centre
              </span>
            </div>
            <div class="absolute bottom-0 left-0 right-0 z-[3] p-[18px] pb-4 flex flex-col gap-[3px]">
              <div class="font-display text-2xl font-normal text-white leading-[1.1] tracking-[-0.3px]">
                Ardee Teacher <em class="italic text-white/65">Training Centre</em>
              </div>
              <div class="flex items-center gap-[5px] text-[11px] text-white/60 font-medium">
                <span class="w-[3px] h-[3px] rounded-full bg-white/40 flex-shrink-0"></span>
                Educator certification &middot; All campuses
              </div>
            </div>
        </button>
    </div>
  </section>

</main>


<div class="atlas-backdrop" id="atlasBackdrop" onclick="closeAtlas()"></div>
 
<div class="atlas-panel no-scrollbar" id="atlasPanel" role="dialog" aria-modal="true" aria-label="Ardee Atlas Portal">
 
  <!-- Aurora glow -->
  <div class="atlas-aurora"></div>
 
  <!-- Close btn -->
  <button class="detail-close-btn absolute top-5 right-5 z-[5] w-9 h-9
                 bg-white/10 backdrop-blur-md border border-white/18 rounded-full
                 text-white flex items-center justify-center cursor-pointer"
          onclick="closeAtlas()" aria-label="Close Atlas">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" class="w-3.5 h-3.5">
      <path d="M18 6L6 18M6 6l12 12"/>
    </svg>
  </button>
 
  <div class="relative z-[1] p-9 max-md:p-7 max-sm:p-6">
 
    <!-- ── Header ── -->
    <div class="flex items-start gap-5 mb-8">
      <!-- Atlas icon -->
      <div class="flex-shrink-0 w-[58px] h-[58px] rounded-[16px] flex items-center justify-center
                  bg-gradient-to-br from-ardee-mid to-ardee-deep
                  border border-white/20 shadow-[0_8px_24px_rgba(13,42,66,0.5)]">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
             class="w-7 h-7 text-white">
          <circle cx="12" cy="12" r="10"/>
          <line x1="2" y1="12" x2="22" y2="12"/>
          <path d="M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/>
        </svg>
      </div>
      <div>
        <div class="flex items-center gap-2 mb-1.5">
          <span class="text-[10px] font-bold tracking-[2.5px] uppercase text-school-red">Ardee</span>
          <span class="w-1 h-1 rounded-full bg-white/20"></span>
          <span class="text-[10px] font-bold tracking-[2px] uppercase text-white/40">Family Portal</span>
        </div>
        <h2 class="font-display text-[34px] font-light text-white leading-[1.05] tracking-[-0.8px]">
          Ardee <em class="italic text-white/55">Atlas</em>
        </h2>
        <p class="text-[13px] text-white/55 font-light mt-1.5 leading-[1.6] max-w-[400px]">
         Atlas is the family portal for students, parents, teachers and leadership — live academics, attendance, wellbeing, and resources.
        </p>
      </div>
    </div>
 
    <!-- ── Status pill 
    <div class="inline-flex items-center gap-2 bg-white/[0.05] border border-white/10 rounded-full
                px-[14px] py-[7px] mb-7">
      <span class="relative flex h-2 w-2">
        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-60"></span>
        <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-400"></span>
      </span>
      <span class="text-[11px] font-semibold text-white/70 tracking-[0.3px]">Live across all Ardee campuses</span>
    </div>── -->
 
    <!-- ── Role cards ── -->
  
    <!-- ── What's inside ── -->
    <p class="text-[10px] font-bold tracking-[2px] uppercase text-white/35 mb-3">What's inside</p>
    <div class="grid grid-cols-2 max-sm:grid-cols-1 gap-2.5 mb-8">
 
      <div class="atlas-feature">
        <div class="w-8 h-8 rounded-[9px] flex-shrink-0 flex items-center justify-center bg-ardee/30 border border-ardee/40">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" class="w-4 h-4 text-white/85">
            <path d="M2 3h6a4 4 0 014 4v14a3 3 0 00-3-3H2z"/><path d="M22 3h-6a4 4 0 00-4 4v14a3 3 0 013-3h7z"/>
          </svg>
        </div>
        <div>
          <div class="text-[12px] font-semibold text-white">Live Academics</div>
          <div class="text-[10px] text-white/45 font-light">Real-time grades, homework &amp; curriculum</div>
        </div>
      </div>
 
      <div class="atlas-feature">
        <div class="w-8 h-8 rounded-[9px] flex-shrink-0 flex items-center justify-center bg-emerald-900/40 border border-emerald-700/40">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" class="w-4 h-4 text-white/85">
            <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/>
            <polyline points="16 11 18 13 22 9"/>
          </svg>
        </div>
        <div>
          <div class="text-[12px] font-semibold text-white">Attendance</div>
          <div class="text-[10px] text-white/45 font-light">Daily records, alerts &amp; leave requests</div>
        </div>
      </div>
 
      <div class="atlas-feature">
        <div class="w-8 h-8 rounded-[9px] flex-shrink-0 flex items-center justify-center bg-rose-900/40 border border-rose-700/40">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" class="w-4 h-4 text-white/85">
            <path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/>
          </svg>
        </div>
        <div>
          <div class="text-[12px] font-semibold text-white">Wellbeing</div>
          <div class="text-[10px] text-white/45 font-light">Student health, counselling &amp; check-ins</div>
        </div>
      </div>
 
      <div class="atlas-feature">
        <div class="w-8 h-8 rounded-[9px] flex-shrink-0 flex items-center justify-center bg-sky-900/40 border border-sky-700/40">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" class="w-4 h-4 text-white/85">
            <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
            <polyline points="14 2 14 8 20 8"/>
            <line x1="9" y1="13" x2="15" y2="13"/><line x1="9" y1="17" x2="13" y2="17"/>
          </svg>
        </div>
        <div>
          <div class="text-[12px] font-semibold text-white">Resources</div>
          <div class="text-[10px] text-white/45 font-light">Study material, circulars &amp; forms</div>
        </div>
      </div>
 
    </div>
 

 
    <!-- ── Footer note ── -->
    <p class="text-[11px] text-white/28 text-center mt-5 leading-[1.7]">
      Atlas is available on web, iOS and Android &middot; Single sign-on for all Ardee campuses
    </p>
 
  </div>
</div><!-- /atlas-panel -->
 
 
<!-- ══════════════════════════════════════════
     DETAIL OVERLAY — Apple-style zoom-in modal
═══════════════════════════════════════════ -->
<div class="detail-backdrop" id="detailBackdrop" onclick="closeSchool()"></div>

<div class="detail-panel" id="detailPanel" role="dialog" aria-modal="true" aria-labelledby="detailTitle">

  <!-- Close button -->
  <button class="detail-close-btn absolute top-5 right-5 z-[5] w-9 h-9
                 bg-white/10 backdrop-blur-md border border-white/18 rounded-full
                 text-white flex items-center justify-center cursor-pointer"
          onclick="closeSchool()" aria-label="Close">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" class="w-3.5 h-3.5">
      <path d="M18 6L6 18M6 6l12 12"/>
    </svg>
  </button>

  <!-- Left: Image side -->
  <div class="detail-img-fade detail-image-side relative bg-ardee-deep overflow-hidden" style="min-height:480px;" id="detailImage">
    <!-- Stripe accent -->

      <!--img id="detailSchoolImg"
       src=""
       alt=""
       class="absolute inset-0 w-full h-full object-cover object-center"
       style="z-index:0;"-->

        <div class="swiper detail-img-swiper absolute inset-0" style="z-index:0;">
    <div class="swiper-wrapper" id="detailImgSlides"></div>
    <!-- Pagination -->
    <div class="detail-img-pagination" style="
      position:absolute; bottom:14px; left:50%; transform:translateX(-50%);
      display:flex; gap:5px; z-index:10;
    "></div>
  </div>


    <div class="absolute left-0 inset-y-0 w-[3px] flex flex-col z-[3]">
      <div class="flex-1 bg-white/20"></div>
      <div class="flex-1 bg-school-red"></div>
      <div class="flex-1 bg-white/35"></div>
    </div>
    <!-- Icon badge -->

  
    <div class="absolute top-8 left-8 z-[4] w-16 h-16 bg-white/[0.08] backdrop-blur-xl border border-white/18 rounded-2xl flex items-center justify-center"
         id="detailImageIcon"></div>
    <!-- Watermark -->
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-[58%] z-[2] flex flex-col items-center gap-3.5 pointer-events-none">
     
     
    </div>
    <!-- Content overlay -->
    <div class="absolute bottom-8 left-8 right-8 z-[4] text-white">
      <div class="inline-flex items-center gap-[7px] bg-white/10 backdrop-blur-md border border-white/20
                  rounded-full px-[14px] py-[6px] text-[10px] font-bold tracking-[1.8px] uppercase
                  text-white/85 mb-3.5"
           id="detailTag">
        <span class="w-[5px] h-[5px] rounded-full bg-school-red flex-shrink-0"></span>
        K&ndash;12 School
      </div>
      <h2 class="font-display text-[42px] font-light leading-[1.1] tracking-[-1px] mb-1.5"
          id="detailTitle">New Friends <em class="italic text-white/65">Colony</em></h2>
      <div class="text-[13px] text-white/65 font-light leading-[1.5]" id="detailLoc">
        Yasho Bhawan, New Friends Colony, New Delhi &mdash; 110025
      </div>
    </div>
  </div>

  <!-- Right: Body side -->
  <div class="relative flex flex-col justify-between bg-white/[0.02] overflow-y-auto no-scrollbar
              p-8 max-md:p-8">
    <div>
      <!-- Eyebrow -->
      <div class="flex items-center gap-2 text-[10px] font-bold tracking-[2.5px] uppercase text-school-red mb-3.5"
           id="detailEyebrow">
        <span class="w-[18px] h-px bg-school-red flex-shrink-0"></span>
        The Flagship Campus
      </div>
      <!-- Heading -->
      <h3 class="font-display text-[30px] font-light text-white leading-[1.15] tracking-[-0.5px] mb-3.5"
          id="detailH">
        A Cambridge co-ed K&ndash;12, since <em class="italic text-white/60">2003</em>.
      </h3>
      <!-- Strip (Netflix-style tags) -->
      <div class="flex items-center gap-3 flex-wrap mb-[18px] text-[12px] text-white/70 font-medium"
           id="detailStrip"></div>
      <!-- Brief -->
      <p class="text-[14px] leading-[1.85] text-white/70 font-light mb-[26px]" id="detailBrief">
        The flagship Ardee campus &mdash; from pure Montessori through Cambridge IGCSE and A Levels.
      </p>
      <!-- Meta grid -->
      <div class="grid grid-cols-2 gap-3.5 mb-8" id="detailMeta"></div>
    </div>

    <!-- Actions -->
    <div class="flex flex-col gap-2.5">
      <!-- Visit Website (primary) -->
      <a class="flex items-center justify-between gap-3.5 p-[14px_18px]
                bg-school-red border border-white/18 rounded-xl text-white no-underline cursor-pointer
                transition-all duration-300 hover:bg-school-red-soft
                shadow-[0_4px_20px_rgba(153,39,35,0.4)] hover:shadow-[0_6px_24px_rgba(153,39,35,0.5)]"
         id="detailWebsite" href="#" target="_blank" rel="noopener">
        <div class="flex items-center gap-3">
          <div class="w-8 h-8 bg-white/[0.18] border border-white/30 rounded-lg flex items-center justify-center flex-shrink-0">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-3.5 h-3.5 text-white">
              <circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/>
              <path d="M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/>
            </svg>
          </div>
          <div class="flex flex-col">
            <span class="text-[13px] font-semibold leading-[1.2] text-white">Visit Campus Website</span>
            <span class="text-[11px] text-white/75 font-normal mt-0.5" id="detailWebsiteSub">Full site &middot; admissions, faculty, life</span>
          </div>
        </div>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" class="w-3 h-3 text-white flex-shrink-0">
          <path d="M5 12h14M12 5l7 7-7 7"/>
        </svg>
      </a>

      <!-- Schedule a Visit -->
      <a class="flex items-center justify-between gap-3.5 p-[14px_18px]
                     bg-white/[0.06] backdrop-blur-md border border-white/12 rounded-xl text-white cursor-pointer
                     transition-all duration-300 hover:bg-white/[0.12] hover:border-white/22 hover:translate-x-0.5
                     w-full text-left font-sans" id="detailapply" target="_blank"
              href="">
        <div class="flex items-center gap-3">
          <div class="w-8 h-8 bg-white/[0.08] border border-white/15 rounded-lg flex items-center justify-center flex-shrink-0">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-3.5 h-3.5 text-white">
              <rect x="3" y="4" width="18" height="18" rx="2"/>
              <line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/>
              <line x1="3" y1="10" x2="21" y2="10"/>
            </svg>
          </div>
          <div class="flex flex-col">
            <span class="text-[13px] font-semibold leading-[1.2] text-white">Apply Now</span>
            <span class="text-[11px] text-white/55 font-normal mt-0.5"></span>
          </div>
        </div>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" class="w-3 h-3 text-white/50 flex-shrink-0">
          <path d="M5 12h14M12 5l7 7-7 7"/>
        </svg>
    </a>

      <!-- Campus Brief -->
      <a class="flex items-center justify-between gap-3.5 p-[14px_18px]
                     bg-white/[0.06] backdrop-blur-md border border-white/12 rounded-xl text-white cursor-pointer
                     transition-all duration-300 hover:bg-white/[0.12] hover:border-white/22 hover:translate-x-0.5
                     w-full text-left font-sans" id="detailerp" target="_blank"
            href="#">
        <div class="flex items-center gap-3">
          <div class="w-8 h-8 bg-white/[0.08] border border-white/15 rounded-lg flex items-center justify-center flex-shrink-0">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-3.5 h-3.5 text-white">
              <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
              <polyline points="14 2 14 8 20 8"/>
              <line x1="9" y1="13" x2="15" y2="13"/><line x1="9" y1="17" x2="13" y2="17"/>
            </svg>
          </div>
          <div class="flex flex-col">
            <span class="text-[13px] font-semibold leading-[1.2] text-white">ERP Login</span>
            <span class="text-[11px] text-white/55 font-normal mt-0.5"></span>
          </div>
        </div>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" class="w-3 h-3 text-white/50 flex-shrink-0">
          <path d="M5 12h14M12 5l7 7-7 7"/>
        </svg>
    </a>
    </div><!-- /actions -->
  </div><!-- /body side -->
</div><!-- /detail-panel -->

<script src="https://cdnjs.cloudflare.com/ajax/libs/Swiper/11.0.5/swiper-bundle.min.js"></script>
<script>
(function () {
  'use strict';
 
  /* ── ICONS ─────────────────────────────────────────── */
  const ICONS = {
    k12:
      '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="width:30px;height:30px;color:white"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>',
    montessori:
      '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="width:30px;height:30px;color:white"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>',
    ttc:
      '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="width:30px;height:30px;color:white"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>',
  };
 
  /* ── SCHOOL DATA ────────────────────────────────────── */
  const SCHOOLS = {
    nfc: {
      tag: 'K–12 School', title: 'New Friends <em>Colony</em>',
      loc: 'Yasho Bhawan, New Friends Colony, New Delhi &mdash; 110025',
        imgs: [
    '<?php bloginfo('template_url');?>/images/five.jpg',
    '<?php bloginfo('template_url');?>/images/NFC.JPG',
    '<?php bloginfo('template_url');?>/images/NFC2.JPG',
    '<?php bloginfo('template_url');?>/images/NFC3.JPG',
  ],
      brandText: 'Ardee NFC', eyebrow: 'The Flagship Campus',
      h: 'A Cambridge co-ed K&ndash;12, since <em>2017</em>.',
      strip: [
        { type: 'match', text: '98% Match' }, { type: 'plain', text: '2017' },
        { type: 'tag', text: 'IGCSE' }, { type: 'tag', text: 'A Level' },
        { type: 'plain', text: 'Pre-Primary &mdash; Year 12' },
      ],
      brief: 'The flagship Ardee campus — from pure Montessori through Cambridge IGCSE and A Levels. Award-winning green campus, 9 Centres of Excellence, and a track record of global university placements.',
      meta: [
        ['Curriculum', 'Cambridge IGCSE &middot; A Level'], ['Established', '2017'],
        ['Stage', 'Pre-Primary &mdash; Year 12'], ['Type', 'Co-Educational Day School'],
      ],
      applywebsite:'https://forms.edunexttechnologies.com/forms/ardeenfc/Registration/',
      erp:'https://ardeenfc.edunexttechnologies.com/',
      website: 'https://nfctheardeeschools.com/', websiteSub: 'nfc.theardeeschool.com', iconType: 'k12',
    },
    goa: {
      tag: 'K–12 School', title: 'Ardee <em>Goa</em>',
      loc: '193, Bella Vista Vaddo, Sangolda, Bardez, Goa &mdash; 403511',
      //img: '<?php bloginfo('template_url');?>/images/goa.jpg',
      imgs: [
      '<?php bloginfo('template_url');?>/images/GOA2.png',
    '<?php bloginfo('template_url');?>/images/GOA.JPG',
  ],
      brandText: 'Ardee Goa', eyebrow: 'The Coastal Campus',
      h: 'Cambridge education, by the <em>Arabian Sea</em>.',
      strip: [
        { type: 'match', text: '96% Match' }, { type: 'plain', text: 'North Goa' },
        { type: 'tag', text: 'IGCSE' }, { type: 'tag', text: 'A Level' },
        { type: 'plain', text: 'Pre-Primary &mdash; Year 12' },
      ],
      brief: 'Cambridge IGCSE and A Level pathways set against the open multicultural fabric of Goa. Same Ardee philosophy, same Centres of Excellence — extended into a coastal, green campus.',
      meta: [
        ['Curriculum', 'Cambridge IGCSE &middot; A Level'], ['Region', 'North Goa &middot; Bardez'],
        ['Stage', 'Pre-Primary &mdash; Year 12'], ['Type', 'Co-Educational Day School'],
      ],
       applywebsite:'https://goa.theardeeschool.com/forms/registration/',
      erp:'https://ardeegoa.edunexttechnologies.com/',
      website: 'https://goa.theardeeschool.com', websiteSub: 'goa.theardeeschool.com', iconType: 'k12',
    },
    noida: {
      tag: 'Montessori House', title: 'Ardee <em>Noida</em>',
      loc: 'Lotus Boulevard, 3C Complex, Sector 100, Noida &mdash; 201301',
      //img: '<?php bloginfo('template_url');?>/images/noida-montessori.jpg',
      imgs: [
    '<?php bloginfo('template_url');?>/images/noida-school.png',
    '<?php bloginfo('template_url');?>/images/NOIDA.jpg',
  ],
      brandText: 'Ardee Noida', eyebrow: 'Pure Montessori',
      h: 'A pure Montessori start, the <em>Ardee way</em>.',
      strip: [
        { type: 'match', text: '94% Match' }, { type: 'plain', text: 'Sector 100' },
        { type: 'tag', text: 'Montessori' }, { type: 'plain', text: '18 mo &mdash; 6 yrs' },
      ],
      brief: "A dedicated Montessori House for early years — built on Dr. Montessori's planes of development. Internationally standardised apparatus, prepared environments, and child-led discovery.",
      meta: [
        ['Curriculum', 'International Montessori'], ['Stage', '18 months &mdash; 6 years'],
        ['Programmes', 'NIDO, Early Red, Red, Blue, EYFS'], ['Type', 'Day Programme'],
      ],
       applywebsite:'',
      erp:'https://ardeenoida.edunexttechnologies.com/',
      website: 'https://noida.theardeeschool.com', websiteSub: 'noida.theardeeschool.com', iconType: 'montessori',
    },
    munirka: {
      tag: 'Montessori House', title: 'Ardee <em>Munirka</em>',
      loc: 'Munirka, New Delhi', brandText: 'Ardee Munirka', eyebrow: 'Pure Montessori',
       //img: '<?php bloginfo('template_url');?>/images/munrika.png',
           imgs: [
    '<?php bloginfo('template_url');?>/images/MUNIRKA.jpeg',
    '<?php bloginfo('template_url');?>/images/MUNIRKA.JPG',
  ],
      h: 'Early childhood, in the <em>heart of Delhi</em>.',
      strip: [
        { type: 'match', text: '93% Match' }, { type: 'plain', text: 'Central Delhi' },
        { type: 'tag', text: 'Montessori' }, { type: 'plain', text: '18 mo &mdash; 6 yrs' },
      ],
      brief: 'A Montessori House in central Delhi — the same prepared environment, didactic apparatus, and child-led pedagogy as our other Montessori campuses, in a calm, focused early-years setting.',
      meta: [
        ['Curriculum', 'International Montessori'], ['Stage', '18 months &mdash; 6 years'],
        ['Programmes', 'NIDO, Early Red, Red, Blue, EYFS'], ['Type', 'Day Programme'],
      ],
       applywebsite:'',
      erp:'',
      website: 'https://www.instagram.com/montessori_ardeettc?igshid=MzRlODBiNWFlZA%3D%3D', websiteSub: 'theardeeschool.com', iconType: 'montessori',
    },
    ttc: {
      tag: 'Teacher Training Centre', title: 'Ardee Teacher <em>Training Centre</em>',
      loc: 'Educator certification &middot; All Ardee campuses',
        //img: '/images/teachers.JPG',
        imgs: [
    '<?php bloginfo('template_url');?>/images/teachers.JPG',
    '<?php bloginfo('template_url');?>/images/teacher2.JPG',
    '<?php bloginfo('template_url');?>/images/teacher4.jpeg',
  ],
      brandText: 'Teacher Training', eyebrow: 'Professional Development',
      h: 'Where Ardee teachers <em>are made</em>.',
      strip: [
        { type: 'match', text: 'For Educators' }, { type: 'tag', text: 'Cambridge' },
        { type: 'tag', text: 'Montessori' }, { type: 'plain', text: 'In-person &middot; Hybrid' },
      ],
      brief: 'The Ardee Teacher Training Centre develops educators across the Ardee Schools network. Covering Montessori method, Cambridge pedagogy, child psychology, and modern classroom management.',
      meta: [
        ['Programmes', 'Montessori &middot; Cambridge Pedagogy'], ['Format', 'In-person &middot; Hybrid cohorts'],
        ['Audience', 'New &amp; serving teachers'], ['Certification', 'Internal &middot; Industry-aligned'],
      ],
       applywebsite:'https://docs.google.com/forms/d/e/1FAIpQLSdPx2eSoYChV_0I2GaTdn25Y34kJ7y-EFsV3auctn2daDVkXA/viewform',
      erp:'',
      website: '<?php bloginfo('template_url');?>/images/TeacherTrainingCentre.pdf', websiteSub: 'Programme details', iconType: 'ttc',
    },
  };
 
  /* ── HERO SWIPER INIT ───────────────────────────────── */
  // Slide index map: 0 = home, 1 = news, 2 = prospect
  const heroSwiper = new Swiper('.hero-swiper', {
    effect: 'fade',
    fadeEffect: { crossFade: true },
    loop: true,
    speed: 900,
    autoplay: { delay: 80000, disableOnInteraction: false, pauseOnMouseEnter: true },
    pagination: { el: '.hero-swiper .swiper-pagination', clickable: true },
    on: {
      slideChange() {
        syncNavToSlide(this.activeIndex);
      },
    },
  });
 
  document.getElementById('heroPrev').addEventListener('click', () => heroSwiper.slidePrev());
  document.getElementById('heroNext').addEventListener('click', () => heroSwiper.slideNext());
 
  function syncNavToSlide(idx) {
    document.querySelectorAll('.nav-menu a[data-section]').forEach(a => {
      const s = a.dataset.section;
      a.classList.toggle('active',
        (idx === 1 && (s === 'media' || s === 'news')) ||
        (idx === 2 && s === 'prospect')
      );
    });
  }
 
 
  /* ── NAV SECTION ROUTING ────────────────────────────── */
  // Clicking "Prospectus" → slide index 2
  // Clicking "News"       → slide index 1
  window.setSection = function (name) {
    const idxMap = { prospect: 2, news: 1, media: 1, home: 0 };
    heroSwiper.slideTo(idxMap[name] ?? 0);
    window.scrollTo({ top: 0, behavior: 'smooth' });
  };
 
  window.goHome = function () {
    heroSwiper.slideTo(0);
    document.querySelectorAll('.nav-menu a').forEach(a => a.classList.remove('active'));
    closeSchool();
    window.scrollTo({ top: 0, behavior: 'smooth' });
  };
 
  window.openAtlas = function () {
    document.getElementById('atlasBackdrop').classList.add('active');
    document.getElementById('atlasPanel').classList.add('active');
    document.body.style.overflow = 'hidden';
    heroSwiper.autoplay.stop();
  };
 
  window.closeAtlas = function () {
    document.getElementById('atlasBackdrop').classList.remove('active');
    document.getElementById('atlasPanel').classList.remove('active');
    document.body.style.overflow = '';
    heroSwiper.autoplay.start();
  };
 
  /* ── DETAIL OVERLAY ─────────────────────────────────── */
  let activeSchool = null;
 
  window.openSchool = function (key) {
    const card = document.querySelector(`[data-school="${key}"]`);
    if (card && card.classList.contains('soon')) return;
    const data = SCHOOLS[key];
    if (!data) return;
    activeSchool = key;
 
    // Populate content
    document.getElementById('detailTag').innerHTML =
      `<span style="width:5px;height:5px;border-radius:50%;background:#992723;display:inline-block;flex-shrink:0;margin-right:7px;"></span>${data.tag}`;
    document.getElementById('detailTitle').innerHTML = data.title;
    document.getElementById('detailLoc').innerHTML = data.loc;
    //document.getElementById('detailBrandText').textContent = data.brandText;
   
    document.getElementById('detailH').innerHTML = data.h;
    document.getElementById('detailBrief').innerHTML = data.brief;
    document.getElementById('detailImageIcon').innerHTML = ICONS[data.iconType];
if (window._detailImgSwiper) {
  window._detailImgSwiper.destroy(true, true);
  window._detailImgSwiper = null;
}

const imgs = data.imgs && data.imgs.length ? data.imgs : [
  '<?php bloginfo('template_url');?>/images/goa.jpg'
];

document.getElementById('detailImgSlides').innerHTML = imgs.map(src => `
  <div class="swiper-slide" style="position:relative;">
    <img src="${src}" alt="${data.brandText}"
         style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:center;">
  </div>
`).join('');

window._detailImgSwiper = new Swiper('.detail-img-swiper', {
  loop: imgs.length > 1,
  speed: 700,
  autoplay: imgs.length > 1
    ? { delay: 1000, disableOnInteraction: false }
    : false,
  pagination: {
    el: '.detail-img-pagination',
    clickable: true,
  },
  effect: 'fade',
  fadeEffect: { crossFade: true },
});
    // Meta grid
    document.getElementById('detailMeta').innerHTML = data.meta.map(([k, v]) =>
      `<div style="background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.08);border-radius:10px;padding:14px 16px;">
         <div style="font-size:9px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:rgba(255,255,255,0.4);margin-bottom:5px;">${k}</div>
         <div style="font-size:13px;color:white;font-weight:500;line-height:1.4;">${v}</div>
       </div>`
    ).join('');
 
    // Netflix strip
    const stripEl = document.getElementById('detailStrip');
    /*if (data.strip && data.strip.length) {
      stripEl.innerHTML = data.strip.map((item, i) => {
        const sep = i > 0
          ? '<span style="width:3px;height:3px;border-radius:50%;background:rgba(255,255,255,0.3);flex-shrink:0;display:inline-block;"></span>'
          : '';
        const style =
          item.type === 'match'
            ? 'color:#5fd573;font-weight:700;'
            : item.type === 'tag'
            ? 'background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.14);border-radius:4px;padding:2px 8px;font-size:10px;font-weight:600;letter-spacing:0.5px;text-transform:uppercase;color:rgba(255,255,255,0.75);'
            : '';
        return `${sep}<span style="${style}">${item.text}</span>`;
      }).join('');
      stripEl.style.display = '';
    } else {
      stripEl.innerHTML = '';
      stripEl.style.display = 'none';
    }*/
 
    // Link + sub
    const link = document.getElementById('detailWebsite');
    link.href = data.website;

    

    const detailapply = document.getElementById('detailapply');
if (data.applywebsite) {
  detailapply.href = data.applywebsite;
  detailapply.style.display = '';
} else {
  detailapply.style.display = 'none';
}

const erplink = document.getElementById('detailerp');
if (data.erp) {
  erplink.href = data.erp;
  erplink.style.display = '';
} else {
  erplink.style.display = 'none';
}

    

    document.getElementById('detailWebsiteSub').innerHTML = data.websiteSub || 'Visit the campus website';
 
    // Open
    document.getElementById('detailBackdrop').classList.add('active');
    document.getElementById('detailPanel').classList.add('active');
    document.body.style.overflow = 'hidden';
    heroSwiper.autoplay.stop();
  };
 
  window.closeSchool = function () {

     if (window._detailImgSwiper) {
    window._detailImgSwiper.destroy(true, true);
    window._detailImgSwiper = null;
  }

    activeSchool = null;
    document.getElementById('detailBackdrop').classList.remove('active');
    document.getElementById('detailPanel').classList.remove('active');
    document.body.style.overflow = '';
    heroSwiper.autoplay.start();
  };
 
  /* ── KEYBOARD SHORTCUTS ─────────────────────────────── */
  document.addEventListener('keydown', e => {
    if (e.key === 'Escape') { closeSchool(); closeAtlas(); return; }
    if (activeSchool) return;
    if (e.altKey && e.key === 'ArrowLeft')  { e.preventDefault(); heroSwiper.slidePrev(); }
    if (e.altKey && e.key === 'ArrowRight') { e.preventDefault(); heroSwiper.slideNext(); }
  });
 
  console.log('%c⌘ The Ardee School — Be The Change', 'color:#992723;font-weight:bold;font-size:14px;font-family:"Cormorant Garamond",serif');
  console.log('Prospectus nav → slide 3 | News nav → slide 2 | Alt+← / Alt+→ to cycle hero.');
 
})();
</script>
 







<?php

get_footer();

?>

