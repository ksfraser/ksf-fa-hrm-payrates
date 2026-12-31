<?php
declare(strict_types=1);
require_once __DIR__ . '/ComposerDependencies.php';
\Ksfraser\FrontAccounting\HRM\PayRates\Utils\ComposerDependencies::ensure(__DIR__);
$autoload_path = dirname(__FILE__) . '/vendor/autoload.php';
if (file_exists($autoload_path)) { require_once $autoload_path; }
require_once __DIR__ . '/includes/common.inc';
require_once __DIR__ . '/includes/events.inc';
use ksfraser\RelatedTo\DTO\RelatedRecordDto;
if (!defined('SS_KSF_HRM')) {
    define('SS_KSF_HRM', 117 << 8);
}
if (!defined('SA_KSF_HRM_PAYRATE_VIEW')) {
    define('SA_KSF_HRM_PAYRATE_VIEW', SS_KSF_HRM | 28);
    define('SA_KSF_HRM_PAYRATE_MANAGE', SS_KSF_HRM | 29);
}
/**
 * @BABOK Related: BR-PR-001
 */
class hooks_ksf_FA_HRM_PayRates extends hooks {
    const RESPONDERS = array('RELATED_TO_FIELDS', 'PAYRATE_RESOLVE', 'PAYRATE_FIELDS');
    var $module_name = 'ksf_FA_HRM_PayRates';
    var $version = '1.0.0';
    /**
     * @BABOK Related: BR-PR-001
     */
    function install_tabs($app) { }
    /**
     * @BABOK Related: BR-PR-001
     */
    function install_options($app) { }
    /**
     * @BABOK Related: BR-PR-001
     */
    function install_access() {
        $security_sections[SS_KSF_HRM] = _("Pay Rate Management");
        $security_areas['SA_KSF_HRM_PAYRATE_VIEW'] = array(SA_KSF_HRM_PAYRATE_VIEW, _("View pay rates"));
        $security_areas['SA_KSF_HRM_PAYRATE_MANAGE'] = array(SA_KSF_HRM_PAYRATE_MANAGE, _("Manage pay rates"));
        return array($security_areas, $security_sections);
    }
    /**
     * @BABOK Related: BR-PR-001
     */
    function activate_extension($company, $check_only = true) {
        if ($check_only) { return true; }
        \Ksfraser\FrontAccounting\HRM\PayRates\Utils\ComposerDependencies::ensure(__DIR__);
        $this->update_databases($company, array('0_hrm_employee_pay_rates.sql' => array('hrm_employee_pay_rates')), false);
        return true;
    }
    private function ensure_composer_dependencies() {
        \Ksfraser\FrontAccounting\HRM\PayRates\Utils\ComposerDependencies::ensure(__DIR__);
    }
    /**
     * @BABOK Related: BR-PR-001
     */
    public function getModuleConstants(&$data, $opts = null) {
        $data['constants'] = array('SS_KSF_HRM' => SS_KSF_HRM, 'SA_KSF_HRM_PAYRATE_VIEW' => SA_KSF_HRM_PAYRATE_VIEW, 'SA_KSF_HRM_PAYRATE_MANAGE' => SA_KSF_HRM_PAYRATE_MANAGE);
        return true;
    }
    /**
     * @BABOK Related: BR-PR-001
     */
    public function getModuleCapabilities(&$data, $opts = null) {
        $data['capabilities'] = self::RESPONDERS;
        return true;
    }
    /**
     * @BABOK Related: BR-PR-001
     */
    public function hasCapability(&$data, $opts) {
        $capability = is_array($opts) && isset($opts['capability']) ? $opts['capability'] : null;
        if ($capability === null && isset($data['capability'])) { $capability = $data['capability']; }
        $data['has_capability'] = in_array($capability, self::RESPONDERS, true);
        return $data['has_capability'];
    }
    /**
     * @BABOK Related: BR-PR-001
     */
    public function respondToCapabilityRequest(&$data, $opts = null) {
        $request = is_array($opts) && isset($opts['request']) ? $opts['request'] : (isset($data['request']) ? $data['request'] : 'capabilities');
        $data['request'] = $request;
        $data['module'] = $this->module_name;
        if (strpos($request, 'has:') === 0) { return $this->hasCapability($data, array('capability' => substr($request, 4))); }
        switch ($request) {
            case 'capabilities': return $this->getModuleCapabilities($data, $opts);
            case 'constants': return $this->getModuleConstants($data, $opts);
            default: $data['error'] = 'Unknown request type: ' . $request; return null;
        }
    }
    /**
     * @BABOK Related: BR-PR-002
     */
    public function RELATED_TO_FIELDS(&$data, $opts = null) {
        if (!isset($data['module']) || !is_string($data['module'])) { $data['error'] = 'RELATED_TO_FIELDS requires data[module]'; return null; }
        if (!isset($data['type']) || !is_string($data['type'])) { $data['error'] = 'RELATED_TO_FIELDS requires data[type]'; return null; }
        if ($data['type'] !== 'employee_pay_rate') { return null; }
        if (!isset($data['fields']) || !is_array($data['fields'])) { $data['fields'] = array(); }
        // Pay rate fields include grade code resolved through CodeMaster
        $data['fields'] = array_merge($data['fields'], array(
            'employeeId' => _('Employee'),
            'gradeCode' => _('Grade Code'),
            'gradeName' => _('Grade Name'),
            'percentage' => _('Percentage'),
            'effectiveDate' => _('Effective Date'),
            'calculatedRate' => _('Calculated Rate'),
        ));
        return null;
    }
    /**
     * @BABOK Related: BR-PR-001
     * @BABOK Related: BR-PR-002
     * @BABOK Related: BR-PR-003
     */
    public function PAYRATE_RESOLVE(&$data, $opts = null) {
        if (!isset($data['pay_rate_id']) || !is_numeric($data['pay_rate_id'])) { $data['error'] = 'PAYRATE_RESOLVE requires data[pay_rate_id]'; return null; }
        if (!isset($data['dto']) || !$data['dto'] instanceof RelatedRecordDto) { $data['error'] = 'PAYRATE_RESOLVE requires data[dto] as RelatedRecordDto'; return null; }
        $service = new \Ksfraser\FrontAccounting\HRM\PayRates\Service\PayRateService();
        $data['result'] = $service->resolveById((int) $data['pay_rate_id'], $data['dto']);
        return null;
    }
    /**
     * @BABOK Related: BR-PR-002
     */
    public function PAYRATE_FIELDS(&$data, $opts = null) {
        $data['fields'] = array(
            'employeeId' => _('Employee'),
            'gradeCode' => _('Grade Code'),
            'gradeName' => _('Grade Name'),
            'percentage' => _('Percentage'),
            'effectiveDate' => _('Effective Date'),
            'calculatedRate' => _('Calculated Rate'),
        );
        return null;
    }
}

/**
 * hrm_register_tabs - allows other modules to register their tabs with CRM.
 *
 * @param array &$data Modified by reference; 'tabs' array is appended to.
 */
function hrm_register_tabs(&$data)
{
    if (!isset($data['tabs']) || !is_array($data['tabs'])) {
        $data['tabs'] = [];
    }
    // Pay Rates module registers its tab here
}
