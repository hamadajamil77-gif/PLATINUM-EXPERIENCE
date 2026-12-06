

let toastTimer;
let favorites = [];
let favoritesMode = false;
let selectedCategory = 'all';

const cityAliases = {
    'دبي': 'dubai',
    'Dubai': 'dubai',
    'الرياض': 'riyadh',
    'Riyadh': 'riyadh',
    'أبوظبي': 'abudhabi',
    'Abu Dhabi': 'abudhabi',
    'باريس': 'paris',
    'Paris': 'paris',
    'القاهرة': 'cairo',
    'Cairo': 'cairo',
    'لندن': 'london',
    'London': 'london'
};

function normalizeCity(city) {
    return cityAliases[city] || city.toLowerCase().trim();
}

/* TOAST */

function showToast(message) {
    const toast = document.getElementById('toast');
    if (!toast) return;

    const language = localStorage.getItem('platinum_language') || 'ar';

    const messages = {
        'تمت إزالة الفعالية من المفضلة': 'Event removed from favorites',
        'تمت إضافة الفعالية للمفضلة': 'Event added to favorites',
        'عرض الفعاليات المفضلة': 'Showing your favorite events',
        'شكراً لاشتراكك في نشرتنا البريدية': 'Thank you for subscribing!',
        'تعذر تحديد الفعالية': 'Could not identify this event'
    };

    toast.textContent =
        language === 'en' ? (messages[message] || message) : message;

    toast.classList.add('show');

    clearTimeout(toastTimer);

    toastTimer = setTimeout(() => {
        toast.classList.remove('show');
    }, 2600);
}

window.showToast = showToast;

/* ELEMENTS */

const mobileMenu = document.getElementById('mobileMenu');
const menuOverlay = document.getElementById('menuOverlay');
const searchPanel = document.getElementById('searchPanel');
const searchOverlay = document.getElementById('searchOverlay');

const headerSearchBtn = document.getElementById('headerSearch');
const closeSearchBtn = document.getElementById('closeSearch');

const eventSearch = document.getElementById('eventSearch');
const cityFilter = document.getElementById('cityFilter');
const dateFilter = document.getElementById('dateFilter');
const searchButton = document.getElementById('searchButton');

/* SCROLL */

function scrollToEvents() {
    document.getElementById('events')?.scrollIntoView({
        behavior: 'smooth',
        block: 'start'
    });
}

/* BODY SCROLL */

function updateBodyScroll() {
    const menuOpen = mobileMenu?.classList.contains('open');
    const searchOpen = searchPanel?.classList.contains('open');

    document.body.style.overflow =
        menuOpen || searchOpen ? 'hidden' : '';
}

/* MOBILE MENU */

function openMenu() {
    closeSearch();

    mobileMenu?.classList.add('open');
    menuOverlay?.classList.add('show');

    updateBodyScroll();
}

function closeMenu() {
    mobileMenu?.classList.remove('open');
    menuOverlay?.classList.remove('show');

    updateBodyScroll();
}

document.getElementById('menuToggle')
    ?.addEventListener('click', openMenu);

document.getElementById('closeMenu')
    ?.addEventListener('click', closeMenu);

menuOverlay?.addEventListener('click', closeMenu);

document.querySelectorAll('.mobile-menu nav a').forEach(link => {
    link.addEventListener('click', closeMenu);
});

/* SEARCH PANEL */

function openSearch() {
    closeMenu();

    searchPanel?.classList.add('open');
    searchOverlay?.classList.add('show');

    updateBodyScroll();

    setTimeout(() => eventSearch?.focus(), 300);
}

function closeSearch() {
    searchPanel?.classList.remove('open');
    searchOverlay?.classList.remove('show');

    updateBodyScroll();
}

headerSearchBtn?.addEventListener('click', () => {
    if (searchPanel?.classList.contains('open')) {
        closeSearch();
    } else {
        openSearch();
    }
});

closeSearchBtn?.addEventListener('click', closeSearch);
searchOverlay?.addEventListener('click', closeSearch);

document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        closeSearch();
        closeMenu();
    }
});

/* HERO SLIDER */

const slides = document.querySelectorAll('.hero-slide');
const dots = document.querySelectorAll('.slider-dot');

let currentSlide = 0;
let sliderInterval;

function showSlide(index) {
    if (!slides.length) return;

    currentSlide = (index + slides.length) % slides.length;

    slides.forEach((slide, i) => {
        slide.classList.toggle('active', i === currentSlide);
    });

    dots.forEach((dot, i) => {
        dot.classList.toggle('active', i === currentSlide);
    });
}

function startSlider() {
    clearInterval(sliderInterval);

    if (slides.length <= 1) return;

    sliderInterval = setInterval(() => {
        showSlide(currentSlide + 1);
    }, 5500);
}

dots.forEach(dot => {
    dot.addEventListener('click', () => {
        showSlide(Number(dot.dataset.slide));
        startSlider();
    });
});

startSlider();

/* FAVORITES STORAGE */

try {
    favorites = JSON.parse(
        localStorage.getItem('platinum_favorites') || '[]'
    );

    if (!Array.isArray(favorites)) favorites = [];
} catch {
    favorites = [];
}

/* STABLE EVENT ID */

function getEventId(card) {
    return card.dataset.id ||
        card.dataset.nameAr ||
        card.dataset.name ||
        '';
}

/* UPDATE FAVORITES */

function updateFavorites() {
    const favCount = document.getElementById('favCount');

    if (favCount) {
        favCount.textContent = favorites.length;
    }

    document.querySelectorAll('.event-card').forEach(card => {
        const id = getEventId(card);
        const button = card.querySelector('.favorite-btn');

        if (!button) return;

        const icon = button.querySelector('i');
        const active = favorites.includes(id);

        button.classList.toggle('active', active);

        if (icon) {
            icon.className = active ?
                'fa-solid fa-heart' :
                'fa-regular fa-heart';
        }
    });

    localStorage.setItem(
        'platinum_favorites',
        JSON.stringify(favorites)
    );
}

/* FAVORITE BUTTONS */

document.querySelectorAll('.favorite-btn').forEach(button => {
    button.addEventListener('click', e => {
        e.preventDefault();
        e.stopPropagation();

        const card = button.closest('.event-card');
        if (!card) return;

        const id = getEventId(card);
        if (!id) return;

        if (favorites.includes(id)) {
            favorites = favorites.filter(item => item !== id);
            showToast('تمت إزالة الفعالية من المفضلة');
        } else {
            favorites.push(id);
            showToast('تمت إضافة الفعالية للمفضلة');
        }

        updateFavorites();

        if (favoritesMode) filterEvents();
    });
});

/* CATEGORY FILTER */

document.querySelectorAll('.category').forEach(category => {
    category.addEventListener('click', () => {
        document.querySelectorAll('.category').forEach(item => {
            item.classList.remove('selected');
        });

        category.classList.add('selected');

        selectedCategory = category.dataset.category || 'all';
        favoritesMode = false;

        filterEvents();
        scrollToEvents();
    });
});

/* EVENT FILTER */

function filterEvents() {
    const search = eventSearch?.value.trim().toLowerCase() || '';
    const selectedCity = normalizeCity(cityFilter?.value || '');
    const date = dateFilter?.value || '';

    let count = 0;

    document.querySelectorAll('.event-card').forEach(card => {
        const arabicName =
            card.dataset.nameAr || card.dataset.name || '';

        const englishName =
            card.dataset.nameEn || '';

        const searchableName =
            `${arabicName} ${englishName}`.toLowerCase();

        const eventCity = normalizeCity(card.dataset.city || '');
        const category = card.dataset.category || '';
        const eventDate = card.dataset.date || '';

        const matchesSearch = !search || searchableName.includes(search);

        const matchesCity = !selectedCity || eventCity === selectedCity;

        const matchesCategory =
            selectedCategory === 'all' ||
            category === selectedCategory;

        const matchesDate = !date || eventDate === date;

        const matchesFavorites = !favoritesMode || favorites.includes(getEventId(card));

        const visible =
            matchesSearch &&
            matchesCity &&
            matchesCategory &&
            matchesDate &&
            matchesFavorites;

        card.style.display = visible ? '' : 'none';

        if (visible) count++;
    });

    const noResults = document.getElementById('noResults');

    if (noResults) {
        noResults.style.display = count === 0 ? 'block' : 'none';
    }
}

window.filterEvents = filterEvents;

/* SEARCH ACTIONS */

searchButton?.addEventListener('click', () => {
    favoritesMode = false;

    filterEvents();
    closeSearch();
    scrollToEvents();
});

eventSearch?.addEventListener('input', () => {
    favoritesMode = false;
    filterEvents();
});

cityFilter?.addEventListener('change', () => {
    favoritesMode = false;
    filterEvents();
});

dateFilter?.addEventListener('change', () => {
    favoritesMode = false;
    filterEvents();
});

eventSearch?.addEventListener('keydown', e => {
    if (e.key === 'Enter') {
        favoritesMode = false;
        filterEvents();
        closeSearch();
        scrollToEvents();
    }
});

/* SEARCH SUGGESTIONS */

document.querySelectorAll('[data-search]').forEach(button => {
    button.addEventListener('click', () => {
        if (eventSearch) {
            eventSearch.value = button.dataset.search || '';
        }

        favoritesMode = false;

        filterEvents();
        closeSearch();
        scrollToEvents();
    });
});

/* CITY FILTER */

function filterCity(city) {
    if (cityFilter) {
        const target = normalizeCity(city);

        const matchingOption = [...cityFilter.options].find(option => {
            return normalizeCity(option.value) === target;
        });

        if (matchingOption) {
            cityFilter.value = matchingOption.value;
        }
    }

    selectedCategory = 'all';
    favoritesMode = false;

    document.querySelectorAll('.category').forEach(item => {
        item.classList.toggle(
            'selected',
            (item.dataset.category || 'all') === 'all'
        );
    });

    filterEvents();
    scrollToEvents();
}

window.filterCity = filterCity;

/* RESET FILTERS */

function resetFavoriteFilters() {
    if (eventSearch) eventSearch.value = '';
    if (cityFilter) cityFilter.value = '';
    if (dateFilter) dateFilter.value = '';

    selectedCategory = 'all';

    document.querySelectorAll('.category').forEach(item => {
        item.classList.toggle(
            'selected',
            (item.dataset.category || 'all') === 'all'
        );
    });
}

function resetEventFilters() {
    favoritesMode = false;
    resetFavoriteFilters();
    filterEvents();
}

/* FAVORITES VIEW */

document.getElementById('favoritesLink')
    ?.addEventListener('click', () => {
        favoritesMode = true;

        resetFavoriteFilters();
        filterEvents();

        closeMenu();
        scrollToEvents();

        showToast('عرض الفعاليات المفضلة');
    });

/* BOOKING */
/* =========================================
   BOOKING SYSTEM
========================================= */

function bookEvent(eventId) {
    console.log("Booking clicked:", eventId);

    const eventCard = document.querySelector(
        `.event-card[data-id="${eventId}"]`
    );

    if (!eventCard) {
        showToast('تعذر تحديد الفعالية');
        return;
    }

    const eventData = {
        id: eventId,
        nameAr: eventCard.dataset.nameAr || eventCard.dataset.name,
        nameEn: eventCard.dataset.nameEn || '',
        category: eventCard.dataset.category || '',
        city: eventCard.dataset.city || '',
        date: eventCard.dataset.date || ''
    };

    sessionStorage.setItem(
        'selectedEvent',
        JSON.stringify(eventData)
    );

    window.location.href =
        `event.html?id=${encodeURIComponent(eventId)}`;
}

window.bookEvent = bookEvent;


/* NEWSLETTER */

document.getElementById('newsletterForm')
    ?.addEventListener('submit', e => {
        e.preventDefault();

        showToast('شكراً لاشتراكك في نشرتنا البريدية');
        e.target.reset();
    });

/* HEADER SCROLL */

const header = document.getElementById('header');
const backTop = document.getElementById('backTop');

window.addEventListener('scroll', () => {
    header?.classList.toggle('scrolled', window.scrollY > 20);
    backTop?.classList.toggle('show', window.scrollY > 450);
}, {
    passive: true
});

backTop?.addEventListener('click', () => {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
});

/* MOUSE DRAG */

/* MOUSE DRAG */

document.querySelectorAll(
    '.categories, .events-grid, .cities-grid'
).forEach(slider => {

    let isDown = false;
    let startX = 0;
    let scrollStart = 0;
    let moved = false;

    slider.addEventListener('mousedown', e => {
        if (e.button !== 0) return;

        if (e.target.closest('a, button')) return;

        isDown = true;
        moved = false;

        startX = e.pageX;
        scrollStart = slider.scrollLeft;

        slider.classList.add('dragging');
    });

    window.addEventListener('mousemove', e => {
        if (!isDown) return;

        const distance = e.pageX - startX;

        if (Math.abs(distance) > 5) {
            moved = true;
        }

        if (moved) {
            slider.scrollLeft = scrollStart - distance;
        }
    });

    window.addEventListener('mouseup', () => {
        isDown = false;
        slider.classList.remove('dragging');
    });

    slider.addEventListener('mouseleave', () => {
        isDown = false;
        slider.classList.remove('dragging');
    });

    slider.addEventListener('click', e => {
        if (!moved) return;

        e.preventDefault();
        e.stopPropagation();

        moved = false;
    }, true);

});

window.addEventListener('mousemove', e => {
    if (!isDown) return;

    const distance = e.pageX - startX;

    if (Math.abs(distance) > 5) moved = true;

    slider.scrollLeft = scrollStart - distance;
});

window.addEventListener('mouseup', () => {
    isDown = false;
    slider.classList.remove('dragging');
});

slider.addEventListener('mouseleave', () => {
    isDown = false;
    slider.classList.remove('dragging');
});

slider.addEventListener('click', e => {
    if (!moved) return;

    e.preventDefault();
    e.stopPropagation();

    moved = false;
}, true);
});

/* INITIALIZATION */

filterEvents();
updateFavorites();

/* =========================================
   PLATINUMLIST - AR / EN TRANSLATION
========================================= */



(() => {
    const translations = {
        'دعم العملاء': 'Customer Support',
        'العربية': 'Arabic',
        'الرئيسية': 'Home',
        'الفعاليات': 'Events',
        'الفنانون': 'Artists',
        'المدن': 'Cities',
        'التصنيفات': 'Categories',
        'عن المنصة': 'About Us',
        'مساعدة': 'Help',
        'تسجيل الدخول': 'Login',
        'فتح القائمة': 'Open Menu',
        'البحث': 'Search',
        'المفضلة': 'Favorites',
        'حسابي': 'My Account',
        'اكتشف عالم الترفيه': 'Discover Entertainment',
        'احجز تذاكرتك الآن': 'Book Your Tickets Now',
        'لأروع': 'For Amazing',
        'الفعاليات حول العالم': 'Events Around The World',
        'موسيقى، رياضة، مسرح، معارض، وتجارب استثنائية بانتظارك':
            'Music, sports, theatre, exhibitions and unforgettable experiences await you',
        'ابحث عن تجربتك القادمة': 'Find Your Next Experience',
        'ما الفعالية التي تبحث عنها؟': 'What event are you looking for?',
        'جميع المدن': 'All Cities',
        'بحث عن الفعاليات': 'Search Events',
        'اكتشف:': 'Discover:',
        'الكل': 'All',
        'فعاليات مميزة': 'Featured Events',
        'الفعاليات القادمة': 'Upcoming Events',
        'عرض الكل': 'View All',
        'احجز الآن': 'Book Now',
        'التذاكر قريباً': 'Tickets Coming Soon',
        'اكتشف أبرز الفنانين': 'Discover Top Artists',
        'جميع الفنانين': 'All Artists',
        'لا يوجد فنانون حالياً': 'No artists available',
        'اكتشف عالم الفعاليات مع PLATINUM EXPERIENCE':
            'Discover the world of events with PLATINUM EXPERIENCE',
        'تجربة حجز أسهل وأسرع أينما كنت':
            'An easier and faster booking experience wherever you are',
        'اكتشف الفعاليات حسب المدينة': 'Discover Events by City',
        'فعالية': 'Events',
        'روابط سريعة': 'Quick Links',
        'خدمة العملاء': 'Customer Service',
        'تواصل معنا': 'Contact Us',
        'الأسئلة الشائعة': 'Frequently Asked Questions',
        'شروط الاستخدام': 'Terms of Use',
        'سياسة الخصوصية': 'Privacy Policy',
        'اشترك في نشرتنا البريدية': 'Subscribe to Our Newsletter',
        'كن أول من يعرف عن الفعاليات والعروض الجديدة.':
            'Be the first to know about new events and offers.',
        'أدخل بريدك الإلكتروني': 'Enter Your Email',
        'اشترك': 'Subscribe',
        'وجهتك لاكتشاف أفضل الفعاليات والتجارب الترفيهية.':
            'Your destination for discovering the best events and entertainment experiences.',
        'احجز تذكرتك واستمتع بلحظات لا تنسى.':
            'Book your ticket and enjoy unforgettable moments.',
        'لا توجد فعاليات مطابقة لبحثك حالياً.':
            'No events match your search right now.',
        'لا توجد فعاليات مميزة حالياً':
            'No featured events available right now.',
        'سيتم عرض الفعاليات المميزة هنا قريباً.':
            'Featured events will appear here soon.',
        'لا توجد فعاليات قادمة حالياً':
            'No upcoming events available right now.',
        'ترقبوا قريباً أجمل الفعاليات والتجارب.':
            'Stay tuned for exciting events and experiences.',
        'لا توجد مدن مضافة حالياً.':
            'No cities have been added yet.',
        'سيتم تفعيل تسجيل الدخول لاحقاً':
            'Login will be available soon',
        'تمت إزالة الفعالية من المفضلة':
            'Event removed from favorites',
        'تمت إضافة الفعالية للمفضلة':
            'Event added to favorites',
        'عرض الفعاليات المفضلة':
            'Showing favorite events',
        'شكراً لاشتراكك في نشرتنا البريدية':
            'Thank you for subscribing to our newsletter',
        'العودة للأعلى': 'Back to Top',
        'إضافة للمفضلة': 'Add to Favorites',
        'إزالة من المفضلة': 'Remove from Favorites'
    };

    const originalTexts = new WeakMap();

    let currentLanguage =
        localStorage.getItem('platinum_language') || 'ar';

    if (!['ar', 'en'].includes(currentLanguage)) {
        currentLanguage = 'ar';
    }

    const languageButton = document.getElementById('languageToggle');

    function translateTextNodes(language) {
        const walker = document.createTreeWalker(
            document.body,
            NodeFilter.SHOW_TEXT,
            {
                acceptNode(node) {
                    if (!node.nodeValue.trim()) {
                        return NodeFilter.FILTER_REJECT;
                    }

                    const parent = node.parentElement;

                    if (
                        !parent ||
                        ['SCRIPT', 'STYLE', 'NOSCRIPT'].includes(parent.tagName) ||
                        parent.closest('[data-ar][data-en]')
                    ) {
                        return NodeFilter.FILTER_REJECT;
                    }

                    return NodeFilter.FILTER_ACCEPT;
                }
            }
        );

        let node;

        while ((node = walker.nextNode())) {
            if (!originalTexts.has(node)) {
                originalTexts.set(node, node.nodeValue);
            }

            const original = originalTexts.get(node);
            const clean = original.trim();

            if (language === 'en' && translations[clean]) {
                const leading = original.match(/^\s*/)?.[0] || '';
                const trailing = original.match(/\s*$/)?.[0] || '';

                node.nodeValue =
                    leading + translations[clean] + trailing;
            } else {
                node.nodeValue = original;
            }
        }
    }

    // ترجمة البيانات القادمة من قاعدة البيانات
    function translateDatabaseContent(language) {
        document.querySelectorAll('[data-ar][data-en]').forEach(element => {
            const arabic = element.dataset.ar || '';
            const english = element.dataset.en || arabic;

            element.textContent =
                language === 'en' ? english : arabic;
        });
    }

    // ترجمة أسماء الفعاليات مع الاحتفاظ ببيانات البحث
    function translateEventTitles(language) {
        document.querySelectorAll('.event-card').forEach(card => {
            const title = card.querySelector('.event-title');

            if (title) {
                const arabic = title.dataset.ar || '';
                const english = title.dataset.en || arabic;

                title.textContent =
                    language === 'en' ? english : arabic;
            }
        });
    }

    function translateAttributes(language) {
        const attributeTranslations = {
            'ما الفعالية التي تبحث عنها؟': 'What event are you looking for?',
            'أدخل بريدك الإلكتروني': 'Enter Your Email',
            'فتح القائمة': 'Open Menu',
            'العودة للأعلى': 'Back to Top',
            'إضافة للمفضلة': 'Add to Favorites',
            'البحث': 'Search',
            'حسابي': 'My Account'
        };

        document.querySelectorAll('[placeholder]').forEach(element => {
            if (!element.dataset.originalPlaceholder) {
                element.dataset.originalPlaceholder =
                    element.getAttribute('placeholder') || '';
            }

            const original = element.dataset.originalPlaceholder;

            element.setAttribute(
                'placeholder',
                language === 'en'
                    ? (attributeTranslations[original] || original)
                    : original
            );
        });

        document.querySelectorAll('[aria-label]').forEach(element => {
            if (!element.dataset.originalAria) {
                element.dataset.originalAria =
                    element.getAttribute('aria-label') || '';
            }

            const original = element.dataset.originalAria;

            element.setAttribute(
                'aria-label',
                language === 'en'
                    ? (attributeTranslations[original] || original)
                    : original
            );
        });
    }

    // ترجمة أزرار اقتراحات البحث
    function translateSearchSuggestions(language) {
        document.querySelectorAll('[data-search]').forEach(button => {
            const arabic = button.dataset.search || '';
            const english = button.dataset.searchEn || arabic;

            button.textContent =
                language === 'en' ? english : arabic;
        });
    }

    // ترجمة المدن في قائمة البحث
    function translateCityOptions(language) {
        document.querySelectorAll('#cityFilter option[data-ar]').forEach(option => {
            option.textContent =
                language === 'en'
                    ? (option.dataset.en || option.dataset.ar)
                    : option.dataset.ar;
        });
    }

    function setLanguage(language) {
        if (!['ar', 'en'].includes(language)) return;

        currentLanguage = language;

        localStorage.setItem('platinum_language', language);

        document.documentElement.lang = language;
        document.documentElement.dir =
            language === 'ar' ? 'rtl' : 'ltr';

        if (languageButton) {
            languageButton.textContent =
                language === 'ar' ? 'EN' : 'AR';

            languageButton.setAttribute(
                'aria-label',
                language === 'ar'
                    ? 'Switch to English'
                    : 'التبديل إلى العربية'
            );
        }

        translateTextNodes(language);
        translateDatabaseContent(language);
        translateEventTitles(language);
        translateAttributes(language);
        translateSearchSuggestions(language);
        translateCityOptions(language);

        if (typeof window.applyEventFilters === 'function') {
            window.applyEventFilters();
        }
    }

    window.setPlatinumLanguage = setLanguage;

    languageButton?.addEventListener('click', () => {
        setLanguage(currentLanguage === 'ar' ? 'en' : 'ar');
    });

    setLanguage(currentLanguage);
})();


