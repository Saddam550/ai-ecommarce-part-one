# AURA Store: AI Voice Assistant "Aura"

Made by Saddam.dev

## Files
```
index.html        Store page with the "Call Me" AI voice assistant added at the end. The original store code is unchanged.
api/chat.php      Backend that talks to the AI. The API key stays on the server.
api/config.php    Settings: API key, model, rate limit
api/.htaccess     Blocks direct access to config.php (Apache)
```

## Setup (about 5 minutes)
1. Upload the whole folder to any PHP hosting (PHP 7.4+ with cURL). cPanel and WordPress hosting both work.
2. Create an API key at https://console.anthropic.com.
3. Open `api/config.php` and paste the key into `api_key`. For better security, set it as the server environment variable `ANTHROPIC_API_KEY` instead.
4. Open the site over **HTTPS** in Chrome or Edge, then click **Call Me**.

If the API is missing or not reachable, the assistant switches to **Basic mode** on its own. It can still open products, add to the bag and run checkout by voice, using built-in rules.

## Which browser to use
- Voice input needs Chrome or Edge, and the page must be on HTTPS or localhost.
- For the best sweet female voice, use **Microsoft Edge**. Its natural voices include Aria and Jenny for English and **Nabanita** for Bangla. Chrome falls back to the Google female voices.
- Languages: বাংলা, English, हिन्दी, اردو, العربية, Español. The assistant answers in the language the customer uses.

## What is remembered and where
- Chat history, the customer's name, preferences, recently viewed products, past orders and saved delivery details are stored in the customer's own browser (localStorage).
- The customer can delete all of it with **Forget me**.
- Card numbers are never taken by voice and never saved.

## Hosting the API somewhere else
Before the add-on script, add:
```html
<script>window.AURA_AI_ENDPOINT = "https://your-domain.com/api/chat.php";</script>
```
Then add your store domain to `allowed_origins` in `config.php`.
