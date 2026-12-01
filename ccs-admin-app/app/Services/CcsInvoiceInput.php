<?php
namespace App\Services;
use Illuminate\Http\Request;
class CcsInvoiceInput{
 public function hash(Request $r):string{
  $keys=['repair_job_id','description','quantity','unit_price','inventory_item_id','stock_unit_id','manual_serial','expected_warranty_rule_id','discount','initial_received','initial_method','initial_reference'];
  if ((int)$r->input('displayed_tax_rate_bps', 0) > 0) $keys[] = 'displayed_tax_rate_bps';
  if(CcsRegisteredPos::direct($r))$keys=array_merge(['pos_customer_id','pos_vehicle_id'],array_slice($keys,1),['item_origin','item_year','item_condition','item_supplier','requires_serial','is_battery_module','module_voltage','module_position','is_credit_sale','invoice_locale']);
  return hash('sha256',json_encode($r->only($keys),JSON_UNESCAPED_UNICODE));
 }
}
