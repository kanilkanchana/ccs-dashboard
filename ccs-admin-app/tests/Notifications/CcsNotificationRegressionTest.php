<?php

namespace Tests\Notifications;

use App\Http\Controllers\CcsNotificationController;
use App\Services\CcsAdministration;
use App\Services\CcsStaffNotifications;
use App\Services\CcsYCloud;
use Illuminate\Container\Container;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Mockery;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;

final class CcsNotificationRegressionTest extends TestCase
{
    private $oldContainer;
    private Container $container;
    private object $staff;

    protected function setUp(): void
    {
        parent::setUp();
        $this->oldContainer=Container::getInstance();
        $this->container=new Container;
        Container::setInstance($this->container);
        $this->staff=(object)['id'=>7];
    }

    protected function tearDown(): void
    {
        try { Mockery::close(); }
        finally { Container::setInstance($this->oldContainer); parent::tearDown(); }
    }

    private function request(array $items): Request
    {
        $admin=Mockery::mock(CcsAdministration::class);
        $admin->shouldReceive('can')->once()->with($this->staff,'ccs.notifications.index')->andReturn(true);
        $alerts=Mockery::mock(CcsStaffNotifications::class);
        $alerts->shouldReceive('items')->once()->with($this->staff)->andReturn($items);
        $this->container->instance(CcsAdministration::class,$admin);
        $this->container->instance(CcsStaffNotifications::class,$alerts);
        $request=Request::create('/ccs/notifications');
        $request->setUserResolver(fn($guard=null)=>$this->staff);
        return $request;
    }

    public function test_notification_page_uses_staff_alerts(): void
    {
        $items=[['key'=>'job:1','read'=>false]];
        $request=$this->request($items);
        $factory=Mockery::mock(Factory::class);
        $view=Mockery::mock(View::class);
        $factory->shouldReceive('make')->once()->with('ccs.notifications',['items'=>$items],[])->andReturn($view);
        $this->container->instance(Factory::class,$factory);
        self::assertSame($view,(new CcsNotificationController)->index($request));
    }

    public function test_unread_count_and_existing_actions(): void
    {
        $request=$this->request([['read'=>false],['read'=>true],['read'=>false]]);
        $controller=new CcsNotificationController;
        self::assertSame(['count'=>2,'unread'=>2,'total'=>3],$controller->count($request)->getData(true));
        foreach(['read','configure','consent','gmailCheck','gmailTest'] as $action){
            self::assertTrue(is_callable([$controller,$action]));
        }
    }

    public function test_provider_error_exposes_only_safe_identifiers_and_guidance(): void
    {
        $method=new ReflectionMethod(CcsYCloud::class,'apiErrorMessage');
        $message=$method->invoke(null,400,['error'=>[
            'code'=>'BAD_REQUEST','requestId'=>'req_TEST123','message'=>'SECRET_RAW_RESPONSE',
            'whatsappApiError'=>['code'=>131047,'error_subcode'=>2388185,'message'=>'SECRET_META_DATA'],
        ]]);
        self::assertStringContainsString('Meta code: 131047',$message);
        self::assertStringContainsString('Meta subcode: 2388185',$message);
        self::assertStringContainsString('Request ID: req_TEST123',$message);
        self::assertStringContainsString('24-hour',$message);
        self::assertStringNotContainsString('SECRET_',$message);
    }

    public function test_missing_status_is_not_reported_as_accepted(): void
    {
        $method=new ReflectionMethod(CcsYCloud::class,'receipt');
        self::assertSame('UNKNOWN',$method->invoke(new CcsYCloud,['id'=>'test123'])['status']);
        self::assertSame('FAILED',$method->invoke(new CcsYCloud,['id'=>'test123','status'=>'failed','errorCode'=>131026])['status']);
    }
}
