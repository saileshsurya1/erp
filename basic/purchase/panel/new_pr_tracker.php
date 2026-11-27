<?php require_once('../../auth.php'); ?>
 <!-- ../authadmin.php Set This Page For Only Admin Accessible --> 
<?php require_once('../../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>PR Tracker Report: Suryam Group</title>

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
    $(document).ready(function() {
      $("#pr_type").change(function() { 
        var pr_type = $(this).val();
        //alert(pr_type);
        if(pr_type != "") {
        //alert(pr_type);
          $.ajax({
            url:"new_util.php",
            data:{pr_type:pr_type},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#supplier_detail").html(resp);
            }
          });
        }
      });
    });
</script>
<script>
    $(document).ready(function() {
        $("#pr_type").change(function() { 

          var pr_type = $(this).val();
          if(pr_type != "") {
              $.ajax({
              url:"get_emp_id.php",
              data:{pr_type:pr_type},
              type:'POST',
              success:function(response) {
                  var resp = $.trim(response);
                  $("#emp_id").html(resp);
                }
              });
          } 
        });
    });
</script>
<script>
    $(document).ready(function() {
        $("#emp_id").change(function() { 

          var emp_id = $(this).val();
          
          if(emp_id != "") {
            var pr_type = $('#pr_type').val();
              $.ajax({
              url:"new_util.php",
              data:{emp_id:emp_id,pr_type:pr_type},
              type:'POST',
              success:function(response) {
                  var resp = $.trim(response);
                  $("#supplier_detail").html(resp);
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
                <h4 class="page-header">PR Tracker Report</h4>
            </div>
                    <!-- /.col-lg-12 -->
            <div class="col-lg-12 col-md-12 col-sm-12">
                <form name="form" method="get" onsubmit="return valid_form();">
                  <div class="form-row">
                     <div class="form-group col-xs-12 col-sm-6 col-md-6 col-lg-3">
                        <label for="matid">Select PR Type</label>
                        <select name="pr_type" id="pr_type" class="form-control">
                            <option value="">Select PR Type</option>
                            <option value="EPC">EPC</option>
                            <option value="CMC">CMC</option>
                            <option value="RESCOCMC">RESCO CMC</option>
                            <option value="ASSETS">ASSETS</option>
                         </select>
                     </div>

                     <div class="form-group col-xs-12 col-sm-6 col-md-6 col-lg-3">
                        <label for="matid">Request By</label>
                        <?php if(isset($_GET['emp_id'])){?>
                        <select name="emp_id" id="emp_id" class="form-control">
                        <?php 
                        //$prj = $_GET['pid'];
                        $sql = "SELECT id,fullname FROM mstr_emp WHERE `status`='1'";
                        $res = mysqli_query($con, $sql);
                        if(mysqli_num_rows($res) > 0) {

                        while($row = mysqli_fetch_object($res)) {
                        echo "<option value='".$row->id."'>".$row->fullname."</option>";
                        }
                        } 
                        ?>
                        <?php  } else{?>
                        <select name="emp_id" id="emp_id" class="form-control">
                            <option value="">--Select Request By--</option>
                        </select>

                        <?php } ?>
                     </div>
                      <div class="form-group col-xs-12 col-sm-6 col-lg-6 text-right">
                        <div style="margin-top: 23px;">
                           <a href="new_pr_tracker.php" type="button" class="btn btn-info"><span class = "glyphicon glyphicon-refresh"><span></a>
                        </div>
                      </div>
                    </div>
                </form>
            </div>
        </div>
         
                <!-- /.row -->
        
         
            
          <!-- /.panel-heading -->
          <div class="row" id="supplier_detail">
          </div>
          
         </div>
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
    $('#emp_id').select2();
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
