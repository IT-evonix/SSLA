@include('header')

<div class="main-banner-box">
    <div class="sub-main-banner">
        <div class="animated-bg">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
</div>
</section>
<main class="courses_list_mainbox">
    <section class="courses_list_section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    @include('layout.course-nav', ['variant' => 'breadcrumb'])
                    <h1 class="inner__red_heading">Physics</h1>
                    @include('layout.course-nav', ['variant' => 'prevnext'])
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="new_course_listing_mainbox">
                        <div class="new_course_listing_para">
                            <p>
                                The Physics curriculum offers a rigorous and conceptually integrated study of the
                                fundamental laws governing nature, spanning classical mechanics, waves,
                                electromagnetism, quantum mechanics, thermal and statistical physics, and solid-state
                                physics. Students develop strong analytical and mathematical skills while exploring
                                motion, energy, fields, waves, and matter from macroscopic to microscopic scales.
                                Advanced courses examine quantum behavior, thermodynamic systems, and the physics of
                                solids, linking theory to modern technologies such as semiconductors, superconductors,
                                quantum computing, and electronic devices. Emphasizing problem-solving, experimentation,
                                computation, and research-based learning, the programme fosters critical thinking and
                                prepares students to engage with contemporary scientific and technological challenges.
                            </p>
                        </div>
                        <div class="subject_listing_mainbox">
                            <div class="subject_listing">
                                <div class="subject_listing_heading">Introduction to Classical Mechanics</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            Introduction to Classical Mechanics introduces students to the principles of
                                            motion, forces, energy, and fluids. The course covers linear and circular
                                            motion, Newton’s laws, rotational dynamics, work and energy, and the basics
                                            of fluid mechanics. Through interactive lectures, problem-solving, and
                                            hands-on experiments, students develop analytical and critical thinking
                                            skills. The course provides a strong foundation in mechanics, preparing
                                            learners for advanced studies in physics, engineering, and applied sciences,
                                            while fostering practical understanding and scientific reasoning. </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/Physics-1.svg') }}"
                                            alt="Management Essentials icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <div class="subject_listing">
                                <div class="subject_listing_heading">Waves, Light, and Electromagnetism</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            Waves, Light, and Electromagnetism introduces wave motion, light, and
                                            electromagnetic phenomena. Students study optics, wave properties,
                                            diffraction, interference, electrostatics, circuits, magnetic fields, and
                                            electromagnetic waves. The course combines lectures, demonstrations,
                                            experiments, and problem-solving. Hands-on experiments reinforce concepts,
                                            while assessments include reports, problem sets, presentations, and exams.
                                            Recommended texts include Griffiths, Young and Freedman, Feynman, and
                                            Halliday. This course builds a solid understanding of physics principles and
                                            their practical applications in electricity, magnetism, and wave phenomena.
                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/Physics-2.svg') }}"
                                            alt="Business Laws icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <div class="subject_listing">
                                <div class="subject_listing_heading">Mathematical methods in physics</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            Mathematical Methods in Physics equips students with essential mathematical
                                            tools required to understand and solve physical problems. The course covers
                                            algebra, vector analysis, calculus, differential equations, linear algebra,
                                            and probability and statistics. Emphasis is placed on interpreting
                                            mathematical notation, graphical representations, and modeling physical
                                            systems using equations. Students learn to apply derivatives, integrals, and
                                            matrices to describe physical phenomena and analyze data. Through problem
                                            sets, computational exercises, and interactive discussions, the course
                                            strengthens analytical thinking and builds a strong foundation for advanced
                                            studies in physics and engineering. </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/Physics-3.svg') }}"
                                            alt="Financial Management icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <div class="subject_listing">
                                <div class="subject_listing_heading">Introduction to Quantum Mechanics</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            Introduction to Quantum Mechanics familiarizes students with the fundamental
                                            principles governing physical systems at atomic and subatomic scales. The
                                            course explores the concept of measurement, wave–particle duality, and the
                                            mathematical description of quantum states through wave functions. Students
                                            learn to solve the Schrödinger equation for simple systems, analyze
                                            tunnelling and scattering phenomena, and understand operators, eigenvalues,
                                            and angular momentum. Applications to the hydrogen atom and multi-particle
                                            systems are discussed, along with an overview of modern technologies based
                                            on quantum physics. Emphasis is placed on conceptual clarity,
                                            problem-solving, and connecting theory with physical phenomena. </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/Physics-4.svg') }}"
                                            alt="Human Resource Management icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <div class="subject_listing">
                                <div class="subject_listing_heading">Thermal and Statistical Physics</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            Thermal and Statistical Physics introduces students to the macroscopic laws
                                            of thermodynamics and their microscopic foundations through statistical
                                            mechanics. The course explores energy conservation, heat, work, and the
                                            behavior of ideal gases, along with the functioning and efficiency limits of
                                            heat engines. Students learn to analyze systems using microcanonical,
                                            canonical, and grand canonical ensembles, and understand when quantum
                                            effects become significant. Classical and quantum statistical mechanics are
                                            applied to ideal and realistic systems such as gases, photon radiation, and
                                            solids. Emphasis is placed on problem-solving, computational methods, and
                                            research-oriented learning.
                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/Physics-5.svg') }}"
                                            alt="Fundamentals of Marketing icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <div class="subject_listing">
                                <div class="subject_listing_heading">Solid State Physics</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            Solid State Physics introduces students to the fundamental principles
                                            governing the structure and properties of condensed matter. The course
                                            emphasizes how microscopic atomic arrangements and bonding determine
                                            macroscopic material behavior. Students study crystal structures, lattice
                                            dynamics, reciprocal lattices, and Brillouin zones, along with electron
                                            behavior in periodic potentials and band theory. Classical and quantum
                                            models are applied to understand metals, semiconductors, and insulators, as
                                            well as modern semiconductor devices. Through problem-solving, computational
                                            exercises, and research-oriented learning, students develop fluency in the
                                            language and methods of solid state physics, enabling them to analyze
                                            materials and engage with contemporary research literature.
                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/Physics-6.svg') }}"
                                            alt="Production Operations Management icon" class="img-fluid">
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
</main>

@include('footer')