-- Performance indexes for need_online (MariaDB). Safe to run more than once (IF NOT EXISTS).
-- Take a backup first. Run in phpMyAdmin > SQL tab.

ALTER TABLE `stocks`
  ADD INDEX IF NOT EXISTS `idx_stocks_invoice_no` (`invoice_no`(40)),
  ADD INDEX IF NOT EXISTS `idx_stocks_challan_no` (`delivery_challan_no`(40)),
  ADD INDEX IF NOT EXISTS `idx_stocks_type_date` (`stock_type`, `stock_date`),
  ADD INDEX IF NOT EXISTS `idx_stocks_date` (`stock_date`),
  ADD INDEX IF NOT EXISTS `idx_stocks_customer_inv` (`customer_id`, `invoice_no`(40));

ALTER TABLE `finance_transactions`
  ADD INDEX IF NOT EXISTS `idx_ft_voucher_no` (`voucher_no`(40)),
  ADD INDEX IF NOT EXISTS `idx_ft_invoice_no` (`invoice_no`(40)),
  ADD INDEX IF NOT EXISTS `idx_ft_challan_no` (`delivery_challan_no`(40)),
  ADD INDEX IF NOT EXISTS `idx_ft_voucher_date` (`voucher_date`),
  ADD INDEX IF NOT EXISTS `idx_ft_transaction_date` (`transaction_date`),
  ADD INDEX IF NOT EXISTS `idx_ft_acc_name_bal` (`to_acc_name`(60), `balance_type`),
  ADD INDEX IF NOT EXISTS `idx_ft_type_date` (`type`, `voucher_date`);

ALTER TABLE `finance_accounts`
  ADD INDEX IF NOT EXISTS `idx_fa_group_status` (`account_group_code`, `account_status`),
  ADD INDEX IF NOT EXISTS `idx_fa_name` (`account_name`(100));

ALTER TABLE `products`
  ADD INDEX IF NOT EXISTS `idx_products_code` (`product_code`(50)),
  ADD INDEX IF NOT EXISTS `idx_products_saleable` (`is_saleable`, `status`),
  ADD INDEX IF NOT EXISTS `idx_products_type` (`type_id`);

ALTER TABLE `customers`
  ADD INDEX IF NOT EXISTS `idx_customers_ac_id` (`ac_id`),
  ADD INDEX IF NOT EXISTS `idx_customers_status` (`status`);

ALTER TABLE `customer_ledgers`
  ADD INDEX IF NOT EXISTS `idx_cl_invoice_no` (`invoice_no`(40)),
  ADD INDEX IF NOT EXISTS `idx_cl_date` (`ledger_date`);

ALTER TABLE `supplier_ledgers`
  ADD INDEX IF NOT EXISTS `idx_sl_invoice_no` (`invoice_no`(40)),
  ADD INDEX IF NOT EXISTS `idx_sl_date` (`ledger_date`);

ALTER TABLE `attendances`
  ADD INDEX IF NOT EXISTS `idx_att_emp_date` (`employee_code`(30), `date_only_record`),
  ADD INDEX IF NOT EXISTS `idx_att_date` (`date_only_record`);

ALTER TABLE `employees`
  ADD INDEX IF NOT EXISTS `idx_emp_code` (`employee_code`(30)),
  ADD INDEX IF NOT EXISTS `idx_emp_status` (`status`);

ALTER TABLE `emp_postings`
  ADD INDEX IF NOT EXISTS `idx_empposting_employee` (`employee_id`);

ALTER TABLE `activity_log`
  ADD INDEX IF NOT EXISTS `idx_actlog_subject` (`subject_type`(100), `subject_id`),
  ADD INDEX IF NOT EXISTS `idx_actlog_causer` (`causer_type`(100), `causer_id`);
