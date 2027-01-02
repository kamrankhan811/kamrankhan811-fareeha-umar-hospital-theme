# FUH – Fareeha Umar Hospital & Maternity Home theme (v1.1.0)

Lightweight custom WordPress theme. No page builder, no jQuery, self-hosted Poppins font (400–800; H1 48px/600, H2 35.2px/700, body 17px, buttons 800), 3-slide hero slider (Customize > FUH Hospital Settings > Hero banner / Hero slider).

## Install
1. WordPress 6.3+ (latest recommended), PHP 7.4+.
2. Appearance > Themes > Add New > Upload Theme > `fareeha-umar-hospital.zip` > Activate.
3. On activation the theme creates (only once, never overwriting existing pages):
   - Pages: Home (front page), About Us, Our Services, Our Doctors, Book An Appointment, Contact Us, FAQs, Gallery, Health Articles (blog), Privacy Policy, with SEO titles/descriptions from the content brief.
   - 15 Services (6 shown on the homepage). Normal Delivery, C-Section, General Medicine, Laboratory, Blood Bank and Pharmacy are **drafts** until each department confirms scope.
   - Doctors: Dr. Fareeha Umar (with photo) and Dr. Umar Farooq (leadership).
   - Primary and Footer menus.
4. Settings > Permalinks: choose "Post name" and Save (also refreshes URLs).

## Where to edit
| What | Where |
|---|---|
| Logo | Appearance > Customize > Site Identity |
| Hospital name, contact, WhatsApp, map, hero, trust indicators, OPD timings, socials, footer, SEO, GA4 | Appearance > Customize > **FUH Hospital Settings** |
| Services | Services (icon + "show on homepage" in the sidebar box) |
| Doctors | Doctors (designation, qualifications, PMDC, timings, leadership, bookable) |
| Appointment requests | Appointments (status, staff note, call/WhatsApp buttons, pending counter) |
| Per-page SEO | "SEO (FUH)" box under each page/service/doctor (hidden when Rank Math/Yoast is active) |
| FAQs | FAQs page: one Details block per question (auto FAQ schema) |
| Gallery | Gallery page: Gallery block |

## Appointment system
Nonce (CSRF), honeypot, 3-second time trap, 5 requests/hour/IP, server-side validation, closed weekday (Sunday) blocked in browser and server, date limited to today..+60 days. Records are private posts (Editors/Admins only). Email goes to the address in Customize > Appointments (default: admin email) – configure SMTP (e.g. WP Mail SMTP) so mail is delivered.

## Before launch – replace placeholders
- [x] Official logo mark (assets/images/logo-mark.webp; also favicon). A full logo can be uploaded in Site Identity.
- [x] Phone/WhatsApp +92 300 6829575, email info@fareehaumarhospital.com, address confirmed
- [ ] Social media URLs (icons are hidden until set)
- [ ] Verified Google Maps embed URL + latitude/longitude
- [ ] Real hospital building photo (current one is cropped from the mockup)
- [ ] PHC licence number on About Us; verify "30-bedded" and "1st private hospital" claims
- [ ] Doctor qualifications and PMDC numbers
- [ ] Medical reviewer approval of clinical copy (Pediatrics, Urology, Orthopedics, ENT text is new)
- [ ] Hero/gallery images are AI-generated; replace with real photos when available
- [ ] Install Rank Math (optional), SSL, backups, login protection; submit sitemap to Search Console

## Structure
`inc/` helpers, icons, theme-setup, post-types, enqueue, customizer, appointments, seo, starter-content ·
`templates/` about, services, doctors, appointment, contact, faq, gallery ·
`template-parts/` hero, trust-indicators, services, service-card, leadership, doctor-card, hospital-info, appointment-form, appointment-band, page-hero

## Repository layout
- `fareeha-umar-hospital/` the WordPress theme (zip this folder to install).
- `docs/` static HTML preview, served by GitHub Pages.
