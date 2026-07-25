<li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>{{ __('ui.statistics') }}</a></li>
<li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}"><i class="bi bi-people me-2"></i>{{ __('ui.users_management') }}</a></li>
<li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.courses.*') ? 'active' : '' }}" href="{{ route('admin.courses.index') }}"><i class="bi bi-collection-play me-2"></i>{{ __('ui.courses_management') }}</a></li>
<li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}"><i class="bi bi-grid me-2"></i>{{ __('ui.categories_management') }}</a></li>
<li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.instructors.*') ? 'active' : '' }}" href="{{ route('admin.instructors.index') }}"><i class="bi bi-person-video3 me-2"></i>{{ __('ui.instructors_management') }}</a></li>
<li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.certificates.*') ? 'active' : '' }}" href="{{ route('admin.certificates.index') }}"><i class="bi bi-award me-2"></i>{{ __('ui.certificates_management') }}</a></li>
<li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}" href="{{ route('admin.reviews.index') }}"><i class="bi bi-star me-2"></i>{{ __('ui.reviews_management') }}</a></li>
<li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.faqs.*') || request()->routeIs('admin.testimonials.*') || request()->routeIs('admin.posts.*') ? 'active' : '' }}" data-bs-toggle="collapse" href="#contentMenu" role="button">
    <i class="bi bi-file-text me-2"></i>{{ __('ui.content_management') }} <i class="bi bi-chevron-down small"></i>
</a>
    <div class="collapse {{ request()->routeIs('admin.faqs.*') || request()->routeIs('admin.testimonials.*') || request()->routeIs('admin.posts.*') ? 'show' : '' }}" id="contentMenu">
        <ul class="nav flex-column ms-3">
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.faqs.*') ? 'active' : '' }}" href="{{ route('admin.faqs.index') }}"><i class="bi bi-question-circle me-2"></i>{{ __('ui.faqs') }}</a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}" href="{{ route('admin.testimonials.index') }}"><i class="bi bi-chat-quote me-2"></i>{{ __('ui.testimonials') }}</a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.posts.*') ? 'active' : '' }}" href="{{ route('admin.posts.index') }}"><i class="bi bi-journal-text me-2"></i>{{ __('ui.posts') }}</a></li>
        </ul>
    </div>
</li>
<li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}" href="{{ route('admin.messages.index') }}"><i class="bi bi-envelope me-2"></i>{{ __('ui.contact_messages') }}</a></li>
<li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.settings') ? 'active' : '' }}" href="{{ route('admin.settings') }}"><i class="bi bi-gear me-2"></i>{{ __('ui.site_settings') }}</a></li>
