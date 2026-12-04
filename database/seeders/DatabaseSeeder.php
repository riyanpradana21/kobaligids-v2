<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Article;
use App\Models\Category;
use App\Models\CultureArt;
use App\Models\Destination;
use App\Models\HomepageSection;
use App\Models\Language;
use App\Models\Media;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\Permission;
use App\Models\Role;
use App\Models\SeoMetadata;
use App\Models\Tag;
use App\Models\WebsiteSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Languages
        $languages = [
            ['code' => 'en', 'name' => 'English', 'native_name' => 'English', 'is_default' => true, 'is_active' => true, 'sort_order' => 1],
            ['code' => 'nl', 'name' => 'Dutch', 'native_name' => 'Nederlands', 'is_default' => false, 'is_active' => true, 'sort_order' => 2],
            ['code' => 'id', 'name' => 'Indonesian', 'native_name' => 'Bahasa Indonesia', 'is_default' => false, 'is_active' => true, 'sort_order' => 3],
            ['code' => 'fr', 'name' => 'French', 'native_name' => 'Français', 'is_default' => false, 'is_active' => true, 'sort_order' => 4],
        ];
        foreach ($languages as $lang) {
            Language::updateOrCreate(['code' => $lang['code']], $lang);
        }

        // 2. Roles & Permissions
        $superAdminRole = Role::updateOrCreate(
            ['name' => 'super_admin'],
            ['display_name' => 'Super Administrator', 'description' => 'Full unrestricted access to CMS and system configuration']
        );
        $editorRole = Role::updateOrCreate(
            ['name' => 'editor'],
            ['display_name' => 'Content Editor', 'description' => 'Manage destinations, culture & arts, journal, and media']
        );

        $permissions = [
            'destinations.manage' => 'Manage Destinations',
            'culture.manage' => 'Manage Culture & Arts',
            'journal.manage' => 'Manage Journal & Stories',
            'categories.manage' => 'Manage Categories and Tags',
            'media.manage' => 'Manage Media Library and Galleries',
            'pages.manage' => 'Manage Static Pages and Sections',
            'menus.manage' => 'Manage Navigation Menus',
            'settings.manage' => 'Manage Website Settings',
            'users.manage' => 'Manage Administrators & Roles',
            'seo.manage' => 'Manage SEO and Redirects',
        ];

        $permIds = [];
        foreach ($permissions as $pName => $pDesc) {
            $perm = Permission::updateOrCreate(['name' => $pName], ['description' => $pDesc, 'group' => explode('.', $pName)[0]]);
            $permIds[] = $perm->id;
        }
        $superAdminRole->permissions()->sync($permIds);
        $editorRole->permissions()->sync(array_slice($permIds, 0, 6));

        // 3. Admin Account
        $admin = Admin::updateOrCreate(
            ['email' => 'admin@kobaligids.com'],
            [
                'name' => 'Nyoman Suwastika',
                'password' => Hash::make(env('ADMIN_INITIAL_PASSWORD', 'Kobaligids2026!')),
                'role' => 'super_admin',
                'avatar' => '/images/about-guide.jpg',
                'is_active' => true,
            ]
        );
        $admin->roles()->sync([$superAdminRole->id]);

        // 4. Categories
        $destCategories = [
            ['name' => 'Temples & Sacred Sites', 'slug' => 'temples-sacred-sites', 'type' => 'destination', 'description' => 'Ancient Balinese Hindu sanctuaries and water temples.'],
            ['name' => 'Waterfalls & Nature', 'slug' => 'waterfalls-nature', 'type' => 'destination', 'description' => 'Hidden jungle waterfalls, canyons, and lush valleys.'],
            ['name' => 'Rice Terraces & Highlands', 'slug' => 'rice-terraces-highlands', 'type' => 'destination', 'description' => 'UNESCO World Heritage agricultural landscapes and mist-shrouded peaks.'],
            ['name' => 'Islands & Coastal', 'slug' => 'islands-coastal', 'type' => 'destination', 'description' => 'Dramatic sea cliffs, white sand coves, and coral reefs.'],
            ['name' => 'Traditional Heritage Villages', 'slug' => 'traditional-heritage-villages', 'type' => 'destination', 'description' => 'Preserved Balinese communal living and bamboo hamlets.'],
        ];
        foreach ($destCategories as $cat) {
            Category::updateOrCreate(['slug' => $cat['slug'], 'type' => $cat['type']], $cat);
        }

        $cultureCategories = [
            ['name' => 'Traditional Craftsmanship', 'slug' => 'traditional-craftsmanship', 'type' => 'culture', 'description' => 'Master woodcarvers, silver smiths, and batik artisans.'],
            ['name' => 'Sacred Rituals & Festivals', 'slug' => 'sacred-rituals-festivals', 'type' => 'culture', 'description' => 'Traditional dance ceremonies, kite festivals, and warrior duels.'],
            ['name' => 'Balinese Visual Arts', 'slug' => 'balinese-visual-arts', 'type' => 'culture', 'description' => 'Classical Batuan painting styles and Hindu mythological carving.'],
            ['name' => 'Local Markets & Cuisine', 'slug' => 'local-markets-cuisine', 'type' => 'culture', 'description' => 'Centuries-old markets, exotic spices, and culinary heritage.'],
        ];
        foreach ($cultureCategories as $cat) {
            Category::updateOrCreate(['slug' => $cat['slug'], 'type' => $cat['type']], $cat);
        }

        $journalCategories = [
            ['name' => 'Local Perspectives', 'slug' => 'local-perspectives', 'type' => 'journal', 'description' => 'Insights directly from a local Balinese Dutch-speaking guide.'],
            ['name' => 'Cultural Etiquette', 'slug' => 'cultural-etiquette', 'type' => 'journal', 'description' => 'How to honor temple customs, dress, and local ceremonies respectfully.'],
            ['name' => 'Off the Beaten Path', 'slug' => 'off-the-beaten-path', 'type' => 'journal', 'description' => 'Undiscovered spots away from crowded tourist enclaves.'],
        ];
        foreach ($journalCategories as $cat) {
            Category::updateOrCreate(['slug' => $cat['slug'], 'type' => $cat['type']], $cat);
        }

        // 5. Tags
        $tags = ['Authentic Bali', 'Dutch Guide', 'Spiritual', 'UNESCO', 'Nature', 'Artisan', 'Photography', 'Temples', 'Hidden Gems', 'Local Life'];
        foreach ($tags as $t) {
            Tag::firstOrCreate(['name' => $t]);
        }

        // 6. Media Library
        $mediaList = [
            ['name' => 'Nusa Penida Cliffs', 'file_name' => 'nusa-penida.jpeg', 'file_path' => '/images/nusa-penida.jpeg', 'mime_type' => 'image/jpeg', 'file_size' => 245000, 'alt_text' => 'Nusa Penida scenic cliff view'],
            ['name' => 'Ubud Rice Terrace', 'file_name' => 'ubud-rice-terrace.jpg', 'file_path' => '/images/ubud-rice-terrace.jpg', 'mime_type' => 'image/jpeg', 'file_size' => 312000, 'alt_text' => 'Tegallalang rice terraces in Ubud'],
            ['name' => 'Lempuyang Temple Gate', 'file_name' => 'road-trip-with-raj-sELcHR_bGVs-unsplash.jpg', 'file_path' => '/images/road-trip-with-raj-sELcHR_bGVs-unsplash.jpg', 'mime_type' => 'image/jpeg', 'file_size' => 289000, 'alt_text' => 'Lempuyang Temple Gate of Heaven'],
            ['name' => 'Tirta Gangga Water Palace', 'file_name' => 'Daya-Tarik-Tirta-Gangga.jpg', 'file_path' => '/images/Daya-Tarik-Tirta-Gangga.jpg', 'mime_type' => 'image/jpeg', 'file_size' => 275000, 'alt_text' => 'Tirta Gangga stepping stones and pools'],
            ['name' => 'Sekumpul Waterfall', 'file_name' => 'pexels-joe-fikar-799933673-19137317.jpg', 'file_path' => '/images/pexels-joe-fikar-799933673-19137317.jpg', 'mime_type' => 'image/jpeg', 'file_size' => 350000, 'alt_text' => 'Majestic Sekumpul Waterfall'],
            ['name' => 'Jatiluwih Rice Terraces', 'file_name' => 'pexels-muammar-jefri-2150424129-35144306.jpg', 'file_path' => '/images/pexels-muammar-jefri-2150424129-35144306.jpg', 'mime_type' => 'image/jpeg', 'file_size' => 320000, 'alt_text' => 'UNESCO Jatiluwih green fields'],
            ['name' => 'Ulun Danu Beratan', 'file_name' => 'pexels-freestockpro-2166559.jpg', 'file_path' => '/images/pexels-freestockpro-2166559.jpg', 'mime_type' => 'image/jpeg', 'file_size' => 295000, 'alt_text' => 'Ulun Danu water temple on Lake Beratan'],
            ['name' => 'Besakih Mother Temple', 'file_name' => 'pexels-keins-prajapati-1643462098-27662576.jpg', 'file_path' => '/images/pexels-keins-prajapati-1643462098-27662576.jpg', 'mime_type' => 'image/jpeg', 'file_size' => 310000, 'alt_text' => 'Pura Besakih temple complex'],
            ['name' => 'Tukad Cepung Waterfall', 'file_name' => 'b41d4bb01a5a1bc6511d23689c65be46.jpg', 'file_path' => '/images/b41d4bb01a5a1bc6511d23689c65be46.jpg', 'mime_type' => 'image/jpeg', 'file_size' => 260000, 'alt_text' => 'Sunlight beaming into Tukad Cepung cave'],
            ['name' => 'Penglipuran Village', 'file_name' => 'ruben-hutabarat-ONeVbWrlt0A-unsplash.jpg', 'file_path' => '/images/ruben-hutabarat-ONeVbWrlt0A-unsplash.jpg', 'mime_type' => 'image/jpeg', 'file_size' => 280000, 'alt_text' => 'Clean bamboo street in Penglipuran'],
            ['name' => 'Nyoman Suwastika Guide', 'file_name' => 'about-guide.jpg', 'file_path' => '/images/about-guide.jpg', 'mime_type' => 'image/jpeg', 'file_size' => 190000, 'alt_text' => 'Nyoman Suwastika Dutch speaking Bali guide'],
        ];
        foreach ($mediaList as $m) {
            Media::firstOrCreate(['file_name' => $m['file_name']], $m);
        }

        // 7. Destinations
        $templeCat = Category::where('slug', 'temples-sacred-sites')->first();
        $waterfallCat = Category::where('slug', 'waterfalls-nature')->first();
        $riceCat = Category::where('slug', 'rice-terraces-highlands')->first();
        $islandCat = Category::where('slug', 'islands-coastal')->first();
        $villageCat = Category::where('slug', 'traditional-heritage-villages')->first();

        $destinationsData = [
            [
                'name' => 'Nusa Penida',
                'slug' => 'nusa-penida',
                'category_id' => $islandCat?->id,
                'region' => 'Nusa Islands',
                'featured_image' => '/images/nusa-penida.jpeg',
                'short_description' => 'A dramatic island escape featuring towering cliffs, crystal-clear waters, and untouched natural beauty that feels worlds away from the mainland.',
                'full_description' => 'Nusa Penida is the largest of three islands situated just southeast of mainland Bali. Famed for its rugged limestone formations, sheer cliffs dropping hundreds of meters into azure Indian Ocean waters, and pristine secluded beaches like Kelingking, Diamond Beach, and Broken Beach. Unlike crowded resort towns, Nusa Penida retains an untamed natural atmosphere that provides adventurers with a glimpse into timeless maritime landscapes.',
                'latitude' => -8.7278,
                'longitude' => 115.5444,
                'address' => 'Nusa Penida, Klungkung Regency, Bali',
                'highlights' => ['Iconic T-Rex shaped Kelingking Cliff view', 'Crystal Bay snorkeling with manta rays', 'Dramatic rock arch at Broken Beach', 'Natural infinity pool at Angel’s Billabong'],
                'things_to_know' => ['Ferry crossing takes roughly 35-45 minutes from Sanur Harbour', 'Roads are narrow and winding; a local private driver is essential for safety', 'Sturdy walking shoes recommended for coastal stair climbs'],
                'cultural_significance' => 'In Balinese spiritual cosmology, Nusa Penida is regarded as a sacred spiritual barrier guarding Bali. It is home to Pura Dalem Ped, a highly revered pilgrimage temple.',
                'visitor_info' => ['best_time' => 'May to September during the dry season', 'recommended_duration' => 'Full Day (8-10 Hours)', 'dress_code' => 'Comfortable coastal casual, temple attire for holy shrines'],
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Ubud Rice Terraces',
                'slug' => 'ubud-rice-terraces',
                'category_id' => $riceCat?->id,
                'region' => 'Central Bali',
                'featured_image' => '/images/ubud-rice-terrace.jpg',
                'short_description' => 'Experience Bali’s cultural heart through lush rice terraces, spiritual temples, and traditional village life surrounded by nature.',
                'full_description' => 'The terraced hillsides surrounding Ubud represent the quintessential green tapestry of the island. Carved into steep valleys and nourished by centuries-old mountain springs, these vibrant emerald paddies showcase the cooperative Subak irrigation system. Walking along the narrow ridges early in the morning lets travelers experience the quiet morning mist, local farmers tending to seedlings, and traditional coconut groves.',
                'latitude' => -8.4332,
                'longitude' => 115.2789,
                'address' => 'Tegallalang, Gianyar Regency, Bali',
                'highlights' => ['Centuries-old Subak cooperative irrigation', 'Panoramic early morning ridge walks', 'Artisan woodcarving stalls along the valley edge', 'Traditional palm syrup and Balinese coffee tasting'],
                'things_to_know' => ['Visit before 8:30 AM to avoid crowds and tropical midday heat', 'Small token donations are appreciated by local farmers maintaining footpaths', 'Wear trail or sports footwear with good traction'],
                'cultural_significance' => 'The Subak system is a living manifestation of Tri Hita Karana—the ancient philosophy harmonizing God, humanity, and nature.',
                'visitor_info' => ['best_time' => '07:00 - 10:00 AM', 'recommended_duration' => '2-3 Hours', 'dress_code' => 'Comfortable light walking attire'],
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Lempuyang Temple',
                'slug' => 'lempuyang-temple',
                'category_id' => $templeCat?->id,
                'region' => 'East Bali',
                'featured_image' => '/images/road-trip-with-raj-sELcHR_bGVs-unsplash.jpg',
                'short_description' => 'Known as the Gate of Heaven, this sacred temple offers breathtaking views of Mount Agung and a deeply spiritual atmosphere.',
                'full_description' => 'Perched high on the slopes of Mount Lempuyang in Karangasem, Pura Penataran Agung Lempuyang is one of the Sad Kahyangan—the six holiest sanctuaries in Bali. The famous Candi Bentar (split gateway) perfectly frames the sacred volcanic silhouette of Mount Agung, creating an awe-inspiring vista between earth and sky.',
                'latitude' => -8.3917,
                'longitude' => 115.6311,
                'address' => 'Tribun, Abang, Karangasem Regency, Bali',
                'highlights' => ['Panoramic framing of Mount Agung', 'Historic dragon staircase with intricate stone reliefs', 'Cool mountain breeze and ceremonial incense aromas'],
                'things_to_know' => ['Sarong and sash are strictly required and provided at the entrance', 'A queue numbering system is in place for photos at the gateway', 'Please observe sacred temple decorum at all times'],
                'cultural_significance' => 'Dedicated to Sang Hyang Iswara, guardian of the eastern cardinal direction in Hindu dharma, representing the element of light and new dawn.',
                'visitor_info' => ['best_time' => '06:00 - 08:30 AM for clear skies over Mount Agung', 'recommended_duration' => '3 Hours including wait time', 'dress_code' => 'Traditional temple sarong and covered shoulders'],
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Tirta Gangga Water Palace',
                'slug' => 'tirta-gangga',
                'category_id' => $templeCat?->id,
                'region' => 'East Bali',
                'featured_image' => '/images/Daya-Tarik-Tirta-Gangga.jpg',
                'short_description' => 'A former royal water palace featuring elegant fountains, stone carvings, and tranquil pools set in eastern Bali.',
                'full_description' => 'Built in 1948 by the late King of Karangasem, Anak Agung Anglurah Ketut Karangasem, Tirta Gangga is an exquisite royal estate named after the sacred river Ganges in India. The grounds encompass labyrinthine stepping-stone paths across crystal clear ponds filled with golden koi, ornate eleven-tiered fountains, and lush landscaped gardens bordered by rice terraces.',
                'latitude' => -8.4122,
                'longitude' => 115.5878,
                'address' => 'Ababi, Abang, Karangasem Regency, Bali',
                'highlights' => ['Stepping stones over koi ponds', '11-tiered royal lotus fountain', 'Fresh natural spring-fed bathing pools', 'Harmonious blend of Balinese and Chinese architecture'],
                'things_to_know' => ['Koi fish food is sold at the entry kiosks for feeding fish while crossing stones', 'Early mornings offer tranquil reflection photography with fewer visitors'],
                'cultural_significance' => 'The waters are considered holy (tirta) and are regularly collected by local villagers for temple ceremonies throughout eastern Bali.',
                'visitor_info' => ['best_time' => '08:00 - 11:00 AM', 'recommended_duration' => '1.5 - 2 Hours', 'dress_code' => 'Smart casual'],
                'is_featured' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Sekumpul Waterfall',
                'slug' => 'sekumpul-waterfall',
                'category_id' => $waterfallCat?->id,
                'region' => 'North Bali',
                'featured_image' => '/images/pexels-joe-fikar-799933673-19137317.jpg',
                'short_description' => 'One of Bali’s most impressive waterfalls, hidden within lush jungle landscapes and perfect for adventurous travelers.',
                'full_description' => 'Often hailed as the king of Bali waterfalls, Sekumpul consists of a cluster of at least seven separate cascades plunging up to 80 meters from towering cliff faces covered in wild ferns and tropical canopy. Reaching the base requires descending through authentic clove plantations, crossing a cool mountain brook, and emerging into a thunderous natural amphitheater.',
                'latitude' => -8.1738,
                'longitude' => 115.1824,
                'address' => 'Sekumpul Village, Sawan, Buleleng Regency, Bali',
                'highlights' => ['Twin giant cascades plunging into misty pool', 'Trek through clove, rambutan, and durian groves', 'Lush pristine jungle canyon setting', 'Unspoiled northern Bali village ambiance'],
                'things_to_know' => ['Requires trekking down hundreds of concrete steps; moderate fitness needed', 'Hiring an official village guide supports the local community and ensures safety', 'Bring waterproof bags for cameras and phones'],
                'cultural_significance' => 'The mountain springs of Sekumpul have fed northern Bali subak networks for over seven centuries.',
                'visitor_info' => ['best_time' => 'Morning hours 08:00 - 11:00', 'recommended_duration' => '3 - 4 Hours hike', 'dress_code' => 'Trekking clothes, swimwear, sturdy water shoes'],
                'is_featured' => true,
                'sort_order' => 5,
            ],
            [
                'name' => 'Jatiluwih Rice Fields',
                'slug' => 'jatiluwih-rice-fields',
                'category_id' => $riceCat?->id,
                'region' => 'Central Bali',
                'featured_image' => '/images/pexels-muammar-jefri-2150424129-35144306.jpg',
                'short_description' => 'A UNESCO World Heritage site showcasing vast rice terraces managed through the traditional Balinese irrigation system.',
                'full_description' => 'Spanning over 600 hectares undulating across the slopes of Mount Batukaru, Jatiluwih—literally meaning "truly marvelous"—is Bali’s most expansive and dramatic rice terrace panorama. Recognized as a UNESCO Cultural Landscape in 2012, Jatiluwih continues to cultivate heirloom red rice using traditional non-mechanized methods and water temples.',
                'latitude' => -8.3697,
                'longitude' => 115.1311,
                'address' => 'Jatiluwih, Penebel, Tabanan Regency, Bali',
                'highlights' => ['Over 600 continuous hectares of green terraces', 'Eco-friendly walking and cycling nature trails', 'Organic red rice culinary experiences', 'Panoramic views of Mount Batukaru'],
                'things_to_know' => ['Multiple marked trail loops from 1 km to 5 km', 'Electric bicycle tours can be arranged at the visitor pavilion'],
                'cultural_significance' => 'The gold standard benchmark of the democratic Subak water management system established since the 9th century.',
                'visitor_info' => ['best_time' => '07:30 - 11:00 AM or late afternoon sunset', 'recommended_duration' => '2 - 3 Hours', 'dress_code' => 'Comfortable walking gear, sun hat'],
                'is_featured' => true,
                'sort_order' => 6,
            ],
            [
                'name' => 'Ulun Danu Beratan',
                'slug' => 'ulun-danu-beratan',
                'category_id' => $templeCat?->id,
                'region' => 'North Bali',
                'featured_image' => '/images/pexels-freestockpro-2166559.jpg',
                'short_description' => 'A picturesque water temple floating on Lake Beratan, surrounded by cool mountain air and serene scenery.',
                'full_description' => 'Situated 1,200 meters above sea level in the Bedugul highlands, Pura Ulun Danu Beratan was erected in 1633 to honor Dewi Danu, the goddess of water, lakes, and rivers. When the lake waters rise, the multi-tiered meru towers appear to float peacefully on the mirrored surface of the crater lake, framed by rolling mountain ridges and mist.',
                'latitude' => -8.2753,
                'longitude' => 115.1656,
                'address' => 'Candikuning, Baturiti, Tabanan Regency, Bali',
                'highlights' => ['Iconic floating 11-roof Meru pagoda', 'Cool, crisp mountain climate', 'Serene lake reflection and traditional paddle canoes', 'Lush botanical gardens surrounding the shrine'],
                'things_to_know' => ['Temperatures can drop to 18°C; bringing a light jacket or sweater is recommended', 'Popular destination, early morning visits provide calmest reflections'],
                'cultural_significance' => 'Primary water temple coordinating irrigation allocations for all agricultural valleys in central Bali.',
                'visitor_info' => ['best_time' => '07:00 - 09:30 AM before fog rolls over the lake', 'recommended_duration' => '1.5 - 2 Hours', 'dress_code' => 'Modest casual, light jacket'],
                'is_featured' => true,
                'sort_order' => 7,
            ],
            [
                'name' => 'Besakih Mother Temple',
                'slug' => 'besakih-temple',
                'category_id' => $templeCat?->id,
                'region' => 'East Bali',
                'featured_image' => '/images/pexels-keins-prajapati-1643462098-27662576.jpg',
                'short_description' => 'The largest and holiest temple complex in Bali, perched on the slopes of Mount Agung, offering spiritual significance and stunning views.',
                'full_description' => 'Known as the "Mother Temple" of Bali, Pura Besakih is an immense sprawling complex of over 86 separate temples and shrines terraced onto the southwest flank of Mount Agung. Dating back over a thousand years to prehistoric megalithic times, it is the paramount spiritual epicenter for the entire Balinese Hindu religion.',
                'latitude' => -8.3742,
                'longitude' => 115.4508,
                'address' => 'Besakih Village, Rendang, Karangasem Regency, Bali',
                'highlights' => ['Grand central temple of Pura Penataran Agung', 'Breathtaking elevation overlooking eastern Bali', 'Ceremonial processions of worshippers clad in white and gold', 'Incredible survival of the 1963 volcanic eruption'],
                'things_to_know' => ['Sarong and sash are included with ticket entrance', 'A golf cart shuttle operates from the new visitor center to the temple base', 'Inner courtyards are reserved exclusively for Hindu worshippers praying'],
                'cultural_significance' => 'The spiritual axis of the universe in Balinese cosmology, representing Mount Meru on earth.',
                'visitor_info' => ['best_time' => '08:00 - 11:00 AM', 'recommended_duration' => '2.5 - 3 Hours', 'dress_code' => 'Traditional temple attire (provided at entry)'],
                'is_featured' => true,
                'sort_order' => 8,
            ],
            [
                'name' => 'Tukad Cepung Waterfall',
                'slug' => 'tukad-cepung-waterfall',
                'category_id' => $waterfallCat?->id,
                'region' => 'East Bali',
                'featured_image' => '/images/b41d4bb01a5a1bc6511d23689c65be46.jpg',
                'short_description' => 'A hidden gem tucked inside a cave, where sunlight filters through the opening to create a magical waterfall experience.',
                'full_description' => 'Tukad Cepung offers one of the most mystical waterfall encounters in Indonesia. Reached via a descent through lush jungle canyons and wading knee-deep along a narrow river canyon flanked by towering sandstone cliffs, the waterfall cascades inside a semi-open cavern where beams of sunlight cut dramatically through the canopy mist.',
                'latitude' => -8.4411,
                'longitude' => 115.3872,
                'address' => 'Tembuku, Bangli Regency, Bali',
                'highlights' => ['Divine god-rays beam effect through the canyon ceiling', 'Wading along an ancient canyon riverbed', 'Natural cave acoustic echoes'],
                'things_to_know' => ['Requires wading in water; water shoes or sandals with grip are highly recommended', 'Optimal sunbeam effect occurs between 09:30 AM and 11:30 AM when sun is high', 'Check water levels during heavy monsoon rainfall'],
                'cultural_significance' => 'The surrounding valley has long served as a sacred site for melukat (traditional water purification rituals).',
                'visitor_info' => ['best_time' => '09:00 - 11:30 AM for light beam photography', 'recommended_duration' => '1.5 - 2 Hours', 'dress_code' => 'Shorts, quick-dry clothes, water sandals'],
                'is_featured' => true,
                'sort_order' => 9,
            ],
            [
                'name' => 'Penglipuran Village',
                'slug' => 'penglipuran-village',
                'category_id' => $villageCat?->id,
                'region' => 'Central Bali',
                'featured_image' => '/images/ruben-hutabarat-ONeVbWrlt0A-unsplash.jpg',
                'short_description' => 'A traditional Balinese village known for its well-preserved culture, clean streets, and unique bamboo architecture, offering a glimpse into authentic island life.',
                'full_description' => 'Located 700 meters above sea level in Bangli, Penglipuran is celebrated globally as one of the cleanest and most authentic cultural villages on earth. The village layout strictly follows the sacred spatial orientation of Tri Mandala, with stone-paved central promenades strictly free from motor vehicles, uniformly styled bamboo brick gates, and a surrounding 75-hectare bamboo forest.',
                'latitude' => -8.4528,
                'longitude' => 115.3567,
                'address' => 'Kubutambahan, Bangli Regency, Bali',
                'highlights' => ['Pedestrianized central street lined with authentic compound gates', 'Ancient bamboo forest trail', 'Welcoming family compounds offering Loloh Cemcem herbal drinks', 'Zero plastic pollution and carbon-conscious community'],
                'things_to_know' => ['Visitors are welcomed inside local family courtyards to observe daily life respectfully', 'Sample Loloh Cemcem, the unique local traditional herbal beverage'],
                'cultural_significance' => 'Living architectural preservation of Bali Aga (indigenous highland Balinese) traditions.',
                'visitor_info' => ['best_time' => '09:00 - 14:00', 'recommended_duration' => '2 Hours', 'dress_code' => 'Respectful casual attire'],
                'is_featured' => true,
                'sort_order' => 10,
            ],
        ];

        foreach ($destinationsData as $dData) {
            $dest = Destination::updateOrCreate(['slug' => $dData['slug']], $dData);

            // Add Dutch Translation for our primary target audience
            $dest->translations()->updateOrCreate(
                ['locale' => 'nl'],
                [
                    'name' => $dest->name,
                    'slug' => $dest->slug . '-nl',
                    'short_description' => 'Ervaar de ongeëvenaarde schoonheid van ' . $dest->name . ' op Bali onder persoonlijke begeleiding van Nyoman Suwastika.',
                    'full_description' => $dest->full_description . "\n\nAls Nederlandssprekende gids neem ik u graag mee langs deze adembenemende plek en deel ik de diepere culturele betekenis achter elke tempel en traditie.",
                    'cultural_significance' => $dest->cultural_significance,
                    'highlights' => $dest->highlights,
                    'things_to_know' => $dest->things_to_know,
                    'visitor_info' => $dest->visitor_info,
                    'status' => 'completed',
                ]
            );

            // Add Indonesian Translation
            $dest->translations()->updateOrCreate(
                ['locale' => 'id'],
                [
                    'name' => $dest->name,
                    'slug' => $dest->slug . '-id',
                    'short_description' => 'Jelajahi keindahan ' . $dest->name . ' bersama Kobaligids dengan wawasan budaya lokal Bali.',
                    'full_description' => $dest->full_description,
                    'cultural_significance' => $dest->cultural_significance,
                    'highlights' => $dest->highlights,
                    'things_to_know' => $dest->things_to_know,
                    'visitor_info' => $dest->visitor_info,
                    'status' => 'completed',
                ]
            );

            // Add French Translation
            $dest->translations()->updateOrCreate(
                ['locale' => 'fr'],
                [
                    'name' => $dest->name,
                    'slug' => $dest->slug . '-fr',
                    'short_description' => 'Découvrez la magie et la sérénité de ' . $dest->name . ' à Bali avec Kobaligids.',
                    'full_description' => $dest->full_description,
                    'cultural_significance' => $dest->cultural_significance,
                    'highlights' => $dest->highlights,
                    'things_to_know' => $dest->things_to_know,
                    'visitor_info' => $dest->visitor_info,
                    'status' => 'completed',
                ]
            );

            // SEO Metadata
            SeoMetadata::updateOrCreate(
                ['model_type' => Destination::class, 'model_id' => $dest->id, 'locale' => 'en'],
                [
                    'meta_title' => "{$dest->name} — Guide & Cultural Insights | Kobaligids Bali",
                    'meta_description' => "Explore {$dest->name} in Bali. Discover highlights, visitor tips, cultural significance, and local Dutch-speaking guide recommendations.",
                    'canonical_url' => url("/destinations/{$dest->slug}"),
                    'og_title' => "{$dest->name} — Kobaligids Bali Tourism",
                    'og_description' => $dest->short_description,
                    'og_image' => $dest->featured_image,
                    'schema_type' => 'TouristAttraction',
                ]
            );
        }

        // 8. Culture & Arts
        $craftCat = Category::where('slug', 'traditional-craftsmanship')->first();
        $ritualCat = Category::where('slug', 'sacred-rituals-festivals')->first();
        $artCat = Category::where('slug', 'balinese-visual-arts')->first();
        $marketCat = Category::where('slug', 'local-markets-cuisine')->first();

        $cultureData = [
            [
                'title' => 'Mas Woodcarving Village – Ubud',
                'slug' => 'mas-woodcarving-village',
                'category_id' => $craftCat?->id,
                'cultural_region' => 'Gianyar / Ubud',
                'featured_image' => '/images/BALI-WOOD-CARVING-AT-MAS-VILLAGE.jpg',
                'introduction' => 'The legendary heart of Balinese woodcarving. Witness master carvers transform raw teak and sonokeling wood into lifelike, highly detailed sculptures that breathe with artistic soul.',
                'full_content' => 'For centuries, Mas Village in Gianyar has been recognized internationally as the birthplace of Balinese master woodcarvers. In traditional studios known as bale banjar, family dynasties pass down chisel and gouge techniques through generational lineage. Here, carving is not merely an industry, but a meditative spiritual discipline invoking Taksu—the divine creative charisma.',
                'historical_background' => 'Artisans from the Majapahit empire migrated to Bali in the 15th century, enriching Mas Village with royal court sculptural traditions depicting the Ramayana and Mahabharata epics.',
                'cultural_meaning' => 'Before a master carver cuts into ancient jackfruit or teak wood, offerings and prayers are given to Sang Hyang Iswara to respect the spirit of the tree.',
                'traditional_practice' => 'Carvers sit cross-legged on woven mats using feet and hands in unison, sculpting without rulers or modern machines.',
                'references_sources' => 'Gianyar Cultural Heritage Preservation Board & Bali Tourism Council Archives',
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Bali Arts Festival (Pesta Kesenian Bali)',
                'slug' => 'bali-arts-festival',
                'category_id' => $ritualCat?->id,
                'cultural_region' => 'Denpasar City',
                'featured_image' => '/images/pesta-kesenian-bali-banner.jpg',
                'introduction' => 'The largest annual cultural festival in Indonesia (June-July), showcasing month-long cultural parades, gamelan orchestras, traditional dances, and craft exhibitions from all regencies across Bali.',
                'full_content' => 'Held annually at the Taman Werdhi Budaya Art Centre in Denpasar, the Bali Arts Festival (PKB) is the crowning celebration of the island’s living heritage. Established in 1979 by the legendary Governor Ida Bagus Mantra, it serves to preserve rare village dances, foster youth talent in gamelan competition, and stage monumental theatrical dramas.',
                'historical_background' => 'Founded in 1979 as an island-wide cultural initiative to safeguard indigenous performing arts against commercial dilution.',
                'cultural_meaning' => 'A communal tribute reuniting artisans, high priests, musicians, and villagers under the universal banner of Dharma.',
                'traditional_practice' => 'Features Gong Kebyar battles, sacred masked drama (Topeng), and giant street parades along Renon.',
                'references_sources' => 'Bali Provincial Tourism and Culture Office',
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Bali Kite Festival – Sanur',
                'slug' => 'bali-kite-festival',
                'category_id' => $ritualCat?->id,
                'cultural_region' => 'Sanur / Denpasar',
                'featured_image' => '/images/kite-fest-main.jpg',
                'introduction' => 'A spectacular wind season tradition of giant kites (July-August) honoring Rare Angon, the god of wind and agriculture. Hundreds of traditional Bebean and Janggan kites paint the skies.',
                'full_content' => 'During the windy dry months between July and August, coastal Sanur and Padanggalak Beach transform into the epicenter of the Balinese Kite Festival. Banjar youth teams clad in traditional headdresses launch colossal kites—some with ribbon tails spanning more than 100 meters—accompanied by spirited live gamelan orchestras called beleganjur.',
                'historical_background' => 'Kiting originated as an agrarian ritual thanking the gods for bountiful harvests and asking the wind god Rare Angon to protect crops from insects.',
                'cultural_meaning' => 'Kites act as flying ambassadors between earth and heaven, carrying blessings and prayers aloft.',
                'traditional_practice' => 'Built strictly from organic bamboo frames, durable cotton fabric, and tuned vibrating bows called guwang that hum in the wind.',
                'references_sources' => 'Sanur Community Village Elders & Rare Angon Kite Federation',
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'Mekare-kare (Perang Pandan) – Tenganan',
                'slug' => 'mekare-kare-perang-pandan',
                'category_id' => $ritualCat?->id,
                'cultural_region' => 'Tenganan, Karangasem',
                'featured_image' => '/images/Perang_pandan.jpg',
                'introduction' => 'A unique annual tradition in the ancient walled village of Tenganan Pegringsingan. Young men engage in honorable duels using thorny pandanus leaves as a tribute to Dewa Indra, the god of war.',
                'full_content' => 'Tenganan is one of the few surviving Bali Aga (pre-Majapahit) communities. During the Usaba Sambah ceremony each June, village men strip to the waist, wrap themselves in sacred double-ikat geringsing cloth, and enter the ring armed with a thorny pandan club and a round woven rattan shield in a ceremonial exhibition of courage and brotherhood.',
                'historical_background' => 'According to legend, Tenganan villagers were chosen directly by the warrior deity Dewa Indra to create a sanctuary of cosmic purity.',
                'cultural_meaning' => 'A blood offering and rite of passage honoring martial valor, where combatants immediately heal each other’s scratches with herbal turmeric paste afterwards without resentment.',
                'traditional_practice' => 'Accompanied exclusively by the sacred Selonding iron gamelan, Bali’s most ancient musical tuning.',
                'references_sources' => 'Tenganan Pegringsingan Traditional Customary Council',
                'is_featured' => true,
                'sort_order' => 4,
            ],
            [
                'title' => 'Munduk Highland Exploration',
                'slug' => 'munduk-highland-exploration',
                'category_id' => $craftCat?->id,
                'cultural_region' => 'Munduk, Buleleng',
                'featured_image' => '/images/twin-lake-view-banyumala.jpg',
                'introduction' => 'Escape to the misty northern highlands. Famous for crisp air, colonial-era mountain retreats, heirloom Arabica and Robusta coffee plantations, and sacred twin crater lakes.',
                'full_content' => 'Perched on the northern ridge overlooking Lake Buyan and Lake Tamblingan, Munduk remains one of Bali’s most atmospheric highland destinations. Here, smallholder families practice sustainable mountain permaculture, drying cloves along stone roadsides and harvesting shade-grown coffee under forest trees.',
                'historical_background' => 'Once served as an early 20th-century mountain sanatorium for European residents seeking relief from coastal heat.',
                'cultural_meaning' => 'Lake Tamblingan is considered a spiritual womb of pure water guarded by ancient highland hermit temples.',
                'traditional_practice' => 'Hand-harvesting of cloves, open-fire bean roasting, and traditional herbal medicine gathering.',
                'references_sources' => 'Highland Agrarian Heritage Forum of Buleleng',
                'is_featured' => true,
                'sort_order' => 5,
            ],
            [
                'title' => 'Uluwatu Kecak Fire Dance',
                'slug' => 'uluwatu-kecak-fire-dance',
                'category_id' => $ritualCat?->id,
                'cultural_region' => 'Bukit Peninsula',
                'featured_image' => '/images/alief-priyanto-mvaryZ3NSgo-unsplash.jpg',
                'introduction' => 'An iconic cliffside sunset performance combining rhythmic hypnotic chanting from 70 seated men, fire rituals, and the epic romance of Prince Rama and Sita.',
                'full_content' => 'Set against the backdrop of the Indian Ocean crashing against 70-meter limestone cliffs, the Uluwatu Kecak is one of the most mesmerizing spectacles on earth. Relying solely on the synchronized vocal polyrhythms of a male chorus rather than gamelan instruments, the performance dramatizes the Ramayana epic as the sun sinks into the sea.',
                'historical_background' => 'Developed in the 1930s from the ancient trance ritual dance known as Sanghyang Dedari.',
                'cultural_meaning' => 'Represents the heroic monkey army aiding righteousness (Dharma) against demonic oppression (Adharma).',
                'traditional_practice' => 'Dancers chant continuous "chak-chak-chak" polyrhythms while Hanuman dances fearlessly on blazing coconut husks.',
                'references_sources' => 'Pecatu Cultural Arts Foundation',
                'is_featured' => true,
                'sort_order' => 6,
            ],
        ];

        foreach ($cultureData as $cData) {
            $cult = CultureArt::updateOrCreate(['slug' => $cData['slug']], $cData);

            // Dutch translation
            $cult->translations()->updateOrCreate(
                ['locale' => 'nl'],
                [
                    'title' => $cult->title,
                    'slug' => $cult->slug . '-nl',
                    'introduction' => 'Ontdek de levende tradities van ' . $cult->title . ' met persoonlijke toelichting van onze ervaren gids Nyoman.',
                    'full_content' => $cult->full_content . "\n\nEen authentieke ervaring waarbij u de betekenis en rituelen achter de kunstwerken en ceremonies echt begrijpt.",
                    'historical_background' => $cult->historical_background,
                    'cultural_meaning' => $cult->cultural_meaning,
                    'traditional_practice' => $cult->traditional_practice,
                    'status' => 'completed',
                ]
            );

            // Indonesian translation
            $cult->translations()->updateOrCreate(
                ['locale' => 'id'],
                [
                    'title' => $cult->title,
                    'slug' => $cult->slug . '-id',
                    'introduction' => $cult->introduction,
                    'full_content' => $cult->full_content,
                    'historical_background' => $cult->historical_background,
                    'cultural_meaning' => $cult->cultural_meaning,
                    'traditional_practice' => $cult->traditional_practice,
                    'status' => 'completed',
                ]
            );

            // SEO Metadata
            SeoMetadata::updateOrCreate(
                ['model_type' => CultureArt::class, 'model_id' => $cult->id, 'locale' => 'en'],
                [
                    'meta_title' => "{$cult->title} — Balinese Culture & Heritage | Kobaligids",
                    'meta_description' => "Discover the rich cultural background and traditions of {$cult->title} in Bali with Kobaligids.",
                    'canonical_url' => url("/culture-and-arts/{$cult->slug}"),
                    'og_title' => "{$cult->title} — Bali Culture & Arts",
                    'og_description' => $cult->introduction,
                    'og_image' => $cult->featured_image,
                    'schema_type' => 'Article',
                ]
            );
        }

        // 9. Journal Articles
        $perspCat = Category::where('slug', 'local-perspectives')->first();
        $etiqCat = Category::where('slug', 'cultural-etiquette')->first();
        $beatenCat = Category::where('slug', 'off-the-beaten-path')->first();

        $articlesData = [
            [
                'title' => 'Inside Bali with Nyoman: Why Having a Dutch-Speaking Guide Enriches Your Journey',
                'slug' => 'inside-bali-with-nyoman-dutch-guide',
                'category_id' => $perspCat?->id,
                'author_id' => $admin->id,
                'featured_image' => '/images/about-guide.jpg',
                'excerpt' => 'Connecting two worlds: how speaking Dutch and growing up in a traditional Balinese village allows travelers to bridge cultures with comfort and depth.',
                'content' => "<p>When travelers from the Netherlands and Belgium visit Bali, they often notice two things right away: the island’s breathtaking tropical nature and the warmth of its people. However, moving beyond tourist resorts into the true heart of Balinese culture requires more than a guidebook—it requires a companion who speaks your language and understands your expectations.</p><p>My name is Nyoman Suwastika, often called Komang or Ko by friends. Having lived in the Netherlands with my family, I gained a deep appreciation for Dutch directness, organization, and curiosity about the world. When Dutch-speaking guests travel with me, there are no misunderstandings or lost nuances: we discuss everything from history and temple architecture to family traditions in clear, comfortable conversation.</p><p>Bali is not just Kuta or Seminyak. The soul of our island lives in the quiet morning dew of eastern water palaces, the cooperative subak canals, and the aroma of frangipani blossoms at a mountain shrine.</p>",
                'reading_time_minutes' => 5,
                'is_featured' => true,
                'status' => 'published',
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'Balinese Temple Etiquette: A Respectful Visitor’s Complete Guide',
                'slug' => 'balinese-temple-etiquette-guide',
                'category_id' => $etiqCat?->id,
                'author_id' => $admin->id,
                'featured_image' => '/images/road-trip-with-raj-sELcHR_bGVs-unsplash.jpg',
                'excerpt' => 'Everything you need to know about sarongs, sacred sash colors, ceremonial seasons, and mindful manners when stepping onto holy temple grounds.',
                'content' => "<p>Balinese temples (Pura) are living places of worship, not ancient open-air museums. Every day, families bring hand-woven palm leaf offerings (canang sari), incense, and holy water to maintain cosmic balance. To ensure your visit is welcomed with open arms by local guardians, here are fundamental principles every respectful traveler should know.</p><h3>1. Proper Attire: Sarong and Selendang</h3><p>Both men and women must cover their legs below the knee with a traditional sarong (kain kamben) and tie a temple sash (selendang) around the waist. The sash symbolizes the tying off of the lower bodily instincts from the sacred upper realms.</p><h3>2. Entering Holy Gateways</h3><p>Always walk around ceremonial shrines respectfully. Never climb onto stone altars or stand taller than the presiding priest (Pedanda or Mangku) during prayer ceremonies.</p><h3>3. Sacred Cycles</h3><p>Women who are menstruating or individuals with open bleeding wounds are kindly asked to refrain from entering temple inner courtyards in accordance with ancient ritual cleanliness customs (sebel).</p>",
                'reading_time_minutes' => 6,
                'is_featured' => true,
                'status' => 'published',
                'published_at' => now()->subDays(12),
            ],
            [
                'title' => 'Beyond the Crowds: Eastern Bali’s Quiet Splendor',
                'slug' => 'beyond-the-crowds-eastern-bali',
                'category_id' => $beatenCat?->id,
                'author_id' => $admin->id,
                'featured_image' => '/images/Daya-Tarik-Tirta-Gangga.jpg',
                'excerpt' => 'From the black sand coastline of Amed to the royal water pavilions of Karangasem, discover why eastern Bali offers timeless tranquility.',
                'content' => "<p>While southern Bali buzzes with vibrant beach clubs and modern boutiques, eastern Bali (the regency of Karangasem) moves to a peaceful, ancient cadence. Cradled beneath the sacred peak of Mount Agung, this region was once the heart of Bali’s most powerful maritime kingdom.</p><p>A typical journey with Kobaligids to the east begins at daybreak, catching the soft morning reflections at Tirta Gangga water palace before the tour buses arrive. We continue onward past endless terraced hillsides, visiting traditional salt farmers harvesting mineral-rich sea crystals along the volcanic coast of Kusamba, and stop at ancient water springs revered for centuries.</p>",
                'reading_time_minutes' => 4,
                'is_featured' => true,
                'status' => 'published',
                'published_at' => now()->subDays(20),
            ],
        ];

        foreach ($articlesData as $aData) {
            $art = Article::updateOrCreate(['slug' => $aData['slug']], $aData);
            $art->tags()->sync(Tag::take(4)->pluck('id'));

            // Dutch translation
            $art->translations()->updateOrCreate(
                ['locale' => 'nl'],
                [
                    'title' => $art->title,
                    'slug' => $art->slug . '-nl',
                    'excerpt' => 'Lees meer over authentiek Bali in het Nederlands geschreven door uw privégids Nyoman Suwastika.',
                    'content' => $art->content,
                    'status' => 'completed',
                ]
            );

            // SEO Metadata
            SeoMetadata::updateOrCreate(
                ['model_type' => Article::class, 'model_id' => $art->id, 'locale' => 'en'],
                [
                    'meta_title' => "{$art->title} | Kobaligids Journal",
                    'meta_description' => $art->excerpt,
                    'canonical_url' => url("/journal/{$art->slug}"),
                    'og_title' => $art->title,
                    'og_description' => $art->excerpt,
                    'og_image' => $art->featured_image,
                    'schema_type' => 'Article',
                ]
            );
        }

        // 10. Static Pages
        Page::updateOrCreate(
            ['slug' => 'about'],
            [
                'title' => 'About Kobaligids & Nyoman Suwastika',
                'template' => 'about',
                'featured_image' => '/images/about-guide.jpg',
                'content' => 'Kobaligids is a boutique, personalized Bali tourism service led by Nyoman Suwastika (Komang). Born and raised in western Bali, Nyoman lived in the Netherlands with his family and speaks fluent Dutch. Our mission is to share the true soul, culture, and beauty of Bali beyond the crowded tourist zones with care, honesty, and warmth.',
                'meta_data' => [
                    'guide_name' => 'Nyoman Suwastika',
                    'nickname' => 'Komang / Ko',
                    'origin' => 'Bali, Indonesia',
                    'current_residence' => 'Denpasar City, Bali',
                    'languages_spoken' => ['Dutch', 'English', 'Indonesian', 'Balinese'],
                    'experience_years' => '10+',
                    'email' => 'kswastika494@gmail.com',
                    'whatsapp' => '+6281338631929',
                ],
                'is_active' => true,
            ]
        );

        Page::updateOrCreate(
            ['slug' => 'contact'],
            [
                'title' => 'Contact Kobaligids',
                'template' => 'contact',
                'featured_image' => '/images/about-guide.jpg',
                'content' => 'We would love to welcome you to our island paradise. Reach out to Nyoman directly via WhatsApp or email to discuss recommendations, personalized guidance, or questions about your upcoming trip to Bali.',
                'meta_data' => [
                    'phone' => '+62 813-3863-1929',
                    'whatsapp' => '+6281338631929',
                    'email' => 'kswastika494@gmail.com',
                    'location' => 'Denpasar City, Bali, Indonesia',
                ],
                'is_active' => true,
            ]
        );

        Page::updateOrCreate(
            ['slug' => 'privacy-policy'],
            [
                'title' => 'Privacy Policy',
                'template' => 'privacy',
                'content' => 'At Kobaligids, we respect your privacy. We only collect basic contact information provided voluntarily through direct communication (such as WhatsApp or email inquiries) to assist you with travel information. We do not sell or distribute personal information to third parties.',
                'is_active' => true,
            ]
        );

        // 11. Navigation Menus
        $headerMenu = Menu::updateOrCreate(['location' => 'header'], ['name' => 'Header Navigation', 'is_active' => true]);
        $headerItems = [
            ['title' => 'Home', 'url' => '/', 'sort_order' => 1],
            ['title' => 'Destinations', 'url' => '/destinations', 'sort_order' => 2],
            ['title' => 'Culture & Arts', 'url' => '/culture-and-arts', 'sort_order' => 3],
            ['title' => 'Journal', 'url' => '/journal', 'sort_order' => 4],
            ['title' => 'About Nyoman', 'url' => '/about', 'sort_order' => 5],
            ['title' => 'Contact', 'url' => '/contact', 'sort_order' => 6],
        ];
        foreach ($headerItems as $item) {
            MenuItem::updateOrCreate(['menu_id' => $headerMenu->id, 'url' => $item['url']], $item);
        }

        $footerMenu = Menu::updateOrCreate(['location' => 'footer'], ['name' => 'Footer Navigation', 'is_active' => true]);
        $footerItems = [
            ['title' => 'Destinations', 'url' => '/destinations', 'sort_order' => 1],
            ['title' => 'Culture & Arts', 'url' => '/culture-and-arts', 'sort_order' => 2],
            ['title' => 'Travel Stories', 'url' => '/journal', 'sort_order' => 3],
            ['title' => 'About Us', 'url' => '/about', 'sort_order' => 4],
            ['title' => 'Privacy Policy', 'url' => '/privacy-policy', 'sort_order' => 5],
        ];
        foreach ($footerItems as $item) {
            MenuItem::updateOrCreate(['menu_id' => $footerMenu->id, 'url' => $item['url']], $item);
        }

        // 12. Homepage Sections
        $sections = [
            [
                'section_key' => 'hero',
                'title' => 'Enjoy Your Dream Vacation in Bali',
                'subtitle' => 'The Art of Authentic Bali — Netherlands × Bali',
                'content' => 'Experience the island’s hidden treasures through the eyes of a local expert. Where tradition meets modern comfort.',
                'button_text' => 'Explore Destinations',
                'button_url' => '/destinations',
                'image_url' => 'https://images.unsplash.com/photo-1573790387438-4da905039392?q=80&w=2500&auto=format&fit=crop',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'section_key' => 'services',
                'title' => 'A Meaningful Connection Between You and Bali',
                'subtitle' => 'Our Core Values',
                'content' => 'Kobaligids builds genuine relationships with travelers, offering guidance, trust, and personal attention to ensure your Bali experience feels authentic from start to finish.',
                'settings' => [
                    'cards' => [
                        [
                            'title' => 'A Trusted Local Companion',
                            'description' => 'More than a guide, Kobaligids becomes your local companion — helping you navigate Bali with confidence and comfort.',
                            'icon' => 'Users',
                        ],
                        [
                            'title' => 'Cultural Insight & Stories',
                            'description' => 'We share the stories, traditions, and hidden meanings behind every destination, creating deeper connections.',
                            'icon' => 'MapPin',
                        ],
                        [
                            'title' => 'Personalized Care',
                            'description' => 'From arrival to farewell, we stay attentive to your needs — ensuring clear communication and genuine care.',
                            'icon' => 'HeartHandshake',
                        ],
                    ]
                ],
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'section_key' => 'about_guide',
                'title' => 'Inside Nyoman',
                'subtitle' => 'Your Dutch-Speaking Balinese Guide',
                'content' => 'The main focus is on authentic cultural experiences and hidden destinations in Bali, helping travelers discover the beauty of the island beyond the crowds.',
                'button_text' => 'Read Full Biography',
                'button_url' => '/about',
                'image_url' => '/images/about-guide.jpg',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'section_key' => 'destinations_preview',
                'title' => 'Explore Top Bali Destinations',
                'subtitle' => 'The Journey',
                'content' => 'Carefully curated natural wonders, sacred temples, and terraced landscapes across Bali’s most distinct regions.',
                'button_text' => 'View All Destinations',
                'button_url' => '/destinations',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'section_key' => 'culture_preview',
                'title' => 'Art Creativity & Cultural Experiences',
                'subtitle' => 'Culture & Arts',
                'content' => 'Immerse yourself in authentic Balinese woodcarving, traditional painting, music, and sacred village ceremonies.',
                'button_text' => 'Explore Culture & Arts',
                'button_url' => '/culture-and-arts',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'section_key' => 'contact_cta',
                'title' => 'Experience Bali as it truly is.',
                'subtitle' => 'Get in Touch',
                'content' => 'I don’t just show you places; I share the soul of my island. From morning dew in sacred water temples to the warmth of a local kitchen.',
                'button_text' => 'Start the Conversation',
                'button_url' => 'https://wa.me/6281338631929?text=Hello%20Nyoman!%20I%20would%20love%20to%20plan%20an%20authentic%20journey%20to%20Bali.',
                'image_url' => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&q=80&w=1200',
                'sort_order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($sections as $sec) {
            HomepageSection::updateOrCreate(['section_key' => $sec['section_key']], $sec);
        }

        // 13. Website Settings
        $settings = [
            ['group' => 'general', 'key' => 'site_name', 'value' => 'Kobaligids', 'type' => 'text'],
            ['group' => 'general', 'key' => 'site_tagline', 'value' => 'Netherlands × Bali — Authentic Journeys Curated with Cultural Soul', 'type' => 'text'],
            ['group' => 'general', 'key' => 'logo_url', 'value' => '/images/logo.png', 'type' => 'image'],
            ['group' => 'contact', 'key' => 'phone_number', 'value' => '+62 813-3863-1929', 'type' => 'text'],
            ['group' => 'contact', 'key' => 'whatsapp_number', 'value' => '6281338631929', 'type' => 'text'],
            ['group' => 'contact', 'key' => 'contact_email', 'value' => 'kswastika494@gmail.com', 'type' => 'text'],
            ['group' => 'contact', 'key' => 'location_address', 'value' => 'Denpasar City, Bali, Indonesia', 'type' => 'text'],
            ['group' => 'social', 'key' => 'instagram_url', 'value' => 'https://www.instagram.com/komang.suwastika.1', 'type' => 'text'],
            ['group' => 'social', 'key' => 'facebook_url', 'value' => 'https://www.facebook.com/komang.suwastika.1', 'type' => 'text'],
            ['group' => 'social', 'key' => 'linkedin_url', 'value' => 'https://www.linkedin.com/in/komang-swastika-a2556229a', 'type' => 'text'],
            ['group' => 'guide', 'key' => 'guide_name', 'value' => 'Nyoman Suwastika', 'type' => 'text'],
            ['group' => 'guide', 'key' => 'guide_nickname', 'value' => 'Komang / Ko', 'type' => 'text'],
            ['group' => 'guide', 'key' => 'guide_specialty', 'value' => 'Dutch-Speaking Private Cultural Guide', 'type' => 'text'],
            ['group' => 'seo', 'key' => 'default_meta_title', 'value' => 'Kobaligids — Premium Authentic Bali Tourism & Dutch-Speaking Guide', 'type' => 'text'],
            ['group' => 'seo', 'key' => 'default_meta_description', 'value' => 'Explore authentic Bali destinations, traditional culture, and travel stories. Connect directly with Dutch-speaking local guide Nyoman Suwastika via WhatsApp.', 'type' => 'textarea'],
        ];

        foreach ($settings as $st) {
            WebsiteSetting::updateOrCreate(['key' => $st['key']], $st);
        }

        $this->call(RichTourismDataSeeder::class);
    }
}
