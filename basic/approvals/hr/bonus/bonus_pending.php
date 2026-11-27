<?php 
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../workflownotif.php');
    include('../../conditionsformatrix.php'); 
    require_once('../../../approvalmatrixfunction.php');
    include_once('bonus_function.php');
?>


<script>

  $(document).ready(function() {

    $('#telecaller_table').DataTable({

      pagingType: "full_numbers",

      stateSave: true

    });

  });

</script>
<?php session_start(); ?>



<div class="table-responsive">
    <table class="table table-striped table-bordered" id="telecaller_table">
        <thead class="bg-dark">
            <tr>
                <th class="sorting">SN</th>
                <th class="text-center sorting">Req. No</th>
                <th class="text-center sorting">Date</th>
                <th class="text-center sorting">Organisation</th>
                <th class="text-center sorting">Bonus Type</th>
                <th class="text-center sorting">Bonus On</th>
                <th class="text-center sorting">Bonus Mode</th>
                <th class="text-center sorting">No. of Emp</th>
                <th class="text-center sorting">Amount</th>
                <th class="text-center sorting">Status</th>
                <th class="text-center sorting">Status By</th>
                <th class="text-center sorting">Status Dt.</th>
                <th class="text-center sorting">Action</th>
            </tr>
        </thead>

        <tbody id="apprv_list_data_show">
            <?php
                $query3 = mysqli_query($con, "SELECT a.id as ids,a.created_on as created_at,a.created_by as crtd_by,a.stage_no as stageNo,a.*,b.*,c.*,c.id as empIds,d.*,d.id as orgId FROM hr_bonus_request a, master_type_dtls b, mstr_emp c, prj_organisation d WHERE a.b_type=b.mstr_type_value AND a.created_by=c.id AND a.org_id=d.id AND a.b_id IN (SELECT id FROM `hr_bonus` WHERE b_status=1) AND (a.b_status='0' || a.b_status='2') ORDER BY a.id DESC");
            
                $k = 1;
                while($rows = mysqli_fetch_object($query3)) {
                    $emp_id = $_SESSION['ERP_SESS_ID'];
                    $stageNo = $rows->stageNo;
            
                    //********Approved User Access
                    $getApproverList = getApproverList($con, $menuid, $stageNo);
                    
                    // echo 'getApproverList : '.$getApproverList.'---'.$stageNo;
                    // exit();
                    // $rows->crtd_by==$sessionid || 
                    if ($getApproverList==$sessionid) {
                    //********Approved User Access
                    $counter++;
                    $refid = $rows->ids;
                    $req_no = $rows->req_no;
                    $orgIds = $rows->orgId;
                    $getfield = "remarks"; //to fetch approved by id from details table
                    $dateView = date('d-m-Y', strtotime($rows->created_at));
                    $stsVls = $rows->b_status;
                    $refcolmn = "act_status";

                    // echo 'empIds :- '.$rows->empIds;
                    // echo 'hr_bonus_history, bns_id, '. $refid.', '.$getfield.', '.$refcolmn.'---';

                    if($stsVls == '0'){
                        $status = 'Request Raised';
                        $color = 'color:Orange';
                    }else{
                        $status =  getstatus($con, 'hr_bonus_request_history', 'br_id', $refid, $getfield, $refcolmn);
                        $color = 'color:green';
                    }
                    $bnsQry_a = mysqli_query($con,"SELECT * FROM master_type_dtls WHERE mstr_type_value='$rows->b_mode'");
                    $rows_a=mysqli_fetch_object($bnsQry_a);

                    $bnsQry_b = mysqli_query($con,"SELECT * FROM hr_bonus_request_history WHERE br_id='$rows->ids' ORDER BY id DESC LIMIT 1"); //*****New Added
                    $rows_b=mysqli_fetch_object($bnsQry_b);

                    $oqry = "SELECT SUM(bns_amt) as salary FROM hr_bonus_emp_list WHERE ebr_id='$refid'";
                    $orgQry = mysqli_query($con, $oqry);
                    $orgQry_a = mysqli_fetch_object($orgQry);
                    $orgSalary = $orgQry_a->salary;
                    $orgSalary = round($orgSalary, 2);
                    $oqry_a = "SELECT * FROM hr_bonus_emp_list WHERE ebr_id='$refid'";
                    $orgQry_b = mysqli_query($con, $oqry_a);
                    $emplist = mysqli_num_rows($orgQry_b);
            ?>
                        <tr>
                            <td><?=$counter;?></td>
                            <td><?=$req_no;?></td>
                            <td><?=$dateView;?></td>
                            <td><?=$rows->organisation;?></td>
                            <td><?=$rows->mstr_type_name;?></td>
                            <td><?=$rows->b_on;?></td>
                            <td><?=$rows_a->mstr_type_name;?></td>
                            <td><?=$emplist;?></td>
                            <td><?=$orgSalary;?></td>
                            <td style="<?php echo $color; ?>"><?=$status;?></td>
                            <td>
                                <?php
                                    $empid = $rows->crtd_by;
                                    $deptid = getdeptid($con, $empid);
                                    $stage_no = $stageNo;

                                    // echo $menuid.', '.$stage_no.', '.$stsVls.', '.''.', '.''.', '.$deptid.', '.''.', '.$empid.'<br/>';


                                    if ($stsVls == 0 || $stsVls == 2) {
                                        $data =  payliststatuswith($con, $menuid, $stage_no, $stsVls, '', '', $deptid, '', $empid);
                                        $color = 'color:Red';
                                    } else {
                                        $data = statuswithother($con, 'hr_bonus_request_history', 'br_id', $rows->ids, $stsVls, 'action_by');
                                        if($stsVls=='6'){
                                            $color = 'color:Red';
                                        }else{
                                            $color = 'color:Green';
                                        }
                                    }
                                ?>
                                <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                            </td>
                            <td><?=$rows_b->action_on;?></td>
                            <td class="text-center">
                                <!--<a href="view_bonus_request_list.php?ids=<?=$rows->ids;?>&viewid=2" class="btn btn-primary btn-xs fw-bolder">View</a>-->
                                <a onclick="window.open('<?php echo SITE_URL; ?>/basic/hr/bonus/view_bonus_request_list.php?ids=<?=$rows->ids;?>&viewid=2')" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                            </td>
                        </tr>

            <?php
                    }
                }
            ?>
            </tbody>
    </table>
</div>
                  