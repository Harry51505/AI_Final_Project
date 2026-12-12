<?php

namespace Database\Seeders;

use App\Models\Job;
use Illuminate\Database\Seeder;

class LiveJobSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $checkedAt = '2026-12-10 00:00:00';
        $source = 'Official employer careers page';
        $jobs = [
            [
                'title' => 'Technology- Cyber Security, Full Time Analyst, Philippines 2027',
                'company' => 'Citi',
                'location' => 'Taguig, Metro Manila, Philippines',
                'employment_type' => 'Full-time · Hybrid',
                'description' => 'Early-career technology analyst program in Citi’s Chief Information Security Office, with work supporting the security of the bank and client information. The program may also provide exposure to software development and data analytics.',
                'required_skills' => ['Cybersecurity', 'Information Technology', 'Security', 'Java', 'React', 'Angular', 'Splunk', 'Data Analytics'],
                'qualifications' => 'Graduation between December 2026 and July 2027; bachelor’s degree in cybersecurity, IT, MIS, or another technology-related field. A 3.0 GPA is preferred. Applicants must be authorized to work in the Philippines without sponsorship.',
                'posted_at' => '2026-11-16',
                'application_url' => 'https://citi.wd5.myworkdayjobs.com/2/job/Taguig--Philippines/Technology--Cyber-Security--Full-Time-Analyst--Philippines-2027_261004140/apply',
                'source_url' => 'https://jobs.citi.com/job/city-of-taguig/technology-cyber-security-full-time-analyst-philippines-2027/287/102455436896',
            ],
            [
                'title' => 'Technology-Infrastructure, Full Time Analyst, Philippines 2027',
                'company' => 'Citi',
                'location' => 'Taguig, Metro Manila, Philippines',
                'employment_type' => 'Full-time · Hybrid',
                'description' => 'Early-career technology analyst program focused on infrastructure services, including facilities, network connectivity, computing resources, and data management. Analyst placements may also include software development or data analytics.',
                'required_skills' => ['IT Infrastructure', 'Networking', 'Data Centers', 'Java', 'Spring', 'React', 'Angular', 'Splunk', 'Data Analytics'],
                'qualifications' => 'Graduation between December 2026 and July 2027; bachelor’s degree in computer science, computer engineering, IT, MIS, or another technology-related field. A 3.0 GPA is preferred. Applicants must be authorized to work in the Philippines without sponsorship.',
                'posted_at' => '2026-10-26',
                'application_url' => 'https://citi.wd5.myworkdayjobs.com/2/job/Taguig--Philippines/Technology-Infrastructure--Full-Time-Analyst--Philippines-2027_261004147/apply',
                'source_url' => 'https://jobs.citi.com/job/city-of-taguig/technology-infrastructure-full-time-analyst-philippines-2027/287/102455436176',
            ],
            [
                'title' => 'Data Analyst',
                'company' => 'ING Hubs Philippines',
                'location' => 'Makati City, Philippines',
                'employment_type' => 'Full-time',
                'description' => 'Develop analytics and insights to improve efficiency, risk management, and customer experience. The role includes gathering requirements, integrating data, building analytical models, publishing dashboards, and maintaining analytics assets.',
                'required_skills' => ['Data Analysis', 'SQL', 'Data Warehousing', 'Data Modeling', 'Power BI', 'Tableau', 'Python', 'Data Visualization'],
                'qualifications' => 'Bachelor’s degree in a quantitative field or related discipline. The posting asks for at least two years of data-related experience, relational database and warehouse experience, and proficiency in SQL or similar tools.',
                'posted_at' => '2026-11-26',
                'application_url' => 'https://careers.ing.com/en/job/makati-city/data-analyst/3121/47255013120',
                'source_url' => 'https://careers.ing.com/en/job/makati-city/data-analyst/3121/47255013120',
            ],
            [
                'title' => 'Frontend Engineer',
                'company' => 'ING Hubs Philippines',
                'location' => 'Makati City, Philippines',
                'employment_type' => 'Full-time',
                'description' => 'Build and test web interfaces using reusable web components and JavaScript frameworks, working with designers and backend engineers to deliver responsive applications.',
                'required_skills' => ['Frontend Development', 'HTML', 'CSS', 'JavaScript', 'Web Components', 'React', 'Angular', 'Vue.js', 'REST APIs', 'Playwright', 'Selenium', 'Docker'],
                'qualifications' => 'Bachelor’s degree in computer science, IT, or a related field. The posting describes a 5+ year IT experience profile and asks for experience with frontend frameworks, web components, testing, REST APIs, and CI/CD.',
                'posted_at' => '2026-11-25',
                'application_url' => 'https://careers.ing.com/en/job/makati-city/frontend-engineer/3121/47219420224',
                'source_url' => 'https://careers.ing.com/en/job/makati-city/frontend-engineer/3121/47219420224',
            ],
        ];

        foreach ($jobs as $job) {
            Job::query()->updateOrCreate(
                ['title' => $job['title'], 'company' => $job['company'], 'source_label' => $source],
                [
                    ...$job,
                    'source_label' => $source,
                    'verified_at' => $checkedAt,
                    'is_sample' => false,
                    'is_active' => true,
                ],
            );
        }
    }
}
