Duke Ahn MD — Theme Foundation
Version: 0.1.0

Scope
-----
Custom classic PHP theme with no plugin, page-builder, library, CDN, or build-tool
dependencies. This release establishes the theme architecture only. Its minimal
foundation styling is not the final redesign of https://dukeahnmd.com/.
No pages, menus, demo content, or media are created automatically on activation.

Architecture
------------
style.css                 WordPress theme metadata; CSS lives under assets/css/.
functions.php             Bootstrap for the modules in inc/.
inc/setup.php             Theme support, translations, and native menu locations.
inc/assets.php            WordPress asset enqueueing and modification-time versions.
inc/editor.php            Native classic editing for posts and pages, without plugins.
header.php, footer.php    Document structure and required WordPress lifecycle hooks.
front-page.php            Static home-page content or the native latest-posts loop.
page.php                  Native editable page content and featured images.
index.php                 Required fallback for other WordPress requests.
template-parts/header/    Shared branding, primary navigation, and header container.
template-parts/footer/    Shared footer and optional footer navigation.
template-parts/sections/  Shared page content, post summaries, and empty state.
templates/                Reserved for future named PHP page templates.
assets/css/main.css       Responsive foundation styles, media, and focus states.
assets/js/navigation.js   Vanilla JavaScript mobile navigation with Escape support.
assets/images/            Reserved for reference-approved theme images.
assets/fonts/             Reserved for local fonts, if required by the reference.

Activation and configuration
----------------------------
1. Open WordPress administration at /wp-admin/ on the local installation.
2. Go to Appearance > Themes and activate Duke Ahn MD.
3. Go to Appearance > Menus, create native menus, and assign them to Primary
   navigation and Footer navigation. Unassigned locations render no menu.
4. Use Appearance > Customize > Site Identity to set the native site logo/name.
5. When real homepage content is ready, publish a page and select it under
   Settings > Reading > Your homepage displays > A static page. Until then,
   the existing latest-posts setting continues to use native post summaries.
6. Edit content and featured images through the native Pages/Posts interfaces.

The theme disables the block editor for posts and pages using a native filter.
It does not replace the editor with a plugin or register builder templates.
Other post types retain their existing editor setting.

Implementation notes
--------------------
Use get_template_part() for reusable markup. Keep behavior in assets/js/, styles
in assets/css/, and WordPress hooks in inc/. New functions should use the
dukeahnmd_ prefix. Escape dynamic output at the point of use and use native
WordPress content/media/menu APIs. the_content() intentionally uses WordPress's
normal filtering so native rich content, media, and password forms work.
Use translation functions with the dukeahnmd text domain for interface strings.
No custom data-writing endpoints or forms are introduced in this foundation.

The primary menu stays visible when JavaScript is disabled. On narrow screens,
JavaScript exposes an accessible disclosure button; submenu links remain in
normal document flow. Final reference-site menu behavior is a later task.

Local inspection, 27 November 2026
--------------------------------
WordPress reports 7.1.5; PHP CLI reports 8.5.12. The database connects successfully.
The previously active theme was Twenty Twenty-Five. Twenty Twenty-Three and
Twenty Twenty-Four are also installed. All three use the block-theme structure.
No plugins were active. Bundled Akismet and Hello Dolly files already existed.
No WordPress core files, wp-config.php, or bundled themes are changed by this work.
There were no assigned menus or static homepage. Existing starter content must
be replaced with approved reference content during the content/design phase.
The installed WordPress version was inspected locally; no core update is included.

Validation
----------
Activated dukeahnmd on the local installation at http://localhost:8080/.
All theme PHP files passed PHP 8.5.12 syntax checks; navigation.js passed Node's
syntax check. Runtime checks confirmed theme features, both menu locations,
classic editing, dependency-free deferred JavaScript, and asset cache versions.
Local HTTP checks passed for the latest-posts homepage, a page, a single post,
and a missing-post 404, including their title, viewport, hooks, and asset URLs.
Static-homepage routing/content was checked with temporary in-process option
filters; saved Reading settings were unchanged. Navigation behavior checks
covered mobile toggling, Escape, desktop visibility, and breakpoint focus handling.
No graphical browser review or automated WordPress coding-standards tool was run.

Reference follow-up
-------------------
Reproduce the actual reference layout, typography, colors, imagery, content, and
interactions after a full reference audit. Do not treat this foundation as the
completed homepage. The reference currently includes an insurance sentence naming
Dr. Cohen; confirm that text before migrating it into Dr. Ahn's site.
