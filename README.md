# PdfReportBackground

Adds a configurable background color to every page of Matomo's generated PDF reports.

> **Warning**
>
> This plugin is experimental and was coded using [Claude Code](https://claude.ai).
> It is provided without any warranty regarding quality, stability, or performance.
> This is a community project and is not officially supported by Matomo.

## Description

By default, Matomo PDF reports have a white background. This plugin lets you set a custom hex background color in **Administration → General Settings**, which is then applied to every page of every generated PDF report — useful for branded or dark-themed reports.

## Requirements

- Matomo >= 5.0
- PHP >= 8.1

## Installation

### Manual Installation
1. Download the latest release from GitHub
2. Extract to your `matomo/plugins/` directory as `PdfReportBackground/`
3. Activate the plugin in **Administration → Plugins**
4. Set your background color in **Administration → General Settings → PDF report background color**

## License

GPL v3+. See [LICENSE](LICENSE) for details.
