"""Bulk SMS Iraq v5 API client (Python 3.8+, requests). Docs: https://bulksmsiraq.com/docs/
Keep the API key on your server (environment variable), never in a mobile or browser app."""
import os
import requests

BASE = os.environ.get("BSI_BASE_URL", "https://api.bulksmsiraq.com/api/v5")


def _post(path, body):
    try:
        r = requests.post(BASE + path, json=body, timeout=20, headers={
            "Authorization": f"Bearer {os.environ['BSI_API_KEY']}", "Accept": "application/json"})
        return r.json()
    except (requests.RequestException, ValueError) as e:
        return {"status": "failed", "error": {"code": None, "message": f"Network/response error: {e}"}}


def send_otp(phone, lang="en", channel="whatsapp", fallback="sms"):
    """WhatsApp first, SMS fallback. lang: en | ar | ku | fa"""
    return _post("/otp/send", {"recipient": phone, "sender_id": os.environ["BSI_SENDER_ID"], "channel": channel,
                               "fallback": fallback if channel == "whatsapp" else "none", "message": "auto", "lang": lang})


def verify_otp(phone, otp_id, code):
    """phone must be the number the code was sent to"""
    return _post("/otp/verify", {"recipient": phone, "id": otp_id, "code": code})


def send_sms(phone, text):
    return _post("/sms/send", {"recipient": phone, "sender_id": os.environ["BSI_SENDER_ID"], "message": text})


def send_template(phone, template, params=(), lang="en"):
    """Approved WhatsApp template, e.g. send_template('9647...', 'order_shipped', ['Ahmed', '578687237'], 'ar')"""
    body = {"recipient": phone, "sender_id": os.environ["BSI_SENDER_ID"], "template": template, "lang": lang}
    body.update({f"param{i}": str(p) for i, p in enumerate(params, start=1)})  # param1, param2, ... in the template's order
    return _post("/whatsapp/send", body)
