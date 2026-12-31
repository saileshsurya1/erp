<?php require_once('../auth.php');
require_once('../authadmin.php'); // Set This Page For Only Admin Accessible
require_once('../config.php'); ?>
<?php $empid = $_SESSION['ERP_SESS_ID']; ?>
<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="utf-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <title>Inputter Matrix : Suryam Group</title>
   <!-- Bootstrap Core CSS -->
   <link href="<?php echo SITE_URL; ?>/basic/css/bootstrap.min.css" rel="stylesheet">
   <!-- MetisMenu CSS -->
   <link href="<?php echo SITE_URL; ?>/basic/css/metisMenu.min.css" rel="stylesheet">
   <!-- Timeline CSS -->
   <link href="<?php echo SITE_URL; ?>/basic/css/timeline.css" rel="stylesheet">
   <!-- Custom CSS -->
   <!-- Morris Charts CSS -->
   <link href="<?php echo SITE_URL; ?>/basic/css/morris.css" rel="stylesheet">
   <!-- Custom Fonts -->
   <link href="<?php echo SITE_URL; ?>/basic/css/font-awesome.min.css" rel="stylesheet" type="text/css">
   <!-- <script src="<?php echo SITE_URL; ?>/basic/js/bootstrap.min.js"></script> -->
   <script type="text/javascript" charset="utf8" src="  https://code.jquery.com/jquery-3.5.1.js"></script>
   <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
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
   <!-- Swt.Alert-->
   <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
   <!-- Clock-->
   <script src="<?php echo SITE_URL; ?>/basic/js/clock.js" type="text/javascript"></script>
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
         $('#mod,#submod,#sbmenu,#assn_by').select2();
      });
      $(document).ready(function() {
         $('#inputter_matrix').DataTable({
            pagingType: "full_numbers",
            stateSave: true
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
            format: 'YYYY-MM-DD',
         });
      });
   </script>
</head>

<body>
   <div id="wrapper">
      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
         <?php
         require_once('../header.php'); // include Header Portion
         require_once('../menu.php');   // include Menu Portion
         ?>
      </nav>
      <div id="page-wrapper">
         <section class="top-sec">
            <div class="row">
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <legend>
                     <h3 class="page-header mark alert-success p-3"><strong>INPUTTER MATRIX :</strong></h3>
                  </legend>
               </div>
            </div>
            <a href="inputter_matrix_form.php" class="btn btn-m btn-primary float-right mb-1" title="Click here to Set Inputter Matrix">SET INPUTTER</a>
            <?php
            if (isset($_GET['date1']) && isset($_GET['date2']) && isset($_GET['mod']) && isset($_GET['submod']) && isset($_GET['sbmenu'])) {
               $date1 = $_GET['date1'];
               $date2 = $_GET['date2'];
               $mod = $_GET['mod'];
               $submod = $_GET['submod'];
               $sbmenu = $_GET['sbmenu'];
               if ($date1 != '' || $date2 != '' || $mod != ''  || $submod != '' || $sbmenu != '') {
            ?>
                  <a href="inputter_matrix_excel.php?date1=<?php echo $date1; ?>&date2=<?php echo $date2; ?>&mod=<?php echo $mod; ?>&submod=<?php echo $submod; ?>&sbmenu=<?php echo $sbmenu; ?>" style="float: left;" title="Download Excel" class="btn btn-default">Download Excel</a>
               <?php
               } else {
               ?>
                  <center>
                     <span class="fw-bolder text-danger">*** Opps...!!! No Record was Selected for Filter ***</span>
                  </center>
               <?php }
            } else {
               ?>
               <a href="inputter_matrix_excel.php" class="btn btn-default" title="Download Excel">Download Excel</a>
            <?php } ?>

            <span>
               <button onClick='javascript:location.href="javascript:history.go(-1)"' class="btn btn-warning mr-2" style="font-weight:bold;color:black;float:right;">Back</button><br>
            </span><br>
            <div class="row">
               <!--Panel Starts Here -->
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <div class="panel panel-default">
                     
                     <!--  //form> -->
                     <div class="panel-heading">
                        <form name='search' method='GET'>
                           <div class="form-row">
                              <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                 <label for="mod"><b>Module Name:</b></label>
                                 <div class="form-group">
                                    <select name="mod" id="mod" class="form-control">
                                       <option class="w3-opacity" value="">--- Select Module ---</option>
                                       <?php
                                       $qry1 = "SELECT x.*, y.id as yid, y.menu_nme FROM module_inputter_matrix x, master_menu y  WHERE x.main_menu_id = y.id GROUP BY x.main_menu_id";

                                       $srch_mod = mysqli_query($con, $qry1);
                                       while ($mod = mysqli_fetch_object($srch_mod)) {
                                          $selected = ($mod->yid == $_GET['mod'] ? ' selected' : '');
                                          echo '<option value="' . $mod->yid . '"' . $selected . '>' . $mod->menu_nme . '</option>';
                                          echo "SELECT x.*, y.id as yid, y.menu_nme FROM module_inputter_matrix x, master_menu y  WHERE x.main_menu_id = y.id GROUP BY x.main_menu_id";
                                       }
                                       ?>
                                    </select>
                                 </div>
                              </div>
                              <!-- Sub-Module -->
                              <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="submod"><b>Sub-module Name:</b></label>
                                    <select name="submod" id="submod" class="form-control ">
                                       <option class="w3-opacity" value="">-- Select Sub-Module --</option>
                                       <?php
                                       $qry1 = "SELECT x.*, y.id as yid, y.menu_nme FROM module_inputter_matrix x, master_menu y WHERE x.parent_menu_id = y.id GROUP BY x.parent_menu_id;";
                                       $srch_submod = mysqli_query($con, $qry1);
                                       while ($submod = mysqli_fetch_object($srch_submod)) {
                                          $selected = ($submod->yid == $_GET['submod'] ? ' selected' : '');
                                          echo '<option value="' . $submod->yid . '"' . $selected . '>' . $submod->menu_nme . '</option>';
                                       }
                                       ?>
                                    </select>
                                 </div>
                              </div>
                              <!-- Sub-Menu -->
                              <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="sbmenu"><b>Form Menu :</b></label>
                                    <select name="sbmenu" id="sbmenu" class="form-control ">
                                       <option class="w3-opacity" value="">--- Select Menu ---</option>
                                       <?php
                                       $qry1 = "SELECT x.*, y.id as yid, y.menu_nme FROM module_inputter_matrix x, master_menu y  WHERE x.menu_id = y.id GROUP BY x.menu_id";
                                       $srch_sbmenu = mysqli_query($con, $qry1);
                                       while ($sbmenu = mysqli_fetch_object($srch_sbmenu)) {
                                          $selected = ($sbmenu->yid == $_GET['sbmenu'] ? ' selected' : '');
                                          echo '<option value="' . $sbmenu->yid . '"' . $selected . '>' . $sbmenu->menu_nme . '</option>';
                                       }
                                       ?>
                                    </select>
                                 </div>
                              </div>
                              <!-- Created By -->
                              <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                 <label for="assn_by"><b>Created By :</b></label>
                                 <select name="assn_by" id="assn_by" class="form-control">
                                    <option value="">--- Select Person Name : ---</option>
                                    <?php
                                    $srch_assn_by = mysqli_query($con, "SELECT x.created_by, y.fullname, y.id AS yid FROM module_inputter_matrix x, mstr_emp y WHERE x.created_by = y.id GROUP BY y.id");
                                    while ($assn_by = mysqli_fetch_object($srch_assn_by)) {
                                       $selected = ($assn_by->yid == $_GET['assn_by'] ? ' selected' : '');
                                       echo '<option value="' . $assn_by->yid . '" ' . $selected . '>' . $assn_by->fullname . '</option>';
                                    }
                                    ?>
                                 </select>
                              </div>
                              <!-- From Date -->
                              <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                 <label for="datepicker1"><b>Created From :</b></label>
                                 <div class='input-group date' id='datepicker1'>
                                    <input type="text" name="date1" id="date1" class="form-control" placeholder="From   YYYY-MM-DD " autocomplete="off" value="<?php echo isset($_GET['date1']) ? $_GET['date1'] : '' ?>" name="date1" id="date1">
                                    <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                 </div>
                              </div>
                              <!-- To Date -->
                              <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                 <label for="datepicker2"><b>Created To :</b></label>
                                 <div class='input-group date' id='datepicker2'>
                                    <input type="text" name="date2" id="date2" class="form-control" placeholder="To    YYYY-MM-DD " autocomplete="off" value="<?php echo isset($_GET['date2']) ? $_GET['date2'] : '' ?>" name="date2" id="date2">
                                    <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                 </div>
                              </div>
                              <!-- Search  -->
                              <div class="col-lg-1 col-md-3 col-sm-3 col-xs-3">
                                 <button type="submit" class="btn btn-success btn-md mt-2" name="search">Search</button>
                              </div>
                              <!--   //col-2> -->
                              <!-- Refresh -->
                              <div class="col-lg-1 col-md-3 col-sm-3 col-xs-3">
                                 <button onClick='javascript:location.href="inputter_matrix.php"' type="reset" class="btn btn-info btn-md mt-2">Refresh</button>
                              </div>
                           </div>
                        </form>
                        <?php
                        if (isset($_GET['search'])) {     // When Search Action Performed
                           $date1 = $_GET['date1'];
                           $date2 = $_GET['date2'];
                           $mod = $_GET['mod'];
                           $submod = $_GET['submod'];
                           $sbmenu = $_GET['sbmenu'];
                           $assn_by = $_GET['assn_by'];
                           // $u_by = $_GET['u_by'];
                        }
                        if (isset($_GET['date1']) && isset($_GET['date2']) && $_GET['date1'] != "" && $_GET['date2'] != "") { //c1
                           $date1 = $_GET['date1'];
                           $date2 = $_GET['date2'];
                           $dateS = "CAST(created_on AS date) BETWEEN '$date1' AND '$date2'";
                        }else{
                           $dateS='1=1';
                        }
                        if (isset($_GET['mod']) && $_GET['mod'] != "") { //c5
                           $mod = $_GET['mod'];
                           $modS = "main_menu_id = '$mod'";
                        }else{
                           $modS='1=1';
                        }
                        if (isset($_GET['submod']) && $_GET['submod'] != "") { //c5
                           $submod = $_GET['submod'];
                           $submodS = "parent_menu_id = '$submod'";
                        }else{
                           $submodS='1=1';
                        }
                        if (isset($_GET['sbmenu']) && $_GET['sbmenu'] != "") { //c5
                           $sbmenu = $_GET['sbmenu'];
                           $sbmenuS = "menu_id = '$sbmenu'";
                        }else{
                           $sbmenuS='1=1';
                        }
                        if (isset($_GET['assn_by']) && $_GET['assn_by'] != "") { //c5
                           $assn_by = $_GET['assn_by'];
                           $assn_byS = "created_by = '$assn_by'";
                        }else{
                           $assn_byS='1=1';
                        }
                        //query
                        
                           $query = "SELECT * FROM module_inputter_matrix  WHERE $dateS AND $modS AND $submodS AND $sbmenuS AND $assn_byS ORDER BY id DESC";
                     
                        $result = mysqli_query($con, $query);
                        ?>
                     </div>
                     <!-- /.panel-heading -->
                     <div class="panel-body">
                        <div class="" style="width:100%; overflow:auto;">
                           <table class="table table-striped alemd" style="width:100%;" border='2' id="inputter_matrix">
                              <thead>
                                 <tr class="bg-dark">
                                    <th>SlNO</th>
                                    <th>Module</th>
                                    <th>Sub-Module</th>
                                    <th>Form Menu</th>
                                    <th>No Of Employees</th>
                                    <th>Created On</th>
                                    <th>Created By</th>
                                    <th>Action</th>
                                 </tr>
                              </thead>
                              <tbody>
                                 <?php
                                 $total_results = mysqli_num_rows($result);
                                 if ($total_results == 0) { // Set For Record Not Found
                                    $Error_message = "NO RECORDS FOUND.";
                                 }
                                 $i = 1;
                                 while ($fetch = mysqli_fetch_object($result)) {
                                 ?>
                                    <tr>
                                       <td><?php echo $i; ?></td>
                                       <td>
                                          <?php
                                          $getmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$fetch->main_menu_id'");
                                          $ftchmod = mysqli_fetch_object($getmod);
                                          echo $ftchmod->menu_nme;
                                          ?>
                                       </td>
                                       <td>
                                          <?php
                                          $getsubmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$fetch->parent_menu_id'");
                                          $ftchsubmod = mysqli_fetch_object($getsubmod);
                                          echo $ftchsubmod->menu_nme;
                                          ?>
                                       </td>
                                       <td>
                                          <?php
                                          $getsubsubmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$fetch->menu_id'");
                                          $ftchsubsubmod = mysqli_fetch_object($getsubsubmod);
                                          echo $ftchsubsubmod->menu_nme;
                                          ?>
                                       </td>


                                       <td>
                                          <button class='userinfo btn btn-link btn-xs' data-toggle="modal" onclick="openModal('<?php echo $fetch->id; ?>')" data-target="#myModal">
                                             <?php
                                             $getlist = mysqli_query($con, "SELECT count('id') FROM module_inputter_employee_details WHERE main_parent_id ='" . $fetch->id . "'");
                                             $row = $getlist->fetch_assoc();
                                             $count = $row["count('id')"];
                                             echo $count;
                                             ?>
                                             <span>No of employess</span>
                                          </button>
                                       </td>

                                       <td><?php
                                             $getcreated = mysqli_query($con, "SELECT * FROM module_inputter_matrix_details WHERE id = '$fetch->id'");
                                             if (mysqli_num_rows($getcreated) > 0) {
                                                $fetch_created = mysqli_fetch_assoc($getcreated);
                                                $crted = $fetch_created['created_on'];
                                                echo $crted;
                                             } else {
                                                echo "Not Available";
                                             }
                                             ?>
                                       </td>
                                       <td>
                                          <?php
                                          $getcreator = mysqli_query($con, "SELECT * FROM mstr_emp WHERE id = '$fetch->created_by'");
                                          // echo "SELECT * FROM mstr_emp WHERE id = '$fetch->created_by'";
                                          if (mysqli_num_rows($getcreator) > 0) {
                                             $fetch_creator = mysqli_fetch_assoc($getcreator);
                                             $crtr = $fetch_creator['fullname'];
                                             echo $crtr;
                                          } else {
                                             echo "Not Available";
                                          }

                                          ?>

                                       </td>

                                       <td>
                                          <a href="inputter_view.php?id=<?php echo $fetch->id; ?>" class="btn btn-success btn-md"><b>View </b></a>
                                          <a href="inputter_edit.php?id=<?php echo $fetch->id; ?>" class="btn btn-warning btn-md"><b>Edit</b></a> 
                                       </td>
                                    </tr>
                                    <script>
                                       function openModal(id) {
                                          var parameter = 'employee_modal';
                                          var rowid = id;
                                          $.ajax({
                                             url: "inputter_emp_details.php",
                                             data: {
                                                id: id,
                                                parameter: parameter,
                                                rowid: rowid
                                             },
                                             type: 'POST',
                                             success: function(data) {
                                                $('#myModal').modal('show');
                                                $('#record_details').html(data);
                                             }
                                          });
                                       }
                                    </script>
                                 <?php $i++;
                                 } ?>
                              </tbody>
                           </table>
                        </div>
                     </div>
                  </div>
                  <!-- //.panel-body -->
               </div>
               <!-- //.panel -->
            </div>
            <!-- //.Body Ends Here -->
      </div>
      <!-- //.row -->
   </div>
   <!-- page-wrapper -->
   <!-- modal -->
   <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
      <div class="modal-backdrop fade in"></div>
      <div class="modal-dialog modal-lg" role="document">
         <div class="modal-content">
            <div class="modal-header">
               <button type="button" id="closebtn" class="close" data-dismiss="modal">&times;</button>
               <h4 class="modal-title" id="myModalLabel">Employee List</h4>
            </div>
            <div class="modal-body" id="record_details">
               <thead>
                  <tr>
                     <th>Sl.No.</th>
                     <th>Category</th>
                     <th>Name</th>
                     <th>No. Of Employees</th>
                  </tr>
               </thead>
            </div>
            <div class="modal-footer">
               <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
         </div>
         <!-- modal-content -->
      </div>
   </div>
   <?php require_once('../footer.php'); ?>
   </div>
   <script src="../js/metisMenu.min.js"></script>
   <script src="../js/startmin.js"></script>
</body>

</html>