## 2026-02-22 - Inconsistent Header Pattern and Global Accessibility
**Learning:** In a multi-page application with a mix of shared templates (header.php) and hardcoded headers (donate.php), implementing global accessibility features like "Skip to main content" requires an audit of all unique entry points to ensure the trigger exists and points to a consistent ID.
**Action:** Always grep for unique header/footer structures when implementing site-wide navigation or accessibility landmarks to ensure consistency across the entire user journey.
