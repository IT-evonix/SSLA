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
                    <h1 class="inner__red_heading">Applied Environmental and Sustainability Science</h1>
                    @include('layout.course-nav', ['variant' => 'prevnext'])
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="new_course_listing_mainbox">
                        <div class="new_course_listing_para">
                            <p>
                                Applied Environmental and Sustainability Science is a multidisciplinary field that
                                examines interactions between natural systems, human societies, technology, and
                                development. The curriculum equips students with conceptual, analytical, and technical
                                skills to understand environmental change, sustainability challenges, and resource
                                governance at multiple scales. Students will study ten major papers covering earth
                                systems, climate and water systems, sustainable development, emerging green technology
                                and planning, environmental justice, and environmental law and policy alongside hands-on
                                training in data analytics, laboratory measurements, GIS, remote sensing. Emphasis is
                                placed on resource management, environmental impact assessment, ESG frameworks, urban
                                planning, and business sustainability. Integrating science with social and economic
                                perspectives, the programme prepares graduates for real-world environmental
                                problem-solving.
                            </p>
                        </div>
                        <div class="subject_listing_mainbox">

                            <!-- Environment, Development, and Sustainability: Issues and Ideas -->
                            <div class="subject_listing">
                                <div class="subject_listing_heading">Environment, Development, and Sustainability:
                                    Issues and Ideas</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            This course introduces students to key ideas, debates, and issues at the
                                            intersection of environment, development, and sustainability. It traces the
                                            historical evolution and philosophical foundations of environmental studies
                                            while engaging with concepts such as ecology, environmental ethics, social
                                            and political ecology, and just transition. Students develop an
                                            understanding of sustainable development through frameworks like the SDGs,
                                            planetary boundaries, and the triple bottom line. The course also examines
                                            Earth’s physical systems and issues of environmental justice. Through
                                            discussions, case studies, and environmental modelling, students gain an
                                            integrated and multidisciplinary perspective on contemporary environmental
                                            challenges.
                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/Environment-1.svg') }}"
                                            alt="Courses icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <!-- Fundamentals of Water Science and Water Resource Management -->
                            <div class="subject_listing">
                                <div class="subject_listing_heading">Fundamentals of Water Science and Water Resource
                                    Management</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            The course 'Fundamentals of Water Science and Water Resource Management'
                                            (THM6140) explores the science and management of water in regional and
                                            global contexts. It examines surface hydrology, riverine systems, and
                                            groundwater sustainability, highlighting socio-economic and political
                                            dimensions. Students analyze water policies like Mission Namami Ganga and
                                            Nal se Jal Yojana and study conservation techniques such as rainwater
                                            harvesting, groundwater recharge, and watershed management. The course
                                            integrates hydrology, economics, and policy, encouraging critical thinking
                                            through interactive discussions, multimedia resources, debates, and
                                            evaluations. By the end, students gain a comprehensive understanding of
                                            sustainable water management strategies and South Asia’s water challenges.
                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/Environment-2.svg') }}"
                                            alt="Courses icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <!-- Climate Change: Science, Impact and Action -->
                            <div class="subject_listing">
                                <div class="subject_listing_heading">Climate Change: Science, Impact and Action</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            The course 'Climate Change: Science, Impact and Action' provides an in-depth
                                            understanding of climate science, its causes, and its impacts on ecosystems
                                            and economies. Students learn to analyze climate risks, identify vulnerable
                                            regions, and explore adaptation and mitigation strategies. The course
                                            emphasizes hands-on climate modelling using tools like R and ArcGIS,
                                            alongside Nature-Based Solutions such as coastal protection, urban heat
                                            mitigation, and watershed management. It also integrates Indigenous
                                            knowledge and technoscientific approaches like carbon capture and renewable
                                            energy. Through interactive discussions, case studies, and debates, students
                                            develop skills to assess climate vulnerability and design effective,
                                            sustainable climate action strategies.'
                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/Environment-3.svg') }}"
                                            alt="Courses icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <!-- Environmental Data Analytics and Laboratory Measurements -->
                            <div class="subject_listing">
                                <div class="subject_listing_heading">Environmental Data Analytics and Laboratory
                                    Measurements (Water, Air, and Soil Testing Laboratory)</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            The course 'Environmental Data Analytics and Laboratory Measurements'
                                            provides hands-on experience in analyzing environmental data and conducting
                                            laboratory tests on water, soil, and air. Students learn statistical
                                            techniques, including correlation, regression, and time series analysis, to
                                            explore relationships between environmental variables. The course covers
                                            physico-chemical analyses of soil and water, ambient air quality assessment,
                                            and interpretation of meteorological data. Through interactive lectures,
                                            demonstrations, and use of advanced software, students gain practical skills
                                            to measure, analyze, and interpret environmental parameters, enabling them
                                            to address real-world environmental issues and make data-driven decisions
                                            for sustainable management of natural resources.
                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/Environment-4.svg') }}"
                                            alt="Courses icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <!-- Environmental Sustainability for Business -->
                            <div class="subject_listing">
                                <div class="subject_listing_heading">Environmental Sustainability for Business</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            This 'Environmental Sustainability for Business' course equips students with
                                            the knowledge and skills to integrate environmental sustainability into
                                            business practices. It covers Environmental Impact Assessment (EIA)
                                            processes, legal and regulatory frameworks, and Environmental, Social, and
                                            Governance (ESG) principles, emphasizing their significance for industry
                                            compliance and strategy. Students explore sector-specific sustainability
                                            approaches, emerging technologies, and best practices in manufacturing,
                                            agriculture, and construction. The course also examines urban environmental
                                            planning and management tools, fostering sustainable development in
                                            industrial and urban contexts. Through interactive lectures, case studies,
                                            group discussions, and debates, learners develop practical and analytical
                                            skills to address environmental challenges in contemporary business
                                            settings.
                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/Environment-5.svg') }}"
                                            alt="Courses icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <!-- Mapping Environmental Change through Technology -->
                            <div class="subject_listing">
                                <div class="subject_listing_heading">Mapping Environmental Change through Technology (RS
                                    and GIS)</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            This 'Mapping Environmental Change through Technology (RS and GIS)' course
                                            introduces students to mapping environmental changes using Remote Sensing
                                            (RS) and Geographic Information Systems (GIS). Students learn the
                                            fundamentals of GIS, including spatial data models, cartography, and digital
                                            terrain analysis, while gaining practical skills in managing, classifying,
                                            and analyzing spatial data. The course emphasizes applications in urban
                                            planning, land use and land cover change detection, disaster management, and
                                            climate monitoring. Hands-on training with state-of-the-art software allows
                                            students to connect theory with practice. Through interactive lectures,
                                            demonstrations, and project-based exercises, learners develop the ability to
                                            interpret, visualize, and make informed decisions regarding
                                            socio-environmental landscapes.
                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/Environment-6.svg') }}"
                                            alt="Courses icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <!-- Comprehensive Understanding of Environmental Toxicology -->
                            <div class="subject_listing">
                                <div class="subject_listing_heading">Comprehensive Understanding of Environmental
                                    Toxicology: Air, Water, and Soil Pollution</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            This 'Comprehensive Understanding of Environmental Toxicology: Air, Water,
                                            and Soil Pollution' course provides a comprehensive understanding of
                                            environmental toxicology with a focus on air, water, and soil pollution. It
                                            examines the historical evolution of pollution, sources and pathways of
                                            contaminants, and their ecological and human health impacts. Students engage
                                            with concepts of pollution risk assessment, exposure analysis, and
                                            regulatory frameworks to link scientific evidence with public health policy.
                                            Through the study of monitoring techniques, mitigation strategies, and
                                            real-world case studies, the course equips learners with analytical tools to
                                            assess environmental risks and contribute to sustainable pollution
                                            management and decision-making.
                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/Environment-7.svg') }}"
                                            alt="Courses icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <!-- Environmental and Energy Economics -->
                            <div class="subject_listing">
                                <div class="subject_listing_heading">Environmental and Energy Economics: Policy and
                                    Governance</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            This 'Environmental and Energy Economics: Policy and Governanceconomics:
                                            Policy and Governance' course introduces students to environmental and
                                            energy economics with a focus on policy and governance. It builds
                                            foundational concepts such as Malthusianism, market failures, and
                                            externalities to analyze environmental challenges. Students learn valuation
                                            techniques, cost–benefit analysis, and economic tools to assess
                                            environmental goods and energy systems. The course examines energy markets,
                                            climate change economics, and national and international environmental
                                            policies through a Global South–Global North lens. Using real-world case
                                            studies and interactive discussions, students apply economic principles to
                                            evaluate policy outcomes and propose sustainable solutions.
                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/Environment-8.svg') }}"
                                            alt="Courses icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <!-- Designing Green Infrastructure and Sustainable Habitat -->
                            <div class="subject_listing">
                                <div class="subject_listing_heading">Designing Green Infrastructure and Sustainable
                                    Habitat</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            This 'Designing Green Infrastructure and Sustainable Habitat' course
                                            explores the principles and practices of designing green infrastructure and
                                            sustainable habitats in urban contexts. It examines ecological foundations,
                                            planning debates, and design strategies that integrate nature into cities to
                                            enhance socio-environmental sustainability. Students engage with concepts
                                            such as green transport, sustainable housing, urban forestry, and landscape
                                            ecology, alongside policy frameworks and community participation. Through
                                            case studies, discussions, and applied learning, the course develops an
                                            understanding of how green infrastructure supports resilience, climate
                                            adaptation, disaster risk reduction, and improved urban quality of life.
                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/Environment-9.svg') }}"
                                            alt="Courses icon" class="img-fluid">
                                    </div>
                                </div>
                            </div>

                            <!-- Everyday Environmental Issues and Applied Solutions -->
                            <div class="subject_listing">
                                <div class="subject_listing_heading">Everyday Environmental Issues and Applied Solutions
                                </div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">
                                            This 'Everyday Environmental Issues and Applied Solution' scourse examines
                                            everyday environmental challenges and practical solutions through an
                                            applied, multidisciplinary approach. It introduces environmental
                                            entrepreneurship, conservation strategies, and ecosystem service evaluation
                                            to address real-world sustainability issues. Students analyze circular
                                            economy models, waste management systems, and government regulations such as
                                            extended producer responsibility. The course also explores behavioral nudge
                                            theory to promote pro-environmental choices in energy, water, and waste
                                            practices. Through case studies, field visits, discussions, and applied
                                            assessments, students develop problem-solving skills and an informed
                                            understanding of sustainable practices for environmental stewardship.
                                        </p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/Environment-10.svg') }}"
                                            alt="Courses icon" class="img-fluid">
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