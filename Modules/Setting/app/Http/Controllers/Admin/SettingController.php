<?php

namespace Modules\Setting\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Modules\Setting\Http\Requests\Admin\SettingDestroyRequest;
use Modules\Setting\Http\Requests\Admin\SettingUpdateRequest;
use Modules\Setting\Http\Requests\SettingStoreRequest;
use Modules\Setting\Models\Setting;
use Spatie\MediaLibrary\MediaCollections\Exceptions\MediaCannotBeDeleted;

class SettingController extends Controller
{
    public function index(): View
    {
        $groups = collect(Setting::getAllGroups());

        return view('setting::admin.index', compact('groups'));
    }

    public function store(SettingStoreRequest $request, string $group): RedirectResponse
    {
        $validated = $request->validated();
        $validated['group'] = $group;
        $setting = Setting::query()->create($validated);

        activity('تغییرات در تنظیمات')
            ->causedBy(auth('admin')->user())
            ->withProperties([
                'گروه' => $group,
                'نام' => $setting->name,
                'نوع' => $setting->type
            ])
            ->log('کلید تنظیمات با موفقیت ثبت شد');

        return redirect()->route('admin.settings.edit', $group)
            ->with('success', 'کلید تنظیمات با موفقیت ثبت شد');
    }

    public function edit(string $group): View
    {
        $validGroups = array_keys(Setting::getAllGroups());
        abort_unless(in_array($group, $validGroups), 403, 'Invalid group name');

        $settingTypes = Setting::query()->where('group', $group)->get()->groupBy('type');
        $types = Setting::getAllTypes();

        return view('setting::admin.edit', compact('settingTypes', 'group', 'types'));
    }

    public function update(SettingUpdateRequest $request): RedirectResponse
    {
        $inputs = $request->except(['_token', '_method']);
        $updatedSettings = [];

        foreach ($inputs as $name => $value) {
            if ($setting = Setting::where('name', $name)->first()) {
                if (in_array($setting->type, ['image', 'video']) && $value->isValid()) {
                    $setting->uploadFile($value);
                    $setting->refresh();
                    $value = $setting->file['url'];
                }
                $setting->update(['value' => $value]);
                $updatedSettings[] = $name;
            }
        }

        activity('تغییرات در تنظیمات')
            ->causedBy(auth('admin')->user())
            ->withProperties([
                'تعداد تنظیمات به‌روزشده' => count($updatedSettings),
                'کلیدها' => $updatedSettings
            ])
            ->log('تنظیمات با موفقیت به‌روزرسانی شد');

        return redirect()->back()
            ->with('success', 'تنظیمات با موفقیت به روزرسانی شد.');
    }

    public function destroy(SettingDestroyRequest $request): RedirectResponse
    {
        $settingName = $request->input('name');
        $setting = Setting::query()->where('name', $settingName)->first();

        Setting::query()
            ->where('name', $settingName)
            ->delete();

        activity('تغییرات در تنظیمات')
            ->causedBy(auth('admin')->user())
            ->withProperties([
                'نام' => $settingName,
                'گروه' => $setting?->group
            ])
            ->log('کلید تنظیمات با موفقیت حذف شد');

        return redirect()->back()
            ->with('success', 'کلید با موفقیت حذف شد!');
    }

    /**
     * @throws MediaCannotBeDeleted
     */
    public function deleteFile(Setting $setting): RedirectResponse
    {
        abort_if(! in_array($setting->type, ['image', 'video']), 403);

        $setting->deleteMedia($setting->file['id']);
        $setting->update(['value' => null]);

        activity('تغییرات در تنظیمات')
            ->causedBy(auth('admin')->user())
            ->withProperties([
                'نام' => $setting->name,
                'نوع' => $setting->type,
                'گروه' => $setting->group
            ])
            ->log('فایل تنظیمات با موفقیت حذف شد');

        return redirect()->back()
            ->with('success', 'فایل با موفقیت حذف شد');
    }
}
