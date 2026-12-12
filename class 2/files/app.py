import streamlit as st
import requests
import urllib.parse
from datetime import datetime, timedelta
import pandas as pd

st.set_page_config(page_title="LinkedIn Ads Connector", page_icon="🔗", layout="wide")

for k, v in {"token": None, "cid": "", "csec": "", "accounts": [], "campaigns": [], "analytics": {}}.items():
    if k not in st.session_state: st.session_state[k] = v

REDIRECT = "http://localhost:8501"
SCOPES   = "r_ads r_ads_reporting r_basicprofile"

def li(url, token, params=None):
    h = {"Authorization": f"Bearer {token}", "LinkedIn-Version": "202401"}
    return requests.get(url, headers=h, params=params, timeout=15).json()

# ── STEP 1: Credentials ───────────────────────────────────────────────────────
if not st.session_state.cid:
    st.title("🔗 LinkedIn Ads Connector")
    st.session_state.cid  = st.text_input("Client ID")
    st.session_state.csec = st.text_input("Client Secret", type="password")
    if st.button("Next →") and st.session_state.cid and st.session_state.csec:
        st.rerun()
    st.stop()

# ── STEP 2: OAuth Login ───────────────────────────────────────────────────────
if not st.session_state.token:
    code = st.query_params.get("code")
    if code:
        r = requests.post("https://www.linkedin.com/oauth/v2/accessToken", data={
            "grant_type": "authorization_code", "code": code,
            "redirect_uri": REDIRECT, "client_id": st.session_state.cid,
            "client_secret": st.session_state.csec,
        }).json()
        if "access_token" in r:
            st.session_state.token = r["access_token"]
            st.query_params.clear()
            st.rerun()
        else:
            st.error(r.get("error_description", "Auth failed")); st.stop()

    url = "https://www.linkedin.com/oauth/v2/authorization?" + urllib.parse.urlencode({
        "response_type": "code", "client_id": st.session_state.cid,
        "redirect_uri": REDIRECT, "scope": SCOPES, "state": "li_ads",
    })
    st.title("🔗 LinkedIn Ads Connector")
    st.markdown(f'<a href="{url}" target="_self"><button style="background:#0077b5;color:white;padding:12px 28px;border:none;border-radius:8px;font-size:1rem;font-weight:600;cursor:pointer;">🔗 Connect with LinkedIn</button></a>', unsafe_allow_html=True)
    st.stop()

# ── STEP 3: Dashboard ─────────────────────────────────────────────────────────
token = st.session_state.token

with st.sidebar:
    st.markdown("### 🔗 LinkedIn Ads")
    if not st.session_state.accounts:
        data = li("https://api.linkedin.com/rest/adAccounts?q=search&search.type.values[0]=BUSINESS", token)
        st.session_state.accounts = data.get("elements", [])
    accounts = st.session_state.accounts
    if not accounts:
        st.warning("No Ads accounts found."); st.stop()
    names   = {str(a.get("id", i)): a.get("name", f"Account {i}") for i, a in enumerate(accounts)}
    acct    = st.selectbox("Ads Account", list(names.values()))
    acct_id = [k for k, v in names.items() if v == acct][0]
    days    = st.slider("Days", 7, 90, 30)
    fetch   = st.button("🔄 Fetch Campaigns")
    if st.button("Disconnect"):
        for k in list(st.session_state.keys()): del st.session_state[k]
        st.rerun()

if fetch:
    urn   = urllib.parse.quote(f"urn:li:sponsoredAccount:{acct_id}", safe="")
    camps = li(f"https://api.linkedin.com/rest/adCampaigns?q=search&search.account.values[0]={urn}", token).get("elements", [])
    st.session_state.campaigns = camps
    end, start = datetime.utcnow(), datetime.utcnow() - timedelta(days=days)
    analytics  = {}
    for c in camps[:10]:
        cid = str(c.get("id", ""))
        r   = li("https://api.linkedin.com/rest/adAnalytics", token, {
            "q": "analytics", "pivot": "CAMPAIGN", "timeGranularity": "ALL",
            "dateRange.start.day": start.day, "dateRange.start.month": start.month, "dateRange.start.year": start.year,
            "dateRange.end.day":   end.day,   "dateRange.end.month":   end.month,   "dateRange.end.year":   end.year,
            "campaigns[0]": f"urn:li:sponsoredCampaign:{cid}",
            "fields": "impressions,clicks,costInLocalCurrency,conversions",
        })
        if r.get("elements"): analytics[cid] = r["elements"][0]
    st.session_state.analytics = analytics

camps = st.session_state.campaigns
if not camps:
    st.info("👈 Select an account and click **Fetch Campaigns**"); st.stop()

rows = []
for c in camps:
    s  = st.session_state.analytics.get(str(c.get("id", "")), {})
    sp, im, cl, cv = float(s.get("costInLocalCurrency", 0)), int(s.get("impressions", 0)), int(s.get("clicks", 0)), int(s.get("conversions", 0))
    rows.append({"Campaign": c.get("name", "?"), "Status": c.get("status", "?"), "Spend($)": sp,
                 "Impressions": im, "Clicks": cl, "CTR(%)": round(cl/im*100, 2) if im else 0,
                 "Conversions": cv, "CPA($)": round(sp/cv, 2) if cv else 0})

df = pd.DataFrame(rows)
st.title(f"📊 {acct}")
c1, c2, c3, c4 = st.columns(4)
c1.metric("Total Spend",  f"${df['Spend($)'].sum():,.2f}")
c2.metric("Impressions",  f"{df['Impressions'].sum():,}")
c3.metric("Avg CTR",      f"{df['CTR(%)'].mean():.2f}%")
c4.metric("Conversions",  f"{df['Conversions'].sum():,}")
st.dataframe(df, use_container_width=True, hide_index=True)