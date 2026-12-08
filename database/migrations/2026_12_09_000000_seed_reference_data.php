<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// Seeds departments, employees and categories on an empty database so the
// "Create support ticket" form has options. Skipped if data already exists.
return new class extends Migration
{
    public function up(): void
    {
        DB::transaction(function (): void {
            $now = now();

            if (DB::table('departments')->count() === 0) {
                foreach ([
                    'Information Technology', 'Computer Science', 'Computer Engineering',
                    'Software Engineering', 'Computer Networking', 'Cybersecurity',
                    'Hardware Support', 'Information Systems', 'Data Science',
                    'Accounting and Finance', 'Human Resources', 'Registrar',
                    'Library', 'Administration',
                ] as $name) {
                    DB::table('departments')->insert(['name' => $name, 'created_at' => $now, 'updated_at' => $now]);
                }
            }

            if (DB::table('employees')->count() === 0) {
                $departmentId = DB::table('departments')->where('name', 'Information Technology')->value('id');
                if ($departmentId) {
                    foreach (['Jayson', 'Emman', 'Aljon'] as $name) {
                        DB::table('employees')->insert([
                            'name' => $name, 'department_id' => $departmentId,
                            'created_at' => $now, 'updated_at' => $now,
                        ]);
                    }
                }
            }

            if (DB::table('categories')->count() === 0) {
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
                    DB::table('categories')->insert([
                        'name' => $name, 'description' => $description,
                        'created_at' => $now, 'updated_at' => $now,
                    ]);
                }
            }
        });
    }

    public function down(): void
    {
        // Reference data is not removed on rollback.
    }
};
