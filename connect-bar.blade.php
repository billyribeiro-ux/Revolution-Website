{{-- Connect With Us Bar Component --}}
<section class="connect-bar">
  <div class="max-w-6xl mx-auto px-6">
    <div class="flex flex-col md:flex-row items-center justify-between gap-6">
      
      {{-- Left Side: Social Media Links --}}
      <div class="flex flex-col items-center md:items-start gap-4">
        <span class="text-white text-lg font-semibold">Find us on:</span>
        {{-- Mobile: 2x2 Grid Layout --}}
        <div class="grid grid-cols-2 gap-3 md:hidden">
          <button class="social-button twitter" onclick="window.open('https://twitter.com/revolutiontrading', '_blank')">
            <div class="bloom-container">
              <div class="bloom bloom1"></div>
              <div class="bloom bloom2"></div>
              <div class="button-container-main">
                <div class="button-inner">
                  <div class="back"></div>
                  <div class="front">
                    <svg viewBox="0 0 24 24" class="svg">
                      <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                    </svg>
                  </div>
                </div>
                <div class="button-glass"></div>
              </div>
            </div>
          </button>
          <button class="social-button youtube" onclick="window.open('https://youtube.com/revolutiontrading', '_blank')">
            <div class="bloom-container">
              <div class="bloom bloom1"></div>
              <div class="bloom bloom2"></div>
              <div class="button-container-main">
                <div class="button-inner">
                  <div class="back"></div>
                  <div class="front">
                    <svg viewBox="0 0 24 24" class="svg">
                      <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                    </svg>
                  </div>
                </div>
                <div class="button-glass"></div>
              </div>
            </div>
          </button>
          <button class="social-button instagram" onclick="window.open('https://instagram.com/revolutiontrading', '_blank')">
            <div class="bloom-container">
              <div class="bloom bloom1"></div>
              <div class="bloom bloom2"></div>
              <div class="button-container-main">
                <div class="button-inner">
                  <div class="back"></div>
                  <div class="front">
                    <svg viewBox="0 0 24 24" class="svg">
                      <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                    </svg>
                  </div>
                </div>
                <div class="button-glass"></div>
              </div>
            </div>
          </button>
          <button class="social-button facebook" onclick="window.open('https://facebook.com/revolutiontrading', '_blank')">
            <div class="bloom-container">
              <div class="bloom bloom1"></div>
              <div class="bloom bloom2"></div>
              <div class="button-container-main">
                <div class="button-inner">
                  <div class="back"></div>
                  <div class="front">
                    <svg viewBox="0 0 24 24" class="svg">
                      <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                    </svg>
                  </div>
                </div>
                <div class="button-glass"></div>
              </div>
            </div>
          </button>
        </div>
        {{-- Desktop/Tablet: Horizontal Layout --}}
        <div class="hidden md:flex items-center gap-4">
          <button class="social-button twitter" onclick="window.open('https://twitter.com/revolutiontrading', '_blank')">
            <div class="bloom-container">
              <div class="bloom bloom1"></div>
              <div class="bloom bloom2"></div>
              <div class="button-container-main">
                <div class="button-inner">
                  <div class="back"></div>
                  <div class="front">
                    <svg viewBox="0 0 24 24" class="svg">
                      <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                    </svg>
                  </div>
                </div>
                <div class="button-glass"></div>
              </div>
            </div>
          </button>
          <button class="social-button youtube" onclick="window.open('https://youtube.com/revolutiontrading', '_blank')">
            <div class="bloom-container">
              <div class="bloom bloom1"></div>
              <div class="bloom bloom2"></div>
              <div class="button-container-main">
                <div class="button-inner">
                  <div class="back"></div>
                  <div class="front">
                    <svg viewBox="0 0 24 24" class="svg">
                      <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                    </svg>
                  </div>
                </div>
                <div class="button-glass"></div>
              </div>
            </div>
          </button>
          <button class="social-button instagram" onclick="window.open('https://instagram.com/revolutiontrading', '_blank')">
            <div class="bloom-container">
              <div class="bloom bloom1"></div>
              <div class="bloom bloom2"></div>
              <div class="button-container-main">
                <div class="button-inner">
                  <div class="back"></div>
                  <div class="front">
                    <svg viewBox="0 0 24 24" class="svg">
                      <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                    </svg>
                  </div>
                </div>
                <div class="button-glass"></div>
              </div>
            </div>
          </button>
          <button class="social-button facebook" onclick="window.open('https://facebook.com/revolutiontrading', '_blank')">
            <div class="bloom-container">
              <div class="bloom bloom1"></div>
              <div class="bloom bloom2"></div>
              <div class="button-container-main">
                <div class="button-inner">
                  <div class="back"></div>
                  <div class="front">
                    <svg viewBox="0 0 24 24" class="svg">
                      <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                    </svg>
                  </div>
                </div>
                <div class="button-glass"></div>
              </div>
            </div>
          </button>
        </div>
      </div>
      
      {{-- Right Side: App Store Links --}}
      <div class="flex items-center gap-6">
        <span class="text-white text-lg font-semibold">Get the Revolution App:</span>
        <div class="flex items-center gap-4">
          <a href="#" class="app-store-button">
            <div class="flex items-center gap-2">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                <path d="M3,20.5V3.5C3,2.91 3.34,2.39 3.84,2.15L13.69,12L3.84,21.85C3.34,21.6 3,21.09 3,20.5M16.81,15.12L6.05,21.34L14.54,12.85L16.81,15.12M20.16,10.81C20.5,11.08 20.75,11.5 20.75,12C20.75,12.5 20.53,12.9 20.18,13.18L17.89,14.5L15.39,12L17.89,9.5L20.16,10.81M6.05,2.66L16.81,8.88L14.54,11.15L6.05,2.66Z"/>
              </svg>
              <span>Get it on Google Play</span>
            </div>
          </a>
          <a href="#" class="app-store-button">
            <div class="flex items-center gap-2">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                <path d="M18.71,19.5C17.88,20.74 17,21.95 15.66,21.97C14.32,22 13.89,21.18 12.37,21.18C10.84,21.18 10.37,21.95 9.1,22C7.79,22.05 6.8,20.68 5.96,19.47C4.25,17 2.94,12.45 4.7,9.39C5.57,7.87 7.13,6.91 8.82,6.88C10.1,6.86 11.32,7.75 12.11,7.75C12.89,7.75 14.37,6.68 15.92,6.84C16.57,6.87 18.39,7.1 19.56,8.82C19.47,8.88 17.39,10.1 17.41,12.63C17.44,15.65 20.06,16.66 20.09,16.67C20.06,16.74 19.67,18.11 18.71,19.5M13,3.5C13.73,2.67 14.94,2.04 15.94,2C16.07,3.17 15.6,4.35 14.9,5.19C14.21,6.04 13.07,6.7 11.95,6.61C11.8,5.46 12.36,4.26 13,3.5Z"/>
              </svg>
              <span>Download on the App Store</span>
            </div>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>