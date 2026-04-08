var map;
var markers = [];
var allPlaces = [];
var activeInfoWindow = null;
var currentPlaceId = null;
var isArabic = false;
var userLat = null;
var userLng = null;
var userMarker = null;
var userCircle = null;
var selectedRating = 0;

// Category marker colors & icons
var categoryColors = {
    'Historical': { bg: '#C0392B', icon: '\uF66D' },
    'Nature':     { bg: '#27AE60', icon: '\uF1BB' },
    'Religious':  { bg: '#2980B9', icon: '\uF67D' },
    'Adventure':  { bg: '#E67E22', icon: '\uF6EC' }
};

function createMarkerIcon(category) {
    var c = categoryColors[category] || { bg: '#C0392B', icon: '\uF3C5' };
    var svg = '<svg xmlns="http://www.w3.org/2000/svg" width="40" height="52" viewBox="0 0 40 52">'
        + '<defs><filter id="s" x="-20%25" y="-10%25" width="140%25" height="140%25"><feDropShadow dx="0" dy="2" stdDeviation="2" flood-opacity="0.3"/></filter></defs>'
        + '<path d="M20 50 C20 50 38 30 38 18 C38 8 30 0 20 0 C10 0 2 8 2 18 C2 30 20 50 20 50Z" fill="' + c.bg + '" filter="url(%23s)" stroke="white" stroke-width="1.5"/>'
        + '<circle cx="20" cy="18" r="10" fill="white" fill-opacity="0.25"/>'
        + '<circle cx="20" cy="18" r="6" fill="white" fill-opacity="0.9"/>'
        + '</svg>';
    return {
        url: 'data:image/svg+xml;charset=UTF-8,' + encodeURIComponent(svg),
        scaledSize: new google.maps.Size(40, 52),
        anchor: new google.maps.Point(20, 52)
    };
}

function getField(place, field) {
    if (isArabic && place[field + '_ar']) return place[field + '_ar'];
    return place[field] || '';
}

function renderStars(rating, size) {
    size = size || '0.85rem';
    var html = '';
    var full = Math.floor(rating);
    var half = rating - full >= 0.25;
    for (var i = 0; i < full; i++) html += '<i class="fas fa-star" style="font-size:' + size + ';color:#F39C12;"></i>';
    if (half) html += '<i class="fas fa-star-half-alt" style="font-size:' + size + ';color:#F39C12;"></i>';
    var empty = 5 - full - (half ? 1 : 0);
    for (var i = 0; i < empty; i++) html += '<i class="far fa-star" style="font-size:' + size + ';color:#ddd;"></i>';
    return html;
}

function initMap() {
    var langEl = document.getElementById('siteLang');
    isArabic = (langEl && langEl.value === 'ar');

    map = new google.maps.Map(document.getElementById('googleMap'), {
        center: { lat: 31.5, lng: 36.0 },
        zoom: 8,
        styles: [
            { elementType: 'geometry', stylers: [{ color: '#f5f5f5' }] },
            { elementType: 'labels.text.fill', stylers: [{ color: '#616161' }] },
            { elementType: 'labels.text.stroke', stylers: [{ color: '#f5f5f5' }] },
            { featureType: 'administrative', elementType: 'geometry.stroke', stylers: [{ color: '#c9c9c9' }] },
            { featureType: 'administrative.land_parcel', elementType: 'labels.text.fill', stylers: [{ color: '#bdbdbd' }] },
            { featureType: 'landscape.natural', elementType: 'geometry.fill', stylers: [{ color: '#e8f5e9' }] },
            { featureType: 'landscape.man_made', elementType: 'geometry.fill', stylers: [{ color: '#f0ece3' }] },
            { featureType: 'poi', stylers: [{ visibility: 'simplified' }] },
            { featureType: 'poi', elementType: 'geometry', stylers: [{ color: '#e0e0e0' }] },
            { featureType: 'poi.park', elementType: 'geometry', stylers: [{ color: '#c8e6c9' }] },
            { featureType: 'poi.park', elementType: 'labels.text.fill', stylers: [{ color: '#388e3c' }] },
            { featureType: 'road', elementType: 'geometry', stylers: [{ color: '#ffffff' }] },
            { featureType: 'road', elementType: 'geometry.stroke', stylers: [{ color: '#e0e0e0' }] },
            { featureType: 'road.arterial', elementType: 'labels.text.fill', stylers: [{ color: '#757575' }] },
            { featureType: 'road.highway', elementType: 'geometry', stylers: [{ color: '#ffd54f' }] },
            { featureType: 'road.highway', elementType: 'geometry.stroke', stylers: [{ color: '#ffca28' }] },
            { featureType: 'road.highway', elementType: 'labels.text.fill', stylers: [{ color: '#616161' }] },
            { featureType: 'transit', stylers: [{ visibility: 'off' }] },
            { featureType: 'water', elementType: 'geometry', stylers: [{ color: '#b3e5fc' }] },
            { featureType: 'water', elementType: 'labels.text.fill', stylers: [{ color: '#0288d1' }] }
        ],
        mapTypeControl: true,
        mapTypeControlOptions: { position: google.maps.ControlPosition.TOP_RIGHT, style: google.maps.MapTypeControlStyle.DROPDOWN_MENU },
        streetViewControl: false,
        fullscreenControl: true,
        fullscreenControlOptions: { position: google.maps.ControlPosition.TOP_RIGHT },
        zoomControl: true,
        zoomControlOptions: { position: google.maps.ControlPosition.RIGHT_CENTER },
        gestureHandling: 'greedy'
    });

    loadPlaces();
    setupSearch();
    setupCategoryFilters();
    setupTabs();
    setupStarRating();
}

function setupTabs() {
    var tabs = document.querySelectorAll('.sb-tab');
    var panels = document.querySelectorAll('.sb-panel');
    tabs.forEach(function(tab) {
        tab.addEventListener('click', function() {
            tabs.forEach(function(t) { t.classList.remove('active'); });
            panels.forEach(function(p) { p.classList.remove('active'); });
            tab.classList.add('active');
            var panel = document.getElementById('panel-' + tab.getAttribute('data-panel'));
            if (panel) panel.classList.add('active');

            if (tab.getAttribute('data-panel') === 'nearme' && !userLat) {
                // Don't auto-request, let user click
            }
            if (tab.getAttribute('data-panel') === 'recommended') {
                loadRecommended();
            }
        });
    });
}

function loadPlaces() {
    fetch(API_BASE + 'api/places', { credentials: 'same-origin' })
        .then(function(res) { return res.json(); })
        .then(function(data) {
            if (data.success) {
                allPlaces = data.places;
                renderMarkers(allPlaces);
                renderPlacesList(allPlaces);
                checkSelectedPlace();
            }
        })
        .catch(function(err) {
            console.error('Failed to load places:', err);
        });
}

function renderMarkers(places) {
    markers.forEach(function(m) { m.setMap(null); });
    markers = [];

    places.forEach(function(place) {
        var pName = getField(place, 'name');
        var pCity = getField(place, 'city');
        var pCategory = getField(place, 'category');
        var pDesc = getField(place, 'description');

        var marker = new google.maps.Marker({
            position: { lat: place.lat, lng: place.lng },
            map: map,
            title: pName,
            icon: createMarkerIcon(place.category),
            animation: google.maps.Animation.DROP
        });

        var ratingHtml = '';
        if (place.avg_rating) {
            ratingHtml = '<div style="margin:6px 0 8px;display:flex;align-items:center;gap:6px;">' + renderStars(place.avg_rating, '0.8rem') + ' <span style="font-size:0.82rem;font-weight:700;color:#333;">' + place.avg_rating + '</span></div>';
        }

        var catColor = (categoryColors[place.category] || { bg: '#C0392B' }).bg;
        var dirText = isArabic ? 'الاتجاهات' : 'Directions';
        var infoContent = '<div style="max-width:280px;font-family:Poppins,sans-serif;padding:4px;' + (isArabic ? 'direction:rtl;text-align:right;' : '') + '">'
            + '<div style="position:relative;overflow:hidden;border-radius:12px;margin-bottom:10px;">'
            + '<img src="' + place.image + '" style="width:100%;height:140px;object-fit:cover;display:block;" alt="' + pName + '">'
            + '<span style="position:absolute;bottom:8px;left:8px;background:' + catColor + ';color:#fff;font-size:0.68rem;font-weight:600;padding:3px 10px;border-radius:20px;text-transform:uppercase;letter-spacing:0.5px;">' + pCategory + '</span>'
            + '</div>'
            + '<h3 style="margin:0 0 2px;font-size:1.05rem;font-weight:700;color:#1a1a2e;">' + pName + '</h3>'
            + '<p style="font-size:0.78rem;color:#888;margin:0 0 2px;"><i class="fas fa-map-pin" style="color:' + catColor + ';margin-right:4px;font-size:0.7rem;"></i>' + pCity + '</p>'
            + ratingHtml
            + '<p style="font-size:0.8rem;color:#555;line-height:1.5;margin:0 0 10px;">' + pDesc.substring(0, 100) + '...</p>'
            + '<a href="https://www.google.com/maps/dir/?api=1&destination=' + place.lat + ',' + place.lng + '" target="_blank" '
            + 'style="display:inline-flex;align-items:center;gap:6px;background:' + catColor + ';color:#fff;font-size:0.8rem;font-weight:600;padding:7px 16px;border-radius:8px;text-decoration:none;">'
            + '<i class="fas fa-directions"></i> ' + dirText + '</a>'
            + '</div>';

        var infoWindow = new google.maps.InfoWindow({ content: infoContent });

        marker.addListener('click', function() {
            if (activeInfoWindow) activeInfoWindow.close();
            infoWindow.open(map, marker);
            activeInfoWindow = infoWindow;
            map.panTo(marker.getPosition());
            map.setZoom(13);
            showPlaceDetail(place);
        });

        marker.placeData = place;
        markers.push(marker);
    });
}

function renderPlacesList(places, containerId) {
    var list = document.getElementById(containerId || 'placesList');
    if (!list) return;

    if (places.length === 0) {
        var noResultsText = isArabic ? 'لم يتم العثور على أماكن' : 'No places found';
        list.innerHTML = '<div class="places-empty">'
            + '<i class="fas fa-map-marked-alt"></i>'
            + '<p>' + noResultsText + '</p>'
            + '</div>';
        return;
    }

    var html = '';
    places.forEach(function(place, index) {
        var pName = getField(place, 'name');
        var pDesc = getField(place, 'description');
        var pCategory = getField(place, 'category');
        var pCity = getField(place, 'city');

        var ratingHtml = '';
        if (place.avg_rating) {
            ratingHtml = '<div class="place-rating-mini">'
                + '<span class="rating-num">' + place.avg_rating + '</span>'
                + '<span class="stars">' + renderStars(place.avg_rating, '0.65rem') + '</span>'
                + '<span class="rating-text">(' + (place.review_count || 0) + ')</span>'
                + '</div>';
        }

        var distHtml = '';
        if (place.distance !== undefined && place.distance !== null) {
            distHtml = '<span class="place-distance"><i class="fas fa-route"></i> ' + place.distance + ' km</span>';
        }

        var prefHtml = '';
        if (place.pref_match && place.pref_match > 0) {
            var matchText = isArabic ? 'يطابق اهتماماتك' : 'Matches your interests';
            prefHtml = '<span class="recommended-badge"><i class="fas fa-star"></i> ' + matchText + '</span>';
        }

        var catColor = (categoryColors[place.category] || { bg: '#C0392B' }).bg;

        html += '<div class="place-card" data-id="' + place.id + '" onclick="focusPlace(\'' + place.id + '\')" style="animation-delay:' + (index * 0.04) + 's">'
            + '<div class="place-card-img">'
            + '<img src="' + place.image + '" alt="' + pName + '" loading="lazy">'
            + '<span class="place-card-cat" style="background:' + catColor + '"><i class="fas fa-tag"></i> ' + pCategory + '</span>'
            + (place.avg_rating ? '<span class="place-card-rating"><i class="fas fa-star"></i> ' + place.avg_rating + '</span>' : '')
            + '</div>'
            + '<div class="place-card-body">'
            + '<div class="place-card-top">'
            + '<h4>' + pName + '</h4>'
            + '<span class="place-card-city"><i class="fas fa-map-pin"></i> ' + pCity + '</span>'
            + '</div>'
            + '<p class="place-card-desc">' + pDesc.substring(0, 90) + '...</p>'
            + '<div class="place-card-footer">'
            + ratingHtml + distHtml + prefHtml
            + '</div>'
            + '</div>'
            + '</div>';
    });
    list.innerHTML = html;
}

function focusPlace(placeId) {
    var place = allPlaces.find(function(p) { return p.id === placeId; });
    if (!place) {
        // Might be from nearby/recommended and not in allPlaces
        return;
    }

    map.panTo({ lat: place.lat, lng: place.lng });
    map.setZoom(14);

    var marker = markers.find(function(m) { return m.placeData.id === placeId; });
    if (marker) {
        google.maps.event.trigger(marker, 'click');
    }

    showPlaceDetail(place);
}

function showPlaceDetail(place) {
    currentPlaceId = place.id;
    var detail = document.getElementById('placeDetail');
    document.getElementById('detailName').textContent = getField(place, 'name');
    document.getElementById('detailDesc').textContent = getField(place, 'description');
    document.getElementById('detailDirections').href =
        'https://www.google.com/maps/dir/?api=1&destination=' + place.lat + ',' + place.lng;

    // Show rating summary
    var ratingNum = document.getElementById('detailRatingNum');
    var starsEl = document.getElementById('detailStars');
    var countEl = document.getElementById('detailReviewCount');
    if (place.avg_rating) {
        ratingNum.textContent = place.avg_rating;
        starsEl.innerHTML = renderStars(place.avg_rating, '1rem');
        var countText = isArabic ? '(' + (place.review_count || 0) + ' مراجعة)' : '(' + (place.review_count || 0) + ' reviews)';
        countEl.textContent = countText;
    } else {
        ratingNum.textContent = '';
        starsEl.innerHTML = '';
        var noReviewText = isArabic ? 'لا توجد مراجعات بعد' : 'No reviews yet';
        countEl.textContent = noReviewText;
    }

    detail.classList.add('show');

    // Load reviews
    loadReviews(place.id);

    // Reset review form
    selectedRating = 0;
    updateStarDisplay();
    var commentEl = document.getElementById('reviewComment');
    if (commentEl) commentEl.value = '';
}

function checkSelectedPlace() {
    var selectedInput = document.getElementById('selectedPlace');
    if (selectedInput && selectedInput.value) {
        setTimeout(function() {
            focusPlace(selectedInput.value);
        }, 500);
    }
}

function setupSearch() {
    var searchInput = document.getElementById('searchInput');
    var clearBtn = document.getElementById('searchClear');
    if (!searchInput) return;

    var debounceTimer;
    searchInput.addEventListener('input', function() {
        // Toggle clear button
        if (clearBtn) {
            clearBtn.classList.toggle('visible', searchInput.value.length > 0);
        }
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(function() {
            var query = searchInput.value.toLowerCase().trim();
            var filtered = allPlaces.filter(function(p) {
                return p.name.toLowerCase().includes(query)
                    || (p.name_ar || '').toLowerCase().includes(query)
                    || p.city.toLowerCase().includes(query)
                    || (p.city_ar || '').toLowerCase().includes(query)
                    || p.category.toLowerCase().includes(query)
                    || p.description.toLowerCase().includes(query)
                    || (p.description_ar || '').includes(query);
            });
            renderMarkers(filtered);
            renderPlacesList(filtered);
        }, 300);
    });
}

function clearSearch() {
    var searchInput = document.getElementById('searchInput');
    var clearBtn = document.getElementById('searchClear');
    if (searchInput) {
        searchInput.value = '';
        searchInput.focus();
        if (clearBtn) clearBtn.classList.remove('visible');
        renderMarkers(allPlaces);
        renderPlacesList(allPlaces);
    }
}

function setupCategoryFilters() {
    var filters = document.querySelectorAll('.filter-chip');
    filters.forEach(function(chip) {
        chip.addEventListener('click', function() {
            filters.forEach(function(c) { c.classList.remove('active'); });
            chip.classList.add('active');

            var category = chip.getAttribute('data-category');
            var filtered = category === 'all'
                ? allPlaces
                : allPlaces.filter(function(p) { return p.category === category; });

            renderMarkers(filtered);
            renderPlacesList(filtered);
        });
    });
}

// ========== LOCATION / NEAR ME ==========

function requestLocation() {
    if (!navigator.geolocation) {
        alert(isArabic ? 'المتصفح لا يدعم تحديد الموقع' : 'Geolocation is not supported by your browser');
        return;
    }

    var statusEl = document.getElementById('nearmeStatus');
    if (statusEl) {
        statusEl.style.display = 'block';
        statusEl.innerHTML = '<i class="fas fa-spinner fa-spin"></i> ' + (isArabic ? 'جارٍ تحديد موقعك...' : 'Getting your location...');
    }

    navigator.geolocation.getCurrentPosition(
        function(pos) {
            userLat = pos.coords.latitude;
            userLng = pos.coords.longitude;

            if (statusEl) {
                statusEl.innerHTML = '<i class="fas fa-check-circle"></i> ' + (isArabic ? 'تم تحديد موقعك' : 'Location found');
            }

            // Show user marker on map
            showUserOnMap(userLat, userLng);

            // Switch to near me tab
            var nmTab = document.querySelector('[data-panel="nearme"]');
            if (nmTab) nmTab.click();

            // Load nearby places
            loadNearbyPlaces(userLat, userLng);

            // Update location button
            var locBtn = document.getElementById('locBtn');
            if (locBtn) locBtn.classList.add('tracking');
        },
        function(err) {
            if (statusEl) {
                var msg = isArabic ? 'لم نتمكن من تحديد موقعك. يرجى السماح بالوصول إلى الموقع.' : 'Could not get your location. Please allow location access.';
                statusEl.innerHTML = '<i class="fas fa-exclamation-triangle" style="color:#E74C3C;"></i> ' + msg;
                statusEl.style.display = 'block';
            }
        },
        { enableHighAccuracy: true, timeout: 10000 }
    );
}

function showUserOnMap(lat, lng) {
    if (userMarker) userMarker.setMap(null);
    if (userCircle) userCircle.setMap(null);

    userMarker = new google.maps.Marker({
        position: { lat: lat, lng: lng },
        map: map,
        title: isArabic ? 'موقعك' : 'Your Location',
        icon: {
            path: google.maps.SymbolPath.CIRCLE,
            scale: 10,
            fillColor: '#4285F4',
            fillOpacity: 1,
            strokeColor: '#fff',
            strokeWeight: 3
        },
        zIndex: 999
    });

    userCircle = new google.maps.Circle({
        map: map,
        center: { lat: lat, lng: lng },
        radius: 2000,
        fillColor: '#4285F4',
        fillOpacity: 0.08,
        strokeColor: '#4285F4',
        strokeWeight: 1,
        strokeOpacity: 0.3
    });

    map.panTo({ lat: lat, lng: lng });
    map.setZoom(10);
}

function loadNearbyPlaces(lat, lng) {
    fetch(API_BASE + 'api/places/nearby?lat=' + lat + '&lng=' + lng + '&radius=150', { credentials: 'same-origin' })
        .then(function(res) { return res.json(); })
        .then(function(data) {
            if (data.success) {
                renderPlacesList(data.places, 'nearbyPlacesList');
                // Also update allPlaces distance if same ids
                data.places.forEach(function(np) {
                    var existing = allPlaces.find(function(p) { return p.id === np.id; });
                    if (existing) existing.distance = np.distance;
                });
            }
        })
        .catch(function(err) {
            console.error('Failed to load nearby places:', err);
        });
}

// ========== RECOMMENDATIONS ==========

function loadRecommended() {
    var list = document.getElementById('recommendedPlacesList');
    if (!list) return;

    list.innerHTML = '<div style="text-align:center;padding:30px;color:#aaa;"><i class="fas fa-spinner fa-spin" style="font-size:1.5rem;"></i></div>';

    fetch(API_BASE + 'api/places/recommended', { credentials: 'same-origin', headers: { 'X-CSRF-TOKEN': CSRF_TOKEN } })
        .then(function(res) { return res.json(); })
        .then(function(data) {
            if (data.success) {
                renderPlacesList(data.places, 'recommendedPlacesList');
            }
        })
        .catch(function(err) {
            list.innerHTML = '<div style="text-align:center;padding:30px;color:#e74c3c;">' + (isArabic ? 'فشل التحميل' : 'Failed to load') + '</div>';
        });
}

// ========== REVIEWS ==========

function setupStarRating() {
    var container = document.getElementById('starRatingInput');
    if (!container) return;

    var stars = container.querySelectorAll('i');
    stars.forEach(function(star) {
        star.addEventListener('click', function() {
            selectedRating = parseInt(star.getAttribute('data-val'));
            updateStarDisplay();
        });
        star.addEventListener('mouseenter', function() {
            var val = parseInt(star.getAttribute('data-val'));
            stars.forEach(function(s) {
                s.style.color = parseInt(s.getAttribute('data-val')) <= val ? '#F39C12' : '#ddd';
            });
        });
    });
    container.addEventListener('mouseleave', function() {
        updateStarDisplay();
    });
}

function updateStarDisplay() {
    var container = document.getElementById('starRatingInput');
    if (!container) return;
    container.querySelectorAll('i').forEach(function(s) {
        s.style.color = parseInt(s.getAttribute('data-val')) <= selectedRating ? '#F39C12' : '#ddd';
        s.className = parseInt(s.getAttribute('data-val')) <= selectedRating ? 'fas fa-star active' : 'fas fa-star';
    });
}

function loadReviews(placeId) {
    var list = document.getElementById('reviewsList');
    if (!list) return;

    list.innerHTML = '<div style="padding:10px;text-align:center;color:#aaa;font-size:0.82rem;"><i class="fas fa-spinner fa-spin"></i></div>';

    fetch(API_BASE + 'api/reviews?place_id=' + placeId, { credentials: 'same-origin' })
        .then(function(res) { return res.json(); })
        .then(function(data) {
            if (data.success) {
                if (data.reviews.length === 0) {
                    list.innerHTML = '<p style="padding:10px 0;font-size:0.82rem;color:#aaa;">' + (isArabic ? 'لا توجد مراجعات بعد. كن أول من يراجع!' : 'No reviews yet. Be the first to review!') + '</p>';
                    return;
                }
                var html = '';
                data.reviews.forEach(function(r) {
                    html += '<div class="review-item">'
                        + '<div class="review-avatar">' + r.user_initial + '</div>'
                        + '<div class="review-body">'
                        + '<div class="review-meta">'
                        + '<strong>' + r.user_name + '</strong>'
                        + '<span class="review-stars">' + renderStars(r.rating, '0.7rem') + '</span>'
                        + '<span class="review-date">' + r.date + '</span>'
                        + (r.is_own ? '<button class="review-delete" onclick="deleteReview(' + r.id + ')"><i class="fas fa-trash"></i></button>' : '')
                        + '</div>'
                        + (r.comment ? '<p>' + escapeHtml(r.comment) + '</p>' : '')
                        + '</div></div>';
                });
                list.innerHTML = html;
            }
        })
        .catch(function() {
            list.innerHTML = '';
        });
}

function submitReview() {
    if (!currentPlaceId) return;
    if (selectedRating === 0) {
        alert(isArabic ? 'يرجى اختيار تقييم' : 'Please select a rating');
        return;
    }

    var commentEl = document.getElementById('reviewComment');
    var comment = commentEl ? commentEl.value.trim() : '';

    fetch(API_BASE + 'api/reviews', {
        method: 'POST',
        credentials: 'same-origin',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN },
        body: JSON.stringify({ place_id: currentPlaceId, rating: selectedRating, comment: comment })
    })
    .then(function(res) {
        if (!res.ok) throw new Error('HTTP ' + res.status);
        return res.json();
    })
    .then(function(data) {
        if (data.success) {
            loadReviews(currentPlaceId);
            selectedRating = 0;
            updateStarDisplay();
            if (commentEl) commentEl.value = '';
            // Refresh place data to update avg rating
            loadPlaces();
        } else {
            alert(data.message || 'Error');
        }
    })
    .catch(function() {
        alert(isArabic ? 'فشل الإرسال' : 'Failed to submit');
    });
}

function deleteReview(reviewId) {
    if (!confirm(isArabic ? 'هل أنت متأكد من حذف هذه المراجعة؟' : 'Are you sure you want to delete this review?')) return;

    fetch(API_BASE + 'api/reviews/delete', {
        method: 'POST',
        credentials: 'same-origin',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN },
        body: JSON.stringify({ review_id: reviewId })
    })
    .then(function(res) {
        if (!res.ok) throw new Error('HTTP ' + res.status);
        return res.json();
    })
    .then(function(data) {
        if (data.success) {
            loadReviews(currentPlaceId);
            loadPlaces();
        }
    });
}

function escapeHtml(text) {
    var div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// ========== FAVORITES ==========

var closeDetailBtn = document.getElementById('closeDetail');
if (closeDetailBtn) {
    closeDetailBtn.addEventListener('click', function() {
        document.getElementById('placeDetail').classList.remove('show');
    });
}

function toggleFavorite() {
    if (!currentPlaceId) return;

    var isLoggedIn = document.getElementById('isLoggedIn');
    if (!isLoggedIn || isLoggedIn.value !== '1') {
        alert(isArabic ? 'يرجى تسجيل الدخول لحفظ المفضلات.' : 'Please log in to save favorites.');
        return;
    }

    var formData = new FormData();
    formData.append('action', 'add');
    formData.append('place_id', currentPlaceId);
    formData.append('_token', CSRF_TOKEN);

    fetch(API_BASE + 'api/favorites/add', {
        method: 'POST',
        credentials: 'same-origin',
        headers: { 'X-CSRF-TOKEN': CSRF_TOKEN, 'Accept': 'application/json' },
        body: formData
    })
    .then(function(res) {
        if (!res.ok) throw new Error('HTTP ' + res.status);
        return res.json();
    })
    .then(function(data) {
        var btn = document.getElementById('detailFavorite');
        if (data.success) {
            btn.innerHTML = '<i class="fas fa-check"></i> ' + (isArabic ? 'تم الحفظ!' : 'Saved!');
            btn.style.background = '#27AE60';
        } else {
            btn.innerHTML = '<i class="fas fa-heart"></i> ' + data.message;
        }
        setTimeout(function() {
            btn.innerHTML = '<i class="fas fa-heart"></i> ' + (isArabic ? 'حفظ' : 'Save');
            btn.style.background = '';
        }, 2000);
    })
    .catch(function() {
        alert(isArabic ? 'فشل الحفظ. يرجى المحاولة مرة أخرى.' : 'Failed to save. Please try again.');
    });
}
