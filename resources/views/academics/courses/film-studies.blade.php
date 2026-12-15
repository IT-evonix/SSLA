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
                    <h1 class="inner__red_heading">Film Studies</h1>
                    @include('layout.course-nav', ['variant' => 'prevnext'])
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="new_course_listing_mainbox">
                        <div class="new_course_listing_para">
                            <p>
                                The Film Studies curriculum offers a comprehensive exploration of cinema as an art form, cultural practice, and technological medium. Beginning with pre-cinematic traditions and silent cinema, the programme traces the historical evolution of film across global contexts. Students engage with key movements, theories of realism, narrative structures, and the cinematic apparatus, examining how image, sound, technology, and ideology shape meaning. Through the study of fiction, documentary, and non-fiction cinema, learners analyze representation, politics, and aesthetics. Advanced courses emphasize global auteurs and contemporary cinema, enabling students to synthesize cinema as a civilizational, artistic, and critical practice.
                            </p>
                        </div>
                        <div class="subject_listing_mainbox">
                            <div class="subject_listing">
                                <div class="subject_listing_heading">Silent Cinema</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            The Silent Cinema course at Symbiosis School for Liberal Arts introduces students to the origins and evolution of cinema within global artistic, social, and political contexts. Focusing on pre-cinema visual traditions, Indian and international silent films, and key theoretical frameworks, students explore how cinema intersects with fine arts, technology, and cultural narratives. The curriculum covers French Impressionism, German Expressionism, Russian Constructivism, American studio cinema, and Indian silent films, alongside foundational film theories. Through screenings, interactive discussions, and analytical exercises, students develop critical viewing skills, learn to interpret mise-en-scène, and understand cinema’s storytelling techniques, preparing them for advanced study in film theory and history.
                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/film-studies-1.svg') }}"
                                            alt="Media Theories icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <div class="subject_listing">
                                <div class="subject_listing_heading">Realism and Cinema</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            The course Realism and Cinema examines cinema as a medium of representation that engages with varied forms of reality and realism. It introduces students to the spectrum of cinematic realism, moving beyond simple distinctions between realist and fantastical films. The course explores the relationship between form and content through the study of major film movements such as Italian Neo-realism, French New Wave, Russian cinema, Indian social realism, and Iranian cinema. It also analyses documentary traditions and magic realism in world cinema. Through film screenings, discussions, and critical writing, students develop analytical skills to understand how cinema interprets social, cultural, and historical realities.
                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/film-studies-1.svg') }}"
                                            alt="Visual and Audio Communication icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <div class="subject_listing">
                                <div class="subject_listing_heading">The Cinematic Apparatus</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            The Cinematic Apparatus examines cinema as a complex interaction between technology, ideology, and meaning rather than merely a storytelling medium. The course introduces students to the image, camera, sound, colour, and editing through both theory and practical exercises, emphasizing mise-en-scène, composition, and perception of reality. By engaging with apparatus theory and key film theorists, students learn how cinematic form shapes spectatorship and ideology. The course also explores film distribution, exhibition, and box-office systems to understand how cinematic success is constructed and manipulated. Through film screenings, discussions, and practice-based learning, students develop critical and analytical skills in film studies.
                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/film-studies-2.svg') }}"
                                            alt="Introduction to Journalism icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <div class="subject_listing">
                                <div class="subject_listing_heading">Narrative Cinema
                                </div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            The Narrative Cinema course explores how films across cultures construct and convey stories, combining visual, auditory, and thematic elements. Students study Greek drama, Indian narrative traditions, and classical Hollywood storytelling, focusing on the role of the hero, plot structure, and character development. Film analyses include Pather Panchali, Seven Samurai, Awara, and Where is the Home of My Friend, emphasizing narrative techniques and epic structures. The course also introduces scriptwriting and adaptation of literature to film. Through screenings, interactive discussions, and exercises in observing and interpreting cinematic language, students develop critical understanding of storytelling, narrative forms, and the interplay of visuals and sound in cinema.
                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/film-studies-3.svg') }}"
                                            alt="Audio Visual Radio and Television icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <div class="subject_listing">
                                <div class="subject_listing_heading">Documentary Cinema or Non-Fiction
                                </div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            The course Documentary Cinema or Non-Fiction introduces students to the history, aesthetics, and politics of documentary and non-fiction films. It explores global and Indian documentary traditions, including pioneers like Flaherty, Grierson, Satyajit Ray, and Anand Patwardhan, as well as movements such as Cinéma Vérité. Students examine how documentaries convey reality, rhetoric, and story, while analyzing political and social contexts. Through screenings, interactive discussions, and critical writing, they learn to interpret film images, understand cinematic techniques, and reflect on the impact of documentaries. The course develops critical thinking, visual literacy, and an informed perspective on history, culture, and contemporary society.
                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/film-studies-4.svg') }}"
                                            alt="Marketing Communication icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <div class="subject_listing">
                                <div class="subject_listing_heading">Global Cinema Today</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            Global Cinema Today explores cinema as a civilizational and artistic practice, emphasizing the interplay of political, cultural, and historical contexts in shaping narrative, aesthetics, and ideology. Students study national cinemas, including Italian post-Neo-Realism, Japanese, Iranian, Indian, and South American cinema, alongside the works of filmmakers like Ritwik Ghatak, Jim Jarmusch, and Kieslowski. The course highlights cinema’s capacity for self-reflexivity and transcendence. Pedagogy combines film screenings, interactive discussions, and analysis of cinematic techniques, enabling students to critically engage with films and understand their social, cultural, and artistic significance. Evaluations reinforce observation, interpretation, and analytical skills.
                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/film-studies-5.svg') }}"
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