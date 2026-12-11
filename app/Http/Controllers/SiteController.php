<?php

namespace App\Http\Controllers;

use App\Models\ArchitectureLayer;
use App\Models\BriefingRequest;
use App\Models\Capability;
use App\Models\ComparisonRow;
use App\Models\Faq;
use App\Models\Principle;
use App\Models\Safeguard;
use App\Models\Section;
use App\Models\Source;
use App\Models\StatusItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $sections = Section::visible()->orderBy('sort')->with('visibleItems')->get();

        return view('home', [
            'sections' => $sections,
            'hero' => $sections->firstWhere('key', 'hero'),
            'nav' => $sections->filter(fn (Section $s) => filled($s->nav_label)),
            'capabilities' => Capability::where('is_visible', true)->orderBy('sort')->get(),
            'principles' => Principle::where('is_visible', true)->with('source')->orderBy('sort')->get(),
            'safeguards' => Safeguard::where('is_visible', true)->orderBy('sort')->get(),
            'layers' => ArchitectureLayer::orderBy('sort')->get(),
            'rows' => ComparisonRow::orderBy('sort')->get(),
            'statusItems' => StatusItem::orderBy('sort')->get(),
            'faqs' => Faq::where('is_visible', true)->orderBy('sort')->get(),
            'sources' => Source::orderBy('number')->get(),
        ]);
    }

    public function briefing(Request $request): RedirectResponse
    {
        // Honeypot: a hidden field real visitors never see. Its name is deliberately
        // meaningless so browser autofill and password managers leave it alone.
        if (filled($request->input('nest_hp_check'))) {
            Log::notice('Briefing form submission discarded by the spam trap.', ['ip' => $request->ip()]);

            return redirect()->to(route('home').'#briefing')->with('briefing_sent', true);
        }

        $data = $request->validateWithBag('briefing', [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'company' => ['nullable', 'string', 'max:160'],
            'team_size' => ['nullable', 'string', 'max:60'],
            'first_task' => ['nullable', 'string', 'max:2000'],
        ]);

        BriefingRequest::create($data);

        return redirect()->to(route('home').'#briefing')->with('briefing_sent', true);
    }
}
