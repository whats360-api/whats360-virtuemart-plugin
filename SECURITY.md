# Security

## How the package handles your data

- Every action goes through Joomla's own form token and ACL checks; only an administrator can change the settings.
- The API token and the HookURL secret are stored in the plugin's parameters and are shown as password fields, not as plain text. A saved value is never printed back on screen, never written to the log and never put in an error message.
- The plugin keeps its own log table. A row records the event, the order, the recipient, the status, the HTTP code, the message and the service's answer, so you can see what was sent and what was not.
- The plugin listens to VirtueMart's documented order events and never changes an order, a price, a status or a customer record.
- Uninstalling the package runs the plugin's uninstall SQL, which drops its log table.

## What leaves the site

- In Direct API mode: the recipient number, the message text and the device id go to the Whats360 service API over HTTPS, with the account token in an Authorization header.
- In HookURL mode: the same three values (`phone`, `message`, `name`) are posted to the Incoming webhook address you configured, with the optional secret in an `X-Hook-Secret` header. No token is held on the site in this mode.
- When you press **Write a draft**: the brief goes from the site's server to Google Gemini with your own key. The button never saves and never sends a message.

## What you are responsible for

- The messages you send, and the numbers you send them to.
- Having permission to message those people. Messages sent without permission can break the rules of the messaging platform and the law where you operate.
- Keeping the API token and the HookURL secret private. Anyone who holds the token can send from your account.

## Reporting a security issue

Report a suspected vulnerability privately to support before writing about it anywhere public. Include what you found, which version you tested, and the steps to reproduce it. Do not open a public issue with exploit details, and do not publish them in this repository.

## This repository

This repository is public. It carries no tokens, no keys, no passwords, no webhook secrets, no customer data, no phone numbers other than the public support number, and no internal dashboard links. The one number that appears anywhere in this repository is the public support number 201030741766.

Release files attached to GitHub Releases are the official package builds, unchanged. They are published under the GNU General Public License version 2 or later, which permits redistribution.
