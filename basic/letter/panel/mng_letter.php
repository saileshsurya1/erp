<!-- 
::Page Nomenclature::

# Module Name: Letter Module <Module name for which is it used>
# Page Name: mng_letter.php <self page name>
# About Page:listing page This page is used for product add page.
        
# Creation By:Neha Mahana<who created the page>
# Creation Date: 2021-08-02 <page creation date>

# Modification By: Neha Mahana <who recently modified this page>
# Modification Date: 2021-08-09 <page modification date>

# Linked Page(s): add.php, mno.php <pages name that link with this page>
# Database Tables: tbl_abc, tbl_xyz, tbl_mno <tables name that link with this page>

-->
<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>


<?php
  if(isset($_GET['ltr_id'])) // Status query
  {
    $id = $_GET['ltr_id'];
    $ltr_st = $_GET['ltr_st'];
       //$letter_by = $_SESSION['ERP_SESS_ID'];
    $del="UPDATE `ltr_details` SET `letter_status`='$ltr_st'  WHERE `id`=".$id;
    $delsql = mysqli_query($con , $del);
    if($delsql) {

     $delmsg="Letter Status updated Successfully."; ?>

<script type="text/javascript">
    window.setTimeout(function () { 
        window.location = 'mng_letter.php';
    }, 1000); 
  
  </script>

     <?php
      }
  }
?>

<?php
  if(isset($_GET['otr_ltr_id'])) // Status query
  {
    $id = $_GET['otr_ltr_id'];
    $ltr_st = $_GET['otr_ltr_st'];
       $letter_by = $_SESSION['ERP_SESS_ID'];
    $del="UPDATE `ltr_other_details` SET `letter_status`='$ltr_st',`letter_by`='$letter_by' WHERE `id`=".$id;
    $delsql = mysqli_query($con , $del);
    if($delsql) {

     $delmsg="Letter Status updated Successfully."; ?>

<script type="text/javascript">
    window.setTimeout(function () { 
        window.location = 'mng_letter.php';
    }, 1000); 
  
  </script>

     <?php
      }
  }
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Manage Letter Details : Suryam Group</title>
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
  if(window.history.replaceState){
    history.replaceState(null, null, window.location.href);
  }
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
                      <?php if(isset($delmsg)) { echo "<i style=color:#449d44;>".$delmsg."</i>"; } ?> 
       <div class="col-lg-12">
           
                        <h4 class="page-header">Manage Letter Details</h4>
                      
                </div>
                                           <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3" style="margin-bottom: 30px;">
                                              <label for="orgnstn_id">Organisation</label>
                                             <select name="orgnstn_id" class="form-control" id="orgnstn_id" >

                                                    <option value="">--Select--</option>

                                                   <?php $orgn = mysqli_query($con,"SELECT * FROM `prj_organisation` WHERE `status` = '1' ");
                 while ($roworg = mysqli_fetch_object($orgn)) { 
                     echo "<option value='" . $roworg->id ."'>" . $roworg->organisation."</option>";
                  } ?>     
                                                </select>

                            </div>

                             <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3" style="margin-bottom: 30px;">
                                             <label for="letter_type">Letter Type</label>
                                   <select name="letter_type" class="form-control" id="letter_type">
                                          <option value="">--Select--</option>  
                                            <option value="Issued">Issued</option> 
                                          <option value="Received">Received</option> 
                                    </select>
                            </div>
                             <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3" style="margin-bottom: 30px;">
                                           
                                     <label for="dept">Department</label>
         <select name="dept" class="form-control" id="dept">
               
                                                    <option value="">--Select--</option>

                                                   <?php $dept_qry = mysqli_query($con,"SELECT * FROM `hr_department` WHERE `status` = '1' ");
                                while ($dept_ft = mysqli_fetch_object($dept_qry)) { 
                                 echo "<option value='" . $dept_ft->id ."'>" . $dept_ft->dept_name."</option>";
                                         } ?>     
                                                </select>
                            </div>
  <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3" id="refresh" style="margin-bottom: 30px;">
                  <span ><button  type="button"  onClick='javascript:location.href="mng_letter.php"' class="btn btn-primary btn-xs" style="font-weight: bold;">Refresh</button></span>
                        </div>
                         
<script>
   $(document).ready(function(){
             // $('#dept').css("pointer-events","none"); 
             $("#refresh").hide();
            $('#dept').change(function(){
              $("#refresh").show();
                  $("#orgnstn_id").css("pointer-events","none");
                $("#letter_type").css("pointer-events","none");
              });

});
</script>

<!--     <script>
       $(document).ready(function(){
             // $('#dept').css("pointer-events","none"); 
             $("#refresh").hide();
            $('#dept').change(function(){
             var orgn = $('#orgnstn_id').val();
              var letter = $('#letter_type').val();
              $("#refresh").show();
                 $('#orgnstn_id option[value=orgn]').attr('selected','selected');
               $('#orgnstn_id option:not(:selected)').attr('disabled', 'true');
                $('#orgnstn_id').attr('disabled','true');
                 
              $('#letter_type option[value=letter]').attr('selected','selected');
                 $('#letter_type option:not(:selected)').attr('disabled', 'true');
                $('#letter_type').attr('disabled','true');
             });

});
</script> -->
     <!-- /.row -->
                <div class="row">
                 

                  <span ><button onClick='javascript:location.href="add_letter.php"' class="btn btn-success btn-xs" style="font-weight: bold;margin-bottom: 8px;float: right;">ADD LETTER</button></span>


                <!-- Body Starts Here --> 
  <?php if(isset($msg)) { echo "<b style=color:green;>".$msg."</b>"; } ?>  

                    <div class="col-lg-12" >
                  
 
<script>
   $(document).ready(function() { 
       $("#dept").change(function() { 
     //alert ('dept');
     var  orgnstn_id = $("#orgnstn_id").val();
           var  letter_type = $("#letter_type").val();
           //alert('letter_type');
            var  dept = $("#dept").val();
              
     if(orgnstn_id == '' || letter_type== ''){

            alert("Please Select Organisation/dept Type");

            $("#dept").val('');
           }
         else {

  if(dept == '11'){
                //echo (dept);
                   $.ajax({
                   url:"get_hr_letr.php",
                   data:{org:orgnstn_id,ltr_typ:letter_type,dep:dept},
                   type:'POST',
                   success:function(response) {
                   var resp = $.trim(response);
                    
  $("#bind").html(resp)
                 

                    }
                  });

  }

       else {

                   $.ajax({
                   url:"get_otr_letr.php",
                   data:{org:orgnstn_id,ltr_typ:letter_type,dep:dept},
                   type:'POST',
                   success:function(response) {
                   var resp = $.trim(response);
                    
  $("#bind").html(resp)
                    }
                  });
  }
   }
            }); 
            });                
   </script>

     


                   
                            <!-- /.panel-heading -->
                            <div class="panel-body" id="bind">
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
