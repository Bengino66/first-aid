## 2024-05-24 - Global Keyboard Accessibility Pattern
**Learning:** Adding a "Skip to main content" link and using :focus-within on search containers provides high-impact UX improvements for keyboard users with minimal code footprint. Setting tabindex="-1" on the target element (e.g., <main>) is crucial for ensuring focus is programmatically moved in all browsers.
**Action:** Always include tabindex="-1" on skip targets and use container-level focus feedback for complex input groups.
