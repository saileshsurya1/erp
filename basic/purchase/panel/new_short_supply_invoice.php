<?php require_once('../../auth.php'); ?>
 <!-- ../authadmin.php Set This Page For Only Admin Accessible --> 
<?php require_once('../../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Short Supply Invoice: Suryam Group</title>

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
                {
                    extend: 'copy',
                    exportOptions: {
                    columns: [0,1,2,3,4,5,6,7]
                    }
                },
                {
                    extend: 'csv',
                    exportOptions: {
                    columns: [0,1,2,3,4,5,6,7]
                    }
                },
                {
                    extend: 'excel',
                    exportOptions: {
                    columns: [0,1,2,3,4,5,6,7]
                    }
                },
                {
                    extend: 'pdfHtml5',orientation: 'landscape',pageSize: 'LEGAL', 
                    exportOptions: {
                    columns: [0,1,2,3,4,5,6,7]
                    }
                },
                {extend: 'print',
                customize: function(win) {
                $(win.document.body).addClass('white-bg');
                $(win.document.body).css('font-size', '10px');
                $(win.document.body).find('table')
                .addClass('compact')
                .css('font-size', 'inherit');
                },
                exportOptions: {
                    columns: [0,1,2,3,4,5,6,7]
                    }
                },
            
        ]
      });
    });
</script>
<script>
    $(document).ready(function() {
      $("#project_name").change(function() { 
        var p_id = $(this).val();
        if(p_id != "") {
          $.ajax({
            url:"getrfq.php",
            data:{prid:p_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#rfq_no").html(resp);
            }
          });
        }
      });
    });
</script>
<script>
    $(document).ready(function() {
      $("#project_name").change(function() { 
        var p_id = $(this).val();
        if(p_id != "") {
          $.ajax({
            url:"getrfq.php",
            data:{prid:p_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#rfq_no").html(resp);
            }
          });
        }
      });
    });
</script>

<script>
    $(document).ready(function() {
      $("#rfq_no").change(function() { 
        var p_id = $("#project_name").val();
        var rfq_id = $("#rfq_no").val();
        if(p_id != "") {
          $.ajax({
            url:"get_quote.php",
            data:{prid:p_id,rid:rfq_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#quote").html(resp);
            }
          });
        }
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
                <h4 class="page-header">Short Supply Invoice Report</h4>
            </div>
                    <!-- /.col-lg-12 -->
            <div class="col-lg-12 col-md-12 col-sm-12">
                <form name="form" method="get" onsubmit="return valid_form();">
                  <div class="form-row">
                     <div class="form-group col-xs-12 col-sm-6 col-md-6 col-lg-3">
                        <label for="pid"><b>Godown</b></label>
                        <select name="godown_id" id="godown_id"  class="form-control">
                           <option value="">--Select Godown--</option>
                           <?php
                            $inventory = "SELECT id,inventory_name FROM prj_inventory WHERE status='1'"; 
                              $inventory_r=mysqli_query($con,$inventory); 
                              
                              while ($inventory_row = mysqli_fetch_object($inventory_r))
                                   { 
                               $selected = ( $inventory_row->id==$_GET['godown_id'] ? ' selected' : '' );
                               echo '<option value="'.$inventory_row->id.'"'.$selected.'>'.$inventory_row->inventory_name.'</option>';
                                   }
                              ?>
                        </select>
                     </div>
                     <div class="form-group col-xs-12 col-sm-6 col-md-6 col-lg-3">
                        <label for="pid"><b>Supplier Name</b></label>
                        <select name="supl_name" id="supl_name"  class="form-control">
                           <option value="">--Select Supplier--</option>
                           <?php
                            $splr = "SELECT id,supplier_name FROM prj_supplier WHERE status='1'"; 
                              $splr_r=mysqli_query($con,$splr); 
                              
                              while ($splr_row = mysqli_fetch_object($splr_r))
                                   { 
                               $selected = ( $splr_row->id==$_GET['supl_name'] ? ' selected' : '' );
                               echo '<option value="'.$splr_row->id.'"'.$selected.'>'.$splr_row->supplier_name.'</option>';
                                   }
                              ?>
                        </select>
                     </div>
                     <div class="form-group col-xs-12 col-sm-12 col-md-6 col-lg-2">
                        <label for="frm_dt">From MRN Date</label>
                        <div class='input-group date' id='datetimepicker1'>
                           <input type="text" class="form-control" placeholder="From Date" autocomplete="off" value="<?php echo isset($_GET['date1']) ? $_GET['date1'] : '' ?>" name="date1" id="date1">
                           <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                        </div>
                     </div>
                     <div class="form-group col-xs-12 col-sm-12 col-md-6 col-lg-2">
                        <label for="to_dt">To MRN Date</label>
                        <div class='input-group date' id='datetimepicker2'>
                           <input type="text" class="form-control" placeholder="To Date" autocomplete="off" value="<?php echo isset($_GET['date2']) ? $_GET['date2'] : '' ?>" name="date2" id="date2">
                           <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                        </div>
                      </div>
                      <div class="form-group col-xs-12 col-sm-6 col-lg-2 text-right">
                        <div style="margin-top: 23px;">
                          <input type="submit" id="search" name="search" value="SEARCH" class="btn btn-primary btn-xs">
                           <a href="new_short_supply_invoice.php" type="button" class="btn btn-info"><span class = "glyphicon glyphicon-refresh"><span></a>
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
                
                  <div class="row">
                    <div class="col-lg-12">
                    <span> 
                    <a href="new_short_supply_invoice.php" class="btn btn-default btn-md active">ALL</a>  
                    <a href="new_pendig_supply_invoice.php" class="btn btn-info btn-xs">PENDING</a>  
                    </span>
                    <?php 
                    if(isset($_GET['search'])){
                        if(isset($_GET['godown_id'])){
                        $godown_id = $_GET['godown_id'];
                        }else{
                        $godown_id ="";  
                        }
                        if(isset($_GET['supl_name'])){
                        $supl_name = $_GET['supl_name'];
                        }else{
                        $supl_name ="";  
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
                    <form method="post" class="form-inline" action="downld_shrt_sply_inv_reprt.php?godown_id=<?php echo $godown_id;?>&supl_name=<?php echo $supl_name;?>&date1=<?php echo $date1;?>&date2=<?php echo $date2;?>&type=1"> 
                        <input type="submit" style="margin-left: 10px;" name="smtdown_treport" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
                    </form>
                    </span>
                    <span style="float:right;">
                    <form method="post" class="form-inline" action="downld_shrt_sply_inv_reprt_xlxs.php?godown_id=<?php echo $godown_id;?>&supl_name=<?php echo $supl_name;?>&date1=<?php echo $date1;?>&date2=<?php echo $date2;?>&type=1">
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
                <table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">
                    <thead>
                        <tr>
                            <th>Sl. No.</th>
                            <th>MRN No.</th>
                            <th>MRN Date</th>
                            <th>Invoice Date</th>
                            <th>Invoice No.</th>
                            <th>Supplier Name</th>
                            <th>Godown</th>
                            <th>Status</th>
                            <th>Operations</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php

                    if(isset($_GET['search'])){
                    
                    if(isset($_GET['godown_id']) && $_GET['godown_id']!=''){
                    $godown_id = mysqli_real_escape_string($con,$_GET['godown_id']);
                    $srch_gd_id="x.godwn_id='$godown_id'";
                    }else{
                    $srch_gd_id="1=1";   
                    }

                    if(isset($_GET['supl_name']) && $_GET['supl_name']!=''){
                    $supl_name=$_GET['supl_name'];
                    $srch_supl_name="AND x.suplr_name_id='$supl_name'";
                    }else{
                    $srch_supl_name="AND 1=1";   
                    }

                    if(isset($_GET['date1']) && $_GET['date1']!='' && isset($_GET['date2']) && $_GET['date2']!=''){
                    //echo "hii";exit;
                    $date1=$_GET['date1'];
                    $date2=$_GET['date2'];
                    $dtstmt="AND DATE(x.mrn_dte) BETWEEN '$date1' AND '$date2'";
                    }else{
                    $dtstmt="AND 1=1";
                    }

                    $sql="SELECT x.*,y.`inventory_name`,y.`godown_incharge`,y.`godown_mngr`,y.`godown_keeper`,z.`supplier_name`, a.`invc_dte` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z,`prj_dispatch` a, `prj_shot_mrn_pr` b WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND a.`suplr_name_id` = x.`suplr_name_id` AND a.`inv_no` = x.`inv_no` AND b.`mrn_id` = x.`id` AND x.`mrn_status` = 3 AND $srch_gd_id $srch_supl_name $dtstmt GROUP BY x.`id` ORDER BY x.`id` DESC";

                    
                    }
                    else // For Normal
                    {
                    $sql="SELECT x.*,y.`inventory_name`,y.`godown_incharge`,y.`godown_mngr`,y.`godown_keeper`,z.`supplier_name`, a.`invc_dte` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z,`prj_dispatch` a, `prj_shot_mrn_pr` b WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND a.`suplr_name_id` = x.`suplr_name_id` AND a.`inv_no` = x.`inv_no` AND b.`mrn_id` = x.`id` AND x.`mrn_status` = 3 GROUP BY x.`id` ORDER BY x.`id` DESC";

                   

                    }
                    $ftqry = mysqli_query($con,$sql);

                    $emp_qry = mysqli_query($con, "SELECT `emp_name` FROM `hr_employee_service_register` WHERE `department_id` IN (6,10)");
                    while ($emp = mysqli_fetch_object($emp_qry))
                    {
                        $emp_ar[] = $emp->emp_name;
                    } 
                    $i = 1;

                    while ($fetch=mysqli_fetch_object($ftqry)) {

                    if ((($fetch->godown_keeper == $_SESSION['ERP_SESS_ID']) || ($fetch->godown_mngr == $_SESSION['ERP_SESS_ID']) || ($fetch->godown_incharge == $_SESSION['ERP_SESS_ID'])) || (in_array($_SESSION['ERP_SESS_ID'], $emp_ar))){
                    $sql_fetchm = mysqli_query($con, "SELECT sum(y.`shrt_excs`) as `all_fnl` FROM `prj_shot_mrn_pr` y WHERE  y.`mrn_id` = " . $fetch->id . " GROUP BY y.`mrn_id`");
                    $show = mysqli_fetch_object($sql_fetchm);

                    $shrt_nw_qry1 = mysqli_query($con, "SELECT SUM(p.`totl`) as smrn_qty_disp,p.`status` FROM (SELECT x.`smrn_qty_disp` as totl,  a.`status` FROM `prj_smrn_material_received` x,`prj_smrn` a WHERE x.`unique_id` = a.`unique_id` AND a.`status` <> 0 AND a.`ref_mrn_id` ='" . $fetch->id . "' GROUP BY x.`smrn_matid`) AS p");
                    $row2 = mysqli_fetch_object($shrt_nw_qry1);

                    $shrt_nw_qry = mysqli_query($con, "SELECT SUM(x.`mrn_qty_recv`)as`all_shrt` FROM `prj_shot_smrn_pr` x,`prj_smrn` a  WHERE x.`smrn_id` = a.`id` AND a.`status` <> 0 AND a.`ref_mrn_id` ='" . $fetch->id . "' GROUP BY  x.`mrn_id`");
                    $row1 = mysqli_fetch_object($shrt_nw_qry);
                    if (mysqli_affected_rows($con) > 0)
                    {
                        
                        $tot_shrt = $row2->smrn_qty_disp - $row1->all_shrt; 
                    
                        if ($row2->status == 3 && $tot_shrt <= 0)
                        {
                            $status = "Completed";
                        }
                        else
                        {
                            //$tot_shrt= $show->all_fnl;
                            $status = "Pending";
                        }
                    }
                    else
                    {
                        $status = "Pending";
                    }

                    if ($show->all_fnl > 0)
                    {
                    ?>
                    <tr class="cont">
                        <td><?php echo $i; ?></td>
                        <td><?php echo $fetch->mrn_no; ?></td>
                        <td><?php if($fetch->mrn_dte == '0000-00-00'){ echo 'NA';} else{ echo $fetch->mrn_dte;} ?></td>
                        <td><?php echo $fetch->invc_dte; ?></td>
                        <td><?php echo $fetch->inv_no; ?></td>
                        <td><?php echo $fetch->supplier_name; ?></td>
                        <td><?php echo $fetch->inventory_name; ?></td>
                        <td><?php echo $status;?></td>
                        <td nowrap="">
                        <button type="button" class="btn btn-warning btn-xs" data-toggle="modal" data-id="<?php echo $i; ?>"  data-target="#modalsupplyshort<?php echo $i; ?>">View</button>
                        <!-- Modal -->
                        <div class="modal fade" id="modalsupplyshort<?php echo $i; ?>" tabindex="-1" role="dialog" aria-labelledby="supplyshortmodal" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content" style="width: 850px;">
                                    <div class="modal-header">
                                    <h5 class="modal-title" id="supplyshortmodal">
                                    <p style="color: darkred;font-size:25px;">Short Supply Invoice material Info:</p>
                                    </h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                    </button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="col-lg-12">
                                            <div class="col-lg-6">
                                            <div class="form-group">
                                            <label for="Date">Supplier Name :</label>
                                            <?php echo $fetch->supplier_name; ?>
                                            </div>
                                            </div>
                                            <div class="col-lg-6">
                                            <div class="form-group">
                                            <label for="Supplier Name">Invoice No :</label>
                                            <?php echo $fetch->inv_no; ?>
                                            </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="col-lg-6">
                                            <div class="form-group">
                                            <label for="Date">Godown Name :</label>
                                            <?php echo $fetch->inventory_name; ?>
                                            </div>
                                            </div>
                                            <div class="col-lg-6">
                                            <div class="form-group">
                                            <label for="Supplier Name">Invoice Date :</label>
                                            <?php echo $fetch->invc_dte; ?>
                                            </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="col-lg-6">
                                            <div class="form-group">
                                            <label for="Date">MRN No. :</label>
                                            <?php echo $fetch->mrn_no; ?>
                                            </div>
                                            </div>
                                            <div class="col-lg-6">
                                            <div class="form-group">
                                            <label for="Supplier Name">MRN Date :</label>
                                            <?php if($fetch->mrn_dte == '0000-00-00'){ echo 'NA';} else{ echo $fetch->mrn_dte;} ?>
                                            </div>
                                            </div>
                                        </div>
                                        <table class="table table-striped"  style="table-layout: auto; width: 100%" border='2'>
                                            <thead>
                                            <?php                                                 
                                            $mtrl_nw_qry = mysqli_query($con, "SELECT x.*,SUM(x.`smrn_qty_recv`) as totl,y.`material_name` FROM `prj_smrn_material_received` x,`prj_material` y,`prj_smrn` a  WHERE x.`smrn_matid`=y.`id` AND x.`unique_id` = a.`unique_id` AND a.`status` <> 0 AND a.`ref_mrn_id` ='".$fetch->id."' GROUP BY x.`smrn_matid`") ;
                                            if(mysqli_affected_rows($con)>0){?>                                             



                                            <?php 
                                            $k = 1;
                                            ?>
                                            <tr style="background-color:#ed7b88;">
                                                <th>Sl. No.</th>
                                                <th>Material</th>
                                                <th>UOM</th>
                                                <th>Qty. Shortage</th>

                                                <th>Qty. Received</th>                                                         
                                                <th>Pending</th>
                                            </tr>
                                            </thead>                                                   
                                            <tbody> 
                                            <?php while($row2 = mysqli_fetch_object($mtrl_nw_qry)){
                                            ?>                                                   
                                            <tr>
                                                <td> <?php echo $k; ?></td>
                                                <td><?php echo $row2->material_name; ?></td>
                                                <td><?php echo $row2->smrn_uom; ?></td>
                                                <td><?php echo $row2->smrn_qty_disp; ?></td>

                                                <td><?php echo $row2->totl; ?></td>
                                                <td><?php echo $row2->smrn_qty_disp - $row2->totl; ?></td>
                                            </tr>
                                            </tbody>
                                            <?php $k++;}} else {?>
                                            <thead>                                                          
                                            <tr style="background-color:#ed7b88;">
                                            <th>Sl. No.</th>
                                            <th>Material</th>
                                            <th>UOM</th>
                                            <th>Qty. Dispatched</th>
                                            <th>Qty. Received</th>                                  
                                            <th>Shot</th>
                                            </tr>
                                            </thead>                                                   
                                            <tbody> 
                                            <?php $k = 1;                                                   
                                            $po_qry_in = mysqli_query($con,"SELECT x.*,SUM(x.`mrn_qty_disp`) as disp_totl,SUM(x.`mrn_qty_recv`) as totl,y.`material_name` FROM `prj_shot_mrn_pr` x,`prj_material` y WHERE x.`mrn_mat_id`=y.`id` AND x.`mrn_id`=".$fetch->id." GROUP BY x.`mrn_mat_id`");
                                            while($fetchs=mysqli_fetch_object($po_qry_in)){  ?>
                                            <tr>
                                                <td> <?php echo $k; ?></td>
                                                <td><?php echo $fetchs->material_name; ?></td>
                                                <td><?php echo $fetchs->uom_pr; ?></td>
                                                <td><?php echo $fetchs->disp_totl; ?></td>
                                                <td><?php echo $fetchs->totl; ?></td>       
                                                <td><?php echo $fetchs->disp_totl - $fetchs->totl; ?></td>
                                            </tr>
                                            <?php $k++;}} ?>
                                            </tbody>                                                   
                                        </table>                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                        </td> 
                    </tr>
                    <?php $i++;}}}?>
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
    $('#godown_id').select2();
    });
</script>
<script>
    $(document).ready(function() {
    $('#supl_name').select2();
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
