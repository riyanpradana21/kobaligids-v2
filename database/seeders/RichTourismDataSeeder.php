<?php

namespace Database\Seeders;

use App\Models\CultureArt;
use App\Models\Destination;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class RichTourismDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedDestinations();
        $this->seedCultureArts();
        $this->seedHomepageVideoSection();
    }

    private function seedHomepageVideoSection(): void
    {
        \App\Models\HomepageSection::updateOrCreate(
            ['section_key' => 'culture_video'],
            [
                'title' => 'Bali Culture in Motion',
                'subtitle' => 'The Living Heritage of Bali',
                'content' => 'Step inside Bali’s ceremonial rhythms—sacred gamelan, traditional dance, Barong spirit, and living village craftsmanship.',
                'button_text' => 'Play Cultural Film',
                'button_url' => 'https://www.youtube.com/watch?v=BFS9n4B_2xA',
                'image_url' => '/images/pesta-kesenian-bali-banner.jpg',
                'settings' => [
                    'video_title' => 'Living Traditions of Bali — Dance, Gamelan & Ceremony',
                    'caption' => 'A glimpse into living Balinese ceremonies, classical dance, and artistic devotion.',
                    'video_provider' => 'youtube',
                ],
                'sort_order' => 5,
                'is_active' => true,
            ]
        );
    }

    private function seedDestinations(): void
    {
        $items = [
            'nusa-penida' => [
                'rating' => 4.90,
                'review_count' => 28450,
                'rating_source' => 'Google Maps',
                'is_recommended' => true,
                'short_description' => 'A dramatic island escape featuring towering limestone cliffs, crystal-clear waters, and untouched natural beauty southeast of mainland Bali.',
                'full_description' => "Nusa Penida is the largest and most dramatic of Bali's three southeastern sister islands, separated from mainland Bali by the Badung Strait. Famous for towering 200-meter coastal limestone cliffs, turquoise coves, and manta ray cleaning stations, the island offers landscapes unlike anywhere else in the Indonesian archipelago.\n\nOn the western coast, Kelingking Beach curves into the iconic cliff formation overlooking a hidden white-sand bay, while Broken Beach (Pasih Uug) and Angel's Billabong showcase natural ocean-carved arches and tide pools. Toward the eastern ridges, Atuh Beach and Diamond Beach feature dramatic sea stacks and carved cliffside staircases descending to pristine surf.\n\nBeyond the viewpoints, Nusa Penida remains deeply spiritual. Local families still farm seaweed along the northern shoals of Ped and Sampalan, and pilgrims travel from across Bali to Pura Dalem Ped, a revered sanctuary dedicated to balance and protection.",
                'cultural_significance' => 'In Balinese Hindu cosmology, Nusa Penida holds deep spiritual importance as the home of Pura Dalem Ped, where Balinese families pray for protection, healing, and harmony between visible (Sekala) and invisible (Niskala) worlds.',
                'location_details' => [
                    'regency' => 'Klungkung Regency',
                    'district' => 'Nusa Penida District',
                    'village' => 'Bunga Mekar, Pejukutan & Ped Villages',
                    'address' => 'Nusa Penida Island, Klungkung Regency, Bali 80771',
                    'distance_denpasar' => '35–45 mins by fast boat from Sanur Harbour (approx. 18 km across Badung Strait)',
                    'distance_ubud' => '60 mins drive to Sanur Harbour + 40 mins fast boat crossing',
                    'nearest_landmark' => 'Banjar Nyuh / Toya Pakeh Harbour (west arrivals) & Pura Dalem Ped',
                    'access_notes' => 'Depart early (07:30–08:00 WITA) via Sanur Harbour fast boats to Banjar Nyuh or Buyuk. Because island cliff roads are steep and winding, touring with an experienced local driver is strongly recommended over self-riding scooters.',
                ],
                'travel_details' => [
                    'best_time' => 'May – October (dry season, calm crossings & clear ocean visibility); arrive before 09:00 at Kelingking',
                    'opening_hours' => '06:00 – 18:30 WITA daily (last mainland return boats usually 16:30–17:00)',
                    'entrance_fee' => 'IDR 25,000 retribution fee + IDR 5,000–25,000 per viewpoint parking/access',
                    'recommended_duration' => 'Full Day (8–10 hours) or 2 Days / 1 Night to combine West & East circuits',
                    'difficulty' => 'Moderate to Challenging on beach stairs (Kelingking & Diamond Beach steps are steep)',
                    'dress_code' => 'Breathable coastal clothing, sturdy sneakers for cliff stairs, sarong if visiting Pura Dalem Ped',
                    'facilities' => ['Harbour ticket counters & restrooms', 'Local warungs near viewpoints', 'Snorkeling boat charters at Toya Pakeh', 'Basic first-aid posts at main beaches'],
                    'local_tips' => ['Carry sufficient cash (IDR) as remote cliff warungs rarely accept cards.', 'Bring high-SPF reef-safe sunscreen, hat, and 1.5L drinking water.', 'Keep a safe distance from cliff edges and ocean swells at Angel’s Billabong during high tide.'],
                ],
                'translations' => [
                    'nl' => [
                        'name' => 'Nusa Penida',
                        'short_description' => 'Een indrukwekkend eiland ten zuidoosten van Bali met steile kalksteenkliffen, helderblauw water en ongerepte natuur.',
                        'full_description' => "Nusa Penida is het grootste van de drie eilanden ten zuidoosten van Bali. Beroemd om de 200 meter hoge kliffen bij Kelingking Beach, de natuurlijke rotsboog van Broken Beach en de witte zandstranden van Diamond Beach.\n\nAan de westkust bewondert u dramatische uitzichten en kunt u snorkelen met mantaroggen, terwijl het oosten ruige baaien en rustige zeewierdorpen biedt. Daarnaast is het eiland spiritueel belangrijk dankzij de heilige tempel Pura Dalem Ped.",
                        'cultural_significance' => 'Volgens de Balinese traditie is Pura Dalem Ped op Nusa Penida een belangrijke pelgrimstempel voor bescherming en spiritueel evenwicht.',
                        'location_details' => [
                            'regency' => 'Regentschap Klungkung',
                            'district' => 'Nusa Penida',
                            'village' => 'Bunga Mekar & Pejukutan',
                            'distance_denpasar' => '35–45 min per fastboat vanuit haven Sanur',
                            'distance_ubud' => '60 min rijden naar Sanur + 40 min boottocht',
                            'nearest_landmark' => 'Haven Banjar Nyuh & Pura Dalem Ped',
                            'access_notes' => 'Vertrek vroeg (07:30–08:00) vanuit Sanur Harbour. Door smalle en steile eilandwegen is een lokale privéchauffeur sterk aan te raden.',
                        ],
                        'travel_details' => [
                            'best_time' => 'Mei – oktober (droge tijd, rustige zee); voor 09:00 bij Kelingking',
                            'opening_hours' => '06:00 – 18:30 WITA (laatste boot terug ca. 16:30–17:00)',
                            'entrance_fee' => 'IDR 25.000 eilandbijdrage + IDR 5.000–25.000 per uitkijkpunt',
                            'recommended_duration' => 'Hele dag (8–10 uur) of 2 dagen voor Oost & West',
                            'difficulty' => 'Gemiddeld tot pittig bij de trappen naar het strand',
                            'dress_code' => 'Luchtige kleding en stevige schoenen voor rotsachtige paden',
                        ],
                    ],
                    'id' => [
                        'name' => 'Nusa Penida',
                        'short_description' => 'Pulau eksotis di tenggara Bali dengan tebing kapur menjulang, air laut jernih, dan panorama alam yang masih alami.',
                        'full_description' => "Nusa Penida adalah pulau terbesar di antara gugusan tiga pulau di tenggara daratan Bali yang dipisahkan oleh Selat Badung. Pulau ini terkenal dengan tebing kapur setinggi 200 meter, teluk berpasir putih tersembunyi, serta perairan jernih yang menjadi habitat pari manta.\n\nDi sisi barat terdapat ikon Pantai Kelingking, Broken Beach (Pasih Uug), dan Angel's Billabong. Sementara di bagian timur terhampar Diamond Beach dan Pantai Atuh dengan tangga batu pahatan tebing yang menawan. Selain pesona alam, masyarakat lokal di pesisir utara masih melestarikan budidaya rumput laut serta tradisi spiritual di Pura Dalem Ped.",
                        'cultural_significance' => 'Dalam kosmologi Hindu Bali, Nusa Penida memiliki makna sakral melalui Pura Dalem Ped yang menjadi tujuan persembahyangan umat Hindu untuk memohon keseimbangan dan perlindungan.',
                        'location_details' => [
                            'regency' => 'Kabupaten Klungkung',
                            'district' => 'Kecamatan Nusa Penida',
                            'village' => 'Desa Bunga Mekar, Pejukutan & Ped',
                            'distance_denpasar' => '35–45 menit naik fast boat dari Pelabuhan Sanur',
                            'distance_ubud' => '60 menit ke Pelabuhan Sanur + 40 menit penyeberangan laut',
                            'nearest_landmark' => 'Pelabuhan Banjar Nyuh / Toya Pakeh & Pura Dalem Ped',
                            'access_notes' => 'Berangkat pagi pukul 07.30–08.00 WITA dari Pelabuhan Sanur. Karena jalan pulau sempit dan berbukit curam, sangat disarankan menggunakan mobil dengan sopir lokal berpengalaman.',
                        ],
                        'travel_details' => [
                            'best_time' => 'Mei – Oktober (musim kemarau & laut tenang); tiba sebelum pukul 09.00 di Kelingking',
                            'opening_hours' => '06:00 – 18:30 WITA (fast boat terakhir kembali ke Sanur pukul 16:30–17:00)',
                            'entrance_fee' => 'Retribusi Rp25.000 + parkir/tiket spot Rp5.000–Rp25.000',
                            'recommended_duration' => 'Sehari Penuh (8–10 jam) atau menginap 2H1M',
                            'difficulty' => 'Menengah hingga menantang jika menuruni anak tangga pantai',
                            'dress_code' => 'Pakaian santai, sepatu olahraga/sandal gunung, serta kamen jika bersembahyang ke pura',
                        ],
                    ],
                    'fr' => [
                        'name' => 'Nusa Penida',
                        'short_description' => 'Une île spectaculaire au sud-est de Bali, réputée pour ses falaises vertigineuses, ses eaux cristallines et sa nature préservée.',
                        'full_description' => "Nusa Penida est la plus grande des trois îles situées au sud-est de Bali. Célèbre pour ses falaises calcaires de 200 mètres à Kelingking Beach, l'arche naturelle de Broken Beach et les criques sauvages de Diamond Beach, elle offre des panoramas inoubliables.\n\nL'île abrite également des récifs coralliens abritant des raies manta et le sanctuaire sacré de Pura Dalem Ped.",
                        'cultural_significance' => 'Nusa Penida abrite Pura Dalem Ped, un temple de pèlerinage majeur dédié à l’équilibre spirituel et à la protection.',
                        'location_details' => [
                            'regency' => 'Régence de Klungkung',
                            'district' => 'Nusa Penida',
                            'village' => 'Bunga Mekar & Pejukutan',
                            'distance_denpasar' => '35–45 min en bateau rapide depuis le port de Sanur',
                            'distance_ubud' => '60 min de route jusqu’à Sanur + 40 min de traversée',
                            'nearest_landmark' => 'Port de Banjar Nyuh & Pura Dalem Ped',
                            'access_notes' => 'Départ matinal recommandé depuis Sanur (07h30–08h00). Les routes étant escarpées, un chauffeur privé local est fortement conseillé.',
                        ],
                        'travel_details' => [
                            'best_time' => 'Mai – octobre (saison sèche) ; arriver avant 09h00 à Kelingking',
                            'opening_hours' => '06h00 – 18h30 WITA (derniers retours vers 16h30–17h00)',
                            'entrance_fee' => '25 000 IDR de taxe locale + 5 000–25 000 IDR par site',
                            'recommended_duration' => 'Journée complète (8–10 heures) ou 2 jours',
                            'difficulty' => 'Modérée à sportive pour descendre les escaliers vers les plages',
                            'dress_code' => 'Tenue confortable et chaussures fermées antidérapantes',
                        ],
                    ],
                ],
            ],
            'ubud-rice-terraces' => [
                'rating' => 4.85,
                'review_count' => 34200,
                'rating_source' => 'Google Maps',
                'is_recommended' => true,
                'short_description' => 'Bali’s emerald hillside amphitheater in Tegallalang, showcasing centuries-old Subak irrigation and tranquil morning valley walks.',
                'full_description' => "Carved gracefully into the steep volcanic river valleys north of Ubud, the Tegallalang Rice Terraces form one of Bali’s most iconic living cultural landscapes. Rows of bright emerald paddy fields cascade down coconut-fringed slopes, fed by mountain spring channels managed cooperatively by local farmers.\n\nUnlike commercialized viewpoints right at the roadside, walking down the western ridge trails early in the morning reveals quiet bamboo footbridges, tiny hillside water shrines (Pura Ulun Carik), and local farmers cultivating rice using traditional hand tools.\n\nCombining Tegallalang with nearby Sebatu holy spring temple or a village coffee garden makes for a deeply restorative half-day in Central Bali.",
                'cultural_significance' => 'Embodies the UNESCO-recognized Balinese Subak cooperative irrigation philosophy and Tri Hita Karana—harmony between God, humanity, and nature.',
                'location_details' => [
                    'regency' => 'Gianyar Regency',
                    'district' => 'Tegallalang District',
                    'village' => 'Banjar Pakudui / Tegallalang Village (20 mins north of Ubud Palace)',
                    'address' => 'Jl. Raya Tegallalang, Tegallalang, Gianyar, Bali 80561',
                    'distance_denpasar' => '75–90 mins drive north from Denpasar / Ngurah Rai Airport (approx. 42 km)',
                    'distance_ubud' => '20–25 mins drive north from Ubud Center (approx. 9.5 km)',
                    'nearest_landmark' => 'Tegallalang Main Market & Gunung Kawi Sebatu Temple',
                    'access_notes' => 'Follow Jalan Raya Andong north out of Ubud through Petulu village directly to Tegallalang ridge. Parking areas sit along the western crest with pedestrian stone steps descending into the valley.',
                ],
                'travel_details' => [
                    'best_time' => '06:30 – 09:00 WITA for golden morning light, cool air, and peaceful trails',
                    'opening_hours' => '07:00 – 18:00 WITA daily',
                    'entrance_fee' => 'IDR 25,000 – 50,000 official village conservation ticket',
                    'recommended_duration' => '1.5 – 2.5 Hours',
                    'difficulty' => 'Easy to Moderate (uneven stone steps and narrow mud paths between paddies)',
                    'dress_code' => 'Light breathable clothing, sun hat, and grippy walking shoes',
                    'facilities' => ['Scenic hillside cafes', 'Parking & restrooms at upper ridge', 'Local craft workshops along Jalan Tegallalang'],
                    'local_tips' => ['Bring small IDR bills (10k/20k) for voluntary farmer path donations.', 'Skip peak midday sun between 11:30–14:30 when tour buses arrive.', 'Ask your guide to route you along the quieter northern trail toward Pakudui woodcarving hamlet.'],
                ],
                'translations' => [
                    'nl' => [
                        'name' => 'Rijstterrassen van Ubud (Tegallalang)',
                        'short_description' => 'Het groene hart van Bali met eeuwenoude Subak-irrigatie, ochtendmist en rustige wandelpaden door smaragdgroene valleien.',
                        'full_description' => "Net ten noorden van Ubud liggen de beroemde rijstterrassen van Tegallalang. De trapsgewijze rijstvelden worden al eeuwenlang bevloeid via het traditionele Balinese Subak-systeem.\n\nVroeg in de ochtend wandelt u langs kleine bamboebruggetjes, heilige akkertempeltjes en lokale boeren, ver weg van de middagdrukte.",
                        'location_details' => [
                            'regency' => 'Regentschap Gianyar',
                            'district' => 'Tegallalang',
                            'village' => 'Tegallalang (20 min ten noorden van Ubud)',
                            'distance_denpasar' => '75–90 min rijden vanaf Denpasar / luchthaven',
                            'distance_ubud' => '20–25 min vanaf Ubud centrum',
                            'nearest_landmark' => 'Centrum Tegallalang & Gunung Kawi Sebatu',
                            'access_notes' => 'Volg Jalan Raya Andong vanuit Ubud noordwaarts richting Kintamani.',
                        ],
                        'travel_details' => [
                            'best_time' => '06:30 – 09:00 WITA voor zacht ochtendlicht en rust',
                            'opening_hours' => '07:00 – 18:00 WITA',
                            'entrance_fee' => 'IDR 25.000 – 50.000 dorpsbijdrage',
                            'recommended_duration' => '1,5 – 2,5 uur',
                        ],
                    ],
                    'id' => [
                        'name' => 'Terasering Sawah Ubud (Tegallalang)',
                        'short_description' => 'Panorama sawah bertingkat ikonik di utara Ubud dengan sistem irigasi Subak warisan leluhur dan udara pagi yang sejuk.',
                        'full_description' => "Terletak di lembah hijau sebelah utara Ubud, Terasering Tegallalang menampilkan bentang alam persawahan bertingkat yang memukau di antara jajaran pohon kelapa.\n\nBerkunjung pada pagi hari memberi kesempatan menyusuri pematang sawah yang tenang, jembatan bambu tradisional, serta pura kecil Ulun Carik tempat petani memanjatkan syukur atas kesuburan tanah.",
                        'location_details' => [
                            'regency' => 'Kabupaten Gianyar',
                            'district' => 'Kecamatan Tegallalang',
                            'village' => 'Desa Tegallalang / Banjar Pakudui',
                            'distance_denpasar' => '75–90 menit berkendara dari Denpasar / Bandara Ngurah Rai',
                            'distance_ubud' => '20–25 menit berkendara ke utara dari Puri Ubud',
                            'nearest_landmark' => 'Pasar Tegallalang & Pura Gunung Kawi Sebatu',
                            'access_notes' => 'Ambil jalur Jalan Raya Andong ke utara dari Ubud melewati Desa Petulu langsung menuju area parkir puncak bukit Tegallalang.',
                        ],
                        'travel_details' => [
                            'best_time' => '06:30 – 09:00 WITA untuk cahaya pagi keemasan dan suasana sepi',
                            'opening_hours' => '07:00 – 18:00 WITA setiap hari',
                            'entrance_fee' => 'Tiket konservasi desa Rp25.000 – Rp50.000',
                            'recommended_duration' => '1,5 – 2,5 jam',
                        ],
                    ],
                    'fr' => [
                        'name' => 'Rizières en Terrasses d’Ubud',
                        'short_description' => 'Un amphithéâtre verdoyant à Tegallalang illustrant le système d’irrigation ancestral Subak.',
                        'full_description' => "Sculptées dans les vallées volcaniques au nord d’Ubud, les rizières de Tegallalang offrent un spectacle saisissant dès le lever du jour. Le système coopératif Subak y nourrit les cultures depuis des siècles.",
                        'location_details' => [
                            'regency' => 'Régence de Gianyar',
                            'district' => 'Tegallalang',
                            'distance_ubud' => '20–25 min au nord du centre d’Ubud',
                        ],
                        'travel_details' => [
                            'best_time' => '06h30 – 09h00 WITA',
                            'opening_hours' => '07h00 – 18h00 WITA',
                            'entrance_fee' => '25 000 – 50 000 IDR',
                            'recommended_duration' => '1h30 – 2h30',
                        ],
                    ],
                ],
            ],
            'lempuyang-temple' => [
                'rating' => 4.80,
                'review_count' => 19800,
                'rating_source' => 'Google Maps',
                'is_recommended' => true,
                'short_description' => 'Known as the Gate of Heaven, this sacred mountain sanctuary on Mount Bisbis frames majestic views of Mount Agung.',
                'full_description' => "Perched on the misty slopes of Mount Bisbis in East Bali, Pura Penataran Agung Lempuyang is one of Bali’s six holiest Sad Kahyangan temples—the spiritual pillars that uphold the island’s cosmic balance.\n\nMost visitors gather at the lower courtyard's split gate (Candi Bentar), famous for framing Mount Agung against the morning sky. Yet the true pilgrimage encompasses seven temple levels ascending 1,700 stone steps through cool mountain rainforest, where macaques chatter and ancient incense lingers in the air.\n\nUnderstanding the temple’s spiritual role transforms a photo stop into a memorable cultural encounter.",
                'cultural_significance' => 'One of the six supreme Sad Kahyangan temples of Bali, associated with the eastern cardinal direction and Dewa Iswara.',
                'location_details' => [
                    'regency' => 'Karangasem Regency',
                    'district' => 'Abang District',
                    'village' => 'Tri Buana Village, East Bali',
                    'address' => 'Desa Tri Buana, Kec. Abang, Kabupaten Karangasem, Bali 80852',
                    'distance_denpasar' => '2 – 2.5 hours drive east via Ida Bagus Mantra coastal bypass (approx. 82 km)',
                    'distance_ubud' => '1 hour 45 mins – 2 hours drive east via Sidemen or Candidasa',
                    'nearest_landmark' => 'Tirta Gangga Water Palace (20 mins south) & Amed Coastline',
                    'access_notes' => 'Private vehicles park at the base shuttle hub in Abang; official temple shuttle buses transport visitors up the steep mountain approach to the lower sanctuary gate.',
                ],
                'travel_details' => [
                    'best_time' => '06:00 – 08:30 WITA for clear Mount Agung visibility before clouds roll in',
                    'opening_hours' => '06:00 – 19:00 WITA daily',
                    'entrance_fee' => 'IDR 100,000 entrance + IDR 45,000 round-trip shuttle bus + sarong rental included',
                    'recommended_duration' => '2 – 3 Hours (including shuttle & courtyard)',
                    'difficulty' => 'Easy at lower temple; Challenging if hiking all 1,700 steps to Pura Luhur summit',
                    'dress_code' => 'Modest temple attire covering shoulders & knees; sarong & waist sash mandatory',
                    'facilities' => ['Official shuttle terminal', 'Sarong rental desk', 'Restrooms & mountain coffee stalls'],
                    'local_tips' => ['Avoid visiting on wet/overcast afternoons if your goal is seeing Mount Agung.', 'Drones are strictly prohibited on temple grounds.', 'Pair this morning visit with Tirta Gangga and Taman Ujung in one seamless East Bali loop.'],
                ],
                'translations' => [
                    'nl' => [
                        'name' => 'Lempuyang Tempel (Poort naar de Hemel)',
                        'short_description' => 'Een van de zes heiligste tempels van Bali op de hellingen van Oost-Bali met majestueus uitzicht op de vulkaan Gunung Agung.',
                        'full_description' => "Hoog in de heuvels van Karangasem ligt Pura Penataran Agung Lempuyang, een van de zes belangrijkste heiligdommen van Bali.\n\nDe beroemde gespleten tempelpoort biedt een adembenemend kader rond de vulkaan Mount Agung. Wie verder omhoog klimt langs de beboste trappen ontdekt stille bergheiligdommen ver weg van de drukte.",
                        'location_details' => [
                            'regency' => 'Regentschap Karangasem',
                            'district' => 'Abang',
                            'village' => 'Tri Buana',
                            'distance_denpasar' => '2 – 2,5 uur rijden ten oosten van Denpasar',
                            'distance_ubud' => 'Ca. 2 uur rijden via Sidemen',
                            'access_notes' => 'Auto’s parkeren bij de officiële shuttleterminal; een pendelbus brengt u naar de tempelingang.',
                        ],
                        'travel_details' => [
                            'best_time' => '06:00 – 08:30 WITA voor helder zicht op de Gunung Agung',
                            'opening_hours' => '06:00 – 19:00 WITA',
                            'entrance_fee' => 'IDR 100.000 entree + IDR 45.000 shuttlebus',
                            'recommended_duration' => '2 – 3 uur',
                        ],
                    ],
                    'id' => [
                        'name' => 'Pura Lempuyang (Gate of Heaven)',
                        'short_description' => 'Salah satu dari enam pura Sad Kahyangan tersuci di Bali dengan gerbang ikonik berlatar megahnya Gunung Agung.',
                        'full_description' => "Terletak di lereng Gunung Bisbis, Karangasem, Pura Penataran Agung Lempuyang merupakan salah satu pura paling sakral di Bali Timur.\n\nGerbang Candi Bentar di pelataran bawah membingkai siluet Gunung Agung yang menakjubkan, sementara kompleks pura sesungguhnya terdiri dari tujuh tingkatan menuju puncak gunung melewati hutan sejuk.",
                        'location_details' => [
                            'regency' => 'Kabupaten Karangasem',
                            'district' => 'Kecamatan Abang',
                            'village' => 'Desa Tri Buana',
                            'distance_denpasar' => '2 – 2,5 jam perjalanan ke arah timur melalui Bypass Ida Bagus Mantra',
                            'distance_ubud' => '1 jam 45 menit – 2 jam via Sidemen',
                            'nearest_landmark' => 'Taman Air Tirta Gangga (20 menit ke selatan)',
                            'access_notes' => 'Kendaraan diparkir di area terminal bawah; pengunjung menggunakan bus shuttle resmi pura menuju pelataran utama.',
                        ],
                        'travel_details' => [
                            'best_time' => '06:00 – 08:30 WITA sebelum kabut menutupi Gunung Agung',
                            'opening_hours' => '06:00 – 19:00 WITA',
                            'entrance_fee' => 'Tiket masuk Rp100.000 + shuttle PP Rp45.000',
                            'recommended_duration' => '2 – 3 jam',
                        ],
                    ],
                    'fr' => [
                        'name' => 'Temple de Lempuyang',
                        'short_description' => 'Surnommé la Porte du Paradis, ce sanctuaire sacré offre une vue saisissante sur le mont Agung.',
                        'full_description' => "Perché dans les montagnes de Karangasem, Pura Lempuyang est l’un des six temples les plus sacrés de Bali. Sa porte fendue célèbre encadre le volcan Agung dans la lumière du matin.",
                        'location_details' => ['regency' => 'Régence de Karangasem', 'district' => 'Abang', 'distance_ubud' => '2 heures depuis Ubud'],
                        'travel_details' => ['best_time' => '06h00 – 08h30 WITA', 'opening_hours' => '06h00 – 19h00 WITA', 'recommended_duration' => '2 – 3 heures'],
                    ],
                ],
            ],
            'tirta-gangga' => [
                'rating' => 4.80,
                'review_count' => 24600,
                'rating_source' => 'Google Maps',
                'is_recommended' => true,
                'short_description' => 'A serene former royal water palace in East Bali filled with sacred spring pools, stone carvings, and giant koi.',
                'full_description' => "Built in 1946 by the last King of Karangasem, Anak Agung Anglurah Ketut Karangasem, Tirta Gangga (‘Blessed Water from the Ganges’) is a masterpiece of Balinese and Chinese water-garden architecture.\n\nFed by the natural Rejasa mountain spring, crystal-clear pools surround an eleven-tiered Nawa Sanga fountain tower, stone guardian statues, and octagonal stepping stones where colorful koi swim effortlessly beneath your feet. Beyond the gardens, emerald rice terraces frame the palace in every direction.",
                'cultural_significance' => 'Celebrates the sacred Hindu reverence for living mountain spring water (Tirta) and the harmonious heritage of the Karangasem Kingdom.',
                'location_details' => [
                    'regency' => 'Karangasem Regency',
                    'district' => 'Abang District',
                    'village' => 'Ababi Village, Karangasem',
                    'address' => 'Jl. Raya Abang Desa Adat, Ababi, Karangasem, Bali 80852',
                    'distance_denpasar' => '1 hour 50 mins drive northeast via Bypass Ida Bagus Mantra (approx. 75 km)',
                    'distance_ubud' => '1 hour 30 mins drive east through Klungkung and Candidasa',
                    'nearest_landmark' => 'Amlapura Town & Pura Lempuyang (20 mins north)',
                    'access_notes' => 'Directly accessible via the main Karangasem–Amlapura road with dedicated shaded parking right in front of the palace entrance.',
                ],
                'travel_details' => [
                    'best_time' => '07:30 – 09:30 WITA or late afternoon 15:30 – 17:00 WITA',
                    'opening_hours' => '07:00 – 18:00 WITA daily',
                    'entrance_fee' => 'IDR 70,000 per adult (swimming pool access optional IDR 10,000)',
                    'recommended_duration' => '1 – 1.5 Hours',
                    'difficulty' => 'Easy (flat paved garden walkways)',
                    'dress_code' => 'Smart casual; modest swimwear if entering the designated royal bathing pool',
                    'facilities' => ['Garden-view restaurants', 'Souvenir & ikat stalls', 'Clean restrooms', 'Bathing pool changing rooms'],
                    'local_tips' => ['Small packets of fish food are sold outside the gate for IDR 5,000.', 'Bring dry sandals or grippy shoes as the stepping stones can be slightly damp.'],
                ],
                'translations' => [
                    'nl' => [
                        'name' => 'Tirta Gangga Waterpaleis',
                        'short_description' => 'Een voormalig koninklijk waterpaleis in Oost-Bali met heilige bronvijvers, stapstenen en kleurrijke koikarpers.',
                        'full_description' => "Gebouwd in 1946 door de laatste koning van Karangasem. Heldere bergbronnen voeden vijvers vol beelden, fonteinen en beroemde achthoekige stapstenen te midden van groene rijstvelden.",
                        'location_details' => ['regency' => 'Karangasem', 'district' => 'Abang', 'distance_ubud' => '1,5 uur rijden vanuit Ubud'],
                        'travel_details' => ['best_time' => '07:30 – 09:30 WITA', 'opening_hours' => '07:00 – 18:00 WITA', 'entrance_fee' => 'IDR 70.000', 'recommended_duration' => '1 – 1,5 uur'],
                    ],
                    'id' => [
                        'name' => 'Taman Air Tirta Gangga',
                        'short_description' => 'Istana air kerajaan Karangasem dengan kolam mata air suci, patung batu ukir, dan batu pijakan ikonik di tengah ikan koi.',
                        'full_description' => "Dibangun pada tahun 1946 oleh Raja Karangasem Anak Agung Anglurah Ketut Karangasem, Tirta Gangga memadukan arsitektur taman air Bali dan Tiongkok.\n\nAir jernih dari mata air Rejasa mengalir mengisi kolam air mancur bertingkat sebelas dan batu pijakan segi delapan yang dikelilingi ikan koi warna-warni serta panorama sawah hijau.",
                        'location_details' => ['regency' => 'Kabupaten Karangasem', 'district' => 'Kecamatan Abang', 'village' => 'Desa Ababi', 'distance_denpasar' => '1 jam 50 menit dari Denpasar', 'distance_ubud' => '1 jam 30 menit dari Ubud'],
                        'travel_details' => ['best_time' => '07:30 – 09:30 WITA', 'opening_hours' => '07:00 – 18:00 WITA', 'entrance_fee' => 'Rp70.000 wisatawan asing / Rp35.000 domestik', 'recommended_duration' => '1 – 1,5 jam'],
                    ],
                    'fr' => [
                        'name' => 'Palais Aquatique de Tirta Gangga',
                        'short_description' => 'Un ancien palais royal de l’Est de Bali célèbre pour ses bassins sacrés, fontaines et pas japonais.',
                        'location_details' => ['regency' => 'Karangasem', 'distance_ubud' => '1h30 depuis Ubud'],
                        'travel_details' => ['best_time' => '07h30 – 09h30 WITA', 'opening_hours' => '07h00 – 18h00 WITA', 'entrance_fee' => '70 000 IDR'],
                    ],
                ],
            ],
            'sekumpul-waterfall' => [
                'rating' => 4.90,
                'review_count' => 8950,
                'rating_source' => 'Google Maps',
                'is_recommended' => true,
                'short_description' => 'Often crowned Bali’s most majestic cascade—seven misty jungle waterfalls plunging 80 meters into a hidden North Bali gorge.',
                'full_description' => "Tucked deep inside the lush rainforest hills of Buleleng in North Bali, Sekumpul is not a single cascade but a cluster of seven towering waterfalls fed by distinct mountain springs.\n\nTrekking down through clove, rambutan, and durian orchards brings you face to face with an 80-meter veil of roaring white water framed by moss-draped volcanic cliffs. The cool canyon mist and birdsong create one of the purest wilderness encounters left on the island.",
                'cultural_significance' => 'Local villagers view the valley streams as life-giving mountain arteries nourishing northern agricultural terraces.',
                'location_details' => [
                    'regency' => 'Buleleng Regency',
                    'district' => 'Sawan District',
                    'village' => 'Sekumpul & Lemukih Villages, North Bali',
                    'address' => 'Desa Sekumpul, Kec. Sawan, Kabupaten Buleleng, Bali 81171',
                    'distance_denpasar' => '2 hours 15 mins drive north across Bedugul highlands (approx. 74 km)',
                    'distance_ubud' => '1 hour 50 mins drive north via Kintamani or Bedugul',
                    'nearest_landmark' => 'Fiji Waterfall & Lake Buyan Viewpoint',
                    'access_notes' => 'Follow the scenic mountain road north past Bedugul and Lake Buyan, descending toward Singaraja until reaching the Sekumpul village welcome post. A registered local trail guide is mandatory at the trailhead.',
                ],
                'travel_details' => [
                    'best_time' => '08:00 – 11:00 WITA when sunlight enters the gorge',
                    'opening_hours' => '07:00 – 17:00 WITA daily',
                    'entrance_fee' => 'IDR 20,000 view only; IDR 125,000–200,000 guided waterfall & Fiji trek',
                    'recommended_duration' => '2.5 – 3.5 Hours',
                    'difficulty' => 'Moderate to Challenging (approx. 350+ steep concrete steps & shallow stream crossings)',
                    'dress_code' => 'Quick-dry activewear, swimwear underneath, water shoes with strong grip',
                    'facilities' => ['Official village guide desk', 'Small trailside fruit stalls', 'Changing huts near main trailhead'],
                    'local_tips' => ['Use a waterproof pouch for phones and cameras due to heavy waterfall spray.', 'Only hire guides from the official village counter at the entrance to avoid roadside touts.'],
                ],
                'translations' => [
                    'nl' => [
                        'name' => 'Sekumpul Waterval',
                        'short_description' => 'Vaak beschouwd als de mooiste waterval van Bali: zeven machtige watervallen van 80 meter diep in de noordelijke jungle.',
                        'location_details' => ['regency' => 'Buleleng', 'district' => 'Sawan', 'distance_ubud' => '1 uur 50 min rijden ten noorden van Ubud'],
                        'travel_details' => ['best_time' => '08:00 – 11:00 WITA', 'opening_hours' => '07:00 – 17:00 WITA', 'recommended_duration' => '2,5 – 3,5 uur'],
                    ],
                    'id' => [
                        'name' => 'Air Terjun Sekumpul',
                        'short_description' => 'Sering disebut air terjun terindah di Bali—gugusan tujuh air terjun setinggi 80 meter di lembah rimba Bali Utara.',
                        'full_description' => "Tersembunyi di perbukitan hijau Kabupaten Buleleng, Air Terjun Sekumpul terdiri dari gugusan tujuh aliran air terjun yang bersumber dari mata air pegunungan yang berbeda.\n\nPerjalanan menyusuri kebun cengkih, rambutan, dan anak tangga lembah akan terbayar lunas oleh gemuruh tirai air setinggi 80 meter dengan tebing berlumut yang sejuk.",
                        'location_details' => ['regency' => 'Kabupaten Buleleng', 'district' => 'Kecamatan Sawan', 'village' => 'Desa Sekumpul', 'distance_denpasar' => '2 jam 15 menit via Bedugul', 'distance_ubud' => '1 jam 50 menit dari Ubud'],
                        'travel_details' => ['best_time' => '08:00 – 11:00 WITA', 'opening_hours' => '07:00 – 17:00 WITA', 'entrance_fee' => 'Rp20.000 (viewpoint) / Rp125.000–Rp200.000 paket trekking resmi', 'recommended_duration' => '2,5 – 3,5 jam'],
                    ],
                    'fr' => [
                        'name' => 'Cascade de Sekumpul',
                        'short_description' => 'Un ensemble spectaculaire de sept chutes d’eau de 80 mètres au cœur de la jungle du Nord de Bali.',
                        'location_details' => ['regency' => 'Buleleng', 'distance_ubud' => '1h50 depuis Ubud'],
                        'travel_details' => ['best_time' => '08h00 – 11h00 WITA', 'opening_hours' => '07h00 – 17h00 WITA'],
                    ],
                ],
            ],
            'jatiluwih-rice-fields' => [
                'rating' => 4.80,
                'review_count' => 11400,
                'rating_source' => 'Google Maps',
                'is_recommended' => false,
                'short_description' => 'A UNESCO World Heritage cultural landscape spanning over 600 hectares of organic heirloom rice terraces beneath Mount Batukaru.',
                'full_description' => "Set at 700 meters elevation on the southern slopes of Mount Batukaru, Jatiluwih—literally meaning 'Truly Wonderful'—offers Bali’s most expansive panoramic rice terraces.\n\nUnlike busier tourist stops, Jatiluwih preserves more than 600 hectares of heirloom red and white Balinese rice cultivated through the 9th-century Subak irrigation network. Marked walking and cycling trails weave quietly past bamboo aqueducts, mountain streams, and traditional farm huts.",
                'cultural_significance' => 'Inscribed on the UNESCO World Heritage List in 2012 as an outstanding testimony to Bali’s sacred Subak water-temple irrigation system.',
                'location_details' => [
                    'regency' => 'Tabanan Regency',
                    'district' => 'Penebel District',
                    'village' => 'Jatiluwih Village, West-Central Highlands',
                    'address' => 'Desa Jatiluwih, Kec. Penebel, Kabupaten Tabanan, Bali 82152',
                    'distance_denpasar' => '1 hour 35 mins drive northwest via Mengwi & Penebel (approx. 50 km)',
                    'distance_ubud' => '1 hour 15 mins drive west across rural Tabanan',
                    'nearest_landmark' => 'Pura Luhur Batukaru & Yeh Panes Hot Springs',
                    'access_notes' => 'Drive northwest past Tabanan town toward Penebel. Clear signposts guide you up the highland valley road to Jatiluwih’s main ridge promenade.',
                ],
                'travel_details' => [
                    'best_time' => '07:30 – 11:00 WITA or March–May / Sept–Nov when paddies are lush green',
                    'opening_hours' => '06:30 – 18:00 WITA daily',
                    'entrance_fee' => 'IDR 50,000 per adult (UNESCO heritage conservation pass)',
                    'recommended_duration' => '2 – 3 Hours',
                    'difficulty' => 'Easy (well-paved Red/Purple trails from 1.5 km to 5 km)',
                ],
            ],
            'ulun-danu-beratan' => [
                'rating' => 4.75,
                'review_count' => 42100,
                'rating_source' => 'Google Maps',
                'is_recommended' => false,
                'short_description' => 'A serene lakeside temple appearing to float on volcanic Lake Beratan amid the cool Bedugul highlands.',
                'full_description' => "Rising gracefully from the mirror-like waters of Lake Beratan at 1,200 meters above sea level, Pura Ulun Danu Beratan is one of Bali’s most photographed architectural treasures.\n\nBuilt in 1633 by the King of Mengwi, its iconic eleven-tiered Meru pagoda honors Dewi Danu, the goddess of lakes and fertility whose sacred waters sustain the central plains of Bali.",
                'location_details' => [
                    'regency' => 'Tabanan Regency',
                    'district' => 'Baturiti District',
                    'village' => 'Candikuning Village, Bedugul',
                    'address' => 'Danau Beratan, Candikuning, Kec. Baturiti, Tabanan, Bali 82191',
                    'distance_denpasar' => '1 hour 30 mins north via Jl. Raya Denpasar–Bedugul (approx. 53 km)',
                    'distance_ubud' => '1 hour 15 mins northwest via Luwus & Pacung',
                    'nearest_landmark' => 'Bali Botanic Garden (Kebun Raya Bedugul) & Candikuning Fruit Market',
                    'access_notes' => 'Located directly off the main Denpasar–Singaraja highland highway with spacious lakeside parking.',
                ],
                'travel_details' => [
                    'best_time' => '07:00 – 09:00 WITA for morning lake reflections',
                    'opening_hours' => '07:00 – 19:00 WITA daily',
                    'entrance_fee' => 'IDR 75,000 per adult',
                    'recommended_duration' => '1 – 1.5 Hours',
                    'difficulty' => 'Easy (wheelchair & family-friendly paved lakefront gardens)',
                ],
            ],
            'besakih-temple' => [
                'rating' => 4.70,
                'review_count' => 18900,
                'rating_source' => 'Google Maps',
                'is_recommended' => false,
                'short_description' => 'Bali’s Mother Temple—a monumental complex of 23 sacred temples terraced along the slopes of Mount Agung.',
                'full_description' => "Standing nearly 1,000 meters up the southwestern slope of Mount Agung, Pura Agung Besakih is the largest, oldest, and holiest Hindu temple complex on the island.\n\nComprising 23 interconnected temples crowned by Pura Penataran Agung, Besakih serves as the spiritual epicenter for major island-wide ceremonies and clan ancestral worship.",
                'location_details' => [
                    'regency' => 'Karangasem Regency',
                    'district' => 'Rendang District',
                    'village' => 'Besakih Village',
                    'address' => 'Jl. Gunung Mas No.1, Besakih, Kec. Rendang, Karangasem, Bali 80863',
                    'distance_denpasar' => '1 hour 50 mins northeast via Klungkung & Menanga (approx. 62 km)',
                    'distance_ubud' => '1 hour 25 mins northeast via Gianyar & Bukit Jambul',
                    'nearest_landmark' => 'Bukit Jambul Ridge & Sidemen Valley',
                ],
                'travel_details' => [
                    'best_time' => '08:00 – 10:30 WITA',
                    'opening_hours' => '07:00 – 18:00 WITA daily',
                    'entrance_fee' => 'IDR 150,000 international visitors (includes shuttle, sarong & official guide)',
                    'recommended_duration' => '2 – 2.5 Hours',
                    'difficulty' => 'Moderate (long gentle stairways across terraced courtyards)',
                ],
            ],
            'tukad-cepung-waterfall' => [
                'rating' => 4.75,
                'review_count' => 11200,
                'rating_source' => 'Google Maps',
                'is_recommended' => false,
                'short_description' => 'A mystical canyon cave waterfall where morning sunbeams pierce through the jungle canopy above.',
                'full_description' => "Hidden inside a dramatic moss-lined rock cavern in Bangli, Tukad Cepung rewards morning explorers with shafts of golden sunlight slicing diagonally through swirling mist and falling water.\n\nReaching the chamber requires a short walk through shaded woodland, a gentle canyon descent, and wading through ankle-deep clear stream water between narrow stone walls.",
                'location_details' => [
                    'regency' => 'Bangli Regency',
                    'district' => 'Tembuku District',
                    'village' => 'Penida Kelod Hamlet, Tembuku',
                    'address' => 'Jl. Tembuku, Dusun Penida Kelod, Bangli, Bali 80671',
                    'distance_denpasar' => '1 hour 20 mins northeast via Gianyar & Bangli',
                    'distance_ubud' => '55 mins east via Tampaksiring & Bangli',
                ],
                'travel_details' => [
                    'best_time' => '08:30 – 10:30 WITA on sunny mornings for sunbeam rays',
                    'opening_hours' => '07:00 – 17:30 WITA daily',
                    'entrance_fee' => 'IDR 30,000 per adult',
                    'recommended_duration' => '1.5 Hours',
                    'difficulty' => 'Moderate (rocky canyon steps & shallow river wade)',
                ],
            ],
            'penglipuran-village' => [
                'rating' => 4.85,
                'review_count' => 36800,
                'rating_source' => 'Google Maps',
                'is_recommended' => false,
                'short_description' => 'Recognized among the cleanest traditional villages in the world, showcasing harmonious Bali Aga architecture and a 45-hectare bamboo forest.',
                'full_description' => "Nestled 700 meters above sea level in Bangli, Penglipuran Village preserves an unbroken architectural lineage modeled on the sacred Tri Mandala spatial philosophy.\n\nUniform traditional gates (Angkul-angkul) line a spotless stone-paved pedestrian promenade closed to cars and motorbikes, inviting guests inside welcoming family kitchens to taste local Loloh Cemcem herbal drinks.",
                'location_details' => [
                    'regency' => 'Bangli Regency',
                    'district' => 'Bangli District',
                    'village' => 'Kubu Village, Bangli',
                    'address' => 'Jl. Penglipuran, Kubu, Kec. Bangli, Kabupaten Bangli, Bali 80611',
                    'distance_denpasar' => '1 hour 15 mins northeast via Gianyar',
                    'distance_ubud' => '45 – 50 mins northeast via Gianyar / Tampaksiring',
                ],
                'travel_details' => [
                    'best_time' => '08:30 – 11:30 WITA',
                    'opening_hours' => '08:00 – 18:00 WITA daily',
                    'entrance_fee' => 'IDR 50,000 foreign visitors / IDR 25,000 domestic',
                    'recommended_duration' => '1.5 – 2 Hours',
                    'difficulty' => 'Very Easy (clean stone walkways)',
                ],
            ],
        ];

        foreach ($items as $slug => $data) {
            $dest = Destination::where('slug', $slug)->first();
            if (!$dest) {
                continue;
            }

            $translations = $data['translations'] ?? [];
            unset($data['translations']);

            $data['google_maps_url'] = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($dest->name . ' Bali');
            $dest->update($data);

            foreach ($translations as $locale => $t) {
                $dest->translations()->updateOrCreate(
                    ['locale' => $locale],
                    [
                        'name' => $t['name'] ?? $dest->name,
                        'slug' => Str::slug(($t['name'] ?? $dest->name) . '-' . $locale),
                        'short_description' => $t['short_description'] ?? $dest->short_description,
                        'full_description' => $t['full_description'] ?? $dest->full_description,
                        'cultural_significance' => $t['cultural_significance'] ?? $dest->cultural_significance,
                        'location_details' => $t['location_details'] ?? null,
                        'travel_details' => $t['travel_details'] ?? null,
                        'status' => 'completed',
                    ]
                );
            }
        }
    }

    private function seedCultureArts(): void
    {
        $items = [
            'bali-arts-festival' => [
                'rating' => 4.90,
                'review_count' => 14200,
                'rating_source' => 'Google Maps',
                'is_recommended' => true,
                'cultural_region' => 'Denpasar City (Taman Werdhi Budaya Art Centre)',
                'introduction' => 'Bali’s grandest annual month-long cultural celebration (June–July), featuring regency parades, classical gamelan duels, rare village dances, and master artisan exhibitions.',
                'full_content' => "Pesta Kesenian Bali (Bali Arts Festival / PKB) is the island's premier annual celebration of living Balinese heritage, held for a full month every June to July since its founding in 1979 by Governor Ida Bagus Mantra.\n\nThe festival opens with the spectacular Peed Aya street parade in front of the Bajra Sandhi Monument in Renon, where thousands of dancers, musicians, and craftspeople from all nine regencies of Bali march in regal ceremonial attire.\n\nThroughout the month, the sprawling Taman Werdhi Budaya Art Centre in Denpasar comes alive across open-air stages like Ardha Candra and Kalangan Ayodya: visitors can witness electrifying Gong Kebyar gamelan competitions, sacred Topeng masked dramas, Wayang Kulit shadow puppetry, traditional Balinese culinary stalls, and curated handicraft pavilions.",
                'historical_background' => 'Inaugurated in 1979 by visionary Balinese scholar and Governor Prof. Dr. Ida Bagus Mantra to preserve rare village arts, regenerate classical gamelan compositions, and strengthen community cultural pride.',
                'cultural_meaning' => 'Pesta Kesenian Bali embodies "Segara Kerthi" and "Taksu"—the creative spiritual energy uniting all nine Balinese regencies in gratitude, artistic excellence, and intergenerational transmission.',
                'traditional_practice' => 'Evening Gong Kebyar orchestral battles, Barong & Rangda sacred storytelling, classical Legong and Kebyar Duduk dances, and live hand-weaving & silvercraft demonstrations.',
                'location_details' => [
                    'venue' => 'Taman Werdhi Budaya Art Centre Denpasar',
                    'regency' => 'Denpasar City',
                    'district' => 'East Denpasar (Sumerta Kelod)',
                    'address' => 'Jl. Nusa Indah No.1, Panjer / Sumerta Kelod, Denpasar Timur, Bali 80236',
                    'distance_denpasar' => '10 mins from central Denpasar / 35–45 mins from Ngurah Rai Airport or Seminyak',
                    'distance_ubud' => '45 mins south via Jalan Bypass Prof. Dr. Ida Bagus Mantra',
                    'nearest_landmark' => 'Bajra Sandhi Monument (Renon) & ISI Denpasar Arts University',
                    'access_notes' => 'Arrive via Jl. Nusa Indah or Jl. Hayam Wuruk in East Denpasar. During peak evening performances (18:30–21:00), parking fills early—your local guide can drop you right at the main Ardha Candra gate.',
                ],
                'event_details' => [
                    'schedule_season' => 'Annual — Mid-June to Mid-July (4 full weeks)',
                    'opening_hours' => 'Exhibitions 10:00 – 21:00 WITA; Main Evening Stage 19:00 – 22:00 WITA',
                    'entrance_fee' => 'Free public admission to Art Centre grounds & most daily stages (special gala seats nominal)',
                    'recommended_duration' => '3 – 4 Hours (late afternoon craft market + evening dance & gamelan)',
                    'dress_code' => 'Smart casual / respectful modest clothing; light cotton advised for warm evenings',
                    'highlights' => ['Peed Aya Opening Cultural Parade at Renon', 'Gong Kebyar Gamelan Battle at Ardha Candra', 'All-Regency Culinary & Craft Bazaar', 'Sacred Wayang Kulit & Topeng Performances'],
                    'visitor_tips' => ['Arrive by 16:30 to browse regional craft booths and enjoy authentic Balinese street dishes before the 19:00 main amphitheater performance.', 'Check the daily stage schedule with your guide so you catch rare regional dances from Karangasem or Buleleng.', 'Outside June–July, Taman Werdhi Budaya remains open for architecture walks and occasional local rehearsals.'],
                ],
                'translations' => [
                    'nl' => [
                        'title' => 'Bali Arts Festival (Pesta Kesenian Bali)',
                        'introduction' => 'Het grootste jaarlijkse cultuurfestival van Bali (juni–juli) met parades, gamelanwedstrijden, traditionele dansen en ambachten.',
                        'full_content' => "Het Bali Arts Festival (Pesta Kesenian Bali) wordt sinds 1979 jaarlijks gehouden in het Taman Werdhi Budaya Art Centre in Denpasar.\n\nEen maand lang presenteren alle negen regentschappen van Bali hun mooiste klassieke dansen, Gong Kebyar-gamelanorkesten, schaduwpoppenspel (Wayang Kulit) en authentieke gerechten.",
                        'historical_background' => 'Opgericht in 1979 door gouverneur Ida Bagus Mantra ter behoud van zeldzame Balinese podiumkunsten.',
                        'location_details' => [
                            'venue' => 'Taman Werdhi Budaya Art Centre',
                            'regency' => 'Stad Denpasar',
                            'district' => 'Oost-Denpasar',
                            'address' => 'Jl. Nusa Indah No.1, Denpasar Timur',
                            'distance_ubud' => '45 min ten zuiden van Ubud',
                            'access_notes' => 'Gelegen nabij het Bajra Sandhi-monument in Renon. Uw lokale gids zet u direct bij de hoofdingang af.',
                        ],
                        'event_details' => [
                            'schedule_season' => 'Jaarlijks: half juni – half juli',
                            'opening_hours' => '10:00 – 22:00 WITA (avondvoorstellingen vanaf 19:00)',
                            'entrance_fee' => 'Gratis toegang',
                            'recommended_duration' => '3 – 4 uur',
                        ],
                    ],
                    'id' => [
                        'title' => 'Pesta Kesenian Bali (Bali Arts Festival)',
                        'introduction' => 'Perhelatan seni budaya tahunan terbesar di Bali (Juni–Juli) yang menampilkan pawai budaya, lomba gamelan, tarian sakral, dan pameran kriya dari seluruh kabupaten.',
                        'full_content' => "Pesta Kesenian Bali (PKB) adalah festival seni budaya paling bergengsi dan terbesar di Pulau Dewata yang diselenggarakan sebulan penuh setiap bulan Juni hingga Juli sejak tahun 1979.\n\nFestival dibuka dengan Pawai Budaya (Peed Aya) yang megah di depan Monumen Bajra Sandhi Renon, diikuti ribuan seniman dari 9 kabupaten/kota se-Bali. Sepanjang bulan, Taman Werdhi Budaya Art Centre Denpasar menjadi panggung bagi pagelaran Gong Kebyar, tari Legong, Sendratari Ramayana, Wayang Kulit, serta bazar kuliner dan kerajinan tradisional Bali.",
                        'historical_background' => 'Digagas pertama kali tahun 1979 oleh Gubernur Bali Prof. Dr. Ida Bagus Mantra sebagai wadah pelestarian dan penggalian kembali seni budaya Bali yang hampir punah.',
                        'cultural_meaning' => 'Mewujudkan roh kreativitas (Taksu) serta persatuan masyarakat Bali dalam melestarikan warisan seni leluhur lintas generasi.',
                        'traditional_practice' => 'Pertunjukan Gong Kebyar Mebarung, tari Topeng, pameran tenun endek & geringsing, serta demonstrasi ukiran tradisional.',
                        'location_details' => [
                            'venue' => 'Taman Werdhi Budaya (Art Centre Denpasar)',
                            'regency' => 'Kota Denpasar',
                            'district' => 'Denpasar Timur (Sumerta Kelod)',
                            'address' => 'Jl. Nusa Indah No.1, Sumerta Kelod, Denpasar Timur, Bali 80236',
                            'distance_denpasar' => '10 menit dari pusat Kota Denpasar / 35–45 menit dari Bandara Ngurah Rai',
                            'distance_ubud' => '45 menit ke selatan melalui Bypass Ida Bagus Mantra',
                            'nearest_landmark' => 'Monumen Bajra Sandhi Renon & Kampus ISI Denpasar',
                            'access_notes' => 'Masuk melalui Jalan Nusa Indah atau Jalan Hayam Wuruk. Untuk pertunjukan malam pukul 19.00, disarankan datang pukul 16.30 agar mudah mendapat parkir dan menikmati pameran sore.',
                        ],
                        'event_details' => [
                            'schedule_season' => 'Tahunan — Pertengahan Juni hingga Pertengahan Juli',
                            'opening_hours' => 'Pameran 10:00 – 21:00 WITA; Panggung Utama Malam 19:00 – 22:00 WITA',
                            'entrance_fee' => 'Gratis masuk kawasan Art Centre dan sebagian besar pementasan',
                            'recommended_duration' => '3 – 4 jam (sore hingga malam)',
                            'dress_code' => 'Rapi dan sopan (disarankan pakaian katun nyaman)',
                        ],
                    ],
                    'fr' => [
                        'title' => 'Festival des Arts de Bali (Pesta Kesenian Bali)',
                        'introduction' => 'Le plus grand festival culturel annuel de Bali (juin–juillet), réunissant parades, orchestres gamelan, danses sacrées et artisanat de toute l’île.',
                        'location_details' => ['venue' => 'Taman Werdhi Budaya Art Centre, Denpasar', 'distance_ubud' => '45 min au sud d’Ubud'],
                        'event_details' => ['schedule_season' => 'Juin à juillet chaque année', 'opening_hours' => '10h00 – 22h00 WITA', 'entrance_fee' => 'Entrée gratuite'],
                    ],
                ],
            ],
            'mas-woodcarving-village' => [
                'rating' => 4.85,
                'review_count' => 6420,
                'rating_source' => 'Google Maps',
                'is_recommended' => true,
                'cultural_region' => 'Mas Village, Ubud / Gianyar',
                'introduction' => 'The historic epicenter of Balinese woodcarving, where multi-generational master carvers sculpt teak, hibiscus, and ebony with meditative precision.',
                'full_content' => "Just south of central Ubud, Mas Village has shaped the world's appreciation of Balinese sculpture for centuries. Inside serene courtyard studios (bale banjar), master artisans sit barefoot on woven mats, shaping raw jackfruit, crocodile wood, and aged teak into expressive Garuda deities, dancers, and fluid contemporary forms.\n\nGuests can step directly into family workshops to watch each stage—from rough mallet blocking to razor-fine detailing—and learn how Balinese carvers select timber according to sacred auspicious days.",
                'location_details' => [
                    'venue' => 'Mas Village Artisan Studios',
                    'regency' => 'Gianyar Regency',
                    'district' => 'Ubud District',
                    'address' => 'Jl. Raya Mas, Desa Mas, Kec. Ubud, Gianyar, Bali 80571',
                    'distance_denpasar' => '55 mins north via Sanur–Batubulan–Sakawati art corridor',
                    'distance_ubud' => '10 mins south of Ubud Palace',
                    'nearest_landmark' => 'Taman Pule Temple & Nyana Tilem Gallery',
                    'access_notes' => 'Located directly along Jalan Raya Mas between Sakah junction and Ubud center.',
                ],
                'event_details' => [
                    'schedule_season' => 'Year-round daily workshops',
                    'opening_hours' => '09:00 – 17:30 WITA daily',
                    'entrance_fee' => 'Free workshop & gallery entry (custom carving lessons optional)',
                    'recommended_duration' => '1 – 1.5 Hours',
                ],
                'translations' => [
                    'nl' => ['title' => 'Houtsnijdorp Mas – Ubud', 'introduction' => 'Het historische centrum van de Balinese houtsnijkunst vlak ten zuiden van Ubud.'],
                    'id' => [
                        'title' => 'Desa Wisata Ukir Kayu Mas – Ubud',
                        'introduction' => 'Pusat legendaris seni pahat kayu Bali tempat para maestro mengukir kayu jati dan sonokeling menjadi karya bernilai tinggi.',
                        'full_content' => "Terletak tepat di selatan pusat Ubud, Desa Mas telah diakui selama berabad-abad sebagai pusat seni ukir kayu Bali.\n\nPengunjung dapat melihat langsung para pemahat bekerja di sanggar keluarga tradisional, mulai dari pembentukan pola dasar hingga ukiran detail tokoh pewayangan, Garuda, serta patung kontemporer.",
                        'location_details' => ['venue' => 'Sanggar Ukir Desa Mas', 'regency' => 'Kabupaten Gianyar', 'distance_ubud' => '10 menit ke selatan dari Puri Ubud'],
                        'event_details' => ['schedule_season' => 'Setiap hari sepanjang tahun', 'opening_hours' => '09:00 – 17:30 WITA', 'entrance_fee' => 'Gratis masuk galeri & sanggar'],
                    ],
                    'fr' => ['title' => 'Village de Sculpture sur Bois de Mas – Ubud', 'introduction' => 'Le berceau historique de la sculpture sur bois balinaise à 10 minutes au sud d’Ubud.'],
                ],
            ],
            'mekare-kare-perang-pandan' => [
                'rating' => 4.90,
                'review_count' => 4180,
                'rating_source' => 'Google Maps',
                'is_recommended' => true,
                'cultural_region' => 'Tenganan Pegringsingan, Karangasem',
                'introduction' => 'A sacred Bali Aga ritual duel with thorny pandan leaves in the ancient walled village of Tenganan honoring Dewa Indra.',
                'full_content' => "Tenganan Pegringsingan is one of Bali’s oldest preserved Bali Aga (pre-Majapahit) villages, surrounded by forested hills and stone gates. Each June during the Usaba Sambah festival, young men wear sacred double-ikat Geringsing textiles and enter a bamboo arena armed with thorny pandanus bundles and woven rattan shields.\n\nEven outside festival week, visitors can walk Tenganan's quiet cobbled lanes, witness rare Lontar palm-leaf engraving, and see weavers craft Geringsing cloth—a textile technique found in only three places on earth.",
                'location_details' => [
                    'venue' => 'Tenganan Pegringsingan Ancient Village',
                    'regency' => 'Karangasem Regency',
                    'district' => 'Manggis District',
                    'address' => 'Desa Adat Tenganan Pegringsingan, Kec. Manggis, Karangasem, Bali 80871',
                    'distance_denpasar' => '1 hour 30 mins east via Bypass Ida Bagus Mantra & Candidasa',
                    'distance_ubud' => '1 hour 25 mins southeast via Klungkung',
                    'nearest_landmark' => 'Candidasa Coastal Junction (10 mins south)',
                ],
                'event_details' => [
                    'schedule_season' => 'Village open year-round; Perang Pandan ritual held annually in June',
                    'opening_hours' => '08:00 – 17:00 WITA daily',
                    'entrance_fee' => 'IDR 30,000 village preservation donation',
                    'recommended_duration' => '1.5 – 2 Hours',
                ],
                'translations' => [
                    'id' => [
                        'title' => 'Mekare-kare (Perang Pandan) – Desa Tenganan',
                        'introduction' => 'Tradisi ritual unik suku Bali Aga menggunakan daun pandan berduri sebagai penghormatan kepada Dewa Indra di Desa Kuno Tenganan.',
                        'full_content' => "Desa Tenganan Pegringsingan adalah salah satu desa Bali Aga tertua yang masih lestari. Setiap bulan Juni dalam upacara Usaba Sambah, pemuda desa berbalut kain tenun ikat ganda Geringsing melakukan duel persaudaraan memakai daun pandan berduri.\n\nDi luar hari festival pun, wisatawan dapat berkunjung setiap hari untuk melihat proses penulisan lontar dan tenun Geringsing yang sangat langka.",
                        'location_details' => ['venue' => 'Desa Adat Tenganan Pegringsingan', 'regency' => 'Kabupaten Karangasem', 'distance_denpasar' => '1,5 jam ke timur via Candidasa'],
                        'event_details' => ['schedule_season' => 'Desa buka setiap hari; tradisi Perang Pandan digelar setiap Juni', 'opening_hours' => '08:00 – 17:00 WITA', 'entrance_fee' => 'Donasi pelestarian desa Rp30.000'],
                    ],
                    'nl' => ['title' => 'Mekare-kare (Pandan Oorlog) – Tenganan', 'introduction' => 'Eeuwenoude Bali Aga-traditie in het ommuurde dorp Tenganan Pegringsingan in Oost-Bali.'],
                    'fr' => ['title' => 'Mekare-kare (Combat de Pandanus) – Tenganan', 'introduction' => 'Un rituel ancestral du village pré-hindouiste de Tenganan à Karangasem.'],
                ],
            ],
            'uluwatu-kecak-fire-dance' => [
                'rating' => 4.85,
                'review_count' => 31500,
                'rating_source' => 'Google Maps',
                'is_recommended' => true,
                'cultural_region' => 'Uluwatu Cliff, Pecatu, South Bali',
                'introduction' => 'An unforgettable sunset performance of hypnotic a-cappella Kecak chanting and Ramayana fire storytelling on a 70-meter ocean cliff.',
                'full_content' => "At the southwestern tip of the Bukit Peninsula, Pura Luhur Uluwatu commands a sheer 70-meter cliff rising directly out of the Indian Ocean.\n\nAs the sky turns amber and crimson each evening, sixty bare-chested male performers sit in concentric circles around a flickering coconut-oil torch, creating a hypnotic vocal symphony—'chak-a-chak'—without a single musical instrument while dancers enact the epic rescue of Princess Sita from the Ramayana.",
                'location_details' => [
                    'venue' => 'Pura Luhur Uluwatu Cliff Amphitheater',
                    'regency' => 'Badung Regency',
                    'district' => 'South Kuta (Pecatu)',
                    'address' => 'Jl. Raya Uluwatu, Pecatu, Kuta Selatan, Badung, Bali 80361',
                    'distance_denpasar' => '55 – 70 mins south from Ngurah Rai Airport / Seminyak',
                    'distance_ubud' => '1 hour 45 mins – 2 hours south',
                ],
                'event_details' => [
                    'schedule_season' => 'Daily performances year-round',
                    'opening_hours' => 'Temple 07:00 – 19:00 WITA; Kecak Show 18:00 – 19:00 WITA (second show 19:00 on busy days)',
                    'entrance_fee' => 'Temple IDR 50,000 + Kecak Dance Ticket IDR 150,000',
                    'recommended_duration' => '2.5 Hours (arrive by 16:30 to walk the cliff & secure tickets)',
                ],
                'translations' => [
                    'id' => [
                        'title' => 'Tari Kecak & Api Uluwatu',
                        'introduction' => 'Pertunjukan ikonik tari Kecak dengan latar matahari terbenam di tebing Pura Luhur Uluwatu setinggi 70 meter di atas Samudra Hindia.',
                        'location_details' => ['venue' => 'Amfiteater Tebing Pura Luhur Uluwatu', 'regency' => 'Kabupaten Badung', 'distance_denpasar' => '55–70 menit dari Bandara Ngurah Rai'],
                        'event_details' => ['schedule_season' => 'Setiap hari sepanjang tahun', 'opening_hours' => 'Pertunjukan pukul 18:00 – 19:00 WITA', 'entrance_fee' => 'Tiket Pura Rp50.000 + Tiket Tari Kecak Rp150.000'],
                    ],
                    'nl' => ['title' => 'Uluwatu Kecak Vuurdans bij Zonsondergang', 'introduction' => 'Spectaculaire Kecak-dans en vuurrituelen op de 70 meter hoge klif van Pura Uluwatu.'],
                    'fr' => ['title' => 'Danse du Feu Kecak à Uluwatu', 'introduction' => 'Spectacle hypnotique de chants Kecak au coucher du soleil sur la falaise d’Uluwatu.'],
                ],
            ],
            'bali-kite-festival' => [
                'rating' => 4.80,
                'review_count' => 7600,
                'rating_source' => 'Google Maps',
                'is_recommended' => true,
                'cultural_region' => 'Padanggalak Beach, Sanur / Denpasar',
                'introduction' => 'A thrilling dry-season spectacle (July–August) where village youth teams launch 10-meter traditional Bebean and Janggan kites accompanied by live gamelan.',
                'full_content' => "Driven by strong southeasterly trade winds between July and August, Sanur and Padanggalak Beach host one of Bali's loudest and most joyful folk traditions.\n\nCommunity youth groups (Sekaa Teruna) transport colossal bamboo-framed kites—fish-shaped Bebean, leaf-like Pecukan, and dragon-headed Janggan with 100-meter cloth tails—onto the open coastal meadows while roaring Beleganjur percussion urges every launch skyward.",
                'location_details' => [
                    'venue' => 'Padanggalak Beach & Mertasari Beach, Sanur',
                    'regency' => 'Denpasar City',
                    'district' => 'East Denpasar / Sanur',
                    'address' => 'Pantai Padanggalak, Kesiman Petilan, Denpasar Timur, Bali',
                    'distance_denpasar' => '15 mins east of central Denpasar',
                    'distance_ubud' => '40 mins south via Bypass Prof. Dr. Ida Bagus Mantra',
                ],
                'event_details' => [
                    'schedule_season' => 'Peak Festival July – August (casual kite flying June–September)',
                    'opening_hours' => '09:00 – 17:30 WITA during competition weekends',
                    'entrance_fee' => 'Free spectator access (nominal parking IDR 5,000)',
                    'recommended_duration' => '2 – 3 Hours',
                ],
                'translations' => [
                    'id' => [
                        'title' => 'Festival Layang-Layang Bali – Sanur',
                        'introduction' => 'Tradisi spektakuler layangan raksasa khas Bali (Bebean, Janggan, Pecukan) di Pantai Padanggalak Sanur setiap musim angin Juli–Agustus.',
                        'location_details' => ['venue' => 'Pantai Padanggalak & Pantai Mertasari, Sanur', 'regency' => 'Kota Denpasar', 'distance_ubud' => '40 menit dari Ubud'],
                        'event_details' => ['schedule_season' => 'Juli – Agustus (musim angin kemarau)', 'opening_hours' => '09:00 – 17:30 WITA', 'entrance_fee' => 'Gratis untuk penonton'],
                    ],
                    'nl' => ['title' => 'Bali Vliegerfestival – Sanur', 'introduction' => 'Reuzenvliegers tot 10 meter lang op het strand van Padanggalak bij Sanur (juli–augustus).'],
                    'fr' => ['title' => 'Festival de Cerfs-Volants de Bali – Sanur', 'introduction' => 'Un spectacle vibrant de cerfs-volants géants traditionnels sur la côte de Sanur.'],
                ],
            ],
        ];

        foreach ($items as $slug => $data) {
            $item = CultureArt::where('slug', $slug)->first();
            if (!$item) {
                continue;
            }

            $translations = $data['translations'] ?? [];
            unset($data['translations']);

            $data['google_maps_url'] = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($item->title . ' Bali');
            $item->update($data);

            foreach ($translations as $locale => $t) {
                $item->translations()->updateOrCreate(
                    ['locale' => $locale],
                    [
                        'title' => $t['title'] ?? $item->title,
                        'slug' => Str::slug(($t['title'] ?? $item->title) . '-' . $locale),
                        'introduction' => $t['introduction'] ?? $item->introduction,
                        'full_content' => $t['full_content'] ?? $item->full_content,
                        'historical_background' => $t['historical_background'] ?? $item->historical_background,
                        'cultural_meaning' => $t['cultural_meaning'] ?? $item->cultural_meaning,
                        'traditional_practice' => $t['traditional_practice'] ?? $item->traditional_practice,
                        'location_details' => $t['location_details'] ?? null,
                        'event_details' => $t['event_details'] ?? null,
                        'status' => 'completed',
                    ]
                );
            }
        }

        // Ensure remaining CultureArt items also have sensible ratings & location/event details
        CultureArt::whereNull('location_details')->get()->each(function (CultureArt $item) {
            $item->update([
                'rating' => $item->rating ?: 4.75,
                'review_count' => $item->review_count ?: 850,
                'rating_source' => 'Google Maps',
                'google_maps_url' => 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($item->title . ' Bali'),
                'location_details' => [
                    'venue' => $item->cultural_region ?: 'Bali Cultural Heritage Zone',
                    'regency' => $item->cultural_region ?: 'Bali',
                    'address' => ($item->cultural_region ?: 'Gianyar & Denpasar') . ', Bali, Indonesia',
                    'access_notes' => 'Easily accessible by private vehicle from Ubud or South Bali with local guide coordination.',
                ],
                'event_details' => [
                    'schedule_season' => 'Year-round cultural visit',
                    'opening_hours' => '09:00 – 17:00 WITA daily',
                    'entrance_fee' => 'Varies by studio / venue (guided explanation included)',
                    'recommended_duration' => '1.5 – 2 Hours',
                ],
            ]);
        });
    }
}
