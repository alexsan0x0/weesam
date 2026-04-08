@extends('layouts.app')

@section('title', t('Explore Map', 'استكشف الخريطة'))

@push('styles')
<style>
/* ===== MAP PAGE LAYOUT ===== */
.map-page { display: flex; height: calc(100vh - 70px); overflow: hidden; position: relative; }

/* ===== SIDEBAR ===== */
.map-sidebar {
    width: 540px; min-width: 540px;
    background: #f8f8fa;
    display: flex; flex-direction: column;
    z-index: 10;
    border-right: 1px solid #eee;
}
[dir="rtl"] .map-sidebar { border-right: none; border-left: 1px solid #eee; }

/* -- Search Header (always visible at top) -- */
.sb-top {
    background: #fff;
    padding: 14px 16px 0;
    flex-shrink: 0;
}
.sb-search {
    display: flex; align-items: center;
    background: #f2f2f5; border-radius: 12px;
    padding: 0 14px; gap: 10px;
    transition: all 0.25s;
    border: 2px solid transparent;
}
.sb-search:focus-within {
    background: #fff;
    border-color: #C0392B;
    box-shadow: 0 0 0 4px rgba(192,57,43,0.07);
}
.sb-search i.search-icon { color: #bbb; font-size: 0.85rem; flex-shrink: 0; transition: color 0.2s; }
.sb-search:focus-within i.search-icon { color: #C0392B; }
.sb-search input {
    flex: 1; border: none; background: none; outline: none;
    padding: 12px 0; font-size: 0.88rem; font-family: inherit;
    color: #333; font-weight: 500;
}
.sb-search input::placeholder { color: #bbb; font-weight: 400; }
.sb-search .search-clear {
    background: none; border: none; cursor: pointer;
    color: #ccc; font-size: 0.8rem; padding: 4px;
    display: none; transition: color 0.2s;
}
.sb-search .search-clear:hover { color: #C0392B; }
.sb-search .search-clear.visible { display: block; }

/* -- Category pills -- */
.sb-filters {
    display: flex; gap: 6px; padding: 10px 0 12px;
    overflow-x: auto; scrollbar-width: none;
    -webkit-overflow-scrolling: touch;
}
.sb-filters::-webkit-scrollbar { display: none; }
.filter-chip {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 6px 14px; border-radius: 20px;
    border: none; background: #eeeef1;
    font-size: 0.76rem; cursor: pointer; font-weight: 600;
    transition: all 0.2s; color: #777;
    white-space: nowrap; flex-shrink: 0;
}
.filter-chip i { font-size: 0.7rem; }
.filter-chip:hover { background: #e4dbd9; color: #C0392B; }
.filter-chip.active {
    background: #C0392B; color: #fff;
    box-shadow: 0 2px 10px rgba(192,57,43,0.2);
}

/* -- Tabs -- */
.sb-tabs {
    display: flex; background: #fff;
    border-top: 1px solid #f0f0f0;
    flex-shrink: 0;
}
.sb-tab {
    flex: 1; display: flex; flex-direction: column;
    align-items: center; gap: 3px;
    padding: 10px 4px 8px; border: none; background: none;
    font-size: 0.7rem; font-weight: 600; color: #b0b0b0;
    cursor: pointer; transition: all 0.2s; position: relative;
}
.sb-tab i { font-size: 1rem; }
.sb-tab::after {
    content: ''; position: absolute; top: 0; left: 20%; right: 20%;
    height: 2.5px; border-radius: 0 0 3px 3px;
    background: transparent; transition: background 0.2s;
}
.sb-tab.active { color: #C0392B; }
.sb-tab.active::after { background: #C0392B; }
.sb-tab:hover { color: #C0392B; }

/* -- Panels -- */
.sb-panel { display: none; flex: 1; overflow-y: auto; flex-direction: column; }
.sb-panel.active { display: flex; }

/* -- Place cards -- */
.sb-places { flex: 1; overflow-y: auto; padding: 8px 10px; }
.sb-places::-webkit-scrollbar { width: 3px; }
.sb-places::-webkit-scrollbar-thumb { background: #ddd; border-radius: 3px; }
.sb-places::-webkit-scrollbar-track { background: transparent; }

.places-empty { text-align: center; padding: 50px 20px; color: #ccc; }
.places-empty i { font-size: 2.2rem; margin-bottom: 10px; display: block; opacity: 0.4; }
.places-empty p { font-size: 0.88rem; margin: 0; }

@keyframes cardSlideIn {
    from { opacity: 0; transform: translateY(6px); }
    to { opacity: 1; transform: translateY(0); }
}

.place-card {
    display: flex; margin-bottom: 6px;
    border-radius: 12px; overflow: hidden;
    background: #fff; cursor: pointer;
    transition: all 0.2s; position: relative;
    animation: cardSlideIn 0.3s ease both;
    box-shadow: 0 1px 3px rgba(0,0,0,0.04);
}
.place-card:hover {
    box-shadow: 0 6px 20px rgba(0,0,0,0.08);
    transform: translateY(-1px);
}

.place-card-img {
    width: 110px; min-width: 110px;
    position: relative; overflow: hidden; flex-shrink: 0;
}
.place-card-img img {
    width: 100%; height: 100%; min-height: 110px;
    object-fit: cover; display: block;
    transition: transform 0.4s;
}
.place-card:hover .place-card-img img { transform: scale(1.06); }

.place-card-cat {
    position: absolute; top: 6px; left: 6px;
    color: #fff; font-size: 0.58rem; font-weight: 700;
    padding: 2px 8px; border-radius: 6px;
    text-transform: uppercase; letter-spacing: 0.3px;
    display: flex; align-items: center; gap: 3px;
    backdrop-filter: blur(6px); background: rgba(0,0,0,0.45);
}
[dir="rtl"] .place-card-cat { left: auto; right: 6px; }
.place-card-cat i { font-size: 0.5rem; }

.place-card-rating {
    position: absolute; bottom: 6px; right: 6px;
    background: rgba(0,0,0,0.55); backdrop-filter: blur(6px);
    color: #fff; font-size: 0.7rem; font-weight: 700;
    padding: 2px 7px; border-radius: 6px;
    display: flex; align-items: center; gap: 3px;
}
[dir="rtl"] .place-card-rating { right: auto; left: 6px; }
.place-card-rating i { color: #F39C12; font-size: 0.6rem; }

.place-card-body {
    flex: 1; padding: 10px 12px; display: flex;
    flex-direction: column; justify-content: center; min-width: 0;
}
.place-card-top h4 {
    margin: 0; font-size: 0.88rem; font-weight: 700;
    color: #222; line-height: 1.2;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.place-card-city {
    font-size: 0.7rem; color: #aaa; font-weight: 500;
    display: flex; align-items: center; gap: 4px; margin-top: 3px;
}
.place-card-city i { font-size: 0.58rem; color: #C0392B; }
.place-card-desc {
    margin: 5px 0 0; font-size: 0.74rem; color: #999; line-height: 1.4;
    display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;
    overflow: hidden;
}
.place-card-footer {
    display: flex; align-items: center; gap: 6px; flex-wrap: wrap; margin-top: 6px;
}
.place-rating-mini { display: flex; align-items: center; gap: 3px; }
.place-rating-mini .rating-num { font-size: 0.72rem; font-weight: 800; color: #222; }
.place-rating-mini .stars { color: #F39C12; font-size: 0.58rem; display: flex; gap: 1px; }
.place-rating-mini .rating-text { font-size: 0.65rem; color: #bbb; }
.place-distance {
    font-size: 0.68rem; color: #27AE60; font-weight: 600;
    display: inline-flex; align-items: center; gap: 3px;
    background: #f0fdf4; padding: 2px 7px; border-radius: 5px;
}
.place-distance i { font-size: 0.55rem; }
.recommended-badge {
    display: inline-flex; align-items: center; gap: 3px;
    font-size: 0.6rem; padding: 2px 7px; border-radius: 5px;
    background: #FFF3E0; color: #E67E22; font-weight: 700;
}

/* -- Near Me panel -- */
.nearme-banner {
    padding: 16px 18px; margin: 12px; border-radius: 12px;
    background: linear-gradient(135deg, #27AE60, #2ECC71);
    color: #fff; text-align: center; cursor: pointer;
    transition: all 0.2s; font-weight: 600; font-size: 0.85rem;
    box-shadow: 0 4px 14px rgba(39,174,96,0.18);
}
.nearme-banner:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(39,174,96,0.25); }
.nearme-banner i { margin-right: 6px; }
[dir="rtl"] .nearme-banner i { margin-right: 0; margin-left: 6px; }
.nearme-status {
    padding: 10px 16px; font-size: 0.82rem; color: #555;
    text-align: center; background: #f0fdf4; border-bottom: 1px solid #d4edda;
}
.nearme-status i { color: #27AE60; }

/* ===== LOCATION BUTTON ===== */
.loc-btn {
    position: absolute; bottom: 100px; right: 16px; z-index: 15;
    width: 48px; height: 48px; border-radius: 14px;
    background: #fff; border: none;
    box-shadow: 0 4px 16px rgba(0,0,0,0.12);
    cursor: pointer; display: flex; align-items: center; justify-content: center;
    font-size: 1.2rem; color: #27AE60; transition: all 0.2s;
}
[dir="rtl"] .loc-btn { right: auto; left: 16px; }
.loc-btn:hover { background: #27AE60; color: #fff; transform: translateY(-2px); box-shadow: 0 6px 24px rgba(39,174,96,0.3); }
.loc-btn.tracking { background: #27AE60; color: #fff; animation: locPulse 2s infinite; }
@keyframes locPulse { 0%, 100% { box-shadow: 0 0 0 0 rgba(39,174,96,0.4); } 50% { box-shadow: 0 0 0 14px rgba(39,174,96,0); } }

/* ===== MAP CONTROLS OVERRIDE ===== */
.gm-bundled-control .gmnoprint { border-radius: 12px !important; overflow: hidden !important; }

/* ===== MOBILE ===== */
@media (max-width: 768px) {
    .map-page { flex-direction: column; }
    .map-sidebar { width: 100%; min-width: 100%; max-height: 45vh; }
    .map-container { min-height: 55vh; }
    .loc-btn { bottom: 80px; }
    .map-place-detail { border-radius: 16px 16px 0 0; padding: 20px 20px; }
    .sb-top { padding: 10px 12px 0; }
    .sb-places { padding: 6px 8px; }
}
</style>
@endpush

@section('content')
    <div class="map-page">
        <div class="map-sidebar">
            {{-- Search + Filters (always visible) --}}
            <div class="sb-top">
                <div class="sb-search">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" id="searchInput" placeholder="{{ t('Search places, cities...', 'ابحث عن أماكن، مدن...') }}">
                    <button class="search-clear" id="searchClear" onclick="clearSearch()"><i class="fas fa-times"></i></button>
                </div>
                <div class="sb-filters" id="categoryFilters">
                    <button class="filter-chip active" data-category="all"><i class="fas fa-globe-americas"></i> {{ t('All', 'الكل') }}</button>
                    <button class="filter-chip" data-category="Historical"><i class="fas fa-landmark"></i> {{ t('Historical', 'تاريخي') }}</button>
                    <button class="filter-chip" data-category="Nature"><i class="fas fa-leaf"></i> {{ t('Nature', 'طبيعة') }}</button>
                    <button class="filter-chip" data-category="Religious"><i class="fas fa-mosque"></i> {{ t('Religious', 'ديني') }}</button>
                    <button class="filter-chip" data-category="Adventure"><i class="fas fa-hiking"></i> {{ t('Adventure', 'مغامرات') }}</button>
                </div>
            </div>

            {{-- Tabs (bottom of header area) --}}
            <div class="sb-tabs">
                <button class="sb-tab active" data-panel="places"><i class="fas fa-th-large"></i> {{ t('Places', 'الأماكن') }}</button>
                <button class="sb-tab" data-panel="nearme"><i class="fas fa-location-arrow"></i> {{ t('Near Me', 'قريب مني') }}</button>
                @auth
                <button class="sb-tab" data-panel="recommended"><i class="fas fa-magic"></i> {{ t('For You', 'لك') }}</button>
                @endauth
            </div>

            {{-- Places panel --}}
            <div class="sb-panel active" id="panel-places">
                <div class="sb-places" id="placesList"></div>
            </div>

            {{-- Near Me panel --}}
            <div class="sb-panel" id="panel-nearme">
                <div class="nearme-banner" id="nearmeBtn" onclick="requestLocation()">
                    <i class="fas fa-crosshairs"></i> {{ t('Tap to find places near your location', 'اضغط لإيجاد أماكن قريبة من موقعك') }}
                </div>
                <div class="nearme-status" id="nearmeStatus" style="display:none;"></div>
                <div class="sb-places" id="nearbyPlacesList"></div>
            </div>

            {{-- Recommended panel --}}
            @auth
            <div class="sb-panel" id="panel-recommended">
                <div style="padding:12px 16px; background:#FFF8E1; font-size:0.82rem; color:#F57F17; display:flex; align-items:center; gap:8px;">
                    <i class="fas fa-magic"></i> {{ t('Based on your interests', 'بناءً على اهتماماتك') }}
                </div>
                <div class="sb-places" id="recommendedPlacesList">
                    <div style="text-align:center; padding:30px; color:#aaa;">
                        <i class="fas fa-spinner fa-spin" style="font-size:1.5rem;"></i>
                    </div>
                </div>
            </div>
            @endauth
        </div>

        <div class="map-container">
            <div id="googleMap"></div>

            <button class="loc-btn" id="locBtn" onclick="requestLocation()" title="{{ t('My Location', 'موقعي') }}">
                <i class="fas fa-crosshairs"></i>
            </button>

            <div class="map-place-detail" id="placeDetail">
                <button class="close-detail" id="closeDetail"><i class="fas fa-times"></i></button>
                <div class="detail-header">
                    <div style="flex:1;">
                        <h3 id="detailName"></h3>
                        <div class="detail-rating-summary" id="detailRatingSummary">
                            <span class="detail-rating-num" id="detailRatingNum"></span>
                            <span class="detail-stars" id="detailStars"></span>
                            <span class="detail-review-count" id="detailReviewCount"></span>
                        </div>
                    </div>
                </div>
                <p id="detailDesc"></p>
                <div class="detail-actions">
                    <a id="detailDirections" href="#" target="_blank" class="btn btn-primary btn-sm">
                        <i class="fas fa-directions"></i> {{ t('Get Directions', 'الاتجاهات') }}
                    </a>
                    @auth
                    <button id="detailFavorite" class="btn btn-accent btn-sm" onclick="toggleFavorite()">
                        <i class="fas fa-heart"></i> {{ t('Save', 'حفظ') }}
                    </button>
                    @endauth
                </div>

                @auth
                <div class="reviews-section">
                    <h4><i class="fas fa-comments"></i> {{ t('Reviews', 'المراجعات') }}</h4>
                    <div class="review-form" id="reviewForm">
                        <div class="star-rating-input" id="starRatingInput">
                            <i class="fas fa-star" data-val="1"></i>
                            <i class="fas fa-star" data-val="2"></i>
                            <i class="fas fa-star" data-val="3"></i>
                            <i class="fas fa-star" data-val="4"></i>
                            <i class="fas fa-star" data-val="5"></i>
                        </div>
                        <textarea class="review-textarea" id="reviewComment" placeholder="{{ t('Share your experience...', 'شاركنا تجربتك...') }}"></textarea>
                        <button class="btn btn-primary btn-sm" style="margin-top:8px;" onclick="submitReview()">
                            <i class="fas fa-paper-plane"></i> {{ t('Submit Review', 'إرسال المراجعة') }}
                        </button>
                    </div>
                    <div id="reviewsList"></div>
                </div>
                @endauth

                @guest
                <div class="reviews-section">
                    <h4><i class="fas fa-comments"></i> {{ t('Reviews', 'المراجعات') }}</h4>
                    <p style="font-size:0.85rem; color:#888;">{{ t('Log in to leave a review.', 'سجّل الدخول لترك مراجعة.') }}</p>
                    <div id="reviewsList"></div>
                </div>
                @endguest
            </div>
        </div>
    </div>

    <input type="hidden" id="selectedPlace" value="{{ e($selectedPlace ?? '') }}">
    <input type="hidden" id="isLoggedIn" value="{{ Auth::check() ? '1' : '0' }}">
@endsection

@push('scripts')
    <script src="{{ asset('js/map.js') }}"></script>
    <script src="https://maps.googleapis.com/maps/api/js?key={{ $googleMapsApiKey }}&callback=initMap" async defer></script>
@endpush
