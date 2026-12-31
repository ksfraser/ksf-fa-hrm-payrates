<?php

declare(strict_types=1);

namespace Ksfraser\FrontAccounting\HRM\PayRates\App;

use ksfraser\FrontAccounting\Common\App\AbstractAppShell;
use ksfraser\FrontAccounting\Common\Menu\FAModuleMenu;
use Ksfraser\FrontAccounting\HRM\PayRates\Controller\PayRateTabController;

class PayRatesAppShell extends AbstractAppShell
{
    public function __construct()
    {
        parent::__construct('pay_rate', 'index.php', 'view', 'pay_rates');

        $this->add_module(_("Pay Rates"));

        $menu = new FAModuleMenu(
            'modules/ksf_FA_HRM_PayRates/index.php',
            'view',
            ''
        );

        $menu->addItem('pay_rates', _("Pay Rates"), MENU_INQUIRY)
             ->registerWithApp($this, 'SA_PAYRATE_VIEW');

        $this->add_extensions();
    }
}
