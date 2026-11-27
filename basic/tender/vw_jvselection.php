<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
  $history="-1"; // Variable set for History back to just 1 recent page.
?>
<!-- 
::Page Nomenclature::

# Module Name: Tender Module <Tender JV Selection>
# Page Name: vw_jvselection.php <self page name>
# About Page: View page of colsed Tender.
        
# Creation By: Reemarani Prusty <who created the page>
# Creation Date: 2021-08-18<page creation date>

# Linked Page(s):jvagremnent_close.php<pages name that link with this page>
-->
<!DOCTYPE html>
<html lang="en">
  <head>
      <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">       

    <title>View JV Selection : Suryam Group</title>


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

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/3.1.4/css/bootstrap-datetimepicker.min.css"/>

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.13.0/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/3.1.4/js/bootstrap-datetimepicker.min.js"></script>

    <script>
    $(document).ready(function() { 
      startclock ();
    });
    </script>

    <!--FOR TAB DESIGN -->
 <style type="text/css">
   .tabs-left {
  border-bottom: none;
  border-right: 1px solid #ddd;
}

.tabs-left>li {
  float: none;
 margin:0px;
  
}

.tabs-left>li.active>a,
.tabs-left>li.active>a:hover,
.tabs-left>li.active>a:focus {
  border-bottom-color: #ddd;
  border-right-color: transparent;
  background:#f90;
  border:none;
  border-radius:0px;
  margin:0px;
}
.nav-tabs>li>a:hover {
    /* margin-right: 2px; */
    line-height: 1.42857143;
    border: 1px solid transparent;
    /* border-radius: 4px 4px 0 0; */
}
.tabs-left>li.active>a::after{content: "";
    position: absolute;
    top: 10px;
    right: -10px;
    border-top: 10px solid transparent;
  border-bottom: 10px solid transparent;
  
  border-left: 10px solid #f90;
    display: block;
    width: 0;}

 </style>
 <!--END TAB DESIGN -->

<?php $srchid= $_GET['srch_id']; ?>

    <script type="text/javascript">

  $(document).ready(function(){

    $('#abchb<?php echo $srchid; ?>').show();

    $('#abcscnd<?php echo $srchid; ?>').hide();

    $("#abchb<?php echo $srchid; ?>").click(function(){

      $('#showac<?php echo $srchid; ?>').toggle('show');

      $('#lrgtab<?php echo $srchid; ?>').addClass('col-sm-12');

    $('#abcscnd<?php echo $srchid; ?>').show();

    $('#abchb<?php echo $srchid; ?>').hide();

    });

     $("#abcscnd<?php echo $srchid; ?>").click(function(){ 

      $('#showac<?php echo $srchid; ?>').toggle('show');

       $('#lrgtab<?php echo $srchid; ?>').removeClass('col-sm-12');

      $('#abchb<?php echo $srchid; ?>').show();

      $('#abcscnd<?php echo $srchid; ?>').hide();

     });

  });

</script>

 <!--Searching Details -->
 <script type="text/javascript">

  $(document).ready(function(){

        var pbvalue = $("#serchid").val();

      if(pbvalue != "") {

        $.ajax({

          url:"getserch_vw.php",

          data:{srh_id:pbvalue},

          type:'POST',

          success:function(data) {

             var sd = $.trim(data);

              $("#vwsrch").html(sd);
   
          }
        });
      }
   $("#bidv").click(function() { 
      var pbvalue = $("#serchid").val();

      if(pbvalue != "") {

        $.ajax({

          url:"getserch_vw.php",

          data:{srh_id:pbvalue},

          type:'POST',

          success:function(data) {

             var sd = $.trim(data);

              $("#vwsrch").html(sd);
   
          }
        });
      }
    });

  });
</script>
<!--End of Searching -->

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
           
             <h4 class="page-header" style="color: #752c2c;">View JV Selection</h4>
          </div>
          <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->
        <div class="row">
        <!-- Body Starts Here -->

        <span style="float:right;">

          <a href="jvagremnent_close.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>

        </span>
            
         <button type="button" id="abchb<?php echo $srchid; ?>"><i class="fa fa-arrow-left"></i></button>

         <button type="button" id="abcscnd<?php echo $srchid; ?>"><i class="fa fa-arrow-right"></i></button>

        <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>

        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">

          <fieldset style="margin-left: 10px;">
              <br><br>

               <div  class="col-sm-12">
       
           <hr/>
            <div id="showac<?php echo $srchid; ?>" class="col-xs-3"> <!-- required for floating -->
              <!-- Nav tabs -->
              <ul class="nav nav-tabs tabs-left sideways">

                <li class="stv" id="bidv"><a href="#details-v" data-toggle="tab">Details</a></li>

                <li class="abc"><a href="#jvassign-v" data-toggle="tab">JV Assign</a></li>

                <li><a href="#callrcod-v" data-toggle="tab">Call Records</a></li>

                <li><a href="#finaslct-v" data-toggle="tab">Final Selection</a></li>

              </ul>

            </div>

         <div id="lrgtab<?php echo $srchid; ?>" class="col-xs-9">
          <!-- Tab panes -->

          <div class="tab-content">

            <div class="tab-pane active" id="details-v">
                <?php
                 $sid= $_GET['srch_id'];
                 ?>
             <input type="hidden" name="serchid" id="serchid" value="<?php echo $sid; ?>">

             <div id="vwsrch"></div>

            </div>

            <div class="tab-pane" id="jvassign-v">

           
            <legend><h5><b style="color: #148c98;">Assign JV:</b></h5></legend>

              <div class="col-lg-12">

                  
                       <div class="col-lg-12">
                           
                                    <div class="form-group">
                                        
                                        <table class="table table-bordered">
                                            <thead>

                                                <tr style="color: #900c09;">

                                                    <th>#</th>

                                                    <th>Name</th>

                                                    <th>Address</th>

                                                    <th>Cell</th>

                                                    <th>Email</th>

                                                    <th>Action</th>

                                                </tr>

                                            </thead>
                                            <?php
                                              $sid= $_GET['srch_id'];
                                                $sl = 1;
                                                $jvaisnqv = mysqli_query($con, "SELECT x.*,y.*,y.`id` as jvb_id FROM `tend_jv_agremnt_assign` x, `tend_jv_client_basic_info` y WHERE x.`jv_company`=y.`id` AND x.`status`='1' AND x.`srch_id`='$sid' ORDER BY x.`id` DESC");
                                                
                                                $cntvjva = mysqli_num_rows($jvaisnqv);

                                                if ($cntvjva > 0) {
                                                   while ($fthjvasv = mysqli_fetch_object($jvaisnqv)) {
                                            ?>
<script>
// This Script is Dynamic Hide/Show for "Tracking Report" Table.
$(document).ready(function(){
    $("#vcaldtil<?php echo $fthjvasv->id; ?>").hide();

  $("#folwupcl<?php echo $fthjvasv->id; ?>").click(function(){

    $("#vcaldtil<?php echo $fthjvasv->id; ?>").show();

  });

  $("#ftmessage<?php echo $fthjvasv->id; ?>").click(function(){

    $("#vcaldtil<?php echo $fthjvasv->id; ?>").hide();

  });

});
</script>

                                   <tbody>
                                               
                                            <tr>
                                                    <td><?php echo $sl; ?></td>
                                                    
                                                    <td>

                                                    <strong><?php echo $fthjvasv->cmp_name; ?></strong>

                                                    </td>
                                                    <td>

                                                        <strong><?php echo $fthjvasv->b_address; ?></strong>

                                                    </td>
                                                     <td>

                                                        <strong><?php echo $fthjvasv->b_cntno; ?></strong>

                                                    </td>
                                                     <td>

                                                        <strong><?php echo $fthjvasv->b_email; ?></strong>

                                                    </td>
                                                    <td>

                                                       <button type="button" class="btn btn-danger btn-xs" name="folwupcl" id="folwupcl<?php echo $fthjvasv->id; ?>"><b>Call</b></button>
                                                      
                                                     <a href="vwjv_client.php?bid=<?php echo $fthjvasv->jvb_id; ?>" style="text-decoration: none;" class="btn btn-primary btn-xs"><b>View</b></a>

                                                    </td>

                                        </tr>

                       <tr>

                      <td colspan='12'>

                      <table class="table table-striped" id="vcaldtil<?php echo $fthjvasv->id; ?>" border='5' bordercolor="darkred">


                                <tr> 
                                <th>#</th> 

                                <th>Creation Date</th>

                                <th>Process By</th>

                                <th>Client Name</th>

                                <th>Call Date</th>

                                <th>Duration</th>

                                <th>Details</th>

                                <th><button type="button" id="ftmessage<?php echo $fthjvasv->id; ?>" class="btn btn-danger btn-xs"><strong>Close</strong></button></th>
                                

                                </tr>
                        
    
<?php   
$schid=$_GET['srch_id'];
 $qryftst = mysqli_query($con, "SELECT x.*, y.`fullname`, DATE(x.created_on) as cdate FROM `tend_jvasg_call_dtls` x, `mstr_emp` y where x.`jvasgncall_by` = y.`id` AND x.`jvasgn_id` =". $fthjvasv->id." AND x.`srch_id`='$schid' ORDER BY x.`id` DESC");
 

 $p = 1;

  while($fch_jvcall = mysqli_fetch_object($qryftst))

    {

?>   

                                  <tr> 

                                  <td><?php echo $p; ?></td> 

                                  <td ><?php echo $fch_jvcall->cdate; ?></td>

                                  <td><?php echo $fch_jvcall->fullname; ?></td>

                                  <td><?php echo $fch_jvcall->clnt_name ?></td>

                                  <td><?php echo $fch_jvcall->call_date; ?></td>

                                  <td><?php echo $fch_jvcall->call_dur; ?></td>

                                  <td><?php echo $fch_jvcall->call_detls; ?></td>

                                  <td>&nbsp;</td>     

                                  </tr> 

                        

 <?php $p++; }  ?> 

                        </table> 

                      </td>     

                    </tr> 

                                      
                                            </tbody>
                                            <?php
                                                $sl++;
                                                }
                                               } else { ?>
                                            <tbody>
                                                <tr>
                                                    <td colspan="6" style="text-align: center;"><strong>No Records Found</strong></td>                                                    
                                                </tr>
                                            </tbody>
                                            <?php } ?>
                                        </table>
                                </div>
                               
                </div>

                 

            

               </div>
                     
            </div>
            <div class="tab-pane" id="callrcod-v">

                  <div class="col-lg-12">   

                      <legend><h5><b style="color: #148c98;">Call Records:</b></h5></legend>

                          <div class="form-group">

                             <table class="table table-bordered">

                              <thead>

                                <tr style="color: #900c09;">

                                  <th>#</th>

                                  <th>Processed By:</th>

                                  <th>Name:</th>

                                  <th>Date & Time:</th>

                                  <th>Duration:</th>

                                  <th>Details:</th>

                                </tr>

                              </thead>

                                <?php
                                $sid= $_GET['srch_id'];
                                $sl = 1;
                                $slqurycl = mysqli_query($con, "SELECT * FROM `tend_jvasg_call_dtls` WHERE `status`='1' AND `srch_id`='$sid'");
                                $countcalr = mysqli_num_rows($slqurycl);

                                if ($countcalr > 0) {
                               while ($getcalr = mysqli_fetch_object($slqurycl)) {
                              ?>            
                              <tbody>                       
                              <tr>

                              <td><?php echo $sl; ?></td>

                              <td>
                              <strong><?php $jvasgby=$getcalr->jvasgncall_by;

                              $sljvab= mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$jvasgby'");
                              $fetchemp= mysqli_fetch_object($sljvab);

                             echo $fetchemp->fullname;
                               
                               ?></strong>
                              </td>

                              <td><strong><?php echo $getcalr->clnt_name; ?></strong></td>

                              <td><strong><?php echo $getcalr->call_date; ?></strong></td>

                              <td><strong><?php echo $getcalr->call_dur; ?></strong></td>

                              <td><strong><?php echo $getcalr->call_detls; ?></strong></td>
                              </tr>                     
                             </tbody>
                                <?php $sl++; } } else { ?>
                            <tbody>
                              <tr>
                              <td colspan="6" style="text-align: center;"><strong>No Records Found</strong></td></tr>
                            </tbody>
                          <?php } ?>
                        </table>
                     </div>                    
                </div>

            </div>

            <div class="tab-pane" id="finaslct-v">
              <?php

                 $sid= $_GET['srch_id'];

                 $slfnls= mysqli_query($con, "SELECT x.*,y.* FROM `tend_jv_agremnt_assign` x, `tend_jv_client_basic_info` y WHERE x.`jv_company`=y.`id` AND x.`finals_status`='1' AND x.`srch_id`='$sid'");
            
                 $ftchjvcs= mysqli_fetch_object($slfnls); 
                 

                   ?>
              
               <legend><h5><b style="color: #148c98;">Final Selection:</b></h5></legend>

               <div class="col-lg-12">
                 
                <div class="col-lg-4">

                <div class="form-group">


                  <label>Final Selected JV</label>
                   <input type="text" name="slctjv" id="slctjv" class="form-control" value="<?php if(mysqli_num_rows($slfnls) > 0){ echo $ftchjvcs->cmp_name; } ?>" readonly>
                  
                </div>
                
              </div>



            </div>

             <?php

                 $slcmperq= mysqli_query($con, "SELECT * FROM `tend_jv_client_finalsmnp` WHERE `srch_id`='$ftchjvcs->srch_id' AND `select_id`= '$ftchjvcs->jv_company'");
               
                 $fetchcmp= mysqli_fetch_object($slcmperq);

              $slcmpd = $fetchcmp->clscmp;

              ?>

            <div class="col-lg-12">

              <div class="form-group">

              <legend><h5><b style="color: #148c98;">Comapany Details</b></h5></legend>

                    <br>
                        
                      <?php if($slcmpd == "Private" ) { ?>
        
                     <div class="col-lg-12">

                       <label>Private:</label>

                       <br>
                       <?php if($fetchcmp->prv_rupchk == 1){ ?>
                        <div class="col-lg-6">

                         <div class="form-group">

                           <label for="cmp_ctg">Private Firm Upload:</label>
                          
                             <table class="table table-bordered">
                                  <thead>

                                    <tr style="color: #900c09;">

                                      <th>Attachments:</th>

                                    </tr>

                                  </thead>    

                                  <tbody>

                                  <tr>
                                 
                                  <?php if($fetchcmp->p_rupld !=''){ ?>

                                    <td><a style="text-decoration: none;" href="dwnljvclientprg.php?id=<?php echo $fetchcmp->id; ?>&&download_file=<?php echo $fetchcmp->p_rupld; ?>"><strong><?php echo $fetchcmp->p_rupld; ?></strong></a></td>

                                   <?php } else{ ?>

                                         <td colspan="2" style="text-align: center;"><strong>No Records Found</strong></td>

                                    <?php } ?>

                                  </tr>    

                                 </tbody>

                             </table>

                             </div> 

                        </div>
                      <?php } ?>

                    <?php if($fetchcmp->prv_dupchk == 1){ ?>

                     <div class="col-lg-6">

                      <div class="form-group">
                   
                       <label for="cmp_ctg">Private Deed Upload:</label>

                              <table class="table table-bordered">

                                  <thead>

                                    <tr style="color: #900c09;">

                                      <th>Attachments:</th>

                                    </tr>

                                  </thead>

                                  <tbody>

                                  <tr>
                                         

                                    <?php if($fetchcmp->p_pupld !=''){ ?>

                                    <td><a style="text-decoration: none;" href="dwjvclntpvpd.php?id=<?php echo $fetchcmp->id; ?>&&download_file=<?php echo $fetchcmp->p_pupld; ?>"><strong><?php echo $fetchcmp->p_pupld; ?></strong></a></td>

                                   <?php }  else{ ?>

                                         <td colspan="2" style="text-align: center;"><strong>No Records Found</strong></td>

                                    <?php  }  ?>

                                  </tr>    

                                 </tbody>

                             </table> 

                            </div> 

                  </div>
                <?php } ?>

              </div>

                  <?php } elseif($slcmpd == "Proprietorship") { ?> 

                   <div class="col-lg-12">

                    <label>Proprietorship:</label>
                     <br>

                <?php if($fetchcmp->pro_rupdchk == 1){ ?>

                  <div class="col-lg-6">

                     <div class="form-group">

                      <label for="crprogupl">Proprietorship Firm Upload:</label>

                         <table class="table table-bordered">

                                  <thead>

                                    <tr style="color: #900c09;">

                                      <th>Attachments:</th>

                                    </tr>

                                  </thead>

                                  <tbody>

                                  <tr>
                                     

                                        <?php if($fetchcmp->pro_uplds !=''){ ?>

                                    <td><a style="text-decoration: none;" href="dwjvclntptnrg.php?id=<?php echo $fetchcmp->id; ?>&&download_file=<?php echo $fetchcmp->pro_uplds; ?>"><strong><?php echo $fetchcmp->pro_uplds; ?></strong></a></td>

                                    <?php } else{ ?>

                                         <td colspan="2" style="text-align: center;"><strong>No Records Found</strong></td>

                                    <?php  } ?>

                                  </tr>    

                                 </tbody>

                             </table>

                             </div>    

                       </div>
                    <?php } ?>

                     <?php if($fetchcmp->pro_pupldchk == 1){  ?>

                   <div class="col-lg-6">

                    <div class="form-group">

                     <label for="cmptrpd">Proprietorship Deed Upload:</label>

                                <table class="table table-bordered">

                                  <thead>

                                    <tr style="color: #900c09;">

                                      <th>Attachments:</th>

                                    </tr>

                                  </thead>

                                  <tbody>

                                  <tr>
                                   
                                  <?php if($fetchcmp->pro_pupds !=''){ ?>  

                                    <td><a style="text-decoration: none;" href="dwjvclntpnpd.php?id=<?php echo $fetchcmp->id; ?>&&download_file=<?php echo $fetchcmp->pro_pupds; ?>"><strong><?php echo $fetchcmp->pro_pupds; ?></strong></a></td>

                                    <?php } else{ ?>

                                         <td colspan="2" style="text-align: center;"><strong>No Records Found</strong></td>

                                    <?php  } ?>

                                  </tr>    

                                 </tbody>

                             </table>

                             </div>   

                       </div>

                     <?php } ?>

                  </div>

                <?php } elseif($slcmpd == "Partnership") { ?>

                  <div class="col-lg-12">

                      <label>Partnership:</label>
                      <br>
                  <?php if($fetchcmp->ptr_rupldchk == 1){ ?>
                     <div class="col-lg-6">

                       <div class="form-group">
                         <label>Partnership Firm Upload</label>
                               <table class="table table-bordered">

                                  <thead>

                                    <tr style="color: #900c09;">

                                      <th>Attachments:</th>

                                    </tr>

                                  </thead>

                                  <tbody>

                                  <tr>
                                 
                                
                                        <?php if($fetchcmp->ptr_rupds !=''){ ?>

                                    <td><a style="text-decoration: none;" href="dwjvclntptrrg.php?id=<?php echo $fetchcmp->id; ?>&&download_file=<?php echo $fetchcmp->ptr_rupds; ?>"><strong><?php echo $fetchcmp->ptr_rupds; ?></strong></a></td>

                                   <?php } else{ ?>

                                         <td colspan="2" style="text-align: center;"><strong>No Records Found</strong></td>

                                    <?php  } ?>

                                  </tr>    

                                 </tbody>

                             </table> 

                           </div>   

                   </div>

                 <?php } ?>

          <?php if($fetchcmp->ptr_pupdchk == 1){ ?>
                 <div class="col-lg-6">

                    <div class="form-group">

                      <label for="cmptrpd">Partnership Deed Upload:</label>

                          <table class="table table-bordered">

                                  <thead>

                                    <tr style="color: #900c09;">

                                      <th>Attachments:</th>

                                    </tr>

                                  </thead>

                                  <tbody>

                                  <tr>
                                    
                                    <?php if($fetchcmp->ptr_pupds !=''){ ?>

                                    <td><a style="text-decoration: none;" href="dwjvclntptpd.php?id=<?php echo $fetchcmp->id; ?>&&download_file=<?php echo $fetchcmp->ptr_pupds; ?>"><strong><?php echo $fetchcmp->ptr_pupds; ?></strong></a></td>

                                   <?php } else{ ?>

                                         <td colspan="2" style="text-align: center;"><strong>No Records Found</strong></td>

                                    <?php  } ?>

                                  </tr>    

                                 </tbody>

                             </table> 

                            </div>  

                      </div>

                    <?php } ?>

                  </div>
                   
                <?php } elseif ($slcmpd == "Private Limited") { ?>

                <div class="col-lg-12">
                 
                <label>Private Limited:</label>

                   <br>

                 <?php if($fetchcmp->pl_ruplchkv == 1){ ?>  

                 <div class="col-lg-3">

                   <div class="form-group">

                    <label for="plrgupl">Cretificate Of Incorpation Upload:</label>

                                   <table class="table table-bordered">

                                  <thead>

                                    <tr style="color: #900c09;">

                                 
                                      <th>Attachments:</th>

                                    </tr>

                                  </thead>

                                  <tbody>

                                  <tr>

                                       <?php if($fetchcmp->pl_rups !=''){ ?>

                                    <td><a style="text-decoration: none;" href="dwjvclientplreg.php?id=<?php echo $fetchcmp->id; ?>&&download_file=<?php echo $fetchcmp->pl_rups; ?>"><strong><?php echo $fetchcmp->pl_rups; ?></strong></a></td>

                                    <?php } else{ ?>

                                         <td colspan="2" style="text-align: center;"><strong>No Records Found</strong></td>

                                    <?php  } ?>

                                  </tr>    

                                 </tbody>

                             </table>

                             </div>   

                    </div>

                  <?php } ?>


              <?php if($fetchcmp->pl_mupchk == 1){ ?>

                <div class="col-lg-3">

                 <div class="form-group">

                   <label for="plmoaup">MOA Upload:</label>

                            <table class="table table-bordered">

                                  <thead>

                                    <tr style="color: #900c09;">

                                      <th>Attachments:</th>

                                    </tr>

                                  </thead>

                                  <tbody>

                                  <tr>
                                   
                                       <?php if($fetchcmp->pl_mupd !=''){ ?>

                                    <td><a style="text-decoration: none;" href="dwjvclntplmoa.php?id=<?php echo $fetchcmp->id; ?>&&download_file=<?php echo $fetchcmp->pl_mupd; ?>"><strong><?php echo $fetchcmp->pl_mupd; ?></strong></a></td>

                                    <?php } else{ ?>

                                         <td colspan="2" style="text-align: center;"><strong>No Records Found</strong></td>

                                    <?php  } ?>

                                  </tr>    

                                 </tbody>

                             </table>

                               </div>   

                        </div>

                      <?php } ?>
                  
                 <?php if($fetchcmp->upl_aupchk == 1) { ?>  

                 <div class="col-lg-3">

                 <div class="form-group">

                   <label for="cmp_ctg">AOA Upload:</label>

                           <table class="table table-bordered">

                                  <thead>

                                    <tr style="color: #900c09;">

                                      <th>Attachments:</th>

                                    </tr>

                                  </thead>

                                  <tbody>

                                  <tr>
                                     
                                       <?php if($fetchcmp->pl_aupd !=''){ ?>

                                    <td><a style="text-decoration: none;" href="dwjvclntplaoa.php?id=<?php echo $fetchcmp->id; ?>&&download_file=<?php echo $fetchcmp->pl_aupd; ?>"><strong><?php echo $fetchcmp->pl_aupd; ?></strong></a></td>

                                   <?php } else{ ?>

                                         <td colspan="2" style="text-align: center;"><strong>No Records Found</strong></td>

                                    <?php }  ?>

                                  </tr>    

                                 </tbody>

                             </table>

                             </div>      

                       </div>

                     <?php } ?>

                    </div>
               <?php } elseif ($slcmpd == "Limited") { ?>

          <div class="col-lg-12">

               <label>Limited:</label>
                <br>

                 <?php if($fetchcmp->lm_rupchkv == 1){ ?>

                 <div class="col-lg-3">

                  <div class="form-group">

                   <label for="plrgupl">Cretificate Of Incorpation Upload:</label>

                         <table class="table table-bordered">

                                  <thead>

                                    <tr style="color: #900c09;">

                                      <th>Attachments:</th>

                                    </tr>

                                  </thead>

                                  <tbody>

                                  <tr>
                                    
                                        <?php if($fetchcmp->lm_rupls !=''){ ?>

                                    <td> <a style="text-decoration: none;" href="dwjvclntlmcoi.php?id=<?php echo $fetchcmp->id; ?>&&download_file=<?php echo $fetchcmp->lm_rupls; ?>"><strong><?php echo $fetchcmp->lm_rupls; ?></strong></a></td>
                                   <?php } else{ ?>

                                         <td colspan="2" style="text-align: center;"><strong>No Records Found</strong></td>

                                    <?php } ?>

                                  </tr>    

                                 </tbody>

                               </table>


                            </div>        

                        </div>

                      <?php } ?>


              <?php if($fetchcmp->lm_mupchkv == 1){ ?>

                 <div class="col-lg-3">

                  <div class="form-group">

                    <label for="plmoaup">MOA Upload:</label>

                          <table class="table table-bordered">

                                  <thead>

                                    <tr style="color: #900c09;">

                                      <th>Attachments:</th>

                                    </tr>

                                  </thead>

                                  <tbody>

                                  <tr>
                                    
                                         <?php if($fetchcmp->lm_mupls !=''){ ?>

                                    <td><a style="text-decoration: none;" href="dwjvclntlmoa.php?id=<?php echo $fetchcmp->id; ?>&&download_file=<?php echo $fetchcmp->lm_mupls; ?>"><strong><?php echo $fetchcmp->lm_mupls; ?></strong></a></td>

                                   <?php } else{ ?>

                                         <td colspan="2" style="text-align: center;"><strong>No Records Found</strong></td>

                                    <?php  } ?>

                                  </tr>    

                                 </tbody>

                             </table>

                             </div>  

                         </div>

                       <?php } ?>


          <?php if($fetchcmp->up_almchkv == 1){ ?>

                 <div class="col-lg-3">

                  <div class="form-group">

                   <label for="cmp_ctg">AOA Upload:</label>

                         <table class="table table-bordered">

                                  <thead>

                                    <tr style="color: #900c09;">

                                      <th>Attachments:</th>

                                    </tr>

                                  </thead>

                                  <tbody>

                                  <tr>
                                      
                                       <?php if($fetchcmp->lm_aupls !=''){ ?>

                                    <td><a style="text-decoration: none;" href="dwjvclntlmaoa.php?id=<?php echo $fetchcmp->id; ?>&&download_file=<?php echo $fetchcmp->lm_aupls; ?>"><strong><?php echo $fetchcmp->lm_aupls; ?></strong></a></td>

                                   <?php } else{ ?>

                                         <td colspan="2" style="text-align: center;"><strong>No Records Found</strong></td>

                                   <?php } ?>

                                  </tr>    

                                 </tbody>

                             </table>

                            </div>     

                   </div>

                 <?php } ?>

               </div>

               <?php } ?>
                
              </div>
              
            </div>
         
             
           <div class="col-lg-12">
               <?php if($fetchcmp->cmprf_chkv ==1){ ?>

                  <div class="col-lg-4">

                  <div class="form-group">

                   <label for="cmp_prof">Company Profile: </label>

                         <table class="table table-bordered">

                                  <thead>

                                    <tr style="color: #900c09;">

                                      <th>Attachments:</th>

                                    </tr>

                                  </thead>

                                  <tbody>

                                  <tr>
 
                               

                                        <?php if($fetchcmp->cprf_upls != ''){ ?>

                                    <td><a style="text-decoration: none;" href="dwjvclcmpprf.php?id=<?php echo $fetchcmp->id; ?>&&download_file=<?php echo $fetchcmp->cprf_upls; ?>"><strong><?php echo $fetchcmp->cprf_upls; ?></strong></a></td>

                                   <?php } else{ ?>

                                    <td colspan="2" style="text-align: center;"><strong>No Records Found</strong></td>

                                   <?php  } ?>

                                  </tr>    

                                 </tbody>

                             </table>

                          </div>

                      </div>
                    <?php } ?>

                <?php if($fetchcmp->uppan_chkv ==1){ ?>

                  <div class="col-lg-4">

                   <div class="form-group">

                    <label for="panc">Pan:</label>

                         <table class="table table-bordered">

                                  <thead>

                                    <tr style="color: #900c09;">

                                      <th>Attachments:</th>

                                    </tr>

                                  </thead>

                                  <tbody>

                                  <tr>
 
                                  <?php if($fetchcmp->pan_upls){ ?>

                                    <td><a style="text-decoration: none;" href="dwjvclntcmpan.php?id=<?php echo $fetchcmp->id; ?>&&download_file=<?php echo $fetchcmp->pan_upls; ?>"><strong><?php echo $fetchcmp->pan_upls; ?></strong></a></td>
                                    
                                    <?php } else{ ?>

                                         <td colspan="2" style="text-align: center;"><strong>No Records Found</strong></td>

                                    <?php  } ?>

                                  </tr>    

                                 </tbody>

                             </table>

                          </div>   

                 </div>

               <?php } ?>

           <?php if($fetchcmp->upmsme_chkv == 1){ ?>

                <div class="col-lg-4">

                 <div class="form-group">

                   <label for="msmec">MSME: </label>
                    
                       <table class="table table-bordered">

                                  <thead>

                                    <tr style="color: #900c09;">

                                      <th>Attachments:</th>

                                    </tr>

                                  </thead>

                                  <tbody>

                                  <tr>
 
                                
                                        <?php if($fetchcmp->msme_upls !=''){ ?>

                                    <td><a style="text-decoration: none;" href="dwjvclntcmsme.php?id=<?php echo $fetchcmp->id; ?>&&download_file=<?php echo $fetchcmp->msme_upls; ?>"><strong><?php echo $fetchcmp->msme_upls; ?></strong></a></td>
                                    
                                    <?php } else{ ?>

                                         <td colspan="2" style="text-align: center;"><strong>No Records Found</strong></td>

                                    <?php  } ?>

                                  </tr>    

                                 </tbody>

                             </table>

                               </div> 

                          </div>

                        <?php } ?>

                    </div>  


             <div class="col-lg-12">

             <?php if($fetchcmp->upgst_chkv == 1){ ?>

               <div class="col-lg-3">

                 <div class="form-group">

                   <label for="gstc">GST: </label>

                      <table class="table table-bordered">

                                  <thead>

                                    <tr style="color: #900c09;">

                                      <th>Attachments:</th>

                                    </tr>

                                  </thead>

                                  <tbody>

                                  <tr>
 
                                  <?php if($fetchcmp->gst_upls !='') { ?>
                                       
                                    <td><a style="text-decoration: none;" href="dwjvclntcgst.php?id=<?php echo $fetchcmp->id; ?>&&download_file=<?php echo $fetchcmp->gst_upls; ?>"><strong><?php echo $fetchcmp->gst_upls; ?></strong></a></td>
                                    
                                   <?php } else{ ?>

                                         <td colspan="2" style="text-align: center;"><strong>No Records Found</strong></td>

                                    <?php  } ?>

                                  </tr>    

                                 </tbody>

                             </table>

                             </div>

                      </div>

                    <?php } ?>

           <?php if($fetchcmp->upcntlis_chkv == 1){ ?>

              <div class="col-lg-3">

                 <div class="form-group">

                   <label for="contlc">Contractor Licence: </label>

                     <table class="table table-bordered">

                                  <thead>

                                    <tr style="color: #900c09;">

                                      <th>Attachments:</th>

                                    </tr>

                                  </thead>

                                  <tbody>

                                  <tr>
 
                                 
                                   <?php if($fetchcmp->cnts_upls !=''){ ?>

                                    <td><a style="text-decoration: none;" href="dwjvclntcntorl.php?id=<?php echo $fetchcmp->id; ?>&&download_file=<?php echo $fetchcmp->cnts_upls; ?>"><strong><?php echo $fetchcmp->cnts_upls; ?></strong></a></td>
                                    
                                   <?php } else{ ?>

                                         <td colspan="2" style="text-align: center;"><strong>No Records Found</strong></td>

                                    <?php  } ?>

                                  </tr>    

                                 </tbody>

                             </table>

                             </div>   

                         </div> 

                       <?php } ?>
                        
                    <div class="col-lg-6">

                     <div class="form-group">

                    <label>Other Attachments:</label>

                    <br>

                     <table class="table table-bordered">

                              <thead>

                                <tr style="color: #900c09;">
                                
                                  <th>#</th>

                                  <th>Attachments:</th>

                                </tr>

                              </thead>
                                <?php

                                $sl = 1;
                          
                                $cmothinf = mysqli_query($con, "SELECT * FROM `tend_jv_client_finalscothi`  WHERE `select_id`='$ftchjvcs->jv_company' AND `srch_id`='$ftchjvcs->srch_id' AND `upothr_chkv`='1'");

                                $count_othi = mysqli_num_rows($cmothinf);

                                if ($count_othi > 0) {

                               while ($getothi = mysqli_fetch_object($cmothinf)) {
                              ?>            
                              <tbody>

                              <tr>
                              
                              <td><?php echo $sl; ?></td>

                              <td><strong><a href="dwjvclntcothrimfor.php?id=<?php echo $getothi->id; ?>&&download_file=<?php echo $getothi->othruplds; ?>"><?php echo $getothi->othruplds; ?></a></strong></td>

                              </tr>    

                             </tbody>

                            <?php $sl++; } } else { ?>

                            <tbody>

                              <tr>

                              <td colspan="3" style="text-align: center;"><strong>No Records Found</strong></td>

                            </tr>

                            </tbody>

                          <?php } ?>


                         </table>


                    </div>

                  </div>
                
              </div>

          
              <div class="col-lg-12">
                
                <legend><h5><b style="color: #148c98;">Manapower Details</b></h5></legend>

                <div class="form-group">
                  
                  <table class="table table-bordered">

                              <thead>

                                <tr style="color: #900c09;">
                                
                                  <th>#</th>

                                  <th>Attachments Of CV</th>
                                   
                                </tr>

                              </thead>
                                <?php
                                $sl = 1;
                                  
                                $mndtlqr = mysqli_query($con, "SELECT * FROM `tend_jv_cllient_finalsmndtl` WHERE `mselect_id`='$ftchjvcs->jv_company' AND `srch_id`='$ftchjvcs->srch_id' AND `md_upchkv`='1'");
                                $count_mndt = mysqli_num_rows($mndtlqr);

                                if ($count_mndt > 0) {
                               while ($getmndtls = mysqli_fetch_object($mndtlqr)) {
                              ?>            
                          <tbody>

                          <tr>
                            <?php $chkbvmnpan= $getmndtls->md_upchkv; ?>

                          <td><?php echo $sl; ?></td>

                          <td><strong><a href="dwjvclntmnpdtl.php?id=<?php echo $getmndtls->id; ?>&&download_file=<?php echo $getmndtls->mnpd_upld; ?>"><?php echo $getmndtls->mnpd_upld; ?></a></strong></td>

                          </tr>       

                         </tbody>
                         
                        <?php $sl++; } } else { ?>

                        <tbody>

                          <tr>

                          <td colspan="3" style="text-align: center;"><strong>No Records Found</strong></td></tr>

                        </tbody>

                      <?php } ?>

                      </table>

                </div>

              </div>
               

              <div class="col-lg-12">

                <legend><h5><b style="color: #148c98;">Credential Details</b></h5></legend>

                <div class="form-group">

                     <table class="table table-bordered">

                              <thead>

                                <tr style="color: #900c09;">
                              
                                  <th>#</th>

                                  <th>Experience cert</th>

                                  <th>Work Order</th>

                                </tr>

                              </thead>

                                <?php
                              
                                $sl = 1;
                                $crdtlsqury = mysqli_query($con, "SELECT * FROM `tend_jv_client_finalscrdtl` WHERE `select_id`='$ftchjvcs->jv_company' AND `srch_id`='$ftchjvcs->srch_id' AND `crddtls_chkv`='1'");
                               
                                $count_crdtl = mysqli_num_rows($crdtlsqury);

                                if ($count_crdtl > 0) {
                               while ($getcrdtl = mysqli_fetch_object($crdtlsqury)) {
                              ?> 

                              <tbody> 

                              <tr>
                               
                             <td><?php echo $sl; ?></td>
                             
                              <td><strong><a href="dwjvclntcexpcrtf.php?id=<?php echo $getcrdtl->id; ?>&&download_file=<?php echo $getcrdtl->expupld; ?>"><?php echo $getcrdtl->expupld; ?></a></strong></td>

                              <td><strong><a href="dwjvclntcwrkodr.php?id=<?php echo $getcrdtl->id; ?>&&download_file=<?php echo $getcrdtl->wrkupld; ?>"><?php echo $getcrdtl->wrkupld; ?></a></strong></td>

                              </tr>  

                             </tbody>

                            <?php $sl++; } } else { ?>

                            <tbody>

                              <tr>

                              <td colspan="4" style="text-align: center;"><strong>No Records Found</strong></td></tr>

                            </tbody>

                          <?php } ?>

                        </table>

                   </div>

              </div>


              <div class="col-lg-12"> 

                <legend><h5><b style="color: #148c98;">Financial Details</b></h5></legend>
                  
                       <div class="col-lg-4">

                         <label>Balance Sheet:</label>

                          <div class="form-group">

                            <table class="table table-bordered">

                              <thead>

                                <tr style="color: #900c09;">

                                  <th>#</th>

                                  <th>Attachments:</th>

                                </tr>

                              </thead>
                              <?php
                                
                                $sl = 1;
                                $finblsqury = mysqli_query($con, "SELECT * FROM `tend_jv_client_finalsbals` WHERE `select_id`='$ftchjvcs->jv_company' AND `srch_id`='$ftchjvcs->srch_id' AND `bls_attchkv`='1'");
                                $cntbls = mysqli_num_rows($finblsqury);

                                if ($cntbls > 0) {
                               while ($getfbls = mysqli_fetch_object($finblsqury)) {
                              ?>            
                              <tbody> 

                              <tr>
                               
                              <td><?php echo $sl; ?></td>

                              <td><strong><a href="dwjvclntfbls.php?id=<?php echo $getfbls->id; ?>&&download_file=<?php echo $getfbls->balsupld; ?>"><?php echo $getfbls->balsupld; ?></a></strong></td>

                              </tr>  

                             </tbody>

                            <?php $sl++; } } else { ?>

                            <tbody>

                              <tr>

                              <td colspan="3" style="text-align: center;"><strong>No Records Found</strong></td></tr>

                            </tbody>

                         <?php } ?>

                        </table>

                      </div>

                    </div>

                      <div class="col-lg-4">

                         <label>Income Tax Return:</label>

                         <div class="form-group">

                           <table class="table table-bordered">

                              <thead>

                                <tr style="color: #900c09;">
                               
                                  <th>#</th>

                                  <th>Attachments:</th>

                                </tr>

                              </thead>
                              <?php
                               
                                $sl = 1;
                                $fintrqury = mysqli_query($con, "SELECT * FROM `tend_jv_client_finalsincomt` WHERE `select_id`='$ftchjvcs->jv_company' AND `srch_id`='$ftchjvcs->srch_id' AND `itr_attchkv`='1'");
                                $cntitr = mysqli_num_rows($fintrqury);

                                if ($cntitr > 0) {
                               while ($getinctr = mysqli_fetch_object($fintrqury)) {
                              ?>            
                              <tbody>

                              <tr>
                               
                              <td><?php echo $sl; ?></td>

                              <td><strong><a href="dwjvclntfitrt.php?id=<?php echo $getinctr->id; ?>&&download_file=<?php echo $getinctr->inctskupld; ?>"><?php echo $getinctr->inctskupld; ?></a></strong></td>

                              </tr>

                             </tbody>

                            <?php $sl++; } } else { ?>

                            <tbody>

                              <tr>

                              <td colspan="3" style="text-align: center;"><strong>No Records Found</strong></td></tr>

                            </tbody>

                          <?php } ?>

                      </table>

                     </div>

                   </div> 

                     <div class="col-lg-4">

                        <label>Credit Limit:</label>

                         <div class="form-group">

                          <table class="table table-bordered">

                              <thead>

                                <tr style="color: #900c09;">

                                  <th>#</th>

                                  <th>Attachments:</th>

                                </tr>

                              </thead>
                              <?php
                              
                                $sl = 1;
                                $fcrdlqury = mysqli_query($con, "SELECT * FROM `tend_jv_client_finalscreditl` WHERE `select_id`='$ftchjvcs->jv_company' AND `srch_id`='$ftchjvcs->srch_id' AND `crd_attchkv`='1'");
                                $cntclm = mysqli_num_rows($fcrdlqury);
                                if ($cntclm > 0) {
                               while ($getcrdlmt = mysqli_fetch_object($fcrdlqury)) {
                              ?>            
                              <tbody> 

                              <tr>
                               
                              <td><?php echo $sl; ?></td>

                              <td><strong><a href="dwjvclntfcrdlm.php?id=<?php echo $getcrdlmt->id; ?>&&download_file=<?php echo $getcrdlmt->crdlimup; ?>"><?php echo $getcrdlmt->crdlimup; ?></a></strong></td>

                              </tr>   

                             </tbody>

                            <?php $sl++; } } else { ?>

                            <tbody>

                              <tr>

                              <td colspan="3" style="text-align: center;"><strong>No Records Found</strong></td></tr>

                            </tbody>

                          <?php } ?>
                      </table>

                   </div>

                 </div>
                  
                </div>

                    <div class="col-lg-12">  
                       <div class="col-lg-4">

                        <label>Cash Credit Limit:</label>

                         <div class="form-group">

                          <table class="table table-bordered">

                              <thead>
                                <tr style="color: #900c09;">

                                  <th>#</th>

                                  <th>Attachments:</th>

                                </tr>

                              </thead>

                              <?php
                               
                                $sl = 1;

                                $fcclmqury = mysqli_query($con, "SELECT * FROM `tend_jv_client_finalscshclm` WHERE `select_id`='$ftchjvcs->jv_company' AND `srch_id`='$ftchjvcs->srch_id' AND `ccl_attchkv`='1'");

                                $cntcclm = mysqli_num_rows($fcclmqury);
                                if ($cntcclm > 0) {
                               while ($getcclmt = mysqli_fetch_object($fcclmqury)) {
                              ?>  

                              <tbody> 

                              <tr>
                              
                              <td><?php echo $sl; ?></td>

                              <td><strong><a href="dwjvclntfcshclim.php?id=<?php echo $getcclmt->id; ?>&&download_file=<?php echo $getcclmt->ccrdlupl; ?>"><?php echo $getcclmt->ccrdlupl; ?></a></strong></td>

                              </tr>  

                             </tbody>

                            <?php $sl++; } } else { ?>

                            <tbody>

                              <tr>

                              <td colspan="3" style="text-align: center;"><strong>No Records Found</strong></td></tr>

                            </tbody>

                          <?php } ?>

                      </table>

                   </div>

                 </div>
                
                    <div class="col-lg-4">

                        <label>Sovency Certificate Limit:</label>

                         <div class="form-group">

                          <table class="table table-bordered">

                              <thead>

                                <tr style="color: #900c09;">

                                  <th>#</th>

                                  <th>Attachments:</th>

                                </tr>

                              </thead>
                              <?php
                              
                                $sl = 1;
                                $fsclmqury = mysqli_query($con, "SELECT * FROM `tend_jv_client_finalsvcrtlm` WHERE `select_id`='$ftchjvcs->jv_company' AND `srch_id`='$ftchjvcs->srch_id' AND `scl_attchkv`='1'");
                                $cntsclm = mysqli_num_rows($fsclmqury);
                                if ($cntsclm > 0) {
                               while ($getsclmt = mysqli_fetch_object($fsclmqury)) {
                              ?>            
                              <tbody>  

                              <tr>
                                
                              <td><?php echo $sl; ?></td>

                              <td><strong><a href="dwjvclntfsvclm.php?id=<?php echo $getsclmt->id; ?>&&download_file=<?php echo $getsclmt->svclupld; ?>"><?php echo $getsclmt->svclupld; ?></a></strong></td>

                              </tr> 

                             </tbody>

                            <?php $sl++; } } else { ?>

                            <tbody>

                              <tr>

                              <td colspan="3" style="text-align: center;"><strong>No Records Found</strong></td></tr>

                            </tbody>

                          <?php } ?>

                      </table>

                   </div>

                 </div>
                 
                    <div class="col-lg-4">

                        <label>Turnover Summary Sheet:</label>

                         <div class="form-group">

                          <table class="table table-bordered">

                              <thead>
                                <tr style="color: #900c09;">

                                  <th>#</th>

                                  <th>Attachments:</th>

                                </tr>

                              </thead>
                              <?php
                              
                                $sl = 1;
                                $ftsshqury = mysqli_query($con, "SELECT * FROM `tend_jv_client_finalsturnos` WHERE `select_id`='$ftchjvcs->jv_company' AND `srch_id`='$ftchjvcs->srch_id' AND `tos_attchkv`='1'");
                                $cntsht = mysqli_num_rows($ftsshqury);
                                if ($cntsht > 0) {
                               while ($getsht = mysqli_fetch_object($ftsshqury)) {
                              ?>  

                              <tbody>  

                              <tr>
                             
                                <td><?php echo $sl; ?></td>

                              <td><strong><a href="dwjvclntftsht.php?id=<?php echo $getsht->id; ?>&&download_file=<?php echo $getsht->turnovupld; ?>"><?php echo $getsht->turnovupld; ?></a></strong></td>

                              </tr>     

                             </tbody>

                            <?php $sl++; } } else { ?>
                            <tbody>

                              <tr>

                              <td colspan="3" style="text-align: center;"><strong>No Records Found</strong></td></tr>

                            </tbody>

                          <?php } ?>

                      </table>

                   </div>

                 </div>
             
             </div>

              <div class="col-lg-12">

                     <div class="col-lg-4">

                        <label>Net Worth:</label>

                         <div class="form-group">

                          <table class="table table-bordered">

                              <thead>

                                <tr style="color: #900c09;">
                                
                                  <th>#</th>

                                  <th>Attachments:</th>

                                </tr>

                              </thead>

                              <?php
                                
                                $sl = 1;
                                $ftsshtqury = mysqli_query($con, "SELECT * FROM `tend_jv_client_finalsnetwrth` WHERE `select_id`='$ftchjvcs->jv_company' AND `srch_id`='$ftchjvcs->srch_id' AND `nw_attchkv`='1'");
                                $cnttsysh = mysqli_num_rows($ftsshtqury);
                                if ($cnttsysh > 0) {
                               while ($gettsysh = mysqli_fetch_object($ftsshtqury)) {
                              ?>            
                              <tbody>

                              <tr>
                                
                              <td><?php echo $sl; ?></td>

                              <td><strong><a href="dwjvclntfnetwth.php?id=<?php echo $gettsysh->id; ?>&&download_file=<?php echo $gettsysh->netwrtupld; ?>"><?php echo $gettsysh->netwrtupld; ?></a></strong></td>


                              </tr>   

                             </tbody>

                            <?php $sl++; } } else { ?>

                            <tbody>

                              <tr>

                              <td colspan="3" style="text-align: center;"><strong>No Records Found</strong></td></tr>

                            </tbody>

                          <?php } ?>

                      </table>

                   </div>

                 </div>

                  <div class="col-lg-4">

                        <label>Working Capital:</label>

                         <div class="form-group">

                          <table class="table table-bordered">

                              <thead>

                                <tr style="color: #900c09;">
                                
                                  <th>#</th>

                                  <th>Attachments:</th>

                                </tr>

                              </thead>

                              <?php
                               
                                $sl = 1;
                                $fwrkcqury = mysqli_query($con, "SELECT * FROM `tend_jv_client_finalswrkcpt` WHERE `select_id`='$ftchjvcs->jv_company' AND `srch_id`='$ftchjvcs->srch_id' AND `wrc_attchkv`='1'");
                                $cntwrkc = mysqli_num_rows($fwrkcqury);
                                if ($cntwrkc > 0) {
                               while ($getwrkcptl = mysqli_fetch_object($fwrkcqury)) {
                              ?>            
                              <tbody>     

                              <tr>
                                
                              <td><?php echo $sl; ?></td>
                             
                              <td><strong><a href="dwjvclntfwrkcptl.php?id=<?php echo $getwrkcptl->id; ?>&&download_file=<?php echo $getwrkcptl->wrkcupld; ?>"><?php echo $getwrkcptl->wrkcupld; ?></a></strong></td>

                              </tr> 

                             </tbody>

                            <?php $sl++; } } else { ?>
                            <tbody>

                              <tr>

                              <td colspan="3" style="text-align: center;"><strong>No Records Found</strong></td></tr>

                            </tbody>

                          <?php } ?>
                      </table>
                   </div>
                 </div>

              </div>

            
            </div>

          <!--End // -->


          </div>

        </div>

        <div class="clearfix"></div>

      </div>
 
            </fieldset><br>

       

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
