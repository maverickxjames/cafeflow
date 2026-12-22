<div class="onboard-container">
    <div class="glow-1"></div>
    <div class="glow-2"></div>

    <div class="wizard-wrapper">
        <!-- Logo & Title Header -->
        <div class="wizard-header">
            <a href="/" class="wizard-logo">
                <span class="wizard-logo-icon">R</span>
                <span class="wizard-logo-text">{{ \App\Models\Setting::get('app_name', 'Restogic') }}<span class="wizard-logo-dot">.</span></span>
            </a>
            <h1 class="wizard-title">
                @if($step < 4) Partner with {{ \App\Models\Setting::get('app_name', 'Restogic') }} @else Onboarding Application Received @endif
            </h1>
            <p class="wizard-subtitle">
                @if($step == 1) Let's set up your administrator account to get started.
                @elseif($step == 2) Provide details about your restaurant or café brand.
                @elseif($step == 3) Complete your KYC compliance and upload required business documents.
                @else Welcome aboard! Your verification profile has been submitted.
                @endif
            </p>
        </div>

        @if($step < 4)
            <!-- Progress Tracker -->
            <div class="progress-tracker">
                <div class="progress-step {{ $step >= 1 ? 'completed' : '' }} {{ $step === 1 ? 'active' : '' }}">
                    <div class="step-circle">1</div>
                    <span class="step-label">Account</span>
                </div>
                <div class="progress-step {{ $step >= 2 ? 'completed' : '' }} {{ $step === 2 ? 'active' : '' }}">
                    <div class="step-circle">2</div>
                    <span class="step-label">Restaurant</span>
                </div>
                <div class="progress-step {{ $step === 3 ? 'active' : '' }}">
                    <div class="step-circle">3</div>
                    <span class="step-label">Compliance</span>
                </div>
            </div>

            <!-- Card Container -->
            <div class="wizard-card">
                <form wire:submit.prevent="{{ $step === 3 ? 'submit' : 'nextStep' }}">
                    
                    @if($step === 1)
                        <!-- STEP 1: Owner Details -->
                        <div>
                            <div class="form-group">
                                <label>Owner Full Name</label>
                                <input type="text" wire:model="owner_name" placeholder="Rahul Sharma" class="form-control">
                                @error('owner_name') <span class="error-message">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group">
                                <label>Email Address</label>
                                <input type="email" wire:model="owner_email" placeholder="rahul@example.com" class="form-control">
                                @error('owner_email') <span class="error-message">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group">
                                <label>Password</label>
                                <input type="password" wire:model="owner_password" placeholder="••••••••" class="form-control">
                                @error('owner_password') <span class="error-message">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    @endif

                    @if($step === 2)
                        <!-- STEP 2: Restaurant Details -->
                        <div>
                            <div class="form-grid-2">
                                <div class="form-group">
                                    <label>Restaurant Name</label>
                                    <input type="text" wire:model.live="restaurant_name" placeholder="Brew Haven Café" class="form-control">
                                    @error('restaurant_name') <span class="error-message">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group">
                                    <label>Restaurant Slug</label>
                                    <input type="text" wire:model="restaurant_slug" placeholder="brew-haven-cafe" class="form-control">
                                    @error('restaurant_slug') <span class="error-message">{{ $message }}</span> @enderror
                                    <p class="form-help">Your public URL: {{ url('/r') }}/<span>{{ $restaurant_slug ?: 'your-slug' }}</span></p>
                                </div>
                            </div>

                            <div class="form-grid-2">
                                <div class="form-group">
                                    <label>Contact Phone</label>
                                    <input type="text" wire:model="restaurant_phone" placeholder="+91 98765 43210" class="form-control">
                                    @error('restaurant_phone') <span class="error-message">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group">
                                    <label>Restaurant Email</label>
                                    <input type="email" wire:model="restaurant_email" placeholder="hello@brewhaven.in" class="form-control">
                                    @error('restaurant_email') <span class="error-message">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Physical Address</label>
                                <textarea wire:model="restaurant_address" rows="3" placeholder="42 MG Road, Sector 4, Bangalore, Karnataka 560001" class="form-control" style="resize: none;"></textarea>
                                @error('restaurant_address') <span class="error-message">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    @endif

                    @if($step === 3)
                        <!-- STEP 3: Compliance & KYC -->
                        <div>
                            <div class="form-grid-2">
                                <div class="form-group">
                                    <label>Food License Number (FSSAI)</label>
                                    <input type="text" wire:model="food_license_number" placeholder="FSSAI-12345678901234" class="form-control">
                                    @error('food_license_number') <span class="error-message">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group">
                                    <label>GST Registration Number <span style="color:var(--text-muted);font-weight:normal;">(Optional)</span></label>
                                    <input type="text" wire:model="gst_number" placeholder="29GGGGG1314R9Z9" class="form-control">
                                    @error('gst_number') <span class="error-message">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Upload Food License Document</label>
                                <div class="upload-area">
                                    <input type="file" wire:model="food_license_document">
                                    
                                    <div class="upload-content">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="upload-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        
                                        @if ($food_license_document)
                                            <div class="upload-success-text">
                                                <svg xmlns="http://www.w3.org/2000/svg" style="width:18px;height:18px;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                                </svg>
                                                {{ $food_license_document->getClientOriginalName() }}
                                            </div>
                                            <p class="form-help">Click or drag another file to replace</p>
                                        @else
                                            <p class="info-text"><strong>Click to upload</strong> or drag & drop</p>
                                            <p class="form-help">PDF, PNG, JPG, or JPEG up to 5MB</p>
                                        @endif
                                    </div>
                                </div>
                                <div wire:loading wire:target="food_license_document" class="upload-loading">
                                    <span class="spinner"></span>
                                    Uploading document... please wait.
                                </div>
                                @error('food_license_document') <span class="error-message">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    @endif

                    <!-- Form Navigation Actions -->
                    <div class="action-bar">
                        <div>
                            @if($step > 1)
                                <button type="button" wire:click="prevStep" class="btn-back">
                                    Back
                                </button>
                            @endif
                        </div>

                        <button type="submit" wire:loading.attr="disabled" class="btn-continue">
                            <span wire:loading wire:target="submit,nextStep" class="btn-loader"></span>
                            @if($step === 3)
                                Submit Onboarding Request
                            @else
                                Continue
                            @endif
                        </button>
                    </div>

                </form>
            </div>
        @else
            <!-- SUCCESS STATE CARD -->
            <div class="wizard-card" style="text-align: center;">
                <!-- Checkmark Animation Glow -->
                <div class="success-icon-wrap">
                    <svg xmlns="http://www.w3.org/2000/svg" style="width:40px;height:40px;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                    </svg>
                </div>

                <div style="margin-bottom: 24px;">
                    <h2 class="wizard-title" style="font-size: 1.75rem;">Onboarding Request Pending Approval</h2>
                    <p class="wizard-subtitle" style="max-width: 480px; margin: 8px auto 0;">
                        Thank you for registering! Your restaurant profile has been successfully generated and sent to our administrative compliance team for verification.
                    </p>
                </div>

                <!-- Beautiful Process Checklist Card -->
                <div class="info-panel">
                    <h3>What Happens Next?</h3>
                    
                    <div class="info-step">
                        <div class="info-num">1</div>
                        <div class="info-text">
                            <strong>Compliance Verification:</strong> Our administrators will audit the provided FSSAI Food License documentation within 24 hours.
                        </div>
                    </div>

                    <div class="info-step">
                        <div class="info-num">2</div>
                        <div class="info-text">
                            <strong>Email Activation Alert:</strong> Once approved, you will receive an automated activation message at <strong>{{ $owner_email }}</strong>.
                        </div>
                    </div>

                    <div class="info-step">
                        <div class="info-num">3</div>
                        <div class="info-text">
                            <strong>Launch your Restaurant:</strong> You can then sign in and begin adding categories, menus, tables, and generate QR codes!
                        </div>
                    </div>
                </div>

                <div class="success-actions">
                    <a href="/" class="btn-outline">
                        Return to Homepage
                    </a>
                    
                    <a href="/login" class="btn-solid">
                        Sign In to Profile
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
