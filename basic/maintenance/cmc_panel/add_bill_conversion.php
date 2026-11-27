<?php
require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include_once('../../workflownotif.php');  // Workflow Notification ?>

<?php
if(isset($_GET['p_id']))
{
  $p_id= $_GET['p_id'];
              $s_id = $_GET['sub_id'];
              $habitat = $_GET['habitat'];
              $unit_fetch = $_GET['unit'];
if(isset($_POST['unitsbmt']))
{
        $empid = $_SESSION['ERP_SESS_ID'];

    //print_r($_POST);
  $total_count = $_POST['grand'];
  $current_date = date('Y-m-d');
 $check = $_POST['chkbox_ind'];
 $total = count($check);
   $total;

    for($i = 0; $i < $total; $i++) { 

     $chk = $_POST['chkbox_ind'][$i];
    
     
     if(isset($_POST['convert'.$chk]))
{
    $con_val =  mysqli_real_escape_string($con,$_POST['convert'.$chk]);
     
// echo $con_val;
 $ref_date = $_POST['ref_dt'.$chk];

// echo $ref_date;

$ref_qty = $_POST['ref_qty'.$chk];
$dur_count = $_POST['total_ucbp'];
 $insert = mysqli_query($con,"INSERT INTO `main_bill_conversion` (`period_date`,`unit`,`conversion`,`project_id`,`subprj_id`,`habitatname`,`total_ucbp`,`dur_count`,`status`,`today_date`) VALUES ('$ref_date', '$ref_qty','$con_val','$p_id','$s_id','$habitat','$dur_count','$total_count','1','$current_date')");
         $last_id = mysqli_insert_id($con);


}
}
  if($insert){
      $msg="CMC added";
      ?>
      <script type="text/javascript">
                            setTimeout(function(){location.href="bill_conversion.php?message=<?php echo $msg; ?>&p_id=<?php echo $p_id; ?>&sub_id=<?php echo $s_id; ?>"} , 100);
                        </script>
                        <?php 
      // header("Location:bill_conversion.php?msg=$msg&p_id=$p_id&sub_id=$s_id&habitat=$habitat&unit=$unit_fetch");

  }
  else {
       $insert="Denied CMC...retry again";
}

 $eq =mysqli_query($con,"SELECT pname FROM `prj_project` WHERE `id`=".$p_id);
         $efq=mysqli_fetch_object($eq);
         $prj_name=$efq->pname;
$eqs =mysqli_query($con,"SELECT spname FROM `prj_subproject` WHERE `id`=".$s_id);
         $efqs=mysqli_fetch_object($eqs);
         $sprj_name=$efqss->spname;
   $frstapprvr ="89,615";
   $status_type = "Converted For Billing";
   $notmsg = "Bill Of  ". $con_val . " unit ". $status_type . "  By ".$_SESSION['ERP_SESS_FULLNAME'] ." for project " . $prj_name ." , subproject  ". $sprj_name ." and habitat " . $habitat;
     sendWfnotification($con,$notmsg,$last_id,"CMC Bill Conversion",$habitat,"",$frstapprvr,"maintenance/cmc_panel/project_billing_details.php",$empid);
}
}
?>
 

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>CMC Project Bill : Suryam Group</title>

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
            <?php
 if(isset($_GET['p_id']) && ($_GET['sub_id']))
             {
              $p_id= $_GET['p_id'];
              $s_id = $_GET['sub_id'];
              $habitat = $_GET['habitat'];
            }
                    ?>
            <div id="page-wrapper">
                <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">CMC Bill Conversion Add</h4>
                         <span><button onClick='javascript:location.href="bill_conversion.php?p_id=<?php echo $p_id;?>&sub_id=<?php echo $s_id;?>"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;margin-bottom: 20px;">Back to List</button>
                         </span>
                            <?php if(isset($_GET['msg'])) { 
                   $msg = $_GET['msg'];
                  echo "<i style=color:#33D15B;>".$msg."</i>";
                   } ?>
                   <?php if(isset($msgel)) { echo "<i style=color:#D71313;>".$msgel."</i>"; } ?> 
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
               
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
                  <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            
                            <!-- /.panel-heading -->
                            <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                            <div class="panel-body">
 
                                <div class="table-responsive">
                                 
                                    <table class="table table-striped" id="maintain_table">
                                        <thead> 
                                            <tr> 
                                              <th><input type="checkbox" name="chkbox_all" id="chkbox_all" class="form-check-input check" ></th>
                                                <th>Period</th>
                                                <th>Unit</th>
                                                
                                                <th>Converted</th>
                                                <th>Pending</th>
                                                <th>Convert</th> 
                                               
                                            </tr> 
                                        </thead> 
                                        <tbody>

<?php
             if(isset($_GET['p_id']) && ($_GET['sub_id']))
             {
              $p_id= $_GET['p_id'];
              $s_id = $_GET['sub_id'];
              $habitat = $_GET['habitat'];
                    // echo"SELECT x.*,y.* FROM main_prj_details x,main_prj y WHERE y.project='$p_id' AND y.sub_project = '$s_id'AND x.habitat='$habitat' AND x.unique_id = y.unique_id ";
                // $abc = mysqli_query($con,"SELECT * FROM `prj_valuation` WHERE `project_id`='$p_id' AND `subprj_id` = '$s_id'");
                $cde = mysqli_query($con,"SELECT x.*,y.*,z.* FROM main_prj_details x,main_prj y,main_valuation_add z WHERE y.project='$p_id' AND y.sub_project = '$s_id' AND y.project=z.project_id AND y.sub_project= z.subproject_id AND x.habitat='$habitat' AND x.unique_id = y.unique_id ");
                $last = mysqli_query($con,"SELECT x.*,y.*,z.* FROM main_prj x,main_prj_details y,main_valuation_add z WHERE x.id = y.p_id AND x.project = '$p_id' AND x.sub_project = '$s_id' AND x.project=z.project_id AND x.sub_project= z.subproject_id AND  y.habitat = '$habitat'ORDER BY y.id DESC LIMIT 1");
                                   if(mysqli_num_rows($last) > 0)
                            {                           
                            $fetch_last = mysqli_fetch_object($last);
                             $last_date = $fetch_last->date ;
                        }
                        if(mysqli_num_rows($cde)>0){
                             // echo"SELECT x.*,y.*,z.*,a.omdate FROM main_valuation_add x,main_prj_details y,main_prj z,main_accept a WHERE z.project='$p_id' AND z.sub_project = '$s_id' AND z.unique_id = y.unique_id AND y.habitat ='$habitat' AND x.project_id = z.project and x.subproject_id = z.sub_project AND x.project_id = a.p_id and x.subproject_id = a.s_id AND y.habitat=a.habitat order by y.id DESC LIMIT 1";
                  $result = mysqli_query($con,"SELECT x.*,y.*,z.*,a.omdate FROM main_valuation_add x,main_prj_details y,main_prj z,main_accept a WHERE z.project='$p_id' AND z.sub_project = '$s_id' AND z.unique_id = y.unique_id AND y.habitat ='$habitat' AND x.project_id = z.project and x.subproject_id = z.sub_project AND x.project_id = a.p_id and x.subproject_id = a.s_id AND y.habitat=a.habitat AND a.omdate!='0000-00-00'  order by y.id DESC LIMIT 1");
                }
                else{
                    // echo"SELECT x.*,y.*,a.omdate FROM main_valuation_add x,main_prj_add y,main_accept a WHERE x.project_id='$p_id' AND x.subproject_id = '$s_id'AND y.habitatname='$habitat' AND x.project_id = y.project_id and x.subproject_id = y.subprj_id AND x.project_id = a.p_id and x.subproject_id = a.s_id AND y.habitatname=a.habitat";
                  $result = mysqli_query($con,"SELECT x.*,y.*,a.omdate FROM main_valuation_add x,main_prj_add y,main_accept a WHERE x.project_id='$p_id' AND x.subproject_id = '$s_id'AND y.habitatname='$habitat' AND x.project_id = y.project_id and x.subproject_id = y.subprj_id AND x.project_id = a.p_id and x.subproject_id = a.s_id AND y.habitatname=a.habitat AND a.omdate!='0000-00-00' LIMIT 1");
                }
while($fetch=mysqli_fetch_object($result))
        {
 
                                  $mode_alt = mysqli_query($con,"SELECT * FROM main_valuation_add WHERE `project_id`='$p_id' AND `subproject_id` = '$s_id' AND status = '1'");
                                  if(mysqli_num_rows($cde)>0)
                                  {
                                    $last_date=$fetch->omdate;
                                  }
                                  else{
                                      $last_date=$fetch->omdate;
                                  }
                                  if(mysqli_num_rows($mode_alt)>0)
                                  {
                                    $fetch_mode = mysqli_fetch_object($mode_alt);
                                  // echo $fetch_mode->mode;
                                  
                                   if( $fetch_mode->mode == 'Monthly')
                                   {
                                    $time_period = 1;
                                   }
                                   else if( $fetch_mode->mode == 'Quarterly')
                                   {
                                    $time_period = 3;
                                   }
                                    else if( $fetch_mode->mode == 'Half Yearly')
                                   {
                                    $time_period = 6;
                                   }
                                    else if( $fetch_mode->mode == 'Yearly')
                                   {
                                    $time_period = 12;
                                   }
                                  $duration = $fetch_mode->cmc_per;
                                  $date = new DateTime($last_date);
                            $date->modify('+'.$duration.'Year');
                            $last_dur = $date->format('Y-m-d');
                            $today_date = date('Y-m-d');
                            if($today_date < $date)
                            {
                              if($fetch_mode->mode == 'Monthly')
                              {
                              $count = ($duration*12)/1;
                            }
                            else if($fetch_mode->mode == 'Quarterly')
                              {
                              $count = ($duration*12)/3;
                            }
                             else if($fetch_mode->mode == 'Half Yearly')
                              {
                              $count = ($duration*12)/6;
                            }
                              else if($fetch_mode->mode == 'Yearly')
                              {
                              $count = ($duration*12)/12;
                            }
                      
                            for($i = 0;$i < $count;$i++)
                            {
                              $date = new DateTime($last_date);
                               
                            $date->modify('+'.$time_period.'month');
                             $last_date = $date->format('Y-m-d');
                             // $last_date = new DateTime($date);

                            // $today_date = date('Y-m-d');

                            $arr[] = $last_date;
                            }
                              $count_all= count($arr);
                             $today_date = date('Y-m-d');
                             // $today_date = new DateTime("2021-05-24");

                       }
                                  }
                                   else{
                                    $last_dur = '0000-00-00';
                                    $arr[]=0;
                                     $count_all= 0;
                                     $arr_normal[] = 0;
                             $today_date = date('Y-m-d');
                                  }
                                
                                
            // $max = 1200;
            $newNumbers = array_filter(
                $arr,
                function ($value) use($today_date) {
                    return ($value <= $today_date );
                }
            );
           
             if(!empty($newNumbers))
            {
              $count = count($newNumbers);
         }
         else{
         $count = 0;
         // $newNumbers[]=0;
         }
               //print_r($newNumbers);

                            
             }                
                          
           
             ?> 
             <?php
              $i = 1;
      if(empty($newNumbers))
            {
              $count = 0;
              $qty = 0;
            $convert = 0;
            $pending = 0;
          }
          else{
            foreach ($newNumbers as $value) {
              ?>
              <tr>
                  <td><input type="checkbox" name="chkbox_ind[]" id="chkbox_ind[]" class="form-check-input check" value="<?php echo $i; ?>" ></td>
            <td><?php echo $value; ?>
              <input type="hidden" name="ref_dt<?php echo $i;?>" id="ref_dt<?php echo $i;?>" value="<?php echo $value;?>" class='form-control'>
            </td> 
             <td>
              <?php
                $abc = mysqli_query($con,"SELECT x.id as xid,z.qty,z.id as zid FROM prj_order x,prj_order_details y,prj_order_add z WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '$p_id' AND y.sp_name = '$s_id' AND z.habitatname = '$habitat'"); 
                   if(mysqli_num_rows($abc)>0) 
                   {
                    $fetch_qty = mysqli_fetch_object($abc);
                    echo $qty = $fetch_qty->qty;

                  }
                  else{
                    $result = mysqli_query($con,"SELECT qty FROM `main_prj_add` WHERE  `project_id`= '$p_id' AND`subprj_id` ='$s_id' AND `habitatname`= '$habitat'"); 
                     if(mysqli_num_rows($result)>0) 
                   {

                    $fetch_qty = mysqli_fetch_object($result);
                    echo $qty = $fetch_qty->qty;
                  }
                  else{
                     $qty = 0;
                  }
                  }
              ?>
              <input type="hidden" name="ref_qty<?php echo $i;?>" id="ref_qty<?php echo $i;?>" value="<?php echo $unit_fetch;?>" class='form-control qty'>
            </td>
           
            <td>
              <?php
              // echo"SELECT *,sum(`conversion`) as sum_convert FROM `main_bill_conversion` WHERE`period_date` ='$value' AND `unit` = '$qty' AND `project_id` = '$p_id' AND `subprj_id`= '$s_id' AND `habitatname` = '$habitat'";
               $converted = mysqli_query($con,"SELECT sum(`conversion`) as sum_convert FROM `main_bill_conversion` WHERE`period_date` ='$value' AND `unit` = '$qty' AND `project_id` = '$p_id' AND `subprj_id`= '$s_id' AND `habitatname` = '$habitat'");
               if(mysqli_num_rows($converted)>0)
               {
                $fetch_value = mysqli_fetch_object($converted);
                
                  echo $convert = $fetch_value->sum_convert;
                
              }
                else{
                   echo $convert = 0;
                }
               
              ?>
            </td>
            <td>
              <?php
               $pending = $qty-$convert;

               ?>
               
               <span type="hidden" id="ebidv<?php echo $i;?>" class="pending"><?php echo $pending;  ?></span>
               
            </td>
            <td><input type="text" name="convert<?php echo $i;?>" id="convert<?php echo $i;?>" class="form-control total" readonly <?php if(mysqli_num_rows($converted)>0)
               { if($qty == $convert){echo "disabled";}}?> ></td>
            </tr>
             <?php
             $i++;
            }
          }  
            ?>
             <tr>
                   <td><span></span></td>
                    <td>Total:
                      <input type="hidden" name="grand" id="grand" value="<?php echo $count; ?>" class="form-control"></td>
                   <td><?php 
                   if($count == '0' || $qty == '0')
                   {
                    echo $total = 0;
                   }
                   else{
                   echo $total = $count*$qty; 
                 }
                   ?>
                     <input type="hidden" name="total_ucbp" id="total_ucbp" value="<?php echo $total; ?>" class="form-control"></td>
                   </td>
                    <td>
                      <?php
                      $converted = mysqli_query($con,"SELECT sum(`conversion`) as sum_convert FROM `main_bill_conversion` WHERE `project_id` = '$p_id' AND `subprj_id`= '$s_id' AND `habitatname` = '$habitat' AND status='1'"); 
                      
                      if(mysqli_num_rows($converted)>0)
                      {
                        $total_convert = mysqli_fetch_object($converted);
                        echo $total_convert->sum_convert;
                      }
                      ?>
                    </td>
                    <td><span id="pend_load"></span></td>
                    <td><span id="input_sum"></span></td>
                  </tr>
         <?php } ?>
                            </tbody>
                                    </table>
                                        
                                </div>
                                <!-- /.table-responsive -->
                                
                            </div>
                            <!-- /.panel-body -->
                             <div class="col-lg-12">
                <input type="submit" name="unitsbmt"  id="unitsbmt" value="SUBMIT"   class="btn btn-success mr-2" style="float: right; margin-top: 20px; " >    
            </div>
            </form>
            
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
                                        $('#chkbox_all').click(function() {
                                        if ($(this).is(':checked')) {
                                        $('.check').prop('checked', true);

                                        } else {
                                        $('.check').prop('checked', false);

                                        }
                                        });
                                   
                                        </script>

                                        <script type="text/javascript">
                                             
                                          
                                         $(".check").click(function(){
                                          // alert("done");
                                         var sList = "";
$('.check').each(function () {
     var chk = $(this).val();
     // alert(chk);

    if ($(this).is(':checked')) {
           
    
  $("#convert"+chk).prop('readonly', false);
  $("#convert"+chk).prop('required', true);
   $("#convert"+chk).keyup(function(){
  var max = parseInt($("#ebidv"+chk).text());
  // alert(max);
  var input = parseInt($("#convert"+chk).val());
  // alert(input);
  if(max<input)
  {
    $("#convert"+chk).val(max);
    getTotal();

  }
  // alert(max);
});
  
}
else{
$("#convert"+chk).prop('readonly', true);
$("#convert"+chk).prop('required', true);

$("#convert"+chk).val("");
 getTotal();

}

});
                                         }); 
                                        
                                        </script>
                                         <script type="text/javascript">

                                          $("#unitsbmt").click(function(){
                                            var checked = $(".check:checked").length > 0;
                                            if (!checked){
                                                alert("Please check at least one checkbox");
                                                return false;
                                                
                                            }
                                           
                                        });
                                        </script>
    <script type="text/javascript">
      $(document).ready(function() { 
          
getTotald();
 $(".total").keyup(function(){
 
  getTotal();
       });       
      });
    
       function getTotald()
      {
        //alert('hi');
        var diftol=0 ;
        $( ".pending" ).each(function() {

               diftol += Number($( this ).text());
               // alert(diftol);
            });
        $('#pend_load').text(diftol);
      }

      function getTotal()
      {
        var amt=0 ;
        $( ".total" ).each(function() {

               amt += Number($( this ).val());

                // alert(amt);
            });
        $('#input_sum').text(amt);
      }
    </script>
   <!--  <script type="text/javascript">
      $(".total").keyup(function(){
var max= $('#ref_qty<?php echo $i;?>').val();
      });
    </script> -->

</html>

