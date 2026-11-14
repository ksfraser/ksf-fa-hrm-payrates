<?php
declare(strict_types=1);
namespace Ksfraser\FrontAccounting\HRM\PayRates\Service;
use Ksfraser\FrontAccounting\HRM\PayRates\DTO\PayRateDTO;
use Ksfraser\FrontAccounting\HRM\PayRates\Repository\PayRateRepository;
use ksfraser\RelatedTo\DTO\RelatedRecordDto;
final class PayRateService {
    private $repo;
    public function __construct(?PayRateRepository $repo = null) { $this->repo = $repo ?? new PayRateRepository(); }
    public function resolveById(int $id, ?RelatedRecordDto $dto = null): array {
        $row = $this->repo->findById($id);
        if ($row === null) {
            return array('dto' => new RelatedRecordDto('employee_pay_rate', '0', 'employee_pay_rate', '0', null), 'fields' => $this->fieldMap(), 'labels' => $this->labelMap(), 'url' => '#', 'label' => _('Pay Rate #') . (string) $id);
        }
        $r = PayRateDTO::fromArray($row);
        $dto = $dto ?? new RelatedRecordDto('employee_pay_rate', (string) $r->id, 'employee_pay_rate', (string) $r->id, null);
        return array('dto' => $dto, 'fields' => array('employeeId' => $r->employeeName, 'gradeCode' => $r->gradeCode, 'percentage' => $r->percentage, 'effectiveDate' => $r->effectiveDate, 'calculatedRate' => $r->calculatedRate), 'labels' => $this->labelMap(), 'url' => '/modules/ksf_FA_HRM_PayRates/pages/pay_rate_form.php?action=edit&pay_rate_id=' . $r->id, 'label' => $r->getDisplayLabel());
    }
    public function listAll(): array {
        $rows = $this->repo->findAll();
        $results = array();
        foreach ($rows as $row) {
            $r = PayRateDTO::fromArray($row);
            $results[] = array('id' => $r->id, 'dto' => new RelatedRecordDto('employee_pay_rate', (string) $r->id, 'employee_pay_rate', (string) $r->id, null), 'fields' => array('employeeId' => $r->employeeName, 'gradeCode' => $r->gradeCode, 'percentage' => $r->percentage, 'effectiveDate' => $r->effectiveDate, 'calculatedRate' => $r->calculatedRate), 'labels' => $this->labelMap(), 'url' => '/modules/ksf_FA_HRM_PayRates/pages/pay_rate_form.php?action=edit&pay_rate_id=' . $r->id, 'label' => $r->getDisplayLabel());
        }
        return $results;
    }
    public function getCurrentForEmployee(string $employeeId): ?array {
        $row = $this->repo->findCurrentByEmployee($employeeId);
        if ($row === null) { return null; }
        $r = PayRateDTO::fromArray($row);
        return array('id' => $r->id, 'gradeCode' => $r->gradeCode, 'percentage' => (float) $r->percentage, 'calculatedRate' => (float) $r->calculatedRate, 'effectiveDate' => $r->effectiveDate);
    }
    public function fieldMap(): array { return $this->labelMap(); }
    public function labelMap(): array {
        return array('employeeId' => _('Employee'), 'gradeCode' => _('Grade Code'), 'percentage' => _('Percentage'), 'effectiveDate' => _('Effective Date'), 'calculatedRate' => _('Calculated Rate'));
    }
}
