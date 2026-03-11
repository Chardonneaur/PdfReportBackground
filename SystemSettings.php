<?php

namespace Piwik\Plugins\PdfReportBackground;

use Piwik\Settings\FieldConfig;
use Piwik\Settings\Plugin\SystemSetting;

class SystemSettings extends \Piwik\Settings\Plugin\SystemSettings
{
    public SystemSetting $backgroundColor;

    protected function init(): void
    {
        $this->backgroundColor = $this->makeSetting('backgroundColor', '', FieldConfig::TYPE_STRING, function (FieldConfig $field) {
            $field->title = 'PDF report background color';
            $field->description = 'Optional hex color applied to every generated PDF report page, for example #111111.';
            $field->uiControl = FieldConfig::UI_CONTROL_TEXT;
            $field->validate = function ($value) {
                $value = trim((string) $value);
                if ($value === '') {
                    return;
                }

                if (!preg_match('/^#?[0-9a-fA-F]{6}$/', $value)) {
                    throw new \Exception('The PDF report background color must be a 6-digit hex color, for example #111111.');
                }
            };
        });
    }

    /**
     * @return int[]|null
     */
    public static function getBackgroundRgb(): ?array
    {
        $settings = new self();
        $value = trim((string) $settings->backgroundColor->getValue());
        if ($value === '') {
            return null;
        }

        $value = ltrim($value, '#');
        if (!preg_match('/^[0-9a-fA-F]{6}$/', $value)) {
            return null;
        }

        return [
            hexdec(substr($value, 0, 2)),
            hexdec(substr($value, 2, 2)),
            hexdec(substr($value, 4, 2)),
        ];
    }
}
