
<?php 
require_once('../../config.php'); 
require_once('../../auth.php'); 

$sessionid=$_SESSION['ERP_SESS_ID']; 
$today=date('Y-m-d');
$bill_followup_arr=array();
$i=0; 
$search_id = $_POST['search_id'];

if ( $_POST['tab_type']=='all' || $_POST['tab_type']=='today_followup' || $_POST['tab_type']=='overdue' ) 
{
    if($search_id!=''){
        $result = mysqli_query($con,"SELECT  bpr_ei.id, bpr_ei.project_id, bpr_ei.sp_id, bpr_ei.EI_inv_no AS inv, bpr_ei.followup_status, bpr_ei_dtl.dated, bpr_ei_dtl.unique_id, bpr_ei_dtl.ins_date, bpr_ei_dtl.collection_exe, bpr_ei_dtl.bill_type, 'EI' AS const_EP
            FROM prj_billprint_ei AS bpr_ei
            LEFT JOIN prj_billprint_ei_dtl AS bpr_ei_dtl ON bpr_ei.EI_inv_no=bpr_ei_dtl.EI_inv_no
            WHERE bpr_ei.approve_status='7' AND bpr_ei.EI_inv_no!='' AND bpr_ei_dtl.PI_inv_no='' AND bpr_ei.project_id=".$search_id."
            UNION
            SELECT bpr.id, bpr.project_id, bpr.sp_id, bpr.inv_no AS inv, bpr.followup_status, bpr.dated, bpr.unique_id, bpr.ins_date, bpr.collection_exe, bpr.bill_type, 'PI' AS const_EP 
            FROM prj_billprint AS bpr
            WHERE bpr.approve_status='7' AND bpr.inv_no!='' AND bpr.project_id=".$search_id." ");
    }else{
        $result = mysqli_query($con,"SELECT  bpr_ei.id, bpr_ei.project_id, bpr_ei.sp_id, bpr_ei.EI_inv_no AS inv, bpr_ei.followup_status, bpr_ei_dtl.dated, bpr_ei_dtl.unique_id, bpr_ei_dtl.ins_date, bpr_ei_dtl.collection_exe, bpr_ei_dtl.bill_type, 'EI' AS const_EP
            FROM prj_billprint_ei AS bpr_ei
            LEFT JOIN prj_billprint_ei_dtl AS bpr_ei_dtl ON bpr_ei.EI_inv_no=bpr_ei_dtl.EI_inv_no
            WHERE bpr_ei.approve_status='7' AND bpr_ei.EI_inv_no!='' AND bpr_ei_dtl.PI_inv_no=''
            UNION
            SELECT bpr.id, bpr.project_id, bpr.sp_id, bpr.inv_no AS inv, bpr.followup_status, bpr.dated, bpr.unique_id, bpr.ins_date, bpr.collection_exe, bpr.bill_type, 'PI' AS const_EP 
            FROM prj_billprint AS bpr
            WHERE bpr.approve_status='7' AND bpr.inv_no!='' ");
    }
    
}
    
if ( $_POST['tab_type']=='completed' ) 
{
    if($search_id!=''){
        $result = mysqli_query($con,"SELECT  bpr_ei.id, bpr_ei.project_id, bpr_ei.sp_id, bpr_ei.EI_inv_no AS inv, bpr_ei.followup_status, bpr_ei_dtl.dated, bpr_ei_dtl.unique_id, bpr_ei_dtl.ins_date, bpr_ei_dtl.collection_exe, bpr_ei_dtl.bill_type, 'EI' AS const_EP
            FROM prj_billprint_ei AS bpr_ei
            LEFT JOIN prj_billprint_ei_dtl AS bpr_ei_dtl ON bpr_ei.EI_inv_no=bpr_ei_dtl.EI_inv_no
            WHERE bpr_ei.approve_status='7' AND bpr_ei.EI_inv_no!=''AND bpr_ei_dtl.PI_inv_no='' AND bpr_ei.followup_status='1' AND bpr_ei.project_id=".$search_id."
            UNION
            SELECT bpr.id, bpr.project_id, bpr.sp_id, bpr.inv_no AS inv, bpr.followup_status, bpr.dated, bpr.unique_id, bpr.ins_date, bpr.collection_exe, bpr.bill_type, 'PI' AS const_EP 
            FROM prj_billprint AS bpr
            WHERE bpr.approve_status='7' AND bpr.inv_no!='' AND bpr.followup_status='1' AND bpr.project_id=".$search_id." ");
    }else{
        $result = mysqli_query($con,"SELECT  bpr_ei.id, bpr_ei.project_id, bpr_ei.sp_id, bpr_ei.EI_inv_no AS inv, bpr_ei.followup_status, bpr_ei_dtl.dated, bpr_ei_dtl.unique_id, bpr_ei_dtl.ins_date, bpr_ei_dtl.collection_exe, bpr_ei_dtl.bill_type, 'EI' AS const_EP
            FROM prj_billprint_ei AS bpr_ei
            LEFT JOIN prj_billprint_ei_dtl AS bpr_ei_dtl ON bpr_ei.EI_inv_no=bpr_ei_dtl.EI_inv_no
            WHERE bpr_ei.approve_status='7' AND bpr_ei.EI_inv_no!=''AND bpr_ei_dtl.PI_inv_no='' AND bpr_ei.followup_status='1' 
            UNION
            SELECT bpr.id, bpr.project_id, bpr.sp_id, bpr.inv_no AS inv, bpr.followup_status, bpr.dated, bpr.unique_id, bpr.ins_date, bpr.collection_exe, bpr.bill_type, 'PI' AS const_EP 
            FROM prj_billprint AS bpr
            WHERE bpr.approve_status='7' AND bpr.inv_no!='' AND bpr.followup_status='1' ");
    }
} 

if($result->num_rows > 0)
{
    while($fetch= mysqli_fetch_object( $result) )
    {
        // echo "<pre>"; print_r($fetch); echo "</pre>";
        $i++;

        $unique_id = $fetch->unique_id;

        $sql_pr = mysqli_query($con,"SELECT pname FROM prj_project WHERE id='".$fetch->project_id."' ");
        $fetch_project = mysqli_fetch_object($sql_pr);
        $prj_name = $fetch_project->pname;

        $sql_sub_pr = mysqli_query($con,"SELECT spname FROM prj_subproject WHERE id='".$fetch->sp_id."' ");
        $fetch_sub_project = mysqli_fetch_object($sql_sub_pr);
        $sub_prj_name = $fetch_sub_project->spname;

        $sql_coll = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='".$fetch->collection_exe."' ");
        $fetch_coll = mysqli_fetch_object($sql_coll);
        $coll_exe = $fetch_coll->fullname;


        $sql_followup = mysqli_query($con,"SELECT * FROM coll_bill_followup_clear WHERE  inv_no ='".$fetch->inv."' ORDER BY id DESC LIMIT 1");
        if( $sql_followup->num_rows>0 )
        {
            $fetch_followup = mysqli_fetch_object($sql_followup);
            $followup_date = $fetch_followup->followup_date;
        }
        else
        {
            $followup_first = mysqli_query($con,"SELECT * FROM coll_bill_followup WHERE  inv_no ='".$fetch->inv."' ");
            if ($followup_first->num_rows>0 ) {
                $fetch_followup_first = mysqli_fetch_object($followup_first);

                $followup_date = $fetch_followup_first->next_followup;
            }
            else{
                $followup_date = "-NA-";
            }            
        }

        if ( $fetch->const_EP=='PI' ) 
        {            

            $tot_WS_value = mysqli_query($con,"SELECT SUM(amount) AS sum_amt_WS FROM prj_amt_details WHERE unique_id='".$unique_id."' ");
            $fetch_tot_WS_val = mysqli_fetch_object($tot_WS_value);

            $WS_tval = ( $fetch_tot_WS_val->sum_amt_WS!='' )? $fetch_tot_WS_val->sum_amt_WS : 0 ;

            $tot_trl_value = mysqli_query($con,"SELECT SUM(amount) AS sum_amt_trl FROM prj_amt_trial_details AS amt_det_trl WHERE unique_id='".$unique_id."' ");
            $fetch_tot_trl_val = mysqli_fetch_object($tot_trl_value);

            $Trial_tval = ( $fetch_tot_trl_val->sum_amt_trl!='' )? $fetch_tot_trl_val->sum_amt_trl : 0 ;
           
            $total_val = $WS_tval + $Trial_tval;

            $check_complete = mysqli_query($con,"SELECT  PI_inv_no FROM prj_billprint_ei_dtl WHERE PI_inv_no='".$fetch->inv."' AND bill_type='PI' ");
            $fetch_complete = mysqli_fetch_object($check_complete);
            
            if ( $fetch_complete->PI_inv_no==$fetch->inv ) 
            {
                $complet_followup = 'Completed';
            }
            else
            {
                $print_complete = mysqli_query($con,"SELECT followup_status, inv_no FROM coll_bill_followup WHERE inv_no='".$fetch->inv."' ");
                $fetch_prnt_complete = mysqli_fetch_object($print_complete);

                if( isset($fetch_prnt_complete->inv_no) )
                {
                    $complet_followup = ($fetch_prnt_complete->followup_status=='1') ? "Completed" : '';
                }
                else
                {
                     $complet_followup = '';
                }
            }
        }

        if ( $fetch->const_EP=='EI' ) 
        {

            $tot_EI_value = mysqli_query($con,"SELECT tot_EI_amnt  FROM prj_billprint_ei WHERE EI_inv_no='".$fetch->inv."' ");
            $fetch_tot_EI_val = mysqli_fetch_object($tot_EI_value);
            $total_val = $fetch_tot_EI_val->tot_EI_amnt;

            $check_direct_EI = mysqli_query($con,"SELECT PI_inv_no, bill_type  FROM prj_billprint_ei_dtl WHERE EI_inv_no='".$fetch->inv."' ");
            $fetch_direct_EI = mysqli_fetch_object($check_direct_EI);

            $print_complete = mysqli_query($con,"SELECT followup_status, inv_no FROM coll_bill_followup WHERE inv_no='".$fetch->inv."' ");
            $fetch_prnt_complete = mysqli_fetch_object($print_complete);

            if( isset($fetch_prnt_complete->inv_no) )
            {
                $complet_followup = ($fetch_prnt_complete->followup_status=='1') ? "Completed" : '';
            }
            else
            {
                 $complet_followup = '';
            }
        }


        $f_access_emp=mysqli_query($con,"SELECT y.id as empID, y.fullname as name FROM hr_employee_service_register x, mstr_emp y,hr_department z,hr_location a WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id=z.id AND x.department_id='8' AND a.loc_type='office' UNION (SELECT y.id as empID, x.emp_name as name FROM hr_employee_service_register x, mstr_emp y,hr_department z,hr_location a WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id=z.id AND x.department_id='8')");
              
        if(mysqli_num_rows($f_access_emp)){
            $f_access_emp_array=array();
            while($f_access_emp_row=mysqli_fetch_object($f_access_emp)){
                $f_access_emp_array[]=$f_access_emp_row->empID;
            }
        }
        else{
            $f_access_emp_array=array();
        }



        if ($_POST['tab_type']=='today_followup') 
        {
            if( ($followup_date=="-NA-" || $followup_date==$today) && $complet_followup=='')
            {
                ?>
                <tr>
                    <!-- <td><?= $i ?></td> -->
                    <td><?= $fetch->dated ?></td>
                    <td><?= $fetch->inv ?></td>
                    <td><?= $fetch->ins_date ?></td>
                    <td><?= $fetch->const_EP ?></td>
                    <td><?= $followup_date; ?></td>
                    <td><?= number_format($total_val,2) ?></td>
                    <td><?= $prj_name ?></td>
                    <td><?= $sub_prj_name ?></td>
                    <td><?= $coll_exe ?></td>
                    <td>
                        <button data-target="#follow_up<?= str_replace(array('/', ' '), array('-', ''), $fetch->inv);?>" data-toggle="collapse" class="btn btn-success btn-xs">Follow Up</button>
                    </td>
                </tr>
                <tr class="collapse" id="follow_up<?= str_replace(array('/', ' '), array('-', ''), $fetch->inv);?>">
                    <td colspan="13" style="border: 3px double darkred;">

                        <div class="row" >

                            <div class="col-lg-12" >
                                <h4 style="text-align:center; text-decoration: underline;">Bill Followup for : <b><?= $fetch->inv ?></b></h4>
                                <?php
                                $sql_tbl = mysqli_query($con,"SELECT * FROM coll_bill_followup WHERE inv_no='".$fetch->inv."' ORDER BY id ASC");
                                if ($sql_tbl->num_rows<=0 && $complet_followup!='Completed') 
                                {
                                    ?>
                                    <form method="POST" name="bill_followup">

                                        <input type="hidden" name="bill_type" value="<?php echo $fetch->const_EP; ?>">
                                        <input type="hidden" name="inv_no" value="<?php echo $fetch->inv; ?>">
                                        <input type="hidden" name="bill_approve_id" value="<?php echo $fetch->id; ?>"> 

                                        <div class="form-group col-lg-3">
                                            <label for="lc">LOCATION</label>
                                            <select name="location" id="location<?php echo $fetch->inv; ?>" class="form-control" required>
                                                <option value="">Choose Location</option>
                                                <?php
                                                $sql_location = mysqli_query($con,"SELECT x.jccflow_match_id, y.jccflowdept, y.id 
                                                        FROM coll_jccflow AS x
                                                        LEFT JOIN coll_jccflowdept AS y ON x.jccflow_match_id=y.jccflow_match_id
                                                        WHERE x.pid='".$fetch->project_id."' AND x.spid='".$fetch->sp_id."' ");
                                                while($fetch_location = mysqli_fetch_object($sql_location))
                                                {
                                                    if($fetch_location->jccflowdept!=""){
                                                    $master_type_dtls_sql=mysqli_query($con,"SELECT * FROM master_type_dtls WHERE id='$fetch_location->jccflowdept' AND parent_id='1'");
                                                    if(mysqli_num_rows($master_type_dtls_sql)>0){
                                                    $jccflowloc_row=mysqli_fetch_object($master_type_dtls_sql);
                                                    $mstr_type_value=$jccflowloc_row->mstr_type_value;
                                                    }
                                                }else{
                                                    $mstr_type_value="";
                                                }
                                                ?>
                                                    <option value="<?php echo $fetch_location->id;?>"><?php echo $mstr_type_value;?></option>
                                                <?php 
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        
                                        <div class="form-group col-lg-3">
                                            <label for="fa">FILE ARRIVAL</label>                           
                                            <input type="date" class="form-control" name="file_arrival" id="file_arrival<?php echo $fetch->inv; ?>" min="2000-01-02" required>
                                        </div>   

                                        <div class="form-group col-lg-3">
                                            <input type="submit" name="sbmtenqry" id="sbmtenqry" value="Submit" class="btn btn-success mr-2" style="margin-top:5px;">
                                        </div>
                                    </form>   
                                    <?php
                                }
                                ?>                 
                            </div>                    
                            <div class="col-lg-12">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>SL.NO</th>
                                            <th>DATE</th>
                                            <th>LOCATION</th>
                                            <th>FILE ARRIVAL</th>
                                            <th>NEXT FOLLOWUP</th>
                                            <th>FILE CLEAR</th>
                                            <th>AGEING</th>
                                            <th>FOLLOW UP</th>
                                            <th>
                                                <button data-target="#close<?php echo $fetch->id;?>" data-toggle="collapse" class="btn btn-danger btn-xs">Close</button>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody class="collapse in" id="close<?php echo $fetch->id; ?>">
                                        <?php
                                        $j=0;
                                        
                                        while($fetch_tbl = mysqli_fetch_object($sql_tbl))
                                        {
                                            $j++;                                        
                                            ?>
                                            <tr>
                                                <td><?php echo $j;?></td>
                                                <td><?php echo $fetch_tbl->tdate;?></td>
                                                <td>
                                                    <?php 
                                                    $sql_loc = mysqli_query($con,"SELECT jccflowdept FROM coll_jccflowdept WHERE id='".$fetch_tbl->location."' ");
                                                    $fetch_loc = mysqli_fetch_object($sql_loc);
                                                    if($fetch_loc->jccflowdept!=""){
                                                    $master_type_dtls_sql=mysqli_query($con,"SELECT * FROM master_type_dtls WHERE id='$fetch_loc->jccflowdept' AND parent_id='1'");
                                                    if(mysqli_num_rows($master_type_dtls_sql)>0){
                                                    $jccflowloc_row=mysqli_fetch_object($master_type_dtls_sql);
                                                    $mstr_type_value=$jccflowloc_row->mstr_type_value;
                                                    }
                                                    }else{
                                                        $mstr_type_value="";
                                                    }
                                                    echo $mstr_type_value;
                                                    ?>                                        
                                                </td>
                                                <td><?php echo $fetch_tbl->arrival_date;?></td>  
                                                <td>
                                                    <?php 
                                                    if ( $fetch_tbl->next_followup=='0000-00-00' ) 
                                                    {
                                                        $next_followup = "-NA-";
                                                    }
                                                    else
                                                    {
                                                        $next_followup = $fetch_tbl->next_followup;
                                                    }
                                                    echo $next_followup;
                                                    ?>                                                
                                                </td>                                  
                                                <td>
                                                    <?php 
                                                    $sql_clear_date = mysqli_query($con,"SELECT clear_date FROM coll_bill_followup_clear WHERE inv_no='".$fetch->inv."' AND followup_id='".$fetch_tbl->id."' ORDER BY id DESC LIMIT 1");
                                                    $fetch_clear_dates = mysqli_fetch_object($sql_clear_date);
                                                    
                                                    if(isset($fetch_clear_dates->clear_date ))
                                                    {
                                                        if ($fetch_clear_dates->clear_date!='0000-00-00') 
                                                        {
                                                            echo $clr=$fetch_clear_dates->clear_date;
                                                        }
                                                        else
                                                        {
                                                            echo "NOT CLEAR";
                                                        }                                                                    
                                                    }
                                                    else
                                                    {
                                                        echo "NOT CLEAR";
                                                    }                                                                                     
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php
                                                    $sql_date = mysqli_query($con,"SELECT arrival_date,tdate FROM coll_bill_followup WHERE inv_no='".$fetch->inv."' AND id='".$fetch_tbl->id."' ORDER BY id DESC LIMIT 1");
                                                    $fetch_dates = mysqli_fetch_object($sql_date);
                                                    $arv = $fetch_dates->arrival_date;
                                                    $today = $fetch_dates->tdate; 

                                                    if (isset($clr)) 
                                                    {
                                                        $datetime1 = date_create($arv); 
                                                        $datetime2 = date_create($clr); 
                                                        $interval = date_diff($datetime1, $datetime2); 
                                                        echo $interval->format('%a days'); 
                                                    }
                                                    else
                                                    {                                          
                                                        $datetime1 = date_create($arv); 
                                                        $datetime2 = date_create($today); 
                                                        $interval = date_diff($datetime1, $datetime2); 
                                                        echo $interval->format('%a days'); 
                                                    }
                                                    ?>                                             
                                                </td>
                                                <td>
                                                    <?php                                        
                                                    if ( isset($fetch_clear_dates->clear_date) ) 
                                                    {
                                                        if ($fetch_clear_dates->clear_date!='0000-00-00')
                                                        {
                                                        ?>
                                                            <b style="color: green;">CLEARED</b>
                                                            <button  data-target="#view<?php echo $fetch_tbl->id;?>" data-toggle="collapse" class="btn btn-warning btn-xs">View</button>
                                                        <?php
                                                        } 
                                                        else
                                                        {
                                                            ?>
                                                            <button data-target=".multi-collapse<?php echo $fetch_tbl->id;?>" data-toggle="collapse" class="btn btn-primary btn-xs">Follow Up</button>
                                                            <?php 
                                                        }
                                                    }
                                                    else
                                                    {
                                                        ?>
                                                        <button data-target=".multi-collapse<?php echo $fetch_tbl->id;?>" data-toggle="collapse" class="btn btn-primary btn-xs">Follow Up</button>
                                                        <?php 
                                                    } 
                                                    ?>                                    
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="13">

                                                    <div class="row">
                                                        <?php 
                                                        if ( $sessionid==74 || in_array($sessionid, $f_access_emp_array) || $sessionid==$fetch->collection_exe ) {               
                                                            ?>
                                                            <div class="col-lg-12 collapse multi-collapse<?php echo $fetch_tbl->id;?>" id="inner_follow_up<?php echo $fetch_tbl->id;?>">
                                                                <form method="POST" id="showdetails<?php echo $fetch_tbl->id;?>">

                                                                    <input type="hidden" name="followup_id" value="<?php echo $fetch_tbl->id;?>">
                                                                    <input type="hidden" name="EP_inv_no" value="<?php echo $fetch->inv;?>">

                                                                    <div class="col-lg-12"> 
                                                                        <div class="col-lg-2 form-group">
                                                                            <label for="fc">STATUS</label>
                                                                            <select name="status" class="form-control" id="status_<?= $fetch_tbl->id;?>" onChange="load_html(<?= $fetch_tbl->id;?>,this.value);">
                                                                                <option value="">--SELECT STATUS--</option>
                                                                                <option value="followup_date">FOLLOW UP</option>
                                                                                <option value="clear_date">CLEAR</option>
                                                                               
                                                                            </select>
                                                                        </div>                                               
                                                                        <div class="col-lg-3 form-group">
                                                                            <label for="fc">NEXT FOLLOWUP / CLEAR</label>
                                                                            <input type="date" class="form-control" name="follow_clear" id="todayfollow_clear<?= $fetch_tbl->id;?>" min="<?= date('Y-m-d')?>">
                                                                        </div>                                                                    
                                                                        <div class="col-lg-2 form-group">
                                                                            <label for="fc">REMARK</label>
                                                                            <textarea id="remark<?= $fetch_tbl->id;?>" name="remark" class="form-control"></textarea>
                                                                        </div>      
                                                                        <div class="col-lg-2 form-group">
                                                                            <label for="fc">ACTION TAKEN</label>
                                                                            <textarea id="action_taken<?= $fetch_tbl->id;?>" name="action_taken" class="form-control"></textarea>
                                                                        </div> 
                                                                        <div class="col-lg-2 form-group next_followup_div<?= $fetch_tbl->id;?>" style="display: none;">
                                                                            <input type="hidden" name="bill_type" value="<?php echo $fetch->const_EP; ?>">
                                                                            <input type="hidden" name="inv_no" value="<?php echo $fetch->inv; ?>">
                                                                            <input type="hidden" name="bill_approve_id" value="<?php echo $fetch->id; ?>">  

                                                                            <label for="fc">LOCATION</label> 
                                                                            <select name="location" id="location<?php echo $fetch->inv; ?>" class="form-control" >
                                                                                <option value="">Choose Location</option>
                                                                                <?php
                                                                                $sql_location = mysqli_query($con,"SELECT x.jccflow_match_id, y.jccflowdept, y.id 
                                                                                        FROM coll_jccflow AS x
                                                                                        LEFT JOIN coll_jccflowdept AS y ON x.jccflow_match_id=y.jccflow_match_id
                                                                                        WHERE x.pid='".$fetch->project_id."' AND x.spid='".$fetch->sp_id."' ");
                                                                                while($fetch_location = mysqli_fetch_object($sql_location))
                                                                                {
                                                                                    if($fetch_location->jccflowdept!=""){
                                                                                        $master_type_dtls_sql=mysqli_query($con,"SELECT * FROM master_type_dtls WHERE id='$fetch_location->jccflowdept' AND parent_id='1'");
                                                                                        if(mysqli_num_rows($master_type_dtls_sql)>0){
                                                                                        $jccflowloc_row=mysqli_fetch_object($master_type_dtls_sql);
                                                                                        $mstr_type_value=$jccflowloc_row->mstr_type_value;
                                                                                        }
                                                                                    }else{
                                                                                        $mstr_type_value="";
                                                                                    }
                                                                                    ?>
                                                                                    <option value="<?php echo $fetch_location->id;?>"><?php echo $mstr_type_value;?></option>
                                                                                    <?php 
                                                                                }
                                                                                ?>
                                                                            </select> 
                                                                        </div>
                                                                        <div class="col-lg-1 form-group">
                                                                            <input type="submit" name="insert" id="insert<?= $fetch_tbl->id;?>" value="Submit" class="btn btn-success mr-2" style="margin-top:5px;">
                                                                        </div>                                                   
                                                                    </div>                                                
                                                                </form>
                                                            </div>
                                                            <?php 
                                                        }
                                                        ?>
                                                        <div class="col-lg-12 collapse multi-collapse<?php echo $fetch_tbl->id;?>" id="view<?= $fetch_tbl->id;?>">
                                                            <table class="table table-striped" style="border: 3px double cadetblue;">
                                                                <tr>
                                                                    <th>SL. No</th>
                                                                    <th>FOLLOWUP DATE</th>
                                                                    <th>CLEAR DATE</th>
                                                                    <th>REAMRK</th>
                                                                    <th>ACTION TAKEN</th>
                                                                </tr>
                                                                
                                                                <?php
                                                                $sql_fetch_clear = mysqli_query($con,"SELECT * FROM coll_bill_followup_clear WHERE followup_id= '$fetch_tbl->id' ORDER BY id ASC");
                                                                $e = 1;
                                                                while($fetch_clear_tbl = mysqli_fetch_object($sql_fetch_clear))
                                                                {
                                                                    $clear_date = ($fetch_clear_tbl->clear_date=='') ? "NOT CLEAR" : $fetch_clear_tbl->clear_date;
                                                                    ?>
                                                                    <tr>
                                                                        <td><?php echo $e;?></td>
                                                                        <td><?php echo $fetch_clear_tbl->followup_date;?></td>
                                                                        <td><?php echo $clear_date;?></td>
                                                                        <td><?php echo $fetch_clear_tbl->remark;?></td>
                                                                        <td><?php echo $fetch_clear_tbl->action_taken;?></td>   
                                                                    </tr>
                                                                    <?php 
                                                                    $e++; 
                                                                }
                                                                ?>
                                                            </table>
                                                        </div>
                                                    </div>

                                                </td>
                                            </tr>
                                            <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>  

                        </div>

                    </td>
                </tr>
                <?php
            }
        }
        else if( $_POST['tab_type']=='overdue' )
        {
            if($followup_date!="-NA-" && $followup_date<$today && $complet_followup=='')
            {
                ?>
                <tr>
                    <!-- <td><?= $i ?></td> -->
                    <td><?= $fetch->dated ?></td>
                    <td><?= $fetch->inv ?></td>
                    <td><?= $fetch->ins_date ?></td>
                    <td><?= $fetch->const_EP ?></td>
                    <td><?= $followup_date; ?></td>
                    <td><?= number_format($total_val,2) ?></td>
                    <td><?= $prj_name?></td>
                    <td><?= $sub_prj_name ?></td>
                    <td><?=$coll_exe?></td>
                    <td>
                        <button data-target="#follow_up<?= str_replace(array('/', ' '), array('-', ''), $fetch->inv);?>" data-toggle="collapse" class="btn btn-success btn-xs">Follow Up</button>            
                    </td>
                </tr>
                <tr class="collapse" id="follow_up<?= str_replace(array('/', ' '), array('-', ''), $fetch->inv);?>">
                    <td colspan="13" style="border: 3px double darkred;">

                        <div class="row" >

                            <div class="col-lg-12" >
                                <h4 style="text-align:center; text-decoration: underline;">Bill Followup for : <b><?= $fetch->inv ?></b></h4>
                                <?php
                                $sql_tbl = mysqli_query($con,"SELECT * FROM coll_bill_followup WHERE inv_no='".$fetch->inv."' ORDER BY id ASC");
                                if ($sql_tbl->num_rows<=0 && $complet_followup!='Completed') 
                                {
                                    ?>
                                    <form method="POST" name="bill_followup">

                                        <input type="hidden" name="bill_type" value="<?php echo $fetch->const_EP; ?>">
                                        <input type="hidden" name="inv_no" value="<?php echo $fetch->inv; ?>">
                                        <input type="hidden" name="bill_approve_id" value="<?php echo $fetch->id; ?>"> 

                                        <div class="form-group col-lg-3">
                                            <label for="lc">LOCATION</label>
                                            <select name="location" id="location<?php echo $fetch->inv; ?>" class="form-control" required>
                                                <option value="">Choose Location</option>
                                                <?php
                                                $sql_location = mysqli_query($con,"SELECT x.jccflow_match_id, y.jccflowdept, y.id 
                                                        FROM coll_jccflow AS x
                                                        LEFT JOIN coll_jccflowdept AS y ON x.jccflow_match_id=y.jccflow_match_id
                                                        WHERE x.pid='".$fetch->project_id."' AND x.spid='".$fetch->sp_id."' ");
                                                while($fetch_location = mysqli_fetch_object($sql_location))
                                                {
                                                if($fetch_location->jccflowdept!=""){
                                                    $master_type_dtls_sql=mysqli_query($con,"SELECT * FROM master_type_dtls WHERE id='$fetch_location->jccflowdept' AND parent_id='1'");
                                                    if(mysqli_num_rows($master_type_dtls_sql)>0){
                                                    $jccflowloc_row=mysqli_fetch_object($master_type_dtls_sql);
                                                    $mstr_type_value=$jccflowloc_row->mstr_type_value;
                                                    }
                                                }else{
                                                    $mstr_type_value="";
                                                }
                                                ?>
                                                    <option value="<?php echo $fetch_location->id;?>"><?php echo $mstr_type_value;?></option>
                                                <?php 
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        
                                        <div class="form-group col-lg-3">
                                            <label for="fa">FILE ARRIVAL</label>                           
                                            <input type="date" class="form-control" name="file_arrival" id="file_arrival<?php echo $fetch->inv; ?>" min="2000-01-02" required>
                                        </div>   

                                        <div class="form-group col-lg-3">
                                            <input type="submit" name="sbmtenqry" id="sbmtenqry" value="Submit" class="btn btn-success mr-2" style="margin-top:5px;">
                                        </div>
                                    </form>   
                                    <?php
                                }
                                ?>                 
                            </div>                    
                            <div class="col-lg-12">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>SL.NO</th>
                                            <th>DATE</th>
                                            <th>LOCATION</th>
                                            <th>FILE ARRIVAL</th>
                                            <th>NEXT FOLLOWUP</th>
                                            <th>FILE CLEAR</th>
                                            <th>AGEING</th>
                                            <th>FOLLOW UP</th>
                                            <th>
                                                <button data-target="#close<?php echo $fetch->id;?>" data-toggle="collapse" class="btn btn-danger btn-xs">Close</button>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody class="collapse in" id="close<?php echo $fetch->id; ?>">
                                        <?php
                                        $j=0;
                                        
                                        while($fetch_tbl = mysqli_fetch_object($sql_tbl))
                                        {
                                            $j++;                                        
                                            ?>
                                            <tr>
                                                <td><?php echo $j;?></td>
                                                <td><?php echo $fetch_tbl->tdate;?></td>
                                                <td>
                                                    <?php 
                                                    $sql_loc = mysqli_query($con,"SELECT jccflowdept FROM coll_jccflowdept WHERE id='".$fetch_tbl->location."' ");
                                                    $fetch_loc = mysqli_fetch_object($sql_loc);
                                                    if($fetch_loc->jccflowdept!=""){
                                                    $master_type_dtls_sql=mysqli_query($con,"SELECT * FROM master_type_dtls WHERE id='$fetch_loc->jccflowdept' AND parent_id='1'");
                                                    if(mysqli_num_rows($master_type_dtls_sql)>0){
                                                    $jccflowloc_row=mysqli_fetch_object($master_type_dtls_sql);
                                                    $mstr_type_value=$jccflowloc_row->mstr_type_value;
                                                    }
                                                    }else{
                                                        $mstr_type_value="";
                                                    }
                                                    echo $mstr_type_value;
                                                    ?>                                        
                                                </td>
                                                <td><?php echo $fetch_tbl->arrival_date;?></td>  
                                                <td>
                                                    <?php 
                                                    if ( $fetch_tbl->next_followup=='0000-00-00' ) 
                                                    {
                                                        $next_followup = "-NA-";
                                                    }
                                                    else
                                                    {
                                                        $next_followup = $fetch_tbl->next_followup;
                                                    }
                                                    echo $next_followup;
                                                    ?>                                                
                                                </td>                                  
                                                <td>
                                                    <?php 
                                                    $sql_clear_date = mysqli_query($con,"SELECT clear_date FROM coll_bill_followup_clear WHERE inv_no='".$fetch->inv."' AND followup_id='".$fetch_tbl->id."' ORDER BY id DESC LIMIT 1");
                                                    $fetch_clear_dates = mysqli_fetch_object($sql_clear_date);
                                                   
                                                    if(isset($fetch_clear_dates->clear_date ))
                                                    {
                                                        if ($fetch_clear_dates->clear_date!='0000-00-00') 
                                                        {
                                                            echo $clr=$fetch_clear_dates->clear_date;
                                                        }
                                                        else
                                                        {
                                                            echo "NOT CLEAR";
                                                        }                                                                    
                                                    }
                                                    else
                                                    {
                                                        echo "NOT CLEAR";
                                                    }                                           
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php 
                                                    $sql_date = mysqli_query($con,"SELECT arrival_date,tdate FROM coll_bill_followup WHERE inv_no='".$fetch->inv."' AND id='".$fetch_tbl->id."' ORDER BY id DESC LIMIT 1");
                                                    $fetch_dates = mysqli_fetch_object($sql_date);
                                                    $arv = $fetch_dates->arrival_date;
                                                    $today = $fetch_dates->tdate;
                                                
                                                    if (isset($clr)) 
                                                    {
                                                        $datetime1 = date_create($arv); 
                                                        $datetime2 = date_create($clr); 
                                                        $interval = date_diff($datetime1, $datetime2); 
                                                        echo $interval->format('%a days'); 
                                                    }
                                                    else
                                                    {                                          
                                                        $datetime1 = date_create($arv); 
                                                        $datetime2 = date_create($today); 
                                                        $interval = date_diff($datetime1, $datetime2); 
                                                        echo $interval->format('%a days'); 
                                                    }
                                                    ?>                                             
                                                </td>
                                                <td>
                                                    <?php                                        
                                                    if ( isset($fetch_clear_dates->clear_date) ) 
                                                    {
                                                        if ($fetch_clear_dates->clear_date!='0000-00-00')
                                                        {
                                                        ?>
                                                            <b style="color: green;">CLEARED</b>
                                                            <button  data-target="#view<?php echo $fetch_tbl->id;?>" data-toggle="collapse" class="btn btn-warning btn-xs">View</button>
                                                        <?php
                                                        } 
                                                        else
                                                        {
                                                            ?>
                                                            <button data-target=".multi-collapse<?php echo $fetch_tbl->id;?>" data-toggle="collapse" class="btn btn-primary btn-xs">Follow Up</button>
                                                            <?php 
                                                        }
                                                    }
                                                    else
                                                    {
                                                        ?>
                                                        <button data-target=".multi-collapse<?php echo $fetch_tbl->id;?>" data-toggle="collapse" class="btn btn-primary btn-xs">Follow Up</button>
                                                        <?php 
                                                    } 
                                                    ?>                                    
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="13">

                                                    <div class="row">
                                                        <?php 
                                                        if ( $sessionid==74 || in_array($sessionid, $f_access_emp_array) || $sessionid==$fetch->collection_exe ) {               
                                                            ?>                 
                                                            <div class="col-lg-12 collapse multi-collapse<?php echo $fetch_tbl->id;?>" id="inner_follow_up<?php echo $fetch_tbl->id;?>">
                                                                <form method="POST" id="showdetails<?php echo $fetch_tbl->id;?>">

                                                                    <input type="hidden" name="followup_id" value="<?php echo $fetch_tbl->id;?>">
                                                                    <input type="hidden" name="EP_inv_no" value="<?php echo $fetch->inv;?>">

                                                                    <div class="col-lg-12"> 
                                                                        <div class="col-lg-2 form-group">
                                                                            <label for="fc">STATUS</label>
                                                                            <select name="status" class="form-control" id="status_<?= $fetch_tbl->id;?>" onChange="load_html(<?= $fetch_tbl->id;?>,this.value);">
                                                                                <option value="">--SELECT STATUS--</option>
                                                                                <option value="followup_date">FOLLOW UP</option>
                                                                                <option value="clear_date">CLEAR</option>
                                                                                
                                                                            </select>
                                                                        </div>                                               
                                                                        <div class="col-lg-3 form-group">
                                                                            <label for="fc">NEXT FOLLOWUP / CLEAR</label>
                                                                            <input type="date" class="form-control" name="follow_clear" id="follow_clear<?= $fetch_tbl->id;?>" min="<?= date('Y-m-d')?>">
                                                                        </div>                                                                    
                                                                        <div class="col-lg-2 form-group">
                                                                            <label for="fc">REMARK</label>
                                                                            <textarea id="remark<?= $fetch_tbl->id;?>" name="remark" class="form-control"></textarea>
                                                                        </div>      
                                                                        <div class="col-lg-2 form-group">
                                                                            <label for="fc">ACTION TAKEN</label>
                                                                            <textarea id="action_taken<?= $fetch_tbl->id;?>" name="action_taken" class="form-control"></textarea>
                                                                        </div> 
                                                                        <div class="col-lg-2 form-group next_followup_div<?= $fetch_tbl->id;?>" style="display: none;">
                                                                            <input type="hidden" name="bill_type" value="<?php echo $fetch->const_EP; ?>">
                                                                            <input type="hidden" name="inv_no" value="<?php echo $fetch->inv; ?>">
                                                                            <input type="hidden" name="bill_approve_id" value="<?php echo $fetch->id; ?>">  

                                                                            <label for="fc">LOCATION</label> 
                                                                            <select name="location" id="location<?php echo $fetch->inv; ?>" class="form-control" >
                                                                                <option value="">Choose Location</option>
                                                                                <?php
                                                                                $sql_location = mysqli_query($con,"SELECT x.jccflow_match_id, y.jccflowdept, y.id 
                                                                                        FROM coll_jccflow AS x
                                                                                        LEFT JOIN coll_jccflowdept AS y ON x.jccflow_match_id=y.jccflow_match_id
                                                                                        WHERE x.pid='".$fetch->project_id."' AND x.spid='".$fetch->sp_id."' ");
                                                                                while($fetch_location = mysqli_fetch_object($sql_location))
                                                                                {
                                                                                    if($fetch_location->jccflowdept!=""){
                                                                                        $master_type_dtls_sql=mysqli_query($con,"SELECT * FROM master_type_dtls WHERE id='$fetch_location->jccflowdept' AND parent_id='1'");
                                                                                        if(mysqli_num_rows($master_type_dtls_sql)>0){
                                                                                        $jccflowloc_row=mysqli_fetch_object($master_type_dtls_sql);
                                                                                        $mstr_type_value=$jccflowloc_row->mstr_type_value;
                                                                                        }
                                                                                    }else{
                                                                                        $mstr_type_value="";
                                                                                    }
                                                                                    ?>
                                                                                    <option value="<?php echo $fetch_location->id;?>"><?php echo $mstr_type_value;?></option>
                                                                                    <?php 
                                                                                }
                                                                                ?>
                                                                            </select> 
                                                                        </div>
                                                                        <div class="col-lg-1 form-group">
                                                                            <input type="submit" name="insert" id="insert<?= $fetch_tbl->id;?>" value="Submit" class="btn btn-success mr-2" style="margin-top:5px;">
                                                                        </div>                                                   
                                                                    </div>                                                
                                                                </form>
                                                            </div>
                                                            <?php 
                                                            }
                                                        ?>
                                                        <div class="col-lg-12 collapse multi-collapse<?php echo $fetch_tbl->id;?>" id="view<?= $fetch_tbl->id;?>">
                                                            <table class="table table-striped" style="border: 3px double cadetblue;">
                                                                <tr>
                                                                    <th>SL. No</th>
                                                                    <th>FOLLOWUP DATE</th>
                                                                    <th>CLEAR DATE</th>
                                                                    <th>REAMRK</th>
                                                                    <th>ACTION TAKEN</th>
                                                                </tr>
                                                                
                                                                <?php
                                                                $sql_fetch_clear = mysqli_query($con,"SELECT * FROM coll_bill_followup_clear WHERE followup_id= '$fetch_tbl->id' ORDER BY id ASC");
                                                                $e = 1;
                                                                while($fetch_clear_tbl = mysqli_fetch_object($sql_fetch_clear))
                                                                {
                                                                    $clear_date = ($fetch_clear_tbl->clear_date=='') ? "NOT CLEAR" : $fetch_clear_tbl->clear_date;
                                                                    ?>
                                                                    <tr>
                                                                        <td><?php echo $e;?></td>
                                                                        <td><?php echo $fetch_clear_tbl->followup_date;?></td>
                                                                        <td><?php echo $clear_date;?></td>
                                                                        <td><?php echo $fetch_clear_tbl->remark;?></td>
                                                                        <td><?php echo $fetch_clear_tbl->action_taken;?></td>   
                                                                    </tr>
                                                                    <?php 
                                                                    $e++; 
                                                                }
                                                                ?>
                                                            </table>
                                                        </div>
                                                    </div>

                                                </td>
                                            </tr>
                                            <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>  

                        </div>

                    </td>
                </tr>
                <?php
            }
            else
            {
                continue;
            }
        }
        else if( $_POST['tab_type']=='completed' )
        {
            if($complet_followup=='Completed')
            {
                ?>
                <tr>
                    <!-- <td><?= $i ?></td> -->
                    <td><?= $fetch->dated ?></td>
                    <td><?= $fetch->inv ?></td>
                    <td><?= $fetch->ins_date ?></td>
                    <td><?= $fetch->const_EP ?></td>
                    <td><?= $followup_date; ?></td>
                    <td><?= number_format($total_val,2) ?></td>
                    <td><?= $prj_name?></td>
                    <td><?= $sub_prj_name ?></td>
                    <td><?=$coll_exe?></td>
                    <td>
                        <?=  '<b style="color:green">'.$complet_followup.'</b>' ?>
                        <button data-target="#follow_up<?= str_replace(array('/', ' '), array('-', ''), $fetch->inv);?>" data-toggle="collapse" class="btn btn-success btn-xs">Follow Up</button>            
                    </td>
                </tr>
                <tr class="collapse" id="follow_up<?= str_replace(array('/', ' '), array('-', ''), $fetch->inv);?>">
                    <td colspan="13" style="border: 3px double darkred;">

                        <div class="row" >

                            <div class="col-lg-12" >
                                <h4 style="text-align:center; text-decoration: underline;">Bill Followup for : <b><?= $fetch->inv ?></b></h4>
                                <?php
                                $sql_tbl = mysqli_query($con,"SELECT * FROM coll_bill_followup WHERE inv_no='".$fetch->inv."' ORDER BY id ASC");

                                if ($sql_tbl->num_rows<=0 && $complet_followup!='Completed') 
                                {
                                    ?>
                                    <form method="POST" name="bill_followup">

                                        <input type="hidden" name="bill_type" value="<?php echo $fetch->const_EP; ?>">
                                        <input type="hidden" name="inv_no" value="<?php echo $fetch->inv; ?>">
                                        <input type="hidden" name="bill_approve_id" value="<?php echo $fetch->id; ?>"> 

                                        <div class="form-group col-lg-3">
                                            <label for="lc">LOCATION</label>
                                            <select name="location" id="location<?php echo $fetch->inv; ?>" class="form-control" required>
                                                <option value="">Choose Location</option>
                                                <?php
                                                $sql_location = mysqli_query($con,"SELECT x.jccflow_match_id, y.jccflowdept, y.id 
                                                        FROM coll_jccflow AS x
                                                        LEFT JOIN coll_jccflowdept AS y ON x.jccflow_match_id=y.jccflow_match_id
                                                        WHERE x.pid='".$fetch->project_id."' AND x.spid='".$fetch->sp_id."' ");
                                                while($fetch_location = mysqli_fetch_object($sql_location))
                                                {
                                                    if($fetch_location->jccflowdept!=""){
                                                        $master_type_dtls_sql=mysqli_query($con,"SELECT * FROM master_type_dtls WHERE id='$fetch_location->jccflowdept' AND parent_id='1'");
                                                        if(mysqli_num_rows($master_type_dtls_sql)>0){
                                                        $jccflowloc_row=mysqli_fetch_object($master_type_dtls_sql);
                                                        $mstr_type_value=$jccflowloc_row->mstr_type_value;
                                                        }
                                                    }else{
                                                        $mstr_type_value="";
                                                    }
                                                ?>
                                                    <option value="<?php echo $fetch_location->id;?>"><?php echo $mstr_type_value;?></option>
                                                <?php 
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        
                                        <div class="form-group col-lg-3">
                                            <label for="fa">FILE ARRIVAL</label>                           
                                            <input type="date" class="form-control" name="file_arrival" id="file_arrival<?php echo $fetch->inv; ?>" min="2000-01-02" required>
                                        </div>   

                                        <div class="form-group col-lg-3">
                                            <input type="submit" name="sbmtenqry" id="sbmtenqry" value="Submit" class="btn btn-success mr-2" style="margin-top:5px;">
                                        </div>
                                    </form>   
                                    <?php
                                }
                                ?>                 
                            </div>                    
                            <div class="col-lg-12">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>SL.NO</th>
                                            <th>DATE</th>
                                            <th>LOCATION</th>
                                            <th>FILE ARRIVAL</th>
                                            <th>NEXT FOLLOWUP</th>
                                            <th>FILE CLEAR</th>
                                            <th>AGEING</th>
                                            <th>FOLLOW UP</th>
                                            <th>
                                                <button data-target="#close<?php echo $fetch->id;?>" data-toggle="collapse" class="btn btn-danger btn-xs">Close</button>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody class="collapse in" id="close<?php echo $fetch->id; ?>">
                                        <?php
                                        $j=0;
                                        
                                        while($fetch_tbl = mysqli_fetch_object($sql_tbl))
                                        {
                                        
                                            $j++;                                        
                                            ?>
                                            <tr>
                                                <td><?php echo $j;?></td>
                                                <td><?php echo $fetch_tbl->tdate;?></td>
                                                <td>
                                                    <?php 
                                                    $sql_loc = mysqli_query($con,"SELECT jccflowdept FROM coll_jccflowdept WHERE id='".$fetch_tbl->location."' ");
                                                    $fetch_loc = mysqli_fetch_object($sql_loc);
                                                    if($fetch_loc->jccflowdept!=""){
                                                        $master_type_dtls_sql=mysqli_query($con,"SELECT * FROM master_type_dtls WHERE id='$fetch_loc->jccflowdept' AND parent_id='1'");
                                                        if(mysqli_num_rows($master_type_dtls_sql)>0){
                                                        $jccflowloc_row=mysqli_fetch_object($master_type_dtls_sql);
                                                        $mstr_type_value=$jccflowloc_row->mstr_type_value;
                                                        }
                                                    }else{
                                                        $mstr_type_value="";
                                                    }
                                                    echo $mstr_type_value;
                                                    ?>                                        
                                                </td>
                                                <td><?php echo $fetch_tbl->arrival_date;?></td>  
                                                <td>
                                                    <?php 
                                                    /*$sql_clr =  mysqli_query($con,"SELECT followup_date, clear_date FROM coll_bill_followup_clear WHERE followup_id='$fetch_tbl->id' ORDER BY id DESC LIMIT 1");                                    
                                                    $fetch_clr = mysqli_fetch_object($sql_clr);
                                                    if(isset($fetch_clr->followup_date))
                                                    {
                                                        $next_followup = $fetch_clr->followup_date;                                                   
                                                    }
                                                    else
                                                    {
                                                        if($j==1)
                                                        {
                                                            $next_followup = date('Y-m-d');
                                                        }
                                                        if($j>1)
                                                        {
                                                            $next_followup = $fetch_tbl->arrival_date;
                                                        }
                                                    }
                                                    echo $next_followup;*/
                                                    if ( $fetch_tbl->next_followup=='0000-00-00' ) 
                                                    {
                                                        $next_followup = "-NA-";
                                                    }
                                                    else
                                                    {
                                                        $next_followup = $fetch_tbl->next_followup;
                                                    }
                                                    echo $next_followup;
                                                    ?>                                                
                                                </td>                                  
                                                <td>
                                                    <?php 
                                                    $sql_clear_date = mysqli_query($con,"SELECT clear_date FROM coll_bill_followup_clear WHERE inv_no='".$fetch->inv."' AND followup_id='".$fetch_tbl->id."' ORDER BY id DESC LIMIT 1");
                                                    $fetch_clear_dates = mysqli_fetch_object($sql_clear_date);
                                                    
                                                    if(isset($fetch_clear_dates->clear_date ))
                                                    {
                                                        if ($fetch_clear_dates->clear_date!='0000-00-00') 
                                                        {
                                                            echo $clr=$fetch_clear_dates->clear_date;
                                                        }
                                                        else
                                                        {
                                                            echo "NOT CLEAR";
                                                        }                                                                    
                                                    }
                                                    else
                                                    {
                                                        echo "NOT CLEAR";
                                                    }                                            
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php 
                                                    $sql_date = mysqli_query($con,"SELECT arrival_date,tdate FROM coll_bill_followup WHERE inv_no='".$fetch->inv."' AND id='".$fetch_tbl->id."' ORDER BY id DESC LIMIT 1");
                                                    $fetch_dates = mysqli_fetch_object($sql_date);
                                                    $arv = $fetch_dates->arrival_date;
                                                    $today = $fetch_dates->tdate;

                                                    if (isset($clr)) 
                                                    {
                                                        $datetime1 = date_create($arv); 
                                                        $datetime2 = date_create($clr); 
                                                        $interval = date_diff($datetime1, $datetime2); 
                                                        echo $interval->format('%a days'); 
                                                    }
                                                    else
                                                    {                                          
                                                        $datetime1 = date_create($arv); 
                                                        $datetime2 = date_create($today); 
                                                        $interval = date_diff($datetime1, $datetime2); 
                                                        echo $interval->format('%a days'); 
                                                    }
                                                    ?>                                             
                                                </td>
                                                <td>
                                                    <?php                                        
                                                    if ( isset($fetch_clear_dates->clear_date) ) 
                                                    {
                                                        if ($fetch_clear_dates->clear_date!='0000-00-00')
                                                        {
                                                        ?>
                                                            <b style="color: green;">CLEARED</b>
                                                            <button  data-target="#view<?php echo $fetch_tbl->id;?>" data-toggle="collapse" class="btn btn-warning btn-xs">View</button>
                                                        <?php
                                                        } 
                                                        else
                                                        {
                                                            ?>
                                                            <button data-target=".multi-collapse<?php echo $fetch_tbl->id;?>" data-toggle="collapse" class="btn btn-primary btn-xs">Follow Up</button>
                                                            <?php 
                                                        }
                                                    }
                                                    else
                                                    {
                                                        ?>
                                                        <button data-target=".multi-collapse<?php echo $fetch_tbl->id;?>" data-toggle="collapse" class="btn btn-primary btn-xs">Follow Up</button>
                                                        <?php 
                                                    } 
                                                    ?>                                    
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="13">

                                                    <div class="row">
                                                        <?php
                                                        if ( $sessionid==74 || in_array($sessionid, $f_access_emp_array) || $sessionid==$fetch->collection_exe ) {
                                                            ?>
                                                            <div class="col-lg-12 collapse multi-collapse<?php echo $fetch_tbl->id;?>" id="inner_follow_up<?php echo $fetch_tbl->id;?>">
                                                                <form method="POST" id="showdetails<?php echo $fetch_tbl->id;?>">

                                                                    <input type="hidden" name="followup_id" value="<?php echo $fetch_tbl->id;?>">
                                                                    <input type="hidden" name="EP_inv_no" value="<?php echo $fetch->inv;?>">

                                                                    <div class="col-lg-12"> 
                                                                        <div class="col-lg-2 form-group">
                                                                            <label for="fc">STATUS</label>
                                                                            <select name="status" class="form-control" id="status_<?= $fetch_tbl->id;?>" onChange="load_html(<?= $fetch_tbl->id;?>,this.value);">
                                                                                <option value="">--SELECT STATUS--</option>
                                                                                <option value="followup_date">FOLLOW UP</option>
                                                                                <option value="clear_date">CLEAR</option>                                                                        
                                                                            </select>
                                                                        </div>                                               
                                                                        <div class="col-lg-3 form-group">
                                                                            <label for="fc">NEXT FOLLOWUP / CLEAR</label>
                                                                            <input type="date" class="form-control" name="follow_clear" id="follow_clear<?= $fetch_tbl->id;?>" min="<?= date('Y-m-d')?>">
                                                                        </div>
                                                                        <div class="col-lg-2 form-group">
                                                                            <label for="fc">REMARK</label>
                                                                            <textarea id="remark<?= $fetch_tbl->id;?>" name="remark" class="form-control"></textarea>
                                                                        </div>      
                                                                        <div class="col-lg-2 form-group">
                                                                            <label for="fc">ACTION TAKEN</label>
                                                                            <textarea id="action_taken<?= $fetch_tbl->id;?>" name="action_taken" class="form-control"></textarea>
                                                                        </div> 
                                                                        <div class="col-lg-2 form-group next_followup_div<?= $fetch_tbl->id;?>" style="display: none;">
                                                                            <input type="hidden" name="bill_type" value="<?php echo $fetch->const_EP; ?>">
                                                                            <input type="hidden" name="inv_no" value="<?php echo $fetch->inv; ?>">
                                                                            <input type="hidden" name="bill_approve_id" value="<?php echo $fetch->id; ?>">  

                                                                            <label for="fc">LOCATION</label> 
                                                                            <select name="location" id="location<?php echo $fetch->inv; ?>" class="form-control" >
                                                                                <option value="">Choose Location</option>
                                                                                <?php
                                                                                $sql_location = mysqli_query($con,"SELECT x.jccflow_match_id, y.jccflowdept, y.id 
                                                                                        FROM coll_jccflow AS x
                                                                                        LEFT JOIN coll_jccflowdept AS y ON x.jccflow_match_id=y.jccflow_match_id
                                                                                        WHERE x.pid='".$fetch->project_id."' AND x.spid='".$fetch->sp_id."' ");
                                                                                while($fetch_location = mysqli_fetch_object($sql_location))
                                                                                {
                                                                                    ?>
                                                                                    <option value="<?php echo $fetch_location->id;?>"><?php echo $fetch_location->jccflowdept;?></option>
                                                                                    <?php 
                                                                                }
                                                                                ?>
                                                                            </select> 
                                                                        </div>
                                                                        <div class="col-lg-1 form-group">
                                                                            <input type="submit" name="insert" id="insert<?= $fetch_tbl->id;?>" value="Submit" class="btn btn-success mr-2" onclick="check_followup_date('<?= $fetch_tbl->id;?>', event);" style="margin-top:5px;">
                                                                        </div>                                                   
                                                                    </div>                                                
                                                                </form>
                                                            </div>
                                                            <?php
                                                        }                                                    
                                                        ?>
                                                        <div class="col-lg-12 collapse multi-collapse<?php echo $fetch_tbl->id;?>" id="view<?= $fetch_tbl->id;?>">
                                                            <table class="table table-striped" style="border: 3px double cadetblue;">
                                                                <tr>
                                                                    <th>SL. No</th>
                                                                    <th>FOLLOWUP DATE</th>
                                                                    <th>CLEAR DATE</th>
                                                                    <th>REAMRK</th>
                                                                    <th>ACTION TAKEN</th>
                                                                </tr>
                                                                
                                                                <?php
                                                                $sql_fetch_clear = mysqli_query($con,"SELECT * FROM coll_bill_followup_clear WHERE followup_id= '$fetch_tbl->id' ORDER BY id ASC");
                                                                $e = 1;
                                                                while($fetch_clear_tbl = mysqli_fetch_object($sql_fetch_clear))
                                                                {
                                                                    $clear_date = ($fetch_clear_tbl->clear_date=='0000-00-00') ? "-NA-" : $fetch_clear_tbl->clear_date;
                                                                    ?>
                                                                    <tr>
                                                                        <td><?php echo $e;?></td>
                                                                        <td><?php echo $fetch_clear_tbl->followup_date;?></td>
                                                                        <td><?php echo $clear_date;?></td>
                                                                        <td><?php echo $fetch_clear_tbl->remark;?></td>
                                                                        <td><?php echo $fetch_clear_tbl->action_taken;?></td>   
                                                                    </tr>
                                                                    <?php 
                                                                    $e++; 
                                                                }
                                                                ?>
                                                            </table>
                                                        </div>
                                                    </div>

                                                </td>
                                            </tr>
                                            <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>  

                        </div>

                    </td>
                </tr>
                <?php
            }
        }
        else
        {

            ?>
            <tr>
                <!-- <td><?= $i ?></td> -->
                <td><?= $fetch->dated ?></td>
                <td><?= $fetch->inv ?></td>
                <td><?= $fetch->ins_date ?></td>
                <td><?= $fetch->const_EP ?></td>
                <td><?= $followup_date; ?></td>
                <td><?= number_format($total_val,2) ?></td>
                <td><?= $prj_name?></td>
                <td><?= $sub_prj_name ?></td>
                <td><?=$coll_exe?></td>
                <td>
                    <?=  '<b style="color:green">'.$complet_followup.'</b>' ?>
                    <button data-target="#follow_up<?=str_replace(array('/', ' '), array('-', ''), $fetch->inv);?>" data-toggle="collapse" class="btn btn-success btn-xs">Follow Up</button>            
                </td>
            </tr>
            <tr class="collapse" id="follow_up<?=str_replace(array('/', ' '), array('-', ''), $fetch->inv);?>">
                <td colspan="13" style="border: 3px double darkred;">

                    <div class="row" >

                        <div class="col-lg-12" >
                            <h4 style="text-align:center; text-decoration: underline;">Bill Followup for : <b><?= $fetch->inv ?></b></h4>
                            <?php
                            $sql_tbl = mysqli_query($con,"SELECT * FROM coll_bill_followup WHERE inv_no='".$fetch->inv."' ORDER BY id ASC");

                            if ($sql_tbl->num_rows<=0 && $complet_followup!='Completed') 
                            {
                                ?>
                                <form method="POST" name="bill_followup">

                                    <input type="hidden" name="bill_type" value="<?php echo $fetch->const_EP; ?>">
                                    <input type="hidden" name="inv_no" value="<?php echo $fetch->inv; ?>">
                                    <input type="hidden" name="bill_approve_id" value="<?php echo $fetch->id; ?>"> 

                                    <div class="form-group col-lg-3">
                                        <label for="lc">LOCATION</label>
                                        <select name="location" id="location<?php echo $fetch->inv; ?>" class="form-control" required>
                                            <option value="">Choose Location</option>
                                            <?php
                                            $sql_location = mysqli_query($con,"SELECT x.jccflow_match_id, y.jccflowdept, y.id 
                                                    FROM coll_jccflow AS x
                                                    LEFT JOIN coll_jccflowdept AS y ON x.jccflow_match_id=y.jccflow_match_id
                                                    WHERE x.pid='".$fetch->project_id."' AND x.spid='".$fetch->sp_id."' ");
                                            while($fetch_location = mysqli_fetch_object($sql_location))
                                            {
                                                if($fetch_location->jccflowdept!=""){
                                                    $master_type_dtls_sql=mysqli_query($con,"SELECT * FROM master_type_dtls WHERE id='$fetch_location->jccflowdept' AND parent_id='1'");
                                                    if(mysqli_num_rows($master_type_dtls_sql)>0){
                                                    $jccflowloc_row=mysqli_fetch_object($master_type_dtls_sql);
                                                    $mstr_type_value=$jccflowloc_row->mstr_type_value;
                                                    }
                                                }else{
                                                    $mstr_type_value="";
                                                }
                                            ?>
                                                <option value="<?php echo $fetch_location->id;?>"><?php echo $mstr_type_value;?></option>
                                            <?php 
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    
                                    <div class="form-group col-lg-3">
                                        <label for="fa">FILE ARRIVAL</label>                           
                                        <input type="date" class="form-control" name="file_arrival" id="file_arrival<?php echo $fetch->inv; ?>" min="2000-01-02" required>
                                    </div>   

                                    <div class="form-group col-lg-3">
                                        <input type="submit" name="sbmtenqry" id="sbmtenqry" value="Submit" class="btn btn-success mr-2" style="margin-top:5px;">
                                    </div>
                                </form>   
                                <?php
                            }
                            ?>                 
                        </div>                    
                        <div class="col-lg-12">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>SL.NO</th>
                                        <th>DATE</th>
                                        <th>LOCATION</th>
                                        <th>FILE ARRIVAL</th>
                                        <th>NEXT FOLLOWUP</th>
                                        <th>FILE CLEAR</th>
                                        <th>AGEING</th>
                                        <th>FOLLOW UP</th>
                                        <th>
                                            <button data-target="#close<?php echo $fetch->id;?>" data-toggle="collapse" class="btn btn-danger btn-xs">Close</button>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="collapse in" id="close<?php echo $fetch->id; ?>">
                                    <?php
                                    $j=0;
                                    
                                    while($fetch_tbl = mysqli_fetch_object($sql_tbl))
                                    {
                                    
                                        $j++;                                        
                                        ?>
                                        <tr>
                                            <td><?php echo $j;?></td>
                                            <td><?php echo $fetch_tbl->tdate;?></td>
                                            <td>
                                                <?php 
                                                $sql_loc = mysqli_query($con,"SELECT jccflowdept FROM coll_jccflowdept WHERE id='".$fetch_tbl->location."' ");
                                                $fetch_loc = mysqli_fetch_object($sql_loc);
                                                if($fetch_loc->jccflowdept!=""){
                                                    $master_type_dtls_sql=mysqli_query($con,"SELECT * FROM master_type_dtls WHERE id='$fetch_loc->jccflowdept' AND parent_id='1'");
                                                    if(mysqli_num_rows($master_type_dtls_sql)>0){
                                                    $jccflowloc_row=mysqli_fetch_object($master_type_dtls_sql);
                                                    $mstr_type_value=$jccflowloc_row->mstr_type_value;
                                                    }
                                                }else{
                                                    $mstr_type_value="";
                                                }
                                                echo $mstr_type_value;
                                                ?>                                        
                                            </td>
                                            <td><?php echo $fetch_tbl->arrival_date;?></td>  
                                            <td>
                                                <?php 
                                                /*$sql_clr =  mysqli_query($con,"SELECT followup_date, clear_date FROM coll_bill_followup_clear WHERE followup_id='$fetch_tbl->id' ORDER BY id DESC LIMIT 1");                                    
                                                $fetch_clr = mysqli_fetch_object($sql_clr);
                                                if(isset($fetch_clr->followup_date))
                                                {
                                                    $next_followup = $fetch_clr->followup_date;                                                   
                                                }
                                                else
                                                {
                                                    if($j==1)
                                                    {
                                                        $next_followup = date('Y-m-d');
                                                    }
                                                    if($j>1)
                                                    {
                                                        $next_followup = $fetch_tbl->arrival_date;
                                                    }
                                                }
                                                echo $next_followup;*/
                                                if ( $fetch_tbl->next_followup=='0000-00-00' ) 
                                                {
                                                    $next_followup = "-NA-";
                                                }
                                                else
                                                {
                                                    $next_followup = $fetch_tbl->next_followup;
                                                }
                                                echo $next_followup;
                                                ?>                                                
                                            </td>                                  
                                            <td>
                                                <?php 
                                                $sql_clear_date = mysqli_query($con,"SELECT clear_date FROM coll_bill_followup_clear WHERE inv_no='".$fetch->inv."' AND followup_id='".$fetch_tbl->id."' ORDER BY id DESC LIMIT 1");
                                                $fetch_clear_dates = mysqli_fetch_object($sql_clear_date);
                                                
                                                if(isset($fetch_clear_dates->clear_date ))
                                                {
                                                    if ($fetch_clear_dates->clear_date!='0000-00-00') 
                                                    {
                                                        echo $clr=$fetch_clear_dates->clear_date;
                                                    }
                                                    else
                                                    {
                                                        echo "NOT CLEAR";
                                                    }                                                                    
                                                }
                                                else
                                                {
                                                    echo "NOT CLEAR";
                                                }                                            
                                                ?>
                                            </td>
                                            <td>
                                                <?php 
                                                $sql_date = mysqli_query($con,"SELECT arrival_date,tdate FROM coll_bill_followup WHERE inv_no='".$fetch->inv."' AND id='".$fetch_tbl->id."' ORDER BY id DESC LIMIT 1");
                                                $fetch_dates = mysqli_fetch_object($sql_date);
                                                $arv = $fetch_dates->arrival_date;
                                                $today = $fetch_dates->tdate;

                                                if (isset($clr)) 
                                                {
                                                    $datetime1 = date_create($arv); 
                                                    $datetime2 = date_create($clr); 
                                                    $interval = date_diff($datetime1, $datetime2); 
                                                    echo $interval->format('%a days'); 
                                                }
                                                else
                                                {                                          
                                                    $datetime1 = date_create($arv); 
                                                    $datetime2 = date_create($today); 
                                                    $interval = date_diff($datetime1, $datetime2); 
                                                    echo $interval->format('%a days'); 
                                                }
                                                ?>                                             
                                            </td>
                                            <td>
                                                <?php                                        
                                                if ( isset($fetch_clear_dates->clear_date) ) 
                                                {
                                                    if ($fetch_clear_dates->clear_date!='0000-00-00')
                                                    {
                                                    ?>
                                                        <b style="color: green;">CLEARED</b>
                                                        <button  data-target="#view<?php echo $fetch_tbl->id;?>" data-toggle="collapse" class="btn btn-warning btn-xs">View</button>
                                                    <?php
                                                    } 
                                                    else
                                                    {
                                                        ?>
                                                        <button data-target=".multi-collapse<?php echo $fetch_tbl->id;?>" data-toggle="collapse" class="btn btn-primary btn-xs">Follow Up</button>
                                                        <?php 
                                                    }
                                                }
                                                else
                                                {
                                                    ?>
                                                    <button data-target=".multi-collapse<?php echo $fetch_tbl->id;?>" data-toggle="collapse" class="btn btn-primary btn-xs">Follow Up</button>
                                                    <?php 
                                                } 
                                                ?>                                    
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="13">

                                                <div class="row">
                                                    <?php
                                                    if ( $sessionid==74 || in_array($sessionid, $f_access_emp_array) || $sessionid==$fetch->collection_exe ) {
                                                        ?>
                                                        <div class="col-lg-12 collapse multi-collapse<?php echo $fetch_tbl->id;?>" id="inner_follow_up<?php echo $fetch_tbl->id;?>">
                                                            <form method="POST" id="showdetails<?php echo $fetch_tbl->id;?>">

                                                                <input type="hidden" name="followup_id" value="<?php echo $fetch_tbl->id;?>">
                                                                <input type="hidden" name="EP_inv_no" value="<?php echo $fetch->inv;?>">

                                                                <div class="col-lg-12"> 
                                                                    <div class="col-lg-2 form-group">
                                                                        <label for="fc">STATUS</label>
                                                                        <select name="status" class="form-control" id="status_<?= $fetch_tbl->id;?>" onChange="load_html(<?= $fetch_tbl->id;?>,this.value);">
                                                                            <option value="">--SELECT STATUS--</option>
                                                                            <option value="followup_date">FOLLOW UP</option>
                                                                            <option value="clear_date">CLEAR</option>                                                                        
                                                                        </select>
                                                                    </div>                                               
                                                                    <div class="col-lg-3 form-group">
                                                                        <label for="fc">NEXT FOLLOWUP / CLEAR</label>
                                                                        <input type="date" class="form-control" name="follow_clear" id="follow_clear<?= $fetch_tbl->id;?>" min="<?= date('Y-m-d')?>">
                                                                    </div>
                                                                    <div class="col-lg-2 form-group">
                                                                        <label for="fc">REMARK</label>
                                                                        <textarea id="remark<?= $fetch_tbl->id;?>" name="remark" class="form-control"></textarea>
                                                                    </div>      
                                                                    <div class="col-lg-2 form-group">
                                                                        <label for="fc">ACTION TAKEN</label>
                                                                        <textarea id="action_taken<?= $fetch_tbl->id;?>" name="action_taken" class="form-control"></textarea>
                                                                    </div> 
                                                                    <div class="col-lg-2 form-group next_followup_div<?= $fetch_tbl->id;?>" style="display: none;">
                                                                        <input type="hidden" name="bill_type" value="<?php echo $fetch->const_EP; ?>">
                                                                        <input type="hidden" name="inv_no" value="<?php echo $fetch->inv; ?>">
                                                                        <input type="hidden" name="bill_approve_id" value="<?php echo $fetch->id; ?>">  

                                                                        <label for="fc">LOCATION</label> 
                                                                        <select name="location" id="location<?php echo $fetch->inv; ?>" class="form-control" >
                                                                            <option value="">Choose Location</option>
                                                                            <?php
                                                                            $sql_location = mysqli_query($con,"SELECT x.jccflow_match_id, y.jccflowdept, y.id 
                                                                                    FROM coll_jccflow AS x
                                                                                    LEFT JOIN coll_jccflowdept AS y ON x.jccflow_match_id=y.jccflow_match_id
                                                                                    WHERE x.pid='".$fetch->project_id."' AND x.spid='".$fetch->sp_id."' ");
                                                                            while($fetch_location = mysqli_fetch_object($sql_location))
                                                                            {
                                                                                if($fetch_location->jccflowdept!=""){
                                                                                    $master_type_dtls_sql=mysqli_query($con,"SELECT * FROM master_type_dtls WHERE id='$fetch_location->jccflowdept' AND parent_id='1'");
                                                                                    if(mysqli_num_rows($master_type_dtls_sql)>0){
                                                                                    $jccflowloc_row=mysqli_fetch_object($master_type_dtls_sql);
                                                                                    $mstr_type_value=$jccflowloc_row->mstr_type_value;
                                                                                    }
                                                                                }else{
                                                                                    $mstr_type_value="";
                                                                                }
                                                                                ?>
                                                                                <option value="<?php echo $fetch_location->id;?>"><?php echo $mstr_type_value;?></option>
                                                                                <?php 
                                                                            }
                                                                            ?>
                                                                        </select> 
                                                                    </div>
                                                                    <div class="col-lg-1 form-group">
                                                                        <input type="submit" name="insert" id="insert<?= $fetch_tbl->id;?>" value="Submit" class="btn btn-success mr-2" onclick="check_followup_date('<?= $fetch_tbl->id;?>', event);" style="margin-top:5px;">
                                                                    </div>                                                   
                                                                </div>                                                
                                                            </form>
                                                        </div>
                                                        <?php
                                                    }                                                    
                                                    ?>
                                                    <div class="col-lg-12 collapse multi-collapse<?php echo $fetch_tbl->id;?>" id="view<?= $fetch_tbl->id;?>">
                                                        <table class="table table-striped" style="border: 3px double cadetblue;">
                                                            <tr>
                                                                <th>SL. No</th>
                                                                <th>FOLLOWUP DATE</th>
                                                                <th>CLEAR DATE</th>
                                                                <th>REAMRK</th>
                                                                <th>ACTION TAKEN</th>
                                                            </tr>
                                                            
                                                            <?php
                                                            $sql_fetch_clear = mysqli_query($con,"SELECT * FROM coll_bill_followup_clear WHERE followup_id= '$fetch_tbl->id' ORDER BY id ASC");
                                                            $e = 1;
                                                            while($fetch_clear_tbl = mysqli_fetch_object($sql_fetch_clear))
                                                            {
                                                                $clear_date = ($fetch_clear_tbl->clear_date=='0000-00-00') ? "-NA-" : $fetch_clear_tbl->clear_date;
                                                                ?>
                                                                <tr>
                                                                    <td><?php echo $e;?></td>
                                                                    <td><?php echo $fetch_clear_tbl->followup_date;?></td>
                                                                    <td><?php echo $clear_date;?></td>
                                                                    <td><?php echo $fetch_clear_tbl->remark;?></td>
                                                                    <td><?php echo $fetch_clear_tbl->action_taken;?></td>   
                                                                </tr>
                                                                <?php 
                                                                $e++; 
                                                            }
                                                            ?>
                                                        </table>
                                                    </div>
                                                </div>

                                            </td>
                                        </tr>
                                        <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>  

                    </div>

                </td>
            </tr>
            <?php
        }
    }
}else{ ?>
    <tr>
        <td colspan="10">
            <b style="color:red;text-align:center;">NO RECORD FOUND</b>
        </td>
    </tr>
<?php }  ?>
    


