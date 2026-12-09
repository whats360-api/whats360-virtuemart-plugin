# Whats360 Order Alerts for VirtueMart

Whats360 Order Alerts connects a Joomla site to your own Whats360 account and sends a chat message when VirtueMart creates an order or changes its status. It listens to the store's order events and never changes an order, a price or a status.

Current version: **1.0.0**. Package name: `Whats360 Order Alerts for VirtueMart`, packagename `whats360_vm_alerts`.

## Download

- This version, from the GitHub release: https://github.com/whats360-api/whats360-virtuemart-plugin/releases/download/v1.0.0/pkg_whats360_vm_alerts-1.0.0.zip - 137,056 bytes, MD5 `c617fdff22a32736d2062c2122d3361d`, SHA-256 `1dd0f73c009fb68e283a30bcad7988ac161f42b10f84d9f8b2197bc95cae76d9`

The file on the release is the package exactly as it was tested. It is not rebuilt for the release.

## What the package installs

| Extension | Type | Version in 1.0.0 | What it is |
|---|---|---|---|
| `plg_system_whats360vmc` | system plugin | 1.0.0 | The settings screen with its five tabs, the send path and the log table |
| `plg_system_whats360vmb` | VirtueMart bridge | 1.0.0 | Listens to VirtueMart order events and hands them to the system plugin |
| `com_whats360vm` | component | 1.0.0 | The **Message log** screen under Components |

## Stores

| Store | Status |
|---|---|
| VirtueMart 4.8.10 | **Built.** The bridge `plg_system_whats360vmb` ships in this package |
| HikaShop | **A separate package.** [Whats360 Order Alerts for Joomla](https://github.com/whats360-api/whats360-joomla-plugin) carries the HikaShop bridge. The two packages run on the same site; see below |

## What it does

- Sends one chat message per order event you switch on: Order created, Order confirmed, Order shipped, Order delivered, Order cancelled, Order refunded.
- Reads the VirtueMart status: C and U are confirmed, S shipped, F delivered, X and D cancelled, R refunded. A status with no switch sends nothing.
- Two ways to send: the Direct API (token and device) and HookURL (an Incoming webhook created in the Whats360 dashboard, with an optional secret sent as the `X-Hook-Secret` header).
- One message per event and per language on the **Templates** tab. An empty box falls back to the message on the Plugin tab, and the message goes out in the order's own language.
- Placeholders: `{order_number}`, `{order_total}`, `{order_currency}`, `{customer_name}`, `{order_status}`, `{tracking_link}`, `{customer_phone}` and `{site_name}`.
- Recipients: numbers with the country code, one per line or separated by commas. `{customer_phone}` on a line of its own also sends to the phone on the order.
- A **Send a test and show the answer** button that sends one real message with the values as they are on the screen and shows exactly what the service answered.
- AI drafts: a **Write a draft** button under the message field writes a draft with Google Gemini, using your own API key. It fills the message field and never sends.
- A read-only **Message log** under Components: every attempt with its status, HTTP code and the service answer, and every skipped event with its reason.
- The plugin's admin screens are translated into en-GB, ar-EG and ar-AA; the component ships en-GB.

## Requirements

| Requirement | Value |
|---|---|
| Joomla | 5 |
| VirtueMart | 4.8.10 |
| PHP | 8.1 or later, the same as the Joomla (HikaShop) package |
| Whats360 account | its API token and a device, or an Incoming webhook address in HookURL mode |
| Access | a Joomla administrator who can install extensions and enable plugins |

Tested on VirtueMart 4.8.10. No code path restricts it to a specific VirtueMart release.

## Install in short

1. In Joomla open System, Install, Extensions, and upload the package ZIP.
2. Open System, Manage, Plugins, and enable both **Whats360 Order Alerts for VirtueMart - system** and **Whats360 Order Alerts for VirtueMart - bridge**.
3. On the **Plugin** tab paste the API token and the device id, add the recipient numbers, write the message and switch on the events you want.
4. Press **Send a test and show the answer**.
5. Place a real order and read **Components**, **Whats360 Order Alerts**, **Message log**.

## Running it next to the HikaShop package

This package installs on the same site as [Whats360 Order Alerts for Joomla (HikaShop)](https://github.com/whats360-api/whats360-joomla-plugin) without conflict. The two are separate extensions (`whats360vmc`, `whats360vmb` and `com_whats360vm` against `whats360`, `hikashop_whats360` and `com_notivane`), with their own namespaces, settings and log tables: this package writes `#__whats360vm_order_alerts_log` and never reads or writes the other package's table. Both packages were installed and enabled side by side on the same Joomla 5 test site.

## Versions

| Version | Date | Status |
|---|---|---|
| 1.0.0 | December 9, 2026 | Current. Published as GitHub Release v1.0.0 |

## Source layout

| Path | What it holds |
|---|---|
| `src/` | The package tree as it is built: the package manifest, `script.php`, the package language file, `plg_system_whats360vmc`, `plg_system_whats360vmb` and `com_whats360vm` |
| `LICENSE` | GNU General Public License version 2 or later |

## Links

- Whats360: https://whats360.live
- The Joomla (HikaShop) package: https://github.com/whats360-api/whats360-joomla-plugin
- Whats360 terms: https://affiegy.com/whats360-terms/
- Whats360 privacy policy: https://whats360.live/privacy

## Support

- Account and dashboard: https://whats360.live/user/
- Open a ticket: https://whats360.live/user/tickets
- WhatsApp support: 201030741766 (https://wa.me/201030741766)
