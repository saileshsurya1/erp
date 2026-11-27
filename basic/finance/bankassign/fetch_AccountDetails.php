<?php
    require_once('../../config.php');
    
    $action = $_REQUEST['action'];
    
    if($action =="AccountDetails"){
        if (!isset($_POST['account_num']) || empty($_POST['account_num'])) {
            echo '<div class="alert alert-warning text-center">Invalid Account Number</div>';
            exit;
        }
        
        $account_num = $_POST['account_num'];
        
        $qry = mysqli_query($con, " SELECT x.*,y.organisation, y.id AS orgid,
        z.fullname,CASE x.acc_type WHEN '1' THEN 'Bank' WHEN '2' THEN 'Working Capital' ELSE 'Not Available' END AS account_type_name, COALESCE(b.bnkname, wc.alies_name, 'Not Available') AS bank_name, COALESCE(b.branch, wc.bnkloc, 'Not Available') AS branch_name FROM fin_bankaccount x 
        JOIN prj_organisation y ON y.id = x.orgid 
        JOIN mstr_emp z ON z.id = x.created_by 
        LEFT JOIN fin_bank b ON b.id = x.bnkname AND x.acc_type = '1'
        LEFT JOIN fin_work_capital wc ON wc.id = x.bnkname AND x.acc_type = '2' WHERE x.accntnum='$account_num' AND x.status='1' ");
        if(mysqli_num_rows($qry) > 0){
            echo '<div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-success text-center">
                        <tr>
                            <th>Sl.No.</th>
                            <th>Account Name</th>
                            <th>Account Number</th>
                            <th>Bank & Branch</th>
                            <th>Organisation</th>
                            <th>Account Type</th>
                            <th>Account Description</th>
                            <th>Amount</th>
                            <th>Running Amount</th>
                            <th>Created By</th>
                            <th>Created On</th>
                        </tr>
                    </thead>
                    <tbody>';
                        $i=0;
                        while($fetch = mysqli_fetch_object($qry)){
                            $i++;
                            $account_name= $fetch->accnm;
                            $acunt_no    = $fetch->accntnum;
                            $bankname    = $fetch->bank_name;
                            $branch_name = $fetch->branch_name;
                            $acctype     = $fetch->account_type_name;
                            $org_name    = $fetch->organisation;
                            $accdesc     = $fetch->accdesc;
                            $accamount   = $fetch->accamount;
                            $update_amt  = $fetch->update_amt;
                            $fullname    = $fetch->fullname;
                            $created_on  = ($fetch->created_on !='') ? date('d-m-Y H:i:s', strtotime($fetch->created_on)) : '';
                            echo '<tr class="text-center">
                                    <td>' . $i . '</td>
                                    <td>' . $account_name . '</td>
                                    <td>' . $acunt_no . '</td>
                                    <td>' . $bankname.'<br><strong><small>'.$branch_name.'</small></strong></td>
                                    <td>' . $org_name . '</td>
                                    <td>' . $acctype . '</td>
                                    <td>' . $accdesc . '</td>
                                    <td>' . $accamount . '</td>
                                    <td>' . $update_amt . '</td>
                                    <td>' . $fullname . '</td>
                                    <td>' . $created_on . '</td>
                                </tr>';
                        }
                    
                    echo '</tbody>
                </table>
            </div>';
        } else {
            echo '<div class="alert alert-warning text-center mb-0"><i class="fa-solid fa-circle-info me-2"></i>No Records Found.</div>';
        }
    }
?>
