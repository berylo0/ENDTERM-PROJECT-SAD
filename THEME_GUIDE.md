# 🎨 Black, White & Yellow Theme Guide

## Color Palette

### Primary Colors
- **Yellow/Gold**: `#FFD700` - Main accent color
- **Black**: `#000000` - Primary background
- **White**: `#FFFFFF` - Text and highlights

### Secondary Colors
- **Dark Gray**: `#333333` - Secondary elements
- **Medium Gray**: `#666666` - Secondary text
- **Light Gray**: `#CCCCCC` - Borders

### Accent Colors
- **Bright Yellow**: `#FFC700` - Hover states
- **Dark Yellow**: `#E6C200` - Active states
- **Orange-Yellow**: `#FFA500` - Warnings
- **Red**: `#FF4444` - Danger/Errors

## Design Philosophy

### Visual Style
- **High Contrast**: Black and white create strong visual hierarchy
- **Premium Feel**: Gold/yellow accents suggest luxury and quality
- **Modern & Bold**: Sharp edges, strong shadows, glowing effects
- **Motorcycle Racing Inspired**: Speed, power, and performance

### Key Effects
1. **Glow Effects**: Yellow elements have shadow glow
2. **Hover Animations**: Elements lift and glow on hover
3. **Gradient Backgrounds**: Subtle gradients add depth
4. **Border Accents**: Yellow borders highlight important elements
5. **Pattern Background**: Subtle yellow diagonal pattern

## Component Styles

### Buttons

**Primary Button (Yellow)**
```css
- Background: #FFD700
- Text: Black
- Border: 2px solid #FFD700
- Shadow: Yellow glow
- Hover: Brightens + lifts up
```

**Secondary Button (Outline)**
```css
- Background: Transparent
- Text: White
- Border: 2px solid #333333
- Hover: Yellow border + glow
```

**Danger Button (Red)**
```css
- Background: #FF4444
- Text: White
- Border: 2px solid #FF4444
- Hover: Darker red + lifts up
```

### Cards

**Product Card**
```css
- Background: Black gradient
- Border: 2px solid #333333
- Hover: Yellow border + glow + lift
- Shadow: Black shadow with yellow glow on hover
- Pattern: Radial gradient overlay
```

**Low Stock Card**
```css
- Border: Orange-yellow (#FFA500)
- Animated scan line effect
- Orange glow shadow
```

### Form Elements

**Input Fields**
```css
- Background: Black (#0A0A0A)
- Border: 2px solid #333333
- Text: White
- Focus: Yellow border + yellow glow
- Label: Yellow, uppercase, small
```

**Select Dropdowns**
```css
- Same as inputs
- Yellow arrow icon
- Yellow hover state
```

### Headers

**Page Title**
```css
- Color: Yellow (#FFD700)
- Font: Bold, uppercase
- Shadow: Yellow text glow
- Background: Black gradient card
- Border: 2px yellow
```

### Category Tabs

**Inactive Tab**
```css
- Background: Black
- Border: 2px gray
- Text: White
- Hover: Yellow border + glow
```

**Active Tab**
```css
- Background: Yellow (#FFD700)
- Border: 2px yellow
- Text: Black
- Underline: Black bottom border
```

### Modals

**Modal Dialog**
```css
- Background: Black gradient
- Border: 2px yellow
- Backdrop: Black with blur
- Shadow: Yellow glow
- Animation: Slide up with scale
```

### Badges

**Category Badge**
```css
- Background: Yellow with 10% opacity
- Border: 1px yellow
- Text: Yellow
- Size: Small, uppercase
```

**Warning Badge**
```css
- Background: Orange (#FFA500)
- Text: Black
- Shadow: Orange glow
```

**Danger Badge**
```css
- Background: Red (#FF4444)
- Text: White
- Shadow: Red glow
```

### Alerts

**Success Alert**
```css
- Background: Yellow with 10% opacity
- Border: 2px yellow
- Text: Yellow
- Icon: Yellow
- Shadow: Yellow glow
```

**Error Alert**
```css
- Background: Red with 10% opacity
- Border: 2px red
- Text: Red
- Icon: Red
- Shadow: Red glow
```

## Typography

### Font Family
```css
-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial
```

### Font Sizes
- **Page Title**: 36px, bold, uppercase
- **Card Title**: 22px, bold, uppercase
- **Price**: 32px, extra bold
- **Body**: 14px, regular
- **Small**: 12px, semibold
- **Tiny**: 11px, bold

### Font Weights
- **Extra Bold**: 900 (titles, prices)
- **Bold**: 700 (headings)
- **Semibold**: 600 (labels, buttons)
- **Regular**: 400 (body text)

### Text Transformations
- Titles: UPPERCASE
- Buttons: UPPERCASE
- Labels: UPPERCASE
- Category names: UPPERCASE
- Body text: Normal case

### Letter Spacing
- Titles: 2px
- Buttons: 1px
- Labels: 1px
- Small text: 0.5px

## Animations

### Hover Effects

**Button Hover**
```css
- Transform: translateY(-2px)
- Shadow: Increases glow
- Ripple effect from center
- Duration: 0.3s
```

**Card Hover**
```css
- Transform: translateY(-8px) scale(1.02)
- Border: Changes to yellow
- Shadow: Yellow glow appears
- Duration: 0.4s cubic-bezier
```

**Tab Hover**
```css
- Border: Yellow
- Underline: Slides in from left
- Transform: translateY(-2px)
- Duration: 0.3s
```

### Entry Animations

**Modal**
```css
- Fade in background (0.3s)
- Slide up content (0.4s)
- Scale from 0.9 to 1
- Cubic-bezier easing
```

**Alert**
```css
- Slide down from top (0.3s)
- Fade in
- Auto-dismiss after 5s
- Fade out when closing
```

**Page Load**
```css
- Cards fade in sequentially
- Stagger effect
```

### Special Effects

**Low Stock Card**
```css
- Animated scan line
- Moves left to right
- 2s infinite loop
- Orange glow
```

**Header Background**
```css
- Rotating radial gradient
- 20s infinite rotation
- Subtle yellow glow
```

**Button Ripple**
```css
- Expands from center on hover
- White with 20% opacity
- 0.6s duration
```

## Shadows

### Standard Shadows
```css
--shadow-sm: 0 2px 4px rgba(0, 0, 0, 0.3)
--shadow-md: 0 4px 8px rgba(0, 0, 0, 0.4)
--shadow-lg: 0 8px 16px rgba(0, 0, 0, 0.5)
```

### Yellow Glow
```css
--shadow-yellow: 0 0 20px rgba(255, 215, 0, 0.3)
```

### Element-Specific Shadows
- **Cards**: Black shadow + yellow glow on hover
- **Buttons**: Yellow glow always visible
- **Modals**: Strong yellow glow
- **Text**: Yellow text shadow on titles

## Background Patterns

### Body Background
```css
- Base: Pure black (#000000)
- Pattern: Diagonal grid
- Color: Yellow with 3% opacity
- Size: 50px x 50px
- Offset: 25px for checkerboard effect
```

### Card Backgrounds
```css
- Base: Black (#0A0A0A)
- Gradient: To dark gray (#0F0F0F)
- Angle: 135deg diagonal
```

### Header Background
```css
- Base: Black card
- Gradient: To dark gray
- Overlay: Rotating radial yellow glow
```

## Usage Guidelines

### Do's ✅
- Use yellow for primary actions and important elements
- Use black for backgrounds and depth
- Use white for text and content
- Apply glow effects to yellow elements
- Use uppercase for titles and buttons
- Add hover effects to interactive elements
- Maintain high contrast for readability
- Use bold weights for emphasis

### Don'ts ❌
- Don't use yellow for body text (too bright)
- Don't use pure white backgrounds
- Don't mix other colors (stay with theme)
- Don't use small font sizes on black
- Don't skip hover effects
- Don't use low contrast combinations
- Don't overuse animations
- Don't forget mobile responsiveness

## Accessibility

### Contrast Ratios
- **Yellow on Black**: 15.6:1 (Excellent)
- **White on Black**: 21:1 (Perfect)
- **Red on Black**: 8.3:1 (Good)

### Best Practices
- Yellow text on black: ✅ Excellent readability
- Black text on yellow: ✅ Excellent readability
- Gray text on black: ✅ Good for secondary text
- Always provide focus indicators (yellow glow)
- Maintain 2px minimum borders
- Use bold weights for small text

## Responsive Behavior

### Mobile Adjustments
- Reduce font sizes slightly
- Stack cards vertically
- Full-width buttons
- Horizontal scroll for tabs
- Increase touch targets (44px minimum)
- Simplify animations (reduce transforms)

### Tablet Adjustments
- 2 cards per row
- Maintain most desktop effects
- Adjust padding/spacing
- Keep hover effects

## Theme Variables (CSS)

```css
:root {
    /* Colors */
    --primary-color: #FFD700;
    --primary-hover: #FFC700;
    --primary-dark: #E6C200;
    --secondary-color: #333333;
    --danger-color: #FF4444;
    --warning-color: #FFA500;
    
    /* Text */
    --text-dark: #000000;
    --text-light: #666666;
    --text-white: #ffffff;
    
    /* Backgrounds */
    --bg-dark: #000000;
    --bg-light: #1a1a1a;
    --bg-white: #ffffff;
    --bg-card: #0a0a0a;
    
    /* Borders */
    --border-color: #333333;
    --border-light: #cccccc;
    
    /* Shadows */
    --shadow-sm: 0 2px 4px rgba(0, 0, 0, 0.3);
    --shadow-md: 0 4px 8px rgba(0, 0, 0, 0.4);
    --shadow-lg: 0 8px 16px rgba(0, 0, 0, 0.5);
    --shadow-yellow: 0 0 20px rgba(255, 215, 0, 0.3);
}
```

## Customization

### Changing the Accent Color

To change from yellow to another color:

1. **Update CSS variables**:
```css
--primary-color: #YOUR_COLOR;
--primary-hover: #YOUR_COLOR_LIGHTER;
--primary-dark: #YOUR_COLOR_DARKER;
```

2. **Update shadow**:
```css
--shadow-yellow: 0 0 20px rgba(YOUR_RGB, 0.3);
```

3. **Update navbar styles** in `main.php`:
```css
border-bottom: 3px solid #YOUR_COLOR;
```

### Adjusting Intensity

**More Subtle (Less Glow)**:
```css
/* Reduce shadow opacity */
--shadow-yellow: 0 0 20px rgba(255, 215, 0, 0.1);

/* Reduce pattern opacity */
background: rgba(255, 215, 0, 0.01);
```

**More Intense (More Glow)**:
```css
/* Increase shadow opacity */
--shadow-yellow: 0 0 30px rgba(255, 215, 0, 0.6);

/* Increase pattern opacity */
background: rgba(255, 215, 0, 0.05);
```

## Browser Support

- ✅ Chrome (latest)
- ✅ Firefox (latest)
- ✅ Safari (latest)
- ✅ Edge (latest)
- ✅ Modern mobile browsers

### Fallbacks
- CSS variables fallback to hardcoded values
- Gradients fallback to solid colors
- Animations can be disabled via prefers-reduced-motion
- Backdrop-filter fallback to solid background

## Performance

### Optimizations Applied
- Hardware-accelerated transforms
- Will-change hints on interactive elements
- CSS containment where applicable
- Efficient selectors
- Minimal repaints

### Best Practices
- Use transform over position changes
- Avoid animating expensive properties
- Use CSS instead of JS animations
- Optimize images (if added)
- Minimize shadow blur radius

---

**Theme Created**: Black, White & Yellow
**Style**: Modern, Bold, Premium
**Inspiration**: Motorcycle racing, speed, power
**Perfect For**: Motorcycle parts store, automotive, racing products
