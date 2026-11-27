<?php 
//require_once('../../auth.php');
//require_once('../../authadmin.php'); // Set This Page For Only Admin Accessible
require_once('../../config.php'); ?>

<?php 
  /*include "dbFunctions_1.php";
  $db = new Dbfunctions($con);*/
  $empid = $_SESSION['ERP_SESS_ID']; 
?>

<!-- 
   ::Page Nomenclature::
   
   # Module Name: RESCO Module <Module name for which is it used>
   # Page Name: unit_bill_list.php <self page name>
   # About Page: Show UNIT BILL list 
           
   # Creation By: PUJA VERMA <who created the page>
   # Creation Date: 2023-01-18 <page creation date>
   # Linked Page(s): unt_billist_dtls.php
   # Database Tables: resco_unitwise_calcultn, prj_project,prj_subproject,resco_unitbill
  -->
<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Units Bill List : Suryam Group</title>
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
          $('#module').selectize({
            sortField: 'text'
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
              <h4 class="page-header mark alert-success p-3" ><strong>Units Bill List :</strong></h4>
              <!--<<<<- Filter - CONDITION->>>>-->
              <?php
                $year = date("Y");
                $month = date("m"); 
                
              ?>
              <!--<<< Export PDF/Excel >>>-->
            </div>              
            <!-- //.col-lg-12 -->                               
          </div>
          <!-- //.row -->

          <form name='search' style="display: none;">  
            <div class="row"> 
              <div class="col-lg-12">
                <!-- From Date -->
                <div class="col-lg-2">
                  <label for="datepicker1"><b>Year :</b></label>  
                  <div class='input-group'>
                    <input type="text" name="byear" id="byear" class="form-control" autocomplete="off" placeholder="YYYY" value="<?php echo $year; ?>" onblur="myFunction()">
                  </div>
                </div>
                <!-- To Date -->
                <div class="col-lg-2"> 
                  <label for="datepicker2"><b>Month :</b></label>
                  <div class='input-group'> 
                    <input type="text" name="bmonth" id="bmonth" class="form-control" autocomplete="off" placeholder="MM" value="<?php echo $month; ?>" onblur="myFunction()">
                  </div>
                </div>
                <!-- Search  -->
                <!-- Refresh -->
                <div class="col-lg-1" style="padding-top: 20px;"> 
                  <label for="Refresh"><b></b></label> 
                  <a href="unit_bill_list.php" type="submit" class="btn btn-info btn-md" style="text-decoration:none;border-radius: 3rem;"><span class = "fa fa-refresh red-color"><span>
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
                <div class="panel-heading" style="height:0px;">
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
                </div><!-- /.panel-heading -->
                <div class="panel-body">
                  <div class="table-responsive" id="resultDetails">
                    <!-- <table class="table table-bordered w-100 dataTable no-footer" role="grid" id="datatable" border='1' style="white-space: nowrap;"> -->
                    
                  </div>         <!-- //.table-responsive -->
                </div>          <!-- //.panel-body -->
              </div>           <!-- //.panel -->
            </div>            <!-- //.Body Ends Here -->      
          </div><!-- //.row -->
        </section>
      </div> <!-- //.page-wrapper -->
      <?php require_once('../../footer.php'); ?>
    </div>              
    <!-- //.wrapper -->
    <!-- Metis Menu Plugin JavaScript -->  
    <script src="../../js/metisMenu.min.js"></script>
    <!-- Custom Theme JavaScript -->      
    <script src="../../js/startmin.js"></script>
    <script>
      $(document).ready(function(){
        myFunction();
      });
      function myFunction() {
        $("#resultDetails").html('<div id="loader"></div><div id="pageoverlay"></div>');
        /*var byear = $("#byear").val();
        var bmonth = $("#bmonth").val();*/
        // alert(byear);
        // alert(bmonth);
        //$("#tabid").val(intValue);
        //var dataString  = 'byear=' + byear + '&bmonth=' + bmonth;
        $.ajax({
          type: "POST",
          url: "resco_ajax/resco_biling_ajax/all_unit_bil_dtls_tab.php",
          //data: dataString,
          //data: { action : "unit_bil_list", byear:byear, bmonth:bmonth},
          data: { action : "unit_bil_list" },
          success: function(data) {
            $('#resultDetails').html(data);
            $('#datatable').DataTable({
              "aaSorting": []
            });
          }
        });
      }
    </script>
  </body>
</html>



