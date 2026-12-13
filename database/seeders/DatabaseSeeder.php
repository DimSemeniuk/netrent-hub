<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\EquipmentItem;
use App\Models\RentalRequest;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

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
                'slug' => 'routers',
                'name' => 'Маршрутизатори',
                'description' => 'Провідні та Wi-Fi маршрутизатори для дому, офісів і тимчасових локацій.',
            ],
            [
                'slug' => 'access-points',
                'name' => 'Точки доступу',
                'description' => 'Корпоративні та вуличні Wi-Fi точки доступу з підтримкою PoE та Mesh.',
            ],
            [
                'slug' => 'switches',
                'name' => 'Комутатори',
                'description' => 'Керовані та некеровані мережеві комутатори з підтримкою VLAN і PoE+.',
            ],
            [
                'slug' => 'modems-gateways',
                'name' => 'Модеми та 4G/5G шлюзи',
                'description' => 'Мобільні 4G/5G маршрутизатори, модеми та резервні канали зв’язку.',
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

        $itemsData = [
            [
                'slug' => 'mikrotik-hex-s',
                'category' => 'routers',
                'title' => 'MikroTik hEX S (RB760iGS)',
                'description' => 'Компактний 5-портовий Gigabit Ethernet маршрутизатор із SFP-слотом та USB-портом для стабільної маршрутизації й резервування каналів.',
                'starts_at' => now()->addDays(3)->setTime(10, 0),
                'ends_at' => now()->addDays(10)->setTime(18, 0),
                'capacity' => 2,
                'status' => 'published',
            ],
            [
                'slug' => 'ubiquiti-unifi-u6-pro',
                'category' => 'access-points',
                'title' => 'Ubiquiti UniFi U6 Pro',
                'description' => 'Дводіапазонна точка доступу Wi-Fi 6 (802.11ax) з підтримкою 4x4 MIMO та живленням PoE 802.3at для заходів і офісних просторів.',
                'starts_at' => now()->addDays(4)->setTime(9, 0),
                'ends_at' => now()->addDays(11)->setTime(18, 0),
                'capacity' => 4,
                'status' => 'published',
            ],
            [
                'slug' => 'tplink-omada-sg2210p',
                'category' => 'switches',
                'title' => 'TP-Link Omada SG2210P v3.2',
                'description' => 'Smart-комутатор із 8 гігабітними PoE+ портами та 2 SFP-слотами, підтримкою VLAN, QoS та централізованого керування.',
                'starts_at' => now()->addDays(5)->setTime(11, 0),
                'ends_at' => now()->addDays(12)->setTime(17, 0),
                'capacity' => 3,
                'status' => 'published',
            ],
            [
                'slug' => 'teltonika-rutx11-lte',
                'category' => 'modems-gateways',
                'title' => 'Teltonika RUTX11 LTE Cat6',
                'description' => 'Промисловий маршрутизатор 4G LTE Cat6 з Dual-SIM, Wi-Fi 5, чотирма Gigabit-портами та автоматичним перемиканням каналів.',
                'starts_at' => now()->addDays(6)->setTime(10, 0),
                'ends_at' => now()->addDays(15)->setTime(18, 0),
                'capacity' => 5,
                'status' => 'published',
            ],
            [
                'slug' => 'mikrotik-hap-ax3',
                'category' => 'routers',
                'title' => 'MikroTik hAP ax3',
                'description' => 'Високопродуктивний Wi-Fi 6 маршрутизатор із зовнішніми антенами з високим коефіцієнтом підсилення та 2.5G портом.',
                'starts_at' => now()->addDays(7)->setTime(12, 0),
                'ends_at' => now()->addDays(14)->setTime(18, 0),
                'capacity' => 4,
                'status' => 'published',
            ],
            [
                'slug' => 'mikrotik-audience-mesh',
                'category' => 'access-points',
                'title' => 'MikroTik Audience Tri-Band Mesh',
                'description' => 'Трьохдіапазонний Mesh-пристрій для рівномірного покриття великих приміщень і навчальних аудиторій.',
                'starts_at' => now()->addDays(8)->setTime(9, 30),
                'ends_at' => now()->addDays(16)->setTime(18, 0),
                'capacity' => 3,
                'status' => 'published',
            ],
            [
                'slug' => 'cisco-cbs250-24p',
                'category' => 'switches',
                'title' => 'Cisco Business CBS250-24P-4G',
                'description' => 'Керований 24-портовий комутатор із підтримкою PoE та 4 SFP-аплінками для розгортання мережевої інфраструктури.',
                'starts_at' => now()->addDays(9)->setTime(10, 0),
                'ends_at' => now()->addDays(18)->setTime(17, 0),
                'capacity' => 2,
                'status' => 'published',
            ],
            [
                'slug' => 'zyxel-nr5103e-5g',
                'category' => 'modems-gateways',
                'title' => 'Zyxel NR5103E 5G NR Indoor Router',
                'description' => 'Внутрішній 5G/4G маршрутизатор із підтримкою Wi-Fi 6 та високошвидкісними LAN-інтерфейсами для мобільного інтернету.',
                'starts_at' => now()->addDays(10)->setTime(11, 0),
                'ends_at' => now()->addDays(17)->setTime(18, 0),
                'capacity' => 3,
                'status' => 'published',
            ],
            [
                'slug' => 'keenetic-hopper-kn3811',
                'category' => 'routers',
                'title' => 'Keenetic Hopper (KN-3811) AX1800',
                'description' => 'Гігабітний інтернет-центр класу AX1800 із вбудованим 4-портовим комутатором, USB 3.0 та функціями резервування підключення.',
                'starts_at' => now()->addDays(11)->setTime(9, 0),
                'ends_at' => now()->addDays(20)->setTime(18, 0),
                'capacity' => 5,
                'status' => 'published',
            ],
            [
                'slug' => 'ubiquiti-unifi-u6-mesh',
                'category' => 'access-points',
                'title' => 'Ubiquiti UniFi U6 Mesh',
                'description' => 'Компактна всепогодна Wi-Fi 6 точка доступу циліндричного форм-фактора для внутрішнього та зовнішнього монтажу.',
                'starts_at' => now()->addDays(12)->setTime(10, 0),
                'ends_at' => now()->addDays(19)->setTime(18, 0),
                'capacity' => 4,
                'status' => 'published',
            ],
            [
                'slug' => 'mikrotik-css326-24g-2s',
                'category' => 'switches',
                'title' => 'MikroTik CSS326-24G-2S+RM',
                'description' => '24-портовий Gigabit Ethernet комутатор SwOS із двома 10G SFP+ портами у стійковому корпусі 1U.',
                'starts_at' => now()->addDays(13)->setTime(10, 0),
                'ends_at' => now()->addDays(21)->setTime(18, 0),
                'capacity' => 3,
                'status' => 'published',
            ],
            [
                'slug' => 'huawei-b535-333-4g',
                'category' => 'modems-gateways',
                'title' => 'Huawei 4G Router 3 Pro (B535-333)',
                'description' => 'Настільний 4G LTE Cat7 маршрутизатор з агрегацією несучих і чотирма гігабітними портами для офісу або виїзних робіт.',
                'starts_at' => now()->addDays(14)->setTime(9, 0),
                'ends_at' => now()->addDays(22)->setTime(18, 0),
                'capacity' => 4,
                'status' => 'published',
            ],
            [
                'slug' => 'glinet-flint-2-gl-mt6000',
                'category' => 'routers',
                'title' => 'GL.iNet Flint 2 (GL-MT6000) Wi-Fi 6',
                'description' => 'Швидкісний маршрутизатор із двома 2.5G портами, підтримкою WireGuard/OpenVPN та гнучким налаштуванням мережі.',
                'starts_at' => now()->addDays(15)->setTime(11, 0),
                'ends_at' => now()->addDays(24)->setTime(18, 0),
                'capacity' => 3,
                'status' => 'published',
            ],
            [
                'slug' => 'ubiquiti-u7-pro-draft',
                'category' => 'access-points',
                'title' => 'Ubiquiti UniFi U7 Pro (чернетка)',
                'description' => 'Позиція у стадії перевірки комплектації та оновлення прошивки перед публікацією у відкритий каталог.',
                'starts_at' => now()->addDays(16)->setTime(10, 0),
                'ends_at' => now()->addDays(23)->setTime(18, 0),
                'capacity' => 2,
                'status' => 'draft',
            ],
            [
                'slug' => 'mikrotik-rb5009-draft',
                'category' => 'routers',
                'title' => 'MikroTik RB5009UG+S+IN (чернетка)',
                'description' => 'Потужний маршрутизатор у підготовці картки обладнання та тестового стенду.',
                'starts_at' => now()->addDays(17)->setTime(10, 0),
                'ends_at' => now()->addDays(25)->setTime(18, 0),
                'capacity' => 2,
                'status' => 'draft',
            ],
            [
                'slug' => 'legacy-router-wr841n-archived',
                'category' => 'routers',
                'title' => 'TP-Link TL-WR841N (архів)',
                'description' => 'Застаріла модель з попередніх заявок, переведена в архів; нові заявки на неї не приймаються.',
                'starts_at' => now()->addDays(2)->setTime(10, 0),
                'ends_at' => now()->addDays(6)->setTime(18, 0),
                'capacity' => 2,
                'status' => 'archived',
            ],
        ];

        $items = [];
        foreach ($itemsData as $data) {
            $items[$data['slug']] = EquipmentItem::updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'category_id' => $categories[$data['category']]->id,
                    'created_by' => $admin->id,
                    'title' => $data['title'],
                    'description' => $data['description'],
                    'starts_at' => $data['starts_at'],
                    'ends_at' => $data['ends_at'],
                    'capacity' => $data['capacity'],
                    'image_path' => null,
                    'status' => $data['status'],
                ]
            );
        }

        $requestsData = [
            ['user' => $user1, 'item' => 'mikrotik-hex-s', 'status' => 'active'],
            ['user' => $user2, 'item' => 'mikrotik-hex-s', 'status' => 'active'],
            ['user' => $user1, 'item' => 'ubiquiti-unifi-u6-pro', 'status' => 'active'],
            ['user' => $user2, 'item' => 'ubiquiti-unifi-u6-pro', 'status' => 'active'],
            ['user' => $user3, 'item' => 'tplink-omada-sg2210p', 'status' => 'active'],
            ['user' => $user1, 'item' => 'teltonika-rutx11-lte', 'status' => 'active'],
            ['user' => $user2, 'item' => 'mikrotik-hap-ax3', 'status' => 'active'],
            ['user' => $user3, 'item' => 'mikrotik-audience-mesh', 'status' => 'active'],
            ['user' => $user1, 'item' => 'cisco-cbs250-24p', 'status' => 'active'],
            ['user' => $user2, 'item' => 'zyxel-nr5103e-5g', 'status' => 'active'],
            ['user' => $user3, 'item' => 'keenetic-hopper-kn3811', 'status' => 'active'],

            ['user' => $user3, 'item' => 'mikrotik-hex-s', 'status' => 'cancelled'],
            ['user' => $user1, 'item' => 'ubiquiti-unifi-u6-mesh', 'status' => 'cancelled'],
            ['user' => $user2, 'item' => 'legacy-router-wr841n-archived', 'status' => 'cancelled'],
        ];

        foreach ($requestsData as $req) {
            RentalRequest::updateOrCreate(
                [
                    'user_id' => $req['user']->id,
                    'equipment_item_id' => $items[$req['item']]->id,
                ],
                [
                    'status' => $req['status'],
                ]
            );
        }
    }
}