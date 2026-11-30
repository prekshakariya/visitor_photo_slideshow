# ASSUMPTIONS

The assignment leaves several implementation details open. This project makes the following choices:

1. **Returning visitor identity:** Email address is the unique identifier. It is normalized to lowercase and stored with a unique database constraint. This is simple for a classroom prototype, but it is not proof of identity; a production system should use email verification or a visitor account.
2. **Name changes:** If a returning visitor uses the same email with a different name, the latest submitted name is used for future display labels.
3. **Consent:** A visitor must tick a checkbox confirming they have permission to share the photos and agree to public display. The consent timestamp is stored. The uploader is responsible for obtaining permission from people shown.
4. **Slideshow visibility:** All successfully uploaded and consented photos are eligible for the shared public display. The assignment asks for photos to play as soon as upload completes, so no moderation queue is included in this prototype.
5. **Photo duration:** Each photo is shown for 8 seconds. This is a configurable constant in `config.php`.
6. **Live updates:** The display polls the server every 5 seconds for new photos. This avoids requiring WebSockets and is sufficient for a small classroom/demo application.
7. **Returning photos:** All earlier photos for the same visitor remain in the `photos` table and are included in the global slideshow. The upload page also shows up to six of that visitor's recent photos after a successful visit.
8. **Accepted files:** Only JPEG, PNG and WEBP images are accepted. Each file is limited to 8 MB, and up to 10 files may be selected in one batch.
9. **Concurrent uploads:** Each visitor record is handled through a database transaction and a unique email constraint. Photo records use auto-increment IDs and server-generated random filenames to avoid collisions. Concurrent uploads are independently inserted; the slideshow reads a consistent ordered result from MySQL.
10. **Ordering:** The most recently uploaded photos appear first in the slideshow queue. The slideshow then cycles through the current queue.
11. **Storage:** Images are stored on the local server in `uploads/`, while metadata is stored in MySQL. The upload folder denies directory listing and PHP execution.
12. **Local demo:** The app is intended to run on a local XAMPP installation. Public internet deployment needs HTTPS, stronger access controls, moderation/deletion tools, and a documented retention policy.
