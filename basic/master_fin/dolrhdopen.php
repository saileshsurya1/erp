<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>

<?php
if(isset($_POST['rqstsbmt'])) // Add query      
{   
  $createdby = $_SESSION['ERP_SESS_ID'];   //  dolrhd , hdcode , ordrno , dolrty , crdrblnc
  $current_date = date("Y-m-d H:i:s");    
  // refno reqno person amount  utr  ordrno  entdate aprvlstg holdstatus  created_by  status
  $dolrhd = mysqli_real_escape_string($con, $_POST['dolrhd']);  
  $amnttyp = mysqli_real_escape_string($con, $_POST['amnttyp']);
  $amount = mysqli_real_escape_string($con, $_POST['amount']);
  $openingDate = mysqli_real_escape_string($con, $_POST['opening_dt']);

  if($amnttyp=='credit'){
    $amnt = $amount;
  }
  if($amnttyp=='debit'){
    $amnt = "-".$amount;
  }

  $datamove = mysqli_query($con,"INSERT INTO dolr_head_opening(dolrhd, amnttyp, amount, opening_date, created_by, created_on, status) VALUES ('$dolrhd','$amnttyp','$amnt','$openingDate','$createdby','$current_date','1')");
  if($datamove){
    $msg = "Dollar Head Opening Added Successfully ...";
  }
  else{
    $msg = "Dollar Head Opening Failed...";
  }
}

if(isset($_POST['updatesbmt'])) // update query
{
  $id = $_GET['id']; 
  $amnttyp = mysqli_real_escape_string($con , $_POST['amnttyp']);
  $amount = mysqli_real_escape_string($con , $_POST['amount']);
  $openingDate = mysqli_real_escape_string($con, $_POST['opening_dt']);

  if(preg_match('/[-]/', $amount)){
    $newAmount = explode("-", $amount);
    $debt_amnt = $newAmount[1];

    if($amnttyp=='credit'){
      $amnt = $debt_amnt;
    }
    if($amnttyp=='debit'){
      $amnt = "-".$debt_amnt;
    }
  }
  else{
    if($amnttyp=='credit'){
      $amnt = $amount;
    }
    if($amnttyp=='debit'){
      $amnt = "-".$amount;
    }
  }

  $datamove = mysqli_query($con,"UPDATE dolr_head_opening SET `amnttyp`='$amnttyp', `amount`='$amnt', `opening_date`='$openingDate' WHERE id='$id'");
  if(isset($datamove)){
    $msg = "Dollar Head Opening Updated Successfully ...";
  }
  else{
    $msg = "Dollar Head Opening failed to Update...";
  }
}
?>

  <!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">     
      <title>Dollar Payment Entry: Suryam Group</title>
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

      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

      <!-- Used For Auto Typing Search -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />    
      <!-- // Used For Auto Typing Search-->
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <script type="text/javascript">
        $(document).ready(function()
        { 
          startclock (); // To start the Clock 

          // Form Validation Start Here
          $("#rqstsbmt").click(function()
          {
            var dolrhd = $("#dolrhd").val();
            var amnttyp = $("#amnttyp").val();
            var amount = $("#amount").val();
            var opendate = $("#opening_dt").val();

            // Checking for Blank Fields.
            if(dolrhd ==''){
              $('#dolrhd').css("border","2px solid #ec1313");
              alert("Select Dollar Head");
              $('#dolrhd').focus();
              return false;
            }
            else if(amnttyp ==''){
              $('#dolrhd').css("border","1px solid #D3D3D3");
              $('#amnttyp').css("border","2px solid #ec1313");
              alert("Select Amount Type ");
              $('#amnttyp').focus();
              return false;
            }
            else if(amount =='' ){
              $('#dolrhd,#amnttyp').css("border","1px solid #D3D3D3");
              $('#amount').css("border","2px solid #ec1313");
              alert("Enter Amount !!!");
              $('#amount').focus();
              return false;
            }
            else if(opendate==''){
              $('#dolrhd,#amnttyp,#amount').css("border","1px solid #D3D3D3");
              $('#opening_dt').css("border","2px solid #ec1313");
              alert("Enter Opening Amount Date");
              $('#opening_dt').focus();
              return false;
            }
            else{
              return true;
            }
          });
          $('#msgalrt').delay(2000).fadeOut();
        });
      </script>
      <script>
        $(function(){
          $('#datepicker1').datetimepicker({
            format:'YYYY-MM-DD',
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
        <!-- EMPLOYEE DATA RETRIEVE FROM SESSION VARIABLE ---------------------------------->
        <div id="page-wrapper">
          <div class="row">
            <div class="col-lg-12">
              <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Dollar Head Opening Update :"; } else { echo "Dollar Head Opening Entry:" ;} ?></h4>
              <?php if(isset($_GET['id'])) { ?>
              <span style="font-size:10px; color: #c23611;">** Kindly don't refresh the page while updating Dollar Expense.</span><br>
              <?php }else { ?>
              <span style="font-size:10px; color: #c23611;">** Kindly don't refresh the page while Dollar Expense Entry.</span><br>
              <?php } ?>
              <?php if(isset($msg)) {echo "<h5 class='alert alert-info text-center' id='msgalrt'>".$msg."</h5>";} ?>
            </div>
          </div>

          <div class="row">                                        
            <span style="float:right;">
            <?php if(isset($msg)){ ?>
              <a href="dolrhdopenlist.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>
            <?php }else{ ?>
              <a href="dolrhdopenlist.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>
              <?php } ?>
            </span> 
          </div>

          <form name="form" method="POST" class="forms-sample">
            <fieldset>

              <legend><h5><b>Dollar Head Opening info:</b></h5></legend> 
              <?php 
                if(isset($_GET['id']))
                {
                  $id = $_GET['id'];
                  $query = mysqli_query($con,"SELECT x.*, y.`name`, y.`secname` FROM `dolr_head_opening` x, `dolr_head` y WHERE y.`id`=x.`dolrhd` and x.`status`='1' and x.`id`='$id' ORDER BY x.`id` desc ");
                  $fetch = mysqli_fetch_object($query);
                } 
                $ze = 0;
                $enteredid = $_SESSION['ERP_SESS_ID'];
                $enteredby = $_SESSION['ERP_SESS_FULLNAME'];
                $empunm = $_SESSION['ERP_SESS_USER'];
                $emputyp = $_SESSION['ERP_SESS_USERTYPE'];
                $dt = date('Y-m-d'); 
              ?>

              <div class="col-lg-12">

                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="ltr_ctg_nm"> Choose Dollar Head : </label>
                    <select class="form-control" name="dolrhd" id="dolrhd">
                      <?php
                      if(isset($_GET['id'])){
                        echo '<option value="'.$fetch->dolrhd.'">'.$fetch->name." ".$fetch->secname.'</option>';
                      }
                      else{
                        echo '<option value="">'."--Select Dollar Head--".'</option>';
                        $sqlqwerty = mysqli_query($con,"SELECT name,secname,id FROM `dolr_head` WHERE status='1'");
                        while($fetchrecvrprsn = mysqli_fetch_object($sqlqwerty)){
                          echo '<option value="'.$fetchrecvrprsn->id.'">'.$fetchrecvrprsn->name." ".$fetchrecvrprsn->secname.'</option>';
                        }                            
                      }
                      ?>
                    </select>           
                  </div>
                </div>

                <div class="col-lg-3">              
                  <div class="form-group">
                    <label for="ltr_ctg_nm"> Amount Type : </label>
                    <select class="form-control"  name="amnttyp" id="amnttyp" onchange="getcname()">
                      <?php  
                      if(isset($_GET['id'])){ 
                        echo '<option value="'.$fetch->amnttyp.'">'.$fetch->amnttyp.'</option>';
                      }?>
                      <option value="">--Select  Amount Type--</option>
                      <option value="credit">Credit</option>
                      <option value="debit">Debit</option>
                    </select> 
                  </div>
                </div>

                <div class="col-lg-3">              
                  <div class="form-group">
                    <label for="ltr_ctg_nm"> Amount :</label>
                    <div class="input-group">
                      <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                      <input type="number" step="0.01" class="form-control" name="amount"  id="amount" value="<?php if(isset($_GET['id'])) { if($fetch->amount!=''){ echo "$fetch->amount"; } else{ echo "NA";} } ?>">
                    </div>
                  </div>
                </div>

                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="ltr_ctg_nm"> Date :</label>
                    <div class="input-group" id='datepicker1'>
                      <input type="text" name="opening_dt" id="opening_dt" class="form-control" required value="<?php if(isset($_GET['id'])) { if($fetch->opening_date!=''){ echo "$fetch->opening_date"; } else{ echo "NA";} } ?>" />
                      <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                    </div>
                  </div>
                </div>

              </div>

              <div class="col-lg-12">
                <div class="col-lg-3">              
                  <input type="submit" name="<?php if(isset($_GET['id'])) {echo "updatesbmt";} else {echo "rqstsbmt";} ?>" id="rqstsbmt" value="<?php if(isset($_GET['id'])) {echo "UPDATE";} else {echo "SUBMIT";} ?>" class="btn btn-success mr-2" style="margin-top:20px">
                </div>
              </div>

            </fieldset> 
          </form>
          <p style="padding-top:20px;">&nbsp;</p>
        </div> <!-- /#page-wrapper -->
        <?php require_once('../footer.php'); ?>
      </div> 

      <script type="text/javascript">
        $("#reqno").change(function()
        {
          var reqno = $("#reqno").val();
          if(reqno != ''){
            $.ajax({
              url:"dolrpydtls.php",
              data:{reqno:reqno},
              type:'POST',
              success:function(hulk){
                var sd = $.trim(hulk);
                var str = sd;
                var orderinfo = str.split("*");
                document.getElementById("ordrnonm").value = orderinfo[0];
                document.getElementById("agnst").value = orderinfo[1];
                document.getElementById("ordrnoid").value = orderinfo[2];
              }
            });          
          }
        });
      </script>
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>
    </body>
  </html>