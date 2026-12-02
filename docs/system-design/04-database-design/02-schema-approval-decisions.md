# DATABASE SCHEMA APPROVAL DECISIONS

## Inventory Management System — Iconplus

| Atribut | Nilai |
|---|---|
| Document title | Database Schema Approval Decisions |
| Project | InventoryManagementSystem-Iconplus |
| Phase | 02 — Database Implementation |
| Current task | Schema Finalization Before Migration |
| Version | 0.1 |
| Date | 02 December 2026 |
| Document status | **Draft — Awaiting Explicit User Approvals** |
| Target file | `docs/system-design/04-database-design/02-schema-approval-decisions.md` |
| Companion document | `docs/system-design/04-database-design/01-schema-reconciliation.md` |
| Approval boundary | Dokumen ini hanya mencatat keputusan yang disetujui secara eksplisit oleh pengguna. Belum ada persetujuan final untuk membekukan schema atau memulai migration. |

**Pernyataan batasan:** Dokumen ini adalah artefak desain untuk prototype pembelajaran, bukan SOP, kebijakan, spesifikasi resmi, atau representasi sistem PT Indonesia Comnets Plus/PLN Icon Plus. Gunakan hanya data dummy/sintetis untuk pengujian dan demo.

**Pernyataan integritas keputusan:** Dokumen ini **tidak mengubah status BDL**. Status `Accepted`, `Proposed`, `Open`, `Deferred`, dan `Unresolved` pada bagian pemisahan status mengikuti sumber resmi (`docs/03-business-decision-log.md`, `docs/01-business-requirements-analysis.md`, dan `01-schema-reconciliation.md`). Persetujuan eksplisit pengguna akan dicatat terpisah dari status BDL.

---

## 1. Explicit User Approvals Recorded

**Hasil pemeriksaan percakapan:** sampai dokumen ini dibuat, **belum ada ID keputusan yang disetujui secara eksplisit oleh pengguna**.

| Decision ID | User explicit approval | Final design choice | Reason/justification from user | Affected tables | Affected fields | Affected constraints/indexes | Affected migration impact | Status pencatatan |
|---|---|---|---|---|---|---|---|---|
| — | None recorded | — | — | — | — | — | — | No final approvals to record |

**Aturan yang diterapkan:** Tidak ada keputusan yang belum disetujui pengguna dicatat sebagai keputusan final.

---

## 2. Pending Approval Register

Semua ID di bawah ini **Pending Approval** karena belum ada persetujuan eksplisit pengguna dalam percakapan. Kolom "Proposed value" adalah **usulan/rekomendasi dari rekonsiliasi**, bukan keputusan final.

### 2.1 Business Decisions (BDL)

| Decision ID | Source status (BDL) | Problem | Proposed value (not final) | Reason (from reconciliation/BDL) | Affected tables | Affected fields | Constraints/indexes | Migration impact | Approval state |
|---|---|---|---|---|---|---|---|---|---|
| D-B01 | Proposed | Material number dan item code sama atau terpisah. | Dua field: `item_code` + `material_number`. | Menghindari ambiguitas identitas internal/eksternal. | `items` | `item_code`, `material_number` | UNIQUE `item_code`, UNIQUE `material_number` (finalisasi SD-02) | `create_items_table` | **Pending Approval** |
| D-B02 | Proposed | Tidak semua barang perlu serial tracking. | Tracking type per item: `serialized` / `non_serialized`. | Hanya barang tertentu butuh serial; default non-serialized. | `items`, `serial_numbers`, `inventory_document_item_serials` | `items.tracking_type` | Domain/check aplikasi; default `non_serialized` | `create_items_table` | **Pending Approval** |
| D-B03 | Proposed | Scope keunikan serial number. | Serial unik global untuk MVP. | Menurunkan risiko duplikat/reuse serial. | `serial_numbers` | `serial_number` | UNIQUE global `serial_number` | `create_serial_numbers_table` | **Pending Approval** |
| D-B04 | Proposed | Kedalaman struktur lokasi. | Warehouse > Area > Rack > Level; Bin future. | Cukup untuk MVP tanpa kompleksitas Bin. | `warehouses`, `locations` | `locations.warehouse_id`, `parent_id`, `type`, `code` | FK `warehouse_id`, self-FK `parent_id`; scope unique code lihat SD-03 | `create_locations_table` | **Pending Approval** |
| D-B05 | Proposed | Presisi quantity dan aturan serialized integer. | Presisi per satuan; fixed-point DECIMAL; serialized wajib integer. | RULE-005/008; hindari floating point. | `units`, `items`, `inventory_document_items`, `stock_movements`, `stock_balances`, `stock_opname_details` | `units.precision`, semua kolom quantity/minimum/variance | CHECK/app validation; skala final SD-01 | Hampir semua migration domain | **Pending Approval** |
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
| D-T02 | **Accepted** | PHP minimum 8.3 vs composer `^8.2`. | PHP 8.3 (sudah Accepted). | D-T02 Accepted di BDL. | — | — | — | Tidak ada migration schema; alignment file saat implementasi disetujui | **Pending Approval for implementation alignment only** |
| D-T03 | **Accepted** | Blade+Bootstrap 5 vs Tailwind scaffold. | Blade + Bootstrap 5 (sudah Accepted). | D-T03 Accepted di BDL. | — | — | — | Tidak ada migration schema | **Pending Approval for implementation alignment only** |
| D-T04 | Proposed | DB test terpisah. | DB test terpisah + `RefreshDatabase`. | Hindari merusak data demo. | Test environment only | — | — | Tidak ubah schema produksi | **Pending Approval** |
| D-T05 | Proposed | Strategi RBAC. | Middleware + Policy/Gate. | NFR-SEC-002, RULE-011. | `roles`, `permissions`, `role_user`, `permission_role`, `users` | role/permission names, pivot FKs | UNIQUE names, composite PK pivots, FKs | 4 migration auth setelah `users` | **Pending Approval** |
| D-T06 | Proposed | Atomicity/concurrency posting. | DB transaction + validasi saldo + row lock. | RULE-027, RISK-04/06. | `inventory_documents`, `inventory_document_items`, `inventory_document_item_serials`, `stock_movements`, `stock_balances`, `serial_numbers`, `audit_logs` | status/balance/movement fields | FK, CHECK `quantity_on_hand >= 0`, indexes | Constraint/index pada migration transaksi/ledger | **Pending Approval** |
| D-T07 | Proposed | Backup/restore runbook. | Runbook backup/restore + daftar versi runtime. | NFR-OPS-001/COMP-001/DOC-001. | — | — | — | Tidak ada migration schema | **Pending Approval** |
| D-T08 | Proposed | Change control ID requirement/gap. | Ajukan change control BRA sebelum menambah/revisi ID. | AGENTS.md; cegah requirement diam-diam. | Dokumentasi (jika disetujui) | — | — | Tidak ada migration schema | **Pending Approval** |

### 2.3 Unresolved Reference

| Decision ID | Source status | Problem | Proposed value (not final) | Reason (from reconciliation/BDL) | Affected tables | Affected fields | Constraints/indexes | Migration impact | Approval state |
|---|---|---|---|---|---|---|---|---|---|
| UD-03 | **Unresolved reference** (bukan Decision ID resmi BDL) | Hak posting Warehouse Operator belum final. | Default tidak; jangan seed grant posting WO. | BRA §12: "Sesuai permission; default tidak". | `roles`, `permissions`, `permission_role`, `role_user` (seeder/policy, bukan schema baru) | Tidak ada kolom baru | Tidak ada grant WO | Tidak ada migration schema; seeder/policy ditunda | **Pending Approval / Do Not Implement** |

### 2.4 Schema Design Decisions (SD)

| Decision ID | Source status (reconciliation) | Problem | Proposed value (not final) | Reason (from reconciliation) | Affected tables | Affected fields | Constraints/indexes | Migration impact | Approval state |
|---|---|---|---|---|---|---|---|---|---|
| SD-01 | Open | Skala DECIMAL final belum ditetapkan. | Kandidat `DECIMAL(18,4)`; final wajib diputuskan. | D-B05; hindari perubahan tipe setelah migration. | `units`, `items`, `inventory_document_items`, `stock_movements`, `stock_balances`, `stock_opname_details` | `units.precision`, semua quantity/minimum/variance | CHECK/app validation presisi | Semua migration kolom kuantitas | **Pending Approval** |
| SD-02 | Open | Unique `material_number`. | UNIQUE global. | Selaras D-B01 opsi dua field. | `items` | `material_number` | UNIQUE `material_number` | `create_items_table` | **Pending Approval** |
| SD-03 | Open | Scope unik `locations.code`. | `UNIQUE(warehouse_id, code)`. | Selaras D-B04; kode bisa sama antar gudang berbeda. | `locations` | `warehouse_id`, `code` | UNIQUE composite `(warehouse_id,code)` | `create_locations_table` | **Pending Approval** |
| SD-04 | Open | Granularity movement serialized. | Satu movement per baris; `serial_number_id` nullable. | Menjaga volume movement sederhana; serial tetap divalidasi via item_serials. | `stock_movements`, `inventory_document_item_serials`, `serial_numbers` | `stock_movements.serial_number_id` | FK nullable, index | `create_stock_movements_table` | **Pending Approval** |
| SD-05 | Open | Domain status serial belum final. | VARCHAR + domain final disetujui; jangan menebak enum. | RULE-007; domain perlu keputusan eksplisit. | `serial_numbers` | `status` | app validation/domain; index opsional | `create_serial_numbers_table` | **Pending Approval** |
| SD-06 | Open | Representasi opening balance. | Dokumen khusus `opening_balance`. | RULE-019/020. | `inventory_documents`, `stock_movements` | `document_type`, `movement_type` | domain/type validation | migration dokumen/movement | **Pending Approval** |
| SD-07 | Open | Model reversal/adjustment. | Dokumen koreksi terpisah + referensi + alasan. | RULE-012/026, D-B08. | `inventory_documents`, `stock_movements` | `corrects_document_id`, `correction_reason`, `document_type` | self-FK, index | migration dokumen/movement | **Pending Approval** |
| SD-08 | Open | Representasi cancel Draft. | `deleted_at` Draft-only; no `Cancelled`. | D-B15; hindari state baru. | `inventory_documents` | `deleted_at`, `status` | app guard Draft-only | `create_inventory_documents_table` | **Pending Approval** |
| SD-09 | Terkunci D-B09 | Concurrency opname. | Tanpa lock dulu; jangan tambah `Locked`. | D-B09 Open. | `stock_opname_sessions` (potensial) | Tidak ada lock fields | Tidak ada lock/status tambahan | Tidak ada migration | **Pending Approval / Do Not Implement (locked by D-B09)** |
| SD-10 | Terkunci D-B16 | Retensi audit. | Tanpa purge/retention. | D-B16 Open. | `audit_logs` (potensial) | Tidak ada retention fields | Tidak ada purge job/constraint | Tidak ada migration | **Pending Approval / Do Not Implement (locked by D-B16)** |
| SD-11 | Terkunci UD-03 | Hak posting WO. | Default tidak; jangan seed grant. | UD-03 unresolved. | `roles`, `permissions`, pivot/seeder | Tidak ada kolom baru | Tidak ada grant WO | Tidak ada migration | **Pending Approval / Do Not Implement (locked by UD-03)** |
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
| D-T02 | Accepted | Not recorded | PHP minimum 8.3; `composer.json` alignment pending implementation decision. |
| D-T03 | Accepted | Not recorded | Blade + Bootstrap 5; scaffold alignment pending implementation decision. |

### 3.2 Proposed (source: BDL)

| ID | Source status | User explicit approval in this doc |
|---|---|---|
| D-B01, D-B02, D-B03, D-B04, D-B05, D-B06, D-B07, D-B08, D-B10, D-B13, D-B14, D-B15 | Proposed | Not recorded / Pending Approval |
| D-T01, D-T04, D-T05, D-T06, D-T07, D-T08 | Proposed | Not recorded / Pending Approval |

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
| UD-03 | Unresolved reference, bukan Decision ID resmi BDL | Not recorded | **Do not implement** Warehouse Operator posting grant; default not granted. |

### 3.6 Schema Design Decisions (source: 01-schema-reconciliation.md)

| ID | Source status | User explicit approval in this doc |
|---|---|---|
| SD-01–SD-08, SD-12, SD-14 | Open | Not recorded / Pending Approval |
| SD-13 | Perlu konfirmasi | Not recorded / Pending Approval |
| SD-09 | Terkunci D-B09 | Not recorded / Do Not Implement |
| SD-10 | Terkunci D-B16 | Not recorded / Do Not Implement |
| SD-11 | Terkunci UD-03 | Not recorded / Do Not Implement |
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
| BDL statuses unchanged | OK | No Proposed/Open/Deferred/Accepted status modified. |
| D-B09/D-B16/UD-03 guards preserved | OK | No lock, no audit retention/purge, no WO posting grant. |
| No unapproved final decisions recorded | OK | All decision IDs recorded as Pending Approval; explicit approval list is empty. |

---

## 5. Approval Gate

Dokumen ini **tidak** membekukan schema. Sebelum Phase 02 Database Implementation dimulai, pengguna harus memberikan persetujuan eksplisit per ID yang diperlukan. Setelah persetujuan diberikan, dokumen ini harus diperbarui untuk mencatat:

1. ID yang disetujui eksplisit.
2. Nilai final yang dipilih.
3. Alasan keputusan pengguna.
4. Dampak tabel/field/constraint/migration final.
5. ID yang masih Pending Approval.

Tidak ada migration, model, factory, seeder, source code, config, `.env`, atau perintah database yang dijalankan oleh dokumen ini.
