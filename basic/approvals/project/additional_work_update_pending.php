<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php //include('../conditionsformatrix.php'); ?>
<?php include('../functions.php'); ?>
<?php include('../../approvalmatrixfunction.php'); ?>
<!-- Data tables-->
<link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
<!-- Custom CSS -->
<link href="../css/startmin.css" rel="stylesheet">
<script>
	$(document).ready(function(){
	  //Pagination numbers
	  $('#mypend').DataTable({
	  	"pagingType": "simple_numbers"
	  });
	});
</script>
<div class ="row">
	<div class="col-lg-12">
		<div class="panel panel-default">
      <div class="panel-body">
        <!-- uy -->
        <?php
        $sessionid = $_SESSION['ERP_SESS_ID'];
        ?>
        <div class="panel tabbed-panel panel-primary">
        	<div class="panel-heading clearfix">
        		<div style="margin-left:20px;">
        			<ul class="nav nav-tabs" style="font-weight: bold">
        				<li class="active"><a href="#tab-primary-2" data-toggle="tab" aria-expanded="true">Pendings (<?php echo projectadjwork($con,$sessionid); ?>)</a></li>
        			</ul>
        		</div>
        	</div>
        	<div class="panel-body">
        		<div class="tab-content">
        			<div class="tab-pane fade active in" id="tab-primary-2">
        				<div class="table-responsive">
                  <?php 
                  $qry="SELECT prj_adj_job_subwork.*,prj_adj_job_subwork.id as pjid,prj_adj_job_subwork.created_on as created_date,prj_adj_job_dpr_work.*,prj_vendor.vendor_name as vendname,prj_project.pname,prj_subproject.spname,prj_sub_bms_rate.sub_bms,mstr_emp.fullname FROM prj_adj_job_subwork
                  LEFT JOIN prj_adj_job_dpr_work ON prj_adj_job_dpr_work.unique_id = prj_adj_job_subwork.unique_id 
                  LEFT JOIN mstr_emp ON mstr_emp.id = prj_adj_job_dpr_work.report_submit_by 
                  LEFT JOIN prj_vendor ON prj_vendor.id = prj_adj_job_subwork.vendor_name 
                  LEFT JOIN prj_project ON prj_project.id = prj_adj_job_subwork.project_name 
                  LEFT JOIN prj_subproject ON prj_subproject.id = prj_adj_job_subwork.sub_prj_id 
                  LEFT JOIN prj_sub_bms_rate ON prj_sub_bms_rate.id = prj_adj_job_subwork.sub_work 
                  ORDER BY created_date DESC";
                  $resb = mysqli_query($con,$qry);
                  ?>
                <table class="table table-bordered" id='pro_id' style="width:100%;">
                        <thead> 
                          <tr> 
                            <th>Sl. No.</th>
                            <th>J.O. Date</th>
                            <th>J.O. No</th>
                            <th>Project Name</th>
                            <th>Sub Project Name</th>
                            <th>BMS</th>
                            <th>Total Unit</th>
                            <th>Complete Unit</th>
                            <th>Work Value</th>  
                            <th>Work Percent</th>  
                            <th>Submitted By</th> 
                            <!-- <th>Approval</th> -->
                            <th>Operations</th>
                          </tr> 
                        </thead> 
                        <tbody>  
                                    
                          <?php
                            
                            $cnt=0;
                        while($fetchp=mysqli_fetch_object($resb)){
                          
                          
                          ?>
                           <?php 
                                    $menulink = "project/panel/all_approval_job_order_list.php";
                                    $menudlt="SELECT `id`,`menu_link` FROM master_menu WHERE menu_link ='".$menulink."'";
                                    $menudetails = mysqli_query($con,$menudlt);
                                    $menudetls=mysqli_fetch_object($menudetails);
                                    $menuid =  $menudetls->id;

                                    $sessionid =  $_SESSION['ERP_SESS_ID'];
                                    $emptype =  '';
                                    $totalstage =  $fetchp->totalapprovalstage;
                                    $approval_sqry = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '" . $menuid . "'");
                                    $getapproval = mysqli_fetch_object($approval_sqry);
                                    $parent_id = $getapproval->id;
                                    $totalstg="SELECT stage_id from module_approval_employee_details WHERE `main_parent_id`='$parent_id'";
                                    $totalstgqry=mysqli_query($con,$totalstg);
                                    $totalstages=mysqli_num_rows($totalstgqry);

                                    $currentstage =  $fetchp->currentapprovalstage;
                                    $nextstage =  $fetchp->nextapprovalstage;
                                    $status = $fetchp->status;
                                    $menuid=$menuid;
                                    $app_first=$fetchp->status;
                                ?>
                        <?php
                                      
                                      $prj_id = $fetchp->project_name;/// project id 
                                      $subprj_id = $fetchp->sub_prj_id; /// sunproject id
                                      $created_by_id = $fetchp->report_submit_by;
                                      $dptid= getdeptid($con,$created_by_id);
                                      $stage_no=$fetchp->currentapprovalstage;
                                      //$appfirstid =  getapprover($con,$menuid,$currentstage,$status,'','');
                                      $appfirstid =  getapprover($con,$menuid,$stage_no,$status,$prj_id,$subprj_id,$dptid,'',$created_by_id);
                                      $approver=explode(',', $appfirstid);
                                      
                                      if((in_array($sessionid,$approver) && $app_first==0) || (in_array($sessionid,$approver) && $app_first==2) ){
                                        $cnt++;
                                          ?>

                                            <tr> 
                                                <td><?php echo $cnt; ?></td>
                                                <td><?php echo $fetchp->created_on; ?></td> 
                                                <td><?php echo $fetchp->jo_no; ?></td>
                                                <td><?php echo $fetchp->pname; ?></td>
                                                <td><?php echo $fetchp->spname; ?></td>
                                                <?php 
                                                  if($fetchp->ptype == "1"){
                                                    $qry3="SELECT prj_sub_bms.sub_bms FROM prj_adj_job_subwork 
                                                    LEFT JOIN prj_sub_bms ON prj_sub_bms.id = prj_adj_job_subwork.sub_work 
                                                    WHERE prj_adj_job_subwork.sub_work = '$fetchp->sub_work'";
                                                    $res3 = mysqli_query($con,$qry3);
                                                    $sqlptype=mysqli_fetch_object($res3);
                                                    $subbms=$sqlptype->sub_bms;
                                                  }else{
                                                    $subbms=$fetchp->sub_bms;
                                                  }
                                                ?>
                                                <td><?php echo $subbms; ?></td>
                                                <td><?php echo $fetchp->total_unit; ?></td>
                                                <td><?php echo $fetchp->wrkng_unit; ?></td>
                                                <td><?php echo $fetchp->work_value; ?></td>
                                                <td><?php echo $fetchp->work_percent; ?></td>
                                                <td><?php echo $fetchp->fullname; ?></td>
                                             
                                                <td><a href="../project/panel/view_additional_daily_report_pending.php?id=<?=$fetchp->pjid;?>&uniq_id=<?php echo $fetchp->unique_id;?>" style="text-decoration:none;" class="btn btn-primary btn-xs">view</a></td>

                                            </tr> 
                                      <?php 
                                 }?>
                            

                          <?php 
                        }   ?>

                        </tbody>
                      </table>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- uy -->
        <!-- /.table-responsive -->
      </div>
      <!-- panel body ends-->
    </div>
  </div>
</div>

<!-- /row ends here -->