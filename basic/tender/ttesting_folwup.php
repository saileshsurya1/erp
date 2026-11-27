<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
   $history="-1";
?>
<?php 
if(isset($_POST['msgtsubmt'])){
$flwt_id=$_POST['flwt_id'];
$unqt_id= mysqli_real_escape_string($con, $_POST['unqt_id']);
$msgt_by = mysqli_real_escape_string($con, $_POST['msgt_by']);
 $folwt_msg= mysqli_real_escape_string($con, $_POST['folwt_msg']);
  $created_on = date('Y-m-d H:i:s');
 $insertqr= "INSERT INTO tend_testing_tst_folwup_msgs (`ft_id`,`unique_id`,`tmsg_by`,`folw_tst_msg`,`created_on`,`status`) VALUES ('$flwt_id','$unqt_id','$msgt_by','$folwt_msg','$created_on','1')";

  $sql = mysqli_query($con, $insertqr);
if($sql){
$msg="Testing Message Inserted Successfully";
}
else{ 
$msg = "Not Inserted";
}
}
?>

<?php 
if(isset($_POST['compltst'])){
$flwt_id=$_POST['flwt_id'];
$recebyt = mysqli_real_escape_string($con, $_POST['recebyt']);;
$compltdt =  $_POST['compltdt'];

 
  
$ext = pathinfo($_FILES['uplode_tf']['name'], PATHINFO_EXTENSION);

$uplode_tf = time().rand(1000,9999).'.'.$ext;

$upl = move_uploaded_file($_FILES["uplode_tf"]["tmp_name"], 'uploads/testing/testingfollowup/'.$uplode_tf);
 

$updatef ="UPDATE tend_testing_tst_folwup SET `t_rciveby`='$recebyt',`cmplt_date`='$compltdt',`uplode_tf`='$uplode_tf',`is_complete`='1' WHERE id=$flwt_id";

$updsql = mysqli_query($con, $updatef);
if($updsql){
  $msg="Successfully Update";
}  
else{
$msg="Not Update";
}
}
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">       

    <title>Add Testing : Suryam Group</title>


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
   

        <link href = "https://code.jquery.com/ui/1.10.4/themes/ui-lightness/jquery-ui.css"

         rel = "stylesheet"/>

  

      <script src = "https://code.jquery.com/ui/1.10.4/jquery-ui.js"></script>
    


        

<!--Clock-->

<script src="../js/clock.js" type="text/javascript"></script>

<!--//Clock-->

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment-duration-format/2.3.2/moment-duration-format.js"></script>
    <script>
    $(document).ready(function() { 
      startclock ();
    })
    </script>

    <script>
      $(document).ready(function(){
        $('[data-toggle="tooltip"]').tooltip();
      });
    </script>

    <style>
      .tooltip-inner {
        background-color: #0c967c;
      }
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
              <h4 class="page-header">Return Follow Up</h4>
              <?php
            $tfid=$_GET['id'];
            $tend_num = $_GET['tend_num'];
           
              $trqrf = mysqli_query($con, "SELECT * FROM `tend_testing` WHERE `status`='1'  AND `id`=".$tfid);
              $fthtrqr = mysqli_fetch_object($trqrf);

               ?>
              <a href="tsupply.php?id=<?php echo $fthtrqr->id;?>&tend_num=<?php echo $fthtrqr->tndrnum; ?>" style="text-decoration: none;" class="btn btn-info btn-xs"><b>Supply</b></a>
               <a href="treturn.php?id=<?php echo $fthtrqr->id;?>&tend_num=<?php echo $fthtrqr->tndrnum; ?>" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>Return</b></a>
               <a href="ttesting_folwup.php?id=<?php echo $fthtrqr->id;?>&tend_num=<?php echo $fthtrqr->tndrnum; ?>" style="text-decoration: none;" class="btn btn-default btn-md active"><b>Testing</b></a>
               <a href="t_handover.php?id=<?php echo $fthtrqr->id;?>&tend_num=<?php echo $fthtrqr->tndrnum; ?>" style="text-decoration: none;" class="btn btn-success btn-xs"><b>Report Hand Over</b></a>
            </div>
            <!-- /.col-lg-12 -->
          </div>
        
          <!-- /.row -->
          <div class="row">
          <!-- Body Starts Here -->
            <span style="float:right;">
                  <a href="tfollowup.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a><br>
                </span>
            <div class="col-lg-12">
                 <?php
              // if(isset($_GET['msg'])) {
              //   $msg = $_GET['msg'];
              //  echo "<center><i style=color:#33D15B;><strong>".$msg."</strong></i></center>";
              //   }
                ?>
          

              <div class="panel panel-default">
                <div class="panel-heading">
               
                 <span>
                <a href="addtestingf.php?id=<?php echo $fthtrqr->id;?>&tend_num=<?php echo $fthtrqr->tndrnum; ?>" style="text-decoration: none;" class="btn btn-success btn-xs"><b>ADD Testing Follow Up</b></a>
          
                  </span>
              
                </div>

                <!-- /.panel-heading -->
                <div class="panel-body">
                  <div class="table-responsive">
                    <table class="table table-striped">
                      <thead>
                     <tr>
                          <th>#</th>
                          <th>Tender Number</th>
                          <th>Sample Name</th>
                          <th>Testing Start Dt</th>
                          <th>Testing Complete Dt</th>
                          <th>Attachment</th>
                          <th>Operations</th>
                      </tr>
                     </thead>
                            
                    <tbody>
<?php
// Pagination
    
    $query = mysqli_query($con, "SELECT COUNT(*) as `num`, x.*,y.`fullname`, x.`id` as r_id FROM `tend_testing_tst_folwup` x, `mstr_emp` y WHERE x.`testengg`= y.`id` AND x.`testengg`='$_SESSION[ERP_SESS_ID]' AND x.tend_num ='$tend_num' AND x.`status`='1'");

    $total_pages = mysqli_fetch_array($query);
    $total_pages = $total_pages['num'];
    //echo $total_pages;
  
    $limit = 15;                                 // How many items to show per page
    
  
  if(isset($_GET['page'])) {
    $page = $_GET['page'];
  } else {
    $page = 0;
  }
  
    if($page) 
        $start = ($page - 1) * $limit;          // First item to display on this page
    else
        $start = 0;                             // If no page var is given, set start to 
   
   
    /* Setup page vars for display. */
    if ($page == 0) $page = 1;                  // If no page var is given, default to 1.
    $prev = $page - 1;                          // Previous page is page - 1
  
    $first_number = $prev+1;                    // Mid Portion 
    $showing_limit = $first_number+2;           // Pagination
  
    $next = $showing_limit + 1;               // Next page is page + 1
  
    $lastpage = ceil($total_pages/$limit);      // Lastpage is = total pages / items per page, rounded up.
    $last_number = $lastpage-2;

    $pagination = "";

    if($lastpage > 1)
    {   
        $pagination .= "<div class=\"pagination\">";
       
    // Previous button
    if ($page > 1) 
    {
      $pagination.= "<a href=\"?page=1\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link
      $pagination.= "<a href=\"?page=$prev\">« Previous</a> &nbsp;&nbsp;&nbsp;";
    }
    else
    {
      $pagination.= "<span class=\"disabled\">|« First</span> &nbsp;&nbsp;&nbsp;"; 
      $pagination.= "<span class=\"disabled\">« Previous</span> &nbsp;&nbsp;&nbsp;";
    }
    
    
    if ($page > $last_number)
    {
      for($i = $last_number; $i <= $last_number+2; $i++)
      {
        $pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
      }
    }
    
    else
      {
        for($i = $first_number; $i <= $showing_limit; $i++)
        {
          $pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
        }
      }
    
      // Next button
      if ($page < $last_number)
       {
          $pagination.= "<a href=\"?page=$next\">Next »</a> &nbsp;&nbsp;&nbsp;";
      $pagination.= "<a href=\"?page=$lastpage\">Last »|</a>";
       }
      else
      {
        $pagination.= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";
        $pagination.= "<span class=\"disabled\">Last »|</span>";
      }
    
      
     $pagination.= "</div>\n";       
    }
  
    if(isset($_GET['tndrnum'])) // For Search
    {
          
      $tndrnum = mysqli_real_escape_string($con,$_GET['tndrnum']); // Prevent SQL-Injection

      $result = mysqli_query($con,"SELECT x.*,y.fullname FROM `tend_testing_tst_folwup` x, `mstr_emp` y  WHERE x.`tend_num` LIKE '%$tend_num%' AND x.`testengg`=y.`id` AND x.`testengg`='$_SESSION[ERP_SESS_ID]' AND x.tend_num ='$tend_num' AND x.`status`='1' ORDER BY X.`created_on` DESC");
    }

    else // For Normal
    {

  $result = mysqli_query($con,"SELECT x.*, y.`fullname`, x.`id` as ts_id FROM `tend_testing_tst_folwup` x, `mstr_emp` y  WHERE x.`testengg`=y.`id` AND x.`testengg`='$_SESSION[ERP_SESS_ID]' AND x.tend_num ='$tend_num' AND x.`status`='1' ORDER BY x.`created_on` DESC limit $start,$limit");
    }
          
    $total_results = mysqli_num_rows($result);
    
    if($total_results == 0) // Set For Record Not Found
    {
      $Error_message="NO RECORDS FOUND";
    }
   
    $i=$start;
    while($fetch=mysqli_fetch_object($result))
    {
?>
              <tr>
               <td><?php echo $i; ?></td>
                <td><?php echo $fetch->tend_num; ?></td>
                <td><?php echo $fetch->tsmpname; ?></td>
                <td><?php echo $fetch->tststrdt; ?></td>
                <td><?php echo $fetch->cmplt_date; ?></td>
                <td><a style="text-decoration: none;" href="dwnl_testingfollowup.php?id=<?php echo $fetch->id; ?>&&download_file=<?php echo $fetch->uplode_tf; ?>"><strong><?php echo $fetch->uplode_tf; ?></strong></a></td>
                <td><button type="button" class="btn btn-danger btn-xs" name="followupts" id="followupts<?php echo $fetch->ts_id; ?>" style="margin-right:5px;float: right;">Follow up</button></td>
              </tr>
<script>
// This Script is Dynamic Hide/Show for "Tracking Report" Table.
$(document).ready(function(){
    $("#tstdetail<?php echo $fetch->ts_id; ?>").hide();
  $("#followupts<?php echo $fetch->ts_id; ?>").click(function(){
    $("#tstdetail<?php echo $fetch->ts_id; ?>").show();
  });
  $("#ftmessage<?php echo $fetch->ts_id; ?>").click(function(){
    $("#tstdetail<?php echo $fetch->ts_id; ?>").hide();
  });
});
</script>
<script type="text/javascript">
  $(document).ready(function(){
    $("#msgf_tst<?php echo $fetch->ts_id; ?>").hide();
     $("#ttst<?php echo $fetch->ts_id; ?>").hide();
     $("#uutst<?php echo $fetch->ts_id; ?>").hide();
    $("#msgtsubmt<?php echo $fetch->ts_id; ?>").hide();
    $("#compltst<?php echo $fetch->ts_id; ?>").hide();
    $("#uptst<?php echo $fetch->ts_id; ?>").hide();


     $("#msgsbmttfl<?php echo $fetch->ts_id; ?>").click(function(){
       $("#msgf_tst<?php echo $fetch->ts_id; ?>").show();
       $("#msgtsubmt<?php echo $fetch->ts_id; ?>").show();
       $("#ttst<?php echo $fetch->ts_id; ?>").hide();
        $("#uutst<?php echo $fetch->ts_id; ?>").hide();
        $("#compltst<?php echo $fetch->ts_id; ?>").hide();
         $("#uptst<?php echo $fetch->ts_id; ?>").hide();

  });

      $("#arrive<?php echo $fetch->ts_id; ?>").click(function(){
       $("#msgf_tst<?php echo $fetch->ts_id; ?>").hide();
        $("#msgtsubmt<?php echo $fetch->ts_id; ?>").hide();
        $("#ttst<?php echo $fetch->ts_id; ?>").show();
        $("#uutst<?php echo $fetch->ts_id; ?>").show();
        $("#uptst<?php echo $fetch->ts_id; ?>").show();
         $("#compltst<?php echo $fetch->ts_id; ?>").show();
      });


});
</script>

<script>

 $(document).ready(function(){

$("#compltdt<?php echo $fetch->ts_id; ?>").datepicker({



dateFormat:"yy-mm-dd",

});

});

</script>



                              <tr> 
                      <td colspan='12'>
                      <table class="table table-striped" id="tstdetail<?php echo $fetch->ts_id; ?>" border='5' bordercolor="darkred">
                        <tr>

                        <td colspan='6'>

                        <form name="followup" method="post" enctype="multipart/form-data">
                      <input type="hidden" name="flwt_id" value="<?php echo $fetch->id; ?>"> 
                        <input type="hidden" name="unqt_id" value="<?php echo $fetch->unq_code; ?>"> 
                         <input type="hidden" name="msgt_by" value="<?php echo $_SESSION['ERP_SESS_ID']; ?>"> 


                        <div class="col-lg-12">

                                            <div id="msgf_tst<?php echo $fetch->ts_id; ?>" class="col-lg-4">

                                              <div class="form-group">

                                                <label for="follow_msg">Message</label>

                        <textarea name="folwt_msg" id="folwt_msg" class="form-control" rows="3"></textarea>

                      </div>

                        </div>
        
                      <div id="ttst<?php echo $fetch->ts_id; ?>" class="col-lg-3">
                       <div class="form-group">
                         <label for="recebyt">Receive By</label>
                         <input type="text" name="recebyt" id="recebyt" class="form-control" placeholder="Receive By" value="" autocomplete="off" >
                       </div>
                      </div>
                       <div id="uutst<?php echo $fetch->ts_id; ?>" class="col-lg-3">
                       <div class="form-group">
                         <label for="compltdt">Complete Date</label>
                           
                           <input type="text" name="compltdt" id="compltdt<?php echo $fetch->ts_id; ?>" class="form-control" placeholder="YYYY-MM-DD" autocomplete="off">
                            
                        </div>
                       </div>
                       <div id="uptst<?php echo $fetch->ts_id; ?>" class="col-lg-3">
                         <div class="form-group">
                          <label for="uplode_tf">Uplode</label>
                           <input type="file" name="uplode_tf" id="uplode_tf" class="form-control" autocomplete="off">
                    </div>
                       </div>
                       <input type="Submit" name="msgtsubmt" id="msgtsubmt<?php echo $fetch->ts_id; ?>" value="Submit" class="btn btn-danger mr-2" style="margin-top:35px;">
                    <input type="Submit" name="compltst" id="compltst<?php echo $fetch->ts_id; ?>" value="Update" class="btn btn-danger mr-2" style="margin-top:20px;"><br><br>
                      </div>
                  
                    
 <?php if($fetch->is_complete == 0) {?>                     
 <input type="button" name="msgsbmttfl" id="msgsbmttfl<?php echo $fetch->ts_id; ?>" value="Update" class="btn btn-success mr-2" style="margin-top:5px;">
  <input type="button" name="arrive" id="arrive<?php echo $fetch->ts_id; ?>" value="Complete" class="btn btn-success mr-2" style="margin-top:5px;">

<?php } else{?>
  
<?php } ?>

                        </form>
                        </td>
                        </tr>
                        <tr> 
                        <th>#</th> 
                        <th>Creation Date</th>
                         <th>Message By</th>
                        <th>Message</th>
                        <th><button id="ftmessage<?php echo $fetch->ts_id; ?>" class="btn btn-danger btn-xs"><strong>Close</strong></button></th>
                        <th></th>

                        </tr>
                        
    
<?php   
$qryftst = mysqli_query($con, "SELECT x.*, y.fullname, DATE(x.created_on) as cdate FROM `tend_testing_tst_folwup_msgs` x, `mstr_emp` y where x.tmsg_by = y.id AND `ft_id` =". $fetch->id." ORDER BY `id` DESC");



              

$p = 1;

 while($fch_tflwup = mysqli_fetch_object($qryftst))

    {

?>   

                        <tr> 
                        <td><?php echo $p; ?></td> 
                        <td ><?php echo $fch_tflwup->cdate; ?></td>
                        <td><?php echo $fch_tflwup->fullname; ?></td>
                        <td><?php echo $fch_tflwup->folw_tst_msg; ?></td>
                        <td></td>
                        <td>&nbsp;</td>                       
                        </tr> 

                        

 <?php $p++; }  ?> 

                        </table> 

                      </td>     

                    </tr> 

                 

<?php $i++; } ?>
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='9'> $Error_message </td></tr>";
    }
?>
            </tbody>
        </table>
<?php 
//Displaying Pagination. 
 if(!isset($_GET['tend_num']))
    {
   echo $pagination;
    } 
?>
                                </div>
                                <!-- /.table-responsive -->
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>              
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
