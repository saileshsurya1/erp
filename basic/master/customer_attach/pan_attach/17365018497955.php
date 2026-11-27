<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include('../../approvalmatrixfunction.php'); ?>
<?php include('../conditionsformatrix.php'); ?>

<!-- Custom CSS -->
<link href="../css/startmin.css" rel="stylesheet">
<?php 
$sessionid=$_SESSION['ERP_SESS_ID'];
?>
<div class ="row">
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-body">
                <div class="panel tabbed-panel panel-info">
          
                    <div class="panel-body">
                        <div class="tab-content">

                            <div class="col-md-12 table-responsive">
                                <table class="table table-striped table-hover table-bordered tbl" id="Bill_approve_tbl1">
                                    <thead>
                                        <tr>
                                            <th>SL.NO</th>
                                            <th>Mailed from ID</th>
                                            <th>On Date</th>
                                            <th>Mailed by</th>
                                            <th>ATTACHMENT</th>
                                            <th>STATUS</th>
                                            <th>VIEW</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php 
                                    $i=0;
                                    //echo "SELECT `id`,`on_date`,`mailed_by`,`created_by`,`attachment`,`mailed_form_id`,`status`,`stage_no` FROM coll_inv_mailed_inf WHERE `status` IN (0,2,4)";
                                    $result=mysqli_query($con,"SELECT bl_prnt.*, prj.pname, sub_prj.spname, emp.fullname,coll_inv.bill_id,coll_inv.status,coll_inv.stage_no FROM prj_billprint AS bl_prnt LEFT JOIN prj_project AS prj ON bl_prnt.project_id = prj.id LEFT JOIN prj_subproject AS sub_prj ON bl_prnt.sp_id = sub_prj.id LEFT JOIN mstr_emp AS emp ON bl_prnt.collection_exe = emp.id LEFT JOIN coll_inv_mailed_inf AS coll_inv ON bl_prnt.id = coll_inv.bill_id WHERE bl_prnt.approve_status = '7' AND bl_prnt.inv_no!='' AND bl_prnt.bill_type='PI' AND coll_inv.bill_id!='' AND coll_inv.bill_type='PI' AND coll_inv.status IN (0,2,4)");
                                    if($result->num_rows > 0)
                                    {
                                        while($fetch= mysqli_fetch_object($result) )
                                        {
                                            $a=$fetch->mailed_form_id;
        
                                            $b=date("d-m-Y", strtotime($fetch->on_date));

                                            $c = $fetch->mailed_by;
                                            $file_name=$fetch->attachment;

                                            $ext=pathinfo($file_name,PATHINFO_EXTENSION);
                                            if($ext == "gif" || $ext == "jpeg" || $ext == "jpg" || $ext== "png"){
                                                $d='<a href="../collection/followup_attch/'.$fetch->attachment.'" target="_blank"><img alt="" src="../collection/followup_attch/'.$fetch->attachment.'" width="60px" height="60px" /></a>';
                                            }else{
                                                $d='<a href="../collection/followup_attch/'.$fetch->attachment.'" target="_blank">'.$fetch->attachment.'</a>';
                                            }

                                            $menuurl = "collection/invoice_copy_against_bill.php";
                                            $menuid = getMenuById($con,$menuurl);  
                                            $stat = $fetch->status;
                                            $stage_no = $fetch->stage_no;
                                            $table = "inv_copy_mailed_inf_appr";
                                            $fieldname = "inv_copy_inf_id";
                                            $refid = $fetch->id;
                                            $refcolmn = "aprvr_id";
                                            $dtlsstatuscol = "approve_status";
                                            $empid = $fetch->created_by;
                                            $deptid = getdeptid($con, $empid);
                                    
                                            echo $employeeid = getapprover($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                            $approver=explode(',', $employeeid);
                                            $pend_cont=count($approver);
                                            if($pend_cont>1){
                                                $condition1 = in_array($sessionid, $approver);
                                            }else{
                                                $condition1 = $employeeid == $sessionid;
                                            }
                                            if($condition1){
                                                if ($stat == 0 || $stat == 2) {

                                                    $data = payliststatuswith($con, $menuid, $stage_no, $stat, '','', $deptid, '', $empid, $table, $fieldname, $refcolmn, $dtlsstatuscol, "",  $refid);
                                                    //print_r($data);
                                                    $color1 = 'color:Red';
                                        
                                                } else {
                                        
                                                    $data = statuswithother($con, $table, $fieldname, $refid, $stat, $refcolmn);
                                                    $color1 = 'color:Green';
                                        
                                                }
                                        
                                                $e='<font color="' . $color1 . '">' . (!empty($data) ? $data : 'Not Available') . '</font>';
                                            
                                            ?>
                                            <tr>
                                                <td><?= $i ?></td>
                                                <td><?= $a ?></td>
                                                <td><?= $b ?></td>
                                                <td><?= $c ?></td>
                                                <td><?= $d ?></td>
                                                <td><?= $e ?></td>
                                                <td>
                                                    <?php 
                                                    if ( $fetch->created_by==$sessionid && $_POST['tab_type']==2 ){
                                                        if($fetch->status=='0' || $fetch->status=='3') {
                                                        $edit_html='<a href="../collection/add_inv_copy_mail_inf.php?edit_id='.$fetch->id.'" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>';
                                                        }else{
                                                        $edit_html=''; 
                                                        }
                                                    }else{
                                                      $edit_html='';
                                                    }
                                                    
                                                    ?>
                                                    <a href="../collection/view_inv_copy_inf.php?inv_inf_id=<?= $fetch->id ?>" class="btn btn-warning">view</a>
                                                    <?php
                                                    echo $edit_html;
                                                    ?>
                                                </td>
                                            </tr>
                                            <?php
                                            }
                                        }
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

<script type="text/javascript">

    //Pagination numbers
    $('#Bill_approve_tbl1').DataTable({

      "pagingType": "simple_numbers",

    });

</script>
