@extends('site.layout')

@section('title', 'Masterguide Davao Mission')
@section('description', 'Masterguide Club of the Davao Mission, Seventh-day Adventist Church: trained leaders who mentor, serve and camp with the youth of Davao.')

@section('content')
<!-- ============ HOME ============ -->
<main class="view">
  <section class="hero" aria-labelledby="heroTitle">
    <canvas id="topo" aria-hidden="true"></canvas>
    <div class="wrap">
      <div class="hero-grid">
        <div class="hero-copy">
          <p class="eyebrow mono"><i class="dot"></i>7.0731° N · 125.6128° E · Davao City</p>
          <h1 id="heroTitle">Leaders who <span>walk the trail</span> first.</h1>
          <p class="lede">The Masterguide Club of the Davao Mission, Seventh-day Adventist Church, is a fellowship of trained Pathfinder and Adventurer leaders who serve, mentor and camp alongside the youth of Davao.</p>
          <div class="cta-row">
            <a class="btn btn-gold" href="{{ route('site.members') }}">Meet our members
              <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M4 10h12M11 5l5 5-5 5" />
              </svg>
            </a>
            <a class="btn btn-ghost" href="#programs">Our programs</a>
          </div>
        </div>
        <div class="compass-wrap">
          <svg class="compass" viewBox="0 0 400 400" role="img" aria-label="A compass needle settling to north">
            <circle cx="200" cy="200" r="190" fill="rgba(238,242,248,0.03)" stroke="rgba(238,242,248,0.18)" stroke-width="1.5" />
            <g class="ticks" id="ticks"></g>
            <circle cx="200" cy="200" r="150" fill="none" stroke="rgba(238,242,248,0.16)" stroke-width="1" />
            <circle cx="200" cy="200" r="104" fill="none" stroke="rgba(226,167,27,0.28)" stroke-width="1" stroke-dasharray="3 7" />
            <text class="n" x="200" y="112">N</text>
            <text x="288" y="200">E</text>
            <text x="200" y="288">S</text>
            <text x="112" y="200">W</text>
            <g class="needle">
              <polygon points="200,58 216,200 184,200" fill="#E2A71B" />
              <polygon points="200,342 216,200 184,200" fill="#A5B4CE" opacity="0.55" />
              <circle cx="200" cy="200" r="11" fill="#0B1730" stroke="#E2A71B" stroke-width="3" />
            </g>
          </svg>
        </div>
      </div>
    </div>
  </section>

  <section class="section" id="about" aria-labelledby="aboutH">
    <div class="wrap">
      <div class="about">
        <div class="scroll-in">
          <p class="kicker">About the club</p>
          <h2 class="display" id="aboutH">Trained leaders for the youth of Davao</h2>
          <p class="about-lead">The Masterguide Club of the Davao Mission is the fellowship of trained Pathfinder and Adventurer leaders serving under the Davao Mission of the Seventh-day Adventist Church.</p>
          <p class="body">A Master Guide is a leader who has completed the advanced leadership training of the Pathfinder ministry. Our members apply that training to strengthen church clubs, prepare new staff and give children and teens a safe, well-run place to grow in faith, character and skill.</p>
          <p class="body">We work alongside Mission youth leaders and local church clubs across Davao, supporting their programs with trained people, practical resources and a good example.</p>
          <a class="text-link" href="{{ route('site.about') }}">Read more about us <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M4 10h12M11 5l5 5-5 5" />
            </svg></a>
        </div>
        <aside class="profile scroll-in" aria-labelledby="profileH">
          <h3 id="profileH">Club profile</h3>
          <dl>
            <div>
              <dt>Organization</dt>
              <dd>Masterguide Club, Davao Mission</dd>
            </div>
            <div>
              <dt>Affiliation</dt>
              <dd>Seventh-day Adventist Church</dd>
            </div>
            <div>
              <dt>Ministry</dt>
              <dd>Pathfinder and Adventurer clubs, under Youth Ministries</dd>
            </div>
            <div>
              <dt>Members</dt>
              <dd>Master Guides from churches across the Mission</dd>
            </div>
            <div>
              <dt>Based in</dt>
              <dd>Davao City, Philippines</dd>
            </div>
          </dl>
        </aside>
      </div>
      <div class="pillars-wrap">
        <p class="kicker">What Master Guides do</p>
        <ul class="pillars">
          <li class="scroll-in"><span class="duty-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M6 21V4m0 0h12l-2.5 4L18 12H6" />
              </svg></span>
            <h3>Lead and train</h3>
            <p>We run staff training and leadership courses so every club in the Mission has prepared, dependable leaders.</p>
          </li>
          <li class="scroll-in"><span class="duty-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="9" cy="8" r="3" />
                <path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6" />
                <circle cx="17" cy="9" r="2.3" />
                <path d="M16 14.2c2.8.2 5 2.4 5 5.8" />
              </svg></span>
            <h3>Mentor the youth</h3>
            <p>Pathfinders and Adventurers learn by walking beside someone who has done it before. We make that walk happen.</p>
          </li>
          <li class="scroll-in"><span class="duty-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.5A4 4 0 0 1 19 10c0 5.6-7 10-7 10z" />
              </svg></span>
            <h3>Serve the community</h3>
            <p>Feeding programs, clean-up drives and relief work, organized with churches and neighbors across Davao.</p>
          </li>
          <li class="scroll-in"><span class="duty-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M2.5 20 12 4.5 21.5 20z" />
                <path d="M9.5 20l2.5-5 2.5 5" />
              </svg></span>
            <h3>Teach outdoors</h3>
            <p>Camporees, honors and field skills, from knots and first aid to navigation by map and compass.</p>
          </li>
        </ul>
      </div>
    </div>
  </section>

  <section class="section section-surface vm" id="vision" aria-label="Vision and mission">
    <div class="wrap vm-grid">
      <div class="vm-col scroll-in">
        <p class="kicker">Our vision</p>
        <p class="vm-vision">Every young person in Davao guided by a leader who is trained, faithful and <em>ready to serve.</em></p>
      </div>
      <div class="vm-col scroll-in">
        <p class="kicker">Our mission</p>
        <p class="vm-lead">To train, equip and support Master Guides and club leaders across the Davao Mission, so every club can lead young people to know Jesus, grow in character and serve their communities.</p>
        <ul class="commit">
          <li>Train new and current leaders to a high standard</li>
          <li>Support local church clubs with people and resources</li>
          <li>Serve the community together with churches and families</li>
        </ul>
      </div>
    </div>
  </section>

  <section class="section" id="values" aria-labelledby="valuesH">
    <div class="wrap">
      <div class="sec-head scroll-in">
        <div>
          <p class="kicker">Core values</p>
          <h2 class="display" id="valuesH">What we stand on</h2>
        </div>
        <p>These six values shape how we train leaders, run programs and treat the people we serve.</p>
      </div>
      <ul class="values">
        <li class="value scroll-in"><span class="duty-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M12 3v18M6.5 9h11" />
            </svg></span>
          <h3>Christ-centered faith</h3>
          <p>Everything we do begins with a personal walk with Jesus and respect for God’s Word.</p>
        </li>
        <li class="value scroll-in"><span class="duty-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <circle cx="12" cy="12" r="9" />
              <circle cx="12" cy="12" r="3.5" />
              <path d="M5.6 5.6l3.9 3.9M14.5 14.5l3.9 3.9M18.4 5.6l-3.9 3.9M9.5 14.5l-3.9 3.9" />
            </svg></span>
          <h3>Servant leadership</h3>
          <p>We lead by serving first, and we measure success by how well others grow.</p>
        </li>
        <li class="value scroll-in"><span class="duty-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M12 3l7 3v5c0 4.5-3 8-7 10-4-2-7-5.5-7-10V6z" />
              <path d="M9 12l2.2 2.2L15 10" />
            </svg></span>
          <h3>Integrity</h3>
          <p>We keep our word, handle trust with care and stay honest in the small things.</p>
        </li>
        <li class="value scroll-in"><span class="duty-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M12 3l2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1L3.2 9.5l6.1-.9z" />
            </svg></span>
          <h3>Excellence</h3>
          <p>We prepare well, keep learning and give our best to every program.</p>
        </li>
        <li class="value scroll-in"><span class="duty-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <circle cx="9" cy="12" r="5" />
              <circle cx="15" cy="12" r="5" />
            </svg></span>
          <h3>Unity</h3>
          <p>We work with churches, families and fellow leaders as one team across the Mission.</p>
        </li>
        <li class="value scroll-in"><span class="duty-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M5 19C5 10 10 5 20 4c0 9-4 14-12 14" />
              <path d="M5 19c2-5 5-8 9-10" />
            </svg></span>
          <h3>Care for creation</h3>
          <p>We teach the youth to respect and enjoy God’s creation through outdoor living.</p>
        </li>
      </ul>
    </div>
  </section>

  <section class="section section-tint" id="programs" aria-labelledby="programsH">
    <div class="wrap">
      <div class="sec-head scroll-in">
        <div>
          <p class="kicker">Featured programs</p>
          <h2 class="display" id="programsH">Where we put the training to work</h2>
        </div>
        <p>From the classroom to the campsite, these programs prepare leaders and give young people room to grow.</p>
      </div>
      <ul class="programs">
        <li class="program scroll-in">
          <div class="program-top"><span class="duty-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M6 21V4m0 0h12l-2.5 4L18 12H6" />
              </svg></span><span class="tag">Training</span></div>
          <h3>Master Guide Training</h3>
          <p>The advanced leadership course for Pathfinder and Adventurer staff. It covers club administration, teaching methods, spiritual leadership and outdoor skills, and finishes with recognition at an investiture ceremony.</p>
          <p class="aud"><span class="k">Who it is for</span><span>Club staff and aspiring Master Guides</span></p>
        </li>
        <li class="program scroll-in">
          <div class="program-top"><span class="duty-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="9" cy="8" r="3" />
                <path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6" />
                <circle cx="17" cy="9" r="2.3" />
                <path d="M16 14.2c2.8.2 5 2.4 5 5.8" />
              </svg></span><span class="tag">Development</span></div>
          <h3>Leadership Workshops</h3>
          <p>Short, practical workshops on planning programs, working with children and teens, and keeping a club safe and well organized.</p>
          <p class="aud"><span class="k">Who it is for</span><span>Club directors, counselors and instructors</span></p>
        </li>
        <li class="program scroll-in">
          <div class="program-top"><span class="duty-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M2.5 20 12 4.5 21.5 20z" />
                <path d="M9.5 20l2.5-5 2.5 5" />
              </svg></span><span class="tag">Outdoors</span></div>
          <h3>Camporees and Outdoor Training</h3>
          <p>Overnight campouts and Mission camporees where leaders and youth practice map and compass navigation, first aid, camp craft and honors.</p>
          <p class="aud"><span class="k">Who it is for</span><span>Pathfinder clubs and their leaders</span></p>
        </li>
        <li class="program scroll-in">
          <div class="program-top"><span class="duty-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.5A4 4 0 0 1 19 10c0 5.6-7 10-7 10z" />
              </svg></span><span class="tag">Service</span></div>
          <h3>Community Service Drives</h3>
          <p>Clean-up drives, feeding programs and relief packing organized with local churches, so the youth learn to serve by doing.</p>
          <p class="aud"><span class="k">Who it is for</span><span>Clubs, churches and neighbors</span></p>
        </li>
      </ul>
      <a class="text-link" href="{{ route('site.programs') }}">See all programs and ministries <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M4 10h12M11 5l5 5-5 5" />
        </svg></a>
    </div>
  </section>

  <section class="band" aria-label="Club motto">
    <div class="wrap band-inner">
      <h2><span>Lead.</span><span>Serve.</span><span>Pass it on.</span></h2>
      <div>
        <p>Every Master Guide started as someone else's Pathfinder. Meet the people who now carry the trail forward.</p>
        <a class="btn btn-gold" href="{{ route('site.members') }}">See the roster
          <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M4 10h12M11 5l5 5-5 5" />
          </svg>
        </a>
      </div>
    </div>
  </section>

  @include('site.partials.footer')
</main>
@endsection

@section('scripts')
@include('site.partials.script', ['src' => 'site/js/home.js'])
@endsection