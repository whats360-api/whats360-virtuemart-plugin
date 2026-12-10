# Changelog

All notable changes to Whats360 Order Alerts for VirtueMart.

The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and the package follows [Semantic Versioning](https://semver.org/).

Dates are the dates recorded for the build or the upload. Where no date is recorded, this file says so.

## [1.0.2] - December 10, 2026

The two buttons that did nothing now work, and the device list copes with more than one answer.

### Fixed
- **Test the connection** and **Write a draft** sent their request in a way Joomla does not route, so pressing either one answered an empty page and nothing happened. The request now goes through `com_ajax` as Joomla expects, and both buttons act.
- The device list now reads more than one shape of the service's answer, falls back to the raw answer when the shape is not recognised, and shows the service's own message on a 4xx instead of a generic error.

### Changed
- The manifests inside the package are 1.0.2.

### Package
- File `pkg_whats360_vm_alerts-1.0.2-42f065fa.zip`, 132,186 bytes, SHA-256 `27620b7257457c095efae48664aaa9db757b0222eddefaf7da1f4d7baf39e4d8`.

## [1.0.1] - December 9, 2026

The package learns to update itself, and the installer cleans up after the build that could not.

### Added
- The package declares a Joomla update server, `https://whats360-api.github.io/whats360-virtuemart-plugin/updates.xml`, so a new version arrives under **System**, **Update**, **Extensions** like any other Joomla extension, and is counted on the dashboard. The feed serves 1.0.1 today.
- The installer removes the second update entry that older builds registered for the plugin itself, so a site does not carry two update sites for one package.

### Unchanged
- No field, label, default or screen changed. Settings, templates, the token, the device, the recipients and every row of the Message log stay exactly as they were; an update over 1.0.0 resends no order and sends no test message.

### Package
- File `pkg_whats360_vm_alerts-1.0.1.zip`, 133,232 bytes, SHA-256 `f69c966a98e1cf2ad4e711e034d6e2347c0611d6bf94e3feaa15f2c537681579`.
- Four extensions: the package itself, `plg_system_whats360vmc` 1.0.1, `plg_system_whats360vmb` 1.0.1 and `com_whats360vm` 1.0.1.

## [1.0.0] - December 9, 2026

First release.

### Added
- Six order events, one switch each: order created (on by default), confirmed, shipped, delivered, cancelled, refunded.
- One settings screen with six tabs: Plugin, Description, Templates, AI drafts, Terms and Guide.
- Two transports: Direct API mode with a token and a device, or HookURL mode with an Incoming webhook and an optional `X-Hook-Secret`.
- Eight placeholders, one message that fits every event or one message per event and per language.
- An optional **Write a draft** button that writes with Google Gemini using the site's own key, into the message box only.
- The Message log component under Components: every attempt and every skip, with the HTTP code and the service's answer, read only.

### Package
- File `pkg_whats360_vm_alerts-1.0.0.zip`, 137,056 bytes, SHA-256 `1dd0f73c009fb68e283a30bcad7988ac161f42b10f84d9f8b2197bc95cae76d9`.
