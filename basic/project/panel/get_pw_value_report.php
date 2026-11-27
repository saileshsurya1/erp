<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<script>
   $(document).ready(function () {
     //Pagination numbers
     var count1 = $("#count1").val();
     if(count1>0){
     $('#table2excel').DataTable({
       dom: 'lBfrtip',
       scrollY: 300,
       //scrollX: true,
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
   }else{
   
     $('#table2excel').DataTable({
       dom: 'lBfrtip',
       //scrollY: 300,
       //scrollX: true,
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
   
   }
   });
</script>
<!-- VENDOR SEARCH -->
<?php if(isset($_POST['sprid'])){ ?>
<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
   <div class="panel panel-default">
      <div class="panel-heading">
            
         <?PHP 
            if(isset($_POST['prid'])){
            $project = $_POST['prid'];
            }else{
            $project = "";
            }
            if(isset($_POST['sprid'])){
            $subproj = $_POST['sprid'];
            }else{
            $subproj = "";
            }
             
             
            ?>
            <div class="form-row"> 
                  <form method="post" class="mr-3" action="downld_pw_value_reprt.php?project=<?php echo $project;?>&subproj=<?php echo $subproj;?>&type=1"> 
                  <input type="submit" name="smtdown_treport" value="PDF" class="btn btn-warning fw-bolder">
               </form>
                  <form method="post" class="form-inline" action="downld_pw_value_reprt_xlxs.php?project=<?php echo $project;?>&subproj=<?php echo $subproj;?>&type=1">
                  <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success fw-bolder">
               </form>
            </div>

      </div>
      <div class="panel-body p-1">
         <div class="table-responsive">
            <table class="table table-bordered" id="table2excel">
               <thead>
                  <tr>
                     <th>BM</th>
                     <th>DESCRIPTION</th>
                     <th>TOTAL V</th>
                     <th>COMP V</th>
                     <th>PEND V</th>
                     <th>VIEW</th>
                  </tr>
               </thead>
               <tbody>
                  <?php
                     $p_id = $_POST['prid'];
                     $sp_id = $_POST['sprid'];
                     
                     $ftqry = mysqli_query($con,"SELECT x.*, x.`id` as bid FROM `prj_bms_work_mstr` x, `prj_manpower_tow` y WHERE y.`project_id` = '$p_id' AND y.`sproject_id` ='$sp_id' AND x.`unique_id`=y.`unique_id`");
                     $count1=mysqli_num_rows($ftqry);
                     $i = 1;
                     while ($fetch = mysqli_fetch_object($ftqry)) {
                     
                     ?>                      
                  <tr>
                     <td><?php echo $fetch->bms_work; ?></td>
                     <td><?php echo $fetch->bms_work_alias; ?></td>
                     <td>
                        <?php 
                           $fetqry = mysqli_query($con,"SELECT x.*, a.`distname`, b.`blockname`, c.`gpname`, d.`villagename`, SUM(x.`qty`) as tq FROM prj_order_add x, prj_order_details y, prj_order z, prj_district a, prj_block b, prj_gpanchayat c, prj_village d WHERE z.`project_name`='$p_id' AND y.`sp_name`='$sp_id' AND x.`unique_id`=y.`unique_id` AND y.`unique_id`=z.`unique_id` AND a.`id`=x.`did` AND b.`id`=x.`bid` AND c.`id`=x.`gid` AND d.`id`=x.`vid`");
                           $ftobj = mysqli_fetch_object($fetqry);
                           $myqry = mysqli_query($con,"SELECT x.* FROM prj_bms_work_valuation x, prj_bms_valuation y WHERE x.`unique_id`=y.`unique_id` AND y.`project_id`='$p_id' AND y.`subprj_id`='$sp_id'");
                           $myobj = mysqli_fetch_object($myqry);
                           
                           if(isset($ftobj->tq)){
                             $tq = $ftobj->tq;
                           }else{
                             $tq = 0;
                           }
                           
                           if(isset($myobj->work_vlu)){
                             $cmb = $myobj->work_vlu;
                           }else{
                             $cmb = 0;
                           }
                           
                           $value = $tq*$cmb;
                           
                           echo $value;
                           
                           ?>
                     </td>
                     <td>
                        <?php
                           $ftqry = mysqli_query($con,"SELECT x.*, a.`distname`, b.`blockname`, c.`gpname`, d.`villagename` FROM prj_order_add x, prj_order_details y, prj_order z, prj_district a, prj_block b, prj_gpanchayat c, prj_village d WHERE z.`project_name`='$p_id' AND y.`sp_name`='$sp_id' AND x.`unique_id`=y.`unique_id` AND y.`unique_id`=z.`unique_id` AND a.`id`=x.`did` AND b.`id`=x.`bid` AND c.`id`=x.`gid` AND d.`id`=x.`vid`");
                           
                           
                           $totalcompval=0;
                           while ($fetobj= mysqli_fetch_object($ftqry)) {
                            $sqqry = mysqli_query($con,"SELECT c.vendor_name, x.*, b.sub_bms, b.id as bid,a.qty as assignqty FROM prj_vendor_assign x, prj_order y, prj_vndr_bms_assign a, prj_sub_bms b, prj_vendor c WHERE y.project_name='$p_id' AND x.spj_id='$sp_id' AND x.project_id=y.id AND x.vendor_id=c.id AND x.unique_id=a.unique_id AND a.habitat='$fetobj->habitatname' AND a.bms=b.id AND b.main_bms_id='$fetch->bid'");
                             $push_arr=array();
                              while($sqobj = mysqli_fetch_object($sqqry))
                              {
                               $sqqry2 = mysqli_query($con,"SELECT SUM(cmplt_unit) as cmplt_unit  FROM prj_dpr_subwork WHERE project_name='$p_id' AND sub_prj_id='$sp_id' AND habitat='$fetobj->habitatname' AND sub_work='$sqobj->bid' ");  // AND vendor_name='$sqobj->vendor_id'  and jo_no='$sqobj->vendor_jo'  
                               if(mysqli_num_rows($sqqry2)>0){
                               $sqobj2 = mysqli_fetch_object($sqqry2);
                               $compunit=($sqobj2->cmplt_unit!='')?$sqobj2->cmplt_unit:0;
                               }
                               else{
                                 $compunit=0;
                               }
                               
                           
                               array_push($push_arr,$compunit);
                              }
                           
                               
                               if (!in_array(0, $push_arr) && sizeof($push_arr)>0)
                               {
                                 $deptval=min($push_arr);
                               }
                               else{
                                 $deptval=0;
                               }
                               $totalcompval+= $cmb*$deptval;
                             }
                             ?>
                        <?php  
                           /*$bid = $fetch->bid;
                           $nwqry = mysqli_query($con,"SELECT work_value FROM prj_dpr_subwork WHERE project_name='$p_id' AND sub_prj_id='$sp_id' AND sub_work='$bid'");
                           $nwobj = mysqli_fetch_object($nwqry);
                           if(isset($nwobj->work_value)){
                             $work = $nwobj->work_value;
                           }else{
                             $work = 0;
                           }*/
                           echo $totalcompval;
                           ?>
                     </td>
                     <td><?php 
                        $total = $value - $totalcompval;
                        echo $total;
                        ?></td>
                     <td nowrap style="text-align:center;">
                        <a href="project_distwise_report.php?id=<?php echo $fetch->id; ?>&pid=<?php echo $p_id; ?>&spid=<?php echo $sp_id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a> 
                     </td>
                  </tr>
                  <?php $i++; } ?>
                  <input type="hidden" name="count1" value="<?php echo $count1;?>" id="count1">
               </tbody>
            </table>
         </div>
      </div>
   </div>
</div>
<?php } ?>