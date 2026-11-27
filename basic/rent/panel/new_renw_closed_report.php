<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
    if(isset($_GET['id'])){
    $id= $_GET['id'];
    $date = date('Y-m-d H:i:s');
echo $sql_upd="UPDATE `rent_entry_details` SET `currenr_rent_status` = '2',`currenr_rent_status_dt`='$date' WHERE `id`= '$id'";   exit;
$upqry = mysqli_query($con,$sql_upd);
if($upqry){

  $msg = "Rent Closed Successfully.";
}

}


 ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Manage Rent Report : Suryam Group</title>
        <link href="../../css/bootstrap.min.css" rel="stylesheet">
        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">
        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">
        <!-- Custom CSS -->
        <!-- Morris Charts CSS -->
        <link href="../../css/morris.css" rel="stylesheet">
        <!-- Custom Fonts -->
        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">
        <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
        <link rel="shortcut icon" href="images/favicon.png" />
        <!--Clock-->
        <script src="../../js/clock.js" type="text/javascript"></script>
        
        <link href="../../css/startmin.css" rel="stylesheet">
        <!-- // -->
        <!--   <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script> -->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
        <!-- DATETIMEPICKER CDNs -->
        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
     
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->

<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<link href="../css/startmin.css" rel="stylesheet">
<script>
    $(document).ready(function() { 
      startclock ();
    })
</script>
<script>
    if(window.history.replaceState){
      history.replaceState(null, null, window.location.href);
    }
</script>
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
            <div class="col-lg-12 col-md-12 col-sm-12">
                <h4 class="page-header">Closed Rent Report</h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12">
                <form name="form" method="get" onsubmit="return valid_form();">
                    <div class="form-row">
                        <div class="form-group col-xs-12 col-sm-6 col-md-6 col-lg-3">
                            <label for="frm_dt">From Date</label>
                            <div class='input-group date' id='datetimepicker1'>
                               <input type="text" class="form-control" placeholder="From Date" autocomplete="off" value="<?php echo isset($_GET['date1']) ? $_GET['date1'] : '' ?>" name="date1" id="date1">
                               <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                            </div>
                        </div>
                        <div class="form-group col-xs-12 col-sm-6 col-md-6 col-lg-3">
                            <label for="to_dt">To Date</label>
                            <div class='input-group date' id='datetimepicker2'>
                               <input type="text" class="form-control" placeholder="To Date" autocomplete="off" value="<?php echo isset($_GET['date2']) ? $_GET['date2'] : '' ?>" name="date2" id="date2">
                               <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                            </div>
                        </div>
                        <div class="form-group col-xs-12 col-sm-6 col-md-6 col-lg-3">
                            <label>Organisation</label><br>
                            <select name="orgnstn_id" class="form-control" id="orgnstn_id">
                               <option value="">--Select--</option>
                               <?php
                                $mstr_org = "SELECT * FROM `prj_organisation` WHERE `status` = '1' "; 
                                  $mstr_org=mysqli_query($con,$mstr_org); 
                                  
                                  while ($roworg = mysqli_fetch_object($mstr_org))
                                       { 
                                   $selected = ( $roworg->id==$_GET['orgnstn_id'] ? ' selected' : '' );
                                   echo '<option value="'.$roworg->id.'"'.$selected.'>'.$roworg->organisation.'</option>';
                                       }
                                  ?>
                            </select>
                        </div>
                        <div class="form-group col-xs-12 col-sm-6 col-md-6 col-lg-3 text-right">
                            <div style="margin-top: 23px;">
                                <input type="submit" name="Search" class="btn btn-primary" value="Search">
                                <a href="new_renw_rent_report.php" type="button" class="btn btn-info"><span class = "glyphicon glyphicon-refresh"></span></a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="row">
                <!-- Body Starts Here -->    
        
            <div id="bind">
                <?php
                if(isset($_GET['Search']))
                {
                ?>
                <div class="col-lg-12">
                <div class="panel panel-default">
                    <div class="panel-heading" style="height: 40px;">
                      <div class="row">
                        <div class="col-lg-12">
                        <span id="bttn">            
                        <a href="new_renw_rent_report.php"  class="btn btn-info btn-xs">Ongoing</a>   
                        <a href="new_renw_closed_report.php" class="btn btn-default btn-md active" disabled>Closed</a>
                        </span>
                        <span style="float:right;">
                        <?php
                            if(isset($_GET['orgnstn_id'])){
                            $orgnstn_id = $_GET['orgnstn_id'];
                            }else{
                            $orgnstn_id ="";  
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
                        <form method="post" class="form-inline" action="downld_renw_rent_reprt.php?orgnstn_id=<?php echo $orgnstn_id;?>&date1=<?php echo $date1 ?>&date2=<?php echo $date2 ?>&type=2"> 
                            <input type="submit" style="margin-left: 10px;" name="smtdown_treport" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
                        </form>
                        </span>
                        <span style="float:right;">
                        <form method="post" class="form-inline" action="downld_renw_rent_reprt_xlxs.php?orgnstn_id=<?php echo $orgnstn_id;?>&date1=<?php echo $date1 ?>&date2=<?php echo $date2 ?>&type=2">
                            <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
                        </form>
                        
                        </span>
                        </div>
                      
                      </div>
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body">
                        <div class="table-responsive">
                            <table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">
                                <thead>
                                    <tr>
                                        <th>Sl. No.</th>
                                        <th>Rent Code</th>
                                        <th>Owner</th>
                                        <th>Organisation</th>
                                        <th>Project</th>
                                        <th>Sub Project</th>
                                        <th>Amount</th>
                                        <th>Start Dt.</th>
                                        <th>End Dt.</th>
                                        <!--  <th>Remaining</th> -->
                                        <th>Operation</th>
                                    </tr>
                                </thead>
                                <tbody id="new_bind" class="new_bind">
                                    <?php
                                    if(isset($_GET['orgnstn_id']) && $_GET['orgnstn_id']!=''){
                                    $orgnstn_id =  mysqli_real_escape_string($con, $_GET['orgnstn_id']);
                                    $srch_org_id="AND x.org_id=$orgnstn_id";
                                    }else{
                                    $srch_org_id="AND 1=1";   
                                    }

                                    if(isset($_GET['date1']) && $_GET['date1']!='' && isset($_GET['date2']) && $_GET['date2']!=''){
                                    $date1=$_GET['date1'];
                                    $date2=$_GET['date2'];
                                    $dtstmt="AND DATE(x.rent_start_dt) BETWEEN '$date1' AND '$date2'";
                                    }else{
                                    $dtstmt="AND 1=1";    
                                    }
                                    $sql1="SELECT x.*,y.`companynm`,z.`organisation`,a.`pname`,b.`spname`,c.`fullname` FROM `rent_entry_details` x,`prj_creditor` y,`prj_organisation` z,`prj_project` a,`prj_subproject` b,`mstr_emp` c WHERE x.`owner_id`=y.`id` AND x.`sp_id`=b.`id` AND x.`org_id`=z.`id` AND x.`prj_id`=a.`id` AND x.`created_by`=c.`id` AND x.`status`='1' AND x.`ent_status`='1' AND x.`currenr_rent_status`='2' $srch_org_id $dtstmt";
                                    $query = mysqli_query($con,$sql1);
                                        $i=1;
                                        while($fetch=mysqli_fetch_object($query)){
                                        ?>
                                    <tr>
                                        <td><?php echo $i; ?></td>
                                        <td><?php echo $fetch->rent_code; ?></td>
                                        <td><?php echo $fetch->companynm; ?></td>
                                        <td><?php echo $fetch->organisation; ?></td>
                                        <td><?php echo $fetch->pname; ?></td>
                                        <td><?php echo $fetch->spname; ?></td>
                                        <td><?php echo $fetch->sd_amount; ?></td>
                                        <td><?php echo $fetch->rent_start_dt; ?></td>
                                        <td><?php echo $fetch->rent_end_dt; ?></td>
                                        <td nowrap="">
                                           <a href="view_renw_dtls_report.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                           <!-- <a href="add_rent_renewal_report.php?id=<?php //echo $fetch->id; ?>&u_id=<?php //echo $fetch->unique_id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>Renew</b></a> -->
                                          <!--  <a href="mng_renw_rent_report.php?id=<?php //echo $fetch->id; ?>">
                                           <button type="button" class="btn btn-danger btn-xs" style="font-weight: bold;" onclick="return confirm('Are you sure to close?');">Close</button></a>  -->
                                        </td>
                                    </tr>
                                    <?php $i++; }?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                </div>
                <?php }?>
            </div>
        </div>
            <!-- /.panel-body -->
    </div>
    <!-- /.panel -->
</div>              
<!-- //Body Ends Here --> 
            <?php require_once('../../footer.php'); ?>
        </div>
        <!-- /#wrapper -->
        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>
        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>
<!-- Data tables-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css"/>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/dt-1.12.1/datatables.min.css"/>
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script> 
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>

<script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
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
<script>
    $(document).ready(function() {
    $('#orgnstn_id').select2();
    });
</script>
<script>
   $(function () {
    $('#datetimepicker1,#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});
  });
</script>
</body>
</html>