<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VisitorSeeder extends Seeder
{
    private const TOTAL     = 5000;
    private const BATCH     = 1000;

    private const LAST_NAMES_M = [
        'Иванов', 'Петров', 'Сидоров', 'Смирнов', 'Кузнецов', 'Попов', 'Соколов', 'Лебедев',
        'Козлов', 'Новиков', 'Морозов', 'Волков', 'Алексеев', 'Зайцев', 'Соловьёв', 'Борисов',
        'Фёдоров', 'Михайлов', 'Захаров', 'Орлов', 'Яковлев', 'Герасимов', 'Тихонов', 'Назаров',
        'Андреев', 'Медведев', 'Виноградов', 'Никитин', 'Ершов', 'Соболев', 'Степанов', 'Жуков',
        'Комаров', 'Семёнов', 'Дмитриев', 'Давыдов', 'Максимов', 'Денисов', 'Панов', 'Блинов',
        'Румянцев', 'Осипов', 'Колесников', 'Маслов', 'Беляев', 'Краснов', 'Нечаев', 'Уваров',
        'Громов', 'Тарасов',
    ];

    private const LAST_NAMES_F = [
        'Иванова', 'Петрова', 'Сидорова', 'Смирнова', 'Кузнецова', 'Попова', 'Соколова', 'Лебедева',
        'Козлова', 'Новикова', 'Морозова', 'Волкова', 'Алексеева', 'Зайцева', 'Соловьёва', 'Борисова',
        'Фёдорова', 'Михайлова', 'Захарова', 'Орлова', 'Яковлева', 'Герасимова', 'Тихонова', 'Назарова',
        'Андреева', 'Медведева', 'Виноградова', 'Никитина', 'Ершова', 'Соболева', 'Степанова', 'Жукова',
        'Комарова', 'Семёнова', 'Дмитриева', 'Давыдова', 'Максимова', 'Денисова', 'Панова', 'Блинова',
        'Румянцева', 'Осипова', 'Колесникова', 'Маслова', 'Беляева', 'Краснова', 'Нечаева', 'Уварова',
        'Громова', 'Тарасова',
    ];

    private const FIRST_NAMES_M = [
        'Александр', 'Алексей', 'Андрей', 'Антон', 'Артём', 'Борис', 'Вадим', 'Василий',
        'Виктор', 'Владимир', 'Владислав', 'Вячеслав', 'Геннадий', 'Григорий', 'Дмитрий',
        'Евгений', 'Иван', 'Игорь', 'Илья', 'Кирилл', 'Константин', 'Леонид', 'Максим',
        'Михаил', 'Никита', 'Николай', 'Олег', 'Павел', 'Роман', 'Сергей', 'Степан',
        'Тимур', 'Фёдор', 'Филипп', 'Юрий', 'Яков',
    ];

    private const FIRST_NAMES_F = [
        'Александра', 'Алина', 'Алиса', 'Анастасия', 'Анна', 'Валентина', 'Валерия',
        'Виктория', 'Галина', 'Дарья', 'Екатерина', 'Елена', 'Жанна', 'Ирина', 'Карина',
        'Кристина', 'Ксения', 'Людмила', 'Маргарита', 'Мария', 'Надежда', 'Наталья',
        'Нина', 'Ольга', 'Полина', 'Светлана', 'София', 'Тамара', 'Татьяна', 'Юлия',
    ];

    private const PATRONYMICS_M = [
        'Александрович', 'Алексеевич', 'Андреевич', 'Антонович', 'Борисович', 'Васильевич',
        'Викторович', 'Владимирович', 'Вячеславович', 'Геннадьевич', 'Григорьевич',
        'Дмитриевич', 'Евгеньевич', 'Иванович', 'Игоревич', 'Ильич', 'Константинович',
        'Леонидович', 'Максимович', 'Михайлович', 'Николаевич', 'Олегович', 'Павлович',
        'Петрович', 'Романович', 'Сергеевич', 'Степанович', 'Фёдорович', 'Юрьевич',
    ];

    private const PATRONYMICS_F = [
        'Александровна', 'Алексеевна', 'Андреевна', 'Антоновна', 'Борисовна', 'Васильевна',
        'Викторовна', 'Владимировна', 'Вячеславовна', 'Геннадьевна', 'Григорьевна',
        'Дмитриевна', 'Евгеньевна', 'Ивановна', 'Игоревна', 'Ильинична', 'Константиновна',
        'Леонидовна', 'Максимовна', 'Михайловна', 'Николаевна', 'Олеговна', 'Павловна',
        'Петровна', 'Романовна', 'Сергеевна', 'Степановна', 'Фёдоровна', 'Юрьевна',
    ];

    private const POSITIONS = [
        'Генеральный директор', 'Финансовый директор', 'Технический директор', 'Коммерческий директор',
        'Директор по персоналу', 'Руководитель отдела', 'Заместитель директора', 'Начальник отдела',
        'Старший менеджер', 'Менеджер', 'Менеджер по продажам', 'Менеджер по работе с клиентами',
        'Руководитель проекта', 'Бухгалтер', 'Главный бухгалтер', 'Финансовый аналитик',
        'Экономист', 'Юрист', 'Старший юрист', 'Специалист по кадрам', 'HR-менеджер',
        'Программист', 'Старший программист', 'Ведущий программист', 'Системный администратор',
        'IT-специалист', 'Аналитик данных', 'Бизнес-аналитик', 'Инженер', 'Ведущий инженер',
        'Технолог', 'Конструктор', 'Логист', 'Специалист по логистике', 'Снабженец',
        'Оператор', 'Секретарь', 'Офис-менеджер', 'Администратор', 'Специалист',
        'Консультант', 'Маркетолог', 'Дизайнер', 'Охранник', 'Кладовщик', 'Водитель',
        'Электрик', 'Механик', 'Сварщик', 'Монтажник',
    ];

    private const CITIES = [
        'Москве', 'Санкт-Петербургу', 'Новосибирску', 'Екатеринбургу', 'Казани',
        'Нижнем Новгороде', 'Челябинску', 'Самаре', 'Уфе', 'Ростову-на-Дону',
        'Омску', 'Красноярску', 'Воронежу', 'Перми', 'Волгограду', 'Краснодару',
        'Саратову', 'Тюмени', 'Тольятти', 'Ижевску', 'Барнаулу', 'Иркутску',
        'Ярославлю', 'Томску', 'Оренбургу', 'Кемерово',
    ];

    private const REGIONS = [
        'Москва', 'Санкт-Петербург', 'Новосибирская область', 'Свердловская область',
        'Республика Татарстан', 'Нижегородская область', 'Челябинская область',
        'Самарская область', 'Республика Башкортостан', 'Ростовская область',
        'Омская область', 'Красноярский край', 'Воронежская область', 'Пермский край',
        'Волгоградская область', 'Краснодарский край', 'Саратовская область',
        'Тюменская область', 'Иркутская область', 'Хабаровский край',
    ];

    private const OTHER_DOC_NAMES = [
        'Заграничный паспорт', 'Военный билет', 'Удостоверение офицера',
        'Временное удостоверение личности', 'Удостоверение личности моряка',
    ];

    private const REMARKS = [
        'Опоздание на работу',
        'Ранний уход с рабочего места',
        'Нарушение трудовой дисциплины',
        'Невыполнение должностных обязанностей',
        'Несоблюдение техники безопасности',
        'Прогул без уважительной причины',
        'Нарушение внутреннего распорядка',
        'Неисполнение распоряжений руководства',
        'Низкое качество выполненной работы',
        'Конфликтное поведение в коллективе',
        'Использование рабочего времени в личных целях',
        'Появление на работе в ненадлежащем состоянии',
        'Несоблюдение корпоративных стандартов',
        'Порча имущества компании',
        'Разглашение служебной информации',
        'Отсутствие на рабочем месте',
        'Нарушение сроков выполнения задач',
        'Игнорирование служебных инструкций',
        'Недобросовестное отношение к работе',
        'Отказ от выполнения задач',
    ];

    private const DOC_TYPES = [
        'passport', 'passport', 'passport', 'passport',
        'license', 'license',
        'other',
    ];

    public function run(): void
    {
        $departmentIds = DB::table('departments')->pluck('id')->toArray();
        $now = Carbon::now()->format('Y-m-d H:i:s');

        $startId = (int) DB::table('visitors')->max('id') + 1;

        // ── Посетители ──────────────────────────────────────────────────────
        DB::transaction(function () use ($departmentIds, $now) {
            for ($offset = 0; $offset < self::TOTAL; $offset += self::BATCH) {
                $count = min(self::BATCH, self::TOTAL - $offset);
                $rows  = [];

                for ($i = 0; $i < $count; $i++) {
                    $rows[] = $this->makeVisitorRow($departmentIds, $now);
                }

                DB::table('visitors')->insert($rows);
            }
        });

        // ── Визиты ──────────────────────────────────────────────────────────
        $visitorIds = DB::table('visitors')
            ->where('id', '>=', $startId)
            ->pluck('id')
            ->toArray();

        DB::transaction(function () use ($visitorIds, $now) {
            foreach (array_chunk($visitorIds, self::BATCH) as $chunk) {
                $rows = [];
                foreach ($chunk as $id) {
                    $rows[] = $this->makeVisitRow($id, $now);
                }
                DB::table('visitor_visits')->insert($rows);
            }
        });
    }

    private function makeVisitorRow(array $departmentIds, string $now): array
    {
        $isMale  = (bool) random_int(0, 1);
        $docType = self::DOC_TYPES[array_rand(self::DOC_TYPES)];

        $lastName   = $isMale ? self::LAST_NAMES_M[array_rand(self::LAST_NAMES_M)]   : self::LAST_NAMES_F[array_rand(self::LAST_NAMES_F)];
        $firstName  = $isMale ? self::FIRST_NAMES_M[array_rand(self::FIRST_NAMES_M)] : self::FIRST_NAMES_F[array_rand(self::FIRST_NAMES_F)];
        $patronymic = $isMale ? self::PATRONYMICS_M[array_rand(self::PATRONYMICS_M)] : self::PATRONYMICS_F[array_rand(self::PATRONYMICS_F)];

        $birthYear  = random_int(date('Y') - 75, date('Y') - 18);
        $birthMonth = str_pad((string) random_int(1, 12), 2, '0', STR_PAD_LEFT);
        $birthDay   = str_pad((string) random_int(1, 28), 2, '0', STR_PAD_LEFT);

        $hasDept = random_int(1, 10) <= 9;

        return [
            'full_name'     => "{$lastName} {$firstName} {$patronymic}",
            'birth_date'    => "{$birthYear}-{$birthMonth}-{$birthDay}",
            'position'      => self::POSITIONS[array_rand(self::POSITIONS)],
            'phone'         => '7' . str_pad((string) random_int(9000000000, 9999999999), 10, '0', STR_PAD_LEFT),
            'department_id' => $hasDept ? $departmentIds[array_rand($departmentIds)] : null,
            'document_type' => $docType,
            'document_data' => json_encode($this->makeDocData($docType)),
            'remark'        => random_int(1, 10) <= 3 ? self::REMARKS[array_rand(self::REMARKS)] : null,
            'created_at'    => $now,
            'updated_at'    => $now,
        ];
    }

    private function makeDocData(string $type): array
    {
        $city = self::CITIES[array_rand(self::CITIES)];

        $issueYear  = random_int(date('Y') - 20, date('Y') - 1);
        $issueMonth = str_pad((string) random_int(1, 12), 2, '0', STR_PAD_LEFT);
        $issueDay   = str_pad((string) random_int(1, 28), 2, '0', STR_PAD_LEFT);
        $issuedAt   = "{$issueYear}-{$issueMonth}-{$issueDay}";

        return match ($type) {
            'passport' => [
                'series'    => str_pad((string) random_int(1000, 9999), 4, '0', STR_PAD_LEFT),
                'number'    => str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT),
                'issued_at' => $issuedAt,
                'issued_by' => "УМВД России по г. {$city}",
                'code'      => str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT),
            ],
            'license' => [
                'number'    => str_pad((string) random_int(1000000000, 9999999999), 10, '0', STR_PAD_LEFT),
                'issued_at' => $issuedAt,
                'region'    => self::REGIONS[array_rand(self::REGIONS)],
                'issued_by' => "МРЭО ГИБДД по г. {$city}",
            ],
            default => [
                'name'      => self::OTHER_DOC_NAMES[array_rand(self::OTHER_DOC_NAMES)],
                'number'    => str_pad((string) random_int(100000000, 999999999), 9, '0', STR_PAD_LEFT),
                'issued_at' => $issuedAt,
                'issued_by' => "МФЦ г. {$city}",
            ],
        };
    }

    private function makeVisitRow(int $visitorId, string $now): array
    {
        $daysAgo    = random_int(0, 364);
        $hour       = random_int(7, 19);
        $minute     = random_int(0, 59);
        $entryAt    = Carbon::now()->subDays($daysAgo)->setTime($hour, $minute, 0);

        $hasExit    = random_int(1, 100) <= 85;
        $exitAt     = $hasExit
            ? $entryAt->copy()->addMinutes(random_int(30, 480))
            : null;

        return [
            'visitor_id' => $visitorId,
            'entry_at'   => $entryAt->format('Y-m-d H:i:s'),
            'exit_at'    => $exitAt?->format('Y-m-d H:i:s'),
            'created_at' => $now,
            'updated_at' => $now,
        ];
    }
}
