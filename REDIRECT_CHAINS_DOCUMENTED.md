# Redirect Chain Documentation - After Fix

## Overview

This document traces the HTTP request chain for each major route, showing which controller method handles each step and what Location headers are sent.

---

## 🔀 Route: `/` (Landing Page)

### Scenario 1: User NOT Logged In
```
REQUEST: GET /
HANDLER: HomeController::index() [GET]

Logic:
  1. Check session_status() → not active
  2. session_start()
  3. Check empty($_SESSION['user_id']) → TRUE (not logged in)
  4. Render landing page

RESPONSE: 
  Status: 200 OK
  Content: Landing page HTML
  
Chain: Single request, no redirects
```

### Scenario 2: User IS Logged In (Valid Session)
```
REQUEST: GET /
HANDLER: HomeController::index() [GET]

Logic:
  1. Check session_status() → active
  2. Check empty($_SESSION['user_id']) → FALSE (logged in)
  3. Fetch user from DB: $userModel->findById()
  4. Validate: user exists AND is_active = 1 → TRUE
  5. Call redirect('/dashboard')

RESPONSE:
  Status: 302 Found
  Location: http://localhost/ENDTERM-PROJECT-SAD/public/dashboard
  
Followed by:

REQUEST: GET /dashboard
HANDLER: HomeController::dashboard() [GET]

Logic:
  1. Call requireRole(['store_personnel', 'manager', 'owner'])
  2. Check empty($_SESSION['user_id']) → FALSE
  3. Fetch role from $_SESSION
  4. Check in allowed roles → TRUE
  5. Render dashboard

RESPONSE:
  Status: 200 OK
  Content: Dashboard HTML

Chain: 1 redirect (302) + 1 final request = 2 HTTP requests
```

### Scenario 3: User Logged In BUT Stale Session (User Deleted)
```
REQUEST: GET /
HANDLER: HomeController::index() [GET]

Logic:
  1. Check session_status() → active
  2. Check empty($_SESSION['user_id']) → FALSE (session has user_id=5)
  3. Fetch user from DB: $userModel->findById(5) → returns NULL (user deleted)
  4. Validate: user is NULL → FALSE
  5. Call session_destroy()
  6. Clear $_SESSION
  7. Continue to render landing page

RESPONSE:
  Status: 200 OK
  Content: Landing page HTML
  
Chain: Single request, no redirects (session destroyed silently)
```

---

## 🔐 Route: `/login` (Authentication)

### Scenario 1: GET /login - User NOT Logged In
```
REQUEST: GET /login
HANDLER: AuthController::login() [GET]

Logic:
  1. Check session_status() → not active
  2. session_start()
  3. Check isPost() → FALSE (GET request)
  4. Check empty($_SESSION['user_id']) → TRUE (not logged in)
  5. Generate CSRF token: csrf_token()
  6. Render login form

RESPONSE:
  Status: 200 OK
  Content: Login form HTML with CSRF token

Chain: Single request, no redirects
```

### Scenario 2: GET /login - User IS Logged In (Valid Session)
```
REQUEST: GET /login
HANDLER: AuthController::login() [GET]

Logic:
  1. Check session_status() → active
  2. Check isPost() → FALSE (GET request)
  3. Check empty($_SESSION['user_id']) → FALSE (session has user_id=1)
  4. Fetch user from DB: $userModel->findById(1)
  5. Validate: user exists AND is_active = 1 → TRUE
  6. Call redirect('/dashboard')

RESPONSE:
  Status: 302 Found
  Location: http://localhost/ENDTERM-PROJECT-SAD/public/dashboard

Followed by:

REQUEST: GET /dashboard
HANDLER: HomeController::dashboard() [GET]

Logic:
  1. Call requireRole(['store_personnel', 'manager', 'owner'])
  2. Check empty($_SESSION['user_id']) → FALSE
  3. Fetch role from $_SESSION
  4. Check in allowed roles → TRUE
  5. Render dashboard

RESPONSE:
  Status: 200 OK
  Content: Dashboard HTML

Chain: 1 redirect (302) + 1 final request = 2 HTTP requests
```

### Scenario 3: GET /login - User Logged In BUT Stale Session
```
REQUEST: GET /login
HANDLER: AuthController::login() [GET]

Logic:
  1. Check session_status() → active
  2. Check isPost() → FALSE (GET request)
  3. Check empty($_SESSION['user_id']) → FALSE (session has user_id=99)
  4. Fetch user from DB: $userModel->findById(99) → returns NULL (user deleted)
  5. Validate: user is NULL → FALSE
  6. Call session_destroy()
  7. Clear $_SESSION
  8. Generate CSRF token: csrf_token() (new session)
  9. Render login form

RESPONSE:
  Status: 200 OK
  Content: Login form HTML
  
Chain: Single request, no redirects (stale session destroyed)
```

### Scenario 4: POST /login - Valid Credentials
```
REQUEST: POST /login
        Body: email=owner@store.com&password=owner123&csrf_token=...

HANDLER: AuthController::login() [POST]

Logic:
  1. Check session_status() → active
  2. Check isPost() → TRUE (POST request)
  3. Call csrf_verify()
  4. Verify: submitted token matches $_SESSION['csrf_token'] → TRUE
  5. Trim and validate email/password → both not empty
  6. Fetch user: $userModel->findByEmail('owner@store.com')
  7. Validate: password_verify() → TRUE
  8. Validate: is_active = 1 → TRUE
  9. Set $_SESSION['user_id'] = 1
  10. Set $_SESSION['user_name'] = 'Store Owner'
  11. Set $_SESSION['role'] = 'owner'
  12. Call session_regenerate_id(true)
  13. Generate new CSRF token
  14. Call redirect('/dashboard')

RESPONSE:
  Status: 302 Found
  Location: http://localhost/ENDTERM-PROJECT-SAD/public/dashboard

Followed by:

REQUEST: GET /dashboard
HANDLER: HomeController::dashboard() [GET]

Logic:
  1. Call requireRole(['store_personnel', 'manager', 'owner'])
  2. Check empty($_SESSION['user_id']) → FALSE
  3. Fetch role from $_SESSION → 'owner'
  4. Check in allowed roles → TRUE (owner is in list)
  5. Render dashboard

RESPONSE:
  Status: 200 OK
  Content: Dashboard HTML

Chain: 1 POST request + 1 redirect (302) + 1 final GET = 3 HTTP requests
```

### Scenario 5: POST /login - Invalid Credentials
```
REQUEST: POST /login
        Body: email=owner@store.com&password=wrongpassword&csrf_token=...

HANDLER: AuthController::login() [POST]

Logic:
  1. Check session_status() → active
  2. Check isPost() → TRUE (POST request)
  3. Call csrf_verify() → token matches, OK
  4. Trim and validate email/password → both not empty
  5. Fetch user: $userModel->findByEmail('owner@store.com') → returns user row
  6. Validate: password_verify('wrongpassword', hash) → FALSE
  7. Set error = 'Invalid email or password.'
  8. Render login form with error

RESPONSE:
  Status: 200 OK
  Content: Login form with error message

Chain: Single request (POST), no redirects
```

---

## 🚪 Route: `/dashboard` (Protected Page)

### Scenario 1: GET /dashboard - User NOT Logged In
```
REQUEST: GET /dashboard
HANDLER: HomeController::dashboard() [GET]

Logic:
  1. Call requireRole(['store_personnel', 'manager', 'owner'])
  2. Check session_status() → not active
  3. session_start()
  4. Check empty($_SESSION['user_id']) → TRUE (not logged in)
  5. Call redirect('/login')

RESPONSE:
  Status: 302 Found
  Location: http://localhost/ENDTERM-PROJECT-SAD/public/login

Followed by:

REQUEST: GET /login
HANDLER: AuthController::login() [GET]

Logic:
  1. Check session_status() → active
  2. Check isPost() → FALSE (GET request)
  3. Check empty($_SESSION['user_id']) → TRUE (still not logged in)
  4. Generate CSRF token
  5. Render login form

RESPONSE:
  Status: 200 OK
  Content: Login form HTML

Chain: 1 redirect (302) + 1 final request = 2 HTTP requests
✓ Single redirect, no loop
```

### Scenario 2: GET /dashboard - User IS Logged In (Valid)
```
REQUEST: GET /dashboard
HANDLER: HomeController::dashboard() [GET]

Logic:
  1. Call requireRole(['store_personnel', 'manager', 'owner'])
  2. Check session_status() → active
  3. Check empty($_SESSION['user_id']) → FALSE
  4. Fetch role from $_SESSION → 'owner'
  5. Check if 'owner' in allowed roles → TRUE
  6. Continue to dashboard rendering
  7. Fetch userName from $_SESSION
  8. Render dashboard

RESPONSE:
  Status: 200 OK
  Content: Dashboard HTML

Chain: Single request, no redirects
```

### Scenario 3: GET /dashboard - Insufficient Role
```
REQUEST: GET /dashboard
HANDLER: HomeController::dashboard() [GET]

Logic:
  1. Call requireRole(['store_personnel', 'manager', 'owner'])
  2. Check session_status() → active
  3. Check empty($_SESSION['user_id']) → FALSE
  4. Fetch role from $_SESSION → 'admin' (hypothetical, not in allowed list)
  5. Check if 'admin' in allowed roles → FALSE
  6. Call http_response_code(403)
  7. Render errors/403 view

RESPONSE:
  Status: 403 Forbidden
  Content: 403 error page

Chain: Single request, no redirects (403 is not a redirect)
```

---

## 🚪 Route: `/logout` (Session Termination)

### Scenario: GET /logout
```
REQUEST: GET /logout
HANDLER: AuthController::logout() [GET]

Logic:
  1. Check session_status() → active (or not active)
  2. If not active: session_start()
  3. If active: continue
  4. Clear $_SESSION = []
  5. Get session cookie params
  6. Call setcookie() to delete PHPSESSID cookie:
     - name: session_name() (usually 'PHPSESSID')
     - value: '' (empty)
     - expires: time() - 42000 (past date)
     - path: session cookie path
     - domain: session cookie domain
     - secure: session cookie secure flag
     - httponly: session cookie httponly flag
  7. Call session_destroy()
  8. Call redirect('/login')

RESPONSE:
  Status: 302 Found
  Location: http://localhost/ENDTERM-PROJECT-SAD/public/login
  Set-Cookie: PHPSESSID=; expires=... (deleted)

Followed by:

REQUEST: GET /login
        (No session cookie - will start new session)

HANDLER: AuthController::login() [GET]

Logic:
  1. Check session_status() → not active (session destroyed)
  2. session_start() (creates new session)
  3. Check isPost() → FALSE (GET request)
  4. Check empty($_SESSION['user_id']) → TRUE (new empty session)
  5. Generate CSRF token
  6. Render login form

RESPONSE:
  Status: 200 OK
  Content: Login form HTML

Chain: 1 redirect (302) + 1 final request = 2 HTTP requests
✓ Clean logout, session completely cleared
```

---

## 🔀 Redirect Guard Check

### Self-Redirect Prevention
```
In Controller::redirect($path):

BEFORE redirecting:
  1. Parse current REQUEST_URI
  2. Strip SCRIPT_NAME directory prefix
  3. Normalize path (trim slashes)
  4. Compare: if currentPath === redirectPath
  5. If equal:
       - Set Status 500
       - Die with error message: "Attempted redirect to same path"
     If not equal:
       - Continue with normal redirect

Example:
  Current URL: /public/dashboard
  Redirect to: /dashboard
  Normalized: /dashboard === /dashboard
  Result: ERROR 500 (self-redirect detected)
  
Prevents silent infinite loops by failing loudly.
```

---

## 📊 Summary Table

| Route | Logged In | Valid | Requests | Redirects | Final Status |
|-------|-----------|-------|----------|-----------|--------------|
| / | No | - | 1 | 0 | 200 Landing |
| / | Yes | ✓ | 2 | 1 | 200 Dashboard |
| / | Yes | ✗ | 1 | 0 | 200 Landing |
| /login GET | No | - | 1 | 0 | 200 Form |
| /login GET | Yes | ✓ | 2 | 1 | 200 Dashboard |
| /login GET | Yes | ✗ | 1 | 0 | 200 Form |
| /login POST | - | ✓ | 3 | 1 | 200 Dashboard |
| /login POST | - | ✗ | 1 | 0 | 200 Form + Error |
| /dashboard | No | - | 2 | 1 | 200 Form |
| /dashboard | Yes | ✓ | 1 | 0 | 200 Dashboard |
| /dashboard | Yes | ✗ | 1 | 0 | 403 Error |
| /logout | - | - | 2 | 1 | 200 Form |

---

## ✅ Safety Properties

1. **No Self-Redirects:** redirect() method guards against loops
2. **No Stale Sessions:** User validity checked before redirecting
3. **Single Redirects:** Each path only redirects once maximum
4. **Clean Logout:** Session and cookie both destroyed
5. **Session Consistency:** $_SESSION['user_id'] and DB stay in sync

---

**Status:** ✅ All redirect chains validated
**Max Redirects Per Flow:** 1 (design prevents multiple redirects)
**Loops Possible:** 0 (all scenarios traced, no loops found)
