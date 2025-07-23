@extends('layouts.app')

@section('content')
    {{-- Your custom styles remain the same --}}
        <style>
        body {
            background-color: #f8f9fa;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        .form-container {
            max-width: 700px;
            margin: 50px auto;
            background: white;
            padding: 40px;
            border-radius: 8px;

        }
        .form-title {
            color: #495057;
            font-size: 24px;
            font-weight: 500;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
        }
        .form-title i {
            margin-right: 10px;
            color: #6c757d;
        }
        .form-label {
            color: #495057;
            font-weight: 500;
            margin-bottom: 8px;
        }
        .form-control {
            border: 1px solid #ced4da;
            border-radius: 4px;
            padding: 10px 12px;
            font-size: 14px;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }
        .form-control:focus {
            border-color: #80bdff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }
        .marketplace-container {
            position: relative;
        }
        .marketplace-tab {
            background-color: #e9ecef;
            color: #495057;
            border: 1px solid #ced4da;
            border-radius: 4px 0 0 4px;
            padding: 10px 16px;
            font-size: 14px;
            font-weight: 500;
            border-right: none;
            display: inline-block;
            margin-bottom: 0;
        }
        .marketplace-input {
            border-radius: 0 4px 4px 0 !important;
            border-left: none;
        }
        .btn-create {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 4px;
            font-weight: 500;
            transition: background-color 0.15s ease-in-out;
        }
        .btn-create:hover {
            background-color: #218838;
            color: white;
        }
        .btn-create i {
            margin-right: 8px;
        }
        .file-input-container {
            position: relative;
        }
        .file-input-label {
            background-color: #e9ecef;
            color: #495057;
            border: 1px solid #ced4da;
            border-radius: 4px 0 0 4px;
            padding: 10px 16px;
            font-size: 14px;
            font-weight: 500;
            border-right: none;
            display: inline-block;
            margin-bottom: 0;
        }
        .file-input-display {
            border-radius: 0 4px 4px 0 !important;
            border-left: none;
            background-color: #f8f9fa;
            color: #6c757d;
        }
        .download-link {
            color: #007bff;
            text-decoration: none;
            font-size: 14px;
            margin-top: 5px;
            display: inline-block;
        }
        .download-link:hover {
            text-decoration: underline;
        }
        .keyword-row {
            display: flex;
            gap: 15px;
        }
        .keyword-input {
            flex: 1;
        }
        .weight-input {
            width: 120px;
        }
        .mb-4 {
            margin-bottom: 1.5rem !important;
        }

    #keywordTags .badge {
        font-size: 0.9rem;
        padding: 0.5em 0.75em;
        display: inline-flex;
        align-items: center;
    }

    #keywordTags .btn-close {
        font-size: 0.7rem;
        margin-left: 0.5rem;
        padding: 0;
    }

    </style>

    <x-slot name="header">
        <h2 class="form-title">
            <i class="fas fa-edit"></i>
            Edit Contextual Campaign
        </h2>

        <div class="row">
            <div class="col-6">
                <form action="" method="POST" class="form-container">
                    @csrf


                    <!-- Campaign Name -->
                    <div class="mb-4">
                        <label class="form-label">Campaign Name</label>
                        <input type="text" class="form-control" name="name" value="{{ $campaign->name }}" required>
                    </div>

                    <!-- ASIN -->
                    <div class="mb-4">
                        <label class="form-label">ASIN</label>
                        <div class="marketplace-container d-flex">
                            <span class="marketplace-tab">ASIN</span>
                            <input type="text" name="asin" class="form-control marketplace-input" value="{{ $campaign->asin }}" required>
                        </div>
                    </div>

                    <!-- Marketplace -->
                    <div class="mb-4">
                        <label class="form-label">Marketplace</label>
                        <div class="marketplace-container d-flex">
                            <span class="marketplace-tab">Marketplace</span>
                            <select name="market_place" class="form-control marketplace-input" required>
                                @php
                                    $options = ['com' => 'United States', 'ca' => 'Canada', 'com.mx' => 'Mexico', 'co.uk' => 'United Kingdom', 'de' => 'Germany', 'es' => 'Spain', 'fr' => 'France', 'co.in' => 'India', 'it' => 'Italy', 'co.jp' => 'Japan', 'com.br' => 'Brazil'];
                                @endphp
                                @foreach ($options as $val => $label)
                                    <option value="{{ $val }}" @selected($campaign->market_place == $val)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Link -->
                    <div class="mb-4">
                        <label class="form-label">Destination Super URL</label>
                        <div class="marketplace-container d-flex">
                            <span class="marketplace-tab">Link</span>
                            <input type="text" name="link" class="form-control marketplace-input" value="{{ $campaign->link }}" required>
                        </div>
                    </div>

                    <!-- Head Tracking -->
                    <div class="mb-4">
                        <label class="form-label">Head Tracking (optional)</label>
                        <div class="marketplace-container d-flex">
                            <span class="marketplace-tab">Head Tracking</span>
                            <textarea name="head_tracking" cols="50" rows="3">{{ $campaign->head_tracking }}</textarea>
                        </div>
                    </div>

                    <!-- Body Tracking -->
                    <div class="mb-4">
                        <label class="form-label">Body Tracking (optional)</label>
                        <div class="marketplace-container d-flex">
                            <span class="marketplace-tab">Body Tracking</span>
                            <textarea name="body_tracking" cols="50" rows="3">{{ $campaign->body_tracking }}</textarea>
                        </div>
                    </div>

                    <!-- Keywords -->
                    <div class="mb-3">
                        <label for="keywordInput" class="form-label">Keywords</label>
                        <input type="text" id="keywordInput" class="form-control" placeholder="Type a keyword and press Enter or comma" />

                        <div id="keywordTags" class="mt-2">
                            @foreach ($campaign->keywords as $keyword)
                                <span class="badge bg-primary me-1 mb-1 d-inline-flex align-items-center">
                                    {{ $keyword->name }}
                                    <input type="hidden" name="keyword[]" value="{{ $keyword->name }}">
                                    <button type="button" class="btn-close btn-close-white btn-sm ms-1" aria-label="Remove"></button>
                                </span>
                            @endforeach
                        </div>
                    </div>

                    <!-- Submit -->
                    <div class="mt-4">
                        <button type="submit" class="btn btn-create">
                            <i class="fas fa-check"></i>
                            Update Campaign
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </x-slot>

    {{-- Tag Input Script --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function () {
            const $input = $('#keywordInput');
            const $tagContainer = $('#keywordTags');

            $input.on('keyup', function (e) {
                if (e.key === 'Enter' || e.key === ',') {
                    e.preventDefault();
                    let keyword = $input.val().trim().replace(/,+$/, '');
                    if (keyword !== '') {
                        addKeywordTag(keyword);
                        $input.val('');
                    }
                }
            });

            function addKeywordTag(keyword) {
                const tag = $(`
                    <span class="badge bg-primary me-1 mb-1 d-inline-flex align-items-center">
                        ${keyword}
                        <input type="hidden" name="keyword[]" value="${keyword}">
                        <button type="button" class="btn-close btn-close-white btn-sm ms-1" aria-label="Remove"></button>
                    </span>
                `);

                $tagContainer.append(tag);

                tag.find('.btn-close').on('click', function () {
                    tag.remove();
                });
            }

            // Enable removing preloaded tags
            $('.btn-close').on('click', function () {
                $(this).parent().remove();
            });
        });
    </script>
@endsection
