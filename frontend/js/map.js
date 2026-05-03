var map;
var markers = [];
var allPlaces = [];
var activeInfoWindow = null;
var currentPlaceId = null;
var isArabic = false;

function getField(place, field) {
    if (isArabic && place[field + '_ar']) return place[field + '_ar'];
    return place[field] || '';
}

function initMap() {
    var langEl = document.getElementById('siteLang');
    isArabic = (langEl && langEl.value === 'ar');

    map = new google.maps.Map(document.getElementById('googleMap'), {
        center: { lat: 31.5, lng: 36.0 },
        zoom: 8,
        styles: [
            { featureType: 'poi', stylers: [{ visibility: 'simplified' }] },
            { featureType: 'transit', stylers: [{ visibility: 'off' }] }
        ],
        mapTypeControl: true,
        streetViewControl: false,
        fullscreenControl: true
    });

    loadPlaces();
    setupSearch();
    setupCategoryFilters();
}

function loadPlaces() {
    fetch(API_BASE + 'api/places.php', { credentials: 'same-origin' })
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
            icon: {
                url: 'https://maps.google.com/mapfiles/ms/icons/red-dot.png',
                scaledSize: new google.maps.Size(38, 38)
            },
            animation: google.maps.Animation.DROP
        });

        var dirText = isArabic ? 'الاتجاهات &larr;' : 'Get Directions &rarr;';
        var uberText = isArabic ? 'أوبر' : 'Uber';
        var uberUrl = 'https://m.uber.com/ul/?action=setPickup&pickup=my_location&dropoff[latitude]=' + place.lat + '&dropoff[longitude]=' + place.lng + '&dropoff[nickname]=' + encodeURIComponent(pName);
        var infoContent = '<div style="max-width:250px;font-family:Poppins,sans-serif;' + (isArabic ? 'direction:rtl;text-align:right;' : '') + '">'
            + '<img src="' + place.image + '" style="width:100%;height:120px;object-fit:cover;border-radius:8px;margin-bottom:8px;cursor:pointer;" alt="' + pName + '" onclick="window.openImageViewer(this.src)">'  
            + '<h3 style="margin:0 0 4px;font-size:1rem;">' + pName + '</h3>'
            + '<p style="font-size:0.82rem;color:#666;margin:0 0 8px;">' + pCity + ' &bull; ' + pCategory + '</p>'
            + '<p style="font-size:0.82rem;color:#444;line-height:1.4;margin:0 0 8px;">' + pDesc.substring(0, 120) + '...</p>'
            + '<div style="display:flex;gap:12px;align-items:center;">'
            + '<a href="https://www.google.com/maps/dir/?api=1&destination=' + place.lat + ',' + place.lng + '" target="_blank" '
            + 'style="color:#C0392B;font-size:0.85rem;font-weight:600;">' + dirText + '</a>'
            + '<a href="' + uberUrl + '" target="_blank" '
            + 'style="color:#000;font-size:0.85rem;font-weight:600;"><i class="fas fa-car"></i> ' + uberText + '</a>'
            + '</div>'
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

function renderPlacesList(places) {
    var list = document.getElementById('placesList');
    if (!list) return;

    if (places.length === 0) {
        var noResultsText = isArabic ? 'لم يتم العثور على أماكن' : 'No places found';
        list.innerHTML = '<div style="text-align:center;padding:40px 20px;color:#888;">'
            + '<i class="fas fa-search" style="font-size:2rem;margin-bottom:10px;display:block;"></i>'
            + noResultsText + '</div>';
        return;
    }

    var html = '';
    places.forEach(function(place) {
        var pName = getField(place, 'name');
        var pDesc = getField(place, 'description');
        var pCategory = getField(place, 'category');
        html += '<div class="place-list-item" data-id="' + place.id + '" onclick="focusPlace(\'' + place.id + '\')">'
            + '<img src="' + place.image + '" alt="' + pName + '">'
            + '<div class="place-list-info">'
            + '<h4>' + pName + '</h4>'
            + '<p>' + pDesc.substring(0, 80) + '...</p>'
            + '<span class="place-category-tag">' + pCategory + '</span>'
            + '</div></div>';
    });
    list.innerHTML = html;
}

function focusPlace(placeId) {
    var place = allPlaces.find(function(p) { return p.id === placeId; });
    if (!place) return;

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
    var pName = getField(place, 'name');
    document.getElementById('detailName').textContent = pName;
    document.getElementById('detailDesc').textContent = getField(place, 'description');
    document.getElementById('detailDirections').href =
        'https://www.google.com/maps/dir/?api=1&destination=' + place.lat + ',' + place.lng;
    // Set Uber deep link
    var uberLink = document.getElementById('detailUber');
    if (uberLink) {
        uberLink.href = 'https://m.uber.com/ul/?action=setPickup&pickup=my_location'
            + '&dropoff[latitude]=' + place.lat
            + '&dropoff[longitude]=' + place.lng
            + '&dropoff[nickname]=' + encodeURIComponent(pName);
    }
    
    // Process reviews section
    var reviewFormContainer = document.getElementById('reviewFormContainer');
    if (reviewFormContainer) {
        if (App.isLoggedIn()) {
            reviewFormContainer.style.display = 'block';
        } else {
            reviewFormContainer.style.display = 'none';
        }
    }
    loadReviews(place.id);
    
    detail.classList.add('show');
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
    if (!searchInput) return;

    var debounceTimer;
    searchInput.addEventListener('input', function() {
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

    fetch(API_BASE + 'api/favorites.php', {
        method: 'POST',
        credentials: 'same-origin',
        body: formData
    })
    .then(function(res) { return res.json(); })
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

function loadReviews(placeId) {
    var container = document.getElementById('detailReviewsList');
    container.innerHTML = '<p style="color:#888; font-size:0.8rem;">' + (isArabic ? 'جاري التحميل...' : 'Loading reviews...') + '</p>';
    
    fetch(API_BASE + 'api/reviews.php?place_id=' + placeId)
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (!data.success) return;
            if (data.reviews.length === 0) {
                container.innerHTML = '<p style="color:#888; font-size:0.8rem; margin:0;">' + (isArabic ? 'لا توجد مراجعات بعد. كن أول من يراجع!' : 'No reviews yet. Be the first to review!') + '</p>';
                return;
            }
            var html = '';
            data.reviews.forEach(function(r) {
                var starsHtml = '';
                for (var i = 1; i <= 5; i++) {
                    starsHtml += i <= r.rating ? '<i class="fas fa-star"></i>' : '<i class="far fa-star"></i>';
                }
                var imgsHtml = '';
                if (r.images && r.images.length > 0) {
                    imgsHtml = '<div style="margin-top:8px; display:flex; gap:8px; overflow-x:auto;">';
                    r.images.forEach(function(img) {
                        imgsHtml += '<img src="' + img + '" style="height:60px; width:60px; object-fit:cover; border-radius:4px; cursor:pointer;" onclick="window.openImageViewer(this.src)">';
                    });
                    imgsHtml += '</div>';
                }
                html += '<div style="margin-bottom:15px; border-bottom:1px solid #eaeaea; padding-bottom:10px;">'
                    + '<div style="display:flex; justify-content:space-between; align-items:center;">'
                    + '<strong>' + App.sanitize(r.user_name) + '</strong>'
                    + '<small style="color:#888;">' + r.date + '</small>'
                    + '</div>'
                    + '<div style="color:#FFD700; font-size:0.85rem; margin:4px 0;">' + starsHtml + '</div>'
                    + '<p style="margin:5px 0; line-height:1.4; color:#444;">' + App.sanitize(r.comment) + '</p>'
                    + imgsHtml
                    + '</div>';
            });
            container.innerHTML = html;
        });
}

function updateStars(val) {
    document.querySelectorAll('#starRatingContainer i').forEach(function(s) {
        var r = parseInt(s.getAttribute('data-rating'));
        s.className = r <= val ? 'fas fa-star' : 'far fa-star';
    });
}
document.querySelectorAll('#starRatingContainer i').forEach(function(star) {
    star.addEventListener('click', function() {
        var val = parseInt(this.getAttribute('data-rating'));
        document.getElementById('reviewRating').value = val;
        updateStars(val);
    });
});

var reviewForm = document.getElementById('reviewForm');
if (reviewForm) {
    reviewForm.addEventListener('submit', function(e) {
        e.preventDefault();
        var submitBtn = document.getElementById('submitReviewBtn');
        submitBtn.disabled = true;
        
        var formData = new FormData();
        formData.append('place_id', currentPlaceId);
        formData.append('rating', document.getElementById('reviewRating').value);
        formData.append('comment', document.getElementById('reviewComment').value);
        
        var files = document.getElementById('reviewImages').files;
        for (var i = 0; i < files.length; i++) {
            formData.append('images[]', files[i]);
        }
        
        fetch(API_BASE + 'api/reviews.php', {
            method: 'POST',
            credentials: 'same-origin',
            body: formData
        })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            submitBtn.disabled = false;
            if (data.success) {
                reviewForm.reset();
                document.getElementById('reviewRating').value = '5';
                updateStars(5);
                loadReviews(currentPlaceId);
            } else {
                alert(data.message);
            }
        })
        .catch(function() {
            submitBtn.disabled = false;
            alert(isArabic ? 'حدث خطأ.' : 'An error occurred.');
        });
    });
}

window.openImageViewer = function(src) {
    var viewer = document.getElementById('globalImageViewer');
    if (!viewer) {
        viewer = document.createElement('div');
        viewer.id = 'globalImageViewer';
        viewer.style.position = 'fixed';
        viewer.style.top = '0';
        viewer.style.left = '0';
        viewer.style.width = '100vw';
        viewer.style.height = '100vh';
        viewer.style.backgroundColor = 'rgba(0,0,0,0.9)';
        viewer.style.zIndex = '999999';
        viewer.style.display = 'flex';
        viewer.style.alignItems = 'center';
        viewer.style.justifyContent = 'center';
        viewer.style.overflow = 'hidden';
        
        var img = document.createElement('img');
        img.id = 'globalImageViewerImg';
        img.style.maxWidth = '90%';
        img.style.maxHeight = '90%';
        img.style.boxShadow = '0 0 20px rgba(0,0,0,0.5)';
        img.style.borderRadius = '8px';
        img.style.objectFit = 'contain';
        img.style.cursor = 'grab';
        img.style.transition = 'transform 0.1s ease-out';
        img.style.transformOrigin = 'center center';
        // Prevent default drag ghost image
        img.ondragstart = function() { return false; };
        viewer.appendChild(img);
        
        var controls = document.createElement('div');
        controls.style.position = 'absolute';
        controls.style.bottom = '20px';
        controls.style.left = '50%';
        controls.style.transform = 'translateX(-50%)';
        controls.style.color = '#fff';
        controls.style.background = 'rgba(0,0,0,0.6)';
        controls.style.padding = '8px 16px';
        controls.style.borderRadius = '20px';
        controls.style.fontSize = '0.85rem';
        controls.style.pointerEvents = 'none';
        controls.innerHTML = '<i class="fas fa-search-plus"></i> Scroll to zoom &nbsp;&bull;&nbsp; <i class="fas fa-arrows-alt"></i> Drag to pan';
        viewer.appendChild(controls);

        var closeBtn = document.createElement('div');
        closeBtn.innerHTML = '&times;';
        closeBtn.style.position = 'absolute';
        closeBtn.style.top = '20px';
        closeBtn.style.right = '30px';
        closeBtn.style.color = '#fff';
        closeBtn.style.fontSize = '40px';
        closeBtn.style.fontWeight = 'bold';
        closeBtn.style.cursor = 'pointer';
        closeBtn.style.zIndex = '10';
        viewer.appendChild(closeBtn);
        
        var scale = 1, isDragging = false, startX, startY, translateX = 0, translateY = 0;
        
        var updateTransform = function() {
            img.style.transform = 'translate(' + translateX + 'px, ' + translateY + 'px) scale(' + scale + ')';
        };
        
        viewer.addEventListener('wheel', function(e) {
            e.preventDefault();
            scale += e.deltaY * -0.002;
            scale = Math.min(Math.max(0.5, scale), 5); // Limit zoom
            updateTransform();
        });
        
        img.addEventListener('pointerdown', function(e) {
            isDragging = true;
            img.style.cursor = 'grabbing';
            img.style.transition = 'none';
            startX = e.clientX - translateX;
            startY = e.clientY - translateY;
            e.preventDefault();
        });
        
        window.addEventListener('pointermove', function(e) {
            if (!isDragging) return;
            translateX = e.clientX - startX;
            translateY = e.clientY - startY;
            updateTransform();
        });
        
        window.addEventListener('pointerup', function() {
            if (isDragging) {
                isDragging = false;
                img.style.cursor = 'grab';
                img.style.transition = 'transform 0.1s ease-out';
            }
        });
        
        closeBtn.addEventListener('click', function() {
            viewer.style.display = 'none';
        });
        
        viewer.addEventListener('click', function(e) {
            if (e.target === viewer) viewer.style.display = 'none';
        });
        
        document.body.appendChild(viewer);
        
        viewer.resetZoom = function() {
            scale = 1; translateX = 0; translateY = 0;
            img.style.transition = 'transform 0.2s ease-out';
            updateTransform();
        };
    }
    
    document.getElementById('globalImageViewerImg').src = src;
    viewer.style.display = 'flex';
    viewer.resetZoom();
};
