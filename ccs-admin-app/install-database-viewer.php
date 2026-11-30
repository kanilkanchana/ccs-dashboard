<?php
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
$base=__DIR__;$provider=$base.'/bootstrap/providers.php';$layout=$base.'/resources/views/developer/layout.blade.php';
if(!is_file($provider)||!is_file($layout)){fwrite(STDERR,"Existing CCS developer portal required.\n");exit(1);}
$p=file_get_contents($provider);$v=file_get_contents($layout);$class='\\App\\Providers\\CcsDatabaseViewerServiceProvider::class';
if(!str_contains($p,$class)){ $pos=strrpos($p,'];');if($pos===false){fwrite(STDERR,"Unrecognized providers file. No changes made.\n");exit(1);}$p=substr_replace($p,"    $class,\n",$pos,0);}
$marker='<!-- CCS_DATABASE_VIEWER -->';if(!str_contains($v,$marker)){if(!str_contains($v,'</nav>')){fwrite(STDERR,"Unrecognized developer layout. No changes made.\n");exit(1);}$v=str_replace('</nav>',$marker.'@if(\\Illuminate\\Support\\Facades\\Route::has(\'developer.database\'))<a href="{{ route(\'developer.database\') }}">Database Explorer</a>@endif</nav>',$v);}
$backup=$base.'/storage/app/private/database-viewer-code-'.date('Ymd-His').'-'.bin2hex(random_bytes(3));mkdir($backup,0700,true);copy($provider,$backup.'/providers.php');copy($layout,$backup.'/layout.blade.php');file_put_contents($provider,$p);file_put_contents($layout,$v);echo "Database Explorer installed. Run php artisan optimize:clear. No database changes.\n";
