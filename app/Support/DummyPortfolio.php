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

    public static function featuredProjects(): array
    {
        return [
            [
                'title' => 'Supply Chain Forecasting',
                'category' => 'Data Analytics',
                'short_description' => 'Built a seasonal SKU forecasting model and Power BI executive monitor that reduced regional stockouts by 24%.',
                'thumbnail' => 'images/portfolio/project-supply-chain.png',
                'tools' => 'SQL · Python · Power BI',
            ],
            [
                'title' => 'ERP Procurement Workflow',
                'category' => 'System Analysis',
                'short_description' => 'Architected automated approval routing, ERD schema, and REST specifications cutting vendor onboarding from 9 days to 3.',
                'thumbnail' => 'images/portfolio/project-erp.png',
                'tools' => 'BPMN · UML · PostgreSQL',
            ],
            [
                'title' => 'SME Cashflow & Invoicing',
                'category' => 'Business Analysis',
                'short_description' => 'Led user interviews, BRD authoring, and UAT validation for a multi-currency invoicing portal serving 420+ small businesses.',
                'thumbnail' => 'images/portfolio/project-sme.png',
                'tools' => 'Figma · Jira · React',
            ],
        ];
    }
}