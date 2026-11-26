<?php

namespace App\Domain\Reports;

use Carbon\CarbonInterface;

interface ReportGeneratorInterface
{
    public function generate(?CarbonInterface $from = null, ?CarbonInterface $to = null): array;
}
