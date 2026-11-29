<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\WebsiteAI;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class WebsiteController extends Controller
{
  private const JSON = [
    'links',
    'files',
    'research',
    'facts',
    'draft',
    'published',
    'design'
  ];

  public function saveDesign(Request $r, int|string $id)
  {
    $p = $this->project($id);

    $validated = $r->validate([
      'theme' => 'required|string|in:artisan,corporate,technology,minimal',
      'hero_layout' => 'required|string|in:split,centered,compact',
      'font' => 'required|string|in:auto,serif,sans'
    ]);

    $design = $p['design'] ?? [];

    $design['theme'] = $validated['theme'];
    $design['hero_layout'] = $validated['hero_layout'];
    $design['font'] = $validated['font'];

    $this->update($id, [
      'design' => $design
    ]);

    return redirect(
      route('projects.show', $id) . '#website-preview'
    )->with('notice', 'Website design saved successfully.');
  }

  private function project(int|string $id): array
  {
    $row = DB::table('website_projects')->where('id', $id)->where('user_id', Auth::id())->first();
    abort_unless($row, 404);
    return $this->decode($row);
  }
  private function decode(object $row): array
  {
    $p = (array)$row;
    foreach (self::JSON as $k) $p[$k] = ($p[$k] ?? null) === null ? null : json_decode($p[$k], true, 512, JSON_THROW_ON_ERROR);
    return $p;
  }
  private function update(int|string $id, array $fields): void
  {
    foreach (self::JSON as $k) if (array_key_exists($k, $fields) && $fields[$k] !== null) $fields[$k] = json_encode($fields[$k], JSON_THROW_ON_ERROR);
    DB::table('website_projects')->where('id', $id)->where('user_id', Auth::id())->update($fields + ['updated_at' => now()]);
  }
  public function home()
  {
    return Auth::check() ? view('home', ['projects' => DB::table('website_projects')->where('user_id', Auth::id())->latest()->get()]) : redirect()->route('login');
  }
  public function loginForm()
  {
    return view('login');
  }
  public function login(Request $r)
  {
    $v = $r->validate(['email' => 'required|email', 'password' => 'required|string']);
    if (!Auth::attempt($v)) return back()->withErrors(['email' => 'Invalid credentials.']);
    $r->session()->regenerate();
    return redirect('/');
  }
  public function register(Request $r)
  {
    $v = $r->validate(['name' => 'required|string|max:100', 'email' => 'required|email|unique:users,email', 'password' => 'required|string|min:12|confirmed']);
    $u = User::create(['name' => $v['name'], 'email' => $v['email'], 'password' => Hash::make($v['password'])]);
    Auth::login($u);
    $r->session()->regenerate();
    return redirect('/');
  }
  public function logout(Request $r)
  {
    Auth::logout();
    $r->session()->invalidate();
    $r->session()->regenerateToken();
    return redirect('/login');
  }
  public function create(Request $r)
  {
    $v = $r->validate(['name' => 'nullable|string|max:160', 'city' => 'nullable|string|max:160', 'links' => 'nullable|string|max:3000', 'files' => 'nullable|array|max:4', 'files.*' => 'file|mimes:pdf,txt,csv,jpg,jpeg,png,webp|max:4096']);
    $links = array_values(array_unique(array_filter(array_map('trim', preg_split('/\R/', $v['links'] ?? '')))));
    if (count($links) > 3) return back()->withErrors(['links' => 'Maximum 3 links.']);
    foreach ($links as $url) {
      $p = parse_url($url);
      if (!filter_var($url, FILTER_VALIDATE_URL) || ($p['scheme'] ?? '') !== 'https' || isset($p['user']) || isset($p['pass']) || !str_contains($p['host'] ?? '', '.')) return back()->withErrors(['links' => 'Use public HTTPS URLs only.']);
    }
    if (empty($v['name']) && empty($v['city']) && !$links && !$r->hasFile('files')) return back()->withErrors(['name' => 'Provide at least one source.']);
    $files = [];
    foreach ($r->file('files', []) as $f) {
      $mime = $f->getMimeType();
      if (!in_array($mime, ['application/pdf', 'text/plain', 'text/csv', 'application/csv', 'image/jpeg', 'image/png', 'image/webp'])) return back()->withErrors(['files' => 'Unsupported file content.']);
    }
    foreach ($r->file('files', []) as $f) {
      $files[] = ['name' => $f->getClientOriginalName(), 'mime' => $f->getMimeType(), 'path' => $f->store('website-inputs', 'local')];
    }
    $slug = Str::slug($v['name'] ?? 'business') ?: 'business';
    $slug = substr($slug, 0, 100) . '-' . Str::lower(Str::random(12));
    $id = DB::table('website_projects')->insertGetId(['user_id' => Auth::id(), 'slug' => $slug, 'name' => $v['name'] ?? null, 'city' => $v['city'] ?? null, 'links' => json_encode($links), 'files' => json_encode($files), 'created_at' => now(), 'updated_at' => now()]);
    return redirect()->route('projects.show', $id);
  }
  public function show(int|string $id)
  {
    return view('project', ['p' => $this->project($id)]);
  }
  public function preview(int|string $id)
  {
    $p = $this->project($id);
    abort_unless($p['draft'], 404);
    $p['published'] = [
      'sections' => $p['draft'],
      'photos' => [],
      'design' => $p['design'] ?? ['theme' => 'artisan'],
    ];
    return response()->view('public-site', ['p' => $p])->header('Cache-Control', 'private, no-store')->header('X-Robots-Tag', 'noindex, nofollow')->header('X-Frame-Options', 'SAMEORIGIN');
  }
  public function research(Request $r, int|string $id, WebsiteAI $ai)
  {
    $p = $this->project($id);
    $r->validate(['consent' => 'accepted']);
    // Prepare a worksheet from saved notes; never modify confirmed facts or draft.
    if ($r->boolean('suggest_only')) {
      try {
        $worksheet = $ai->suggestFacts($p);
        $research = array_values(array_filter($p['research'] ?? [], static fn($entry) => ($entry['kind'] ?? '') !== 'fact_suggestions'));
        $research[] = ['kind' => 'fact_suggestions', 'source' => 'Business fact worksheet', 'suggestions' => $worksheet];
        $this->update($id, ['research' => $research]);
      } catch (\Throwable $e) {
        return back()->withErrors(['suggestions' => 'Could not prepare suggestions. Check successful research results and Gemini access. Existing facts and drafts are unchanged.']);
      }
      return redirect(route('projects.show', $id) . '#fact-assistant-v2')->with('notice', 'Suggestions prepared. Review the original sources and confirm only accurate details.');
    }
    try {
      $this->update($id, ['research' => $ai->research($p)]);
    } catch (\Throwable $e) {
      return back()->withErrors(['ai' => 'Research failed. Check configuration and retry.']);
    }
    return back()->with('notice', 'Review all evidence and resolve conflicts before confirming facts.');
  }
  public function facts(Request $r, int|string $id)
  {
    $p = $this->project($id);
    $rules = ['confirmed' => 'accepted', 'name' => 'required|string|max:160'];
    foreach (['city', 'phone', 'email', 'address', 'hours', 'about', 'services', 'prices'] as $k) $rules[$k] = 'nullable|string|max:3000';
    $v = $r->validate($rules);
    unset($v['confirmed']);
    $v = array_map(fn($x) => trim($x ?? ''), $v);
    if ($p['facts'] !== null && $v == $p['facts']) return back()->with('notice', 'Facts are unchanged. Your existing draft is preserved.');
    $this->update($id, ['facts' => $v, 'draft' => null]);
    return back()->with('notice', 'Facts saved. Generate a fresh draft. Existing public version is unchanged.');
  }
  public function generate(int|string $id, WebsiteAI $ai)
  {
    $p = $this->project($id);
    $redirect = redirect(route('projects.show', $id) . '#generate-website');
    if (!$p['facts']) return $redirect->withErrors(['generation' => 'Confirm your business facts first.']);
    try {
      $draft = $ai->generate($p['facts']);
      if (!$draft) throw new \RuntimeException('No website sections could be generated from the confirmed facts.');
      $this->update($id, ['draft' => $draft]);
    } catch (\Illuminate\Http\Client\ConnectionException $e) {
      return $redirect->withErrors(['generation' => 'Gemini connection failed or timed out. Check your network connection. The existing draft is unchanged.']);
    } catch (\JsonException $e) {
      return $redirect->withErrors(['generation' => 'Gemini returned invalid JSON. The existing draft is unchanged.']);
    } catch (\Throwable $e) {
      // Report only the exception type, never credentials, request bodies or private facts.
      \Illuminate\Support\Facades\Log::warning('Website generation failed', ['project_id' => $id, 'exception' => get_class($e)]);
      $message = $e->getMessage();
      $safe = $e instanceof \RuntimeException && (str_starts_with($message, 'Gemini request failed (HTTP ') || str_starts_with($message, 'Gemini returned ') || $message === 'Configure GEMINI_API_KEY and GEMINI_MODEL first.' || $message === 'No website sections could be generated from the confirmed facts.');
      return $redirect->withErrors(['generation' => ($safe ? $message : 'Generation failed (' . class_basename($e) . '). Check the Laravel log for the exception type.') . ' The existing draft is unchanged.']);
    }
    return redirect(route('projects.show', $id) . '#website-preview')->with('generation_notice', 'Website draft generated and saved. Review your private preview below.');
  }
  public function edit(Request $r, int|string $id, string $section)
  {
    $p = $this->project($id);
    abort_unless(isset($p['draft'][$section]), 404);
    $v = $r->validate(['heading' => 'required|string|max:120', 'values' => 'required|array', 'values.*' => 'nullable|string|max:3000', 'confirmed' => 'accepted']);
    $values = [];
    foreach (WebsiteAI::FIELDS[$section] as $field) if (trim($v['values'][$field] ?? '') !== '') $values[$field] = trim($v['values'][$field]);
    if (!$values) return back()->withErrors(['values' => 'Provide at least one fact.']);
    $p['draft'][$section] = ['heading' => $v['heading'], 'values' => $values];
    $this->update($id, ['draft' => $p['draft']]);
    return back()->with('notice', 'Section saved.');
  }
  public function regenerate(int|string $id, string $section, WebsiteAI $ai)
  {
    $p = $this->project($id);
    abort_unless(isset($p['draft'][$section]), 404);
    try {
      $new = $ai->generate($p['facts'], $section, $p['draft']);
      if (!isset($new[$section])) return back()->withErrors(['ai' => 'No approved facts for this section.']);
      $p['draft'][$section] = $new[$section];
      $this->update($id, ['draft' => $p['draft']]);
    } catch (\Throwable $e) {
      return back()->withErrors(['ai' => 'Regeneration failed; your draft is unchanged.']);
    }
    return back()->with('notice', 'Section regenerated from confirmed facts.');
  }
  public function publish(Request $r, int|string $id)
  {
    $p = $this->project($id);
    abort_unless($p['draft'], 422, 'Generate a draft first.');
    $r->validate(['confirmed' => 'accepted', 'photos' => 'nullable|array', 'photos.*' => 'integer|min:0']);
    $photos = [];
    foreach ($r->input('photos', []) as $i) {
      $f = $p['files'][$i] ?? null;
      if ($f && in_array($f['mime'], ['image/jpeg', 'image/png', 'image/webp'])) $photos[] = $f;
    }
    $this->update($id, [
      'published' => [
        'sections' => $p['draft'],
        'photos' => $photos,
        'design' => $p['design'] ?? ['theme' => 'artisan'],
      ],
      'published_at' => now(),
    ]);
    return back()->with('notice', 'Website published successfully.');
  }
  public function unpublish(int|string $id)
  {
    $this->project($id);
    $this->update($id, ['published' => null, 'published_at' => null]);
    return back()->with('notice', 'Unpublished.');
  }
  private function published(string $slug)
  {
    $row = DB::table('website_projects')->where('slug', $slug)->whereNotNull('published_at')->first();
    abort_unless($row, 404);
    return $this->decode($row);
  }
  public function publicSite(string $slug)
  {
    $p = $this->published($slug);
    return view('public-site', ['p' => $p]);
  }
  public function photo(string $slug, int|string $index)
  {
    $p = $this->published($slug);
    $f = $p['published']['photos'][$index] ?? null;
    abort_unless($f && in_array($f['mime'], ['image/jpeg', 'image/png', 'image/webp']), 404);
    /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
    $disk = Storage::disk('local');
    return $disk->response($f['path'], null, ['Content-Type' => $f['mime'], 'X-Content-Type-Options' => 'nosniff', 'Cache-Control' => 'no-store']);
  }
}
