@extends('layout')
@section('content')
<style>
.studio-top{display:flex;align-items:flex-end;justify-content:space-between;gap:14px;flex-wrap:wrap;margin:18px 0 24px}.studio-top h1{margin-bottom:5px}.studio-actions{display:flex;align-items:center;gap:8px;flex-wrap:wrap}.studio-actions .button{margin:0}.studio-status{display:inline-block;border-radius:20px;padding:4px 12px;background:#e4f4ef;color:#126c62;font-size:13px;font-weight:700}.studio-details>summary{font-size:19px;font-weight:700;line-height:1.45}.studio-details[open]>summary{margin-bottom:14px}.studio-details .muted{display:block;margin-top:8px}.studio-frame{width:100%;height:560px;border:1px solid #dce4ed;border-radius:12px;background:#fff;display:block}.studio-editor{display:grid;grid-template-columns:minmax(0,1fr);gap:10px}.studio-editor>details{border:1px solid #dce4ed;border-radius:10px;padding:14px}.studio-editor summary{font-weight:700}.studio-editor .value{margin:8px 0}.studio-editor .secondary{font-size:14px}#website-preview,#generate-website{scroll-margin-top:16px}button[disabled]{opacity:.6;cursor:wait}.studio-note{font-size:14px;color:#52647a;margin:10px 0 0}@media(max-width:600px){.studio-frame{height:460px}.studio-actions{width:100%}.studio-actions .button{font-size:14px}}
</style>
<a href="/">← Projects</a>
<div class="studio-top"><div><p class="pill">Website studio</p><h1>{{ $p['facts']['name'] ?? $p['name'] ?? 'Untitled project' }}</h1><p class="muted">{{ $p['facts']['city'] ?? $p['city'] ?? '' }}</p></div><span class="studio-status">{{ $p['published'] ? 'Published version available' : ($p['draft'] ? 'Draft ready' : ($p['facts'] ? 'Facts confirmed' : 'Setup required')) }}</span></div>
@if($p['facts'])
<section class="card" id="generate-website">
 <h2>{{ $p['draft'] ? 'Your website draft' : 'Generate your website' }}</h2>
 <p>{{ $p['draft'] ? 'Your saved draft is ready. Preview it below or regenerate from your confirmed business facts.' : 'Your business facts are saved. Generate a website without confirming them again.' }}</p>
 @error('generation')<p class="error" role="alert">{{ $message }}</p>@enderror
 <form action="/projects/{{ $p['id'] }}/generate" method="post" onsubmit="const b=this.querySelector('button'); b.disabled=true; b.textContent='Generating website…'; b.setAttribute('aria-busy','true');">
 @csrf<button type="submit" @class(['secondary'=>(bool)$p['draft']])>{{ $p['draft'] ? 'Regenerate entire draft' : 'Generate website' }}</button>
 @if($p['draft'])<a class="button" href="#website-preview">Preview website</a>@endif
 </form>
 @if($p['draft'])<p class="studio-note">Regenerating replaces the entire draft, including draft edits. The published version remains unchanged.</p>@endif
</section>
@endif
@if($p['draft'])
<section class="card" id="website-preview">
 <h2>Website preview</h2>
 @if(session('generation_notice'))<p class="notice" role="status">{{ session('generation_notice') }}</p>@endif
 <p class="muted">Private preview of your current draft. Not yet public unless you publish it. Uploaded photos are not included in this preview.</p>
 <iframe class="studio-frame" src="{{ route('projects.preview',$p['id']) }}" title="Private website preview"></iframe>
 <a class="button secondary" href="{{ route('projects.preview',$p['id']) }}" target="_blank" rel="noopener">Open full website preview ↗</a>
 <a class="button" href="#publish-website">Review and publish</a>
 <a class="button secondary" href="{{ route('projects.inquiries',$p['id']) }}">Visitor inquiries</a>
</section>
<section class="card"><h2>Edit website sections</h2><p class="muted">Open only the section you want to change. Confirm changes to its content when saving.</p><div class="studio-editor">
@foreach($p['draft'] as $section=>$content)
<details><summary>{{ ucfirst($section) }} — {{ $content['heading'] }}</summary>
@foreach($content['values'] as $field=>$value)<p class="value"><strong>{{ ucfirst($field) }}:</strong> {{ $value }}</p>@endforeach
<form action="/projects/{{ $p['id'] }}/sections/{{ $section }}" method="post">@csrf
<label>Heading<input name="heading" value="{{ $content['heading'] }}" required></label>
@foreach(\App\Services\WebsiteAI::FIELDS[$section] as $field)<label>{{ ucfirst($field) }}<textarea name="values[{{ $field }}]">{{ $content['values'][$field]??'' }}</textarea></label>@endforeach
<label><input type="checkbox" name="confirmed" value="1" required> I confirm the edited content is accurate.</label><button>Save section</button></form>
<form action="/projects/{{ $p['id'] }}/sections/{{ $section }}/regenerate" method="post" onsubmit="this.querySelector('button').disabled=true;this.querySelector('button').textContent='Regenerating…';">@csrf<button class="secondary">Regenerate this section</button></form><p class="studio-note">Regeneration uses the saved business facts for this section.</p>
</details>
@endforeach
</div></section>
<section class="card" id="publish-website"><h2>Publish website</h2><form action="/projects/{{ $p['id'] }}/publish" method="post">@csrf<p>Select photos you own or have permission to publish. Original documents remain private.</p>@foreach($p['files'] as $index=>$file)@if(str_starts_with($file['mime'],'image/'))<label><input type="checkbox" name="photos[]" value="{{ $index }}"> {{ $file['name'] }}</label>@endif @endforeach<label><input type="checkbox" name="confirmed" value="1" required> I approve the public content and selected photos.</label><button>Publish current draft</button></form></section>
@endif
@if($p['published'])<section class="card"><h2>Published website</h2><a href="{{ route('public.site',$p['slug']) }}" target="_blank" rel="noopener">{{ route('public.site',$p['slug']) }}</a><form action="/projects/{{ $p['id'] }}/unpublish" method="post">@csrf<button class="secondary">Unpublish</button></form></section>@endif
<details class="card studio-details" @if(!$p['facts']) open @endif><summary>Business facts @if($p['facts']) <span class="studio-status">Saved</span> @endif</summary><p>Enter only accurate information. Leave unknown fields blank. Changing confirmed facts requires generating a new draft; your published version is not affected.</p>
<form action="/projects/{{ $p['id'] }}/facts" method="post">@csrf<div class="grid">@foreach(['name'=>'Business name (required)','city'=>'City','phone'=>'Phone','email'=>'Email','address'=>'Address','hours'=>'Opening hours','about'=>'Business description','services'=>'Services / products','prices'=>'Prices with currency'] as $key=>$label)<div><label for="{{ $key }}">{{ $label }}</label>@if(in_array($key,['about','services','prices','hours']))<textarea id="{{ $key }}" name="{{ $key }}">{{ old($key,$p['facts'][$key]??'') }}</textarea>@else<input id="{{ $key }}" name="{{ $key }}" value="{{ old($key,$p['facts'][$key]??$p[$key]??'') }}" @required($key==='name')>@endif</div>@endforeach</div><label><input type="checkbox" name="confirmed" value="1" required> I confirm the business identity and the facts above.</label><button>Save confirmed facts</button></form></details>
<details class="card studio-details" @if(!$p['facts']) open @endif><summary>Research sources</summary><p class="muted">Optional when you already have confirmed facts. External research requires separate authorization and available provider quota.</p><p>{{ $p['city'] }}</p>@foreach($p['links'] as $link)<div class="value">{{ $link }}</div>@endforeach @foreach($p['files'] as $file)<div>{{ $file['name'] }}</div>@endforeach<form action="/projects/{{ $p['id'] }}/research" method="post">@csrf<label><input type="checkbox" name="consent" value="1" required> I authorize sending these sources to the configured AI provider and have permission to use them.</label><button>Research sources</button></form>@foreach($p['research']??[] as $result)<details class="card"><summary><strong>{{ $result['source'] }}</strong></summary>@if(isset($result['error']))<p class="error">{{ $result['error'] }}</p>@else<pre>{{ $result['result']['text'] }}</pre><details><summary>Provider evidence metadata (review before trusting)</summary><pre>{{ json_encode(['grounding'=>$result['result']['grounding'],'url_context'=>$result['result']['url_context']], JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES) }}</pre></details>@endif</details>@endforeach</details>
@endsection
