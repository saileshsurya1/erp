<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<!-- 
   ::Page Nomenclature::
  
  # Module Name: RESCO Module <Module name for which is it used>
  # Page Name: unt_bill_maildtls.php <self page name>
  # About Page: Show UNIT BILL list 
           
  # Creation By: PUJA VERMA  <who created the page>
  # Creation Date: 2023-01-19 <page creation date>
  # Linked Page(s): NA
   
   -->
  <?php 
    $p_id = $_GET['p_id'];
    $sub_id = $_GET['sub_id'];
    $unt_id = $_GET['unt_id'];
    $bill_dt = $_GET['bill_dt'];
    $id = $_GET['id'];
  ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Email Details : Suryam Group</title>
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
      <!-- Custom CSS -->
      <link href="../../css/startmin.css" rel="stylesheet">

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
     <!--  <link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
      <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script> -->
      <!--Choosen typing select style-->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">
      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <!--Clock-->
      <script src="../../js/clock.js" type="text/javascript"></script>


      <link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
      <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
      <!--//Clock-->
      <script>
         $(document).ready(function(){
           startclock ();
         })
      </script>
   </head>
   <body>
      <div id="wrapper">
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
            <?php require_once('../../header.php'); // include Header Portion ?>
            <?php require_once('../../menu.php'); // include Menu Portion ?>
         </nav>
         <div id="page-wrapper">
         <section class="top-sec">
            <div class="row">
               <div class="col-lg-12 col-md-12 col-sm-12">
                  <h4 class="page-header alert-success p-3"><center>Email Details</center></h4>
                  
               </div>
            </div>
            <div class="row">
              <!-- Body Starts Here -->  
              <span style="float:right;">
                <!-- <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold; float: right;margin-bottom: 20px;">Back to List</button> -->
                  <a href="unt_billist_dtls.php?p_id=<?php echo $p_id; ?>&sub_id=<?php echo $sub_id; ?>&unt_id=<?php echo $unt_id;?>" onClick='javascript:void(0)' class="btn btn-warning" style="font-weight: bold; float: right;margin-bottom: 20px;">Back to List</a>
              </span> 
            </div>
            <div class ="row">
              <div class="col-lg-12 col-md-12">
                <div class="panel panel-default">
                  <div class="panel-heading">
                    <div class ="row">
                      <div class="col-lg-12" >
                        <div class="col-lg-3">
                           <label for="project">Project:-</label> 
                           <?php 
                            $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$p_id."'");
                            $f_prj_name = mysqli_fetch_object($prj_name);
                            echo $f_prj_name->pname;
                            $ptype_org = $f_prj_name->ptype_org;
                           ?>
                        </div>
                        <div class="col-lg-3">
                           <label for="sub_project">Sub Project:-</label> 
                           <?php 
                            $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$sub_id."'");
                            $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                            echo $f_subprj_name->spname;
                           ?>
                        </div>
                        <div class="col-lg-3">
                          <label for="unit_name">UNIT NAME:-</label> 
                          <?php 
                            $get_untnm  = mysqli_query($con, "SELECT * FROM `resco_unitbill` WHERE `id`= '$unt_id'");
                            $fetch_untnm = mysqli_fetch_object($get_untnm);
                            echo $fetch_untnm->unitname;
                          ?> 
                        </div>
                        <div class="col-lg-3">
                          <label for="sub_project">Organization:</label> 
                          <?php 
                          $sorg = mysqli_query($con,"SELECT * FROM prj_organisation WHERE status='1' AND id='$ptype_org' ");
                          $ftchorg = mysqli_fetch_object($sorg);
                          echo $ftchorg->organisation;
                          ?>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="panel-body">
                    <div class="table-responsive">
                      <!-- <table id="dolrtbl" class="table table-striped table-hover table-bordered"> -->
                      <table id="dolrtbl5" class="table table-striped table-bordered">
                        <thead>
                          <tr style="background-color: #eca0a0; ">
                            <th>Sl.No.</th>
                            <th>Email id</th>
                            <th> Date & Time</th>
                            <th>Send By</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          $result = mysqli_query($con,"SELECT x.*, y.fullname FROM `resco_bill_untsendmail` x 
                            LEFT JOIN `mstr_emp` y ON x.created_by=y.id WHERE `bil_invic_id_two`='$id'");
                          $i=0;
                          while($fetch=mysqli_fetch_object($result)) 
                          { 
                            $i++;
                            $currentDateTime = $fetch->send_dt;
                            $newDateTime = date('h:i:s A', strtotime($currentDateTime));
                            ?>
                            <tr>
                              <td><?php echo $i; ?></td>
                              <td><?php echo $fetch->email_id; ?></td>
                              <td><?php echo date('d-m-Y',strtotime($fetch->send_dt)).'  '.$newDateTime; ?></td>
                              <td><?php echo $fetch->fullname; ?></td>
                            </tr>
                            <?php
                          } ?>
                        </tbody>
                      </table>
                    </div>
                            
                    <!-- uy -->
                    <!-- /.table-responsive -->
                  </div>
                  <!-- panel body ends-->
                </div>
              </div>
            </div>
         </section>
         </div>
         <!-- /#page-wrapper -->
         <?php require_once('../../footer.php'); ?>
      </div>
      </script>
      <script type="text/javascript">
         $(function(){    
         $("#org").chosen();
         });
      </script>
      <!-- /#wrapper -->
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->   
      <script src="../../js/startmin.js"></script>
   </body>
</html>