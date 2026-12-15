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
                    <h1 class="inner__red_heading">Philosophy</h1>
                    @include('layout.course-nav', ['variant' => 'prevnext'])
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="new_course_listing_mainbox">
                        <div class="new_course_listing_para">
                            <p>
                                The Philosophy Major-Minor program at SSLA offers a comprehensive exploration of
                                philosophical thought from ancient to contemporary times. Students engage with Western
                                and Indian philosophy, covering metaphysics, epistemology, ethics, logic, and philosophy
                                of science. Core courses examine foundational thinkers such as Plato, Aristotle,
                                Descartes, Kant, and modern Indian philosophers like Gandhi and Ambedkar. Advanced
                                electives introduce analytic philosophy, phenomenology, existentialism, and pragmatism,
                                fostering critical analysis of ideas in historical and social contexts. Through
                                lectures, discussions, presentations, and essays, students develop rigorous reasoning,
                                ethical reflection, and an understanding of philosophy’s enduring relevance to
                                contemporary intellectual and societal issues.
                            </p>
                        </div>
                        <div class="subject_listing_mainbox">

                            <div class="subject_listing">
                                <div class="subject_listing_heading">Foundations of Western Philosophy</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            The Foundations of Western Philosophy course at Symbiosis School for Liberal
                                            Arts introduces students to the key ideas, thinkers, and schools that shaped
                                            Western philosophical thought. Covering ancient Greek philosophy, classical
                                            rationalists and empiricists, and Immanuel Kant, the course emphasizes
                                            metaphysics and epistemology as central to understanding philosophy.
                                            Students explore the historical development of ideas, critically analyze
                                            philosophical arguments, and relate classical perspectives to contemporary
                                            issues. Through lectures, discussions, group work, and audiovisual aids,
                                            learners develop analytical and interpretive skills, gaining a comprehensive
                                            grounding in Western philosophical traditions and their enduring relevance
                                            across disciplines and modern thought.
                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/philosophy-course-1.svg') }}"
                                            alt="Foundations of Western Philosophy icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <div class="subject_listing">
                                <div class="subject_listing_heading">Foundations of Indian Philosophy</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            Foundations of Indian Philosophy introduces students to the major themes,
                                            texts, and schools that shape the Indian philosophical tradition. The course
                                            surveys Vedic and Upanishadic thought, heterodox systems such as Cārvāka,
                                            Buddhism, and Jainism, and the orthodox schools including Sāṃkhya, Yoga,
                                            Nyāya, Vaiśeṣika, and Vedānta. Emphasis is placed on epistemology,
                                            metaphysics, and ethics, while highlighting the historical development and
                                            lasting influence of these systems on Indian civilization. Through
                                            comparative references to Western philosophy and discussions on contemporary
                                            relevance, students develop critical perspectives on Indian philosophy’s
                                            role in modern intellectual and social contexts.
                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/philosophy-course-2.svg') }}"
                                            alt="Foundations of Indian Philosophy icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <div class="subject_listing">
                                <div class="subject_listing_heading">Modern Western Philosophy</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            Modern Western Philosophy explores the development of philosophical thought
                                            in Europe from the Enlightenment to post-Enlightenment critiques. The course
                                            examines rationalism and empiricism through thinkers such as Descartes,
                                            Bacon, Spinoza, Locke, and Hobbes, highlighting debates on knowledge,
                                            ethics, politics, and science. It then addresses challenges to Enlightenment
                                            ideals through Hume and Rousseau, before moving to transformative
                                            philosophies of Kant, Hegel, and Nietzsche. Emphasis is placed on
                                            understanding philosophy within its social and intellectual revolutions and
                                            tracing the roots of contemporary disciplines. Through critical reading,
                                            discussion, and analysis, students develop a deeper understanding of modern
                                            Western philosophical traditions.
                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/philosophy-course-3.svg') }}"
                                            alt="Modern Western Philosophy icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <div class="subject_listing">
                                <div class="subject_listing_heading">Modern Indian Thinkers</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            The Modern Indian Thinkers course explores the philosophies of key Indian
                                            intellectuals, including Ambedkar, Tilak, Gandhi, Vivekananda, Aurobindo,
                                            and J. Krishnamurthi. Students study the roots and evolution of their
                                            thought, examining social, ethical, political, and spiritual dimensions in
                                            the context of modern India. The course emphasizes connecting philosophical
                                            ideas to contemporary issues, fostering critical thinking and analytical
                                            skills. Through lectures, discussions, group work, essays, and
                                            presentations, learners develop a nuanced understanding of modern Indian
                                            philosophy and its relevance today. Evaluations include written tests, class
                                            participation, and viva, ensuring comprehensive engagement with the
                                            material.
                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/philosophy-course-4.svg') }}"
                                            alt="Modern Indian Thinkers icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <div class="subject_listing">
                                <div class="subject_listing_heading">Schools of Contemporary Philosophy</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            This course explores major schools of contemporary philosophy, including
                                            Analytic Philosophy, Phenomenology, Existentialism, and Pragmatism. Students
                                            engage with key thinkers such as Russell, Frege, Wittgenstein, Husserl,
                                            Heidegger, Sartre, Pierce, William James, and John Dewey. The course
                                            emphasizes critical analysis of philosophical ideas, their origins, and
                                            their application to current philosophical debates. Through lectures,
                                            discussions, group work, and audio-visual aids, students develop the ability
                                            to compare and contrast different schools of thought and appreciate their
                                            distinctive approaches. Assessments include essays, presentations, written
                                            tests, and class participation, fostering both theoretical understanding and
                                            practical engagement with contemporary philosophy.
                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/philosophy-course-5.svg') }}"
                                            alt="Schools of Contemporary Philosophy icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <div class="subject_listing">
                                <div class="subject_listing_heading">Phenomenology and Existentialism</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            Phenomenology and Existentialism introduces students to key philosophical
                                            movements that explore human experience, consciousness, and existence. The
                                            course traces phenomenology from Husserl’s concepts of intentionality,
                                            life-world, and intersubjectivity to Heidegger’s ideas on authenticity,
                                            technology, and nature. It examines Sartre’s existentialism, Merleau-Ponty’s
                                            philosophy of the lived body, and post-phenomenological thinkers like
                                            Derrida and Levinas. Students critically engage with seminal texts,
                                            comparing themes and questions across thinkers. Pedagogy combines lectures,
                                            discussions, group work, and audio-visual aids to develop analytical and
                                            interpretive skills, enabling students to appreciate phenomenology’s
                                            influence on contemporary philosophy and its relevance to understanding
                                            human experience.
                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/philosophy-course-6.svg') }}"
                                            alt="Phenomenology and Existentialism icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>
                            <div class="subject_listing">
                                <div class="subject_listing_heading">Advanced Ethical Theory</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            This course is meant to be an in depth study of the theory of ethics, meant
                                            for students who already have a familiarity with the subject. The course
                                            will track the development of the theory of ethics from the ancient Greeks
                                            up to the philosophical foundations of the modern human rights movement
                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/chart-set-theory-19.svg') }}"
                                            alt="Phenomenology and Existentialism icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>
                            <div class="subject_listing">
                                <div class="subject_listing_heading">Analytic Philosophy</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            This course is meant to introduce students to the foundational texts and
                                            thinkers of analytic philosophy. This school of thought is being presented
                                            as one of the three main branches of contemporary philosophy, along with
                                            phenomenology and pragmatism. Students will read works by Bertrand Russell,
                                            Wittgenstein and Gilbert Ryle among others. They will also be introduced to
                                            contemporary debates regarding analytic philosophy
                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/fintech-20.svg') }}"
                                            alt="Phenomenology and Existentialism icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <div class="subject_listing">
                                <div class="subject_listing_heading">Philosophy of Science</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            There is perhaps no more powerful word in the modern English lexicon than
                                            ‘Science’. This course aims to open the student’s mind to various ways in
                                            which this endeavor has been characterized and theorized on. Students will
                                            explore the theoretical foundations of distinctive methods used by modern
                                            science as well as the conceptual bases on which science is based.
                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/philosophy-course-7.svg') }}"
                                            alt="Philosophy of Science icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <div class="subject_listing">
                                <div class="subject_listing_heading">Pragmatism</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            This course is meant to introduce students to the foundational texts and
                                            thinkers of the pragmatist tradition in philosophy. This school of thought
                                            is being presented as one of the three main branches of contemporary
                                            philosophy, along with analytic philosophy and phenomenology. Students will
                                            read works by William James, John Dewey & Richard Rorty among others. They
                                            will also be introduced to contemporary debates related to pragmatism.
                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/philosophy-course-8.svg') }}"
                                            alt="Pragmatism icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <div class="subject_listing">
                                <div class="subject_listing_heading">Logic, Reasoning and Methodology</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            This is an advanced course in logic, since students would already be
                                            introducted to the subject through the ‘Logic’ core course. Students will
                                            study both formal and informal logic, including modern symbolic logic and
                                            aspects and induction, probability and scientific methodology. Logic being a
                                            vast and diverse field, this course will offer the students a good ground to
                                            then take up detailed study of any aspect of logic that they develop an
                                            interest in.
                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/philosophy-course-9.svg') }}"
                                            alt="Logic, Reasoning and Methodology icon" class="img-fluid">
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