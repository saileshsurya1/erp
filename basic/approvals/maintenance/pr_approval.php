<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>



<script>
  $(document).ready(function() {
    $('#maintain_table').DataTable({
        responsive: true,
        pagingType: "full_numbers",
        
        "bDestroy": true
    });
  });
</script>
<script>
$(document).ready(function(){
 
  $('#pr').tooltip({
    'selector': '',
    'placement': 'top',
    'container':'body'
  }); 
   $('#st_date').tooltip({
    'selector': '',
    'placement': 'top',
    'container':'body'
  }); 
    $('#st_by').tooltip({
    'selector': '',
    'placement': 'top',
    'container':'body'
  }); 
  
});
</script>

                <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">CMC Approve Request</h4>
                        <!--  <span><button onClick='javascript:location.href="cmc_material.php"' class="btn btn-warning mr-2" style="font-weight: bold; float: right; margin-bottom: 20px;">Back to List</button>
                </span> -->
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
    
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
                
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                                     <div class="panel-heading" style="height: 40px;">
                                
                                    
                                        <span>
                                   <!--  <button onClick='javascript:location.href="cmc_procrument.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD PROCRUMENT</button> -->
                                     </span>
                                   
                            </div> 
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive" style="padding:10px;">
                                    <table class="table table-striped" id="maintain_table">
                                        <thead> 
                                            <tr> 
                                                <th>SlNO</th>
                                                <th>Req Date</th>
                                                <th id="pr" data-toggle="tooltip" title="Procrument Number">CMC Pr No.</th>
                                                <th>Project</th>
                                                <th>Sub Project</th>
                                                <th>Placed By</th>
                                                <th>Status</th>
                                                <th id="st_date" data-toggle="tooltip" title="Status Approval Date">ST Date</th>
                                                <th id="st_by" data-toggle="tooltip" title="Status Approved BY">STBT</th>
                                                <th>Operation</th>
                                                
                                                
                                            </tr> 
                                        </thead> 
                                        <tbody>

<?php
              if($_SESSION['ERP_SESS_ID'] == '89')
              {
                    
                $result = mysqli_query($con,"SELECT * FROM `main_pr_req` WHERE `approval`='0' AND `status`='1' ORDER BY id DESC"); 
            }
            else if($_SESSION['ERP_SESS_ID'] == '1' || $_SESSION['ERP_SESS_ID'] == '12')
                 {
                    
                $result = mysqli_query($con,"SELECT * FROM `main_pr_req` WHERE `approval`='1' AND `status`='1' ORDER BY id DESC"); 
            }
            //  else if($_SESSION['ERP_SESS_ID'] == '174')
            //      {
                    
            //     $result = mysqli_query($con,"SELECT * FROM `main_pr_req` WHERE `approval`IN ('2','3')AND status='1'"); 
            // }
                // $result1 = mysqli_query($con,"SELECT x.*,x.id as xid,y.* FROM main_material_add x,prj_material y WHERE x.project_id ='$p_id' AND x.subproject_id = '$s_id' AND x.material = y.id");
                 
                 $i=1; 
  
    if($_SESSION['ERP_SESS_ID'] == '89' || $_SESSION['ERP_SESS_ID'] == '1' || $_SESSION['ERP_SESS_ID'] == '12')
            {
     
    while($fetch=mysqli_fetch_object($result))
        {
?>
                                   
                    <tr>  
                     <td><?php echo $i;?></td> 
                     
                      <td><?php echo $fetch->present_date;?></td> 
                       <td><?php echo $fetch->cmcpr_no;?></td> 
                         
                         <td><?php 
                         $project = mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`= '$fetch->project_id'AND status='1'");
                         $fetch_prj = mysqli_fetch_object($project);
                         echo $fetch_prj->pname;?></td> 
                         <td>
                           <?php
                           $sub_project = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE `id`= '$fetch->subprj_id'AND status='1'");
                           $fetch_subprj = mysqli_fetch_object($sub_project);
                           echo $fetch_subprj->spname;
                           ?>
                         </td>
                         <td>
                           <?php
                           $name = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch->placed_by'AND status='1'");
                           $fetch_name = mysqli_fetch_object($name);
                           echo $fetch_name->fullname;
                           ?>
                         </td>
                      <td><?php if($fetch->approval == '0')
                      {
                        echo "<i style=color:#FF8C00;>Waiting For 1st stage Approval</i> ";
                      }
                      else if($fetch->approval == '1')
                      {
                        echo "<i style=color:#DAA520;>Waiting For 2nd stage Approval</i>";
                      }
                      else if($fetch->approval == '2')
                      {
                        echo "<i style=color:#008000;><b>Approved</b></i>";
                      }
                       else if($fetch->approval == '3')
                      {
                        echo "<i style=color:#FF6347;><b>Rejected</b></i>";
                      }
                       
                      ?></td> 
                     
                        <td><?php if( $fetch->update_date != '0000-00-00'){echo $fetch->update_date;}?></td>
                      <td>
                        <?php
                         if($fetch->approval == '1')
                        {
                          echo "Paresh kumar Samantray";
                       }
                        else if($fetch->approval == '2')
                        {
                          echo "Debajyoti Gupta";
                       }
                         
                        else if($fetch->approval == '3')
                        {
                         $name = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch->reject_by'");
                           $fetch_name = mysqli_fetch_object($name);
                           echo $fetch_name->fullname;
                       }
                           ?>
                      </td> 
                      <td><a href="<?php echo SITE_URL;?>/basic/maintenance/cmc_panel/pr_detaildata.php?p_id=<?php echo $fetch->id; ?>&ex=1&pg=pndng" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>VIEW</b></a></td>
                         
                    </tr>
<?php $i++; }
}
?>

                      </tbody>
                                    </table>

                                </div>
                                <!-- /.table-responsive -->
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>                          
                 <!-- //Body Ends Here -->      
                </div>
                <!-- /.row -->
            