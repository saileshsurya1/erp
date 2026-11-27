<?php 
require_once('../auth.php'); 
require_once('../config.php'); 
include "dbFun.php";
$db = new Dbfun($con);
$sessionid=$_SESSION['ERP_SESS_ID'];

if ( $_POST['tab_type']=='EPC' ) { ?>

    <h3>Construction</h3>
    <table></table>

<?php }

if ( $_POST['tab_type']=='my_request' ) 
{

    $result = mysqli_query($con,"SELECT bl_prnt.*, prj.pname, sub_prj.spname, emp.fullname
                FROM prj_billprint AS bl_prnt
                LEFT JOIN prj_project AS prj ON bl_prnt.project_id = prj.id
                LEFT JOIN prj_subproject AS sub_prj ON bl_prnt.sp_id = sub_prj.id
                LEFT JOIN mstr_emp AS emp ON bl_prnt.collection_exe = emp.id
                WHERE bl_prnt.prprd_by_id='".$sessionid."'
                ORDER BY bl_prnt.id DESC");
}

?>





