<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>



<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Monthly Summary :" ;} ?> : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        

        <!-- Morris Charts CSS -->
        <link href="../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
    
     <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
    
    <link rel="shortcut icon" href="../images/favicon.png" />
    
<!-- Calendar Date Picker-->
<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

     

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">


<!-- //Calendar -->
<!-- Used For Auto Typing Search -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />    
<!-- // Used For Auto Typing Search-->    
         <!-- Data tables-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<link href="../css/startmin.css" rel="stylesheet">
<!-- // -->

<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>

<script>

  $(function () {

      $('.datetimepicker1').datetimepicker({format:'YYYY-MM-DD'});
      //$('#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});

    });
</script>

    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               
         <?php require_once('../header.php'); // include Header Portion ?>
               
         <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
                <!-- /.row -->
        <div class="row">
                    <div class="col-lg-12">

                        <h4 class="page-header" style="text-align: center;"><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "MONTHLY SUMMARY:" ;} ?></h4>
            <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page.</span>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
                 
                
                <div class="row">
                <!-- Body Starts Here -->  
        <!-- <span style="float:right;">
          <button onClick='javascript:location.href="mytask.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">MY TASK</button>
        </span>  -->

        <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                  
                      <script>
        $(document).ready(function(){
            $('#organisation').change(function(){
                var org = $(this).val();
                $('#orrg').val(org);
                //alert(org);
                if(org != ''){
                    $.ajax({
                        url:'check_sub.php',
                        data:{org_id:org},
                        type:'POST',
                        success:function(bat){
                            var sd = $.trim(bat);
                            //alert(sd);
                            $('#ssd').html(sd);
                        }

                    });
                }
            });

            
        });
    </script>
                   <script>
        $(document).ready(function(){
           // $('#organisation').change(function(){
           //      var org1 = $(this).val();
           // });
            $('#submitdt').click(function(){
                var frmdate1 = $('#frmdate').val();
                 var todate1 = $('#todate').val();
                  var org1 = $('#orrg').val();
                  //alert(org_id);
                if(frmdate1 != '' || todate1 != ''){
                    $.ajax({
                        url:'check_sub.php',
                        data:{frmdate:frmdate1,todate:todate1,org_id:org1},
                        type:'POST',
                        success:function(bata){
                            var sdk = $.trim(bata);
                            //alert(sd);
                            $('#ssd').html(sdk);
                        }

                    });
                }
            });

            
        });
    </script>
                      <div class="col-lg-12">
                            <div class="col-lg-4">
                    <div class="form-group">
                        <label for="amount">ORGANISATION</label>
                      <select class="form-control" name="organisation" id="organisation">
                        <option value="">SELECT ORGANISATION</option>
                          <?php
                          $sql_org = mysqli_query($con,"SELECT id,organisation FROM prj_organisation");
                          while($fetch_org = mysqli_fetch_object($sql_org)){ ?>
                            <option value="<?php echo $fetch_org->id;?>"><?php echo $fetch_org->organisation;?></option>

                         <?php }
                          ?>

                      </select>
                      <input type="hidden" name="orrg" id="orrg">
                    </div>
                  </div>
                      
                    
                    <div class="col-lg-3">
                    <div class="form-group">
                        <label for="amount">FROM DATE</label>
                        <div class='input-group datetimepicker1' id='datepicker1'> 
                    <input type="text" name="frmdate" id="frmdate" placeholder="From Date" class="form-control" autocomplete="off"  placeholder="From Date" value="<?php echo date('Y-m-01');?>">  
                    <span class="input-group-addon">                          
                    <span class="glyphicon glyphicon-calendar"></span>                        
                    </span>               
                    </div>
                     
                    </div>
                  </div>
                    <div class="col-lg-3">
                    <div class="form-group">
                        <label for="amount">TO DATE</label>
                        <div class='input-group datetimepicker1' id='datepicker2'> 
                    <input type="text" name="todate" id="todate" placeholder="To Date" class="form-control" autocomplete="off" value="<?php echo date('Y-m-d');?>">  
                    <span class="input-group-addon">                          
                    <span class="glyphicon glyphicon-calendar"></span>                        
                    </span>               
                    </div>
                     
                    </div>
                    
                  </div>
                   <div class="col-lg-2" style="padding-top: 10px;">    
                    <input name="submitd" id="submitdt" type="button" value="Search" class="btn btn-success btn-xs"/>      
                    </div> 
                 
                  <?php if(isset($_REQUEST['frmdate'])){ ?>   
                  <span>  
                           
                    <button onClick='location.href="collection_report.php"' class="btn btn-primary btn-xs">Refresh</button> 
                    </span> 
                  <?php } ?>
                 </div>
                
                  <div class="col-lg-12" id="ssd">
                   
                    
                  </div>
                  
                 
                    
                
        
        <p style="padding-top:20px;">&nbsp;</p>
              
         <!-- //Body Ends Here -->      
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

    </body>
</html>
