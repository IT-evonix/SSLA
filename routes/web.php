<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('clear-cache', function () {
    Artisan::call('config:clear');
    Artisan::call('cache:clear');
    Artisan::call('view:clear');
    Artisan::call('route:clear');
    return "Cache is cleared";
});

Route::get('/', function () {
    $data_arr = array();
    $data_arr['title'] = "Liberal Arts and Science College Pune | BA and BSc Programs";
    $data_arr['keywords'] = "bachelor in liberal arts and science, liberal arts colleges in india, liberal arts colleges in pune";
    $data_arr['description'] = "SSLA Pune offers Bachelor in Liberal Arts and Science with BA and BSc degrees, interdisciplinary subjects, faculty mentoring, and student-focused learning.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/";
    return view('index', ['data_arr' => $data_arr]);
});

///////// About Routes Start /////////

Route::get('aboutus', function () {
    $data_arr = array();
    $data_arr['title'] = "About SSLA Pune | Liberal Arts and Science College India";
    $data_arr['keywords'] = "liberal arts and science colleges in india, BA in Liberal Arts, bsc liberal arts";
    $data_arr['description'] = "SSLA Pune is a Liberal Arts and Science college in India offering BA and BSc degrees, interdisciplinary subjects, academic mentoring, and student-focused education.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/aboutus";
    return view('/about/aboutus', ['data_arr' => $data_arr]);
})->name('about.aboutus');

Route::get('vission-and-mission', function () {
    $data_arr = array();
    $data_arr['title'] = "Vision and Mission | Liberal Arts and Science College Pune";
    $data_arr['keywords'] = "bachelor in liberal arts and science, BA in Liberal Arts, bsc liberal arts";
    $data_arr['description'] = "SSLA Pune’s vision and mission guide Liberal Arts and Science education through BA and BSc programs rooted in ethics, academic depth, and social responsibility.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/vission-and-mission";
    return view('/about/vission-and-mission', ['data_arr' => $data_arr]);
})->name('about.vission-and-mission');

Route::get('directorsnote', function () {
    $data_arr = array();
    $data_arr['title'] = "Director’s Note | Liberal Arts and Science College Pune";
    $data_arr['keywords'] = "bachelor in liberal arts and science, BA in Liberal Arts, bsc liberal arts";
    $data_arr['description'] = "The Director shares SSLA Pune’s academic philosophy behind the Bachelor in Liberal Arts and Science, student growth, and values-led BA and BSc education.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/directorsnote";
    return view('/about/directorsnote', ['data_arr' => $data_arr]);
})->name('about.directorsnote');

Route::get('advisorsnote', function () {
    $data_arr = array();
    $data_arr['title'] = "Advisor’s Note | Liberal Arts and Science College India";
    $data_arr['keywords'] = "liberal arts and science colleges in india, BA in Liberal Arts, bsc liberal arts";
    $data_arr['description'] = "An academic perspective on Liberal Arts and Science education at SSLA Pune, highlighting BA and BSc programs, curriculum design, and long-term learning goals.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/advisorsnote";
    return view('/about/advisorsnote', ['data_arr' => $data_arr]);
})->name('about.advisorsnote');

Route::get('newsnevents', function () {
    $data_arr = array();
    $data_arr['title'] = "";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "";
    $data_arr['canonical'] = "https://www.ssla.edu.in/newsnevents";
    return view('/about/newsnevents', ['data_arr' => $data_arr]);
})->name('about.newsnevents');


///////// About Routes Ends //////////

///////// Admissions Routes Start //////////

Route::get('education-loans', function () {
    $data_arr = array();
    $data_arr['title'] = "Education Loans | Liberal Arts and Science College Pune";
    $data_arr['keywords'] = "BA in Liberal Arts, bsc liberal arts, bachelor degree in liberal arts and sciences";
    $data_arr['description'] = "SSLA Pune provides education loan guidance for BA and BSc Liberal Arts and Science degrees, helping students plan finances and access institutional support.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/education-loans";
    return view('/admissions/education-loans', ['data_arr' => $data_arr]);
})->name('admissions.education-loans');

Route::get('career-options3', function () {
    $data_arr = array();
    $data_arr['title'] = "Career Options | BA & BSc Liberal Arts Programs Pune";
    $data_arr['keywords'] = "BA in Liberal Arts, bsc liberal arts, bachelor in liberal arts and science";
    $data_arr['description'] = "SSLA Pune guides students of BA and BSc Liberal Arts and Science programs toward careers in arts, humanities, social sciences, research, and interdisciplinary fields.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/career-options3";
    return view('/admissions/career-options3', ['data_arr' => $data_arr]);
})->name('admissions.career-options3');

Route::get('eligibility3', function () {
    $data_arr = array();
    $data_arr['title'] = "Eligibility | BA and BSc Liberal Arts Programs Pune";
    $data_arr['keywords'] = "bachelor in liberal arts and science, BA in Liberal Arts, bsc liberal arts";
    $data_arr['description'] = "Check eligibility criteria for SSLA Pune’s Bachelor in Liberal Arts and Science, including BA and BSc pathways, academic requirements, and subject background.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/eligibility3";
    return view('/admissions/eligibility3', ['data_arr' => $data_arr]);
})->name('admissions.eligibility3');

Route::get('rap-admission', function () {
    $data_arr = array();
    $data_arr['title'] = "RAP Admission | Liberal Arts and Science Programs Pune";
    $data_arr['keywords'] = "BA in Liberal Arts, bsc liberal arts, bachelor in liberal arts and science";
    $data_arr['description'] = "SSLA Pune’s RAP admission pathway supports entry into BA and BSc Liberal Arts and Science programs through structured academic preparation and guidance.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/rap-admission";
    return view('/admissions/rap-admission', ['data_arr' => $data_arr]);
})->name('admissions.rap-admission');

Route::get('deeksharambh', function () {
    $data_arr = array();
    $data_arr['title'] = "Deeksharambh 2025 | Liberal Arts & Science College Pune";
    $data_arr['keywords'] = "BA in Liberal Arts, bsc liberal arts, liberal arts courses";
    $data_arr['description'] = "Deeksharambh 2025 at SSLA Pune welcomes new BA and BSc Liberal Arts and Science students, introducing courses, campus culture, faculty, and academic programs.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/deeksharambh";
    return view('/admissions/deeksharambh', ['data_arr' => $data_arr]);
})->name('admissions.deeksharambh');

Route::get('set-admission', function () {
    $data_arr = array();
    $data_arr['title'] = "Admissions Process | Liberal Arts and Science College Pune";
    $data_arr['keywords'] = "bachelor in liberal arts and science, BA in Liberal Arts, bsc liberal arts";
    $data_arr['description'] = "Learn about SSLA Pune’s admissions process for the Bachelor in Liberal Arts and Science, including application steps, evaluation stages, and selection criteria.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/set-admission";
    return view('/admissions/admission_process', ['data_arr' => $data_arr]);
})->name('admissions.admissionsprocess');

Route::get('financials3', function () {
    $data_arr = array();
    $data_arr['title'] = "Media Management Course | Liberal Arts Colleges in Pune";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Master media management at premier liberal arts colleges in Pune. Elevate your skills in communication, strategy, and digital media.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/financials3";
    return view('/admissions/financials3', ['data_arr' => $data_arr]);
})->name('admissions.financials3');

Route::get('admissions-webinar', function () {
    $data_arr = array();
    $data_arr['title'] = "Bachelor of Liberal Studies | Degree in Liberal Arts Webinar";
    $data_arr['keywords'] = "bachelor of liberal studies, degree in liberal arts";
    $data_arr['description'] = "Join our admissions webinar to learn about the Bachelor of Liberal Studies and Degree in Liberal Arts, curriculum details, career options, and admissions process.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/admissions-webinar";
    return view('/admissions/admissions-webinar', ['data_arr' => $data_arr]);
})->name('admissions.admissions-webinar');

Route::get('international-student', function () {
    $data_arr = array();
    $data_arr['title'] = "Best Colleges for BSc in Pune | Top Liberal Arts India";
    $data_arr['keywords'] = "best colleges for bsc in pune, top liberal arts colleges in india";
    $data_arr['description'] = "Discover one of the best colleges for BSc in Pune and among the top liberal arts colleges in India for international students.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/international-student";
    return view('/admissions/international-student', ['data_arr' => $data_arr]);
})->name('admissions.international-student');

Route::get('programme-details', function () {
    $data_arr = array();
    $data_arr['title'] = "BA in Liberal Studies | Bachelor of Arts Honours Program";
    $data_arr['keywords'] = "ba in liberal studies, bachelor of arts honours";
    $data_arr['description'] = "Explore BA in Liberal Studies and Bachelor of Arts Honours program offering interdisciplinary learning, global exposure, and career-focused education.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/programme-details";
    return view('/admissions/programme-details', ['data_arr' => $data_arr]);
})->name('admissions.programme-details');

///////// Admissions Routes Ends //////////

///////// ACADEMICS Routes START //////////

Route::get('programdetails', function () {
    $data_arr = array();
    $data_arr['title'] = "Bachelor in Liberal Arts and Science Program | SSLA Pune";
    $data_arr['keywords'] = "bachelor degree in liberal arts and sciences, bachelor in liberal arts and science, BA in Liberal Arts, bsc liberal arts";
    $data_arr['description'] = "SSLA Pune offers a Bachelor degree in Liberal Arts and Sciences with BA and BSc options, major-minor flexibility, core courses, and applied learning.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/programdetails";
    return view('/academics/programdetails', ['data_arr' => $data_arr]);
})->name('academics.programdetails');

Route::get('programme-outcomes', function () {
    $data_arr = array();
    $data_arr['title'] = "BA in Liberal Studies Outcomes | Best Liberal Arts Colleges in India";
    $data_arr['keywords'] = "ba in liberal studies, best liberal arts colleges in india";
    $data_arr['description'] = "Explore BA in Liberal Studies programme outcomes at one of the best liberal arts colleges in India. Learn skills, career paths, and learning goals.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/programme-outcomes";
    return view('/academics/programme-outcomes', ['data_arr' => $data_arr]);
})->name('academics.programme-outcomes');

Route::get('stakeholder-feedback', function () {
    $data_arr = array();
    $data_arr['title'] = "Stakeholder Feedback | SSLA Pune – Best Liberal Arts Colleges in India";
    $data_arr['keywords'] = "best liberal arts colleges in india, ssla pune ";
    $data_arr['description'] = "Read stakeholder feedback about SSLA Pune, one of the best liberal arts colleges in India. Discover student, parent, and industry insights.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/stakeholder-feedback";
    return view('/academics/stakeholder-feedback', ['data_arr' => $data_arr]);
})->name('academics.stakeholder-feedback');

Route::get('programme-structure', function () {
    $data_arr = array();
    $data_arr['title'] = "Degree in Liberal Arts Programme Structure | BA Hons Humanities.";
    $data_arr['keywords'] = "degree in liberal arts, BA hons humanities and social sciences";
    $data_arr['description'] = "Explore the degree in liberal arts programme structure at SSLA Pune, including BA Hons Humanities and Social Sciences curriculum, credits, and learning pathway.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/programme-structure";
    return view('/academics/programme-structure', ['data_arr' => $data_arr]);
})->name('academics.programme-structure');

Route::get('assessments-and-assignments', function () {
    $data_arr = array();
    $data_arr['title'] = "Assessments & Assignments | Top Liberal Arts Colleges in India";
    $data_arr['keywords'] = "top liberal arts colleges in india, liberal arts courses";
    $data_arr['description'] = "Learn how assessments work in liberal arts courses at SSLA Pune, one of the top liberal arts colleges in India. Explore evaluation methods and assignments.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/assessments-and-assignments";
    return view('/academics/assessments-and-assignments', ['data_arr' => $data_arr]);
})->name('academics.assessments-and-assignments');

Route::get('credit-information', function () {
    $data_arr = array();
    $data_arr['title'] = "Credit System | BA in Liberal Studies | Top Liberal Arts Colleges in India";
    $data_arr['keywords'] = "top liberal arts colleges in india, ba in liberal studies";
    $data_arr['description'] = "Understand the credit system for BA in Liberal Studies at SSLA Pune, one of the top liberal arts colleges in India. Learn how credits are structured.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/credit-information";
    return view('/academics/credit-information', ['data_arr' => $data_arr]);
})->name('academics.credit-information');

Route::get('academic-bank-of-credits', function () {
    $data_arr = array();
    $data_arr['title'] = "Academic Bank of Credits | Best Colleges for BSc in Pune";
    $data_arr['keywords'] = "best colleges for bsc in pune, ba in arts and science";
    $data_arr['description'] = "Learn how the Academic Bank of Credits supports BA in Arts and Science at SSLA Pune, among the best colleges for BSc in Pune. Track and transfer credits easily.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/academic-bank-of-credits";
    return view('/academics/academic-bank-of-credits', ['data_arr' => $data_arr]);
})->name('academics.academic-bank-of-credits');

Route::get('academic-calender', function () {
    $data_arr = array();
    $data_arr['title'] = "Academic Calendar | Top Liberal Arts Colleges in India";
    $data_arr['keywords'] = "top liberal arts colleges in india, bachelor of liberal studies";
    $data_arr['description'] = "View the academic calendar for Bachelor of Liberal Studies at SSLA Pune, one of the top liberal arts colleges in India. Stay updated with key dates and terms.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/academic-calender";
    return view('/academics/academic-calender', ['data_arr' => $data_arr]);
})->name('academics.academic-calender');

Route::get('ssla-library', function () {
    $data_arr = array();
    $data_arr['title'] = "SSLA Library | Best Colleges for BSc in Pune | Liberal Arts";
    $data_arr['keywords'] = "best colleges for bsc in pune, bsc liberal arts and sciences";
    $data_arr['description'] = "Explore the SSLA Library for BSc Liberal Arts and Sciences students at SSLA Pune, among the best colleges for BSc in Pune. Access books, journals, and e-resources.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/ssla-library";
    return view('/academics/ssla-library', ['data_arr' => $data_arr]);
})->name('academics.ssla-library');

Route::get('additional-requirement', function () {
    $data_arr = array();
    $data_arr['title'] = "Additional Requirements | BA Hons Humanities & BA Liberal Studies";
    $data_arr['keywords'] = "BA hons humanities and social sciences, ba in liberal studies";
    $data_arr['description'] = "Check additional requirements for BA Hons Humanities and Social Sciences and BA in Liberal Studies at SSLA Pune. Know eligibility, documents, and criteria.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/additional-requirement";
    return view('/academics/additional-requirement', ['data_arr' => $data_arr]);
})->name('academics.additional-requirement');

Route::get('courses', function () {
    $data_arr = array();
    $data_arr['title'] = "Best Colleges for B.sc in Pune | BA in Arts and Science";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Explore the best colleges for B.Sc in Pune and pursue a BA in Arts and Science. Gain a comprehensive education focused on critical thinking, creativity, and interdisciplinary learning.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/additional-requirement";
    return view('/academics/courses', ['data_arr' => $data_arr]);
})->name('academics.courses');

Route::get('course-anthropology', function () {
    $data_arr = array();
    $data_arr['title'] = "Best Colleges for B.sc in Pune | BA in Arts and Science";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Explore the best colleges for B.Sc in Pune and pursue a BA in Arts and Science. Gain a comprehensive education focused on critical thinking, creativity, and interdisciplinary learning.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/additional-requirement";
    return view('/academics/courses/course-anthropology', ['data_arr' => $data_arr]);
})->name('academics.course-anthropology');

Route::get('course-appliedenviroment', function () {
    $data_arr = array();
    $data_arr['title'] = "Best Colleges for B.sc in Pune | BA in Arts and Science";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Explore the best colleges for B.Sc in Pune and pursue a BA in Arts and Science. Gain a comprehensive education focused on critical thinking, creativity, and interdisciplinary learning.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/additional-requirement";
    return view('/academics/courses/course-appliedenviroment', ['data_arr' => $data_arr]);
})->name('academics.course-appliedenviroment');

Route::get('course-business-studies', function () {
    $data_arr = array();
    $data_arr['title'] = "Best Colleges for B.sc in Pune | BA in Arts and Science";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Explore the best colleges for B.Sc in Pune and pursue a BA in Arts and Science. Gain a comprehensive education focused on critical thinking, creativity, and interdisciplinary learning.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/additional-requirement";
    return view('/academics/courses/course-business-studies', ['data_arr' => $data_arr]);
})->name('academics.course-business-studies');

Route::get('courese-media-studies', function () {
    $data_arr = array();
    $data_arr['title'] = "Best Colleges for B.sc in Pune | BA in Arts and Science";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Explore the best colleges for B.Sc in Pune and pursue a BA in Arts and Science. Gain a comprehensive education focused on critical thinking, creativity, and interdisciplinary learning.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/additional-requirement";
    return view('/academics/courses/courese-media-studies', ['data_arr' => $data_arr]);
})->name('academics.courese-media-studies');

Route::get('course-philoshpy', function () {
    $data_arr = array();
    $data_arr['title'] = "Best Colleges for B.sc in Pune | BA in Arts and Science";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Explore the best colleges for B.Sc in Pune and pursue a BA in Arts and Science. Gain a comprehensive education focused on critical thinking, creativity, and interdisciplinary learning.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/additional-requirement";
    return view('/academics/courses/course-philoshpy', ['data_arr' => $data_arr]);
})->name('academics.course-philoshpy');

Route::get('course-psychology', function () {
    $data_arr = array();
    $data_arr['title'] = "Best Colleges for B.sc in Pune | BA in Arts and Science";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Explore the best colleges for B.Sc in Pune and pursue a BA in Arts and Science. Gain a comprehensive education focused on critical thinking, creativity, and interdisciplinary learning.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/additional-requirement";
    return view('/academics/courses/course-psychology', ['data_arr' => $data_arr]);
})->name('academics.course-psychology');

Route::get('course-sociology', function () {
    $data_arr = array();
    $data_arr['title'] = "Best Colleges for B.sc in Pune | BA in Arts and Science";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Explore the best colleges for B.Sc in Pune and pursue a BA in Arts and Science. Gain a comprehensive education focused on critical thinking, creativity, and interdisciplinary learning.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/additional-requirement";
    return view('/academics/courses/course-sociology', ['data_arr' => $data_arr]);
})->name('academics.course-sociology');

Route::get('course-education', function () {

    $data_arr = array();

    $data_arr['title'] = "Best Colleges for B.sc in Pune | BA in Arts and Science";

    $data_arr['keywords'] = "";
  
    $data_arr['description'] = "Explore the best colleges for B.Sc in Pune and pursue a BA in Arts and Science. Gain a comprehensive education focused on critical thinking, creativity, and interdisciplinary learning.";
  
    $data_arr['canonical'] = "https://www.ssla.edu.in/additional-requirement";
  
    return view('/academics/courses/course-education', ['data_arr' => $data_arr]);
})->name('academics.course-education');

Route::get('course-english', function () {

    $data_arr = array();

    $data_arr['title'] = "Best Colleges for B.Sc in Pune | BA in Arts and Science";

    $data_arr['keywords'] = "";

    $data_arr['description'] = "Explore the best colleges for B.Sc in Pune and pursue a BA in Arts and Science. Gain a comprehensive education focused on critical thinking, creativity, and interdisciplinary learning.";

    $data_arr['canonical'] = "https://www.ssla.edu.in/course-english";

    return view('/academics/courses/course-english', ['data_arr' => $data_arr]);
})->name('academics.course-english');

Route::get('course-history', function () {

    $data_arr = array();

    $data_arr['title'] = "Best Colleges for B.Sc in Pune | BA in Arts and Science";

    $data_arr['keywords'] = "";

    $data_arr['description'] = "Explore the best colleges for B.Sc in Pune and pursue a BA in Arts and Science. Gain a comprehensive education focused on critical thinking, creativity, and interdisciplinary learning.";

    $data_arr['canonical'] = "https://www.ssla.edu.in/course-history";

    return view('/academics/courses/course-history', ['data_arr' => $data_arr]);
})->name('academics.course-history');

Route::get('course-mathematics-statistics', function () {

    $data_arr = array();

    $data_arr['title'] = "Best Colleges for B.Sc in Pune | BA in Arts and Science";

    $data_arr['keywords'] = "";

    $data_arr['description'] = "Explore the best colleges for B.Sc in Pune and pursue a BA in Arts and Science. Gain a comprehensive education focused on critical thinking, creativity, and interdisciplinary learning.";

    $data_arr['canonical'] = "https://www.ssla.edu.in/course-mathematics-statistics";

    return view('/academics/courses/course-mathematics-statistics', ['data_arr' => $data_arr]);
})->name('academics.course-mathematics-statistics');

Route::get('course-economics', function () {
    $data_arr = array();
    $data_arr['title'] = "Best Colleges for Economics in Pune | Economics Course";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Explore Economics courses at SSLA Pune. Develop analytical, research, and problem-solving skills while gaining a strong understanding of economic principles and their real-world applications.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/course-economics";

    return view('/academics/courses/course-economics', ['data_arr' => $data_arr]);
})->name('academics.course-economics');

Route::get('course-computer-studies', function () {
    $data_arr = array();
    $data_arr['title'] = "Best Computer Studies Course in Pune | Computer Studies Program";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Discover Computer Studies courses at SSLA Pune. Build expertise in programming, technology, data analysis, and digital innovation through a comprehensive curriculum.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/course-computer-studies";

    return view('/academics/courses/course-computer-studies', ['data_arr' => $data_arr]);
})->name('academics.course-computer-studies');

Route::get('course-political-science-public-policy', function () {
    $data_arr = array();
    $data_arr['title'] = "Best Political Science & Public Policy Course in Pune | SSLA";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Explore Political Science and Public Policy courses at SSLA Pune. Develop a deep understanding of governance, public administration, policymaking, political systems, and contemporary global issues.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/course-political-science-public-policy";

    return view('/academics/courses/political-science-public-policy', ['data_arr' => $data_arr]);
})->name('academics.course-political-science-public-policy');

Route::get('courses-law', function () {
    $data_arr = array();
    $data_arr['title'] = "Best Law Course in Pune | SSLA";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Explore Law courses at SSLA Pune. Gain knowledge of legal systems, jurisprudence, constitutional principles, and contemporary legal issues.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/courses-law";

    return view('/academics/courses/courses-law', ['data_arr' => $data_arr]);
})->name('academics.courses-law');

Route::get('film-studies', function () {
    $data_arr = array();
    $data_arr['title'] = "Best Film Studies Course in Pune | SSLA";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Explore Film Studies courses at SSLA Pune. Learn about cinema, film theory, visual storytelling, film history, and contemporary media practices.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/film-studies";

    return view('/academics/courses/film-studies', ['data_arr' => $data_arr]);
})->name('academics.film-studies');

Route::get('performing-arts-dance', function () {
    $data_arr = array();
    $data_arr['title'] = "Best Performing Arts and Dance Course in Pune | SSLA";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Explore Performing Arts and Dance courses at SSLA Pune. Develop artistic expression, choreography, movement skills, and performance techniques.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/performing-arts-dance";

    return view('/academics/courses/performing-arts-dance', ['data_arr' => $data_arr]);
})->name('academics.performing-arts-dance');

Route::get('semester-one', function () {
    $data_arr = array();
    $data_arr['title'] = "Performing Arts and Dance Semester One | SSLA Pune";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Explore Semester One subjects in the Performing Arts and Dance program at SSLA Pune. Build a strong foundation in dance techniques, movement, performance, and artistic expression.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/semester-one";

    return view('/academics/courses/semester-one', ['data_arr' => $data_arr]);
})->name('academics.semester-one');

Route::get('semester-two', function () {
    $data_arr = array();
    $data_arr['title'] = "Performing Arts and Dance Semester Two | SSLA Pune";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Explore Semester Two subjects in the Performing Arts and Dance program at SSLA Pune. Advance your understanding of dance techniques, choreography, and performance skills.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/semester-two";

    return view('/academics/courses/semester-two', ['data_arr' => $data_arr]);
})->name('academics.semester-two');

Route::get('semester-three', function () {
    $data_arr = array();
    $data_arr['title'] = "Performing Arts and Dance Semester Three | SSLA Pune";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Explore Semester Three subjects in the Performing Arts and Dance program at SSLA Pune. Develop artistic expression, performance techniques, and creative practice.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/semester-three";

    return view('/academics/courses/semester-three', ['data_arr' => $data_arr]);
})->name('academics.semester-three');

Route::get('semester-four', function () {
    $data_arr = array();
    $data_arr['title'] = "Performing Arts and Dance Semester Four | SSLA Pune";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Explore Semester Four subjects in the Performing Arts and Dance program at SSLA Pune. Strengthen your choreography, performance, and movement skills.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/semester-four";

    return view('/academics/courses/semester-four', ['data_arr' => $data_arr]);
})->name('academics.semester-four');

Route::get('semester-five', function () {
    $data_arr = array();
    $data_arr['title'] = "Performing Arts and Dance Semester Five | SSLA Pune";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Explore Semester Five subjects in the Performing Arts and Dance program at SSLA Pune. Enhance creative performance and advanced dance practices.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/semester-five";

    return view('/academics/courses/semester-five', ['data_arr' => $data_arr]);
})->name('academics.semester-five');

Route::get('semester-six', function () {
    $data_arr = array();
    $data_arr['title'] = "Performing Arts and Dance Semester Six | SSLA Pune";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Explore Semester Six subjects in the Performing Arts and Dance program at SSLA Pune. Gain expertise in performance, choreography, and artistic development.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/semester-six";

    return view('/academics/courses/semester-six', ['data_arr' => $data_arr]);
})->name('academics.semester-six');

Route::get('semester-seven', function () {
    $data_arr = array();
    $data_arr['title'] = "Performing Arts and Dance Semester Seven | SSLA Pune";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Explore Semester Seven subjects in the Performing Arts and Dance program at SSLA Pune. Focus on advanced performance practices, research, and creative projects.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/semester-seven";

    return view('/academics/courses/semester-seven', ['data_arr' => $data_arr]);
})->name('academics.semester-seven');

Route::get('semester-eight', function () {
    $data_arr = array();
    $data_arr['title'] = "Performing Arts and Dance Semester Eight | SSLA Pune";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Explore Semester Eight subjects in the Performing Arts and Dance program at SSLA Pune. Complete your academic journey with advanced performance and capstone projects.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/semester-eight";

    return view('/academics/courses/semester-eight', ['data_arr' => $data_arr]);
})->name('academics.semester-eight');

Route::get('course-performing-arts-theatre', function () {
    $data_arr = array();
    $data_arr['title'] = "Best Theatre Studies Course in Pune | Performing Arts";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Study Theatre at SSLA Pune. Learn acting, stagecraft, dramatic literature, performance theory, and production techniques.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/course-performing-arts-theatre";

    return view('/academics/courses/course-performing-arts-theatre', ['data_arr' => $data_arr]);
})->name('academics.course-performing-arts-theatre');

Route::get('course-physics', function () {
    $data_arr = array();
    $data_arr['title'] = "Best Physics Course in Pune | Physics Program at SSLA";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Explore Physics at SSLA Pune. Study mechanics, electromagnetism, quantum physics, thermodynamics, and modern scientific concepts.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/course-physics";

    return view('/academics/courses/course-physics', ['data_arr' => $data_arr]);
})->name('academics.course-physics');

Route::get('course-women-gender-studies', function () {
    $data_arr = array();
    $data_arr['title'] = "Best Women and Gender Studies Course in Pune";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Explore Women and Gender Studies at SSLA Pune. Examine gender, identity, equality, social justice, and feminist perspectives.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/course-women-gender-studies";

    return view('/academics/courses/course-women-gender-studies', ['data_arr' => $data_arr]);
})->name('academics.course-women-gender-studies');

Route::get('course-integrated-biology', function () {
    $data_arr = array();
    $data_arr['title'] = "Best Integrated Biology Course in Pune | Biology Program";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Study Integrated Biology at SSLA Pune. Explore genetics, ecology, evolution, molecular biology, and interdisciplinary life sciences.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/course-integrated-biology";

    return view('/academics/courses/course-integrated-biology', ['data_arr' => $data_arr]);
})->name('academics.course-integrated-biology');

Route::get('course-performing-arts-music', function () {
    $data_arr = array();
    $data_arr['title'] = "Best Performing Arts and Music Course in Pune";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Explore Music studies at SSLA Pune. Develop musical knowledge, performance skills, creativity, and cultural understanding.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/course-performing-arts-music";

    return view('/academics/courses/course-performing-arts-music', ['data_arr' => $data_arr]);
})->name('academics.course-performing-arts-music');

Route::get('course-peace-conflict-studies', function () {
    $data_arr = array();
    $data_arr['title'] = "Best Peace and Conflict Studies Course in Pune";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Explore Peace and Conflict Studies at SSLA Pune. Understand conflict resolution, peacebuilding, diplomacy, and global challenges.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/course-peace-conflict-studies";

    return view('/academics/courses/course-peace-conflict-studies', ['data_arr' => $data_arr]);
})->name('academics.course-peace-conflict-studies');

Route::get('course-international', function () {
    $data_arr = array();
    $data_arr['title'] = "Best Colleges for Economics in Pune | course-international";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Explore course-international at SSLA Pune. Develop analytical, research, and problem-solving skills while gaining a strong understanding of economic principles and their real-world applications.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/course-international";

    return view('/academics/courses/course-international', ['data_arr' => $data_arr]);
})->name('academics.course-international');

Route::get('internationlisation', function () {
    $data_arr = array();
    $data_arr['title'] = "";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "";
    $data_arr['canonical'] = "https://www.ssla.edu.in/internationlisation";

    return view('/academics/internationlisation', ['data_arr' => $data_arr]);
})->name('academics.internationlisation');

///////// ACADEMICS Routes Ends //////////

///////// Community Routes Start //////////

Route::get('staff', function () {
    $data_arr = array();
    $data_arr['title'] = "Media Management Course | Liberal Arts Colleges in Pune";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Master media management at premier liberal arts colleges in Pune. Elevate your skills in communication, strategy, and digital media.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/staff";
    return view('/community/staff', ['data_arr' => $data_arr]);
})->name('community.staff');

Route::get('faculty', function () {
    $data_arr = array();
    $data_arr['title'] = "Bachelor of Arts Honours | Best Colleges for B.sc in Pune";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Pursue a Bachelor of Arts Honours at one of the best colleges for B.Sc in Pune. Enjoy a well-rounded education with a focus on critical thinking and interdisciplinary skills.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/faculty";
    return view('/community/faculty', ['data_arr' => $data_arr]);
})->name('community.faculty');

Route::get('achievements', function () {
    $data_arr = array();
    $data_arr['title'] = "SSLA Pune Achievements | Liberal Arts College India";
    $data_arr['keywords'] = "liberal arts colleges in india, BA in Liberal Arts, bsc liberal arts and sciences, degree in liberal arts";
    $data_arr['description'] = "SSLA Pune achievements reflect excellence in BA Liberal Arts and BSc Liberal Arts and Sciences at one of the leading liberal arts colleges in India today.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/achievements";
    return view('/community/achievements', ['data_arr' => $data_arr]);
})->name('community.achievements');

Route::get('alumni', function () {
    $data_arr = array();
    $data_arr['title'] = "SSLA Pune Alumni | Liberal Arts Colleges in India";
    $data_arr['keywords'] = "liberal arts colleges in india, BA in Liberal Arts, bsc liberal arts and sciences";
    $data_arr['description'] = "SSLA Pune alumni represent success in BA in Liberal Arts and BSc Liberal Arts and Sciences from one of the leading liberal arts colleges in India today!";
    $data_arr['canonical'] = "https://www.ssla.edu.in/alumni";
    return view('/community/alumni', ['data_arr' => $data_arr]);
})->name('community.alumni');

Route::get('manoranjan-ghosh', function () {
    $data_arr = array();
    $data_arr['title'] = "Bachelor of Arts Honours | Best Colleges for B.sc in Pune";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Pursue a Bachelor of Arts Honours at one of the best colleges for B.Sc in Pune. Enjoy a well-rounded education with a focus on critical thinking and interdisciplinary skills.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/faculty";
    return view('/community/manoranjan-ghosh', ['data_arr' => $data_arr]);
})->name('community.manoranjan-ghosh');

Route::get('facultydetails', function () {
    return redirect('/manoranjan-ghosh', 301);
});

Route::get('manjari-jonnalagadda', function () {
    $data_arr = array();
    $data_arr['title'] = "Bachelor of Arts Honours | Best Colleges for B.sc in Pune";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Pursue a Bachelor of Arts Honours at one of the best colleges for B.Sc in Pune. Enjoy a well-rounded education with a focus on critical thinking and interdisciplinary skills.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/faculty";
    return view('/community/manjirifacultydetails', ['data_arr' => $data_arr]);
})->name('community.manjari-jonnalagadda');

Route::get('renu-vinod', function () {
    $data_arr = array();
    $data_arr['title'] = "Bachelor of Arts Honours | Best Colleges for B.sc in Pune";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Pursue a Bachelor of Arts Honours at one of the best colleges for B.Sc in Pune. Enjoy a well-rounded education with a focus on critical thinking and interdisciplinary skills.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/faculty";
    return view('/community/renufacultydetails', ['data_arr' => $data_arr]);
})->name('community.renu-vinod');

Route::get('karishma-modi', function () {
    $data_arr = array();
    $data_arr['title'] = "Bachelor of Arts Honours | Best Colleges for B.sc in Pune";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Pursue a Bachelor of Arts Honours at one of the best colleges for B.Sc in Pune. Enjoy a well-rounded education with a focus on critical thinking and interdisciplinary skills.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/faculty";
    return view('/community/karishmafacultydetails', ['data_arr' => $data_arr]);
})->name('community.karishma-modi');

Route::get('barry-rodrigue', function () {
    $data_arr = array();
    $data_arr['title'] = "Bachelor of Arts Honours | Best Colleges for B.sc in Pune";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Pursue a Bachelor of Arts Honours at one of the best colleges for B.Sc in Pune. Enjoy a well-rounded education with a focus on critical thinking and interdisciplinary skills.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/faculty";
    return view('/community/barryfacultydetails', ['data_arr' => $data_arr]);
})->name('community.barry-rodrigue');

Route::get('gitanjali-roy', function () {
    $data_arr = array();
    $data_arr['title'] = "Bachelor of Arts Honours | Best Colleges for B.sc in Pune";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Pursue a Bachelor of Arts Honours at one of the best colleges for B.Sc in Pune. Enjoy a well-rounded education with a focus on critical thinking and interdisciplinary skills.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/faculty";
    return view('/community/gitanjalifacultydetails', ['data_arr' => $data_arr]);
})->name('community.gitanjali-roy');

Route::get('students', function () {
    $data_arr = array();
    $data_arr['title'] = "Students at SSLA Pune | Liberal Arts Programme India";
    $data_arr['keywords'] = "liberal arts programme, BA hons humanities and social sciences, bachelor of arts honours";
    $data_arr['description'] = "Student life at SSLA Pune within a liberal arts programme offering BA Hons Humanities and Social Sciences and Bachelor of Arts Honours degrees in Pune.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/students";
    return view('/community/students', ['data_arr' => $data_arr]);
})->name('community.students');

Route::get('student', function () {
    return redirect('/students', 301);
});

Route::get('anurupa-ghatge', function () {
    $data_arr = array();
    $data_arr['title'] = "Bachelor of Arts Honours | Best Colleges for B.sc in Pune";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Pursue a Bachelor of Arts Honours at one of the best colleges for B.Sc in Pune. Enjoy a well-rounded education with a focus on critical thinking and interdisciplinary skills.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/faculty";
    return view('/community/anurupa-ghatge', ['data_arr' => $data_arr]);
})->name('community.anurupa-ghatge');

Route::get('shweta-deshpande', function () {
    $data_arr = array();
    $data_arr['title'] = "Bachelor of Arts Honours | Best Colleges for B.sc in Pune";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Pursue a Bachelor of Arts Honours at one of the best colleges for B.Sc in Pune. Enjoy a well-rounded education with a focus on critical thinking and interdisciplinary skills.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/faculty";
    return view('/community/shweta-deshpande', ['data_arr' => $data_arr]);
})->name('community.shweta-deshpande');

Route::get('gayatri-mendanha', function () {
    $data_arr = array();
    $data_arr['title'] = "Bachelor of Arts Honours | Best Colleges for B.sc in Pune";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Pursue a Bachelor of Arts Honours at one of the best colleges for B.Sc in Pune. Enjoy a well-rounded education with a focus on critical thinking and interdisciplinary skills.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/faculty";
    return view('/community/gayatri-mendanha', ['data_arr' => $data_arr]);
})->name('community.gayatri-mendanha');

Route::get('nikhil-thorat', function () {
    $data_arr = array();
    $data_arr['title'] = "Bachelor of Arts Honours | Best Colleges for B.sc in Pune";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Pursue a Bachelor of Arts Honours at one of the best colleges for B.Sc in Pune. Enjoy a well-rounded education with a focus on critical thinking and interdisciplinary skills.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/faculty";
    return view('/community/nikhil-thorat', ['data_arr' => $data_arr]);
})->name('community.nikhil-thorat');

Route::get('ananya-dutta', function () {
    $data_arr = array();
    $data_arr['title'] = "Bachelor of Arts Honours | Best Colleges for B.sc in Pune";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Pursue a Bachelor of Arts Honours at one of the best colleges for B.Sc in Pune. Enjoy a well-rounded education with a focus on critical thinking and interdisciplinary skills.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/faculty";
    return view('/community/ananya-dutta', ['data_arr' => $data_arr]);
})->name('community.ananya-dutta');

Route::get('richa-minocha', function () {
    $data_arr = array();
    $data_arr['title'] = "Bachelor of Arts Honours | Best Colleges for B.sc in Pune";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Pursue a Bachelor of Arts Honours at one of the best colleges for B.Sc in Pune. Enjoy a well-rounded education with a focus on critical thinking and interdisciplinary skills.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/faculty";
    return view('/community/richa-minocha', ['data_arr' => $data_arr]);
})->name('community.richa-minocha');

Route::get('suchetana-banerjee', function () {
    $data_arr = array();
    $data_arr['title'] = "Bachelor of Arts Honours | Best Colleges for B.sc in Pune";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Pursue a Bachelor of Arts Honours at one of the best colleges for B.Sc in Pune. Enjoy a well-rounded education with a focus on critical thinking and interdisciplinary skills.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/faculty";
    return view('/community/suchetana-banerjee', ['data_arr' => $data_arr]);
})->name('community.suchetana-banerjee');

Route::get('vasudev-menon', function () {
    $data_arr = array();
    $data_arr['title'] = "Bachelor of Arts Honours | Best Colleges for B.sc in Pune";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Pursue a Bachelor of Arts Honours at one of the best colleges for B.Sc in Pune. Enjoy a well-rounded education with a focus on critical thinking and interdisciplinary skills.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/faculty";
    return view('/community/vasudev-menon', ['data_arr' => $data_arr]);
})->name('community.vasudev-menon');

Route::get('kishori-kasat', function () {
    $data_arr = array();
    $data_arr['title'] = "Bachelor of Arts Honours | Best Colleges for B.sc in Pune";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Pursue a Bachelor of Arts Honours at one of the best colleges for B.Sc in Pune. Enjoy a well-rounded education with a focus on critical thinking and interdisciplinary skills.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/faculty";
    return view('/community/kishori-kasat', ['data_arr' => $data_arr]);
})->name('community.kishori-kasat');

Route::get('uday-sinha', function () {
    $data_arr = array();
    $data_arr['title'] = "Bachelor of Arts Honours | Best Colleges for B.sc in Pune";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Pursue a Bachelor of Arts Honours at one of the best colleges for B.Sc in Pune. Enjoy a well-rounded education with a focus on critical thinking and interdisciplinary skills.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/faculty";
    return view('/community/uday-sinha', ['data_arr' => $data_arr]);
})->name('community.uday-sinha');

Route::get('atiya-fatima', function () {
    $data_arr = array();
    $data_arr['title'] = "Bachelor of Arts Honours | Best Colleges for B.sc in Pune";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Pursue a Bachelor of Arts Honours at one of the best colleges for B.Sc in Pune. Enjoy a well-rounded education with a focus on critical thinking and interdisciplinary skills.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/faculty";
    return view('/community/atiya-fatima', ['data_arr' => $data_arr]);
})->name('community.atiya-fatima');

Route::get('debapriya-ganguly', function () {
    $data_arr = array();
    $data_arr['title'] = "Bachelor of Arts Honours | Best Colleges for B.sc in Pune";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Pursue a Bachelor of Arts Honours at one of the best colleges for B.Sc in Pune. Enjoy a well-rounded education with a focus on critical thinking and interdisciplinary skills.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/faculty";
    return view('/community/debapriya-ganguly', ['data_arr' => $data_arr]);
})->name('community.debapriya-ganguly');

Route::get('damini-kulkarni', function () {
    $data_arr = array();
    $data_arr['title'] = "Bachelor of Arts Honours | Best Colleges for B.sc in Pune";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Pursue a Bachelor of Arts Honours at one of the best colleges for B.Sc in Pune. Enjoy a well-rounded education with a focus on critical thinking and interdisciplinary skills.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/faculty";
    return view('/community/damini-kulkarni', ['data_arr' => $data_arr]);
})->name('community.damini-kulkarni');

Route::get('afshan-majid', function () {
    $data_arr = array();
    $data_arr['title'] = "Bachelor of Arts Honours | Best Colleges for B.sc in Pune";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Pursue a Bachelor of Arts Honours at one of the best colleges for B.Sc in Pune. Enjoy a well-rounded education with a focus on critical thinking and interdisciplinary skills.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/faculty";
    return view('/community/afshan-majid', ['data_arr' => $data_arr]);
})->name('community.afshan-majid');

Route::get('sakshi-juneja', function () {
    $data_arr = array();
    $data_arr['title'] = "Bachelor of Arts Honours | Best Colleges for B.sc in Pune";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Pursue a Bachelor of Arts Honours at one of the best colleges for B.Sc in Pune. Enjoy a well-rounded education with a focus on critical thinking and interdisciplinary skills.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/faculty";
    return view('/community/sakshi-juneja', ['data_arr' => $data_arr]);
})->name('community.sakshi-juneja');

Route::get('sumithra-surendralal', function () {
    $data_arr = array();
    $data_arr['title'] = "Bachelor of Arts Honours | Best Colleges for B.sc in Pune";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Pursue a Bachelor of Arts Honours at one of the best colleges for B.Sc in Pune. Enjoy a well-rounded education with a focus on critical thinking and interdisciplinary skills.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/faculty";
    return view('/community/sumithra-surendralal', ['data_arr' => $data_arr]);
})->name('community.sumithra-surendralal');

Route::get('sulakshna-sen', function () {
    $data_arr = array();
    $data_arr['title'] = "Bachelor of Arts Honours | Best Colleges for B.sc in Pune";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Pursue a Bachelor of Arts Honours at one of the best colleges for B.Sc in Pune. Enjoy a well-rounded education with a focus on critical thinking and interdisciplinary skills.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/faculty";
    return view('/community/sulakshna-sen', ['data_arr' => $data_arr]);
})->name('community.sulakshna-sen');

Route::get('esha-prasad', function () {
    $data_arr = array();
    $data_arr['title'] = "Bachelor of Arts Honours | Best Colleges for B.sc in Pune";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Pursue a Bachelor of Arts Honours at one of the best colleges for B.Sc in Pune. Enjoy a well-rounded education with a focus on critical thinking and interdisciplinary skills.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/faculty";

    return view('/community/esha-prasad', ['data_arr' => $data_arr]);
})->name('community.esha-prasad');

Route::get('aditi-athreya', function () {
    $data_arr = array();
    $data_arr['title'] = "Aditi Athreya | Faculty Profile | Symbiosis School for Liberal Arts";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Learn more about Aditi Athreya, faculty member at Symbiosis School for Liberal Arts, including academic background, research interests, publications, and teaching experience.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/aditi-athreya";

    return view('/community/aditi-athreya', ['data_arr' => $data_arr]);
})->name('community.aditi-athreya');

Route::get('silvia-fernandes', function () {
    $data_arr = array();
    $data_arr['title'] = "Dr. Silvia Fernandes | Faculty Profile | Symbiosis School for Liberal Arts";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Learn more about Dr. Silvia Fernandes, faculty member at Symbiosis School for Liberal Arts, including academic background, research interests, publications, and teaching experience.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/silvia-fernandes";

    return view('/community/silvia-fernandes', ['data_arr' => $data_arr]);
})->name('community.silvia-fernandes');

Route::get('abhik-bhattacharya', function () {
    $data_arr = array();
    $data_arr['title'] = "Dr. Abhik Bhattacharya | Faculty Profile | Symbiosis School for Liberal Arts";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Learn more about Dr. Abhik Bhattacharya, faculty member at Symbiosis School for Liberal Arts, including academic background, research interests, publications, and teaching experience.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/abhik-bhattacharya";

    return view('/community/abhik-bhattacharya', ['data_arr' => $data_arr]);
})->name('community.abhik-bhattacharya');

Route::get('souvik-chatterjee', function () {
    $data_arr = array();
    $data_arr['title'] = "Dr. Souvik Chatterjee | Faculty Profile | Symbiosis School for Liberal Arts";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Learn more about Dr. Souvik Chatterjee, faculty member at Symbiosis School for Liberal Arts, including academic background, research interests, publications, and teaching experience.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/souvik-chatterjee";

    return view('/community/souvik-chatterjee', ['data_arr' => $data_arr]);
})->name('community.souvik-chatterjee');

///////// Community Routes Ends //////////

Route::get('contact-us', function () {
    $data_arr = array();
    $data_arr['title'] = "Contact SSLA Pune | Top Liberal Arts College in India";
    $data_arr['keywords'] = "liberal arts colleges in pune, liberal arts colleges in india, BA in Liberal Arts, bsc liberal arts and sciences, liberal arts courses, degree in liberal arts, bachelor of liberal arts degree";
    $data_arr['description'] = "Contact SSLA Pune, one of the liberal arts colleges in India, for BA Liberal Arts, BSc Liberal Arts and Sciences, admissions, courses and academic support.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/contact-us";
    return view('contact-us', ['data_arr' => $data_arr]);
})->name('contact-us');

///////// Research Routes Start //////////

Route::get('confluence-journal-interdisciplinary-studies', function () {
    $data_arr = array();
    $data_arr['title'] = "CJIDS at SSLA Pune | Liberal Arts Programme India";
    $data_arr['keywords'] = "liberal arts programme, BA in Liberal Arts, degree in liberal arts, liberal arts colleges in india";
    $data_arr['description'] = "CJIDS at SSLA Pune supports teaching and research within a liberal arts programme, strengthening BA in Liberal Arts and degree in liberal arts studies in India.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/confluence-journal-interdisciplinary-studies";
    return view('/research/confluence-journal-interdisciplinary-studies', ['data_arr' => $data_arr]);
})->name('research.confluence-journal-interdisciplinary-studies');

Route::get('student-research', function () {
    $data_arr = array();
    $data_arr['title'] = "Student Research at SSLA Pune | Liberal Arts Degree";
    $data_arr['keywords'] = "ba liberal arts subjects, bsc liberal arts and sciences, liberal arts programme";
    $data_arr['description'] = "Student research at SSLA Pune supports BA Liberal Arts subjects and BSc Liberal Arts and Sciences within a strong liberal arts programme in India.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/student-research";
    return view('/research/student-research', ['data_arr' => $data_arr]);
})->name('research.student-research');

Route::get('research-colloquium', function () {
    $data_arr = array();
    $data_arr['title'] = "Research Colloquium at SSLA Pune | Liberal Arts India";
    $data_arr['keywords'] = "ba liberal arts subjects, bsc liberal arts and sciences, liberal arts colleges in india";
    $data_arr['description'] = "Research colloquium at SSLA Pune features BA Liberal Arts subjects and BSc Liberal Arts and Sciences at liberal arts colleges in India programme study.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/research-colloquium";
    return view('/research/research-colloquium', ['data_arr' => $data_arr]);
})->name('research.research-colloquium');

Route::get('thinking-research-at-ssla', function () {
    $data_arr = array();
    $data_arr['title'] = "BA in Arts and Science | Bachelor of Arts Honours - SSLA Pune";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Pursue a BA in Arts and Science or Bachelor of Arts Honours at SSLA Pune. Enjoy a comprehensive curriculum that fosters critical thinking and interdisciplinary learning.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/thinking-research-at-ssla";
    return view('/research/thinking-research-at-ssla', ['data_arr' => $data_arr]);
})->name('research.thinking-research-at-ssla');

///////// Research Routes Ends //////////

///////// Events Routes Start /////////

Route::get('symbiosis-literary-festival', function () {
    $data_arr = array();
    $data_arr['title'] = "BA in Arts and Science | Bachelor of Arts Honours - SSLA Pune";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Pursue a BA in Arts and Science or Bachelor of Arts Honours at SSLA Pune. Enjoy a comprehensive curriculum that fosters critical thinking and interdisciplinary learning.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/symbiosis-literary-festival";
    return view('/events/symbiosis-literary-festival', ['data_arr' => $data_arr]);
})->name('events.');

Route::get('red-carpet', function () {
    $data_arr = array();
    $data_arr['title'] = "BA in Arts and Science | Bachelor of Arts Honours - SSLA Pune";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Pursue a BA in Arts and Science or Bachelor of Arts Honours at SSLA Pune. Enjoy a comprehensive curriculum that fosters critical thinking and interdisciplinary learning.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/red-carpet";
    return view('/events/red-carpet', ['data_arr' => $data_arr]);
})->name('events.');

Route::get('inter-collegiate-event', function () {
    $data_arr = array();
    $data_arr['title'] = "BA in Arts and Science | Bachelor of Arts Honours - SSLA Pune";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Pursue a BA in Arts and Science or Bachelor of Arts Honours at SSLA Pune. Enjoy a comprehensive curriculum that fosters critical thinking and interdisciplinary learning.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/inter-collegiate-event";
    return view('/events/inter-collegiate-event', ['data_arr' => $data_arr]);
})->name('events.');

Route::get('events-archives', function () {
    $data_arr = array();
    $data_arr['title'] = "BA in Arts and Science | Bachelor of Arts Honours - SSLA Pune";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Pursue a BA in Arts and Science or Bachelor of Arts Honours at SSLA Pune. Enjoy a comprehensive curriculum that fosters critical thinking and interdisciplinary learning.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/events-archives";
    return view('/events/events-archives', ['data_arr' => $data_arr]);
})->name('events.');

Route::get('orientation-week', function () {
    $data_arr = array();
    $data_arr['title'] = "BA in Arts and Science | Bachelor of Arts Honours - SSLA Pune";
    $data_arr['keywords'] = "";
    $data_arr['description'] = "Pursue a BA in Arts and Science or Bachelor of Arts Honours at SSLA Pune. Enjoy a comprehensive curriculum that fosters critical thinking and interdisciplinary learning.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/orientation-week";
    return view('/events/orientation-week', ['data_arr' => $data_arr]);
})->name('events.');

Route::get('student-lead-events', function () {
    $data_arr = array();
    $data_arr['title'] = "Student Lead Events | Symbiosis School for Liberal Arts Pune";
    $data_arr['keywords'] = "student lead events, student-led initiatives, SSLA events, Symbiosis School for Liberal Arts Pune, student clubs, campus events";
    $data_arr['description'] = "Explore student-led events and initiatives at Symbiosis School for Liberal Arts (SSLA), Pune, celebrating creativity, leadership and community.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/student-lead-events";
    return view('/events/student-lead-events', ['data_arr' => $data_arr]);
})->name('events.');

Route::get('ssla-farewell-ceremony', function () {
    $data_arr = array();
    $data_arr['title'] = "SSLA Farewell Ceremony | Symbiosis School for Liberal Arts Pune";
    $data_arr['keywords'] = "SSLA farewell ceremony, Symbiosis School for Liberal Arts farewell, graduating students celebration, SSLA Pune events";
    $data_arr['description'] = "SSLA Farewell Ceremony celebrates the achievements, experiences and growth of graduating students at Symbiosis School for Liberal Arts, Pune.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/ssla-farewell-ceremony";
    return view('/events/ssla-farewell-ceremony', ['data_arr' => $data_arr]);
})->name('events.');

///////// Events Routes Ends //////////

///////// Footer Routes Start //////////

Route::get('life-after-ssla', function () {
    $data_arr = array();
    $data_arr['title'] = "Liberal Arts Colleges in India | Life After SSLA Pune";
    $data_arr['keywords'] = "liberal arts colleges in india, BA Liberal Arts, BSc Liberal Arts and Sciences, liberal arts college";
    $data_arr['description'] = "Life after SSLA Pune with BA Liberal Arts and BSc Liberal Arts and Sciences. Career options, higher studies and outcomes from a leading liberal arts college in India.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/life-after-ssla";
    return view('/footer/life-after-ssla', ['data_arr' => $data_arr]);
});

Route::get('privacy-policy', function () {
    $data_arr = array();
    $data_arr['title'] = "Liberal Arts Colleges in India | Life After SSLA Pune";
    $data_arr['keywords'] = "liberal arts colleges in india, BA Liberal Arts, BSc Liberal Arts and Sciences, liberal arts college";
    $data_arr['description'] = "Life after SSLA Pune with BA Liberal Arts and BSc Liberal Arts and Sciences. Career options, higher studies and outcomes from a leading liberal arts college in India.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/privacy-policy";
    return view('/footer/privacy-policy', ['data_arr' => $data_arr]);
});

Route::get('caution-notice', function () {
    $data_arr = array();
    $data_arr['title'] = "Liberal Arts Colleges in India | Life After SSLA Pune";
    $data_arr['keywords'] = "liberal arts colleges in india, BA Liberal Arts, BSc Liberal Arts and Sciences, liberal arts college";
    $data_arr['description'] = "Life after SSLA Pune with BA Liberal Arts and BSc Liberal Arts and Sciences. Career options, higher studies and outcomes from a leading liberal arts college in India.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/caution-notice";
    return view('/footer/caution-notice', ['data_arr' => $data_arr]);
});

///////// Footer Routes Ends //////////

Route::get('heading', function () {
    $data_arr = array();
    $data_arr['title'] = "Liberal Arts Colleges in India | Life After SSLA Pune";
    $data_arr['keywords'] = "liberal arts colleges in india, BA Liberal Arts, BSc Liberal Arts and Sciences, liberal arts college";
    $data_arr['description'] = "Life after SSLA Pune with BA Liberal Arts and BSc Liberal Arts and Sciences. Career options, higher studies and outcomes from a leading liberal arts college in India.";
    $data_arr['canonical'] = "https://www.ssla.edu.in/caution-notice";
    return view('/footer/heading', ['data_arr' => $data_arr]);
});


