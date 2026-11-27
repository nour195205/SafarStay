<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Hotel;
use App\Models\Payment;
use App\Models\Room;
use App\Models\Tour;
use App\Models\TourSchedule;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Users
        $admin = User::create([
            'name' => 'مدير النظام / System Admin',
            'email' => 'admin@safarstay.com',
            'phone' => '+201000000001',
            'country' => 'Egypt',
            'password' => Hash::make('Admin@12345'),
            'role' => 'admin',
            'preferred_locale' => 'ar',
            'is_active' => true,
        ]);

        $sara = User::create([
            'name' => 'سارة أحمد / Sara Ahmed',
            'email' => 'sara@example.com',
            'phone' => '+201112223334',
            'country' => 'Egypt',
            'password' => Hash::make('Customer@12345'),
            'role' => 'customer',
            'preferred_locale' => 'ar',
            'is_active' => true,
        ]);

        $omar = User::create([
            'name' => 'عمر خالد / Omar Khaled',
            'email' => 'omar@example.com',
            'phone' => '+971501234567',
            'country' => 'UAE',
            'password' => Hash::make('Customer@12345'),
            'role' => 'customer',
            'preferred_locale' => 'en',
            'is_active' => true,
        ]);

        // Hotels
        $cairoHotel = Hotel::create([
            'slug' => 'nile-grand-palace-cairo',
            'name_en' => 'Nile Grand Palace Hotel',
            'name_ar' => 'فندق قصر النيل الكبير',
            'city_en' => 'Cairo',
            'city_ar' => 'القاهرة',
            'country_en' => 'Egypt',
            'country_ar' => 'مصر',
            'address_en' => '112 Corniche El Nile, Zamalek, Cairo',
            'address_ar' => '112 كورنيش النيل، الزمالك، القاهرة',
            'description_en' => 'Overlooking the Nile River in the heart of Cairo, offering panoramic suites, rooftop dining, and world-class spa facilities.',
            'description_ar' => 'فندق فاخر يطل مباشرة على نهر النيل في قلب القاهرة، يوفر أجنحة بانورامية ومطاعم راقية ونادياً صحياً متكاملاً.',
            'star_rating' => 5,
            'cover_image' => '/images/hotels/default-hotel.svg',
            'amenities' => ['Free WiFi', 'Nile View Pool', 'Spa & Sauna', 'Airport Shuttle', 'Breakfast Included'],
            'free_cancellation_hours' => 48,
            'cancellation_policy_en' => 'Free cancellation up to 48 hours prior to check-in.',
            'cancellation_policy_ar' => 'إلغاء مجاني بالكامل حتى 48 ساعة قبل موعد تسجيل الوصول.',
            'is_featured' => true,
            'is_active' => true,
        ]);
        $cairoHotel->images()->createMany([
            ['image_path' => '/images/hotels/resort.svg', 'sort_order' => 1],
            ['image_path' => '/images/rooms/default-room.svg', 'sort_order' => 2],
        ]);

        $cairoDeluxe = Room::create([
            'hotel_id' => $cairoHotel->id,
            'name_en' => 'Deluxe Nile View Room',
            'name_ar' => 'غرفة ديلوكس مطلة على النيل',
            'room_type' => 'deluxe',
            'description_en' => 'Spacious room with private balcony overlooking the Nile and king-size luxury bedding.',
            'description_ar' => 'غرفة واسعة بشرفة خاصة مطلة على النيل وسرير كينج فاخر.',
            'price_per_night' => 180.00,
            'discount_percent' => 10,
            'max_guests' => 2,
            'total_units' => 6,
            'bed_type_en' => '1 King Bed',
            'bed_type_ar' => 'سرير كينج واحد',
            'size_sqm' => 42,
            'image_path' => '/images/rooms/default-room.svg',
            'is_active' => true,
        ]);

        Room::create([
            'hotel_id' => $cairoHotel->id,
            'name_en' => 'Royal Diplomatic Suite',
            'name_ar' => 'الجناح الملكي الدبلوماسي',
            'room_type' => 'suite',
            'description_en' => 'Two-bedroom luxury suite with living lounge, dining area, and private butler service.',
            'description_ar' => 'جناح فاخر بغرفتي نوم وصالة استقبال ومنطقة طعام وخدمة خاصة.',
            'price_per_night' => 360.00,
            'discount_percent' => 0,
            'max_guests' => 4,
            'total_units' => 3,
            'bed_type_en' => '1 King + 2 Twin Beds',
            'bed_type_ar' => 'سرير كينج + سريران مفردان',
            'size_sqm' => 95,
            'image_path' => '/images/rooms/default-room.svg',
            'is_active' => true,
        ]);

        $sharmHotel = Hotel::create([
            'slug' => 'coral-bay-resort-sharm',
            'name_en' => 'Coral Bay Red Sea Resort',
            'name_ar' => 'منتجع خليج المرجان البحر الأحمر',
            'city_en' => 'Sharm El Sheikh',
            'city_ar' => 'شرم الشيخ',
            'country_en' => 'Egypt',
            'country_ar' => 'مصر',
            'address_en' => 'Naama Bay Waterfront, Sharm El Sheikh',
            'address_ar' => 'خليج نعمة، شرم الشيخ، جنوب سيناء',
            'description_en' => 'Beachfront all-inclusive resort with private coral reef access, diving center, and lagoon pools.',
            'description_ar' => 'منتجع شاطئي متكامل الخدمات مع شاطئ خاص للشعاب المرجانية ومركز غوص ومسابح متعددة.',
            'star_rating' => 5,
            'cover_image' => '/images/hotels/resort.svg',
            'amenities' => ['Private Beach', 'Diving Center', 'All-Inclusive Dining', 'Kids Club', 'Free WiFi'],
            'free_cancellation_hours' => 72,
            'cancellation_policy_en' => 'Free cancellation up to 72 hours before arrival.',
            'cancellation_policy_ar' => 'إلغاء مجاني حتى 72 ساعة قبل تاريخ الوصول.',
            'is_featured' => true,
            'is_active' => true,
        ]);
        $sharmHotel->images()->create(['image_path' => '/images/hotels/default-hotel.svg', 'sort_order' => 1]);

        Room::create([
            'hotel_id' => $sharmHotel->id,
            'name_en' => 'Seafront Family Chalet',
            'name_ar' => 'شاليه عائلي على البحر مباشرة',
            'room_type' => 'family',
            'description_en' => 'Direct beach terrace, two sleeping zones, and complimentary water-park entry.',
            'description_ar' => 'تراس مباشر على البحر مع منطقتي نوم ودخول مجاني للألعاب المائية.',
            'price_per_night' => 240.00,
            'discount_percent' => 15,
            'max_guests' => 5,
            'total_units' => 8,
            'bed_type_en' => '1 Queen + 2 Twin Beds',
            'bed_type_ar' => 'سرير كوين + سريران مفردان',
            'size_sqm' => 68,
            'image_path' => '/images/rooms/default-room.svg',
            'is_active' => true,
        ]);

        $dubaiHotel = Hotel::create([
            'slug' => 'marina-skyline-dubai',
            'name_en' => 'Marina Skyline Suites',
            'name_ar' => 'أجنحة أفق المارينا دبي',
            'city_en' => 'Dubai',
            'city_ar' => 'دبي',
            'country_en' => 'UAE',
            'country_ar' => 'الإمارات',
            'address_en' => 'Dubai Marina Promenade, Plot 44',
            'address_ar' => 'ممشى دبي مارينا، دبي',
            'description_en' => 'Modern skyscraper hotel steps from Marina Mall and JBR Beach with infinity pool.',
            'description_ar' => 'فندق عصري في قلب دبي مارينا على بُعد خطوات من الشاطئ والمول مع مسبح بانورامي.',
            'star_rating' => 5,
            'cover_image' => '/images/hotels/default-hotel.svg',
            'amenities' => ['Infinity Pool', 'Gym', 'Metro Access', 'Valet Parking', 'Free WiFi'],
            'free_cancellation_hours' => 48,
            'cancellation_policy_en' => 'Free cancellation up to 48 hours before check-in.',
            'cancellation_policy_ar' => 'إلغاء مجاني حتى 48 ساعة قبل موعد تسجيل الوصول.',
            'is_featured' => true,
            'is_active' => true,
        ]);

        Room::create([
            'hotel_id' => $dubaiHotel->id,
            'name_en' => 'Marina View Executive Double',
            'name_ar' => 'غرفة تنفيذية مطلة على المارينا',
            'room_type' => 'double',
            'description_en' => 'Floor-to-ceiling windows with skyline views, smart room controls, and espresso bar.',
            'description_ar' => 'نوافذ بانورامية مطلة على المارينا وتحكم ذكي بالغرفة.',
            'price_per_night' => 275.00,
            'discount_percent' => 0,
            'max_guests' => 2,
            'total_units' => 10,
            'bed_type_en' => '1 King Bed',
            'bed_type_ar' => 'سرير كينج',
            'size_sqm' => 45,
            'image_path' => '/images/rooms/default-room.svg',
            'is_active' => true,
        ]);

        // Tours
        $pyramidsTour = Tour::create([
            'slug' => 'giza-pyramids-grand-museum',
            'title_en' => 'Giza Pyramids & Grand Egyptian Museum Tour',
            'title_ar' => 'رحلة أهرامات الجيزة والمتحف المصري الكبير',
            'destination_en' => 'Giza & Cairo',
            'destination_ar' => 'الجيزة والقاهرة',
            'country_en' => 'Egypt',
            'country_ar' => 'مصر',
            'category' => 'cultural',
            'duration_days' => 1,
            'price_per_person' => 95.00,
            'discount_percent' => 10,
            'max_travelers' => 18,
            'description_en' => 'Full-day guided expedition to the Great Pyramids, Sphinx, and the Grand Egyptian Museum with private AC transport and lunch.',
            'description_ar' => 'جولة سياحية ليوم كامل لزيارة أهرامات الجيزة وأبو الهول والمتحف المصري الكبير مع مرشد سياحي ومواصلات مكيفة ووجبة غداء.',
            'itinerary_en' => [
                '08:30 AM Hotel pickup in private AC vehicle',
                '09:30 AM Guided visit to Great Pyramids & Sphinx plateau',
                '01:00 PM Authentic Egyptian lunch overlooking the pyramids',
                '02:30 PM Grand Egyptian Museum galleries tour',
                '05:30 PM Return drop-off at your hotel',
            ],
            'itinerary_ar' => [
                '08:30 صباحاً: التجمع والتحرك من الفندق بسيارة مكيفة',
                '09:30 صباحاً: جولة إرشادية في أهرامات الجيزة وتمثال أبو الهول',
                '01:00 ظهراً: غداء مصري فاخر بإطلالة على الأهرامات',
                '02:30 عصراً: زيارة قاعات المتحف المصري الكبير',
                '05:30 مساءً: العودة إلى الفندق',
            ],
            'includes_en' => ['Licensed Egyptologist Guide', 'Entry Tickets', 'Private AC Transport', 'Lunch & Bottled Water'],
            'includes_ar' => ['مرشد أثري معتمد', 'تذاكر الدخول', 'انتقالات مكيفة', 'وجبة الغداء ومياه'],
            'cover_image' => '/images/tours/default-tour.svg',
            'free_cancellation_hours' => 48,
            'cancellation_policy_en' => 'Free cancellation up to 48 hours before tour departure.',
            'cancellation_policy_ar' => 'إلغاء مجاني حتى 48 ساعة قبل موعد انطلاق الرحلة.',
            'is_featured' => true,
            'is_active' => true,
        ]);

        $schedulePyramids = TourSchedule::create([
            'tour_id' => $pyramidsTour->id,
            'departure_date' => now()->addDays(5)->toDateString(),
            'total_seats' => 18,
        ]);
        TourSchedule::create([
            'tour_id' => $pyramidsTour->id,
            'departure_date' => now()->addDays(10)->toDateString(),
            'total_seats' => 18,
        ]);
        TourSchedule::create([
            'tour_id' => $pyramidsTour->id,
            'departure_date' => now()->addDays(15)->toDateString(),
            'total_seats' => 18,
        ]);

        $redSeaTour = Tour::create([
            'slug' => 'red-sea-yacht-snorkeling-sharm',
            'title_en' => 'Ras Mohammed Luxury Yacht & Snorkeling',
            'title_ar' => 'رحلة يخت فاخر وغوص سطحي في رأس محمد',
            'destination_en' => 'Sharm El Sheikh',
            'destination_ar' => 'شرم الشيخ',
            'country_en' => 'Egypt',
            'country_ar' => 'مصر',
            'category' => 'beach',
            'duration_days' => 1,
            'price_per_person' => 110.00,
            'discount_percent' => 0,
            'max_travelers' => 24,
            'description_en' => 'Sail across turquoise waters to Ras Mohammed National Park with two guided snorkeling stops and freshly grilled seafood buffet.',
            'description_ar' => 'إبحار بيخت سياحي إلى محمية رأس محمد مع وقفتي سباحة وغوص سطحي وبوفيه مأكولات بحرية طازجة.',
            'itinerary_en' => [
                '08:00 AM Marina boarding & welcome drinks',
                '10:00 AM First coral reef snorkeling stop',
                '12:30 PM Seafood BBQ lunch on board',
                '02:00 PM White Island sandbar stop',
                '04:30 PM Return to marina',
            ],
            'itinerary_ar' => [
                '08:00 صباحاً: الصعود لليخت ومشروبات ترحيبية',
                '10:00 صباحاً: وقفة الغوص السطحي الأولى عند الشعاب المرجانية',
                '12:30 ظهراً: بوفيه غداء مأكولات بحرية على متن اليخت',
                '02:00 عصراً: زيارة الجزيرة البيضاء',
                '04:30 مساءً: العودة للمرسى',
            ],
            'includes_en' => ['Yacht Cruise', 'Snorkeling Gear', 'Seafood Buffet Lunch', 'Hotel Transfers'],
            'includes_ar' => ['جولة اليخت', 'معدات الغوص السطحي', 'بوفيه الغداء البحري', 'التوصيل من وإلى الفندق'],
            'cover_image' => '/images/tours/sea-tour.svg',
            'free_cancellation_hours' => 72,
            'is_featured' => true,
            'is_active' => true,
        ]);
        TourSchedule::create([
            'tour_id' => $redSeaTour->id,
            'departure_date' => now()->addDays(6)->toDateString(),
            'total_seats' => 24,
        ]);
        TourSchedule::create([
            'tour_id' => $redSeaTour->id,
            'departure_date' => now()->addDays(13)->toDateString(),
            'total_seats' => 24,
        ]);

        $nileCruise = Tour::create([
            'slug' => 'luxor-aswan-nile-cruise-4-days',
            'title_en' => 'Luxor & Aswan 4-Day 5★ Nile Cruise',
            'title_ar' => 'رحلة نيلية فاخرة 4 أيام بين الأقصر وأسوان',
            'destination_en' => 'Luxor & Aswan',
            'destination_ar' => 'الأقصر وأسوان',
            'country_en' => 'Egypt',
            'country_ar' => 'مصر',
            'category' => 'luxury',
            'duration_days' => 4,
            'price_per_person' => 540.00,
            'discount_percent' => 15,
            'max_travelers' => 30,
            'description_en' => 'Sail between Luxor and Aswan aboard a 5-star Nile cruiser visiting Karnak, Valley of the Kings, Edfu, and Philae Temple.',
            'description_ar' => 'أبحر بين الأقصر وأسوان على متن باخرة نيلية 5 نجوم مع زيارة معبد الكرنك ووادي الملوك وإدفو وفيلة.',
            'itinerary_en' => [
                'Day 1: Karnak & Luxor Temples + Boarding',
                'Day 2: Valley of the Kings & Hatshepsut Temple',
                'Day 3: Edfu & Kom Ombo Temples',
                'Day 4: Aswan High Dam & Philae Temple',
            ],
            'itinerary_ar' => [
                'اليوم 1: زيارة معبدي الكرنك والأقصر والتسكين بالباخرة',
                'اليوم 2: وادي الملوك ومعبد حتشبسوت',
                'اليوم 3: معبد إدفو ومعبد كوم أمبو',
                'اليوم 4: السد العالي ومعبد فيلة في أسوان',
            ],
            'includes_en' => ['3 Nights Full-Board Cruise', 'All Temple Tickets', 'Egyptologist Guide', 'Airport/Station Transfers'],
            'includes_ar' => ['إقامة 3 ليالي شاملة الوجبات', 'تذاكر جميع المعابد', 'مرشد سياحي متخصص', 'الانتقالات الداخلية'],
            'cover_image' => '/images/tours/default-tour.svg',
            'free_cancellation_hours' => 96,
            'is_featured' => true,
            'is_active' => true,
        ]);
        TourSchedule::create([
            'tour_id' => $nileCruise->id,
            'departure_date' => now()->addDays(8)->toDateString(),
            'total_seats' => 30,
        ]);

        // Sample bookings & payments
        $booking1 = Booking::create([
            'booking_reference' => 'BK-2026-100001',
            'user_id' => $sara->id,
            'booking_type' => 'hotel',
            'hotel_id' => $cairoHotel->id,
            'room_id' => $cairoDeluxe->id,
            'check_in_date' => now()->addDays(12)->toDateString(),
            'check_out_date' => now()->addDays(15)->toDateString(),
            'guests_count' => 2,
            'rooms_count' => 1,
            'unit_price' => 162.00,
            'quantity_multiplier' => 3,
            'subtotal_amount' => 486.00,
            'tax_amount' => 48.60,
            'discount_amount' => 54.00,
            'total_amount' => 534.60,
            'status' => 'confirmed',
            'free_cancel_until' => now()->addDays(10),
        ]);

        Payment::create([
            'booking_id' => $booking1->id,
            'user_id' => $sara->id,
            'transaction_reference' => 'TXN-DEMO0001',
            'payment_method' => 'card',
            'amount' => 534.60,
            'currency' => 'USD',
            'status' => 'paid',
            'card_last4' => '4242',
            'paid_at' => now(),
        ]);

        $booking2 = Booking::create([
            'booking_reference' => 'BK-2026-100002',
            'user_id' => $omar->id,
            'booking_type' => 'tour',
            'tour_id' => $pyramidsTour->id,
            'tour_schedule_id' => $schedulePyramids->id,
            'tour_date' => $schedulePyramids->departure_date,
            'guests_count' => 3,
            'rooms_count' => 1,
            'unit_price' => 85.50,
            'quantity_multiplier' => 3,
            'subtotal_amount' => 256.50,
            'tax_amount' => 25.65,
            'discount_amount' => 28.50,
            'total_amount' => 282.15,
            'status' => 'pending',
            'free_cancel_until' => now()->addDays(3),
        ]);

        Payment::create([
            'booking_id' => $booking2->id,
            'user_id' => $omar->id,
            'transaction_reference' => 'TXN-DEMO0002',
            'payment_method' => 'bank_transfer',
            'amount' => 282.15,
            'currency' => 'USD',
            'status' => 'pending',
            'notes' => 'Awaiting bank transfer confirmation',
        ]);
    }
}
