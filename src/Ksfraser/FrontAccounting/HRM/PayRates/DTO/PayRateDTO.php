<?php
declare(strict_types=1);
namespace Ksfraser\FrontAccounting\HRM\PayRates\DTO;
/**
 * @BABOK Related: BR-PR-001
 * @BABOK Related: BR-PR-002
 */
final class PayRateDTO {
    public $id;
    public $employeeId;
    public $employeeName;
    public $gradeCode;
    public $percentage;
    public $effectiveDate;
    public $endDate;
    public $calculatedRate;
    public $isCurrent;
    /**
     * @BABOK Related: BR-PR-001
     */
    public function __construct(int $id, string $employeeId = '', string $employeeName = '', string $gradeCode = '', string $percentage = '100', string $effectiveDate = '', string $endDate = '', string $calculatedRate = '0', bool $isCurrent = true) {
        $this->id = $id; $this->employeeId = $employeeId; $this->employeeName = $employeeName; $this->gradeCode = $gradeCode;
        $this->percentage = $percentage; $this->effectiveDate = $effectiveDate; $this->endDate = $endDate;
        $this->calculatedRate = $calculatedRate; $this->isCurrent = $isCurrent;
    }
    /**
     * @BABOK Related: BR-PR-002
     */
    public function getDisplayLabel(): string {
        $parts = array();
        if ($this->employeeName !== '') { $parts[] = $this->employeeName; }
        if ($this->gradeCode !== '') { $parts[] = $this->gradeCode; }
        if ($this->percentage !== '' && $this->percentage !== '100') { $parts[] = $this->percentage . '%'; }
        return $parts === [] ? _('Pay Rate #') . (string) $this->id : implode(' — ', $parts);
    }
    /**
     * @BABOK Related: BR-PR-001
     */
    public function toArray(): array {
        return array('id' => $this->id, 'employee_id' => $this->employeeId, 'employee_name' => $this->employeeName, 'grade_code' => $this->gradeCode, 'percentage' => $this->percentage, 'effective_date' => $this->effectiveDate, 'end_date' => $this->endDate, 'calculated_rate' => $this->calculatedRate, 'is_current' => $this->isCurrent);
    }
    /**
     * @BABOK Related: BR-PR-001
     */
    public static function fromArray(array $data): self {
        return new self((int) ($data['id'] ?? 0), (string) ($data['employee_id'] ?? ''), (string) ($data['employee_name'] ?? ''), (string) ($data['grade_code'] ?? ''), (string) ($data['percentage'] ?? '100'), (string) ($data['effective_date'] ?? ''), (string) ($data['end_date'] ?? ''), (string) ($data['calculated_rate'] ?? '0'), !empty($data['is_current']));
    }
}
