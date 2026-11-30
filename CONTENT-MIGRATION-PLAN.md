# Content migration plan

## Source of truth and scope

Use the approved source WordPress export and original media package as the migration source. `docs/website-audit.md` is the public-site reconciliation ledger, not a complete copy of all article bodies. Its Appendix A has the 128 article IDs, exact published titles, canonical URLs, and category relationships. Section 2 has the six main Pages and 12 category archives. Appendix B has every inventoried media URL. Appendix C records link destinations.

The inventory represents **146 distinct editorial URLs**: 6 main Pages (including Home), 12 category archives, and 128 distinct article Posts. There are 129 category assignments because one post belongs to two categories. All were HTTP 200 during the audit. Preserve every inventory row as a separate destination record even when titles repeat or URLs have `-2` suffixes.

## WordPress destination mapping

| Source record | Count | Destination | Route rule |
| --- | ---: | --- | --- |
| Home, source Page ID 8 | 1 | WordPress static front page/Page | `/` |
| Other main Pages (IDs 10, 13, 15, 17, 19) | 5 | WordPress Pages | Keep exact slugs: `/office-info/`, `/specialized-services/`, `/physician-info/`, `/insurances-affiliations/`, `/contact-us/` |
| Categories (IDs in audit) | 12 | Built-in `category` taxonomy terms | Keep `/category/{source-slug}/`; preserve names, slugs, and source term ID as migration provenance |
| Education articles (Appendix A) | 128 | WordPress Posts | Preserve publish date and slug to retain `/YYYY/MM/DD/{slug}/`, including numeric slug `/2016/12/02/1495/` and existing `-2` slugs |
| Article/page media | 388 source references | WordPress Media Library attachments where ownership/rights and recoverable originals are confirmed | Keep media attached or referenced from the relevant content; preserve captions, credits, alt text, and useful original filename/metadata |

Source IDs should be recorded in a dedicated import manifest and source-ID post meta where destination IDs cannot be retained. Do not assume current local database IDs are free. The existing database was not modified or examined for this planning task. Use stable source URL plus source ID as reconciliation keys, not title alone.

## Category reconciliation ledger

| Source category ID | Exact name | Slug / route suffix | Expected article memberships |
| ---: | --- | --- | ---: |
| 4 | En Español | `en-espanol` | 1 |
| 5 | Foot and Ankle | `foot-and-ankle` | 3 |
| 6 | General | `general` | 2 |
| 7 | Joint Diseases | `joint-diseases` | 37 |
| 1 | Orthopaedic Evaluation | `orthopaedic-evaluation` | 5 |
| 9 | Pediatrics | `pediatrics` | 2 |
| 10 | Sports Medicine | `sports-medicine` | 9 |
| 11 | Surgery and Total Joint Replacement | `surgery-and-total-joint-replacement` | 21 |
| 12 | Trauma | `trauma` | 3 |
| 13 | Your Hip | `your-hip` | 30 |
| 14 | Your Knee | `your-knee` | 15 |
| 15 | Your Shoulder | `your-shoulder` | 1 |

Counts total 129 memberships and 128 unique posts. The source has category IDs 1, 4–7, and 9–15; those IDs are provenance only unless deliberately retained in the target database.

## Migration manifest and field handling

Create a reviewed, machine-readable manifest from the owner-approved export before importing. One row per Page/Post and one row per media reference should include:

- source content type, source ID, exact title, status, publish date/time, canonical URL, slug, and destination type;
- full body HTML/content in the approved export, preserving headings, lists, tables, citations, captions, anchors, emphasis, notices, and attribution;
- source category IDs and names, mapped target term IDs, and whether multiple categories apply;
- featured image/attachment IDs, every body image/document URL, original filename, alt text, caption, credit, source status, and final destination attachment ID/URL;
- internal links and fragments, external links, source and destination URLs, and proposed redirect only where an owner-approved path change requires it;
- source metadata needed for public display or SEO where available, with unknown fields recorded as unknown rather than inferred.

Do not regenerate, paraphrase, clinically edit, normalize titles, combine duplicates, convert old citations to guessed replacements, or repair medical statements in the import step. Preserve legacy HTML as content where it remains safe and valid; transform markup only through a documented, reviewable conversion that retains its meaning and source relationship. Sanitize unsafe markup without deleting content silently; report any removed element and the affected source URL for review.

## Import sequence

1. Obtain a dated database backup and content/media export from an authorized source. Verify the export opens and contains pages, posts, terms, relationships, attachments, metadata, and uploaded originals. Keep any protected patient data out of the rebuild package; the public-site audit showed no patient submissions.
2. Freeze and hash the source export/package. Build the manifest and compare its 6/12/128/388 counts with the audit. Resolve missing records and mismatches before writing to the destination.
3. Create or map the 12 native categories, retaining exact public name/slug and category URL. Validate membership counts and the 129 total assignments.
4. Create the six Pages, set Home as the static front page, preserve exact page slugs, and map the five interior page bodies/metadata.
5. Create each of the 128 Posts as an independent record. Set exact title, publish date, slug, status, body, category relationships, and approved metadata. Do not deduplicate by title or date. Preserve article URLs based on source date and slug.
6. Import approved media through WordPress attachment APIs or a controlled WP-native importer. Use local Media Library URLs in migrated content rather than hotlinking the original site. Preserve image order, captions, credits, alt text, source relationships, and PDF links. Quarantine unresolved assets until approved recovery/replacement; do not replace them with stock or generated medical imagery.
7. Rewrite internal links and fragments from source absolute URLs to the equivalent local canonical paths after destination records exist. Preserve external destinations as source values until separately verified/approved. Flag outbound links that are broken, no longer the named file, or unverified.
8. Generate explicit redirect mappings only for approved URL changes. Do not add broad pattern redirects that could collapse distinct duplicate articles.
9. Run the reconciliation report on a disposable target database, review it, back up the destination, then repeat the same import idempotently only after the dry run is accepted. No migration script or database write is included in Phase 1.

Prefer a native WordPress WXR export/import where its content and attachments are complete and an authorized importer is available. If a custom importer is needed, use a temporary, reviewed WP-CLI/PHP tool calling WordPress APIs; do not install a plugin or leave migration code in production. WP-CLI was not available in the inspected environment, so its use must be arranged before the dry run.

## URL, redirects, and search preservation

- Keep the front page `/`, five Page paths, and 12 `/category/{slug}/` paths exactly as inventoried.
- Configure the native post permalink format to reproduce `/2016/12/02/{slug}/`, preserving each published post date and slug. Explicitly test the numeric-slug post and every duplicate/suffixed slug.
- Check case, Unicode titles, encoded characters, slash behavior, fragments, and source links embedded in article bodies. Do not derive slugs from current titles; use the audit/source export's actual slugs.
- Preserve the source HTTPS canonical hostname in production if confirmed by the owner. Local and staging hosts must not enter canonical tags or sitemap output.
- For any approved exception, maintain a one-source-URL-to-one-destination-URL 301 map. Test for loops, chains, collisions, and correct target response. Do not redirect duplicate articles to each other.
- Verify page titles, article titles, canonical tags, indexability, XML sitemap coverage, robots rules, and all 146 editorial URL status codes. The audit found no separate privacy Page; the homepage linked to a PDF.
- The reference category archives showed no numbered pagination links. Preserve the observed archive behavior unless source records or owner direction establish a different requirement. Do not silently expose only the default first ten posts.

## Verification and acceptance evidence

Before content is considered migrated, produce a report that confirms:

- 6 main Page records (one front page), 12 category terms, 128 unique posts, and 129 category assignments;
- every Appendix A source ID, title, canonical URL, and category mapping has exactly one destination record, including repeated titles and suffix paths;
- each source path resolves to the matching destination with no unapproved redirects or missing pages;
- content source/output comparisons preserve text, headings, lists, tables, citations, anchors, media order, captions, and credits; all changes are enumerated;
- all 388 referenced media rows have a disposition: imported and mapped, owner-approved external link, recovered from source, or awaiting an approved replacement. No unexplained blank or broken references remain;
- all six first-party PDFs open with PDF content type and accurate visible link labels; each article outbound link is either preserved or appears in the reviewed exceptions list;
- category totals and ordering match the source audit; both-category post is present in both expected archives;
- representative long and image-heavy articles, article tables and link lists, all six main pages, and category archives render at 320, 390, 768, 1024, and 1440 px without horizontal overflow;
- redirects, canonicals, page titles, sitemap, and crawl status are recorded against a clean staging domain.

## Known source discrepancies affecting migration

See `OWNER-APPROVAL-REQUIRED.md` for V01–V18. In particular, keep both Contact Us and Office Info and their differing patient-information PDFs; retain the separate same-title `-2` articles; retain the BMI article without inventing a calculator; retain article image references and credits while tracking unavailable originals; preserve the current reported content as source until the owner approves edits. Medical and credential claims are not independently validated by the audit.

## Audit references

- Main-page IDs, URLs, categories, and counts: [`docs/website-audit.md`](docs/website-audit.md), sections 2 and Appendix A.
- Full source post map, including all 128 records: audit Appendix A.
- Full asset URL/status map: [`ASSET-INVENTORY.md`](ASSET-INVENTORY.md) and audit Appendix B.
- External link destinations and status notes: audit Appendix C.
