@include('header')
<style>
/* Research Colloquia & Workshops listing - page specific */
.rc_entries_mainbox {
    margin: 40px 0 0 0;
}

.rc_entry_listing {
    display: grid;
    grid-template-columns: 0.5fr 1fr;
    gap: 40px;
    padding: 40px 0;
    border-bottom: 1px solid #dedede;
}

.rc_entry_listing:first-child {
    padding: 10px 0 40px 0;
}

.rc_entry_listing:last-child {
    padding: 40px 0 0 0;
    border-bottom: 0;
}

.rc_entry_heading {
    font-size: 30px;
    line-height: normal;
    margin: 0 0 20px 0;
    font-family: 'Roboto-Black';
}

.rc_entry_subheading {
    font-size: 20px;
    line-height: normal;
    font-family: 'Roboto-Medium';
    color: var(--color-red);
}

.rc_entry_right {
    position: relative;
    display: flex;
    flex-direction: column;
}

.rc_entry_content {
    overflow: hidden;
    max-height: var(--rc_preview_height, 320px);
    margin: 0 0 auto 0;
    transition: max-height 0.4s ease;
}

.rc_entry_right.expanded .rc_entry_content {
    max-height: none;
}

.rc_entry_toggle {
    background: none;
    border: none;
    padding: 0;
    margin: 20px 0 0 0;
    color: var(--color-green);
    font-family: var(--font-medium);
    cursor: pointer;
    align-self: flex-start;
    transition: color 0.3s ease;
}

.rc_entry_toggle:hover {
    color: var(--color-red);
}

/* Page layout spacing (replaces Bootstrap margin utility classes) */
.research_colloquia_page .rc-section-header {
    margin-bottom: 20px;
}

.research_colloquia_page .rc-series-row {
    margin-top: 40px;
    margin-bottom: 0;
}

.research_colloquia_page .rc-overview-row {
    margin-bottom: 0;
}

.research_colloquia_page .rc-overview p {
    margin: 0 0 16px;
}

.research_colloquia_page .rc-overview p:last-child {
    margin-bottom: 0;
}

/* Remove grey overview boxes on this page */
.research_colloquia_page .rc-overview {
    background-color: transparent;
    border: none;
    border-radius: 0;
    padding: 0;
}

/* Aims list for Research Colloquia overview */
.research_colloquia_page .rc-aims-list {
    margin: 20px 0;
    padding-left: 0;
    list-style: none;
}

.research_colloquia_page .rc-aims-list li {
    position: relative;
    padding-left: 22px;
    font-size: 16px;
    line-height: 1.5;
    margin-bottom: 18px;
    color: var(--color-black);
    text-align: justify;
}

.research_colloquia_page .rc-aims-list li::before {
    content: "";
    position: absolute;
    left: 0;
    top: 7px;
    width: 9px;
    height: 9px;
    border-radius: 50%;
    background-color: var(--color-red);
}

.research_colloquia_page .rc-aims-list li:last-child {
    margin-bottom: 0;
}

.research_colloquia_page .rc-aims-list li strong {
    font-weight: 700;
}


    /* Heading hierarchy inside collage/workshop content */
    .research_colloquia_page .rc_entry_content h4 {
        color: #EC3536;
        margin: 0 0 12px 0;
        font-size: 20px;
        font-family: 'Roboto-Medium';
    }

    #contact-second-tab .rc_entry_content h5 {
        color: var(--color-black);
        margin: 20px 0 10px;
        font-size: 17px;
        font-family: 'Roboto-Medium';
    }

    .research_colloquia_page .rc_entry_content .objective p {
        margin: 0 0 15px;
    }

    .research_colloquia_page .rc_entry_content .objective p:last-child {
        margin-bottom: 0;
    }

    .research_colloquia_page .rc_entry_content .img-name-below {
        margin: 10px 0 0;
    }

    /* Uniform space between content sections in Research Colloquia */
    .research_colloquia_page #contact-fist-tab .rc_entry_content > .objective {
        margin: 0 0 30px 0;
    }

    .research_colloquia_page #contact-fist-tab .rc_entry_content > .objective:last-child {
        margin-bottom: 0;
    }

    #contact-second-tab .rc_entry_content .proceedings-grid-workshop .objective {
        margin: 0;
    }

    /* Workshop content lists */
    #contact-second-tab .rc_entry_content .rc_workshop_list {
        list-style: none;
        margin: 0;
        padding-left: 0;
    }

    #contact-second-tab .rc_entry_content .rc_workshop_list li {
        position: relative;
        padding-left: 22px;
        margin-bottom: 10px;
        color: var(--color-black);
        font-size: 16px;
        line-height: 1.6;
        text-align: justify;
    }

    #contact-second-tab .rc_entry_content .rc_workshop_list li::before {
        content: "";
        position: absolute;
        left: 0;
        top: 8px;
        width: 9px;
        height: 9px;
        border-radius: 50%;
        background-color: var(--color-red);
    }

    #contact-second-tab .rc_entry_content .rc_workshop_list li:last-child {
        margin-bottom: 0;
    }

    .research_colloquia_page .rc-series h3 {
        font-size: 20px;
        margin-bottom: 20px;
        font-family: 'Roboto-Medium';
    }

    /* Research Workshops: stack all content vertically, images between paragraphs */
    #contact-second-tab .rc_entry_content .proceedings-grid-workshop {
        display: flex;
        flex-direction: column;
        gap: 30px;
        align-items: stretch;
        margin: 0;
    }

    #contact-second-tab .rc_entry_content .proceedings-grid-workshop > * {
        width: 100%;
    }

    #contact-second-tab .rc_entry_content .proceedings-grid-workshop .proceedings-image img,
    #contact-second-tab .rc_entry_content .proceedings-grid-workshop > img,
    #contact-second-tab .rc_entry_content .card-sub img {
        width: 100%;
        height: auto;
        display: block;
    }

    /* Multiple images in a workshop: display side by side */
    #contact-second-tab .rc_entry_content .rc_workshop_gallery {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
        align-items: start;
    }

    #contact-second-tab .rc_entry_content .rc_workshop_gallery .proceedings-image {
        margin: 0;
    }

    #contact-second-tab .rc_entry_content .row {
        display: block;
        margin-left: 0;
        margin-right: 0;
    }

    #contact-second-tab .rc_entry_content .row > [class*="col-"] {
        width: 100%;
        max-width: 100%;
        flex: 0 0 100%;
        padding-left: 0;
        padding-right: 0;
    }

    #contact-second-tab .rc_entry_content .proceedings-image {
        margin: 0;
    }

    /* Research Workshops: primary image below the subheading in the left column */
    #contact-second-tab .rc_entry_left .rc_entry_left_image {
        margin: 20px 0 0 0;
    }

    #contact-second-tab .rc_entry_left .rc_entry_left_image img {
        width: 100%;
        height: auto;
        display: block;
    }

    #contact-second-tab .rc_entry_left .rc_entry_left_image .img-name-below {
        margin: 10px 0 0;
    }

    /* Research Workshops: secondary images at the end of expanded content */
    #contact-second-tab .rc_entry_content .rc_entry_extra_images {
        display: flex;
        flex-direction: column;
        gap: 20px;
        margin: 0;
    }

    #contact-second-tab .rc_entry_right:not(.expanded) .rc_entry_content .rc_entry_extra_images {
        display: none;
    }

    #contact-second-tab .rc_entry_content .rc_entry_extra_images .proceedings-image {
        margin: 0;
    }

    #contact-second-tab .rc_entry_content .rc_entry_extra_images .proceedings-image img {
        width: 100%;
        height: auto;
        display: block;
    }

@media (max-width: 991.98px) {
    .rc_entry_listing {
        grid-template-columns: 1fr;
        gap: 20px;
        padding: 30px 0;
    }

    .rc_entry_listing:first-child {
        padding: 0 0 30px 0;
    }

    .rc_entry_heading {
        font-size: 25px;
        margin: 0 0 15px 0;
    }

    .rc_entry_subheading {
        font-size: 18px;
    }
}

@media (max-width: 767.98px) {
    .rc_entry_heading {
        font-size: 20px;
        margin: 0 0 10px 0;
    }

    .rc_entry_subheading {
        font-size: 16px;
    }

    .rc_entry_toggle {
        font-size: 14px;
    }

    .research_colloquia_page .rc-series h3 {
        font-size: 18px;
    }
}
</style>

<!-- <div class="banner_box">
    <img src="{{ asset('assets/images/about/about-banner-image.webp') }}" alt="Banner image" class="img-fluid">
</div> -->
<div class="main-banner-box">
    <div class="sub-main-banner">
        <!-- <h1 class="inner_heading">Faculty</h1> -->
        <div class="animated-bg">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
</div>
</section>
<!-- Responsive Header ends  -->
<main class="staff_main research-main-sec research_colloquia_page">
    <!-- Inner section start -->
    <section class="inner_section">
        <div class="container">
            <div class="inner_tab_mainbox">
                <div class="inner_tab_box">
                    <ul class="nav nav-pills" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" id="contact-tab-1" data-bs-toggle="pill"
                                data-bs-target="#contact-fist-tab" type="button" role="tab"
                                aria-controls="contact-fist-tab" aria-selected="true">Research Colloquia</a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" id="contact-tab-2" data-bs-toggle="pill"
                                data-bs-target="#contact-second-tab" type="button" role="tab"
                                aria-controls="contact-second-tab" aria-selected="false">Research Workshops</a>
                        </li>
                    </ul>
                </div>
                <div class="inner_tab_content">
                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="contact-fist-tab" role="tabpanel"
                            aria-labelledby="contact-tab-1" tabindex="0">
                            <section class="research-colloquia-bs">
                                <div class="container">
                                    <!-- Header -->
                                    <div class="row rc-section-header">
                                        <div class="col-lg-12 text-center">
                                            <h2 class="inner__subheading">Research Colloquia</h2>
                                        </div>
                                    </div>

                                    <!-- Main Content -->
                                    <div class="row g-5 align-items-start">
                                        <!-- Left Content -->
                                        <div class="col-lg-12">
                                            <div class="rc-overview">
                                                <!-- <h4 class="cop-title">About the Colloquia</h4> -->
                                                <p>
                                                    The Research Colloquium at the Symbiosis School for Liberal Arts
                                                    (SSLA) is a structured academic forum designed to cultivate a
                                                    vibrant research culture among faculty and enrich the intellectual
                                                    environment of the institution. The colloquium provides a formal
                                                    platform for faculty members to present ongoing research, share
                                                    scholarly insights, and engage in critical interdisciplinary
                                                    dialogue with peers and students. It contributes to SSLA’s broader objective of fostering a culture of
                                                    inquiry, knowledge exchange, and academic excellence that aligns
                                                    with liberal arts ideals of critical thinking and
                                                    interdisciplinarity. The primary aims of the Research Colloquium are
                                                    to:
                                                </p>
                                                <!-- Right Objectives -->
                                                <ul class="rc-aims-list">
                                                    <li>
                                                        <strong>Showcase Faculty Research:</strong>
                                                        Enable faculty to present completed work or
                                                        work-in-progress across diverse disciplines to
                                                        their peers and students.
                                                    </li>
                                                    <li>
                                                        <strong>Stimulate Scholarly Dialogue:</strong>
                                                        Facilitate critical engagement with research
                                                        topics through discussion, feedback, and
                                                        exchange of ideas.
                                                    </li>
                                                    <li>
                                                        <strong>Bridge Disciplinary Silos:</strong>
                                                        Encourage interactions across academic fields,
                                                        to foster a true liberal arts space in research.
                                                    </li>
                                                    <li>
                                                        <strong>Inspire Student Participation:</strong>
                                                        By opening the forum to students, the colloquium
                                                        aims to familiarise students to research
                                                        methodologies and themes.
                                                    </li>
                                                </ul>
                                                <p>
                                                    The Colloquium is anchored in an individual faculty presentation
                                                    that addresses a specific research topic, followed by discussion.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Series Info -->
                                    <div class="row rc-series-row">
                                        <div class="col-12">
                                            <div class="rc-series text-center">
                                                <h3>Colloquia Series</h3>
                                                <p>
                                                    Conducted as seasonal series including
                                                    Monsoon Research Colloquia (July–November) and
                                                    Spring Research Colloquia (January–May).
                                                    Each session features a faculty presentation followed by discussion.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <div class="rc_entries_mainbox">
                                <div class="rc_entry_listing" data-aos="fade-up">
                                    <div class="rc_entry_left">
                                        <h3 class="rc_entry_heading">Research Methods in Skin Pigmentation Studies
                                        </h3>
                                        <div class="rc_entry_subheading">Dr. Manjari Jonnalagadda</div>
                                    </div>
                                    <div class="rc_entry_right">
                                        <div class="rc_entry_content">
                                            <div class="objective">
                                                <h4>Presentation Overview</h4>
                                                <p>This presentation explored the genetic and environmental factors
                                                    influencing skin pigmentation in Indian populations. It examined the
                                                    role of the MC1R gene as a potential contributor to variations in
                                                    skin colour, situating the research within the broader study of
                                                    human biological diversity and evolution.</p>
                                            </div>
                                            <div class="objective">
                                                <h4>The Research</h4>
                                                <p>Dr. Jonnalagadda's study investigated skin pigmentation across
                                                    populations in Western Maharashtra, drawing on more than 100
                                                    samples. Population selection took into account factors such as
                                                    geographical location, exposure to ultraviolet (UV) radiation and
                                                    cultural practices.</p>
                                                <p>The findings indicated that MC1R did not significantly account for
                                                    the observed variations in skin pigmentation. This supports the
                                                    understanding that skin colour is a complex, polygenic trait
                                                    influenced by multiple genetic and environmental factors.</p>
                                                <p>The research highlighted the importance of combining genetic and
                                                    phenotypic data to understand human variation. The presentation also
                                                    introduced a forthcoming research project examining the relationship
                                                    between skin colour and vitamin D.</p>
                                            </div>
                                            <div class="objective">
                                                <h4>About the Speaker</h4>
                                                <p>Dr. Manjari Jonnalagadda is a molecular anthropologist and faculty
                                                    member at Symbiosis School for Liberal Arts, where she teaches
                                                    Biological Anthropology and Biology. Her research focuses on the
                                                    evolution of complex human traits, particularly skin pigmentation in
                                                    Indian populations. She also serves as the Editor-in-Chief of
                                                    Confluence: Journal of Interdisciplinary Studies.</p>
                                            </div>
                                        </div>
                                        <button class="rc_entry_toggle" type="button">Read More</button>
                                    </div>
                                </div>
                                <div class="rc_entry_listing" data-aos="fade-up">
                                    <div class="rc_entry_left">
                                        <h3 class="rc_entry_heading">Narrative Influences on Financial Decision-Making
                                        </h3>
                                        <div class="rc_entry_subheading">Prof. Uday Sinha</div>
                                    </div>
                                    <div class="rc_entry_right">
                                        <div class="rc_entry_content">
                                            <div class="objective">
                                                <h4>Presentation Overview</h4>
                                                <p>How do stories, media narratives and social influences shape the
                                                    financial decisions people make? This presentation examined the
                                                    relationship between behavioural economics, psychology and media,
                                                    exploring how narratives influence investment choices and
                                                    perceptions of financial risk.</p>
                                            </div>
                                            <div class="objective">
                                                <h4>The Research</h4>
                                                <p>The research challenged the conventional economic assumption that
                                                    individuals make investment decisions through rational assessments
                                                    of available information. It explored how narratives encountered
                                                    through newspapers, television and social media can influence
                                                    investor behaviour, sometimes leading to collective investment
                                                    patterns and market fluctuations.</p>
                                                <p>Using examples such as the GameStop stock phenomenon, the
                                                    presentation illustrated how online communities and shared
                                                    narratives can shape financial decisions, potentially contributing
                                                    to market volatility.</p>
                                                <p>The proposed research combines quantitative and experimental
                                                    approaches to investigate these influences. It considers factors
                                                    such as overconfidence, loss aversion and herd behaviour, and
                                                    proposes experiments using simulated investment scenarios to examine
                                                    how positive, neutral and negative narratives affect risk-taking.
                                                </p>
                                                <p>The study highlights the value of bringing together economics,
                                                    psychology and media studies to develop a more comprehensive
                                                    understanding of financial decision-making.</p>
                                            </div>
                                            <div class="objective">
                                                <h4>About the Speaker</h4>
                                                <p>Prof. Uday Sinha is an economist and faculty member at Symbiosis
                                                    School for Liberal Arts, where he teaches Economics, Quantitative
                                                    Reasoning and Research Methodology. His research focuses on
                                                    macroeconomics and international investments, with an emphasis on
                                                    quantitative research methods. He also serves as the
                                                    Faculty-in-Charge of the Research Cell at SSLA.</p>
                                            </div>
                                        </div>
                                        <button class="rc_entry_toggle" type="button">Read More</button>
                                    </div>
                                </div>
                                <div class="rc_entry_listing" data-aos="fade-up">
                                    <div class="rc_entry_left">
                                        <h3 class="rc_entry_heading">Integrating Archaeology, Oral History and GIS
                                        </h3>
                                        <div class="rc_entry_subheading">Dr. Esha Prasad</div>
                                    </div>
                                    <div class="rc_entry_right">
                                        <div class="rc_entry_content">
                                            <div class="objective">
                                                <h4>Presentation Overview</h4>
                                                <p>How can archaeological evidence, oral traditions and digital mapping
                                                    technologies be combined to reconstruct the history of ancient
                                                    settlements? This presentation explored an interdisciplinary
                                                    approach to understanding past societies through material remains,
                                                    cultural narratives and geographical data.</p>
                                            </div>
                                            <div class="objective">
                                                <h4>The Research</h4>
                                                <p>Drawing on fieldwork at a historical settlement in Northeast
                                                    Rajasthan, the research demonstrated how archaeological
                                                    investigation can be enriched by integrating multiple sources of
                                                    evidence.</p>
                                                <p>The study examined settlement structures, artefacts and material
                                                    remains to understand the social, economic and cultural practices of
                                                    the communities that once inhabited the site. Archaeological methods
                                                    included reconnaissance surveys, site mapping, field walking and
                                                    site census. Oral histories, folklore and ethnographic interviews
                                                    provided additional insights into local traditions and the cultural
                                                    significance of the landscape.</p>
                                                <p>The research also employed Geographic Information Systems (GIS) to
                                                    reconstruct aspects of the historical environment, including
                                                    vegetation patterns and landscape features. Scientific dating
                                                    techniques were used to establish the chronology of archaeological
                                                    materials.</p>
                                                <p>By bringing together archaeology, anthropology, oral history and
                                                    geospatial technology, the study demonstrated how different forms of
                                                    evidence can complement one another in reconstructing the lives and
                                                    environments of past communities.</p>
                                            </div>
                                            <div class="objective">
                                                <h4>About the Speaker</h4>
                                                <p>Dr. Esha Prasad is an Assistant Professor in Anthropology at
                                                    Symbiosis School for Liberal Arts. Trained as an archaeologist, her
                                                    research focuses on ceramic studies of the Chalcolithic period and
                                                    the Harappan Civilisation. Her interests include technological
                                                    developments, cultural practices and historical trade networks, with
                                                    a particular focus on archaeological fieldwork and material culture.
                                                </p>
                                            </div>
                                        </div>
                                        <button class="rc_entry_toggle" type="button">Read More</button>
                                    </div>
                                </div>
                                <div class="rc_entry_listing" data-aos="fade-up">
                                    <div class="rc_entry_left">
                                        <h3 class="rc_entry_heading">Science, Technology and Right-Wing Populism</h3>
                                        <div class="rc_entry_subheading">Research Colloquium</div>
                                    </div>
                                    <div class="rc_entry_right">
                                        <div class="rc_entry_content">
                                            <div class="objective">
                                                <h4>Presentation Overview</h4>
                                                <p>What happens to scientific research and public trust in science when
                                                    political populism influences policymaking? This presentation
                                                    examined the relationship between science, technology and right-wing
                                                    populist politics, focusing on the ways political ideologies and
                                                    government policies can shape scientific institutions and the role
                                                    of science in society.</p>
                                            </div>
                                            <div class="objective">
                                                <h4>The Research</h4>
                                                <p>The presentation explored how political leadership and electoral
                                                    politics influence the funding, communication and public perception
                                                    of science. It considered examples from the United States, Brazil
                                                    and Italy to examine concerns surrounding reductions in scientific
                                                    funding, political interference and the spread of misinformation.
                                                </p>
                                                <p>The discussion also considered the implications of these developments
                                                    for scientific research and evidence-based policymaking,
                                                    particularly in the context of public health and the COVID-19
                                                    pandemic. By examining the relationship between political power,
                                                    scientific institutions and public discourse, the research raised
                                                    broader questions about the place of scientific knowledge in
                                                    democratic societies and the challenges of maintaining public
                                                    confidence in science.</p>
                                            </div>
                                        </div>
                                        <button class="rc_entry_toggle" type="button">Read More</button>
                                    </div>
                                </div>
                                <div class="rc_entry_listing" data-aos="fade-up">
                                    <div class="rc_entry_left">
                                        <h3 class="rc_entry_heading">Healthcare Diplomacy: The Path Ahead for India?
                                        </h3>
                                        <div class="rc_entry_subheading">Research Colloquium</div>
                                    </div>
                                    <div class="rc_entry_right">
                                        <div class="rc_entry_content">
                                            <div class="objective">
                                                <h4>Presentation Overview</h4>
                                                <p>Can healthcare become an instrument of India's foreign policy and
                                                    international influence? This presentation explored the emerging
                                                    concept of healthcare diplomacy, examining how medical cooperation,
                                                    healthcare services and humanitarian assistance can contribute to a
                                                    country's international relationships and soft power.</p>
                                            </div>
                                            <div class="objective">
                                                <h4>The Research</h4>
                                                <p>Traditionally, countries have exercised soft power through cultural
                                                    exchanges, education, sports and international cooperation. The
                                                    presentation examined how healthcare has increasingly become another
                                                    avenue for building diplomatic relationships and strengthening
                                                    international influence.</p>
                                                <p>Drawing on examples from the United States, China, Cuba and the
                                                    United Kingdom, the research considered how countries have
                                                    incorporated healthcare into their foreign policy strategies. In the
                                                    Indian context, the study examined existing initiatives such as
                                                    medical tourism, international humanitarian medical assistance and
                                                    vaccine diplomacy. It questioned whether these efforts could be
                                                    developed into a more coherent healthcare diplomacy strategy.</p>
                                                <p>The research ultimately explored whether India could use its
                                                    healthcare capabilities to advance its interests in the
                                                    international arena and strengthen its position through medical
                                                    cooperation and soft power.</p>
                                            </div>
                                        </div>
                                        <button class="rc_entry_toggle" type="button">Read More</button>
                                    </div>
                                </div>
                                <div class="rc_entry_listing" data-aos="fade-up">
                                    <div class="rc_entry_left">
                                        <h3 class="rc_entry_heading">Coalition Governments and the Making of Security
                                            Policy in India</h3>
                                        <div class="rc_entry_subheading">Research Colloquium</div>
                                    </div>
                                    <div class="rc_entry_right">
                                        <div class="rc_entry_content">
                                            <div class="objective">
                                                <h4>Presentation Overview</h4>
                                                <p>How do coalition governments influence India's national security
                                                    policy? This research examined the relationship between domestic
                                                    political dynamics and foreign and security policymaking, focusing
                                                    on how the interests and ideological positions of different
                                                    political parties shape national security decisions.</p>
                                            </div>
                                            <div class="objective">
                                                <h4>The Research</h4>
                                                <p>India's political landscape is characterised by diverse regional and
                                                    national interests. The transition from single-party dominance to
                                                    coalition governments introduced multiple political perspectives
                                                    into the policymaking process, creating new challenges for building
                                                    consensus on matters of national security.</p>
                                                <p>The research investigated how coalition politics influences India's
                                                    approach to key security concerns, including relations with
                                                    neighbouring countries such as Pakistan and China, terrorism and
                                                    internal insurgencies. It proposed examining factors such as the
                                                    ideological positions of coalition partners, political leadership,
                                                    political capital and the broader international environment to
                                                    understand how security policies are formulated.</p>
                                                <p>By exploring the intersection of domestic politics and national
                                                    security, the study sought to develop a more nuanced understanding
                                                    of the political processes that shape India's strategic decisions.
                                                </p>
                                            </div>
                                        </div>
                                        <button class="rc_entry_toggle" type="button">Read More</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="contact-second-tab" role="tabpanel"
                            aria-labelledby="contact-tab-2" tabindex="0">
                            <div class="rw-academic-modern">
                                <div class="container">
                                    <!-- Header -->
                                    <div class="row rc-section-header">
                                        <div class="col-lg-12 text-center">
                                            <h2 class="inner__subheading">Research Workshops</h2>
                                            <!-- <p class="rc-subtitle">
                                                SSLA Research Cell, Symbiosis School for Liberal Arts
                                            </p> -->
                                        </div>
                                    </div>
                                    <!-- Content -->
                                    <div class="row rc-overview-row">
                                        <div class="col-lg-12">
                                            <div class="rc-overview" data-aos="fade-up">
                                                <p>
                                                    The Research Cell at Symbiosis School for Liberal Arts (SSLA)
                                                    conducts comprehensive research workshops designed to equip students
                                                    with essential academic and research skills. These workshops serve
                                                    as pivotal platforms for developing skills in research
                                                    methodologies, citation practices, and scholarly writing. The
                                                    workshops include intensive training sessions on specialised tools
                                                    and methodologies.
                                                </p>

                                                <p>
                                                    Every year, SSLA organises three fundamental workshops for students.
                                                    The workshop on Reference Management Using Zotero equips students
                                                    with tools to organise citations efficiently. The workshop on Basics
                                                    of APA Citation Style provides comprehensive guidance on proper
                                                    citation formatting and academic documentation. The workshop on
                                                    Academic Integrity & Ethics fosters a culture of honesty by
                                                    addressing plagiarism, authorship responsibilities, and proper
                                                    attribution practices.
                                                </p>

                                                <p>
                                                    Facilitated by experienced faculty members and experts, these
                                                    workshops combine theoretical knowledge with practical application.
                                                    Sessions typically include interactive discussions, case studies,
                                                    hands-on training, and question-and-answer segments. By conducting
                                                    these programs annually, SSLA promotes excellence in research and
                                                    equips all students with rigorous research skills essential for
                                                    academic success and professional endeavors.

                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="rc_entries_mainbox">
                                <div class="rc_entry_listing" data-aos="fade-up">
                                    <div class="rc_entry_left">
                                        <h3 class="rc_entry_heading">Academic Integrity &amp; Ethics</h3>
                                        <div class="rc_entry_subheading">Dr. Sumitra Surendralal &amp; Prof. Uday Sinha</div>
                                        <div class="proceedings-image rc_entry_left_image">
                                            <img src="{{ asset('/assets/images/research/r11.webp') }}" alt="Banner image" class="img-fluid">
                                        </div>
                                    </div>
                                    <div class="rc_entry_right">
                                        <div class="rc_entry_content">
                                            <div class="proceedings-grid-workshop">
                                                <div class="objective">
                                                    <h4>Workshop Overview</h4>
                                                <p>Academic integrity is fundamental to responsible research and scholarly writing. This workshop introduced first-year students to the principles of academic honesty, the responsibilities of authorship and the importance of acknowledging sources. It explored different forms of academic misconduct and their implications for students, researchers and the wider academic community.</p>
                                                </div>
                                                <div class="objective">
                                                    <h4>What the Workshop Covered</h4>
                                                <p>The workshop explored plagiarism, cheating, inappropriate collaboration and other forms of academic dishonesty through practical examples and case discussions. Students examined instances of plagiarism in creative and academic work, including the consequences of using another person's ideas or work without appropriate acknowledgement.</p>
                                                <p>The session also introduced different forms of plagiarism, citation practices and referencing styles, including APA and MLA. Particular attention was given to the ethical challenges associated with generative AI, paraphrasing and the use of digital tools in academic work.</p>
                                                <p>The workshop emphasised the importance of developing responsible research and writing practices, including originality, transparency and proper attribution.</p>
                                                </div>
                                                <div class="objective">
                                                    <h4>Facilitators</h4>
                                                <p>Dr. Sumitra Surendralal and Prof. Uday Sinha, Faculty-in-Charge of the Research Cell at SSLA, jointly conducted the workshop. Dr. Sumitra teaches Physics, Mathematics and Explorations of Natural Sciences, while Prof. Sinha teaches Economics, Quantitative Reasoning and Research Methodology.</p>
                                                </div>
                                            </div>
                                        </div>
                                        <button class="rc_entry_toggle" type="button">Read More</button>
                                    </div>
                                </div>
                                <div class="rc_entry_listing" data-aos="fade-up">
                                    <div class="rc_entry_left">
                                        <h3 class="rc_entry_heading">Academic Writing: Constructing an Argument</h3>
                                        <div class="rc_entry_subheading">Dr. Damini Kulkarni</div>
                                        <div class="proceedings-image rc_entry_left_image">
                                            <img src="{{ asset('/assets/images/research/r13.webp') }}" alt="Banner image" class="img-fluid">
                                        </div>
                                    </div>
                                    <div class="rc_entry_right">
                                        <div class="rc_entry_content">
                                            <div class="proceedings-grid-workshop">
                                                <div class="objective">
                                                    <h4>Workshop Overview</h4>
                                                <p>Developing a strong academic argument is central to research and scholarly writing. This workshop was designed for third- and fourth-year students undertaking their undergraduate dissertations, focusing on how to develop a clear research argument and establish a coherent foundation for their research.</p>
                                                </div>
                                                <div class="objective">
                                                    <h4>What the Workshop Covered</h4>
                                                <p>The workshop explored what constitutes an academic argument and how arguments are constructed to support or challenge a particular claim. Students examined how research questions, arguments and research models are connected, and how to establish the scope and boundaries of an investigation.</p>
                                                <p>Key concepts included epistemology, ontology, research limitations and delimitations, novelty and the development of knowledge. The session also considered how researchers select appropriate methodologies and theoretical frameworks in relation to their research questions.</p>
                                                <p>Students were encouraged to apply these ideas to their own dissertation topics by developing arguments around their research questions and receiving feedback on their proposed approaches.</p>
                                                </div>
                                                <div class="objective">
                                                    <h4>Facilitator</h4>
                                                <p>Dr. Damini Kulkarni is an Assistant Professor at SSLA, where she teaches Media and Film Studies. Her academic interests include theoretical frameworks, research methodologies and the ways in which ideas and theoretical paradigms shape our understanding of reality and representation.</p>
                                                </div>
                                                <div class="rc_entry_extra_images">
                                                    <div class="proceedings-image">
                                                        <img src="{{ asset('/assets/images/research/r14.webp') }}" alt="Banner image" class="img-fluid">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <button class="rc_entry_toggle" type="button">Read More</button>
                                    </div>
                                </div>
                                <div class="rc_entry_listing" data-aos="fade-up">
                                    <div class="rc_entry_left">
                                        <h3 class="rc_entry_heading">Workshop on Gender Equity and Inclusion: Transformative Pathways in Higher Education</h3>
                                        <div class="rc_entry_subheading">WISCOMP Collaboration</div>
                                        <div class="proceedings-image rc_entry_left_image">
                                            <img src="{{ asset('/assets/images/research/sslapi13.webp') }}" alt="Banner image" class="img-fluid">
                                            <p class="img-name-below">Wiscomp participants and Team at SSLA MPH on 23rd August 2019</p>
                                        </div>
                                    </div>
                                    <div class="rc_entry_right">
                                        <div class="rc_entry_content">
                                            <div class="proceedings-grid-workshop">
                                                <div class="objective">
                                                    <h4>Workshop Overview</h4>
                                                <p>How can higher education institutions create more equitable and inclusive environments? This workshop, organised in collaboration with Women in Security, Conflict Management and Peace (WISCOMP), explored ways to promote gender equity and institutionalise gender-just policies and practices in colleges and universities.</p>
                                                <p>Held at SSLA, Pune, from 22–24 August 2019, the workshop brought together perspectives on gender, inclusion and women's participation and leadership.</p>
                                                </div>
                                                <div class="objective">
                                                    <h4>What the Workshop Covered</h4>
                                                <p>The workshop focused on creating spaces for meaningful dialogue around gender equity and inclusion within higher education institutions. It examined the role of institutional policies, practices and campus cultures in addressing gender-based inequalities and promoting equal participation.</p>
                                                <p>The programme sought to encourage participants to critically examine existing structures and identify pathways towards more inclusive and gender-responsive educational environments.</p>
                                                </div>
                                                <div class="objective">
                                                    <h4>Collaborator</h4>
                                                <p>Women in Security, Conflict Management and Peace (WISCOMP) is a New Delhi-based South Asian initiative that works to promote women's equal participation and leadership in security, conflict management and peacebuilding.</p>
                                                </div>
                                            </div>
                                        </div>
                                        <button class="rc_entry_toggle" type="button">Read More</button>
                                    </div>
                                </div>
                                <div class="rc_entry_listing" data-aos="fade-up">
                                    <div class="rc_entry_left">
                                        <h3 class="rc_entry_heading">Women's Medical Camps</h3>
                                        <div class="rc_entry_subheading">Community Health Initiative</div>
                                        <div class="proceedings-image rc_entry_left_image">
                                            <img src="{{ asset('/assets/images/research/r15.webp') }}" alt="Banner image" class="img-fluid">
                                        </div>
                                    </div>
                                    <div class="rc_entry_right">
                                        <div class="rc_entry_content">
                                            <div class="proceedings-grid-workshop">
                                                <div class="objective">
                                                    <h4>Workshop Overview</h4>
                                                <p>In September 2019, Symbiosis School for Liberal Arts, in partnership with external organisations, supported medical camps aimed at improving access to preventive healthcare and health awareness among women.</p>
                                                <p>The camps were conducted at Bopkhel on 11 September 2019 and at the Symbiosis Viman Nagar New Campus on 16 September 2019.</p>
                                                </div>
                                                <div class="objective">
                                                    <h4>Activities and Outreach</h4>
                                                <p>The camps provided blood tests and cervical cancer screenings, alongside awareness sessions on cervical and breast cancer. A team of eight volunteer doctors supported the screening and testing process, including sample collection and recording patient histories.</p>
                                                <p>The camps reached women across both locations:</p>
                                                </div>
                                                <ul class="rc_workshop_list">
                                                        <li><strong>Cervical cancer screening:</strong> 50 women at Bopkhel and 90 women at the Viman Nagar campus.</li>
                                                        <li><strong>Blood tests:</strong> 113 women at Bopkhel and 87 women at the Viman Nagar campus.</li>
                                                </ul>
                                                <div class="objective">
                                                    <p>The initiative highlighted the importance of preventive healthcare, early screening and access to information about women's health.</p>
                                                </div>
                                                <div class="objective">
                                                    <h4>Collaborators</h4>
                                                <p>The initiative was organised by Symbiosis School for Liberal Arts in partnership with the Asia Foundation, Prayas and the Centre for Action [full organisation name to be confirmed].</p>
                                                </div>
                                            </div>
                                        </div>
                                        <button class="rc_entry_toggle" type="button">Read More</button>
                                    </div>
                                </div>
                                <div class="rc_entry_listing" data-aos="fade-up">
                                    <div class="rc_entry_left">
                                        <h3 class="rc_entry_heading">Workshop on Gender Sensitisation</h3>
                                        <div class="rc_entry_subheading">Ms. Renuka Mukadam</div>
                                        <div class="proceedings-image rc_entry_left_image">
                                            <img src="{{ asset('/assets/images/research/r16.webp') }}" alt="Banner image" class="img-fluid">
                                        </div>
                                    </div>
                                    <div class="rc_entry_right">
                                        <div class="rc_entry_content">
                                            <div class="proceedings-grid-workshop">
                                                <div class="objective">
                                                    <h4>Workshop Overview</h4>
                                                <p>This workshop explored gender, power and sexual harassment, with particular attention to understanding workplace harassment and the legal mechanisms available to address it.</p>
                                                <p>Conducted on 13 August 2019, the session encouraged participants to examine the social structures and power relations that shape experiences of gender and sexuality.</p>
                                                </div>
                                                <div class="objective">
                                                    <h4>What the Workshop Covered</h4>
                                                <p>The discussion examined gender through the interconnected themes of power, patriarchy and the expression of sexuality. Participants explored how these factors influence experiences of inequality and sexual harassment.</p>
                                                <p>The workshop also introduced the Sexual Harassment of Women at Workplace (Prevention, Prohibition and Redressal) Act, 2013 (POSH Act). It addressed the provisions of the law, the mechanisms available for reporting and addressing workplace harassment, and the importance of understanding the rights and protections it provides.</p>
                                                </div>
                                                <div class="objective">
                                                    <h4>Facilitator</h4>
                                                <p>Ms. Renuka Mukadam is an independent POSH consultant and trainer. She also serves as an external member of Internal Committees constituted under the law on sexual harassment at the workplace.</p>
                                                </div>
                                            </div>
                                        </div>
                                        <button class="rc_entry_toggle" type="button">Read More</button>
                                    </div>
                                </div>
                                <div class="rc_entry_listing" data-aos="fade-up">
                                    <div class="rc_entry_left">
                                        <h3 class="rc_entry_heading">Thinking and Doing Gender: Community Outreach Cell – COP Module</h3>
                                        <div class="rc_entry_subheading">Dr. Sneha Gole</div>
                                        <div class="proceedings-image rc_entry_left_image">
                                            <img src="{{ asset('/assets/images/research/r18.webp') }}" alt="Banner image" class="img-fluid">
                                            <p class="img-name-below">Panel on Engendering Big History and Envisioning Common Futures</p>
                                        </div>
                                    </div>
                                    <div class="rc_entry_right">
                                        <div class="rc_entry_content">
                                            <div class="proceedings-grid-workshop">
                                                <div class="objective">
                                                    <h4>Workshop Overview</h4>
                                                <p>The Thinking and Doing Gender module introduced students to gender as a social structure and an analytical framework for understanding everyday life and broader social and political developments.</p>
                                                <p>Conducted by Dr. Sneha Gole of the Krantijyoti Savitribai Phule Women's Studies Centre, the module was offered to SSLA students across three academic years: 2019–20, 2020–21 and 2021–22.</p>
                                                </div>
                                                <div class="objective">
                                                    <h4>What the Workshop Covered</h4>
                                                <p>The module moved beyond viewing men and women as fixed, homogeneous categories and introduced gender as a framework for examining how society is organised and experienced.</p>
                                                <p>Students explored how a gender lens can be applied to a range of issues, from conflict and pandemics to everyday interactions, relationships, popular culture and social media.</p>
                                                <p>As part of the module, students undertook individual or group projects in which they identified an everyday issue or social phenomenon and analysed it through a gender perspective. They were also encouraged to develop interventions that challenged conventional assumptions and encouraged more critical ways of thinking.</p>
                                                <p>The project-based approach allowed students to investigate issues of personal and social relevance while developing their analytical and conceptual skills.</p>
                                                </div>
                                                <div class="objective">
                                                    <h4>Facilitator</h4>
                                                <p>Dr. Sneha Gole teaches at the Krantijyoti Savitribai Phule Women's Studies Centre and facilitated the Thinking and Doing Gender module at SSLA.</p>
                                                </div>
                                                <div class="rc_entry_extra_images">
                                                    <div class="proceedings-image">
                                                        <img src="{{ asset('/assets/images/research/r19.webp') }}" alt="Banner image" class="img-fluid">
                                                    </div>
                                                    <div class="proceedings-image">
                                                        <img src="{{ asset('/assets/images/research/r20.webp') }}" alt="Banner image" class="img-fluid">
                                                    </div>
                                                    <div class="proceedings-image">
                                                        <img src="{{ asset('/assets/images/research/r21.webp') }}" alt="Banner image" class="img-fluid">
                                                        <p class="img-name-below">EVENTS RELATED TO GENDER ORGANISED BY STUDENTS</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <button class="rc_entry_toggle" type="button">Read More</button>
                                    </div>
                                </div>
                                <div class="rc_entry_listing" data-aos="fade-up">
                                    <div class="rc_entry_left">
                                        <h3 class="rc_entry_heading">Tryst with Sustainability: Mainstreaming Sustainability and Climate Through Storytelling</h3>
                                        <div class="rc_entry_subheading">CEEW Collaboration</div>
                                        <div class="proceedings-image rc_entry_left_image">
                                            <img src="{{ asset('/assets/images/research/Workshop-on-Tryst.webp') }}" alt="Dr. Gitanjali Roy" class="img-fluid">
                                        </div>
                                    </div>
                                    <div class="rc_entry_right">
                                        <div class="rc_entry_content">
                                            <div class="proceedings-grid-workshop">
                                                <div class="objective">
                                                    <h4>Workshop Overview</h4>
                                                <p>How can storytelling make conversations about sustainability and climate change more accessible and engaging? This workshop explored the intersection of environmental issues and communication, encouraging students to consider how narratives can be used to build awareness and engage wider audiences.</p>
                                                <p>Organised by Symbiosis School for Liberal Arts in collaboration with the Council on Energy, Environment and Water (CEEW), New Delhi, the workshop was held at SSLA on 9 January 2025.</p>
                                                </div>
                                                <div class="objective">
                                                    <h4>What the Workshop Covered</h4>
                                                <p>The workshop focused on the role of storytelling in communicating sustainability and climate-related issues. It aimed to introduce students to ways of translating complex environmental concerns into engaging narratives that can encourage greater awareness and participation.</p>
                                                <p>The collaboration brought together perspectives from liberal arts education, environmental research and communication, highlighting the importance of effective storytelling in advancing conversations around sustainability.</p>
                                                </div>
                                                <div class="objective">
                                                    <h4>Collaborator</h4>
                                                <p>The Council on Energy, Environment and Water (CEEW) is a research institution based in New Delhi that works on issues related to energy, the environment and sustainable development.</p>
                                                </div>
                                            </div>
                                        </div>
                                        <button class="rc_entry_toggle" type="button">Read More</button>
                                    </div>
                                </div>
                                <div class="rc_entry_listing" data-aos="fade-up">
                                    <div class="rc_entry_left">
                                        <h3 class="rc_entry_heading">Basics of APA Citation Style – 5th Annual Research Workshop Series</h3>
                                        <div class="rc_entry_subheading">Vaidyanatha Gundlupet</div>
                                        <div class="proceedings-image rc_entry_left_image">
                                            <img src="{{ asset('/assets/images/research/r11.webp') }}" alt="Banner image" class="img-fluid">
                                        </div>
                                    </div>
                                    <div class="rc_entry_right">
                                        <div class="rc_entry_content">
                                            <div class="proceedings-grid-workshop">
                                                <div class="objective">
                                                    <h4>Workshop Overview</h4>
                                                <p>Accurate citation and referencing are essential to responsible academic writing. As part of SSLA's 5th Annual Research Workshop Series, this session introduced students to the fundamentals of APA citation style and the conventions of academic referencing.</p>
                                                <p>The workshop focused on helping students understand when and how to cite sources, organise references and apply consistent citation practices in their academic work.</p>
                                                </div>
                                                <div class="objective">
                                                    <h4>What the Workshop Covered</h4>
                                                <p>The session introduced the purpose of citations and the importance of acknowledging sources in academic writing. Students explored the difference between direct quotations and paraphrasing, when citations are required and how to identify the information that needs to be referenced.</p>
                                                <p>Key topics included:</p>
                                                <ul class="rc_workshop_list">
                                                        <li>The use and placement of in-text citations.</li>
                                                        <li>Referencing works with single, multiple or unknown authors.</li>
                                                        <li>Including page numbers where required.</li>
                                                        <li>Organising and formatting a reference list.</li>
                                                        <li>Understanding APA as an author–date citation style.</li>
                                                        <li>Applying appropriate capitalisation conventions to different source types.</li>
                                                </ul>
                                                </div>
                                                <div class="objective">
                                                    <p>The workshop provided practical guidance on applying APA citation rules and using reference resources to support accurate and organised academic writing.</p>
                                                </div>
                                                <div class="objective">
                                                    <h4>Facilitator</h4>
                                                <p>Mr. Vaidyanatha Gundlupet is an Assistant Professor of Political Science at SSLA. He holds a PhD in Political Science and his research interests include political rhetoric, modern Indian politics, international relations theory and international security. He also has a particular interest in the philosophy of social science and qualitative research methods.</p>
                                                </div>
                                            </div>
                                        </div>
                                        <button class="rc_entry_toggle" type="button">Read More</button>
                                    </div>
                                </div>
                                <div class="rc_entry_listing" data-aos="fade-up">
                                    <div class="rc_entry_left">
                                        <h3 class="rc_entry_heading">Research Methods in Business Studies: Fast-Tracking Research Capabilities Using SPSS</h3>
                                        <div class="rc_entry_subheading">Dr. Anurupa Ghatge</div>
                                        <div class="proceedings-image rc_entry_left_image">
                                            <img src="{{ asset('/assets/images/research/Business-Studies1.jpg') }}" alt="Banner image" class="img-fluid">
                                        </div>
                                    </div>
                                    <div class="rc_entry_right">
                                        <div class="rc_entry_content">
                                            <div class="proceedings-grid-workshop">
                                                <div class="objective">
                                                    <h4>Workshop Overview</h4>
                                                <p>Designed primarily for third-year Business Studies majors, this two-day workshop introduced students to the research methods and statistical tools required for conducting rigorous business research.</p>
                                                <p>Organised by the SSLA Research Cell in collaboration with Dr. Anurupa Ghatge, the workshop also welcomed students pursuing a minor in Business Studies. It focused on developing the skills needed to formulate research questions, construct hypotheses and use statistical methods to analyse evidence.</p>
                                                </div>
                                                <div class="objective">
                                                    <h4>What the Workshop Covered</h4>
                                                    <h5>Day 1: Developing a Research Framework</h5>
                                                    <p>The first day focused on establishing the foundations of a research project. Students explored how to identify and define research problems, formulate clear and achievable research objectives, and develop hypotheses aligned with their research questions.</p>
                                                    <p>Case discussions and practical exercises helped students understand how these elements fit together in the research process.</p>
                                                    <h5>Day 2: Statistical Analysis Using SPSS</h5>
                                                    <p>The second day introduced students to the application of statistical techniques using SPSS. Participants received hands-on training in selecting appropriate statistical methods, analysing datasets and using statistical evidence to test hypotheses.</p>
                                                    <p>Through practical exercises and case studies, students explored how to connect research problems, objectives, hypotheses and analytical tools. The workshop aimed to prepare students to apply these methods in their undergraduate dissertations.</p>
                                                </div>
                                                <div class="objective">
                                                    <h4>Facilitators</h4>
                                                <p>The workshop was organised by the SSLA Research Cell in collaboration with Dr. Anurupa Ghatge.</p>
                                                </div>
                                                <div class="rc_entry_extra_images">
                                                    <div class="proceedings-image">
                                                        <img src="{{ asset('/assets/images/research/Business-Studies2.jpg') }}" alt="Banner image" class="img-fluid">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <button class="rc_entry_toggle" type="button">Read More</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Inner section ends  -->
</main>
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.rc_entry_toggle').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var right = btn.closest('.rc_entry_right');
            if (!right) return;
            var expanded = right.classList.toggle('expanded');
            btn.textContent = expanded ? 'Read Less' : 'Read More';
        });
    });

    var workshopTab = document.getElementById('contact-second-tab');
    if (!workshopTab) return;

    var desktopQuery = window.matchMedia('(min-width: 992px)');
    var resizeTimer;

    function updateWorkshopPreviewHeights() {
        workshopTab.querySelectorAll('.rc_entry_listing').forEach(function(listing) {
            var current = listing.style.getPropertyValue('--rc_preview_height');

            if (!desktopQuery.matches) {
                if (current) listing.style.removeProperty('--rc_preview_height');
                return;
            }

            var left = listing.querySelector('.rc_entry_left');
            var right = listing.querySelector('.rc_entry_right');
            var button = listing.querySelector('.rc_entry_toggle');
            if (!left || !right || !button || !left.offsetParent) return;

            var lastChild = left.lastElementChild;
            if (!lastChild) return;

            var leftTop = left.getBoundingClientRect().top;
            var intrinsicHeight = lastChild.getBoundingClientRect().bottom - leftTop;
            if (intrinsicHeight <= 0) return;

            var buttonStyle = window.getComputedStyle(button);
            var buttonHeight = button.getBoundingClientRect().height +
                (parseFloat(buttonStyle.marginTop) || 0);
            var availableHeight = Math.floor(intrinsicHeight - buttonHeight);
            var previewHeight = Math.max(320, availableHeight);
            var nextValue = previewHeight + 'px';

            if (current !== nextValue) {
                listing.style.setProperty('--rc_preview_height', nextValue);
            }
        });
    }

    function scheduleUpdate() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(updateWorkshopPreviewHeights, 100);
    }

    updateWorkshopPreviewHeights();
    window.addEventListener('resize', scheduleUpdate);
    window.addEventListener('load', updateWorkshopPreviewHeights);

    workshopTab.querySelectorAll('.rc_entry_left_image img').forEach(function(img) {
        if (!img.complete) img.addEventListener('load', updateWorkshopPreviewHeights, { once: true });
    });

    var tabButton = document.getElementById('contact-tab-2');
    if (tabButton) {
        tabButton.addEventListener('shown.bs.tab', updateWorkshopPreviewHeights);
        tabButton.addEventListener('click', function() {
            setTimeout(updateWorkshopPreviewHeights, 150);
        });
    }

    if (window.ResizeObserver) {
        var observer = new ResizeObserver(scheduleUpdate);
        workshopTab.querySelectorAll('.rc_entry_left').forEach(function(left) {
            observer.observe(left);
        });
    }
});
</script>

@include('footer')