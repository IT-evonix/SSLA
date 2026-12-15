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
                    <h1 class="inner__red_heading">Semester Seven</h1>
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
                                <div class="subject_listing_heading">Current Economic and Business Analysis</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">Current Economic and Business Analysis is designed for all
                                            students, regardless of discipline, to help them make sense of the economy
                                            they live in. The course introduces the basic structure of the Indian and
                                            global economy and familiarises students with the economic language that
                                            appears daily in news, policy debates, and public conversations.
                                            Students learn to understand terms such as GDP, inflation, fiscal deficit,
                                            interest rates, exchange rates, and investment climate, and what these
                                            actually mean for jobs, prices, growth, and opportunity. Using real data,
                                            reports, and current events, the course builds the ability to read
                                            newspapers, budgets, and economic commentary with clarity rather than
                                            confusion.
                                            By moving from broad macroeconomic trends to sectors, firms, and public
                                            institutions, the course helps students see how abstract numbers connect to
                                            real lives and real choices. Its goal is not to train specialists, but to
                                            create economically literate citizens who can interpret the world around
                                            them, ask informed questions, and engage thoughtfully with economic issues
                                            in everyday life. </p>


                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/semester-seven-1.svg') }}"
                                            alt="icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <div class="subject_listing">
                                <div class="subject_listing_heading">Summer Internship</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">The Summer Internship is a mandatory component of the curriculum
                                            and forms an important part of the programme’s emphasis on Experiential
                                            Learning. It is designed to provide students with practical exposure to
                                            professional environments and enable them to bridge the gap between academic
                                            knowledge and real-world application. Through direct engagement with
                                            industry, organisations, institutions, or relevant professional settings,
                                            the internship offers students an opportunity to gain insight into potential
                                            career pathways and develop a clearer understanding of the practical
                                            dimensions of their chosen fields of study. The internship experience
                                            encourages students to engage with workplace practices, understand
                                            organisational structures and responsibilities, and gain preliminary
                                            exposure to the expectations and demands of professional environments. By
                                            combining practical experience with skill development, the Summer Internship
                                            prepares students for future academic and career opportunities and
                                            contributes to their development as competent and responsible professionals.
                                        </p>


                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/semester-seven-2.svg') }}"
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