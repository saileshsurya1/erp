<?php require_once('../../auth.php'); ?>
 <!-- ../authadmin.php Set This Page For Only Admin Accessible --> 
<?php require_once('../../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Procurement Request Status: Suryam Group</title>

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
                <h4 class="page-header">Bill Of Material</h4>
            </div>
                    <!-- /.col-lg-12 -->
            <div class="col-lg-12 col-md-12 col-sm-12">
                <form name="form" method="get" onsubmit="return valid_form();">
                  <div class="form-row">
                     <div class="form-group col-xs-12 col-sm-6 col-lg-3">
                        <label for="pid"><b>Project Name</b></label>
                        <select name="project_id" id="project_id"  class="form-control">
                           <option value="">--Select Project--</option>
                           <?php
                            $prj = "SELECT id,pname FROM prj_project"; 
                              $prj_r=mysqli_query($con,$prj); 
                              
                              while ($prj_row = mysqli_fetch_object($prj_r))
                                   { 
                               $selected = ( $prj_row->id==$_GET['project_id'] ? ' selected' : '' );
                               echo '<option value="'.$prj_row->id.'"'.$selected.'>'.$prj_row->pname.'</option>';
                                   }
                              ?>
                        </select>
                     </div>
                     <div class="form-group col-xs-12 col-sm-6 col-lg-3">
                        <label for="pid"><b>Sub Project</b></label>
                        <select name="sub_prj" id="sub_prj" class="form-control">
                           <option value="">--Select Sub Project--</option>
                           <?php
                              $pq = "SELECT id,spname FROM prj_subproject"; 
                              $pfq=mysqli_query($con,$pq); 
                              
                              while ($pgq = mysqli_fetch_object($pfq))
                                   { 
                               $selected = ( $pgq->id==$_GET['sub_prj'] ? ' selected' : '' );
                               echo '<option value="'.$pgq->id.'"'.$selected.'>'.$pgq->spname.'</option>';
                                   }
                              ?>
                        </select>
                     </div>
                      <div class="form-group col-xs-12 col-sm-6 col-lg-3 text-right">
                        <div style="margin-top: 23px;">
                          <input type="submit" id="search" name="search" value="SEARCH" class="btn btn-primary btn-xs">
                           <a href="new_bill_of_mat.php" type="button" class="btn btn-info"><span class = "glyphicon glyphicon-refresh"><span></a>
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
                <div class="panel-heading" style="height: 40px;">
                  <div class="row">
                    <div class="col-lg-12">
                    <?php 
                    if(isset($_GET['search'])){
                        if(isset($_GET['project_id'])){
                        $project_id = $_GET['project_id'];
                        }else{
                        $project_id ="";  
                        }
                        if(isset($_GET['sub_prj'])){
                        $sub_prj = $_GET['sub_prj'];
                        }else{
                        $sub_prj ="";  
                        }
                    ?>
                    <span style="float:right;">
                    <form method="post" class="form-inline" action="downld_bill_of_mat_reprt.php?project_id=<?php echo $project_id;?>&sub_prj=<?php echo $sub_prj;?>&type=1"> 
                        <input type="submit" style="margin-left: 10px;" name="smtdown_treport" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
                    </form>
                    </span>
                    <span style="float:right;">
                    <form method="post" class="form-inline" action="downld_bill_mat_reprt_xlxs.php?project_id=<?php echo $project_id;?>&sub_prj=<?php echo $sub_prj;?>&type=1">
                        <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
                    </form>
                    
                    </span> 
                    <?php }?>
                    </div>
                  
                </div>
              </div>
          <!-- /.panel-heading -->
          <div class="panel-body">
            <div class="table-responsive">
                <table id="dlrtbl" class="table table-striped table-hover table-bordered w-100" width="100%">
                    <thead>
                        <tr>
                            <th>SL. NO.</th>
                            <th>PROJECT</th>
                            <th>SUB PROJECT</th>
                            <th>DISPATCHED %</th>
                            <th>VIEW</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php

                    if(isset($_GET['search'])){
                    
                    if(isset($_GET['project_id']) && $_GET['project_id']!=''){
                    $project_id=$_GET['project_id'];
                    $srch_pct_id="y.project_name='$project_id'";
                    }else{
                    $srch_pct_id="1=1";   
                    }

                    if(isset($_GET['sub_prj']) && $_GET['sub_prj']!=''){
                    $sub_prj=$_GET['sub_prj'];
                    $srch_sub_prj="AND a.id='$sub_prj'";
                    }else{
                    $srch_sub_prj="AND 1=1";   
                    }

                    $sql="SELECT x.`project_name` as proj, y.`id`, y.`project_name`, z.`pname`, z.`id` as pid, a.`spname`, a.`id` as spid FROM prj_bill_material x, prj_order y, prj_project z, prj_subproject a WHERE x.`project_name`=y.`id` AND y.`project_name`=z.`id` AND x.`sub_id`=a.`id` AND $srch_pct_id $srch_sub_prj GROUP BY spid";

                    $ftqry = mysqli_query($con,$sql);
                    }
                    else // For Normal
                    {
                    $sql="SELECT x.`project_name` as proj, y.`id`, y.`project_name`, z.`pname`, z.`id` as pid, a.`spname`, a.`id` as spid FROM prj_bill_material x, prj_order y, prj_project z, prj_subproject a WHERE x.`project_name`=y.`id` AND y.`project_name`=z.`id` AND x.`sub_id`=a.`id` GROUP BY spid";

                    $ftqry = mysqli_query($con,$sql); 

                    } 
                    $i = 1;

                   while ($fetobj= mysqli_fetch_object($ftqry)) {

                    
                    
                    ?>
                    <tr class="cont">

                        <td><?php echo $i; ?></td>
                        <td><?php echo $fetobj->pname; ?></td>
                        <td><?php echo $fetobj->spname; ?></td>
                        <td>
                        <?php 
                        $mtqr = mysqli_query($con,"SELECT SUM(qty) as sqt FROM `prj_material_info` WHERE `project_id` = '$fetobj->id' AND `sub_id` = '$fetobj->spid'");
                        $ftsm = mysqli_fetch_object($mtqr);
                        $smqty = $ftsm->sqt;

                        $unt = mysqli_query($con,"SELECT SUM(y.`qty`) as tunit FROM `prj_order` x, `prj_order_add` y WHERE x.`id` = '$fetobj->id' AND x.`unique_id` = y.`unique_id`");
                        $funt = mysqli_fetch_object($unt);
                        $unty = $funt->tunit;

                        $ttls = $smqty * $unty;

                        $dspq = mysqli_query($con,"SELECT SUM(y.`dispatched_qty_pr`) as dspqr FROM `prj_requisition` x, `prj_dispatch_initial_pr_material` y WHERE x.`project_name` = '$fetobj->id' AND x.`sp_id` = '$fetobj->spid' AND x.`reqno` = y.`pr_no`");
                        $ftdsp = mysqli_fetch_object($dspq);
                        $ttld = $ftdsp->dspqr;

                        $pend = $ttls - $ttld;

                        if($ttls != 0){

                        $workper = (($ttls - $pend)/$ttls)*100;
                        $fre = round($workper,2);
                        echo round($fre,2);
                        }

                        ?>
                        </td>
                        <td nowrap style="text-align:center;">
                        <a href="bom_in.php?pid=<?php echo $fetobj->proj; ?>&spid=<?php echo $fetobj->spid; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a> 
                        </td>
                    </tr>
                    <?php $i++;}?>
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
    $(document).ready(function() {
    $('#sub_prj').select2();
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
