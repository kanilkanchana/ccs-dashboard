<?php
// CCS v97. CLI only. Keeps the existing Laravel application, users and business data.
if(PHP_SAPI!=='cli'){http_response_code(403);exit('Run this installer using SSH.');}
$package=__DIR__;$root=null;foreach([$package,$package.'/../ccs-admin-app',$package.'/../../ccs-admin-app'] as $p)if(is_file($p.'/artisan')&&is_file($p.'/app/Services/CcsAdministration.php')){$root=realpath($p);break;}
if(!$root){fwrite(STDERR,"Private Laravel project not found. Put this package in ccs-admin-app or public_html.\n");exit(1);}
$options=getopt('',['site-root:','site-url:','admin-url:','check']);$site=$options['site-root']??dirname($root).'/public_html';$siteUrl=rtrim($options['site-url']??'https://ccssolutions.store','/');$adminUrl=rtrim($options['admin-url']??'https://admin.ccssolutions.store','/');
foreach([$siteUrl,$adminUrl] as $u)if(!filter_var($u,FILTER_VALIDATE_URL)||parse_url($u,PHP_URL_SCHEME)!=='https')throw new RuntimeException('Use complete HTTPS site URLs.');
if(!is_dir($package.'/laravel-update')||!is_dir($package.'/website'))throw new RuntimeException('Extract the COMPLETE v97 ZIP beside this installer first.');
if(!is_file($site.'/index.html'))throw new RuntimeException('Website index.html not found. Supply --site-root=/absolute/website/root. Nothing changed.');
chdir($root);require $root.'/vendor/autoload.php';
$files=[];foreach(new RecursiveIteratorIterator(new RecursiveDirectoryIterator($package.'/laravel-update',FilesystemIterator::SKIP_DOTS)) as $f)if($f->isFile()){$rel=substr($f->getPathname(),strlen($package.'/laravel-update/'));$files[$root.'/'.$rel]=file_get_contents($f);}
$routePath=$root.'/routes/web.php';$routes=file_get_contents($routePath);$require="require __DIR__.'/ccs_website_content.php';";
if(!str_contains($routes,"ccs_website_content.php")){$needle='\\App\\Services\\CcsUiRoutes::register(app(\'router\'));';if(str_contains($routes,$needle))$routes=str_replace($needle,$require."\n".$needle,$routes);else $routes.="\n".$require."\n";}$files[$routePath]=$routes;
$sidebar=$root.'/resources/views/ccs/partials/sidebar.blade.php';$nav=file_get_contents($sidebar);if(!str_contains($nav,"'Website Content'")){$pattern="~(\['ccs\\.website\\.index','Website Requests'.*?\],)~"; $entry="\n ['ccs.website.content','Website Content','grid',['ccs.website.content*']],";$nav=preg_replace_callback($pattern,fn($m)=>$m[0].$entry,$nav,1,$count);if(!$count)throw new RuntimeException('Could not find Website Requests navigation. Nothing changed.');}$files[$sidebar]=$nav;
$seedPath=$root.'/database/seeders/ccs-content-original.json';$files[$seedPath]=str_replace('https://ccssolutions.store/',$siteUrl.'/',$files[$seedPath]);
foreach(new RecursiveIteratorIterator(new RecursiveDirectoryIterator($package.'/website',FilesystemIterator::SKIP_DOTS)) as $f)if($f->isFile()){$rel=substr($f->getPathname(),strlen($package.'/website/'));$text=file_get_contents($f);if(str_ends_with($rel,'.html'))$text=str_replace('https://admin.ccssolutions.store/website-content.js',$adminUrl.'/website-content.js',$text);$files[$site.'/'.$rel]=$text;}
$compiler=new Illuminate\View\Compilers\BladeCompiler(new Illuminate\Filesystem\Filesystem,sys_get_temp_dir());foreach($files as $target=>$text){if(str_ends_with($target,'.blade.php'))token_get_all($compiler->compileString($text),TOKEN_PARSE);elseif(str_ends_with($target,'.php'))token_get_all($text,TOKEN_PARSE);}
if(isset($options['check'])){echo "v97 paths and PHP/Blade checks passed. No files or data changed.\n";exit;}
$app=require $root.'/bootstrap/app.php';$kernel=$app->make(Illuminate\Contracts\Console\Kernel::class);$kernel->bootstrap();
$backup=$root.'/storage/app/ccs-code-backups/v97-'.date('Ymd-His').'-'.bin2hex(random_bytes(3));mkdir($backup,0750,true);
// Consistent SQLite snapshot before adding the CMS table. Other database drivers keep existing tables untouched.
if(Illuminate\Support\Facades\DB::connection()->getDriverName()==='sqlite')Illuminate\Support\Facades\DB::statement('VACUUM INTO '.Illuminate\Support\Facades\DB::connection()->getPdo()->quote($backup.'/database-before-v97.sqlite'));
$manifest=[];$changed=0;try{
 foreach($files as $target=>$bytes){if(is_file($target)&&hash_file('sha256',$target)===hash('sha256',$bytes))continue;$copy='files/'.str_pad((string)count($manifest),5,'0',STR_PAD_LEFT);if(is_file($target)){@mkdir(dirname($backup.'/'.$copy),0750,true);if(!copy($target,$backup.'/'.$copy))throw new RuntimeException('Backup failed: '.$target);$manifest[$target]=$copy;}else $manifest[$target]=null;if(!is_dir(dirname($target)))mkdir(dirname($target),0755,true);if(file_put_contents($target,$bytes,LOCK_EX)===false)throw new RuntimeException('Write failed: '.$target);$changed++;}
 file_put_contents($backup.'/files.json',json_encode($manifest,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES));
 $code=$kernel->call('migrate',['--path'=>'database/migrations/2026_11_06_000097_create_ccs_website_content.php','--force'=>true]);echo $kernel->output();if($code!==0)throw new RuntimeException('CMS table migration failed.');
 $seed=json_decode(file_get_contents($seedPath),true,64,JSON_THROW_ON_ERROR);$inserted=0;Illuminate\Support\Facades\DB::transaction(function()use($seed,&$inserted){foreach($seed as $row){if(Illuminate\Support\Facades\DB::table('ccs_website_content')->where('slug',$row['slug'])->exists())continue;$row['data']=json_encode($row['data'],JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);$row['created_at']=now();$row['updated_at']=now();Illuminate\Support\Facades\DB::table('ccs_website_content')->insert($row);$inserted++;}});
 $media=is_file(dirname($root).'/public_html/admin/index.php')?dirname($root).'/public_html/admin/website-media':$root.'/public/website-media';foreach(['ads','models','videos','offers'] as $kind){if(!is_dir($media.'/'.$kind))mkdir($media.'/'.$kind,0755,true);}file_put_contents($media.'/.htaccess', <<<'HTACCESS'
Options -Indexes
<FilesMatch "\.(php[0-9]?|phtml|phar|cgi|pl|sh)$">
Require all denied
</FilesMatch>
HTACCESS
);
 $exit=$kernel->call('optimize:clear');echo $kernel->output();if($exit!==0)throw new RuntimeException('Cache clearing failed.');
 echo "v97 installed. $inserted original cards imported; existing cards preserved.\nAdmin: $adminUrl/ccs/website-content\nBackup: $backup\nChanged files: $changed\nNo customer, invoice, stock or job data modified.\n";
}catch(Throwable $e){foreach($manifest as $target=>$copy){if($copy!==null&&is_file($backup.'/'.$copy))copy($backup.'/'.$copy,$target);elseif($copy===null)@unlink($target);}fwrite(STDERR,"Installation stopped: ".$e->getMessage()."\nCode files restored. Check the CMS migration/seed state before retrying. Backup: $backup\n");exit(1);}
