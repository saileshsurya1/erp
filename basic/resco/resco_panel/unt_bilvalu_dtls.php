<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php error_reporting(E_ERROR | E_PARSE);?>
<?php include_once('../../workflownotif.php');  // Workflow Notification ?>
<!-- 
   ::Page Nomenclature::
  
  # Module Name: RESCO Module <Module name for which is it used>
  # Page Name: unt_bilvalu_dtls.php <self page name>
  # About Page: Show UNIT BILL list 
           
  # Creation By: PUJA VERMA  <who created the page>
  # Creation Date: 2023-01-18 <page creation date>
  # Linked Page(s): NA
   
   -->
    <?php 
        $p_id = $_GET['p_id'];
        $sub_id = $_GET['sub_id'];
        $unt_id = $_GET['unt_id'];
    ?>
    <?php 
    //print_r($_POST); exit();
    if(isset($_POST['untbil_sbmt']))
    {
        //echo "<pre>";print_r($_POST);exit();
        $qu = mysqli_query($con,"SELECT `id` FROM `resco_bill_unitvalu_invice` ORDER BY id DESC LIMIT 1");
        $fetch_ser = mysqli_fetch_object($qu);
        //echo $fetch_ser->id;
        if($fetch_ser->id != '')
        {
          $ser_id = $fetch_ser->id + 1;
        }else{
          $ser_id = 1;
        }
        /*$invicno = mysqli_real_escape_string($con, $_POST['bil_invicno']);
        $bil_invicno = $invicno .'000'. $ser_id;  //bil invioce no.*/
        if (date('m') > 3) { $fncl_year = date('Y')."-".(date('y') +1); } else { $fncl_year = (date('Y')-1)."-".date('y'); }

        $invicno = mysqli_real_escape_string($con, $_POST['bil_invicno']);
        $bil_invicno = $invicno . '/' . $fncl_year . '/00'. $ser_id;  //bil invioce no.

        $invice_dt = date('Y-m-d');
        $prj_id = mysqli_real_escape_string($con, $_POST['prj_id']);
        $sub_pid = mysqli_real_escape_string($con, $_POST['sub_pid']);
        $grupbms = mysqli_real_escape_string($con, $_POST['grupbms']);
        $totl_prevrd = mysqli_real_escape_string($con, $_POST['totl_prevrd']);
        $totl_presnt_rd = mysqli_real_escape_string($con, $_POST['totl_presnt_rd']);
        $totl_genratn = mysqli_real_escape_string($con, $_POST['totl_genratn']);
        $bill_dat = mysqli_real_escape_string($con, $_POST['billdt']); 

        $prev_dat = mysqli_real_escape_string($con, $_POST['last_prevt_date']);

        $total_value_amnt = mysqli_real_escape_string($con, $_POST['total_value_amnt']); // get total value
        $reason_msg = mysqli_real_escape_string($con, $_POST['reason_msg']); // get msg add 

        $unit_name = mysqli_real_escape_string($con, $_POST['unit_name']); //get unit name 
        
        date_default_timezone_set("Asia/Kolkata");
        $c_date_time = date("Y-m-d H:i:s");

        // $newdate = new DateTime();
        // $bill_dat = $newdate->modify("-1 days")->format('Y-m-d');
        
        $created_by = $_SESSION['ERP_SESS_ID'];

        $insert = mysqli_query($con, "INSERT INTO `resco_bill_unitvalu_invice`(`p_id`, `sub_id`, `grupbmsid`,`total_value_amnt`,`bill_dat`,`prev_dat`, `totl_presnt_rd_fst`, `totl_genratn_fst`, `totl_prevrd_fst`, `bil_invicnumbr`, `invice_dat`, `created_by`) VALUES ('$prj_id', '$sub_pid', '$grupbms','$total_value_amnt','$bill_dat','$prev_dat','$totl_presnt_rd', '$totl_genratn','$totl_prevrd', '$bil_invicno', '$invice_dt','$created_by')");
        $last_id = mysqli_insert_id($con);

        $total = count($_POST['bill_dt']);
        for($i = 0; $i < $total; $i++)
        {
          $indibisulbms_id = mysqli_real_escape_string($con,$_POST['indibisulbms_id'][$i]);
          $bill_dt = mysqli_real_escape_string($con, $_POST['bill_dt'][$i]);
          $prev_dt = mysqli_real_escape_string($con, $_POST['prev_dt'][$i]);
          $prev_read = mysqli_real_escape_string($con, $_POST['prev_read'][$i]);
          $pr_reading = mysqli_real_escape_string($con, $_POST['pr_reading'][$i]);
          $genration = mysqli_real_escape_string($con,$_POST['genration'][$i]);
          $trackso_ctual_rd = mysqli_real_escape_string($con,$_POST['trackso_ctual_rd'][$i]);
          $plant_capcity = mysqli_real_escape_string($con,$_POST['plant_capcity'][$i]);

          $data_insert = mysqli_query($con, "INSERT INTO `resco_bill_unitvalu`(`bil_invic_id`,`prj_id`, `sub_pid`, `grupbms`, `indibisulbms_id`, `bill_dt`, `prev_dt`, `prev_read`, `pr_reading`, `genration`, `totl_prevrd`, `totl_presnt_rd`, `totl_genratn`, `trackso_ctual_rd`, `bil_invicno`, `invice_dt`, `plant_capcity`,`created_by`) VALUES ('$last_id','$prj_id', '$sub_pid', '$grupbms', '$indibisulbms_id', '$bill_dt', '$prev_dt', '$prev_read', '$pr_reading', '$genration', '$totl_prevrd', '$totl_presnt_rd', '$totl_genratn', '$trackso_ctual_rd', '$bil_invicno', '$invice_dt', '$plant_capcity', '$created_by')");
        }
        $total_calcultn = count($_POST['caculatn_nm']); 

        for ($k=0; $k < $total_calcultn; $k++) 
        { 
          $caculatn_nm = $_POST['caculatn_nm'][$k];
          $details_nm = $_POST['details_nm'][$k]; 
          $fild_cod = $_POST['fild_cod'][$k]; 
          $rate_nm = $_POST['rate_nm'][$k];
          $totl_data_calcultn = $_POST['totl_data_calcultn'][$k];
          //$previus_date = $_POST['prev_dt'][$k]; 

          $data_insert1 = mysqli_query($con, "INSERT INTO `resco_bill_unitvalu_calcutn`(`bil_invic_id_one`,`project_id`, `sub_prjid`, `grupbms_id`, `bill_date`, `previus_date`, `totl_gen`, `totl_presntrd`, `totl_prevread`, `fild_cod`, `details_nm`, `rate_nm`, `caculatn_nm`,`totl_data_calcultn`, `apval_status`) VALUES ('$last_id','$prj_id', '$sub_pid', '$grupbms','$bill_dt', '$prev_dt', '$totl_genratn', '$totl_presnt_rd', '$totl_prevrd', '$fild_cod', '$details_nm', '$rate_nm', '$caculatn_nm', '$totl_data_calcultn', '0')");
        }
        $insert_updated_qry = mysqli_query($con, "INSERT INTO `resco_bill_unitvalu_apvl`(`untbil_cal_id`, `status`, `approve_by`, `msg`, `approve_dt`) VALUES ('$last_id', '0', '$created_by', '$reason_msg', '$c_date_time')");

        if($data_insert && $data_insert1){
          $msg="Added Is Successfully";

          //*************notification Add time************//
          $apprv_id ="489";  //489 - deepika biswal
          $status_type = "Added";
          $created_id = $_SESSION['ERP_SESS_ID'];
          $last_id = $last_id ;
          $notmsg = "New Bill- " . $bill_dat . " " . $status_type . " By " .$_SESSION['ERP_SESS_FULLNAME']. " For Unit Name " .$unit_name;
          sendWfnotification($con,$notmsg,$last_id,"Bill Details","" ,"",$apprv_id,"resco/resco_panel/unit_bill_apvllist.php",$created_id);

          ?>
          <script>
            alert("Bill Submitted Successfully.");
            window.location.replace("unt_billist_dtls.php?p_id=<?=$p_id?>&sub_id=<?=$sub_id?>&unt_id=<?=$unt_id?>");
          </script>'
          <?php
          exit();
        }
        else{
          $msgel="Unsuccessfull In Added...Retry Again";
        }
    
    }
    ?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">       

    <title>Units Bill Values Details</title>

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
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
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
      $('.billdt1').select2();
      });
      
    </script>
    <script>
      $(function(){
        var d = new Date();
        var yesterday = d.setDate(d.getDate() - 1);
        $('.billdt2').datetimepicker({
        format:'YYYY-MM-DD',
        maxDate: yesterday,
        });
      });
    </script>
    <script>
      $(function() { 
        var date = new Date($(".billdt4").val());
        $(".billdt3").datetimepicker({ 
          minDate: date, 
          maxDate: new Date($(".billdt5").val()), 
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
            <h4 class="page-header mark  alert-success p-3">Units Bill Values Details</h4>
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
                      
                      <?php
                      //$get_dt = mysqli_query($con, "SELECT * FROM `resco_bill_unitvalu_invice` ORDER BY id DESC LIMIT 1");
                      $newdt = new DateTime();
                      $end_date = $newdt->modify("-1 days")->format('Y-m-d');

                      $get_dt = mysqli_query($con, "SELECT * FROM `resco_bill_unitvalu_invice` WHERE p_id='$p_id' AND sub_id='$sub_id' AND grupbmsid='$unt_id' AND apval_status!='7' ORDER BY id DESC LIMIT 1");
                      if(mysqli_num_rows($get_dt) > 0)
                      {
                        $ftch_dt = mysqli_fetch_object($get_dt);

                        if($ftch_dt->bill_dat !=''){
                          $my_dt = new DateTime($ftch_dt->bill_dat);
                          $start_dt = $my_dt->modify('+1 day')->format('Y-m-d');
                          
                        }
                        else{
                          $newdt1 = new DateTime();
                          $start_dt = $newdt1->modify("-1 days")->format('Y-m-d');
                        }
                        ?>
                        <div class="col-lg-2">
                          <input type="hidden" name="billdt4" id="billdt4" class="form-control billdt4" autocomplete="off" value="<?php echo $start_dt;?>">
                          <input type="hidden" name="billdt6" id="billdt6" class="form-control billdt5" autocomplete="off" value="<?php echo $end_date;?>">
                          <input type="hidden" name="last_Billdt" id="last_Billdt" class="form-control" autocomplete="off" value="<?php echo $ftch_dt->bill_dat;?>">
                          <!-- <select name="billdt" id="billdt" class="form-control billdt1" onchange="get_untbil_valcal();">
                            <option value="">--Select Bill Date--</option>  -->
                            <?php
                            /*if((strtotime($start_dt) <= strtotime($end_date))){
                              while (strtotime($start_dt) <= strtotime($end_date)) { // Compare start date is less than end date
                                if($start_dt == $end_date){
                                  $selected ="selected";
                                }
                                echo '<option value="'.$start_dt.'" '.$selected.'>'.$start_dt.'</option>';
                                $start_dt = date ("Y-m-d", strtotime("+1 day", strtotime($start_dt))); // increment date by 1 day
                              }
                            }else{

                              echo '<option value=""> Today Bill Raised </option>';
                            
                            }*/
                            ?>
                          <!-- </select> -->
                          <?php
                          if((strtotime($start_dt) <= strtotime($end_date))){
                          ?>
                            <input type="text" name="billdt" id="billdt" class="form-control billdt3" autocomplete="off" onblur="get_untbil_valcal();" value="<?php echo $end_date;?>">
                          <?php
                          }
                          else{
                            ?>
                            <input type="text" name="billdt" id="billdt" class="form-control" autocomplete="off" onblur="get_untbil_valcal();" value="<?php echo $end_date;?>" readonly>
                            <?php
                          }
                          ?>
                        </div>
                        <?php
                      }
                      else{
                        ?>
                        <div class="col-lg-2">
                          <input type="text" name="billdt" id="billdt" class="form-control billdt2" autocomplete="off" onblur="get_untbil_valcal();" value="<?php echo $end_date;?>">
                        </div>
                        <?php
                      }
                      ?>
                      <input type="hidden" name="prj_id" value="<?php echo $p_id; ?>" id="prj_id">
                      <input type="hidden" name="sub_pid" value="<?php echo $sub_id; ?>" id="sub_pid"> 
                      <input type="hidden" name="grupbms" value="<?php echo $unt_id; ?>" id="grupbms">
                      <input type="hidden" name="unit_name" value="<?php echo $fetch_untnm->unitname; ?>" id="unit_name">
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
      $(document).ready(function(){
        get_untbil_valcal();
      });
      function get_untbil_valcal(){
        var p_id = $('#prj_id').val();
        var subp_id = $('#sub_pid').val();
        var grupbms_id = $('#grupbms').val();
        var unt_bill_dt = $('#billdt').val();
        var unit_name = $('#unit_name').val();
        var last_Billdt = $('#last_Billdt').val();
        if(unt_bill_dt!=''){
          //alert(last_Billdt);
          $.ajax({
            url:'resco_ajax/resco_biling_ajax/get_untbil_valcal_dtls.php',
            data:{p_id:p_id, subp_id:subp_id, grupbms_id:grupbms_id, unt_bill_dt:unt_bill_dt, unit_name:unit_name,last_Billdt:last_Billdt},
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
      
    </script>
    
  </body>
</html>
