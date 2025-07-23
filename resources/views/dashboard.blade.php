@extends('layouts.app')

@section('content')
<div class="container py-4">
    {{-- Google Redirect Campaigns --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>Google Redirect Campaigns</h4>
        <a href="{{ route('create.campaign') }}" class="btn btn-success">+ New Google Redirect Campaign</a>
    </div>

    <div class="d-flex gap-2 mb-3">
        <button class="btn btn-outline-secondary btn-sm">A-Z</button>
        <button class="btn btn-outline-secondary btn-sm">Z-A</button>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>Campaign Name</th>
                    <th>ASIN</th>
                    <th>Keywords</th>
                    <th colspan="3" class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($campaigns as $campaign)
                    <tr>
                        <td><a href="#">{{ $campaign->name }}</a></td>
                        <td><a href="#">{{ $campaign->asin }}</a></td>
                        <td>
                            @foreach ($campaign->keywords as $keyword)
                                <span>{{ $keyword->name }}</span>@if(!$loop->last),@endif
                            @endforeach
                        </td>
                        <td>
                            <button data-link="{{ $campaign->link }}" class="btn btn-secondary btn-sm btn-copy">🔗 Copy Campaign Link</button>
                        </td>
                        <td>
                            <a href="{{ url('/campaign/delete/'.$campaign->id) }}" class="btn btn-danger btn-sm btn-icon">🗑️</a>
                        </td>
                        <td>
                            <a href="{{ url('/campaign/edit/'.$campaign->id) }}" class="btn btn-warning btn-sm btn-icon">✏️</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Contextual Link Campaigns --}}
    <div class="d-flex justify-content-between align-items-center mb-4 mt-5">
        <h4>Contextual Link Campaigns</h4>
        <a href="{{ route('contextual.campaign') }}" class="btn btn-success">+ New Contextual Campaign</a>
    </div>

    <div class="d-flex gap-2 mb-3">
        <button class="btn btn-outline-secondary btn-sm">A-Z</button>
        <button class="btn btn-outline-secondary btn-sm">Z-A</button>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>Campaign Name</th>
                    <th>ASIN</th>
                    <th>Keywords</th>
                    <th colspan="3" class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($contextualCampaigns as $campaign_new)
                    <tr>
                        <td><a href="#">{{ $campaign_new->name }}</a></td>
                        <td><a href="#">{{ $campaign_new->asin }}</a></td>
                        <td>
                            @foreach ($campaign_new->keywords as $keyword)
                                <span>{{ $keyword->name }}</span>@if(!$loop->last),@endif
                            @endforeach
                        </td>
                        <td>
                            <button data-link="{{ $campaign_new->link }}" class="btn btn-secondary btn-sm btn-copy">🔗 Copy Campaign Link</button>
                        </td>
                        <td>
                            <a href="{{ url('/contextual/campaign/delete/'.$campaign_new->id) }}" class="btn btn-danger btn-sm btn-icon">🗑️</a>
                        </td>
                        <td>
                            <a href="{{ url('/contextual/campaign/edit/'.$campaign_new->id) }}" class="btn btn-warning btn-sm btn-icon">✏️</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@push('styles')
<style>
    .btn-copy {
        width: 180px;
    }
    .btn-icon {
        width: 40px;
    }
    table th, table td {
        vertical-align: middle;
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.btn-copy').forEach(function(button) {
        button.addEventListener('click', function() {
            const link = this.getAttribute('data-link');
            if (navigator.clipboard) {
                navigator.clipboard.writeText(link).then(() => {
                    // Optional: show a success message
                    this.textContent = '✅ Copied!';
                    setTimeout(() => {
                        this.textContent = '🔗 Copy Campaign Link';
                    }, 1500);
                });
            } else {
                // Fallback for older browsers
                const tempInput = document.createElement('input');
                tempInput.value = link;
                document.body.appendChild(tempInput);
                tempInput.select();
                document.execCommand('copy');
                document.body.removeChild(tempInput);
                this.textContent = '✅ Copied!';
                setTimeout(() => {
                    this.textContent = '🔗 Copy Campaign Link';
                }, 1500);
            }
        });
    });
});
</script>
@endpush
@endsection
