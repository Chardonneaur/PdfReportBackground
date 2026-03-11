<?php

namespace Piwik\Plugins\PdfReportBackground;

if (!class_exists(\Piwik\TCPDF::class, false)) {
    require_once __DIR__ . '/TCPDF.php';
    class_alias(TCPDF::class, \Piwik\TCPDF::class);
}

class PdfReportBackground extends \Piwik\Plugin
{
}
