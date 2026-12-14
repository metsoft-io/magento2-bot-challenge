# Metsoft Bot Challenge for Magento 2

'I am not a robot' for Magento 2.

`Metsoft_BotChallenge` puts a CAPTCHA wall in front of the storefront routes you choose, such as checkout, login or account creation. It only shows the wall to visitors who look like bots. You write the rules that decide who looks suspicious, based on the visitor's country, network (ASN), IP address and user-agent. A visitor who passes the challenge gets a signed cookie and isn't asked again until it expires.

Supported CAPTCHA providers:

- Google reCAPTCHA v2 (checkbox)
- Google reCAPTCHA v3 (invisible, score-based)
- Cloudflare Turnstile
- hCaptcha

#### A quick note
This is obviously not the perfect solution, given that the request has still been allowed to come through to the PHP worker
in the first place. Therefore, this module is probably not for you if you are hosting a high-traffic store where that is going to have an impact.
That being said, this module still prevents the PHP worker from doing unnecessary work, such as large queries to the database to load filtered/sorted product data.
Most of the bot attacks I have seen in the wild that cause downtime or stability issues tend to hit category pages with filters applied in
the query params, making MySQL do work. The idea with this module is that by preventing expensive processes and queries from running,
you can still take significant load off your database and backend, hopefully preventing all your worker processes from being exhausted which in
turn affects real user requests.

There are several solutions out there already such as just using a CDN like Cloudflare, or implementing a similar sort of
challenge in your reverse proxy that would likely yield better results. If you do decide to use this module, please just bear
that in mind.

## Requirements

- Magento 2 (Open Source or Commerce)
- PHP 8.1 – 8.5
- [`geoip2/geoip2`](https://github.com/maxmind/GeoIP2-php) ^2.13 (installed automatically by Composer)
- A free [MaxMind GeoLite2](https://www.maxmind.com/en/geolite2/signup) account, if your rules use country or ASN
- Magento cron running, if you want the GeoIP databases to update automatically

## Installation

### Composer

```bash
composer require metsoft/bot-challenge
bin/magento module:enable Metsoft_BotChallenge
bin/magento setup:upgrade
bin/magento cache:flush
```

### Manual

Copy the module into `app/code/Metsoft/BotChallenge`, run `composer require geoip2/geoip2:^2.13` from your Magento root, then run the same `module:enable` / `setup:upgrade` / `cache:flush` commands.

## Quick start

1. Go to **Stores → Configuration → Metsoft → Bot Challenge**.
2. **General**: set **Enabled** to *Yes*. Enter your MaxMind account ID and license key, save, then click **Download Now** to fetch the GeoIP databases.
3. **Captcha Provider**: pick a provider and enter its site key and secret key.
4. **Advanced**: add at least one **Protected Route Pattern** (for example `#^/checkout#i`) and at least one **Bot Detection Rule**.
5. In a private window, visit a protected page in a way that matches your rule. You should be sent to `/botchallenge`.

> **Nothing is gated by default.** A request is only challenged if it matches a protected route pattern **and** your rules flag it. If either list is empty, the module does nothing.

## How it works

On every storefront request, an observer on `controller_action_predispatch` runs these checks in order:

| # | Check | Result if it matches |
|---|-------|---------------------|
| 1 | Module disabled for this store | Let the request through |
| 2 | Request is for the challenge page itself (`/botchallenge/*`) | Let the request through |
| 3 | Path matches an **Excluded Path Pattern** | Let the request through |
| 4 | IP is in **Excluded IP Addresses** | Let the request through |
| 5 | User-agent matches an **Excluded User-Agent Pattern** | Let the request through |
| 6 | Path does **not** match any **Protected Route Pattern** | Let the request through |
| 7 | Visitor has a valid verification cookie | Let the request through |
| 8 | **Bot Detection Rules** flag the request | Redirect to the challenge |

When a request is challenged, the visitor is redirected to `/botchallenge?return_url=<original path and query>`. The challenge page shows the active provider's widget. The token is checked server-side against the provider's `siteverify` endpoint. If it passes, the visitor gets the `botchallenge_verified` cookie and is sent back to the page they wanted. If it fails, they see an error and get the challenge again.

Each flagged request is logged at `info` level with the IP, the path and the rule that matched, for example `BotChallenge flagged 203.0.113.7 on /checkout: country in_list CN,RU`.

## Configuration reference

All settings are under **Stores → Configuration → Metsoft → Bot Challenge** (config path prefix `botchallenge/`).

### General

| Field | Scope | Default | Notes |
|-------|-------|---------|-------|
| Enabled | Store | No | Master switch. |
| Verified Cookie Lifetime (minutes) | Store | `1440` (24 h) | How long a visitor stays trusted after passing. |
| MaxMind Account ID | Global | — | Needed for country/ASN rules. |
| MaxMind License Key | Global | — | Stored encrypted. |
| GeoIP Database Update Schedule | Global | `0 3 * * *` | Cron expression for the automatic download. |
| GeoIP Database → Download Now | Global | — | Downloads the databases now, using the saved credentials. |

### Captcha Provider

| Field | Notes |
|-------|-------|
| Active Provider | `recaptcha_v2`, `recaptcha_v3`, `turnstile` or `hcaptcha`. |
| *&lt;Provider&gt;* Site Key / Secret Key | Only the active provider's fields are shown. Secret keys are stored encrypted. |
| reCAPTCHA v3 Score Threshold | `0.0`–`1.0`, default `0.5`. A score below this fails. |

Provider keys are set at the default (global) scope.

reCAPTCHA v3 has no visible widget. The challenge page gets a token and submits it on its own, so a real visitor only sees a short redirect. A low-scoring visitor is sent back to the same page, so for anything that shows a real challenge, use v2, Turnstile or hCaptcha.

### Advanced

| Field | Format | Notes |
|-------|--------|-------|
| Protected Route Patterns | One PCRE regex per line | Matched against the request path. **Required**: only matching requests can be gated. |
| Excluded Path Patterns | One PCRE regex per line | Always let through, even if a protected pattern also matches. |
| Excluded IP Addresses | One IP per line | Exact match only, no CIDR ranges. |
| Excluded User-Agent Patterns | One PCRE regex per line | For example `#Googlebot#i`. |
| Rule Match Mode | `any` / `all` | **ANY**: one matching rule flags the request. **ALL**: every rule must match. |
| Bot Detection Rules | Table of *field / operator / value* | See below. |

Patterns need full PCRE delimiters, for example `#^/checkout#i`, not just `^/checkout`. An invalid pattern is skipped and logged as a warning. It does not break the request.

## Bot detection rules

Each rule has the form **field · operator · value**.

**Fields**

| Field | Source | Example value |
|-------|--------|---------------|
| `country` | GeoLite2-City, ISO 3166-1 alpha-2 | `US` |
| `asn` | GeoLite2-ASN, numeric | `16509` |
| `asn_organization` | GeoLite2-ASN | `AMAZON-02` |
| `user_agent` | `User-Agent` header | `python-requests/2.31` |
| `ip` | Client IP (Magento `RemoteAddress`) | `203.0.113.7` |

**Operators**

| Operator | Behaviour |
|----------|-----------|
| `equals` | Case-insensitive exact match. |
| `contains` | Case-insensitive substring match. |
| `regex` | PCRE match. The value needs delimiters, for example `#curl|wget#i`. |
| `in_list` | Comma-separated list, exact and **case-sensitive**, for example `CN,RU,KP`. |

If a GeoIP lookup has no result, because the database is missing or the IP is unknown or private, the field is empty and **no operator matches it**.

**Examples**

| Goal | Field | Operator | Value |
|------|-------|----------|-------|
| Challenge traffic from cloud/datacenter networks | `asn_organization` | `regex` | `#amazon\|google\|microsoft\|digitalocean\|ovh\|hetzner#i` |
| Challenge selected countries | `country` | `in_list` | `CN,RU,KP` |
| Challenge scripted HTTP clients | `user_agent` | `regex` | `#curl\|wget\|python-requests\|go-http-client#i` |
| Challenge an empty user-agent | `user_agent` | `regex` | `#^$#` |
## GeoIP databases

The module uses MaxMind's **GeoLite2-City** and **GeoLite2-ASN** databases, stored in:

```
var/botchallenge/geoip/GeoLite2-City.mmdb
var/botchallenge/geoip/GeoLite2-ASN.mmdb
```

- **Automatic updates:** the `metsoft_botchallenge_update_geoip_database` cron job (group `default`) runs on the configured schedule. Magento cron (`bin/magento cron:run`) must be set up on the server.
- **Manual update:** click **Download Now** in the admin.
- New files are downloaded to a temporary folder and moved into place, so a lookup never reads a half-written database.
- If a database is missing, the module still runs and GeoIP-based rules just never match. Download failures are written to the Magento log.

You can also put your own `.mmdb` files (for example the paid GeoIP2 editions, renamed to the file names above) in that folder.

## Things to know

- **Full-page cache.** The gate runs before the controller, so a page served from full-page cache (built-in FPC or Varnish) is never checked. Only protect routes that aren't cached, such as checkout, customer account, login/registration and POST endpoints. Most of these are uncacheable in Magento already.
- **Client IP behind a proxy or CDN.** IP rules, IP exclusions and GeoIP lookups use Magento's `RemoteAddress`. Behind Cloudflare, a load balancer or Varnish, configure Magento's trusted proxy headers (`x-forwarded-for` and similar in `app/etc/env.php`). Otherwise every visitor will appear to have your proxy's IP.
- **Search engines.** If a protected route can be crawled, add the crawler's user-agent to the exclusions. Keep in mind that user-agents are easy to fake.
- **Verification cookie.** `botchallenge_verified` is HttpOnly, `SameSite=Lax` and path `/`. Its value is the expiry time, encrypted with Magento's crypt key, so it can't be forged or extended without that key. Changing the crypt key invalidates every existing cookie.
- **Open-redirect protection.** `return_url` can only be a relative path on your store. An absolute URL or a protocol-relative URL (`//evil.example`) sends the visitor to `/` instead.
- **The challenge page** is sent with `Cache-Control: no-store` and `X-Robots-Tag: noindex, nofollow`. The verify endpoint only accepts POST and checks Magento's form key.

## Extending

All extension points are configured through DI in `etc/di.xml`. You add to them from your own module's `di.xml`.

### Add a CAPTCHA provider

1. Extend `Metsoft\BotChallenge\Model\Provider\AbstractProvider` and implement `getRenderConfig()`. It returns a `RenderConfig` that tells the template which script to load, which CSS class the widget uses, which form field holds the token, and any inline JS to add.
2. If the provider uses the standard `secret` / `response` / `remoteip` siteverify POST, make a virtual type of `Model\Verification\SiteVerifyVerifier` with your `endpoint`. Otherwise implement `Api\Verification\VerifierInterface`.
3. Add a virtual type for the provider that supplies `verifier`, `code` and `label`, then add it to the `providers` array of `Model\Provider\Pool`.
4. Add `<code>_site_key` and `<code>_secret_key` fields under `botchallenge/providers` in your `system.xml`.

### Add a rule field or operator

- **Field:** implement `Api\Rule\ConditionFieldInterface::getValue(RequestContextInterface $context)` and add it to the `fields` array of `Model\Rule\FieldPool`.
- **Operator:** implement `Api\Rule\OperatorInterface::evaluate($fieldValue, string $ruleValue): bool` and add it to the `operators` array of `Model\Rule\OperatorPool`.

The admin rule dropdowns come from `Model\Config\Source\RuleField` and `Model\Config\Source\RuleOperator`, which are static lists. To make a new field or operator selectable, add a plugin on `toOptionArray()` that appends it. Rules that reference an unknown field or operator are skipped and logged.

## Development

Unit tests use PHPUnit and run on their own, without a Magento install:

```bash
composer install
vendor/bin/phpunit
```

Tests are in `Test/Unit/`.

## License

MIT. See `composer.json`.
