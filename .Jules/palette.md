## 2025-05-14 - Skip Link Pattern
**Learning:** A "Skip to main content" link is a simple but highly effective micro-UX improvement for accessibility. It should be the first focusable element in the DOM and use a `top: -100px` to `top: 0` transition to remain accessible to screen readers while staying hidden visually until focused.
**Action:** Always check for skip links in multi-page applications, especially those with sticky headers or large navigation blocks.
