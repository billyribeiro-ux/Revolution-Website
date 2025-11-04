{{-- Header Navigation Component --}}
<!-- FIXED NAVBAR CONTAINER - Stays at top of screen -->
<div class="fixed top-0 left-0 w-full z-50">
  
  <!-- MAIN NAVIGATION BAR - Height: 7.375rem (118px) -->
  <nav class="navbar-acrylic border-b border-gray-700/50 navbar-height" role="navigation" aria-label="Main navigation">
    <div class="max-w-full mx-auto px-6 lg:px-12 h-full">
      <div class="flex justify-between items-center h-full">
        
        <a href="/">
          <img src="{{ asset('images/logo.png') }}" alt="RevOLution Trading Pros" class="h-12 md:h-16 w-auto">
        </a>

        <!-- DESKTOP MENU ITEMS - Centered with proper spacing -->
        <div class="hidden lg:flex items-center gap-4 flex-1 justify-center px-8">
          
          <!-- Live Trading Rooms - Dropdown menu -->
          <div class="relative group">
            <button class="nav-button">
              <span>Live Trading Rooms</span>
              <!-- Dropdown arrow icon -->
              <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
              </svg>
            </button>
            <!-- Dropdown menu (appears on hover) -->
            <div class="nav-dropdown">
              <a href="/day-trading" class="nav-dropdown-item">Day Trading</a>
              <a href="/swing-trading" class="nav-dropdown-item">Swing Trading</a>
              <a href="/small-accounts" class="nav-dropdown-item">Small Accounts</a>
            </div>
          </div>

          <!-- Alert Services - Dropdown menu -->
          <div class="relative group">
            <button class="nav-button">
              <span>Alert Services</span>
              <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
              </svg>
            </button>
            <div class="nav-dropdown">
              <a href="/spx-profit-pulse" class="nav-dropdown-item">SPX Profit Pulse</a>
              <a href="/revolution-swings" class="nav-dropdown-item">Revolution Swings</a>
            </div>
          </div>

          <!-- Mentorship - Single link -->
          <a href="/mentorship" class="nav-button">
            <span>Mentorship</span>
          </a>

          <!-- Store - Dropdown menu -->
          <div class="relative group">
            <button class="nav-button">
              <span>Store</span>
              <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
              </svg>
            </button>
            <div class="nav-dropdown">
              <a href="/courses" class="nav-dropdown-item">Courses</a>
              <a href="/indicators" class="nav-dropdown-item">Indicators</a>
            </div>
          </div>

          <!-- Our Mission - Single link -->
          <a href="/mission" class="nav-button">
            <span>Our Mission</span>
          </a>

          <!-- About - Single link -->
          <a href="/about" class="nav-button">
            <span>About</span>
          </a>

          <!-- Resources - Dropdown menu -->
          <div class="relative group">
            <button class="nav-button">
              <span>Resources</span>
              <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
              </svg>
            </button>
            <div class="nav-dropdown">
              <a href="/blogs" class="nav-dropdown-item">Blogs</a>
              <a href="/etf-stock-list" class="nav-dropdown-item">ETF Stock List</a>
              <a href="/index-stock-list" class="nav-dropdown-item">Index Stock List</a>
            </div>
          </div>
        </div>

        <!-- RIGHT SIDE ACTIONS - Log In button with space for future cart -->
        <div class="hidden lg:flex items-center gap-4">
          <!-- Log In Button - Primary action -->
          <a href="/login" class="nav-button-primary">
            <span>Log In</span>
          </a>
          <!-- CART PLACEHOLDER - Space reserved for cart icon (to be added later) -->
          <div class="w-10"></div>
        </div>

        <!-- MOBILE MENU HAMBURGER - Only visible on small screens -->
        <button id="mobile-menu-btn" class="lg:hidden p-2 rounded-md hover:bg-gray-700/50 transition-colors" aria-label="Toggle mobile menu" aria-expanded="false" aria-controls="mobile-menu">
          <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
          </svg>
        </button>
      </div>
    </div>

    <!-- MOBILE MENU - Hidden by default, shows when hamburger clicked -->
    <div id="mobile-menu" class="hidden lg:hidden border-t border-gray-700/50 bg-[#0a1628]" role="menu" aria-label="Mobile navigation menu">
      <div class="max-w-7xl mx-auto px-3 py-2 space-y-1"> <!-- Reduced padding -->
        
        <!-- Live Trading Rooms - Mobile expandable section -->
        <div class="mobile-menu-section">
          <button class="mobile-menu-button" onclick="toggleMobileSubmenu(event, 'trading-rooms')" aria-expanded="false" aria-controls="trading-rooms">
            <span>Live Trading Rooms</span>
            <svg class="w-3 h-3 transition-transform submenu-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
          </button>
          <!-- Submenu (hidden until button clicked) -->
          <div id="trading-rooms" class="mobile-submenu" role="region" aria-labelledby="trading-rooms-button">
            <a href="/day-trading" class="mobile-submenu-item">Day Trading</a>
            <a href="/swing-trading" class="mobile-submenu-item">Swing Trading</a>
            <a href="/small-accounts" class="mobile-submenu-item">Small Accounts</a>
          </div>
        </div>

        <!-- Alert Services - Mobile expandable section -->
        <div class="mobile-menu-section">
          <button class="mobile-menu-button" onclick="toggleMobileSubmenu(event, 'alert-services')" aria-expanded="false" aria-controls="alert-services">
            <span>Alert Services</span>
            <svg class="w-3 h-3 transition-transform submenu-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
          </button>
          <div id="alert-services" class="mobile-submenu" role="region" aria-labelledby="alert-services-button">
            <a href="/spx-profit-pulse" class="mobile-submenu-item">SPX Profit Pulse</a>
            <a href="/revolution-swings" class="mobile-submenu-item">Revolution Swings</a>
          </div>
        </div>

        <!-- Mentorship - Mobile link -->
        <a href="/mentorship" class="mobile-menu-button">Mentorship</a>

        <!-- Store - Mobile expandable section -->
        <div class="mobile-menu-section">
          <button class="mobile-menu-button" onclick="toggleMobileSubmenu(event, 'store')" aria-expanded="false" aria-controls="store">
            <span>Store</span>
            <svg class="w-3 h-3 transition-transform submenu-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
          </button>
          <div id="store" class="mobile-submenu" role="region" aria-labelledby="store-button">
            <a href="/courses" class="mobile-submenu-item">Courses</a>
            <a href="/indicators" class="mobile-submenu-item">Indicators</a>
          </div>
        </div>

        <!-- Our Mission - Mobile link -->
        <a href="/mission" class="mobile-menu-button">Our Mission</a>

        <!-- About - Mobile link -->
        <a href="/about" class="mobile-menu-button">About</a>

        <!-- Resources - Mobile expandable section -->
        <div class="mobile-menu-section">
          <button class="mobile-menu-button" onclick="toggleMobileSubmenu(event, 'resources')" aria-expanded="false" aria-controls="resources">
            <span>Resources</span>
            <svg class="w-3 h-3 transition-transform submenu-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
          </button>
          <div id="resources" class="mobile-submenu" role="region" aria-labelledby="resources-button">
            <a href="/blogs" class="mobile-submenu-item">Blogs</a>
            <a href="/etf-stock-list" class="mobile-submenu-item">ETF Stock List</a>
            <a href="/index-stock-list" class="mobile-submenu-item">Index Stock List</a>
          </div>
        </div>

        <!-- Log In - Mobile button (centered) -->
        <a href="/login" class="mobile-menu-button-primary">Log In</a>
      </div>
    </div>
  </nav>

  <!-- TRADINGVIEW TICKER WIDGET - Stock price ticker tape -->
  <div id="tradingview-ticker-widget" class="bg-[#131722]"></div>
  </div>