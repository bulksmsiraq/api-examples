# Error codes

Every response is JSON. Check `status` first; on failure, `error.code` tells you what happened:

```json
{ "status": "failed", "error": { "code": "1216", "message": "Invalid Phone Number for Iraq" } }
```

Full, always-current list: https://bulksmsiraq.com/docs/#errors


## 10xx · Request

| Code | HTTP | Meaning | What to do |
|---|---|---|---|
| `1000` | 400 | Bad Request - The request could not be understood |  |
| `1001` | 400 | Invalid Request - Check the API Endpoint |  |
| `1002` | 401 | Unauthorized - No API Key found |  |
| `1003` | 400 | Invalid format |  |
| `1004` | 400 | Missing SenderID |  |
| `1005` | 403 | Forbidden - Access denied |  |
| `1006` | 404 | Resource not found |  |
| `1007` | 200 | Request method not allowed |  |
| `1008` | 429 | Too many requests - Rate limit exceeded | Slow down and retry after a short pause. |
| `1009` | 500 | Internal Server Error |  |
| `1010` | 400 | Bad Request - Do not use Auto here |  |
| `1011` | 400 | Invalid format of WhatsApp Request |  |
| `1012` | 400 | Bad Request - type or Channel was empty or Invalid |  |
| `1013` | 400 | Bad Request - Fallback was empty or Invalid use only (none, whatsapp, telegram) |  |

## 11xx · Authentication & account

| Code | HTTP | Meaning | What to do |
|---|---|---|---|
| `1100` | 401 | Authentication required |  |
| `1101` | 401 | Invalid API Key | Check the API key (Bearer token). |
| `1102` | 401 | Expired API Key |  |
| `1103` | 401 | Invalid or missing token |  |
| `1104` | 403 | Access denied - Insufficient permissions |  |
| `1105` | 403 | Account suspended or blocked |  |
| `1106` | 403 | Not allowed to use this SenderID for the given API KEY |  |
| `1107` | 403 | Your account has been disabled please contact admin |  |
| `1108` | 403 | IP address not allowed for this API key | Your IP whitelist (dashboard, Developers page) is on and this IP is not in it. Add the IP or call from an allowed server. |

## 12xx · Parameters

| Code | HTTP | Meaning | What to do |
|---|---|---|---|
| `1200` | 400 | Missing required parameter(s) |  |
| `1201` | 400 | Invalid parameter value |  |
| `1202` | 400 | Invalid JSON format |  |
| `1203` | 400 | Message body cannot be empty |  |
| `1204` | 400 | Invalid phone number format |  |
| `1205` | 400 | Sender ID contains invalid characters |  |
| `1206` | 400 | Sender ID is too long |  |
| `1207` | 400 | Receiver number is required |  |
| `1208` | 400 | Receiver number is blacklisted |  |
| `1209` | 400 | Please set your SenderID in the sender_id parameter! |  |
| `1210` | 400 | Pricing Error for Given SenderID please contact admin now |  |
| `1211` | 400 | International numbers disabled or Invalid Number |  |
| `1212` | 400 | Invalid Parameters - code must be set to Auto |  |
| `1213` | 400 | Invalid Parameters - Param2 is missing |  |
| `1214` | 400 | Invalid Parameters - Param3 is missing |  |
| `1215` | 400 | Invalid or missing template ID | Template not set up for your Sender ID. Ask support to add it. |
| `1216` | 400 | Invalid Phone Number for Iraq | Not a valid Iraqi mobile number (Zain, Asiacell, Korek). |
| `1217` | 400 | Invalid Type |  |
| `1218` | 400 | Only sms/telegram allowed as fallback for WhatsApp | fallback works only with channel "whatsapp". |
| `1219` | 400 | Message Format was invalid | WhatsApp: send `template` (with `param1`, `param2`, ...) or `message`. |
| `1220` | 400 | Country blocked by your settings | The number's country is blocked for this Sender ID (portal > International countries). |
| `1221` | 400 | This channel is off for this country in your settings | E.g. SMS abroad switched off for this Sender ID (WhatsApp only). Not charged. Change it in the portal > International countries. |

## 13xx · Rate limits & quotas

| Code | HTTP | Meaning | What to do |
|---|---|---|---|
| `1300` | 429 | Too many requests - Slow down | Slow down and retry after a short pause. |
| `1301` | 429 | Daily quota exceeded |  |
| `1302` | 429 | Monthly quota exceeded |  |
| `1303` | 429 | Message sending limit reached |  |

## 14xx · Data

| Code | HTTP | Meaning | What to do |
|---|---|---|---|
| `1400` | 500 | Database connection error |  |
| `1401` | 500 | Database query failed |  |
| `1402` | 404 | Record not found |  |
| `1403` | 409 | Duplicate entry - Already exists |  |

## 15xx · Messages & OTP

| Code | HTTP | Meaning | What to do |
|---|---|---|---|
| `1500` | 400 | Invalid SMS content |  |
| `1501` | 400 | SMS message too long |  |
| `1502` | 400 | SMS sending failed |  |
| `1503` | 402 | Insufficient balance to send message | Top up your balance in the dashboard. |
| `1504` | 503 | SMS gateway unavailable |  |
| `1505` | 503 | SMS delivery failed |  |
| `1506` | 400 | Invalid OTP request |  |
| `1507` | 410 | expired | Code expired (WhatsApp: 3 min shown to user; verify accepts up to 30 min) or locked after 5 wrong tries. Ask for a new code. |
| `1508` | 400 | OTP already used |  |
| `1509` | 400 | Missing (Code or ID) parameter |  |
| `1510` | 400 | Invalid ID in the request |  |
| `1511` | 400 | Invalid Phone number in the request | Verify with the same phone number the code was sent to. |
| `1512` | 400 | failed | Wrong code. |
| `1513` | 400 | Invalid Format - Message or Param is missing |  |

## 16xx · API

| Code | HTTP | Meaning | What to do |
|---|---|---|---|
| `1600` | 404 | API endpoint not found |  |
| `1601` | 405 | Unsupported API version |  |
| `1602` | 415 | Unsupported media type |  |
| `1603` | 502 | Bad gateway - Third-party service issue |  |

## 17xx · Payment

| Code | HTTP | Meaning | What to do |
|---|---|---|---|
| `1700` | 402 | Payment required |  |
| `1701` | 402 | Invalid payment method |  |
| `1702` | 402 | Payment failed |  |
| `1703` | 402 | Subscription expired |  |
| `1704` | 402 | Transaction declined |  |

## 18xx · Server

| Code | HTTP | Meaning | What to do |
|---|---|---|---|
| `1800` | 500 | Unexpected server error |  |
| `1801` | 500 | Service temporarily unavailable |  |
| `1802` | 500 | Configuration error |  |
| `1803` | 503 | Server under maintenance |  |
| `1804` | 503 | Unknown Error, Please contact admin |  |
| `1805` | 503 | Unknown Route please contact admin |  |

## 19xx · Security & abuse protection

| Code | HTTP | Meaning | What to do |
|---|---|---|---|
| `1900` | 403 | Suspicious activity detected |  |
| `1901` | 403 | Account flagged for fraud | Account flagged by the fraud firewall. Contact technical support. |
| `1902` | 403 | API abuse detected | API abuse detected. Contact technical support. |
| `1903` | 403 | IP address blacklisted |  |
| `1904` | 403 | Access denied due to country restrictions |  |
| `1905` | 403 | Daily Limit Exceeded please contact admin to whitelist required numbers | Daily cap per number. Ask support to whitelist test numbers. |
| `1906` | 403 | Hourly Limit Exceeded please contact admin to whitelist required numbers | Hourly cap per number. Ask support to whitelist test numbers. |
| `1907` | 403 | Only Two OTP request allowed in 30 seconds | Show a 30-second resend countdown. |
| `1908` | 403 | Only 3 OTP requests allowed in 30 seconds |  |
