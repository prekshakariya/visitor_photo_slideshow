# GatherFrame — Visitor Photo Slideshow

A PHP + MySQL visitor photo-sharing application for Assignment 1. Visitors submit their name, email and photos. The public display rotates through uploaded photos and refreshes automatically. Email is used as the returning-visitor identifier, so earlier photos remain associated with that visitor.

## Features
- Visitor upload form with name, email and explicit public-display consent.
- Returning visitors are matched by normalized email address.
- Previously uploaded images are retained and included in the slideshow.
- Live slideshow rotates every 8 seconds and checks for new uploads every 5 seconds.
- Server-side MIME detection, image validation, 8 MB per-file limit and 10-file batch limit.
- Random server-generated filenames; prepared SQL statements; upload directory blocks PHP execution.
- Responsive dark premium interface.

## Requirements
- Windows + XAMPP (Apache, PHP 8.0+ recommended, MySQL/MariaDB)
- PHP extensions: PDO MySQL, fileinfo, mbstring
- Browser on the same network for the display device (configure firewall/network as needed).

## Run with XAMPP
1. Extract the ZIP.
2. Copy the `visitor_photo_slideshow` folder into `C:\\xampp\\htdocs\\`.
3. Start **Apache** and **MySQL** in XAMPP Control Panel.
4. Open `http://localhost/phpmyadmin`.
5. Choose **Import**, select `database.sql` from this project, then click **Import** / **Go**. The SQL creates the database and tables.
6. Open `config.php`. Default XAMPP settings are `DB_USER = root` and blank `DB_PASS`. Change them if your MySQL setup differs.
7. Open `http://localhost/visitor_photo_slideshow/`.
8. Upload a photo with a name, email and consent checkbox.
9. Open `http://localhost/visitor_photo_slideshow/slideshow.php` in another tab or on the display device.
10. Upload another photo. The display checks for new photos every 5 seconds.

## Important URLs
- Visitor page: `http://localhost/visitor_photo_slideshow/`
- Slideshow display: `http://localhost/visitor_photo_slideshow/slideshow.php`
- API (JSON): `http://localhost/visitor_photo_slideshow/api/photos.php`

## Testing
See `TEST_PLAN.md` for a manual test checklist and expected results.

## Privacy and deployment notes
This is an academic/demo starter. Consent is required at upload, but the project does not implement identity verification, photo moderation, deletion requests, authentication, HTTPS enforcement, or a retention policy. Do not expose it to the public internet without adding these controls. Email is personal data; restrict database and server access. Use a privacy notice and provide a deletion contact/process before real public deployment.

## Assignment submission
This ZIP is a local project starter, not a GitHub repository. Create a public repository, upload the project files, and make multiple meaningful commits as described in `GIT_GUIDE.md`. Do not commit real visitor photos, credentials, or private data.
