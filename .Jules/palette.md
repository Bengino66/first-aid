## 2026-04-13 - [Accessibility: Skip Link Consistency]
**Learning:** In PHP projects with shared headers, accessibility features like "Skip to content" must also be manually added to standalone entry points (like login or donate pages) that bypass the shared template to ensure a consistent experience for keyboard users.
**Action:** Always audit the codebase for pages that do not include the shared header and replicate global UX patterns there.
