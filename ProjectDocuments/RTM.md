# RTM — ksf_FA_HRM_PayRates

**Module:** `ksf_FA_HRM_PayRates`
**Version:** `1.0.0`
**Requirement definitions:** `ProjectDocuments/Requirements.md`

| BR | Requirement | Implementation | Tests | Status |
|----|-------------|----------------|-------|--------|
| BR-PR-001 | Employee pay rate assignments | `DTO/PayRateDTO`, `Repository/PayRateRepository`, `Service/PayRateService::getCurrentForEmployee()` | `tests/Unit/PayRateDtoTest.php` | IMPLEMENTED |
| BR-PR-002 | Resolved DTO for RelatedTo | `Service/PayRateService::resolveById()`, `::listAll()`, `::getCurrentForEmployee()`, `::fieldMap()` | `tests/Unit/PayRateDtoTest.php` | IMPLEMENTED |
| BR-PR-003 | Cross-reference design | `Service/PayRateService` CodeMaster grade-code resolution | `tests/Unit/PayRateDtoTest.php` | IMPLEMENTED |
