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
                    <h1 class="inner__red_heading">Semester One</h1>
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
                                <div class="subject_listing_heading">Writing across Genre: Freeing Creativity</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">Writing across Genre: Freeing Creativity is an experiential
                                            writing course that places the student at the center of creative inquiry.
                                            Designed to immerse learners in writing, reading, and thinking across
                                            genres, the course encourages exploration of self, language, memory, body,
                                            and the world through sustained practice and reflection. Students experiment
                                            with forms, develop their individual voice, and engage deeply with
                                            contemporary poetry, essays, and creative texts. Emphasis is placed on
                                            attention, play, difficulty, and creative feedback within a respectful
                                            classroom space. Through journals, prompts, readings, and portfolio work,
                                            the course nurtures curiosity, confidence, and awareness of one’s creative
                                            process.</p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/semester-one-1.svg') }}"
                                            alt="icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <div class="subject_listing">
                                <div class="subject_listing_heading">History of Ideas</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">History of Ideas introduces students to foundational concepts
                                            that have shaped human thought, society, and institutions across time.
                                            Drawing from philosophy, science, politics, and social theory, the course
                                            traces the evolution of ideas from myth and religion to rationality,
                                            modernity, and postmodernism. Key themes include scientific enquiry,
                                            humanism, nationalism, capitalism and socialism, colonialism and
                                            anti-colonial movements, feminism, environmentalism, and human rights.
                                            Through historical examples, interdisciplinary readings, and critical
                                            discussion, students develop the ability to think analytically about ideas
                                            and their impact on social structures. The course equips learners with a
                                            shared intellectual foundation essential for critical engagement across
                                            disciplines in the liberal arts.</p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/semester-one-2.svg') }}"
                                            alt="icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <div class="subject_listing">
                                <div class="subject_listing_heading">Legal Awareness</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">Legal Awareness is an introductory course designed to familiarize
                                            undergraduate students with fundamental legal concepts and processes
                                            relevant to contemporary Indian society. The course provides an overview of
                                            law as an instrument of social change, covering essential areas such as the
                                            Constitution of India, contracts, criminal law, consumer protection, cyber
                                            law, intellectual property, and rights-based legislation. Emphasis is placed
                                            on understanding everyday legal issues, including documentation, public
                                            rights, and remedies available to citizens. Through lectures, case
                                            discussions, opinion writing, court visits, and documentary screenings, the
                                            course aims to build legal literacy, critical thinking, and practical
                                            awareness among students for informed civic engagement.</p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/semester-one-3.svg') }}"
                                            alt="icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <div class="subject_listing">
                                <div class="subject_listing_heading">Fundamentals of IT</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">Fundamentals of IT introduces students to essential concepts and
                                            practical skills in computing, tailored to support their academic and
                                            professional development in law and other disciplines. The course covers
                                            computer basics, operating systems, file management, internet browsing, and
                                            use of electronic legal resources. Students gain hands-on experience in
                                            creating presentations, word processing, and spreadsheets, while also
                                            learning principles of computer security, digital signatures, and ethical
                                            computing. Through interactive lectures, projects, and class activities,
                                            students develop confidence in using technology for research, documentation,
                                            and communication, ensuring they are equipped to navigate the digital
                                            landscape effectively and responsibly.</p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/semester-one-4.svg') }}"
                                            alt="icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <div class="subject_listing">
                                <div class="subject_listing_heading">Essentials of Information Technology</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">Essentials of Information Technology (T3827) is a foundational
                                            course designed to equip students with practical and conceptual knowledge of
                                            modern computing. The course introduces computer systems, operating systems,
                                            file management, web browsing, and essential productivity tools such as Word
                                            and Excel. It also builds awareness of computer security, cyber ethics, and
                                            emerging areas like Artificial Intelligence, Cloud Computing, and the
                                            Internet of Things. Emphasis is placed on developing basic coding skills
                                            through algorithms and flowcharts. Through lectures, demonstrations, and
                                            practical activities, the course enhances students’ confidence, technical
                                            competence, and readiness for academic and professional environments in an
                                            ever-evolving digital world.</p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/semester-one-5.svg') }}"
                                            alt="icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <div class="subject_listing">
                                <div class="subject_listing_heading">Environmental Studies: Our Common Earth</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">Environmental Studies: Our Common Earth introduces students to
                                            the ecological, social, and developmental dimensions of environmental
                                            issues. The course examines natural resources, ecosystems, biodiversity,
                                            energy, pollution, climate change, and disaster management, while
                                            emphasizing sustainable development and environmental governance. Drawing
                                            from multiple disciplines, it explores the relationship between environment
                                            and society, including issues of livelihoods, urbanization, gender, caste,
                                            and poverty. Through classroom learning, case studies, field visits, and
                                            practical analysis, students develop environmental awareness, civic
                                            responsibility, and an understanding of individual and collective roles in
                                            environmental conservation. The course encourages informed engagement with
                                            sustainability challenges at local, national, and global levels.</p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/semester-one-6.svg') }}"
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