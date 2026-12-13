<link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css">
<style>
    .dkv-table-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        overflow: hidden;
    }

    .dkv-table-title {
        font-size: 0.98rem;
        font-weight: 700;
        color: #111827;
        margin: 0;
        padding: 1.1rem 1.5rem;
        border-bottom: 1px solid #f3f4f6;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .dkv-table-title span {
        font-size: 0.78rem;
        font-weight: 600;
        color: #6b7280;
        background: #f3f4f6;
        padding: 0.15rem 0.55rem;
        border-radius: 999px;
    }

    /* Target DataTables 2 Bootstrap 5 wrapper rows directly so negative margins never clip edges */
    .dt-container {
        width: 100%;
    }

    .dt-container > .row {
        --bs-gutter-x: 0 !important;
        --bs-gutter-y: 0 !important;
        margin: 0 !important;
        padding: 0.9rem 1.5rem !important;
        display: flex !important;
        flex-wrap: wrap !important;
        justify-content: space-between !important;
        align-items: center !important;
        gap: 0.75rem 1rem !important;
    }

    .dt-container > .row > [class*="col"] {
        padding: 0 !important;
        margin: 0 !important;
        width: auto;
        max-width: 100%;
        flex: 0 1 auto;
    }

    .dt-container > .row:first-child {
        background: #ffffff;
        border-bottom: 1px solid #f3f4f6;
    }

    .dt-container > .row:last-child {
        background: #fafafa;
        border-top: 1px solid #f3f4f6;
    }

    .dt-container > .row.dt-layout-table {
        padding: 0 !important;
        margin: 0 !important;
        display: block !important;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        border: 0 !important;
        background: #ffffff !important;
    }

    .dt-container > .row.dt-layout-table > [class*="col"] {
        width: 100% !important;
        display: block !important;
        padding: 0 !important;
        margin: 0 !important;
    }

    .dt-container .dt-length {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .dt-container .dt-length label {
        font-size: 0.8125rem;
        font-weight: 500;
        color: #6b7280;
        margin: 0 !important;
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .dt-container .dt-length select,
    .dt-container .dt-length select.form-select {
        border: 1px solid #e5e7eb !important;
        border-radius: 8px !important;
        font-size: 0.82rem !important;
        font-weight: 600 !important;
        color: #1f2937 !important;
        padding: 0.35rem 2.1rem 0.35rem 0.7rem !important;
        margin: 0 !important;
        width: auto !important;
        min-width: 68px;
        height: 36px;
        background-color: #ffffff !important;
        background-position: right 0.6rem center !important;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
    }

    .dt-container .dt-search {
        position: relative;
        display: inline-flex;
        align-items: center;
        margin: 0 !important;
    }

    .dt-container .dt-search::before {
        content: "\F52A";
        font-family: "bootstrap-icons";
        position: absolute;
        left: 0.75rem;
        top: 50%;
        transform: translateY(-50%);
        color: #9ca3af;
        font-size: 0.85rem;
        pointer-events: none;
    }

    .dt-container .dt-search label {
        display: none !important;
    }

    .dt-container .dt-search input,
    .dt-container .dt-search input.form-control {
        border: 1px solid #e5e7eb !important;
        border-radius: 8px !important;
        font-size: 0.82rem !important;
        color: #1f2937 !important;
        padding: 0.35rem 0.85rem 0.35rem 2.2rem !important;
        margin: 0 !important;
        width: 220px !important;
        max-width: 100%;
        min-width: 0;
        height: 36px;
        background-color: #ffffff !important;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
    }

    .dt-container .dt-search input::placeholder {
        color: #9ca3af;
    }

    .dt-container .dt-search input:focus,
    .dt-container .dt-length select:focus {
        border-color: #4f46e5 !important;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.12) !important;
        outline: 0 !important;
    }

    /* Clean airy table */
    .dt-container table.dataTable {
        width: 100% !important;
        margin: 0 !important;
        border-collapse: collapse !important;
    }

    .dt-container table.dataTable thead th {
        background-color: #ffffff !important;
        color: #6b7280;
        font-size: 0.78rem;
        font-weight: 600;
        text-transform: none;
        letter-spacing: 0.01em;
        padding: 0.8rem 1rem !important;
        border-top: 0 !important;
        border-bottom: 1px solid #e5e7eb !important;
        white-space: nowrap;
        vertical-align: middle;
    }

    .dt-container table.dataTable tbody td {
        padding: 0.78rem 1rem !important;
        border-bottom: 1px solid #f3f4f6 !important;
        color: #374151;
        font-size: 0.855rem;
        vertical-align: middle;
        background-color: #ffffff;
        transition: background-color 0.12s ease;
    }

    .dt-container table.dataTable thead th:first-child,
    .dt-container table.dataTable tbody td:first-child {
        padding-left: 1.5rem !important;
    }

    .dt-container table.dataTable thead th:last-child,
    .dt-container table.dataTable tbody td:last-child {
        padding-right: 1.5rem !important;
    }

    .dt-container table.dataTable tbody tr:last-child td {
        border-bottom: 0 !important;
    }

    .dt-container table.dataTable tbody tr:hover > td {
        background-color: #f9fafb;
    }

    .dt-container table.dataTable tbody tr.dkv-row-draft > td {
        background-color: #fffafa;
    }

    .dt-container table.dataTable tbody tr.dkv-row-draft:hover > td {
        background-color: #fef2f2;
    }

    .dt-container table.dataTable tbody td.dt-empty {
        padding: 2.5rem 1.5rem !important;
        color: #9ca3af;
        font-size: 0.875rem;
        text-align: center;
    }

    /* Avatar & thumbnail */
    .dkv-row-media {
        display: flex;
        align-items: center;
        gap: 0.7rem;
        min-width: 170px;
    }

    .dkv-avatar-sm {
        width: 30px;
        height: 30px;
        border-radius: 999px;
        object-fit: cover;
        flex-shrink: 0;
        background: #eef2ff;
    }

    .dkv-thumb-sm {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        object-fit: cover;
        flex-shrink: 0;
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
    }

    .dkv-cell-title {
        font-weight: 600;
        color: #111827;
        text-decoration: none;
        display: block;
        line-height: 1.3;
    }

    .dkv-cell-title:hover {
        color: #4f46e5;
    }

    .dkv-cell-sub {
        font-size: 0.75rem;
        color: #9ca3af;
        margin-top: 1px;
    }

    /* Soft rectangular chips matching reference (Paid / Draft / Overdue) */
    .dkv-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.28rem 0.65rem;
        border-radius: 6px;
        border: 0;
        font-size: 0.76rem;
        font-weight: 600;
        line-height: 1.2;
        white-space: nowrap;
        text-decoration: none;
        transition: filter 0.12s ease;
    }

    button.dkv-chip,
    a.dkv-chip {
        cursor: pointer;
    }

    button.dkv-chip:hover,
    a.dkv-chip:hover {
        filter: brightness(0.95);
    }

    .dkv-chip-green {
        background-color: #dcfce7;
        color: #15803d;
    }

    .dkv-chip-amber {
        background-color: #fef3c7;
        color: #b45309;
    }

    .dkv-chip-rose {
        background-color: #fce7f3;
        color: #be185d;
    }

    .dkv-chip-indigo {
        background-color: #e0e7ff;
        color: #4338ca;
    }

    .dkv-chip-gray {
        background-color: #f3f4f6;
        color: #4b5563;
    }

    /* Minimal action buttons */
    .dkv-icon-btn {
        width: 30px;
        height: 30px;
        border-radius: 7px;
        border: 1px solid transparent;
        background: transparent;
        color: #6b7280;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.88rem;
        text-decoration: none;
        transition: all 0.12s ease;
    }

    .dkv-icon-btn:hover {
        background: #f3f4f6;
        color: #111827;
    }

    .dkv-icon-btn-edit:hover {
        background: #eef2ff;
        color: #4f46e5;
    }

    .dkv-icon-btn-delete:hover {
        background: #fee2e2;
        color: #dc2626;
    }

    /* Inline category edit input */
    .dkv-inline-input {
        border: 1px solid transparent;
        background-color: transparent;
        color: #111827;
        font-weight: 600;
        font-size: 0.855rem;
        border-radius: 7px;
        padding: 0.3rem 0.55rem;
        transition: all 0.12s ease;
        min-width: 140px;
    }

    .dkv-inline-input:hover {
        background-color: #f9fafb;
        border-color: #e5e7eb;
    }

    .dkv-inline-input:focus {
        background-color: #ffffff;
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.12);
        outline: 0;
    }

    /* Footer info & pagination */
    .dt-container .dt-info {
        font-size: 0.8rem;
        font-weight: 500;
        color: #6b7280;
        padding: 0 !important;
        margin: 0 !important;
    }

    .dt-container .dt-paging {
        padding: 0 !important;
        margin: 0 !important;
    }

    .dt-container .dt-paging .pagination {
        margin: 0 !important;
        gap: 0.25rem;
        flex-wrap: wrap;
        justify-content: flex-end;
    }

    .dt-container .dt-paging .page-link {
        border-radius: 7px !important;
        border: 1px solid #e5e7eb;
        color: #4b5563;
        font-size: 0.8rem;
        font-weight: 600;
        min-width: 32px;
        height: 32px;
        padding: 0 0.6rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background-color: #ffffff;
        transition: all 0.12s ease;
    }

    .dt-container .dt-paging .page-link:hover {
        background-color: #eef2ff;
        border-color: #c7d2fe;
        color: #4f46e5;
    }

    .dt-container .dt-paging .page-item.active .page-link {
        background-color: #4f46e5;
        border-color: #4f46e5;
        color: #ffffff;
    }

    .dt-container .dt-paging .page-item.disabled .page-link {
        background-color: #f9fafb;
        color: #d1d5db;
        border-color: #e5e7eb;
    }

    .dt-container table.dataTable thead th.dt-orderable-asc span.dt-column-order,
    .dt-container table.dataTable thead th.dt-orderable-desc span.dt-column-order {
        opacity: 0.45;
    }

    .dt-container table.dataTable thead th.dt-ordering-asc span.dt-column-order,
    .dt-container table.dataTable thead th.dt-ordering-desc span.dt-column-order {
        opacity: 1;
        color: #4f46e5;
    }

    @media (max-width: 575.98px) {
        .dkv-table-title {
            padding: 1rem 1rem;
        }

        .dt-container > .row {
            padding: 0.85rem 1rem !important;
            justify-content: center !important;
        }

        .dt-container > .row > [class*="col"] {
            width: 100%;
            display: flex;
            justify-content: center;
        }

        .dt-container .dt-search,
        .dt-container .dt-search input,
        .dt-container .dt-search input.form-control {
            width: 100% !important;
        }

        .dt-container table.dataTable thead th:first-child,
        .dt-container table.dataTable tbody td:first-child {
            padding-left: 1rem !important;
        }

        .dt-container table.dataTable thead th:last-child,
        .dt-container table.dataTable tbody td:last-child {
            padding-right: 1rem !important;
        }

        .dt-container .dt-paging .pagination {
            justify-content: center;
        }

        .dt-container .dt-info {
            text-align: center;
        }
    }
</style>
