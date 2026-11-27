<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php 
if(isset($_REQUEST['cllt_deduct'])){
  $cllt_deduct_id = $_REQUEST['cllt_deduct'];
  $cllt_name = $_REQUEST['cllt_name'];
  $frmdate = $_REQUEST['frm_dt'];
  $todate = $_REQUEST['to_dt'];
  $org_id = $_REQUEST['orgn'];
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Deduction Followup:" ;} ?> : Suryam Group</title>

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
        <!-- <script src="../js/bootstrap.min.js"></script> -->
    
    <link rel="shortcut icon" href="../images/favicon.png" />
    
<!-- Calendar Date Picker-->
<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script> 

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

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
<script>

  $(function () {

      $('.datetimepicker1').datetimepicker({format:'YYYY-MM-DD'});
      //$('#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});

    });
</script>
<style>
/* panel */ 
.panel {margin-top: 25px;}
.panel .panel-heading { padding: 5px 5px 0 5px;}
.panel .nav-tabs {border-bottom: none;}

/* inactive tabs */ 
.ss > li > a               { background-color: #f5f5f5; color: #676767; border-color: #dddddd; border-width: 1px; padding: 5px 15px; line-height: 2; -webkit-transition: all 0.75s; -moz-transition: all 0.75s; transition: all 0.75s; }} 
.ss > li > a:active        { background-color: #f5f5f5; color: #676767;}
.ss > li > a:focus         { background-color: #f5f5f5; color: #676767;} 
.ss > li > a:hover         { background-color: #eeeeee; color: #676767; border-color: #dddddd;} 

/* active tabs */ 
.nav > li.active > a:hover  {color: #222222;} 


/* buttons */ 
/*.btn-default.btn-outline:active,
.btn-default.btn-outline:focus, 
.btn-default.btn-outline        { color: #676767; border-color: #676767; background-color: transparent; border-width: 2px; -webkit-transition: all 0.25s; -moz-transition: all 0.25s; transition: all 0.25s;}   
.btn-default.btn-outline:hover  { color: #000000; border-color: #000000; background-color: transparent; border-width: 2px; -webkit-transition: all 0.75s; -moz-transition: all 0.75s; transition: all 0.75s; } */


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

                        <h4 class="page-header">NON COLLECTABLE DEDUCTION DETAILS</h4>
                        <?php
                        $sql_orgn = mysqli_query($con,"SELECT organisation FROM prj_organisation WHERE id='$org_id'");
                        $fetch_orgn = mysqli_fetch_object($sql_orgn);
                        ?>
                        <span style="float:right;">
      

         <button onClick="window.location='non_collectable_deduction.php?cmc_org=<?php echo $org_id;?>&cmc_frmdate=<?php echo $frmdate;?>&cmc_todate=<?php echo $todate;?>&tab=item2'" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
      </span>
                          <h5 class="page-header" style="font-weight: bold;text-align:center;"><?php echo $fetch_orgn->organisation;?></h5>

                         <div class="col-lg-3">
                    <div class="form-group">
                        <label for="amount">FROM DATE</label>
                        <div class='input-group datetimepicker1' id='datepicker1'> 
                    <input type="text" name="frmdate" id="frmdate" placeholder="From Date" class="form-control" autocomplete="off"  placeholder="From Date" value="<?php echo $frmdate;?>">  
                    <span class="input-group-addon">                          
                    <span class="glyphicon glyphicon-calendar"></span>                        
                    </span>               
                    </div>
                     
                    </div>
                  </div>
                         <div class="col-lg-3" >
                    <div class="form-group">
                        <label for="amount">TO DATE</label>
                        <div class='input-group datetimepicker1' id='datepicker2'> 
                    <input type="text" name="todate" id="todate" placeholder="To Date" class="form-control" autocomplete="off" value="<?php echo  $todate;?>">  
                    <span class="input-group-addon">                          
                    <span class="glyphicon glyphicon-calendar"></span>                        
                    </span>               
                    </div>
                     
                    </div>
                    
                  </div>
              <div class="col-lg-2" style="padding-top: 10px;">    
                    <input name="submitd" id="submitdt" type="submit" value="Search" class="btn btn-success btn-xs"/>      
                    </div> 
                
                    </div>
                    <!-- /.col-lg-12 -->

                </div>
       
                 <script>
        $(document).ready(function(){
           // $('#organisation').change(function(){
           //      var org1 = $(this).val();
           // });
            $('#submitdt').click(function(){
                var frmdate1 = $('#frmdate').val();
                 var todate1 = $('#todate').val();
                var cllt_id = $('#cllt_d').val();
                var org = '<?php echo $org_id;?>';
                  //alert(org);
                if(frmdate1 != '' || todate1 != ''){
                    $.ajax({
                        url:'check_nondeduc.php',
                        data:{frmdate:frmdate1,todate:todate1,cllt_deduct:cllt_id,orgn:org},
                        type:'POST',
                        success:function(bata){
                            var sdk = $.trim(bata);
                            //alert(sd);
                            $('#tbl').html(sdk);
                            //$('.datetimepicker1').datetimepicker({format:'YYYY-MM-DD'});
                        }

                    });
                }
            });

            
        });
    </script>
                <!-- /.row -->
                <div class="row">
                
                <!-- Body Starts Here -->  
              
        <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
          <form name="form" method="post" class="forms-sample">
        <fieldset>
                    <legend><h5><?php echo $cllt_name;?>:</h5></legend>  
                    <input type="hidden" name="cllt_d"  id="cllt_d" value="<?php echo $cllt_deduct_id ;?>">
        
        <div class="col-lg-12">
          
                 <table class="table table-striped" id="tbl">
                <thead>
                  <tr>
                  <th>SL NO.</th>
                  <th>BILL DATE</th>
                  <th>BILL NO.</th>
                  <th>BILL VALUE</th>
                  <th>DEPT</th>
               
                  <th>ACCPTD</th>
                  <th>DED VAL</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $i = 1;
                  $whr = "";
                   if(isset($frmdate) && $frmdate!== "" && isset($todate) && $todate!== ""){
                              $whr .= "AND y.`coll_date` BETWEEN '".$frmdate."' AND '".$todate."' "; 
                          }
                  $sql = mysqli_query($con,"SELECT x.*,z.amount,y.unique_id FROM coll_cmc_billprint x,cmc_coll_collection y,cmc_coll_non_cllt_deduction z WHERE z.non_collt_deduction='$cllt_deduct_id'  AND  x.orgn='$org_id' AND z.unique_id=y.unique_id AND y.bill_id=x.id $whr");
                  //echo "SELECT x.*,z.amount,y.unique_id FROM prj_billprint x,coll_collection y,coll_cllt_deduction z WHERE z.collt_deduction='$cllt_deduct_id' AND z.unique_id=y.unique_id AND y.bill_id=x.id $whr";
                  while($fetch = mysqli_fetch_object($sql)){ ?>
                    <tr>
                    <td><?php echo $i;?></td>
                    <td><?php echo $fetch->dated;?></td>
                    <td><a href="cmc_coll_view.php?bill_id=<?php echo $fetch->id;?>&unique=<?php echo $fetch->unique_id;?>&frmdt=<?php echo  $frmdate;?>&todt=<?php echo  $todate;?>&orgn=<?php echo $org_id;?>"><?php echo $fetch->id;?></a></td>
                    <td>
                      <?php
                          // $sql = mysqli_query($con,"SELECT x.*,y.pname,z.spname FROM prj_billprint x,prj_project y,prj_subproject z WHERE x.id = '$bill_id' AND x.project_id=y.id AND x.sp_id=z.id");
                          // $fetch = mysqli_fetch_object($sql);

              $sql_total = mysqli_query($con,"SELECT SUM(x.igst) AS sum_igst,SUM(x.cgst) AS sum_cgst,SUM(x.sgst) AS sum_sgst,SUM(x.gst_val) AS sum_gst_amt,SUM(x.amount) AS sum_amt FROM coll_cmc_amt_details x,coll_cmc_billprint y WHERE x.unique_id=y.unique_id AND y.id='$fetch->id'");
              
              $fetch_total = mysqli_fetch_object($sql_total);
              $total_amt = $fetch_total->sum_amt;
              $total_gst_vlu = $fetch_total->sum_gst_amt;
              $total_basic_vlu = $total_amt - $total_gst_vlu;
              echo $total_amt;
                          ?>
                    </td>
                    <td><?php echo $fetch->client_name;?></td>
                 
                    <td><?php  echo $total_amt;?></td>
                    <td><?php echo $fetch->amount;?></td>     
                      </tr>
            <?php $i++;}    

           ?>

                   </tbody>  
                </table>
                            
                            

        </div>
    
     
        </fieldset>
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
