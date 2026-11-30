# Duke Ahn MD — Live Website Audit

Audit date: **27 November 2026 (Asia/Kolkata)**. Reference: [dukeahnmd.com](https://dukeahnmd.com/). Deliverable scope: discovery and documentation only. No theme, WordPress core, plugin, configuration, content, or database changes were made for this task.

## 1. Scope, evidence, and confidence

The reference is a WordPress website with six main navigation pages **including Home**, plus a substantial patient-education library. Recreating only the menu pages would omit existing public content and incoming article URLs.

Coverage: **6 main pages + 12 category archives + 128 articles = 146 public content URLs**, all returning HTTP 200 during this audit. The media inventory contains **388 image/document URLs**, including responsive candidates and six first-party PDFs. Appendices A–C preserve the complete discovered article, asset, and outbound-link inventories.

Evidence used:

- Direct HTTPS requests to every URL in the public page, post, and category sitemaps; public REST metadata was used to reconcile titles, IDs, categories, and templates.
- Review of the actual HTML, linked stylesheets, inline styles, scripts, media references, link targets, and HTTP response content types.
- Chromium rendering and screenshot review of all six navigation pages at **1440 × 1000**, **768 × 1024**, and **390 × 844** CSS-pixel viewports. Home was additionally checked at **1024 × 768** and **320 × 740**. A separate touch/mobile-emulation session checked the menu and layout.
- Additional browser layout checks of Joint Diseases, Knee Arthroscopy, Arthritis of the Hand, and Body Mass Index Calculator at the same desktop/tablet/mobile widths. Other article/category URLs received source/HTTP inspection, not individual screenshot review.
- Computed browser styles and element dimensions, rather than an invented palette or a design inferred from filenames.
- Direct interaction checks, including mobile-menu opening/closing, a carousel indicator, scrolling, the address disclosure, and the accessibility launcher.

Status terminology:

| Term | Meaning |
| --- | --- |
| Observed | Present in fetched source or the rendered reference during this audit. |
| Browser verified | The interaction or appearance was exercised in Chromium. |
| Source-defined | Code specifies behavior, but the ordinary live-session test did not establish that it worked. |
| Needs verification | Requires content-owner confirmation, an approved replacement, or a further external-service check. |
| HTTP 200 | A request succeeded; this alone does not establish correct content, video playback, an active affiliation, or a working authenticated service. |
| Request error | This audit environment could not complete the request; it is not proof of permanent removal. |

**Important runtime limitation:** a synchronous legacy accessibility script request to `physicians.argusmso.com` stalled the document parser. An ordinary browser session still reported `document.readyState = loading` after a **95-second DOM-ready wait**. This affected ready/load-dependent behavior. Layout measurements were taken after the main content, CSS, fonts, images, and footer had rendered. Failed initialization is recorded below rather than treating source-defined features as verified. Browser timing and total page heights can vary as resources arrive.

The inventories cover **publicly discoverable content**, not drafts, private pages, deleted content, or an authenticated administration export. No undiscovered page is assumed. Raw working captures and audit tooling were kept outside the repository; this document contains the durable URL inventory and findings.

Sources: [robots.txt](https://dukeahnmd.com/robots.txt), [sitemap index](https://dukeahnmd.com/wp-sitemap.xml), [page sitemap](https://dukeahnmd.com/wp-sitemap-posts-page-1.xml), [post sitemap](https://dukeahnmd.com/wp-sitemap-posts-post-1.xml), [category sitemap](https://dukeahnmd.com/wp-sitemap-taxonomies-category-1.xml), [public page metadata](https://dukeahnmd.com/wp-json/wp/v2/pages?per_page=100), [public post metadata](https://dukeahnmd.com/wp-json/wp/v2/posts?per_page=100), and [public category metadata](https://dukeahnmd.com/wp-json/wp/v2/categories?per_page=100).

## 2. Website page inventory

### 2.1 Main navigation pages

All six canonical URLs returned HTTP 200. The live template filenames describe the existing site; they are **not instructions to copy those templates or their dependencies into the new theme**.

| WP page ID | Menu/page name | Canonical URL | HTTP | Live template |
| --- | --- | --- | --- | --- |
| 8 | HOME | [https://dukeahnmd.com/](<https://dukeahnmd.com/>) | 200 | `template-custom.php` |
| 10 | OFFICE INFO | [https://dukeahnmd.com/office-info/](<https://dukeahnmd.com/office-info/>) | 200 | `office-info.php` |
| 13 | SPECIALIZED SERVICES | [https://dukeahnmd.com/specialized-services/](<https://dukeahnmd.com/specialized-services/>) | 200 | `specialized-services.php` |
| 15 | PHYSICIAN INFO | [https://dukeahnmd.com/physician-info/](<https://dukeahnmd.com/physician-info/>) | 200 | `physician-info.php` |
| 17 | INSURANCES & AFFILIATIONS | [https://dukeahnmd.com/insurances-affiliations/](<https://dukeahnmd.com/insurances-affiliations/>) | 200 | `insurances-affiliations.php` |
| 19 | CONTACT US | [https://dukeahnmd.com/contact-us/](<https://dukeahnmd.com/contact-us/>) | 200 | `contact-us.php` |

`/sitemap.xml` resolves to the WordPress sitemap index. REST endpoints, feeds, attachment files, and query-string aliases are supporting endpoints, not additional editorial pages. No separate public privacy-policy page appeared in the six-page sitemap/API inventory; the homepage links a privacy PDF instead.

### 2.2 Patient-education category archives

The Specialized Services page links these 12 categories in the order below. Each archive was requested and returned HTTP 200. The category article counts total 129 memberships because one article belongs to two categories; there are **128 distinct articles**.

| Category ID | Category | Canonical URL | Article count | HTTP |
| --- | --- | --- | --- | --- |
| 4 | En Español | [https://dukeahnmd.com/category/en-espanol/](<https://dukeahnmd.com/category/en-espanol/>) | 1 | 200 |
| 5 | Foot and Ankle | [https://dukeahnmd.com/category/foot-and-ankle/](<https://dukeahnmd.com/category/foot-and-ankle/>) | 3 | 200 |
| 6 | General | [https://dukeahnmd.com/category/general/](<https://dukeahnmd.com/category/general/>) | 2 | 200 |
| 7 | Joint Diseases | [https://dukeahnmd.com/category/joint-diseases/](<https://dukeahnmd.com/category/joint-diseases/>) | 37 | 200 |
| 1 | Orthopaedic Evaluation | [https://dukeahnmd.com/category/orthopaedic-evaluation/](<https://dukeahnmd.com/category/orthopaedic-evaluation/>) | 5 | 200 |
| 9 | Pediatrics | [https://dukeahnmd.com/category/pediatrics/](<https://dukeahnmd.com/category/pediatrics/>) | 2 | 200 |
| 10 | Sports Medicine | [https://dukeahnmd.com/category/sports-medicine/](<https://dukeahnmd.com/category/sports-medicine/>) | 9 | 200 |
| 11 | Surgery and Total Joint Replacement | [https://dukeahnmd.com/category/surgery-and-total-joint-replacement/](<https://dukeahnmd.com/category/surgery-and-total-joint-replacement/>) | 21 | 200 |
| 12 | Trauma | [https://dukeahnmd.com/category/trauma/](<https://dukeahnmd.com/category/trauma/>) | 3 | 200 |
| 13 | Your Hip | [https://dukeahnmd.com/category/your-hip/](<https://dukeahnmd.com/category/your-hip/>) | 30 | 200 |
| 14 | Your Knee | [https://dukeahnmd.com/category/your-knee/](<https://dukeahnmd.com/category/your-knee/>) | 15 | 200 |
| 15 | Your Shoulder | [https://dukeahnmd.com/category/your-shoulder/](<https://dukeahnmd.com/category/your-shoulder/>) | 1 | 200 |

These are actual category archive URLs, not twelve additional static WordPress Pages. The archive HTML lists article titles as links. No numbered archive-pagination links were found, including on the 37-article Joint Diseases archive; do not introduce a ten-post pagination assumption when reproducing it.

### 2.3 Individual patient-education articles

All **128 article URLs** were requested and returned HTTP 200. Appendix A lists every title, canonical URL, WordPress post ID, and category membership. Preserve the dated `/2016/12/.../` paths and numeric slug `/1495/` unless a separately approved redirect plan replaces them. Similarly named articles with suffixes such as `-2` are distinct public resources; do not silently merge them.

Article bodies contain headings, lists, diagrams, image captions, attribution, references, tables on some pages, and internal anchors. Category and single-article templates are part of the eventual build scope. In the browser, Knee Arthroscopy uses a breadcrumb chain of Home → Your Knee → article, while Arthritis of the Hand uses Home → Joint Diseases → article. Category links are a simple full-width vertical list rather than image cards. The page titled **Body Mass Index Calculator** contains instructions but no actual calculator controls; see the verification register.

## 3. Navigation, header, and footer

### 3.1 Primary navigation

The six items are a single level, with no submenu items in the inspected primary menu:

1. HOME → `/`
2. OFFICE INFO → `/office-info/`
3. SPECIALIZED SERVICES → `/specialized-services/`
4. PHYSICIAN INFO → `/physician-info/`
5. INSURANCES & AFFILIATIONS → `/insurances-affiliations/`
6. CONTACT US → `/contact-us/`

Desktop navigation has white uppercase labels on a **burgundy `#7a003d`** full-width strip. The current page and hover use **navy `#003e79`**. At 1440 px, the strip is 50 px high, with a centered content region. Links are 17 px; source rules reduce them to 16 px at widths up to 1170 px and 13 px up to 991 px. At widths below 768 px, a hamburger reveals a vertical menu using 15 px links. Menu open/close and `aria-expanded` changes were browser verified.

The mobile navigation bar also displays a small **Home** label. It is hardcoded in the shared header, including on interior pages; do not assume it is an accurate current-page breadcrumb.

### 3.2 Shared header

At 1440 px, from top to bottom:

| Region | Actual layout and measurements |
| --- | --- |
| Contact strip | Full-width navy `#003e79`; approximately 44 px high. Physician name/credential at left; office hours and phone at right, separated by white vertical rules. |
| Name/credential | Physician name is 19 px / weight 500; credential span is 15 px. The credential is inline on desktop and becomes a separate line on mobile. |
| Contact text | Monday–Friday, 8:00 AM–5:00 PM; phone `(562) 583-2250`. Desktop contact text is 17 px / weight 500. The phone is plain text in the inspected markup, not a `tel:` link. |
| Logo row | White background, 37 px top and bottom padding; about 151 px high including the image. The logo is the **ProHealth Partners** mark, not a newly invented Duke Ahn wordmark. Native logo image is 222 × 77 px, left-aligned in the centered container. |
| Navigation strip | Burgundy full-width strip beneath the logo row; six links in the original order. |

The main container is capped at **1170 px**, with 15 px inner gutters. At 1440 px the container begins at x = 135 px and its normal inner content at x = 150 px.

At 768 px, the name and contact information occupy separate centered rows; the logo and full desktop menu remain visible. Below 768 px, the logo row is hidden, the credential wraps, and a double-down chevron is provided to disclose contact information. Source JavaScript specifies a 500 ms slide toggle and closing on outside click. That disclosure did not respond in the ordinary stalled-initialization session.

Source code intends a sticky header on documents taller than 1400 px: scrolling hides the logo row and fixes `#sticky` at the top. In the ordinary live-session scroll test the header stayed static. This conditional, ready-dependent behavior must not be described as reliably working today.

### 3.3 Interior title band and breadcrumbs

Interior pages use a full-width navy title band after navigation. It has 60 px vertical padding on desktop and 30 px below 768 px. The title is 25 px, white, with the final portion bolded through a span. A Home-to-current-page breadcrumb sits at the right on desktop and centers below/with the title on mobile.

Contact Us incorrectly repeats the **Office Information** title and **Office Info** breadcrumb. Article and category pages also use the site's shared interior structure; their titles and contents must remain distinct from the main navigation pages.

### 3.4 Footer

The reference footer is a full-width **charcoal `#3a3a3a`** strip, with centered white copyright text naming Dr. Duke Ahn and the fixed year **2016**. The rendered paragraph is 18 px because of an inline override, despite a stylesheet rule specifying 17 px. It has 15 px vertical and 5 px horizontal padding; measured desktop height is about 56 px.

No footer navigation, social-media row, newsletter form, multi-column address section, or newly designed footer was observed. Cookie and accessibility interfaces are separate overlays, not footer content. Confirm whether the year should remain fixed before changing it during reconstruction.

Sources: the [homepage](https://dukeahnmd.com/), [Office Info](https://dukeahnmd.com/office-info/), and the [main stylesheet](https://dukeahnmd.com/wp-content/themes/dukeahn_original/css/main.css) with its later [style overrides](https://dukeahnmd.com/wp-content/themes/dukeahn_original/css/styleme.css).

## 4. Homepage section inventory — original order

**There is no top-of-page hero slider.** The page begins with the physician/office and telehealth/Mako content. The three-image carousel is near the bottom, after the services and education lists.

The first major section is two columns on desktop. The sequence below describes those parallel columns explicitly; at mobile widths, the entire left column precedes the right column.

| Order | Section or component | Existing content, layout, and links |
| --- | --- | --- |
| 0 | Shared header | Contact strip → ProHealth logo row → six-item navigation. |
| 1 | Physician and services introduction | White section with 45 px vertical padding. Left/right grid proportions are 5/12 and 7/12 from 768 px upward. |
| 1L.1 | Physician identity | Name and credential, followed by a large portrait in a navy frame. The portrait is not a generic stock doctor image. |
| 1L.2 | Office information and hours | Two small blocks beneath the portrait, side by side on desktop; street address, city/ZIP, phone, fax, and weekday hours. |
| 1L.3 | Physician statement | Existing first-person quotation about improving quality of life and earning patient trust. Preserve the source wording during content migration; do not replace it with generic promotional copy. |
| 1L.4 | Certification badges | Two ABOS SVG seals: orthopaedic surgery and orthopaedic sports medicine. Both link to `https://mycertifiedorthopaedicsurgeon.org`. |
| 1L.5 | ProHealth membership | Existing ProHealth affiliation prose; external ProHealth website link; Notice of Privacy Practices PDF link. Preserve attribution, organization name, and original claim wording pending verification. |
| 1R.1 | Telehealth graphic | Raster notice containing COVID-19 messaging, the telehealth announcement, insurer coverage wording, the physician name, and phone. The text is embedded in the image, not separate HTML. It is not itself a linked appointment or video interface. |
| 1R.2 | Mako service block | Mako robot graphic and knee-replacement video card at left; description and a graphic-based Stryker learn-more link at right. |
| 1R.3 | Patient testimonials | Centered heading followed by three bordered cards: hip replacement at 13 days, hip replacement at 3 months, and PRP injections. Each opens an external YouTube URL from an icon; there are no embedded video players. |
| 1R.4 | Results disclaimer | Centered disclaimer below the testimonial cards covering individual outcomes and the absence of guaranteed results. Preserve it alongside the testimonials. |
| 2 | Full-width three-card call-to-action strip | Left to right: patient portal; appointment prompt; insurance prompt. Equal-width blue panels on desktop/tablet, stacked in that order below 768 px. Details below. |
| 3 | Specialized Services and Patient Education | Two columns at desktop widths of 992 px and above; stacked below 992 px. White background, 45 px section padding. Circular check icons introduce list items. |
| 4 | Three-image carousel | Centered image area inside the normal container, after the lists. Three indicators; source initially marks the **third slide** active. No previous/next arrows were present in this carousel's markup. |
| 5 | Shared footer | Charcoal copyright strip. |
| Overlay | Accessibility and cookie interfaces | Separate from the main reading order; their markup and runtime limitations are documented in section 8. |

### 4.1 Call-to-action strip

| Position | Background | Existing topic | Control and exact destination |
| --- | --- | --- | --- |
| Left | `#0054a8` | Harris CareTracker patient portal and access to medical information | **Log In** → `https://www.healthtracker.com/` |
| Middle | `#00488f` | Telephone appointment scheduling | **Call Now** → `https://dukeahnmd.com/contact-us/`; this is a page link, not a phone dialer. |
| Right | `#003e79` | Accepted insurance | **Learn More** → `https://dukeahnmd.com/insurances-affiliations/` |

Panels use document, calendar-check, and checkmark icons. They are table cells in the reference CSS, with 20 px padding and centered white text. At 1440 px each is 480 px wide; measured height is about 372 px. Mobile panels become blocks with 25 px vertical padding. Empty paragraphs in the appointment panel contribute to its spacing; do not assume button baselines are naturally aligned by a consistent component system.

The insurance panel names **Dr. Cohen**, whereas the rest of the site identifies Dr. Ahn. Preserve this finding for approval rather than silently substituting a name.

### 4.2 Services and education lists

- Services: sports medicine/arthroscopy for shoulder, knee, and ankle; PRP injections; stem cell injections; and a joint-reconstruction group with hip, knee, and unicompartmental knee replacement.
- The sports-medicine link goes to `/specialized-services/`. PRP links externally to the AAOS PRP article. The stem-cell link goes to an **articular cartilage restoration** article, which needs destination review.
- The homepage education shortcuts are Videos, Joint Diseases, Your Hip, Your Knee, Your Shoulder, and Orthopaedic Evaluation. **All six currently link to `/specialized-services/`**, not directly to a category or video anchor.
- Within each desktop services/education column, lists can occupy two 48%-width subcolumns. Below 768 px, these lists become full width. The right-hand education column retains a 50 px left-padding rule in `styleme.css`, which can make the stacked layout uneven.

### 4.3 Carousel content and presentation

| Slide order | Image | Caption topic |
| --- | --- | --- |
| 1 | `iStock-488845218-2.jpg` | Broad HMO/PPO and Medicare acceptance. |
| 2 | `iStock-512753571.jpg` | Same-day or next-day appointments for established patients. |
| 3, initially active | `iStock-543993570.jpg` | Practice history serving Long Beach and Los Alamitos; the copy uses a 15-year milestone. |

Images are full width inside a 2 px `#bdbdbd` border, with `object-fit: cover` and a 380 px maximum height. The caption is a bottom-left overlay: 40% width on desktop/tablet, 100% below 768 px, 20 px padding, and `rgba(0,0,0,0.4)` background. Heading color is `#a11058`; supporting copy is white. A 130 px bottom margin is declared on the outer carousel; floats and the wrapper's negative footer margin make actual visible spacing differ from that declaration.

The ordinary browser test verified switching to slide 1 through its indicator. The active slide did **not** advance during the timed observation; source defaults specify automatic cycling after window load. See section 8 for the distinction.

Source: [live homepage](https://dukeahnmd.com/).

## 5. Interior-page content inventory

### 5.1 Office Info and Contact Us

Both pages have substantially the same visible office content, but **different patient-information PDFs**. Keep both URLs in the migration inventory until their intended roles are confirmed.

Desktop layout is two half-width columns, becoming stacked below 992 px. Original content order by column:

| Left column | Right column |
| --- | --- |
| Appointment telephone heading and Los Alamitos phone | Appointment preparation list, including four PDF links |
| Nearby hospital, laboratory, and urgent-care list | Insurance card and government-issued photo ID |
| Office location and contact details | Co-pay/payment wording |
| Google Maps iframe | After-hours contact instructions |
| — | Languages: English and Spanish |
| — | Health information exchanges/laboratories: Quest Lab, Lab Corp, Path, Inc. |

Factual contact values currently published:

| Field | Original value |
| --- | --- |
| Physician | Duke Ahn, M.D. |
| Street | 3700 Katella Ave., Suite C |
| City / state / ZIP | Los Alamitos, CA, 90720 |
| Telephone | (562) 583-2250 |
| Fax | (562) 583-2254 |
| Hours | Monday–Friday, 8:00 AM–5:00 PM |

The four document purposes are patient information, financial policy, past medical history, and new-problem questionnaire. The intake-sheet filenames differ:

- Office Info: `Pt.-Information-Sheet-Dr.DukeAhn_compressed.pdf`.
- Contact Us: `Prohealth-Patient-InfoSheet-2016.pdf`.

All six unique first-party PDFs, including those shared by these pages and the homepage privacy notice, returned HTTP 200 with `application/pdf`; exact URLs are in the asset inventory. No local online appointment form, email form, online-payment checkout, or patient-record submission form was found on these pages.

The map targets the published street address through the Google Maps Embed place endpoint. It rendered during screenshot review. Its iframe is 100% wide and 260 px high, has inline `pointer-events: none`, and lacks a descriptive `title` attribute. Consequently, the visible map/Open in Maps control is not normally mouse/touch interactive through that iframe. The existing browser-visible API key is not copied into this document; any future embed must use the project's authorized key/configuration.

Sources: [Office Info](https://dukeahnmd.com/office-info/) and [Contact Us](https://dukeahnmd.com/contact-us/).

### 5.2 Specialized Services

Desktop has two half-width columns; below 992 px they stack in source order.

Left column, medical/surgical services:

- PRP and stem-cell links.
- Hip, knee, and unicompartmental knee reconstruction.
- Sports medicine and arthroscopy.
- Foot and ankle rehabilitation/surgery.
- Shoulder reconstruction/total shoulder replacement.
- Fractures and orthopaedic trauma.

Right column: an education introduction; three external YouTube links for the two hip-replacement recovery intervals and knee replacement at eight days; then all 12 category links listed in section 2.2. These category links are the route into the 128-article library. There is no separate on-site Videos page in the discovered page inventory.

Source: [Specialized Services](https://dukeahnmd.com/specialized-services/).

### 5.3 Physician Info

The interior title band is followed by a 5/12–7/12 presentation: physician identity, credential, and the same framed portrait at left; biography at right. These columns remain side by side at 768 px and stack below 768 px.

Preserve the existing biography as source content rather than drafting replacement prose. Its factual topics are Northwestern University Medical School; general-surgery internship and orthopaedic residency at the University of Alabama, Birmingham; a year of joint-biomechanics research; practice beginning in 1998; ABOS certification; AAOS fellowship; Qualified Medical Evaluator status; and hip/knee replacement plus knee/shoulder arthroscopy. Credentials and current professional status require owner verification before publication in the rebuilt site.

Source: [Physician Info](https://dukeahnmd.com/physician-info/).

### 5.4 Insurances & Affiliations

Three desktop columns become a single stack below 992 px. Original column grouping is important: PPOs/hospitals at left; IPAs in the middle; surgery centers, Covered CA, other affiliations, and coverage flags at right. Lists use outlined circular check icons; the PPO heading is bold dark red `#800000`, while the other section headings are black.

| Group | Names currently published, in source order |
| --- | --- |
| PPOs | AARP; Aetna; Blue Cross; Cigna; Health Net; Multiplan; Tricare; United Health Care. |
| Hospitals | Los Alamitos Medical Center; La Palma Intercommunity Hospital. |
| IPAs | Alamitos IPA; Alignment Health Plan; Angeles IPA; AppleCare IPA; Asian Community Medical Group; Associated Dignity Med Group; Brand New Day; Brookshire IPA; CA Pacific Physicians; Caremore; Global Care Medical Grp; Health Care LA IPA; Healthy New Life Medical Corporation; LA Care Health Plan; Lakewood IPA; Nexus IPA; Noble Mid-Orange County; Optum Care Network IPA; Orange County Physicians IPA; Prime Healthcare Services; St. Mary. |
| Surgery centers | Los Alamitos Surgical Center; MemorialCare Outpatient Surgical Center Long Beach; Unicare Surgery Center; Prime Surgical Center of Newport Beach. |
| Covered CA | Blue Shield; CalOptima; Health Net. |
| Other affiliations | Premier ACO; ProHealth Partners. |
| Coverage flags | Medicare: YES; Medical: NO. The second label is recorded as published; do not assume whether it means Medi-Cal. |

Not every name is linked: AARP, Asian Community Medical Group, Associated Dignity Med Group, Healthy New Life Medical Corporation, and Orange County Physicians IPA are plain text in the inspected content. Exact outbound link destinations for linked entries appear in Appendix C. Repeated `careclosetome.com` destinations occur for multiple different IPA labels; verify their continuing relevance. No insurance information was independently validated as current coverage.

Source: [Insurances & Affiliations](https://dukeahnmd.com/insurances-affiliations/).

## 6. Typography, palette, backgrounds, and spacing

These are **observations of the reference**, not a proposed new design system. The cascade matters: `css/styleme.css` loads after `css/main.css` and overrides its default blue navigation with burgundy, among other changes. Core block preset colors in the HTML are not evidence that the site visibly uses all those colors.

### 6.1 Fonts and text styles

The visible text uses **Roboto, sans-serif**. The reference requests weights 300, 400, 500, and 700 from Google Fonts. Chromium confirmed Roboto fonts loaded. Font Awesome 4.7.0 is also loaded from a CDN for icons; Bootstrap declares Glyphicons for controls. These are findings about the reference, not authorization to add those libraries to the custom theme.

| Element | Measured desktop style |
| --- | --- |
| Body and ordinary text | Roboto 16 px, weight 400, line-height about 22.86 px, `#3e3e3e`. |
| Header physician name | 19 px, weight 500, line-height 20.9 px; white. Credential span: 15 px. |
| Primary menu | 17 px, weight 400, line-height 20 px; uppercase, white. |
| Homepage physician heading | 32 px, weight 500, line-height 35.2 px. |
| Homepage credential | 18 px, weight 400, line-height 19.8 px. |
| Homepage office headings | 18 px; inner strong text supplies emphasis. |
| Services / education headings | 32 px, weight 500, line-height 35.2 px. |
| CTA titles | 26 px, weight 300, line-height 28.6 px. |
| CTA supporting text | 18 px, weight 300, line-height 27 px. |
| CTA buttons | 18 px, weight 400, line-height about 25.71 px. |
| Mako description | 20 px; centered. |
| Testimonial captions | 14 px, centered. |
| Interior title | 25 px, weight 400; bold span supplies partial emphasis. |
| Interior content headings | 26 px, weight 400, line-height 28.6 px; black, with a vertical black accent rule. |
| Carousel heading / subtitle | 25 px / 21 px; weight 500; line-height 27.5 px / 23.1 px. |
| Footer copyright | Rendered 18 px, weight 400; white. |

Most links are `#324d9b`, with burgundy `#7a003c` hover color. Some content-link hover rules underline links. Several ordinary focus rules remove outlines; the legacy accessibility system adds its own outline behavior. Preserve appearance while using reliable native focus treatment in the future implementation.

### 6.2 Observed colors and backgrounds

| Value | Where observed |
| --- | --- |
| `#ffffff` | Page background, logo row, button backgrounds, white text on dark panels. |
| `#003e79` | Contact strip, interior title band, current/hover navigation, portrait frame, third CTA panel. |
| `#7a003d` | Main navigation background. |
| `#7b0039` | Accessibility launcher/accent. Similar to navigation burgundy but not identical. |
| `#0054a8` / `#00488f` | First / second CTA panels. |
| `#324d9b` | Ordinary links and filled check-circle backgrounds. |
| `#a11058` | Carousel caption heading. |
| `#3e3e3e` / `#000000` | Normal body copy / interior section headings. |
| `#800000` | PPO heading's inline dark-red text. |
| `#3a3a3a` | Footer background. |
| `#e8e8e8` | Testimonial/video-card borders. |
| `#a9a9a9` | Thin vertical divider near homepage physician heading. |
| `#bdbdbd` | Carousel border. |
| `rgba(0,0,0,0.4)` | Carousel caption overlay. |
| `#176cae` | Cookie-interface buttons and settings accents in the source, rather than the main site palette. |

A decorative divider is referenced at `/wp-content/themes/physicians/images/bdr-bg.jpg` and returned **404**. Do not invent the missing background's appearance. The rest of the visible large-area backgrounds are solid colors; stock photos are carousel images rather than a CSS hero background.

### 6.3 Spacing and geometry

| Component | Observed source / computed values |
| --- | --- |
| Main container | Maximum 1170 px, width 100%, generally 15 px horizontal inner gutters. |
| Logo row | 37 px vertical padding; 222 × 77 px logo. |
| Homepage introductory section | 45 px top/bottom padding. |
| Portrait frame | Maximum width 350 px, 10 px navy padding; desktop image rendered about 330 × 413 px. The actual image ratio overrides stale 200 × 224 HTML attributes. |
| Portrait offset | Homepage frame has 54 px top margin; this spacing also affects interior portrait presentation. |
| Services/education section | 45 px vertical padding; heading bottom margin 30 px. |
| Filled check icons | 37 × 37 px circles; list item starts with about 50 px left padding; item bottom margin 20 px. |
| Interior body | 60 px top / 40 px bottom padding; 40 px top/bottom below 768 px. |
| Interior heading accents | 2 px black left rule; heading padding 8 px vertically and 24 px at left. |
| Content list items | 12 px bottom spacing; 30 px left padding plus parent list indentation. |
| Video cards | 1 px light-gray border; minimum height 208 px; 30 px vertical padding. Captions and wrapping can increase height. |
| White CTA button | Minimum width 150 px; padding 8 px 40 px; 10 px bottom margin; square corners. |
| Carousel | 2 px border; image maximum height 380 px; caption padding 20 px. |

Some homepage indentation, nested rows, empty paragraphs, floats, and fixed-size imagery produce irregular spacing. These measurements describe the inspected reference; they are not a mandate to reproduce broken overflow or invalid markup.

Sources: [main CSS](https://dukeahnmd.com/wp-content/themes/dukeahn_original/css/main.css), [overrides](https://dukeahnmd.com/wp-content/themes/dukeahn_original/css/styleme.css), [theme stylesheet](https://dukeahnmd.com/wp-content/themes/dukeahn_original/style.css), and [requested Roboto stylesheet](https://fonts.googleapis.com/css?family=Roboto:300,400,500,700).

## 7. Asset inventory

### 7.1 Principal images and branding

Natural dimensions below were measured from loaded images in Chromium; they are not guessed from the HTML width/height attributes. The exact URLs, response statuses, source-page references, and responsive variants are preserved in Appendix B.

| Asset / exact source link | Role | Natural dimensions (px) | HTTP/type |
| --- | --- | --- | --- |
| [logo.png](<https://dukeahnmd.com/wp-content/uploads/2024/07/logo.png>) | ProHealth Partners logo; shared header | 222 × 77 | 200 image |
| [Ahnupdatedphoto-scaled.jpg](<https://dukeahnmd.com/wp-content/themes/dukeahn_original/images/Ahnupdatedphoto-scaled.jpg>) | Physician portrait; Home and Physician Info | 2048 × 2560 | 200 image |
| [image_44453_62963FD1-DF59-421A-890A-B9D303579D97.svg](<https://dukeahnmd.com/wp-content/themes/dukeahn_original/images/image_44453_62963FD1-DF59-421A-890A-B9D303579D97.svg>) | ABOS orthopaedic-surgery seal | 135 × 150 | 200 image |
| [image_44453_82342693-C6F6-4835-99ED-9B35B10057C5.svg](<https://dukeahnmd.com/wp-content/themes/dukeahn_original/images/image_44453_82342693-C6F6-4835-99ED-9B35B10057C5.svg>) | ABOS sports-medicine seal | 135 × 150 | 200 image |
| [TeleHealth-Services-Now-Available-Dr1.jpg](<https://dukeahnmd.com/wp-content/themes/dukeahn_original/images//TeleHealth-Services-Now-Available-Dr1.jpg>) | Telehealth / COVID-era notice | 678 × 370 | 200 image |
| [mako-img.jpg](<https://dukeahnmd.com/wp-content/themes/dukeahn_original/images//mako-img.jpg>) | Mako robot graphic | 184 × 233 | 200 image |
| [youtube-icon.png](<https://dukeahnmd.com/wp-content/themes/dukeahn_original/images//youtube-icon.png>) | Repeated video-link icon; four Home placements | 57 × 57 | 200 image |
| [mekoclickher.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/mekoclickher.jpg>) | Graphic link to Stryker information | 102 × 105 | 200 image |
| [iStock-488845218-2.jpg](<https://dukeahnmd.com/wp-content/themes/dukeahn_original/images//iStock-488845218-2.jpg>) | Carousel slide 1 | 724 × 483 | 200 image |
| [iStock-512753571.jpg](<https://dukeahnmd.com/wp-content/themes/dukeahn_original/images//iStock-512753571.jpg>) | Carousel slide 2 | 980 × 653 | 200 image |
| [iStock-543993570.jpg](<https://dukeahnmd.com/wp-content/themes/dukeahn_original/images//iStock-543993570.jpg>) | Carousel slide 3; initially active | 980 × 653 | 200 image |

The physician portrait is **2048 × 2560**, although the HTML still declares 200 × 224. The two SVG seals have a natural 135 × 150 shape but are each styled as 150 × 150. Preserve the actual supplied assets; do not substitute another portrait, a generic healthcare logo, different stock photographs, or regenerated certification seals.

The uploaded favicon and the theme's shortcut icon are different URL references; both are listed in Appendix B. The homepage includes only outgoing YouTube links, so there are no first-party `.mp4`/`.webm` files or on-page YouTube embeds to migrate from it.

### 7.2 Documents

| Document / exact source link | Purpose and location | Response |
| --- | --- | --- |
| [2014HIPAAPF-1000NoticePrivacyPractices.pdf](<https://dukeahnmd.com/wp-content/uploads/2024/08/2014HIPAAPF-1000NoticePrivacyPractices.pdf>) | Privacy notice; Home | 200 PDF |
| [ProHealth_New_Problem_Questionnaire.pdf](<https://dukeahnmd.com/wp-content/uploads/2024/08/ProHealth_New_Problem_Questionnaire.pdf>) | New-problem questionnaire; Office Info and Contact Us | 200 PDF |
| [ProHealth_Patient_Past_Medical_History.pdf](<https://dukeahnmd.com/wp-content/uploads/2024/08/ProHealth_Patient_Past_Medical_History.pdf>) | Past medical history; Office Info and Contact Us | 200 PDF |
| [Prohealth-Patient-InfoSheet-2016.pdf](<https://dukeahnmd.com/wp-content/uploads/2024/08/Prohealth-Patient-InfoSheet-2016.pdf>) | Patient information sheet; Contact Us only | 200 PDF |
| [Prohealth_Financial_Policy_2of2.pdf](<https://dukeahnmd.com/wp-content/uploads/2024/08/Prohealth_Financial_Policy_2of2.pdf>) | Financial policy; Office Info and Contact Us | 200 PDF |
| [Pt.-Information-Sheet-Dr.DukeAhn_compressed.pdf](<https://dukeahnmd.com/wp-content/uploads/2024/08/Pt.-Information-Sheet-Dr.DukeAhn_compressed.pdf>) | Patient information sheet; Office Info only | 200 PDF |

The privacy notice opens a new tab in source markup; office/contact form links use the current browsing context. Link attributes can be changed by the legacy accessibility script after initialization, so new-window behavior must be tested in the final native implementation. Three additional article-linked PDFs point to external legacy URLs; these appear in Appendix C, including the AAOS URL that now returns an HTML homepage rather than its named PDF.

### 7.3 Icons, fonts, scripts, and legacy dependencies

| Resource | Observed source / role | Rebuild constraint |
| --- | --- | --- |
| Roboto | Google Fonts CSS import; weights 300/400/500/700; font files from `fonts.gstatic.com`. | Record exact font family/weights; if local font files are adopted later, use verified permitted files. No alternate family is specified by this audit. |
| Font Awesome 4.7.0 | CDN stylesheet and webfont; phone, chevron, document, calendar-check, check, and check-circle icons. The theme-local `css/font-awesome.min.css` returns HTTP 200 with an empty body. | Recreate required simple icons without adding this third-party library. |
| Bootstrap 3.3.7 | Existing grid, collapse menu, Glyphicons, and bottom carousel. | Reproduce the required responsive layout/behavior with custom CSS and vanilla JS. |
| jQuery and Migrate | Core includes jQuery 3.7.1/Migrate 3.4.1; theme also includes jQuery 3.1.0/Migrate 1.4.1. Browser global observed as 3.1.0. | Do not carry duplicate library loading into the new theme. |
| Owl Carousel 1.3.3 | Loaded script and CSS; initialization targets `#physician-banner`. | The actual homepage carousel is `#myCarousel`; there is no `#physician-banner` element in its markup. Do not infer a second visible slider. |
| Theme scripts | `js/main.js`, `js/animated.js`, `js/jquery-scrolltofixed-min.js`, plus inline header/menu/carousel code. | Use these as behavioral evidence; do not import dependencies or legacy code wholesale. |
| Pojo accessibility | Toolbar markup, legacy/new asset paths, duplicate IDs, external legacy script reference. | Existing reference integration only; no plugin may be installed in the new project. |
| GDPR Cookie Consent / WPLP | Banner, cookie settings, categories, opt-out controls, and scripts/styles. | Existing reference integration only; any approved equivalent must fit the project's native implementation constraint. |
| WPBakery/js_composer | Legacy stylesheet classes and a front-end script URL; requested script returns 404. | A legacy reference is not evidence that its builder is necessary. Do not install or copy it. |

Confirmed unsuccessful source resources include the malformed parent stylesheet path `/wp-content/themes/dukeahn_originalcss/style.css`, the old Pojo `assets/css/style.min.css` and `assets/js/app.min.js` paths, the `js_composer` front script, and the missing decorative divider. The working Pojo paths include `modules/legacy/`; both old and newer references coexist.

Font resources actually observed loading in the browser include the [Roboto WOFF2 file](https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBA.woff2) and [Font Awesome WOFF2 file](https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/fonts/fontawesome-webfont.woff2?v=4.7.0). Bootstrap's CSS also declares `../fonts/glyphicons-halflings-regular` in EOT/WOFF2/WOFF/TTF/SVG formats; these declarations do not establish that every format was downloaded or visibly used.

### 7.4 Full referenced-media coverage

**388 distinct referenced media/document URLs** were checked: **382 image/icon/background URLs** (including responsive variants) and **6 first-party PDFs**. **363 returned HTTP 200** (357 image responses and 6 PDFs), **6 returned HTTP 404**, and **19 had request errors**. The inventory includes **48 additional `srcset`-only URLs** beyond the primary references; two old `/files/2016/12/` variants returned 404 even though the article's primary uploaded image worked.

Appendix B includes both `img src` resources and additional `srcset` candidates. A successful primary image does not imply that all responsive variants work. References to old development domains and old `/files/2016/12/` paths must be checked rather than mechanically carried across.

This inventory is of **referenced public media**, not a catalog of unused uploads. No media was imported into the local WordPress Media Library in this task.

## 8. Interactive functionality and actual test results

| Element | Source-defined / intended behavior | Ordinary live-session result |
| --- | --- | --- |
| Primary navigation | Direct page navigation; selected item highlighted. | Six destinations return HTTP 200; selected-page styling observed. |
| Mobile menu | Hamburger reveals/collapses vertical navigation; hamburger/close icon swap is also scripted. | Opening, closing, and `aria-expanded` changes verified. The ready-dependent icon-swap handler was not established as working while parsing stalled. |
| Mobile contact disclosure | Chevron slides hours/phone open or closed; outside click closes it; resize resets visibility. | Click did not reveal the address while DOM initialization remained stalled. Source behavior is documented, not reported as a working baseline. |
| Sticky header | On documents taller than 1400 px, scrolling hides logo and fixes remaining header. | At 600 px scroll, header stayed static in the ordinary stalled session. |
| Bottom carousel | Bootstrap load-triggered cycle, 5000 ms interval, 600 ms transition, hover pause, keyboard handling, wrapping. Third slide initially active; three clickable indicators. | Indicator selection verified. Four timed observations kept slide 3 active before manual selection; autoplay did not initialize in that session. No visible pause control or previous/next arrows found. |
| Video cards | Navigate to external YouTube pages. | Five distinct video URLs identified across Home and Specialized Services. Full playback not verified; direct checks encountered TLS errors/timeouts in this environment. |
| Patient portal | Link out to HealthTracker. | Public destination returned HTTP 200; no credentials entered and no authenticated workflow tested. |
| Forms/documents | Browser opens PDFs. | Six first-party documents return HTTP 200 with PDF MIME type; no on-site form submission flow. |
| Map | Embedded Google place map. | Map rendered. Source disables pointer events, limiting direct interaction. |
| Accessibility launcher | Exposes text resizing, grayscale, high/negative contrast, light background, link underlines, readable font, and reset; persistence configured in source. | Launcher was visible; click did not change the toolbar state in the ordinary stalled session. Two toolbars/skip-link definitions exist in the complete source. |
| Cookie banner/settings | Read More, Decline, Cookie Settings, Accept All, opt-out link; preferences modal and confirmation actions. | Markup/configuration found, but normal initialization did not complete. The banner was hidden in the completed controlled diagnostic. No consent action, settings workflow, or script-blocking behavior was verified. |
| Content anchors | Article in-page navigation; legacy skip-to-content anchors. | Article anchor inventory found no missing same-page target other than the shared `#content` skip target, which is absent from the inspected templates. |
| BMI calculator | Article text instructs readers to select height/weight and compute BMI. | No calculator inputs, result table, iframe, or calculator script found in the page body. It is incomplete content, not an implemented tool to copy. |
| Search | Commented-out legacy search markup/code exists. | No visible active search interface found in the main header; do not add search solely because the legacy code mentions it. |

The script stall is associated with a legacy `physicians.argusmso.com` request that also timed out in a direct request check. This is an audit observation, not proof that every user's browser experiences the same delay. Correct native behavior in the rebuild should be specified explicitly rather than copying the stall or relying on the old plugins.

**Separate controlled diagnostic:** in a fresh browser session, the already-timed-out `physicians.argusmso.com` request was explicitly aborted to allow the rest of the original document to initialize. Only in this diagnostic, the mobile contact disclosure opened and closed on outside click, the accessibility launcher opened one of two duplicate toolbars, and scrolling activated a fixed header while hiding the logo. This supports the source interpretation but does not turn the stalled ordinary-session results into passes. The diagnostic also reported `Cannot read properties of undefined (reading 'stop')`, matching the code that calls `owl.stop()` for the absent `#physician-banner`. The cookie root is `#gdpr-cookie-consent-bar`; its diagnostic display was `none`, and two settings-modal elements shared the same ID. Source cookie categories are Necessary, Marketing, Analytics, Preferences, and Unclassified; opt-out confirmation and a re-open settings control are also defined. Their presence is not a verified working consent flow.

## 9. External integrations and link destinations

### 9.1 Main-site integrations

| Service | Exact reference destination | Observation |
| --- | --- | --- |
| Patient portal | [HealthTracker](https://www.healthtracker.com/) | HTTP 200; website navigation to an external patient system, not an in-site portal or API integration. |
| Medical group | [ProHealth Partners](https://www.prohealthpartners.com/) | HTTP 200; homepage affiliation link. The insurance page uses the HTTP version shown in Appendix C. |
| Certification lookup | [My Certified Orthopaedic Surgeon](https://mycertifiedorthopaedicsurgeon.org) | HTTP 200; both certification seals use it. |
| Mako patient information | [Stryker patient information](https://patients.stryker.com/mako-robotic-arm-assisted-technology) | HTTP 200; graphic-based learn-more link. |
| PRP information | [Original AAOS PRP destination](https://orthoinfo.aaos.org/en/treatment/platelet-rich-plasma-prp) | Redirects to `https://www.orthoinfo.org/treatment/nonsurgical-treatments/platelet-rich-plasma-prp/`, HTTP 200. |
| Link labeled stem cell injections | [Original cartilage-restoration destination](https://orthoinfo.aaos.org/en/treatment/articular-cartilage-restoration) | Redirects to `https://www.orthoinfo.org/treatment/surgical-treatment/articular-cartilage-restoration/`, HTTP 200; label/destination relationship needs confirmation. |
| Maps | Google Maps Embed API, `/maps/embed/v1/place`, with the published office address as query | Visible iframe on Office Info and Contact Us; no key value reproduced here. |
| Remote fonts/icons | Google Fonts, `fonts.gstatic.com`, `cdnjs.cloudflare.com` | External presentation dependencies, not practice services. |
| Legacy physician hosting | `physicians.argusmso.com` | Old accessibility script and article-image references; requests failed/timed out in this audit. |
| Cookie/privacy interface | GDPR Cookie Consent/WPLP assets and WordPress plugin-credit link | Reference functionality is present in source; not a plugin recommendation. |

No visible online booking provider, payment processor, social-feed embed, or email capture form was found on the six navigation pages. The loaded cookie configuration has marketing/analytics categories; that does **not** establish that analytics or marketing tracking is actually installed. No analytics account is inferred from generic category labels.

### 9.2 YouTube video inventory

| Reference topic | Exact URL | Found on |
| --- | --- | --- |
| Mako knee replacement, four-month recovery | `https://www.youtube.com/watch?v=rU-2wValChc&feature=youtu.be` | Home |
| Hip replacement, 13-day recovery | `https://www.youtube.com/watch?v=nlkqYm9hcco&feature=youtu.be` | Home; Specialized Services |
| Hip replacement, three-month recovery | `https://www.youtube.com/watch?v=9S56ce0gYFM&feature=youtu.be` | Home; Specialized Services |
| PRP injections | `https://youtu.be/FtVbwuc6qjY` | Home |
| Knee replacement, eight-day recovery | `https://www.youtube.com/watch?v=QmmtISU7cS4&feature=youtu.be` | Specialized Services |

These are **link references, not verified available video streams**. Availability, intended patient labeling, and continued permission to publish the testimonials need verification. Do not replace them with guessed video IDs or turn them into automatically playing embeds without an explicit decision.

### 9.3 Other outbound links

Appendix C records the insurance/affiliation link-label mapping and all unique outbound URLs found in article/category markup. Historical references include AAOS, public-health organizations, professional societies, Greater Long Beach Orthopaedics, and old third-party article sources. Most were inventoried by source reference rather than an end-to-end external browsing test. Unknown destinations are labeled accordingly; no replacement URL is invented.

## 10. Responsive behavior and reconstruction requirements

### 10.1 Observed viewport matrix

All six navigation pages were inspected at desktop, tablet, and mobile sizes. The table records horizontal document width from the CSS-viewport measurements; it is not an approval of the overflow.

| Page | Desktop viewport → document width | Tablet viewport → document width | Mobile viewport → document width |
| --- | --- | --- | --- |
| Home | 1440 → 1440 | 768 → 768 | 390 → 416 |
| OFFICE INFO | 1440 → 1440 | 768 → 768 | 390 → 416 |
| SPECIALIZED SERVICES | 1440 → 1440 | 768 → 768 | 390 → 416 |
| PHYSICIAN INFO | 1440 → 1440 | 768 → 768 | 390 → 416 |
| INSURANCES & AFFILIATIONS | 1440 → 1440 | 768 → 768 | 390 → 416 |
| CONTACT US | 1440 → 1440 | 768 → 768 | 390 → 416 |

Additional Home checks: **1024 → 1024 px** and **320 → 416 px**.

At 390 px and 320 px, the reference's document width reached about **416 px**. In a separate mobile/touch session with a nominal 390 px viewport, `innerWidth` expanded to about **417 px**, consistent with the overflow affecting mobile layout. Exact scroll heights vary while assets load.

**Isolated cause check:** hiding the accessibility toolbars and skip-link markup in a temporary browser-only diagnostic left the document at 416 px. The footer paragraph had a 380 px content box but 411 px of scrollable text, with nonbreaking spaces between its words. Replacing only those nonbreaking spaces with ordinary spaces in that diagnostic reduced the document width to **390 px**. The nonwrapping footer text is therefore a confirmed contributor; off-canvas widgets still require their own containment/focus checks. Neither diagnostic changed the website's files or database.

Additional library checks:

| Representative resource | Desktop document width | Tablet document width | Mobile document width | Additional observation |
| --- | --- | --- | --- | --- |
| Joint Diseases archive | 1440 px | 768 px | 416 px at 390 px viewport | Full vertical article-link list; no separate card grid. |
| Knee Arthroscopy | 1440 px | 768 px | 416 px at 390 px viewport | Long text/image article; inspected body elements stayed within the viewport. |
| Arthritis of the Hand | 1440 px | 768 px | 416 px at 390 px viewport | Browser selected a broken `/files/2016/12/A00224F01.jpg` responsive image despite a working primary upload URL; visibly broken in all three tested sizes. |
| Body Mass Index Calculator | 1440 px | 768 px | 416 px at 390 px viewport | Instructions only; no functioning calculator appeared. |

### 10.2 Breakpoints observed in source and rendering

| Width | Reference behavior |
| --- | --- |
| Above 1170 px | Centered 1170 px container; large menu labels; contact strip laid out in one row. |
| Up to 1170 px | Name/contact widths change to roughly 30%/70%; menu labels/padding reduce. |
| Below 1024 px | Physician name and contact groups become separate centered rows. |
| Below 992 px | Office/services half-width columns and insurance thirds stack. Homepage/physician 5/12–7/12 columns still remain alongside each other at 768 px. |
| Below 768 px | Logo row hides; hamburger menu replaces desktop navigation; contact chevron appears; main introductory columns and CTA panels stack; education sublists become full width; carousel caption becomes full width; title/body padding reduces. |

### 10.3 Requirements for the eventual native implementation

1. Preserve the reference's content order and different column breakpoints; avoid collapsing every component at an invented single breakpoint.
2. Retain the ProHealth logo/branding behavior, original images, typography, blue/burgundy palette, and bottom-of-page slider placement unless an approved design change supersedes them.
3. Remove horizontal overflow at least at 320, 390, 768, 1024, and 1440 px, including overlays and long article tables/links; retain readable text and accessible controls. This is a correction requirement, not a new visual specification.
4. Ensure the mobile menu and contact disclosure work with keyboard/touch, reflect expanded state, preserve focus, and remain usable if scripts fail.
5. Keep portrait and badge proportions correct; do not rely on the portrait's stale HTML dimensions. Avoid distorting carousel images or clipping readable captions.
6. Make PDFs and video links usable without introducing an unrequested appointment form or embedded portal.
7. Provide functional skip links, appropriate heading hierarchy, map labeling, visible focus, and usable controls. Do not reproduce duplicate IDs, invalid nested anchors/lists, or failed initialization to achieve visual fidelity.
8. Define carousel cycling, pause behavior, indicators, reduced-motion treatment, and keyboard access in native JavaScript after confirming intended behavior. The audit does not establish a working autoplay baseline.
9. Include category/article layouts, image captions, tables, long headings, and educational links in responsive acceptance checks; the six primary pages are not the entire website.

## 11. Content preservation and verification register

This document preserves original URLs, titles, names, contact values, media references, relationships, and observed discrepancies. It is a migration inventory, **not a replacement transcription of every article or biography**. Existing prose, medical diagrams, captions, credits, notices, disclaimer text, and PDF contents must be retained from an approved export/source during migration; no copy has been rewritten here.

| ID | Finding | Required verification / next decision |
| --- | --- | --- |
| V01 | Home insurance panel names Dr. Cohen. | Confirm intended physician name and approved replacement sentence. |
| V02 | Contact Us repeats Office Information content/title/breadcrumb, but links a different intake PDF. | Confirm the intended purpose of each page and which intake sheet is current. Preserve both URLs pending that decision. |
| V03 | Insurance page publishes Medicare YES and Medical NO alongside a Covered CA list containing CalOptima. | Confirm exact insurance acceptance and intended meaning/spelling of Medical; do not infer coverage from the labels. |
| V04 | Practice-history slide retains a 15-year claim; biography says practice began in 1998; footer remains 2016. | Confirm whether these historical statements/date treatments should remain verbatim or be updated. |
| V05 | Telehealth graphic includes COVID-era messaging and broad coverage wording. | Confirm current service and the approved graphic/copy; embedded text cannot be edited as normal page content. |
| V06 | Stem-cell label points to cartilage-restoration content. | Confirm destination and approved service wording; do not silently substitute a medical page. |
| V07 | Many homepage education shortcuts all point to Specialized Services. | Confirm whether broad landing-page navigation is intentional before replacing links with direct categories/anchors. |
| V08 | Article media references include dead paths, missing responsive variants, and development/legacy domains. | Recover exact original assets or obtain approved replacements; Appendix B is the reconciliation list. |
| V09 | Duplicate Pojo markup, unsuccessful script/style URLs, a stalled legacy host, and duplicate jQuery loading affect initialization. | Recreate only approved behavior natively; do not carry over plugins/libraries. |
| V10 | Shared `#content` skip target is absent; many headings are used for styling; nested logo anchors and menu lists are invalid. | Preserve appearance/content with corrected semantic and accessible markup. |
| V11 | Nonbreaking spaces in the footer copyright text cause confirmed mobile overflow; carousel captions can occupy much of the short mobile image. | Allow the footer text to wrap without changing its wording; check overlays and caption readability with the actual approved copy/assets. |
| V12 | BMI calculator page has instructions but no calculator. | Confirm whether to restore a tool, retain the text, or change/remove the page with a redirect plan. No formula or new functionality is supplied by this audit. |
| V13 | Education articles have repeated titles, separate `-2` URLs, third-party text/diagrams, and historical source/credit links. | Retain distinct URLs and credits; confirm approved content/media export and current editorial accuracy rather than merging or rewriting silently. |
| V14 | Map has no descriptive iframe title and disables pointer events. | Confirm desired map interaction while preserving the correct address. |
| V15 | Cookie Read More link is `#`; source configuration points to page ID 0, with no discovered dedicated policy page. | Obtain the intended policy destination and approved behavior; a placeholder fragment is not a real policy page. |
| V16 | YouTube links could not be playback-tested; two external complication-guide PDF requests failed; an external AAOS PDF URL now leads to HTML. | Verify availability and approve any replacements. Do not count a 200 HTML response as the requested document. |
| V17 | Header phone text and Call Now CTA do not dial. | Confirm whether to preserve page navigation or introduce a native telephone link as a deliberate functionality change. |
| V18 | Certification, affiliations, coverage, service claims, and after-hours instructions are existing website statements. | Have the practice confirm them before the rebuilt site's publication; this audit records the reference, not independently verified medical/insurance facts. |

## 12. Recommended implementation order

1. **Resolve content and asset questions:** confirm V01–V18 as applicable; obtain the authoritative content/media export; reconcile the two intake PDFs, missing assets, video availability, privacy destination, and intended widget behavior.
2. **Plan native content and URL mapping:** create/import the six Pages, 12 categories, and 128 articles through WordPress native APIs; preserve titles, dated permalinks, category relationships, media credits, and any approved redirects. Do not seed invented content.
3. **Implement shared presentation:** verified Roboto typography, measured container/gutters, blue contact strip, ProHealth logo row, burgundy navigation, interior title/breadcrumb band, and simple charcoal footer. Keep styling, PHP components, and scripts separate.
4. **Reconstruct the homepage in source order:** physician/office/certifications/ProHealth and telehealth/Mako/testimonials; then the three CTA panels; then services/education lists; then the bottom carousel. Build with the actual original assets and approved text.
5. **Implement interior pages:** reusable office/contact components with their approved differences; Specialized Services; Physician Info; insurance/affiliation lists and exact approved link targets.
6. **Implement category and article presentation:** real archive link lists, article content, diagrams/captions, tables, links, and any approved restoration of the incomplete BMI page. Do not omit the education library.
7. **Implement approved interactions natively:** responsive navigation/contact disclosure, confirmed sticky behavior, carousel controls/cycling, media/document/portal links, map behavior, and any explicitly required cookie/accessibility functionality. No plugins, builders, Bootstrap, jQuery, Owl, Font Awesome library, or other third-party library may be introduced.
8. **Validate against the reference and approved corrections:** desktop/tablet/mobile comparison using actual copy, keyboard/touch operation, image and responsive-variant loading, PDFs, link destinations, redirects, reading order, empty/failure states, and no horizontal overflow. Only then treat the implementation as ready for review.

No frontend implementation is included in this audit.

## Appendix A — Complete patient-education article inventory

All rows below returned HTTP 200 during the audit. IDs are existing live WordPress post IDs; category names are metadata memberships, not guessed from titles. Titles are preserved as published, including duplicate titles and capitalization differences.

| WP post ID | Published title | Canonical URL | Categories |
| --- | --- | --- | --- |
| 248 | About Joint Replacement | [https://dukeahnmd.com/2016/12/01/about-joint-replacement/](<https://dukeahnmd.com/2016/12/01/about-joint-replacement/>) | Surgery and Total Joint Replacement |
| 59 | Achilles Tendinitis | [https://dukeahnmd.com/2016/12/02/achilles-tendinitis/](<https://dukeahnmd.com/2016/12/02/achilles-tendinitis/>) | Foot and Ankle |
| 302 | ACL Injury: Does It Require Surgery? | [https://dukeahnmd.com/2016/12/02/acl-injury-does-it-require-surgery/](<https://dukeahnmd.com/2016/12/02/acl-injury-does-it-require-surgery/>) | Your Knee |
| 215 | Acl Tear | [https://dukeahnmd.com/2016/12/02/acl-tear/](<https://dukeahnmd.com/2016/12/02/acl-tear/>) | Sports Medicine |
| 304 | Activities After a Knee Replacement | [https://dukeahnmd.com/2016/12/02/activities-after-a-knee-replacement/](<https://dukeahnmd.com/2016/12/02/activities-after-a-knee-replacement/>) | Your Knee |
| 331 | Activities After Hip Replacement | [https://dukeahnmd.com/2016/12/01/activities-after-hip-replacement/](<https://dukeahnmd.com/2016/12/01/activities-after-hip-replacement/>) | Your Hip |
| 334 | Additional Resources on the Hip | [https://dukeahnmd.com/2016/12/01/additional-resources-on-the-hip/](<https://dukeahnmd.com/2016/12/01/additional-resources-on-the-hip/>) | Your Hip |
| 306 | Additional Resources on the Knee | [https://dukeahnmd.com/2016/12/02/additional-resources-on-the-knee/](<https://dukeahnmd.com/2016/12/02/additional-resources-on-the-knee/>) | Your Knee |
| 211 | Adolescent Anterior Knee Pain | [https://dukeahnmd.com/2016/12/02/adolescent-anterior-knee-pain/](<https://dukeahnmd.com/2016/12/02/adolescent-anterior-knee-pain/>) | Pediatrics |
| 272 | After the Surgery | [https://dukeahnmd.com/2016/12/02/after-the-surgery/](<https://dukeahnmd.com/2016/12/02/after-the-surgery/>) | Surgery and Total Joint Replacement |
| 336 | Anesthesia for Hip and Knee Surgery | [https://dukeahnmd.com/2016/12/01/anesthesia-for-hip-and-knee-surgery/](<https://dukeahnmd.com/2016/12/01/anesthesia-for-hip-and-knee-surgery/>) | Your Hip |
| 192 | Arthritis | [https://dukeahnmd.com/2016/12/01/arthritis/](<https://dukeahnmd.com/2016/12/01/arthritis/>) | Joint Diseases |
| 163 | Arthritis of the Foot and Ankle | [https://dukeahnmd.com/2016/12/01/arthritis-of-the-foot-and-ankle/](<https://dukeahnmd.com/2016/12/01/arthritis-of-the-foot-and-ankle/>) | Joint Diseases |
| 161 | Arthritis of the Hand | [https://dukeahnmd.com/2016/12/01/arthritis-of-the-hand/](<https://dukeahnmd.com/2016/12/01/arthritis-of-the-hand/>) | Joint Diseases |
| 159 | Arthritis Of The Knee | [https://dukeahnmd.com/2016/12/02/arthritis-of-the-knee/](<https://dukeahnmd.com/2016/12/02/arthritis-of-the-knee/>) | Joint Diseases |
| 308 | Arthritis Of The Knee | [https://dukeahnmd.com/2016/12/02/arthritis-of-the-knee-2/](<https://dukeahnmd.com/2016/12/02/arthritis-of-the-knee-2/>) | Your Knee |
| 157 | Arthritis of the Shoulder | [https://dukeahnmd.com/2016/12/02/arthritis-of-the-shoulder/](<https://dukeahnmd.com/2016/12/02/arthritis-of-the-shoulder/>) | Joint Diseases |
| 155 | Arthritis of the Thumb | [https://dukeahnmd.com/2016/12/02/arthritis-of-the-thumb/](<https://dukeahnmd.com/2016/12/02/arthritis-of-the-thumb/>) | Joint Diseases |
| 153 | Arthritis of the Wrist | [https://dukeahnmd.com/2016/12/02/arthritis-of-the-wrist/](<https://dukeahnmd.com/2016/12/02/arthritis-of-the-wrist/>) | Joint Diseases |
| 165 | Arthritis: An Overview | [https://dukeahnmd.com/2016/12/01/arthritis-an-overview/](<https://dukeahnmd.com/2016/12/01/arthritis-an-overview/>) | Joint Diseases |
| 149 | Articular Cartilage Restoration | [https://dukeahnmd.com/2016/12/02/articular-cartilage-restoration/](<https://dukeahnmd.com/2016/12/02/articular-cartilage-restoration/>) | Joint Diseases |
| 198 | Body Mass Index Calculator | [https://dukeahnmd.com/2016/12/02/body-mass-index-calculator/](<https://dukeahnmd.com/2016/12/02/body-mass-index-calculator/>) | Orthopaedic Evaluation |
| 338 | Burning Thigh Pain (Meralgia Paresthetica) | [https://dukeahnmd.com/2016/12/01/burning-thigh-pain-meralgia-paresthetica/](<https://dukeahnmd.com/2016/12/01/burning-thigh-pain-meralgia-paresthetica/>) | Your Hip |
| 217 | Bursitis of the Hip | [https://dukeahnmd.com/2016/12/02/bursitis-of-the-hip/](<https://dukeahnmd.com/2016/12/02/bursitis-of-the-hip/>) | Sports Medicine |
| 135 | Calcium, Nutrition, and Bone Health | [https://dukeahnmd.com/2016/12/02/calcium-nutrition-and-bone-health/](<https://dukeahnmd.com/2016/12/02/calcium-nutrition-and-bone-health/>) | Joint Diseases |
| 93 | Care Of Casts And Splints | [https://dukeahnmd.com/2016/12/01/care-of-casts-and-splints/](<https://dukeahnmd.com/2016/12/01/care-of-casts-and-splints/>) | General |
| 310 | Cemented and Cementless Knee Replacement | [https://dukeahnmd.com/2016/12/02/cemented-and-cementless-knee-replacement/](<https://dukeahnmd.com/2016/12/02/cemented-and-cementless-knee-replacement/>) | Your Knee |
| 327 | Ceramic-on-Ceramic Hip Information | [https://dukeahnmd.com/2016/12/01/ceramic-on-ceramic-hip-information/](<https://dukeahnmd.com/2016/12/01/ceramic-on-ceramic-hip-information/>) | Your Hip |
| 312 | Common Knee Injuries | [https://dukeahnmd.com/2016/12/02/common-knee-injuries/](<https://dukeahnmd.com/2016/12/02/common-knee-injuries/>) | Your Knee |
| 57 | Comprensión De La Cirugía Asistida Por Computadora (computer-assisted Surgery) | [https://dukeahnmd.com/2016/12/01/comprension-de-la-cirugia-asistida-por-computadora-computer-assisted-surgery/](<https://dukeahnmd.com/2016/12/01/comprension-de-la-cirugia-asistida-por-computadora-computer-assisted-surgery/>) | En Español |
| 314 | Deep Vein Thrombosis | [https://dukeahnmd.com/2016/12/02/deep-vein-thrombosis/](<https://dukeahnmd.com/2016/12/02/deep-vein-thrombosis/>) | Your Knee |
| 341 | Deep Vein Thrombosis | [https://dukeahnmd.com/2016/12/01/deep-vein-thrombosis-2/](<https://dukeahnmd.com/2016/12/01/deep-vein-thrombosis-2/>) | Your Hip |
| 343 | Developmental Dislocation (Dysplasia) of the Hip (DDH) | [https://dukeahnmd.com/2016/12/01/developmental-dislocation-dysplasia-of-the-hip-ddh/](<https://dukeahnmd.com/2016/12/01/developmental-dislocation-dysplasia-of-the-hip-ddh/>) | Your Hip |
| 260 | Did You Know? Facts | [https://dukeahnmd.com/2016/12/02/did-you-know-facts/](<https://dukeahnmd.com/2016/12/02/did-you-know-facts/>) | Surgery and Total Joint Replacement |
| 113 | Early Prevention of Osteoporosis | [https://dukeahnmd.com/2016/12/02/early-prevention-of-osteoporosis/](<https://dukeahnmd.com/2016/12/02/early-prevention-of-osteoporosis/>) | Joint Diseases |
| 382 | Femur Shaft Fractures (Broken Thighbone) | [https://dukeahnmd.com/2016/12/01/femur-shaft-fractures-broken-thighbone/](<https://dukeahnmd.com/2016/12/01/femur-shaft-fractures-broken-thighbone/>) | Your Hip |
| 133 | First Fracture May Be Warning Sign | [https://dukeahnmd.com/2016/12/02/first-fracture-may-be-warning-sign/](<https://dukeahnmd.com/2016/12/02/first-fracture-may-be-warning-sign/>) | Joint Diseases |
| 80 | Foot and Ankle Pain | [https://dukeahnmd.com/2016/12/01/foot-and-ankle-pain/](<https://dukeahnmd.com/2016/12/01/foot-and-ankle-pain/>) | Foot and Ankle |
| 235 | Fracture Of The Pelvis | [https://dukeahnmd.com/2016/12/01/fracture-of-the-pelvis/](<https://dukeahnmd.com/2016/12/01/fracture-of-the-pelvis/>) | Trauma |
| 345 | Fracture of the Pelvis | [https://dukeahnmd.com/2016/12/01/fracture-of-the-pelvis-2/](<https://dukeahnmd.com/2016/12/01/fracture-of-the-pelvis-2/>) | Your Hip |
| 233 | Fractures: An Overview | [https://dukeahnmd.com/2016/12/01/fractures-an-overview/](<https://dukeahnmd.com/2016/12/01/fractures-an-overview/>) | Trauma |
| 277 | Getting Moving Again | [https://dukeahnmd.com/2016/12/02/getting-moving-again/](<https://dukeahnmd.com/2016/12/02/getting-moving-again/>) | Surgery and Total Joint Replacement |
| 137 | Healthy Bones at Every Age | [https://dukeahnmd.com/2016/12/02/1495/](<https://dukeahnmd.com/2016/12/02/1495/>) | Joint Diseases |
| 321 | Hip Anatomy and Function | [https://dukeahnmd.com/2016/12/01/hip-anatomy-and-function/](<https://dukeahnmd.com/2016/12/01/hip-anatomy-and-function/>) | Your Hip |
| 347 | Hip Bursitis | [https://dukeahnmd.com/2016/12/01/hip-bursitis/](<https://dukeahnmd.com/2016/12/01/hip-bursitis/>) | Your Hip |
| 350 | Hip Dislocation | [https://dukeahnmd.com/2016/12/01/hip-dislocation/](<https://dukeahnmd.com/2016/12/01/hip-dislocation/>) | Your Hip |
| 357 | Hip Fracture | [https://dukeahnmd.com/2016/12/01/hip-fracture/](<https://dukeahnmd.com/2016/12/01/hip-fracture/>) | Your Hip |
| 329 | Hip Home Exercise Program | [https://dukeahnmd.com/2016/12/01/hip-home-exercise-program/](<https://dukeahnmd.com/2016/12/01/hip-home-exercise-program/>) | Your Hip |
| 359 | Hip Implants | [https://dukeahnmd.com/2016/12/01/hip-implants/](<https://dukeahnmd.com/2016/12/01/hip-implants/>) | Your Hip |
| 325 | Hip Replacement Frequently Asked Questions | [https://dukeahnmd.com/2016/12/01/hip-replacement-frequently-asked-questions/](<https://dukeahnmd.com/2016/12/01/hip-replacement-frequently-asked-questions/>) | Your Hip |
| 361 | Hip Strains | [https://dukeahnmd.com/2016/12/01/hip-strains/](<https://dukeahnmd.com/2016/12/01/hip-strains/>) | Your Hip |
| 151 | Inflammatory Arthritis Of The Hip | [https://dukeahnmd.com/2016/12/02/inflammatory-arthritis-of-the-hip-2/](<https://dukeahnmd.com/2016/12/02/inflammatory-arthritis-of-the-hip-2/>) | Joint Diseases |
| 363 | Inflammatory Arthritis of the Hip | [https://dukeahnmd.com/2016/12/01/inflammatory-arthritis-of-the-hip/](<https://dukeahnmd.com/2016/12/01/inflammatory-arthritis-of-the-hip/>) | Your Hip |
| 171 | Joint Fluid Supplements | [https://dukeahnmd.com/2016/12/01/joint-fluid-supplements/](<https://dukeahnmd.com/2016/12/01/joint-fluid-supplements/>) | Joint Diseases |
| 167 | Joint Pain – Understanding the Causes and Treatment Options | [https://dukeahnmd.com/2016/12/01/joint-pain-understanding-the-causes-and-treatment-options/](<https://dukeahnmd.com/2016/12/01/joint-pain-understanding-the-causes-and-treatment-options/>) | Joint Diseases |
| 291 | Knee Anatomy and Function | [https://dukeahnmd.com/2016/12/01/knee-anatomy-and-function/](<https://dukeahnmd.com/2016/12/01/knee-anatomy-and-function/>) | Your Knee |
| 319 | Knee Arthroscopy | [https://dukeahnmd.com/2016/12/02/knee-arthroscopy/](<https://dukeahnmd.com/2016/12/02/knee-arthroscopy/>) | Your Knee |
| 300 | Knee Home Exercise Program | [https://dukeahnmd.com/2016/12/02/knee-home-exercise-program/](<https://dukeahnmd.com/2016/12/02/knee-home-exercise-program/>) | Your Knee |
| 298 | Knee Replacement Frequently Asked Questions | [https://dukeahnmd.com/2016/12/02/knee-replacement-frequently-asked-questions/](<https://dukeahnmd.com/2016/12/02/knee-replacement-frequently-asked-questions/>) | Your Knee |
| 317 | Knee Tendon Bursitis | [https://dukeahnmd.com/2016/12/02/knee-tendon-bursitis/](<https://dukeahnmd.com/2016/12/02/knee-tendon-bursitis/>) | Your Knee |
| 279 | Life After Joint Replacement | [https://dukeahnmd.com/2016/12/02/life-after-joint-replacement/](<https://dukeahnmd.com/2016/12/02/life-after-joint-replacement/>) | Surgery and Total Joint Replacement |
| 219 | Low Back Pain | [https://dukeahnmd.com/2016/12/02/low-back-pain/](<https://dukeahnmd.com/2016/12/02/low-back-pain/>) | Sports Medicine |
| 221 | Meniscal Tear | [https://dukeahnmd.com/2016/12/02/meniscal-tear/](<https://dukeahnmd.com/2016/12/02/meniscal-tear/>) | Sports Medicine |
| 365 | Minimally Invasive Total Hip Replacement | [https://dukeahnmd.com/2016/12/01/minimally-invasive-total-hip-replacement/](<https://dukeahnmd.com/2016/12/01/minimally-invasive-total-hip-replacement/>) | Your Hip |
| 223 | Muscle Cramps | [https://dukeahnmd.com/2016/12/02/muscle-cramps/](<https://dukeahnmd.com/2016/12/02/muscle-cramps/>) | Sports Medicine |
| 367 | Muscle Strains in the Thigh | [https://dukeahnmd.com/2016/12/01/muscle-strains-in-the-thigh/](<https://dukeahnmd.com/2016/12/01/muscle-strains-in-the-thigh/>) | Your Hip |
| 174 | Nutritional Supplements | [https://dukeahnmd.com/2016/12/01/nutritional-supplements/](<https://dukeahnmd.com/2016/12/01/nutritional-supplements/>) | Joint Diseases |
| 147 | Osteoarthritis | [https://dukeahnmd.com/2016/12/02/osteoarthritis/](<https://dukeahnmd.com/2016/12/02/osteoarthritis/>) | Joint Diseases |
| 145 | Osteoarthritis Of The Hip | [https://dukeahnmd.com/2016/12/02/osteoarthritis-of-the-hip-2/](<https://dukeahnmd.com/2016/12/02/osteoarthritis-of-the-hip-2/>) | Joint Diseases |
| 369 | Osteoarthritis of the Hip | [https://dukeahnmd.com/2016/12/01/osteoarthritis-of-the-hip/](<https://dukeahnmd.com/2016/12/01/osteoarthritis-of-the-hip/>) | Your Hip |
| 128 | Osteoporosis | [https://dukeahnmd.com/2016/12/02/osteoporosis-2/](<https://dukeahnmd.com/2016/12/02/osteoporosis-2/>) | Joint Diseases |
| 183 | Osteoporosis | [https://dukeahnmd.com/2016/12/01/osteoporosis/](<https://dukeahnmd.com/2016/12/01/osteoporosis/>) | Joint Diseases |
| 119 | Osteoporosis and Falls | [https://dukeahnmd.com/2016/12/02/osteoporosis-and-falls/](<https://dukeahnmd.com/2016/12/02/osteoporosis-and-falls/>) | Joint Diseases |
| 181 | Osteoporosis FAQs | [https://dukeahnmd.com/2016/12/01/osteoporosis-faqs/](<https://dukeahnmd.com/2016/12/01/osteoporosis-faqs/>) | Joint Diseases |
| 117 | Osteoporosis Prevention | [https://dukeahnmd.com/2016/12/02/osteoporosis-prevention/](<https://dukeahnmd.com/2016/12/02/osteoporosis-prevention/>) | Joint Diseases |
| 111 | Osteoporosis Prevention: Weightbearing Exercises | [https://dukeahnmd.com/2016/12/02/osteoporosis-prevention-weightbearing-exercises/](<https://dukeahnmd.com/2016/12/02/osteoporosis-prevention-weightbearing-exercises/>) | Joint Diseases |
| 107 | Osteoporosis Tests | [https://dukeahnmd.com/2016/12/02/osteoporosis-tests/](<https://dukeahnmd.com/2016/12/02/osteoporosis-tests/>) | Joint Diseases |
| 293 | Partial Knee Resurfacing | [https://dukeahnmd.com/2016/12/02/partial-knee-resurfacing/](<https://dukeahnmd.com/2016/12/02/partial-knee-resurfacing/>) | Your Knee |
| 270 | Patient Instruction | [https://dukeahnmd.com/2016/12/02/patient-instruction/](<https://dukeahnmd.com/2016/12/02/patient-instruction/>) | Surgery and Total Joint Replacement |
| 371 | Pediatric Thighbone (Femur) Fracture | [https://dukeahnmd.com/2016/12/01/pediatric-thighbone-femur-fracture/](<https://dukeahnmd.com/2016/12/01/pediatric-thighbone-femur-fracture/>) | Your Hip |
| 373 | Perthes Disease | [https://dukeahnmd.com/2016/12/01/perthes-disease/](<https://dukeahnmd.com/2016/12/01/perthes-disease/>) | Your Hip |
| 169 | Physical Therapy | [https://dukeahnmd.com/2016/12/01/physical-therapy/](<https://dukeahnmd.com/2016/12/01/physical-therapy/>) | Joint Diseases |
| 209 | Playground Safety Guide | [https://dukeahnmd.com/2016/12/01/playground-safety-guide/](<https://dukeahnmd.com/2016/12/01/playground-safety-guide/>) | Pediatrics |
| 264 | Possible Complications of Surgery | [https://dukeahnmd.com/2016/12/02/possible-complications-of-surgery/](<https://dukeahnmd.com/2016/12/02/possible-complications-of-surgery/>) | Surgery and Total Joint Replacement |
| 231 | Post-Traumatic Stress Disorder After Orthopaedic Trauma | [https://dukeahnmd.com/2016/12/01/post-traumatic-stress-disorder-after-orthopaedic-trauma/](<https://dukeahnmd.com/2016/12/01/post-traumatic-stress-disorder-after-orthopaedic-trauma/>) | Trauma |
| 258 | Preparing for Joint Replacement Surgery | [https://dukeahnmd.com/2016/12/02/preparing-for-joint-replacement-surgery/](<https://dukeahnmd.com/2016/12/02/preparing-for-joint-replacement-surgery/>) | Surgery and Total Joint Replacement |
| 375 | Preventing Hip Fractures | [https://dukeahnmd.com/2016/12/01/preventing-hip-fractures/](<https://dukeahnmd.com/2016/12/01/preventing-hip-fractures/>) | Your Hip |
| 202 | Questions to Ask Your Doctor | [https://dukeahnmd.com/2016/12/02/questions-to-ask-your-doctor/](<https://dukeahnmd.com/2016/12/02/questions-to-ask-your-doctor/>) | Orthopaedic Evaluation |
| 205 | Questions Your Doctor May Ask You | [https://dukeahnmd.com/2016/12/02/questions-your-doctor-may-ask-you/](<https://dukeahnmd.com/2016/12/02/questions-your-doctor-may-ask-you/>) | Orthopaedic Evaluation |
| 194 | Recognizing and Understanding Joint Pain | [https://dukeahnmd.com/2016/12/01/recognizing-and-understanding-joint-pain/](<https://dukeahnmd.com/2016/12/01/recognizing-and-understanding-joint-pain/>) | Joint Diseases |
| 143 | Rheumatoid Arthritis | [https://dukeahnmd.com/2016/12/02/rheumatoid-arthritis/](<https://dukeahnmd.com/2016/12/02/rheumatoid-arthritis/>) | Joint Diseases |
| 141 | Rheumatoid Arthritis of the Foot and Ankle | [https://dukeahnmd.com/2016/12/02/rheumatoid-arthritis-of-the-foot-and-ankle/](<https://dukeahnmd.com/2016/12/02/rheumatoid-arthritis-of-the-foot-and-ankle/>) | Joint Diseases |
| 225 | Runner’s Knee (Patellofemoral Pain) | [https://dukeahnmd.com/2016/12/02/runners-knee-patellofemoral-pain/](<https://dukeahnmd.com/2016/12/02/runners-knee-patellofemoral-pain/>) | Sports Medicine |
| 227 | Shinsplints | [https://dukeahnmd.com/2016/12/02/shinsplints/](<https://dukeahnmd.com/2016/12/02/shinsplints/>) | Sports Medicine |
| 239 | Shoulder Anatomy and Function | [https://dukeahnmd.com/2016/12/01/shoulder-anatomy-and-function/](<https://dukeahnmd.com/2016/12/01/shoulder-anatomy-and-function/>) | Your Shoulder |
| 256 | Shoulder Joint Replacement | [https://dukeahnmd.com/2016/12/02/shoulder-joint-replacement/](<https://dukeahnmd.com/2016/12/02/shoulder-joint-replacement/>) | Surgery and Total Joint Replacement |
| 378 | Slipped Capital Femoral Epiphysis | [https://dukeahnmd.com/2016/12/01/slipped-capital-femoral-epiphysis/](<https://dukeahnmd.com/2016/12/01/slipped-capital-femoral-epiphysis/>) | Your Hip |
| 380 | Snapping Hip | [https://dukeahnmd.com/2016/12/01/snapping-hip/](<https://dukeahnmd.com/2016/12/01/snapping-hip/>) | Your Hip |
| 229 | Stress Fracture | [https://dukeahnmd.com/2016/12/02/stress-fracture/](<https://dukeahnmd.com/2016/12/02/stress-fracture/>) | Sports Medicine |
| 262 | Surgery Expectations | [https://dukeahnmd.com/2016/12/02/surgery-expectations/](<https://dukeahnmd.com/2016/12/02/surgery-expectations/>) | Surgery and Total Joint Replacement |
| 213 | The Achilles Tendon | [https://dukeahnmd.com/2016/12/01/the-achilles-tendon/](<https://dukeahnmd.com/2016/12/01/the-achilles-tendon/>) | Sports Medicine |
| 200 | The Orthopaedic Evaluation | [https://dukeahnmd.com/2016/12/02/the-orthopaedic-evaluation/](<https://dukeahnmd.com/2016/12/02/the-orthopaedic-evaluation/>) | Orthopaedic Evaluation |
| 252 | Total Hip Joint Replacement | [https://dukeahnmd.com/2016/12/02/total-hip-joint-replacement/](<https://dukeahnmd.com/2016/12/02/total-hip-joint-replacement/>) | Surgery and Total Joint Replacement |
| 323 | Total Hip Joint Replacement | [https://dukeahnmd.com/2016/12/01/total-hip-joint-replacement-2/](<https://dukeahnmd.com/2016/12/01/total-hip-joint-replacement-2/>) | Your Hip |
| 281 | Total Hip Replacement | [https://dukeahnmd.com/2016/12/02/total-hip-replacement/](<https://dukeahnmd.com/2016/12/02/total-hip-replacement/>) | Surgery and Total Joint Replacement |
| 384 | Total Hip Replacement | [https://dukeahnmd.com/2016/12/01/total-hip-replacement-2/](<https://dukeahnmd.com/2016/12/01/total-hip-replacement-2/>) | Your Hip |
| 283 | Total Hip Replacement Exercise Guide | [https://dukeahnmd.com/2016/12/02/total-hip-replacement-exercise-guide/](<https://dukeahnmd.com/2016/12/02/total-hip-replacement-exercise-guide/>) | Surgery and Total Joint Replacement |
| 563 | Total Hip Replacement Exercise Guide | [https://dukeahnmd.com/2016/12/01/total-hip-replacement-exercise-guide-2/](<https://dukeahnmd.com/2016/12/01/total-hip-replacement-exercise-guide-2/>) | Your Hip |
| 285 | Total Joint Replacement | [https://dukeahnmd.com/2016/12/02/total-joint-replacement/](<https://dukeahnmd.com/2016/12/02/total-joint-replacement/>) | Surgery and Total Joint Replacement |
| 287 | Total Joint Replacement: Questions Patients Should Ask Their Surgeon | [https://dukeahnmd.com/2016/12/02/total-joint-replacement-questions-patients-should-ask-their-surgeon/](<https://dukeahnmd.com/2016/12/02/total-joint-replacement-questions-patients-should-ask-their-surgeon/>) | Surgery and Total Joint Replacement |
| 296 | Total Knee Implants Designed With Women in Mind | [https://dukeahnmd.com/2016/12/02/total-knee-implants-designed-with-women-in-mind/](<https://dukeahnmd.com/2016/12/02/total-knee-implants-designed-with-women-in-mind/>) | Your Knee |
| 254 | Total Knee Joint Replacement | [https://dukeahnmd.com/2016/12/02/total-knee-joint-replacement/](<https://dukeahnmd.com/2016/12/02/total-knee-joint-replacement/>) | Surgery and Total Joint Replacement; Your Knee |
| 289 | Total Knee Replacement | [https://dukeahnmd.com/2016/12/02/total-knee-replacement/](<https://dukeahnmd.com/2016/12/02/total-knee-replacement/>) | Surgery and Total Joint Replacement |
| 103 | Transient Osteoporosis of the Hip | [https://dukeahnmd.com/2016/12/02/transient-osteoporosis-of-the-hip/](<https://dukeahnmd.com/2016/12/02/transient-osteoporosis-of-the-hip/>) | Joint Diseases |
| 559 | Transient Osteoporosis of the Hip | [https://dukeahnmd.com/2016/12/01/transient-osteoporosis-of-the-hip-2/](<https://dukeahnmd.com/2016/12/01/transient-osteoporosis-of-the-hip-2/>) | Your Hip |
| 178 | Treatment Options | [https://dukeahnmd.com/2016/12/01/treatment-options/](<https://dukeahnmd.com/2016/12/01/treatment-options/>) | Joint Diseases |
| 71 | Understanding Diabetic Foot Disorders | [https://dukeahnmd.com/2016/12/02/understanding-diabetic-foot-disorders/](<https://dukeahnmd.com/2016/12/02/understanding-diabetic-foot-disorders/>) | Foot and Ankle |
| 190 | Understanding Osteoarthritis | [https://dukeahnmd.com/2016/12/01/understanding-osteoarthritis/](<https://dukeahnmd.com/2016/12/01/understanding-osteoarthritis/>) | Joint Diseases |
| 186 | Understanding Osteonecrosis | [https://dukeahnmd.com/2016/12/01/understanding-osteonecrosis/](<https://dukeahnmd.com/2016/12/01/understanding-osteonecrosis/>) | Joint Diseases |
| 188 | Understanding Rheumatoid Arthritis | [https://dukeahnmd.com/2016/12/01/understanding-rheumatoid-arthritis/](<https://dukeahnmd.com/2016/12/01/understanding-rheumatoid-arthritis/>) | Joint Diseases |
| 207 | Understanding Your Body’s Mechanics | [https://dukeahnmd.com/2016/12/02/understanding-your-bodys-mechanics/](<https://dukeahnmd.com/2016/12/02/understanding-your-bodys-mechanics/>) | Orthopaedic Evaluation |
| 139 | Viscosupplementation Treatment for Knee Arthritis | [https://dukeahnmd.com/2016/12/02/viscosupplementation-treatment-for-knee-arthritis/](<https://dukeahnmd.com/2016/12/02/viscosupplementation-treatment-for-knee-arthritis/>) | Joint Diseases |
| 250 | What is Total Joint Replacement? | [https://dukeahnmd.com/2016/12/02/what-is-total-joint-replacement/](<https://dukeahnmd.com/2016/12/02/what-is-total-joint-replacement/>) | Surgery and Total Joint Replacement |
| 99 | What is your Risk for Osteoporosis? | [https://dukeahnmd.com/2016/12/02/what-is-your-risk-for-osteoporosis/](<https://dukeahnmd.com/2016/12/02/what-is-your-risk-for-osteoporosis/>) | Joint Diseases |
| 266 | What to Expect Following Your Surgery | [https://dukeahnmd.com/2016/12/02/what-to-expect-following-your-surgery/](<https://dukeahnmd.com/2016/12/02/what-to-expect-following-your-surgery/>) | Surgery and Total Joint Replacement |
| 268 | What to Expect the Day of Surgery | [https://dukeahnmd.com/2016/12/02/what-to-expect-the-day-of-surgery/](<https://dukeahnmd.com/2016/12/02/what-to-expect-the-day-of-surgery/>) | Surgery and Total Joint Replacement |
| 274 | What to Expect When You’re Fully Recovered | [https://dukeahnmd.com/2016/12/02/what-to-expect-when-youre-fully-recovered/](<https://dukeahnmd.com/2016/12/02/what-to-expect-when-youre-fully-recovered/>) | Surgery and Total Joint Replacement |
| 89 | X-rays, CT Scans and MRIs | [https://dukeahnmd.com/2016/12/02/x-rays-ct-scans-and-mris/](<https://dukeahnmd.com/2016/12/02/x-rays-ct-scans-and-mris/>) | General |

## Appendix B — Complete referenced image/document inventory

Every row records an observed resource URL. `srcset` marks an additional responsive candidate or a resource also present in a responsive candidate list. Post/page IDs map to the inventories above; `C` prefixes a category ID. Shared branding references are marked as shared rather than repeating 146 locations.

Status notes: **200 image** means an image MIME type was returned; **200 PDF** means `application/pdf`; **404** is an unsuccessful resource response; **request error** is an audit-time connection/TLS/timeout failure. A source URL is retained even if unavailable. The record does not claim that an original file exists merely because its filename appears in HTML.

| Ref | Source URL | Audit response | Reference kind | Referring WP IDs / context |
| --- | --- | --- | --- | --- |
| M001 | [dukeahnmd.idsil.in/wp-content/uploads/2016/12/hip-bursts-img-300x250.jpg](<http://dukeahnmd.idsil.in/wp-content/uploads/2016/12/hip-bursts-img-300x250.jpg>) | request error | primary / document / CSS | 347 |
| M002 | [dukeahnmd.idsil.in/wp-content/uploads/2016/12/hip-dislocation-img1-234x300.jpg](<http://dukeahnmd.idsil.in/wp-content/uploads/2016/12/hip-dislocation-img1-234x300.jpg>) | request error | primary / document / CSS | 350 |
| M003 | [dukeahnmd.idsil.in/wp-content/uploads/2016/12/hip-dislocation-img2-300x211.jpg](<http://dukeahnmd.idsil.in/wp-content/uploads/2016/12/hip-dislocation-img2-300x211.jpg>) | request error | primary / document / CSS | 350 |
| M004 | [dukeahnmd.idsil.in/wp-content/uploads/2016/12/hip-dislocation-img3-300x188.jpg](<http://dukeahnmd.idsil.in/wp-content/uploads/2016/12/hip-dislocation-img3-300x188.jpg>) | request error | primary / document / CSS | 350 |
| M005 | [dukeahnmd.idsil.in/wp-content/uploads/2016/12/inflm-arthis-img1-234x300.jpg](<http://dukeahnmd.idsil.in/wp-content/uploads/2016/12/inflm-arthis-img1-234x300.jpg>) | request error | primary / document / CSS | 151, 363 |
| M006 | [dukeahnmd.idsil.in/wp-content/uploads/2016/12/inflm-arthis-img2-300x219.jpg](<http://dukeahnmd.idsil.in/wp-content/uploads/2016/12/inflm-arthis-img2-300x219.jpg>) | request error | primary / document / CSS | 151, 363 |
| M007 | [dukeahnmd.idsil.in/wp-content/uploads/2016/12/inflm-arthis-img3-237x300.jpg](<http://dukeahnmd.idsil.in/wp-content/uploads/2016/12/inflm-arthis-img3-237x300.jpg>) | request error | primary / document / CSS | 151, 363 |
| M008 | [dukeahnmd.idsil.in/wp-content/uploads/2016/12/minimally-invaise-img1-300x158.jpg](<http://dukeahnmd.idsil.in/wp-content/uploads/2016/12/minimally-invaise-img1-300x158.jpg>) | request error | primary / document / CSS | 365 |
| M009 | [dukeahnmd.idsil.in/wp-content/uploads/2016/12/muscle-strain-img1-95x300.jpg](<http://dukeahnmd.idsil.in/wp-content/uploads/2016/12/muscle-strain-img1-95x300.jpg>) | request error | primary / document / CSS | 367 |
| M010 | [dukeahnmd.idsil.in/wp-content/uploads/2016/12/muscle-strain-img2-110x300.jpg](<http://dukeahnmd.idsil.in/wp-content/uploads/2016/12/muscle-strain-img2-110x300.jpg>) | request error | primary / document / CSS | 367 |
| M011 | [dukeahnmd.idsil.in/wp-content/uploads/2016/12/osteoarthritis-hip-img1-234x300.jpg](<http://dukeahnmd.idsil.in/wp-content/uploads/2016/12/osteoarthritis-hip-img1-234x300.jpg>) | request error | primary / document / CSS | 369 |
| M012 | [dukeahnmd.idsil.in/wp-content/uploads/2016/12/osteoarthritis-hip-img2-231x300.jpg](<http://dukeahnmd.idsil.in/wp-content/uploads/2016/12/osteoarthritis-hip-img2-231x300.jpg>) | request error | primary / document / CSS | 369 |
| M013 | [dukeahnmd.idsil.in/wp-content/uploads/2016/12/osteoarthritis-hip-img3-300x230.jpg](<http://dukeahnmd.idsil.in/wp-content/uploads/2016/12/osteoarthritis-hip-img3-300x230.jpg>) | request error | primary / document / CSS | 369 |
| M014 | [dukeahnmd.idsil.in/wp-content/uploads/2016/12/osteoarthritis-hip-img4-237x300.jpg](<http://dukeahnmd.idsil.in/wp-content/uploads/2016/12/osteoarthritis-hip-img4-237x300.jpg>) | request error | primary / document / CSS | 369 |
| M015 | [dukeahnmd.idsil.in/wp-content/uploads/2016/12/preventing-hip-fracture-img-300x195.jpg](<http://dukeahnmd.idsil.in/wp-content/uploads/2016/12/preventing-hip-fracture-img-300x195.jpg>) | request error | primary / document / CSS | 375 |
| M016 | [dukeahnmd.idsil.in/wp-content/uploads/2024/08/UnGranPaso-img1.jpg](<http://dukeahnmd.idsil.in/wp-content/uploads/2024/08/UnGranPaso-img1.jpg>) | request error | primary / document / CSS | 57 |
| M017 | [orthoinfo.aaos.org/figures/A00424F05.jpg](<http://orthoinfo.aaos.org/figures/A00424F05.jpg>) | 404 text/html; charset=utf-8 | primary / document / CSS | 371 |
| M018 | [orthoinfo.aaos.org/figures/A00424F06.jpg](<http://orthoinfo.aaos.org/figures/A00424F06.jpg>) | 404 text/html; charset=utf-8 | primary / document / CSS | 371 |
| M019 | [physicians.argusmso.com/dukeahn/files/2016/12/osteo1.jpg](<http://physicians.argusmso.com/dukeahn/files/2016/12/osteo1.jpg>) | request error | primary / document / CSS | 181 |
| M020 | [physicians.argusmso.com/dukeahn/files/2016/12/osteo2.jpg](<http://physicians.argusmso.com/dukeahn/files/2016/12/osteo2.jpg>) | request error | primary / document / CSS | 181 |
| M021 | [st9.idsil.com/dev/doctors/dukeahn/wp-content/uploads/sites/8/2016/12/A00303F05.jpg](<http://st9.idsil.com/dev/doctors/dukeahn/wp-content/uploads/sites/8/2016/12/A00303F05.jpg>) | request error | primary / document / CSS | 563 |
| M022 | [dukeahnmd.com/2016/12/01/femur-shaft-fractures-broken-thighbone/fsf-img2.jpg](<https://dukeahnmd.com/2016/12/01/femur-shaft-fractures-broken-thighbone/fsf-img2.jpg>) | 404 text/html; charset=UTF-8 | primary / document / CSS | 382 |
| M023 | [dukeahnmd.com/files/2016/12/A00224F01-300x172.jpg](<https://dukeahnmd.com/files/2016/12/A00224F01-300x172.jpg>) | 404 text/html; charset=UTF-8 | srcset-only | 161 |
| M024 | [dukeahnmd.com/files/2016/12/A00224F01.jpg](<https://dukeahnmd.com/files/2016/12/A00224F01.jpg>) | 404 text/html; charset=UTF-8 | srcset-only | 161 |
| M025 | [dukeahnmd.com/wp-content/themes/dukeahn_original/images//TeleHealth-Services-Now-Available-Dr1.jpg](<https://dukeahnmd.com/wp-content/themes/dukeahn_original/images//TeleHealth-Services-Now-Available-Dr1.jpg>) | 200 image | primary / document / CSS | 8 |
| M026 | [dukeahnmd.com/wp-content/themes/dukeahn_original/images//iStock-488845218-2.jpg](<https://dukeahnmd.com/wp-content/themes/dukeahn_original/images//iStock-488845218-2.jpg>) | 200 image | primary / document / CSS | 8 |
| M027 | [dukeahnmd.com/wp-content/themes/dukeahn_original/images//iStock-512753571.jpg](<https://dukeahnmd.com/wp-content/themes/dukeahn_original/images//iStock-512753571.jpg>) | 200 image | primary / document / CSS | 8 |
| M028 | [dukeahnmd.com/wp-content/themes/dukeahn_original/images//iStock-543993570.jpg](<https://dukeahnmd.com/wp-content/themes/dukeahn_original/images//iStock-543993570.jpg>) | 200 image | primary / document / CSS | 8 |
| M029 | [dukeahnmd.com/wp-content/themes/dukeahn_original/images//mako-img.jpg](<https://dukeahnmd.com/wp-content/themes/dukeahn_original/images//mako-img.jpg>) | 200 image | primary / document / CSS | 8 |
| M030 | [dukeahnmd.com/wp-content/themes/dukeahn_original/images//youtube-icon.png](<https://dukeahnmd.com/wp-content/themes/dukeahn_original/images//youtube-icon.png>) | 200 image | primary / document / CSS | 8 |
| M031 | [dukeahnmd.com/wp-content/themes/dukeahn_original/images/Ahnupdatedphoto-scaled.jpg](<https://dukeahnmd.com/wp-content/themes/dukeahn_original/images/Ahnupdatedphoto-scaled.jpg>) | 200 image | primary / document / CSS | 8, 15 |
| M032 | [dukeahnmd.com/wp-content/themes/dukeahn_original/images/favicon.png](<https://dukeahnmd.com/wp-content/themes/dukeahn_original/images/favicon.png>) | 200 image | primary / document / CSS | Shared icon / CSS background reference |
| M033 | [dukeahnmd.com/wp-content/themes/dukeahn_original/images/image_44453_62963FD1-DF59-421A-890A-B9D303579D97.svg](<https://dukeahnmd.com/wp-content/themes/dukeahn_original/images/image_44453_62963FD1-DF59-421A-890A-B9D303579D97.svg>) | 200 image | primary / document / CSS | 8 |
| M034 | [dukeahnmd.com/wp-content/themes/dukeahn_original/images/image_44453_82342693-C6F6-4835-99ED-9B35B10057C5.svg](<https://dukeahnmd.com/wp-content/themes/dukeahn_original/images/image_44453_82342693-C6F6-4835-99ED-9B35B10057C5.svg>) | 200 image | primary / document / CSS | 8 |
| M035 | [dukeahnmd.com/wp-content/themes/physicians/images/bdr-bg.jpg](<https://dukeahnmd.com/wp-content/themes/physicians/images/bdr-bg.jpg>) | 404 text/html; charset=UTF-8 | primary / document / CSS | Shared icon / CSS background reference |
| M036 | [dukeahnmd.com/wp-content/uploads/2016/12/A00209F01T-300x209.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/A00209F01T-300x209.jpg>) | 200 image | src + srcset | 163 |
| M037 | [dukeahnmd.com/wp-content/uploads/2016/12/A00209F01T.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/A00209F01T.jpg>) | 200 image | srcset-only | 163 |
| M038 | [dukeahnmd.com/wp-content/uploads/2016/12/A00209F06-241x300.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/A00209F06-241x300.jpg>) | 200 image | src + srcset | 163 |
| M039 | [dukeahnmd.com/wp-content/uploads/2016/12/A00209F06.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/A00209F06.jpg>) | 200 image | srcset-only | 163 |
| M040 | [dukeahnmd.com/wp-content/uploads/2016/12/A00356F01.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/A00356F01.jpg>) | 200 image | primary / document / CSS | 331 |
| M041 | [dukeahnmd.com/wp-content/uploads/2016/12/arthritic_hip_w-1.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/arthritic_hip_w-1.jpg>) | 200 image | primary / document / CSS | 321 |
| M042 | [dukeahnmd.com/wp-content/uploads/2016/12/ddh-img-300x184.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/ddh-img-300x184.jpg>) | 200 image | src + srcset | 343 |
| M043 | [dukeahnmd.com/wp-content/uploads/2016/12/ddh-img.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/ddh-img.jpg>) | 200 image | srcset-only | 343 |
| M044 | [dukeahnmd.com/wp-content/uploads/2016/12/hip-bursts-img-300x250.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/hip-bursts-img-300x250.jpg>) | 200 image | srcset-only | 347 |
| M045 | [dukeahnmd.com/wp-content/uploads/2016/12/hip-bursts-img.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/hip-bursts-img.jpg>) | 200 image | srcset-only | 347 |
| M046 | [dukeahnmd.com/wp-content/uploads/2016/12/hip-dislocation-img1-234x300.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/hip-dislocation-img1-234x300.jpg>) | 200 image | srcset-only | 350 |
| M047 | [dukeahnmd.com/wp-content/uploads/2016/12/hip-dislocation-img1.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/hip-dislocation-img1.jpg>) | 200 image | srcset-only | 350 |
| M048 | [dukeahnmd.com/wp-content/uploads/2016/12/hip-dislocation-img2-300x211.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/hip-dislocation-img2-300x211.jpg>) | 200 image | srcset-only | 350 |
| M049 | [dukeahnmd.com/wp-content/uploads/2016/12/hip-dislocation-img2.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/hip-dislocation-img2.jpg>) | 200 image | srcset-only | 350 |
| M050 | [dukeahnmd.com/wp-content/uploads/2016/12/hip-dislocation-img3-300x188.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/hip-dislocation-img3-300x188.jpg>) | 200 image | srcset-only | 350 |
| M051 | [dukeahnmd.com/wp-content/uploads/2016/12/hip-dislocation-img3.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/hip-dislocation-img3.jpg>) | 200 image | srcset-only | 350 |
| M052 | [dukeahnmd.com/wp-content/uploads/2016/12/hip-fracture-img1-150x150.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/hip-fracture-img1-150x150.jpg>) | 200 image | srcset-only | 357 |
| M053 | [dukeahnmd.com/wp-content/uploads/2016/12/hip-fracture-img1-297x300.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/hip-fracture-img1-297x300.jpg>) | 200 image | src + srcset | 357 |
| M054 | [dukeahnmd.com/wp-content/uploads/2016/12/hip-fracture-img1.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/hip-fracture-img1.jpg>) | 200 image | srcset-only | 357 |
| M055 | [dukeahnmd.com/wp-content/uploads/2016/12/hip-fracture-img13-183x300.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/hip-fracture-img13-183x300.jpg>) | 200 image | src + srcset | 357 |
| M056 | [dukeahnmd.com/wp-content/uploads/2016/12/hip-fracture-img13.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/hip-fracture-img13.jpg>) | 200 image | srcset-only | 357 |
| M057 | [dukeahnmd.com/wp-content/uploads/2016/12/hip-fracture-img14-85x300.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/hip-fracture-img14-85x300.jpg>) | 200 image | primary / document / CSS | 357 |
| M058 | [dukeahnmd.com/wp-content/uploads/2016/12/hip-fracture-img15-148x300.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/hip-fracture-img15-148x300.jpg>) | 200 image | src + srcset | 357 |
| M059 | [dukeahnmd.com/wp-content/uploads/2016/12/hip-fracture-img15.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/hip-fracture-img15.jpg>) | 200 image | srcset-only | 357 |
| M060 | [dukeahnmd.com/wp-content/uploads/2016/12/hip-fracture-img7-190x300.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/hip-fracture-img7-190x300.jpg>) | 200 image | src + srcset | 357 |
| M061 | [dukeahnmd.com/wp-content/uploads/2016/12/hip-fracture-img7.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/hip-fracture-img7.jpg>) | 200 image | srcset-only | 357 |
| M062 | [dukeahnmd.com/wp-content/uploads/2016/12/hip-implants-img1-297x300.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/hip-implants-img1-297x300.jpg>) | 200 image | src + srcset | 359 |
| M063 | [dukeahnmd.com/wp-content/uploads/2016/12/hip-implants-img1.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/hip-implants-img1.jpg>) | 200 image | srcset-only | 359 |
| M064 | [dukeahnmd.com/wp-content/uploads/2016/12/hip-implants-img2-231x300.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/hip-implants-img2-231x300.jpg>) | 200 image | src + srcset | 359 |
| M065 | [dukeahnmd.com/wp-content/uploads/2016/12/hip-implants-img2.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/hip-implants-img2.jpg>) | 200 image | srcset-only | 359 |
| M066 | [dukeahnmd.com/wp-content/uploads/2016/12/hip-implants-img3-300x158.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/hip-implants-img3-300x158.jpg>) | 200 image | src + srcset | 359 |
| M067 | [dukeahnmd.com/wp-content/uploads/2016/12/hip-implants-img3.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/hip-implants-img3.jpg>) | 200 image | srcset-only | 359 |
| M068 | [dukeahnmd.com/wp-content/uploads/2016/12/hip-implants-img4-300x196.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/hip-implants-img4-300x196.jpg>) | 200 image | src + srcset | 359 |
| M069 | [dukeahnmd.com/wp-content/uploads/2016/12/hip-implants-img4.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/hip-implants-img4.jpg>) | 200 image | srcset-only | 359 |
| M070 | [dukeahnmd.com/wp-content/uploads/2016/12/hip-implants-img8-300x148.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/hip-implants-img8-300x148.jpg>) | 200 image | src + srcset | 359 |
| M071 | [dukeahnmd.com/wp-content/uploads/2016/12/hip-implants-img8.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/hip-implants-img8.jpg>) | 200 image | srcset-only | 359 |
| M072 | [dukeahnmd.com/wp-content/uploads/2016/12/hip-implants-img9-300x201.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/hip-implants-img9-300x201.jpg>) | 200 image | src + srcset | 359 |
| M073 | [dukeahnmd.com/wp-content/uploads/2016/12/hip-implants-img9.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/hip-implants-img9.jpg>) | 200 image | srcset-only | 359 |
| M074 | [dukeahnmd.com/wp-content/uploads/2016/12/inflm-arthis-img1-234x300.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/inflm-arthis-img1-234x300.jpg>) | 200 image | srcset-only | 151, 363 |
| M075 | [dukeahnmd.com/wp-content/uploads/2016/12/inflm-arthis-img1.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/inflm-arthis-img1.jpg>) | 200 image | srcset-only | 151, 363 |
| M076 | [dukeahnmd.com/wp-content/uploads/2016/12/inflm-arthis-img2-300x219.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/inflm-arthis-img2-300x219.jpg>) | 200 image | srcset-only | 151, 363 |
| M077 | [dukeahnmd.com/wp-content/uploads/2016/12/inflm-arthis-img2.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/inflm-arthis-img2.jpg>) | 200 image | srcset-only | 151, 363 |
| M078 | [dukeahnmd.com/wp-content/uploads/2016/12/inflm-arthis-img3-237x300.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/inflm-arthis-img3-237x300.jpg>) | 200 image | srcset-only | 151, 363 |
| M079 | [dukeahnmd.com/wp-content/uploads/2016/12/inflm-arthis-img3.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/inflm-arthis-img3.jpg>) | 200 image | srcset-only | 151, 363 |
| M080 | [dukeahnmd.com/wp-content/uploads/2016/12/minimally-invaise-img1-300x158.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/minimally-invaise-img1-300x158.jpg>) | 200 image | srcset-only | 365 |
| M081 | [dukeahnmd.com/wp-content/uploads/2016/12/minimally-invaise-img1.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/minimally-invaise-img1.jpg>) | 200 image | srcset-only | 365 |
| M082 | [dukeahnmd.com/wp-content/uploads/2016/12/muscle-strain-img1-95x300.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/muscle-strain-img1-95x300.jpg>) | 200 image | srcset-only | 367 |
| M083 | [dukeahnmd.com/wp-content/uploads/2016/12/muscle-strain-img1.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/muscle-strain-img1.jpg>) | 200 image | srcset-only | 367 |
| M084 | [dukeahnmd.com/wp-content/uploads/2016/12/muscle-strain-img2-110x300.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/muscle-strain-img2-110x300.jpg>) | 200 image | srcset-only | 367 |
| M085 | [dukeahnmd.com/wp-content/uploads/2016/12/muscle-strain-img2.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/muscle-strain-img2.jpg>) | 200 image | srcset-only | 367 |
| M086 | [dukeahnmd.com/wp-content/uploads/2016/12/normal_hip_w.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/normal_hip_w.jpg>) | 200 image | primary / document / CSS | 321 |
| M087 | [dukeahnmd.com/wp-content/uploads/2016/12/osteoarthritis-hip-img1-234x300.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/osteoarthritis-hip-img1-234x300.jpg>) | 200 image | src + srcset | 145, 369 |
| M088 | [dukeahnmd.com/wp-content/uploads/2016/12/osteoarthritis-hip-img1.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/osteoarthritis-hip-img1.jpg>) | 200 image | srcset-only | 145, 369 |
| M089 | [dukeahnmd.com/wp-content/uploads/2016/12/osteoarthritis-hip-img2-231x300.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/osteoarthritis-hip-img2-231x300.jpg>) | 200 image | src + srcset | 145, 369 |
| M090 | [dukeahnmd.com/wp-content/uploads/2016/12/osteoarthritis-hip-img2.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/osteoarthritis-hip-img2.jpg>) | 200 image | srcset-only | 145, 369 |
| M091 | [dukeahnmd.com/wp-content/uploads/2016/12/osteoarthritis-hip-img3-300x230.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/osteoarthritis-hip-img3-300x230.jpg>) | 200 image | src + srcset | 145, 369 |
| M092 | [dukeahnmd.com/wp-content/uploads/2016/12/osteoarthritis-hip-img3.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/osteoarthritis-hip-img3.jpg>) | 200 image | srcset-only | 145, 369 |
| M093 | [dukeahnmd.com/wp-content/uploads/2016/12/osteoarthritis-hip-img4-237x300.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/osteoarthritis-hip-img4-237x300.jpg>) | 200 image | src + srcset | 145, 369 |
| M094 | [dukeahnmd.com/wp-content/uploads/2016/12/osteoarthritis-hip-img4.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/osteoarthritis-hip-img4.jpg>) | 200 image | srcset-only | 145, 369 |
| M095 | [dukeahnmd.com/wp-content/uploads/2016/12/perthes-img1-234x300.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/perthes-img1-234x300.jpg>) | 200 image | src + srcset | 373 |
| M096 | [dukeahnmd.com/wp-content/uploads/2016/12/perthes-img1.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/perthes-img1.jpg>) | 200 image | srcset-only | 373 |
| M097 | [dukeahnmd.com/wp-content/uploads/2016/12/preventing-hip-fracture-img-300x195.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/preventing-hip-fracture-img-300x195.jpg>) | 200 image | srcset-only | 375 |
| M098 | [dukeahnmd.com/wp-content/uploads/2016/12/preventing-hip-fracture-img.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/preventing-hip-fracture-img.jpg>) | 200 image | srcset-only | 375 |
| M099 | [dukeahnmd.com/wp-content/uploads/2016/12/replaced_hip_w.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/replaced_hip_w.jpg>) | 200 image | primary / document / CSS | 321 |
| M100 | [dukeahnmd.com/wp-content/uploads/2016/12/slipped-capital-img1-300x179.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/slipped-capital-img1-300x179.jpg>) | 200 image | src + srcset | 378 |
| M101 | [dukeahnmd.com/wp-content/uploads/2016/12/slipped-capital-img1.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/slipped-capital-img1.jpg>) | 200 image | srcset-only | 378 |
| M102 | [dukeahnmd.com/wp-content/uploads/2016/12/slipped-capital-img6-300x143.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/slipped-capital-img6-300x143.jpg>) | 200 image | src + srcset | 378 |
| M103 | [dukeahnmd.com/wp-content/uploads/2016/12/slipped-capital-img6.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/slipped-capital-img6.jpg>) | 200 image | srcset-only | 378 |
| M104 | [dukeahnmd.com/wp-content/uploads/2016/12/slipped-capital-img7-300x120.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/slipped-capital-img7-300x120.jpg>) | 200 image | src + srcset | 378 |
| M105 | [dukeahnmd.com/wp-content/uploads/2016/12/slipped-capital-img7.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/slipped-capital-img7.jpg>) | 200 image | srcset-only | 378 |
| M106 | [dukeahnmd.com/wp-content/uploads/2016/12/thighbone-femur-img1-140x300.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/thighbone-femur-img1-140x300.jpg>) | 200 image | src + srcset | 371 |
| M107 | [dukeahnmd.com/wp-content/uploads/2016/12/thighbone-femur-img1.jpg](<https://dukeahnmd.com/wp-content/uploads/2016/12/thighbone-femur-img1.jpg>) | 200 image | srcset-only | 371 |
| M108 | [dukeahnmd.com/wp-content/uploads/2024/07/favicon.png](<https://dukeahnmd.com/wp-content/uploads/2024/07/favicon.png>) | 200 image | primary / document / CSS | Shared icon / CSS background reference |
| M109 | [dukeahnmd.com/wp-content/uploads/2024/07/logo.png](<https://dukeahnmd.com/wp-content/uploads/2024/07/logo.png>) | 200 image | primary / document / CSS | Shared header branding across main pages, articles, and categories |
| M110 | [dukeahnmd.com/wp-content/uploads/2024/08//diseased-joint-img.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08//diseased-joint-img.jpg>) | 200 image | primary / document / CSS | 155 |
| M111 | [dukeahnmd.com/wp-content/uploads/2024/08/2014HIPAAPF-1000NoticePrivacyPractices.pdf](<https://dukeahnmd.com/wp-content/uploads/2024/08/2014HIPAAPF-1000NoticePrivacyPractices.pdf>) | 200 PDF | primary / document / CSS | 8 |
| M112 | [dukeahnmd.com/wp-content/uploads/2024/08/A00147F01.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00147F01.jpg>) | 200 image | primary / document / CSS | 59 |
| M113 | [dukeahnmd.com/wp-content/uploads/2024/08/A00147F02.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00147F02.jpg>) | 200 image | primary / document / CSS | 59 |
| M114 | [dukeahnmd.com/wp-content/uploads/2024/08/A00147F03.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00147F03.jpg>) | 200 image | primary / document / CSS | 59 |
| M115 | [dukeahnmd.com/wp-content/uploads/2024/08/A00147F04.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00147F04.jpg>) | 200 image | primary / document / CSS | 59 |
| M116 | [dukeahnmd.com/wp-content/uploads/2024/08/A00147F05.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00147F05.jpg>) | 200 image | primary / document / CSS | 59 |
| M117 | [dukeahnmd.com/wp-content/uploads/2024/08/A00149F04.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00149F04.jpg>) | 200 image | primary / document / CSS | 59 |
| M118 | [dukeahnmd.com/wp-content/uploads/2024/08/A00208F01.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00208F01.jpg>) | 200 image | primary / document / CSS | 165 |
| M119 | [dukeahnmd.com/wp-content/uploads/2024/08/A00208F02.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00208F02.jpg>) | 200 image | primary / document / CSS | 165 |
| M120 | [dukeahnmd.com/wp-content/uploads/2024/08/A00208F03.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00208F03.jpg>) | 200 image | primary / document / CSS | 165 |
| M121 | [dukeahnmd.com/wp-content/uploads/2024/08/A00208F05.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00208F05.jpg>) | 200 image | primary / document / CSS | 165 |
| M122 | [dukeahnmd.com/wp-content/uploads/2024/08/A00208F06.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00208F06.jpg>) | 200 image | primary / document / CSS | 165 |
| M123 | [dukeahnmd.com/wp-content/uploads/2024/08/A00209F02T.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00209F02T.jpg>) | 200 image | primary / document / CSS | 163 |
| M124 | [dukeahnmd.com/wp-content/uploads/2024/08/A00209F03T.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00209F03T.jpg>) | 200 image | primary / document / CSS | 163 |
| M125 | [dukeahnmd.com/wp-content/uploads/2024/08/A00209F04T.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00209F04T.jpg>) | 200 image | primary / document / CSS | 163 |
| M126 | [dukeahnmd.com/wp-content/uploads/2024/08/A00209F05T.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00209F05T.jpg>) | 200 image | primary / document / CSS | 163 |
| M127 | [dukeahnmd.com/wp-content/uploads/2024/08/A00209F07T.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00209F07T.jpg>) | 200 image | primary / document / CSS | 163 |
| M128 | [dukeahnmd.com/wp-content/uploads/2024/08/A00212F01.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00212F01.jpg>) | 200 image | primary / document / CSS | 159 |
| M129 | [dukeahnmd.com/wp-content/uploads/2024/08/A00212F02.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00212F02.jpg>) | 200 image | src + srcset | 159 |
| M130 | [dukeahnmd.com/wp-content/uploads/2024/08/A00212F03.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00212F03.jpg>) | 200 image | primary / document / CSS | 159 |
| M131 | [dukeahnmd.com/wp-content/uploads/2024/08/A00219F01T-1-1.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00219F01T-1-1.jpg>) | 200 image | primary / document / CSS | 289 |
| M132 | [dukeahnmd.com/wp-content/uploads/2024/08/A00219F01T-1.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00219F01T-1.jpg>) | 200 image | primary / document / CSS | 281 |
| M133 | [dukeahnmd.com/wp-content/uploads/2024/08/A00219F01T.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00219F01T.jpg>) | 200 image | primary / document / CSS | 341 |
| M134 | [dukeahnmd.com/wp-content/uploads/2024/08/A00219F03T.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00219F03T.jpg>) | 200 image | primary / document / CSS | 341 |
| M135 | [dukeahnmd.com/wp-content/uploads/2024/08/A00224F01.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00224F01.jpg>) | 200 image | primary / document / CSS | 161 |
| M136 | [dukeahnmd.com/wp-content/uploads/2024/08/A00224F02-150x150.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00224F02-150x150.jpg>) | 200 image | srcset-only | 161 |
| M137 | [dukeahnmd.com/wp-content/uploads/2024/08/A00224F02.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00224F02.jpg>) | 200 image | src + srcset | 159, 161 |
| M138 | [dukeahnmd.com/wp-content/uploads/2024/08/A00224F04.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00224F04.jpg>) | 200 image | primary / document / CSS | 161 |
| M139 | [dukeahnmd.com/wp-content/uploads/2024/08/A00224F05.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00224F05.jpg>) | 200 image | primary / document / CSS | 161 |
| M140 | [dukeahnmd.com/wp-content/uploads/2024/08/A00224F07-1.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00224F07-1.jpg>) | 200 image | primary / document / CSS | 161 |
| M141 | [dukeahnmd.com/wp-content/uploads/2024/08/A00233F01.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00233F01.jpg>) | 200 image | primary / document / CSS | 285 |
| M142 | [dukeahnmd.com/wp-content/uploads/2024/08/A00303F01.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00303F01.jpg>) | 200 image | primary / document / CSS | 283, 563 |
| M143 | [dukeahnmd.com/wp-content/uploads/2024/08/A00303F02.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00303F02.jpg>) | 200 image | primary / document / CSS | 283, 563 |
| M144 | [dukeahnmd.com/wp-content/uploads/2024/08/A00303F03.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00303F03.jpg>) | 200 image | primary / document / CSS | 283, 563 |
| M145 | [dukeahnmd.com/wp-content/uploads/2024/08/A00303F04.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00303F04.jpg>) | 200 image | primary / document / CSS | 283, 563 |
| M146 | [dukeahnmd.com/wp-content/uploads/2024/08/A00303F05.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00303F05.jpg>) | 200 image | primary / document / CSS | 283 |
| M147 | [dukeahnmd.com/wp-content/uploads/2024/08/A00303F06.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00303F06.jpg>) | 200 image | primary / document / CSS | 283, 563 |
| M148 | [dukeahnmd.com/wp-content/uploads/2024/08/A00303F07.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00303F07.jpg>) | 200 image | primary / document / CSS | 283, 563 |
| M149 | [dukeahnmd.com/wp-content/uploads/2024/08/A00303F08.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00303F08.jpg>) | 200 image | primary / document / CSS | 283, 563 |
| M150 | [dukeahnmd.com/wp-content/uploads/2024/08/A00303F09.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00303F09.jpg>) | 200 image | primary / document / CSS | 283, 563 |
| M151 | [dukeahnmd.com/wp-content/uploads/2024/08/A00303F10.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00303F10.jpg>) | 200 image | primary / document / CSS | 283, 563 |
| M152 | [dukeahnmd.com/wp-content/uploads/2024/08/A00303F11.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00303F11.jpg>) | 200 image | primary / document / CSS | 283, 563 |
| M153 | [dukeahnmd.com/wp-content/uploads/2024/08/A00303F12.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00303F12.jpg>) | 200 image | primary / document / CSS | 283, 563 |
| M154 | [dukeahnmd.com/wp-content/uploads/2024/08/A00303F13.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00303F13.jpg>) | 200 image | primary / document / CSS | 283, 563 |
| M155 | [dukeahnmd.com/wp-content/uploads/2024/08/A00303F14.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00303F14.jpg>) | 200 image | primary / document / CSS | 283, 563 |
| M156 | [dukeahnmd.com/wp-content/uploads/2024/08/A00313F01.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00313F01.jpg>) | 200 image | primary / document / CSS | 209 |
| M157 | [dukeahnmd.com/wp-content/uploads/2024/08/A00377F01T.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00377F01T.jpg>) | 200 image | primary / document / CSS | 281 |
| M158 | [dukeahnmd.com/wp-content/uploads/2024/08/A00377F02T.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00377F02T.jpg>) | 200 image | primary / document / CSS | 281 |
| M159 | [dukeahnmd.com/wp-content/uploads/2024/08/A00377F03.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00377F03.jpg>) | 200 image | primary / document / CSS | 281 |
| M160 | [dukeahnmd.com/wp-content/uploads/2024/08/A00377F04.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00377F04.jpg>) | 200 image | primary / document / CSS | 281 |
| M161 | [dukeahnmd.com/wp-content/uploads/2024/08/A00377F06T.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00377F06T.jpg>) | 200 image | primary / document / CSS | 281 |
| M162 | [dukeahnmd.com/wp-content/uploads/2024/08/A00377F07.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00377F07.jpg>) | 200 image | primary / document / CSS | 281 |
| M163 | [dukeahnmd.com/wp-content/uploads/2024/08/A00377F08T.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00377F08T.jpg>) | 200 image | primary / document / CSS | 281 |
| M164 | [dukeahnmd.com/wp-content/uploads/2024/08/A00377F09T.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00377F09T.jpg>) | 200 image | primary / document / CSS | 281 |
| M165 | [dukeahnmd.com/wp-content/uploads/2024/08/A00377F10T.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00377F10T.jpg>) | 200 image | primary / document / CSS | 281 |
| M166 | [dukeahnmd.com/wp-content/uploads/2024/08/A00377F11T.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00377F11T.jpg>) | 200 image | primary / document / CSS | 281 |
| M167 | [dukeahnmd.com/wp-content/uploads/2024/08/A00377F12.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00377F12.jpg>) | 200 image | primary / document / CSS | 281 |
| M168 | [dukeahnmd.com/wp-content/uploads/2024/08/A00377F13T.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00377F13T.jpg>) | 200 image | primary / document / CSS | 281 |
| M169 | [dukeahnmd.com/wp-content/uploads/2024/08/A00389F01T.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00389F01T.jpg>) | 200 image | primary / document / CSS | 289 |
| M170 | [dukeahnmd.com/wp-content/uploads/2024/08/A00389F02T-1.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00389F02T-1.jpg>) | 200 image | primary / document / CSS | 289 |
| M171 | [dukeahnmd.com/wp-content/uploads/2024/08/A00389F02T.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00389F02T.jpg>) | 200 image | src + srcset | 159 |
| M172 | [dukeahnmd.com/wp-content/uploads/2024/08/A00389F03T.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00389F03T.jpg>) | 200 image | primary / document / CSS | 289 |
| M173 | [dukeahnmd.com/wp-content/uploads/2024/08/A00389F04T.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00389F04T.jpg>) | 200 image | primary / document / CSS | 289 |
| M174 | [dukeahnmd.com/wp-content/uploads/2024/08/A00389F05T.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00389F05T.jpg>) | 200 image | primary / document / CSS | 289 |
| M175 | [dukeahnmd.com/wp-content/uploads/2024/08/A00389F06T.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00389F06T.jpg>) | 200 image | primary / document / CSS | 289 |
| M176 | [dukeahnmd.com/wp-content/uploads/2024/08/A00389F07T.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00389F07T.jpg>) | 200 image | primary / document / CSS | 289 |
| M177 | [dukeahnmd.com/wp-content/uploads/2024/08/A00389F09T.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00389F09T.jpg>) | 200 image | primary / document / CSS | 289 |
| M178 | [dukeahnmd.com/wp-content/uploads/2024/08/A00389F10T.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/A00389F10T.jpg>) | 200 image | primary / document / CSS | 289 |
| M179 | [dukeahnmd.com/wp-content/uploads/2024/08/Anatomy-1.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/Anatomy-1.jpg>) | 200 image | primary / document / CSS | 310 |
| M180 | [dukeahnmd.com/wp-content/uploads/2024/08/Anatomy.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/Anatomy.jpg>) | 200 image | primary / document / CSS | 302 |
| M181 | [dukeahnmd.com/wp-content/uploads/2024/08/Anatomy_DescImg.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/Anatomy_DescImg.jpg>) | 200 image | primary / document / CSS | 302 |
| M182 | [dukeahnmd.com/wp-content/uploads/2024/08/Anatomy_DescImg2.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/Anatomy_DescImg2.jpg>) | 200 image | primary / document / CSS | 302 |
| M183 | [dukeahnmd.com/wp-content/uploads/2024/08/Arthritis_Anatomy.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/Arthritis_Anatomy.jpg>) | 200 image | primary / document / CSS | 308 |
| M184 | [dukeahnmd.com/wp-content/uploads/2024/08/Arthritis_Doc_Exam.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/Arthritis_Doc_Exam.jpg>) | 200 image | primary / document / CSS | 308 |
| M185 | [dukeahnmd.com/wp-content/uploads/2024/08/Arthritis_Treatment.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/Arthritis_Treatment.jpg>) | 200 image | primary / document / CSS | 308 |
| M186 | [dukeahnmd.com/wp-content/uploads/2024/08/Arthritis_osteoarthritis.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/Arthritis_osteoarthritis.jpg>) | 200 image | primary / document / CSS | 308 |
| M187 | [dukeahnmd.com/wp-content/uploads/2024/08/Common-Knee-Injuries_img1.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/Common-Knee-Injuries_img1.jpg>) | 200 image | primary / document / CSS | 312 |
| M188 | [dukeahnmd.com/wp-content/uploads/2024/08/Common-Knee-Injuries_img10.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/Common-Knee-Injuries_img10.jpg>) | 200 image | primary / document / CSS | 312 |
| M189 | [dukeahnmd.com/wp-content/uploads/2024/08/Common-Knee-Injuries_img2.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/Common-Knee-Injuries_img2.jpg>) | 200 image | primary / document / CSS | 312 |
| M190 | [dukeahnmd.com/wp-content/uploads/2024/08/Common-Knee-Injuries_img3.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/Common-Knee-Injuries_img3.jpg>) | 200 image | primary / document / CSS | 312 |
| M191 | [dukeahnmd.com/wp-content/uploads/2024/08/Common-Knee-Injuries_img4.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/Common-Knee-Injuries_img4.jpg>) | 200 image | primary / document / CSS | 312 |
| M192 | [dukeahnmd.com/wp-content/uploads/2024/08/Common-Knee-Injuries_img5.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/Common-Knee-Injuries_img5.jpg>) | 200 image | primary / document / CSS | 312 |
| M193 | [dukeahnmd.com/wp-content/uploads/2024/08/Common-Knee-Injuries_img6.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/Common-Knee-Injuries_img6.jpg>) | 200 image | primary / document / CSS | 312 |
| M194 | [dukeahnmd.com/wp-content/uploads/2024/08/Common-Knee-Injuries_img7.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/Common-Knee-Injuries_img7.jpg>) | 200 image | primary / document / CSS | 312 |
| M195 | [dukeahnmd.com/wp-content/uploads/2024/08/Common-Knee-Injuries_img8.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/Common-Knee-Injuries_img8.jpg>) | 200 image | primary / document / CSS | 312 |
| M196 | [dukeahnmd.com/wp-content/uploads/2024/08/Common-Knee-Injuries_img9.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/Common-Knee-Injuries_img9.jpg>) | 200 image | primary / document / CSS | 312 |
| M197 | [dukeahnmd.com/wp-content/uploads/2024/08/Deep-Vein_img1.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/Deep-Vein_img1.jpg>) | 200 image | primary / document / CSS | 314 |
| M198 | [dukeahnmd.com/wp-content/uploads/2024/08/Deep-Vein_img2.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/Deep-Vein_img2.jpg>) | 200 image | primary / document / CSS | 314 |
| M199 | [dukeahnmd.com/wp-content/uploads/2024/08/Deep-Vein_img3.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/Deep-Vein_img3.jpg>) | 200 image | primary / document / CSS | 314 |
| M200 | [dukeahnmd.com/wp-content/uploads/2024/08/Doctor_Exam.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/Doctor_Exam.jpg>) | 200 image | primary / document / CSS | 302 |
| M201 | [dukeahnmd.com/wp-content/uploads/2024/08/Knee-Tendon-Bursitis_img1.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/Knee-Tendon-Bursitis_img1.jpg>) | 200 image | primary / document / CSS | 317 |
| M202 | [dukeahnmd.com/wp-content/uploads/2024/08/KneeArthroscopy_img1.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/KneeArthroscopy_img1.jpg>) | 200 image | primary / document / CSS | 319 |
| M203 | [dukeahnmd.com/wp-content/uploads/2024/08/KneeArthroscopy_img2.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/KneeArthroscopy_img2.jpg>) | 200 image | primary / document / CSS | 319 |
| M204 | [dukeahnmd.com/wp-content/uploads/2024/08/KneeArthroscopy_img3.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/KneeArthroscopy_img3.jpg>) | 200 image | primary / document / CSS | 319 |
| M205 | [dukeahnmd.com/wp-content/uploads/2024/08/KneeArthroscopy_img4.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/KneeArthroscopy_img4.jpg>) | 200 image | primary / document / CSS | 319 |
| M206 | [dukeahnmd.com/wp-content/uploads/2024/08/KneeArthroscopy_img5.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/KneeArthroscopy_img5.jpg>) | 200 image | primary / document / CSS | 319 |
| M207 | [dukeahnmd.com/wp-content/uploads/2024/08/KneeArthroscopy_img6-1.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/KneeArthroscopy_img6-1.jpg>) | 200 image | primary / document / CSS | 319 |
| M208 | [dukeahnmd.com/wp-content/uploads/2024/08/KneeArthroscopy_img7.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/KneeArthroscopy_img7.jpg>) | 200 image | primary / document / CSS | 319 |
| M209 | [dukeahnmd.com/wp-content/uploads/2024/08/Natural_History_Img1.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/Natural_History_Img1.jpg>) | 200 image | primary / document / CSS | 302 |
| M210 | [dukeahnmd.com/wp-content/uploads/2024/08/Natural_History_Img2.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/Natural_History_Img2.jpg>) | 200 image | primary / document / CSS | 302 |
| M211 | [dukeahnmd.com/wp-content/uploads/2024/08/ProHealth_New_Problem_Questionnaire.pdf](<https://dukeahnmd.com/wp-content/uploads/2024/08/ProHealth_New_Problem_Questionnaire.pdf>) | 200 PDF | primary / document / CSS | 10, 19 |
| M212 | [dukeahnmd.com/wp-content/uploads/2024/08/ProHealth_Patient_Past_Medical_History.pdf](<https://dukeahnmd.com/wp-content/uploads/2024/08/ProHealth_Patient_Past_Medical_History.pdf>) | 200 PDF | primary / document / CSS | 10, 19 |
| M213 | [dukeahnmd.com/wp-content/uploads/2024/08/Prohealth-Patient-InfoSheet-2016.pdf](<https://dukeahnmd.com/wp-content/uploads/2024/08/Prohealth-Patient-InfoSheet-2016.pdf>) | 200 PDF | primary / document / CSS | 19 |
| M214 | [dukeahnmd.com/wp-content/uploads/2024/08/Prohealth_Financial_Policy_2of2.pdf](<https://dukeahnmd.com/wp-content/uploads/2024/08/Prohealth_Financial_Policy_2of2.pdf>) | 200 PDF | primary / document / CSS | 10, 19 |
| M215 | [dukeahnmd.com/wp-content/uploads/2024/08/Pt.-Information-Sheet-Dr.DukeAhn_compressed.pdf](<https://dukeahnmd.com/wp-content/uploads/2024/08/Pt.-Information-Sheet-Dr.DukeAhn_compressed.pdf>) | 200 PDF | primary / document / CSS | 10 |
| M216 | [dukeahnmd.com/wp-content/uploads/2024/08/Quadriceps_Img.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/Quadriceps_Img.jpg>) | 200 image | primary / document / CSS | 302 |
| M217 | [dukeahnmd.com/wp-content/uploads/2024/08/Recover_Home.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/Recover_Home.jpg>) | 200 image | primary / document / CSS | 304 |
| M218 | [dukeahnmd.com/wp-content/uploads/2024/08/SurgicalProcedure_Img.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/SurgicalProcedure_Img.jpg>) | 200 image | primary / document / CSS | 302 |
| M219 | [dukeahnmd.com/wp-content/uploads/2024/08/SurgicalProcedure_Img2.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/SurgicalProcedure_Img2.jpg>) | 200 image | primary / document / CSS | 302 |
| M220 | [dukeahnmd.com/wp-content/uploads/2024/08/SurgicalProcedure_Img3.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/SurgicalProcedure_Img3.jpg>) | 200 image | primary / document / CSS | 302 |
| M221 | [dukeahnmd.com/wp-content/uploads/2024/08/Total-Knee_Desc.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/Total-Knee_Desc.jpg>) | 200 image | primary / document / CSS | 310 |
| M222 | [dukeahnmd.com/wp-content/uploads/2024/08/Total-Knee_Orthopaedic.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/Total-Knee_Orthopaedic.jpg>) | 200 image | primary / document / CSS | 310 |
| M223 | [dukeahnmd.com/wp-content/uploads/2024/08/Total-Knee_RecoveryHome.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/Total-Knee_RecoveryHome.jpg>) | 200 image | primary / document / CSS | 310 |
| M224 | [dukeahnmd.com/wp-content/uploads/2024/08/Total-Knee_causes.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/Total-Knee_causes.jpg>) | 200 image | primary / document / CSS | 310 |
| M225 | [dukeahnmd.com/wp-content/uploads/2024/08/Total-Knee_hospital_Says.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/Total-Knee_hospital_Says.jpg>) | 200 image | primary / document / CSS | 310 |
| M226 | [dukeahnmd.com/wp-content/uploads/2024/08/Total-Knee_possible-Comp.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/Total-Knee_possible-Comp.jpg>) | 200 image | primary / document / CSS | 310 |
| M227 | [dukeahnmd.com/wp-content/uploads/2024/08/Total-Knee_surgery-recom.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/Total-Knee_surgery-recom.jpg>) | 200 image | primary / document / CSS | 310 |
| M228 | [dukeahnmd.com/wp-content/uploads/2024/08/Total-Knee_surgery_Img1.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/Total-Knee_surgery_Img1.jpg>) | 200 image | primary / document / CSS | 310 |
| M229 | [dukeahnmd.com/wp-content/uploads/2024/08/Total-Knee_surgery_Img2.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/Total-Knee_surgery_Img2.jpg>) | 200 image | primary / document / CSS | 310 |
| M230 | [dukeahnmd.com/wp-content/uploads/2024/08/aahks-1.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/aahks-1.jpg>) | 200 image | primary / document / CSS | 336 |
| M231 | [dukeahnmd.com/wp-content/uploads/2024/08/aakp-img1.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/aakp-img1.jpg>) | 200 image | primary / document / CSS | 211 |
| M232 | [dukeahnmd.com/wp-content/uploads/2024/08/aakp-img2.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/aakp-img2.jpg>) | 200 image | primary / document / CSS | 211 |
| M233 | [dukeahnmd.com/wp-content/uploads/2024/08/aakp-img3.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/aakp-img3.jpg>) | 200 image | primary / document / CSS | 211 |
| M234 | [dukeahnmd.com/wp-content/uploads/2024/08/aakp-img4.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/aakp-img4.jpg>) | 200 image | primary / document / CSS | 211 |
| M235 | [dukeahnmd.com/wp-content/uploads/2024/08/accolade_hip.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/accolade_hip.jpg>) | 200 image | primary / document / CSS | 327 |
| M236 | [dukeahnmd.com/wp-content/uploads/2024/08/acr-img1.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/acr-img1.jpg>) | 200 image | primary / document / CSS | 149 |
| M237 | [dukeahnmd.com/wp-content/uploads/2024/08/acr-img2.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/acr-img2.jpg>) | 200 image | primary / document / CSS | 149 |
| M238 | [dukeahnmd.com/wp-content/uploads/2024/08/acr-img3.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/acr-img3.jpg>) | 200 image | primary / document / CSS | 149 |
| M239 | [dukeahnmd.com/wp-content/uploads/2024/08/acr-img4.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/acr-img4.jpg>) | 200 image | primary / document / CSS | 149 |
| M240 | [dukeahnmd.com/wp-content/uploads/2024/08/aow-img1-251x300.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/aow-img1-251x300.jpg>) | 200 image | primary / document / CSS | 153 |
| M241 | [dukeahnmd.com/wp-content/uploads/2024/08/aow-img2.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/aow-img2.jpg>) | 200 image | primary / document / CSS | 153 |
| M242 | [dukeahnmd.com/wp-content/uploads/2024/08/aow-img3.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/aow-img3.jpg>) | 200 image | primary / document / CSS | 153 |
| M243 | [dukeahnmd.com/wp-content/uploads/2024/08/aow-img4.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/aow-img4.jpg>) | 200 image | primary / document / CSS | 153 |
| M244 | [dukeahnmd.com/wp-content/uploads/2024/08/aow-img5.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/aow-img5.jpg>) | 200 image | primary / document / CSS | 153 |
| M245 | [dukeahnmd.com/wp-content/uploads/2024/08/aow-img6.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/aow-img6.jpg>) | 200 image | primary / document / CSS | 153 |
| M246 | [dukeahnmd.com/wp-content/uploads/2024/08/aow-img7.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/aow-img7.jpg>) | 200 image | primary / document / CSS | 153 |
| M247 | [dukeahnmd.com/wp-content/uploads/2024/08/aow-img8.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/aow-img8.jpg>) | 200 image | primary / document / CSS | 153 |
| M248 | [dukeahnmd.com/wp-content/uploads/2024/08/aow-img9.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/aow-img9.jpg>) | 200 image | primary / document / CSS | 153 |
| M249 | [dukeahnmd.com/wp-content/uploads/2024/08/arthritic_shoulder_w.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/arthritic_shoulder_w.jpg>) | 200 image | primary / document / CSS | 239 |
| M250 | [dukeahnmd.com/wp-content/uploads/2024/08/cc-img1.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/cc-img1.jpg>) | 200 image | primary / document / CSS | 93 |
| M251 | [dukeahnmd.com/wp-content/uploads/2024/08/cc-img2.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/cc-img2.jpg>) | 200 image | primary / document / CSS | 93 |
| M252 | [dukeahnmd.com/wp-content/uploads/2024/08/cnbh-img1.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/cnbh-img1.jpg>) | 200 image | primary / document / CSS | 135 |
| M253 | [dukeahnmd.com/wp-content/uploads/2024/08/cnbh-img2.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/cnbh-img2.jpg>) | 200 image | primary / document / CSS | 135 |
| M254 | [dukeahnmd.com/wp-content/uploads/2024/08/diseased-joint-img.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/diseased-joint-img.jpg>) | 200 image | primary / document / CSS | 157 |
| M255 | [dukeahnmd.com/wp-content/uploads/2024/08/ffws-img1.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/ffws-img1.jpg>) | 200 image | primary / document / CSS | 133 |
| M256 | [dukeahnmd.com/wp-content/uploads/2024/08/ffws-img2.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/ffws-img2.jpg>) | 200 image | primary / document / CSS | 133 |
| M257 | [dukeahnmd.com/wp-content/uploads/2024/08/ffws-img3.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/ffws-img3.jpg>) | 200 image | primary / document / CSS | 133 |
| M258 | [dukeahnmd.com/wp-content/uploads/2024/08/ffws-img4.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/ffws-img4.jpg>) | 200 image | primary / document / CSS | 133 |
| M259 | [dukeahnmd.com/wp-content/uploads/2024/08/foot.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/foot.jpg>) | 200 image | primary / document / CSS | 80 |
| M260 | [dukeahnmd.com/wp-content/uploads/2024/08/fractures-broken-bones-img1.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/fractures-broken-bones-img1.jpg>) | 200 image | primary / document / CSS | 233 |
| M261 | [dukeahnmd.com/wp-content/uploads/2024/08/fractures-broken-bones-img2.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/fractures-broken-bones-img2.jpg>) | 200 image | primary / document / CSS | 233 |
| M262 | [dukeahnmd.com/wp-content/uploads/2024/08/fractures-broken-bones-img3.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/fractures-broken-bones-img3.jpg>) | 200 image | primary / document / CSS | 233 |
| M263 | [dukeahnmd.com/wp-content/uploads/2024/08/fractures-broken-bones-img4.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/fractures-broken-bones-img4.jpg>) | 200 image | primary / document / CSS | 233 |
| M264 | [dukeahnmd.com/wp-content/uploads/2024/08/fsf-img1.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/fsf-img1.jpg>) | 200 image | primary / document / CSS | 382 |
| M265 | [dukeahnmd.com/wp-content/uploads/2024/08/fsf-img3.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/fsf-img3.jpg>) | 200 image | primary / document / CSS | 382 |
| M266 | [dukeahnmd.com/wp-content/uploads/2024/08/fsf-img4.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/fsf-img4.jpg>) | 200 image | primary / document / CSS | 382 |
| M267 | [dukeahnmd.com/wp-content/uploads/2024/08/fsf-img5.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/fsf-img5.jpg>) | 200 image | primary / document / CSS | 382 |
| M268 | [dukeahnmd.com/wp-content/uploads/2024/08/hamstring_Img.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/hamstring_Img.jpg>) | 200 image | primary / document / CSS | 302 |
| M269 | [dukeahnmd.com/wp-content/uploads/2024/08/hbea-img1.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/hbea-img1.jpg>) | 200 image | primary / document / CSS | 137 |
| M270 | [dukeahnmd.com/wp-content/uploads/2024/08/hbea-img2.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/hbea-img2.jpg>) | 200 image | primary / document / CSS | 137 |
| M271 | [dukeahnmd.com/wp-content/uploads/2024/08/hbea-img3.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/hbea-img3.jpg>) | 200 image | primary / document / CSS | 137 |
| M272 | [dukeahnmd.com/wp-content/uploads/2024/08/hbea-img4.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/hbea-img4.jpg>) | 200 image | primary / document / CSS | 137 |
| M273 | [dukeahnmd.com/wp-content/uploads/2024/08/hbea-img5.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/hbea-img5.jpg>) | 200 image | primary / document / CSS | 137 |
| M274 | [dukeahnmd.com/wp-content/uploads/2024/08/hip-fracture-img10.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/hip-fracture-img10.jpg>) | 200 image | primary / document / CSS | 357 |
| M275 | [dukeahnmd.com/wp-content/uploads/2024/08/hip-fracture-img11.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/hip-fracture-img11.jpg>) | 200 image | primary / document / CSS | 357 |
| M276 | [dukeahnmd.com/wp-content/uploads/2024/08/hip-fracture-img12.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/hip-fracture-img12.jpg>) | 200 image | primary / document / CSS | 357 |
| M277 | [dukeahnmd.com/wp-content/uploads/2024/08/hip-fracture-img16.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/hip-fracture-img16.jpg>) | 200 image | primary / document / CSS | 357 |
| M278 | [dukeahnmd.com/wp-content/uploads/2024/08/hip-fracture-img2.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/hip-fracture-img2.jpg>) | 200 image | primary / document / CSS | 357 |
| M279 | [dukeahnmd.com/wp-content/uploads/2024/08/hip-fracture-img3.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/hip-fracture-img3.jpg>) | 200 image | primary / document / CSS | 357 |
| M280 | [dukeahnmd.com/wp-content/uploads/2024/08/hip-fracture-img4.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/hip-fracture-img4.jpg>) | 200 image | primary / document / CSS | 357 |
| M281 | [dukeahnmd.com/wp-content/uploads/2024/08/hip-fracture-img5.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/hip-fracture-img5.jpg>) | 200 image | primary / document / CSS | 357 |
| M282 | [dukeahnmd.com/wp-content/uploads/2024/08/hip-fracture-img6.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/hip-fracture-img6.jpg>) | 200 image | primary / document / CSS | 357 |
| M283 | [dukeahnmd.com/wp-content/uploads/2024/08/hip-fracture-img8.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/hip-fracture-img8.jpg>) | 200 image | primary / document / CSS | 357 |
| M284 | [dukeahnmd.com/wp-content/uploads/2024/08/hip-fracture-img9.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/hip-fracture-img9.jpg>) | 200 image | primary / document / CSS | 357 |
| M285 | [dukeahnmd.com/wp-content/uploads/2024/08/hip-implants-img10.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/hip-implants-img10.jpg>) | 200 image | primary / document / CSS | 359 |
| M286 | [dukeahnmd.com/wp-content/uploads/2024/08/hip-implants-img11.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/hip-implants-img11.jpg>) | 200 image | primary / document / CSS | 359 |
| M287 | [dukeahnmd.com/wp-content/uploads/2024/08/hip-implants-img12-1.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/hip-implants-img12-1.jpg>) | 200 image | primary / document / CSS | 359 |
| M288 | [dukeahnmd.com/wp-content/uploads/2024/08/hip-implants-img13.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/hip-implants-img13.jpg>) | 200 image | primary / document / CSS | 359 |
| M289 | [dukeahnmd.com/wp-content/uploads/2024/08/hip-implants-img5.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/hip-implants-img5.jpg>) | 200 image | primary / document / CSS | 359 |
| M290 | [dukeahnmd.com/wp-content/uploads/2024/08/hip-implants-img6.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/hip-implants-img6.jpg>) | 200 image | primary / document / CSS | 359 |
| M291 | [dukeahnmd.com/wp-content/uploads/2024/08/hip-implants-img7.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/hip-implants-img7.jpg>) | 200 image | primary / document / CSS | 359 |
| M292 | [dukeahnmd.com/wp-content/uploads/2024/08/hip-strains-img1.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/hip-strains-img1.jpg>) | 200 image | primary / document / CSS | 361 |
| M293 | [dukeahnmd.com/wp-content/uploads/2024/08/hip-strains-img2.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/hip-strains-img2.jpg>) | 200 image | primary / document / CSS | 361 |
| M294 | [dukeahnmd.com/wp-content/uploads/2024/08/how-much-flexion.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/how-much-flexion.jpg>) | 200 image | primary / document / CSS | 296 |
| M295 | [dukeahnmd.com/wp-content/uploads/2024/08/img1-osteoarthritis.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/img1-osteoarthritis.jpg>) | 200 image | primary / document / CSS | 147 |
| M296 | [dukeahnmd.com/wp-content/uploads/2024/08/img2-osteoarthritis.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/img2-osteoarthritis.jpg>) | 200 image | primary / document / CSS | 147 |
| M297 | [dukeahnmd.com/wp-content/uploads/2024/08/mekoclickher.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/mekoclickher.jpg>) | 200 image | primary / document / CSS | 8 |
| M298 | [dukeahnmd.com/wp-content/uploads/2024/08/non-surgical.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/non-surgical.jpg>) | 200 image | primary / document / CSS | 343 |
| M299 | [dukeahnmd.com/wp-content/uploads/2024/08/normal_knee_w.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/normal_knee_w.jpg>) | 200 image | primary / document / CSS | 291 |
| M300 | [dukeahnmd.com/wp-content/uploads/2024/08/normal_shoulder_w.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/normal_shoulder_w.jpg>) | 200 image | primary / document / CSS | 239 |
| M301 | [dukeahnmd.com/wp-content/uploads/2024/08/orthopaedic-trauma-logo.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/orthopaedic-trauma-logo.jpg>) | 200 image | primary / document / CSS | 357, 382 |
| M302 | [dukeahnmd.com/wp-content/uploads/2024/08/osteoporosis-img1.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/osteoporosis-img1.jpg>) | 200 image | primary / document / CSS | 119, 128 |
| M303 | [dukeahnmd.com/wp-content/uploads/2024/08/osteoporosis-img2.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/osteoporosis-img2.jpg>) | 200 image | primary / document / CSS | 119, 128 |
| M304 | [dukeahnmd.com/wp-content/uploads/2024/08/osteoporosis-img3.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/osteoporosis-img3.jpg>) | 200 image | primary / document / CSS | 119, 128 |
| M305 | [dukeahnmd.com/wp-content/uploads/2024/08/pelvis-img1.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/pelvis-img1.jpg>) | 200 image | primary / document / CSS | 345 |
| M306 | [dukeahnmd.com/wp-content/uploads/2024/08/pelvis-img10.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/pelvis-img10.jpg>) | 200 image | primary / document / CSS | 345 |
| M307 | [dukeahnmd.com/wp-content/uploads/2024/08/pelvis-img2.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/pelvis-img2.jpg>) | 200 image | primary / document / CSS | 345 |
| M308 | [dukeahnmd.com/wp-content/uploads/2024/08/pelvis-img3.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/pelvis-img3.jpg>) | 200 image | primary / document / CSS | 345 |
| M309 | [dukeahnmd.com/wp-content/uploads/2024/08/pelvis-img4.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/pelvis-img4.jpg>) | 200 image | primary / document / CSS | 345 |
| M310 | [dukeahnmd.com/wp-content/uploads/2024/08/pelvis-img5.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/pelvis-img5.jpg>) | 200 image | primary / document / CSS | 345 |
| M311 | [dukeahnmd.com/wp-content/uploads/2024/08/pelvis-img6.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/pelvis-img6.jpg>) | 200 image | primary / document / CSS | 345 |
| M312 | [dukeahnmd.com/wp-content/uploads/2024/08/pelvis-img7.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/pelvis-img7.jpg>) | 200 image | primary / document / CSS | 345 |
| M313 | [dukeahnmd.com/wp-content/uploads/2024/08/pelvis-img8.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/pelvis-img8.jpg>) | 200 image | primary / document / CSS | 345 |
| M314 | [dukeahnmd.com/wp-content/uploads/2024/08/pelvis-img9.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/pelvis-img9.jpg>) | 200 image | primary / document / CSS | 345 |
| M315 | [dukeahnmd.com/wp-content/uploads/2024/08/perthes-img2.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/perthes-img2.jpg>) | 200 image | primary / document / CSS | 373 |
| M316 | [dukeahnmd.com/wp-content/uploads/2024/08/perthes-img3.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/perthes-img3.jpg>) | 200 image | primary / document / CSS | 373 |
| M317 | [dukeahnmd.com/wp-content/uploads/2024/08/perthes-img4.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/perthes-img4.jpg>) | 200 image | primary / document / CSS | 373 |
| M318 | [dukeahnmd.com/wp-content/uploads/2024/08/perthes-img5.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/perthes-img5.jpg>) | 200 image | primary / document / CSS | 373 |
| M319 | [dukeahnmd.com/wp-content/uploads/2024/08/pf-img1.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/pf-img1.jpg>) | 200 image | primary / document / CSS | 235 |
| M320 | [dukeahnmd.com/wp-content/uploads/2024/08/pf-img10.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/pf-img10.jpg>) | 200 image | primary / document / CSS | 235 |
| M321 | [dukeahnmd.com/wp-content/uploads/2024/08/pf-img2.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/pf-img2.jpg>) | 200 image | primary / document / CSS | 235 |
| M322 | [dukeahnmd.com/wp-content/uploads/2024/08/pf-img3.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/pf-img3.jpg>) | 200 image | primary / document / CSS | 235 |
| M323 | [dukeahnmd.com/wp-content/uploads/2024/08/pf-img4-1.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/pf-img4-1.jpg>) | 200 image | primary / document / CSS | 235 |
| M324 | [dukeahnmd.com/wp-content/uploads/2024/08/pf-img4.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/pf-img4.jpg>) | 200 image | primary / document / CSS | 235 |
| M325 | [dukeahnmd.com/wp-content/uploads/2024/08/pf-img6.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/pf-img6.jpg>) | 200 image | primary / document / CSS | 235 |
| M326 | [dukeahnmd.com/wp-content/uploads/2024/08/pf-img7.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/pf-img7.jpg>) | 200 image | primary / document / CSS | 235 |
| M327 | [dukeahnmd.com/wp-content/uploads/2024/08/pf-img8.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/pf-img8.jpg>) | 200 image | primary / document / CSS | 235 |
| M328 | [dukeahnmd.com/wp-content/uploads/2024/08/pf-img9.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/pf-img9.jpg>) | 200 image | primary / document / CSS | 235 |
| M329 | [dukeahnmd.com/wp-content/uploads/2024/08/pkr_Img1.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/pkr_Img1.jpg>) | 200 image | primary / document / CSS | 293 |
| M330 | [dukeahnmd.com/wp-content/uploads/2024/08/posna-logo-1.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/posna-logo-1.jpg>) | 200 image | primary / document / CSS | 113, 343, 371, 373, 378 |
| M331 | [dukeahnmd.com/wp-content/uploads/2024/08/posna-logo.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/posna-logo.jpg>) | 200 image | primary / document / CSS | 93, 211 |
| M332 | [dukeahnmd.com/wp-content/uploads/2024/08/ra-img1.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/ra-img1.jpg>) | 200 image | primary / document / CSS | 143 |
| M333 | [dukeahnmd.com/wp-content/uploads/2024/08/ra-img2.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/ra-img2.jpg>) | 200 image | primary / document / CSS | 143 |
| M334 | [dukeahnmd.com/wp-content/uploads/2024/08/ra-img3.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/ra-img3.jpg>) | 200 image | primary / document / CSS | 143 |
| M335 | [dukeahnmd.com/wp-content/uploads/2024/08/rafa-img1.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/rafa-img1.jpg>) | 200 image | primary / document / CSS | 141 |
| M336 | [dukeahnmd.com/wp-content/uploads/2024/08/rafa-img10.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/rafa-img10.jpg>) | 200 image | primary / document / CSS | 141 |
| M337 | [dukeahnmd.com/wp-content/uploads/2024/08/rafa-img11.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/rafa-img11.jpg>) | 200 image | primary / document / CSS | 141 |
| M338 | [dukeahnmd.com/wp-content/uploads/2024/08/rafa-img12.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/rafa-img12.jpg>) | 200 image | primary / document / CSS | 141 |
| M339 | [dukeahnmd.com/wp-content/uploads/2024/08/rafa-img13.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/rafa-img13.jpg>) | 200 image | primary / document / CSS | 141 |
| M340 | [dukeahnmd.com/wp-content/uploads/2024/08/rafa-img2.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/rafa-img2.jpg>) | 200 image | primary / document / CSS | 141 |
| M341 | [dukeahnmd.com/wp-content/uploads/2024/08/rafa-img3.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/rafa-img3.jpg>) | 200 image | primary / document / CSS | 141 |
| M342 | [dukeahnmd.com/wp-content/uploads/2024/08/rafa-img4.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/rafa-img4.jpg>) | 200 image | primary / document / CSS | 141 |
| M343 | [dukeahnmd.com/wp-content/uploads/2024/08/rafa-img5.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/rafa-img5.jpg>) | 200 image | primary / document / CSS | 141 |
| M344 | [dukeahnmd.com/wp-content/uploads/2024/08/rafa-img6.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/rafa-img6.jpg>) | 200 image | primary / document / CSS | 141 |
| M345 | [dukeahnmd.com/wp-content/uploads/2024/08/rafa-img7.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/rafa-img7.jpg>) | 200 image | primary / document / CSS | 141 |
| M346 | [dukeahnmd.com/wp-content/uploads/2024/08/rafa-img8.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/rafa-img8.jpg>) | 200 image | primary / document / CSS | 141 |
| M347 | [dukeahnmd.com/wp-content/uploads/2024/08/rafa-img9.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/rafa-img9.jpg>) | 200 image | primary / document / CSS | 141 |
| M348 | [dukeahnmd.com/wp-content/uploads/2024/08/replaced_shoulder_w.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/replaced_shoulder_w.jpg>) | 200 image | primary / document / CSS | 239 |
| M349 | [dukeahnmd.com/wp-content/uploads/2024/08/shoulder1.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/shoulder1.jpg>) | 200 image | primary / document / CSS | 256 |
| M350 | [dukeahnmd.com/wp-content/uploads/2024/08/slipped-capital-img2.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/slipped-capital-img2.jpg>) | 200 image | primary / document / CSS | 378 |
| M351 | [dukeahnmd.com/wp-content/uploads/2024/08/slipped-capital-img3.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/slipped-capital-img3.jpg>) | 200 image | primary / document / CSS | 378 |
| M352 | [dukeahnmd.com/wp-content/uploads/2024/08/slipped-capital-img4.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/slipped-capital-img4.jpg>) | 200 image | primary / document / CSS | 378 |
| M353 | [dukeahnmd.com/wp-content/uploads/2024/08/slipped-capital-img5.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/slipped-capital-img5.jpg>) | 200 image | primary / document / CSS | 378 |
| M354 | [dukeahnmd.com/wp-content/uploads/2024/08/slipped-capital-img8.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/slipped-capital-img8.jpg>) | 200 image | primary / document / CSS | 378 |
| M355 | [dukeahnmd.com/wp-content/uploads/2024/08/snapping-img1.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/snapping-img1.jpg>) | 200 image | primary / document / CSS | 380 |
| M356 | [dukeahnmd.com/wp-content/uploads/2024/08/snapping-img2.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/snapping-img2.jpg>) | 200 image | primary / document / CSS | 380 |
| M357 | [dukeahnmd.com/wp-content/uploads/2024/08/snapping-img3.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/snapping-img3.jpg>) | 200 image | primary / document / CSS | 380 |
| M358 | [dukeahnmd.com/wp-content/uploads/2024/08/snapping-img4.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/snapping-img4.jpg>) | 200 image | primary / document / CSS | 380 |
| M359 | [dukeahnmd.com/wp-content/uploads/2024/08/snapping-img5.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/snapping-img5.jpg>) | 200 image | primary / document / CSS | 380 |
| M360 | [dukeahnmd.com/wp-content/uploads/2024/08/surgical_ChoicesImg.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/surgical_ChoicesImg.jpg>) | 200 image | primary / document / CSS | 302 |
| M361 | [dukeahnmd.com/wp-content/uploads/2024/08/thighbone-femur-img2.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/thighbone-femur-img2.jpg>) | 200 image | primary / document / CSS | 371 |
| M362 | [dukeahnmd.com/wp-content/uploads/2024/08/thighbone-femur-img3.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/thighbone-femur-img3.jpg>) | 200 image | primary / document / CSS | 371 |
| M363 | [dukeahnmd.com/wp-content/uploads/2024/08/thighbone-femur-img4.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/thighbone-femur-img4.jpg>) | 200 image | primary / document / CSS | 371 |
| M364 | [dukeahnmd.com/wp-content/uploads/2024/08/thr-img1.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/thr-img1.jpg>) | 200 image | primary / document / CSS | 384 |
| M365 | [dukeahnmd.com/wp-content/uploads/2024/08/thr-img10.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/thr-img10.jpg>) | 200 image | primary / document / CSS | 384 |
| M366 | [dukeahnmd.com/wp-content/uploads/2024/08/thr-img11.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/thr-img11.jpg>) | 200 image | primary / document / CSS | 384 |
| M367 | [dukeahnmd.com/wp-content/uploads/2024/08/thr-img12.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/thr-img12.jpg>) | 200 image | primary / document / CSS | 384 |
| M368 | [dukeahnmd.com/wp-content/uploads/2024/08/thr-img13.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/thr-img13.jpg>) | 200 image | primary / document / CSS | 384 |
| M369 | [dukeahnmd.com/wp-content/uploads/2024/08/thr-img3.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/thr-img3.jpg>) | 200 image | primary / document / CSS | 384 |
| M370 | [dukeahnmd.com/wp-content/uploads/2024/08/thr-img4.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/thr-img4.jpg>) | 200 image | primary / document / CSS | 384 |
| M371 | [dukeahnmd.com/wp-content/uploads/2024/08/thr-img5.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/thr-img5.jpg>) | 200 image | primary / document / CSS | 384 |
| M372 | [dukeahnmd.com/wp-content/uploads/2024/08/thr-img6.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/thr-img6.jpg>) | 200 image | primary / document / CSS | 384 |
| M373 | [dukeahnmd.com/wp-content/uploads/2024/08/thr-img7.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/thr-img7.jpg>) | 200 image | primary / document / CSS | 384 |
| M374 | [dukeahnmd.com/wp-content/uploads/2024/08/thr-img8.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/thr-img8.jpg>) | 200 image | primary / document / CSS | 384 |
| M375 | [dukeahnmd.com/wp-content/uploads/2024/08/thr-img9.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/thr-img9.jpg>) | 200 image | primary / document / CSS | 384 |
| M376 | [dukeahnmd.com/wp-content/uploads/2024/08/tjr1.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/tjr1.jpg>) | 200 image | primary / document / CSS | 248 |
| M377 | [dukeahnmd.com/wp-content/uploads/2024/08/tjr2.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/tjr2.jpg>) | 200 image | primary / document / CSS | 248 |
| M378 | [dukeahnmd.com/wp-content/uploads/2024/08/toh-img1-1.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/toh-img1-1.jpg>) | 200 image | primary / document / CSS | 103 |
| M379 | [dukeahnmd.com/wp-content/uploads/2024/08/toh-img1.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/toh-img1.jpg>) | 200 image | primary / document / CSS | 559 |
| M380 | [dukeahnmd.com/wp-content/uploads/2024/08/toh-img2-1.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/toh-img2-1.jpg>) | 200 image | primary / document / CSS | 103 |
| M381 | [dukeahnmd.com/wp-content/uploads/2024/08/toh-img2.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/toh-img2.jpg>) | 200 image | primary / document / CSS | 559 |
| M382 | [dukeahnmd.com/wp-content/uploads/2024/08/toh-img3-1.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/toh-img3-1.jpg>) | 200 image | primary / document / CSS | 103 |
| M383 | [dukeahnmd.com/wp-content/uploads/2024/08/toh-img3.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/toh-img3.jpg>) | 200 image | primary / document / CSS | 559 |
| M384 | [dukeahnmd.com/wp-content/uploads/2024/08/toh-img4-1.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/toh-img4-1.jpg>) | 200 image | primary / document / CSS | 103 |
| M385 | [dukeahnmd.com/wp-content/uploads/2024/08/toh-img4.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/toh-img4.jpg>) | 200 image | primary / document / CSS | 559 |
| M386 | [dukeahnmd.com/wp-content/uploads/2024/08/total_knee_arthritic_w.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/total_knee_arthritic_w.jpg>) | 200 image | primary / document / CSS | 291 |
| M387 | [dukeahnmd.com/wp-content/uploads/2024/08/totalkneewomen4.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/totalkneewomen4.jpg>) | 200 image | primary / document / CSS | 296 |
| M388 | [dukeahnmd.com/wp-content/uploads/2024/08/ultrasound-transducer.jpg](<https://dukeahnmd.com/wp-content/uploads/2024/08/ultrasound-transducer.jpg>) | 200 image | primary / document / CSS | 341 |

## Appendix C — Additional outbound link inventory

### C.1 Insurance and affiliation link labels

Exact link-label mapping from the rendered insurance page. These are observed destinations, not a current-coverage endorsement or a complete external-site functionality test. Plain-text entries are identified in section 5.4.

| Published link label | Exact destination |
| --- | --- |
| Aetna | [https://www.aetna.com/](<https://www.aetna.com/>) |
| Blue Cross | [https://www.bluecrossca.com/](<https://www.bluecrossca.com/>) |
| Cigna | [https://www.cigna.com/](<https://www.cigna.com/>) |
| Health Net | [https://www.healthnet.com/](<https://www.healthnet.com/>) |
| Multiplan | [https://www.multiplan.us/](<https://www.multiplan.us/>) |
| Tricare | [https://tricare.mil/](<https://tricare.mil/>) |
| United Health Care | [https://www.uhc.com/](<https://www.uhc.com/>) |
| Los Alamitos Medical Center | [https://www.losalamitosmedctr.com/](<https://www.losalamitosmedctr.com/>) |
| La Palma Intercommunity Hospital | [https://lapalmaintercommunityhospital.com/](<https://lapalmaintercommunityhospital.com/>) |
| Alamitos IPA | [http://coasthealthcare.net/1_AIPA.htm](<http://coasthealthcare.net/1_AIPA.htm>) |
| Alignment Health Plan | [https://www.alignmenthealthplan.com/](<https://www.alignmenthealthplan.com/>) |
| Angeles IPA | [https://angelesipa.com/](<https://angelesipa.com/>) |
| AppleCare IPA | [https://www.applecaremedical.com/](<https://www.applecaremedical.com/>) |
| Brand New Day | [https://www.bndhmo.com/en](<https://www.bndhmo.com/en>) |
| Brookshire IPA | [https://careclosetome.com/](<https://careclosetome.com/>) |
| CA Pacific Physicians | [http://www.healthsmartmso.com/ourClients.php](<http://www.healthsmartmso.com/ourClients.php>) |
| Caremore | [http://www.caremore.com/](<http://www.caremore.com/>) |
| Global Care Medical Grp | [https://globalcaremedgroup.com/](<https://globalcaremedgroup.com/>) |
| Health Care LA IPA | [https://healthcarela.org/](<https://healthcarela.org/>) |
| LA Care Health Plan | [https://www.lacare.org/](<https://www.lacare.org/>) |
| Lakewood IPA | [https://careclosetome.com/](<https://careclosetome.com/>) |
| Nexus IPA | [https://www.nexusipa.com/](<https://www.nexusipa.com/>) |
| Noble Mid-Orange County | [https://nobleamaipa.com/](<https://nobleamaipa.com/>) |
| Optum Care Network IPA | [https://www.optum.com/care/locations/california/optum-california.html](<https://www.optum.com/care/locations/california/optum-california.html>) |
| Prime Healthcare Services | [https://www.primehealthcare.com/](<https://www.primehealthcare.com/>) |
| St. Mary | [https://careclosetome.com/](<https://careclosetome.com/>) |
| Los Alamitos Surgical Center | [http://www.losalamitossurgerycenter.com/contact.php](<http://www.losalamitossurgerycenter.com/contact.php>) |
| MemorialCare Outpatient Surgical Center Long Beach | [http://www.longbeachoutpatientsurgery.com/](<http://www.longbeachoutpatientsurgery.com/>) |
| Unicare Surgery Center | [https://www.unicaresurgery.com/](<https://www.unicaresurgery.com/>) |
| Prime Surgical Center of Newport Beach | [https://www.primesurgicalcenters.com/location/newport-beach](<https://www.primesurgicalcenters.com/location/newport-beach>) |
| Blue Shield | [https://www.blueshieldca.com/](<https://www.blueshieldca.com/>) |
| CalOptima | [https://www.caloptima.org/](<https://www.caloptima.org/>) |
| Health Net | [https://www.healthnet.com/](<https://www.healthnet.com/>) |
| Premier ACO | [http://premieraco.com/](<http://premieraco.com/>) |
| ProHealth Partners | [http://prohealthpartners.com/](<http://prohealthpartners.com/>) |

### C.2 Article/category outbound URLs

Unique outbound URLs from article/category HTML are listed with referring post/category IDs. Shared WordPress cookie-plugin credit links are identified as infrastructure. Unless a status is explicitly recorded, the URL was inventoried from source and not externally opened. Historical HTTP links and source query strings are retained so an approved migration can reconcile them accurately.

| Exact outbound URL | Referring WP IDs / context | Audit status |
| --- | --- | --- |
| [http://anationinmotion.org/value/knee/](<http://anationinmotion.org/value/knee/>) | 289 | Source inventory only; not externally opened |
| [http://greaterlongbeachortho.com/education/education.stryker_ortho.surgery.preparing.2.php](<http://greaterlongbeachortho.com/education/education.stryker_ortho.surgery.preparing.2.php>) | 258 | Source inventory only; not externally opened |
| [http://greaterlongbeachortho.com/education/education.stryker_ortho.surgery.preparing.5.php](<http://greaterlongbeachortho.com/education/education.stryker_ortho.surgery.preparing.5.php>) | 258 | Source inventory only; not externally opened |
| [http://greaterlongbeachortho.com/education/education.stryker_ortho.surgery.preparing.8.php](<http://greaterlongbeachortho.com/education/education.stryker_ortho.surgery.preparing.8.php>) | 258 | Source inventory only; not externally opened |
| [http://kidshealth.org/parent/firstaid_safe/outdoor/playground.html](<http://kidshealth.org/parent/firstaid_safe/outdoor/playground.html>) | 209 | Source inventory only; not externally opened |
| [http://media.infoforpatients.com/stryker_ortho/surgery/preventing_complications/hip_risk_guide.pdf](<http://media.infoforpatients.com/stryker_ortho/surgery/preventing_complications/hip_risk_guide.pdf>) | 264 | Request error (ConnectionError) |
| [http://media.infoforpatients.com/stryker_ortho/surgery/preventing_complications/knee_risk_guide.pdf](<http://media.infoforpatients.com/stryker_ortho/surgery/preventing_complications/knee_risk_guide.pdf>) | 264 | Request error (ConnectionError) |
| [http://ods.od.nih.gov/factsheets/calcium/](<http://ods.od.nih.gov/factsheets/calcium/>) | 135, 137 | Source inventory only; not externally opened |
| [http://orthoinfo.aaos.org/AuthorDisclosure.cfm?topic=A00147](<http://orthoinfo.aaos.org/AuthorDisclosure.cfm?topic=A00147>) | 59 | Source inventory only; not externally opened |
| [http://orthoinfo.aaos.org/AuthorDisclosure.cfm?topic=A00377](<http://orthoinfo.aaos.org/AuthorDisclosure.cfm?topic=A00377>) | 281, 359 | Source inventory only; not externally opened |
| [http://orthoinfo.aaos.org/AuthorDisclosure.cfm?topic=A00389](<http://orthoinfo.aaos.org/AuthorDisclosure.cfm?topic=A00389>) | 289 | Source inventory only; not externally opened |
| [http://orthoinfo.aaos.org/AuthorDisclosure.cfm?topic=A00520](<http://orthoinfo.aaos.org/AuthorDisclosure.cfm?topic=A00520>) | 345 | Source inventory only; not externally opened |
| [http://orthoinfo.aaos.org/figures/A00520F01.jpg](<http://orthoinfo.aaos.org/figures/A00520F01.jpg>) | 235 | Source inventory only; not externally opened |
| [http://orthoinfo.aaos.org/figures/A00520F05.jpg](<http://orthoinfo.aaos.org/figures/A00520F05.jpg>) | 235 | Source inventory only; not externally opened |
| [http://orthoinfo.aaos.org/topic.cfm?topic=A00019](<http://orthoinfo.aaos.org/topic.cfm?topic=A00019>) | 285 | Source inventory only; not externally opened |
| [http://orthoinfo.aaos.org/topic.cfm?topic=A00094](<http://orthoinfo.aaos.org/topic.cfm?topic=A00094>) | 285 | Source inventory only; not externally opened |
| [http://orthoinfo.aaos.org/topic.cfm?topic=A00135](<http://orthoinfo.aaos.org/topic.cfm?topic=A00135>) | 375 | Source inventory only; not externally opened |
| [http://orthoinfo.aaos.org/topic.cfm?topic=A00139](<http://orthoinfo.aaos.org/topic.cfm?topic=A00139>) | 357 | Source inventory only; not externally opened |
| [http://orthoinfo.aaos.org/topic.cfm?topic=A00196](<http://orthoinfo.aaos.org/topic.cfm?topic=A00196>) | 371 | Source inventory only; not externally opened |
| [http://orthoinfo.aaos.org/topic.cfm?topic=A00217](<http://orthoinfo.aaos.org/topic.cfm?topic=A00217>) | 159, 308 | Source inventory only; not externally opened |
| [http://orthoinfo.aaos.org/topic.cfm?topic=A00219](<http://orthoinfo.aaos.org/topic.cfm?topic=A00219>) | 285, 345 | Source inventory only; not externally opened |
| [http://orthoinfo.aaos.org/topic.cfm?topic=A00220](<http://orthoinfo.aaos.org/topic.cfm?topic=A00220>) | 285 | Source inventory only; not externally opened |
| [http://orthoinfo.aaos.org/topic.cfm?topic=A00259](<http://orthoinfo.aaos.org/topic.cfm?topic=A00259>) | 343 | Source inventory only; not externally opened |
| [http://orthoinfo.aaos.org/topic.cfm?topic=A00297#A00297_R4_anchor](<http://orthoinfo.aaos.org/topic.cfm?topic=A00297#A00297_R4_anchor>) | 302 | Source inventory only; not externally opened |
| [http://orthoinfo.aaos.org/topic.cfm?topic=A00345](<http://orthoinfo.aaos.org/topic.cfm?topic=A00345>) | 209 | Source inventory only; not externally opened |
| [http://orthoinfo.aaos.org/topic.cfm?topic=A00357](<http://orthoinfo.aaos.org/topic.cfm?topic=A00357>) | 289 | Source inventory only; not externally opened |
| [http://orthoinfo.aaos.org/topic.cfm?topic=A00366](<http://orthoinfo.aaos.org/topic.cfm?topic=A00366>) | 338 | Source inventory only; not externally opened |
| [http://orthoinfo.aaos.org/topic.cfm?topic=A00375](<http://orthoinfo.aaos.org/topic.cfm?topic=A00375>) | 285 | Source inventory only; not externally opened |
| [http://orthoinfo.aaos.org/topic.cfm?topic=A00377](<http://orthoinfo.aaos.org/topic.cfm?topic=A00377>) | 285 | Source inventory only; not externally opened |
| [http://orthoinfo.aaos.org/topic.cfm?topic=A00389](<http://orthoinfo.aaos.org/topic.cfm?topic=A00389>) | 285 | Source inventory only; not externally opened |
| [http://orthoinfo.aaos.org/topic.cfm?topic=A00411](<http://orthoinfo.aaos.org/topic.cfm?topic=A00411>) | 211 | Source inventory only; not externally opened |
| [http://orthoinfo.aaos.org/topic.cfm?topic=A00424](<http://orthoinfo.aaos.org/topic.cfm?topic=A00424>) | 382 | Source inventory only; not externally opened |
| [http://orthoinfo.aaos.org/topic.cfm?topic=A00485](<http://orthoinfo.aaos.org/topic.cfm?topic=A00485>) | 289 | Source inventory only; not externally opened |
| [http://orthoinfo.aaos.org/topic.cfm?topic=A00504](<http://orthoinfo.aaos.org/topic.cfm?topic=A00504>) | 285 | Source inventory only; not externally opened |
| [http://orthoinfo.aaos.org/topic.cfm?topic=A00573](<http://orthoinfo.aaos.org/topic.cfm?topic=A00573>) | 361 | Source inventory only; not externally opened |
| [http://orthoinfo.aaos.org/topic.cfm?topic=A00585](<http://orthoinfo.aaos.org/topic.cfm?topic=A00585>) | 285 | Source inventory only; not externally opened |
| [http://orthoinfo.aaos.org/topic.cfm?topic=A00592](<http://orthoinfo.aaos.org/topic.cfm?topic=A00592>) | 285 | Source inventory only; not externally opened |
| [http://orthoinfo.aaos.org/topic.cfm?topic=A00607](<http://orthoinfo.aaos.org/topic.cfm?topic=A00607>) | 159 | Source inventory only; not externally opened |
| [http://orthoinfo.aaos.org/topic.cfm?topic=A00622](<http://orthoinfo.aaos.org/topic.cfm?topic=A00622>) | 211 | Source inventory only; not externally opened |
| [http://orthoinfo.aaos.org/topic.cfm?topic=A00629](<http://orthoinfo.aaos.org/topic.cfm?topic=A00629>) | 285 | Source inventory only; not externally opened |
| [http://orthoinfo.aaos.org/topic.cfm?topic=A00682](<http://orthoinfo.aaos.org/topic.cfm?topic=A00682>) | 281, 359 | Source inventory only; not externally opened |
| [http://orthoinfo.aaos.org/topic.cfm?topic=A00684](<http://orthoinfo.aaos.org/topic.cfm?topic=A00684>) | 285 | Source inventory only; not externally opened |
| [http://orthoinfo.aaos.org/topic.cfm?topic=A00696](<http://orthoinfo.aaos.org/topic.cfm?topic=A00696>) | 161 | Source inventory only; not externally opened |
| [http://orthoinfo.aaos.org/topic.cfm?topic=A00750](<http://orthoinfo.aaos.org/topic.cfm?topic=A00750>) | 281, 359 | Source inventory only; not externally opened |
| [http://orthoinfo.aaos.org/topic.cfm?topic=A00751](<http://orthoinfo.aaos.org/topic.cfm?topic=A00751>) | 289 | Source inventory only; not externally opened |
| [http://orthoinfo.aaos.org/topic.cfm?topic=AV0003](<http://orthoinfo.aaos.org/topic.cfm?topic=AV0003>) | 59 | Source inventory only; not externally opened |
| [http://orthoinfo.aaos.org/topic.cfm?topic=AV0007](<http://orthoinfo.aaos.org/topic.cfm?topic=AV0007>) | 285 | Source inventory only; not externally opened |
| [http://orthoinfo.aaos.org/topic.cfm?topic=AV0009](<http://orthoinfo.aaos.org/topic.cfm?topic=AV0009>) | 285 | Source inventory only; not externally opened |
| [http://orthoinfo.aaos.org/topic.cfm?topic=AV0010](<http://orthoinfo.aaos.org/topic.cfm?topic=AV0010>) | 285 | Source inventory only; not externally opened |
| [http://www.aahks.org/](<http://www.aahks.org/>) | 306, 334 | Source inventory only; not externally opened |
| [http://www.aaos.org/findanortho](<http://www.aaos.org/findanortho>) | Shared header branding across main pages, articles, and categories | Source inventory only; not externally opened |
| [http://www.aaos.org/uploadedFiles/PreProduction/About/Opinion_Statements/position/1135%20-%20Trampolines%20and%20Trampoline%20Safety.pdf](<http://www.aaos.org/uploadedFiles/PreProduction/About/Opinion_Statements/position/1135%20-%20Trampolines%20and%20Trampoline%20Safety.pdf>) | 209 | 200 HTML; redirects to [https://www.aaos.org](<https://www.aaos.org>); not the named PDF |
| [http://www.ahrq.gov/clinic/3rduspstf/lowback/lowbackup.htm](<http://www.ahrq.gov/clinic/3rduspstf/lowback/lowbackup.htm>) | 219 | Source inventory only; not externally opened |
| [http://www.aossm.org/](<http://www.aossm.org/>) | 306 | Source inventory only; not externally opened |
| [http://www.ars.usda.gov/ba/bhnrc/ndl](<http://www.ars.usda.gov/ba/bhnrc/ndl>) | 135 | Source inventory only; not externally opened |
| [http://www.cdc.gov/HomeandRecreationalSafety/Playground-Injuries/index.html](<http://www.cdc.gov/HomeandRecreationalSafety/Playground-Injuries/index.html>) | 209 | Source inventory only; not externally opened |
| [http://www.hipsoc.org/](<http://www.hipsoc.org/>) | 334 | Source inventory only; not externally opened |
| [http://www.jointpainny.com/](<http://www.jointpainny.com/>) | 192 | Source inventory only; not externally opened |
| [http://www.kneesociety.org/](<http://www.kneesociety.org/>) | 306 | Source inventory only; not externally opened |
| [http://www.mothernature.com/](<http://www.mothernature.com/>) | 192 | Source inventory only; not externally opened |
| [http://www.nap.edu/catalog.php?record_id=13050](<http://www.nap.edu/catalog.php?record_id=13050>) | 135, 137 | Source inventory only; not externally opened |
| [http://www.niams.nih.gov/hi/index.htm](<http://www.niams.nih.gov/hi/index.htm>) | 306 | Source inventory only; not externally opened |
| [http://www.niams.nih.gov/hi/topics/hip/hiprepqa.htm](<http://www.niams.nih.gov/hi/topics/hip/hiprepqa.htm>) | 334 | Source inventory only; not externally opened |
| [http://www.nih.gov/](<http://www.nih.gov/>) | 174 | Source inventory only; not externally opened |
| [http://www.nlm.nih.gov/medlineplus/hipinjuriesanddisorders.html](<http://www.nlm.nih.gov/medlineplus/hipinjuriesanddisorders.html>) | 334 | Source inventory only; not externally opened |
| [http://www.nlm.nih.gov/medlineplus/kneeinjuriesanddisorders.html](<http://www.nlm.nih.gov/medlineplus/kneeinjuriesanddisorders.html>) | 306 | Source inventory only; not externally opened |
| [http://www.nof.org/](<http://www.nof.org/>) | 334 | Source inventory only; not externally opened |
| [http://www.nof.org/osteoporosis/diseasefacts.htm-February](<http://www.nof.org/osteoporosis/diseasefacts.htm-February>) | 183 | Source inventory only; not externally opened |
| [http://www.orthoguidelines.org/topic?id=1000](<http://www.orthoguidelines.org/topic?id=1000>) | 59 | Source inventory only; not externally opened |
| [http://www.orthoguidelines.org/topic?id=1015](<http://www.orthoguidelines.org/topic?id=1015>) | 371 | Source inventory only; not externally opened |
| [http://www.orthoguidelines.org/topic?id=1016](<http://www.orthoguidelines.org/topic?id=1016>) | 343 | Source inventory only; not externally opened |
| [http://www.orthoguidelines.org/topic?id=1017](<http://www.orthoguidelines.org/topic?id=1017>) | 357, 375 | Source inventory only; not externally opened |
| [https://wordpress.org/plugins/gdpr-cookie-consent/?utm_source=gdpr&utm_medium=show-credits&utm_campaign=link&utm_content=powered-by-gdpr](<https://wordpress.org/plugins/gdpr-cookie-consent/?utm_source=gdpr&utm_medium=show-credits&utm_campaign=link&utm_content=powered-by-gdpr>) | Shared header branding across main pages, articles, and categories | Shared cookie-plugin credit; source inventory only |
