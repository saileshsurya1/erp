<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include_once("mpdf/mpdf/mpdf.php"); ?>
<?php
if(isset($_GET['id'])) // Fetch query w.r.t id 
{
$id = $_GET['id'];
$query= mysqli_query($con,"SELECT x.*, y.fullname as letr_by_nm,z.dept_name,p.organisation as o_nm,(select y.fullname from mstr_emp y WHERE y.id = x.dept_head) as dept_hd_nm,(select y.fullname from mstr_emp y WHERE y.id = x.signing_auth) as s_nme FROM ltr_project_details x,mstr_emp y,hr_department z,prj_organisation p WHERE y.id = x.letter_by AND x.department = z.id and x.organisation=p.id  and x.status='1' and x.id=".$id);


 $fetch = mysqli_fetch_object($query);
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">       

        <title>View Details : Suryam Group</title>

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
   
    
    <link rel="shortcut icon" href="images/favicon.png" />
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<script>
$(document).ready(function() { 
  startclock ();
})
</script>
<style>
  p {
    margin: 0 0 1px;
}
  </style>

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
                        <h4 class="page-header"></h4>
<!-- <span style="float:right;">
      <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
</span>  -->
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
  
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
      <!--   <span style="float:right;">
          <button onClick='javascript:location.href="mng_letter.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
        </span> -->
        <span style="float:right;">
      <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>

</span> 
                <fieldset>
                      <div>
                       <label for="ref" style="padding-left:9%;">Ref No: </label>
                                  <?php echo $fetch->letter_no; ?>
                        <b style="padding-left:40%">Date: <?php echo date("Y-m-d");?></b>
                    </div>
                      <br><br> 
                   
                   <div class="col-lg-12" style="padding-left:8%;">
                    <div class="col-lg-6">              
                    <div class="form-group">
                      <b>To, </b><br>
                      
                      <?php echo htmlspecialchars_decode($fetch->letter_to); ?><br>
                      <?php if($fetch->subject!= ""){ ?>
                       <label for="subject">Subject: </label>
                      <?php echo $fetch->subject;?><br>
                        <?php
                      }
                        ?>
                        <?php if($fetch->reference!= ""){ ?>
                       <label for="ref">Reference: </label>
                      <?php echo $fetch->reference; ?><br>
                        <?php
                      }
                        ?>
                         <?php if($fetch->kind_attention!= ""){ ?>
                       <label for="king_atten">Kind Attention: </label>
                      <?php echo $fetch->kind_attention; ?><br><br>
                        <?php
                      }
                        ?>
                     
                                   
                      
                    <h4 style="padding-left:40%;"><b><u> <?php if($fetch->through_proper_channel!= ""){ ?>
                      <?php echo $fetch->through_proper_channel; ?><br>
                        <?php } ?></u></b></h4><br>
                    </div>
                        </div>
                     
                </div> 
               <div class="form-group" style="padding-left:9%;">              
                <?php echo htmlspecialchars_decode($fetch->body); ?><br><br>
                        <?php echo $fetch->salutation; ?><br>
                        <p style="width:100%;">
                          For <?php echo $fetch->o_nm; ?> 
                          </p> <br><br>
                 

                    <?php echo $fetch->s_nme; ?><br>
                 <?php if($fetch->signature_type != 'Signing Authority'){ echo $fetch->signature_type; }?><br>
   
           
  <?php if ($fetch->signing_auth != '1' || $fetch->signing_auth != '42'){
  $s_v = $fetch->signing_auth;

$pos_qry = mysqli_query($con,"SELECT * FROM `hr_employee_service_register` WHERE `emp_name`='$s_v' ");

$pos_ft = mysqli_fetch_object($pos_qry);
 if($fetch->signature_type == 'Signing Authority'){ echo $pos_ft->position; }
                      
//echo $pos_ft->position;
}
?><br>


                      <?php if($fetch->cc!= ""){ ?>
                       <label for="cc">cc: </label>
                      <?php echo $fetch->cc;?><br>
                        <?php
                      }
                        ?>
                        <?php if($fetch->bcc!= ""){ ?>
                       <label for="bcc">bcc: </label>
                      <?php echo $fetch->bcc; ?><br>
                        <?php
                      }
                        ?>
                          
                         
                            </div>
                       
                </fieldset>
                    </div>      
                 <!-- //Body Ends Here -->      
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
           <!--<?php //require_once('../../footer.php'); ?> -->
        </div>

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

    </body>
</html>

