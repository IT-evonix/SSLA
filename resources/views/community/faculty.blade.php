@include('header')
<style>
    .faculty-page .faculty_content_box {
        text-align: center;
        align-items: center;
    }

    .faculty-page .faculty_name {
        font-weight: 700;
        text-align: center;
    }

    .faculty-page .faculty_position {
        color: #000;
        text-align: center;
    }

    .faculty-page .know_more_btn {
        width: 100%;
        text-align: center;
    }

    .faculty-page .know_more_btn a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        padding: 7px 18px 7px 18px;
        color: #007382;
        background-color: transparent;
        background-image: none;
        box-shadow: inset 0 0 0 1px #007382;
    }

    .faculty-page .know_more_btn a::after {
        content: "";
        flex-shrink: 0;
        width: 11px;
        height: 11px;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cg transform='matrix(1.5 0 0 1.5 -5.995 -6.005)'%3E%3Cpath fill='%23007382' fill-rule='evenodd' d='M4.47 18.47a.75.75 0 1 0 1.06 1.06L18.25 6.81V17a.75.75 0 0 0 1.5 0V4.25H7a.75.75 0 0 0 0 1.5h10.19z'/%3E%3C/g%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-size: contain;
        background-position: center;
    }

    .faculty-page .know_more_btn a:hover {
        color: #fff;
        background-color: #EC3536;
        background-image: none;
        box-shadow: inset 0 0 0 1px #D72728;
    }

    .faculty-page .know_more_btn a:hover::after {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cg transform='matrix(1.5 0 0 1.5 -5.995 -6.005)'%3E%3Cpath fill='%23ffffff' fill-rule='evenodd' d='M4.47 18.47a.75.75 0 1 0 1.06 1.06L18.25 6.81V17a.75.75 0 0 0 1.5 0V4.25H7a.75.75 0 0 0 0 1.5h10.19z'/%3E%3C/g%3E%3C/svg%3E");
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
<main class="staff_main faculty-page">
    <!-- Inner section start -->
    <section class="inner_section">
        <div class="container">
            <h1 class="inner__red_heading">Faculty</h1>
            <div class="row" data-aos="fade-up" data-aos-duration="3000">

                <!-- shweta Deshpande -->
                <div class="col-lg-3 col-md-4 col-sm-12 mt-4">
                    <div class="faculty_box_inner">
                        <div class="faculty_profile">
                            <img src="{{ asset('assets/images/faculty/sweta.webp') }}" alt="shweta" class="img-fluid normal-img">
                            <img src="{{ asset('assets/images/about/Shweta-Sinha.webp') }}" alt="shweta" class="img-fluid hover-img">
                        </div>
                        <div class="faculty_content_box">
                            <div class="faculty_name">Dr. Shweta Sinha Deshpande</div>
                            <div class="faculty_position">Director & Associate Professor</div>
                            <a class="faculty_mail" href="mailto:shwetasdeshpande@yahoo.com">
                                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="14" height="14" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="M467 76H45C20.137 76 0 96.262 0 121v270c0 24.885 20.285 45 45 45h422c24.655 0 45-20.03 45-45V121c0-24.694-20.057-45-45-45m-6.302 30L287.82 277.967c-8.5 8.5-19.8 13.18-31.82 13.18s-23.32-4.681-31.848-13.208L51.302 106zM30 384.894V127.125L159.638 256.08zM51.321 406l129.587-128.763 22.059 21.943c14.166 14.166 33 21.967 53.033 21.967s38.867-7.801 53.005-21.939l22.087-21.971L460.679 406zM482 384.894 352.362 256.08 482 127.125z" fill="#007382" opacity="1" data-original="#000000" class=""></path></g></svg>
                                director@ssla.edu.in
                            </a>
                            <div class="know_more_btn"><a href="{{url('/shweta-deshpande')}}">Read More</a></div>
                        </div>
                    </div>
                </div>

                <!-- Dr. Afshan Majid -->
                <div class="col-lg-3 col-md-4 col-sm-12 mt-4">
                    <div class="faculty_box_inner">
                        <div class="faculty_profile">
                            <img src="{{ asset('assets/images/faculty/afshan.png') }}" alt="Dr. Afshan Majid"
                                class="img-fluid normal-img">
                            <img src="{{ asset('assets/images/faculty/faculty-3.webp') }}" alt="Dr. Afshan Majid"
                                class="img-fluid hover-img">
                        </div>
                        <div class="faculty_content_box">
                            <div class="faculty_name">Dr. Afshan Majid</div>
                            <div class="faculty_position">Assistant Professor</div>
                            <a class="faculty_mail" href="mailto:afshan.majid@ssla.edu.in">
                                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="14" height="14" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="M467 76H45C20.137 76 0 96.262 0 121v270c0 24.885 20.285 45 45 45h422c24.655 0 45-20.03 45-45V121c0-24.694-20.057-45-45-45m-6.302 30L287.82 277.967c-8.5 8.5-19.8 13.18-31.82 13.18s-23.32-4.681-31.848-13.208L51.302 106zM30 384.894V127.125L159.638 256.08zM51.321 406l129.587-128.763 22.059 21.943c14.166 14.166 33 21.967 53.033 21.967s38.867-7.801 53.005-21.939l22.087-21.971L460.679 406zM482 384.894 352.362 256.08 482 127.125z" fill="#007382" opacity="1" data-original="#000000" class=""></path></g></svg>
                                afshan.majid@ssla.edu.in
                            </a>
                            <div class="know_more_btn"><a href="{{url('/afshan-majid')}}">Read More</a></div>
                        </div>
                    </div>
                </div>

                <!-- Dr. Barry H. Rodrigue -->
                <!-- <div class="col-lg-3 col-md-4 col-sm-12 mt-4">
                    <div class="faculty_box_inner">
                        <div class="faculty_profile">
                            <img src="{{ asset('assets/images/about/about-banner-image.webp') }}/assets/images/faculty/Dr. Barry H. Rodrigueb.webp" alt="Dr. Barry H. Rodrigue"
                                class="img-fluid normal-img">
                            <img src="{{ asset('assets/images/about/about-banner-image.webp') }}/assets/images/faculty/Dr. Barry H. Rodrigue.jpg" alt="Dr. Barry H. Rodrigue"
                                class="img-fluid hover-img">
                        </div>

                        <div class="faculty_content_box">
                            <div class="faculty_name">Dr. Barry H. Rodrigue</div>
                            <div class="faculty_position">Professor and Scholar-in-Residence</div>

                            <a class="faculty_mail" href="mailto:barry.rodrigue@ssla.edu.in">
                                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="14" height="14" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="M467 76H45C20.137 76 0 96.262 0 121v270c0 24.885 20.285 45 45 45h422c24.655 0 45-20.03 45-45V121c0-24.694-20.057-45-45-45m-6.302 30L287.82 277.967c-8.5 8.5-19.8 13.18-31.82 13.18s-23.32-4.681-31.848-13.208L51.302 106zM30 384.894V127.125L159.638 256.08zM51.321 406l129.587-128.763 22.059 21.943c14.166 14.166 33 21.967 53.033 21.967s38.867-7.801 53.005-21.939l22.087-21.971L460.679 406zM482 384.894 352.362 256.08 482 127.125z" fill="#007382" opacity="1" data-original="#000000" class=""></path></g></svg>
                                barry.rodrigue@ssla.edu.in
                            </a>

                            <div class="know_more_btn">
                                <a href="/barry-rodrigue">Read More</a>
                            </div>
                        </div>
                    </div>
                </div> -->

                <!-- Ms. Gayatri Mendanha -->
                <div class="col-lg-3 col-md-4 col-sm-12 mt-4">
                    <div class="faculty_box_inner">
                        <div class="faculty_profile">
                            <img src="{{ asset('assets/images/faculty/Gayatri-Mendahna_photo-modified_black-white.webp') }}"
                                alt="Ms. Gayatri Mendanha" class="img-fluid normal-img">
                            <img src="{{ asset('assets/images/faculty/Gayatri-Mendahna_photo.webp') }}" alt="Ms. Gayatri Mendanha"
                                class="img-fluid hover-img">
                        </div>
                        <div class="faculty_content_box">
                            <div class="faculty_name">Dr. Gayatri Mendanha</div>
                            <div class="faculty_position">Assistant Professor</div>
                            <a class="faculty_mail" href="mailto: gayatri@ssla.edu.in">
                                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="14" height="14" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="M467 76H45C20.137 76 0 96.262 0 121v270c0 24.885 20.285 45 45 45h422c24.655 0 45-20.03 45-45V121c0-24.694-20.057-45-45-45m-6.302 30L287.82 277.967c-8.5 8.5-19.8 13.18-31.82 13.18s-23.32-4.681-31.848-13.208L51.302 106zM30 384.894V127.125L159.638 256.08zM51.321 406l129.587-128.763 22.059 21.943c14.166 14.166 33 21.967 53.033 21.967s38.867-7.801 53.005-21.939l22.087-21.971L460.679 406zM482 384.894 352.362 256.08 482 127.125z" fill="#007382" opacity="1" data-original="#000000" class=""></path></g></svg>
                                gayatri@ssla.edu.in
                            </a>
                            <div class="know_more_btn"><a href="{{url('/gayatri-mendanha')}}">Read More</a></div>
                        </div>
                    </div>
                </div>

                <!--Mr. Nikhil Thorat -->
                <div class="col-lg-3 col-md-4 col-sm-12 mt-4">
                    <div class="faculty_box_inner">
                        <div class="faculty_profile">
                            <img src="{{ asset('assets/images/faculty/Nikhil-Thorat-Photo-for-Website-modified.webp') }}" alt="Mr. Nikhil Thorat"
                                class="img-fluid normal-img">
                            <img src="{{ asset('assets/images/faculty/Nikhil-Thorat-Photo-for-Website.webp') }}" alt="Mr. Nikhil Thorat"
                                class="img-fluid hover-img">
                        </div>
                        <div class="faculty_content_box">
                            <div class="faculty_name">Mr. Nikhil Thorat</div>
                            <div class="faculty_position">Assistant Professor</div>
                            <a class="faculty_mail" href="mailto:nikhil.thorat@ssla.edu.in">
                                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="14" height="14" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="M467 76H45C20.137 76 0 96.262 0 121v270c0 24.885 20.285 45 45 45h422c24.655 0 45-20.03 45-45V121c0-24.694-20.057-45-45-45m-6.302 30L287.82 277.967c-8.5 8.5-19.8 13.18-31.82 13.18s-23.32-4.681-31.848-13.208L51.302 106zM30 384.894V127.125L159.638 256.08zM51.321 406l129.587-128.763 22.059 21.943c14.166 14.166 33 21.967 53.033 21.967s38.867-7.801 53.005-21.939l22.087-21.971L460.679 406zM482 384.894 352.362 256.08 482 127.125z" fill="#007382" opacity="1" data-original="#000000" class=""></path></g></svg>
                                nikhil.thorat@ssla.edu.in
                            </a>
                            <div class="know_more_btn"><a href="{{url('/nikhil-thorat')}}">Read More</a></div>
                        </div>
                    </div>
                </div>

                <!-- Dr. Manjari Jonnalagadda -->
                <div class="col-lg-3 col-md-4 col-sm-12 mt-4">
                    <div class="faculty_box_inner">
                        <div class="faculty_profile">
                            <img src="{{ asset('assets/images/faculty/Dr-Manjari Jonnalagadda-modified.webp') }}" alt="Dr. Manjari Jonnalagadda"
                                class="img-fluid normal-img">
                            <img src="{{ asset('assets/images/faculty/Dr-Manjari Jonnalagadda.webp') }}" alt="Dr. Manjari Jonnalagadda"
                                class="img-fluid hover-img">
                        </div>
                        <div class="faculty_content_box">
                            <div class="faculty_name">Dr. Manjari Jonnalagadda</div>
                            <div class="faculty_position">Assistant Professor</div>
                            <a class="faculty_mail" href="mailto:manjari.jonnalagadda@ssla.edu.in">
                                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="14" height="14" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="M467 76H45C20.137 76 0 96.262 0 121v270c0 24.885 20.285 45 45 45h422c24.655 0 45-20.03 45-45V121c0-24.694-20.057-45-45-45m-6.302 30L287.82 277.967c-8.5 8.5-19.8 13.18-31.82 13.18s-23.32-4.681-31.848-13.208L51.302 106zM30 384.894V127.125L159.638 256.08zM51.321 406l129.587-128.763 22.059 21.943c14.166 14.166 33 21.967 53.033 21.967s38.867-7.801 53.005-21.939l22.087-21.971L460.679 406zM482 384.894 352.362 256.08 482 127.125z" fill="#007382" opacity="1" data-original="#000000" class=""></path></g></svg>
                                manjari.jonnalagadda@ssla.edu.in
                            </a>
                            <div class="know_more_btn"><a href="{{url('/manjari-jonnalagadda')}}">Read More</a></div>
                        </div>
                    </div>
                </div>

                <!-- Ms. Ananya Dutta -->
                <div class="col-lg-3 col-md-4 col-sm-12 mt-4">
                    <div class="faculty_box_inner">
                        <div class="faculty_profile">
                            <img src="{{ asset('assets/images/faculty/anaya.png') }}" alt="Ms. Ananya Dutta"
                                class="img-fluid normal-img">
                            <img src="{{ asset('assets/images/faculty/faculty-1.webp') }}" alt="Ms. Ananya Dutta"
                                class="img-fluid hover-img">
                        </div>
                        <div class="faculty_content_box">
                            <div class="faculty_name">Ms. Ananya Dutta</div>
                            <div class="faculty_position">Assistant Professor</div>
                            <a class="faculty_mail" href="mailto:Ananya.dutta@ssla.edu.in">
                                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="14" height="14" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="M467 76H45C20.137 76 0 96.262 0 121v270c0 24.885 20.285 45 45 45h422c24.655 0 45-20.03 45-45V121c0-24.694-20.057-45-45-45m-6.302 30L287.82 277.967c-8.5 8.5-19.8 13.18-31.82 13.18s-23.32-4.681-31.848-13.208L51.302 106zM30 384.894V127.125L159.638 256.08zM51.321 406l129.587-128.763 22.059 21.943c14.166 14.166 33 21.967 53.033 21.967s38.867-7.801 53.005-21.939l22.087-21.971L460.679 406zM482 384.894 352.362 256.08 482 127.125z" fill="#007382" opacity="1" data-original="#000000" class=""></path></g></svg>
                                Ananya.dutta@ssla.edu.in
                            </a>
                            <div class="know_more_btn"><a href="{{url('/ananya-dutta')}}">Read More</a></div>
                        </div>
                    </div>
                </div>

                <!-- Ms. Sakshi Juneja -->
                <div class="col-lg-3 col-md-4 col-sm-12 mt-4">
                    <div class="faculty_box_inner">
                        <div class="faculty_profile">
                            <img src="{{ asset('assets/images/faculty/sakshi_juneja.png') }}" alt="Ms. Sakshi Juneja"
                                class="img-fluid normal-img">
                            <img src="{{ asset('assets/images/faculty/faculty-18.webp') }}" alt="Ms. Sakshi Juneja"
                                class="img-fluid hover-img">
                        </div>

                        <div class="faculty_content_box new_faculty_content_box">
                            <div class="new_faculty_namebox">
                                <div class="faculty_name">Ms. Sakshi Juneja</div>
                                <div class="faculty_position">Assistant Professor</div>
                            </div>

                            <a class="faculty_mail" href="mailto:sakshi.juneja@ssla.edu.in">
                                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="14" height="14" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="M467 76H45C20.137 76 0 96.262 0 121v270c0 24.885 20.285 45 45 45h422c24.655 0 45-20.03 45-45V121c0-24.694-20.057-45-45-45m-6.302 30L287.82 277.967c-8.5 8.5-19.8 13.18-31.82 13.18s-23.32-4.681-31.848-13.208L51.302 106zM30 384.894V127.125L159.638 256.08zM51.321 406l129.587-128.763 22.059 21.943c14.166 14.166 33 21.967 53.033 21.967s38.867-7.801 53.005-21.939l22.087-21.971L460.679 406zM482 384.894 352.362 256.08 482 127.125z" fill="#007382" opacity="1" data-original="#000000" class=""></path></g></svg>
                                sakshi.juneja@ssla.edu.in
                            </a>

                            <div class="know_more_btn">
                                <a href="{{url('/sakshi-juneja')}}">Read More</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sumithra Surendralal -->
                <div class="col-lg-3 col-md-4 col-sm-12 mt-4">
                    <div class="faculty_box_inner">
                        <div class="faculty_profile">
                            <img src="{{ asset('assets/images/faculty/sumitra.png') }}" alt="Sumithra Surendralal"
                                class="img-fluid normal-img">
                            <img src="{{ asset('assets/images/faculty/faculty-21.webp') }}" alt="Sumithra Surendralal"
                                class="img-fluid hover-img">
                        </div>

                        <div class="faculty_content_box">
                            <div class="faculty_name">Dr. Sumithra Surendralal</div>
                            <div class="faculty_position">Assistant Professor</div>

                            <a class="faculty_mail" href="mailto:sumithra.surendralal@ssla.edu.in">
                                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="14" height="14" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="M467 76H45C20.137 76 0 96.262 0 121v270c0 24.885 20.285 45 45 45h422c24.655 0 45-20.03 45-45V121c0-24.694-20.057-45-45-45m-6.302 30L287.82 277.967c-8.5 8.5-19.8 13.18-31.82 13.18s-23.32-4.681-31.848-13.208L51.302 106zM30 384.894V127.125L159.638 256.08zM51.321 406l129.587-128.763 22.059 21.943c14.166 14.166 33 21.967 53.033 21.967s38.867-7.801 53.005-21.939l22.087-21.971L460.679 406zM482 384.894 352.362 256.08 482 127.125z" fill="#007382" opacity="1" data-original="#000000" class=""></path></g></svg>
                                sumithra.surendralal@ssla.edu.in
                            </a>

                            <div class="know_more_btn">
                                <a href="{{url('/sumithra-surendralal')}}">Read More</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Dr. Richa Minocha -->
                <div class="col-lg-3 col-md-4 col-sm-12 mt-4">
                    <div class="faculty_box_inner">
                        <div class="faculty_profile">
                            <img src="{{ asset('assets/images/faculty/Richa_photo-modified.webp') }}" alt="Dr. Richa Minocha"
                                class="img-fluid normal-img">
                            <img src="{{ asset('assets/images/faculty/Richa_photo.webp') }}" alt="Dr. Richa Minocha"
                                class="img-fluid hover-img">
                        </div>
                        <div class="faculty_content_box">
                            <div class="faculty_name">Dr. Richa Minocha</div>
                            <div class="faculty_position">Associate Professor</div>
                            <a class="faculty_mail" href="mailto:richa.minocha@ssla.edu.in">
                                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="14" height="14" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="M467 76H45C20.137 76 0 96.262 0 121v270c0 24.885 20.285 45 45 45h422c24.655 0 45-20.03 45-45V121c0-24.694-20.057-45-45-45m-6.302 30L287.82 277.967c-8.5 8.5-19.8 13.18-31.82 13.18s-23.32-4.681-31.848-13.208L51.302 106zM30 384.894V127.125L159.638 256.08zM51.321 406l129.587-128.763 22.059 21.943c14.166 14.166 33 21.967 53.033 21.967s38.867-7.801 53.005-21.939l22.087-21.971L460.679 406zM482 384.894 352.362 256.08 482 127.125z" fill="#007382" opacity="1" data-original="#000000" class=""></path></g></svg>
                                richa.minocha@ssla.edu.in
                            </a>
                            <div class="know_more_btn"><a href="{{url('/richa-minocha')}}">Read More</a></div>
                        </div>
                    </div>
                </div>

                <!-- Dr. Suchetana Banerjee -->
                <div class="col-lg-3 col-md-4 col-sm-12 mt-4">
                    <div class="faculty_box_inner">
                        <div class="faculty_profile">
                            <img src="{{ asset('assets/images/faculty/Suchetana Banerjee_photo-modified.webp') }}" alt="Dr. Suchetana Banerjee"
                                class="img-fluid normal-img">
                            <img src="{{ asset('assets/images/faculty/Suchetana Banerjee_photo.webp') }}" alt="Dr. Suchetana Banerjee"
                                class="img-fluid hover-img">
                        </div>
                        <div class="faculty_content_box">
                            <div class="faculty_name">Dr. Suchetana Banerjee</div>
                            <div class="faculty_position">Assistant Professor</div>
                            <a class="faculty_mail" href="mailto:suchetana.banerjee@ssla.edu.in">
                                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="14" height="14" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="M467 76H45C20.137 76 0 96.262 0 121v270c0 24.885 20.285 45 45 45h422c24.655 0 45-20.03 45-45V121c0-24.694-20.057-45-45-45m-6.302 30L287.82 277.967c-8.5 8.5-19.8 13.18-31.82 13.18s-23.32-4.681-31.848-13.208L51.302 106zM30 384.894V127.125L159.638 256.08zM51.321 406l129.587-128.763 22.059 21.943c14.166 14.166 33 21.967 53.033 21.967s38.867-7.801 53.005-21.939l22.087-21.971L460.679 406zM482 384.894 352.362 256.08 482 127.125z" fill="#007382" opacity="1" data-original="#000000" class=""></path></g></svg>
                                suchetana.banerjee@ssla.edu.in
                            </a>
                            <div class="know_more_btn"><a href="{{url('/suchetana-banerjee')}}">Read More</a></div>
                        </div>
                    </div>
                </div>

                <!-- Dr. Sulakshna Sen -->
                <div class="col-lg-3 col-md-4 col-sm-12 mt-4">
                    <div class="faculty_box_inner">
                        <div class="faculty_profile">
                            <img src="{{ asset('assets/images/faculty/sulakshna.png') }}" alt="Dr. Sulakshna Sen"
                                class="img-fluid normal-img">
                            <img src="{{ asset('assets/images/faculty/Dr. Sulakshana Sen.png') }}" alt="Dr. Sulakshna Sen"
                                class="img-fluid hover-img">
                        </div>
                        <div class="faculty_content_box">
                            <div class="faculty_name">Dr. Sulakshna Sen</div>
                            <div class="faculty_position">Assistant Professor</div>
                            <a class="faculty_mail" href="mailto: sulakshana@ssla.edu.in">
                                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="14" height="14" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="M467 76H45C20.137 76 0 96.262 0 121v270c0 24.885 20.285 45 45 45h422c24.655 0 45-20.03 45-45V121c0-24.694-20.057-45-45-45m-6.302 30L287.82 277.967c-8.5 8.5-19.8 13.18-31.82 13.18s-23.32-4.681-31.848-13.208L51.302 106zM30 384.894V127.125L159.638 256.08zM51.321 406l129.587-128.763 22.059 21.943c14.166 14.166 33 21.967 53.033 21.967s38.867-7.801 53.005-21.939l22.087-21.971L460.679 406zM482 384.894 352.362 256.08 482 127.125z" fill="#007382" opacity="1" data-original="#000000" class=""></path></g></svg>
                                sulakshana@ssla.edu.in
                            </a>
                            <div class="know_more_btn"><a href="{{url('/sulakshna-sen')}}">Read More</a></div>
                        </div>
                    </div>
                </div>

                <!-- Dr. Vasudev Menon -->
                <div class="col-lg-3 col-md-4 col-sm-12 mt-4">
                    <div class="faculty_box_inner">
                        <div class="faculty_profile">
                            <img src="{{ asset('assets/images/faculty/Vasudev-Menon_Photo-modified.webp') }}" alt="Dr. Vasudev Menon"
                                class="img-fluid normal-img">
                            <img src="{{ asset('assets/images/faculty/Vasudev-Menon_Photo.webp') }}" alt="Dr. Vasudev Menon"
                                class="img-fluid hover-img">
                        </div>
                        <div class="faculty_content_box">
                            <div class="faculty_name">Dr. Vasudev Menon</div>
                            <div class="faculty_position">Assistant Professor</div>
                            <a class="faculty_mail" href="mailto:vasudev.menon@ssla.edu.in">
                                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="14" height="14" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="M467 76H45C20.137 76 0 96.262 0 121v270c0 24.885 20.285 45 45 45h422c24.655 0 45-20.03 45-45V121c0-24.694-20.057-45-45-45m-6.302 30L287.82 277.967c-8.5 8.5-19.8 13.18-31.82 13.18s-23.32-4.681-31.848-13.208L51.302 106zM30 384.894V127.125L159.638 256.08zM51.321 406l129.587-128.763 22.059 21.943c14.166 14.166 33 21.967 53.033 21.967s38.867-7.801 53.005-21.939l22.087-21.971L460.679 406zM482 384.894 352.362 256.08 482 127.125z" fill="#007382" opacity="1" data-original="#000000" class=""></path></g></svg>
                                vasudev.menon@ssla.edu.in
                            </a>
                            <div class="know_more_btn"><a href="{{url('/vasudev-menon')}}">Read More</a></div>
                        </div>
                    </div>
                </div>

                <!-- Dr. Kishori Kasat -->
                <div class="col-lg-3 col-md-4 col-sm-12 mt-4">
                    <div class="faculty_box_inner">
                        <div class="faculty_profile">
                            <img src="{{ asset('assets/images/faculty/faculty-11-modified.webp') }}" alt="Dr. Kishori Kasat"
                                class="img-fluid normal-img">
                            <img src="{{ asset('assets/images/faculty/faculty-11.webp') }}" alt="Dr. Kishori Kasat"
                                class="img-fluid hover-img">
                        </div>
                        <div class="faculty_content_box">
                            <div class="faculty_name">Dr. Kishori Kasat</div>
                            <div class="faculty_position">Associate Professor</div>
                            <a class="faculty_mail" href="mailto:kishori.kasat@ssla.edu.in">
                                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="14" height="14" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="M467 76H45C20.137 76 0 96.262 0 121v270c0 24.885 20.285 45 45 45h422c24.655 0 45-20.03 45-45V121c0-24.694-20.057-45-45-45m-6.302 30L287.82 277.967c-8.5 8.5-19.8 13.18-31.82 13.18s-23.32-4.681-31.848-13.208L51.302 106zM30 384.894V127.125L159.638 256.08zM51.321 406l129.587-128.763 22.059 21.943c14.166 14.166 33 21.967 53.033 21.967s38.867-7.801 53.005-21.939l22.087-21.971L460.679 406zM482 384.894 352.362 256.08 482 127.125z" fill="#007382" opacity="1" data-original="#000000" class=""></path></g></svg>
                                kishori.kasat@ssla.edu.in
                            </a>
                            <div class="know_more_btn"><a href="{{url('/kishori-kasat')}}">Read More</a></div>
                        </div>
                    </div>
                </div>

                <!-- Prof. Uday Sinha -->
                <div class="col-lg-3 col-md-4 col-sm-12 mt-4">
                    <div class="faculty_box_inner">
                        <div class="faculty_profile">
                            <img src="{{ asset('assets/images/faculty/Uday_Sinha_photo-modified.webp') }}" alt="Prof. Uday Sinha"
                                class="img-fluid normal-img">
                            <img src="{{ asset('assets/images/faculty/Uday_Sinha_photo.webp') }}" alt="Prof. Uday Sinha"
                                class="img-fluid hover-img">
                        </div>

                        <div class="faculty_content_box">
                            <div class="faculty_name">Mr. Uday Sinha</div>
                            <div class="faculty_position">Assistant Professor</div>

                            <a class="faculty_mail" href="mailto:uday.sinha@ssla.edu.in">
                                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="14" height="14" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="M467 76H45C20.137 76 0 96.262 0 121v270c0 24.885 20.285 45 45 45h422c24.655 0 45-20.03 45-45V121c0-24.694-20.057-45-45-45m-6.302 30L287.82 277.967c-8.5 8.5-19.8 13.18-31.82 13.18s-23.32-4.681-31.848-13.208L51.302 106zM30 384.894V127.125L159.638 256.08zM51.321 406l129.587-128.763 22.059 21.943c14.166 14.166 33 21.967 53.033 21.967s38.867-7.801 53.005-21.939l22.087-21.971L460.679 406zM482 384.894 352.362 256.08 482 127.125z" fill="#007382" opacity="1" data-original="#000000" class=""></path></g></svg>
                                uday.sinha@ssla.edu.in
                            </a>

                            <div class="know_more_btn">
                                <a href="{{url('/uday-sinha')}}">Read More</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Dr. Manoranjan Ghosh -->
                <div class="col-lg-3 col-md-4 col-sm-12 mt-4">
                    <div class="faculty_box_inner">
                        <div class="faculty_profile">
                            <img src="{{ asset('assets/images/faculty/manoranjanbw.png') }}" alt="Dr. Manoranjan Ghosh"
                                class="img-fluid normal-img">
                            <img src="{{ asset('assets/images/faculty/manoranjan.png') }}" alt="Dr. Manoranjan Ghosh"
                                class="img-fluid hover-img">
                        </div>
                        <div class="faculty_content_box">
                            <div class="faculty_name">Dr. Manoranjan Ghosh</div>
                            <div class="faculty_position">Assistant Professor</div>
                            <a class="faculty_mail" href="mailto:manoranjan.ghosh@ssla.edu.in">
                                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="14" height="14" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="M467 76H45C20.137 76 0 96.262 0 121v270c0 24.885 20.285 45 45 45h422c24.655 0 45-20.03 45-45V121c0-24.694-20.057-45-45-45m-6.302 30L287.82 277.967c-8.5 8.5-19.8 13.18-31.82 13.18s-23.32-4.681-31.848-13.208L51.302 106zM30 384.894V127.125L159.638 256.08zM51.321 406l129.587-128.763 22.059 21.943c14.166 14.166 33 21.967 53.033 21.967s38.867-7.801 53.005-21.939l22.087-21.971L460.679 406zM482 384.894 352.362 256.08 482 127.125z" fill="#007382" opacity="1" data-original="#000000" class=""></path></g></svg>
                                manoranjan.ghosh@ssla.edu.in
                            </a>
                            <div class="know_more_btn"><a href="{{url('/manoranjan-ghosh')}}">Read More</a></div>
                        </div>
                    </div>
                </div>

                <!-- Dr. Damini Kulkarni -->
                <div class="col-lg-3 col-md-4 col-sm-12 mt-4">
                    <div class="faculty_box_inner">
                        <div class="faculty_profile">
                            <img src="{{ asset('assets/images/faculty/damini.png') }}" alt=" Dr. Damini Kulkarni"
                                class="img-fluid normal-img">
                            <img src="{{ asset('assets/images/faculty/faculty-6.webp') }}" alt=" Dr. Damini Kulkarni"
                                class="img-fluid hover-img">
                        </div>

                        <div class="faculty_content_box">
                            <div class="faculty_name">Dr. Damini Kulkarni</div>
                            <div class="faculty_position">Assistant Professor</div>

                            <a class="faculty_mail" href="mailto:damini.kulkarni@ssla.edu.in">
                                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="14" height="14" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="M467 76H45C20.137 76 0 96.262 0 121v270c0 24.885 20.285 45 45 45h422c24.655 0 45-20.03 45-45V121c0-24.694-20.057-45-45-45m-6.302 30L287.82 277.967c-8.5 8.5-19.8 13.18-31.82 13.18s-23.32-4.681-31.848-13.208L51.302 106zM30 384.894V127.125L159.638 256.08zM51.321 406l129.587-128.763 22.059 21.943c14.166 14.166 33 21.967 53.033 21.967s38.867-7.801 53.005-21.939l22.087-21.971L460.679 406zM482 384.894 352.362 256.08 482 127.125z" fill="#007382" opacity="1" data-original="#000000" class=""></path></g></svg>
                                damini.kulkarni@ssla.edu.in
                            </a>

                            <div class="know_more_btn">
                                <a href="{{url('/damini-kulkarni')}}">Read More</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Dr. Gitanjali Roy -->
                <div class="col-lg-3 col-md-4 col-sm-12 mt-4">
                    <div class="faculty_box_inner">
                        <div class="faculty_profile">
                            <img src="{{ asset('assets/images/faculty/Dr. Gitanjali Royb.webp') }}" alt="Dr. Gitanjali Roy"
                                class="img-fluid normal-img">
                            <img src="{{ asset('assets/images/faculty/Dr. Gitanjali Roy.webp') }}" alt="Dr. Gitanjali Roy"
                                class="img-fluid hover-img">
                        </div>

                        <div class="faculty_content_box">
                            <div class="faculty_name">Dr. Gitanjali Roy</div>
                            <div class="faculty_position">Assistant Professor</div>

                            <a class="faculty_mail" href="mailto:gitanjali.roy@ssla.edu.in">
                                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="14" height="14" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="M467 76H45C20.137 76 0 96.262 0 121v270c0 24.885 20.285 45 45 45h422c24.655 0 45-20.03 45-45V121c0-24.694-20.057-45-45-45m-6.302 30L287.82 277.967c-8.5 8.5-19.8 13.18-31.82 13.18s-23.32-4.681-31.848-13.208L51.302 106zM30 384.894V127.125L159.638 256.08zM51.321 406l129.587-128.763 22.059 21.943c14.166 14.166 33 21.967 53.033 21.967s38.867-7.801 53.005-21.939l22.087-21.971L460.679 406zM482 384.894 352.362 256.08 482 127.125z" fill="#007382" opacity="1" data-original="#000000" class=""></path></g></svg>
                                gitanjali.roy@ssla.edu.in
                            </a>

                            <div class="know_more_btn">
                                <a href="{{url('/gitanjali-roy')}}">Read More</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Dr. Esha Prasad -->
                <div class="col-lg-3 col-md-4 col-sm-12 mt-4">
                    <div class="faculty_box_inner">
                        <div class="faculty_profile">
                            <img src="{{ asset('assets/images/faculty/Esha_Prasad_photo-modified.webp') }}" alt="Dr. Esha Prasad"
                                class="img-fluid normal-img">
                            <img src="{{ asset('assets/images/faculty/Esha_Prasad_photo.webp') }}" alt="Dr. Esha Prasad"
                                class="img-fluid hover-img">
                        </div>

                        <div class="faculty_content_box">
                            <div class="faculty_name">Dr. Esha Prasad</div>
                            <div class="faculty_position">Assistant Professor</div>

                            <a class="faculty_mail" href="mailto:esha.prasad@ssla.edu.in">
                                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="14" height="14" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="M467 76H45C20.137 76 0 96.262 0 121v270c0 24.885 20.285 45 45 45h422c24.655 0 45-20.03 45-45V121c0-24.694-20.057-45-45-45m-6.302 30L287.82 277.967c-8.5 8.5-19.8 13.18-31.82 13.18s-23.32-4.681-31.848-13.208L51.302 106zM30 384.894V127.125L159.638 256.08zM51.321 406l129.587-128.763 22.059 21.943c14.166 14.166 33 21.967 53.033 21.967s38.867-7.801 53.005-21.939l22.087-21.971L460.679 406zM482 384.894 352.362 256.08 482 127.125z" fill="#007382" opacity="1" data-original="#000000" class=""></path></g></svg>
                                esha.prasad@ssla.edu.in
                            </a>

                            <div class="know_more_btn">
                                <a href="{{url('/esha-prasad')}}">Read More</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Dr. Debapriya Ganguly -->
                <div class="col-lg-3 col-md-4 col-sm-12 mt-4">
                    <div class="faculty_box_inner">
                        <div class="faculty_profile">
                            <img src="{{ asset('assets/images/faculty/Debapriya_photo-modified.webp') }}" alt="Dr.Debapriya Ganguly"
                                class="img-fluid normal-img">
                            <img src="{{ asset('assets/images/faculty/Debapriya_photo.webp') }}" alt="Dr. Debapriya Ganguly"
                                class="img-fluid hover-img">
                        </div>

                        <div class="faculty_content_box">
                            <div class="faculty_name">Dr. Debapriya Ganguly</div>
                            <div class="faculty_position">Assistant Professor</div>

                            <a class="faculty_mail" href="mailto:debapriya.ganguly@ssla.edu.in ">
                                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="14" height="14" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="M467 76H45C20.137 76 0 96.262 0 121v270c0 24.885 20.285 45 45 45h422c24.655 0 45-20.03 45-45V121c0-24.694-20.057-45-45-45m-6.302 30L287.82 277.967c-8.5 8.5-19.8 13.18-31.82 13.18s-23.32-4.681-31.848-13.208L51.302 106zM30 384.894V127.125L159.638 256.08zM51.321 406l129.587-128.763 22.059 21.943c14.166 14.166 33 21.967 53.033 21.967s38.867-7.801 53.005-21.939l22.087-21.971L460.679 406zM482 384.894 352.362 256.08 482 127.125z" fill="#007382" opacity="1" data-original="#000000" class=""></path></g></svg>
                                debapriya.ganguly@ssla.edu.in
                            </a>

                            <div class="know_more_btn">
                                <a href="{{url('/debapriya-ganguly')}}">Read More</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- -Dr Anurupa Ghatge -->
                <div class="col-lg-3 col-md-4 col-sm-12 mt-4">
                    <div class="faculty_box_inner">
                        <div class="faculty_profile">
                            <img src="{{ asset('assets/images/faculty/anurupa-ghatge-modified.webp') }}" alt="Dr.Debapriya Ganguly"
                                class="img-fluid normal-img">
                            <img src="{{ asset('assets/images/faculty/anurupa-ghatge.webp') }}" alt="Dr. Debapriya Ganguly"
                                class="img-fluid hover-img">
                        </div>

                        <div class="faculty_content_box">
                            <div class="faculty_name">Dr. Anurupa Ghatge</div>
                            <div class="faculty_position">Assistant Professor</div>

                            <a class="faculty_mail" href="mailto:Demo@ssla.edu.in">
                                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="14" height="14" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="M467 76H45C20.137 76 0 96.262 0 121v270c0 24.885 20.285 45 45 45h422c24.655 0 45-20.03 45-45V121c0-24.694-20.057-45-45-45m-6.302 30L287.82 277.967c-8.5 8.5-19.8 13.18-31.82 13.18s-23.32-4.681-31.848-13.208L51.302 106zM30 384.894V127.125L159.638 256.08zM51.321 406l129.587-128.763 22.059 21.943c14.166 14.166 33 21.967 53.033 21.967s38.867-7.801 53.005-21.939l22.087-21.971L460.679 406zM482 384.894 352.362 256.08 482 127.125z" fill="#007382" opacity="1" data-original="#000000" class=""></path></g></svg>
                                anurupaghatge583@gmail.com
                            </a>

                            <div class="know_more_btn">
                                <a href="{{url('/anurupa-ghatge')}}">Read More</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Ms. Atiya Fatima -->
                <div class="col-lg-3 col-md-4 col-sm-12 mt-4">
                    <div class="faculty_box_inner">
                        <div class="faculty_profile">
                            <img src="{{ asset('assets/images/faculty/atiya_fatima.png') }}" alt="Ms. Atiya Fatima "
                                class="img-fluid normal-img">
                            <img src="{{ asset('assets/images/faculty/Atiya Fathima.png') }}" alt="Ms. Atiya Fatima "
                                class="img-fluid hover-img">
                        </div>
                        <div class="faculty_content_box">
                            <div class="faculty_name">Ms. Atiya Fatima </div>
                            <div class="faculty_position">Adjunct Faculty</div>
                            <a class="faculty_mail" href="mailto:atiya.fathima@ssla.edu.in">
                                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="14" height="14" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="M467 76H45C20.137 76 0 96.262 0 121v270c0 24.885 20.285 45 45 45h422c24.655 0 45-20.03 45-45V121c0-24.694-20.057-45-45-45m-6.302 30L287.82 277.967c-8.5 8.5-19.8 13.18-31.82 13.18s-23.32-4.681-31.848-13.208L51.302 106zM30 384.894V127.125L159.638 256.08zM51.321 406l129.587-128.763 22.059 21.943c14.166 14.166 33 21.967 53.033 21.967s38.867-7.801 53.005-21.939l22.087-21.971L460.679 406zM482 384.894 352.362 256.08 482 127.125z" fill="#007382" opacity="1" data-original="#000000" class=""></path></g></svg>
                                atiya.fathima@ssla.edu.in
                            </a>
                            <div class="know_more_btn"><a href="{{url('/atiya-fatima')}}">Read More</a></div>
                        </div>
                    </div>
                </div>

                <!-- Dr. Renu Vinod -->
                <div class="col-lg-3 col-md-4 col-sm-12 mt-4">
                    <div class="faculty_box_inner">
                        <div class="faculty_profile">
                            <img src="{{ asset('assets/images/faculty/Renu-Vinod_photo-modified.webp') }}" alt="Dr. Renu Vinod"
                                class="img-fluid normal-img">
                            <img src="{{ asset('assets/images/faculty/Renu-Vinod_photo.webp') }}" alt="Dr. Renu Vinod"
                                class="img-fluid hover-img">
                        </div>
                        <div class="faculty_content_box">
                            <div class="faculty_name">Dr. Renu Vinod</div>
                            <div class="faculty_position">Adjunct Faculty</div>
                            <a class="faculty_mail" href="mailto:renu.vinod@ssla.edu.in">
                                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="14" height="14" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="M467 76H45C20.137 76 0 96.262 0 121v270c0 24.885 20.285 45 45 45h422c24.655 0 45-20.03 45-45V121c0-24.694-20.057-45-45-45m-6.302 30L287.82 277.967c-8.5 8.5-19.8 13.18-31.82 13.18s-23.32-4.681-31.848-13.208L51.302 106zM30 384.894V127.125L159.638 256.08zM51.321 406l129.587-128.763 22.059 21.943c14.166 14.166 33 21.967 53.033 21.967s38.867-7.801 53.005-21.939l22.087-21.971L460.679 406zM482 384.894 352.362 256.08 482 127.125z" fill="#007382" opacity="1" data-original="#000000" class=""></path></g></svg>
                                renu.vinod@ssla.edu.in
                            </a>
                            <div class="know_more_btn"><a href="{{url('/renu-vinod')}}">Read More</a></div>
                        </div>
                    </div>
                </div>

                <!-- Ms. Karishma Modi -->
                <div class="col-lg-3 col-md-4 col-sm-12 mt-4">
                    <div class="faculty_box_inner">
                        <div class="faculty_profile">
                            <img src="{{ asset('assets/images/faculty/Karishma-Modib.png') }}" alt="Ms. Karishma Modi"
                                class="img-fluid normal-img">
                            <img src="{{ asset('assets/images/faculty/Karishma-Modi.webp') }}" alt="Ms. Karishma Modi"
                                class="img-fluid hover-img">
                        </div>
                        <div class="faculty_content_box">
                            <div class="faculty_name">Ms. Karishma Modi</div>
                            <div class="faculty_position">Adjunct Faculty</div>
                            <a class="faculty_mail" href="mailto:karishma.modi@ssla.edu.in">
                                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="14" height="14" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="M467 76H45C20.137 76 0 96.262 0 121v270c0 24.885 20.285 45 45 45h422c24.655 0 45-20.03 45-45V121c0-24.694-20.057-45-45-45m-6.302 30L287.82 277.967c-8.5 8.5-19.8 13.18-31.82 13.18s-23.32-4.681-31.848-13.208L51.302 106zM30 384.894V127.125L159.638 256.08zM51.321 406l129.587-128.763 22.059 21.943c14.166 14.166 33 21.967 53.033 21.967s38.867-7.801 53.005-21.939l22.087-21.971L460.679 406zM482 384.894 352.362 256.08 482 127.125z" fill="#007382" opacity="1" data-original="#000000" class=""></path></g></svg>
                                karishma.modi@ssla.edu.in
                            </a>
                            <div class="know_more_btn"><a href="{{url('/karishma-modi')}}">Read More</a></div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-12 mt-4">
                    <div class="faculty_box_inner">
                        <div class="faculty_profile">
                            <img src="{{ asset('assets/images/faculty/Aditi_Athreya_Photo.webp') }}" alt="Ms. Karishma Modi"
                                class="img-fluid hover-img">
                            <img src="{{ asset('assets/images/faculty/Aditi-Athreya_Photo-modified.webp') }}" alt="Ms. Karishma Modi"
                                class="img-fluid normal-img">

                        </div>
                        <div class="faculty_content_box">
                            <div class="faculty_name">Dr. Aditi Athreya</div>
                            <div class="faculty_position">Assistant Professor</div>
                            <a class="faculty_mail" href="mailto:aditi.athreya@ssla.edu.in ">
                                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="14" height="14" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="M467 76H45C20.137 76 0 96.262 0 121v270c0 24.885 20.285 45 45 45h422c24.655 0 45-20.03 45-45V121c0-24.694-20.057-45-45-45m-6.302 30L287.82 277.967c-8.5 8.5-19.8 13.18-31.82 13.18s-23.32-4.681-31.848-13.208L51.302 106zM30 384.894V127.125L159.638 256.08zM51.321 406l129.587-128.763 22.059 21.943c14.166 14.166 33 21.967 53.033 21.967s38.867-7.801 53.005-21.939l22.087-21.971L460.679 406zM482 384.894 352.362 256.08 482 127.125z" fill="#007382" opacity="1" data-original="#000000" class=""></path></g></svg>
                              aditi.athreya@ssla.edu.in 
                            </a>
                            <div class="know_more_btn"><a href="{{url('/aditi-athreya')}}">Read More</a></div>
                        </div>
                    </div>
                </div>

                <!-- Dr. Silvia Fernandes -->
                <div class="col-lg-3 col-md-4 col-sm-12 mt-4">
                    <div class="faculty_box_inner">
                        <div class="faculty_profile">
                            <img src="{{ asset('assets/images/faculty/Silvia-Fernandes-black.webp') }}" alt="Silvia Fernandes"
                                class="img-fluid normal-img">
                            <img src="{{ asset('assets/images/faculty/Silvia-Fernandes-color.webp') }}" alt="Silvia Fernandes"
                                class="img-fluid hover-img">
                        </div>
                        <div class="faculty_content_box">
                            <div class="faculty_name">Dr. Silvia Fernandes</div>
                            <div class="faculty_position">Assistant Professor</div>
                            <a class="faculty_mail" href="mailto:silvia.fernandes09@gmail.com">
                                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="14" height="14" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="M467 76H45C20.137 76 0 96.262 0 121v270c0 24.885 20.285 45 45 45h422c24.655 0 45-20.03 45-45V121c0-24.694-20.057-45-45-45m-6.302 30L287.82 277.967c-8.5 8.5-19.8 13.18-31.82 13.18s-23.32-4.681-31.848-13.208L51.302 106zM30 384.894V127.125L159.638 256.08zM51.321 406l129.587-128.763 22.059 21.943c14.166 14.166 33 21.967 53.033 21.967s38.867-7.801 53.005-21.939l22.087-21.971L460.679 406zM482 384.894 352.362 256.08 482 127.125z" fill="#007382" opacity="1" data-original="#000000" class=""></path></g></svg>
                                silvia.fernandes09@gmail.com
                            </a>
                            <div class="know_more_btn"><a href="{{url('/silvia-fernandes')}}">Read More</a></div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-12 mt-4">
                <div class="faculty_box_inner">
                    <div class="faculty_profile">
                        <img src="{{ asset('assets/images/faculty/Abhik_photo-modified.webp') }}" alt="Silvia Fernandes"
                            class="img-fluid normal-img">
                        <img src="{{ asset('assets/images/faculty/Abhik_photo.webp') }}" alt="Silvia Fernandes"
                            class="img-fluid hover-img">
                    </div>
                    <div class="faculty_content_box">
                        <div class="faculty_name">Dr. Abhik Bhattacharya  </div>
                        <div class="faculty_position">Assistant Professor</div>
                        <a class="faculty_mail" href="mailto:abhik.bhattacharya@ssla.edu.in">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 16 16">
                                <path
                                    d="M.05 3.555A2 2 0 0 1 2 2h12a2 2 0 0 1 1.95 1.555L8 8.414zM0 4.697v7.104l5.803-3.558zM6.761 8.83l-6.57 4.027A2 2 0 0 0 2 14h12a2 2 0 0 0 1.808-1.144l-6.57-4.027L8 9.586zm3.436-.586L16 11.801V4.697z" />
                            </svg>
                            abhik.bhattacharya@ssla.edu.in  
                        </a>
                        <div class="know_more_btn"><a href="{{url('/abhik-bhattacharya')}}">Read More</a></div>
                    </div>
                </div>
                </div>

                <!-- Dr. Souvik Chatterjee -->
                <div class="col-lg-3 col-md-4 col-sm-12 mt-4">
                    <div class="faculty_box_inner">
                        <div class="faculty_profile">
                            <img src="{{ asset('assets/images/faculty/Souvik-C-black.webp') }}" alt="Dr. Souvik Chatterjee"
                                class="img-fluid normal-img">
                            <img src="{{ asset('assets/images/faculty/Souvik-C.webp') }}" alt="Dr. Souvik Chatterjee"
                                class="img-fluid hover-img">
                        </div>
                        <div class="faculty_content_box">
                            <div class="faculty_name">Dr. Souvik Chatterjee</div>
                            <div class="faculty_position">Assistant Professor</div>
                            <a class="faculty_mail" href="mailto:chatterjeesouvik101@gmail.com">
                                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="14" height="14" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="M467 76H45C20.137 76 0 96.262 0 121v270c0 24.885 20.285 45 45 45h422c24.655 0 45-20.03 45-45V121c0-24.694-20.057-45-45-45m-6.302 30L287.82 277.967c-8.5 8.5-19.8 13.18-31.82 13.18s-23.32-4.681-31.848-13.208L51.302 106zM30 384.894V127.125L159.638 256.08zM51.321 406l129.587-128.763 22.059 21.943c14.166 14.166 33 21.967 53.033 21.967s38.867-7.801 53.005-21.939l22.087-21.971L460.679 406zM482 384.894 352.362 256.08 482 127.125z" fill="#007382" opacity="1" data-original="#000000" class=""></path></g></svg>
                                chatterjeesouvik101@gmail.com
                            </a>
                            <div class="know_more_btn"><a href="{{url('/souvik-chatterjee')}}">Read More</a></div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- Inner section ends  -->
</main>
@include('footer')