## 2025-05-14 - Global Keyboard Accessibility
**Learning:** In a multi-page procedural PHP application using a shared `header.php`, implementing a "Skip to main content" link requires ensuring that every single page (including first-aid guides and admin pages) contains the target `#main-content` element with `tabindex="-1"`. Failing to do so results in broken navigation for keyboard users on un-updated pages.
**Action:** When adding global navigation or accessibility features in shared templates, perform a sweep of all entry-point files to ensure structural compatibility.
