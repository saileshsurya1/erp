<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>Tender Qualify Status</title>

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
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
        <![endif]-->
    
        <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <!-- <script src="../js/bootstrap.min.js"></script> -->

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
        <!-- DATETIMEPICKER CDNs -->
        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
     
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->
    
        <link rel="shortcut icon" href="../images/favicon.png" />
        <!--Clock-->
        <script src="../js/clock.js" type="text/javascript"></script>
        <!--//Clock-->
    <!-- Data tables-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css"> 
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
  <link href="../css/startmin.css" rel="stylesheet">
        <script>
        $(document).ready(function() { 
          startclock ();
        })
        </script>
    
    

    <script>
$(document).ready(function() {
   
   
   $('#tqualify_table').DataTable({
   
    pagingType: "full_numbers",
    stateSave: true
   
   
   });
   
   
} );
</script>
<script>
  $(document).ready(function() {
    $("#select_search").change(function() { 
      //alert('hi');
      var pbvalue = $("#select_search").val();
       //console.log(pbvalue);
      if(pbvalue != "") {
        $.ajax({
          url:"getslectv.php",
          data:{p_id:pbvalue},
          type:'GET',
          success:function(data) {
             var sd = $.trim(data);
              $("#abc").html(sd);
   
          }
        });
      }
    });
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
                <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">Tender Qualify Status</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
               
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
        
                                      
                                        
                                        <?php
   


                                         ?>
                    <div class="col-lg-12">
                        <div class="panel panel-default">

                            <div class="panel-heading" style="height: 40px;">
                               
                             <form name='search' method='get'>
                            <div class="row" style="float: right;"> 
                              <div class=col-lg-4>
                                <select  name="select_search"  id="select_search" style="height: 20px;">

                                                 <option value>--select by search--</option>
                                                  <option value="tndrnum">Tender number</option>
                                                  <option value = "segment">Segment Type</option>
                                                  <option value = "tndvle">Cost</option>
                                                  <option value = "tndorg">Department</option>
                                                  <option value = "qfist">Technically</option>
                                                  <option value="qfistf">Financially</option>
                                                   <option value="qfistnd">Tender Status</option>
                                                   <option value="chkbxval">Position</option>
                                                 </select>
                                               </div>
                              
                             
                               <div id="abc" class="col-lg-3" style="margin-right: 10px;">
                                   <input type="text" name="slect_nm" id="slect_nm" >
                                      </div>
                            
                                   <div class="col-lg-2" style="margin-left: 46px;" >
                 
              <input type='submit' value='Search' class="btn btn-success btn-xs">
            </div>
          </div>
                </form>
          
                    <?php if(isset($_GET['select_search'])) { // Show Only if Search Action Performed ?>
                <span style="float:left; padding-left:550px;margin-top:1px;">
                  <button onClick='javascript:location.href="tqualifystatus.php"' class="btn btn-primary btn-xs">Refresh</button>
                </span>
              <?php } ?>

                                
                            </div>
                            <!-- /.panel-heading -->

                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" id='tqualify_table' style="width:100%;" border='2'>

                      <thead> 

                      <tr style="background-color:#a2fc8b;">   
                         <th>#</th>
                        <th>Tender Number</th> 
                        <th>Segment Type</th>
                        <th>Cost</th>
                        <th>Department</th>
                        <th>Technically</th>
                        <th>Finacially</th>
                        <th>Tender Status</th> 
                        <th>Position</th> 
                        <th>Details</th>
                                            </tr> 
                               
                                        </thead> 

                                         <tbody>
                     
                     
   <?php
   $cond='';
        if(isset($_GET['select_search']))  
        {

        if($_GET['select_search'] == 'tndrnum') {
         $searchtype = mysqli_real_escape_string($con,$_GET['slect_nm']);
         $cond ="AND x.`tndrnum` LIKE '%$searchtype%'";
         $result=mysqli_query($con, "SELECT x.*, y.`tndrnum`,`segment`,`onsubdt`,`offsubdt`,z.`department`, x.`id` as t_id FROM `tend_techbid` x, `tend_searching` y, `tend_department` z WHERE x.`tndrnum`= y.`tndrnum` AND x.`tndorg`=z.`id` AND x.`status`='1' $cond ORDER BY x.`id` DESC");
         
        }
          elseif($_GET['select_search']=='segment'){
          $searchtype = mysqli_real_escape_string($con,$_GET['slect_nm']);
          echo $searchtype;
          $cond="AND y.`segment` LIKE '%$searchtype%' ";
          $result=mysqli_query($con, "SELECT x.*, y.`tndrnum`,`segment`,`onsubdt`,`offsubdt`,z.`department`, x.`id` as t_id FROM `tend_techbid` x, `tend_searching` y, `tend_department` z WHERE x.`tndrnum`= y.`tndrnum` AND x.`tndorg`=z.`id` AND x.`status`='1' $cond ORDER BY x.`id` DESC");
        }
        elseif($_GET['select_search']=='tndvle') {
          $searchtype = mysqli_real_escape_string($con,$_GET['slect_nm']);
          //echo $searchtype;
         $cond = "AND x.`tndvle` = '$searchtype'";  
         //echo $cond;   
         $result=mysqli_query($con, "SELECT x.*, y.`tndrnum`,`segment`,`onsubdt`,`offsubdt`,z.`department`, x.`id` as t_id FROM `tend_techbid` x, `tend_searching` y, `tend_department` z WHERE x.`tndrnum`= y.`tndrnum` AND x.`tndorg`=z.`id` AND x.`status`='1' $cond ORDER BY x.`id` DESC");   
        }
        elseif ($_GET['select_search']=='tndorg') {
          $searchtype = mysqli_real_escape_string($con,$_GET['slect_nm']);
          $cond="AND z.`department`  LIKE '%$searchtype%' ";
          $result=mysqli_query($con, "SELECT x.*, y.`tndrnum`,`segment`,`onsubdt`,`offsubdt`,z.`department`, x.`id` as t_id FROM `tend_techbid` x, `tend_searching` y, `tend_department` z WHERE x.`tndrnum`= y.`tndrnum` AND x.`tndorg`=z.`id` AND x.`status`='1' $cond ORDER BY x.`id` DESC");
        }
        elseif($_GET['select_search'] == 'qfist'){
           $searchtype = mysqli_real_escape_string($con,$_GET['slect_nm']);
          
           $cond="AND a.`qfist`='$searchtype'";
           $result=mysqli_query($con, "SELECT x.*, y.`tndrnum`,`segment`,`onsubdt`,`offsubdt`,z.`department`,a.`tech_id`,`qfist`,`qfistf`,`qfistnd`,`chkbxval`, x.`id` as t_id FROM `tend_techbid` x, `tend_searching` y, `tend_department` z,`tend_techbid_flowup` a WHERE x.`tndrnum`= y.`tndrnum` AND x.`tndorg`=z.`id` AND x.`id`=a.`tech_id` AND x.`status`='1' AND a.`status`='1' $cond ORDER BY x.`id` DESC");

        }
        elseif($_GET['select_search'] == 'qfistf'){
          $searchtype = mysqli_real_escape_string($con,$_GET['slect_nm']);
          $cond="AND a.`qfistf`='$searchtype'";
          $result=mysqli_query($con, "SELECT x.*, y.`tndrnum`,`segment`,`onsubdt`,`offsubdt`,z.`department`,a.`tech_id`,`qfist`,`qfistf`,`qfistnd`,`chkbxval`, x.`id` as t_id FROM `tend_techbid` x, `tend_searching` y, `tend_department` z,`tend_techbid_flowup` a WHERE x.`tndrnum`= y.`tndrnum` AND x.`tndorg`=z.`id` AND x.`id`=a.`tech_id` AND x.`status`='1' AND a.`status`='1' $cond ORDER BY x.`id` DESC");
        }
        elseif($_GET['select_search'] == 'qfistnd'){
          $searchtype = mysqli_real_escape_string($con,$_GET['slect_nm']);
          $cond="AND a.`qfistnd`='$searchtype'";
          $result=mysqli_query($con, "SELECT x.*, y.`tndrnum`,`segment`,`onsubdt`,`offsubdt`,z.`department`,a.`tech_id`,`qfist`,`qfistf`,`qfistnd`,`chkbxval`, x.`id` as t_id FROM `tend_techbid` x, `tend_searching` y, `tend_department` z,`tend_techbid_flowup` a WHERE x.`tndrnum`= y.`tndrnum` AND x.`tndorg`=z.`id` AND x.`id`=a.`tech_id` AND x.`status`='1' AND a.`status`='1' $cond ORDER BY x.`id` DESC");
        }
        elseif($_GET['select_search'] == 'chkbxval'){

          $searchtype = mysqli_real_escape_string($con,$_GET['slect_nm']);
           $chkvl=substr($searchtype,1);

          $cond="AND a.`chkbxval`='$chkvl'";
          $result=mysqli_query($con, "SELECT x.*, y.`tndrnum`,`segment`,`onsubdt`,`offsubdt`,z.`department`,a.`tech_id`,`qfist`,`qfistf`,`qfistnd`,`chkbxval`, x.`id` as t_id FROM `tend_techbid` x, `tend_searching` y, `tend_department` z,`tend_techbid_flowup` a WHERE x.`tndrnum`= y.`tndrnum` AND x.`tndorg`=z.`id` AND x.`id`=a.`tech_id` AND x.`status`='1' AND a.`status`='1' $cond ORDER BY x.`id` DESC");
        }
    
        
       
        }      

else{
      $result = mysqli_query($con, "SELECT x.*, y.`tndrnum`,`segment`,`onsubdt`,`offsubdt`, x.`id` as t_id FROM `tend_techbid` x, `tend_searching` y WHERE x.`tndrnum`= y.`tndrnum` AND x.`status`='1' ORDER BY x.`id` DESC"); 
    }
    $i=1;
    while($fetch=mysqli_fetch_object($result))
    {
                     
                     
                     
    ?>                 
                          <tr>  
                        <td><?php echo $i; ?></td> 
                        <td><?php echo $fetch->tndrnum; ?></td>
                        <td><?php echo $fetch->segment; ?></td>
                        <td><?php echo $fetch->tndvle; ?></td>
                        <td><?php 
                      
                                            $depts = $fetch->tndorg;
                                            $orgnsqr = mysqli_query($con, "SELECT `department` FROM `tend_department` WHERE `id`='$depts'");
                                            $fthorgns = mysqli_fetch_object($orgnsqr);
                                            echo $fthorgns->department;

                         ?></td>
                         <?php 
                            $sectrst= mysqli_query($con, "SELECT * FROM `tend_techbid_flowup` WHERE `tech_id` ='$fetch->id'");
                            $fetqfs= mysqli_fetch_object($sectrst);
                         
                          ?>
                        <td><?php 
                               if(!isset($fetqfs->qfist) || $fetqfs->qfist =="" ){
                                echo "NA";
                               } else { 
                         echo $fetqfs->qfist; 
                        } ?></td>
                        <td><?php 
                         if(!isset($fetqfs->qfistf) || $fetqfs->qfistf =="" ){
                          echo "NA";

                         } else {
                          echo $fetqfs->qfistf; 
                         }
                        
                        ?></td>
                        
                        <td><?php 
                         if(!isset($fetqfs->qfistnd) || $fetqfs->qfistnd =="" ){
                          echo "NA";
                         } else{
                        echo $fetqfs->qfistnd;
                         }
                         ?></td>
                        
                        <td>
                           <?php
                         if(!isset($fetqfs->qfistnd) || $fetqfs->qfistnd =="" || $fetqfs->chkbxval =="0"){
                         echo "NA";   
                        }
                        else
                        { 
                         echo 'L'.$fetqfs->chkbxval;
                           }
                          ?>
                       </td>
                        <td>
                          <?php if(!isset($fetqfs->status) || $fetqfs->status==0){ ?>
                         <?php //echo "NA"; 
                         ?>
                        <?php } else{ ?>
                        <a href="tndfolwupvw.php?id=<?php echo $fetch->id; ?>" style="text-decoration: none;" class="btn btn-primary btn-xs"><b>View </b></a>
                       <?php  } ?>
                        </td>
                    </tr>
                    





                                     
<?php  $i++; } ?>
   </tbody>
                              </table>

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
      
    
    <?php require_once('../footer.php'); ?>
    </div>
    <!-- /#wrapper -->      

    <!-- Metis Menu Plugin JavaScript -->
    <script src="../js/metisMenu.min.js"></script>

    <!-- Custom Theme JavaScript -->
    <script src="../js/startmin.js"></script>
 </body>      
  </html>
      
        