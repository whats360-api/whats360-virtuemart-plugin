# Whats360 Order Alerts for VirtueMart

Order alerts for VirtueMart stores on Joomla 5. When an order is created, or moves to another status, the plugin sends one WhatsApp message from your own Whats360 account to the numbers you choose. Every attempt, and every reason an attempt was not made, is written to a log screen inside Joomla with the HTTP code and the service's own answer.

- Current version: **1.0.2**, package `pkg_whats360_vm_alerts-1.0.2.zip`, 132,186 bytes, SHA-256 `27620b7257457c095efae48664aaa9db757b0222eddefaf7da1f4d7baf39e4d8`. The file is served from GitHub Pages: https://whats360-api.github.io/whats360-virtuemart-plugin/pkg_whats360_vm_alerts-1.0.2.zip. The asset on GitHub Release v1.0.2 is the same bytes under the name `pkg_whats360_vm_alerts-1.0.2-42f065fa.zip`
- Licence: GNU General Public License v2 or later
- Platform: Joomla 5 with VirtueMart 4.8.10 (captured on Joomla 5.4.7)
- Author: Whats360, https://whats360.live

## About

- Website: https://whats360.live
- Product page: https://affiegy.com/whats360-plugins/virtuemart/
- Joomla Extensions Directory listing 18347: https://extensions.joomla.org/extension/extension-specific/virtuemart-extensions/whats360-order-alerts-for-virtuemart/ - version 1.0.2, last updated 10 December 2026
- Email: info@whats360.live
- WhatsApp: +201030741766
- Support: https://whats360.live/user/tickets

| Where to go | Address |
|---|---|
| Download the package | https://github.com/whats360-api/whats360-virtuemart-plugin/releases/download/v1.0.2/pkg_whats360_vm_alerts-1.0.2-42f065fa.zip |
| دليل الاستخدام بالعربي، PDF في 30 صفحة (1.0.2) | https://github.com/whats360-api/whats360-virtuemart-plugin/blob/main/docs/2-Whats360-Order-Alerts-for-VirtueMart-1.0.2-ar.pdf |
| دليل الاستخدام بالعربي، نسخة نصية قابلة للتعديل | [docs/ar/GUIDE.md](docs/ar/GUIDE.md) |
| English user guide, editable text | [docs/en/GUIDE.md](docs/en/GUIDE.md) |
| JED listing text, English and العربية | [docs/LISTING.md](docs/LISTING.md) |
| Video walkthroughs (Arabic) | https://www.youtube.com/playlist?list=PLRrMPhe60YmI |
| Release notes | https://github.com/whats360-api/whats360-virtuemart-plugin/releases/tag/v1.0.2 |
| Update feed (Joomla reads this itself) | https://whats360-api.github.io/whats360-virtuemart-plugin/updates.xml |
| Licence page | https://whats360-api.github.io/whats360-virtuemart-plugin/license.html |
| Joomla Extensions Directory listing 18347 | https://extensions.joomla.org/extension/extension-specific/virtuemart-extensions/whats360-order-alerts-for-virtuemart/ |

The JED listing is public: the page above loads and offers v1.0.2 to download. The directory entry is not needed to install the plugin: the ZIP on the release is the whole product.

The JED page is updated by hand from the author's account, not by the release, so its version and its download link are refreshed each time a new version is published.

## Screenshots

Real screens of the plugin on a Joomla 5 site, the same figures the 1.0.2 user guide uses.

| Settings tab (Plugin) | Templates tab |
|---|---|
| ![The Plugin tab: service address, transport, token, device and the test button](docs/screenshots/virtuemart-settings-tab.png) | ![The Templates tab: one message per order event, per language](docs/screenshots/virtuemart-templates-tab.png) |

![The message log: every attempt with its event, order, recipient, status, HTTP code, message, reason and the service's answer](docs/screenshots/virtuemart-message-log.png)

---

## 1. What this plugin does

A VirtueMart shop already stores every order in Joomla. This plugin reads those orders and turns them into chat messages. Nothing else changes: it does not touch an order, a price, a status or a customer record.

What a shop owner gets:

- A WhatsApp message on their own phone the moment an order arrives, instead of refreshing the VirtueMart orders screen.
- The same for the later steps they care about: confirmed, shipped, delivered, cancelled, refunded.
- A message written in the shop's own words, with the order number, the total and the customer name filled in.
- A log screen that answers "did it send, to whom, and what did the service say" a month later, without asking a developer.

It is built for the person who runs the store, not for a developer. One package, one settings screen, one log.

**What it never does**

- It never changes an order, a price, a status or a customer record. It reads the order and sends a message.
- It sends nothing until a token and a device (or a HookURL), at least one recipient number, and the event you want are all set.
- The optional AI button writes text into the message box only. It never sends a message and never saves the form.

## 2. What it can do

**Alert whoever needs to know.** Send to the shop's own numbers, to the customer's phone number from the order, or to both. Recipients are typed once, with the country code; `{customer_phone}` on a line of its own adds the number on the order.

**Send only the events you switch on.** Six switches, one per order event. Order created is on by default, the other five are off, so a fresh install sends one message per order and nothing more until you ask for more.

**Say the right thing at each step.** Write one message that fits every event, or one message per event, or one per event and per language. An empty box always falls back to the main message, so a shop that writes a single sentence keeps working.

**Put the order's own values in the text.** Eight placeholders: `{order_number}`, `{order_total}`, `{order_currency}`, `{customer_name}`, `{order_status}`, `{tracking_link}`, `{customer_phone}` and `{site_name}`. A value the order does not have takes its label with it, so the customer never reads "Total: .".

**Write the message for you, if you want.** The AI drafts tab turns on a **Write a draft** button. It writes a draft with Google Gemini using your own API key, puts it in the message box, and stops there. You read it, change it, and save it yourself.

**Tell you the truth before you go live.** The test button sends one real message through the path you selected, with the values on the screen, and prints exactly what the service answered, including the number the message went to.

**Keep a record you can read.** Every attempt and every skip is a row in the Message log, with the exact text, the recipient, the HTTP code and the service's reply.

**Work without a token on the site, if that is what you need.** Direct API mode uses the token and the device. HookURL mode posts to an Incoming webhook in your dashboard and holds no token at all.

**Update itself.** From 1.0.1 the package declares a Joomla update server, so new versions arrive where every other Joomla extension update arrives.

**Run next to the HikaShop package.** Both Joomla packages can be installed and enabled on the same site. They are separate extensions with separate settings and separate log tables, and they were installed side by side on the same Joomla 5 test site.

## 3. How to use it

### Step 1. Install the package

In the Joomla administrator open **System**, **Install**, **Extensions**, choose the ZIP on the Upload Package File tab, and upload it. Joomla answers with the package name and the extensions it installed.

If you see **Missing manifest file**, the ZIP was unpacked and repacked, or the upload was cut short. Download the release again and upload the file untouched.

### Step 2. Check that the three extensions are enabled

The installer switches both plugins on itself, so a fresh install is ready to work. Confirm it anyway: a plugin someone disabled by hand stays disabled through an update.

Open **System**, **Manage**, **Plugins** and search for `whats360`. Both of these must show a green tick:

- **Whats360 Order Alerts for VirtueMart - system** (element `whats360vmc`) is the working part: the settings screen, the send path, the test button and the log table.
- **Whats360 Order Alerts for VirtueMart - bridge** (element `whats360vmb`) reads the VirtueMart order events and hands them to the system plugin.

The third piece, the component **Whats360 Order Alerts for VirtueMart**, is the log screen under Components. It is enabled by the installer too.

### Step 3. Get the token and the device from your account

Sign in at https://whats360.live/user/.

- The **API token** is the token of your account. Treat it like a password: anyone who has it can send from your account.
- The **Device** is the name of the device on the account that will send, for example `whats360user`. A device has to be connected to a phone once, with the pairing code in the dashboard; after that it stays connected.

HookURL mode does not use either of them. See section 9 if you want that path instead.

### Step 4. Fill the Plugin tab

Open **System**, **Manage**, **Plugins**, search `whats360`, and open **Whats360 Order Alerts for VirtueMart - system**. The screen has six tabs: Plugin, Description, Templates, AI drafts, Terms and Guide. The Plugin tab is the one that makes the plugin able to send, and its order on screen is the order to fill it in.

1. Leave **Service address** at its default and **How messages leave this site** on Direct API.
2. Paste the token into **API token**. The box is blank on load even when a token is saved; the line under it says whether a value is stored.
3. Type the device name into **Device**.
4. Add the numbers that should receive the alert in **Recipients**, one per line or separated by commas, with the country code and no leading zero.
5. Press **Save**.

### Step 5. Switch on the events you want

On the same tab, **Send when an order is created** is already on. Switch on confirmed, shipped, delivered, cancelled or refunded if you want those too. A switch that is off writes nothing at all, not even a log row.

### Step 6. Write the message

The **Message** box starts with:

```
Hi {customer_name}, thank you for your order {order_number} at {site_name}. Total: {order_total} {order_currency}.
```

That sentence suits the created event and reads oddly on a cancellation. Either put `{order_status}` in it so the same text fits every event, for example `Order {order_number} at {site_name} is now {order_status}.`, or write a separate text per event on the **Templates** tab.

Press **Save**.

### Step 7. Send a test

Press **Send a test and show the answer** under the HookURL steps. It sends one real message to the first number in Recipients, using the values on the screen, and prints the service's own reply.

A good answer has two parts: the headline **The API accepted the message**, and the reply underneath it. In the reply, `success` is `true`, `message` says the message was sent, and `chat_jid` is the number it went to. If the message is on the phone, the setup works.

Nothing is saved by testing, and a test is logged like a real send: the row carries the event `hooktest` and order `0`, so you can match the message on the phone to a row in the log.

### Step 8. Place one real order and read the log

Place a small order in the shop, then open **Components**, **Whats360 Order Alerts for VirtueMart**, **Message log**. The newest row should say `sent` with a 2xx HTTP code, the exact text that went out and the service's answer. That row is the proof the whole path works, and it is the first thing support asks for later.

### Everyday use

- **Change the wording:** edit the Message box, or a template on the Templates tab, and save. The next order uses it.
- **Add a language:** type the language codes on the Templates tab, for example `en-GB, ar-EG`, press Save, and one set of boxes appears for each. A message goes out in the language of the order; if there is no box for it, the same language without its region is tried, then the first box that is not empty.
- **Add a number:** add it to Recipients and save. Numbers already there are untouched.
- **Find out why nothing arrived:** open the Message log and read the newest row from left to right, then read Their answer.
- **Check the last thing you did:** the **Last attempt** panel on the Plugin tab shows the newest log row without leaving the settings screen.

## 4. What is coming next

This release is 1.0.2 and there is no finished feature in the code that is held back for a later version. What is known:

- **The update feed is live.** 1.0.1 is the first version that updates itself through Joomla, and the feed already serves 1.0.2. Future versions arrive the same way.
- **Not in this build, and not promised for a date:** automatic retry of a failed message. The HikaShop package in this family has it (a retry button on a failed row, a repeat-all button, and a scheduled pass that retries transport failures up to three times). The VirtueMart package does not, and a failure here is logged and left alone until the event fires again.
- **Not in this build:** a bridge for any store other than VirtueMart. The HikaShop package covers HikaShop; J2Store, Phoca Cart and a generic bridge are documented there as planned, with no release behind them.

**Planned for a later version of this package.** Every item below is a gap in 1.0.2, not a promise with a date:

- **Send a failed message again.** A retry button on each failed row of the log, and an automatic retry when the connection to the service fails. The HikaShop package in this family already does both; this package does not, and a failure here waits until the event fires again.
- **A separate message for the buyer.** Today one text goes to every number in Recipients, so sending the customer a confirmation means adding `{customer_phone}` and letting the customer read the shop's own wording. Planned: a second template per event, written for the customer and sent to the buyer automatically.
- **A different recipient per event.** One number for sales, another for returns and refunds, instead of one list for all six events.
- **Delivery status in the log.** The log says the service accepted the message. Planned: whether it reached the phone, so "sent" and "arrived" stop being the same word.
- **Ready-made Arabic templates for every event.** The admin screens ship in Arabic today, but the messages do not: the Templates tab starts empty and the default text is English.

If any of these matters to your shop, ask. Nothing in this list has a date.

## 5. Stability: what happens when things go wrong

This is the part that decides whether you can trust the plugin on a live shop. Each answer below is what the 1.0.2 code does.

### When the network drops or the service does not answer

- Each message is one HTTP request with a 20 second timeout. There is no queue and no background worker: the message is sent during the request that created the order event.
- If the service cannot be reached at all, the row is written with status `failed` and HTTP code `0`, and the reason names what the plugin understood. Nothing was delivered, and nothing is retried by itself.
- If the service answers with an error, the row keeps that HTTP code and the service's own answer in **Their answer**. A 401 or 403 means the credentials were refused, 429 a rate or plan limit, 404 usually a wrong service address or a device that does not exist on the account, 5xx a problem on the service side.
- The order itself is never affected. The plugin reads the order and sends a message; a failed send changes nothing in VirtueMart, and the customer's order stands exactly as it was.
- Because the send happens inside the store's own request, a service that hangs can hold that page for up to the 20 second timeout. The order is already stored at that point.

### Why a message is never sent twice

Three rules, in this order:

1. **The event switch.** A switched off event returns before anything is read, so it writes nothing and sends nothing.
2. **A lock per order, event and number.** Before the send, the plugin takes a MySQL named lock built from the event, the order id and the recipient. Two requests arriving together cannot both pass the check and both send. A request that cannot take the lock writes a `skipped` row instead of sending.
3. **The log is the memory.** A message is considered already sent for that order, event and recipient when a row exists with status `sent`, or with status `failed` and a 2xx HTTP code (the service accepted the request but the answer had no status the plugin could read). In both cases the second attempt is skipped, because a second copy to a customer is worse than a message that may not have arrived.

The other side of the same rule: a definite failure is **not** counted as sent. A timeout, no answer, a 4xx or a 5xx leaves the way open, so if the same event fires again for that order the plugin tries again rather than staying silent.

Consequences worth knowing:

- The same number typed twice in Recipients is sent to once.
- An order that moves between two statuses that map to the same event, such as C and U for confirmed, sends one message and one `skipped` row that says the message was already sent.
- One message goes out per order, per event and per number. Two recipients get two rows.

### What gets logged, and what does not

**Logged, always:**

- Every attempt, with the event, the order id, the recipient address in the form `201030741766@s.whatsapp.net`, the status, the HTTP code, the exact text that was sent and the service's answer verbatim.
- Every skip, with the sentence that says why, before any request is made.
- The test button, as event `hooktest` with order `0`.

**Not logged, on purpose:**

- An event whose switch is off. Nothing is written at all.
- An order that fires no event at all, such as a status your shop added with no switch behind it.
- Any secret. The token, the HookURL secret and the Gemini key are stripped out of the answer column before the row is written, so a webhook that echoes its headers cannot put the secret in the log.
- The log keeps no copy of the customer's address, only the name and phone that the message itself carries.

### When the settings are incomplete

The plugin checks the settings before it reads the order, and writes one `skipped` row with a sentence rather than failing quietly. These are the sentences:

| Situation | The row says |
|---|---|
| Direct API mode, no token | Not sent: the API token is empty. |
| Direct API mode, no device | Not sent: the device (instance) is empty. |
| Both missing | Not sent: the API token and the device are both empty. |
| HookURL mode, no link | Not sent: the HookURL is empty. |
| No recipients | Not sent: no recipient number is set. |
| Empty message | Not sent: the message is empty. |
| A local number with a leading zero, or fewer than eight digits | Not sent: the number is not valid. Use the international form, for example 201012345678, with no leading zero. |
| Already delivered for this order, event and number | Not sent: this message was already sent for this order. |

Nothing else about the order is skipped: the store keeps working, the order is stored, and the log tells you which box to fill.

## 6. The Whats360 plugin family

Whats360 ships five plugins. They share the same settings shape, the same two ways to send, the same log screen and the same rules about sending twice. What differs is the store each one talks to.

| Plugin | Platform and store | Repository | Package |
|---|---|---|---|
| Whats360 Notifications for WordPress | WordPress 6.0 or later, with or without a store. WooCommerce, Easy Digital Downloads, SureCart, FluentCart, Ecwid, MemberPress, WP Simple Pay, Salla and Zid each get their own tab | https://github.com/whats360-api/whats360-wordpress-plugin | `notivane-order-alerts-1.1.10.zip` |
| Whats360 Order Alerts for Joomla | Joomla 5 or 6 with HikaShop | https://github.com/whats360-api/whats360-joomla-plugin | `pkg_whats360_order_alerts-1.5.23.zip` |
| Whats360 Order Alerts for VirtueMart (this repository) | Joomla 5 with VirtueMart | https://github.com/whats360-api/whats360-virtuemart-plugin | `pkg_whats360_vm_alerts-1.0.2-42f065fa.zip` |
| Whats360 Order Alerts for J2Commerce | Joomla 6 with J2Commerce | https://github.com/whats360-api/whats360-j2commerce-plugin | `pkg_whats360_j2c_alerts-1.0.1.zip` |
| Whats360 Order Alerts for Phoca Cart | Joomla 6 with Phoca Cart | https://github.com/whats360-api/whats360-phocacart-plugin | `pkg_whats360_pc_alerts-1.0.0-46dd2fd6.zip` |

**Which one to install**

- A WordPress site: the WordPress plugin. It is the only one that also sends site events (new post, comment, user) and the only one with manual sends and campaigns.
- A Joomla site running HikaShop: the Joomla package. It has the HikaShop bridge, and it also carries automatic retry of failed messages.
- A Joomla site running VirtueMart: this package. It has the VirtueMart bridge.
- A Joomla site running J2Commerce: the J2Commerce package, on Joomla 6. It has the J2Commerce bridge.
- A Joomla site running Phoca Cart: the Phoca Cart package, on Joomla 6. It has the Phoca Cart bridge.
- A Joomla site running both stores: install both Joomla packages. They install as separate extensions with separate settings and separate log tables, and they were tested side by side on the same Joomla 5 site.

**What all five share**

- Messages go out from a device on your own Whats360 account, so the recipient sees a number they may already know.
- Two transports: the Direct API with a token and a device, or a HookURL from an Incoming webhook.
- A read-only log of every attempt and every skip, with the service's own answer.
- The same placeholder rules: a value the order does not have takes its label with it.
- The same promise: the plugin reads the store's events and never changes an order, a price, a status or a customer record.

## 7. Requirements

| Requirement | Value | If it is missing |
|---|---|---|
| Joomla | Joomla 5 (the screens were captured on Joomla 5.4.7) | The package installs as a Joomla 5 extension |
| VirtueMart | VirtueMart 4.8.10, with the VirtueMart package and its plugins installed and the store working | A site without VirtueMart installs the plugin but has no orders to send |
| PHP | 8.1 or later, the same as the Joomla package | An older PHP stops the plugin from loading |
| Whats360 account | The account's API token and a connected device, or an Incoming webhook address in HookURL mode | Nothing can be sent, and the log says which value is missing |
| Access | A Joomla administrator who can install extensions and enable plugins | The settings screen needs `core.manage` on plugins, and the test button the same |

Tested on VirtueMart 4.8.10. No code path restricts it to a specific VirtueMart release.

## 8. What the package installs

| Extension | Type | Version in 1.0.2 | What it is |
|---|---|---|---|
| `pkg_whats360_vm_alerts` | package | 1.0.2 | Installs the three extensions below together and removes them together. It has no settings |
| `plg_system_whats360vmc` | system plugin | 1.0.2 | The settings screen with its six tabs, the send path, the test button, the AI button and the log table |
| `plg_system_whats360vmb` | VirtueMart bridge | 1.0.2 | Listens to VirtueMart order events and hands the order values to the system plugin. No settings of its own |
| `com_whats360vm` | component | 1.0.2 | The **Message log** screen under Components. Read only |

The system plugin keeps its log in its own table, `#__whats360vm_order_alerts_log`. It never reads or writes the HikaShop package's table.

## 9. The API token, the device, and the two transports

### Direct API mode (the default)

1. Sign in at https://whats360.live/user/.
2. Copy the account's API token.
3. Copy the name of a connected device. If there is none, create one and pair it with a phone using the code the dashboard shows.
4. Paste both into the Plugin tab and save.

Both values are stored in the site database. The token is never shown again after it is saved, and it is never written into the log, the page or an error message.

### HookURL mode (advanced)

HookURL mode holds no token on the site. Each message is posted to a receiving link, and the dashboard device behind that link sends it. Four conditions have to hold, and all four are printed on the Plugin tab:

1. An Incoming webhook exists in the dashboard, of type Incoming.
2. Its link is pasted into **HookURL**.
3. Its field mapping is the top level fields `phone`, `message` and `name`.
4. Its WhatsApp auto reply box holds `{{message_field}}`.

An empty auto reply sends nothing, whatever the field mapping says. A receiving link with no webhook behind it answers 200 and produces no message, which is why the test button exists: it tells you which of the two you have.

**HookURL secret** is optional. When it is set it travels as the `X-Hook-Secret` header. A saved secret is never shown again; leave the box empty to keep it, or tick **Remove the saved value**.

## 10. Every screen and every field

### The Plugin tab

| Field | What it does | Default, empty or wrong |
|---|---|---|
| Service address (advanced - leave as it is) | The address of the messaging service the plugin calls in Direct API mode | `https://whats360.live/api/v1`. A wrong value stops every message and the log row shows the failure |
| How messages leave this site | Chooses the transport: Direct API (default) or HookURL (advanced) | Direct API |
| HookURL | The inbound link of an Incoming webhook created in the dashboard for one device | Empty in Direct API mode. In HookURL mode an empty link sends nothing and the log says the HookURL is empty |
| HookURL secret (optional) | A shared secret sent as `X-Hook-Secret` with each HookURL request | Optional. Leave it empty when the webhook has no secret |
| API token | The token of your Whats360 account. Type a new one only to replace the saved one | A value is saved. Leave the box empty to keep it. Tick **Remove the saved value** to delete it |
| Device | The device on your account that sends the message, for example `whats360user` | Empty means the send is skipped and the log says the device is empty |
| Test the connection / Send a test and show the answer | Sends one real message through the selected path, using the values on the screen, and prints exactly what came back. Nothing is saved by testing | With no number it answers "Add a recipient number first". In Direct API mode with no token or device it answers "Fill in the token and the device first" |
| Recipients | The numbers that receive the message, with the country code, one per line or separated by commas. Semicolons work too. `{customer_phone}` on a line of its own also sends to the phone on the order | Empty means nothing is sent and the log says no recipient number is set |
| Last attempt | The newest row of the plugin's log table, printed as it was written: id, created, event, order_id, recipient, status, http_code, message, reason, response. Read only | Empty until something has been logged |
| Send when an order is created | Sends the message when VirtueMart creates a new order | Yes |
| Send when an order is confirmed | Sends when an order moves to the confirmed status, the step after the payment | No |
| Order shipped | Sends when the order status moves to shipped | No |
| Order delivered | Sends when the order status moves to delivered | No |
| Order cancelled | Sends when the order status moves to cancelled | No |
| Order refunded | Sends when the order status moves to refunded | No |
| Message | The text that is sent when the Templates tab has no text for the event. The eight placeholders are replaced with the order's values at send time | `Hi {customer_name}, thank you for your order {order_number} at {site_name}. Total: {order_total} {order_currency}.` An empty box means the event is skipped and the log says the message is empty |
| Write a draft | The AI button. When AI drafts are on it fills the Message box with a draft you can edit. It never sends and never saves | When AI drafts are off the row reads "AI drafts are off. Turn them on in the AI tab..." |

**How a typed number becomes an address**

- Everything that is not a digit is dropped, so spaces, dashes and brackets are harmless.
- A number that starts with `00` has the two zeros removed, which is the same as typing it with a plus.
- A number that still starts with a single `0` is refused. A local number such as `01012345678` is not a WhatsApp address, and sending it would reach a different account.
- A number with fewer than eight digits is refused for the same reason.
- The same number typed twice is sent to once.

### The Description tab

The plugin's own summary of itself: what it sends, when, and that the VirtueMart bridge ships in this package. Nothing on this tab is a setting.

### The Templates tab

| Field | What it does | Default, empty or wrong |
|---|---|---|
| Languages | The language codes you write messages in, separated by commas, for example `en-GB, ar-EG`. One set of boxes is drawn for each one | Empty uses the site language. Type the codes and press Save so the boxes appear |
| Messages | One box per event, and one per language inside each event. The box used is the one for the event that happened, in the language of the order | An empty box falls back to the Message box on the Plugin tab |

Which language is used: the order's own language first, then the same language without its region (so `ar` for `ar-EG`), then the first box that is not empty.

### The AI drafts tab

| Field | What it does | Default |
|---|---|---|
| AI drafts | Shows a **Write a draft** button under the message field. The button writes a draft with Google Gemini using your own API key | No. Nothing leaves the site until the button is pressed |
| Google Gemini API key | Your own key from Google AI Studio. Stored with the plugin settings, never shown again after saving, sent only to Google and only when the button is pressed | No key is saved yet. An empty box on save keeps the saved key; **Remove the saved key** deletes it |
| Model | Which Gemini model writes the draft. Only chat models are listed, and the plugin refuses a model the API does not offer | `gemini-3.5-flash-lite` |
| Default language | The language a draft is written in. The person writing a draft can pick another one for that draft | English |
| Default tone | How a draft sounds: friendly, formal, casual, apologetic or enthusiastic | friendly |
| Longest message | The most characters a draft may have, from 40 to 2000. A longer draft is cut at the last full word | 320 |

When the button cannot produce a draft it says why, in the same words every time: "AI drafts are switched off for this plugin.", "No Gemini API key is saved. Add one in the AI tab, then try again.", "Google Gemini refused the request (HTTP 429): ..." with the service's own sentence after it, "This site could not reach Google Gemini", "Google Gemini blocked this request", or "Google Gemini returned no text. Try again." **Put back the text I had before** restores what was in the box.

### The Terms tab

Seven short paragraphs, read only: the GPL licence, what the plugin does and does not do to an order, that the credentials are yours and you are responsible for them, that the order details in the message leave the site for the Whats360 service (and, only when you press the AI button, the situation, tone, language and placeholder names go to Google), that you need the recipient's consent, the no-warranty line, and the support routes. The text is not a setting; it travels with the plugin.

### The Guide tab

Each tab's steps in a few lines, the payment methods block, and the support links: your account panel, the walkthrough of the panel, the full playlist, a ticket from inside your account, and WhatsApp support on 201030741766.

## 11. The six events, and the VirtueMart statuses

The bridge reads the VirtueMart status of the order and fires the event that belongs to it. The switch for that event decides whether anything is sent. A status with no switch behind it, including a custom status your shop added, sends nothing and writes nothing.

| Event | VirtueMart status that fires it | Switch | Default |
|---|---|---|---|
| Order created | The moment VirtueMart stores a new order, before the payment step | Send when an order is created | On |
| Order confirmed | C (Confirmed) or U (Confirmed by shopper) | Send when an order is confirmed | Off |
| Order shipped | S | Order shipped | Off |
| Order delivered | F | Order delivered | Off |
| Order cancelled | X (Cancelled) or D (Cancelled by shopper) | Order cancelled | Off |
| Order refunded | R | Order refunded | Off |

Out of the box every event sends the same text, the Message box. That is right for the created event and wrong for the rest, so either put `{order_status}` in the one message or write a text per event on the Templates tab.

## 12. The message placeholders

Eight placeholders work in the Message box and in every template on the Templates tab. They are replaced with the order's values at the moment the message is sent.

| Placeholder | What it becomes | When it has no value |
|---|---|---|
| `{order_number}` | The order number as VirtueMart shows it; the order id when the shop stores no separate number | Never empty |
| `{order_total}` | The order total as stored on the order | The stored total, not the unit price: two units at 20.00 shows 40.00 |
| `{order_currency}` | The currency code of the order, for example `EGP` | Empty only when the order has no currency |
| `{customer_name}` | The name on the order's billing address | The word there is used, so the message still reads |
| `{order_status}` | The readable name of the order status at that moment, as VirtueMart names it | Empty when the order has no status |
| `{tracking_link}` | A tracking link, when the shop stores one on the order | Empty when there is none; the label around it goes with it |
| `{customer_phone}` | The phone number on the order. It can also go in Recipients on a line of its own to send to the customer as well | Empty when the order has no phone |
| `{site_name}` | The name of your Joomla site | Never empty |

The rules when a value is missing:

- A placeholder with no value takes its label with it, so `Total: {order_total} {order_currency}.` with no total loses the whole "Total: ..." part.
- A label is only removed when the placeholder sits at the end of it, so a longer sentence is never cut in half.
- A placeholder the plugin does not know is removed from the text.
- Spaces and doubled punctuation left behind are cleaned up before sending.

Write them exactly as printed, with the braces and in lower case.

## 13. The Message log

**Components**, **Whats360 Order Alerts for VirtueMart**, **Message log**. Every attempt and every reason it did not attempt, newest first, read only. The list shows the newest 100 rows; the four filters carry the count of the whole table.

| Column | What it holds |
|---|---|
| ID | The row number. The newest row has the highest ID, and a number is never reused |
| When | The date and time the row was written, in the site's timezone. That is the time of the attempt, not the time of the order |
| Event | `order_created`, `order_confirmed`, `order_shipped`, `order_delivered`, `order_cancelled`, `order_refunded`, or `hooktest` for the test button |
| Order | The VirtueMart order id. `0` on a test row |
| Recipient | The WhatsApp address the message went to, in the form `201030741766@s.whatsapp.net`. Empty when the row was skipped before a number was reached |
| Status | `sent`, `failed` or `skipped` |
| HTTP | The code the service answered with. `0` means no answer arrived at all |
| Message | The exact text that was sent, or would have been sent |
| Reason | The plugin's own sentence: why it was skipped, what went wrong, or which template the text came from |
| Their answer | The service's reply, verbatim, with every secret removed |

**The three statuses**

- `sent`: the service accepted the message. The HTTP code is 2xx and Their answer holds the reply.
- `failed`: a request was made and the service refused it, or no answer arrived. The reason says what the plugin understood.
- `skipped`: nothing was sent, on purpose, before any request. The reason is one of the sentences in section 5.

## 14. Troubleshooting

| Symptom | What it means | The fix |
|---|---|---|
| Orders arrive, nothing is sent, the log says the token is empty although a token is saved | An older build read every setting as its default | Install the 1.0.2 package over it |
| The token box looks empty after a reload | This is how it works: a saved secret is never sent back to the browser | Look at the line under the box. "A value is saved. Leave the box empty to keep it." is the proof |
| The test button answers "Fill in the token and the device first" with the boxes empty | The saved values are empty too | Save the token and the device, then test again |
| The test answers "The HookURL must start with https://." | HookURL mode with a link that is not https | Copy the link from the dashboard again |
| The test answers "Only a public https address can be tested." | The address points at localhost, a private network or a reserved range | Use the real service address or the link the dashboard gave |
| The test answers "Whats360 refused the request (HTTP 401): ..." | The service rejected the token | Check the token in the dashboard, paste it again, save |
| "... cannot tell whether a message was sent ..." | A receiving link answered 2xx without a status the plugin can read | Look at the phone. The row is in the log either way with the full answer, and no second copy will be sent for that order and number |
| HTTP 0 in a failed row | The request never completed: wrong service address, a firewall or DNS on the server | Check the Service address, then the server's outbound HTTPS |
| HTTP 429 | A rate or message limit was reached | Wait, and check the plan in the account |
| HTTP 404 | Usually a wrong service address, or a device that does not exist on the account | Check both |
| HTTP 5xx | The service had a problem | The message was not sent; the next firing of that event will try again |
| A skipped row says the message was already sent | The duplicate guard doing its job, for example an order that moved between C and U | Nothing to do |
| Raw keys such as `SKIP_NO_TOKEN` in the log | An older build | Install 1.0.2 |
| A local number was accepted and the service refused it | An older build turned it into an address the service rejects | Install 1.0.2, then use the international form |
| The package answers "Uninstall: Missing manifest file" | An older build | Install 1.0.2, then uninstall |
| `{order_total}` looks doubled | It is the order total as stored on the order, not the unit price | Not a defect |

**Before you go live**

- Both plugins are enabled, and the component shows as enabled.
- The token and the device are saved, or HookURL mode has all four steps done.
- At least one recipient number is in international form, with no leading zero.
- Only the events you want are switched on.
- The message suits those events and every placeholder in it is one of the eight.
- The test button answers with the success headline, and its row is in the log.
- One real order was placed and its row appears with the status `sent`.

## 15. Install, upgrade, uninstall

**Install.** System, Install, Extensions, upload the ZIP. The installer enables both plugins and says where to go next.

**Upgrade.** From 1.0.1 the package declares an update server, `https://whats360-api.github.io/whats360-virtuemart-plugin/updates.xml`, so Joomla offers new versions under **System**, **Update**, **Extensions**, and counts them on the dashboard. The update installs over the old one as an upgrade: the three extensions are replaced in place and every setting stays exactly as it was, including the token, the device, the recipients, the switches, the message, every template, the AI key and every row in the Message log. No order is resent and no test message is sent by an update. If nothing appears, open **System**, **Update**, **Update Sites**, check the Whats360 entry is listed, press **Purge Cache**, and look again; a site that cannot reach the address can install the new ZIP by hand, which upgrades in place the same way. A site on an older build installs 1.0.2 by hand once.

**Uninstall.** System, Manage, Extensions, select the package and uninstall. The three extensions, the Components menu item, the files and the log table all go. The log rows go with the table, so take a backup first on a live shop.

## 16. Licence, version and changelog

GNU General Public License version 2 or later. The full text ships in the package as `license.txt` and is published at https://whats360-api.github.io/whats360-virtuemart-plugin/license.html.

| Version | Date | What changed |
|---|---|---|
| 1.0.2 | 10 December 2026 | Fixes the two buttons that did nothing: **Test the connection** and **Write a draft** now go through `com_ajax` as Joomla expects. The device list reads more than one shape of the service's answer, falls back to the raw answer when the shape is not recognised, and shows the service's own message on a 4xx. The manifests inside the package are 1.0.2. Package 132,186 bytes |
| 1.0.1 | 9 December 2026 | Adds the Joomla update server, so the package updates itself from here on, and the installer removes the second update entry older builds registered for the plugin itself. No field, label, default or screen changed. Package 133,232 bytes |
| 1.0.0 | 9 December 2026 | First release. Package 137,056 bytes |

The file on the release is the package exactly as it was tested. It is not rebuilt for the release. Verified on this exact file: JED Checker 3.4.0, 14 of 14 checks green; the six-stage test run passed with seven live order events each carrying a provider id; one item is blocked, the empty-database half of the clean-install test, because the hosting account has a single MySQL database.

## 17. Repository layout

| Path | What it holds |
|---|---|
| `src/` | The package tree as it is built: the package manifest, `script.php`, the package language file, `plg_system_whats360vmc`, `plg_system_whats360vmb` and `com_whats360vm` |
| `updates.xml` | The Joomla update feed served by GitHub Pages |
| `license.html` | The licence page the update feed and the JED listing point at |
| `pkg_whats360_vm_alerts-1.0.2-42f065fa.zip` | The released package, byte for byte, is the v1.0.2 release asset, not a file in this repository: https://github.com/whats360-api/whats360-virtuemart-plugin/releases/download/v1.0.2/pkg_whats360_vm_alerts-1.0.2-42f065fa.zip |
| `LICENSE` | GNU General Public License version 2 or later |

## 18. Support

- Account and dashboard: https://whats360.live/user/
- Open a ticket: https://whats360.live/user/tickets
- WhatsApp support: 201030741766 (https://wa.me/201030741766)
- Whats360 terms: https://affiegy.com/whats360-terms/
- Whats360 privacy policy: https://whats360.live/privacy
- The HikaShop package in this family: https://github.com/whats360-api/whats360-joomla-plugin
- The WordPress plugin in this family: https://github.com/whats360-api/whats360-wordpress-plugin

The product is Whats360 Order Alerts; Whats360 is also the messaging service it sends through.

## 19. Frequently asked questions

**Where is the log kept?**

**Components**, **Whats360 Order Alerts for VirtueMart**, **Message log**. It is the plugin's own table, `#__whats360vm_order_alerts_log`, and it never reads or writes the HikaShop package's table. Every attempt and every skip is a row, newest first, read only. The list shows the newest 100 rows; the four filters carry the count of the whole table. A test send is logged too, as event `hooktest` with order `0`.

**What does a `skipped` row mean, and when is one written?**

A skip is written before any request is made, with a sentence that says why. The reasons are: a setting the send needs is empty (no recipient number, no token or device, an empty message, a number that is not valid), the lock for that order, event and number could not be taken, or the message was already sent for that order, event and number. An event whose switch is off is the one case that writes nothing at all.

**How do I send a test message?**

On the Plugin tab, press **Send a test and show the answer**. It sends one real message through the path selected on the screen, using the values on the screen, and prints exactly what came back. Nothing is saved by testing. It needs a recipient number first, and in Direct API mode it also needs the token and the device.

**In HookURL mode, what does the log show when the link answers 200 but no message went out?**

The row keeps that HTTP code and the link's own answer in **Their answer**. A receiving link with no webhook behind it answers 200 and produces no message, and a 200 alone cannot tell you which of the two you have: that is what the test button is for. One more rule worth knowing: a row with status `failed` and a 2xx code counts as sent for that order, event and number, so a second attempt is skipped rather than sending a duplicate.

**How does the plugin learn about a new version?**

The package manifest declares an update server, `updateservers` in `pkg_whats360_vm_alerts.xml`, pointing at https://whats360-api.github.io/whats360-virtuemart-plugin/updates.xml. Joomla reads that feed and offers the new version under **System**, **Update**, **Extensions**.

## Contact / التواصل

- Whats360 business WhatsApp: **+201030741766**
- WhatsApp link: **https://wa.me/201030741766**
