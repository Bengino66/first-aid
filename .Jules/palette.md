## 2024-03-09 - Accessibility and Keyboard Navigation Improvements
**Learning:** Implementing a "Skip to main content" link requires coordinated changes across shared templates (header) and all target pages (id="main-content") to be effective. Global focus styles using :focus-visible provide a consistent, non-intrusive experience for keyboard users.
**Action:** Always verify that skip-link targets exist on all pages where the header is included. Use :focus-within for complex components like search bars to provide clear visual feedback.
