@extends('layouts.app')

@section('content')
<div class="container-fluid bg-light min-vh-100 py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white border-0 pt-4 pb-3">
                        <h3 class="card-title mb-0 text-dark d-flex align-items-center">
                            <i class="fas fa-edit text-muted mr-3"></i>
                            Edit Contextual Campaign
                        </h3>
                        <small class="text-muted mt-1">Campaign ID: {{ $campaign->id ?? 'N/A' }}</small>
                    </div>

                    <div class="card-body px-4 pb-4">
                        <form action="{{ route('contextual.campaign.update', $campaign->id ?? '') }}" method="POST">
                            @csrf

                                    @if(auth()->user()->role === 'admin')
                                                        <div class="form-group mb-4">
                                <label class="form-label font-weight-medium text-dark">Users</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-light border-right-0">
                                            <i class="fas fa-users text-muted"></i>
                                        </span>
                                    </div>
                                    <select name="user_id"
                                            class="form-control form-control-lg border-left-0"
                                            required>
                                        <option value="">Select User</option>
                                        @foreach($users as $user)
                                            <option value="{{ $user->id }}" @if($campaign->user_id == $user->id)  selected @endif>{{ $user->name }}</option>
                                        @endforeach


                                    </select>
                                </div>
                            </div>

                            @else
                            <input type="hidden" name="user_id" value="{{ auth()->user()->id }} ">

                            @endif

                            <!-- Campaign Name -->
                            <div class="form-group mb-4">
                                <label for="campaignName" class="form-label font-weight-medium text-dark">Campaign Name</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-light border-right-0">
                                            <i class="fas fa-tag text-muted"></i>
                                        </span>
                                    </div>
                                    <input type="text"
                                           class="form-control form-control-lg border-left-0"
                                           name="name"
                                           id="campaignName"
                                           value="{{ $campaign->name ?? '' }}"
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
                                           name="asin"
                                           id="asin"
                                           class="form-control form-control-lg border-left-0"
                                           value="{{ $campaign->asin ?? '' }}"
                                           placeholder="Enter ASIN"
                                           required>
                                </div>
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
                                        @php
                                            $marketplaces = [
                                                'com' => '🇺🇸 United States',
                                                'ca' => '🇨🇦 Canada',
                                                'com.mx' => '🇲🇽 Mexico',
                                                'co.uk' => '🇬🇧 United Kingdom',
                                                'de' => '🇩🇪 Germany',
                                                'es' => '🇪🇸 Spain',
                                                'fr' => '🇫🇷 France',
                                                'co.in' => '🇮🇳 India',
                                                'it' => '🇮🇹 Italy',
                                                'co.jp' => '🇯🇵 Japan',
                                                'com.br' => '🇧🇷 Brazil'
                                            ];
                                        @endphp

                                        @foreach ($marketplaces as $code => $country)
                                            <option value="{{ $code }}"
                                                    {{ ($campaign->market_place ?? '') == $code ? 'selected' : '' }}>
                                                {{ $country }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Destination Super URL -->
                            <div class="form-group mb-4">
                                <label for="link" class="form-label font-weight-medium text-dark">Destination Super URL</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-light border-right-0">
                                            <i class="fas fa-link text-muted"></i>
                                        </span>
                                    </div>
                                    <input type="url"
                                           name="link"
                                           id="link"
                                           class="form-control form-control-lg border-left-0"
                                           value="{{ $campaign->link ?? '' }}"
                                           placeholder="https://amazon.com/your-product-link"
                                           required>
                                </div>
                                <small class="form-text text-muted mt-2">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    The main destination URL for your campaign
                                </small>
                            </div>

                            <!-- Keywords Section -->
                            <div class="form-group mb-4">
                                <label for="keywordInput" class="form-label font-weight-medium text-dark">Keywords</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-light border-right-0">
                                            <i class="fas fa-tags text-muted"></i>
                                        </span>
                                    </div>
                                    <input type="text"
                                           id="keywordInput"
                                           class="form-control form-control-lg border-left-0"
                                           placeholder="Type keyword and press Enter or comma to add"
                                           autocomplete="off">
                                </div>
                                <small class="form-text text-muted mt-2">
                                    <i class="fas fa-keyboard mr-1"></i>
                                    Press Enter or comma to add keywords. Click × to remove them.
                                </small>

                                <!-- Keywords Display -->
                                <div id="keywordTags" class="mt-3">
                                    @if(isset($campaign->keywords))
                                        @foreach ($campaign->keywords as $keyword)
                                            <span class="keyword-badge mr-1 mb-2 d-inline-flex align-items-center">
                                                {{ $keyword->name ?? '' }}
                                                <button type="button" class="btn-close ml-2" data-keyword="{{ strtolower($keyword->name ?? '') }}" aria-label="Remove">×</button>
                                            </span>
                                        @endforeach
                                    @endif
                                </div>

                                <!-- Hidden input to store keywords for form submission -->
                                <input type="hidden" id="keywordsHidden" name="keywords" required>
                            </div>

                            <!-- Tracking Settings -->
                            <div class="card bg-light border-0 mb-4">
                                <div class="card-header bg-transparent border-0 py-2">
                                    <button type="button"
                                            class="btn btn-link text-decoration-none p-0 text-dark font-weight-medium"
                                            data-toggle="collapse"
                                            data-target="#trackingSettings"
                                            aria-expanded="false">
                                        <i class="fas fa-code mr-2"></i>
                                        Tracking Settings
                                        <small class="text-muted">(optional)</small>
                                        <i class="fas fa-chevron-down float-right mt-1"></i>
                                    </button>
                                </div>
                                <div class="collapse" id="trackingSettings">
                                    <div class="card-body pt-0">
                                        <!-- Head Tracking -->
                                        <div class="form-group mb-3">
                                            <label for="head_tracking" class="form-label font-weight-medium text-dark">Head Tracking Code</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text bg-light border-right-0">
                                                        <i class="fas fa-code text-muted"></i>
                                                    </span>
                                                </div>
                                                <textarea name="head_tracking"
                                                          id="head_tracking"
                                                          class="form-control border-left-0"
                                                          rows="3"
                                                          placeholder="<!-- Head tracking code goes here -->">{{ $campaign->head_tracking ?? '' }}</textarea>
                                            </div>
                                            <small class="form-text text-muted">
                                                Code that will be placed in the &lt;head&gt; section
                                            </small>
                                        </div>

                                        <!-- Body Tracking -->
                                        <div class="form-group mb-0">
                                            <label for="body_tracking" class="form-label font-weight-medium text-dark">Body Tracking Code</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text bg-light border-right-0">
                                                        <i class="fas fa-code text-muted"></i>
                                                    </span>
                                                </div>
                                                <textarea name="body_tracking"
                                                          id="body_tracking"
                                                          class="form-control border-left-0"
                                                          rows="3"
                                                          placeholder="<!-- Body tracking code goes here -->">{{ $campaign->body_tracking ?? '' }}</textarea>
                                            </div>
                                            <small class="form-text text-muted">
                                                Code that will be placed in the &lt;body&gt; section
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="form-group mb-0 pt-3 border-top">
                                <div class="row">
                                    <div class="col-sm-4">
                                        <a href="{{ route('contextual.campaign') ?? '#' }}"
                                           class="btn btn-outline-secondary btn-lg btn-block">
                                            <i class="fas fa-arrow-left mr-2"></i>
                                            Back
                                        </a>
                                    </div>
                                    <div class="col-sm-4">
                                        <button type="button"
                                                class="btn btn-outline-danger btn-lg btn-block"
                                                data-toggle="modal"
                                                data-target="#deleteModal">
                                            <i class="fas fa-trash mr-2"></i>
                                            Delete
                                        </button>
                                    </div>
                                    <div class="col-sm-4">
                                        <button type="submit"
                                                class="btn btn-success btn-lg btn-block">
                                            <i class="fas fa-save mr-2"></i>
                                            Update Campaign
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

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title text-danger" id="deleteModalLabel">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    Delete Contextual Campaign
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="mb-1">Are you sure you want to delete this contextual campaign?</p>
                <small class="text-muted">
                    <strong>{{ $campaign->name ?? 'Campaign' }}</strong> - This action cannot be undone.
                </small>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <a href="{{ route('contextual.campaign.delete', $campaign->id ?? '') }}"
                   class="btn btn-danger">
                    <i class="fas fa-trash mr-1"></i>
                    Delete Campaign
                </a>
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

    .modal-content {
        border-radius: 12px;
        border: none;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }

    .btn-link:focus {
        box-shadow: none;
    }

    .text-danger {
        color: #dc3545 !important;
    }

    .btn-outline-danger:hover {
        background-color: #dc3545;
        border-color: #dc3545;
    }

    .collapse-icon {
        transition: transform 0.3s ease;
    }

    .collapsed .collapse-icon {
        transform: rotate(-90deg);
    }
</style>

<!-- jQuery and Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function () {
    let keywords = [];

    // Initialize keywords from existing campaign data
    $('#keywordTags .keyword-badge').each(function() {
        const keywordText = $(this).text().replace('×', '').trim();
        if (keywordText) {
            keywords.push(keywordText.toLowerCase());
        }
    });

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

    // Enable removing preloaded tags
    $(document).on('click', '.btn-close', function () {
        const keywordToRemove = $(this).data('keyword');
        const keywordBadge = $(this).closest('.keyword-badge');

        // Remove from keywords array
        keywords = keywords.filter(k => k !== keywordToRemove);

        keywordBadge.fadeOut(300, function() {
            $(this).remove();
            updateHiddenInput();
        });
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
                 .html('<i class="fas fa-spinner fa-spin mr-2"></i>Updating Campaign...');

        // Re-enable after 5 seconds as fallback
        setTimeout(function() {
            submitBtn.prop('disabled', false).html(originalText);
        }, 5000);
    });

    // Collapse toggle icons
    $('[data-toggle="collapse"]').on('click', function() {
        const icon = $(this).find('.fa-chevron-down, .fa-chevron-up');
        if ($(this).hasClass('collapsed')) {
            icon.removeClass('fa-chevron-down').addClass('fa-chevron-up');
        } else {
            icon.removeClass('fa-chevron-up').addClass('fa-chevron-down');
        }
    });

    // Initialize hidden input with existing keywords
    updateHiddenInput();
});
</script>

@endsection
