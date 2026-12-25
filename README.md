> [!WARNING]
> **PUBLIC BETA — NOT FOR UNSUPERVISED PRODUCTION USE · NOT EXTERNALLY AUDITED**
>
> **GeDefense WP `8.6.2` Open Core** is a public beta security suite (`AGPL-3.0-or-later`), not an independently audited GA appliance. Test in staging first, start in **observe/learning mode**, and keep tested backups and out-of-band recovery access (`define('ZEUS_DISABLE', true);`).

> [!CAUTION]
> **ALPHA TEST — GeDefense WP ↔ Linux Bridge:** optional alpha feature (not production-ready). A fully compromised WordPress holding the shared secret can forge bridge records; leases are limited to 2 hours, IP/host-bound, and only relax L7 limits/XSS content checks on verified admin surfaces.

<div align="center">

<img width="220" height="220" alt="GeDefense WP Open Core" src="https://github.com/user-attachments/assets/978d2835-c915-473d-9995-d315efaa869c" />

# 🛡️ GeDefense WP `8.6.2` — Open Core
### Entenprise WordPress Security Fabric & Pre-Boot Admission Kernel 🦆

<sub><em>"Entenprise" is VGT's deliberate nod to our mascot, Sir Quacksec — the security engineering underneath is dead serious.</em></sub>

[![Version](https://img.shields.io/badge/Version-8.6.2_Open_Core-d4b47c?style=for-the-badge)](CHANGELOG.md)
[![Status](https://img.shields.io/badge/Status-Public_Beta-fbbf24?style=for-the-badge)](#02--overview)
[![License](https://img.shields.io/badge/License-AGPL--3.0--or--later-2563eb?style=for-the-badge)](LICENSE)
[![PHP](https://img.shields.io/badge/PHP-8.2--8.6-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![Deps](https://img.shields.io/badge/External_PHP_Deps-0-10b981?style=for-the-badge)](#04--core-19-module-matrix)

**PRE-BOOT ADMISSION · WAF · XDR · RASP · BEHAVIORAL HORIZON · DECEPTION · MERKLE INTEGRITY · EGRESS SHIELD · HARDENING · CRYPTOGRAPHIC VAULT · OPEN CORE**

<br />

🌐 **Languages / Sprachen / Языки / 语言:**  
**English** · [Deutsch](README.de.md) · [Русский](README.ru.md) · [中文 (简体)](README.zh.md)

<br />

⬇️ **Official v8.6.2 Release & Documentation:**  
[**GeDefense-WP-8.6.2-Open-Core.zip**](https://github.com/visiongaiatechnology/gedefensewp/releases/download/V8.6.2/GeDefense-WP-8.6.2-Open-Core.zip) · [`.sha256`](https://github.com/visiongaiatechnology/gedefensewp/releases/download/V8.6.2/GeDefense-WP-8.6.2-Open-Core.zip.sha256) · [**Release `V8.6.2`**](https://github.com/visiongaiatechnology/gedefensewp/releases/tag/V8.6.2) · [**CHANGELOG**](CHANGELOG.md) · [**ARCHITECTURE.md**](ARCHITECTURE.md)

<br />

<img width="1280" alt="GeDefense WP 8.6.2 — Kontrollzentrum & Cyber Defense (2K Real PHP View)" src="docs/screenshots/01-overview-2k.png" />

<table>
  <tr>
    <td width="50%"><img alt="GeDefense WP 8.6.2 — Architektur-Sicherheitszentrale (2K Real PHP View)" src="docs/screenshots/02-modules-2k.png" /></td>
    <td width="50%"><img alt="GeDefense WP 8.6.2 — Add-On Hub & Modul-Verwaltung (2K Real PHP View)" src="docs/screenshots/03-hardening-862-2k.png" /></td>
  </tr>
</table>

<sub><em>Real plugin PHP views rendered at native 2560×1440 (2K QHD) using the actual plugin CSS, icon &amp; synthetic demo telemetry (no production secrets).</em></sub>

</div>

---

## 01 · Quick Navigation

| Section | Focus | Link |
|---|---|---|
| 02 · **Overview** | Zero-dependency WordPress security kernel & scope | [Overview](#02--overview) |
| 03 · **Hotfix `8.6.2`** | Verified fixes `GF-001`–`GF-006` & `GF-008` | [What's New](#03--whats-new-in-862-security-hotfix) |
| 04 · **19-Module Matrix** | ZEUS, AEGIS, TRINITY, TITAN, MORPHEUS & more | [Modules](#04--core-19-module-matrix) |
| 05 · **Architecture** | Interactive Mermaid request & defense pipeline | [Architecture](#05--architecture) |
| 06 · **Verification & Integrity** | Regression suites & pinned SHA-256 manifest | [Verification](#06--verification-tests--release-integrity) |
| 07 · **Install & Recovery** | Deployment, `ZEUS_DISABLE` fail-safe & PDF handbooks | [Install](#07--installation--disaster-recovery) |
| 08 · **GeDefense Universe** | Linux, Windows, Android, Android TV & WordPress | [Universe](#08--the-gedefense-universe) |
| 09 · **Release History** | `8.6.2` → `8.6.1` → `8.6.0` → `8.5.x` | [History](#09--release-history) |
| 10 · **Licensing & Attribution** | `AGPL-3.0-or-later`, GeoIP, Map & Twemoji `17.0.1` | [Licenses](#10--licensing--third-party-attribution) |

---

## 02 · Overview

**GeDefense WP `8.6.2` — Open Core** is a modular, **zero-external-dependency** WordPress security suite for **PHP `8.2`–`8.6`** and **WordPress `6.0+`**. Instead of relying on a single flat firewall rule file, it coordinates **pre-boot admission**, **deep-packet WAF inspection**, **runtime database/RASP shielding**, **autonomous XDR containment**, **Merkle self-integrity (`28` components)**, **local GeoIP/ASN lookup**, and **zero-CDN emoji pinning (`4,009` bundled Twemoji `17.0.1` SVGs)**.

- **Privacy & Local-First:** GeoIP/ASN lookups use local binary `fseek()` (~`0.25–0.45 ms`); zero external HTTP calls, zero DNS reverse lookups, zero cloud telemetry.
- **Zero External PHP Dependencies:** `strict_types=1` PHP stdlib only — no Composer runtime supply chain.

---

## 03 · What's New in `8.6.2` (Security Hotfix)

> **Hotfix `8.6.2` (`2026-12-25`)** resolves security audit findings **`GF-001`–`GF-006`** and **`GF-008`**, updates the pinned integrity manifest (`VIS_MANIFEST_DIGEST`), and cleans public repository URLs.

| ID | Component | Issue Resolved in `8.6.2` | Verification |
|---|---|---|---|
| `GF-001` | Nemesis · Gorgon · ThreatIntel | Fixed unqualified `VIS_Security` calls inside PHP namespaces to `\VIS_Security::` | `PASS` (`wp-862-hardening-regression.php`) |
| `GF-002` | `VIS_Security` · AEGIS | Hardened trusted-proxy RFC1918/ULA client IP resolution (`VIS_TRUSTED_PROXY_IPS`); rejects loopback, link-local, unspecified & untrusted XFF hops; stops proxied `SERVER_ADDR` bypass | `PASS` (`wp-862-hardening-regression.php`) |
| `GF-003` | MORPHEUS DB Shield & Tracer | Added `is_benign_options_dml()` allowing narrowly scoped `_transient_` / `_wc_session_` cleanup/upserts while blocking `users_can_register`/`siteurl` writes, `OR` injections, stacked queries & subqueries; added `wpdb` self-stop guard | `PASS` (`wp-862-hardening-regression.php`) |
| `GF-005` | TITAN REST · Setup Wizard | Enabled `titan_block_rest` by default at setup and runtime, added `wp-json/` prefix stripping & `rawurldecode()` traversal defense | `PASS` (`wp-862-hardening-regression.php`) |
| `GF-006` | GitHub Actions CI | Pinned workflow actions in `.github/workflows/hardening.yml` to immutable commit SHAs and set `persist-credentials: false` | `PASS` (`wp-862-hardening-regression.php`) |
| `GF-008` | TITAN CSP Reports | Explicitly allowlisted `visiongaia/v1/titan/csp-report` (HMAC-token verified) so CSP reports are not dropped by default REST blocking | `PASS` (`wp-862-hardening-regression.php`) |
| Hygiene | Entrypoint · Views · Tests | Replaced internal domain placeholders with neutral public URLs (`github.com/visiongaiatechnology`, `example.com`) and regenerated `module-manifest.json` | `PASS` (`integrity-regression.php`) |

---

## 04 · Core 19-Module Matrix

| Layer | Modules | Focus |
|---|---|---|
| **Pre-Boot & L7** | **ZEUS WAF**, **AEGIS DPI**, **TITAN**, **HADES**, **CERBERUS** | Pre-boot admission, deep-packet WAF, REST/CSP hardening, admin cloaking, brute-force safeguards |
| **Host, DB & XDR** | **TRINITY XDR**, **MORPHEUS RASP**, **ThroneGuard**, **AIRLOCK**, **Ghost Trap**, **NEMESIS** | Route containment, scoped options DML shield, master-session lock, upload/archive `.php` scanning, `.php` honeypots & canaries |
| **Intel, Integrity & Bridge** | **STYX Egress**, **ORACLE**, **PROMETHEUS**, **GORGON**, **CHRONOS**, **Key Vault**, **Threat Intel**, **Linux Bridge (Alpha)** | Outbound firewall, decision distillation, swarm guard, HMAC rules, Merkle FIM, AES-256-GCM vault, pinned feeds & optional 2h Linux L7 bridge |

---

## 05 · Architecture

Interactive Mermaid diagram *(zoom and pan natively on GitHub)*:

```mermaid
flowchart TB
  REQ["Incoming HTTP / WP Request"] --> ZEUS["Layer 0 · ZEUS Pre-Boot Admission (Allowlist · Anti-Lockout)"]
  ZEUS --> PROXY["VIS_Security::client_ip() · Trusted-Proxy RFC1918/ULA Validation"]
  PROXY --> AEGIS["Layer 1 · AEGIS DPI · ORACLE Distiller · PROMETHEUS Swarm Guard"]
  AEGIS --> TITAN["Layer 2 · TITAN REST/CSP Guard (Default-On · wp-json Normalized)"]
  TITAN --> RASP["Layer 3 · MORPHEUS RASP (Scoped Options DML · wpdb Self-Stop)"]
  RASP --> IO["AIRLOCK Upload (No SVG · Archive PHP Score 85) · STYX Egress"]
  IO --> WP["WordPress 6.0+ Core (PHP 8.2–8.6 · 0 External Deps)"]
  IO -.-> XDR["TRINITY XDR · Ghost Trap · NEMESIS Canaries"]
  WP -.-> INT["CHRONOS · Merkle Integrity (28 Components · SHA-256 Pinned)"]
  WP -.-> VAULT["Key Vault (AES-256-GCM · HKDF-SHA256 from wp-config Salts)"]
```

> 🏛️ Full specification: [`ARCHITECTURE.md`](ARCHITECTURE.md) · Archived `8.1.0` PDF Handbooks: [EN](GeDefense_WP_Handbook_8.1.0_EN.pdf) · [DE](GeDefense_WP_Handbuch_8.1.0_FINAL.pdf) · [RU](GeDefense_WP_Handbuch_8.1.0_RU.pdf)

---

## 06 · Verification, Tests & Release Integrity

- **SHA-256 Checksum & Pinned Manifest:** `GeDefense-WP-8.6.2-Open-Core.zip.sha256` proves archive **integrity**; `VIS_MANIFEST_DIGEST` (`7ab7794fd7f9689a00ce5c3b52aba9ea367d19553825f1b6df2f0b15d91413da`) pins all **`28` runtime components** inside `integrity/module-manifest.json`. *(No detached GPG/PQC release signature ships for the WP ZIP yet.)*
- **Executed PHP Verification (`8.6.2` — CI Gate & Complete 35-Suite Test Matrix):**
  - `scripts/` contains **`35`** standalone `*-regression.php` suites (**Complete 35-Suite Test Matrix**); `.github/workflows/hardening.yml` runs full `php -l` across the repo plus the 10 core dependency-free CI suites on PHP **`8.2`–`8.6`**.
  - `php -l` across all 12 modified PHP files → **`PASS` (0 syntax errors)**
  - `scripts/security-regression.php` → **`PASS` (`199` local PHP files, `220` source files)**
  - `scripts/hardening-regression.php` → **`PASS` (`72` assertions)**
  - `scripts/integrity-regression.php` → **`PASS` (`28` components)**
  - `scripts/aegis-regression.php` → **`PASS`**
  - `scripts/namespace-regression.php` → **`PASS`**
  - `scripts/dashboard-ui-regression.php` → **`PASS`**
  - `scripts/dashboard-telemetry-regression.php` → **`PASS`**
  - `scripts/cerberus-loopback-ban-regression.php` → **`PASS`**
  - `scripts/audit-fixes-regression.php` → **`PASS (FIND-001..FIND-017 + HOTFIX-8.6.1-TWEMOJI)`**
  - `scripts/wp-862-hardening-regression.php` → **`PASS (GF-001..GF-006)`**
  - `scripts/oracle-distillation-regression.php` → **`PASS`**

---

## 07 · Installation & Disaster Recovery

1. Download [**`GeDefense-WP-8.6.2-Open-Core.zip`**](https://github.com/visiongaiatechnology/gedefensewp/releases/download/V8.6.2/GeDefense-WP-8.6.2-Open-Core.zip) and verify `sha256sum --check GeDefense-WP-8.6.2-Open-Core.zip.sha256`.
2. Upload & activate in **WordPress Admin → Plugins → Add New → Upload Plugin** (requires PHP `8.2+`, WordPress `6.0+`).
3. Start in **learning/observe** mode, verify admin/builder flows, and configure `VIS_TRUSTED_PROXY_IPS` if behind a reverse proxy.
4. **Disaster Recovery Fail-Safe:** if locked out, add `define('ZEUS_DISABLE', true);` to `wp-config.php` or run `wp plugin deactivate gedefense-wp` via WP-CLI.

---

## 08 · The GeDefense Universe

| Project | Focus |
|---|---|
| [**GeDefense Linux**](https://github.com/visiongaiatechnology/gedefense) | Kernel eBPF/XDP, L7 WAF, host XDR, PQC & Guardian companion app (Rust/Go) |
| [**GeDefense Windows**](https://github.com/visiongaiatechnology/gedefensewin) | Sovereign Windows 11 Defender/ASR/WFP/App Control, MHX EDR & Evidence |
| [**GeDefense Android**](https://github.com/visiongaiatechnology/gedefenseandroid) | Local VPN enforcement, XDR/EDR correlation & encrypted evidence |
| [**GeDefense TV**](https://github.com/visiongaiatechnology/gedefense_androidtv) | Android TV / Google TV loopback VPN, traffic map & Kinetic-Lite |
| [**GeDefense WordPress**](https://github.com/visiongaiatechnology/gedefensewp) *(this repo)* | `AGPL-3.0-or-later` Open-Core suite: ZEUS, AEGIS, TRINITY, ThroneGuard, TITAN & HADES |

---

## 09 · Release History

| Release | Date | Summary |
|---|---|---|
| **`8.6.2`** *(Latest)* | `2026-12-25` | Security hotfix: `GF-001`–`GF-006`, `GF-008`, regenerated `VIS_MANIFEST_DIGEST` (`28` components), 2K sandbox previews |
| `8.6.1` | `2026-11-21` | Local Twemoji `17.0.1` mirror (`4,009` SVGs), zero-CDN emoji pinning, inline SVG flags, Titan hook cleanup |
| `8.6.0` | `2026-11-17` | Comprehensive hardening (`FIND-001`–`FIND-017`), HMAC CSP reports, ThroneGuard/Vault isolation, multi-window scanner |
| `8.5.0` – `8.5.1` | `2026-10-27` | Alpha Linux Bridge tab (AES-256-GCM at rest, HKDF-SHA256, 2h master-session lease) & hardening |

Full details: [`CHANGELOG.md`](CHANGELOG.md).

---

## 10 · Licensing & Third-Party Attribution

Licensed under **`AGPL-3.0-or-later`** ([`LICENSE`](LICENSE)). Commercial use is permitted under AGPL-3.0 obligations.

- **World Map Geometry (`world-map.svg.php`):** [`themustafaomar/jsvectormap`](https://github.com/themustafaomar/jsvectormap) v1.7.0 — **MIT** © 2020 Mustafa Omar
- **GeoIP & ASN (`data/geoip.csv`):** [`iplocate/ip-address-databases`](https://github.com/iplocate/ip-address-databases) — **CC BY-SA 4.0**
- **Local Emoji SVGs (`assets/twemoji/`):** [`jdecked/twemoji`](https://github.com/jdecked/twemoji) v17.0.1 (`4,009` SVGs) — **CC-BY 4.0** (graphics) & **MIT** (code); notices in [`assets/twemoji/LICENSE.txt`](assets/twemoji/LICENSE.txt) / [`NOTICE.txt`](assets/twemoji/NOTICE.txt)
