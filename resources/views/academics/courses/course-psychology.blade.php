@include('header')

<!-- <div class="banner_box">
    <img src="{{ asset('assets/images/about/about-banner-image.webp') }}" alt="Banner image" class="img-fluid">
</div> -->
<div class="main-banner-box">
    <div class="sub-main-banner">
        <!-- <h1 class="inner_heading">Career options</h1> -->
        <div class="animated-bg">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
</div>
</section>
<!-- Responsive Header ends  -->
<main class="courses_list_mainbox">
    <!-- Inner section start -->
    <section class="courses_list_section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    @include('layout.course-nav', ['variant' => 'breadcrumb'])
                    <h1 class="inner__red_heading">Psychology</h1>
                    @include('layout.course-nav', ['variant' => 'prevnext'])
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="new_course_listing_mainbox">
                        <div class="new_course_listing_para">
                            <p>
                                The psychology major at Symbiosis School for Liberal Arts offers an in-depth exploration
                                of human behavior, cognition, and mental processes across ten specialized courses.
                                Students engage with cognitive, biological, organizational, clinical, and counseling
                                psychology, alongside contemporary issues shaping the field. The curriculum combines
                                interactive lectures, laboratory experiments, case studies, and seminar-style
                                discussions to encourage critical thinking, practical application, and research skills.
                                Emphasis is placed on understanding real-world behavior, mental health, and workplace
                                dynamics, while fostering analytical and therapeutic competencies. Assessments include
                                continuous evaluation and end-semester exams, ensuring both theoretical understanding
                                and applied proficiency in psychological practice.
                            </p>
                        </div>
                        <div class="subject_listing_mainbox">

                            <div class="subject_listing">
                                <div class="subject_listing_heading">Introduction to Psychology</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            Introduction to Psychology introduces students to the study of human
                                            behavior and mental processes. Covering memory, learning, perception,
                                            cognition, emotion, motivation, personality, social perception, and
                                            psychopathology, the course provides a foundation in psychological theory
                                            and research. Through lectures, discussions, case studies, and experiential
                                            activities, students develop critical thinking and analytical skills.
                                            Emphasis on ethical considerations and practical applications prepares
                                            learners for further study and potential careers in psychology and related
                                            fields.
                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/psychology-course-1.svg') }}"
                                            alt="Introduction to Psychology icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <div class="subject_listing">
                                <div class="subject_listing_heading">Lifespan Development</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            Lifespan Development introduces students to the scientific study of human
                                            growth and change from conception through childhood and across the lifespan.
                                            The course familiarizes students with major theories, methods, and findings
                                            in developmental psychology, with particular attention to biological,
                                            cognitive, emotional, and social development. It emphasizes the role of
                                            culture and context in shaping developmental processes and encourages
                                            students to connect theoretical concepts with their own life experiences.
                                            Through discussions, classroom activities, assignments, and practical
                                            exercises, students develop a comprehensive and reflective understanding of
                                            human development and gain skills to analyze developmental patterns in
                                            real-life settings.
                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/psychology-course-2.svg') }}"
                                            alt="Lifespan Development icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <div class="subject_listing">
                                <div class="subject_listing_heading">Major Theories in Psychology</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            Major Theories in Psychology provides students with a comprehensive overview
                                            of the foundational theories that explain personality, learning, and
                                            behavior. The course examines the philosophical assumptions underlying major
                                            psychological perspectives, including psychoanalytic, phenomenological,
                                            trait, behavioral, and social-cognitive theories. Students explore key
                                            concepts proposed by thinkers such as Freud, Rogers, Allport, Bandura, and
                                            Mischel, and learn to apply these theories to everyday situations and future
                                            professional contexts in psychology. Through lectures, group activities,
                                            field exposure, and research-based assessments, the course develops critical
                                            thinking, theoretical understanding, and practical insight into human
                                            behavior.
                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/psychology-course-3.svg') }}"
                                            alt="Major Theories in Psychology icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <div class="subject_listing">
                                <div class="subject_listing_heading">Advance Social Psychology</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            The Advance Social Psychology course provides students with a comprehensive
                                            understanding of social psychological theories, principles, and human
                                            behavior. It emphasizes self-concept, social cognition, cultural diversity,
                                            persuasion, prejudice, aggression, conflict, and relationships. Students
                                            learn to critically analyze research and apply social psychology to
                                            real-world situations, including sustainability and social influence. The
                                            curriculum integrates theoretical knowledge with experiential activities,
                                            research papers, guest lectures, and lab work. Through Socratic teaching,
                                            class discussions, and practical exercises, learners develop analytical
                                            skills and an ability to interpret human behavior across diverse contexts.
                                            The course prepares students to apply psychological insights effectively in
                                            everyday life and research settings.
                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/psychology-course-4.svg') }}"
                                            alt="Advance Social Psychology icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <div class="subject_listing">
                                <div class="subject_listing_heading">Cognitive Psychology</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            This course introduces cognitive psychology, exploring how humans perceive,
                                            learn, remember, and think. Students study the historical and theoretical
                                            foundations of cognition, including attention, memory, language,
                                            problem-solving, reasoning, and decision-making. The course connects
                                            cognitive principles to real-world applications and interdisciplinary
                                            fields, highlighting neural and behavioral aspects of mental processes.
                                            Through interactive lectures, lab experiments, demonstrations, and
                                            collaborative projects, students experience cognitive phenomena firsthand.
                                            Evaluation includes experiments, research proposals, group presentations,
                                            and quizzes, fostering critical thinking and analytical skills. By the end,
                                            students develop a comprehensive understanding of cognitive processes and
                                            their relevance to everyday life and psychological research.
                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/psychology-course-5.svg') }}"
                                            alt="Cognitive Psychology icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <div class="subject_listing">
                                <div class="subject_listing_heading">Organizational Psychology</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            Organizational Psychology explores the scientific study of behavior in
                                            workplace settings, focusing on how individuals and groups function within
                                            organizations. The course traces the roots and development of Industrial and
                                            Organizational Psychology while examining work environments, motivation,
                                            leadership, and training practices. It emphasizes job analysis, selection
                                            methods, performance appraisal, and organizational culture, alongside
                                            contemporary issues such as employee engagement and work stress. Through
                                            case studies, role play, and group discussions, students learn to analyze
                                            real organizational problems and apply psychological principles to improve
                                            effectiveness, well-being, and productivity at work, building both
                                            analytical insight and practical skills.
                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/psychology-course-6.svg') }}"
                                            alt="Organizational Psychology icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <div class="subject_listing">
                                <div class="subject_listing_heading">Biological Psychology</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            This course will provide a basic and foundational understanding of
                                            biological bases of human behavioral patterns and emotions as well as an
                                            understanding of how these can be changed or affected. Laboratory component
                                            will be included as per course requirements.
                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/psychology-course-7.svg') }}"
                                            alt="Biological Psychology icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <div class="subject_listing">
                                <div class="subject_listing_heading">Psychopathology</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            This course is to familiarize students with the major psychological problems
                                            and disorders and offer them an understanding of different theoretical and
                                            cultural perspectives of aetiology. Based on this understanding, students
                                            will learn to develop intervention and prevention strategies for
                                            psychological disorders. Laboratory component will be included as per course
                                            requirements.
                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/psychology-course-8.svg') }}"
                                            alt="Psychopathology icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <div class="subject_listing">
                                <div class="subject_listing_heading">Counselling and Psychotherapy</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            The course Counselling and Psychotherapy introduces students to the field of
                                            counseling psychology, covering theories, models, techniques, and ethical
                                            considerations. It explores the counseling process, approaches such as
                                            psychoanalytic, humanistic, and eclectic methods, and applications across
                                            individual, group, family, and career contexts. Students develop skills in
                                            therapeutic interviewing, mental status examination, and practical
                                            role-plays, while examining the effectiveness of psychotherapy across
                                            cultural settings. Pedagogy includes discussions, case studies, exercises,
                                            and observation. The course equips students to analyze client needs, apply
                                            interventions, and develop a personal counseling model, fostering competence
                                            in both theoretical knowledge and practical counseling skills.
                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/psychology-course-9.svg') }}"
                                            alt="Counselling and Psychotherapy icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <div class="subject_listing">
                                <div class="subject_listing_heading">Contemporary Studies in Psychology</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            Contemporary Issues in Psychology focuses on the contemporary research and
                                            practices in the field of psychology. This module introduces students to the
                                            critical examination of psychological topics that are currently relevant in
                                            the field of Psychology within contemporary society. This module builds on
                                            Social, Developmental, Biological and Cognitive Psychology modules at Levels
                                            4 offer insight into emerging trends in psychological research. Combining
                                            up-to-date research with critical analysis, the module provides a platform
                                            for building critical research skills for the current research needs
                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/psychology-course-10.svg') }}"
                                            alt="Contemporary Studies in Psychology icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>
                </div>
            </div>
        </div>
    @include('layout.course-nav', ['variant' => 'bottom'])
    </section>
    <!-- Inner section ends  -->
</main>
@include('footer')