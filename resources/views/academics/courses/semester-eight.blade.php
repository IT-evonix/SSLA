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
                    <h1 class="inner__red_heading">Semester Eight</h1>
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
                                <div class="subject_listing_heading">Final Year Seminar Paper</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">The Final Year Seminar Paper is a 4-credit course, designed to
                                            provide students with an opportunity to engage in independent and
                                            academically rigorous research. The course aims to cultivate critical
                                            thinking, analytical abilities, and scholarly writing skills by encouraging
                                            students to undertake methodologically sound research on interdisciplinary
                                            themes that draw from multiple areas of study.
                                            Throughout the process, each student is guided and mentored by a faculty
                                            member who provides academic support in selecting the research topic,
                                            developing an appropriate methodology, and refining the overall research and
                                            writing process. The mentorship enables students to gain hands-on experience
                                            in conducting systematic research and adhering to academic standards. It
                                            also serves to develop research competencies that are valuable for higher
                                            studies, professional pursuits, and future scholarly work.</p>


                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/semester-eight-1.svg') }}"
                                            alt="icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>
                            <div class="subject_listing">
                                <div class="subject_listing_heading">Research Project: Proposal Writing</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">Building upon the knowledge, research competencies, and
                                            methodological skills acquired through Research Methodology I & II courses,
                                            the students are expected to undertake the development of a research
                                            proposal in Research Project: Proposal Writing, under the guidance of their
                                            dissertation committee members, along with the faculty instructor for the
                                            course. The intent of the course is to help students consolidate their
                                            understanding of the research process and apply the theoretical and
                                            practical skills gained in earlier stages of their academic programme. The
                                            development of the proposal enables students to engage critically with their
                                            chosen topic while strengthening their abilities in research design,
                                            academic writing, and scholarly inquiry. The proposal serves as an important
                                            preparatory step for the Research Project by providing students with a
                                            structured and well-defined foundation for future research work.</p>


                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/semester-eight-2.svg') }}"
                                            alt="icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>
                            <div class="subject_listing">
                                <div class="subject_listing_heading">Research Project</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">The Research Project is an integral component of the academic
                                            requirements of the Jajor specialization in the liberal arts programme and
                                            is submitted in the form of a dissertation. The course is designed to
                                            provide students with an opportunity to undertake substantial independent
                                            research and apply the analytical, critical, and academic skills developed
                                            throughout the programme. While the dissertation is expected to be primarily
                                            grounded in the student’s Major discipline, interdisciplinary projects are
                                            encouraged. Students are required to identify a suitable area for intensive
                                            study, constitute a dissertation committee with faculty members possessing
                                            relevant expertise, and carry out the project under their guidance and
                                            mentorship. Through this process, students gain experience in conducting
                                            rigorous research and producing a well-structured scholarly work.</p>


                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/semester-eight-3.svg') }}"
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