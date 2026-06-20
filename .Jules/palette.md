## 2026-06-20 - Global Keyboard Accessibility
**Learning:** Adding a global `:focus-visible` outline and a skip link provides high-impact UX improvements for keyboard users in legacy PHP apps with minimal code footprint. Using `tabindex="-1"` on the skip link target is essential for ensuring programmatic focus moves correctly in all browsers.
**Action:** Always include a skip link and visible focus indicators when improving legacy UI accessibility. Use the `.sr-only` pattern for visually hidden but screen-reader-accessible labels.
