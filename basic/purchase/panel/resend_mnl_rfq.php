<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); 
require_once('PHPMailer/PHPMailer_v5.1/class.phpmailer.php'); //library added in download source.?>
<?php
if(isset($_POST['resndlink'])){

$unique_id = $_GET['uniq_id'];
$rfq_no = $_GET['rfq_no'];
$created_on = date('Y-m-d H:i:s');
$cnt = count($_POST['supl_mail']);

for($i = 0; $i<$cnt; $i++){

        $supl_mail = $_POST['supl_mail'][$i];
         $cc_mail_id = $_POST['cc_mail_id'][$i];
        $bcc_mail_id = $_POST['bcc_mail_id'][$i];

        $new_query = mysqli_query($con,"INSERT INTO `prj_rfq_supl_mail`(`unique_id`, `supl_mail`, `cc_mail_id`, `bcc_mail_id`, `created_on`, `status`) VALUES ('$unique_id', '$supl_mail', '$cc_mail_id', '$bcc_mail_id', '$created_on', '1')");
}

$supml = count($_POST['supl_mail']);

        for($j=0;$j<$supml;$j++){

    
 $cc_mail_id = $_POST['cc_mail_id'][$j];
 $bcc_mail_id = $_POST['bcc_mail_id'][$j];
 $to = $_POST['supl_mail'][$j];



      $from = 'noreply@groupsurya.co.in'; // Constant

      $from_name = 'Surya International';

    

      $subject = 'Enquiry For Quotation';



      $msg = file_get_contents('rfq_mnl_mail.php');

      $msg = str_replace("[\]",'',$msg);



  

      $sender_name = $_SESSION['ERP_SESS_FULLNAME'];

      $msg = str_replace("#RFQNO",$rfq_no,$msg);

      $msg = str_replace("#UNIQUE",$unique_id,$msg);

      $msg = str_replace("#NAMES",$sender_name,$msg);

      //echo $j;

     

  
   echo smtpmailer($from,$to, $from_name ,$subject, $msg,$cc_mail_id,$bcc_mail_id);
   //$$newsmtp($from,$to, $from_name ,$subject, $msg,$cc_mail_id,$bcc_mail_id);

   } 
 }

    //$newsmtp =  'smtpmailer'.$j;

    //  echo $newsmtp;

    function smtpmailer($from,$to, $from_name, $subject, $msg,$cc_mail_id,$bcc_mail_id)

      {



          global $message;

          $mail = new PHPMailer();

          $mail->IsSMTP();

        //  $mail->SMTPDebug = 1;

          $mail->SMTPAuth = true;

    

          //$mail->SMTPSecure = 'ssl';

          $mail->Host = 'smtpout.secureserver.net';

          $mail->Port = 587;  // 465

          $mail->Username = 'noreply@groupsurya.co.in';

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
              echo "<script>alert('".$message."');window.close();window.opener.location.reload();</script>";


          }

          else

          {

              $message = 'Mail sent successfully!';

              //echo $message;
              echo "<script>alert('".$message."');window.close();window.opener.location.reload();</script>";
              return false;

          }

       



    };?>
   
 
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>Resend Quotation: Suryam Group</title>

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
        <script src="../../js/bootstrap.min.js"></script>
		
		<link rel="shortcut icon" href="images/favicon.png" />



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

        <div id="wrapper">


            <div id="page-wrapper" style="margin-left: 0;">
				<div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">Resend Quotation : </h4>
						
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
				
				
				

				<?php 
					if(isset($msg)) { echo "<b style=color:green;>".$msg."</b>";echo "<br>"; }
          if(isset($message)) { echo "<b style=color:green;>".$message."</b>";echo "<br>"; }
				?> 
			<form name="form" method="post" class="forms-sample">
				<fieldset> 
					<legend><h5><b>Basic:</b></h5></legend>

          <div class="addSupplier" style="margin-top: 50px;">

            <div class="col-lg-12">

              <div class="col-lg-3">

                <div class="form-group">

                  <label for="supl_mail">Supplier Mail Id</label>

                  <input type="email" name="supl_mail[]" id="supl_mail" class="form-control" value="" placeholder="Supplier Mail Id" autocomplete="off" required>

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

				<div class="col-lg-12" id="sbmfrm">
				   <input type="submit" name= "resndlink" id="resndlink" value="RESEND" class="btn btn-success mr-2" style="float:right;">
				</div>                              
			</form>
				<p style="padding-top:20px;">&nbsp;</p>
							
				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
       
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

		


    </body>
</html>
