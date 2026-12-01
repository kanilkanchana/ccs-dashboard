<?php

namespace App\Http\Controllers;

use App\Services\CcsAdministration;
use App\Services\CcsRuleGuard;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

final class CcsStockR68Controller extends Controller
{
    public function restock(Request $request, int $id)
    {
        abort_unless(app(CcsAdministration::class)->can($request->user('web'), 'ccs.stock.receive', 'POST'), 403);
        $part = DB::table('inventory_items')->where('id', $id)->first();
        abort_unless($part, 404);
        $version = app(CcsRuleGuard::class)->version(['inventory_items', $id]);
        return view('ccs.r68-restock', compact('part', 'version'));
    }

    public function movements(Request $request)
    {
        abort_unless(app(CcsAdministration::class)->can($request->user('web'), 'ccs.stock'), 403);
        $d = $request->validate([
            'date' => ['nullable','date_format:Y-m-d'],
            'q' => ['nullable','string','max:150'],
            'direction' => ['nullable','in:in,out'],
            'page' => ['nullable','integer','min:1','max:100000'],
            'print' => ['nullable','in:1'],
        ]);
        $tz = 'Asia/Colombo';
        $today = now($tz)->toDateString();
        $date = $d['date'] ?? $today;
        $day = Carbon::createFromFormat('!Y-m-d', $date, $tz);
        // Laravel's recorded timestamps are UTC in the source configuration.
        $storageTz = config('app.timezone', 'UTC');
        $start = $day->copy()->setTimezone($storageTz)->toDateTimeString();
        $end = $day->copy()->addDay()->setTimezone($storageTz)->toDateTimeString();
        $base = DB::table('stock_movements as m')
            ->leftJoin('inventory_items as i', 'i.id', '=', 'm.inventory_item_id')
            ->leftJoin('users as u', 'u.id', '=', 'm.recorded_by')
            ->leftJoin('repair_jobs as j', 'j.id', '=', 'm.repair_job_id')
            ->where('m.created_at', '>=', $start)->where('m.created_at', '<', $end);
        $q = trim($d['q'] ?? '');
        if ($q !== '') {
            $base->where(function ($query) use ($q) {
                $like = '%'.$q.'%';
                $query->where('i.name', 'like', $like)->orWhere('i.sku', 'like', $like)
                    ->orWhere('i.barcode', 'like', $like)->orWhere('u.name', 'like', $like)
                    ->orWhere('j.job_number', 'like', $like)->orWhere('m.notes', 'like', $like);
            });
        }
        // Summary is for the chosen date/search, regardless of direction filter.
        $summary = (clone $base)->selectRaw("COUNT(*) as entries,
            COALESCE(SUM(CASE WHEN m.quantity_change > 0 THEN m.quantity_change ELSE 0 END),0) as units_in,
            COALESCE(SUM(CASE WHEN m.quantity_change < 0 THEN -m.quantity_change ELSE 0 END),0) as units_out,
            COALESCE(SUM(CASE WHEN m.reason = 'stock_received' AND m.quantity_change > 0 THEN m.quantity_change ELSE 0 END),0) as received,
            COALESCE(SUM(CASE WHEN m.reason = 'pos_reserved' AND m.quantity_change < 0 THEN -m.quantity_change ELSE 0 END),0) as reserved,
            COALESCE(SUM(CASE WHEN m.reason = 'pos_sale' AND m.quantity_change < 0 THEN -m.quantity_change ELSE 0 END),0) as pos_sale,
            COALESCE(SUM(CASE WHEN m.reason = 'pos_reservation_sold' THEN 1 ELSE 0 END),0) as finalized_lines")->first();
        $direction = $d['direction'] ?? '';
        if ($direction === 'in') $base->where('m.quantity_change', '>', 0);
        if ($direction === 'out') $base->where('m.quantity_change', '<', 0);
        $query = $base->select(['m.id','m.inventory_item_id','m.quantity_change','m.reason','m.notes','m.created_at','m.recorded_by','m.repair_job_id', 'i.name as item_name','i.sku as item_code','u.name as staff_name','j.job_number'])
            ->orderByDesc('m.created_at')->orderByDesc('m.id');
        // CCS_R70_PRINT_QUERY - use the same authorized, date/search/direction-filtered query.
        if ($request->boolean('print')) {
            $rows = $query->limit(5001)->get();
            abort_if($rows->count() > 5000, 422, 'More than 5,000 matching movements. Narrow the search or movement filter before printing. No partial report was generated.');
            return view('ccs.r70-stock-print', compact('rows','summary','date','q','direction','storageTz'));
        }
        $rows = $query->paginate(25)->withQueryString();
        $prev = $day->copy()->subDay()->toDateString();
        $next = $day->copy()->addDay()->toDateString();
        return view('ccs.r68-stock-movements', compact('rows','summary','date','today','prev','next','q','direction','storageTz'));
    }
}
