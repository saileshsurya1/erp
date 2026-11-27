<!-- 
::Page Nomenclature::

# Module Name: Letter Module 
# Page Name: mng_dept.php 
# About Page: Listing page of received letter
        
# Creation By:Neha Mahana
# Creation Date: 2021-08-18

# Modification By: Neha Mahana
# Modification Date: 2021-08-20 

# Linked Page(s): 
# Database Tables: get_department.php,add_recv_letr.php

-->
<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>




<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Received Letter Details : Suryam Group</title>
  <!-- Bootstrap Core CSS -->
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
        <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
         <script src="../../js/bootstrap.min.js"></script> 
        <link rel="shortcut icon" href="images/favicon.png" />
        <!--Clock-->
        <script src="../../js/clock.js" type="text/javascript"></script>
<!-- Data tables-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css"> 
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
  <link href="../../css/startmin.css" rel="stylesheet">
<!-- // -->
<!--   <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script> -->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>

<script>
$(document).ready(function() {
   $('#pro_id').DataTable({
    pagingType: "full_numbers",
    stateSave: true
   });
} );
</script>
<script>
  if(window.history.replaceState){
    history.replaceState(null, null, window.location.href);
  }
</script>
 <style type="text/css">
   .tabs-left {
  border-bottom: none;
  border-right: 1px solid #ddd;
}

.tabs-left>li {
  float: none;
 margin:0px;
  
}

.tabs-left>li.active>a,
.tabs-left>li.active>a:hover,
.tabs-left>li.active>a:focus {
  border-bottom-color: #ddd;
  border-right-color: transparent;
  background:#f90;
  border:none;
  border-radius:0px;
  margin:0px;
}
.nav-tabs>li>a:hover {
    /* margin-right: 2px; */
    line-height: 1.42857143;
    border: 1px solid transparent;
    /* border-radius: 4px 4px 0 0; */
}
.tabs-left>li.active>a::after{content: "";
    position: absolute;
    top: 10px;
    right: -10px;
    border-top: 10px solid transparent;
  border-bottom: 10px solid transparent;
  
  border-left: 10px solid #f90;
    display: block;
    width: 0;}
 </style>

    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
               <?php require_once('../../header.php'); // include Header Portion ?>
               
               <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>
 <!--  -->
            <div id="page-wrapper">
                <div class="row">
                      <?php if(isset($delmsg)) { echo "<i style=color:#449d44;>".$delmsg."</i>"; } ?>
                      <br> 
                       
       <div class="col-lg-12">
            <h4 class="page-header">Received Letter Details</h4>
            
             <!-- Body Starts Here --> 
            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3" style="margin-bottom: 30px;">
                         <label for="orgnstn_id">Organisation</label>
                              <select name="orgnstn_id" class="form-control" id="orgnstn_id" onchange="myFunction()">
                  <option value="">--Select--</option>
                                      <?php $orgn = mysqli_query($con,"SELECT * FROM `prj_organisation` WHERE `status` = '1' ");
                 while ($roworg = mysqli_fetch_object($orgn)) {

                     echo "<option value='" . $roworg->id ."'>" . $roworg->organisation."</option>";
                  } ?>     
                                                </select>
                                              </div>
                         <span ><button onClick='javascript:location.href="add_recv_ltr.php"' class="btn btn-success btn-xs" style="font-weight: bold;margin-bottom: 8px;float: right;">ADD</button></span>

<script>
function myFunction() {
  var orgnstn_id = document.getElementById("orgnstn_id").value;
  var  dept = $('#dept').val();
  //alert(dept);
  if(orgnstn_id!="" && dept!= null)
  {
   $.ajax({
            url:"get_department.php",
            data:{orgn:orgnstn_id,dep:dept},
            type:'POST',
             success:function(response) {
            var resp = $.trim(response);
                    
  $("#bind").html(resp);
                 

     }
   });
 }

}
</script>

               
  <?php if(isset($msg)) { echo "<b style=color:green;>".$msg."</b>"; } ?>  
 
                </div>

                <div class="row">
              <div class="col-xs-2"> <!-- required for floating -->
          <!-- Nav tabs -->
          <?php
          $emplyID = array("1", "2","316","74","218");
           if (!in_array($_SESSION['ERP_SESS_ID'], $emplyID)) {  ?>
          <ul class="nav nav-tabs tabs-left sideways" >
            <?php
             $query= mysqli_query($con,"SELECT x.*, y.dept_name  FROM  recv_ltr_dtls x,hr_department y  WHERE  x.`department`= y.`id` AND x.`status`='1' Group By x.department");
            
            while($fetch=mysqli_fetch_object($query)){
                 $entered_by = $_SESSION['ERP_SESS_ID'];

$pos_qry = mysqli_query($con,"SELECT * FROM `hr_employee_service_register` WHERE `emp_name`='$entered_by'");
$pos_ft = mysqli_fetch_object($pos_qry); 

$dept_id=$pos_ft->department_id;
if($dept_id== $fetch->department){
?>

            <li class="abc" data-id="<?php echo $fetch->department;?>"><a href="" data-toggle="tab"><?php echo $fetch->dept_name;?></a></li>
              <?php  } } ?>

                 
          </ul>
      <?php } else{ ?>
        <ul class="nav nav-tabs tabs-left sideways" >
            <?php
             $query= mysqli_query($con,"SELECT x.*, y.dept_name  FROM  recv_ltr_dtls x,hr_department y  WHERE  x.`department`= y.`id` AND x.`status`='1' Group By x.department");
            
            while($fetch=mysqli_fetch_object($query)){?>
            <li class="abc" data-id="<?php echo $fetch->department;?>"><a href="" data-toggle="tab"><?php echo $fetch->dept_name;?></a></li>
              <?php  }  ?>

                 
          </ul>
      <?php } ?>
        </div>

          <div class="col-lg-10" >
                  
            

<script>

   $(document).ready(function() { 
       $(".abc").click(function() { 
     var  dept = $(this).data('id');
     var orgnstn_id=$("#orgnstn_id").val();
     if(dept== '' || orgnstn_id == ''){

            alert("Please Select Organisation/dept Type");

            $("#dept").val('');
           }
          else {
         $.ajax({
            url:"get_department.php",
            data:{dep:dept,orgn:orgnstn_id},
            type:'POST',
             success:function(response) {
            var resp = $.trim(response);
                    
  $("#bind").html(resp);
                 

     }
   });
       }
       });
     });
</script>

   <!-- /.panel-heading -->
              <div  id="bind">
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

    </body>
}
</html>
