<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include_once("mpdf/mpdf/mpdf.php"); ?>
<?php
if(isset($_GET['id'])) // Fetch query w.r.t id 
{
$id = $_GET['id'];
$query= mysqli_query($con,"SELECT x.*,y.*,z.fullname as lettr_to_nm,p.organisation as o_nm,q.lname,(select z.fullname from mstr_emp z WHERE z.id = x.signing_auth) as s_nme FROM ltr_details x,mstr_emp z,hr_employee_service_register y,prj_organisation p,hr_location q where x.letter_to=y.emp_name AND x.letter_to=z.id AND x.organisation=p.id AND q.id = y.location_id AND x.id=".$id);
 $fetch = mysqli_fetch_object($query);
}

?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">       

        <title>View Details : Suryam Group</title>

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
    
    <link rel="shortcut icon" href="images/favicon.png" />
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<script>
$(document).ready(function() { 
  startclock ();
})
</script>
<style>
  .ss{
    font-weight: bold;
    text-decoration: underline;

  }
  .p{
    font-size:20px;
  }
  </style>
    </head>

    <body>
        <div id="wrapper">
            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">     
               <?php require_once('../../header.php'); // include Header Portion ?>  
               <?php require_once('../../menu.php'); // include Menu Portion ?>  
            </nav>

            <div id="page-wrapper">
                 <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"></h4>
<!-- <span style="float:right;">
      <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
</span>  -->
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
  
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
     <span style="float:right;">
      <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>

</span> 
                <fieldset>
                  
                    <h4 style="padding-left:40%;"><b><u>APPOINTMENT LETTER</u></b></h4><br><br>    
                     
                    <div>
                       <label for="ref" style="padding-left:10%;">Ref No: </label>
                                  <?php echo $fetch->letter_no; ?>
                        <b style="padding-left:40%">Date: <?php echo date("Y-m-d");?></b>
                    </div>
                      
                      <br><br>
                   <div class="col-lg-12" style="padding-left:8%;">
                    <div class="col-lg-6">              
                    <div class="form-group">
                      <b>To, </b><br>
                                  <?php echo $fetch->lettr_to_nm; ?><br>
                      <label for="s/o">S/O: </label>
                                  <?php echo $fetch->father_name; ?><br>
                                   <?php echo $fetch->present_adss; ?><br>
                                   
                      <label for="email">Email: </label>
                                  <?php echo $fetch->mail_id; ?>
                    </div>
                        </div>
                     
                </div> 
              
                
   <div class="form-group" style="padding-left:10%;">             
Dear Sir./Mam, 
  <br><br>
    <?php 
$date=  $fetch->job_confrm_dt;
$str = strtotime($date);
$date = strtotime("+15 day", $str);
$after15days = date('Y-m-d', $date);
?> 
        
          With reference to your application and subsequent interview, we are pleased to inform you that you have been<br> appointed as <?php echo $fetch->position; ?> in our company at our <?php echo $fetch->lname; ?>&nbsp; location,with effect from <?php echo $after15days;?>on the following terms<br> and conditions:<br>

  <h6 class="ss">1.Salary Structure:</h6>
<p>Your Total Cost to the Company will be Rs.<?php echo $fetch->total_ctc;?>/- (Details as per the signed Annexure)</p>
<p><h6 class="ss">2.Probation of Service:</h6>
 You are required to serve a probationary period of 6 month after which your service will be confirmed subject<br> to satisfactory performance. The probationary period may be extended or shortened at the absolute discretion<br> of the Company. During the probationary period, the appointment may be terminated by either party giving 15<br> day notice in writing to the other party or on payment of 15 days salary in lieu of notice</p>

<p><h6 class="ss">3.Confirmation of Service :</h6>
  On completion of your probation period to the entire satisfaction of the Management, you will be confirmed on <br>the said post. In case your services are confirmed a written confirmation letter shall be issued, if a written <br>confirmation/extension is not issued within six month of joining shall means your service has been suo-moto<br> extended for indefinite period.</p>

 <p><h6 class="ss">4. Duties and responsibilities:</h6>
  You are required to perform the duties and responsibilities related to your position at any division,department or<br> section in the Company or within the Group of Companies, you will be deployed at.</p>

  <p><h6 class="ss">5.Annual leave/ Holidays:</h6>
   You are entitled to 18 days annual leave (CL) in addition to declared holidays.</p>

   <p><h6 class="ss">6.Transfer of Job :</h6>
    Your services are liable to transfer or deputation from time to time, as decided by Management, from one place<br> to another and/or from one department to another and/or one post to another and/or one office/unit/sister concern <br>to another whether existing today or may be set up in future in India or outside in which the Management has any <br>interest. Upon such transfer or deputation you will not be entitled to any extra salary or allowance. Further you will <br>be governed by the service conditions and rules and regulations of the company to which you are transferred.</p>

<p><h6 class="ss">7.Retirement:</h6>     
 All employees shall retire from services on attaining 58 years of age as per the records of the company. The,<br> Management, however, as its discretion may grant any extension on month to month basis or on such terms <br>as the Management may deem fit and consider necessary.</p>

       <p><h6 class="ss">8.Rules, regulations & confidentiality:</h6>
        "You shall at all times, devote your full attention and skill to the affairs of the Company and will endeavor<br> to your utmost ability to promote and advance the interests of the Company.<br>

&nbsp;&nbsp;&nbsp;&nbsp;<u><strong>Accordingly, you undertake that:</strong></u>
<ul style="list-style-type:disc">
<li>&nbsp; &nbsp;&nbsp; &nbsp;<u><b>Whole Time Employment:</b></u>You will under no circumstances make available your services to any<br>&undertaking, or have any interest directly or indirectly in any other undertaking or activity which might<br>interfere with the proper performance of your duties without first obtaining the written permission of the<br> Company;</li>
<li>&nbsp; &nbsp;&nbsp; &nbsp;<u><b>Secrecy:</b></u> you will not at any time during the continuance or after the termination of your services with <br>the Company irrespective of any reason for such termination, make use or disclose to any party either<br>for your own benefit or for the benefit of any party (individual, firm,company, any trade or business), the <br>affairs and confidential information of the Company or any of its related companies of which you have<br> knowledge or become aware during the course<br> of your service with the Company;</li>
<li>&nbsp; &nbsp;&nbsp; &nbsp;You will obey and comply with all reasonable orders and instructions given to you by the Company or its <br>authorized agents and observe all standing and other rules and/or regulations now in force or from time to <br>time approved by the Company.</li>
<li>&nbsp; &nbsp;&nbsp; &nbsp;You shall handle equipment or any property of the company which may be in your charge very carefully<br> and handover them in proper conditions whenever demanded. For any lose, damage cause to the company’s <br>property whilie it is in your possession, you shall have to fulfill the loss, if such damages or<br> loss to the property is caused due to your negligence.</li></ul></p>


<p><h6 class="ss">9.Termination of Service:</h6>
 "After confirmation of your employment, notice of termination of employment will be Thirty (30) days notice in writing<br> or Thirty (30) days salary in lieu of notice from either party.Notwithstanding the aforementioned, the Company shall <br>be entitled to terminate your employment without notice, indemnities and compensation in any of the following events:
 <ol type="I">
<li>    if you are, in the opinion of the Company, guilty of dishonesty, misconduct or negligence in the performance <br>of your duties;</li>
<li>  if you have been found to have committed a serious breach or continual material breach of any of  your <br>duties or obligations;</li>
<li>  if you are found to have made illegal monetary profit or received any gratitude or other rewards, in cash or in <br>kind, out of any of the Company’s affairs or any of its subsidiaries or related companies."</li></ol></p>


<p><h6 class="ss">10.Abandonement:</h6>
 Absence for eight consecutive days without prior express written permission of the Management or proceeding on <br>leave without prior sanction or over-stay of the sanctioned leave without first getting it sanctioned would mean that <br>you have abandoned your appointment on your own accord and in that event your name would be removed from<br> the rolls of the company without any reference to you.</p>
 
 <p><h6 class="ss">11.GENERAL:</h6>
 <table>
  <tr>
        <td width="100%" style="padding-left:70px;"> 
           a) You are expected to discharge your work responsibilities with a high degree of integrity, initiative,<br> efficiency and economic and to the satisfaction of the Management.<br><br>
            b)Your designation is subject to change depending upon work assign from time to time.<br><br>
            c)You shall intimate the management in writing within three days of any change in your residential <br>and postal address from time to time. A communication sent to you at your last known address<br> shall be deemed to be the valid service on you. You will also receive any communication when <br>delivered to you personally and shall sign the copy of the same in token of its having been received <br>by you.<br><br>
            d)Increments/ Promotions will be based on your performance, exigencies of the business and shall<br> be at the absolute discretion of the management and the same may not to be assumed as automatic.<br><br>
            e)You shall at all times observe utmost civility towards your superiors, fellow employees,customers and <br>persons having dealing with the company. You will not act or cause to act in a manner,which may bring<br> bad name to the company, or it’s Management or which may be prejudicial to its interest and image.<br><br>
            f)That on the termination of your services whatsoever the reason, the power of attorney, authorization letter<br> or any legal documents made in your favor will be deemed inoperative and you shall surrender the same to<br> the company for cancellation. If any employee commits default in respect to this condition, then the employee<br> will be charged with criminal breach of trust to the employer and cheating and he will be liable to punishment <br>and his guarantor may also be held liable in this connection.<br><br>
            g)Your appointment is subject to verification of character antecedence being found satisfactory as also correctness <br>of particulars supplied by you in your application for employment and/or personal particulars from and/or during interview.<br><br>
            h)It is understood and agreed that this employment offer is based on the personal details furnished by you <br>in your application. If at any time it is brought to the notice of the management that you had furnished<br> misleading or false personal details, your services will be summarily terminated.
          </td>
        </tr>
      </table>
   </p>     

      <?php echo $fetch->salutation; ?>.<br>
      Yours sincerely,   
      <br><br><br>
      <p style="width:100%;">

     
       For <?php echo $fetch->o_nm; ?><br><br> 
      <?php echo $fetch->s_nme; ?><br>
      
      </p> 
      <br><br>
      
      <p>Acceptance:<br><br>
      I ……………………………………..S/O or D/O…………………………..have carefully read and understood the terms and conditions stated<br> in the appointment letter and hereby confirm my acceptance of the same as ____________________. I undertake to abide by the same.</p> <br> 
        <p>Date:<br>
          Place:
          <p style="width:100%;padding-left:70%; margin:-4%;">Name & Signature</p>
        </p> 
        
     
                </fieldset>
                 
                     

                    </div>      
                 <!-- //Body Ends Here -->      
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
           <!--<?php //require_once('../../footer.php'); ?> -->
        </div>

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

    </body>
</html>