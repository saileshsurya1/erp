<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>


<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">       

    <title>TechBid Follow Ups : Suryam Group</title>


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
        <link href = "https://code.jquery.com/ui/1.10.4/themes/ui-lightness/jquery-ui.css" rel = "stylesheet"/>

      <script src = "https://code.jquery.com/ui/1.10.4/jquery-ui.js"></script>
    
<!--Clock-->

<script src="../js/clock.js" type="text/javascript"></script>

<!--//Clock-->

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment-duration-format/2.3.2/moment-duration-format.js"></script>
    <script>
    $(document).ready(function() { 
      startclock ();
    });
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
              <h4 class="page-header">TechBid Followup</h4>
               <span style="float:right;">
                   <a href="techbidfollowup.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a><br>
                  </span>
            </div>
            <!-- /.col-lg-12 -->
          </div><br>
        
          <!-- /.row -->
          <div class="row">
          <!-- Body Starts Here -->
            <div class="col-lg-12">
          
            

              <div class="panel panel-default">
                <div class="panel-heading">
                   <span>
                     <button onClick='javascript:location.href="tbidrfolowup.php"' class="btn btn-default btn-md" style="font-weight: bold;">Running</button>
                      <button onClick='javascript:location.href="tbidcfolowup.php"' class="btn btn-success btn-xs" style="font-weight: bold;">Compelete</button>
                  </span>
                  <span style="float:right;">
                    <form name='search' method='get'>
                      <input type='text' name='tndrnum' placeholder='Tender Number' autocomplete='off' style="width:95px;" required>
                      <input type='submit' value='Search' class="btn btn-success btn-xs">
                    </form>
                  </span>
                  <?php if(isset($_GET['tndrnum']))  { // Show Only if Search Action Performed ?>
                  <span style="float:right; padding-right:10px;">
                    <button onClick='javascript:location.href="techbidfollowup.php"' class="btn btn-primary btn-xs">Refresh</button>
                  </span>
                  <?php } ?>
                  <br>
                </div>

                 <div class="panel-body">
                  <div class="table-responsive">
                    <table class="table table-striped">
                      <thead>
                        <tr>
                          <th>#</th>
                          <th>Tender Number</th>
                          <th>Tech eng.</th>
                          <th>Submission Date</th>
                          <th>Status</th>
                          <th>Operations</th>
                        </tr>
                      </thead>
                            
                      <tbody>
<?php
// Pagination
    
    $query = mysqli_query($con, "SELECT COUNT(*) as `num`, x.*,y.`fullname`, x.`id` as t_id FROM `tend_techbid` x, `mstr_emp` y WHERE x.`bidengg`= y.`id` AND x.`status`='1' AND x.`approval_stage`='4'");
    $total_pages = mysqli_fetch_array($query);
    $total_pages = $total_pages['num'];
  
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
          
      $tend_num = mysqli_real_escape_string($con,$_GET['tndrnum']); // Prevent SQL-Injection

      $result = mysqli_query($con,"SELECT x.*,y.`fullname`, x.`id` as t_id FROM `tend_techbid` x, `mstr_emp` y  WHERE x.`tndrnum` LIKE '%$tend_num%' AND x.`bidengg`=y.`id` AND x.`approval_stage`='4' AND x.`status`='1' ORDER BY X.`created_on` DESC");
        
    }

    else // For Normal
    {

    $result = mysqli_query($con, "SELECT x.*, y.`fullname`, x.`id` as t_id FROM `tend_techbid` x, `mstr_emp` y  WHERE x.`bidengg`=y.`id` AND x.`approval_stage`='4' AND x.`status`='1' ORDER BY x.`created_on` DESC limit $start,$limit");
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

               <?php
                 $qryftms= mysqli_query($con, "SELECT * FROM `tend_techbid_flowup` WHERE tech_id=$fetch->id");
                          $fetcmsg=mysqli_fetch_object($qryftms);

                ?>
                <?php if(isset($fetcmsg->is_complete) && $fetcmsg->is_complete==1){ 
               continue;
                  } ?>
               <td><?php echo $i; ?></td>

                <td><?php echo $fetch->tndrnum; ?></td>
                <td><?php $bidnm= $fetch->bidengg;

                  $teqr = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$bidnm' AND `status`='1'");
                                            $fthce = mysqli_fetch_object($teqr);
                                            echo $fthce->fullname; ?></td>
                  <td><?php echo $fetch->compldt; ?></td>
                  <td>
                  <?php
                   if ($fetch->bid_status == 2){
                         echo "Bid Approved";
                       } else {

                       }
                  ?>
                </td>
                <td>
               <a href="vwtechbid.php?id=<?php echo $fetch->id; ?>" style="text-decoration: none;" class="btn btn-primary btn-xs"><b>View Tech Bid</b></a>
               <button type="button" class="btn btn-danger btn-xs" name="followup" id="followup<?php echo $fetch->id; ?>" style="float: right;">Follow up</button>
                </td>
              </tr>
  <?php 
                   $queryft= mysqli_query($con, "SELECT * FROM `tend_techbid_flowup` WHERE tech_id=$fetch->id");
                   $fetchtcf=mysqli_fetch_object($queryft);

                   ?>                   
<script>
// This Script is Dynamic Hide/Show for "Tracking Report" Table.
$(document).ready(function(){
    $("#frdetail<?php echo $fetch->t_id; ?>").hide();
  $("#followup<?php echo $fetch->t_id; ?>").click(function(){
    $("#frdetail<?php echo $fetch->t_id; ?>").show();

  });
  $("#frmessage<?php echo $fetch->t_id; ?>").click(function(){
    $("#frdetail<?php echo $fetch->t_id; ?>").hide();
  });
  
});
</script>
<script type="text/javascript">
    $(document).ready(function() {
       $(".dsblclstch").attr("disabled", true);
  

    });
</script>
  








 

          


                              <tr> 
                      <td colspan='12'>
                      <table class="table table-striped" id="frdetail<?php echo $fetch->t_id; ?>" border='5' bordercolor="darkred">
                        <tr>

                        <td colspan='6'>

                        <form name="followup" method="post">
                      <input type="hidden" name="flw_id" value="<?php echo $fetch->id; ?>"> 
                        <input type="hidden" name="unq_id" value="<?php echo $fetch->unique_code; ?>"> 
                          <input type="hidden" name="tnd_num" value="<?php echo $fetch->tndrnum; ?>"> 
                         <input type="hidden" name="msg_by" value="<?php echo $_SESSION['ERP_SESS_ID']; ?>"> 


                        <div class="col-lg-12">
                       
                
                      <div class="col-lg-12">
                           <input type="checkbox" id="chkbxt" name="chkbxt" class="checkt abc dsblclstch" value="1" <?php if(isset($fetchtcf->chkbxt) && $fetchtcf->chkbxt==1){ echo 'checked disabled'; } ?>  style="margin-top:27px;float:left;">
                            <label style="float:left; margin-top:27px;margin-right:27px;color: #752c2c;">Technical Status:</label>
                        <div class="col-lg-4">
                          <div class="form-group">
                           <label for="qfist">Qualified Status</label>
                            <select class="form-control dsblcls dsblclstch" name="qfist" id="qfist">
                              <?php
                              if($fetchtcf->qfist != ""){
                                echo '<option value="'. $fetchtcf->qfist . '">' . $fetchtcf->qfist .'</option>';
                              }
                                ?>
                              <option value="">--- Select Qualified ---</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select>
                          </div>
                        </div>
                        <div class="col-lg-4">
                          <div class="form-group">
                             <label for="tchdate">Date</label>
                         <input type="text" name="tchdate" id="tchdate<?php echo $fetch->t_id; ?>" class="form-control dsblcls dsblclstch" value="<?php if(isset($fetchtcf->tchdate)){ echo $fetchtcf->tchdate;} ?>"  placeholder="YYYY-MM-DD" autocomplete="off">
                          </div>
                        </div>
                        
                      </div>
                      <div class="col-lg-12">
                          
                           <input type="checkbox" id="chkbxf" name="chkbxf" class="checkf abc dsblclstch" value="2" <?php if(isset($fetchtcf->chkbxf) && $fetchtcf->chkbxf==2){ echo 'checked disabled';} ?> style="margin-top:27px;float: left;">
                           <label style="float:left; margin-top:27px;margin-right:27px;color: #752c2c;">Financial Status:</label>
                        <div class="col-lg-4">
                          <div class="form-group">
                            
                           <label for="qfistf">Qualified Status</label>
                            <select class="form-control dsblcls dsblclstch" name="qfistf" id="qfistf">
                                <?php
                                if($fetchtcf->qfistf != ""){
                                echo '<option value="'. $fetchtcf->qfistf . '">' . $fetchtcf->qfistf .'</option>';
                              }
                                ?>
                              <option value="">--- Select Qualified ---</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select>
                          </div>
                        </div>
                        <div class="col-lg-4">
                          <div class="form-group">
                             <label for="fincdate">Date</label>
                         <input type="text" name="fincdate" id="fincdate<?php echo $fetch->t_id; ?>" class="form-control dsblcls dsblclstch" value="<?php if(isset($fetchtcf->fincdate)){ echo $fetchtcf->fincdate;}?>" placeholder="YYYY-MM-DD" autocomplete="off">
                          </div>
                        </div>
                        
                      </div>
                        <div class="col-lg-12">
                           <input type="checkbox" id="chktnd" name="chktnd" class="chktnd dsblclstch" value="3" <?php if(isset($fetchtcf->chktnd) && $fetchtcf->chktnd==3){ echo 'checked disabled';} ?> style="margin-top:27px;float: left;">
                               <label style="float:left; margin-top:27px;margin-right:40px;color: #752c2c;">Tender Status:</label>

                        <div class="col-lg-4">
                          <div class="form-group">
                           <label for="qfistnd">Qualified Status</label>
                            <select class="form-control dsblcls dsblclstch" name="qfistnd" id="qfistnd">
                               <?php
                              if($fetchtcf->qfistnd != ""){
                                echo '<option value="'. $fetchtcf->qfistnd . '">' . $fetchtcf->qfistnd .'</option>';
                              }
                                ?>
                              <option value="">--- Select Qualified ---</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select>
                          </div>
                        </div>
                        <div class="col-lg-4">
                          <div class="form-group">
                             <label for="tndate">Date</label>
                         <input type="text" name="tndate" id="tndate<?php echo $fetch->t_id; ?>" class="form-control dsblcls dsblclstch" value="<?php if(isset($fetchtcf->tndate)){ echo $fetchtcf->tndate;} ?>" placeholder="YYYY-MM-DD" autocomplete="off">
                          </div>
                        </div>
                        <div id="ss<?php echo $fetch->t_id; ?>" class="col-lg-12" style="margin-left: 190px;">
                          <div class="col-lg-3"> 
                              <div class="form-group">
                                  <label style="color: #752c2c; float: left;">L1:</label>
                            <label for="tnmone">Name:</label>
                              <input type="text" name="tnmone" id="tnmone" class="form-control  dsblclstch" value="<?php if(isset($fetchtcf->tnmone)){ echo $fetchtcf->tnmone;} ?>" placeholder="Name" autocomplete="off">
                              </div>     
                          </div>
                          <div class="col-lg-3">
                            <div class="form-group">
                            <label for="tvlone">Value:</label>
                              <input type="text" name="tvlone" id="tvlone" class="form-control  dsblclstch" value="<?php if(isset($fetchtcf->tvlone)){ echo $fetchtcf->tvlone;} ?>" placeholder="Value" onkeypress="return validateNumber(event);" autocomplete="off">
                            </div>
                          </div>
                        </div>
                       <div id="tt<?php echo $fetch->t_id; ?>" class="col-lg-12" style="margin-left:190px; ">
                          <div class="col-lg-3">
                            <div class="form-group">
                            <label style="color: #752c2c;">L2:</label> 
                            <label for="tnmtwo">Name:</label>
                              <input type="text" name="tnmtwo" id="tnmtwo" class="form-control  dsblclstch" value="<?php if(isset($fetchtcf->tnmtwo)){ echo $fetchtcf->tnmtwo;} ?>" placeholder="Name" autocomplete="off"> 
                              </div>    
                          </div>
                          <div class="col-lg-3">
                            <div class="form-group">
                            <label for="tvltwo">Value:</label>
                              <input type="text" name="tvltwo" id="tvltwo" class="form-control  dsblclstch" value="<?php if(isset($fetchtcf->tvltwo)){ echo $fetchtcf->tvltwo; } ?>" placeholder="Value" onkeypress="return validateNumber(event);" autocomplete="off">
                            </div>
                          </div>
                        </div>
                        <div id="uu<?php echo $fetch->t_id; ?>" class="col-lg-12" style="margin-left: 190px;">
                        
                          <div class="col-lg-3"> 
                            <div class="form-group">
                              <label style="color: #752c2c;">L3:</label>
                            <label for="tnmthre">Name:</label>
                              <input type="text" name="tnmthre" id="tnmthre" class="form-control dsblclstch" value="<?php if(isset($fetchtcf->tnmthre)){ echo $fetchtcf->tnmthre;} ?>" placeholder="Name" autocomplete="off"> 
                              </div>    
                          </div>
                          <div class="col-lg-3">
                             <div class="form-group">
                            <label for="tvlthre">Value:</label>
                              <input type="text" name="tvlthre" id="tvlthre" class="form-control dsblclstch" value="<?php if(isset($fetchtcf->tvlthre)){ echo $fetchtcf->tvlthre;} ?>" placeholder="Value" onkeypress="return validateNumber(event);" autocomplete="off">
                            </div>
                          </div>
                        </div>
                      </div>
                
                      </div>
                  
                    <br><br>

                        </form>
                        </td>
                        </tr>
                        <tr> 
                        <th>#</th> 
                        <th>Creation Date</th>
                         <th>Message By</th>
                        <th>Message</th> 
                        <th><button id="frmessage<?php echo $fetch->t_id; ?>" class="btn btn-danger btn-xs"><strong>Close</strong></button></th>
                        <th></th>

                        </tr>
                        
    
<?php   
$qryfolwpr = mysqli_query($con, "SELECT x.*, y.fullname, DATE(x.create_on) as cdate FROM `tend_techbid_followup_msg` x, `mstr_emp` y where x.msg_by = y.id AND `tech_id` =". $fetch->id." ORDER BY `id` DESC");
              

$p = 1;

 while($fch_flwup = mysqli_fetch_object($qryfolwpr))

   {

?>   

                        <tr> 
                        <td><?php echo $p; ?></td> 
                        <td><?php echo $fch_flwup->cdate; ?></td>
                        <td><?php echo $fch_flwup->fullname; ?></td>
                        <td><?php echo $fch_flwup->flowup_msg; ?></td>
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
