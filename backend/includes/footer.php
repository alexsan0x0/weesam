    <footer class="site-footer">
        <div class="footer-container">
            <div class="footer-top">
                <div class="footer-brand">
                    <a href="./" class="footer-logo">
                        <i class="fas fa-compass"></i>
                        <span>Dalili</span>
                    </a>
                    <p><?php echo t('Your intelligent guide to exploring Jordan\'s most beautiful destinations. Powered by AI and interactive maps.', '╪»┘ä┘è┘ä┘â ╪º┘ä╪░┘â┘è ┘ä╪º╪│╪¬┘â╪┤╪º┘ü ╪ú╪¼┘à┘ä ┘ê╪¼┘ç╪º╪¬ ╪º┘ä╪ú╪▒╪»┘å. ┘à╪»╪╣┘ê┘à ╪¿╪º┘ä╪░┘â╪º╪í ╪º┘ä╪º╪╡╪╖┘å╪º╪╣┘è ┘ê╪º┘ä╪«╪▒╪º╪ª╪╖ ╪º┘ä╪¬┘ü╪º╪╣┘ä┘è╪⌐.'); ?></p>
                </div>

                <div class="footer-links">
                    <h4><?php echo t('Quick Links', '╪▒┘ê╪º╪¿╪╖ ╪│╪▒┘è╪╣╪⌐'); ?></h4>
                    <ul>
                        <li><a href="./"><?php echo t('Home', '╪º┘ä╪▒╪ª┘è╪│┘è╪⌐'); ?></a></li>
                        <li><a href="map.php"><?php echo t('Explore Map', '╪º╪│╪¬┘â╪┤┘ü ╪º┘ä╪«╪▒┘è╪╖╪⌐'); ?></a></li>
                        <li><a href="timeline.php"><?php echo t('Timeline', '╪º┘ä╪«╪╖ ╪º┘ä╪▓┘à┘å┘è'); ?></a></li>
                        <li><a href="about.php"><?php echo t('About Dalili', '╪¡┘ê┘ä ╪»┘ä┘è┘ä┘è'); ?></a></li>
                    </ul>
                </div>

                <div class="footer-links">
                    <h4><?php echo t('Popular Destinations', '┘ê╪¼┘ç╪º╪¬ ╪┤╪º╪ª╪╣╪⌐'); ?></h4>
                    <ul>
                        <li><a href="map.php?place=petra"><?php echo t('Petra', '╪º┘ä╪¿╪¬╪▒╪º╪í'); ?></a></li>
                        <li><a href="map.php?place=wadi-rum"><?php echo t('Wadi Rum', '┘ê╪º╪»┘è ╪▒┘à'); ?></a></li>
                        <li><a href="map.php?place=dead-sea"><?php echo t('Dead Sea', '╪º┘ä╪¿╪¡╪▒ ╪º┘ä┘à┘è╪¬'); ?></a></li>
                        <li><a href="map.php?place=jerash"><?php echo t('Jerash', '╪¼╪▒╪┤'); ?></a></li>
                    </ul>
                </div>

                <div class="footer-links">
                    <h4><?php echo t('Contact', '╪¬┘ê╪º╪╡┘ä'); ?></h4>
                    <ul>
                        <li><i class="fas fa-university"></i> <?php echo t('Mutah University, Karak', '╪¼╪º┘à╪╣╪⌐ ┘à╪ñ╪¬╪⌐╪î ╪º┘ä┘â╪▒┘â'); ?></li>
                        <li><i class="fas fa-envelope"></i> dalili@mutah.edu.jo</li>
                        <li><i class="fas fa-map-marker-alt"></i> <?php echo t('Karak, Jordan', '╪º┘ä┘â╪▒┘â╪î ╪º┘ä╪ú╪▒╪»┘å'); ?></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> Dalili - <?php echo t('Mutah University. All rights reserved.', '╪¼╪º┘à╪╣╪⌐ ┘à╪ñ╪¬╪⌐. ╪¼┘à┘è╪╣ ╪º┘ä╪¡┘é┘ê┘é ┘à╪¡┘ü┘ê╪╕╪⌐.'); ?></p>
                <p class="footer-credits"><?php echo t('Faculty of Information Technology - Graduation Project', '┘â┘ä┘è╪⌐ ╪¬┘â┘å┘ê┘ä┘ê╪¼┘è╪º ╪º┘ä┘à╪╣┘ä┘ê┘à╪º╪¬ - ┘à╪┤╪▒┘ê╪╣ ╪¬╪«╪▒╪¼'); ?></p>
            </div>
        </div>
    </footer>

    <!-- Abu Mahmoud Floating Chat Widget -->
    <input type="hidden" id="siteLang" value="<?php echo $lang; ?>">
    <?php if (isLoggedIn()): ?>
    <div class="chat-fab" id="chatFab" title="<?php echo t('Chat with Abu Mahmoud', '╪¬╪¡╪»╪½ ┘à╪╣ ╪ú╪¿┘ê ┘à╪¡┘à┘ê╪»'); ?>">
        <i class="fas fa-comments"></i>
        <div class="chat-fab-pulse"></div>
    </div>

    <div class="chat-widget" id="chatWidget">
        <div class="chat-widget-header">
            <div class="chat-widget-header-left">
                <div class="chat-avatar-widget">
                    <i class="fas fa-user-tie"></i>
                    <span class="online-dot"></span>
                </div>
                <div>
                    <h4><?php echo t('Abu Mahmoud', '╪ú╪¿┘ê ┘à╪¡┘à┘ê╪»'); ?></h4>
                    <p><?php echo t('AI Tourism Guide', '┘à╪▒╪┤╪» ╪│┘è╪º╪¡┘è ╪░┘â┘è'); ?></p>
                </div>
            </div>
            <div class="chat-widget-actions">
                <button class="chat-widget-btn" id="chatMinimize" title="<?php echo t('Minimize', '╪¬╪╡╪║┘è╪▒'); ?>"><i class="fas fa-minus"></i></button>
                <button class="chat-widget-btn" id="chatClose" title="<?php echo t('Close', '╪Ñ╪║┘ä╪º┘é'); ?>"><i class="fas fa-times"></i></button>
            </div>
        </div>
        <div class="chat-widget-messages" id="chatMessages">
            <div class="chat-message bot">
                <div class="bot-avatar"><i class="fas fa-user-tie"></i></div>
                <div class="msg-bubble">
                    <?php echo t(
                        'Ahlan wa sahlan! I\'m Abu Mahmoud, your virtual guide to Jordan. Ask me anything about tourist places, history, food, or travel tips! ≡ƒç»≡ƒç┤',
                        '╪ú┘ç┘ä╪º┘ï ┘ê╪│┘ç┘ä╪º┘ï! ╪ú┘å╪º ╪ú╪¿┘ê ┘à╪¡┘à┘ê╪»╪î ┘à╪▒╪┤╪»┘â ╪º┘ä╪º┘ü╪¬╪▒╪º╪╢┘è ┘ü┘è ╪º┘ä╪ú╪▒╪»┘å. ╪º╪│╪ú┘ä┘å┘è ╪╣┘å ╪ú┘è ┘à┘â╪º┘å ╪│┘è╪º╪¡┘è ╪ú┘ê ╪¬╪º╪▒┘è╪« ╪ú┘ê ╪╖╪╣╪º┘à ╪ú┘ê ┘å╪╡╪º╪ª╪¡ ╪│┘ü╪▒! ≡ƒç»≡ƒç┤'
                    ); ?>
                    <div class="msg-time"><?php echo t('Abu Mahmoud', '╪ú╪¿┘ê ┘à╪¡┘à┘ê╪»'); ?></div>
                </div>
            </div>
        </div>
        <div class="typing-indicator" id="typingIndicator">
            <div class="bot-avatar"><i class="fas fa-user-tie"></i></div>
            <div class="typing-dots"><span></span><span></span><span></span></div>
        </div>
        <div class="chat-widget-suggestions" id="chatSuggestions">
            <button class="suggestion-chip" data-msg="<?php echo t('What are the best places to visit in Jordan?', '┘à╪º ┘ç┘è ╪ú┘ü╪╢┘ä ╪º┘ä╪ú┘à╪º┘â┘å ┘ä┘ä╪▓┘è╪º╪▒╪⌐ ┘ü┘è ╪º┘ä╪ú╪▒╪»┘å╪ƒ'); ?>"><?php echo t('Best places to visit', '╪ú┘ü╪╢┘ä ╪º┘ä╪ú┘à╪º┘â┘å'); ?></button>
            <button class="suggestion-chip" data-msg="<?php echo t('Tell me about Petra', '╪ú╪«╪¿╪▒┘å┘è ╪╣┘å ╪º┘ä╪¿╪¬╪▒╪º╪í'); ?>"><?php echo t('About Petra', '╪╣┘å ╪º┘ä╪¿╪¬╪▒╪º╪í'); ?></button>
            <button class="suggestion-chip" data-msg="<?php echo t('Best food in Jordan?', '╪ú┘ü╪╢┘ä ╪º┘ä╪ú┘â┘ä╪º╪¬ ╪º┘ä╪ú╪▒╪»┘å┘è╪⌐╪ƒ'); ?>"><?php echo t('Local food', '╪º┘ä╪ú┘â┘ä ╪º┘ä┘à╪¡┘ä┘è'); ?></button>
        </div>
        <div class="chat-widget-input">
            <input type="text" id="chatInput" placeholder="<?php echo t('Ask Abu Mahmoud anything...', '╪º╪│╪ú┘ä ╪ú╪¿┘ê ┘à╪¡┘à┘ê╪» ╪ú┘è ╪┤┘è╪í...'); ?>" autocomplete="off">
            <button class="chat-send-btn" id="chatSendBtn"><i class="fas fa-paper-plane"></i></button>
        </div>
    </div>
    <?php endif; ?>

    <script src="js/main.js"></script>
    <?php if (isLoggedIn()): ?>
    <script src="js/chat.js"></script>
    <?php endif; ?>
</body>
</html>