<?php
require_once('../auth.php');
require_once('../config.php');
if($_REQUEST['x'] != ''){
    $x = $_REQUEST['x'];
echo '<div class="p-3 append" id="append'.$x.'" style="border: 2px dashed black;margin-bottom: 10px;">
     <form name="form" method="post" id="form'.$x.'" class="forms-sample" enctype="multipart/form-data">
     <div class="form-row">
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                 <div class="form-group"><label>Tools</label><span class="required"> *</span><select name="hi_tools" id="hi_tools'.$x.'" class="form-control hi_tools">
                         <option value=""> Select Tools</option>';
                        $eq = "SELECT * FROM `hi_tomi_tools` WHERE `status`= '1' ";
                        $efq = mysqli_query($con, $eq);
                        while ($egq = mysqli_fetch_object($efq)) {
                          echo '<option value='.$egq->id.'>'.$egq->h_name.'</option> ';
                         }
                         echo '</select>
                     <div class="col-md-12 errortools  mt-2" id="" style="display:none;" align="center"><strong style="color:red;font-size: 14px;" class="etools"></strong></div>
                 </div>
             </div>
             <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                 <div class="form-group"><label> Project Name </label><span class="required"> *</span><select name="hi_pid" id="hi_pid'.$x.'" class="form-control hi_pid'.$x.'" onchange="subproject('.$x.')">
                         <option value=""> Select Project</option>';
                         $pq = "SELECT * FROM `prj_project` WHERE `status`= '1' ";
                                                                    $pfq = mysqli_query($con, $pq);
                                                                    while ($pgq = mysqli_fetch_object($pfq)) {
                    echo ' <option value="'.$pgq->id.'">'.$pgq->pname.'</option>' ;
                     }
                     echo ' </select>
                     <div class="col-md-12   mt-2" id="errorprj" style="display:none;" align="center"><strong style="color:red;font-size: 14px;" id="eprj"></strong></div>
                 </div>
             </div>
             <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                 <div class="form-group"><label for="spid">Sub Project Name</label><span class="required"> *</span><select name="hi_spid" id="hi_spid'.$x.'" class="form-control ">
                         <option value="">--Select Project First--</option>
                     </select>
                     <div class="col-md-12  mt-2" id="errorsprj" style="display:none;" align="center"><strong style="color:red;font-size: 14px;" id="esprj"></strong></div>
                 </div>
             </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                 <div class="form-group"><label> Select Raiser </label><span class="required"> *</span><select name="hi_raname" id="hi_raname'.$x.'" class="form-control hi_raname">
                         <option value=""> Select Raiser</option>';
                          $rpq = "SELECT * FROM `mstr_emp` WHERE `status`= '1' order by `fullname` ASC";
                        $rfq = mysqli_query($con, $rpq);
                        while ($rgq = mysqli_fetch_object($rfq)) {
                            echo '   <option value="'. $rgq->id.'">
                           '. $rgq->fullname.' ('. $rgq->designation.')</option>';
                            }
                            echo ' </select>
                     <div class="col-md-12  mt-2" id="errorra" style="display:none;" align="center"><strong style="color:red;font-size: 14px;" id="erai"></strong></div>
                 </div>
             </div>
             <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                 <div class="form-group"><label for="pname">Responsible Person</label><span class="required"> *</span><select class="js-example-basic-multiple form-control hi_rpname" name="hi_rpname[]" multiple="multiple" id="hi_rpname'.$x.'" required>';
                  $eq = "SELECT * FROM `mstr_emp` WHERE `status`= '1' order by `fullname` ASC";
                $efq = mysqli_query($con, $eq);
                while ($egq = mysqli_fetch_object($efq)) {
                    echo '<option value="'. $egq->id.'">'. $egq->fullname.' ('. $egq->designation.') </option>';
                     }
                     echo '</select>
                     <div class="col-md-12  mt-2" id="errorres" style="display:none;" align="center"><strong style="color:red;font-size: 14px;" id="eres"></strong></div>
                 </div>
             </div>
             <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                 <div class="form-group"><label>Priority</label><span class="required"> *</span>
                 <select name="hi_priority" class="form-control priority">
                         <option value="">Select Priority</option>
                         <option value="High">High</option>
                         <option value="Very_high"> Very High</option>
                         <option value="Medium">Medium</option>
                         <option value="Less">Less</option>
                         <option value="Very Less">Very Less</option>
                     </select>
                     <div class="col-md-12  mt-2" id="errorpri" style="display:none;" align="center"><strong style="color:red;font-size: 14px;" id="epri"></strong></div>
                 </div>
             </div>
             <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                 <div class="form-group"><label for="status">Attach Multiple File</label><input type="file" name="hi_file[]" value="" id="" class="form-control hi_file" multiple accept="application/pdf,application/vnd.ms-excel,application/msword,image/*,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" multiple><span style="color: #13168e;">( only pdf, exel, doc, jpeg, jpg, png format upto 20 mb files Supported. )</span>
                     <div class="col-md-12  mt-2" id="errorfile" style="display:none;" align="center"><strong style="color:red;font-size: 14px;" id="efile"></strong></div>
                 </div>
             </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                 <div class="form-group"><label for="status">Due Date</label><span class="required"> *</span><input type="text" name="hi_duedate" value="" id="" class="form-control datetimepicker1" placeholder="YYYY-MM-DD">
                     <div class="col-md-12  mt-2" id="errordate" style="display:none;" align="center"><strong style="color:red;font-size: 14px;" id="edate"></strong></div>
                 </div>
             </div>
             <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                <div class="form-group">
                   <label for="status">Source of Hitomi</label>
                   <input type="text" name="hi_srcofhitomi" value="" id="hi_srcofhitomi" class="form-control" placeholder="Enter From Where You Get the Hitomi..."  required>
                   <span style="color:#13168e;">(Example :- Telegram->Htomi)</span>
                   <div class="col-md-12" id="suberrorsrc" style="display:none;" align="center">
                      <strong style="color:red;font-size: 14px;" id="subesrc"></strong>
                   </div>
                </div>
             </div>
             <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                 <div class="form-group"><label for="tname">Description</label><span class="required"> *</span><textarea name="hi_desc" id="" class="form-control hi_desc" rows="1"></textarea>
                     <div class="col-md-12  mt-2" id="errordsc" style="display:none;" align="center"><strong style="color:red;font-size: 14px;" id="edsc"></strong></div>
                 </div>
             </div>
             <div class="col-lg-1 col-md-2 col-sm-2 col-xs-12">
                 <div class="form-group"><label for="tname">&nbsp</label><button class="btn btn-success btn-xs form-control addhitomi" id="addhitomi" onclick="validate('.$x.')" type="button">SUBMIT</button></div>
             </div>
             <div class="col-lg-1 col-md-2 col-sm-2 col-xs-12">
                 <div class="form-group"><label for="tname">&nbsp</label><button class="btn btn-danger btn-xs form-control remove_field" style="margin-top:3px;">DISCARD</button></div>
             </div>
         </div>
         </form>
 </div>';
        }
?>