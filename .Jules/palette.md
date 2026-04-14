
## 2026-04-14 - Skip to Main Content Implementation
**Learning:** In a multi-page PHP application where some pages use a shared header and others do not, implementing a global accessibility feature like a 'Skip to main content' link requires careful auditing of all entry points to ensure consistency. Using tabindex="-1" on the target <main> element is crucial for cross-browser focus management.
**Action:** Always check for standalone pages (like login or landing pages) that might bypass shared layout templates when implementing site-wide accessibility patterns.
