<div>
    {{-- Header --}}
    <div class="header">
        <div class="header-inner">
            <a href="{{ route('customer.menu', ['restaurant_slug' => $restaurant->slug]) }}"
               style="color:var(--text-primary);text-decoration:none;display:flex;align-items:center;justify-content:center;width:36px;height:36px;border-radius:50%;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m15 18-6-6 6-6"/></svg>
            </a>
            <div class="header-title">Rate Your Experience</div>
            <div style="width:36px;"></div>
        </div>
    </div>

    <div class="container" style="padding-top:24px;padding-bottom:48px;">
        @if($submitted)
            {{-- Success State --}}
            <div style="text-align:center;padding:80px 24px 60px;">
                <div style="font-size:80px;margin-bottom:20px;animation:fadeInUp 0.5s ease;">🎉</div>
                <h2 style="font-size:24px;font-weight:800;margin-bottom:10px;color:var(--text-primary);">Thank You!</h2>
                <p style="color:var(--text-muted);font-size:15px;margin-bottom:32px;line-height:1.6;">Your feedback helps us serve you better.<br>See you again soon! 👋</p>
                <a href="{{ route('customer.menu', ['restaurant_slug' => $restaurant->slug]) }}"
                   style="display:inline-block;padding:14px 36px;background:var(--accent);color:white;border-radius:14px;text-decoration:none;font-weight:700;font-size:15px;">
                    Back to Menu
                </a>
            </div>
        @else
            {{-- Overall Rating --}}
            <div style="text-align:center;margin-bottom:32px;">
                <div style="font-size:15px;font-weight:700;color:var(--text-muted);margin-bottom:8px;text-transform:uppercase;letter-spacing:0.5px;">How was your visit?</div>
                <div style="font-size:28px;font-weight:800;color:var(--text-primary);margin-bottom:24px;">{{ $restaurant->name }}</div>
                <div style="display:flex;gap:6px;justify-content:center;">
                    @for($i = 1; $i <= 5; $i++)
                        <button wire:click="$set('overallRating', {{ $i }})"
                                style="font-size:48px;background:none;border:none;cursor:pointer;transition:all 0.2s;transform:{{ $overallRating >= $i ? 'scale(1.1)' : 'scale(0.9)' }};opacity:{{ $overallRating >= $i ? '1' : '0.3' }};"
                                onmouseover="this.style.transform='scale(1.15)'" onmouseout="this.style.transform='{{ $overallRating >= $i ? 'scale(1.1)' : 'scale(0.9)' }}'">
                            ⭐
                        </button>
                    @endfor
                </div>
                @if($overallRating > 0)
                    <div style="margin-top:12px;font-size:15px;font-weight:700;color:var(--accent);animation:fadeIn 0.3s ease;">
                        {{ match($overallRating) { 1 => 'Needs Improvement 😔', 2 => 'Below Average 😐', 3 => 'Average 🙂', 4 => 'Great! 😊', 5 => 'Excellent! 🤩', default => '' } }}
                    </div>
                @endif
            </div>

            <div style="background:white;border:1px solid var(--border-light);border-radius:20px;padding:24px;margin-bottom:16px;box-shadow:var(--shadow);">
                {{-- Food Rating --}}
                <div style="margin-bottom:20px;">
                    <div style="font-size:14px;font-weight:700;color:var(--text-primary);margin-bottom:12px;display:flex;align-items:center;gap:8px;">
                        <span>🍽️</span> Food Quality
                    </div>
                    <div style="display:flex;gap:8px;">
                        @for($i = 1; $i <= 5; $i++)
                            <button wire:click="$set('foodRating', {{ $i }})"
                                    style="flex:1;padding:10px 4px;background:{{ $foodRating >= $i ? '#FFF0F1' : 'var(--bg-secondary)' }};border:1.5px solid {{ $foodRating >= $i ? 'var(--accent)' : 'var(--border)' }};border-radius:10px;font-size:11px;font-weight:700;cursor:pointer;color:{{ $foodRating >= $i ? 'var(--accent)' : 'var(--text-muted)' }};transition:all 0.2s;">
                                {{ $i }}★
                            </button>
                        @endfor
                    </div>
                </div>

                {{-- Service Rating --}}
                <div>
                    <div style="font-size:14px;font-weight:700;color:var(--text-primary);margin-bottom:12px;display:flex;align-items:center;gap:8px;">
                        <span>👨‍🍳</span> Service
                    </div>
                    <div style="display:flex;gap:8px;">
                        @for($i = 1; $i <= 5; $i++)
                            <button wire:click="$set('serviceRating', {{ $i }})"
                                    style="flex:1;padding:10px 4px;background:{{ $serviceRating >= $i ? '#FFF0F1' : 'var(--bg-secondary)' }};border:1.5px solid {{ $serviceRating >= $i ? 'var(--accent)' : 'var(--border)' }};border-radius:10px;font-size:11px;font-weight:700;cursor:pointer;color:{{ $serviceRating >= $i ? 'var(--accent)' : 'var(--text-muted)' }};transition:all 0.2s;">
                                {{ $i }}★
                            </button>
                        @endfor
                    </div>
                </div>
            </div>

            {{-- Comment --}}
            <div style="background:white;border:1px solid var(--border-light);border-radius:20px;padding:20px;margin-bottom:16px;box-shadow:var(--shadow);">
                <div style="font-size:14px;font-weight:700;color:var(--text-primary);margin-bottom:12px;display:flex;align-items:center;gap:8px;">
                    <span>💬</span> Tell us more
                </div>
                <textarea class="input" wire:model="comment"
                          placeholder="What did you love? What can we improve?" rows="3"
                          style="resize:none;background:var(--bg-secondary);border:1px solid var(--border-light);border-radius:12px;font-size:14px;"></textarea>
            </div>

            {{-- Anonymous --}}
            <label style="display:flex;align-items:center;gap:10px;font-size:13px;color:var(--text-secondary);cursor:pointer;margin-bottom:24px;padding:0 4px;">
                <input type="checkbox" wire:model="isAnonymous" style="accent-color:var(--accent);width:16px;height:16px;">
                Submit anonymously
            </label>

            {{-- Submit --}}
            <button class="btn btn-primary btn-full" wire:click="submitFeedback"
                    {{ $overallRating === 0 ? 'disabled' : '' }}
                    style="padding:18px;font-size:16px;font-weight:800;border-radius:14px;background:{{ $overallRating === 0 ? '#F1F1F1' : 'var(--accent)' }};color:{{ $overallRating === 0 ? 'var(--text-muted)' : 'white' }};border:none;transition:all 0.3s;cursor:{{ $overallRating === 0 ? 'not-allowed' : 'pointer' }};">
                @if($overallRating === 0)
                    Select a rating first
                @else
                    Submit Feedback ✓
                @endif
            </button>
        @endif
    </div>
</div>
