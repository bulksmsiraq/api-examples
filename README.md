# Bulk SMS Iraq API: v5 examples

Send **verification codes (OTP)** on **WhatsApp, Telegram and SMS** with **automatic fallback**, plus **SMS** and **WhatsApp templates**, to every Iraqi network (**Zain, Asiacell, Korek**) from one REST API.

**[bulksmsiraq.com](https://bulksmsiraq.com/)** · [API docs](https://bulksmsiraq.com/docs/) · [OTP API](https://bulksmsiraq.com/otp-api-in-iraq/) · [WhatsApp OTP](https://bulksmsiraq.com/whatsapp-otp-api-iraq/) · [Prices](https://bulksmsiraq.com/bulk-sms-pricing-to-iraq/) · [Sign up free](https://bulksmsiraq.com/sign-up/)

> Self-service: create an account in about 1 minute and get a **free 1,670 IQD ($1) test balance**. Official Meta Tech Partner · team in Erbil.

## Quick start

1. [Sign up](https://bulksmsiraq.com/sign-up/), copy your **API key** from the dashboard and note your **Sender ID**.
2. `cp .env.example .env` and fill in `BSI_API_KEY` and `BSI_SENDER_ID` (or export them).
3. Send a code, keep the returned `id`, then verify what the user typed:

```bash
export BSI_API_KEY=your_api_key BSI_SENDER_ID=YourApp
./curl/otp-send.sh 9647701234567 en          # -> {"status":"success",...,"id":"6745f1c2a9e3b"}
./curl/otp-verify.sh 9647701234567 6745f1c2a9e3b 482915   # -> {"status":"success"}
```

| Folder | What |
|---|---|
| [`curl/`](curl/) | Shell scripts: OTP send/verify, SMS, WhatsApp template |
| [`php/`](php/) | Plain PHP 8 client (cURL, no dependencies) + example |
| PHP SDK | `composer require bulksmsiraq/php-sdk`: [github.com/bulksmsiraq/php-sdk](https://github.com/bulksmsiraq/php-sdk) |
| [`laravel/`](laravel/) | Laravel service, controller and routes |
| [`node/`](node/) | Node.js 18+ client (built-in fetch) + example |
| [`python/`](python/) | Python client (`requests`) + example |
| [`csharp/`](csharp/) | .NET 6+ client (`HttpClient`) |
| [`java/`](java/) | Java 11+ client (`java.net.http`) |
| [`postman/`](postman/) | Postman collection (set `api_key`, `sender_id`, `phone`) |
| [`ERRORS.md`](ERRORS.md) | Every error code with what to do |

## Endpoints

Base URL: `https://api.bulksmsiraq.com/api/v5` (the previous address `https://gateway.standingtech.com/api/v5` keeps working for existing integrations) · Header: `Authorization: Bearer <API_KEY>` · JSON in, JSON out.

| Endpoint | Body | Notes |
|---|---|---|
| `POST /otp/send` | `recipient`, `sender_id`, `channel` (`whatsapp`/`telegram`/`sms`), `fallback` (`sms`/`telegram`/`none`), `message` (`auto` or your numeric code), `lang` (`en`/`ar`/`ku`/`fa`) | Returns `id`. Fallback works with `channel: whatsapp` only. |
| `POST /otp/verify` | `recipient` (same number), `id`, `code`, optional `expire: "no"` | `{"status":"success"}` = correct |
| `POST /sms/send` | `recipient`, `sender_id`, `message` | Any language; response shows `sms_count` and `cost` |
| `POST /whatsapp/send` | `recipient`, `sender_id`, `template`, `param1`, `param2`, ..., `lang` | Template must be approved by Meta and added to your account. Your template names and how many values each needs: portal > Templates > My templates. The older `message: "(template)(param1)(param2)"` format still works. |

Phone numbers: international format without `+`, e.g. `9647701234567`.

## Good to know

| Topic | Details |
|---|---|
| Billing | WhatsApp: you pay only for delivered messages; a failed attempt that falls back to SMS costs the SMS price only. SMS: charged when the operator accepts it. |
| Code expiry | WhatsApp codes: 3 minutes (shown to the user). SMS codes: 30 minutes. Single use; locked after 5 wrong attempts. |
| Languages | SMS: English, Arabic, Kurdish (Sorani), Persian. WhatsApp codes: English or Arabic (Meta's limit). |
| Limits | Per number: 2 codes / 30 s (`1907`), 5 / hour (`1906`), 10 / day (`1905`). Test numbers can be whitelisted. |
| Security | Keep the API key on your **server**. Never put it in a mobile app, browser code or a public repo. Restrict your key to your server IPs in the dashboard. |
| Sender ID | SMS goes out under your own registered Sender ID (Zain, Asiacell, Korek; up to 10 working days). |
| Prices | From 17 IQD per WhatsApp code: [price list and calculator](https://bulksmsiraq.com/bulk-sms-pricing-to-iraq/). [International prices](https://bulksmsiraq.com/international-pricing/) for 230+ countries. |

**Mobile apps (Flutter, React Native, Swift, Kotlin):** call **your own backend**, which calls this API with the key. Use any server example above.

## Support

Bulk SMS Iraq (StandingTech), Four Towers, Building A, Floor 8, Ainkawa, Erbil, Kurdistan Region of Iraq.
Technical support (WhatsApp): **+964 750 217 1212** · Sales and balance: **+964 750 216 1212** · info@bulksmsiraq.com

[Terms of Use](https://bulksmsiraq.com/terms-of-use/) · [Privacy](https://bulksmsiraq.com/privacy-policy/)

---
بە کوردی: [bulksmsiraq.com/ku](https://bulksmsiraq.com/ku/) · بالعربية: [bulksmsiraq.com/ar](https://bulksmsiraq.com/ar/)
