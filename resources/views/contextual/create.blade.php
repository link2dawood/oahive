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

                            <!-- Keywords -->
                            <div class="form-group mb-4">
                                <label for="keywords" class="form-label font-weight-medium text-dark">Keywords</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-light border-right-0">
                                            <i class="fas fa-tags text-muted"></i>
                                        </span>
                                    </div>
                                    <textarea class="form-control form-control-lg border-left-0" 
                                              id="keywords" 
                                              name="keywords" 
                                              rows="3"
                                              placeholder="Enter keywords separated by commas (e.g., dog leash, pet supplies, walking gear)" 
                                              required></textarea>
                                </div>
                                <small class="form-text text-muted mt-2">
                                    <i class="fas fa-lightbulb mr-1"></i>
                                    Separate multiple keywords with commas for better targeting
                                </small>
                                <div id="keywordPreview" class="mt-3" style="display: none;">
                                    <div class="alert alert-info py-2">
                                        <strong>Keywords Preview:</strong>
                                        <div id="keywordTags" class="mt-2"></div>
                                    </div>
                                </div>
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
    
    .keyword-tag {
        display: inline-block;
        background-color: #e9ecef;
        color: #495057;
        padding: 4px 8px;
        margin: 2px;
        border-radius: 12px;
        font-size: 0.85rem;
        border: 1px solid #ced4da;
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
    // Keywords preview functionality
    $('#keywords').on('input', function() {
        const keywords = $(this).val().trim();
        if (keywords) {
            const keywordArray = keywords.split(',').map(k => k.trim()).filter(k => k.length > 0);
            if (keywordArray.length > 0) {
                let tagsHtml = '';
                keywordArray.forEach(keyword => {
                    tagsHtml += `<span class="keyword-tag">${keyword}</span>`;
                });
                $('#keywordTags').html(tagsHtml);
                $('#keywordPreview').slideDown(200);
            } else {
                $('#keywordPreview').slideUp(200);
            }
        } else {
            $('#keywordPreview').slideUp(200);
        }
    });
    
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
    
    // Form submission with loading state
    $('form').on('submit', function() {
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
        const icon = $(this).find('.fa-chevron-down');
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
});
</script>

@endsection