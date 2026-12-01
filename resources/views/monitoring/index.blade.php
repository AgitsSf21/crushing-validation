@extends('layouts.app-master')

@section('title', 'Monitoring Tiket')
@section('header_title', 'Monitoring Seluruh Tiket Crushing')
@section('breadcrumb')
    <li class="breadcrumb-item active"><strong>Monitoring</strong></li>
@endsection

@section('content')
<style>
    /* Styling Filter Pencarian Tiket agar Lapang & Bebas Teks Tertutup */
    .filter-bar-row {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        gap: 10px;
        margin: 0;
    }
    .filter-group {
        margin-bottom: 8px;
    }
    .filter-group label {
        margin-bottom: 4px;
        display: block;
        font-size: 11px;
        font-weight: 700;
        color: #475569;
        letter-spacing: 0.3px;
        white-space: nowrap;
    }
    .filter-col-search {
        flex: 2 1 200px;
        min-width: 180px;
    }
    .filter-col-status {
        flex: 1.5 1 155px;
        min-width: 145px;
    }
    .filter-col-line {
        flex: 1.1 1 115px;
        min-width: 110px;
    }
    .filter-col-shift {
        flex: 1.1 1 120px;
        min-width: 115px;
    }
    .filter-col-date {
        flex: 1.3 1 140px;
        min-width: 135px;
    }
    .filter-col-btn {
        flex: 0 0 auto;
        min-width: 40px;
    }
    .filter-bar-row .form-control-sm {
        height: 31px;
        border-radius: 4px;
        font-size: 12.5px;
        border: 1px solid #cbd5e1;
    }
    .filter-bar-row select.form-control-sm {
        padding-left: 8px;
        padding-right: 22px;
        cursor: pointer;
    }
    .filter-bar-row #btn-search-submit {
        height: 31px;
        min-width: 40px;
        padding: 0 12px;
        border-radius: 4px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
</style>

<div class="row">
    <!-- Filter Card -->
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h5><i class="fa fa-filter text-navy"></i> Filter Pencarian Tiket</h5>
                <div class="ibox-tools" id="reset-filter-container" style="{{ ($hasFilter ?? false) ? '' : 'display: none;' }}">
                    <a href="{{ route('monitoring.index') }}" id="btn-reset-filter" class="btn btn-xs btn-outline btn-warning font-bold" style="padding: 2px 8px; border-radius: 3px;" title="Bersihkan semua filter">
                        <i class="fa fa-refresh"></i> Reset Filter
                    </a>
                </div>
            </div>
            <div class="ibox-content" style="padding: 15px 20px 8px 20px;">
                <form id="monitoring-filter-form" action="{{ route('monitoring.index') }}" method="GET" class="filter-bar-row">
                    <div class="filter-group filter-col-search form-group mb-2">
                        <label class="font-bold"><small><i class="fa fa-ticket text-navy"></i> NOMOR / KODE TIKET</small></label>
                        <input type="text" id="search-ticket-input" name="ticket_number" value="{{ request('ticket_number') }}" class="form-control form-control-sm" placeholder="Ketik atau paste kode tiket di sini..." autocomplete="off">
                    </div>
                    <div class="filter-group filter-col-status form-group mb-2">
                        <label class="font-bold"><small>STATUS TIKET</small></label>
                        <select name="status" class="form-control form-control-sm">
                            <option value="">Semua Status</option>
                            <option value="Pending Pulling" {{ request('status') == 'Pending Pulling' ? 'selected' : '' }}>Menunggu Pulling</option>
                            <option value="Need Leader Approval" {{ request('status') == 'Need Leader Approval' ? 'selected' : '' }}>Review Leader (Part Ditolak)</option>
                            <option value="Approved" {{ request('status') == 'Approved' ? 'selected' : '' }}>Disetujui Pulling</option>
                            <option value="Cancelled" {{ request('status') == 'Cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                            <option value="MARIS Completed" {{ request('status') == 'MARIS Completed' ? 'selected' : '' }}>MARIS Completed</option>
                        </select>
                    </div>
                    <div class="filter-group filter-col-line form-group mb-2">
                        <label class="font-bold"><small>LINE</small></label>
                        <select name="line" class="form-control form-control-sm">
                            <option value="">Semua</option>
                            @foreach($lines as $l)
                                <option value="{{ $l }}" {{ request('line') == $l ? 'selected' : '' }}>{{ $l }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="filter-group filter-col-shift form-group mb-2">
                        <label class="font-bold"><small>SHIFT</small></label>
                        <select name="shift" class="form-control form-control-sm">
                            <option value="">Semua</option>
                            <option value="A" {{ request('shift') == 'A' ? 'selected' : '' }}>Shift A</option>
                            <option value="B" {{ request('shift') == 'B' ? 'selected' : '' }}>Shift B</option>
                            <option value="Non-Shift" {{ request('shift') == 'Non-Shift' ? 'selected' : '' }}>Non-Shift</option>
                        </select>
                    </div>
                    <div class="filter-group filter-col-date form-group mb-2">
                        <label class="font-bold"><small>DARI TANGGAL</small></label>
                        <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control form-control-sm">
                    </div>
                    <div class="filter-group filter-col-date form-group mb-2">
                        <label class="font-bold"><small>SAMPAI TANGGAL</small></label>
                        <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control form-control-sm">
                    </div>
                    <div class="filter-group filter-col-btn form-group mb-2">
                        <button type="submit" id="btn-search-submit" class="btn btn-sm btn-primary font-bold" title="Cari Tiket"><i class="fa fa-search"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Data Tiket -->
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h5>Daftar Tiket (<span id="total-ticket-count">Total: {{ $tickets->total() }} Data</span>)</h5>
            </div>
            <div class="ibox-content" id="monitoring-table-container">
                @include('monitoring.partials.table', ['tickets' => $tickets])
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    let debounceTimer = null;
    const filterForm = $('#monitoring-filter-form');
    const tableContainer = $('#monitoring-table-container');
    const totalCountSpan = $('#total-ticket-count');
    const resetContainer = $('#reset-filter-container');
    const searchInput = $('#search-ticket-input');
    const submitBtn = $('#btn-search-submit');

    function fetchFilteredData(url = filterForm.attr('action')) {
        // Tampilkan indikator loading halus tanpa mengganggu tata letak
        tableContainer.css('opacity', '0.5');
        submitBtn.html('<i class="fa fa-spinner fa-spin"></i>');

        const formData = filterForm.serialize();

        $.ajax({
            url: url,
            type: 'GET',
            data: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            success: function(res) {
                tableContainer.html(res.html).css('opacity', '1');
                totalCountSpan.text('Total: ' + res.total + ' Data');
                
                if (res.has_filter) {
                    resetContainer.fadeIn(200);
                } else {
                    resetContainer.fadeOut(200);
                }
                submitBtn.html('<i class="fa fa-search"></i>');

                // Sinkronkan URL browser tanpa reload halaman (agar jika di-refresh filter tetap aktif)
                const baseUrl = url.split('?')[0];
                const newUrl = formData ? (baseUrl + '?' + formData) : baseUrl;
                window.history.replaceState({ path: newUrl }, '', newUrl);
            },
            error: function(xhr) {
                tableContainer.css('opacity', '1');
                submitBtn.html('<i class="fa fa-search"></i>');
                console.error('Filter AJAX error:', xhr);
            }
        });
    }

    // 1. Live search saat mengetik, copy-paste, atau hapus teks (Debounce 300ms)
    searchInput.on('input paste keyup', function(e) {
        if (e.which === 13) {
            e.preventDefault();
            clearTimeout(debounceTimer);
            fetchFilteredData();
            return;
        }
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(function() {
            fetchFilteredData();
        }, 300);
    });

    // 2. Filter otomatis saat dropdown atau tanggal dipilih
    filterForm.find('select, input[type="date"]').on('change', function() {
        clearTimeout(debounceTimer);
        fetchFilteredData();
    });

    // 3. Tangani submit form (klik tombol cari atau tekan Enter) tanpa reload
    filterForm.on('submit', function(e) {
        e.preventDefault();
        clearTimeout(debounceTimer);
        fetchFilteredData();
    });

    // 4. Paginasi AJAX tanpa reload halaman
    $(document).on('click', '#monitoring-pagination .pagination a', function(e) {
        e.preventDefault();
        const pageUrl = $(this).attr('href');
        if (pageUrl) {
            fetchFilteredData(pageUrl);
        }
    });

    // 5. Reset Filter via AJAX
    $(document).on('click', '#btn-reset-filter', function(e) {
        e.preventDefault();
        filterForm[0].reset();
        searchInput.val('');
        filterForm.find('select').val('');
        filterForm.find('input[type="date"]').val('');
        fetchFilteredData(filterForm.attr('action'));
    });
});
</script>
@endpush
