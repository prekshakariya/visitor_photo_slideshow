# AI_LOG

> Coursework note: This is a starter AI interaction log. Replace or supplement it with the exact prompts you personally used, screenshots/notes from your actual AI sessions, and the real corrections you made. Do not claim an AI mistake occurred unless you observed it.

## Key prompts / interactions (starter record)

1. "Read the Visitor Photo Slideshow assignment and extract the required behavior and repository deliverables."  
   **Outcome:** Identified visitor name/photos, immediate slideshow, returning visitor history, assumptions, privacy, validation, concurrent uploads, docs and tests.

2. "Design a PHP and MySQL architecture suitable for a beginner running the project in XAMPP."  
   **Outcome:** Chose PHP pages, MySQL persistence and a small JSON endpoint; avoided a separate framework/server.

3. "How should returning visitors be identified?"  
   **Outcome:** Chose normalized email as a practical prototype identifier; documented that it is not verified identity.

4. "Create a visitor upload form with explicit consent and server-side file checks."  
   **Outcome:** Added required consent, MIME inspection using PHP Fileinfo, image validation and size/count limits.

5. "Make uploaded filenames safe and avoid collisions."  
   **Outcome:** Server generates random filenames instead of trusting visitor-supplied filenames.

6. "Create a public slideshow that rotates and detects newly uploaded photos."  
   **Outcome:** Added an 8-second rotation and 5-second API polling.

7. "Review the design for concurrent uploads and returning visitors."  
   **Outcome:** Added a unique email constraint, prepared statements and transaction around visitor lookup/create/update.

8. "Review the assignment documentation requirements."  
   **Outcome:** Added README, ASSUMPTIONS, ARCHITECTURE, TEST_PLAN, .env.example and this AI log.

## AI errors / verification record — complete this honestly during your own testing

The assignment explicitly asks for at least two cases where AI was wrong, how you noticed, and how you fixed them. The following are **verification exercises**, not claims that these errors already occurred:

### Case 1 — File validation
- **Potential AI mistake to watch for:** Trusting the filename extension or browser `accept` attribute as proof that an upload is an image.
- **How to detect:** Try renaming a text file to `.jpg` and uploading it.
- **Correction:** The implementation checks the server-detected MIME type with Fileinfo and calls `getimagesize()` before accepting it. Record your actual test result here.

### Case 2 — Returning visitor behavior
- **Potential AI mistake to watch for:** Keeping visitor history only in a browser session, which loses it on another device/browser.
- **How to detect:** Upload a photo, close the browser, then submit again using the same email in a fresh session.
- **Correction:** Visitor identity and photo ownership are stored in MySQL, keyed by a unique email address. Record your actual test result here.

## Your evidence to add
- Paste the exact prompts from your AI chat(s).
- Add screenshots or short notes showing the two mistakes you actually caught.
- Explain what you changed and retested.
