<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>



<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Deduction:" ;} ?> : Suryam Group</title>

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
    
    <link rel="shortcut icon" href="../images/favicon.png" />
    
<!-- Calendar Date Picker-->
<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
     
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">


<!-- //Calendar -->
<!-- Used For Auto Typing Search -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />    
<!-- // Used For Auto Typing Search-->    
         <!-- Data tables-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<!-- // -->

<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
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
    
<script>

  $(function () {

      $('.datetimepicker1').datetimepicker({format:'YYYY-MM-DD'});
      //$('#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});

    });
</script>
<script>
$(document).ready(function() { 
  startclock ();
  $('#tblid').DataTable();
})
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
                <!-- /.row -->
        <div class="row">
                    <div class="col-lg-12">

                        <h4 class="page-header" style="text-align: center;"><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "NON COLLECTABLE DEDUCTION:" ;} ?></h4>
            <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page.</span>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
                 
                
                <div class="row">
                      <div class="col-md-12"> 
                        
                       <div class="panel panel-default panel-fade">
                  
                        <div class="panel-heading">
                                    
                                
                        

                      
                <!-- Body Starts Here -->  
        <!-- <span style="float:right;">
          <button onClick='javascript:location.href="mytask.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">MY TASK</button>
        </span>  -->

        <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                  
         <script>

        $(document).ready(function(){
              $('#organisation').change(function(){
                var org = $(this).val();
                $('#orrg').val(org);
                //alert(org);
                if(org != ''){
                    $.ajax({
                        url:'check_deduction.php',
                        data:{org_id:org},
                        type:'POST',
                        success:function(bat){
                            var sd = $.trim(bat);
                            //alert(sd);
                            $('#ssd').html(sd);
                        }

                    });
                }
            });

            
        });
    </script>



 <script>
        $(document).ready(function(){
            
             var orga =  '<?php echo $_GET['org'];?>';
             $('#organisation').val(orga);
             $('#orrg').val(orga);
             var frmdates = '<?php echo $_GET['frmdate'];?>';
             var todates = '<?php echo $_GET['todate'];?>';
               $('#frmdate').val(frmdates);
               $('#todate').val(todates);
              if(orga != ''){
                    $.ajax({
                        url:'check_deduction.php',
                        data:{org_id:orga,frmdate:frmdates,todate:todates},
                        type:'POST',
                        success:function(bat){
                            var sd = $.trim(bat);
                            //alert(sd);
                            $('#ssd').html(sd);
                        }

                    });
                }

            
        });
    </script>



     <script>
        $(document).ready(function(){
           // $('#organisation').change(function(){
           //      var org1 = $(this).val();
           // });
            $('#submitdt').click(function(){
                var frmdate1 = $('#frmdate').val();
                 var todate1 = $('#todate').val();
                  var org1 = $('#orrg').val();
                 
                if(frmdate1 != '' || todate1 != ''){
                    $.ajax({
                        url:'check_deduction.php',
                        data:{frmdate:frmdate1,todate:todate1,org_id:org1},
                        type:'POST',
                        success:function(bata){
                            var sdk = $.trim(bata);
                            //alert(sd);
                            $('#ssd').html(sdk);
                        }

                    });
                }
            });

            
        });
    </script>
     <div class="panel-body">
 <div class="tab-content">
     

 
<div class="col-lg-12">
                            <!-- <div class="col-lg-4">
                    <div class="form-group">
                        <label for="amount">ORGANISATION</label>
                      <select class="form-control" name="cmc_organisation" id="cmc_organisation">
                        <option value="">SELECT ORGANISATION</option>
                          <?php
                          $sql_org = mysqli_query($con,"SELECT id,organisation FROM prj_organisation");
                          while($fetch_org = mysqli_fetch_object($sql_org)){ ?>
                            <option value="<?php echo $fetch_org->id;?>"><?php echo $fetch_org->organisation;?></option>

                         <?php }
                          ?>

                      </select>
                      <input type="hidden" name="cmc_orrg" id="cmc_orrg">
                    </div>
                  </div> -->
      
                    
                    <div class="col-lg-3">
                    <div class="form-group">
                        <label for="amount">FROM DATE</label>
                        <div class='input-group datetimepicker1' id='datepicker1'> 
                    <input type="text" name="frmdate" id="frmdate" placeholder="From Date" class="form-control" autocomplete="off"  placeholder="From Date" value="">  
                    <span class="input-group-addon">                          
                    <span class="glyphicon glyphicon-calendar"></span>                        
                    </span>               
                    </div>
                     
                    </div>
                  </div>
                    <div class="col-lg-3">
                    <div class="form-group">
                        <label for="amount">TO DATE</label>
                        <div class='input-group datetimepicker1' id='datepicker2'> 
                    <input type="text" name="todate" id="todate" placeholder="To Date" class="form-control" autocomplete="off" value="">  
                    <span class="input-group-addon">                          
                    <span class="glyphicon glyphicon-calendar"></span>                        
                    </span>               
                    </div>
                     
                    </div>
                    
                  </div>
                   <div class="col-lg-2" style="padding-top: 10px;">    
                    <input name="cmc_submitdt" id="cmc_submitdt" type="button" value="Search" class="btn btn-success btn-xs"/>      
                    </div> 
                 
              <!--    <?php if(isset($_REQUEST['frmdate'])){ ?>   
                  <span>  
                           
                    <button onClick='location.href="collection_report.php"' class="btn btn-primary btn-xs">Refresh</button> 
                    </span> 
                  <?php } ?>-->
                 </div>
                
                <div class="col-lg-12" id="cmc_ssd">
                    
                <div class="panel-body">
                 <div class="table-responsive">
                  <table class="table table-striped"  id="tblid">
                        <thead> 
                          <tr> 
                            <th>SL.NO.</th>
                            <th>Organisation</th>
                            <th>TYPE</th>
                            <th>VALUE</th>
                            <!-- <th>DETAILS</th> -->
                          </tr> 
                        </thead> 
                        <tbody>
                        <?php
                        $i = 1;
                        $whr = "";
                        if(isset($frmdate) && $frmdate!== "" && isset($todate) && $todate!== ""){
                        $whr .= "AND z.`coll_date` BETWEEN '".$frmdate."' AND '".$todate."' "; 
                        }
                        $sql = mysqli_query($con,"SELECT y.subtypenm,x.non_collt_deduction,x.id FROM coll_non_cllt_deduction x,fin_grouping_subtype y,coll_collection z WHERE x.unique_id=z.unique_id AND y.id=x.non_collt_deduction AND z.collection_approve='5' group by x.non_collt_deduction");

                        while ($fetch = mysqli_fetch_object($sql)) {
                        
                        $non_collt_deduction=$fetch->non_collt_deduction;
                        $sq1="SELECT x.org_id,z.EI_invoice_no,z.type,y.subtypenm,x.non_collt_deduction,x.id FROM coll_non_cllt_deduction x,fin_grouping_subtype y,coll_collection z WHERE x.unique_id=z.unique_id AND y.id=x.non_collt_deduction AND x.non_collt_deduction='".$non_collt_deduction."' AND z.collection_approve='5' group by x.org_id";
                        $sql1 = mysqli_query($con,$sq1);

                        while ($fetch1 = mysqli_fetch_object($sql1)) {
                        $inv_no=$fetch1->EI_invoice_no;
                        $organisation=$fetch1->org_id;
                        
                        $sql_deduction="SELECT SUM(x.amount) AS amt FROM coll_non_cllt_deduction x,coll_collection z WHERE x.unique_id=z.unique_id AND z.collection_approve='5' AND x.non_collt_deduction='".$non_collt_deduction."' AND x.org_id='".$organisation."'";
                        $sql_deduct=mysqli_query($con,$sql_deduction);
                        $fetch2 = mysqli_fetch_object($sql_deduct);

                        

                        $sql_org=mysqli_query($con,"SELECT organisation FROM prj_organisation WHERE id='".$organisation."'");
                            $fetch3 = mysqli_fetch_object($sql_org);
                        $cllt_name=$fetch1->subtypenm;
                        ?>
                        <tr>
                            <td><?php echo $i++;;?></td>
                            <td><?php echo $fetch3->organisation;?></td>
                            <td><a href="non_coll_deduction_details.php?cllt_deduct=<?php echo $fetch->non_collt_deduction;?>&cllt_name=<?php echo $cllt_name;?>&frm_dt=<?php if(isset($frmdate)){echo $frmdate;}?>&to_dt=<?php if(isset($todate)){echo $todate;} ?>&orgn=<?php if(isset($organisation)){ echo $organisation;}?>" style="text-decoration: none;"><?php echo $fetch->subtypenm;?></a></td>
                            <?php
                           
                            ?>
                            <td><?php echo $fetch2->amt;?></td>

                        </tr>

                        <?php }}
                        ?>

                        </tbody>
                    </table>
                    </div>
                </div>
                    
                </div>
              </div>
           </div>
 </div>

 </div>
</div>
  <!-- /.row -->

            </div>

            </div>

        </div>
    </div>
     </div>

     <script>

        $(document).ready(function(){
              $('#cmc_organisation').change(function(){
                var cmc_org = $(this).val();
               // alert(cmc_org)
                $('#cmc_orrg').val(cmc_org);
                //alert(org);
                if(cmc_org != ''){
                    $.ajax({
                        url:'cmc_check_deduction.php',
                        data:{org_id:cmc_org},
                        type:'POST',
                        success:function(bat){
                            var sd = $.trim(bat);
                            //alert(sd);
                            $('#cmc_ssd').html(sd);
                        }

                    });
                }
            });

            
        });
    </script>


 <script>
        $(document).ready(function(){
           // $('#organisation').change(function(){
           //      var org1 = $(this).val();
           // });
            $('#cmc_submitdt').click(function(){
                var frmdate1 = $('#frmdate').val();
                var todate1 = $('#todate').val();
                //var org1 = $('#cmc_orrg').val();
                 
                if(frmdate1 != '' || todate1 != ''){
                    $.ajax({
                        url:'check_nondeduc.php',
                        data:{frmdate:frmdate1,todate:todate1},
                        type:'POST',
                        success:function(bata){
                            var sdk = $.trim(bata);
                            //alert(sd);
                            $('#cmc_ssd').html(sdk);
                        }

                    });
                }
            });

            
        });
    </script>

     <script>
        $(document).ready(function(){

             var organ =  '<?php echo $_GET['cmc_org'];?>';
             var cmc_frmdate =  '<?php echo $_GET['cmc_frmdate'];?>';
             var cmc_todate =  '<?php echo $_GET['cmc_todate'];?>';
  
            $('#cmc_organisation').val(organ);
            var cmc_orrg =  $('#cmc_orrg').val(organ);
            $('#cmc_frmdate').val(cmc_frmdate);
            $('#cmc_todate').val(cmc_todate);
            var tab =  '<?php echo "." .$_GET['tab'];?>';
            var tabname = '<?php echo $_GET['tab'];?>'; //for 
            if(tabname == 'item2'){
               $('li.active').removeClass('active'); 
               $(tab).addClass('active');
               $('#project').removeClass('active');
               $('#cmc').addClass('active in');

           
            if(organ != ''){ 
             $.ajax({
                        url:'cmc_check_deduction.php',
                        data:{frmdate:cmc_frmdate,todate:cmc_todate,org_id:organ},
                        type:'POST',
                        success:function(bata){
                            var sdk = $.trim(bata);
                            //alert(sd);
                            $('#cmc_ssd').html(sdk);
                        }
            });

         }
       }
                           //$('#ss1').val('');
         
       });
       </script>

            <!-- /#page-wrapper -->
        <?php require_once('../footer.php'); ?>
       
        <!-- /#wrapper -->

         <script>
 
$('a.btn.btn-default').hover(function(e) {
$('a.btn.dropdown-toggle').trigger(e.type);
})
                </script>

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

    </body>
</html>
