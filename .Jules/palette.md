## 2026-03-25 - [Accessibility: Skip to main content]
**Learning:** For a multi-page PHP application with sticky headers, implementing a "Skip to main content" link as the first element in the shared header template provides immediate keyboard accessibility.
**Action:** Use an `<a href="#main-content" class="skip-link">` in `header.php` and ensure all target pages use `<main id="main-content">` or equivalent for the primary container.
