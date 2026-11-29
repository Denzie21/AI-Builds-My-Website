@php
$preview=request()->routeIs('projects.preview');
$sections=$p['published']['sections']??[];
$hero=$sections['hero']['values']??[];
$name=$hero['name']??'Business website';
$city=$hero['city']??'';
$about=$sections['about']['values']['about']??'';
$services=$sections['services']['values']['services']??'';
$items=array_values(array_filter(array_map('trim',preg_split('/[\r\n,]+/u',$services)?:[])));
$prices=$sections['prices']['values']['prices']??'';
$contact=$sections['contact']['values']??[];
$photos=$p['published']['photos']??[];
$preview=request()->routeIs('projects.preview');

$allowedThemes = [
'artisan',
'corporate',
'technology',
'minimal'
];

$theme = $p['published']['design']['theme'] ?? 'artisan';

if ($preview) {
$theme = request()->query('theme', $theme);
}

if (!is_string($theme) || !in_array($theme, $allowedThemes, true)) {
$theme = 'artisan';
}

 // studio-design-v2: whitelist all rendering options, including legacy snapshots.
 $studioDesign = $p['published']['design'] ?? [];
 $studioChoice = static function ($value, array $allowed, string $default): string {
     return is_string($value) && in_array($value, $allowed, true) ? $value : $default;
 };
 $studioTheme = $studioChoice($studioDesign['theme'] ?? null, ['artisan','corporate','technology','minimal'], 'artisan');
 $studioLayout = $studioChoice($studioDesign['hero_layout'] ?? null, ['split','centered','compact'], 'split');
 $studioFont = $studioChoice($studioDesign['font'] ?? null, ['auto','serif','sans'], 'auto');
 if ($preview) {
     $studioTheme = $studioChoice(request()->query('theme', $studioTheme), ['artisan','corporate','technology','minimal'], $studioTheme);
 }
@endphp
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>{{ $name }}</title>
  <style>
    :root {
      --forest: #173e36;
      --deep: #102d29;
      --cream: #f8f5ed;
      --ink: #203a34;
      --muted: #53675e;
      --gold: #e8c28a;
      --line: #dddcd0
    }

    * {
      box-sizing: border-box
    }

    html {
      scroll-behavior: smooth
    }

    body {
      margin: 0;
      background: var(--cream);
      color: var(--ink);
      font: 16px/1.65 system-ui, sans-serif
    }

    a {
      color: inherit
    }

    a:focus-visible,
    button:focus-visible,
    input:focus-visible,
    textarea:focus-visible {
      outline: 3px solid #b97732;
      outline-offset: 3px
    }

    .wrap {
      width: min(1120px, calc(100% - 40px));
      margin: auto
    }

    .nav {
      background: var(--deep);
      color: #fff
    }

    .nav .wrap {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 18px;
      min-height: 74px;
      flex-wrap: wrap;
      padding-block: 12px
    }

    .brand {
      font-weight: 800;
      text-decoration: none;
      letter-spacing: -.025em;
      font-size: 20px
    }

    .links {
      display: flex;
      align-items: center;
      gap: 22px;
      flex-wrap: wrap
    }

    .links a {
      text-decoration: none;
      font-size: 14px
    }

    .cta {
      display: inline-block;
      background: var(--gold);
      color: var(--deep);
      padding: 13px 23px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 750;
      border: 0;
      font-size: 15px;
      cursor: pointer
    }

    .cta.dark {
      background: var(--forest);
      color: white
    }

    .hero {
      background: radial-gradient(ellipse at 85% 15%, #416f5a, transparent 55%), linear-gradient(120deg, var(--deep), var(--forest));
      color: white;
      padding: clamp(55px, 9vw, 112px) 0
    }

    .hero-grid {
      display: grid;
      grid-template-columns: 1.35fr 1fr;
      gap: 42px;
      align-items: center
    }

    .eyebrow {
      text-transform: uppercase;
      letter-spacing: .18em;
      font-size: 11px;
      font-weight: 800;
      color: var(--muted)
    }

    .hero .eyebrow {
      color: var(--gold)
    }

    h1,
    h2 {
      font-family: Georgia, serif;
      line-height: 1.08;
      letter-spacing: -.035em;
      margin: 12px 0 20px
    }

    h1 {
      font-size: clamp(44px, 7vw, 84px);
      overflow-wrap: anywhere
    }

    h2 {
      font-size: clamp(32px, 4vw, 47px)
    }

    p {
      margin: 0 0 18px;
      overflow-wrap: anywhere
    }

    .lead {
      font-size: 19px;
      color: #e0e9df;
      max-width: 600px;
      white-space: pre-line
    }

    .hero-art {
      aspect-ratio: 1;
      max-height: 380px;
      display: grid;
      place-items: center;
      border: 1px solid #ffffff42;
      border-radius: 50% 50% 12% 12%;
      background: radial-gradient(circle, #e8c28a24, transparent 72%);
      position: relative;
      overflow: hidden
    }

    .hero-art svg {
      width: 70%;
      height: 70%;
      color: var(--gold)
    }

    .hero-art img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      position: absolute;
      inset: 0
    }

    .section {
      padding: clamp(42px, 7vw, 80px) 0
    }

    .section.alt {
      background: #eeeee4
    }

    .about-grid,
    .contact-grid {
      display: grid;
      grid-template-columns: 1fr 1.3fr;
      gap: 48px;
      align-items: start
    }

    .body-copy {
      white-space: pre-line;
      font-size: 18px;
      color: var(--muted)
    }

    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
      gap: 16px;
      margin-top: 24px
    }

    .service {
      background: white;
      padding: 24px;
      border: 1px solid var(--line);
      border-radius: 14px;
      overflow-wrap: anywhere
    }

    .num {
      font-size: 12px;
      font-weight: 800;
      color: #63796b;
      letter-spacing: .1em
    }

    .service h3 {
      font-size: 20px;
      margin: 17px 0 0
    }

    .gallery {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 16px
    }

    .gallery img {
      width: 100%;
      aspect-ratio: 4/3;
      object-fit: cover;
      border-radius: 14px
    }

    .contact-grid {
      grid-template-columns: 1fr 1.15fr
    }

    .contact-info p {
      white-space: pre-line
    }

    .form {
      background: white;
      border: 1px solid var(--line);
      padding: clamp(20px, 4vw, 36px);
      border-radius: 16px;
      box-shadow: 0 12px 35px #173e3610
    }

    .form h3 {
      margin: 0 0 16px;
      font-size: 23px
    }

    .form label {
      font-size: 14px;
      font-weight: 650;
      display: block;
      margin: 14px 0 6px
    }

    .form input:not([type=checkbox]),
    .form textarea {
      width: 100%;
      padding: 12px;
      border: 1px solid #a9b6ad;
      border-radius: 7px;
      background: #fdfdfb;
      font: inherit;
      color: inherit
    }

    .form textarea {
      min-height: 125px;
      resize: vertical
    }

    .form .check {
      display: flex;
      align-items: flex-start;
      gap: 9px;
      font-weight: 400;
      font-size: 13px;
      margin: 16px 0
    }

    .check input {
      margin-top: 5px;
      flex: none
    }

    .small {
      font-size: 13px;
      color: var(--muted)
    }

    .success,
    .error {
      padding: 12px;
      border-radius: 7px;
      margin: 12px 0
    }

    .success {
      background: #e4f2e5;
      color: #174e31
    }

    .error {
      background: #fae8e2;
      color: #8a2e1c
    }

    .previewbar {
      background: #f3dfb7;
      padding: 8px 20px;
      text-align: center;
      font-size: 13px;
      color: #362b18
    }

    button:disabled {
      opacity: .55;
      cursor: not-allowed
    }

    footer {
      background: var(--deep);
      color: white;
      padding: 32px 0
    }

    footer .wrap {
      display: flex;
      justify-content: space-between;
      gap: 20px;
      flex-wrap: wrap
    }

    @media(max-width:700px) {

      .hero-grid,
      .about-grid,
      .contact-grid {
        grid-template-columns: 1fr;
        gap: 22px
      }

      .hero-art {
        max-width: 280px;
        width: 100%;
        margin: auto
      }

      .links {
        gap: 12px
      }

      .links a {
        font-size: 13px
      }

      .wrap {
        width: calc(100% - 32px)
      }
    }

    /* ========================================
   DYNAMIC WEBSITE THEME ENGINE
   ======================================== */

    body {
      --glow: #416f5a;
      --alt: #eeeee4;
      --heading-font: Georgia, serif;
    }

    /* Corporate theme */

    body[data-theme="corporate"] {
      --forest: #173b73;
      --deep: #102449;
      --cream: #f1f5fb;
      --ink: #172d4d;
      --muted: #52647c;
      --gold: #bfdbfe;
      --line: #d4deeb;
      --glow: #376cb3;
      --alt: #e5edf8;
      --heading-font: system-ui, sans-serif;
    }

    /* Technology theme */

    body[data-theme="technology"] {
      --forest: #29294f;
      --deep: #111127;
      --cream: #f3f2fc;
      --ink: #252442;
      --muted: #62617c;
      --gold: #b4adff;
      --line: #dcd9ef;
      --glow: #6254b5;
      --alt: #e9e6f8;
      --heading-font: system-ui, sans-serif;
    }

    /* Minimal theme */

    body[data-theme="minimal"] {
      --forest: #72575d;
      --deep: #483438;
      --cream: #fbf4f0;
      --ink: #483438;
      --muted: #79676a;
      --gold: #f6d5ca;
      --line: #e8d8d1;
      --glow: #a88087;
      --alt: #f2e6df;
      --heading-font: Georgia, serif;
    }

    /* Shared dynamic component styles */

    .hero {
      background:
        radial-gradient(ellipse at 85% 15%,
          var(--glow),
          transparent 55%),
        linear-gradient(120deg,
          var(--deep),
          var(--forest));
    }

    h1,
    h2 {
      font-family: var(--heading-font);
    }

    .section.alt {
      background: var(--alt);
    }

    .num {
      color: var(--muted);
    }

    .hero-art {
      background: radial-gradient(circle,
          #ffffff18,
          transparent 72%);
    }

    .cta,
    .service,
    .form {
      transition:
        transform 0.2s ease,
        box-shadow 0.2s ease;
    }

    .cta:hover:not(:disabled) {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px #00000020;
    }

    .service:hover {
      transform: translateY(-4px);
      box-shadow: 0 12px 28px #0000000d;
    }

    .form {
      box-shadow: 0 12px 35px #0000000a;
    }

    a:focus-visible,
    button:focus-visible,
    input:focus-visible,
    textarea:focus-visible {
      outline-color: var(--forest);
    }

    @media (prefers-reduced-motion: reduce) {
      html {
        scroll-behavior: auto;
      }

      .cta,
      .service,
      .form {
        transition: none;
      }
    }
  
/* studio-design-v2: validated, reusable design tokens and layout variants */
body{--glow:#416f5a;--alt:#eeeee4;--heading-font:Georgia,serif}
body[data-theme="corporate"]{--forest:#173b73;--deep:#102449;--cream:#f1f5fb;--ink:#172d4d;--muted:#52647c;--gold:#bfdbfe;--line:#d4deeb;--glow:#376cb3;--alt:#e5edf8;--heading-font:system-ui,sans-serif}
body[data-theme="technology"]{--forest:#29294f;--deep:#111127;--cream:#f3f2fc;--ink:#252442;--muted:#62617c;--gold:#b4adff;--line:#dcd9ef;--glow:#6254b5;--alt:#e9e6f8;--heading-font:system-ui,sans-serif}
body[data-theme="minimal"]{--forest:#72575d;--deep:#483438;--cream:#fbf4f0;--ink:#483438;--muted:#79676a;--gold:#f6d5ca;--line:#e8d8d1;--glow:#a88087;--alt:#f2e6df;--heading-font:Georgia,serif}
body[data-font="serif"]{--heading-font:Georgia,serif}
body[data-font="sans"]{--heading-font:system-ui,sans-serif}
h1,h2{font-family:var(--heading-font)}
.hero{background:radial-gradient(ellipse at 85% 15%,var(--glow),transparent 55%),linear-gradient(120deg,var(--deep),var(--forest))}
.section.alt{background:var(--alt)}.num{color:var(--muted)}
body[data-layout="centered"] .hero-grid{grid-template-columns:minmax(0,1fr);text-align:center;max-width:900px;gap:30px}
body[data-layout="centered"] .hero .lead{margin-inline:auto}
body[data-layout="centered"] .hero-art{width:min(280px,100%);margin:auto}
body[data-layout="compact"] .hero{padding:clamp(36px,6vw,72px) 0}
body[data-layout="compact"] .hero-grid{grid-template-columns:minmax(0,1fr);max-width:900px}
body[data-layout="compact"] .hero-art{display:none}
body[data-layout="compact"] .hero h1{font-size:clamp(36px,6vw,64px)}
body[data-layout="compact"] .hero .lead{max-width:700px}
</style>
</head>

<body data-theme="{{ $studioTheme }}" data-layout="{{ $studioLayout }}" data-font="{{ $studioFont }}">
  @if($preview)<div class="previewbar">Private preview · Publish to enable visitor messages.</div>@endif
  <nav class="nav">
    <div class="wrap"><a class="brand" href="#top">{{ $name }}</a>
      <div class="links">@if($about)<a href="#about">About</a>@endif @if($items)<a href="#services">{{ $sections['services']['heading']??'Services' }}</a>@endif @if($prices)<a href="#prices">Prices</a>@endif @if($photos)<a href="#gallery">Gallery</a>@endif <a class="cta" href="#inquiry">Get in touch</a></div>
    </div>
  </nav>
  <header class="hero" id="top">
    <div class="wrap hero-grid">
      <div>
        <div class="eyebrow">{{ $sections['hero']['heading']??'Welcome' }}</div>
        <h1>{{ $name }}</h1>@if($city)<p class="lead">{{ $city }}</p>@endif @if($about)<p class="lead">{{ $about }}</p>@endif <a class="cta" href="#{{ $items?'services':'inquiry' }}">{{ $items?'Explore our offerings':'Get in touch' }}</a>
      </div>
      <div class="hero-art" aria-hidden="true">@if($photos)<img src="{{ route('public.photo',[$p['slug'],0]) }}" alt="">@else<svg viewBox="0 0 200 200" fill="none" stroke="currentColor" stroke-width="1.4">
          <circle cx="100" cy="100" r="77" />
          <circle cx="100" cy="100" r="56" />
          <path d="M100 20 Q130 70 180 100 Q130 130 100 180 Q70 130 20 100 Q70 70 100 20Z" />
          <path d="M100 44 Q122 78 156 100 Q122 122 100 156 Q78 122 44 100 Q78 78 100 44Z" />
          <circle cx="100" cy="100" r="12" />
        </svg>@endif</div>
    </div>
  </header>
  <main>
    @if($about)<section class="section" id="about">
      <div class="wrap about-grid">
        <div>
          <div class="eyebrow">About</div>
          <h2>{{ $sections['about']['heading']??'About us' }}</h2>
        </div>
        <p class="body-copy">{{ $about }}</p>
      </div>
    </section>@endif
    @if($items)<section class="section alt" id="services">
      <div class="wrap">
        <div class="eyebrow">Explore</div>
        <h2>{{ $sections['services']['heading']??'What we offer' }}</h2>
        <div class="cards">@foreach($items as $item)<article class="service">
            <div class="num">{{ str_pad((string)$loop->iteration,2,'0',STR_PAD_LEFT) }}</div>
            <h3>{{ $item }}</h3>
          </article>@endforeach</div>
      </div>
    </section>@endif
    @if($prices)<section class="section" id="prices">
      <div class="wrap">
        <h2>{{ $sections['prices']['heading']??'Prices' }}</h2>
        <p class="body-copy">{{ $prices }}</p>
      </div>
    </section>@endif
    @if($photos)<section class="section" id="gallery">
      <div class="wrap">
        <h2>Gallery</h2>
        <div class="gallery">@foreach($photos as $index=>$file)<img src="{{ route('public.photo',[$p['slug'],$index]) }}" alt="Business photograph {{ $index+1 }}" loading="lazy">@endforeach</div>
      </div>
    </section>@endif
    <section class="section" id="inquiry">
      <div class="wrap contact-grid">
        <div class="contact-info">
          <div class="eyebrow">Contact</div>
          <h2>{{ $sections['contact']['heading']??'Get in touch' }}</h2>
          <p class="body-copy">Send a message using the form.</p>@if($city)<p>{{ $city }}</p>@endif @foreach(['phone'=>'Phone','email'=>'Email','address'=>'Address','hours'=>'Opening hours'] as $key=>$label)@if(!empty($contact[$key]))<p><strong>{{ $label }}:</strong> {{ $contact[$key] }}</p>@endif @endforeach
        </div>
        <form class="form" method="post" action="{{ $preview?'#inquiry':route('public.inquiries.store',$p['slug']) }}" @if($preview) onsubmit="return false" @endif>@csrf<h3>Send an inquiry</h3>
          @if(!$preview && session('inquiry_success'))<div class="success" role="status">{{ session('inquiry_success') }}</div>@endif
          @if(!$preview && $errors->any())<div class="error" role="alert">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
          <label for="visitor-name">Full name</label><input id="visitor-name" name="name" autocomplete="name" maxlength="120" required value="{{ $preview?'':old('name') }}">
          <label for="visitor-email">Email address</label><input id="visitor-email" type="email" name="email" autocomplete="email" maxlength="254" required value="{{ $preview?'':old('email') }}">
          <label for="visitor-message">Your message</label><textarea id="visitor-message" name="message" maxlength="2000" required>{{ $preview?'':old('message') }}</textarea>
          <label class="check"><input type="checkbox" name="consent" value="1" required @checked(!$preview && old('consent'))> <span>I agree that my details and message will be stored and made available to the website owner to respond to this inquiry.</span></label><button type="submit" class="cta dark" @disabled($preview)>Send message</button>@if($preview)<p class="small" style="margin-top:12px">Preview only. Publish the site to enable submissions.</p>@endif
        </form>
      </div>
    </section>
  </main>
  <footer>
    <div class="wrap"><strong>{{ $name }}</strong><span>{{ $city }}</span><a href="#top">Back to top ↑</a></div>
  </footer>
</body>

</html>