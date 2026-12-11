<?php

namespace Database\Seeders;

use App\Models\ArchitectureLayer;
use App\Models\Capability;
use App\Models\ComparisonRow;
use App\Models\Faq;
use App\Models\Principle;
use App\Models\Safeguard;
use App\Models\Section;
use App\Models\Setting;
use App\Models\Source;
use App\Models\StatusItem;
use Illuminate\Database\Seeder;

/**
 * The launch content of the NEST site. Runs once: if sections already exist it
 * leaves the database alone, so it never overwrites edits made in the admin.
 */
class ContentSeeder extends Seeder
{
    public function run(): void
    {
        if (Section::query()->exists()) {
            $this->command?->warn('Content already present, skipping ContentSeeder.');

            return;
        }

        Setting::put([
            'site_name' => 'nest',
            'site_title' => 'NEST — An engineering department on your laptop',
            'meta_description' => 'NEST understands your code, proves its fixes, ships to production and runs the infrastructure behind it, all from your own computer.',
            'footer_tagline' => 'Personal AI operating companion for Windows.',
            'footer_credit' => 'Created by Kennedy Musonda.',
            'copyright' => 'NEST',
        ]);

        // Sources ------------------------------------------------------------
        $sources = [];
        foreach ([
            [1, 'Stripe and Harris Poll, *The Developer Coefficient*, September 2018.', 'https://stripe.com/files/reports/the-developer-coefficient.pdf', 'stripe.com'],
            [2, 'B. Boehm and V. Basili, “Software Defect Reduction Top 10 List”, *IEEE Computer* 34(1), 2001.', 'https://doi.org/10.1109/2.962984', 'doi.org'],
            [3, 'IBM Security, *Cost of a Data Breach Report 2024*.', 'https://www.ibm.com/reports/data-breach', 'ibm.com'],
            [4, 'McKinsey & Company, “Unleashing developer productivity with generative AI”, June 2023.', 'https://www.mckinsey.com/capabilities/mckinsey-digital/our-insights/unleashing-developer-productivity-with-generative-ai', 'mckinsey.com'],
            [5, 'T. Ohno, *Toyota Production System: Beyond Large-Scale Production*, Productivity Press, 1988.', null, null],
            [6, 'J. Bezos, 2015 Letter to Amazon Shareholders, April 2016.', null, null],
            [7, 'E. Goldratt and J. Cox, *The Goal*, North River Press, 1984.', null, null],
            [8, 'A. Haynes et al., “A Surgical Safety Checklist to Reduce Morbidity and Mortality in a Global Population”, *NEJM* 360:491–499, 2009.', 'https://doi.org/10.1056/NEJMsa0810119', 'doi.org'],
            [9, 'F. Brooks, *The Mythical Man-Month*, Addison-Wesley, 1975.', null, null],
            [10, 'A. Grove, *High Output Management*, Random House, 1983.', null, null],
            [11, 'N. Forsgren, J. Humble and G. Kim, *Accelerate*, IT Revolution, 2018.', null, null],
            [12, 'G. Mark, *Attention Span*, Hanover Square Press, 2023.', null, null],
        ] as [$n, $citation, $url, $label]) {
            $sources[$n] = Source::create(['number' => $n, 'citation' => $citation, 'url' => $url, 'link_label' => $label])->id;
        }

        // Sections, in page order ---------------------------------------------
        $sort = 0;
        $section = function (string $key, string $name, array $data = [], array $items = []) use (&$sort) {
            $s = Section::create(['key' => $key, 'name' => $name, 'sort' => ++$sort] + $data);
            foreach ($items as $i => $item) {
                $s->items()->create($item + ['sort' => $i + 1]);
            }

            return $s;
        };

        $section('hero', 'Hero (3D nest)', [
            'title' => 'NEST',
            'eyebrow' => 'Local-first engineering intelligence',
            'lead' => 'Nest, a woven nest of light holding a warm spark, with the word NEST lit behind it.',
        ]);

        $section('intro', 'Introduction', [
            'eyebrow' => 'Introducing NEST',
            'title' => 'An entire engineering department, living quietly on your laptop.',
            'lead' => 'NEST understands your code, proves its fixes before it touches anything, ships to production, and runs the infrastructure behind it. You talk to it like a colleague. It asks before anything that matters, and it cannot destroy what you have built. Everything stays on your computer: your ideas are never sent to anyone else.',
            'extra' => [
                'primary_label' => 'Request a private briefing', 'primary_link' => '#briefing',
                'secondary_label' => 'See what it does', 'secondary_link' => '#capabilities',
            ],
        ], [
            ['title' => '5 hosts', 'body' => 'Vercel, Netlify, Render, Cloudflare Pages, GitHub Pages'],
            ['title' => 'Every fix', 'body' => 'tested on a copy of your project before it is applied'],
            ['title' => '0 secrets', 'body' => 'ever shown to the AI. Tokens live in an encrypted vault'],
            ['title' => 'Local first', 'body' => 'runs on your PC. The cloud is optional and budget-capped'],
        ]);

        $section('privacy', 'Privacy', [
            'nav_label' => 'Privacy',
            'title' => 'Your ideas stay yours. They never leave your computer.',
            'lead' => 'NEST lives on your own machine, not on someone else’s server. Your code, your plans, your conversations and your voice are kept in your system, and no one else sees them. Nothing is sent anywhere unless you decide it should be.',
        ], [
            ['title' => 'Runs on your PC', 'body' => 'Its AI brain, its memory and its voice all work on your laptop. It answers only to you.'],
            ['title' => 'Nothing shared with others', 'body' => 'Your projects are not uploaded, collected or used to train anyone else’s AI.'],
            ['title' => 'Private conversations', 'body' => 'Speech not meant for NEST is thrown away on the spot. It is never stored, logged or shown.'],
            ['title' => 'The cloud only if you choose', 'body' => 'Off by default. If you switch it on, passwords and keys are removed first, every message is logged, you set the budget, and projects you mark private never leave.'],
        ]);

        $section('cost', 'The cost of keeping things running', [
            'title' => 'The time and money lost to keeping things running, NEST gives back.',
            'lead' => 'Hours go to fixing instead of creating. Mistakes cost more the later they are caught. One overlooked security gap can cost millions. NEST is built to take that weight off your shoulders.',
        ], [
            ['title' => '42%', 'body' => 'of a developer’s week goes to maintenance: debugging, refactoring and dealing with bad code. That is 17.3 hours of a 41-hour week.', 'meta' => 'Stripe, The Developer Coefficient, 2018', 'source_id' => $sources[1]],
            ['title' => '100×', 'body' => 'Fixing a problem after delivery is often a hundred times more expensive than catching it during requirements and design.', 'meta' => 'Boehm & Basili, IEEE Computer, 2001', 'source_id' => $sources[2]],
            ['title' => '$4.88M', 'body' => 'The global average cost of a data breach. Most breaches start with something known and unpatched, or a secret left where it should not be.', 'meta' => 'IBM, Cost of a Data Breach Report, 2024', 'source_id' => $sources[3]],
            ['title' => '2×', 'body' => 'Developers can complete some coding tasks up to twice as fast with generative AI. The gain goes to the teams that can trust the output.', 'meta' => 'McKinsey, Unleashing developer productivity with generative AI, 2023', 'source_id' => $sources[4]],
        ]);

        $section('capabilities', 'Capabilities (lifecycle tabs)', [
            'nav_label' => 'Capabilities',
            'title' => 'One companion, across the whole life of your software.',
            'lead' => 'Most AI tools write code and leave you with the consequences. NEST works across the whole cycle, and every step is checked by NEST’s own code, not just written by a model.',
        ]);

        $section('principles', 'Principles', [
            'nav_label' => 'Principles',
            'title' => 'Built on ideas that already made fortunes.',
            'lead' => 'Nothing in NEST’s design is a novelty for its own sake. Each behaviour applies a principle that the world’s best-run organisations have already proven, at scale, with results on record.',
            'extra' => ['apply_label' => 'How NEST applies it'],
        ]);

        $section('safeguards', 'Safeguards', [
            'nav_label' => 'Safeguards',
            'title' => 'Autonomy where it is safe. Your signature where it counts.',
            'lead' => 'Every action NEST can take has a class and a policy. The closer an action gets to production, the more NEST needs from you, and it shows you the exact operation before you approve it.',
        ]);

        $section('evidence', 'Evidence', [
            'title' => 'Evidence, not eloquence.',
            'lead' => 'An answer that sounds right is worth nothing in production. NEST is built so that it can show you why it is right.',
            'extra' => [
                'chat_question' => 'Nest, why does shop.example.com show a 526 error?',
                'chat_answer' => 'Cloudflare reaches your origin, but your origin’s certificate fails validation. Here is the chain I checked:',
                'chat_steps' => [
                    ['text' => 'DNS resolves and the zone is proxied by Cloudflare.', 'failed' => false],
                    ['text' => 'SSL mode is Full (strict).', 'failed' => false],
                    ['text' => 'The origin certificate expired 3 days ago.', 'failed' => true],
                ],
                'chat_sources' => ['Cloudflare API · SSL settings', 'Origin TLS handshake', 'Certificate expiry'],
                'chat_next_label' => 'Next step:',
                'chat_next' => 'renew the origin certificate. Anything I change on Cloudflare waits for your approval.',
                'chat_caption' => 'Illustrative example of a NEST diagnosis.',
            ],
        ], [
            ['title' => 'Every claim carries its source.', 'body' => 'Answers about your project cite real files and lines. Code names that do not exist are flagged, not repeated.'],
            ['title' => 'Research is quote-checked.', 'body' => 'The AI may only state what it can quote. NEST checks each quote against the stored page and rejects the rest. Two sites make a finding “verified”.'],
            ['title' => 'Packages are looked up live.', 'body' => 'Invented package names are removed. Real ones are pinned to the latest release, and vulnerable or deprecated ones are flagged.'],
            ['title' => 'Your tests are the judge.', 'body' => 'A fix passes only if nothing new fails and the targeted test passes, on a copy of your project.'],
        ]);

        $section('architecture', 'Architecture', [
            'nav_label' => 'Architecture',
            'title' => 'Three layers, one boundary.',
            'lead' => 'The work happens on your laptop. Anything that reaches beyond it passes through the boundary gateway first, and projects marked local-only never leave at all.',
            'extra' => [
                'device_label' => 'Your laptop',
                'gateway_title' => 'Boundary gateway',
                'gateway_text' => 'Removes secrets · enforces privacy rules · checks the monthly budget · blocks local-only projects',
            ],
        ]);

        $section('comparison', 'Comparison table', [
            'title' => 'A different kind of assistant.',
            'lead' => 'Set beside the familiar approaches, the difference is in the details.',
            'extra' => ['col_feature' => 'Feature', 'col_cloud' => 'Cloud-based agents', 'col_local' => 'Local IDE extensions', 'col_nest' => 'NEST'],
        ]);

        $section('value', 'Value calculator', [
            'nav_label' => 'Value',
            'title' => 'Run your own numbers.',
            'lead' => 'Start from Stripe’s finding of 17.3 maintenance hours per developer each week. Decide for yourself how much of that work NEST should take on. The rest is arithmetic.',
            'extra' => [
                'source_number' => 1,
                'hours_per_week' => 17.3, 'working_weeks' => 46, 'week_length' => 41, 'currency' => '$',
                'default_devs' => 5, 'max_devs' => 100, 'default_cost' => 60, 'max_cost' => 250, 'default_share' => 25, 'max_share' => 60,
                'label_devs' => 'Developers on your team', 'label_cost' => 'Fully loaded cost per hour', 'label_share' => 'Share of maintenance NEST handles',
                'label_hours' => 'Engineering time returned each year', 'label_value' => 'Value of that time', 'label_fte' => 'Equivalent full-time hires',
                'note' => 'The share is your assumption, not a NEST result. Based on 46 working weeks a year.',
            ],
        ]);

        $section('who', 'Audiences', [
            'title' => 'Made for the people who build and run things.',
            'lead' => 'Whether you work alone or run a studio, NEST carries the work that usually needs a whole team.',
        ], [
            ['title' => 'Founders and solo builders', 'body' => 'The work of a reviewer, a release manager and an operations engineer, without the payroll. Brooks’s Law says adding people slows a late project; NEST adds capacity without adding people.', 'source_id' => $sources[9]],
            ['title' => 'Agencies and studios', 'body' => 'Many client projects, many hosts, many domains. NEST knows each project’s environments, watches them every ten minutes, and connects a custom domain on any of five hosts by voice.'],
            ['title' => 'Small product teams', 'body' => 'Documentation that stays honest, dependencies checked against live advisories, and releases that are tagged, verified and reversible. The habits of elite teams, without the platform team.', 'source_id' => $sources[11]],
        ]);

        $section('status', 'Status', [
            'title' => 'Built with rigour.',
            'lead' => 'NEST 0.1.0 is a working foundation, tested first where it matters most: local reliability and the security boundary.',
            'extra' => ['big_number' => '102', 'big_label' => 'automated tests, and counting'],
        ]);

        $section('faq', 'FAQ', [
            'nav_label' => 'FAQ',
            'title' => 'Questions, answered.',
            'lead' => 'The things engineers ask first. Anything else, ask us in a private briefing.',
        ]);

        $section('briefing', 'Private briefing form', [
            'nav_label' => 'Briefing',
            'eyebrow' => 'Private briefing',
            'title' => 'See NEST work on your own project.',
            'lead' => 'A private briefing is a live session on a codebase of your choosing. You watch NEST scan it, find what is wrong, prove a fix, and tell you what it would take to ship. Your code stays on your machine throughout.',
            'extra' => [
                'label_first' => 'What would you hand to NEST first?',
                'placeholder_first' => 'For example: our checkout keeps breaking after deploys',
                'team_sizes' => ['Just me', '2–10', '11–50', '51–200', 'More than 200'],
                'button' => 'Request my briefing',
                'success' => 'Thank you. Your request is in, and we will be in touch to arrange your briefing.',
            ],
        ]);

        $section('sources', 'Sources', ['title' => 'Sources']);

        // Capabilities --------------------------------------------------------
        foreach ([
            ['Understand', 'Know the code', 'It reads your project the way your best engineer would, only exactly.', 'NEST builds a precise map of every class, method and call from the code itself, plus git history, dependencies and test results, all kept in one local knowledge store.', '“Nest, which tests are failing, and what changed since yesterday?”', [
                'Class and sequence diagrams from parsed code, every arrow linked to its file and line, exportable as Mermaid.',
                'A call graph that never guesses. Calls whose target cannot be proven are counted, never drawn.',
                'Documentation kept honest. Docs that mention code which no longer exists are flagged with the exact line.',
                'Desktop awareness. It knows which project you are in from the active window, with no screenshots.',
            ], true],
            ['Advise', 'Find the risk', 'It finds the risk before the risk finds you.', 'NEST reviews your project the way a careful auditor would, and every finding points to exactly where it lives.', null, [
                'Dependencies checked against live package registries and security advisories. Vulnerable or deprecated packages are flagged.',
                'Security reviews, scans and investigations run on their own. Looking never needs permission.',
                'Critical findings block a release until they are dealt with.',
                'Every claim cites real files and lines. Code names that do not exist are flagged, not repeated.',
            ], true],
            ['Prove', 'Test before apply', 'Nothing is applied until your own tests agree.', 'Every fix is tested on a copy of your project first. It passes only if the targeted test passes and nothing new fails.', null, [
                'A failing test stops a fix.',
                'File changes are versioned before writing. “Nest, undo that” puts it back.',
                'Every change is read back to confirm it happened.',
                'Every action is written to an audit log.',
            ], false],
            ['Build', 'Idea to project', 'From an idea to a project you can stand behind.', 'NEST researches, designs and builds, and holds every step to the same standard of evidence.', null, [
                'Research is quote-checked. The AI may only state what it can quote, and two sites make a finding “verified”.',
                'Invented package names are removed. Real ones are pinned to the latest release.',
                'Builds run in a sandbox, apart from your working copy.',
                'Run, install and commit ask first, with a secret scan before every commit.',
            ], true],
            ['Ship', 'Release & deploy', 'Releases that are tagged, verified and reversible.', 'Every release passes the same build, test, security and readiness checks, then deploys to the host you already use.', null, [
                'Five hosts: Vercel, Netlify, Render, Cloudflare Pages and GitHub Pages.',
                'A custom domain connected on any of the five, by voice.',
                'Health-checked deployments with one-approval rollback.',
                'Never a forced push. Anything aimed at production asks every time.',
            ], true],
            ['Operate', 'Run production', 'It keeps watch, so you can keep building.', 'NEST knows each project’s environments and watches them every ten minutes. When something goes wrong, the alert reaches you at once, with the cause.', '“Nest, why does shop.example.com show a 526 error?”', [
                'Health checks, investigations and reports run on their own.',
                'Production changes show the exact tool and arguments before you approve.',
                'Restoring a production database takes a safety backup first, and you type its name to confirm.',
                'Nothing in NEST can delete a database, a DNS record, a service, a container or a volume.',
            ], true],
            ['Voice', 'Just talk', 'Ask out loud, without leaving your work.', 'You talk to NEST like a colleague. It knows which project you are in and only interrupts for what matters.', null, [
                'Listening and speaking both run on your laptop.',
                'Speech not meant for NEST is thrown away on the spot: never stored, logged or shown.',
                'One sentence can scan a codebase, check every dependency and ship a release.',
                'It knows your project from the active window, with no screenshots.',
            ], true],
        ] as $i => [$name, $tagline, $headline, $body, $quote, $bullets, $strip]) {
            Capability::create([
                'name' => $name, 'tagline' => $tagline, 'headline' => $headline, 'body' => $body, 'quote' => $quote,
                'bullets' => array_map(fn ($b) => ['text' => $b], $bullets), 'show_in_strip' => $strip, 'sort' => $i + 1,
            ]);
        }

        // Principles ----------------------------------------------------------
        foreach ([
            ['Toyota Production System', 'Taiichi Ohno, 1988', 5, 'Stop the line the moment something is wrong.', 'Jidoka, automation with a human touch: machines that halt on a defect instead of passing it on. It made Toyota the benchmark for quality in manufacturing.', 'Critical findings block a release. A failing test stops a fix. Production alerts reach you at once, with the cause.'],
            ['One-way and two-way doors', 'Jeff Bezos, 2015 shareholder letter', 6, 'Move fast on reversible decisions. Slow down on irreversible ones.', 'Most decisions can be undone, and treating them as permanent makes a company slow. The few that cannot be undone deserve real deliberation.', 'Reversible work runs on its own and can be undone. Production changes ask every time. Deletion is simply not possible.'],
            ['Theory of Constraints', 'Eliyahu Goldratt, The Goal, 1984', 7, 'Improve the bottleneck. Everything else is an illusion of progress.', 'A system moves only as fast as its slowest step. For most software businesses that step is not writing code; it is everything around it.', 'NEST spends its effort on the slow steps: finding the cause, proving the fix, releasing safely, keeping production up.'],
            ['The checklist', 'Haynes et al., NEJM, 2009', 8, 'Simple checks, run every time, save lives.', 'A 19-item surgical checklist across eight hospitals cut deaths from 1.5% to 0.8% and complications from 11% to 7%.', 'Every release passes the same build, test, security and readiness checks. Every change is read back to confirm it happened.'],
            ['Leverage', 'Andy Grove, High Output Management, 1983', 10, 'A leader’s output is the output of everything they influence.', 'Intel’s former CEO taught managers to choose high-leverage activities: the ones whose effect multiplies across the organisation.', 'One sentence to NEST can scan a codebase, check every dependency and ship a release. Your judgement, multiplied.'],
            ['Delivery performance', 'Forsgren, Humble & Kim, Accelerate, 2018', 11, 'How you deliver software predicts how your company performs.', 'Years of research across thousands of organisations found elite teams deploy more often, recover faster, and fail less, and that this tracks business results.', 'Small verified releases, health-checked deployments, and one-approval rollback: the practices of elite teams, built in.'],
            ['Protected attention', 'Gloria Mark, Attention Span, 2023', 12, 'Attention on a screen now lasts about 47 seconds.', 'Two decades of workplace research show constant switching between apps and tasks drains focus and raises stress.', 'You ask out loud, without leaving your work. NEST knows which project you are in and only interrupts for what matters.'],
        ] as $i => [$name, $citation, $src, $headline, $body, $application]) {
            Principle::create(compact('name', 'citation', 'headline', 'body', 'application') + ['source_id' => $sources[$src], 'sort' => $i + 1]);
        }

        // Safeguards ----------------------------------------------------------
        foreach ([
            ['Runs on its own', 'Read, check, diagnose, report', 'Health checks, scans, security reviews and investigations.'],
            ['Saved first, undoable', 'File changes', 'Versioned before writing. “Nest, undo that” puts it back.'],
            ['Asks first', 'Run, install, commit', 'A secret scan before every commit. Never a forced push.'],
            ['Asks every time', 'Anything aimed at production', 'Shows the exact tool and arguments. One approval, one use. Change a detail and it asks again.'],
            ['Asks explicitly', 'Restoring a production database', 'Takes a safety backup first, and you must type the database’s name to confirm.'],
            ['Never', 'Nothing in NEST can delete a database, a DNS record, a service, a container or a volume.', 'Every change is read back to confirm it happened, every action is written to an audit log, and one command revokes every stored provider credential.'],
        ] as $i => [$level, $title, $body]) {
            Safeguard::create(['level' => $level, 'title' => $title, 'body' => $body, 'tone' => $i + 1, 'sort' => $i + 1]);
        }

        // Architecture --------------------------------------------------------
        foreach ([
            ['Interaction', 'Where you work with NEST', ['VS Code extension', 'Desktop app', 'Live diagnostics', 'Approvals view', 'Voice listener', 'UML diagrams'], 'device', false],
            ['Local execution', 'The engine that does the work', ['Supervisor', 'Research agent', 'Design & build', 'Sandbox builds', 'Local models', 'Knowledge store', 'Git & GitHub'], 'device', true],
            ['Cloud integration', 'Optional, only when you configure it', ['Cloud models', 'Web search', 'Package registries', 'Vulnerability databases'], 'cloud', false],
        ] as $i => [$title, $subtitle, $chips, $zone, $core]) {
            ArchitectureLayer::create(['title' => $title, 'subtitle' => $subtitle, 'chips' => $chips, 'zone' => $zone, 'is_core' => $core, 'sort' => $i + 1]);
        }

        // Comparison ----------------------------------------------------------
        foreach ([
            ['Execution', 'Runs continuously; tells you after it’s done', 'Script-based; often lacks context', 'Pauses for approval before risky tools'],
            ['Memory', 'Lost on restart or timeout', 'Temporary; managed by hand', 'Saved state that survives restarts'],
            ['Tool output', 'Raw output fed into the prompt', 'Interpolated; may leak into the prompt', 'Numbered sources, treated as data'],
            ['Models', 'Mainly remote APIs', 'Local, with limited tools', 'Local first, cloud optional'],
            ['Security', 'Network exposure; credentials for everything', 'Sandboxed but shallow', 'Gateway with read-only vs write permissions'],
        ] as $i => [$feature, $cloud, $local, $nest]) {
            ComparisonRow::create(compact('feature', 'cloud', 'local', 'nest') + ['sort' => $i + 1]);
        }

        // Status --------------------------------------------------------------
        foreach ([
            ['Backend API', 'Verified', 'pass', 'Local only, token-protected'],
            ['Data store', 'Verified', 'pass', 'Consistency confirmed'],
            ['VS Code extension', 'Verified', 'pass', 'Live integration with the backend'],
            ['Voice interaction', 'Verified', 'pass', 'English commands recognised on device'],
            ['External services', 'Validated', 'sim', 'Exercised against recorded responses'],
            ['Desktop app', 'In development', 'neutral', 'Packaging for desktop platforms'],
            ['Cloud benchmarking', 'Coming next', 'neutral', 'Comparing local and cloud models side by side'],
        ] as $i => [$name, $label, $tone, $note]) {
            StatusItem::create(compact('name', 'label', 'tone', 'note') + ['sort' => $i + 1]);
        }

        // FAQ -----------------------------------------------------------------
        foreach ([
            ['Does my code leave my laptop?', 'Not unless you allow it. Analysis runs locally. If you configure a cloud model, requests pass through the boundary gateway, which removes secrets first. Projects marked local-only can’t send data at all.', true],
            ['What do I need to run it?', 'A laptop able to run local models and sandbox builds, with enough RAM for the models. Cloud benchmarking and web research also need valid credentials for those services.', false],
            ['Which languages does it understand?', 'Structure extraction currently covers Python and TypeScript/JavaScript.', false],
            ['Does it work offline?', 'Yes, for local analysis, voice and local model inference. Research, package checks and cloud benchmarks need a connection; when one is missing, NEST says so and falls back to its local knowledge.', false],
            ['Is my voice recorded?', 'No. Speech is processed on your machine and isn’t kept.', false],
        ] as $i => [$question, $answer, $open]) {
            Faq::create(['question' => $question, 'answer' => $answer, 'is_open' => $open, 'sort' => $i + 1]);
        }
    }
}
