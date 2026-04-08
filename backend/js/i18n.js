// i18n.js — Bilingual translation system
var I18N = (function() {
    var lang = 'en';

    var translations = {
        // Navbar
        'Home': 'الرئيسية',
        'Explore Map': 'استكشف الخريطة',
        'Timeline': 'الخط الزمني',
        'About': 'حول',
        'Favorites': 'المفضلة',
        'Settings': 'الإعدادات',
        'Admin Panel': 'لوحة التحكم',
        'Logout': 'تسجيل الخروج',
        'Login': 'دخول',
        'EN': 'EN',
        'عربي': 'عربي',
        'Switch to English': 'Switch to English',
        'التبديل للعربية': 'التبديل للعربية',

        // Home page
        'Jordan\'s Smart Tourism Platform': 'منصة الأردن السياحية الذكية',
        'Discover Jordan with <span>Dalili</span>': 'اكتشف الأردن مع <span>دليلي</span>',
        'Your intelligent guide to exploring the Hashemite Kingdom. Navigate historic sites, get AI-powered recommendations, and plan unforgettable journeys across Jordan.': 'دليلك الذكي لاستكشاف المملكة الأردنية الهاشمية. تصفح المواقع التاريخية، واحصل على توصيات مدعومة بالذكاء الاصطناعي، وخطط لرحلات لا تُنسى عبر الأردن.',
        'Explore the Map': 'استكشف الخريطة',
        'Learn More': 'اعرف المزيد',
        'Tourist Destinations': 'وجهة سياحية',
        'AI': 'ذكاء',
        'Powered Assistant': 'مساعد اصطناعي',
        'Languages Supported': 'لغات مدعومة',
        'Why Choose Dalili?': 'لماذا تختار دليلي؟',
        'A smart tourism platform that brings together maps, AI, and culture': 'منصة سياحية ذكية تجمع بين الخرائط والذكاء الاصطناعي والثقافة',
        'Interactive Maps': 'خرائط تفاعلية',
        'Explore Jordan\'s tourist attractions with Google Maps integration, markers, directions and real-time navigation.': 'استكشف المعالم السياحية في الأردن من خلال خرائط جوجل التفاعلية مع العلامات والاتجاهات والملاحة الفورية.',
        'AI Assistant': 'المساعد الذكي',
        'Meet Abu Mahmoud, your virtual tour guide. Ask about any place in Arabic or English and get smart recommendations.': 'تعرّف على أبو محمود، مرشدك السياحي الافتراضي. اسأله عن أي مكان بالعربية أو الإنجليزية واحصل على توصيات ذكية.',
        'Secure Platform': 'منصة آمنة',
        'Your data is protected with secure protocols and encrypted communication to ensure a safe browsing experience.': 'بياناتك محمية ببروتوكولات أمان واتصالات مشفرة لضمان تجربة تصفح آمنة.',
        'Bilingual Support': 'دعم ثنائي اللغة',
        'Fully supports both Arabic and English to help local and international tourists explore Jordan comfortably.': 'يدعم اللغتين العربية والإنجليزية بالكامل لمساعدة السياح المحليين والدوليين على استكشاف الأردن بسهولة.',
        'Popular Destinations': 'وجهات شائعة',
        'Discover some of Jordan\'s most iconic and breathtaking locations': 'اكتشف أشهر وأجمل المواقع في الأردن',
        'View on Map': 'عرض على الخريطة',
        'Explore All Destinations': 'استكشف جميع الوجهات',
        'Ready to Explore Jordan?': 'مستعد لاستكشاف الأردن؟',
        'Start your journey with Dalili and discover the wonders of the Hashemite Kingdom with the help of AI.': 'ابدأ رحلتك مع دليلي واكتشف عجائب المملكة الأردنية الهاشمية بمساعدة الذكاء الاصطناعي.',
        'Open the Map': 'افتح الخريطة',
        'Create Account': 'إنشاء حساب',

        // Login/Register
        'Welcome Back': 'مرحباً بعودتك',
        'Sign in to access your Dalili account': 'سجّل دخولك للوصول إلى حسابك في دليلي',
        'Email Address': 'البريد الإلكتروني',
        'your@email.com': 'بريدك@email.com',
        'Password': 'كلمة المرور',
        'Enter your password': 'أدخل كلمة المرور',
        'Sign In': 'تسجيل الدخول',
        'Don\'t have an account?': 'ليس لديك حساب؟',
        'Create one': 'أنشئ حساباً',
        'Join Dalili and start exploring Jordan': 'انضم إلى دليلي وابدأ استكشاف الأردن',
        'Full Name': 'الاسم الكامل',
        'Your full name': 'اسمك الكامل',
        'At least 6 characters': '6 أحرف على الأقل',
        'Confirm Password': 'تأكيد كلمة المرور',
        'Repeat your password': 'أعد كلمة المرور',
        'Already have an account?': 'لديك حساب بالفعل؟',
        'Sign in': 'سجّل دخولك',

        // Map
        'Places': 'الأماكن',
        'Search for a place...': 'ابحث عن مكان...',
        'All': 'الكل',
        'Historical': 'تاريخي',
        'Nature': 'طبيعة',
        'Religious': 'ديني',
        'Adventure': 'مغامرات',
        'Get Directions': 'الاتجاهات',
        'Save': 'حفظ',

        // Timeline
        'Jordan Through Time': 'الأردن عبر الزمن',
        'A journey through the ages — explore the rich history of Jordan\'s most iconic destinations': 'رحلة عبر العصور — استكشف التاريخ الغني لأشهر وجهات الأردن',
        'Ancient': 'قديم',

        // Favorites
        'My Favorites': 'مفضلاتي',
        'Your personal collection of Jordan\'s best destinations': 'مجموعتك الشخصية من أفضل وجهات الأردن',
        'saved places': 'مكان محفوظ',
        'No favorites yet': 'لا توجد مفضلات بعد',
        'Discover amazing places across Jordan and save the ones you love. They\'ll appear right here for easy access.': 'اكتشف أماكن مذهلة في جميع أنحاء الأردن واحفظ الأماكن التي تحبها. ستظهر هنا للوصول السريع.',
        'View Timeline': 'شاهد الخط الزمني',
        'Remove': 'إزالة',
        'Remove this place from your favorites?': 'إزالة هذا المكان من مفضلاتك؟',

        // Settings
        'Account Settings': 'إعدادات الحساب',
        'Manage your profile and security preferences': 'إدارة ملفك الشخصي وتفضيلات الأمان',
        'Profile Information': 'معلومات الملف الشخصي',
        'Save Changes': 'حفظ التغييرات',
        'Change Password': 'تغيير كلمة المرور',
        'Current Password': 'كلمة المرور الحالية',
        'Enter current password': 'أدخل كلمة المرور الحالية',
        'New Password': 'كلمة المرور الجديدة',
        'Confirm New Password': 'تأكيد كلمة المرور الجديدة',
        'Repeat new password': 'أعد كلمة المرور الجديدة',
        'Account Info': 'معلومات الحساب',
        'Member since': 'عضو منذ',
        'Role': 'الدور',

        // Admin
        'Manage places, users, and site content': 'إدارة الأماكن والمستخدمين ومحتوى الموقع',
        'Dashboard': 'لوحة القيادة',
        'Users': 'المستخدمين',
        'Total Places': 'إجمالي الأماكن',
        'Registered Users': 'المستخدمين المسجلين',
        'Total Favorites': 'إجمالي المفضلة',
        'Recent Users': 'المستخدمين الجدد',
        'Name': 'الاسم',
        'Email': 'البريد',
        'Joined': 'انضم',
        'Manage Places': 'إدارة الأماكن',
        'Add Place': 'إضافة مكان',
        'City': 'المدينة',
        'Category': 'التصنيف',
        'Coords': 'الإحداثيات',
        'Actions': 'إجراءات',
        'Add New Place': 'إضافة مكان جديد',
        'Edit Place': 'تعديل المكان',
        'Place ID (slug)': 'معرف المكان',
        'Name (English)': 'الاسم (إنجليزي)',
        'Name (Arabic)': 'الاسم (عربي)',
        'City (English)': 'المدينة (إنجليزي)',
        'City (Arabic)': 'المدينة (عربي)',
        'Category (Arabic)': 'التصنيف (عربي)',
        'Latitude': 'خط العرض',
        'Longitude': 'خط الطول',
        'Year Established': 'سنة التأسيس',
        'Era': 'الحقبة',
        'Era (Arabic)': 'الحقبة (عربي)',
        'Image URL': 'رابط الصورة',
        'Description (English)': 'الوصف (إنجليزي)',
        'Description (Arabic)': 'الوصف (عربي)',
        'Cancel': 'إلغاء',
        'Manage Users': 'إدارة المستخدمين',
        'Edit User': 'تعديل المستخدم',
        'New Password (leave empty to keep current)': 'كلمة مرور جديدة (اتركها فارغة للإبقاء على الحالية)',
        'Optional': 'اختياري',
        'User': 'مستخدم',
        'Admin': 'مدير',
        'Delete this place?': 'حذف هذا المكان؟',
        'Delete this user?': 'حذف هذا المستخدم؟',

        // About
        'About Dalili': 'حول دليلي',
        'An intelligent tourism platform built to help visitors discover the beauty of Jordan': 'منصة سياحية ذكية صُمّمت لمساعدة الزوار على اكتشاف جمال الأردن',
        'What is Dalili?': 'ما هو دليلي؟',
        'Dalili (meaning "My Guide" in Arabic) is a web-based tourism platform designed to enhance visitors\' experiences in Jordan. The platform provides an interactive map with detailed information about tourist attractions, an AI-powered virtual assistant named "Abu Mahmoud," and a secure, user-friendly interface.': 'دليلي (تعني "مرشدي" بالعربية) هو منصة سياحية إلكترونية مصممة لتحسين تجارب الزوار في الأردن. توفر المنصة خريطة تفاعلية مع معلومات تفصيلية عن المعالم السياحية، ومساعداً افتراضياً مدعوماً بالذكاء الاصطناعي يُدعى "أبو محمود"، وواجهة آمنة وسهلة الاستخدام.',
        'The project was developed as a graduation project at Mutah University, Faculty of Information Technology. It aims to solve the problem of fragmented tourism information by providing a single, intelligent platform where tourists can explore attractions, get directions, receive personalized recommendations, and interact with an AI assistant in both Arabic and English.': 'تم تطوير المشروع كمشروع تخرج في جامعة مؤتة، كلية تكنولوجيا المعلومات. يهدف إلى حل مشكلة تشتت المعلومات السياحية من خلال توفير منصة واحدة ذكية يمكن للسياح من خلالها استكشاف المعالم والحصول على الاتجاهات وتلقي توصيات مخصصة والتفاعل مع مساعد ذكاء اصطناعي بالعربية والإنجليزية.',
        'Dalili integrates Google Maps API for geographic visualization and navigation, and Google Gemini AI for natural-language processing to power the Abu Mahmoud virtual assistant. The platform is built with modern web technologies and follows security best practices to protect user data.': 'يدمج دليلي واجهة برمجة تطبيقات خرائط جوجل للتصور الجغرافي والتنقل، وذكاء جوجل جيميناي الاصطناعي لمعالجة اللغة الطبيعية لتشغيل المساعد الافتراضي أبو محمود. المنصة مبنية بتقنيات ويب حديثة وتتبع أفضل ممارسات الأمان لحماية بيانات المستخدم.',
        'Technology Stack': 'التقنيات المستخدمة',
        'Built using modern and reliable web technologies chosen for performance, security, and ease of integration.': 'مبنية باستخدام تقنيات ويب حديثة وموثوقة اختيرت للأداء والأمان وسهولة التكامل.',
        'Semantic page structure': 'بنية صفحات دلالية',
        'Responsive styling and layout': 'تنسيق وتخطيط متجاوب',
        'Interactive UI and API calls': 'واجهة تفاعلية واستدعاءات API',
        'Server-side logic and security': 'منطق الخادم والأمان',
        'Google Maps API': 'واجهة خرائط جوجل',
        'Interactive maps and navigation': 'خرائط تفاعلية وتنقل',
        'Gemini AI API': 'واجهة جيميناي الذكية',
        'AI assistant and recommendations': 'مساعد ذكي وتوصيات',
        'User data and favorites storage': 'تخزين بيانات المستخدمين والمفضلة',
        'HTTPS / Security': 'HTTPS / الأمان',
        'Secure data transmission': 'نقل بيانات آمن',
        'Key Features': 'المميزات الرئيسية',
        'Search & Filter': 'البحث والتصفية',
        'Find attractions by name, category, or proximity. Filter results to match your interests.': 'ابحث عن المعالم بالاسم أو التصنيف أو القرب. صفّي النتائج لتتناسب مع اهتماماتك.',
        'Bilingual AI Chat': 'دردشة ذكية ثنائية اللغة',
        'Abu Mahmoud speaks Arabic and English, offering travel advice and cultural insights.': 'أبو محمود يتحدث العربية والإنجليزية، ويقدم نصائح السفر والمعلومات الثقافية.',
        'Save Favorites': 'حفظ المفضلة',
        'Create an account and save your favorite destinations for quick access later.': 'أنشئ حساباً واحفظ وجهاتك المفضلة للوصول السريع لاحقاً.',
        'Responsive Design': 'تصميم متجاوب',
        'Works seamlessly on desktops, tablets, and mobile phones.': 'يعمل بسلاسة على أجهزة الكمبيوتر والأجهزة اللوحية والهواتف المحمولة.',
        'Our Team': 'فريقنا',
        'Developed by students at the Faculty of Information Technology, Mutah University': 'تم تطويره من قبل طلاب كلية تكنولوجيا المعلومات، جامعة مؤتة',
        'Wesam Abu-Nsair': 'وسام أبو نصير',
        'Project Manager & Developer': 'مدير المشروع ومطور',
        'Information Security': 'أمن المعلومات',
        'Abdalrahman Al-Majali': 'عبدالرحمن المجالي',
        'Backend Developer': 'مطور الخلفية',
        'Shahd Al-Salman': 'شهد السلمان',
        'Frontend Developer & UI/UX': 'مطورة الواجهة وتجربة المستخدم',
        'Computer Science': 'علم الحاسوب',
        'Esra\'a Al-Masoud': 'إسراء المسعود',
        'QA & Content Specialist': 'ضمان الجودة وأخصائية المحتوى',
        'Supervised By': 'بإشراف',
        'Prof Ahmad S. Tarawneh': 'أ.د. أحمد س. طراونة',
        'Project Supervisor': 'مشرف المشروع',
        'Faculty of Information Technology, Mutah University': 'كلية تكنولوجيا المعلومات، جامعة مؤتة',

        // Footer
        'Your intelligent guide to exploring Jordan\'s most beautiful destinations. Powered by AI and interactive maps.': 'دليلك الذكي لاستكشاف أجمل وجهات الأردن. مدعوم بالذكاء الاصطناعي والخرائط التفاعلية.',
        'Quick Links': 'روابط سريعة',
        'About Dalili': 'حول دليلي',
        'Popular Destinations': 'وجهات شائعة',
        'Petra': 'البتراء',
        'Wadi Rum': 'وادي رم',
        'Dead Sea': 'البحر الميت',
        'Jerash': 'جرش',
        'Contact': 'تواصل',
        'Mutah University, Karak': 'جامعة مؤتة، الكرك',
        'Karak, Jordan': 'الكرك، الأردن',
        'Mutah University. All rights reserved.': 'جامعة مؤتة. جميع الحقوق محفوظة.',
        'Faculty of Information Technology - Graduation Project': 'كلية تكنولوجيا المعلومات - مشروع تخرج',

        // Chat
        'Chat with Abu Mahmoud': 'تحدث مع أبو محمود',
        'Abu Mahmoud': 'أبو محمود',
        'AI Tourism Guide': 'مرشد سياحي ذكي',
        'Minimize': 'تصغير',
        'Close': 'إغلاق',
        'What are the best places to visit in Jordan?': 'ما هي أفضل الأماكن للزيارة في الأردن؟',
        'Best places to visit': 'أفضل الأماكن',
        'Tell me about Petra': 'أخبرني عن البتراء',
        'About Petra': 'عن البتراء',
        'Best food in Jordan?': 'أفضل الأكلات الأردنية؟',
        'Local food': 'الأكل المحلي',
        'Ask Abu Mahmoud anything...': 'اسأل أبو محمود أي شيء...',
        'Ahlan wa sahlan! I\'m Abu Mahmoud, your virtual guide to Jordan. Ask me anything about tourist places, history, food, or travel tips! 🇯🇴': 'أهلاً وسهلاً! أنا أبو محمود، مرشدك الافتراضي في الأردن. اسألني عن أي مكان سياحي أو تاريخ أو طعام أو نصائح سفر! 🇯🇴',
        'You': 'أنت',

        // Welcome
        'Welcome to Jordan': 'مرحباً بك في الأردن',
        'YOUR GUIDE TO JORDAN': 'دليلك إلى الأردن',
        'Start the Journey': 'ابدأ الرحلة',
        'Dalili': 'دليلي',
        'Discover the beauty of the Hashemite Kingdom — from the rose-red city of Petra to the golden sands of Wadi Rum, let Dalili guide your unforgettable journey.': 'اكتشف جمال المملكة الأردنية الهاشمية — من البتراء الوردية إلى رمال وادي رم الذهبية، دع دليلي يقودك في رحلة لا تُنسى.',

        // Misc
        'Please fill in all fields.': 'يرجى ملء جميع الحقول.',
        'City': 'مدينة'
    };

    function setLang(l) {
        lang = l;
        document.documentElement.lang = l;
        document.documentElement.dir = l === 'ar' ? 'rtl' : 'ltr';
    }

    function t(en, ar) {
        if (ar !== undefined) {
            return lang === 'ar' ? ar : en;
        }
        if (lang === 'ar' && translations[en]) {
            return translations[en];
        }
        return en;
    }

    function isArabic() {
        return lang === 'ar';
    }

    function getLang() {
        return lang;
    }

    return {
        setLang: setLang,
        t: t,
        isArabic: isArabic,
        getLang: getLang
    };
})();
