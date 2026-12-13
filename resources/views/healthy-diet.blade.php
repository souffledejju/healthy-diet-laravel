<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale() ?? 'en') }}" class="scroll-smooth">

@include('partials.head')

<body class="font-sans text-ink-900 bg-canvas min-h-screen w-full overflow-x-hidden lg:h-screen lg:overflow-hidden">
  @php
    $defaultProfile = [
      'name'        => auth()->user()->name ?? 'Alex Morgan',
      'role'        => 'Graduate Student',
      'avatarUrl'   => '',
      'tdee'        => 2200,
      'targetKcal'  => 1750,
      'startWeight' => 78.0,
      'goalWeight'  => 71.5,
    ];
    $activeProfile = $userProfile ?? $defaultProfile;
  @endphp

  <!-- Main Responsive App Shell -->
  <div id="appShell" class="w-full min-h-screen lg:h-screen bg-canvas flex flex-col lg:flex-row lg:items-stretch lg:overflow-hidden">
    @include('partials.sidebar')
    @include('partials.workspace')
    @include('partials.summary-panel')
  </div>

  @include('partials.modals')
  @include('partials.script.scripts')
</body>
</html>