<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Report;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class ReportSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->first();
        $students = User::where('role', User::ROLE_STUDENT)->get();
        $categories = Category::all()->keyBy('name');

        if ($students->isEmpty() || $categories->isEmpty()) {
            return;
        }

        $now = Carbon::now();

        $items = [
            // Approved FOUND items
            [
                'category' => 'Electronics & Gadgets',
                'type' => Report::TYPE_FOUND,
                'item_name' => 'Casio Scientific Calculator FX-991EX',
                'description' => 'Found on a desk in the back row of Physics Lab 2 after 4th period.',
                'brand' => 'Casio',
                'color' => 'Black',
                'location' => 'Physics Lab 2',
                'days_ago' => 2,
                'status' => Report::STATUS_APPROVED,
                'additional_details' => 'Has a small geometric sticker on the protective slide cover.',
            ],
            [
                'category' => 'Water Bottles & Lunchboxes',
                'type' => Report::TYPE_FOUND,
                'item_name' => 'Hydro Flask Insulated Tumbler 32oz',
                'description' => 'Left on the wooden bench outside the main gymnasium entrance.',
                'brand' => 'Hydro Flask',
                'color' => 'Navy Blue',
                'location' => 'Gymnasium Entrance',
                'days_ago' => 3,
                'status' => Report::STATUS_APPROVED,
                'additional_details' => 'Stainless steel lid with slight dent near the bottom rim.',
            ],
            [
                'category' => 'Wallets & ID Cards',
                'type' => Report::TYPE_FOUND,
                'item_name' => 'Leather Card Holder Wallet',
                'description' => 'Found near the school cafeteria cashier counter during lunch break.',
                'brand' => 'Fossil',
                'color' => 'Dark Brown',
                'location' => 'School Cafeteria',
                'days_ago' => 4,
                'status' => Report::STATUS_APPROVED,
                'additional_details' => 'Contains transit card and library pass; handed to Student Affairs.',
            ],
            [
                'category' => 'Glasses & Watches',
                'type' => Report::TYPE_FOUND,
                'item_name' => 'Round Wireframe Prescription Glasses',
                'description' => 'Placed inside a grey microfiber case on the 2nd floor library reading table.',
                'brand' => 'Owndays',
                'color' => 'Silver',
                'location' => 'Main Library - 2nd Floor',
                'days_ago' => 6,
                'status' => Report::STATUS_APPROVED,
                'additional_details' => 'Blue light filter lenses with thin silver metal temple arms.',
            ],
            [
                'category' => 'Keys & Lanyards',
                'type' => Report::TYPE_FOUND,
                'item_name' => 'Locker Key Set with Blue School Lanyard',
                'description' => 'Found beside the bike racks near Gate B after dismissal.',
                'brand' => null,
                'color' => 'Royal Blue',
                'location' => 'Gate B Bike Rack',
                'days_ago' => 8,
                'status' => Report::STATUS_APPROVED,
                'additional_details' => 'Two brass keys attached to an acrylic robot keychain.',
            ],
            [
                'category' => 'Electronics & Gadgets',
                'type' => Report::TYPE_FOUND,
                'item_name' => 'SanDisk 64GB USB-C Flash Drive',
                'description' => 'Found plugged into Computer Lab A workstation #14.',
                'brand' => 'SanDisk',
                'color' => 'Black & Red',
                'location' => 'Computer Lab A',
                'days_ago' => 11,
                'status' => Report::STATUS_APPROVED,
                'additional_details' => 'Retractable slider connector.',
            ],
            [
                'category' => 'Clothing & Uniforms',
                'type' => Report::TYPE_FOUND,
                'item_name' => 'Navy Zip-Up School Hoodie (Size M)',
                'description' => 'Left on the bleachers at the outdoor basketball court.',
                'brand' => 'Uniqlo',
                'color' => 'Navy Blue',
                'location' => 'Outdoor Basketball Court',
                'days_ago' => 14,
                'status' => Report::STATUS_APPROVED,
                'additional_details' => 'Initials written faintly on the inside collar tag.',
            ],
            [
                'category' => 'Books & Stationery',
                'type' => Report::TYPE_FOUND,
                'item_name' => 'Canvas Zippered Pencil Pouch',
                'description' => 'Found inside Room 11-A under a front-row chair.',
                'brand' => 'Muji',
                'color' => 'Beige',
                'location' => 'Classroom 11-A',
                'days_ago' => 18,
                'status' => Report::STATUS_APPROVED,
                'additional_details' => 'Contains pastel highlighters, mechanical pencil, and ruler.',
            ],

            // Approved LOST items
            [
                'category' => 'Electronics & Gadgets',
                'type' => Report::TYPE_LOST,
                'item_name' => 'Wireless Earbuds Charging Case',
                'description' => 'Lost somewhere between the Auditorium and Building C stairs.',
                'brand' => 'Sony',
                'color' => 'White',
                'location' => 'Auditorium Hallway',
                'days_ago' => 1,
                'status' => Report::STATUS_APPROVED,
                'additional_details' => 'Inside a translucent silicone protective sleeve with carabiner.',
            ],
            [
                'category' => 'Bags & Backpacks',
                'type' => Report::TYPE_LOST,
                'item_name' => 'Drawstring PE Sports Bag',
                'description' => 'Misplaced after physical education class near the locker rooms.',
                'brand' => 'Nike',
                'color' => 'Black',
                'location' => 'Boys Locker Room',
                'days_ago' => 5,
                'status' => Report::STATUS_APPROVED,
                'additional_details' => 'Contains spare white PE t-shirt and jump rope.',
            ],
            [
                'category' => 'Books & Stationery',
                'type' => Report::TYPE_LOST,
                'item_name' => 'Campbell Biology Textbook (12th Ed)',
                'description' => 'Left either in Biology Lab or the Study Commons area.',
                'brand' => 'Pearson',
                'color' => 'Green & White',
                'location' => 'Biology Lab 1',
                'days_ago' => 7,
                'status' => Report::STATUS_APPROVED,
                'additional_details' => 'Yellow sticky note tabs marking chapters 5 through 9.',
            ],
            [
                'category' => 'Glasses & Watches',
                'type' => Report::TYPE_LOST,
                'item_name' => 'Digital Sports Wristwatch',
                'description' => 'Removed strap before swimming practice and forgot to pack it.',
                'brand' => 'Casio G-Shock',
                'color' => 'Matte Black',
                'location' => 'School Poolside',
                'days_ago' => 9,
                'status' => Report::STATUS_APPROVED,
                'additional_details' => 'Slightly scuffed bezel near the Mode button.',
            ],
            [
                'category' => 'Umbrellas & Others',
                'type' => Report::TYPE_LOST,
                'item_name' => 'Compact Automatic Folding Umbrella',
                'description' => 'Left in the umbrella stand outside the Main Office during morning rain.',
                'brand' => 'Xiaomi',
                'color' => 'Slate Gray',
                'location' => 'Main Office Lobby',
                'days_ago' => 12,
                'status' => Report::STATUS_APPROVED,
                'additional_details' => 'Matte black handle with wrist strap.',
            ],
            [
                'category' => 'Sports Equipment',
                'type' => Report::TYPE_LOST,
                'item_name' => 'Yonex Badminton Racket in Cover',
                'description' => 'Left beside the indoor sports hall stage after club training.',
                'brand' => 'Yonex',
                'color' => 'Red & Black',
                'location' => 'Indoor Sports Hall',
                'days_ago' => 15,
                'status' => Report::STATUS_APPROVED,
                'additional_details' => 'Neon yellow grip tape wrapped over the handle.',
            ],

            // Pending Reports (awaiting admin moderation)
            [
                'category' => 'Electronics & Gadgets',
                'type' => Report::TYPE_FOUND,
                'item_name' => 'Anker PowerCore 10000mAh Power Bank',
                'description' => 'Found plugged into the charging station in the Student Lounge.',
                'brand' => 'Anker',
                'color' => 'Black',
                'location' => 'Student Lounge',
                'days_ago' => 0,
                'status' => Report::STATUS_PENDING,
                'additional_details' => 'Short braided USB-C cable attached.',
            ],
            [
                'category' => 'Wallets & ID Cards',
                'type' => Report::TYPE_LOST,
                'item_name' => 'Student Smart Card & Bus Pass',
                'description' => 'Dropped near the front gate drop-off lane this morning.',
                'brand' => null,
                'color' => 'Blue',
                'location' => 'Main Gate Drop-off',
                'days_ago' => 1,
                'status' => Report::STATUS_PENDING,
                'additional_details' => 'Inside a clear vertical plastic badge holder.',
            ],
            [
                'category' => 'Water Bottles & Lunchboxes',
                'type' => Report::TYPE_LOST,
                'item_name' => 'LocknLock Bento Lunch Box',
                'description' => 'Forgotten on the outdoor garden table near Block B.',
                'brand' => 'LocknLock',
                'color' => 'Mint Green',
                'location' => 'Block B Courtyard',
                'days_ago' => 2,
                'status' => Report::STATUS_PENDING,
                'additional_details' => 'Two-tier container with matching mint spoon.',
            ],

            // Returned Items (successfully handed over - distributed over past months for analytics)
            [
                'category' => 'Electronics & Gadgets',
                'type' => Report::TYPE_FOUND,
                'item_name' => 'iPad Stylus Pencil (2nd Gen)',
                'description' => 'Found on the art studio drafting table after afternoon workshop.',
                'brand' => 'Apple',
                'color' => 'White',
                'location' => 'Art Studio 1',
                'days_ago' => 25,
                'status' => Report::STATUS_RETURNED,
                'additional_details' => 'Engraved initials on the flat magnetic side.',
            ],
            [
                'category' => 'Bags & Backpacks',
                'type' => Report::TYPE_FOUND,
                'item_name' => 'Padded Laptop Sleeve 14-inch',
                'description' => 'Found left inside the Multimedia Seminar Room.',
                'brand' => 'Tomtoc',
                'color' => 'Charcoal Gray',
                'location' => 'Multimedia Room',
                'days_ago' => 40,
                'status' => Report::STATUS_RETURNED,
                'additional_details' => 'Front zipper pocket contained a wireless mouse.',
            ],
            [
                'category' => 'Clothing & Uniforms',
                'type' => Report::TYPE_LOST,
                'item_name' => 'Official School Blazer (Grade 11)',
                'description' => 'Left on the coat hook inside Choir Practice Room.',
                'brand' => null,
                'color' => 'Navy Blue',
                'location' => 'Music & Choir Room',
                'days_ago' => 58,
                'status' => Report::STATUS_RETURNED,
                'additional_details' => 'Student council pin attached to left lapel.',
            ],
            [
                'category' => 'Keys & Lanyards',
                'type' => Report::TYPE_FOUND,
                'item_name' => 'Motorcycle Key with Black Leather Tag',
                'description' => 'Found near the student parking shelter.',
                'brand' => 'Honda',
                'color' => 'Black',
                'location' => 'Student Parking Area',
                'days_ago' => 75,
                'status' => Report::STATUS_RETURNED,
                'additional_details' => 'Includes remote fob and small brass bell.',
            ],
            [
                'category' => 'Sports Equipment',
                'type' => Report::TYPE_FOUND,
                'item_name' => 'Molten Indoor Basketball',
                'description' => 'Found behind the equipment storage rack in the gymnasium.',
                'brand' => 'Molten',
                'color' => 'Orange & Cream',
                'location' => 'School Gymnasium',
                'days_ago' => 95,
                'status' => Report::STATUS_RETURNED,
                'additional_details' => 'Class 12-A marker initials near valve.',
            ],

            // Rejected & Archived items for realistic admin states
            [
                'category' => 'Umbrellas & Others',
                'type' => Report::TYPE_LOST,
                'item_name' => 'Unspecified Black Pen',
                'description' => 'Lost a generic black ballpoint pen somewhere at school.',
                'brand' => null,
                'color' => 'Black',
                'location' => 'Unknown',
                'days_ago' => 20,
                'status' => Report::STATUS_REJECTED,
                'additional_details' => 'Too generic to verify ownership.',
                'admin_note' => 'Insufficient identifying information for a searchable lost report.',
            ],
            [
                'category' => 'Books & Stationery',
                'type' => Report::TYPE_FOUND,
                'item_name' => 'Spiral Physics Notebook',
                'description' => 'Found in Room 10-B during end-of-semester cleanup.',
                'brand' => 'Campus',
                'color' => 'Light Blue',
                'location' => 'Classroom 10-B',
                'days_ago' => 120,
                'status' => Report::STATUS_ARCHIVED,
                'additional_details' => 'Unclaimed after semester archive period.',
                'admin_note' => 'Archived after 90-day holding window.',
            ],
        ];

        foreach ($items as $index => $data) {
            $student = $students[$index % $students->count()];
            $category = $categories->get($data['category']);
            $createdAt = $now->copy()->subDays($data['days_ago'])->setTime(9 + ($index % 8), 15);
            $isReviewed = in_array($data['status'], [
                Report::STATUS_APPROVED,
                Report::STATUS_REJECTED,
                Report::STATUS_RETURNED,
                Report::STATUS_ARCHIVED,
            ], true);

            Report::updateOrCreate(
                [
                    'item_name' => $data['item_name'],
                    'location' => $data['location'],
                ],
                [
                    'user_id' => $student->id,
                    'category_id' => $category->id,
                    'type' => $data['type'],
                    'item_name' => $data['item_name'],
                    'description' => $data['description'],
                    'brand' => $data['brand'],
                    'color' => $data['color'],
                    'location' => $data['location'],
                    'report_date' => $createdAt->toDateString(),
                    'image' => null,
                    'additional_details' => $data['additional_details'],
                    'status' => $data['status'],
                    'admin_note' => $data['admin_note'] ?? ($isReviewed ? 'Verified by FindIt admin.' : null),
                    'approved_by' => $isReviewed ? $admin?->id : null,
                    'approved_at' => $isReviewed ? $createdAt->copy()->addHours(2) : null,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt->copy()->addHours(2),
                ]
            );
        }
    }
}
