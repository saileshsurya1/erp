<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>CS Pending Approval Details : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">
        <link href="../../css/responsive.css" rel="stylesheet">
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
      //Pagination numbers
      $('#dlrtbl').DataTable({
                dom: 'lBfrtip',
                scrollY: 300,
                scrollX: true,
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
<!--
        <script>
          $(document).ready(function() {
            startclock ();
            $('#proid').DataTable();
          })
        </script>
-->
    </head>
    <body>

        <div id="wrapper">
            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
         <?php require_once('../../header.php'); // include Header Portion ?>
               
         <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h4 class="page-header">CS Pending Approval Details</h4>
            </div>
                    <!-- /.col-lg-12 -->
            <div class="col-lg-12 col-md-12 col-sm-12">
                <form name="form" method="get" onsubmit="return valid_form();">
                  <div class="form-row">
                     <div class="form-group col-xs-12 col-sm-6 col-md-6 col-lg-3">
                        <label for="pid"><b>Project Name</b></label>
                        <select name="project_id" id="project_id"  class="form-control">
                           <option value="">--Select Project--</option>
                           <?php
                            $prj = "SELECT id,pname FROM prj_project WHERE status='1'"; 
                              $prj_r=mysqli_query($con,$prj); 
                              
                              while ($prj_row = mysqli_fetch_object($prj_r))
                                   { 
                               $selected = ( $prj_row->id==$_GET['project_id'] ? ' selected' : '' );
                               echo '<option value="'.$prj_row->id.'"'.$selected.'>'.$prj_row->pname.'</option>';
                                   }
                              ?>
                        </select>
                     </div>
                     <div class="form-group col-xs-12 col-sm-12 col-md-6 col-lg-3">
                        <label for="frm_dt">From Date</label>
                        <div class='input-group date' id='datetimepicker1'>
                           <input type="text" class="form-control" placeholder="From Date" autocomplete="off" value="<?php echo isset($_GET['date1']) ? $_GET['date1'] : '' ?>" name="date1" id="date1">
                           <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                        </div>
                     </div>
                     <div class="form-group col-xs-12 col-sm-12 col-md-6 col-lg-3">
                        <label for="to_dt">To Date</label>
                        <div class='input-group date' id='datetimepicker2'>
                           <input type="text" class="form-control" placeholder="To Date" autocomplete="off" value="<?php echo isset($_GET['date2']) ? $_GET['date2'] : '' ?>" name="date2" id="date2">
                           <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                        </div>
                      </div>
                     <div class="form-group col-xs-12 col-sm-6 col-lg-3 text-right">
                        <div style="margin-top: 23px;">
                          <input type="submit" id="search" name="search" value="SEARCH" class="btn btn-primary btn-xs">
                           <a href="new_pnding_cs_stmnt_rqst.php" type="button" class="btn btn-info"><span class = "glyphicon glyphicon-refresh"><span></a>
                        </div>
                     </div>
                  </div>
                </form>
            </div>
        </div>
         
                <!-- /.row -->
        <div class="row">
                <!-- Body Starts Here -->    
        <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>   
            <div class="col-lg-12">
              <div class="panel panel-default">
                <div class="panel-heading">
                    <a href="new_comparison_statement_rqst.php"  class="btn btn-info btn-xs">All Request</a>
                    <a href="new_cs_initiate_pending_reqst.php" class="btn btn-info btn-xs" >Pending Request</a>   
                    <a href="new_pnding_cs_stmnt_rqst.php" class="btn btn-default btn-md active">Pending Approval</a>
                    <a href="new_all_comparison_statement.php" class="btn btn-info btn-xs">CS Details</a>
                    <a href="new_canceled_cs.php" class="btn btn-info btn-xs">Reopened CS</a>

                    <?php 
                    if(isset($_GET['search'])){
                        if(isset($_GET['project_id'])){
                        $project_id = $_GET['project_id'];
                        }else{
                        $project_id ="";  
                        }
                        if(isset($_GET['date1'])){
                        $date1 = $_GET['date1'];
                        }else{
                        $date1 ="";  
                        }
                        if(isset($_GET['date2'])){
                        $date2 = $_GET['date2'];
                        }else{
                        $date2 ="";  
                        }
                    ?>
                    <span style="float:right;">
                    <form method="post" class="form-inline" action="downld_cs_reprt.php?project_id=<?php echo $project_id;?>&date1=<?php echo $date1;?>&date2=<?php echo $date2;?>&type=3"> 
                        <input type="submit" style="margin-left: 10px;" name="smtdown_treport" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
                    </form>
                    </span>
                    <span style="float:right;">
                    <form method="post" class="form-inline" action="downld_cs_reprt_xlxs.php?project_id=<?php echo $project_id;?>&date1=<?php echo $date1;?>&date2=<?php echo $date2;?>&type=3">
                        <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
                    </form>
                    
                    </span> 
                    <?php }?>
                  
              </div>
          <!-- /.panel-heading -->
          <div class="panel-body">
            <div class="table-responsive">
                <table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">
                    <thead>
                        <tr>
                            <th>Sl. No.</th>
                            <th>CS No</th>
                            <th>CS Date</th>
                            <th>No. Of Quote</th>
                            <th>Project Type</th>
                            <th>Project</th>
                            <th>RFQ No.</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Operations</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php


                    if(isset($_GET['search'])){
                    
                    if(isset($_GET['project_id']) && $_GET['project_id']!=''){
                    $project_id=$_GET['project_id'];
                    $srch_pct_id="x.prjct_id='$project_id'";
                    }else{
                    $srch_pct_id="1=1";   
                    }
                    if(isset($_GET['date1']) && $_GET['date1']!='' && isset($_GET['date2']) && $_GET['date2']!=''){
                    //echo "hii";exit;
                    $date1=$_GET['date1'];
                    $date2=$_GET['date2'];
                    $dtstmt="AND DATE(x.created_on) BETWEEN '$date1' AND '$date2'";
                    }else{
                    $dtstmt="AND 1=1";
                    }
                    

                    $sql="SELECT x.*,y.`pname` FROM `prj_cs_approval` x, `prj_project` y  WHERE x.`prjct_id`=y.`id` AND $srch_pct_id $dtstmt AND x.`status`='1' ORDER BY x.`id` DESC";

                    $ftqry = mysqli_query($con,$sql);
                    }
                    else // For Normal
                    {
                    $sql="SELECT x.*,y.`pname` FROM `prj_cs_approval` x, `prj_project` y  WHERE x.`prjct_id`=y.`id` AND x.`status`='1' ORDER BY x.`id` DESC";

                    $ftqry = mysqli_query($con,$sql); 

                    } 
                    $i = 1;

                   while ($fetch=mysqli_fetch_object($ftqry)) {
                        if(($fetch->canceled_flag != 1 && $fetch->apprval_flag == 1 && ($_SESSION['ERP_SESS_ID'] == 16 || $_SESSION['ERP_SESS_ID']==483) ) || ($fetch->canceled_flag != 1 && $fetch->apprval_flag == 2 && ($_SESSION['ERP_SESS_ID'] == 18 || $_SESSION['ERP_SESS_ID']==74) ) || ($fetch->canceled_flag != 1 && $fetch->apprval_flag == 3 && ($_SESSION['ERP_SESS_ID'] == 202 || $_SESSION['ERP_SESS_ID']==74) ) )    { ?>

                        <tr>
                            <td><?php echo $i; ?></td>
                            <td><?php echo $fetch->id; ?></td>
                            <td><?php  $date = $fetch->created_on;
                            $dt = new DateTime($date);

                            echo $dt->format('Y-m-d');?></td>
                            <td><?php $cntqry = mysqli_query($con,"SELECT COUNT(*) as num from `prj_cs_quotation` where `rfq_no` =".$fetch->rfq_no);

                            $cntftch = mysqli_fetch_object($cntqry);
                            echo $cntftch->num; ?></td>
                            <td><?php $rfqqry = mysqli_query($con,"SELECT * from `prj_rfq` where `rfq_no` =".$fetch->rfq_no);

                            $rfqftch = mysqli_fetch_object($rfqqry);
                            $ptypeqry = mysqli_query($con,"SELECT * from `mstr_rate_rqst_type` where `id` =".$rfqftch->prj_type);

                            $ptypeftch = mysqli_fetch_object($ptypeqry);
                            echo $ptypeftch->prj_type; ?></td>
                            <td><?php echo $fetch->pname; ?></td>
                            <td><?php echo $fetch->rfq_no; ?></td>
                            <td><?php   if($fetch->canceled_flag != '0'){

                            echo 'CANCELED';
                            }
                            else{
                            if($fetch->apprval_flag == '1'){

                            echo 'INITIATED';

                            }
                            else if($fetch->apprval_flag == '2'){
                            echo 'CHECKED';
                            }
                            else if($fetch->apprval_flag == '3'){
                            echo 'PASSED';
                            }
                            else{
                            echo 'APPROVED';
                            } }?></td>
                            <td>
                            <?php if($fetch->canceled_flag != 1){ echo $fetch->apprvl_flag_dt;}else{ echo $fetch->canceled_dt;} ?>
                            </td>
                            <td>
                                <a href="view_pending_cs.php?rfq_no=<?php echo $fetch->rfq_no; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>View</b></a>
                            </td>
                        </tr>
                        <?php $i++;} ?>
                        <?php  } ?>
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

<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='11'> $Error_message </td></tr>";
    }
?>
                                        
        <center> <?php require_once('../../footer.php'); ?> </center>
        </div>
        <!-- /#wrapper -->
<script>
    $(document).ready(function() {
    $('#project_id').select2();
    });
</script>
<script>
   $(function () {
    $('#datetimepicker1,#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});
  });
</script>
       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

    </body>
</html>
