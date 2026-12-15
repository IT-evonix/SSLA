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
                    <h1 class="inner__red_heading">Semester Three</h1>
                    @include('layout.course-nav', ['variant' => 'prevnext'])
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="new_course_listing_mainbox">
                        <!-- <div class="new_course_listing_para">
                            <p>
                                The Computer Studies curriculum offers a strong foundation in computing concepts,
                                programming, systems, and applications by integrating theory with practice. It covers
                                programming paradigms using Java, Python, and JavaScript, along with core areas such as
                                data structures, algorithms, databases, software engineering, computer systems, and
                                networks. Advanced topics include data warehousing, data mining, theory of computation,
                                and cloud computing. Emphasis on logical thinking, algorithmic problem-solving, and
                                system design is reinforced through labs, projects, case studies, and research-oriented
                                applications, preparing students for diverse technology-driven careers.
                            </p>
                        </div>-->
                        <div class="subject_listing_mainbox">
                            <div class="subject_listing">
                                <div class="subject_listing_heading">Introduction to Philosophy</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">Introduction to Philosophy offers students a foundational
                                            engagement with philosophical inquiry through key areas such as logic,
                                            epistemology, ontology, metaphysics, and ethics. The course introduces both
                                            Western and Indian philosophical traditions, encouraging comparative
                                            perspectives on enduring questions concerning knowledge, reality, self,
                                            freedom, and morality. Through the study of logical reasoning, theories of
                                            knowledge, conceptions of being, and ethical frameworks, students develop
                                            critical and reflective thinking skills. Emphasis is placed on applying
                                            philosophical methods and ideas to everyday life and contemporary issues.
                                            Through interactive discussions and multimedia-supported learning, the
                                            course equips students with analytical tools to thoughtfully examine ideas,
                                            arguments, and values across disciplines.</p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/semester-three-1.svg') }}"
                                            alt="icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <div class="subject_listing">
                                <div class="subject_listing_heading">Multicultural Worldviews</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">Multicultural Worldviews is an interdisciplinary course that
                                            explores the origins, meanings, and contemporary expressions of diversity
                                            and multiculturalism in a globalized world. Drawing from psychology,
                                            sociology, history, political theory, and cultural studies, the course
                                            examines how difference is socially constructed and shaped by power,
                                            privilege, and identity. Students engage with themes such as group behavior,
                                            gender, culture, media, workspaces, and ecology, while critically analyzing
                                            global discourses like Orientalism and the future of multiculturalism.
                                            Through interactive discussions, case studies, and applied projects, the
                                            course equips students with conceptual frameworks to understand and respond
                                            thoughtfully to diverse lived experiences at local and global levels.</p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/semester-three-2.svg') }}"
                                            alt="icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <div class="subject_listing">
                                <div class="subject_listing_heading">Humanity and Big History: Our Challenge for
                                    Survival</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">Humanity and Big History: Our Challenge for Survival offers an
                                            interdisciplinary exploration of human existence from the origins of the
                                            universe to possible future scenarios. Integrating insights from natural
                                            sciences, social sciences, and the humanities, the course traces key
                                            milestones such as the Big Bang, the evolution of life and humans, the rise
                                            of agriculture, civilizations, industrialization, and global conflicts. It
                                            also examines imperialism, ecological change, climate crisis, and resource
                                            challenges shaping the contemporary world. Through discussions, fieldwork,
                                            creative projects, and scenario-building, students develop a comparative and
                                            realistic understanding of humanity’s place in the cosmos and the critical
                                            choices that will shape our collective future.</p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/semester-three-3.svg') }}"
                                            alt="icon" class="img-fluid">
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