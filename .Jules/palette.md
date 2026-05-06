## 2026-05-06 - [Skip Links & Parent Focus Feedback]
**Learning:** Browsers like Chrome and Safari often require `tabindex=\"-1\"` on non-interactive fragment targets (like `#main-content`) to actually shift keyboard focus, even if the URL hash updates. Additionally, using `:focus-within` on a parent container for search inputs prevents focus outlines from being clipped by `overflow: hidden` containers.
**Action:** Always apply `tabindex=\"-1\"` to skip-link targets and prefer `focus-within` on styled input wrappers for consistent visual feedback.
