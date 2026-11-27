<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php error_reporting(E_ERROR | E_PARSE);?>
<?php include_once('../../workflownotif.php');  // Workflow Notification ?>
<!-- 
   ::Page Nomenclature::
  
  # Module Name: RESCO Module <Module name for which is it used>
  # Page Name: unt_bilvalu_dtls_edit.php <self page name>
  # About Page: Show UNIT BILL Values Update
           
  # Creation By: PUJA VERMA  <who created the page>
  # Creation Date: 2023-03-03 <page creation date>
  # Linked Page(s): NA
   
   -->
    <?php 
        $p_id = $_GET['p_id'];
        $sub_id = $_GET['sub_id'];
        $unt_id = $_GET['unt_id'];
        ///$bill_date = $_GET['bill_dt']; 
        $id = $_GET['id'];


    ?>
    <?php
    if(isset($_POST['untbil_sbmt'])){
      $billdt1 = mysqli_real_escape_string($con, $_POST['billdt']);
      $prev_dat = mysqli_real_escape_string($con, $_POST['last_prevt_date']);
      $totl_prevrd = mysqli_real_escape_string($con, $_POST['totl_prevrd']);
      $totl_presnt_rd = mysqli_real_escape_string($con, $_POST['totl_presnt_rd']);
      $totl_genratn = mysqli_real_escape_string($con, $_POST['totl_genratn']);
      $reason_msg = mysqli_real_escape_string($con, $_POST['reason_msg']);
      $total_value_amnt = mysqli_real_escape_string($con, $_POST['total_value_amnt']); // get total value
      $created_by = $_SESSION['ERP_SESS_ID'];

      $unit_name = mysqli_real_escape_string($con, $_POST['unit_name']); //get unit name 

      date_default_timezone_set("Asia/Kolkata");
      $c_date_time = date("Y-m-d H:i:s");

      $update = mysqli_query($con, "UPDATE `resco_bill_unitvalu_invice` SET `total_value_amnt`='$total_value_amnt',`bill_dat`='$billdt1', `prev_dat`='$prev_dat', `totl_presnt_rd_fst`='$totl_presnt_rd', `totl_genratn_fst`='$totl_genratn', `totl_prevrd_fst`='$totl_prevrd', `created_by`='$created_by', `creation_on`='$c_date_time', `status`='1', `apval_status`='0', `aproval_by`='0',`email_stats`='0' WHERE `p_id`='$p_id' AND `sub_id`='$sub_id' AND `grupbmsid`='$unt_id' AND `id`='$id'");

      $total = count($_POST['indibisulbms_id']);
      for($i = 0; $i < $total; $i++)
      {
        $indibisulbms_id = mysqli_real_escape_string($con, $_POST['indibisulbms_id'][$i]);
        $bill_dt = mysqli_real_escape_string($con, $_POST['bill_dt'][$i]);
        $prev_read = mysqli_real_escape_string($con, $_POST['prev_read'][$i]);
        $pr_reading = mysqli_real_escape_string($con, $_POST['pr_reading'][$i]);
        $genration = mysqli_real_escape_string($con,$_POST['genration'][$i]);
        $trackso_ctual_rd = mysqli_real_escape_string($con,$_POST['trackso_ctual_rd'][$i]);
        $update_query = mysqli_query($con, "UPDATE `resco_bill_unitvalu` SET `indibisulbms_id`='$indibisulbms_id', `bill_dt`='$bill_dt',`prev_read`='$prev_read', `pr_reading`='$pr_reading', `genration`='$genration', `totl_prevrd`='$totl_prevrd', `totl_presnt_rd`='$totl_presnt_rd', `totl_genratn`='$totl_genratn', `trackso_ctual_rd`='$trackso_ctual_rd', `created_by`='$created_by', `c_date_time`='$c_date_time',`status`='1',`apval_status`='0',`aproval_by`='0',`email_sts`='0' WHERE `prj_id`='$p_id' AND `sub_pid` ='$sub_id' AND `grupbms`='$unt_id' AND `bil_invic_id` = '$id' AND `indibisulbms_id`='$indibisulbms_id'");
      }
      $total_calcultn = count($_POST['fild_cod']);
      for ($k=0; $k < $total_calcultn; $k++) 
      { 
        //$bill_dt2 = $_POST['bill_dt'][$k];
        $caculatn_nm = $_POST['caculatn_nm'][$k];
        $details_nm = $_POST['details_nm'][$k]; 
        $fild_cod = $_POST['fild_cod'][$k]; 
        $rate_nm = $_POST['rate_nm'][$k];
        $totl_data_calcultn = $_POST['totl_data_calcultn'][$k]; 

        $data_insert1 = mysqli_query($con, "UPDATE `resco_bill_unitvalu_calcutn` SET `bill_date`='$billdt1', `totl_gen`='$totl_genratn',`totl_presntrd`='$totl_presnt_rd', `totl_prevread`='$totl_prevrd', `fild_cod`='$fild_cod', `details_nm`='$details_nm',`rate_nm`='$rate_nm',`caculatn_nm`='$caculatn_nm', `totl_data_calcultn`='$totl_data_calcultn',`status`='1',`apval_status`='0' WHERE `project_id`='$p_id' AND `sub_prjid`='$sub_id' AND `grupbms_id`='$unt_id' AND `bil_invic_id_one`='$id' AND `fild_cod`='$fild_cod' ");
      }
      $insert_updated_qry = mysqli_query($con, "INSERT INTO `resco_bill_unitvalu_apvl`(`untbil_cal_id`, `status`, `approve_by`, `msg`, `approve_dt`) VALUES ('$id', '8', '$created_by', '$reason_msg', '$c_date_time')");

      if($update_query )
      {
        $msg="Updated Is Successfully";
        //*************notification Add time************//
        $apprv_id ="489";  //489 - deepika biswal
        $status_type = "Updated";
        $created_id = $_SESSION['ERP_SESS_ID'];
        $last_id = $id ;
        $notmsg = "New Bill- " . $billdt1 . " " . $status_type . " By " .$_SESSION['ERP_SESS_FULLNAME']. " For Unit Name " .$unit_name;
        sendWfnotification($con,$notmsg,$last_id,"Bill Details","" ,"",$apprv_id,"resco/resco_panel/unit_bill_apvllist.php",$created_id);
      }
      else{
        $msgel="Unsuccessfull In Updated...Retry Again";
      }
    }
    ?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">       

    <title>Units Bill Values Update</title>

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
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

    <!-- jQuery -->
    <script src="../../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="../../js/bootstrap.min.js"></script>

    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/dt-1.12.1/datatables.min.css"/>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css"/>
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
    <link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <!-- DATETIMEPICKER CDNs -->
    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

    <!-- Custom CSS -->
    <link href="../../css/startmin.css" rel="stylesheet">
    
    <link rel="shortcut icon" href="../../images/favicon.png" />
    <!--Clock-->
    <script src="../../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->
    <script>
      $(document).ready(function() { 
        startclock ();
      })
    </script>
    <script>
      $(document).ready(function() {
        $('#billdt').select2();
      });
      
    </script>
        <script>
    $(function()
    {
        $('#datepicker1, #datepicker2').datetimepicker({
        format:'YYYY-MM-DD',
        });
    });
    </script>
    <script>
      $(document).ready(function() {
        $('#bnkaccs').DataTable({
          dom: 'lBfrtip',
              scrollY: 400,
              scrollX: true,
              buttons: [
              {extend: 'copy'},
              {extend: 'csv'},
              {extend: 'excel'},
              {extend: 'pdfHtml5',orientation: 'landscape',pageSize: 'A2'},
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
      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
      <?php require_once('../../header.php'); // include Header Portion ?>
      <?php require_once('../../menu.php'); // include Menu Portion ?>
      </nav>

      <div id="page-wrapper">
        <div class="row">
          <div class="col-lg-12">
            <h4 class="page-header mark  alert-success p-3">Units Bill Values Update</h4>
          </div>
          <!-- /.col-lg-12 -->
        </div>
        
        <!-- /.row -->
        <div class="row">
          <!-- Body Starts Here -->  
          <span style="float:right;">
            <!-- <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold; float: right;margin-bottom: 20px;">Back to List</button> -->
            <a href="unt_billist_dtls.php?p_id=<?php echo $p_id; ?>&sub_id=<?php echo $sub_id; ?>&unt_id=<?php echo $unt_id;?>" onClick='javascript:void(0)' class="btn btn-warning" style="font-weight: bold; float: right;margin-bottom: 20px;">Back to List</a>
          </span> 
          <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
          <?php if(isset($msgel)) { echo "<i style=color:#D71313;>".$msgel."</i>"; } ?> 
        </div>
        <div class="row">
          <form method="post" enctype="multipart/form-data" class="forms-sample" name="form">
            <!-- Body Starts Here -->
            <?php
              $get_prevdt_data = mysqli_query($con, "SELECT y.`bill_dat`, x.* FROM `resco_bill_unitvalu` x LEFT JOIN `resco_bill_unitvalu_invice` y ON x.bil_invic_id=y.id WHERE x.bil_invic_id='$id' AND `p_id`='$p_id' AND `sub_id`='$sub_id' AND `grupbmsid`='$unt_id' ORDER BY x.id DESC LIMIT 1");
              $ftch_prevdt_data = mysqli_fetch_object($get_prevdt_data);
              $end_dt = $ftch_prevdt_data->bill_dat;
              //echo $start_dt = $ftch_prevdt_data->prev_dt;
              if($end_dt == $ftch_prevdt_data->prev_dt){
                $start_dt =$ftch_prevdt_data->prev_dt;
              }else{
                $my_dt = new DateTime($ftch_prevdt_data->prev_dt);
                $start_dt = $my_dt->modify('+1 day')->format('Y-m-d');
              }
            ?>
            <div class="col-lg-12">
              <div class="panel panel-default">
                <div class="panel-heading" style="height: 40%;">
                  <div class ="row">
                    <div class="col-lg-12" >
                      <div class="col-lg-3">
                        <label for="project">Project:</label> 
                        <?php 
                          $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$p_id."'");
                          $f_prj_name = mysqli_fetch_object($prj_name);
                          echo $f_prj_name->pname;
                        ?>
                      </div>
                      <div class="col-lg-3">
                        <label for="sub_project">Sub Project:</label> 
                        <?php 
                          $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$sub_id."'");
                          $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                          echo $f_subprj_name->spname;
                        ?>
                      </div>
                      <div class="col-lg-3">
                        <label for="unit_name">UNIT NAME:</label> 
                        <?php 
                          $get_untnm  = mysqli_query($con, "SELECT * FROM `resco_unitbill` WHERE `id`= '$unt_id'");
                          $fetch_untnm = mysqli_fetch_object($get_untnm);
                          echo $fetch_untnm->unitname;
                        ?> 
                      </div>
                      <div class="col-lg-1">
                        <label for="date">Date:</label> 
                      </div>
                      <div class="col-lg-2">
                        <select name="billdt" id="billdt" class="form-control" onchange="get_untbil_valcal();" >
                          <!-- <option value="">--Select Bill Date--</option>  -->
                          <?php
                            // while (strtotime($start_dt) <= strtotime($end_dt)) { // Compare start date is less than end date
                            //   $selected = ( $end_dt==$end_dt ? ' selected' : '' );
                              
                            //  echo '<option value="'.$start_dt.'" '.$selected.'>'.$start_dt.'</option>';
                            //   $start_dt = date ("Y-m-d", strtotime("+1 day", strtotime($start_dt))); // increment date by 1 day
                            // }
                          echo '<option value="'.$end_dt.'">'.$end_dt.'</option>';
                          ?>
                        </select>
                        <input type="hidden" name="prj_id" value="<?php echo $p_id; ?>" id="prj_id">
                        <input type="hidden" name="sub_pid" value="<?php echo $sub_id; ?>" id="sub_pid"> 
                        <input type="hidden" name="grupbms" value="<?php echo $unt_id; ?>" id="grupbms">
                        <input type="hidden" name="unit_name" value="<?php echo $fetch_untnm->unitname; ?>" id="unit_name">
                        <input type="hidden" name="hidden_id" value="<?php echo $id; ?>" id="hidden_id">
                        <input type="hidden" name="get_prevdt" value="<?php echo $ftch_prevdt_data->prev_dt; ?>" id="get_prevdt">
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-lg-12" id="resco_bill_dtls">
              
            </div>
             
            <!-- //Body Ends Here -->
          </form>
        </div>
        <div class="row">
          <?php

          $rsl = 0;

          $resultsr = mysqli_query($con, "SELECT * FROM `resco_bill_unitvalu_apvl` WHERE `untbil_cal_id`='$id' ");

          $numrows = mysqli_num_rows($resultsr);

          if ($numrows > 0) 
          {
            ?>
            <fieldset>
              <legend><h5><b style="color: #5bc0de;">Action History List:</b></h5></legend> 
              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="table-responsive">
                  <table class="table table-striped w-100"border='2'>
                    <tr style="background-color:#bfc1ba;">
                      <td style="width:100px;">SI NO</td>
                      <td>Status</td>
                      <td>Action By</td>
                      <td>Comments</td>
                      <td>Date & Time</td>
                    </tr>
                    <?php
                    while ($rowsr = mysqli_fetch_object($resultsr)) 
                    {
                      $rsl++;
                      ?>
                      <tr>
                        <td style="width:100px;"><?= $rsl; ?></td>
                        <td>
                          <?php
                            if($rowsr->status == 0) 
                            { echo "Bill Raised";} 
                            if($rowsr->status == 1) 
                            { echo "Approved";} 
                            if($rowsr->status == 2) 
                            {echo "1st Stage Approved";} 
                            if($rowsr->status == 3) 
                            {echo "2nd Stage Approved";}
                            if($rowsr->status == 4) 
                            {echo "3rd Stage Approved";}
                            if($rowsr->status == 5) 
                            { echo "4th Stage Approved";}
                            if($rowsr->status == 6) 
                            { echo "Recheck";}
                            if($rowsr->status == 7) 
                            { echo "swf_removeobject(depth)";}
                            if($rowsr->status == 8) 
                            { echo "Updated";}    
                          ?>
                        </td>
                        <td>
                          <?php
                          $emp = $rowsr->approve_by;

                          $resulthe = mysqli_query($con, "SELECT * FROM  `mstr_emp`  WHERE id='$emp'");
                          $fetchhe = mysqli_fetch_object($resulthe);
                          echo $fetchhe->fullname;
                          ?> 
                        </td>
                        <td><?= $rowsr->msg; ?> </td>
                        <td><?= date('d-m-Y H:i:s', strtotime($rowsr->approve_dt)); ?> </td>
                      </tr>
                      <?php 
                    } 
                    ?>
                  </table>
                </div>
              </div>
            </fieldset>
            <?php
          } ?>
        </div>
      <!-- /.row -->
      </div>
      <!-- /#page-wrapper -->
      <?php require_once('../../footer.php'); ?>
    </div>
    <!-- /#wrapper -->

    <!-- Metis Menu Plugin JavaScript -->
    <script src="../../js/metisMenu.min.js"></script>

    <!-- Custom Theme JavaScript -->
    <script src="../../js/startmin.js"></script>
    
    <script>
      function get_untbil_valcal(){
        var p_id = $('#prj_id').val();
        var subp_id = $('#sub_pid').val();
        var grupbms_id = $('#grupbms').val();
        var unt_bill_dt = $('#billdt').val();
        var unit_name = $('#unit_name').val();
        var hidden_id = $('#hidden_id').val();
        var get_prevdt = $('#get_prevdt').val();

        if(unt_bill_dt!=''){
          //alert(unt_bill_dt);
          $.ajax({
            url:'resco_ajax/resco_biling_ajax/get_untbil_valcal_editdtls.php',
            data:{p_id:p_id, subp_id:subp_id, grupbms_id:grupbms_id, unt_bill_dt:unt_bill_dt, unit_name:unit_name, hidden_id:hidden_id, get_prevdt:get_prevdt},
            type:'POST', 
            beforeSend: function() {
              $("#resco_bill_dtls").html('<center><img id="loading-image"src="imageall/loader.gif"/></center>');
            }, 
            success:function(response){
              var sd = $.trim(response);
              $('#resco_bill_dtls').html(sd);
              
            }
          });
        }else{
          $('#resco_bill_dtls').html('');
        }
      }
      $(document).ready(function(){
        get_untbil_valcal();
      });
    </script>
    
  </body>
</html>
