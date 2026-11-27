<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php include('conditionsformatrix.php'); ?>
<?php include('functions.php'); ?>
<!-- Data tables-->
<link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
<!-- Custom CSS -->
<link href="../css/startmin.css" rel="stylesheet">
<script>
  $(document).ready(function(){
    //Pagination numbers
    $('#dolrtbl').DataTable({
      "pagingType": "simple_numbers"
    });
  });
</script>
<script>
  $(document).ready(function(){
    //Pagination numbers
    $('#dollartbl').DataTable({
      "pagingType": "simple_numbers"
    });
  });
</script>
<?php 
  $erpidsession=$_SESSION['ERP_SESS_ID'];
  $adtn='';
  $secapprvid = array("1","12"); // Second Stage Approval IDs   
  // kk sir = 216 
  $finhdid = array("43"); // Financial Dept Approval IDs
  //43=samarendra sangram sir
  $dpthed_apl = mysqli_query($con, "SELECT deparment_hed FROM `chq_rqentry` WHERE `status`='1'");
  while($efetch = mysqli_fetch_object($dpthed_apl)){
    $dept_headapvl = $efetch->deparment_hed; 
    if ($dept_headapvl == $erpidsession) {
      $adtn=" AND x.`aprvl_status`= '0' AND x.`deparment_hed`='$erpidsession'";
    }
  }
  if (in_array($_SESSION['ERP_SESS_ID'], $secapprvid)) {
    $adtn=" AND x.`aprvl_status`= '1' ";
  }
  if (in_array($_SESSION['ERP_SESS_ID'], $finhdid)) {
    $adtn=" AND x.`aprvl_status`= '2' ";
  }
  $result = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `chq_rqentry` x LEFT JOIN `mstr_emp` y ON y.`id`= x.`enteredby` WHERE x.`holdstatus`='0' ".$adtn." ORDER BY x.`id` DESC ");

  if($adtn!='') {
   $total_results = mysqli_num_rows($result);
  } else {
    $total_results = 0;
  } 
?>
<div class ="row">
  <div class="col-lg-12">
    <div class="panel panel-default">
      <div class="panel-body">
        <!-- uy -->
        <div class="panel tabbed-panel panel-info">

          <div class="panel-heading clearfix">
            <div style="margin-left:20px;">
              <ul class="nav nav-tabs" style="font-weight: bold">
                <li><a href="#tab-primary-2" data-toggle="tab">My Pendings (<?php echo chqRqstPendings($con,$adtn); ?>)</a></li>
              </ul>
            </div>
          </div>
          <div class="panel-body">
            <div class="tab-content">
              <div class="tab-pane fade active in" id="tab-primary-2">
                <div class="table-responsive">
                  <table id="dolrtbl" class="table table-striped table-hover table-bordered" width="100%">
                    <thead>
                      <tr> 
                        <th>Sl.No.</th>
                        <th>Date</th>
                        <th>Cheques Request Number</th>
                        <th>Purpose</th>                        
						<th>Project</th>                        
						<th>Party Name</th>
                        <th>Department</th>
                        <th>Cheque Type</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Operations</th>
                      </tr> 
                    </thead>
                    <tbody>
                      <?php 
                      $result = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `chq_rqentry` x LEFT JOIN `mstr_emp` y ON y.`id`= x.`enteredby` WHERE x.`holdstatus`='0' ".$adtn." ORDER BY x.`id` DESC ");
                      if($adtn!=''){
                        $total_results = mysqli_num_rows($result);
                      }else{
                        $total_results = 0;
                      }

                      if($total_results>0)
                      {
                        $st=1;
                        while($fetch=mysqli_fetch_object($result))  
                        { 
                          $id=$fetch->id; ?>
                          <tr>
                            <td><?php  echo $st; ?></td>
                            <td><?php  echo $fetch->entrydate; ?></td>
                            <td><?php  echo $fetch->chquniqnm; ?></td>
                            <td>
                              <?php 
                              if($fetch->propstyp=='1') {
                                echo "SUPPLY</option>";
                              }else{
                                if($fetch->prpsnm==0) {
                                  echo "OTHERS(SPECIFY DETAILS)";
                                }else if($fetch->prpsnm==2){  
                                  echo "Insurance";
                                }else if($fetch->prpsnm==3){  
                                  echo "Finance";                       
                                }else if($fetch->prpsnm==4){  
                                  echo "New account Opening";                       
                                }else if($fetch->prpsnm==5){  
                                  echo "For Unsecured Loan";                     
                                }else if($fetch->prpsnm==6){  
                                  echo "DD";                       
                                }else if($fetch->prpsnm==7){  
                                  echo "FD";                       
                                }else if($fetch->prpsnm==8){  
                                  echo "Vendor";                       
                                }else if($fetch->prpsnm==9){  
                                  echo "Transporter";                       
                                }else if($fetch->prpsnm==10){ 
                                  echo "Employee";                      
                                }
                              }
                              ?> 
                            </td>                            
							<td>                              
							<?php                              
							if($fetch->propstyp=='1') {                                
							$prjnm=mysqli_query($con,"SELECT x.chq_rqentryid,x.project,y.`id`, y.`pname` FROM `chq_rqentry_apnd` x,`prj_project` y WHERE x.`project`=y.`id` AND x.`chq_rqentryid`='$fetch->id' ORDER BY `x`.`project` ASC ");                                while($row = mysqli_fetch_object($prjnm)) { ?>                                
							<li><?php echo $row->pname;?></li>                               
							<?php }                              
							}else if($fetch->propstyp!='1' && $fetch->id=="") { 
							echo "NA";                              } 
							else{                                
							$prjnm=mysqli_query($con,"SELECT `pname` FROM prj_project WHERE id='$fetch->prjct'");     
                           $prjdetl=mysqli_fetch_object($prjnm); ?>                              
						   <li><?php echo $prjdetl->pname;?></li> 
						   <?php } ?>                            
						   </td>							
							<td>                              
							<?php if($fetch->propstyp!='1'){
								echo $fetch->prtyother;
								}else{
									$splrqr = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `status`='1' AND `id`='$fetch->prtynm'");                              
									$fthsplr = mysqli_fetch_object($splrqr); 
									echo $fthsplr->supplier_name;
									} ?>                            
									</td>
							
                            <td>
                              <?php
                              $dprtmnt=$fetch->dprtmnt;
                              $splrqr = mysqli_query($con, "SELECT * FROM `hr_department`  where status='1' AND `id`='$dprtmnt'");
                              $fthsplr = mysqli_fetch_object($splrqr);
                              echo $fthsplr->dept_name;
                              ?>
                            </td>
                            <td><?php  echo $fetch->chqtyp; ?></td>
                            <td><?php  echo $fetch->amount; ?></td>
                            <td>
                              <?php 
                              $holdstatus=$fetch->holdstatus;
                              if($holdstatus=='1'){ ?>                
                                <button class="btn btn-danger btn-xs"><b>On Hold</b></button>
                              <?php }else{ 
                                $aprv=$fetch->aprvl_status;
                                if($aprv=='0'){ ?>
                                  <button class="btn btn-link btn-xs"><b>Raised</b></button>
                                <?php  } 
                                if($aprv=='1'){ ?>
                                  <button class="btn btn-info btn-xs"><b>Passed</b></button>
                                <?php  } 
                                if($aprv=='2'){ ?>
                                  <button class="btn btn-primary btn-xs"><b>Approved</b></button>
                                <?php } 
                                if($aprv=='3'){ ?>
                                  <button class="btn btn-success btn-xs"><b>Released</b></button>
                                <?php  }
                                if($aprv=='4'){ ?>
                                  <button class="btn btn-secondary btn-xs"><b>Cancel</b></button>
                                <?php } 
                              } ?>
                            </td>
                            <td>
                              <a href="../finance/chqentryview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                            </td>
                          </tr>  
                          <?php $st++; 
                        }
                      } ?>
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