<?php
    header("Cache-Control: no-cache, must-revalidate");
    header('Content-Type: text/csv');
    header("Content-type: application/x-msdownload");
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Type: application/x-msexcel');
    $filename="View material Details".time().".xls";
    header("Content-Disposition: attachment; filename=$filename"); 
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    header("Expires: 0");
    require_once('../../auth.php');
    require_once('../../config.php');
    include_once('../../approvalmatrixfunction.php');

    $sessionid    = $_SESSION['ERP_SESS_ID'];
    $id = $_GET['mtrl'];  

    $query = mysqli_query($con,"SELECT x.*,d.dept_name,me.fullname AS ra_nm FROM prj_material x LEFT JOIN hr_department d ON d.id = x.dept_id LEFT JOIN mstr_emp me ON me.id = x.ra_id WHERE x.id = '$id'");

    $fetch = mysqli_fetch_object($query);
    $main_id = $fetch->id;
    $mtrl_nm = $fetch->material_name;
    $unq_id = $fetch->unique_id;
    $uom = $fetch->uom;
    $hsn_cd = $fetch->hsn_code;
    $lp_price = $fetch->lpp;
    $lp_dt = date('d-m-Y',strtotime($fetch->lpd));
    $lp_vnd = $fetch->lpv;
    $employee_name = $fetch->emp_id;
    $emp_name = getAllemployeedetails($con, $employee_name);
    $dept_nm = $fetch->dept_name;
    $ra_name = $fetch->ra_nm;
    $get_code = $fetch->code;
    $created_by = $fetch->created_by;
    $created_bynm = getAllemployeedetails($con, $created_by);
    $created_on = date('d-m-Y H:i:s ', strtotime($fetch->created_on));
    
?>
<h2><b><center>Material Details</center></b></h2></td>

    <table border="1" cellpadding="5" cellspacing="5" style="border-collapse: collapse;font-family: Arial;" width="100%">
        <tr>
            <td colspan="2"><span style=" font-weight: 600;">Material Name  </span>: <?php echo $mtrl_nm; ?></td>
            <td colspan="2"><span style=" font-weight: 600;">UOM</span>: <?php echo $uom; ?></td>
            <td colspan="2"><span style=" font-weight: 600;">HSN Code </span>:<?php echo $hsn_cd; ?></td>
            <td colspan="2"><span style=" font-weight: 600;">Last Purchase Price  </span>: <?php echo $lp_price; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">Last Purchase Date</span>: <?php echo $lp_dt; ?></td>
        </tr>        
        <tr>
            <td colspan="2"><span style=" font-weight: 600;">Last Purchase Vendor Name </span>:<?php echo $lp_vnd; ?></td>
            <td colspan="2"><span style=" font-weight: 600;">Who recommended adding the material  </span>: <?php echo $emp_name; ?></td>
            <td colspan="2"><span style=" font-weight: 600;">Responsible Person Department</span>: <?php echo $dept_nm; ?></td>
            <td colspan="2"><span style=" font-weight: 600;">RA (Responsible Authority) </span>:<?php echo $ra_name; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">Under</span> : 
                <?php 
                    if(($fetch->subcategory_id) == 'Primary'){
                        echo  'Primary';

                    }else{
                        $category = mysqli_query($con,"SELECT x.name FROM prj_subcategory x,prj_material y WHERE y.id = $fetch->id AND x.id = y.subcategory_id");
                        $category_s = mysqli_fetch_object($category);
                        echo $category_s->name;  
                    }
                ?>
            </td>
        </tr>
        <tr>
            <td colspan="2"><span style=" font-weight: 600;">Category </span>: 
                <?php 
                    if(($fetch->category_id) != ''){
                        if(($fetch->category_id) == 'Primary'){
                            echo  'Primary';

                        }else{
                            $category = mysqli_query($con,"SELECT x.name FROM prj_category x,prj_material y WHERE y.id = $fetch->id AND x.id = y.category_id");
                            $category_s = mysqli_fetch_object($category);
                            echo $category_s->name;  
                        }
                    }
                ?>
            </td>
            <td colspan="2"><span style=" font-weight: 600;">Sub Category</span>: 
                <?php 
                    if(($fetch->category_id) != ''){
                        if(($fetch->category_id) == 'Primary'){
                        echo  'Primary';

                        }else{
                        $category = mysqli_query($con,"SELECT x.name FROM prj_subcategory x,prj_material y WHERE y.id = $fetch->id AND x.id = y.subcategory_id");
                        $category_s = mysqli_fetch_object($category);
                        echo $category_s->name;  
                        }
                    }
                ?>
            </td>
            <td colspan="2"><span style=" font-weight: 600;">Group</span> : 
                <?php 
                    if(($fetch->group_id) != ''){
                        if(($fetch->group_id) == 'Primary'){
                            echo  'Primary';
                        }else{
                            $category = mysqli_query($con,"SELECT x.name FROM prj_group x,prj_material y WHERE y.id = $fetch->id AND x.id = y.group_id");
                            $category_s = mysqli_fetch_object($category);
                            echo $category_s->name;  
                        }
                    }
                ?>
            </td>
            <td colspan="2"><span style=" font-weight: 600;">Sub Group </span>: 
                <?php 
                    if(($fetch->subgroup_id) != ''){
                        if(($fetch->subgroup_id) == 'Primary'){
                            echo  'Primary';
                        }else{
                            $subgroup = mysqli_query($con,"SELECT x.name FROM prj_subgroup x,prj_material y WHERE y.id = $fetch->id AND x.id = y.subgroup_id");
                            $subgroups = mysqli_fetch_object($subgroup);
                            echo $subgroups->name;  
                        }
                    } 
                ?>
            </td>
            <td colspan="4"><span style=" font-weight: 600;">Code</span>: <?php echo $get_code; ?></td>
        </tr>
        <tr>
            <td colspan="2"><span style=" font-weight: 600;">Unique Id</span>: <?php echo $unq_id; ?></td>
            <td colspan="2"><span style=" font-weight: 600;">Created By</span>: <?php echo $created_bynm; ?></td>
            <td colspan="2"><span style=" font-weight: 600;">Created On</span>: <?php echo $created_on; ?></td>
            <td colspan="2"></td>
            <td colspan="4"></td>
        </tr>
        <tr>
            <td colspan="12">
                <?php
                $resultapp = mysqli_query($con,"SELECT * FROM `prj_material_message_history`  WHERE meterial_id = '$id' ORDER BY id DESC");
                if($resultapp->num_rows > 0){
                    ?>
                    <table border="1" cellpadding="2" cellspacing="2" width="100%" style="border-collapse: collapse;font-family: Arial;">
                        <thead>
                            <tr><th colspan="13" >Approved Trail</th></tr>
                            <tr class="bg-dark">
                                <th class="text-center">Sl.NO</th>
                                <th class="text-center" colspan="2">Status</th>
                                <th class="text-center" colspan="4">Approved By</th>
                                <th class="text-center" colspan="2">IP Address</th>
                                <th class="text-center" colspan="2">Action Date & Time</th>
                                <th class="text-center" colspan="2">Message</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $i = 1; 
                            while ($row = mysqli_fetch_object($resultapp)) {
                                $approve_date = date('d-m-Y H:i:s', strtotime($row->created_on));
                                $emp_name =  getAllemployeedetails($con, $row->message_by);
                                $remarks      = $row->remark;
                                $message_all  = $row->message;
                                ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td colspan="2"><?php echo $remarks;?></td>
                                    <td colspan="4"><?php echo $emp_name;?></td>
                                    <td colspan="2"><?php echo $row->ip_address ? $row->ip_address : 'Not Available'; ?></td>
                                    <td colspan="2"><?php echo $approve_date?></td>
                                    <td colspan="2"><?php echo $message_all; ?></td>
                                    
                                    
                                </tr>
                                <?php
                                $i++;
                            }
                            ?>
                        </tbody>
                    </table>
                    <?php
                }
                ?>
            </td>
        </tr>
    </table>




             