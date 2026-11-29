@extends('layout')
@section('content')
<style>
  .studio-top {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 14px;
    flex-wrap: wrap;
    margin: 18px 0 24px
  }

  .studio-top h1 {
    margin-bottom: 5px
  }

  .studio-actions {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap
  }

  .studio-actions .button {
    margin: 0
  }

  .studio-status {
    display: inline-block;
    border-radius: 20px;
    padding: 4px 12px;
    background: #e4f4ef;
    color: #126c62;
    font-size: 13px;
    font-weight: 700
  }

  .studio-details>summary {
    font-size: 19px;
    font-weight: 700;
    line-height: 1.45
  }

  .studio-details[open]>summary {
    margin-bottom: 14px
  }

  .studio-details .muted {
    display: block;
    margin-top: 8px
  }

  .studio-frame {
    width: 100%;
    height: 560px;
    border: 1px solid #dce4ed;
    border-radius: 12px;
    background: #fff;
    display: block
  }

  .studio-editor {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    gap: 10px
  }

  .studio-editor>details {
    border: 1px solid #dce4ed;
    border-radius: 10px;
    padding: 14px
  }

  .studio-editor summary {
    font-weight: 700
  }

  .studio-editor .value {
    margin: 8px 0
  }

  .studio-editor .secondary {
    font-size: 14px
  }

  #website-preview,
  #generate-website {
    scroll-margin-top: 16px
  }

  button[disabled] {
    opacity: .6;
    cursor: wait
  }

  .studio-note {
    font-size: 14px;
    color: #52647a;
    margin: 10px 0 0
  }

  @media(max-width:600px) {
    .studio-frame {
      height: 460px
    }

    .studio-actions {
      width: 100%
    }

    .studio-actions .button {
      font-size: 14px
    }
  }

  /* Visual website editor */
  main:has(.studio-frame) {
    max-width: 1600px;
  }

  .studio-devices {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px;
    padding: 12px;
    background: #f1f5f9;
    border-radius: 10px;
    margin-bottom: 16px;
  }

  .studio-devices label {
    display: flex;
    align-items: center;
    gap: 6px;
    margin: 0;
    padding: 8px 12px;
    background: white;
    border: 1px solid #dce4ed;
    border-radius: 8px;
    cursor: pointer;
    font-size: 13px;
  }

  .studio-devices label:has(input:checked) {
    background: #126c62;
    color: white;
    border-color: #126c62;
  }

  .studio-canvas {
    padding: 12px;
    background: #e2e8f0;
    border-radius: 12px;
    min-width: 0;
  }

  .studio-frame {
    width: 100%;
    max-width: 100%;
    height: 720px;
    margin: auto;
    transition: width 0.25s ease;
    background: white;
    box-shadow: 0 8px 24px #13263b12;
  }

  #website-preview:has(#device-tablet:checked) .studio-frame {
    width: 768px;
  }

  #website-preview:has(#device-mobile:checked) .studio-frame {
    width: 390px;
  }

  .studio-editor>details {
    background: #f8fafc;
    transition: border-color 0.2s ease;
  }

  .studio-editor>details:hover {
    border-color: #126c62;
  }

  @media (min-width: 1200px) {
    main:has(.studio-frame) {
      display: grid;
      grid-template-columns: minmax(0, 2.3fr) minmax(320px, 1fr);
      gap: 20px;
      align-items: start;
    }

    main:has(.studio-frame)>* {
      grid-column: 1 / -1;
      margin-block: 0;
    }

    main>#website-preview {
      grid-column: 1;
      min-width: 0;
    }

    main>section:has(.studio-editor) {
      grid-column: 2;
      min-width: 0;
    }
  }
</style>
<a href="/">← Projects</a>
<div class="studio-top">
  <div>
    <p class="pill">Website studio</p>
    <h1>{{ $p['facts']['name'] ?? $p['name'] ?? 'Untitled project' }}</h1>
    <p class="muted">{{ $p['facts']['city'] ?? $p['city'] ?? '' }}</p>
  </div><span class="studio-status">{{ $p['published'] ? 'Published version available' : ($p['draft'] ? 'Draft ready' : ($p['facts'] ? 'Facts confirmed' : 'Setup required')) }}</span>
</div>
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
<h2>Website design</h2>
<form class="studio-design-v2" method="post" action="{{ route('projects.design', $p['id']) }}" style="display:grid;gap:12px;margin:16px 0">
 @csrf
 @php $currentDesign = $p['design'] ?? []; @endphp
 <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:12px">
  <div><label for="studio-theme">Theme</label><select id="studio-theme" name="theme" style="width:100%">
   @foreach(['artisan'=>'Artisan - natural','corporate'=>'Corporate - professional','technology'=>'Technology - modern','minimal'=>'Minimal - soft'] as $value=>$label)
    <option value="{{ $value }}" @selected(($currentDesign['theme'] ?? 'artisan') === $value)>{{ $label }}</option>
   @endforeach
  </select></div>
  <div><label for="studio-hero">Hero layout</label><select id="studio-hero" name="hero_layout" style="width:100%">
   @foreach(['split'=>'Split - text and artwork','centered'=>'Centered - full-width headline','compact'=>'Compact - text only'] as $value=>$label)
    <option value="{{ $value }}" @selected(($currentDesign['hero_layout'] ?? 'split') === $value)>{{ $label }}</option>
   @endforeach
  </select></div>
  <div><label for="studio-font">Heading typography</label><select id="studio-font" name="font" style="width:100%">
   @foreach(['auto'=>'Match theme','serif'=>'Editorial serif','sans'=>'Modern sans-serif'] as $value=>$label)
    <option value="{{ $value }}" @selected(($currentDesign['font'] ?? 'auto') === $value)>{{ $label }}</option>
   @endforeach
  </select></div>
 </div>
 @foreach(['theme','hero_layout','font'] as $field) @error($field)<p class="error" role="alert">{{ $message }}</p>@enderror @endforeach
 <div><button type="submit">Apply website design</button></div>
 <p class="muted">Design changes are saved to the draft. Publish again to update the public website. No business facts are changed.</p>
</form>
  <h2>Website preview</h2>
  @if(session('generation_notice'))<p class="notice" role="status">{{ session('generation_notice') }}</p>@endif
  <p class="muted">Private preview of your current draft. Not yet public unless you publish it. Uploaded photos are not included in this preview.</p>

  <div class="studio-devices" role="group"
    aria-label="Preview device">

    <label>
      <input type="radio"
        name="preview-device"
        id="device-desktop"
        checked>
      Desktop
    </label>

    <label>
      <input type="radio"
        name="preview-device"
        id="device-tablet">
      Tablet
    </label>

    <label>
      <input type="radio"
        name="preview-device"
        id="device-mobile">
      Mobile
    </label>

  </div>

  <div class="studio-canvas">
    <iframe
      class="studio-frame"
      src="{{ route('projects.preview', $p['id']) }}"
      title="Private website preview">
    </iframe>
  </div>

  <a class="button secondary" href="{{ route('projects.preview',$p['id']) }}" target="_blank" rel="noopener">Open full website preview ↗</a>
  <a class="button" href="#publish-website">Review and publish</a>
  <a class="button secondary" href="{{ route('projects.inquiries',$p['id']) }}">Visitor inquiries</a>
</section>
<section class="card">
  <h2>Edit website sections</h2>
  <p class="muted">Open only the section you want to change. Confirm changes to its content when saving.</p>
  <div class="studio-editor">
    @foreach($p['draft'] as $section=>$content)
    <details>
      <summary>{{ ucfirst($section) }} — {{ $content['heading'] }}</summary>
      @foreach($content['values'] as $field=>$value)<p class="value"><strong>{{ ucfirst($field) }}:</strong> {{ $value }}</p>@endforeach
      <form action="/projects/{{ $p['id'] }}/sections/{{ $section }}" method="post">@csrf
        <label>Heading<input name="heading" value="{{ $content['heading'] }}" required></label>
        @foreach(\App\Services\WebsiteAI::FIELDS[$section] as $field)<label>{{ ucfirst($field) }}<textarea name="values[{{ $field }}]">{{ $content['values'][$field]??'' }}</textarea></label>@endforeach
        <label><input type="checkbox" name="confirmed" value="1" required> I confirm the edited content is accurate.</label><button>Save section</button>
      </form>
      <form action="/projects/{{ $p['id'] }}/sections/{{ $section }}/regenerate" method="post" onsubmit="this.querySelector('button').disabled=true;this.querySelector('button').textContent='Regenerating…';">@csrf<button class="secondary">Regenerate this section</button></form>
      <p class="studio-note">Regeneration uses the saved business facts for this section.</p>
    </details>
    @endforeach
  </div>
</section>
<section class="card" id="publish-website">
  <h2>Publish website</h2>
  <form action="/projects/{{ $p['id'] }}/publish" method="post">@csrf<p>Select photos you own or have permission to publish. Original documents remain private.</p>@foreach($p['files'] as $index=>$file)@if(str_starts_with($file['mime'],'image/'))<label><input type="checkbox" name="photos[]" value="{{ $index }}"> {{ $file['name'] }}</label>@endif @endforeach<label><input type="checkbox" name="confirmed" value="1" required> I approve the public content and selected photos.</label><button>Publish current draft</button></form>
</section>
@endif
@if($p['published'])<section class="card">
  <h2>Published website</h2><a href="{{ route('public.site',$p['slug']) }}" target="_blank" rel="noopener">{{ route('public.site',$p['slug']) }}</a>
  <form action="/projects/{{ $p['id'] }}/unpublish" method="post">@csrf<button class="secondary">Unpublish</button></form>
</section>@endif
<details class="card studio-details" @if(!$p['facts']) open @endif>
  <summary>Business facts @if($p['facts']) <span class="studio-status">Saved</span> @endif</summary>
  <p>Enter only accurate information. Leave unknown fields blank. Changing confirmed facts requires generating a new draft; your published version is not affected.</p>
  <div class="card" id="fact-assistant-v2" style="margin-bottom:16px">
 @php
  $factWorksheet = [];
  $hasResearchNotes = false;
  foreach ($p['research'] ?? [] as $researchEntry) {
      if (($researchEntry['kind'] ?? '') === 'fact_suggestions') {
          $factWorksheet = $researchEntry['suggestions'] ?? [];
      } elseif (!isset($researchEntry['error']) && !empty($researchEntry['result']['text'])) {
          $hasResearchNotes = true;
      }
  }
 @endphp
 <h2>AI business fact assistant</h2>
 <p>Prepare suggestions from your saved research notes. These are not verified facts. Compare each excerpt with the original document or listing. Confirm the correct business identity before saving.</p>
 @if($hasResearchNotes)
  <form action="/projects/{{ $p['id'] }}/research" method="post" onsubmit="this.querySelector('button').disabled=true;this.querySelector('button').textContent='Preparing suggestions...';">
   @csrf
   <input type="hidden" name="suggest_only" value="1">
   <label><input type="checkbox" name="consent" value="1" required> I authorize Gemini to analyze the saved research notes.</label>
   <button type="submit">{{ $factWorksheet ? 'Refresh fact suggestions' : 'Prepare suggested facts' }}</button>
  </form>
 @else
  <p>Run Research sources first. You can still enter confirmed facts manually if research is unavailable.</p>
 @endif
 @error('suggestions')<p class="error" role="alert">{{ $message }}</p>@enderror
 @if($factWorksheet)
  <p><strong>{{ $p['facts'] ? 'Saved facts are unchanged. Apply a suggestion only if it is accurate.' : 'Supported document suggestions are prefilled below. Review them before saving.' }}</strong></p>
  <p>Web and link results require manual review. Conflicting and unsupported values are not prefilled.</p>
  <details open><summary><strong>Review evidence and unanswered questions</strong></summary>
   @foreach($factWorksheet as $factKey => $suggestion)
    <div style="border-top:1px solid #dce4ed;padding:12px 0;overflow-wrap:anywhere">
     <strong>{{ ucfirst($factKey) }} — {{ ucfirst($suggestion['status']) }}</strong>
     @if($suggestion['value'] !== '')<p style="white-space:pre-wrap">{{ $suggestion['value'] }}</p>@endif
     @if($suggestion['note'] !== '')<p>{{ $suggestion['note'] }}</p>@endif
     @foreach($suggestion['evidence'] as $evidence)
      <p class="muted" style="white-space:pre-wrap">Research note: {{ $evidence['source'] }} — {{ $evidence['quote'] }}</p>
     @endforeach
     @if($suggestion['status'] === 'suggested' && $suggestion['value'] !== '')
      <button type="button" class="secondary" data-fact-field="{{ $factKey }}" data-fact-value="{{ $suggestion['value'] }}" onclick="const field=document.getElementById(this.dataset.factField); if(field){const panel=field.closest('details');if(panel)panel.open=true;field.value=this.dataset.factValue;field.focus();}">Use this suggestion</button>
     @endif
    </div>
   @endforeach
  </details>
 @endif
</div>
<form action="/projects/{{ $p['id'] }}/facts" method="post">@csrf<div class="grid">@foreach(['name'=>'Business name (required)','city'=>'City','phone'=>'Phone','email'=>'Email','address'=>'Address','hours'=>'Opening hours','about'=>'Business description','services'=>'Services / products','prices'=>'Prices with currency'] as $key=>$label)<div><label for="{{ $key }}">{{ $label }}</label>@if(in_array($key,['about','services','prices','hours']))<textarea id="{{ $key }}" name="{{ $key }}">{{ old($key, $p['facts'] !== null ? ($p['facts'][$key] ?? '') : ($factWorksheet[$key]['value'] ?? '')) }}</textarea>@else<input id="{{ $key }}" name="{{ $key }}" value="{{ old($key, $p['facts'] !== null ? ($p['facts'][$key] ?? '') : (!empty($factWorksheet[$key]['value']) ? $factWorksheet[$key]['value'] : (in_array($factWorksheet[$key]['status'] ?? '', ['conflict','review'],true) ? '' : ($p[$key] ?? '')))) }}" @required($key==='name' )>@endif</div>@endforeach</div><label><input type="checkbox" name="confirmed" value="1" required> I confirm the business identity and the facts above.</label><button>Save confirmed facts</button></form>
</details>
<details class="card studio-details" @if(!$p['facts']) open @endif>
  <summary>Research sources</summary>
  <p class="muted">Optional when you already have confirmed facts. External research requires separate authorization and available provider quota.</p>
  <p>{{ $p['city'] }}</p>@foreach($p['links'] as $link)<div class="value">{{ $link }}</div>@endforeach @foreach($p['files'] as $file)<div>{{ $file['name'] }}</div>@endforeach<form action="/projects/{{ $p['id'] }}/research" method="post">@csrf<label><input type="checkbox" name="consent" value="1" required> I authorize sending these sources to the configured AI provider and have permission to use them.</label><button>Research sources</button></form>@foreach($p['research']??[] as $result)
@continue(($result['kind'] ?? '') === 'fact_suggestions')
<details class="card">
    <summary><strong>{{ $result['source'] }}</strong></summary>@if(isset($result['error']))<p class="error">{{ $result['error'] }}</p>@else
    <pre>{{ $result['result']['text'] }}</pre>
    <details>
      <summary>Provider evidence metadata (review before trusting)</summary>
      <pre>{{ json_encode(['grounding'=>$result['result']['grounding'],'url_context'=>$result['result']['url_context']], JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES) }}</pre>
    </details>@endif
  </details>@endforeach
</details>
@endsection