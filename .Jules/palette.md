## 2025-05-22 - Global Skip Link & Focus Pattern
**Learning:** Adding a global 'Skip to main content' link and standardizing the main content target (#main-content) with tabindex='-1' is a critical micro-UX pattern for keyboard and screen reader accessibility in multi-page PHP applications. In PHP files that handle redirects or sessions, HTML output like skip links MUST be placed inside the <body> tag to avoid 'Headers already sent' errors.
**Action:** Always verify placement of global HTML utilities in PHP files and ensure consistent focus management on non-interactive main content targets.
