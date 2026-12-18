@extends('site.layout')

@section('title', 'About Us | Masterguide Davao Mission')
@section('description', 'The history, vision, mission, objectives, pledge and law of the Masterguide Club of the Davao Mission, and the church organization it serves under.')

@section('content')
<!-- ============ ABOUT US ============ -->
<main class="view about-page">
  <section class="page-head">
    <div class="wrap">
      <p class="eyebrow mono">Masterguide Club · Davao Mission</p>
      <h1>About Us</h1>
      <p class="sub">Where Master Guide ministry comes from, what we stand for, and the church family we serve under.</p>
    </div>
  </section>

  <div class="subnav" role="navigation" aria-label="On this page">
    <div class="wrap">
      <ul>
        <li><a href="#history">Our History</a></li>
        <li><a href="#who">Who We Are</a></li>
        <li><a href="#vision">Vision and Mission</a></li>
        <li><a href="#objectives">Objectives</a></li>
        <li><a href="#pledge">Pledge and Law</a></li>
        <li><a href="#affiliation">Affiliation</a></li>
      </ul>
    </div>
  </div>

  <section class="section" id="history" aria-labelledby="historyH">
    <div class="wrap history">
      <div class="history-intro scroll-in">
        <p class="kicker">Our history</p>
        <h2 class="display" id="historyH">From a youth society to a worldwide ministry</h2>
        <p class="body">Master Guide ministry grows out of the Pathfinder movement of the Seventh-day Adventist Church. This is how that movement began and where it stands in the Davao Mission today.</p>
      </div>
      <ol class="timeline">
        <li class="scroll-in"><span class="yr">1907</span><h3>A youth department is organized</h3><p>The Seventh-day Adventist Church establishes its Youth Missionary Volunteer department, the first step toward the Pathfinder Club.</p></li>
        <li class="scroll-in"><span class="yr">1929</span><h3>The Pathfinder name appears</h3><p>The name “Pathfinder” is first used for a camp run in Southern California.</p></li>
        <li class="scroll-in"><span class="yr">1950</span><h3>Pathfinders become official</h3><p>The General Conference formalizes the program as part of Adventist youth ministry and adopts a uniform, a flag and a song.</p></li>
        <li class="scroll-in"><span class="yr">1953</span><h3>The first camporee</h3><p>Pathfinders from many clubs gather for the first camporee, held 9–11 October in Ashburnham, Massachusetts.</p></li>
        <li class="scroll-in"><span class="yr">2018</span><h3>A worldwide family</h3><p>By January 2018 the Pathfinder family numbers more than 1.5 million members in about 40,000 clubs across more than 150 countries.</p></li>
        <li class="scroll-in now"><span class="yr">Today</span><h3>The Davao Mission</h3><p>Master Guides from churches across the Davao Mission train leaders, support local clubs and serve their communities together.</p></li>
      </ol>
    </div>
  </section>

  <section class="section section-surface" id="who" aria-labelledby="whoH">
    <div class="wrap who">
      <div class="scroll-in">
        <p class="kicker">Who we are</p>
        <h2 class="display" id="whoH">A fellowship of trained leaders</h2>
      </div>
      <div class="scroll-in">
        <p class="about-lead">We are Seventh-day Adventist church members who have completed Master Guide training and now serve the children and teens of the Davao Mission.</p>
        <p class="body">A Master Guide is a leader who has completed the advanced leadership training of the Pathfinder ministry. We bring that training back to our home churches, where we lead clubs, prepare new staff and set an example for the young people we serve.</p>
        <ul class="traits">
          <li class="scroll-in"><span class="duty-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 9l10-5 10 5-10 5z"/><path d="M6 11.5V16c0 1.5 3 3 6 3s6-1.5 6-3v-4.5"/></svg></span><div><h3>Trained</h3><p>Each of us has completed Master Guide training in leadership, teaching and outdoor skills.</p></div></li>
          <li class="scroll-in"><span class="duty-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v4M10 5h4M5 21V12l7-5 7 5v9z"/><path d="M10 21v-5h4v5"/></svg></span><div><h3>Church-based</h3><p>We belong to local Adventist churches across the Davao Mission and serve through them.</p></div></li>
          <li class="scroll-in"><span class="duty-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6"/><circle cx="17" cy="9" r="2.3"/><path d="M16 14.2c2.8.2 5 2.4 5 5.8"/></svg></span><div><h3>Youth-focused</h3><p>Our work exists for the children and teens in Pathfinder and Adventurer clubs.</p></div></li>
        </ul>
        <a class="text-link" href="{{ route('site.members') }}">Meet our members <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 10h12M11 5l5 5-5 5"/></svg></a>
      </div>
    </div>
  </section>

  <section class="section vm vm-dark" id="vision" aria-label="Our vision and mission">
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

  <section class="section" id="objectives" aria-labelledby="objectivesH">
    <div class="wrap">
      <div class="sec-head scroll-in">
        <div><p class="kicker">Our objectives</p><h2 class="display" id="objectivesH">What we work toward</h2></div>
        <p>Six objectives guide our training, our programs and the way we support clubs across the Mission.</p>
      </div>
      <ul class="objectives">
        <li class="scroll-in"><h3>Develop leaders</h3><p>Grow Christ-like leaders who disciple children, youth and young adults.</p></li>
        <li class="scroll-in"><h3>Train for the work</h3><p>Give new and current staff solid training in leadership, teaching and outdoor skills.</p></li>
        <li class="scroll-in"><h3>Strengthen clubs</h3><p>Support Pathfinder and Adventurer clubs in local churches with people and resources.</p></li>
        <li class="scroll-in"><h3>Build fellowship</h3><p>Bring Master Guides from different churches together as one team across the Mission.</p></li>
        <li class="scroll-in"><h3>Serve the community</h3><p>Carry out service projects in Davao together with churches and families.</p></li>
        <li class="scroll-in"><h3>Raise the next generation</h3><p>Mentor young people so they are ready to lead clubs of their own.</p></li>
      </ul>
    </div>
  </section>

  <section class="section section-surface" id="pledge" aria-labelledby="pledgeH">
    <div class="wrap">
      <div class="sec-head scroll-in">
        <div><p class="kicker">Masterguide pledge and law</p><h2 class="display" id="pledgeH">The promise we make</h2></div>
        <p>Every Master Guide makes a pledge to serve and lives by an eight-point law.</p>
      </div>
      <div class="pledge">
        <figure class="pledge-card scroll-in">
          <figcaption class="lbl">Master Guide Pledge</figcaption>
          <blockquote>Loving the Lord Jesus, I promise to take an active part in Adventurers, Pathfinders and Youth Ministries, doing what I can to finish the work of the gospel in all the world.</blockquote>
        </figure>
        <dl class="aim scroll-in">
          <div><dt>Aim</dt><dd>The Advent message to all the world in my generation.</dd></div>
          <div><dt>Motto</dt><dd>The love of Christ compels me.</dd></div>
        </dl>
      </div>
      <h3 class="law-title scroll-in">The Master Guide Law</h3>
      <ul class="law">
        <li class="scroll-in"><h3>Keep the morning watch</h3><p>Start each day with prayer and Bible study.</p></li>
        <li class="scroll-in"><h3>Do my honest part</h3><p>Help others and carry my share of the work, wherever I am.</p></li>
        <li class="scroll-in"><h3>Care for my body</h3><p>Live temperately and stay physically fit.</p></li>
        <li class="scroll-in"><h3>Keep a level eye</h3><p>Be honest in word and thought. No lying, cheating or deceiving.</p></li>
        <li class="scroll-in"><h3>Be courteous and obedient</h3><p>Treat everyone with kindness, respect and a willing spirit.</p></li>
        <li class="scroll-in"><h3>Walk softly in the sanctuary</h3><p>Be quiet and reverent during worship.</p></li>
        <li class="scroll-in"><h3>Keep a song in my heart</h3><p>Stay cheerful, and let my life brighten the lives of others.</p></li>
        <li class="scroll-in"><h3>Go on God’s errands</h3><p>Share my faith and go about doing good, as Jesus did.</p></li>
      </ul>
    </div>
  </section>

  <section class="section" id="affiliation" aria-labelledby="affiliationH">
    <div class="wrap">
      <div class="sec-head scroll-in">
        <div><p class="kicker">Organizational affiliation</p><h2 class="display" id="affiliationH">Where we belong</h2></div>
        <p>The Masterguide Club is part of the Seventh-day Adventist Church and serves within its structure, from the world church down to the Davao Mission.</p>
      </div>
      <ol class="chain">
        <li class="tier scroll-in">
          <span class="node"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18"/></svg></span>
          <div class="tier-body">
            <p class="lvl">World church</p>
            <h3>General Conference</h3>
            <p>The world headquarters of the Seventh-day Adventist Church. Its Youth Ministries department oversees Adventurer, Pathfinder and Master Guide ministry worldwide.</p>
          </div>
        </li>
        <li class="tier scroll-in">
          <span class="node"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s-6-5.5-6-11a6 6 0 0 1 12 0c0 5.5-6 11-6 11z"/><circle cx="12" cy="10" r="2.2"/></svg></span>
          <div class="tier-body">
            <p class="lvl">Division</p>
            <h3>Southern Asia-Pacific Division</h3>
            <p>The regional office of the world church that serves the Philippines and neighboring countries in Southeast Asia.</p>
          </div>
        </li>
        <li class="tier scroll-in">
          <span class="node"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l9 5-9 5-9-5z"/><path d="M3 13l9 5 9-5"/></svg></span>
          <div class="tier-body">
            <p class="lvl">Union</p>
            <h3>Southeastern Philippine Union Mission</h3>
            <p>The union that oversees the local missions of southeastern Mindanao, including the Davao Mission.</p>
          </div>
        </li>
        <li class="tier scroll-in you">
          <span class="node"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 21V4m0 0h12l-2.5 4L18 12H6"/></svg></span>
          <div class="tier-body">
            <p class="lvl">Local mission</p>
            <h3>Davao Mission</h3>
            <p>The local mission whose Youth Ministries directs Pathfinder and Adventurer clubs in its territory. The Masterguide Club serves under its leadership.</p>
          </div>
        </li>
        <li class="tier scroll-in you">
          <span class="node"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M15.5 8.5l-2 5-5 2 2-5z"/></svg></span>
          <div class="tier-body">
            <p class="lvl">Our club</p>
            <h3>Masterguide Club</h3>
            <p>The fellowship of Master Guides across the Davao Mission.</p>
          </div>
        </li>
      </ol>
    </div>
  </section>

  @include('site.partials.footer')
</main>
@endsection

@section('scripts')
@include('site.partials.script', ['src' => 'site/js/subnav.js'])
@endsection
