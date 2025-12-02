<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Room;
use App\Models\Tenant;
use App\Models\Payment;
use App\Models\MaintenanceRequest;
use App\Models\Announcement;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class EnhancedDatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with enhanced data.
     */
    public function run(): void
    {
        // Create Landlord User
        $landlord = User::create([
            'name' => 'Admin Landlord',
            'email' => 'landlord@boardinghub.com',
            'password' => Hash::make('password123'),
            'role' => 'landlord',
            'phone' => '(555) 000-0000',
            'address' => '123 Main Street, City, State',
        ]);

        // Create Rooms
        $rooms = [
            ['room_number' => '101', 'type' => 'Solo', 'floor' => 1, 'capacity' => 1, 'rent' => 450, 'status' => 'Occupied', 'occupied' => 1],
            ['room_number' => '102', 'type' => 'Solo', 'floor' => 1, 'capacity' => 1, 'rent' => 450, 'status' => 'Available', 'occupied' => 0],
            ['room_number' => '103', 'type' => 'Duo', 'floor' => 1, 'capacity' => 2, 'rent' => 750, 'status' => 'Occupied', 'occupied' => 2],
            ['room_number' => '104', 'type' => 'Duo', 'floor' => 1, 'capacity' => 2, 'rent' => 750, 'status' => 'Occupied', 'occupied' => 1],
            ['room_number' => '201', 'type' => 'Squad', 'floor' => 2, 'capacity' => 4, 'rent' => 1200, 'status' => 'Occupied', 'occupied' => 4],
            ['room_number' => '202', 'type' => 'Solo', 'floor' => 2, 'capacity' => 1, 'rent' => 450, 'status' => 'Maintenance', 'occupied' => 0],
            ['room_number' => '203', 'type' => 'Duo', 'floor' => 2, 'capacity' => 2, 'rent' => 750, 'status' => 'Available', 'occupied' => 0],
            ['room_number' => '204', 'type' => 'Squad', 'floor' => 2, 'capacity' => 4, 'rent' => 1200, 'status' => 'Occupied', 'occupied' => 3],
        ];

        foreach ($rooms as $roomData) {
            Room::create($roomData);
        }

        // Create Tenant Users and Tenant Records
        $tenantUsers = [
            ['name' => 'John Doe', 'email' => 'john.doe@email.com', 'phone' => '(555) 123-4567', 'room_id' => 1, 'rent' => 450],
            ['name' => 'Jane Smith', 'email' => 'jane.smith@email.com', 'phone' => '(555) 234-5678', 'room_id' => 3, 'rent' => 750],
            ['name' => 'Mike Johnson', 'email' => 'mike.j@email.com', 'phone' => '(555) 345-6789', 'room_id' => 3, 'rent' => 750],
            ['name' => 'Sarah Wilson', 'email' => 'sarah.w@email.com', 'phone' => '(555) 456-7890', 'room_id' => 4, 'rent' => 750],
            ['name' => 'David Brown', 'email' => 'david.b@email.com', 'phone' => '(555) 567-8901', 'room_id' => 5, 'rent' => 1200],
            ['name' => 'Emily Davis', 'email' => 'emily.d@email.com', 'phone' => '(555) 678-9012', 'room_id' => 5, 'rent' => 1200],
            ['name' => 'Chris Taylor', 'email' => 'chris.t@email.com', 'phone' => '(555) 789-0123', 'room_id' => 5, 'rent' => 1200],
            ['name' => 'Amanda Lee', 'email' => 'amanda.l@email.com', 'phone' => '(555) 890-1234', 'room_id' => 5, 'rent' => 1200],
        ];

        foreach ($tenantUsers as $tenantData) {
            $user = User::create([
                'name' => $tenantData['name'],
                'email' => $tenantData['email'],
                'password' => Hash::make('password123'),
                'role' => 'tenant',
                'phone' => $tenantData['phone'],
            ]);

            Tenant::create([
                'user_id' => $user->id,
                'room_id' => $tenantData['room_id'],
                'move_in_date' => now()->subMonths(rand(1, 6)),
                'monthly_rent' => $tenantData['rent'],
                'payment_status' => 'Paid',
            ]);
        }

        // Create sample tenant for login
        $sampleTenant = User::create([
            'name' => 'Sample Tenant',
            'email' => 'tenant@boardinghub.com',
            'password' => Hash::make('password123'),
            'role' => 'tenant',
            'phone' => '(555) 111-1111',
        ]);

        $sampleTenantRecord = Tenant::create([
            'user_id' => $sampleTenant->id,
            'room_id' => 1,
            'move_in_date' => now()->subMonths(3),
            'monthly_rent' => 450,
            'payment_status' => 'Paid',
        ]);

        // Create Payments for sample tenant
        $months = ['November 2025', 'October 2025', 'September 2025', 'August 2025', 'July 2025'];
        foreach ($months as $index => $month) {
            Payment::create([
                'tenant_id' => $sampleTenantRecord->id,
                'month_year' => $month,
                'amount' => 450,
                'due_date' => now()->subMonths($index)->startOfMonth(),
                'paid_date' => now()->subMonths($index)->startOfMonth(),
                'status' => 'Paid',
                'payment_method' => 'Credit Card',
                'transaction_id' => 'TXN' . rand(100000, 999999),
            ]);
        }

        // Add pending payment for December
        Payment::create([
            'tenant_id' => $sampleTenantRecord->id,
            'month_year' => 'December 2025',
            'amount' => 450,
            'due_date' => now()->startOfMonth(),
            'status' => 'Pending',
        ]);

        // Create Maintenance Requests
        MaintenanceRequest::create([
            'tenant_id' => $sampleTenantRecord->id,
            'room_id' => 1,
            'issue' => 'Leaking Faucet',
            'description' => 'Kitchen faucet has been leaking for 2 days',
            'priority' => 'High',
            'status' => 'In Progress',
            'date_submitted' => now()->subDays(3),
        ]);

        MaintenanceRequest::create([
            'tenant_id' => $sampleTenantRecord->id,
            'room_id' => 1,
            'issue' => 'Light Bulb Replacement',
            'description' => 'Bedroom light bulb needs replacement',
            'priority' => 'Low',
            'status' => 'Pending',
            'date_submitted' => now()->subDays(5),
        ]);

        // Create Announcements
        $announcements = [
            [
                'title' => 'Water Maintenance Schedule',
                'message' => 'Water will be temporarily shut off on December 20 from 9 AM to 3 PM for pipe maintenance.',
                'priority' => 'Important',
                'sent_to' => 'All',
                'date' => now()->subDays(4),
            ],
            [
                'title' => 'Holiday Office Hours',
                'message' => 'The management office will be closed on December 25-26 for the holidays. Emergency contact: (555) 999-9999',
                'priority' => 'Normal',
                'sent_to' => 'All',
                'date' => now()->subDays(9),
            ],
        ];

        foreach ($announcements as $announcement) {
            Announcement::create($announcement);
        }

        // Create Room Amenities
        DB::table('room_amenities')->insert([
            ['room_id' => 1, 'amenity_name' => 'Air Conditioning', 'is_available' => true, 'created_at' => now(), 'updated_at' => now()],
            ['room_id' => 1, 'amenity_name' => 'WiFi', 'is_available' => true, 'created_at' => now(), 'updated_at' => now()],
            ['room_id' => 1, 'amenity_name' => 'Bed', 'is_available' => true, 'created_at' => now(), 'updated_at' => now()],
            ['room_id' => 3, 'amenity_name' => 'Air Conditioning', 'is_available' => true, 'created_at' => now(), 'updated_at' => now()],
            ['room_id' => 3, 'amenity_name' => 'WiFi', 'is_available' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Create Payment Methods
        DB::table('payment_methods')->insert([
            ['name' => 'Cash', 'description' => 'Pay in cash at the office', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Bank Transfer', 'description' => 'Transfer to our bank account', 'account_number' => '1234567890', 'account_name' => 'BoardingHub Inc.', 'bank_name' => 'City Bank', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Credit Card', 'description' => 'Pay online with credit card', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'GCash', 'description' => 'Pay via GCash mobile wallet', 'account_number' => '09123456789', 'account_name' => 'BoardingHub', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Create Expenses
        DB::table('expenses')->insert([
            ['category' => 'Utilities', 'description' => 'Monthly electricity bill', 'amount' => 2500.00, 'expense_date' => now()->subDays(15), 'vendor' => 'Power Company', 'created_at' => now(), 'updated_at' => now()],
            ['category' => 'Maintenance', 'description' => 'Plumbing repair - Room 101', 'amount' => 150.00, 'expense_date' => now()->subDays(10), 'vendor' => 'Joe Plumber', 'room_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['category' => 'Supplies', 'description' => 'Cleaning supplies', 'amount' => 75.00, 'expense_date' => now()->subDays(5), 'vendor' => 'Supplies R Us', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Create Utilities
        DB::table('utilities')->insert([
            ['room_id' => 1, 'utility_type' => 'Electricity', 'month_year' => 'November 2025', 'amount' => 85.50, 'previous_reading' => 1000, 'current_reading' => 1085, 'consumption' => 85, 'billing_date' => now()->subDays(20), 'due_date' => now()->addDays(10), 'status' => 'Pending', 'created_at' => now(), 'updated_at' => now()],
            ['room_id' => 1, 'utility_type' => 'Water', 'month_year' => 'November 2025', 'amount' => 35.00, 'previous_reading' => 500, 'current_reading' => 535, 'consumption' => 35, 'billing_date' => now()->subDays(20), 'due_date' => now()->addDays(10), 'status' => 'Pending', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Create Settings
        DB::table('settings')->insert([
            ['key' => 'boarding_house_name', 'value' => 'BoardingHub Premium Residences', 'type' => 'string', 'description' => 'Name of the boarding house', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'contact_email', 'value' => 'info@boardinghub.com', 'type' => 'string', 'description' => 'Contact email address', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'contact_phone', 'value' => '(555) 000-0000', 'type' => 'string', 'description' => 'Contact phone number', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'address', 'value' => '123 Main Street, City, State, ZIP', 'type' => 'string', 'description' => 'Physical address', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'late_payment_fee', 'value' => '50', 'type' => 'integer', 'description' => 'Late payment fee in dollars', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'payment_due_day', 'value' => '1', 'type' => 'integer', 'description' => 'Day of month when payment is due', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Create Notifications
        DB::table('notifications')->insert([
            ['user_id' => $sampleTenant->id, 'type' => 'payment_due', 'title' => 'Payment Reminder', 'message' => 'Your December rent of $450 is due soon.', 'is_read' => false, 'created_at' => now()->subDays(2), 'updated_at' => now()->subDays(2)],
            ['user_id' => $sampleTenant->id, 'type' => 'maintenance_update', 'title' => 'Maintenance Update', 'message' => 'Your maintenance request for "Leaking Faucet" is now in progress.', 'is_read' => true, 'read_at' => now()->subDays(1), 'created_at' => now()->subDays(3), 'updated_at' => now()->subDays(1)],
        ]);

        echo "Enhanced database seeding completed successfully!\n";
    }
}
