<?php 
require_once('../auth.php');
require_once('../config.php');
require_once('../approvalmatrixfunction.php'); //- for approval  


//--- Get Department id according to employee id 
function GetDepartmentId($con,$employeeid){
    $deptdetails = mysqli_query($con, "SELECT x.department_id as department_id, y.fullname as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.id='".$employeeid. "' UNION (SELECT x.department_id as department_id, x.emp_name as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.id='".$employeeid. "')");
    $deptcount = mysqli_num_rows($deptdetails);
    if($deptcount > 0){
        $deptcountdetails = mysqli_fetch_object($deptdetails);
        $departmentid = $deptcountdetails->department_id;
    }else{
        $departmentid = 0;
    }
    return $departmentid;
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cheque request : Suryam Group</title>
    <!-- Bootstrap Core CSS -->
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <!-- MetisMenu CSS -->
    <link href="../css/metisMenu.min.css" rel="stylesheet">
    <!-- Timeline CSS -->
    <link href="../css/timeline.css" rel="stylesheet">
    <!-- Morris Charts CSS -->
    <link href="../css/morris.css" rel="stylesheet">
    <!-- Custom Fonts -->
    <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
    <![endif]-->
    <!-- jQuery -->
    <script src="../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="../js/bootstrap.min.js"></script>
    <link rel="shortcut icon" href="../images/favicon.png" />
    <!-- Data tables-->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>

    <!-- Custom CSS -->
    <link href="../css/startmin.css" rel="stylesheet">
    <!--Clock-->
    <script src="../js/clock.js" type="text/javascript"></script>

    <!--//Clock-->

    <script>
    $(document).ready(function(){
      startclock ();
    })
    </script>
    <script>
      $(document).ready(function(){
        $('#dlrtbl,#dolrtbl,#dollartbl').DataTable({
        //Pagination numbers
          iDisplayLength: 50,
          dom: 'lBfrtip',
          pagingType: "simple_numbers",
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
      });
    </script>
  </head>
  <body>
    <div id="wrapper">
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
        <?php require_once('../header.php'); // include Header Portion ?>
        <?php require_once('../menu.php'); // include Menu Portion ?>
      </nav>
      <div id="page-wrapper">
        <section class="top-sec">
          <div class="row">
            <div class="col-lg-12 col-md-12">
              <h4 class="page-header alert-success p-3">Cheque Request List</h4>
              <?php $sessionid=$_SESSION['ERP_SESS_ID'];?>
            </div>
          </div>
          <div class ="row">
            <!-- <form method="post" action="ajaxapi/cheq_requset_ajax/cheq_reqstlistpdf.php" enctype="multipart/form-data" target="_blank"> -->
              <div class="col-lg-12 col-md-12">
                <div class="panel panel-default">
                  <div class="panel-heading">
                    <button onClick='javascript:location.href="cheqrequestentry.php"' class="btn btn-success btn-xs" style="font-weight: bold;">Cheque Request Entry</button>
                    <div class="list_icon text-right mr-1">
                      <!-- <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF"><i class="fa-sharp fa-solid fa-file-pdf fa-lg" style="color: #28c76f;" id="pdfButton"></i></a> -->
                      <button type="submit" name="submit" data-toggle="tooltip" data-placement="top" title="Download PDF" id="pdfButton"><i class="fa fa-file-pdf-o" style="color: red;"></i></button> 
                    </div>
                  </div>
                  <div class="panel-body">
                    <!-- uy -->
                    <div class="border-0 m-0 panel panel-info tabbed-panel">
                      <div class="panel-heading clearfix">
                        <div style="margin-left:20px;" id="tabs_div">
                          <ul class="nav nav-tabs" style="font-weight: bold">
                            <li class="active"><a href="#tab-primary-1" data-toggle="tab" id="all">
                              <?php
                                $erpidsession = $_SESSION['ERP_SESS_ID'];

                                //$result = mysqli_query($con,"SELECT x.*,y.`id` FROM `chq_rqentry` x,`mstr_emp` y WHERE x.`enteredby`=y.`id` ORDER BY x.`id` DESC");
                                $result = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `chq_rqentry` x,`mstr_emp` y WHERE x.enteredby=y.id ORDER BY x.`id` DESC");
                                $total_results = mysqli_num_rows($result); ?>
                                All (<?php echo "$total_results"?>)</a>
                            </li>

                            <li><a href="#tab-primary-2" data-toggle="tab" id="pending" class="tab_a">
                              <?php 
                              $adtn='';

                              //=======OLD Query Start=========//
                              /*$getdtls = mysqli_query($con, "SELECT deparment_id FROM `chq_rqentry` WHERE `status`='1' ");
                              while($ftch_depthed = mysqli_fetch_object($getdtls)){

                                $department_id = $ftch_depthed->deparment_id; // get deparment id

                                $getalldtls= mysqli_query($con, "SELECT * FROM `hr_employee_service_register` WHERE `department_id`='$department_id' and `hierarchy_level`='1' and `addnl_lst_wrking_dt`='0000-00-00' ");
                                while($ftchalldtls = mysqli_fetch_object($getalldtls)){
                                  if($ftchalldtls->ref_id =='0'){
                                    $getdpthead = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$ftchalldtls->emp_name'");
                                    $ftchdpthead = mysqli_fetch_object($getdpthead);
                                    $dept_headapvl=$ftchdpthead->id; 
                                  }else{
                                    $getdpthead = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `mstr_ref_id`='$ftchalldtls->ref_id'");
                                    $ftchdpthead = mysqli_fetch_object($getdpthead);
                                    $dept_headapvl=$ftchdpthead->id;
                                  }
                                    ///// Department Head Approval --1st stage approval
                                  if ($erpidsession == $dept_headapvl) { 
                                    
                                    // $adtn=" AND x.`aprvl_status`= '0' AND x.`deparment_hed`='$erpidsession'";
                                    $adtn=" AND x.`aprvl_status`= '0' AND x.`deparment_id`='$department_id'";
                                  }
                                }
                              }*/
                              //=======OLD Query End=========//
                              //=======New Query Start=========//
                              $getdtls = mysqli_query($con, "SELECT created_by FROM `chq_rqentry` WHERE `status`='1' ");
                              while($ftch_depthed = mysqli_fetch_object($getdtls)){

                                $created_by=$ftch_depthed->created_by;
                                //-- department id 
                                $departmntid = GetDepartmentId($con,$created_by);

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
                              //=======New Query End=========//
                              ///// Department Head Approval --1st stage approval

                              $finempid = array("1","895"); //1- kk sir = 895 --DIKSHA SINGH
                              $finhdid = array("87","20" ,"53"); //approver (Sangram Sir and Add Umesh Ch Rout,Rohit Mallik,Viswajit kumar)
                              if (in_array($_SESSION['ERP_SESS_ID'], $finempid)) {
                                $adtn=" AND x.`aprvl_status`= '1' ";
                             
                              }
                              if (in_array($_SESSION['ERP_SESS_ID'], $finhdid)) {
                                $adtn=" AND x.`aprvl_status`= '2' ";
                              }
                             
                              $result = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `chq_rqentry` x
                               LEFT JOIN `mstr_emp` y ON y.`id`= x.`enteredby` 
                               WHERE x.`holdstatus`='0' ".$adtn." ORDER BY x.`id` DESC ");
                             
                              if($adtn!='') {
                                $total_results = mysqli_num_rows($result);
                              } else {
                                $total_results = 0;
                              } 

                                
                              //////////////////////////////////////////////////
                              ?>
                                My Pendings (<?php echo $total_results; ?>)</a>
                            </li>
                            

                            <li><a href="#tab-primary-3" data-toggle="tab" id="hold">
                              <?php
                              /*echo "SELECT x.*,y.`fullname` FROM `chq_rqentry` x
                                LEFT JOIN `mstr_emp` y ON y.`id`= x.`enteredby` 
                                WHERE x.`holdstatus`='1' ".$adtn." ORDER BY x.`id` DESC ";*/
                              $result = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `chq_rqentry` x
                                LEFT JOIN `mstr_emp` y ON y.`id`= x.`enteredby` 
                                WHERE x.`holdstatus`='1' ".$adtn." ORDER BY x.`id` DESC ");
                              if($adtn!=''){
                                $total_results = mysqli_num_rows($result);
                              }else{
                                $total_results = 0;
                              } ?>
                              My Holds (<?php echo $total_results; ?>)</a>
                            </li>
                            <li><a href="#tab-primary-4" data-toggle="tab" id="approvl">
                              <?php
                              $result = mysqli_query($con,"SELECT `id` FROM `chq_rqentry`
                                WHERE `aprvl_status`='3' ");
                              $totl_apvl =  mysqli_num_rows($result);
                              ?>
                              Approval (<?php echo $totl_apvl; ?>)</a>
                            </li>
                            <li><a href="#tab-primary-5" data-toggle="tab" id="recheck">
                              <?php
                              //-- 5=1st stage recheck, 6=2nd stage recheck,7=3rd stage recheck  
                              $result = mysqli_query($con,"SELECT `id` FROM `chq_rqentry`
                                WHERE `aprvl_status` IN ('7') AND created_by='$erpidsession' ");
                              $totl_recheck =  mysqli_num_rows($result);
                              ?>
                              Recheck (<?php echo $totl_recheck; ?>)</a>
                            </li>
                          </ul>
                        </div>
                      </div>
                      <div class="border-0 panel-body">
                        <div class="tab-content">
                          <div class="tab-pane fade in active" id="tab-primary-1">
                            <div class="table-responsive">
                              <table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">
                                <thead>
                                  <tr>
                                    <th>Sl.No.</th>
                                    <th>Date</th>
                                    <th>Cheques Request Number</th>
                                    <th>Purpose</th>
                                    <th>Project</th>
                                    <th>Party Name</th>
                                    <th>Cheque Type</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Status With</th>
                                    <th>Operations</th>
                                  </tr> 
                                </thead>
                                <tbody>
                                <?php
                                $result = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `chq_rqentry` x,`mstr_emp` y WHERE x.enteredby=y.id ORDER BY x.`id` DESC");
                                $total_results = mysqli_num_rows($result); 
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
                                  $departmntid = GetDepartmentId($con,$created_by);
                                  ?>
                                  <tr>
                                    <td><?php  echo $st; ?></td>
                                    <td><?php  echo $fetch->entrydate; ?></td>
                                    <td><?php  echo $fetch->chquniqnm; ?></td>
                                    <td>
                                      <?php 
                                      if($fetch->propstyp=='1') {
                                        echo "SUPPLY";
                                      }
                                      else
                                      {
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
                                      } ?> 
                                    </td>
                                    <td>
                                      <?php 
                                      if($fetch->propstyp=='1') {
                                        $prjnm=mysqli_query($con,"SELECT x.chq_rqentryid,x.project,y.`id`, y.`pname` FROM `chq_rqentry_apnd` x,`prj_project` y WHERE x.`project`=y.`id` AND x.`chq_rqentryid`='$fetch->id' ORDER BY `x`.`project` ASC ");
                                        while($row = mysqli_fetch_object($prjnm)) { ?>
                                        <li><?php echo $row->pname;?></li>
                                       <?php }
                                      }else if($fetch->propstyp!='1' && $fetch->id=="") {
                                        echo "NA";
                                      }
                                      else
                                      {
                                        $prjnm=mysqli_query($con,"SELECT `pname` FROM prj_project WHERE id='$fetch->prjct'");
                                        $prjdetl=mysqli_fetch_object($prjnm); ?>
                                      <li><?php echo $prjdetl->pname;?></li>
                                     <?php } ?>
                                    </td>
                                    <td>
                                      <?php 
                                      if($fetch->propstyp!='1'){
                                        echo $fetch->prtyother;
                                      }else{ 
                                        $splrqr = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `status`='1' AND `id`='$fetch->prtynm'");
                                        $fthsplr = mysqli_fetch_object($splrqr);
                                        echo $fthsplr->supplier_name;
                                      } 
                                      ?>
                                    </td>
                                    <td><?php  echo $fetch->chqtyp; ?></td>
                                    <td><?php  echo $fetch->amount; ?></td>
                                    <td>
                                      <?php 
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
                                      <?php
                                      }if($aprv=='7'){ ?>
                                        <b style="color:#cc63e7;">Recheck</b>
                                      <?php }
                                      } ?>
                                    </td>
                                    <td>
                                      <?php
                                      //$sqlquery=mysqli_query($con,"SELECT x.id AS historyId,x.aprvr_stg,y.`fullname` from chq_rqentry_aprvl x,mstr_emp y WHERE y.`id`= x.`aprvr_id` AND x.`chq_rqentry_id`='$id' AND x.`aprvr_stg`!='0' ORDER BY x.id DESC LIMIT 1");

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
                                      //echo $statusWith;
                                      ?>
                                    </td>
                                    <td>
                                      <?php 
                                      //$aprvstg=$fetch->aprvl_status;  
                                      if( $approvalStatus=='0' && $created_by==$sessionid && $holdstatus!='1'){
                                        ?> 
                                      <a href="cheqrequestentry.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                                      <?php } ?>
                                      <a href="chqentryview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                    </td>
                                  </tr>
                                <?php
                                $st++;
                                }
                                // Error Message For Record Not Found.
                                ?>
                                </tbody>
                              </table>
                            </div>
                          </div>
                          <div class="tab-pane fade" id="tab-primary-2">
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
                                    <th>Cheque Type</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Status With</th>
                                    <th>Operations</th>
                                  </tr> 
                                </thead>
                                <tbody>
                                  <?php
                                  $result = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `chq_rqentry` x
                                   LEFT JOIN `mstr_emp` y ON y.`id`= x.`enteredby` 
                                   WHERE x.`holdstatus`='0' ".$adtn." ORDER BY x.`id` DESC ");
                                  if($adtn!=''){
                                    $total_results = mysqli_num_rows($result);
                                  }else{
                                    $total_results = 0;
                                  }

                                  if($total_results>0){
                                    $st=1;
                                    while($fetch=mysqli_fetch_object($result)){ 
                                      $id=$fetch->id; 
                                      //-- hold status
                                      $holdstatus=$fetch->holdstatus;
                                      //-- approval status
                                      $approvalStatus = $fetch->aprvl_status;
                                      //-- created by 
                                      $created_by=$fetch->created_by;
                                      //-- department id 
                                      $departmntid = GetDepartmentId($con,$created_by);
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
                                            $prjnm=mysqli_query($con,"SELECT x.chq_rqentryid,x.project,y.`id`, y.`pname` FROM `chq_rqentry_apnd` x,`prj_project` y WHERE x.`project`=y.`id` AND x.`chq_rqentryid`='$fetch->id' ORDER BY `x`.`project` ASC ");
                                            while($row = mysqli_fetch_object($prjnm)) { ?>
                                            <li><?php echo $row->pname;?></li>
                                           <?php }
                                          }else if($fetch->propstyp!='1' && $fetch->id=="") {
                                            echo "NA";
                                          }
                                          else
                                          {
                                            $prjnm=mysqli_query($con,"SELECT `pname` FROM prj_project WHERE id='$fetch->prjct'");
                                            $prjdetl=mysqli_fetch_object($prjnm); ?>
                                          <li><?php echo $prjdetl->pname;?></li>
                                          <?php } ?>
                                        </td>
                                        <td>
                                          <?php 
                                          if($fetch->propstyp!='1'){
                                            echo $fetch->prtyother;
                                          }else{ 
                                            $splrqr = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `status`='1' AND `id`='$fetch->prtynm'");
                                            $fthsplr = mysqli_fetch_object($splrqr);
                                            echo $fthsplr->supplier_name;
                                          } ?>
                                        </td>
                                        <td><?php  echo $fetch->chqtyp; ?></td>
                                        <td><?php  echo $fetch->amount; ?></td>
                                        <td>
                                          <?php 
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
                                          <?php } if($aprv=='7'){ ?>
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
                                              echo $statusWith ='<b style="color:orange"> Pending With Kamlesh K Singh,DIKSHA SINGH</b>';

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
                                          <?php 
                                          if( $approvalStatus=='0' && $created_by==$sessionid ){?> 
                                          <a href="cheqrequestentry.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                                          <?php } ?> 
                                          <a href="chqentryview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                        </td>
                                      </tr>  
                                      <?php
                                      $st++; 
                                    }
                                  } 
                                  ?>
                                </tbody>
                              </table>
                            </div>
                          </div>                                    
                          <div class="tab-pane fade" id="tab-primary-3">
                            <div class="table-responsive">
                              <table id="dollartbl" class="table table-striped table-hover table-bordered" width="100%">
                                <thead>
                                  <tr> 
                                    <th>Sl.No.</th>
                                    <th>Date</th>
                                    <th>Cheques Request Number</th>
                                    <th>Purpose</th>
                                    <th>Project</th>
                                    <th>Party Name</th>
                                    <th>Cheque Type</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Status With</th>
                                    <th>Operations</th>
                                  </tr>  
                                </thead>
                                <tbody>
                                  <?php 
                                  //$result = mysqli_query($con,"SELECT x.*,y.`id` FROM `chq_rqentry` x,`mstr_emp` y WHERE x.`enteredby`=y.`id` AND x.`holdstatus`='1' ".$adtn." ORDER BY x.`id` DESC");
                                  $result = mysqli_query($con,"SELECT x.*,y.`fullname`,z.`department_id` FROM `chq_rqentry` x
                                    LEFT JOIN `mstr_emp` y ON y.`id`= x.`enteredby` 
                                    LEFT JOIN hr_employee_service_register z ON z.emp_name=y.id 
                                    WHERE x.`holdstatus`='1' ".$adtn." ORDER BY x.`id` DESC ");
                                  $total_results = mysqli_num_rows($result); 

                                  if($adtn!=''){
                                    $total_results = mysqli_num_rows($result);
                                  }else{
                                    $total_results = 0;
                                  }
                                  $st=1;
                                  if($total_results>0){
                                    while($fetch=mysqli_fetch_object($result)){ 
                                      $id=$fetch->id; 
                                      //-- hold status
                                      $holdstatus=$fetch->holdstatus;
                                      //-- approval status
                                      $approvalStatus = $fetch->aprvl_status;
                                      //-- created by 
                                      $created_by=$fetch->created_by;
                                      //-- department id 
                                      $departmntid = GetDepartmentId($con,$created_by);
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
                                            $prjnm=mysqli_query($con,"SELECT x.chq_rqentryid,x.project,y.`id`, y.`pname` FROM `chq_rqentry_apnd` x,`prj_project` y WHERE x.`project`=y.`id` AND x.`chq_rqentryid`='$fetch->id' ORDER BY `x`.`project` ASC ");
                                            while($row = mysqli_fetch_object($prjnm)) { ?>
                                            <li><?php echo $row->pname;?></li>
                                           <?php }
                                          }else if($fetch->propstyp!='1' && $fetch->id=="") {
                                            echo "NA";
                                          }
                                          else
                                          {
                                            $prjnm=mysqli_query($con,"SELECT `pname` FROM prj_project WHERE id='$fetch->prjct'");
                                            $prjdetl=mysqli_fetch_object($prjnm); ?>
                                          <li><?php echo $prjdetl->pname;?></li>
                                          <?php } ?>
                                        </td>
                                        <td>
                                          <?php 
                                          if($fetch->propstyp!='1'){
                                            echo $fetch->prtyother;
                                          }else{ 
                                            $splrqr = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `status`='1' AND `id`='$fetch->prtynm'");
                                            $fthsplr = mysqli_fetch_object($splrqr);
                                            echo $fthsplr->supplier_name;
                                          } 
                                          ?>
                                        </td>
                                        <td><?php  echo $fetch->chqtyp; ?></td>
                                        <td><?php  echo $fetch->amount; ?></td>
                                        <td>
                                          <?php
                                          if($holdstatus=='1'){ ?>                
                                            <button class="btn btn-danger btn-xs"><b>On Hold</b></button>
                                            <?php 
                                          }else{ 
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
                                          
                                          if($holdstatus=='1'){
                                            echo $statusWith = '<b style="color:#d96521"> Hold By ' . $secondData->fullname. ' </b>';

                                          }
                                          ?>
                                        </td>
                                        <td>
                                          <?php
                                          if( $approvalStatus=='0' && $created_by==$sessionid && $holdstatus!='1' ){
                                            ?> 
                                            <a href="cheqrequestentry.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                                            <?php 
                                          } ?> 
                                          <a href="chqentryview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                        </td>
                                      </tr>              
                                    <?php $st++;
                                    } 
                                  }
                                  // Error Message For Record Not Found.
                                  ?>
                                </tbody>
                              </table>
                            </div>
                          </div>
                          <div class="tab-pane fade" id="tab-primary-4">
                            <div class="table-responsive">
                              <table id="dollartbl" class="table table-striped table-hover table-bordered" width="100%">
                                <thead>
                                  <tr> 
                                    <th>Sl.No.</th>
                                    <th><input type="checkbox" id="select_all" /></th>
                                    <th>Date</th>
                                    <th>Cheques Request Number</th>
                                    <th>Purpose</th>
                                    <th>Project</th>
                                    <th>Party Name</th>
                                    <th>Cheque Type</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Status With</th>
                                    <th>Operations</th>
                                  </tr>  
                                </thead>
                                <tbody>
                                <?php 
                                
                                $result = mysqli_query($con,"SELECT x.*,y.`fullname`,z.`department_id` FROM `chq_rqentry` x
                                  LEFT JOIN `mstr_emp` y ON y.`id`= x.`enteredby` 
                                  LEFT JOIN hr_employee_service_register z ON z.emp_name=y.id 
                                  WHERE x.`aprvl_status`='3' ORDER BY x.`id` DESC ");
                                $total_results = mysqli_num_rows($result); 
                                $st=1;
                                if($total_results>0){
                                  while($fetch=mysqli_fetch_object($result)){ 
                                    $id=$fetch->id; 
                                    //-- hold status
                                    $holdstatus=$fetch->holdstatus;
                                    //-- approval status
                                    $approvalStatus = $fetch->aprvl_status;
                                    //-- created by 
                                    $created_by=$fetch->created_by;
                                    //-- department id 
                                    $departmntid = GetDepartmentId($con,$created_by);
                                    ?>
                                    <tr>
                                      <td><?php echo $st; ?></td>
                                      <td>
                                        <input type="checkbox" name="pdfid[]" class="form-check-input chk" id="pdfid<?php echo $id; ?>" value="<?php echo $id; ?>">
                                      </td>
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
                                          $prjnm=mysqli_query($con,"SELECT x.chq_rqentryid,x.project,y.`id`, y.`pname` FROM `chq_rqentry_apnd` x,`prj_project` y WHERE x.`project`=y.`id` AND x.`chq_rqentryid`='$fetch->id' ORDER BY `x`.`project` ASC ");
                                          while($row = mysqli_fetch_object($prjnm)) { 
                                            ?>
                                            <li><?php echo $row->pname;?></li>
                                            <?php 
                                          }
                                        }else if($fetch->propstyp!='1' && $fetch->id=="") {
                                          echo "NA";
                                        }else{
                                          $prjnm=mysqli_query($con,"SELECT `pname` FROM prj_project WHERE id='$fetch->prjct'");
                                          $prjdetl=mysqli_fetch_object($prjnm); ?>
                                          <li><?php echo $prjdetl->pname;?></li>
                                          <?php 
                                        } ?>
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
                                      <td><?php  echo $fetch->chqtyp; ?></td>
                                      <td><?php  echo $fetch->amount; ?></td>
                                      <td>
                                        <?php 
                                        if($holdstatus=='1'){ 
                                          ?>                
                                          <button class="btn btn-danger btn-xs"><b>On Hold</b></button>
                                          <?php 
                                        }else{ 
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
                                        
                                        if($holdstatus=='1'){
                                          echo $statusWith = '<b style="color:#d96521"> Hold By ' . $secondData->fullname. ' </b>';

                                        }else{
                                          if($approvalStatus == '3'){ //-final approved
                                            echo $statusWith = '<b style="color:green"> Release By ' . $secondData->fullname . '</b>';

                                          }
                                        }
                                        //echo $statusWith;
                                        ?>
                                      </td>
                                      <td>
                                        <a href="chqentryview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                      </td>
                                    </tr>              
                                  <?php $st++;
                                  } 
                                }
                                // Error Message For Record Not Found.
                                ?>
                                </tbody>
                              </table>
                            </div>
                          </div>
                          <div class="tab-pane fade" id="tab-primary-5">
                            <div class="table-responsive">
                              <table id="dollartbl" class="table table-striped table-hover table-bordered" width="100%">
                                <thead>
                                  <tr> 
                                    <th>Sl.No.</th>
                                    <th>Date</th>
                                    <th>Cheques Request Number</th>
                                    <th>Purpose</th>
                                    <th>Project</th>
                                    <th>Party Name</th>
                                    <th>Cheque Type</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Status With</th>
                                    <th>Operations</th>
                                  </tr>  
                                </thead>
                                <tbody>
                                  <?php 
                                  
                                  $result = mysqli_query($con,"SELECT x.*,y.`fullname`,z.`department_id` FROM `chq_rqentry` x
                                    LEFT JOIN `mstr_emp` y ON y.`id`= x.`enteredby` 
                                    LEFT JOIN hr_employee_service_register z ON z.emp_name=y.id 
                                    WHERE x.`aprvl_status`='7' AND x.`enteredby`='$sessionid'ORDER BY x.`id` DESC ");
                                  $total_results = mysqli_num_rows($result); 
                                  $st=1;
                                  if($total_results>0){
                                    while($fetch=mysqli_fetch_object($result)){ 
                                      $id=$fetch->id; 
                                      //-- hold status
                                      $holdstatus=$fetch->holdstatus;
                                      //-- approval status
                                      $approvalStatus = $fetch->aprvl_status;
                                      //-- created by 
                                      $created_by=$fetch->created_by;
                                      //-- department id 
                                      $departmntid = GetDepartmentId($con,$created_by); 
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
                                            $prjnm=mysqli_query($con,"SELECT x.chq_rqentryid,x.project,y.`id`, y.`pname` FROM `chq_rqentry_apnd` x,`prj_project` y WHERE x.`project`=y.`id` AND x.`chq_rqentryid`='$fetch->id' ORDER BY `x`.`project` ASC ");
                                            while($row = mysqli_fetch_object($prjnm)) { 
                                              ?>
                                              <li><?php echo $row->pname;?></li>
                                              <?php 
                                            }
                                          }else if($fetch->propstyp!='1' && $fetch->id=="") {
                                            echo "NA";
                                          }else{
                                            $prjnm=mysqli_query($con,"SELECT `pname` FROM prj_project WHERE id='$fetch->prjct'");
                                            $prjdetl=mysqli_fetch_object($prjnm); ?>
                                            <li><?php echo $prjdetl->pname;?></li>
                                            <?php 
                                          } 
                                          ?>
                                        </td>
                                        <td>
                                          <?php 
                                          if($fetch->propstyp!='1'){
                                            echo $fetch->prtyother;
                                          }else{ 
                                            $splrqr = mysqli_query($con, "SELECT supplier_name FROM `prj_supplier` WHERE `status`='1' AND `id`='$fetch->prtynm'");
                                            $fthsplr = mysqli_fetch_object($splrqr);
                                            echo $fthsplr->supplier_name;
                                          } 
                                          ?>
                                        </td>
                                        <td><?php  echo $fetch->chqtyp; ?></td>
                                        <td><?php  echo $fetch->amount; ?></td>
                                        <td>
                                          <?php 
                                          if($holdstatus=='1'){ ?>                
                                            <button class="btn btn-danger btn-xs"><b>On Hold</b></button>
                                            <?php 
                                          }else{ 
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
                                          echo '<b style="color:#cc63e7"> Recheck by '.$secondData->fullname.'</b>';
                                          ?>
                                        </td>
                                        <td>
                                          <?php 
                                          if( $approvalStatus=='7' && $created_by==$sessionid && $holdstatus!='1'){
                                            ?> 
                                            <a href="cheqrequestentry.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                                            <?php 
                                          } 
                                          ?> 
                                          <a href="chqentryview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                        </td>
                                      </tr>              
                                      <?php 
                                      $st++;
                                    } 
                                  }
                                  // Error Message For Record Not Found.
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
            <!-- </form> -->
            <div id="pdfContainer"></div>
          </div>
          <!-- /row ends here -->
        </section>
      </div>
      <!-- /#page-wrapper -->
      <?php require_once('../footer.php'); ?>
    </div>
    <!-- /#wrapper -->
    <!-- Metis Menu Plugin JavaScript -->
    <script src="../js/metisMenu.min.js"></script>
    <!-- Custom Theme JavaScript -->   
    <script src="../js/startmin.js"></script>
    <form method="post" action="ajaxapi/cheq_requset_ajax/cheq_reqstlistpdf.php" target="_blank">
      <div class="modal fade" id="forgownlodmodl" role="dialog" >
        <div class="modal-dialog">
          <!-- Modal content-->
          <div class="modal-content">
            <div class="modal-header">
              <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
              <input type="hidden" name="arr_mainid" id="arr_mainid">
              <div class="col-lg-12">
                <label>Please Select One of these: ?</label>
                <label class="radio-inline">
                  <input type="radio" name="trail" value="1">With Trail 
                </label>
                <label class="radio-inline">
                  <input type="radio" name="trail" value="2">Without Trail 
                </label>
              </div>
            </div>
            <div class="modal-footer">
              <button type="submit" class="btn btn-primary" name="bl_vw_dwnl">Submit</button>
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
          </div>
        </div>
      </div>
    </form>
  </body>
</html>

<script>
  $(function () {
    $('[data-toggle="tooltip"]').tooltip()
  })

  $(document).ready(function(){

    $('#select_all').on('click',function(){ 
      if(this.checked){
        $('input:checkbox').prop('checked',true);
      }else {
        $('input:checkbox').prop('checked', false);
      }     
    });

    $('#pdfButton').on('click', function(){
      // Declare a checkbox array
      var chkArray = [];
      // Look for all checkboxes that have a specific class and was checked
      $(".chk:checked").each(function() {
        chkArray.push($(this).val());
      });
        // Join the array separated by the comma
        var selected;
        selected = chkArray.join(',') ;
        if(selected.length == 0){
          alert("Please select at least one checkbox."); 
          return false; 
        }else{
          //alert("Selected checkboxes value: " + selected); 
          /*$.ajax({
            url:'ajaxapi/cheq_requset_ajax/cheq_reqstlistpdf.php',
            data:{chkArray:chkArray},
            type:'POST',
            success:function(res){
              //alert(res);
              $("#pdfContainer").html(res);
            }
            
          });*/
          $("#arr_mainid").val(chkArray);
          $('#forgownlodmodl').modal();
          return true;
          
        }
    });
});
</script>

