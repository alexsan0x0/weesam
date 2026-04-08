// app.js — Session management, API helpers, page initialization
var API_BASE = '/';
var App = (function() {
    var session = null;

    function apiCall(url, options) {
        if (url.indexOf('api/') === 0) url = API_BASE + url;
        options = options || {};
        options.credentials = 'same-origin';
        return fetch(url, options).then(function(r) { return r.json(); });
    }

    function apiPost(url, data) {
        return apiCall(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        });
    }

    function loadSession() {
        return apiCall('api/session.php').then(function(data) {
            if (data.success) {
                session = data;
                I18N.setLang(data.lang);
            }
            return data;
        });
    }

    function getSession() {
        return session;
    }

    function isLoggedIn() {
        return session && session.loggedIn;
    }

    function isAdmin() {
        return session && session.isAdmin;
    }

    function getUser() {
        return session ? session.user : null;
    }

    function getConfig() {
        return session ? session.config : {};
    }

    function setLang(newLang) {
        return apiPost('api/session.php', { lang: newLang }).then(function() {
            location.reload();
        });
    }

    function requireLogin() {
        if (!isLoggedIn()) {
            window.location.href = 'login.html';
            return false;
        }
        return true;
    }

    function requireAdmin() {
        if (!isLoggedIn() || !isAdmin()) {
            window.location.href = 'index.html';
            return false;
        }
        return true;
    }

    function sanitize(str) {
        if (!str) return '';
        var div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
    }

    function getField(obj, field) {
        if (I18N.isArabic() && obj[field + '_ar']) return obj[field + '_ar'];
        return obj[field] || '';
    }

    // Initialize page: load session, render components, call callback
    function init(callback) {
        loadSession().then(function() {
            Components.renderHeader();
            Components.renderFooter();
            if (isLoggedIn()) {
                Components.renderChat();
            }
            if (callback) callback();
        });
    }

    return {
        apiCall: apiCall,
        apiPost: apiPost,
        loadSession: loadSession,
        getSession: getSession,
        isLoggedIn: isLoggedIn,
        isAdmin: isAdmin,
        getUser: getUser,
        getConfig: getConfig,
        setLang: setLang,
        requireLogin: requireLogin,
        requireAdmin: requireAdmin,
        sanitize: sanitize,
        getField: getField,
        init: init
    };
})();
