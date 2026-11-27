<?php require_once('../config.php'); ?>
<?php require_once('../auth.php'); ?>
<?php $currentMonth = date('n');
$currentYear = date('Y');

if($currentMonth == 01) {
    $lastMonth = 12;
    $lastYear = $currentYear - 1;
}
else {
    $lastMonth = $currentMonth -1;
    $lastYear = $currentYear;
}

if($lastMonth < 10) {
    $lastMonth = '0' . $lastMonth;
}

$lastDayOfMonth = cal_days_in_month(CAL_GREGORIAN,$lastMonth,$lastYear);

$lastDateOfPreviousMonth = $lastYear . '-' . $lastMonth . '-' . $lastDayOfMonth;

?>

<!DOCTYPE html>

<html>

<head>

    <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



        <title>Manage Employee Salary Report Month Wise: Suryam Group</title>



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
$(document).ready(function(){             
                 $(".ofcid").hide();
                 $(".deptid").hide();
                 $('#loc_type').on('change', function() {
                   var test = $(this).val();
                   if ( test == 'office')
                     {
                       $(".ofcid").show();
                       $(".deptid").hide();
                      }     
                   else if( test == 'project' ){
                       $(".deptid").show();
                       $(".ofcid").hide();
                       }
                   else{
                      $(".ofcid").hide();
                      $(".deptid").hide();
                      }
                  });
             });    
        function showlist()
  {
    $("#suppdtls").html('<div id="loader"></div><div id="pageoverlay"></div>');
          var org_nm = $('#org_nm').val();
          var loc = $('#loc').val();
          var year = $('#yearpicker').val();
          var month = $('#monthpicker').val(); 
           var dept_id = $('#dept_id').val();
           var loc_type = $('#loc_type').val();
          //var emp = $('#emp_nm').val();
           
           $('#emp_nm').val('');
            $.ajax({
              url:"get_salary_details_monthwise.php",
              data:{orgntn:org_nm,loc:loc,year:year,month:month,dept_id:dept_id,loc_type:loc_type},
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
                            
                            <h4 class="page-header">Manage Employee Salary Month Wise</h4>
                        </div>
                    </div>
                    <div class ="row">              
                    <div class="col-lg-12">            
                        <div class="panel panel-default">               
                            <div class="panel-heading">                    
                                <div class="row">                       
                            <div class="col-lg-2">
                            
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
                                    <select name="loc_type" class="form-control" id="loc_type" onchange="showlist()">
                                       <option value="">--Select Employee Type--</option>
                                        <option value="office">Office</option>  
                                        <option value="project">Project</option>  
                                     </select>
                                </div>
                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2 ofcid">
                                             
                                             <select name="loc" class="form-control" id="loc" onchange="showlist()">
                                                    <option value="">---Select Location---</option>
<?php $result = mysqli_query($con,"SELECT * FROM `hr_location` WHERE `status`='1' ORDER BY `lname`"); 
                            
    while($fetch=mysqli_fetch_object($result))
        {?>
            <option value="<?php echo $fetch->id; ?>"><?php echo $fetch->lname; ?></option><?php    
                                            } ?>    
                                                    
                                                </select>

                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2 deptid">
                                    <select name="dept_id" class="form-control" id="dept_id" onchange="showlist()">
                                       <option value="">--Select Department--</option>
                                        <?php $resultdp = mysqli_query($con,"SELECT * FROM `hr_department` WHERE `status`='1' ORDER BY `dept_name`"); 
                                 while($fetchdp=mysqli_fetch_object($resultdp))
                                          {?>
                                           <option value="<?php echo $fetchdp->id; ?>"><?php echo $fetchdp->dept_name; ?></option><?php 
                      } ?>  
                                     </select>
                                </div>
                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                             
                                             <select name="yearpicker" class="form-control" id="yearpicker" onchange="showlist()">
                                                    

                                                    <script type="text/javascript">
                                                      for (i = new Date().getFullYear(); i > 2000; i--)
                                                       {
                                                        var selected ='';
                                                        if(i===<?php echo $lastYear;?>){selected = "selected"}
                                                         //$('#yearpicker').append($('<option />').val(i).html(i));
                                                          $("#yearpicker").append($('<option '+selected+'></option>').val(i).html(i));
                                                       }
                                                       
                                                    </script>
                                                </select>

                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                              
                                             <select name="monthpicker" class="form-control" id="monthpicker" onchange="showlist()">
                                                    
<option value="01" <?php if($lastMonth=='01'){ echo "selected";}?>>January</option>
                                                <option value="02" <?php if($lastMonth=='02'){ echo "selected";}?>>February</option>
                                                <option value="03" <?php if($lastMonth=='03'){ echo "selected";}?>>March</option>
                                                <option value="04" <?php if($lastMonth=='04'){ echo "selected";}?>>April</option>
                                                <option value="05" <?php if($lastMonth=='05'){ echo "selected";}?>>May</option>
                                                <option value="06" <?php if($lastMonth=='06'){ echo "selected";}?>>June</option>
                                                <option value="07" <?php if($lastMonth=='07'){ echo "selected";}?>>July</option>
                                                <option value="08" <?php if($lastMonth=='08'){ echo "selected";}?>>August</option>
                                                <option value="09" <?php if($lastMonth=='09'){ echo "selected";}?>>September</option>
                                                <option value="10" <?php if($lastMonth=='10'){ echo "selected";}?>>October</option>
                                                <option value="11" <?php if($lastMonth=='11'){ echo "selected";}?>>November</option>
                                                 <option value="12" <?php if($lastMonth=='12'){ echo "selected";}?>>December</option>
                                                    
                                                </select>

                    </div>
                    <div class="col-lg-2">
                            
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