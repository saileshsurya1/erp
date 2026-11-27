<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>Late and Early Master: Suryam Group</title>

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
     
        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               
         <?php require_once('../header.php'); // include Header Portion ?>
               
         <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
        <div class="row">

              <div class="col-lg-12">
                  <h4 class="page-header">Late Coming</h4>
      
              </div>
              <!-- /.col-lg-12 -->

        </div>
       
         
                <!-- /.row -->
                <div class="row">
                  <span>
        <button onClick="location.href='add_late_coming.php'" class="btn btn-success btn-xs" style="font-weight: bold;">Add</button>
                  <span style="float:right;">
       <!--  <button onClick='history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button> -->
      </span>
                <!-- Body Starts Here -->  
              
        <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
          <form name="form" method="post" class="forms-sample">
        
                    
        
        
  
                            <div class="col-lg-12">
                                <section class="home-content-top">

    
    <!--our-quality-shadow-->
    <div class="clearfix"></div>
    
    <div class="tabbable-panel margin-tops4 ">
      <div class="tabbable-line">
        <ul class="nav nav-tabs tabtop  tabsetting">
           <?php
          $i = 1;
        
          $sql = mysqli_query($con,"SELECT id,lname FROM hr_location WHERE loc_type ='office' AND status ='1'");
          while($fetch = mysqli_fetch_object($sql)){
          ?>
          <li id="ac<?php echo $i;?>" > <a href="#tab_default<?php echo $fetch->id;?>" data-toggle="tab"><?php echo $fetch->lname;?></a> </li>

          <script>
            $(document).ready(function(){
             $("#ac1").addClass("active");
             $("#tab_default<?php echo $fetch->id;?>:first-child").addClass("active");   
              //$(this).closest('li').addClass('active');
            });
          </script>
        <?php $i++;} ?>
        </ul>
        <div class="tab-content margin-tops">
          <?php
          $j = 1;
          $sql1 = mysqli_query($con,"SELECT id,lname FROM hr_location WHERE loc_type ='office' AND status ='1'");
          while($fetch1 = mysqli_fetch_object($sql1)){
          ?>
          <div class="tab-pane fade in" id="tab_default<?php echo $fetch1->id;?>">
            <div class="col-md-12">
          
<table class="table table-bordered">
                <thead>
                  <tr>
                  <th rowspan="4" style="text-align: center;">SLNO</th>
                  <th rowspan="4" style="text-align: center;">DATE</th>
                  <th colspan="4" style="text-align: center;">LATE COMING</th>
                  <th colspan="4" style="text-align: center;">EARLY LEAVING</th>
                </tr>
                <tr>
                  <th style="text-align: center;">1ST ATTEMPT</th>
                  <th style="text-align: center;">2ND ATTEMPT</th>
                  <th style="text-align: center;">3RD ATTEMPT</th>
                  <th style="text-align: center;">4th ATTEMPT</th>
                  <th style="text-align: center;">1ST ATTEMPT</th>
                  <th style="text-align: center;">2ND ATTEMPT</th>
                  <th style="text-align: center;">3RD ATTEMPT</th>
                  <th style="text-align: center;">4th ATTEMPT</th>
                  </tr>
                </thead>
                <tbody>
                
                  <?php
                  $z = 1;
                  $sql_ftch = mysqli_query($con,"SELECT * FROM hr_late WHERE office='$fetch1->id'");
                  while($fetch_list = mysqli_fetch_object($sql_ftch)){
                  ?>
                  <tr>
                    <td style="text-align: center;"><?php echo $z;?></td>
                    <td style="text-align: center;"><?php echo $fetch_list->dated;?></td>
                    <td style="text-align: center;"><?php echo $fetch_list->late_cm1;?></td>
                    <td style="text-align: center;"><?php echo $fetch_list->late_cm2;?></td>
                    <td style="text-align: center;"><?php echo $fetch_list->late_cm3;?></td>
                    <td style="text-align: center;"><?php echo $fetch_list->late_cm4;?></td>
                    <td style="text-align: center;"><?php echo $fetch_list->early_lv1;?></td>
                    <td style="text-align: center;"><?php echo $fetch_list->early_lv2;?></td>
                    <td style="text-align: center;"><?php echo $fetch_list->early_lv3;?></td>
                    <td style="text-align: center;"><?php echo $fetch_list->early_lv4;?></td>
                  </tr>
                <?php $z++;} ?>
                
                </tbody>
              </table>
    
               </div>
      
          </div>
           <?php $j++;} ?>                
            
            </div>
          </div>
        </div>
</section>
                            </div>

   
<!-- Used For Auto Typing Search -->        

<!-- //Used For Auto Typing Search -->      
        


  
        
          </form>
        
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