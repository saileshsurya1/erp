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
              {extend: 'pdfHtml5',orientation: 'landscape',pageSize: 'A2'},
              {extend: 'print',
                  customize: function(win) {
                      $(win.document.body).addClass('white-bg');
                      $(win.document.body).css('font-size', '16px');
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
                <h4 class="page-header">Work Register</h4>
            </div>
                    <!-- /.col-lg-12 -->
            <div class="col-lg-12 col-md-12 col-sm-12">
                <form name="form" method="get" onsubmit="return valid_form();">
                  <div class="form-row">
                     <div class="form-group col-xs-12 col-sm-12 col-md-6 col-lg-2">
                        <label for="orgntn">Organisation</label>
                        <div class="input-group date">
                          <select name="orgntn" id="orgntn" class="form-control">
                            <option value="">Select Organisation</option>
                            <?php
                              $qryorg = mysqli_query($con,"SELECT * FROM prj_organisation WHERE status = '1' ");
                            
                              while ($rorg = mysqli_fetch_object($qryorg)) { 
                                $selected = ( $rorg->id==$_GET['orgntn'] ? ' selected' : '' );
                               echo '<option value="'.$rorg->id.'"'.$selected.'>'.$rorg->organisation.'</option>';
                              }
                            ?>
                          </select>
                        </div>
                     </div>
                     <div class="form-group col-xs-12 col-sm-12 col-md-6 col-lg-2">
                        <label for="state">State</label>
                        <div class="input-group date">
                        <select name="state" id="state"  class="form-control">
                           <option value="">--Select State--</option>
                           <?php
                            $s_sql = "SELECT id,sname FROM main_state"; 
                              $st_r=mysqli_query($con,$s_sql); 
                              
                              while ($st_row = mysqli_fetch_object($st_r))
                                   { 
                               $selected = ( $st_row->id==$_GET['state'] ? ' selected' : '' );
                               echo '<option value="'.$st_row->id.'"'.$selected.'>'.$st_row->sname.'</option>';
                                   }
                              ?>
                        </select>
                        </div>
                     </div>

                     <div class="form-group col-xs-12 col-sm-12 col-md-6 col-lg-2">
                        <label for="pid">Project Name</label>
                        <div class="input-group date">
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
                     </div>
                     <div class="form-group col-xs-12 col-sm-12 col-md-6 col-lg-2">
                        <label for="sproject_id">Sub Project</label>
                        <div class="input-group date">
                        <select name="sproject_id" id="sproject_id"  class="form-control">
                           <option value="">--Select Sub Project--</option>
                           <?php
                            $sub_prj = "SELECT id,spname FROM prj_subproject"; 
                              $sub_r=mysqli_query($con,$sub_prj); 
                              
                              while ($sub_row = mysqli_fetch_object($sub_r))
                                   { 
                               $selected = ( $sub_row->id==$_GET['sproject_id'] ? ' selected' : '' );
                               echo '<option value="'.$sub_row->id.'"'.$selected.'>'.$sub_row->spname.'</option>';
                                   }
                              ?>
                        </select>
                        </div>
                     </div>
                     <div class="form-group col-xs-12 col-sm-12 col-md-6 col-lg-2">
                        <label for="frm_dt">Work Start Date</label>
                        <div class='input-group date' id='datetimepicker1'>
                           <input type="text" class="form-control" placeholder="From Date" autocomplete="off" value="<?php echo isset($_GET['date1']) ? $_GET['date1'] : '' ?>" name="date1" id="date1">
                           <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                        </div>
                     </div>
                     <div class="form-group col-xs-12 col-sm-12 col-md-6 col-lg-2">
                        <label for="to_dt">Work End Date</label>
                        <div class='input-group date' id='datetimepicker2'>
                           <input type="text" class="form-control" placeholder="To Date" autocomplete="off" value="<?php echo isset($_GET['date2']) ? $_GET['date2'] : '' ?>" name="date2" id="date2">
                           <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                        </div>
                      </div>
                     <div class="form-group col-xs-12 col-sm-12 col-md-6 col-lg-2">
                        <label for="frm_dt">Age</label>
                        <div class='input-group'>
                           <input type="number" class="form-control" autocomplete="off" name="age" id="age" value="<?php echo isset($_GET['age']) ? $_GET['age'] : '' ?>">
                        </div>
                     </div>
                     <div class="form-group col-xs-12 col-sm-12 col-md-6 col-lg-2">
                        <label for="frm_dt">Comp Qty</label>
                        <div class='input-group'>
                           <input type="number" class="form-control" autocomplete="off" name="comp_qty" id="comp_qty" value="<?php echo isset($_GET['comp_qty']) ? $_GET['comp_qty'] : '' ?>">
                        </div>
                     </div>
                     <div class="form-group col-xs-12 col-sm-12 col-md-6 col-lg-2">
                        <label for="frm_dt">Pend Qty</label>
                        <div class='input-group'>
                           <input type="number" class="form-control" autocomplete="off" name="pend_qty" id="pend_qty" value="<?php echo isset($_GET['pend_qty']) ? $_GET['pend_qty'] : '' ?>">
                        </div>
                     </div> 

                      <div class="form-group col-xs-12 col-sm-12 col-md-6 col-lg-6 text-right">
                        <div style="margin-top: 23px;">
                          <input type="submit" id="search" name="search" value="SEARCH" class="btn btn-primary btn-xs">
                           <a href="wrk_register.php" type="button" class="btn btn-info"><span class = "glyphicon glyphicon-refresh"><span></a>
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
                        if(isset($_GET['orgntn'])){
                        $orgntn = $_GET['orgntn'];
                        }else{
                        $orgntn ="";  
                        }

                        if(isset($_GET['state'])){
                        $state = $_GET['state'];
                        }else{
                        $state ="";  
                        }
                        if(isset($_GET['sproject_id'])){
                        $sproject_id = $_GET['sproject_id'];
                        }else{
                        $sproject_id ="";  
                        }
                    ?>
                    <span style="float:right;">
                    <form method="post" class="form-inline" action="downld_wrk_reg_reprt.php?project_id=<?php echo $project_id;?>&sproject_id=<?php echo $sproject_id;?>&orgntn=<?php echo $orgntn;?>&state=<?php echo $state;?>"> 
                        <input type="submit" style="margin-left: 10px;" name="smtdown_treport" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
                    </form>
                    </span>
                    <span style="float:right;">
                    <form method="post" class="form-inline" action="downld_wrk_reg_reprt_xlxs.php?project_id=<?php echo $project_id;?>&sproject_id=<?php echo $sproject_id;?>&orgntn=<?php echo $orgntn;?>&state=<?php echo $state;?>">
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
                            <th>Sl. No</th>
                            <th>Organisation Name</th>
                            <th>State</th>
                            <th>Project Name</th>
                            <th>Sub Project</th>
                            <th>Client Name</th>
                            <th>CC</th>
                            <th>Company PR No.</th>
                            <th>Project PR no.</th>
                            <th>Sub PR</th>
                            <th>PR/SUBPR Name</th>
                            <th>Material Recv DT</th>
                            <th>UOM</th>
                            <th>QTY RECV</th>
                            <th>MATERIAL DISTRIBUTION DT</th>
                            <th>TAT</th>
                            <th>AGE</th>
                            <th>WORK START DT</th>
                            <th>TAT</th>
                            <th>AGE</th>
                            <th>WORK COMP DT</th>
                            <th>TAT</th>
                            <th>AGE</th>
                            <th>COMP QTY</th>
                            <th>PEND QTY</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php

                    if(isset($_GET['search'])){
                    $orgntn = $_GET['orgntn'];
                    $state = $_GET['state'];
                    $project_id = $_GET['project_id'];
                    //$age = $_GET['age'];
                    $comp_qty = $_GET['comp_qty'];
                    $pend_qty = $_GET['pend_qty'];
                    $date1 = date("Y-m-d", strtotime($_GET['date1']));
                    $date2 = date("Y-m-d", strtotime($_GET['date2']));

                    if($_GET['orgntn']== "" && $_GET['state']=="" && $_GET['project_id']==""){
                      $ord_sql1="SELECT A.*, B.organisation as orgnname , C.pname as prj_name, D.companynm as client_name,F.sname AS state_name, H.spname AS sub_project FROM prj_order A 
                          LEFT JOIN prj_organisation B ON A.orgn_name = B.id
                          LEFT JOIN prj_project C ON A.project_name = C.id
                          LEFT JOIN fin_customers D ON A.client_name = D.id
                          LEFT JOIN main_state F ON F.id = D.bilstate
                          LEFT JOIN prj_order_details G ON G.unique_id = A.unique_id
                          LEFT JOIN prj_subproject H ON H.id = G.sp_name
                          WHERE A.status='1' ORDER BY A.id DESC";
                    $result = mysqli_query($con,$ord_sql1);
                    }

                    if(isset($_GET['date1']) && $_GET['date1']!='' && isset($_GET['date2']) && $_GET['date2']!=''){
                    //echo "hii";exit;
                    $date1=$_GET['date1'];
                    $date2=$_GET['date2'];
                    //$dtstmt="AND DATE(A.issudt) BETWEEN '$date1' AND '$date2'";
                    }else{
                    $dtstmt="AND 1=1";
                    }
                    

                    if(isset($_GET['orgntn']) && $_GET['orgntn']!=''){
                    $srch_org_id=$_GET['orgntn'];
                    $orgstmt=" B.id=".$srch_org_id."";
                    }else{
                    $orgstmt="1=1";   
                    }

                    if(isset($_GET['state']) && $_GET['state']!=''){
                    $state_id=$_GET['state'];
                    $statehead="AND F.id=".$state_id."";
                    }else{
                    $statehead="AND 1=1"; 
                    }

                    if(isset($_GET['project_id']) && $_GET['project_id']!=''){
                    $prj_id=$_GET['project_id'];
                    $projectsearch="AND C.id=".$prj_id."";
                    }else {
                    $projectsearch="AND 1=1";
                    }
                    if(isset($_GET['sproject_id']) && $_GET['sproject_id']!=''){
                    $sproject_id=$_GET['sproject_id'];
                    $sprojectsearch="AND H.id=".$sproject_id."";
                    }else {
                    $sprojectsearch="AND 1=1";
                    }

                    $ord_sql1="SELECT A.*, B.organisation as orgnname , C.pname as prj_name, D.companynm as client_name,F.sname AS state_name, H.spname AS sub_project FROM prj_order A 
                          LEFT JOIN prj_organisation B ON A.orgn_name = B.id
                          LEFT JOIN prj_project C ON A.project_name = C.id
                          LEFT JOIN fin_customers D ON A.client_name = D.id
                          LEFT JOIN main_state F ON F.id = D.bilstate
                          LEFT JOIN prj_order_details G ON G.unique_id = A.unique_id
                          LEFT JOIN prj_subproject H ON H.id = G.sp_name
                          WHERE A.status='1' AND $orgstmt $statehead $projectsearch $sprojectsearch ORDER BY A.id DESC";
                    $result = mysqli_query($con,$ord_sql1);
                    }
                    else // For Normal
                    {
                    $ord_sql1="SELECT A.*, B.organisation as orgnname , C.pname as prj_name, D.companynm as client_name,F.sname AS state_name, H.spname AS sub_project FROM prj_order A

                          LEFT JOIN prj_organisation B ON A.orgn_name = B.id
                          LEFT JOIN prj_project C ON A.project_name = C.id
                          LEFT JOIN fin_customers D ON A.client_name = D.id
                          LEFT JOIN main_state F ON F.id = D.bilstate
                          LEFT JOIN prj_order_details G ON G.unique_id = A.unique_id
                          LEFT JOIN prj_subproject H ON H.id = G.sp_name
                          WHERE A.status='1' ORDER BY A.id DESC";
                    $result = mysqli_query($con,$ord_sql1);
                    } 
                    
                    $i = 1;

                    while($nwobj = mysqli_fetch_object($result)) {
                    $o_id=$nwobj->id;
                    $sql1="SELECT * FROM prj_requisition WHERE project_name='$o_id' ORDER BY id DESC LIMIT 0,1";
                    $qry=mysqli_query($con,$sql1);
                    if(mysqli_num_rows($qry)>0){
                    $nwobj1=mysqli_fetch_object($qry);
                    $rquest_no = $nwobj1->reqno;
                    }else{
                    $rquest_no = "";  
                    }
                    if($rquest_no!=""){
                    $sql2="SELECT * FROM prj_quote_material_vitual_table WHERE pr_no='$rquest_no' ORDER BY id DESC LIMIT 0,1";
                    $result2 = mysqli_query($con,$sql2);
                    $nwobj2 = mysqli_fetch_array($result2);
                    $v_unique_id=$nwobj2['unique_id'];
                    }else{
                    $v_unique_id="";  
                    }

                    

                    if($v_unique_id!=""){
                    $sql4="SELECT * FROM prj_dispatch WHERE ref_unq_id='$v_unique_id'";
                    $result4 = mysqli_query($con,$sql4);
                    $nwobj4 = mysqli_fetch_array($result4);
                    $d_inv_no=$nwobj4['inv_no'];
                    }else{
                    $d_inv_no="";
                    }

                    if($d_inv_no!=""){
                    $sql5="SELECT * FROM prj_mrn WHERE inv_no='$d_inv_no'";
                    $result5 = mysqli_query($con,$sql5);
                    $nwobj5 = mysqli_fetch_array($result5);
                    $m_arrival_dte=$nwobj5['arrival_dte'];
                    $sql6="SELECT x.*,y.`material_name` FROM `prj_mrn_material_received` x,`prj_material` y WHERE x.`mrn_matid`=y.`id` AND x.`status` = '1' AND x.`unique_id`='$nwobj5[id]'";
                    $result6 = mysqli_query($con,$sql6);
                    $nwobj6 = mysqli_fetch_array($result6);
                    $mrn_uom=$nwobj6['mrn_uom'];
                    $mrn_qty_recv=$nwobj6['mrn_qty_recv'];
                    }else{
                    $m_arrival_dte="";
                    $mrn_uom="";
                    $mrn_qty_recv="";
                    }

                    ?>
                    <tr class="cont">
                        <td><?php echo $i;?></td>
                        <td><?php echo $nwobj->orgnname?></td>
                        <td><?php echo $nwobj->state_name;?> </td>
                        <td><?php echo $nwobj->prj_name; ?></td>
                        <td><?php echo $nwobj->sub_project; ?></td>
                        <td><?php echo $nwobj->client_name; ?></td>
                        <td></td>
                        <td><?php echo $rquest_no;?></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td><?php echo $m_arrival_dte;?></td>
                        <td><?php echo $mrn_uom;?></td>
                        <td><?php echo $mrn_qty_recv;?></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <?php $i++; } ?>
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
    $('#orgntn').select2();
    });
</script>
<script>
    $(document).ready(function() {
    $('#state').select2();
    });
</script>
<script>
    $(document).ready(function() {
    $('#project_id').select2();
    });
</script>
<script>
    $(document).ready(function() {
    $('#sproject_id').select2();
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
