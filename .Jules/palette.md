## 2025-05-14 - Independent Header Pattern
**Learning:** Some pages like `donate.php` and `admin_login.php` do not include the shared `header.php` template, meaning global accessibility features like "Skip to main content" links must be manually and independently implemented in these files.
**Action:** When implementing global UI or accessibility enhancements, always check if all pages use the shared header and apply changes to independent templates as needed.
