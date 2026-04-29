<?php /* Template Name: Contact*/

get_header();

?>
<style>
.info-stripe { position: absolute; left: 0; top: 0; bottom: 0; width: 3px; display: flex; flex-direction: column; z-index: 2; }
.info-stripe div:nth-child(1) { flex: 1; background: rgba(255,255,255,0.18); }
.info-stripe div:nth-child(2) { flex: 1; background: #992723; }
.info-stripe div:nth-child(3) { flex: 1; background: rgba(255,255,255,0.32); }

/* ── Form inputs ── */
.field-input {
  width: 100%; padding: 13px 16px;
  background: white; border: 1.5px solid #e8e4dc;
  border-radius: 10px; font-family: 'DM Sans', sans-serif;
  font-size: 14px; color: #1a1a1a; font-weight: 400;
  transition: all .15s; -webkit-appearance: none; appearance: none;
}
.field-input::placeholder { color: #bbb; }
.field-input:focus {
  outline: none; border-color: #194264;
  box-shadow: 0 0 0 3px rgba(25,66,100,0.08);
}
.field-input.error { border-color: #992723; background: rgba(153,39,35,0.02); }
.field-input.error:focus { box-shadow: 0 0 0 3px rgba(153,39,35,0.12); }
textarea.field-input { resize: vertical; min-height: 128px; line-height: 1.6; }

/* ── Custom select arrow ── */
.select-wrap { position: relative; }
.select-wrap::after {
  content: ''; position: absolute; right: 18px; top: 50%;
  transform: translateY(-25%) rotate(45deg);
  width: 7px; height: 7px;
  border-right: 1.5px solid #194264; border-bottom: 1.5px solid #194264;
  pointer-events: none;
}
.select-wrap select { padding-right: 40px; cursor: pointer; }

/* ── Field error ── */
.field-error {
  font-size: 11px; color: #992723; font-weight: 500;
  display: none; align-items: center; gap: 5px;
}
.field-error.show { display: flex; }
.field-error::before {
  content: '!'; width: 13px; height: 13px; background: #992723;
  color: white; border-radius: 50%; display: flex; align-items: center;
  justify-content: center; font-size: 9px; font-weight: 700;
}

/* ── Enquiry type chips ── */
.chip { position: relative; cursor: pointer; }
.chip input { position: absolute; opacity: 0; pointer-events: none; }
.chip-label {
  display: inline-flex; align-items: center; gap: 7px;
  padding: 10px 16px; background: white;
  border: 1.5px solid #e8e4dc; border-radius: 100px;
  font-size: 12px; font-weight: 500; color: #5a5a5a;
  transition: all .2s; letter-spacing: 0.2px; cursor: pointer;
}
.chip:hover .chip-label { border-color: #194264; color: #194264; }
.chip input:checked + .chip-label {
  background: #194264; border-color: #194264; color: white;
  font-weight: 600; box-shadow: 0 4px 12px rgba(25,66,100,0.18);
}
.chip input:checked + .chip-label::before {
  content: ''; width: 5px; height: 5px; border-radius: 50%;
  background: #992723; display: block;
}

/* ── Success animation ── */
.success-wrap { display: none; text-align: center; padding: 24px 8px; }
.success-wrap.show { display: block; animation: successIn .5s cubic-bezier(.2,.9,.3,1); }
@keyframes successIn { from { opacity:0; transform: translateY(12px); } to { opacity:1; transform: translateY(0); } }

/* ── Quick strip hover ── */
.quick-item { transition: background .2s; }
.quick-item:hover { background: rgba(25,66,100,0.05); }

/* ── Page eyebrow lines ── */
.eyebrow-line::before, .eyebrow-line::after {
  content: ''; width: 24px; height: 1px; background: #992723;
}
</style>

<main class="relative z-[1] pt-[130px] pb-24 px-10 max-w-[1320px] mx-auto
             max-md:px-5 max-md:pt-[100px] max-md:pb-16">

  <!-- ── Page heading ── -->
  <div class="text-center mb-14 max-md:mb-10">
    <div class="eyebrow-line inline-flex items-center gap-[10px] text-[11px] font-bold tracking-[3px]
                uppercase text-school-red mb-5">
      Contact Us
    </div>
    <h1 class="font-display text-[clamp(48px,6.5vw,80px)] font-light text-ardee leading-[1.0]
               tracking-[-2px] mb-5">
      Let's <em class="italic text-school-red">Talk</em>.
    </h1>
    <p class="text-[16px] font-light leading-[1.7] text-ink-mid max-w-[540px] mx-auto">
      Whether you're exploring admissions, scheduling a visit, or have a general enquiry &mdash; our team responds within 48 hours, Monday to Friday.
    </p>
  </div>

  <!-- ── Two-column grid ── -->
  <div class="grid lg:grid-cols-[1fr_1.25fr] gap-8 max-lg:grid-cols-1 items-start mb-16">

    <!-- ── LEFT — Campus info card ── -->
    <aside class="relative bg-ardee-deep rounded-3xl p-12 max-md:p-8 overflow-hidden text-white
                  border border-white/[0.06] shadow-[0_24px_60px_rgba(13,42,66,0.18)]">
      <!-- Stripe accent -->
      <div class="info-stripe"><div></div><div></div><div></div></div>

      <!-- Eyebrow -->
      <div class="flex items-center gap-2 text-[10px] font-bold tracking-[2.5px] uppercase text-school-red mb-3.5">
        <span class="w-[18px] h-px bg-school-red flex-shrink-0"></span>
        <span id="infoTag">General Enquiry</span>
      </div>

      <!-- Campus title -->
      <h2 class="font-display text-[32px] font-light text-white leading-[1.1] tracking-[-0.5px] mb-2.5"
          id="infoCampus">All <em class="italic text-white/60">Campuses</em></h2>
      <p class="text-[13px] text-white/55 font-light leading-[1.6] mb-8" id="infoLoc">
        Five campuses across India &mdash; reach the right team for your enquiry.
      </p>

      <!-- Divider -->
      <div class="h-px bg-white/[0.08] mb-7"></div>

      <!-- Contact rows -->
      <div class="flex flex-col gap-5">

        <!-- Address -->
        <div class="flex gap-3.5 items-start">
          <div class="w-[38px] h-[38px] flex-shrink-0 flex items-center justify-center
                      bg-white/[0.05] border border-white/10 rounded-[10px]">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="w-4 h-4 text-white/85">
              <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/>
            </svg>
          </div>
          <div class="flex-1 min-w-0">
            <div class="text-[9px] font-bold tracking-[2px] uppercase text-white/40 mb-1">Address</div>
            <div class="text-[14px] text-white font-medium leading-[1.55]" id="infoAddress">
              Yasho Bhawan, New Friends Colony, New Delhi &mdash; 110025
            </div>
          </div>
        </div>

        <!-- Phone -->
        <div class="flex gap-3.5 items-start">
          <div class="w-[38px] h-[38px] flex-shrink-0 flex items-center justify-center
                      bg-white/[0.05] border border-white/10 rounded-[10px]">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="w-4 h-4 text-white/85">
              <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.13.96.37 1.9.72 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.91.35 1.85.59 2.81.72A2 2 0 0122 16.92z"/>
            </svg>
          </div>
          <div class="flex-1 min-w-0">
            <div class="text-[9px] font-bold tracking-[2px] uppercase text-white/40 mb-1">Phone</div>
            <div class="text-[14px] text-white font-medium leading-[1.55]">
              <a id="infoPhone" href="tel:18001027333"
                 class="text-white no-underline border-b border-white/20 hover:border-white transition-colors">
                180010ARDEE (18001027333)
              </a>
            </div>
          </div>
        </div>

        <!-- Email -->
        <div class="flex gap-3.5 items-start">
          <div class="w-[38px] h-[38px] flex-shrink-0 flex items-center justify-center
                      bg-white/[0.05] border border-white/10 rounded-[10px]">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="w-4 h-4 text-white/85">
              <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
              <polyline points="22,6 12,13 2,6"/>
            </svg>
          </div>
          <div class="flex-1 min-w-0">
            <div class="text-[9px] font-bold tracking-[2px] uppercase text-white/40 mb-1">Email</div>
            <div class="text-[14px] text-white font-medium leading-[1.55] break-all">
              <a id="infoEmail" href="mailto:contactus@theardeeschool.com"
                 class="text-white no-underline border-b border-white/20 hover:border-white transition-colors">
                contactus@theardeeschool.com
              </a>
            </div>
          </div>
        </div>

        <!-- Website -->
        <div class="flex gap-3.5 items-start">
          <div class="w-[38px] h-[38px] flex-shrink-0 flex items-center justify-center
                      bg-white/[0.05] border border-white/10 rounded-[10px]">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="w-4 h-4 text-white/85">
              <circle cx="12" cy="12" r="10"/>
              <line x1="2" y1="12" x2="22" y2="12"/>
              <path d="M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/>
            </svg>
          </div>
          <div class="flex-1 min-w-0">
            <div class="text-[9px] font-bold tracking-[2px] uppercase text-white/40 mb-1">Website</div>
            <div class="text-[14px] text-white font-medium leading-[1.55]">
              <a id="infoWebsite" href="https://theardeeschool.com" target="_blank" rel="noopener"
                 class="text-white no-underline border-b border-white/20 hover:border-white transition-colors">
                theardeeschool.com &rarr;
              </a>
            </div>
          </div>
        </div>

      </div>

      <!-- Office hours -->
      <div class="mt-7 p-[18px_20px] bg-white/[0.04] border border-white/[0.08] rounded-xl">
        <div class="flex items-center gap-1.5 text-[9px] font-bold tracking-[2px] uppercase
                    text-school-red mb-2">
          <span class="w-[5px] h-[5px] rounded-full bg-school-red"></span>
          Office Hours
        </div>
        <div class="text-[13px] text-white/85 leading-[1.65]">
          Monday to Friday<br>8:00 AM &mdash; 4:00 PM IST
        </div>
      </div>
    </aside>


    <!-- ── RIGHT — Form card ── -->
    <section class="bg-white border border-[#e8e4dc] rounded-3xl p-12 max-md:p-8
                    shadow-[0_16px_48px_rgba(13,42,66,0.06)] relative overflow-hidden">

      <!-- Form -->
      <div id="formWrap">
        <div class="flex items-center gap-2 text-[10px] font-bold tracking-[2.5px] uppercase
                    text-school-red mb-3">
          <span class="w-[18px] h-px bg-school-red flex-shrink-0"></span>
          Send Us a Message
        </div>
        <h2 class="font-display text-[32px] font-light text-ardee leading-[1.1] tracking-[-0.5px] mb-2">
          We'd love to <em class="italic text-ink-mid">hear from you</em>.
        </h2>
        <p class="text-[14px] text-ink-light font-light mb-8 leading-[1.6]">
          Fill out the form &mdash; an admissions counsellor will respond within two working days.
        </p>

        <form id="contactForm" novalidate>

          <!-- Name row -->
          <div class="grid grid-cols-2 gap-3.5 mb-3.5 max-sm:grid-cols-1">
            <div class="flex flex-col gap-1.5">
              <label class="text-[10px] font-bold tracking-[1.5px] uppercase text-ardee" for="firstName">
                First Name <span class="text-school-red">*</span>
              </label>
              <input class="field-input" type="text" id="firstName" name="firstName"
                     placeholder="Your first name" autocomplete="given-name" required>
              <span class="field-error" id="err-firstName">Please enter your first name</span>
            </div>
            <div class="flex flex-col gap-1.5">
              <label class="text-[10px] font-bold tracking-[1.5px] uppercase text-ardee" for="lastName">
                Last Name
              </label>
              <input class="field-input" type="text" id="lastName" name="lastName"
                     placeholder="Your last name" autocomplete="family-name">
            </div>
          </div>

          <!-- Email + Phone row -->
          <div class="grid grid-cols-2 gap-3.5 mb-3.5 max-sm:grid-cols-1">
            <div class="flex flex-col gap-1.5">
              <label class="text-[10px] font-bold tracking-[1.5px] uppercase text-ardee" for="email">
                Email <span class="text-school-red">*</span>
              </label>
              <input class="field-input" type="email" id="email" name="email"
                     placeholder="you@example.com" autocomplete="email" required>
              <span class="field-error" id="err-email">Please enter a valid email</span>
            </div>
            <div class="flex flex-col gap-1.5">
              <label class="text-[10px] font-bold tracking-[1.5px] uppercase text-ardee" for="phone">
                Phone <span class="text-school-red">*</span>
              </label>
              <input class="field-input" type="tel" id="phone" name="phone"
                     placeholder="+91 98XXX XXXXX" autocomplete="tel" required>
              <span class="field-error" id="err-phone">Please enter your phone number</span>
            </div>
          </div>

          <!-- Campus select -->
          <div class="flex flex-col gap-1.5 mb-3.5">
            <label class="text-[10px] font-bold tracking-[1.5px] uppercase text-ardee" for="campus">
              Campus of Interest <span class="text-school-red">*</span>
            </label>
            <div class="select-wrap">
              <select class="field-input" id="campus" name="campus" required>
                <option value="">Select a campus</option>
                <option value="nfc">New Friends Colony &mdash; K&ndash;12, New Delhi</option>
                <option value="goa">Goa &mdash; K&ndash;12, Sangolda, Bardez</option>
                <option value="noida">Noida &mdash; Montessori House, Sector 100</option>
                <option value="munirka">Munirka &mdash; Montessori House, New Delhi</option>
                <option value="gurugram">Gurugram &mdash; Montessori House (Coming Soon)</option>
                <option value="ttc">Teacher Training Centre &mdash; All Campuses</option>
                <option value="general">General Enquiry &mdash; Not sure yet</option>
              </select>
            </div>
            <span class="field-error" id="err-campus">Please select a campus</span>
          </div>

          <!-- Enquiry type chips -->
          <div class="flex flex-col gap-2 mb-3.5">
            <label class="text-[10px] font-bold tracking-[1.5px] uppercase text-ardee">
              Enquiry Type <span class="text-school-red">*</span>
            </label>
            <div class="flex flex-wrap gap-2" role="radiogroup" aria-label="Enquiry type">
              <label class="chip">
                <input type="radio" name="enquiryType" value="admissions" required checked>
                <span class="chip-label">Admissions</span>
              </label>
              <label class="chip">
                <input type="radio" name="enquiryType" value="visit">
                <span class="chip-label">Schedule a Visit</span>
              </label>
              <label class="chip">
                <input type="radio" name="enquiryType" value="prospectus">
                <span class="chip-label">Prospectus</span>
              </label>
              <label class="chip">
                <input type="radio" name="enquiryType" value="careers">
                <span class="chip-label">Careers</span>
              </label>
              <label class="chip">
                <input type="radio" name="enquiryType" value="other">
                <span class="chip-label">Other</span>
              </label>
            </div>
          </div>

          <!-- Message -->
          <div class="flex flex-col gap-1.5 mb-3.5">
            <label class="text-[10px] font-bold tracking-[1.5px] uppercase text-ardee" for="message">
              Message <span class="text-school-red">*</span>
            </label>
            <textarea class="field-input" id="message" name="message" required
                      placeholder="Tell us about your enquiry &mdash; child's age, current school, programme of interest, or anything else relevant."></textarea>
            <span class="field-error" id="err-message">Please share a few details about your enquiry</span>
          </div>

          <!-- Consent -->
          <label class="flex items-start gap-2.5 mb-6 text-[12px] text-ink-light leading-[1.55] cursor-pointer">
            <input type="checkbox" id="consent" name="consent" required
                   class="mt-0.5 flex-shrink-0 accent-ardee cursor-pointer">
            <span>
              I agree to The Ardee School contacting me about my enquiry. I understand my data will be handled per the
              <a href="#" class="text-ardee font-medium no-underline border-b border-ardee/20 hover:border-ardee transition-colors">Privacy Policy</a>.
            </span>
          </label>

          <!-- Submit row -->
          <div class="flex items-center justify-between gap-4 flex-wrap max-sm:flex-col max-sm:items-stretch">
            <button type="submit" id="submitBtn"
                    class="inline-flex items-center gap-2 bg-school-red text-white text-[14px] font-semibold
                           px-7 py-[14px] rounded-full cursor-pointer font-sans
                           shadow-[0_6px_24px_rgba(153,39,35,0.32)] border border-white/15
                           transition-all duration-250 hover:bg-school-red-soft hover:-translate-y-px
                           hover:shadow-[0_8px_28px_rgba(153,39,35,0.4)]
                           disabled:opacity-50 disabled:cursor-not-allowed disabled:translate-y-0
                           max-sm:justify-center">
              Send Enquiry
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" class="w-3.5 h-3.5">
                <path d="M5 12h14M12 5l7 7-7 7"/>
              </svg>
            </button>
            <span class="text-[11px] text-ink-light tracking-[0.2px] max-sm:text-center">
              Response within <strong class="text-ardee font-semibold">48 hours</strong> &middot; Mon&ndash;Fri
            </span>
          </div>

        </form>
      </div>

      <!-- ── Success state ── -->
      <div class="success-wrap" id="successWrap">
        <div class="w-[72px] h-[72px] mx-auto mb-6 rounded-full flex items-center justify-center
                    bg-emerald-50 border border-emerald-200/60">
          <svg viewBox="0 0 24 24" fill="none" stroke="#3b9d4d" stroke-width="3"
               stroke-linecap="round" stroke-linejoin="round" class="w-[30px] h-[30px]">
            <polyline points="20 6 9 17 4 12"/>
          </svg>
        </div>
        <h2 class="font-display text-[32px] font-light text-ardee leading-[1.15] tracking-[-0.5px] mb-3">
          Thank you, <em class="italic text-school-red" id="successName">there</em>.
        </h2>
        <p class="text-[14px] text-ink-mid font-light leading-[1.7] max-w-[420px] mx-auto mb-6">
          Your enquiry has been received. An admissions counsellor from
          <strong id="successCampus" class="text-ardee font-semibold">The Ardee School</strong>
          will respond within 48 hours.
        </p>
        <div class="inline-flex items-center gap-2 bg-paper border border-[#e8e4dc] rounded-[10px]
                    px-[18px] py-[10px] text-[12px] text-ink-mid mb-7">
          Reference: <strong id="successRef" class="text-ardee font-semibold ml-1">ARD&ndash;0000</strong>
        </div>
        <div class="flex items-center justify-center gap-3 flex-wrap">
          <button onclick="resetForm()"
                  class="inline-flex items-center gap-2 bg-transparent text-ardee text-[13px] font-semibold
                         px-[22px] py-[11px] rounded-full border-[1.5px] border-ardee cursor-pointer font-sans
                         transition-all duration-200 hover:bg-ardee hover:text-white">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" class="w-3.5 h-3.5">
              <polyline points="23 4 23 10 17 10"/><path d="M20.49 15A9 9 0 11 18 5.64L23 10"/>
            </svg>
            Send another enquiry
          </button>
          <a href="index.html"
             class="inline-flex items-center gap-2 bg-school-red text-white text-[13px] font-semibold
                    px-[22px] py-[11px] rounded-full no-underline border border-white/15
                    shadow-[0_4px_20px_rgba(153,39,35,0.3)] transition-all duration-200
                    hover:bg-school-red-soft hover:-translate-y-px">
            Back to Home
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" class="w-3 h-3">
              <path d="M5 12h14M12 5l7 7-7 7"/>
            </svg>
          </a>
        </div>
      </div>

    </section>
  </div>


  <!-- ── Quick contact strip ── -->
  <div class="grid grid-cols-3 max-md:grid-cols-1 gap-8 max-md:gap-4
              bg-[#fafafa] border border-[#e8e4dc] rounded-[18px] px-10 py-8
              max-md:px-6 max-md:py-6">

    <a class="quick-item flex items-center gap-4 rounded-xl px-4 py-3 no-underline"
       id="quickPhone" href="tel:18001027333">
      <div class="w-[42px] h-[42px] flex-shrink-0 rounded-[11px] bg-ardee flex items-center justify-center">
        <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" class="w-[18px] h-[18px]">
          <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.13.96.37 1.9.72 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.91.35 1.85.59 2.81.72A2 2 0 0122 16.92z"/>
        </svg>
      </div>
      <div class="flex flex-col gap-0.5">
        <span class="text-[9px] font-bold tracking-[1.8px] uppercase text-ink-light">Call Us</span>
        <span class="text-[13px] font-semibold text-ardee hover:text-school-red transition-colors"
              id="quickPhoneText">180010ARDEE</span>
      </div>
    </a>

    <a class="quick-item flex items-center gap-4 rounded-xl px-4 py-3 no-underline"
       id="quickEmail" href="mailto:contactus@theardeeschool.com">
      <div class="w-[42px] h-[42px] flex-shrink-0 rounded-[11px] bg-ardee flex items-center justify-center">
        <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" class="w-[18px] h-[18px]">
          <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
          <polyline points="22,6 12,13 2,6"/>
        </svg>
      </div>
      <div class="flex flex-col gap-0.5">
        <span class="text-[9px] font-bold tracking-[1.8px] uppercase text-ink-light">Email Us</span>
        <span class="text-[13px] font-semibold text-ardee hover:text-school-red transition-colors break-all"
              id="quickEmailText">contactus@theardeeschool.com</span>
      </div>
    </a>

    <a class="quick-item flex items-center gap-4 rounded-xl px-4 py-3 no-underline"
       id="quickMap" href="#" target="_blank" rel="noopener">
      <div class="w-[42px] h-[42px] flex-shrink-0 rounded-[11px] bg-ardee flex items-center justify-center">
        <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" class="w-[18px] h-[18px]">
          <polygon points="1 6 1 22 8 18 16 22 23 18 23 2 16 6 8 2 1 6"/>
          <line x1="8" y1="2" x2="8" y2="18"/>
          <line x1="16" y1="6" x2="16" y2="22"/>
        </svg>
      </div>
      <div class="flex flex-col gap-0.5">
        <span class="text-[9px] font-bold tracking-[1.8px] uppercase text-ink-light">Find Us</span>
        <span class="text-[13px] font-semibold text-ardee hover:text-school-red transition-colors">Open in Google Maps &rarr;</span>
      </div>
    </a>

  </div>

</main>


<script>
(function () {

  /* ── CAMPUS DATA ── */
  const CAMPUSES = {
    nfc: {
      tag: 'K-12 School',
      title: 'New Friends <em class="italic text-white/60">Colony</em>',
      loc: 'The flagship Ardee campus &mdash; Cambridge IGCSE &amp; A Level pathways since 2003.',
      address: 'Yasho Bhawan, New Friends Colony, New Delhi &mdash; 110025',
      phone: '180010ARDEE (18001027333)', phoneRaw: '18001027333',
      email: 'contactus_nfc@theardeeschool.com',
      website: 'nfc.theardeeschool.com', websiteFull: 'https://nfc.theardeeschool.com',
      map: 'https://maps.app.goo.gl/?q=Ardee+School+New+Friends+Colony',
      shortName: 'New Friends Colony',
    },
    goa: {
      tag: 'K-12 School',
      title: 'Ardee <em class="italic text-white/60">Goa</em>',
      loc: 'The coastal Ardee campus &mdash; Cambridge IGCSE &amp; A Level by the Arabian Sea.',
      address: '193, Bella Vista Vaddo, Sangolda, Bardez, Goa &mdash; 403511',
      phone: '180010ARDEE (18001027333)', phoneRaw: '18001027333',
      email: 'contactusgoa@theardeeschool.com',
      website: 'goa.theardeeschool.com', websiteFull: 'https://goa.theardeeschool.com',
      map: 'https://maps.app.goo.gl/m9yCKiAqhyj9QLR96',
      shortName: 'Ardee Goa',
    },
    noida: {
      tag: 'Montessori House',
      title: 'Ardee <em class="italic text-white/60">Noida</em>',
      loc: 'Pure Montessori for early years, in Sector 100.',
      address: 'Lotus Boulevard, 3C Complex, Sector 100, Noida &mdash; 201301',
      phone: '180010ARDEE (18001027333)', phoneRaw: '18001027333',
      email: 'contactus_noida@theardeeschool.com',
      website: 'noida.theardeeschool.com', websiteFull: 'https://noida.theardeeschool.com',
      map: 'https://maps.app.goo.gl/?q=Ardee+School+Noida+Sector+100',
      shortName: 'Ardee Noida',
    },
    munirka: {
      tag: 'Montessori House',
      title: 'Ardee <em class="italic text-white/60">Munirka</em>',
      loc: 'Pure Montessori in central Delhi.',
      address: 'Munirka, New Delhi',
      phone: '180010ARDEE (18001027333)', phoneRaw: '18001027333',
      email: 'contactus_munirka@theardeeschool.com',
      website: 'theardeeschool.com', websiteFull: 'https://theardeeschool.com',
      map: 'https://maps.app.goo.gl/?q=Ardee+Montessori+Munirka',
      shortName: 'Ardee Munirka',
    },
    gurugram: {
      tag: 'Montessori House · Coming Soon',
      title: 'Ardee <em class="italic text-white/60">Gurugram</em>',
      loc: 'Our newest Montessori House &mdash; opening soon.',
      address: 'Gurugram &mdash; details to be announced',
      phone: '180010ARDEE (18001027333)', phoneRaw: '18001027333',
      email: 'contactus_ggm@theardeeschool.com',
      website: 'theardeeschool.com', websiteFull: 'https://theardeeschool.com',
      map: 'https://maps.app.goo.gl/?q=Gurugram',
      shortName: 'Ardee Gurugram',
    },
    ttc: {
      tag: 'Teacher Training Centre',
      title: 'Ardee Teacher <em class="italic text-white/60">Training Centre</em>',
      loc: 'Educator certification across the Ardee Schools network.',
      address: 'Across all Ardee campuses &middot; In-person &amp; hybrid cohorts',
      phone: '180010ARDEE (18001027333)', phoneRaw: '18001027333',
      email: 'training@theardeeschool.com',
      website: 'theardeeschool.com', websiteFull: 'https://theardeeschool.com',
      map: 'https://maps.app.goo.gl/?q=The+Ardee+School',
      shortName: 'Ardee Teacher Training Centre',
    },
    general: {
      tag: 'General Enquiry',
      title: 'All <em class="italic text-white/60">Campuses</em>',
      loc: 'Five campuses across India &mdash; reach the right team for your enquiry.',
      address: 'Yasho Bhawan, New Friends Colony, New Delhi &mdash; 110025',
      phone: '180010ARDEE (18001027333)', phoneRaw: '18001027333',
      email: 'contactus@theardeeschool.com',
      website: 'theardeeschool.com', websiteFull: 'https://theardeeschool.com',
      map: 'https://maps.app.goo.gl/?q=The+Ardee+School',
      shortName: 'The Ardee School',
    },
  };

  /* ── Populate info panel ── */
  function populateInfo(key) {
    const d = CAMPUSES[key] || CAMPUSES.general;
    document.getElementById('infoTag').textContent = d.tag;
    document.getElementById('infoCampus').innerHTML = d.title;
    document.getElementById('infoLoc').innerHTML = d.loc;
    document.getElementById('infoAddress').innerHTML = d.address;

    const ph = document.getElementById('infoPhone');
    ph.textContent = d.phone; ph.href = 'tel:' + d.phoneRaw;

    const em = document.getElementById('infoEmail');
    em.textContent = d.email; em.href = 'mailto:' + d.email;

    const wb = document.getElementById('infoWebsite');
    wb.innerHTML = d.website + ' &rarr;'; wb.href = d.websiteFull;

    // Quick strip
    document.getElementById('quickPhone').href = 'tel:' + d.phoneRaw;
    document.getElementById('quickPhoneText').textContent = d.phone;
    document.getElementById('quickEmail').href = 'mailto:' + d.email;
    document.getElementById('quickEmailText').textContent = d.email;
    document.getElementById('quickMap').href = d.map;

    // Pre-fill dropdown
    const sel = document.getElementById('campus');
    if (sel) sel.value = key;
  }

  /* ── Init from URL param ── */
  const urlParam = (new URLSearchParams(window.location.search)).get('campus');
  const initCampus = (urlParam && CAMPUSES[urlParam]) ? urlParam : 'general';
  populateInfo(initCampus);

  document.getElementById('campus').addEventListener('change', function (e) {
    populateInfo(e.target.value || 'general');
  });

  /* ── Form validation ── */
  function validate() {
    let ok = true;
    const rules = [
      { id: 'firstName', test: v => v.trim().length >= 1 },
      { id: 'email',     test: v => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v.trim()) },
      { id: 'phone',     test: v => v.trim().replace(/\D/g,'').length >= 7 },
      { id: 'campus',    test: v => v.length > 0 },
      { id: 'message',   test: v => v.trim().length >= 10 },
    ];
    rules.forEach(r => {
      const el = document.getElementById(r.id);
      const err = document.getElementById('err-' + r.id);
      if (!el) return;
      const valid = r.test(el.value);
      el.classList.toggle('error', !valid);
      if (err) err.classList.toggle('show', !valid);
      if (!valid) ok = false;
    });

    const consent = document.getElementById('consent');
    if (consent && !consent.checked) {
      ok = false;
      consent.parentElement.style.color = '#992723';
    } else if (consent) {
      consent.parentElement.style.color = '';
    }
    return ok;
  }

  /* ── Live error clear ── */
  ['firstName','email','phone','campus','message'].forEach(id => {
    const el = document.getElementById(id);
    if (!el) return;
    ['input','change'].forEach(ev => el.addEventListener(ev, () => {
      el.classList.remove('error');
      const err = document.getElementById('err-' + id);
      if (err) err.classList.remove('show');
    }));
  });

  /* ── Form submit ── */
  document.getElementById('contactForm').addEventListener('submit', function (e) {
    e.preventDefault();
    if (!validate()) {
      const first = document.querySelector('.error');
      if (first) first.scrollIntoView({ behavior: 'smooth', block: 'center' });
      return;
    }

    const btn = document.getElementById('submitBtn');
    const orig = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = 'Sending&hellip;';

    setTimeout(() => {
      const firstName = document.getElementById('firstName').value.trim();
      const campusKey = document.getElementById('campus').value;
      const campusData = CAMPUSES[campusKey] || CAMPUSES.general;

      document.getElementById('successName').textContent = firstName || 'there';
      document.getElementById('successCampus').textContent = campusData.shortName;
      document.getElementById('successRef').textContent =
        'ARD-' + Math.random().toString(36).substring(2,6).toUpperCase() +
        '-' + new Date().getTime().toString().slice(-4);

      document.getElementById('formWrap').style.display = 'none';
      document.getElementById('successWrap').classList.add('show');
      window.scrollTo({ top: 0, behavior: 'smooth' });

      btn.disabled = false;
      btn.innerHTML = orig;
    }, 700);
  });

  /* ── Reset form ── */
  window.resetForm = function () {
    document.getElementById('contactForm').reset();
    const def = document.querySelector('input[name="enquiryType"][value="admissions"]');
    if (def) def.checked = true;
    document.querySelectorAll('.error').forEach(el => el.classList.remove('error'));
    document.querySelectorAll('.field-error.show').forEach(el => el.classList.remove('show'));
    populateInfo(initCampus);
    document.getElementById('successWrap').classList.remove('show');
    document.getElementById('formWrap').style.display = '';
    window.scrollTo({ top: 0, behavior: 'smooth' });
  };

  console.log('%c⌘ The Ardee School — Contact', 'color:#992723;font-weight:bold;font-size:13px');
  console.log('Pre-fill via URL: ?campus=nfc | goa | noida | munirka | gurugram | ttc | general');

})();
</script>


<?php get_footer();?>