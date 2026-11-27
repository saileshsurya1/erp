SELECT *  FROM `hr_att_aprvl_history` WHERE `aprvl_status` = 4 OR `aprvl_status` = 3 ORDER BY `id` DESC

SELECT b.*  FROM `hr_attendance_manual_mstr` a, `hr_att_aprvl_history` b WHERE a.`id`=b.`manual_id` AND (`aprvl_status` = 4 OR `aprvl_status` = 3) ORDER BY `id` DESC

UPDATE hr_attendance_manual_mstr a
JOIN hr_att_aprvl_history b ON a.id = b.manual_id
SET a.in_approve_by = CASE 
                        WHEN b.typ = 'in' THEN b.created_by 
                        ELSE a.in_approve_by 
                      END,
    a.out_approve_by = CASE 
                         WHEN b.typ = 'out' THEN b.created_by 
                         ELSE a.out_approve_by 
                       END 
WHERE b.aprvl_status IN (3, 4);

UPDATE hr_attendance_manual_mstr a JOIN hr_att_aprvl_history b ON a.id = b.manual_id SET a.in_approve_by = CASE WHEN b.typ = 'in' THEN b.created_by ELSE a.in_approve_by END, a.out_approve_by = CASE WHEN b.typ = 'out' THEN b.created_by ELSE a.out_approve_by END WHERE b.aprvl_status IN (3, 4)

SELECT in_approve_by,out_approve_by FROM `hr_attendance_manual_mstr` WHERE in_approve_by != 0 OR out_approve_by != 0

SELECT IIF(500<1000, 5, 10);

october 

ALTER TABLE `hr_manpower_requisition` ADD `org_id` INT(11) NULL DEFAULT NULL AFTER `location`;
ALTER TABLE `hr_manpowerreq_message` ADD `ip_address` VARCHAR(100) NULL AFTER `stage_remark`;

29-10-2024
UPDATE hr_attendance_manual_mstr 
SET refin = CONCAT(mstr_emp_id, '-', pdate, '-in'),
    refout = CONCAT(mstr_emp_id, '-', pdate, '-out')
WHERE 1;
ALTER TABLE `hr_attendance_manual_mstr` ADD `refin` VARCHAR(50) NULL DEFAULT NULL AFTER `in_stage`;
ALTER TABLE `hr_attendance_manual_mstr` ADD `refout` VARCHAR(50) NULL DEFAULT NULL AFTER `out_stage`;

ALTER TABLE `hr_att_aprvl_history` ADD `refid` VARCHAR(50) NULL AFTER `manual_id`;
UPDATE hr_att_aprvl_history 
SET refid = CONCAT(mstr_id, '-', pdate,  '-',typ)
WHERE 1


UPDATE hr_attendance_manual_mstr
SET refin = CASE 
                WHEN in_status<>'0' THEN CONCAT(mstr_emp_id, '-', pdate, '-in')
                ELSE refin 
              END,
    refout = CASE 
                WHEN out_status<>'0' THEN CONCAT(mstr_emp_id, '-', pdate, '-out')
                ELSE refout
              END
WHERE 1;
UPDATE `hr_attendance_manual_mstr` SET `refin`=NULL,`refout`=NULL WHERE 1
ALTER TABLE hr_attendance_manual_mstr CHANGE in_app_status in_app_status VARCHAR(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT '0';
ALTER TABLE hr_attendance_manual_mstr CHANGE out_app_status out_app_status VARCHAR(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT '0';

ALTER TABLE `pur_vendor_assessment` ADD `uniq_id` VARCHAR(50) NULL AFTER `id`;
ALTER TABLE `pur_vendor_assessments_info` ADD `message` VARCHAR(100) NULL AFTER `vendor_signature`;