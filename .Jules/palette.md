# Palette's Journal - Critical Learnings Only

## 2025-05-14 - Skip to Main Content with Sticky Headers
**Learning:** In applications with a sticky header (z-index: 1000), a "Skip to main content" link must have a higher z-index (e.g., 10001) and use fixed positioning to ensure it remains visible and accessible when focused. Using a transition on the `top` property (from -100px to 0) provides a smooth, non-disruptive entry for keyboard users.
**Action:** Always check for sticky elements when implementing skip links and ensure the link target (`#main-content`) has `tabindex="-1"` to facilitate programmatic focus in all browsers.
