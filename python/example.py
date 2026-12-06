# python example.py send 9647701234567
# python example.py verify 9647701234567 <id> <code>
import sys
from bulksmsiraq import send_otp, verify_otp, send_sms

cmd, phone, *rest = sys.argv[1:] + [""] * 3
if cmd == "send":
    res = send_otp(phone, "en")
elif cmd == "verify":
    res = verify_otp(phone, rest[0], rest[1])
elif cmd == "sms":
    res = send_sms(phone, "Your order 578687237 is on its way.")
else:
    sys.exit("usage: python example.py send|verify|sms <phone> [id] [code]")
if res.get("status") == "success":
    print("OK", f"id={res['id']}" if res.get("id") else "")
else:
    print("FAILED", res.get("error", {}).get("code"), res.get("error", {}).get("message"))
