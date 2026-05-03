// components.js — Shared header, footer, chat widget
var Components = (function () {
  function renderHeader() {
    var el = document.getElementById("site-header");
    if (!el) return;

    var user = App.getUser();
    var currentPage =
      location.pathname.split("/").pop().replace(".html", "") || "index";
    var isAr = I18N.isArabic();
    var toggleLang = isAr ? "en" : "ar";

    var navLinksHtml = "";
    navLinksHtml +=
      '<li><a href="index.html" class="' +
      (currentPage === "index" ? "active" : "") +
      '">' +
      I18N.t("Home") +
      "</a></li>";

    if (user) {
      navLinksHtml +=
        '<li><a href="map.html" class="' +
        (currentPage === "map" ? "active" : "") +
        '">' +
        I18N.t("Explore Map") +
        "</a></li>";
      navLinksHtml +=
        '<li><a href="timeline.html" class="' +
        (currentPage === "timeline" ? "active" : "") +
        '">' +
        I18N.t("Timeline") +
        "</a></li>";
      navLinksHtml +=
        '<li><a href="hotels.html" class="' +
        (currentPage === "hotels" ? "active" : "") +
        '">' +
        I18N.t("Hotels") +
        "</a></li>";
    }

    navLinksHtml +=
      '<li><a href="about.html" class="' +
      (currentPage === "about" ? "active" : "") +
      '">' +
      I18N.t("About") +
      "</a></li>";

    if (user) {
      navLinksHtml +=
        '<li><a href="favorites.html" class="' +
        (currentPage === "favorites" ? "active" : "") +
        '">' +
        I18N.t("Favorites") +
        "</a></li>";

      var initial = user.name ? user.name.charAt(0).toUpperCase() : "?";
      navLinksHtml +=
        '<li class="nav-user-dropdown">' +
        '<button class="user-avatar-btn" id="userAvatarBtn" title="' +
        App.sanitize(user.name) +
        '">' +
        '<span class="user-avatar-circle">' +
        initial +
        "</span>" +
        "</button>" +
        '<div class="user-dropdown" id="userDropdown">' +
        '<div class="dropdown-header">' +
        '<span class="dropdown-avatar">' +
        initial +
        "</span>" +
        '<div class="dropdown-user-info"><strong>' +
        App.sanitize(user.name) +
        "</strong><small>" +
        App.sanitize(user.email) +
        "</small></div>" +
        "</div>" +
        '<div class="dropdown-divider"></div>' +
        '<a href="settings.html" class="dropdown-item"><i class="fas fa-cog"></i> ' +
        I18N.t("Settings") +
        "</a>";

      if (App.isAdmin()) {
        navLinksHtml +=
          '<a href="admin.html" class="dropdown-item"><i class="fas fa-shield-alt"></i> ' +
          I18N.t("Admin Panel") +
          "</a>";
      }

      navLinksHtml +=
        '<div class="dropdown-divider"></div>' +
        '<a href="#" class="dropdown-item dropdown-logout" id="logoutBtn"><i class="fas fa-sign-out-alt"></i> ' +
        I18N.t("Logout") +
        "</a>" +
        "</div></li>";
    } else {
      navLinksHtml +=
        '<li><a href="login.html" class="btn-login ' +
        (currentPage === "login" ? "active" : "") +
        '">' +
        I18N.t("Login") +
        "</a></li>";
    }

    var langBtnLabel = isAr ? "EN" : "عربي";
    var langTitle = isAr ? "Switch to English" : "التبديل للعربية";

    el.innerHTML =
      '<nav class="navbar" id="navbar">' +
      '<div class="nav-container">' +
      '<a href="index.html" class="nav-logo"><i class="fas fa-compass"></i><span>Dalili</span></a>' +
      '<ul class="nav-links" id="navLinks">' +
      navLinksHtml +
      "</ul>" +
      '<a href="#" class="btn-lang" id="langToggle" title="' +
      langTitle +
      '">' +
      '<i class="fas fa-globe"></i><span>' +
      langBtnLabel +
      "</span></a>" +
      '<button class="nav-toggle" id="navToggle" aria-label="Toggle navigation"><span></span><span></span><span></span></button>' +
      "</div></nav>";

    // Bind events
    var navToggle = document.getElementById("navToggle");
    var navLinks = document.getElementById("navLinks");
    if (navToggle && navLinks) {
      navToggle.addEventListener("click", function () {
        navLinks.classList.toggle("show");
        navToggle.classList.toggle("active");
      });
      document.addEventListener("click", function (e) {
        if (!navToggle.contains(e.target) && !navLinks.contains(e.target)) {
          navLinks.classList.remove("show");
          navToggle.classList.remove("active");
        }
      });
    }

    var avatarBtn = document.getElementById("userAvatarBtn");
    var userDropdown = document.getElementById("userDropdown");
    if (avatarBtn && userDropdown) {
      avatarBtn.addEventListener("click", function (e) {
        e.stopPropagation();
        userDropdown.classList.toggle("show");
      });
      document.addEventListener("click", function (e) {
        if (!userDropdown.contains(e.target) && !avatarBtn.contains(e.target)) {
          userDropdown.classList.remove("show");
        }
      });
    }

    var langToggle = document.getElementById("langToggle");
    if (langToggle) {
      langToggle.addEventListener("click", function (e) {
        e.preventDefault();
        App.setLang(toggleLang);
      });
    }

    var logoutBtn = document.getElementById("logoutBtn");
    if (logoutBtn) {
      logoutBtn.addEventListener("click", function (e) {
        e.preventDefault();
        App.apiCall("api/logout.php").then(function () {
          window.location.href = "index.html";
        });
      });
    }

    // Scroll shadow
    var navbar = document.getElementById("navbar");
    window.addEventListener("scroll", function () {
      if (!navbar) return;
      navbar.style.boxShadow =
        window.scrollY > 50
          ? "0 4px 30px rgba(0,0,0,0.12)"
          : "0 2px 20px rgba(0,0,0,0.08)";
    });
  }

  function renderFooter() {
    var el = document.getElementById("site-footer");
    if (!el) return;

    var isAr = I18N.isArabic();
    var year = new Date().getFullYear();

    el.innerHTML =
      '<footer class="site-footer"><div class="footer-container">' +
      '<div class="footer-top">' +
      '<div class="footer-brand">' +
      '<a href="index.html" class="footer-logo"><i class="fas fa-compass"></i><span>Dalili</span></a>' +
      "<p>" +
      I18N.t(
        "Your intelligent guide to exploring Jordan's most beautiful destinations. Powered by AI and interactive maps.",
      ) +
      "</p>" +
      "</div>" +
      '<div class="footer-links"><h4>' +
      I18N.t("Quick Links") +
      "</h4><ul>" +
      '<li><a href="index.html">' +
      I18N.t("Home") +
      "</a></li>" +
      '<li><a href="map.html">' +
      I18N.t("Explore Map") +
      "</a></li>" +
      '<li><a href="hotels.html">' +
      I18N.t("Nearby Hotels") +
      "</a></li>" +
      '<li><a href="timeline.html">' +
      I18N.t("Timeline") +
      "</a></li>" +
      '<li><a href="about.html">' +
      I18N.t("About Dalili") +
      "</a></li>" +
      "</ul></div>" +
      '<div class="footer-links"><h4>' +
      I18N.t("Popular Destinations") +
      "</h4><ul>" +
      '<li><a href="map.html?place=petra">' +
      I18N.t("Petra") +
      "</a></li>" +
      '<li><a href="map.html?place=wadi-rum">' +
      I18N.t("Wadi Rum") +
      "</a></li>" +
      '<li><a href="map.html?place=dead-sea">' +
      I18N.t("Dead Sea") +
      "</a></li>" +
      '<li><a href="map.html?place=jerash">' +
      I18N.t("Jerash") +
      "</a></li>" +
      "</ul></div>" +
      '<div class="footer-links"><h4>' +
      I18N.t("Contact") +
      "</h4><ul>" +
      '<li><i class="fas fa-university"></i> ' +
      I18N.t("Mutah University, Karak") +
      "</li>" +
      '<li><i class="fas fa-envelope"></i> dalili@mutah.edu.jo</li>' +
      '<li><i class="fas fa-map-marker-alt"></i> ' +
      I18N.t("Karak, Jordan") +
      "</li>" +
      "</ul></div>" +
      "</div>" +
      '<div class="footer-bottom">' +
      "<p>&copy; " +
      year +
      " Dalili - " +
      I18N.t("Mutah University. All rights reserved.") +
      "</p>" +
      '<p class="footer-credits">' +
      I18N.t("Faculty of Information Technology - Graduation Project") +
      "</p>" +
      "</div></div></footer>";
  }

  function renderChat() {
    var el = document.getElementById("site-chat");
    if (!el || !App.isLoggedIn()) return;

    var isAr = I18N.isArabic();

    el.innerHTML =
      '<input type="hidden" id="siteLang" value="' +
      I18N.getLang() +
      '">' +
      '<div class="chat-fab" id="chatFab" title="' +
      I18N.t("Chat with Abu Mahmoud") +
      '">' +
      '<i class="fas fa-comments"></i><div class="chat-fab-pulse"></div></div>' +
      '<div class="chat-widget" id="chatWidget">' +
      '<div class="chat-widget-header">' +
      '<div class="chat-widget-header-left">' +
      '<div class="chat-avatar-widget"><i class="fas fa-user-tie"></i><span class="online-dot"></span></div>' +
      "<div><h4>" +
      I18N.t("Abu Mahmoud") +
      "</h4><p>" +
      I18N.t("AI Tourism Guide") +
      "</p></div></div>" +
      '<div class="chat-widget-actions">' +
      '<button class="chat-widget-btn" id="chatMinimize" title="' +
      I18N.t("Minimize") +
      '"><i class="fas fa-minus"></i></button>' +
      '<button class="chat-widget-btn" id="chatClose" title="' +
      I18N.t("Close") +
      '"><i class="fas fa-times"></i></button>' +
      "</div></div>" +
      '<div class="chat-widget-messages" id="chatMessages">' +
      '<div class="chat-message bot"><div class="bot-avatar"><i class="fas fa-user-tie"></i></div>' +
      '<div class="msg-bubble">' +
      I18N.t(
        "Ahlan wa sahlan! I'm Abu Mahmoud, your virtual guide to Jordan. Ask me anything about tourist places, history, food, or travel tips! 🇯🇴",
      ) +
      '<div class="msg-time">' +
      I18N.t("Abu Mahmoud") +
      "</div></div></div></div>" +
      '<div class="typing-indicator" id="typingIndicator">' +
      '<div class="bot-avatar"><i class="fas fa-user-tie"></i></div>' +
      '<div class="typing-dots"><span></span><span></span><span></span></div></div>' +
      '<div class="chat-widget-suggestions" id="chatSuggestions">' +
      '<button class="suggestion-chip" data-msg="' +
      I18N.t("What are the best places to visit in Jordan?") +
      '">' +
      I18N.t("Best places to visit") +
      "</button>" +
      '<button class="suggestion-chip" data-msg="' +
      I18N.t("Tell me about Petra") +
      '">' +
      I18N.t("About Petra") +
      "</button>" +
      '<button class="suggestion-chip" data-msg="' +
      I18N.t("Best food in Jordan?") +
      '">' +
      I18N.t("Local food") +
      "</button>" +
      "</div>" +
      '<div class="chat-widget-input">' +
      '<input type="text" id="chatInput" placeholder="' +
      I18N.t("Ask Abu Mahmoud anything...") +
      '" autocomplete="off">' +
      '<button class="chat-send-btn" id="chatSendBtn"><i class="fas fa-paper-plane"></i></button>' +
      "</div></div>";

    // Load chat.js behavior
    initChatWidget();
  }

  function initChatWidget() {
    var chatFab = document.getElementById("chatFab");
    var chatWidget = document.getElementById("chatWidget");
    var chatClose = document.getElementById("chatClose");
    var chatMinimize = document.getElementById("chatMinimize");
    var chatInput = document.getElementById("chatInput");
    var chatSendBtn = document.getElementById("chatSendBtn");
    var chatMessages = document.getElementById("chatMessages");
    var typingIndicator = document.getElementById("typingIndicator");
    var chatSuggestions = document.getElementById("chatSuggestions");

    if (!chatFab || !chatWidget) return;

    var isOpen = false;
    var hasBeenOpened = false;
    var isAr = I18N.isArabic();

    chatFab.addEventListener("click", function () {
      isOpen = !isOpen;
      chatWidget.classList.toggle("open", isOpen);
      chatFab.classList.toggle("active", isOpen);
      if (isOpen && !hasBeenOpened) {
        hasBeenOpened = true;
        chatMessages.scrollTop = chatMessages.scrollHeight;
      }
      if (isOpen && chatInput) {
        setTimeout(function () {
          chatInput.focus();
        }, 300);
      }
    });

    if (chatClose) chatClose.addEventListener("click", closeChat);
    if (chatMinimize) chatMinimize.addEventListener("click", closeChat);

    function closeChat() {
      isOpen = false;
      chatWidget.classList.remove("open");
      chatFab.classList.remove("active");
    }

    if (chatSuggestions) {
      chatSuggestions
        .querySelectorAll(".suggestion-chip")
        .forEach(function (chip) {
          chip.addEventListener("click", function () {
            chatInput.value = chip.getAttribute("data-msg");
            sendMessage();
          });
        });
    }

    if (chatSendBtn) chatSendBtn.addEventListener("click", sendMessage);
    if (chatInput)
      chatInput.addEventListener("keydown", function (e) {
        if (e.key === "Enter" && !e.shiftKey) {
          e.preventDefault();
          sendMessage();
        }
      });

    function sendMessage() {
      var message = chatInput.value.trim();
      if (!message) return;
      if (chatSuggestions) chatSuggestions.style.display = "none";
      appendMessage(message, "user");
      chatInput.value = "";
      chatInput.focus();
      showTyping(true);

      fetch(API_BASE + "api/chat.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        credentials: "same-origin",
        body: JSON.stringify({ message: message }),
      })
        .then(function (res) {
          return res.text().then(function (text) {
            try {
              return JSON.parse(text);
            } catch (e) {
              return {
                success: false,
                message: text || "Invalid server response.",
              };
            }
          });
        })
        .then(function (data) {
          showTyping(false);
          if (data.success) {
            appendMessage(data.response, "bot");
          } else {
            appendMessage(
              data.message ||
                (isAr
                  ? "عذراً، لم أتمكن من معالجة طلبك الآن."
                  : "Sorry, I could not process your request."),
              "bot",
            );
          }
        })
        .catch(function () {
          showTyping(false);
          appendMessage(isAr ? "خطأ في الاتصال." : "Connection error.", "bot");
        });
    }

    function appendMessage(text, sender) {
      var wrapper = document.createElement("div");
      wrapper.className = "chat-message " + sender;
      if (sender === "bot") {
        var avatarDiv = document.createElement("div");
        avatarDiv.className = "bot-avatar";
        avatarDiv.innerHTML = '<i class="fas fa-user-tie"></i>';
        wrapper.appendChild(avatarDiv);
      }
      var bubble = document.createElement("div");
      bubble.className = "msg-bubble";
      var formattedText = text
        .replace(/\*\*(.*?)\*\*/g, "<strong>$1</strong>")
        .replace(/\*(.*?)\*/g, "<em>$1</em>")
        .replace(/\n/g, "<br>");
      bubble.innerHTML = formattedText;

      var timeSpan = document.createElement("div");
      timeSpan.className = "msg-time";
      var now = new Date();
      var hours = now.getHours();
      var minutes = now.getMinutes();
      var ampm = hours >= 12 ? "PM" : "AM";
      hours = hours % 12 || 12;
      minutes = minutes < 10 ? "0" + minutes : minutes;
      timeSpan.textContent =
        (sender === "bot" ? I18N.t("Abu Mahmoud") : I18N.t("You")) +
        " · " +
        hours +
        ":" +
        minutes +
        " " +
        ampm;
      bubble.appendChild(timeSpan);
      wrapper.appendChild(bubble);
      chatMessages.appendChild(wrapper);
      chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    function showTyping(show) {
      if (typingIndicator) typingIndicator.classList.toggle("show", show);
      if (chatMessages) chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    if (!sessionStorage.getItem("chatShown")) {
      setTimeout(function () {
        if (!isOpen) {
          chatFab.classList.add("bounce-attention");
          setTimeout(function () {
            chatFab.classList.remove("bounce-attention");
          }, 2000);
        }
      }, 5000);
      sessionStorage.setItem("chatShown", "1");
    }
  }

  return {
    renderHeader: renderHeader,
    renderFooter: renderFooter,
    renderChat: renderChat,
  };
})();
