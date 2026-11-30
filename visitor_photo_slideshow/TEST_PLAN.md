# MANUAL TEST PLAN

Run the app in XAMPP using `README.md`. Mark each test with your actual result/date before submission.

| ID | Test | Steps | Expected result |
|---|---|---|---|
| T01 | First visitor | Submit valid name, new email, one JPG and consent | Visitor and photo saved; success message |
| T02 | Missing consent | Submit without ticking consent | Upload blocked with consent message |
| T03 | Invalid email | Enter malformed email | Form/server rejects submission |
| T04 | Unsupported file | Rename a text file to `.jpg` and upload | Server rejects it as not a valid image |
| T05 | Oversized file | Upload image larger than 8 MB | Server rejects that file |
| T06 | Multiple images | Upload 2 valid images | Both are saved and enter slideshow |
| T07 | Returning visitor | Upload again using same email | Existing visitor is updated; previous photos remain |
| T08 | Live display | Keep slideshow open and upload a new photo in another tab | New photo appears after next API poll |
| T09 | Rotation | Keep at least 2 photos in queue | Photos change every 8 seconds |
| T10 | Concurrent uploads | Submit from two browser windows close together | Distinct photo rows/files are created; no filename collision |
| T11 | Escaping | Use a name containing HTML-like text | Text is displayed as text, not executed |
| T12 | Empty display | Open slideshow before any upload | Waiting message is shown |

## Results
Fill in after running tests:

| Test IDs | Actual result | Pass/Fail | Date / notes |
|---|---|---|---|
| T01–T12 | To be completed by student | Pending | — |

## Known limitations
- No email verification, moderation, admin delete page, retention cleanup or rate limiting.
- Concurrent same-email first-time requests can still encounter a unique-key race; production code should retry the lookup after a duplicate-key exception.
- Browser slideshow ordering refreshes when the photo ID list changes; it resets to the newest photo when a new upload arrives.
