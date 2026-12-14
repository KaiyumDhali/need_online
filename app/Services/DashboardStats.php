<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * All numbers shown on the admin dashboard, computed in a handful of grouped
 * queries and cached for a short time (was ~22 separate full-table queries
 * running inside the Blade view on every page load).
 */
class DashboardStats
{
    const CACHE_SECONDS = 60;

    public static function get(): array
    {
        $key = 'dashboard_stats_' . now()->toDateString();

        return Cache::remember($key, self::CACHE_SECONDS, fn () => self::compute());
    }

    private static function compute(): array
    {
        $now        = now();
        $today      = $now->toDateString();
        $dayStart   = $now->copy()->startOfDay()->toDateTimeString();
        $dayEnd     = $now->copy()->addDay()->startOfDay()->toDateTimeString();
        $yearStart  = $now->copy()->startOfYear()->toDateTimeString();
        $yearEnd    = $now->copy()->addYear()->startOfYear()->toDateTimeString();
        $monthStart = $now->copy()->startOfMonth()->toDateTimeString();
        $monthEnd   = $now->copy()->addMonth()->startOfMonth()->toDateTimeString();

        // counts
        $coustomerCount = DB::table('finance_accounts')
            ->where('account_status', 1)->where('account_group_code', '100020001')->count();
        $supplierCount = DB::table('finance_accounts')
            ->where('account_status', 1)->where('account_group_code', '400010001')->count();
        $productCount = DB::table('products')->where('status', 1)->count();

        // sales / purchase totals in ONE pass over stocks
        $t = DB::table('stocks')->selectRaw("
            SUM(CASE WHEN invoice_no LIKE 'INV%' THEN stock_out_total_amount ELSE 0 END) AS total_out,
            SUM(CASE WHEN invoice_no LIKE 'INV%' AND stock_date >= ? AND stock_date < ? THEN stock_out_total_amount ELSE 0 END) AS today_out,
            SUM(CASE WHEN invoice_no LIKE 'PUR%' THEN stock_in_total_amount ELSE 0 END) AS total_in,
            SUM(CASE WHEN invoice_no LIKE 'PUR%' AND stock_date >= ? AND stock_date < ? THEN stock_in_total_amount ELSE 0 END) AS today_in
        ", [$dayStart, $dayEnd, $dayStart, $dayEnd])->first();

        // invoice-level discount counted once per invoice (first row of the invoice)
        $todayInvoiceDiscount = (float) DB::table('stocks')
            ->where('invoice_no', 'like', 'INV%')
            ->where('stock_date', '>=', $dayStart)->where('stock_date', '<', $dayEnd)
            ->whereRaw('id = (SELECT MIN(s2.id) FROM stocks s2 WHERE s2.invoice_no = stocks.invoice_no)')
            ->sum('inv_discount');

        // purchase VAT, once per (invoice, vat) pair
        $vat = DB::selectOne("
            SELECT
                COALESCE(SUM(vat_amount), 0) AS total_vat,
                COALESCE(SUM(CASE WHEN has_today = 1 THEN vat_amount ELSE 0 END), 0) AS today_vat
            FROM (
                SELECT invoice_no, vat_amount, MAX(stock_date >= ? AND stock_date < ?) AS has_today
                FROM stocks
                WHERE invoice_no LIKE 'PUR%'
                GROUP BY invoice_no, vat_amount
            ) v
        ", [$dayStart, $dayEnd]);

        // sales per month (this year)
        $salesData = DB::table('stocks')
            ->selectRaw('MONTH(stock_date) AS month, SUM(stock_out_total_amount) AS total')
            ->where('stock_date', '>=', $yearStart)->where('stock_date', '<', $yearEnd)
            ->where('invoice_no', 'like', 'INV%')
            ->groupBy(DB::raw('MONTH(stock_date)'))->orderBy('month')->get();

        // orders
        $orderList = DB::table('orders')
            ->leftJoin('finance_accounts', 'finance_accounts.id', '=', 'orders.customer_id')
            ->select('orders.*', 'finance_accounts.account_name')
            ->orderByDesc('orders.id')->limit(5)->get();

        $orderData = DB::table('orders')
            ->join('order_details', 'orders.id', '=', 'order_details.order_id')
            ->selectRaw('DAY(orders.order_date) AS day, SUM(order_details.stock_out_total_amount) AS total')
            ->where('orders.order_date', '>=', $monthStart)->where('orders.order_date', '<', $monthEnd)
            ->groupBy('day')->orderBy('day')->get();

        // cash today
        $cash = DB::table('finance_transactions')
            ->where('voucher_date', $today)
            ->whereIn('type', ['CR', 'CP'])
            ->selectRaw("
                SUM(CASE WHEN type = 'CR' AND balance_type = 'Cr' THEN amount ELSE 0 END) AS received,
                SUM(CASE WHEN type = 'CP' AND balance_type = 'Dr' THEN amount ELSE 0 END) AS paid
            ")->first();

        return [
            'coustomerCount'          => $coustomerCount,
            'supplierCount'           => $supplierCount,
            'productCount'            => $productCount,
            'total_stock_out_amount'  => (float) $t->total_out,
            'today_stock_out_amount'  => (float) $t->today_out - $todayInvoiceDiscount,
            'total_stock_in_amount'   => (float) $t->total_in,
            'today_stock_in_amount'   => (float) $t->today_in,
            'total_pur_vat'           => (float) $vat->total_vat,
            'today_pur_vat'           => (float) $vat->today_vat,
            'months'                  => $salesData->pluck('month'),
            'totals'                  => $salesData->pluck('total'),
            'orderList'               => $orderList,
            'orderDays'               => $orderData->pluck('day'),
            'orderTotals'             => $orderData->pluck('total'),
            'todayReceivedAmount'     => (float) ($cash->received ?? 0),
            'todayPaymentAmount'      => (float) ($cash->paid ?? 0),
        ];
    }
}
