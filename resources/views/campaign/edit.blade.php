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
                            Edit Campaign
                        </h3>
                        <small class="text-muted mt-1">Campaign ID: {{ $campaign->id ?? 'N/A' }}</small>
                    </div>

                    <div class="card-body px-4 pb-4">
                        <form action="{{ route('campaign.edit', $campaign->id ?? '') }}" method="POST">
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
                                <input type="text"
                                       class="form-control form-control-lg"
                                       name="name"
                                       id="campaignName"
                                       value="{{ $campaign->name ?? '' }}"
                                       placeholder="Enter campaign name"
                                       required>
                            </div>

                            <!-- ASIN -->
                            <div class="form-group mb-4">
                                <label class="form-label font-weight-medium text-dark">ASIN</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-light border-right-0">
                                            <i class="fas fa-barcode text-muted"></i>
                                        </span>
                                    </div>
                                    <input type="text"
                                           name="asin"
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

                            <!-- Mass (Optional) -->
                            <div class="form-group mb-4">
                                <label class="form-label font-weight-medium text-dark">
                                    Mass
                                    <small class="text-muted">(optional)</small>
                                </label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-light border-right-0">
                                            <i class="fas fa-weight text-muted"></i>
                                        </span>
                                    </div>
                                    <input type="text"
                                           name="mass"
                                           class="form-control form-control-lg border-left-0"
                                           value="{{ $campaign->mass ?? '' }}"
                                           placeholder="Enter mass">
                                </div>
                            </div>

                            <!-- Existing Keywords -->
                            @if(isset($campaign->keywords) && $campaign->keywords->count() > 0)
                                <div class="form-group mb-4">
                                    <h6 class="text-muted mb-3">
                                        <i class="fas fa-tags mr-2"></i>
                                        Existing Keywords ({{ $campaign->keywords->count() }})
                                    </h6>
                                    <div id="existingKeywords">
                                        @foreach ($campaign->keywords as $index => $keyword)
                                            <div class="existing-keyword-row mb-2" data-keyword-id="{{ $keyword->id ?? $index }}">
                                                <div class="row">
                                                    <div class="col-8">
                                                        <input type="text"
                                                               name="existing_keyword[{{ $keyword->id ?? $index }}][name]"
                                                               class="form-control"
                                                               value="{{ $keyword->name ?? '' }}"
                                                               placeholder="Keyword">
                                                        <input type="hidden"
                                                               name="existing_keyword[{{ $keyword->id ?? $index }}][id]"
                                                               value="{{ $keyword->id ?? '' }}">
                                                    </div>
                                                    <div class="col-4">
                                                        <div class="input-group">
                                                            <input type="number"
                                                                   name="existing_keyword[{{ $keyword->id ?? $index }}][value]"
                                                                   class="form-control"
                                                                   value="{{ $keyword->value ?? '' }}"
                                                                   placeholder="Weight"
                                                                   min="1">
                                                            <div class="input-group-append">
                                                                <button type="button"
                                                                        class="btn btn-outline-danger btn-sm remove-existing-keyword"
                                                                        data-keyword-id="{{ $keyword->id ?? $index }}">
                                                                    <i class="fas fa-times"></i>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <!-- Add New Keywords -->
                            <div class="form-group mb-4">
                                <h6 class="text-muted mb-3">
                                    <i class="fas fa-plus mr-2"></i>
                                    Add New Keywords
                                </h6>
                                <div id="newKeywords">
                                    <div class="row keyword-row mb-2">
                                        <div class="col-8">
                                            <input type="text"
                                                   name="new_keyword[]"
                                                   class="form-control"
                                                   placeholder="e.g. dog leash">
                                        </div>
                                        <div class="col-4">
                                            <input type="number"
                                                   name="new_weight[]"
                                                   class="form-control"
                                                   placeholder="Weight (e.g. 10)"
                                                   min="1">
                                        </div>
                                    </div>
                                </div>
                                <button type="button"
                                        class="btn btn-outline-secondary btn-sm mt-2"
                                        id="addNewKeywordBtn">
                                    <i class="fas fa-plus mr-1"></i>
                                    Add Another Keyword
                                </button>
                            </div>

                            <!-- Action Buttons -->
                            <div class="form-group mb-0 pt-3 border-top">
                                <div class="row">
                                    <div class="col-sm-4">
                                        <a href="{{ route('dashboard') ?? '#' }}"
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
                    Delete Campaign
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="mb-1">Are you sure you want to delete this campaign?</p>
                <small class="text-muted">
                    <strong>{{ $campaign->name ?? 'Campaign' }}</strong> - This action cannot be undone.
                </small>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form action="{{ route('campaign.delete', $campaign->id ?? '') }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash mr-1"></i>
                        Delete Campaign
                    </button>
                </form>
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

    .keyword-row, .existing-keyword-row {
        animation: fadeIn 0.3s ease-in;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .existing-keyword-row {
        background-color: #f8f9fa;
        padding: 10px;
        border-radius: 6px;
        border-left: 4px solid #28a745;
    }

    .modal-content {
        border-radius: 12px;
        border: none;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }

    .text-danger {
        color: #dc3545 !important;
    }

    .btn-outline-danger:hover {
        background-color: #dc3545;
        border-color: #dc3545;
    }
</style>

<!-- jQuery and Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function () {
    let keywordCounter = 0;

    // Add new keyword functionality
    $('#addNewKeywordBtn').on('click', function() {
        keywordCounter++;
        const keywordRow = `
            <div class="row keyword-row mb-2">
                <div class="col-8">
                    <input type="text"
                           name="new_keyword[]"
                           class="form-control"
                           placeholder="e.g. dog leash">
                </div>
                <div class="col-4">
                    <div class="input-group">
                        <input type="number"
                               name="new_weight[]"
                               class="form-control"
                               placeholder="Weight"
                               min="1">
                        <div class="input-group-append">
                            <button type="button" class="btn btn-outline-danger btn-sm remove-new-keyword">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;
        $('#newKeywords').append(keywordRow);
    });

    // Remove new keyword functionality
    $(document).on('click', '.remove-new-keyword', function() {
        $(this).closest('.keyword-row').fadeOut(300, function() {
            $(this).remove();
        });
    });

    // Remove existing keyword functionality
    $(document).on('click', '.remove-existing-keyword', function() {
        const keywordId = $(this).data('keyword-id');
        const keywordRow = $(this).closest('.existing-keyword-row');

        // Add a hidden input to mark this keyword for deletion
        if (keywordId) {
            $('<input>').attr({
                type: 'hidden',
                name: 'deleted_keywords[]',
                value: keywordId
            }).appendTo('form');
        }

        // Remove the row with animation
        keywordRow.fadeOut(300, function() {
            $(this).remove();
            updateKeywordCount();
        });
    });

    // Update keyword count in the header
    function updateKeywordCount() {
        const existingCount = $('#existingKeywords .existing-keyword-row:visible').length;
        const header = $('#existingKeywords').prev('h6');
        header.html(`<i class="fas fa-tags mr-2"></i>Existing Keywords (${existingCount})`);
    }

    // Form validation
    $('form').on('submit', function(e) {
        let hasKeywords = false;

        // Check existing keywords
        $('#existingKeywords input[name*="[name]"]').each(function() {
            if ($(this).val().trim() !== '') {
                hasKeywords = true;
                return false;
            }
        });

        // Check new keywords
        if (!hasKeywords) {
            $('#newKeywords input[name="new_keyword[]"]').each(function() {
                if ($(this).val().trim() !== '') {
                    hasKeywords = true;
                    return false;
                }
            });
        }

        if (!hasKeywords) {
            e.preventDefault();
            alert('Please add at least one keyword to the campaign.');
            return false;
        }
    });

    // Auto-save indication (optional)
    let saveTimeout;
    $('input, select, textarea').on('input change', function() {
        clearTimeout(saveTimeout);
        const submitBtn = $('button[type="submit"]');
        const originalText = submitBtn.html();

        submitBtn.html('<i class="fas fa-clock mr-2"></i>Changes pending...');

        saveTimeout = setTimeout(function() {
            submitBtn.html(originalText);
        }, 2000);
    });
});
</script>

@endsection
