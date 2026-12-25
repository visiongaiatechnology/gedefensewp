> [!WARNING]
> **PUBLIC BETA — NICHT FÜR UNBEAUFSICHTIGTEN PRODUKTIVBETRIEB · NICHT EXTERN AUDITIERT**
>
> **GeDefense WP `8.6.2` Open Core** ist eine Public Beta (`AGPL-3.0-or-later`), kein unabhängig auditiertes GA-Produkt. Erst im Staging testen, im **Observe-/Learning-Modus** starten und Notfallzugriff bereithalten (`define('ZEUS_DISABLE', true);`).

> [!CAUTION]
> **ALPHA-TEST — GeDefense WP ↔ Linux Bridge:** optionales Alpha-Feature. Ein vollständig kompromittiertes WordPress mit dem geteilten Secret kann Bridge-Einträge fälschen; Leases sind auf 2 Stunden und IP/Host begrenzt.

<div align="center">

<img width="220" height="220" alt="GeDefense WP Open Core" src="https://github.com/user-attachments/assets/978d2835-c915-473d-9995-d315efaa869c" />

# 🛡️ GeDefense WP `8.6.2` — Open Core
### Entenprise WordPress-Sicherheits-Fabric & Pre-Boot-Admission-Kernel 🦆

<sub><em>„Entenprise“ ist VGTs bewusstes Augenzwinkern zu Sir Quacksec — die Sicherheitstechnik dahinter ist todernst.</em></sub>

[![Version](https://img.shields.io/badge/Version-8.6.2_Open_Core-d4b47c?style=for-the-badge)](CHANGELOG.md)
[![Status](https://img.shields.io/badge/Status-Public_Beta-fbbf24?style=for-the-badge)](#02--überblick)
[![License](https://img.shields.io/badge/Lizenz-AGPL--3.0--or--later-2563eb?style=for-the-badge)](LICENSE)
[![PHP](https://img.shields.io/badge/PHP-8.2--8.6-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![Deps](https://img.shields.io/badge/Externe_PHP--Deps-0-10b981?style=for-the-badge)](#04--19-module-matrix)

**PRE-BOOT ADMISSION · WAF · XDR · RASP · BEHAVIORAL HORIZON · DECEPTION · MERKLE INTEGRITY · EGRESS SHIELD · HARDENING · CRYPTOGRAPHIC VAULT · OPEN CORE**

<br />

🌐 **Languages / Sprachen / Языки / 语言:**  
[English](README.md) · **Deutsch** · [Русский](README.ru.md) · [中文 (简体)](README.zh.md)

<br />

⬇️ **Offizielles v8.6.2 Release & Dokumentation:**  
[**GeDefense-WP-8.6.2-Open-Core.zip**](https://github.com/visiongaiatechnology/gedefensewp/releases/download/V8.6.2/GeDefense-WP-8.6.2-Open-Core.zip) · [`.sha256`](https://github.com/visiongaiatechnology/gedefensewp/releases/download/V8.6.2/GeDefense-WP-8.6.2-Open-Core.zip.sha256) · [**Release `V8.6.2`**](https://github.com/visiongaiatechnology/gedefensewp/releases/tag/V8.6.2) · [**CHANGELOG**](CHANGELOG.md) · [**ARCHITECTURE.md**](ARCHITECTURE.md)

<br />

<img width="1280" alt="GeDefense WP 8.6.2 — Übersicht (2K UI-Vorschau)" src="docs/screenshots/01-overview-2k.png" />

<table>
  <tr>
    <td width="50%"><img alt="GeDefense WP 8.6.2 — 19-Module-Matrix (2K UI-Vorschau)" src="docs/screenshots/02-modules-2k.png" /></td>
    <td width="50%"><img alt="GeDefense WP 8.6.2 — Hotfix 8.6.2 Härtung & Integrität (2K UI-Vorschau)" src="docs/screenshots/03-hardening-862-2k.png" /></td>
  </tr>
</table>

<sub><em>UI-Vorschau — aufgenommen in nativem 2560×1440 (2K QHD) mit dem echten Plugin-CSS und synthetischer Demo-Telemetrie (keine Produktionsgeheimnisse).</em></sub>

</div>

---

## 01 · Schnellnavigation

| Abschnitt | Schwerpunkt | Link |
|---|---|---|
| 02 · **Überblick** | Zero-Dependency WordPress-Sicherheitskernel | [Überblick](#02--überblick) |
| 03 · **Hotfix `8.6.2`** | Behobene Findings `GF-001`–`GF-006` & `GF-008` | [Neuigkeiten](#03--was-ist-neu-in-862-sicherheits-hotfix) |
| 04 · **19-Module-Matrix** | ZEUS, AEGIS, TRINITY, TITAN, MORPHEUS u. a. | [Module](#04--19-module-matrix) |
| 05 · **Architektur** | Interaktives Mermaid-Diagramm | [Architektur](#05--architektur) |
| 06 · **Verifikation & Integrität** | Regressionstests & gepinntes SHA-256-Manifest | [Verifikation](#06--verifikation-tests--release-integrität) |
| 07 · **Installation & Notfall** | Setup, `ZEUS_DISABLE` & PDF-Handbücher | [Installation](#07--installation--notfall-wiederherstellung) |
| 08 · **GeDefense-Ökosystem** | Linux, Windows, Android, Android TV & WordPress | [Ökosystem](#08--das-gedefense-ökosystem) |
| 09 · **Versionshistorie** | `8.6.2` → `8.6.1` → `8.6.0` → `8.5.x` | [Historie](#09--versionshistorie) |
| 10 · **Lizenz & Drittanbieter** | `AGPL-3.0-or-later`, GeoIP, Karte & Twemoji `17.0.1` | [Lizenzen](#10--lizenz--drittanbieter-lizenzen) |

---

## 02 · Überblick

**GeDefense WP `8.6.2` — Open Core** ist eine modulare WordPress-Sicherheitssuite **ohne externe PHP-Abhängigkeiten** für **PHP `8.2`–`8.6`** und **WordPress `6.0+`** — mit **Pre-Boot-Admission**, **DPI-WAF**, **DB-/RASP-Schild**, **autonomem XDR**, **Merkle-Selbstintegrität (`28` Komponenten)**, lokalem **GeoIP/ASN-Lookup** und **Zero-CDN-Emoji-Mirror (`4.009` lokale Twemoji-`17.0.1`-SVGs)**.

---

## 03 · Was ist neu in `8.6.2` (Sicherheits-Hotfix)

| ID | Komponente | Behobenes Problem in `8.6.2` | Test |
|---|---|---|---|
| `GF-001` | Nemesis · Gorgon · ThreatIntel | Unqualifizierte `VIS_Security`-Aufrufe in Namespaces auf `\VIS_Security::` korrigiert | `PASS` |
| `GF-002` | `VIS_Security` · AEGIS | Vertrauenswürdige RFC1918/ULA-Client-IP-Auflösung nur hinter `VIS_TRUSTED_PROXY_IPS`; Loopback, Link-Local & untrusted XFF abgewiesen | `PASS` |
| `GF-003` | MORPHEUS DB Shield & Tracer | `is_benign_options_dml()` erlaubt nur eng begrenzte `_transient_`-/`_wc_session_`-Operationen; blockt `users_can_register`/`siteurl`, `OR`, Stacked Queries & Subqueries; `wpdb`-Self-Stop | `PASS` |
| `GF-005` | TITAN REST · Setup-Wizard | `titan_block_rest` standardmäßig aktiv, `wp-json/`-Normalisierung & `rawurldecode()`-Traversal-Abwehr | `PASS` |
| `GF-006` | GitHub Actions CI | Immutable SHA-Pinning & `persist-credentials: false` auf Checkout-Schritten | `PASS` |
| `GF-008` | TITAN CSP-Reports | `visiongaia/v1/titan/csp-report` (HMAC-verifiziert) explizit in der REST-Allowlist | `PASS` |
| Hygiene | Entrypoint · Views · Tests | Interne Domain-Platzhalter bereinigt & `module-manifest.json` neu generiert | `PASS` |

---

## 04 · 19-Module-Matrix

- **Pre-Boot & L7:** ZEUS WAF, AEGIS DPI, TITAN, HADES, CERBERUS
- **Host, DB & XDR:** TRINITY XDR, MORPHEUS RASP, ThroneGuard, AIRLOCK, Ghost Trap, NEMESIS
- **Intel, Integrität & Bridge:** STYX Egress, ORACLE, PROMETHEUS, GORGON, CHRONOS, Key Vault, Threat Intel, Linux Bridge (Alpha)

---

## 05 · Architektur

```mermaid
flowchart TB
  REQ["Eingehende HTTP- / WP-Anfrage"] --> ZEUS["Layer 0 · ZEUS Pre-Boot Admission"]
  ZEUS --> PROXY["VIS_Security::client_ip() · Trusted-Proxy RFC1918/ULA"]
  PROXY --> AEGIS["Layer 1 · AEGIS DPI · ORACLE · PROMETHEUS"]
  AEGIS --> TITAN["Layer 2 · TITAN REST/CSP Guard (Standard: Ein)"]
  TITAN --> RASP["Layer 3 · MORPHEUS RASP (Scoped DML · wpdb Self-Stop)"]
  RASP --> IO["AIRLOCK Upload · STYX Egress"]
  IO --> WP["WordPress 6.0+ Core (PHP 8.2–8.6 · 0 Deps)"]
  IO -.-> XDR["TRINITY XDR · Ghost Trap · NEMESIS"]
  WP -.-> INT["CHRONOS · Merkle-Integrität (28 Komponenten)"]
  WP -.-> VAULT["Key Vault (AES-256-GCM · HKDF-SHA256)"]
```

> 🏛️ Spezifikation: [`ARCHITECTURE.md`](ARCHITECTURE.md) · Archivierte `8.1.0`-PDF-Handbücher: [EN](GeDefense_WP_Handbook_8.1.0_EN.pdf) · [DE](GeDefense_WP_Handbuch_8.1.0_FINAL.pdf) · [RU](GeDefense_WP_Handbuch_8.1.0_RU.pdf)

---

## 06 · Verifikation, Tests & Release-Integrität

- **`VIS_MANIFEST_DIGEST`:** `7ab7794fd7f9689a00ce5c3b52aba9ea367d19553825f1b6df2f0b15d91413da` (`28` Komponenten).
- **Lokal ausgeführt (`php` Exit `0`):** `php -l` (`12/12`), `wp-862-hardening-regression.php` (`PASS`), `namespace-regression.php` (`PASS`), `oracle-distillation-regression.php` (`PASS`), `audit-fixes-regression.php` (`PASS`), `integrity-regression.php` (`PASS`).

---

## 07 · Installation & Notfall-Wiederherstellung

1. [**`GeDefense-WP-8.6.2-Open-Core.zip`**](https://github.com/visiongaiatechnology/gedefensewp/releases/download/V8.6.2/GeDefense-WP-8.6.2-Open-Core.zip) herunterladen und `.sha256` prüfen.
2. In WordPress unter **Plugins → Installieren → Plugin hochladen** aktivieren (PHP `8.2+`, WP `6.0+`).
3. Im **Learning-/Observe-Modus** starten und hinter Proxys `VIS_TRUSTED_PROXY_IPS` setzen.
4. **Notfall-Bypass:** `define('ZEUS_DISABLE', true);` in `wp-config.php` oder `wp plugin deactivate gedefense-wp`.

---

## 08 · Das GeDefense-Ökosystem

[Linux](https://github.com/visiongaiatechnology/gedefense) · [Windows](https://github.com/visiongaiatechnology/gedefensewin) · [Android](https://github.com/visiongaiatechnology/gedefenseandroid) · [Android TV](https://github.com/visiongaiatechnology/gedefense_androidtv) · [**WordPress** *(dieses Repo)*](https://github.com/visiongaiatechnology/gedefensewp)

---

## 09 · Versionshistorie

- **`8.6.2`** *(Aktuell, `2026-12-25`)*: Hotfix `GF-001`–`GF-006`, `GF-008`, neues Manifest (`28` Komponenten), 2K-Sandbox-Screenshots
- `8.6.1` (`2026-11-21`): Lokaler Twemoji-`17.0.1`-Mirror (`4.009` SVGs), Zero-CDN-Emoji, Inline-SVG-Flaggen
- `8.6.0` (`2026-11-17`): Umfassendes Hardening (`FIND-001`–`FIND-017`)
- `8.5.0`–`8.5.1` (`2026-10-27`): Alpha Linux Bridge & Härtung

Details: [`CHANGELOG.md`](CHANGELOG.md).

---

## 10 · Lizenz & Drittanbieter-Lizenzen

**`AGPL-3.0-or-later`** ([`LICENSE`](LICENSE)). Eingebundene Drittkomponenten: `jsVectorMap` v1.7.0 (**MIT**), `iplocate/ip-address-databases` (**CC BY-SA 4.0**), `jdecked/twemoji` v17.0.1 (**CC-BY 4.0** / **MIT**, [`assets/twemoji/LICENSE.txt`](assets/twemoji/LICENSE.txt) · [`NOTICE.txt`](assets/twemoji/NOTICE.txt)).
