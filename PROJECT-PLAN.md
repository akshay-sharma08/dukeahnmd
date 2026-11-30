# Duke Ahn MD rebuild — project plan

## Current state and evidence

The project is a WordPress installation at the repository root. The checked-in core reports WordPress 7.1.5 and the local PHP CLI is 8.5.12. The active custom theme scaffold is `wp-content/themes/dukeahnmd/`. It is a classic PHP theme with `functions.php`, `inc/setup.php`, `inc/assets.php`, `inc/editor.php`, shared header/footer template parts, basic `front-page.php`, `page.php`, and `index.php`, plus separate CSS and vanilla JavaScript files. `assets/fonts/`, `assets/images/`, and `templates/` currently contain placeholders. There is no repository or theme `package.json`, Composer manifest, or WP-CLI executable. WordPress core and bundled themes/plugins are present; those bundled plugin folders do not imply that a plugin is part of the proposed rebuild.

The current theme is a starter scaffold, not a recreation of the reference. The homepage template only renders WordPress content. No patient-education content or audited media is present in the theme files. The repository ignores WordPress core, configuration secrets, uploads, and backups. The audit lives at `docs/website-audit.md`; it is the source of truth for the page/article/asset ledgers and observations in this plan.

## Recommended implementation architecture

Continue with the existing classic WordPress theme and WordPress native content types. Keep the 6 main pages as editable Pages, the 128 education resources as Posts, and the 12 categories as the built-in `category` taxonomy. Use the native menu, logo, featured-image, attachment/media, title-tag, and HTML5 APIs already supported by the theme setup. Use the native editor for editable page/post content; do not add a builder, custom fields framework, plugin, or JavaScript application framework.

Recommended template responsibilities:

| Template/component | Responsibility |
| --- | --- |
| `front-page.php` | Render homepage sections in the audited order from reusable section template parts. The actual homepage implementation is Phase 2 work. |
| `page.php` plus named files in `templates/` if needed | Render the five interior main Pages with shared title/breadcrumb and page-specific content components. Keep the separate Office Info and Contact Us records and documents. |
| `category.php` | Render a category heading and native query-loop list for each of the 12 categories. Preserve `/category/{slug}/` routes. |
| `single.php` | Render one post at a time, with category context, article body, media/captions/credits, references, and internal anchors. Similar titles remain separate posts. |
| `archive.php`, `search.php`, `404.php`, `index.php` | Provide intentional native fallbacks and usable not-found/search/archive states. |
| `template-parts/header/*`, `template-parts/footer/*` | Shared site header, responsive primary navigation, and footer. |
| `template-parts/sections/*` | Small page/home sections, calls to action, category links, testimonials, carousel, office details, and media rows. Reuse components where content is actually shared. |
| `inc/setup.php`, `inc/assets.php`, `inc/editor.php` | Theme support, menu locations, and versioned theme-local CSS/vanilla-JS enqueueing. Add narrow files under `inc/` only for distinct behavior such as navigation or query helpers. |
| `assets/css/`, `assets/js/`, `assets/images/`, `assets/fonts/` | Theme-owned presentation and approved assets, kept separate from PHP. Do not copy the old theme or third-party libraries. |

Use normal WordPress template hierarchy and the Loop. Use `get_template_part()` for repeated markup, escaped attributes/text, `the_content()` for editor-authored body HTML, `wp_get_attachment_image()` for media, `get_the_archive_title()` or explicit category metadata for archive headings, and `wp_nav_menu()` for menus. Keep content records in the database rather than hardcoding 128 article bodies or 12 category listings into PHP. The site has no requirement identified by the audit for a custom post type.

### Component map

```text
Theme shell
├── Header: contact strip / logo row / primary menu / mobile controls
├── Page title band and breadcrumb
├── Page templates
│   ├── Home: introduction, office, physician, badges, telehealth, Mako,
│   │         testimonials, CTA panels, services/education, bottom carousel
│   ├── Office Info / Contact Us: office details, forms/PDF links, map
│   ├── Specialized Services: service list, videos, 12 category links
│   ├── Physician Info: approved bio and portrait
│   └── Insurances & Affiliations: grouped directories and approved links
├── Library templates
│   ├── Category archive: native category query and article links
│   └── Article: native post content, images, captions, credits, references
└── Footer
```

## Scope and preservation commitments

The audited public editorial scope is **146 canonical content URLs**: the homepage and five other main pages, 12 category archives, and 128 distinct articles. Category membership is 129 because one article has two categories. Appendix A records every article's source post ID, published title, canonical URL, and category membership. Appendix B records all 388 distinct referenced image/document URLs. Appendix C maps insurance/affiliation labels and records article/category outbound URLs.

The implementation and migration must preserve all source records, exact published titles, category memberships, article body structure, reference/caption/credit material, document links, and media relationships. Keep duplicate-title and `-2` articles distinct. Preserve the original dated article paths, including `/2016/12/02/1495/`, and the page/category paths listed in the audit. No page or post should be removed or merged as an incidental part of the build.

The audit is a public-site inventory, not a complete editorial export. Before migration, obtain an authoritative owner-approved content export and original media files, then reconcile them against the public inventory. Do not treat a public HTML crawl as a safe source for complete medical copy or as evidence that unpublished content does not exist.

## Project sequence

1. **Phase 1 — preparation (this document set):** record the existing stack, architecture, content/media counts, risks, and owner decisions. No theme implementation is included.
2. **Owner/source handoff:** obtain approvals listed in `OWNER-APPROVAL-REQUIRED.md`, an authorized source export and media package, and confirmation of launch domain/permalink behavior. Record unresolved items explicitly.
3. **Migration design and dry run:** build source-to-destination manifests from the approved export; test page/post/category/media mapping, body integrity, URL rules, link rewrites, and repeatable import behavior on a disposable database backup. Keep source IDs as provenance metadata where target IDs differ.
4. **Shared theme and content templates:** implement shared shell and responsive components, then the main interior templates and library templates. Build homepage sections only after the above content and asset decisions are available.
5. **Content/media migration:** import through WordPress native APIs, attach approved media, and verify each of the 146 URLs and all referenced assets. Maintain a before/after reconciliation report.
6. **Acceptance and release preparation:** compare approved content and reference layouts at 320, 390, 768, 1024, and 1440 px; check keyboard/touch access, media, PDFs, outbound links, canonical URLs, redirects, and crawlability. Publication is a separate owner decision.

## Requirements before Phase 2

Phase 2 should begin only after the owner has:

1. Reviewed the eighteen findings in `OWNER-APPROVAL-REQUIRED.md` and recorded decisions or explicitly deferred items.
2. Supplied an authorized full WordPress export (including content bodies, page/post dates and slugs, category terms and relationships, attachment metadata, and any relevant custom metadata) plus the original downloadable media package, or identified the authoritative source for each missing item.
3. Confirmed whether source WordPress record IDs can be retained in the destination or must be preserved only as source metadata; the destination database is not assumed to be empty.
4. Confirmed launch hostname, canonical scheme/host, trailing-slash policy, permalink settings, and any unavoidable URL changes/redirects.
5. Approved the asset rights/source and the assets or replacements to use for the 25 unavailable/request-error inventory entries, with request errors treated as unverified until checked against the owner's files.
6. Confirmed the approved behavior for the map, phone actions, patient portal, video links, carousel, cookie/privacy notice, and accessibility controls where those affect requirements.

Phase 2 can then implement the shared shell and non-home templates against approved content. Homepage implementation remains a later item in the approved sequence; no homepage code is created by this Phase 1 deliverable.

## Constraints and technical risks

- Keep the custom theme native: PHP, HTML5, CSS3, and vanilla JavaScript. No plugins, builders, ACF, Bootstrap, jQuery, Font Awesome, Owl Carousel, or unnecessary runtime dependencies.
- WordPress 7.1.5 and PHP 8.5.12 are the inspected local versions. Confirm the production-supported WordPress/PHP versions before release and run compatibility checks against the chosen target.
- WP-CLI is not installed in this environment. Decide whether the team will install/use it for controlled migration or run a temporary, reviewed WP-native importer; no migration tooling has been added.
- The local setup already contains WordPress bundled plugin/theme directories. Confirm active plugin state on the target environment before deployment; this plan does not activate or remove plugins.
- Asset inventory responses are audit-time observations. 19 request errors do not prove an asset is permanently missing. Six 404s are confirmed in that audit snapshot, including the broken divider and two obsolete article-image paths/variants.
- Publicly visible medical content, provider credentials, insurers, affiliations, telehealth statements, outcomes, and external links require practice approval. This is preservation work, not clinical or legal validation.
- Existing external images and linked documents may have rights, consent, attribution, or hosting constraints. Obtain approved originals and permission before copying or replacing them.
- The browser audit found legacy initialization stalls, duplicate IDs, invalid markup, missing skip targets, mobile overflow, and uncertain autoplay/cookie/accessibility behavior. Rebuild approved behavior with accessible semantics; do not reproduce defects.
- Only the six main pages were screenshot-reviewed at all listed viewport sizes; only representative library pages were screenshot-reviewed. The rest of the 128 posts still need content/media and responsive QA after migration.
- Google Maps API key in the source was deliberately not copied into this plan. A future embed needs an authorized, restricted key or an owner-approved alternative.

## Accessibility, responsive, and SEO acceptance targets

- Preserve all routes and editorial content; no unapproved 404s, merges, or dropped attachments.
- Use a logical landmark and heading structure, real skip link target, visible keyboard focus, descriptive accessible names, keyboard-operable mobile navigation, correct expanded states, and adequate contrast.
- Give meaningful images approved alt text; treat decorative graphics as decorative. Preserve captions, attributions, and table semantics. Give embedded maps a title and keyboard-accessible interaction if retained.
- Support reduced motion; make carousel indicators operable and labeled; do not autoplay without an approved behavior and pause mechanism.
- Avoid horizontal page overflow at 320, 390, 768, 1024, and 1440 px. Check long article headings, tables, footnotes, linked URLs, images, dialogs, and the footer.
- Preserve current page/category/article canonical paths and the dated post path structure. If a path must change, record an explicit one-to-one 301 mapping, update internal links, and verify canonical tags and sitemap output.
- Keep page titles, article titles, category labels, and internal references intact. Verify indexability, status codes, canonical URLs, pagination behavior (the observed categories were unpaginated), XML sitemap coverage, and no accidental staging/noindex state at launch.

## Source references

- Full audit: [`docs/website-audit.md`](docs/website-audit.md), including Appendices A–C.
- Detailed route and source asset ledgers: audit Appendices A and B.
- Destination/link record and findings V01–V18: audit Appendices C and section 11.
- Phase 1 supporting documents: [`CONTENT-MIGRATION-PLAN.md`](CONTENT-MIGRATION-PLAN.md), [`ASSET-INVENTORY.md`](ASSET-INVENTORY.md), and [`OWNER-APPROVAL-REQUIRED.md`](OWNER-APPROVAL-REQUIRED.md).
