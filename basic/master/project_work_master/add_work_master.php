<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../new_header.php');

error_reporting(E_ALL);
 ini_set('display_errors', 1);

$sessionid = (int)$_SESSION['ERP_SESS_ID'];


$edit_id = filter_input(INPUT_GET, 'edit_id', FILTER_VALIDATE_INT);
if (!$edit_id) {
    $edit_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
}
$edit_id = ($edit_id && $edit_id > 0) ? (int)$edit_id : 0;
$is_edit = $edit_id > 0;

function esc($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$orgOptions = [];
$projectOptions = [];
$materialOptions = [];

/* Load all organisations directly from prj_organisation. */
$orgQuery = mysqli_query($con, "
    SELECT id, organisation, org_type
    FROM prj_organisation
    ORDER BY organisation ASC
");
if (!$orgQuery) {
    die('Organisation query failed: ' . mysqli_error($con));
}
while ($row = mysqli_fetch_assoc($orgQuery)) {
    $orgOptions[] = $row;
}

/*
 * Load projects directly from prj_project.
 * ptype_org is matched against the organisation ID, organisation name,
 * or organisation type because its declared type is varchar(250).
 */
$projectQuery = mysqli_query($con, "
    SELECT DISTINCT
        p.id,
        p.pname,
        p.ptype_org,
        o.id AS org_id,
        o.organisation
    FROM prj_project p
    LEFT JOIN prj_organisation o
      ON (
          TRIM(p.ptype_org) = CAST(o.id AS CHAR)
          OR LOWER(TRIM(p.ptype_org)) = LOWER(TRIM(o.organisation))
          OR LOWER(TRIM(p.ptype_org)) = LOWER(TRIM(o.org_type))
      )
    ORDER BY p.pname ASC, o.organisation ASC
");
if (!$projectQuery) {
    die('Project query failed: ' . mysqli_error($con));
}
while ($row = mysqli_fetch_assoc($projectQuery)) {
    $projectOptions[] = $row;
}

$selectedProjectId = !empty($projectOptions)
    ? (int)$projectOptions[0]['id']
    : '';

$materialQuery = mysqli_query($con, "
    SELECT DISTINCT
        pm.id,
        pm.material_name,
        pm.uom,
        pm.hsn_code
    FROM prj_material pm
    INNER JOIN prj_category c
        ON pm.category_id = c.id
    WHERE UPPER(TRIM(c.name)) = 'VIRTUAL'
      AND UPPER(TRIM(c.code)) = 'V'
      AND pm.material_name IS NOT NULL
      AND TRIM(pm.material_name) <> ''
    ORDER BY pm.material_name ASC
");

if ($materialQuery) {
    while ($row = mysqli_fetch_assoc($materialQuery)) {
        $materialOptions[] = $row;
    }
}


?>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">

<title><?= $is_edit ? 'Update' : 'Add' ?> Project Work Material</title>

<style>
.page-heading {
    margin: 5px 0 15px;
    padding: 10px;
    text-align: center;
    background: #dff0d8;
    border-radius: 4px;
}

.top-details {
    border: 1px solid #ddd;
    border-radius: 5px;
    padding: 18px;
    margin-bottom: 20px;
    background: #fff;
}

.top-details label {
    font-weight: 600;
    margin-bottom: 7px;
}

.section-heading {
    font-size: 15px;
    font-weight: 600;
    margin-bottom: 15px;
}

#requestTable th {
    background: #f5f5f5;
    vertical-align: middle;
    white-space: nowrap;
}

#requestTable td {
    vertical-align: middle;
}

#requestTable input,
#requestTable select {
    min-width: 100px;
}

/* Select2 searchable dropdown styling */
.select2-container { width: 100% !important; }
.select2-container--default .select2-selection--single {
    height: 34px; border: 1px solid #ccc; border-radius: 4px;
}
.select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 32px; padding-left: 12px; padding-right: 30px; color: #555;
}
.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 32px; right: 5px;
}
.select2-container--default.select2-container--focus .select2-selection--single,
.select2-container--default.select2-container--open .select2-selection--single {
    border-color: #66afe9; outline: 0;
    box-shadow: inset 0 1px 1px rgba(0,0,0,.075), 0 0 8px rgba(102,175,233,.6);
}
#requestTable .select2-container { min-width: 180px; }

#requestTable .action-buttons {
    width: 110px;
    min-width: 110px;
    text-align: center;
    white-space: nowrap;
}

.action-buttons .btn {
    width: 27px;
    height: 27px;
    padding: 3px;
    font-size: 12px;
    line-height: 19px;
    margin: 0 1px;
}

.submit-area {
    margin-top: 20px;
}
</style>

<div id="page-wrapper">
    <section class="top-sec" id="pageContent">

        <div class="row">
            <div class="col-lg-12">
                <h4 class="page-heading">
                    <?= $is_edit ? 'Edit' : 'Add' ?> Project Work Material

                    <span class="pull-right">
                        <a href="javascript:history.back()">
                            <i class="fa-lg fa-duotone fa-square-left"></i>
                        </a>
                    </span>
                </h4>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">

                <div class="panel panel-default">
                    <div class="panel-body">

                        <form id="masterForm" method="post">

                            <div class="top-details">

                                <div class="section-heading">
                                    Project Details
                                </div>

                                <div class="row">

                                    <div class="col-md-4 col-sm-6">
                                        <div class="form-group">
                                            <label for="pid">Project *</label>
                                            <select id="pid" class="form-control project-select" >
                                                <option value="">Select Project</option>
                                                <?php foreach ($projectOptions as $project) { ?>
                                                    <option
                                                        value="<?= (int)$project['id'] ?>"
                                                        data-org-id="<?= (int)$project['org_id'] ?>"
                                                        data-org-name="<?= esc($project['organisation']) ?>"
                                                        data-ptype-org="<?= esc($project['ptype_org']) ?>"
                                                    ><?= esc($project['pname']) ?></option>
                                                <?php } ?>
                                            </select>
                                            <input type="hidden" name="pid" id="project_id" value="">
                                        </div>
                                    </div>

                                    <div class="col-md-4 col-sm-6">
                                        <div class="form-group">
                                            <label for="org">Organisation *</label>
                                            <select id="org" class="form-control" >
                                                <option value="">Select Project First</option>
                                            </select>
                                            <input type="hidden" name="org" id="org_id" value="">
                                        </div>
                                    </div>

                                    <div class="col-md-4 col-sm-12">
                                        <div class="form-group">
                                            <label for="remark">Remark *</label>

                                            <textarea
                                                name="remark"
                                                id="remark"
                                                class="form-control"
                                                rows="2"
                                                placeholder="Enter Remark"
                                                required
                                            ></textarea>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <div class="section-heading">
                                Virtual Material Details
                            </div>

                            <div class="table-responsive">

                                <table
                                    class="table table-bordered table-striped"
                                    id="requestTable"
                                >
                                    <thead>
                                        <tr>
                                            <th>Material</th>
                                            <th>Alias</th>
                                            <th>Master UOM</th>
                                            <th>HSN Code</th>
                                            <th class="action-buttons">Action</th>
                                        </tr>
                                    </thead>

                                    <tbody id="requestRows">

                                        <tr class="request-row">

                                            <td>
                                                <select
                                                    name="mtrl[]"
                                                    class="form-control material-select"
                                                    required
                                                >
                                                    <option value="">
                                                        Select Virtual Material
                                                    </option>

                                                    <?php foreach ($materialOptions as $material) { ?>
                                                        <option
                                                            value="<?= (int)$material['id'] ?>"
                                                            data-material="<?= esc($material['material_name']) ?>"
                                                            data-uom="<?= esc($material['uom']) ?>"
                                                            data-hsn="<?= esc($material['hsn_code']) ?>"
                                                        >
                                                            <?= esc($material['material_name']) ?>
                                                        </option>
                                                    <?php } ?>
                                                </select>
                                            </td>

                                            <td>
                                                <input
                                                    type="text"
                                                    name="alias[]"
                                                    class="form-control alias-input"
                                                    placeholder="Enter Alias"
                                                    required
                                                >
                                            </td>

                                            <td>
                                                <input
                                                    type="text"
                                                    name="uom[]"
                                                    class="form-control uom-input"
                                                    placeholder="Enter UOM"
                                                    required
                                                >
                                            </td>

                                            <td>
                                                <input
                                                    type="text"
                                                    name="hsn_code[]"
                                                    class="form-control hsn-input"
                                                    placeholder="Enter HSN Code"
                                                    required
                                                >
                                            </td>

                                            <td class="action-buttons">

                                                <button
                                                    type="button"
                                                    class="btn btn-success add-row"
                                                    title="Add material row"
                                                >
                                                    <i class="fa fa-plus"></i>
                                                </button>

                                               
                                                <button
                                                    type="button"
                                                    class="btn btn-danger remove-row"
                                                    title="Remove material row"
                                                    style="display:none;"
                                                >
                                                    <i class="fa fa-minus"></i>
                                                </button>

                                            </td>

                                        </tr>

                                    </tbody>
                                </table>

                            </div>

                            <!-- Hidden row template: disabled so it is never submitted with the form. -->
                            <div id="requestRowsTemplate" style="display:none;" aria-hidden="true">
                                <table><tbody>
                                    <tr class="request-row">
                                        <td>
                                            <select name="mtrl[]" class="form-control material-select" disabled>
                                                <option value="">Select Virtual Material</option>
                                                <?php foreach ($materialOptions as $material) { ?>
                                                    <option value="<?= (int)$material['id'] ?>"
                                                        data-material="<?= esc($material['material_name']) ?>"
                                                        data-uom="<?= esc($material['uom']) ?>"
                                                        data-hsn="<?= esc($material['hsn_code']) ?>"><?= esc($material['material_name']) ?></option>
                                                <?php } ?>
                                            </select>
                                        </td>
                                        <td><input type="text" name="alias[]" class="form-control alias-input" disabled></td>
                                        <td><input type="text" name="uom[]" class="form-control uom-input" disabled></td>
                                        <td><input type="text" name="hsn_code[]" class="form-control hsn-input" disabled></td>
                                        <td class="action-buttons">
                                            <button type="button" class="btn btn-success add-row" title="Add material row"><i class="fa fa-plus"></i></button>
                                            <button type="button" class="btn btn-danger remove-row" title="Remove material row" style="display:none;"><i class="fa fa-minus"></i></button>
                                        </td>
                                    </tr>
                                </tbody></table>
                            </div>

                            <div class="text-right submit-area">

                                <button type="submit" id="submitBtn" class="btn btn-success">
                                <i class="fa fa-save"></i>
                                <?= (!empty($is_edit)) ? 'Update All' : 'Submit All' ?>
                                </button>

                                <button
                                    type="reset"
                                    id="resetBtn"
                                    class="btn btn-warning"
                                >
                                    Reset
                                </button>

                            </div>

                        </form>

                        <div id="responseMessage" style="margin-top:15px;"></div>

                    </div>
                </div>

            </div>
        </div>

    </section>
</div>

<?php require_once('../../new_footer.php'); ?>

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function () {

    var editId = <?= (int)$edit_id ?>;

    // Apply Select2 to existing dropdowns and dynamically added material rows.
    function initialiseSelect2($scope) {
        if (!$.fn.select2) {
            console.error('Select2 library is not loaded.');
            return;
        }
        $scope.find('select.select2-dropdown').each(function () {
            if (!$(this).hasClass('select2-hidden-accessible')) {
                var isMaterialDropdown = $(this).hasClass('material-select');

                var $select = $(this);

                $select.select2({
                    width: '100%',
                    placeholder: $select.data('placeholder') || 'Select an option',
                    allowClear: true,
                    tags: isMaterialDropdown,
                    dropdownParent: isMaterialDropdown ? $('body') : undefined,
                    createTag: isMaterialDropdown ? function (params) {
                        var term = $.trim(params.term || '');

                        if (!term) {
                            return null;
                        }

                        return {
                            id: 'new:' + term,
                            text: term,
                            newTag: true
                        };
                    } : undefined
                });

                // Force ONLY the Material dropdown to open below its field.
                if (isMaterialDropdown) {
                    $select.off('select2:open.forceMaterialBelow')
                        .on('select2:open.forceMaterialBelow', function () {
                            var $currentSelect = $(this);

                            function positionMaterialDropdownBelow() {
                                var select2Instance = $currentSelect.data('select2');
                                if (!select2Instance || !select2Instance.dropdown) return;

                                var $selection = select2Instance.$container;
                                var $dropdownContainer = select2Instance.dropdown.$dropdownContainer;
                                if (!$selection || !$dropdownContainer || !$dropdownContainer.length) return;

                                var selectionOffset = $selection.offset();
                                if (!selectionOffset) return;

                                // Select2 appends this container to BODY; use document coordinates.
                                $dropdownContainer.css({
                                    position: 'absolute',
                                    bottom: 'auto',
                                    zIndex: 99999
                                });
                                $dropdownContainer.offset({
                                    top: selectionOffset.top + $selection.outerHeight(),
                                    left: selectionOffset.left
                                });
                                $dropdownContainer.css('width', $selection.outerWidth());

                                $dropdownContainer.find('.select2-dropdown')
                                    .removeClass('select2-dropdown--above')
                                    .addClass('select2-dropdown--below');

                                $selection
                                    .removeClass('select2-container--above')
                                    .addClass('select2-container--below');
                            }

                            // Run after Select2's own automatic above/below positioning.
                            setTimeout(positionMaterialDropdownBelow, 0);
                            setTimeout(positionMaterialDropdownBelow, 30);
                        });
                }
            }
        });
    }

    /*
     * Hide materials already selected in other visible rows.
     * The hidden template keeps the complete list so an item becomes
     * available again if its unsaved row is removed or its selection cleared.
     */
    function refreshMaterialDropdowns() {
        var $templateSelect = $('#requestRowsTemplate .material-select').first();
        if (!$templateSelect.length) return;

        var allOptions = $templateSelect.find('option').clone();
        var $selects = $('#requestRows .material-select');

        $selects.each(function () {
            var currentSelect = this;
            var currentValue = String($(currentSelect).val() || '');
            var usedByOtherRows = {};

            $selects.not(currentSelect).each(function () {
                var value = String($(this).val() || '');
                if (value) usedByOtherRows[value] = true;
            });

            var $select = $(currentSelect);
            var $currentOption = $select.find('option:selected').clone();
            $select.empty();

            allOptions.each(function () {
                var value = String(this.value || '');
                if (value && usedByOtherRows[value]) return;
                $select.append($(this).clone());
            });

            if (currentValue && !$select.find('option').filter(function () {
                return String(this.value) === currentValue;
            }).length && $currentOption.length) {
                $select.append($currentOption);
            }

            $select.val(currentValue);
            if ($select.hasClass('select2-hidden-accessible')) {
                $select.trigger('change.select2');
            }
        });
    }


    $('#pid, #org').addClass('select2-dropdown');
    $('#requestRows .material-select').addClass('select2-dropdown');
    initialiseSelect2($(document));

    function setOrganisationFromProject(selectedProjectId) {
        var $project = $('#pid');
        if (selectedProjectId) {
            $project.val(String(selectedProjectId)).trigger('change.select2');
        }

        var projectId = String($project.val() || '');
        var $selected = $project.find('option:selected');
        var orgId = String($selected.attr('data-org-id') || '');
        var orgName = String($selected.attr('data-org-name') || '');

        $('#project_id').val(projectId);
        var $org = $('#org');
        $org.empty();

        if (projectId && orgId && orgName) {
            $org.append($('<option>', {
                value: orgId,
                text: orgName,
                selected: true
            }));
            $('#org_id').val(orgId);
            $org.trigger('change.select2');
        } else {
            $org.append($('<option>', {
                value: '',
                text: projectId ? 'Organisation mapping not found' : 'Select Project First'
            }));
            $('#org_id').val('');
            $org.trigger('change.select2');
        }
    }

    $('#pid').on('change', function () {
        setOrganisationFromProject();
    });

    // Load saved request details when the page is opened in edit mode.
    if (editId > 0) {
        $.ajax({
            url: 'prj_work_master_ajax.php',
            type: 'POST',
            dataType: 'json',
            data: { action: 'load_request', request_id: editId },
            success: function (response) {
                if (!response.success) {
                    $('#responseMessage').html('<div class="alert alert-danger"></div>');
                    $('#responseMessage .alert').text(response.message || 'Unable to load request.');
                    return;
                }

                var request = response.request || {};
                var materials = response.materials || [];
                $('#remark').val(request.remark || '');
                if (request.project_id) {
                    setOrganisationFromProject(String(request.project_id));
                    if (request.org_id && String(request.org_id) !== String($('#org_id').val())) {
                        var savedOrgId = String(request.org_id);
                        var savedOrgName = request.organisation || ('Organisation ID ' + savedOrgId);
                        $('#org').empty().append($('<option>', {
                            value: savedOrgId,
                            text: savedOrgName,
                            selected: true
                        }));
                        $('#org_id').val(savedOrgId);
                    }
                }

                var $tbody = $('#requestRows');
                $tbody.empty();

                if (!materials.length) {
                    materials = [{ material_id: '', alias: '', uom: '', hsn_code: '' }];
                }

                $.each(materials, function (index, item) {
                    var $row = $('#requestRowsTemplate .request-row').first().clone(false);
                    // Enable cloned controls; the hidden template itself stays disabled.
                    $row.find('select, input').prop('disabled', false);
                    $row.find('.material-select, .alias-input, .uom-input, .hsn-input').prop('required', true);
                    $row.find('.material-select').val(String(item.material_id || ''));
                    $row.find('.alias-input').val(item.alias || '');
                    $row.find('.uom-input').val(item.uom || '');
                    $row.find('.hsn-input').val(item.hsn_code || '');
                    // Existing saved material mappings cannot be removed.
                    $row.attr('data-existing-material', '1');
                    if (index === 0) {
                        $row.find('.add-row').show();
                    } else {
                        $row.find('.add-row').remove();
                    }
                    $row.find('.remove-row').hide();
                    $tbody.append($row);
                    $row.find('.material-select').addClass('select2-dropdown');
                    initialiseSelect2($row);
                    $row.find('.material-select').val(String(item.material_id || '')).trigger('change.select2');
                });

                // Keep saved materials in their own rows, but remove them
                // from the choices offered by every other row.
                refreshMaterialDropdowns();
            },
            error: function (xhr) {
                console.error(xhr.responseText);
                $('#responseMessage').html('<div class="alert alert-danger">Unable to load request. Check the AJAX endpoint.</div>');
            }
        });
    }

    // Organisation is populated automatically from the selected project.
    setOrganisationFromProject();

   $('#requestRows').on('change', '.material-select', function () {

    var currentSelect = this;
    var selectedMaterial = $(this).val();
    var duplicate = false;

    var $row = $(currentSelect).closest('tr');

    if (!selectedMaterial) {
        $row.find('.alias-input').val('');
        $row.find('.uom-input').val('');
        $row.find('.hsn-input').val('');
        return;
    }

    var isNewMaterial = String(selectedMaterial).indexOf('new:') === 0;
    var materialKey = isNewMaterial
        ? String(selectedMaterial).substring(4).trim().toLowerCase()
        : String(selectedMaterial);

    $('#requestRows .material-select').not(currentSelect).each(function () {
        var otherValue = String($(this).val() || '');
        if (!otherValue) {
            return;
        }

        var otherIsNew = otherValue.indexOf('new:') === 0;
        var otherKey = otherIsNew
            ? otherValue.substring(4).trim().toLowerCase()
            : otherValue;

        if (otherKey === materialKey) {
            duplicate = true;
            return false;
        }
    });

    if (duplicate) {
        alert('This material is already selected. Please select another material.');
        $(currentSelect).val(null).trigger('change.select2');
        $row.find('.alias-input, .uom-input, .hsn-input').val('');
        refreshMaterialDropdowns();
        return;
    }

    if (isNewMaterial) {
        var typedMaterialName = String(selectedMaterial).substring(4).trim();
        $row.find('.alias-input').val(typedMaterialName);
        $row.find('.uom-input').val('');
        $row.find('.hsn-input').val('');
        refreshMaterialDropdowns();
        return;
    }

    if (duplicate) {
        alert('This material is already selected. Please select another material.');

        $(currentSelect).val('');

        $row.find('.alias-input').val('');
        $row.find('.uom-input').val('');
        $row.find('.hsn-input').val('');
        refreshMaterialDropdowns();

        return;
    }

    var $option = $(currentSelect).find('option:selected');

    $row.find('.alias-input').val($option.attr('data-material') || '');
    $row.find('.uom-input').val($option.attr('data-uom') || '');
    $row.find('.hsn-input').val($option.attr('data-hsn') || '');
    refreshMaterialDropdowns();
});

    // Add another material row. Use a class so cloned rows never duplicate an ID.
    $('#requestRows').on('click', '.add-row', function () {
        var $newRow = $('#requestRowsTemplate .request-row').first().clone(false);
        // Enable only the visible cloned row, never the hidden template.
        $newRow.find('select, input').prop('disabled', false);
        $newRow.find('.material-select, .alias-input, .uom-input, .hsn-input').prop('required', true);
        $newRow.removeAttr('data-existing-material');
        $newRow.find('input').val('');
        $newRow.find('select').val('');
        $newRow.find('.add-row').remove();
        $newRow.find('.remove-row').show();
        $('#requestRows').append($newRow);
        $newRow.find('.material-select').addClass('select2-dropdown');
        initialiseSelect2($newRow);
        refreshMaterialDropdowns();
    });

    $('#requestRows').on('click', '.remove-row', function () {
        var $row = $(this).closest('tr');

        // Only unsaved rows added during the current session may be removed.
        if ($row.attr('data-existing-material') === '1') {
            alert('Existing materials cannot be deleted.');
            return;
        }

        if ($('#requestRows .request-row').length > 1) {
            $row.remove();
            refreshMaterialDropdowns();
        } else {
            alert('At least one material row is required.');
        }
    });


    $('#masterForm').on('submit', function (e) {

        e.preventDefault();

        var form = this;

        // Validate visible material rows explicitly and identify the exact row.
        var invalidRow = 0;
        $('#requestRows .request-row').each(function (index) {
            var $row = $(this);
            var material = $row.find('.material-select').val();
            var alias = $.trim($row.find('.alias-input').val() || '');
            var uom = $.trim($row.find('.uom-input').val() || '');
            var hsn = $.trim($row.find('.hsn-input').val() || '');

            if (!material || !alias || !uom || !hsn) {
                invalidRow = index + 1;
                return false;
            }
        });

        if (invalidRow) {
            alert('Please check Material, Alias, UOM and HSN Code in row ' + invalidRow + '. Select a material to auto-fill Alias, UOM and HSN Code.');
            var $badRow = $('#requestRows .request-row').eq(invalidRow - 1);
            $badRow.find('.material-select').trigger('focus');
            return;
        }

        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        var $button = $('#submitBtn');

        $button.prop('disabled', true).text('Saving...');
        $('#responseMessage').empty();

        $.ajax({
            url: 'prj_work_master_ajax.php',
            type: 'POST',
            data: $(form).serialize()
            + '&save_requests=1'
            + '&edit_id=<?= (int)$edit_id ?>',
                    dataType: 'json',

            success: function (response) {

                if (response.success) {

                    $('#responseMessage').html(
                        '<div class="alert alert-success">' +
                        $('<div>').text(response.message).html() +
                        '</div>'
                    );

                    alert(response.message);

                    window.location.href = 'prj_work_master.php';

                } else {

                    $('#responseMessage').html(
                        '<div class="alert alert-danger">' +
                        $('<div>').text(
                            response.message || 'Unable to save records.'
                        ).html() +
                        '</div>'
                    );
                }
            },

            error: function (xhr) {

                var message = 'Unable to save records. Check the AJAX PHP file.';

                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                }

                $('#responseMessage').html(
                    '<div class="alert alert-danger">' +
                    $('<div>').text(message).html() +
                    '</div>'
                );

                console.error(xhr.responseText);
            },

           complete: function () {
        $button.prop('disabled', false).html(
        <?= json_encode(
            $is_edit
                ? '<i class="fa fa-save"></i> Update All'
                : '<i class="fa fa-save"></i> Submit All'
        ) ?>
    );
}
        });
    });

    $('#resetBtn').on('click', function () {

        setTimeout(function () {

            $('#requestRows .request-row:not(:first)').remove();

            var $firstRow = $('#requestRows .request-row:first');

            $firstRow.find('input').val('');
            $firstRow.find('select').prop('selectedIndex', 0).trigger('change.select2');
            refreshMaterialDropdowns();

            $('#pid').val('').trigger('change.select2');
            setOrganisationFromProject();

            $('#responseMessage').empty();

        }, 0);
    });

});
</script>
