## 2026-04-10 - [Skip to main content implementation]
**Learning:** A "Skip to main content" link is a critical accessibility feature that allows keyboard and screen reader users to bypass repetitive navigation. Using `position: fixed` with a high `z-index` ensures it appears over sticky headers. Adding `tabindex="-1"` to the target container is essential for ensuring focus actually moves to the element in all browsers.
**Action:** Always include a skip link in shared templates (like `header.php`) and ensure target `main` tags have a corresponding `id` and `tabindex="-1"`.
