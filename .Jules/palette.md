## 2026-03-31 - [Skip to Main Content Pattern]
**Learning:** The 'Skip to main content' accessibility pattern is highly effective for keyboard navigation. It requires a link as the first child of <body> and a corresponding <main id="main-content">. In this project, several pages do not use the shared header.php, requiring manual insertion of the skip link.
**Action:** Always check for pages that bypass the shared header when implementing global accessibility features. Ensure semantic <main> tags are used with consistent IDs.
