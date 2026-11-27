<?php
require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
error_reporting(0);
if(isset($_GET['unique'])&& isset($_GET['unit']))
{
  $unique = $_GET['unique'];
  $unit = $_GET['unit'];
  $p_id = $_GET['project'];
  $sub_id = $_GET['subproject'];
  $dist = $_GET['dist'];
  $block = $_GET['block'];
  $gp = $_GET['gp'];
  $vill = $_GET['village'];
  $habitat = $_GET['habitat'];
  $date = $_GET['commison_date'];


?>



<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>CMC Maintenance : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">

        

        <!-- Morris Charts CSS -->
        <link href="../../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
        
         <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
        
        <link rel="shortcut icon" href="../../images/favicon.png" />
        <!-- Data tables-->
          <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
        <!-- // -->

        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>

<script>
  $(document).ready(function() {
    $('#maintain_table').DataTable({
        responsive: true,
        pagingType: "full_numbers",
        
        "bDestroy": true
    });
  });
</script>
    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               
               <?php require_once('../../header.php'); // include Header Portion ?>
               
               <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
                <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">Water Treatment Plant Testing</h4>
                        <span><!-- <button onClick='javascript:location.href="unittestingreport.php?p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;margin-bottom: 20px;">Back to List</button> -->
                          <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold; float: right;margin-bottom: 20px;">Back to List</button>
                  </span>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
                <div class="row">
                  <div class="col-lg-3">
                    <label for="project">Project:</label>
                    <?php
                    $prj_name = mysqli_query($con,"SELECT pname FROM `prj_project` WHERE id = '$p_id' AND status='1'");
                             $f_prj_name = mysqli_fetch_object($prj_name);
                             echo $f_prj_name->pname;?>
                        
                 
                  </div>
                  <div class="col-lg-3">
                    <label for="project">Sub Project:</label>
                    <?php
                    $sub_prj_name = mysqli_query($con,"SELECT spname FROM `prj_subproject` WHERE id = '$sub_id' AND status='1'");
                             $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                             echo $f_subprj_name->spname;
                        
                        
                    ?>
                  </div>
                    <div class="col-lg-3">
                    <label for="project">Distict:</label>
                    <?php
                      $dist_name = mysqli_query($con,"SELECT distname FROM `prj_district` WHERE id = '$dist' AND status='1'");
    $f_dist_name = mysqli_fetch_object($dist_name);
    echo $f_dist_name->distname;
                        
                        
                    ?>
                  </div>
                  <div class="col-lg-3">
                    <label for="project">Block:</label>
                    <?php
                      $block_name = mysqli_query($con,"SELECT blockname FROM `prj_block` WHERE id = '$block' AND status='1'");
  $f_block_name = mysqli_fetch_object($block_name);
    echo $f_block_name->blockname;
                        
                        
                    ?>
                  </div>
                  <div class="col-lg-3">
                    <label for="project">Gram Panchayat:</label>
                    <?php
                     $gname = mysqli_query($con,"SELECT gpname FROM `prj_gpanchayat` WHERE id = '$gp'AND status='1'");
  $f_gp_name = mysqli_fetch_object($gname);
  echo $f_gp_name->gpname;
                        
                        
                    ?>
                  </div>
                   <div class="col-lg-3">
                    <label for="project">Village:</label>
                    <?php
                     $vname = mysqli_query($con,"SELECT villagename FROM `prj_village` WHERE id = '$vill'AND status='1'");
  $f_v_name = mysqli_fetch_object($vname);
  echo $f_v_name->villagename;
                        
                        
                    ?>
                  </div>
                   <div class="col-lg-3">
                    <label for="project">Habitat:</label>
                    <?php
                   
  echo $habitat;
                        
                        
                    ?>
                  </div>
                  <div class="col-lg-3">
                    <label for="project">Commissioning Date:</label>
                    <?php
                   
  echo $date;
                        
                        
                    ?>
                  </div>
                </div>
                <div class="row">
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="unit">UNIT:</label>
                    <select name="unit" id="unit" class="form-control">
                      <option value="">--SELECT UNIT--</option>
                      <?php
                      for($i=1;$i<=$unit;$i++)
                      {
                      ?>
                      <option value="<?php echo $i;?>"><?php echo $i; ?></option>
                      <?php
                    }
                    ?>
                    </select>
                  </div>
                </div>
                <input type="hidden" name="unique" id="unique" value="<?php echo $unique;?>">
                </div>
               
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
                  <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" id="maintain_table">
                                        <thead> 
                                            <tr> 
                                                <th>SlNO</th>
                                                <th>Test Date</th>
                                                <th>Letter No</th>
                                                <th>Standard Value</th>
                                                <th>Raw Water </th>
                                                <th>Filter Water </th>
                                                <th>Backwash Date</th>
                                                <th>Photo Of Letter</th>
                                                <th>Testing Photo</th>
                                                <th>Issue Raise</th>
                                                <th>Issuue Close</th>
                                                <th>Issue Details</th>
                                            </tr> 
                                        </thead> 
                                        <tbody>
                                          
<?php
              
                    
                $result = mysqli_query($con,"SELECT * FROM `main_test_report` WHERE `status`='1' AND `unique_id`='$unique'  ORDER BY `id` ASC"); 
                    
       
     
$i=1; 
    while($fetch=mysqli_fetch_object($result))
        {
?>
                                   
                                                <tr>  
                        <td><?php echo $i; ?></td> 
                        <td><?php echo $fetch->date;?></td>
                        <td>
                        <?php 
                        $up_query=mysqli_query($con,"SELECT * FROM `main_test_update` WHERE `unique_id`='$fetch->unique_id' AND `status`='1'");
                      
                        if(mysqli_num_rows($up_query)>0)
                        {
                          $fetch_letter = mysqli_fetch_object($up_query);
                          echo $fetch_letter->letter_no;
                        }
                        else{
                          echo "No Update";
                        }


                        ?></td>
                        <td><?php echo $fetch->standard_val;?></td>
                        <td><?php echo $fetch->raw_water_value;?></td>
                        <td><?php echo $fetch->treated_water_value;?></td>
                        <td>
                          <?php

                          $backwash_date = mysqli_query($con,"SELECT `present_date` FROM `main_backwash_update` WHERE `unique_id` = '$fetch->unique_id' AND `status`='1' ORDER BY `id` DESC LIMIT 1");
                          if(mysqli_num_rows($backwash_date)>0)
                          {
                          $fetch_date = mysqli_fetch_object($backwash_date);
                          echo $fetch_date->present_date;
                        }
                        else
                        {
                          echo "No Updates";
                        }
                          ?>
                        
                        </td>
                        <td>
                          <?php
                          if(mysqli_num_rows($up_query)>0)
                          {
                                           $arr_doc=array();
                                           $update_doc = mysqli_query($con,"SELECT * FROM `main_test_pic_attach_update` WHERE `update_id` = '$fetch_letter->id' AND `status` ='1'");
                                           while($fetch_doc = mysqli_fetch_object($update_doc))
                                           {
                                            $arr_doc[]=$fetch_doc->picture_name;
                                           }
                                           ?>
                                         
                                                      <?php
                                                      if (!empty($arr_doc))
                                                      {
                                                       ?>
                                                       <ul>
                                                       <?php
                                                      foreach ($arr_doc as $document)
                                                      {
                                                      ?>

                                                      <li><a href="testingwater_doc/<?php echo $document; ?>" target="_blank"><?php echo $document; ?></a></li>
                                                      <?php
                                                      }
                                                      ?>
                                                    </ul>
                                                    <?php
                                                     
                                                    }
                                                  
                                                    
                                                  }
                                                    else{
                                                      echo "No Update";
                                                    }
                                                      ?>
                                                      </td>

                             <td>
                                                      <?php $file_array = $fetch->testing_photo;
                                                      $array = explode(",",$file_array);
                                                      // print_r ($array);

                                                      ?>
                                                      <ul> 
                                                      <?php
                                                      foreach ($array as $value)
                                                      {
                                                      ?>
                                                      <li><a href="testingwater_update/<?php echo $value; ?>" target="_blank"><?php echo $value; ?></a></li> 
                                                      <?php
                                                      }
                                                      ?>
                                                      </ul> 
               
                                                     </td>
                        <td>
                          <?php
                          $issue_date = mysqli_query($con,"SELECT * FROM `main_issue` WHERE `unique_id`='$fetch->unique_id'");
                          if(mysqli_num_rows($issue_date)>0)
                          {
                            $issue_raise = mysqli_fetch_object($issue_date);
                            echo $issue_raise->present_date;
                          }

                          ?>
                        </td>
                        <td>
                           <?php
                          $issue_close = mysqli_query($con,"SELECT present_date FROM `main_issue_solve` WHERE `unique_id`='$fetch->unique_id' AND `issue_id`='$issue_raise->id' AND `i_status`='closed'");

                          if(mysqli_num_rows($issue_close)>0)
                          {
                            $issue_close = mysqli_fetch_object($issue_close);
                            echo $issue_close->present_date;
                          }
                          else{
                            echo "Yet To Close";
                          }

                          ?>
                        </td>
                        <td><a href="testissue_followuo.php?unique=<?php echo $fetch->unique_id;?>&id=<?php echo  $issue_raise->id;  ?>&issue_date=<?php echo $issue_raise->issue_date;?>&issue=<?php echo $issue_raise->issue;?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>ISSUE DETAILS</b></a></td>

                    </tr>
                    <?php $i++; } ?>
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
            <!-- /#page-wrapper -->
        <?php require_once('../../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

    </body>
    <script type="text/javascript">
         $(document).ready(function(){
    $("#unit").change(function(){
      var unit = $("#unit").val();
      var unique = $("#unique").val();
      // alert(unique);
       if(unit != '')
      {
         $.ajax({
                  url:"testreport.php",
                  data:{s_id:unit,u_id:unique},
                  type:'POST',
                  success:function(data) {

                  var sd = $.trim(data);
                  // alert(sd);
                  $("#maintain_table").html(sd);
                  
                 
      
       }

                });
       }
      
    });
   

  });
    </script>
</html>
<?php
}
?>
