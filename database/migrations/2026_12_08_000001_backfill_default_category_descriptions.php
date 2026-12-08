<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private array $descriptions = [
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
    ];

    public function up(): void
    {
        foreach ($this->descriptions as $name => $description) {
            DB::table('categories')
                ->where('name', $name)
                ->whereNull('description')
                ->update(['description' => $description]);
        }
    }

    public function down(): void
    {
        foreach ($this->descriptions as $name => $description) {
            DB::table('categories')
                ->where('name', $name)
                ->where('description', $description)
                ->update(['description' => null]);
        }
    }
};
