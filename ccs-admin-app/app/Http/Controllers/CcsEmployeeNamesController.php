<?php

namespace App\Http\Controllers;

use App\Services\CcsAdministration;
use App\Services\CcsEmployeeNames;
use Illuminate\Http\Request;

class CcsEmployeeNamesController extends Controller
{
    public function __invoke(Request $request, CcsEmployeeNames $employees)
    {
        abort_unless(app(CcsAdministration::class)->owner($request->user()), 403);
        $data = $request->validate(['employee_names' => ['required', 'string', 'max:150', 'not_regex:/\R/u']]);
        $employees->add($data['employee_names'], $request->user()->id);
        $route = $request->is('t', 't/*') && app('router')->has('t.settings') ? 't.settings' : 'ccs.settings';

        return redirect()->to(route($route).'#settings-employee-names')->with('employee_name_added', 'Employee name added.');
    }
}
