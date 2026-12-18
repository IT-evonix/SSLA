@include('header')
<style>
/* Students page - Clubs tab (page specific, scoped to .students_page) */
.students_page .stc-section-header {
    margin-bottom: 20px;
}

.students_page .stc-overview-row {
    margin-bottom: 0;
}

.students_page .stc-overview p {
    margin: 0 0 16px;
}

.students_page .stc-overview p:last-child {
    margin-bottom: 0;
}

.students_page .stc_entries_mainbox {
    margin: 40px 0 0 0;
}

.students_page .stc_entry_listing {
    display: grid;
    grid-template-columns: 0.5fr 1fr;
    gap: 40px;
    padding: 40px 0;
    border-bottom: 1px solid #dedede;
}

.students_page .stc_entry_listing:first-child {
    padding: 10px 0 40px 0;
}

.students_page .stc_entry_listing:last-child {
    padding: 40px 0 0 0;
    border-bottom: 0;
}

.students_page .stc_entry_heading {
    font-size: 30px;
    line-height: normal;
    margin: 0 0 20px 0;
    font-family: 'Roboto-Black';
}


.students_page .stc_entry_right {
    position: relative;
}

.students_page .stc_entry_content {
    overflow: hidden;
    max-height: 320px;
    margin: 0;
    transition: max-height 0.4s ease;
}

.students_page .stc_entry_right.expanded .stc_entry_content {
    max-height: none;
}

.students_page .stc_entry_toggle {
    background: none;
    border: none;
    padding: 0;
    margin: 20px 0 0 0;
    color: var(--color-green);
    font-family: var(--font-medium);
    cursor: pointer;
    transition: color 0.3s ease;
}

.students_page .stc_entry_toggle:hover {
    color: var(--color-red);
}

.students_page .stc_entry_content h4 {
    color: #EC3536;
    margin: 0 0 12px 0;
    font-size: 20px;
    font-family: 'Roboto-Medium';
}

.students_page .stc_entry_content .objective {
    margin: 0;
}

.students_page .stc_entry_content .objective p {
    margin: 0 0 15px;
}

.students_page .stc_entry_content .objective p:last-child {
    margin-bottom: 0;
}

.students_page .stc_proceedings_grid {
    display: flex;
    flex-direction: column;
    gap: 30px;
    align-items: stretch;
    margin: 0;
}

.students_page .stc_proceedings_grid > * {
    width: 100%;
}

.students_page .stc_proceedings_image {
    margin: 0;
}

.students_page .stc_proceedings_image img {
    width: 100%;
    height: auto;
    display: block;
    border-radius: 12px;
    object-fit: cover;
}

@media (max-width: 991.98px) {
    .students_page .stc_entry_listing {
        grid-template-columns: 1fr;
        gap: 20px;
        padding: 30px 0;
    }

    .students_page .stc_entry_listing:first-child {
        padding: 0 0 30px 0;
    }

    .students_page .stc_entry_heading {
        font-size: 25px;
        margin: 0 0 15px 0;
    }

}

@media (max-width: 767.98px) {
    .students_page .stc_entry_heading {
        font-size: 20px;
        margin: 0 0 10px 0;
    }


    .students_page .stc_entry_toggle {
        font-size: 14px;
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
<main class="staff_main research-main-sec students_page">
    <!-- Inner section start -->
    <section class="inner_section">
        <div class="container">
            <div class="inner_tab_mainbox">
                <div class="inner_tab_box">
                    <ul class="nav nav-pills" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" id="contact-tab-1" data-bs-toggle="pill"
                                data-bs-target="#contact-fist-tab" type="button" role="tab"
                                aria-controls="contact-fist-tab" aria-selected="true">Students Council</a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" id="contact-tab-2" data-bs-toggle="pill"
                                data-bs-target="#contact-second-tab" type="button" role="tab"
                                aria-controls="contact-second-tab" aria-selected="false">Clubs</a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" id="contact-tab-4" data-bs-toggle="pill"
                                data-bs-target="#contact-fourth-tab" type="button" role="tab"
                                aria-controls="contact-fourth-tab" aria-selected="false">Cells</a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" id="contact-tab-3" data-bs-toggle="pill"
                                data-bs-target="#contact-third-tab" type="button" role="tab"
                                aria-controls="contact-third-tab" aria-selected="false">Student-Led Publications</a>
                        </li>
                    </ul>
                </div>
                <div class="inner_tab_content">
                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="contact-fist-tab" role="tabpanel"
                            aria-labelledby="contact-tab-1" tabindex="0">
                            <div class="staff_main student-council p-0">
                                <h2 class="inner__subheading">Students Council</h2>
                                <div class="">
                                    <p>
                                        The Students’ Council serves as a bridge between students and the institution, fostering dialogue, representing student interests, and supporting a vibrant campus life through student engagement.
                                    </p>
                                    <p>
                                        The student body is made up of all SSLA students across the four batches. This body is responsible for electing the Students’ Council President each year. Additionally, each Batch is responsible for electing their Batch Representative each year. The student body is encouraged to be a part of initiatives brought to them through various bodies within the institute and is welcome to start their initiatives within SSLA.  There are 13 positions that form the Students’ Council. Of these, five members are elected by the student body and form the Core Committee. These are the Batch Representatives (one from each batch) and the Student Body President.
                                    </p>
                                    <p>
                                        The Core Committee comprises seven members to perform various functions and form the Students’ Assembly. These are the Campus Officer, Cultural Officer, Events Coordinator, Grievance Officer, Hostel Representative, Sports Coordinator, and the Secretary. The 8th position is dedicated to Mental Health Champions. Multiple students from each batch can serve as Mental Health Champions, and they are selected through a thorough vetting process conducted by SIU and the SPA. All members of the Students’ Council, except the Secretary and the Mental Health Champions, are voting members.  The Campus Officer, Cultural Officer, Events Coordinator, Grievance Officer, and Sports Coordinator are permitted to recruit additional students to complete their duties. These students will be selected after an application and interview process by the concerned Council member. 
                                    </p>
                                    <p>
                                        The Students’ Council will regularly communicate with the student body about developments at SSLA, note student concerns/suggestions, and help moderate the smooth functioning of SSLA events. Open Door Meetings are held by the Students’ Council weekly and are open to the student body as a forum to voice their opinions on matters that concern them.
                                    </p>
                                    <div class="new_student_councile_mailbox">
                                        <div class="new_student_councile_mailbox_left">
                                            <svg width="40" height="40" x="0" y="0" viewBox="0 0 512 512"><circle r="256" cx="256" cy="256" fill="#ffffff" shape="circle" transform="matrix(0.8,0,0,0.8,51.19999999999999,51.19999999999999)"></circle><g transform="matrix(1,0,0,1,0,0)"><path fill-rule="evenodd" d="M256 512C114.841 512 0 397.159 0 256S114.841 0 256 0s256 114.841 256 256-114.841 256-256 256m132.758-166.069a5.73 5.73 0 0 0 5.725-5.725V179.489l-130.25 103.432c-2.41 1.915-5.323 2.872-8.234 2.872s-5.823-.958-8.234-2.872L117.516 179.489v160.717a5.73 5.73 0 0 0 5.725 5.725zm-19.96-179.862L256 255.644l-112.799-89.575zm52.168 5.725v168.414c0 17.759-14.449 32.208-32.208 32.208H123.241c-17.76 0-32.207-14.449-32.207-32.208V171.794c0-17.759 14.448-32.207 32.207-32.207h265.517c17.759-.001 32.208 14.448 32.208 32.207" clip-rule="evenodd" fill="#007382" opacity="1" data-original="#000000" class=""></path></g></svg>
                                        </div>
                                        <div class="new_student_councile_mailbox_right">
                                            <div class="new_student_councile_mailbox_right_head">Students may reach out to the council via the group email</div>
                                            <a href="mailto:studentcouncil@ssla.edu.in" class="text_anchore_tag">studentcouncil@ssla.edu.in</a>
                                        </div>
                                    </div>
                                    <div class="new_student_council_img_box">
                                        <img src="{{ asset('assets/images/community/students council.webp') }}" alt="student_council"
                                            class="img-fluid student_council_img ">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="contact-second-tab" role="tabpanel"
                            aria-labelledby="contact-tab-2" tabindex="0">
                            <div class="stc-clubs-modern">
                                <div class="container">
                                    <!-- Header -->
                                    <div class="row stc-section-header">
                                        <div class="col-lg-12 text-center">
                                            <h2 class="inner__subheading">Clubs</h2>
                                        </div>
                                    </div>
                                    <!-- Content -->
                                    <div class="row stc-overview-row">
                                        <div class="col-lg-12">
                                            <div class="stc-overview" data-aos="fade-up">
                                                <p>
                                                    Student Clubs are voluntary organisations established within the SSLA community around shared interests, passions, and activities. They provide opportunities for students to collaborate, build leadership skills, pursue creative and intellectual interests, and contribute to the vibrant campus culture.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="stc_entries_mainbox">
                                <div class="stc_entry_listing" data-aos="fade-up">
                                    <div class="stc_entry_left">
                                        <h3 class="stc_entry_heading">Art Club</h3>
                                    </div>
                                    <div class="stc_entry_right">
                                        <div class="stc_entry_content">
                                            <div class="stc_proceedings_grid">
                                                <div class="objective">
                                                    <p>Any event at SSLA is incomplete without the extravagance put up by the Art Club. The white of the walls, after all, seems prettier with the hues of the rainbow, mixed and matched.</p>
                                                    <p>Art is an integral part and an unspoken essence of the college. The term Liberal Arts itself holds true to the identity of this stream. The Art Club tries to enhance the ideas of students who harbour this passion, to colour the world from the bleakness. In print or on paper, on walls or on faces, the Art Club can be seen working its way tirelessly through all activities at SSLA and continues to spread happiness.</p>
                                                </div>

                                                <div class="stc_proceedings_image">
                                                    <img src="{{ asset('/assets/images/community/artclub.webp') }}" alt="Art Club" class="img-fluid">
                                                </div>
                                            </div>
                                        </div>
                                        <button class="stc_entry_toggle" type="button">Read More</button>
                                    </div>
                                </div>
                                <div class="stc_entry_listing" data-aos="fade-up">
                                    <div class="stc_entry_left">
                                        <h3 class="stc_entry_heading">Comedy Club</h3>
                                    </div>
                                    <div class="stc_entry_right">
                                        <div class="stc_entry_content">
                                            <div class="stc_proceedings_grid">
                                                <div class="objective">
                                                    <p>The Comedy Club is a community unique among generic college clubs. The main objective is to share a few laughs and have fun. Whether it be through stand-up comedy, improv games, roasts, short comedy sketches, or even a meme page, it is basically for everyone who loves to laugh or make people laugh. It’s not necessary to be a performer; you could just be a supportive audience to cheer up your monotonous routine! Anyone can come up, perform some good material, and leave feeling happier and comically satisfied.</p>
                                                </div>

                                                <div class="stc_proceedings_image">
                                                    <img src="{{ asset('/assets/images/community/comedy_club.webp') }}" alt="Comedy Club" class="img-fluid">
                                                </div>
                                                <div class="objective">
                                                    <p>Head: Kavisha Suna</p>
                                                    <p>Secretary: Sakshi Rawat</p>
                                                </div>
                                            </div>
                                        </div>
                                        <button class="stc_entry_toggle" type="button">Read More</button>
                                    </div>
                                </div>
                                <div class="stc_entry_listing" data-aos="fade-up">
                                    <div class="stc_entry_left">
                                        <h3 class="stc_entry_heading">Dance Club</h3>
                                    </div>
                                    <div class="stc_entry_right">
                                        <div class="stc_entry_content">
                                            <div class="stc_proceedings_grid">
                                                <div class="objective">
                                                    <p>The Dance Club, one of the most happening clubs in college, is one that is conducive to all dance forms, be it Latin or Bollywood. This club and its members personify enthusiasm and expressiveness. The performance studio is regularly filled with members grooving along to music and unwinding after a long day at college. If you’re someone who likes dancing and loves having a great time while doing it, this is the club for you!</p>
                                                    <p>Besides performing at various intra-SSLA events, it represents the college at various dance competitions as well. Lively and exuberant, this club will make you want to step up and have the time of your life!</p>
                                                </div>

                                                <div class="stc_proceedings_image">
                                                    <img src="{{ asset('/assets/images/community/3.webp') }}" alt="Dance Club" class="img-fluid">
                                                </div>
                                                <div class="objective">
                                                    <p>Head: Mihika Bansal</p>
                                                    <p>Secretary: Aakanshaa Baruah</p>
                                                </div>
                                            </div>
                                        </div>
                                        <button class="stc_entry_toggle" type="button">Read More</button>
                                    </div>
                                </div>
                                <div class="stc_entry_listing" data-aos="fade-up">
                                    <div class="stc_entry_left">
                                        <h3 class="stc_entry_heading">Film Club</h3>
                                    </div>
                                    <div class="stc_entry_right">
                                        <div class="stc_entry_content">
                                            <div class="stc_proceedings_grid">
                                                <div class="objective">
                                                    <p>The Film Club comprises a bunch of enthusiasts who seek not only to appreciate films in all their glory but also to engage the rest of the student body in doing the same. They actively engage in discussions on various films, whether they are Hollywood, Bollywood, or regional. The club conducts screenings of movies, which bring together the movie buffs of SSLA. There are also workshops conducted for those who wish to learn more about the technical aspects of film and how to make films.</p>
                                                </div>

                                                <div class="stc_proceedings_image">
                                                    <img src="{{ asset('/assets/images/community/4.webp') }}" alt="Film Club" class="img-fluid">
                                                </div>
                                                <div class="objective">
                                                    <p>Head: Radhika Mohite</p>
                                                    <p>Secretary: Rutvi Mehta</p>
                                                </div>
                                            </div>
                                        </div>
                                        <button class="stc_entry_toggle" type="button">Read More</button>
                                    </div>
                                </div>
                                <div class="stc_entry_listing" data-aos="fade-up">
                                    <div class="stc_entry_left">
                                        <h3 class="stc_entry_heading">Poetry Club – [It Could Be Verse]</h3>
                                    </div>
                                    <div class="stc_entry_right">
                                        <div class="stc_entry_content">
                                            <div class="stc_proceedings_grid">
                                                <div class="objective">
                                                    <p>Medicine, law, business, engineering, these are noble pursuits and necessary to sustain life. But poetry, beauty, romance, love, these are what we stay alive for.” The Poetry Club seems to beautifully embody this quote, and you’ll find this club constantly reminding us to remain in touch with our emotions in the midst of the bustling SSLA corridors. It’s here that any kind of creativity thrives, and you don’t have to be a poet to join. This club helps individuals connect to the deepest corners of who they are through themes such as self-reflection, longing, and therapy. The members of this club have gone as far as participating in the National Youth Poetry Slam, along with introducing SSLA to their brainchild, the Verse-T festival. This festival saw a string of events, each brilliantly crafted to cater not only to our love for poems but also to the emotions that we attach to them. A wonderful space to reconnect with who you are, the Poetry Club is here to inspire, create, and grow.</p>
                                                    <p>Find us on Instagram: @verseitcouldbe.</p>
                                                </div>

                                                <div class="objective">
                                                    <p>Head: Alex Shah</p>
                                                    <p>Secretary: Angela Sabu</p>
                                                    <p>Faculty In-Charge: Dr. Suchetana Banerjee</p>
                                                </div>
                                            </div>
                                        </div>
                                        <button class="stc_entry_toggle" type="button">Read More</button>
                                    </div>
                                </div>
                                <div class="stc_entry_listing" data-aos="fade-up">
                                    <div class="stc_entry_left">
                                        <h3 class="stc_entry_heading">Karaoke Club</h3>
                                    </div>
                                    <div class="stc_entry_right expanded">
                                        <div class="stc_entry_content">
                                            <div class="stc_proceedings_grid">
                                                <div class="objective">
                                                    <p>We aim to celebrate the musician in everyone! Whether you’re a hip-hop or country music fan, you can come and sing to your heart’s content. We have theme nights for our favorite singers and holidays, so come vibe, jam, and stress-bust those college blues away with the Karaoke Club!</p>
                                                </div>

                                                <div class="objective">
                                                    <p>Head: Alex Shah</p>
                                                    <p>Secretary: Sanyukta Nair</p>
                                                    <p>Faculty In-Charge: Hitashree Pulapaka</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="stc_entry_listing" data-aos="fade-up">
                                    <div class="stc_entry_left">
                                        <h3 class="stc_entry_heading">Music Club</h3>
                                    </div>
                                    <div class="stc_entry_right">
                                        <div class="stc_entry_content">
                                            <div class="stc_proceedings_grid">
                                                <div class="objective">
                                                    <p>Music is one of the various hobbies and fascinations that we at SSLA involve ourselves in. The Music Club at SSLA is a space for students who have a passion for this art form to come together, be it musicians, singers, or keen listeners. The Music Club has a wide range of activities: games, listening sessions, interacting with unusual genres, and even frequent jam sessions. The Music Club is also an integral part of functions that take place in SSLA, as we, and other clubs, perform at various gatherings in college, all leading up to the awaited event at the end of the year, the Red Carpet. Our very own college indie rock band, Ocean Avenue, was mentioned in the Rolling Stones India Magazine in 2016. We also take part in a number of inter-college festivals, with our members shining in music-related competitions in Pune, as well as other cities in India.</p>
                                                </div>

                                                <div class="stc_proceedings_image">
                                                    <img src="{{ asset('/assets/images/community/7.webp') }}" alt="Music Club" class="img-fluid">
                                                </div>
                                                <div class="objective">
                                                    <p>Head: Darren D’souza</p>
                                                    <p>Secretary: Eshwin Natrajan</p>
                                                </div>
                                            </div>
                                        </div>
                                        <button class="stc_entry_toggle" type="button">Read More</button>
                                    </div>
                                </div>
                                <div class="stc_entry_listing" data-aos="fade-up">
                                    <div class="stc_entry_left">
                                        <h3 class="stc_entry_heading">Photography Club</h3>
                                    </div>
                                    <div class="stc_entry_right expanded">
                                        <div class="stc_entry_content">
                                            <div class="stc_proceedings_grid">
                                                <div class="objective">
                                                    <p>Club members at SSLA’s Photography Club learn to hone their creative skills, analyze and critique their own and fellow members’ works, and spread the joy of photography enthusiastically. We organize workshops, photo walks, and competitions to inculcate an appreciation of the art in the club members and a passion for clicking photos.</p>
                                                </div>

                                                <div class="objective">
                                                    <p>Head: Jai Bakshi</p>
                                                    <p>Secretary: Aditi M</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="stc_entry_listing" data-aos="fade-up">
                                    <div class="stc_entry_left">
                                        <h3 class="stc_entry_heading">Theatre Club</h3>
                                    </div>
                                    <div class="stc_entry_right">
                                        <div class="stc_entry_content">
                                            <div class="stc_proceedings_grid">
                                                <div class="objective">
                                                    <p>Natak Society, the Theatre Club of SSLA, is a space where everyone is welcome. Whether you are interested in acting, directing, writing, production, lights, or costume, and so much more, everyone who shares a love for the stage and the art of performance is a part of this beautiful team that Natak is. With its plays and workshops, Natak not only helps you hone your skills but also helps you find a safe space amidst this team with whom you work. It helps you channel your energy toward the only kind of drama you need in your life ;). All the world’s a stage, and here’s your chance to be on the one that SSLA has to offer.</p>
                                                </div>

                                                <div class="stc_proceedings_image">
                                                    <img src="{{ asset('/assets/images/community/9.webp') }}" alt="Theatre Club" class="img-fluid">
                                                </div>
                                                <div class="objective">
                                                    <p>Head: Sanika Joshi</p>
                                                    <p>Secretary: Khushi Tulsyan</p>
                                                </div>
                                            </div>
                                        </div>
                                        <button class="stc_entry_toggle" type="button">Read More</button>
                                    </div>
                                </div>
                                <div class="stc_entry_listing" data-aos="fade-up">
                                    <div class="stc_entry_left">
                                        <h3 class="stc_entry_heading">Fitness and Nutrition Club</h3>
                                    </div>
                                    <div class="stc_entry_right expanded">
                                        <div class="stc_entry_content">
                                            <div class="stc_proceedings_grid">
                                                <div class="objective">
                                                    <p>SSLA’s Fitness and Nutrition Club is the largest community at SSLA, with over 150 members. It’s a space that provides you with a foundational understanding of nutrition and fitness while hosting fun events along the way. It’s a community of like-minded individuals seeking change and wanting to better themselves physically and mentally. It’s a platform for you to showcase your progress, share your journey, and seek guidance from one another, and a space to gain perspective on your battles with the hope of being incrementally better every day. The club is a community-driven organization that adapts and evolves to cater to its members’ needs.</p>
                                                </div>

                                                <div class="objective">
                                                    <p>Head: Hrishi Baney</p>
                                                    <p>Secretary: Jui Patil</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="stc_entry_listing" data-aos="fade-up">
                                    <div class="stc_entry_left">
                                        <h3 class="stc_entry_heading">Orator’s Club</h3>
                                    </div>
                                    <div class="stc_entry_right">
                                        <div class="stc_entry_content">
                                            <div class="stc_proceedings_grid">
                                                <div class="objective">
                                                    <p>Ever found yourself stumped on stage under the spotlight in front of a crowd? We’ve all had one or two experiences where our nerves take over while we speak in front of an audience. That is where the Orator’s Club comes in and strives to create a space for enthusiastic and motivated speakers to work on their public speaking skills for academics and to build their personalities. Knowing that communication is the key to dealing with a majority of our situations in life, we exercise skills such as articulation, presentation, and delivery. Along with instilling such traits, the club includes interactive activities such as debates, Model United Nations (MUN), red table discussions, and just-a-minute sessions (JAM). The club revolves around discussions and ideas as to what makes world leaders stand out. What is it that drives people to listen to them? At the same time, considering we live in a world where everyone has an opinion or the need to say something on a range of topics, why not do it wisely so that when you speak, others will listen.</p>
                                                </div>

                                                <div class="stc_proceedings_image">
                                                    <img src="{{ asset('/assets/images/community/11.webp') }}" alt="Orator’s Club" class="img-fluid">
                                                </div>
                                                <div class="objective">
                                                    <p>Head: Karen Mesquitta</p>
                                                    <p>Secretary: Snehal Dasgupta</p>
                                                </div>
                                            </div>
                                        </div>
                                        <button class="stc_entry_toggle" type="button">Read More</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="contact-fourth-tab" role="tabpanel"
                            aria-labelledby="contact-tab-4" tabindex="0">
                            <div class="student_led_publication_mainbox">
                                <h2 class="inner__subheading">Cells</h2>
                                <p>
                                    SSLA Cells are faculty-led and student-operated bodies that support key academic, professional, and institutional initiatives. They serve as collaborative spaces where students work alongside faculty members to contribute to research, outreach, administration, and the continued development of the SSLA community. Depending on their focus, Cells may also function as specialised academic or research units that promote interdisciplinary learning and collaboration.
                                </p>
                                <p>
                                    Current SSLA Cells include:
                                </p>
                                <div class="custom_listing">
                                    <ul>
                                        <li><strong>Admissions Cell:</strong> Supports the admissions process and engages with prospective students to provide information about SSLA and its programmes.</li>
                                        <li><strong>Alumni Cell:</strong> Fosters lasting connections with SSLA alumni and facilitates opportunities for alumni engagement and collaboration.</li>
                                        <li><strong>Career Cell:</strong> Supports students in exploring career pathways and accessing opportunities for internships, placements and professional development.</li>
                                        <li><strong>Community Outreach Cell:</strong> Coordinates community engagement initiatives and supports student involvement in projects addressing social and community needs.</li>
                                        <li><strong>International Cell:</strong> Promotes international engagement and global learning opportunities through collaborations, exchange initiatives and cross-cultural activities.</li>
                                        <li><strong>Media & Branding Cell:</strong> Manages and communicates SSLA’s identity, activities and achievements through creative content and institutional communication platforms.</li>
                                        <li><strong>Research Cell:</strong> Promotes and supports research at SSLA through academic initiatives, research mentoring and opportunities for scholarly collaboration.</li>
                                    </ul>
                                </div>
                                <!-- <div class="new_cells_mainbox">
                                    <div class="new_cells_listing">
                                        <div class="new_cells_listing_icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="20" height="20" x="0" y="0" viewBox="0 0 254000 254000" style="enable-background:new 0 0 512 512" xml:space="preserve" fill-rule="evenodd" class=""><circle r="127000" cx="127000" cy="127000" fill="#ffffff" shape="circle" transform="matrix(0.8,0,0,0.8,25400,25400)"></circle><g transform="matrix(1,0,0,1,0,0)"><path fill="#007382" d="M127000 254000C56871 254000 0 197129 0 127000S56871 0 127000 0s127000 56871 127000 127000-56871 127000-127000 127000m-17473-104654 76212-76211c2637-2638 6967-2611 9578 0l8642 8642c2611 2611 2611 6968 0 9578l-89509 89510c-1601 1601-3850 2231-5957 1869-1442-181-2833-814-3919-1899l-54525-54525c-2606-2606-2637-6941 0-9579l8642-8642c2638-2637 6941-2637 9579 0z" opacity="1" data-original="#48b02c" class=""></path></g></svg>
                                        </div>
                                        <div class="new_cells_listing_name">Admissions Cell</div>
                                    </div>
                                    <div class="new_cells_listing">
                                        <div class="new_cells_listing_icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="20" height="20" x="0" y="0" viewBox="0 0 254000 254000" style="enable-background:new 0 0 512 512" xml:space="preserve" fill-rule="evenodd" class=""><circle r="127000" cx="127000" cy="127000" fill="#ffffff" shape="circle" transform="matrix(0.8,0,0,0.8,25400,25400)"></circle><g transform="matrix(1,0,0,1,0,0)"><path fill="#007382" d="M127000 254000C56871 254000 0 197129 0 127000S56871 0 127000 0s127000 56871 127000 127000-56871 127000-127000 127000m-17473-104654 76212-76211c2637-2638 6967-2611 9578 0l8642 8642c2611 2611 2611 6968 0 9578l-89509 89510c-1601 1601-3850 2231-5957 1869-1442-181-2833-814-3919-1899l-54525-54525c-2606-2606-2637-6941 0-9579l8642-8642c2638-2637 6941-2637 9579 0z" opacity="1" data-original="#48b02c" class=""></path></g></svg>
                                        </div>
                                        <div class="new_cells_listing_name">Alumni Cell</div>
                                    </div>
                                    <div class="new_cells_listing">
                                        <div class="new_cells_listing_icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="20" height="20" x="0" y="0" viewBox="0 0 254000 254000" style="enable-background:new 0 0 512 512" xml:space="preserve" fill-rule="evenodd" class=""><circle r="127000" cx="127000" cy="127000" fill="#ffffff" shape="circle" transform="matrix(0.8,0,0,0.8,25400,25400)"></circle><g transform="matrix(1,0,0,1,0,0)"><path fill="#007382" d="M127000 254000C56871 254000 0 197129 0 127000S56871 0 127000 0s127000 56871 127000 127000-56871 127000-127000 127000m-17473-104654 76212-76211c2637-2638 6967-2611 9578 0l8642 8642c2611 2611 2611 6968 0 9578l-89509 89510c-1601 1601-3850 2231-5957 1869-1442-181-2833-814-3919-1899l-54525-54525c-2606-2606-2637-6941 0-9579l8642-8642c2638-2637 6941-2637 9579 0z" opacity="1" data-original="#48b02c" class=""></path></g></svg>
                                        </div>
                                        <div class="new_cells_listing_name">Career Cell</div>
                                    </div>
                                    <div class="new_cells_listing">
                                        <div class="new_cells_listing_icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="20" height="20" x="0" y="0" viewBox="0 0 254000 254000" style="enable-background:new 0 0 512 512" xml:space="preserve" fill-rule="evenodd" class=""><circle r="127000" cx="127000" cy="127000" fill="#ffffff" shape="circle" transform="matrix(0.8,0,0,0.8,25400,25400)"></circle><g transform="matrix(1,0,0,1,0,0)"><path fill="#007382" d="M127000 254000C56871 254000 0 197129 0 127000S56871 0 127000 0s127000 56871 127000 127000-56871 127000-127000 127000m-17473-104654 76212-76211c2637-2638 6967-2611 9578 0l8642 8642c2611 2611 2611 6968 0 9578l-89509 89510c-1601 1601-3850 2231-5957 1869-1442-181-2833-814-3919-1899l-54525-54525c-2606-2606-2637-6941 0-9579l8642-8642c2638-2637 6941-2637 9579 0z" opacity="1" data-original="#48b02c" class=""></path></g></svg>
                                        </div>
                                        <div class="new_cells_listing_name">Community Outreach Cell</div>
                                    </div>
                                    <div class="new_cells_listing">
                                        <div class="new_cells_listing_icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="20" height="20" x="0" y="0" viewBox="0 0 254000 254000" style="enable-background:new 0 0 512 512" xml:space="preserve" fill-rule="evenodd" class=""><circle r="127000" cx="127000" cy="127000" fill="#ffffff" shape="circle" transform="matrix(0.8,0,0,0.8,25400,25400)"></circle><g transform="matrix(1,0,0,1,0,0)"><path fill="#007382" d="M127000 254000C56871 254000 0 197129 0 127000S56871 0 127000 0s127000 56871 127000 127000-56871 127000-127000 127000m-17473-104654 76212-76211c2637-2638 6967-2611 9578 0l8642 8642c2611 2611 2611 6968 0 9578l-89509 89510c-1601 1601-3850 2231-5957 1869-1442-181-2833-814-3919-1899l-54525-54525c-2606-2606-2637-6941 0-9579l8642-8642c2638-2637 6941-2637 9579 0z" opacity="1" data-original="#48b02c" class=""></path></g></svg>
                                        </div>
                                        <div class="new_cells_listing_name">International Cell</div>
                                    </div>
                                    <div class="new_cells_listing">
                                        <div class="new_cells_listing_icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="20" height="20" x="0" y="0" viewBox="0 0 254000 254000" style="enable-background:new 0 0 512 512" xml:space="preserve" fill-rule="evenodd" class=""><circle r="127000" cx="127000" cy="127000" fill="#ffffff" shape="circle" transform="matrix(0.8,0,0,0.8,25400,25400)"></circle><g transform="matrix(1,0,0,1,0,0)"><path fill="#007382" d="M127000 254000C56871 254000 0 197129 0 127000S56871 0 127000 0s127000 56871 127000 127000-56871 127000-127000 127000m-17473-104654 76212-76211c2637-2638 6967-2611 9578 0l8642 8642c2611 2611 2611 6968 0 9578l-89509 89510c-1601 1601-3850 2231-5957 1869-1442-181-2833-814-3919-1899l-54525-54525c-2606-2606-2637-6941 0-9579l8642-8642c2638-2637 6941-2637 9579 0z" opacity="1" data-original="#48b02c" class=""></path></g></svg>
                                        </div>
                                        <div class="new_cells_listing_name">Media & Branding Cell</div>
                                    </div>
                                    <div class="new_cells_listing">
                                        <div class="new_cells_listing_icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="20" height="20" x="0" y="0" viewBox="0 0 254000 254000" style="enable-background:new 0 0 512 512" xml:space="preserve" fill-rule="evenodd" class=""><circle r="127000" cx="127000" cy="127000" fill="#ffffff" shape="circle" transform="matrix(0.8,0,0,0.8,25400,25400)"></circle><g transform="matrix(1,0,0,1,0,0)"><path fill="#007382" d="M127000 254000C56871 254000 0 197129 0 127000S56871 0 127000 0s127000 56871 127000 127000-56871 127000-127000 127000m-17473-104654 76212-76211c2637-2638 6967-2611 9578 0l8642 8642c2611 2611 2611 6968 0 9578l-89509 89510c-1601 1601-3850 2231-5957 1869-1442-181-2833-814-3919-1899l-54525-54525c-2606-2606-2637-6941 0-9579l8642-8642c2638-2637 6941-2637 9579 0z" opacity="1" data-original="#48b02c" class=""></path></g></svg>
                                        </div>
                                        <div class="new_cells_listing_name">Research Cell</div>
                                    </div>
                                </div> -->
                            </div>
                        </div>
                        <div class="tab-pane fade" id="contact-third-tab" role="tabpanel"
                            aria-labelledby="contact-tab-3" tabindex="0">
                            <div class="student_led_publication_mainbox">
                                <h2 class="inner__subheading">Student-Led Publications</h2>
                                <p>
                                    SSLA is home to several student-led publications, including journals, magazines, and newsletters that showcase original research, critical writing, creative expression, and informed commentary. Guided by faculty mentors and managed by student editorial teams, these publications provide valuable opportunities to develop research, writing, editing, and publication skills.
                                </p>
                                <p>
                                    While individual Clubs and Cells may publish newsletters or magazines related to their activities, the publications featured here operate as independent editorial teams dedicated exclusively to producing student publications for the wider SSLA community.
                                </p>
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
    document.querySelectorAll('.students_page .stc_entry_toggle').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var right = btn.closest('.stc_entry_right');
            if (!right) return;
            var expanded = right.classList.toggle('expanded');
            btn.textContent = expanded ? 'Read Less' : 'Read More';
        });
    });
});
</script>
@include('footer')