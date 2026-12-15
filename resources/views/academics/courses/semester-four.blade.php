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
                    <h1 class="inner__red_heading">Semester Four</h1>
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
                                <div class="subject_listing_heading">Quantitative Reasoning 2: Finance</div>
                                <div class="subject_listing_content_box">
                                    <div class="subject_listing_content">
                                        <p class="m-0">Quantitative Reasoning 2: Finance introduces students to the
                                            logic of financial decision-making through everyday life. While rooted in
                                            the language of finance, the course is oriented toward personal financial
                                            thinking rather than corporate balance sheets. It helps students understand
                                            how money behaves over time and how individuals can make better choices
                                            about saving, spending, borrowing, and investing.
                                            Beginning with the nature and objectives of financial management, the course
                                            builds an intuitive understanding of risk and return, opportunity cost, and
                                            trade-offs. Students learn to evaluate real-life choices using the time
                                            value of money, compounding and discounting, and simple growth models. Tools
                                            such as present value, future value, and capital budgeting are taught as
                                            ways to reason about education loans, EMIs, long-term savings, and financial
                                            goals.
                                            Concepts like sources of finance, cost of capital, and leverage are
                                            translated into personal contexts, while working capital is reframed as
                                            budgeting and cash-flow management for individuals and households.
                                            By the end of the course, students gain numerical confidence and a practical
                                            framework for financial thinking. More than a finance paper, it functions as
                                            a life skill, enabling students to manage their own money with clarity and
                                            foresight.</p>
                                    </div>
                                    <div class="subject_listing_icon">
                                        <img src="{{ asset('assets/images/academics/icons/semester-four-1.svg') }}"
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