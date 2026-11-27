<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php require_once('function.php'); ?>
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
                  if(isset($_POST['bm'])){
                  $bm = $_POST['bm'];
                  }else{
                  $bm = "";
                  }  
                   
                   
                  ?>

            <div class="form-row"> 
                <form method="post" class="mr-3" action="downld_vil_assign_reprt.php?project=<?php echo $project;?>&subproj=<?php echo $subproj;?>&bm=<?php echo $bm;?>&type=1"> 
                     <input type="submit"  name="smtdown_treport" value="PDF" class="btn btn-warning fw-bolder">
                  </form>
                    <form method="post" class="form-inline" action="downld_vil_assign_reprt_xlxs.php?project=<?php echo $project;?>&subproj=<?php echo $subproj;?>&bm=<?php echo $bm;?>&type=1">
                     <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success fw-bolder">
                  </form>
            </div>
          
      </div>
      <div class="panel-body p-1">
         <div class="table-responsive">
            <table class="table table-bordered" id="table2excel">
               <thead>
                  <?php     
                     if(isset($_POST['sprid'])){
                     
                     $project = $_POST['prid'];  
                     $subproj = $_POST['sprid']; 
                     
                     if($subproj!=''){
                     
                     $res = mysqli_query($con,"SELECT x.*, a.`distname`, b.`blockname`, c.`gpname`, f.bms,f.qty as assigqty,g.sub_bms,d.`villagename`,z.id FROM prj_order_add x, prj_order_details y, prj_order z, prj_district a, prj_block b, prj_gpanchayat c, prj_village d ,prj_vendor_assign e,prj_vndr_bms_assign f,prj_sub_bms g WHERE z.`project_name`='$project' AND y.`sp_name`='$subproj'AND x.`unique_id`=y.`unique_id` AND y.`unique_id`=z.`unique_id` AND a.`id`=x.`did` AND b.`id`=x.`bid` AND c.`id`=x.`gid` AND  d.`id`=x.`vid` AND e.project_id = z.id AND e.`unique_id`=f.`unique_id` AND f.bms=g.id  AND x.`habitatname`=f.`habitat` group by x.`habitatname`,f.bms");
                     
                     }
                     }
                     if(isset($_POST['bm'])){
                     
                     $project = $_POST['prid'];  
                     $subproj = $_POST['sprid']; 
                     $bm = $_POST['bm']; 
                     
                     
                     if($bm!=''){     
                     $res = mysqli_query($con,"SELECT x.*, a.`distname`, b.`blockname`, c.`gpname`, f.bms,f.qty as assigqty,g.sub_bms,d.`villagename`,z.id FROM prj_order_add x, prj_order_details y, prj_order z, prj_district a, prj_block b, prj_gpanchayat c, prj_village d ,prj_vendor_assign e,prj_vndr_bms_assign f,prj_sub_bms g WHERE z.`project_name`='$project' AND y.`sp_name`='$subproj'AND x.`unique_id`=y.`unique_id` AND y.`unique_id`=z.`unique_id` AND a.`id`=x.`did` AND b.`id`=x.`bid` AND c.`id`=x.`gid` AND  d.`id`=x.`vid` AND e.project_id = z.id AND e.`unique_id`=f.`unique_id` AND f.bms=g.id  AND x.`habitatname`=f.`habitat` AND f.bms='$bm'  group by x.`habitatname`,f.bms ");
                     
                     }
                     
                     
                     }
                     ?>
                  <tr>
                     <th>S/N</th>
                     <th>DIST</th>
                     <th>BLOCK</th>
                     <th>GP</th>
                     <th>HABITAT</th>
                     <th>BM</th>
                     <th>UNIT</th>
                     <th>ASSIGNED</th>
                     <th>PENDING</th>
                     <th>View</th>
                  </tr>
               </thead>
               <tbody>
                  <?php 
                     $count1=mysqli_num_rows($res);
                     $i = 1;
                     while($get_val = mysqli_fetch_object($res)) { ?>
                  <tr>
                     <td><?=$i;?></td>
                     <td><?=$get_val->distname?></td>
                     <td><?=$get_val->blockname?></td>
                     <td><?=$get_val->gpname?></td>
                     <td><?=$get_val->habitatname?></td>
                     <td><?=$get_val->sub_bms?></td>
                     <td>
                        <?php 
                           //Fetch Bom labour work expense  vendor qty
                           
                           $sql_work_qty = mysqli_query($con,"SELECT a.*  FROM `prj_order` x, prj_order_details y, `prj_bom_labour` a ,`prj_sub_bms` b WHERE  a.`project_id`=x.`id` AND a.`sub_work_lbr` ='$get_val->bms' AND b.`id`=a.`sub_work_lbr`  and x.`unique_id`=y.`unique_id` AND y.`sp_name`='$subproj' AND  x.`project_name` =  '$project' "); 
                           if(mysqli_num_rows($sql_work_qty)>0)
                           {
                           $sql_work_qty = mysqli_query($con,"SELECT SUM(a.vendor_qty) as total_vendor_qty  FROM `prj_order` x, prj_order_details y, `prj_bom_labour` a ,`prj_sub_bms` b WHERE  a.`project_id`=x.`id` AND a.`sub_work_lbr` ='$get_val->bms' AND b.`id`=a.`sub_work_lbr`  and x.`unique_id`=y.`unique_id` AND y.`sp_name`='$subproj' AND  x.`project_name` = '$project' "); 
                           
                           $row_work_qty=mysqli_fetch_object($sql_work_qty);
                           $work_qty=$row_work_qty->total_vendor_qty;
                           }
                           else
                           {
                           $work_qty=1;
                           }
                           $qty = $get_val->qty;
                           echo $unit = $work_qty*$qty;
                           ?>     
                     </td>
                     <td><?=$get_val->assigqty?></td>
                     <td><?php $pend = $unit - $get_val->assigqty; ?><?php echo $pend;?>  </td>
                     <td>
                        <button type="button" class="btn btn-success btn-xs" data-toggle="modal" data-target="#myModalns<?php echo $i; ?>"style="text-decoration:none;">
                        view
                        </button>
                        <div class="modal fade" id="myModalns<?php echo $i; ?>" tabindex="-1">
                           <div class="modal-dialog" style="border: 3px solid black;border-radius: 10px;width: 820px;">
                              <div class="modal-content" style="width: 815px;">
                                 <!-- Modal Header -->
                                 <div class="modal-header" style="text-align: center;">
                                    <h4 class="modal-title"><b>village Assign Report</b></h4>
                                    <h4 class="modal-title"><b></b></h4>
                                    <button type="button" class="close" data-dismiss="modal" style="margin-top: -40px !important;">&times;</button>
                                 </div>
                                 <!-- Modal body -->
                                 <div class="modal-body col-lg-12">
                                    <div class="col-lg-4">
                                       <b>DIST:</b><?=$get_val->distname?><br>
                                       <b>BLOCK:</b><?=$get_val->blockname?><br>
                                       <b> GP:</b><?=$get_val->gpname?><br>
                                    </div>
                                    <div class="col-lg-4">
                                       <b>HABITAT:</b><?=$get_val->habitatname?><br>
                                       <b>VILLAGE:</b><?=$get_val->villagename?><br>
                                       <b>BM:</b> <?=$get_val->sub_bms?><br>
                                    </div>
                                    <div class="col-lg-4">
                                       <b>QTY:</b> <?php echo $unit; ?><br>
                                       <b>ASSIGNED:</b><?=$get_val->assigqty?><br>
                                       <b>PENDING:</b> <?php echo $pend;?><br>
                                    </div>
                                 </div>
                                 <table class="table table-striped table-bordered table-hover">
                                    <thead>
                                       <tr>
                                          <th>SL. NO.</th>
                                          <th>VENDOR</th>
                                          <th>JOB NO.</th>
                                          <th>QTY</th>
                                          <th>ASSIGNED</th>
                                          <th>STATUS</th>
                                       </tr>
                                    </thead>
                                    <tbody>
                                       <?php 
                                          $ftqry = mysqli_query($con, "SELECT c.vendor_name, x.*,a.qty as assignqty FROM prj_vendor_assign x, prj_order y, prj_vndr_bms_assign a, prj_vendor c WHERE y.project_name='$project' AND x.spj_id='$subproj' AND x.project_id=y.id AND x.vendor_id=c.id AND x.unique_id=a.unique_id AND a.habitat='$get_val->habitatname' AND a.bms= '$get_val->bms'");
                                          $j=1;
                                          
                                          while ($ftobj = mysqli_fetch_object($ftqry)) {
                                          ?>                      
                                       <tr>
                                          <td><?php echo $j; ?></td>
                                          <td><?php echo $ftobj->vendor_name;?></td>
                                          <td><?php echo $ftobj->vendor_jo;?></td>
                                          <td><?php echo $qty;?></td>
                                          <td><?php echo $ftobj->assignqty;?></td>
                                          <td>
                                             <?php  $status = $ftobj->status;?>
                                             <?php  if($status=='0'){?> 
                                             <span style="font-size:11px; color:red;">CANCEL</span>
                                             <?php }?>    
                                             <?php  
                                                if($status=='2'){
                                                
                                                echo '<span style="font-size:11px; color:red;">CLOSE</span>';
                                                }        
                                                
                                                
                                                if($status=='1'){
                                                
                                                $workqry = mysqli_query($con,"SELECT *  FROM `prj_dpr_subwork` WHERE project_name = '$project' AND sub_prj_id = '$subproj' AND sub_work = '$get_val->bms' AND vendor_name = '$ftobj->vendor_id' AND `habitat`= '$get_val->habitatname' and did='$get_val->did' and bid='$get_val->bid' and gid='$get_val->gid'and vid='$get_val->vid' and work_percent=100"); 
                                                
                                                $get_data = mysqli_num_rows($workqry); 
                                                
                                                if($get_data>0){
                                                
                                                echo '<span style="font-size:11px; color:red;">COMPLETED</span>';
                                                }else{
                                                
                                                echo '<span style="font-size:11px; color:green;">PROGRESS</span>';
                                                }
                                                
                                                }
                                                ?>
                                          </td>
                                       </tr>
                                       <?php 
                                          $j++; 
                                          } 
                                          
                                          ?>
                                    </tbody>
                                 </table>
                                 <div class="col-lg-4">
                                 </div>
                                 <div class="col-lg-4">
                                 </div>
                                 <div class="col-lg-4 " align="right">
                                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                 </div>
                                 <!-- Modal footer -->
                                 <div class="modal-footer">
                                 </div>
                              </div>
                           </div>
                        </div>
                     </td>
                  </tr>
                  <?php 
                     $i++;
                     } 
                     
                     
                     ?>
                  <input type="hidden" name="count1" value="<?php echo $count1;?>" id="count1">
               </tbody>
            </table>
         </div>
      </div>
   </div>
</div>