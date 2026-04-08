@extends('layouts.app')

@section('title', t('Favorites', 'المفضلة'))

@section('content')
    @php $favCount = $favorites->count(); @endphp
    <div class="favorites-page">
        <div class="fav-hero">
            <div class="fav-hero-content">
                <div class="fav-hero-icon"><i class="fas fa-heart"></i></div>
                <h1>{{ t('My Favorites', 'مفضلاتي') }}</h1>
                <p>{{ t('Your personal collection of Jordan\'s best destinations', 'مجموعتك الشخصية من أفضل وجهات الأردن') }}</p>
                @if ($favCount > 0)
                <div class="fav-count-badge"><i class="fas fa-bookmark"></i> {{ $favCount }} {{ t('saved places', 'مكان محفوظ') }}</div>
                @endif
            </div>
        </div>

        <div class="fav-container">
            @if ($favorites->isEmpty())
                <div class="favorites-empty-card">
                    <div class="empty-illustration">
                        <div class="empty-circle">
                            <i class="far fa-heart"></i>
                        </div>
                        <div class="empty-dots">
                            <span></span><span></span><span></span>
                        </div>
                    </div>
                    <h3>{{ t('No favorites yet', 'لا توجد مفضلات بعد') }}</h3>
                    <p>{{ t('Discover amazing places across Jordan and save the ones you love. They\'ll appear right here for easy access.', 'اكتشف أماكن مذهلة في جميع أنحاء الأردن واحفظ الأماكن التي تحبها. ستظهر هنا للوصول السريع.') }}</p>
                    <div class="empty-actions">
                        <a href="{{ route('map') }}" class="btn btn-primary"><i class="fas fa-map-marked-alt"></i> {{ t('Explore the Map', 'استكشف الخريطة') }}</a>
                        <a href="{{ route('timeline') }}" class="btn btn-outline-dark"><i class="fas fa-clock"></i> {{ t('View Timeline', 'شاهد الخط الزمني') }}</a>
                    </div>
                </div>
            @else
                <div class="fav-grid">
                    @foreach ($favorites as $place)
                    @php
                        $pName = $isArabic && $place->name_ar ? $place->name_ar : $place->name;
                        $pCity = $isArabic && $place->city_ar ? $place->city_ar : $place->city;
                        $pCat = $isArabic && $place->category_ar ? $place->category_ar : $place->category;
                        $pDesc = $isArabic && $place->description_ar ? $place->description_ar : $place->description;
                    @endphp
                    <div class="fav-card" id="fav-{{ $place->id }}">
                        <div class="fav-card-img">
                            <img src="{{ $place->image }}" alt="{{ e($pName) }}" loading="lazy">
                            <div class="fav-card-overlay">
                                <span class="fav-category">{{ e($pCat) }}</span>
                                <button class="fav-remove-btn" onclick="removeFav('{{ $place->id }}')" title="{{ t('Remove', 'إزالة') }}">
                                    <i class="fas fa-heart-broken"></i>
                                </button>
                            </div>
                        </div>
                        <div class="fav-card-body">
                            <h3>{{ e($pName) }}</h3>
                            <p class="fav-desc">{{ e(mb_substr($pDesc, 0, 120, 'UTF-8')) }}...</p>
                            <div class="fav-card-meta">
                                <span class="fav-location"><i class="fas fa-map-marker-alt"></i> {{ e($pCity) }}</span>
                            </div>
                        </div>
                        <a href="{{ route('map', ['place' => $place->id]) }}" class="fav-card-link">
                            {{ t('View on Map', 'عرض على الخريطة') }} <i class="fas fa-arrow-{{ $isArabic ? 'left' : 'right' }}"></i>
                        </a>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
<script>
function removeFav(placeId) {
    if (!confirm({!! json_encode(t('Remove this place from your favorites?', 'إزالة هذا المكان من مفضلاتك؟')) !!})) return;
    var card = document.getElementById('fav-' + placeId);
    if (card) {
        card.style.transform = 'scale(0.9)';
        card.style.opacity = '0';
    }
    var formData = new FormData();
    formData.append('place_id', placeId);
    formData.append('_token', CSRF_TOKEN);
    fetch(API_BASE + 'api/favorites/remove', { method: 'POST', body: formData, credentials: 'same-origin', headers: { 'Accept': 'application/json' } })
        .then(function(r) {
            if (!r.ok) throw new Error('HTTP ' + r.status);
            return r.json();
        })
        .then(function(data) {
            if (data.success) {
                setTimeout(function() {
                    if (card) card.remove();
                    var remaining = document.querySelectorAll('.fav-card');
                    if (remaining.length === 0) location.reload();
                    var badge = document.querySelector('.fav-count-badge');
                    if (badge) badge.innerHTML = '<i class="fas fa-bookmark"></i> ' + remaining.length + ' {{ t("saved places", "مكان محفوظ") }}';
                }, 300);
            }
        });
}
</script>
@endpush
