<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\EquipmentItem;
use App\Models\RentalRequest;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@netrent.test'],
            [
                'name' => 'Адміністратор NetRent',
                'password' => Hash::make('Admin12345!'),
                'role' => 'admin',
            ]
        );

        $user1 = User::updateOrCreate(
            ['email' => 'oleksandr@netrent.test'],
            [
                'name' => 'Олександр Коваленко',
                'password' => Hash::make('User12345!'),
                'role' => 'user',
            ]
        );

        $user2 = User::updateOrCreate(
            ['email' => 'irina@netrent.test'],
            [
                'name' => 'Ірина Мельник',
                'password' => Hash::make('User12345!'),
                'role' => 'user',
            ]
        );

        $user3 = User::updateOrCreate(
            ['email' => 'taras@netrent.test'],
            [
                'name' => 'Тарас Бондар',
                'password' => Hash::make('User12345!'),
                'role' => 'user',
            ]
        );

        $categoriesData = [
            [
                'name' => 'Маршрутизатори',
                'slug' => 'marshrutizatory',
                'description' => 'Провідні та гібридні роутери для офісів, івентів і резервування каналів зв’язку.',
            ],
            [
                'name' => 'Точки доступу',
                'slug' => 'tochky-dostupu',
                'description' => 'Бездротові точки доступу Wi-Fi 6 / Wi-Fi 6E для високої щільності підключень.',
            ],
            [
                'name' => 'Комутатори',
                'slug' => 'komutatory',
                'description' => 'Керовані гігабітні та PoE+ комутатори для локальних мереж і камер/точок доступу.',
            ],
            [
                'name' => 'Модеми та 4G/5G шлюзи',
                'slug' => 'modemy-ta-4g-5g-shlyuzy',
                'description' => 'Мобільні шлюзи та модеми для виїзних локацій, об’єктів без оптики та резервування.',
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = Category::updateOrCreate(
                ['slug' => $cat['slug']],
                [
                    'name' => $cat['name'],
                    'description' => $cat['description'],
                ]
            );
        }

        $now = now();

        $equipmentData = [
            [
                'category' => 'marshrutizatory',
                'title' => 'MikroTik hEX S (RB760iGS)',
                'slug' => 'mikrotik-hex-s',
                'description' => 'Компактний 5-портовий Gigabit Ethernet маршрутизатор із SFP-слотом та USB-портом для стабільної маршрутизації й VPN-тунелів.',
                'capacity' => 2,
                'rental_price' => 250.00,
                'is_purchasable' => true,
                'purchase_price' => 2650.00,
                'stock_quantity' => 5,
                'is_installable' => true,
                'installation_price' => 800.00,
                'starts_at' => $now->copy()->addDays(3)->setTime(10, 0),
                'ends_at' => $now->copy()->addDays(10)->setTime(18, 0),
                'status' => 'published',
            ],
            [
                'category' => 'tochky-dostupu',
                'title' => 'Ubiquiti UniFi U6 Pro',
                'slug' => 'ubiquiti-unifi-u6-pro',
                'description' => 'Дводіапазонна точка доступу Wi-Fi 6 (802.11ax) з підтримкою 4x4 MIMO та живленням PoE 802.3at для заходів і офісів.',
                'capacity' => 4,
                'rental_price' => 350.00,
                'is_purchasable' => true,
                'purchase_price' => 5800.00,
                'stock_quantity' => 4,
                'is_installable' => true,
                'installation_price' => 950.00,
                'starts_at' => $now->copy()->addDays(4)->setTime(9, 0),
                'ends_at' => $now->copy()->addDays(12)->setTime(18, 0),
                'status' => 'published',
            ],
            [
                'category' => 'komutatory',
                'title' => 'TP-Link Omada SG2210P v3.2',
                'slug' => 'tp-link-omada-sg2210p-v3-2',
                'description' => 'Smart-комутатор із 8 гігабітними PoE+ портами та 2 SFP-слотами, підтримкою VLAN, QoS та централізованого керування.',
                'capacity' => 3,
                'rental_price' => 300.00,
                'is_purchasable' => true,
                'purchase_price' => 4400.00,
                'stock_quantity' => 6,
                'is_installable' => true,
                'installation_price' => 1100.00,
                'starts_at' => $now->copy()->addDays(5)->setTime(11, 0),
                'ends_at' => $now->copy()->addDays(14)->setTime(18, 0),
                'status' => 'published',
            ],
            [
                'category' => 'modemy-ta-4g-5g-shlyuzy',
                'title' => 'Teltonika RUTX11 LTE Cat6',
                'slug' => 'teltonika-rutx11-lte-cat6',
                'description' => 'Промисловий маршрутизатор/шлюз LTE Cat6 з Dual-SIM, Wi-Fi, 4x Gigabit Ethernet та GNSS для мобільних та віддалених точок.',
                'capacity' => 5,
                'rental_price' => 450.00,
                'is_purchasable' => false,
                'purchase_price' => null,
                'stock_quantity' => 0,
                'is_installable' => true,
                'installation_price' => 900.00,
                'starts_at' => $now->copy()->addDays(2)->setTime(12, 0),
                'ends_at' => $now->copy()->addDays(9)->setTime(17, 0),
                'status' => 'published',
            ],
            [
                'category' => 'marshrutizatory',
                'title' => 'MikroTik RB5009UG+S+IN',
                'slug' => 'mikrotik-rb5009ug-s-in',
                'description' => 'Високопродуктивний маршрутизатор з 2.5G портом, 10G SFP+ слотом та сімома Gigabit портами для навантажених мереж.',
                'capacity' => 4,
                'rental_price' => 500.00,
                'is_purchasable' => false,
                'purchase_price' => null,
                'stock_quantity' => 0,
                'is_installable' => true,
                'installation_price' => 1200.00,
                'starts_at' => $now->copy()->addDays(6)->setTime(10, 0),
                'ends_at' => $now->copy()->addDays(16)->setTime(18, 0),
                'status' => 'published',
            ],
            [
                'category' => 'tochky-dostupu',
                'title' => 'MikroTik Audience Tri-Band Mesh',
                'slug' => 'mikrotik-audience-tri-band-mesh',
                'description' => 'Тридіапазонна Mesh-система з високим коефіцієнтом підсилення антен для покриття великих приміщень і відкритих майданчиків.',
                'capacity' => 3,
                'rental_price' => 380.00,
                'is_purchasable' => false,
                'purchase_price' => null,
                'stock_quantity' => 0,
                'is_installable' => true,
                'installation_price' => 850.00,
                'starts_at' => $now->copy()->addDays(7)->setTime(9, 30),
                'ends_at' => $now->copy()->addDays(15)->setTime(18, 0),
                'status' => 'published',
            ],
            [
                'category' => 'komutatory',
                'title' => 'MikroTik CSS326-24G-2S+RM',
                'slug' => 'mikrotik-css326-24g-2s-rm',
                'description' => '24-портовий гігабітний комутатор у стійку 1U з двома SFP+ портами 10 Гбіт/с та SwOS для лабораторних і офісних стійок.',
                'capacity' => 2,
                'rental_price' => 320.00,
                'is_purchasable' => false,
                'purchase_price' => null,
                'stock_quantity' => 0,
                'is_installable' => true,
                'installation_price' => 1000.00,
                'starts_at' => $now->copy()->addDays(8)->setTime(10, 0),
                'ends_at' => $now->copy()->addDays(18)->setTime(18, 0),
                'status' => 'published',
            ],
            [
                'category' => 'modemy-ta-4g-5g-shlyuzy',
                'title' => 'Zyxel NR5103E 5G Indoor Router',
                'slug' => 'zyxel-nr5103e-5g-indoor-router',
                'description' => '5G/4G LTE маршрутизатор із Wi-Fi 6 AX1800 та гігабітними LAN-портами для швидкого розгортання інтернету на об’єкті.',
                'capacity' => 3,
                'rental_price' => 550.00,
                'is_purchasable' => true,
                'purchase_price' => 8900.00,
                'stock_quantity' => 3,
                'is_installable' => true,
                'installation_price' => 950.00,
                'starts_at' => $now->copy()->addDays(4)->setTime(14, 0),
                'ends_at' => $now->copy()->addDays(11)->setTime(18, 0),
                'status' => 'published',
            ],
            [
                'category' => 'marshrutizatory',
                'title' => 'GL.iNet Flint 2 (GL-MT6000)',
                'slug' => 'gl-inet-flint-2',
                'description' => 'Wi-Fi 6 маршрутизатор із двома 2.5G портами, апаратним прискоренням WireGuard/OpenVPN та гнучкими налаштуваннями мережі.',
                'capacity' => 4,
                'rental_price' => 340.00,
                'is_purchasable' => true,
                'purchase_price' => 4950.00,
                'stock_quantity' => 5,
                'is_installable' => false,
                'installation_price' => 0.00,
                'starts_at' => $now->copy()->addDays(9)->setTime(10, 0),
                'ends_at' => $now->copy()->addDays(19)->setTime(18, 0),
                'status' => 'published',
            ],
            [
                'category' => 'tochky-dostupu',
                'title' => 'TP-Link Omada EAP650',
                'slug' => 'tp-link-omada-eap650',
                'description' => 'Стельова точка доступу AX3000 Wi-Fi 6 з підтримкою Seamless Roaming, Mesh та живленням 802.3at PoE+.',
                'capacity' => 5,
                'rental_price' => 290.00,
                'is_purchasable' => false,
                'purchase_price' => null,
                'stock_quantity' => 0,
                'is_installable' => true,
                'installation_price' => 800.00,
                'starts_at' => $now->copy()->addDays(10)->setTime(9, 0),
                'ends_at' => $now->copy()->addDays(20)->setTime(18, 0),
                'status' => 'published',
            ],
            [
                'category' => 'komutatory',
                'title' => 'Ubiquiti UniFi Switch Lite 16 PoE',
                'slug' => 'ubiquiti-unifi-switch-lite-16-poe',
                'description' => '16-портовий гігабітний комутатор із 8 портами PoE+ (загальний бюджет 45W) для компактних офісів і точок доступу.',
                'capacity' => 3,
                'rental_price' => 310.00,
                'is_purchasable' => false,
                'purchase_price' => null,
                'stock_quantity' => 0,
                'is_installable' => true,
                'installation_price' => 900.00,
                'starts_at' => $now->copy()->addDays(11)->setTime(10, 0),
                'ends_at' => $now->copy()->addDays(21)->setTime(18, 0),
                'status' => 'published',
            ],
            [
                'category' => 'modemy-ta-4g-5g-shlyuzy',
                'title' => 'MikroTik Chateau LTE18 ax',
                'slug' => 'mikrotik-chateau-lte18-ax',
                'description' => 'Домашній та офісний шлюз LTE Cat18 із підтримкою Wi-Fi 6 та агрегації несучих для стабільного мобільного з’єднання.',
                'capacity' => 3,
                'rental_price' => 420.00,
                'is_purchasable' => false,
                'purchase_price' => null,
                'stock_quantity' => 0,
                'is_installable' => true,
                'installation_price' => 850.00,
                'starts_at' => $now->copy()->addDays(12)->setTime(11, 0),
                'ends_at' => $now->copy()->addDays(22)->setTime(18, 0),
                'status' => 'published',
            ],
            [
                'category' => 'marshrutizatory',
                'title' => 'Cisco RV345 Dual WAN Gigabit Router',
                'slug' => 'cisco-rv345-dual-wan-router',
                'description' => 'Маршрутизатор корпоративного класу з двома WAN-портами, балансуванням навантаження та захищеним VPN-доступом.',
                'capacity' => 2,
                'rental_price' => 460.00,
                'is_purchasable' => false,
                'purchase_price' => null,
                'stock_quantity' => 0,
                'is_installable' => true,
                'installation_price' => 1300.00,
                'starts_at' => $now->copy()->subDays(5)->setTime(9, 0),
                'ends_at' => $now->copy()->addDays(2)->setTime(18, 0),
                'status' => 'published',
            ],
            [
                'category' => 'tochky-dostupu',
                'title' => 'Ubiquiti UniFi U7 Pro (Тестова партія)',
                'slug' => 'ubiquiti-unifi-u7-pro-draft',
                'description' => 'Чернетка позиції з точкою доступу Wi-Fi 7 для перевірки налаштувань перед публікацією в загальному каталозі.',
                'capacity' => 2,
                'rental_price' => 600.00,
                'is_purchasable' => false,
                'purchase_price' => null,
                'stock_quantity' => 0,
                'is_installable' => true,
                'installation_price' => 1000.00,
                'starts_at' => $now->copy()->addDays(14)->setTime(10, 0),
                'ends_at' => $now->copy()->addDays(24)->setTime(18, 0),
                'status' => 'draft',
            ],
            [
                'category' => 'komutatory',
                'title' => 'HP ProCurve 1810-24G (Архів)',
                'slug' => 'hp-procurve-1810-24g-archived',
                'description' => 'Архівна позиція комутатора, виведена з активної видачі після планового оновлення парку обладнання.',
                'capacity' => 2,
                'rental_price' => 200.00,
                'is_purchasable' => false,
                'purchase_price' => null,
                'stock_quantity' => 0,
                'is_installable' => false,
                'installation_price' => 0.00,
                'starts_at' => $now->copy()->subDays(30)->setTime(9, 0),
                'ends_at' => $now->copy()->subDays(10)->setTime(18, 0),
                'status' => 'archived',
            ],
            [
                'category' => 'modemy-ta-4g-5g-shlyuzy',
                'title' => 'Huawei B535-232a 4G Router (Архів)',
                'slug' => 'huawei-b535-232a-archived',
                'description' => 'Архівна позиція 4G-маршрутизатора, тимчасово знята з публічного каталогу.',
                'capacity' => 3,
                'rental_price' => 220.00,
                'is_purchasable' => false,
                'purchase_price' => null,
                'stock_quantity' => 0,
                'is_installable' => false,
                'installation_price' => 0.00,
                'starts_at' => $now->copy()->subDays(20)->setTime(9, 0),
                'ends_at' => $now->copy()->subDays(5)->setTime(18, 0),
                'status' => 'archived',
            ],
        ];

        $items = [];
        foreach ($equipmentData as $data) {
            $categoryModel = $categories[$data['category']];
            $slug = $data['slug'] ?? Str::slug($data['title']);

            $items[$slug] = EquipmentItem::updateOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $categoryModel->id,
                    'created_by' => $admin->id,
                    'title' => $data['title'],
                    'description' => $data['description'],
                    'capacity' => $data['capacity'],
                    'rental_price' => $data['rental_price'],
                    'is_purchasable' => $data['is_purchasable'],
                    'purchase_price' => $data['purchase_price'],
                    'stock_quantity' => $data['stock_quantity'],
                    'is_installable' => $data['is_installable'],
                    'installation_price' => $data['installation_price'],
                    'starts_at' => $data['starts_at'],
                    'ends_at' => $data['ends_at'],
                    'status' => $data['status'],
                ]
            );
        }

        $requestsData = [
            // Заповнюємо mikrotik-hex-s (capacity = 2) повністю активними заявками на оренду
            [
                'user' => $user1,
                'item' => 'mikrotik-hex-s',
                'request_type' => 'rental',
                'needs_installation' => true,
                'installation_address' => 'м. Львів, вул. Городоцька, 45, офіс 12',
                'status' => 'active',
            ],
            [
                'user' => $user2,
                'item' => 'mikrotik-hex-s',
                'request_type' => 'rental',
                'needs_installation' => false,
                'installation_address' => null,
                'status' => 'active',
            ],

            // Частково зайнятий ubiquiti-unifi-u6-pro (capacity = 4, зайнято 2)
            [
                'user' => $user1,
                'item' => 'ubiquiti-unifi-u6-pro',
                'request_type' => 'rental',
                'needs_installation' => true,
                'installation_address' => 'м. Львів, пл. Ринок, 10, зал 2',
                'status' => 'active',
            ],
            [
                'user' => $user3,
                'item' => 'ubiquiti-unifi-u6-pro',
                'request_type' => 'rental',
                'needs_installation' => false,
                'installation_address' => null,
                'status' => 'active',
            ],

            // Приклад заявки на купівлю зі встановленням
            [
                'user' => $user2,
                'item' => 'tp-link-omada-sg2210p-v3-2',
                'request_type' => 'purchase',
                'needs_installation' => true,
                'installation_address' => 'м. Львів, вул. Зелена, 115, серверна',
                'status' => 'active',
            ],

            // Інші активні заявки на оренду
            [
                'user' => $user2,
                'item' => 'teltonika-rutx11-lte-cat6',
                'request_type' => 'rental',
                'needs_installation' => false,
                'installation_address' => null,
                'status' => 'active',
            ],
            [
                'user' => $user3,
                'item' => 'mikrotik-rb5009ug-s-in',
                'request_type' => 'rental',
                'needs_installation' => true,
                'installation_address' => 'м. Львів, вул. Наукова, 7а',
                'status' => 'active',
            ],
            [
                'user' => $user1,
                'item' => 'mikrotik-audience-tri-band-mesh',
                'request_type' => 'rental',
                'needs_installation' => false,
                'installation_address' => null,
                'status' => 'active',
            ],
            [
                'user' => $user3,
                'item' => 'zyxel-nr5103e-5g-indoor-router',
                'request_type' => 'rental',
                'needs_installation' => false,
                'installation_address' => null,
                'status' => 'active',
            ],

            // Скасовані заявки (не займають місце в доступній квоті)
            [
                'user' => $user3,
                'item' => 'mikrotik-hex-s',
                'request_type' => 'rental',
                'needs_installation' => false,
                'installation_address' => null,
                'status' => 'cancelled',
            ],
            [
                'user' => $user2,
                'item' => 'ubiquiti-unifi-u6-pro',
                'request_type' => 'rental',
                'needs_installation' => false,
                'installation_address' => null,
                'status' => 'cancelled',
            ],
        ];

        foreach ($requestsData as $req) {
            $equipment = $items[$req['item']];
            $requestType = $req['request_type'] ?? 'rental';
            $needsInstallation = (bool) ($req['needs_installation'] ?? false);
            $basePrice = $requestType === 'purchase'
                ? (float) ($equipment->purchase_price ?? 0)
                : (float) ($equipment->rental_price ?? 0);
            $installPrice = ($needsInstallation && $equipment->is_installable)
                ? (float) ($equipment->installation_price ?? 0)
                : 0.0;
            $totalPrice = round($basePrice + $installPrice, 2);

            RentalRequest::updateOrCreate(
                [
                    'user_id' => $req['user']->id,
                    'equipment_item_id' => $equipment->id,
                ],
                [
                    'request_type' => $requestType,
                    'needs_installation' => $needsInstallation,
                    'installation_address' => $needsInstallation ? $req['installation_address'] : null,
                    'total_price' => $totalPrice,
                    'status' => $req['status'],
                ]
            );
        }
    }
}