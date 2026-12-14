/**
 * Manggoes Interactive Behavior
 * Scoped to .mg namespace, zero dependencies, resilient to partial rendering & double initialization
 * Aligned with FreshSeal Editorial Orchard specification & MANGGOES Brand Guidelines
 */
(function () {
  'use strict';

  if (window.__mgInitialized) {
    return;
  }
  window.__mgInitialized = true;

  function initManggoes() {
    var mgRoots = document.querySelectorAll('.mg');
    if (!mgRoots.length) {
      return;
    }

    function query(selector) {
      return document.querySelector('.mg ' + selector) || document.querySelector('.mg' + selector);
    }

    function queryAll(selector) {
      return document.querySelectorAll('.mg ' + selector + ', .mg' + selector);
    }

    // 1. Mobile Navigation Drawer
    var drawer = query('.mg-drawer');
    var drawerClose = query('.mg-drawer-close');
    var drawerLinks = queryAll('.mg-drawer__link, .mg-drawer .mg-btn, .mg-drawer .mg-btn-pill');
    var hamburgers = queryAll('#mg-drawer-open, #mg-sticky-drawer-open, .mg-hamburger');

    function openDrawer() {
      if (!drawer) return;
      drawer.classList.add('is-open');
      drawer.setAttribute('aria-hidden', 'false');
      hamburgers.forEach(function (btn) {
        btn.setAttribute('aria-expanded', 'true');
      });
      document.body.style.overflow = 'hidden';
      if (drawerClose) {
        drawerClose.focus();
      }
    }

    function closeDrawer(restoreFocus) {
      if (!drawer) return;
      drawer.classList.remove('is-open');
      drawer.setAttribute('aria-hidden', 'true');
      hamburgers.forEach(function (btn) {
        btn.setAttribute('aria-expanded', 'false');
      });
      document.body.style.overflow = '';
      if (restoreFocus && window.innerWidth < 1024 && hamburgers.length) {
        hamburgers[0].focus();
      }
    }

    hamburgers.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var isOpen = drawer && drawer.classList.contains('is-open');
        if (isOpen) {
          closeDrawer(true);
        } else {
          openDrawer();
        }
      });
    });

    if (drawerClose) {
      drawerClose.addEventListener('click', function () {
        closeDrawer(true);
      });
    }

    if (drawer) {
      drawer.addEventListener('click', function (e) {
        if (e.target === drawer) {
          closeDrawer(true);
        }
      });
    }

    drawerLinks.forEach(function (link) {
      link.addEventListener('click', function () {
        closeDrawer(false);
      });
    });

    window.addEventListener('resize', function () {
      if (window.innerWidth >= 1024 && drawer && drawer.classList.contains('is-open')) {
        closeDrawer(false);
      }
    });

    // 2. FAQ Accordion Interaction
    var accordionItems = queryAll('.mg-accordion__item');
    accordionItems.forEach(function (item) {
      var trigger = item.querySelector('.mg-accordion__trigger');
      if (!trigger) return;

      trigger.addEventListener('click', function () {
        var isOpen = item.classList.contains('is-open');

        accordionItems.forEach(function (other) {
          if (other !== item && other.classList.contains('is-open')) {
            other.classList.remove('is-open');
            var otherTrigger = other.querySelector('.mg-accordion__trigger');
            if (otherTrigger) {
              otherTrigger.setAttribute('aria-expanded', 'false');
            }
          }
        });

        if (isOpen) {
          item.classList.remove('is-open');
          trigger.setAttribute('aria-expanded', 'false');
        } else {
          item.classList.add('is-open');
          trigger.setAttribute('aria-expanded', 'true');
        }
      });
    });

    // 3. Hero 4-Photo Interactive Swipe/Drag Carousel & Dash Pagination
    var carousel = document.getElementById('mg-hero-carousel');
    var viewport = document.getElementById('mg-hero-carousel-viewport');
    var track = document.getElementById('mg-hero-carousel-track');
    var prevBtn = document.getElementById('mg-hero-slide-prev');
    var nextBtn = document.getElementById('mg-hero-slide-next');
    var heroDashes = queryAll('.mg-pager__dash');
    var totalSlides = track ? track.children.length : 0;
    var currentSlideIdx = 0;
    var slideInterval = null;

    function goToSlide(idx) {
      if (!track || totalSlides < 1) return;
      if (idx < 0) idx = totalSlides - 1;
      if (idx >= totalSlides) idx = 0;
      currentSlideIdx = idx;
      track.style.transform = 'translate3d(' + (-currentSlideIdx * 100) + '%, 0, 0)';

      heroDashes.forEach(function (dash, i) {
        if (i === currentSlideIdx) {
          dash.classList.add('is-active');
        } else {
          dash.classList.remove('is-active');
        }
      });
    }

    function startAutoSlide() {
      if (slideInterval) clearInterval(slideInterval);
      if (totalSlides < 2) return;
      slideInterval = setInterval(function () {
        goToSlide(currentSlideIdx + 1);
      }, 4800);
    }

    function stopAutoSlide() {
      if (slideInterval) {
        clearInterval(slideInterval);
        slideInterval = null;
      }
    }

    if (prevBtn) {
      prevBtn.addEventListener('click', function () {
        goToSlide(currentSlideIdx - 1);
      });
    }

    if (nextBtn) {
      nextBtn.addEventListener('click', function () {
        goToSlide(currentSlideIdx + 1);
      });
    }

    heroDashes.forEach(function (dash, i) {
      dash.addEventListener('click', function () {
        goToSlide(i);
      });
    });

    if (carousel) {
      carousel.addEventListener('mouseenter', stopAutoSlide);
      carousel.addEventListener('mouseleave', startAutoSlide);
      carousel.addEventListener('focusin', stopAutoSlide);
      carousel.addEventListener('focusout', startAutoSlide);
    }

    // Touch Swipe & Desktop Pointer Drag Support
    if (viewport && track && totalSlides > 1) {
      var isDragging = false;
      var startX = 0;
      var deltaX = 0;
      var activePointerId = null;

      function onDragStart(clientX) {
        isDragging = true;
        startX = clientX;
        deltaX = 0;
        viewport.classList.add('is-dragging');
        stopAutoSlide();
      }

      function onDragMove(clientX) {
        if (!isDragging) return;
        deltaX = clientX - startX;
        var width = viewport.offsetWidth || 1;
        var percentOffset = (deltaX / width) * 100;
        track.style.transform = 'translate3d(' + (-currentSlideIdx * 100 + percentOffset) + '%, 0, 0)';
      }

      function onDragEnd() {
        if (!isDragging) return;
        isDragging = false;
        viewport.classList.remove('is-dragging');
        var threshold = Math.min(60, (viewport.offsetWidth || 300) * 0.16);
        if (deltaX <= -threshold) {
          goToSlide(currentSlideIdx + 1);
        } else if (deltaX >= threshold) {
          goToSlide(currentSlideIdx - 1);
        } else {
          goToSlide(currentSlideIdx);
        }
        startAutoSlide();
      }

      viewport.addEventListener('pointerdown', function (e) {
        if (e.target.closest('button')) return;
        activePointerId = e.pointerId;
        if (viewport.setPointerCapture) {
          try { viewport.setPointerCapture(activePointerId); } catch (err) {}
        }
        onDragStart(e.clientX);
      });

      viewport.addEventListener('pointermove', function (e) {
        if (!isDragging || (activePointerId !== null && e.pointerId !== activePointerId)) return;
        onDragMove(e.clientX);
      });

      viewport.addEventListener('pointerup', function (e) {
        if (!isDragging) return;
        if (viewport.releasePointerCapture && activePointerId !== null) {
          try { viewport.releasePointerCapture(activePointerId); } catch (err) {}
        }
        activePointerId = null;
        onDragEnd();
      });

      viewport.addEventListener('pointercancel', function () {
        activePointerId = null;
        onDragEnd();
      });
    }

    startAutoSlide();

    // 4. Sticky Compact Bar & FAB Visibility (IntersectionObserver)
    var heroFrame = query('.mg-frame') || query('.mg-hero-wrap');
    var stickyBar = document.getElementById('mg-sticky-bar');
    var fab = query('.mg-floating-wa');

    if ('IntersectionObserver' in window && heroFrame) {
      var heroObserver = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          var isHeroVisible = entry.isIntersecting;
          if (!isHeroVisible) {
            if (stickyBar) {
              stickyBar.classList.add('is-visible');
              stickyBar.setAttribute('aria-hidden', 'false');
            }
            if (fab) {
              fab.style.display = 'inline-flex';
              fab.style.opacity = '1';
              fab.style.pointerEvents = 'auto';
            }
          } else {
            if (stickyBar) {
              stickyBar.classList.remove('is-visible');
              stickyBar.setAttribute('aria-hidden', 'true');
            }
            if (fab) {
              fab.style.opacity = '0';
              fab.style.pointerEvents = 'none';
            }
          }
        });
      }, { threshold: 0.1 });

      heroObserver.observe(heroFrame);
    }

    // 5. Active Link Spy (IntersectionObserver)
    var spySections = [
      { id: 'atas', links: queryAll('a[href="#atas"]') },
      { id: 'harga', links: queryAll('a[href="#harga"]') },
      { id: 'cerita', links: queryAll('a[href="#cerita"]') },
      { id: 'faq', links: queryAll('a[href="#faq"]') }
    ];

    if ('IntersectionObserver' in window) {
      var navObserver = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            var targetId = entry.target.id;
            spySections.forEach(function (s) {
              if (s.id === targetId) {
                s.links.forEach(function (l) { l.classList.add('is-active'); });
              } else {
                s.links.forEach(function (l) { l.classList.remove('is-active'); });
              }
            });
          }
        });
      }, { rootMargin: '-20% 0px -60% 0px' });

      spySections.forEach(function (s) {
        var el = document.getElementById(s.id);
        if (el) navObserver.observe(el);
      });
    }

    // 6. Smooth Scrolling for Anchor Links
    var allAnchorLinks = queryAll('a[href^="#"]');
    allAnchorLinks.forEach(function (anchor) {
      anchor.addEventListener('click', function (e) {
        var targetId = this.getAttribute('href');
        if (!targetId || targetId === '#' || targetId.length < 2) return;

        var targetEl = document.querySelector(targetId);
        if (targetEl) {
          e.preventDefault();
          var offset = 80;
          var bodyRect = document.body.getBoundingClientRect().top;
          var elementRect = targetEl.getBoundingClientRect().top;
          var elementPosition = elementRect - bodyRect;
          var offsetPosition = elementPosition - offset;

          window.scrollTo({
            top: offsetPosition,
            behavior: 'smooth'
          });

          if (history.pushState) {
            history.pushState(null, null, targetId);
          }
        }
      });
    });

    // 7. Global Escape Key Listener for Overlays
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' || e.key === 'Esc') {
        if (drawer && drawer.classList.contains('is-open')) {
          closeDrawer(true);
        }
      }
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initManggoes);
  } else {
    initManggoes();
  }
})();
