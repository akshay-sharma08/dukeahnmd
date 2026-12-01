# Managing patient education

Patient education uses WordPress Posts and the built-in Categories taxonomy. No plugin is required.

- **Posts → Categories:** add, rename, or remove topics, edit descriptions and slugs. All categories appear alphabetically on Specialized Services, including empty ones. The starter category with slug `uncategorized` is excluded. Category URLs use WordPress's configured category base.
- **Posts → Add New:** enter an article title and body, assign its categories, and publish. The article automatically appears in each assigned category archive. Drafts and private posts remain subject to WordPress's normal visibility rules.
- **Posts → All Posts:** edit article text, headings, lists, images, publication date, and permalink. Articles use the classic editor already configured by this theme. Upload images through Add Media.
- Archives list every published article in WordPress's default date order, without excerpts or a ten-post cutoff. The article breadcrumb uses the first assigned category in WordPress's alphabetical category order.
- The default Specialized Services layout always queries current category records. If replacing the page body in the editor, insert `[dukeahnmd_patient_education_categories]` where the category list should appear.

Keep the permalink structure `/%year%/%monthnum%/%day%/%postname%/` to preserve the dated source article URLs. Changing a published slug or date can change its address; configure redirects when making those editorial changes.

## Initial content

The explicit, repeatable import creates the 12 reference categories and 128 unique articles: one in En Español, three in Foot and Ankle, two in General, 37 in Joint Diseases, five in Orthopaedic Evaluation, two in Pediatrics, nine in Sports Medicine, 21 in Surgery and Total Joint Replacement, three in Trauma, 30 in Your Hip, 15 in Your Knee (including the Total Knee Joint Replacement post shared with Surgery and Total Joint Replacement), and one in Your Shoulder. Posts retain their original publication dates, which reproduce the article order in each reference archive:

```sh
php tools/import-patient-education.php --apply
```

The importer does not run during theme loading. It uses WordPress APIs, records source IDs/URLs, and preserves existing terms and articles when rerun. Back up the destination database before running on another installation. All 128 source articles across the 12 supplied patient education categories are included.

The fixtures in `tools/data/patient-education/` preserve the public REST article body, title, date, source URL, and category metadata retrieved on 1 December 2026. Medical wording and citations are retained. The En Español body refers to an unavailable development-host image; the same original filename was recovered from the production site's `/wp-content/uploads/2024/08/UnGranPaso-img1.jpg` and bundled beside the fixture. The importer adds it to the Media Library, substitutes its local URL and attachment class, and leaves the article's text unchanged. This restores an illustration that is missing from the supplied screenshot due to its old host reference.

Reference: [En Español archive](https://dukeahnmd.com/category/en-espanol/) and [source article](https://dukeahnmd.com/2016/12/01/comprension-de-la-cirugia-asistida-por-computadora-computer-assisted-surgery/).

The Foot and Ankle fixture (`foot-and-ankle.json`) preserves all three public REST article bodies and their metadata. Its seven original images are bundled alongside it and imported into the Media Library with their alt text and source IDs/URLs. The importer replaces image URLs and WordPress attachment classes; native WordPress sanitization also removes unsupported `decoding` attributes and normalizes style syntax; the source text, credits, links, and captions remain intact. The import reads every bundled JSON fixture and skips existing articles individually, so rerunning it adds new fixtures without overwriting editor changes.

Foot and Ankle reference: [category archive](https://dukeahnmd.com/category/foot-and-ankle/), [Achilles Tendinitis](https://dukeahnmd.com/2016/12/02/achilles-tendinitis/), [Understanding Diabetic Foot Disorders](https://dukeahnmd.com/2016/12/02/understanding-diabetic-foot-disorders/), and [Foot and Ankle Pain](https://dukeahnmd.com/2016/12/01/foot-and-ankle-pain/).

The diabetic foot article retains its original single-cell layout table in editable content. Theme CSS allows tables containing `.preview-content` to grow with the text, overriding the old fixed height so the full article remains visible on mobile. Data tables retain the theme’s existing horizontal scrolling behavior.

The General fixture (`general.json`) adds X-rays, CT Scans and MRIs and Care Of Casts And Splints as native posts in the existing General category. The latter’s three original images, including the POSNA review logo, are bundled and imported into the Media Library. The source text, captions, review credits, anchors, publication dates, and slugs remain intact through the same native WordPress import process. Article subheadings and the title-band breadcrumb use the reference typography and spacing.

Manage future General articles under **Posts → Add New** and assign **General** before publishing; edit existing ones under **Posts → All Posts**. The archive queries native WordPress posts automatically, so no template or fixture changes are required for ongoing editing.

General reference: [category archive](https://dukeahnmd.com/category/general/), [X-rays, CT Scans and MRIs](https://dukeahnmd.com/2016/12/02/x-rays-ct-scans-and-mris/), and [Care Of Casts And Splints](https://dukeahnmd.com/2016/12/01/care-of-casts-and-splints/).

## Joint Diseases

The `joint-diseases.json` fixture preserves all 37 requested articles, ordered by their original dates. Distinct resources with repeated titles and `-2` suffixes are kept separate. Healthy Bones at Every Age retains its numeric slug and original `/2016/12/02/1495/` URL. The archive automatically lists all 37 posts without pagination. Editors add or change articles through **Posts → All Posts / Add New**, assigning **Joint Diseases** as their category. No template changes are needed for future articles.

The bundle contains 79 distinct recovered image files for 83 image placements. Source image URLs, attachment-class IDs, captions, credits, and SHA-256 hashes are recorded in the fixture. URL whitespace and duplicate slashes are normalized when recovering media; imported content uses local Media Library URLs. Legacy `srcset`/`sizes` attributes are removed during import because some reference dead hosts or different diagrams; WordPress generates responsive candidates from each local attachment. Body H1 headings are demoted to H2, keeping the title band as the page H1. All article text is preserved.

Two original illustrations in Osteoporosis FAQs (`osteo1.jpg` and `osteo2.jpg`) could not be recovered: the original `physicians.argusmso.com` host timed out over HTTP and HTTPS, the production copies returned 404, and the public Media Library search had no matches. Their image elements are omitted from display, while the existing Normal Bone / Osteoporotic Bone captions remain. Full source HTML and the unresolved references are retained in the fixture and `_dukeahnmd_unavailable_images` post metadata. Add the original files through the post editor when available; no substitute medical illustrations have been used.

Reference: [Joint Diseases archive](https://dukeahnmd.com/category/joint-diseases/). Every article source URL is recorded in the fixture.

## Orthopaedic Evaluation

The `orthopaedic-evaluation.json` fixture adds all five source articles to the native Orthopaedic Evaluation category, preserving their original titles, dates, slugs, text, and list items. The archive displays Body Mass Index Calculator, The Orthopaedic Evaluation, Questions to Ask Your Doctor, Questions Your Doctor May Ask You, and Understanding Your Body’s Mechanics in their original date order. These source articles have no images or other embedded media. The body H1 in Understanding Your Body’s Mechanics is demoted to H2 through the established import normalization.

The source Body Mass Index Calculator page contains only the instruction paragraph; it has no form, inputs, calculation script, or results table. That published content is preserved, consistent with audit finding V12. This import does not add a new BMI tool or formula.

Edit existing articles under **Posts → All Posts**. To add future articles, use **Posts → Add New**, assign **Orthopaedic Evaluation**, and publish. The archive updates automatically. Category names and descriptions remain editable under **Posts → Categories**.

Reference: [Orthopaedic Evaluation archive](https://dukeahnmd.com/category/orthopaedic-evaluation/). Each dated source article URL is recorded in the fixture.

## Pediatrics

The `pediatrics.json` fixture adds Adolescent Anterior Knee Pain and Playground Safety Guide to the existing native Pediatrics category in the reference order. Full article text, publication dates, slugs, headings, lists, captions, review credits, and source URLs are preserved through the established import process. All six original image placements are available locally: four knee article images, one playground image, and the POSNA logo. The existing Media Library copy of the POSNA logo is reused, while the other five images are added as native attachments. Image hashes and source references are recorded in the fixture.

Use **Posts → All Posts** to edit these articles. For a future article, choose **Posts → Add New**, assign **Pediatrics**, and publish; the archive updates automatically. The shared footer layout continues to keep the footer at the viewport bottom on short pages and after the content on long pages.

Reference: [Pediatrics archive](https://dukeahnmd.com/category/pediatrics/), [Adolescent Anterior Knee Pain](https://dukeahnmd.com/2016/12/02/adolescent-anterior-knee-pain/), and [Playground Safety Guide](https://dukeahnmd.com/2016/12/01/playground-safety-guide/).

## Sports Medicine

The `sports-medicine.json` fixture adds all nine requested articles as native posts in the existing Sports Medicine category: Stress Fracture, Shinsplints, Runner’s Knee (Patellofemoral Pain), Muscle Cramps, Meniscal Tear, Low Back Pain, Bursitis of the Hip, Acl Tear, and The Achilles Tendon. Their original titles, publication dates, slugs, text, headings, and lists are retained through the established import normalization. The date order matches the reference archive and screenshot. These source bodies contain no images or embedded media.

Manage articles through **Posts → All Posts**. To add a future article, choose **Posts → Add New**, assign **Sports Medicine**, and publish; the archive updates automatically. **Posts → Categories** manages the category name, description, and slug. The shared footer remains at the bottom of short pages and after the content on longer pages.

Reference: [Sports Medicine archive](https://dukeahnmd.com/category/sports-medicine/). Each original dated article URL is recorded in the fixture.

## Surgery and Total Joint Replacement

The `surgery-and-total-joint-replacement.json` fixture adds all 21 requested posts, preserving original titles, publication dates, slugs, text, lists, tables, captions, alt text, credits, and source URLs through the established import normalization. All 41 original image files are bundled and imported into the Media Library with SHA-256 hashes in the fixture. The category archive lists all 21 posts in source date order without a ten-post cutoff. Similar titles such as Total Knee Replacement and Total Knee Joint Replacement remain distinct posts and URLs.

Total Knee Joint Replacement belongs to both Surgery and Total Joint Replacement and Your Knee in the source. The importer supports an optional `categories` array and preserves both native category assignments; the same post appears in both archives. Existing articles are still skipped on rerun, preserving editorial changes. The CLI importer sets WordPress’s `WP_IMPORTING` mode before loading WordPress so historical posts do not queue pingbacks or media-enclosure HTTP requests; normal wp-admin publishing keeps its standard WordPress behavior.

The two external risk-guide PDF links in Possible Complications of Surgery are preserved exactly as published. The host `media.infoforpatients.com` could not be resolved when checked over HTTP and HTTPS on 1 December 2026. No verified copies could be retrieved, and no replacement documents have been substituted. The original hip and knee risk-guide URLs and failed checks are recorded under `external_document_checks` in the fixture; these external links need original files or approved replacement URLs before they can be repaired.

Editors manage the articles under **Posts → All Posts** and publish new ones using **Posts → Add New**, assigning **Surgery and Total Joint Replacement** (and any additional categories). Archive links and membership update automatically. The shared responsive layout and footer behavior apply to all of these pages.

Reference: [Surgery and Total Joint Replacement archive](https://dukeahnmd.com/category/surgery-and-total-joint-replacement/). Each dated source article URL is recorded in the fixture.

## Trauma

The `trauma.json` fixture adds Post-Traumatic Stress Disorder After Orthopaedic Trauma, Fracture Of The Pelvis, and Fractures: An Overview as native posts in the existing Trauma category. The archive follows the original publication-date order shown in the reference screenshot. All source text, headings, lists, captions, alt text, credits, publication dates, slugs, and source URLs are preserved through the established import normalization. Fourteen original images (ten in the pelvis article and four in the fracture overview) are bundled and added to the Media Library, with source URLs and SHA-256 hashes recorded in the fixture. The PTSD article has no embedded images.

Edit articles under **Posts → All Posts**. To add a new one, choose **Posts → Add New**, assign **Trauma**, and publish; the archive updates automatically. Use **Posts → Categories** to manage category details. The shared responsive templates retain the footer at the bottom of short pages and after the content on longer pages.

Reference: [Trauma archive](https://dukeahnmd.com/category/trauma/), [Post-Traumatic Stress Disorder After Orthopaedic Trauma](https://dukeahnmd.com/2016/12/01/post-traumatic-stress-disorder-after-orthopaedic-trauma/), [Fracture Of The Pelvis](https://dukeahnmd.com/2016/12/01/fracture-of-the-pelvis/), and [Fractures: An Overview](https://dukeahnmd.com/2016/12/01/fractures-an-overview/).

## Your Hip

The `your-hip.json` fixture adds all 30 requested articles as native posts in the existing Your Hip category. The archive follows the supplied source order using original publication dates. Full source text, titles, dated permalinks, headings, lists, tables, captions, credits, and source references are preserved through the established import normalization. Distinct resources with similar titles and `-2` suffixes remain separate posts at their original URLs.

All 133 original image placements are available locally, using 128 distinct bundled files. Existing Media Library images are reused by their recovered source URL. Old development hosts and a relative image path are replaced with local attachment URLs. The two legacy AAOS figures in Pediatric Thighbone (Femur) Fracture were recovered from their exact original filenames at the current AAOS `/globalassets/figures/` location. These external images had no source WordPress attachment ID; the importer gives their local copies attachment classes so WordPress can generate responsive images. Original source HTML, recovery URLs, and SHA-256 hashes remain in the fixture. No article illustrations are omitted.

Edit articles under **Posts → All Posts**. To add another, use **Posts → Add New**, assign **Your Hip**, and publish; the category archive updates automatically. Manage category details under **Posts → Categories**. The shared layout keeps the footer at the viewport bottom on short pages and after the content on longer pages.

Reference: [Your Hip archive](https://dukeahnmd.com/category/your-hip/). Each original dated article URL is recorded in the fixture.

## Your Knee

The `your-knee.json` fixture preserves all 15 requested category entries in the reference order. Fourteen new native posts are added; the existing Total Knee Joint Replacement post is reused with both Your Knee and Surgery and Total Joint Replacement category assignments. Its original content and URL remain intact, and its breadcrumb continues to use the first category alphabetically under the shared template. Articles retain their original titles, publication dates, dated permalinks, medical wording, headings, lists, captions, alt text, and credits through the established import normalization. Arthritis Of The Knee remains a distinct resource at its original `arthritis-of-the-knee-2` URL.

All 54 source image placements are available locally using 53 distinct bundled original files. Images shared with previous categories reuse their Media Library records. The fixture records original and recovered image URLs and SHA-256 hashes. Eight escaped or malformed iframe snippets in five source articles are normalized into seven editable HTTPS YouTube links and one original thumbnail-preview link, preserving the referenced URLs without displaying iframe code to readers. Full original snippets remain in the raw fixture content and `legacy_embed_links` records. These references do not establish that the externally hosted videos remain available.

Use **Posts → All Posts** to edit articles. To add a future article, choose **Posts → Add New**, assign **Your Knee**, and publish; the archive updates automatically. Additional category assignments reuse the same post. **Posts → Categories** manages category details. The shared templates keep the footer at the viewport bottom on short pages and after the content on longer pages.

Reference: [Your Knee archive](https://dukeahnmd.com/category/your-knee/). Each dated source article URL is recorded in the fixture.

## Your Shoulder

The `your-shoulder.json` fixture adds Shoulder Anatomy and Function as a native post in the existing Your Shoulder category. The archive displays its single article link using the shared dynamic template. The original title, publication date, dated permalink, complete article text, headings, lists, credits, and source URL are preserved through the established import normalization. All three original shoulder illustrations are bundled and imported into the Media Library with alt text, source URLs/IDs, and SHA-256 hashes recorded in the fixture.

Edit the article under **Posts → All Posts**. To add another, choose **Posts → Add New**, assign **Your Shoulder**, and publish; the archive updates automatically. Use **Posts → Categories** to change category details. The shared layout keeps the footer at the viewport bottom on the short archive and after the content on the article page.

Reference: [Your Shoulder archive](https://dukeahnmd.com/category/your-shoulder/) and [Shoulder Anatomy and Function](https://dukeahnmd.com/2016/12/01/shoulder-anatomy-and-function/).
