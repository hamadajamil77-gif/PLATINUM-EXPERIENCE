 <!-- FOOTER -->
    <footer class="footer" id="footer">
        <div class="container">

            <div class="footer-grid">

                <div>
                    <a href="{{ route('home') }}" class="logo">
                        @if(!empty($siteSettings?->site_logo))
                        <img src="{{ asset('storage/' . $siteSettings->site_logo) }}"
                            alt="{{ $siteSettings->site_name ?? 'PLATINUM EXPERIENCE' }}">
                        @else
                        <span class="hero-logo-fallback">PLATINUM EXPERIENCE</span>
                        @endif
                    </a>

                    <p class="footer-description">
                        وجهتك لاكتشاف أفضل الفعاليات والتجارب الترفيهية.
                        احجز تذكرتك واستمتع بلحظات لا تنسى.
                    </p>

                    <div class="socials">
                        <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#"><i class="fa-brands fa-x-twitter"></i></a>
                        <a href="#"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#"><i class="fa-brands fa-youtube"></i></a>
                        <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
                    </div>
                </div>

                <div>
                    <h4>روابط سريعة</h4>
                    <div class="footer-links">
                        <a href="{{ route('home') }}">الرئيسية</a>
                        <a href="#events">الفعاليات</a>
                        <a href="#artists">الفنانون</a>
                        <a href="#cities">المدن</a>
                        <a href="#categories">التصنيفات</a>
                    </div>
                </div>

                <div>
                    <h4>خدمة العملاء</h4>
                    <div class="footer-links">
                        <a href="#footer">تواصل معنا</a>
                        <a href="#footer">الأسئلة الشائعة</a>
                        <a href="#footer">شروط الاستخدام</a>
                        <a href="#footer">سياسة الخصوصية</a>
                    </div>
                </div>

                <div>
                    <h4>اشترك في نشرتنا البريدية</h4>
                    <p class="footer-description">
                        كن أول من يعرف عن الفعاليات والعروض الجديدة.
                    </p>

                    <form class="newsletter" id="newsletterForm">
                        <input type="email" placeholder="أدخل بريدك الإلكتروني" required>
                        <button type="submit">اشترك</button>
                    </form>
                </div>

            </div>

            <div class="copyright">
                جميع الحقوق محفوظة © PLATINUM EXPERIENCE {{ date('Y') }}
            </div>

        </div>
    </footer>

    <div class="toast" id="toast"></div>

    <button class="back-top" id="backTop" aria-label="العودة للأعلى">
        <i class="fa-solid fa-arrow-up"></i>
    </button>