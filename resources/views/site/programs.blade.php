@extends('site.layout')

@section('title', 'Programs and Ministries | Masterguide Davao Mission')
@section('description', 'Leadership development, spiritual development, skills and outdoor activities, and Master Guide training and investiture in the Davao Mission.')

@section('content')
<!-- ============ PROGRAMS AND MINISTRIES ============ -->
<main class="view programs-page">
  <section class="page-head">
    <div class="wrap">
      <p class="eyebrow mono">Masterguide Club · Davao Mission</p>
      <h1>Programs and Ministries</h1>
      <p class="sub">How we train leaders, grow in faith and serve together, from the seminar room to the campsite.</p>
    </div>
  </section>

  <div class="subnav" role="navigation" aria-label="On this page">
    <div class="wrap">
      <ul>
        <li><a href="#leadership">Leadership Development</a></li>
        <li><a href="#spiritual">Spiritual Development</a></li>
        <li><a href="#outdoors">Skills and Outdoors</a></li>
        <li><a href="#masterguide">Master Guide Training</a></li>
      </ul>
    </div>
  </div>

  <section class="section" id="leadership" aria-labelledby="leadershipH">
    <div class="wrap pg">
      <div class="pg-copy scroll-in">
        <p class="kicker">Ministry</p>
        <h2 class="display" id="leadershipH">Leadership Development</h2>
        <p class="about-lead">Strong clubs need strong leaders. We help Master Guides and club officers grow in the skills they need to lead children and teens well.</p>
          <ul class="features">
            <li><h3>Leadership seminars</h3><p>Sessions on planning, communication and leading young people.</p></li>
            <li><h3>Mentoring</h3><p>Experienced Master Guides walk alongside newer leaders, one on one.</p></li>
            <li><h3>Officer training</h3><p>Practical preparation for directors, counselors and other club officers.</p></li>
            <li><h3>Organizational development</h3><p>Help for clubs to set goals, organize their teams and keep good records.</p></li>
          </ul>
      </div>
      <div class="pg-photo scroll-in">
        <figure class="photo">
          <span class="photo-art"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 21V4m0 0h12l-2.5 4L18 12H6"/></svg></span>
          <img src="{{ asset('site/program-images/leadership.jpg') }}" loading="lazy" alt="Master Guides at a leadership seminar" decoding="async">
          <figcaption>Leadership seminar</figcaption>
        </figure>
      </div>
    </div>
  </section>

  <section class="section section-surface" id="spiritual" aria-labelledby="spiritualH">
    <div class="wrap pg flip">
      <div class="pg-copy scroll-in">
        <p class="kicker">Ministry</p>
        <h2 class="display" id="spiritualH">Spiritual Development</h2>
        <p class="about-lead">Everything we do begins with a walk with Jesus. These activities keep our leaders and clubs rooted in God’s Word and in prayer.</p>
          <ul class="features">
            <li><h3>Bible studies</h3><p>Group study of Scripture for leaders and club members.</p></li>
            <li><h3>Prayer meetings</h3><p>Regular times to pray for one another, our clubs and our communities.</p></li>
            <li><h3>Devotionals</h3><p>Short morning and evening worships at meetings and camps.</p></li>
            <li><h3>Spiritual enrichment</h3><p>Retreats and special programs that renew faith and commitment.</p></li>
          </ul>
      </div>
      <div class="pg-photo scroll-in">
        <figure class="photo">
          <span class="photo-art"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 6c-2-1.5-5-2-8-2v14c3 0 6 .5 8 2 2-1.5 5-2 8-2V4c-3 0-6 .5-8 2z"/><path d="M12 6v14"/></svg></span>
          <img src="{{ asset('site/program-images/spiritual.jpg') }}" loading="lazy" alt="Club members in a worship and prayer gathering" decoding="async">
          <figcaption>Worship and prayer</figcaption>
        </figure>
      </div>
    </div>
  </section>

  <section class="section" id="outdoors" aria-labelledby="outdoorsH">
    <div class="wrap pg">
      <div class="pg-copy scroll-in">
        <p class="kicker">Ministry</p>
        <h2 class="display" id="outdoorsH">Skills and Outdoor Activities</h2>
        <p class="about-lead">The outdoors is our classroom. Leaders learn practical skills they can teach, and clubs enjoy God’s creation together.</p>
          <ul class="features">
            <li><h3>Camping</h3><p>Overnight campouts and camporees that build teamwork.</p></li>
            <li><h3>Outdoor skills</h3><p>Knots, navigation, fire building and campcraft.</p></li>
            <li><h3>First aid</h3><p>Emergency response and safety training for leaders and youth.</p></li>
            <li><h3>Nature activities</h3><p>Hikes, nature study and honors that open eyes to creation.</p></li>
            <li><h3>Practical training</h3><p>Hands-on workshops in skills useful for service and daily life.</p></li>
          </ul>
      </div>
      <div class="pg-photo scroll-in">
        <figure class="photo">
          <span class="photo-art"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.5 20 12 4.5 21.5 20z"/><path d="M9.5 20l2.5-5 2.5 5"/></svg></span>
          <img src="{{ asset('site/program-images/outdoors.jpg') }}" loading="lazy" alt="Pathfinders and leaders at an outdoor campsite" decoding="async">
          <figcaption>Camp and outdoor training</figcaption>
        </figure>
      </div>
    </div>
  </section>

  <section class="section mg" id="masterguide" aria-labelledby="masterguideH">
    <div class="wrap">
      <div class="sec-head scroll-in">
        <div><p class="kicker">Ministry</p><h2 class="display" id="masterguideH">Master Guide Training and Investiture</h2></div>
        <p>The Master Guide path takes a leader from the first requirements to investiture, with guidance at every step.</p>
      </div>
      <ol class="path">
        <li class="scroll-in"><h3>Training requirements</h3><p>Complete the courses and practical requirements of the Master Guide curriculum.</p></li>
        <li class="scroll-in"><h3>Portfolio preparation</h3><p>Gather and organize records of completed work so it is ready for review.</p></li>
        <li class="scroll-in"><h3>Evaluations</h3><p>Trained evaluators review the requirements and portfolio and give feedback.</p></li>
        <li class="scroll-in"><h3>Investiture activities</h3><p>A ceremony that recognizes new Master Guides before their church family.</p></li>
      </ol>
      <h3 class="gal-title scroll-in">Photo gallery</h3>
      <div class="gallery">
        <figure class="photo scroll-in">
          <span class="photo-art"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 9l10-5 10 5-10 5z"/><path d="M6 11.5V16c0 1.5 3 3 6 3s6-1.5 6-3v-4.5"/></svg></span>
          <img src="{{ asset('site/program-images/mg-training.jpg') }}" loading="lazy" alt="Master Guide candidates in a training session" decoding="async">
          <figcaption>Training session</figcaption>
        </figure>
        <figure class="photo scroll-in">
          <span class="photo-art"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg></span>
          <img src="{{ asset('site/program-images/mg-portfolio.jpg') }}" loading="lazy" alt="A candidate preparing a Master Guide portfolio" decoding="async">
          <figcaption>Portfolio preparation</figcaption>
        </figure>
        <figure class="photo scroll-in">
          <span class="photo-art"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 4h6v3H9z"/><path d="M7 5.5H5V21h14V5.5h-2"/><path d="M9 14l2 2 4-4"/></svg></span>
          <img src="{{ asset('site/program-images/mg-evaluation.jpg') }}" loading="lazy" alt="Evaluators reviewing a Master Guide candidate" decoding="async">
          <figcaption>Evaluation day</figcaption>
        </figure>
        <figure class="photo scroll-in">
          <span class="photo-art"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1L3.2 9.5l6.1-.9z"/></svg></span>
          <img src="{{ asset('site/program-images/mg-investiture.jpg') }}" loading="lazy" alt="New Master Guides at an investiture ceremony" decoding="async">
          <figcaption>Investiture ceremony</figcaption>
        </figure>
      </div>
    </div>
  </section>

  @include('site.partials.footer')
</main>
@endsection

@section('scripts')
@include('site.partials.script', ['src' => 'site/js/subnav.js'])
@include('site.partials.script', ['src' => 'site/js/photos.js'])
@endsection
