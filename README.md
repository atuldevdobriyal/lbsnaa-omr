# LBSNAA OMR evaluation panel (Laravel)

Admin panel to upload scanned LBSNAA 150-question OMR sheets (chunked upload), read the bubbles
automatically, review doubtful sheets against the scan, and export results and all answers as CSV.
Montserrat is used throughout.

## What is in this package

| Path | What it is |
|---|---|
| `app/Services/Omr/OmrEngine.php` | Bubble reader: finds the 4 corner squares, reads 150 answers, roll number and booklet series |
| `app/Services/Omr/Scorer.php` | Scoring with marks per correct / negative marks, ranking |
| `app/Services/Omr/KeyParser.php` | Reads answer keys typed as letters or uploaded as CSV |
| `app/Jobs/ProcessOmrSheet.php` | Queue job that reads one uploaded scan (and splits PDFs) |
| `app/Http/Controllers/*` | Login, dashboard, exams, chunk upload, sheet review, CSV export |
| `app/Console/Commands/CreateAdmin.php` | `php artisan omr:admin` to create an admin login |
| `database/migrations/*` | `exams` and `sheets` tables |
| `resources/omr/template.json` | Bubble positions of the LBSNAA sheet (relative to the corner squares) |
| `resources/omr/LBSNAA_OMR_Sheet_blank.jpg` | Blank sheet to print (A4, 300 dpi) |
| `resources/views/*`, `public/css/omr.css`, `public/js/uploader.js` | Panel pages, styles and the chunk uploader |
| `config/omr.php` | Chunk size, file limits, reading thresholds |

## 1. Requirements

* PHP 8.3 or newer with extensions: `gd`, `fileinfo`, `pdo_sqlite` (or `pdo_mysql`), `mbstring`, `openssl`, `zip`
* Composer 2
* Optional for PDF scans: PHP `imagick` extension + Ghostscript (otherwise scan as JPG)

On Windows the easiest route is **Laravel Herd** (https://herd.laravel.com) or Laragon, which include PHP and Composer.
Check with:

```bash
php -v
php -m
composer -V
```

## 2. Create the Laravel project and copy these files in

```bash
composer create-project laravel/laravel lbsnaa-omr
cd lbsnaa-omr
```

Unzip this package **into the `lbsnaa-omr` folder** and allow it to overwrite `routes/web.php`.
(Windows Explorer: extract, then copy the inner `lbsnaa-omr` folder's contents over the project.)

## 3. Configure `.env`

```dotenv
APP_NAME="LBSNAA OMR"
APP_URL=http://127.0.0.1:8000
APP_TIMEZONE=Asia/Kolkata

# SQLite is the default and needs no setup. For MySQL instead:
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=lbsnaa_omr
# DB_USERNAME=omr
# DB_PASSWORD=change-me

QUEUE_CONNECTION=database
```

## 4. Set up the database and the admin login

```bash
php artisan key:generate        # only if APP_KEY is empty
php artisan migrate
php artisan omr:admin admin@your-office.gov.in --name="OMR Admin"
```

The command asks for the password twice (minimum 10 characters). Run it again with the same email to reset a password.

## 5. Run it

Two terminals:

```bash
php artisan serve               # terminal 1 — the website
php artisan queue:work --timeout=180   # terminal 2 — reads the uploaded scans
```

Open http://127.0.0.1:8000/login and sign in.

> No queue worker? Set `QUEUE_CONNECTION=sync` in `.env` and each scan is read during its upload instead (slower uploads, fine for small batches).

## 6. Daily workflow

1. **New exam** → name, date, marks per correct answer and negative marks.
2. **Answer key** → type letters (`AAAAABBBBB …`, `-` = no answer), upload a key CSV
   (`Question,Answer` lines, e.g. `resources/omr/sample_answer_key.csv`),
   or upload the filled key sheet like a normal scan, open it, check it, and press **Use as answer key**.
   Separate keys for booklet series A–D are optional.
3. **Scan** the sheets on the printer at 150–300 dpi, full page, JPG (or PDF).
   Name files like `Sheet01_page-0001.jpg`; the part before `_page` becomes the candidate name.
4. **Upload scans** → drop the files; they are sent in 1 MB chunks, two files at a time, with retries.
5. **Results** → rank, roll number, correct / wrong / multiple / blank, score, percentage.
   Duplicate roll numbers are marked.
6. **Needs review** → open each flagged sheet. The scan is on the left (click to zoom), the answers on the right.
   Correct anything, then **Save as verified** (or **Save and open next to review**).
7. **Export** → *Results CSV* (summary) or *All data CSV* (summary + answer key rows + Q1–Q150).
   Files have a UTF-8 BOM and roll numbers keep their leading zeros in Excel.

## Optional: mark the key on the OMR sheet and print sheets

Exam page → **OMR sheet** (or tick the option when creating an exam).

* Click the correct bubble for each question (click again to clear), choose main key or series A–D, then **Save answer key**.
* **Print blank sheets** prints the LBSNAA sheet with your exam line and course in the header; choose the number of copies.
* **Print answer key sheet** prints the saved key filled in, marked “ANSWER KEY”.
* Print on A4 with margins **None** and scale **100%**. Bubble positions come from the same template the reader uses,
  so printed sheets are read exactly like the original.

## Optional: design your own sheet

OMR sheet → **Design your own sheet**.

* Set the number of questions (only that many appear; columns spread automatically, up to what fits).
* Switch boxes on or off: logo, sheet number, roll number (0–12 digits), instructions, marking method,
  name, date, community (printed only), test centre code, booklet series, signatures, score table, footer.
* Edit every heading and instruction line, the print colour, and add up to four extra write-in boxes.
* Click the correct bubbles on the live preview or paste answers (letters or `1,A` lines); keys for series A–D are optional.
* **Save design & key**, then print blank sheets or the answer-key sheet.
* The scanner reads each exam with that exam's own layout. Changing the layout after sheets are printed
  means sheets from the old layout can no longer be read (text-only changes are safe).
* **Use the standard LBSNAA sheet instead** switches back.

## Candidate names (candidate list)

Handwriting is not read as text, but the handwritten name box is cut out of every scan and shown next to
the sheet in the results, the all-data grid and the review page. For fully automatic names, switch on
**Name in bubbles A–Z** in the sheet designer: candidates write their name and darken one letter per column,
and the scanner reads it like the roll number. Exam → **Candidate list**: paste roll number and name
(two columns from Excel) or upload a CSV. Each sheet is named from the roll number bubbled on it:
candidate list → file name (if the file is named after the candidate) → typed by an admin.
Roll numbers with an unmarked digit (`?`) or two marked digits (`#`) go to **Needs review** with the
exact digit shown; correcting the roll number on the sheet fills the name from the list.
Results search works on name, roll number and file name. The same scan cannot be uploaded twice;
**Remove repeated uploads** cleans up copies uploaded earlier.

## Printing sheets on A4 with all four corner squares

From an exam: **OMR sheet → Print** tab → *Print blank sheets* (choose copies and, optionally, a pre-filled
booklet series) or *Print answer key sheet* (choose the series under the Answer key tab first).
A new tab opens with the A4 pages. In the browser's print dialog (Chrome / Edge):

1. Destination: your printer (or *Save as PDF* to print later).
2. Paper size: **A4**. Layout: **Portrait**.
3. Margins: **None**.
4. Scale: **Default / 100%** — never "Fit to page" or "Shrink to fit".
5. Options: **Headers and footers off**, **Background graphics on**.
6. In the printer's own settings (if asked): "Actual size", no "borderless", no "fit to printable area".

Check the first printout: all four black squares in the corners are complete and about 3.7 mm wide.
If you saved a PDF, print it from Adobe Reader with **Actual size**.

## LBSNAA roll number, OT code, booklet series

* Roll number pattern **FC101001 / PH101001**: course letters (one bubble per code, e.g. FC, PH) + 6 digits.
* **OT code** like **A01 / B02**: one letter bubble + 2 digits. Letters and digit counts are set in the designer.
* Booklet series: set a key per series (designer → Answer key → Key for), upload each series as its own batch
  (Upload scans → *Booklet series of these scans*), filter results by series, and print blank sheets
  with the series bubble already filled.
* Date of exam is printed on the sheet from the exam's date. Community, test centre and sheet number boxes are off
  by default on new designs.
* Logo: upload the official logo file (PNG/JPG) in the designer; it is printed in the top-left box.

## LBSNAA master data (course, subject, component, examination drive)

The exam form reads four tables, by default from the app's own database (`DB_DATABASE`; set `OMR_MASTER_DB`
only if they are in another database on the same server). They are only read, never changed:
`course_master`, `subject_master`, `component_master`, `examination_drive_component_maps`.

New exam → **LBSNAA records**: pick the examination drive component (tick *Show only offline objective papers*
to narrow it); subject, component, exam date, maximum and passing marks fill in. Results then also show
marks on the component scale and Pass/Fail; both CSV exports include course, drive, subject, component,
scaled marks, passing marks and result. Faculty names and codes in the drive table are not used.

## How the reader decides

| Fill of a bubble | Meaning |
|---|---|
| ≥ 45 % dark | marked |
| 33–45 % | doubtful → sheet flagged for review |
| two or more marked | `multiple` (invalid) unless one is ≥ 30 points darker, then the darker one is taken and flagged |

Roll number digits that are blank show as `?`, double-marked as `#`; both send the sheet to review.
Thresholds are in `config/omr.php` / `.env` (`OMR_MARK_THRESHOLD`, `OMR_REVIEW_LOW`, `OMR_CLEAR_MARGIN`).
Test changes on a few real sheets before a full batch.

Tested on the scanned key sheet (150 dpi), the same scan at 300 dpi, and the scan rotated by 1.5°:
all answers and the roll number read correctly, and the double-marked Q73 and the extra mark on Q135 were flagged.

## Useful commands

```bash
php artisan queue:work --timeout=180      # read uploaded sheets
php artisan queue:failed                  # list failed jobs
php artisan queue:retry all               # retry failed jobs
php artisan optimize:clear                # after changing .env or config
php artisan omr:admin someone@office.gov.in --name="Second Admin"
```

PHP settings (`php.ini`) that must stay above the chunk size: `upload_max_filesize = 8M`, `post_max_size = 10M`.

## Running on an office server (production)

* Serve `public/` through Nginx or Apache with HTTPS; set `APP_ENV=production`, `APP_DEBUG=false`.
* Keep the queue worker running with Supervisor (Linux) or NSSM / Task Scheduler (Windows).
* Scans are stored privately in `storage/app/private/omr-sheets/{exam}` and are only served to signed-in admins.
* Back up the database and `storage/app/private` regularly; delete exams you no longer need.
* Keep the panel on the office network. Candidate data should not be sent to outside services.
