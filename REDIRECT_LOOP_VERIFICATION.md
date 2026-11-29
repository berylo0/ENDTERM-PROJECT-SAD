# Redirect Loop Fix - Verification & Testing Guide

## ✅ Root Cause Summary

**Bug:** Infinite redirect loop on `/dashboard` with certain session states
- Symptom: `ERR_TOO_MANY_REDIRECTS` in browser
- Cause: Stale session validation - session contained user_id but user no longer existed in DB
- Triggers: User deleted/deactivated after login, or session corruption

**Fix Applied:** Added database validation when checking if session user is still active

---

## 📋 Code Changes Summary

### 1. Controller.php - Safety Guard
**Added:** Self-redirect detection that fails loudly
```php
if ($currentPath === $redirectPath) {
    http_response_code(500);
    die('Internal Error: Attempted redirect to same path: ...');
}
```

### 2. AuthController.php - Session Validation (Login GET)
**Added:** Check if session user exists in database before redirecting to dashboard
```php
if (!empty($_SESSION['user_id'])) {
    $user = $userModel->findById((int) $_SESSION['user_id']);
    if ($user !== null && (bool) $user['is_active']) {
        // Valid session → redirect to dashboard
    } else {
        // Invalid session → destroy and show form
        session_destroy();
    }
}
```

### 3. AuthController.php - Enhanced Logout
**Added:** Proper session cookie clearing
```php
setcookie(session_name(), '', time() - 42000, $params['path'], ...);
```

### 4. HomeController.php - Landing Page Validation
**Added:** Validate session user when landing page accessed
```php
if (!empty($_SESSION['user_id'])) {
    $user = $userModel->findById((int) $_SESSION['user_id']);
    if ($user !== null && (bool) $user['is_active']) {
        redirect('/dashboard');
    } else {
        session_destroy();
    }
}
```

---

## 🧪 Pre-Flight Checks

Before testing, verify:

### 1. Database Seeded
```bash
MySQL> SELECT * FROM users;
```
Should show 3 users:
```
id=1  owner@store.com     | owner           | is_active=1
id=2  manager@store.com   | manager         | is_active=1
id=3  personnel@store.com | store_personnel | is_active=1
```

### 2. Session Path Correct
In `php.ini`, verify session path is writable:
```
session.save_path = "C:\xampp\tmp" (or /tmp on Linux)
```

### 3. Browser Cookies Cleared
Before testing:
- Clear all cookies for localhost
- Or use private/incognito window

### 4. Database Connection Works
Run from browser:
```
http://localhost/ENDTERM-PROJECT-SAD/public/diagnostic.php
```
Should show successful database connection.

---

## 🧪 Test Cases

### Test 1: Unauthenticated /dashboard Access
**Step 1:** Clear cookies (or use incognito)
**Step 2:** Visit `http://localhost/ENDTERM-PROJECT-SAD/public/dashboard`

**Expected:**
- ✅ Redirect to `/login` (should see Location header ONCE)
- ✅ Login form displayed (no loop)
- ✅ Browser address bar shows: `.../public/login`

**Verify:**
- Open DevTools (F12)
- Network tab: check for 302/301 redirect, then 200 for final page
- Max 2 HTTP requests (1 redirect, 1 login form load)

**If fails:**
- If still looping: Check if session is being corrupted
- Use `redirect-trace.php` (provided) to debug

---

### Test 2: Valid Login Flow
**Step 1:** On login form, enter:
- Email: `owner@store.com`
- Password: `owner123`

**Step 2:** Click "Sign In"

**Expected:**
- ✅ Redirect to `/dashboard` (once)
- ✅ Dashboard loads (no loop)
- ✅ Sees welcome message: "Welcome, Store Owner"

**Verify:**
- Network tab: POST to `/login`, 302 redirect, GET `/dashboard` returns 200
- Dashboard view shows user name and role
- URL bar shows: `.../public/dashboard`

**If fails:**
- Check password hash: `password_verify('owner123', hash_in_db)` should be TRUE
- Check DB query: `SELECT * FROM users WHERE id=1` should return valid row

---

### Test 3: Refresh Dashboard
**Step 1:** After successful login, refresh page (F5)

**Expected:**
- ✅ Dashboard reloads (no redirect)
- ✅ Sees same content
- ✅ Session preserved

**Verify:**
- Network tab: GET `/dashboard` returns 200 (not 302)
- No redirects

**If fails:**
- Session cookie not persisting: Check browser cookie storage
- Session data corrupted: Check `$_SESSION` in debugger

---

### Test 4: Logout
**Step 1:** Click "Logout" button on dashboard

**Expected:**
- ✅ Redirect to `/login` (once)
- ✅ Login form shown
- ✅ Session cleared

**Verify:**
- Network tab: GET `/logout` → 302 redirect, GET `/login` → 200
- DevTools Storage → Cookies: PHPSESSID should be GONE
- Try refreshing `/dashboard`: redirects to `/login` (session destroyed)

**If fails:**
- Session cookie not cleared: Check if `setcookie()` is running
- Check PHP config: `session.use_cookies = On`

---

### Test 5: Stale Session Recovery
**Step 1:** Log in normally (Test 2)

**Step 2:** In database, manually delete/deactivate the user:
```sql
UPDATE users SET is_active = 0 WHERE id = 1;
-- OR
DELETE FROM users WHERE id = 1;
```

**Step 3:** Refresh `/dashboard` in browser

**Expected:**
- ✅ Redirect to `/login` (once)
- ✅ Login form shown (no loop!)
- ✅ Can log in with different user

**Verify:**
- Redirect happens cleanly
- No infinite loop
- Session was destroyed

**If fails:**
- Session validation not running: Check if `$userModel->findById()` is called
- DB query failing silently: Add error logging

---

### Test 6: Multiple Login Attempts
**Step 1:** Try logging in with wrong password multiple times

**Expected:**
- ✅ Error message: "Invalid email or password"
- ✅ Form shown again (no redirect)
- ✅ No loop

**Verify:**
- Network tab: POST `/login` → 200 (shows form with error)
- No redirects

**If fails:**
- Check CSRF token: Might be mismatched

---

### Test 7: Different User Roles
**Step 1:** Log in with manager:
- Email: `manager@store.com`
- Password: `manager123`

**Step 2:** Verify dashboard shows correct role

**Expected:**
- ✅ Redirect to `/dashboard` (once)
- ✅ Sees "Welcome, Store Manager"
- ✅ Dashboard loads

**Verify:**
- Repeat for all 3 users

**If fails:**
- Role not being set: Check `$_SESSION['role']` assignment

---

### Test 8: Cross-Tab Session
**Step 1:** Log in with owner in Tab A

**Step 2:** Open new Tab B, visit `/dashboard`

**Expected:**
- ✅ Dashboard loads (no redirect)
- ✅ Same session shared between tabs
- ✅ Logout in Tab A, then Tab B redirects to `/login` on refresh

**Verify:**
- Session cookie is shared (same PHPSESSID)
- State is consistent

**If fails:**
- Each tab getting different session: Session storage issue

---

## 🐛 Debug Tools

### redirect-trace.php
Test session and redirect behavior:
```
http://localhost/ENDTERM-PROJECT-SAD/public/redirect-trace.php
```

### session-test.php
Verify session initialization:
```
http://localhost/ENDTERM-PROJECT-SAD/public/session-test.php
```

Output shows:
- BASE_URL calculation
- Session state
- Redirect path construction

---

## 📊 Expected Results

After fixes, you should see:

| Scenario | Before | After |
|----------|--------|-------|
| New user → /dashboard | Redirect /login → infinite loop | Redirect /login (once) ✓ |
| Valid login | 302 to /dashboard ✓ | 302 to /dashboard ✓ |
| Refresh dashboard | Loads ✓ | Loads (no redirect) ✓ |
| Logout | Destroy session ✓ | Destroy + clear cookie ✓ |
| Access /dashboard after logout | Redirect /login ✓ | Redirect /login (once) ✓ |
| Stale session (user deleted) | Might loop | Clears session, redirects /login ✓ |

---

## ⚙️ Configuration Checklist

- [ ] Database seeded with 3 test users
- [ ] Session save path is writable
- [ ] PHP configured: `session.use_cookies = On`
- [ ] PHP configured: `session.auto_start = Off` (auto_start OFF is recommended)
- [ ] No proxy/cache interfering with redirects
- [ ] Cookies enabled in browser

---

## 📝 Troubleshooting

### Symptom: Still getting ERR_TOO_MANY_REDIRECTS
**Check:**
1. Browser cache clearing: Ctrl+Shift+Delete → clear all
2. Database connection: Can query users table?
3. PHP errors: Check error logs: `C:\xampp\apache\logs\error.log`
4. Code changes applied: Verify files were saved correctly

### Symptom: Session lost after refresh
**Check:**
1. Session save path writable: `ls -la /tmp/` (Unix) or `dir C:\xampp\tmp` (Windows)
2. Session cookie set: DevTools → Application → Cookies → PHPSESSID
3. Session lifetime: `session.gc_maxlifetime` not too short

### Symptom: Logout doesn't work
**Check:**
1. `session_destroy()` called: Check code
2. Session cookie cleared: Check DevTools → Cookies (PHPSESSID should be gone)
3. PHP config: `session.use_cookies = On`

---

## ✅ Sign-Off Checklist

- [ ] Test 1 passes: Unauthenticated /dashboard redirects to /login (once)
- [ ] Test 2 passes: Valid login succeeds, redirects to /dashboard (once)
- [ ] Test 3 passes: Refresh dashboard works (no redirect)
- [ ] Test 4 passes: Logout clears session and shows /login
- [ ] Test 5 passes: Stale session handled without loop
- [ ] Test 6 passes: Wrong password shows error (no loop)
- [ ] Test 7 passes: Different roles work correctly
- [ ] Test 8 passes: Cross-tab session consistency works
- [ ] All 3 test users can log in
- [ ] No errors in browser console
- [ ] No errors in PHP error log

---

**Status:** Ready for testing
**Files Changed:** 3 (Controller.php, AuthController.php, HomeController.php)
**Files Added:** 1 (REDIRECT_LOOP_FIX.md)
**Breaking Changes:** None - API compatible, behavior improved

