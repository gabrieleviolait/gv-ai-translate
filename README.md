# Gabriele Viola AI Language Switcher

WordPress plugin for configurable AI-assisted frontend translation. Canonical repository: https://github.com/gabrieleviolait/gv-ai-translate.

## Installation

Download the installable ZIP from [Releases](https://github.com/gabrieleviolait/gv-ai-translate/releases). In WordPress, go to Plugins → Add New → Upload Plugin, activate it, and configure Settings → Gabriele Viola AI Language Switcher. Use `[gvaials_language_switcher]` or the floating selector. Legacy shortcodes `[traduttore_translate]` and `[gv_translate]` are supported.

## Upgrade from 1.0.10 / 1.0.11

Back up the database, deactivate the previous copy, and replace its files in the existing plugin directory if possible. Do not uninstall the previous copy before migration. Never activate two copies. Existing options are read in this order: gvaials_options, traduttore_options, gvait_options. Visit the admin dashboard and clear caches. Legacy options are retained for rollback. Uninstalling this version removes its own settings/cache; old option keys are retained.

## Privacy and limitations

Auto-translation is off by default. When enabled, eligible page text is sent to configured external providers (Groq, OpenAI, Anthropic, Gemini or explicitly enabled unofficial Google Translate fallback). API keys are supplied by administrators. Translation can incur costs and is not guaranteed accurate; exclude sensitive content, use provider quotas and do not enable on private/account pages without appropriate safeguards. Client-side translation does not create independently indexable translated pages or guarantee multilingual SEO. See [readme.txt](readme.txt) for service terms and configuration.

GPL-2.0-or-later. [Gabriele Viola](https://www.gabrieleviola.it/).
