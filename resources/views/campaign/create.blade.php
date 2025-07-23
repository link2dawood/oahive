@extends('layouts.app')

@section('content')
<div class="container-fluid bg-light min-vh-100 py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white border-0 pt-4 pb-3">
                        <h3 class="card-title mb-0 text-dark d-flex align-items-center">
                            <i class="fas fa-plus-circle text-muted mr-3"></i>
                            Create New Campaign
                        </h3>
                    </div>

                    <div class="card-body px-4 pb-4">
                        <form action="{{ route('campaign.store') }}" method="POST" enctype="multipart/form-data">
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
                                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                                        @endforeach


                                    </select>
                                </div>
                            </div>

                            @else
                            <input type="hidden" name="user_id" value="{{ auth()->user()->id }} ">

                            @endif
                                <!-- User Selection for Admins -->


                            <!-- Campaign Name -->
                            <div class="form-group mb-4">
                                <label for="campaignName" class="form-label font-weight-medium text-dark">Campaign Name</label>
                                <input type="text"
                                       class="form-control form-control-lg"
                                       name="name"
                                       id="campaignName"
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
                                           placeholder="Enter mass">
                                </div>
                            </div>

                            <!-- Import Keywords -->
                            <div class="form-group mb-4">
                                <label class="form-label font-weight-medium text-dark">
                                    Import Keywords
                                    <small class="text-muted">(optional)</small>
                                </label>
                                <div class="custom-file">
                                    <input type="file"
                                           class="custom-file-input"
                                           id="csvFileInput"
                                           accept=".csv">
                                    <label class="custom-file-label" for="csvFileInput">Choose CSV file</label>
                                </div>
                                <small class="form-text text-muted mt-2">
                                    <i class="fas fa-download mr-1"></i>
                                    <a href="{{asset('keywords.csv')}}"
                                       class="text-primary"
                                       download>Download CSV Template</a>
                                </small>
                            </div>

                            <!-- Dynamic Keywords Container -->
                            <div id="keywordsContainer"></div>

                            <!-- Manual Keyword & Weight -->
                            <div class="form-group mb-4">
                                <label class="form-label font-weight-medium text-dark">Add Keywords Manually</label>
                                <div id="manualKeywords">
                                    <div class="row keyword-row mb-2">
                                        <div class="col-8">
                                            <input type="text"
                                                   name="keyword[]"
                                                   class="form-control"
                                                   placeholder="e.g. dog leash">
                                        </div>
                                        <div class="col-4">
                                            <input type="number"
                                                   name="weight[]"
                                                   class="form-control"
                                                   placeholder="Weight (e.g. 10)"
                                                   min="1">
                                        </div>
                                    </div>
                                </div>
                                <button type="button"
                                        class="btn btn-outline-secondary btn-sm mt-2"
                                        id="addKeywordBtn">
                                    <i class="fas fa-plus mr-1"></i>
                                    Add Another Keyword
                                </button>
                            </div>

                            <!-- Action Buttons -->
                            <div class="form-group mb-0 pt-3 border-top">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <button type="button"
                                                class="btn btn-outline-secondary btn-lg btn-block">
                                            <i class="fas fa-times mr-2"></i>
                                            Cancel
                                        </button>
                                    </div>
                                    <div class="col-sm-6">
                                        <button type="submit"
                                                class="btn btn-success btn-lg btn-block">
                                            <i class="fas fa-check mr-2"></i>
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

    .custom-file-label::after {
        content: "Browse";
    }

    .keyword-row {
        animation: fadeIn 0.3s ease-in;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .text-primary {
        color: #007bff !important;
    }

    .text-primary:hover {
        color: #0056b3 !important;
        text-decoration: none;
    }
</style>

<!-- jQuery and Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function () {
    // Custom file input label update
    $('.custom-file-input').on('change', function() {
        let fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').html(fileName || 'Choose CSV file');
    });

    // Add keyword functionality
    $('#addKeywordBtn').on('click', function() {
        const keywordRow = `
            <div class="row keyword-row mb-2">
                <div class="col-8">
                    <input type="text"
                           name="keyword[]"
                           class="form-control"
                           placeholder="e.g. dog leash">
                </div>
                <div class="col-4">
                    <div class="input-group">
                        <input type="number"
                               name="weight[]"
                               class="form-control"
                               placeholder="Weight"
                               min="1">
                        <div class="input-group-append">
                            <button type="button" class="btn btn-outline-danger btn-sm remove-keyword">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;
        $('#manualKeywords').append(keywordRow);
    });

    // Remove keyword functionality
    $(document).on('click', '.remove-keyword', function() {
        $(this).closest('.keyword-row').fadeOut(300, function() {
            $(this).remove();
        });
    });

    // CSV file processing
    $('#csvFileInput').on('change', function (event) {
        const file = event.target.files[0];
        if (!file) return;

        const reader = new FileReader();

        reader.onload = function (e) {
            const lines = e.target.result.split('\n');
            $('#keywordsContainer').empty();

            // Add header for CSV imported keywords
            if (lines.length > 0) {
                $('#keywordsContainer').append(`
                    <div class="alert alert-info alert-dismissible fade show" role="alert">
                        <i class="fas fa-info-circle mr-2"></i>
                        <strong>CSV Keywords Imported!</strong> ${lines.filter(line => line.trim()).length} keywords loaded from your file.
                        <button type="button" class="close" data-dismiss="alert">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="mb-3">
                        <h6 class="text-muted">Imported Keywords:</h6>
                    </div>
                `);
            }

            lines.forEach(function (line, index) {
                const [keyword, weight] = line.split(',').map(s => s.trim());

                if (keyword && weight) {
                    const keywordBlock = `
                        <div class="form-group mb-2">
                            <div class="row keyword-row">
                                <div class="col-8">
                                    <input type="text"
                                           name="keyword[]"
                                           class="form-control form-control-sm"
                                           value="${keyword}"
                                           placeholder="Keyword">
                                </div>
                                <div class="col-4">
                                    <input type="number"
                                           name="weight[]"
                                           class="form-control form-control-sm"
                                           value="${weight}"
                                           placeholder="Weight"
                                           min="1">
                                </div>
                            </div>
                        </div>
                    `;
                    $('#keywordsContainer').append(keywordBlock);
                }
            });
        };

        reader.readAsText(file);
    });
});
</script>

@endsection
