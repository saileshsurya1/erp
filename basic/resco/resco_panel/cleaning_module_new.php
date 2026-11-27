<?php
require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php require_once('../../config.php'); ?>
 <!-- 
::Page Nomenclature::

# Module Name: RESCO Module 
# Page Name: Cleaning_module.php 
# About Page: cleaning report of a module
        
# Creation By: Manaswini Samantaray 
# Creation Date: 2021-11-26

# Modification By: Satyabrata Jati
# Modification Date: 2022-12-19

# Linked Page(s): 
# Database Tables: resco_cleaning_followup,resco_prj_material, resco_assignment

-->



<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>RESCO Cleaning Module : Suryam Group</title>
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
        $(document).ready(function() {
            $('#bms').select2();
        });
        $(document).ready(function() {
            $('#material').select2();
        });
        $(document).ready(function() {
            $('#cpa').select2();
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
    <!-- /*Style*/ -->
      <style>  
        div.form-control{
          color: transparent;
          text-shadow: 0 0 1.5px #000;
        }
        .select2-container .select2-selection--single .select2-selection__rendered {
          display: block;
          padding-left: 35px;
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
          <h4 class="page-header mark alert-basic p-3" style="font-weight: 700; /* color:lightseagreen; */"><i class='fas fa-angle-double-right' style='font-size:25px'><strong>RESCO - MODULE CLEANING REPORT</strong></i></h4>
          </div>          <!-- /.col-lg-12 -->
        </div>           <!-- /.row -->

        <div class="row">
          <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>
          <form name='search' method='GET' style="font-weight: bold;">
           <!-- Project -->
            <div class="col-lg-2">
              <div class="form-group">
                <label for="pname"><b style="font-size: 13px; color:#191976;"> Project :</b></label>
                <select name="pname" id="pname" class="form-control">
                  <option class="w3-opacity" value=""> --- Search by Project. --- </option>
                  <?php
                    $qry1 = "SELECT x.*, y.pname, y.id AS yid FROM resco_prj_material x, prj_project y WHERE x.prj_id=y.id AND x.status = '1' GROUP BY y.id";
                    $srch_pname=mysqli_query($con,$qry1);
                    while ($pname = mysqli_fetch_object($srch_pname)) {
                      $selected = ( $pname->yid==$_GET['pname'] ? ' selected' : '' );
                      echo '<option value="'.$pname->yid.'"'.$selected.'>'.$pname->pname.'</option>';
                    }
                  ?>
                </select>
              </div>
            </div>
           <!-- Sub-Project -->
            <div class="col-lg-2">
              <div class="form-group">
                <label for="pname"><b style="font-size: 13px; color:#191976;"> Sub-Project :</b></label>
                <select name="spname" id="spname" class="form-control ">
                  <option class="w3-opacity" value=""> --- Search by Sub-Project. --- </option>
                  <?php
                    $qry2 = "SELECT x.*, y.spname, y.id AS yid FROM resco_prj_material x, prj_subproject y WHERE x.subprj_id=y.id AND x.status = '1' GROUP BY y.id";
                    $srch_spname=mysqli_query($con,$qry2);
                    while ($spname = mysqli_fetch_object($srch_spname)) {
                      $selected = ( $spname->yid==$_GET['spname'] ? ' selected' : '' );
                      echo '<option value="'.$spname->yid.'"'.$selected.'>'.$spname->spname.'</option>';
                    }
                  ?>
                </select>
              </div>
            </div>
           <!-- Habitat -->
            <div class="col-lg-2">
              <div class="form-group">
                <label for="bms"><b style="font-size: 13px; color:#191976;"> Habitat :</b></label>
                <select name="bms" id="bms" class="form-control ">
                  <option class="w3-opacity" value=""> --- Search by Habitat. --- </option>
                  <?php
                    $qry3 = "SELECT x.*, y.* FROM resco_prj_material x, resco_assignment y WHERE x.unique = y.unique_id AND x.module = 'YES' AND y.periodic_cleaning = 'yes' AND x.status = '1' AND y.status = '1' GROUP BY x.bms ORDER BY x.id ASC";
                    $srch_bms=mysqli_query($con,$qry3);
                    while ($bms = mysqli_fetch_object($srch_bms)) {
                      $selected = ( $bms->bms==$_GET['bms'] ? ' selected' : '' );
                      echo '<option value="'.$bms->bms.'"'.$selected.'>'.$bms->bms.'</option>';
                    }
                  ?>
                </select>
              </div>
            </div>
           <!-- Material -->
            <div class="col-lg-2">
              <div class="form-group">
                <label for="material"><b style="font-size: 13px; color:#191976;"> Material :</b></label>
                <select name="material" id="material" class="form-control ">
                  <option class="w3-opacity" value=""> --- Search by Material. --- </option>
                  <?php
                    $qry3 = "SELECT x.*, y.* FROM resco_prj_material x, resco_assignment y WHERE x.unique = y.unique_id AND x.module = 'YES' AND y.periodic_cleaning = 'yes' AND x.status = '1' AND y.status = '1' GROUP BY x.material ORDER BY x.id ASC";
                    $srch_material=mysqli_query($con,$qry3);
                    while ($material = mysqli_fetch_object($srch_material)) {
                      $selected = ( $material->material==$_GET['material'] ? ' selected' : '' );
                      echo '<option value="'.$material->material.'"'.$selected.'>'.$material->material.'</option>';
                    }
                  ?>
                </select>
              </div>
            </div>
           <!-- Assigned Person -->
            <div class="col-lg-2">
              <div class="form-group">
                <label for="cpa"><b style="font-size: 13px; color:#191976;"> Assigned Person :</b></label>
                <select name="cpa" id="cpa" class="form-control ">
                  <option class="w3-opacity" value=""> --- Search by Person. --- </option>
                  <?php
                    $qry5 = "SELECT x.*, y.fullname, y.id AS yid FROM resco_assignment x, mstr_emp y WHERE x.cleaning_person_assigned=y.id AND x.status = '1' GROUP BY y.id";
                    $srch_cpa=mysqli_query($con,$qry5);
                    while ($cpa = mysqli_fetch_object($srch_cpa)) {
                      $selected = ( $cpa->yid==$_GET['fullname'] ? ' selected' : '' );
                      echo '<option value="'.$cpa->yid.'"'.$selected.'>'.$cpa->fullname.'</option>';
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
                <a href="cleaning_module_new.php" type="reset" class="btn btn-info btn-sm" style="margin-top: 23px; width:55%; padding: 4px;"><span class = "glyphicon glyphicon-refresh"><span></a>
            </div>
          </form>
        </div>    <!-- /.row -->


        <div class="row">   <!--Panel Starts Here -->
          <div class="col-lg-12">
            <div class="panel panel-default">
              <div class="panel-heading" style="height:40px;">
               <!--<<<<--- Filter ->>>>-->
                <?php
                if(isset($_GET['search'])){     // When Search Action Performed
                    $pname = $_GET['pname'];
                    $spname = $_GET['spname'];
                    $cpa = $_GET['cpa'];
                    ?>
                <?php } ?>
                <?php
                if(isset($_GET['pname']) && $_GET['pname'] !=""){    //!-- <<<<--- CONDITION --->>>>
                    $pname=$_GET['pname'];
                    $pnameS = "x.prj_id = '$pname'";
                }else{$pnameS = '1=1';}

                if(isset($_GET['spname']) && $_GET['spname'] !=""){    //!-- <<<<--- CONDITION --->>>>
                    $spname=$_GET['spname'];
                    $spnameS = "x.subprj_id = '$spname'";
                }else{$spnameS = '1=1';}

                if(isset($_GET['bms']) && $_GET['bms'] !=""){    //!-- <<<<--- CONDITION --->>>>
                    $bms=$_GET['bms'];
                    $bmsS = "x.bms = '$bms'";
                }else{$bmsS = '1=1';}

                if(isset($_GET['material']) && $_GET['material'] !=""){    //!-- <<<<--- CONDITION --->>>>
                    $material=$_GET['material'];
                    $materialS = "x.material = '$material'";
                }else{$materialS = '1=1';}

                if(isset($_GET['cpa']) && $_GET['cpa'] !=""){    //!-- <<<<--- CONDITION --->>>>
                    $cpa=$_GET['cpa'];
                    $cpaS = "y.cleaning_person_assigned = '$cpa'";
                }else{$cpaS = '1=1';}

                $emp_id = $_SESSION['ERP_SESS_ID'];
                $sql= "SELECT x.*, y.* FROM resco_prj_material x,resco_assignment y WHERE $pnameS AND $spnameS AND $bmsS AND $materialS AND $cpaS AND x.unique = y.unique_id AND x.module = 'YES' AND y.periodic_cleaning = 'yes' AND x.status = '1' AND y.status = '1' ORDER BY x.id ASC";

                $query= mysqli_query($con, $sql);
                ?>
              </div>                           <!-- /.panel-heading -->

              <div class="panel-body">
                <div class="table-responsive">
                  <table class="table table-striped" id="datatable">
                    <thead> 
                      <tr> 
                        <th>SLNO.</th>
                        <th>Project</th>
                        <th>Sub-Project</th>
                        <th>Habitat</th>
                        <!-- <th>Unit</th> -->
                        <th>Material</th>
                        <th>Assigned Person</th>
                        <!--  <th>No.Of Clean Done</th> -->
                        <!-- <th>No.Of Periods Comp</th>
                        <th>No.Of Clean Done</th>
                        <th>Next Due</th> -->
                        <th>Operation</th>
                      </tr> 
                    </thead> 
                    <tbody>
                      <?php
                      //echo "SELECT x.*, y.* FROM resco_prj_material x,resco_assignment y WHERE x.unique = y.unique_id AND x.module = 'YES' AND y.cleaning_person_assigned = '$emp_id' AND y.periodic_cleaning = 'yes' AND x.status = '1' AND y.status = '1' ORDER BY x.id ASC";
                      $result = mysqli_num_rows($query);
                      if($result == 0){ // Set For Record Not Found
                         $Error_message="NO RECORDS FOUND.";
                      }        
                      $a=1; 
                      while($fetch_prj=mysqli_fetch_object($query))
                      { ?>
                        <tr>
                          <td><?php echo $a;?></td>
                          <td>
                            <?php 
                              $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '$fetch_prj->prj_id'");
                              $f_prj_name = mysqli_fetch_object($prj_name);
                              echo $f_prj_name->pname;
                            ?>
                          </td>
                          <td>
                            <?php 
                              $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '$fetch_prj->subprj_id'");
                              $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                              echo $f_subprj_name->spname;
                            ?>
                          </td>
                          <td><?php echo $fetch_prj->bms; ?></td>
                          <!-- <td>?php //echo "1"; ?></td> -->
                          <td><?php echo $fetch_prj->material;?></td>
                          <td>
                            <?php 
                              $emp_name = mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE `id`='$fetch_prj->cleaning_person_assigned'");
                              $fetch_name = mysqli_fetch_object($emp_name);
                              echo $fetch_name->fullname;?>
                          </td>
                          <td> 
                            <a href="modul_materialwise_resprt.php?matril_id=<?php echo $fetch_prj->mat_unique;?>&unique=<?php echo $fetch_prj->unique; ?>&p_id=<?php echo $fetch_prj->prj_id;?>&sub_id=<?php echo $fetch_prj->subprj_id;?>&habitat=<?php echo $fetch_prj->bms; ?>&material=<?php echo $fetch_prj->material;?>" style="text-decoration:none;" class="btn btn-success btn-xs" id='view' >
                              <b>VIEW</b>
                            </a>
                          </td>
                        </tr>
                      <?php $a++; } ?>  
                    </tbody>
                  </table>
                </div>         <!-- //.table-responsive -->
              </div>          <!-- //.panel-body -->
            </div>           <!-- //.panel -->
          </div>            <!-- //.Body Ends Here -->      
        </div>             <!-- //.row -->
      </div>              <!-- //.page-wrapper -->
      <?php require_once('../../footer.php'); ?>
    </div>              <!-- //.wrapper -->
    <!-- Metis Menu Plugin JavaScript -->  <script src="../../js/metisMenu.min.js"></script>
    <!-- Custom Theme JavaScript -->      <script src="../../js/startmin.js"></script>
  </body>
</html>

