<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>



<!-- 

::Page Nomenclature::



# Module Name: Collection Module <Module name for which is it used>

# Page Name: cmc_bill_details.php <self page name>

# About Page: This page is used for CMC bill conversion .

        

# Creation By: Ashutosh Mohanty <who created the page>

# Creation Date: 2020-10-15 <page creation date>



# Linked Page(s):cmc_billing_report.php <pages name that link with this page>

# Database Tables: prj_project,prj_subproject,main_bill_conversion <tables name that link with this page>



-->



<!DOCTYPE html>
<html lang="en">
<head>

  <meta charset="utf-8">

  <meta http-equiv="X-UA-Compatible" content="IE=edge">

  <meta name="viewport" content="width=device-width, initial-scale=1">



  <title>Billing Report</title>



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



  <!-- Calendar -->

  <script type="text/javascript" src="../calendar/datepicker.js"></script>

  <link rel="stylesheet" type="text/css" href="../calendar/datepicker.css"/>

  <!-- //Calendar -->

  <!-- Used For Auto Typing Search -->

  <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />    

  <!-- // Used For Auto Typing Search-->    



  <!--Clock-->

  <script src="../js/clock.js" type="text/javascript"></script>

  <!--//Clock-->

  <script>

  $(document).ready(function() { 

  startclock ();

  })

  </script>

  <style>

  @import url(https://fonts.googleapis.com/css?family=Lato:400,900,700,300);

  .heading4{font-size:18px;font-weight:400;font-family:'Lato', sans-serif;color:#111111;margin:0px 0px 5px 0px;}

  .heading1{font-size:30px;line-height:20px;font-family:'Lato', sans-serif;text-transform:uppercase;color:#1b2834;font-weight:900;}

  .content-quality{float:left;width:193px;}

  .content-quality p{margin-left:10px;font-family:'Open Sans', sans-serif;font-size:14px;font-weight:600;line-height:17px;}

  .content-quality p span{display:block;}

  .tabtop li a{font-family:'Lato', sans-serif;font-weight:700;color:#1b2834;border-radius:0px;margin-right:22.008px;border:1px solid #ebebeb !important;}

  .tabtop .active a:before{content:"♦";position:absolute;top:15px;left:82px;color:#e31837;font-size:30px;}

  .tabtop li a:hover{color:#e31837 !important;text-decoration:none;}

  .tabtop .active a:hover{color:#fff !important;}

  .tabtop .active a{background-color:#e31837 !important;color:#FFF !important;}

  .margin-tops{margin-top:30px;}

  .tabtop li a:last-child{padding:10px 22px;}

  .thbada{padding:10px 28px !important;}

  section p{font-family:'Lato', sans-serif;}

  .margin-tops4{margin-top:20px;}

  .tabsetting{border-top:5px solid #ebebeb;padding-top:6px;}

  .services{background-color:#d4d4d4;min-height:710px;padding:65px 0 27px 0;}

  .services a:hover{color:#000;}

  .services h1{margin-top:0px !important;}

  .heading-container p{font-family:'Lato', sans-serif;text-align:center;font-size:16px !important;text-transform:uppercase;}

  </style>
</head>

    <body>

      <?php



      if(isset($_GET['prj_id']) && isset($_GET['sub_prj_id'])){

        $prj_id = $_GET['prj_id'];

        $sub_prj_id = $_GET['sub_prj_id'];

        $habitate =  $_GET['habitate'];

        // $query = mysqli_query($con,"SELECT x.pono,x.award_value,x.received_date,x.close_date,s.spname,p.pname FROM prj_order x,prj_order_details y,prj_project p,prj_subproject s WHERE x.project_name='$prj_id' AND y.sp_name='$sub_prj_id' AND x.unique_id=y.unique_id AND p.id='$prj_id' AND s.id='$sub_prj_id'");



      }

      ?>

<div id="wrapper">

<!-- Navigation -->
  <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">

  <?php require_once('../header.php'); // include Header Portion ?>

  <?php require_once('../menu.php'); // include Menu Portion ?>
  </nav>



            <div id="page-wrapper">

        <div class="row">



                    <div class="col-lg-12">

                        <h4 class="page-header"></h4>

            

                    </div>

                    <!-- /.col-lg-12 -->



                </div>

       

         

                <!-- /.row -->

                <div class="row">

                  <span style="float:right;">

        <button onClick="window.location='bill_conversion.php'" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>

      </span>

                <!-- Body Starts Here -->  

    

        

        <fieldset>

                    <legend><h4>CMC Billing Details:</h4></legend>  

        

        <div class="col-lg-12">

          <div class="col-lg-3">

          <div class="form-group">

                      <label for="mtype">PROJECT: </label>

                       <?php 

                       $sql = mysqli_query($con,"SELECT pname  FROM prj_project WHERE id='$prj_id'");

                       $fetch_prj = mysqli_fetch_object($sql);

                       if(isset($fetch_prj->pname)){ echo $fetch_prj->pname; }

                       ?>

                    </div>

          </div>

          <div class="col-lg-3">

          <div class="form-group">

                     <label for="tname">SUB PROJECT: </label>

                    <?php 

                       $sql1 = mysqli_query($con,"SELECT spname  FROM prj_subproject WHERE id='$sub_prj_id'");

                       $fetch_sub_prj = mysqli_fetch_object($sql1);

                       if(isset($fetch_sub_prj->spname)){ echo $fetch_sub_prj->spname; }

                       ?>

                    </div>

                  </div>              



        </div>



          <div class="col-lg-12">

            <table class="table table-striped">

                                        <thead> 

                      <tr> 

                        <th>PERIOD</th>

                        <th>UNIT TILL NOW</th>

                        <th>PASSED</th>

                        <th>BILLED</th>

                        <th>UN BILLED</th>

                       

                      </tr>

                    

                    </thead> 

                    

          <tbody>                              



 <?php

 $sql = mysqli_query($con,"SELECT * FROM main_bill_conversion WHERE project_id='$prj_id' AND subprj_id='$sub_prj_id' AND habitatname='$habitate'");

 //echo "SELECT * FROM main_bill_conversion WHERE project_id='$prj_id' AND subprj_id='$sub_prj_id' AND habitatname='$habitate'";

 while($fetch = mysqli_fetch_object($sql)){

 ?>

 <tr>

  <td><?php echo $fetch->period_date;?></td>

  <td><?php echo $fetch->unit;?> </td>

  <td><?php echo $fetch->conversion;?> 

  <td></td>

  <td></td>

  <!-- <script>

    $(document).ready(function(){

      var sum = 0;

      $('.ss').each(function(){

        sum+=Number($(this).val());

        $('#sd').val(sum);

      })

    })

  </script> -->

 </tr>

  <?php } ?>

  <tr>

    <?php

    $sql = mysqli_query($con,"SELECT SUM(unit) AS sum_unit,SUM(conversion) AS sum_conv FROM main_bill_conversion WHERE project_id='$prj_id' AND subprj_id='$sub_prj_id' AND habitatname='$habitate'");

    $fetch_sum = mysqli_fetch_object($sql);

    ?>

    <td>TOTAL</td>

    <td><?php echo $fetch_sum->sum_unit;?></td>

    <td><?php echo $fetch_sum->sum_conv;?></td>

    <td></td>

    <td></td>



  </tr>

</tbody>

</table>

          </div>





  

        </fieldset>

       

        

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



