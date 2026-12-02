<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Data awal untuk demo. Jalankan: php spark db:seed TiketinSeeder
 * Semua akun demo password-nya: password123  (GANTI kalau dipakai di luar lokal!)
 */
class TiketinSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $this->db->table('roles')->insertBatch([
            ['id' => 1, 'role_name' => 'admin', 'description' => 'Super Admin'],
            ['id' => 2, 'role_name' => 'organizer', 'description' => 'Event Organizer'],
            ['id' => 3, 'role_name' => 'officer', 'description' => 'Ticket Officer'],
            ['id' => 4, 'role_name' => 'customer', 'description' => 'Customer'],
        ]);

        $hash = password_hash('password123', PASSWORD_DEFAULT);
        $this->db->table('users')->insertBatch([
            ['id' => 1, 'role_id' => 1, 'name' => 'Super Admin', 'email' => 'admin@tiketin.test', 'password' => $hash, 'status' => 'active', 'created_at' => $now],
            ['id' => 2, 'role_id' => 2, 'name' => 'HMTC Organizer', 'email' => 'organizer@tiketin.test', 'password' => $hash, 'status' => 'active', 'created_at' => $now],
            ['id' => 3, 'role_id' => 3, 'name' => 'Petugas Gate', 'email' => 'officer@tiketin.test', 'password' => $hash, 'status' => 'active', 'created_at' => $now],
            ['id' => 4, 'role_id' => 4, 'name' => 'Customer Demo', 'email' => 'customer@tiketin.test', 'password' => $hash, 'status' => 'active', 'created_at' => $now],
        ]);

        // PRD 1.3 jenis tiket
        $this->db->table('event_categories')->insertBatch([
            ['id' => 1, 'category_name' => 'Seminar & Workshop'],
            ['id' => 2, 'category_name' => 'Konser & Pertunjukan'],
            ['id' => 3, 'category_name' => 'Kegiatan Pendidikan'],
            ['id' => 4, 'category_name' => 'Festival & Pameran'],
            ['id' => 5, 'category_name' => 'Kegiatan Komunitas'],
        ]);

        $eventDate = date('Y-m-d', strtotime('+14 days'));
        $this->db->table('events')->insertBatch([
            [
                'id' => 1, 'organizer_id' => 2, 'category_id' => 1,
                'event_name' => 'Workshop Data Engineering 101', 'slug' => 'workshop-data-engineering-101',
                'description' => 'Belajar membangun data pipeline dengan Python dan SQL.',
                'event_date' => $eventDate, 'start_time' => '09:00:00', 'end_time' => '15:00:00',
                'venue' => 'Gedung Informatika ITS', 'address' => 'Keputih, Sukolilo, Surabaya',
                'status' => 'published', 'created_at' => $now,
            ],
            [
                'id' => 2, 'organizer_id' => 2, 'category_id' => 2,
                'event_name' => 'Konser Akustik Kampus', 'slug' => 'konser-akustik-kampus',
                'description' => 'Konser akustik malam minggu.',
                'event_date' => $eventDate, 'start_time' => '19:00:00', 'end_time' => '22:00:00',
                'venue' => 'Lapangan Parkir Timur', 'address' => 'ITS Sukolilo, Surabaya',
                'status' => 'published', 'created_at' => $now,
            ],
            [
                'id' => 3, 'organizer_id' => 2, 'category_id' => 3,
                'event_name' => 'Bootcamp Cyber Security untuk Pemula', 'slug' => 'bootcamp-cyber-security-pemula',
                'description' => 'Belajar dasar keamanan web, OWASP Top 10, dan latihan CTF.',
                'event_date' => date('Y-m-d', strtotime('+21 days')), 'start_time' => '08:00:00', 'end_time' => '16:00:00',
                'venue' => 'Lab Keamanan Informasi ITS', 'address' => 'Keputih, Sukolilo, Surabaya',
                'status' => 'published', 'created_at' => date('Y-m-d H:i:s', strtotime('-1 hour')),
            ],
            [
                'id' => 4, 'organizer_id' => 2, 'category_id' => 4,
                'event_name' => 'Festival Kuliner Nusantara', 'slug' => 'festival-kuliner-nusantara',
                'description' => 'Pameran kuliner dari berbagai daerah di Indonesia.',
                'event_date' => date('Y-m-d', strtotime('+30 days')), 'start_time' => '10:00:00', 'end_time' => '21:00:00',
                'venue' => 'Grand City Convention Hall', 'address' => 'Jl. Walikota Mustajab, Surabaya',
                'status' => 'published', 'created_at' => date('Y-m-d H:i:s', strtotime('-2 hours')),
            ],
            [
                'id' => 5, 'organizer_id' => 2, 'category_id' => 5,
                'event_name' => 'Meetup Komunitas Python Surabaya', 'slug' => 'meetup-komunitas-python-surabaya',
                'description' => 'Sharing session data analysis dengan pandas dan networking.',
                'event_date' => date('Y-m-d', strtotime('+10 days')), 'start_time' => '18:30:00', 'end_time' => '21:00:00',
                'venue' => 'Coworking Space Surabaya', 'address' => 'Jl. Raya Darmo, Surabaya',
                'status' => 'published', 'created_at' => date('Y-m-d H:i:s', strtotime('-3 hours')),
            ],
        ]);

        $saleStart = date('Y-m-d H:i:s', strtotime('-1 day'));
        $saleEnd   = date('Y-m-d H:i:s', strtotime('+13 days'));
        $this->db->table('ticket_categories')->insertBatch([
            ['event_id' => 1, 'ticket_name' => 'Early Bird', 'price' => 50000, 'quota' => 20, 'max_per_order' => 2, 'sale_start' => $saleStart, 'sale_end' => $saleEnd, 'status' => 'active', 'created_at' => $now],
            ['event_id' => 1, 'ticket_name' => 'Regular', 'price' => 75000, 'quota' => 50, 'max_per_order' => 5, 'sale_start' => $saleStart, 'sale_end' => $saleEnd, 'status' => 'active', 'created_at' => $now],
            ['event_id' => 2, 'ticket_name' => 'Regular', 'price' => 100000, 'quota' => 100, 'max_per_order' => 5, 'sale_start' => $saleStart, 'sale_end' => $saleEnd, 'status' => 'active', 'created_at' => $now],
            ['event_id' => 2, 'ticket_name' => 'VIP', 'price' => 250000, 'quota' => 10, 'max_per_order' => 2, 'sale_start' => $saleStart, 'sale_end' => $saleEnd, 'status' => 'active', 'created_at' => $now],
            ['event_id' => 3, 'ticket_name' => 'Mahasiswa', 'price' => 35000, 'quota' => 40, 'max_per_order' => 1, 'sale_start' => $saleStart, 'sale_end' => $saleEnd, 'status' => 'active', 'created_at' => $now],
            ['event_id' => 3, 'ticket_name' => 'Umum', 'price' => 60000, 'quota' => 30, 'max_per_order' => 3, 'sale_start' => $saleStart, 'sale_end' => $saleEnd, 'status' => 'active', 'created_at' => $now],
            ['event_id' => 4, 'ticket_name' => 'Regular', 'price' => 25000, 'quota' => 500, 'max_per_order' => 10, 'sale_start' => $saleStart, 'sale_end' => date('Y-m-d H:i:s', strtotime('+29 days')), 'status' => 'active', 'created_at' => $now],
            ['event_id' => 5, 'ticket_name' => 'Gratis (RSVP)', 'price' => 0, 'quota' => 50, 'max_per_order' => 1, 'sale_start' => $saleStart, 'sale_end' => date('Y-m-d H:i:s', strtotime('+9 days')), 'status' => 'active', 'created_at' => $now],
        ]);

        // Petugas gate ditugaskan ke kedua event
        $this->db->table('event_officers')->insertBatch([
            ['event_id' => 1, 'officer_id' => 3, 'assigned_at' => $now],
            ['event_id' => 2, 'officer_id' => 3, 'assigned_at' => $now],
            ['event_id' => 3, 'officer_id' => 3, 'assigned_at' => $now],
            ['event_id' => 4, 'officer_id' => 3, 'assigned_at' => $now],
            ['event_id' => 5, 'officer_id' => 3, 'assigned_at' => $now],
        ]);
    }
}
