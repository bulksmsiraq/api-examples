// node example.mjs send 9647701234567
// node example.mjs verify 9647701234567 <id> <code>
import { sendOtp, verifyOtp, sendSms } from './bulksmsiraq.mjs';

const [cmd, phone, id, code] = process.argv.slice(2);
const res = cmd === 'send' ? await sendOtp(phone, 'en')
  : cmd === 'verify' ? await verifyOtp(phone, id, code)
  : cmd === 'sms' ? await sendSms(phone, 'Your order 578687237 is on its way.')
  : null;
if (!res) { console.log('usage: node example.mjs send|verify|sms <phone> [id] [code]'); process.exit(1); }
console.log(res.status === 'success' ? `OK${res.id ? ' id=' + res.id : ''}` : `FAILED ${res.error?.code}: ${res.error?.message}`);
