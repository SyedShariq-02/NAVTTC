# LinkedIn Ads Connector — Setup Guide

## How it works
1. You enter your LinkedIn Developer App credentials (Client ID + Secret)
2. App generates an OAuth2 login URL → you click it → LinkedIn asks permission
3. LinkedIn redirects back with a code → app exchanges it for an access token
4. App fetches your real LinkedIn profile + all Ads accounts + campaigns + analytics

---

## Step 1 — Create a LinkedIn Developer App

1. Go to: https://www.linkedin.com/developers/apps
2. Click **Create App**
3. Fill in: App name (anything), Company page, Logo
4. Under **Products** → Request access to **Marketing Developer Platform**
   - This gives you `r_ads` and `r_ads_reporting` scopes
5. Go to **Auth** tab:
   - Copy **Client ID** and **Client Secret**
   - Under **Authorized redirect URLs** → Add: `http://localhost:8501`

---

## Step 2 — Run the App

```bash
pip install -r requirements.txt
streamlit run app.py
```

Open → http://localhost:8501

---

## Step 3 — Use the Connector

1. Paste Client ID and Client Secret in the app
2. Click **Save & Generate Login URL**
3. Click **Connect with LinkedIn**
4. Approve the permissions on LinkedIn
5. You'll be redirected back — app automatically:
   - Fetches your profile
   - Lists your Ads accounts
   - Lets you fetch campaigns + analytics for any date range

---

## What data you get

| Metric | Description |
|--------|-------------|
| Spend | Total money spent on the campaign |
| Impressions | How many times your ads were shown |
| Clicks | How many people clicked |
| CTR | Click-through rate (Clicks / Impressions × 100) |
| CPC | Cost per click |
| Conversions | Number of goal completions |
| CPA | Cost per acquisition (Spend / Conversions) |

---

## Optional: Use environment variables instead of entering each time

Create a `.env` file:
```
LINKEDIN_CLIENT_ID=your_client_id
LINKEDIN_CLIENT_SECRET=your_client_secret
LINKEDIN_REDIRECT_URI=http://localhost:8501
```

Then run:
```bash
pip install python-dotenv
```

And add to top of `app.py`:
```python
from dotenv import load_dotenv
load_dotenv()
```
