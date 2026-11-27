

<?php 
require_once('../../auth.php');
//require_once('../../authadmin.php'); // Set This Page For Only Admin Accessible
require_once('../../config.php'); ?>
<?php error_reporting(E_ERROR | E_PARSE);?>
<?php $empid = $_SESSION['ERP_SESS_ID']; ?>
  <!--
    ::Page Nomenclature::

  # Module Name: RESCO Module <Module name for which is it used>
  # Page Name: unt_billist_dtls.php <self page name>
  # About Page: Show UNIT BILL list 
           
  # Creation By: PUJA VERMA  <who created the page>
  # Creation Date: 2023-01-18 <page creation date>
  # Linked Page(s): unt_bilvalu_dtls.php, unt_bill_maildtls.php 
  -->
  <?php 
    $p_id = $_GET['p_id'];
    $sub_id = $_GET['sub_id'];
    $unt_id = $_GET['unt_id'];
  ?>  
<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Units Bill Details : Suryam Group</title>
    <!-- Bootstrap Core CSS -->   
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
    <link rel="shortcut icon" href="../../images/favicon.png" />
    <!-- Swt.Alert--> 
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Clock-->      
    <script src="../../js/clock.js" type="text/javascript"></script>
    <!-- Data tables-->
    <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
    <script type="text/javascript" charset="utf8" src="//cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script type="text/javascript" charset="utf8" src="//cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script type="text/javascript" charset="utf8" src="//cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
    <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
    <script type="text/javascript" charset="utf8" src="//cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>

    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
    <link href="../../css/startmin.css" rel="stylesheet">
    <!-- Clock-->
      <script>
        $(document).ready(function() {
         startclock();
        })
      </script>
      <!-- dtb-datatable -->
      <script>
        $(document).ready(function() {
          $('#datatable').DataTable({
            responsive: true,
            pagingType: "full_numbers",
            dom: 'lBfrtip',
            // stateSave: true,
            // scrollY: 450,
          });
          $("#refresh").click(function(e) {
            location.reload(true);
          });
          
        });
      </script>
      <!-- Datepicker -->
      <script type="text/javascript">
        $(document).ready(function () {
          $('#byear').datetimepicker({
            format:'YYYY',
            widgetPositioning:{
              horizontal: 'auto',
              vertical: 'bottom'   
            } 
          });
        });
      </script>
      <script type="text/javascript">
        $(document).ready(function () {
          $('#bmonth').datetimepicker({
            format:'MM',
            widgetPositioning:{
              horizontal: 'auto',
              vertical: 'bottom'   
            } 
          });
        });
      </script>
      <script>
        $(function() {
          $('#datepicker1, #datepicker2').datetimepicker({
            format:'YYYY-MM-DD',
          });
        });
      </script>
      <!-- Column Live search -->
      <!-- <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
      <script>
        $(document).ready(function(){
          $('.search-box select[option="value"]').on("keyup input", function(){
            /* Get input value on change */
            var inputVal = $(this).val();
            var resultDropdown = $(this).siblings(".result");
            if(inputVal.length){
              $.get("backend-search.php", {term: inputVal}).done(function(data){
                // Display the returned data in browser
                resultDropdown.html(data);
              });
            } else{
              resultDropdown.empty();
            }
          });
          // Set search input value on click of result item
          $(document).on("click", ".result p", function(){
            $(this).parents(".search-box").find('input[type="text"]').val($(this).text());
            $(this).parent(".result").empty();
          });
        });
      </script> -->
      <!-- style -->
      <style type="text/css">
        .mt-4 { margin-top: 22px !important; }
        .bg-dark{ background-color: #e1e0e0 !important; }
        /*========Loader===========*/

        #loader {

        background-image: url("imageall/loader2.gif");

        width: 40%;

          height: 400px;

        left: 22%;

          top: 10%;

            position: fixed;

          z-index: 1110;

        }

        #pageoverlay {

        background: none repeat scroll 0 0 black;

        position: fixed;

        display: block;

        opacity: 0.8;

        z-index: 1101;

        left: 0;

        top: 0;

        height: 100%;

        width: 100%;

        }

        /*========Loader===========*/
      </style>
  </head>

  <body>
    <div id="wrapper">
      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
        <?php
        require_once ('../../header.php'); // include Header Portion
        require_once('../../menu.php');   // include Menu Portion
        ?>
      </nav>
      <div id="page-wrapper">
        <section class="top-sec">
          <div class="row">
            <div class="col-lg-12">
              <h4 class="page-header mark alert-success p-3" ><strong>Units Bill Details :</strong></h4>
              <?php
              $sessionid=$_SESSION['ERP_SESS_ID']; 

              $year = date("Y");
              $month = date("m");
              ?> 
            </div>              <!-- //.col-lg-12 -->                               
          </div><!-- //.row -->
          <div class="row">
            <!-- Body Starts Here -->  
            <span style="float:right;">
              <!-- <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold; float: right;margin-bottom: 20px;">Back to List</button> -->
                <a href="unit_bill_list.php" onClick='javascript:void(0)' class="btn btn-warning" style="font-weight: bold; float: right;margin-bottom: 20px;">Back to List</a>
            </span> 
          </div>
          <form name='search' method='GET'> 
            <input type="hidden" name="p_id" value="<?php echo $p_id; ?>" id="p_id">
            <input type="hidden" name="sub_id" value="<?php echo $sub_id; ?>" id="sub_id"> 
            <input type="hidden" name="unt_id" value="<?php echo $unt_id; ?>" id="unt_id">  
            <div class="row"> 
              <div class="col-lg-12">
                <!-- From Date -->
                <!-- <div class="col-lg-2">
                  <label for="datepicker1"><b>Year :</b></label>  
                  <div class='input-group'>
                    <input type="text" name="byear" id="byear" class="form-control" autocomplete="off" placeholder="YYYY" value="<?php echo $year; ?>" onblur="myFunction()">
                  </div>
                </div> -->
                <div class="col-lg-2">
                  <div class="form-group">
                    <label for="emp_id">From Date</label>
                    <input type="date" name="from_date" id="from_date" class="form-control">
                  </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                  <div class="form-group">
                    <label for="emp_id">From Date</label>
                    <input type="date" name="to_date" id="to_date" class="form-control" onchange="myFunction();">
                  </div>
                </div>
                <!-- Refresh -->
                <div class="col-lg-1" style="padding-top: 20px;"> 
                  <label for="datepicker2"><b></b></label> 
                  <a href="unt_billist_dtls.php?p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>&unt_id=<?php echo $unt_id;?>" type="submit" class="btn btn-info btn-md" style="text-decoration:none;border-radius: 3rem;"><span class = "fa fa-refresh red-color"><span>
                  </a>
                </div>
              </div>          <!--//col-12> -->
            </div><br>       <!--//  row> -->               
          </form><br>  <!--  //form> -->
                                                    
          <!--<<<<<<<<<<<<<<<|||||||| B O D Y |||||||||||>>>>>>>>>>>>>>>>>-->    
          <!--Panel Starts Here -->
          <div class="row">               
            <div class="col-lg-12">
              <div class="panel panel-default">
                <div class="panel-heading" style="height:40px;">
                  <div class ="row">
                    <div class="col-lg-12" >
                      <div class="col-lg-3">
                         <label for="project">Project:</label> 
                         <?php 
                          $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$p_id."'");
                          $f_prj_name = mysqli_fetch_object($prj_name);
                          echo $f_prj_name->pname;
                          $ptype_org = $f_prj_name->ptype_org;
                         ?>
                      </div>
                      <div class="col-lg-3">
                         <label for="sub_project">Sub Project:</label> 
                         <?php 
                          $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$sub_id."'");
                          $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                          echo $f_subprj_name->spname;
                         ?>
                      </div>
                      <div class="col-lg-3">
                        <label for="sub_project">UNIT NAME:</label> 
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
                </div><!-- /.panel-heading -->
                <div class="panel-body">
                  <div class="table-responsive" id="singl_unit_dtails">
                    <!-- <table class="table table-bordered w-100 dataTable no-footer" role="grid" id="datatable" border='1' style="white-space: nowrap;"> -->
                  </div>         <!-- //.table-responsive -->
                </div>          <!-- //.panel-body -->
              </div>           <!-- //.panel -->
            </div>            <!-- //.Body Ends Here -->      
          </div><!-- //.row -->
        </section>
        <script>
          function showuntbil_mail_dtls(model_id,p_id,sub_id,unt_id,bill_dt){
              //alert(model_id);
              $.ajax({
                  url: "resco_ajax/resco_biling_ajax/all_unit_bil_dtls_tab.php",
                  type: "POST",
                  data: {action : "showmodal_maildata",model_id:model_id,p_id:p_id,sub_id:sub_id,unt_id:unt_id,bill_dt:bill_dt},
                  beforeSend : function (){
                     //alert(model_id);
                  },
                  success: function(res){
                      $(".modal-title").html("Send Mail");
                      $('#untdetail').modal('show');
                      $("#result_data").html(res);
                  }
              });
          }
        </script>
        <!-- Modal popup enter value start-->
        <form method="POST" enctype="multipart/form-data" class="forms-sample" action="unt_bill_sndmail.php">

          <div class="modal fade" id="untdetail" role="dialog">
            <div class="modal-dialog modal-dialog-scrollable" role="document">
              <!-- Modal content-->
              <div class="modal-content">
                <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title" style="text-align: center;"></h4>
                </div>
                <div class="modal-body" id="result_data">
                  
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                  <input type="submit" class="btn btn-primary" name="send_mail" value="Send">
                </div>
              </div>
            </div>
          </div>
        </form> 
        <!-- Modal popup enter value end -->
      </div> <!-- //.page-wrapper -->
      <?php require_once('../../footer.php'); ?>
    </div>              <!-- //.wrapper -->
    <!-- Metis Menu Plugin JavaScript -->  
    <script src="../../js/metisMenu.min.js"></script>
    <!-- Custom Theme JavaScript -->      
    <script src="../../js/startmin.js"></script>
    <script>
      $(document).ready(function(){
        myFunction();
      });
      function myFunction() {
        $("#singl_unit_dtails").html('<div id="loader"></div><div id="pageoverlay"></div>');
        //var byear = $("#byear").val();
        var from_date = $("#from_date").val();
        var to_date = $("#to_date").val();
        var p_id = $("#p_id").val();
        var sub_id = $("#sub_id").val();
        var unt_id = $("#unt_id").val();
        
        //alert(byear);
        // alert(bmonth);
        //var dataString  = 'curnt_year=' + byear;
        $.ajax({
          type: "POST",
          url: "resco_ajax/resco_biling_ajax/all_unit_bil_dtls_tab.php",
          data: {action : "unit_bil_listdtls", p_id:p_id, sub_id:sub_id, unt_id:unt_id,from_date:from_date,to_date:to_date},
          success: function(data) {
            $('#singl_unit_dtails').html(data);
            $('#datatable').DataTable({
              "aaSorting": []
            });
          }
        });
      }
    </script>
  </body>
</html>



