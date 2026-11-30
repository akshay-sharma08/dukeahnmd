# Duke Ahn MD — asset inventory

## Audit scope and status

This ledger reproduces all **388 distinct referenced image/document URLs** from Appendix B of [`docs/website-audit.md`](docs/website-audit.md), preserving each audit reference ID, exact URL, response, reference kind, and referring WordPress ID/context. The audited set includes **382 images/icons/backgrounds and 6 first-party PDFs**; **48 URLs occur only as additional responsive `srcset` candidates**. At audit time, 363 returned HTTP 200 (357 image responses plus 6 PDFs), 6 returned HTTP 404, and 19 produced a request error. Audit date: 27 November 2026.

“Request error” means the audit environment could not complete the request; it does not prove the file is permanently missing. A 200 response does not by itself confirm usage rights, correct content, or currentness. Do not hotlink or replace an asset until its source, rights, and destination are approved. A complete audit-time URL/status ledger follows.

## Priority branding and homepage assets

| Asset | Source location and role | Audit finding | Migration handling before use |
| --- | --- | --- | --- |
| ProHealth Partners logo, `logo.png` (222 × 77 px) | `wp-content/uploads/2024/07/logo.png`; shared header mark | HTTP 200 | Obtain approved original and retain its role. It is the ProHealth Partners logo, not a Duke Ahn wordmark.
| Duke Ahn physician portrait, `Ahnupdatedphoto-scaled.jpg` (2048 × 2560 px) | `wp-content/themes/dukeahn_original/images/`; Home and Physician Info | HTTP 200 | Retain supplied image and proportions; confirm current approval/rights. Do not substitute a stock portrait.
| ABOS orthopaedic-surgery seal, `image_44453_62963FD1-DF59-421A-890A-B9D303579D97.svg` | Same legacy theme image directory; Home | HTTP 200, SVG 135 × 150 px | Preserve supplied seal, link, and accessible name subject to credential approval V18.
| ABOS sports-medicine seal, `image_44453_82342693-C6F6-4835-99ED-9B35B10057C5.svg` | Same legacy theme image directory; Home | HTTP 200, SVG 135 × 150 px | Preserve supplied seal, link, and accessible name subject to credential approval V18.
| Telehealth notice, `TeleHealth-Services-Now-Available-Dr1.jpg` (678 × 370 px) | Legacy theme image directory; Home | HTTP 200; image contains COVID-era wording and coverage claims | Preserve for reference; do not publish until V05 approval. Embedded text requires an approved replacement image if wording changes.
| Mako graphic, `mako-img.jpg` (184 × 233 px) | Legacy theme image directory; Home | HTTP 200 | Retain with the approved Mako content/link and attribution.
| Stryker learn-more graphic, `mekoclickher.jpg` (102 × 105 px) | `wp-content/uploads/2024/08/`; Home | HTTP 200 | Retain source and target only after checking rights and link.
| Video link icon, `youtube-icon.png` (57 × 57 px) | Legacy theme image directory; repeated Home video links | HTTP 200 | Preserve as a local asset if approved; ensure accessible link text does not rely on the icon alone.
| Carousel slide 1, `iStock-488845218-2.jpg` (724 × 483 px) | Legacy theme image directory; Home | HTTP 200 | Confirm license/source and approve the accompanying Medicare/coverage wording.
| Carousel slide 2, `iStock-512753571.jpg` (980 × 653 px) | Legacy theme image directory; Home | HTTP 200 | Confirm license/source and approve same-day/next-day appointment claim.
| Carousel slide 3, `iStock-543993570.jpg` (980 × 653 px) | Legacy theme image directory; Home; initially active | HTTP 200 | Confirm license/source and approve the 15-year practice-history claim.

The portrait is rendered in the reference at a different ratio from stale HTML dimensions; the natural source size above is the reliable asset measurement. Do not copy the legacy theme or its dependencies to obtain these files. Request authorized original files and approved usage rights.

## First-party PDFs

All six PDFs returned HTTP 200 with `application/pdf` in the audit. Preserve the exact source-to-page mapping pending owner review, especially the two different intake sheets.

| Exact filename | Published purpose / page references | Source reference | Audit response | Owner check |
| --- | --- | --- | --- | --- |
| `2014HIPAAPF-1000NoticePrivacyPractices.pdf` | Notice of Privacy Practices; Home | M111 | 200 PDF | Confirm this remains the current approved notice and policy destination.
| `ProHealth_New_Problem_Questionnaire.pdf` | New-problem questionnaire; Office Info and Contact Us | Appendix B | 200 PDF | Confirm current revision.
| `ProHealth_Patient_Past_Medical_History.pdf` | Past medical history; Office Info and Contact Us | Appendix B | 200 PDF | Confirm current revision.
| `Prohealth-Patient-InfoSheet-2016.pdf` | Patient information sheet; Contact Us only | Appendix B | 200 PDF | Confirm whether this should remain distinct from the Office Info intake sheet.
| `Prohealth_Financial_Policy_2of2.pdf` | Financial policy; Office Info and Contact Us | Appendix B | 200 PDF | Confirm current revision and whether filename indicates a missing page.
| `Pt.-Information-Sheet-Dr.DukeAhn_compressed.pdf` | Patient information sheet; Office Info only | Appendix B | 200 PDF | Confirm intended relationship to the Contact Us version.

The source URLs for all six PDFs, and exact rows for every image and document, are in the full ledger. Three article-linked external PDFs are not first-party media: two requests errored and an AAOS URL returned HTML instead of its named PDF. See finding V16 and audit Appendix C before choosing any replacement.

## Availability and replacement queue

The 6 audit-time 404s and 19 request errors below are captured in full in the ledger by `M` reference. The 404 entries are missing at the audited source URL. Request errors need a fresh check against the owner’s archive and must not be described as confirmed deletion. In particular, older development hosts and old `/files/2016/12/` responsive variants need their originals recovered or an owner-approved replacement. No replacement has been selected.

- 404: M017, M018, M022, M023, M024, M035. M035 is the missing decorative divider; M023–M024 are the `A00224F01` responsive variants (the primary path was reported broken in the representative article review); M022 is an article-local image path.
- Request error: M001–M016 and M019–M021. These include `dukeahnmd.idsil.in`, the stalled legacy `physicians.argusmso.com`, and a development-domain media reference.
- Confirmed source mismatch to review even where HTTP succeeded: source mapping labels, image content/alt text, historical article diagrams and credits, remote-font/icon references, and external PDF destinations. The complete list is in the table below.

The audit found the Arthritis of the Hand page's browser-selected `/files/2016/12/A00224F01.jpg` responsive candidate broken while a primary upload URL was available. Validate actual responsive selection after migration; an available primary image does not make a broken `srcset` candidate acceptable.

## Full 388-row URL and response ledger

The response status is the audit-time observation. Referring IDs map to pages/posts/categories in the full audit. Preserve this ledger as the canonical reconciliation checklist and add a destination disposition only after owner/source review.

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
