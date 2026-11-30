# ARCHITECTURE

## Stack choice
- **PHP 8 + PDO:** server-side validation, form handling and database access; easy to run in XAMPP.
- **MySQL/MariaDB:** persistent visitor and photo records; unique email constraint supports returning visitor lookup.
- **HTML/CSS/JavaScript:** responsive visitor UI and slideshow display.
- **Polling JSON endpoint:** simple live refresh without a WebSocket service.

## Components
1. `index.php` — visitor details, consent, upload processing and recent personal gallery.
2. `api/photos.php` — returns the latest photo queue as JSON.
3. `slideshow.php` — full-screen display; rotates every 8 seconds and polls every 5 seconds.
4. `config.php` — database connection, upload settings and shared helper functions.
5. `database.sql` — schema for visitors and photos.
6. `uploads/` — image file storage; metadata and ownership remain in MySQL.

## Data model
- `visitors(id, name, email UNIQUE, consent_at, created_at, last_seen_at)`
- `photos(id, visitor_id FK, filename UNIQUE, mime_type, byte_size, created_at)`
- Relationship: one visitor has many photos (1:N).

## Data flow
```mermaid
flowchart TD
  A[Visitor enters name, email and consent] --> B[PHP validates form]
  B --> C[Normalize email and find/create visitor]
  C --> D[Validate each image MIME, dimensions and size]
  D --> E[Save random filename in uploads]
  E --> F[Insert photo metadata in MySQL]
  F --> G[Slideshow polls JSON API]
  G --> H[Display photo for 8 seconds]
  H --> G
```

## Concurrent upload handling
- Visitor lookup/create is wrapped in a transaction and email has a unique index.
- Every image gets a cryptographically random filename.
- Each accepted photo gets its own insert and ID.
- The API reads the current ordered set from MySQL; newly uploaded photos are picked up on the next poll.
- For a high-traffic production system, add retry handling for unique-key races, a queue, rate limits and object storage.

## Security and privacy
- PDO prepared statements are used for user-provided database values.
- HTML output is escaped.
- MIME is checked on the server, not only in the browser.
- Random filenames reduce filename/path attacks.
- Upload folder blocks PHP execution and directory listing.
- Consent timestamp is stored. This prototype does not provide identity verification, moderation, deletion or retention automation; these are required before real public deployment.
