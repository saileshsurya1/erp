<?php
class VirtualAccountPrefix
{
    private $con;

    public function __construct($connection)
    {
        $this->con = $connection;
    }

    // ================= MAIN FUNCTION ==================
    public function createPrefix($post)
    {
        try {
            mysqli_begin_transaction($this->con);

            $data    = $this->sanitizeInput($post);

            $this->validate($data);

            $last_id = $this->insertPrefix($data);

            $req_no  = $this->generateReqNo($last_id);

            $this->insertHistory($last_id, "Request Raised", $_SERVER['REMOTE_ADDR'], $data['created_on'], $data['created_by']);

            $this->storeActivityLog($last_id, $data['created_by']);

            mysqli_commit($this->con);

            return [
                "status" => "success",
                "req_no" => $req_no
            ];
        } catch (Exception $e) {

            mysqli_rollback($this->con);

            return [
                "status" => "error",
                "message" => $e->getMessage()
            ];
        }
    }

    // ================= Sanitize Input ==================
    private function sanitizeInput($post)
    {
        return [
            "created_by"    => mysqli_real_escape_string($this->con, $post['created_by'] ?? ''),

            "bank_id"       => mysqli_real_escape_string($this->con, $post['bank_id'] ?? ''),

            "accuntno_id"   => mysqli_real_escape_string($this->con, $post['accuntno_id'] ?? ''),

            "accunt_num"    => mysqli_real_escape_string($this->con, $post['accunt_num'] ?? ''),

            "finaccunt_num" => mysqli_real_escape_string($this->con, $post['finaccunt_num'] ?? ''),

            "prefix"        => strtoupper(mysqli_real_escape_string($this->con, $post['prefix'] ?? '')),

            "created_on"    => date('Y-m-d H:i:s')
        ];
    }

    // ================= Validation ================== 
    private function validate($data)
    {

        if (empty($data['created_by']))
            throw new Exception("Created By Missing");

        if (empty($data['bank_id']))
            throw new Exception("Bank Missing");

        if (empty($data['accuntno_id']))
            throw new Exception("Account Missing");

        if (empty($data['prefix']))
            throw new Exception("Prefix Missing");

        if ($data['accunt_num'] != $data['finaccunt_num']) {
            throw new Exception(
                "Account Number & Financial Account Number should be same"
            );
        }
    }

    // ============== Insert Main Table ===============
    private function insertPrefix($data)
    {
        $query = mysqli_query($this->con, "INSERT INTO fin_beneficiary_virtual_prefixdtls (bankid, accuntno_id, prefix, status, created_by, created_on) VALUES ('{$data['bank_id']}',
                '{$data['accuntno_id']}', '{$data['prefix']}', '1', '{$data['created_by']}', '{$data['created_on']}')");

        if (!$query) {
            throw new Exception(mysqli_error($this->con));
        }

        return mysqli_insert_id($this->con);
    }

    // ============= Generate Request No and Update ===============
    private function generateReqNo($id)
    {
        $req_no = "PRFX" . $id;

        $update = mysqli_query($this->con, "UPDATE fin_beneficiary_virtual_prefixdtls SET req_no='$req_no' WHERE id='$id'");

        if (!$update) {
            throw new Exception(mysqli_error($this->con));
        }

        return $req_no;
    }

    // ================ Insert History ===============
    private function insertHistory($parent_id, $msg, $ip, $date, $user)
    {
        $query = mysqli_query($this->con, "INSERT INTO fin_beneficiary_virtual_prefixdtls_hstry (parent_id, msg, ip_address, updated_on, updated_by) VALUES('$parent_id', '$msg', '$ip', '$date', '$user')");

        if (!$query) {
            throw new Exception(mysqli_error($this->con));
        }
    }

    // =============== Store Activity Log ===============
    private function storeActivityLog($id_address, $created_by)
    {
        $activity = storeAllActivity($this->con, "Master Data", "Finance", "master_fin/virtual_account_addition/Master_Prefix/virtual_account_prefix.php?id=" . $id_address, "Raised", $_SERVER['REMOTE_ADDR'], $created_by, "Virtual Account Addition", "Prefix For Virtual Account");

        if (!$activity) {

            throw new Exception(
                "Activity Failed"
            );
        }
    }

    
}
