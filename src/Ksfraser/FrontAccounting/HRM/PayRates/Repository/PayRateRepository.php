<?php
declare(strict_types=1);
namespace Ksfraser\FrontAccounting\HRM\PayRates\Repository;
/**
 * @BABOK Related: BR-PR-001
 */
final class PayRateRepository {
    private string $table = 'hrm_employee_pay_rates';
    /**
     * @BABOK Related: BR-PR-001
     */
    public function findAll(): array {
        if (!function_exists('db_query') || !defined('TB_PREF')) { return array(); }
        $sql = "SELECT * FROM " . TB_PREF . $this->table . " ORDER BY effective_date DESC, id DESC";
        $result = db_query($sql, 'Could not load pay rates');
        if ($result === false) { return array(); }
        $rows = array();
        while (($row = db_fetch_assoc($result)) !== false && $row !== null) { $rows[] = $row; }
        return $rows;
    }
    /**
     * @BABOK Related: BR-PR-001
     */
    public function findById(int $id): ?array {
        if (!function_exists('db_query') || !defined('TB_PREF')) { return null; }
        $sql = "SELECT * FROM " . TB_PREF . $this->table . " WHERE id = " . (int) $id;
        $result = db_query($sql, 'Could not load pay rate');
        if ($result === false) { return null; }
        $row = db_fetch_assoc($result);
        return $row === false ? null : $row;
    }
    /**
     * @BABOK Related: BR-PR-001
     */
    public function findByEmployee(string $employeeId): array {
        if (!function_exists('db_query') || !defined('TB_PREF')) { return array(); }
        $sql = "SELECT * FROM " . TB_PREF . $this->table . " WHERE employee_id = " . $this->escape($employeeId) . " ORDER BY effective_date DESC";
        $result = db_query($sql, 'Could not load pay rates by employee');
        if ($result === false) { return array(); }
        $rows = array();
        while (($row = db_fetch_assoc($result)) !== false && $row !== null) { $rows[] = $row; }
        return $rows;
    }
    /**
     * @BABOK Related: BR-PR-001
     */
    public function findCurrentByEmployee(string $employeeId): ?array {
        if (!function_exists('db_query') || !defined('TB_PREF')) { return null; }
        $today = date('Y-m-d');
        $sql = "SELECT * FROM " . TB_PREF . $this->table . " WHERE employee_id = " . $this->escape($employeeId)
            . " AND is_current = 1 AND (end_date IS NULL OR end_date >= '" . $today . "')"
            . " ORDER BY effective_date DESC LIMIT 1";
        $result = db_query($sql, 'Could not load current pay rate');
        if ($result === false) { return null; }
        $row = db_fetch_assoc($result);
        return $row === false ? null : $row;
    }
    /**
     * @BABOK Related: BR-PR-001
     */
    public function save(array $data): int {
        if (!function_exists('db_query') || !defined('TB_PREF')) { return 0; }
        // When marking current, unmark others for this employee
        if (!empty($data['is_current'])) {
            db_query("UPDATE " . TB_PREF . $this->table . " SET is_current = 0 WHERE employee_id = " . $this->escape($data['employee_id'] ?? ''));
        }
        $sql = "INSERT INTO " . TB_PREF . $this->table . " (
                employee_id, grade_code, percentage, effective_date, end_date, calculated_rate, is_current)
            VALUES ("
            . $this->escape($data['employee_id'] ?? '') . ", "
            . $this->escape($data['grade_code'] ?? '') . ", "
            . $this->escape($data['percentage'] ?? '100') . ", "
            . $this->escape($data['effective_date'] ?? '') . ", "
            . $this->escape($data['end_date'] ?? '') . ", "
            . $this->escape($data['calculated_rate'] ?? '0') . ", "
            . (isset($data['is_current']) ? (int)$data['is_current'] : 1) . ")";
        db_query($sql, 'Could not save pay rate');
        return db_insert_id();
    }
    /**
     * @BABOK Related: BR-PR-001
     */
    public function update(int $id, array $data): void {
        if (!function_exists('db_query') || !defined('TB_PREF')) { return; }
        $sets = [];
        foreach (['employee_id', 'grade_code', 'percentage', 'effective_date', 'end_date', 'calculated_rate', 'is_current'] as $col) {
            if (array_key_exists($col, $data)) {
                $val = ($col === 'is_current') ? (int)$data[$col] : $this->escape($data[$col]);
                $sets[] = "$col = $val";
            }
        }
        if (empty($sets)) { return; }
        if (!empty($data['is_current'])) {
            db_query("UPDATE " . TB_PREF . $this->table . " SET is_current = 0 WHERE employee_id = " . $this->escape($data['employee_id'] ?? ''));
        }
        $sql = "UPDATE " . TB_PREF . $this->table . " SET " . implode(', ', $sets) . " WHERE id = " . (int) $id;
        db_query($sql, 'Could not update pay rate');
    }
    /**
     * @BABOK Related: BR-PR-001
     */
    public function delete(int $id): void {
        if (!function_exists('db_query') || !defined('TB_PREF')) { return; }
        $sql = "DELETE FROM " . TB_PREF . $this->table . " WHERE id = " . (int) $id;
        db_query($sql, 'Could not delete pay rate');
    }
    private function escape($value): string {
        return function_exists('db_escape') ? db_escape($value) : addslashes((string) $value);
    }
}
