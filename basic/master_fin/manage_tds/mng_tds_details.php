<?php 
require_once('../../auth.php');
require_once('../../config.php');
include('../../workflownotif.php');
include('../../approvalmatrixfunction.php');
require_once '../../new_header.php' ?>

<?php
    $history="-1";
    
?>
<title>TDS Record Details : Suryam Group</title>
<div id="wrapper">

    <?php   
        $id=$_GET['id'];
        
        $up_ftch = mysqli_query($con,"SELECT mt.*, 
                 fgs.subtypenm AS grouping_subtype_name
          FROM master_tds mt
          LEFT JOIN fin_grouping_subtype fgs 
                ON mt.fin_grouping_subtype_id = fgs.id
          WHERE mt.id = '$id'");
        $fetch = mysqli_fetch_object($up_ftch);


        $c_date = $fetch->created_at;
        $rent_datefomat = getdateformat($con); //D-M-Y
        $rent_dt = date($rent_datefomat . ' g:i A', strtotime($c_date));

        $created_by_name = getAllemployeedetails($con, $fetch->created_by);
        if (empty($created_by_name)) {
            $created_by_name = 'NA';
        }

        $created_at = (!empty($fetch->created_at) &&
            $fetch->created_at != '0000-00-00 00:00:00')
            ? date('d-m-Y H:i:s', strtotime($fetch->created_at))
            : 'NA';

        $attachment = !empty($fetch->attachment)
            ? $fetch->attachment
            : '';

        $remarks = !empty($fetch->remarks)
            ? $fetch->remarks
            : 'NA';

        $status = $fetch->status;

        $stage = !empty($fetch->stage)
            ? $fetch->stage
            : 'NA';

        $subtypenm = !empty($fetch->grouping_subtype_name)
            ? $fetch->grouping_subtype_name
            : 'NA';

    ?>
    <div id="page-wrapper">

        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                <h4 class="alert-success fw-bolder p-3 text-center">TDS Record Details
                    <span class="float-right list_icon mt-1">

                    <a class="btn btn-social-icon ml-2" data-toggle="tooltip" data-placement="top" id="datapdfformat" title="Download PDF" href="tds_view_pdf.php?id=<?php echo $id; ?>" target="_blank" rel="noopener">
                        <i class="fa-solid fa-file-pdf" style="color:#c12f2f;"></i>
                    </a>
                    <a class="btn btn-social-icon ml-2" data-toggle="tooltip" data-placement="top" id="dataexcelformat" title="Download Excel" href="tds_view_excel.php?id=<?php echo $id; ?>" target="_blank" rel="noopener">
                        <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color:#28c76f;"></i>
                    </a>
                    
                    <a href="javascript:history.go(-1)"><i class="fa-lg fa-duotone fa-square-left"></i></a>
                    
                    </span>
                </h4>
            </div>

            
        </div>
        <!-- /.row -->
        <div class="row">
            <!-- Body Starts Here -->
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h5 class="fw-bolder border-bottom">Basic:</h5>
                    <form>
                        <div class="form-row">
                            <div class="col-md-3 col-sm-6">
                                <div class="form-group">
                                    <label class="c-label">Sub Type Name</label>

                                    <div class="s-value">
                                        <?= $subtypenm ?>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3 col-sm-6">
                                <div class="form-group">
                                    <label class="c-label">Status</label>

                                    <div class="s-value">
                                        <?= $status == 1 ? 'Active' : 'Inactive' ?>
                                    </div>
                                </div>
                            </div>


                            <div class="col-md-3 col-sm-6">
                                <div class="form-group">
                                    <label class="c-label">Created By</label>

                                    <div class="s-value">
                                        <?= $created_by_name ?>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3 col-sm-6">
                                <div class="form-group">
                                    <label class="c-label">Created At</label>

                                    <div class="s-value">
                                        <?php echo $rent_dt; ?>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3 col-sm-6">
                                <div class="form-group">
                                    <label class="c-label">Attachment</label>

                                    <div class="s-value">

                                        <?php if (!empty($attachment)) { ?>

                                            <a href="../../uploads/tds/<?= $attachment ?>"
                                            target="_blank">

                                                <?= $attachment ?>

                                            </a>

                                        <?php } else { ?>

                                            No Attachment

                                        <?php } ?>

                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="c-label">Remarks</label>

                                    <div class="s-value">
                                        <?= $remarks ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>


                <!-- Approval Trail -->
                <?php
                    $fdhistry = mysqli_query($con, "SELECT * FROM `master_tds_history` WHERE `master_tds_id` = $id ORDER BY  `id`  ASC");
                    if (mysqli_num_rows($fdhistry) > 0){
                    ?>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="panel panel-default">
                        <div class="panel-heading bg-dark">
                            <h5 class="fw-bolder m-0">Approval Trail:</h5>
                        </div>
                        <div class="panel-body">
                            <div class="panel-group" id="accordion">
                                <div class="panel panel-default">
                                    <div class="panel-heading">
                                        <h4 class="panel-title">
                                            <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne"
                                                class="text-decoration-none"> <i
                                                    class="fa-duotone fa-rectangle-list fa-beat"></i> Status Details
                                                :</a>
                                        </h4>
                                    </div>
                                    <div id="collapseOne" class="panel-collapse collapse in">
                                        <div class="panel-body">
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                <div class="table-responsive">
                                                    <table class="table table-striped table-bordered table-hover">
                                                        <thead class="bg-success">
                                                            <th style="width: 73px;" class="text-center">Sl.NO</th>
                                                            <th class="text-center">Status</th>
                                                            <th class="text-center">Action By</th>
                                                            <th class="text-center">Message</th>
                                                            <th class="text-center">Trail Date and Time</th>
                                                            <th class="text-center">IP Address</th>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            $i = 1; 
                                                            while ($row = mysqli_fetch_object($fdhistry)) {
                                                                $employeeQuery = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = $row->aprvr_id");
                                                                $employee = mysqli_fetch_object($employeeQuery);
                                                        ?>
                                                            <tr>
                                                                <td class="text-center"><?php echo $i; ?></td>
                                                                <td class="text-center"><?php echo $row->remark ? $row->remark : 'Not Available'; ?>
                                                                </td>
                                                                <td class="text-center">
                                                                    <?php echo $employee->fullname; ?></td>
                                                                <td class="text-center"><?php echo $row->msg ? $row->msg : 'Not Available'; ?>
                                                                </td>
                                                                <td class="text-center">
                                                                    <?php         
                                                                        $created_on = $row->created_at;
                                                                        $con_datefomat = getdateformat($con); //D-M-Y
                                                                        $con_dt = date($con_datefomat, strtotime($created_on));
                                                                        $your_array = explode(" ", $created_on);
                                                                    ?>
                                                                    <?php echo $con_dt." ".$your_array[1]; ?></td>
                                                                <td class="text-center">
                                                                    <?php echo $row->ip_address ? $row->ip_address : 'Not Available'; ?></td>
                                                            </tr>
                                                            <?php
                                                            $i++;
                                                        }
                                                        ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php } ?>

                <!-- //Body Ends Here -->
            </div>
            <!-- /.row -->
        </div>

    </div>

    <!-- /#page-wrapper -->
    <?php require_once('../../new_footer.php'); ?>


<?php

function numToWordsRec($number) {
    $words = array(
        0 => 'Zero', 1 => 'One', 2 => 'Two',
        3 => 'Three', 4 => 'Four', 5 => 'Five',
        6 => 'Six', 7 => 'Seven', 8 => 'Eight',
        9 => 'Nine', 10 => 'Ten', 11 => 'Eleven',
        12 => 'Twelve', 13 => 'Thirteen', 
        14 => 'Fourteen', 15 => 'Fifteen',
        16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Eighteen',
        19 => 'Nineteen', 20 => 'Twenty', 30 => 'Thirty',
        40 => 'Forty', 50 => 'Fifty', 60 => 'Sixty',
        70 => 'Seventy', 80 => 'Eighty',
        90 => 'Ninety'
    );

    if ($number < 20) {
        return $words[$number];
    }

    if ($number < 100) {
        return $words[10 * floor($number / 10)] .
               ($number % 10 > 0 ? ' ' . $words[$number % 10] : '');
    }

    if ($number < 1000) {
        return $words[floor($number / 100)] . ' Hundred' 
               . ($number % 100 > 0 ? ' ' . numToWordsRec($number % 100) : '');
    }

    if ($number < 100000) { // Less than 1 lakh
        return numToWordsRec(floor($number / 1000)) .
               ' Thousand' . ($number % 1000 > 0 ? ' ' . numToWordsRec($number % 1000) : '');
    }

    if ($number < 10000000) { // Less than 1 crore
        return numToWordsRec(floor($number / 100000)) .
               ' Lakh' . ($number % 100000 > 0 ? ' ' . numToWordsRec($number % 100000) : '');
    }

    return numToWordsRec(floor($number / 10000000)) .
           ' Crore' . ($number % 10000000 > 0 ? ' ' . numToWordsRec($number % 10000000) : '');
}

function amountInWordsINR($amount) {
    $amount_parts = explode('.', number_format($amount, 2, '.', ''));
    $rupees = (int)$amount_parts[0];
    $paisa = (int)$amount_parts[1];

    $rupees_part = numToWordsRec($rupees) . ' Rupees';
    $paisa_part = '';

    if ($paisa > 0) {
        $paisa_part = ' and ' . numToWordsRec($paisa) . ' Paisa';
    }

    return $rupees_part . $paisa_part;
}

?>