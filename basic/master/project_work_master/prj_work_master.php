<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../new_header.php');
 include_once('../../approvalmatrixfunction.php'); /// dynamic approval

// error_reporting(E_ALL);
//  ini_set('display_errors', 1);

$sessionid = (int)$_SESSION['ERP_SESS_ID'];

function wmEsc($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$materialQuery = mysqli_query($con, "
    SELECT p.id, p.pname
    FROM prj_project p
    ORDER BY p.pname ASC
");

$organisationQuery = mysqli_query($con, "
    SELECT id, organisation
    FROM prj_organisation
    ORDER BY organisation ASC
");

$uomQuery = mysqli_query($con, "
    SELECT DISTINCT uom
    FROM prj_work_material
    WHERE uom IS NOT NULL AND uom <> ''
    ORDER BY uom
");

$hsnQuery = mysqli_query($con, "
    SELECT DISTINCT hsn_code
    FROM prj_work_material
    WHERE hsn_code IS NOT NULL AND hsn_code <> ''
    ORDER BY hsn_code
");
?>

<title>Work Master List</title>

<style>
.toggles {
    display: flex;
    flex-direction: column;
    position: absolute;
    background: #efefef;
    min-width: 200px;
    padding: 10px 20px;
    border-radius: 10px;
    right: 0;
    box-shadow: 0 10px 20px -10px rgba(0,0,0,.1);
}
.table_column_filter {
    right: 0;
    padding: 0;
    position: absolute;
    z-index: 9999;
    display: none;
}
.table_column_filter.open {
    display: block;
}
.table_column_filter .toggles input {
    margin-right: 10px;
}
.table_column_filter .toggles span {
    font-size: 12px;
}
.pagination > li {
    float: left;
    list-style-type: none;
    cursor: pointer;
}
#listing_tableID th {
    white-space: nowrap;
}
@media (min-width:320px) and (max-width:480px) {
    #listing_tableID thead {
        position: sticky;
        top: 0;
        z-index: 999;
        background: #f9f9f9;
    }
    .top-sec {
        margin-top: 30%;
    }
}
</style>

<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success my-1 p-1 text-center">
                    Work Master List
                </h4>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12 col-md-12">
                <div class="panel tabbed-panel panel-info mt-1">

                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 px-2">
                           
                        </div>

                        <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1">
                                <a class="btn btn-social-icon" title="Download PDF"
                                   onclick="download_excelpdf(1)">
                                    <i class="fa-solid fa-file-pdf" style="color:#c12f2f;"></i>
                                </a>

                                <a class="btn btn-social-icon" title="Download Excel"
                                   onclick="download_excelpdf(2)">
                                    <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color:#28c76f;"></i>
                                </a>

                                <a class="btn btn-social-icon" title="Download Excel All"
                                   onclick="download_excelpdf(3)">
                                    <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color:#28c76f;"></i>
                                </a>

                                <a href="add_work_master.php"
                                   class="btn btn-primary btn-xs fw-bolder">
                                    Add Work Master
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="tab-content">
                        <div class="panel-heading clearfix p-0">
                            <div class="form-row wm-filter-row">

                                <!-- 1. From Date -->
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <input type="date" id="from_date" class="form-control" title="From Date" aria-label="From Date">
                                    </div>
                                </div>

                                <!-- 2. To Date -->
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <input type="date" id="to_date" class="form-control" title="To Date" aria-label="To Date">
                                    </div>
                                </div>

                                <!-- 3. Organisation -->
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select id="org_id" class="form-control select2">
                                            <option value="">--Select Organisation--</option>
                                            <?php
                                            if ($organisationQuery) {
                                                while ($orgRow = mysqli_fetch_assoc($organisationQuery)) {
                                            ?>
                                                <option value="<?= wmEsc($orgRow['id']) ?>">
                                                    <?= wmEsc($orgRow['organisation']) ?>
                                                </option>
                                            <?php
                                                }
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <!-- 4. Project -->
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select id="hsn" class="form-control select2">
                                            <option value="">--Select Project--</option>
                                            <?php
                                            if ($materialQuery) {
                                                while ($row = mysqli_fetch_assoc($materialQuery)) {
                                            ?>
                                                <option value="<?= wmEsc($row['pname']) ?>">
                                                    <?= wmEsc($row['pname']) ?>
                                                </option>
                                            <?php
                                                }
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select id="createby" class="form-control select2">
                                            <option value="">--- Select Created By ---</option>
                                            <?= getallEmployeeselectOption($con) ?>
                                        </select>
                                    </div>
                                </div>


                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="input-group mb-1 custom-search-form">
                                        <input type="text"
                                               class="form-control"
                                               id="search_input_all"
                                               placeholder="Search..."
                                               autocomplete="off">

                                        <span class="input-group-btn">
                                            <button class="btn btn-primary"
                                                    type="button"
                                                    onclick="load_data('',0)">
                                                <i class="fa fa-search"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>

                                <!-- Records per page dropdown (after Search) -->
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select id="page_limit" class="form-control" aria-label="Records per page" title="Records per page">
                                            <option value="10" selected>10</option>
                                            <option value="25">25</option>
                                            <option value="50">50</option>
                                            <option value="100">100</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-2 col-md-4 col-sm-4 col-xs-4">
                                    <div class="pull-right">
                                        <a class="btn btn-bitbucket mr-2 pull-left"
                                           id="refresh"
                                           title="Refresh">
                                            <i class="fa-duotone fa-arrows-rotate"></i>
                                        </a>

                                        <span class="pull-left table_filtericon"
                                              style="width:fit-content;margin-left:auto;display:block;cursor:pointer;">
                                            <i class="fa fa-filter btn btn-success form-control"></i>
                                        </span>

                                        <div class="table_column_filter">
                                            <div class="toggles">
                                                <label>
                                                    <input type="checkbox" value="all" checked>
                                                    <span>All</span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="panel-body p-0" id="resultDetails">
                        <div class="tab-content">
                            <div class="tab-pane fade active in" id="tab-info-1">
                                <div class="table-responsive">
                                    <table class="table table-bordered w-100" id="listing_tableID">
                                        <thead class="bg-dark">
                                            <tr>
                                                <th id="x.id" class="text-center sorting">Sl.NO</th>
                                                <th id="x.project" class="text-center sorting">Project</th>
                                                <th id="x.orgnisation" class="text-center sorting">Organisation</th>
                                                <th id="x.created_by" class="text-center sorting">Created By</th>
                                                <th id="x.created_on" class="text-center sorting">Creation On</th>
                                                <th id="x.remark" class="text-center sorting">Remark</th>
                                                <th class="text-center">Operations</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td colspan="7" class="text-center">Loading records...</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div id="rows_count"></div>
                    </div>

                </div>
            </div>
        </div>
    </section>
</div>

<?php require_once('../../new_footer.php'); ?>

<script>
$(document).ready(function () {
    'use strict';

    let currentSort = '';
    let currentOrder = 'desc';
    let searchTimer = null;
    let requestNumber = 0;

    function getFilterValues() {
        return {
            org_id: $('#org_id').val() || '',
            project: $('#hsn').val() || '',
            createby: $('#createby').val() || '',
            from_dt: $('#from_date').val() || '',
            to_dt: $('#to_date').val() || '',
            searchall: $('#search_input_all').val() || ''
        };
    }

    window.load_data = function (current = 1, start = 0) {
        const filters = getFilterValues();

        const params = {
            action: 'work_master_list',
            page: parseInt(current, 10) || 1,
            start: parseInt(start, 10) || 0,
            limit: parseInt($('#page_limit').val(), 10) || 10,
            org_id: filters.org_id,
            project: filters.project,
            createby: filters.createby,
            from_dt: filters.from_dt,
            to_dt: filters.to_dt,
            searchall: filters.searchall,
            col: currentSort,
            ord: currentOrder
        };

        console.log('[Work Master] Selected filters:', filters);

        const thisRequest = ++requestNumber;

        $('#listing_tableID tbody').html(
            '<tr><td colspan="7" class="text-center">Loading records...</td></tr>'
        );

        $.ajax({
            url: 'prj_wrk_master_dh_ajax.php',
            type: 'POST',
            data: params,
            dataType: 'json',
            cache: false,

            success: function (response) {
                if (thisRequest !== requestNumber) return;

                console.log('[Work Master] List response:', response);

                if (response && typeof response.tbl !== 'undefined') {
                    $('#listing_tableID tbody').html(response.tbl);
                    $('#rows_count').html(response.pgHtml || '');
                } else {
                    $('#listing_tableID tbody').html(
                        '<tr><td colspan="7" class="text-center text-danger">Unexpected response from AJAX file.</td></tr>'
                    );
                    $('#rows_count').empty();
                }
            },

            error: function (xhr, status, error) {
                if (thisRequest !== requestNumber) return;

                console.error('[Work Master] AJAX error:', status, error, xhr.responseText);

                let message = 'Unable to load records. Check prj_wrk_master_dh_ajax.php.';
                try {
                    const response = JSON.parse(xhr.responseText);
                    if (response && response.message) message = response.message;
                } catch (e) {
                    if (xhr.responseText) console.error(xhr.responseText);
                }

                $('#listing_tableID tbody').html(
                    '<tr><td colspan="7" class="text-center text-danger"></td></tr>'
                );
                $('#listing_tableID tbody td').text(message);
                $('#rows_count').empty();
            }
        });
    };

    window.navPage = function (page) {
        window.load_data(parseInt(page, 10) || 1, 0);
    };

    $('#org_id, #hsn, #createby').on('change', function () {
        window.load_data(1, 0);
    });

    $('#from_date, #to_date').on('change', function () {
        const fromDate = $('#from_date').val();
        const toDate = $('#to_date').val();

        if (fromDate && toDate && fromDate > toDate) {
            alert('From Date cannot be later than To Date.');
            if (this.id === 'from_date') {
                $('#from_date').val('');
            } else {
                $('#to_date').val('');
            }
            return;
        }

        window.load_data(1, 0);
    });

    $('#search_input_all').on('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function () {
            window.load_data(1, 0);
        }, 300);
    });

    $('#page_limit').on('change', function () {
        window.load_data(1, 0);
    });

    $('#refresh').on('click', function (e) {
        e.preventDefault();

        // Trigger Select2's change event so the visible controls also reset.
        $('#org_id, #hsn, #createby').val('').trigger('change.select2');
        $('#from_date, #to_date, #search_input_all').val('');
        $('#page_limit').val('10');

        currentSort = '';
        currentOrder = 'desc';

        window.load_data(1, 0);
    });

    // Sorting
    $('#listing_tableID thead').on('click', 'th.sorting', function () {
        const col = $(this).attr('id');
        if (!col) return;

        currentOrder = (currentSort === col && currentOrder === 'asc') ? 'desc' : 'asc';
        currentSort = col;

        window.load_data(1, 0);
    });

    // Pagination links are recreated after every AJAX request.
    $('#rows_count').on('click', 'a[data-page]', function (e) {
        e.preventDefault();
        const page = parseInt($(this).attr('data-page'), 10);
        if (page > 0) window.navPage(page);
    });

    // Column visibility controls
    const columnNames = $('#listing_tableID thead th').map(function () {
        return $(this).text().trim();
    }).get();

    const $toggleBox = $('.table_column_filter .toggles');
    $toggleBox.find('label.column-toggle').remove();

    columnNames.forEach(function (name, index) {
        const safeName = $('<div>').text(name).html();
        $toggleBox.append(
            '<label class="column-toggle">' +
                '<input type="checkbox" value="' + index + '" checked>' +
                '<span>' + safeName + '</span>' +
            '</label>'
        );
    });

    $('.table_filtericon').on('click', function (e) {
        e.stopPropagation();
        $('.table_column_filter').toggleClass('open');
    });

    $('.table_column_filter').on('click', function (e) {
        e.stopPropagation();
    });

    $(document).on('click', function (e) {
        if (
            !$(e.target).closest('.table_column_filter').length &&
            !$(e.target).closest('.table_filtericon').length
        ) {
            $('.table_column_filter').removeClass('open');
        }
    });

    $('.table_column_filter').on('change', 'input[type="checkbox"]', function () {
        if ($(this).val() === 'all') {
            const checked = $(this).prop('checked');
            $('.table_column_filter input[type="checkbox"]').prop('checked', checked);
            $('#listing_tableID th, #listing_tableID td').toggle(checked);
            return;
        }

        const index = parseInt($(this).val(), 10);
        const checked = $(this).prop('checked');

        $('#listing_tableID tr').each(function () {
            $(this).children().eq(index).toggle(checked);
        });
    });

    // Export with exactly the same selected filter values.
    window.download_excelpdf = function (option) {
        const filters = getFilterValues();
        const params = new URLSearchParams(filters);

        let file;
        if (option === 1) {
            file = 'work_master_list_pdf.php';
        } else if (option === 2) {
            file = 'work_master_list_excel.php';
        } else {
            file = 'work_master_list_alexcel.php';
        }

        window.location.href = file + '?' + params.toString();
    };

    console.log('[Work Master] Page JavaScript initialized.');
    window.load_data(1, 0);
});
</script>
