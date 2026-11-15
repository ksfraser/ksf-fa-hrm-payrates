<?php
declare(strict_types=1);
namespace Ksfraser\FrontAccounting\HRM\PayRates\Tests\Unit;
use Ksfraser\FrontAccounting\HRM\PayRates\Repository\PayRateRepository;
use PHPUnit\Framework\TestCase;
class PayRateRepositoryTest extends TestCase {
    protected function setUp(): void { \DbStub::reset(); }
    public function testFindAllReturnsRows(): void {
        \DbStub::setRows([[
            'id' => 1, 'employee_id' => 'E1', 'grade_code' => 'G1', 'percentage' => '100',
            'effective_date' => '2026-01-01', 'end_date' => '', 'calculated_rate' => '25.00', 'is_current' => '1',
        ]]);
        $repo = new PayRateRepository();
        $rows = $repo->findAll();
        $this->assertCount(1, $rows);
        $this->assertSame('E1', $rows[0]['employee_id']);
        $this->assertStringContainsString('hrm_employee_pay_rates', \DbStub::$lastSql);
    }
    public function testFindAllDbFailureReturnsEmpty(): void {
        \DbStub::$queryResult = false;
        $repo = new PayRateRepository();
        $this->assertSame([], $repo->findAll());
    }
    public function testFindByIdReturnsRow(): void {
        \DbStub::setRows([['id' => 5, 'employee_id' => 'E1', 'grade_code' => 'G1', 'percentage' => '100', 'effective_date' => '2026-01-01', 'end_date' => '', 'calculated_rate' => '25.00', 'is_current' => '1']]);
        $repo = new PayRateRepository();
        $row = $repo->findById(5);
        $this->assertSame(5, $row['id']);
        $this->assertStringContainsString('WHERE id = 5', \DbStub::$lastSql);
    }
    public function testFindByIdNotFoundReturnsNull(): void {
        \DbStub::setRows([]);
        $repo = new PayRateRepository();
        $this->assertNull($repo->findById(99));
    }
    public function testFindByEmployeeReturnsRows(): void {
        \DbStub::setRows([
            ['id' => 1, 'employee_id' => 'E1', 'grade_code' => 'G1', 'percentage' => '100', 'effective_date' => '2026-01-01', 'end_date' => '', 'calculated_rate' => '25.00', 'is_current' => '1'],
            ['id' => 2, 'employee_id' => 'E1', 'grade_code' => 'G1', 'percentage' => '110', 'effective_date' => '2026-02-01', 'end_date' => '', 'calculated_rate' => '27.50', 'is_current' => '0'],
        ]);
        $repo = new PayRateRepository();
        $rows = $repo->findByEmployee('E1');
        $this->assertCount(2, $rows);
        $this->assertStringContainsString("WHERE employee_id = ", \DbStub::$lastSql);
    }
    public function testFindByEmployeeEmpty(): void {
        \DbStub::setRows([]);
        $repo = new PayRateRepository();
        $this->assertSame([], $repo->findByEmployee('E1'));
    }
    public function testFindCurrentByEmployeeReturnsRow(): void {
        \DbStub::setRows([['id' => 3, 'employee_id' => 'E1', 'grade_code' => 'G1', 'percentage' => '100', 'effective_date' => '2026-01-01', 'end_date' => null, 'calculated_rate' => '25.00', 'is_current' => '1']]);
        $repo = new PayRateRepository();
        $row = $repo->findCurrentByEmployee('E1');
        $this->assertSame(3, $row['id']);
        $this->assertStringContainsString('is_current = 1', \DbStub::$lastSql);
    }
    public function testFindCurrentByEmployeeNotFoundReturnsNull(): void {
        \DbStub::setRows([]);
        $repo = new PayRateRepository();
        $this->assertNull($repo->findCurrentByEmployee('E1'));
    }
    public function testSaveReturnsInsertId(): void {
        \DbStub::$insertId = 9;
        $repo = new PayRateRepository();
        $id = $repo->save(['employee_id' => 'E1', 'grade_code' => 'G1', 'percentage' => '100', 'effective_date' => '2026-01-01', 'end_date' => '', 'calculated_rate' => '25.00', 'is_current' => 1]);
        $this->assertSame(9, $id);
        $this->assertStringContainsString('INSERT INTO', \DbStub::$lastSql);
        $this->assertStringContainsString('hrm_employee_pay_rates', \DbStub::$lastSql);
    }
    public function testSaveUnmarksOthersWhenCurrent(): void {
        $repo = new PayRateRepository();
        $repo->save(['employee_id' => 'E1', 'is_current' => 1]);
        $this->assertSame(2, \DbStub::$queryCalls);
    }
    public function testUpdateCallsDbQuery(): void {
        $repo = new PayRateRepository();
        $repo->update(2, ['percentage' => '110']);
        $this->assertStringContainsString('UPDATE', \DbStub::$lastSql);
        $this->assertStringContainsString('hrm_employee_pay_rates', \DbStub::$lastSql);
        $this->assertStringContainsString('WHERE id = 2', \DbStub::$lastSql);
    }
    public function testUpdateNoSetsDoesNothing(): void {
        $repo = new PayRateRepository();
        $repo->update(2, []);
        $this->assertNull(\DbStub::$lastSql);
    }
    public function testDeleteCallsDbQuery(): void {
        $repo = new PayRateRepository();
        $repo->delete(7);
        $this->assertStringContainsString('DELETE FROM', \DbStub::$lastSql);
        $this->assertStringContainsString('hrm_employee_pay_rates', \DbStub::$lastSql);
        $this->assertStringContainsString('WHERE id = 7', \DbStub::$lastSql);
    }
}
