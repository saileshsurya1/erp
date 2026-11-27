<?php 
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../workflownotif.php');
    include('../../conditionsformatrix.php'); 
    require_once('../../../approvalmatrixfunction.php');
    // include('../../functions.php'); 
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
            <th class="text-center sorting">Date</th>
            <th class="text-center sorting">Bonus Type</th>
            <th class="text-center sorting">Bonus On</th>
            <th class="text-center sorting">Bonus Mode</th>
            <th class="text-center sorting">Applicable Form</th>
            <th class="text-center sorting">Bonus (%)</th>
            <th class="text-center sorting">Status</th>
            <th class="text-center sorting">Pending With</th>
            <th class="text-center sorting">Status Dt.</th>
            <th class="text-center sorting">Action</th>
            </tr>
        </thead>

        <tbody id="apprv_list_data_show">
            <?php
                $query3 = mysqli_query($con, "SELECT a.id as ids,a.*,b.*,c.*,c.id as empIds FROM hr_bonus a, master_type_dtls b, mstr_emp c WHERE a.b_type=b.mstr_type_value AND (a.b_status='0' || a.b_status='2') AND a.created_by=c.id ORDER BY a.id DESC");
            
                $k = 1;
                while($rows = mysqli_fetch_object($query3)) {
                    $sessionid = $_SESSION['ERP_SESS_ID'];
                    //********Approved User Access
                    $url = "master_hr/bonus/add_bonus_list.php";
                    $menuid = getMenuById($con, $url);
                    $getApproverList = getApproverList($con, $menuid, $rows->stage_no);
                    // echo 'Surya : '.$rows->created_by.'----'.$sessionid.'----'.$rows->stage_no.'----'.$menuid.'----'.$getApproverList;
                    // $rows->created_by==$sessionid || 
                    if ($getApproverList==$sessionid) {
                        //********Approved User Access
                        $counter++;
                        $refid = $rows->ids;
                        $getfield = "remarks"; //to fetch approved by id from details table
                        $dateView = date('d-m-Y', strtotime($rows->b_date));
                        $stsVls = $rows->b_status;
                        $refcolmn = "act_status";

                        // echo 'empIds :- '.$rows->empIds;
                        // echo 'hr_bonus_history, bns_id, '. $refid.', '.$getfield.', '.$refcolmn.'---';

                        if($stsVls == '0'){
                                $status = 'Request Raised';
                                $color = 'color:Orange';
                        }else{
                            $status =  getstatus($con, 'hr_bonus_history', 'bns_id', $refid, $getfield, $refcolmn);
                            $color = 'color:green';
                        }
                        $bnsQry_a = mysqli_query($con,"SELECT * FROM master_type_dtls WHERE mstr_type_value='$rows->b_mode'");
                        $rows_a=mysqli_fetch_object($bnsQry_a);

                        $bnsQry_b = mysqli_query($con,"SELECT * FROM hr_bonus_history WHERE bns_id='$rows->ids' ORDER BY id DESC LIMIT 1"); //*****New Added
                        $rows_b=mysqli_fetch_object($bnsQry_b);
            ?>
                        <tr>
                            <td><?=$counter;?></td>
                            <td><?=$dateView;?></td>
                            <td><?=$rows->mstr_type_name;?></td>
                            <td><?=$rows->b_on;?></td>
                            <td><?=$rows_a->mstr_type_name;?></td>
                            <td><?=$rows->applicable;?></td>
                            <td><?=$rows->b_per;?></td>
                            <td style="<?php echo $color; ?>"><?=$status;?></td>
                            <td>
                                <?php
                                    $empid = $rows->created_by;
                                    $deptid = getdeptid($con, $empid);
                                    $stage_no = $rows->stage_no;
                                    
                                    if ($stsVls == 0 || $stsVls == 2) {
                                        $data =  payliststatuswith($con, $menuid, $stage_no, $stsVls, '', '', $deptid, '', $empid);
                                        $color = 'color:Red';
                                    } else {
                                        $data = statuswithother($con, 'hr_bonus_history', 'bns_id', $rows->ids, $stsVls, 'action_by');
                                        $color = 'color:Green';
                                    }
                                ?>
                                <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                            </td>
                            <td><?=$rows_b->action_on;?></td>
                            <td class="text-center">
                                <!--<a onclick="window.open('<?php echo SITE_URL; ?>/basic/master_hr/bonus/bonus_view.php?ids=<?=$rows->ids;?>&viewid=2" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>-->
                                <a onclick="window.open('<?php echo SITE_URL; ?>/basic/master_hr/bonus/bonus_view.php?ids=<?=$rows->ids;?>&viewid=2')" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                            </td>
                        </tr>
            <?php
                   }
                }
            ?>
            </tbody>
    </table>
</div>
                  