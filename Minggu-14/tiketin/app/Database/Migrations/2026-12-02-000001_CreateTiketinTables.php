<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Membuat 13 tabel utama sesuai PRD TIKETIN bagian 8.
 *
 * Urutan pembuatan penting: tabel "parent" (roles, users, event_categories)
 * harus ada dulu sebelum tabel yang punya foreign key ke sana.
 * Urutan drop di down() kebalikannya.
 */
class CreateTiketinTables extends Migration
{
    // Kolom id standar: INT UNSIGNED AUTO_INCREMENT
    private function id(): array
    {
        return ['id' => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true]];
    }

    private function fk(bool $null = false): array
    {
        return ['type' => 'INT', 'unsigned' => true, 'null' => $null];
    }

    private function timestamps(): array
    {
        return [
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ];
    }

    public function up()
    {
        // 1. roles
        $this->forge->addField($this->id() + [
            'role_name'   => ['type' => 'VARCHAR', 'constraint' => 30],
            'description' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('role_name');
        $this->forge->createTable('roles');

        // 2. users
        $this->forge->addField($this->id() + [
            'role_id'  => $this->fk(),
            'name'     => ['type' => 'VARCHAR', 'constraint' => 100],
            'email'    => ['type' => 'VARCHAR', 'constraint' => 150],
            'password' => ['type' => 'VARCHAR', 'constraint' => 255], // hash bcrypt/argon, BUKAN plaintext
            'phone'    => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'status'   => ['type' => 'ENUM', 'constraint' => ['active', 'inactive'], 'default' => 'active'],
        ] + $this->timestamps());
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('email');
        $this->forge->addForeignKey('role_id', 'roles', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('users');

        // 3. event_categories
        $this->forge->addField($this->id() + [
            'category_name' => ['type' => 'VARCHAR', 'constraint' => 100],
            'description'   => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('event_categories');

        // 4. events (pakai soft delete -> "arsipkan", supaya histori transaksi tetap utuh)
        $this->forge->addField($this->id() + [
            'organizer_id' => $this->fk(),
            'category_id'  => $this->fk(),
            'event_name'   => ['type' => 'VARCHAR', 'constraint' => 150],
            'slug'         => ['type' => 'VARCHAR', 'constraint' => 180],
            'description'  => ['type' => 'TEXT', 'null' => true],
            'poster'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'event_date'   => ['type' => 'DATE'],
            'start_time'   => ['type' => 'TIME'],
            'end_time'     => ['type' => 'TIME', 'null' => true],
            'venue'        => ['type' => 'VARCHAR', 'constraint' => 150],
            'address'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'status'       => ['type' => 'ENUM', 'constraint' => ['draft', 'published', 'archived'], 'default' => 'draft'],
        ] + $this->timestamps() + ['deleted_at' => ['type' => 'DATETIME', 'null' => true]]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('slug');
        $this->forge->addKey(['status', 'event_date']);
        $this->forge->addForeignKey('organizer_id', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('category_id', 'event_categories', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('events');

        // 5. ticket_categories
        // Available = quota - reserved_qty - sold_qty (PRD 8.4)
        $this->forge->addField($this->id() + [
            'event_id'      => $this->fk(),
            'ticket_name'   => ['type' => 'VARCHAR', 'constraint' => 100],
            'price'         => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'quota'         => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            'reserved_qty'  => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            'sold_qty'      => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            'max_per_order' => ['type' => 'INT', 'unsigned' => true, 'default' => 5],
            'sale_start'    => ['type' => 'DATETIME', 'null' => true],
            'sale_end'      => ['type' => 'DATETIME', 'null' => true],
            'status'        => ['type' => 'ENUM', 'constraint' => ['active', 'inactive'], 'default' => 'active'],
        ] + $this->timestamps());
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('event_id');
        $this->forge->addForeignKey('event_id', 'events', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('ticket_categories');

        // 6. bookings
        $this->forge->addField($this->id() + [
            'booking_code' => ['type' => 'VARCHAR', 'constraint' => 30],
            'user_id'      => $this->fk(),
            'event_id'     => $this->fk(),
            'booking_date' => ['type' => 'DATETIME'],
            'contact_name' => ['type' => 'VARCHAR', 'constraint' => 100],
            'contact_email'=> ['type' => 'VARCHAR', 'constraint' => 150],
            'contact_phone'=> ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'subtotal'     => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'admin_fee'    => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'discount'     => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'total_amount' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'status'       => ['type' => 'ENUM', 'constraint' => ['Pending', 'Paid', 'Expired', 'Cancelled', 'Refunded'], 'default' => 'Pending'],
            'expired_at'   => ['type' => 'DATETIME'],
        ] + $this->timestamps());
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('booking_code');
        $this->forge->addKey('user_id');
        $this->forge->addKey('event_id');
        $this->forge->addKey(['status', 'expired_at']); // dipakai job expire booking
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('event_id', 'events', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('bookings');

        // 7. booking_items (unit_price = SNAPSHOT harga saat transaksi, PRD 8.3)
        $this->forge->addField($this->id() + [
            'booking_id'         => $this->fk(),
            'ticket_category_id' => $this->fk(),
            'quantity'           => ['type' => 'INT', 'unsigned' => true],
            'unit_price'         => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            'subtotal'           => ['type' => 'DECIMAL', 'constraint' => '12,2'],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('booking_id', 'bookings', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('ticket_category_id', 'ticket_categories', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('booking_items');

        // 8. payments (1 booking bisa beberapa percobaan bayar)
        $this->forge->addField($this->id() + [
            'booking_id'        => $this->fk(),
            'payment_reference' => ['type' => 'VARCHAR', 'constraint' => 64],
            'payment_method'    => ['type' => 'VARCHAR', 'constraint' => 30],
            'amount'            => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            'payment_status'    => ['type' => 'ENUM', 'constraint' => ['Pending', 'Paid', 'Failed', 'Expired', 'Refunded'], 'default' => 'Pending'],
            'paid_at'           => ['type' => 'DATETIME', 'null' => true],
        ] + $this->timestamps());
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('payment_reference');
        $this->forge->addKey('booking_id');
        $this->forge->addForeignKey('booking_id', 'bookings', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('payments');

        // 9. e_tickets (qr_token = random 64 hex char, bukan nomor urut)
        $this->forge->addField($this->id() + [
            'booking_item_id' => $this->fk(),
            'ticket_code'     => ['type' => 'VARCHAR', 'constraint' => 30],
            'attendee_name'   => ['type' => 'VARCHAR', 'constraint' => 100],
            'attendee_email'  => ['type' => 'VARCHAR', 'constraint' => 150],
            'qr_token'        => ['type' => 'CHAR', 'constraint' => 64],
            'status'          => ['type' => 'ENUM', 'constraint' => ['Valid', 'Used', 'Cancelled'], 'default' => 'Valid'],
            'issued_at'       => ['type' => 'DATETIME'],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('ticket_code');
        $this->forge->addUniqueKey('qr_token');
        $this->forge->addForeignKey('booking_item_id', 'booking_items', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('e_tickets');

        // 10. check_ins
        $this->forge->addField($this->id() + [
            'e_ticket_id'  => $this->fk(),
            'officer_id'   => $this->fk(),
            'checkin_time' => ['type' => 'DATETIME'],
            'status'       => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'success'],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('e_ticket_id', 'e_tickets', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('officer_id', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('check_ins');

        // 11. payment_logs (audit + idempotency: gateway_event_id unik)
        $this->forge->addField($this->id() + [
            'payment_id'       => $this->fk(true),
            'gateway_event_id' => ['type' => 'VARCHAR', 'constraint' => 100],
            'payload'          => ['type' => 'TEXT'],
            'signature_valid'  => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'processed_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('gateway_event_id');
        $this->forge->addForeignKey('payment_id', 'payments', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('payment_logs');

        // 12. activity_logs
        $this->forge->addField($this->id() + [
            'user_id'     => $this->fk(true),
            'activity'    => ['type' => 'VARCHAR', 'constraint' => 50],
            'description' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'ip_address'  => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('activity_logs');

        // 13. event_officers
        $this->forge->addField($this->id() + [
            'event_id'    => $this->fk(),
            'officer_id'  => $this->fk(),
            'assigned_at' => ['type' => 'DATETIME'],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey(['event_id', 'officer_id']);
        $this->forge->addForeignKey('event_id', 'events', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('officer_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('event_officers');
    }

    public function down()
    {
        foreach ([
            'event_officers', 'activity_logs', 'payment_logs', 'check_ins', 'e_tickets',
            'payments', 'booking_items', 'bookings', 'ticket_categories', 'events',
            'event_categories', 'users', 'roles',
        ] as $table) {
            $this->forge->dropTable($table, true);
        }
    }
}
