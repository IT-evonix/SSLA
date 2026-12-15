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
                    <h1 class="inner__red_heading"> Integrated Biology</h1>
                    @include('layout.course-nav', ['variant' => 'prevnext'])
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="new_course_listing_mainbox">
                        <div class="new_course_listing_para">
                            <p class="mb-3">
                                <strong>The Integrated Biology Minor</strong> at SSLA offers a dynamic,
                                interdisciplinary approach to the
                                Life Sciences, moving beyond traditional boundaries to sit within a liberal arts
                                framework. The program is designed for students who want to understand the biosphere
                                through integrations across the Humanities and the other Natural, Social & Formal
                                sciences.
                            </p>
                            <p class="mb-3">
                                <strong>Core Curriculum & Pedagogy</strong> The minor comprises six thematically
                                coherent papers (4
                                credits each) that explore biological phenomena across scales of time, space and
                                complexity. The program emphasizes conceptual- and inquiry-based learning, Students are
                                trained not only in core biological concepts but also in effective science communication
                                and critical thinking. The pedagogy of the course is integrative and one will be
                                expected to make connections across disciplines outside of the biosciences.
                            </p>
                            <p class="mb-3">
                                <strong>Who Should Enroll?</strong> While highly beneficial for Psychology and
                                Anthropology majors, the
                                program actively encourages students from disparate fields like Philosophy, Literature,
                                Film and Media Studies and Political Science & Public Policy.
                            </p>
                            <p>
                                <strong>Future Prospects</strong> Graduates are prepared for diverse pathways, ranging
                                from conventional
                                Master’s programs in Genetics or Microbiology to interdisciplinary careers in
                                Neuroscience, Science Media, and Public Health Policy. Ultimately, the program produces
                                well-rounded thinkers capable of applying biological insights to complex global
                                challenges.
                            </p>
                        </div>
                        <div class="subject_listing_mainbox">
                            <div class="subject_listing">
                                <div class="subject_listing_heading">Introduction to Integrated Biology</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            This paper will introduce students to the basic formal and substantial
                                            elements of the minor program and to its pedagogy. This paper will serve to
                                            reorient students with high school backgrounds in Biology away from
                                            materialistic and content driven pedagogy of biology that is the norm in
                                            secondary education. Here the emphasis will be on integrating processes that
                                            occur at various spatial and temporal scales that eventually manifest as
                                            Biological phenomena and properties that emerge consequent to processual
                                            integration. This paper will also introduce cross-disciplinary conversations
                                            within and outside the Natural Sciences. This paper can also serve to cover
                                            for a lack of background in Biology for students who may have not taken up
                                            biosciences at their high school/junior college levels. Finally, this paper
                                            will provide a grounding on basic epistemic practices within biology and
                                            will teach students skills of observations, question construction and
                                            investigation that will help negotiate higher order phenomena that they will
                                            encounter in their subsequent papers.
                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/integrated-biology-1.svg') }}"
                                            alt="Media Theories icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <div class="subject_listing">
                                <div class="subject_listing_heading">Physical, Chemical and Molecular Biology</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            This paper will focus on phenomena that occur at the smallest scales of life
                                            processes. The contents of the course will initially cover fundamental
                                            physical and chemical events and processes that provide for the foundations
                                            of life. Chemical events organize themselves into molecular events and
                                            processes that facilitate thermodynamic (mass-energy related) transition.
                                            These then generate larger molecular events in spatio-temporal scales called
                                            Macromolecules. Macromolecular events and processes such as macromolecular
                                            structure-function relationships, metabolites and metabolism; genes and
                                            regulated gene expression are fundamental and characteristic of all life
                                            processes and are known to influence larger scalar organizations.Students
                                            are also introduced to contemporary biochemical and molecular biology
                                            techniques. Through a concept-driven and inquiry-based pedagogy, the course
                                            develops critical thinking and interdisciplinary understanding, enabling
                                            students to connect molecular mechanisms with broader biological phenomena
                                            and real-world applications in health and life sciences.
                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/integrated-biology-2.svg') }}"
                                            alt="Visual and Audio Communication icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <div class="subject_listing">
                                <div class="subject_listing_heading">Cellular, Organismal and Organizational Biology
                                </div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            The emergent property of self-organization results in the first level of
                                            compartmentalization with respect to life processes. The spatio-temporal
                                            consequence of this process is called the Cell. Hierarchical ordered
                                            processes from this point onwards generate organizational complexities and
                                            emergence at scale until the multicellular templates such as metazoans and
                                            plants are formed. Processes such as homeostasis help maintain the
                                            structural and functional integrities of these templates. In this paper, the
                                            student will study representative cellular, systemic processes that help
                                            maintain this integrity. Maladaptation of these processes leading to what is
                                            commonly understood as the state of ‘disease’ will also be introduced.
                                            Students explore key cellular processes such as division, differentiation,
                                            homeostasis, immunity, and disease, and examine how cellular organization
                                            influences health and pathology. Through concept-driven inquiry,
                                            interdisciplinary perspectives, and experiential learning, the course
                                            fosters critical thinking and a holistic understanding of biological systems
                                            within medical, ecological, and societal contexts.
                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/integrated-biology-3.svg') }}"
                                            alt="Introduction to Journalism icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <div class="subject_listing">
                                <div class="subject_listing_heading">Human, Social and Population Biology
                                </div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            Evolution is a dynamic, non linear, directionless process with
                                            multifactorial causation. This course introduces students to the concepts of
                                            evolution through an organismal and species lens focused on human species.
                                            Mechanisms that cause evolutionary change at the population and species
                                            level will be explored and the implications of different ecological factors
                                            in the formation of diverse social organizations and lifespan indicators.
                                            The course finally attempts to understand the nature of human evolution, and
                                            human ape-paradox in context of the human- ape divergence present human
                                            diversity and Influence of culture and society on human genes and adaptation
                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/integrated-biology-4.svg') }}"
                                            alt="Audio Visual Radio and Television icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <div class="subject_listing">
                                <div class="subject_listing_heading">Ecology, Wildlife and Conservation Biology
                                </div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            It is very important to understand how life organizes itself at a level
                                            higher than the organism. Life has evolved through billions of years of
                                            evolution and it has organized itself into complex ecosystems shaped by
                                            geo-climatic factors. These ecosystems are like an organism where the
                                            different living and non-living components interact with each other through
                                            complex processes. Humans have made use of the diversity of life and
                                            ecosystems to their advantage but in return have led to damage and
                                            mal-function of the very ecosystems that support them. It has become clear
                                            that without these ecosystem functions the future of humans too is bleak and
                                            there is a need to nurse these ecosystems back to health in order to ensure
                                            a stable future for humans and all life on Earth.
                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/integrated-biology-5.svg') }}"
                                            alt="Marketing Communication icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <div class="subject_listing">
                                <div class="subject_listing_heading">Applied Biology, Biotechnology, Bio Policy and
                                    Bioethics </div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            The final paper will focus on the interphase between Biological Sciences and
                                            Society, specifically in the technological, implementation, policy level and
                                            ethical engagements. The contents of the paper will be in 3 parts. Firstly,
                                            students will gain an understanding between the ontological separation of
                                            the Sciences and Technology, their relationships and inter-dependency. A few
                                            selected and representative techniques most commonly employed in Applied
                                            Biology and Biotechnology will be discussed such as Recombinant DNA
                                            technology, Agricultural Biotechnology, Bio-Process technology and
                                            Bio-informatics/Machine Learning. In the second section, there will be
                                            critical engagement with Intellectual Property, Legal and Public Policy
                                            level engagements. The final section of the paper will cover ethical
                                            considerations when applying science and technology to human and social
                                            concerns.
                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/integrated-biology-6.svg') }}"
                                            alt="Practical Creation icon" class="img-fluid">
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