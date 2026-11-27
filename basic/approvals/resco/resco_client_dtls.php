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
<?php
  $url = 'resco/resco_panel/clientlist.php';
  $menuid = getMenuById($con, $url);
	$maintable = "resco_add_client";
	$mainstatus = "apval_status"; //= main table
	$mainstage = "currentapprovalstage"; //= main table
	$maincreated_by = "created_by";
	$histrytable = "resco_add_client_apvl"; // history table 

	$pending_count = gettotal_pendingcount($con, $maintable, $mainstatus, $mainstage, $menuid, 'subprj_id', $maincreated_by, $histrytable);
  if ($pending_count[0] > 0) {
    $pending_cunt = $pending_count[0];
	} else {
	    $pending_cunt = 0;
	}
?>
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
        				<li class="active"><a href="#tab-primary-2" data-toggle="tab" aria-expanded="true">Pendings (<?php echo $pending_cunt; ?>)</a></li>
        			</ul>
        		</div>
        	</div>
        	<div class="panel-body">
        		<div class="tab-content">
        			<div class="tab-pane fade active in" id="tab-primary-2">
        				<div class="table-responsive">
        					<table id="mypend" class="table table-striped table-hover table-bordered" width="100%">
        						<thead>
        							<tr style="background-color:#a2fc8b;">
        								<th>SlNO</th>
                        <th>Project</th>
                        <th>Sub-Project</th>
                        <th>Client</th>
                        <th>Address</th>
                        <th>GST IN</th>
                        <th>Cell</th>
                        <th>Mail</th>
                        <th>Status</th>
                        <th>Status Details</th>
                        <th>Details</th>
        							</tr> 
        						</thead>
        						<tbody>
                      <?php
                      $i = 0;
									    $peding_stg = " AND (reco_clnt.`apval_status`= '0' OR reco_clnt.`apval_status`= '2') ";
								      $result = mysqli_query($con,"SELECT reco_clnt.*,reco_clnt.id AS primryid, reco_clnt.created_by AS created_by_id, fin_cusmr.*, prj.pname, subprj.spname FROM resco_add_client AS reco_clnt 
								      LEFT JOIN fin_customers AS fin_cusmr ON reco_clnt.client_id = fin_cusmr.id 
								      LEFT JOIN prj_project AS prj ON  reco_clnt.prj_id= prj.id
								      LEFT JOIN prj_subproject AS subprj ON  reco_clnt.subprj_id= subprj.id WHERE reco_clnt.status='1' ".$peding_stg." ORDER BY reco_clnt.`id` DESC");
								      
                      while ($fetch = mysqli_fetch_object($result)){
								      	$i++;
								      	$stage_no = $fetch->currentapprovalstage;  /// current stage 
									      $apval_status = $fetch->apval_status; /// approval stage
									      $prj_id = $fetch->prj_id; /// project id 
									      $subprj_id = $fetch->subprj_id; /// sunproject id
									      $created_by = $fetch->created_by_id;

									      $dptid= getdeptid($con,$created_by); // get department id 

									      //- Status With
									      $history_fornid = "clint_id"; // history table foreign id
									      $maintbl_id = $fetch->primryid; // - main table id
									      $histry_apvlid = "approve_by"; //= history table id
									      $histry_act_status = 'status'; //= history table
									      $histry_remrk = "approve_status"; //history table

									      if($apval_status == '0'){
									        $status = 'Request Raised';
									        $color = 'color:Orange';
									      }else{
									        //$status =  getstatus($con,$histrytable,$history_fornid,$maintbl_id,$histry_remrk,$histry_act_status);
									        $status =  getstatus($con,'resco_add_client_apvl','clint_id',$fetch->primryid,'approve_status','status');
									        if($apval_status == 1)$color = 'color:Green';
									        if($apval_status == 2)$color = 'color:Orange';
									        if($apval_status == 3)$color = 'color:blue';
									        if($apval_status == 6)$color = 'color:red';
									         
									      }

									      if($apval_status == 0 || $apval_status == 2)
									      {
									        $data =  payliststatuswith($con,$menuid,$stage_no, $apval_status,$prj_id,$subprj_id,$dptid,'',$created_by);
									        
									      }
									     
									      $approver =  checkbutton($con, $menuid, $stage_no, $apval_status, $prj_id, $subprj_id, $dptid, "", $histrytable='', $history_fornid='', $maintbl_id='', $histry_apvlid='', $histry_act_status='', $created_by);

                        $approvers_array = explode(",", $approver);
                        if (in_array($sessionid, $approvers_array) && ($apval_status == 0 || $apval_status == 2)) {
										      ?>
										      <tr>
										      	<td><?=$i ?></td>
										      	<td><?=$fetch->pname?></td>
										      	<td><?=$fetch->spname?></td>
										      	<td><?=$fetch->companynm?></td>
										      	<td><?=$fetch->biladd?></td>
										      	<td><?=$fetch->gstin?></td>
										      	<td><?=$fetch->mobileno?></td>
										      	<td><?=$fetch->cusmail?></td>
										      	<td><span style='<?=$color?>'><b><?=$status?></b></span></td>
										      	<td><span style='<?=$color?>'><b><?=$data?></b></span></td>
										      	<td><a href="../resco/resco_panel/client_view.php?id=<?=$fetch->primryid?>&p_id=<?=$fetch->prj_id?>&client=<?=$fetch->id?>&menu_id=<?=$menuid?>&types=pendings "> <button type="button" class="btn btn-success mb-1 mr-1"><i class="fa fa-eye"></i> View</button></a></td>
										      </tr>
	                        <?php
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
        <!-- uy -->
        <!-- /.table-responsive -->
      </div>
      <!-- panel body ends-->
    </div>
  </div>
</div>

<!-- /row ends here -->