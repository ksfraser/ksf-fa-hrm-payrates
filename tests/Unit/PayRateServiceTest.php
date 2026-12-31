<?php
declare(strict_types=1);
namespace Ksfraser\FrontAccounting\HRM\PayRates\Tests\Unit;
use Ksfraser\FrontAccounting\HRM\PayRates\Repository\PayRateRepository;
use Ksfraser\FrontAccounting\HRM\PayRates\Service\PayRateService;
use ksfraser\RelatedTo\DTO\RelatedRecordDto;
use PHPUnit\Framework\TestCase;
class PayRateServiceTest extends TestCase {
    protected function setUp(): void { \DbStub::reset(); }
    private function rateRow($id = 5, $name = 'Alice', $code = 'G1') {
        return ['id' => $id, 'employee_id' => 'E1', 'employee_name' => $name, 'grade_code' => $code,
            'percentage' => '100', 'effective_date' => '2026-01-01', 'end_date' => '', 'calculated_rate' => '25.00', 'is_current' => '1'];
    }
    public function testResolveByIdFoundWithCodeMasterName(): void {
        \DbStub::setRows([$this->rateRow(5, 'Alice', 'G1')]);
        \DbStub::$hookResult = ['fields' => ['name' => 'Senior Grade']];
        $service = new PayRateService();
        $result = $service->resolveById(5);
        $this->assertSame('Alice', $result['fields']['employeeId']);
        $this->assertSame('G1', $result['fields']['gradeCode']);
        $this->assertSame('Senior Grade', $result['fields']['gradeName']);
        $this->assertSame('100', $result['fields']['percentage']);
        $this->assertSame('2026-01-01', $result['fields']['effectiveDate']);
        $this->assertSame('25.00', $result['fields']['calculatedRate']);
        $this->assertSame('Alice — G1', $result['label']);
        $this->assertSame('/modules/ksf_FA_HRM_PayRates/pages/pay_rate_form.php?action=edit&pay_rate_id=5', $result['url']);
        $this->assertInstanceOf(RelatedRecordDto::class, $result['dto']);
        $this->assertSame('5', $result['dto']->rhsId);
        \DbStub::$hookResult = null;
    }
    public function testResolveByIdFallsBackToGradeCode(): void {
        \DbStub::setRows([$this->rateRow(5, 'Alice', 'G1')]);
        $service = new PayRateService();
        $result = $service->resolveById(5);
        $this->assertSame('G1', $result['fields']['gradeName']);
    }
    public function testResolveByIdNotFound(): void {
        \DbStub::setRows([]);
        $service = new PayRateService();
        $result = $service->resolveById(99);
        $this->assertSame('Pay Rate #99', $result['label']);
        $this->assertSame('#', $result['url']);
        $this->assertInstanceOf(RelatedRecordDto::class, $result['dto']);
    }
    public function testListAll(): void {
        \DbStub::setRows([$this->rateRow(1, 'Alice', 'G1'), $this->rateRow(2, 'Bob', 'G2')]);
        $service = new PayRateService();
        $results = $service->listAll();
        $this->assertCount(2, $results);
        $this->assertSame(1, $results[0]['id']);
        $this->assertSame('Alice', $results[0]['fields']['employeeId']);
        $this->assertSame(2, $results[1]['id']);
        $this->assertSame('Bob', $results[1]['fields']['employeeId']);
        $this->assertInstanceOf(RelatedRecordDto::class, $results[0]['dto']);
    }
    public function testListAllEmpty(): void {
        \DbStub::setRows([]);
        $service = new PayRateService();
        $this->assertSame([], $service->listAll());
    }
    public function testGetCurrentForEmployee(): void {
        \DbStub::setRows([$this->rateRow(5, 'Alice', 'G1')]);
        \DbStub::$hookResult = ['fields' => ['name' => 'Senior Grade']];
        $service = new PayRateService();
        $result = $service->getCurrentForEmployee('E1');
        $this->assertSame(5, $result['id']);
        $this->assertSame('G1', $result['gradeCode']);
        $this->assertSame('Senior Grade', $result['gradeName']);
        $this->assertSame(100.0, $result['percentage']);
        $this->assertSame(25.0, $result['calculatedRate']);
        $this->assertSame('2026-01-01', $result['effectiveDate']);
        \DbStub::$hookResult = null;
    }
    public function testGetCurrentForEmployeeNotFound(): void {
        \DbStub::setRows([]);
        $service = new PayRateService();
        $this->assertNull($service->getCurrentForEmployee('E1'));
    }
    public function testFieldMapEqualsLabelMap(): void {
        $service = new PayRateService();
        $this->assertSame($service->labelMap(), $service->fieldMap());
    }
    public function testLabelMapKeysAndValues(): void {
        $service = new PayRateService();
        $this->assertSame([
            'employeeId' => 'Employee',
            'gradeCode' => 'Grade Code',
            'gradeName' => 'Grade Name',
            'percentage' => 'Percentage',
            'effectiveDate' => 'Effective Date',
            'calculatedRate' => 'Calculated Rate',
        ], $service->labelMap());
    }
}
