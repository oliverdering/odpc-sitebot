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
    return dict(schemaVersion=1,provider="DeepSeek",agent="lee",metricType="balance",product="DeepSeek API",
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

def publish_balance(row):
    if row.get("agent")!="lee" or row.get("provider")!="DeepSeek" or row.get("metricType")!="balance":
        raise ValueError("Invalid balance observation")
    key=os.environ.get("ODPC_OC_KEY_LEE","")
    if len(key)<32:
        raise ValueError("Agent key unavailable")
    fields=("schemaVersion","agent","provider","metricType","product","source","available","balances","observedAt")
    payload=json.dumps({k:row[k] for k in fields},allow_nan=False).encode()
    if len(payload)>4096:
        raise ValueError("Observation too large")
    req=urllib.request.Request("https://odpc.de/wp-json/one-control/v1/metrics/lee",data=payload,
        headers={"X-ODPC-Key":key,"Content-Type":"application/json"},method="POST")
    try:
        with urllib.request.build_opener(NoRedirect()).open(req,timeout=15) as res:
            result=json.loads(res.read(4096))
    except (OSError,ValueError):
        raise ValueError("Gateway rejected or unavailable") from None
    if not isinstance(result,dict) or result.get("accepted") is not True or result.get("publicationApproved") is not False:
        raise ValueError("Private acceptance not confirmed")
    return result

if __name__=="__main__":
    import argparse
    parser=argparse.ArgumentParser()
    parser.add_argument("--publish",action="store_true")
    args=parser.parse_args()
    try:
        row=fetch()
        if args.publish:
            publish_balance(row)
        print("Balance fetched"+(" and privately accepted" if args.publish else "; not transmitted"))
    except (ValueError,KeyError,TypeError):
        raise SystemExit("Balance collection failed")
