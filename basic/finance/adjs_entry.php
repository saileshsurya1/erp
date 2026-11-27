<?php 
   require_once('../auth.php');
   require_once('../config.php');
   include('../workflownotif.php');
   ?>
<?php
   $edt = date('d-m-Y');
   $empid = $_SESSION['ERP_SESS_ID'];
   $sq = mysqli_query($con,"select * from mstr_emp where id='$empid'") or die(mysqli_error($con));
   while($rrs=mysqli_fetch_array($sq))
   {
      $cnnn = $rrs['fullname'];
   }
   
   if(isset($_POST['submit'])){
      //echo"<pre>";print_r($_POST);echo"</pre>";exit();
      $refno = 0;
      $sqr = mysqli_query($con,"select * from adjustment_entry order by id desc") or die(mysqli_error($con));
      while($rrsr=mysqli_fetch_object($sqr)){
         $refno = $rrsr->refno;
      }
      $reff = $refno + 1;
      $created_on = date('Y-m-d H:i:s');                          
      $random = rand(100000,999999);   
      $enteredby = $_POST['enteredby'];
      $ddt = date('Y-m-d',strtotime($_POST['ddt']));
      $empcode = $_POST['empcode'];
      $dtt = date('Y-m-d',strtotime($_POST['dtt']));
      $org = $_POST['org'];
      $descp = $_POST['descp'];  
      $query = mysqli_query($con,"INSERT INTO `adjustment_entry`(org_id,refno,enterby,entry_date,currdate,manualdate,empcode,uniqid,descp) VALUES ('$org','$reff', '$enteredby','$dtt', '$created_on','$ddt', '$empcode', '$random', '$descp')") or die(mysqli_error($con));  
      $lid = mysqli_insert_id($con);   
      $ityp = count($_POST['ityp']);   
      for ($i=0; $i<$ityp ; $i++) {
         if(isset($_POST['dbcd'][$i])){$dc_typ = $_POST['dbcd'][$i];}else{$dc_typ = "";}
         if(isset($_POST['ityp'][$i])){$inv_typ = $_POST['ityp'][$i];}else{$inv_typ = "";}
         if(isset($_POST['nm'][$i])){$nm = $_POST['nm'][$i];}else{$nm = "";}
         if(isset($_POST['dbet'][$i])){$dbt = $_POST['dbet'][$i];}else{$dbt = 0;}
         if(isset($_POST['crdt'][$i])){$crdt = $_POST['crdt'][$i];}else{$crdt = 0;}

         //==start by puja -02-06-23====
         if(isset($_POST['trans_for'][$i])){$trans_for = $_POST['trans_for'][$i];}else{$trans_for = "";}
         if(isset($_POST['prj'][$i])){$prj = $_POST['prj'][$i];}else{$prj = "";}
         if(isset($_POST['subprj'][$i])){$subprj = $_POST['subprj'][$i];}else{$subprj = "";}
         if(isset($_POST['unit'][$i])){$unit = $_POST['unit'][$i];}else{$unit = "";}
         //$queryq = "INSERT INTO `adjustment_entry_details` (adj_id,uniqid, dc_typ, inv_typ, nm, dbt, crdt, dt, created_by) VALUES ($lid,'$random','$dc_typ','$inv_typ','$nm','$dbt','$crdt','$created_on','$empid')";
         $queryq = "INSERT INTO `adjustment_entry_details` (adj_id,uniqid, dc_typ, inv_typ, nm, trans_for, prj, subprj, unit, dbt, crdt, dt, created_by) VALUES ($lid,'$random','$dc_typ','$inv_typ','$nm', '$trans_for', '$prj', '$subprj', '$unit', '$dbt', '$crdt', '$created_on', '$empid')";
         //==end by puja -02-06-23====

         $sql = mysqli_query($con , $queryq) or die(mysqli_error($con));
      }
   
      if($sql){
         if(isset($_FILES['attchfile']['name'])){
            $errors= array();
            $file_name = $_FILES['attchfile']['name'];
            $file_size =$_FILES['attchfile']['size'];
            $file_tmp =$_FILES['attchfile']['tmp_name'];
            $file_ext=strtolower(end(explode('.',$_FILES['attchfile']['name'])));
            $extensions= array("jpeg","png","jpg","pdf","doc","docx","xlsx","csv");  //Sreedhar changed this one
            if(in_array($file_ext,$extensions)=== false){
               $errors[]="extension not allowed, please choose a JPEG or pdf file.";
            }
            if($file_size > 52428880){   //modified by sreedhar
               $errors[]='File size must be excately 2 MB';
            }      
            if(empty($errors)==true){
               if(!file_exists("adjustment_voucher_upload/".$lid)){
                  mkdir("adjustment_voucher_upload/".$lid);
               }
               $pth = "adjustment_voucher_upload/".$lid."/".$file_name; 
               move_uploaded_file($file_tmp,$pth);
               $squpdt = mysqli_query($con,"update adjustment_entry set doc_path='$pth' where id='$lid'") or die(mysqli_error($con));
               // if($squpdt){
               //    echo"<script>alert('Adjustment Entry Submitted Successfully.');window.location.replace('adjs_list.php');</script>";
               //    exit();
               // }           
            }
            // else{
            //    echo"<script>alert('Adjustment Entry Submitted Successfully but unable to upload the attached document.');window.location.replace('adjs_list.php');</script>";
            //    exit();
            // }
         }
   
         //=========Work Flow Notification============
            $created_on= date('Y-m-d H:i:s');
            $page_url="finance/vw_adjmnt.php?id=$lid";
            $type_name="Adjustment Entry"; 
            $msg=$type_name." is Pending for Initial Approval";
            $apprv_id="18";
            saveNotice($con,$lid,$type_name,'',$page_url,'',$msg,$apprv_id,$empid,$created_on);       
         //=========Work Flow Notification============
         
         echo"<script>alert('Adjustment Entry Submitted Successfully.');window.location.replace('adjs_list.php');</script>";
         exit();
   
      }else{
         echo"<script>alert('! Failed to Submit the Adjustment Entry');</script>";
      }
   
   } ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Adjustment Entry : Suryam Group</title>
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
      <script src="../js/jquery.min.js"></script>
      <script src="../js/bootstrap.min.js"></script>
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>       
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
      <link rel="shortcut icon" href="images/favicon.png" />
    <!--   <style>
         label{ text-align: center; }
         .glyphicon{ line-height: 0 !important; }
      </style> -->
      <!-- Calendar -->
      <script type="text/javascript" src="../calendar/datepicker.js"></script>
      <link rel="stylesheet" type="text/css" href="../calendar/datepicker.css"/>
      <!-- //Calendar -->           
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->

      <!-- select2 -->
      <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
      <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
      <!-- select2 -->
      
      <script>
         $(document).ready(function() { 
           startclock ();
         });         
      </script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
      <script>
         if(window.history.replaceState ){
            window.history.replaceState( null, null, window.location.href );
         }
         function getDtls(){  
           $('#getdtll').load('adjdtl_entry.php').fadeIn('fast'); 
         }
         $(function () {
                $('#dtt').datetimepicker({format:'YYYY-MM-DD'});
            });
      </script>
   </head>
   <body onload="getDtls()">
      <div id="wrapper">
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
            <?php require_once('../header.php'); // include Header Portion ?>
            <?php require_once('../menu.php'); // include Menu Portion ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                  <div class="alert">
                     <div class="col-lg-6 col-md-6 col-sm-6 col-xs-7">
                        <h4 class="fw-bolder">Adjustment Entry</h4>
                     </div>
                     <div class="col-lg-6 col-md-6 col-sm-6 col-xs-5">
                        <div class="text-right">
                           <a class="btn btn-success" href="adjs_list.php">Adjustment List</a>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="clearfix"></div>
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <div class="well">
                        <?php if(isset($msg)) { echo "<b style=color:#2e5f77;>".$msg."</b>";echo "<br>"; } ?>
                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" id="adjentform">
                           
                              <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="org">Organization</label>                           
                                    <select name="org" id="org" class="form-control">
                                       <option value="">---Select Org---</option>
                                       <?php 
                                          $sqs = mysqli_query($con,"select * from prj_organisation where status='1'") or die(mysqli_error($con));
                                          while($rsm = mysqli_fetch_array($sqs))
                                          {
                                             $idds = $rsm['id'];
                                             $organisation = $rsm['organisation'];
                                             ?>
                                       <option value="<?php echo $idds; ?>"><?php echo $organisation; ?></option>
                                       <?php
                                          }
                                          ?>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="enteredby">Entered By</label>
                                    <input type="text" name="enteredby" id="enteredby" class="form-control" readonly value="<?php echo $cnnn; ?>">
                                 </div>
                              </div>
                              <div class="col-lg-2" style="display: none !important;">
                                 <div class="form-group">
                                    <label for="ddt">Date</label>
                                    <input type="hidden" name="ddt" id="ddt" class="form-control" value="<?php echo $edt; ?>" readonly>
                                 </div>
                              </div>
                              <div class="col-lg-2" style="display: none !important;">
                                 <div class="form-group">
                                    <label for="empcode">Emp Code</label>
                                    <input type="hidden" name="empcode" id="empcode" class="form-control" value="<?php echo $empid; ?>" readonly>
                                 </div>
                              </div>
                              <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="dtt">Date</label>
                                    <input type="text" name="dtt" id="dtt" class="form-control">
                                 </div>
                              </div>
                              <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" style="text-align:left;">
                                 <div class="form-group">
                                    <label for="attchfile">Upload Doc</label>
                                    <input type="file" name="attchfile" id="attchfile" class="btn btn-warning">
                                 </div>
                              </div>
                         
                           <div class="clearfix"></div>
                           
                             <div id="getdtll"></div>
                        
                           <div class="col-lg-12 col-md-12 col-sm-12">
                              <div class="form-group">
                                 <label for="enteredby">Description</label>
                                 <textarea name="descp" id="descp" class="form-control" required ></textarea>
                              </div>
                           </div>
                           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                              <div class="col-lg-10 col-md-10 col-sm-10 col-xs-10" align="center">
                                 <strong id="errormsg" style="color:red;font-size: 12px;display:none;"></strong>
                              </div>
                              <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                 <input type="submit" name="submit" id="submit" value="SUBMIT" onclick="" class="btn btn-primary mr-2" style="float:right;font-weight:600">
                                 <input type="hidden" id="isvalidadj" value="1">
                              </div>
                           </div>
                            <div class="clearfix"></div>
                        </form>
                     </div>
                  </div>
                  <p style="padding-top:20px;">&nbsp;</p>
               </div>
            </section>
         </div>
         <?php require_once('../footer.php'); ?>
      </div>
       <!-- Metis Menu Plugin JavaScript -->
    <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>  
      <script>
         $(document).ready(function(){
            $("#submit").click(function(){               
               var org = $("#org").val();
               console.log(org);
               var dtt = $("#dtt").val();
               var dbet_tot = $("#dbet_tot").val();
               var crdt_total = $("#crdt_total").val();
               var descp = $("#descp").val();
               
               //=====03-06-23== coded start by puja=== 
               var prticular = document.getElementsByName("ityp[]");
               var trans_for = document.getElementsByName("trans_for[]");
               var prj = document.getElementsByName("prj[]");
               var subprj = document.getElementsByName("subprj[]");
               var unit = document.getElementsByName("unit[]");
               //=====03-06-23== coded end by puja===  

               if( org ==''){
                  $("#errormsg").text("! Organisation Required.");
                  $("#errormsg").show();
                  $("#org").focus();
                  return false;
               }
               if( dtt ==''){
                  $("#errormsg").text("! Date Required.");
                  $("#errormsg").show();
                  $("#dtt").focus();
                  return false;
               }

               if(dbet_tot == "" || dbet_tot == 0 || dbet_tot==null || crdt_total == "" || crdt_total == 0 || crdt_total==null){
                  $("#errormsg").text("! Debit & Credit Transaction is Mandatory.");
                  $("#errormsg").show();
                  return false;
               }
               
               if(dbet_tot != crdt_total){
                  $("#errormsg").text("! Total Debit & Total Credit Amount Should be Same.");
                  $("#errormsg").show();
                  return false;
               }
               //=====03-06-23== coded start by puja=== 
               for (let i = 0; i < prticular.length; i++) {
                  
                  if (prticular[i].value == 12 && trans_for[i].value=='') {
                     $(trans_for[i]).focus();
                     $("#errormsg").text("! Transaction Required.");
                     $("#errormsg").show();
                     return false;
                  }
                  if (prticular[i].value == 12 && trans_for[i].value==2 && prj[i].value=='') {
                     $(prj[i]).focus();
                     $("#errormsg").text("! Project Required.");
                     $("#errormsg").show();
                     return false;
                  }
                  if (prticular[i].value == 12 && trans_for[i].value==2 && subprj[i].value=='') {
                     $(subprj[i]).focus();
                     $("#errormsg").text("! Sub Project Required.");
                     $("#errormsg").show();
                     return false;
                  }
                  if (prticular[i].value == 12 && trans_for[i].value==2 && unit[i].value=='') {
                     $(unit[i]).focus();
                     $("#errormsg").text("! UNIT Name Required.");
                     $("#errormsg").show();
                     return false;
                  }
               }
               
               //=====03-06-23== coded end by puja===
               if(descp==''){
                  $("#errormsg").text("! Description Required.");
                  $("#errormsg").show();
                  $("#descp").focus();
                  return false;
               }
               if(dbet_tot>0 && crdt_total>0 && dbet_tot==crdt_total){
                  var frmdata = $('#adjentform').serialize();
                  $("#isvalidadj").val('1');
                  $.ajax({
                     async: false,
                     url: "util.php",
                     type: "POST",
                     data: frmdata+'&action=chk_adjentry',
                     success: function(res){
                        res=res.trim();
                        //console.log(res);
                        if(res==2){
                           $("#isvalidadj").val('0');
                        }
                        return false;                     
                     }
                  });
                  if($("#isvalidadj").val()=='0'){
                     $("#errormsg").text("! Invalid Debit/Credit Transactions.");
                     $("#errormsg").show();
                     return false;
                  }else{
                     $("#errormsg").hide();
                     return true;
                  }
               }
            
            });      
         }); 
      </script>
   </body>
</html>