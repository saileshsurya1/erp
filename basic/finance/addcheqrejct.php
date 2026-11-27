<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php include_once('../workflownotif.php');  // Workflow Notification ?>

<?php 
if(isset($_POST['addsbmt'])) // Add query
{
  $createdby =$_SESSION['ERP_SESS_ID'];
  $orgnm =mysqli_real_escape_string($con , $_POST['orgnm']);      
  $issudate =mysqli_real_escape_string($con , $_POST['issudate']);
  $bankname =mysqli_real_escape_string($con , $_POST['bankname']);
  $leaf_no =mysqli_real_escape_string($con , $_POST['leaf_no']);
  $bank_acno =mysqli_real_escape_string($con , $_POST['bank_acno']);
  $chqkno_1st =mysqli_real_escape_string($con , $_POST['chqkno_1st']);
  $chqbk_no =mysqli_real_escape_string($con , $_POST['chqbk_no']);
  $lstchqno =mysqli_real_escape_string($con , $_POST['lstchqno']);
  $chq_no =mysqli_real_escape_string($con , $_POST['chq_no']);
  $rson_rejct =mysqli_real_escape_string($con , $_POST['rson_rejct']);
  $created_on = date("Y-m-d");

  $insertdt=mysqli_query($con,"INSERT INTO `chq_rejectdtls`(`orgnm`, `issudate`, `bankname`, `leaf_no`, `bank_acno`, `chqkno_1st`, `chqbk_no`, `lstchqno`, `chq_no`, `rson_rejct`, `createdby`, `status`, `create_on`) VALUES ('$orgnm', '$issudate', '$bankname', '$leaf_no', '$bank_acno', '$chqkno_1st', '$chqbk_no', '$lstchqno', '$chq_no', '$rson_rejct', '$createdby', '1', '$created_on')");
  if ($insertdt) 
  {
    
    $msg = "<p style='color:#1578a5;'><strong>Successfully Added </strong></p>";
    $rejchqbk_id = mysqli_insert_id($con);
    $getbnknmdtls = mysqli_query($con, "SELECT x.*, y.bankname FROM `fin_bank`x, `fin_bankname` y WHERE x.`orgname`='$orgnm' AND x.`nickname`=y.`id` AND x.`status`='1' AND x.`nickname`='$bankname' GROUP BY x.nickname ORDER BY x.nickname ASC");
    $rowbnknm = mysqli_fetch_object($getbnknmdtls);

    $getaccnumb = mysqli_query($con,"SELECT id, `accnum` FROM `fin_bank` WHERE `orgname`='$orgnm' AND `nickname`='$bankname' AND `id`='$bank_acno'");
    $rowaccno = mysqli_fetch_object($getaccnumb);

    $getchqno = mysqli_query($con,"SELECT `id`,`no_ofchq` FROM `chq_bkno_list` WHERE `id`='$chq_no'");
    $rowgetchqno = mysqli_fetch_object($getchqno);

    $notmsg = "Cheque number ".$rowgetchqno->no_ofchq. " of ". $rowbnknm->bankname. " A/C No. ". $rowaccno->accnum ." reject request is pending for approval";
    sendWfnotification($con,$notmsg,$rejchqbk_id,"Reject Cheque Book","","","43","finance/cheqrejctlist.php",$createdby);
  }else 
  {
    $msg = "<p style='color:#1578a5;'><strong>Unable To Add Details</strong></p>";
  }
  
}
?>
 <?php
if(isset($_POST['updatesbmt'])) // update query
{
  
  $id =mysqli_real_escape_string($con , $_POST['hidnchqrjctid']);
  $createdby =$_SESSION['ERP_SESS_ID']; 
  $orgnm =mysqli_real_escape_string($con , $_POST['orgnm']);      
  $issudate =mysqli_real_escape_string($con , $_POST['issudate']);
  $bankname =mysqli_real_escape_string($con , $_POST['bankname']);
  $leaf_no =mysqli_real_escape_string($con , $_POST['leaf_no']);
  $bank_acno =mysqli_real_escape_string($con , $_POST['bank_acno']);
  $chqkno_1st =mysqli_real_escape_string($con , $_POST['chqkno_1st']);
  $chqbk_no =mysqli_real_escape_string($con , $_POST['chqbk_no']);
  $lstchqno =mysqli_real_escape_string($con , $_POST['lstchqno']);
  $chq_no =mysqli_real_escape_string($con , $_POST['chq_no']);
  $rson_rejct =mysqli_real_escape_string($con , $_POST['rson_rejct']);
  $created_on = date("Y-m-d");

  $upquery=mysqli_query($con,"UPDATE `chq_rejectdtls` SET `orgnm`='$orgnm', `issudate`='$issudate', `bankname`='$bankname', `leaf_no`='$leaf_no', `bank_acno`='$bank_acno', `chqkno_1st`='$chqkno_1st', `chqbk_no`='$chqbk_no', `lstchqno`='$lstchqno', `chq_no`='$chq_no', `rson_rejct`='$rson_rejct', `createdby`='$createdby', `status`='1',`create_on`='$created_on' WHERE `id`='$id' ");
  if($upquery){
      $msg = "<p style='color:#1578a5;'><strong>Successfully Update </strong></p>";
    }else {
      $msg = "<p style='color:#1578a5;'><strong>Unable To Update Details</strong></p>";
    }
  }

if(isset($_GET['id']))
{
  $id = $_GET['id'];
  $getdtls = mysqli_query($con, "SELECT * FROM `chq_rejectdtls` WHERE id='$id' ");
  $row = mysqli_fetch_object($getdtls);
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php if(isset($_GET['id'])) { echo "Update Reject Cheque :"; } else { echo "Add Reject Cheque :" ;} ?> : Suryam Group</title>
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
    <!-- jQuery -->
    <script src="../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="../js/bootstrap.min.js"></script>
    <link rel="shortcut icon" href="images/favicon.png" />
    <!-- Calendar -->
    <script type="text/javascript" src="../calendar/datepicker.js"></script>
    <link rel="stylesheet" type="text/css" href="../calendar/datepicker.css"/>
    <!-- //Calendar -->

    <!--Choosen typing select style-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css"> 
    <!-- Used For Auto Typing Search -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css"/>
    <!-- // Used For Auto Typing Search-->
    <!--Clock-->
    <script src="../js/clock.js" type="text/javascript"></script>
    <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
   
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
    <!--//Clock-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css"/>
    <script>
    $(document).ready(function() { 
      startclock ();
    })
    </script>
    <script>
      $(function(){
        $('#issudt').datetimepicker({
          format:'YYYY-MM-DD',
        });
      });
    </script>
    <script type="text/javascript">
      $(document).ready(function(){
        
      $("#addsbmt, #updatesbmt").click(function(){
          
        var orgnm = $("#orgnm").val();
        var bankname = $("#bankname").val();
        var bank_acno = $("#bank_acno").val();
        var chqbk_no = $("#chqbk_no").val();
        var chq_no = $("#chq_no").val();
        var issudate = $("#issudate").val();
        var leaf_no = $("#leaf_no").val();
        var chqkno_1st = $("#chqkno_1st").val();
        var lstchqno = $("#lstchqno").val();
        var rson_rejct = $("#rson_rejct").val();
       
        if( orgnm ==''){
          $('#orgnm').css("border","2px solid #ec1313");
          alert("Organisation cannot be empty");
          $('#orgnm').focus();
          return false;
        }
        else if( bankname ==''){
          $('#bankname').css("border","2px solid #ec1313");
          alert("Bank Name cannot be empty");
          $('#bankname').focus();
          return false;
        }
        else if( bank_acno ==''){
          $('#bank_acno').css("border","2px solid #ec1313");
          alert("Bank A/C Number cannot be empty");
          $('#bank_acno').focus();
          return false;
        }
        else if( chqbk_no ==''){
          $('#chqbk_no').css("border","2px solid #ec1313");
          alert("Cheque Book Number cannot be empty");
          $('#chqbk_no').focus();
          return false;
        }
        else if( chq_no ==''){
          $('#chq_no').css("border","2px solid #ec1313");
          alert("Cheque Number cannot be empty");
          $('#chq_no').focus();
          return false;
        }
        else if( issudate ==''){
          $('#issudate').css("border","2px solid #ec1313");
          alert("Date Of Issue cannot be empty");
          $('#issudate').focus();
          return false;
        }
        
        else if( leaf_no ==''){
          $('#leaf_no').css("border","2px solid #ec1313");
          alert("Number Of Leafs cannot be empty");
          $('#leaf_no').focus();
          return false;
        }
        else if( chqkno_1st ==''){
          $('#chqkno_1st').css("border","2px solid #ec1313");
          alert("1st Cheque Number  cannot be empty");
          $('#chqkno_1st').focus();
          return false;
        }
        
        else if( lstchqno ==''){
          $('#lstchqno').css("border","2px solid #ec1313");
          alert("Last Cheque Number cannot be empty");
          $('#lstchqno').focus();
          return false;
        }
        
        else if( rson_rejct ==''){
          $('#rson_rejct').css("border","2px solid #ec1313");
          alert("Reason For Reject cannot be empty");
          $('#rson_rejct').focus();
          return false;
        }
        else {
          return true;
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
             <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Reject Cheque :"; } else { echo "Add Reject Cheque :";  } ?></h4>
             <?php if(isset($_GET['id'])) { ?>
               <span style="font-size:10px; color: #c23611;">** Kindly don't refresh the page while Updating Reject Cheque.</span><br>
             <?php }else { ?>
              <span style="font-size:10px; color: #c23611;">** Kindly don't refresh the page while Entering Reject Cheque.</span><br>
             <?php } ?>
             <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
          </div>
          <!-- .col-lg-12 -->
        </div>
        <div class="row">
          <span style="float:right;">
            <?php if(isset($msg)) { ?>
              <a href="cheqrejctlist.php" class="btn btn-warning" style="font-weight: bold;">Back</a>
            <?php }else { ?>
             <a onClick='javascript:history.go(-1)' class="btn btn-warning" style="font-weight: bold;">Back</a>
             <?php } ?>
          </span>
          
          <form name="form" method="POST" class="forms-sample" enctype="multipart/form-data">
            <fieldset>
            <legend><h5><b>Details:</b></h5></legend>
              <input type="hidden" name="hidnchqrjctid" id="hidnchqrjctid" value="<?php if(isset($_GET['id'])) { echo $row->id; } ?>">
              
            <div class="col-lg-12">
              <div class="col-lg-5">
                <div class="form-group">
                  <label for="Organization">Organization:</label>
                    <select name="orgnm" id="orgnm" class="form-control" onchange="load_bankdtls();">
                      <option value="">---Select Org---</option>
                      <?php 
                      $sorg = mysqli_query($con,"SELECT * FROM prj_organisation WHERE status='1'") or die(mysqli_error($con));
                      $selected = "selected";
                      while($ftchorg = mysqli_fetch_object($sorg))
                      {
                        if(isset($_GET['id']))
                        {
                        ?>
                          <option value="<?php echo $ftchorg->id; ?>" <?php if($row->orgnm == $ftchorg->id){ echo $selected;}?> ><?php echo $ftchorg->organisation;?></option>
                        <?php
                         }
                         else
                         {
                          echo "<option value='".$ftchorg->id."'>".$ftchorg->organisation."</option>";
                         }
                      }
                      ?>
                    </select>
                </div>
              </div>
              <div class="col-lg-5">
                <div class="form-group">
                  <label for="Date Of Issue">Date Of Issue:</label>
                  <div class="input-group">
                    <input type="text" name="issudate" placeholder="Date Of Issue" id="issudate" class="form-control" value="<?php if(isset($_GET['id'])) { echo $row->issudate;}?>" readonly>
                    <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                  </div>
                </div>
              </div>
              <div class="col-lg-5">
                <div class="form-group">
                  <label for="Bank Name">Bank Name :</label>
                  <select id="bankname" name="bankname" class="form-control banknm1" onchange="load_bankacno();">
                    <?php
                      //$find=mysqli_query($con, "SELECT x.*, y.bnkname FROM `chq_bkentry`x , `fin_bank` y WHERE x.banknm=y.id AND `orgs`='$row->orgnm' AND `apvl_status`='1' GROUP BY `banknm`");
                      $find=mysqli_query($con, "SELECT x.*, y.bankname FROM `chq_bkentry`x , `fin_bankname` y WHERE x.banknm=y.id AND `orgs`='$row->orgnm' AND `apvl_status`='1' GROUP BY `banknm`");
                      if(mysqli_num_rows($find)>0)
                      {
                        echo "<option value=''>--Select Bank--</option>";
                        while($row1=mysqli_fetch_object($find))
                        {
                          if(isset($_GET['id'])) 
                          {
                         ?>
                          <option value="<?php echo $row1->banknm; ?>" <?php if($row->bankname == $row1->banknm){ echo $selected;}?> ><?php echo $row1->bankname;?></option> 
                          <?php
                          }
                          else{
                            echo "<option value='".$row1->banknm."'>".$row1->bankname."</option>";
                          } 
                        }
                      }?>
                  </select>
                </div>
              </div>
              <div class="col-lg-5">
                <div class="form-group">
                  <label for="No Of Leafs">Number Of Leafs :</label>
                  <input type="text" name="leaf_no" id="leaf_no" class="form-control" placeholder="Enter Number Of Leafs Here" autocomplete="off" min="1" max="5" maxlength="1" value="<?php if(isset($_GET['id'])) { echo $row->leaf_no;}?>" readonly>
                </div>
              </div>
              <div class="col-lg-5">
                <div class="form-group">
                  <label for="Bank A/C Number">Bank A/C Number :</label>
                  <select id="bank_acno" name="bank_acno" class="form-control" onchange="load_chqbkno();">
                    <?php
                    //$find=mysqli_query($con, "SELECT * FROM `chq_bkentry` WHERE `orgs`='$row->orgnm' AND `banknm`='$row->bankname' AND `apvl_status`='1' GROUP BY `bankacno`");
                    $find=mysqli_query($con, "SELECT x.bankacno, y.accnum FROM `chq_bkentry` x, `fin_bank` y WHERE x.bankacno=y.id AND x.`orgs`='$row->orgnm' AND x.`banknm`='$row->bankname' AND x.`apvl_status`='1' GROUP BY x.`bankacno`");
                      if(mysqli_num_rows($find) > 0)
                      {
                        echo "<option value=''>--Select Bank A/C No.--</option>";
                        while($row1=mysqli_fetch_object($find))
                        {
                          if(isset($_GET['id'])) 
                          { 
                            ?>
                            <option value="<?php echo $row1->bankacno; ?>" <?php if($row->bank_acno == $row1->bankacno){ echo $selected;}?> ><?php echo $row1->accnum;?></option> 
                               <?php
                          }
                          else{
                              echo "<option value='".$row1->bankacno."'>".$row1->accnum."</option>";
                          }  
                        }
                      }
                        ?>  
                  </select>
                </div>
              </div>
              <div class="col-lg-5">
                <div class="form-group">
                  <label for="1st Cheque Number">1st Cheque Number :</label>
                  <input type="text" name="chqkno_1st" id="chqkno_1st" class="form-control" placeholder="Enter 1st Cheque Number Here" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row->chqkno_1st;}?>" readonly>
                </div>
              </div>
              <div class="col-lg-5">
                <div class="form-group">
                  <label for="Cheque Book Number">Cheque Book Number :</label>
                  <select id="chqbk_no" name="chqbk_no" class="form-control" onchange="chqbkno_acrdingdtls();">
                    <?php
                    $find=mysqli_query($con, "SELECT * FROM `chq_bkentry` WHERE `bankacno`='$row->bank_acno' AND `apvl_status`='1'");
                    if(mysqli_num_rows($find) > 0)
                    {   
                      echo "<option value=''>--Select Cheque Book No.--</option>";
                      while($row1=mysqli_fetch_object($find))
                      { 
                        if($_GET['id'])
                        {
                        ?>
                          <option value="<?php echo $row1->id; ?>" <?php if($row->chqbk_no == $row1->id){ echo $selected;}?> ><?php echo $row1->chkbk_no;?></option>
                         
                        <?php
                        }
                        else{
                          echo "<option value='".$row->id."'>".$row->chkbk_no."</option>";
                        }
                      }
                    }
                    ?>
                  </select>
                </div>
              </div>  
              <div class="col-lg-5">
                <div class="form-group">
                  <label for="Last Cheque Number">Last Cheque Number :</label>
                  <input type="text" name="lstchqno" id="lstchqno" class="form-control" placeholder="Enter Last Cheque Number Here" autocomplete="off" readonly="readonly" value="<?php if(isset($_GET['id'])) { echo $row->lstchqno;}?>" readonly>
                </div>
              </div>
              <div class="col-lg-5">
                <div class="form-group">
                  <label for="Cheque Number">Cheque Number :</label>
                  <select id="chq_no" name="chq_no" class="form-control">
                    <?php
                    $chqnoqry=mysqli_query($con,"SELECT * FROM `chq_bkno_list` WHERE `chqbkenty_id`='$row->chqbk_no' AND `status`='1' ");
                    if(mysqli_num_rows($chqnoqry) > 0)
                    {
                      echo "<option value=''>--Select Cheque Number--</option>";
                      while($data=mysqli_fetch_object($chqnoqry))
                      {
                        if($_GET['id'])
                        {
                        ?>
                        <option value="<?php echo $data->id; ?>" <?php if($row->chq_no == $data->id) { echo $selected; }?> ><?php echo $data->no_ofchq; ?></option>
                        <?php
                        }
                        else
                        {
                          echo "<option value='".$data->id."'>".$data->no_ofchq."</option>";
                        }
                        
                      }
                    }
                    ?>
                  </select>
                </div>
              </div>
              <div class="col-lg-5">
                <div class="form-group">
                  <label for="Reason For Reject">Reason For Reject :</label>
                  <textarea  rows="1" class="form-control" name="rson_rejct" id="rson_rejct" placeholder="Description Reason For Reject Here"><?php if(isset($_GET['id'])) { echo $row->rson_rejct;}?> </textarea>
                </div>
              </div>              
            </div>
            <!-- /.col-lg-12 --> 
            </fieldset>
            <div class="col-lg-11">
                <input type="submit" name="<?php if(isset($_GET['id'])) { echo "updatesbmt"; } else { echo "addsbmt"; } ?>" id="<?php if(isset($_GET['id'])) { echo "updatesbmt"; } else { echo "addsbmt"; } ?>" value="<?php if(isset($_GET['id'])) { echo  "UPDATE" ; } else { echo "INSERT"; } ?>" class="btn btn-success mr-2" style="float:right;">
            </div>          
          </form>
        </div>
        <!-- /.row -->
      </div>
      <!-- /#page-wrapper -->
      <?php require_once('../footer.php'); ?>
    </div>

      <script type="text/javascript">
      // $(document).ready(function(){ //////for edit onchange
      //   load_bankdtls();
      //   load_bankacno();
      //   load_chqbkno();
      // });
      function load_bankdtls(){
        var orgnm = $('#orgnm').val();
        //alert(orgnm);
        if(orgnm!=''){
        $.ajax({
          url : 'ajaxapi/get_rejctbanknmdetails.php',
          data : {orgnm:orgnm},
          type : 'POST',
          success:function(data)
          {
            $('#bankname').html(data);
          }
        });
      }
      else
      {
        $('#bankname').html('');
        $('#bank_acno').html('');
        $('#chqbk_no').html('');
        $('#chq_no').html('');
        $('#issudate').val('');
        $('#leaf_no').val('');
        $('#chqkno_1st').val('');
        $('#lstchqno').val('');
      }
      }

      function load_bankacno(){
        var banknm_id = $('#bankname').val();
        var orgid = $('#orgnm').val();
        //alert(banknm_id);
        if(banknm_id!='' && orgid!=''){
        $.ajax({
          url : 'ajaxapi/get_rejctbankacdetails.php',
          data : {banknm_id:banknm_id,orgid:orgid},
          type : 'POST',
          success:function(data)
          {
            $('#bank_acno').html(data);
          }
        });
      }
      else{
        $('#bank_acno').html('');
        $('#chqbk_no').html('');
        $('#chq_no').html('');
      }
      }

      function load_chqbkno(){
        var bank_acno = $('#bank_acno').val();
        //alert(bank_acno);
        if(bank_acno!=''){
        $.ajax({
          url : 'ajaxapi/get_rejctchqbk_nodetail.php',
          data : {bank_acno:bank_acno},
          type : 'POST',
          success:function(data)
          {
            $('#chqbk_no').html(data);
          }
        });
      }
      else
      {
        $('#chqbk_no').html('');
        $('#chq_no').html('');
      }
      }

      function chqbkno_acrdingdtls(){
        var chqbk_no_id = $('#chqbk_no').val();
        //alert(chqbk_no_id);
        if(chqbk_no_id!='')
        {
          $.ajax({
            url : 'ajaxapi/get_chqbkno_acrdingdtls.php',
            data : {chqbk_no_id:chqbk_no_id},
            type : 'POST',
            dataType : 'JSON',
            success:function(resp)
            {
              $('#issudate').val(resp.issudate);
              $('#leaf_no').val(resp.leaf_no);
              $('#chqkno_1st').val(resp.chqkno_1st);
              $('#lstchqno').val(resp.lstchqno);
              $('#chq_no').html(resp.chq_no);
              
            }
          });
        }
        else{
          $('#issudate').val('');
          $('#leaf_no').val('');
          $('#chqkno_1st').val('');
          $('#lstchqno').val('');
          $('#chq_no').html('');
        }
      }
      </script>

      <!-- /#wrapper -->
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>
      <script>
        $(document).ready(function () {
            $(window).keydown(function(event){
                if(event.keyCode == 13) {
                    event.preventDefault(); // Disable the " Entry " key
                    return false;               
                }
            });
        });
      </script>
  </body>
</html>
