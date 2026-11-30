<?php

namespace App\Services;

use Illuminate\Support\Facades\{DB,Schema,Route};

class CcsWebsiteNotifications
{
    private function pending($user)
    {
        if (!$user || !Schema::hasTable('ccs_website_requests') || !Route::has('ccs.website.show')
            || !in_array(app(CcsAdministration::class)->role($user), ['owner','manager','legacy','cashier'], true)) {
            return null;
        }
        return DB::table('ccs_website_requests')->where('status', 'new')->whereNull('customer_id')->whereNull('repair_job_id');
    }

    public function pendingCount($user): int
    {
        return $this->pending($user)?->count() ?? 0;
    }

    public function items($user): array
    {
        $query = $this->pending($user);
        return $query ? $query->orderByDesc('id')->limit(20)->get()->map(fn($i)=>[
            'key'=>'website:'.$i->id,'type'=>'website','title'=>'New website '.$i->kind,
            'text'=>$i->public_reference.' · '.$i->name,'url'=>route('ccs.website.show',$i->id),'date'=>$i->created_at,
        ])->all() : [];
    }
}