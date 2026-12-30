@include('header')
<style>
    /* Financials page only: Scholarships tab spacing */
    .ssla-scholarships-tab .table-heading {
        margin-top: 32px;
        margin-bottom: 8px;
    }

    .ssla-scholarships-tab .table-heading:first-of-type {
        margin-top: 28px;
    }

    .ssla-scholarships-tab .custom_listing ul {
        margin: 0;
    }

    .ssla-scholarships-tab .custom_listing ul li {
        padding-bottom: 8px;
        line-height: 1.5;
    }

    .ssla-scholarships-tab .custom_listing ul li:last-child {
        padding-bottom: 0;
    }

    .ssla-scholarships-tab .custom_listing + p {
        margin-top: 16px;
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
<main class="staff_main research-main-sec">
    <!-- Inner section start -->
    <section class="inner_section main-financials new-main-financials">
        <h1 class="inner__red_heading">Financials</h1>
        <div class="container">
            <div class="inner_tab_mainbox">
                <div class="inner_tab_box">
                    <ul class="nav nav-pills" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" id="contact-tab-1" data-bs-toggle="pill"
                                data-bs-target="#contact-fist-tab" type="button" role="tab"
                                aria-controls="contact-fist-tab" aria-selected="true">Academic Fees</a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" id="contact-tab-3" data-bs-toggle="pill"
                                data-bs-target="#contact-fourth-tab" type="button" role="tab"
                                aria-controls="contact-fourth-tab" aria-selected="false">Scholarships</a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" id="contact-tab-2" data-bs-toggle="pill"
                                data-bs-target="#contact-second-tab" type="button" role="tab"
                                aria-controls="contact-second-tab" aria-selected="false">Refund Policy</a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" id="hostel-tab-2" data-bs-toggle="pill"
                                data-bs-target="#hostel-third-tab" type="button" role="tab"
                                aria-controls="hostel-third-tab" aria-selected="false">Symbiosis Hostel</a>
                        </li>
                    </ul>
                </div>
                <div class="inner_tab_content">
                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="contact-fist-tab" role="tabpanel"
                            aria-labelledby="contact-tab-1" tabindex="0">
                            <div class="research-colloquia-bs">
                                <div class="container">
                                    <!-- Header -->
                                    <div class="row">
                                        <div class="col-lg-12 text-center new_academic_fee_tab_content_content">
                                            <h2 class="inner__subheading">Academic Fees</h2>
                                            <h3 class="h3_inner_heading">Approved Fee Structure for Batch 2027-2031 in the Academic Year 2027-2028</h3>
                                                Approved Fee Structure for Batch 2027-2031 in the Academic Year 2027-2028 - INDIAN STUDENTS
                                            </h3>
                                            <p>
                                                The fees mentioned here are only for the First Year of the programme. Please note that Academic Fees can be increased up to 10% over the duration of the entire programme. Government taxes (if any) would be additional as and when applicable.
                                            </p>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="new_academic_fee_tab_content_box">
                                                <div class="table-responsive mb-2">
                                                    <table class="table">
                                                        <thead>
                                                            <tr>
                                                                <th>Program Fees for Bachelor of Arts (Liberal Arts) Honours with Research / Bachelor of Science (Liberal Arts) Honours with Research</th>
                                                                <th>1st Year Academic Year 2027-28 (Amount in ₹)</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>Academic Fees (Per Annum)</td>
                                                                <td>₹ 5,25,000</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Institute Deposit (Refundable)</td>
                                                                <td>₹ 20,000</td>
                                                            </tr>

                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="table-responsive mb-2">
                                                    <table class="table">
                                                        <thead>
                                                            <tr>
                                                                <th rowspan="2">
                                                                    Installments for Bachelor of Arts (Liberal Arts) Honours with Research / Bachelor of Science (Liberal Arts) Honours with Research
                                                                </th>
                                                                <th colspan="2">
                                                                    1st Year 2027-28 (Amount in ₹)
                                                                </th>
                                                            </tr>
                                                            <tr>
                                                                <th class="rounded-0">1st Installment</th>
                                                                <th class="rounded-0">2nd Installment</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>Academic Fees (Per Annum)</td>
                                                                <td>₹ 2,62,500</td>
                                                                <td>₹ 2,62,500</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Institute Deposit (Refundable)</td>
                                                                <td>₹ 20,000</td>
                                                                <td>-</td>
                                                            </tr>
                                                            <tr>
                                                                <td><strong>Installments</strong></td>
                                                                <td><strong>₹ 2,82,500</strong></td>
                                                                <td><strong>₹ 2,62,500</strong></td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    <div class="last_date_iconbox">
                                                                        <div class="last_date_icon">
                                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                                version="1.1"
                                                                                xmlns:xlink="http://www.w3.org/1999/xlink"
                                                                                width="16" height="16" x="0" y="0"
                                                                                viewBox="0 0 682.667 682.667"
                                                                                style="enable-background:new 0 0 512 512"
                                                                                xml:space="preserve">
                                                                                <g>
                                                                                    <defs>
                                                                                        <clipPath id="a"
                                                                                            clipPathUnits="userSpaceOnUse">
                                                                                            <path d="M0 512h512V0H0Z"
                                                                                                fill="#000000"
                                                                                                opacity="1"
                                                                                                data-original="#000000">
                                                                                            </path>
                                                                                        </clipPath>
                                                                                    </defs>
                                                                                    <g clip-path="url(#a)"
                                                                                        transform="matrix(1.33333 0 0 -1.33333 0 682.667)">
                                                                                        <path
                                                                                            d="M0 0v-74h-482V0c0 16.57 13.43 30 30 30h422C-13.43 30 0 16.57 0 0"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(497 402)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0v80"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(96 392)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0v80"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(256 392)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0v80"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(416 392)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(112 248)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(112 184)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(112 120)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(240 248)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(240 184)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(240 120)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(368 248)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(368 184)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(368 120)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path
                                                                                            d="M0 0h-422c-16.568 0-30 13.432-30 30v332c0 16.568 13.432 30 30 30H0c16.568 0 30-13.432 30-30V30C30 13.432 16.568 0 0 0"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(467 40)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                    </g>
                                                                                </g>
                                                                            </svg>
                                                                        </div>
                                                                        <div class="last_date_text">Last date of payment
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td>At the time of Admission</td>
                                                                <td>25-Nov-27</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="table-responsive mb-2">
                                                    <table class="table">
                                                        <thead>
                                                            <tr>
                                                                <th rowspan="2">
                                                                    Hostel and Mess Fees
                                                                    <span class="table_small_heading">
                                                                        (Subject to campus
                                                                        change/allotment and accommodation type wise,
                                                                        e.g.
                                                                        Single Sharing, Twin Sharing, Triple Sharing,
                                                                        Four
                                                                        Sharing, Dormitory) (The fees indicated herein
                                                                        are
                                                                        for Viman Nagar Campus Only)
                                                                    </span>
                                                                </th>

                                                                <th colspan="3">
                                                                    Amount in ₹ for 1st Year 2027-28
                                                                </th>
                                                            </tr>

                                                            <tr>
                                                                <th class="rounded-0">Total Fees</th>
                                                                <th>1st Installment</th>
                                                                <th class="rounded-0">2nd Installment</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>Mess Fees (Per Annum)</td>
                                                                <td><strong>₹ 1,31,600</strong></td>
                                                                <td>₹ 1,31,600</td>
                                                                <td>-</td>
                                                            </tr>

                                                            <tr>
                                                                <td>Hostel Deposit (Refundable)</td>
                                                                <td><strong>₹ 20,000</strong></td>
                                                                <td>₹ 20,000</td>
                                                                <td>-</td>
                                                            </tr>

                                                            <tr>
                                                                <td>Hostel Fees (Different, Subject to Sharing, Per Annum)</td>
                                                                <td>-</td>
                                                                <td>-</td>
                                                                <td>-</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Single Living - Daffodil hostel (Subject to availability)</td>
                                                                <td><strong>₹ 3,24,500</strong></td>
                                                                <td>₹ 3,24,500</td>
                                                                <td>-</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Twin Sharing - Daffodil hostel</td>
                                                                <td><strong>₹ 2,16,300</strong></td>
                                                                <td>₹ 2,16,300</td>
                                                                <td>-</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Single Living- Daisy hostel (Subject to availability)</td>
                                                                <td><strong>₹ 3,16,700</strong></td>
                                                                <td>₹ 3,16,700</td>
                                                                <td>-</td>
                                                            </tr>

                                                            <tr>
                                                                <td>Three Sharing - Daisy hostel</td>
                                                                <td><strong>₹ 1,81,000</strong></td>
                                                                <td>₹ 1,81,000</td>
                                                                <td>-</td>
                                                            </tr>

                                                            <tr>
                                                                <td>Single Living- Orchid hostel (Subject to availability)</td>
                                                                <td><strong>₹ 3,57,800</strong></td>
                                                                <td>₹ 3,57,800</td>
                                                                <td>-</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Twin Sharing - Orchid hostel</td>
                                                                <td><strong>₹ 2,38,600</strong></td>
                                                                <td>₹ 2,38,600</td>
                                                                <td>-</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Three Sharing - Orchid hostel</td>
                                                                <td><strong>₹ 2,01,300</strong></td>
                                                                <td>₹ 2,01,300</td>
                                                                <td>-</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Single Living- Tulip hostel (Subject to availability)</td>
                                                                <td><strong>₹ 3,57,800</strong></td>
                                                                <td>₹ 3,57,800</td>
                                                                <td>-</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Twin Sharing - Tulip hostel</td>
                                                                <td><strong>₹ 2,38,600</strong></td>
                                                                <td>₹ 2,38,600</td>
                                                                <td>-</td>
                                                            </tr>

                                                            <tr>
                                                                <td>Three Sharing - Tulip hostel</td>
                                                                <td><strong>₹ 2,13,500</strong></td>
                                                                <td>₹ 2,13,500</td>
                                                                <td>-</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Single Living - Kopou hostel (Subject to availability)</td>
                                                                <td><strong>₹ 3,73,600</strong></td>
                                                                <td>₹ 3,73,600</td>
                                                                <td>-</td>
                                                            </tr>

                                                            <tr>
                                                                <td>Three Sharing - Kopou hostel</td>
                                                                <td><strong>₹ 2,13,500</strong></td>
                                                                <td>₹ 2,13,500</td>
                                                                <td>-</td>
                                                            </tr>

                                                            <tr>
                                                                <td>
                                                                    <div class="last_date_iconbox">
                                                                        <div class="last_date_icon">
                                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                                version="1.1"
                                                                                xmlns:xlink="http://www.w3.org/1999/xlink"
                                                                                width="16" height="16" x="0" y="0"
                                                                                viewBox="0 0 682.667 682.667"
                                                                                style="enable-background:new 0 0 512 512"
                                                                                xml:space="preserve">
                                                                                <g>
                                                                                    <defs>
                                                                                        <clipPath id="a"
                                                                                            clipPathUnits="userSpaceOnUse">
                                                                                            <path d="M0 512h512V0H0Z"
                                                                                                fill="#000000"
                                                                                                opacity="1"
                                                                                                data-original="#000000">
                                                                                            </path>
                                                                                        </clipPath>
                                                                                    </defs>
                                                                                    <g clip-path="url(#a)"
                                                                                        transform="matrix(1.33333 0 0 -1.33333 0 682.667)">
                                                                                        <path
                                                                                            d="M0 0v-74h-482V0c0 16.57 13.43 30 30 30h422C-13.43 30 0 16.57 0 0"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(497 402)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0v80"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(96 392)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0v80"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(256 392)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0v80"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(416 392)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(112 248)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(112 184)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(112 120)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(240 248)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(240 184)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(240 120)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(368 248)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(368 184)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(368 120)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path
                                                                                            d="M0 0h-422c-16.568 0-30 13.432-30 30v332c0 16.568 13.432 30 30 30H0c16.568 0 30-13.432 30-30V30C30 13.432 16.568 0 0 0"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(467 40)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                    </g>
                                                                                </g>
                                                                            </svg>
                                                                        </div>
                                                                        <div class="last_date_text">Last date of payment
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td>At the time of Admission</td>
                                                                <td>25-Nov-27</td>
                                                                <td></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <p>
                                                    @Hostel fees and Mess fees can be increased up to 15% each year. Government taxes would be additional as and when applicable.
                                                </p>
                                                <p>
                                                    Academic, Hostel and Mess Fees for the Subsequent year would be communicated before commencement of the next academic year.
                                                </p>
                                                <p>
                                                    Few seats are reserved as Discretionary Quota Seats. Only students with goad academic record and with goad entrance test scares are considered far Discretionary Quota Seats. The fees far Discretionary Quota seats will be double the academic fees of open category as approved by the Fee Structure Committee, ta be paid ta the institute by way of 0nline transfer/demand draft. Once admission is taken in Discretionary Quota, the fees applicable to Discretionary Quota will have to be paid by the student for the entire duration of the programme. No donation or capitation fee is charged for admission to any program at any institute of SIU.
                                                </p>
                                                <h3 class="h3_inner_heading text-center">Approved Fee Structure for Batch 2027-2031 in the Academic Year 2027-2028 - INTERNATIONAL STUDENTS</h3>
                                                <p>
                                                     Note: International students are admitted from two categories and the fees for each are as given below –
                                                </p>
                                                <p>(a) NRI, PIO, OCI Category</p>
                                                <p>(b) Foreign National Category</p>
                                                <p>The fees mentioned here are only for the First Year of the programme. Please note that Academic Fees can be increased up to 10% over the duration of the entire programme. Government taxes (if any) would be additional as and when applicable.</p>
                                                <!-- <p class="text-center">
                                                    (Annexure Il)
                                                </p> -->
                                                <p class="text-center mb-3">
                                                    <span class="table-heading text-center">(a) Fees Payable by the
                                                        students taking admission in NRI,
                                                        PIO, OCI Category.</span>
                                                </p>
                                                <div class="table-responsive mb-2">
                                                    <table class="table">
                                                        <thead>
                                                            <tr>
                                                                <th rowspan="2">
                                                                    Program Fees for Bachelor of Arts (Liberal Arts)
                                                                    Honours with Research / Bachelor of Science (Liberal
                                                                    Arts) Honours with Research
                                                                </th>
                                                                <th>
                                                                    Student taking Admission in
                                                                </th>
                                                            </tr>
                                                            <tr>
                                                                <th class="rounded-0">
                                                                    (b) Foreign National Category <br> 1st Year 2027-28 (Amount in US$)
                                                                </th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>Academic Fees (Per Annum)</td>
                                                                <td>$8,400</td>
                                                            </tr>

                                                            <tr>
                                                                <td>Academic Fees (per Annum) to be paid (A)</td>
                                                                <td>$8,400</td>
                                                            </tr>

                                                            <tr>
                                                                <td>Institute Deposit (Refundable) (B)</td>
                                                                <td>$275</td>
                                                            </tr>

                                                            <tr>
                                                                <td>Administrative Fees (Non-Refundable)</td>
                                                                <td>$550</td>
                                                            </tr>

                                                            <tr>
                                                                <td>Administrative Fees (Non-Refundable) to be paid (C)
                                                                </td>
                                                                <td>$550</td>
                                                            </tr>

                                                            <tr>
                                                                <td><strong>Total Fees to be paid (D) = (A+B+C)</strong>
                                                                </td>
                                                                <td><strong>$9,225</strong></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="table-responsive mb-2">
                                                    <table class="table">
                                                        <thead>
                                                            <tr>
                                                                <th rowspan="2">
                                                                    (b) Installments for Bachelor of Arts (Liberal Arts) Honours with Research / Bachelor of Science (Liberal Arts) Honours with Research students taking Admission in Foreign National Category
                                                                </th>
                                                                <th colspan="3">
                                                                    1st Year 2027-28  (Amount in US$)
                                                                </th>
                                                            </tr>
                                                            <tr>
                                                                <th class="rounded-0">1st Installment</th>
                                                                <th class="rounded-0">2nd Installment</th>
                                                                <th class="rounded-0">3rd Installment</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>Administrative Fees (Non-Refundable)</td>
                                                                <td>$550</td>
                                                                <td>-</td>
                                                                <td>-</td>
                                                            </tr>

                                                            <tr>
                                                                <td>Academic Fees (Per Annum)</td>
                                                                <td>$540</td>
                                                                <td>$3,930</td>
                                                                <td>$3,930</td>
                                                            </tr>

                                                            <tr>
                                                                <td>Institute Deposit (Refundable)</td>
                                                                <td>$275</td>
                                                                <td>-</td>
                                                                <td>-</td>
                                                            </tr>

                                                            <tr>
                                                                <td><strong>Installments</strong></td>
                                                                <td><strong>$1,365</strong></td>
                                                                <td><strong>$3,930</strong></td>
                                                                <td><strong>$3,930</strong></td>
                                                            </tr>

                                                            <tr>
                                                                <td>
                                                                    <div class="last_date_iconbox">
                                                                        <div class="last_date_icon">
                                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                                version="1.1"
                                                                                xmlns:xlink="http://www.w3.org/1999/xlink"
                                                                                width="16" height="16" x="0" y="0"
                                                                                viewBox="0 0 682.667 682.667"
                                                                                style="enable-background:new 0 0 512 512"
                                                                                xml:space="preserve">
                                                                                <g>
                                                                                    <defs>
                                                                                        <clipPath id="a"
                                                                                            clipPathUnits="userSpaceOnUse">
                                                                                            <path d="M0 512h512V0H0Z"
                                                                                                fill="#000000"
                                                                                                opacity="1"
                                                                                                data-original="#000000">
                                                                                            </path>
                                                                                        </clipPath>
                                                                                    </defs>
                                                                                    <g clip-path="url(#a)"
                                                                                        transform="matrix(1.33333 0 0 -1.33333 0 682.667)">
                                                                                        <path
                                                                                            d="M0 0v-74h-482V0c0 16.57 13.43 30 30 30h422C-13.43 30 0 16.57 0 0"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(497 402)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0v80"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(96 392)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0v80"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(256 392)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0v80"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(416 392)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(112 248)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(112 184)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(112 120)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(240 248)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(240 184)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(240 120)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(368 248)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(368 184)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(368 120)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path
                                                                                            d="M0 0h-422c-16.568 0-30 13.432-30 30v332c0 16.568 13.432 30 30 30H0c16.568 0 30-13.432 30-30V30C30 13.432 16.568 0 0 0"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(467 40)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                    </g>
                                                                                </g>
                                                                            </svg>
                                                                        </div>
                                                                        <div class="last_date_text">Last date of payment
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td>At the time of acceptance of ‘Offer Letter’</td>
                                                                <td>At the time of Reporting to SCIE</td>
                                                                <td>25-Nov-27</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="table-responsive mb-2">
                                                    <table class="table">
                                                        <thead>
                                                            <tr>
                                                                <th rowspan="2">
                                                                    (b) Hostel and Mess Fees
                                                                    <span class="table_small_heading">
                                                                        (b) (Subject to campus change/allotment and accommodation type wise, e.g. Single Sharing, Twin Sharing, Triple Sharing, Four Sharing, Dormitory) (The fees indicated herein are for Viman Nagar Campus Only)
                                                                    </span>
                                                                </th>

                                                                <th colspan="3">
                                                                    Student taking Admission in Foreign National
                                                                    Category 1st Year 2027-28  (Amount in US$)
                                                                </th>
                                                            </tr>

                                                            <tr>
                                                                <th class="rounded-0">Total Fees</th>
                                                                <th>1st Installment</th>
                                                                <th class="rounded-0">2nd Installment</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>Mess Fees {Per Annum}</td>
                                                                <td><strong>$1,400</strong></td>
                                                                <td>$1,400</td>
                                                                <td>-</td>
                                                            </tr>

                                                            <tr>
                                                                <td>Hostel Deposit (Refundable)</td>
                                                                <td><strong>$250</strong></td>
                                                                <td>$250</td>
                                                                <td>-</td>
                                                            </tr>

                                                            <tr>
                                                                <td>Hostel Fees (Different, Subject to Sharing, Per Annum)</td>
                                                                <td>-</td>
                                                                <td>-</td>
                                                                <td>-</td>
                                                            </tr>

                                                            <tr>
                                                                <td>Single Living - Daffodil hostel (Subject to availability)</td>
                                                                <td><strong>$3,400</strong></td>
                                                                <td>$3,400</td>
                                                                <td>-</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Twin Sharing - Daffodil hostel</td>
                                                                <td><strong>$2,300</strong></td>
                                                                <td>$2,300</td>
                                                                <td>-</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Single Living - Daisy hostel (Subject to availability)</td>
                                                                <td><strong>$3,400</strong></td>
                                                                <td>$3,400</td>
                                                                <td>-</td>
                                                            </tr>

                                                            <tr>
                                                                <td>Three Sharing - Daisy hostel</td>
                                                                <td><strong>$1,900</strong></td>
                                                                <td>$1,900</td>
                                                                <td>-</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Single Living - Orchid hostel (Subject to availability)</td>
                                                                <td><strong>$3,800</strong></td>
                                                                <td>$3,800</td>
                                                                <td>-</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Twin Sharing - Orchid hostel</td>
                                                                <td><strong>$2,500</strong></td>
                                                                <td>$2,500</td>
                                                                <td>-</td>
                                                            </tr>

                                                            <tr>
                                                                <td>Three Sharing - Orchid hostel</td>
                                                                <td><strong>$2,100</strong></td>
                                                                <td>$2,100</td>
                                                                <td>-</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Single Living – Tulip hostel (Subject to availability)</td>
                                                                <td><strong>$3,800</strong></td>
                                                                <td>$3,800</td>
                                                                <td>-</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Twin Sharing - Tulip hostel</td>
                                                                <td><strong>$2,500</strong></td>
                                                                <td>$2,500</td>
                                                                <td>-</td>
                                                            </tr>

                                                            <tr>
                                                                <td>Three Sharing - Tulip hostel</td>
                                                                <td><strong>$2,300</strong></td>
                                                                <td>$2,300</td>
                                                                <td>-</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Single Living – Kopou hostel (Subject to availability)</td>
                                                                <td><strong>$4,000</strong></td>
                                                                <td>$4,000</td>
                                                                <td>-</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Three Sharing - Kopou hostel</td>
                                                                <td><strong>$2,300</strong></td>
                                                                <td>$2,300</td>
                                                                <td>-</td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    <div class="last_date_iconbox">
                                                                        <div class="last_date_icon">
                                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                                version="1.1"
                                                                                xmlns:xlink="http://www.w3.org/1999/xlink"
                                                                                width="16" height="16" x="0" y="0"
                                                                                viewBox="0 0 682.667 682.667"
                                                                                style="enable-background:new 0 0 512 512"
                                                                                xml:space="preserve">
                                                                                <g>
                                                                                    <defs>
                                                                                        <clipPath id="a"
                                                                                            clipPathUnits="userSpaceOnUse">
                                                                                            <path d="M0 512h512V0H0Z"
                                                                                                fill="#000000"
                                                                                                opacity="1"
                                                                                                data-original="#000000">
                                                                                            </path>
                                                                                        </clipPath>
                                                                                    </defs>
                                                                                    <g clip-path="url(#a)"
                                                                                        transform="matrix(1.33333 0 0 -1.33333 0 682.667)">
                                                                                        <path
                                                                                            d="M0 0v-74h-482V0c0 16.57 13.43 30 30 30h422C-13.43 30 0 16.57 0 0"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(497 402)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0v80"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(96 392)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0v80"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(256 392)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0v80"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(416 392)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(112 248)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(112 184)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(112 120)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(240 248)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(240 184)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(240 120)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(368 248)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(368 184)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(368 120)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path
                                                                                            d="M0 0h-422c-16.568 0-30 13.432-30 30v332c0 16.568 13.432 30 30 30H0c16.568 0 30-13.432 30-30V30C30 13.432 16.568 0 0 0"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(467 40)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                    </g>
                                                                                </g>
                                                                            </svg>
                                                                        </div>
                                                                        <div class="last_date_text">Last date of payment
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td></td>
                                                                <td>At the time of Reporting to SCIE</td>
                                                                <td>25-Nov-27</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <p class="text-center mb-3">
                                                    <span class="table-heading text-center">
                                                        (b) Fees Payable by the students taking admission in Foreign
                                                        National Category.
                                                    </span>
                                                </p>
                                                <div class="table-responsive mb-2">
                                                    <table class="table">
                                                        <thead>
                                                            <tr>
                                                                <th rowspan="2">
                                                                    Program Fees for Bachelor of Arts (Liberal Arts)
                                                                    Honours with Research / Bachelor of Science (Liberal
                                                                    Arts) Honours with Research
                                                                </th>
                                                                <th>
                                                                    Student taking Admission in
                                                                </th>
                                                            </tr>
                                                            <tr>
                                                                <th class="rounded-0">(b) Foreign National Category 1st
                                                                    Year 2027-28 (Amount in US$)</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>Academic Fees (Per Annum)</td>
                                                                <td>$8,400</td>
                                                            </tr>

                                                            <tr>
                                                                <td>Less: Symbiosis Golden Jubilee Scholarship to
                                                                    Foreign National Students</td>
                                                                <td>$7,100</td>
                                                            </tr>

                                                            <tr>
                                                                <td>Academic Fees (per Annum) to be paid (A)</td>
                                                                <td>$1,300</td>
                                                            </tr>

                                                            <tr>
                                                                <td>Institute Deposit (Refundable) (B)</td>
                                                                <td>$275</td>
                                                            </tr>

                                                            <tr>
                                                                <td>Administrative Fees (Non-Refundable)</td>
                                                                <td>$550</td>
                                                            </tr>

                                                            <tr>
                                                                <td>Less: 50% Fee Concession on Administrative Fees</td>
                                                                <td>$275</td>
                                                            </tr>

                                                            <tr>
                                                                <td>Administrative Fees (Non-Refundable) to be paid (C)
                                                                </td>
                                                                <td>$550</td>
                                                            </tr>

                                                            <tr>
                                                                <td><strong>Total Fees to be paid (D)= (A+B+C)</strong>
                                                                </td>
                                                                <td><strong>$1,850</strong></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="table-responsive mb-2">
                                                    <table class="table">
                                                        <thead>
                                                            <tr>
                                                                <th rowspan="2">
                                                                    b) Installments for Bachelor of Arts (Liberal Arts) Honours with Research / Bachelor of Science (Liberal Arts) Honours with Research students taking Admission in Foreign National Category
                                                                </th>
                                                                <th colspan="3">
                                                                    1st Year 2027-28 (Amount in $)
                                                                </th>
                                                            </tr>
                                                            <tr>
                                                                <th class="rounded-0">1st Installment</th>
                                                                <th class="rounded-0">2nd Installment</th>
                                                                <th class="rounded-0">3rd Installment</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>Administrative Fees (Non-Refundable)</td>
                                                                <td>$275</td>
                                                                <td>-</td>
                                                                <td>-</td>
                                                            </tr>

                                                            <tr>
                                                                <td>Academic Fees (Per Annum)</td>
                                                                <td>$815</td>
                                                                <td>$240</td>
                                                                <td>$245</td>
                                                            </tr>

                                                            <tr>
                                                                <td>Institute Deposit (Refundable)</td>
                                                                <td>$275</td>
                                                                <td>-</td>
                                                                <td>-</td>
                                                            </tr>

                                                            <tr>
                                                                <td><strong>Installments</strong></td>
                                                                <td><strong>$1,365</strong></td>
                                                                <td><strong>$240</strong></td>
                                                                <td><strong>$245</strong></td>
                                                            </tr>

                                                            <tr>
                                                                <td>
                                                                    <div class="last_date_iconbox">
                                                                        <div class="last_date_icon">
                                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                                version="1.1"
                                                                                xmlns:xlink="http://www.w3.org/1999/xlink"
                                                                                width="16" height="16" x="0" y="0"
                                                                                viewBox="0 0 682.667 682.667"
                                                                                style="enable-background:new 0 0 512 512"
                                                                                xml:space="preserve">
                                                                                <g>
                                                                                    <defs>
                                                                                        <clipPath id="a"
                                                                                            clipPathUnits="userSpaceOnUse">
                                                                                            <path d="M0 512h512V0H0Z"
                                                                                                fill="#000000"
                                                                                                opacity="1"
                                                                                                data-original="#000000">
                                                                                            </path>
                                                                                        </clipPath>
                                                                                    </defs>
                                                                                    <g clip-path="url(#a)"
                                                                                        transform="matrix(1.33333 0 0 -1.33333 0 682.667)">
                                                                                        <path
                                                                                            d="M0 0v-74h-482V0c0 16.57 13.43 30 30 30h422C-13.43 30 0 16.57 0 0"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(497 402)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0v80"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(96 392)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0v80"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(256 392)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0v80"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(416 392)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(112 248)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(112 184)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(112 120)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(240 248)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(240 184)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(240 120)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(368 248)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(368 184)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(368 120)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path
                                                                                            d="M0 0h-422c-16.568 0-30 13.432-30 30v332c0 16.568 13.432 30 30 30H0c16.568 0 30-13.432 30-30V30C30 13.432 16.568 0 0 0"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(467 40)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                    </g>
                                                                                </g>
                                                                            </svg>
                                                                        </div>
                                                                        <div class="last_date_text">Last date of payment
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td>At the time of acceptance of ‘Offer Letter’</td>
                                                                <td>At the time of Reporting to SCIE</td>
                                                                <td>25-Nov-27</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="table-responsive">
                                                    <table class="table">
                                                        <thead>
                                                            <tr>
                                                                <th rowspan="2">
                                                                    (a) Hostel and Mess Fees
                                                                    <span class="table_small_heading">
                                                                        (b) (Subject to campus change/allotment and accommodation type wise, e.g. Single Sharing, Twin Sharing, Triple Sharing, Four Sharing, Dormitory) (The fees indicated herein are for Viman Nagar Campus Only)
                                                                    </span>
                                                                </th>
                                                                <th colspan="3">
                                                                    Student taking Admission in Foreign National
                                                                    Category 1st Year 2027-28 (Amount in US$)
                                                                </th>
                                                            </tr>
                                                            <tr>
                                                                <th class="rounded-0">Total Fees</th>
                                                                <th class="rounded-0">1st Installment</th>
                                                                <th class="rounded-0">2nd Installment</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>Mess Fees {Per Annum}</td>
                                                                <td><strong>$560</strong></td>
                                                                <td>$560</td>
                                                                <td>-</td>
                                                            </tr>

                                                            <tr>
                                                                <td>Hostel Deposit (Refundable)</td>
                                                                <td><strong>$250</strong></td>
                                                                <td>$250</td>
                                                                <td>-</td>
                                                            </tr>

                                                            <tr>
                                                                <td>Hostel Fees (Different, Subject to Sharing, Per Annum)</td>
                                                                <td>-</td>
                                                                <td>-</td>
                                                                <td>-</td>
                                                            </tr>

                                                            <tr>
                                                                <td>Twin Sharing - Daffodil hostel</td>
                                                                <td><strong>$650</strong></td>
                                                                <td>$650</td>
                                                                <td>-</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Three Sharing - Daisy hostel</td>
                                                                <td><strong>$650</strong></td>
                                                                <td>$650</td>
                                                                <td>-</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Twin Sharing - Orchid hostel</td>
                                                                <td><strong>$650</strong></td>
                                                                <td>$650</td>
                                                                <td>-</td>
                                                            </tr>

                                                            <tr>
                                                                <td>Three Sharing - Orchid hostel</td>
                                                                <td><strong>$650</strong></td>
                                                                <td>$650</td>
                                                                <td>-</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Twin Sharing - Tulip hostel</td>
                                                                <td><strong>$650</strong></td>
                                                                <td>$650</td>
                                                                <td>-</td>
                                                            </tr>

                                                            <tr>
                                                                <td>Three Sharing - Tulip hostel</td>
                                                                <td><strong>$650</strong></td>
                                                                <td>$650</td>
                                                                <td>-</td>
                                                            </tr>
                                                        
                                                            <tr>
                                                                <td>Three Sharing - Kopou hostel</td>
                                                                <td><strong>$650</strong></td>
                                                                <td>$650</td>
                                                                <td>-</td>
                                                            </tr>

                                                            <tr>
                                                                <td colspan="2">
                                                                    <div class="last_date_iconbox">
                                                                        <div class="last_date_icon">
                                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                                version="1.1"
                                                                                xmlns:xlink="http://www.w3.org/1999/xlink"
                                                                                width="16" height="16" x="0" y="0"
                                                                                viewBox="0 0 682.667 682.667"
                                                                                style="enable-background:new 0 0 512 512"
                                                                                xml:space="preserve">
                                                                                <g>
                                                                                    <defs>
                                                                                        <clipPath id="a"
                                                                                            clipPathUnits="userSpaceOnUse">
                                                                                            <path d="M0 512h512V0H0Z"
                                                                                                fill="#000000"
                                                                                                opacity="1"
                                                                                                data-original="#000000">
                                                                                            </path>
                                                                                        </clipPath>
                                                                                    </defs>
                                                                                    <g clip-path="url(#a)"
                                                                                        transform="matrix(1.33333 0 0 -1.33333 0 682.667)">
                                                                                        <path
                                                                                            d="M0 0v-74h-482V0c0 16.57 13.43 30 30 30h422C-13.43 30 0 16.57 0 0"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(497 402)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0v80"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(96 392)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0v80"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(256 392)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0v80"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(416 392)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(112 248)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(112 184)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(112 120)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(240 248)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(240 184)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(240 120)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(368 248)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(368 184)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path d="M0 0h32"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(368 120)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                        <path
                                                                                            d="M0 0h-422c-16.568 0-30 13.432-30 30v332c0 16.568 13.432 30 30 30H0c16.568 0 30-13.432 30-30V30C30 13.432 16.568 0 0 0"
                                                                                            style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"
                                                                                            transform="translate(467 40)"
                                                                                            fill="none" stroke="#000000"
                                                                                            stroke-width="30"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-miterlimit="10"
                                                                                            stroke-dasharray="none"
                                                                                            stroke-opacity="1"
                                                                                            data-original="#000000">
                                                                                        </path>
                                                                                    </g>
                                                                                </g>
                                                                            </svg>
                                                                        </div>
                                                                        <div class="last_date_text">Last date of payment
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td>At the time of Reporting to SCIE</td>
                                                                <td>25-Nov-27</td>

                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <p class="">
                                                    # ONLY Foreign National Students taking Admission in the year 2027 for the Batch 2027-2031, will be eligible for the Symbiosis Golden Jubilee Scholarships. Designed to celebrate 50 glorious years of Symbiosis being established to offer quality education to foreign national students, these include:
                                                </p>
                                                <div class="custom_listing">
                                                    <ul>
                                                        <li>100 Symbiosis Golden Jubilee Full Academic Scholarships with need-based reduced hostel fees for foreign national students from developing African- Asian countries.</li>
                                                        <li>100 Golden Jubilee Free-ships for academically and financially deserving foreign national students from conflict ridden/war affected regions by giving them an opportunity to study at SIU by covering not only the cost of all academic fees but also the hostel and mess/food fees (lodging and boarding).</li>
                                                        <li>Concessional Hostel fees are applicable to Foreign National students@ 650$ per annum.</li>
                                                        <li>Concessional Mess fees are applicable to Foreign National students @560$ mentioned above.</li>
                                                    </ul>
                                                </div>
                                                <p class="mt-3">
                                                    Academic, Hostel and Mess Fees for the Subsequent year would be communicated before commencement of the next academic year.
                                                </p>
                                                <p class="m-0">
                                                    @Hostel fees can be increased up to 15% each year and Mess Fees can be increased up to 10% each year. Government taxes would be additional as and when applicable. # # 50% Concession will begiven only to the Foreign National students on Administrative Fees.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="contact-fourth-tab" role="tabpanel"
                            aria-labelledby="contact-tab-3" tabindex="0">
                            <div class="rw-academic-modern ssla-scholarships-tab">
                                <div class="container">
                                    <!-- Header -->
                                    <div class="row">
                                        <div class="col-lg-12 text-center">
                                            <h2 class="inner__subheading" data-aos="fade-up">Scholarships
                                            </h2>
                                        </div>
                                    </div>
                                    <!-- Content -->
                                     <p>Symbiosis International (Deemed University) has various scholarship schemes to reward meritorious students.</p>
                                    <h3 class="table-heading">Scholarship Policy</h3>
                                    <p>
                                        With the objective of encouraging meritorious students and academic excellence, Scholarships/ Awards are offered to deserving students of the University by the Symbiosis Society Foundation.
                                    </p>
                                    <h3 class="table-heading">SSLA</h3>
                                    <p>
                                        SSLA awards merit scholarship under SIU policy for all our undergraduate programmes. The following are the details of the Scholarship for Academic Excellence at SSLA.
                                    </p>
                                    <h3 class="table-heading">The Scheme</h3>
                                    <p>
                                        Merit Scholarship for Semester / Annual Toppers - (Post Graduate & Undergraduate programmes)
                                    </p>
                                    <h3 class="table-heading">Applicability and Commencement: This scholarship is applicable to:</h3>
                                    <div class="custom_listing">
                                        <ul>
                                            <li>All UG / PG degree programmes which follow semester pattern.</li>
                                            <li>UG / PG degree programmes which follow annual pattern (except SMCW).</li>
                                            <li>A student can avail only one SIU scholarship per semester.</li>
                                        </ul>
                                    </div>
                                    <h3 class="table-heading">Awarded to:</h3>
                                    <div class="custom_listing">
                                        <ul>
                                            <li>Four semester toppers in the order of merit of every batch of every degree programme (UG and PG) under SIU.</li>
                                            <li>Four toppers which follow annual pattern.</li>
                                        </ul>
                                    </div>
                                    <h3 class="table-heading">Nature of the scholarship:</h3>
                                    <p>First four toppers in the order of merit of every batch of every programme in every semester/ annually will be awarded the Merit Scholarship.</p>
                                    <p>The Scholarship recipients are granted concession in Academic Fees of the semester, applicable to all full time Post Graduate and Undergraduate degree programmes of all the Constituents of SIU, as below:</p>
                                    <div class="custom_listing">
                                        <ul>
                                            <li>1st topper gets 20%</li>
                                            <li>2nd topper gets 15%</li>
                                            <li>3rd topper gets 10%</li>
                                            <li>4th topper gets 5%</li>
                                        </ul>
                                    </div>
                                    <p>The scholarship amount will not be paid directly to the students. It will be transferred by the University directly to the Constituent, for the adjustment in academic fee of the following semester.</p>
                                    <p>In case the student is a topper in the last semester of the programme, the scholarship amount will be transferred to the student’s bank account as per available records.</p>
                                    <p class="mb-1">SIU Scholarships details and other scholarships offered by SIU can be seen at -</p>
                                    <a class="text_anchore_tag" href="https://www.siu.edu.in/admissions/scholarship" target="_blank">www.siu.edu.in/admissions/scholarship</a>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="contact-second-tab" role="tabpanel"
                            aria-labelledby="contact-tab-2" tabindex="0">
                            <div class="rw-academic-modern">
                                <div class="container">
                                    <!-- Header -->
                                    <div class="row">
                                        <div class="col-lg-12 text-center">
                                            <h2 class="inner__subheading" data-aos="fade-up">Rules for Refund Policy
                                            </h2>
                                        </div>
                                    </div>
                                    <!-- Content -->
                                    <div class="text-center">
                                        <div data-aos="fade-up">
                                            <div class="main-class-download m-0">
                                                <a href="https://www.siu.edu.in/siteassets/pdf/refund-policy-pdf.pdf"
                                                    target="_blank" class="download-btn">
                                                    <span id="lottie-container" class="download-lottie"></span>
                                                    <span class="btn-text">Download Refund Policy PDF</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="hostel-third-tab" role="tabpanel" aria-labelledby="hostel-tab-2"
                            tabindex="0">
                            <div class="rw-academic-modern">
                                <div class="container">
                                    <!-- Header -->
                                    <div class="row">
                                        <div class="col-lg-12 text-center">
                                            <h2 class="inner__subheading" data-aos="fade-up">Symbiosis Viman Nagar New &
                                                Ishanya
                                                Campus</h2>
                                        </div>
                                    </div>
                                    <!-- Content -->
                                    <div data-aos="fade-up">
                                        <div class="set-registration">
                                            <h3 class="table-heading text-center">
                                                Hostel and Mess Fees for Freshers: New Viman Nagar Campus – AY 2023–24
                                            </h3>
                                            <div class="table-responsive">
                                                <table class="table">
                                                    <thead>
                                                        <tr>
                                                            <th>Sr. No.</th>
                                                            <th>Hostel Details</th>
                                                            <th>Hostel Fees (Rs)</th>
                                                            <th>Refundable Security Deposit<br>(For First Timers) (Rs)
                                                            </th>
                                                            <th>Mess Fees<br>(Veg / Non-Veg) (Rs)</th>
                                                            <th>Total Amount (Rs)</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="row_group_white">
                                                            <td rowspan="2">1</td>
                                                            <td>
                                                                <strong>Symbiosis Tulip Hostel (Girls)</strong><br>
                                                                (SVNC)<br>
                                                                3 Sharing Regular Room
                                                            </td>
                                                            <td>1,43,000</td>
                                                            <td>15,000</td>
                                                            <td>86,000</td>
                                                            <td><strong>2,44,000</strong></td>
                                                        </tr>
                                                        <tr class="row_group_white">
                                                            <td>
                                                                <strong>Symbiosis Tulip Hostel (Girls)</strong><br>
                                                                (SVNC)<br>
                                                                2 Sharing Regular Room<br>
                                                                <span>(Very Limited Seats)</span>
                                                            </td>
                                                            <td>1,60,000</td>
                                                            <td>15,000</td>
                                                            <td>86,000</td>
                                                            <td><strong>2,61,000</strong></td>
                                                        </tr>
                                                        <tr class="row_group_green">
                                                            <td>2</td>
                                                            <td>
                                                                <strong>Symbiosis Kopou Hostel (Boys)</strong><br>
                                                                (Ishanya Campus)<br>
                                                                3 Sharing Regular Room
                                                            </td>
                                                            <td>1,43,000</td>
                                                            <td>15,000</td>
                                                            <td>86,000</td>
                                                            <td><strong>2,44,000</strong></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <!-- Header -->
                                        <div class="row mt-5">
                                            <div class="col-lg-12 text-center">
                                                <h2 class="rc-title" data-aos="fade-up">Symbiosis Viman Nagar Campus
                                                </h2>
                                            </div>
                                        </div>
                                        <!-- Content -->
                                        <div data-aos="fade-up">
                                            <div class="set-registration">
                                                <h3 class="table-heading text-center">
                                                    Hostel and Mess Fees for Freshers: Viman Nagar Campus – AY 2023-24
                                                </h3>
                                                <div class="table-responsive">
                                                    <table class="table">
                                                        <thead>
                                                            <tr>
                                                                <th>Sr. No.</th>
                                                                <th>Hostel Details</th>
                                                                <th>Hostel Fees (Rs)</th>
                                                                <th>Refundable Security Deposit<br>(For First Timers)
                                                                    (Rs)
                                                                </th>
                                                                <th>Mess Fees<br>(Veg / Non-Veg) (Rs)</th>
                                                                <th>Shuttle Bus Charges (Rs)</th>
                                                                <th>Total Amount (Rs)</th>
                                                            </tr>
                                                        </thead>

                                                        <tbody>
                                                            <!-- Row 1 -->
                                                            <tr>
                                                                <td>1</td>
                                                                <td>
                                                                    <strong>Symbiosis Daffodil Hostel
                                                                        (Girls)</strong><br>
                                                                    (Sakore Nagar)<br>
                                                                    2 Sharing Regular Room
                                                                </td>
                                                                <td>1,45,000</td>
                                                                <td>15,000</td>
                                                                <td>86,000</td>
                                                                <td>0</td>
                                                                <td><strong>2,46,000</strong></td>
                                                            </tr>

                                                            <!-- Row 2 -->
                                                            <tr>
                                                                <td>2</td>
                                                                <td>
                                                                    <strong>Symbiosis Daisy Hostel (Girls)</strong><br>
                                                                    (MHADA / Rohan Mithila)<br>
                                                                    3 Sharing Regular Room<br>
                                                                    <span>(Only SID, SCMS, SCMC
                                                                        Students)</span>
                                                                </td>
                                                                <td>1,23,000</td>
                                                                <td>15,000</td>
                                                                <td>86,000</td>
                                                                <td>3,250</td>
                                                                <td><strong>2,27,250</strong></td>
                                                            </tr>

                                                            <!-- Row 3a -->
                                                            <tr>
                                                                <td rowspan="2">3</td>
                                                                <td>
                                                                    <strong>Symbiosis Orchid Hostel (Girls)</strong><br>
                                                                    (Rohan Mithila)<br>
                                                                    2 Sharing Regular Room<br>
                                                                    <span>(Only SID, SCMS, SCMC
                                                                        Students)</span>
                                                                </td>
                                                                <td>1,60,000</td>
                                                                <td>15,000</td>
                                                                <td>86,000</td>
                                                                <td>3,250</td>
                                                                <td><strong>2,64,250</strong></td>
                                                            </tr>

                                                            <!-- Row 3b -->
                                                            <tr class="row_group_white">
                                                                <td>
                                                                    <strong>Symbiosis Orchid Hostel (Girls)</strong><br>
                                                                    (Rohan Mithila)<br>
                                                                    3 Sharing Regular Room<br>
                                                                    <span>Very Limited
                                                                        Seats</span><br>
                                                                    <span>(Only SID, SCMS, SCMC
                                                                        Students)</span>
                                                                </td>
                                                                <td>1,35,000</td>
                                                                <td>15,000</td>
                                                                <td>86,000</td>
                                                                <td>3,250</td>
                                                                <td><strong>2,39,250</strong></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="neft-modern mt-4">
                                            <div class="neft-wrapper">

                                                <!-- Header -->
                                                <div class="neft-title">
                                                    <span class="neft-tag">NEFT / RTGS</span>
                                                    <h2 class="rc-title">Payment Facility Available</h2>
                                                    <p>
                                                        Details of bank account of campus administration for
                                                        NEFT/RTGS transaction of hostel, mess & bus fees
                                                    </p>
                                                </div>

                                                <!-- Content Grid -->
                                                <div class="neft-grid">

                                                    <!-- Bank Info -->
                                                    <div class="neft-panel">
                                                        <div class="internationalisation_thirdbox_headingbox">
                                                            <div class="internationalisation_thirdbox_icon">
                                                                <svg width="40" height="40" x="0" y="0"
                                                                    viewBox="0 0 469.333 469.333"
                                                                    style="enable-background:new 0 0 512 512"
                                                                    xml:space="preserve" class="">
                                                                    <circle r="234.6665" cx="234.6665" cy="234.6665"
                                                                        fill="#dffbff" shape="circle"></circle>
                                                                    <g
                                                                        transform="matrix(0.4999999999999996,0,0,0.4999999999999996,117.33349524529257,117.33355140686041)">
                                                                        <path
                                                                            d="M234.646 63.979c-23.542 0-42.688 19.146-42.688 42.688s19.146 42.687 42.688 42.687 42.687-19.146 42.687-42.687-19.146-42.688-42.687-42.688m0 64.042c-11.771 0-21.354-9.583-21.354-21.354s9.583-21.354 21.354-21.354S256 94.896 256 106.667s-9.583 21.354-21.354 21.354"
                                                                            fill="#007382" opacity="1"
                                                                            data-original="#000000"></path>
                                                                        <path
                                                                            d="M458.667 192c5.896 0 10.667-4.742 10.667-10.637v-42.662c0-3.76-1.979-7.249-5.219-9.166L255.458 5.621c-.094-.063-.188-.115-.281-.167-12.969-7.187-27.594-7.405-41.313.146L5.219 129.535A10.65 10.65 0 0 0 0 138.701v42.662C0 187.258 4.771 192 10.667 192h32v192.009C19.135 384.009 0 403.142 0 426.671v31.997a10.66 10.66 0 0 0 10.667 10.666h448a10.66 10.66 0 0 0 10.667-10.666v-31.997c0-23.529-19.135-42.662-42.667-42.662V192zM448 426.667V448H21.333v-21.333c0-11.76 9.573-21.333 21.333-21.333h384.001c11.76-.001 21.333 9.572 21.333 21.333M64 384V192h42.667v192zm64 0V192h64v192zm85.333 0V192H256v192zm64 0V192h64v192zm85.334 0V192h42.667v192zM21.333 170.667V144.74L224.448 24.073c6.646-3.656 13.708-3.646 20.271-.073L448 144.74v25.927z"
                                                                            fill="#007382" opacity="1"
                                                                            data-original="#000000"></path>
                                                                    </g>
                                                                </svg>
                                                            </div>
                                                            <div class="lab_membership_heading">Bank Details</div>
                                                        </div>
                                                        <ul>
                                                            <li><span>Bank Name</span> Union Bank of India</li>
                                                            <li><span>Branch</span> Viman Nagar, Pune</li>
                                                            <li><span>IFSC Code</span> UBIN0907391</li>
                                                            <li><span>MICR Code</span> 411026098</li>
                                                            <li><span>SWIFT Code</span> UBININBBPUM</li>
                                                        </ul>
                                                    </div>

                                                    <!-- Account Info -->
                                                    <div class="neft-panel accent">
                                                        <div class="internationalisation_thirdbox_headingbox">
                                                            <div class="internationalisation_thirdbox_icon">
                                                                <svg width="40" height="40" x="0" y="0"
                                                                    viewBox="0 0 469.341 469.341"
                                                                    style="enable-background:new 0 0 512 512"
                                                                    xml:space="preserve">
                                                                    <circle r="234.6705" cx="234.6705" cy="234.6705"
                                                                        fill="#dffbff" shape="circle"></circle>
                                                                    <g
                                                                        transform="matrix(0.5,0,0,0.5,117.33499526977538,117.33526706695554)">
                                                                        <path
                                                                            d="M448.004 236.639v-65.965c0-22.368-17.35-40.559-39.271-42.323l-61.26-107c-5.677-9.896-14.844-16.969-25.813-19.906-10.917-2.917-22.333-1.385-32.104 4.302L79.553 128.007H42.67c-23.531 0-42.667 19.135-42.667 42.667v256c0 23.531 19.135 42.667 42.667 42.667h362.667c23.531 0 42.667-19.135 42.667-42.667v-65.965c12.389-4.418 21.333-16.147 21.333-30.035v-64c0-13.888-8.944-25.617-21.333-30.035m-64.06-108.632h-92.971l69.729-40.596zm-33.841-59.109-101.529 59.109h-42.113l133.112-77.5zm-49.808-44.714c4.823-2.823 10.458-3.573 15.844-2.135 5.448 1.458 9.99 4.979 12.813 9.906l.022.039-164.91 96.013h-42.111zm126.375 402.49c0 11.76-9.573 21.333-21.333 21.333H42.67c-11.76 0-21.333-9.573-21.333-21.333v-256c0-11.76 9.573-21.333 21.333-21.333h362.667c11.76 0 21.333 9.573 21.333 21.333v64h-64c-35.292 0-64 28.708-64 64s28.708 64 64 64h64zm21.334-96c0 5.885-4.781 10.667-10.667 10.667H362.67c-23.531 0-42.667-19.135-42.667-42.667 0-23.531 19.135-42.667 42.667-42.667h74.667c5.885 0 10.667 4.781 10.667 10.667z"
                                                                            fill="#007382" opacity="1"
                                                                            data-original="#000000"></path>
                                                                        <path
                                                                            d="M362.67 277.341c-11.76 0-21.333 9.573-21.333 21.333s9.573 21.333 21.333 21.333 21.333-9.573 21.333-21.333c.001-11.76-9.572-21.333-21.333-21.333"
                                                                            fill="#007382" opacity="1"
                                                                            data-original="#000000"></path>
                                                                    </g>
                                                                </svg>
                                                            </div>
                                                            <div class="lab_membership_heading">Account Information
                                                            </div>
                                                        </div>
                                                        <ul>
                                                            <li><span>Beneficiary Name</span> Symbiosis Society SLS
                                                                New
                                                                Viman Nagar Campus</li>
                                                            <li><span>Account Number</span> 520361002456295</li>
                                                            <li><span>Account Type</span> Current Account</li>
                                                        </ul>
                                                    </div>

                                                </div>

                                                <!-- Email Strip -->
                                                <div class="neft-footer">
                                                    <div class="lab_membership_heading">Send Transaction Details to
                                                    </div>
                                                    <div class="email-list">
                                                        <a
                                                            href="mailto:samir.pawar@symbiosis.ac.in">samir.pawar@symbiosis.ac.in</a>
                                                        <a
                                                            href="mailto:sani.sathe@symbiosis.ac.in">sani.sathe@symbiosis.ac.in</a>
                                                        <a
                                                            href="mailto:admin.svc@symbiosis.ac.in">admin.svc@symbiosis.ac.in</a>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-5">

                                        <!-- <section class="hostel-section"> -->
                                        <section class="">
                                            <!-- Header -->
                                            <div class="row">
                                                <div class="col-lg-12 text-center">
                                                    <h2 class="rc-title" data-aos="fade-up">Hostel Details – Viman Nagar
                                                        Campus
                                                    </h2>
                                                </div>
                                            </div>
                                            <div class="hostel-row mt-4">
                                                <div class="hostel-card">
                                                    <span class="badge girls">Girls</span>
                                                    <h3>Daisy</h3>
                                                    <p class="sharing">3 x sharing</p>
                                                    <p class="distance">
                                                        1 km from old campus<br>
                                                        300 mtrs from new campus
                                                    </p>
                                                </div>

                                                <div class="hostel-card">
                                                    <span class="badge girls">Girls</span>
                                                    <h3>Orchid</h3>
                                                    <p class="sharing">2 x sharing</p>
                                                    <p class="distance">
                                                        Co-located with Daisy
                                                    </p>
                                                </div>

                                                <div class="hostel-card">
                                                    <span class="badge girls">Girls</span>
                                                    <h3>Daffodil</h3>
                                                    <p class="sharing">2 x sharing</p>
                                                    <p class="distance">
                                                        300 mtrs from old campus
                                                    </p>
                                                </div>

                                                <div class="hostel-card">
                                                    <span class="badge girls">Girls</span>
                                                    <h3>Tulip</h3>
                                                    <p class="sharing">3 x sharing</p>
                                                    <p class="distance">
                                                        New Viman Nagar Campus
                                                    </p>
                                                </div>

                                                <div class="hostel-card boys">
                                                    <span class="badge boys">Boys</span>
                                                    <h3>Kopou</h3>
                                                    <p class="sharing">3 x sharing</p>
                                                    <p class="distance">
                                                        600 mtrs from old campus<br>
                                                        1 km from new campus
                                                    </p>
                                                </div>

                                            </div>
                                            <div class="neft-footer">
                                                <div class="lab_membership_heading">The seats of the hostels are limited
                                                    in number and are allotted on
                                                    first-come, first-served basis. All correspondence is by e-mail. The
                                                    contact email IDs are</div>
                                                <div class="email-list">
                                                    <a
                                                        href="mailto:samir.pawar@symbiosis.ac.in">samir.pawar@symbiosis.ac.in</a>
                                                    <a
                                                        href="mailto:accounts.svnc@symbiosis.ac.in">accounts.svnc@symbiosis.ac.in</a>
                                                    <a
                                                        href="mailto:guruprasad.sawant@symbiosis.ac.in">guruprasad.sawant@symbiosis.ac.in</a>
                                                    <a
                                                        href="mailto:sani.sathe@symbiosis.ac.in">sani.sathe@symbiosis.ac.in</a>
                                                    <span class="cc-email">
                                                        CC: <a
                                                            href="mailto:admin.svc@symbiosis.ac.in">admin.svc@symbiosis.ac.in</a>
                                                    </span>
                                                </div>
                                            </div>
                                        </section>
                                        <div class="hostel-note">
                                            <div class="note-icon">
                                                <svg width="40" height="40" x="0" y="0" viewBox="0 0 32 32">
                                                    <circle r="16" cx="16" cy="16" fill="#daf2f4" shape="circle">
                                                    </circle>
                                                    <g
                                                        transform="matrix(0.5999999999999999,0,0,0.5999999999999999,6.400000000000002,6.400000381469729)">
                                                        <path
                                                            d="M16 30a2.1 2.1 0 0 1-1-.27l-4-2.31-3 1.73a2 2 0 0 1-2 0 2 2 0 0 1-1-1.7V5a3 3 0 0 1 3-3h16a3 3 0 0 1 3 3v22.45a2 2 0 0 1-1 1.7 2 2 0 0 1-2 0l-3-1.73-4 2.31a2.1 2.1 0 0 1-1 .27m-5-4.58a2.1 2.1 0 0 1 1 .27L16 28l4-2.31a2 2 0 0 1 2 0l3 1.73V5a1 1 0 0 0-1-1H8a1 1 0 0 0-1 1v22.45l3-1.76a2.1 2.1 0 0 1 1-.27M9 9a1 1 0 0 1 1-1h12a1 1 0 0 1 0 2H10a1 1 0 0 1-1-1m13 3H10a1 1 0 0 0 0 2h12a1 1 0 0 0 0-2m-6 4h-6a1 1 0 0 0 0 2h6a1 1 0 0 0 0-2"
                                                            data-name="Layer 2" fill="#007382" opacity="1"
                                                            data-original="#000000" class=""></path>
                                                    </g>
                                                </svg>
                                            </div>
                                            <div class="note-content">
                                                <h5>Hostel Allotment Notice</h5>
                                                <p>
                                                    Hostel allotment will be done only on submission of
                                                    “Proof of Admission” i.e.
                                                    College Fee Receipt by email at the above
                                                    mentioned email IDs.
                                                </p>
                                            </div>
                                        </div>
                                        <div class="hostel-contact">
                                            <div class="contact-header">
                                                <span class="contact-icon">
                                                    <svg width="40" height="40" x="0" y="0" viewBox="0 0 90 90">
                                                        <circle r="45" cx="45" cy="45" fill="#daf2f4" shape="circle">
                                                        </circle>
                                                        <g
                                                            transform="matrix(0.6500000000000001,0,0,0.6500000000000001,16.14829549789429,15.744490528106692)">
                                                            <path
                                                                d="M33.756 12.44c.119-.067.088-.109.506.088.418.198 1.082.713 1.734 1.419 1.301 1.424 2.607 3.581 3.287 5.005q.033.069.072.129c1.918 3.306 2.744 5.831 2.77 7.421.027 1.586-.396 2.271-1.744 3.045l-3.486 2.006c-2.268 1.305-3.338 3.644-3.604 5.826-.268 2.183.131 4.304 1.102 5.981l8.59 14.806c.977 1.673 2.627 3.077 4.66 3.939s4.604 1.107 6.871-.197l3.49-1.996c1.348-.774 2.152-.796 3.521.02 1.373.816 3.154 2.786 5.072 6.09.027.048.053.089.084.136.898 1.294 2.121 3.498 2.711 5.333.293.914.408 1.74.371 2.203-.041.458-.051.406-.172.478l-2.645 1.518c-6.65 2.89-12.742 2.24-18.191-.592-5.465-2.833-10.215-7.963-13.521-13.98-.012-.011-.016-.027-.027-.036l-7.24-12.483c-.006-.016-.016-.026-.021-.043-3.584-5.856-5.684-12.514-5.424-18.635.262-6.112 2.754-11.688 8.6-15.976zm2.121-3.32c-1.145-.535-2.723-.692-4.014.052l-2.799 1.611q-.094.054-.178.109c-6.74 4.932-9.844 11.797-10.146 18.875-.305 7.074 2.059 14.375 5.961 20.757l7.205 12.41c.004 0 .01 0 .01.005l.01.032C35.531 69.504 40.699 75.172 47 78.446c6.311 3.275 13.83 4.034 21.494.692q.101-.04.193-.089l2.801-1.61c1.291-.744 1.943-2.172 2.049-3.425.109-1.258-.146-2.468-.533-3.67-.758-2.375-2.07-4.67-3.162-6.257-2.068-3.544-4.053-6.012-6.357-7.384a7.26 7.26 0 0 0-7.377-.057l-3.49 2.001c-1.029.592-2.227.529-3.486-.005-1.264-.536-2.428-1.611-2.867-2.36l-8.59-14.806c-.434-.748-.783-2.292-.621-3.643.166-1.357.709-2.416 1.738-3.009l3.48-2.001c2.273-1.304 3.689-3.689 3.646-6.382-.047-2.675-1.201-5.633-3.266-9.199-.836-1.724-2.172-4-3.85-5.83-.851-.932-1.781-1.757-2.925-2.292"
                                                                fill="#007382" opacity="1" data-original="#000000">
                                                            </path>
                                                        </g>
                                                    </svg>
                                                </span>
                                                <h5>Hostel Contact Details</h5>
                                            </div>

                                            <p class="contact-info">
                                                The following numbers may be contacted for hostel-related queries on any
                                                working day
                                                during office timings (08:30 hrs to 16:30 hrs).
                                            </p>

                                            <div class="contact-numbers_mainbox">
                                                <div class="contact-numbers_listing">
                                                    <!-- <div class="contact-numbers_listing_icon">
                                                        <svg width="20" height="20" x="0" y="0" viewBox="0 0 32 32"><g transform="matrix(0.9000000000000007,0,0,0.9000000000000007,1.599999999999989,1.599999999999989)"><g data-name="Layer 3"><path d="M30.035 22.594c-.053-.044-6.049-4.316-7.668-4.049-.781.138-1.227.671-2.122 1.737a31 31 0 0 1-.759.876 12.5 12.5 0 0 1-1.651-.672 13.7 13.7 0 0 1-6.321-6.321 12.5 12.5 0 0 1-.672-1.651c.294-.269.706-.616.882-.764 1.061-.89 1.593-1.337 1.731-2.119.283-1.619-4.005-7.613-4.049-7.667A2.29 2.29 0 0 0 7.7 1C5.962 1 1 7.436 1 8.521c0 .063.091 6.467 7.988 14.5C17.012 30.909 23.416 31 23.479 31 24.563 31 31 26.038 31 24.3a2.3 2.3 0 0 0-.965-1.706m-6.667 6.4c-.868-.074-6.248-.783-12.968-7.384C3.767 14.857 3.076 9.468 3.007 8.633a27 27 0 0 1 4.706-5.561q.06.06.161.178a35.4 35.4 0 0 1 3.574 6.063 12 12 0 0 1-1.016.911 10 10 0 0 0-1.512 1.422 1 1 0 0 0-.171.751 11.4 11.4 0 0 0 .965 2.641 15.7 15.7 0 0 0 7.248 7.247 11.4 11.4 0 0 0 2.641.966 1 1 0 0 0 .751-.171 10 10 0 0 0 1.427-1.518c.314-.374.733-.873.892-1.014a35 35 0 0 1 6.076 3.578q.123.106.181.159a27 27 0 0 1-5.562 4.707Z" fill="#007382" opacity="1" data-original="#000000" class=""></path><path d="M17 9a6.006 6.006 0 0 1 6 6 1 1 0 0 0 2 0 8.01 8.01 0 0 0-8-8 1 1 0 0 0 0 2" fill="#007382" opacity="1" data-original="#000000" class=""></path><path d="M17 4a11.013 11.013 0 0 1 11 11 1 1 0 0 0 2 0A13.015 13.015 0 0 0 17 2a1 1 0 0 0 0 2" fill="#007382" opacity="1" data-original="#000000" class=""></path></g></g></svg>
                                                    </div> -->
                                                    <div class="contact-numbers_listing_text">
                                                        <a class="custom_anchore" href="tel:02026557161">020 –
                                                            26557161</a> / <a class="custom_anchore"
                                                            href="tel:02026557163">26557163</a>
                                                    </div>
                                                </div>
                                                <div class="contact-numbers_listing">
                                                    <!-- <div class="contact-numbers_listing_icon">
                                                        <svg width="20" height="20" x="0" y="0" viewBox="0 0 32 32"><g transform="matrix(0.9000000000000007,0,0,0.9000000000000007,1.599999999999989,1.599999999999989)"><g data-name="Layer 3"><path d="M30.035 22.594c-.053-.044-6.049-4.316-7.668-4.049-.781.138-1.227.671-2.122 1.737a31 31 0 0 1-.759.876 12.5 12.5 0 0 1-1.651-.672 13.7 13.7 0 0 1-6.321-6.321 12.5 12.5 0 0 1-.672-1.651c.294-.269.706-.616.882-.764 1.061-.89 1.593-1.337 1.731-2.119.283-1.619-4.005-7.613-4.049-7.667A2.29 2.29 0 0 0 7.7 1C5.962 1 1 7.436 1 8.521c0 .063.091 6.467 7.988 14.5C17.012 30.909 23.416 31 23.479 31 24.563 31 31 26.038 31 24.3a2.3 2.3 0 0 0-.965-1.706m-6.667 6.4c-.868-.074-6.248-.783-12.968-7.384C3.767 14.857 3.076 9.468 3.007 8.633a27 27 0 0 1 4.706-5.561q.06.06.161.178a35.4 35.4 0 0 1 3.574 6.063 12 12 0 0 1-1.016.911 10 10 0 0 0-1.512 1.422 1 1 0 0 0-.171.751 11.4 11.4 0 0 0 .965 2.641 15.7 15.7 0 0 0 7.248 7.247 11.4 11.4 0 0 0 2.641.966 1 1 0 0 0 .751-.171 10 10 0 0 0 1.427-1.518c.314-.374.733-.873.892-1.014a35 35 0 0 1 6.076 3.578q.123.106.181.159a27 27 0 0 1-5.562 4.707Z" fill="#007382" opacity="1" data-original="#000000" class=""></path><path d="M17 9a6.006 6.006 0 0 1 6 6 1 1 0 0 0 2 0 8.01 8.01 0 0 0-8-8 1 1 0 0 0 0 2" fill="#007382" opacity="1" data-original="#000000" class=""></path><path d="M17 4a11.013 11.013 0 0 1 11 11 1 1 0 0 0 2 0A13.015 13.015 0 0 0 17 2a1 1 0 0 0 0 2" fill="#007382" opacity="1" data-original="#000000" class=""></path></g></g></svg>
                                                    </div> -->
                                                    <div class="contact-numbers_listing_text">
                                                        <a class="custom_anchore" href="tel:02026557162">020 –
                                                            26557162</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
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
@include('footer')