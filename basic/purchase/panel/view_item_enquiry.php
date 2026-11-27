<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
    if(isset($_GET['del_id'])) // Delete query
    {
    $id = $_GET['id'];
    $del="UPDATE `prj_item_enq` SET `status`='0' WHERE `id`=".$id;

    $delsql = mysqli_query($con , $del);
    if($delsql) { $delmsg="Item Deleted Successfully."; }
    }
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Item Enquiry Details: Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">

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

        <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
        
        <link rel="shortcut icon" href="images/favicon.png" />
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
      $('#matid').selectize({
          sortField: 'text'
      });
  });
</script>

<script>
    $(document).ready(function() {
      $("#project_name").change(function() { 
        var p_id = $(this).val();
        if(p_id != "") {
          $.ajax({
            url:"getrfq.php",
            data:{prid:p_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#rfq_no").html(resp);
            }
          });
        }
      });
    });
</script>

<script>
    $(document).ready(function() {
      $("#matid").change(function() { 
        var mat_id = $("#matid").val();
        if(mat_id != "") {
          $.ajax({
            url:"get_item_details.php",
            data:{mid:mat_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#item_detail").html(resp);
            }
          });
        }
      });
    });
</script>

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
                        <h5 class="page-header" style="color: brown;">ITEM DETAILS</h5>
                    </div>
                    <!-- /.col-lg-12 -->
                    <span style="float:right;">
                      <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
                    </span>
                </div>
                <div class="col-lg-12">
                    <span>
                        <button onclick="javascript:location.href=&quot;enquiry_item.php&quot;" class="btn btn-success btn-xs" style="font-weight: bold;">ADD NEW ITEM</button> 
                    </span>
                </div>

            <div class="col-lg-12" style="margin-top: 30px;">
                <div class="col-lg-3">
                    <div class="form-group">
                        <label for="matid">Material Name</label>
                        <?php
                            $mat = "SELECT * FROM `prj_material` WHERE `status`= '1'";
                            $ftchmat = mysqli_query($con,$mat); 
                        ?>
                        <select name="matid" id="matid" class="form-control">
                            <option value="">Select Material</option>
                            <?php while ($rowm = mysqli_fetch_array($ftchmat)) { ?>
                            <?php echo "<option value='" . $rowm['id'] ."'>" . $rowm['material_name']."</option>";
                            } ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="col-lg-12 item_detail" id="item_detail"></div>
          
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

    </body>
</html>
