<?php

namespace App\Support;

/** Data sementara. Nanti diganti query database. */
class DummyPortfolio
{
    public static function profile(): array
    {
        return [
            'full_name' => 'Aqila Nur Azza',
            'headline' => 'Business & Technology Enthusiast',
            'biography' => 'With a foundation in Business Information Systems and hands-on experience across enterprise analysis and data modeling, I thrive at the intersection where business objectives meet clean technical execution.',
            'email' => 'hello@example.com',
            'location' => 'Indonesia',
            // Format internasional tanpa +, spasi, atau tanda hubung (62 = Indonesia, tanpa 0 di depan).
            'whatsapp' => '6281234567890',
            'profile_photo' => 'images/portfolio/hero-portrait.png',
            'cv_file' => 'files/cv.pdf',
            'social_links' => [
                'LinkedIn' => 'https://www.linkedin.com/',
                'GitHub' => 'https://github.com/',
            ],
        ];
    }

    public static function skills(): array
    {
        return [
            ['name' => 'Business Analysis', 'description' => 'Requirements elicitation, BPMN 2.0 process mapping, and stakeholder alignment.', 'tools' => 'BRD · BPMN'],
            ['name' => 'System Analysis', 'description' => 'UML modeling, relational database architecture, and API integration specs.', 'tools' => 'UML · ERD'],
            ['name' => 'Data Analytics', 'description' => 'Exploratory SQL querying, KPI dashboarding, and demand forecasting models.', 'tools' => 'SQL · BI'],
            ['name' => 'Application Development', 'description' => 'Building clean, responsive internal tools and web applications with modern stacks.', 'tools' => 'WEB · API'],
        ];
    }

    public static function skillGroups(): array
    {
        return [
            [
                'label' => 'Core Discipline',
                'category' => 'Business & System Analysis',
                'description' => 'Structuring business workflows, eliciting user needs, and authoring clear technical specifications.',
                'skills' => ['Business Process Analysis', 'Requirements Gathering', 'System Analysis', 'Business Requirements Documentation', 'UML and BPMN', 'User Requirement Analysis', 'System Documentation'],
            ],
            [
                'label' => 'Decision Intelligence',
                'category' => 'Data Analytics',
                'description' => 'Transforming raw operational datasets into executive dashboards, forecasts, and actionable insights.',
                'skills' => ['SQL', 'Python', 'Microsoft Excel', 'Power BI', 'Looker Studio', 'Data Visualization', 'Data Processing'],
            ],
            [
                'label' => 'Engineering',
                'category' => 'Programming & Development',
                'description' => 'Developing web applications, internal business tools, and cross-platform mobile interfaces.',
                'skills' => ['PHP', 'Java', 'JavaScript', 'HTML and CSS', 'Laravel', 'Flutter and Dart', 'Bootstrap'],
            ],
            [
                'label' => 'Data Architecture',
                'category' => 'Database & Integration',
                'description' => 'Designing normalized schemas, orchestrating ETL pipelines, and connecting services via REST APIs.',
                'skills' => ['MySQL', 'Firebase', 'REST API Integration', 'ETL', 'Database Management'],
            ],
            [
                'label' => 'Daily Stack',
                'category' => 'Tools & Technologies',
                'description' => 'Platforms used for UI prototyping, version control, ETL orchestration, and software delivery.',
                'skills' => ['Figma', 'GitHub', 'Visual Studio Code', 'Android Studio', 'Pentaho'],
            ],
            [
                'label' => 'Collaboration',
                'category' => 'Professional Skills',
                'description' => 'Interpersonal and analytical habits that keep cross-functional teams aligned and deliverables accurate.',
                'skills' => ['Analytical Thinking', 'Problem Solving', 'Communication', 'Team Collaboration', 'Adaptability', 'Attention to Detail'],
            ],
        ];
    }

    public static function experiences(): array
    {
        return [
            [
                'title' => 'Information Systems & Operations Intern',
                'organization' => 'PT PLN Nusantara Power UP Paiton',
                'category' => 'Internship Experience',
                'note' => 'Paiton, East Java',
                'start_date' => '2025-06-01',
                'end_date' => '2025-09-01',
                'description' => 'Supported internal system documentation, operational data reporting, and workflow analysis within the power generation unit’s administrative and IT operations team.',
                'contributions' => [
                    'Documented as-is internal reporting workflows and identified bottlenecks in daily operational logs.',
                    'Assisted in structuring SQL queries and Excel summary templates for weekly performance reviews.',
                    'Collaborated with engineers and administrative staff to validate system requirement notes.',
                ],
                'tags' => ['System Documentation', 'SQL', 'Process Analysis'],
                'image' => 'images/portfolio/experience-pln.png',
            ],
            [
                'title' => 'Administrative & Public Relations Staff',
                'organization' => 'KSPM CORE 2025',
                'category' => 'Organizational Experience',
                'start_date' => '2025-01-01',
                'end_date' => '2025-12-01',
                'description' => 'Managed organizational correspondence, external partner communications, and event publicity for the student capital market study group.',
                'details' => 'More details coming soon.',
            ],
            [
                'title' => 'Ignite Future Fest 2025',
                'organization' => 'Presenter & Program Contributor · Campus Innovation Forum',
                'category' => 'Public Speaking & Events',
                'note' => 'Event & Stage Role',
                'start_date' => '2025-10-01',
                'end_date' => null,
                'description' => 'Presented analytical insights on youth digital readiness and collaborated with the organizing committee to deliver a smooth, engaging main-stage program.',
            ],
            [
                'title' => 'Digital Literacy Volunteer Mentor',
                'organization' => 'Community MSME Empowerment Program',
                'category' => 'Leadership & Volunteering',
                'start_date' => '2024-08-01',
                'end_date' => '2024-11-01',
                'description' => 'Guided local small business owners in adopting simple spreadsheet bookkeeping, digital inventory logs, and online payment tracking.',
            ],
            [
                'title' => 'Data Analytics & Business Intelligence Bootcamp',
                'organization' => 'Intensive Applied Analytics Program',
                'category' => 'Professional Development',
                'start_date' => '2025-03-01',
                'end_date' => '2025-05-01',
                'description' => 'Completed hands-on training in relational SQL querying, Python data cleaning, ETL concepts with Pentaho, and executive dashboard design in Power BI & Looker Studio.',
            ],
        ];
    }

    public static function certifications(): array
    {
        return [
            [
                'title' => 'Business Analysis Foundations',
                'issuer' => 'Professional Business Analysis Institute (Placeholder)',
                'category' => 'Business Analysis',
                'issue_date' => '2025-06-01',
                'credential_id' => 'BAF-2025-001',
                'credential_url' => null,
                'image' => 'images/portfolio/certificate-1.png',
            ],
            [
                'title' => 'Applied Data Analytics & SQL',
                'issuer' => 'Data & BI Academy (Placeholder)',
                'category' => 'Data Analytics',
                'issue_date' => '2025-05-01',
                'credential_id' => 'DA-2025-089',
                'credential_url' => null,
                'image' => 'images/portfolio/certificate-2.png',
            ],
            [
                'title' => 'Enterprise Systems & BPMN',
                'issuer' => 'Information Systems Workshop Series (Placeholder)',
                'category' => 'System Analysis',
                'issue_date' => '2024-11-01',
                'credential_id' => 'ESB-2024-042',
                'credential_url' => null,
                'image' => 'images/portfolio/certificate-3.png',
            ],
        ];
    }

    public static function awards(): array
    {
        return [
            [
                'title' => 'First-Place Essay Competition',
                'organization' => 'UKM Penelitian & Penalaran (UKM P&P)',
                'badge' => '1st Place Winner',
                'year' => '2024',
                'description' => 'Recognized with First Place for an analytical essay proposing accessible digital information systems to strengthen operational transparency and financial decision-making in small enterprises.',
                'image' => 'images/portfolio/award-essay.png',
            ],
            [
                'title' => 'Ignite Future Fest 2025',
                'organization' => 'Campus Innovation & Technology Forum',
                'badge' => 'Featured Achievement',
                'year' => '2025',
                'description' => 'Selected contributor and presenter sharing practical perspectives on youth digital readiness, structured business analysis, and data-informed problem solving.',
                'image' => 'images/portfolio/award-event.png',
            ],
            [
                'title' => 'National Business Systems Case Challenge',
                'organization' => 'Association of Information Systems (Placeholder)',
                'badge' => 'Finalist (Sample)',
                'year' => '2025',
                'description' => 'Designed an end-to-end ERP workflow optimization proposal and KPI monitoring blueprint for a mid-sized logistics case study.',
                'image' => null,
            ],
            [
                'title' => 'Dean’s Recognition for Applied Systems Project',
                'organization' => 'Faculty of Computer Science (Placeholder)',
                'badge' => 'Academic Honor (Sample)',
                'year' => '2025',
                'description' => 'Commended for clarity in system documentation, ERD normalization, and stakeholder requirement traceability during capstone review.',
                'image' => null,
            ],
        ];
    }

    public static function about(): array
    {
        return [
            'eyebrow' => 'A Little More About Me',
            'paragraphs' => [
                'I’m a Business Information Systems student drawn to the quiet craft of making complex things clear—connecting how an organization operates with the data and technology that support it.',
                'My work sits between people and systems: listening to stakeholders, mapping processes, modeling data, and turning ideas into practical, well-documented solutions.',
                'Whether I’m analyzing requirements, querying a dataset, or building a small web tool, I care about clarity, structure, and work that people can actually use.',
            ],
            'facts' => [
                ['label' => 'Based in', 'value' => 'Indonesia'],
                ['label' => 'Studying', 'value' => 'Information Systems'],
                ['label' => 'Exploring', 'value' => 'Data & Systems Analysis'],
            ],
            'education' => [
                'degree' => 'Bachelor of Information Systems',
                'school' => 'Faculty of Computer Science & Business Systems (University Placeholder)',
                'period' => '2022 – 2026 (Expected)',
                'coursework' => ['Business Process Management', 'Systems Analysis & Design', 'Database Systems', 'Data Analytics', 'Enterprise Systems'],
                'activities' => [
                    'Active member of student organizations focused on capital markets and technology.',
                    'Completed analytical and documentation projects in coursework and internships.',
                ],
            ],
            'interests' => [
                ['title' => 'Core Capabilities', 'text' => 'Business analysis, systems analysis, data analytics, and application development.'],
                ['title' => 'Favorite Tools', 'text' => 'Figma, Power BI, SQL, Python, and Laravel for turning ideas into working things.'],
                ['title' => 'Exploring Next', 'text' => 'Deeper data modeling, process automation, and clearer ways to tell stories with data.'],
            ],
        ];
    }

    public static function projects(): array
    {
        return [
            [
                'title' => 'Supply Chain Demand Forecasting',
                'slug' => 'supply-chain-forecasting',
                'category' => 'Data Analytics',
                'short_description' => 'Built an automated time-series forecasting pipeline and Power BI executive monitor across 14 regional warehouses, reducing stockouts by 24%.',
                'thumbnail' => 'images/portfolio/project-supply-chain.png',
                'tools' => 'SQL · Python · Power BI',
                'is_featured' => true,
                'detail' => [
                    'heading' => 'Supply Chain Demand Forecasting & Inventory Optimization',
                    'overview' => 'Transforming manual spreadsheet replenishment into an automated, data-driven forecasting workflow for a regional retail distributor.',
                    'role' => 'Lead Business & Data Analyst',
                    'timeline' => '14 Weeks (Q3 2026)',
                    'impact' => '-24% Stockouts',
                    'problem' => 'Planners relied on static 30-day moving averages across 14 warehouses, causing frequent stockouts on seasonal SKUs and excess holding costs on slow-moving inventory.',
                    'objectives' => 'Establish a single source of truth from ERP sales logs, achieve ≥88% 4-week forecast accuracy on top-200 SKUs, and surface daily reorder alerts in Power BI.',
                    'solution' => 'Mapped current-state replenishment in BPMN, cleaned 24 months of POS & warehouse transfers in SQL, and implemented a seasonal ARIMA + safety-stock model in Python.',
                    'results' => 'Reduced regional stockouts by 24% within two quarters, cut weekly planner spreadsheet reconciliation time by 6.5 hours, and improved inventory turnover by 11%.',
                ],
            ],
            [
                'title' => 'ERP Procurement Workflow Redesign',
                'slug' => 'erp-procurement-workflow',
                'category' => 'System Analysis',
                'short_description' => 'Designed BPMN 2.0 to-be workflows, normalized PostgreSQL schemas, and REST API contracts to cut vendor onboarding from 9 days to 3.',
                'thumbnail' => 'images/portfolio/project-erp.png',
                'tools' => 'BPMN · UML · PostgreSQL',
                'is_featured' => true,
                'detail' => null,
            ],
            [
                'title' => 'SME Cashflow & Invoicing Portal',
                'slug' => 'sme-cashflow-invoicing',
                'category' => 'Business Analysis',
                'short_description' => 'Conducted 18 stakeholder interviews, authored the BRD & user stories, and coordinated UAT across 420+ small business accounts.',
                'thumbnail' => 'images/portfolio/project-sme.png',
                'tools' => 'Jira · Figma · UAT',
                'is_featured' => true,
                'detail' => null,
            ],
            [
                'title' => 'Client Service & SLA Portal',
                'slug' => 'client-service-sla-portal',
                'category' => 'Application Development',
                'short_description' => 'Developed a full-stack ticket triage and SLA tracking web application with role-based access and automated escalation alerts.',
                'thumbnail' => 'images/portfolio/project-sla.png',
                'tools' => 'TypeScript · Node.js · REST',
                'is_featured' => false,
                'detail' => null,
            ],
        ];
    }

    public static function featuredProjects(): array
    {
        return array_values(array_filter(self::projects(), fn (array $project) => $project['is_featured']));
    }
}
