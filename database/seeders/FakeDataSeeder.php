<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Company;
use App\Models\Employee;
use App\Models\User;

class FakeDataSeeder extends Seeder
{
    public function run(): void
    {
        // ============================================
        // 1. ADMIN USER
        // ============================================
        $admin = User::firstOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Administrator',
                'password' => bcrypt('password'),
                'timezone' => 'Asia/Kolkata',
                'is_admin' => true,
            ]
        );

        $this->command->info('✅ Admin user created/verified');

        // ============================================
        // 2. COMPANIES DATA
        // ============================================
        $companiesData = [
            [
                'name' => 'Veuz Concepts',
                'description' => 'Leading software development company specializing in web and mobile applications.',
                'logo' => 'companies/logo1.png',
                'contact_number' => '9876543210',
                'annual_turnover' => 5000000,
            ],
            [
                'name' => 'TechSolutions India',
                'description' => 'Innovative technology solutions provider for businesses of all sizes.',
                'logo' => 'companies/logo2.png',
                'contact_number' => '8765432109',
                'annual_turnover' => 2500000,
            ],
            [
                'name' => 'Digital Dreamworks',
                'description' => 'Creative digital agency delivering exceptional user experiences.',
                'logo' => 'companies/logo3.png',
                'contact_number' => '7654321098',
                'annual_turnover' => 3000000,
            ],
            [
                'name' => 'Innovative Minds',
                'description' => 'Cutting-edge software development firm with global clientele.',
                'logo' => 'companies/logo4.png',
                'contact_number' => '6543210987',
                'annual_turnover' => 15000000,
            ],
            [
                'name' => 'CodeCraft Studios',
                'description' => 'Professional coding and design studio for modern businesses.',
                'logo' => 'companies/logo5.png',
                'contact_number' => '9876543211',
                'annual_turnover' => 4500000,
            ],
        ];

        $createdCompanies = [];

        foreach ($companiesData as $data) {
            $company = Company::create([
                'name' => $data['name'],
                'description' => $data['description'],
                'logo' => $data['logo'],
                'contact_number' => $data['contact_number'],
                'annual_turnover' => $data['annual_turnover'],
                'created_by' => $admin->id,
                'updated_by' => $admin->id,
            ]);
            $createdCompanies[] = $company;
        }

        $this->command->info('✅ 5 Companies created');

        // ============================================
        // 3. EMPLOYEES DATA
        // ============================================
        $employeesData = [
            // Veuz Concepts (3 employees)
            [
                'name' => 'Arjun Kumar',
                'email' => 'arjun.kumar@veuz.com',
                'company_name' => 'Veuz Concepts',
                'mobile' => '9876543210',
                'join_date' => '2024-01-15'
            ],
            [
                'name' => 'Priya Sharma',
                'email' => 'priya.sharma@veuz.com',
                'company_name' => 'Veuz Concepts',
                'mobile' => '8765432109',
                'join_date' => '2024-02-01'
            ],
            [
                'name' => 'Amit Khanna',
                'email' => 'amit.khanna@veuz.com',
                'company_name' => 'Veuz Concepts',
                'mobile' => '7654321100',
                'join_date' => '2024-11-15'
            ],

            // TechSolutions India (2 employees)
            [
                'name' => 'Rahul Verma',
                'email' => 'rahul.verma@techsolutions.com',
                'company_name' => 'TechSolutions India',
                'mobile' => '7654321098',
                'join_date' => '2024-03-10'
            ],
            [
                'name' => 'Sneha Reddy',
                'email' => 'sneha.reddy@techsolutions.com',
                'company_name' => 'TechSolutions India',
                'mobile' => '6543210987',
                'join_date' => '2024-04-20'
            ],

            // Digital Dreamworks (3 employees)
            [
                'name' => 'Vikram Singh',
                'email' => 'vikram.singh@digitaldreamworks.com',
                'company_name' => 'Digital Dreamworks',
                'mobile' => '9876543211',
                'join_date' => '2024-05-05'
            ],
            [
                'name' => 'Ananya Patel',
                'email' => 'ananya.patel@digitaldreamworks.com',
                'company_name' => 'Digital Dreamworks',
                'mobile' => '8765432110',
                'join_date' => '2024-06-15'
            ],
            [
                'name' => 'Sara Khan',
                'email' => 'sara.khan@digitaldreamworks.com',
                'company_name' => 'Digital Dreamworks',
                'mobile' => '6543210989',
                'join_date' => '2024-12-01'
            ],

            // Innovative Minds (2 employees)
            [
                'name' => 'Karan Joshi',
                'email' => 'karan.joshi@innovativeminds.com',
                'company_name' => 'Innovative Minds',
                'mobile' => '7654321099',
                'join_date' => '2024-07-01'
            ],
            [
                'name' => 'Meera Nair',
                'email' => 'meera.nair@innovativeminds.com',
                'company_name' => 'Innovative Minds',
                'mobile' => '6543210988',
                'join_date' => '2024-08-12'
            ],

            // CodeCraft Studios (2 employees)
            [
                'name' => 'Ravi Desai',
                'email' => 'ravi.desai@codecraft.com',
                'company_name' => 'CodeCraft Studios',
                'mobile' => '9876543212',
                'join_date' => '2024-09-20'
            ],
            [
                'name' => 'Neha Gupta',
                'email' => 'neha.gupta@codecraft.com',
                'company_name' => 'CodeCraft Studios',
                'mobile' => '8765432111',
                'join_date' => '2024-10-01'
            ],
        ];

        foreach ($employeesData as $data) {
            // Find the company by name
            $company = Company::where('name', $data['company_name'])->first();

            if ($company) {
                Employee::create([
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'company_id' => $company->id,
                    'mobile_number' => $data['mobile'],
                    'image' => 'employees/default.png',
                    'join_date' => $data['join_date'],
                    'created_by' => $admin->id,
                    'updated_by' => $admin->id,
                ]);
            } else {
                $this->command->warn("⚠️ Company '{$data['company_name']}' not found for employee '{$data['name']}'");
            }
        }

        $this->command->info('✅ 12 Employees created');

        // ============================================
        // 4. SUMMARY
        // ============================================
        $this->command->newLine();
        $this->command->info('========================================');
        $this->command->info('📊 SEEDING COMPLETE');
        $this->command->info('========================================');
        $this->command->info('👤 Admin User: admin@admin.com / password');
        $this->command->info('🏢 Companies: ' . Company::count());
        $this->command->info('👨‍💼 Employees: ' . Employee::count());
        $this->command->info('========================================');
    }
}