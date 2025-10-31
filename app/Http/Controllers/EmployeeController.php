<?php
namespace App\Http\Controllers;
use App\Models\Employee;
use App\Models\Company;
use Illuminate\Http\Request;
use App\Http\Requests\EmployeeRequest;
use Yajra\DataTables\Facades\DataTables;


class EmployeeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $employees = Employee::with('company')->select(['id','first_name','last_name','company_id','email','phone','created_at']);
           
            return Datatables::of($employees)
                ->addColumn('company_name', function($row){ return $row->company?->name; })
                ->addColumn('actions', function($row){
                    $edit = route('employees.edit', $row->id);
                    $del = route('employees.destroy', $row->id);
                    return "<a href='{$edit}' class='btn btn-sm btn-primary'>Edit</a>
                            <form method='POST' action='{$del}' style='display:inline'>
                              ".csrf_field().method_field('DELETE')."
                              <button class='btn btn-sm btn-danger' onclick='return confirm(\"Delete?\")'>Delete</button>
                            </form>";
                })
                ->rawColumns(['actions'])
                ->make(true);
        }
        return view('employees.index');
    }

    public function create()
    {
        $companies = Company::all();
        return view('employees.create', compact('companies'));
    }

    public function store(EmployeeRequest $request)
    {
        Employee::create($request->validated());
        return redirect()->route('employees.index')->with('success','Employee created.');
    }

    public function edit(Employee $employee)
    {
        $companies = Company::pluck('name','id');
        return view('employees.edit', compact('employee','companies'));
    }

    public function update(EmployeeRequest $request, Employee $employee)
    {
        $employee->update($request->validated());
        return redirect()->route('employees.index')->with('success','Employee updated.');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();
        return redirect()->route('employees.index')->with('success','Employee deleted.');
    }
}
