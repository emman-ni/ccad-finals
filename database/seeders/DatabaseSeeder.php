<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (! User::where('email', 'test@example.com')->exists()) {
            User::factory()->create([
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);
        }

        $department = Department::firstOrCreate(['name' => 'Information Technology']);

        foreach ([
            'Computer Science',
            'Computer Engineering',
            'Software Engineering',
            'Computer Networking',
            'Cybersecurity',
            'Hardware Support',
            'Information Systems',
            'Data Science',
            'Accounting and Finance',
            'Human Resources',
            'Registrar',
            'Library',
            'Administration',
        ] as $name) {
            Department::firstOrCreate(['name' => $name]);
        }

        foreach ([
            'Alex Morgan' => 'Jayson',
            'Jamie Chen' => 'Emman',
            'Taylor Brooks' => 'Aljon',
        ] as $oldName => $name) {
            Employee::where('name', $oldName)->update(['name' => $name]);

            Employee::firstOrCreate([
                'name' => $name,
                'department_id' => $department->id,
            ]);
        }

        foreach ([
            'Account Access' => 'Login, password reset, and account permission assistance.',
            'Hardware Issue' => 'Computer, monitor, keyboard, mouse, and component repairs.',
            'Software Support' => 'Help with application errors, crashes, or configuration.',
            'Network Connectivity' => 'Wi-Fi, wired network, VPN, and internet connection issues.',
            'Printer/Scanner Issue' => 'Printer setup, printing errors, and scanner support.',
            'Email Issue' => 'Email setup, delivery, mailbox access, and calendar problems.',
            'Operating System Issue' => 'Windows, macOS, or Linux operating system assistance.',
            'Computer Performance Issue' => 'Slow startup, freezing, and performance troubleshooting.',
            'Virus/Malware Issue' => 'Malware alerts, suspicious activity, and security cleanup.',
            'Data Backup/Recovery' => 'File backup, restore, and data recovery assistance.',
            'Software Installation/Update' => 'Approved software installation, licensing, and updates.',
            'Peripheral Device Issue' => 'Webcam, headset, dock, and other accessory support.',
        ] as $name => $description) {
            $category = Category::firstOrCreate(['name' => $name], ['description' => $description]);

            if ($category->description === null) {
                $category->update(['description' => $description]);
            }
        }

    }
}
