<nav class="bg-white shadow">
  <div class="max-w-5xl mx-auto px-6 py-3 flex gap-4 items-center">
    <a href="{{ route('calculator.index') }}" class="font-bold">🎁 Gift Calc</a>
    @auth
      <a href="{{ route('plans.index') }}">Build Plans</a>
      @if (auth()->user()->isAdmin())
        <a href="{{ route('admin.upgrades.index') }}">Admin</a>
      @endif
      <form method="POST" action="{{ route('logout') }}" class="ml-auto">
        @csrf
        <button>Logout ({{ auth()->user()->name }})</button>
      </form>
    @else
      <a href="{{ route('login') }}" class="ml-auto">Login</a>
      <a href="{{ route('register') }}">Register</a>
    @endauth
  </div>
</nav>