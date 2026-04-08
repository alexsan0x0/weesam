<footer class="site-footer">
    <div class="footer-container">
        <div class="footer-top">
            <div class="footer-brand">
                <a href="{{ route('home') }}" class="footer-logo">
                    <i class="fas fa-compass"></i>
                    <span>Dalili</span>
                </a>
                <p>{{ t('Your intelligent guide to exploring Jordan\'s most beautiful destinations. Powered by AI and interactive maps.', 'دليلك الذكي لاستكشاف أجمل وجهات الأردن. مدعوم بالذكاء الاصطناعي والخرائط التفاعلية.') }}</p>
            </div>

            <div class="footer-links">
                <h4>{{ t('Quick Links', 'روابط سريعة') }}</h4>
                <ul>
                    <li><a href="{{ route('home') }}">{{ t('Home', 'الرئيسية') }}</a></li>
                    <li><a href="{{ route('map') }}">{{ t('Explore Map', 'استكشف الخريطة') }}</a></li>
                    <li><a href="{{ route('timeline') }}">{{ t('Timeline', 'الخط الزمني') }}</a></li>
                    <li><a href="{{ route('about') }}">{{ t('About Dalili', 'حول دليلي') }}</a></li>
                </ul>
            </div>

            <div class="footer-links">
                <h4>{{ t('Popular Destinations', 'وجهات شائعة') }}</h4>
                <ul>
                    <li><a href="{{ route('map', ['place' => 'petra']) }}">{{ t('Petra', 'البتراء') }}</a></li>
                    <li><a href="{{ route('map', ['place' => 'wadi-rum']) }}">{{ t('Wadi Rum', 'وادي رم') }}</a></li>
                    <li><a href="{{ route('map', ['place' => 'dead-sea']) }}">{{ t('Dead Sea', 'البحر الميت') }}</a></li>
                    <li><a href="{{ route('map', ['place' => 'jerash']) }}">{{ t('Jerash', 'جرش') }}</a></li>
                </ul>
            </div>

            <div class="footer-links">
                <h4>{{ t('Contact', 'تواصل') }}</h4>
                <ul>
                    <li><i class="fas fa-university"></i> {{ t('Mutah University, Karak', 'جامعة مؤتة، الكرك') }}</li>
                    <li><i class="fas fa-envelope"></i> dalili@mutah.edu.jo</li>
                    <li><i class="fas fa-map-marker-alt"></i> {{ t('Karak, Jordan', 'الكرك، الأردن') }}</li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; {{ date('Y') }} Dalili - {{ t('Mutah University. All rights reserved.', 'جامعة مؤتة. جميع الحقوق محفوظة.') }}</p>
            <p class="footer-credits">{{ t('Faculty of Information Technology - Graduation Project', 'كلية تكنولوجيا المعلومات - مشروع تخرج') }}</p>
        </div>
    </div>
</footer>
