"""Read DeepSeek API balance; never infer subscription quota or publish credentials."""
import os
import json
import urllib.request
from decimal import Decimal, InvalidOperation
from datetime import datetime, timezone
from publish_metric import NoRedirect

def normalize(data):
    if not isinstance(data,dict) or type(data.get("is_available")) is not bool:
        raise ValueError("Invalid balance response")
    entries=data.get("balance_infos")
    if not isinstance(entries,list) or not entries or len(entries)>10:
        raise ValueError("Invalid currency entries")
    rows=[]
    seen=set()
    for entry in entries:
        currency=entry.get("currency")
        if currency not in ("USD","CNY") or currency in seen:
            raise ValueError("Unsupported or duplicate currency")
        seen.add(currency)
        amounts={}
        for field in ("total_balance","granted_balance","topped_up_balance"):
            value=Decimal(str(entry[field]))
            if not value.is_finite() or value<0 or value>Decimal("1000000000"):
                raise ValueError("Invalid balance")
            amounts[field]=format(value,"f")
        rows.append(dict(currency=currency,**amounts))
    return dict(provider="DeepSeek",agent="lee",metricType="balance",product="DeepSeek API",
                source="DeepSeek API",available=data["is_available"],balances=rows,
                observedAt=datetime.now(timezone.utc).strftime("%Y-%m-%dT%H:%M:%SZ"),
                publicationApproved=False)

def fetch():
    key=os.environ.get("DEEPSEEK_API_KEY","")
    if not key:
        raise ValueError("Authorized API key missing")
    req=urllib.request.Request("https://api.deepseek.com/user/balance",
        headers={"Authorization":"Bearer "+key,"Accept":"application/json"})
    try:
        with urllib.request.build_opener(NoRedirect()).open(req,timeout=10) as res:
            raw=res.read(65537)
        if len(raw)>65536:
            raise ValueError("Response too large")
        return normalize(json.loads(raw))
    except (OSError,ValueError,KeyError,TypeError,AttributeError,InvalidOperation):
        raise ValueError("Balance unavailable or invalid response") from None
