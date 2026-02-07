<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $highlights = [
            'Global Recognition',
            'State-of-the-art Infrastructure',
            'Diverse Community',
        ];

        $featured = [
            ['title' => 'BSc Computer Science', 'summary' => 'A comprehensive program covering algorithms, AI, and software engineering.'],
            ['title' => 'MBA in International Business', 'summary' => 'Develop global leadership skills and strategic business acumen.'],
            ['title' => 'BDes in Interaction Design', 'summary' => 'Craft meaningful experiences at the intersection of design and technology.'],
        ];

        return view('pages.home', compact('highlights','featured'));
    }

    public function about()
    {
        $mission = 'Our mission is to empower individuals through world-class education, cutting-edge research, and a commitment to social responsibility. We strive to foster a culture of innovation, integrity, and inclusivity.';
        $history = 'Founded in 1995, IAX Institute started with a single building and a bold vision. Over the past three decades, we have evolved into a premier multidisciplinary institution, home to three campuses and over 50,000 alumni worldwide.';
        return view('pages.about', compact('mission','history'));
    }

    public function programs()
    {
        $programs = [
            ['name' => 'BSc Computer Science', 'level' => 'Undergraduate', 'duration' => '4 Years'],
            ['name' => 'BEng Mechanical Engineering', 'level' => 'Undergraduate', 'duration' => '4 Years'],
            ['name' => 'BA Psychology', 'level' => 'Undergraduate', 'duration' => '3 Years'],
            ['name' => 'MSc Data Science', 'level' => 'Postgraduate', 'duration' => '2 Years'],
            ['name' => 'MBA', 'level' => 'Postgraduate', 'duration' => '2 Years'],
            ['name' => 'PhD in Artificial Intelligence', 'level' => 'Doctoral', 'duration' => '3-5 Years'],
        ];
        return view('pages.programs', compact('programs'));
    }

    public function team()
    {
        $leadership = [
            ['name' => 'Dr. Eleanor Vance', 'role' => 'President & Vice-Chancellor'],
            ['name' => 'Prof. Marcus Thorne', 'role' => 'Provost & Senior VP'],
            ['name' => 'Dr. Julianne Moore', 'role' => 'Dean of Research'],
        ];

        $faculty = [
            ['name' => 'Dr. Alan Grant', 'title' => 'Professor of Computer Science'],
            ['name' => 'Dr. Ellie Sattler', 'title' => 'Assoc. Professor of Biology'],
            ['name' => 'Prof. Ian Malcolm', 'title' => 'Lecturer in Mathematics'],
            ['name' => 'Dr. Sarah Harding', 'title' => 'Senior Researcher, Behavioral Science'],
            ['name' => 'Prof. Henry Wu', 'title' => 'Head of Bio-Engineering'],
            ['name' => 'Dr. Claire Dearing', 'title' => 'Director of Operations Management'],
            ['name' => 'Mr. Owen Grady', 'title' => 'Instructor, Animal Behavior'],
            ['name' => 'Ms. Ray Arnold', 'title' => 'Chief Technology Officer'],
        ];

        return view('pages.team', compact('leadership','faculty'));
    }

    public function courses()
    {
        $courses = [
            ['title' => 'CS101: Intro to Programming', 'program' => 'Computer Science'],
            ['title' => 'CS202: Data Structures & Algorithms', 'program' => 'Computer Science'],
            ['title' => 'AI301: Machine Learning Basics', 'program' => 'Data Science'],
            ['title' => 'MGT101: Principles of Management', 'program' => 'MBA'],
            ['title' => 'MKT202: Digital Marketing Strategy', 'program' => 'MBA'],
            ['title' => 'ENG101: Thermodynamics', 'program' => 'Mechanical Engineering'],
            ['title' => 'PSY101: Intro to Psychology', 'program' => 'Psychology'],
            ['title' => 'DS401: Big Data Analytics', 'program' => 'Data Science'],
            ['title' => 'ART101: Design Fundamentals', 'program' => 'Interaction Design'],
        ];
        return view('pages.courses', compact('courses'));
    }

    public function careers()
    {
        $jobs = [
            ['title' => 'Assistant Professor (Computer Science)', 'location' => 'Tech Campus'],
            ['title' => 'Lab Technician (Mechanical Eng)', 'location' => 'Main Campus'],
            ['title' => 'Admissions Counselor', 'location' => 'Lakeside Campus'],
            ['title' => 'Research Associate (AI Lab)', 'location' => 'Tech Campus'],
            ['title' => 'Student Affairs Coordinator', 'location' => 'Main Campus'],
        ];
        return view('pages.careers', compact('jobs'));
    }

    public function alumni()
    {
        $alumni = [
            ['name' => 'Sarah Johnson', 'note' => 'Senior Engineer at Google', 'class' => '2015'],
            ['name' => 'Michael Chen', 'note' => 'Founder of FinTech StartUp', 'class' => '2012'],
            ['name' => 'David Miller', 'note' => 'Director at Non-Profit Org', 'class' => '2018'],
            ['name' => 'Emily Davis', 'note' => 'Award-winning Architect', 'class' => '2016'],
        ];
        return view('pages.alumni', compact('alumni'));
    }
}
