# DATABASE SCHEMA APPROVAL DECISIONS

## Inventory Management System — Iconplus

| Atribut | Nilai |
|---|---|
| Document title | Database Schema Approval Decisions |
| Project | InventoryManagementSystem-Iconplus |
| Phase | 02 — Database Implementation |
| Current task | Schema Finalization Before Migration |
| Version | 0.3 |
| Date | 03 December 2026 |
| Document status | **Draft — Partial Explicit Approvals Recorded; Schema Not Frozen** |
| Target file | `docs/system-design/04-database-design/02-schema-approval-decisions.md` |
| Companion document | `docs/system-design/04-database-design/01-schema-reconciliation.md` |
| Approval boundary | Dokumen ini mencatat keputusan implementasi yang disetujui secara eksplisit oleh pemilik proyek. Keputusan lain tetap Pending. Belum ada persetujuan final untuk membekukan schema atau memulai migration. |

**Pernyataan batasan:** Dokumen ini adalah artefak desain untuk prototype pembelajaran, bukan SOP, kebijakan, spesifikasi resmi, atau representasi sistem PT Indonesia Comnets Plus/PLN Icon Plus. Gunakan hanya data dummy/sintetis untuk pengujian dan demo.

**Pernyataan integritas keputusan:** Dokumen ini **tidak mengubah status BDL**. Status `Accepted`, `Proposed`, `Open`, `Deferred`, dan `Unresolved` pada sumber resmi (`docs/03-business-decision-log.md`, `docs/01-business-requirements-analysis.md`, `docs/04-software-requirements-specification.md`, dan `01-schema-reconciliation.md`) tetap dipertahankan. Persetujuan eksplisit pemilik proyek pada dokumen ini dicatat sebagai **keputusan implementasi MVP eksplisit**, bukan perubahan status BDL otomatis.

---

## 1. Explicit User Approvals Recorded

Persetujuan berikut dicatat sebagai **keputusan implementasi eksplisit pemilik proyek**. Persetujuan ini **tidak** mengubah BRA, RTA, BDL, SRS, AGENTS.md, atau artefak System Design sebelumnya.

| Decision ID | Source status | User explicit approval | Final MVP implementation decision | Reason/justification (explicit owner decision) | Affected tables | Affected fields | Affected constraints/indexes | Affected migration impact | Implementation boundary |
|---|---|---|---|---|---|---|---|---|---|
| D-T05 | Proposed (BDL) | **Approved for MVP implementation** (02 Dec 2026) | Custom RBAC Laravel tanpa package authorization eksternal. Gunakan tabel `roles`, `permissions`, pivot `role_user`, pivot `permission_role`. Authentication via Laravel Middleware. Authorization via Policies dan Gates. Pemeriksaan permission wajib dilakukan di backend. UI hiding bukan pengganti backend authorization. | Menetapkan arsitektur RBAC MVP yang dapat diimplementasikan secara terkontrol sambil menjaga otorisasi backend. | `users` (existing), `roles`, `permissions`, `role_user`, `permission_role` | `roles.id,name,created_at,updated_at`; `permissions.id,name,created_at,updated_at`; `role_user.role_id,user_id`; `permission_role.permission_id,role_id` | PK `id` pada `roles/permissions`; UNIQUE `roles.name`, `permissions.name`; composite PK `(role_id,user_id)` dan `(permission_id,role_id)`; FK pivots ke `users/roles/permissions`; index pendukung FK | Batch 01 RBAC: 4 migration aplikasi setelah migration Laravel `users` existing; tidak ada second users table | **BDL status tetap Proposed**. Jangan menyimpulkan keputusan lain otomatis Accepted. |
| UD-03 | Unresolved reference (bukan Decision ID resmi BDL) | **Approved for MVP implementation boundary: DEFAULT DENY** (02 Dec 2026) | Warehouse Operator dapat menyiapkan Draft sesuai haknya. Warehouse Operator **tidak memperoleh hak posting**. Jangan memberikan permission post kepada Warehouse Operator. Inventory Administrator dapat melakukan posting sesuai matriks kewenangan yang telah dirancang. Jangan mengarang/menambahkan role Super Admin. | Menetapkan batas implementasi MVP agar tidak mengasumsikan hak posting WO yang belum final di bisnis. | `roles`, `permissions`, `role_user`, `permission_role` (assignment/policy scope; bukan tabel baru) | Tidak ada field baru | Tidak ada constraint baru; **tidak ada assignment/grant permission posting ke role Warehouse Operator** | Tidak ada migration tambahan; berdampak pada seeder/permission assignment/policy yang akan dibuat nanti setelah gate implementasi terpenuhi | **UD-03 tetap Unresolved di BDL**. Ini batas implementasi MVP saja, bukan keputusan bisnis final. |
| SD-11 | Terkunci UD-03 (schema decision) | **Approved as MVP implementation guard** (02 Dec 2026) | Tidak ada posting grant untuk Warehouse Operator. Tidak ada assignment permission posting kepada Warehouse Operator. Tidak membuat kolom atau mekanisme khusus untuk mengatasi UD-03 yang belum final. Pertahankan struktur RBAC generik. | Mencegah workaround schema/policy yang mengunci asumsi bisnis belum final. | `roles`, `permissions`, `role_user`, `permission_role` | Tidak ada field baru | Tidak ada constraint/index/kolom khusus WO posting override | Tidak ada migration tambahan; guard berlaku untuk Batch 01 dan batch berikutnya | Guard aktif selama UD-03 belum final. Tidak mengubah status BDL/UD-03. |
| D-B05 | Proposed (BDL) | **Approved for MVP implementation** (03 Dec 2026) | **Option C — Precision per Unit.** Quantity non-serialized mengikuti `units.precision`. Barang serialized wajib menggunakan integer. Serial count harus sama dengan quantity. Negative quantity dilarang. Setiap satuan harus memiliki precision yang ditentukan secara eksplisit. | Menetapkan aturan presisi quantity MVP yang eksplisit untuk menghindari floating point, mismatch serial, dan default precision arbitrer. | `units`, `items`, `inventory_document_items`, `stock_movements`, `stock_balances`, `stock_opname_details` | `units.precision`, semua field quantity/minimum/snapshot/counted/variance/delta pada tabel terdampak | `units.precision` wajib eksplisit; precision range 0-4; serialized quantity integer; serial count = quantity; no negative quantity; validasi quantity berdasarkan `units.precision` | Batch 02: `units.precision` harus dibuat sesuai approval ini. Batch berikutnya: semua kolom quantity/DECIMAL mengikuti SD-01 dan validasi D-B05. | **BDL status tetap Proposed**. Persetujuan ini adalah keputusan implementasi MVP eksplisit; bukan perubahan status BDL otomatis. |
| SD-01 | Open (reconciliation) | **Approved for MVP implementation** (03 Dec 2026) | Quantity storage menggunakan `DECIMAL(18,4)`. `units.precision` menggunakan `TINYINT UNSIGNED`. Nilai precision yang diperbolehkan adalah 0 sampai 4. Tidak menggunakan default precision arbitrer. Validasi quantity dilakukan berdasarkan `units.precision`. Serialized quantity wajib bilangan bulat. | Menetapkan skala DECIMAL final untuk MVP agar migration quantity konsisten dan tidak berubah setelah implementasi. | `units`, `items`, `inventory_document_items`, `stock_movements`, `stock_balances`, `stock_opname_details` | `units.precision`; quantity/minimum/snapshot/counted/variance/delta columns pada tabel terdampak | `units.precision TINYINT UNSIGNED NOT NULL`, allowed 0-4, no arbitrary default; quantity columns `DECIMAL(18,4)`; app/DB validation sesuai precision; serialized integer | Batch 02: `create_units_table` memakai `units.precision` TINYINT UNSIGNED tanpa default arbitrer. Batch 03+: semua kolom quantity memakai `DECIMAL(18,4)`. | **SD-01 source status di reconciliation tetap Open; D-B05 BDL tetap Proposed**. Persetujuan ini adalah keputusan implementasi MVP eksplisit; bukan perubahan status sumber otomatis. |

**Aturan yang diterapkan:**

- Hanya D-T05, UD-03 (batas MVP), SD-11 (guard MVP), D-B05, dan SD-01 yang dicatat sebagai persetujuan eksplisit di atas.
- Tidak ada keputusan lain yang disimpulkan Accepted.
- Semua keputusan lain yang masih Pending tetap Pending, kecuali status sumber yang memang sudah Accepted/Open/Deferred/Unresolved.
- Tidak ada migration, model, factory, seeder, controller, service, config, `.env`, atau perintah database dijalankan oleh pembaruan dokumen ini.

---

## 2. Pending Approval Register

Semua ID di bawah ini **Pending Approval** kecuali yang sudah dicatat eksplisit di Bagian 1. Kolom "Proposed value" adalah **usulan/rekomendasi dari rekonsiliasi**, bukan keputusan final.

### 2.1 Business Decisions (BDL)

| Decision ID | Source status (BDL) | Problem | Proposed value (not final) | Reason (from reconciliation/BDL) | Affected tables | Affected fields | Constraints/indexes | Migration impact | Approval state |
|---|---|---|---|---|---|---|---|---|---|
| D-B01 | Proposed | Material number dan item code sama atau terpisah. | Dua field: `item_code` + `material_number`. | Menghindari ambiguitas identitas internal/eksternal. | `items` | `item_code`, `material_number` | UNIQUE `item_code`, UNIQUE `material_number` (finalisasi SD-02) | `create_items_table` | **Pending Approval** |
| D-B02 | Proposed | Tidak semua barang perlu serial tracking. | Tracking type per item: `serialized` / `non_serialized`. | Hanya barang tertentu butuh serial; default non-serialized. | `items`, `serial_numbers`, `inventory_document_item_serials` | `items.tracking_type` | Domain/check aplikasi; default `non_serialized` | `create_items_table` | **Pending Approval** |
| D-B03 | Proposed | Scope keunikan serial number. | Serial unik global untuk MVP. | Menurunkan risiko duplikat/reuse serial. | `serial_numbers` | `serial_number` | UNIQUE global `serial_number` | `create_serial_numbers_table` | **Pending Approval** |
| D-B04 | Proposed | Kedalaman struktur lokasi. | Warehouse > Area > Rack > Level; Bin future. | Cukup untuk MVP tanpa kompleksitas Bin. | `warehouses`, `locations` | `locations.warehouse_id`, `parent_id`, `type`, `code` | FK `warehouse_id`, self-FK `parent_id`; scope unique code lihat SD-03 | `create_locations_table` | **Pending Approval** |
| D-B05 | Proposed | Presisi quantity dan aturan serialized integer. | **APPROVED (explicit owner decision, 03 Dec 2026): Option C — Precision per Unit.** Quantity non-serialized mengikuti `units.precision`; serialized wajib integer; serial count = quantity; negative quantity dilarang; setiap unit memiliki precision eksplisit. | RULE-005/008; owner approval 03 Dec 2026. | `units`, `items`, `inventory_document_items`, `stock_movements`, `stock_balances`, `stock_opname_details` | `units.precision`, semua kolom quantity/minimum/variance/snapshot/counted/delta | `units.precision` eksplisit, range 0-4, no arbitrary default; serialized integer; serial count = quantity; no negative quantity; quantity validation by `units.precision` | Batch 02 `units`; semua migration kolom quantity pada batch berikutnya | **Approved for MVP implementation (explicit owner decision); BDL status remains Proposed** |
| D-B06 | Proposed | Supplier wajib/opsional pada inbound. | Supplier opsional. | Inbound tidak boleh diblokir tanpa supplier. | `inventory_documents`, `suppliers` | `inventory_documents.supplier_id` | FK nullable `supplier_id` | `create_inventory_documents_table` | **Pending Approval** |
| D-B07 | Proposed | Model persetujuan/posting. | Draft-Posted + permission backend. | Sesuai RULE-010/011 dan ASM-08. | `inventory_documents`, `stock_opname_sessions`, `users` | `status`, `posted_by`, `posted_at` | status guard; posted requires actor/time | `create_inventory_documents_table`, `create_stock_opname_sessions_table` | **Pending Approval** |
| D-B08 | Proposed | Koreksi transaksi Posted. | Dokumen koreksi terpisah berreferensi; alasan wajib. | RULE-012/026; Posted immutable. | `inventory_documents`, `stock_movements` | `corrects_document_id`, `correction_reason`, `document_type` | self-FK `corrects_document_id`; app validation reason | `create_inventory_documents_table`, `create_stock_movements_table` | **Pending Approval** |
| D-B09 | **Open** | Lock lokasi saat opname aktif. | Tanpa lock dulu; jangan implementasi. | RULE-023/ASM-10 belum disetujui; risiko concurrency. | `stock_opname_sessions` (potensial) | Tidak ada kolom lock | Tidak ada lock constraint/status | Tidak ada migration lock; dilarang ditambah | **Pending Approval / Do Not Implement** |
| D-B10 | Proposed | Scope minimum stock. | Minimum stock per item. | Sederhana untuk MVP. | `items` | `minimum_stock` | NOT NULL default 0; skala SD-01 | `create_items_table` | **Pending Approval** |
| D-B11 | **Deferred** | Retur barang. | Di luar MVP. | Scope control. | — | — | — | Tidak ada migration | **Pending Approval (Deferred, not MVP)** |
| D-B12 | **Deferred** | Batch/lot/expiry. | Di luar MVP. | Scope control. | — | — | — | Tidak ada migration | **Pending Approval (Deferred, not MVP)** |
| D-B13 | Proposed | Dashboard total kuantitas vs larangan jumlah lintas satuan. | SKU count + ringkasan per satuan; tanpa total lintas satuan. | BRA §14.2. | `stock_balances`, `items`, `units` (query) | Tidak ada kolom total lintas satuan | Tidak ada constraint total lintas satuan | Tidak ada migration tambahan | **Pending Approval** |
| D-B14 | Proposed | Opening balance belum punya FR detail. | Dokumen opening balance khusus + FR/AC via change control. | RULE-019/020; saldo awal harus berjejak. | `inventory_documents`, `inventory_document_items`, `stock_movements`, `stock_balances` | `document_type`, `movement_type` | Domain/type validation | `create_inventory_documents_table`, `create_stock_movements_table` | **Pending Approval** |
| D-B15 | Proposed | Cancel Draft dan double posting belum punya FR/AC eksplisit. | Soft delete Draft-only (`deleted_at`); tidak ada status `Cancelled`; guard idempotent posting. | RULE-024/025; hindari perubahan state machine. | `inventory_documents` | `deleted_at`, `status`, `document_number` | unique `document_number`; app guard Draft-only cancel | `create_inventory_documents_table` | **Pending Approval** |
| D-B16 | **Open** | Retensi audit log/transaksi. | Simpan dulu, tanpa purge/retention policy. | BRA §11.5 belum diputus. | `audit_logs` (potensial) | Tidak ada `retention_until/purge_at` | Tidak ada purge constraint/job | Tidak ada migration retention; dilarang ditambah | **Pending Approval / Do Not Implement** |
| D-B17 | **Deferred** | Export Excel/PDF. | Di luar MVP. | Laporan layar harus stabil dulu. | — | — | — | Tidak ada migration | **Pending Approval (Deferred, not MVP)** |

### 2.2 Technical Decisions (BDL)

| Decision ID | Source status (BDL) | Problem | Proposed value (not final) | Reason (from reconciliation/BDL) | Affected tables | Affected fields | Constraints/indexes | Migration impact | Approval state |
|---|---|---|---|---|---|---|---|---|---|
| D-T01 | Proposed | Timezone Asia/Jakarta vs UTC config. | Asia/Jakarta setelah approval; config change terpisah. | RULE-028. | `inventory_documents`, `stock_movements`, `stock_opname_sessions`, `audit_logs` | `posted_at`, `occurred_at`, `snapshot_at` | Konsistensi waktu; app/config policy | Tidak ubah tipe kolom; pengaruh default/tes | **Pending Approval** |
| D-T02 | **Accepted** | PHP minimum 8.3 vs composer `^8.2`. | PHP 8.3 (sudah Accepted). | D-T02 Accepted di BDL. | — | — | — | Tidak ada migration schema; alignment file saat implementasi disetujui | **Accepted in BDL; implementation alignment pending** |
| D-T03 | **Accepted** | Blade+Bootstrap 5 vs Tailwind scaffold. | Blade + Bootstrap 5 (sudah Accepted). | D-T03 Accepted di BDL. | — | — | — | Tidak ada migration schema | **Accepted in BDL; implementation alignment pending** |
| D-T04 | Proposed | DB test terpisah. | DB test terpisah + `RefreshDatabase`. | Hindari merusak data demo. | Test environment only | — | — | Tidak ubah schema produksi | **Pending Approval** |
| D-T05 | Proposed (BDL) | Strategi RBAC. | Custom RBAC Laravel, roles/permissions/pivots, Middleware + Policies/Gates, backend enforcement. | NFR-SEC-002, RULE-011; disetujui eksplisit pemilik proyek untuk MVP. | `roles`, `permissions`, `role_user`, `permission_role`, `users` | role/permission names, pivot FKs | UNIQUE names, composite PK pivots, FKs | 4 migration auth setelah `users` | **Approved for MVP implementation (explicit owner decision); BDL status unchanged** |
| D-T06 | Proposed | Atomicity/concurrency posting. | DB transaction + validasi saldo + row lock. | RULE-027, RISK-04/06. | `inventory_documents`, `inventory_document_items`, `inventory_document_item_serials`, `stock_movements`, `stock_balances`, `serial_numbers`, `audit_logs` | status/balance/movement fields | FK, CHECK `quantity_on_hand >= 0`, indexes | Constraint/index pada migration transaksi/ledger | **Pending Approval** |
| D-T07 | Proposed | Backup/restore runbook. | Runbook backup/restore + daftar versi runtime. | NFR-OPS-001/COMP-001/DOC-001. | — | — | — | Tidak ada migration schema | **Pending Approval** |
| D-T08 | Proposed | Change control ID requirement/gap. | Ajukan change control BRA sebelum menambah/revisi ID. | AGENTS.md; cegah requirement diam-diam. | Dokumentasi (jika disetujui) | — | — | Tidak ada migration schema | **Pending Approval** |

### 2.3 Unresolved Reference

| Decision ID | Source status | Problem | Proposed value (not final) | Reason (from reconciliation/BDL) | Affected tables | Affected fields | Constraints/indexes | Migration impact | Approval state |
|---|---|---|---|---|---|---|---|---|---|
| UD-03 | **Unresolved reference** (bukan Decision ID resmi BDL) | Hak posting Warehouse Operator belum final. | MVP boundary: DEFAULT DENY. WO dapat menyiapkan Draft sesuai haknya; tidak memperoleh hak posting; tidak ada permission post untuk WO; Inventory Administrator dapat posting sesuai matriks; tidak ada role Super Admin. | BRA §12 "Sesuai permission; default tidak"; disetujui eksplisit pemilik proyek sebagai batas implementasi MVP. | `roles`, `permissions`, `permission_role`, `role_user` (assignment/policy scope; bukan schema baru) | Tidak ada kolom baru | Tidak ada grant/assignment permission posting ke Warehouse Operator | Tidak ada migration tambahan; berdampak pada seeder/policy/permission assignment nanti | **Approved for MVP implementation boundary (explicit owner decision); BDL/source status remains Unresolved** |

### 2.4 Schema Design Decisions (SD)

| Decision ID | Source status (reconciliation) | Problem | Proposed value (not final) | Reason (from reconciliation) | Affected tables | Affected fields | Constraints/indexes | Migration impact | Approval state |
|---|---|---|---|---|---|---|---|---|---|
| SD-01 | Open | Skala DECIMAL final belum ditetapkan. | **APPROVED (explicit owner decision, 03 Dec 2026):** Quantity storage `DECIMAL(18,4)`. `units.precision` `TINYINT UNSIGNED`. Precision allowed 0-4. No arbitrary default precision. Validate quantity against `units.precision`. Serialized quantity must remain integer. | D-B05; owner approval 03 Dec 2026; hindari perubahan tipe setelah migration. | `units`, `items`, `inventory_document_items`, `stock_movements`, `stock_balances`, `stock_opname_details` | `units.precision`, semua quantity/minimum/snapshot/counted/variance/delta | `units.precision TINYINT UNSIGNED NOT NULL`, allowed 0-4, no arbitrary default; quantity columns `DECIMAL(18,4)`; app/DB validation sesuai precision; serialized integer | Batch 02 `units.precision`; semua migration kolom kuantitas Batch 03+ | **Approved for MVP implementation (explicit owner decision); reconciliation/BDL source status remains unchanged** |
| SD-02 | Open | Unique `material_number`. | UNIQUE global. | Selaras D-B01 opsi dua field. | `items` | `material_number` | UNIQUE `material_number` | `create_items_table` | **Pending Approval** |
| SD-03 | Open | Scope unik `locations.code`. | `UNIQUE(warehouse_id, code)`. | Selaras D-B04; kode bisa sama antar gudang berbeda. | `locations` | `warehouse_id`, `code` | UNIQUE composite `(warehouse_id,code)` | `create_locations_table` | **Pending Approval** |
| SD-04 | Open | Granularity movement serialized. | Satu movement per baris; `serial_number_id` nullable. | Menjaga volume movement sederhana; serial tetap divalidasi via item_serials. | `stock_movements`, `inventory_document_item_serials`, `serial_numbers` | `stock_movements.serial_number_id` | FK nullable, index | `create_stock_movements_table` | **Pending Approval** |
| SD-05 | Open | Domain status serial belum final. | VARCHAR + domain final disetujui; jangan menebak enum. | RULE-007; domain perlu keputusan eksplisit. | `serial_numbers` | `status` | app validation/domain; index opsional | `create_serial_numbers_table` | **Pending Approval** |
| SD-06 | Open | Representasi opening balance. | Dokumen khusus `opening_balance`. | RULE-019/020. | `inventory_documents`, `stock_movements` | `document_type`, `movement_type` | domain/type validation | migration dokumen/movement | **Pending Approval** |
| SD-07 | Open | Model reversal/adjustment. | Dokumen koreksi terpisah + referensi + alasan. | RULE-012/026, D-B08. | `inventory_documents`, `stock_movements` | `corrects_document_id`, `correction_reason`, `document_type` | self-FK, index | migration dokumen/movement | **Pending Approval** |
| SD-08 | Open | Representasi cancel Draft. | `deleted_at` Draft-only; no `Cancelled`. | D-B15; hindari state baru. | `inventory_documents` | `deleted_at`, `status` | app guard Draft-only | `create_inventory_documents_table` | **Pending Approval** |
| SD-09 | Terkunci D-B09 | Concurrency opname. | Tanpa lock dulu; jangan tambah `Locked`. | D-B09 Open. | `stock_opname_sessions` (potensial) | Tidak ada lock fields | Tidak ada lock/status tambahan | Tidak ada migration | **Pending Approval / Do Not Implement (locked by D-B09)** |
| SD-10 | Terkunci D-B16 | Retensi audit. | Tanpa purge/retention. | D-B16 Open. | `audit_logs` (potensial) | Tidak ada retention fields | Tidak ada purge job/constraint | Tidak ada migration | **Pending Approval / Do Not Implement (locked by D-B16)** |
| SD-11 | Terkunci UD-03 (schema decision) | Hak posting WO belum final; cegah workaround schema. | MVP guard: tidak ada posting grant untuk WO; tidak ada assignment permission posting ke WO; tidak ada kolom/mekanisme khusus untuk mengatasi UD-03; struktur RBAC generik dipertahankan. | Disetujui eksplisit pemilik proyek sebagai guard implementasi MVP. | `roles`, `permissions`, `role_user`, `permission_role` | Tidak ada field baru | Tidak ada constraint/index/kolom khusus WO posting override | Tidak ada migration tambahan; guard berlaku untuk Batch 01+ | **Approved as MVP implementation guard (explicit owner decision); UD-03/BDL status unchanged** |
| SD-12 | Open | Uniqueness detail opname dengan `serial_number_id NULL`. | Satu baris per `(session,item)` non-serialized; per `(session,serial)` serialized; implementasi MySQL ditegaskan saat migration. | MySQL NULL uniqueness behavior. | `stock_opname_details` | `session_id`, `item_id`, `serial_number_id` | unique/index strategy eksplisit | `create_stock_opname_details_table` | **Pending Approval** |
| SD-13 | Perlu konfirmasi | CHECK `quantity_on_hand >= 0`. | DB CHECK + validasi aplikasi. | RULE-014; butuh konfirmasi MySQL. | `stock_balances` | `quantity_on_hand` | CHECK `quantity_on_hand >= 0` | `create_stock_balances_table` | **Pending Approval** |
| SD-14 | Open | Audit polymorphic vs explicit `document_id`. | Keduanya dengan prioritas jelas. | Kebutuhan audit objek umum dan dokumen. | `audit_logs`, `inventory_documents` | `auditable_type`, `auditable_id`, `document_id` | composite index auditable, FK nullable document_id | `create_audit_logs_table` | **Pending Approval** |

### 2.5 Additional Technical Gap

| Gap ID | Source status | Problem | Proposed value (not final) | Affected tables | Affected fields | Constraints/indexes | Migration impact | Approval state |
|---|---|---|---|---|---|---|---|---|
| GAP-ADD-01 | Reconciliation outstanding | Referensi movement opname: dokumen tersirat vs `opname_session_id` eksplisit. | `stock_movements.opname_session_id` eksplisit nullable FK (usulan existing draft). | `stock_movements`, `stock_opname_sessions` | `opname_session_id` | FK nullable, index | `create_stock_movements_table` | **Pending Approval** |

---

## 3. Source Status Separation (No BDL Status Change)

### 3.1 Accepted (source: BDL)

| ID | Source status | User explicit approval in this doc | Note |
|---|---|---|---|
| D-T02 | Accepted | Not recorded as new approval | PHP minimum 8.3; `composer.json` alignment pending implementation decision. |
| D-T03 | Accepted | Not recorded as new approval | Blade + Bootstrap 5; scaffold alignment pending implementation decision. |

### 3.2 Proposed (source: BDL)

| ID | Source status | User explicit approval in this doc | Note |
|---|---|---|---|
| D-B01, D-B02, D-B03, D-B04, D-B06, D-B07, D-B08, D-B10, D-B13, D-B14, D-B15 | Proposed | Not recorded / Pending Approval | — |
| D-T01, D-T04, D-T06, D-T07, D-T08 | Proposed | Not recorded / Pending Approval | — |
| D-T05 | Proposed | **Approved for MVP implementation (explicit owner decision)** | **BDL status remains Proposed**; no automatic status change. |
| D-B05 | Proposed | **Approved for MVP implementation (explicit owner decision)** | **BDL status remains Proposed**; no automatic status change. Option C Precision per Unit; SD-01 approved. |

### 3.3 Open (source: BDL)

| ID | Source status | User explicit approval in this doc | Implementation guard |
|---|---|---|---|
| D-B09 | Open | Not recorded | **Do not implement** location lock / `Locked` state / lock fields. |
| D-B16 | Open | Not recorded | **Do not implement** audit retention/purge/policy fields/jobs. |

### 3.4 Deferred (source: BDL)

| ID | Source status | User explicit approval in this doc | Implementation guard |
|---|---|---|---|
| D-B11 | Deferred | Not recorded | **Not in MVP**; no return type/table. |
| D-B12 | Deferred | Not recorded | **Not in MVP**; no batch/expiry table. |
| D-B17 | Deferred | Not recorded | **Not in MVP**; no export format implementation. |

### 3.5 Unresolved (source: system design / BRA mapping)

| ID | Source status | User explicit approval in this doc | Implementation guard |
|---|---|---|---|
| UD-03 | Unresolved reference, bukan Decision ID resmi BDL | **Approved for MVP implementation boundary: DEFAULT DENY (explicit owner decision)** | **UD-03 remains Unresolved in BDL**. Do not grant posting to Warehouse Operator; do not add Super Admin; do not create special workaround mechanism. |

### 3.6 Schema Design Decisions (source: 01-schema-reconciliation.md)

| ID | Source status | User explicit approval in this doc |
|---|---|---|
| SD-02–SD-08, SD-12, SD-14 | Open | Not recorded / Pending Approval |
| SD-01 | Open | **Approved for MVP implementation (explicit owner decision)**; reconciliation/BDL source status remains unchanged |
| SD-13 | Perlu konfirmasi | Not recorded / Pending Approval |
| SD-09 | Terkunci D-B09 | Not recorded / Do Not Implement |
| SD-10 | Terkunci D-B16 | Not recorded / Do Not Implement |
| SD-11 | Terkunci UD-03 | **Approved as MVP implementation guard (explicit owner decision)**; UD-03/BDL status unchanged |
| GAP-ADD-01 | Outstanding | Not recorded / Pending Approval |

---

## 4. Consistency Check With `01-schema-reconciliation.md`

| Check | Result | Note |
|---|---|---|
| Target companion file exists | OK | `docs/system-design/04-database-design/01-schema-reconciliation.md` used as source. |
| Entity/table count preserved | OK | 27 physical tables remain unchanged: 8 framework + 2 pivot + 17 application. |
| `users` Laravel migration preserved | OK | No second users table introduced. |
| `inventory_document_item_serials` preserved | OK | Kept as transaction association table. |
| `stock_movements`/`stock_balances` dependency preserved | OK | `stock_balances.last_movement_id` nullable FK to `stock_movements`; no reverse FK. |
| `inventory_documents.corrects_document_id` preserved | OK | Self-reference retained. |
| `locations.parent_id` preserved | OK | Self-reference retained. |
| BDL statuses unchanged | OK | No Proposed/Open/Deferred/Accepted/Unresolved source status modified. |
| D-B09/D-B16/UD-03 guards preserved | OK | No lock, no audit retention/purge, no WO posting grant, no Super Admin role, no UD-03 workaround mechanism. |
| D-B05/SD-01 owner approval recorded | OK | D-B05 (Option C Precision per Unit) and SD-01 (DECIMAL(18,4), `units.precision` TINYINT UNSIGNED 0-4, no arbitrary default, serialized integer) recorded as explicit owner MVP implementation approvals; BDL/reconciliation source statuses unchanged. |
| Only explicitly approved items recorded as approved | OK | Approved: D-T05 (MVP implementation), UD-03 (MVP boundary), SD-11 (MVP guard), D-B05 (MVP implementation), SD-01 (MVP implementation). All others Pending/unchanged by this record. |

---

## 5. Approval Gate

Dokumen ini **tidak** membekukan schema. Persetujuan eksplisit yang ada saat ini mencakup **D-T05, batas MVP UD-03, guard SD-11, D-B05, dan SD-01** saja. Sebelum implementasi database dimulai, gate tetap berlaku:

1. Gunakan hanya persetujuan eksplisit yang tercatat di dokumen ini.
2. Jangan mengubah status BDL secara otomatis.
3. Jangan mengimplementasikan location lock (D-B09), audit retention/purge (D-B16), WO posting grant (UD-03), state `Cancelled` final, atau fitur Deferred (D-B11, D-B12, D-B17).
4. D-B05/SD-01 sudah disetujui eksplisit untuk MVP implementation: gunakan Option C Precision per Unit, `DECIMAL(18,4)`, `units.precision TINYINT UNSIGNED` range 0-4, no arbitrary default, quantity validation by `units.precision`, serialized integer, serial count = quantity, no negative quantity. Tetap tunggu instruksi implementasi eksplisit sebelum membuat migration.
5. Jangan membuat migration/model/factory/seeder/controller/service/config change/`.env` change sebelum instruksi implementasi eksplisit berikutnya.
6. Perbarui dokumen ini jika ada persetujuan eksplisit tambahan.

Tidak ada migration, model, factory, seeder, source code, config, `.env`, atau perintah database yang dijalankan oleh dokumen ini.