<?php
namespace App\Http\Controllers;
use App\Models\Company;
use Illuminate\Http\Request;
use App\Http\Requests\CompanyRequest;
use DataTables;
use Illuminate\Support\Str;

class CompanyController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // index: supports datatable ajax
    public function index(Request $request)
    {
         if ($request->ajax()) {
            $companies = Company::select(['id','name','email','logo','website','created_at']);
            return Datatables::of($companies)
                ->addColumn('logo_url', function($row){
                    return $row->logo ? asset('storage/'.$row->logo) : null;
                })
                ->addColumn('actions', function($row){
                    $edit = route('companies.edit', $row->id);
                    $del = route('companies.destroy', $row->id);
                    return "<a href='{$edit}' class='btn btn-sm btn-primary'>Edit</a>
                            <form method='POST' action='{$del}' style='display:inline'>
                              ".csrf_field().method_field('DELETE')."
                              <button class='btn btn-sm btn-danger' onclick='return confirm(\"Delete?\")'>Delete</button>
                            </form>";
                })
                ->rawColumns(['actions'])
                ->make(true);
         }
        return view('companies.index');
    }

    public function create()
    {
        return view('companies.create');
    }

    public function store(CompanyRequest $request)
    {
        $data = $request->only(['name','email','website']);
        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('logos','public');
            $data['logo'] = $path;
        }
        Company::create($data);
        return redirect()->route('companies.index')->with('success','Company created successfully.');
    }

    public function edit(Company $company)
    {
        return view('companies.edit', compact('company'));
    }

    public function update(CompanyRequest $request, Company $company)
    {
        $data = $request->only(['name','email','website']);
        if ($request->hasFile('logo')) {
            // optional: delete old file
            if ($company->logo && \Storage::disk('public')->exists($company->logo)) {
                \Storage::disk('public')->delete($company->logo);
            }
            $path = $request->file('logo')->store('logos','public');
            $data['logo'] = $path;
        }
        $company->update($data);
        return redirect()->route('companies.index')->with('success','Company updated successfully.');
    }

    public function destroy(Company $company)
    {
        if ($company->logo && \Storage::disk('public')->exists($company->logo)) {
            \Storage::disk('public')->delete($company->logo);
        }
        $company->delete();
        return redirect()->route('companies.index')->with('success','Company deleted successfully.');
    }
}
