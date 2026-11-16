<?php

declare(strict_types=1);

namespace Ksfraser\FrontAccounting\HRM\PayRates\App;

use ksfraser\FrontAccounting\Common\App\AbstractFrontController;

class PayRatesFrontController extends AbstractFrontController
{
    public function __construct(
        PayRatesAppShell $appShell,
        string $fallbackSecurityArea,
        string $path_to_root
    ) {
        parent::__construct($appShell, $fallbackSecurityArea, $path_to_root);
    }
}
