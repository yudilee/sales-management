<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Visit;
use App\Models\Prospect;
use App\Models\Product;
use Illuminate\Support\Facades\File;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Facades\Response;

class VisitController extends Controller
{
    protected $path;
    protected $pathpdf;
    protected $manager;

    public function __construct()
    {
        // $this->middleware('auth'); // Handled in routes
        $this->path = storage_path('app/public/images/visit');
        $this->pathpdf = storage_path('app/public/pdf/visit');
        $this->manager = new ImageManager(new Driver());
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $query = DB::table('sales_visit')
            ->join('sales_prospect','sales_prospect.prospectid','=','sales_visit.prospectid')
            ->join('sales_company','sales_company.companyid','=','sales_prospect.codeid')
            ->select('sales_visit.*','sales_company.compname','sales_visit.creby as salesman');

        if ($user->mlevel == 4) {
             $query->where('sales_visit.employeeid', $user->employeeid);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('sales_company.compname', 'like', "%{$search}%")
                  ->orWhere('sales_visit.prospectid', 'like', "%{$search}%")
                  ->orWhere('sales_visit.creby', 'like', "%{$search}%");
            });
        }

        // Sorting
        if ($request->filled('sort')) {
            $sort = $request->sort;
            $dir = $request->input('dir', 'desc');
            
            $map = [
                'datevisit' => 'sales_visit.datevisit',
                'compname' => 'sales_company.compname',
                'prospectid' => 'sales_visit.prospectid',
                'salesman' => 'sales_visit.creby',
            ];

            if (isset($map[$sort])) {
                $query->orderBy($map[$sort], $dir);
            } else {
                $query->orderBy('sales_visit.datevisit', $dir);
            }
        } else {
            $query->orderBy('sales_visit.datevisit', 'desc');
        }

        $visits = $query->paginate(20);

        return view('visit.index', compact('visits'));
    }

    public function show($id)
    {
        $data = DB::table('sales_prospect')
        ->join('sales_user','sales_user.employeeid','=','sales_prospect.employeeid')
        ->join('sales_company','sales_company.companyid','=','sales_prospect.codeid')
        ->leftjoin('sales_product','sales_product.productid','=','sales_prospect.productid')
        ->select('sales_prospect.*','sales_user.firstname','sales_company.compname','sales_product.prodname'
        ,'sales_company.address1','sales_company.city','sales_company.workphone','sales_company.hpnumber','sales_company.contname',
        DB::raw("(CASE WHEN stdate9 is NOT NULL THEN 'Lost Sales' WHEN stdate8 is NOT NULL THEN 'Last Payment'
            WHEN stdate7 is NOT NULL THEN 'Sales Invoice' WHEN stdate6 is NOT NULL THEN 'Car Delivery' 
            WHEN stdate5 is NOT NULL THEN 'Order Confirm' WHEN stdate4 is NOT NULL THEN 'Credit Confirm' 
            WHEN stdate3 is NOT NULL THEN 'Sales Order' WHEN stdate2 is NOT NULL THEN 'Sales Quotation' 
            WHEN stdate1 is NOT NULL THEN 'Sales Inquiry' ELSE '' END) as fprogress"))
        ->where('sales_prospect.prospectid',$id)->first();

        if (!$data) {
            abort(404, 'Prospect/Visit not found');
        }

        $datad = Visit::where('prospectid',$id)->orderBy('datevisit','DESC')->paginate(10);

        return view('visit.show',['data'=>$data,'datad'=>$datad]);
    }

    public function changeData($id)
    {
        $nextvisit=date('Y-m-d', strtotime(now()));
        $data = Prospect::where('prospectid',$id)->first();
        
        return view('visit.changeData',['data'=>$data,'nextvisit'=>$nextvisit]);
    }

    public function updateData(Request $request)
    {
        if(is_null($request->next_visit))
        {
            Prospect::where('prospectid', $request->id)
            ->update([
                'dnxtvisit'=>null,
                'modby'=>Auth::user()->username,
                'modtime'=>now(),
            ]); 
        } else {
            $today = date('Y-m-d', strtotime(now()));

            $nextvisit = substr($request->next_visit, 6,4).'-'.substr($request->next_visit,3,2).'-'.substr($request->next_visit,0,2);

            if($nextvisit<$today)
            {
                $data = Prospect::where('prospectid',$request->id)->first();
                return back()->withErrors(['date_error' => ['Invalid Date, Next Visit Date should be >= Current Date!!']]); 
            } else {
                Prospect::where('prospectid', $request->id)
                ->update([
                    'dnxtvisit'=>$nextvisit,
                    'modby'=>Auth::user()->username,
                    'modtime'=>now(),
                ]);
            }
        }
        
         return redirect('/visit/show/'.$request->id.'');
    }

    public function addVisit($id)
    {
        $error="";
        $visitDate=date('Y-m-d', strtotime(now()));
        $data = Prospect::where('prospectid',$id)->first();

        $datad = Product::where('discontd',0)->get();
        
        return view('visit.addVisit',['data'=>$data,'datad'=>$datad,'visitDate'=>$visitDate,'error'=>$error]);
    }

    public function updateVisit(Request $request)
    {
        if(is_null($request->image1) && is_null($request->filepdf))
        {
            $validatedData = $request->validate([
                'visit_date'=>'required',
                'image1' => 'required|mimes:jpg,png,jpeg',
            ]);
        }else{
            $validatedData = $request->validate([
                'visit_date'=>'required',
            ]);
        }

        if(!is_null($request->image1))
        {
            if (!File::isDirectory($this->path)) {
                File::makeDirectory($this->path, 0777, true, true);
            }
            
            $file1 = $request->file('image1');
            $fileName1 = 'kunjungan_'.Auth::user()->username.'_'.$request->id.'_'.uniqid(). '.' . $file1->getClientOriginalExtension();
            
            $image1 = $this->manager->read($file1);
            $image1->scaleDown(width: 1080);
            $image1->save($this->path . '/' . $fileName1, quality: 80);

        } else {
            $fileName1="";
        }

        if ($request->hasFile('filepdf')) 
        {
            if (!File::isDirectory($this->pathpdf)) {
                File::makeDirectory($this->pathpdf, 0777, true, true);
            }
            $filepdf = $request->file('filepdf');
            $fileNamepdf = "File_Pdf_".rand(1000000, 9999999) . '.' . $filepdf->getClientOriginalExtension();
            $destination = $this->pathpdf;
            $request->file('filepdf')->move($destination,$fileNamepdf);
         }else{
            $fileNamepdf="";
         }

        // Handle other images (2-5)
        $fileName2 = ""; $fileName3 = ""; $fileName4 = ""; $fileName5 = "";

        if(!is_null($request->image2)) {
             $file2 = $request->file('image2');
             $fileName2 = 'kunjungan_'.Auth::user()->username.'_'.$request->id.'_'.uniqid(). '.' . $file2->getClientOriginalExtension();
             $image2 = $this->manager->read($file2);
             $image2->scaleDown(width: 1080);
             $image2->save($this->path . '/' . $fileName2, quality: 80);
        }
        if(!is_null($request->image3)) {
             $file3 = $request->file('image3');
             $fileName3 = 'kunjungan_'.Auth::user()->username.'_'.$request->id.'_'.uniqid(). '.' . $file3->getClientOriginalExtension();
             $image3 = $this->manager->read($file3);
             $image3->scaleDown(width: 1080);
             $image3->save($this->path . '/' . $fileName3, quality: 80);
        }
        if(!is_null($request->image4)) {
             $file4 = $request->file('image4');
             $fileName4 = 'kunjungan_'.Auth::user()->username.'_'.$request->id.'_'.uniqid(). '.' . $file4->getClientOriginalExtension();
             $image4 = $this->manager->read($file4);
             $image4->scaleDown(width: 1080);
             $image4->save($this->path . '/' . $fileName4, quality: 80);
        }
        if(!is_null($request->image5)) {
             $file5 = $request->file('image5');
             $fileName5 = 'kunjungan_'.Auth::user()->username.'_'.$request->id.'_'.uniqid(). '.' . $file5->getClientOriginalExtension();
             $image5 = $this->manager->read($file5);
             $image5->scaleDown(width: 1080);
             $image5->save($this->path . '/' . $fileName5, quality: 80);
        }

        $error="";

        $datevisit = substr($request->visit_date, 6,4).'-'.substr($request->visit_date,0,2).'-'.substr($request->visit_date,3,2).' '.substr($request->visit_date,11,8);
        if (strlen($request->visit_date) < 12) {
             // Handle case where time might be missing from input
             $datevisit = substr($request->visit_date, 6,4).'-'.substr($request->visit_date,0,2).'-'.substr($request->visit_date,3,2).' '.date('H:i:s');
        }


        if($request->fprogress!=10)
        {
            $datacek=Visit::where('prospectid',$request->id)->where('fprogress',$request->fprogress)->count();

            if($datacek>=1)
            {
                $error="Data already exist, use option **";
                $data = Prospect::where('prospectid',$request->id)->first();

                $datad = Product::where('discontd',0)->get();
                return view('visit.addVisit',['data'=>$data,'datad'=>$datad,'visitDate'=>$datevisit,'error'=>$error]);
            }
        }


        $cProgress="";
        if (is_null($request->note)) {
            $cProgress="";
        } else {
            $cProgress=$request->note;
        }

        if (is_null($request->supervisor_note)) {
            $cProgress=$cProgress;
        } else {
            $cProgress=$cProgress.CHR(13).$request->supervisor_note;
        }        

        Prospect::where('prospectid',$request->id)
        ->update([
            'productid'=>$request->id_product,
            'nunit'=>$request->unit,            
            'ffinish'=>0,
            'dldat'=>$datevisit,  
            'progress'=>$cProgress,          
            'modby'=>Auth::user()->username,
            'modtime'=>now(),
        ]); 

        Prospect::where('prospectid',$request->id)->whereNull('dfdate')
            ->update([
                'dfdate'=>$datevisit,
            ]); 

        if($request->fprogress==1)
        {
            Prospect::where('prospectid',$request->id)
            ->update([
                'status'=>$request->fprogress,
                'stdate1'=>$datevisit,
            ]); 
        }
        elseif($request->fprogress==2)
        {
            Prospect::where('prospectid',$request->id)
            ->update([
                'status'=>$request->fprogress,
                'stdate2'=>$datevisit,
            ]);
        }
        elseif($request->fprogress==3)
        {
            Prospect::where('prospectid',$request->id)
            ->update([
                'status'=>$request->fprogress,
                'stdate3'=>$datevisit,
            ]);
        }
        elseif($request->fprogress==4)
        {
            Prospect::where('prospectid',$request->id)
            ->update([
                'status'=>$request->fprogress,
                'stdate4'=>$datevisit,
            ]);
        }
        elseif($request->fprogress==5)
        {
            Prospect::where('prospectid',$request->id)
            ->update([
                'status'=>$request->fprogress,
                'stdate5'=>$datevisit,
            ]);
        }
        elseif($request->fprogress==6)
        {
            Prospect::where('prospectid',$request->id)
            ->update([
                'status'=>$request->fprogress,
                'stdate6'=>$datevisit,
            ]);
        }
        elseif($request->fprogress==7)
        {
            Prospect::where('prospectid',$request->id)
            ->update([
                'status'=>$request->fprogress,
                'stdate7'=>$datevisit,
            ]);
        }
        elseif($request->fprogress==8)
        {
            Prospect::where('prospectid',$request->id)
            ->update([
                'status'=>$request->fprogress,
                'stdate8'=>$datevisit,
            ]);
        }
        elseif($request->fprogress==9)
        {
            Prospect::where('prospectid',$request->id)
            ->update([
                'status'=>$request->fprogress,
                'stdate9'=>$datevisit,
                'ffinish'=>1,
            ]);
        }         
        
        Visit::create([
            'prospectid'=>$request->id,
            'employeeid'=>Auth::user()->employeeid,
            'datevisit'=>$datevisit,
            'fprogress'=>$request->fprogress,
            'memovisit'=>$request->note,
            'memosupv'=>$request->supervisor_note,
            'foto_visit1'=>$fileName1,
            'foto_visit2'=>$fileName2,
            'foto_visit3'=>$fileName3,
            'foto_visit4'=>$fileName4,
            'foto_visit5'=>$fileName5,
            'file_pdf'=>$fileNamepdf,
            'fmedia'=>$request->fmedia,
            'latitude'=>$request->latitude,
            'longitude'=>$request->longitude,
            'creby'=>Auth::user()->username,
            'cretime'=>now(),
            'modby'=>Auth::user()->username,
            'modtime'=>now(),
        ]);
        
        return redirect('/visit/show/'.$request->id.'');
    }

    public function changeNote($id)
    {
        $data = DB::table('sales_visit')
        ->join('sales_prospect','sales_prospect.prospectid','=','sales_visit.prospectid')
        ->leftjoin('sales_product','sales_product.productid','=','sales_prospect.productid')
        ->select('sales_visit.*','sales_prospect.nunit','sales_product.prodname')
        ->where('sales_visit.id',$id)
        ->first();
        
        return view('visit.changeNote',['data'=>$data]);
    }

    public function updateNote(Request $request)
    {
        $cProgress="";
        if (is_null($request->note)) {
            $cProgress="";
        } else {
            $cProgress=$request->note;
        }

        if (is_null($request->supervisor_note)) {
            $cProgress=$cProgress;
        } else {
            $cProgress=$cProgress.CHR(13).$request->supervisor_note;
        }

        Prospect::where('prospectid',$request->prospectid)
        ->update([ 
            'progress'=>$cProgress,          
            'modby'=>Auth::user()->username,
            'modtime'=>now(),
        ]); 

        Visit::where('id',$request->id)
        ->update([
            'memovisit'=>$request->note,
            'memosupv'=>$request->supervisor_note,
            'modby'=>Auth::user()->username,
            'modtime'=>now(),
        ]);
        
        return redirect('/visit/show/'.$request->prospectid.'');
    }

    public function viewPhoto($id)
    {
        $filename = $id;

        $path = storage_path('app/public/images/visit/'.$filename);

        if (!File::exists($path)) {
            abort(404);
        }

        $fileElement = File::get($path);
        $type = File::mimeType($path);

        return Response::make($fileElement, 200, [
            'Content-Type' => $type,
            'Content-Disposition' => 'inline; filename="'.$filename.'"'
        ]);
    }

    public function viewPdf($id)
    {
        $filename = $id;

        $path1 = storage_path('app/public/pdf/visit/'.$filename);

        if (!File::exists($path1)) {
            abort(404);
        }

        return Response::make(file_get_contents($path1), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.$filename.'"'
        ]);
    }
}
