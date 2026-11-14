<?php
declare(strict_types=1);
namespace Ksfraser\FrontAccounting\HRM\PayRates\Tests\Unit;
use Ksfraser\FrontAccounting\HRM\PayRates\DTO\PayRateDTO;
use PHPUnit\Framework\TestCase;
class PayRateDtoTest extends TestCase {
    public function testGetDisplayLabel(): void {
        $dto = new PayRateDTO(7, 'E123', 'Alice Smith', 'S5', '115', '2026-01-01', '', '69000', true);
        $this->assertSame('Alice Smith — S5 — 115%', $dto->getDisplayLabel());
    }
    public function testGetDisplayLabelMinimal(): void {
        $dto = new PayRateDTO(3, '', '', '', '', '', '', '', true);
        $this->assertSame('Pay Rate #3', $dto->getDisplayLabel());
    }
    public function testToArrayShape(): void {
        $dto = new PayRateDTO(7, 'E123', 'Alice Smith', 'S5', '115', '2026-01-01', '', '69000', true);
        $array = $dto->toArray();
        $this->assertSame(7, $array['id']);
        $this->assertSame('E123', $array['employee_id']);
        $this->assertSame('S5', $array['grade_code']);
        $this->assertSame('115', $array['percentage']);
    }
    public function testFromArrayReconstructs(): void {
        $dto = PayRateDTO::fromArray(array('id' => 9, 'employee_id' => 'E456', 'employee_name' => 'Bob Jones', 'grade_code' => 'M3', 'percentage' => '100', 'effective_date' => '2026-06-01', 'end_date' => '', 'calculated_rate' => '80000', 'is_current' => true));
        $this->assertSame(9, $dto->id);
        $this->assertSame('E456', $dto->employeeId);
        $this->assertSame('Bob Jones', $dto->employeeName);
        $this->assertSame('M3', $dto->gradeCode);
        $this->assertSame('100', $dto->percentage);
        $this->assertTrue($dto->isCurrent);
    }
}
