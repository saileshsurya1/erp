<?php
require_once('../../auth.php');
require_once('../../config.php');

$row_id = $_POST['row_id'];
$habitat = mysqli_real_escape_string($con, $_POST['habitat']);
$prj_id = $_POST['prj_id'];
$subprj_id = $_POST['subprj_id'];
$dist_id = $_POST['dist_id'];
$blk_id = $_POST['blk_id'];
$gp_id = $_POST['gp_id'];
$vlg_id = $_POST['vlg_id'];

// Check if order data exists
$ab = mysqli_query($con, "SELECT COUNT(*) as cnt FROM prj_order x 
    INNER JOIN prj_order_details y ON x.unique_id = y.unique_id 
    WHERE x.project_name = '$prj_id' AND y.sp_name = '$subprj_id'");
$ab_fetch = mysqli_fetch_object($ab);
$has_order_data = $ab_fetch->cnt > 0;

// Get raised units data
if($has_order_data) {
    $check_query = "SELECT x.*, x.id as xid, x.unique_id as xunique, x.raise_unit, y.* 
        FROM main_prj_details x, main_prj y 
        WHERE x.p_id = y.id 
        AND y.project = '$prj_id' 
        AND y.sub_project = '$subprj_id' 
        AND x.block = '$blk_id' 
        AND x.dist = '$dist_id' 
        AND x.gp = '$gp_id' 
        AND x.vill = '$vlg_id' 
        AND x.habitat = '$habitat' 
        AND x.status = '1'";
} else {
    $check_query = "SELECT *, id as xid, present_date as date, habitatname as habitat 
        FROM main_prj_add 
        WHERE project_id = '$prj_id' 
        AND subprj_id = '$subprj_id' 
        AND did = '$dist_id' 
        AND bid = '$blk_id' 
        AND gid = '$gp_id' 
        AND vid = '$vlg_id' 
        AND habitatname = '$habitat' 
        AND status = '1'";
}

$table_result = mysqli_query($con, $check_query);

// Calculate totals for O&M trigger
$total_raised = 0;
$total_accepted = 0;

// Get total raised units
if($has_order_data) {
    $raise_query = mysqli_query($con, "SELECT SUM(raise_unit) as total FROM main_prj_details x, main_prj y 
        WHERE x.p_id = y.id AND y.project = '$prj_id' AND y.sub_project = '$subprj_id' 
        AND x.block = '$blk_id' AND x.dist = '$dist_id' AND x.gp = '$gp_id' 
        AND x.vill = '$vlg_id' AND x.habitat = '$habitat'");
    if($raise_obj = mysqli_fetch_object($raise_query)) {
        $total_raised = $raise_obj->total ? $raise_obj->total : 0;
    }
} else {
    $raise_query = mysqli_query($con, "SELECT raise_unit as total FROM main_prj_add 
        WHERE project_id = '$prj_id' AND subprj_id = '$subprj_id' 
        AND did = '$dist_id' AND bid = '$blk_id' AND gid = '$gp_id' 
        AND vid = '$vlg_id' AND habitatname = '$habitat' LIMIT 1");
    if($raise_obj = mysqli_fetch_object($raise_query)) {
        $total_raised = $raise_obj->total ? $raise_obj->total : 0;
    }
}

// Get total accepted units
if($has_order_data) {
    $accept_query = mysqli_query($con, "SELECT SUM(x.accept) as total FROM main_accept x
        JOIN main_prj_details z ON x.habitat = z.habitat AND x.unique_id = z.unique_id
        WHERE x.p_id = '$prj_id' AND x.s_id = '$subprj_id' 
        AND z.block = '$blk_id' AND z.dist = '$dist_id' AND z.gp = '$gp_id' 
        AND z.vill = '$vlg_id' AND x.habitat = '$habitat'");
} else {
    $accept_query = mysqli_query($con, "SELECT SUM(accept) as total FROM main_accept 
        WHERE p_id = '$prj_id' AND s_id = '$subprj_id' AND habitat = '$habitat'");
}

if($accept_obj = mysqli_fetch_object($accept_query)) {
    $total_accepted = $accept_obj->total ? $accept_obj->total : 0;
}

// Get project details
$prj_query = mysqli_query($con, "SELECT pname FROM prj_project WHERE id = '$prj_id'");
$prj_obj = mysqli_fetch_object($prj_query);
$prj_name = $prj_obj->pname;

$subprj_query = mysqli_query($con, "SELECT spname FROM prj_subproject WHERE id = '$subprj_id'");
$subprj_obj = mysqli_fetch_object($subprj_query);
$subprj_name = $subprj_obj->spname;
?>

<div class="modal-dialog modal-lg">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title">Accept Units - <?php echo $habitat; ?></h4>
        </div>
        <form name="accept" method="post" id="acceptForm_<?php echo $row_id; ?>">
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>SlNo</th>
                                <th>Date</th>
                                <th>Raised</th>
                                <th>Accepted</th>
                                <th>Reviewed</th>
                                <th>Accept</th>
                                <th>Review</th>
                                <th>Pending</th>
                                <th>Attachment</th>
                                <th>Comments</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if(mysqli_num_rows($table_result) > 0) {
                                $a = 1;
                                while($ftch_data = mysqli_fetch_object($table_result)) {
                                    $date = $has_order_data ? $ftch_data->date : $ftch_data->present_date;
                                    $unique_id = isset($ftch_data->xunique) ? $ftch_data->xunique : '';
                                    $raise_unit = $ftch_data->raise_unit;
                                    
                                    // Get accepted and reviewed counts for this specific row
                                    if($has_order_data && $unique_id) {
                                        $accept_q = mysqli_query($con, "SELECT SUM(accept) as sum_accept, SUM(review) as sum_review 
                                            FROM main_accept 
                                            WHERE p_id = '$prj_id' AND s_id = '$subprj_id' 
                                            AND habitat = '$habitat' AND raise_date = '$date' 
                                            AND unique_id = '$unique_id'");
                                    } else {
                                        $accept_q = mysqli_query($con, "SELECT SUM(accept) as sum_accept, SUM(review) as sum_review 
                                            FROM main_accept 
                                            WHERE p_id = '$prj_id' AND s_id = '$subprj_id' 
                                            AND habitat = '$habitat' AND raise_date = '$date' AND status='1'");
                                    }
                                    
                                    $accept_data = mysqli_fetch_object($accept_q);
                                    $accepted = $accept_data->sum_accept ?? 0;
                                    $reviewed = $accept_data->sum_review ?? 0;
                                    $pending = $raise_unit - ($accepted + $reviewed);
                                    
                                    $is_complete = ($raise_unit == ($accepted + $reviewed));
                                    $readonly = $is_complete ? 'readonly' : '';
                                    $disabled = $is_complete ? 'disabled' : '';
                                    
                                    // Get attachments
                                    $attachments = '';
                                    if($has_order_data && isset($ftch_data->comp_cert)) {
                                        $file_array = explode(",", $ftch_data->comp_cert);
                                        $attachments = '<ul>';
                                        foreach($file_array as $file) {
                                            if(!empty(trim($file))) {
                                                $attachments .= '<li><a href="att_doc/'.$file.'" target="_blank">'.$file.'</a></li>';
                                            }
                                        }
                                        $attachments .= '</ul>';
                                    }
                                    ?>
                                    <tr>
                                        <td><?php echo $a; ?>
                                            <input type="hidden" name="habitat[]" value="<?php echo $habitat; ?>">
                                        </td>
                                        <td><?php echo $date; ?>
                                            <input type="hidden" name="udate[]" value="<?php echo $date; ?>">
                                        </td>
                                        <td><?php echo $raise_unit; ?>
                                            <input type="hidden" name="uraise[]" value="<?php echo $raise_unit; ?>">
                                        </td>
                                        <td><?php echo $accepted; ?></td>
                                        <td><?php echo $reviewed; ?></td>
                                        <td>
                                            <input type="hidden" name="unique[]" value="<?php echo $unique_id; ?>">
                                            <input type="hidden" class="rvw_val" id="rvw_<?php echo $row_id; ?>_<?php echo $a; ?>" value="<?php echo $pending; ?>">
                                            <input type="text" name="acpt[]" id="acpt_<?php echo $row_id; ?>_<?php echo $a; ?>" 
                                                class="form-control accepti accepti_<?php echo $row_id; ?>" 
                                                data-index="<?php echo $a; ?>" 
                                                data-row-id="<?php echo $row_id; ?>"
                                                data-pending="<?php echo $pending; ?>"
                                                <?php echo $readonly; ?> autocomplete="off" onkeypress="return validateNumber(event);">
                                        </td>
                                        <td>
                                            <input type="text" name="review[]" id="review_<?php echo $row_id; ?>_<?php echo $a; ?>" 
                                                class="form-control review_input" 
                                                data-index="<?php echo $a; ?>" 
                                                data-row-id="<?php echo $row_id; ?>"
                                                data-pending="<?php echo $pending; ?>"
                                                <?php echo ($has_order_data ? $readonly : 'disabled'); ?> autocomplete="off" onkeypress="return validateNumber(event);">
                                        </td>
                                        <td><?php echo $pending; ?></td>
                                        <td><?php echo $attachments; ?></td>
                                        <td>
                                            <textarea name="comment[]" class="form-control" rows="2"
                                                <?php echo $disabled; ?> autocomplete="off"></textarea>
                                        </td>
                                    </tr>
                                    <?php
                                    $a++;
                                }
                            } else {
                                echo "<tr><td colspan='10' class='text-center'>No Records</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                
                <input type="hidden" name="p_id" value="<?php echo $prj_id; ?>">
                <input type="hidden" name="s_id" value="<?php echo $subprj_id; ?>">
                <input type="hidden" name="row_id" value="<?php echo $row_id; ?>">
                <input type="hidden" id="total_raised_<?php echo $row_id; ?>" value="<?php echo $total_raised; ?>">
                <input type="hidden" id="total_accepted_<?php echo $row_id; ?>" value="<?php echo $total_accepted; ?>">
                <input type="hidden" name="flag_id" value="<?php echo $row_id; ?>">
            </div>
            <div class="modal-footer">
                <button type="submit" name="itemsbmt" class="btn btn-success">SUBMIT</button>
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </form>
    </div>
</div>

<!-- O&M Date Modal -->
<div class="modal fade" id="omDateModal_<?php echo $row_id; ?>" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Operation & Maintenance Date</h4>
            </div>
            <div class="modal-body">
                <p><strong>Project:</strong> <?php echo $prj_name; ?></p>
                <p><strong>Sub-project:</strong> <?php echo $subprj_name; ?></p>
                <p><strong>Habitat:</strong> <?php echo $habitat; ?></p>
                <div class="form-group">
                    <label>O&M Start Date: <span class="text-danger">*</span></label>
                    <input type="date" id="om_date_<?php echo $row_id; ?>" class="form-control" required>
                </div>
                <div class="alert alert-info">
                    <small><i class="fa fa-info-circle"></i> After adding the O&M date, you can submit the accept form.</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="confirmOMDate_<?php echo $row_id; ?>">
                    <i class="fa fa-check"></i> ADD
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function validateNumber(event) {
    var key = window.event ? event.keyCode : event.which;
    if (event.keyCode === 8 || event.keyCode === 46) {
        return true;
    } else if (key < 48 || key > 57) {
        return false;
    } else {
        return true;
    }
}

$(document).ready(function() {
    var rowId = '<?php echo $row_id; ?>';
    var omDateAdded = false; // Track if O&M date was confirmed
    var acceptValuesBeforeOM = {}; // Store accept values before showing O&M modal
    
    // ==================== ACCEPT INPUT VALIDATION ====================
    $('.accepti_' + rowId).on('input', function() {
        var index = $(this).data('index');
        var pending = parseInt($(this).data('pending'));
        var accept = parseInt($(this).val()) || 0;
        var review = parseInt($('#review_' + rowId + '_' + index).val()) || 0;
        var sum = accept + review;
        
        // Only validate if there is pending quantity
        if(pending > 0) {
            if(accept > pending) {
                alert("You can accept maximum of " + pending);
                $(this).val('');
                return false;
            }
            
            if(sum > pending) {
                alert("Check your inputs - Total cannot exceed pending units");
                $(this).val('');
                $('#review_' + rowId + '_' + index).val('');
                return false;
            }
        }
        
        // Check if we need to trigger O&M modal (only once)
        if(!omDateAdded) {
            checkAndShowOMModal();
        }
    });
    
    // ==================== REVIEW INPUT VALIDATION ====================
    $('.review_input').on('input', function() {
        var index = $(this).data('index');
        var thisRowId = $(this).data('row-id');
        var pending = parseInt($(this).data('pending'));
        var review = parseInt($(this).val()) || 0;
        var accept = parseInt($('#acpt_' + thisRowId + '_' + index).val()) || 0;
        var sum = accept + review;
        
        if(pending > 0) {
            if(review > pending) {
                alert("You can review maximum of " + pending);
                $(this).val('');
                return false;
            }
            
            if(sum > pending) {
                alert("Check your inputs - Total cannot exceed pending units");
                $(this).val('');
                $('#acpt_' + thisRowId + '_' + index).val('');
                return false;
            }
        }
    });
    
    // ==================== CHECK AND SHOW O&M MODAL ====================
    function checkAndShowOMModal() {
        var totalRaised = parseInt($('#total_raised_' + rowId).val()) || 0;
        var totalAccepted = parseInt($('#total_accepted_' + rowId).val()) || 0;
        var userInputTotal = 0;
        
        // Save current accept values
        acceptValuesBeforeOM = {};
        $('.accepti_' + rowId).each(function() {
            var inputId = $(this).attr('id');
            var val = $(this).val();
            acceptValuesBeforeOM[inputId] = val;
            userInputTotal += parseInt(val) || 0;
        });
        
        var remainingPending = totalRaised - totalAccepted;
        
        // Show O&M modal if all pending units are being accepted
        if(userInputTotal === remainingPending && remainingPending > 0 && !omDateAdded) {
            $('#omDateModal_' + rowId).modal('show');
        }
    }
    
    // ==================== O&M DATE CONFIRMATION ====================
    $('#confirmOMDate_' + rowId).on('click', function() {
        var omDate = $('#om_date_' + rowId).val();
        
        if(!omDate) {
            alert('Please select O&M start date');
            return false;
        }
        
        // Mark that O&M date has been added
        omDateAdded = true;
        
        // Add or update the hidden field with O&M date
        if($('input[name="RemarkData_' + rowId + '"]').length > 0) {
            $('input[name="RemarkData_' + rowId + '"]').val(omDate);
        } else {
            var hiddenInput = '<input type="hidden" name="RemarkData_' + rowId + '" value="' + omDate + '">';
            $('#acceptForm_' + rowId).append(hiddenInput);
        }
        
        // IMPORTANT: Restore all accept values after closing modal
        setTimeout(function() {
            $.each(acceptValuesBeforeOM, function(inputId, value) {
                $('#' + inputId).val(value);
            });
        }, 100);
        
        // Close the O&M modal
        $('#omDateModal_' + rowId).modal('hide');
        
        // Update button appearance
        $('#confirmOMDate_' + rowId)
            .html('<i class="fa fa-check"></i> Date Added')
            .removeClass('btn-primary')
            .addClass('btn-success');
        
        // Show success message
        var successMsg = '<div class="alert alert-success alert-dismissible" style="margin-bottom:15px;">' +
                        '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
                        '<strong>Success!</strong> O&M date (' + omDate + ') added successfully. You can now submit the form.' +
                        '</div>';
        $('#acceptForm_' + rowId + ' .modal-body').prepend(successMsg);
        
        setTimeout(function() {
            $('.alert-success').fadeOut(function() {
                $(this).remove();
            });
        }, 4000);
    });
    
    // ==================== PREVENT ACCIDENTAL O&M MODAL CLOSE ====================
    $('#omDateModal_' + rowId).on('hide.bs.modal', function(e) {
        var omDate = $('#om_date_' + rowId).val();
        
        // If date is entered but not confirmed, prevent closing
        if(omDate && !omDateAdded) {
            e.preventDefault();
            alert('Please click ADD button to confirm the O&M date');
            return false;
        }
        
        // Restore values when modal closes
        if(omDateAdded) {
            setTimeout(function() {
                $.each(acceptValuesBeforeOM, function(inputId, value) {
                    $('#' + inputId).val(value);
                });
            }, 100);
        }
    });
    
    // ==================== FORM SUBMISSION VALIDATION ====================
    $('#acceptForm_' + rowId).on('submit', function(e) {
        var hasValues = false;
        var totalUserInput = 0;
        
        $('.accepti_' + rowId + ', .review_input').each(function() {
            var val = parseInt($(this).val()) || 0;
            if(val > 0) {
                hasValues = true;
                if($(this).hasClass('accepti_' + rowId)) {
                    totalUserInput += val;
                }
            }
        });
        
        if(!hasValues) {
            e.preventDefault();
            alert('Please enter at least one accept or review value');
            return false;
        }
        
        // Check if O&M date is required but missing
        var totalRaised = parseInt($('#total_raised_' + rowId).val()) || 0;
        var totalAccepted = parseInt($('#total_accepted_' + rowId).val()) || 0;
        var remainingPending = totalRaised - totalAccepted;
        
        if(totalUserInput === remainingPending && remainingPending > 0) {
            if(!$('input[name="RemarkData_' + rowId + '"]').length || !$('input[name="RemarkData_' + rowId + '"]').val()) {
                e.preventDefault();
                
                // Save current values before showing O&M modal
                acceptValuesBeforeOM = {};
                $('.accepti_' + rowId).each(function() {
                    var inputId = $(this).attr('id');
                    acceptValuesBeforeOM[inputId] = $(this).val();
                });
                
                alert('Please add O&M date before submitting');
                $('#omDateModal_' + rowId).modal('show');
                return false;
            }
        }
        
        return true;
    });
});
</script>

<?php
mysqli_close($con);
?>