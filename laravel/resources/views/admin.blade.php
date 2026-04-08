@extends('layouts.app')

@section('title', t('Admin Panel', 'لوحة التحكم'))

@push('styles')
<style>
/* Admin Layout */
.admin-page {
    margin-top: 70px;
    min-height: calc(100vh - 70px);
    padding: 0;
    max-width: 100%;
    display: flex;
}

.admin-sidebar {
    width: 280px;
    min-height: calc(100vh - 70px);
    background: linear-gradient(180deg, #0f0f1a 0%, #1a1a2e 40%, #16213e 100%);
    padding: 0;
    position: sticky;
    top: 70px;
    flex-shrink: 0;
    display: flex;
    flex-direction: column;
    border-right: 1px solid rgba(255,255,255,0.06);
}

/* Profile Card */
.sidebar-profile {
    padding: 28px 22px 24px;
    background: linear-gradient(135deg, rgba(231,76,60,0.15) 0%, rgba(52,152,219,0.1) 100%);
    border-bottom: 1px solid rgba(255,255,255,0.06);
}

.sidebar-profile-inner {
    display: flex;
    align-items: center;
    gap: 14px;
}

.sidebar-avatar {
    width: 46px;
    height: 46px;
    border-radius: 14px;
    background: linear-gradient(135deg, var(--primary), #ff6b6b);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
    font-weight: 700;
    color: #fff;
    flex-shrink: 0;
    box-shadow: 0 4px 15px rgba(231,76,60,0.3);
    letter-spacing: -0.5px;
}

.sidebar-profile-info h3 {
    color: #fff;
    font-size: 0.95rem;
    font-weight: 600;
    margin-bottom: 2px;
    line-height: 1.2;
}

.sidebar-profile-info .sidebar-role {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 0.68rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    color: #f39c12;
    background: rgba(243,156,18,0.15);
    padding: 2px 10px;
    border-radius: 6px;
}

/* Nav Section */
.sidebar-section {
    padding: 16px 14px 8px;
}

.sidebar-section-label {
    font-size: 0.65rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1.2px;
    color: rgba(255,255,255,0.28);
    padding: 0 10px;
    margin-bottom: 8px;
}

.admin-nav {
    list-style: none;
    padding: 0;
}

.admin-nav li {
    margin-bottom: 2px;
}

.admin-nav a {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 11px 14px;
    border-radius: 12px;
    color: rgba(255,255,255,0.55);
    text-decoration: none;
    font-size: 0.88rem;
    font-weight: 500;
    transition: all 0.2s;
    position: relative;
}

.admin-nav a:hover {
    background: rgba(255,255,255,0.06);
    color: rgba(255,255,255,0.9);
}

.admin-nav a.active {
    background: linear-gradient(135deg, rgba(231,76,60,0.2), rgba(231,76,60,0.08));
    color: #fff;
    font-weight: 600;
}

.admin-nav a.active::before {
    content: '';
    position: absolute;
    left: 0;
    top: 50%;
    transform: translateY(-50%);
    width: 3px;
    height: 24px;
    background: var(--primary);
    border-radius: 0 4px 4px 0;
}

.nav-icon-wrap {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.88rem;
    flex-shrink: 0;
    transition: all 0.2s;
}

.nav-icon-wrap.dashboard { background: rgba(155,89,182,0.15); color: #a569bd; }
.nav-icon-wrap.places { background: rgba(231,76,60,0.15); color: #ff6b6b; }
.nav-icon-wrap.users { background: rgba(52,152,219,0.15); color: #5dade2; }
.nav-icon-wrap.reviews { background: rgba(243,156,18,0.15); color: #f1c40f; }

.admin-nav a.active .nav-icon-wrap.dashboard { background: rgba(155,89,182,0.3); }
.admin-nav a.active .nav-icon-wrap.places { background: rgba(231,76,60,0.3); }
.admin-nav a.active .nav-icon-wrap.users { background: rgba(52,152,219,0.3); }
.admin-nav a.active .nav-icon-wrap.reviews { background: rgba(243,156,18,0.3); }

.nav-text {
    flex: 1;
    min-width: 0;
}

.nav-text .nav-label {
    display: block;
    line-height: 1.2;
}

.nav-text .nav-desc {
    display: block;
    font-size: 0.7rem;
    color: rgba(255,255,255,0.3);
    font-weight: 400;
    margin-top: 1px;
}

.admin-nav a.active .nav-desc {
    color: rgba(255,255,255,0.45);
}

.nav-badge {
    background: rgba(255,255,255,0.1);
    color: rgba(255,255,255,0.7);
    font-size: 0.7rem;
    padding: 3px 9px;
    border-radius: 8px;
    font-weight: 600;
    min-width: 28px;
    text-align: center;
}

.admin-nav a.active .nav-badge {
    background: var(--primary);
    color: #fff;
}

/* Sidebar Footer */
.sidebar-footer {
    padding: 16px 14px;
    border-top: 1px solid rgba(255,255,255,0.06);
    margin-top: auto;
}

.sidebar-footer a {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 14px;
    border-radius: 10px;
    color: rgba(255,255,255,0.45);
    text-decoration: none;
    font-size: 0.82rem;
    font-weight: 500;
    transition: all 0.2s;
}

.sidebar-footer a:hover {
    background: rgba(255,255,255,0.06);
    color: rgba(255,255,255,0.8);
}

.sidebar-footer a i {
    font-size: 0.85rem;
    width: 20px;
    text-align: center;
}

.admin-main {
    flex: 1;
    padding: 32px 40px 60px;
    background: var(--bg-light);
    min-width: 0;
}

.admin-main-header {
    margin-bottom: 32px;
}

.admin-main-header h1 {
    font-size: 1.75rem;
    margin-bottom: 4px;
    color: var(--text-dark);
}

.admin-main-header p {
    color: var(--text-light);
    font-size: 0.9rem;
}

/* Alerts */
.admin-alert {
    padding: 14px 20px;
    border-radius: 10px;
    margin-bottom: 24px;
    font-size: 0.9rem;
    display: flex;
    align-items: center;
    gap: 10px;
    animation: slideDown 0.3s ease;
}

@keyframes slideDown {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}

.admin-alert.success {
    background: rgba(39, 174, 96, 0.1);
    border: 1px solid rgba(39, 174, 96, 0.25);
    color: #27ae60;
}

.admin-alert.error {
    background: rgba(231, 76, 60, 0.1);
    border: 1px solid rgba(231, 76, 60, 0.25);
    color: var(--primary);
}

/* Stats */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
    margin-bottom: 32px;
}

.stat-card-v2 {
    background: var(--bg-white);
    border-radius: 14px;
    padding: 24px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.04);
    display: flex;
    align-items: center;
    gap: 18px;
    transition: transform 0.2s, box-shadow 0.2s;
    border: 1px solid var(--border);
}

.stat-card-v2:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
}

.stat-icon-v2 {
    width: 52px;
    height: 52px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    flex-shrink: 0;
}

.stat-icon-v2.places { background: linear-gradient(135deg, #e74c3c, #ff6b6b); color: #fff; }
.stat-icon-v2.users { background: linear-gradient(135deg, #3498db, #5dade2); color: #fff; }
.stat-icon-v2.favs { background: linear-gradient(135deg, #f39c12, #f1c40f); color: #fff; }
.stat-icon-v2.reviews { background: linear-gradient(135deg, #27ae60, #2ecc71); color: #fff; }
.stat-icon-v2.rating { background: linear-gradient(135deg, #9b59b6, #a569bd); color: #fff; }

.stat-info h4 { font-size: 1.6rem; font-weight: 700; line-height: 1; margin-bottom: 4px; }
.stat-info p { font-size: 0.8rem; color: var(--text-light); font-weight: 500; }

/* Dashboard Grid */
.dashboard-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
    margin-bottom: 32px;
}

.dashboard-grid .full-width { grid-column: 1 / -1; }

/* Cards */
.admin-card-v2 {
    background: var(--bg-white);
    border-radius: 14px;
    border: 1px solid var(--border);
    box-shadow: 0 2px 12px rgba(0,0,0,0.04);
    overflow: hidden;
}

.admin-card-v2 .card-header {
    padding: 20px 24px;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.admin-card-v2 .card-header h3 {
    font-size: 1rem;
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 0;
}

.admin-card-v2 .card-header h3 i { color: var(--primary); font-size: 0.95rem; }
.admin-card-v2 .card-body { padding: 20px 24px; }

/* Category Bars */
.category-list { display: flex; flex-direction: column; gap: 14px; }

.category-item { display: flex; align-items: center; gap: 12px; }
.category-item .label { width: 100px; font-size: 0.85rem; font-weight: 500; color: var(--text-body); flex-shrink: 0; }
.category-item .bar-wrap { flex: 1; height: 10px; background: var(--bg-light); border-radius: 10px; overflow: hidden; }
.category-item .bar { height: 100%; border-radius: 10px; transition: width 0.6s ease; }

.bar.historical { background: linear-gradient(90deg, #e74c3c, #ff6b6b); }
.bar.nature { background: linear-gradient(90deg, #27ae60, #2ecc71); }
.bar.religious { background: linear-gradient(90deg, #3498db, #5dade2); }
.bar.adventure { background: linear-gradient(90deg, #f39c12, #f1c40f); }
.bar.city { background: linear-gradient(90deg, #9b59b6, #a569bd); }

.category-item .count { font-size: 0.82rem; font-weight: 600; color: var(--text-dark); width: 30px; text-align: right; }

/* Top Places */
.top-place-item {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 12px 0;
    border-bottom: 1px solid var(--border);
}
.top-place-item:last-child { border-bottom: none; padding-bottom: 0; }
.top-place-item:first-child { padding-top: 0; }

.top-place-rank {
    width: 28px; height: 28px; border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.75rem; font-weight: 700;
    background: var(--bg-light); color: var(--text-light); flex-shrink: 0;
}
.top-place-rank.gold { background: linear-gradient(135deg, #f39c12, #f1c40f); color: #fff; }
.top-place-rank.silver { background: linear-gradient(135deg, #95a5a6, #bdc3c7); color: #fff; }
.top-place-rank.bronze { background: linear-gradient(135deg, #e67e22, #d35400); color: #fff; }

.top-place-info { flex: 1; min-width: 0; }
.top-place-info .name { font-size: 0.88rem; font-weight: 600; color: var(--text-dark); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.top-place-info .city { font-size: 0.75rem; color: var(--text-light); }

.top-place-rating { display: flex; align-items: center; gap: 4px; color: #f39c12; font-weight: 600; font-size: 0.85rem; flex-shrink: 0; }
.top-place-rating .count { color: var(--text-light); font-weight: 400; font-size: 0.75rem; }

/* Activity Feed */
.activity-item { display: flex; gap: 14px; padding: 14px 0; border-bottom: 1px solid var(--border); }
.activity-item:last-child { border-bottom: none; }
.activity-item:first-child { padding-top: 0; }

.activity-avatar {
    width: 36px; height: 36px; border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.85rem; font-weight: 600; color: #fff; flex-shrink: 0;
}
.activity-avatar.review { background: linear-gradient(135deg, #27ae60, #2ecc71); }

.activity-content { flex: 1; min-width: 0; }
.activity-text { font-size: 0.85rem; color: var(--text-body); line-height: 1.4; }
.activity-text strong { color: var(--text-dark); }
.activity-time { font-size: 0.72rem; color: var(--text-light); margin-top: 3px; }
.activity-stars { color: #f39c12; font-size: 0.75rem; }

/* Tables */
.admin-table-v2 { width: 100%; border-collapse: collapse; font-size: 0.87rem; }
.admin-table-v2 th {
    padding: 14px 16px; text-align: left; font-weight: 600;
    color: var(--text-light); font-size: 0.75rem; text-transform: uppercase;
    letter-spacing: 0.6px; border-bottom: 2px solid var(--border); background: var(--bg-light);
}
.admin-table-v2 td { padding: 14px 16px; border-bottom: 1px solid var(--border); vertical-align: middle; }
.admin-table-v2 tbody tr { transition: background 0.15s; }
.admin-table-v2 tbody tr:hover { background: rgba(52, 152, 219, 0.03); }

.place-cell { display: flex; align-items: center; gap: 12px; }
.place-thumb { width: 44px; height: 44px; border-radius: 10px; object-fit: cover; flex-shrink: 0; background: var(--bg-light); }
.place-name-col .en { font-weight: 600; color: var(--text-dark); font-size: 0.88rem; }
.place-name-col .ar { color: var(--text-light); font-size: 0.78rem; }

/* Badges */
.badge {
    padding: 4px 12px; border-radius: 20px; font-size: 0.73rem;
    font-weight: 600; text-transform: uppercase; letter-spacing: 0.3px; display: inline-block;
}
.badge.historical { background: rgba(231, 76, 60, 0.12); color: #e74c3c; }
.badge.nature { background: rgba(39, 174, 96, 0.12); color: #27ae60; }
.badge.religious { background: rgba(52, 152, 219, 0.12); color: #3498db; }
.badge.adventure { background: rgba(243, 156, 18, 0.12); color: #f39c12; }
.badge.city { background: rgba(155, 89, 182, 0.12); color: #9b59b6; }
.badge.admin-role { background: rgba(243, 156, 18, 0.15); color: #e67e22; }
.badge.user-role { background: rgba(52, 152, 219, 0.12); color: #3498db; }

/* Buttons */
.btn-v2 {
    padding: 7px 16px; font-size: 0.8rem; border-radius: 8px; border: none;
    cursor: pointer; transition: all 0.2s; display: inline-flex; align-items: center; gap: 6px; font-weight: 500;
}
.btn-v2.edit { background: rgba(52, 152, 219, 0.1); color: #3498db; }
.btn-v2.edit:hover { background: #3498db; color: #fff; }
.btn-v2.delete { background: rgba(231, 76, 60, 0.1); color: #e74c3c; }
.btn-v2.delete:hover { background: #e74c3c; color: #fff; }
.btn-v2.primary { background: var(--primary); color: #fff; padding: 10px 22px; font-size: 0.88rem; }
.btn-v2.primary:hover { background: var(--primary-dark); transform: translateY(-1px); box-shadow: 0 4px 12px rgba(231,76,60,0.3); }

.actions-cell { display: flex; gap: 6px; align-items: center; }

/* Toolbar */
.table-toolbar { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; width: 100%; }
.search-input {
    padding: 8px 14px 8px 36px; border: 1px solid var(--border); border-radius: 8px;
    font-size: 0.85rem; background: var(--bg-light); color: var(--text-dark); width: 240px; transition: border-color 0.2s;
}
.search-input:focus { outline: none; border-color: var(--primary); }
.search-wrap { position: relative; }
.search-wrap i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--text-light); font-size: 0.82rem; }

/* Reviews Tab */
.review-item { display: flex; gap: 16px; padding: 16px 0; border-bottom: 1px solid var(--border); }
.review-item:last-child { border-bottom: none; }
.review-main { flex: 1; min-width: 0; }
.review-header { display: flex; align-items: center; gap: 10px; margin-bottom: 6px; flex-wrap: wrap; }
.review-user { font-weight: 600; font-size: 0.88rem; color: var(--text-dark); }
.review-place-link { font-size: 0.78rem; color: var(--text-light); }
.review-place-link strong { color: var(--secondary); }
.review-stars { color: #f39c12; font-size: 0.8rem; }
.review-comment { font-size: 0.85rem; color: var(--text-body); line-height: 1.5; margin-top: 4px; }
.review-date { font-size: 0.73rem; color: var(--text-light); margin-top: 6px; }
.review-actions { display: flex; align-items: flex-start; padding-top: 4px; }

/* Empty State */
.empty-state { text-align: center; padding: 48px 24px; color: var(--text-light); }
.empty-state i { font-size: 2.5rem; margin-bottom: 12px; opacity: 0.3; display: block; }
.empty-state p { font-size: 0.9rem; }

/* Modal */
.modal-v2 {
    position: fixed; top: 0; left: 0; right: 0; bottom: 0;
    background: rgba(0, 0, 0, 0.5); backdrop-filter: blur(4px);
    z-index: 10000; display: flex; align-items: center; justify-content: center;
    padding: 20px; opacity: 0; pointer-events: none; transition: opacity 0.25s;
}
.modal-v2.show { opacity: 1; pointer-events: all; }

.modal-v2 .modal-box {
    background: var(--bg-white); border-radius: 16px; padding: 0;
    width: 100%; max-width: 900px; max-height: 90vh; overflow-y: auto;
    transform: scale(0.95) translateY(10px); transition: transform 0.25s;
    box-shadow: 0 24px 48px rgba(0,0,0,0.15);
}
.modal-v2.show .modal-box { transform: scale(1) translateY(0); }

.modal-box-header {
    padding: 24px 28px 0;
    display: flex; align-items: flex-start; justify-content: space-between;
}
.modal-box-header h3 { font-size: 1.2rem; margin-bottom: 4px; }
.modal-box-header p { font-size: 0.82rem; color: var(--text-light); margin-bottom: 20px; }
.modal-box .modal-body { padding: 0 28px; }
.modal-box .modal-footer {
    padding: 20px 28px 24px; display: flex; gap: 12px;
    justify-content: flex-end; border-top: 1px solid var(--border); margin-top: 20px;
}
.modal-close-btn {
    width: 36px; height: 36px; border-radius: 10px; border: none;
    background: var(--bg-light); color: var(--text-light); cursor: pointer;
    display: flex; align-items: center; justify-content: center; font-size: 1rem;
    transition: all 0.2s; flex-shrink: 0;
}
.modal-close-btn:hover { background: rgba(231,76,60,0.1); color: var(--primary); }

/* Form */
.fg { margin-bottom: 16px; }
.fg label { display: block; font-size: 0.82rem; font-weight: 600; color: var(--text-body); margin-bottom: 6px; }
.fg input, .fg select, .fg textarea {
    width: 100%; padding: 10px 14px; border: 1px solid var(--border); border-radius: 8px;
    background: var(--bg-light); color: var(--text-dark); font-size: 0.88rem; transition: border-color 0.2s;
}
.fg input:focus, .fg select:focus, .fg textarea:focus { outline: none; border-color: var(--primary); }
.fg textarea { resize: vertical; min-height: 70px; }
.form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }

/* Form Sections */
.form-section { margin-bottom: 24px; }
.form-section-title {
    font-size: 0.72rem; font-weight: 700; text-transform: uppercase;
    letter-spacing: 1px; color: var(--text-light); margin-bottom: 14px;
    padding-bottom: 8px; border-bottom: 1px solid var(--border);
    display: flex; align-items: center; gap: 8px;
}
.form-section-title i { font-size: 0.8rem; color: var(--primary); }

/* Category Picker */
.category-picker { display: grid; grid-template-columns: repeat(5, 1fr); gap: 8px; }
.category-option {
    position: relative; cursor: pointer;
}
.category-option input { position: absolute; opacity: 0; pointer-events: none; }
.category-card {
    display: flex; flex-direction: column; align-items: center; gap: 6px;
    padding: 14px 8px; border-radius: 12px; border: 2px solid var(--border);
    background: var(--bg-light); transition: all 0.2s; text-align: center;
}
.category-card:hover { border-color: #ccc; background: #fff; }
.category-option input:checked + .category-card {
    border-color: var(--primary); background: rgba(231,76,60,0.06);
    box-shadow: 0 0 0 1px var(--primary);
}
.category-icon {
    width: 36px; height: 36px; border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.95rem;
}
.category-icon.historical { background: rgba(231,76,60,0.12); color: #e74c3c; }
.category-icon.nature { background: rgba(39,174,96,0.12); color: #27ae60; }
.category-icon.religious { background: rgba(52,152,219,0.12); color: #2980b9; }
.category-icon.adventure { background: rgba(243,156,18,0.12); color: #f39c12; }
.category-icon.city { background: rgba(155,89,182,0.12); color: #9b59b6; }
.category-card .cat-label { font-size: 0.72rem; font-weight: 600; color: var(--text-body); }

/* Image Upload Zone */
.image-upload-zone {
    border: 2px dashed var(--border); border-radius: 12px;
    padding: 24px; text-align: center; cursor: pointer;
    transition: all 0.25s; background: var(--bg-light);
    position: relative; min-height: 120px;
    display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 8px;
}
.image-upload-zone:hover, .image-upload-zone.dragover {
    border-color: var(--primary); background: rgba(231,76,60,0.04);
}
.image-upload-zone .upload-icon { font-size: 1.8rem; color: var(--text-light); opacity: 0.4; }
.image-upload-zone .upload-text { font-size: 0.85rem; color: var(--text-light); }
.image-upload-zone .upload-text strong { color: var(--primary); }
.image-upload-zone .upload-hint { font-size: 0.72rem; color: var(--text-light); opacity: 0.6; }
.image-upload-zone input[type="file"] { display: none; }

.image-previews {
    display: grid; grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
    gap: 10px; margin-top: 12px;
}
.img-preview-item {
    position: relative; border-radius: 10px; overflow: hidden;
    aspect-ratio: 1; background: var(--bg-light);
}
.img-preview-item img {
    width: 100%; height: 100%; object-fit: cover; display: block;
}
.img-preview-item .remove-img {
    position: absolute; top: 4px; right: 4px;
    width: 22px; height: 22px; border-radius: 50%;
    background: rgba(0,0,0,0.6); color: #fff;
    border: none; cursor: pointer; font-size: 0.65rem;
    display: flex; align-items: center; justify-content: center;
    opacity: 0; transition: opacity 0.15s;
}
.img-preview-item:hover .remove-img { opacity: 1; }
.img-preview-item.main-img::after {
    content: 'MAIN'; position: absolute; bottom: 4px; left: 4px;
    background: var(--primary); color: #fff; font-size: 0.55rem;
    padding: 2px 6px; border-radius: 4px; font-weight: 700;
}

/* Map Picker */
.map-picker-wrap {
    border-radius: 12px; overflow: hidden; border: 1px solid var(--border);
    position: relative;
}
.map-picker {
    width: 100%; height: 280px;
}
.map-picker-hint {
    position: absolute; bottom: 12px; left: 50%; transform: translateX(-50%);
    background: rgba(0,0,0,0.7); color: #fff; padding: 6px 16px;
    border-radius: 20px; font-size: 0.75rem; font-weight: 500;
    pointer-events: none; z-index: 5;
    backdrop-filter: blur(4px);
}
.map-picker-search {
    position: absolute; top: 10px; left: 10px; right: 10px; z-index: 5;
}
.map-picker-search input {
    width: 100%; padding: 10px 14px 10px 36px;
    border: none; border-radius: 10px;
    background: #fff; box-shadow: 0 2px 12px rgba(0,0,0,0.15);
    font-size: 0.85rem; color: var(--text-dark);
}
.map-picker-search input:focus { outline: none; box-shadow: 0 2px 16px rgba(0,0,0,0.2); }
.map-picker-search i {
    position: absolute; left: 12px; top: 50%; transform: translateY(-50%);
    color: var(--text-light); font-size: 0.82rem;
}
.coord-display {
    display: flex; gap: 8px; margin-top: 8px;
}
.coord-display .coord-field {
    flex: 1; display: flex; align-items: center; gap: 8px;
    padding: 8px 12px; border-radius: 8px; background: var(--bg-light);
    border: 1px solid var(--border); font-size: 0.82rem;
}
.coord-display .coord-field label {
    font-size: 0.7rem; font-weight: 700; text-transform: uppercase;
    color: var(--text-light); letter-spacing: 0.5px; min-width: 28px; margin: 0;
}
.coord-display .coord-field input {
    border: none; background: transparent; padding: 0;
    font-size: 0.85rem; font-weight: 600; color: var(--text-dark);
    width: 100%;
}
.coord-display .coord-field input:focus { outline: none; }

/* Mobile Menu */
.mobile-menu-btn {
    display: none; position: fixed; bottom: 20px; right: 20px; z-index: 9999;
    width: 50px; height: 50px; border-radius: 14px;
    background: linear-gradient(135deg, #1a1a2e, #0f3460); color: #fff;
    border: none; font-size: 1.2rem; cursor: pointer; box-shadow: 0 4px 20px rgba(0,0,0,0.25);
}

@media (max-width: 900px) {
    .admin-page { flex-direction: column; }
    .admin-sidebar {
        width: 280px; min-height: auto; position: fixed; top: 70px; left: -100%;
        z-index: 9998; height: calc(100vh - 70px); transition: left 0.3s;
        overflow-y: auto;
    }
    .admin-sidebar.open { left: 0; }
    .admin-main { padding: 24px 16px 60px; }
    .mobile-menu-btn { display: flex; align-items: center; justify-content: center; }
    .dashboard-grid { grid-template-columns: 1fr; }
    .stats-grid { grid-template-columns: 1fr 1fr; }
    .form-grid { grid-template-columns: 1fr; }
    .table-toolbar { flex-direction: column; align-items: stretch; }
    .search-input { width: 100%; }
}

@media (max-width: 480px) {
    .stats-grid { grid-template-columns: 1fr; }
    .admin-main { padding: 20px 14px 60px; }
}
</style>
@endpush

@section('content')
<div class="admin-page">
    {{-- Sidebar --}}
    <aside class="admin-sidebar" id="adminSidebar">
        {{-- Admin Profile --}}
        <div class="sidebar-profile">
            <div class="sidebar-profile-inner">
                <div class="sidebar-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 2)) }}</div>
                <div class="sidebar-profile-info">
                    <h3>{{ Auth::user()->name }}</h3>
                    <span class="sidebar-role"><i class="fas fa-shield-alt"></i> {{ t('Admin', 'مدير') }}</span>
                </div>
            </div>
        </div>

        {{-- Main Navigation --}}
        <div class="sidebar-section">
            <div class="sidebar-section-label">{{ t('Main', 'الرئيسية') }}</div>
            <ul class="admin-nav">
                <li>
                    <a href="{{ route('admin', ['tab' => 'dashboard']) }}" class="{{ $tab === 'dashboard' ? 'active' : '' }}">
                        <span class="nav-icon-wrap dashboard"><i class="fas fa-chart-pie"></i></span>
                        <span class="nav-text">
                            <span class="nav-label">{{ t('Dashboard', 'لوحة القيادة') }}</span>
                            <span class="nav-desc">{{ t('Analytics & overview', 'التحليلات والنظرة العامة') }}</span>
                        </span>
                    </a>
                </li>
            </ul>
        </div>

        <div class="sidebar-section">
            <div class="sidebar-section-label">{{ t('Content', 'المحتوى') }}</div>
            <ul class="admin-nav">
                <li>
                    <a href="{{ route('admin', ['tab' => 'places']) }}" class="{{ $tab === 'places' ? 'active' : '' }}">
                        <span class="nav-icon-wrap places"><i class="fas fa-map-marker-alt"></i></span>
                        <span class="nav-text">
                            <span class="nav-label">{{ t('Places', 'الأماكن') }}</span>
                            <span class="nav-desc">{{ t('Manage locations', 'إدارة المواقع') }}</span>
                        </span>
                        <span class="nav-badge">{{ $places->count() }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin', ['tab' => 'reviews']) }}" class="{{ $tab === 'reviews' ? 'active' : '' }}">
                        <span class="nav-icon-wrap reviews"><i class="fas fa-star"></i></span>
                        <span class="nav-text">
                            <span class="nav-label">{{ t('Reviews', 'المراجعات') }}</span>
                            <span class="nav-desc">{{ t('Ratings & feedback', 'التقييمات والملاحظات') }}</span>
                        </span>
                        <span class="nav-badge">{{ $totalReviews }}</span>
                    </a>
                </li>
            </ul>
        </div>

        <div class="sidebar-section">
            <div class="sidebar-section-label">{{ t('System', 'النظام') }}</div>
            <ul class="admin-nav">
                <li>
                    <a href="{{ route('admin', ['tab' => 'users']) }}" class="{{ $tab === 'users' ? 'active' : '' }}">
                        <span class="nav-icon-wrap users"><i class="fas fa-users"></i></span>
                        <span class="nav-text">
                            <span class="nav-label">{{ t('Users', 'المستخدمين') }}</span>
                            <span class="nav-desc">{{ t('Accounts & roles', 'الحسابات والأدوار') }}</span>
                        </span>
                        <span class="nav-badge">{{ $users->count() }}</span>
                    </a>
                </li>
            </ul>
        </div>

        {{-- Footer --}}
        <div class="sidebar-footer">
            <a href="{{ route('welcome') }}"><i class="fas fa-arrow-left"></i> {{ t('Back to Site', 'العودة للموقع') }}</a>
            <a href="{{ route('settings') }}"><i class="fas fa-cog"></i> {{ t('Settings', 'الإعدادات') }}</a>
        </div>
    </aside>

    {{-- Main Content --}}
    <main class="admin-main">
        @if (session('success'))
            <div class="admin-alert success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="admin-alert error"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="admin-alert error"><i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}</div>
        @endif

        {{-- ═══════════ DASHBOARD ═══════════ --}}
        @if ($tab === 'dashboard')
        <div class="admin-main-header">
            <h1>{{ t('Dashboard', 'لوحة القيادة') }}</h1>
            <p>{{ t('Overview of your tourism platform', 'نظرة عامة على منصة السياحة الخاصة بك') }}</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card-v2">
                <div class="stat-icon-v2 places"><i class="fas fa-map-marker-alt"></i></div>
                <div class="stat-info"><h4>{{ $places->count() }}</h4><p>{{ t('Total Places', 'إجمالي الأماكن') }}</p></div>
            </div>
            <div class="stat-card-v2">
                <div class="stat-icon-v2 users"><i class="fas fa-users"></i></div>
                <div class="stat-info"><h4>{{ $users->count() }}</h4><p>{{ t('Registered Users', 'المستخدمين المسجلين') }}</p></div>
            </div>
            <div class="stat-card-v2">
                <div class="stat-icon-v2 favs"><i class="fas fa-heart"></i></div>
                <div class="stat-info"><h4>{{ $totalFavs }}</h4><p>{{ t('Total Favorites', 'إجمالي المفضلة') }}</p></div>
            </div>
            <div class="stat-card-v2">
                <div class="stat-icon-v2 reviews"><i class="fas fa-star"></i></div>
                <div class="stat-info"><h4>{{ $totalReviews }}</h4><p>{{ t('Total Reviews', 'إجمالي المراجعات') }}</p></div>
            </div>
            <div class="stat-card-v2">
                <div class="stat-icon-v2 rating"><i class="fas fa-chart-line"></i></div>
                <div class="stat-info"><h4>{{ $avgRating ?: '—' }}</h4><p>{{ t('Avg Rating', 'متوسط التقييم') }}</p></div>
            </div>
        </div>

        <div class="dashboard-grid">
            {{-- Category Breakdown --}}
            <div class="admin-card-v2">
                <div class="card-header"><h3><i class="fas fa-layer-group"></i> {{ t('Categories', 'التصنيفات') }}</h3></div>
                <div class="card-body">
                    @php $maxCat = count($categories) ? max($categories) : 1; @endphp
                    <div class="category-list">
                        @foreach ($categories as $cat => $count)
                        <div class="category-item">
                            <span class="label">{{ $cat }}</span>
                            <div class="bar-wrap"><div class="bar {{ strtolower($cat) }}" style="width: {{ ($count / $maxCat) * 100 }}%"></div></div>
                            <span class="count">{{ $count }}</span>
                        </div>
                        @endforeach
                    </div>
                    @if(empty($categories))
                    <div class="empty-state"><i class="fas fa-layer-group"></i><p>{{ t('No places yet', 'لا توجد أماكن بعد') }}</p></div>
                    @endif
                </div>
            </div>

            {{-- Top Rated --}}
            <div class="admin-card-v2">
                <div class="card-header"><h3><i class="fas fa-trophy"></i> {{ t('Top Rated', 'الأعلى تقييماً') }}</h3></div>
                <div class="card-body">
                    @forelse ($topPlaces as $i => $tp)
                    <div class="top-place-item">
                        <div class="top-place-rank {{ $i === 0 ? 'gold' : ($i === 1 ? 'silver' : ($i === 2 ? 'bronze' : '')) }}">{{ $i + 1 }}</div>
                        <div class="top-place-info">
                            <div class="name">{{ $tp->name }}</div>
                            <div class="city">{{ $tp->city }}</div>
                        </div>
                        <div class="top-place-rating">
                            <i class="fas fa-star"></i> {{ number_format($tp->avg_rating, 1) }}
                            <span class="count">({{ $tp->review_count }})</span>
                        </div>
                    </div>
                    @empty
                    <div class="empty-state"><i class="fas fa-trophy"></i><p>{{ t('No reviews yet', 'لا توجد مراجعات بعد') }}</p></div>
                    @endforelse
                </div>
            </div>

            {{-- Recent Activity --}}
            <div class="admin-card-v2 full-width">
                <div class="card-header"><h3><i class="fas fa-clock"></i> {{ t('Recent Activity', 'النشاط الأخير') }}</h3></div>
                <div class="card-body">
                    @forelse ($recentReviews as $rv)
                    <div class="activity-item">
                        <div class="activity-avatar review"><i class="fas fa-star"></i></div>
                        <div class="activity-content">
                            <div class="activity-text">
                                <strong>{{ $rv->user->name ?? t('Unknown', 'مجهول') }}</strong>
                                {{ t('reviewed', 'قيّم') }}
                                <strong>{{ $rv->place->name ?? $rv->place_id }}</strong>
                                <span class="activity-stars">
                                    @for ($s = 1; $s <= 5; $s++)
                                        <i class="fas fa-star" style="opacity: {{ $s <= $rv->rating ? 1 : 0.2 }}"></i>
                                    @endfor
                                </span>
                            </div>
                            @if ($rv->comment)
                            <div class="review-comment">"{{ Str::limit($rv->comment, 100) }}"</div>
                            @endif
                            <div class="activity-time">{{ $rv->created_at->diffForHumans() }}</div>
                        </div>
                    </div>
                    @empty
                    <div class="empty-state"><i class="fas fa-clock"></i><p>{{ t('No recent activity', 'لا يوجد نشاط حديث') }}</p></div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- ═══════════ PLACES ═══════════ --}}
        @elseif ($tab === 'places')
        <div class="admin-main-header">
            <h1>{{ t('Places', 'الأماكن') }}</h1>
            <p>{{ t('Manage all tourism places', 'إدارة جميع الأماكن السياحية') }}</p>
        </div>

        <div class="admin-card-v2">
            <div class="card-header">
                <div class="table-toolbar">
                    <div class="search-wrap">
                        <i class="fas fa-search"></i>
                        <input type="text" class="search-input" id="placeSearch" placeholder="{{ t('Search places...', 'بحث عن الأماكن...') }}" onkeyup="filterTable('placeSearch', 'placesTable')">
                    </div>
                    <button class="btn-v2 primary" onclick="openPlaceModal()"><i class="fas fa-plus"></i> {{ t('Add Place', 'إضافة مكان') }}</button>
                </div>
            </div>
            <div style="overflow-x: auto;">
                <table class="admin-table-v2" id="placesTable">
                    <thead>
                        <tr>
                            <th>{{ t('Place', 'المكان') }}</th>
                            <th>{{ t('City', 'المدينة') }}</th>
                            <th>{{ t('Category', 'التصنيف') }}</th>
                            <th>{{ t('Coordinates', 'الإحداثيات') }}</th>
                            <th>{{ t('Actions', 'إجراءات') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($places as $p)
                        <tr>
                            <td>
                                <div class="place-cell">
                                    @if ($p->image)
                                    <img src="{{ $p->image }}" alt="" class="place-thumb" loading="lazy">
                                    @else
                                    <div class="place-thumb" style="display:flex;align-items:center;justify-content:center;"><i class="fas fa-image" style="color:var(--text-light);opacity:0.3;"></i></div>
                                    @endif
                                    <div class="place-name-col">
                                        <div class="en">{{ $p->name }}</div>
                                        @if ($p->name_ar)<div class="ar">{{ $p->name_ar }}</div>@endif
                                    </div>
                                </div>
                            </td>
                            <td>{{ $p->city }}</td>
                            <td><span class="badge {{ strtolower($p->category) }}">{{ $p->category }}</span></td>
                            <td style="font-size:0.78rem;color:var(--text-light);">{{ $p->lat }}, {{ $p->lng }}</td>
                            <td>
                                <div class="actions-cell">
                                    <button class="btn-v2 edit" onclick='editPlace(@json($p))'><i class="fas fa-edit"></i></button>
                                    <form method="POST" action="{{ route('admin.places.delete') }}" style="display:inline;" onsubmit="return confirm('{{ t('Delete this place?', 'حذف هذا المكان؟') }}');">
                                        @csrf
                                        <input type="hidden" name="place_id" value="{{ $p->id }}">
                                        <button type="submit" class="btn-v2 delete"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Place Modal --}}
        <div class="modal-v2" id="placeModal">
            <div class="modal-box">
                <div class="modal-box-header">
                    <div>
                        <h3 id="placeModalTitle">{{ t('Add New Place', 'إضافة مكان جديد') }}</h3>
                        <p>{{ t('Fill in the details below', 'املأ التفاصيل أدناه') }}</p>
                    </div>
                    <button type="button" class="modal-close-btn" onclick="closePlaceModal()"><i class="fas fa-times"></i></button>
                </div>
                <form method="POST" id="placeForm" action="{{ route('admin.places.store') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="original_id" id="placeOriginalId" value="">
                    <div class="modal-body">

                        {{-- Section: Basic Info --}}
                        <div class="form-section">
                            <div class="form-section-title"><i class="fas fa-info-circle"></i> {{ t('Basic Information', 'المعلومات الأساسية') }}</div>
                            <div class="form-grid">
                                <div class="fg"><label>{{ t('Place ID (slug)', 'معرف المكان') }}</label><input type="text" name="id" id="placeId" placeholder="e.g. wadi-rum" required></div>
                                <div class="fg" style="display:flex;flex-direction:column;justify-content:flex-end;">
                                    <label>{{ t('Category (Arabic)', 'التصنيف (عربي)') }}</label>
                                    <input type="text" name="category_ar" id="placeCategoryAr" dir="rtl" placeholder="{{ t('e.g. تاريخي', 'مثلاً: تاريخي') }}">
                                </div>
                            </div>
                        </div>

                        {{-- Section: Category --}}
                        <div class="form-section">
                            <div class="form-section-title"><i class="fas fa-tag"></i> {{ t('Category', 'التصنيف') }}</div>
                            <div class="category-picker">
                                <label class="category-option">
                                    <input type="radio" name="category" value="Historical" checked>
                                    <div class="category-card">
                                        <div class="category-icon historical"><i class="fas fa-landmark"></i></div>
                                        <span class="cat-label">{{ t('Historical', 'تاريخي') }}</span>
                                    </div>
                                </label>
                                <label class="category-option">
                                    <input type="radio" name="category" value="Nature">
                                    <div class="category-card">
                                        <div class="category-icon nature"><i class="fas fa-leaf"></i></div>
                                        <span class="cat-label">{{ t('Nature', 'طبيعة') }}</span>
                                    </div>
                                </label>
                                <label class="category-option">
                                    <input type="radio" name="category" value="Religious">
                                    <div class="category-card">
                                        <div class="category-icon religious"><i class="fas fa-mosque"></i></div>
                                        <span class="cat-label">{{ t('Religious', 'ديني') }}</span>
                                    </div>
                                </label>
                                <label class="category-option">
                                    <input type="radio" name="category" value="Adventure">
                                    <div class="category-card">
                                        <div class="category-icon adventure"><i class="fas fa-hiking"></i></div>
                                        <span class="cat-label">{{ t('Adventure', 'مغامرات') }}</span>
                                    </div>
                                </label>
                                <label class="category-option">
                                    <input type="radio" name="category" value="City">
                                    <div class="category-card">
                                        <div class="category-icon city"><i class="fas fa-city"></i></div>
                                        <span class="cat-label">{{ t('City', 'مدينة') }}</span>
                                    </div>
                                </label>
                            </div>
                        </div>

                        {{-- Section: Names --}}
                        <div class="form-section">
                            <div class="form-section-title"><i class="fas fa-font"></i> {{ t('Names & Location', 'الأسماء والموقع') }}</div>
                            <div class="form-grid">
                                <div class="fg"><label>{{ t('Name (English)', 'الاسم (إنجليزي)') }}</label><input type="text" name="name" id="placeName" required placeholder="e.g. Petra"></div>
                                <div class="fg"><label>{{ t('Name (Arabic)', 'الاسم (عربي)') }}</label><input type="text" name="name_ar" id="placeNameAr" dir="rtl" placeholder="مثلاً: البتراء"></div>
                            </div>
                            <div class="form-grid">
                                <div class="fg"><label>{{ t('City (English)', 'المدينة (إنجليزي)') }}</label><input type="text" name="city" id="placeCity" placeholder="e.g. Wadi Musa"></div>
                                <div class="fg"><label>{{ t('City (Arabic)', 'المدينة (عربي)') }}</label><input type="text" name="city_ar" id="placeCityAr" dir="rtl" placeholder="مثلاً: وادي موسى"></div>
                            </div>
                        </div>

                        {{-- Section: Map Picker --}}
                        <div class="form-section">
                            <div class="form-section-title"><i class="fas fa-map-pin"></i> {{ t('Pin on Map', 'حدد على الخريطة') }}</div>
                            <div class="map-picker-wrap">
                                <div class="map-picker-search">
                                    <i class="fas fa-search"></i>
                                    <input type="text" id="mapSearchInput" placeholder="{{ t('Search for a location...', 'ابحث عن موقع...') }}">
                                </div>
                                <div id="adminMapPicker" class="map-picker"></div>
                                <div class="map-picker-hint"><i class="fas fa-mouse-pointer"></i> {{ t('Click on map to set location', 'انقر على الخريطة لتحديد الموقع') }}</div>
                            </div>
                            <div class="coord-display">
                                <div class="coord-field">
                                    <label>{{ t('LAT', 'عرض') }}</label>
                                    <input type="number" name="lat" id="placeLat" step="0.000001" placeholder="31.9539">
                                </div>
                                <div class="coord-field">
                                    <label>{{ t('LNG', 'طول') }}</label>
                                    <input type="number" name="lng" id="placeLng" step="0.000001" placeholder="35.9106">
                                </div>
                            </div>
                        </div>

                        {{-- Section: Images --}}
                        <div class="form-section">
                            <div class="form-section-title"><i class="fas fa-images"></i> {{ t('Photos', 'الصور') }}</div>
                            <div class="image-upload-zone" id="imageDropZone">
                                <div class="upload-icon"><i class="fas fa-cloud-upload-alt"></i></div>
                                <div class="upload-text"><strong>{{ t('Click to upload', 'انقر للرفع') }}</strong> {{ t('or drag & drop', 'أو اسحب وأفلت') }}</div>
                                <div class="upload-hint">{{ t('JPG, PNG, WebP — max 5MB each', 'JPG, PNG, WebP — حد أقصى 5 ميغابايت لكل صورة') }}</div>
                                <input type="file" name="place_images[]" id="placeImagesInput" multiple accept="image/*">
                            </div>
                            <div class="image-previews" id="imagePreviews"></div>
                            <div class="fg" style="margin-top:12px;">
                                <label>{{ t('Or paste image URL', 'أو الصق رابط الصورة') }}</label>
                                <input type="url" name="image" id="placeImage" placeholder="https://example.com/photo.jpg">
                            </div>
                        </div>

                        {{-- Section: History --}}
                        <div class="form-section">
                            <div class="form-section-title"><i class="fas fa-history"></i> {{ t('Historical Details', 'التفاصيل التاريخية') }}</div>
                            <div class="form-grid">
                                <div class="fg"><label>{{ t('Year Established', 'سنة التأسيس') }}</label><input type="number" name="year_established" id="placeYear" placeholder="e.g. 312 BC → -312"></div>
                                <div class="fg"><label>{{ t('Era (English)', 'الحقبة (إنجليزي)') }}</label><input type="text" name="era" id="placeEra" placeholder="e.g. Nabataean"></div>
                            </div>
                            <div class="fg"><label>{{ t('Era (Arabic)', 'الحقبة (عربي)') }}</label><input type="text" name="era_ar" id="placeEraAr" dir="rtl" placeholder="مثلاً: نبطي"></div>
                        </div>

                        {{-- Section: Description --}}
                        <div class="form-section">
                            <div class="form-section-title"><i class="fas fa-align-left"></i> {{ t('Description', 'الوصف') }}</div>
                            <div class="fg"><label>{{ t('Description (English)', 'الوصف (إنجليزي)') }}</label><textarea name="description" id="placeDesc" rows="3" placeholder="{{ t('Write a compelling description...', 'اكتب وصفاً جذاباً...') }}"></textarea></div>
                            <div class="fg"><label>{{ t('Description (Arabic)', 'الوصف (عربي)') }}</label><textarea name="description_ar" id="placeDescAr" rows="3" dir="rtl" placeholder="{{ t('اكتب وصفاً جذاباً...', 'اكتب وصفاً جذاباً...') }}"></textarea></div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn-v2" style="background:var(--bg-light);color:var(--text-body);" onclick="closePlaceModal()">{{ t('Cancel', 'إلغاء') }}</button>
                        <button type="submit" class="btn-v2 primary"><i class="fas fa-save"></i> {{ t('Save Place', 'حفظ المكان') }}</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ═══════════ USERS ═══════════ --}}
        @elseif ($tab === 'users')
        <div class="admin-main-header">
            <h1>{{ t('Users', 'المستخدمين') }}</h1>
            <p>{{ t('Manage registered users and roles', 'إدارة المستخدمين المسجلين والأدوار') }}</p>
        </div>

        <div class="admin-card-v2">
            <div class="card-header">
                <div class="table-toolbar">
                    <div class="search-wrap">
                        <i class="fas fa-search"></i>
                        <input type="text" class="search-input" id="userSearch" placeholder="{{ t('Search users...', 'بحث عن المستخدمين...') }}" onkeyup="filterTable('userSearch', 'usersTable')">
                    </div>
                    <span style="font-size:0.82rem;color:var(--text-light);">{{ $users->count() }} {{ t('total', 'إجمالي') }}</span>
                </div>
            </div>
            <div style="overflow-x: auto;">
                <table class="admin-table-v2" id="usersTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>{{ t('Name', 'الاسم') }}</th>
                            <th>{{ t('Email', 'البريد') }}</th>
                            <th>{{ t('Role', 'الدور') }}</th>
                            <th>{{ t('Joined', 'انضم') }}</th>
                            <th>{{ t('Actions', 'إجراءات') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $u)
                        <tr>
                            <td style="font-weight:600;color:var(--text-light);">#{{ $u->id }}</td>
                            <td style="font-weight:600;">{{ $u->name }}</td>
                            <td>{{ $u->email }}</td>
                            <td><span class="badge {{ trim($u->role) }}-role">{{ trim($u->role) }}</span></td>
                            <td style="font-size:0.82rem;color:var(--text-light);">{{ $u->created_at->format('M j, Y') }}</td>
                            <td>
                                <div class="actions-cell">
                                    @php $userData = $u->only(['id','name','email','role']); @endphp
                                    <button class="btn-v2 edit" onclick='editUser(@json($userData))'><i class="fas fa-edit"></i></button>
                                    @if ($u->id !== Auth::id())
                                    <form method="POST" action="{{ route('admin.users.delete') }}" style="display:inline;" onsubmit="return confirm('{{ t('Delete this user?', 'حذف هذا المستخدم؟') }}');">
                                        @csrf
                                        <input type="hidden" name="user_id" value="{{ $u->id }}">
                                        <button type="submit" class="btn-v2 delete"><i class="fas fa-trash"></i></button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- User Edit Modal --}}
        <div class="modal-v2" id="userModal">
            <div class="modal-box">
                <div class="modal-box-header">
                    <h3>{{ t('Edit User', 'تعديل المستخدم') }}</h3>
                    <p>{{ t('Update user details and role', 'تحديث بيانات المستخدم والدور') }}</p>
                </div>
                <form method="POST" id="userForm" action="{{ route('admin.users.update') }}">
                    @csrf
                    <input type="hidden" name="user_id" id="editUserId" value="">
                    <div class="modal-body">
                        <div class="fg"><label>{{ t('Full Name', 'الاسم الكامل') }}</label><input type="text" name="name" id="editUserName" required></div>
                        <div class="fg"><label>{{ t('Email', 'البريد الإلكتروني') }}</label><input type="email" name="email" id="editUserEmail" required></div>
                        <div class="fg"><label>{{ t('Role', 'الدور') }}</label>
                            <select name="role" id="editUserRole">
                                <option value="user">{{ t('User', 'مستخدم') }}</option>
                                <option value="admin">{{ t('Admin', 'مدير') }}</option>
                            </select>
                        </div>
                        <div class="fg"><label>{{ t('New Password', 'كلمة مرور جديدة') }}</label><input type="password" name="new_password" id="editUserPass" placeholder="{{ t('Leave empty to keep current', 'اتركها فارغة للإبقاء على الحالية') }}"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn-v2" style="background:var(--bg-light);color:var(--text-body);" onclick="closeUserModal()">{{ t('Cancel', 'إلغاء') }}</button>
                        <button type="submit" class="btn-v2 primary"><i class="fas fa-save"></i> {{ t('Save', 'حفظ') }}</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ═══════════ REVIEWS ═══════════ --}}
        @elseif ($tab === 'reviews')
        <div class="admin-main-header">
            <h1>{{ t('Reviews', 'المراجعات') }}</h1>
            <p>{{ t('Manage user reviews and ratings', 'إدارة مراجعات وتقييمات المستخدمين') }}</p>
        </div>

        <div class="admin-card-v2">
            <div class="card-header">
                <h3><i class="fas fa-star"></i> {{ t('All Reviews', 'جميع المراجعات') }} ({{ $totalReviews }})</h3>
            </div>
            <div class="card-body">
                @forelse ($recentReviews as $rv)
                <div class="review-item">
                    <div class="review-main">
                        <div class="review-header">
                            <span class="review-user">{{ $rv->user->name ?? t('Deleted User', 'مستخدم محذوف') }}</span>
                            <span class="review-place-link">{{ t('on', 'في') }} <strong>{{ $rv->place->name ?? $rv->place_id }}</strong></span>
                            <span class="review-stars">
                                @for ($s = 1; $s <= 5; $s++)
                                    <i class="fas fa-star" style="opacity: {{ $s <= $rv->rating ? 1 : 0.2 }}"></i>
                                @endfor
                            </span>
                        </div>
                        @if ($rv->comment)
                        <div class="review-comment">{{ $rv->comment }}</div>
                        @endif
                        <div class="review-date">{{ $rv->created_at->format('M j, Y \a\t g:i A') }} &middot; {{ $rv->created_at->diffForHumans() }}</div>
                    </div>
                    <div class="review-actions">
                        <form method="POST" action="{{ route('admin.reviews.delete') }}" onsubmit="return confirm('{{ t('Delete this review?', 'حذف هذه المراجعة؟') }}');">
                            @csrf
                            <input type="hidden" name="review_id" value="{{ $rv->id }}">
                            <button type="submit" class="btn-v2 delete"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </div>
                @empty
                <div class="empty-state">
                    <i class="fas fa-star"></i>
                    <p>{{ t('No reviews yet', 'لا توجد مراجعات بعد') }}</p>
                </div>
                @endforelse
            </div>
        </div>
        @endif
    </main>

    {{-- Mobile menu button --}}
    <button class="mobile-menu-btn" onclick="document.getElementById('adminSidebar').classList.toggle('open')">
        <i class="fas fa-bars"></i>
    </button>
</div>
@endsection

@push('scripts')
<script src="https://maps.googleapis.com/maps/api/js?key={{ $googleMapsApiKey }}&libraries=places&callback=adminMapsReady" async defer></script>
<script>
let adminPickerMap = null;
let adminPickerMarker = null;
let adminSearchBox = null;
let pendingFiles = []; // files user selected for upload
let existingImages = []; // URLs of already-uploaded images on edit

// ─── Google Maps ready ───
function adminMapsReady() {
    // Map will be initialized when modal opens
}

function initPickerMap(lat, lng) {
    const center = { lat: lat || 31.9539, lng: lng || 35.9106 };
    if (adminPickerMap) {
        adminPickerMap.setCenter(center);
        if (adminPickerMarker) adminPickerMarker.setPosition(center);
        return;
    }
    adminPickerMap = new google.maps.Map(document.getElementById('adminMapPicker'), {
        center: center,
        zoom: lat ? 14 : 8,
        mapTypeControl: false,
        streetViewControl: false,
        fullscreenControl: false,
        styles: [
            { featureType: 'poi', stylers: [{ visibility: 'off' }] },
            { featureType: 'transit', stylers: [{ visibility: 'off' }] }
        ]
    });

    adminPickerMarker = new google.maps.Marker({
        position: center,
        map: adminPickerMap,
        draggable: true,
        animation: google.maps.Animation.DROP,
        icon: {
            path: 'M12 0C5.4 0 0 5.4 0 12c0 9 12 24 12 24s12-15 12-24C24 5.4 18.6 0 12 0zm0 18c-3.3 0-6-2.7-6-6s2.7-6 6-6 6 2.7 6 6-2.7 6-6 6z',
            fillColor: '#e74c3c',
            fillOpacity: 1,
            strokeColor: '#c0392b',
            strokeWeight: 1,
            scale: 1.4,
            anchor: new google.maps.Point(12, 36)
        }
    });

    // Click map to move marker
    adminPickerMap.addListener('click', function(e) {
        var pos = e.latLng;
        adminPickerMarker.setPosition(pos);
        document.getElementById('placeLat').value = pos.lat().toFixed(6);
        document.getElementById('placeLng').value = pos.lng().toFixed(6);
    });

    // Drag marker
    adminPickerMarker.addListener('dragend', function(e) {
        document.getElementById('placeLat').value = e.latLng.lat().toFixed(6);
        document.getElementById('placeLng').value = e.latLng.lng().toFixed(6);
    });

    // Search box
    var searchInput = document.getElementById('mapSearchInput');
    adminSearchBox = new google.maps.places.SearchBox(searchInput);
    adminSearchBox.addListener('places_changed', function() {
        var places = adminSearchBox.getPlaces();
        if (places.length === 0) return;
        var place = places[0];
        if (!place.geometry) return;
        var loc = place.geometry.location;
        adminPickerMap.setCenter(loc);
        adminPickerMap.setZoom(15);
        adminPickerMarker.setPosition(loc);
        document.getElementById('placeLat').value = loc.lat().toFixed(6);
        document.getElementById('placeLng').value = loc.lng().toFixed(6);
    });
}

// Sync manual coord input → marker
document.getElementById('placeLat')?.addEventListener('change', syncMarkerFromInputs);
document.getElementById('placeLng')?.addEventListener('change', syncMarkerFromInputs);
function syncMarkerFromInputs() {
    var lat = parseFloat(document.getElementById('placeLat').value);
    var lng = parseFloat(document.getElementById('placeLng').value);
    if (!isNaN(lat) && !isNaN(lng) && adminPickerMarker) {
        var pos = { lat: lat, lng: lng };
        adminPickerMarker.setPosition(pos);
        adminPickerMap.panTo(pos);
    }
}

// ─── Image Upload Logic ───
var dropZone = document.getElementById('imageDropZone');
var fileInput = document.getElementById('placeImagesInput');

if (dropZone) {
    dropZone.addEventListener('click', function() { fileInput.click(); });
    dropZone.addEventListener('dragover', function(e) { e.preventDefault(); this.classList.add('dragover'); });
    dropZone.addEventListener('dragleave', function() { this.classList.remove('dragover'); });
    dropZone.addEventListener('drop', function(e) {
        e.preventDefault();
        this.classList.remove('dragover');
        handleNewFiles(e.dataTransfer.files);
    });
    fileInput.addEventListener('change', function() {
        handleNewFiles(this.files);
        this.value = ''; // reset so same file can be re-selected
    });
}

function handleNewFiles(fileList) {
    for (var i = 0; i < fileList.length; i++) {
        if (fileList[i].size > 5 * 1024 * 1024) {
            alert('File too large: ' + fileList[i].name);
            continue;
        }
        pendingFiles.push(fileList[i]);
    }
    renderImagePreviews();
}

function renderImagePreviews() {
    var container = document.getElementById('imagePreviews');
    container.innerHTML = '';

    // Existing images (from edit)
    existingImages.forEach(function(url, i) {
        var div = document.createElement('div');
        div.className = 'img-preview-item' + (i === 0 && pendingFiles.length === 0 ? ' main-img' : '');
        div.innerHTML = '<img src="' + url + '">' +
            '<input type="hidden" name="keep_images[]" value="' + url + '">' +
            '<button type="button" class="remove-img" onclick="removeExistingImage(' + i + ')"><i class="fas fa-times"></i></button>';
        container.appendChild(div);
    });

    // New files
    pendingFiles.forEach(function(file, i) {
        var div = document.createElement('div');
        div.className = 'img-preview-item' + (i === 0 && existingImages.length === 0 ? ' main-img' : '');
        var reader = new FileReader();
        reader.onload = function(e) {
            div.innerHTML = '<img src="' + e.target.result + '">' +
                '<button type="button" class="remove-img" onclick="removePendingFile(' + i + ')"><i class="fas fa-times"></i></button>';
        };
        reader.readAsDataURL(file);
        container.appendChild(div);
    });

    // Rebuild the file input with pending files
    syncFileInput();
}

function removeExistingImage(index) {
    existingImages.splice(index, 1);
    renderImagePreviews();
}

function removePendingFile(index) {
    pendingFiles.splice(index, 1);
    renderImagePreviews();
}

function syncFileInput() {
    var dt = new DataTransfer();
    pendingFiles.forEach(function(f) { dt.items.add(f); });
    document.getElementById('placeImagesInput').files = dt.files;
}

// ─── Modal Functions ───
function openPlaceModal() {
    document.getElementById('placeModalTitle').textContent = {!! json_encode(t('Add New Place', 'إضافة مكان جديد')) !!};
    document.getElementById('placeForm').action = '{{ route("admin.places.store") }}';
    document.getElementById('placeForm').reset();
    document.getElementById('placeOriginalId').value = '';
    document.getElementById('placeId').readOnly = false;
    pendingFiles = [];
    existingImages = [];
    renderImagePreviews();
    // Reset category picker to Historical
    var hist = document.querySelector('input[name="category"][value="Historical"]');
    if (hist) hist.checked = true;
    document.getElementById('placeModal').classList.add('show');
    // Init map after modal visible
    setTimeout(function() { initPickerMap(null, null); }, 300);
}

function editPlace(p) {
    document.getElementById('placeModalTitle').textContent = {!! json_encode(t('Edit Place', 'تعديل المكان')) !!};
    document.getElementById('placeForm').action = '{{ route("admin.places.update") }}';
    document.getElementById('placeOriginalId').value = p.id;
    document.getElementById('placeId').value = p.id;
    document.getElementById('placeId').readOnly = true;
    document.getElementById('placeName').value = p.name || '';
    document.getElementById('placeNameAr').value = p.name_ar || '';
    document.getElementById('placeCity').value = p.city || '';
    document.getElementById('placeCityAr').value = p.city_ar || '';
    // Set category radio
    var catRadio = document.querySelector('input[name="category"][value="' + (p.category || 'Historical') + '"]');
    if (catRadio) catRadio.checked = true;
    document.getElementById('placeCategoryAr').value = p.category_ar || '';
    document.getElementById('placeLat').value = p.lat || '';
    document.getElementById('placeLng').value = p.lng || '';
    document.getElementById('placeYear').value = p.year_established || '';
    document.getElementById('placeEra').value = p.era || '';
    document.getElementById('placeEraAr').value = p.era_ar || '';
    document.getElementById('placeImage').value = p.image || '';
    document.getElementById('placeDesc').value = p.description || '';
    document.getElementById('placeDescAr').value = p.description_ar || '';

    // Existing images
    pendingFiles = [];
    existingImages = Array.isArray(p.images) ? p.images.slice() : [];
    renderImagePreviews();

    document.getElementById('placeModal').classList.add('show');
    setTimeout(function() {
        initPickerMap(p.lat || null, p.lng || null);
    }, 300);
}

function closePlaceModal() { document.getElementById('placeModal').classList.remove('show'); }
document.getElementById('placeModal')?.addEventListener('click', function(e) { if (e.target === this) closePlaceModal(); });

function filterTable(inputId, tableId) {
    var q = document.getElementById(inputId).value.toLowerCase();
    var rows = document.getElementById(tableId).querySelectorAll('tbody tr');
    rows.forEach(function(row) {
        row.style.display = row.textContent.toLowerCase().indexOf(q) > -1 ? '' : 'none';
    });
}

function editUser(u) {
    document.getElementById('editUserId').value = u.id;
    document.getElementById('editUserName').value = u.name;
    document.getElementById('editUserEmail').value = u.email;
    document.getElementById('editUserRole').value = (u.role || 'user').trim();
    document.getElementById('editUserPass').value = '';
    document.getElementById('userModal').classList.add('show');
}

function closeUserModal() { document.getElementById('userModal').classList.remove('show'); }
document.getElementById('userModal')?.addEventListener('click', function(e) { if (e.target === this) closeUserModal(); });

// Close sidebar on mobile when clicking outside
document.querySelector('.admin-main')?.addEventListener('click', function() {
    document.getElementById('adminSidebar')?.classList.remove('open');
});
</script>
@endpush
