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
        <link rel="stylesheet" type="text/css" href="//cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css"/>
             <script src="//cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript" charset="utf8"></script>
            <script src="//cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" type="text/css" charset="utf8"></script>
               <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
              <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
             <script type="text/javascript" charset="utf8" src="//cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
            <script type="text/javascript" charset="utf8" src="//cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
           <script type="text/javascript" charset="utf8" src="//cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
          <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
         <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
        <script type="text/javascript" charset="utf8" src="//cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


      <!-- DATETIMEPICKER CDNs -->
         <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

      <!-- //startclock -->
        <script> 
            $(document).ready(function() { 
            startclock (); 
            });
        </script>

      <!-- //Filter Col. -->
        <script>    
            $(document).ready(function() {
               $('#pname').select2();
            });
            $(document).ready(function() {
               $('#spname').select2();
            });
        </script>
      <!-- //DataTable -->
         <script>
            $(document).ready(function() {
               $('#datatable').DataTable({
                  responsive: true,
                  pagingType: "full_numbers", //'First', 'Previous', 'Next' and 'Last' buttons, plus page numbers.
                  dom: 'lBfrtip',
                  scrollY: 420,
                  // "bDestroy": true
                  // scrollX: false,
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
                  }]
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
      <style>
         div.form-control{
            color: transparent;
            text-shadow: 0 0 1.5px #000;
         }
         .select2-container .select2-selection--single .select2-selection__rendered {
            display: block;
            padding-left: 75px;
            white-space: nowrap;
         }
      </style>
   </head>
   <body>
      <div id="wrapper">
         <!-- Navigation -->
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
            <?php require_once ('../../header.php'); // include Header Portion ?>
            <?php require_once('../../menu.php');   // include Menu Portion ?>
         </nav>
         <div id="page-wrapper">
            <div class="row">
               <div class="col-lg-12">
                  <h4 class="page-header mark alert-basic p-3" style="font-weight: 700; /* color:lightseagreen; */"><i class='fas fa-angle-double-right' style='font-size:25px'><strong>BACKWASH PROJECT REPORT</strong></i></h4>
               </div>            <!-- /.col-lg-12 -->
            </div>              <!-- /.row -->
                  
            <div class="row">
               <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>
               <form name='search' method='GET' style="font-weight: bold;">
                  <div class="col-lg-3">  
                     <div class="form-group"> 
                        <label for="pname"><b style="font-size: 13px; color:#191976;"> Project Name :</b></label>
                        <select name="pname" id="pname" class="form-control">
                           <option class="w3-opacity" value=""> --- Search by Project. --- </option>
                           <?php
                              $qry1 = "SELECT x.*, y.pname, y.id AS yid FROM main_backwash x, prj_project y WHERE x.project_id=y.id GROUP By y.id"; 
                              $srch_pname=mysqli_query($con,$qry1);
                              while ($pname = mysqli_fetch_object($srch_pname)) { 
                                 $selected = ( $pname->pname==$_GET['pname'] ? ' selected' : '' );
                                 echo '<option value="'.$pname->yid.'"'.$selected.'>'.$pname->pname.'</option>';
                              }
                           ?>
                        </select>
                     </div>
                  </div>
                  <div class="col-lg-3">  
                     <div class="form-group"> 
                        <label for="pname"><b style="font-size: 13px; color:#191976;"> Sub-Project Name :</b></label>
                        <select name="spname" id="spname" class="form-control ">
                           <option class="w3-opacity" value=""> --- Search by Sub-Project. --- </option>
                           <?php
                              $qry1 = "SELECT x.*, y.spname, y.id AS yid FROM main_backwash x, prj_subproject y WHERE x.subp_id=y.id GROUP By y.id"; 
                              $srch_spname=mysqli_query($con,$qry1);
                              while ($spname = mysqli_fetch_object($srch_spname)) { 
                                 $selected = ( $spname->spname==$_GET['spname'] ? ' selected' : '' );
                                 echo '<option value="'.$spname->yid.'"'.$selected.'>'.$spname->spname.'</option>';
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
                     <a href="backwashreport_rpt.php" type="reset" class="btn btn-info btn-sm" style="margin-top: 23px; width:55%; padding: 4px;"><span class = "glyphicon glyphicon-refresh"><span></a>
                  </div>
               </form>
            </div>    <!-- /.row -->

         <!-- Body Starts Here --> 
            <div class="row">
               <div class="col-lg-12">
                  <div class="panel panel-default">
                     <div class="panel-heading" style="height:40px;">
                           <!--<<<<--- Filter ->>>>-->
                        <?php                 
                        if(isset($_GET['search'])){     // When Search Action Performed
                           $pname = $_GET['pname'];
                           $spname = $_GET['spname'];
                           ?>     
                        <?php } ?>
                        <?php
                        if(isset($_GET['pname']) && $_GET['pname'] !=""){    //!-- <<<<--- CONDITION --->>>> 
                           $pname=$_GET['pname'];
                           $pnameS = "project_id = '$pname'"; 
                        }else{$pnameS = '1=1';}

                        if(isset($_GET['spname']) && $_GET['spname'] !=""){    //!-- <<<<--- CONDITION --->>>> 
                           $spname=$_GET['spname'];
                           $spnameS = "subp_id = '$spname'"; 
                        }else{$spnameS = '1=1';}
                        
                        $sql= "SELECT * FROM `main_backwash` WHERE $pnameS AND $spnameS AND `status`='1' /*GROUP BY `project_id`*/ ORDER BY `id`";
                        
                        $query= mysqli_query($con, $sql);
                        ?>
                       <!--<<< Export PDF/Excel >>>-->
                        <!-- <a href="backwashreport_PDF_dwnld.php?sql=<?=$sql?>"><button class="btn btn-danger btn-m pull-right" style="font-weight: bold;">PDF_<i class="fa fa-file-pdf-o"></i></button></a>              -->
                        <!-- <a href="backwashreport_Excel_dwnld.php?sql=<?=$sql?>"><button class="btn btn-success btn-m pull-right" style="font-weight: bold;">Excel_<i class="fa fa-file-excel-o"></i></button></a>              -->
                     </div>        <!-- /.panel-heading -->

                     <div class="panel-body">
                        <div class="table-responsive" id="vn2">
                           <table class="table table-striped" id="datatable">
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
                                 $result = mysqli_num_rows($query);
                                 if($result == 0){ // Set For Record Not Found 
                                    $Error_message="NO RECORDS FOUND.";
                                 }
                                 $i=1; 
                                 while($fetch=mysqli_fetch_object($query))
                                 {
                                 ?>
                                    
                                 <tr>  
                                    <td><?php echo $i; ?></td> 
                                    <td>
                                       <?php 
                                       $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$fetch->project_id."' AND status='1'");
                                       $f_prj_name = mysqli_fetch_object($prj_name);
                                       echo $f_prj_name->pname;
                                       ?>
                                          
                                    </td>
                                    <td>
                                       <?php 
                                       $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$fetch->subp_id."' AND status='1'");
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
                                          }else {
                                             $qty = mysqli_query($con,"SELECT *,id as zid,SUM(raise_unit) as untall FROM `main_prj_add` WHERE `project_id` = '$fetch->project_id' AND `subprj_id` = '$fetch->subp_id'");
                                             if(mysqli_num_rows($qty) > 0){
                                                $fetch_u = mysqli_fetch_object($qty);
                                                echo $fetch_u->untall;
                                                $unit = $fetch_u->qty;
                                             }else{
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
                                             }else{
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
                        </div>                                <!-- /.table-responsive -->
                     </div>                            <!-- /.panel-body -->
                  </div>                        <!-- /.panel -->
               </div>                           <!-- //Body Ends Here -->      
            </div>                <!-- /.row -->
         </div>            <!-- /#page-wrapper -->
         <?php require_once('../../footer.php'); ?>
      </div>        <!-- /#wrapper -->
      <!-- Metis Menu Plugin JavaScript -->        <script src="../../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->        <script src="../../js/startmin.js"></script>
   </body>
</html>
