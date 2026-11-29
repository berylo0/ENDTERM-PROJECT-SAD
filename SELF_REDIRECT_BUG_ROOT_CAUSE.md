# Self-Redirect Bug - Root Cause & Fix

## 🔴 BUG SYMPTOM

When accessing `/dashboard`, the browser shows:
```
Internal Error: Attempted redirect to same path: /dashboard
(logged to storage/logs/redirect-errors.log)
```

This indicates an infinite redirect loop where `/dashboard` was redirecting to itself.

---

## 🔍 ROOT CAUSE ANALYSIS

### Call Stack Trace

**Route:** `/ENDTERM-PROJECT-SAD/public/dashboard`

1. Router receives REQUEST_URI = `/ENDTERM-PROJECT-SAD/public/dashboard`
2. Strips script directory `/ENDTERM-PROJECT-SAD/public`
3. Gets path = `dashboard`
4. Looks up in SINGULARS map: `dashboard → home` (controller name)
5. Sees no second segment (no action specified)
6. **BUG:** Defaults to `index` action (not `dashboard`)
7. Calls `HomeController::index()`
8. `index()` method checks if user is logged in
9. If logged in: **calls `redirect('/dashboard')`**
10. Browser receives 302 redirect to `/dashboard`
11. Browser makes new request to `/dashboard`
12. **Loop:** Back to step 2

### The Issue: Router Design

The router ALIASES system had:
```php
private const ALIASES = [
    'login'  => 'auth/login',
    'logout' => 'auth/logout',
    // ❌ Missing: 'dashboard' => 'home/dashboard'
];
```

**Why this caused the loop:**
- `/login` → aliases to `/auth/login` → routes to `AuthController::login()` ✓
- `/logout` → aliases to `/auth/logout` → routes to `AuthController::logout()` ✓
- `/dashboard` → NO ALIAS → defaults to `/home/index` → `HomeController::index()` ❌

**HomeController::index() logic:**
```php
// If a session user_id exists, validate it
if (!empty($_SESSION['user_id'])) {
    // Session is valid → redirect to dashboard
    $this->redirect('/dashboard');  // ← SELF-REDIRECT!
    return;
}
```

This redirect made sense when `index()` was the landing page, but `/dashboard` was being routed here too!

---

## ✅ FIXES APPLIED

### Fix #1: Add Dashboard Alias to Router
**File:** `app/Core/Router.php` (lines 36-40)

**Before:**
```php
private const ALIASES = [
    'login'  => 'auth/login',
    'logout' => 'auth/logout',
];
```

**After:**
```php
private const ALIASES = [
    'login'     => 'auth/login',
    'logout'    => 'auth/logout',
    'dashboard' => 'home/dashboard',  // ← ADDED
];
```

**Result:** `/dashboard` now correctly routes to `HomeController::dashboard()` instead of `HomeController::index()`

---

### Fix #2: Remove Redirect from Landing Page
**File:** `app/Controllers/HomeController.php` (index() method)

**Before:**
```php
public function index(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    // If a session user_id exists, validate it
    if (!empty($_SESSION['user_id'])) {
        // Check that the user still exists and is active
        $pdo       = \App\Core\Database::getInstance();
        $userModel = new \App\Models\UserModel($pdo);
        $user      = $userModel->findById((int) $_SESSION['user_id']);
        
        if ($user !== null && (bool) $user['is_active']) {
            // Session is valid → redirect to dashboard
            $this->redirect('/dashboard');  // ← REMOVED
            return;
        } else {
            // Session user is invalid or inactive → destroy session
            session_destroy();
            $_SESSION = [];
        }
    }

    // Show landing page
    $this->render('home/index', [], 'landing');
}
```

**After:**
```php
public function index(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    // Show landing page (no auth redirect from index())
    // Redirect logic belongs in AuthController::login() and /login route only
    $this->render('home/index', [], 'landing');
}
```

**Rationale:**
- Landing page (`/`) is public, should NOT redirect based on session
- Redirect from logged-in state to dashboard belongs ONLY in `/login` route (AuthController::login())
- If user is logged in, they can click "Dashboard" link on landing page
- Or they access `/dashboard` directly

**Result:** Landing page always shows, no auto-redirects

---

### Fix #3: Enhanced Redirect Guard with Logging
**File:** `app/Core/Controller.php` (redirect() method)

**Enhancement:**
- When self-redirect detected, log the call stack to `storage/logs/redirect-errors.log`
- Error message now includes hint about log file
- Helps diagnose future redirect issues quickly

```php
// Log the call stack for debugging
$logDir = __DIR__ . '/../../storage/logs';
if (!is_dir($logDir)) {
    mkdir($logDir, 0755, true);
}

$trace = debug_backtrace(DEBUG_BACKTRACE_PROVIDE_OBJECT, 10);
$logEntry = "[" . date('Y-m-d H:i:s') . "] Self-redirect detected\n";
$logEntry .= "Current path: $currentPath\n";
$logEntry .= "Redirect to: $redirectPath\n";
$logEntry .= "Call stack:\n";
// ... log full stack trace
file_put_contents($logDir . '/redirect-errors.log', $logEntry, FILE_APPEND);
```

**Result:** Future redirect loops leave a clear audit trail

---

## 📋 Session Key Verification

**Keys Written at Login (AuthController::login()):**
```php
$_SESSION['user_id']    = $user['id'];        ✓
$_SESSION['user_name']  = $user['name'];      ✓
$_SESSION['role']       = $user['role'];      ✓
$_SESSION['csrf_token'] = bin2hex(...);       ✓
```

**Keys Read in Guards (Controller.php):**
```php
if (empty($_SESSION['user_id']))              ✓ Matches
$_SESSION['role'] ?? ''                       ✓ Matches
```

**All keys CONSISTENT:** ✓ No mismatches

**Session Initialization (public/index.php):**
```php
session_start();  // Line 5, runs ONCE before any output
```

✓ Correct location, runs once

---

## 🧪 Expected Behavior After Fix

| Scenario | Before | After |
|----------|--------|-------|
| `/` (landing) | Might redirect to /dashboard | Shows landing page always ✓ |
| `/dashboard` unauth | Infinite loop ❌ | 302 → /login ✓ |
| `/dashboard` auth | (didn't get here) | Loads dashboard ✓ |
| `/login` unauth | Shows form ✓ | Shows form ✓ |
| `/login` auth | 302 → /dashboard ✓ | 302 → /dashboard ✓ |
| Refresh /dashboard | (didn't get here) | No redirect ✓ |
| Logout | 302 → /login ✓ | 302 → /login ✓ |

---

## 📊 Redirect Chain Verification

### Chain 1: Unauthenticated → Dashboard
```
GET /dashboard
  ├─ Router: dashboard → home/dashboard (via alias)
  ├─ HomeController::dashboard()
  ├─ requireRole() checks empty(user_id) = TRUE
  └─ 302 Location: /login

GET /login
  └─ AuthController::login() GET
  └─ Render login form (no redirect)

Result: 1 redirect, no loop ✓
```

### Chain 2: Authenticated → Dashboard
```
GET /dashboard
  ├─ Router: dashboard → home/dashboard (via alias)
  ├─ HomeController::dashboard()
  ├─ requireRole() checks user_id & role ✓
  └─ Render dashboard (no redirect)

Result: 0 redirects, renders correctly ✓
```

### Chain 3: Landing Page
```
GET /
  ├─ Router: empty → home/index
  ├─ HomeController::index()
  └─ Render landing page (never redirects)

Result: Always shows landing page ✓
```

---

## 🔐 Routing Verification

**Router ALIASES (after fix):**
```php
'login'     => 'auth/login'       ✓ /login → AuthController::login()
'logout'    => 'auth/logout'      ✓ /logout → AuthController::logout()
'dashboard' => 'home/dashboard'   ✓ /dashboard → HomeController::dashboard()
```

**Router SINGULARS:**
```php
'dashboard' => 'home'   (but overridden by alias above)
```

**Default action assignment:**
- auth controller: defaults to `login` ✓
- other controllers: defaults to `index` ✓

---

## ✨ What Changed

| Component | Before | After |
|-----------|--------|-------|
| `/dashboard` route | → index() (loops) | → dashboard() ✓ |
| Landing page redirect | Auto-redirect /dashboard | Never redirects ✓ |
| Redirect guard | Message only | Message + log file ✓ |
| Call stack logging | None | Full trace logged ✓ |

---

## 🧪 Test Cases

### Test 1: Unauthenticated /dashboard
```
1. Clear cookies
2. Visit http://localhost/ENDTERM-PROJECT-SAD/public/dashboard
3. Expected: Redirect to /login (once) ✓
4. See: Login form
5. Check Network: 2 requests (1 redirect, 1 login form)
```

### Test 2: Valid Login
```
1. Email: owner@store.com
2. Password: owner123
3. Expected: Redirect to /dashboard (once) ✓
4. See: Dashboard with "Welcome, Store Owner"
5. Check Network: 3 requests (POST login, redirect, GET dashboard)
```

### Test 3: Refresh Dashboard
```
1. After login, press F5 on dashboard
2. Expected: Page reloads (no redirect)
3. Check Network: 1 request (GET /dashboard = 200)
```

### Test 4: All Roles
```
Test with:
  - owner@store.com / owner123
  - manager@store.com / manager123
  - personnel@store.com / staff123

Expected: Each logs in and loads dashboard ✓
```

### Test 5: Logout
```
1. Click Logout button
2. Expected: Redirect to /login (once) ✓
3. See: Login form
4. Session cleared, can log in again
```

### Test 6: Landing Page
```
1. Visit http://localhost/ENDTERM-PROJECT-SAD/ or /public/
2. Expected: Always shows landing page (never redirects)
3. Try as logged-in user: Still shows landing page ✓
```

---

## 📁 Files Modified

1. **app/Core/Router.php**
   - Added `'dashboard' => 'home/dashboard'` to ALIASES

2. **app/Controllers/HomeController.php**
   - Removed redirect logic from `index()` method

3. **app/Core/Controller.php**
   - Enhanced `redirect()` with call stack logging

---

## 🧩 Summary

**Root Cause:** 
- `/dashboard` was routed to `HomeController::index()` instead of `HomeController::dashboard()`
- `index()` redirects to `/dashboard` when logged in
- Created infinite loop

**Fix:**
- Add dashboard alias to router: `/dashboard` → `/home/dashboard`
- Remove redirect from landing page
- Keep redirect logic only in AuthController::login()

**Result:** 
- `/dashboard` routes correctly to dashboard action ✓
- No more self-redirects ✓
- Clean auth flow ✓

---

**Status:** ✅ FIXED - Ready for testing

