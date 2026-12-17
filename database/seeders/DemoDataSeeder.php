<?php

namespace Database\Seeders;

use App\Models\Terminal;
use App\Models\Bus;
use App\Models\Seat;
use App\Models\Route;
use App\Models\Schedule;
use App\Models\User;
use App\Models\Booking;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $bandarLampung = Terminal::firstOrCreate(
            ['terminal_code' => 'TML-BDL'],
            [
                'terminal_name' => 'Terminal Rajabasa',
                'city' => 'Bandar Lampung',
                'address' => 'Rajabasa, Bandar Lampung',
                'phone' => '0721123456',
                'status' => 'active',
            ]
        );

        $jakarta = Terminal::firstOrCreate(
            ['terminal_code' => 'TML-JKT'],
            [
                'terminal_name' => 'Terminal Pulo Gebang',
                'city' => 'Jakarta',
                'address' => 'Cakung, Jakarta Timur',
                'phone' => '0211234567',
                'status' => 'active',
            ]
        );

        $bus = Bus::firstOrCreate(
            ['bus_code' => 'BUS-DEMO-001'],
            [
                'bus_name' => '268 Trans Executive',
                'plate_number' => 'BE 2688 TR',
                'bus_type' => 'executive',
                'capacity' => 30,
                'facilities' => ['AC', 'WiFi', 'Reclining Seat', 'USB Charger'],
                'status' => 'active',
            ]
        );

        foreach (['A1', 'A2', 'A3', 'A4', 'A5'] as $number) {
            Seat::firstOrCreate(
                ['bus_id' => $bus->id, 'seat_number' => $number],
                ['seat_type' => 'regular', 'status' => 'active']
            );
        }

        $route = Route::firstOrCreate(
            ['route_code' => 'RTE-DEMO-001'],
            [
                'origin_terminal_id' => $bandarLampung->id,
                'destination_terminal_id' => $jakarta->id,
                'distance_km' => 360,
                'estimated_duration' => 480,
                'base_price' => 200000,
                'status' => 'active',
            ]
        );

        $departure = now()->addDays(2)->setTime(8, 0);
        $arrival = $departure->copy()->addHours(8);

        $schedule = Schedule::firstOrCreate(
            ['schedule_code' => 'SCH-DEMO-001'],
            [
                'bus_id' => $bus->id,
                'route_id' => $route->id,
                'departure_time' => $departure,
                'arrival_time' => $arrival,
                'ticket_price' => 200000,
                'status' => 'scheduled',
                'notes' => 'Jadwal demonstrasi 268 Trans',
            ]
        );

        $user = User::firstOrCreate(
            ['email' => 'user@268trans.test'],
            [
                'name' => 'User Demo',
                'password' => Hash::make('password123'),
                'role' => 'user',
            ]
        );

        $booking = Booking::firstOrCreate(
            ['booking_code' => 'BOOK-DEMO-001'],
            [
                'user_id' => $user->id,
                'schedule_id' => $schedule->id,
                'booking_date' => now()->toDateString(),
                'total_amount' => 0,
                'status' => 'pending',
                'notes' => 'Booking untuk pengujian OOP',
            ]
        );

        $this->command->info('Data demo 268 Trans berhasil dibuat!');
        $this->command->info('Kode booking: ' . $booking->booking_code);
        $this->command->info('Email pengguna: user@268trans.test');
        $this->command->info('Password: password123');
        $this->command->info('Kode jadwal: ' . $schedule->schedule_code);
    }
}

