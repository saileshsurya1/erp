<?php
  require_once('../../auth.php'); 
  require_once('../../config.php'); 
?>
<?php include_once('../../workflownotif.php');  // Workflow Notification ?>
<?php
if((isset($_GET['p_id'])) && (isset($_GET['p_id'])))
{
  $p_id = $_GET['p_id'];
  $sub_id = $_GET['sub_id'];

  if(isset($_POST['unitsbmt'])) // Add query  
  {    
    $total = count($_POST['scedule_date']);
    $created_by = $_SESSION['ERP_SESS_ID'];
    $present_date = date('Y-m-d');
    for($i = 0; $i < $total; $i++) { 
      $unique = date("Ymdhis").$i;
      $scedule_order =  $_POST['scedule_date'][$i];
      $unit_bms = mysqli_real_escape_string($con,$_POST['unit_bms'][$i]);
      if($unit_bms != "" && $scedule_order != "")
      {
      $data_insert=mysqli_query($con,"INSERT INTO `resco_prjdetails`(`prj_id`,`subprj_id`,`unique`,`unit`,`comp_date`,`status`,`created_by`,`created_on`) VALUES ('$p_id','$sub_id','$unique','$unit_bms','$scedule_order','1','$created_by','$present_date')");
      }
    }
    $last_id = mysqli_insert_id($con);
    if($data_insert ){
      $msg="Resco Project Details Unit Added Successfully";
      //header("Location: add_detail.php?msg=$msg&p_id=$p_id&sub_id=$sub_id");
    ?>
      <!-- <script type="text/javascript">
        setTimeout(function(){location.href="add_detail.php?msg=$msg&p_id=$p_id&sub_id=$sub_id"} , 100);
      </script> -->
    <?php
    }else {
      $msgel="Unsuccessfull in handover...retry again";
    }

    //*************notification Add time************//
    $get_prj =mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`=".$p_id);
    $ftch_prj=mysqli_fetch_object($get_prj);
    $prj_name=$ftch_prj->pname;
    $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$sub_id."'");
    $subprj_name = mysqli_fetch_object($sub_prj_name);
    $sub_name = $subprj_name->spname;
    $apprv_id ="574, 615";
    $status_type = "Added";
    $notmsg = "New UNIT/BMS Of " . $prj_name . " " .$sub_name. " " .$status_type . " By " .$_SESSION['ERP_SESS_FULLNAME'];
    sendWfnotification($con,$notmsg,$last_id,"Add UNIT/BMS","" ,"",$apprv_id,"resco/resco_panel/add_detail.php?p_id=$p_id&sub_id=$sub_id",$created_by);
  }

  ///*************Approval***************///
  if (isset($_POST['fstapvl_btn']))
  {
    $hidapvl_id = $_POST['hidapvl_id'];
    $fstresn_apvl = $_POST['fstresn_apvl'];
    $approvl_by = $_SESSION['ERP_SESS_ID'];
    $fstapvl_date = date("Y-m-d");
    $upqry = mysqli_query($con, "UPDATE `resco_prjdetails` SET `approvl_by`='$approvl_by', `apvl_status`='1' WHERE `unique`='$hidapvl_id'");
    $fstapvl = mysqli_query($con, "INSERT INTO `resco_addunit_appvl`(`addunt_id`, `reason_for`, `reason_date`, `aprovl_by`, `whatstatus`) VALUES ('$hidapvl_id', '$fstresn_apvl', '$fstapvl_date', '$approvl_by', 'Approved')");
    //*************notification Approval time************//
    $get_dtl =mysqli_query($con,"SELECT * FROM `resco_prjdetails` WHERE `unique`='$hidcncl_id' "); //created by
    $ftch_apvlid=mysqli_fetch_object($get_dtl);
    $created_by = $ftch_apvlid->created_by;

    $get_prj =mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`=".$p_id); //project
    $ftch_prj=mysqli_fetch_object($get_prj);
    $prj_name=$ftch_prj->pname;

    $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$sub_id."'"); //sub project
    $subprj_name = mysqli_fetch_object($sub_prj_name);
    $sub_name = $subprj_name->spname;

    $apprv_id = $created_by;
    $last_id = $hidapvl_id;
    $created_id = $_SESSION['ERP_SESS_ID'];
    $status_type = "Approved";
    $notmsg = "New UNIT/BMS Of " . $prj_name . " " .$sub_name. " " .$status_type . " By " .$_SESSION['ERP_SESS_FULLNAME'];
    sendWfnotification($con,$notmsg,$last_id,"Add UNIT/BMS","" ,"",$apprv_id,"resco/resco_panel/add_detail.php?p_id=$p_id&sub_id=$sub_id",$created_id);
     
  }

  if(isset($_POST['fstcncl_btn'])){  /// cancel 
      $hidcncl_id = $_POST['hidcncl_id'];  
      $fstresn_cncl = $_POST['fstresn_cncl'];
      $approvl_by = $_SESSION['ERP_SESS_ID'];
      $fstcncl_date = date("Y-m-d");
      $upqry = mysqli_query($con,"UPDATE `resco_prjdetails` SET `approvl_by`='$approvl_by', `apvl_status`='3' WHERE `unique`='$hidcncl_id'");
      $fstcncl = mysqli_query($con, "INSERT INTO `resco_addunit_appvl`(`addunt_id`, `reason_for`, `reason_date`, `aprovl_by`, `whatstatus`) VALUES ('$hidcncl_id', '$fstresn_cncl', '$fstcncl_date', '$approvl_by', 'Reject')");
      //*************notification Reject time************//
      $get_dtl =mysqli_query($con,"SELECT * FROM `resco_prjdetails` WHERE `unique`='$hidcncl_id' "); 
      $ftch_apvlid=mysqli_fetch_object($get_dtl);
      $created_by = $ftch_apvlid->created_by; //created by

      $get_prj =mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`=".$p_id); //project
      $ftch_prj=mysqli_fetch_object($get_prj);
      $prj_name=$ftch_prj->pname;

      $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$sub_id."'"); 
      $subprj_name = mysqli_fetch_object($sub_prj_name);
      $sub_name = $subprj_name->spname; //sub project

      $last_id = $hidapvl_id;
      $apprv_id = $created_by;
      $created_id = $_SESSION['ERP_SESS_ID'];
      $status_type = "Reject";
      $notmsg = "New UNIT/BMS Of " . $prj_name . " " .$sub_name. " " .$status_type . " By " .$_SESSION['ERP_SESS_FULLNAME'];
      sendWfnotification($con,$notmsg,$last_id,"Add UNIT/BMS","" ,"",$apprv_id,"resco/resco_panel/add_detail.php?p_id=$p_id&sub_id=$sub_id",$created_id);
    }
  ?>



<!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
     

      <title>RESCO ADD UNIT : Suryam Group</title>

      <!-- Bootstrap Core CSS -->
      <link href="../../css/bootstrap.min.css" rel="stylesheet">

      <!-- MetisMenu CSS -->
      <link href="../../css/metisMenu.min.css" rel="stylesheet">

      <!-- Timeline CSS -->
      <link href="../../css/timeline.css" rel="stylesheet">

      

      <!-- Morris Charts CSS -->
      <link href="../../css/morris.css" rel="stylesheet">

      <!-- Custom Fonts -->
      <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

      <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
      <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
      <![endif]-->
      
       <!-- jQuery -->
      <script src="../../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../../js/bootstrap.min.js"></script>
      
      <link rel="shortcut icon" href="../../images/favicon.png" />
      <!-- Data tables-->
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
      <!-- // -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
      <!-- Custom CSS -->
      <link href="../../css/startmin.css" rel="stylesheet">
      <!--Clock-->
      <script src="../../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <!-- DATETIMEPICKER CDNs -->
      <script>
        $(document).ready(function() { 
          startclock ();
        })
      </script>
      <script>
        $(document).ready(function(){
          //Pagination numbers
          $('#dlrtbl, #dlrtbl1').DataTable({
          "pagingType": "simple_numbers"
          });
        });
      </script>
      <script type="text/javascript">
        $(document).ready(function () {
          $('#scedule_date').datetimepicker({
            format:'YYYY-MM-DD',
            widgetPositioning:{
              horizontal: 'auto',
              vertical: 'bottom'
            }
          });
        });
      </script>

      <script>
        $(document).ready(function() {
          $('#maintain_table').DataTable({
              responsive: true,
              pagingType: "full_numbers",
              stateSave: true,
              "bDestroy": true
          });
        });
      </script>
      <script type="text/javascript">
      $(document).ready(function() 
      {
        var max_fields = 15; //Maximum input boxes allowed
        var wrapper = $(".input_fields_wrap"); //Fields wrapper
        var add_button = $(".add_feild_button"); //Add button ID
        var x = 1; //initlal text box count
        $(add_button).click(function(e){ //on add input button click
          e.preventDefault();
            if(x < max_fields){ //max input box allowed
              x++; //text box increment
              $(wrapper).append(' <div id="append" class="row"><div class="col-lg-3"><div class="form-group"><label for="unit_bms">UNIT/BMS:</label><input type="text" name="unit_bms[]" id="unit_bms'+x+'" class= "form-control unit_bms" autocomplete="off" onfocusout="checkName(this)" ></div><div id="uname_response'+x+'" ><div class="col-md-12" id="errorunt'+x+'" style="display:none;" align="center"><strong style="color:red;font-size: 14px;" id="untmsg'+x+'"></strong></div></div></div><div class="col-lg-3"><div class="form-group"><label for="scedule_date">Complete Date:</label><input type="text" name="scedule_date[]" id="scedule_date'+x+'" class= "form-control scedule_date" autocomplete="off" ></div></div><button class="btn btn-danger btn-xs remove_field">x</button></div>'); //add input box
            } 
            // $(document).ready(function(){
            //   $("#unit_bms"+x).keyup(function(){
            //     var unit_bms = $(this).val().trim();
            //     var prj_nmid = $('#prj_nmid').val();
            //     var subprj_nmid = $('#subprj_nmid').val();
            //     if(unit_bms != ''){
            //       $.ajax({
            //         url:'resco_ajax/unitrelated_ajax/getcheck_unt_avaibility.php',
            //         type: 'post',
            //         data: {unitnm:unit_bms, prj_nmid:prj_nmid, subprj_nmid:subprj_nmid},
            //         success: function(response){
            //           $('#uname_response'+x).html(response);
            //         }
            //       });
            //     }else{
            //       $('#uname_response'+x).html('');
            //     }
            //   });
            // });
            $(document).ready(function(){
              var unit_nm= false;
              $("#unit_bms"+x).keyup(function(){
                var unit_bms = $(this).val().trim();
                var prj_nmid = $('#prj_nmid').val();
                var subprj_nmid = $('#subprj_nmid').val();
                if(unit_bms != ''){
                  $.ajax({
                    url:'resco_ajax/unitrelated_ajax/getcheck_unt_avaibility.php',
                    type: 'post',
                    data: {unitnm:unit_bms, prj_nmid:prj_nmid, subprj_nmid:subprj_nmid},
                    success: function(response){
                      if (response == '1' ) {
                        unit_nm = false;
                        $("#untmsg"+x).html("! Sorry.. Not Available");
                        $("#errorunt"+x).show().delay(6000).fadeOut();
                        $("#scedule_date"+x).prop('disabled',true);
                        $("#unitsbmt,.add_feild_button").prop('disabled',true);

                      }else if (response == '0') {
                        unit_nm = true;
                        // $("#untmsg"+x).html("! Available");
                        // $("#errorunt"+x).show().delay(6000).fadeOut();
                        $("#scedule_date"+x).prop('disabled',false);
                        $("#unitsbmt,.add_feild_button").prop('disabled',false);
                        $("#errorunt"+x).hide();
                      }
                    }
                  });
                }else{
                  $("#unit_bms"+x).val('');
                }
              });
            });

            $(document).ready(function () {
              $('#scedule_date'+x).datetimepicker({
                format:'YYYY-MM-DD',
                widgetPositioning:{
                  horizontal: 'auto',
                  vertical: 'bottom'
                   
                }
                 
              });
            });
        });
         
        $(wrapper).on("click",".remove_field", function(e){ //user click on remove text
          e.preventDefault(); 
          $(this).parent('#append').remove(); x--;
        })
      });
      </script>
    </head>
    <body>
      <div id="wrapper">
        <!-- Navigation -->
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
          <?php require_once('../../header.php'); // include Header Portion ?>
          <?php require_once('../../menu.php'); // include Menu Portion ?>
        </nav>
        <div id="page-wrapper">
          <div class="row">
            <div class="col-lg-12">
              <h4 class="page-header">ADD UNIT</h4>
              <span>
                <button onClick='javascript:location.href="deetail_listing.php?p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;">Back to List</button>
              </span>
              <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
              <?php if(isset($msgel)) { echo "<i style=color:#D71313;>".$msgel."</i>"; } ?> 
            </div>
            <!-- /.col-lg-12 -->
          </div>
          <div class="col-lg-12" style="margin-bottom: 20px;">
            <div class="col-lg-6">
              <label for="project">Project:</label> 
              <?php 
              $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$p_id."'");
              $f_prj_name = mysqli_fetch_object($prj_name);
              echo $f_prj_name->pname;
              ?>
            </div>
            <div class="col-lg-6">
              <label for="sub_project">Sub Project:</label> 
              <?php 
              $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$sub_id."'");
              $f_subprj_name = mysqli_fetch_object($sub_prj_name);
              echo $f_subprj_name->spname;
              ?>
            </div>
          </div>
          <div class="row">
            <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
              <input type="hidden" name="prj_nmid" id="prj_nmid" value="<?php echo $p_id; ?>">
              <input type="hidden" name="subprj_nmid" id="subprj_nmid" value="<?php echo $sub_id; ?>">
              <div class="input_fields_wrap">
                <div class="row">
                  <div class="col-lg-3">  
                    <div class="form-group"> 
                      <label for="unit_bms">UNIT/BMS:</label>
                       <input type="text" name="unit_bms[]" id="unit_bms" class= "form-control unit_bms" autocomplete="off" onfocusout="checkName(this)">
                    </div>
                    <!--response unit vailable--->
                    <div id="uname_response" ></div>
                    <div class="col-md-12" id="errorunt" style="display:none;" align="center">
                      <strong style="color:red;font-size: 14px;" id="untmsg"></strong>   
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="scedule_date">Complete Date:</label>
                      <input type="text" name="scedule_date[]" id="scedule_date" class= "form-control scedule_date" autocomplete="off" >
                    </div>
                  </div>
                  <div class="col-lg-2">
                    <button class="btn btn-primary btn-xs add_feild_button">+</button>
                  </div>
                </div>
              </div>
              <div class="col-md-12" id="errortbl" style="display:none;" align="center">
                <strong style="color:red;font-size: 14px;" id="tblmsg"></strong>   
              </div>
              <div class="col-lg-12">
                <input type="submit" name="unitsbmt"  id="unitsbmt" value="SUBMIT"   class="btn btn-success mr-2 unitsbmt1" style="float: right; margin-right: 20px;margin-bottom: 20px;" >    
              </div>
            </form>
          </div>
          <!-- /.row -->
          <div class ="row" style="padding-top: 50px;">
            <div class="col-lg-12">
              <div class="panel panel-default">
                <div class="panel-heading" style="height: 40px;">
                  <!-- <button onClick='javascript:location.href="addvalue.php"' class="btn btn-success" style="font-weight: bold;">ADD VALUE</button> -->
                </div>
                <div class="panel-body">
                  <!-- uy -->
                  <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix">
                      <div style="margin-left:20px;" id="tabs_div">
                        <ul class="nav nav-tabs" style="font-weight: bold">
                          <li class="active"><a href="#all" data-toggle="tab">
                            <?php
                              $result = mysqli_query($con,"SELECT COUNT(id) AS all_count FROM `resco_prjdetails` WHERE `prj_id`='$p_id' AND `subprj_id`='$sub_id' AND status ='1' ORDER BY id DESC ");
                              $total_results = mysqli_fetch_object($result); 
                              // $all_count = $total_results->all_count;
                              // $all_count1 = $total_results1->all_count1; 
                              // $totl = $all_count+$all_count1; ?>
                              All (<?php echo $total_results->all_count; ?>)</a>
                          </li>

                          <li><a href="#pending" data-toggle="tab">
                            <?php 
                              $peding_stg = '';
                              $admin_apvl = array("615","574"); //574=bikram rout 615=jogasish sir 
                              if (in_array($_SESSION['ERP_SESS_ID'], $admin_apvl)) {
                                $peding_stg .= " AND `apvl_status` IN ('0') ";
                              }else{
                                $peding_stg .= "AND created_by='".$_SESSION['ERP_SESS_ID']."' AND `apvl_status` IN ('0')";
                              }
                              $result = mysqli_query($con,"SELECT COUNT(id) AS peding_count FROM `resco_prjdetails` WHERE `prj_id`='$p_id' AND `subprj_id`='$sub_id' AND status='1' ".$peding_stg." ORDER BY id DESC");
                              $total_results = mysqli_fetch_object($result);
                                 
                              if($peding_stg!=''){
                                $total = $total_results->peding_count;
                              }else{
                                $total = 0;
                              }
                            ?>
                            Pendings (<?php echo $total; ?>)</a>
                          </li>
                          

                          <!-- <li><a href="#recheck" data-toggle="tab"> -->
                            <?php
                            // $result = mysqli_query($con,"SELECT COUNT(id) AS rechek_count FROM `resco_valuation_add` WHERE status='1' AND created_by='$sessionid' AND `apvl_status` IN ('2') ORDER BY `id` DESC");
                            //   $total_results = mysqli_fetch_object($result); ?>
                              
                            <!-- Recheck (<?php //echo $total_results->rechek_count; ?>)</a> -->
                          <!-- </li> -->
                          <li><a href="#approve" data-toggle="tab">
                            <?php
                            $result = mysqli_query($con,"SELECT COUNT(id) AS all_count FROM `resco_prjdetails` WHERE `prj_id`='$p_id' AND `subprj_id`='$sub_id' AND status ='1' AND apvl_status='1' ORDER BY id DESC ");
                            $total_results = mysqli_fetch_object($result);
                            $all_count = $total_results->all_count; 
                            ?>
                            Approve (<?php echo $all_count; ?>)</a>
                          </li>
                          <li><a href="#rejct" data-toggle="tab">
                            <?php
                            $result = mysqli_query($con,"SELECT COUNT(id) AS rejct_count FROM `resco_prjdetails` WHERE `prj_id`='$p_id' AND `subprj_id`='$sub_id' AND status ='1' AND `apvl_status` IN ('3') ORDER BY `id` DESC");
                            $total_results = mysqli_fetch_object($result); ?>
                            Reject (<?php echo $total_results->rejct_count; ?>)</a>
                          </li>
                        </ul>
                      </div>
                    </div>
                  <div class="panel-body">
                    <div class="tab-content">
                      <!---------Start All ----------->
                      <div class="tab-pane fade in active" id="all">
                        <div class="table-responsive">
                          <table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">
                            <thead>
                              <tr> 
                                <th>SlNO</th>
                                <th>UNIT/BMS</th>
                                <th>Complete Date</th>
                                <th>Status</th>
                                <th>Update</th>
                              </tr> 
                            </thead>
                            <tbody>
                              <?php
                              $i = 0; 
                              $result = mysqli_query($con,"SELECT * FROM `resco_prjdetails` WHERE `prj_id`='$p_id' AND `subprj_id`='$sub_id' AND status ='1' ORDER BY id DESC");
                              while($fetch=mysqli_fetch_object($result))
                              { 
                                $i++;
                                  ?>
                                  <tr>  
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $fetch->unit;?></td>
                                    <td><?php echo $fetch->comp_date;?></td>
                                    <td>
                                      <?php
                                      if($fetch->approvl_by !='')
                                      {
                                        $emp_nm = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch->approvl_by' ");
                                        $ftch_empnm = mysqli_fetch_object($emp_nm); 
                                        $emp_fullname = " With " .$ftch_empnm->fullname;
                                      }
                                      else
                                      {
                                        $emp_fullname='';
                                      }
                                      

                                      if($fetch->apvl_status == '0')
                                      {
                                        echo "<i style=color:#FF8C00;> Pending With JOGASHISH BARIK, BIKRAM ROUT </i> ";
                                      }
                                      if($fetch->apvl_status == '1')
                                      {
                                        echo "<i style=color:green;><b>Approved " . $emp_fullname . " </b></i>";
                                      }
                                      if($fetch->apvl_status == '3')
                                      {
                                        echo "<i style=color:red;>Reject " . $emp_fullname . "</i>";
                                      }
                                      ?>
                                    </td>
                                    <td>
                                      <!-- <a href="view_valueevalutn.php?p_id=<?php //echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs" >View</a> -->
                                      <!-- Button trigger modal -->
                                      <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal<?php echo $fetch->unique; ?>">View</button>

                                      <!-- Modal -->
                                      <div class="modal fade" id="exampleModal<?php echo $fetch->unique; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-lg" role="document">
                                          <div class="modal-content">
                                            <div class="modal-header">
                                              <h5 class="modal-title" id="exampleModalLabel"><center>Approval Status</center></h5>
                                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                              </button>
                                            </div>
                                            <div class="modal-body">
                                              <div class="col-lg-12">
                                                <table class="table table-striped tblbrder">
                                                  <thead>
                                                    <tr style="background-color: #c8a9a9; ">
                                                      <th>SlNo.</th>
                                                      <th>DATE</th>
                                                      <th>MESSAGE</th>
                                                      <th>APPROVED BY</th>
                                                      <th>Status</th>
                                                    </tr>
                                                  </thead>
                                                  <tbody>
                                                    <?php
                                                    $k = 1;
                                                    $get_details = mysqli_query($con, "SELECT * FROM `resco_addunit_appvl` WHERE `addunt_id`='$fetch->unique' ");
                                                    if(mysqli_num_rows($get_details) > 0)
                                                    {
                                                      while ($fetch_apvlstats = mysqli_fetch_object($get_details))
                                                      {
                                                        ?>
                                                        <tr>
                                                          <td><?php echo $k; ?></td>
                                                          <td><?php echo $fetch_apvlstats->reason_date; ?></td>
                                                          <td><?php echo $fetch_apvlstats->reason_for; ?></td>
                                                          <td>
                                                            <?php
                                                            $emp_nm = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch_apvlstats->aprovl_by' ");
                                                            $ftch_empnm = mysqli_fetch_object($emp_nm); 
                                                            echo $emp_fullname = $ftch_empnm->fullname; 
                                                            
                                                            ?>
                                                            </td>
                                                          <td><?php echo $fetch_apvlstats->whatstatus; ?></td>
                                                        </tr>
                                                        <?php
                                                        $k++;
                                                      }
                                                    }
                                                    else{
                                                      echo "<tr><td colspan='5'><center>No Record Found</center></td></tr>";
                                                    } 
                                                    ?>
                                                  </tbody>  
                                                </table>
                                              </div>
                                              <div class="col-lg-12">
                                                <?php
                                                $emplyID = array("615","574");
                                                if (in_array($_SESSION['ERP_SESS_ID'], $emplyID)) // Only for Choosable Super Admin  
                                                {       
                                                  if($fetch->apvl_status == '0')
                                                  {
                                                    ?>
                                                    <ul class="nav nav-tabs">
                                                      <li class="nav-item">
                                                        <a class="nav-link active" data-toggle="tab" href="#fstapvl<?php echo $fetch->unique; ?>"> Approval</a>
                                                      </li>
                                                      <!-- <li class="nav-item">
                                                        <a class="nav-link" data-toggle="tab" href="#fstreck<?php //echo $fetch->unique; ?>">Recheck</a>
                                                      </li> -->
                                                      <li class="nav-item">
                                                        <a class="nav-link" data-toggle="tab" href="#fststag_cancel<?php echo $fetch->unique; ?>">Cancel</a>
                                                      </li>
                                                    </ul>
                                                    <div class="tab-content">
                                                      <div id="fstapvl<?php echo $fetch->unique; ?>" class="tab-pane fade"><br>
                                                        <form method="POST">
                                                          <input type="hidden" name="hidapvl_id" value="<?php echo $fetch->unique;?>">
                                                          <label for="Reason of Approval">Reason of Approval<span>*</span></label>
                                                          <textarea class="form-control" name="fstresn_apvl" required="required"></textarea>
                                                          <input type="submit" value="Approved" name="fstapvl_btn" class="btn btn-success btn-xs"/>
                                                        </form> 
                                                      </div>

                                                      <!-- <div id="fstreck<?php //echo $fetch->unique; ?>" class="tab-pane fade"><br>
                                                        <form method="POST">
                                                          <input type="hidden" name="hidreck_id" value="<?php //echo $fetch->unique;?>">
                                                          <label for="Reason of Recheck">Reason of Recheck<span>*</span></label>
                                                          <textarea class="form-control" name="fstresn_rechk" required="required"></textarea>
                                                          <input type="submit" value="Recheck" name="fstreck_btn" class="btn btn-primary btn-xs"/>
                                                        </form> 
                                                      </div> -->
                                                      <div id="fststag_cancel<?php echo $fetch->unique; ?>" class="tab-pane fade"><br>
                                                        <form method="POST">
                                                          <input type="hidden" name="hidcncl_id" value="<?php echo $fetch->unique;?>">
                                                          <label for="Reason of Cancel">Reason of Cancel<span>*</span></label>
                                                          <textarea class="form-control" name="fstresn_cncl" required="required"></textarea>
                                                          <input type="submit" value="Cancel" name="fstcncl_btn" class="btn btn-danger btn-xs"/>
                                                        </form> 
                                                      </div>
                                                    </div>
                                                    <?php 
                                                  }
                                                  if($fetch->apvl_status=='1'){ echo "<span style='color:green'>Approved</span>"; }
                                                  // if($fetch->apvl_status=='2'){ echo "<span style='color:#025a56'>Recheck</span>"; }  
                                                  if($fetch->apvl_status=='3') { echo "<span style='color:red'>Reject</span>"; } 
                                                } 
                                                ?>
                                              </div>
                                            </div>
                                            <div class="modal-footer">
                                              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                              <!-- <button type="button" class="btn btn-primary">Save changes</button> -->
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                    </td>
                                  </tr>
                                <?php 
                                 
                                }
                                ?>
                            </tbody>
                          </table>
                        </div>
                      </div>
                      <!------End All----->
                      <!----Start Pending----->
                      <div class="tab-pane" id="pending">
                        <div class="table-responsive">
                          <table id="dlrtbl1" class="table table-striped table-hover table-bordered" width="100%">
                            <thead>
                              <tr> 
                                <th>SlNO</th>
                                <th>UNIT/BMS</th>
                                <th>Complete Date</th>
                                <th>Status</th>
                                <th>Update</th>
                              </tr> 
                            </thead>
                            <tbody>
                              <?php
                              $i = 0;
                              $result = mysqli_query($con,"SELECT * FROM `resco_prjdetails` WHERE `prj_id`='$p_id' AND `subprj_id`='$sub_id' AND status='1' ".$peding_stg." ORDER BY id DESC");
                              while($fetch=mysqli_fetch_object($result))
                              { 
                                $i++;
                                  ?>
                                  <tr>  
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $fetch->unit;?></td>
                                    <td><?php echo $fetch->comp_date;?></td>
                                    <td>
                                      <?php
                                      if($fetch->apvl_status == '0')
                                      {
                                        echo "<i style=color:#FF8C00;> Pending With JOGASHISH BARIK, BIKRAM ROUT </i> ";
                                      }
                                      ?>
                                    </td>
                                    <td>
                                      <!-- <a href="view_valueevalutn.php?p_id=<?php //echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs" >View</a> -->
                                      <!-- Button trigger modal -->
                                      <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal1<?php echo $fetch->unique; ?>">View</button>

                                      <!-- Modal -->
                                      <div class="modal fade" id="exampleModal1<?php echo $fetch->unique; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel1" aria-hidden="true">
                                        <div class="modal-dialog modal-lg" role="document">
                                          <div class="modal-content">
                                            <div class="modal-header">
                                              <h5 class="modal-title" id="exampleModalLabel1"><center>Approval Status</center></h5>
                                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                              </button>
                                            </div>
                                            <div class="modal-body">
                                              <div class="col-lg-12">
                                                <table class="table table-striped tblbrder">
                                                  <thead>
                                                    <tr style="background-color: #c8a9a9; ">
                                                      <th>SlNo.</th>
                                                      <th>DATE</th>
                                                      <th>MESSAGE</th>
                                                      <th>APPROVED BY</th>
                                                      <th>Status</th>
                                                    </tr>
                                                  </thead>
                                                  <tbody>
                                                    <?php
                                                    $k = 1;
                                                    $get_details = mysqli_query($con, "SELECT * FROM `resco_addunit_appvl` WHERE `addunt_id`='$fetch->unique' ");
                                                    if(mysqli_num_rows($get_details) > 0)
                                                    {
                                                      while ($fetch_apvlstats = mysqli_fetch_object($get_details))
                                                      {
                                                        ?>
                                                        <tr>
                                                          <td><?php echo $k; ?></td>
                                                          <td><?php echo $fetch_apvlstats->reason_date; ?></td>
                                                          <td><?php echo $fetch_apvlstats->reason_for; ?></td>
                                                          <td>
                                                            <?php
                                                            $emp_nm = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch_apvlstats->aprovl_by' ");
                                                            $ftch_empnm = mysqli_fetch_object($emp_nm); 
                                                            echo $emp_fullname = $ftch_empnm->fullname; 
                                                            
                                                            ?>
                                                          </td>
                                                          <td><?php echo $fetch_apvlstats->whatstatus; ?></td>
                                                        </tr>
                                                        <?php
                                                        $k++;
                                                      }
                                                    }
                                                    else{
                                                      echo "<tr><td colspan='5'><center>No Record Found</center></td></tr>";
                                                    } 
                                                    ?>
                                                  </tbody>  
                                                </table>
                                              </div>
                                              <div class="col-lg-12">
                                                <?php
                                                $emplyID = array("615","574");
                                                if (in_array($_SESSION['ERP_SESS_ID'], $emplyID)) // Only for Choosable Super Admin  
                                                {       
                                                  if($fetch->apvl_status == '0')
                                                  {
                                                    ?>
                                                    <ul class="nav nav-tabs">
                                                      <li class="nav-item">
                                                        <a class="nav-link active" data-toggle="tab" href="#fstapvl<?php echo $fetch->unique; ?>"> Approval</a>
                                                      </li>
                                                      <!-- <li class="nav-item">
                                                        <a class="nav-link" data-toggle="tab" href="#fstreck<?php //echo $fetch->unique; ?>">Recheck</a>
                                                      </li> -->
                                                      <li class="nav-item">
                                                        <a class="nav-link" data-toggle="tab" href="#fststag_cancel<?php echo $fetch->unique; ?>">Cancel</a>
                                                      </li>
                                                    </ul>
                                                    <div class="tab-content">
                                                      <div id="fstapvl<?php echo $fetch->unique; ?>" class="tab-pane fade"><br>
                                                        <form method="POST">
                                                          <input type="hidden" name="hidapvl_id" value="<?php echo $fetch->unique;?>">
                                                          <label for="Reason of Approval">Reason of Approval<span>*</span></label>
                                                          <textarea class="form-control" name="fstresn_apvl" required="required"></textarea>
                                                          <input type="submit" value="Approved" name="fstapvl_btn" class="btn btn-success btn-xs"/>
                                                        </form> 
                                                      </div>

                                                      <!-- <div id="fstreck<?php //echo $fetch->unique; ?>" class="tab-pane fade"><br>
                                                        <form method="POST">
                                                          <input type="hidden" name="hidreck_id" value="<?php //echo $fetch->unique;?>">
                                                          <label for="Reason of Recheck">Reason of Recheck<span>*</span></label>
                                                          <textarea class="form-control" name="fstresn_rechk" required="required"></textarea>
                                                          <input type="submit" value="Recheck" name="fstreck_btn" class="btn btn-primary btn-xs"/>
                                                        </form> 
                                                      </div> -->
                                                      <div id="fststag_cancel<?php echo $fetch->unique; ?>" class="tab-pane fade"><br>
                                                        <form method="POST">
                                                          <input type="hidden" name="hidcncl_id" value="<?php echo $fetch->unique;?>">
                                                          <label for="Reason of Cancel">Reason of Cancel<span>*</span></label>
                                                          <textarea class="form-control" name="fstresn_cncl" required="required"></textarea>
                                                          <input type="submit" value="Cancel" name="fstcncl_btn" class="btn btn-danger btn-xs"/>
                                                        </form> 
                                                      </div>
                                                    </div>
                                                    <?php 
                                                  }
                                                  if($fetch->apvl_status=='1'){ echo "<span style='color:green'>Approved</span>"; }
                                                  // if($fetch->apvl_status=='2'){ echo "<span style='color:#025a56'>Recheck</span>"; }  
                                                  if($fetch->apvl_status=='3') { echo "<span style='color:red'>Reject</span>"; } 
                                                } 
                                                ?>
                                              </div>
                                            </div>
                                            <div class="modal-footer">
                                              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                              <!-- <button type="button" class="btn btn-primary">Save changes</button> -->
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                    </td>
                                  </tr>
                                <?php 
                                 
                                }
                                ?>
                            </tbody>
                          </table>
                        </div>
                      </div>
                      <!------End Pending----->
                      <!----Start Approve----->
                      <div class="tab-pane" id="approve">
                        <div class="table-responsive">
                          <table id="dlrtbl1" class="table table-striped table-hover table-bordered" width="100%">
                            <thead>
                              <tr> 
                                <th>SlNO</th>
                                <th>UNIT/BMS</th>
                                <th>Complete Date</th>
                                <th>Status</th>
                                <th>Update</th>
                              </tr> 
                            </thead>
                            <tbody>
                              <?php
                              $i = 0;
                              $result = mysqli_query($con,"SELECT * FROM `resco_prjdetails` WHERE `prj_id`='$p_id' AND `subprj_id`='$sub_id' AND status='1' AND apvl_status='1' ORDER BY id DESC");
                              while($fetch=mysqli_fetch_object($result))
                              { 
                                $i++;
                                  ?>
                                  <tr>  
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $fetch->unit;?></td>
                                    <td><?php echo $fetch->comp_date;?></td>
                                    <td>
                                      <?php
                                      if($fetch->approvl_by !='')
                                      {
                                        $emp_nm = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch->approvl_by' ");
                                        $ftch_empnm = mysqli_fetch_object($emp_nm); 
                                        $emp_fullname = " With " .$ftch_empnm->fullname;
                                      }
                                      else
                                      {
                                        $emp_fullname='';
                                      }
                                      if($fetch->apvl_status == '1')
                                      {
                                        echo "<i style=color:green;><b>Approved " . $emp_fullname . " </b></i>";
                                      }
                                      ?>
                                    </td>
                                    <td>
                                      <!-- <a href="view_valueevalutn.php?p_id=<?php //echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs" >View</a> -->
                                      <!-- Button trigger modal -->
                                      <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal2<?php echo $fetch->unique; ?>">View</button>

                                      <!-- Modal -->
                                      <div class="modal fade" id="exampleModal2<?php echo $fetch->unique; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel2" aria-hidden="true">
                                        <div class="modal-dialog modal-lg" role="document">
                                          <div class="modal-content">
                                            <div class="modal-header">
                                              <h5 class="modal-title" id="exampleModalLabel2"><center>Approval Status</center></h5>
                                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                              </button>
                                            </div>
                                            <div class="modal-body">
                                              <div class="col-lg-12">
                                                <table class="table table-striped tblbrder">
                                                  <thead>
                                                    <tr style="background-color: #c8a9a9; ">
                                                      <th>SlNo.</th>
                                                      <th>DATE</th>
                                                      <th>MESSAGE</th>
                                                      <th>APPROVED BY</th>
                                                      <th>Status</th>
                                                    </tr>
                                                  </thead>
                                                  <tbody>
                                                    <?php
                                                    $k = 1;
                                                    $get_details = mysqli_query($con, "SELECT * FROM `resco_addunit_appvl` WHERE `addunt_id`='$fetch->unique' ");
                                                    if(mysqli_num_rows($get_details) > 0)
                                                    {
                                                      while ($fetch_apvlstats = mysqli_fetch_object($get_details))
                                                      {
                                                        ?>
                                                        <tr>
                                                          <td><?php echo $k; ?></td>
                                                          <td><?php echo $fetch_apvlstats->reason_date; ?></td>
                                                          <td><?php echo $fetch_apvlstats->reason_for; ?></td>
                                                          <td>
                                                            <?php
                                                            $emp_nm = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch_apvlstats->aprovl_by' ");
                                                            $ftch_empnm = mysqli_fetch_object($emp_nm); 
                                                            echo $emp_fullname = $ftch_empnm->fullname; 
                                                            
                                                            ?>
                                                          </td>
                                                          <td><?php echo $fetch_apvlstats->whatstatus; ?></td>
                                                        </tr>
                                                        <?php
                                                        $k++;
                                                      }
                                                    }
                                                    else{
                                                      echo "<tr><td colspan='5'><center>No Record Found</center></td></tr>";
                                                    } 
                                                    ?>
                                                  </tbody>  
                                                </table>
                                              </div>
                                              <div class="col-lg-12">
                                                <?php
                                                $emplyID = array("615","574");
                                                if (in_array($_SESSION['ERP_SESS_ID'], $emplyID)) // Only for Choosable Super Admin  
                                                {       
                                                  if($fetch->apvl_status == '0')
                                                  {
                                                    ?>
                                                    <ul class="nav nav-tabs">
                                                      <li class="nav-item">
                                                        <a class="nav-link active" data-toggle="tab" href="#fstapvl<?php echo $fetch->unique; ?>"> Approval</a>
                                                      </li>
                                                      <!-- <li class="nav-item">
                                                        <a class="nav-link" data-toggle="tab" href="#fstreck<?php //echo $fetch->unique; ?>">Recheck</a>
                                                      </li> -->
                                                      <li class="nav-item">
                                                        <a class="nav-link" data-toggle="tab" href="#fststag_cancel<?php echo $fetch->unique; ?>">Cancel</a>
                                                      </li>
                                                    </ul>
                                                    <div class="tab-content">
                                                      <div id="fstapvl<?php echo $fetch->unique; ?>" class="tab-pane fade"><br>
                                                        <form method="POST">
                                                          <input type="hidden" name="hidapvl_id" value="<?php echo $fetch->unique;?>">
                                                          <label for="Reason of Approval">Reason of Approval<span>*</span></label>
                                                          <textarea class="form-control" name="fstresn_apvl" required="required"></textarea>
                                                          <input type="submit" value="Approved" name="fstapvl_btn" class="btn btn-success btn-xs"/>
                                                        </form> 
                                                      </div>

                                                      <!-- <div id="fstreck<?php //echo $fetch->unique; ?>" class="tab-pane fade"><br>
                                                        <form method="POST">
                                                          <input type="hidden" name="hidreck_id" value="<?php //echo $fetch->unique;?>">
                                                          <label for="Reason of Recheck">Reason of Recheck<span>*</span></label>
                                                          <textarea class="form-control" name="fstresn_rechk" required="required"></textarea>
                                                          <input type="submit" value="Recheck" name="fstreck_btn" class="btn btn-primary btn-xs"/>
                                                        </form> 
                                                      </div> -->
                                                      <div id="fststag_cancel<?php echo $fetch->unique; ?>" class="tab-pane fade"><br>
                                                        <form method="POST">
                                                          <input type="hidden" name="hidcncl_id" value="<?php echo $fetch->unique;?>">
                                                          <label for="Reason of Cancel">Reason of Cancel<span>*</span></label>
                                                          <textarea class="form-control" name="fstresn_cncl" required="required"></textarea>
                                                          <input type="submit" value="Cancel" name="fstcncl_btn" class="btn btn-danger btn-xs"/>
                                                        </form> 
                                                      </div>
                                                    </div>
                                                    <?php 
                                                  }
                                                  if($fetch->apvl_status=='1'){ echo "<span style='color:green'>Approved</span>"; }
                                                  // if($fetch->apvl_status=='2'){ echo "<span style='color:#025a56'>Recheck</span>"; }  
                                                  if($fetch->apvl_status=='3') { echo "<span style='color:red'>Reject</span>"; } 
                                                } 
                                                ?>
                                              </div>
                                            </div>
                                            <div class="modal-footer">
                                              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                              <!-- <button type="button" class="btn btn-primary">Save changes</button> -->
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                    </td>
                                  </tr>
                                <?php 
                                 
                                }
                                ?>
                            </tbody>
                          </table>
                        </div>
                      </div>
                      <!------End Approve-----> 
                      <!----Start Reject----->
                      <div class="tab-pane" id="rejct">
                        <div class="table-responsive">
                          <table id="dlrtbl1" class="table table-striped table-hover table-bordered" width="100%">
                            <thead>
                              <tr> 
                                <th>SlNO</th>
                                <th>UNIT/BMS</th>
                                <th>Complete Date</th>
                                <th>Status</th>
                                <th>Update</th>
                              </tr> 
                            </thead>
                            <tbody>
                              <?php
                              $i = 0;
                              $result = mysqli_query($con,"SELECT * FROM `resco_prjdetails` WHERE `prj_id`='$p_id' AND `subprj_id`='$sub_id' AND status='1' AND apvl_status='3' ORDER BY id DESC");
                              while($fetch=mysqli_fetch_object($result))
                              { 
                                $i++;
                                  ?>
                                  <tr>  
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $fetch->unit;?></td>
                                    <td><?php echo $fetch->comp_date;?></td>
                                    <td>
                                      <?php
                                      if($fetch->approvl_by !='')
                                      {
                                        $emp_nm = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch->approvl_by' ");
                                        $ftch_empnm = mysqli_fetch_object($emp_nm); 
                                        $emp_fullname = " With " .$ftch_empnm->fullname;
                                      }
                                      else
                                      {
                                        $emp_fullname='';
                                      }
                                      if($fetch->apvl_status == '3')
                                      {
                                        echo "<i style=color:red;>Reject " . $emp_fullname . "</i>";
                                      }
                                      ?>
                                    </td>
                                    <td>
                                      <!-- <a href="view_valueevalutn.php?p_id=<?php //echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs" >View</a> -->
                                      <!-- Button trigger modal -->
                                      <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal2<?php echo $fetch->unique; ?>">View</button>

                                      <!-- Modal -->
                                      <div class="modal fade" id="exampleModal2<?php echo $fetch->unique; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel2" aria-hidden="true">
                                        <div class="modal-dialog modal-lg" role="document">
                                          <div class="modal-content">
                                            <div class="modal-header">
                                              <h5 class="modal-title" id="exampleModalLabel2"><center>Approval Status</center></h5>
                                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                              </button>
                                            </div>
                                            <div class="modal-body">
                                              <div class="col-lg-12">
                                                <table class="table table-striped tblbrder">
                                                  <thead>
                                                    <tr style="background-color: #c8a9a9; ">
                                                      <th>SlNo.</th>
                                                      <th>DATE</th>
                                                      <th>MESSAGE</th>
                                                      <th>APPROVED BY</th>
                                                      <th>Status</th>
                                                    </tr>
                                                  </thead>
                                                  <tbody>
                                                    <?php
                                                    $k = 1;
                                                    $get_details = mysqli_query($con, "SELECT * FROM `resco_addunit_appvl` WHERE `addunt_id`='$fetch->unique' ");
                                                    if(mysqli_num_rows($get_details) > 0)
                                                    {
                                                      while ($fetch_apvlstats = mysqli_fetch_object($get_details))
                                                      {
                                                        ?>
                                                        <tr>
                                                          <td><?php echo $k; ?></td>
                                                          <td><?php echo $fetch_apvlstats->reason_date; ?></td>
                                                          <td><?php echo $fetch_apvlstats->reason_for; ?></td>
                                                          <td>
                                                            <?php
                                                            $emp_nm = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch_apvlstats->aprovl_by' ");
                                                            $ftch_empnm = mysqli_fetch_object($emp_nm); 
                                                            echo $emp_fullname = $ftch_empnm->fullname; 
                                                            
                                                            ?>
                                                          </td>
                                                          <td><?php echo $fetch_apvlstats->whatstatus; ?></td>
                                                        </tr>
                                                        <?php
                                                        $k++;
                                                      }
                                                    }
                                                    else{
                                                      echo "<tr><td colspan='5'><center>No Record Found</center></td></tr>";
                                                    } 
                                                    ?>
                                                  </tbody>  
                                                </table>
                                              </div>
                                              <div class="col-lg-12">
                                                <?php
                                                $emplyID = array("615","574");
                                                if (in_array($_SESSION['ERP_SESS_ID'], $emplyID)) // Only for Choosable Super Admin  
                                                {       
                                                  if($fetch->apvl_status == '0')
                                                  {
                                                    ?>
                                                    <ul class="nav nav-tabs">
                                                      <li class="nav-item">
                                                        <a class="nav-link active" data-toggle="tab" href="#fstapvl<?php echo $fetch->unique; ?>"> Approval</a>
                                                      </li>
                                                      <!-- <li class="nav-item">
                                                        <a class="nav-link" data-toggle="tab" href="#fstreck<?php //echo $fetch->unique; ?>">Recheck</a>
                                                      </li> -->
                                                      <li class="nav-item">
                                                        <a class="nav-link" data-toggle="tab" href="#fststag_cancel<?php echo $fetch->unique; ?>">Cancel</a>
                                                      </li>
                                                    </ul>
                                                    <div class="tab-content">
                                                      <div id="fstapvl<?php echo $fetch->unique; ?>" class="tab-pane fade"><br>
                                                        <form method="POST">
                                                          <input type="hidden" name="hidapvl_id" value="<?php echo $fetch->unique;?>">
                                                          <label for="Reason of Approval">Reason of Approval<span>*</span></label>
                                                          <textarea class="form-control" name="fstresn_apvl" required="required"></textarea>
                                                          <input type="submit" value="Approved" name="fstapvl_btn" class="btn btn-success btn-xs"/>
                                                        </form> 
                                                      </div>

                                                      <!-- <div id="fstreck<?php //echo $fetch->unique; ?>" class="tab-pane fade"><br>
                                                        <form method="POST">
                                                          <input type="hidden" name="hidreck_id" value="<?php //echo $fetch->unique;?>">
                                                          <label for="Reason of Recheck">Reason of Recheck<span>*</span></label>
                                                          <textarea class="form-control" name="fstresn_rechk" required="required"></textarea>
                                                          <input type="submit" value="Recheck" name="fstreck_btn" class="btn btn-primary btn-xs"/>
                                                        </form> 
                                                      </div> -->
                                                      <div id="fststag_cancel<?php echo $fetch->unique; ?>" class="tab-pane fade"><br>
                                                        <form method="POST">
                                                          <input type="hidden" name="hidcncl_id" value="<?php echo $fetch->unique;?>">
                                                          <label for="Reason of Cancel">Reason of Cancel<span>*</span></label>
                                                          <textarea class="form-control" name="fstresn_cncl" required="required"></textarea>
                                                          <input type="submit" value="Cancel" name="fstcncl_btn" class="btn btn-danger btn-xs"/>
                                                        </form> 
                                                      </div>
                                                    </div>
                                                    <?php 
                                                  }
                                                  if($fetch->apvl_status=='1'){ echo "<span style='color:green'>Approved</span>"; }
                                                  // if($fetch->apvl_status=='2'){ echo "<span style='color:#025a56'>Recheck</span>"; }  
                                                  if($fetch->apvl_status=='3') { echo "<span style='color:red'>Reject</span>"; } 
                                                } 
                                                ?>
                                              </div>
                                            </div>
                                            <div class="modal-footer">
                                              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                              <!-- <button type="button" class="btn btn-primary">Save changes</button> -->
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                    </td>
                                  </tr>
                                <?php 
                                 
                                }
                                ?>
                            </tbody>
                          </table>
                        </div>
                      </div>
                      <!------End Reject----->                                  
                                                    
                   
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
        </div>
        <!-- /#page-wrapper -->
        <?php require_once('../../footer.php'); ?>
      </div>
      <!-- /#wrapper -->
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../../js/startmin.js"></script>
    </body>
  </html>
  <script>
    // Form Validation
    $(document).ready(function(){
        
      $("#unitsbmt").click(function(){
        var isunit_bmsempty =0;
        var isscedule_dateempty =0;
        $(".unit_bms").each(function (item) {
          var unit_bms = $(this).val();
          if(unit_bms==''){
            $("#tblmsg").html("! Please Provide The UNIT/BMS");
            $("#errortbl").show().delay(6000).fadeOut();
            // $('#prjnm').focus();
            $(this).parent().parent().find('.unit_bms').focus();
            isunit_bmsempty=Number(isunit_bmsempty+1);
            return false;
          }
        });
        if(isunit_bmsempty>0){
              return false;
        }
        $(".scedule_date").each(function (item) {  
          var scedule_date=$(this).parent().parent().find('.scedule_date').val();
          //var unit_bms = $(this).val();
          //alert(mat_name);
          if(scedule_date==''){
            $("#tblmsg").html("! Please Provide The Complete Date");
            $("#errortbl").show().delay(6000).fadeOut();
            $(this).parent().parent().find('.scedule_date').focus();
            isscedule_dateempty=Number(isscedule_dateempty+1);
            return false;
          }
          
        });
        if(isunit_bmsempty>0 || isscedule_dateempty>0){
              return false;
        }
        else {
          return true;
        }
      });
    });
  </script>
  <!-- <script>
    $(document).ready(function(){
      $("#unit_bms").keyup(function(){
        var unit_bms = $(this).val().trim();
        var prj_nmid = $('#prj_nmid').val();
        var subprj_nmid = $('#subprj_nmid').val();
        if(unit_bms != ''){
          $.ajax({
            url:'resco_ajax/unitrelated_ajax/getcheck_unt_avaibility.php',
            type: 'post',
            data: {unitnm:unit_bms, prj_nmid:prj_nmid, subprj_nmid:subprj_nmid},
            success: function(response){
              $('#uname_response').html(response);
            }
          });
        }else{
          $("#uname_response").html("");
        }
      });

    });
  </script> -->
  <script>
    $(document).ready(function(){
      var unit_nm= false;
      $("#unit_bms").keyup(function(){
        var unit_bms = $(this).val().trim();
        var prj_nmid = $('#prj_nmid').val();
        var subprj_nmid = $('#subprj_nmid').val();
        if(unit_bms != ''){
          $.ajax({
            url:'resco_ajax/unitrelated_ajax/getcheck_unt_avaibility.php',
            type: 'post',
            data: {unitnm:unit_bms, prj_nmid:prj_nmid, subprj_nmid:subprj_nmid},
            success: function(response){
              if (response == '1' ) {
                unit_nm = false;
                $("#untmsg").html("! Sorry.. Not Available");
                $("#errorunt").show().delay(6000).fadeOut();
                $("#scedule_date,#unitsbmt,.add_feild_button").prop('disabled',true);

              }else if (response == '0') {
                unit_nm = true;
                // $("#untmsg").html("! Available");
                // $("#errorunt").show().delay(6000).fadeOut();
                $("#scedule_date,#unitsbmt,.add_feild_button").prop('disabled',false);
                $("#errorunt").hide();
              }
            }
          });
        }else{
          $("#unit_bms").val('');
        }
      });
    });
  </script>
  <script>
    function checkName(thisvalues) {
      var currentval = $('#' + thisvalues.id).val();
      $('.unit_bms').each(function () {
        //console.log(this.value + ',' + this.id);
        if(currentval !='' && this.value!=''){
          if (currentval == this.value && thisvalues.id != this.id) {
            $("#tblmsg").html("! UNIT/BMS Name Are Same");
            $("#errortbl").show().delay(6000).fadeOut();
            alert( ''+ this.value+ ' UNIT/BMS Name Are Same');
            // $('.unit_bms').css({'border':'solid 1px red'});
            // $('.unit_bms').focus();
            $("#scedule_date,#unitsbmt,.add_feild_button").prop('disabled',true);
          }
        }
        else{
          $("#scedule_date,#unitsbmt,.add_feild_button").prop('disabled',false);
        }
      });
    }
  </script>
  <!-- <script>
    $(function(){

    $('#unitsbmt').click(function(){

    var len = $('input').length,i;
    $('input').css({'border':'solid 1px #888'})

    for(i=0; i < len; i++){
      var v = $('input:eq('+ i +')').val();
      //for( k=0; k < i; k++ ){
        //var s = $('input:eq('+ k +')').val();
        if( v !=''){
          $('input:eq('+ i +')').css({'border':'solid 1px #F00'})
          //$('input:eq('+ k +')').css({'border':'solid 1px #F00'})
          return false;
        }
       //}
     }
  })

})
  </script> -->
  <script>
      <?php
    if(isset($_REQUEST['fstapvl_btn'])){
      ?>
      $(document).ready(function(){
           swal("Congratulations !","Approved Successfully","success");
        });
      
    <?php } ?>
      
    <?php 
    if(isset($_REQUEST['fstcncl_btn'])){
      ?>
      $(document).ready(function(){
           swal("Congratulations !","Cancel Successfully","success");
        });
    <?php } ?>
  </script>
<?php
}
?>
