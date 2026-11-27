<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
  <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">

      <title>Village Assign Report : Suryam Group</title>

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

      <!-- jQuery -->
      <script src="../../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../../js/bootstrap.min.js"></script>
      
      <link rel="shortcut icon" href="../images/favicon.png">
      <!--Clock-->
      <script src="../../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
    <!-- jQuery -->

      <link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

      <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous">
        
      </script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
    
    <!-- Custom CSS -->
      <link href="../../css/startmin.css" rel="stylesheet">



     <script>
   $(function () {
    $('#datetimepicker1,#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});
    $('#prjct').selectize();
  });
</script>
  </head>


  <script>
    $(document).ready(function() {
        $("#prjct").change(function() { 
           $("#pend").val('');
          var p_id = $(this).val();
          if(p_id != "") {
              $.ajax({
                url:"getasignsub.php",
                data:{prid:p_id},
                type:'POST',
                success:function(response) {
                    var resp = $.trim(response);
                    $("#sprjct").html(resp);
                }
              });
          } else {
              $("#sprjct").html("<p>NO RECORDS FOUND</p>");
          }
        });
    });
</script>


 <script>
    $(document).ready(function() {
        $("#sprjct").change(function() {
          $("#pend").val('');
        $("#mat_dtls").html('<div id="loader"></div><div id="pageoverlay"></div>'); 
          var p_id = $('#prjct').val();
          var sp_id = $(this).val();

          if(sp_id != "") {
              $.ajax({
                url:"get_villageassign.php",
                data:{prid:p_id,sprid:sp_id},
                type:'POST',
                success:function(response) {
                    var resp = $.trim(response);
                    $("#mat_dtls").html(resp);
                }
              });
          } else {
              $("#mat_dtls").html("<p>NO RECORDS FOUND</p>");
          }
        });
    });
</script>

 <script>
    $(document).ready(function() {
        $("#sprjct").change(function() {
        $("#mat_dtls").html('<div id="loader"></div><div id="pageoverlay"></div>'); 
          var p_id = $('#prjct').val();


          var sp_id = $(this).val();

          if(sp_id != "") {
              $.ajax({
                url:"getvillagebm.php",
                data:{prid:p_id,sprid:sp_id},
                type:'POST',
                success:function(response) {
                    var resp = $.trim(response);
                    $("#bms").html(resp);
                }
              });
          } else {
              $("#bms").html("<p>NO RECORDS FOUND</p>");
          }
        });
    });
</script>



 <script>
    $(document).ready(function() {
        $("#bms").change(function() {
        $("#pend").val('');
        $("#mat_dtls").html('<div id="loader"></div><div id="pageoverlay"></div>'); 
          var p_id = $('#prjct').val();
          var sp_id = $('#sprjct').val();
          var bms = $('#bms').val();

          if(sp_id != "") {
              $.ajax({
                url:"get_villageassign.php",
                data:{prid:p_id,sprid:sp_id,bm:bms},
                type:'POST',
                success:function(response) {
                    var resp = $.trim(response);
                    $("#mat_dtls").html(resp);
                }
              });
          }else {
              $("#mat_dtls").html("<p>NO RECORDS FOUND</p>");
          }
        });
    });


</script>

 <script>
    $(document).ready(function() {
        $("#pend").change(function() {
        $("#mat_dtls").html('<div id="loader"></div><div id="pageoverlay"></div>'); 
          var p_id = $('#prjct').val();
           var pend = $('#pend').val();
          var sp_id = $('#sprjct').val();
          var bms = $('#bms').val();

          if(sp_id != "") {
              $.ajax({
                url:"get_pendvillageassign.php",
                data:{prid:p_id,sprid:sp_id,bm:bms},
                type:'POST',
                success:function(response) {
                    var resp = $.trim(response);
                    $("#mat_dtls").html(resp);
                }
              });
          }else {
              $("#mat_dtls").html("<p>NO RECORDS FOUND</p>");
              $("#pend").val('');
          }
        });
    });


</script>


    <body>
 <?php include("../../includes/loader.php"); ?>
        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               
           <?php require_once('../../header.php'); // include Header Portion ?>
                 
           <?php require_once('../../menu.php'); // include Menu Portion ?>    
            </nav>


<div id="page-wrapper">
        <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">Village Assign Report</h4>
           
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
         
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
          
             <div class="col-lg-12">
            <div class="panel panel-default">
              <div class="panel-heading" style="padding-bottom:0px;">
                <div class="row" style="margin-bottom: 10px;">
                  <div class="col-lg-5">
                    <div class="col-lg-6" style="padding-left:0px;">
                   <select name="prjct" id="prjct" class="form-control">
                    <option value="">Select Project</option>
                    <?php 
                      $prjqry = mysqli_query($con,"SELECT * FROM prj_project WHERE status = '1'");
                        while($ftprj = mysqli_fetch_object($prjqry)){
                          echo "<option value=".$ftprj->id.">".$ftprj->pname."</option>";
                        }
                      ?>
                  </select>
                       
                    </div>
                   
                  
                    <div class="col-lg-6"  style="padding-left:0px;">
                      <?php if(isset($_GET['spid'])){?>
                     <select name="sprjct" id="sprjct" class="form-control">
                    <?php 
                       $prj = $_GET['pid'];
                       $sql = "SELECT * FROM `prj_subproject` WHERE `pid` = $prj AND status='1'";
                      $res = mysqli_query($con, $sql);
                      if(mysqli_num_rows($res) > 0) {
                     
                      while($row = mysqli_fetch_object($res)) {
                      echo "<option value='".$row->id."'>".$row->spname."</option>";
                        }
                      } 
                     ?>
                  </select>

                    <?php  } else{?>
                      <select name="sprjct" id="sprjct" class="form-control">
                         <option value="">Select Subproject</option>
                      </select>

                    <?php } ?>
                    </div>

                 
                  </div>
                   <div class="col-lg-2"  style="padding-left:0px;">

                    <?php if(isset($_GET['spid'])){?>

                     <select name="bms" id="bms" class="form-control">
                     <?php
                  
                      $prid = $_GET['pid'];
                      $sql = "SELECT * from `prj_sub_bms` where `project_id`=$prid   AND bms_type = 'Work'  ";
                      $res = mysqli_query($con, $sql);
                      if(mysqli_num_rows($res) > 0) {
                        echo "<option value=''>Select BM</option>";
                        while($row = mysqli_fetch_object($res)) {
                          echo "<option value='".$row->id."'>".$row->sub_bms."</option>";
                          }
                         }
               
                      ?>
                    </select>

                    <?php } else{?>

                      <select name="bms" id="bms" class="form-control">
                      <option value="">Select BM</option>
                     </select>

                    <?php } ?>
                    </div>

                     <div class="col-lg-2"  style="padding-left:0px;">
                      <select name="pend" id="pend" class="form-control">
                      <option value="">Select Option</option>
                      <option value="pending">Pending</option>
                     </select> 
                    </div>
                   <div class="col-lg-3"  style="padding-left:0px;">
                  
                      <div class="col-lg-4" align="right">
                        <button type="submit" class="btn btn-warning" style="font-weight:600" onclick="downloadExcelPrint('excel')">Excel</button>
                      </div>
                      <div class="col-lg-3" align="right">
                        <button onclick="downloadExcelPrint('print')" class="btn btn-primary" style="font-weight:600">Print</button>
                      </div>
                    </div>

                </div>
              </div>
         <div class="panel-body" id="mat_dtls">
         <div class="panel panel-info"  id="salesreport_table">
        
                </div>
              </div>
            </div>
          </div>

         <!-- //Body Ends Here -->      
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
          <?php require_once('../../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

        <script>
          
    function downloadExcelPrint(getval)
          {
          var p_id = $('#prjct').val();
          var sp_id = $('#sprjct').val();
           var bms = $('#bms').val();
          // alert(organization);
             $.ajax({
            type: "POST",
            url: "downloadExcelPrint.php",
            data:{prid:p_id,sprid:sp_id,bm:bms,getvaltype:getval},
            success: function (result) 
            {
              if (getval=='excel') 
              {
                // window.open('data:application/vnd.ms-excel,' +  encodeURIComponent(result));
                var a = document.createElement('a');
                    var data_type = "data:application/vnd.ms-excel,"+  encodeURIComponent(result);
                  a.href = data_type;
                  a.download = "villageasign.xls";
                  a.click();
              }


        if (getval=='print')
              {
                    var hdng="Village Report";      

               
                  var newWin=window.open('', '_blank', 'width=300,height=300');
                  newWin.document.open();
                  newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;width: 60%;} .noprint, .dataTables_length, .dataTables_filter, .dataTables_paginate, .dataTables_info{display:none;}</style><body onload="window.print()"><table width="60%" class="table table-hover table-bordered"><tr><td align="center"><strong>'+hdng+'</strong></td></tr></table>'+result+'</body></html>');
                  newWin.document.close();
              }
             
            
            }
        });
      }

        </script>


    </body>
</html>