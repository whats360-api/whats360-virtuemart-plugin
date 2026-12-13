# Listing text — Whats360 Order Alerts for VirtueMart

Copy-paste blocks for the directory pages. Nothing here is published automatically: paste a block into the page yourself, in the field the heading names.

| Block | Where it goes |
|---|---|
| Short description | The one-line summary a directory shows in search results and at the top of the page |
| Long description | The body of the listing page |
| Feature bullets | The feature list, under the long description |
| Directory fields | Version, licence, platform and links, for the submission form |

## English

### Short description

```text
WhatsApp order alerts for VirtueMart on Joomla 5: every new order, confirmation, shipment, delivery, cancellation and refund sent to the store owner's phone through your own Whats360 account, with your own template.
```

### Long description

```text
Whats360 Order Alerts sends a WhatsApp message to the store owner when something happens to a VirtueMart order.

Six moments, one switch each: created, confirmed, shipped, delivered, cancelled and refunded. On a fresh install only created is on, so a new store never messages about a moment its owner did not choose. Each switch follows the VirtueMart status behind it (C or U for confirmed, S for shipped, F for delivered, X or D for cancelled, R for refunded), and a status with no switch behind it sends nothing.

The message text is your own, with eight placeholders for the order's values: order number, total, currency, customer name, order status, tracking link, customer phone and site name. An example template:

```
Hi {customer_name}, thank you for your order {order_number} at {site_name}. Total: {order_total} {order_currency}.
```

A placeholder the order has no value for takes its label with it, so nobody receives "Total: .". One message per moment and per language on the Templates tab, so an Arabic order takes the Arabic template and an English one takes the English template.

Send to the shop's own numbers, to the customer's phone from the order by putting `{customer_phone}` on a line of its own in Recipients, or to both.

Two connection modes: **Direct API** with your account token and device, or **HookURL** with a receiving link you create in the dashboard, which keeps no token on the site at all.

A read-only message log shows every attempt with its event, order, recipient, status, HTTP code, the exact text and the service's own answer, and every skipped event with its reason: an empty token, an empty device, no recipient, an empty message, a local number with a leading zero, or the same order, event and number already sent.

Nothing is sent twice: a lock per order, event and number stops two requests sending together, and the log is the memory that refuses the second copy.

An AI button writes the message for one moment and one language with your own Google Gemini key; it never sends and never saves.

The plugin reads the store's order events and never changes an order, a price, a status or a customer record. It ships its own update server, so Joomla offers new versions like any other extension.

Requirements: Joomla 5, VirtueMart (tested on 4.8.10), PHP 8.1 or later, and a Whats360 account with a token and a device (or an Incoming webhook).
```

### Feature bullets

```text
* Six order moments with one switch each, mapped to the VirtueMart statuses behind them
* Your own template with eight placeholders, one text per moment and per language
* Send to the shop's numbers, to the customer's phone from the order, or to both
* Two connection modes: Direct API (token and device) or HookURL, which keeps no token on the site
* Read-only message log with the HTTP code, the exact text and the service's answer for every attempt, and the reason for every skipped event
* Duplicate protection: a lock per order, event and number, and the log refuses a second copy
* AI button that writes the message with your own Google Gemini key and never sends
* Test button that sends one real message and prints exactly what the service answered
* Self-hosted update server, so Joomla shows new versions
* GPL-2.0-or-later, free
```

### Directory fields

| Field | Value |
|---|---|
| Extension name | Whats360 Order Alerts for VirtueMart |
| Element | `pkg_whats360_vm_alerts` |
| Version | 1.0.2 |
| Joomla | 5 |
| PHP | 8.1 or later |
| Store | VirtueMart (tested on 4.8.10) |
| Licence | GNU GPL v2 or later |
| JED listing | 18347 |
| Support | https://whats360.live/user/tickets |

---

## العربية

### وصف قصير

```text
تنبيهات طلبات واتساب لفيرتيمارت على جوملا 5: كل طلب جديد وتأكيد وشحن وتسليم وإلغاء واسترجاع يصل إلى هاتف صاحب المتجر عبر حساب Whats360 الخاص بك، بقالبك أنت.
```

### وصف طويل

```text
ترسل الإضافة رسالة واتساب إلى صاحب المتجر عندما يحدث شيء لطلب في فيرتيمارت.

وست لحظات، لكل واحدة مفتاح: إنشاء، تأكيد، شحن، تسليم، إلغاء، استرجاع. وفي التثبيت الجديد تكون لحظة الإنشاء وحدها مفتوحة، فالمتجر الجديد لا يراسل عن لحظة لم يخترها صاحبها. وكل مفتاح يتبع حالة فيرتيمارت خلفه (C أو U للتأكيد، وS للشحن، وF للتسليم، وX أو D للإلغاء، وR للاسترجاع)، والحالة التي لا مفتاح خلفها لا ترسل شيئًا.

ونص الرسالة نصك أنت، وفيه ثمانية متغيرات لقيم الطلب: رقم الطلب والإجمالي والعملة واسم العميل وحالة الطلب ورابط التتبّع وهاتف العميل واسم الموقع. مثال قالب:

```
Hi {customer_name}, thank you for your order {order_number} at {site_name}. Total: {order_total} {order_currency}.
```

والمتغير الذي لا قيمة له يأخذ معه النص المحيط به، فلا يستلم أحد "Total: .". ورسالة لكل لحظة ولكل لغة في تبويب Templates، فيأخذ الطلب العربي القالب العربي ويأخذ الإنجليزي القالب الإنجليزي.

والإرسال إلى أرقام المتجر، أو إلى هاتف العميل من الطلب بوضع `{customer_phone}` في سطر مستقل داخل Recipients، أو إلى الاثنين.

وطريقتان للاتصال: **Direct API** بتوكن حسابك والجهاز، أو **HookURL** برابط استقبال تنشئه في لوحة التحكم، ولا يحفظ توكنًا على الموقع أصلًا.

وسجل رسائل للقراءة فقط يعرض كل محاولة بحدثها وطلبها ومستلمها وحالتها وكود HTTP والنص بالضبط وردّ الخدمة نفسه، وكل حدث متجاوز بسببه: توكن فارغ، أو جهاز فارغ، أو لا مستلم، أو رسالة فارغة، أو رقم محلي بصفر بادئ، أو أن الطلب والحدث والرقم نفسها أُرسلت قبل ذلك.

ولا يُرسل شيء مرتين: قفل لكل طلب وحدث ورقم يمنع طلبين من الإرسال معًا، والسجل هو الذاكرة التي ترفض النسخة الثانية.

وزر الذكاء الاصطناعي يكتب رسالة لحظة واحدة ولغة واحدة بمفتاحك من Google Gemini، ولا يرسل ولا يحفظ.

والإضافة تقرأ أحداث طلبات المتجر ولا تغيّر طلبًا ولا سعرًا ولا حالة ولا بيانات عميل. وتعلن خادم تحديثات خاصًا بها، فتعرض جوملا الإصدارات الجديدة كأي امتداد آخر.

المتطلبات: جوملا 5، وفيرتيمارت (تم الاختبار على 4.8.10)، و PHP 8.1 أو أحدث، وحساب Whats360 بتوكن وجهاز (أو ويبهوك داخلي).
```

### نقاط المزايا

```text
* ست لحظات للطلب بمفتاح لكل واحدة، مربوطة بحالات فيرتيمارت خلفها
* قالبك أنت بثمانية متغيرات، ونص لكل لحظة ولكل لغة
* الإرسال إلى أرقام المتجر، أو إلى هاتف العميل من الطلب، أو إلى الاثنين
* طريقتان للاتصال: Direct API (توكن وجهاز) أو HookURL، ولا يحفظ توكنًا على الموقع
* سجل رسائل للقراءة فقط بكود HTTP والنص بالضبط وردّ الخدمة لكل محاولة، وسبب كل حدث متجاوز
* حماية من التكرار: قفل لكل طلب وحدث ورقم، والسجل يرفض النسخة الثانية
* زر ذكاء اصطناعي يكتب الرسالة بمفتاحك من Google Gemini ولا يرسل
* زر اختبار يرسل رسالة حقيقية واحدة ويطبع ما أجابته الخدمة بالضبط
* خادم تحديثات خاص، فتعرض جوملا الإصدارات الجديدة
* رخصة GPL-2.0-or-later، مجانية
```

### بيانات صفحة الدليل

| الحقل | القيمة |
|---|---|
| اسم الامتداد | Whats360 Order Alerts for VirtueMart |
| العنصر | `pkg_whats360_vm_alerts` |
| الإصدار | 1.0.2 |
| جوملا | 5 |
| PHP | 8.1 أو أحدث |
| المتجر | فيرتيمارت (تم الاختبار على 4.8.10) |
| الرخصة | GNU GPL الإصدار 2 أو أحدث |
| صفحة JED | 18347 |
| الدعم | https://whats360.live/user/tickets |
