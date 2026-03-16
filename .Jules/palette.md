## 2026-03-16 - Enhanced Navigation Accessibility and Focus Visibility

**Learning:** Implementing the "Skip to main content" pattern in a legacy PHP app requires coordination between global styles, shared templates (header), and individual page targets (main content ID). Using a transition-based hiding technique (top: -100px to top: 0) ensures the link remains accessible to screen readers and keyboard focus while staying hidden visually.

**Action:** Always include a `.visually-hidden` utility class and global `:focus-visible` styles to provide a foundation for accessibility improvements. When verifying in environments with broken dependencies (e.g., missing DB), use a mock HTML/PHP file to validate CSS and structural changes. Ensure all developer artifacts (verification scripts, logs) are removed before submission to keep the PR clean.
