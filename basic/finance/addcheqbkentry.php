<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php include_once('../workflownotif.php');  // Workflow Notification ?>
<!--  ORIGINAL JOURNAL ENTRY FILE -->

<?php 
if(isset($_POST['addsbmt'])) // Add query
{
  $createdby =$_SESSION['ERP_SESS_ID'];
  $orgs =mysqli_real_escape_string($con , $_POST['orgs']);      
  $issudt =mysqli_real_escape_string($con , $_POST['issudt']);
  $banknm =mysqli_real_escape_string($con , $_POST['banknm']);
  $no_of_leaf =mysqli_real_escape_string($con , $_POST['no_of_leaf']);
  $bankacno =mysqli_real_escape_string($con , $_POST['bankacno']);
  $fst_chqkno =mysqli_real_escape_string($con , $_POST['fst_chqkno']);
  $chkbk_no =mysqli_real_escape_string($con , $_POST['chkbk_no']);
  $lst_chkbkno =mysqli_real_escape_string($con , $_POST['lst_chkbkno']);
  $created_on = date("Y-m-d");

  $insertdt=mysqli_query($con,"INSERT INTO `chq_bkentry`(`orgs`, `issudt`, `banknm`, `no_of_leaf`, `bankacno`, `fst_chqkno`, `chkbk_no`, `lst_chkbkno`, `status`, `createdby`, `created_on`) VALUES ('$orgs', '$issudt', '$banknm', '$no_of_leaf', '$bankacno', '$fst_chqkno', '$chkbk_no', '$lst_chkbkno', '1', '$createdby', '$created_on')");
  if ($insertdt) {
    $chqbkenty_id = mysqli_insert_id($con);
    for($j=$fst_chqkno; $j<=$lst_chkbkno; $j++){
       $insertdt1=mysqli_query($con,"INSERT INTO `chq_bkno_list`(`chqbkenty_id`, `no_ofchq`, `status`, `create_date`) VALUES ('$chqbkenty_id', '$j', '0', '$created_on')");
      }
    }
    if ($insertdt1) {
      $msg = "<p style='color:#1578a5;'><strong>Successfully Added </strong></p>";
      $getbnknmdtls = mysqli_query($con, "SELECT x.*, y.bankname FROM `fin_bank`x, `fin_bankname` y WHERE x.`orgname`='$orgs' AND x.`nickname`=y.`id` AND x.`status`='1' AND x.`nickname`='$banknm' GROUP BY x.nickname ORDER BY x.nickname ASC");
      $rowbnknm = mysqli_fetch_object($getbnknmdtls);
      $getaccnumb = mysqli_query($con,"SELECT id, `accnum` FROM `fin_bank` WHERE `orgname`='$orgs' AND `nickname`='$banknm' AND `id`='$bankacno'");
      $rowaccno = mysqli_fetch_object($getaccnumb);
      $notmsg = "New cheque book of ".$rowbnknm->bankname . " A/C No.". $rowaccno->accnum ." is pending for approval";
      sendWfnotification($con,$notmsg,$chqbkenty_id,"Cheque Book Entry","","","43","finance/cheqbkentrylist.php",$createdby);
    }else {
      $msg = "<p style='color:#1578a5;'><strong>Unable To Add Details</strong></p>";
    }
}
?>
<?php
if(isset($_POST['updatesbmt'])) // update query
{
  
  $id =mysqli_real_escape_string($con , $_POST['hidnidchqbk']); 
  $createdby =$_SESSION['ERP_SESS_ID'];
  $orgs =mysqli_real_escape_string($con , $_POST['orgs']);      
  $issudt =mysqli_real_escape_string($con , $_POST['issudt']);
  $banknm =mysqli_real_escape_string($con , $_POST['banknm']);
  $no_of_leaf =mysqli_real_escape_string($con , $_POST['no_of_leaf']);
  $bankacno =mysqli_real_escape_string($con , $_POST['bankacno']);
  $fst_chqkno =mysqli_real_escape_string($con , $_POST['fst_chqkno']);
  $chkbk_no =mysqli_real_escape_string($con , $_POST['chkbk_no']);
  $lst_chkbkno =mysqli_real_escape_string($con , $_POST['lst_chkbkno']);
  $created_on = date("Y-m-d");

  $upquery=mysqli_query($con,"UPDATE `chq_bkentry` SET `orgs`='$orgs', `issudt`='$issudt', `banknm`='$banknm', `no_of_leaf`='$no_of_leaf', `bankacno`='$bankacno', `fst_chqkno`='$fst_chqkno',`chkbk_no`='$chkbk_no', `lst_chkbkno`=$lst_chkbkno, `status`='1', `createdby`='$createdby', `created_on`='$created_on' WHERE `id`='$id'");
  if($upquery){
    $del = mysqli_query($con, "DELETE FROM `chq_bkno_list` WHERE `chqbkenty_id`='$id'");
    for($j=$fst_chqkno; $j<=$lst_chkbkno; $j++)
    {
      $updateqry=mysqli_query($con,"INSERT INTO `chq_bkno_list`(`chqbkenty_id`, `no_ofchq`, `status`, `create_date`) VALUES ('$id', '$j', '0', '$created_on')");
    }
    if ($updateqry) {
      $msg = "<p style='color:#1578a5;'><strong>Successfully Update </strong></p>";
    }else {
      $msg = "<p style='color:#1578a5;'><strong>Unable To Update Details</strong></p>";
    }
  }
}
if(isset($_GET['id']))
{
  $id = $_GET['id'];
  $getdtls = mysqli_query($con, "SELECT * FROM `chq_bkentry` WHERE id='$id'");
  $row = mysqli_fetch_object($getdtls);
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php if(isset($_GET['id'])) { echo "Update Cheque Book Entry :"; } else { echo "Add Cheque Book Entry :" ;} ?> : Suryam Group</title>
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
          
        var orgs = $("#orgs").val();
        var issudt = $("#issudt").val();
        var banknm = $("#banknm").val();
        var no_of_leaf = $("#no_of_leaf").val();
        var bankacno = $("#bankacno").val();
        var fst_chqkno = $("#fst_chqkno").val();
        var chkbk_no = $("#chkbk_no").val();
        var lst_chkbkno = $("#lst_chkbkno").val();
       
        if( orgs ==''){
          $('#orgs').css("border","2px solid #ec1313");
          alert("Organisation cannot be empty");
          $('#orgs').focus();
          return false;
        }
        else if( issudt ==''){
          $('#issudt').css("border","2px solid #ec1313");
          alert("Date Of Issue cannot be empty");
          $('#issudt').focus();
          return false;
        }
        else if( banknm ==''){
          $('#banknm').css("border","2px solid #ec1313");
          alert("Bank Name cannot be empty");
          $('#banknm').focus();
          return false;
        }
        else if( no_of_leaf ==''){
          $('#no_of_leaf').css("border","2px solid #ec1313");
          alert("Number Of Leafs cannot be empty");
          $('#no_of_leaf').focus();
          return false;
        }

        else if( bankacno ==''){
          $('#bankacno').css("border","2px solid #ec1313");
          alert("Bank A/C Number cannot be empty");
          $('#bankacno').focus();
          return false;
        }
        else if( fst_chqkno ==''){
          $('#fst_chqkno').css("border","2px solid #ec1313");
          alert("1st Cheque Number  cannot be empty");
          $('#fst_chqkno').focus();
          return false;
        }
        else if( chkbk_no ==''){
          $('#chkbk_no').css("border","2px solid #ec1313");
          alert("Cheque Book Number cannot be empty");
          $('#chkbk_no').focus();
          return false;
        }
        else if( lst_chkbkno ==''){
          $('#lst_chkbkno').css("border","2px solid #ec1313");
          alert("Last Cheque Number cannot be empty");
          $('#lst_chkbkno').focus();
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
<!-- EMPLOYEE DATA RETRIEVE FROM SESSION VARIABLE ---------------     ---------->
      <div id="page-wrapper">
        <div class="row">
          <div class="col-lg-12">
             <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Cheque Book Entry :"; } else { echo "Add Cheque Book Entry :";  } ?></h4>
             <?php if(isset($_GET['id'])) { ?>
               <span style="font-size:10px; color: #c23611;">** Kindly don't refresh the page while updating Cheque Book Entry.</span><br>
             <?php }else { ?>
              <span style="font-size:10px; color: #c23611;">** Kindly don't refresh the page while entering Cheque Book Entry.</span><br>
             <?php } ?>
             <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
          </div>
  <!-- .col-lg-12 -->
        </div>

        <div class="row">
          <span style="float:right;">
            <?php if(isset($msg)) { ?>
              <a href="cheqbkentrylist.php" class="btn btn-warning" style="font-weight: bold;">Back</a>
            <?php }else { ?>
             <a onClick='javascript:history.go(-1)' class="btn btn-warning" style="font-weight: bold;">Back</a>
             <?php } ?>
          </span>
          
          <form name="form" method="POST" class="forms-sample" enctype="multipart/form-data">
            <fieldset>
            <legend><h5><b>Details:</b></h5></legend>
              <input type="hidden" name="hidnidchqbk" id="hidnidchqbk" value="<?php if(isset($_GET['id'])) { echo $row->id; } ?>">
              
            <div class="col-lg-12">
              <div class="col-lg-5">
                <div class="form-group">
                  <label for="Organization">Organization:</label>
                    <select name="orgs" id="orgs" class="form-control" onchange="load_bankdtls();">
                      <option value="">---Select Org---</option>
                      <?php 
                      $sorg = mysqli_query($con,"SELECT * FROM prj_organisation WHERE status='1'") or die(mysqli_error($con));
                      $selected = "selected";
                      while($ftchorg = mysqli_fetch_object($sorg))
                      {
                        if(isset($_GET['id']))
                        {
                        ?>
                          <option value="<?php echo $ftchorg->id; ?>" <?php if($row->orgs == $ftchorg->id){ echo $selected;}?> ><?php echo $ftchorg->organisation;?></option>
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
                  <div class="input-group issudt1">
                    <input type="text" name="issudt" placeholder="Date Of Issue" id="issudt" class="form-control" value="<?php if(isset($_GET['id'])) { echo $row->issudt;}?>">
                    <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                  </div>
                </div>
              </div>
              <div class="col-lg-5">
                <div class="form-group">
                  <label for="Bank Name">Bank Name :</label>
                  <select id="banknm" name="banknm" class="form-control banknm1" onchange="load_bankacno();">
                    <?php
                      //$find=mysqli_query($con, "SELECT * FROM `fin_bank` WHERE `orgname`='$row->orgs' AND `status`='1' GROUP BY bnkname ORDER BY bnkname ASC");
                      $find=mysqli_query($con, "SELECT x.*, y.bankname FROM `fin_bank`x, `fin_bankname` y WHERE x.`orgname`='$row->orgs' AND x.`nickname`=y.`id` AND x.`status`='1' GROUP BY x.nickname ORDER BY x.nickname ASC");
                      if(mysqli_num_rows($find) > 0)
                      {
                        echo "<option value=''>--Select Bank--</option>";
                        while($row1=mysqli_fetch_object($find))
                        {
                          if(isset($_GET['id'])) 
                          {
                          ?>
                          <option value="<?php echo $row1->nickname; ?>" <?php if($row->banknm == $row1->nickname){ echo $selected;}?> ><?php echo $row1->bankname;?></option>
                          <?php
                          }
                          else{
                            echo "<option value='".$row1->nickname."'>".$row1->bankname."</option>";
                          } 
                          
                        }
                      }
                      ?>
                  </select>
                </div>
              </div>
              <div class="col-lg-5">
                <div class="form-group">
                  <label for="No Of Leafs">Number Of Leafs :</label>
                  <input type="text" name="no_of_leaf" id="no_of_leaf" class="form-control key numbers" placeholder="Enter Number Of Leafs Here" autocomplete="off" maxlength="3" value="<?php if(isset($_GET['id'])) { echo $row->no_of_leaf;}?>">
                </div>
              </div>
              <div class="col-lg-5">
                <div class="form-group">
                  <label for="Bank A/C Number">Bank A/C Number :</label>
                  <select id="bankacno" name="bankacno" class="form-control bankacno1" onchange="load_chqbkno();">
                    <?php
                    //$find=mysqli_query($con, "SELECT `accnum` FROM `fin_bank` WHERE `id`='$row->banknm' AND `status`='1'");
                    $find=mysqli_query($con, "SELECT id, `accnum` FROM `fin_bank` WHERE `orgname`='$row->orgs' AND `nickname`='$row->banknm' AND `status`='1'");
                      if(mysqli_num_rows($find) > 0)
                      {
                        echo "<option value=''>--Select Bank A/C No.--</option>";
                        while($row1=mysqli_fetch_object($find))
                        {
                          if(isset($_GET['id'])) 
                          { 
                            ?>
                            <option value="<?php echo $row1->id; ?>" <?php if($row->bankacno == $row1->id){ echo $selected;}?> ><?php echo $row1->accnum;?></option>
                            <?php
                          }
                          else{
                            echo "<option value='".$row1->id."'>".$row1->accnum."</option>";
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
                  <input type="text" name="fst_chqkno" id="fst_chqkno" class="form-control key numbers" placeholder="Enter 1st Cheque Number Here" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row->fst_chqkno;}?>">
                </div>
              </div>
              <div class="col-lg-5">
                <div class="form-group">
                  <label for="Cheque Book Number">Cheque Book Number :</label>
                  <input type="text" name="chkbk_no" id="chkbk_no" class="form-control chkbk_no1" placeholder="Enter Cheque Book Number Here" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row->chkbk_no;}?>" readonly>
                </div>
              </div>  
              <div class="col-lg-5">
                <div class="form-group">
                  <label for="Last Cheque Number">Last Cheque Number :</label>
                  <input type="text" name="lst_chkbkno" id="lst_chkbkno" class="form-control" placeholder="Enter Last Cheque Number Here" autocomplete="off" readonly="readonly" value="<?php if(isset($_GET['id'])) { echo $row->lst_chkbkno;}?>">
                </div>
              </div>            
            </div>
            <!-- /.col-lg-12 --> <!-- <?php //if(isset($msg)) { echo $msg; } ?> -->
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
      <?php
      // $countacno =  mysqli_query($con, "SELECT COUNT(bankacno) as accountno FROM chq_bkentry GROUP BY bankacno HAVING COUNT(bankacno) >= 5");
      // while($ftchacno=mysqli_fetch_assoc($countacno)){
      //   echo $ftchacno->accountno;
      // }
      ?>
      <script type="text/javascript">
      function load_bankdtls(){
        var orgs = $('#orgs').val();
        if(orgs!='')
        {
        $.ajax({
          url : 'ajaxapi/get_banknmdetails.php',
          data : {orgs:orgs},
          type : 'POST',
          success:function(data)
          {
            $('#banknm').html(data);
          }
        });
      }
      else{
        $('#banknm').html('');
        $('#bankacno').html('');
        $('#chkbk_no').val('');
      }
      }

      function load_bankacno(){
        var orgs = $('#orgs').val();
        var banknm = $('#banknm').val();
        if(orgs!='' && banknm!=''){
        $.ajax({
          url : 'ajaxapi/get_bankacdetails.php',
          data : {banknm:banknm, orgs:orgs},
          type : 'POST',
          success:function(data)
          {
            $('#bankacno').html(data);
          }
        });
      }
      else{
        $('#bankacno').html('');
        $('#chkbk_no').val('');
      }
      }

      function load_chqbkno(){
        var bankacno = $('#bankacno').val();
        //alert(bankacno);
        if(bankacno!='')
        {
          $.ajax({
            url : 'ajaxapi/get_chkbk_nodetails.php',
            data : {bankacno:bankacno},
            type : 'POST',
            success:function(data)
            {
              $('#chkbk_no').val(data);
              if(data > 10){
                alert('Cheque Book Number Greater than 5 Not Allow');
                $('#issudt,#no_of_leaf,#fst_chqkno,#addsbmt').attr('disabled',true);
              }
              else{
                //alert('Allow');
                 $('#issudt,#no_of_leaf,#fst_chqkno,#addsbmt').attr('disabled',false);
              }
            }
          });
        }
        else{
          $('#chkbk_no').val('');
        }
      }

      $(document).ready(function(){
        function calc(){
          var result = (parseInt($('#no_of_leaf').val()) + parseInt($('#fst_chqkno').val()))-1;
          $('#lst_chkbkno').val(result);
        }
        $('.key').keyup(function(){
          calc();
        });
      });
      </script>
     

      <script type="text/javascript">
      $(function(){   
      //$("#orgs").chosen();
     // $(".banknm1").chosen();
      //$("#bankacno").chosen();
      });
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
      <script>
      $(document).ready(function(){
        $('.numbers').each(function(){
          $(this).keyup(function(){
            this.value = this.value.replace(/[^0-9 ]/g,'');
          });

        });
       
      });
    </script>
  </body>
</html>
