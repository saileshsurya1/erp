ALTER TABLE `tend_searching` DROP `bidval`, DROP `omperiod`, DROP `penaltycls`, DROP `omterms`, DROP `tdocavl`;
ALTER TABLE `tend_searching` DROP `innmof`, DROP `geneligjv`, DROP `techeligjv`, DROP `fineligjv`, DROP `comperiod`;
ALTER TABLE `tend_searching` DROP `cstshpdoc`, DROP `procshpfee`, DROP `jvconsor`, DROP `meetpqc`;
ALTER TABLE `tend_searching` DROP `searchby`;
ALTER TABLE `tend_searching` DROP `segment`;
ALTER TABLE `tend_searching` DROP `tndrtype`;
ALTER TABLE `tend_searching` DROP `estquan`;
ALTER TABLE `tend_searching` DROP `tdoccost`, DROP `tprocfee`;
ALTER TABLE `tend_searching` DROP `testrpt`, DROP `finbidodt`, DROP `genelig`;
ALTER TABLE `tend_searching` DROP `othrcnd`;
ALTER TABLE `tend_searching` DROP `bideng`, DROP `costeng`, DROP `testeng`;
ALTER TABLE `tend_techbid_workscope` DROP `scpwrkdoc`;




ALTER TABLE `tend_searching` ADD `tndorg` INT NOT NULL AFTER `tndrid`;
ALTER TABLE `tend_searching` ADD `state` VARCHAR(50) NOT NULL AFTER `tndorg`;
ALTER TABLE `tend_searching` ADD `pubdt` DATE NOT NULL AFTER `state`;
ALTER TABLE `tend_searching` ADD `bidmeetdt` DATETIME NOT NULL AFTER `offsubdt`;
ALTER TABLE `tend_searching` ADD `tchbidodt` DATE NOT NULL AFTER `bidmeetdt`;
ALTER TABLE `tend_searching` ADD `tndrsubmode` VARCHAR(50) NOT NULL AFTER `tchbidodt`;
ALTER TABLE `tend_searching` ADD `subdt` DATETIME NOT NULL AFTER `tndrsubmode`;
ALTER TABLE `tend_searching` ADD `searchby` INT NOT NULL AFTER `subdt`;
ALTER TABLE `tend_searching` ADD `prjtyp` VARCHAR(50) NOT NULL AFTER `conemail`;
ALTER TABLE `tend_searching` ADD `segment` VARCHAR(50) NOT NULL AFTER `prjtyp`;
ALTER TABLE `tend_searching` ADD `tndrtype` VARCHAR(50) NOT NULL AFTER `segment`;
ALTER TABLE `tend_searching` ADD `typeoftd` VARCHAR(50) NOT NULL AFTER `tndrtype`;
ALTER TABLE `tend_searching` ADD `estquan` INT NOT NULL AFTER `typeoftd`;
ALTER TABLE `tend_searching` ADD `genelig` TEXT NOT NULL AFTER `finelig`;
ALTER TABLE `tend_searching` ADD `qfyst` VARCHAR(50) NOT NULL AFTER `genelig`;