<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include_once("mpdf/mpdf/mpdf.php"); ?>
<?php
if(isset($_GET['id'])) // Fetch query w.r.t id 
{
$id = $_GET['id'];
$query= mysqli_query($con,"SELECT x.*, y.fullname as letr_by_nm,z.dept_name,p.organisation as o_nm,(select y.fullname from mstr_emp y WHERE y.id = x.dept_head) as dept_hd_nm,(select y.fullname from mstr_emp y WHERE y.id = x.signing_auth) as s_nme FROM ltr_rd_details x,mstr_emp y,hr_department z,prj_organisation p WHERE y.id = x.letter_by AND x.department = z.id and x.organisation=p.id  and x.status='1' and x.id=".$id);
 $fetch = mysqli_fetch_object($query);
}
 $mpdf = new mPDF('c',    // mode - default ''
 '',    // format - A4, for example, default ''
 11,     // font size - default 0
 'Times New Roman',    // default font family
 15,    // margin_left
 15,    // margin right
 16,    // margin top
 16,    // margin bottom
 9,     // margin header
 9,     // margin footer
 'P');  // L - landscape, P - portrait

// $mpdf=new mPDF('utf-8', 'A4', 0, '', 0, 0, 0, 0, 0, 'L');

 
// $stylesheet = file_get_contents('mpdf/mpdf/mpdf.css'); // external css
// $mpdf->WriteHTML($stylesheet,1);
//$mpdf->setFooter('{PAGENO}'); 
 
ob_start();
?>
                      <style>
  p {
    margin: 0 0 1px;
}
  </style>
       
                        <div class="col-lg-12">
                        <?php if($fetch->organisation == '1'){ ?>
                      <img src="letterhead_img/image_surya.png" height="300px" width="950px"></img>
                      
                  <?php } else if($fetch->organisation == '2'){?>
                           
                      <img src="letterhead_img/image_suryam.png" height="300px" width="950px"></img>
                      
                    <?php } ?>
                    </div> <br><br>

                     <table>
                      <tr>
                      <td width="100%" style="padding-left:4%">
                      <b>Ref No: <?php echo $fetch->letter_no; ?></b>
                      </td>
                      <td style="padding-right:4%">
                      <b>Date: <?php echo date("Y-m-d");?></b>
                      </td>
                      </tr>
                    </table>
                      <br><br>
                   <div class="col-lg-12" style="padding-left:4%;">
                    <div class="col-lg-6">              
                    <div class="form-group">
                      <b>To, </b><br>
                        <?php echo htmlspecialchars_decode($fetch->letter_to); ?><br>
                      <?php if($fetch->subject!= ""){ ?>
                       <label for="subject">Subject: </label>
                      <?php echo $fetch->subject;?><br><br>
                        <?php
                      }
                        ?>
                        <?php if($fetch->reference!= ""){ ?>
                       <label for="ref">Reference: </label>
                      <?php echo $fetch->reference; ?><br><br>
                        <?php
                      }
                        ?>
                         <?php if($fetch->kind_attention!= ""){ ?>
                       <label for="king_atten">Kind Attention: </label>
                      <?php echo $fetch->kind_attention; ?><br>
                        <?php
                      }
                        ?>
                                   
                       
                     <h4 style="padding-left:40%;"><b><u> <?php if($fetch->through_proper_channel!= ""){ ?>
                      <?php echo $fetch->through_proper_channel; ?><br>
                        <?php } ?></u></b></h4><br>
                    </div>
                        </div>
                     
                </div> 
               <div class="form-group" style="padding-left:4%;">             
               
               
                    <?php echo htmlspecialchars_decode($fetch->body); ?><br>
                
                       <?php echo $fetch->salutation; ?><br>
                       
                          For <?php echo $fetch->o_nm; ?>  <br><br><br>
                                    <?php echo $fetch->s_nme; ?><br>
                 <?php if($fetch->signature_type != 'Signing Authority'){ echo $fetch->signature_type; }?><br>
   
           
  <?php if ($fetch->signing_auth != '1' || $fetch->signing_auth != '42'){
  $s_v = $fetch->signing_auth;

$pos_qry = mysqli_query($con,"SELECT * FROM `hr_employee_service_register` WHERE `emp_name`='$s_v' ");

$pos_ft = mysqli_fetch_object($pos_qry);
 if($fetch->signature_type == 'Signing Authority'){ echo $pos_ft->position; }
 
                      
//echo $pos_ft->position;
}
?><br>

                      <?php if($fetch->cc!= ""){ ?>
                       <label for="cc">cc: </label>
                      <?php echo $fetch->cc;?><br>
                        <?php
                      }
                        ?>
                        <?php if($fetch->bcc!= ""){ ?>
                       <label for="bcc">bcc: </label>
                      <?php echo $fetch->bcc; ?>
                        <?php
                      }
                        ?>
                            </div>
                          
     
                 

                          
     
                 

 <?php
$html = ob_get_contents();
ob_end_clean();
//echo $html;
// send the captured HTML from the output buffer to the mPDF class for processing.

 $mpdf->WriteHTML(utf8_encode($html));
// D is for download, I is for browser output, F is for local save, S is to return as string.
$mpdf->Output($fetch->letter_category_type.'-'.date("Y-m-d").'.pdf', 'D'); 
//exit;
?> 