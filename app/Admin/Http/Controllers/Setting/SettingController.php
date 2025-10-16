<?php

namespace App\Admin\Http\Controllers\Setting;

use App\Admin\Http\Controllers\Controller;
use App\Admin\Repositories\Setting\SettingRepositoryInterface;
use App\Admin\Support\Breadcrumb\Breadcrumb;
use App\Enums\Setting\SettingGroup;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    protected Breadcrumb $crums;
    public function __construct(
        SettingRepositoryInterface $repository
    ) {
        parent::__construct();
        $this->crums = (new Breadcrumb())->add(__('Dashboard'), route('admin.dashboard'));
        $this->repository = $repository;
    }
    public function getView()
    {
        return [
            'general' => 'admin.settings.general',
        ];
    }
    public function general()
    {
        $breadcrumbs = $this->crums->add(__('general'));
        $settings = $this->repository->getByGroup([SettingGroup::General]);
        return view($this->view['general'], compact('settings', 'breadcrumbs'));
    }

    public function theme()
    {
        $settings = $this->repository->getByGroup([SettingGroup::CMSTheme]);
        $breadcrumbs = $this->crums->add(__('setting_theme'));
        return view($this->view['general'], compact('settings', 'breadcrumbs'));
    }

    public function update(Request $request)
    {
        $data = $request->except('_token', '_method');
        $this->repository->updateMultipleRecord($data);
        return back()->with('success', __('success'));
    }
}
