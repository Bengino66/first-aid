## 2025-05-15 - Accessibility Fundamentals: Skip Links and Focus States
**Learning:** Keyboard accessibility is often overlooked in emergency-related interfaces. Adding a "Skip to main content" link and clear focus indicators significantly improves navigation speed and reliability for users with disabilities or those in high-stress situations relying on keyboard/assistive tech.
**Action:** Always check for a skip link and visible focus states as the first step in any UX/accessibility audit.

## 2025-05-15 - ARIA Labels for Icon-Only Search
**Learning:** Icon-only buttons (like a magnifying glass for search) are common but inaccessible without explicit ARIA labels. Adding `aria-label` to the button and `role="search"` to the form provides necessary context for screen readers.
**Action:** Ensure all icon-based interactive elements have descriptive `aria-label` attributes.
