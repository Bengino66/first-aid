## 2026-04-03 - Skip-to-Content Link Pattern
**Learning:** The 'Skip to main content' link is a critical accessibility feature for keyboard and screen reader users to bypass repetitive navigation. Using `top: -100px` to `top: 0` with a transition ensures the link is accessible to technology but visually hidden until focused, and staying above sticky headers requires a high `z-index` (10001).
**Action:** Always implement this pattern globally in `header.php` and standalone pages, ensuring corresponding `<main id="main-content">` tags exist on all target pages.
