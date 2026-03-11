<?php

namespace Piwik\Plugins\PdfReportBackground;

use Exception;
use Piwik\Piwik;

/**
 * Override for Matomo's TCPDF wrapper that can paint a page background.
 *
 * phpcs:ignoreFile PSR1.Methods.CamelCapsMethodName.NotCamelCaps
 */
class TCPDF extends \TCPDF
{
    protected $footerContent = null;
    protected $currentPageNo = null;

    public function Footer()
    {
        if ($this->currentPageNo > 1) {
            $this->SetY(-15);
            $this->SetFont($this->footer_font[0], $this->footer_font[1], $this->footer_font[2]);
            $this->Cell(
                0,
                10,
                $this->footerContent . Piwik::translate('ScheduledReports_Pagination', [$this->getAliasNumPage(), $this->getAliasNbPages()]),
                0,
                false,
                'C',
                0,
                '',
                0,
                false,
                'T',
                'M'
            );
        }
    }

    /**
     * @param mixed $msg
     * @throws Exception
     */
    public function Error($msg)
    {
        $this->_destroy(true);
        throw new Exception($msg);
    }

    public function setCurrentPageNo()
    {
        if (empty($this->currentPageNo)) {
            $this->currentPageNo = 1;
        } else {
            $this->currentPageNo++;
        }
    }

    /**
     * @param string $orientation
     * @param mixed $format
     * @param bool $keepmargins
     * @param bool $tocpage
     */
    public function AddPage($orientation = '', $format = '', $keepmargins = false, $tocpage = false)
    {
        parent::AddPage($orientation, $format, $keepmargins, $tocpage);
        $this->setCurrentPageNo();
        $this->applyConfiguredBackground();
    }

    public function SetFooterContent($footerContent)
    {
        $this->footerContent = $footerContent;
    }

    private function applyConfiguredBackground(): void
    {
        $rgb = SystemSettings::getBackgroundRgb();
        if ($rgb === null) {
            return;
        }

        $this->SetFillColor($rgb[0], $rgb[1], $rgb[2]);
        $this->Rect(0, 0, $this->getPageWidth(), $this->getPageHeight(), 'F');
        $this->setPageMark();
    }
}
