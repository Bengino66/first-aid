## 2025-05-14 - Skip Link implementation with sticky headers
**Learning:** In projects with `position: sticky` headers, skip links must have a higher `z-index` (e.g., 10001) than the header (e.g., 1000) to ensure they are visible when they slide down.
**Action:** Always check the `z-index` of sticky/fixed elements when adding a skip link.
