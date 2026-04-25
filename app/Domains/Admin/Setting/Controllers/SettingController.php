<?php

namespace App\Domains\Admin\Setting\Controllers;

use App\Http\Controllers\Controller;
use App\Domains\Core\Setting\Models\Setting;
use App\Domains\Admin\Setting\Requests\UpdateRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class SettingController extends Controller
{ 
    public function index() //get
    {
        abort_if(Gate::denies('setting_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $siteSettings = Setting::where('group','web')->get();
        $siteContentSettings = Setting::where('group','content')->get();
        $contentSettings = Setting::with('pdf')->where('group','content')
        ->where('key','!=','site_about')->get();

         //  NEW: Fetch support settings (email & contact_number)
        $supportSettings = Setting::select('id','key','value','display_name','type')
            ->where('group', 'support')
            ->get()
            ->keyBy('key');

        $earlyAccessSettings = Setting::where('group','early_access')
        ->get()
        ->keyBy('key');


        return view('Setting::index', compact('siteSettings','contentSettings','supportSettings','earlyAccessSettings'));
    }

    public function updateSiteSetting(UpdateRequest $request)
    {
        abort_if(Gate::denies('setting_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $type = $request->input('setting_type'); // web, content, or support
        $data = $request->except('_token', 'setting_type');

        try {
            DB::beginTransaction();

            $settings = Setting::whereIn('key', array_keys($data))->where('group', $type)->get()->keyBy('key');
            foreach ($data as $key => $value) {
                $setting = $settings->get($key);
                if (!$setting) continue;

                if (in_array($setting->type, ['image', 'pdf'])) {
                    if ($request->hasFile($key)) {
                        $path = $setting->type === 'image' ? 'settings/images' : 'settings/pdfs';
                        $uploadId = $setting->{$setting->type} ? $setting->{$setting->type}->id : null;
                        uploadImage($setting, $value, $path, "setting-{$setting->type}", 'original', $uploadId ? 'update' : 'save', $uploadId);
                    }
                    $setting->value = null;
                } else {
                    $setting->value = $value;
                }

                $setting->save();
            }

            DB::commit();
            return response()->json(['success' => true, 'message' => trans('messages.crud.update_record')]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'error' => trans('messages.error_message')], 500);
        }
    }


}
