CREATE TABLE "audit_logs" ("id" integer primary key autoincrement not null, "user_id" integer, "action" varchar not null, "entity_type" varchar not null, "entity_id" integer, "metadata" text, "created_at" datetime, "updated_at" datetime, foreign key("user_id") references "users"("id") on delete set null);

CREATE TABLE "battery_module_readings" ("id" integer primary key autoincrement not null, "battery_service_record_id" integer not null, "position" integer not null, "serial_number" varchar not null, "voltage" numeric, "notes" varchar, foreign key("battery_service_record_id") references "battery_service_records"("id") on delete cascade);

CREATE TABLE "battery_service_records" ("id" integer primary key autoincrement not null, "repair_job_id" integer not null, "vehicle_id" integer not null, "recorded_by" integer not null, "request_token" varchar not null, "service_date" date not null, "mileage_km" integer, "module_count" integer not null, "notes" text, "created_at" datetime, "updated_at" datetime, foreign key("repair_job_id") references "repair_jobs"("id") on delete restrict, foreign key("vehicle_id") references "vehicles"("id") on delete restrict, foreign key("recorded_by") references "users"("id") on delete restrict);

CREATE TABLE "cache" ("key" varchar not null, "value" text not null, "expiration" integer not null, primary key ("key"));

CREATE TABLE "cache_locks" ("key" varchar not null, "owner" varchar not null, "expiration" integer not null, primary key ("key"));

CREATE TABLE "ccs_booking_whatsapp_outbox" ("id" integer primary key autoincrement not null, "event_key" varchar not null, "request_id" integer not null, "customer_id" integer not null, "kind" varchar not null, "recipient" varchar not null, "epoch" varchar not null, "payload" text not null, "state" varchar not null default 'pending', "message_id" varchar, "error" text, "created_at" datetime, "updated_at" datetime);

CREATE TABLE "ccs_care_auto_serial_keys" ("warranty_id" integer not null, "audit_id" integer not null, "outbox_id" integer not null, "created_at" datetime, "updated_at" datetime, primary key ("warranty_id"));

CREATE TABLE "ccs_care_challenges" ("id" varchar not null, "customer_id" integer, "session_binding" varchar not null, "otp_hash" varchar, "epoch" varchar not null, "attempts" integer not null default '0', "state" varchar not null, "expires_at" datetime not null, "created_at" datetime, "updated_at" datetime, primary key ("id"));

CREATE TABLE "ccs_care_manual_requests" ("id" varchar not null, "user_id" integer not null, "kind" varchar not null, "entity_id" integer not null, "outbox_id" integer, "created_at" datetime, "updated_at" datetime, primary key ("id"));

CREATE TABLE "ccs_care_outbox" ("id" integer primary key autoincrement not null, "customer_id" integer not null, "audit_id" integer, "kind" varchar not null, "parameters" text not null, "state" varchar not null default ('pending'), "message_id" varchar, "error" varchar, "created_at" datetime, "updated_at" datetime);

CREATE TABLE "ccs_care_state" ("key" varchar not null, "value" text not null, "created_at" datetime, "updated_at" datetime, primary key ("key"));

CREATE TABLE "ccs_customer_email_otps" ("id" varchar not null, "customer_id" integer, "account_version" integer not null default '0', "email_hash" varchar not null, "session_hash" varchar not null, "code_hash" varchar not null, "attempts" integer not null default '0', "expires_at" datetime not null, "consumed_at" datetime, "created_at" datetime, "updated_at" datetime, primary key ("id"));

CREATE TABLE "ccs_developer_accounts" ("id" integer primary key autoincrement not null, "name" varchar not null, "email" varchar not null, "password" varchar not null, "active" tinyint(1) not null default '0', "can_clear_data" tinyint(1) not null default '0', "access_version" integer not null default '1', "authorized_by" integer not null, "created_at" datetime, "updated_at" datetime, "can_manage_accounts" tinyint(1) not null default '0', "archived_at" datetime, foreign key("authorized_by") references "users"("id") on delete restrict);

CREATE TABLE "ccs_developer_db_changes" ("id" integer primary key autoincrement not null, "operation_id" varchar not null, "developer_account_id" integer not null, "action" varchar not null, "table_name" varchar not null, "row_id" integer, "before_json" text, "after_json" text, "reason" text not null, "backup_id" varchar, "created_at" datetime, "updated_at" datetime);

CREATE TABLE "ccs_developer_db_permissions" ("id" integer primary key autoincrement not null, "developer_account_id" integer not null, "can_add" tinyint(1) not null default '0', "can_edit" tinyint(1) not null default '0', "can_delete" tinyint(1) not null default '0', "created_at" datetime, "updated_at" datetime);

CREATE TABLE "ccs_developer_events" ("id" integer primary key autoincrement not null, "developer_account_id" integer, "action" varchar not null, "details" text, "created_at" datetime, "updated_at" datetime, foreign key("developer_account_id") references "ccs_developer_accounts"("id") on delete set null);

CREATE TABLE "ccs_facebook_sync" ("id" integer not null, "page_id" varchar not null, "page_name" varchar not null default '', "api_version" varchar not null, "token_encrypted" text not null, "auto_sync" tinyint(1) not null default '0', "publish_new" tinyint(1) not null default '1', "include_reels" tinyint(1) not null default '1', "interval_minutes" integer not null default '60', "revision" integer not null default '1', "verified_at" datetime, "last_run_at" datetime, "last_success_at" datetime, "last_scheduler_at" datetime, "next_run_at" datetime, "last_status" varchar not null default 'ready', "last_message" text, "run_token" varchar, "lease_until" datetime, "created_at" datetime, "updated_at" datetime, primary key ("id"));

CREATE TABLE "ccs_facebook_video_sources" ("id" integer primary key autoincrement not null, "page_id" varchar not null, "video_id" varchar not null, "content_id" integer not null, "thumbnail_url" varchar, "created_at" datetime, "updated_at" datetime);

CREATE TABLE "ccs_feature_settings" ("key" varchar not null, "enabled" tinyint(1) not null default '0', primary key ("key"));

CREATE TABLE "ccs_invoice_cancellations" ("id" integer primary key autoincrement not null, "invoice_id" integer not null, "recorded_by" integer not null, "reason" text not null, "refund_lkr" numeric not null default '0', "goods_returned" tinyint(1) not null default '0', "request_token" varchar not null, "invoice_snapshot" text not null, "created_at" datetime, "updated_at" datetime);

CREATE TABLE "ccs_notification_reads" ("id" integer primary key autoincrement not null, "user_id" integer not null, "notification_key" varchar not null, "read_at" datetime not null, foreign key("user_id") references "users"("id") on delete cascade);

CREATE TABLE "ccs_payment_reversals" ("id" integer primary key autoincrement not null, "payment_id" integer not null, "recorded_by" integer not null, "reason" text not null, "created_at" datetime, "updated_at" datetime);

CREATE TABLE "ccs_rule_approvals" ("id" integer primary key autoincrement not null, "kind" varchar not null, "requested_by" integer not null, "fingerprint" varchar not null, "details" text not null, "status" varchar not null default 'pending', "decided_by" integer, "decision_reason" text, "expires_at" datetime, "consumed_at" datetime, "created_at" datetime, "updated_at" datetime);

CREATE TABLE "ccs_rule_submissions" ("id" integer primary key autoincrement not null, "token" varchar not null, "user_id" integer not null, "action" varchar not null, "fingerprint" varchar not null, "location" text not null, "created_at" datetime, "updated_at" datetime);

CREATE TABLE "ccs_rules_mutex" ("id" integer not null, "revision" integer not null default '0', primary key ("id"));

CREATE TABLE "ccs_staff_preferences" ("user_id" integer not null, "preferences" text not null, "created_at" datetime, "updated_at" datetime, foreign key("user_id") references "users"("id") on delete cascade, primary key ("user_id"));

CREATE TABLE "ccs_system_settings" ("key" varchar not null, "value" text not null, "created_at" datetime, "updated_at" datetime, primary key ("key"));

CREATE TABLE "ccs_test_imports" ("id" varchar not null, "batch_key" varchar not null, "data_date" date not null, "developer_account_id" integer not null, "state" varchar not null default 'imported', "record_ids" text not null, "fingerprint" varchar not null, "backup_id" varchar not null, "created_at" datetime, "updated_at" datetime, foreign key("developer_account_id") references "ccs_developer_accounts"("id") on delete restrict, primary key ("id"));

CREATE TABLE "ccs_website_content" ("id" integer primary key autoincrement not null, "kind" varchar not null, "slug" varchar not null, "title" varchar not null, "active" tinyint(1) not null default '1', "sort_order" integer not null default '0', "data" text not null, "revision" integer not null default '1', "updated_by" integer, "created_at" datetime, "updated_at" datetime);

CREATE TABLE "ccs_website_requests" ("id" integer primary key autoincrement not null, "submission_id" varchar not null, "public_reference" varchar not null, "payload_hash" varchar not null, "kind" varchar not null, "status" varchar not null default 'new', "name" varchar not null, "phone" varchar not null, "whatsapp" varchar, "vehicle" varchar, "registration_number" varchar, "chassis" varchar, "service" varchar, "reference" varchar, "message" text, "preferred_date" date, "preferred_time" varchar, "confirmed_date" date, "confirmed_time" varchar, "contact_consent" tinyint(1) not null default '0', "reminder_consent" tinyint(1) not null default '0', "source_page" varchar not null, "source_origin" varchar not null, "internal_notes" text, "customer_id" integer, "vehicle_id" integer, "repair_job_id" integer, "updated_by" integer, "version" integer not null default '1', "created_at" datetime, "updated_at" datetime, "email" varchar, "channel" varchar);

CREATE TABLE "ccs_website_settings" ("key" varchar not null, "value" text not null, "created_at" datetime, "updated_at" datetime, primary key ("key"));

CREATE TABLE "customer_portal_accounts" ("id" integer primary key autoincrement not null, "customer_id" integer not null, "username" varchar not null, "password" varchar not null, "active" tinyint(1) not null default '1', "access_version" integer not null default '1', "remember_token" varchar, "created_at" datetime, "updated_at" datetime, foreign key("customer_id") references "customers"("id") on delete restrict);

CREATE TABLE "customers" ("id" integer primary key autoincrement not null, "customer_code" varchar not null, "name" varchar not null, "phone" varchar, "whatsapp" varchar, "notes" text, "created_at" datetime, "updated_at" datetime, "deleted_at" datetime, "nic" varchar, "address" text, "rules_key" varchar, "is_system_walkin" tinyint(1) not null default '0', "email" varchar, "ccs_verified_email_hash" varchar);

CREATE TABLE "failed_jobs" ("id" integer primary key autoincrement not null, "uuid" varchar not null, "connection" varchar not null, "queue" varchar not null, "payload" text not null, "exception" text not null, "failed_at" datetime not null default CURRENT_TIMESTAMP);

CREATE TABLE "inventory_items" ("id" integer primary key autoincrement not null, "sku" varchar not null, "name" varchar not null, "condition" varchar, "quantity_on_hand" integer not null default ('0'), "reorder_level" integer not null default ('0'), "selling_price_lkr" numeric, "created_at" datetime, "updated_at" datetime, "has_serial" tinyint(1) not null default ('0'), "active" tinyint(1) not null default ('1'), "item_year" varchar, "supplier" varchar, "purchase_price_lkr" numeric, "barcode" varchar, "default_warranty_rule_id" integer, "category" varchar, "service_application" varchar, "is_battery_module" tinyint(1) not null default '0', "serial_on_sale" tinyint(1) not null default '0', foreign key("default_warranty_rule_id") references "warranty_rules"("id") on delete restrict);

CREATE TABLE "invoice_items" ("id" integer primary key autoincrement not null, "invoice_id" integer not null, "inventory_item_id" integer, "description" varchar not null, "quantity" numeric not null, "unit_price_lkr" numeric not null, "line_total_lkr" numeric not null, "created_at" datetime, "updated_at" datetime, "item_year" varchar, "item_condition" varchar, "item_supplier" varchar, "stock_unit_id" integer, "serial_number" varchar, "stock_managed" tinyint(1) not null default ('0'), "item_origin" varchar not null default ('manual'), "sale_warranty_rule_id" integer, "sale_warranty_snapshot" text, "is_battery_module" tinyint(1) not null default '0', "requires_serial" tinyint(1) not null default '0', foreign key("stock_unit_id") references "stock_units"("id") on delete restrict on update no action, foreign key("invoice_id") references "invoices"("id") on delete cascade on update no action, foreign key("inventory_item_id") references "inventory_items"("id") on delete set null on update no action, foreign key("sale_warranty_rule_id") references "warranty_rules"("id") on delete restrict);

CREATE TABLE "invoices" ("id" integer primary key autoincrement not null, "invoice_number" varchar not null, "repair_job_id" integer not null, "status" varchar not null default 'draft', "subtotal_lkr" numeric not null default '0', "discount_lkr" numeric not null default '0', "tax_lkr" numeric not null default '0', "total_lkr" numeric not null default '0', "issued_at" datetime, "created_at" datetime, "updated_at" datetime, "is_credit_sale" tinyint(1), "print_locale" varchar, "print_paper" varchar, "rules_discount_authorized_by" integer, "rules_payload_hash" varchar, "rules_request_token" varchar, foreign key("repair_job_id") references "repair_jobs"("id") on delete restrict);

CREATE TABLE "job_batches" ("id" varchar not null, "name" varchar not null, "total_jobs" integer not null, "pending_jobs" integer not null, "failed_jobs" integer not null, "failed_job_ids" text not null, "options" text, "cancelled_at" integer, "created_at" integer not null, "finished_at" integer, primary key ("id"));

CREATE TABLE "jobs" ("id" integer primary key autoincrement not null, "queue" varchar not null, "payload" text not null, "attempts" integer not null, "reserved_at" integer, "available_at" integer not null, "created_at" integer not null);

CREATE TABLE "migrations" ("id" integer primary key autoincrement not null, "migration" varchar not null, "batch" integer not null);

CREATE TABLE "password_reset_tokens" ("email" varchar not null, "token" varchar not null, "created_at" datetime, primary key ("email"));

CREATE TABLE "payments" ("id" integer primary key autoincrement not null, "invoice_id" integer not null, "amount_lkr" numeric not null, "method" varchar not null, "reference" varchar, "paid_at" datetime not null, "created_at" datetime, "updated_at" datetime, "request_token" varchar, "received_by_user_id" integer, foreign key("invoice_id") references "invoices"("id") on delete restrict on update no action, foreign key("received_by_user_id") references "users"("id") on delete set null);

CREATE TABLE "purchases" ("id" integer primary key autoincrement not null, "purchase_date" date not null, "module_name" varchar not null, "quantity" integer not null, "year" varchar, "condition" varchar, "supplier" varchar, "price_lkr" numeric not null, "is_credit" tinyint(1) not null default '0', "payment_date" date, "created_at" datetime, "updated_at" datetime);

CREATE TABLE "repair_jobs" ("id" integer primary key autoincrement not null, "job_number" varchar not null, "vehicle_id" integer not null, "assigned_user_id" integer, "status" varchar not null default 'new_enquiry', "complaint" text not null, "diagnosis" text, "recommended_work" text, "approved_work" text, "mileage_at_service_km" integer, "received_at" datetime, "completed_at" datetime, "created_at" datetime, "updated_at" datetime, "deleted_at" datetime, "job_category" varchar, "service_type" varchar, "fault_codes" text, "technician_name" varchar, "parts_notes" text, "estimated_minutes" integer, "next_service_date" date, "next_service_km" integer, "warranty_notes" text, "is_system_walkin" tinyint(1) not null default '0', foreign key("vehicle_id") references "vehicles"("id") on delete restrict, foreign key("assigned_user_id") references "users"("id") on delete set null);

CREATE TABLE "sessions" ("id" varchar not null, "user_id" integer, "ip_address" varchar, "user_agent" text, "payload" text not null, "last_activity" integer not null, primary key ("id"));

CREATE TABLE "stock_movements" ("id" integer primary key autoincrement not null, "inventory_item_id" integer not null, "repair_job_id" integer, "recorded_by" integer, "quantity_change" integer not null, "reason" varchar not null, "notes" text, "created_at" datetime, "updated_at" datetime, foreign key("inventory_item_id") references "inventory_items"("id") on delete restrict, foreign key("repair_job_id") references "repair_jobs"("id") on delete set null, foreign key("recorded_by") references "users"("id") on delete set null);

CREATE TABLE "stock_units" ("id" integer primary key autoincrement not null, "inventory_item_id" integer not null, "serial_number" varchar not null, "serial_key" varchar not null, "status" varchar not null default 'available', "invoice_id" integer, "created_at" datetime, "updated_at" datetime, foreign key("inventory_item_id") references "inventory_items"("id") on delete restrict, foreign key("invoice_id") references "invoices"("id") on delete restrict);

CREATE TABLE "users" ("id" integer primary key autoincrement not null, "name" varchar not null, "email" varchar not null, "email_verified_at" datetime, "password" varchar not null, "remember_token" varchar, "created_at" datetime, "updated_at" datetime, "ccs_role" varchar not null default 'legacy', "ccs_active" tinyint(1) not null default '1', "ccs_session_version" integer not null default '1', "ccs_archived_at" datetime);

CREATE TABLE "vehicles" ("id" integer primary key autoincrement not null, "customer_id" integer not null, "vehicle_code" varchar not null, "registration_number" varchar not null, "make" varchar not null, "model" varchar not null, "generation" varchar, "manufacture_year" integer, "colour" varchar, "current_mileage_km" integer, "created_at" datetime, "updated_at" datetime, "deleted_at" datetime, "rules_key" varchar, "is_system_walkin" tinyint(1) not null default '0', "registration_province" varchar, "chassis_number" varchar, "plate_kind" varchar, foreign key("customer_id") references "customers"("id") on delete restrict);

CREATE TABLE "warranties" ("id" integer primary key autoincrement not null, "repair_job_id" integer not null, "warranty_rule_id" integer, "starts_on" date, "expires_on" date, "mileage_limit_km" integer, "terms_snapshot" text, "created_at" datetime, "updated_at" datetime, "invoice_item_id" integer, "stock_sale_item_id" integer, foreign key("invoice_item_id") references "invoice_items"("id") on delete restrict on update no action, foreign key("repair_job_id") references "repair_jobs"("id") on delete restrict on update no action, foreign key("warranty_rule_id") references "warranty_rules"("id") on delete set null on update no action, foreign key("stock_sale_item_id") references "invoice_items"("id") on delete restrict);

CREATE TABLE "warranty_claims" ("id" integer primary key autoincrement not null, "warranty_id" integer not null, "created_by" integer not null, "status" varchar not null default 'pending', "received_on" date not null, "problem" text not null, "findings" text, "decision_notes" text, "decided_by" integer, "decided_at" datetime, "repair_job_id" integer, "completed_at" datetime, "created_at" datetime, "updated_at" datetime, foreign key("warranty_id") references "warranties"("id") on delete restrict, foreign key("created_by") references "users"("id") on delete restrict, foreign key("decided_by") references "users"("id") on delete restrict, foreign key("repair_job_id") references "repair_jobs"("id") on delete restrict);

CREATE TABLE "warranty_rules" ("id" integer primary key autoincrement not null, "name" varchar not null, "category" varchar not null, "duration_months" integer, "distance_km" integer, "limit_basis" varchar check ("limit_basis" in ('time_first', 'distance_first', 'whichever_first', 'custom')), "terms" text, "approved_by_owner" tinyint(1) not null default '0', "active" tinyint(1) not null default '0', "created_at" datetime, "updated_at" datetime, "coverage_kind" varchar not null default 'standard', "free_service_count" integer not null default '0', "package_key" varchar);

CREATE TABLE "warranty_service_visits" ("id" integer primary key autoincrement not null, "warranty_id" integer not null, "repair_job_id" integer not null, "recorded_by" integer not null, "service_date" date not null, "mileage_km" integer, "notes" text, "created_at" datetime, "updated_at" datetime, foreign key("warranty_id") references "warranties"("id") on delete restrict, foreign key("repair_job_id") references "repair_jobs"("id") on delete restrict, foreign key("recorded_by") references "users"("id") on delete restrict);

CREATE UNIQUE INDEX "battery_module_readings_battery_service_record_id_position_unique" on "battery_module_readings" ("battery_service_record_id", "position");

CREATE INDEX "battery_module_readings_serial_number_index" on "battery_module_readings" ("serial_number");

CREATE UNIQUE INDEX "battery_service_records_request_token_unique" on "battery_service_records" ("request_token");

CREATE INDEX "battery_service_records_vehicle_id_id_index" on "battery_service_records" ("vehicle_id", "id");

CREATE INDEX "cache_expiration_index" on "cache" ("expiration");

CREATE INDEX "cache_locks_expiration_index" on "cache_locks" ("expiration");

CREATE UNIQUE INDEX "ccs_booking_whatsapp_outbox_event_key_unique" on "ccs_booking_whatsapp_outbox" ("event_key");

CREATE INDEX "ccs_booking_whatsapp_outbox_request_id_index" on "ccs_booking_whatsapp_outbox" ("request_id");

CREATE INDEX "ccs_care_challenges_session_binding_index" on "ccs_care_challenges" ("session_binding");

CREATE UNIQUE INDEX "ccs_care_outbox_audit_id_unique" on "ccs_care_outbox" ("audit_id");

CREATE INDEX "ccs_customer_email_otps_email_hash_index" on "ccs_customer_email_otps" ("email_hash");

CREATE INDEX "ccs_customer_email_otps_expires_at_index" on "ccs_customer_email_otps" ("expires_at");

CREATE UNIQUE INDEX "ccs_developer_accounts_email_unique" on "ccs_developer_accounts" ("email");

CREATE UNIQUE INDEX "ccs_developer_db_changes_operation_id_unique" on "ccs_developer_db_changes" ("operation_id");

CREATE UNIQUE INDEX "ccs_developer_db_permissions_developer_account_id_unique" on "ccs_developer_db_permissions" ("developer_account_id");

CREATE UNIQUE INDEX "ccs_facebook_video_sources_page_id_video_id_unique" on "ccs_facebook_video_sources" ("page_id", "video_id");

CREATE UNIQUE INDEX "ccs_invoice_cancellations_invoice_id_unique" on "ccs_invoice_cancellations" ("invoice_id");

CREATE UNIQUE INDEX "ccs_invoice_cancellations_request_token_unique" on "ccs_invoice_cancellations" ("request_token");

CREATE UNIQUE INDEX "ccs_notification_reads_user_id_notification_key_unique" on "ccs_notification_reads" ("user_id", "notification_key");

CREATE UNIQUE INDEX "ccs_payment_reversals_payment_id_unique" on "ccs_payment_reversals" ("payment_id");

CREATE INDEX "ccs_rule_approvals_requested_by_fingerprint_status_index" on "ccs_rule_approvals" ("requested_by", "fingerprint", "status");

CREATE UNIQUE INDEX "ccs_rule_submissions_token_unique" on "ccs_rule_submissions" ("token");

CREATE UNIQUE INDEX "ccs_test_imports_batch_key_unique" on "ccs_test_imports" ("batch_key");

CREATE INDEX "ccs_website_content_kind_active_sort_order_index" on "ccs_website_content" ("kind", "active", "sort_order");

CREATE UNIQUE INDEX "ccs_website_content_slug_unique" on "ccs_website_content" ("slug");

CREATE INDEX "ccs_website_requests_confirmed_date_index" on "ccs_website_requests" ("confirmed_date");

CREATE INDEX "ccs_website_requests_kind_index" on "ccs_website_requests" ("kind");

CREATE INDEX "ccs_website_requests_phone_index" on "ccs_website_requests" ("phone");

CREATE UNIQUE INDEX "ccs_website_requests_public_reference_unique" on "ccs_website_requests" ("public_reference");

CREATE INDEX "ccs_website_requests_registration_number_index" on "ccs_website_requests" ("registration_number");

CREATE INDEX "ccs_website_requests_repair_job_id_index" on "ccs_website_requests" ("repair_job_id");

CREATE INDEX "ccs_website_requests_status_index" on "ccs_website_requests" ("status");

CREATE UNIQUE INDEX "ccs_website_requests_submission_id_unique" on "ccs_website_requests" ("submission_id");

CREATE UNIQUE INDEX "customer_portal_accounts_customer_id_unique" on "customer_portal_accounts" ("customer_id");

CREATE UNIQUE INDEX "customer_portal_accounts_username_unique" on "customer_portal_accounts" ("username");

CREATE UNIQUE INDEX "customers_customer_code_unique" on "customers" ("customer_code");

CREATE INDEX "customers_phone_index" on "customers" ("phone");

CREATE UNIQUE INDEX "customers_rules_key_unique" on "customers" ("rules_key");

CREATE INDEX "failed_jobs_connection_queue_failed_at_index" on "failed_jobs" ("connection", "queue", "failed_at");

CREATE UNIQUE INDEX "failed_jobs_uuid_unique" on "failed_jobs" ("uuid");

CREATE UNIQUE INDEX "inventory_items_barcode_unique" on "inventory_items" ("barcode");

CREATE UNIQUE INDEX "inventory_items_sku_unique" on "inventory_items" ("sku");

CREATE UNIQUE INDEX "invoices_invoice_number_unique" on "invoices" ("invoice_number");

CREATE INDEX "invoices_is_credit_sale_index" on "invoices" ("is_credit_sale");

CREATE UNIQUE INDEX "invoices_rules_request_token_unique" on "invoices" ("rules_request_token");

CREATE INDEX "jobs_queue_index" on "jobs" ("queue");

CREATE UNIQUE INDEX "payments_request_token_unique" on "payments" ("request_token");

CREATE UNIQUE INDEX "repair_jobs_job_number_unique" on "repair_jobs" ("job_number");

CREATE INDEX "repair_jobs_status_index" on "repair_jobs" ("status");

CREATE INDEX "sessions_last_activity_index" on "sessions" ("last_activity");

CREATE INDEX "sessions_user_id_index" on "sessions" ("user_id");

CREATE UNIQUE INDEX "stock_units_serial_key_unique" on "stock_units" ("serial_key");

CREATE INDEX "stock_units_status_index" on "stock_units" ("status");

CREATE UNIQUE INDEX "users_email_unique" on "users" ("email");

CREATE INDEX "vehicles_registration_number_index" on "vehicles" ("registration_number");

CREATE UNIQUE INDEX "vehicles_rules_key_unique" on "vehicles" ("rules_key");

CREATE UNIQUE INDEX "vehicles_vehicle_code_unique" on "vehicles" ("vehicle_code");

CREATE UNIQUE INDEX "warranties_stock_sale_item_id_unique" on "warranties" ("stock_sale_item_id");

CREATE INDEX "warranty_claims_status_created_at_index" on "warranty_claims" ("status", "created_at");

CREATE UNIQUE INDEX "warranty_rules_package_key_unique" on "warranty_rules" ("package_key");

CREATE UNIQUE INDEX "warranty_service_job_unique" on "warranty_service_visits" ("warranty_id", "repair_job_id");
