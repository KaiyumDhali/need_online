<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Performance indexes. Safe to run more than once: each index is skipped if the
 * table/column is missing or an index with that name already exists.
 * Prefix lengths are used on varchar columns to keep the keys small and fast.
 */
return new class extends Migration
{
    private function indexes(): array
    {
        return [
            // table => [index_name => [column spec, ...]]
            'stocks' => [
                'idx_stocks_invoice_no'  => ['invoice_no(40)'],
                'idx_stocks_challan_no'  => ['delivery_challan_no(40)'],
                'idx_stocks_type_date'   => ['stock_type', 'stock_date'],
                'idx_stocks_date'        => ['stock_date'],
                'idx_stocks_customer_inv' => ['customer_id', 'invoice_no(40)'],
            ],
            'finance_transactions' => [
                'idx_ft_voucher_no'      => ['voucher_no(40)'],
                'idx_ft_invoice_no'      => ['invoice_no(40)'],
                'idx_ft_challan_no'      => ['delivery_challan_no(40)'],
                'idx_ft_voucher_date'    => ['voucher_date'],
                'idx_ft_transaction_date' => ['transaction_date'],
                'idx_ft_acc_name_bal'    => ['to_acc_name(60)', 'balance_type'],
                'idx_ft_type_date'       => ['type', 'voucher_date'],
            ],
            'finance_accounts' => [
                'idx_fa_group_status'    => ['account_group_code', 'account_status'],
                'idx_fa_name'            => ['account_name(100)'],
            ],
            'products' => [
                'idx_products_code'      => ['product_code(50)'],
                'idx_products_saleable'  => ['is_saleable', 'status'],
                'idx_products_type'      => ['type_id'],
            ],
            'customers' => [
                'idx_customers_ac_id'    => ['ac_id'],
                'idx_customers_status'   => ['status'],
            ],
            'customer_ledgers' => [
                'idx_cl_invoice_no'      => ['invoice_no(40)'],
                'idx_cl_date'            => ['ledger_date'],
            ],
            'supplier_ledgers' => [
                'idx_sl_invoice_no'      => ['invoice_no(40)'],
                'idx_sl_date'            => ['ledger_date'],
            ],
            'attendances' => [
                'idx_att_emp_date'       => ['employee_code(30)', 'date_only_record'],
                'idx_att_date'           => ['date_only_record'],
            ],
            'employees' => [
                'idx_emp_code'           => ['employee_code(30)'],
                'idx_emp_status'         => ['status'],
            ],
            'emp_postings' => [
                'idx_empposting_employee' => ['employee_id'],
            ],
            'activity_log' => [
                'idx_actlog_subject'     => ['subject_type(100)', 'subject_id'],
                'idx_actlog_causer'      => ['causer_type(100)', 'causer_id'],
            ],
        ];
    }

    private function indexExists(string $table, string $name): bool
    {
        return DB::table('information_schema.statistics')
            ->where('table_schema', DB::raw('DATABASE()'))
            ->where('table_name', $table)
            ->where('index_name', $name)
            ->exists();
    }

    public function up(): void
    {
        foreach ($this->indexes() as $table => $list) {
            if (!Schema::hasTable($table)) {
                continue;
            }
            foreach ($list as $name => $cols) {
                $plain = array_map(fn ($c) => preg_replace('/\(\d+\)$/', '', $c), $cols);
                if (!Schema::hasColumns($table, $plain) || $this->indexExists($table, $name)) {
                    continue;
                }
                $colSql = implode(', ', array_map(function ($c) {
                    return preg_match('/^(\w+)\((\d+)\)$/', $c, $m) ? "`{$m[1]}`({$m[2]})" : "`$c`";
                }, $cols));
                DB::statement("ALTER TABLE `$table` ADD INDEX `$name` ($colSql)");
            }
        }
    }

    public function down(): void
    {
        foreach ($this->indexes() as $table => $list) {
            if (!Schema::hasTable($table)) {
                continue;
            }
            foreach (array_keys($list) as $name) {
                if ($this->indexExists($table, $name)) {
                    DB::statement("ALTER TABLE `$table` DROP INDEX `$name`");
                }
            }
        }
    }
};
