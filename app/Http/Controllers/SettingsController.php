<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SettingsController extends Controller
{
    public function index(Request $request)
    {
        $settings=$request->user()->setting;
        return view('settings.index',compact('settings'));
    }

    public function update(Request $request)
    {
        $user=$request->user();
        $data=$request->validate([
            'name'=>['required','string','max:100'],
            'currency'=>['required','string','size:3'],
            'timezone'=>['required','timezone'],
            'date_format'=>['required',Rule::in(['d/m/Y','m/d/Y','Y-m-d'])],
            'monthly_income'=>['nullable','numeric','min:0'],
            'savings_target'=>['nullable','numeric','min:0'],
            'theme'=>['required',Rule::in(['dark','light'])],
            'minimum_saving_streak'=>['required','numeric','min:0'],
        ]);
        $user->update(collect($data)->except(['theme','minimum_saving_streak'])->all());
        $user->setting()->updateOrCreate(['user_id'=>$user->id],[
            'theme'=>$data['theme'],
            'minimum_saving_streak'=>$data['minimum_saving_streak'],
        ]);
        return back()->with('success','Pengaturan berhasil disimpan.');
    }
}
