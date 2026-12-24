<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CoreValue;
use App\Models\Partner;
use App\Models\TeamMember;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AboutController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/About/Index', [
            'coreValues' => CoreValue::query()->orderBy('sort_order')->orderBy('id')->get(),
            'teamMembers' => TeamMember::query()->orderBy('sort_order')->orderBy('id')->get(),
            'partners' => Partner::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function storeValue(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'number_label' => ['required', 'string', 'max:16'],
            'title' => ['required', 'string', 'max:191'],
            'description' => ['required', 'string'],
            'sort_order' => ['integer'],
            'is_active' => ['boolean'],
        ]);

        CoreValue::create($data);

        return back()->with('success', 'Đã thêm giá trị cốt lõi.');
    }

    public function updateValue(Request $request, CoreValue $coreValue): RedirectResponse
    {
        $data = $request->validate([
            'number_label' => ['required', 'string', 'max:16'],
            'title' => ['required', 'string', 'max:191'],
            'description' => ['required', 'string'],
            'sort_order' => ['integer'],
            'is_active' => ['boolean'],
        ]);

        $coreValue->update($data);

        return back()->with('success', 'Đã cập nhật giá trị cốt lõi.');
    }

    public function destroyValue(CoreValue $coreValue): RedirectResponse
    {
        $coreValue->delete();

        return back()->with('success', 'Đã xóa giá trị cốt lõi.');
    }

    public function storeMember(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:191'],
            'role' => ['required', 'string', 'max:191'],
            'bio' => ['required', 'string'],
            'photo' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['integer'],
            'is_active' => ['boolean'],
        ]);

        TeamMember::create($data);

        return back()->with('success', 'Đã thêm thành viên ban điều hành.');
    }

    public function updateMember(Request $request, TeamMember $teamMember): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:191'],
            'role' => ['required', 'string', 'max:191'],
            'bio' => ['required', 'string'],
            'photo' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['integer'],
            'is_active' => ['boolean'],
        ]);

        $teamMember->update($data);

        return back()->with('success', 'Đã cập nhật thông tin thành viên.');
    }

    public function destroyMember(TeamMember $teamMember): RedirectResponse
    {
        $teamMember->delete();

        return back()->with('success', 'Đã xóa thành viên.');
    }

    public function storePartner(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:191'],
            'logo' => ['required', 'string', 'max:500'],
            'website_url' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['integer'],
            'is_active' => ['boolean'],
        ]);

        Partner::create($data);

        return back()->with('success', 'Đã thêm đối tác đồng hành.');
    }

    public function updatePartner(Request $request, Partner $partner): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:191'],
            'logo' => ['required', 'string', 'max:500'],
            'website_url' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['integer'],
            'is_active' => ['boolean'],
        ]);

        $partner->update($data);

        return back()->with('success', 'Đã cập nhật đối tác.');
    }

    public function destroyPartner(Partner $partner): RedirectResponse
    {
        $partner->delete();

        return back()->with('success', 'Đã xóa đối tác.');
    }
}

