<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php require_once('../../workflownotif.php'); 
require_once('msg_function.php');
?>


<?php
      if(isset($_GET['id'])){
        $id = $_GET['id'];
      
     
$query = mysqli_query($con,"SELECT * FROM `aset_stock_entry` WHERE  id = '$id'");
while ($ftch = mysqli_fetch_object($query)) {
     // $name = $ftch->item_name;
     // $subtype = $ftch->sub_type;
 $ider = $ftch->id;
//  echo $ider;
        $vw = mysqli_query($con,"SELECT x.*,z.name,z.sub_type,w.subtypenm FROM aset_stock_entry  x, aset_item_creation z,fin_grouping_subtype w WHERE x.id = '$ider'AND x.item_name = z.id AND z.sub_type = w.id"); 
        $ftch_dtl = mysqli_fetch_object($vw);

    }
}
if(isset($_POST['stgaprvl']) ) { 
  $itemid = mysqli_real_escape_string($con, $_POST['itemid']);
    $aprvn = mysqli_real_escape_string($con, $_POST['aprvn']);
  
  $frmid = $_GET['stgaprvl'];
   $query = mysqli_query($con,"SELECT * FROM `aset_stock_entry` WHERE  id = '$itemid'");
   $ftch = mysqli_fetch_object($query);
        // $name = $ftch->item_name;
        // $subtype = $ftch->sub_type;
    $ider = $ftch->id;
   //  echo $ider;
           $vw = mysqli_query($con,"SELECT x.*,z.name,z.sub_type,w.subtypenm FROM aset_stock_entry  x, aset_item_creation z,fin_grouping_subtype w WHERE x.id = '$ider'AND x.item_name = z.id AND z.sub_type = w.id"); 
           $fetch_dtl = mysqli_fetch_object($vw);
   
     
  $curemp = $_SESSION['ERP_SESS_ID'];	
  
  $created_on = date('Y-m-d H:i:s');
 
  // $srchqr = mysqli_query($con, "SELECT * FROM `aset_stock_entry` WHERE `id`="."'.$frmid.'");

  // $fthstg = mysqli_fetch_object($srchqr);
  // $vw = mysqli_query($con,"SELECT x.*,z.name,z.sub_type,w.subtypenm FROM aset_stock_entry  x, aset_item_creation z,fin_grouping_subtype w WHERE x.id = '$frmid'AND x.item_name = z.id AND z.sub_type = w.id"); 
  // $fetch_dtl = mysqli_fetch_object($vw);
//  echo '<pre>';print_r($fetch_dtl);exit();
  
  $final_aprval = 1;
 
    $updfstg = mysqli_query($con, "UPDATE `aset_stock_entry` SET `status`='$final_aprval',`reason`='$aprvn' WHERE `id`='$itemid'");
    // Notification send code (Will send notification when edited by Sibun sir)
        $created_by = $_SESSION['ERP_SESS_ID'];
        $approver_qry = mysqli_query($con,"SELECT * FROM asset_approval_matrix where aprv_form='Stock Entry'");
        $approver_id = mysqli_fetch_object($approver_qry);
        
        $amount = "";
        $apprv_id = 55 ;
        $created_id = $created_by;
        $msg1 = "Asset named ".$fetch_dtl->description." under item named ".$fetch_dtl->name." is approved by ".$_SESSION['ERP_SESS_FULLNAME']." under stock entry.";
        if ($fetch_dtl->asset_type == 'Admin') {
          $page_url = "asset/asset_panel/admin_asset_list.php";
        }else{
          $page_url = "asset/asset_panel/asset_approved_list.php";
          // $page_url = "asset/asset_panel/stock_view.php";
        }
        // $page_url = "asset/asset_panel/stock_view.php";
        
        sendWfnotification($con,$msg1,$last_id,"Asset",'NA','NA',$apprv_id,$page_url,$created_id);
        set_msg('Stock approved successfully.Please Do not refresh page.','success');

      echo '<script>
      window.location = "stock_view.php";
      </script>';
      // echo '<script>
      //     window.onload = function() {
      //         history.replaceState("", "", "stock_entry.php");
      //     }
      // </script>';
    // Notification send code

  
 

  // $msg = "Stock entry Approved";
  // if (isset($_GET['stgaprvl'])) {
    // header("location:stock_view.php?msg=$msg");
  // }
  
}

if(isset($_POST['rejection'])) {
  $itemid = mysqli_real_escape_string($con, $_POST['itemid']);
    $rjctn = mysqli_real_escape_string($con, $_POST['rjctn']);
    $rjct_on = date('Y-m-d H:i:s');
    // echo "UPDATE `aset_stock_entry` SET `reason`='$rjctn',`status`='0' WHERE `id`='$itemid'";exit();
    $updrjct = mysqli_query($con, "UPDATE `aset_stock_entry` SET `reason`='$rjctn',`status`='0' WHERE `id`='$itemid'");
    // old query
    // $updrjct = mysqli_query($con, "UPDATE `aset_stock_entry` SET `reason`='$rjctn',`final_aprval`=2 WHERE `id`='$itemid'");
   
      // echo 'x';exit();
    
    
    
    $srchqr = mysqli_query($con, "SELECT * FROM `aset_stock_entry` WHERE `id`="."'$itemid'");
    $fthstg = mysqli_fetch_object($srchqr);
    $vw = mysqli_query($con,"SELECT x.*,z.name,z.sub_type,w.subtypenm FROM aset_stock_entry  x, aset_item_creation z,fin_grouping_subtype w WHERE x.id = '$itemid'AND x.item_name = z.id AND z.sub_type = w.id"); 
    $fetch_dtl = mysqli_fetch_object($vw);
    
    // Notification send code
          $created_by = $_SESSION['ERP_SESS_ID'];
          $approver_qry = mysqli_query($con,"SELECT * FROM asset_approval_matrix where aprv_form='Stock Entry'");
          $approver_id = mysqli_fetch_object($approver_qry);
          // item details
          $item_details_qry = mysqli_query($con,"SELECT * FROM aset_item_creation where `id`='$itemid'");
          $item_details_data = mysqli_fetch_object($item_details_qry);
          // item details
          $amount = "";
          $apprv_id = '55' ;
          $created_id = $created_by;
          $msg1 = $fetch_dtl->description." is rejected by  ".$_SESSION['ERP_SESS_FULLNAME']." under stock entry for reason - ".$rjctn;
          $page_url = "asset/asset_panel/asset_rejected_list.php";
          sendWfnotification($con,$msg1,$last_id,"Asset",'NA','NA',$apprv_id,$page_url,$created_id);
    // Notification send code 
if ($updrjct) {
 echo '<script>
   
     window.location = "asset_rejected_list.php";
   </script>';
}
 
 
}

    ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>Add Asset Item Stock : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">
<!-- New added css by kalyani 1-9-22-->
<link href="../../css/custom-menu.css" rel="stylesheet" type="text/css">
        <link href="../../css/responcive.css" rel="stylesheet" type="text/css">
        <!-- New added css by kalyani 1-9-22-->
        <!-- Morris Charts CSS -->
        <link href="../../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
        <![endif]-->
    
     <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
    
    <link rel="shortcut icon" href="../../images/favicon.png" />
    
<!-- Calendar -->
<!-- <script type="text/javascript" src="../../calendar/datepicker.js"></script>
<link rel="stylesheet" type="text/css" href="../../calendar/datepicker.css"/> -->
<!-- //Calendar -->

<!-- Used For Auto Typing Search -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />    
<!-- // Used For Auto Typing Search-->    
    
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<!-- DATETIMEPICKER CDNs -->

        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>


       <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

     

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

        <!-- DATETIMEPICKER CDNs -->




 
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
              <h4 class="page-header">Stock Entry</h4>
                <span><button onClick='javascript:location.href="stock_view.php"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;">Back to List</button>
                  </span>
                  <?php 
							      echo get_msg();
							    ?>
                  <span id="msg_show"></span>
                  <?php if(isset($_GET['msg'])) { 
                   $msg = $_GET['msg'];
                  echo "<i style=color:#33D15B;>".$msg."</i>";
                   } ?>
                   <?php if(isset($msgel)) { echo "<i style=color:#D71313;>".$msgel."</i>"; } ?> 
                         
              </div>
                    <!-- /.col-lg-12 -->
          </div>
          <div class="row">
           
            <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
              <fieldset>
                <legend><h5><b>Information:</b></h5></legend>  
      
                 
                <div class="row">

                     <div class="col-lg-4">
                      <div class="form-group">
                        <label for="serial">Serial No:</label>
                         <?php echo $ftch_dtl->auto_serial; ?>
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="form-group">
                        <label for="itemname">Item Name:</label>
                         <?php echo $ftch_dtl->name; ?>
                      <!-- ID For Who given the Task -->
                      </div>
                    </div>
                        <div class="col-lg-4">
                      <div class="form-group">
                        <label for="itemname">Name Of Asset:</label>
                         <?php echo $ftch_dtl->description; ?>
                      </div>
                    </div>
                     
                    <div class="col-lg-4">
                      <div class="form-group">
                        <label for="itemname">QTY:</label>
                         <?php echo $ftch_dtl->qty; ?>
                      </div>
                  </div>
                   
                    <div class="col-lg-4">
                      <div class="form-group">
                        <label for="itemname">Sub Type:</label>
                         <?php echo $ftch_dtl->subtypenm; ?>
                      </div>
                    </div>
                     <div class="col-lg-4">
                      <div class="form-group">
                        <label for="itemname">Date Of Purchase:</label>
                         <?php echo $ftch_dtl->date_purchase; ?>
                      </div>
                    </div>
                
                 
                    <div class="col-lg-4">
                      <div class="form-group">
                        <label for="itemname">Inv no:</label>
                         <?php echo $ftch_dtl->inv_no; ?>
                      </div>
                    </div>
                      <div class="col-lg-4">
                      <div class="form-group">
                        <label for="itemname">Amount:</label>
                         <?php if($ftch_dtl->amount != ''){ echo $ftch_dtl->amount; } ?>
                      </div>
                    </div>
                     <?PHP
                    if($ftch_dtl->att_inv != '')
                    {
                      ?>
                       <div class="col-lg-4">
                      <div class="form-group">
                        <label for="itemname"> Inv. No Attached Data:</label>
                         <!-- <img src="attinv/<?php echo $ftch_dtl->att_inv; ?>" style = "width: 100%; height: 350px;"> -->
                         <a href="attinv/<?php echo $ftch_dtl->att_inv; ?>" target="_blank"><?php echo $ftch_dtl->att_inv; ?></a>
                         </div>
                    </div>
              
               
                       <?PHP
                    }
                    ?>
                
                        <div class="col-lg-4">
                      <div class="form-group">
                        <label for="itemname">Supplier:</label>
                         <?php echo $ftch_dtl->supplier; ?>
                      </div>
                    </div>
                     <div class="col-lg-4">
                      <div class="form-group">
                        <label for="itemname">Godown:</label>
                         <?php echo $ftch_dtl->godowo; ?>
                      </div>
                    </div>
                    
                    <div class="col-lg-4">
                      <div class="form-group">
                        <label for="itemname">Warranty:</label>
                         <?php echo $ftch_dtl->warrenty; ?>
                      </div>
                    </div>
                    <?PHP
                    if($ftch_dtl->att_war != '')
                    {
                      ?>
                    
                    <div class="col-lg-4">
                      <div class="form-group">
                        <label for="itemname">Warranty Attached Data:</label>
                         <!-- <img src="attwar/<?php echo $ftch_dtl->att_war; ?>" style = "width: 100%; height: 350px;"> -->
                         <a href="attwar/<?php echo $ftch_dtl->att_war; ?>" target="_blank"><?php echo $ftch_dtl->att_war; ?></a>
                      </div>
                    </div>
                      <?PHP
                    }
                    ?>
                    <div class="col-lg-4">
                      <div class="form-group">
                        <label for="itemname">Asset Serial No:</label>
                         <?php echo $ftch_dtl->serial_no; ?>
                      </div>
                    </div>
                    </div>
            </fieldset> 
            <?php
                    $sub_type = $ftch_dtl->sub_type;

                    if($ftch_dtl->sub_type == '6')
                    {

                        $que = "SELECT * FROM `aset_stock_entry_vechile` WHERE name_id = '$id'";
                        $que_co = mysqli_query($con, $que);
                        $ftch_vechile = mysqli_fetch_object($que_co);
                   
        
            ?>
            <fieldset>
               <legend><h5><b>Additional Information</b></h5></legend>

                <div class="row">
                <div class="col-lg-3">
                      <div class="form-group">
                        <label for="itemname">RC Name:</label>
                        <?php echo $ftch_vechile->rc_name; ?>

                     </div>
                  </div>
                   <div class="col-lg-3">
                      <div class="form-group">
                        <label for="itemname">Chasis No.:</label>
                        <?php echo $ftch_vechile->chasis; ?>

                     </div>
                  </div>
                    <div class="col-lg-3">
                      <div class="form-group">
                        <label for="itemname">Engine No.:</label>
                        <?php echo $ftch_vechile->engie; ?>

                     </div>
                  </div>
              </div>
              <div class="row">
                  <div class="col-lg-3">
                      <div class="form-group">
                        <label for="itemname">RC date.:</label>
                        <?php echo $ftch_vechile->rc_date; ?>

                     </div>
                  </div>
                    
                  <div class="col-lg-3">
                      <div class="form-group">
                        <label for="itemname">Valid Upto:</label>
                        <?php echo $ftch_vechile->rc_valid; ?>

                     </div>
                  </div>
                  <?php 
                  if($ftch_vechile->rc_file != "")
                  {
                  ?>
                  <div class="col-lg-4">
                      <div class="form-group">
                        <label for="itemname">RC Attached File:</label>
                       <!-- <img src="ve_rc/<?php echo $ftch_vechile->rc_file; ?>" style = "width: 100%; height: 200px;"> -->
                       <a href="ve_rc/<?php echo $ftch_vechile->rc_file; ?>" target="_blank"><?php echo $ftch_vechile->rc_file; ?></a>
                     </div>
                  </div>
                  <?php
                }
                ?>
              </div>
                   <div class="row">
                  <div class="col-lg-3">
                      <div class="form-group">
                        <label for="itemname">INS No:</label>
                        <?php echo $ftch_vechile->ins_no; ?>

                     </div>
                  </div>
                    
                  <div class="col-lg-3">
                      <div class="form-group">
                        <label for="itemname">Valid Upto:</label>
                        <?php echo $ftch_vechile->ins_valid; ?>

                     </div>
                  </div>
                   <?php 
                  if($ftch_vechile->ins_file != "")
                  {
                  ?>
                  <div class="col-lg-4">
                      <div class="form-group">
                        <label for="itemname">INS Attached File:</label>
                      <!--  <img src="ve_ins/<?php echo $ftch_vechile->ins_file; ?>" style = "width: 100%; height: 200px;"> -->
                      <a href="ve_ins/<?php echo $ftch_vechile->ins_file; ?>" target="_blank"><?php echo $ftch_vechile->ins_file; ?></a>
                     </div>
                  </div>
                  <?php
                }
                ?>
              </div>
                   <div class="row">
                  <div class="col-lg-3">
                      <div class="form-group">
                        <label for="itemname">Poc No:</label>
                        <?php echo $ftch_vechile->poc_no; ?>

                     </div>
                  </div>
                    
                  <div class="col-lg-3">
                      <div class="form-group">
                        <label for="itemname">Valid Upto:</label>
                        <?php echo $ftch_vechile->poc_valid; ?>

                     </div>
                  </div>
                   <?php 
                  if($ftch_vechile->poc_file != "")
                  {
                  ?>
                  <div class="col-lg-4">
                      <div class="form-group">
                        <label for="itemname">POC Attached File:</label>
                       <!-- <img src="ve_poc/<?php echo $ftch_vechile->poc_file; ?>" style = "width: 100%; height: 200px;"> -->
                       <a href="ve_poc/<?php echo $ftch_vechile->poc_file; ?>" target="_blank"><?php echo $ftch_vechile->poc_file; ?></a>
                     </div>
                  </div>
                  <?php
                }
                ?>
              </div>
            </fieldset>
            <fieldset>
               <?php 
              if($ftch_vechile->maintain == '2')
                        {
                            
                             $query2 = "SELECT * FROM `aset_stock_entry_maintain` WHERE name_id = '$id'";
                        $query_co = mysqli_query($con, $query2);
                        $ftch_maintain = mysqli_fetch_object($query_co);
                      }
                            ?>
                             <legend><h5><b>Maintainance Required:</b></h5></legend> 

                              <div class="row">
                  <div class="col-lg-3">
                      <div class="form-group">
                        <label for="itemname">Maintainance:</label>
                        <?php if($ftch_vechile->maintain == '2'){ echo "Yes";} else { echo "No";} ?>
                      </div>
                    </div>
                    </div>
                    <?php 
              if($ftch_vechile->maintain == '2')
                        {
                          ?>
                  <div class="row">
                      <div class="col-lg-3">
                            <div class="form-group">
                            <label for="itemname">Duration[In Days]:</label>
                            <?php echo $ftch_maintain->duration; ?>

                            </div>
                        </div>
                        <!-- <div class="col-lg-3">
                            <div class="form-group">
                            <label for="itemname">Present Reading:</label>
                            <?php echo $ftch_maintain->days_interval; ?>

                            </div>
                        </div> -->
                         <!--   <div class="col-lg-3">
                            <div class="form-group">
                            <label for="itemname">OR:</label>
                            <?php echo $ftch_maintain->or; ?>

                            </div>
                        </div> -->
                         <!-- <div class="col-lg-3">
                            <div class="form-group">
                            <label for="itemname">QTY:</label>
                            <?php echo $ftch_maintain->qty; ?>

                            </div>
                        </div> -->
                        <div class="col-lg-3">
                            <div class="form-group">
                            <label for="itemname">Reading[In Km]:</label>
                            <?php echo $ftch_maintain->km_interval; ?>

                            </div>
                        </div>
                       <!--   <div class="col-lg-3">
                            <div class="form-group">
                            <label for="itemname">Present Reading Date:</label>
                            <?php echo $ftch_maintain->present_reading_date; ?>

                            </div>
                        </div> -->
                      </div>
                        <?php

                       }
                       ?> 
            </fieldset>
            <?php 
           $query = mysqli_query($con, "SELECT x.*,y.* FROM aset_stock_entry x,aset_item_creation y WHERE y.id = x.item_name AND x.id = '$id'")   ;
   $fetching = mysqli_fetch_object($query);
           
                           if($fetching->consumable == 'Asset' || $fetching->consumable == '' )
                           {
                            $but = mysqli_query($con,"SELECT x.*, y.value FROM  aset_feild_entry x, aset_stock_entry_other y  WHERE y.stock_entry_id = '$id'AND x.id = y.feild_name");
                            // $ftch_feild = mysqli_fetch_object($qut);
                            if(mysqli_num_rows($but) > 0)
                            {
                              ?>
    
             <fieldset>
                         <legend><h5><b>Fields:</b></h5></legend>
                        <?php
                      if(isset($_GET['id'])){
                                $id = $_GET['id'];
                                $sub_type = $ftch_dtl->sub_type;
                                // echo $sub_type;
                              
                               
                           
                            $vet = mysqli_query($con,"SELECT x.*, y.value FROM  aset_feild_entry x, aset_stock_entry_other y  WHERE y.stock_entry_id = '$id' AND y.feild_id='$sub_type' AND  x.id = y.feild_name"); 
        while($ftch_label = mysqli_fetch_object($vet))
        {
          
                ?>  
                
                      <div class="col-lg-3">
                      <div class="form-group">
                        <label for="itemname"><?php echo $ftch_label->feild_name; ?>:</label>
                        <?php echo $ftch_label->value; ?>

                     </div>
                  </div>
                 <?php
                          }
                      }
                    
                      ?>
                      </fieldset>
            <?php
    }
  }
}
    else{
      
              if(isset($_GET['id'])){
                                $id = $_GET['id'];
                                $sub_type = $ftch_dtl->sub_type;
                                // echo $sub_type;
                                   $query = mysqli_query($con, "SELECT x.*,y.* FROM aset_stock_entry x,aset_item_creation y WHERE y.id = x.item_name AND x.id = '$id'")   ;
                                $fetching = mysqli_fetch_object($query);
                          
                           if($fetching->consumable == 'Asset' or $fetching->consumable == '')
                           {
                            $qut = mysqli_query($con,"SELECT x.*, y.value FROM  aset_feild_entry x, aset_stock_entry_other y  WHERE y.stock_entry_id = '$id'AND x.id = y.feild_name");
                            // $ftch_feild = mysqli_fetch_object($qut);
                            if(mysqli_num_rows($qut) > 0)
                            {
    

                      ?>
                      <fieldset>
                         <legend><h5><b>Fields:</b></h5></legend>
                        <?php
                      if(isset($_GET['id'])){
                                $id = $_GET['id'];
                                $sub_type = $ftch_dtl->sub_type;
                                // echo $sub_type;
                              
                               
                           
                            $vet = mysqli_query($con,"SELECT x.*, y.value FROM  aset_feild_entry x, aset_stock_entry_other y  WHERE y.stock_entry_id = '$id' AND y.feild_id='$sub_type' AND  x.id = y.feild_name"); 
        while($ftch_label = mysqli_fetch_object($vet))
        {
          
                ?>  
                
                      <div class="col-lg-3">
                      <div class="form-group">
                        <label for="itemname"><?php echo $ftch_label->feild_name; ?>:</label>
                        <?php echo $ftch_label->value; ?>

                     </div>
                  </div>
                 <?php
                          }
                      }
                    
                      ?>
                      </fieldset>
                      <?php
                    }
                  }
                  }
                }
                    ?>
    
          </form>
          <div class="row">
                <!-- <div class="col-lg-6"></div> -->
                <?php 
                
                $curemp = $_SESSION['ERP_SESS_ID'];	
                $aprvl_stage_qry = mysqli_query($con,"SELECT * FROM `asset_approval_matrix` WHERE `aprv_form`='Stock Entry'");
                $aprvl_stage = mysqli_fetch_object($aprvl_stage_qry); 
                $stock_status_qry = mysqli_query($con,"SELECT * FROM `aset_stock_entry` WHERE `id`='$ftch_dtl->id'");
                $stock_status = mysqli_fetch_object($stock_status_qry); 
                if($curemp == $aprvl_stage->frstgemp && $stock_status->status == 3 ){
                  
                    ?>
                <div class="col-lg-12 text-right">
                  <button type="button" class="btn btn-success btn-xs" name="stgaprvl" id="stgaprvl<?php echo $ftch_dtl->id; ?>" >Approve</button>
                  <!-- <a href="vw_stock_report.php?stgaprvl=<?php if(isset($ftch_dtl)){echo $ftch_dtl->id;} ?>" class="btn btn-success btn-xs" name="stgaprvl" id="stgaprvl" onClick="return confirm('Are You Sure You Want To Approve?');">Approve</a> -->
                  <button type="button" class="btn btn-danger btn-xs" name="rjctaprvl" id="rjctaprvl<?php echo $ftch_dtl->id; ?>">Reject</button></div>
                  <?php }?>
                </div>
          <!-- Reject section kalyani -->
          <script type="text/javascript">
                      $(document).ready(function(){
                        $('#rjctaprvl<?php echo $ftch_dtl->id; ?>').on('click', function(event) {
                          if ($('#aprve<?php echo $ftch_dtl->id; ?>').is(":visible")) {
                            $('#aprve<?php echo $ftch_dtl->id; ?>').hide();
                          }
                          $('#reject<?php echo $ftch_dtl->id; ?>').toggle('show');
                          $('#rjctn').prop('required',true);
                        });
                        $('#stgaprvl<?php echo $ftch_dtl->id; ?>').on('click', function(event) {
                          if ($('#reject<?php echo $ftch_dtl->id; ?>').is(":visible")) {
                            $('#reject<?php echo $ftch_dtl->id; ?>').hide();
                          }
                          $('#aprve<?php echo $ftch_dtl->id; ?>').toggle('show');
                          $('#aprvn').prop('required',true);
                        });
                      });
                    </script>
                <div id="reject<?php echo $ftch_dtl->id; ?>" style="display: none;">
                <form method="post" class="forms-sample">
                  <div class="row">
                  <input type="hidden" name="itemid" id="itemid" value="<?php echo $ftch_dtl->id; ?>">
                  <input type="hidden" name="stg_id" id="stg_id" value="<?php echo $ftch_dtl->aprvl_stage; ?>">
                    <div class="col-lg-8">
                      <div class="form-group">
                        <label for="rjctn" style="color: #de140e;">Reject Reason</label>
                        <textarea class="form-control" name="rjctn" id="rjctn" rows="3" style="resize: none;"  placeholder="Mention briefly why you want to cancel it"></textarea>
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <input type="submit" name="rejection" id="rejection" value="Submit & Cancel" class="btn btn-danger mr-2" style="margin-top: 40px; font-weight: bolder;">
                    </div>
                  </div>
                </form>
              </div>
                <div id="aprve<?php echo $ftch_dtl->id; ?>" style="display: none;">
                <form method="post" class="forms-sample">
                  <div class="row">
                  <input type="hidden" name="itemid" id="itemid" value="<?php echo $ftch_dtl->id; ?>">
                  <input type="hidden" name="stg_id" id="stg_id" value="<?php echo $ftch_dtl->aprvl_stage; ?>">
                    <div class="col-lg-8">
                      <div class="form-group">
                        <label for="rjctn" style="color: #de140e;">Approve Reason</label>
                        <textarea class="form-control" name="aprvn" id="aprvn" rows="3" style="resize: none;"  placeholder="Mention briefly why you want to approve it"></textarea>
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <input type="submit" name="stgaprvl" id="stgaprvl" value="Submit" class="btn btn-success mr-2" style="margin-top: 40px; font-weight: bolder;">
                    </div>
                  </div>
                </form>
              </div>
              
                <!-- Reject section end kalyani -->
          </div>


      </div>

      
  
            <!-- /#page-wrapper -->
        <?php require_once('../../footer.php'); ?>
        </div>
        <!-- /#wrapper -->
<script>
  
  // $(document).ready(function(){
  //   $('#rejection').click(function(e){
  //     var itemid = $('#itemid').val();
  //     var rjctn = $('#rjctn').val();
  //     if (confirm("Are you sure you want to reject this stock?")) {
  //               $.ajax({
  //                   type: "POST",
  //                   url: "aset_stock_delete_ajx.php",
  //                   data: ({
  //                     itemid:itemid,
  //                     rjctn:rjctn
  //                   }),
  //                   // dataType:'JSON',
  //                   cache: false,
  //                   success: function(data) {
  //                       // $("#msg_show").html(data);
  //                       if (data == 'OK') {
  //                         // alert("Stock entry rejected successfully");
  //                         window.location = "stock_view.php";
  //                       }
                        
                        
  //                   }
  //               });
  //               // e.preventDefault();
  //           } else {
  //               return false;
  //           }
  //   });
  // });
</script>
       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>
        <script src="../../js/startmin.js"></script>
        
        </html>

        
