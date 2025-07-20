<x-app-layout>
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
            background-color: #0056b3;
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
    </style>

    <x-slot name="header">
        <h2 class="form-title">
            <i class="fas fa-edit"></i>
            Edit Campaign
        </h2>
        <div class="row">
            <div class="col-6">
                <form action="" method="post" class="form-container">
                    @csrf


                    <!-- Campaign Name -->
                    <div class="mb-4">
                        <label for="campaignName" class="form-label">Campaign Name</label>
                        <input type="text" class="form-control" name="name" id="campaignName" value="{{ $campaign->name }}" required>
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
                                @foreach ([
                                    'com' => 'United States', 'ca' => 'Canada', 'com.mx' => 'Mexico', 'co.uk' => 'United Kingdom',
                                    'de' => 'Germany', 'es' => 'Spain', 'fr' => 'France', 'co.in' => 'India', 'it' => 'Italy',
                                    'co.jp' => 'Japan', 'com.br' => 'Brazil'] as $code => $country)
                                    <option value="{{ $code }}" {{ $campaign->market_place == $code ? 'selected' : '' }}>{{ $country }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Mass -->
                    <div class="mb-4">
                        <label class="form-label">Mass (optional)</label>
                        <div class="marketplace-container d-flex">
                            <span class="marketplace-tab">Mass</span>
                            <input type="text" name="mass" class="form-control marketplace-input" value="{{ $campaign->mass }}">
                        </div>
                    </div>

                    <!-- Keyword & Weight -->
                    @foreach ($campaign->keywords as $keyword)
                        <div class="mb-4">
                            <label class="form-label">Keyword & Weight</label>
                            <div class="keyword-row">
                                <input type="text" name="keyword[]" class="form-control keyword-input" value="{{ $keyword->name }}" placeholder="e.g. dog leash">
                                <input type="number" name="weight[]" class="form-control weight-input" value="{{ $keyword->value }}" placeholder="e.g. 10">
                            </div>
                        </div>
                    @endforeach
                                <div class="mb-4">
                <label class="form-label">Keyword & Weight</label>
                <div class="keyword-row">
                    <input type="text" name="keyword[]" class="form-control keyword-input" placeholder="e.g. dog leash">
                    <input type="number" value="weight[]" class="form-control weight-input" placeholder="e.g. 10">
                </div>
            </div>

                    <!-- Submit Button -->
                    <div class="mt-4">
                        <button type="submit" class="btn btn-create">
                            <i class="fas fa-save"></i>
                            Update Campaign
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </x-slot>
</x-app-layout>
