<?php
   require_once('../../auth.php');
   require_once('../../config.php');
   include_once('../../workflownotif.php');
   include_once('../../approvalmatrixfunction.php');
   $createdby = $_SESSION['ERP_SESS_ID'];
   ?>
<?php require_once '../../new_header.php' ?>
<?php
   $url = 'asset/asset_panel/asset_field_appr.php';
   $menuid = getMenuById($con,$url);
   if(isset($_GET['id'])){
     $id = $_GET['id']; 
     $mainId = $_GET['xid'];
     $vw = mysqli_query($con,"SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE  x.`sub_type_id`='$id' AND x.id='$mainId' AND x.`sub_type_id` = y.`id` ORDER BY id DESC");

     $ftch_dtl = mysqli_fetch_object($vw);
     $status = $ftch_dtl->status;
     $stage = $ftch_dtl->aprvl_stage;
     $fieldname = $ftch_dtl->feild_name;
   }
   ?>
<script>
   function demo1(val){
      //alert(val);
     var msg          = $('#aprvn'+val).val(); 
     var feild_id     = $('#feild_id').val();
     var fieldid     = $('#fieldid'+val).val();
     var menu_id      = $('#menu_id').val();
     var status       = $('#status').val();
     var stageno      = $('#stage').val();
     var aprvn        = $('#aprvn').val();
     var fieldname    = $('#fieldname').val();
     var action       = 'approve';
     if (msg == '') {
        $('#emessage').html(" Enter Message !");
        $('#errormessage').show().delay(6000).fadeOut();
        return false;
     } else {
        $.ajax({
           url: "asset_field_function.php",
           data: {val:val,msg:msg,aprvn:aprvn,feild_id:feild_id,fieldid:fieldid,menu_id:menu_id,action:action,status:status,stageno:stageno,fieldname:fieldname},
           type: 'POST',
           success: function(data) {
              //console.log(data);
                alert('Approved successfully!!');
                document.location.href='asset_field_appr.php';
           }
        });
     }
   }
   function demo(val){
       //alert(val);
     var msg          = $('#rjctn'+val).val(); 
     //alert(msg);
     var feild_id     = $('#feild_id').val();
     var fieldid     = $('#fieldid'+val).val();
     var menu_id      = $('#menu_id').val();
     var status       = $('#status').val();
     var stageno      = $('#stage').val();
     var fieldname    = $('#fieldname').val();
     var rjctn        = $('#rjctn').val();
     var actioncancel = 'cancel';
     if (msg == '') {
         $("#cancelemessage").html("Enter Message !");
         $('#cancelerrormessage').show().delay(6000).fadeOut();
         return true;
      } else {
         $.ajax({
            url: "asset_field_function.php",
            data: {val:val,msg:msg,rjctn:rjctn,feild_id:feild_id,fieldid:fieldid,menu_id:menu_id,actioncancel:actioncancel,status:status,stageno:stageno,fieldname:fieldname},
            type: 'POST',
            success: function(data) {
               //console.log(data);
                alert('Are You sure want to cancel!!');
                document.location.href='asset_field_appr.php';
            }
         });
      }
   }
   function demo2(val){
     var msg          = $('#holdn'+val).val();
     var feild_id     = $('#feild_id').val();
     var fieldid     = $('#fieldid'+val).val();
     var menu_id      = $('#menu_id').val();
     var status       = $('#status').val();
     var stageno      = $('#stage').val();
     var fieldname    = $('#fieldname').val();
     var holdn        = $('#holdn').val();
     var actionhold   = 'hold';
     if (msg == '') {
         $("#holdemessage").html("Enter Message !");
         $('#holderrormessage').show().delay(6000).fadeOut();
         return true;
      } else {
         $.ajax({
            url: "asset_field_function.php",
            data: {val:val,msg:msg,holdn:holdn,feild_id:feild_id,fieldid:fieldid,menu_id:menu_id,actionhold:actionhold,status:status,stageno:stageno,fieldname:fieldname},
            type: 'POST',
            success: function(data) {
               //console.log(data);
                alert('Are You sure want to hold!!');
                document.location.href='asset_field_appr.php';
            }
         });
      }
   }
   function demo3(val){
         var msg          = $('#rchkn'+val).val();
         var feild_id     = $('#feild_id').val();
         var fieldid     = $('#fieldid'+val).val();
         var menu_id      = $('#menu_id').val();
         var status       = $('#status').val();
         var stageno      = $('#stage').val();
         var fieldname    = $('#fieldname').val();
         var rchkn        = $('#rchkn').val();
         var actionrchk   = 'Recheck';
         if (msg == '') {
             $("#rchkemessage").html("Enter Message !");
             $('#rchkerrormessage').show().delay(6000).fadeOut();
             return true;
          } else {
             $.ajax({
                url: "asset_field_function.php",
                data: {val:val,msg:msg,rchkn:rchkn,feild_id:feild_id,fieldid:fieldid,menu_id:menu_id,actionrchk:actionrchk,status:status,stageno:stageno,fieldname:fieldname},
                type: 'POST',
                success: function(data) {
                   //console.log(data);
                    alert('Are You sure want to Recheck!!');
                    document.location.href='asset_field_appr.php';
                }
             });
          }
       }
</script>
<div id="page-wrapper">
   <section class="top-sec">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 class="alert-success p-3 fw-bolder text-center">Field View
               <span class="float-right list_icon mt-1">
                   <a href="asset_field_appr.php" ><i class="fa-duotone fa-square-left fa-xl"></i></a>
                </span>
            </h4>
         </div>
      </div>
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <form name="form" method="post" class="forms-sample">
               <div class="form-row mt-1">
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="itemname"> Sub Type:</label>
                        <?php echo $ftch_dtl->subtypenm; ?>                       
                     </div>
                  </div>
               </div>
               <input type="hidden" name="hidd_id" id="hidd_id" value="<?php echo $ftch_dtl->sub_type_id; ?>">
               <div class="col-lg-12">
                  <div id="field_entry"></div>
               </div>
               <div class="col-lg-12">
                  <div id="field_entry_vechile"></div>
               </div>
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <div class="panel panel-default">
                     <div class="panel-heading bg-dark">
                        <h5 class="fw-bolder m-0">Approver Action Message:</h5>
                     </div>

                     <div class="panel-body">

                        <?php
                           $rejct_vet = mysqli_query($con,"SELECT * FROM `aset_feild_entry` WHERE sub_type_id = '".$ftch_dtl->sub_type_id."' ORDER BY id DESC");

                           while($frejct = mysqli_fetch_object($rejct_vet)) {
                           ?>
                        <script type="text/javascript">
                           $(document).ready(function() {
                             $('#rjctaprvl<?php echo $frejct->id; ?>').on('click', function(event) {
                               if ($('#aprve<?php echo $frejct->id; ?>').is(":visible")) {
                                 $('#aprve<?php echo $frejct->id; ?>').hide();
                               }else if($('#hold<?php echo $frejct->id; ?>').is(":visible")) {
                                 $('#hold<?php echo $frejct->id; ?>').hide();
                               }else if($('#rchk<?php echo $frejct->id; ?>').is(":visible")) {
                                 $('#rchk<?php echo $frejct->id; ?>').hide();
                             }
                               $('#reject<?php echo $frejct->id; ?>').toggle('show');
                               $('#rjctn').prop('required', true);
                             });
                             $('#stgaprvl<?php echo $frejct->id; ?>').on('click', function(event) {
                               if ($('#reject<?php echo $frejct->id; ?>').is(":visible")) {
                                 $('#reject<?php echo $frejct->id; ?>').hide();
                               }else if($('#hold<?php echo $frejct->id; ?>').is(":visible")) {
                                 $('#hold<?php echo $frejct->id; ?>').hide();
                               }else if($('#rchk<?php echo $frejct->id; ?>').is(":visible")) {
                                 $('#rchk<?php echo $frejct->id; ?>').hide();
                             } 
                               $('#aprve<?php echo $frejct->id; ?>').toggle('show');
                               $('#aprvn').prop('required', true);
                             });
                             $('#holdaprvl<?php echo $frejct->id; ?>').on('click', function(event) {
                               if ($('#reject<?php echo $frejct->id; ?>').is(":visible")) {
                                 $('#reject<?php echo $frejct->id; ?>').hide();
                               }else if ($('#aprve<?php echo $frejct->id; ?>').is(":visible")) {
                                 $('#aprve<?php echo $frejct->id; ?>').hide();
                               }else if($('#rchk<?php echo $frejct->id; ?>').is(":visible")) {
                                 $('#rchk<?php echo $frejct->id; ?>').hide();
                             }
                               $('#hold<?php echo $frejct->id; ?>').toggle('show');
                               $('#holdn').prop('required', true);
                             });
                             $('#rchkaprvl<?php echo $frejct->id; ?>').on('click', function(event) {
                               if ($('#reject<?php echo $frejct->id; ?>').is(":visible")) {
                                 $('#reject<?php echo $frejct->id; ?>').hide();
                               }else if ($('#aprve<?php echo $frejct->id; ?>').is(":visible")) {
                                 $('#aprve<?php echo $frejct->id; ?>').hide();
                               }else if($('#hold<?php echo $frejct->id; ?>').is(":visible")) {
                                 $('#hold<?php echo $frejct->id; ?>').hide();
                               }
                               $('#rchk<?php echo $frejct->id; ?>').toggle('show');
                               $('#rchkn').prop('required', true);
                             });
                           });
                        </script>
                        <div id="reject<?php echo $frejct->id; ?>" style="display: none;">
                        <form method="post" class="forms-sample">
                            <div class="row">
                                <input type="hidden" name="fieldid" id="fieldid<?php echo $frejct->id; ?>" value="<?php echo $frejct->id; ?>">
                                <input type="hidden" name="stg_id" id="stg_id" value="<?php echo $frejct->aprvl_stage; ?>">
                                <input type="hidden" name="feild_id" id="feild_id" value="<?php echo $_GET['id']; ?>">
                                <input type="hidden" name="menu_id" id="menu_id" value="<?php echo $menuid; ?>">
                                <input type="hidden" name="status" id="status" value="<?php echo $status; ?>">
                                <input type="hidden" name="stage" id="stage" value="<?php echo $stage; ?>">
                                <input type="hidden" name="fieldname" id="fieldname" value="<?php echo  $fieldname; ?>">
                                <div class="col-lg-8">
                                    <div class="form-group">
                                        <label for="rjctn" style="color: #de140e;">Reject Reason</label>
                                        <textarea class="form-control" name="rjctn" id="rjctn<?php echo $frejct->id; ?>" rows="3" style="resize: none;" placeholder="Mention briefly why you want to cancel it"></textarea>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <input type="button" name="rejection" id="rejection<?php echo $frejct->id; ?>" value="Submit & Cancel" class="btn btn-danger mr-2" style="margin-top: 40px; font-weight: bolder;" onclick="demo(<?php echo $frejct->id; ?>);">
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="cancelerrormessage" align="center">
                                    <div class="" style="padding-top: 20px;text-align: left;"> 
                                        <strong style="color:red;font-size: 14px;" id="cancelemessage"></strong>
                                    </div>
                                </div>
                             </div>
                            </form>
                        </div>
                        
                    <div id="aprve<?php echo $frejct->id; ?>" style="display: none;">
                        <form method="post" class="forms-sample">
                            <div class="row">
                                <?php
                                    $qry = mysqli_query($con,"SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE x.`sub_type_id` = y.`id`");
                                    while ($fetch = mysqli_fetch_object($qry)) { 
                                        $latestStatus = mysqli_query($con, "SELECT * FROM aset_feild_entry WHERE sub_type_id = '$fetch->sub_type_id' ");
                                        while($fetchStatus = mysqli_fetch_object($latestStatus)) {
                                            $feild = $fetchStatus->id;

                                        }
                                    }
                                    ?>
                                <input type="hidden" name="fieldid" id="fieldid<?php echo $frejct->id; ?>" value="<?php echo $frejct->id; ?>">
                                <input type="hidden" name="stg_id" id="stg_id" value="<?php echo $frejct->aprvl_stage; ?>">
                                <input type="hidden" name="feild_id" id="feild_id" value="<?php echo $_GET['id']; ?>">
                                <input type="hidden" name="menu_id" id="menu_id" value="<?php echo $menuid; ?>">
                                <input type="hidden" name="status" id="status" value="<?php echo $status; ?>">
                                <input type="hidden" name="stage" id="stage" value="<?php echo $stage; ?>">
                                <input type="hidden" name="fieldname" id="fieldname" value="<?php echo  $fieldname; ?>">

                                    <div class="col-lg-8">
                                        <div class="form-group">
                                            <label for="aprvn" style="color: #de140e;">Approve Reason</label>
                                            <textarea class="form-control" name="aprvn" id="aprvn<?php echo $frejct->id; ?>" rows="3" style="resize: none;" placeholder="Mention briefly why you want to approve it"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <input type="button" name="approval" id="approval<?php echo $frejct->id; ?>" value="Submit" class="btn btn-success mr-2" style="margin-top: 40px; font-weight: bolder;" onclick="demo1(<?php echo $frejct->id; ?>);">
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="errormessage" style="display:none;" align="center">
                                        <div class="" style="padding-top: 20px;text-align: left;">
                                            <strong style="color:red;font-size: 14px;" id="emessage"></strong>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div> 
                        <div id="hold<?php echo $frejct->id; ?>" style="display: none;">
                            <form method="post" class="forms-sample">
                                <div class="row">
                                    
                                    <input type="hidden" name="fieldid" id="fieldid<?php echo $frejct->id; ?>" value="<?php echo $frejct->id; ?>">
                                    <input type="hidden" name="stg_id" id="stg_id" value="<?php echo $frejct->aprvl_stage; ?>">
                                    <input type="hidden" name="feild_id" id="feild_id" value="<?php echo $_GET['id']; ?>">
                                    <input type="hidden" name="menu_id" id="menu_id" value="<?php echo $menuid; ?>">
                                    <input type="hidden" name="status" id="status" value="<?php echo $status; ?>">
                                    <input type="hidden" name="stage" id="stage" value="<?php echo $stage; ?>">
                                    <input type="hidden" name="fieldname" id="fieldname" value="<?php echo  $fieldname; ?>">
                                        <div class="col-lg-8">
                                            <div class="form-group">
                                                <label for="hold" style="color: #de140e;">Hold Reason</label>
                                                <textarea class="form-control" name="holdn" id="holdn<?php echo $frejct->id; ?>" rows="3" style="resize: none;" placeholder="Mention briefly why you want to approve it"></textarea>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <input type="button" name="hold" id="hold<?php echo $frejct->id; ?>" value="Submit" class="btn btn-success mr-2" style="margin-top: 40px; font-weight: bolder;" onclick="demo2(<?php echo $frejct->id; ?>);">
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="holderrormessage" style="display:none;" align="center">
                                            <div class="" style="padding-top: 20px;text-align: left;">
                                                <strong style="color:red;font-size: 14px;" id="holdemessage"></strong>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div> 
                            <div id="rchk<?php echo $frejct->id; ?>" style="display: none;">
                                <form method="post" class="forms-sample">
                                    <div class="row">
                                        <input type="hidden" name="fieldid" id="fieldid<?php echo $frejct->id; ?>" value="<?php echo $frejct->id; ?>">
                                        <input type="hidden" name="stg_id" id="stg_id" value="<?php echo $frejct->aprvl_stage; ?>">
                                        <input type="hidden" name="feild_id" id="feild_id" value="<?php echo $_GET['id']; ?>">
                                        <input type="hidden" name="menu_id" id="menu_id" value="<?php echo $menuid; ?>">
                                        <input type="hidden" name="status" id="status" value="<?php echo $status; ?>">
                                        <input type="hidden" name="stage" id="stage" value="<?php echo $stage; ?>">
                                        <input type="hidden" name="fieldname" id="fieldname" value="<?php echo  $fieldname; ?>">
                                            <div class="col-lg-8">
                                                <div class="form-group">
                                                    <label for="hold" style="color: #de140e;">Recheck Reason</label>
                                                    <textarea class="form-control" name="rchkn" id="rchkn<?php echo $frejct->id; ?>" rows="3" style="resize: none;" placeholder="Mention briefly why you want to approve it"></textarea>
                                                </div>
                                            </div>
                                            <div class="col-lg-4">
                                                <input type="button" name="recheck" id="recheck<?php echo $frejct->id; ?>" value="Submit" class="btn btn-success mr-2" style="margin-top: 40px; font-weight: bolder;" onclick="demo3(<?php echo $frejct->id; ?>);">
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="rchkerrormessage" style="display:none;" align="center">
                                                <div class="" style="padding-top: 20px;text-align: left;">
                                                    <strong style="color:red;font-size: 14px;" id="rchkemessage"></strong>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div> 
                            <?php }?>
                        <div class="panel-group" id="accordion">
                           <div class="panel panel-default">
                              <div class="panel-heading">
                                 <h4 class="panel-title">
                                    <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne" class="text-decoration-none"> <i class="fa-duotone fa-rectangle-list fa-beat"></i> Status Details :</a>
                                 </h4>
                              </div>

                              <div id="collapseOne" class="panel-collapse collapse in">
                                 <div class="panel-body">
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                       <div class="table-responsive">
                                          <table class="table table-striped table-bordered table-hover">
                                             <thead>
                                                <tr>
                                                   <th>sl no.</th>
                                                   <th>Field Name</th>
                                                   <th>Created On</th>
                                                   <th>Status</th>
                                                   <th>Remark</th>
                                                   <th>Action</th>
                                                </tr>
                                             </thead>
                                             <tbody>
                                                <?php
                                                   $vet = mysqli_query($con,"SELECT a.*,b.message 
                                                          FROM aset_feild_entry as a
                                                          LEFT JOIN aset_feild_msg_dtls as b on a.id = b.feild_id
                                                          WHERE a.sub_type_id = '".$_GET['id']."' AND a.id = '".$mainId."' GROUP BY a.id DESC LIMIT 1 ");
                                                   $sl=1;
                                                   while($ftch = mysqli_fetch_object($vet)) {
                                                   ?>
                                                <tr>
                                                   <td><?php echo $sl++; ?></td>
                                                   <td>
                                                      <?php echo $ftch->feild_name; ?>
                                                   </td>
                                                   <td><?php echo $create = date('d-m-Y H:i:s A', strtotime($ftch->created_on)); ?></td>
                                                   <td>
                                                      <?php
                                                         $empid = $ftch->created_by; 

                                                         $url = "asset/asset_panel/asset_field_appr.php";
                                                         $menuid = getMenuById($con, $url);
                                                         $deptid = getdeptid($con, $empid);
                                                         $stage_no = $ftch->aprvl_stage;
                                                         $stat = $ftch->status; 
                                                         $refid     = $ftch->id;

                                                        if ($stat == 0 || $stat == 2 ) {
                                                             $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '','', $deptid, '', $empid);
                                                        }else {
                                                            $data = statuswithother($con, 'aset_feild_msg_dtls', 'feild_id', $refid, $stat, 'approved_by');
                                                        }
                                                                  //for stage color...  

                                                            $stg_cl = '';
                                                            switch ($stat) {
                                                                case '0':
                                                                    $stg_cl .= 'color:#cf8e09';
                                                                    break;
                                                                case '6':
                                                                    $stg_cl .= 'color:#ed063ed6';
                                                                    break;
                                                                case '3':
                                                                    $stg_cl .= 'color:#a74402';
                                                                    break;
                                                                case '1':
                                                                    $stg_cl .= 'color:#419f0f';
                                                                    break;
                                                                default:
                                                                    $stg_cl .= 'color:#696cff';
                                                                    break;
                                                            }
                                                            ?>
                                                      <span style="<?php echo $stg_cl; ?>"><b><?php echo $data; ?></b></span>
                                                   </td>
                                                   <td>
                                                      <?php echo $ftch->reason;?>
                                                   </td>
                                                   <td class="text-center viewp">
                                                         <?php
                                                         $sessionid = $_SESSION['ERP_SESS_ID'];
                                                          $created_by = $ftch->created_by;
                                                          $url = 'asset/asset_panel/asset_field_appr.php';
                                                          $menuid = getMenuById($con,$url);
                                                          $deptid = getdeptid($con,$created_by);
                                                          $stage = $ftch->aprvl_stage;
                                                          $status = $ftch->status;
                                                          $action_button_show = checkbutton($con,$menuid,$stage,$status,'','',$deptid,'','','','','','',$created_by);
                                                          $empdtls = explode(',',$action_button_show);
                                                          if($status != '4' && $status != '3' && in_array($sessionid, $empdtls)){
                                                          ?> 
                                                      <button type="button" class="btn btn-success btn-xs" name="stgaprvl" id="stgaprvl<?php echo $ftch->id; ?>">Approve</button>
                                                      <button type="button" class="btn btn-danger btn-xs" name="rjctaprvl" id="rjctaprvl<?php echo $ftch->id; ?>">Reject</button>
                                                      <button type="button" class="btn btn-primary btn-xs" name="holdaprvl" id="holdaprvl<?php echo $ftch->id; ?>">Hold</button>
                                                      <button type="button" class="btn btn-info btn-xs" name="rchkaprvl" id="rchkaprvl<?php echo $ftch->id; ?>">Recheck</button>
                                                      <!-- <button type="button" class='btn btn-warning btn-xs' data-toggle="modal" onclick="openModal('<?php echo $ftch->id; ?>')" data-target="#myModal">
                                                         <b>View</b></button> -->


                                                <?php  
                                                   } elseif($status == '4'  && in_array($sessionid, $empdtls)){?>
                                                      <button type="button" class="btn btn-success btn-xs" name="stgaprvl" id="stgaprvl<?php echo $ftch->id; ?>">Approve</button>
                                                      <button type="button" class="btn btn-danger btn-xs" name="rjctaprvl" id="rjctaprvl<?php echo $ftch->id; ?>">Reject</button>
                                                      <button type="button" class="btn btn-info btn-xs" name="rchkaprvl" id="rchkaprvl<?php echo $ftch->id; ?>">Recheck</button>
                                                <?php 
                                                   }else {?>
                                                <button type="button" class='btn btn-warning btn-xs' data-toggle="modal" onclick="openModal('<?php echo $ftch->id; ?>')" data-target="#myModal">
                                                <b>View</b></button>
                                                <?php 
                                                   }
                                                   }
                                                   ?>
                                                   </td>
                                                </tr>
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
            </div>
        </form>
    </div>
</div>
</section>
</div>
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
   <div class="modal-backdrop fade in"></div>
   <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
         <div class="modal-header">
            <button type="button" id="closebtn" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title" id="myModalLabel">Approver action message:</h4>
         </div>
         <div class="modal-body" id="record_details">
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
         </div>
      </div>
      <!--// modal-content -->
   </div>
</div>
<?php require_once('../../new_footer.php'); ?>
<script>
   $(function () {
      $('[data-toggle="tooltip"]').tooltip()
   });
</script>
<script type="text/javascript">
   $(document).ready(function(){
      $("#approvalAction").hide();
     ezoom.onInit($('#imgDiv img'), {
        hideControlBtn: false,
        onClose: function (result) {
           console.log(result);
        },
        onRotate: function (result) {
           console.log(result);
        },
     });
   });
</script>
<script type="text/javascript">
   $(document).ready(function() {
     var subtype = $("#hidd_id").val();
     if (subtype != '') {
       $.ajax({
         url: "feil_entry1.php",
         data: {s_id: subtype},
         type: 'POST',
         success: function(data) {
           var sd = $.trim(data);
           $("#field_entry").html(sd);
         }
       });
   
       $.ajax({
         url: "add_field.php",
         data: {s_t: subtype},
         type: 'POST',
         success: function(data) {
           var sd = $.trim(data);
           $("#field_add").html(sd);
         }
       });
       if (subtype == '6') {
         $.ajax({
           url: "field_entry2.php",
           data: {s_ty: subtype},
           type: 'POST',
           success: function(data) {
             var sd = $.trim(data);
             $("#field_entry_vechile").html(sd);
           }
         });
       } else {
         $("#field_entry_vechile").html('');
       }
       $("#tsksbmt").css("visibility", "visible");
     }
   });
</script>
<script>
   function openModal(id) {
     var parameter = 'stage_modal';
     $.ajax({
        url: "ajax.php",
        data: {
           id: id,
           parameter: parameter
        },
        type: 'POST',
        success: function(data) {
           //console.log(data);
           $('#myModal').modal('show');
           $('#record_details').html(data);
        }
     });
   }
</script>