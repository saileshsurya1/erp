<?php require_once('../../auth.php'); ?>

<?php 
require_once('../../config.php'); 
require_once('PHPMailer/PHPMailer_v5.1/class.phpmailer.php'); //library added in download source.
?>

<?php
if(isset($_POST['mnlrfqsbmt'])){

$maker_id = $_SESSION['ERP_SESS_ID'];

$last_id_qry = mysqli_query($con,"SELECT `rfq_no` FROM `prj_rfq` order by `id` DESC limit 1;");

                            $count = mysqli_num_rows($last_id_qry);
                             if($count >= 1) {
                            $get_last_id = mysqli_fetch_object($last_id_qry);
                            $rfq_no = $get_last_id->rfq_no+1;
                             } else {
                            $rfq_no = 1;
                             }
$rfq_no     = $rfq_no;
$need_date  = $_POST['need_date'];
$sup_loc    = mysqli_real_escape_string($con, $_POST['sup_loc']);
$prj_id     = $_POST['prj_id'];
$prj_type     = $_POST['prj_type'];
$prjct_cntct_prsn_id = $_POST['prjct_cntct_prsn_id'];
$prjct_conact_no = mysqli_real_escape_string($con, $_POST['prjct_conact_no']);
$created_on = date('Y-m-d H:i:s');
$unique_id  = date('Ymdhis');
$rfq_type   = 'MANUAL';

$ins_qry = "INSERT INTO `prj_rfq`(`rfq_no`, `unique_id`, `maker_id`, `need_date`,`sup_loc`, `prj_type`, `prj_id`,`prjct_cntct_prsn_id`,`prjct_conact_no`, `created_on`, `status`, `rfq_type`) VALUES ('$rfq_no','$unique_id','$maker_id','$need_date','$sup_loc','$prj_type','$prj_id','$prjct_cntct_prsn_id','$prjct_conact_no','$created_on','1','$rfq_type')";

$sql = mysqli_query($con, $ins_qry);

if($sql){


    if(isset($_POST['choose_mat'])){



      $nm = count($_POST['choose_mat']);

      for ($i=0; $i <$nm ; $i++) { 

        $numat = $_POST['choose_mat'][$i];
        $qty = $_POST["qty$numat"];

        $itemq = mysqli_query($con,"INSERT INTO `prj_item_req_all` (`unique_id`, `material_id`, `qty`, `status`, `created_on`) VALUES ('$unique_id' , '$numat', '$qty', '1', '$created_on')");
      

      }
    }


    $suplml = count($_POST['supl_mail']);

    for ($i=0; $i < $suplml ; $i++) { 



        $supl_mail = $_POST['supl_mail'][$i];
        $cc_mail_id = $_POST['cc_mail_id'][$i];
        $bcc_mail_id = $_POST['bcc_mail_id'][$i];

      // $req_no = $_POST['req_no'];



        $new_query = "INSERT INTO `prj_rfq_supl_mail`(`unique_id`, `supl_mail`, `cc_mail_id`, `bcc_mail_id`, `created_on`, `status`) VALUES ('$unique_id', '$supl_mail', '$cc_mail_id', '$bcc_mail_id', '$created_on', '1')";




        $new_sql = mysqli_query($con, $new_query);

    }    

    //Mail Integration

$supml = count($_POST['supl_mail']);

        for($j=0;$j<$supml;$j++){
          
// $mail_1 = "abhishek.prad94@gmail.com";
   $cc_mail_id = $_POST['cc_mail_id'][$j];
        $bcc_mail_id = $_POST['bcc_mail_id'][$j];


    

 $to = $_POST['supl_mail'][$j];



      $from = 'noreply@groupsurya.co.in'; // Constant

      $from_name = 'Surya International';

    

      $subject = 'Enquiry For Quotation';



      $msg = file_get_contents('rfq_mnl_mail.php');

      $msg = str_replace("[\]",'',$msg);



      $rfqno = $rfq_no;

      $sender_name = $_SESSION['ERP_SESS_FULLNAME'];

      $msg = str_replace("#RFQNO",$rfqno,$msg);

      $msg = str_replace("#UNIQUE",$unique_id,$msg);

      $msg = str_replace("#NAMES",$sender_name,$msg);

      //echo $j;

      $newsmtp =  'smtpmailer'.$j;

    //  echo $newsmtp;

    $$newsmtp = function ($from,$to, $from_name, $subject, $msg,$cc_mail_id,$bcc_mail_id)

      {



          global $message;

          $mail = new PHPMailer();

          $mail->IsSMTP();

          //$mail->SMTPDebug = 1;

          $mail->SMTPAuth = true;

    

          $mail->SMTPSecure = 'ssl';

          //$mail->Host = 'mail.groupsurya.co.in';

          $mail->Host = 'smtpout.secureserver.net';

          $mail->Port = 465;

          $mail->Username = 'noreply@groupsurya.co.in';

          //$mail->Password = 'C$-3X~;byihR'; 

          $mail->Password = 'aMu2vbdn7vzF';  

          

          $mail->WordWrap = 50; // set word wrap to 50 characters // break to new line after 50 characters.

          $mail->IsHTML(true);

          $mail->From = $from;

          $mail->FromName = $from_name;

          $mail->Sender=$from; // indicates ReturnPath header

          $mail->AddReplyTo($from, $from_name); // indicates ReplyTo headers

      //  $mail->AddCC('jitendra@syonindia.com', 'ziten');

          $mail->Subject = $subject;

          $mail->Body = $msg;

$mail->AddCC($cc_mail_id);
$mail->AddBCC($bcc_mail_id);


          $mail->AddAddress($to);

          



          if(!$mail->Send())

          {

              $message = 'Mail error: '.$mail->ErrorInfo;

              return true;

          }

          else

          {

              $message = 'Mail sent successfully!';

              //echo $message;

              return false;

          }

       



    };

  

   $$newsmtp($from,$to, $from_name ,$subject, $msg,$cc_mail_id,$bcc_mail_id);

   }



//Mail Integration
}

  if($sql) {

    $msg_nw="RFQ Added Successfully.";

    //header( "refresh:3;url=view_orders.php" );

  } 



}



 ?>




<!DOCTYPE html>

<html lang="en">

    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



        <title>RFQ Manual: Suryam Group</title>



        <!-- Bootstrap Core CSS -->

        <link href="../../css/bootstrap.min.css" rel="stylesheet">



        <!-- MetisMenu CSS -->

        <link href="../../css/metisMenu.min.css" rel="stylesheet">



        <!-- Timeline CSS -->

        <link href="../../css/timeline.css" rel="stylesheet">



        <!-- Custom CSS -->

        <link href="../../css/startmin.css" rel="stylesheet">



        <!-- Morris Charts CSS -->

        <link href="../../css/morris.css" rel="stylesheet">



        <!-- Custom Fonts -->

        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

		    <!-- jQuery -->

        <script src="../../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->

<!--<script src="../../js/bootstrap.min.js"></script> -->

        <!-- DATETIMEPICKER CDNs -->
  <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->

      		<link rel="shortcut icon" href="images/favicon.png" />

          <!--Clock-->

          <script src="../../js/clock.js" type="text/javascript"></script>

          <!--//Clock-->

           <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />

          <script>

          $(document).ready(function() { 

            startclock ();

          })

          </script>

          <script>

             $(function () {

              $('#datetimepicker1').datetimepicker({format:'YYYY-MM-DD'});

            });

          </script>

       <script type="text/javascript">//serach option in select box
   $(document).ready(function () {
      $("#prjct_cntct_prsn_id").selectize({
          sortField: 'text'
      });
  });


</script> 

<script type="text/javascript">
  
  if(window.history.replaceState){
    history.replaceState(null, null, window.location.href);
  }
</script>

<script>
$(document).ready(function(){
	
		

$("#mnlrfqsbmt").click(function(){

 var need_date = $("#need_date").val();
var prj_type = $("#prj_type").val();
 var prj_id = $("#prj_id").val();

 var sup_loc = $("#sup_loc").val();

var prjct_cntct_prsn_id = $("#prjct_cntct_prsn_id").val();

 var prjct_conact_no = $("#prjct_conact_no").val();

var supl_mail = $("#supl_mail").val();


    if( need_date ==''){
  $('#need_date').css("border","2px solid #ec1313");
  alert("Select Need By Date.");
  $('#need_date').focus();
  return false;
  }


      else if( prj_id ==''){
  $('#need_date').css("border","1px solid #D3D3D3");

  $('#prj_id').css("border","2px solid #ec1313");
  alert("Select Project Name.");
  $('#prj_id-selectized').focus();
  return false;
  }
        else if( sup_loc ==''){
  $('#need_date,#prj_id').css("border","1px solid #D3D3D3");

  $('#sup_loc').css("border","2px solid #ec1313");
  alert("Enter Supply Location.");
  $('#sup_loc').focus();
  return false;
  }
          else if( prjct_cntct_prsn_id ==''){
  $('#need_date,#prj_id,#sup_loc').css("border","1px solid #D3D3D3");

  $('#prjct_cntct_prsn_id').css("border","2px solid #ec1313");
  alert("Select Contact Person.");
  $('#prjct_cntct_prsn_id-selectized').focus();
  return false;
  }

          else if( prjct_conact_no ==''){
  $('#need_date,#prj_id,#sup_loc,#prjct_cntct_prsn_id').css("border","1px solid #D3D3D3");

  $('#prjct_conact_no').css("border","2px solid #ec1313");
  alert("Enter Contact No.");
  $('#prjct_conact_no').focus();
  return false;
  }

          else if( supl_mail ==''){
  $('#need_date,#prj_id,#sup_loc,#prjct_cntct_prsn_id,#prjct_conact_no').css("border","1px solid #D3D3D3");

  $('#supl_mail').css("border","2px solid #ec1313");
  alert("Enter Supplier Mail Id.");
  $('#supl_mail').focus();
  return false;
  }


  else{

    return true;
  }

})

})
  </script>




<script>


            $(document).ready(function() {
              var max_fields      = 100; //Maximum input boxes allowed
              var wrapper         = $(".addSupplier"); //Fields wrapper
              var add_button      = $(".addv"); //Add button ID

             

              var x = 1; //initlal text box count
              $(add_button).click(function(e){ //on add input button click

                  e.preventDefault();

                  if(x < max_fields){ //max input box allowed

                      x++; //text box increment

                

                     $(wrapper).append('<div class="col-lg-12 append"><div class="col-lg-3"><div class="form-group"><input type="email" name="supl_mail[]" id="supl_mail" class="form-control" required placeholder="Supplier Mail Id" autocomplete="off"></div></div> <div class="col-lg-3"><div class="form-group"><input type="email" name="cc_mail_id[]" id="cc_mail_id" class="form-control" value="" placeholder="CC" autocomplete="off"></div></div><div class="col-lg-3"><div class="form-group"><input type="email" name="bcc_mail_id[]" id="bcc_mail_id" class="form-control" value="" placeholder="BCC" autocomplete="off"></div></div><button id="addrem" class="btn btn-danger btn-xs remove_field" style="margin-top: 3px;">X</button></div>');

                

              }else{

                alert('Maximum '+max_fields+' groups are allowed.');

              }

              });

              $(wrapper).on("click",".remove_field", function(e){ //user click on remove text

                  e.preventDefault(); 
              $(this).parent('.append').remove(); x--;

              });

          });

</script>



    </head>

    <body>
<?php include("../../includes/loader.php"); ?>


      <div id="wrapper">

        <!-- Navigation -->

        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">        

			   <?php require_once('../../header.php'); // include Header Portion ?>

               

			   <?php require_once('../../menu.php'); // include Menu Portion ?>

              

        </nav>



            <div id="page-wrapper">

				          <div class="row">

                    <div class="col-lg-12">

                        <h5 class="page-header" style="color: brown;font-weight: bold;text-align: center;">RFQ Manual</h5>

                    </div>

                    <!-- /.col-lg-12 -->

                  </div>


                <!-- /.row -->

                <div class="row">

                <!-- Body Starts Here --> 

                   

		<span style="float:right;">

	

    <button onClick='javascript:location.href="mng_rfq.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>

		</span>	 	

				

				<?php 

          if(isset($msg_nw)) { echo "<b style=color:green;>".$msg_nw."</b>";echo "<br><br>"; }

          if(isset($message)) { echo "<b style=color:green;>".$message."</b>";echo "<br>"; }

        ?>

				<form name="form" method="POST" class="forms-sample">

        <fieldset>

          <legend><h5><b>Details:-</b></h5></legend> 
 <div class="col-lg-12">
   <div class="col-lg-4">
      <div class="form-group">
        <label>RFQ No</label>
            <?php
                $last_id_qry = mysqli_query($con,"SELECT `rfq_no` FROM `prj_rfq` order by `id` DESC limit 1;");
                $count = mysqli_num_rows($last_id_qry);

                if($count >= 1) {
                    $get_last_id = mysqli_fetch_object($last_id_qry);
                    $req_auto_id = $get_last_id->rfq_no+1;
                                } else {
                    $req_auto_id = 1;
                            }
            ?>                        

                            <input type="text" class="form-control" name="rfq_no" id="rfq_no" value="<?php echo $req_auto_id; ?>" readonly>
      </div>
  </div>
    <div class="col-lg-4">
      <div class="form-group">
        <label>RFQ Date</label>
          <input type="text" class="form-control" name="rfq_dt" id="rfq_dt" value="<?php echo date('Y-m-d'); ?>" readonly>
      </div>
    </div>
     <div class="col-lg-4">
        <div class="form-group">
            <label>Need By Date</label>
              <div class='input-group date' id='datetimepicker1'>
                    <input type="text" class="form-control" name="need_date" id="need_date" value="" placeholder="Need By Date">
                        <span class="input-group-addon">
                          <span class="glyphicon glyphicon-calendar"></span>
                        </span>
              </div>
        </div>
    </div>
</div>

 <div class="col-lg-12">
 <div class="col-lg-4">
                            <div class="form-group">
                                <label for="prj_type">Project Type</label>
                                <select name="prj_type" class="form-control" id="prj_type"  required="">
              
                                 <option value="">--Select--</option>  
                                            <?php $typ = "SELECT * from mstr_rate_rqst_type WHERE status= '1' ";
                $typqry = mysqli_query($con,$typ); 
                while ($typftch = mysqli_fetch_object($typqry)) { ?>
                    <?php echo "<option value='" .$typftch->id."'>" .$typftch->prj_type."</option>";
                  } ?>
                                                    

                           
                                     
                                </select>								
                            </div>
                        </div>
              <div class="col-lg-6">

              <div class="form-group">
                  <label for="prj_id">Project Name</label>
                  <select name="prj_id" id="prj_id" class="form-control">
				  
                    <option value="">Select Project Name</option>
                  
               
                    
                    
                </select>
            </div>
          </div>


  </div>

   <div class="col-lg-12">
              <div class="col-lg-6">

              <div class="form-group">
                  <label for="sup_loc">Supply Location</label>

                  <textarea class="form-control" name="sup_loc" id="sup_loc" placeholder="Supply Location"></textarea>
                  
            </div>
          </div>


  </div>
     <div class="col-lg-12">
          <div class="col-lg-6">

            <div class="form-group">
                  <label for="prjct_cntct_prsn_id">Contact Person</label>

                     <select name="prjct_cntct_prsn_id" id="prjct_cntct_prsn_id" class="form-control">
                    <option value="">--Select--</option>
                  <?php $sell = "SELECT * from mstr_emp WHERE status= '1' ORDER BY `fullname` ASC  ";
                $resl = mysqli_query($con,$sell); 
                while ($rowl = mysqli_fetch_object($resl)) { ?>
                    <?php echo "<option value='" . $rowl->id ."'>" . $rowl->fullname."</option>";
                  } ?>
                </select>
                  
            </div>
          </div>
          <div class="col-lg-6">

              <div class="form-group">
                  <label for="prjct_conact_no">Contact No.</label>

                  <input type="text" class="form-control" name="prjct_conact_no" id="prjct_conact_no" autocomplete="off" value=""  placeholder="Contact No." readonly>
                  
            </div>
          </div>

  </div>

<script type="text/javascript">
  
  $(document).ready(function(){
	  $("#prjct_cntct_prsn_id").change(function() {          
                var emp = $(this).val();                 
                if(emp != "") {
                  $.ajax({
                    url:"getmtrlpo.php",
                    data:{emp_id:emp},
                    type:'POST',
                    success:function(response) {
                      $("#prjct_conact_no").val(response);
                    }
                  });
                }
                else if(emp == ''){
                   $("#prjct_conact_no").val('');
                }
              });
	  $("#prj_type").change(function() { 
                
                var prjtype = $(this).val();
                if(prjtype != "") {					
                  $.ajax({
                    url:"bind_req_mnl_matrl.php",
                    data:{p_type:prjtype},
                    type:'POST',
                    success:function(response) {
                      var resp = $.trim(response);
                      $("#prj_id").html(resp);                       
                      $("#bind_mtrl").html('');

                    }
                  });
                }


              });
			  
$("#prj_id").change(function(){

var prj = $(this).val();
var prjtype = $('#prj_type').val();
if(prj != ''){

$.ajax({
   
   url:"bind_req_mnl_matrl.php",
   data:{prjj_id:prj,ptype:prjtype},
   type:"POST",
   beforeSend: function() {    
            $("#bind_mtrl").html('<h5 style="color:darkred;text-shadow: 20px;">Loading... Please Wait...</h5>');
        },

   success:function(response){

    var resp = $.trim(response);
     $("#bind_mtrl").html(resp);
   }


})

}
else{
$("#bind_mtrl").html('');
}

})

  })
</script>
  <div class="col-lg-12" id="bind_mtrl">


  </div>

        </fieldset>

        

        <fieldset>

          <div class="addSupplier" style="margin-top: 50px;">

            <div class="col-lg-12">

              <div class="col-lg-3">

                <div class="form-group">

                  <label for="supl_mail">Supplier Mail Id</label>

                  <input type="email" name="supl_mail[]" id="supl_mail" class="form-control" value="" placeholder="Supplier Mail Id" autocomplete="off">

                </div>

              </div>

              <div class="col-lg-3">

                <div class="form-group">

                  <label for="cc_mail_id">CC</label>

                  <input type="email" name="cc_mail_id[]" id="cc_mail_id" class="form-control" value="" placeholder="CC" autocomplete="off">

                </div>

              </div>
                    <div class="col-lg-3">

                <div class="form-group">

                  <label for="bcc_mail_id">BCC</label>

                  <input type="email" name="bcc_mail_id[]" id="bcc_mail_id" class="form-control" value="" placeholder="BCC" autocomplete="off">

                </div>

              </div>

              <button id="addrem" class="btn btn-primary btn-xs addv" style="margin-top: 25px;">+</button>

            </div>

          </div>

        </fieldset>



        <div class="col-lg-12">

          <div class="form-group">

            <input type="submit" name="mnlrfqsbmt" id="mnlrfqsbmt" value="SEND LINK" class="btn btn-success mr-2" style="float:right;">

          </div>

        </div>

        

        </form>



        

          </div>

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

</html>

