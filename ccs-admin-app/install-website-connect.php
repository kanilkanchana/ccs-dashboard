<?php
// Run from an existing Laravel project root. Additive patch; no business data changes.
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
$root=__DIR__;$changes=[];
function patchWebsite(string $relative,string $marker,string $needle,string $replacement): void {
 global $root,$changes;$path=$root.'/'.$relative;if(!is_file($path))throw new RuntimeException('Missing file: '.$relative);
 $source=$changes[$path]??file_get_contents($path);if(str_contains($source,$marker))return;
 if(substr_count($source,$needle)!==1)throw new RuntimeException('Unexpected structure in '.$relative.'. No patches applied.');$changes[$path]=str_replace($needle,$replacement,$source);
}
try{
 $path=$root.'/bootstrap/providers.php';if(!is_file($path))throw new RuntimeException('Copy this installer and the update files into your Laravel root first.');$source=file_get_contents($path);
 if(!str_contains($source,'CcsWebsiteServiceProvider::class')){if(!preg_match('/\];\s*\z/',$source))throw new RuntimeException('Unexpected provider list.');$changes[$path]=preg_replace('/\];\s*\z/',"    \\App\\Providers\\CcsWebsiteServiceProvider::class,\n];\n",$source);}
 patchWebsite('app/Services/CcsAdministration.php','CCS_WEBSITE_PERMISSIONS',"  if(str_starts_with(\$route,'ccs.customer-access'))", "  // CCS_WEBSITE_PERMISSIONS\n  if(str_starts_with(\$route,'ccs.website.'))return in_array(\$role,['cashier','manager','legacy'],true);\n  if(str_starts_with(\$route,'ccs.customer-access'))");
 patchWebsite('resources/views/ccs/partials/sidebar.blade.php','CCS_WEBSITE_NAV',"<nav aria-label=\"{{ __('Workshop Sections') }}\">", "<nav aria-label=\"{{ __('Workshop Sections') }}\">\n<!-- CCS_WEBSITE_NAV -->@if(\\Illuminate\\Support\\Facades\\Route::has('ccs.website.index') && app(\\App\\Services\\CcsAdministration::class)->can(auth()->user(),'ccs.website.index'))<a class=\"ccs-section-link\" href=\"{{ route('ccs.website.index') }}\"><span class=\"ccs-link-dot\"></span><span>Website Requests</span></a>@endif");
 patchWebsite('resources/views/ccs/dashboard.blade.php','CCS_WEBSITE_DASH',"@section('content')", "@section('content')\n<!-- CCS_WEBSITE_DASH -->@include('ccs.partials.website-summary')");
 patchWebsite('resources/views/ccs/settings.blade.php','CCS_WEBSITE_SETTINGS_LINK',"<h2>{{ __('Management') }}</h2>\n@if(\$owner)", "<h2>{{ __('Management') }}</h2>\n<!-- CCS_WEBSITE_SETTINGS_LINK -->@if(\\Illuminate\\Support\\Facades\\Route::has('ccs.settings.website.index') && \$owner)<a href=\"{{ route('ccs.settings.website.index') }}\"><span class=\"settings-icon\">↗</span>Website Connection</a>@endif\n@if(\$owner)");
 patchWebsite('resources/views/developer/layout.blade.php','CCS_WEBSITE_DEV_NAV','<nav>',"<nav><!-- CCS_WEBSITE_DEV_NAV -->@if(\\Illuminate\\Support\\Facades\\Route::has('developer.website.index'))<a href=\"{{ route('developer.website.index') }}\">Website Controls</a>@endif");
 patchWebsite('app/Services/CcsStaffNotifications.php','CCS_WEBSITE_NOTIFICATIONS',"  \$read=DB::table('ccs_notification_reads')", "  // CCS_WEBSITE_NOTIFICATIONS\n  \$items=array_merge(\$items,app(\\App\\Services\\CcsWebsiteNotifications::class)->items(\$user));\n  \$read=DB::table('ccs_notification_reads')");
 $backup=$root.'/storage/app/private/website-connect-install-'.date('Ymd-His').'-'.bin2hex(random_bytes(3));
 if($changes&&!mkdir($backup,0700,true)&&!is_dir($backup))throw new RuntimeException('Cannot create a private code backup.');
 foreach($changes as $path=>$data){$dest=$backup.'/'.str_replace(['/','\\'],'__',substr($path,strlen($root)+1));if(!copy($path,$dest))throw new RuntimeException('Backup failed; no patches applied.');}
 foreach($changes as $path=>$data){$tmp=$path.'.website.tmp';if(file_put_contents($tmp,$data,LOCK_EX)===false||!rename($tmp,$path))throw new RuntimeException('Could not update '.$path.'. Original copies are in '.$backup);}
 echo 'Website connection installed: '.count($changes)." existing files patched. Re-running is safe.\nRun: php artisan migrate --path=database/migrations/2026_10_29_000025_create_website_requests.php\nThen: php artisan optimize:clear\nOwner settings: /ccs/settings/website | Inbox: /ccs/website-requests | Developer: /developer/website\n";
}catch(Throwable $e){fwrite(STDERR,$e->getMessage()."\n");exit(1);}
