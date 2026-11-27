<?php
ob_start();
require_once('../auth.php');
require_once('../config.php');

include_once('../mpdf/mpdf/mpdf.php');
include_once('../approvalmatrixfunction.php');
$emp_name = $_REQUEST['raise_by'];
$mpdf = new mPDF(
    'c',    // mode - default ''
    'A4-L',    // format - A4, for example, default ''
    11,     // font size - default 0
    'Arial',    // default font family
    15,    // margin_left
    15,    // margin right
    15,    // margin top
    15,    // margin bottom
    5,     // margin header
    5,     // margin footer
    'L'
);
$mpdf->SetHTMLHeader('
    <div style="text-align: center; font-weight: 600;">
        <h2 colspan="15" align="center">'.getAllemployeedetails($con ,$emp_name ).' Menu Access</h2>
    </div>');
// Set a simple Footer including the page number
$mpdf->setFooter('{PAGENO}');
ob_start();
function createTreeView1($parent, $menu, $unserialize_mnu, $con) {
    $html = ""; 
    if (isset($menu['parents'][$parent])){
        foreach ($menu['parents'][$parent] as $itemId){
            if (isset($menu['parents'][$itemId])) {            
                $html.= createTreeView1($itemId, $menu, $unserialize_mnu,$con);
            }
            else
            {  
                $index7 = array_search($itemId, array_column($unserialize_mnu, 'mnuID'));                
               if ($index7>-1) {
                    $html.= '<tr>';                    
                    $html.= '<td>'.createOptionView($itemId, $con).'</td>';
                    $html.= '</tr>';                    
                } 
              }
           $i++; 
        }
    }    
    return $html;
}
function createTreeView4($parent, $menu, $unserialize_mnu,$con) {
    $html = "";
    if (isset($menu['parents'][$parent])) {
        foreach ($menu['parents'][$parent] as $itemId) {
            if (isset($menu['parents'][$itemId])) {               
                $html.= createTreeView4($itemId, $menu, $unserialize_mnu,$con);
            }
            else
            {                
                $index16 = array_search($itemId, array_column($unserialize_mnu, 'mnuID'));                
                if ($index16>-1) {
                    $html.= '<tr>';                    
                    $html.= '<td>'.createOptionView($itemId, $con).'</td>';
                    $html.= '</tr>';                    
                }                
            }
        }
    }   
    return $html;
}
function createOptionView($menu, $con)
{
    $query = mysqli_query($con, "SELECT * FROM `master_menu` WHERE `id`=" . $menu);
    $sql = mysqli_fetch_object($query);
    $j = 1;
    if ($sql->parent_id == 0) {
        $html = $sql->menu_nme;  // Removed the >> from here
    } else {
        $html = '<span> &nbsp;&gt;&gt;&nbsp; </span>' . $sql->menu_nme;  // Added >> before instead
    }

    if (!$sql->id == 0) {
        $html1 = createOptionView($sql->parent_id, $con);
        $html1 .= $html;
    }
    return $html1;
}
?>
<div id="page_print">
    <div id="print_body">
        <div class="full_page">
            <table border="1" style="border-collapse: collapse; font-family: Arial; ">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 50px;">Sr. No.</th>
                        <th class="text-center">Menu</th>
                        
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Build and render the same menu-access output into the PDF table.
                    // Use the incoming empID request value (sanitized).
                    $session_id = isset($_REQUEST['raise_by']) ? mysqli_real_escape_string($con, $_REQUEST['raise_by']) : '';

                    if ($session_id == '') {
                        echo '<tr><td colspan="2" class="text-center">No employee specified.</td></tr>';
                    } else {
                        // Fetch master ref id
                        $qury_mnu = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$session_id'");
$res = mysqli_fetch_object($qury_mnu);

$a = $res->mstr_ref_id;
if ($a == 0) {
    $qry1 = mysqli_query($con, "SELECT id,department_id, access_type FROM hr_employee_service_register WHERE emp_name='$session_id'");
    $res1 = mysqli_fetch_object($qry1);
    $dept = $res1->department_id;
    $emp_id = $res1->id;
    $access_type = $res1->access_type;
}
else {
    $qry2 = mysqli_query($con, "SELECT id,department_id, access_type FROM hr_employee_service_register WHERE ref_id='$a'");
    $res2 = mysqli_fetch_object($qry2);
    $dept = $res2->department_id;
    $access_type = $res2->access_type;
    $emp_id = $res2->id;
}
$emplMnu = ':"'.$emp_id.'";';

  $result_mnu = mysqli_query($con, "SELECT `id`, `menu_nme`, `menu_link`, `icon`, `parent_id` FROM `master_menu` WHERE `active_status`='1' AND (`restict_emp` NOT LIKE '%$emplMnu%' ) ORDER BY `parent_id`, `position`");
                $menus = array('items' => array(), 'parents' => array());
                while ($fetch = mysqli_fetch_object($result_mnu)) {
                    $menus['items'][$fetch->id] = $fetch;
                    $menus['parents'][$fetch->parent_id][] = $fetch->id;
                } 
                $query6 = mysqli_query($con, "SELECT `mnu_id`,`dept_id`  FROM `master_emp_mnu_access` WHERE `emp_id`=" . $emp_id);
                    if (mysqli_num_rows($query6) > 0) {                         
                        $sql = mysqli_fetch_object($query6);
                        $arr = unserialize($sql->mnu_id);
                        if($arr==''){
                                 $arr = array('');
                              }
                              $query7 = mysqli_query($con, "SELECT `mnu_id` FROM `master_menu_access` WHERE `dept_id`= '0'");
                        $sql7 = mysqli_fetch_object($query7);
                        $arr6 = unserialize($sql7->mnu_id);
                        
        
                        $query10 = mysqli_query($con, "SELECT `mnu_id` FROM `master_menu_access` WHERE `dept_id`=" . $dept . " AND `role`=" . $access_type);
                        $sql10 = mysqli_fetch_object($query10);
                        $arr10 = unserialize($sql10->mnu_id);
                        $arr14 = unserialize($sql->dept_id);
                        if($arr10==''){
                                              $arr10 = array('');
                                          }
                        $arr2 = array();
                        foreach ($arr14 as $key1 => $value1) {
                                  $role1 = $value1['role'];  
                                     foreach ($role1 as $key2 => $value2) {                                                                    
                                      if ($value2['accType'] == 1) { 
                                      $query12 = mysqli_query($con, "SELECT * FROM `master_menu_access` WHERE `dept_id`=" . $value1['deptID'] . " AND `role`=" . $value2['roleID']);                           
                                           $sql12 = mysqli_fetch_object($query12);
                                           $arr15 = unserialize($sql12->mnu_id);
                                           if($arr15==''){
                                              $arr15 = array('');
                                          }
                                           foreach ($arr15 as $key3 => $value3) {                                                
                                            if ($value3['accType'] === 0) { 
                                                unset($arr15[$key3]);                                    
                                            }                                           
                                        } 
                                           $arr2 = array_merge($arr2 , $arr15);                                    
                                      }
                                   }                                
                               } 
                                
                        $arr14 = unserialize($sql->dept_id);
                        if($arr10==''){
                                              $arr10 = array('');
                                          }  
                               if($arr14==''){
                                 $result = array_merge($arr, $arr6, $arr10);
                               } else{
                                 $result = array_merge($arr, $arr6, $arr10, $arr2);
                               }                               
                               foreach ($result as $key => $value) {
                                if ($value['accType'] === 0) {
                                    unset($result[$key]);                                    
                                }                               
                            } 
                        $output = createTreeView4(0, $menus, $result, $con);
                        
                        // Add numbering
                        $counter = 1;
                        $rows = explode('</tr>', $output);
                        foreach ($rows as $row) {
                            if (trim($row) != '' && strpos($row, '<td>') !== false) {
                                echo '<tr><td style="text-align: center;">' . $counter . '</td>' . str_replace('<tr>', '', $row) . '</tr>';
                                $counter++;
                            }
                        }
                    }
                    else {
                        $query = mysqli_query($con, "SELECT `mnu_id` FROM `master_menu_access` WHERE `dept_id`= '$dept' AND `role` = '$access_type'");
                        $sql = mysqli_fetch_object($query);
                        $arr = unserialize($sql->mnu_id);                        
                        if($arr==''){
                                              $arr = array('');
                                          } 
                        $query6 = mysqli_query($con, "SELECT `mnu_id` FROM `master_menu_access` WHERE `dept_id`= '0'");
                        $sql6 = mysqli_fetch_object($query6);
                        $arr6 = unserialize($sql6->mnu_id);                        
                        $result = array_merge($arr, $arr6);
                              foreach ($result as $key => $value) {
                                if ($value['accType'] === 0) {
                                    unset($result[$key]);                                    
                                }                               
                            }                            
                        $output = createTreeView1(0, $menus, $result, $con);
                        
                        // Add numbering
                        $counter = 1;
                        $rows = explode('</tr>', $output);
                        foreach ($rows as $row) {
                            if (trim($row) != '' && strpos($row, '<td>') !== false) {
                                echo '<tr><td style="text-align: center;">' . $counter . '</td>' . str_replace('<tr>', '', $row) . '</tr>';
                                $counter++;
                            }
                        }
                    }
  }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php

$html = ob_get_contents();
ob_end_clean();
$html = mb_convert_encoding($html, 'UTF-8', 'UTF-8');
$stylesheet = '<style>
    table {
        border-collapse: collapse;
        width: 100%;
    }
    th, td {
        border: 1px solid black;
        padding: 5px;
    }
    th {
        background-color: #f9f9f9
    }
    td span:last-child {
    display: none;
}
</style>';

$mpdf->WriteHTML($stylesheet, 1);
// send the captured HTML from the output buffer to the mPDF class for processing.
$mpdf->WriteHTML($html, 2);
// D is for download, I is for browser output, F is for local save, S is to return as string.
$mpdf->Output('Manage_Menu_Wise_Access.pdf', 'D');
exit;

?>