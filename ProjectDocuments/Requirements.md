# Business Requirements — ksf_FA_HRM_PayRates

**Package:** `ksfraser/ksf-fa-hrm-payrates`
**Version:** `1.0.0`
**Namespace:** `Ksfraser\FrontAccounting\HRM\PayRates\*`
**Module sequence:** PR (Pay Rates)

---

## BR-PR-001 — Employee pay rate assignments

**Status:** IMPLEMENTED

The system SHALL provide `ksf_FA_HRM_PayRates` as the owning module for employee
pay rate assignments. Uses ref-code cross-referencing to pay grades.

1. Each employee pay rate assignment references a pay grade by ref code (`grade_code`).
2. Each assignment carries a percentage multiplier applied to the grade's mid-point.
3. Each assignment has effective date and optional end date for dated rates.
4. Only one current rate per employee at a time (is_current enforcement).

---

## BR-PR-002 — Resolved DTO for RelatedTo

**Status:** IMPLEMENTED

Pay Rates SHALL build resolved display data for RelatedTo display.

1. Resolved data wraps a `RelatedRecordDto` with resolved fields,
   overridable labels, and a URL.
2. `fieldMap()` returns the field name => display label mapping.
3. `listAll()` returns resolved pay rate data for summary table display.
4. `getCurrentForEmployee()` returns the current rate for an employee.

---

## BR-PR-003 — Cross-reference design

**Status:** IMPLEMENTED

Pay rate assignments cross-reference pay grades by ref code (`grade_code` →
`0_hrm_pay_grades.grade_code`). No direct foreign key — ref codes resolved at
runtime through the pay grade service. The calculated rate is derived from
grade mid-point × percentage.

