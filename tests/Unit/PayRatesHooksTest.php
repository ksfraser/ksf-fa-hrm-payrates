<?php
declare(strict_types=1);
namespace Ksfraser\FrontAccounting\HRM\PayRates\Tests\Unit;
use ksfraser\RelatedTo\DTO\RelatedRecordDto;
use PHPUnit\Framework\TestCase;
require_once __DIR__ . '/../../hooks.php';
class PayRatesHooksTest extends TestCase {
    protected function setUp(): void { \DbStub::reset(); }
    private function hooks(): \hooks_ksf_FA_HRM_PayRates {
        return new \hooks_ksf_FA_HRM_PayRates();
    }
    public function testRespondersConstant(): void {
        $responders = \hooks_ksf_FA_HRM_PayRates::RESPONDERS;
        $this->assertTrue(in_array('RELATED_TO_FIELDS', $responders, true));
        $this->assertTrue(in_array('PAYRATE_RESOLVE', $responders, true));
        $this->assertTrue(in_array('PAYRATE_FIELDS', $responders, true));
    }
    public function testRelatedToFieldsEmployeePayRateType(): void {
        $data = ['module' => 'ksf_FA_HRM_PayRates', 'type' => 'employee_pay_rate', 'fields' => []];
        $this->hooks()->RELATED_TO_FIELDS($data);
        $this->assertSame('Employee', $data['fields']['employeeId']);
        $this->assertSame('Grade Code', $data['fields']['gradeCode']);
        $this->assertSame('Calculated Rate', $data['fields']['calculatedRate']);
    }
    public function testRelatedToFieldsNonEmployeePayRateTypeNoOp(): void {
        $data = ['module' => 'x', 'type' => 'payroll', 'fields' => ['a' => 1]];
        $this->hooks()->RELATED_TO_FIELDS($data);
        $this->assertSame(['a' => 1], $data['fields']);
    }
    public function testRelatedToFieldsMissingModuleError(): void {
        $data = ['type' => 'employee_pay_rate'];
        $this->hooks()->RELATED_TO_FIELDS($data);
        $this->assertArrayHasKey('error', $data);
    }
    public function testPayrateResolve(): void {
        \DbStub::setRows([['id' => 8, 'employee_id' => 'E1', 'employee_name' => 'Dana', 'grade_code' => 'G2', 'percentage' => '100', 'effective_date' => '2026-01-01', 'end_date' => '', 'calculated_rate' => '30.00', 'is_current' => '1']]);
        $dto = new RelatedRecordDto('employee_pay_rate', '0', 'employee_pay_rate', '0', null);
        $data = ['pay_rate_id' => 8, 'dto' => $dto];
        $this->hooks()->PAYRATE_RESOLVE($data);
        $this->assertArrayHasKey('result', $data);
        $this->assertSame('Dana', $data['result']['fields']['employeeId']);
        $this->assertSame('G2', $data['result']['fields']['gradeCode']);
        $this->assertSame('Dana — G2', $data['result']['label']);
        $this->assertSame($dto, $data['result']['dto']);
    }
    public function testPayrateResolveMissingPayRateIdError(): void {
        $data = ['dto' => new RelatedRecordDto('employee_pay_rate', '0', 'employee_pay_rate', '0', null)];
        $this->hooks()->PAYRATE_RESOLVE($data);
        $this->assertArrayHasKey('error', $data);
    }
    public function testPayrateResolveMissingDtoError(): void {
        $data = ['pay_rate_id' => 8];
        $this->hooks()->PAYRATE_RESOLVE($data);
        $this->assertArrayHasKey('error', $data);
    }
    public function testPayrateResolveNonNumericError(): void {
        $data = ['pay_rate_id' => 'xyz', 'dto' => new RelatedRecordDto('employee_pay_rate', '0', 'employee_pay_rate', '0', null)];
        $this->hooks()->PAYRATE_RESOLVE($data);
        $this->assertArrayHasKey('error', $data);
    }
    public function testPayrateFields(): void {
        $data = ['fields' => []];
        $this->hooks()->PAYRATE_FIELDS($data);
        $this->assertSame('Employee', $data['fields']['employeeId']);
        $this->assertSame('Calculated Rate', $data['fields']['calculatedRate']);
    }
}
