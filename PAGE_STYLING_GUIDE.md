# Page Styling Guide

## 🎨 Color Scheme
All pages use the professional Black, White & Yellow theme:

```
Primary Yellow:   #FFD700 ⭐ (Headlines, Accents, Buttons)
Pure Black:       #000000 ⬛ (Backgrounds)
Pure White:       #ffffff ⚪ (Text, Cards)
Dark Gray:        #333333 (Borders)
Warning Orange:   #FFA500 (Warnings)
Error Red:        #FF4444 (Errors)
```

---

## 📄 Page 1: Login Page (`/login`)

### URL: `http://localhost/login`

### Design Layout:
```
┌─────────────────────────────────────────┐
│          Full Screen Background         │
│      (Black with gold subtle pattern)   │
│                                         │
│         ┌──────────────────────┐        │
│         │   🏍️  (120px logo)   │        │
│         ├──────────────────────┤        │
│         │  MOTORCYCLE PARTS    │        │
│         │   POS SYSTEM         │        │
│         ├──────────────────────┤        │
│         │  Motorcycle Parts    │        │
│         │      Store           │        │
│         ├──────────────────────┤        │
│         │                      │        │
│         │  Email Input Field   │        │
│         │                      │        │
│         │  Password Field      │        │
│         │                      │        │
│         │  [LOGIN BUTTON]      │        │
│         │                      │        │
│         │  ← Back to Home      │        │
│         └──────────────────────┘        │
│            (3px Gold Border)            │
│                                         │
└─────────────────────────────────────────┘
```

### Features:
- Centered card with 3px gold border
- Pulsing animated logo
- Beautiful gradient background
- Form validation styling
- Error messages with shake animation
- Hover effects on button
- Fully responsive (mobile-friendly)

### CSS Classes Used:
```css
.login-container          /* Full screen wrapper */
.login-card              /* Centered card */
.login-logo              /* Pulsing animation */
.login-title             /* Yellow text */
.login-form              /* Form styling */
.form-control            /* Input fields */
.login-btn               /* Submit button */
.alert                   /* Error messages */
```

---

## 🏠 Page 2: Landing Page (`/`)

### URL: `http://localhost/`

### Design Layout:
```
┌──────────────────────────────────────────────────────┐
│                   HERO SECTION                       │
│  ┌────────────────────────────────────────────────┐  │
│  │                                                │  │
│  │              🏍️ (120px pulsing)              │  │
│  │                                                │  │
│  │   MOTORCYCLE PARTS POS SYSTEM                 │  │
│  │   Professional Point of Sale &                │  │
│  │   Inventory Management                        │  │
│  │                                                │  │
│  │        [LOGIN TO DASHBOARD] ⭐               │  │
│  │                                                │  │
│  └────────────────────────────────────────────────┘  │
│                                                       │
├──────────────────────────────────────────────────────┤
│          SYSTEM FEATURES SECTION (6 cards)          │
│                                                       │
│  ┌──────┐  ┌──────┐  ┌──────┐                       │
│  │ 📦   │  │ 💰   │  │ 📊   │                       │
│  │Invnt.│  │Sales │  │Report│                       │
│  └──────┘  └──────┘  └──────┘                       │
│                                                       │
│  ┌──────┐  ┌──────┐  ┌──────┐                       │
│  │ 👥   │  │ 🔔   │  │ 🎨   │                       │
│  │ Users│  │Alerts│  │Design│                       │
│  └──────┘  └──────┘  └──────┘                       │
├──────────────────────────────────────────────────────┤
│      PRODUCT CATEGORIES SECTION (9 badges)          │
│                                                       │
│  🛢️ Engine Oil | ❄️ Engine Coolant | ⚙️ Gear Oil  │
│  🔧 Accessories | 🏍️ Tires | ⭕ Rims             │
│  ⛓️ Chains | ⚙️ Sprockets | 🔨 Maintenance      │
│                                                       │
├──────────────────────────────────────────────────────┤
│           CALL-TO-ACTION SECTION                    │
│                                                       │
│      Ready to Get Started?                          │
│      Login to access your dashboard                 │
│                                                       │
│            [LOGIN NOW →] ⭐                        │
│                                                       │
└──────────────────────────────────────────────────────┘
```

### Features:
- Full-screen hero with animated elements
- Professional headline and subheading
- 6-card feature showcase with hover effects
- 9 product category badges
- Call-to-action section
- Smooth fade-in animations
- Fully responsive (mobile-first)

### CSS Classes Used:
```css
.landing-hero          /* Full height hero */
.hero-content          /* Center content */
.hero-logo             /* Pulsing emoji */
.hero-title            /* Main heading */
.hero-subtitle         /* Supporting text */
.hero-buttons          /* Button group */
.hero-btn              /* Primary button */
.features-section      /* Feature cards area */
.features-grid         /* 3-column grid */
.feature-card          /* Individual card */
.categories-section    /* Categories area */
.categories-grid       /* Category badges */
.category-badge        /* Single category */
.cta-section           /* Call-to-action */
.cta-btn               /* CTA button */
```

---

## 📊 Page 3: Dashboard (`/dashboard`)

### URL: `http://localhost/dashboard` (requires login)

### Design Layout:
```
┌──────────────────────────────────────────────────────┐
│          NAVBAR (Black with gold border)             │
│  🏍️ APP NAME  | Sales | Inventory | Products       │
│         Username  [Manager] [Logout]                 │
├──────────────────────────────────────────────────────┤
│                                                       │
│  ┌────────────────────────────────────────────────┐  │
│  │  Welcome Back, John Smith! 👋                  │  │
│  │  Role: Store Personnel                         │  │
│  └────────────────────────────────────────────────┘  │
│                                                       │
│            STATISTICS SECTION (4 cards)             │
│                                                       │
│  ┌────────────┐  ┌────────────┐                     │
│  │ 📦 25      │  │ ⚠️ 3       │                     │
│  │ Products   │  │ Low Stock  │                     │
│  └────────────┘  └────────────┘                     │
│                                                       │
│  ┌────────────┐  ┌────────────┐                     │
│  │ 🛢️ 9       │  │ ✅ Active  │                     │
│  │ Categories │  │ System     │                     │
│  └────────────┘  └────────────┘                     │
│                                                       │
├──────────────────────────────────────────────────────┤
│        QUICK ACTIONS SECTION (5 cards)              │
│                                                       │
│  Quick Actions                                       │
│                                                       │
│  ┌──────────────┐  ┌──────────────┐                 │
│  │ 📦 Manage    │  │ 💰 Point of  │                 │
│  │   Inventory  │  │   Sale       │                 │
│  │ View stock   │  │ Process      │                 │
│  │ →            │  │ →            │                 │
│  └──────────────┘  └──────────────┘                 │
│                                                       │
│  ┌──────────────┐  ┌──────────────┐                 │
│  │ 🛢️ Engine    │  │ 🏍️ Tires    │                 │
│  │   Oils       │  │              │                 │
│  │ Browse oils  │  │ Browse tires │                 │
│  │ →            │  │ →            │                 │
│  └──────────────┘  └──────────────┘                 │
│                                                       │
│  ┌──────────────┐                                    │
│  │ 👥 User      │                                    │
│  │   Management │  (Owner only)                      │
│  │ Manage users │                                    │
│  │ →            │                                    │
│  └──────────────┘                                    │
│                                                       │
├──────────────────────────────────────────────────────┤
│        RECENT UPDATES SECTION (3 items)             │
│                                                       │
│  Recent Updates                                      │
│                                                       │
│  ✅ Inventory System Activated                      │
│     25 motorcycle parts loaded and ready            │
│     Just now                                        │
│                                                      │
│  📊 Categories Configured                          │
│     9 product categories available                  │
│     Just now                                        │
│                                                      │
│  ⚠️  Low Stock Alert                                │
│     Some items need restocking                      │
│     Today                                           │
│                                                      │
└──────────────────────────────────────────────────────┘
```

### Features:
- Welcome header with user and role info
- 4 statistics cards with icons
- 5 quick action cards (role-dependent)
- Recent updates list
- All cards have hover effects
- Smooth animations
- Fully responsive

### CSS Classes Used:
```css
.dashboard-container       /* Main wrapper */
.dashboard-header          /* Welcome section */
.dashboard-title           /* Main heading */
.dashboard-stats           /* Stats grid */
.stat-card                 /* Individual stat */
.dashboard-actions         /* Actions section */
.action-grid               /* Action cards grid */
.action-card               /* Individual action */
.dashboard-recent          /* Recent items */
.recent-list               /* Items list */
.recent-item               /* Individual item */
```

---

## 🎯 Responsive Breakpoints

### Mobile (max-width: 480px)
```
- Single column layouts
- Smaller fonts and spacing
- Stacked buttons
- Full-width cards
- Simplified navigation
```

### Tablet (max-width: 768px)
```
- 2-column grids
- Adjusted font sizes
- Touch-friendly spacing
- Stacked action cards
- Horizontal scrolling categories
```

### Desktop (1024px+)
```
- Multi-column grids
- Full interactive effects
- Optimized spacing
- Side-by-side layouts
- All effects enabled
```

---

## ✨ Interactive Effects

All pages feature:

### Hover Effects
- Buttons scale and change color
- Cards lift up with shadow
- Text color transitions
- Border animations

### Animations
- Pulsing logo on login/landing
- Fade-in entrance animations
- Smooth color transitions (0.3s)
- Ripple effects on buttons

### Responsive
- Adapts to any screen size
- Touch-friendly on mobile
- Optimized spacing
- Readable typography

---

## 🔄 Navigation Flow

```
Landing Page (/)
    ↓
    └─→ [LOGIN BUTTON] → Login Page (/login)
                            ↓
                        [SUBMIT] 
                            ↓
                        Dashboard (/dashboard)
                            ↓
                    ┌───────┼───────┐
                    ↓       ↓       ↓
              Inventory  Sales    Products
              (Manager+) (All)    (Manager+)
```

---

## 📱 Mobile Experience

All pages are fully optimized for:
- Smartphones (320px - 480px)
- Tablets (481px - 768px)
- Laptops (769px - 1024px)
- Desktops (1025px+)

Touch-friendly with:
- Large tap targets
- Adequate spacing
- Clear readability
- Fast load times

---

## 🎨 Customization

To change colors, edit the CSS variables in `/public/css/app.css`:

```css
:root {
    --primary-color: #FFD700;        /* Yellow */
    --text-dark: #000000;             /* Black */
    --text-white: #ffffff;            /* White */
    --danger-color: #FF4444;          /* Red */
    /* ... more variables ... */
}
```

All colors will update automatically across all pages!
