# DATABASE SCHEMA RECONCILIATION & IMPLEMENTATION APPROVAL

## Inventory Management System — Iconplus

| Atribut | Nilai |
|---|---|
| Document title | Database Schema Reconciliation & Implementation Approval |
| Project | InventoryManagementSystem-Iconplus |
| Phase | 02 — Database Implementation |
| Current task | Schema Finalization Before Migration |
| Version | 0.1 |
| Date | 01 December 2026 |
| Document status | **Draft — Awaiting Schema Approval** |
| Target file | `docs/system-design/04-database-design/01-schema-reconciliation.md` |
| Object of review | Database Design Analysis & ERD Proposal yang telah ditampilkan dan direview dalam percakapan |
| Source design artifacts | Use Case Diagram, Activity Diagram, State Machine Diagram |
| Approval boundary | Belum ada persetujuan final untuk membekukan schema atau memulai migration |

**Pernyataan batasan:** Dokumen ini adalah artefak desain untuk prototype pembelajaran, bukan SOP, kebijakan, spesifikasi resmi, atau representasi sistem PT Indonesia Comnets Plus/PLN Icon Plus. Seluruh keputusan tetap memerlukan persetujuan pengembang/pemilik proyek. Gunakan hanya data dummy/sintetis untuk pengujian dan demo.

**Pernyataan status keputusan:** Status `Accepted`, `Proposed`, `Open`, dan `Deferred` pada dokumen ini mengikuti `docs/03-business-decision-log.md`. Penulisan rekomendasi tidak mengubah status BDL secara otomatis.

---

## Source Documents

| No | Dokumen | Peran |
|---:|---|---|
| 1 | `AGENTS.md` | Batasan kerja, aturan bisnis kritis, kontrol usulan, aturan perubahan |
| 2 | `docs/01-business-requirements-analysis.md` | BRA — kebutuhan bisnis, FR, RULE, matriks peran, acceptance criteria, skenario uji |
| 3 | `docs/02-requirements-traceability-analysis.md` | RTA — traceability, gap, conflict, status decision |
| 4 | `docs/03-business-decision-log.md` | BDL — status resmi D-B01–D-B17 dan D-T01–D-T08 |
| 5 | `docs/04-software-requirements-specification.md` | SRS — spesifikasi FR, data requirements, business rules, AC |
| 6 | `docs/05-srs-review-validation.md` | Audit requirement, `READY WITH CONDITIONS`, AUD-01–AUD-11 |
| 7 | `docs/system-design/01-use-case-diagram/` | Use Case Diagram sebagai baseline design |
| 8 | `docs/system-design/02-activity-diagrams/` | Activity Diagram sebagai baseline design |
| 9 | `docs/system-design/03-state-machine-diagrams/` | State Machine Diagram sebagai baseline design |
| 10 | Migration Laravel bawaan | Sumber struktur `users`, `password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs` |

---

## Legenda

| Simbol | Arti |
|---|---|
| `F0` | Migration Laravel bawaan di `database/migrations/` |
| `BRA §…` | Bagian pada `docs/01-business-requirements-analysis.md` |
| `SRS §…`, `FR-…` | Bagian dan requirement ID pada `docs/04-software-requirements-specification.md` |
| `RULE-…` | Business rule BRA |
| `BDL …` | Status dan keputusan pada `docs/03-business-decision-log.md` |
| `UC/AD/SM` | Artefak Use Case, Activity, dan State Machine |
| `SD-…` | Keputusan/keputusan teknis hasil rancangan database yang masih perlu ditetapkan; bukan requirement BRA baru |
| `GAP` | Informasi belum tersedia di sumber atau keputusan masih terbuka; tidak boleh dianggap sebagai BRA |
| `DECIMAL(18,4)` | Kandidat presisi sementara; final menunggu D-B05 |

---

# A. RECONCILIATION FINDINGS

| No | Temuan | Penjelasan | Status akhir untuk review |
|---:|---|---|---|
| 1 | Jumlah tabel tidak konsisten antar level dokumen | SRS §9 memuat **16 entitas konseptual**. Setelah dipecah ke tabel fisik Laravel, menjadi **20 tabel aplikasi/auth/pivot** termasuk `users`. Jika ditambah 7 tabel framework bawaan Laravel selain `users`, total fisik menjadi **27 tabel**. | Final inventory ada di bagian B. |
| 2 | `INVENTORY_DOCUMENT_ITEM_SERIALS` memang tidak ada di daftar awal | Tabel ini muncul di ERD sebagai jembatan baris dokumen ↔ serial number. Ini **bukan entitas bisnis baru**, melainkan tabel asosiasi teknis turunan dari FR-IN-004, FR-OUT-004, dan SRS §9. | **Dipertahankan** dalam final schema. |
| 3 | `users` tidak boleh dibuat dua kali | Migration bawaan `0001_01_01_000000_create_users_table.php` sudah membuat `users`, `password_reset_tokens`, dan `sessions`. | `users` dipakai sebagai aktor aplikasi. Tidak dibuat tabel `app_users` atau sejenisnya. |
| 4 | Migration bawaan Laravel harus dipertahankan | 3 migration skeleton menghasilkan 8 tabel framework: `users`, `password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`. | Dipertahankan apa adanya. Tidak ditambahkan FK baru ke `sessions.user_id` pada fase ini. |
| 5 | `inventory_document_items.line_no` adalah field teknis, bukan requirement eksplisit | BRA/SRS menyebut dokumen memiliki banyak baris, tetapi tidak menamai field `line_no`. Field ini diperlukan untuk urutan baris yang stabil dan identitas baris unik dalam satu dokumen. | **GAP teknis**. Tetap diusulkan, tetapi ditandai sebagai desain tambahan, bukan requirement BRA. |
| 6 | `inventory_document_items.unit_id` perlu diselaraskan | SRS §9 dan data requirement SRS menyebut baris dokumen memuat “satuan”. Rancangan sebelumnya cenderung mengandalkan `items.unit_id`. | Final mengusulkan `unit_id` pada baris dokumen, dengan validasi agar sesuai `items.unit_id` sampai D-B05 diputus. |
| 7 | `stock_movements.occurred_at` harus eksplisit | RULE-018 mensyaratkan movement memiliki referensi, waktu, aktor. RULE-028 mensyaratkan konsistensi waktu. FR-AUD-001 juga mensyaratkan aktor dan waktu. | Final menambahkan `occurred_at DATETIME(6) NOT NULL`, bukan hanya bergantung pada `created_at`. |
| 8 | Status dokumen tidak boleh menambah `Cancelled` tanpa keputusan | State Machine sudah sengaja tidak membuat transisi `Draft → Cancelled` karena D-B15 masih `Proposed`. | Final hanya memakai `draft`/`posted`. Pembatalan Draft diwakilkan sebagai usulan `deleted_at`, bukan status baru. |
| 9 | Location lock tidak masuk schema | D-B09 `Open`. RULE-023 tidak boleh diimplementasikan diam-diam. | Tidak ada `is_locked`, `locked_at`, `lock_owner_id`, atau tabel lock. |
| 10 | Retensi audit belum masuk schema | D-B16 `Open`. Tidak ada angka retensi final. | `audit_logs` dibuat, tetapi tidak ada `retention_until`, `purge_at`, atau job purge. |
| 11 | Hak posting Warehouse Operator belum diputus | `UD-03` belum selesai. BRA §12 menyebut WO default tidak mem-post. | Schema hanya menyediakan `roles`, `permissions`, dan pivot. Tidak ada grant posting WO. |
| 12 | Konflik PHP dan timezone masih terbuka | `composer.json` masih `^8.2` padahal D-T02 `Accepted` menetapkan PHP 8.3+. `config/app.php` masih UTC padahal D-T01 mengusulkan Asia/Jakarta. | Flag sebagai outstanding. Tidak diubah pada fase ini. |

---

# B. FINAL ENTITY INVENTORY

## B.1 Ringkasan jumlah

| Kategori | Jumlah | Keterangan |
|---|---:|---|
| Entitas konseptual SRS §9 | 16 | User, Role, Permission, Item, Category, Unit, Supplier, Warehouse, Warehouse Location, Stock Document, Stock Document Item, Stock Movement, Stock Balance, Serial Number, Stock Opname, Audit Log |
| Tabel aplikasi non-pivot | 17 | Termasuk `inventory_document_item_serials` sebagai tabel asosiasi transaksi |
| Tabel pivot | 2 | `role_user`, `permission_role` |
| Tabel framework Laravel | 8 | Termasuk `users` yang dipakai bersama aplikasi |
| **Total tabel fisik** | **27** | 20 tabel aplikasi/auth/pivot + 7 tabel framework tambahan |

## B.2 Daftar akhir tabel

| No | Table | Jenis | Source / alasan |
|---:|---|---|---|
| 1 | `users` | Framework + aplikasi | Migration Laravel; aktor transaksi/audit |
| 2 | `password_reset_tokens` | Framework | Migration Laravel |
| 3 | `sessions` | Framework | Migration Laravel |
| 4 | `cache` | Framework | Migration Laravel |
| 5 | `cache_locks` | Framework | Migration Laravel |
| 6 | `jobs` | Framework | Migration Laravel |
| 7 | `job_batches` | Framework | Migration Laravel |
| 8 | `failed_jobs` | Framework | Migration Laravel |
| 9 | `roles` | Aplikasi — auth | BRA §11.1; SRS §9; D-T05 |
| 10 | `permissions` | Aplikasi — auth | BRA §11.1; SRS §9; D-T05 |
| 11 | `role_user` | Pivot | Relasi many-to-many user ↔ role |
| 12 | `permission_role` | Pivot | Relasi many-to-many role ↔ permission |
| 13 | `categories` | Aplikasi — master | FR-MD-001; RULE-002 |
| 14 | `units` | Aplikasi — master | FR-MD-002; D-B05 |
| 15 | `items` | Aplikasi — master | FR-MD-003–005; D-B01/B02/B10 |
| 16 | `suppliers` | Aplikasi — master | FR-MD-006; D-B06 |
| 17 | `warehouses` | Aplikasi — master warehouse | FR-WH-001; D-B04 |
| 18 | `locations` | Aplikasi — master warehouse | FR-WH-002; D-B04; self-reference parent |
| 19 | `serial_numbers` | Aplikasi — serial master | FR-MD-004, FR-IN-004, FR-OUT-004; D-B03 |
| 20 | `inventory_documents` | Aplikasi — transaksi | BRA §11.2; FR-IN/OUT/TRF; D-B07/B08/B14/B15 |
| 21 | `inventory_document_items` | Aplikasi — transaksi | BRA §11.2; SRS §9 |
| 22 | `inventory_document_item_serials` | Aplikasi — asosiasi transaksi | FR-IN-004/FR-OUT-004; ERD reconciliation |
| 23 | `stock_movements` | Aplikasi — ledger | BRA §11.4; RULE-018/027; FR-AUD-004 |
| 24 | `stock_balances` | Aplikasi — projection | BRA §11.4; RULE-014/019 |
| 25 | `stock_opname_sessions` | Aplikasi — opname | FR-OPN-001/002; D-B09 Open |
| 26 | `stock_opname_details` | Aplikasi — opname | FR-OPN-003–005; RULE-021/022 |
| 27 | `audit_logs` | Aplikasi — audit | FR-AUD-001; D-B16 Open |

---

# C. RECONCILIATION FIELD PRIORITAS

| Objek | ERD | Data Dictionary | Table Specification | Keputusan akhir untuk review |
|---|---|---|---|---|
| `inventory_document_items.line_no` | Hadir sebagai identitas urutan baris | Tidak konsisten di rancangan awal | Tidak selalu dicantumkan | **Ditambahkan**, ditandai `SD / technical field`, bukan requirement BRA. |
| `inventory_document_items.unit_id` | Baris dokumen memiliki satuan | SRS §9 menyebut “satuan” pada baris | Sering hanya mengandalkan `items.unit_id` | **Ditambahkan** agar sesuai SRS §9; validasi kesesuaian dengan `items.unit_id`. |
| `stock_movements.occurred_at` | Movement memuat waktu | Waktu sebelumnya bisa hanya lewat `created_at` | Belum eksplisit | **Ditambahkan** sebagai waktu kejadian ledger. |
| `inventory_document_item_serials` | Ada di ERD | Tidak ada di daftar awal | Perlu distandardisasi | **Diterima sebagai tabel asosiasi transaksi**. |
| `users` + migration Laravel | Existing framework table | Sudah jelas di migration | Harus dipertahankan | **Tanpa perubahan**, tidak ada second users table. |

Catatan koreksi label: rujukan `SD-02` yang dipakai pada baris `inventory_document_items.unit_id` di bagian data dictionary harus dibaca sebagai **field reconciliasi `unit_id`**, bukan `SD-02` pada daftar outstanding. `SD-02` tetap berarti keunikan `material_number`.

---

# D. FINAL ERD

```mermaid
erDiagram
    USERS ||--o{ INVENTORY_DOCUMENTS : "created_by"
    USERS ||--o{ INVENTORY_DOCUMENTS : "posted_by"
    USERS ||--o{ STOCK_MOVEMENTS : "actor_id"
    USERS ||--o{ STOCK_OPNAME_SESSIONS : "created_by"
    USERS ||--o{ STOCK_OPNAME_SESSIONS : "posted_by"
    USERS ||--o{ STOCK_OPNAME_DETAILS : "counted_by"
    USERS ||--o{ AUDIT_LOGS : "actor_id"

    ROLES ||--o{ ROLE_USER : ""
    USERS ||--o{ ROLE_USER : ""
    PERMISSIONS ||--o{ PERMISSION_ROLE : ""
    ROLES ||--o{ PERMISSION_ROLE : ""

    CATEGORIES ||--o{ ITEMS : ""
    UNITS ||--o{ ITEMS : ""
    UNITS ||--o{ INVENTORY_DOCUMENT_ITEMS : "unit_id"

    SUPPLIERS ||--o{ INVENTORY_DOCUMENTS : "nullable supplier_id"

    WAREHOUSES ||--o{ LOCATIONS : ""
    LOCATIONS ||--o{ LOCATIONS : "parent_id"
    ITEMS ||--o{ SERIAL_NUMBERS : ""
    LOCATIONS ||--o{ SERIAL_NUMBERS : "current location"

    INVENTORY_DOCUMENTS ||--o{ INVENTORY_DOCUMENTS : "corrects_document_id"
    INVENTORY_DOCUMENTS ||--|{ INVENTORY_DOCUMENT_ITEMS : ""
    ITEMS ||--o{ INVENTORY_DOCUMENT_ITEMS : ""
    LOCATIONS ||--o{ INVENTORY_DOCUMENT_ITEMS : "source_location_id"
    LOCATIONS ||--o{ INVENTORY_DOCUMENT_ITEMS : "destination_location_id"

    INVENTORY_DOCUMENT_ITEMS ||--o{ INVENTORY_DOCUMENT_ITEM_SERIALS : ""
    SERIAL_NUMBERS ||--o{ INVENTORY_DOCUMENT_ITEM_SERIALS : ""

    INVENTORY_DOCUMENTS ||--o{ STOCK_MOVEMENTS : "document_id"
    STOCK_OPNAME_SESSIONS ||--o{ STOCK_MOVEMENTS : "opname_session_id"
    ITEMS ||--o{ STOCK_MOVEMENTS : ""
    LOCATIONS ||--o{ STOCK_MOVEMENTS : ""
    SERIAL_NUMBERS ||--o{ STOCK_MOVEMENTS : "nullable serial_number_id"

    ITEMS ||--o{ STOCK_BALANCES : ""
    LOCATIONS ||--o{ STOCK_BALANCES : ""
    STOCK_MOVEMENTS ||--o{ STOCK_BALANCES : "nullable last_movement_id"

    STOCK_OPNAME_SESSIONS ||--|{ STOCK_OPNAME_DETAILS : ""
    ITEMS ||--o{ STOCK_OPNAME_DETAILS : ""
    SERIAL_NUMBERS ||--o{ STOCK_OPNAME_DETAILS : "nullable serial_number_id"

    INVENTORY_DOCUMENTS ||--o{ AUDIT_LOGS : "nullable document_id"
```

Catatan: tabel framework selain `users` tidak digambar agar ERD tetap fokus pada domain inventory.

---

# E. FINAL TABLE SPECIFICATION

## E.1 Framework Laravel — dipertahankan apa adanya

| Table | PK | FK | Unique | Index | Constraint penting | Source |
|---|---|---|---|---|---|---|
| `users` | `id` | — | `email` | — | Laravel default | F0 |
| `password_reset_tokens` | `email` | — | — | — | Laravel default | F0 |
| `sessions` | `id` | `user_id` hanya index, bukan FK di skeleton | — | `user_id`, `last_activity` | Laravel default | F0 |
| `cache` | `key` | — | — | — | Laravel default | F0 |
| `cache_locks` | `key` | — | — | — | Laravel default | F0 |
| `jobs` | `id` | — | — | `queue` | Laravel default | F0 |
| `job_batches` | `id` | — | — | — | Laravel default | F0 |
| `failed_jobs` | `id` | — | `uuid` | — | `failed_at DEFAULT CURRENT_TIMESTAMP` | F0 |

## E.2 Auth, master, transaksi, opname, audit

| Table | PK | FK | Unique | Index | Constraint penting | Source / status |
|---|---|---|---|---|---|---|
| `roles` | `id` | — | `name` | — | role name unik | SRS §9; D-T05 Proposed |
| `permissions` | `id` | — | `name` | — | permission name unik | SRS §9; D-T05 Proposed |
| `role_user` | `(role_id,user_id)` | `role_id`, `user_id` | composite PK | `user_id`, `role_id` | pivot | SD; D-T05 |
| `permission_role` | `(permission_id,role_id)` | `permission_id`, `role_id` | composite PK | `role_id`, `permission_id` | pivot | SD; D-T05 |
| `categories` | `id` | — | `code` | — | `is_active` | FR-MD-001; RULE-002 |
| `units` | `id` | — | `code` | — | `precision` GAP D-B05 | FR-MD-002 |
| `items` | `id` | `category_id`, `unit_id` | `item_code`, `material_number` | `category_id`, `unit_id` | `tracking_type`, `minimum_stock`, `is_active` | D-B01/B02/B05/B10 Proposed |
| `suppliers` | `id` | — | `code` | — | `is_active`; opsional di inbound | FR-MD-006; D-B06 |
| `warehouses` | `id` | — | `code` | — | `is_active` | FR-WH-001 |
| `locations` | `id` | `warehouse_id`, `parent_id` | **GAP SD-03** | `(warehouse_id,parent_id,code)` kandidat | self-reference; `is_active` | FR-WH-002; D-B04 |
| `serial_numbers` | `id` | `item_id`, `location_id` | `serial_number` global kandidat | `item_id`, `location_id` | status domain GAP | D-B03 Proposed |
| `inventory_documents` | `id` | `created_by`, `posted_by`, `supplier_id`, `corrects_document_id` | `document_number` | `document_type`, `status`, `document_date`, `created_by`, `corrects_document_id` | hanya `draft`/`posted`; posted immutable; `deleted_at` untuk cancel Draft usulan | RULE-024/012/025; D-B07/B08/B14/B15 |
| `inventory_document_items` | `id` | `document_id`, `item_id`, `unit_id`, `source_location_id`, `destination_location_id` | `(document_id,line_no)` | `item_id`, `unit_id`, lokasi | `quantity > 0`; `source != destination` untuk transfer lewat app | SRS §9; SD field reconciliation |
| `inventory_document_item_serials` | `id` | `document_item_id`, `serial_number_id` | `(document_item_id,serial_number_id)` | `serial_number_id` | asosiasi serial per baris | ERD reconciliation |
| `stock_movements` | `id` | `item_id`, `location_id`, `document_id`, `opname_session_id`, `serial_number_id`, `actor_id` | — | `(item_id,location_id,occurred_at)`, `document_id`, `actor_id` | append-only; `quantity_delta <> 0`; tepat satu referensi `document_id`/`opname_session_id` | RULE-018/027/028 |
| `stock_balances` | `id` | `item_id`, `location_id`, `last_movement_id` | `(item_id,location_id)` | `item_id`, `location_id` | `quantity_on_hand >= 0`; projection ledger | RULE-014/019 |
| `stock_opname_sessions` | `id` | `location_id`, `created_by`, `posted_by` | `session_number` | `location_id`, `status`, `snapshot_at` | hanya `draft`/`posted`; tanpa lock | FR-OPN-001; D-B09 Open |
| `stock_opname_details` | `id` | `session_id`, `item_id`, `serial_number_id`, `counted_by` | `(session_id,item_id,serial_number_id)` GAP SD-12 | `session_id`, `item_id`, `serial_number_id` | `variance = counted - snapshot`; reason required saat adjustment | RULE-021/022 |
| `audit_logs` | `id` | `actor_id`, `document_id` opsional | — | `(auditable_type,auditable_id)`, `actor_id`, `action`, `occurred_at` | tanpa retensi; metadata tanpa password/token | FR-AUD-001; D-B16 Open; SD-14 GAP |

---

# F. FINAL DATA DICTIONARY

## F.1 Framework Laravel

| Table | Column | Type | Null | Default | PK/FK | Unique | Index | Constraint | Source |
|---|---|---|---|---|---|---|---|---|---|
| `users` | `id` | BIGINT UNSIGNED | NO | auto increment | PK | — | — | — | F0 |
| `users` | `name` | VARCHAR(255) | NO | — | — | — | — | — | F0 |
| `users` | `email` | VARCHAR(255) | NO | — | — | YES | — | — | F0 |
| `users` | `email_verified_at` | TIMESTAMP | YES | NULL | — | — | — | — | F0 |
| `users` | `password` | VARCHAR(255) | NO | — | — | — | — | hash Laravel | F0; NFR-SEC-001 |
| `users` | `remember_token` | VARCHAR(100) | YES | NULL | — | — | — | — | F0 |
| `users` | `created_at` | TIMESTAMP | YES | NULL | — | — | — | — | F0 |
| `users` | `updated_at` | TIMESTAMP | YES | NULL | — | — | — | — | F0 |
| `password_reset_tokens` | `email` | VARCHAR(255) | NO | — | PK | — | — | — | F0 |
| `password_reset_tokens` | `token` | VARCHAR(255) | NO | — | — | — | — | — | F0 |
| `password_reset_tokens` | `created_at` | TIMESTAMP | YES | NULL | — | — | — | — | F0 |
| `sessions` | `id` | VARCHAR(255) | NO | — | PK | — | — | — | F0 |
| `sessions` | `user_id` | BIGINT UNSIGNED | YES | NULL | index only, bukan FK | — | YES | — | F0 |
| `sessions` | `ip_address` | VARCHAR(45) | YES | NULL | — | — | — | — | F0 |
| `sessions` | `user_agent` | TEXT | YES | NULL | — | — | — | — | F0 |
| `sessions` | `payload` | LONGTEXT | NO | — | — | — | — | — | F0 |
| `sessions` | `last_activity` | INT | NO | — | — | — | YES | — | F0 |
| `cache` | `key` | VARCHAR(255) | NO | — | PK | — | — | — | F0 |
| `cache` | `value` | MEDIUMTEXT | NO | — | — | — | — | — | F0 |
| `cache` | `expiration` | INT | NO | — | — | — | — | — | F0 |
| `cache_locks` | `key` | VARCHAR(255) | NO | — | PK | — | — | — | F0 |
| `cache_locks` | `owner` | VARCHAR(255) | NO | — | — | — | — | — | F0 |
| `cache_locks` | `expiration` | INT | NO | — | — | — | — | — | F0 |
| `jobs` | `id` | BIGINT UNSIGNED | NO | auto increment | PK | — | — | — | F0 |
| `jobs` | `queue` | VARCHAR(255) | NO | — | — | — | YES | — | F0 |
| `jobs` | `payload` | LONGTEXT | NO | — | — | — | — | — | F0 |
| `jobs` | `attempts` | TINYINT UNSIGNED | NO | — | — | — | — | — | F0 |
| `jobs` | `reserved_at` | INT UNSIGNED | YES | NULL | — | — | — | — | F0 |
| `jobs` | `available_at` | INT UNSIGNED | NO | — | — | — | — | — | F0 |
| `jobs` | `created_at` | INT UNSIGNED | NO | — | — | — | — | — | F0 |
| `job_batches` | `id` | VARCHAR(255) | NO | — | PK | — | — | — | F0 |
| `job_batches` | `name` | VARCHAR(255) | NO | — | — | — | — | — | F0 |
| `job_batches` | `total_jobs` | INT | NO | — | — | — | — | — | F0 |
| `job_batches` | `pending_jobs` | INT | NO | — | — | — | — | — | F0 |
| `job_batches` | `failed_jobs` | INT | NO | — | — | — | — | — | F0 |
| `job_batches` | `failed_job_ids` | LONGTEXT | NO | — | — | — | — | — | F0 |
| `job_batches` | `options` | MEDIUMTEXT | YES | NULL | — | — | — | — | F0 |
| `job_batches` | `cancelled_at` | INT | YES | NULL | — | — | — | — | F0 |
| `job_batches` | `created_at` | INT | NO | — | — | — | — | — | F0 |
| `job_batches` | `finished_at` | INT | YES | NULL | — | — | — | — | F0 |
| `failed_jobs` | `id` | BIGINT UNSIGNED | NO | auto increment | PK | — | — | — | F0 |
| `failed_jobs` | `uuid` | VARCHAR(255) | NO | — | — | YES | — | — | F0 |
| `failed_jobs` | `connection` | TEXT | NO | — | — | — | — | — | F0 |
| `failed_jobs` | `queue` | TEXT | NO | — | — | — | — | — | F0 |
| `failed_jobs` | `payload` | LONGTEXT | NO | — | — | — | — | — | F0 |
| `failed_jobs` | `exception` | LONGTEXT | NO | — | — | — | — | — | F0 |
| `failed_jobs` | `failed_at` | TIMESTAMP | NO | CURRENT_TIMESTAMP | — | — | — | — | F0 |

## F.2 Auth / RBAC

| Table | Column | Type | Null | Default | PK/FK | Unique | Index | Constraint | Source |
|---|---|---|---|---|---|---|---|---|---|
| `roles` | `id` | BIGINT UNSIGNED | NO | auto increment | PK | — | — | — | SRS §9; D-T05 |
| `roles` | `name` | VARCHAR(100) | NO | — | — | YES | — | System Admin, Inventory Admin, Warehouse Operator, Manager/Viewer sebagai kandidat | BRA §12; UC |
| `roles` | `created_at` | TIMESTAMP | YES | NULL | — | — | — | — | Laravel convention |
| `roles` | `updated_at` | TIMESTAMP | YES | NULL | — | — | — | — | Laravel convention |
| `permissions` | `id` | BIGINT UNSIGNED | NO | auto increment | PK | — | — | — | SRS §9; D-T05 |
| `permissions` | `name` | VARCHAR(100) | NO | — | — | YES | — | nama aksi, misalnya `post.inbound` masih usulan | D-B07; D-T05 |
| `permissions` | `created_at` | TIMESTAMP | YES | NULL | — | — | — | — | Laravel convention |
| `permissions` | `updated_at` | TIMESTAMP | YES | NULL | — | — | — | — | Laravel convention |
| `role_user` | `role_id` | BIGINT UNSIGNED | NO | — | PK, FK → `roles.id` | composite | — | — | SD; D-T05 |
| `role_user` | `user_id` | BIGINT UNSIGNED | NO | — | PK, FK → `users.id` | composite | YES | — | SD; D-T05 |
| `permission_role` | `permission_id` | BIGINT UNSIGNED | NO | — | PK, FK → `permissions.id` | composite | — | — | SD; D-T05 |
| `permission_role` | `role_id` | BIGINT UNSIGNED | NO | — | PK, FK → `roles.id` | composite | YES | — | SD; D-T05 |

## F.3 Master data

| Table | Column | Type | Null | Default | PK/FK | Unique | Index | Constraint | Source |
|---|---|---|---|---|---|---|---|---|---|
| `categories` | `id` | BIGINT UNSIGNED | NO | auto increment | PK | — | — | — | FR-MD-001 |
| `categories` | `code` | VARCHAR(50) | NO | — | — | YES | — | kode unik | RULE-002; FR-MD-001 |
| `categories` | `name` | VARCHAR(150) | NO | — | — | — | — | wajib | FR-MD-001 |
| `categories` | `description` | VARCHAR(255) | YES | NULL | — | — | — | — | FR-MD-001 |
| `categories` | `is_active` | BOOLEAN | NO | TRUE | — | — | — | deaktivasi tanpa hapus histori | RULE-003; FR-WH-003 |
| `categories` | `created_at` | TIMESTAMP | YES | NULL | — | — | — | — | Laravel convention |
| `categories` | `updated_at` | TIMESTAMP | YES | NULL | — | — | — | — | Laravel convention |
| `units` | `id` | BIGINT UNSIGNED | NO | auto increment | PK | — | — | — | FR-MD-002 |
| `units` | `code` | VARCHAR(20) | NO | — | — | YES | — | kode unik | RULE-002; FR-MD-002 |
| `units` | `name` | VARCHAR(100) | NO | — | — | — | — | wajib | FR-MD-002 |
| `units` | `precision` | TINYINT UNSIGNED | NO | **GAP** | — | — | — | menunggu D-B05; jangan pakai angka arbitrer | FR-MD-002; D-B05 |
| `units` | `is_active` | BOOLEAN | NO | TRUE | — | — | — | — | RULE-003 |
| `units` | `created_at` | TIMESTAMP | YES | NULL | — | — | — | — | Laravel convention |
| `units` | `updated_at` | TIMESTAMP | YES | NULL | — | — | — | — | Laravel convention |
| `items` | `id` | BIGINT UNSIGNED | NO | auto increment | PK | — | — | — | FR-MD-003 |
| `items` | `item_code` | VARCHAR(50) | NO | — | — | YES | — | kode internal unik | RULE-001; D-B01 Proposed |
| `items` | `material_number` | VARCHAR(50) | NO | — | — | YES | — | material number eksternal unik | SRS §9; D-B01 Proposed |
| `items` | `name` | VARCHAR(200) | NO | — | — | — | — | wajib | FR-MD-003 |
| `items` | `description` | TEXT | YES | NULL | — | — | — | — | FR-MD-003 |
| `items` | `category_id` | BIGINT UNSIGNED | NO | — | FK → `categories.id` | — | YES | kategori aktif saat transaksi | FR-MD-003; RULE-003 |
| `items` | `unit_id` | BIGINT UNSIGNED | NO | — | FK → `units.id` | — | YES | satuan utama item | FR-MD-002/003 |
| `items` | `tracking_type` | VARCHAR(30) | NO | `'non_serialized'` | — | — | — | domain kandidat: `serialized`, `non_serialized` | FR-MD-004; D-B02 Proposed |
| `items` | `minimum_stock` | DECIMAL(18,4) | NO | `0.0000` | — | — | — | skala menunggu D-B05; minimum per item D-B10 | FR-MD-005; D-B10 |
| `items` | `is_active` | BOOLEAN | NO | TRUE | — | — | — | barang nonaktif tidak dipakai transaksi baru | RULE-003; FR-WH-003 |
| `items` | `created_at` | TIMESTAMP | YES | NULL | — | — | — | — | Laravel convention |
| `items` | `updated_at` | TIMESTAMP | YES | NULL | — | — | — | — | Laravel convention |
| `suppliers` | `id` | BIGINT UNSIGNED | NO | auto increment | PK | — | — | — | FR-MD-006 |
| `suppliers` | `code` | VARCHAR(50) | NO | — | — | YES | — | kode unik | RULE-002; FR-MD-006 |
| `suppliers` | `name` | VARCHAR(150) | NO | — | — | — | — | wajib | FR-MD-006 |
| `suppliers` | `contact` | VARCHAR(255) | YES | NULL | — | — | — | field kontak belum dipecah detailnya | FR-MD-006 |
| `suppliers` | `is_active` | BOOLEAN | NO | TRUE | — | — | — | supplier nonaktif tidak dipilih | RULE-003; FR-MD-006 |
| `suppliers` | `created_at` | TIMESTAMP | YES | NULL | — | — | — | — | Laravel convention |
| `suppliers` | `updated_at` | TIMESTAMP | YES | NULL | — | — | — | — | Laravel convention |
| `warehouses` | `id` | BIGINT UNSIGNED | NO | auto increment | PK | — | — | — | FR-WH-001 |
| `warehouses` | `code` | VARCHAR(50) | NO | — | — | YES | — | kode unik | RULE-002; FR-WH-001 |
| `warehouses` | `name` | VARCHAR(150) | NO | — | — | — | — | wajib | FR-WH-001 |
| `warehouses` | `address` | TEXT | YES | NULL | — | — | — | alamat/deskripsi | FR-WH-001 |
| `warehouses` | `is_active` | BOOLEAN | NO | TRUE | — | — | — | — | RULE-003 |
| `warehouses` | `created_at` | TIMESTAMP | YES | NULL | — | — | — | — | Laravel convention |
| `warehouses` | `updated_at` | TIMESTAMP | YES | NULL | — | — | — | — | Laravel convention |
| `locations` | `id` | BIGINT UNSIGNED | NO | auto increment | PK | — | — | — | FR-WH-002 |
| `locations` | `warehouse_id` | BIGINT UNSIGNED | NO | — | FK → `warehouses.id` | — | YES | — | FR-WH-001/002 |
| `locations` | `parent_id` | BIGINT UNSIGNED | YES | NULL | FK → `locations.id` | — | YES | self-reference; parent valid | D-B04 Proposed |
| `locations` | `code` | VARCHAR(50) | NO | — | — | **GAP SD-03** | kandidat `(warehouse_id,code)` | scope unik belum final | RULE-002; FR-WH-002 |
| `locations` | `name` | VARCHAR(150) | NO | — | — | — | — | wajib | FR-WH-002 |
| `locations` | `type` | VARCHAR(30) | NO | — | — | — | — | kandidat: `area`, `rack`, `level`; Bin future | D-B04 Proposed |
| `locations` | `is_active` | BOOLEAN | NO | TRUE | — | — | — | lokasi nonaktif ditolak untuk transaksi baru | RULE-003 |
| `locations` | `created_at` | TIMESTAMP | YES | NULL | — | — | — | — | Laravel convention |
| `locations` | `updated_at` | TIMESTAMP | YES | NULL | — | — | — | — | Laravel convention |
| `serial_numbers` | `id` | BIGINT UNSIGNED | NO | auto increment | PK | — | — | — | SRS §9 |
| `serial_numbers` | `item_id` | BIGINT UNSIGNED | NO | — | FK → `items.id` | — | YES | item harus serialized | FR-MD-004 |
| `serial_numbers` | `serial_number` | VARCHAR(100) | NO | — | — | YES kandidat global | — | serial unik global menunggu D-B03 | RULE-009; D-B03 Proposed |
| `serial_numbers` | `status` | VARCHAR(30) | NO | `'available'` | — | — | — | domain status **GAP** | SRS §9; RULE-007 |
| `serial_numbers` | `location_id` | BIGINT UNSIGNED | YES | NULL | FK → `locations.id` | — | YES | satu status/lokasi aktif | RULE-007; SRS §9 |
| `serial_numbers` | `created_at` | TIMESTAMP | YES | NULL | — | — | — | — | Laravel convention |
| `serial_numbers` | `updated_at` | TIMESTAMP | YES | NULL | — | — | — | — | Laravel convention |

## F.4 Dokumen transaksi

| Table | Column | Type | Null | Default | PK/FK | Unique | Index | Constraint | Source |
|---|---|---|---|---|---|---|---|---|---|
| `inventory_documents` | `id` | BIGINT UNSIGNED | NO | auto increment | PK | — | — | — | BRA §11.2 |
| `inventory_documents` | `document_number` | VARCHAR(50) | NO | — | — | YES | — | nomor unik, tidak dipakai ulang | RULE-024 |
| `inventory_documents` | `document_type` | VARCHAR(30) | NO | — | — | — | YES | domain kandidat: `inbound`, `outbound`, `transfer`, `opening_balance`, `adjustment`, `reversal`; **GAP** | D-B08/B14 |
| `inventory_documents` | `document_date` | DATE | NO | — | — | — | YES | tanggal dokumen | FR-IN-001, FR-OUT-001, FR-TRF-001 |
| `inventory_documents` | `status` | ENUM('draft','posted') | NO | `'draft'` | — | — | YES | tidak ada status `Cancelled` | RULE-010; D-B07; SM |
| `inventory_documents` | `created_by` | BIGINT UNSIGNED | NO | — | FK → `users.id` | — | YES | aktor pembuat | FR-AUD-001 |
| `inventory_documents` | `posted_by` | BIGINT UNSIGNED | YES | NULL | FK → `users.id` | — | — | wajib saat `posted` via app/CHECK | RULE-011/018 |
| `inventory_documents` | `posted_at` | DATETIME(6) | YES | NULL | — | — | — | wajib saat `posted` via app/CHECK | RULE-018/028 |
| `inventory_documents` | `supplier_id` | BIGINT UNSIGNED | YES | NULL | FK → `suppliers.id` | — | YES | supplier opsional inbound | D-B06 Proposed |
| `inventory_documents` | `reference` | VARCHAR(255) | YES | NULL | — | — | — | referensi sumber inbound | FR-IN-006 |
| `inventory_documents` | `notes` | TEXT | YES | NULL | — | — | — | catatan/alasan ringkas; tujuan outbound perlu dipetakan eksplisit | BRA §11.2; FR-OUT-006 |
| `inventory_documents` | `corrects_document_id` | BIGINT UNSIGNED | YES | NULL | FK → `inventory_documents.id` | — | YES | koreksi merujuk dokumen awal | RULE-026; D-B08 |
| `inventory_documents` | `correction_reason` | TEXT | YES | NULL | — | — | — | wajib untuk koreksi via app | RULE-026; FR-AUD-003 |
| `inventory_documents` | `deleted_at` | DATETIME(6) | YES | NULL | — | — | — | cancel Draft usulan; bukan status baru | D-B15 Proposed; SD-08 |
| `inventory_documents` | `created_at` | TIMESTAMP | YES | NULL | — | — | — | — | Laravel convention |
| `inventory_documents` | `updated_at` | TIMESTAMP | YES | NULL | — | — | — | — | Laravel convention |
| `inventory_document_items` | `id` | BIGINT UNSIGNED | NO | auto increment | PK | — | — | — | SRS §9 |
| `inventory_document_items` | `document_id` | BIGINT UNSIGNED | NO | — | FK → `inventory_documents.id` | — | YES | gunakan `RESTRICT`, bukan cascade | BRA §11.3 |
| `inventory_document_items` | `line_no` | INT UNSIGNED | NO | — | — | `(document_id,line_no)` | — | field teknis urutan baris; **GAP technical** | SD; BRA §11.3 hanya “banyak baris” |
| `inventory_document_items` | `item_id` | BIGINT UNSIGNED | NO | — | FK → `items.id` | — | YES | item aktif saat transaksi baru | RULE-003 |
| `inventory_document_items` | `unit_id` | BIGINT UNSIGNED | NO | — | FK → `units.id` | — | YES | satuan pada baris; validasi sesuai `items.unit_id` | SRS §9; field reconciliation |
| `inventory_document_items` | `source_location_id` | BIGINT UNSIGNED | YES | NULL | FK → `locations.id` | — | YES | outbound/transfer | SRS §9 |
| `inventory_document_items` | `destination_location_id` | BIGINT UNSIGNED | YES | NULL | FK → `locations.id` | — | YES | inbound/transfer | SRS §9 |
| `inventory_document_items` | `quantity` | DECIMAL(18,4) | NO | — | — | — | — | `> 0`; serialized harus bulat via app | RULE-004/005/008 |
| `inventory_document_items` | `notes` | TEXT | YES | NULL | — | — | — | — | BRA §11.2 |
| `inventory_document_items` | `created_at` | TIMESTAMP | YES | NULL | — | — | — | — | Laravel convention |
| `inventory_document_items` | `updated_at` | TIMESTAMP | YES | NULL | — | — | — | — | Laravel convention |
| `inventory_document_item_serials` | `id` | BIGINT UNSIGNED | NO | auto increment | PK | — | — | — | ERD reconciliation |
| `inventory_document_item_serials` | `document_item_id` | BIGINT UNSIGNED | NO | — | FK → `inventory_document_items.id` | — | YES | — | FR-IN-004, FR-OUT-004 |
| `inventory_document_item_serials` | `serial_number_id` | BIGINT UNSIGNED | NO | — | FK → `serial_numbers.id` | — | YES | kombinasi unik per baris | RULE-007–009 |
| `inventory_document_item_serials` | `created_at` | TIMESTAMP | YES | NULL | — | — | — | — | Laravel convention |
| `inventory_document_item_serials` | `updated_at` | TIMESTAMP | YES | NULL | — | — | — | — | Laravel convention |

## F.5 Ledger, saldo, opname, audit

| Table | Column | Type | Null | Default | PK/FK | Unique | Index | Constraint | Source |
|---|---|---|---|---|---|---|---|---|---|
| `stock_movements` | `id` | BIGINT UNSIGNED | NO | auto increment | PK | — | — | append-only | SRS §9 |
| `stock_movements` | `item_id` | BIGINT UNSIGNED | NO | — | FK → `items.id` | — | YES | — | RULE-018 |
| `stock_movements` | `location_id` | BIGINT UNSIGNED | NO | — | FK → `locations.id` | — | YES | — | RULE-018 |
| `stock_movements` | `quantity_delta` | DECIMAL(18,4) | NO | — | — | — | — | `<> 0`; positif masuk, negatif keluar | BRA §11.4; RULE-013–015 |
| `stock_movements` | `movement_type` | VARCHAR(30) | NO | — | — | — | YES | domain kandidat: `INBOUND`, `OUTBOUND`, `TRANSFER_OUT`, `TRANSFER_IN`, `OPNAME_ADJUSTMENT`, `OPENING_BALANCE`, `REVERSAL`, `ADJUSTMENT`; **GAP** | SRS §9; FR-IN/OUT/TRF/OPN/AUD |
| `stock_movements` | `document_id` | BIGINT UNSIGNED | YES | NULL | FK → `inventory_documents.id` | — | YES | referensi dokumen; opsional untuk opname | RULE-018 |
| `stock_movements` | `opname_session_id` | BIGINT UNSIGNED | YES | NULL | FK → `stock_opname_sessions.id` | — | YES | referensi sesi opname | FR-OPN-006 |
| `stock_movements` | `serial_number_id` | BIGINT UNSIGNED | YES | NULL | FK → `serial_numbers.id` | — | YES | granularity serial **GAP SD-04** | RULE-007 |
| `stock_movements` | `occurred_at` | DATETIME(6) | NO | CURRENT_TIMESTAMP(6) | — | — | YES | waktu kejadian ledger, bukan hanya `created_at` | RULE-018/028; FR-AUD-001 |
| `stock_movements` | `actor_id` | BIGINT UNSIGNED | NO | — | FK → `users.id` | — | YES | aktor perubahan stok | RULE-018; FR-AUD-001 |
| `stock_movements` | `created_at` | TIMESTAMP | YES | NULL | — | — | — | tidak ada `updated_at` karena append-only | Laravel convention + SD |
| `stock_balances` | `id` | BIGINT UNSIGNED | NO | auto increment | PK | — | — | — | SRS §9 |
| `stock_balances` | `item_id` | BIGINT UNSIGNED | NO | — | FK → `items.id` | `(item_id,location_id)` | YES | — | BRA §11.4 |
| `stock_balances` | `location_id` | BIGINT UNSIGNED | NO | — | FK → `locations.id` | `(item_id,location_id)` | YES | — | BRA §11.4 |
| `stock_balances` | `quantity_on_hand` | DECIMAL(18,4) | NO | `0.0000` | — | — | — | `>= 0` CHECK; tidak diedit manual | RULE-014/019 |
| `stock_balances` | `last_movement_id` | BIGINT UNSIGNED | YES | NULL | FK → `stock_movements.id` | — | — | penunjuk rekonsiliasi, bukan sumber kebenaran | SD |
| `stock_balances` | `created_at` | TIMESTAMP | YES | NULL | — | — | — | — | Laravel convention |
| `stock_balances` | `updated_at` | TIMESTAMP | YES | NULL | — | — | — | — | Laravel convention |
| `stock_opname_sessions` | `id` | BIGINT UNSIGNED | NO | auto increment | PK | — | — | — | FR-OPN-001 |
| `stock_opname_sessions` | `session_number` | VARCHAR(50) | NO | — | — | YES | — | nomor sesi unik | RULE-024; FR-OPN-001 |
| `stock_opname_sessions` | `location_id` | BIGINT UNSIGNED | NO | — | FK → `locations.id` | — | YES | lokasi aktif | FR-OPN-001 |
| `stock_opname_sessions` | `snapshot_at` | DATETIME(6) | NO | — | — | — | YES | snapshot diambil sekali | FR-OPN-002 |
| `stock_opname_sessions` | `status` | ENUM('draft','posted') | NO | `'draft'` | — | — | YES | tidak ada `Locked` karena D-B09 Open | SM; D-B09 |
| `stock_opname_sessions` | `created_by` | BIGINT UNSIGNED | NO | — | FK → `users.id` | — | — | — | FR-OPN-001 |
| `stock_opname_sessions` | `posted_by` | BIGINT UNSIGNED | YES | NULL | FK → `users.id` | — | — | wajib saat posted | RULE-022 |
| `stock_opname_sessions` | `posted_at` | DATETIME(6) | YES | NULL | — | — | — | wajib saat posted | RULE-022/028 |
| `stock_opname_sessions` | `notes` | TEXT | YES | NULL | — | — | — | — | BRA §11.2 |
| `stock_opname_sessions` | `created_at` | TIMESTAMP | YES | NULL | — | — | — | — | Laravel convention |
| `stock_opname_sessions` | `updated_at` | TIMESTAMP | YES | NULL | — | — | — | — | Laravel convention |
| `stock_opname_details` | `id` | BIGINT UNSIGNED | NO | auto increment | PK | — | — | — | FR-OPN-003 |
| `stock_opname_details` | `session_id` | BIGINT UNSIGNED | NO | — | FK → `stock_opname_sessions.id` | — | YES | — | FR-OPN-001 |
| `stock_opname_details` | `item_id` | BIGINT UNSIGNED | NO | — | FK → `items.id` | — | YES | — | FR-OPN-003 |
| `stock_opname_details` | `serial_number_id` | BIGINT UNSIGNED | YES | NULL | FK → `serial_numbers.id` | — | YES | serial opname belum final | SD-12 |
| `stock_opname_details` | `snapshot_quantity` | DECIMAL(18,4) | NO | — | — | — | — | snapshot stabil | RULE-021; FR-OPN-002 |
| `stock_opname_details` | `counted_quantity` | DECIMAL(18,4) | NO | — | — | — | — | kuantitas fisik | FR-OPN-003 |
| `stock_opname_details` | `variance` | DECIMAL(18,4) | NO | — | — | — | — | `= counted_quantity - snapshot_quantity` | RULE-021; FR-OPN-004 |
| `stock_opname_details` | `reason` | TEXT | YES | NULL | — | — | — | wajib saat penyesuaian via app | RULE-022; FR-OPN-005 |
| `stock_opname_details` | `counted_by` | BIGINT UNSIGNED | YES | NULL | FK → `users.id` | — | — | WO mengisi hitung fisik | BRA §12; FR-OPN-003 |
| `stock_opname_details` | `created_at` | TIMESTAMP | YES | NULL | — | — | — | — | Laravel convention |
| `stock_opname_details` | `updated_at` | TIMESTAMP | YES | NULL | — | — | — | — | Laravel convention |
| `audit_logs` | `id` | BIGINT UNSIGNED | NO | auto increment | PK | — | — | — | FR-AUD-001 |
| `audit_logs` | `actor_id` | BIGINT UNSIGNED | YES | NULL | FK → `users.id` | — | YES | NULL untuk sistem/anonim | FR-AUD-001 |
| `audit_logs` | `action` | VARCHAR(50) | NO | — | — | — | YES | `create`, `update`, `post`, `cancel` kandidat | FR-AUD-001 |
| `audit_logs` | `auditable_type` | VARCHAR(100) | NO | — | — | — | YES | referensi objek kritis | SRS §9; FR-AUD-001 |
| `audit_logs` | `auditable_id` | BIGINT UNSIGNED | NO | — | — | — | composite | FK tidak dibuat karena polymorphic | SRS §9; FR-AUD-001; SD-14 GAP |
| `audit_logs` | `document_id` | BIGINT UNSIGNED | YES | NULL | FK → `inventory_documents.id` | — | YES | referensi dokumen eksplisit opsional | RULE-018; SD-14 GAP |
| `audit_logs` | `metadata` | JSON | YES | NULL | — | — | — | dilarang memuat password/token | FR-AUD-001; NFR-LOG-001 |
| `audit_logs` | `occurred_at` | DATETIME(6) | NO | CURRENT_TIMESTAMP(6) | — | — | YES | waktu aksi | RULE-028; FR-AUD-001 |

---

# G. MIGRATION DEPENDENCY

Migration bawaan dipertahankan dan tetap berurutan lebih dulu.

1. `0001_01_01_000000_create_users_table.php` — `users`, `password_reset_tokens`, `sessions`.
2. `0001_01_01_000001_create_cache_table.php` — `cache`, `cache_locks`.
3. `0001_01_01_000002_create_jobs_table.php` — `jobs`, `job_batches`, `failed_jobs`.
4. `create_roles_table` — independen.
5. `create_permissions_table` — independen.
6. `create_role_user_table` — dependen `users`, `roles`.
7. `create_permission_role_table` — dependen `roles`, `permissions`.
8. `create_categories_table` — independen.
9. `create_units_table` — independen.
10. `create_suppliers_table` — independen.
11. `create_warehouses_table` — independen.
12. `create_items_table` — dependen `categories`, `units`.
13. `create_locations_table` — dependen `warehouses`; self-reference `parent_id` setelah tabel ada.
14. `create_serial_numbers_table` — dependen `items`, `locations`.
15. `create_inventory_documents_table` — dependen `users`, `suppliers`; self-reference `corrects_document_id`.
16. `create_inventory_document_items_table` — dependen `inventory_documents`, `items`, `units`, `locations`.
17. `create_inventory_document_item_serials_table` — dependen `inventory_document_items`, `serial_numbers`.
18. `create_stock_opname_sessions_table` — dependen `locations`, `users`.
19. `create_stock_opname_details_table` — dependen `stock_opname_sessions`, `items`, `serial_numbers`, `users`.
20. `create_stock_movements_table` — dependen `items`, `locations`, `users`, `inventory_documents`, `stock_opname_sessions`, `serial_numbers`.
21. `create_stock_balances_table` — dependen `items`, `locations`, `stock_movements` jika `last_movement_id` dipakai.
22. `create_audit_logs_table` — dependen `users`, `inventory_documents` jika `document_id` dipakai.

**Urutan pivot:** setelah kedua tabel induk tersedia.  
**Self-reference:** `locations.parent_id` dan `inventory_documents.corrects_document_id`.  
**Circular dependency:** tidak ada karena `stock_movements` tidak memiliki FK ke `stock_balances`.  
**Second users table:** tidak ada.

---

# H. RELATIONSHIP SPECIFICATION

| Hubungan | Kardinalitas | FK / mekanisme | Catatan |
|---|---|---|---|
| `users` ↔ `roles` | many-to-many | `role_user` | pivot dengan composite PK |
| `roles` ↔ `permissions` | many-to-many | `permission_role` | pivot dengan composite PK |
| `categories` → `items` | one-to-many | `items.category_id` | satu kategori memiliki banyak item |
| `units` → `items` | one-to-many | `items.unit_id` | satu satuan dipakai banyak item |
| `warehouses` → `locations` | one-to-many | `locations.warehouse_id` | struktur gudang |
| `locations` → `locations` | one-to-many, self | `locations.parent_id` | D-B04; parent harus valid |
| `items` → `serial_numbers` | one-to-many | `serial_numbers.item_id` | hanya untuk serialized |
| `locations` → `serial_numbers` | one-to-many, optional | `serial_numbers.location_id` | lokasi aktif serial saat ini |
| `inventory_documents` → `inventory_document_items` | one-to-many | `inventory_document_items.document_id` | minimal satu baris sebelum posting |
| `inventory_documents` → `inventory_documents` | one-to-many, self | `corrects_document_id` | koreksi Posted, D-B08 Proposed |
| `suppliers` → `inventory_documents` | one-to-many, optional | `supplier_id` | supplier opsional inbound |
| `items` → `inventory_document_items` | one-to-many | `item_id` | transaksi tidak memakai item nonaktif |
| `units` → `inventory_document_items` | one-to-many | `unit_id` | satuan baris dokumen |
| `locations` → `inventory_document_items` | one-to-many pada dua peran | `source_location_id`, `destination_location_id` | transfer harus berbeda lokasi |
| `inventory_document_items` → `inventory_document_item_serials` | one-to-many | `document_item_id` | serial yang dipakai baris |
| `serial_numbers` → `inventory_document_item_serials` | one-to-many | `serial_number_id` | satu serial dapat muncul di banyak dokumen sepanjang waktu |
| `inventory_documents` → `stock_movements` | one-to-many, optional | `stock_movements.document_id` | referensi ledger |
| `stock_opname_sessions` → `stock_movements` | one-to-many, optional | `stock_movements.opname_session_id` | movement penyesuaian opname |
| `items` → `stock_movements` | one-to-many | `item_id` | ledger per item |
| `locations` → `stock_movements` | one-to-many | `location_id` | ledger per lokasi |
| `serial_numbers` → `stock_movements` | one-to-many, optional | `serial_number_id` | granularity menunggu SD-04 |
| `items` → `stock_balances` | one-to-many | `item_id` | saldo per item-lokasi |
| `locations` → `stock_balances` | one-to-many | `location_id` | saldo per item-lokasi |
| `stock_movements` → `stock_balances` | one-to-many, optional | `last_movement_id` | penunjuk rekonsiliasi; bukan FK balik |
| `stock_opname_sessions` → `stock_opname_details` | one-to-many | `session_id` | detail hitung fisik |
| `items` → `stock_opname_details` | one-to-many | `item_id` | — |
| `serial_numbers` → `stock_opname_details` | one-to-many, optional | `serial_number_id` | SD-12 |
| `inventory_documents` → `audit_logs` | one-to-many, optional | `document_id` | SD-14 |

---

# I. DATABASE INTEGRITY VERIFICATION — PEMISAHAN KONTROL

| Invariant | Database constraint | Application validation | Automated testing |
|---|---|---|---|
| Draft tidak mengubah saldo/ledger | `status ENUM('draft','posted')`; tidak ada movement saat draft | Service Draft hanya menulis dokumen + baris | Uji create/revise Draft; `stock_balances` dan `stock_movements` tetap 0 perubahan |
| Posting atomik | FK + CHECK membantu, tetapi atomisitas bukan constraint statis | `DB::transaction()` mencakup status, saldo, movement, serial, audit | Uji error disimulasikan sebelum commit; tidak ada partial write |
| Posting gagal rollback | Tidak ada constraint khusus | Satu transaction boundary; exception → rollback | Skenario E BRA; saldo/status/serial/movement kembali semula |
| Transfer dua movement | Tidak bisa dijamin schema | Posting transfer wajib membuat `TRANSFER_OUT` + `TRANSFER_IN` dalam 1 transaksi | Uji jumlah movement = 2 dengan `document_id` sama |
| Total transfer tetap | Tidak bisa dijamin schema | Hitung sebelum/sesudah; tolak jika total berubah | Skenario B: 10+2 → 7+5, total 12 |
| Tidak ada negative stock | `stock_balances.quantity_on_hand >= 0` CHECK | Cek `quantity <= saldo` dengan lock/validasi saat posting | Uji outbound 7 dari saldo 6 ditolak, saldo tetap 6 |
| Movement append-only | Tidak ada `updated_at` di `stock_movements` | Tidak ada update/delete movement; koreksi lewat movement baru | Uji service tidak mengubah row lama; hanya insert |
| Posted immutable | Tidak ada status `Cancelled`/`Reversed` pada dokumen asli | Guard edit/hapus; arahkan ke dokumen koreksi | Uji edit/hapus Posted ditolak; `corrects_document_id` tercatat |
| Serial count = quantity | Unique serial; tidak bisa CHECK lintas tabel | Jumlah `inventory_document_item_serials` harus sama `quantity` bulat | Skenario C: qty 2 dengan 1 serial ditolak |
| Serial unik & satu status/lokasi | `serial_number` UNIQUE kandidat; kolom status/lokasi tunggal | Cek serial tersedia dan lokasi sesuai | Uji duplikat serial ditolak; serial keluar tidak reusable |
| Opname memakai snapshot | `snapshot_quantity` tersimpan per detail | Snapshot diambil sekali saat sesi dibuat | Uji transaksi lain setelah snapshot tidak mengubah `snapshot_quantity` |
| Variance = counted − snapshot | `CHECK (variance = counted_quantity - snapshot_quantity)` | Hitung ulang saat simpan | Skenario D: 8 − 7 = −1 |
| Balance rekonsiliabel ke ledger | `UNIQUE(item_id,location_id)`; `last_movement_id` opsional | Query agregasi `SUM(quantity_delta)` vs `quantity_on_hand` | Uji saldo 6 = penjumlahan movement +10 −4 |
| Tidak menjumlahkan satuan berbeda | Tidak ada kolom `total_all_units` | Dashboard group by `unit_id`; tampilkan SKU/per satuan | Uji PCS + MTR + ROLL tidak digabung jadi satu angka |
| Backend authorization | `roles`, `permissions`, pivot | Middleware + Policy/Gate; UI bukan satu-satunya guard | Uji URL langsung tanpa permission ditolak |

---

# J. BUSINESS DECISION IMPACT MATRIX

| ID | Status BDL | Dampak DB | Pilihan desain | Rekomendasi | Risiko | Aman untuk migration? |
|---|---|---|---|---|---|---|
| D-B01 | Proposed | `items.item_code`, `items.material_number`, dua UNIQUE | satu kode / dua field / dua field + mapping | Two-field jika Anda setujui | Identitas ganda ambigu | Tidak; Proposed |
| D-B02 | Proposed | `items.tracking_type` | semua serial / per item / per transaksi | Per item | Perubahan setelah transaksi berisiko | Tidak; Proposed |
| D-B03 | Proposed | `serial_numbers.serial_number` UNIQUE | global / per item / per item+pabrikan | Global untuk MVP | Taburan serial lintas item | Tidak; Proposed |
| D-B04 | Proposed | `warehouses`, `locations.parent_id`, `locations.type` | warehouse only / area-rack-level / +bin | Area → Rack → Level | Scope kode belum final | Tidak; Proposed |
| D-B05 | Proposed | `DECIMAL`, `units.precision` | integer / desimal / per satuan | Putuskan skala sebelum migration | Rounding & serial integer mismatch | Tidak; kritis |
| D-B06 | Proposed | `inventory_documents.supplier_id NULL` | wajib / opsional / tanpa supplier | Opsional | Referensi kosong tidak jelas | Tidak; Proposed |
| D-B07 | Proposed | `status`, `posted_by`, `posted_at` | Draft-Posted / approval / auto-post | Draft-Posted + permission | Hak posting WO belum final | Tidak; Proposed |
| D-B08 | Proposed | `corrects_document_id`, `correction_reason`, tipe koreksi | edit / reversal / adjustment / keduanya | Dokumen koreksi terpisah | AC reversal belum final | Tidak; Proposed |
| D-B09 | **Open** | Bisa menambah lock/table/status sesi | hard lock / soft block / reconcile / tanpa lock | **Tanpa lock** dulu | Concurrency opname | Tidak untuk lock; aman jika diabaikan |
| D-B10 | Proposed | `items.minimum_stock` | per item / per lokasi / keduanya | Per item | Low stock lintas lokasi menyesatkan | Tidak; Proposed |
| D-B11 | Deferred | Tidak ada tipe return | masuk MVP / tunda / tipe khusus | Tidak diimplementasikan | Scope creep | Aman untuk diabaikan |
| D-B12 | Deferred | Tidak ada batch/expiry | masuk MVP / future | Tidak diimplementasikan | Kehilangan traceability future | Aman untuk diabaikan |
| D-B13 | Proposed | Tidak ada kolom total lintas satuan | total qty / SKU+per satuan | SKU + ringkasan per satuan | Konflik FR-DASH-001 vs §14.2 | Aman jika tidak menambah total_qty |
| D-B14 | Proposed | `document_type`, movement opening | input langsung / dokumen khusus / adjustment | Dokumen khusus | FR khusus belum ada | Tidak; Proposed + gap FR |
| D-B15 | Proposed | `deleted_at`, guard status, UNIQUE nomor | status Cancelled / soft delete / technical only | Soft delete Draft hanya | AC cancel/double post belum final | Tidak; Proposed |
| D-B16 | **Open** | `audit_logs`; tidak ada purge | tanpa retensi / tetap / konfigurabel | Simpan dulu, tanpa purge | Pertumbuhan log | Tidak untuk retensi; aman untuk audit_logs tanpa policy |
| D-B17 | Deferred | Tidak ada format export | MVP / setelah laporan / future | Tidak diimplementasikan | Scope creep | Aman untuk diabaikan |
| D-T01 | Proposed | Tipe waktu & timezone app | UTC / Asia/Jakarta / per user | Asia/Jakarta setelah approval | Timestamp ledger beda tampilan | Tidak; config masih UTC |
| D-T02 | **Accepted** | Tidak langsung | 8.2 / 8.3 / latest | PHP 8.3 | `composer.json ^8.2` belum diubah | Ya untuk DB; file perlu diselaraskan |
| D-T03 | **Accepted** | Tidak langsung | Tailwind / Bootstrap / keduanya | Blade + Bootstrap 5 | Asset scaffold masih Tailwind | Ya untuk DB |
| D-T04 | Proposed | DB test terpisah, bukan production schema | .env / SQLite / DB terpisah | DB test terpisah | Tes merusak demo | Ya untuk schema; tidak untuk eksekusi tes |
| D-T05 | Proposed | `roles`, `permissions`, pivot | middleware / Policy / Gate | Middleware + Policy/Gate | Role default belum final | Tidak; Proposed |
| D-T06 | Proposed | FK/CHECK + transaction service | transaction / row lock / optimistic | Transaction + validasi/lock saldo | Partial stock | Tidak; Proposed |
| D-T07 | Proposed | Tidak langsung | tanpa docs / README / runbook | Runbook backup | Demo sulit dipulihkan | Ya untuk schema |
| D-T08 | Proposed | Tidak langsung | revisi BRA / catatan desain / abaikan | Ajukan change control | Requirement gap diam-diam | Ya untuk schema, bukan penutupan gap |

Status di atas tidak diubah dari BDL. Rekomendasi tidak sama dengan persetujuan.

---

# K. DATABASE DESIGN VALIDATION CHECKLIST

| Checklist | Status |
|---|---|
| Source documents dibaca dan dipakai sebagai acuan | Selesai |
| Repositories audit read-only dilakukan | Selesai |
| Migration Laravel bawaan diidentifikasi | Selesai |
| Tidak ada file, migration, model, factory, seeder, controller dibuat saat analisis | Selesai |
| Tidak ada konfigurasi, `.env`, BRA/RTA/BDL/SRS/AGENTS.md diubah | Selesai |
| Tidak ada perintah database atau migration dijalankan saat analisis | Selesai |
| Entity/table count direkonsiliasi | Selesai |
| `INVENTORY_DOCUMENT_ITEM_SERIALS` dimasukkan ke final schema | Selesai |
| `line_no`, `unit_id`, `occurred_at` direkonsiliasi | Selesai, dengan gap teknis ditandai |
| Status BDL tidak diubah otomatis | Selesai |
| D-B09/D-B16/UD-03 tidak diimplementasikan | Selesai |
| Proposed belum dianggap Accepted | Selesai |
| Schema freeze | **Belum** |
| Pembuatan migration Phase 02 | **Diblokir** sampai persetujuan eksplisit |
| Eksekusi migration | **Diblokir** |
| Automated tests stok kritis | Akan dibuat saat implementasi, bukan pada dokumen ini |

---

# L. OUTSTANDING DECISIONS

## L.1 Status BDL yang menghalangi freeze

| Grup | ID | Status | Dampak |
|---|---|---|---|
| Business Proposed | D-B01–D-B08, D-B10, D-B13–D-B15 | Proposed | Mengunci/master/transaksi/schema detail |
| Technical Proposed | D-T01, D-T04–D-T08 | Proposed | Timezone, test DB, auth, atomicity, docs, change control |
| Open | D-B09 | Open | Lock lokasi opname / concurrency |
| Open | D-B16 | Open | Retensi audit |
| Deferred | D-B11, D-B12, D-B17 | Deferred | Return, batch/expiry, export tidak masuk MVP |
| Accepted tetapi belum tercermin di file | D-T02 | Accepted | `composer.json` masih `^8.2` |
| Accepted tetapi scaffold belum sesuai | D-T03 | Accepted | Tailwind masih ada di scaffold |
| External unresolved | UD-03 | Unresolved | Hak posting Warehouse Operator |

## L.2 Keputusan skema teknis

| ID | Topik | Rekomendasi | Status |
|---|---|---|---|
| SD-01 | Presisi `DECIMAL` | Tentukan skala final sebelum migration; `DECIMAL(18,4)` masih kandidat | Open |
| SD-02 | Unique `material_number` | Putuskan global unique atau tidak | Open |
| SD-03 | Scope unik `locations.code` | Putuskan `UNIQUE(code)` atau `UNIQUE(warehouse_id,code)` | Open |
| SD-04 | Granularity movement serialized | Satu movement per baris atau per serial | Open |
| SD-05 | Domain status serial | Tentukan nilai final, bukan menebak enum | Open |
| SD-06 | Representasi opening balance | Dokumen khusus vs adjustment biasa | Open |
| SD-07 | Model reversal/adjustment | Dokumen terpisah + `corrects_document_id` + alasan | Open, menunggu D-B08 |
| SD-08 | Representasi cancel Draft | `deleted_at` Draft-only vs status baru | Open, menunggu D-B15 |
| SD-09 | Concurrency opname | Tanpa lock dulu; jangan tambah `Locked` | Terkunci D-B09 |
| SD-10 | Retensi audit | Tidak ada purge dulu | Terkunci D-B16 |
| SD-11 | Hak posting WO | Default tidak; jangan seed grant | Terkunci UD-03 |
| SD-12 | Uniqueness opname dengan `serial_number_id NULL` | Putuskan apakah opname serial masuk scope | Open |
| SD-13 | CHECK `quantity_on_hand >= 0` | Disarankan aktif di MySQL 8.4 | Perlu konfirmasi |
| SD-14 | Audit polymorphic vs explicit `document_id` | Putuskan satu model final sebelum migration | Open |
| Tambahan | Referensi movement opname | Dokumen tersirat vs `opname_session_id` eksplisit | Perlu keputusan |

---

# M. APPROVAL GATE

Dokumen ini berstatus **Draft — Awaiting Schema Approval**.

Schema **belum boleh dibekukan** dan Phase 02 implementasi database **belum boleh dimulai** sebelum pengembang/pemilik proyek:

1. Menyetujui rancangan database ini secara eksplisit.
2. Menetapkan atau mempertahankan status D-B01–D-B17 dan D-T01–D-T08 sesuai BDL.
3. Memutuskan D-B09, D-B16, dan UD-03 tanpa mengubahnya diam-diam menjadi Accepted.
4. Memutuskan SD-01–SD-14 dan gap teknis tambahan.
5. Menyetujui perpindahan dari mode analisis ke implementasi.

Tidak ada commit atau push GitHub yang dilakukan oleh dokumen ini.
