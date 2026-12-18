@extends('site.layout')

@section('title', 'Members | Masterguide Davao Mission')
@section('description', 'Meet the members of the Masterguide Club of the Davao Mission.')

@section('content')
<!-- ============ MEMBERS ============ -->
<main class="view">
  <section class="page-head">
    <div class="wrap">
      <p class="eyebrow mono">Roster · <span id="countLabel">{{ $counts['All'] }} {{ $counts['All'] === 1 ? 'member' : 'members' }}</span></p>
      <h1>Our Members</h1>
      <p class="sub">Select a member to see their full details.</p>
      <label class="search" for="q">
        <span class="sr">Search members</span>
        <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="9" cy="9" r="6"/><path d="M14 14l4 4"/></svg>
        <input id="q" type="search" placeholder="Search by name, role or church" autocomplete="off">
      </label>
    </div>
  </section>
  <section class="roster">
    <div class="wrap">
      <div class="roster-tools">
        <div class="tabs" id="statusTabs" role="group" aria-label="Filter members by status">
          <button class="tab" type="button" data-status="All" aria-pressed="true">All <span class="n" id="nAll">{{ $counts['All'] }}</span></button>
          <button class="tab" type="button" data-status="Active" aria-pressed="false">Active <span class="n" id="nActive">{{ $counts['Active'] }}</span></button>
          <button class="tab" type="button" data-status="Inactive" aria-pressed="false">Inactive <span class="n" id="nInactive">{{ $counts['Inactive'] }}</span></button>
        </div>
      </div>
      <ul class="grid" id="grid"></ul>
      <noscript>
        <ul class="nojs">
          @foreach ($members as $member)
            <li><strong>{{ $member['name'] }}</strong> · {{ $member['role'] }} · {{ $member['church'] }} · {{ $member['status'] }}</li>
          @endforeach
        </ul>
      </noscript>
      <p class="empty" id="empty" hidden>No members match your search or filter.</p>
    </div>
  </section>
  @include('site.partials.footer')
</main>

<!-- ============ MEMBER DETAIL ============ -->
<dialog id="dlg" aria-labelledby="dlgName">
  <button class="dlg-close" id="dlgClose" type="button" aria-label="Close details">
    <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M5 5l10 10M15 5L5 15"/></svg>
  </button>
  <div class="dlg-body">
    <div class="dlg-head">
      <span class="avatar" id="dlgAvatar"></span>
      <div><p class="role" id="dlgRole"></p><h2 id="dlgName"></h2><p class="status" id="dlgStatus"></p></div>
    </div>
    <dl class="dlg-meta">
      <div><dt>Church</dt><dd id="dlgChurch"></dd></div>
      <div><dt>Date invested</dt><dd id="dlgInvested"></dd></div>
      <div><dt>Date of birth</dt><dd id="dlgDob"></dd></div>
      <div><dt>Age</dt><dd id="dlgAge"></dd></div>
      <div class="wide"><dt>Address</dt><dd id="dlgAddr"></dd></div>
    </dl>
  </div>
</dialog>
@endsection

@section('scripts')
<script>window.MEMBERS = @json($members);</script>
@include('site.partials.script', ['src' => 'site/js/members-page.js'])
@endsection
