# Owner approval required

This register lists discrepancies and behavior questions observed in the live-site audit. The audit records what was published and observed; it does not validate medical, credential, insurance, privacy, or legal claims. Record an owner decision for each item as **approved as-is**, **approved correction** (include exact approved replacement), **defer**, or **not applicable**, with reviewer and date. No content correction should be applied silently during migration.

| ID | Audit finding | Owner decision needed |
| --- | --- | --- |
| V01 | The homepage insurance callout names **Dr. Cohen**, while the rest of the site identifies Dr. Duke Ahn. | Which physician name and exact sentence should the rebuilt callout publish? |
| V02 | Contact Us repeats the Office Information title/breadcrumb and substantially the same office content, but uses a different patient-information PDF. | Are these intended to remain separate pages? Confirm each page's intended content and which intake sheet belongs on each. Preserve both URLs while pending. |
| V03 | Insurances & Affiliations publishes **Medicare: YES** and **Medical: NO**, and lists CalOptima under Covered CA. | Confirm current participation and the exact intended label/spelling for “Medical”; does it mean Medi-Cal or something else? Confirm the CalOptima grouping. |
| V04 | A carousel says the practice has served the area for 15 years; the biography says practice began in 1998; the footer copyright remains 2016. | Which historical wording and copyright-year treatment are approved for the rebuilt site? Supply exact approved copy/date. |
| V05 | A homepage graphic contains COVID-era telehealth messaging and insurer-coverage wording embedded in the image. | Is telehealth currently offered, with what approved coverage wording, and should this graphic remain or be replaced? Provide the approved image/copy. |
| V06 | Homepage “stem cell injections” links to an articular-cartilage-restoration education article. | Is this label/destination relationship intentional? Confirm the approved service wording and exact destination. |
| V07 | Six homepage patient-education shortcuts all lead to `/specialized-services/`, rather than their similarly named categories/video section. | Are broad links intentional, or should any shortcut target a category or a specific video? Supply the exact intended target for each change. |
| V08 | Appendix B identifies 6 URLs returning 404 and 19 request errors, including old development/legacy hosts and responsive variants. | For each unavailable original, can the practice provide the original file or identify an approved replacement? Confirm ownership/permission and attribution. Request errors remain unverified, not confirmed losses. See [`ASSET-INVENTORY.md`](ASSET-INVENTORY.md). |
| V09 | Legacy plugins/scripts include duplicate accessibility markup, failed asset paths, a stalled external script host, and duplicate jQuery loading. | Confirm that the rebuild should provide only approved visible functionality through the native theme, without the legacy plugin/library stack. Identify any required cookie/accessibility behavior. |
| V10 | The shared skip link targets a missing `#content`; source also contains duplicate IDs, nested anchors/lists, and headings used for visual styling. | Approve correcting the markup to semantic, keyboard-accessible HTML while retaining the content and intended visual hierarchy. |
| V11 | Nonbreaking spaces in the footer create confirmed horizontal overflow on mobile; carousel captions may cover much of the image on short screens. | Approve ordinary wrapping of the same footer wording and responsive caption treatment that keeps the text readable. Supply any approved footer-year/text change separately. |
| V12 | “Body Mass Index Calculator” contains instructions but no inputs, calculation, result, or calculator script. | Should the destination retain the current text, restore an owner-approved tool, or change/remove the page? Any route change needs a one-to-one redirect plan; no tool or medical formula is assumed. |
| V13 | Articles include repeated titles, distinct `-2` slugs, third-party diagrams/text, historical links, and media credits. | Confirm that each remains a distinct resource and provide the authoritative export plus approved rights/credits for embedded content. Identify any specific editorial correction without merging records. |
| V14 | The Google Maps iframe renders but lacks a title and has pointer events disabled. | Keep a map? If yes, approve an interactive, titled map and provide an authorized restricted API key, or specify an approved non-API map/link. Confirm the published address. |
| V15 | Cookie “Read More” links to `#`; cookie configuration refers to page ID 0, and the audit found no separate public privacy Page. | What is the approved privacy/cookie-policy destination and required consent behavior? Provide the policy or exact canonical URL before implementing this interface. |
| V16 | Five YouTube URLs were found but playback was not verified; two external complication-guide PDF requests failed; one AAOS PDF URL returns HTML rather than the named PDF. | Confirm that each video is still available and approved for use, and supply replacement files/links only where needed. Do not treat a 200 HTML page as the named PDF. |
| V17 | Header phone and homepage “Call Now” are plain/page links, not telephone-dialing links. | Should the phone become a `tel:` link on mobile/desktop, and should “Call Now” dial directly or continue to Contact Us? Confirm the number and accessible label. |
| V18 | Credentials, affiliations, insurers, treatment/service claims, outcomes, telehealth coverage, contact values, and after-hours instructions are published but were not independently verified. | Have the practice owner review and approve all current factual/medical/coverage/credential statements and exact replacements before publication. Confirm office contact details and after-hours instructions. |

## Other content/behavior decisions to record

These are not additional V-IDs; they extend the same owner review so the implementation does not guess:

- Confirm all six PDF documents are still the intended patient-facing versions. In particular, Office Info links `Pt.-Information-Sheet-Dr.DukeAhn_compressed.pdf`, while Contact Us links `Prohealth-Patient-InfoSheet-2016.pdf`.
- Confirm whether the five YouTube destinations should open in a new tab, and whether the site's carousel should auto-advance. The audit verified indicator selection but did not observe autoplay in the ordinary session; it found no visible pause control.
- Confirm whether the source sticky-header and mobile contact-disclosure behaviors are desired. The mobile menu worked; contact disclosure/sticky behavior was inconsistent until a controlled diagnostic aborted a stalled third-party request.
- Confirm ownership/permission and currentness for the ProHealth logo, physician portrait, ABOS certification seals, testimonial links, Mako/Stryker graphics, all carousel photos, and article diagrams.
- Confirm canonical production hostname, permalink/trailing-slash settings, and whether the legacy content should remain publicly indexable during cutover.

## Approval record

| Finding/decision | Owner/reviewer | Decision and approved wording/URL/file | Date |
| --- | --- | --- | --- |
| V02 | User instruction in implementation chat | Keep `/contact-us/` as a separate route using the same Office Info layout, content, title, breadcrumb, and patient-information PDF as `/office-info/`. | 2026-11-30 |
| V01, V03–V18 | Pending | Pending | Pending |

See the evidence and fuller context in section 11 of [`docs/website-audit.md`](docs/website-audit.md), along with its page, media, and outbound-link appendices. This register does not authorize changes to the medical content or physician credentials.
