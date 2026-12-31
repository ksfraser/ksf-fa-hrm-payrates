<?php
declare(strict_types=1);
namespace Ksfraser\FrontAccounting\HRM\PayRates\Service;
use Ksfraser\FrontAccounting\HRM\PayRates\DTO\PayRateDTO;
use Ksfraser\FrontAccounting\HRM\PayRates\Repository\PayRateRepository;
use ksfraser\RelatedTo\DTO\RelatedRecordDto;
/**
 * @BABOK Related: BR-PR-001
 * @BABOK Related: BR-PR-002
 * @BABOK Related: BR-PR-003
 */
final class PayRateService {
    private $repo;
    /**
     * @BABOK Related: BR-PR-001
     */
    public function __construct(?PayRateRepository $repo = null) { $this->repo = $repo ?? new PayRateRepository(); }
    /**
     * @BABOK Related: BR-PR-002
     */
    public function resolveById(int $id, ?RelatedRecordDto $dto = null): array {
        $row = $this->repo->findById($id);
        if ($row === null) {
            return array('dto' => new RelatedRecordDto('employee_pay_rate', '0', 'employee_pay_rate', '0', null), 'fields' => $this->fieldMap(), 'labels' => $this->labelMap(), 'url' => '#', 'label' => _('Pay Rate #') . (string) $id);
        }
        $r = PayRateDTO::fromArray($row);
        $dto = $dto ?? new RelatedRecordDto('employee_pay_rate', (string) $r->id, 'employee_pay_rate', (string) $r->id, null);
        // Resolve grade code through CodeMaster
        $gradeName = $r->gradeCode; // fallback to code value
        $gradePayload = array(
            'code_type' => 'hrm.pay_grade',
            'code_value' => $r->gradeCode,
            'dto' => new RelatedRecordDto('code_master', '0', 'code_master', '0', null),
        );
        if (function_exists('hook_invoke_all')) {
            hook_invoke_all('ksf_FA_CodeMaster', 'CODEMASTER_RESOLVE', $gradePayload);
        }
        $gradeResolved = $gradePayload['result'] ?? null;
        if ($gradeResolved !== null && is_array($gradeResolved) && isset($gradeResolved['fields']['name'])) {
            $gradeName = $gradeResolved['fields']['name'];
        }
        return array(
            'dto'    => $dto,
            'fields' => array(
                'employeeId' => $r->employeeName,
                'gradeCode' => $r->gradeCode,
                'gradeName' => $gradeName,
                'percentage' => $r->percentage,
                'effectiveDate' => $r->effectiveDate,
                'calculatedRate' => $r->calculatedRate,
            ),
            'labels' => $this->labelMap(),
            'url'    => '/modules/ksf_FA_HRM_PayRates/pages/pay_rate_form.php?action=edit&pay_rate_id=' . $r->id,
            'label'  => $r->getDisplayLabel(),
            'gradeResolved' => $gradeResolved,
        );
    }
    /**
     * @BABOK Related: BR-PR-002
     */
    public function listAll(): array {
        $rows = $this->repo->findAll();
        $results = array();
        foreach ($rows as $row) {
            $r = PayRateDTO::fromArray($row);
            // Resolve grade name through CodeMaster for each row
            $gradeName = $r->gradeCode;
            $gradePayload = array(
                'code_type' => 'hrm.pay_grade',
                'code_value' => $r->gradeCode,
                'dto' => new RelatedRecordDto('code_master', '0', 'code_master', '0', null),
            );
            if (function_exists('hook_invoke_all')) {
                hook_invoke_all('ksf_FA_CodeMaster', 'CODEMASTER_RESOLVE', $gradePayload);
            }
            $gradeResolved = $gradePayload['result'] ?? null;
            if ($gradeResolved !== null && is_array($gradeResolved) && isset($gradeResolved['fields']['name'])) {
                $gradeName = $gradeResolved['fields']['name'];
            }
            $results[] = array(
                'id'    => $r->id,
                'dto'   => new RelatedRecordDto('employee_pay_rate', (string) $r->id, 'employee_pay_rate', (string) $r->id, null),
                'fields' => array(
                    'employeeId' => $r->employeeName,
                    'gradeCode' => $r->gradeCode,
                    'gradeName' => $gradeName,
                    'percentage' => $r->percentage,
                    'effectiveDate' => $r->effectiveDate,
                    'calculatedRate' => $r->calculatedRate,
                ),
                'labels' => $this->labelMap(),
                'url'    => '/modules/ksf_FA_HRM_PayRates/pages/pay_rate_form.php?action=edit&pay_rate_id=' . $r->id,
                'label'  => $r->getDisplayLabel(),
            );
        }
        return $results;
    }
    /**
     * @BABOK Related: BR-PR-001
     * @BABOK Related: BR-PR-002
     */
    public function getCurrentForEmployee(string $employeeId): ?array {
        $row = $this->repo->findCurrentByEmployee($employeeId);
        if ($row === null) { return null; }
        $r = PayRateDTO::fromArray($row);
        // Resolve grade name through CodeMaster
        $gradePayload = array(
            'code_type' => 'hrm.pay_grade',
            'code_value' => $r->gradeCode,
            'dto' => new RelatedRecordDto('code_master', '0', 'code_master', '0', null),
        );
        if (function_exists('hook_invoke_all')) {
            hook_invoke_all('ksf_FA_CodeMaster', 'CODEMASTER_RESOLVE', $gradePayload);
        }
        $gradeResolved = $gradePayload['result'] ?? null;
        $gradeName = $r->gradeCode;
        if ($gradeResolved !== null && is_array($gradeResolved) && isset($gradeResolved['fields']['name'])) {
            $gradeName = $gradeResolved['fields']['name'];
        }
        return array(
            'id' => $r->id,
            'gradeCode' => $r->gradeCode,
            'gradeName' => $gradeName,
            'percentage' => (float) $r->percentage,
            'calculatedRate' => (float) $r->calculatedRate,
            'effectiveDate' => $r->effectiveDate,
        );
    }
    /**
     * @BABOK Related: BR-PR-002
     */
    public function fieldMap(): array { return $this->labelMap(); }
    /**
     * @BABOK Related: BR-PR-002
     */
    public function labelMap(): array {
        return array(
            'employeeId' => _('Employee'),
            'gradeCode' => _('Grade Code'),
            'gradeName' => _('Grade Name'),
            'percentage' => _('Percentage'),
            'effectiveDate' => _('Effective Date'),
            'calculatedRate' => _('Calculated Rate'),
        );
    }
}
