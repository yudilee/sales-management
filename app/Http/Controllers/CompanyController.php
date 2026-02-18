<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Company;
use App\Models\CompanyEdit;
use App\Models\Transfer;
use App\Models\User;
use App\Models\Prospect;
use App\Models\ActivityLog;

use Illuminate\Support\Facades\File;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use App\Models\CompanyTemp;

class CompanyController extends Controller
{
    protected $path;

    public function __construct()
    {
        // $this->middleware('auth'); // Handled in routes
        $this->path = storage_path('app/public/images/visit');
    }

    public function create()
    {
        if(Auth::user()->mlevel==9)
        {
            $datau = User::where('mlevel','<',5)->orderBy('employeeid','ASC')->get();
        }
        else if(Auth::user()->mlevel==5) 
        {
            $datau = User::where('mlevel','<',5)->where('id_brc','=',Auth::user()->id_brc)->orderBy('employeeid','ASC')->get();
        } else{
            $datau = User::where('username',Auth::user()->username)->get();
        }      
        
        return view('company.create',['datau'=>$datau]);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'company_id'=>'required|regex:/^\S*$/u|max:10|unique:sales_company_temporary,companyid',
            'image' => 'required|mimes:jpg,png,jpeg',
            'company_name'=>'required|min:2|max:50|unique:sales_company_temporary,compname',
            'group'=>'required|min:2|max:15',
            'contact_name'=>'required|min:2|max:30',  
            'address1'=>'required|min:2|max:80',  
            'city'=>'required|min:2|max:20',    
            'postal_code'=>'required|min:2|max:6',                
            'hp_number'=>'required|min:2|max:15',
            ]);      

        if(!is_null($request->phone))
        {
            if(substr($request->phone,0,2)=="08")
            {
                return back()->withErrors(['phone' => ['Please Enter Fixed Phone Number!']])->withInput();
            }
        }

        $datab = User::where('employeeid',$request->sales_name)->first();

        $id_brc = $datab->id_brc;

        if (!File::isDirectory($this->path)) {
            File::makeDirectory($this->path, 0777, true, true);
        }
		
        $file = $request->file('image');
        $fileName = 'kunjungan_'.Auth::user()->username.'_'.strtoupper($request->company_id). '.' . $file->getClientOriginalExtension();
        
        // Optimize Image
        $manager = new ImageManager(new Driver());
        $image = $manager->read($file);
        $image->scaleDown(width: 1080);
        $image->save($this->path . '/' . $fileName, quality: 80); 

        CompanyTemp::create([
            'companyid'=>strtoupper($request->company_id),
            'compname'=>strtoupper($request->company_name),
            'compgroup'=>ucfirst($request->group),
            'bustype'=>ucfirst($request->business_type),
            'conttitle'=>ucfirst($request->title),
            'contname'=>ucfirst($request->contact_name),
            'address1'=>strtoupper($request->address1),
            'address2'=>strtoupper($request->address2),
            'address3'=>strtoupper($request->address3),
            'city'=>strtoupper($request->city),
            'postalcode'=>$request->postal_code,
            'workphone'=>$request->phone,
            'faxphone'=>$request->fax,
            'emailname'=>$request->email_name,
            'category'=>$request->category,
            'note'=>$request->note,
            'cdempl'=>$request->sales_name,
            'norigin'=>$request->origin,
            'cdref'=>strtoupper($request->reference_description),
            'hpnumber'=>$request->hp_number,
            'latitude'=>0,
            'longitude'=>0,
            'fstatus'=>0,
            'id_brc'=>$id_brc,
            'foto_kunjungan'=>$fileName,
            'ffoto'=>1,
            'creby'=>Auth::user()->username,
            'cretime'=>now(),
            'modby'=>Auth::user()->username,
            'modtime'=>now(),
        ]);

        ActivityLog::log('created', 'Created company ' . strtoupper($request->company_name), 'Company', strtoupper($request->company_id));

        return redirect('/dashboard')->with('success', 'Company created successfully!');
    }
    public function show($id)
    {
        $data = DB::table('sales_company')
        ->join('sales_user','sales_user.employeeid','=','sales_company.cdempl')
        ->join('sales_branch','sales_branch.id','=','sales_company.id_brc')
        ->leftjoin('sales_prospect','sales_prospect.prospectid','=','sales_company.prospectid')
        ->select('sales_company.*','sales_user.firstname','sales_user.midname','sales_branch.cnmbrc',
            'sales_prospect.ffinish','sales_user.dnactive','sales_user.csupv')
        ->where('sales_company.companyid',$id)
        ->first();

        // Handle case where company not found
        if (!$data) {
            abort(404, 'Company not found');
        }

        $datad = DB::table('sales_datafleet')
        ->select('sales_datafleet.*')
        ->where('sales_datafleet.codeid',$id)
        ->get();   

        $datap = DB::table('sales_prospect')
        ->join('sales_user','sales_user.employeeid','=','sales_prospect.employeeid')
        ->join('sales_company','sales_company.companyid','=','sales_prospect.codeid')
        ->select('sales_prospect.*','sales_user.firstname','sales_company.compname','sales_company.postalcode')
        ->where('sales_prospect.codeid',$id)
        ->orderBy('prospectid','DESC')
        ->get();

        $cekdata = CompanyEdit::where('companyid',$id)->where('fstatus',0)->count();
        
        $datas = Transfer::where('companyid',$id)->where('fstatus',1)->orderBy('dapprove1','DESC')->get();

    // Interaction Timeline - all visits for this company
    $timeline = DB::table('sales_visit')
        ->join('sales_prospect', 'sales_visit.prospectid', '=', 'sales_prospect.prospectid')
        ->join('sales_user', 'sales_visit.employeeid', '=', 'sales_user.employeeid')
        ->where('sales_prospect.codeid', $id)
        ->select(
            'sales_visit.id',
            'sales_visit.prospectid',
            'sales_visit.datevisit',
            'sales_visit.fprogress',
            'sales_visit.note',
            'sales_visit.employeeid',
            'sales_user.firstname as salesman_name'
        )
        ->orderBy('sales_visit.datevisit', 'DESC')
        ->limit(50)
        ->get();

    return view('company.show',['data'=>$data,'datad'=>$datad,'datap'=>$datap,'datas'=>$datas,'cekdata'=>$cekdata,'timeline'=>$timeline]);
}

    public function showAddress($id)
    {
        $data = DB::table('sales_edit_company')
        ->join('sales_company','sales_company.companyid','=','sales_edit_company.companyid')
        ->join('sales_user','sales_user.employeeid','=','sales_company.cdempl')
        ->select('sales_edit_company.*','sales_company.cdempl','sales_company.compname','sales_user.firstname','sales_user.midname')
        ->where('sales_edit_company.id',$id)
        ->first();

        if (!$data) {
            abort(404, 'Address edit request not found');
        }

        return view('company.showAddress',['data'=>$data]);
    }

    public function approveTransfer($id)
    {
        $data = Transfer::where('id',$id)->first();
        if (!$data) abort(404);

        $datas = User::where('employeeid',$data->emplnew)->first();

        Company::where('companyid', $data->companyid)
        ->update([
            'cdempl'=>$data->emplnew,
            'modby'=>Auth::user()->username,
            'modtime'=>now(),
        ]); 

        Prospect::where('prospectid',$data->prospectid)
        ->update([
            'employeeid'=>$data->emplnew,
            'modby'=>Auth::user()->username,
            'modtime'=>now(),
        ]);

        Transfer::where('id',$id)
        ->update([
            'approval1'=>Auth::user()->employeeid,
            'dapprove1'=>now(),
            'fstatus'=>1,
        ]); 
        
        return redirect('/dashboard');
    }

    public function approveTransfer1($id)
    {
        Transfer::where('id',$id)
        ->update([
            'approval1'=>Auth::user()->employeeid,
            'dapprove1'=>now(),
        ]); 

        ActivityLog::log('approved', 'Transfer approval 1', 'Transfer', $id);

        return redirect('/dashboard')->with('success', 'Transfer approved (step 1).');
    }
    
    public function approveTransfer2($id)
    {
        $data = Transfer::where('id',$id)->first();
        if (!$data) abort(404);

         Transfer::where('id',$id)
        ->update([
            'approval2'=>Auth::user()->employeeid,
            'dapprove2'=>now(),
            'fstatus'=>1,
        ]); 

        // Update Company and Prospect as well since this is final approval
        Company::where('companyid', $data->companyid)
        ->update([
            'cdempl'=>$data->emplnew,
            'modby'=>Auth::user()->username,
            'modtime'=>now(),
        ]); 
        
        Prospect::where('prospectid',$data->prospectid)
        ->update([
            'employeeid'=>$data->emplnew,
            'modby'=>Auth::user()->username,
            'modtime'=>now(),
        ]);

        ActivityLog::log('approved', 'Transfer final approval for company ' . $data->companyid, 'Transfer', $id);

        return redirect('/dashboard')->with('success', 'Transfer fully approved!');
    }


    public function approveEdit($id)
    {
        $data = DB::table('sales_edit_company')
        ->join('sales_company','sales_company.companyid','=','sales_edit_company.companyid')
        ->select('sales_edit_company.*','sales_company.compname')
        ->where('sales_edit_company.id',$id)
        ->first();
        
        return view('company.approveEdit',['data'=>$data]);
    }

    public function updateApproveEdit(Request $request)
    {
        $validatedData = $request->validate([
            'reason_approve'=>'required|min:2', 
        ]);

        $data = CompanyEdit::where('id',$request->id)->first();
        // Since we are creating models, let's use them, or just rely on legacy DB structure.
        // The legacy code pulls from CompanyEdit model then updates Company model manually.
        
        $companyid = $data->companyid;
        
        CompanyEdit::where('id',$request->id)
        ->update([
            'creason'=>$request->reason_approve,
            'fstatus'=>1,
            'modby'=>Auth::user()->username,
            'modtime'=>now(),
        ]);

        Company::where('companyid',$companyid)
        ->update([
            'contname'=>$data->contname1,
            'conttitle'=>$data->conttitle1,
            'address1'=>$data->address11,
            'address2'=>$data->address21,
            'address3'=>$data->address31,
            'city'=>$data->city1,
            'postalcode'=>$data->postalcode1,
            'workphone'=>$data->workphone1,
            'faxphone'=>$data->faxphone1,
            'emailname'=>$data->emailname1,
            'hpnumber'=>$data->hpnumber1,
            'modby'=>Auth::user()->username,
            'modtime'=>now(),
        ]);

        ActivityLog::log('approved', 'Approved company data changes for ' . $companyid, 'CompanyEdit', $request->id);

         return redirect('/company/show/'.$companyid.'')->with('success', 'Company edit approved.');
    }

    public function rejectEdit($id)
    {
        $data = DB::table('sales_edit_company')
        ->join('sales_company','sales_company.companyid','=','sales_edit_company.companyid')
        ->select('sales_edit_company.*','sales_company.compname')
        ->where('sales_edit_company.id',$id)
        ->first();
        
        return view('company.rejectEdit',['data'=>$data]);
    }

    public function updateRejectEdit(Request $request)
    {
        $validatedData = $request->validate([
            'reason_reject'=>'required|min:2', 
        ]);

        CompanyEdit::where('id',$request->id)
        ->update([
            'creason'=>$request->reason_reject,
            'fstatus'=>2,
            'modby'=>Auth::user()->username,
            'modtime'=>now(),
        ]);

        ActivityLog::log('rejected', 'Rejected company data changes', 'CompanyEdit', $request->id);

         return redirect('/dashboard')->with('info', 'Company edit rejected.');
    }

    public function rejectTransfer($id)
    {
        Transfer::where('id',$id)
        ->update([
            'approval1'=>Auth::user()->employeeid,
            'dapprove1'=>now(),
            'fstatus'=>2,
        ]); 

        ActivityLog::log('rejected', 'Rejected transfer', 'Transfer', $id);
        
        return redirect('/dashboard')->with('info', 'Transfer rejected.');
    }

    public function pendingChanges(Request $request)
    {
        $user = Auth::user();
        
        if ($user->mlevel != 4 && $user->mlevel != 9) {
            abort(403, 'Unauthorized');
        }

        $query = DB::table('sales_edit_company')
            ->join('sales_company','sales_company.companyid','=','sales_edit_company.companyid')
            ->join('sales_user','sales_user.employeeid','=','sales_company.cdempl')
            ->select('sales_edit_company.*','sales_company.cdempl','sales_company.compname','sales_user.firstname','sales_user.midname')
            ->where('sales_edit_company.fstatus',0);

        if ($user->mlevel == 4) {
            $query->where(function($q) use ($user){
                $q->where('sales_company.cdempl','=',$user->employeeid)
                ->orWhere('sales_user.csupv','=',$user->employeeid);
            });
        }
        
        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('sales_company.companyid', 'like', "%{$search}%")
                  ->orWhere('sales_company.compname', 'like', "%{$search}%")
                  ->orWhere('sales_user.firstname', 'like', "%{$search}%")
                  ->orWhere('sales_edit_company.creby', 'like', "%{$search}%");
            });
        }

        // Sorting
        if ($request->filled('sort')) {
            $sort = $request->sort;
            $dir = $request->input('dir', 'desc');
            
            $map = [
                'id' => 'sales_company.companyid',
                'name' => 'sales_company.compname',
                'salesman' => 'sales_user.firstname',
                'changed_by' => 'sales_edit_company.creby',
            ];

            if (isset($map[$sort])) {
                $query->orderBy($map[$sort], $dir);
            } else {
                $query->orderBy('sales_edit_company.id', $dir);
            }
        } else {
            $query->orderBy('sales_edit_company.id', 'desc');
        }
        
        $changes = $query->paginate(20);

        return view('company.changes', compact('changes'));
    }
}
