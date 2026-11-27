<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php include('conditionsformatrix.php'); ?>
<?php 
  include('functions.php'); 
  require_once('../approvalmatrixfunction.php');
?>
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
  
  ///--- OLD Query---
  /*$getdtls = mysqli_query($con, "SELECT deparment_id FROM `chq_rqentry` WHERE `status`='1' ");
  while($ftch_depthed = mysqli_fetch_object($getdtls))
  {

    $department_id = $ftch_depthed->deparment_id; // get deparment id

    $getalldtls= mysqli_query($con, "SELECT * FROM `hr_employee_service_register` WHERE `department_id`='$department_id' and `hierarchy_level`='1' and `addnl_lst_wrking_dt`='0000-00-00' ");
    while($ftchalldtls = mysqli_fetch_object($getalldtls))
    {
      if($ftchalldtls->ref_id =='0')
      {
        $getdpthead = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$ftchalldtls->emp_name'");
        $ftchdpthead = mysqli_fetch_object($getdpthead);
        $dept_headapvl=$ftchdpthead->id; //echo "<br>";
        
      }
      else
      {
        $getdpthead = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `mstr_ref_id`='$ftchalldtls->ref_id'");
        $ftchdpthead = mysqli_fetch_object($getdpthead);
        $dept_headapvl=$ftchdpthead->id;
      }
        ///// Department Head Approval --1st stage approval
      if ($erpidsession == $dept_headapvl) {
        $adtn=" AND x.`aprvl_status`= '0' AND x.`deparment_id`='$department_id'";
      }
    }
  }*/
  //--- NEW Query---
  $getdtls = mysqli_query($con, "SELECT created_by FROM `chq_rqentry` WHERE `status`='1' ");
  while($ftch_depthed = mysqli_fetch_object($getdtls)){

    $created_by=$ftch_depthed->created_by;
    //-- department id 
    $departmntid = getdeptid($con,$created_by);

    //--get departme head id ---
    $headsql = mysqli_query($con, "SELECT y.head_name 
              FROM `hr_department` x, `module_set_position` y 
              WHERE x.id = y.position AND y.abbreviation = 'DH' AND y.position = '".$departmntid."' ");
    $ftch_sqlHed = mysqli_fetch_object($headsql);
    $dept_headapvl=$ftch_sqlHed->head_name;

    ///// Department Head Approval --1st stage approval
    if ($erpidsession == $dept_headapvl) { 
      $adtn=" AND x.`aprvl_status`= '0' AND x.`deparment_id`='$departmntid'";
    }
  }
  $finempid = array("1","895"); // kk sir = 895 --DIKSHA SINGH
  $finhdid = array("87","20" ,"53"); //approver (Sangram Sir and Add Umesh Ch Rout,Rohit Mallik,Viswajit kumar)
  if (in_array($_SESSION['ERP_SESS_ID'], $finempid)) {
    $adtn=" AND x.`aprvl_status`= '1' ";
 
  }
  if (in_array($_SESSION['ERP_SESS_ID'], $finhdid)) {
    $adtn=" AND x.`aprvl_status`= '2' ";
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
                        <th>Status With</th>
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
                          $id=$fetch->id; 
                          //-- hold status
                          $holdstatus=$fetch->holdstatus;
                          //-- approval status
                          $approvalStatus = $fetch->aprvl_status;
                          //-- created by 
                          $created_by=$fetch->created_by;
                          //-- department id 
                          $departmntid = getdeptid($con,$created_by); 
                          ?>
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
                            $prjdetl=mysqli_fetch_object($prjnm); 
                            ?>                              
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
                                if($aprv=='7'){ ?>
                                  <b style="color:#cc63e7;">Recheck</b>
                                <?php } 
                              } ?>
                            </td>
                            <td>
                              <?php
                              $sqlquery=mysqli_query($con,"SELECT x.id AS historyId,x.aprvr_stg,y.`fullname` from chq_rqentry_aprvl x,mstr_emp y WHERE y.`id`= x.`aprvr_id` AND x.`chq_rqentry_id`='$id' ORDER BY x.id DESC LIMIT 1");
                              $secondData = mysqli_fetch_object($sqlquery);

                              //--get departme head id -
                              $headsql = mysqli_query($con, "SELECT y.head_name 
                                        FROM `hr_department` x, `module_set_position` y 
                                        WHERE x.id = y.position AND y.abbreviation = 'DH' AND y.position = '".$departmntid."' ");
                              $ftch_sqlHed = mysqli_fetch_object($headsql);

                              //--department head name 
                              $getdDptNm =mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id='$ftch_sqlHed->head_name' ");
                              $ftchDptNm = mysqli_fetch_object($getdDptNm);
                              //=================

                              if($holdstatus=='1'){
                                echo $statusWith = '<b style="color:#d96521"> Hold By ' . $secondData->fullname. ' </b>';

                              }else{
                                if($approvalStatus == '0'){
                                  
                                  if(mysqli_num_rows($sqlquery) == 0){
                                    echo $statusWith ='<b style="color:orange"> Pending With '.$ftchDptNm->fullname.'</b>'; //-department head name
                                    
                                  }else{
                                    if($secondData->aprvr_stg =='0'){
                                      echo $statusWith ='<b style="color:orange"> Pending With '.$ftchDptNm->fullname.'</b>'; //-department head name
                                    }
                                    if($secondData->aprvr_stg =='7'){
                                      echo $statusWith = '<b style="color:#cc63e7"> Recheck by '.$secondData->fullname.'</b>';
                                    }
                                  }

                                }else if($approvalStatus == '1'){
                                  //echo $statusWith = '<b style="color:#61d3e5"> Pass By ' . $secondData->fullname . ' </b>';
                                  echo $statusWith ='<b style="color:orange"> Pending With Kamlesh K Singh, DIKSHA SINGH</b>';

                                }else if($approvalStatus == '2'){
                                  //echo $statusWith = '<b style="color:#2345ed"> Approve By ' . $secondData->fullname .' </b>';
                                  echo $statusWith ='<b style="color:orange"> Pending With Vishwajeet Kumar, Rohit Mallik, Umesh Chandra Rout</b>';

                                }else if($approvalStatus == '3'){ //-final approved

                                  echo $statusWith = '<b style="color:green"> Release By ' . $secondData->fullname . '</b>';

                                }else if($approvalStatus == '4'){

                                  if(mysqli_num_rows($sqlquery) > 0){
                                    
                                    if($secondData->aprvr_stg =='4'){
                                      echo $statusWith = '<b style="color:red"> Cancel By ' . $secondData->fullname . '</b>';
                                    }else{
                                      echo $statusWith = '<b style="color:red"> Cancel </b>';
                                    }
                                  }else{
                                    echo $statusWith = '<b style="color:red"> Cancel </b>';
                                  }

                                }else if($approvalStatus == '7'){

                                  echo $statusWith = '<b style="color:#cc63e7"> Recheck by '.$secondData->fullname.'</b>';

                                }
                              }
                              ?>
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