# Testing Checklist: URL Fix & Landing Page Redesign

## 🧪 Part A: URL Building Bug Fix

### Test 1: Root Redirect
```
URL: http://localhost/ENDTERM-PROJECT-SAD/
Expected: Redirect to http://localhost/ENDTERM-PROJECT-SAD/public/
Status: [ ] Pass  [ ] Fail
```

### Test 2: Landing Page Load
```
URL: http://localhost/ENDTERM-PROJECT-SAD/public/
Expected: See landing page with new minimal design
          No 500 error, no console errors
Status: [ ] Pass  [ ] Fail
```

### Test 3: Login Link
```
Action: Click "Sign in to dashboard" button on landing page
Expected: Navigate to http://localhost/ENDTERM-PROJECT-SAD/public/login
          URL in browser shows correct path (with slash)
          NOT "publiclogin" or malformed URL
Status: [ ] Pass  [ ] Fail
```

### Test 4: View Features Link
```
Action: Click "View features" button on landing page
Expected: Smooth scroll to #features section
          URL doesn't change (stays at /)
Status: [ ] Pass  [ ] Fail
```

### Test 5: Back to Home Link
```
Action: Navigate to login page, click "Back to home"
Expected: Navigate to http://localhost/ENDTERM-PROJECT-SAD/public/
Status: [ ] Pass  [ ] Fail
```

---

## 🎨 Part B: Landing Page Design

### Test 6: Hero Section Visual
```
Checklist:
  [ ] No emoji visible in hero (removed motorcycle)
  [ ] Small pill label "Sales & Inventory System" visible at top
  [ ] Main headline: "Run your motorcycle parts shop with clarity."
  [ ] Only "clarity" word is yellow, rest is white
  [ ] Subtitle in muted gray, 1-2 lines max
  [ ] Two buttons visible: "Sign in to dashboard" (yellow) + "View features" (ghost)
  [ ] Buttons are flat design, 10px radius, no glow
  [ ] Subtle radial glow in top-right corner (barely visible, yellow-ish)
  [ ] Subtle 1px grid pattern visible (very faint white lines)
  [ ] No diagonal lines or gradient patterns
  [ ] No text-shadows or glowing effects on text
```

### Test 7: Features Section
```
Checklist:
  [ ] 3 feature cards visible (Inventory Control, Accounting & Reports, Fast Checkout)
  [ ] Each card has inline SVG icon (small, yellow, no emoji)
  [ ] Card title: Sentence case (not uppercase)
  [ ] Card description: 1-2 lines, natural language
  [ ] 1px border on cards (not 2px, not glowing)
  [ ] Background: solid black or very subtle gradient
  [ ] Hover effect: border brightens slightly, smooth transition
  [ ] No emoji in feature cards
```

### Test 8: Navbar
```
Checklist:
  [ ] Fixed navbar at top (stays when scrolling)
  [ ] Left side: Yellow "M" square logo + "MotoParts POS" text
  [ ] Right side: "Sign in" ghost button
  [ ] Navbar has subtle bottom border (1px)
  [ ] Semi-transparent background (rgba with blur effect)
  [ ] Sign in button: subtle border, yellow on hover
  [ ] No emoji, no glow effects
```

### Test 9: Footer
```
Checklist:
  [ ] Footer visible at bottom: "© 2026 MotoParts POS · Endterm Project"
  [ ] Muted gray color (#666)
  [ ] Small font size (13px)
  [ ] No emoji
```

### Test 10: Mobile Responsiveness (use Chrome DevTools)
```
Viewport: 375px (iPhone SE)

Checklist:
  [ ] Hero section: readable, no overflow
  [ ] Headline: stacks properly, still readable (36px+)
  [ ] Buttons: stack vertically, full width
  [ ] Feature cards: 1 column layout
  [ ] Navbar: responsive, text visible
  [ ] Footer: responsive, text visible
  [ ] No horizontal scrolling
  [ ] Touch targets: Buttons 44px+ tall
```

### Test 11: Hover & Transitions (Desktop)
```
Checklist:
  [ ] "Sign in to dashboard" button: slides down slightly on hover
  [ ] "View features" button: border color changes to yellow on hover
  [ ] Feature cards: smooth border transition on hover
  [ ] Navbar "Sign in": border changes to yellow on hover
  [ ] All transitions: smooth, ~200ms, no jarring jumps
```

### Test 12: Typography
```
Checklist:
  [ ] All text: readable, no emoji
  [ ] Headlines: 500-600 font-weight (not 900)
  [ ] Body text: 400-500 font-weight
  [ ] No UPPERCASE headings (sentence case)
  [ ] Letter-spacing: tight/normal, not exaggerated
  [ ] No text-shadows anywhere
  [ ] Color palette: Black, white, yellow, muted gray only
```

### Test 13: Animation Behavior
```
Checklist:
  [ ] Page load: Fade-up animation (content slides up)
  [ ] No auto-playing animations (no floating orbs, no pulsing)
  [ ] Hover animations: 200ms transitions, smooth
  [ ] @media prefers-reduced-motion: If browser has this setting, animations should be disabled
```

### Test 14: Browser DevTools
```
Checklist:
  [ ] No console errors (F12 → Console tab)
  [ ] No CSS warnings
  [ ] No mixed content warnings
  [ ] No 404s for resources (css, js)
  [ ] Network tab: landing.css loads correctly
  [ ] All requests return 200/304 status
```

### Test 15: Login Page Design
```
Checklist:
  [ ] Sign In header visible
  [ ] "MotoParts POS" subtitle
  [ ] Email input: placeholder "name@example.com" (no emoji)
  [ ] Password input: placeholder "••••••••" (no emoji)
  [ ] Labels: "Email Address", "Password" (no emoji)
  [ ] "Sign In" button: yellow, flat, no glow
  [ ] "Back to home" link: subtle, gray
  [ ] Error alert: if shown, no emoji
  [ ] Same navbar/footer as landing
```

---

## 🔗 Integration Tests

### Test 16: URL Building (Console Check)
```
Open browser DevTools (F12)
Console → Type: document.querySelectorAll('a[href]')
Check all href attributes:

Expected:
  - /public/login (not publiclogin or /publiclogin)
  - /public/ (not public or empty)
  - /public/inventory
  - /public/products
  - etc.

No URLs should have double slashes or missing path separators
Status: [ ] Pass  [ ] Fail
```

### Test 17: CSS File Loading
```
DevTools → Network tab
Expected CSS files:
  [ ] /public/css/layout/landing.css (loads, 200 status)
  [ ] Other CSS files (if applicable)

No 404 errors for CSS
Status: [ ] Pass  [ ] Fail
```

### Test 18: Performance
```
DevTools → Lighthouse
Expected:
  [ ] Performance score: 85+
  [ ] Accessibility score: 90+
  [ ] Best Practices score: 85+
  [ ] SEO score: 90+
  
(Note: These are baseline expectations; actual scores may vary)
Status: [ ] Pass  [ ] Fail
```

---

## 🎯 Final Sign-Off

### All Tests Passed?
- [ ] Yes, all tests passed → **READY FOR PRODUCTION**
- [ ] Some tests failed → Record failures below:

```
Failures:
1. Test #__: Description
   Expected: ...
   Actual: ...
   Fix: ...

2. Test #__: Description
   Expected: ...
   Actual: ...
   Fix: ...
```

### Sign-Off
- Developer: ________________  Date: __________
- QA: ________________  Date: __________

---

## 📸 Screenshots to Capture

For documentation:
1. Landing page (full viewport, desktop)
2. Landing page (mobile, 375px viewport)
3. Login page (desktop)
4. Navigation bar (desktop)
5. Features section (desktop)
6. Hero section (mobile, stacked buttons)
7. Browser console (no errors)
8. Network tab (all 200 status)

---

## 🚀 Rollback Plan

If critical issues are found:

1. Revert `config/config.php` (url() function)
2. Revert `app/Views/layouts/landing.php`
3. Revert `app/Views/layouts/auth.php`
4. Revert `app/Views/home/index.php`
5. Revert `app/Views/auth/login.php`
6. Delete `public/css/layout/landing.css`
7. Delete `app/Views/partials/navbar.php`
8. Delete `app/Views/partials/footer.php`

All files are version controlled in git for easy recovery.
