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
                    <h1 class="inner__red_heading">Peace & Conflict Studies</h1>
                    @include('layout.course-nav', ['variant' => 'prevnext'])
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="new_course_listing_mainbox">
                        <div class="new_course_listing_para">
                            <p>
                              The Peace and Conflict Studies curriculum offers an interdisciplinary understanding of violence, inequality, migration, gender, and global justice through anthropological, sociological, legal, and political perspectives. Students examine direct and structural violence, social inequalities of class, caste, race, gender, and ethnicity, and the links between migration, conflict, and peacebuilding. The programme integrates theories of conflict resolution, human rights, gender justice, and global citizenship, emphasizing practical approaches to peacemaking and policy formation. Through case studies, simulations, field research, independent study, and critical analysis, students develop analytical, ethical, and research skills essential for addressing contemporary conflicts and promoting sustainable peace at local and global levels.
                            </p>
                        </div>
                        <div class="subject_listing_mainbox">
                            <div class="subject_listing">
                                <div class="subject_listing_heading">Introduction to Violence, Conflict and Peace Studies</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            This course introduces students to interdisciplinary frameworks for understanding violence, conflict, and peace from psychological, social, political, and anthropological perspectives. It examines direct and structural violence through global case studies, including interpersonal, intra-state, and inter-state conflicts, genocide, human rights violations, and resource-based violence. Students engage with theories of intergroup relations, obedience, bystander behavior, and structural inequality, alongside practical approaches to peacemaking and peacebuilding. Emphasizing experiential learning, simulations, and conflict analysis, the course develops strong analytical and research skills, enabling students to critically assess complex conflicts and explore realistic, context-sensitive strategies for conflict resolution and sustainable peace.
                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/peace-conflict-1.svg') }}"
                                            alt="Media Theories icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <div class="subject_listing">
                                <div class="subject_listing_heading">Sociology of Inequality</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                           This course introduces students to the sociological study of inequality and its impact on everyday life across societies. It examines key parameters of social stratification—class, race, ethnicity, gender, and caste—through historical and contemporary perspectives. Drawing on classical and critical theories, including Marxist, feminist, anti-caste, and postcolonial thought, the course analyzes how power, privilege, and exclusion are structured and sustained. Through comparative case studies, visual media, and field research, students develop conceptual and analytical tools to interpret diverse forms of inequality and are encouraged to critically reflect on and propose innovative strategies to challenge entrenched social hierarchies.                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/peace-conflict-2.svg') }}"
                                            alt="Visual and Audio Communication icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <div class="subject_listing">
                                <div class="subject_listing_heading">Politics of Social Justice</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            Politics of Social Justice examines the evolution of justice from classical Western theories to contemporary and Indian perspectives. The course engages with key thinkers from utilitarian, libertarian, communitarian, Marxist, and feminist traditions to understand why justice must be viewed as social and political. It critically explores claims to justice based on race, caste, gender, and marginality, while linking democracy, morality, and the public good to global equality. Through discussions, readings, and visual materials, students develop reflective and critical perspectives on justice in diverse social contexts.
                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/peace-conflict-3.svg') }}"
                                            alt="Introduction to Journalism icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <div class="subject_listing">
                                <div class="subject_listing_heading">Shifting Homelands: Ideology, Migration and Conflict
                                </div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            Shifting Homelands: Ideology, Migration and Conflict (Course Code: T6353) explores human mobility and its linkages to conflict, violence, and social transformation. The course examines migration across history—from early human movements and colonial diasporas to contemporary internal, international, and transnational migrations. Students analyze theoretical perspectives, push-pull factors, and the intersections of migration with economy, culture, gender, and identity. Emphasis is placed on understanding migration-related conflicts, structural violence, and policy frameworks for peacebuilding. Through interdisciplinary study and critical engagement, the course equips students with analytical skills to interpret migration as a natural and complex component of human societies.
                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/peace-conflict-4.svg') }}"
                                            alt="Audio Visual Radio and Television icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <div class="subject_listing">
                                <div class="subject_listing_heading">Gender and Law 
                                </div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            Gender and Law examines the gendered dimensions of Indian law, highlighting historical biases and contemporary legal challenges. The course covers key areas such as marriage, family, reproductive rights, sexual harassment, LGBTQ+ rights, prostitution, and pornography, while also referencing international law where relevant. Students learn to critically analyze laws, understand their gender implications, and explore frameworks for achieving gender equality. Through lectures, discussions, group work, and case analysis, the course equips students to interpret legal texts, evaluate court decisions, and engage with the law as a tool for social justice and equality.
                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/peace-conflict-5.svg') }}"
                                            alt="Marketing Communication icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <div class="subject_listing">
                                <div class="subject_listing_heading">Global Justice</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                        This course examines major theories and debates in global justice, tracing their emergence from political philosophy to contemporary global concerns. Students engage with thinkers such as Rawls and explore shifts from international to global justice in the context of globalization and global citizenship. The course addresses applied issues including poverty and inequality, gender justice, war and terrorism, environmental justice, human rights, and international institutions such as the UN and ICC. Through structured discussions, critical readings, and independent research projects, students develop analytical skills to evaluate global justice perspectives and apply them to real-world transnational challenges.                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/peace-conflict-6.svg') }}"
                                            alt="Practical Creation icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>
                             <div class="subject_listing">
                                <div class="subject_listing_heading">Independent Study</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            The Independent Study course offers students an opportunity to pursue an in-depth, self-directed exploration of a specific area of interest within anthropology under close faculty mentorship. Students design and implement a semester-long project involving focused reading, research, fieldwork, or creative production, with clearly defined goals and outcomes. Emphasizing initiative, critical inquiry, and reflective learning, the course develops advanced analytical skills such as evaluation, comparison, synthesis, and interpretation. Regular meetings with a faculty advisor provide guidance and feedback, while assessment is based on interim and final outputs, enabling students to demonstrate intellectual independence and sustained scholarly engagement.
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/peace-conflict-7.svg') }}"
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