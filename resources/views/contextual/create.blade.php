@extends('layouts.app')

@section('content')
<div class="container-fluid bg-light min-vh-100 py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white border-0 pt-4 pb-3">
                        <h3 class="card-title mb-0 text-dark d-flex align-items-center">
                            <i class="fas fa-layer-group text-muted mr-3"></i>
                            Create Contextual Campaign
                        </h3>
                        <small class="text-muted mt-1">Set up your contextual advertising campaign</small>
                    </div>
                    
                    <div class="card-body px-4 pb-4">
                        <form method="POST" action="{{ route('contextual.campaign.store') }}">
                            @csrf
                            
                            <!-- Campaign Name -->
                            <div class="form-group mb-4">
                                <label for="name" class="form-label font-weight-medium text-dark">Campaign Name</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-light border-right-0">
                                            <i class="fas fa-tag text-muted"></i>
                                        </span>
                                    </div>
                                    <input type="text" 
                                           class="form-control form-control-lg border-left-0" 
                                           id="name" 
                                           name="name" 
                                           placeholder="Enter campaign name" 
                                           required>
                                </div>
                            </div>
                            
                            <!-- ASIN -->
                            <div class="form-group mb-4">
                                <label for="asin" class="form-label font-weight-medium text-dark">ASIN</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-light border-right-0">
                                            <i class="fas fa-barcode text-muted"></i>
                                        </span>
                                    </div>
                                    <input type="text" 
                                           class="form-control form-control-lg border-left-0" 
                                           id="asin" 
                                           name="asin" 
                                           placeholder="Enter product ASIN" 
                                           required>
                                </div>
                                <small class="form-text text-muted mt-2">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Amazon Standard Identification Number for your product
                                </small>
                            </div>
                            
                            <!-- Marketplace -->
                            <div class="form-group mb-4">
                                <label class="form-label font-weight-medium text-dark">Marketplace</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-light border-right-0">
                                            <i class="fas fa-globe text-muted"></i>
                                        </span>
                                    </div>
                                    <select name="market_place" 
                                            class="form-control form-control-lg border-left-0" 
                                            required>
                                        <option value="">Select Marketplace</option>
                                        <option value="com">🇺🇸 United States</option>
                                        <option value="ca">🇨🇦 Canada</option>
                                        <option value="com.mx">🇲🇽 Mexico</option>
                                        <option value="co.uk">🇬🇧 United Kingdom</option>
                                        <option value="de">🇩🇪 Germany</option>
                                        <option value="es">🇪🇸 Spain</option>
                                        <option value="fr">🇫🇷 France</option>
                                        <option value="co.in">🇮🇳 India</option>
                                        <option value="it">🇮🇹 Italy</option>
                                        <option value="co.jp">🇯🇵 Japan</option>
                                        <option value="com.br">🇧🇷 Brazil</option>
                                    </select>
                                </div>
                            </div>
                            
                            <!-- User Assignment (if users are available) -->
                            @if(isset($users) && count($users) > 0)
                            <div class="form-group mb-4">
                                <label class="form-label font-weight-medium text-dark">
                                    Assign to User 
                                    <small class="text-muted">(optional)</small>
                                </label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-light border-right-0">
                                            <i class="fas fa-user text-muted"></i>
                                        </span>
                                    </div>
                                    <select name="user_id" class="form-control form-control-lg border-left-0">
                                        <option value="">Select User (Leave empty for current user)</option>
                                        @foreach($users as $user)
                                            <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <small class="form-text text-muted mt-2">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Assign this campaign to a specific user
                                </small>
                            </div>
                            @endif
                            
                            <!-- Keywords -->
                            <div class="form-group mb-4">
                                <label for="keywordInput" class="form-label font-weight-medium text-dark">Keywords</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-light border-right-0">
                                            <i class="fas fa-tags text-muted"></i>
                                        </span>
                                    </div>
                                    <input type="text" 
                                           class="form-control form-control-lg border-left-0" 
                                           id="keywordInput" 
                                           placeholder="Type keyword and press Enter or comma to add"
                                           autocomplete="off">
                                </div>
                                <small class="form-text text-muted mt-2">
                                    <i class="fas fa-keyboard mr-1"></i>
                                    Press Enter or comma to add keywords. Click × to remove them.
                                </small>
                                
                                <!-- Keywords Display -->
                                <div id="keywordTags" class="mt-3"></div>
                                
                                <!-- Hidden input to store keywords for form submission -->
                                <input type="hidden" id="keywordsHidden" name="keywords" required>
                            </div>
                            
                            <!-- Campaign Link -->
                            <div class="form-group mb-4">
                                <label for="link" class="form-label font-weight-medium text-dark">Campaign Link</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-light border-right-0">
                                            <i class="fas fa-link text-muted"></i>
                                        </span>
                                    </div>
                                    <input type="url" 
                                           class="form-control form-control-lg border-left-0" 
                                           id="link" 
                                           name="link" 
                                           placeholder="https://amazon.com/your-product-link" 
                                           required>
                                </div>
                                <small class="form-text text-muted mt-2">
                                    <i class="fas fa-external-link-alt mr-1"></i>
                                    Direct link to your Amazon product page
                                </small>
                            </div>
                            
                            <!-- Campaign Settings (Optional Advanced Section) -->
                            <div class="card bg-light border-0 mb-4">
                                <div class="card-header bg-transparent border-0 py-2">
                                    <button type="button" 
                                            class="btn btn-link text-decoration-none p-0 text-dark font-weight-medium" 
                                            data-toggle="collapse" 
                                            data-target="#advancedSettings"
                                            aria-expanded="false">
                                        <i class="fas fa-cog mr-2"></i>
                                        Advanced Settings
                                        <i class="fas fa-chevron-down float-right mt-1"></i>
                                    </button>
                                </div>
                                <div class="collapse" id="advancedSettings">
                                    <div class="card-body pt-0">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label class="form-label font-weight-medium text-dark">Campaign Priority</label>
                                                    <select class="form-control" name="priority">
                                                        <option value="medium">Medium (Default)</option>
                                                        <option value="high">High</option>
                                                        <option value="low">Low</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label class="form-label font-weight-medium text-dark">Status</label>
                                                    <select class="form-control" name="status">
                                                        <option value="active">Active</option>
                                                        <option value="paused">Paused</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Tracking Settings -->
                                        <hr class="my-4">
                                        <h6 class="text-muted mb-3">
                                            <i class="fas fa-code mr-2"></i>
                                            Tracking Settings
                                        </h6>
                                        
                                        <!-- Head Tracking -->
                                        <div class="form-group mb-3">
                                            <label for="head_tracking" class="form-label font-weight-medium text-dark">
                                                Head Tracking Code 
                                                <small class="text-muted">(optional)</small>
                                            </label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text bg-light border-right-0">
                                                        <i class="fas fa-code text-muted"></i>
                                                    </span>
                                                </div>
                                                <textarea name="head_tracking" 
                                                          id="head_tracking"
                                                          class="form-control border-left-0" 
                                                          rows="4" 
                                                          placeholder="<!-- Head tracking code goes here -->&#10;<!-- Example: Google Analytics, Facebook Pixel, etc. -->"></textarea>
                                            </div>
                                            <small class="form-text text-muted mt-2">
                                                <i class="fas fa-info-circle mr-1"></i>
                                                Code that will be placed in the &lt;head&gt; section of your campaign page
                                            </small>
                                        </div>
                                        
                                        <!-- Body Tracking -->
                                        <div class="form-group mb-0">
                                            <label for="body_tracking" class="form-label font-weight-medium text-dark">
                                                Body Tracking Code 
                                                <small class="text-muted">(optional)</small>
                                            </label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text bg-light border-right-0">
                                                        <i class="fas fa-code text-muted"></i>
                                                    </span>
                                                </div>
                                                <textarea name="body_tracking" 
                                                          id="body_tracking"
                                                          class="form-control border-left-0" 
                                                          rows="4" 
                                                          placeholder="<!-- Body tracking code goes here -->&#10;<!-- Example: GTM, custom analytics, etc. -->"></textarea>
                                            </div>
                                            <small class="form-text text-muted mt-2">
                                                <i class="fas fa-info-circle mr-1"></i>
                                                Code that will be placed in the &lt;body&gt; section of your campaign page
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Action Buttons -->
                            <div class="form-group mb-0 pt-3 border-top">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <a href="{{ route('dashboard') }}" 
                                           class="btn btn-outline-secondary btn-lg btn-block">
                                            <i class="fas fa-times mr-2"></i>
                                            Cancel
                                        </a>
                                    </div>
                                    <div class="col-sm-6">
                                        <button type="submit" 
                                                class="btn btn-success btn-lg btn-block">
                                            <i class="fas fa-plus-circle mr-2"></i>
                                            Create Campaign
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Custom Styles for Bootstrap v4 -->
<style>
    .bg-light {
        background-color: #f8f9fa !important;
    }
    
    .form-label {
        color: #495057;
        font-weight: 500;
        margin-bottom: 8px;
        font-size: 0.95rem;
    }
    
    .form-control:focus {
        border-color: #80bdff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.15);
    }
    
    .input-group-text {
        color: #6c757d;
        background-color: #f8f9fa;
        border-color: #ced4da;
    }
    
    .card {
        border-radius: 12px;
    }
    
    .card-header {
        border-radius: 12px 12px 0 0 !important;
    }
    
    .btn-success {
        background-color: #28a745;
        border-color: #28a745;
        font-weight: 500;
    }
    
    .btn-success:hover {
        background-color: #218838;
        border-color: #1e7e34;
    }
    
    .keyword-badge {
        display: inline-block;
        background-color: #007bff;
        color: white;
        padding: 6px 12px;
        margin: 2px;
        border-radius: 20px;
        font-size: 0.85rem;
        border: none;
        animation: fadeIn 0.3s ease-in;
    }
    
    .keyword-badge .btn-close {
        background: none;
        border: none;
        color: white;
        font-size: 1.1rem;
        padding: 0;
        margin-left: 8px;
        cursor: pointer;
        line-height: 1;
        opacity: 0.8;
        font-weight: bold;
    }
    
    .keyword-badge .btn-close:hover {
        opacity: 1;
        transform: scale(1.1);
    }
    
    .btn-link:focus {
        box-shadow: none;
    }
    
    .collapse-icon {
        transition: transform 0.3s ease;
    }
    
    .collapsed .collapse-icon {
        transform: rotate(-90deg);
    }
    
    .alert-info {
        background-color: #d1ecf1;
        border-color: #bee5eb;
        color: #0c5460;
    }
    
    .form-text {
        font-size: 0.875rem;
    }
    
    textarea.form-control {
        resize: vertical;
        min-height: 100px;
    }
    
    @keyframes fadeIn {
        from { 
            opacity: 0; 
            transform: translateY(-10px); 
        }
        to { 
            opacity: 1; 
            transform: translateY(0); 
        }
    }
    
    .fade-in {
        animation: fadeIn 0.3s ease-in;
    }
</style>

<!-- jQuery and Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    $(document).ready(function() {
        let keywords = [];
        
        // Keyword input functionality
        $('#keywordInput').on('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault(); // Prevent form submission
                let keyword = $(this).val().trim();
                if (keyword !== '') {
                    addKeyword(keyword);
                    $(this).val('');
                }
                return false; // Stop event propagation
            }
        });
        
        // Handle comma input
        $('#keywordInput').on('keyup', function(e) {
            if (e.key === ',') {
                e.preventDefault();
                let keyword = $(this).val().trim().replace(/,+$/, '');
                if (keyword !== '') {
                    addKeyword(keyword);
                    $(this).val('');
                }
            }
        });
        
        // Add keyword function
        function addKeyword(keyword) {
            // Check if keyword already exists
            if (keywords.includes(keyword.toLowerCase())) {
                showKeywordError('Keyword already exists');
                return;
            }
            
            // Add to keywords array
            keywords.push(keyword.toLowerCase());
            
            // Create keyword badge
            const keywordBadge = $(`
                <span class="keyword-badge mr-1 mb-2 d-inline-flex align-items-center">
                    ${keyword}
                    <button type="button" class="btn-close ml-2" data-keyword="${keyword.toLowerCase()}" aria-label="Remove">×</button>
                </span>
            `);
            
            $('#keywordTags').append(keywordBadge);
            updateHiddenInput();
            
            // Add remove functionality
            keywordBadge.find('.btn-close').on('click', function() {
                const keywordToRemove = $(this).data('keyword');
                keywords = keywords.filter(k => k !== keywordToRemove);
                keywordBadge.fadeOut(300, function() {
                    $(this).remove();
                    updateHiddenInput();
                });
            });
        }
        
        // Update hidden input with comma-separated keywords
        function updateHiddenInput() {
            const keywordString = keywords.join(',');
            $('#keywordsHidden').val(keywordString);
            
            // Update form validation
            if (keywords.length > 0) {
                $('#keywordsHidden')[0].setCustomValidity('');
            } else {
                $('#keywordsHidden')[0].setCustomValidity('Please add at least one keyword');
            }
        }
        
        // Show keyword error
        function showKeywordError(message) {
            const input = $('#keywordInput');
            input.addClass('is-invalid');
            
            if (!input.next('.invalid-feedback').length) {
                input.after(`<div class="invalid-feedback">${message}</div>`);
            } else {
                input.next('.invalid-feedback').text(message);
            }
            
            setTimeout(() => {
                input.removeClass('is-invalid');
                input.next('.invalid-feedback').remove();
            }, 2000);
        }
        
        // ASIN validation
        $('#asin').on('input', function() {
            const asin = $(this).val().trim();
            const asinPattern = /^[A-Z0-9]{10}$/;
            const inputGroup = $(this).closest('.input-group');
            
            if (asin && !asinPattern.test(asin)) {
                inputGroup.addClass('is-invalid');
                if (!inputGroup.next('.invalid-feedback').length) {
                    inputGroup.after('<div class="invalid-feedback">ASIN should be 10 characters (letters and numbers)</div>');
                }
            } else {
                inputGroup.removeClass('is-invalid');
                inputGroup.next('.invalid-feedback').remove();
            }
        });
        
        // URL validation
        $('#link').on('input', function() {
            const url = $(this).val().trim();
            const inputGroup = $(this).closest('.input-group');
            
            if (url && !url.includes('amazon')) {
                inputGroup.addClass('is-invalid');
                if (!inputGroup.next('.invalid-feedback').length) {
                    inputGroup.after('<div class="invalid-feedback">Please enter a valid Amazon product URL</div>');
                }
            } else {
                inputGroup.removeClass('is-invalid');
                inputGroup.next('.invalid-feedback').remove();
            }
        });
        
        // Form submission validation and loading state
        $('form').on('submit', function(e) {
            // Check if at least one keyword is added
            if (keywords.length === 0) {
                e.preventDefault();
                showKeywordError('Please add at least one keyword');
                $('#keywordInput').focus();
                return false;
            }
            
            const submitBtn = $(this).find('button[type="submit"]');
            const originalText = submitBtn.html();
            
            submitBtn.prop('disabled', true)
                     .html('<i class="fas fa-spinner fa-spin mr-2"></i>Creating Campaign...');
            
            // Re-enable after 5 seconds as fallback
            setTimeout(function() {
                submitBtn.prop('disabled', false).html(originalText);
            }, 5000);
        });
        
        // Advanced settings toggle icon
        $('[data-toggle="collapse"]').on('click', function() {
            const icon = $(this).find('.fa-chevron-down, .fa-chevron-up');
            if ($(this).hasClass('collapsed')) {
                icon.removeClass('fa-chevron-down').addClass('fa-chevron-up');
            } else {
                icon.removeClass('fa-chevron-up').addClass('fa-chevron-down');
            }
        });
        
        // Auto-focus on first input
        $('#name').focus();
        
        // Character counter for campaign name
        $('#name').on('input', function() {
            const maxLength = 50;
            const currentLength = $(this).val().length;
            const inputGroup = $(this).closest('.input-group');
            
            if (currentLength > maxLength * 0.8) {
                const remaining = maxLength - currentLength;
                if (!inputGroup.next('.char-counter').length) {
                    inputGroup.after(`<small class="char-counter text-muted">${remaining} characters remaining</small>`);
                } else {
                    inputGroup.next('.char-counter').text(`${remaining} characters remaining`);
                }
                
                if (remaining < 0) {
                    inputGroup.next('.char-counter').removeClass('text-muted').addClass('text-danger');
                } else {
                    inputGroup.next('.char-counter').removeClass('text-danger').addClass('text-muted');
                }
            } else {
                inputGroup.next('.char-counter').remove();
            }
        });
        
        // Initialize hidden input validation
        updateHiddenInput();
    });
</script>

@endsection