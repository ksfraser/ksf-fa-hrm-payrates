-- ksf_FA_HRM_PayRates: employee pay rate assignments
-- Ref-code cross-reference: employee -> grade_code (ref to 0_hrm_pay_grades) + percentage multiplier

CREATE TABLE IF NOT EXISTS `0_hrm_employee_pay_rates` (
  `id`            INT(11) NOT NULL AUTO_INCREMENT,
  `employee_id`   VARCHAR(50)  NOT NULL DEFAULT '' COMMENT 'Ref to crm_persons.id or employee ref code',
  `grade_code`    VARCHAR(20)  NOT NULL DEFAULT '' COMMENT 'Ref code to 0_hrm_pay_grades.grade_code',
  `percentage`    DECIMAL(5,2) NOT NULL DEFAULT 100 COMMENT 'Percentage of grade mid-point (e.g., 115 = 115%)',
  `effective_date` DATE        NOT NULL COMMENT 'When this rate takes effect',
  `end_date`      DATE         DEFAULT NULL COMMENT NULL = current',
  `calculated_rate` DECIMAL(15,4) NOT NULL DEFAULT 0 COMMENT 'Calculated hourly/salary rate from grade + percentage',
  `is_current`    TINYINT(1)   NOT NULL DEFAULT 1,
  `created_at`    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_employee` (`employee_id`),
  KEY `idx_grade_code` (`grade_code`),
  KEY `idx_current` (`is_current`),
  KEY `idx_effective` (`effective_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
