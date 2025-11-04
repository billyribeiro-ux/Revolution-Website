<!DOCTYPE html>
<html lang="en">
<head>
  {{-- Basic HTML Meta Tags - Required for proper document structure --}}
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
  {{-- Resource Hints for Performance - Preconnect to external CDNs for faster loading --}}
  <link rel="dns-prefetch" href="//unpkg.com">
  <link rel="dns-prefetch" href="//cdnjs.cloudflare.com">
  <link rel="dns-prefetch" href="//cdn.jsdelivr.net">
  <link rel="dns-prefetch" href="//fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  
  {{-- Theme Color for Mobile - Sets browser UI color on mobile devices --}}
  <meta name="theme-color" content="#0a1628">
  
  {{-- Include SEO Meta Tags - Provides title, description, Open Graph, Twitter Cards --}}
  @include('partials.seo')
  
  {{-- Critical CSS Only - Load main stylesheet first for faster rendering --}}
  @vite(['resources/css/app.css'])
</head>
<body class="text-white font-sans antialiased">

  {{-- Include Header Navigation - Main navigation bar with logo, menu, and mobile hamburger --}}
  @include('partials.header')

  {{-- Main Content Area - Where page-specific content is rendered --}}
  <main>
    @yield('content')
  </main>

  {{-- Include Connect Bar - Social media links and app store buttons above footer --}}
  @include('partials.connect-bar')

  {{-- Include Footer - Site footer with links, social media, and company information --}}
  @include('partials.footer')

  {{-- Non-Critical JavaScript Libraries - Load at bottom with defer for better performance --}}
  <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js" defer></script>
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js" defer></script>
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js" defer></script>
  
  {{-- Non-Critical CSS Libraries - Load after critical CSS for better performance --}}
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" media="print" onload="this.media='all'">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" media="print" onload="this.media='all'">
  
  {{-- Main JavaScript Bundle - Custom application JavaScript --}}
  @vite(['resources/js/app.js'])
  
  {{-- Enhanced JavaScript with Error Handling --}}
  <!-- Optimized image loading -->
  <script>
    // Lazy loading for images below the fold
    if ('IntersectionObserver' in window) {
      const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            const img = entry.target;
            if (img.dataset.src) {
              img.src = img.dataset.src;
              img.removeAttribute('data-src');
              observer.unobserve(img);
            }
          }
        });
      });

      // Observe all images with data-src attribute
      document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('img[data-src]').forEach(img => {
          imageObserver.observe(img);
        });
      });
    }
  </script>

  <script>
    // Global error handler for bulletproofing
    window.addEventListener('error', function(e) {
      console.error('Global error caught:', e.error);
      // Could send to error tracking service in production
    });

    // Page Visibility API for performance
    let isPageVisible = true;
    document.addEventListener('visibilitychange', function() {
      isPageVisible = !document.hidden;
      // Pause animations when page is hidden
      if (!isPageVisible) {
        window.dispatchEvent(new CustomEvent('pauseAnimations'));
      } else {
        window.dispatchEvent(new CustomEvent('resumeAnimations'));
      }
    });

    // Wait for DOM and all scripts to be ready
    document.addEventListener('DOMContentLoaded', function() {
      try {
        initializeApp();
      } catch (error) {
        console.error('App initialization failed:', error);
      }
    });

    function initializeApp() {
      // Initialize Lucide icons with error handling
      if (typeof lucide !== 'undefined') {
        lucide.createIcons();
      } else {
        console.warn('Lucide icons not loaded');
      }
      
      // Initialize AOS with error handling
      if (typeof AOS !== 'undefined') {
        AOS.init({
          duration: 800,
          easing: 'ease-in-out',
          once: true,
          offset: 100,
          disable: window.matchMedia('(prefers-reduced-motion: reduce)').matches
        });
      } else {
        console.warn('AOS not loaded');
      }
      
      // Premium Email Form Functionality
      function initializePremiumEmailForm() {
        const form = document.getElementById('premium-email-form');
        if (!form) return;

        const nameInput = form.querySelector('#name');
        const emailInput = form.querySelector('#email');
        const submitBtn = form.querySelector('.premium-submit-btn');
        const btnText = submitBtn.querySelector('.btn-text');
        const btnLoading = submitBtn.querySelector('.btn-loading');
        const successMessage = document.getElementById('success-message');
        const validationMessage = emailInput.parentElement.querySelector('.validation-message');

        // Real-time email validation
        emailInput.addEventListener('input', function() {
          const email = this.value.trim();
          const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
          
          if (email === '') {
            hideValidationMessage();
            return;
          }
          
          if (emailRegex.test(email)) {
            showValidationMessage('✓ Valid email address', 'success');
          } else {
            showValidationMessage('✗ Please enter a valid email address', 'error');
          }
        });

        // Form submission with loading state
        form.addEventListener('submit', async function(e) {
          e.preventDefault();
          
          const name = nameInput.value.trim();
          const email = emailInput.value.trim();
          
          if (!name || !email) {
            showValidationMessage('Please fill in all fields', 'error');
            return;
          }
          
          // Show loading state
          setLoadingState(true);
          
          try {
            // Simulate API call (replace with actual endpoint)
            const response = await fetch('/subscribe', {
              method: 'POST',
              headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
              },
              body: JSON.stringify({ name, email })
            });
            
            if (response.ok) {
              showSuccessMessage();
              form.reset();
              hideValidationMessage();
            } else {
              throw new Error('Subscription failed');
            }
          } catch (error) {
            console.error('Subscription error:', error);
            showValidationMessage('Subscription failed. Please try again.', 'error');
          } finally {
            setLoadingState(false);
          }
        });

        function setLoadingState(loading) {
          if (loading) {
            btnText.classList.add('hidden');
            btnLoading.classList.remove('hidden');
            submitBtn.disabled = true;
            submitBtn.classList.add('opacity-75', 'cursor-not-allowed');
          } else {
            btnText.classList.remove('hidden');
            btnLoading.classList.add('hidden');
            submitBtn.disabled = false;
            submitBtn.classList.remove('opacity-75', 'cursor-not-allowed');
          }
        }

        function showValidationMessage(message, type) {
          validationMessage.textContent = message;
          validationMessage.className = `validation-message show ${type}`;
        }

        function hideValidationMessage() {
          validationMessage.classList.remove('show', 'error', 'success');
        }

        function showSuccessMessage() {
          successMessage.classList.remove('hidden');
          setTimeout(() => {
            successMessage.classList.add('hidden');
          }, 5000);
        }

        // Add input focus effects
        [nameInput, emailInput].forEach(input => {
          input.addEventListener('focus', function() {
            this.parentElement.classList.add('focused');
          });
          
          input.addEventListener('blur', function() {
            this.parentElement.classList.remove('focused');
          });
        });

        // Add typing animation to stats
        animateStats();
        
        // Initialize Why Choose section animations
        initializeWhyChooseAnimations();
      }

      function animateStats() {
        const statNumbers = document.querySelectorAll('.stat-item div:first-child');
        statNumbers.forEach(stat => {
          const finalValue = stat.textContent;
          const isNumber = /^\d+/.test(finalValue);
          
          if (isNumber) {
            const number = parseInt(finalValue.replace(/\D/g, ''));
            animateNumber(stat, 0, number, 2000, finalValue);
          }
        });
      }

      function animateNumber(element, start, end, duration, originalText) {
        const startTime = performance.now();
        const suffix = originalText.replace(/\d/g, '');
        
        function updateNumber(currentTime) {
          const elapsed = currentTime - startTime;
          const progress = Math.min(elapsed / duration, 1);
          const current = Math.floor(start + (end - start) * progress);
          
          element.textContent = current + suffix;
          
          if (progress < 1) {
            requestAnimationFrame(updateNumber);
          }
        }
        
        requestAnimationFrame(updateNumber);
      }

      function initializeWhyChooseAnimations() {
        // Animated stats counters for Why Choose section
        const statCounters = document.querySelectorAll('.trust-bar .stat-number');
        
        const observerOptions = {
          threshold: 0.5,
          rootMargin: '0px 0px -100px 0px'
        };

        const statsObserver = new IntersectionObserver((entries) => {
          entries.forEach(entry => {
            if (entry.isIntersecting) {
              const counter = entry.target;
              const targetValue = parseFloat(counter.getAttribute('data-count'));
              const suffix = counter.textContent.replace(/[\d.,]/g, '');
              const isDecimal = targetValue % 1 !== 0;
              
              animateCounter(counter, 0, targetValue, 2000, suffix, isDecimal);
              statsObserver.unobserve(counter);
            }
          });
        }, observerOptions);

        statCounters.forEach(counter => {
          statsObserver.observe(counter);
        });

        // Card hover effects
        const cards = document.querySelectorAll('.conversion-card');
        cards.forEach(card => {
          card.addEventListener('mouseenter', () => {
            card.style.zIndex = '10';
          });
          
          card.addEventListener('mouseleave', () => {
            card.style.zIndex = '1';
          });
        });
      }

      function animateCounter(element, start, end, duration, suffix = '', isDecimal = false) {
        const startTime = performance.now();
        
        function updateCounter(currentTime) {
          const elapsed = currentTime - startTime;
          const progress = Math.min(elapsed / duration, 1);
          
          // Easing function for smooth animation
          const easeOutQuart = 1 - Math.pow(1 - progress, 4);
          const current = start + (end - start) * easeOutQuart;
          
          if (isDecimal) {
            element.textContent = current.toFixed(1) + suffix;
          } else {
            element.textContent = Math.floor(current).toLocaleString() + suffix;
          }
          
          if (progress < 1) {
            requestAnimationFrame(updateCounter);
          }
        }
        
        requestAnimationFrame(updateCounter);
      }
      
        // Initialize premium email form
        initializePremiumEmailForm();
        
        // Initialize Swiper with error handling and performance optimizations
      if (typeof Swiper !== 'undefined') {
        // Wait for DOM to be fully ready
        setTimeout(() => {
          const testimonialsSwiper = new Swiper('.testimonials-swiper', {
            slidesPerView: 1,
            spaceBetween: 30,
            loop: true,
            speed: 600, // Faster transitions to reduce flickering
            autoplay: {
              delay: 5000,
              disableOnInteraction: false,
              pauseOnMouseEnter: true,
              waitForTransition: true // Prevent overlapping transitions
            },
            pagination: {
              el: '.swiper-pagination',
              clickable: true,
            },
            breakpoints: {
              768: {
                slidesPerView: 2,
              },
              1024: {
                slidesPerView: 3,
              }
            },
            // Performance optimizations
            preloadImages: false,
            lazy: true,
            watchSlidesProgress: true,
            watchSlidesVisibility: true,
            // Prevent flickering
            observer: true,
            observeParents: true,
            observeSlideChildren: true
          });
          
          // Store reference for cleanup
          window.testimonialsSwiper = testimonialsSwiper;
          
          // Pause autoplay when page is hidden
          window.addEventListener('pauseAnimations', () => {
            if (testimonialsSwiper && testimonialsSwiper.autoplay) {
              testimonialsSwiper.autoplay.pause();
            }
          });
          
          window.addEventListener('resumeAnimations', () => {
            if (testimonialsSwiper && testimonialsSwiper.autoplay) {
              testimonialsSwiper.autoplay.resume();
            }
          });
        }, 100); // Small delay to ensure DOM is ready
      } else {
        console.warn('Swiper not loaded');
      }
      
    // Initialize hero chart and slider animations with delay (only on home page)
    setTimeout(() => {
      // Only initialize if we're on home page AND elements exist
      if (window.location.pathname === '/' && document.getElementById("chart-bg") && document.querySelectorAll(".slide").length > 0) {
        if (typeof initializeChart !== 'undefined') {
          initializeChart();
        }
        if (typeof initializeHeroSlider !== 'undefined') {
          initializeHeroSlider();
        }
      }
    }, 100);

    // Initialize testimonials candlestick background and enhanced swiper
    if (window.location.pathname === '/') {
      initializeTestimonialsEnhancements();
    }
    
    // Cleanup function for page unload
    function cleanupOnUnload() {
      // Cleanup hero animations
      if (typeof cleanupAnimations !== 'undefined') {
        cleanupAnimations();
      }
      
      // Cleanup Swiper
      if (window.testimonialsSwiper) {
        window.testimonialsSwiper.destroy(true, true);
        window.testimonialsSwiper = null;
      }
      
      // Cleanup Enhanced Testimonials Swiper
      if (window.enhancedTestimonialsSwiper) {
        window.enhancedTestimonialsSwiper.destroy(true, true);
        window.enhancedTestimonialsSwiper = null;
      }
      
      // Cleanup Candlestick Animation
      if (window.cleanupCandlesticks) {
        window.cleanupCandlesticks();
      }
      
      // Cleanup AOS
      if (typeof AOS !== 'undefined') {
        AOS.refresh();
      }
    }
    
    // Add cleanup listeners
    window.addEventListener('beforeunload', cleanupOnUnload);
    window.addEventListener('pagehide', cleanupOnUnload);
      
      // Initialize mobile menu
      initializeMobileMenu();
      
      // Initialize TradingView widget
      initializeTradingViewWidget();
      
      // Initialize form handlers
      initializeFormHandlers();
    }

    function initializeMobileMenu() {
      const mobileMenuBtn = document.getElementById('mobile-menu-btn');
      const mobileMenu = document.getElementById('mobile-menu');
      
      if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', () => {
          mobileMenu.classList.toggle('hidden');
          // Update ARIA attributes for accessibility
          const isExpanded = !mobileMenu.classList.contains('hidden');
          mobileMenuBtn.setAttribute('aria-expanded', isExpanded);
        });
      }
    }

    function initializeTradingViewWidget() {
      const tickerWidget = document.getElementById('tradingview-ticker-widget');
      if (!tickerWidget) return;

      const script = document.createElement('script');
      script.src = 'https://s3.tradingview.com/external-embedding/embed-widget-ticker-tape.js';
      script.type = 'text/javascript';
      script.async = true;
      script.innerHTML = JSON.stringify({
        "symbols": [
          {"proName": "FOREXCOM:SPXUSD", "title": "S&P 500 Index"},
          {"proName": "FX_IDC:EURUSD", "title": "EUR to USD"},
          {"proName": "BITSTAMP:BTCUSD", "title": "Bitcoin"},
          {"proName": "BITSTAMP:ETHUSD", "title": "Ethereum"},
          {"proName": "AMEX:SPY", "title": "SPY"},
          {"proName": "NASDAQ:QQQ", "title": "NASDAQ 100"},
          {"proName": "AMEX:IWM", "title": "RUSSEL"},
          {"proName": "NASDAQ:TSLA", "title": "TESLA"},
          {"proName": "NASDAQ:NVDA", "title": "NVDA"},
          {"proName": "NASDAQ:META", "title": "META INC"},
          {"proName": "NYSE:BABA", "title": "ALI BABA"},
          {"proName": "NASDAQ:AMD", "title": "AMD"},
          {"proName": "NASDAQ:NFLX", "title": "NETFLIX"},
          {"proName": "CME_MINI:ES1!", "title": "ES"},
          {"proName": "TVC:DXY", "title": "DOLLAR"}
        ],
        "colorTheme": "dark",
        "locale": "en",
        "isTransparent": false,
        "showSymbolLogo": true,
        "displayMode": "adaptive"
      });
      
      tickerWidget.appendChild(script);
    }

    function initializeFormHandlers() {
      // Use event delegation for better performance
      document.addEventListener('submit', function(e) {
        const form = e.target;
        if (!form.tagName === 'FORM') return;
        
        e.preventDefault();
        
        const emailInput = form.querySelector('input[type="email"]');
        const nameInput = form.querySelector('input[type="text"]');
        const button = form.querySelector('button');
        
        // Basic validation
        if (emailInput && !emailInput.value) {
          emailInput.focus();
          return;
        }
        
        if (emailInput && !isValidEmail(emailInput.value)) {
          alert('Please enter a valid email address');
          emailInput.focus();
          return;
        }
        
        if (button) {
          button.textContent = 'Subscribing...';
          button.disabled = true;
          button.classList.add('loading');
          
          // Simulate API call (replace with actual endpoint)
          setTimeout(() => {
            button.textContent = 'Subscribed!';
            button.classList.remove('loading');
            button.classList.add('bg-green-500');
            
            // Reset form after 2 seconds
            setTimeout(() => {
              form.reset();
              button.textContent = 'Subscribe';
              button.classList.remove('bg-green-500');
              button.disabled = false;
            }, 2000);
          }, 1000);
        }
      });
    }

    function isValidEmail(email) {
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      return emailRegex.test(email);
    }

    // Enhanced Testimonials Functionality
    function initializeTestimonialsEnhancements() {
      // Initialize candlestick background
      initCandlestickBackground();
      
      // Initialize enhanced testimonials swiper
      initEnhancedTestimonialsSwiper();
    }

    // Animated Candlestick Background for Testimonials
    function initCandlestickBackground() {
      const canvas = document.getElementById('candlestick-bg');
      if (!canvas) return;
      
      const ctx = canvas.getContext('2d');
      let animationId;
      
      // Set canvas size
      function resizeCanvas() {
        canvas.width = canvas.offsetWidth;
        canvas.height = canvas.offsetHeight;
      }
      
      resizeCanvas();
      window.addEventListener('resize', resizeCanvas);
      
      // Candlestick data
      const candles = [];
      const candleWidth = 8;
      const spacing = 12;
      
      // Generate initial candlesticks
      for (let i = 0; i < Math.floor(canvas.width / (candleWidth + spacing)); i++) {
        candles.push({
          x: i * (candleWidth + spacing) + spacing,
          open: Math.random() * canvas.height * 0.6 + canvas.height * 0.2,
          close: Math.random() * canvas.height * 0.6 + canvas.height * 0.2,
          high: Math.random() * canvas.height * 0.4 + canvas.height * 0.1,
          low: Math.random() * canvas.height * 0.4 + canvas.height * 0.5,
          color: Math.random() > 0.5 ? '#22c55e' : '#ef4444'
        });
      }
      
      function animateCandlesticks() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        
        candles.forEach((candle, index) => {
          const isGreen = candle.close > candle.open;
          const color = isGreen ? '#22c55e' : '#ef4444';
          
          // Draw wick
          ctx.strokeStyle = color;
          ctx.lineWidth = 2;
          ctx.beginPath();
          ctx.moveTo(candle.x + candleWidth / 2, candle.high);
          ctx.lineTo(candle.x + candleWidth / 2, candle.low);
          ctx.stroke();
          
          // Draw body
          const bodyTop = Math.min(candle.open, candle.close);
          const bodyHeight = Math.abs(candle.close - candle.open);
          
          if (bodyHeight > 0) {
            ctx.fillStyle = color;
            ctx.fillRect(candle.x, bodyTop, candleWidth, bodyHeight);
          } else {
            ctx.strokeStyle = color;
            ctx.lineWidth = 2;
            ctx.beginPath();
            ctx.moveTo(candle.x, candle.open);
            ctx.lineTo(candle.x + candleWidth, candle.open);
            ctx.stroke();
          }
          
          // Animate candlesticks
          candle.close += (Math.random() - 0.5) * 2;
          candle.open += (Math.random() - 0.5) * 1;
          candle.high = Math.max(candle.high, candle.open, candle.close) + (Math.random() - 0.5) * 1;
          candle.low = Math.min(candle.low, candle.open, candle.close) + (Math.random() - 0.5) * 1;
          
          // Keep within bounds
          candle.close = Math.max(canvas.height * 0.1, Math.min(canvas.height * 0.9, candle.close));
          candle.open = Math.max(canvas.height * 0.1, Math.min(canvas.height * 0.9, candle.open));
          candle.high = Math.max(canvas.height * 0.05, Math.min(canvas.height * 0.95, candle.high));
          candle.low = Math.max(canvas.height * 0.05, Math.min(canvas.height * 0.95, candle.low));
        });
        
        animationId = requestAnimationFrame(animateCandlesticks);
      }
      
      animateCandlesticks();
      
      // Store cleanup function
      window.cleanupCandlesticks = () => {
        if (animationId) {
          cancelAnimationFrame(animationId);
        }
      };
    }

    // Enhanced Testimonials Swiper
    function initEnhancedTestimonialsSwiper() {
      if (typeof Swiper === 'undefined') return;
      
      const testimonialsSwiper = new Swiper('.testimonials-swiper', {
        slidesPerView: 1,
        spaceBetween: 30,
        loop: true,
        speed: 800,
        autoplay: {
          delay: 6000,
          disableOnInteraction: false,
          pauseOnMouseEnter: true,
          waitForTransition: true
        },
        navigation: {
          nextEl: '.testimonials-nav-next',
          prevEl: '.testimonials-nav-prev',
        },
        pagination: {
          el: '.testimonials-pagination',
          clickable: true,
          dynamicBullets: true,
          renderBullet: function (index, className) {
            return `<span class="${className} bg-gradient-to-r from-green-400 to-green-600"></span>`;
          },
        },
        breakpoints: {
          768: {
            slidesPerView: 2,
            spaceBetween: 30,
          },
          1024: {
            slidesPerView: 3,
            spaceBetween: 40,
          }
        },
        // Performance optimizations
        preloadImages: false,
        lazy: true,
        watchSlidesProgress: true,
        watchSlidesVisibility: true,
        observer: true,
        observeParents: true,
        observeSlideChildren: true,
        // Enhanced effects
        effect: 'slide',
        grabCursor: true,
        centeredSlides: false,
        slideToClickedSlide: false,
        // Accessibility
        a11y: {
          prevSlideMessage: 'Previous testimonial',
          nextSlideMessage: 'Next testimonial',
          firstSlideMessage: 'This is the first testimonial',
          lastSlideMessage: 'This is the last testimonial',
        },
        // Keyboard control
        keyboard: {
          enabled: true,
          onlyInViewport: true,
        },
        // Mouse wheel control
        mousewheel: {
          invert: false,
        },
        // Touch events
        touchRatio: 1,
        touchAngle: 45,
        simulateTouch: true,
        allowTouchMove: true,
        touchStartPreventDefault: false,
        touchMoveStopPropagation: false,
        // Resistance
        resistance: true,
        resistanceRatio: 0.85,
      });
      
      // Store reference for cleanup
      window.enhancedTestimonialsSwiper = testimonialsSwiper;
      
      return testimonialsSwiper;
    }

    // Mobile submenu toggle with error handling
    function toggleMobileSubmenu(event, id) {
      try {
        event.preventDefault();
        event.stopPropagation();
        
        const submenu = document.getElementById(id);
        const button = event.currentTarget;
        const arrow = button.querySelector('.submenu-arrow');
        
        if (!submenu || !arrow) return;
        
        // Close all OTHER submenus first
        document.querySelectorAll('.mobile-submenu').forEach(menu => {
          if (menu.id !== id) {
            menu.classList.remove('show');
            const otherButton = menu.previousElementSibling;
            const otherArrow = otherButton?.querySelector('.submenu-arrow');
            if (otherArrow) {
              otherArrow.style.transform = 'rotate(0deg)';
            }
          }
        });
        
        // Toggle the clicked submenu
        submenu.classList.toggle('show');
        
        // Rotate arrow based on submenu state
        if (!submenu.classList.contains('show')) {
          arrow.style.transform = 'rotate(0deg)';
        } else {
          arrow.style.transform = 'rotate(180deg)';
        }
      } catch (error) {
        console.error('Error toggling mobile submenu:', error);
      }
    }
  </script>

</body>
</html>

