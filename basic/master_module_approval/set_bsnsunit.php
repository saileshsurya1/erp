

<?php require_once('../auth.php');
require_once('../authadmin.php'); // Set This Page For Only Admin Accessible
require_once('../config.php'); ?>
<?php $empid = $_SESSION['ERP_SESS_ID']; ?>
  <!--
    ::Page Nomenclature::

    # Module Name: MODULE APPROVAL MASTER
    # Page Name: Business Unit (set_bsnsunit.php)
    # About Page: This page is used for Creating Approval Stage and messages for all modules.

    # Creation By: Satya
    # Creation Date: 30/01/2023

    # Modification By:    ---/.Not Yet./---
    # Modification Date: ---/.Not Yet./---

    # Linked Page(s): 
    # Database Tables: 
  -->
<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>bsnsunitition Set : Suryam Group</title>
    <!-- Bootstrap Core CSS -->   <link href="<?php echo SITE_URL; ?>/basic/css/bootstrap.min.css" rel="stylesheet">
    <!-- MetisMenu CSS -->       <link href="<?php echo SITE_URL; ?>/basic/css/metisMenu.min.css" rel="stylesheet">
    <!-- Timeline CSS -->       <link href="<?php echo SITE_URL; ?>/basic/css/timeline.css" rel="stylesheet">
    <!-- Custom CSS -->
    <!-- Morris Charts CSS --><link href="<?php echo SITE_URL; ?>/basic/css/morris.css" rel="stylesheet">
    <!-- Custom Fonts -->    <link href="<?php echo SITE_URL; ?>/basic/css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <!-- <script src="<?php echo SITE_URL; ?>/basic/js/bootstrap.min.js"></script> -->
      <script type="text/javascript" charset="utf8" src="  https://code.jquery.com/jquery-3.5.1.js"></script>
      <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
      <!-- <script type="text/javascript" src="multiselect_bun_searches.js"></script> -->
    <!-- DATETIMEPICKER CDNs -->
        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
       <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <!-- DATETIMEPICKER CDNs -->

    <!-- Used For Auto Typing Search -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
    <!-- Used For Auto Typing Search-->

      <link rel="shortcut icon" href="../images/favicon.png" />
    <!-- Swt.Alert-->  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Clock-->      <script src="<?php echo SITE_URL; ?>/basic/js/clock.js" type="text/javascript"></script>
    <!-- Data tables-->
              <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
             <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
            <script type="text/javascript" charset="utf8" src="//cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
           <script type="text/javascript" charset="utf8" src="//cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
          <script type="text/javascript" charset="utf8" src="//cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
         <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
        <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
       <script type="text/javascript" charset="utf8" src="//cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
      <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">

       <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css">
      <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
      <link href="<?php echo SITE_URL; ?>/basic/css/startmin.css" rel="stylesheet">
    <!-- Clock-->
        <script>
            $(document).ready(function() {
            startclock();
            $('.js-example-basic-multiple').select2();
            })
        </script>
    <!-- dtb-datatable -->
        <script>
            $(document).ready(function() {
            $('#bsnsunit').select2();
            });
            $(document).ready(function() {
            $('#hname').select2();
            });
            $(document).ready(function() {
            $('#datatable').DataTable({
                responsive: true,
                pagingType: "full_numbers",
                dom: 'lBfrtip',
                stateSave: true,
                scrollY: 450,
            });
            $("#refresh").click(function(e) {
                location.reload(true);
            });
            $('#module').selectize({
                sortField: 'text'
            });
            });
        </script>
    <!-- Datepicker -->
        <script>
            $(function() {
            $('#datepicker1, #datepicker2').datetimepicker({
                format:'YYYY-MM-DD',
            });
            });
        </script>
        <style type="text/css">
            .mt-4 { margin-top: 22px !important; }
            .bg-dark{ background-color: #e1e0e0 !important; }
        </style>
  </head>

  <body>
      <div id="wrapper">
        <!-- Navigation -->
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
          <?php
          require_once ('../header.php'); // include Header Portion
          require_once('../menu.php');   // include Menu Portion
          ?>
        </nav>
        <div id="page-wrapper">
          <section class="top-sec">
          <div class="row">
            <div class="col-lg-12">
              <h4 class="page-header mark alert-success p-3" ><strong>Business Unit Head :</strong></h4>
              <!--<<<<- Filter - CONDITION->>>>-->
                <?php
                if(isset($_GET['search'])){     // When Search Action Performed
                  $bsnsunit = $_GET['bsnsunit'];
                  $hname = $_GET['hname'];
                } 

                if(isset($_GET['bsnsunit']) && $_GET['bsnsunit'] !=""){ //c2
                  $bsnsunit=$_GET['bsnsunit'];
                  $bsnsunitS = "position = '$bsnsunit'";
                }else{$bsnsunitS = '1=1';}

                if(isset($_GET['hname']) && $_GET['hname'] !=""){ //c5
                  $hname=$_GET['hname'];
                  $hnameS = "head_name = '$hname'";
                }else{$hnameS = '1=1';}

                $query = "SELECT * FROM `module_set_position` WHERE type = 'business unit' AND  $bsnsunitS AND $hnameS AND status = '1' ORDER BY id DESC"; 
                $result= mysqli_query($con, $query);
                ?>

              <!--<<< Add Business Unit >>>-->

                <a href="set_bsnsunit_add.php" class="btn btn-primary" target="_blank" style="float: right; padding:0 4px;"  title="Download PDF"><i class="fa fa-plus" aria-hidden="true">
                  <button class="btn btn-warning btn-m float-right"><b>Add Business Unit Head</b></button></i>
                </a>
              
              <!--<<< Export PDF/Excel >>>-->

                <!-- ?php
                if(isset($_GET['bsnsunit'])&&isset($_GET['hname'])) {
                  $bsnsunit = $_GET['bsnsunit'];
                  $hname = $_GET['hname'];
                  if($bsnsunit != '' || $hname != ''){
                    ?>
                    <a href="set_bsnsunit_excel.php?bsnsunit=<?php echo $bsnsunit;?>&hname=<?php echo $hname;?>" style="float: right;" title="Download Excel">
                      <button class="btn btn-success btn-m float-right" style="background-color:green;font-weight:bold;">
                        <i class="fa fa-download" aria-hidden="true">_</i>Save as Excel_<i class="fa fa-file-excel-o"></i>
                      </button>
                    </a>
                    <a href="set_bsnsunit_pdf.php?bsnsunit=<?php echo $bsnsunit;?>&hname=<?php echo $hname;?>" target="_blank" style="float: right;" title="Download PDF">
                      <button class="btn btn-success btn-m float-right" style="background-color:#9d0606;font-weight:bold;">
                        <i class="fa fa-download" aria-hidden="true">_</i>Save as PDF_<i class="fa fa-file-pdf-o"></i>
                      </button>
                    </a>
                    ?php
                  }else{
                    ?>
                    <center><a href="#" class="" style="color:#aa0909; float:center; margin-bottom:5px;"><b>*** Opps...!!! No Record was Selected for Filter ***</b></a></center>
                  ?php }
                } 
                else {
                  ?>
                  <a href="set_bsnsunit_pdf.php" class="btn btn-danger" target="_blank" style="float: right; padding:0 4px;"><i class="fa fa-download" aria-hidden="true" title="Download PDF">
                    <button class="btn btn-success btn-m float-right" style="background-color:#9d0606;">
                      !-- <i class="fa fa-download" aria-hidden="true">_</i>Export_ --
                      <i class="fa fa-file-pdf-o"></i>
                    </button></i>
                  </a>
                  <a href="set_bsnsunit_excel.php" class="btn btn-success" style="float:right; padding:0 4px;"><i class="fa fa-download" aria-hidden="true" title="Download Excel">
                    <button class="btn btn-success btn-m float-right" style="background-color:green;" >
                      !-- <i class="fa fa-download" aria-hidden="true">_</i>Export_ --
                      <i class="fa fa-file-excel-o"></i>
                    </button></i>
                  </a>
                ?php } ?>  -->
            </div>              <!-- //.col-lg-12 -->                               
          </div>               <!-- //.row -->

          <form name='search' method='GET'>  
            <div class="row"> 
              <div class="col-lg-12">
                <!-- Business Unit  Name -->
                  <div class="col-lg-2">
                    <label for="bsnsunit"><b>Business Name :</b></label>
                    <select name="bsnsunit" id="bsnsunit" class="form-control">
                      <option value="">--- Select Unit ---</option>
                      <?php
                        $qry = "SELECT * FROM `module_set_position` WHERE type = 'business_unit' AND status = '1' ORDER BY position DESC";
                        $srch_bsnsunit=mysqli_query($con,$qry);
                        while ($bsnsunit = mysqli_fetch_object($srch_bsnsunit)) {
                          $selected = ( $bsnsunit->position==$_GET['bsnsunit'] ? 'selected' : '' );
                          echo '<option value="'.$bsnsunit->position.'" '.$selected.'>'.$bsnsunit->position.'</option>';
                        }
                      ?>
                    </select>
                  </div>
                <!-- BUH -->
                  <div class="col-lg-2">
                    <label for="hname"><b>Businesss Head :</b></label>
                    <select name="hname" id="hname" class="form-control">
                      <option value="">--- Select BUH ---</option>
                      <?php 
                        $qry = "SELECT x.*, y.id AS yid, y.fullname FROM module_set_bsnsunit x, mstr_emp y WHERE x.head_name=y.id AND x.status = '1' ORDER BY y.fullname DESC";
                        $srch_hname=mysqli_query($con,$qry);
                        while ($hname = mysqli_fetch_object($srch_hname)) { 
                          $selected = ( $hname->yid==$_GET['hname'] ? ' selected' : '' );
                          echo '<option value="'.$hname->yid.'" '.$selected.'>'.$hname->fullname.'</option>';
                        }
                      ?>
                    </select>
                  </div>
              </div>          <!--//col-12> -->
            </div><br>       <!--//  row> -->

            <div class="row">
              <div class="col-lg-12">
                <div class="btn-group" style="padding:5px 320px;">
                    <div class="col-lg-4">
                      <div class="box"></div>
                    </div>
                  <!-- Search  -->
                    <div class="col-lg-2">
                      <button type="submit" class="btn btn-success btn-md" name="search">Search 
                        <span class="fa fa-search"></span>
                      </button>
                    </div>            <!--   //col-2> -->
                    <div class="col-lg-1">
                      <div class="box"></div>
                    </div> 
                  <!-- Refresh -->
                    <div class="col-lg-1">
                      <a href="set_bsnsunit.php" type="submit" class="btn btn-info btn-md">Refresh  
                        <span class = "fa fa-refresh red-color"><span>
                      </a>
                    </div>            <!--//col-1> -->
                </div>               <!--//btn-grp> -->
              </div>                <!--//col-12> -->
            </div>               <!--  //4th row> -->
          </form><br>           <!--  //form> -->
                                                      
        <!--<<<<<<<<<<<<<<<|||||||| B O D Y |||||||||||>>>>>>>>>>>>>>>>>-->    

          <div class="row">                <!--Panel Starts Here -->
            <div class="col-lg-12">
              <div class="panel panel-default">
                <a onClick='javascript:location.href="#"' class="btn btn-primary" style="float:left;" title="Click here to add Business Head">
                  <button class="btn btn-warning btn-md active float-left" style="background-color:seablue;font-weight:bold;">Business Head</button>
                </a>
                <a onClick='javascript:location.href="set_zonal_head.php"' class="btn btn-primary" style="float:left;" title="Click here to add Zonal Head">
                  <button class="btn btn-primary btn-xs float-left" style="background-color:seablue;font-weight:bold;">Zonal Head</button>
                </a>
                <a onClick='javascript:location.href="set_dept_head.php"' class="btn btn-primary" style="float:left;" title="Click here to add Department Head">
                  <button class="btn btn-primary btn-xs float-left" style="background-color:seablue;font-weight:bold;">Department Head</button>
                </a>
                <a onClick='javascript:location.href="set_vertc_head.php"' class="btn btn-primary" style="float:left;" title="Click here to add Vertical Head">
                  <button class="btn btn-primary btn-xs float-left" style="background-color:seablue;font-weight:bold;">Vertical Head</button>
                </a>
                <a onClick='javascript:location.href="set_prj_mng.php"' class="btn btn-primary" style="float:left;" title="Click here to add Project Manager">
                  <button class="btn btn-primary btn-xs float-left" style="background-color:seablue;font-weight:bold;">Project Manager</button>
                </a>
                <a onClick='javascript:location.href="set_prj_inch.php"' class="btn btn-primary" style="float:left;" title="Click here to add Project Incharge">
                  <button class="btn btn-primary btn-xs float-left" style="background-color:seablue;font-weight:bold;">Project Incharge</button>
                </a>
                <div class="panel-heading" style="height:40px;">
                  <center><span>     <!-- SweetAlert -->
                    <?php if (isset($_GET['existmsg'])){ ?>
                      <script>
                        swal.fire({
                          title: "Saved Successfully",
                          text: "You clicked the button!",
                          icon: "success"
                        });
                      </script>
                    <?php } ?>
                  </span></center>
                </div>                 <!-- /.panel-heading -->

                <div class="panel-body">
                  <div class="table-responsive">
                    <table class="table table-bordered w-100 dataTable no-footer" role="grid" id="datatable" border='1' style="white-space: nowrap;">
                      <thead> 
                        <tr class="bg-dark"> 
                          <th>SlNO</th>
                          <th>Business Unit</th>
                          <th>Name of Head</th>
                          <th>Action</th>
                        </tr> 
                      </thead> 
                      <tbody>
                        <?php
                        $total_results = mysqli_num_rows($result);
                        if($total_results == 0) {// Set For Record Not Found 
                          $Error_message="NO RECORDS FOUND.";
                        }
                        $i=1;
                        while($fetch=mysqli_fetch_object($result))
                        {
                          ?>
                          <tr>  
                            <td><?php echo $i;?></td> 
                            <td><?php $get = $fetch->position;
                                if($get !== ''){
                                  echo $get;
                                }else{
                                  echo 'Na';}
                              ?>
                            </td>
                            <td>
                              <?php 
                              $bsnsunit_head = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE id ='$fetch->head_name'");
                              $get = mysqli_fetch_object($bsnsunit_head);
                              if($get !== ''){
                                echo $get->fullname;
                              }else{
                                echo 'Na';}
                              ?>
                            </td>
                            <td>
                              <a href="set_bsnsunit_view.php?id=<?php echo $fetch->id;?>" class="btn btn-success btn-md" ><b>View</b></a>
                              <a href="set_bsnsunit_edit.php?id=<?php echo $fetch->id;?>" class="btn btn-warning btn-md">Edit</a>
                              <!-- <a href="set_bsnsunit_delete.php?id=<?php echo $fetch->id;?>" class="btn btn-danger btn-md" onclick="return confirm('Are You Sure To Delete?');">Delete </a> -->
                            </td>
                          </tr>
                        <?php $i++; } ?>
                      </tbody>
                    </table>
                  </div>         <!-- //.table-responsive -->
                </div>          <!-- //.panel-body -->
              </div>           <!-- //.panel -->
            </div>            <!-- //.Body Ends Here -->      
          </div>             <!-- //.row -->
      </div>              <!-- //.page-wrapper -->
      <?php require_once('../footer.php'); ?>
    </div>              <!-- //.wrapper -->
    <!-- Metis Menu Plugin JavaScript -->  <script src="../js/metisMenu.min.js"></script>
    <!-- Custom Theme JavaScript -->      <script src="../js/startmin.js"></script>
  </body>
</html>



