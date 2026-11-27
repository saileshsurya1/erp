<?php 
    require_once('../../../auth.php');
    require_once('../../../config.php');
    require_once ('../../../new_header.php'); 
    include('data_function.php');
?>
<title>View Details: Suryam Group</title>
<?php $id= $_GET['id']; ?>
<?php 
    $hrdetails = mysqli_query($con,"SELECT x.`org_nm`,x.`loc_id`, o.`organisation`,l.`lname` FROM  `hr_employee_salary_processing` x 
                                    LEFT JOIN `prj_organisation` o ON x.`org_nm`=o.`id`
                                    LEFT JOIN `hr_location` l ON x.`loc_id`=l.`id` WHERE x.`id`='$id' ");
    $fetchhr  = mysqli_fetch_object($hrdetails);
    $orgname      = $fetchhr->organisation;
    $locationname = $fetchhr->lname;
    $org_id       = $fetchhr->org_nm;
    $loc_id       = $fetchhr->loc_id;
?>
<style>
    .table-responsive1 {
        overflow: scroll;
        height: 15em;
    }
    .table-responsive1 th {
        position: sticky;
        top: 0;
        white-space: nowrap;
    }
    .table-responsive {
        overflow: scroll;
        height: 40em;
    }
    .table-responsive th {
        position: sticky;
        top: 0;
        white-space: nowrap;
    }
    thead tr th {
        background-color:#a2fc8b;
        padding: 10px 40px;
        z-index: 10;
    }
    .table-responsive td, .table-responsive th {      
        white-space: nowrap;
    }
    .table-responsive tfoot td {
        position: sticky;
        bottom: 0;
        white-space: nowrap;
        background: #d43f3a;
        font-weight: 600;
        color: #fff;
    }
    td.highlighted {
        color: blue;
        font-weight: 800;
    }
    .modal-body {
        overflow-y: auto;
    }
    .modal-content {
        max-height: 100%;
        overflow: hidden;
    }

</style>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 text-center">View Details                      
                    <span class="float-right list_icon mt-1">
                        <!--<a href="#" onclick="javascript:location.href = document.referrer; return false;" data-toggle="tooltip" title="Back"><i class="fa-solid fa-square-left fa-2xl"></i></a>-->
                        <a href="salary_process.php" data-toggle="tooltip" title="Back"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                    </span>
                </h4>
            </div>    
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <legend>
                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <h5><b> Employee Salary Info:-</b></h5>
                    </div>
                    <div class="col-lg-5 col-md-4 col-sm-6 col-xs-12">
                        <h5><span><b> Organization Name:- <?php echo $orgname; ?></b></span></h5>
                    </div>
                    <div class="col-lg-5 col-md-4 col-sm-6 col-xs-12">
                        <h5><span><b> Location:- <?php echo $locationname; ?></b></span></h5>
                    </div>
                </legend>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <!-- Body Starts Here -->   
                <div class="panel panel-default">
                    <!-- /.panel-heading -->                            
                    <div class="panel-body" style="padding:0;">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover">
                                <thead>
                                <tr class="stickones" style="background-color:#a2fc8b;">
                                    <th scope="col"><input type="checkbox" id="select_all"></th>
                                    <th scope="col">Sl. No</th>
                                    <th scope="col">REQ. ID</th>
                                    <th scope="col">EMPLOYEE NAME</th>
                                    <th scope="col">EMP ID</th>
                                    <th scope="col">DEPARTMENT</th>
                                    <th scope="col">CTC</th>
                                    <th scope="col">PAY DAYS</th>
                                    <th scope="col">CTC PAY</th>
                                    <?php 
                                    /*
                                    $result1 = mysqli_query($con,"SELECT y.* FROM `hr_employee_total_deduction` x, `hr_mstr_deductions` y WHERE x.`req_id` = '$id' AND x.`meta_key` = y.`id` ");
                                    while($fetch1=mysqli_fetch_object($result1)){ 
                                        echo '<th scope="col">'. $fetch1->deduction_type .'</th>';
                                    }*/ 
                                    ?>
                                    <th scope="col">NET SAL</th>
                                    <th scope="col">FDA</th>
                                    <th scope="col">NET PAY</th>
                                    <th scope="col">Beneficiary Account</th>
                                    <th scope="col">Beneficiary Name</th>
                                    <th scope="col">Ifsc Code</th>
                                    <th scope="col">Beneficiary Sub Type</th>
                                    <th scope="col">Beneficiary Code</th>
                                    <!--<th scope="col">Operation</th>-->
                                </tr>
                                </thead>
                                <tbody>
                                <?php
                                    //$viewquery = mysqli_query($con, "SELECT * FROM `hr_employee_salary_report` WHERE `unique_id` = '$id' AND payment_status = '0'");
                                    $viewquery = mysqli_query($con, "SELECT x.*, m.`fullname`,d.`dept_name` FROM `hr_employee_salary_report` x 
                                    LEFT JOIN `mstr_emp` m ON x.`emp_id`=m.`id`
                                    LEFT JOIN `hr_department` d ON x.`department_id`=d.`id` WHERE x.`unique_id` = '$id' AND x.`payment_status` = '0' ");
                                    $i = 1;
                                    while ($fetchview =mysqli_fetch_object($viewquery)) {
                                        $main_id    = $fetchview->id;
                                        $req_id    = $fetchview->req_id;
                                        $emp_Name  = $fetchview->fullname;
                                        $employ_id = $fetchview->employ_id;
                                        $dept_Nm   = $fetchview->dept_name;
                                        $emp_id    = $fetchview->emp_id;

                                        if($fetchview->arrear_day=='0.00'){ 

                                            $subtypes = getSubtypeIds($con, "mstr_emp");

                                            $beneficiarydtls = getBeneficiaryDetails($con, $emp_id, "mstr_emp");
                                            if ($beneficiarydtls) {
                                                if ($beneficiarydtls->accunt_type == 'Domestic') {
                                                    $ifsc = $beneficiarydtls->domtic_ifsc;
                                                } elseif ($beneficiarydtls->accunt_type == 'International') {
                                                    $ifsc = $beneficiarydtls->swift_code;
                                                } else {
                                                    $ifsc = 'not available';
                                                }

                                                $issue_data = "Beneficiary: {$emp_id} — IFSC: {$ifsc}<br>";
                                            } else {
                                                $issue_data = "No beneficiary found for {$emp_id}<br>";
                                            }
                                            $fin_grouping_subtype = getDtls($con, 'subtypenm', 'fin_grouping_subtype', 'id', $beneficiarydtls->subtype);
                                        ?> 
                                        <tr>
                                            <?php }else{?>                          
                                        <tr style="cursor: pointer;">
                                            <?php }?> 
                                            <td><input type="checkbox" class="emp-checkbox" name="select_emp[]" value="<?php echo $main_id; ?>"></td>
                                            <td><?php echo $i; ?></td>
                                            <td><?php echo $req_id;?></td>
                                            <td><?php echo $emp_Name; ?></td>
                                            <td><?php echo $employ_id; ?></td>
                                            <td><?php echo $dept_Nm; ?></td>
                                            <td align="right"><?php echo $fetchview->ctc;?></td>
                                            <td align="right"><?php echo $fetchview->pay_days;?></td>
                                            <td align="right"><?php echo $fetchview->ctc_pay;?></td>
                                            <?php 
                                            /*$result1 = mysqli_query($con,"SELECT x.* FROM `hr_employee_total_deduction` x, `hr_mstr_deductions` y WHERE x.`req_id` = '$id' AND y.`status` = '1' AND x.`meta_key` = y.`id` ");
                                            while($fetch1=mysqli_fetch_object($result1)){
                                            
                                                $result2 = mysqli_query($con,"SELECT * FROM `hr_employee_salary_deduction` WHERE `req_id` = '$id' AND `emp_id` = '$fetchview->emp_id' AND `meta_key` = '$fetch1->meta_key' "); 
                                                
                                                $count1 = mysqli_num_rows($result2); 
                                                if($count1 > 0) {
                                                    $fetch2=mysqli_fetch_object($result2);
                                                    echo '<td align="right">'.$fetch2->meta_value.'</td>';
                                                } else{ 
                                                    echo '<td align="right">0.00</td>';
                                                } 
                                            }*/  
                                            ?>                           
                                            <td align="right"><?php echo $fetchview->net;?></td>
                                            <td align="right"><?php echo $fetchview->fooding_pay;?></td>
                                            <td align="right"><?php echo $fetchview->net_pay;?></td>
                                            <td align="right"  class="highlighted">
                                                <?php 
                                                $beneficiarydtls1 = getBeneficiaryDetails($con, $emp_id, "mstr_emp");
                                                echo $beneficiarydtls1->account_no ? $beneficiarydtls1->account_no : 'Not Available'; ?>
                                            </td>
                                            <td align="right"  class="highlighted">
                                                <?php echo $beneficiarydtls1->banknm ? $beneficiarydtls1->banknm : 'Not Available';?>
                                            </td>
                                            <td align="right"  class="highlighted">
                                                <?php 
                                                if ($beneficiarydtls1->accunt_type == 'Domestic') {
                                                    $ifsc =  $beneficiarydtls1->domtic_ifsc;
                                                } else if ($beneficiarydtls1->accunt_type == 'International') {
                                                    $ifsc =  $beneficiarydtls1->swift_code;
                                                }else{
                                                    $ifsc = 'not available';
                                                }
                                                echo $ifsc ? $ifsc : 'Not Available';?>
                                            </td>
                                            <td align="right"  class="highlighted">
                                                <?php 
                                                $fin_grouping_subtype1 = getDtls($con, 'subtypenm', 'fin_grouping_subtype', 'id', $beneficiarydtls1->subtype);
                                                echo $fin_grouping_subtype1 ? $fin_grouping_subtype1 : 'Not Available';?>
                                            </td>
                                            <td align="right"  class="highlighted">
                                                <?php  echo $beneficiarydtls1->benecode ? $beneficiarydtls1->benecode : 'Not Available';?>
                                            </td>
                                            <!--<td>-->
                                                <?php 
                                                /* $detaisl = mysqli_query($con, "SELECT `id` FROM `fin_payment_entry` WHERE preqnum = '" .$req_id."' AND pay_approval_stat !='6' ");
                                                $detais2 = mysqli_query($con, "SELECT `id` FROM `fin_banking_imports` WHERE pr_num = '" .$req_id."'");
                                                if (mysqli_num_rows($detaisl) > '0' && mysqli_num_rows($detais2) > '0') {
                                                    $output .= '<span style="color:Red; font-size:12px">Manual Assignment Done</span>';
                                                }else{
                                                if($fetchview->payment_status !='2' && ($sessionid == '520' || $sessionid == '20' || $sessionid == '87')){?>
                                                <a class="btn btn-primary mr-1" href="#" onclick="paymentDetailsfunction('<?php echo $fetchview->id;?>','HR','online'); return false;">Pay Now</a> 
                                                <?php 
                                                }
                                                } */
                                                /*$detaisl = mysqli_query($con, "SELECT `id` FROM `fin_payment_entry` WHERE preqnum = '" .$req_id."' AND pay_approval_stat !='6' ");
                                                $detais2 = mysqli_query($con, "SELECT `id` FROM `fin_banking_imports` WHERE pr_num = '" .$req_id."'");
                                                if (mysqli_num_rows($detaisl) > '0' && mysqli_num_rows($detais2) > '0') {
                                                    $output .= '<span style="color:Red; font-size:12px">Manual Assignment Done</span>';
                                                }*/
                                                ?>
                                            <!--</td> -->
                                                                        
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
                <!-- /.panel-body -->
                <div style="float: right;">
                    <?php
                    //if($fetchview->payment_status !='2' && ($sessionid == '520' || $sessionid == '20' || $sessionid == '87')){
                        ?>
                        <input type="hidden" id="selected_ids" name="selected_ids">
                        <input type="hidden" id="org_id" name="org_id" value="<?php echo $org_id;?>">
                        <input type="hidden" id="loc_id" name="loc_id" value="<?php echo $loc_id;?>">
                        <a class="btn btn-primary mr-1" href="#" onclick="paymentDetailsfunction(); return false;">Pay Now</a>
                        <?php 
                    //} 
                    ?>
                    
                </div>
                    
            </div>
        </div>
    </section>
</div>
<!-- payment related modal -->
<div class="modal fade bd-example-modal-lg" id="payment_request_details" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-lg"> <!-- Set the width as per your requirement -->
      <div class="modal-content">
          <div class="modal-header p-2">
              <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
              <h4 class="modal-title">Payment Details</h4>
          </div>
          <div class="modal-body payment_details_body">
              <div class="loader">
                  Please wait, Your request is processing.....
              </div>
          </div>
      </div>
      <!-- /.modal-content -->
  </div>
</div>
<div class="modal fade bd-example-modal-lg" id="paymentopenmodal" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header p-2">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Payment Details</h4>
            </div>
            <div class="modal-body paymentmodal-body">
                <div class="loader">
                    Your request is processing.....please wait
                </div>
            </div>
            <div class="modal-footer">
                <!-- <button type="button" class="btn btn-default" data-dismiss="modal">x</button> -->
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- confirmation modal -->
<div class="modal fade bd-example-modal-lg" id="confirmationModal" role="dialog" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="bg-info modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title text-center">confirmation</h4>
            </div>
            <div class="modal-body confirmationModal-body">
                <div class="loader">
                    Your request is processing.....please wait
                </div>
            </div>
        </div>
    </div>
</div>
<?php 
    require_once('../../../new_footer.php');
    require_once('payment_ajax.php'); 
?>

