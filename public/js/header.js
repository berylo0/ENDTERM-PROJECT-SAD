/**
 * Header Navigation Indicator
 * 
 * Positions a sliding pill indicator on the active nav link.
 * - Initial placement happens without animation
 * - Subsequent updates animate with 300ms transition
 * - Hover/focus moves indicator to that link; mouseleave/focusout returns to active
 */

document.addEventListener('DOMContentLoaded', function() {
  const track = document.querySelector('.header-nav-track');
  const indicator = document.querySelector('.header-nav-indicator');
  const navLinks = document.querySelectorAll('.header-nav-link');

  if (!track || !indicator || navLinks.length === 0) return;

  /**
   * Position the indicator on a given element
   * @param {HTMLElement} targetLink - The link to position on
   * @param {boolean} animate - Whether to animate (default: false for first placement)
   */
  function positionIndicator(targetLink, animate = false) {
    if (!targetLink) {
      // No active link, fade out
      indicator.style.opacity = '0';
      return;
    }

    const offsetLeft = targetLink.offsetLeft;
    const offsetWidth = targetLink.offsetWidth;

    // Remove transition temporarily if not animating
    if (!animate) {
      indicator.style.transition = 'none';
    } else {
      indicator.style.transition = 'all 300ms cubic-bezier(0.4, 0, 0.2, 1)';
    }

    // Set position and size
    indicator.style.left = offsetLeft + 'px';
    indicator.style.width = offsetWidth + 'px';
    indicator.style.opacity = '1';

    // Re-enable transition after first placement
    if (!animate) {
      requestAnimationFrame(() => {
        indicator.style.transition = 'all 300ms cubic-bezier(0.4, 0, 0.2, 1)';
      });
    }
  }

  /**
   * Position on the active link (with [aria-current="page"])
   */
  function positionOnActive() {
    const activeLink = document.querySelector('.header-nav-link[aria-current="page"]');
    positionIndicator(activeLink, true);
  }

  /**
   * Reposition on resize (debounced)
   */
  let resizeTimeout;
  window.addEventListener('resize', function() {
    clearTimeout(resizeTimeout);
    resizeTimeout = setTimeout(positionOnActive, 100);
  });

  /**
   * Initial placement without animation
   */
  const activeLink = document.querySelector('.header-nav-link[aria-current="page"]');
  positionIndicator(activeLink, false);

  /**
   * Hover / Focus: move to that link
   * Mouseleave / Focusout: return to active
   */
  navLinks.forEach(link => {
    link.addEventListener('mouseenter', function() {
      positionIndicator(this, true);
    });

    link.addEventListener('focus', function() {
      positionIndicator(this, true);
    });

    link.addEventListener('mouseleave', function() {
      positionOnActive();
    });

    link.addEventListener('blur', function() {
      // Small delay to avoid jank if tabbing between nav items
      setTimeout(positionOnActive, 50);
    });
  });

  /**
   * Reposition when fonts are ready (web fonts loaded)
   */
  if (document.fonts && document.fonts.ready) {
    document.fonts.ready.then(() => {
      positionOnActive();
    });
  }

  /**
   * Reposition on window load (in case of late image loads, etc.)
   */
  window.addEventListener('load', positionOnActive);
});
