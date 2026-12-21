@php
    $siteTheme = \App\Support\SiteTheme::settings();
    $siteThemeCss = \App\Support\SiteTheme::cssVariables($siteTheme);
    $siteThemeFontUrl = \App\Support\SiteTheme::extraGoogleFontsUrl($siteTheme);
@endphp
@if ($siteThemeFontUrl)
<link href="{{ $siteThemeFontUrl }}" rel="stylesheet" media="print" onload="this.media='all'">
<noscript><link href="{{ $siteThemeFontUrl }}" rel="stylesheet"></noscript>
@endif
<style id="site-theme">
{!! $siteThemeCss !!}

/* ============================================================
   Tema Website Publik (otomatis dari Pengaturan Website)
   ============================================================ */
html {
    font-size: var(--site-font-size, 16px) !important;
}

body {
    font-family: var(--site-font, "Open Sans", sans-serif) !important;
}

h1, h2, h3, h4, h5, h6,
#header .logo h1,
#hero .btn-get-started,
.section-title h2,
.section-heading h2,
.sambutan .sambutan-title,
.sambutan .card-nama h4,
.about .icon-boxes > h3,
.about .icon-box .title,
.jurusan-title,
.event-title,
.event-day,
.gambar-berita .row.mb-4 h4,
.gambar-berita .container > .row:not(.mb-4) > .col-md-4 .card-title,
.testimonials .testimonial-item h3,
.portfolio .portfolio-item .portfolio-info h4,
.contact .info-box h3,
#footer .footer-contact h3,
#footer .footer-top h4,
#footer .footer-media-title,
.nav-menu a {
    font-family: var(--site-heading-font, "Poppins", sans-serif) !important;
}

.faq .faq-list a,
#footer .footer-top .footer-contact p,
.jurusaneventcontainer {
    font-family: var(--site-font, "Open Sans", sans-serif) !important;
}

.more-btn,
#hero .hero-btn,
.contact .php-email-form button[type="submit"],
.btn-berita,
.jurusan-btn,
input[type="submit"],
input[type="button"] {
    font-family: var(--site-heading-font, "Poppins", sans-serif) !important;
}

::selection {
    background: var(--site-accent, #ff5821);
    color: var(--site-accent-contrast, #ffffff);
}

/* Top bar */
#topbar {
    background: linear-gradient(90deg, var(--site-topbar-bg, #241814), var(--site-topbar-bg-alt, #3d2a21)) !important;
    color: var(--site-topbar-muted, rgba(255, 255, 255, 0.8)) !important;
}

#topbar .contact-info a,
#topbar .social-links a {
    color: var(--site-topbar-text, #ffffff) !important;
}

#topbar .contact-info a:hover,
#topbar .social-links a:hover {
    color: var(--site-accent, #ff5821) !important;
}

#topbar .contact-info i {
    color: var(--site-accent, #ff5821) !important;
}

#topbar .marquee-text {
    color: var(--site-topbar-text, #ffd9c9) !important;
}

/* Menu bar / Header */
#header {
    background: var(--site-navbar-bg, #ffffff) !important;
    border-bottom: 1px solid var(--site-navbar-border, rgba(75, 61, 55, 0.1));
    box-shadow: var(--site-navbar-shadow, 0 8px 30px rgba(42, 28, 22, 0.08)) !important;
}

#header .logo h1 a,
#header .logo h1 a:hover {
    color: var(--site-navbar-text, #3a2a23) !important;
}

.nav-menu a {
    color: var(--site-navbar-text, #4b3d37) !important;
    font-size: var(--site-nav-font-size, 14px) !important;
}

.nav-menu a:hover,
.nav-menu .active > a,
.nav-menu li:hover > a {
    background: var(--site-navbar-hover-bg, rgba(255, 88, 33, 0.12)) !important;
    color: var(--site-navbar-hover-color, #ff5821) !important;
}

.nav-menu .drop-down > ul {
    background: #ffffff !important;
    border-color: rgba(20, 14, 11, 0.08) !important;
    box-shadow: 0 18px 40px rgba(20, 14, 11, 0.16) !important;
}

.nav-menu .drop-down ul a {
    color: #473d3a !important;
    background: transparent !important;
    font-family: var(--site-font, "Open Sans", sans-serif) !important;
    font-size: 14px !important;
}

.nav-menu .drop-down ul a:hover,
.nav-menu .drop-down ul .active > a,
.nav-menu .drop-down ul li:hover > a {
    color: var(--site-accent-ink, #ff5821) !important;
    background: var(--site-accent-tint, #fff3ee) !important;
}

/* Tautan teks memakai varian aksen yang tetap terbaca di latar terang */
a {
    color: var(--site-accent-ink, #ff5821);
}

a:hover {
    color: var(--site-accent, #ff5821);
}
</style>
