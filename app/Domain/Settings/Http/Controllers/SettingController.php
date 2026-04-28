<?php

namespace App\Domain\Settings\Http\Controllers;

use App\Domain\Settings\Http\Requests\UpdateSettingRequest;
use App\Domain\Settings\Models\Setting;
use App\Http\Controllers\Controller;

class SettingController extends Controller
{
    public function index() { $this->authorize('viewAny', Setting::class); return view('modules.settings.index', ['settings'=>Setting::orderBy('group')->orderBy('key')->get()]); }
    public function update(UpdateSettingRequest $request) { foreach($request->validated('settings') as $group=>$items){ foreach($items as $key=>$value){ Setting::updateOrCreate(['group'=>$group,'key'=>$key], ['value'=>$value,'type'=>gettype($value),'updated_by'=>$request->user()->id]); }} return back()->with('success','Settings updated.'); }
}
