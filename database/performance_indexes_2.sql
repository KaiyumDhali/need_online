-- Performance indexes, part 2 (MariaDB). Safe to re-run. Take a backup first.
ALTER TABLE `requisitions`
  ADD INDEX IF NOT EXISTS `idx_req_invoice_no` (`invoice_no`(40)),
  ADD INDEX IF NOT EXISTS `idx_req_status_invoice` (`status`, `invoice_no`(40)),
  ADD INDEX IF NOT EXISTS `idx_req_date` (`stock_date`);

ALTER TABLE `orders`
  ADD INDEX IF NOT EXISTS `idx_orders_customer` (`customer_id`),
  ADD INDEX IF NOT EXISTS `idx_orders_date` (`order_date`),
  ADD INDEX IF NOT EXISTS `idx_orders_status` (`status`);

ALTER TABLE `order_details`
  ADD INDEX IF NOT EXISTS `idx_od_order` (`order_id`),
  ADD INDEX IF NOT EXISTS `idx_od_product` (`product_id`),
  ADD INDEX IF NOT EXISTS `idx_od_date` (`stock_date`);

ALTER TABLE `employee_delayin_earlyouts`
  ADD INDEX IF NOT EXISTS `idx_delay_emp_date` (`employee_id`, `date`);

ALTER TABLE `employee_leave_entries`
  ADD INDEX IF NOT EXISTS `idx_leave_emp_final` (`employee_id`, `final_status`);

ALTER TABLE `payrolls`
  ADD INDEX IF NOT EXISTS `idx_payroll_emp_date` (`employee_id`, `effective_date`);

ALTER TABLE `monthly_salaries`
  ADD INDEX IF NOT EXISTS `idx_ms_emp_month` (`employee_id`, `salary_month`);

ALTER TABLE `monthly_salary_details`
  ADD INDEX IF NOT EXISTS `idx_msd_salary` (`monthly_salary_id`);

ALTER TABLE `employee_ledgers`
  ADD INDEX IF NOT EXISTS `idx_empledger_emp_date` (`employee_id`, `date`);

ALTER TABLE `holidays`
  ADD INDEX IF NOT EXISTS `idx_holidays_date` (`date`, `end_date`);
