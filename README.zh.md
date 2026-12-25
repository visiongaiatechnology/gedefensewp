> [!WARNING]
> **公开测试版 — 请勿用于无人值守生产环境 · 尚未经过独立外部审计**
>
> **GeDefense WP `8.6.2` Open Core**（`AGPL-3.0-or-later`）为公开测试版。请在测试环境验证、从 **observe/learning 模式** 启动，并保留恢复手段（`define('ZEUS_DISABLE', true);`）。

<div align="center">

<img width="220" height="220" alt="GeDefense WP Open Core" src="https://github.com/user-attachments/assets/978d2835-c915-473d-9995-d315efaa869c" />

# 🛡️ GeDefense WP `8.6.2` — Open Core
### Entenprise WordPress 安全架构与启动前准入内核 🦆

[![Version](https://img.shields.io/badge/Version-8.6.2_Open_Core-d4b47c?style=for-the-badge)](CHANGELOG.md)
[![Status](https://img.shields.io/badge/Status-Public_Beta-fbbf24?style=for-the-badge)](#)
[![License](https://img.shields.io/badge/License-AGPL--3.0--or--later-2563eb?style=for-the-badge)](LICENSE)
[![PHP](https://img.shields.io/badge/PHP-8.2--8.6-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![Deps](https://img.shields.io/badge/External_PHP_Deps-0-10b981?style=for-the-badge)](#)

**PRE-BOOT ADMISSION · WAF · XDR · RASP · BEHAVIORAL HORIZON · DECEPTION · MERKLE INTEGRITY · EGRESS SHIELD · HARDENING · CRYPTOGRAPHIC VAULT · OPEN CORE**

<br />

🌐 [English](README.md) · [Deutsch](README.de.md) · [Русский](README.ru.md) · **中文 (简体)**

<br />

⬇️ [**GeDefense-WP-8.6.2-Open-Core.zip**](https://github.com/visiongaiatechnology/gedefensewp/releases/download/V8.6.2/GeDefense-WP-8.6.2-Open-Core.zip) · [`.sha256`](https://github.com/visiongaiatechnology/gedefensewp/releases/download/V8.6.2/GeDefense-WP-8.6.2-Open-Core.zip.sha256) · [**发布页 `V8.6.2`**](https://github.com/visiongaiatechnology/gedefensewp/releases/tag/V8.6.2) · [**CHANGELOG**](CHANGELOG.md) · [**ARCHITECTURE.md**](ARCHITECTURE.md)

<br />

<img width="1280" alt="GeDefense WP 8.6.2 — 概览 (2K UI 预览)" src="docs/screenshots/01-overview-2k.png" />

<table>
  <tr>
    <td width="50%"><img alt="GeDefense WP 8.6.2 — 19 模块矩阵 (2K UI 预览)" src="docs/screenshots/02-modules-2k.png" /></td>
    <td width="50%"><img alt="GeDefense WP 8.6.2 — Hotfix 8.6.2 加固与完整性 (2K UI 预览)" src="docs/screenshots/03-hardening-862-2k.png" /></td>
  </tr>
</table>

<sub><em>UI 预览 — 原生 2560×1440 (2K QHD) 截取，使用插件真实 CSS 与合成演示数据。</em></sub>

</div>

---

## `8.6.2` 安全热修复亮点（`2026-12-25`）

- **`GF-001`：** 修复命名空间内的 `\VIS_Security::` 限定调用（Nemesis、Gorgon、ThreatIntel）。
- **`GF-002`：** 仅在 `VIS_TRUSTED_PROXY_IPS` 下解析 RFC1918/ULA 客户端 IP，拒绝回环、链路本地及不可信 `X-Forwarded-For`。
- **`GF-003`：** `Morpheus_Shield_DB::is_benign_options_dml()` 仅放行受限的 `_transient_` / `_wc_session_` 清理/更新，拦截危险选项写入、`OR` 注入、堆叠查询及子查询；新增 `wpdb` 自停止保护。
- **`GF-005` / `GF-008`：** 默认开启 `titan_block_rest`，规范化 `wp-json/` 前缀并防御 `%2e%2e` 穿越；显式放行 `visiongaia/v1/titan/csp-report`。
- **`GF-006`：** GitHub Actions 固定不可变 SHA 并设置 `persist-credentials: false`。
- **完整性清单：** 已更新 `VIS_MANIFEST_DIGEST`（`7ab7794fd7f9689a00ce5c3b52aba9ea367d19553825f1b6df2f0b15d91413da`，`28` 个组件）。

## 验证、应急恢复与许可

- 全部 5 套 CLI 回归测试与 `php -l` 均已通过（Exit `0`）。
- **应急关闭：** 在 `wp-config.php` 添加 `define('ZEUS_DISABLE', true);` 或执行 `wp plugin deactivate gedefense-wp`。
- **许可：** `AGPL-3.0-or-later`（[`LICENSE`](LICENSE)）。第三方组件：`jsVectorMap`（MIT）、`iplocate`（CC BY-SA 4.0）、`jdecked/twemoji` v17.0.1（`4,009` 本地 SVG，CC-BY 4.0 / MIT）。
