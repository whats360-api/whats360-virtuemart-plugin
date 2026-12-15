# Whats360 Order Alerts for VirtueMart — user guide

A Joomla plugin that sends a WhatsApp message from your own Whats360 account when VirtueMart creates an order or when its status changes, and writes every attempt, and every reason it did not attempt, to a log screen inside Joomla, with the HTTP code and the service's own answer.

Version **1.0.2** · Joomla 5 with VirtueMart 4.8.10 · GNU GPL version 2 or later licence.

## 1. What the plugin does and who it is for

A VirtueMart store already stores every order in Joomla. This plugin reads those orders and turns them into WhatsApp messages. It changes nothing else: it touches no order, no price, no status and no customer data.

What the store owner gets:

- A WhatsApp message on their phone the moment the order arrives, instead of refreshing the orders screen in VirtueMart.
- The same for the steps that matter after that: confirmation, shipping, delivery, cancellation and refund.
- A message in the store's own words, filled with the order number, the total and the customer's name.
- A log screen that answers a month later: was it sent, to whom, and what did the service say, without asking a developer.

What the plugin never does:

- It changes no order, no price, no status and no customer data. It reads the order and sends a message.
- It sends nothing until the token and the device (or the HookURL), at least one recipient number, and the event you want are all set.
- The optional AI button writes text into the message field only. It sends no message and saves no form.

## 2. Requirements

| Requirement | Value | If it is missing |
|---|---|---|
| Joomla | Joomla 5 (the screens were photographed on 5.4.7) | The package installs as a Joomla 5 extension |
| VirtueMart | VirtueMart 4.8.10, with the VirtueMart package and its plugins installed and the store working | A site without VirtueMart installs the plugin and has no orders to send about |
| PHP | 8.1 or later | An older PHP stops the plugin loading |
| Whats360 account | The account token and a connected device, or an internal webhook address in HookURL mode | Nothing can be sent, and the log says which value is missing |
| Permission | A Joomla administrator who can install extensions and enable plugins | The settings screen needs `core.manage` on plugins, and so does the test button |

Tested on VirtueMart 4.8.10. Nothing in the code limits it to one version.

## 3. Install and enable

### Install

1. In the Joomla administrator open **System**, then **Install**, then **Extensions**.
2. Choose the ZIP file on the Upload Package File tab and upload it.
3. Joomla answers with the package name and the extensions it installed.

If **Missing manifest file** appears, the package was unpacked and re-zipped, or the upload was cut. Download the release again and upload the file as it is.

### Make sure the three extensions are enabled

The installer enables both plugins itself, so a fresh install is ready to work. Check anyway: a plugin someone disabled by hand stays disabled after an update.

Open **System**, then **Manage**, then **Plugins** and search for `whats360`. These two should show a green check:

- **Whats360 Order Alerts for VirtueMart - system** (element `whats360vmc`): the working part, which is the settings screen, the send path, the test button and the log table.
- **Whats360 Order Alerts for VirtueMart - bridge** (element `whats360vmb`): reads VirtueMart order events and hands them to the system plugin.

The third is the **Whats360 Order Alerts for VirtueMart** component, the log screen under Components, and the installer enables it too.

What the package installs:

| Extension | Type | Version in 1.0.2 | What it is |
|---|---|---|---|
| `pkg_whats360_vm_alerts` | package | 1.0.2 | Installs the three extensions together and removes them together, and has no settings |
| `plg_system_whats360vmc` | system plugin | 1.0.2 | The settings screen with six tabs, the send path, the test button, the AI button and the log table |
| `plg_system_whats360vmb` | VirtueMart bridge | 1.0.2 | Listens to VirtueMart order events and hands the order values to the system plugin, and has no settings |
| `com_whats360vm` | component | 1.0.2 | The **Message log** screen under Components, read-only |

The system plugin keeps its log in its own table `#__whats360vm_order_alerts_log`, and neither reads nor writes the HikaShop package's table.

## 4. Every screen and every field

The plugin screen has six tabs: Plugin, Description, Templates, AI drafts, Terms and Guide. The **Plugin** tab is the one that lets the plugin send, and its order on the screen is the order to fill it in.

### Plugin tab

| Field | What it does | Default, empty, or error |
|---|---|---|
| Service address (advanced, leave it as it is) | The address of the messaging service the plugin calls in Direct API mode | `https://whats360.live/api/v1`. A wrong value stops every message and the log row shows the failure |
| How messages leave this site | The transport choice: Direct API (the default) or HookURL (advanced) | Direct API |
| HookURL | The receiving address of an internal webhook you created in the dashboard for one device | Empty in Direct API mode. In HookURL mode an empty address sends nothing and the log says HookURL is empty |
| HookURL secret (optional) | A shared secret sent in the `X-Hook-Secret` header with every HookURL request | Optional. Leave it empty if the webhook has no secret |
| API token | The Whats360 account token. Type a new one only to replace the saved one | A value is saved. Leave the box empty to keep it, and tick **Remove the saved value** to delete it |
| Device | The device in your account that sends the message, such as `whats360user` | Empty means the send is skipped and the log says the device is empty |
| Test the connection / Send a test and show the answer | Sends one real message over the chosen path, with the values on the screen, and prints exactly what came back. The test saves nothing | With no number it answers "Add a recipient number first". In Direct API with no token or device it answers "Fill in the token and the device first" |
| Recipients | The numbers that receive the message, with the country code, one per line or separated by commas, and a semicolon works too. `{customer_phone}` on its own line also sends to the order's phone | Empty means nothing is sent, and the log says there is no recipient number |
| Last attempt | The newest row in the plugin's log table as written: id, created, event, order_id, recipient, status, http_code, message, reason and response. Read-only | Empty until something is logged |
| Send when an order is created | Sends the message when VirtueMart creates a new order | Yes |
| Send when an order is confirmed | Sends when the order moves to the confirmed status, the step after payment | No |
| Order shipped | Sends when the status moves to shipped | No |
| Order delivered | Sends when the status moves to delivered | No |
| Order cancelled | Sends when the status moves to cancelled | No |
| Order refunded | Sends when the status moves to refunded | No |
| Message | The text sent when the Templates tab has no text for that event. The eight variables are replaced with the order's values at send time | `Hi {customer_name}, thank you for your order {order_number} at {site_name}. Total: {order_total} {order_currency}.` An empty field means the event is skipped and the log says the message is empty |
| Write a draft | The AI button. When AI drafts are on it fills the message field with a draft you can edit. It sends nothing and saves nothing | When AI drafts are off the row reads "AI drafts are off. Turn them on in the AI tab..." |

### How a typed number becomes an address

- Everything that is not a digit is removed, so spaces, dashes and brackets do no harm.
- A number that starts with `00` loses the two zeros, and is the same as writing it with a plus sign.
- A number that still starts with a single zero is refused. A local number such as `01012345678` is not a WhatsApp address, and sending it reaches another account.
- A number shorter than eight digits is refused for the same reason.
- The same number written twice is sent to once.

### Description tab

The plugin's summary of itself: what it sends, when, and that the VirtueMart bridge comes in this package. No settings on this tab.

### Templates tab

| Field | What it does | Default, empty, or error |
|---|---|---|
| Languages | The language codes the messages are written in, separated by commas, such as `en-GB, ar-EG`. One box is drawn for each | Empty uses the site language. Type the codes and press Save for the boxes to appear |
| Messages | One box per event, and one box per language inside the event. The box used is the one for the event that happened, in the order's language | An empty box falls back to the Message field on the Plugin tab |

The language used: the order's language first, then the same language without its region (`ar` for `ar-EG`), then the first box that is not empty.

### AI drafts tab

| Field | What it does | Default |
|---|---|---|
| AI drafts | Shows the **Write a draft** button under the message field, and writes a draft with Google Gemini on your key | No. Nothing leaves the site before the button is pressed |
| Google Gemini API key | Your key from Google AI Studio. It is stored with the plugin settings, is not shown again after saving, and is sent only to Google and only when the button is pressed | No key saved yet. An empty field on save keeps the saved key, and **Remove the saved key** deletes it |
| Model | The Gemini model that writes the draft. Only chat models are offered, and the plugin refuses a model the interface does not offer | `gemini-3.5-flash-lite` |
| Default language | The language the draft is written in, and another can be chosen for a single draft | English |
| Default tone | The draft's tone: friendly, formal, casual, apologetic or enthusiastic | friendly |
| Longest message | The longest draft in characters, from 40 to 2000. A longer one is cut at the last whole word | 320 |

When the button cannot produce a draft it says why in the same words every time: "AI drafts are switched off for this plugin.", or "No Gemini API key is saved. Add one in the AI tab, then try again.", or "Google Gemini refused the request (HTTP 429): ..." with the service's sentence, or "This site could not reach Google Gemini", or "Google Gemini blocked this request", or "Google Gemini returned no text. Try again.". **Put back the text I had before** restores what was in the field.

### Terms and Guide tabs

- **Terms**: seven short paragraphs, read-only: the GPL licence, what the plugin does with the order and what it does not, that the credentials are yours and you are responsible for them, that the order details in the message leave the site for the Whats360 service (and, only when the AI button is pressed, the status, the tone, the language and the variable names go to Google), that you need the recipient's consent, the warranty disclaimer line, and the support routes.
- **Guide**: the steps for each tab in a few lines, the payment methods, and the support links: your account dashboard, the dashboard guide, the video playlist, a ticket from inside your account, and WhatsApp support on 201030741766.

## 5. Connect WhatsApp step by step

### Step 1: take the token and the device from your account

Sign in at https://whats360.live/user/.

- **API token** is your account token. Treat it as a password: whoever holds it can send from your account.
- **Device** is the name of the device in the account that will send, such as `whats360user`. The device is linked to a phone once with the pairing code the dashboard shows, and then stays connected.

HookURL mode uses neither of them.

### Step 2: fill the Plugin tab

1. Leave **Service address** at its default, and **How messages leave this site** on Direct API.
2. Paste the token into **API token**. The field shows empty on load even when a token is saved, and the line under it says whether a value is saved.
3. Type the device name into **Device**.
4. Add the numbers that receive the alert in **Recipients**, one per line or separated by commas, with the country code and no leading zero.
5. Press **Save**.
6. Press **Send a test and show the answer** (step 7 below).

### Step 3: HookURL mode (advanced)

HookURL mode saves no token on the site. Every message is sent to a receiving address, and the device behind that address in the dashboard is what sends it. Four conditions must hold, and all four are printed on the Plugin tab:

1. There is an **Incoming** webhook in the dashboard.
2. Its address is pasted into **HookURL**.
3. Its field mapping is the top-level fields `phone`, `message` and `name`.
4. Its **WhatsApp auto reply** box holds `{{message_field}}`.

An empty auto reply sends nothing however correct the field mapping is. A receiving address with no webhook behind it answers 200 and produces no message, which is why the test button exists: it tells you which of the two you have.

**HookURL secret** is optional, and when set it travels in the `X-Hook-Secret` header. A saved secret is not shown again; leave the field empty to keep it, or tick **Remove the saved value** to delete it.

## 6. Recipients

- Numbers are written once with the country code. `{customer_phone}` on its own line adds the order's number, so the same copy reaches the customer.
- Every message goes to every number in **Recipients**, and the test message goes to the first.
- The same number written twice is sent to once.
- One message leaves per order, per event and per number; two recipients mean two rows.

## 7. The six moments and VirtueMart statuses

The bridge reads the order status in VirtueMart and fires the event that belongs to it. That event's switch decides whether anything is sent. A status with no switch behind it, including a custom status your store added, sends nothing and writes nothing.

| Event | The VirtueMart status that fires it | Switch | Default |
|---|---|---|---|
| Order created | The moment VirtueMart saves a new order, before the payment step | Send when an order is created | On |
| Order confirmed | C (Confirmed) or U (Confirmed by shopper) | Send when an order is confirmed | Off |
| Order shipped | S | Order shipped | Off |
| Order delivered | F | Order delivered | Off |
| Order cancelled | X (Cancelled) or D (Cancelled by shopper) | Order cancelled | Off |
| Order refunded | R | Order refunded | Off |

Out of the box every event sends the same text, the Message field text. That is right for the first event and wrong for the others, so put `{order_status}` in the one message, or write text per event on the Templates tab.

## 8. The eight variables

Eight variables work in the Message field and in every template on the Templates tab, and are replaced with the order's values at send time.

| Variable | What it becomes | When it has no value |
|---|---|---|
| `{order_number}` | The order number as VirtueMart shows it; the order id if the store has no separate number | Never empty |
| `{order_total}` | The order total as stored | The stored total, not the unit price: two units at 20.00 shows 40.00 |
| `{order_currency}` | The order currency code, such as `EGP` | Empty only when the order has no currency |
| `{customer_name}` | The name on the order's billing address | The word already there is used, so the message stays readable |
| `{order_status}` | The readable name of the order status at that moment as VirtueMart names it | Empty when the order has no status |
| `{tracking_link}` | A tracking link, when the store stores one on the order | Empty when there is none, and the text around it goes with it |
| `{customer_phone}` | The phone number on the order. It can also be put in Recipients on its own line to send to the customer as well | Empty when the order has no phone |
| `{site_name}` | The Joomla site name | Never empty |

The rules for a missing value:

- A variable with no value takes the text around it with it, so `Total: {order_total} {order_currency}.` with no total loses the whole "Total: ..." part.
- The surrounding text is removed only when the variable is at its end, so a longer sentence is never cut in half.
- A variable the plugin does not know is removed from the text.
- Spaces and doubled punctuation left behind are cleaned before sending.

Write them exactly as printed, in curly brackets and in lower case.

## 9. Test before going live

Press **Send a test and show the answer** under the HookURL steps. It sends one real message to the first number in Recipients, with the values on the screen, and prints the service's own answer.

A good answer has two parts: the heading **The API accepted the message**, and the answer under it. In the answer `success` is `true`, `message` says the message was sent, and `chat_jid` is the number it went to. If the message reaches the phone, the setup works.

The test saves nothing, and it is logged as a real send: the row carries the event `hooktest` and the order `0`, so you can match the message on the phone to a row in the log.

### Before going live

- Both plugins are enabled, and the component shows as enabled.
- The token and the device are saved, or the four HookURL steps are complete.
- At least one recipient number in international format with no leading zero.
- Only the events you want are on.
- The message suits those events, and every variable in it is one of the eight.
- The test button answers with the success heading, and its row is in the log.
- One real order was placed and its row shows `sent`.

## 10. Reading the log

**Components**, then **Whats360 Order Alerts for VirtueMart**, then **Message log**. Every attempt and every reason it did not attempt, newest first, read-only. The list shows the newest 100 rows, and the four filters carry the count of the whole table.

| Column | What it holds |
|---|---|
| ID | The row number. The newest has the highest number, and a number is never reused |
| When | The date and time the row was written, in the site timezone, which is the attempt time, not the order time |
| Event | `order_created`, `order_confirmed`, `order_shipped`, `order_delivered`, `order_cancelled` or `order_refunded`, or `hooktest` for the test button |
| Order | The VirtueMart order id. `0` in a test row |
| Recipient | The WhatsApp address the message went to, in the form `201030741766@s.whatsapp.net`. Empty when the row is skipped before reaching a number |
| Status | `sent`, `failed` or `skipped` |
| HTTP | The code the service answered with. `0` means no answer arrived at all |
| Message | The text that was sent exactly, or would have been sent |
| Reason | The plugin's sentence: why it skipped, what failed, or which template the text came from |
| Their answer | The service's answer as it is, with every secret removed |

The three statuses:

- `sent`: the service accepted the message. The code is 2xx and **Their answer** holds the answer.
- `failed`: a request was sent and the service refused it, or no answer arrived. The reason says what the plugin understood.
- `skipped`: nothing was sent, on purpose, before any request. The reason is one of the sentences in section 11.

## 11. Troubleshooting

| What you see | What it means | The fix |
|---|---|---|
| Orders arrive and nothing is sent, and the log says the token is empty although a token is saved | An older build read every setting as its default | Install package 1.0.2 over it |
| The token field looks empty after a reload | That is how it works: a saved secret is not returned to the browser | Look at the line under the field. "A value is saved. Leave the box empty to keep it." is the proof |
| The test button answers "Fill in the token and the device first" and both fields are empty | The saved values are empty too | Save the token and the device, then test again |
| The test answers "The HookURL must start with https://." | HookURL mode with an address that is not https | Copy the address from the dashboard again |
| The test answers "Only a public https address can be tested." | The address points at localhost, a private network or a reserved domain | Use the real service address or the address the dashboard gave you |
| The test answers "Whats360 refused the request (HTTP 401): ..." | The service refused the token | Check the token in the dashboard, paste it again, and save |
| "... cannot tell whether a message was sent ..." | A receiving address answered 2xx with no status the plugin can read | Look at the phone. The log row carries the full answer either way, and no second copy is sent for that order and number |
| HTTP 0 in a failed row | The request did not complete: a wrong service address, or a firewall or DNS on the server | Check Service address, then the server's HTTPS egress |
| HTTP 429 | You reached the rate limit or the message limit | Wait, and check the plan in the account |
| HTTP 404 | Usually a wrong service address, or a device that is not in the account | Check both |
| HTTP 5xx | A problem at the service | The message was not sent, and the next event will try again |
| A skipped row saying the message was already sent | Duplicate protection doing its work, such as an order that moved between C and U | Nothing |
| Raw keys such as `SKIP_NO_TOKEN` in the log | An older build | Install 1.0.2 |
| A local number was accepted and the service refused it | An older build turned it into an address the service refuses | Install 1.0.2, then use the international format |
| The package answers "Uninstall: Missing manifest file" | An older build | Install 1.0.2, then uninstall |
| `{order_total}` looks doubled | It is the order total as stored, not the unit price | Not a fault |

## 12. FAQ

**Where is the log kept?**
**Components**, then **Whats360 Order Alerts for VirtueMart**, then **Message log**. It is the plugin's own table `#__whats360vm_order_alerts_log`, and it neither reads nor writes the HikaShop package's table. Every attempt and every skip is a row, newest first, read-only. The list shows the newest 100 rows, and the four filters carry the count of the whole table. A test send is logged too, as a `hooktest` event with order `0`.

**What does a `skipped` row mean, and when is it written?**
A skip is written before any request, with a sentence saying why: a setting the send needs is empty (no recipient number, no token and no device, an empty message, or an invalid number), or the lock for that order, event and number was not taken, or the message was already sent for the same order, event and number. An event whose switch is off is the only case that writes nothing at all.

**How do I send a test message?**
On the Plugin tab press **Send a test and show the answer**. It sends one real message over the path chosen on the screen, with the values on the screen, and prints exactly what came back. The test saves nothing. It needs a recipient number first, and in Direct API mode it needs the token and the device as well.

**In HookURL mode, what does the log show when the address answers 200 and no message leaves?**
The row keeps that code and the address's own answer in **Their answer**. A receiving address with no webhook behind it answers 200 and produces no message, and 200 alone does not tell you which case you have: that is why the test button exists. Another rule worth knowing: a row with status `failed` and a 2xx code counts as sent for that order, event and number, so a second attempt is skipped instead of sending a duplicate.

**How does the plugin know a new version exists?**
The package manifest declares an update server, `updateservers` in `pkg_whats360_vm_alerts.xml`, pointing at https://whats360-api.github.io/whats360-virtuemart-plugin/updates.xml. Joomla reads that file and offers the new version under **System**, then **Update**, then **Extensions**.

**Can it be installed next to the HikaShop package?**
Yes. The two packages install and run on the same site, and they are separate extensions with separate settings and separate log tables, and they have been installed together on one Joomla 5 test site.

## 13. Notes on this release

- Version **1.0.2**, package `pkg_whats360_vm_alerts-1.0.2.zip`, 132,186 bytes.
- 1.0.2 fixes the two buttons that did nothing: **Test the connection** and **Write a draft** now go through `com_ajax` the way Joomla expects. The device list reads more than one shape of service answer, falls back to the raw answer when it does not know the shape, and shows the service's message on 4xx. The inner package manifests are 1.0.2.
- Not in this build, and not promised for a date: resending a failed message automatically. The HikaShop package in the family does it (a resend button on the failed row, a resend-all button, and a scheduled pass that retries transport failures up to three times). This package does not, so a failure here is logged and left until the event runs again.
- Not in this build: a bridge for a store other than VirtueMart.
- Planned for a later release, and every item is a gap in 1.0.2 rather than a promise with a date: resending a failed message, a second template for the customer, a different recipient per event, delivery status in the log, and ready Arabic templates per event. The administrator screens come in Arabic today, the messages do not: the Templates tab starts empty and the default text is English.

## 14. Support and licence

- Account and dashboard: https://whats360.live/user/
- Support ticket: https://whats360.live/user/tickets
- WhatsApp support: 201030741766 (https://wa.me/201030741766)
- Email: info@whats360.live
- Product page: https://affiegy.com/whats360-plugins/virtuemart/
- Whats360 terms: https://affiegy.com/whats360-terms/
- Privacy policy: https://whats360.live/privacy
- Licence page: https://whats360-api.github.io/whats360-virtuemart-plugin/license.html

Licence: GNU General Public License version 2 or later. The full text comes in the package as `license.txt`.

The name on the JED page: Whats360 Order Alerts for VirtueMart, record 18347, version 1.0.2.
