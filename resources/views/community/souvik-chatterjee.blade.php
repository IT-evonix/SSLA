@include('header')
<!-- <div class="banner_box">
    <img src="{{ asset('assets/images/about/about-banner-image.webp') }}" alt="Banner image" class="img-fluid">
</div> -->
<div class="main-banner-box">
    <div class="sub-main-banner">
        <!-- <h1 class="inner_heading">Academic Profile</h1> -->
        <div class="animated-bg">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
</div>
</section>
<!-- Responsive Header ends  -->
<main class="staff_main">
    @include('layout.back-button')
    <!-- Inner section start -->
    <!-- Details section start -->
    <section class="faculty_details_section">
        <div class="container">
            <h2 class="inner__red_heading mb-5">Academic Profile</h2>
            <!-- PROFILE HEADER -->
            <div class="profile-header">
                <div class="row align-items-center gy-4">

                    <!-- IMAGE COLUMN -->
                    <div class="col-lg-4 text-center">
                        <div class="profile-img-wrapper">
                            <span class="img-bg"></span>
                            <img src="{{ asset('/assets/images/faculty/Souvik-C.webp') }}" alt="Dr. Souvik Chatterjee"
                                class="profile-img img-fluid">
                        </div>
                        <div class="action-btns">
                            <a href="{{ asset('/assets/pdf/cv/Souvik-Chatterjee-Academic-CV.pdf') }}"
                                class="btn btn-outline-light d-inline-flex align-items-center" download>
                                <img src="{{ asset('/assets/images/icon/downloads.png') }}"
                                    alt="Download icon" class="icon-img me-2">
                                <span>Download CV</span>
                            </a>
                        </div>
                    </div>

                    <!-- CONTENT COLUMN -->
                    <div class="col-lg-8">
                        <div class="ms-3">
                            <div class="row">
                                <div class="col-md-6">
                                    <div>
                                        <h2 class="faculty-name">Dr. Souvik Chatterjee</h2>
                                        <p class="faculty-designation">Assistant Professor</p>
                                        <p class="faculty-institute">
                                            Political Science &amp; International Relations
                                        </p>
                                        <p class="faculty-email-label d-flex align-items-center">
                                            <img src="{{ asset('/assets/images/icon/email.png') }}" alt="Email icon"
                                                class="icon-img me-2">
                                            <span>chatterjeesouvik101@gmail.com</span>
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mt-5">
                                        <h4 class="research-title">Research Profiles</h4>
                                        <ul class="profile-links">
                                            <li>
                                                <a href="https://scholar.google.com/citations?user=gtHQFfEAAAAJ&hl=en"
                                                    target="_blank" rel="noopener">
                                                    Google Scholar
                                                </a>
                                            </li>
                                            <li>
                                                <a href="https://orcid.org/0000-0002-5340-5453" target="_blank"
                                                    rel="noopener">
                                                    ORCID
                                                </a>
                                            </li>
                                            <li>
                                                <a href="https://www.researchgate.net/profile/Souvik-Chatterjee"
                                                    target="_blank" rel="noopener">
                                                    ResearchGate
                                                </a>
                                            </li>
                                            <li>
                                                <a href="https://www.webofscience.com/wos/author/record/JQX-1228-2023"
                                                    target="_blank" rel="noopener">
                                                    Web of Science
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- BIO -->
            <div class="section-card">
                <div class="section-header">
                    <img src="{{ asset('/assets/images/faculty/inner/introduction.svg') }}" alt="Introduction icon"
                        class="header-icon">
                    <h4 class="section-title">Bio</h4>
                </div>
                <p>
                    Dr. Souvik Chatterjee is an Assistant Professor of Political Science and International Relations at
                    the Symbiosis School for Liberal Arts (SSLA), Symbiosis International (Deemed University), Pune.
                    He holds a Ph.D. in Politics and International Relations from the Central University of Jharkhand,
                    India, and has extensive experience in teaching, research, and academic administration at the
                    university level. His teaching and learning experience includes undergraduate and postgraduate
                    teaching and mentoring of students, research guidance, curriculum development, programme
                    coordination, and institutional academic leadership.
                </p>
                <p>
                    His research focuses on international relations, political theory, comparative politics, political
                    sociology, and India's foreign policy with a special focus on Inner Asian studies. He has written
                    multiple peer-reviewed articles in Scopus- and Web of Science-indexed journals, books, book
                    chapters, and book reviews from publishers such as Taylor &amp; Francis, Palgrave Macmillan,
                    Springer Nature, Sage, Brill, Peter Lang, and World Scientific.
                </p>
            </div>
            <!-- EDUCATION & APPOINTMENTS -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <!-- EDUCATION -->
                    <div class="section-card">
                        <div class="section-header">
                            <img src="{{ asset('/assets/images/faculty/inner/education.svg') }}" alt="Introduction icon"
                                class="header-icon">
                            <h4 class="section-title">Education</h4>
                        </div>
                        <ul>
                            <li>
                                <strong>Doctor of Philosophy (Ph.D.) in Politics and International Relations</strong>,
                                Central University of Jharkhand, Ranchi, India (2019&ndash;2024).
                            </li>
                            <li>
                                <strong>Master of Arts (M.A.) in Political Science</strong>, Kazi Nazrul University,
                                Asansol, West Bengal, India (2016&ndash;2018). CGPA: 7.58 | Gold Medalist.
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6">
                    <!-- APPOINTMENTS -->
                    <div class="section-card">
                        <div class="section-header">
                            <img src="{{ asset('/assets/images/faculty/inner/search-alt.svg') }}" alt="Introduction icon"
                                class="header-icon">
                            <h4 class="section-title">Academic Appointments</h4>
                        </div>
                        <ul>
                            <li>
                                <strong>Assistant Professor of Political Science &amp; International Relations</strong>,
                                Symbiosis School for Liberal Arts, Symbiosis International (Deemed University), Pune,
                                India (July 2026&ndash;Present).
                            </li>
                            <li>
                                <strong>Assistant Professor of Political Science</strong>, School of Social Sciences,
                                SRM University Sikkim, India (October 2024&ndash;June 2026).
                            </li>
                            <li>
                                <strong>Assistant Professor of Political Science</strong>, Amity Institute of Liberal
                                Arts, Amity University Mumbai, India (July 2023&ndash;October 2024).
                            </li>
                            <li>
                                <strong>Senior Research Fellow</strong>, Department of International Relations, Central
                                University of Jharkhand, Ranchi, India (2021&ndash;2023).
                            </li>
                            <li>
                                <strong>Junior Research Fellow</strong>, Department of International Relations, Central
                                University of Jharkhand, Ranchi, India (2019&ndash;2021).
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- RESEARCH INTERESTS -->
            <div class="section-card">
                <div class="section-header">
                    <img src="{{ asset('/assets/images/faculty/inner/search-alt.svg') }}" alt="Introduction icon"
                        class="header-icon">
                    <h4 class="section-title">Research Interests</h4>
                </div>
                <ul class="research-list">
                    <li>Theories of International Relations</li>
                    <li>Political Theory</li>
                    <li>India's Foreign Policy with special focus on Inner Asian Studies</li>
                    <li>Theories of Comparative Politics</li>
                    <li>Political Sociology</li>
                </ul>
            </div>
            <!-- PUBLICATIONS -->
            <div class="section-card">
                <div class="section-header">
                    <img src="{{ asset('/assets/images/faculty/inner/publication.svg') }}" alt="Introduction icon"
                        class="header-icon">
                    <h4 class="section-title">Publications</h4>
                </div>

                <h5>Scopus- and Web of Science-Indexed Journal Publications</h5>
                <ol class="ps-3">
                    <li>
                        Chatterjee, Souvik. &ldquo;Is India an Underutilised Third Neighbour for Mongolia?&rdquo;
                        <em>Malaysian Journal of International Relations</em>. Accepted for publication; forthcoming in a
                        future issue. (Scopus-indexed).
                    </li>
                    <li>
                        Chatterjee, Souvik. &ldquo;India's Act East Policy: Where Does Mongolia Stand?&rdquo;
                        <em>East Asian Policy</em> 18, no. 18 (2026): 97&ndash;113.
                        <a href="https://doi.org/10.1142/S1793930526000061" target="_blank" rel="noopener"
                            class="text_anchore_tag">https://doi.org/10.1142/S1793930526000061</a>.
                        (Web of Science indexed).
                    </li>
                    <li>
                        Debnath, Kunal, Souvik Chatterjee, and Afnan Bint Afzal. &ldquo;The Rohingya Crisis in
                        Myanmar: A Geostrategic Interpretation.&rdquo;
                        <em>International Journal on Minority and Group Rights</em> 29, no. 5 (2022): 825&ndash;848.
                        <a href="https://doi.org/10.1163/15718115-bja10075" target="_blank" rel="noopener"
                            class="text_anchore_tag">https://doi.org/10.1163/15718115-bja10075</a>.
                        (Scopus, Web of Science and UGC-CARE listed; published by Brill).
                    </li>
                    <li>
                        Debnath, Kunal, Souvik Chatterjee, and Afnan Bint Afzal. &ldquo;Natural Resources and Ethnic
                        Conflict: A Geo-strategic Understanding of the Rohingya Crisis in Myanmar.&rdquo;
                        <em>Jadavpur Journal of International Relations</em> 26, no. 2 (2022): 186&ndash;207.
                        (Sage &amp; UGC-CARE listed).
                    </li>
                </ol>

                <h5>Other Journal Articles &mdash; International and UGC-CARE Peer-Reviewed</h5>
                <ol class="ps-3">
                    <li>
                        Chatterjee, Souvik, and Renu Sain. &ldquo;South Korea's New Southern Policy and Its Implications
                        for the World's Largest Democracy: Evidence from India.&rdquo;
                        <em>Third Concept</em> 37, no. 433 (2023): 139&ndash;145. (UGC-CARE listed).
                    </li>
                    <li>
                        Baitha, Souvik, Rinkal Tyagi, and Souvik Chatterjee. &ldquo;Mongolia's &lsquo;Third Neighbour
                        Policy&rsquo;: History and Its Impact on India&ndash;Mongolia Relations.&rdquo;
                        <em>Third Concept</em> 36, no. 429 (2022): 152&ndash;155. (UGC-CARE listed).
                    </li>
                    <li>
                        Chatterjee, Souvik, and Honey Raj. &ldquo;The Contested Paradigm of Liberal Democratic Peace
                        Theory.&rdquo; <em>Juni Khyat</em> 12, no. 8 (2022). (UGC-CARE listed).
                    </li>
                    <li>
                        Chatterjee, Souvik, and Subhash Baitha. &ldquo;The Prospects of Mongolia's Energy Security:
                        Opportunities and Challenges.&rdquo; <em>Shodhsamhita</em> 9, no. 1 (2021). (UGC-CARE listed).
                    </li>
                    <li>
                        Debnath, Kunal, and Souvik Chatterjee. &ldquo;The Uyghurs of Xinjiang: Politics of Identity and
                        Internal Colonialism.&rdquo; <em>Journal of Kolkata Society for Asian Studies</em> 7, no. 1
                        (2021): 146&ndash;165. SSRN:
                        <a href="https://ssrn.com/abstract=3901672" target="_blank" rel="noopener"
                            class="text_anchore_tag">https://ssrn.com/abstract=3901672</a>. (UGC-CARE listed).
                    </li>
                    <li>
                        Debnath, Kunal, and Souvik Chatterjee. &ldquo;Populism in Electoral Politics: What We Learnt
                        from the West Bengal Assembly Elections 2021.&rdquo; <em>Academia Letters</em> (2021). SSRN:
                        <a href="https://ssrn.com/abstract=3905238" target="_blank" rel="noopener"
                            class="text_anchore_tag">https://ssrn.com/abstract=3905238</a>.
                    </li>
                    <li>
                        Debnath, Kunal, and Souvik Chatterjee. &ldquo;The Empirical Illusion and Reconsidering the
                        Essence of &lsquo;The Political&rsquo;.&rdquo; <em>The Indian Journal of Political Science</em>
                        80, no. 3 (2019): 375&ndash;382. (UGC-CARE listed).
                    </li>
                </ol>

                <h5>International Peer-Reviewed Journal Articles</h5>
                <ol class="ps-3">
                    <li>
                        Chatterjee, Souvik. &ldquo;Beyond Borders: Navigating Non-Traditional Security Challenges in
                        Central Asia.&rdquo; <em>Indonesian Journal of Social Sciences</em> 16, no. 2 (2024):
                        71&ndash;81.
                    </li>
                    <li>
                        Chatterjee, Souvik. &ldquo;Challenges and Triumphs of Democratisation in Mongolia.&rdquo;
                        <em>Hasanuddin Journal of International Affairs</em> 2, no. 2 (2024): 122&ndash;133.
                    </li>
                    <li>
                        Chatterjee, Souvik. &ldquo;Reimagining Security in Central Asia: The Shanghai Cooperation
                        Organisation and the Non-Traditional Security Threats.&rdquo;
                        <em>Rabindra Bharati Journal of Political Science</em> XVII (2024): 108&ndash;124.
                    </li>
                    <li>
                        Chatterjee, Souvik. &ldquo;Democratic Conundrum: Introspecting Complexities and Dynamics in
                        Pakistan's Political Landscape.&rdquo; <em>Religion and Policy Journal</em> 1, no. 2 (2023):
                        35&ndash;41.
                    </li>
                    <li>
                        Chatterjee, Souvik, and Subhash Baitha. &ldquo;Mongolia's Strategic Partnership with India: The
                        Third Neighbour Policy and Beyond.&rdquo; <em>Social Inquiry: Journal of Social Science
                        Research</em> 4, no. 1 (2022): 50&ndash;63.
                    </li>
                    <li>
                        Baitha, Subhash, and Souvik Chatterjee. &ldquo;India's Growing Security Architecture in
                        Indo-Pacific: A Case Study of Indo-Mauritius Convergence.&rdquo; <em>Indonesian Journal of
                        International Relations</em> 6, no. 1 (2022): 21&ndash;41.
                    </li>
                    <li>
                        Baitha, Subhash, Rinkal Tyagi, and Souvik Chatterjee. &ldquo;Impacts of COVID-19 on Migrants
                        and Refugees.&rdquo; <em>Journal of Political Issues</em> 4, no. 1 (2022): 42&ndash;49.
                        <a href="https://doi.org/10.33019/jpi.v4i1.76" target="_blank" rel="noopener"
                            class="text_anchore_tag">https://doi.org/10.33019/jpi.v4i1.76</a>.
                    </li>
                    <li>
                        Chatterjee, Souvik, and Subhash Kumar. &ldquo;Mongolia's Assertive and Pragmatic Role in
                        India's Connect Central Asia Policy: Current Trajectory and Future Ahead.&rdquo;
                        <em>Journal of Political Issues</em> 3, no. 1 (2021): 28&ndash;35.
                        <a href="https://doi.org/10.33019/jpi.v3i1.61" target="_blank" rel="noopener"
                            class="text_anchore_tag">https://doi.org/10.33019/jpi.v3i1.61</a>.
                    </li>
                    <li>
                        Chatterjee, Souvik, and Subhash Kumar. &ldquo;Unlocking India's Potentials in Far East Asian
                        Region: Rethinking Indo-Mongolia Ties in the Present Context.&rdquo;
                        <em>Khazanah Sosial</em> 3, no. 3 (2021): 138&ndash;146.
                        <a href="https://doi.org/10.15575/ks.v3i3.12099" target="_blank" rel="noopener"
                            class="text_anchore_tag">https://doi.org/10.15575/ks.v3i3.12099</a>.
                    </li>
                    <li>
                        Debnath, Kunal, and Souvik Chatterjee. &ldquo;Reconsidering the Research Ethics in Social
                        Sciences.&rdquo; <em>Academia Letters</em> (2021): 1&ndash;4.
                        <a href="https://doi.org/10.20935/AL1718" target="_blank" rel="noopener"
                            class="text_anchore_tag">https://doi.org/10.20935/AL1718</a>.
                    </li>
                    <li>
                        Chatterjee, Souvik, and Subhash Baitha. &ldquo;Energy Security in Mongolia: Current Trajectory
                        and Future Prospects.&rdquo; <em>The Indonesian Journal of Social Studies</em> 4, no. 2
                        (2021): 120&ndash;128.
                    </li>
                    <li>
                        Chatterjee, Souvik, and Kunal Debnath. &ldquo;Introspecting the Relation between Ethics and
                        Politics: Key Concerns and Future Ahead.&rdquo; <em>Ebong Prantik</em> 8, no. 17 (2021):
                        700&ndash;708. SSRN:
                        <a href="https://ssrn.com/abstract=3865864" target="_blank" rel="noopener"
                            class="text_anchore_tag">https://ssrn.com/abstract=3865864</a>.
                    </li>
                    <li>
                        Chatterjee, Souvik, and Kunal Debnath. &ldquo;Why State Intervention Is Required for Corporate
                        Social Responsibility? An Indian Experience.&rdquo; <em>Amity Journal of Corporate
                        Governance</em> 4, no. 1 (2019): 28&ndash;42. SSRN:
                        <a href="https://ssrn.com/abstract=4140278" target="_blank" rel="noopener"
                            class="text_anchore_tag">https://ssrn.com/abstract=4140278</a>.
                    </li>
                </ol>

                <h5>National Peer-Reviewed Journal Articles</h5>
                <ol class="ps-3">
                    <li>
                        Chatterjee, Souvik, and Honey Raj. &ldquo;The Rise of Drone Technology and the Changing
                        Trajectory of Modern Warfare.&rdquo; <em>World Focus</em> 44, no. 519 (2023): 87&ndash;92.
                    </li>
                    <li>
                        Chatterjee, Souvik, and Honey Raj. &ldquo;Introspecting the Usefulness of E-Governance in
                        Combating COVID Pandemic in India: A Changing Milieu in Indian Administration.&rdquo;
                        <em>Exposure</em> VII, no. 1 (2021): 33&ndash;42.
                    </li>
                    <li>
                        Chatterjee, Souvik, and Subhash Baitha. &ldquo;INSTC and India's Connect Central Asia Foreign
                        Policy: Geopolitics and Geoeconomics of Major Stakeholders.&rdquo; <em>World Focus</em> 42, no.
                        502 (2021): 69&ndash;74.
                    </li>
                    <li>
                        Debnath, Kunal, and Souvik Chatterjee. &ldquo;Revisiting Political Theory: Beyond Excessive
                        Empiricism and Extreme Normativism.&rdquo; <em>International Journal of Research&ndash;
                        GRANTHAALAYAH</em> 9, no. 3 (2021): 47&ndash;55.
                        <a href="https://doi.org/10.29121/granthaalayah.v9.i3.2021.3743" target="_blank" rel="noopener"
                            class="text_anchore_tag">https://doi.org/10.29121/granthaalayah.v9.i3.2021.3743</a>.
                    </li>
                </ol>

                <h5>Books and Edited Volumes</h5>
                <ol class="ps-3">
                    <li>
                        Debnath, Kunal, and Souvik Chatterjee, eds. <em>Marginalised Groups in India: Historiography,
                        Politics, and Policies</em>. London: Routledge (Taylor &amp; Francis), 2025.
                        <a href="https://doi.org/10.4324/9781003536611" target="_blank" rel="noopener"
                            class="text_anchore_tag">https://doi.org/10.4324/9781003536611</a>.
                        (Scopus listed).
                    </li>
                    <li>
                        Chatterjee, Souvik, Sivramkumar P., and Anup Gurung, eds. <em>Multidisciplinary Research
                        Series 2023</em>. Bengaluru: Himalaya Publication, 2026.
                    </li>
                </ol>

                <h5>International Book Chapters</h5>
                <ol class="ps-3">
                    <li>
                        Chatterjee, Souvik. &ldquo;Democracy and Environmental Justice in India: Assessing the Impact
                        of Environmental Policies on Vulnerable Communities.&rdquo; In <em>Democratisation, Social
                        Justice, and Human Rights: Interrogating India's Experience</em>, edited by K. Debnath and B.
                        C. Mandal. Peter Lang, 2026.
                        <a href="https://doi.org/10.3726/b22897" target="_blank" rel="noopener"
                            class="text_anchore_tag">https://doi.org/10.3726/b22897</a>.
                        (Scopus-indexed publication; Peter Lang).
                    </li>
                    <li>
                        Chatterjee, Souvik, and Honey Raj. &ldquo;Empowering Women and Revitalising Rural Communities:
                        Exploring the Socio-Economic Consequences of Bihar's JEEViKA Programme.&rdquo; In
                        <em>Marginalised Groups in India: Historiography, Politics, and Policies</em>, edited by K.
                        Debnath and S. Chatterjee. Taylor &amp; Francis, 2024.
                    </li>
                    <li>
                        Debnath, Kunal, and Souvik Chatterjee. &ldquo;Ambivalent Effects of Globalisation on
                        Developing Countries.&rdquo; In <em>The Palgrave Handbook of Global Social Change</em>, edited
                        by R. Baikady et al. Palgrave, 2024.
                        <a href="https://doi.org/10.1007/978-3-030-87624-1" target="_blank" rel="noopener"
                            class="text_anchore_tag">https://doi.org/10.1007/978-3-030-87624-1</a>.
                    </li>
                    <li>
                        Debnath, Kunal, and Souvik Chatterjee. &ldquo;Corporate Social Responsibility and Role of the
                        Indian State: A Transition Beyond Corporate Philanthropy.&rdquo; In <em>Corporate Social
                        Responsibility in Developing Countries</em>, edited by S. K. Msosa, S. Mugova, and C. Mlambo.
                        Cham: Springer, 2023.
                        <a href="https://doi.org/10.1007/978-3-031-27512-8_17" target="_blank" rel="noopener"
                            class="text_anchore_tag">https://doi.org/10.1007/978-3-031-27512-8_17</a>.
                        (Scopus indexed).
                    </li>
                    <li>
                        Chatterjee, Souvik. &ldquo;Post-Hegemonic Regionalism and the Politics of Solidarity: Brazil,
                        Cuba, and Mexico in CELAC, ALBA, and MERCOSUR.&rdquo; In <em>South&ndash;South Cooperation and
                        Sustainable Governance: Understanding the Challenges and Unveiling the Prospects</em>, edited
                        by J. Sahoo. Springer Nature. Accepted for publication; forthcoming in a Scopus-indexed volume.
                    </li>
                    <li>
                        Chatterjee, Souvik. &ldquo;Confronting Colonialism: Decolonisation of Knowledge Systems.&rdquo;
                        In <em>Indian Knowledge Systems</em>, edited by J. Sahoo. Springer Nature. Chapter submitted
                        and under review.
                    </li>
                </ol>

                <h5>National Book Chapters</h5>
                <ol class="ps-3">
                    <li>
                        Chatterjee, Souvik. &ldquo;Deepfakes, Social Media, and Voter Registration: Emerging Challenges
                        to Electoral Integrity in India.&rdquo; In <em>Voter Registration and Voter Registers, Volume
                        II: Theory, Awareness, Inclusion and Technology</em>, edited by the Chief Electoral Officer,
                        Jharkhand, 130&ndash;144. Chief Electoral Officer, Jharkhand, 2026.
                    </li>
                    <li>
                        Chatterjee, Souvik. &ldquo;The Role of the Andaman in India's Freedom Movement: A Hegemonic
                        Nationalist Narrative.&rdquo; In <em>India's Freedom Movement and Untold Stories of Andaman and
                        Nicobar Islands</em>, edited by B. Biswas and D. Dey. Variety Books Publishers Distributors,
                        2024.
                    </li>
                    <li>
                        Chatterjee, Souvik. &ldquo;From License Raj to Liberalisation: The Transformative Effect of
                        Economic Reforms on India's Political Economy.&rdquo; In <em>Indian Economy Over Decades</em>,
                        edited by A. Bhat. Mahi Publication Pvt. Ltd., 2024.
                    </li>
                    <li>
                        Chatterjee, Souvik. &ldquo;Challenges of Human Security in Mongolia.&rdquo; In <em>Women
                        Security and Governance</em>, edited by Amrita Banerjee. Delhi: Interdisciplinary Institute of
                        Human Security &amp; Governance, 2022.
                    </li>
                    <li>
                        Chatterjee, Souvik. &ldquo;Changing Dynamics of Centre-State Relations in Indian Politics Amid
                        COVID-19 Pandemic.&rdquo; In <em>India &amp; COVID-19 &ndash; A Multidimensional
                        Perspective</em>, edited by Meenakshi. New Delhi: Ashish Publications, 2021.
                    </li>
                    <li>
                        Chatterjee, Souvik. &ldquo;Changing Dynamics of India-New Zealand Trade Relations.&rdquo; In
                        <em>India's International Relations</em>, edited by Vijay Vrat Arya, Pramod Kumar, and Amit
                        Kumar. Delhi: New Vision Publishers, 2021.
                    </li>
                    <li>
                        Chatterjee, Souvik. &ldquo;Political Empowerment of Women &amp; Indian Politics: Key Concerns
                        &amp; Future Ahead.&rdquo; In <em>Women Empowerment in India</em>, edited by C. B. Bhange, M.
                        Jangir, N. A. Ansari, and M. Baig. Delhi: Bharti Publications, 2021.
                    </li>
                    <li>
                        Chatterjee, Souvik. &ldquo;Revisiting Liberal Notion of Democratic Peace Theory&mdash;Is It a
                        Myth or Reality Aftermath.&rdquo; In <em>Theories of International Politics</em>, edited by C.
                        B. Bhange, A. Kumar, and A. Kumar, 82&ndash;91. New Delhi: Bharti Publications, 2020.
                    </li>
                    <li>
                        Chatterjee, Souvik. &ldquo;Environmental Justice and India's Political Responses.&rdquo; In
                        <em>Indian Politics: Status Quo and the Future Ahead</em>, edited by C. B. Bhange, A. Kumar,
                        and A. Kumar. New Delhi: Swaranjali Publications, 2020.
                    </li>
                    <li>
                        Chatterjee, Souvik. &ldquo;&lsquo;Make in India&rsquo;&mdash;Strengthening the Defence Sector
                        to Become Self-Reliant.&rdquo; In <em>Review of Modi Government Policies Since 2014</em>, edited
                        by Ghuge Sunil Balu and Abhishek Sharma. Uttar Pradesh: Sharp Mind, 2020.
                    </li>
                    <li>
                        Chatterjee, Souvik. &ldquo;Mapping India's Self-Reliance in Defence Sector under Make in India
                        Initiative.&rdquo; In <em>Government Policies Since 2014</em>, edited by Seshadripuram
                        Educational Trust, 2020.
                    </li>
                    <li>
                        Chatterjee, Souvik. &ldquo;Mapping India's Medical Diplomacy amid COVID-19 Pandemic: A
                        Strategic Opportunity for Improving India&ndash;Gulf Cooperation Council (GCC) Relations in the
                        Current Context and Aftermath.&rdquo; In <em>India's Foreign Policy and Contemporary Strategic
                        Challenges</em>. New Delhi: Bharti Publications, 2020.
                    </li>
                    <li>
                        Chatterjee, Souvik. &ldquo;Retrospecting India's Soft Power Diplomacy in Southeast Asia with
                        Special Acknowledgement to Andaman and Nicobar: Opportunities and Prospects.&rdquo; In
                        <em>Soft Power and Public Diplomacy in China and India</em>, edited by B. Bhusan. Delhi: Indu
                        Book Services Pvt. Ltd., 2020.
                    </li>
                    <li>
                        Chatterjee, Souvik. &ldquo;Changing Dynamics of Indian Foreign Policy amidst COVID-19
                        Pandemic.&rdquo; In <em>Coronavirus in India: Implications, Impact &amp; Immediate Actions</em>,
                        edited by D. Maurya. Pune: Eureka, 2020.
                    </li>
                </ol>

                <h5>Book Reviews</h5>
                <ol class="ps-3">
                    <li>
                        Chatterjee, Souvik. &ldquo;Book Review: Frank Dik&ouml;tter, <em>China After Mao: The Rise of a
                        Superpower</em>.&rdquo; <em>China Report</em> 60, no. 2 (2024). Published by SAGE.
                    </li>
                    <li>
                        Chatterjee, Souvik. &ldquo;Book Review: Kunal Debnath, <em>Caste, Marginalisation, and
                        Resistance: The Politics of Identity of the Naths (Yogis) of Bengal and Assam</em>.&rdquo;
                        <em>Contemporary South Asia</em> 33, no. 2 (2024). Published by Taylor &amp; Francis.
                    </li>
                    <li>
                        Chatterjee, Souvik. &ldquo;Lakhan Mehrotra: <em>The Odyssey of a Diplomat: Through the
                        Corridors of Time</em>.&rdquo; <em>Medzin&aacute;rodn&eacute; vz&#357;ahy &ndash; Slovak Journal
                        of International Relations</em> 21, no. 2 (2023): 186&ndash;190.
                        <a href="https://doi.org/10.53465/SJIR.1339-2751.2023.2.186-19" target="_blank" rel="noopener"
                            class="text_anchore_tag">https://doi.org/10.53465/SJIR.1339-2751.2023.2.186-19</a>.
                    </li>
                </ol>
            </div>
            <!-- AWARDS & FELLOWSHIPS -->
            <div class="section-card">
                <div class="section-header">
                    <img src="{{ asset('/assets/images/faculty/inner/awards.svg') }}" alt="Introduction icon"
                        class="header-icon">
                    <h4 class="section-title">Awards &amp; Fellowships</h4>
                </div>
                <ul>
                    <li>
                        <strong>University Grants Commission (UGC) &ndash; National Eligibility Test Junior Research
                        Fellowship (NET-JRF)</strong> in Political Science, 2018.
                    </li>
                    <li>
                        <strong>Indian Council of Social Science Research (ICSSR) Travel Grant</strong> for a field
                        visit to Mongolia, 2022.
                    </li>
                    <li>
                        <strong>Best Research Paper Award</strong> for &ldquo;The Challenges of Human Security in
                        Mongolia,&rdquo; IIHSG International Conference, 23&ndash;25 February 2022.
                    </li>
                    <li>
                        <strong>Best Research Paper Award</strong> for &ldquo;Mongolia's Democratic Transition: A
                        Strange Case of a Troubled Democracy in the 21st Century,&rdquo; 5th Annual International
                        Conference on Democracy &amp; Populist Discourse in the 21st Century, 10 September 2022.
                    </li>
                    <li>
                        <strong>Gold Medalist</strong>, Master of Arts in Political Science, Kazi Nazrul University
                        (CGPA 7.58).
                    </li>
                    <li>
                        Third place, District-level Youth Parliament Quiz Competition, Department of Parliamentary
                        Affairs, Government of West Bengal.
                    </li>
                    <li>
                        Certificate awarded by the Indian Centre for Wildlife and Environment Studies in South Asia
                        Region.
                    </li>
                    <li>
                        Participated in the District-level Youth Parliament Competition, Department of Parliamentary
                        Affairs, Government of West Bengal.
                    </li>
                </ul>
            </div>
            <!-- PROFESSIONAL LEADERSHIP -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="section-card">
                        <div class="section-header">
                            <img src="{{ asset('/assets/images/faculty/inner/achievement.png') }}"
                                alt="Introduction icon" class="header-icon">
                            <h4 class="section-title">Administrative &amp; Academic Leadership</h4>
                        </div>
                        <ul>
                            <li>
                                <strong>Assistant Director, Student Affairs</strong>, SRM University Sikkim, Gangtok,
                                India (March 2026&ndash;June 2026).
                            </li>
                            <li>
                                <strong>Research and Development Cell Coordinator, Social Sciences</strong>, SRM
                                University Sikkim, Gangtok, India (December 2024&ndash;June 2026).
                            </li>
                            <li>
                                <strong>Political Science Programme Coordinator</strong>, Department of Social Sciences,
                                SRM University Sikkim, Gangtok, India (2024&ndash;2026).
                            </li>
                            <li>
                                <strong>NAAC Criteria I Coordinator</strong>, Amity Institute of Liberal Arts, Amity
                                University Mumbai (July 2023&ndash;October 2024).
                            </li>
                            <li>
                                <strong>University Minor Track Course Coordinator</strong>, Amity University Mumbai
                                (July 2023&ndash;October 2024).
                            </li>
                            <li>
                                <strong>Academic Coordinator</strong>, Amity Institute of Liberal Arts, Amity University
                                Mumbai (July 2023&ndash;October 2024).
                            </li>
                            <li>
                                <strong>Graduate Mentor</strong>, Department of International Relations, Central
                                University of Jharkhand, Ranchi (2020&ndash;2021).
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="section-card">
                        <div class="section-header">
                            <img src="{{ asset('/assets/images/faculty/inner/achievement.png') }}"
                                alt="Introduction icon" class="header-icon">
                            <h4 class="section-title">Professional Membership</h4>
                        </div>
                        <ul>
                            <li>
                                <strong>Midwest Political Science Association, USA</strong> &mdash; Developing Nations
                                Digital Membership; awarded 21 October 2024 and valid through 30 November 2026
                                (consecutively).
                            </li>
                        </ul>
                        <h5 class="mt-3">Journal Peer Review</h5>
                        <p>
                            Peer-reviewed manuscripts for international journals, including Scopus- and Web of
                            Science-indexed publications, for <em>Alternatives</em> (SAGE); <em>South Asia: Journal of
                            South Asian Studies</em> (Taylor &amp; Francis); <em>The Social Science Journal</em>
                            (Taylor &amp; Francis); <em>Hasanuddin Journal of International Affairs</em>; and
                            <em>Stosunki Mi&#281;dzynarodowe &ndash; International Relations</em> (University of
                            Warsaw, in collaboration with Taylor &amp; Francis).
                        </p>
                        <h5 class="mt-3">Languages</h5>
                        <p>English; Bengali (mother tongue); Hindi.</p>
                    </div>
                </div>
            </div>
            <!-- CONFERENCE PRESENTATIONS -->
            <div class="section-card">
                <div class="section-header">
                    <img src="{{ asset('/assets/images/faculty/inner/achievement.png') }}" alt="Introduction icon"
                        class="header-icon">
                    <h4 class="section-title">Selected Conference Presentations &amp; Invited Lectures</h4>
                </div>
                <ul>
                    <li>
                        &ldquo;India's Act East Policy: Where Does Mongolia Stand?&rdquo; National Seminar on Bridging
                        Borders, Building Bridges: Exploring Connections between North East India and South East Asia,
                        Maulana Abul Kalam Azad Institute of Asian Studies (MAKAIAS), Kolkata, and Assam University,
                        Silchar, 12&ndash;13 March 2025.
                    </li>
                    <li>
                        &ldquo;The Changing Pattern of Pastoral and Nomadic Life in Mongolia after the 1990s: A
                        Critical Appraisal,&rdquo; International Seminar on Revisiting Janjatiya Gaurav: A Legacy of
                        Language, Culture and Civilization, Central University of Jharkhand, Ranchi, 14&ndash;16
                        November 2022.
                    </li>
                    <li>
                        &ldquo;South Korea's New Southern Policy and Its Implications for the World's Largest
                        Democracy: Evidence from India,&rdquo; International Seminar on India&ndash;South Korea Ties:
                        Exploring Linkages through History, Values and Interest, Researcher Association for the Study
                        of Korea and Jamia Millia Islamia University, New Delhi, 11&ndash;12 November 2022.
                    </li>
                    <li>
                        &ldquo;India's Vaccine Diplomacy as a Soft Power in Mongolia,&rdquo; ICSSR-sponsored National
                        Seminar, Bharat@75: Social, Economic, Political and Cultural Dimensions, Central University of
                        Haryana, 9&ndash;10 September 2022.
                    </li>
                    <li>
                        &ldquo;Mongolia's Democratic Transition: A Strange Case of a Troubled Democracy in the 21st
                        Century,&rdquo; 5th Annual International Conference on Democracy &amp; Populist Discourse in the
                        21st Century, Bengal Institute of Political Studies and Kanchrapara College, West Bengal, 10
                        September 2022.
                    </li>
                    <li>
                        Invited lecture: &ldquo;The Changing Dynamics of Indo-Mongolian Relations: Transition from
                        Spiritual Neighbours to Third Neighbours,&rdquo; Department of Political Science, Kazi Nazrul
                        University, Asansol, West Bengal, 21 July 2022.
                    </li>
                    <li>
                        &ldquo;From Spiritual Neighbours to Strategic Ally: India&ndash;Mongolia Relations in the
                        21st Century,&rdquo; International Seminar on The Great Power Politics &amp; the Direction of
                        India's Foreign Policy, Sidhu-Kanho-Birsha University, Purulia, West Bengal, 9 July 2022.
                    </li>
                    <li>
                        &ldquo;The Role of Andaman in India's Freedom Movement: A Hegemonic Nationalist
                        Narrative,&rdquo; ICSSR-sponsored National Seminar on India's Freedom Movement &amp; Untold
                        Stories of A &amp; N Islands, Central University of Jharkhand, 28&ndash;29 April 2022.
                    </li>
                    <li>
                        &ldquo;The Challenges of Human Security in Mongolia,&rdquo; IIHSG International Conference,
                        in collaboration with the Centre for Conflict Studies, Middlebury Institute of International
                        Studies; Security Women, UK; University of Chittagong; Central University of Jharkhand; and
                        Himachal Pradesh University, 23&ndash;25 February 2022.
                    </li>
                    <li>
                        &ldquo;Unlocking India's Potential in Far East Asian Region: Rethinking India&ndash;Mongolia
                        Ties in the Present Context,&rdquo; ICSSR- and ICWA-sponsored International Conference on New
                        India: Regional Concerns and Global Ambitions, Fakir Mohan University, Odisha, 13&ndash;14
                        February 2019.
                    </li>
                    <li>
                        &ldquo;Corporate Governance, Corporate Social Responsibility and Role of the State,&rdquo;
                        ICSSR-sponsored National Seminar on Envisioning India in the Future World Order, West Bengal
                        Political Science Association, 30&ndash;31 March 2019.
                    </li>
                </ul>
            </div>
            <!-- ACADEMIC DEVELOPMENT -->
            <div class="section-card">
                <div class="section-header">
                    <img src="{{ asset('/assets/images/faculty/inner/cource.svg') }}" alt="Introduction icon"
                        class="header-icon">
                    <h4 class="section-title">Academic Development &amp; Workshops</h4>
                </div>
                <ul>
                    <li>
                        Seven-day Online Workshop, &ldquo;Research Writing Skill Enhancement,&rdquo; virtual mode, 21
                        October 2026.
                    </li>
                    <li>
                        Six-day Workshop, &ldquo;Social Science Research Methodology &amp; Writing Skills,&rdquo;
                        organised online by the Chancellor's Office, Bihar Lok Bhavan, and the Department of Higher
                        Education, Government of Bihar, in collaboration with ICSSR, New Delhi, 12 September 2026.
                    </li>
                    <li>
                        One-day Workshop, &ldquo;Using AI Tools in Academic Research,&rdquo; organised by Skill
                        Activate Online, 8 August 2026.
                    </li>
                    <li>
                        ORCID GPF 2024-supported webinar, &ldquo;Enhancing Research Visibility and the Use of
                        ORCID,&rdquo; jointly organised by the Research and Development Cell, SRM University Sikkim,
                        and Central University of Himachal Pradesh, 18 March 2026.
                    </li>
                    <li>
                        UGC-sponsored Refresher Course under the Malaviya Mission Teacher Training Programme,
                        Jadavpur University, Kolkata, 6&ndash;18 January 2025.
                    </li>
                    <li>
                        NEP 2020 Orientation and Sensitisation Programme under the Malaviya Mission Teacher Training
                        Programme, Dr. Babasaheb Ambedkar Marathwada University, 8&ndash;20 April 2024.
                    </li>
                    <li>
                        One-day Workshop on Research Methodology (RM-2024), Arni School of Basic Sciences &amp;
                        Biotechnology, 13 April 2024.
                    </li>
                    <li>
                        Ten-day Online Capacity Development Programme on Research Methodology&mdash;Recent Trends,
                        IQAC and Research Cell, Akbar Peerbhoy College of Commerce and Economics, 2&ndash;13 March
                        2024.
                    </li>
                    <li>
                        Faculty Development Programme on Advanced Tools &amp; Techniques for Research Methodology,
                        World Innovators University and Research Foundation of India, 26 February&ndash;7 March 2024.
                    </li>
                    <li>
                        Five-day Faculty Development Programme on Personal Wellness &amp; Work-Life Balance, SS Jain,
                        13&ndash;17 May 2024.
                    </li>
                    <li>
                        Faculty Development Programme on Leadership Conclave, Amity University Mumbai, 3&ndash;9
                        October 2023.
                    </li>
                    <li>
                        Research Methodology Workshop, Central Library, B.B. College, Asansol, 13&ndash;15 September
                        2020.
                    </li>
                    <li>
                        National E-Workshop, Jamia Millia Islamia University, supported by the Commission for
                        Scientific and Technical Terminology, Ministry of Human Resource Development, Government of
                        India, 28&ndash;29 August 2020.
                    </li>
                    <li>
                        National-level Research Methodology Workshop, Department of Economics, Ramakrishna Mission
                        Vivekananda College, Chennai, 19 August 2020.
                    </li>
                    <li>
                        National-level Faculty Development Programme, Department of Commerce and IQAC,
                        Quaid-e-Millath College for Men, University of Madras, 24&ndash;25 July 2020.
                    </li>
                    <li>
                        National Web Research Methodology Workshop, Madhyanchal Sociological Society, Rewa
                        University, 4&ndash;10 July 2020.
                    </li>
                    <li>
                        ICSSR-sponsored Research Methodology Workshop, Kalinga Institute of Social Sciences, Odisha,
                        17&ndash;27 February 2020.
                    </li>
                    <li>
                        Faculty Development Programme under the Pandit Madan Mohan Malaviya National Mission on
                        Teachers and Teaching, Dr Shyama Prasad Mukherjee University, Ranchi, 27 January&ndash;2
                        February 2020.
                    </li>
                    <li>
                        SPSS Data Analysis Workshop, Centre for Study of Society and Politics, Kanpur, 14&ndash;17
                        January 2020.
                    </li>
                    <li>
                        National Workshop on Green Environment, B.B. College, Asansol, 21 December 2019.
                    </li>
                    <li>
                        Additional participation: more than 50 international, national, and state seminars and
                        webinars.
                    </li>
                </ul>
            </div>
        </div>
    </section>
    <!-- Details section End -->
    <!-- Inner section ends  -->
</main>
@include('footer')
