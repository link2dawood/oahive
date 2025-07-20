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
    </style>

    <x-slot name="header">

        <h2 class="form-title">
            <i class="fas fa-plus-circle"></i>
            Create New Campaign
        </h2>
        <div class="row">
            <div class="col-6">
             <form action="{{ route('campaign.store') }}" method="POST" class="form-container">
                @csrf
            <!-- Campaign Name -->
            <div class="mb-4">
                <label for="campaignName" class="form-label">Campaign Name</label>
                <input type="text" class="form-control" name="name" id="campaignName" placeholder="Campaign Name" required>
            </div>

            <!-- ASIN -->
            <div class="mb-4">
                <label class="form-label">ASIN</label>
                <div class="marketplace-container d-flex">
                    <span class="marketplace-tab">ASIN</span>
                    <input type="text" name="asin" class="form-control marketplace-input" value=""  required>
                </div>
            </div>

            <!-- Marketplace -->
            <div class="mb-4">
                <label class="form-label">Marketplace</label>
                <div class="marketplace-container d-flex">
                    <span class="marketplace-tab">Marketplace</span>
                    <select name="market_place" class="form-control marketplace-input" id="" required>
                        <option value="com">United States</option>
                        <option value="ca">Canada</option>
                        <option value="com.mx">Mexico</option>
                        <option value="co.uk">United Kingdom</option>
                        <option value="de">Germany</option>
                        <option value="es">Spain</option>
                        <option value="fr">France</option>
                        <option value="co.in">India</option>
                        <option value="it">Italy</option>
                        <option value="co.jp">Japan</option>
                        <option value="com.br">Brazil</option>
                    </select>

                </div>
            </div>

            <!-- Mass (Optional) -->
            <div class="mb-4">
                <label class="form-label">Mass (optional)</label>
                <div class="marketplace-container d-flex">
                    <span class="marketplace-tab">Mass</span>
                    <input type="text" name="mass" class="form-control marketplace-input" value=""  required>
                </div>
            </div>





            <!-- Import Keywords -->
            <div class="mb-4">
                <label class="form-label">Import Keywords (optional)</label>
                <div class="file-input-container d-flex">


                    <input type="file" class="form-control file-input-display" id="csvFileInput" accept=".csv" required>

                </div>

                <a href="{{asset('keywords.csv')}}" class="download-link" download>Download CSV Template</a>
            </div>

            <div id="keywordsContainer"></div>

            <!-- Keyword & Weight -->
            <div class="mb-4">
                <label class="form-label">Keyword & Weight</label>
                <div class="keyword-row">
                    <input type="text" name="keyword[]" class="form-control keyword-input" placeholder="e.g. dog leash">
                    <input type="number" value="weight[]" class="form-control weight-input" placeholder="e.g. 10">
                </div>
            </div>

            <!-- Create Campaign Button -->
            <div class="mt-4">
                <button type="submit" class="btn btn-create">
                    <i class="fas fa-check"></i>
                    Create Campaign
                </button>
            </div>
        </form>

            </div>
        </div>




    </x-slot>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function () {
    $('#csvFileInput').on('change', function (event) {
        const file = event.target.files[0];
        if (!file) return;

        const reader = new FileReader();

        reader.onload = function (e) {
            const lines = e.target.result.split('\n');
            $('#keywordsContainer').empty(); // Clear previous entries

            lines.forEach(function (line) {
                const [keyword, weight] = line.split(',').map(s => s.trim());

                if (keyword && weight) {
                    const keywordBlock = `
                        <div class="mb-4">
                            <label class="form-label">Keyword & Weight</label>
                            <div class="keyword-row d-flex gap-2">
                                <input type="text" name="keyword[]" class="form-control keyword-input" value="${keyword}" placeholder="e.g. dog leash">
                                <input type="number" name="weight[]" class="form-control weight-input" value="${weight}" placeholder="e.g. 10">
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




</x-app-layout>
