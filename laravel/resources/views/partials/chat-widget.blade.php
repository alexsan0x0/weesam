{{-- Abu Mahmoud Floating Chat Widget --}}
<div class="chat-fab" id="chatFab" title="{{ t('Chat with Abu Mahmoud', 'تحدث مع أبو محمود') }}">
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
                <h4>{{ t('Abu Mahmoud', 'أبو محمود') }}</h4>
                <p>{{ t('AI Tourism Guide', 'مرشد سياحي ذكي') }}</p>
            </div>
        </div>
        <div class="chat-widget-actions">
            <button class="chat-widget-btn" id="chatMinimize" title="{{ t('Minimize', 'تصغير') }}"><i class="fas fa-minus"></i></button>
            <button class="chat-widget-btn" id="chatClose" title="{{ t('Close', 'إغلاق') }}"><i class="fas fa-times"></i></button>
        </div>
    </div>
    <div class="chat-widget-messages" id="chatMessages">
        <div class="chat-message bot">
            <div class="bot-avatar"><i class="fas fa-user-tie"></i></div>
            <div class="msg-bubble">
                {{ t(
                    'Ahlan wa sahlan! I\'m Abu Mahmoud, your virtual guide to Jordan. Ask me anything about tourist places, history, food, or travel tips! 🇯🇴',
                    'أهلاً وسهلاً! أنا أبو محمود، مرشدك الافتراضي في الأردن. اسألني عن أي مكان سياحي أو تاريخ أو طعام أو نصائح سفر! 🇯🇴'
                ) }}
                <div class="msg-time">{{ t('Abu Mahmoud', 'أبو محمود') }}</div>
            </div>
        </div>
    </div>
    <div class="typing-indicator" id="typingIndicator">
        <div class="bot-avatar"><i class="fas fa-user-tie"></i></div>
        <div class="typing-dots"><span></span><span></span><span></span></div>
    </div>
    <div class="chat-widget-suggestions" id="chatSuggestions">
        <button class="suggestion-chip" data-msg="{{ t('What are the best places to visit in Jordan?', 'ما هي أفضل الأماكن للزيارة في الأردن؟') }}">{{ t('Best places to visit', 'أفضل الأماكن') }}</button>
        <button class="suggestion-chip" data-msg="{{ t('Tell me about Petra', 'أخبرني عن البتراء') }}">{{ t('About Petra', 'عن البتراء') }}</button>
        <button class="suggestion-chip" data-msg="{{ t('Best food in Jordan?', 'أفضل الأكلات الأردنية؟') }}">{{ t('Local food', 'الأكل المحلي') }}</button>
    </div>
    <div class="chat-widget-input">
        <input type="text" id="chatInput" placeholder="{{ t('Ask Abu Mahmoud anything...', 'اسأل أبو محمود أي شيء...') }}" autocomplete="off">
        <button class="chat-send-btn" id="chatSendBtn"><i class="fas fa-paper-plane"></i></button>
    </div>
</div>
