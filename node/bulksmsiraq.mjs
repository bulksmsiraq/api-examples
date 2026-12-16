// Bulk SMS Iraq v5 API client for Node.js 18+ (built-in fetch, no dependencies).
// Docs: https://bulksmsiraq.com/docs/ · Keep the API key on your server, never in browser or app code.
const BASE = process.env.BSI_BASE_URL || 'https://api.bulksmsiraq.com/api/v5';

async function post(path, body) {
  const res = await fetch(BASE + path, {
    method: 'POST',
    headers: { Authorization: `Bearer ${process.env.BSI_API_KEY}`, 'Content-Type': 'application/json', Accept: 'application/json' },
    body: JSON.stringify(body),
    signal: AbortSignal.timeout(20000),
  });
  return res.json(); // { status: "success", ... } or { status: "failed", error: { code, message } }
}

const sender = () => process.env.BSI_SENDER_ID;

/** WhatsApp first, SMS fallback. lang: en | ar | ku | fa */
export const sendOtp = (phone, lang = 'en', channel = 'whatsapp', fallback = 'sms') =>
  post('/otp/send', { recipient: phone, sender_id: sender(), channel, fallback: channel === 'whatsapp' ? fallback : 'none', message: 'auto', lang });

/** phone must be the number the code was sent to */
export const verifyOtp = (phone, id, code) => post('/otp/verify', { recipient: phone, id, code });

export const sendSms = (phone, text) => post('/sms/send', { recipient: phone, sender_id: sender(), message: text });

/** Approved template: sendTemplate('9647...', 'order_shipped', ['Ahmed', '578687237'], 'ar') */
export const sendTemplate = (phone, template, params = [], lang = 'en') =>
  post('/whatsapp/send', {
    recipient: phone, sender_id: sender(), template, lang,
    ...Object.fromEntries(params.map((p, i) => [`param${i + 1}`, String(p)])), // param1, param2, ... in the template's order
  });
