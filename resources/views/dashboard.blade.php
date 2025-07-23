@extends('layouts.app')

@section('content')
<div class="container-fluid bg-light min-vh-100 py-5">
  <div class="container">
    <!-- Page Header -->
    <div class="row mb-4">
      <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <h2 class="text-dark mb-1">
              <i class="fas fa-tachometer-alt text-muted mr-2"></i>
              Campaign Dashboard
            </h2>
            <p class="text-muted mb-0">Manage your Google Redirect and Contextual campaigns</p>
          </div>
          <div class="d-flex gap-2">
            <button class="btn btn-outline-secondary" data-toggle="modal" data-target="#statsModal">
              <i class="fas fa-chart-bar mr-2"></i>
              View Stats
            </button>
          </div>
        </div>
      </div>
    </div>

    {{-- Google Redirect Campaigns Section --}}
    <div class="row mb-5">
      <div class="col-12">
        <div class="card shadow-sm border-0">
          <div class="card-header bg-white border-0 py-3">
            <div class="d-flex justify-content-between align-items-center">
              <h5 class="card-title mb-0 text-dark d-flex align-items-center">
                <i class="fas fa-external-link-alt text-primary mr-3"></i>
                Google Redirect Campaigns
                <span class="badge badge-secondary ml-2">{{ count($campaigns ?? []) }}</span>
              </h5>
              <a href="{{ route('create.campaign') }}" class="btn btn-success">
                <i class="fas fa-plus mr-2"></i>
                New Google Redirect Campaign
              </a>
            </div>
          </div>

          <div class="card-body p-0">
            <!-- Sorting Controls -->
            <div class="px-4 py-3 bg-light border-bottom">
              <div class="d-flex justify-content-between align-items-center">
                <div class="btn-group" role="group">
                  <button type="button" class="btn btn-outline-secondary btn-sm sort-btn" data-sort="asc" data-table="google">
                    <i class="fas fa-sort-alpha-down mr-1"></i>
                    A-Z
                  </button>
                  <button type="button" class="btn btn-outline-secondary btn-sm sort-btn" data-sort="desc" data-table="google">
                    <i class="fas fa-sort-alpha-up mr-1"></i>
                    Z-A
                  </button>
                </div>
                <div class="text-muted small">
                  <i class="fas fa-info-circle mr-1"></i>
                  Click column headers to sort
                </div>
              </div>
            </div>

            <!-- Google Campaigns Table -->
            <div class="table-responsive">
              <table class="table table-hover mb-0" id="googleCampaignsTable">
                <thead class="thead-light">
                  <tr>
                    <th class="border-0 sortable" data-column="name">
                      <i class="fas fa-tag text-muted mr-2"></i>
                      Campaign Name
                      <i class="fas fa-sort text-muted ml-1"></i>
                    </th>
                    <th class="border-0 sortable" data-column="user">
                      <i class="fas fa-user text-muted mr-2"></i>
                       User
                      <i class="fas fa-sort text-muted ml-1"></i>
                    </th>
                    <th class="border-0 sortable" data-column="asin">
                      <i class="fas fa-barcode text-muted mr-2"></i>
                      ASIN
                      <i class="fas fa-sort text-muted ml-1"></i>
                    </th>
                    <th class="border-0">
                      <i class="fas fa-tags text-muted mr-2"></i>
                      Keywords
                    </th>
                    <th class="border-0 text-center" colspan="3">
                      <i class="fas fa-cogs text-muted mr-2"></i>
                      Actions
                    </th>
                  </tr>
                </thead>
                <tbody>
                  @forelse ($campaigns ?? [] as $campaign)
                  <tr>
                    <td class="align-middle">
                      <div class="d-flex align-items-center">
                        <div class="campaign-avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mr-3" style="width: 40px; height: 40px;">
                          {{ substr($campaign->name, 0, 2) }}
                        </div>
                        <div>
                          <h6 class="mb-0">{{ $campaign->name }}</h6>
                          <small class="text-muted">Created {{ $campaign->created_at ? $campaign->created_at->diffForHumans() : 'N/A' }}</small>
                        </div>
                      </div>
                    </td>
                     <td class="align-middle">
                     {{ $campaign->user->name }}
                    </td>
                    <td class="align-middle">
                      <code class="bg-light px-2 py-1 rounded">{{ $campaign->asin }}</code>
                    </td>
                    <td class="align-middle">
                      <div class="keywords-container">
                        @forelse ($campaign->keywords ?? [] as $keyword)
                        <span class="badge badge-light border mr-1 mb-1">{{ $keyword->name }}</span>
                        @empty
                        <span class="text-muted">No keywords</span>
                        @endforelse
                      </div>
                    </td>
                    <!-- In the Google Campaigns table, add this button -->
                    <td class="align-middle text-center">
                      <button data-link="{{ $campaign->link }}"
                        class="btn btn-outline-secondary btn-sm btn-copy"
                        title="Copy Campaign Link">
                        <i class="fas fa-link mr-1"></i>
                        Copy Link
                      </button>
                    </td>
                    <td class="align-middle text-center">
                      <a href="{{ route('campaign.edit', $campaign->id ?? 0) }}"
                        class="btn btn-outline-warning btn-sm"
                        title="Edit Campaign">
                        <i class="fas fa-edit"></i>
                      </a>
                    </td>
                    <td class="align-middle text-center">
                      <button class="btn btn-outline-danger btn-sm delete-btn"
                      data-id="{{ $campaign->id ?? 0 }}"
                      data-name="{{ $campaign->name ?? 'Campaign' }}"
                      data-type="google"
                      title="Delete Campaign">
                      <i class="fas fa-trash"></i>
                    </button>
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="6" class="text-center py-5">
                    <div class="text-muted">
                      <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                      <h5>No Google Redirect Campaigns</h5>
                      <p class="mb-3">Get started by creating your first campaign</p>
                      <a href="{{ route('create.campaign') }}" class="btn btn-success">
                        <i class="fas fa-plus mr-2"></i>
                        Create Campaign
                      </a>
                    </div>
                  </td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Contextual Link Campaigns Section --}}
  <div class="row">
    <div class="col-12">
      <div class="card shadow-sm border-0">
        <div class="card-header bg-white border-0 py-3">
          <div class="d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0 text-dark d-flex align-items-center">
              <i class="fas fa-layer-group text-info mr-3"></i>
              Contextual Link Campaigns
              <span class="badge badge-secondary ml-2">{{ count($contextualCampaigns ?? []) }}</span>
            </h5>
            <a href="{{ route('contextual.campaign') }}" class="btn btn-info">
              <i class="fas fa-plus mr-2"></i>
              New Contextual Campaign
            </a>
          </div>
        </div>

        <div class="card-body p-0">
          <!-- Sorting Controls -->
          <div class="px-4 py-3 bg-light border-bottom">
            <div class="d-flex justify-content-between align-items-center">
              <div class="btn-group" role="group">
                <button type="button" class="btn btn-outline-secondary btn-sm sort-btn" data-sort="asc" data-table="contextual">
                  <i class="fas fa-sort-alpha-down mr-1"></i>
                  A-Z
                </button>
                <button type="button" class="btn btn-outline-secondary btn-sm sort-btn" data-sort="desc" data-table="contextual">
                  <i class="fas fa-sort-alpha-up mr-1"></i>
                  Z-A
                </button>
              </div>
              <div class="text-muted small">
                <i class="fas fa-info-circle mr-1"></i>
                Click column headers to sort
              </div>
            </div>
          </div>

          <!-- Contextual Campaigns Table -->
          <div class="table-responsive">
            <table class="table table-hover mb-0" id="contextualCampaignsTable">
              <thead class="thead-light">
                <tr>
                  <th class="border-0 sortable" data-column="name">
                    <i class="fas fa-tag text-muted mr-2"></i>
                    Campaign Name
                    <i class="fas fa-sort text-muted ml-1"></i>
                  </th>
                    <th class="border-0 sortable" data-column="user">
                    <i class="fas fa-user text-muted mr-2"></i>
                    User
                    <i class="fas fa-sort text-muted ml-1"></i>
                  </th>
                  <th class="border-0 sortable" data-column="asin">
                    <i class="fas fa-barcode text-muted mr-2"></i>
                    ASIN
                    <i class="fas fa-sort text-muted ml-1"></i>
                  </th>
                  <th class="border-0">
                    <i class="fas fa-tags text-muted mr-2"></i>
                    Keywords
                  </th>
                  <th class="border-0 text-center" colspan="3">
                    <i class="fas fa-cogs text-muted mr-2"></i>
                    Actions
                  </th>
                </tr>
              </thead>
              <tbody>
                @forelse ($contextualCampaigns ?? [] as $campaign_new)
                <tr>
                  <td class="align-middle">
                    <div class="d-flex align-items-center">
                      <div class="campaign-avatar bg-info text-white rounded-circle d-flex align-items-center justify-content-center mr-3" style="width: 40px; height: 40px;">
                        {{ substr($campaign_new->name, 0, 2) }}
                      </div>
                      <div>
                        <h6 class="mb-0">{{ $campaign_new->name }}</h6>
                        <small class="text-muted">Created {{ $campaign_new->created_at ? $campaign_new->created_at->diffForHumans() : 'N/A' }}</small>
                      </div>
                    </div>
                  </td>
                  <td>
                    {{ $campaign_new->user->name ?? 'N/A' }}
                  </td>
                  <td class="align-middle">
                    <code class="bg-light px-2 py-1 rounded">{{ $campaign_new->asin }}</code>
                  </td>
                  <td class="align-middle">
                    <div class="keywords-container">
                      @forelse ($campaign_new->keywords ?? [] as $keyword)
                      <span class="badge badge-light border mr-1 mb-1">{{ $keyword->name }}</span>
                      @empty
                      <span class="text-muted">No keywords</span>
                      @endforelse
                    </div>
                  </td>
                  <td class="align-middle text-center">
                      <button class="btn btn-outline-primary btn-sm get-campaign-link" 
                      data-id="{{ $campaign_new->id }}"
                      title="Get Campaign Link">
                      <i class="fas fa-link mr-1"></i>
                      Get Campaign Link
                    </button>
                  </td>
                  <td class="align-middle text-center">
                    <a href="{{ route('contextual.campaign.edit', $campaign_new->id ?? 0) }}" 
                      class="btn btn-outline-warning btn-sm" 
                      title="Edit Campaign">
                      <i class="fas fa-edit"></i>
                    </a>
                  </td>
                  <td class="align-middle text-center">
                    <button class="btn btn-outline-danger btn-sm delete-btn" 
                    data-id="{{ $campaign_new->id ?? 0 }}"
                    data-name="{{ $campaign_new->name ?? 'Campaign' }}"
                    data-type="contextual"
                    title="Delete Campaign">
                    <i class="fas fa-trash"></i>
                  </button>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="6" class="text-center py-5">
                  <div class="text-muted">
                    <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                    <h5>No Contextual Campaigns</h5>
                    <p class="mb-3">Get started by creating your first campaign</p>
                    <a href="{{ route('contextual.campaign') }}" class="btn btn-success">
                      <i class="fas fa-plus mr-2"></i>
                      Create Campaign
                    </a>
                  </div>
                </td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- Contextual Link Campaigns Section --}}
<div class="row">
  <div class="col-12">
    <div class="card shadow-sm border-0">
      <div class="card-header bg-white border-0 py-3">
        <div class="d-flex justify-content-between align-items-center">
          <h5 class="card-title mb-0 text-dark d-flex align-items-center">
            <i class="fas fa-layer-group text-info mr-3"></i>
            Contextual Link Campaigns
            <span class="badge badge-secondary ml-2">{{ count($contextualCampaigns ?? []) }}</span>
          </h5>
          <a href="{{ route('contextual.campaign') }}" class="btn btn-info">
            <i class="fas fa-plus mr-2"></i>
            New Contextual Campaign
          </a>
        </div>
      </div>
      
      <div class="card-body p-0">
        <!-- Sorting Controls -->
        <div class="px-4 py-3 bg-light border-bottom">
          <div class="d-flex justify-content-between align-items-center">
            <div class="btn-group" role="group">
              <button type="button" class="btn btn-outline-secondary btn-sm sort-btn" data-sort="asc" data-table="contextual">
                <i class="fas fa-sort-alpha-down mr-1"></i>
                A-Z
              </button>
              <button type="button" class="btn btn-outline-secondary btn-sm sort-btn" data-sort="desc" data-table="contextual">
                <i class="fas fa-sort-alpha-up mr-1"></i>
                Z-A
              </button>
            </div>
            <div class="text-muted small">
              <i class="fas fa-info-circle mr-1"></i>
              Click column headers to sort
            </div>
          </div>
        </div>
        
        <!-- Contextual Campaigns Table -->
        <div class="table-responsive">
          <table class="table table-hover mb-0" id="contextualCampaignsTable">
            <thead class="thead-light">
              <tr>
                <th class="border-0 sortable" data-column="name">
                  <i class="fas fa-tag text-muted mr-2"></i>
                  Campaign Name
                  <i class="fas fa-sort text-muted ml-1"></i>
                </th>
                <th class="border-0 sortable" data-column="asin">
                  <i class="fas fa-barcode text-muted mr-2"></i>
                  ASIN
                  <i class="fas fa-sort text-muted ml-1"></i>
                </th>
                <th class="border-0">
                  <i class="fas fa-tags text-muted mr-2"></i>
                  Keywords
                </th>
                <th class="border-0 text-center" colspan="3">
                  <i class="fas fa-cogs text-muted mr-2"></i>
                  Actions
                </th>
              </tr>
            </thead>
            <tbody>
              @forelse ($contextualCampaigns ?? [] as $campaign_new)
              <tr>
                <td class="align-middle">
                  <div class="d-flex align-items-center">
                    <div class="campaign-avatar bg-info text-white rounded-circle d-flex align-items-center justify-content-center mr-3" style="width: 40px; height: 40px;">
                      {{ substr($campaign_new->name, 0, 2) }}
                    </div>
                    <div>
                      <h6 class="mb-0">{{ $campaign_new->name }}</h6>
                      <small class="text-muted">Created {{ $campaign_new->created_at ? $campaign_new->created_at->diffForHumans() : 'N/A' }}</small>
                    </div>
                  </div>
                </td>
                <td class="align-middle">
                  <code class="bg-light px-2 py-1 rounded">{{ $campaign_new->asin }}</code>
                </td>
                <td class="align-middle">
                  <div class="keywords-container">
                    @forelse ($campaign_new->keywords ?? [] as $keyword)
                    <span class="badge badge-light border mr-1 mb-1">{{ $keyword->name }}</span>
                    @empty
                    <span class="text-muted">No keywords</span>
                    @endforelse
                  </div>
                </td>
                <!-- Add this button next to your existing Copy Link button -->
                <td class="align-middle text-center">
                  <button class="btn btn-outline-info btn-sm get-contextual-link" 
                  data-id="{{ $campaign_new->id }}"
                  title="Get Contextual Link">
                  <i class="fas fa-link mr-1"></i>
                  Get Contextual Link
                </button>
              </td>
              <td class="align-middle text-center">
                <a href="{{ route('contextual.campaign.edit', $campaign_new->id ?? 0) }}" 
                  class="btn btn-outline-warning btn-sm" 
                  title="Edit Campaign">
                  <i class="fas fa-edit"></i>
                </a>
              </td>
              <td class="align-middle text-center">
                <button class="btn btn-outline-danger btn-sm delete-btn" 
                data-id="{{ $campaign_new->id ?? 0 }}"
                data-name="{{ $campaign_new->name ?? 'Campaign' }}"
                data-type="contextual"
                title="Delete Campaign">
                <i class="fas fa-trash"></i>
              </button>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="6" class="text-center py-5">
              <div class="text-muted">
                <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                <h5>No Contextual Campaigns</h5>
                <p class="mb-3">Get started by creating your first contextual campaign</p>
                <a href="{{ route('contextual.campaign') }}" class="btn btn-info">
                  <i class="fas fa-plus mr-2"></i>
                  Create Campaign
                </a>
              </div>
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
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
        <div class="alert alert-warning mt-3">
          <strong id="campaignName">Campaign Name</strong>
          <br><small class="text-muted">This action cannot be undone.</small>
        </div>
      </div>
      <div class="modal-footer border-0">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <a href="#" id="deleteLink" class="btn btn-danger">
          <i class="fas fa-trash mr-1"></i>
          Delete Campaign
        </a>
      </div>
    </div>
  </div>
</div>

<!-- Stats Modal -->
<div class="modal fade" id="statsModal" tabindex="-1" role="dialog" aria-labelledby="statsModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header border-0">
        <h5 class="modal-title" id="statsModalLabel">
          <i class="fas fa-chart-bar mr-2"></i>
          Campaign Statistics
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-md-6">
            <div class="card bg-primary text-white">
              <div class="card-body text-center">
                <h3>{{ count($campaigns ?? []) }}</h3>
                <p class="mb-0">Google Redirect Campaigns</p>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="card bg-info text-white">
              <div class="card-body text-center">
                <h3>{{ count($contextualCampaigns ?? []) }}</h3>
                <p class="mb-0">Contextual Campaigns</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Custom Styles -->
<style>
  .bg-light {
    background-color: #f8f9fa !important;
  }

  .card {
    border-radius: 12px;
    transition: box-shadow 0.15s ease-in-out;
  }

  .card:hover {
    box-shadow: 0 4px 15px rgba(0,0,0,0.1) !important;
  }

  .campaign-avatar {
    font-weight: 600;
    font-size: 0.9rem;
    text-transform: uppercase;
  }

  .table th {
    font-weight: 600;
    color: #495057;
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  .sortable {
    cursor: pointer;
    user-select: none;
  }

  .sortable:hover {
    background-color: #e9ecef;
  }

  .keywords-container {
    max-width: 300px;
  }

  .badge {
    font-size: 0.75rem;
  }

  .btn-copy {
    min-width: 100px;
  }

  .btn-copy.copied {
    background-color: #28a745;
    border-color: #28a745;
    color: white;
  }

  .table-hover tbody tr:hover {
    background-color: rgba(0,123,255,0.1);
  }

  .modal-content {
    border-radius: 12px;
    border: none;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
  }

  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
  }

  .fade-in {
    animation: fadeIn 0.3s ease-in;
  }

  code {
    font-size: 0.85rem;
  }
</style>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
  $(document).ready(function() {
    // Copy link functionality
    $('.btn-copy').on('click', function() {
      const button = $(this);
      const link = button.data('link');
      const originalText = button.html();

      if (navigator.clipboard) {
        navigator.clipboard.writeText(link).then(() => {
          showCopySuccess(button, originalText);
        }).catch(() => {
          fallbackCopy(link, button, originalText);
        });
      } else {
        fallbackCopy(link, button, originalText);
      }
    });

    // Handle contextual link generation
    $('.get-contextual-link').on('click', function() {
      const campaignId = $(this).data('id');
      const button = $(this);
      const originalText = button.html();
      
      button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i>Generating...');
      
      $.get(`/contextual/campaign/link/${campaignId}`)
      .done(function(response) {
        if (response.success) {
          // Copy to clipboard
          navigator.clipboard.writeText(response.campaign_link).then(() => {
            button.removeClass('btn-outline-info').addClass('btn-success');
            button.html('<i class="fas fa-check mr-1"></i>Copied!');
            
            setTimeout(() => {
              button.removeClass('btn-success').addClass('btn-outline-info');
              button.html(originalText);
              button.prop('disabled', false);
            }, 3000);
          });
        }
      })
      .fail(function() {
        button.html('<i class="fas fa-times mr-1"></i>Error');
        setTimeout(() => {
          button.html(originalText);
          button.prop('disabled', false);
        }, 2000);
      });
    });
    // Handle Google campaign link generation
    $('.get-campaign-link').on('click', function() {
      const campaignId = $(this).data('id');
      const button = $(this);
      const originalText = button.html();
      
      button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i>Generating...');
      
      $.get(`/campaign/link/${campaignId}`)
      .done(function(response) {
        if (response.success) {
          // Copy to clipboard
          navigator.clipboard.writeText(response.campaign_link).then(() => {
            button.removeClass('btn-outline-primary').addClass('btn-success');
            button.html('<i class="fas fa-check mr-1"></i>Copied!');
            
            setTimeout(() => {
              button.removeClass('btn-success').addClass('btn-outline-primary');
              button.html(originalText);
              button.prop('disabled', false);
            }, 3000);
          });
        }
      })
      .fail(function() {
        button.html('<i class="fas fa-times mr-1"></i>Error');
        setTimeout(() => {
          button.html(originalText);
          button.prop('disabled', false);
        }, 2000);
      });
    });
    function showCopySuccess(button, originalText) {
      button.removeClass('btn-outline-secondary').addClass('btn-success copied');
      button.html('<i class="fas fa-check mr-1"></i>Copied!');

      setTimeout(() => {
        button.removeClass('btn-success copied').addClass('btn-outline-secondary');
        button.html(originalText);
      }, 2000);
    }

    function fallbackCopy(text, button, originalText) {
      const tempInput = document.createElement('input');
      tempInput.value = text;
      document.body.appendChild(tempInput);
      tempInput.select();
      document.execCommand('copy');
      document.body.removeChild(tempInput);
      showCopySuccess(button, originalText);
    }

    // Delete confirmation
    $('.delete-btn').on('click', function() {
      const id = $(this).data('id');
      const name = $(this).data('name');
      const type = $(this).data('type');

      $('#campaignName').text(name);

      let deleteUrl;
      if (type === 'google') {
        deleteUrl = `{{ url('/campaign/delete/') }}/${id}`;
      } else {
        deleteUrl = `{{ url('/contextual/campaign/delete/') }}/${id}`;
      }

      $('#deleteLink').attr('href', deleteUrl);
      $('#deleteModal').modal('show');
    });

    // Table sorting
    $('.sortable').on('click', function() {
      const table = $(this).closest('table');
      const column = $(this).data('column');
      const currentSort = $(this).data('current-sort') || 'none';
      const newSort = currentSort === 'asc' ? 'desc' : 'asc';

      // Update sort indicator
      table.find('.sortable i.fa-sort, i.fa-sort-up, i.fa-sort-down')
      .removeClass('fa-sort-up fa-sort-down')
      .addClass('fa-sort');

      const icon = $(this).find('i:last');
      icon.removeClass('fa-sort')
      .addClass(newSort === 'asc' ? 'fa-sort-up' : 'fa-sort-down');

      $(this).data('current-sort', newSort);

      // Sort table rows
      const tbody = table.find('tbody');
      const rows = tbody.find('tr').toArray();

      rows.sort((a, b) => {
        let aVal, bVal;

        if (column === 'name') {
          aVal = $(a).find('h6').text().toLowerCase();
          bVal = $(b).find('h6').text().toLowerCase();
        } else if (column === 'asin') {
          aVal = $(a).find('code').text().toLowerCase();
          bVal = $(b).find('code').text().toLowerCase();
        }

        if (newSort === 'asc') {
          return aVal.localeCompare(bVal);
        } else {
          return bVal.localeCompare(aVal);
        }
      });

      tbody.empty().append(rows);
    });

    // Sort buttons
    $('.sort-btn').on('click', function() {
      const sort = $(this).data('sort');
      const tableType = $(this).data('table');
      const table = tableType === 'google' ? '#googleCampaignsTable' : '#contextualCampaignsTable';

      // Update active button
      $(this).siblings().removeClass('active');
      $(this).addClass('active');

      // Trigger sort on name column
      const nameColumn = $(table).find('.sortable[data-column="name"]');
      nameColumn.data('current-sort', sort === 'asc' ? 'desc' : 'asc');
      nameColumn.trigger('click');
    });

    // Toast notification for actions
    function showToast(message, type = 'success') {
      const toast = $(`
            <div class="toast" role="alert" style="position: fixed; top: 20px; right: 20px; z-index: 9999;">
                <div class="toast-header">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} text-${type} mr-2"></i>
                    <strong class="mr-auto">Campaign Manager</strong>
                    <button type="button" class="ml-2 mb-1 close" data-dismiss="toast">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="toast-body">${message}</div>
            </div>
        `);

      $('body').append(toast);
      toast.toast({delay: 3000}).toast('show');

      toast.on('hidden.bs.toast', function() {
        $(this).remove();
      });
    }
  });
</script>

@endsection
