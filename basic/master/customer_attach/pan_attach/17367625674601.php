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
                                        <th>INV NO.</th>
                                        <th>DATE</th>
                                        <th>LOCATION</th>
                                        <th>FILE ARRIVAL</th>
                                        <th>FILE CLEAR</th>
                                        <th>ATTACHMENT</th>
                                        <th>STATUS</th>
                                        <th>VIEW</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php 
                                    $i=0;
                                    //echo "SELECT `id`,`on_date`,`mailed_by`,`created_by`,`attachment`,`mailed_form_id`,`status`,`stage_no` FROM coll_inv_mailed_inf WHERE `status` IN (0,2,4)";
                                    $result=mysqli_query($con,"SELECT x.id,x.tdate,x.location,x.arrival_date,x.next_followup,x.inv_no,y.clear_date,z.status,z.stage_no,z.id as atch_id,z.attachment,y.created_date,z.created_by FROM coll_bill_followup x,coll_bill_followup_clear y,coll_followup_atchmnt z WHERE x.id=y.followup_id AND x.inv_no=y.inv_no AND y.id=z.clr_id AND z.status IN (0,2,4)");
                                    if($result->num_rows > 0)
                                    {
                                        while($fetch= mysqli_fetch_object($result) )
                                        {

                                            $a=$fetch->inv_no;
        
                                            $b=date("d-m-Y", strtotime($fetch->created_date));
                                    
                                            $sql_loc = mysqli_query($con,"SELECT jccflowdept FROM coll_jccflowdept WHERE id='".$fetch->location."' ");
                                    
                                            $fetch_loc = mysqli_fetch_object($sql_loc);
                                    
                                            if($fetch_loc->jccflowdept!=""){
                                    
                                                $master_type_dtls_sql=mysqli_query($con,"SELECT id,mstr_type_value FROM master_type_dtls WHERE id='$fetch_loc->jccflowdept' AND parent_name='master-jccflowlocation'");
                                    
                                                if(mysqli_num_rows($master_type_dtls_sql)>0){
                                    
                                                $jccflowloc_row=mysqli_fetch_object($master_type_dtls_sql);
                                    
                                                $mstr_type_value=$jccflowloc_row->mstr_type_value;
                                    
                                                }
                                    
                                            }else{
                                    
                                                $mstr_type_value="";
                                    
                                            }
                                    
                                            $c = $mstr_type_value;
                                    
                                            $d=date("d-m-Y", strtotime($fetch->arrival_date));
                                    
                                            if($fetch->clear_date!='0000-00-00'){
                                                $e=date("d-m-Y", strtotime($fetch->clear_date));
                                            }else{
                                                $e="";
                                            }
                                            $file_name=$fetch->attachment;
                                            $ext=pathinfo($file_name,PATHINFO_EXTENSION);
                                            if($ext == "gif" || $ext == "jpeg" || $ext == "jpg" || $ext== "png"){
                                                $f='<a href="../collection/followup_attch/'.$fetch->attachment.'" target="_blank"><img alt="" src="../collection/followup_attch/'.$fetch->attachment.'" width="60px" height="60px" /></a>';
                                            }else{
                                                $f='<a href="../collection/followup_attch/'.$fetch->attachment.'" target="_blank">'.$fetch->attachment.'</a>';
                                            }

                                            $menuurl = "collection/followup_attachment.php";
                                            $menuid = getMenuById($con,$menuurl);  
                                            $stat = $fetch->status;
                                            $stage_no = $fetch->stage_no;
                                            $table = "followup_attch_appr";
                                            $fieldname = "attach_id";
                                            $refid = $fetch->atch_id;
                                            $refcolmn = "aprvr_id";
                                            $dtlsstatuscol = "approve_status";
                                            $empid = $fetch->created_by;
                                            $deptid = getdeptid($con, $empid);

                                            $employeeid = getapprover($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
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

                                            $g='<font color="' . $color1 . '">' . (!empty($data) ? $data : 'Not Available') . '</font>';
                                            
                                            ?>
                                            <tr>
                                                <td><?= ++$i ?></td>
                                                <td><?= $a ?></td>
                                                <td><?= $b ?></td>
                                                <td><?= $c ?></td>
                                                <td><?= $d ?></td>
                                                <td><?= $e ?></td>
                                                <td><?= $f ?></td>
                                                <td><?= $g ?></td>
                                                <td>
                                                    <a href="../collection/view_followup_attach.php?atch_id=<?= $fetch->atch_id ?>" class="btn btn-warning">view</a>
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
