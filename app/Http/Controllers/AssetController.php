<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Liability;
use App\Models\NetWorthSnapshot;
use Brick\Math\BigDecimal;
use Illuminate\Http\Request;

class AssetController extends Controller
{
    public function index(Request $request)
    {
        $userId=$request->user()->id;
        $assets=Asset::where('user_id',$userId)->latest()->get();
        $liabilities=Liability::where('user_id',$userId)->latest()->get();
        $totalAssets=$assets->reduce(fn(BigDecimal $sum,Asset $asset)=>$sum->plus((string)$asset->value),BigDecimal::of('0.00'));
        $totalLiabilities=$liabilities->reduce(fn(BigDecimal $sum,Liability $liability)=>$sum->plus((string)$liability->value),BigDecimal::of('0.00'));
        $netWorth=$totalAssets->minus($totalLiabilities);
        $snapshots=NetWorthSnapshot::where('user_id',$userId)->latest('snapshot_date')->limit(12)->get()->reverse()->values();
        return view('assets.index',compact('assets','liabilities','totalAssets','totalLiabilities','netWorth','snapshots'));
    }

    public function storeAsset(Request $request)
    {
        $data=$request->validate(['name'=>['required','string','max:100'],'type'=>['required','string','max:50'],'value'=>['required','numeric','decimal:0,2','min:0'],'valued_at'=>['nullable','date']]);
        $data['user_id']=$request->user()->id;
        Asset::create($data);
        $this->snapshot($request);
        return back()->with('success','Aset berhasil ditambahkan.');
    }

    public function updateAsset(Request $request, Asset $asset)
    {
        abort_unless($asset->user_id === $request->user()->id, 403);
        $asset->update($request->validate([
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', 'string', 'max:50'],
            'value' => ['required', 'numeric', 'decimal:0,2', 'min:0'],
            'valued_at' => ['nullable', 'date'],
        ]));
        $this->snapshot($request);
        return back()->with('success', 'Aset berhasil diperbarui.');
    }

    public function destroyAsset(Request $request,Asset $asset)
    {
        abort_unless($asset->user_id===$request->user()->id,403);
        $asset->delete();
        $this->snapshot($request);
        return back()->with('success','Aset berhasil dihapus.');
    }

    public function storeLiability(Request $request)
    {
        $data=$request->validate(['name'=>['required','string','max:100'],'type'=>['required','string','max:50'],'value'=>['required','numeric','decimal:0,2','min:0'],'valued_at'=>['nullable','date']]);
        $data['user_id']=$request->user()->id;
        Liability::create($data);
        $this->snapshot($request);
        return back()->with('success','Liabilitas berhasil ditambahkan.');
    }

    public function updateLiability(Request $request, Liability $liability)
    {
        abort_unless($liability->user_id === $request->user()->id, 403);
        $liability->update($request->validate([
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', 'string', 'max:50'],
            'value' => ['required', 'numeric', 'decimal:0,2', 'min:0'],
            'valued_at' => ['nullable', 'date'],
        ]));
        $this->snapshot($request);
        return back()->with('success', 'Liabilitas berhasil diperbarui.');
    }

    public function destroyLiability(Request $request,Liability $liability)
    {
        abort_unless($liability->user_id===$request->user()->id,403);
        $liability->delete();
        $this->snapshot($request);
        return back()->with('success','Liabilitas berhasil dihapus.');
    }

    private function snapshot(Request $request):void
    {
        $userId=$request->user()->id;
        $assets=BigDecimal::of((string)Asset::where('user_id',$userId)->sum('value'))->toScale(2);
        $liabilities=BigDecimal::of((string)Liability::where('user_id',$userId)->sum('value'))->toScale(2);
        NetWorthSnapshot::updateOrCreate(
            ['user_id'=>$userId,'snapshot_date'=>now()->format('Y-m-d')],
            ['total_assets'=>(string)$assets,'total_liabilities'=>(string)$liabilities,'net_worth'=>(string)$assets->minus($liabilities)]
        );
    }
}
