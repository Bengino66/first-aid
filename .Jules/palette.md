## 2026-04-05 - Global Skip-to-Content Pattern

**Learning:** Implementing a global "Skip to main content" link across a legacy multi-file PHP project requires careful coordination between shared templates (header.php) and standalone pages (login/donate) to ensure consistent keyboard navigation. Using `position: fixed` with a high `z-index` and a focus-triggered `top` transition provides a reliable, accessible, and visually polished way to surface the link without disrupting the layout.

**Action:** When adding skip links, always verify that the target `id="main-content"` exists on all destination pages and consider wrapping `scroll-behavior: smooth` in a `prefers-reduced-motion` media query for better accessibility.
