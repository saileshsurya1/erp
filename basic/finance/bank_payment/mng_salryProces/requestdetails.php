<?php 
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include('data_function.php');

    $orgId  = $_POST['orgIdValue']; 
    $locId  = $_POST['locIdValue']; 
    $reqid  = $_POST['reqid']; 
    $reqfor = $_POST['reqfor']; 
    $mode   = $_POST['mode'];
    if ($mode == 'online') {
        $paybutton = "Click For payment";
    } 
    //print_r($reqid);

    $reqid_array = array_filter(explode(',', $reqid));  // convert to array
    $reqid_list = implode("','", array_map('intval', $reqid_array));

    $hr_qrydetails = mysqli_query($con,"SELECT x.`id` AS main_reqId, x.`emp_id`,x.`employ_id` AS emp_Code, x.`net_pay`, z.`id` as rowId ,z.`payment_status`,m.`fullname`,d.`dept_name` FROM `hr_employee_salary_report` x INNER JOIN `hr_employee_salary_processing` z ON x.`unique_id` = z.`id` INNER JOIN `hr_department` d ON x.`department_id` = d.`id` INNER JOIN `mstr_emp` m ON x.`emp_id` = m.`id` WHERE z.`f_appr`='3' AND x.`id` IN ('{$reqid_list}') ");
        ?>

    
        <div class="mb-0 panel panel-default">
            <div class="panel-heading">
                <h5 class="fw-bolder m-0 text-center"><?php echo $reqfor; ?> Payment Request Details</h5>
            </div>
            <!-- /.panel-heading -->
            <div class="p-1 panel-body">
                <!-- <fieldset> -->
                <!-- <legend>
                <h5><b style="color: #2bc59b; margin-left: 20px;"><?php echo $reqfor; ?> Payment Request Details</b></h5>
                </legend> -->
                <div class="form-row">
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                        <div class="form-group mb-0">
                            <label>Organisation: </label>
                            <?php
                            echo $organisation = getDtls($con, 'organisation', 'prj_organisation', 'id', $orgId);
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                        <div class="form-group mb-0">
                            <label>Location: </label>
                            <?php
                            echo $location_Nm = getDtls($con, 'lname', 'hr_location', 'id', $locId);
                            ?>
                        </div>
                    </div>
                </div>
                <!-- </fieldset> -->
                <div class="clearfix"></div>
                <h5 class="m-1"><b style="color: #2bc59b;">Beneficiary Details</b></h5>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>EMP ID</th>
                                <th>Employee Name</th>
                                <th>Department</th>
                                <th>Total Amount</th>
                                <th>Beneficiary Name</th>
                                <th>Benecode</th>
                                <th>Sub Type</th>
                                <th>Account Type</th>
                                <th>Account Number</th>
                                <th>Bank Name</th>
                                <th>IFSC/SWIFT Code</th>
                                <th>Branch Name</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $missing_account  = false;
                            $missing_benecode = false;
                            $pay_details = []; // Store all pay info

                            if ($hr_qrydetails && mysqli_num_rows($hr_qrydetails) > 0){ 
                                while ($row = mysqli_fetch_object($hr_qrydetails)){ 
                                    $bene_id  = $row->emp_id;
                                    $emp_Code = $row->emp_Code;
                                    $emp_Name = $row->fullname;
                                    $net_pay  = $row->net_pay;
                                    
                                    $beneficiarydtls = getBeneficiaryDetails($con, $bene_id, "mstr_emp");
                                    $emp_fullname = getDtls($con, 'fullname', 'mstr_emp', 'id', $beneficiarydtls->beneficiary_nm);
                                    $benifisryNm  = $emp_fullname ? $emp_fullname : ''; 

                                    $account_no = $beneficiarydtls->account_no ? $beneficiarydtls->account_no : '';
                                    if ($beneficiarydtls->accunt_type == 'Domestic') {
                                        $ifsc =  $beneficiarydtls->domtic_ifsc;
                                    } else if ($beneficiarydtls->accunt_type == 'International') {
                                        $ifsc =  $beneficiarydtls->swift_code;
                                    }else {
                                        $ifsc = 'Not Available';
                                    }
                                    $subtype = $beneficiarydtls->subtype;
                                    $banknm = $beneficiarydtls->banknm;
                                    $beneficiary_nmid = $beneficiarydtls->beneficiary_nm;
                                    if ($beneficiarydtls->benecode == '') {
                                        $missing_benecode = true;
                                        $benecode = '<a class="btn btn-primary mr-1" onclick="generateBene(\'' . $account_no . '\', \'' . $ifsc . '\', \'' . $banknm . '\', \'' . $beneficiary_nmid . '\', \'' . $subtype . '\')" style="cursor:pointer; font-size:12px">Generate</a>';
                                    } else {
                                        $benecode = $beneficiarydtls->benecode;
                                    }
                                    // collect data for Pay API if both details are present
                                    if ($beneficiarydtls->benecode != '' && !empty($account_no)) {
                                        $pay_details[] = [
                                            'main_reqId'     => $row->main_reqId,
                                            'emp_id'         => $bene_id,
                                            'emp_code'       => $emp_Code,
                                            'emp_fullname'   => $benifisryNm,
                                            'dept_name'      => $row->dept_name,
                                            'net_pay'        => $net_pay,
                                            'benecode'       => $beneficiarydtls->benecode,
                                            'account_number' => $account_no,
                                            'bank_name'      => $banknm,
                                            'ifsc'           => $ifsc,
                                            'branch_name'    => $beneficiarydtls->branchnam,
                                            'subtype'        => $subtype
                                        ];
                                    }
                                    //--subtype
                                    $fin_grouping_subtype = getDtls($con, 'subtypenm', 'fin_grouping_subtype', 'id', $subtype);
                                    $fin_group_subtype    = $fin_grouping_subtype ? $fin_grouping_subtype : 'Not Available';
                                    $accunt_type_dtls     = $beneficiarydtls->accunt_type ? $beneficiarydtls->accunt_type : 'Not Available';
                                    $account_no_dtls      = $beneficiarydtls->account_no ? $beneficiarydtls->account_no : 'Not Available';
                                    $banknm_dtls          = $beneficiarydtls->banknm ? $beneficiarydtls->banknm : 'Not Available';
                                    $branchnam_dtls       = $beneficiarydtls->branchnam ? $beneficiarydtls->branchnam : 'Not Available';

                                    if (empty($beneficiarydtls->account_no)) {
                                        $missing_account = true;
                                    }
                                    ?>
                                    <tr style="text-align: center;">
                                        <td><?php echo $emp_Code; ?></td>
                                        <td><?php echo $emp_Name; ?></td>
                                        <td><?php echo $row->dept_name; ?></td>
                                        <td><?php echo $net_pay; ?></td>
                                        <td><?php echo $benifisryNm; ?></td>
                                        <td><?php echo $benecode; ?></td>
                                        <td><?php echo $fin_group_subtype;; ?></td>
                                        <td><?php echo $accunt_type_dtls; ?></td>
                                        <td><?php echo $account_no_dtls; ?></td>
                                        <td><?php echo $banknm_dtls; ?></td>
                                        <td><?php echo $ifsc; ?></td>
                                        <td><?php echo $branchnam_dtls; ?></td>
                                    </tr>
                                    <?php 
                                }
                            }else{
                                echo '<tr style="text-align: center;"><td colspan="12">No records found</td></tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                <div class="text-center">
                    <?php if ($missing_benecode) { ?>
                        <div class="text-center text-danger" style="font-weight:bold">
                            Please Add Benecode !!
                        </div>
                    <?php 
                    } elseif ($missing_account) { ?>
                        <div class="text-center text-danger" style="font-weight:bold">
                            Please Add Beneficiary Account Details !!
                        </div>
                    <?php } elseif (!$missing_benecode && !$missing_account) { // both available
                        ?>
                        <a href="#" class="btn btn-primary my-1" data-toggle="modal" data-target="#paymentopenmodal" onclick='paymentfunction(<?php echo json_encode($pay_details); ?>, event)'><?php echo $paybutton; ?></a>
                    <?php } ?>
                </div>
            </div>
            <!-- /.panel-body -->
        </div>
        <!-- /.panel -->
    
