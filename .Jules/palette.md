## 2026-04-19 - Global Accessibility and Navigation Pattern
**Learning:** In a PHP-based multi-page application with shared and standalone pages, implementing a global 'Skip to main content' link and semantic landmark roles (<main>) significantly improves keyboard and screen reader navigation. Consistently applying id='main-content' and tabindex='-1' across all primary containers ensures reliable focus management.
**Action:** Use the skip-link and <main id='main-content' tabindex='-1'> pattern as a standard accessibility baseline for all new and existing pages in this repository.
