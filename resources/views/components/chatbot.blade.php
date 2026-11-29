<!-- EcoTrace Website Support & Lead Assistant Widget (Public Pages Only) -->
<div id="ecotrace-chatbot" class="fixed bottom-3 right-3 sm:bottom-6 sm:right-6 z-[75] flex flex-col items-end">

    <!-- Proactive Greeting Card (Visible before opening; rotates helpful prompts) -->
    <div id="chatbot-greeting"
         role="button"
         tabindex="0"
         aria-label="Open EcoTrace chat assistant"
         class="mb-3 max-w-[calc(100vw-5.5rem)] sm:max-w-[19rem] flex items-center gap-3 bg-white border border-emerald-200/90 shadow-xl shadow-brand-950/10 rounded-2xl px-3.5 py-2.5 text-left cursor-pointer hover:border-brand-600 transition-all duration-200 chatbot-greeting-skew">
        <span class="w-8 h-8 rounded-xl bg-brand-950 text-lime-300 flex items-center justify-center shrink-0 relative" aria-hidden="true">
            <span class="w-2 h-2 rounded-full bg-lime-400 animate-pulse"></span>
        </span>
        <div class="min-w-0 flex-1">
            <p class="text-[11px] font-bold text-brand-800 leading-tight">EcoTrace Support</p>
            <p id="chatbot-greeting-text" class="text-xs font-medium text-slate-700 leading-snug mt-0.5 transition-opacity duration-200">
                Hi! Have any query? Connect with us.
            </p>
        </div>
        <button type="button" id="chatbot-greeting-close" class="w-7 h-7 rounded-full text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center transition shrink-0" aria-label="Dismiss greeting">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
    </div>

    <!-- Chat Window -->
    <div id="chatbot-window"
         class="hidden mb-3 w-[calc(100vw-1.5rem)] sm:w-[25rem] max-h-[78dvh] sm:max-h-[37rem] bg-white rounded-3xl border border-slate-200/90 shadow-2xl shadow-slate-950/20 flex flex-col overflow-hidden origin-bottom-right"
         role="dialog"
         aria-label="EcoTrace Assistant"
         aria-hidden="true">

        <!-- Header with Animated AI Mascot & Cursor Glow -->
        <div class="relative bg-brand-950 text-white px-4 py-3.5 flex items-center justify-between gap-2 shrink-0 border-b border-emerald-900/70 cursor-glow-surface" data-cursor-glow>
            <div class="absolute inset-0 overflow-hidden pointer-events-none" aria-hidden="true">
                <div class="cursor-glow-orb"></div>
            </div>
            <div class="relative z-10 flex items-center gap-3 min-w-0">
                <div class="w-10 h-10 rounded-2xl bg-emerald-900/80 border border-emerald-700/70 flex items-center justify-center shrink-0" aria-hidden="true">
                    <svg class="w-7 h-7 eco-bot-float" viewBox="0 0 40 40" fill="none">
                        <line x1="20" y1="3" x2="20" y2="8" stroke="#A3E635" stroke-width="2" stroke-linecap="round"/>
                        <circle cx="20" cy="3" r="2" fill="#A3E635"/>
                        <rect x="7" y="9" width="26" height="20" rx="8" fill="#15803D" stroke="#4ADE80" stroke-width="1.5"/>
                        <rect x="11" y="13" width="18" height="10" rx="4" fill="#06130D"/>
                        <circle cx="16" cy="18" r="2" fill="#A3E635" class="eco-bot-eye"/>
                        <circle cx="24" cy="18" r="2" fill="#A3E635" class="eco-bot-eye"/>
                        <path d="M16 32h8" stroke="#4ADE80" stroke-width="2.5" stroke-linecap="round"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="text-sm font-bold font-heading leading-tight truncate">EcoTrace Assistant</p>
                    <p class="text-[11px] text-emerald-200/85 leading-tight flex items-center gap-1.5 mt-0.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-lime-400" aria-hidden="true"></span>
                        <span>Online • Pickup &amp; Support</span>
                    </p>
                </div>
            </div>

            <div class="relative z-10 flex items-center gap-1.5 shrink-0">
                <button type="button"
                        id="chatbot-restart"
                        class="px-2.5 py-1.5 rounded-full bg-white/[0.08] hover:bg-white/[0.16] border border-emerald-800 text-[11px] font-semibold text-emerald-100 hover:text-white transition cursor-pointer"
                        title="Start a new chat and clear history">
                    New Chat
                </button>
                <button type="button"
                        id="chatbot-close"
                        class="w-9 h-9 rounded-full text-emerald-200 hover:text-white hover:bg-white/[0.1] flex items-center justify-center transition shrink-0 cursor-pointer"
                        aria-label="Close chat">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        </div>

        <!-- Messages Area -->
        <div id="chatbot-messages" class="flex-1 overflow-y-auto p-4 space-y-3 bg-gradient-to-b from-[#F4F8F5] to-[#F8FAF9]" aria-live="polite">
            <!-- Session Date Pill -->
            <div class="flex justify-center">
                <span class="px-3 py-0.5 rounded-full bg-white/90 border border-slate-200/80 text-[10px] font-semibold text-slate-500">
                    Today • {{ now()->format('d M Y') }}
                </span>
            </div>

            <div class="flex items-start gap-2.5">
                <span class="w-7 h-7 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center shrink-0 mt-0.5 text-[10px] font-bold" aria-hidden="true">ET</span>
                <div class="max-w-[85%]">
                    <div class="rounded-2xl rounded-tl-sm bg-white border border-slate-200/90 px-3.5 py-2.5 text-xs sm:text-sm text-slate-700 leading-relaxed shadow-xs">
                        Hi there! I am the EcoTrace Assistant. Choose a quick option below or ask me about doorstep pickup, accepted e-waste, or recycling certificates.
                    </div>
                    <span class="block mt-1 text-[10px] text-slate-400 px-1">{{ now()->format('h:i A') }}</span>
                </div>
            </div>

            <!-- Quick-Intent Suggestions -->
            <div id="chatbot-suggestions" class="flex flex-wrap gap-1.5 pl-9 pt-1">
                @foreach([
                    'Schedule a doorstep pickup',
                    'I want to sell my laptop',
                    'Which e-waste do you accept?',
                    'How do I get a recycling certificate?',
                ] as $suggestion)
                    <button type="button"
                            data-chatbot-suggestion="{{ $suggestion }}"
                            class="px-3 py-1.5 rounded-full bg-white border border-emerald-200 text-[11px] font-semibold text-emerald-800 hover:bg-emerald-50 hover:border-brand-600 shadow-xs transition-all duration-150 active:scale-[0.97] text-left cursor-pointer">
                        {{ $suggestion }}
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Animated Typing Indicator (3 Bouncing Dots) -->
        <div id="chatbot-typing" class="hidden px-4 py-2.5 bg-[#F8FAF9] border-t border-slate-100 flex items-center gap-2 text-[11px] text-slate-500 font-medium">
            <span class="inline-flex items-center gap-1" aria-hidden="true">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-600 animate-bounce"></span>
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-600 animate-bounce" style="animation-delay: 150ms"></span>
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-600 animate-bounce" style="animation-delay: 300ms"></span>
            </span>
            <span>EcoTrace Assistant is typing…</span>
        </div>

        <!-- Input Bar -->
        <form id="chatbot-form" class="p-3 bg-white border-t border-slate-200 flex items-center gap-2 shrink-0" novalidate>
            <label for="chatbot-input" class="sr-only">Type your question</label>
            <input id="chatbot-input"
                   type="text"
                   maxlength="500"
                   autocomplete="off"
                   placeholder="Ask about e-waste or pickup…"
                   class="flex-1 min-w-0 px-4 py-2.5 rounded-full bg-slate-50 border border-slate-300 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-600/25 focus:border-emerald-700 transition">
            <button type="submit"
                    id="chatbot-send"
                    class="w-10 h-10 rounded-full bg-brand-700 hover:bg-brand-800 disabled:opacity-50 text-white flex items-center justify-center shrink-0 shadow-sm transition-all duration-150 active:scale-95 cursor-pointer"
                    aria-label="Send message">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
            </button>
        </form>

        <!-- Quick Connect Footer Strip -->
        <div class="px-4 py-2 bg-slate-50 border-t border-slate-100 flex items-center justify-between gap-2 text-[11px] font-semibold text-slate-500 shrink-0">
            <a href="{{ auth()->check() && auth()->user()->role === 'customer' ? route('customer.requests.create') : route('register') }}" class="text-brand-700 hover:text-brand-800 hover:underline">Book Pickup &rarr;</a>
            <a href="{{ route('contact') }}" class="hover:text-slate-800 hover:underline">Connect with Support &rarr;</a>
        </div>
    </div>

    <!-- Floating Toggle Bubble with Animated AI Mascot -->
    <button type="button"
            id="chatbot-toggle"
            aria-expanded="false"
            aria-controls="chatbot-window"
            aria-label="Open EcoTrace Support Chat"
            class="relative w-14 h-14 rounded-full bg-brand-950 hover:bg-emerald-900 border-2 border-lime-300/80 text-white shadow-xl shadow-brand-950/30 flex items-center justify-center transition-all duration-200 hover:scale-105 active:scale-95 focus-visible:outline-lime-400 cursor-pointer">
        <span class="absolute inset-0 rounded-full bg-lime-400/30 chatbot-fab-ring pointer-events-none" aria-hidden="true"></span>
        <svg data-chat-icon="open" class="relative w-8 h-8 eco-bot-float" viewBox="0 0 40 40" fill="none" aria-hidden="true">
            <line x1="20" y1="3" x2="20" y2="8" stroke="#A3E635" stroke-width="2" stroke-linecap="round"/>
            <circle cx="20" cy="3" r="2" fill="#A3E635"/>
            <rect x="7" y="9" width="26" height="20" rx="8" fill="#15803D" stroke="#4ADE80" stroke-width="1.5"/>
            <rect x="11" y="13" width="18" height="10" rx="4" fill="#06130D"/>
            <circle cx="16" cy="18" r="2" fill="#A3E635" class="eco-bot-eye"/>
            <circle cx="24" cy="18" r="2" fill="#A3E635" class="eco-bot-eye"/>
            <path d="M16 32h8" stroke="#4ADE80" stroke-width="2.5" stroke-linecap="round"/>
        </svg>
        <svg data-chat-icon="close" class="relative w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
    </button>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var toggleBtn = document.getElementById('chatbot-toggle');
    var closeBtn = document.getElementById('chatbot-close');
    var restartBtn = document.getElementById('chatbot-restart');
    var greeting = document.getElementById('chatbot-greeting');
    var greetingClose = document.getElementById('chatbot-greeting-close');
    var win = document.getElementById('chatbot-window');
    var form = document.getElementById('chatbot-form');
    var input = document.getElementById('chatbot-input');
    var sendBtn = document.getElementById('chatbot-send');
    var messages = document.getElementById('chatbot-messages');
    var typing = document.getElementById('chatbot-typing');
    var suggestions = document.getElementById('chatbot-suggestions');
    var openIcon = toggleBtn ? toggleBtn.querySelector('[data-chat-icon="open"]') : null;
    var closeIcon = toggleBtn ? toggleBtn.querySelector('[data-chat-icon="close"]') : null;
    var isBusy = false;
    var audioCtx = null;

    function getAudioCtx() {
        try {
            var Ctx = window.AudioContext || window.webkitAudioContext;
            if (!Ctx) return null;
            if (!audioCtx) audioCtx = new Ctx();
            if (audioCtx.state === 'suspended') audioCtx.resume();
            return audioCtx;
        } catch (e) {
            return null;
        }
    }

    // Automatic subtle audio ONLY while typing English words
    function playWordTypeTick(word) {
        if (!/[A-Za-z]/.test(word)) return;
        var ctx = getAudioCtx();
        if (!ctx) return;
        try {
            var osc = ctx.createOscillator();
            var gain = ctx.createGain();
            osc.type = 'triangle';
            osc.frequency.setValueAtTime(440 + Math.random() * 80, ctx.currentTime);
            gain.gain.setValueAtTime(0.015, ctx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.0001, ctx.currentTime + 0.03);
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.start();
            osc.stop(ctx.currentTime + 0.03);
        } catch (e) {}
    }

    function formatTime(isoStr) {
        var d = isoStr ? new Date(isoStr) : new Date();
        if (isNaN(d.getTime())) d = new Date();
        return d.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
    }

    function setOpen(open) {
        if (!win || !toggleBtn) return;
        win.classList.toggle('hidden', !open);
        if (open) {
            win.classList.remove('chatbot-skew-enter');
            void win.offsetWidth;
            win.classList.add('chatbot-skew-enter');
        }
        win.setAttribute('aria-hidden', String(!open));
        toggleBtn.setAttribute('aria-expanded', String(open));
        if (greeting && open) greeting.classList.add('hidden');
        if (openIcon && closeIcon) {
            openIcon.classList.toggle('hidden', open);
            closeIcon.classList.toggle('hidden', !open);
        }
        if (open && input) {
            input.focus();
            if (messages) messages.scrollTop = messages.scrollHeight;
        }
    }

    function renderInlineFormatted(parent, text) {
        var tokenRegex = /(\*\*[^*]+\*\*|\/(?:services|how-it-works|about|gallery|blog|faq|contact|register|login|privacy|terms)\b)/g;
        var lastIndex = 0;
        var match;

        while ((match = tokenRegex.exec(text)) !== null) {
            if (match.index > lastIndex) {
                parent.appendChild(document.createTextNode(text.slice(lastIndex, match.index)));
            }
            var token = match[0];
            if (token.startsWith('**') && token.endsWith('**')) {
                var strong = document.createElement('strong');
                strong.className = 'font-bold text-slate-900';
                strong.textContent = token.slice(2, -2);
                parent.appendChild(strong);
            } else {
                var link = document.createElement('a');
                link.href = token;
                link.className = 'font-semibold text-emerald-700 underline hover:text-emerald-900';
                link.textContent = token;
                parent.appendChild(link);
            }
            lastIndex = tokenRegex.lastIndex;
        }

        if (lastIndex < text.length) {
            parent.appendChild(document.createTextNode(text.slice(lastIndex)));
        }
    }

    function renderFormattedBotText(container, text) {
        while (container.firstChild) {
            container.removeChild(container.firstChild);
        }

        var lines = String(text || '').split(/\r?\n/);
        var listEl = null;
        var listType = null;
        var tableRows = [];

        function flushList() {
            if (listEl) {
                container.appendChild(listEl);
                listEl = null;
                listType = null;
            }
        }

        function flushTable() {
            if (!tableRows.length) return;
            var wrap = document.createElement('div');
            wrap.className = 'my-2 overflow-x-auto rounded-xl border border-slate-200 bg-slate-50/60';
            var table = document.createElement('table');
            table.className = 'w-full text-left border-collapse text-[11px] sm:text-xs';

            tableRows.forEach(function (cells, rIdx) {
                var tr = document.createElement('tr');
                tr.className = rIdx === 0
                    ? 'bg-emerald-50/90 text-emerald-950 font-bold border-b border-slate-200'
                    : 'border-b border-slate-100 last:border-b-0';
                cells.forEach(function (cell) {
                    var el = document.createElement(rIdx === 0 ? 'th' : 'td');
                    el.className = 'px-2.5 py-1.5 align-top';
                    renderInlineFormatted(el, cell);
                    tr.appendChild(el);
                });
                table.appendChild(tr);
            });

            wrap.appendChild(table);
            container.appendChild(wrap);
            tableRows = [];
        }

        lines.forEach(function (rawLine) {
            var line = rawLine.trim();
            if (!line) {
                flushList();
                flushTable();
                return;
            }

            if (line.startsWith('|') && line.endsWith('|')) {
                flushList();
                if (/^\|[\s\-:|]+\|$/.test(line)) {
                    return; // skip markdown separator row
                }
                var cells = line.slice(1, -1).split('|').map(function (c) { return c.trim(); });
                tableRows.push(cells);
                return;
            }

            flushTable();

            var headingMatch = line.match(/^#{1,4}\s+(.+)$/);
            if (headingMatch) {
                flushList();
                var h = document.createElement('p');
                h.className = 'font-bold text-slate-900 text-xs sm:text-sm mt-2 first:mt-0 mb-1';
                renderInlineFormatted(h, headingMatch[1]);
                container.appendChild(h);
                return;
            }

            var bulletMatch = line.match(/^[-*•]\s+(.+)$/);
            if (bulletMatch) {
                if (listType !== 'ul') {
                    flushList();
                    listEl = document.createElement('ul');
                    listEl.className = 'list-disc pl-4 space-y-1 my-1.5';
                    listType = 'ul';
                }
                var li = document.createElement('li');
                renderInlineFormatted(li, bulletMatch[1]);
                listEl.appendChild(li);
                return;
            }

            var numMatch = line.match(/^\d+\.\s+(.+)$/);
            if (numMatch) {
                if (listType !== 'ol') {
                    flushList();
                    listEl = document.createElement('ol');
                    listEl.className = 'list-decimal pl-4 space-y-1 my-1.5';
                    listType = 'ol';
                }
                var oli = document.createElement('li');
                renderInlineFormatted(oli, numMatch[1]);
                listEl.appendChild(oli);
                return;
            }

            flushList();
            var p = document.createElement('p');
            p.className = 'mt-1.5 first:mt-0 leading-relaxed';
            renderInlineFormatted(p, line);
            container.appendChild(p);
        });

        flushList();
        flushTable();
    }

    function createBotBubble(timestamp) {
        var row = document.createElement('div');
        row.className = 'flex items-start gap-2.5';

        var avatar = document.createElement('span');
        avatar.className = 'w-7 h-7 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center shrink-0 mt-0.5 text-[10px] font-bold';
        avatar.textContent = 'ET';
        avatar.setAttribute('aria-hidden', 'true');

        var col = document.createElement('div');
        col.className = 'max-w-[84%]';

        var bubble = document.createElement('div');
        bubble.className = 'rounded-2xl rounded-tl-sm bg-white border border-slate-200/90 text-slate-700 px-3.5 py-2.5 text-xs sm:text-sm leading-relaxed shadow-xs break-words';

        var timeEl = document.createElement('span');
        timeEl.className = 'block mt-1 text-[10px] text-slate-400 px-1';
        timeEl.textContent = formatTime(timestamp);

        col.appendChild(bubble);
        col.appendChild(timeEl);
        row.appendChild(avatar);
        row.appendChild(col);
        messages.appendChild(row);
        messages.scrollTop = messages.scrollHeight;
        return bubble;
    }

    function appendUserMessage(text, timestamp) {
        if (!messages) return;
        var row = document.createElement('div');
        row.className = 'flex justify-end';

        var col = document.createElement('div');
        col.className = 'max-w-[84%] flex flex-col items-end';

        var bubble = document.createElement('div');
        bubble.className = 'rounded-2xl rounded-tr-sm bg-emerald-700 text-white px-3.5 py-2.5 text-xs sm:text-sm leading-relaxed shadow-xs whitespace-pre-wrap break-words';
        bubble.textContent = text;

        var timeEl = document.createElement('span');
        timeEl.className = 'block mt-1 text-[10px] text-slate-400 px-1';
        timeEl.textContent = formatTime(timestamp);

        col.appendChild(bubble);
        col.appendChild(timeEl);
        row.appendChild(col);
        messages.appendChild(row);
        messages.scrollTop = messages.scrollHeight;
    }

    function appendLeadSavedNote() {
        if (!messages) return;
        var note = document.createElement('div');
        note.className = 'pl-9 text-[11px] font-semibold text-emerald-700';
        note.textContent = 'Inquiry saved — our EcoTrace team will connect with you shortly.';
        messages.appendChild(note);
        messages.scrollTop = messages.scrollHeight;
    }

    function typeHumanReply(fullText) {
        return new Promise(function (resolve) {
            var bubble = createBotBubble();
            var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (reduced || fullText.length > 600) {
                renderFormattedBotText(bubble, fullText);
                messages.scrollTop = messages.scrollHeight;
                resolve();
                return;
            }

            var words = fullText.split(/(\s+)/);
            var idx = 0;
            var lastTick = 0;

            var timer = setInterval(function () {
                if (idx >= words.length) {
                    clearInterval(timer);
                    renderFormattedBotText(bubble, fullText);
                    messages.scrollTop = messages.scrollHeight;
                    resolve();
                    return;
                }
                var token = words[idx];
                bubble.textContent += token;
                idx++;
                messages.scrollTop = messages.scrollHeight;

                var now = Date.now();
                if (now - lastTick > 85) {
                    playWordTypeTick(token);
                    lastTick = now;
                }
            }, 30);
        });
    }

    async function loadHistory() {
        try {
            var res = await fetch(@json(route('chatbot.history')), {
                headers: { 'Accept': 'application/json' }
            });
            if (!res.ok) return;
            var data = await res.json();
            var list = data.messages || [];
            if (!list.length) return;

            if (suggestions) suggestions.classList.add('hidden');
            list.forEach(function (item) {
                if (item.role === 'user') {
                    appendUserMessage(item.content, item.created_at);
                } else {
                    var b = createBotBubble(item.created_at);
                    renderFormattedBotText(b, item.content);
                }
            });
        } catch (e) {}
    }

    async function sendQuestion(text) {
        var trimmed = (text || '').trim();
        if (!trimmed || isBusy) return;

        isBusy = true;
        if (suggestions) suggestions.classList.add('hidden');
        appendUserMessage(trimmed);
        if (input) input.value = '';
        if (typing) typing.classList.remove('hidden');
        if (sendBtn) sendBtn.disabled = true;

        var meta = document.querySelector('meta[name="csrf-token"]');
        var csrf = meta ? meta.getAttribute('content') : '';

        try {
            var res = await fetch(@json(route('chatbot.ask')), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf
                },
                body: JSON.stringify({ message: trimmed })
            });

            var data = await res.json().catch(function () { return {}; });
            if (typing) typing.classList.add('hidden');

            var replyText = 'Please visit /contact for further assistance.';
            if (res.status === 429) {
                replyText = 'Too many messages sent. Please wait a moment and try again.';
            } else if (!res.ok) {
                replyText = data.message || 'Unable to answer right now. Please visit /contact for help.';
            } else if (data.reply) {
                replyText = data.reply;
            }

            await typeHumanReply(replyText);
            if (data.lead_captured) {
                appendLeadSavedNote();
            }
        } catch (err) {
            if (typing) typing.classList.add('hidden');
            await typeHumanReply('Network error occurred. Please try again or visit /contact.');
        } finally {
            isBusy = false;
            if (typing) typing.classList.add('hidden');
            if (sendBtn) sendBtn.disabled = false;
            if (input) input.focus();
        }
    }

    if (restartBtn) {
        restartBtn.addEventListener('click', async function () {
            if (isBusy) return;
            var meta = document.querySelector('meta[name="csrf-token"]');
            var csrf = meta ? meta.getAttribute('content') : '';
            restartBtn.disabled = true;
            try {
                await fetch(@json(route('chatbot.clear')), {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf
                    }
                });
                if (messages) {
                    // Keep initial date pill, welcome bubble, and suggestions container (first 3 children)
                    while (messages.children.length > 3) {
                        messages.removeChild(messages.lastChild);
                    }
                    if (suggestions) suggestions.classList.remove('hidden');
                }
                if (input) {
                    input.value = '';
                    input.focus();
                }
            } catch (e) {
            } finally {
                restartBtn.disabled = false;
            }
        });
    }

    if (greetingClose && greeting) {
        greetingClose.addEventListener('click', function (e) {
            e.stopPropagation();
            greeting.classList.add('hidden');
        });
    }

    if (greeting) {
        greeting.addEventListener('click', function () {
            setOpen(true);
        });
        greeting.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                setOpen(true);
            }
        });

        var greetingTextEl = document.getElementById('chatbot-greeting-text');
        var greetingPrompts = [
            'Hi! Have any query? Connect with us.',
            'Need a free doorstep e-waste pickup?',
            'Ask about laptop recycling or certificates.'
        ];
        var greetingIdx = 0;
        if (greetingTextEl) {
            window.setInterval(function () {
                if (greeting.classList.contains('hidden') || (win && !win.classList.contains('hidden'))) return;
                greetingIdx = (greetingIdx + 1) % greetingPrompts.length;
                greetingTextEl.style.opacity = '0';
                window.setTimeout(function () {
                    greetingTextEl.textContent = greetingPrompts[greetingIdx];
                    greetingTextEl.style.opacity = '1';
                }, 180);
            }, 5500);
        }
    }

    if (toggleBtn) {
        toggleBtn.addEventListener('click', function () {
            setOpen(win && win.classList.contains('hidden'));
        });
    }
    if (closeBtn) {
        closeBtn.addEventListener('click', function () { setOpen(false); });
    }
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && win && !win.classList.contains('hidden')) {
            setOpen(false);
            if (toggleBtn) toggleBtn.focus();
        }
    });
    if (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            sendQuestion(input ? input.value : '');
        });
    }
    document.querySelectorAll('[data-chatbot-suggestion]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            sendQuestion(btn.getAttribute('data-chatbot-suggestion'));
        });
    });

    loadHistory();
});
</script>
