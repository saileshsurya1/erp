<?php
require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>



<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>CMC Maintenance : Suryam Group</title>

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
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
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
<!-- <script>
  $(document).ready(function () {
    $('#maintain_table').DataTable({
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
</script> -->

<script type="text/javascript">
  $(document).ready(function () {

    var module = "Maintenance";
    var sub_module = "Backwash Report";
    var module_dtls = "maintenance/cmc_panel/backwashreport.php";
    var sessionid = "<?php echo $_SESSION['ERP_SESS_ID']; ?>";
    var ip_address = "<?php echo $_SERVER['REMOTE_ADDR']; ?>";

    // Function to log user activity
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
        success: function(response) {
          console.log('All Activity:', response);
        },
        error: function(xhr, status, error) {
          console.error('Error in All Activity AJAX request:', error);
        }
      });
    }

    // Initialize DataTable
    $('#maintain_table').DataTable({
      dom: 'lBfrtip',
      buttons: [
        {
          extend: 'copy',
          action: function(e, dt, button, config) {
            allActivity('Copy Data');
            $.fn.dataTable.ext.buttons.copyHtml5.action.call(this, e, dt, button, config);
          }
        },
        {
          extend: 'csv',
          action: function(e, dt, button, config) {
            allActivity('CSV Data');
            $.fn.dataTable.ext.buttons.csvHtml5.action.call(this, e, dt, button, config);
          }
        },
        {
          extend: 'excel',
          action: function(e, dt, button, config) {
            allActivity('Excel Data');
            $.fn.dataTable.ext.buttons.excelHtml5.action.call(this, e, dt, button, config);
          }
        },
        {
          extend: 'pdfHtml5',
          orientation: 'landscape',
          pageSize: 'LEGAL',
          action: function(e, dt, button, config) {
            allActivity('PDF Data');
            $.fn.dataTable.ext.buttons.pdfHtml5.action.call(this, e, dt, button, config);
          }
        },
        {
          extend: 'print',
          customize: function(win) {
            $(win.document.body).addClass('white-bg');
            $(win.document.body).css('font-size', '10px');
            $(win.document.body).find('table')
              .addClass('compact')
              .css('font-size', 'inherit');
          },
          action: function(e, dt, button, config) {
            allActivity('Print Data');
            $.fn.dataTable.ext.buttons.print.action.call(this, e, dt, button, config);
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
                        <h4 class="page-header">Backwash Report</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
               
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
                  <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" id="maintain_table">
                                        <thead> 
                                            <tr> 
                                                <th>SlNO</th>
                                                <th>Project</th>
                                                <th>Sub-Project</th>
                                                <th>Unit Total</th>
                                                <th>Unit Assigned</th>
                                                <th>Operations</th>
                                            </tr> 
                                        </thead> 
                                        <tbody>

<?php
              
                    
                $result = mysqli_query($con,"SELECT * FROM `main_backwash` WHERE `status`='1' GROUP BY `project_id` ORDER BY `id`"); 
                    
       
     
$i=1; 
    while($fetch=mysqli_fetch_object($result))
        {
?>
                                   
                                                <tr>  
                        <td><?php echo $i; ?></td> 
                        <td>
                            <?php 
                            $prj_name = mysqli_query($con,"SELECT pname FROM `prj_project` WHERE id = '".$fetch->project_id."' AND status='1'");
                             $f_prj_name = mysqli_fetch_object($prj_name);
                             echo $f_prj_name->pname;
                             ?>
                                
                            </td>
                       <td>
                            <?php 
                            $sub_prj_name = mysqli_query($con,"SELECT spname FROM `prj_subproject` WHERE id = '".$fetch->subp_id."' AND status='1'");
                             $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                             echo $f_subprj_name->spname;
                             ?>
                                
                            </td>
                            <td>
                                <?php 
                        $unit = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,z.*,z.id as zid  FROM prj_order x,prj_order_details y,prj_order_add z WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '".$fetch->project_id."' AND y.sp_name = '".$fetch->subp_id."' ");
                        if(mysqli_num_rows($unit) > 0)
                        {
                         $last_no = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,z.*,z.id as zid ,sum(z.qty) as zqty FROM prj_order x,prj_order_details y,prj_order_add z WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '".$fetch->project_id."' AND y.sp_name = '".$fetch->subp_id."' ");
                         
                         $fetch_u = mysqli_fetch_object($last_no);
                         echo $fetch_u->zqty;
                         $unit = $fetch_u->zqty;
                     }
                     else {
                        $qty = mysqli_query($con,"SELECT *,id as zid,SUM(raise_unit) as untall FROM `main_prj_add` WHERE `project_id` = '$fetch->project_id' AND `subprj_id` = '$fetch->subp_id'");
                       if(mysqli_num_rows($qty) > 0)
                       {
                                     
                             $fetch_u = mysqli_fetch_object($qty);
                             echo $fetch_u->untall;
                             $unit = $fetch_u->qty;
                      }
                      else{
                        $unit = 0;
                      }
                         }
                         ?>
                            </td>
                            <td>
                              <?php
                              $backwash_data = mysqli_query($con,"SELECT * FROM `main_backwash` WHERE `status`='1' AND `project_id`='$fetch->project_id' AND `subp_id`='$fetch->subp_id'");
                             
                              $qty_ass = array();
                              while($data = mysqli_fetch_object($backwash_data))
                              {
                              $assign_qty = mysqli_query($con,"SELECT a.*,b.*,c.* FROM prj_order a,prj_order_details b,prj_order_add c WHERE a.unique_id = b.unique_id AND a.unique_id = c.unique_id  AND a.project_name = '$data->project_id'AND b.sp_name = '$data->subp_id' AND c.habitatname = '$data->habitat'  AND a.status='1' AND b.status = '1'AND c.status='1' ORDER BY a.id ASC");
                             if(mysqli_num_rows($assign_qty)>0)
                             {
                              $fetch_assign = mysqli_fetch_object($assign_qty);
                              $qty_ass[] =  $fetch_assign->qty;
                            }
                            else{
                               $qty_ass[] = $fetch_u->qty;
                            }
                            }
                            echo array_sum($qty_ass);
                              ?>
                            </td>
                       
                        <td><a href="backwashreportdata.php?p_id=<?php echo $fetch->project_id; ?>&sub_id=<?php echo $fetch->subp_id;?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>VIEW</b></a></td>
                    </tr>
                    <?php $i++; }unset($qty_ass); ?>
                            </tbody>
                                    </table>

                                </div>
                                <!-- /.table-responsive -->
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>                          
                 <!-- //Body Ends Here -->      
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

    </body>
</html>
