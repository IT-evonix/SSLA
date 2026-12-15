{{--
    Shared course page navigation.
    Variants: 'breadcrumb' (above the page title), 'prevnext' (below the page title), 'bottom' (back to category).

    The array order below mirrors the tab order used in academics/courses.blade.php
    and drives the Previous / Next links.
--}}
@php
    $cn_courses = [
        // ---------- Majors ----------
        'academics.course-anthropology' => ['name' => 'Anthropology', 'url' => '/course-anthropology', 'cat' => 'majors'],
        'academics.course-appliedenviroment' => ['name' => 'Applied Environmental and Sustainability Science', 'url' => '/course-appliedenviroment', 'cat' => 'majors'],
        'academics.course-business-studies' => ['name' => 'Business Studies', 'url' => '/course-business-studies', 'cat' => 'majors'],
        'academics.course-computer-studies' => ['name' => 'Computer Studies', 'url' => '/course-computer-studies', 'cat' => 'majors'],
        'academics.course-economics' => ['name' => 'Economics', 'url' => '/course-economics', 'cat' => 'majors'],
        'academics.course-education' => ['name' => 'Education', 'url' => '/course-education', 'cat' => 'majors'],
        'academics.course-english' => ['name' => 'English', 'url' => '/course-english', 'cat' => 'majors'],
        'academics.course-history' => ['name' => 'History', 'url' => '/course-history', 'cat' => 'majors'],
        'academics.course-international' => ['name' => 'International Relations', 'url' => '/course-international', 'cat' => 'majors'],
        'academics.course-mathematics-statistics' => ['name' => 'Mathematics & Statistics', 'url' => '/course-mathematics-statistics', 'cat' => 'majors'],
        'academics.courese-media-studies' => ['name' => 'Media Studies', 'url' => '/courese-media-studies', 'cat' => 'majors'],
        'academics.course-philoshpy' => ['name' => 'Philosophy', 'url' => '/course-philoshpy', 'cat' => 'majors'],
        'academics.course-political-science-public-policy' => ['name' => 'Political Science & Public Policy', 'url' => '/course-political-science-public-policy', 'cat' => 'majors'],
        'academics.course-psychology' => ['name' => 'Psychology', 'url' => '/course-psychology', 'cat' => 'majors'],
        'academics.course-sociology' => ['name' => 'Sociology', 'url' => '/course-sociology', 'cat' => 'majors'],
        // ---------- Minors ----------
        'academics.course-integrated-biology' => ['name' => 'Integrated Biology', 'url' => '/course-integrated-biology', 'cat' => 'minors'],
        'academics.film-studies' => ['name' => 'Film Studies', 'url' => '/film-studies', 'cat' => 'minors'],
        'academics.courses-law' => ['name' => 'Law', 'url' => '/courses-law', 'cat' => 'minors'],
        'academics.course-peace-conflict-studies' => ['name' => 'Peace & Conflict Studies', 'url' => '/course-peace-conflict-studies', 'cat' => 'minors'],
        'academics.course-performing-arts-theatre' => ['name' => 'Performing Arts: Theatre', 'url' => '/course-performing-arts-theatre', 'cat' => 'minors'],
        'academics.course-performing-arts-music' => ['name' => 'Performing Arts: Music', 'url' => '/course-performing-arts-music', 'cat' => 'minors'],
        'academics.performing-arts-dance' => ['name' => 'Performing Arts: Dance', 'url' => '/performing-arts-dance', 'cat' => 'minors'],
        'academics.course-physics' => ['name' => 'Physics', 'url' => '/course-physics', 'cat' => 'minors'],
        'academics.course-women-gender-studies' => ['name' => 'Women & Gender Studies', 'url' => '/course-women-gender-studies', 'cat' => 'minors'],
        // ---------- Cores ----------
        'academics.semester-one' => ['name' => 'Semester One', 'url' => '/semester-one', 'cat' => 'cores'],
        'academics.semester-two' => ['name' => 'Semester Two', 'url' => '/semester-two', 'cat' => 'cores'],
        'academics.semester-three' => ['name' => 'Semester Three', 'url' => '/semester-three', 'cat' => 'cores'],
        'academics.semester-four' => ['name' => 'Semester Four', 'url' => '/semester-four', 'cat' => 'cores'],
        'academics.semester-five' => ['name' => 'Semester Five', 'url' => '/semester-five', 'cat' => 'cores'],
        'academics.semester-six' => ['name' => 'Semester Six', 'url' => '/semester-six', 'cat' => 'cores'],
        'academics.semester-seven' => ['name' => 'Semester Seven', 'url' => '/semester-seven', 'cat' => 'cores'],
        'academics.semester-eight' => ['name' => 'Semester Eight', 'url' => '/semester-eight', 'cat' => 'cores'],
    ];

    $cn_categories = [
        'majors' => ['label' => 'Majors'],
        'minors' => ['label' => 'Minors'],
        'cores' => ['label' => 'Cores'],
    ];

    $cn_variant = $variant ?? 'breadcrumb';
    $cn_route = request()->route() ? request()->route()->getName() : null;
    $cn_current = ($cn_route !== null && isset($cn_courses[$cn_route])) ? $cn_courses[$cn_route] : null;
    $cn_category = null;
    $cn_prev = null;
    $cn_next = null;

    if ($cn_current !== null) {
        $cn_category = $cn_categories[$cn_current['cat']];
        $cn_keys = array_keys($cn_courses);
        $cn_pos = array_search($cn_route, $cn_keys, true);

        if ($cn_pos !== false) {
            // Previous / Next stay inside the same category only
            $cn_prev = ($cn_pos > 0) ? $cn_courses[$cn_keys[$cn_pos - 1]] : null;
            $cn_next = isset($cn_keys[$cn_pos + 1]) ? $cn_courses[$cn_keys[$cn_pos + 1]] : null;

            if ($cn_prev !== null && $cn_prev['cat'] !== $cn_current['cat']) {
                $cn_prev = null;
            }
            if ($cn_next !== null && $cn_next['cat'] !== $cn_current['cat']) {
                $cn_next = null;
            }
        }
    }

    // Returning to the courses listing restores the previously saved scroll position
    $cn_restore_flag = "sessionStorage.setItem('ssla_courses_restore','1')";
@endphp

@if($cn_current !== null)

    {{-- ================= BREADCRUMB ================= --}}
    @if($cn_variant === 'breadcrumb')
        <nav class="course_breadcrumb" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/programdetails') }}">Academics</a></li>
                <li class="breadcrumb-item"><a href="{{ url('/courses') }}">Courses</a></li>
                <li class="breadcrumb-item">
                    <a href="{{ url('/courses') }}#{{ $cn_current['cat'] }}" onclick="{{ $cn_restore_flag }}">
                        {{ $cn_category['label'] }}
                    </a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">{{ $cn_current['name'] }}</li>
            </ol>
        </nav>
        <script>
            (function () {
                var nav = document.querySelector('.course_breadcrumb');
                if (!nav) return;
                var items = nav.querySelectorAll('.breadcrumb-item');
                if (items.length < 2) return;
                var last = items[items.length - 1];
                var prev = items[items.length - 2];

                function check() {
                    // the course name sits on its own row when its top differs from the item before it
                    var wrapped = last.getBoundingClientRect().top > prev.getBoundingClientRect().top + 1;
                    nav.classList.toggle('cn_wrapped', wrapped);
                }

                check();
                window.addEventListener('load', check);
                window.addEventListener('resize', check);
                if (document.fonts && document.fonts.ready) {
                    document.fonts.ready.then(check); // custom fonts change the text width
                }
            })();
        </script>
    @endif

    {{-- ================= PREVIOUS / NEXT ================= --}}
    @if($cn_variant === 'prevnext')
        <div class="course_prevnext">
            @if($cn_prev)
                <a class="course_prevnext_link course_prevnext_prev" href="{{ url($cn_prev['url']) }}">
                    <span class="cn_label cn_label_full">Previous: {{ $cn_prev['name'] }}</span>
                    <span class="cn_label cn_label_short">Previous {{ $cn_category['label'] }}</span>
                </a>
            @else
                <span class="course_prevnext_link course_prevnext_prev course_prevnext_empty" aria-hidden="true"></span>
            @endif

            @if($cn_next)
                <a class="course_prevnext_link course_prevnext_next" href="{{ url($cn_next['url']) }}">
                    <span class="cn_label cn_label_full">Next: {{ $cn_next['name'] }}</span>
                    <span class="cn_label cn_label_short">Next {{ $cn_category['label'] }}</span>
                </a>
            @endif
        </div>
    @endif

    {{-- ================= BACK TO CATEGORY ================= --}}
    @if($cn_variant === 'bottom')
        {{-- keeps the last line of content clear of the fixed mobile bar --}}
        <style>
            @media (max-width: 767.98px) {
                body {
                    padding-bottom: calc(70px + env(safe-area-inset-bottom, 0px));
                }
            }
        </style>
        <div class="course_back_all">
            <a href="{{ url('/courses') }}#{{ $cn_current['cat'] }}" onclick="{{ $cn_restore_flag }}">
                Back to All {{ $cn_category['label'] }}
            </a>
        </div>
    @endif

@endif
