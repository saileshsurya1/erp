<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title> CMC backwash operator report : Suryam Group</title>

        <!-- Bootstrap Core CSS -->     <link href="../../css/bootstrap.min.css" rel="stylesheet">
        <!-- MetisMenu CSS -->         <link href="../../css/metisMenu.min.css" rel="stylesheet">
        <!-- Timeline CSS -->         <link href="../../css/timeline.css" rel="stylesheet">
        <!-- Custom CSS -->          <link href="../../css/startmin.css" rel="stylesheet">
        <!-- Morris Charts CSS -->  <link href="../../css/morris.css" rel="stylesheet">
        <!-- Custom Fonts -->      <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

          <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
          <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
          <!--[if lt IE 9]>
          <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
          <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
          <![endif]-->
        
        <!-- jQuery -->                      <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->  <script src="../../js/bootstrap.min.js"></script>
        <!-- Clock-->                      <script src="../../js/clock.js" type="text/javascript"></script><!--//Clock-->
        <link rel="shortcut icon" href="../../images/favicon.png" />

        <!-- Data tables-->
            <link rel="stylesheet" type="text/css" href="//cdn.datatables.net/v/dt/dt-1.12.1/datatables.min.css"/>
           <link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
          <link rel="stylesheet" type="text/css" href="//cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css"/>
             <script src="//cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript" charset="utf8"></script>
            <script src="//cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" type="text/css" charset="utf8"></script>
                <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
               <script type="text/javascript" charset="utf8" src="//cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
              <script type="text/javascript" charset="utf8" src="//cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
             <script type="text/javascript" charset="utf8" src="//cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
            <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
           <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
          <script type="text/javascript" charset="utf8" src="//cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


        <!-- DATETIMEPICKER CDNs -->
           <script src="//cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
          <script src="//cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
          <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->

        <script> //startclock
          $(document).ready(function() { 
            startclock (); 
          });
        </script>
        <!-- //DataTable -->
          <script>    
            $(document).ready(function() {
              $('#sename').select2();
            });
          </script>
          <!-- <script>
            $(document).ready(function() {
              $('#datatable').DataTable({
                responsive: true,
                pagingType: "full_numbers", //'First', 'Previous', 'Next' and 'Last' buttons, plus page numbers.
                dom: 'lBfrtip',
                scrollY: 390,
                // scrollX: false,
                buttons: [
                {extend: 'copy'},
                {extend: 'csv'},
                {extend: 'excel'},
                {extend: 'pdfHtml5',orientation: 'portrait',pageSize: 'A0'},
                {extend: 'print',
                  customize: function(win) {
                    $(win.document.body).addClass('white-bg');
                    $(win.document.body).css('font-size', '10px');
                    $(win.document.body).find('table')
                    .addClass('compact')
                    .css('font-size', 'inherit');
                  }
                }]
              }); 
            });
          </script> -->
  <script type="text/javascript">
  $(document).ready(function () {

    // === Activity Log Variables ===
    var module = "Maintenance";
    var sub_module = "Backwash Operator Report(Quaterly)";
    var module_dtls = "maintenance/cmc_panel/backwash_report_quaterly.php";
    var sessionid = "<?php echo $_SESSION['ERP_SESS_ID']; ?>";
    var ip_address = "<?php echo $_SERVER['REMOTE_ADDR']; ?>";

    // === Function to log export activity ===
    function allActivity(action) {
      $.ajax({
        url: '<?php echo SITE_URL; ?>/basic/erp_reports/all_activity/all_activity_ajax.php',
        method: 'POST',
        data: {
          module: module,
          sub_module: sub_module,
          sts_dtls: action,
          module_dtls: module_dtls,
          ip_address: ip_address,
          sessionid: sessionid
        },
        success: function (response) {
          console.log('All Activity Logged:', response);
        },
        error: function (xhr, status, error) {
          console.error('Error in All Activity AJAX request:', error);
        }
      });
    }

    // === Initialize DataTable ===
    $('#datatable').DataTable({
      responsive: true,
      pagingType: "full_numbers", // 'First', 'Previous', 'Next' and 'Last' buttons + page numbers
      dom: 'lBfrtip',
      scrollY: 390,
      buttons: [
        {
          extend: 'copy',
          action: function (e, dt, button, config) {
            allActivity('Copy Data');
            $.fn.dataTable.ext.buttons.copyHtml5.action.call(this, e, dt, button, config);
          }
        },
        {
          extend: 'csv',
          action: function (e, dt, button, config) {
            allActivity('CSV Data');
            $.fn.dataTable.ext.buttons.csvHtml5.action.call(this, e, dt, button, config);
          }
        },
        {
          extend: 'excel',
          action: function (e, dt, button, config) {
            allActivity('Excel Data');
            $.fn.dataTable.ext.buttons.excelHtml5.action.call(this, e, dt, button, config);
          }
        },
        {
          extend: 'pdfHtml5',
          orientation: 'portrait', // your preferred orientation
          pageSize: 'A0', // your preferred page size
          action: function (e, dt, button, config) {
            allActivity('PDF Data');
            $.fn.dataTable.ext.buttons.pdfHtml5.action.call(this, e, dt, button, config);
          }
        },
        {
          extend: 'print',
          customize: function (win) {
            $(win.document.body).addClass('white-bg');
            $(win.document.body).css('font-size', '10px');
            $(win.document.body).find('table')
              .addClass('compact')
              .css('font-size', 'inherit');
          },
          action: function (e, dt, button, config) {
            allActivity('Print Data');
            $.fn.dataTable.ext.buttons.print.action.call(this, e, dt, button, config);
          }
        }
      ]
    });

  });
</script>

    <!-- //getAttribute dynamic export button -->
    <script>     
      function gettype(){
        var attributeValue=  document.getElementById("livetab").getAttribute("href");
        if(attributeValue == "#tab-primary-1"){
          $("#type").val(attributeValue);
          $("#type2").val(attributeValue);
        }            
      }
      function gettype2(){
        var attributeValue=  document.getElementById("closetab").getAttribute("href");
        if(attributeValue == "#tab-primary-99"){
          $("#type").val(attributeValue);
          $("#type2").val(attributeValue);
        }
      }
    </script>
    <script type="text/javascript">
      $(document).ready(function () {
        $('#byear').datetimepicker({
          format:'YYYY',
          widgetPositioning:{
            horizontal: 'auto',
            vertical: 'bottom'
          }
        });
      });
    </script>
    <script type="text/javascript">
      $(document).ready(function(){
        $("#bmonth").change(function(){
          var year = $("#byear").val();
          var week = $("#bmonth").val();
          // console.log(project);
          if(year != '' && week != '')
          {
            $.ajax({
              url:"loadtable_quaterly.php",
              data:{s_d:year,p_id:week},
              type:'POST',
              success:function(data) {
                var sd = $.trim(data);
                $("#vn2").html(sd);
              }
            });
          }
        });
      });
    </script>

    <style>
      .dataTables_scroll
      {
        overflow:auto;
      }
    </style>

  </head>
  <body>
    <div id="wrapper">
      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
         <?php require_once('../../header.php'); // include Header Portion ?>
        <?php require_once('../../menu.php');   // include Menu Portion ?>
      </nav>
      <div id="page-wrapper">
        <div class="row">
          <div class="col-lg-12">
            <h4 class="page-header">Backwash Operator Report(Quaterly)</h4>
          </div>            <!-- /.col-lg-12 -->
        </div>             <!-- /.row -->

        <div class="row">
          <form name='search' method='GET'>
            <div class="col-lg-3">  
              <div class="form-group"> 
                <label for="oname">Operator Name:</label>
                <select name="oname" id="oname" class="form-control" onblur ="getvalue()">
                  <option value="">--Select Operator.--</option>
                  <?php
                    $qry1 = "SELECT x.*, y.fullname, y.id AS yid FROM main_backwash x, mstr_emp y WHERE x.assign_person = y.id AND  x.status= '1' GROUP BY y.id"; 
                    $srch_engg=mysqli_query($con,$qry1);
                    while ($oname = mysqli_fetch_object($srch_engg)) { 
                      $selected = ( $oname->fullname==$_GET['fullname'] ? ' selected' : '' );
                      echo '<option value="'.$oname->yid.'"'.$selected.'>'.$oname->fullname.'</option>';
                    }
                  ?>
                </select>
              </div>
            </div>
            <!-- SEARCH -->
            <div class="col-sm-12 col-lg-1"> 
              <button type="submit" id="srcbtn" class="btn btn-success btn-sm" name="search" style="width:100%; font-family:system-ui; margin-top: 23px; font-weight: bold; font-size:14px;">Search <i class="fa fa-search"></i></button>
            </div>
            <!-- REFRESH -->
            <div class="col-sm-12 col-lg-1">
              <a href="backwash_report_quaterly.php" type="reset" class="btn btn-info btn-sm" style="margin-top: 23px; width:55%; padding: 4px;"><span class = "glyphicon glyphicon-refresh"><span></a>
            </div>
          </form>
        </div>    <!-- /.row -->

        <!-- Body Starts Here --> 
        <div class="row">
          <div class="col-lg-12">
            <div class="panel panel-default">
              <div class="panel-heading" style="height:40px;">
                <span>
                  <button type="button"onClick='javascript:location.href="backwash_report_daily.php"' class="btn btn-success" style="font-weight: bold;">Daily</button>
                  <button type="button"onClick='javascript:location.href="backwash_operator_report_rpt.php"' class="btn btn-success" style="font-weight: bold;">Weekly</button>
                  <button type="button" onClick='javascript:location.href="backwash_report_monthly.php"' class="btn btn-success btn-xs" style="font-weight: bold;">Monthly</button>
                  <button type="button"onClick='javascript:location.href="#"' class="btn btn-default btn-md active" style="font-weight: bold;">Quaterly</button>
                  <button type="button"onClick='javascript:location.href="backwash_report_halfyearly.php"' class="btn btn-success btn-xs" style="font-weight: bold;">HalfYearly</button>
                  <button type="button"onClick='javascript:location.href="backwash_report_yearly.php"' class="btn btn-success btn-xs" style="font-weight: bold;">Yearly</button>
                </span>
              </div>      <!-- /.panel-heading -->
              <div class="panel-body">
                <div class="row"> 
                  <form name='search' method='POST'>  
                    <div class="col-lg-3">  
                      <div class="form-group"> 
                        <label for="byear">Year :</label>
                        <input type="text" name="byear" id="byear" class="form-control" autocomplete="off">
                      </div>
                    </div>
                    <div class="col-lg-3">  
                      <div class="form-group"> 
                        <label for="byear">Month :</label>
                        <select id="bmonth" name="bmonth" class="form-control" autocomplete="off">
                          <option value="">--SELECT--</option>
                          <option value="1">Jan-Mar</option>
                          <option value="2">April-June</option>
                          <option value="3">July-Sept</option>
                          <option value="4">Oct-Dec</option>
                        </select>
                      </div>
                    </div>
                  </form>
                </div>
                        <!--<<<<--- Filter ->>>>-->
                  <?php                 
                    if(isset($_GET['search'])){     // When Search Action Performed
                      $year = $_POST['byear'];
                      $month = $_POST['bmonth'];
                      if($month == '1'){
                        $select = $year."-01";
                        $last = $year."-03";
                      }else if($month =='2'){
                        $select = $year."-04";
                        $last = $year."-06";
                      }else if($month =='3'){
                        $select = $year."-07";
                        $last = $year."-09";
                      }else if($month =='4'){
                        $select = $year."-10";
                        $last = $year."-12";
                      }
                    
                      $startdate =  date('Y-m-01', strtotime($select));
                      $enddate =  date('Y-m-t', strtotime($last));
                    ?>     
                    <?php } ?>
                    <?php
                    if(isset($_GET['oname']) && $_GET['oname'] !=""){    //!-- <<<<--- CONDITION --->>>> 
                      $oname=$_GET['oname'];
                      $onameS = "x.assign_person = '$oname'"; 
                    }else{$onameS = '1=1';}
                    
                    $sql= "SELECT x.* FROM main_backwash x,mstr_emp y WHERE x.status = 1 AND x.mode = 'Quaterly'  AND x.assign_person = y.id AND $onameS  GROUP BY `assign_person` ORDER BY id";
                    
                    $query= mysqli_query($con, $sql);
                  ?>

                <div class="table-responsive" id="vn2">
                  <table class="table table-striped" id="datatable">
                    <thead> 
                      <tr> 
                        <th>Slno</th>
                        <th>Operator</th>
                        <th>Assign Sites</th>
                        <th>Total Units</th>
                        <th>Comp  Units</th>
                        <th>Pending Units</th>
                        <th>Operations</th>
                      </tr> 
                    </thead> 

                    <tbody>
                      <?php
                        // if(isset($_POST['submitdt']))
                        // {
                        //   $year = $_POST['byear'];
                        //   $month = $_POST['bmonth'];
                        //   if($month == '1'){
                        //     $select = $year."-01";
                        //     $last = $year."-03";
                        //   }else if($month =='2'){
                        //     $select = $year."-04";
                        //     $last = $year."-06";
                        //   }else if($month =='3'){
                        //     $select = $year."-07";
                        //     $last = $year."-09";
                        //   }else if($month =='4'){
                        //     $select = $year."-10";
                        //     $last = $year."-12";
                        //   }
                        
                        //   $startdate =  date('Y-m-01', strtotime($select));
                        //   $enddate =  date('Y-m-t', strtotime($last));

                        //   $result = mysqli_query($con,"SELECT * FROM `main_backwash` WHERE `status`= '1' AND `mode` = 'Quaterly' AND `prj_status`='1' GROUP BY `assign_person` ORDER BY id"); 
                        // }else if(isset($_GET['spname'])){ // For Search
                        //   $spname = mysqli_real_escape_string($con,$_GET['spname']);
                        //   $result = mysqli_query($con,"SELECT x.* FROM main_backwash x,mstr_emp y WHERE x.status = 1 AND x.mode = 'Quaterly'  AND x.assign_person = y.id AND y.fullname LIKE '%$spname%'  GROUP BY `assign_person` ORDER BY id "); 
                        // }else{ // For Normal
                        //   $result = mysqli_query($con,"SELECT * FROM `main_backwash` WHERE `status`= '1' AND `mode` = 'Quaterly' AND `prj_status`='1' GROUP BY `assign_person` ORDER BY id limit $start,$limit"); 
                        // }

                        $total_results = mysqli_num_rows($query);
                        if($total_results == 0) // Set For Record Not Found 
                        {
                            $Error_message="NO RECORDS FOUND.";
                        }
     
                        $i=1; 
                          while($fetch=mysqli_fetch_object($query))
                          {
                        ?>
                              
                        <tr>
                          <td><?php echo$i; ?></td>
                          <td>
                            <?php
                              $person_id = mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE `id`='$fetch->assign_person' AND `status`='1' ");
                              if(mysqli_num_rows($person_id)>0){
                                $person_name = mysqli_fetch_object($person_id);
                                echo $person_name->fullname;
                              }
                            ?>
                          </td>

                            <?php
                              $mode = mysqli_query($con,"SELECT main_time FROM `prj_valuation` WHERE `project_id`='$fetch->project_id' AND `subprj_id` = '$fetch->subp_id'");
                              if(mysqli_num_rows($mode)>0) {
                                $fetch_mode = mysqli_fetch_object($mode);
                                  if($fetch_mode->main_time != '') {
                                  $duration = $fetch_mode->main_time;
                                } else{
                                  $duration = 0;
                                }
                              }else{
                                $mode_alt = mysqli_query($con,"SELECT cmc_per FROM main_valuation_add WHERE `project_id`='$fetch->project_id' AND `subproject_id` = '$fetch->subp_id' AND status = '1'");
                                if(mysqli_num_rows($mode_alt)>0){
                                  $fetch_mode = mysqli_fetch_object($mode_alt);
                                  if($fetch_mode->cmc_per != '') {
                                    $duration = $fetch_mode->cmc_per;
                                  }
                                } else{
                                  $duration = '0';
                                }
                              }
                              $last = mysqli_query($con,"SELECT y.date FROM main_prj x,main_prj_details y WHERE x.id = y.p_id AND x.project = '$fetch->project_id' AND x.sub_project = '$fetch->subp_id' AND y.habitat = '$fetch->habitat' AND x.status = '1'ORDER BY y.id DESC LIMIT 1");

                              if(mysqli_num_rows($last) > 0) {      
                                $fetch_last = mysqli_fetch_object($last);
                                $last_date = $fetch_last->date ;
                                $last_dt = $fetch_last->date;
                              }else{
                                $last_1 = mysqli_query($con,"SELECT start_date FROM `main_prj_add` WHERE `project_id` ='$fetch->project_id' AND `subprj_id`='$fetch->subp_id' AND `habitatname`='$fetch->habitat'");
                                if(mysqli_num_rows($last_1)>0){
                                  $fetch_last = mysqli_fetch_object($last_1);
                                  $last_date = $fetch_last->start_date ;
                                  $last_dt = $fetch_last->start_date;
                                }else{
                                  $last_dt = 0;
                                  $last_date = '0000-00-00';
                                }
                              }
                              if($last_date != '0000-00-00'){
                                //new DateTime($last_date)
                                $date = new DateTime($last_date);
                                $date->modify('+'.$duration.'Year');
                                $last_dur = $date->format('Y-m-d');
                                $date = date('Y-m-d');
                                if($date >= $last_dur){
                                  $query_update = mysqli_query($con,"UPDATE  main_backwash SET `prj_status` = '0' WHERE `assign_person`='$fetch->assign_person' AND `project_id`='$fetch->project_id' AND `subp_id` = '$fetch->subp_id' AND `habitat` ='$fetch->habitat' AND `status` = '1'");
                                }else{
                                  $query_update = mysqli_query($con,"UPDATE  main_backwash SET `prj_status` = '1' WHERE `assign_person`='$fetch->assign_person' AND `project_id`='$fetch->project_id' AND `subp_id` = '$fetch->subp_id' AND `habitat` ='$fetch->habitat' AND `status` = '1'");
                                }
                              } else  {
                                $query_update = mysqli_query($con,"UPDATE  main_backwash SET `prj_status` = '0' WHERE `assign_person`='$fetch->assign_person' AND `project_id`='$fetch->project_id' AND `subp_id` = '$fetch->subp_id' AND `habitat` ='$fetch->habitat' AND `status` = '1'");
                              }
                            ?>
                                                      
                          <td>
                            <?php
                              $assign_site = mysqli_query($con,"SELECT COUNT(*) as `num` FROM main_backwash  WHERE `assign_person`='$fetch->assign_person'AND prj_status = '1' AND `status`='1'");
                              $fetch_total = mysqli_fetch_object($assign_site);
                              echo $total = $fetch_total->num;
                            ?>
                          </td>
                          <td>

                            <?php
                              $arr = array();
                              $all_unit = mysqli_query($con,"SELECT * FROM `main_backwash` WHERE `status`= '1'AND `assign_person` = '$fetch->assign_person' AND `mode` = 'Quaterly'AND prj_status = '1' AND `status`='1'");
                                while($fetch_unit_total = mysqli_fetch_object($all_unit)){
                              $unit_val = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,z.*,z.id as zid,z.qty as zqty FROM prj_order x,prj_order_details y,prj_order_add z WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '$fetch_unit_total->project_id' AND y.sp_name = '$fetch_unit_total->subp_id' AND z.habitatname = '$fetch_unit_total->habitat'");
                              
                              $unit_total = mysqli_fetch_object($unit_val);
                              if(mysqli_num_rows($unit_val)>0){
                                $arr[]=$unit_total->zqty;
                              }else{
                                $unit_val1 = mysqli_query($con,"SELECT * FROM `main_prj_add` WHERE `project_id` ='$fetch_unit_total->project_id' AND `subprj_id`='$fetch_unit_total->subp_id' AND `habitatname`='$fetch_unit_total->habitat'");
                                if(mysqli_num_rows($unit_val1)>0){
                                  $unit_total1 = mysqli_fetch_object($unit_val1);
                                  $arr[] = $unit_total1->qty;
                                }
                              }
                            }  
                            echo $qty_total = array_sum($arr);
                            //unset($arr); 
                          ?>
                        </td>
                        <td>
                          <?php
                            $arr_comp = array(); 
                            $comp_total = mysqli_query($con,"SELECT * FROM `main_backwash` WHERE `status`= '1'AND `assign_person` = '$fetch->assign_person' AND `mode` = 'Quaterly'AND prj_status = '1' AND `status`='1'");
                            while($fetch_unit = mysqli_fetch_object($comp_total))
                            {
                              $comp_unit = mysqli_query($con,"SELECT SUM(`comp_unit`) AS complete_unit FROM  main_backwash_update WHERE `unique_id` ='$fetch_unit->unique_id'   AND status='1' GROUP BY `scedule_date`");
                              if(mysqli_num_rows($comp_unit)>0)
                              {
                                $fetch_comp = mysqli_fetch_object($comp_unit);
                                $arr_comp[]= $fetch_comp->complete_unit;
                              }
                            }
                            echo $qty_comp = array_sum($arr_comp);
                          ?>
                        </td>
                        <td><?php echo $qty_total-$qty_comp ;?></td>
                        <td><a href="operator_report_details.php?p_id=<?php echo $fetch->project_id; ?>&sub_id=<?php echo $fetch->subp_id;?>&habitat=<?php echo $fetch->habitat; ?>&updator=<?php echo $fetch->assign_person;?>&mode=<?php echo $fetch->mode;?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>Details</b></a></td>
                      </tr>
                      <?php $i++;unset($arr_comp); unset($arr); } ?>
                      <?php // Error Message For Record Not Found.
                        if(isset($Error_message)){
                          echo "<tr align='center'><td colspan='11'> $Error_message </td></tr>";
                        }
                      ?>
                    </tbody>
                  </table>
                </div>         <!-- //.table-responsive -->
              </div>           <!--//.panel-body -->
            </div>            <!--//.panel -->
          </div>            <!-- //.Body Ends Here -->      
        </div>             <!-- //.row -->
      </div>              <!-- //.page-wrapper -->
      <?php require_once('../../footer.php'); ?>
    </div>              <!-- //.wrapper -->
    <!-- Metis Menu Plugin JavaScript -->    <script src="../../js/metisMenu.min.js"></script>
    <!-- Custom Theme JavaScript -->        <script src="../../js/startmin.js"></script>
  </body>
</html>
