<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Counter;
use App\Models\EducationItem;
use App\Models\KnowledgeItem;
use App\Models\Language;
use App\Models\Profile;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Skill;
use App\Models\SocialLink;
use App\Models\Testimonial;
use App\Models\WorkExperience;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function profile()
    {
        $profile = Profile::first();

        return view('admin.profile', compact('profile'));
    }

    public function updateProfile(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'title' => ['nullable', 'string', 'max:255'],
            'short_bio' => ['nullable', 'string'],
            'location_country' => ['nullable', 'string', 'max:255'],
            'location_city' => ['nullable', 'string', 'max:255'],
            'age' => ['nullable', 'integer', 'min:0'],
            'avatar_image' => ['nullable', 'image', 'max:5120'],
            'hero_image' => ['nullable', 'image', 'max:5120'],
            'hero_background' => ['nullable', 'image', 'max:5120'],
            'cv_file' => ['nullable', 'mimes:pdf', 'max:10240'],
        ]);

        $profile = Profile::first();

        if ($request->hasFile('avatar_image')) {
            $data['avatar_image'] = $request->file('avatar_image')->store('profiles', 'public');
        } elseif ($profile) {
            unset($data['avatar_image']);
        }

        if ($request->hasFile('hero_image')) {
            $data['hero_image'] = $request->file('hero_image')->store('profiles', 'public');
        } elseif ($profile) {
            unset($data['hero_image']);
        }

        if ($request->hasFile('hero_background')) {
            $data['hero_background'] = $request->file('hero_background')->store('profiles', 'public');
        } elseif ($profile) {
            unset($data['hero_background']);
        }

        if ($request->hasFile('cv_file')) {
            $data['cv_file'] = $request->file('cv_file')->store('profiles', 'public');
        } elseif ($profile) {
            unset($data['cv_file']);
        }

        Profile::updateOrCreate(['id' => optional($profile)->id], $data);

        return redirect()->route('admin.profile')->with('status', 'Profile updated.');
    }

    public function settings()
    {
        $settings = SiteSetting::first();

        return view('admin.settings', compact('settings'));
    }

    public function updateSettings(Request $request)
    {
        $data = $request->validate([
            'site_title' => ['nullable', 'string', 'max:255'],
            'theme_color' => ['nullable', 'string', 'max:50'],
            'footer_text' => ['nullable', 'string', 'max:255'],
            'author_name' => ['nullable', 'string', 'max:255'],
            'author_url' => ['nullable', 'string', 'max:255'],
            'favicon' => ['nullable', 'image', 'max:2048'],
        ]);

        $settings = SiteSetting::first();

        if ($request->hasFile('favicon')) {
            $data['favicon'] = $request->file('favicon')->store('settings', 'public');
        } elseif ($settings) {
            unset($data['favicon']);
        }

        SiteSetting::updateOrCreate(['id' => optional($settings)->id], $data);

        return redirect()->route('admin.settings')->with('status', 'Settings updated.');
    }

    public function socialLinks()
    {
        $links = SocialLink::orderBy('sort_order')->get();

        return view('admin.social-links', compact('links'));
    }

    public function storeSocialLink(Request $request)
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'max:255'],
            'icon_class' => ['nullable', 'string', 'max:255'],
            'url' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        SocialLink::create($data);

        return redirect()->route('admin.social-links')->with('status', 'Social link added.');
    }

    public function deleteSocialLink(SocialLink $socialLink)
    {
        $socialLink->delete();

        return redirect()->route('admin.social-links')->with('status', 'Social link deleted.');
    }

    public function skills()
    {
        $skills = Skill::orderBy('sort_order')->get();

        return view('admin.skills', compact('skills'));
    }

    public function storeSkill(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'proficiency_percent' => ['required', 'integer', 'min:0', 'max:100'],
            'type' => ['nullable', 'string', 'max:50'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        Skill::create($data);

        return redirect()->route('admin.skills')->with('status', 'Skill added.');
    }

    public function deleteSkill(Skill $skill)
    {
        $skill->delete();

        return redirect()->route('admin.skills')->with('status', 'Skill deleted.');
    }

    public function languages()
    {
        $languages = Language::orderBy('sort_order')->get();

        return view('admin.languages', compact('languages'));
    }

    public function storeLanguage(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'proficiency_percent' => ['required', 'integer', 'min:0', 'max:100'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        Language::create($data);

        return redirect()->route('admin.languages')->with('status', 'Language added.');
    }

    public function deleteLanguage(Language $language)
    {
        $language->delete();

        return redirect()->route('admin.languages')->with('status', 'Language deleted.');
    }

    public function knowledge()
    {
        $items = KnowledgeItem::orderBy('sort_order')->get();

        return view('admin.knowledge', compact('items'));
    }

    public function storeKnowledge(Request $request)
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        KnowledgeItem::create($data);

        return redirect()->route('admin.knowledge')->with('status', 'Knowledge item added.');
    }

    public function deleteKnowledge(KnowledgeItem $knowledgeItem)
    {
        $knowledgeItem->delete();

        return redirect()->route('admin.knowledge')->with('status', 'Knowledge item deleted.');
    }

    public function education()
    {
        $items = EducationItem::orderBy('sort_order')->get();

        return view('admin.education', compact('items'));
    }

    public function storeEducation(Request $request)
    {
        $data = $request->validate([
            'institution' => ['required', 'string', 'max:255'],
            'role' => ['nullable', 'string', 'max:255'],
            'date_range' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'certificate_file' => ['nullable', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        if ($request->hasFile('certificate_file')) {
            $data['certificate_file'] = $request->file('certificate_file')->store('education', 'public');
        }

        EducationItem::create($data);

        return redirect()->route('admin.education')->with('status', 'Education item added.');
    }

    public function deleteEducation(EducationItem $educationItem)
    {
        $educationItem->delete();

        return redirect()->route('admin.education')->with('status', 'Education item deleted.');
    }

    public function work()
    {
        $items = WorkExperience::with('testimonial')->orderBy('sort_order')->get();
        $testimonials = Testimonial::orderBy('sort_order')->get();

        return view('admin.work', compact('items', 'testimonials'));
    }

    public function storeWork(Request $request)
    {
        $data = $request->validate([
            'company' => ['required', 'string', 'max:255'],
            'role' => ['nullable', 'string', 'max:255'],
            'date_range' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'testimonial_id' => ['nullable', 'exists:testimonials,id'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        WorkExperience::create($data);

        return redirect()->route('admin.work')->with('status', 'Work experience added.');
    }

    public function deleteWork(WorkExperience $workExperience)
    {
        $workExperience->delete();

        return redirect()->route('admin.work')->with('status', 'Work experience deleted.');
    }

    public function testimonials()
    {
        $items = Testimonial::orderBy('sort_order')->get();

        return view('admin.testimonials', compact('items'));
    }

    public function storeTestimonial(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'role' => ['nullable', 'string', 'max:255'],
            'photo' => ['nullable', 'image', 'max:5120'],
            'rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'text' => ['required', 'string'],
            'context' => ['nullable', 'string', 'max:50'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('testimonials', 'public');
        }

        Testimonial::create($data);

        return redirect()->route('admin.testimonials')->with('status', 'Testimonial added.');
    }

    public function deleteTestimonial(Testimonial $testimonial)
    {
        $testimonial->delete();

        return redirect()->route('admin.testimonials')->with('status', 'Testimonial deleted.');
    }

    public function services()
    {
        $items = Service::orderBy('sort_order')->get();

        return view('admin.services', compact('items'));
    }

    public function storeService(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'cta_label' => ['nullable', 'string', 'max:255'],
            'cta_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        Service::create($data);

        return redirect()->route('admin.services')->with('status', 'Service added.');
    }

    public function deleteService(Service $service)
    {
        $service->delete();

        return redirect()->route('admin.services')->with('status', 'Service deleted.');
    }

    public function counters()
    {
        $items = Counter::orderBy('sort_order')->get();

        return view('admin.counters', compact('items'));
    }

    public function storeCounter(Request $request)
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'max:255'],
            'value' => ['required', 'integer', 'min:0'],
            'suffix' => ['nullable', 'string', 'max:10'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        Counter::create($data);

        return redirect()->route('admin.counters')->with('status', 'Counter added.');
    }

    public function deleteCounter(Counter $counter)
    {
        $counter->delete();

        return redirect()->route('admin.counters')->with('status', 'Counter deleted.');
    }

    public function brands()
    {
        $items = Brand::orderBy('sort_order')->get();

        return view('admin.brands', compact('items'));
    }

    public function storeBrand(Request $request)
    {
        $data = $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'max:5120'],
            'url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('brands', 'public');
        }

        Brand::create($data);

        return redirect()->route('admin.brands')->with('status', 'Brand added.');
    }

    public function deleteBrand(Brand $brand)
    {
        $brand->delete();

        return redirect()->route('admin.brands')->with('status', 'Brand deleted.');
    }
}
