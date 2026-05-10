# Palette Journal - Emergency Hub

## 2025-05-10 - Global Accessibility & Keyboard Navigation Pattern
**Learning:** Legacy PHP applications often lack consistent keyboard navigation. A "Skip to Main Content" link combined with a standardized `<main id="main-content" tabindex="-1">` wrapper across all page templates provides immediate navigation utility for screen readers and power users. Using `:focus-within` on complex containers like search bars and interactive cards allows for accessible focus states without cluttering individual child elements.

**Action:** Always implement a skip-link as the first element in `<body>` and ensure all standalone pages follow the semantic `<main>` structure to support it. Use `:focus-within` to provide clear visual feedback for grouped interactive components.
