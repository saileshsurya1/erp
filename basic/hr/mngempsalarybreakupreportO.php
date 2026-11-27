<?php require_once('../config.php'); ?>
<?php require_once('../auth.php'); ?>


<!DOCTYPE html>

<html>

<head>

    <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



        <title>Manage Employee Salary Breakup Report: Suryam Group</title>



        <!-- Bootstrap Core CSS -->

        <link href="../css/bootstrap.min.css" rel="stylesheet">



        <!-- MetisMenu CSS -->

        <link href="../css/metisMenu.min.css" rel="stylesheet">



        <!-- Timeline CSS -->

        <link href="../css/timeline.css" rel="stylesheet">



        <!-- Custom CSS -->

        <link href="../css/startmin.css" rel="stylesheet">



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

        <script src="../js/bootstrap.min.js"></script>

        

        <link rel="shortcut icon" href="../images/favicon.png" />

<!--Clock-->

<script src="../js/clock.js" type="text/javascript"></script>

<!--//Clock-->

<script>

$(document).ready(function() { 

  startclock ();
  showlist();
})

</script>
<script>    
        function showlist()
  {
    $("#suppdtls").html('<div id="loader"></div><div id="pageoverlay"></div>');
          var org_nm = $('#org_nm').val();
          var loc = $('#loc').val();
          
          var emp = $('#emp_nm').val();
            
           $('#emp_nm').val('');
            $.ajax({
              url:"get_salary_breakup_details.php",
              data:{orgntn:org_nm,loc:loc},
              type:'POST',
              success:function(response) {
                  var resp = $.trim(response);                  
                  $("#suppdtls").html(resp);
              }
            });
                    
        } 
        
         
        
</script>

</head>

<body>
    <?php include("../includes/loader.php"); ?>
    <div id="wrapper">

    <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">

               

               <?php require_once('../header.php'); // include Header Portion ?>

               

               <?php require_once('../menu.php'); // include Menu Portion ?>

              

            </nav>

        <div id="page-wrapper">

            <div class="row">

                    <div class="col-lg-12">                            
                            
                            <h4 class="page-header">Manage Employee Salary Breakup Report</h4>
                        </div>
                    </div>
                    <div class ="row">              
                    <div class="col-lg-12">            
                        <div class="panel panel-default">               
                            <div class="panel-heading">                    
                                <div class="row">                       
                            <div class="col-lg-3">
                            
                                <select name="org_nm" id="org_nm" class="form-control" onchange="showlist()">
                                                    <option value="">--Select Organisation--</option>
                                        <?php 
                                            $sqll = mysqli_query($con,"select * from `prj_organisation` where status='1'") or die(mysqli_error($con));
                                            while($rr = mysqli_fetch_object($sqll)){
                                                $ids = $rr->id;
                                                $organisation = $rr->organisation;
                                                ?><option value="<?php echo $ids; ?>"><?php echo $organisation; ?></option><?php    
                                            } ?>            
                                                    
                                </select>
                     
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                             
                                             <select name="loc" class="form-control" id="loc" onchange="showlist()">
                                                    <option value="">---Select Location---</option>
<?php $result = mysqli_query($con,"SELECT * FROM `hr_location` WHERE `status`='1' ORDER BY `lname`"); 
                            
    while($fetch=mysqli_fetch_object($result))
        {?>
            <option value="<?php echo $fetch->id; ?>"><?php echo $fetch->lname; ?></option><?php    
                                            } ?>    
                                                    
                                                </select>

                    </div>
                            
                    
                    <div class="col-lg-3">
                            
                                <input type="text" name="emp_nm" id="emp_nm" class="form-control" placeholder="Search by Employee Name" />
                                                    
                     
                            </div>
                    
                    

                    <!-- /.col-lg-12 -->
</div>
</div>
<div class="panel-body">
     
  <form name="form" method="POST" class="forms-sample">

            <div class="panel panel-info" id="suppdtls"></div>
         </form></div>
</div>
</div>
</div>                  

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