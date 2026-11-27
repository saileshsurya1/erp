<?php include("../../config.php"); ?>
<script>
    $(document).ready(function () {
      //Pagination numbers
      $('#dlrtbl').DataTable({
                dom: 'lBfrtip',
                scrollY: 300,
                scrollX: true,
                buttons: [
              {extend: 'copy'},
              {extend: 'csv'},
              {extend: 'excel'},
              {extend: 'pdfHtml5',orientation: 'landscape',pageSize: 'LEGAL'},
              {extend: 'print',
                  customize: function(win) {
                      $(win.document.body).addClass('white-bg');
                      $(win.document.body).css('font-size', '10px');
                      $(win.document.body).find('table')
                              .addClass('compact')
                              .css('font-size', 'inherit');
          }
            }
        ]
      });
    });
</script>
<?php 
if(isset($_POST['emp_id']) && $_POST['emp_id']!=''){
$emp_id=$_POST['emp_id'];
$srch_emp="AND b.id='$emp_id'";
}else{
$srch_emp="AND 1=1";   
}
?>
<legend><h5><b>PR Tracker Details:-</b></h5></legend>
<div class="col-lg-12">
    <div class="panel panel-default">
        <div class="panel-heading" style="height: 40px;">
        
        <div class="row">
        <div class="col-lg-12">
            
            <?php 
                if(isset($_POST['pr_type'])){
                $pr_type = $_POST['pr_type'];
                }else{
                $pr_type ="";  
                }
                if(isset($_POST['emp_id'])){
                $emp_id = $_POST['emp_id'];
                }else{
                $emp_id ="";  
                }
            ?>
            <span style="float:right;">
            <form method="post" class="form-inline" action="downld_pr_tracker_reprt.php?pr_type=<?php echo $pr_type;?>&emp_id=<?php echo $emp_id;?>&type=1"> 
                <input type="submit" style="margin-left: 10px;" name="smtdown_treport" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
            </form>
            </span>
            <span style="float:right;">
            <form method="post" class="form-inline" action="downld_pr_tracker_reprt_xlxs.php?pr_type=<?php echo $pr_type;?>&emp_id=<?php echo $emp_id;?>&type=1">
                <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
            </form>
            
            </span>
            </div>
          
        </div>
        </div>
        <div class="panel-body">
            <div class="table-responsive">
                <table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">
                    <thead>
                      <tr>
                        <th>Sl. No.</th>
                        <th>PR No.</th>
                        <th>PR Date</th>
                        <th>PR Type</th>
                        <th>Request By</th>
                        <th>Approved Date</th>
                        <th>Complete Date</th>
                        <th>Status</th>
                        <th>Ageing</th>
                        <th>Operation</th>
                      </tr>
                    </thead>

                    <tbody>
                    <?php
                    $i=1;
                    $pr_type = $_POST['pr_type'];
                    if($pr_type=="EPC"){
                    $sql="SELECT x.*, a.`approval_date`, b.`fullname` FROM `prj_requisition` x, `prj_req_approval` a, `mstr_emp` b WHERE x.`unique_id` = a.`unique_id` AND x.`req_person` = b.`id` $srch_emp AND x.`project_type` in('EPC', 'Office')  AND a.`approve` NOT IN('0') GROUP BY x.`reqno` ORDER BY x.`reqno` asc";
                    $result = mysqli_query($con,$sql);               




                    while($fetch=mysqli_fetch_object($result))

                    {
                    ?>
                    <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $fetch->reqno;?></td>
                        <td><?php echo date('d-m-Y',strtotime($fetch->created_on));?></td>
                        <td><?php echo $fetch->project_type;?></td>
                        <td><?php echo $fetch->fullname;?></td>
                        <td><?php echo date('d-m-Y',strtotime($fetch->approval_date));?></td>   
                        <td>
                        <?php
                        $qrt1 = mysqli_query($con,"SELECT SUM(x.`final_qty`) as fnq FROM prj_requisition_bom x, prj_requisition y WHERE x.`unique_id` = y.`unique_id`AND y.`project_type` in('EPC', 'Office')  AND x.`unique_id` = '$fetch->unique_id' ");
                        $ftc2 = mysqli_fetch_object($qrt1);

                        $qrt2 = mysqli_query($con,"SELECT SUM(y.`qty`)as `dsq` FROM `prj_quote_material_vitual_table` y,`prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND a.`follow_up_status` NOT IN('4', '8') AND a.`ptrm_type` = 'EPC' AND y.`pr_no` = '$fetch->reqno'") ;            
                        $ftc1 = mysqli_fetch_object($qrt2);

                        $qrt3 = mysqli_query($con,"SELECT a.* FROM `prj_quote_material_vitual_table` x, `prj_po_order` a WHERE a.`status`='1' AND x.`unique_id` = a.`unique_id` AND a.`ptrm_type` = 'EPC' AND x.`pr_no` = '$fetch->reqno' ORDER BY a.`created_on` DESC");
                        $ftc3 = mysqli_fetch_object($qrt3);
                        if(isset($ftc3->created_on) && ($ftc1->dsq>=$ftc2->fnq)){
                        echo date('d-m-Y', strtotime($ftc3->created_on));
                        }
                        else{
                        echo '';
                        }
                        ?>
                        </td>
                        <td><?php  if($ftc1->dsq==0) { echo "<b style='color:red;font-weight:bold;'>Pending</b>"; } else if($ftc1->dsq>=$ftc2->fnq){ echo "<b style='color:green;font-weight:bold;'>Completed</b>"; } else{ echo "<b style='color:orange;font-weight:bold;'>In Progress</b>"; } ?></td>
                        <td>
                        <?php
                        if(($ftc1->dsq>=$ftc2->fnq) && isset($ftc3->created_on)){

                        $start_dte = new DateTime($fetch->approval_date);
                        $end_dte = new DateTime($ftc3->created_on);
                        $interval = $start_dte->diff($end_dte);
                        echo $interval->days." days";
                        }else{
                        $to_dte = date('Y-m-d h:i:s');
                        $start_dte = new DateTime($fetch->approval_date);
                        $end_dte = new DateTime($to_dte);            
                        $interval = $start_dte->diff($end_dte);
                        echo $interval->days." days";
                        }
                        ?>
                        </td>    
                        <td nowrap>
                        <a onClick="window.open('getprdetails.php?id=<?php echo $fetch->reqno; ?>&u_id=<?php echo $fetch->unique_id; ?>', '_blank','width=960,height=500')" style="text-decoration:none;" class="btn btn-success btn-xs"   ><b>View</b></a>


                        </td>
                    </tr>
                    <?php $i++; } 
                    }else if($pr_type=="CMC"){
                    $result = mysqli_query($con,"SELECT x.*, b.`fullname` FROM `main_pr_req` x, `mstr_emp` b WHERE x.`contact_person` = b.`id` $srch_emp AND x.`approval` = '2' GROUP BY x.`cmcpr_no` ORDER BY x.`cmcpr_no` asc");               




                    while($fetch=mysqli_fetch_object($result))

                    {
                    $qrt4 = mysqli_query($con,"SELECT x.`approve_dt` as approve_date FROM main_approval_accept x, main_pr_req y WHERE x.`rel_id` = y.`id` AND x.`id` = '$fetch->id' GROUP BY x.`id` DESC ");
                    $ftc4 = mysqli_fetch_object($qrt4);
                    ?>
                    <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $fetch->cmcpr_no;?></td>
                        <td><?php echo date('d-m-Y',strtotime($fetch->present_date));?></td>
                        <td>CMC</td>
                        <td><?php echo $fetch->fullname;?></td>
                        <td><?php echo date('d-m-Y',strtotime($ftc4->approve_date));?></td>   
                        <td>
                        <?php
                        $qrt1 = mysqli_query($con,"SELECT SUM(x.`qty`) as fnq FROM main_pr_req_detail x, main_pr_req y WHERE x.`rel_id` = y.`id` AND x.`rel_id` = '$fetch->id' ");
                        $ftc2 = mysqli_fetch_object($qrt1);

                        $qrt2 = mysqli_query($con,"SELECT SUM(y.`qty`)as `dsq` FROM `prj_quote_material_vitual_table` y,`prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND a.`follow_up_status` NOT IN('4', '8') AND a.`ptrm_type` = 'CMC' AND y.`pr_no` = '$fetch->cmcpr_no'") ;            
                        $ftc1 = mysqli_fetch_object($qrt2);

                        $qrt3 = mysqli_query($con,"SELECT a.* FROM `prj_quote_material_vitual_table` x, `prj_po_order` a WHERE a.`status`='1' AND x.`unique_id` = a.`unique_id` AND a.`ptrm_type` = 'CMC' AND x.`pr_no` = '$fetch->cmcpr_no' ORDER BY a.`created_on` DESC");
                        $ftc3 = mysqli_fetch_object($qrt3);
                        if(isset($ftc3->created_on) && ($ftc1->dsq>=$ftc2->fnq)){
                        echo date('d-m-Y', strtotime($ftc3->created_on));
                        }
                        else{
                        echo '';
                        }

                        ?>
                        </td>
                        <td><?php  if($ftc1->dsq==0) { echo "<b style='color:red;font-weight:bold;'>Pending</b>"; } else if($ftc1->dsq>=$ftc2->fnq){ echo "<b style='color:green;font-weight:bold;'>Completed</b>"; } else{ echo "<b style='color:orange;font-weight:bold;'>In Progress</b>"; } ?></td>
                        <td>
                        <?php
                        if(($ftc1->dsq>=$ftc2->fnq) && isset($ftc3->created_on)){

                        $start_dte = new DateTime($ftc4->approve_date);
                        $end_dte = new DateTime($ftc3->created_on);
                        $interval = $start_dte->diff($end_dte);
                        echo $interval->days." days";
                        }else{
                        $to_dte = date('Y-m-d h:i:s');
                        $start_dte = new DateTime($ftc4->approve_date);
                        $end_dte = new DateTime($to_dte);            
                        $interval = $start_dte->diff($end_dte);
                        echo $interval->days." days";
                        }
                        ?>
                        </td>    
                        <td nowrap>
                        <a onClick="window.open('getcmcprdetails.php?id=<?php echo $fetch->cmcpr_no; ?>&u_id=<?php echo $fetch->id; ?>', '_blank','width=960,height=500')" style="text-decoration:none;" class="btn btn-success btn-xs"   ><b>View</b></a>


                        </td>
                    </tr>
                    <?php $i++; } 
                    } else if($pr_type=="RESCOCMC"){
                    $sql = "SELECT x.*,  b.`fullname` FROM `resco_pr_req` x, `mstr_emp` b WHERE x.`contact_person` = b.`id` $srch_emp AND x.`approval` = '2' GROUP BY x.`rescopr_no` ORDER BY x.`rescopr_no` asc";
                    $result = mysqli_query($con,$sql);               




                    while($fetch=mysqli_fetch_object($result))

                    {
                    $qrt4 = mysqli_query($con,"SELECT x.`approve_dt` as approve_date FROM resco_approval_accept x, resco_pr_req y WHERE x.`rel_id` = y.`id` AND x.`id` = '$fetch->id' GROUP BY x.`id` DESC ");
                    $ftc4 = mysqli_fetch_object($qrt4);

                    ?>
                    <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php echo $fetch->rescopr_no;?></td>
                    <td><?php echo date('d-m-Y',strtotime($fetch->present_date));?></td>
                    <td>CMC</td>
                    <td><?php echo $fetch->fullname;?></td>
                    <td><?php echo date('d-m-Y',strtotime($ftc4->approve_date));?></td>   
                    <td>
                    <?php
                    $qrt1 = mysqli_query($con,"SELECT SUM(x.`qty`) as fnq FROM resco_pr_req_details x, resco_pr_req y WHERE x.`unique_id` = y.`unique_id` AND x.`unique_id` = '$fetch->unique_id' ");
                    $ftc2 = mysqli_fetch_object($qrt1);

                    $qrt2 = mysqli_query($con,"SELECT SUM(y.`qty`)as `dsq` FROM `prj_quote_material_vitual_table` y,`prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND a.`follow_up_status` NOT IN('4', '8') AND a.`ptrm_type` = 'RESCO CMC' AND y.`pr_no` = '$fetch->rescopr_no'") ;            
                    $ftc1 = mysqli_fetch_object($qrt2);

                    $qrt3 = mysqli_query($con,"SELECT a.* FROM `prj_quote_material_vitual_table` x, `prj_po_order` a WHERE a.`status`='1' AND x.`unique_id` = a.`unique_id` AND a.`ptrm_type` = 'RESCO CMC' AND x.`pr_no` = '$fetch->rescopr_no' ORDER BY a.`created_on` DESC");
                    $ftc3 = mysqli_fetch_object($qrt3);
                    if(isset($ftc3->created_on) && ($ftc1->dsq>=$ftc2->fnq)){
                    echo date('d-m-Y', strtotime($ftc3->created_on));
                    }
                    else{
                    echo '';
                    }
                    ?>
                    </td>
                    <td><?php  if($ftc1->dsq==0) { echo "<b style='color:red;font-weight:bold;'>Pending</b>"; } else if($ftc1->dsq>=$ftc2->fnq){ echo "<b style='color:green;font-weight:bold;'>Completed</b>"; } else{ echo "<b style='color:orange;font-weight:bold;'>In Progress</b>"; } ?></td>
                    <td>
                    <?php
                    if(($ftc1->dsq>=$ftc2->fnq) && isset($ftc3->created_on)){

                    $start_dte = new DateTime($ftc4->approve_date);
                    $end_dte = new DateTime($ftc3->created_on);
                    $interval = $start_dte->diff($end_dte);
                    echo $interval->days." days";
                    }else{
                    $to_dte = date('Y-m-d h:i:s');
                    $start_dte = new DateTime($ftc4->approve_date);
                    $end_dte = new DateTime($to_dte);            
                    $interval = $start_dte->diff($end_dte);
                    echo $interval->days." days";
                    }
                    ?>
                    </td>    
                    <td nowrap>
                    <a onClick="window.open('getrescocmcprdetails.php?id=<?php echo $fetch->rescopr_no; ?>&u_id=<?php echo $fetch->id; ?>', '_blank','width=960,height=500')" style="text-decoration:none;" class="btn btn-success btn-xs"   ><b>View</b></a>


                    </td>
                    </tr>
                    <?php $i++; }  
                    }else if($pr_type=="ASSETS"){
                    $sql="SELECT x.*, y.`date` as approve_date,  b.`fullname` FROM `aset_pr` x, `aset_req_details` y, `mstr_emp` b WHERE x.`req_by` = b.`id` $srch_emp AND x.`status` = '1' AND x.id = y.asset_id GROUP BY x.`aset_pr_no` ORDER BY x.`aset_pr_no` asc";
                    $result = mysqli_query($con,$sql);               




                    while($fetch=mysqli_fetch_object($result))

                    {
                    ?>
                    <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $fetch->aset_pr_no;?></td>
                        <td><?php echo date('d-m-Y',strtotime($fetch->created_on));?></td>
                        <td>CMC</td>
                        <td><?php echo $fetch->fullname;?></td>
                        <td><?php echo date('d-m-Y',strtotime($fetch->approve_date));?></td>   
                        <td>
                        <?php
                        $qrt1 = mysqli_query($con,"SELECT SUM(x.`qty`) as fnq FROM aset_pr_detail x, aset_pr y WHERE x.`last_id` = y.`id` AND x.`id` = '$fetch->id' ");
                        $ftc2 = mysqli_fetch_object($qrt1);

                        $qrt2 = mysqli_query($con,"SELECT SUM(y.`qty`)as `dsq` FROM `prj_quote_material_vitual_table` y,`prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND a.`follow_up_status` NOT IN('4', '8') AND a.`ptrm_type` = 'ASSETS' AND y.`pr_no` = '$fetch->aset_pr_no'") ;            
                        $ftc1 = mysqli_fetch_object($qrt2);

                        $qrt3 = mysqli_query($con,"SELECT a.* FROM `prj_quote_material_vitual_table` x, `prj_po_order` a WHERE a.`status`='1' AND x.`unique_id` = a.`unique_id` AND a.`ptrm_type` = 'ASSETS' AND x.`pr_no` = '$fetch->aset_pr_no' ORDER BY a.`created_on` DESC");
                        $ftc3 = mysqli_fetch_object($qrt3);
                        if(isset($ftc3->created_on) && ($ftc1->dsq>=$ftc2->fnq)){
                        echo date('d-m-Y', strtotime($ftc3->created_on));
                        }
                        else{
                        echo '';
                        }

                        ?>
                        </td>
                        <td><?php  if($ftc1->dsq==0) { echo "<b style='color:red;font-weight:bold;'>Pending</b>"; } else if($ftc1->dsq>=$ftc2->fnq){ echo "<b style='color:green;font-weight:bold;'>Completed</b>"; } else{ echo "<b style='color:orange;font-weight:bold;'>In Progress</b>"; } ?></td>
                        <td>
                        <?php
                        if(($ftc1->dsq>=$ftc2->fnq) && isset($ftc3->created_on)){

                        $start_dte = new DateTime($fetch->approve_date);
                        $end_dte = new DateTime($ftc3->created_on);
                        $interval = $start_dte->diff($end_dte);
                        echo $interval->days." days";
                        }else{
                        $to_dte = date('Y-m-d h:i:s');
                        $start_dte = new DateTime($fetch->approve_date);
                        $end_dte = new DateTime($to_dte);            
                        $interval = $start_dte->diff($end_dte);
                        echo $interval->days." days";
                        }
                        ?>
                        </td>    
                        <td nowrap>
                        <a onClick="window.open('getassetsprdetails.php?id=<?php echo $fetch->aset_pr_no; ?>&u_id=<?php echo $fetch->id; ?>', '_blank','width=960,height=500')" style="text-decoration:none;" class="btn btn-success btn-xs"   ><b>View</b></a>


                        </td>
                    </tr>
                    <?php $i++; }
                    }?>
                        
                    </tbody>
                    
                </table>
            </div>
            </div>
    </div>
    <!-- /.table-responsive -->
</div>
<!-- /.panel-body -->


                        