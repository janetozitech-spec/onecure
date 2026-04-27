<div class="dashboard__menu d-none d-md-block">
    <!-- Logo  -->
    <a href="{{ route('home') }}" class="logo">
      <img
        src="{{ getImage(fileManager()->logoIcon()->path.'/logo.png') }}"
        class="img-fluid logo__is"
      />
    </a>
    <!-- Logo End -->
    @include($activeTemplate.'partials.user_menu')
</div>
