# Changelog

## [0.7.12](https://github.com/benjaminmue/pathary/compare/v0.7.11...v0.7.12) (2027-01-01)


### Bug Fixes

* **deps:** phpmailer 7.5.3 for GHSA-p23h-7qxh-jj2j ([a37462b](https://github.com/benjaminmue/pathary/commit/a37462bbd661007edcbfa85e90fe5a5392ac0d79))
* **deps:** phpmailer 7.5.3 for GHSA-p23h-7qxh-jj2j ([665d362](https://github.com/benjaminmue/pathary/commit/665d362c33a6051b29faefc82e499beec14df578))
* send logged-in users from /login to the home page instead of a 404 ([06fd6e5](https://github.com/benjaminmue/pathary/commit/06fd6e541e65d6f24f073ae6432c94b6a6ca1288))
* send logged-in users from /login to the home page instead of a 404 ([d661866](https://github.com/benjaminmue/pathary/commit/d6618667a1baad01615b947be98abb7c9731742b))

## [0.7.11](https://github.com/benjaminmue/pathary/compare/v0.7.10...v0.7.11) (2026-12-18)


### Bug Fixes

* **deps:** cakephp/database 5.4.5, guzzle 8.8.1 for new advisories ([409b14a](https://github.com/benjaminmue/pathary/commit/409b14a255c8e19c32e7b82d187efc922b486a4d))
* **docker:** PHP 8.4.29 for CVE-2026-150630, -151113, -150691 ([8a14791](https://github.com/benjaminmue/pathary/commit/8a14791b76742512720c7cd5d926007136f9faff))
* PHP 8.4.29 and composer patch updates for current advisories ([12ba7a3](https://github.com/benjaminmue/pathary/commit/12ba7a3737980cbc097b9fb13b69ded3a7c40b61))

## [0.7.10](https://github.com/benjaminmue/pathary/compare/v0.7.9...v0.7.10) (2026-12-13)


### Bug Fixes

* **deps:** update guzzle, phpmailer and otphp for 11 advisories ([2f39014](https://github.com/benjaminmue/pathary/commit/2f3901418f8366e6ab7bb165dc3001e862c5d5f1))
* **deps:** update guzzle, phpmailer and otphp for 11 advisories ([90510fa](https://github.com/benjaminmue/pathary/commit/90510faec271c4cda53b2a0cbb3580f9645797ef))

## [0.7.9](https://github.com/benjaminmue/pathary/compare/v0.7.8...v0.7.9) (2026-11-28)


### Bug Fixes

* harden bundled compose, CI supply chain and cookie API writes ([#103](https://github.com/benjaminmue/pathary/issues/103)) ([0b958ad](https://github.com/benjaminmue/pathary/commit/0b958ad5d9ad639b2e6a1558e694810d19d81088))
* **security:** make app-side HSTS opt-in via ENABLE_HSTS ([#102](https://github.com/benjaminmue/pathary/issues/102)) ([6b3ba83](https://github.com/benjaminmue/pathary/commit/6b3ba83a1c845163a990194e3420e95c195f1596))

## [0.7.8](https://github.com/benjaminmue/pathary/compare/v0.7.7...v0.7.8) (2026-11-28)


### Bug Fixes

* **docker:** drop build packages and upgrade Debian packages in the image ([19d5328](https://github.com/benjaminmue/pathary/commit/19d5328b07c216654543b8b991a9ad668f9583ac))
* **docker:** harden the image (build packages, Debian upgrades, Trivy, weekly rebuild) ([bb1b28c](https://github.com/benjaminmue/pathary/commit/bb1b28cbb2f32806b3d35c8725641ad84eb439f6))

## [0.7.7](https://github.com/benjaminmue/pathary/compare/v0.7.6...v0.7.7) (2026-11-26)


### Bug Fixes

* **deps:** twig 3.31.1, otphp 11.5.1, league/csv 9.30.0 ([#98](https://github.com/benjaminmue/pathary/issues/98)) ([86bde69](https://github.com/benjaminmue/pathary/commit/86bde69fa2f6dffb0b1b8bf0d66cd6992fe9d20c))

## [0.7.6](https://github.com/benjaminmue/pathary/compare/v0.7.5...v0.7.6) (2026-11-26)


### Bug Fixes

* **deps:** DBAL 4, Guzzle 8, PHPMailer 7, oauth2-google 5, PHP_CodeSniffer 4 (supersedes [#93](https://github.com/benjaminmue/pathary/issues/93)) ([#95](https://github.com/benjaminmue/pathary/issues/95)) ([cbbc72d](https://github.com/benjaminmue/pathary/commit/cbbc72d7f7e8a0a8bbdf9bad41b07518c7f406e2))
* **docker:** PHP 8.4.28 for CVE-2026-129182, -129289, -129496 ([#96](https://github.com/benjaminmue/pathary/issues/96)) ([f17e933](https://github.com/benjaminmue/pathary/commit/f17e933cc1ba1282554effc024349ad617535dea))

## [0.7.5](https://github.com/benjaminmue/pathary/compare/v0.7.4...v0.7.5) (2026-11-08)


### Features

* **auth:** throttle login attempts per account in addition to per IP ([94cd451](https://github.com/benjaminmue/pathary/commit/94cd45174a48b95735afb3fee22695cce776987a))
* **console:** add selftest command and load new commands lazily ([b13f3dc](https://github.com/benjaminmue/pathary/commit/b13f3dc6cf2894ec51d25c2d56a6b1b104d19ada))
* **health:** add unauthenticated /healthz endpoint ([100e293](https://github.com/benjaminmue/pathary/commit/100e293e28d2644bb3dc9c4b2c40492960174e5e))
* **security:** prune security bookkeeping and stop storing plaintext login IPs ([a0348ae](https://github.com/benjaminmue/pathary/commit/a0348ae53e2afba8dce14eca069374eec75c92a5))
* **ui:** navigation state, home CTA and empty library state ([3e3f1cf](https://github.com/benjaminmue/pathary/commit/3e3f1cfbb03376ee3f4a224972e5fe918c2e636b))
* **ui:** self-host Bootstrap Icons and share one layout head ([bfeb96e](https://github.com/benjaminmue/pathary/commit/bfeb96efefd6283b43f80e2fbdc2fc974ab7f064))


### Bug Fixes

* **2fa:** keep TOTP codes as strings so codes with a leading zero verify ([191bf50](https://github.com/benjaminmue/pathary/commit/191bf50f1c47324a999907d757959c43429249a6))
* **a11y:** accessible rating input, poster dialog and form labels ([4a03feb](https://github.com/benjaminmue/pathary/commit/4a03feb683f05f8406a23ba003ad86ef412c272c))
* **a11y:** single token layer with AA contrast and one gold focus ring ([e789f40](https://github.com/benjaminmue/pathary/commit/e789f400a6af1636718439cc3b9376638d57ccee))
* **auth:** revoke other sessions on the legacy settings password change ([b7431d9](https://github.com/benjaminmue/pathary/commit/b7431d9067d3bfa0440e3b6d51055d7ea25133c3))
* **auth:** store session tokens hashed only and revoke sessions on password change ([2aa8c42](https://github.com/benjaminmue/pathary/commit/2aa8c4245e701a2c500212d59a01a1ba911f48ed))
* **auth:** treat sessions of users without 2FA as anonymous on the API ([487e72d](https://github.com/benjaminmue/pathary/commit/487e72d090da02def78154e77cc750114f1d20f2))
* **csrf:** protect admin settings API, state-changing GETs and the setup wizard ([4ded64c](https://github.com/benjaminmue/pathary/commit/4ded64c20f80bc6e9be7ae42d561998510c674ea))
* **db:** refuse to roll back the initial schema migration ([79ffba2](https://github.com/benjaminmue/pathary/commit/79ffba22e4aa81bb88843f8454b9dec9382f47af))
* **deps:** close 18 security advisories across 6 packages ([9160e37](https://github.com/benjaminmue/pathary/commit/9160e3741d599a133a3b82c12a90d5b34eb53f03))
* **deps:** update symfony/config and symfony/filesystem ([4415ce2](https://github.com/benjaminmue/pathary/commit/4415ce21b405085ee220bb89bfa872289e6c19ff))
* **docker:** pin PHP 8.4.27 for CVE-2026-109618/-109619 ([b897254](https://github.com/benjaminmue/pathary/commit/b8972543e46015a2caf032cb01a20d50a8a591b7))
* **docker:** pin PHP 8.4.27 for CVE-2026-109618/-109619 ([10f690e](https://github.com/benjaminmue/pathary/commit/10f690e6c8fcfc85cd245412ade293a6ea63c2ac))
* **language:** reject protocol-relative redirect targets after a language switch ([2bc6108](https://github.com/benjaminmue/pathary/commit/2bc6108072d3c3cbc4dab323164cc2f415f873d1))
* **login:** let users without 2FA log in to enroll, make the login a real form ([9bbb4d8](https://github.com/benjaminmue/pathary/commit/9bbb4d8910c5b96e6c9666f7df69c795cfdd6714))
* **profile:** clamp the security events limit to 1..100 ([89fd2aa](https://github.com/benjaminmue/pathary/commit/89fd2aa1e3cce20ed56959bf2b5e3fbc57655fb1))
* **rate-limit:** declare the rate limit bucket per route instead of by path substring ([23af18c](https://github.com/benjaminmue/pathary/commit/23af18c24ca87b5496ae62258a748be9c42d30cc))
* resolve findings of PHPStan 2.3 ([6d6de38](https://github.com/benjaminmue/pathary/commit/6d6de3858689e80250277b35f3bfadeede5009c0))
* review findings (auth, ops, frontend) and functional self-tests ([36c88da](https://github.com/benjaminmue/pathary/commit/36c88da62b482abba0b5fd0d1f97cffa5ff32d1d))
* run composer audit against the lock file ([1fea550](https://github.com/benjaminmue/pathary/commit/1fea550dd143b799719b98e490e3955ebe378bcf))
* **security:** authenticate stored secrets and never replace an existing key ([b22745d](https://github.com/benjaminmue/pathary/commit/b22745de8f088445b16272db34b58d9a76d80a55))
* **security:** derive client IP and https only from trusted server variables ([121c9ee](https://github.com/benjaminmue/pathary/commit/121c9eea702df08c4619fb5e1cedc9ffc91c9720))
* **security:** render untrusted text without innerHTML ([b42655f](https://github.com/benjaminmue/pathary/commit/b42655f782aed9f2e1175f803dd824a9900790b9))
* **settings:** stop rendering the stored SMTP password into the page ([b510a6e](https://github.com/benjaminmue/pathary/commit/b510a6e2dcdad6af83dc269689d7ba69a597eb23))
* **ui:** drop jsDelivr from the CSP and the removed login background script ([58aaa20](https://github.com/benjaminmue/pathary/commit/58aaa2084d7db44a54f8f49d3a8c47d095ab079b))
* **users:** validate admin user updates, keep the last admin, revoke sessions on reset ([8eb2bc7](https://github.com/benjaminmue/pathary/commit/8eb2bc7d8345e1f65f5271c4f2471c8c022f9f1a))


### Performance Improvements

* batch home page movie stats and cache compiled Twig templates ([c1b866f](https://github.com/benjaminmue/pathary/commit/c1b866f5fded5876ff3635692aba1ad0ffaa17a5))
* **oauth:** run OAuth monitoring from cron instead of every web request ([5088bb7](https://github.com/benjaminmue/pathary/commit/5088bb7f1a284bf57fd74a99357fceb68feb9619))

## [0.7.4](https://github.com/benjaminmue/pathary/compare/v0.7.3...v0.7.4) (2026-07-07)


### Bug Fixes

* **sync:** cron used a hardcoded /usr/bin/php absent from the prod image ([94a1aa1](https://github.com/benjaminmue/pathary/commit/94a1aa1a04120e120d1d1b0a287442e6b224a459))
* **sync:** cron used a hardcoded /usr/bin/php absent from the prod image ([f52c8c0](https://github.com/benjaminmue/pathary/commit/f52c8c0b7a7e58c0cdd1065a419e661b42c7857a))

## [0.7.3](https://github.com/benjaminmue/pathary/compare/v0.7.2...v0.7.3) (2026-07-07)


### Bug Fixes

* **sync:** scheduled cron sync ran against an empty SQLite DB ([5b2514f](https://github.com/benjaminmue/pathary/commit/5b2514f5721249e69351c83ce4ec2c98fbc47a51))
* **sync:** scheduled cron sync ran against an empty SQLite DB ([2bf4851](https://github.com/benjaminmue/pathary/commit/2bf4851943abcb90fd75212d8e582a59223df204))

## [0.7.2](https://github.com/benjaminmue/pathary/compare/v0.7.1...v0.7.2) (2026-07-07)


### Features

* **admin:** export security events as JSON for a chosen time range ([fa56b8f](https://github.com/benjaminmue/pathary/commit/fa56b8f6a6cc60c228acfd52bc514056907df656))
* **admin:** real rating counts per user and view counts per location ([a8302d2](https://github.com/benjaminmue/pathary/commit/a8302d2328b0f2c1910e740901c1632d66af1b54))
* **admin:** redesign the admin panel (shell + all 5 tabs) ([230333f](https://github.com/benjaminmue/pathary/commit/230333ffad09b83f1420d581a9502e31b3581437))
* **admin:** redesign the admin panel (shell + all 5 tabs) to the pds design ([2ae271a](https://github.com/benjaminmue/pathary/commit/2ae271a3eef0923fe3db2f96381da1b9d897663d))


### Bug Fixes

* **admin:** real DOM+JS rebuild of the server tab to the compact design ([4f8a04a](https://github.com/benjaminmue/pathary/commit/4f8a04ac2a3758e0231cdc5f3215c79708413669))
* **admin:** short tab labels via i18n, no tab icons, 'Admin' header ([c0d10b3](https://github.com/benjaminmue/pathary/commit/c0d10b3be35f85d3b734c0e1176323feda9b8048))
* **admin:** stop the events 'Details' button being clipped ([ad621b5](https://github.com/benjaminmue/pathary/commit/ad621b5f7526723467bdfdd6b6f2e6472a883132))
* **admin:** stop the right bulk-op card being offset by the sibling margin ([f41c664](https://github.com/benjaminmue/pathary/commit/f41c6643271a11f3c705df9c18292fd9e8861e40))
* **release:** tag releases as v* instead of pathary-v* ([f4a7a1e](https://github.com/benjaminmue/pathary/commit/f4a7a1e56d225a308653dfed222998a632576c86))
* **release:** tag releases as v* so the versioned Docker build triggers ([202d124](https://github.com/benjaminmue/pathary/commit/202d124d9882f03fb71089277036fbdcb60e00c4))
* **ui:** dark-default login page + slimmer admin event rows ([e4b7273](https://github.com/benjaminmue/pathary/commit/e4b7273a06f6bac680b819af2da81dcb86843347))
* **ui:** stale theme.css cache (toggle), i18n-broken security tab loader, profile spacing ([c96ce85](https://github.com/benjaminmue/pathary/commit/c96ce85ac7d8ab78880bea26de2e107f10386941))
* **ui:** stale theme.css cache, i18n-broken security tab loader, profile top spacing ([06c1c24](https://github.com/benjaminmue/pathary/commit/06c1c24d85c4bc0ac282ffbe19451cf6bdc1cba1))

## [0.7.1](https://github.com/benjaminmue/pathary/compare/pathary-v0.7.0...pathary-v0.7.1) (2026-07-06)


### Features

* **faq:** add an FAQ page with the popcorn rating scale, footer link and help icon ([1aab116](https://github.com/benjaminmue/pathary/commit/1aab11669efee27dc0ae1b6a06d8e5c90e59b187))
* **i18n:** add DE/EN translation foundation and language switcher ([#54](https://github.com/benjaminmue/pathary/issues/54)) ([879fd11](https://github.com/benjaminmue/pathary/commit/879fd114d47102829206636560e9017d39f02dfc))
* **i18n:** move the DE/EN language switcher into profile settings ([#58](https://github.com/benjaminmue/pathary/issues/58)) ([3230af8](https://github.com/benjaminmue/pathary/commit/3230af84cf53cab3509c4e4a578a68acfbc277fc))
* **i18n:** persist language preference per user ([#55](https://github.com/benjaminmue/pathary/issues/55)) ([bceb5d7](https://github.com/benjaminmue/pathary/commit/bceb5d71e9055694e1b70c5bfee1e2f8fb2c6702))
* **i18n:** translate browse, core and account-settings pages (wave 1) ([#56](https://github.com/benjaminmue/pathary/issues/56)) ([9d1dd30](https://github.com/benjaminmue/pathary/commit/9d1dd30d75ddf673415fdb7e9f04ecc8db5d9b23))
* **i18n:** translate home, admin, integrations, server & auth pages (wave 2) ([#57](https://github.com/benjaminmue/pathary/issues/57)) ([53acf30](https://github.com/benjaminmue/pathary/commit/53acf30c4f5548dce53627ab3e9aa3023167a33f))
* movie detail redesign + TMDB facts + FAQ page ([b2f4b4d](https://github.com/benjaminmue/pathary/commit/b2f4b4d404167fcdecfaefb6f56125f64dbda43e))
* **movie:** redesign the detail page and add TMDB facts (budget, revenue, status, original title) ([adcc9ce](https://github.com/benjaminmue/pathary/commit/adcc9ce9d73243aa7b6af034774b541023e3522a))
* **movies:** card-sidebar redesign of the All Movies page ([#62](https://github.com/benjaminmue/pathary/issues/62)) ([84d3a47](https://github.com/benjaminmue/pathary/commit/84d3a470b4bde3e85fa7c3cafe9ee93c248226e9))
* **movies:** staggered "Pop" reveal on load and page navigation ([#63](https://github.com/benjaminmue/pathary/issues/63)) ([96e0e14](https://github.com/benjaminmue/pathary/commit/96e0e14e895ecd4f842c75bbe9abc3f668c16e78))
* **profile:** card-based profile settings redesign ([#60](https://github.com/benjaminmue/pathary/issues/60)) ([c5c1858](https://github.com/benjaminmue/pathary/commit/c5c18587b95da8e73ac16fe0493ab4e6e8523423))
* **search:** redesign the search page with a unified library + TMDB view ([1ed286d](https://github.com/benjaminmue/pathary/commit/1ed286da24c56adc1c7a915f32b4b105cb0391b2))
* **search:** unified library + TMDB search page redesign ([6f5b00d](https://github.com/benjaminmue/pathary/commit/6f5b00d4c361fb100416055b296aea61369997db))
* showcase landing + app-wide design alignment + mandatory 2FA ([#49](https://github.com/benjaminmue/pathary/issues/49)) ([c6de31e](https://github.com/benjaminmue/pathary/commit/c6de31e391e5a929fa958dca0ea42c3d1969a1ce))
* **ui:** sun/moon icon inside the theme toggle knob ([#61](https://github.com/benjaminmue/pathary/issues/61)) ([39fe8c5](https://github.com/benjaminmue/pathary/commit/39fe8c5e76b9870cc3f0076dd13f848eb4ec7f75))


### Bug Fixes

* **api:** enforce mandatory 2FA on API token creation ([#51](https://github.com/benjaminmue/pathary/issues/51)) ([1ea6929](https://github.com/benjaminmue/pathary/commit/1ea692956abf5919b851ae7a27e62cacf475a503))
* **auth:** add persistent brute-force rate limiting to login (GH [#44](https://github.com/benjaminmue/pathary/issues/44)) ([#52](https://github.com/benjaminmue/pathary/issues/52)) ([f04ddaf](https://github.com/benjaminmue/pathary/commit/f04ddaf3aa3cf2c377ab1b82c75edd96f1bdfefa))
* **email:** encrypt SMTP password at rest (GH [#15](https://github.com/benjaminmue/pathary/issues/15)) ([#53](https://github.com/benjaminmue/pathary/issues/53)) ([c570980](https://github.com/benjaminmue/pathary/commit/c570980bfccb76968fca5aa51b65bdebc0952d59))
* **movie:** full-width facts grid + always-shown facts with 'Nicht verfügbar' + translated status ([f041e22](https://github.com/benjaminmue/pathary/commit/f041e22316d62ecce429ab6b08dc8e2e2945d9e8))
* **movie:** full-width TMDB facts grid, always show every fact, translate status ([1113b31](https://github.com/benjaminmue/pathary/commit/1113b3166c7a7e2e9aaf24eaabc684934da6b2aa))
* **omdb:** stop partial OMDb responses from wiping stored IMDb/RT ratings ([#50](https://github.com/benjaminmue/pathary/issues/50)) ([054033c](https://github.com/benjaminmue/pathary/commit/054033c0fedeefd044fa299419afc8cebd322402))
* **profile:** give the language setting its own separated section ([#59](https://github.com/benjaminmue/pathary/issues/59)) ([9fe9a78](https://github.com/benjaminmue/pathary/commit/9fe9a7835314bdc5d2764e31d4e188106b1b79ed))

## 0.7.0 (2026-07-06)

### Features

* **Security:** two-factor authentication is now mandatory for every account and cannot be disabled; accounts without 2FA are forced to set it up at login, and 2FA can be re-initialised on a new device.
* **Security:** the API token endpoint enforces 2FA (no token for accounts without 2FA), login has persistent IP-based brute-force rate limiting (HTTP 429), and the SMTP password is encrypted at rest.
* **i18n:** the whole UI is available in German and English with a per-user language setting in the profile (default German).
* **Design:** card-based redesign of the profile settings and the All Movies page; refreshed home landing; neutral/gold palette with a sun/moon theme toggle.
* **Movies:** live client-side filtering and sorting on the All Movies page (no reload), uniform cropped poster tiles, and a staggered reveal animation on load and page navigation.

### Bug Fixes

* **Movies:** partial OMDb responses no longer overwrite stored IMDb/Rotten Tomatoes ratings with null.
* **Build:** the release version is now baked into the image (`APPLICATION_VERSION`) instead of showing "unknown".

### Chores

* Cleared the pre-existing static-analysis debt (phpcs/phpstan/psalm) to green the CI gate.
* Added automated release management (release-please + versioned GHCR builds on tag).
