<div @if(!in_array($order->status, ['served', 'completed', 'cancelled'])) wire:poll.5s="checkStatus" @endif>
    {{-- Hidden status tracker for JS sound detection --}}
    <span id="order-status-tracker" data-status="{{ $order->status }}" style="display:none;"></span>

    {{-- Header --}}
    <div class="header">
        <div class="header-inner">
            <div style="display:flex;align-items:center;gap:12px;">
                <a href="{{ route('customer.menu', ['restaurant_slug' => $restaurant->slug]) }}"
                   style="color:var(--text-primary);text-decoration:none;display:flex;align-items:center;justify-content:center;width:36px;height:36px;border-radius:50%;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m15 18-6-6 6-6"/></svg>
                </a>
                <div>
                    <div class="header-title">Order {{ $order->order_number }}</div>
                    <div class="header-subtitle">{{ $restaurant->name }}</div>
                </div>
            </div>
            <span style="background:{{ match($order->status) { 'pending','accepted' => 'rgba(245,158,11,0.1)', 'preparing' => 'rgba(139,92,246,0.1)', 'ready','served' => 'rgba(30,158,74,0.1)', 'completed' => 'rgba(59,130,246,0.1)', default => 'var(--bg-secondary)' } }};
                         color:{{ match($order->status) { 'pending','accepted' => '#D97706', 'preparing' => '#7C3AED', 'ready','served' => 'var(--success)', 'completed' => '#2563EB', default => 'var(--text-muted)' } }};
                         padding:6px 14px;border-radius:20px;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.3px;">
                {{ str_replace('_', ' ', $order->status) }}
            </span>
        </div>
    </div>
    

    <div class="container safe-bottom" style="padding-top:20px;">

        {{-- Ready Banner --}}
        @if($order->status === 'ready')
            <div style="background:linear-gradient(135deg, #059669, #10B981);border-radius:16px;padding:24px;text-align:center;margin-bottom:20px;box-shadow:0 4px 20px rgba(16,185,129,0.3);animation: readyPulse 2s infinite;">
                <div style="font-size:48px;margin-bottom:8px;">🔔</div>
                <h3 style="font-size:20px;font-weight:800;color:white;margin-bottom:4px;">Your Order is Ready!</h3>
                <p style="font-size:14px;color:rgba(255,255,255,0.85);font-weight:500;">Please collect your order from the counter</p>
            </div>
        @endif

        @if($order->status === 'cancelled')
            <div style="background:#FFF0F1;border:1px solid #FFCCD0;border-radius:16px;padding:32px 24px;text-align:center;margin-bottom:20px;">
                <div style="font-size:56px;margin-bottom:16px;">❌</div>
                <h3 style="font-size:18px;font-weight:700;color:var(--danger);margin-bottom:8px;">Order Cancelled</h3>
                @if($order->cancellation_reason)
                    <p style="font-size:13px;color:var(--text-muted);">{{ $order->cancellation_reason }}</p>
                @endif
                <a href="{{ route('customer.menu', ['restaurant_slug' => $restaurant->slug]) }}"
                   style="display:inline-block;margin-top:20px;padding:12px 28px;background:var(--accent);color:white;border-radius:12px;text-decoration:none;font-weight:700;font-size:14px;">
                    Order Again
                </a>
            </div>
        @elseif($order->status !== 'cancelled')
            {{-- Status Progress --}}
            <div style="background:white;border:1px solid var(--border-light);border-radius:20px;padding:24px;margin-bottom:20px;box-shadow:var(--shadow);">
                <div style="font-size:15px;font-weight:700;margin-bottom:20px;color:var(--text-primary);">Live Order Status</div>
                <div class="stepper">
                    @foreach($this->statusSteps as $step)
                        <div class="step {{ $step['completed'] ? 'completed' : '' }} {{ $step['current'] ? 'current' : '' }}">
                            <div class="step-icon" style="{{ !$step['completed'] && !$step['current'] ? 'background:var(--bg-secondary);border-color:var(--border);color:var(--text-muted);font-size:14px;' : 'font-size:16px;' }}">
                                {{ $step['icon'] }}
                            </div>
                            <div class="step-line"></div>
                            <div class="step-content">
                                <div class="step-label" style="{{ $step['current'] ? 'color:var(--accent);' : ($step['completed'] ? '' : 'color:var(--text-muted);') }}">{{ $step['label'] }}</div>
                                @if($step['time'])
                                    <div class="step-time">{{ $step['time']->format('h:i A') }}</div>
                                @endif
                                @if($step['current'] && $order->estimated_time)
                                    <div style="font-size:12px;color:var(--accent);margin-top:4px;font-weight:600;display:flex;align-items:center;gap:4px;">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                        Est. {{ $order->estimated_time }} min
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Order Items --}}
        <div style="background:white;border:1px solid var(--border-light);border-radius:20px;padding:20px;margin-bottom:20px;box-shadow:var(--shadow);">
            <div style="font-size:15px;font-weight:700;margin-bottom:16px;color:var(--text-primary);">Order Summary</div>
            @foreach($order->items as $item)
                <div style="display:flex;justify-content:space-between;align-items:flex-start;padding:10px 0;border-bottom:1px dashed var(--border-light);">
                    <div style="flex:1;">
                        <div style="font-size:14px;font-weight:600;color:var(--text-primary);">{{ $item->quantity }}× {{ $item->item_name }}</div>
                        @if($item->formatted_addons)
                            <div style="font-size:12px;color:var(--accent);margin-top:2px;">+ {{ $item->formatted_addons }}</div>
                        @endif
                    </div>
                    <div style="font-size:14px;font-weight:700;color:var(--text-primary);">₹{{ number_format($item->total_price, 0) }}</div>
                </div>
            @endforeach
            <div style="display:flex;justify-content:space-between;padding:14px 0 0;font-size:16px;font-weight:800;color:var(--text-primary);">
                <span>Total Paid</span>
                <span style="color:var(--accent);">₹{{ number_format($order->total, 0) }}</span>
            </div>
        </div>

        {{-- Table/Time Info --}}
        <div style="display:flex;gap:8px;font-size:13px;color:var(--text-muted);justify-content:center;margin-bottom:20px;font-weight:500;">
            @if($order->table)
                <span style="display:flex;align-items:center;gap:4px;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                    Table {{ $order->table->table_number }}
                </span>
                <span>·</span>
            @endif
            <span>{{ $order->created_at->format('h:i A') }}</span>
        </div>

        @if(in_array($order->status, ['served', 'completed']))
            <div style="text-align:center;">
                <a href="{{ route('customer.feedback', ['restaurant_slug' => $restaurant->slug, 'order' => $order->id]) }}"
                   style="display:inline-flex;align-items:center;gap:8px;padding:14px 32px;background:var(--accent);color:white;border-radius:14px;text-decoration:none;font-weight:700;font-size:15px;">
                    Rate Your Experience ⭐
                </a>
            </div>
        @endif
    </div>

    {{-- Sound Notification System - 100% Client-Side --}}
    <style>
        @keyframes readyPulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.02); }
        }
    </style>
    <script>
        // Self-executing, runs once on page load
        (function() {
            // Only set up once
            if (window.__orderSoundInitialized) return;
            window.__orderSoundInitialized = true;

            var audioCtx = null;
            var lastKnownStatus = null;

            // Unlock audio on ANY user interaction
            function ensureAudio() {
                if (!audioCtx) {
                    audioCtx = new (window.AudioContext || window.webkitAudioContext)();
                }
                if (audioCtx.state === 'suspended') {
                    audioCtx.resume();
                }
            }

            document.addEventListener('click', ensureAudio, { once: false });
            document.addEventListener('touchstart', ensureAudio, { once: false });

            function playChime() {
                ensureAudio();

                // 1. Play chime tones
                if (audioCtx) {
                    var now = audioCtx.currentTime;
                    var notes = [
                        { freq: 1046.50, start: 0,   dur: 0.25 },
                        { freq: 1318.51, start: 0.2, dur: 0.25 },
                        { freq: 1567.98, start: 0.4, dur: 0.5  }
                    ];

                    for (var i = 0; i < notes.length; i++) {
                        var n = notes[i];
                        var osc = audioCtx.createOscillator();
                        var gain = audioCtx.createGain();
                        osc.type = 'sine';
                        osc.frequency.value = n.freq;
                        gain.gain.setValueAtTime(0, now + n.start);
                        gain.gain.linearRampToValueAtTime(0.6, now + n.start + 0.03);
                        gain.gain.exponentialRampToValueAtTime(0.001, now + n.start + n.dur);
                        osc.connect(gain);
                        gain.connect(audioCtx.destination);
                        osc.start(now + n.start);
                        osc.stop(now + n.start + n.dur);
                    }
                }

                // 2. Speak "Order Ready" using browser Speech Synthesis
                setTimeout(function() {
                    if ('speechSynthesis' in window) {
                        var msg = new SpeechSynthesisUtterance('Order Ready! Please collect your order.');
                        msg.rate = 0.9;
                        msg.pitch = 1.1;
                        msg.volume = 1;
                        msg.lang = 'en-IN';
                        window.speechSynthesis.speak(msg);
                    }
                }, 800); // Wait for chime to finish

                // 3. Vibrate on mobile
                if (navigator.vibrate) {
                    navigator.vibrate([200, 100, 200, 100, 300]);
                }
            }

            // Poll the hidden status element every 2 seconds
            // When Livewire morphs the DOM, data-status will update automatically
            setInterval(function() {
                var el = document.getElementById('order-status-tracker');
                if (!el) return;

                var currentStatus = el.getAttribute('data-status');

                if (lastKnownStatus === null) {
                    // First check - just record, don't play
                    lastKnownStatus = currentStatus;
                    return;
                }

                if (lastKnownStatus !== 'ready' && currentStatus === 'ready') {
                    console.log('Order is READY! Playing sound...');
                    playChime();
                }

                lastKnownStatus = currentStatus;
            }, 2000);
        })();
    </script>
</div>
