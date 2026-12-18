<div class="max-lg:collapse bg-base-200 shadow-sm w-full rounded-md">
  <input id="navbar-1-toggle" class="peer hidden" type="checkbox" />
  <label for="navbar-1-toggle" class="fixed inset-0 hidden max-lg:peer-checked:block"></label>
  <div class="collapse-title navbar">
    <div class="navbar-start">
      <label for="navbar-1-toggle" class="btn btn-ghost lg:hidden">
        <svg aria-label="Menu" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h8m-8 6h16" /></svg>
      </label>
      <a href="{{ route('home') }}" class="btn btn-ghost text-xl">{{ config('app.name') }}</a>
    </div>
    <div class="navbar-center hidden lg:flex">
      <ul class="menu menu-horizontal px-1">
        <li><a class="{{ request()->routeIs('home') ? 'menu-active' : '' }}" href="{{ route('home') }}">Home</a></li>
        <li><a class="{{ request()->routeIs('buttons') ? 'menu-active' : '' }}" href="{{ route('buttons') }}">Buttons</a></li>
        @auth
          <li><a class="{{ request()->routeIs('dashboard') ? 'menu-active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a></li>
          <li><a class="{{ request()->routeIs('profile.*') ? 'menu-active' : '' }}" href="{{ route('profile.edit') }}">Profile</a></li>
          @can('viewAny', \App\Models\Post::class)
            <li>
              <details>
                <summary class="{{ request()->routeIs('admin.posts.*') ? 'menu-active' : '' }}">Admin</summary>
                <ul class="p-2 bg-base-100 w-44 z-1">
                  <li><a href="{{ route('admin.posts.index') }}">Posts</a></li>
                  <li><a href="{{ route('admin.posts.create') }}">New post</a></li>
                </ul>
              </details>
            </li>
          @endcan
          <li><form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Log out</button></form></li>
        @else
          <li><a href="{{ route('login') }}">Log in</a></li>
          <li><a href="{{ route('register') }}">Register</a></li>
        @endauth
      </ul>
    </div>
    <div class="navbar-end lg:hidden">
      @auth
        <span class="mr-3">{{ auth()->user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-ghost" type="submit">Log out</button></form>
      @else
        <a class="btn btn-ghost" href="{{ route('login') }}">Log in</a>
      @endauth
    </div>
  </div>
  <div class="collapse-content lg:hidden z-1">
    <ul class="menu">
      <li><a class="{{ request()->routeIs('home') ? 'menu-active' : '' }}" href="{{ route('home') }}">Home</a></li>
      <li><a class="{{ request()->routeIs('buttons') ? 'menu-active' : '' }}" href="{{ route('buttons') }}">Buttons</a></li>
      @guest
        <li><a href="{{ route('login') }}">Log in</a></li>
        <li><a href="{{ route('register') }}">Register</a></li>
      @endguest
      @auth
        <li><a class="{{ request()->routeIs('dashboard') ? 'menu-active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a></li>
        <li><a class="{{ request()->routeIs('profile.*') ? 'menu-active' : '' }}" href="{{ route('profile.edit') }}">Profile</a></li>
        @can('viewAny', \App\Models\Post::class)
          <li>
            <details>
              <summary class="{{ request()->routeIs('admin.posts.*') ? 'menu-active' : '' }}">Admin</summary>
              <ul>
                <li><a href="{{ route('admin.posts.index') }}">Posts</a></li>
                <li><a href="{{ route('admin.posts.create') }}">New post</a></li>
              </ul>
            </details>
          </li>
        @endcan
      @endauth
    </ul>
  </div>
</div>
