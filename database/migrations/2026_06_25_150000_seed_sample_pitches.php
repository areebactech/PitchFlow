<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    public function up(): void
    {
        // Create a demo entrepreneur if none exists
        $entrepreneur = DB::table('users')->where('role', 'entrepreneur')->first();

        if (!$entrepreneur) {
            $id = DB::table('users')->insertGetId([
                'name'       => 'Demo Entrepreneur',
                'email'      => 'founder@pitchflow.io',
                'password'   => Hash::make('password123'),
                'role'       => 'entrepreneur',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $entrepreneurId   = $id;
            $entrepreneurName = 'Demo Entrepreneur';
        } else {
            $entrepreneurId   = $entrepreneur->id;
            $entrepreneurName = $entrepreneur->name;
        }

        $pitches = [
            [
                'title'            => 'NeuralPay — AI-Powered Payments OS',
                'industry'         => 'Fintech / AI',
                'funding_required' => 4500000,
                'description'      => 'NeuralPay is a next-generation payment infrastructure that uses real-time ML models to predict and prevent payment failures, reduce fraud, and optimize interchange fees for enterprise merchants. Our proprietary neural routing layer has demonstrated a 37% reduction in failed transactions and saves clients an average of $1.2M annually. Currently live with 8 Fortune 500 pilot clients. Seeking Series A to expand API integrations and EU regulatory compliance.',
            ],
            [
                'title'            => 'BioSense — Continuous Metabolic Monitoring',
                'industry'         => 'Biotech / MedTech',
                'funding_required' => 8000000,
                'description'      => 'BioSense is developing a non-invasive wearable patch that provides continuous real-time tracking of glucose, lactate, cortisol, and uric acid. Unlike existing CGM devices that require needle insertion, our electrochemical sensor array operates through intact skin using microneedle-free transdermal spectroscopy. We have completed Phase II clinical trials with 94.2% accuracy vs lab baselines. FDA Breakthrough Device designation received Q3 2025. Target market: $47B chronic disease management industry.',
            ],
            [
                'title'            => 'AeroGrid — Urban Air Mobility Infrastructure',
                'industry'         => 'Clean Energy / Aviation',
                'funding_required' => 12000000,
                'description'      => 'AeroGrid is building the software and physical infrastructure layer for urban air mobility — vertiport management systems, traffic orchestration AI, and eVTOL charging networks. We partner with city governments and airports to deploy AeroGrid Hubs, a modular ground infrastructure system compatible with all major eVTOL manufacturers including Joby, Archer, and Lilium. LOIs signed with 4 major international airports. Revenue model is infrastructure-as-a-service with per-landing fees.',
            ],
            [
                'title'            => 'VaultAI — Enterprise Data Security Copilot',
                'industry'         => 'AI / Cybersecurity / SaaS',
                'funding_required' => 3200000,
                'description'      => 'VaultAI embeds directly into enterprise data stacks (Snowflake, Databricks, BigQuery) and provides an AI-powered compliance copilot that auto-classifies sensitive data, generates audit-ready reports, and enforces GDPR/HIPAA/SOC2 policies in real time. Unlike traditional DLP tools that require manual rule-writing, VaultAI learns from organizational data patterns. Current ARR: $890K with 140% NRR. Pipeline includes 3 Tier-1 banks closing this quarter.',
            ],
            [
                'title'            => 'SolarStack — Distributed Residential Energy',
                'industry'         => 'Clean Energy / Hardware',
                'funding_required' => 6500000,
                'description'      => 'SolarStack manufactures a modular, plug-and-play solar-plus-storage unit designed for emerging market housing where grid reliability is below 60%. Each SolarStack unit generates 3.2kW of power and stores 12kWh — enough to power a family home for 36 hours without grid. We have deployed 2,400 units across Nigeria, Pakistan, and Bangladesh, with breakeven achieved at unit #1,800. Target: deploy 50,000 units over 24 months. Gross margin at scale: 58%.',
            ],
            [
                'title'            => 'Synthos — Generative Chemistry Platform',
                'industry'         => 'Biotech / Deep Tech',
                'funding_required' => 15000000,
                'description'      => 'Synthos applies large generative models trained on 40M+ chemical reactions to accelerate drug discovery and materials science. Our platform can propose novel molecular structures, predict synthesis pathways, and estimate biological activity — reducing early-stage R&D timelines from 18 months to under 6 weeks. Current partnerships include 2 top-10 pharma companies under NDAs. We are expanding into specialty chemicals and agrochemicals, an additional $120B addressable market.',
            ],
            [
                'title'            => 'FleetMind — Autonomous Fleet Management',
                'industry'         => 'AI / Logistics / SaaS',
                'funding_required' => 5000000,
                'description'      => 'FleetMind is an AI-native TMS (Transportation Management System) purpose-built for last-mile delivery fleets of 50–5,000 vehicles. Our system dynamically reroutes vehicles in real time based on traffic, weather, customer availability, and fuel costs — achieving 19% average reduction in operational cost per delivery. We serve 38 enterprise logistics operators across Southeast Asia and MENA. MRR has grown 3.1x in 18 months. Seeking growth capital to accelerate LATAM expansion.',
            ],
            [
                'title'            => 'QuantumVault — Post-Quantum Cryptography-as-a-Service',
                'industry'         => 'Cybersecurity / Deep Tech',
                'funding_required' => 7500000,
                'description'      => 'QuantumVault offers enterprises a drop-in API to replace vulnerable RSA/ECC encryption with NIST-standardized post-quantum cryptographic algorithms. With CISA mandating quantum-safe migration by 2030, enterprises face a $100B+ compliance burden. Our managed PQC service handles key migration, algorithm agility, and hybrid encryption without requiring internal cryptography expertise. Signed contracts with 2 NATO member defense contractors. Targeting financial institutions and critical infrastructure operators.',
            ],
            [
                'title'            => 'EduPulse — Adaptive Learning for K-12',
                'industry'         => 'EdTech / AI',
                'funding_required' => 2800000,
                'description'      => 'EduPulse delivers an AI-driven adaptive curriculum platform for K-12 schools in underserved regions. The platform analyzes each student\'s learning pace, knowledge gaps, and engagement patterns to serve personalized micro-lessons across literacy, numeracy, and STEM. Deployed in 620 schools across 4 countries, serving 180,000 active students monthly. Students using EduPulse for 6 months show an average 31% improvement in standardized test scores. B2G and B2B SaaS model with average contract value of $42K/year.',
            ],
            [
                'title'            => 'CarbonLedger — Real-Time Carbon Accounting',
                'industry'         => 'Climate Tech / SaaS',
                'funding_required' => 3800000,
                'description'      => 'CarbonLedger provides CFOs and sustainability teams with a real-time carbon accounting platform that connects directly to ERP systems, supply chain APIs, and IoT sensors — eliminating the manual spreadsheet reporting process that plagues 89% of corporate ESG teams. Our automated Scope 1/2/3 tracking generates audit-ready GHG reports compliant with GRI, TCFD, and SEC climate disclosure rules. Current ARR: $1.1M. Average sales cycle: 47 days. Gross margin: 82%.',
            ],
        ];

        foreach ($pitches as $pitch) {
            DB::table('pitches')->insert([
                'user_id'          => $entrepreneurId,
                'user_name'        => $entrepreneurName,
                'title'            => $pitch['title'],
                'industry'         => $pitch['industry'],
                'funding_required' => $pitch['funding_required'],
                'description'      => $pitch['description'],
                'created_at'       => now()->subDays(rand(1, 60)),
                'updated_at'       => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('pitches')->whereIn('title', [
            'NeuralPay — AI-Powered Payments OS',
            'BioSense — Continuous Metabolic Monitoring',
            'AeroGrid — Urban Air Mobility Infrastructure',
            'VaultAI — Enterprise Data Security Copilot',
            'SolarStack — Distributed Residential Energy',
            'Synthos — Generative Chemistry Platform',
            'FleetMind — Autonomous Fleet Management',
            'QuantumVault — Post-Quantum Cryptography-as-a-Service',
            'EduPulse — Adaptive Learning for K-12',
            'CarbonLedger — Real-Time Carbon Accounting',
        ])->delete();
    }
};
