<?php

namespace de\xovatec\financeAnalyzer\Services\Console;

class DemoModeService
{
    private bool $demoFlag = false;

    public function setDemoFlag(bool $demoFlag): void
    {
        $this->demoFlag = $demoFlag;
    }

    public function isEnabled(): bool
    {
        return $this->demoFlag || filter_var(env('FIN_DEMO_MODE', false), FILTER_VALIDATE_BOOLEAN);
    }
}
