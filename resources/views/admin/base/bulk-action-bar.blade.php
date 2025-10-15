@section('css')
@parent
<style>
    /* Fixed positioned bulk action toolbar */
    .bulk-action-toolbar-fixed {
        position: fixed;
        bottom: 80px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 1050;
        max-width: 90%;
        width: auto;
        width: 600px;
        margin: 0;
        display: none;
        opacity: 0;
        transition: opacity 0.3s ease-out;
        pointer-events: none;
    }

    .bulk-action-toolbar-fixed.show {
        opacity: 1;
        pointer-events: auto;
    }

    .bulk-action-content {
        background: #ffffff;
        border: 2px solid #ffe5db;
        border-radius: 8px;
        padding: 14px 20px;
        box-shadow: 0 4px 20px rgba(241, 100, 8, 0.15), 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    /* Selected info styling */
    .bulk-action-toolbar-fixed .selected-info {
        color: #f16408;
        font-size: 14px;
        font-weight: 600;
    }

    .bulk-action-toolbar-fixed .selected-info i {
        color: #f16408;
    }

    /* Button styling */
    .bulk-action-toolbar-fixed .btn {
        transition: all 0.2s ease;
        font-weight: 500;
        border-radius: 6px;
        padding: 6px 14px;
        font-size: 13px;
    }

    /* Close button hover effect */
    .bulk-action-toolbar-fixed .btn-light {
        background-color: #f8f9fa;
        border-color: #dee2e6;
    }

    .bulk-action-toolbar-fixed .btn-light:hover {
        background-color: #e2e6ea;
        border-color: #dae0e5;
        transform: scale(1.05);
    }

    /* Offline button - use warning color to differentiate from delete */
    .bulk-action-toolbar-fixed .btn-offline {
        background-color: #ffc107;
        border-color: #ffc107;
        color: #000;
    }

    .bulk-action-toolbar-fixed .btn-offline:hover {
        background-color: #e0a800;
        border-color: #d39e00;
        color: #000;
    }

    .table .col-checkbox{
        padding-left: 12px;
    }
    .table-striped tr{
        border-left: 3px solid transparent;
    }
    /* Table row selection styling */
    .table-striped tbody tr.selected {
        background-color: rgba(255, 229, 219, 0.4);
        border-left: 3px solid #f16408;
        transition: all 0.2s ease;
    }

    .table-striped tbody tr.selected:hover {
        background-color: rgba(255, 229, 219, 0.6);
    }

    /* Checkbox styling */
    .checkbox-select-all:checked,
    .table tbody input[type="checkbox"]:checked {
        background-color: #f16408;
        border-color: #f16408;
        box-shadow: 0 0 0 0.2rem rgba(241, 100, 8, 0.25);
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .bulk-action-toolbar-fixed {
            min-width: 95%;
            bottom: 20px;
        }
        
        .bulk-action-content {
            padding: 10px 14px;
        }
        
        .bulk-actions {
            flex-wrap: wrap;
            gap: 6px;
        }
        
        .bulk-actions .btn {
            font-size: 12px;
            padding: 5px 10px;
        }

        .bulk-action-toolbar-fixed .selected-info {
            font-size: 13px;
        }
    }
</style>
@endsection
<!-- Bulk Action Bar - Fixed positioned, only shown when items are selected -->
<div id="bulk-action-bar" class="bulk-action-toolbar-fixed">
    <div class="bulk-action-content">
        <div class="d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <div class="selected-info">
                    <i class="fa fa-check-circle me-2"></i>
                    <span><span id="selected-count">0</span> record(s) selected</span>
                </div>
                <button type="button" class="btn btn-sm btn-light mx-3" onclick="clearSelection()" title="Clear Selection">
                    <i class="fa fa-times"></i>
                </button>
            </div>
            <div class="bulk-actions d-flex gap-2">
                @can('delete', $config['model'])
                <button type="button" class="btn btn-sm btn-danger" onclick="bulkAction('delete')" title="Delete Selected">
                    <i class="fa fa-trash me-1"></i> Delete
                </button>
                @endcan
                {{-- <button type="button" class="btn btn-sm btn-success" onclick="bulkAction('online')" title="Set Online">
                    <i class="fa fa-eye me-1"></i> Online
                </button>
                <button type="button" class="btn btn-sm btn-offline" onclick="bulkAction('offline')" title="Set Offline">
                    <i class="fa fa-eye-slash me-1"></i> Offline
                </button> --}}
                {{-- <button type="button" class="btn btn-sm btn-info" onclick="bulkAction('duplicate')" title="Duplicate Selected">
                    <i class="fa fa-copy me-1"></i> Duplicate
                </button> --}}
            </div>
        </div>
    </div>
</div>
