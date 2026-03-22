## 2026-03-22 - [Skip Link Implementation]
**Learning:** In applications with sticky headers, a standard 'Skip to main content' link may be hidden behind the header if not properly styled. Using `position: fixed` and a high `z-index` ensures the link is visible to keyboard users upon focus.
**Action:** Always verify skip link visibility against sticky/fixed layout elements and ensure a corresponding `id="main-content"` exists on the target `<main>` element.
