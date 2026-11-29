<?php
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
$root=__DIR__;
foreach(['resources/views/ccs/partials/compact-pagination.blade.php','public/ccs-ui/workspace-v75.js','artisan','resources/views/ccs/layout.blade.php','resources/views/ccs/partials/workspace-toolbar.blade.php','public/ccs-ui/workspace-v72.css','public/ccs-ui/workspace-v71.js','app/Services/CcsJobBillingGate.php','app/Http/Controllers/CcsAdminController.php','app/Http/Controllers/CcsBillingController.php','app/Http/Controllers/CcsSettingsController.php'] as $file){if(!is_file($root.'/'.$file)){fwrite(STDERR,"Missing $file. Merge laravel-update contents into the existing Laravel project root first.\n");exit(1);}}
foreach(['resources/views/ccs/layout.blade.php'=>'workspace-v72.css','app/Http/Controllers/CcsAdminController.php'=>'CcsJobBillingGate','app/Http/Controllers/CcsBillingController.php'=>'CcsJobBillingGate','app/Http/Controllers/CcsSettingsController.php'=>'default2'] as $file=>$marker){if(!str_contains(file_get_contents($root.'/'.$file),$marker)){fwrite(STDERR,"Update incomplete: $file. Stop and check uploaded files.\n");exit(1);}}
$process=proc_open([PHP_BINARY,$root.'/artisan','optimize:clear'],[0=>STDIN,1=>STDOUT,2=>STDERR],$pipes,$root);
if(!is_resource($process)){fwrite(STDERR,"Could not run artisan. Run php artisan optimize:clear manually.\n");exit(1);}
$status=proc_close($process);if($status!==0)exit($status);
echo "CCS v77 installed. No migrations or data reset performed. Open /ccs and Ctrl+F5.\nChoose CCS Default 2 in System Settings / Theme for yellow sidebar and midnight background.\nOnly Ready / Completed jobs can be billed. POS saves a draft; payment is recorded only after explicit Finalize. Existing issued-invoice payments are unchanged.\n";
