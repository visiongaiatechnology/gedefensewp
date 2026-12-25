> [!WARNING]
> **PUBLIC BETA — НЕ ДЛЯ НЕКОНТРОЛИРУЕМОГО ПРОДАКШЕНА · БЕЗ ВНЕШНЕГО АУДИТА**
>
> **GeDefense WP `8.6.2` Open Core** — публичная бета (`AGPL-3.0-or-later`), не прошедшая независимый аудит. Тестируйте в staging, стартуйте в режиме **observe/learning**, держите резервный доступ (`define('ZEUS_DISABLE', true);`).

<div align="center">

<img width="220" height="220" alt="GeDefense WP Open Core" src="https://github.com/user-attachments/assets/978d2835-c915-473d-9995-d315efaa869c" />

# 🛡️ GeDefense WP `8.6.2` — Open Core
### Entenprise-платформа безопасности WordPress 🦆

[![Version](https://img.shields.io/badge/Version-8.6.2_Open_Core-d4b47c?style=for-the-badge)](CHANGELOG.md)
[![Status](https://img.shields.io/badge/Status-Public_Beta-fbbf24?style=for-the-badge)](#)
[![License](https://img.shields.io/badge/License-AGPL--3.0--or--later-2563eb?style=for-the-badge)](LICENSE)
[![PHP](https://img.shields.io/badge/PHP-8.2--8.4-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![Deps](https://img.shields.io/badge/External_PHP_Deps-0-10b981?style=for-the-badge)](#)

**PRE-BOOT ADMISSION · WAF · XDR · RASP · BEHAVIORAL HORIZON · DECEPTION · MERKLE INTEGRITY · EGRESS SHIELD · HARDENING · CRYPTOGRAPHIC VAULT · OPEN CORE**

<br />

🌐 [English](README.md) · [Deutsch](README.de.md) · **Русский** · [中文 (简体)](README.zh.md)

<br />

⬇️ [**GeDefense-WP-8.6.2-Open-Core.zip**](https://github.com/visiongaiatechnology/gedefensewp/releases/download/V8.6.2/GeDefense-WP-8.6.2-Open-Core.zip) · [`.sha256`](https://github.com/visiongaiatechnology/gedefensewp/releases/download/V8.6.2/GeDefense-WP-8.6.2-Open-Core.zip.sha256) · [**Релиз `V8.6.2`**](https://github.com/visiongaiatechnology/gedefensewp/releases/tag/V8.6.2) · [**CHANGELOG**](CHANGELOG.md) · [**ARCHITECTURE.md**](ARCHITECTURE.md)

<br />

<img width="1280" alt="GeDefense WP 8.6.2 — Обзор (2K UI Preview)" src="docs/screenshots/01-overview-2k.png" />

<table>
  <tr>
    <td width="50%"><img alt="GeDefense WP 8.6.2 — Матрица 19 модулей (2K UI Preview)" src="docs/screenshots/02-modules-2k.png" /></td>
    <td width="50%"><img alt="GeDefense WP 8.6.2 — Hotfix 8.6.2 (2K UI Preview)" src="docs/screenshots/03-hardening-862-2k.png" /></td>
  </tr>
</table>

<sub><em>UI Preview — нативное разрешение 2560×1440 (2K QHD), реальные CSS плагина, синтетические демо-данные.</em></sub>

</div>

---

## Что нового в `8.6.2` (Hotfix безопасности, `2026-12-25`)

- **`GF-001`:** исправлены вызовы `\VIS_Security::` внутри пространств имён (Nemesis, Gorgon, ThreatIntel).
- **`GF-002`:** безопасное определение IP клиентов RFC1918/ULA только за `VIS_TRUSTED_PROXY_IPS`; отбрасываются loopback, link-local и недоверенные `X-Forwarded-For`.
- **`GF-003`:** `Morpheus_Shield_DB::is_benign_options_dml()` разрешает только узкие операции `_transient_` / `_wc_session_`, блокируя `users_can_register`/`siteurl`, `OR`-инъекции, stacked queries и подзапросы; добавлен `wpdb` self-stop в tracer.
- **`GF-005` / `GF-008`:** `titan_block_rest` включён по умолчанию, добавлена нормализация `wp-json/` и защита от `%2e%2e`; `visiongaia/v1/titan/csp-report` явно разрешён.
- **`GF-006`:** пиннинг GitHub Actions по SHA и `persist-credentials: false`.
- **Манифест:** обновлён `VIS_MANIFEST_DIGEST` (`7ab7794fd7f9689a00ce5c3b52aba9ea367d19553825f1b6df2f0b15d91413da`, `28` компонентов).

## Проверка, установка и восстановление

- Все 5 CLI-регрессионных наборов (`wp-862-hardening`, `namespace`, `oracle-distillation`, `audit-fixes`, `integrity`) и `php -l` пройдены с кодом `0`.
- **Аварийное отключение:** `define('ZEUS_DISABLE', true);` в `wp-config.php` или `wp plugin deactivate gedefense-wp`.
- **Архивное PDF-руководство (`8.1.0`):** [RU](GeDefense_WP_Handbuch_8.1.0_RU.pdf) · [EN](GeDefense_WP_Handbook_8.1.0_EN.pdf) · [DE](GeDefense_WP_Handbuch_8.1.0_FINAL.pdf).
- **Лицензия:** `AGPL-3.0-or-later` ([`LICENSE`](LICENSE)). Сторонние ресурсы: `jsVectorMap` (MIT), `iplocate` (CC BY-SA 4.0), `jdecked/twemoji` v17.0.1 (`4,009` локальных SVG, CC-BY 4.0 / MIT).
