<?php
/**
 * AURA AI Voice Assistant — server settings.
 *
 * 1. Get an API key from https://console.anthropic.com  (Settings → API Keys)
 * 2. Put it below, OR (better) set the server environment variable ANTHROPIC_API_KEY.
 * 3. Never put this key in the HTML/JavaScript. It must stay on the server.
 */
return [
    'api_key' => 'PASTE_YOUR_ANTHROPIC_API_KEY_HERE',

    // Fast + low cost model for live voice chat. You can switch to 'claude-sonnet-5-5' for even smarter answers.
    'model' => 'claude-haiku-5-5',

    // Longest spoken answer (tokens). Keep small: voice replies should be short.
    'max_tokens' => 700,

    // Simple abuse protection per visitor.
    'max_requests_per_minute' => 20,

    // Only needed if the store page and this API are on DIFFERENT domains.
    // Example: ['https://shop.example.com']
    'allowed_origins' => [],

    'store_name' => 'AURA',
    'creator'    => 'Saddam Hossen (Saddam.dev)',
];
