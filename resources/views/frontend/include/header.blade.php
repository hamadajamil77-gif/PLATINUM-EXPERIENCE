  <!-- TOP BAR -->
  <div class="topbar">
      <div class="container topbar-content">
          <div class="top-links">
              <span><i class="fa-solid fa-headset"></i> دعم العملاء</span>
              @if(!empty($siteSettings?->site_phone))
              <span><i class="fa-solid fa-phone"></i> {{ $siteSettings->site_phone }}</span>
              @endif
          </div>
          <div class="top-links">
              <span><i class="fa-solid fa-globe"></i> العربية</span>
              <span>USD $ <i class="fa-solid fa-chevron-down"></i></span>
          </div>
      </div>
  </div>

  <!-- HEADER -->
  <header class="header" id="header">
      <div class="container navbar">

          <button class="mobile-toggle" id="menuToggle" aria-label="فتح القائمة">
              <i class="fa-solid fa-bars"></i>
          </button>

          <a href="{{ route('home') }}" class="logo">
              @if(!empty($siteSettings?->site_logo))
              <img src="{{ asset('storage/' . $siteSettings->site_logo) }}"
                  alt="{{ $siteSettings->site_name ?? 'PLATINUM EXPERIENCE' }}">
              @else
              <span class="hero-logo-fallback">PLATINUM EXPERIENCE</span>
              @endif
          </a>

          <nav class="nav-menu">
              <a href="{{ route('home') }}" class="active">الرئيسية</a>
              <a href="#events">الفعاليات</a>
              <a href="#artists">الفنانون</a>
              <a href="#cities">المدن</a>
              <a href="#categories">التصنيفات</a>
              <a href="#business">عن المنصة</a>
              <a href="#footer">مساعدة</a>
          </nav>

          <button class="language-toggle" id="languageToggle" type="button">EN</button>

          <div class="nav-actions">
              <button class="icon-btn" id="headerSearch" aria-label="البحث">
                  <i class="fa-solid fa-magnifying-glass"></i>
              </button>

              <button class="icon-btn" id="favoritesLink" aria-label="المفضلة">
                  <i class="fa-regular fa-heart"></i>
                  <span class="badge-count" id="favCount">0</span>
              </button>

              <button class="icon-btn" aria-label="حسابي">
                  <i class="fa-regular fa-user"></i>
              </button>

              <button class="primary-btn login-btn" onclick="showToast('سيتم تفعيل تسجيل الدخول لاحقاً')">
                  تسجيل الدخول
              </button>
          </div>
      </div>
  </header>


  <!-- MOBILE MENU -->
  <div class="menu-overlay" id="menuOverlay"></div>

  <aside class="mobile-menu" id="mobileMenu">
      <div class="mobile-menu-head">
          <a href="{{ route('home') }}" class="logo">
              @if(!empty($siteSettings?->site_logo))
              <img src="{{ asset('storage/' . $siteSettings->site_logo) }}"
                  alt="{{ $siteSettings->site_name ?? 'PLATINUM EXPERIENCE' }}">
              @else
              <span class="hero-logo-fallback">PLATINUM EXPERIENCE</span>
              @endif
          </a>
          <button class="icon-btn" id="closeMenu">
              <i class="fa-solid fa-xmark"></i>
          </button>
      </div>

      <nav>
          <a href="{{ route('home') }}">الرئيسية</a>
          <a href="#events">الفعاليات</a>
          <a href="#artists">الفنانون</a>
          <a href="#cities">المدن</a>
          <a href="#categories">التصنيفات</a>
          <a href="#business">عن المنصة</a>
          <a href="#footer">مساعدة</a>
      </nav>
  </aside>