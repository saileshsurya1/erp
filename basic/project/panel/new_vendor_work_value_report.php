<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Vendor Work Value Report : Suryam Group</title>
      <!-- Bootstrap Core CSS -->
      <link href="../../css/bootstrap.min.css" rel="stylesheet">
      <!-- MetisMenu CSS -->
      <link href="../../css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="../../css/timeline.css" rel="stylesheet">
      <!-- Morris Charts CSS -->
      <link href="../../css/morris.css" rel="stylesheet">
      <link href="../../css/responsive.css" rel="stylesheet">

      <!-- Custom Fonts -->
      <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">
      <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
      <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
      <![endif]-->
      <!-- jQuery -->
      <script src="../../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../../js/bootstrap.min.js"></script>
      <link rel="shortcut icon" href="../../images/favicon.png" />
      <!-- Data tables-->
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css"/>
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/dt-1.12.1/datatables.min.css"/>
      <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
      <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
      <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <!--Data Table-->  
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
      <!--End Data Table-->
      <!-- Custom CSS -->
      <link href="../../css/startmin.css" rel="stylesheet">
      <!--Clock-->
      <script src="../../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <script>
         $(document).ready(function() { 
           startclock ();
         })
      </script>
               <script>
  $(document).ready(function () {
    $('#maintain_table1').DataTable({
      dom: 'lBfrtip',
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
      <script>
         $(function () {
          $('#datetimepicker1,#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});
         });
      </script>
      <script>
         $(document).ready(function() {
             $("#vndr").change(function() {
               var vn_id = $(this).val();
               if(vn_id != "") {
                 $.ajax({
                   url:"get_work_value_reprt.php",
                   data:{vndr_id:vn_id},
                   type:'POST',
                   success:function(response) {
                     var resp = $.trim(response);
                     $("#mat_dtls").animate({top: '20px'});
                     $("#mat_dtls").fadeIn(3000);
                     $("#mat_dtls").html(resp);
                   }
                 });
               }
             });
         });
      </script>
      <script>
         $(document).ready(function() {
           $("#to_dt").blur(function() {
             var to_dte = $(this).val();
             var from_dte = $("#frm_dt").val();
             var vnd_id = $("#vndr").val();
         
             if(to_dte != "") {
               $.ajax({
                 url:"get_dt_wrkvalue.php",
                 data:{vndr_id:vnd_id,to_dt:to_dte,from_dt:from_dte},
                 type:'POST',
                 success:function(response) {
                   //alert(response);
                   var resp = $.trim(response);
                   $("#mat_dtls").animate({top: '20px'});
                   $("#mat_dtls").fadeIn(3000);
                   $("#mat_dtls").html(resp);
                 }
               });
             }
           });
         });
      </script>
      <!-- <script>
         $(document).ready(function() {
             $("#vndr").change(function() {
               var ven_id = $(this).val();
               if(ven_id != "") {
                 $.ajax({                                                           
                   url:"vendor_download.php",
                   data:{vnd_id:ven_id},
                   type:'POST',
                   success:function(response) {
                     var td = $.trim(response);
                     $("#download").html(td);
                   }
                 });
               }
             });
         });
      </script> -->
      <script>
         $(document).ready(function() {
           $("#to_dt").blur(function() {
             var to_date = $(this).val();
             var from_date = $("#frm_dt").val();
             var vend_id = $("#vndr").val();
         
             if(to_dte != "" && from_date!="") {
               $.ajax({
                 url:"get_dt_wrkvalue.php",
                 data:{vndr_id:vend_id,to_dt:to_date,from_dt:from_date},
                 type:'POST',
                 success:function(response) {
                   //alert(response);
                   var res = $.trim(response);
                   $("#download").html(res);
                 }
               });
             }
           });
         });
      </script>
   </head>
   <body>
      <div id="wrapper">
         <!-- Navigation -->
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color:#2e5f77;">
            <?php require_once('../../header.php'); // include Header Portion ?>
            <?php require_once('../../menu.php'); // include Menu Portion ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <h4 class="page-header alert-success p-3">Vendor Work Value Report</h4>
                  </div>
                  <div class="col-lg-12 col-md-12 col-sm-12">
                      <div id="download"></div>
                  </div>
               </div>
               <div class="row">
                  <!-- Body Starts Here -->  
                  <span style="float:right; padding-right:10px;">
                  </span>  
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="vndr">Vendor</label>
                           <select name="vndr" id="vndr" class="form-control">
                              <option value="">Select Vendor</option>
                              <?php
                                 $qryvndr = mysqli_query($con,"SELECT * FROM prj_vendor WHERE status = '1' ");
                                 
                                 while ($rvndr = mysqli_fetch_object($qryvndr)) { 
                                   echo "<option value='". $rvndr->id."'>" . $rvndr->vendor_name."</option>";
                                 }
                                 ?>
                           </select>
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="frm_dt">From Date</label>
                           <div class='input-group date' id='datetimepicker1'>
                              <input type="text" class="form-control" placeholder="From Date" autocomplete="off" value="" name="frm_dt" id="frm_dt">
                              <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                           </div>
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="to_dt">To Date</label>
                           <div class='input-group date' id='datetimepicker2'>
                              <input type="text" class="form-control" placeholder="To Date" autocomplete="off" value="" name="to_dt" id="to_dt">
                              <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                           </div>
                        </div>
                     </div>
                  </div> 
               </div>
               <div class="row">
                  <?php 
                   $sql1="SELECT DISTINCT z.*, x.`pname`, x.`id` as prjid, y.`spname`, y.`pid`, y.`id` as spjid, a.`sub_proj_id`,a.`uniqcode`, a.`id`, a.`total`,b.`vendor_name` FROM `prj_vendor` b, `prj_project` x, `prj_subproject` y, `prj_joborder_req` z, `prj_joborder_req_dtls` a WHERE x.`id`=y.`pid` AND y.`id`=a.`sub_proj_id` AND z.`vendor`=b.`id` AND z.`first_stage_approve` = '1' AND z.`second_stage_approve` = '1' AND a.`uniqcode` = z.`uniqval` GROUP BY z.`job_req_no`";
                     $ftqry = mysqli_query($con,$sql1);
                     $ftqry_count=mysqli_num_rows($ftqry); 
                  ?>
                  <div class="col-lg-12 col-md-12 col-sm-12" id="mat_dtls">
                     <div class="panel-body">
         <table id="maintain_table1" class="table table-bordered w-100" >
            <thead>
               <tr>
                  <th>SL. NO.</th>
                  <th>VENDOR NAME</th>
                  <th>JOB NO.</th>
                  <th>PROJECT</th>
                  <th>SUB PROJ</th>
                  <th>JOB VALUE</th>
                  <th>WORK VALUE</th>
                  <th>PENDING VALUE</th>
                  <th>WORK %</th>
                  <th>VIEW</th>
               </tr>
            </thead>
            <tbody>
               <?php
                  $i = 1;
                  while ($fetch= mysqli_fetch_object($ftqry)) {
                  ?>
               <tr>
                  <td><?php echo $i; ?></td>
                  <td><?php echo $fetch->vendor_name; ?></td>
                  <td><?php echo $fetch->jon; ?></td>
                  <td><?php echo $fetch->pname; ?></td>
                  <td><?php echo $fetch->spname; ?></td>
                  <td><?php 
                     $sumqry = mysqli_query($con,"SELECT SUM(`total`) as total FROM `prj_joborder_req_dtls` WHERE `uniqcode` = '$fetch->uniqval' ");
                     $sumfth = mysqli_fetch_object($sumqry);
                     if(isset($sumfth->total)){
                     $sum = $sumfth->total; 
                     }else{
                     $sum = '0';
                     }
                     echo $sum;
                     ?></td>
                  <td>
                     <?php 
                        $workqry = mysqli_query($con,"SELECT SUM(`work_value`) as work FROM `prj_dpr_subwork` WHERE project_name = '$fetch->prjid' AND sub_prj_id = '$fetch->spjid' and jo_no='$fetch->jon'  AND `vendor_name` = '$fetch->vendor'");
                        $workfth = mysqli_fetch_object($workqry);
                        if(isset($workfth->work)){
                        $value = $workfth->work;
                        }else{
                        $value = '0';
                        }
                        echo $value;
                        ?>
                  </td>
                  <td>
                     <?php 
                        $pend = ($sum - $value);
                        echo $pend;
                        ?>
                  </td>
                  <td>
                     <?php 
                        $workper = (($sum - $pend)/$sum)*100;
                        $fre = round($workper,2);
                        echo $fre;
                        ?>
                  </td>
                  <td nowrap style="text-align:center;">
                     <a href="vendor_bms_report.php?id=<?php echo $fetch->jon; ?>" class="btn btn-success btn-xs text-decoration-none"><b>View</b></a> 
                  </td>
               </tr>
               <?php $i++; } ?>
            </tbody>
         </table>
      </div>
                  </div>
               </div>
            </section>
         </div>
         <!-- /#page-wrapper -->
         <?php require_once('../../footer.php'); ?>
      </div>
      <!-- /#wrapper -->
      <script>
         $(document).ready(function() {
         $('#vndr').select2();
         });
      </script>

      <!-- Metis Menu Plugin JavaScript -->
      <script src="../../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../../js/startmin.js"></script>
   </body>
</html>