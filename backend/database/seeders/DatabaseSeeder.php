<?php

namespace Database\Seeders;

use App\Models\Tenant;
use App\Models\User;
use App\Models\HeroSection;
use App\Models\VisionMission;
use App\Models\OrganizationMember;
use App\Models\Program;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create demo tenant
        $tenant = Tenant::create([
            'name' => 'SMAIT Fithrah Insani',
            'subdomain' => 'demo',
            'theme_primary' => '#000000',
            'theme_accent' => '#FFD700',
            'is_active' => true,
        ]);

        // Create admin user
        User::create([
            'tenant_id' => $tenant->id,
            'name' => 'Admin OSIS',
            'email' => 'admin@demo.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Create sample hero
        HeroSection::create([
            'tenant_id' => $tenant->id,
            'title' => 'Selamat Datang di OSIS SMAIT Fithrah Insani',
            'subtitle' => 'Bhaskara 2025 - Membangun Generasi Unggul dan Berakhlak Mulia',
            'cta_text' => 'Pelajari Lebih Lanjut',
            'cta_link' => '#visi-misi',
            'background_type' => 'image',
            'is_active' => true,
        ]);

        // Create vision
        VisionMission::create([
            'tenant_id' => $tenant->id,
            'type' => 'vision',
            'content' => 'Menjadi organisasi siswa yang inspiratif, inovatif, dan berdaya untuk menciptakan lingkungan sekolah yang kondusif dan berwawasan global.',
            'sort_order' => 1,
        ]);

        // Create missions
        VisionMission::create([
            'tenant_id' => $tenant->id,
            'type' => 'mission',
            'content' => 'Mengembangkan kreativitas dan potensi siswa melalui program kerja yang inovatif dan bermanfaat',
            'sort_order' => 1,
        ]);

        VisionMission::create([
            'tenant_id' => $tenant->id,
            'type' => 'mission',
            'content' => 'Mempererat solidaritas dan kekompakan antar siswa melalui kegiatan-kegiatan positif',
            'sort_order' => 2,
        ]);

        VisionMission::create([
            'tenant_id' => $tenant->id,
            'type' => 'mission',
            'content' => 'Menjadi wadah aspirasi siswa dalam menyampaikan pendapat dan gagasan konstruktif',
            'sort_order' => 3,
        ]);

        // Create organization members
        OrganizationMember::create([
            'tenant_id' => $tenant->id,
            'name' => 'Ahmad Fauzi',
            'position' => 'Ketua OSIS',
            'quote' => 'Bhaskara Cahaya Perubahan',
            'is_leader' => true,
            'sort_order' => 1,
        ]);

        OrganizationMember::create([
            'tenant_id' => $tenant->id,
            'name' => 'Siti Nurhaliza',
            'position' => 'Wakil Ketua OSIS',
            'is_leader' => true,
            'sort_order' => 2,
        ]);

        OrganizationMember::create([
            'tenant_id' => $tenant->id,
            'name' => 'Budi Santoso',
            'position' => 'Sekretaris',
            'sort_order' => 3,
        ]);

        OrganizationMember::create([
            'tenant_id' => $tenant->id,
            'name' => 'Dewi Lestari',
            'position' => 'Bendahara',
            'sort_order' => 4,
        ]);

        // Create programs
        Program::create([
            'tenant_id' => $tenant->id,
            'title' => 'Festival Budaya',
            'description' => 'Menggelar festival budaya untuk melestarikan seni dan budaya lokal',
            'icon' => 'sparkles',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Program::create([
            'tenant_id' => $tenant->id,
            'title' => 'Gerakan Bersih Sekolah',
            'description' => 'Program kebersihan dan keindahan lingkungan sekolah',
            'icon' => 'heart',
            'is_active' => true,
            'sort_order' => 2,
        ]);

        Program::create([
            'tenant_id' => $tenant->id,
            'title' => 'Pelatihan Kepemimpinan',
            'description' => 'Workshop dan pelatihan untuk mengembangkan skill kepemimpinan siswa',
            'icon' => 'award',
            'is_active' => true,
            'sort_order' => 3,
        ]);
    }
}
