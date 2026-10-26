<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Коннектор CRM ↔ 1С БП (on-prem)
    |--------------------------------------------------------------------------
    |
    | MVP: кнопка в заказе → Document.РеализацияТоваровУслуг (услуги).
    | driver=fake — без живой 1С (локалка/тесты); http — OData/HTTP к публикации ИБ.
    |
    */

    'enabled' => (bool) env('ONE_C_ENABLED', false),

    /** fake | http */
    'driver' => env('ONE_C_DRIVER', 'fake'),

    'base_url' => rtrim((string) env('ONE_C_BASE_URL', ''), '/'),

    'username' => (string) env('ONE_C_USERNAME', ''),

    'password' => (string) env('ONE_C_PASSWORD', ''),

    'timeout_seconds' => (int) env('ONE_C_TIMEOUT_SECONDS', 30),

    /**
     * Имена допреквизитов в 1С (пусто = не отправлять; в типовой ИБ их нет).
     */
    'extra_attributes' => [
        'order_id' => (string) env('ONE_C_ATTR_ORDER_ID', ''),
        'order_number' => (string) env('ONE_C_ATTR_ORDER_NUMBER', ''),
    ],

    /**
     * Номенклатура услуги перевозки в 1С (код или GUID Ref).
     * По умолчанию — «ТЭУ»; содержание строки = сводка делопроизводителя.
     */
    'service_nomenclature' => [
        'code' => env('ONE_C_SERVICE_NOMENCLATURE_CODE'),
        'ref' => env('ONE_C_SERVICE_NOMENCLATURE_REF'),
        'content_template' => (string) env(
            'ONE_C_SERVICE_CONTENT_TEMPLATE',
            'Транспортные услуги по заказу {order_number}'
        ),
    ],

    /**
     * Организация в 1С (если в ИБ несколько). Пусто — выбирает сторона 1С/HTTP-метод.
     */
    'organization_ref' => env('ONE_C_ORGANIZATION_REF'),

    /** Валюта документа (Ref_Key справочника Валюты), обычно руб. */
    'currency_ref' => env('ONE_C_CURRENCY_REF'),

    'odata' => [
        /** Относительный путь к сущности OData (настраивается под публикацию). */
        'realization_path' => (string) env(
            'ONE_C_ODATA_REALIZATION_PATH',
            '/odata/standard.odata/Document_РеализацияТоваровУслуг'
        ),
        'counterparty_path' => (string) env(
            'ONE_C_ODATA_COUNTERPARTY_PATH',
            '/odata/standard.odata/Catalog_Контрагенты'
        ),
        'organization_path' => (string) env(
            'ONE_C_ODATA_ORGANIZATION_PATH',
            '/odata/standard.odata/Catalog_Организации'
        ),
        'contact_info_kinds_path' => (string) env(
            'ONE_C_ODATA_CONTACT_INFO_KINDS_PATH',
            '/odata/standard.odata/Catalog_ВидыКонтактнойИнформации'
        ),
        /** PrefefinedDataName=ТелефонКонтрагента; пусто → lookup / fallback UUID. */
        'counterparty_phone_kind_ref' => (string) env('ONE_C_ODATA_COUNTERPARTY_PHONE_KIND_REF', ''),
        'bank_incoming_path' => (string) env(
            'ONE_C_ODATA_BANK_INCOMING_PATH',
            '/odata/standard.odata/Document_ПоступлениеНаРасчетныйСчет'
        ),
        'bank_outgoing_path' => (string) env(
            'ONE_C_ODATA_BANK_OUTGOING_PATH',
            '/odata/standard.odata/Document_СписаниеСРасчетногоСчета'
        ),
        'buyer_invoice_path' => (string) env(
            'ONE_C_ODATA_BUYER_INVOICE_PATH',
            '/odata/standard.odata/Document_СчетНаОплатуПокупателю'
        ),
        'edo_accounting_objects_path' => (string) env(
            'ONE_C_ODATA_EDO_ACCOUNTING_OBJECTS_PATH',
            '/odata/standard.odata/InformationRegister_ОбъектыУчетаДокументовЭДО'
        ),
        'edo_document_states_path' => (string) env(
            'ONE_C_ODATA_EDO_DOCUMENT_STATES_PATH',
            '/odata/standard.odata/InformationRegister_СостоянияДокументовЭДО'
        ),
        'edo_outgoing_document_path' => (string) env(
            'ONE_C_ODATA_EDO_OUTGOING_PATH',
            '/odata/standard.odata/Document_ЭлектронныйДокументИсходящийЭДО'
        ),
        'issued_invoice_factura_path' => (string) env(
            'ONE_C_ODATA_ISSUED_INVOICE_FACTURA_PATH',
            '/odata/standard.odata/Document_СчетФактураВыданный'
        ),
        /** Placeholder до spike OData ЭПД в конкретной ИБ. */
        'etrn_path' => (string) env(
            'ONE_C_ODATA_ETRN_PATH',
            '/odata/standard.odata/Document_ЭлектроннаяТранспортнаяНакладная'
        ),
        'expedition_receipt_path' => (string) env(
            'ONE_C_ODATA_EXPEDITION_RECEIPT_PATH',
            '/odata/standard.odata/Document_ЭлектроннаяЭкспедиторскаяРасписка'
        ),
        'epd_registry_path' => (string) env(
            'ONE_C_ODATA_EPD_REGISTRY_PATH',
            '/odata/standard.odata/InformationRegister_РеестрЭПД'
        ),
    ],

    /** Локальный грид ЭПД (зеркало РеестрЭПД). */
    'epd_registry' => [
        'sync_top' => (int) env('ONE_C_EPD_REGISTRY_SYNC_TOP', 200),
        /** Сколько ЭТрН обогащать деталями / авто-ЭДО за один прогон. */
        'etrn_enrich_top' => (int) env('ONE_C_EPD_ETRN_ENRICH_TOP', 50),
    ],

    /**
     * Пилот ЭПД: весь send/receive реестра и push ЭТрН/ЭР → publication sandbox.
     * Выключить (false) → снова боевые ИБ по forOrder / hourly sync без sandbox.
     */
    'epd' => [
        'pilot_sandbox' => filter_var(env('ONE_C_EPD_PILOT_SANDBOX', true), FILTER_VALIDATE_BOOL),
        /** После OData-create ЭТрН вызывать HTTP fill титула. */
        'etrn_fill_enabled' => filter_var(env('ONE_C_EPD_ETRN_FILL_ENABLED', true), FILTER_VALIDATE_BOOL),
        'etrn_fill_path' => (string) env('ONE_C_EPD_ETRN_FILL_PATH', '/hs/crm/epd/etrn/fill'),
        /** После OData-create ЭЭР вызывать HTTP fill титула (нужен метод 1С, см. docs/one-c-eer-title-fill-tz.md). */
        'eer_fill_enabled' => filter_var(env('ONE_C_EPD_EER_FILL_ENABLED', true), FILTER_VALIDATE_BOOL),
        'eer_fill_path' => (string) env('ONE_C_EPD_EER_FILL_PATH', '/hs/crm/epd/eer/fill'),
    ],

    /**
     * Sync статусов ЭДО (исходящие заказчику) → order_document_edo_acknowledgements.
     * Состояния = «уже отправлено» (для сроков оплаты / чек-листа closing).
     */
    'edo_sync' => [
        'sent_states' => [
            'ОбменЗавершен',
            'ОжидаетсяПодтверждение',
            'ОжидаетсяПодтверждениеОператора',
        ],
    ],

    /**
     * Счёт CRM (management_bank_accounts.account_number) для импорта банка из 1С.
     * По умолчанию — Сбер Автоальянс-Смоленск. Легаси; предпочтительно publications.*.bank_account_number.
     */
    'bank_statement' => [
        'account_number' => (string) env('ONE_C_BANK_ACCOUNT_NUMBER', '40702810959710001997'),
    ],

    /** Код публикации по умолчанию (см. publications). */
    'default_publication' => (string) env('ONE_C_DEFAULT_PUBLICATION', 'autalliance'),

    /**
     * Ответственный за эскалации моста (assignee задач). Initiator = system|user отдельно.
     */
    'bridge' => [
        'escalation_user_id' => env('ONE_C_BRIDGE_ESCALATION_USER_ID') !== null
            ? (int) env('ONE_C_BRIDGE_ESCALATION_USER_ID')
            : null,
        'pending_attention_min' => (int) env('ONE_C_BRIDGE_PENDING_ATTENTION_MIN', 1),
    ],

    /**
     * Технический пользователь для cron-pull банка / авторазнесения (imported_by, allocated_by).
     * Не логинится; создаётся при первом pull, если нет.
     */
    'system_actor' => [
        'user_id' => env('ONE_C_SYSTEM_USER_ID') !== null && env('ONE_C_SYSTEM_USER_ID') !== ''
            ? (int) env('ONE_C_SYSTEM_USER_ID')
            : null,
        'email' => (string) env('ONE_C_SYSTEM_USER_EMAIL', 'system@crm.local'),
        'name' => (string) env('ONE_C_SYSTEM_USER_NAME', 'Система'),
    ],

    /**
     * Токен CRM:… в назначении/номенклатуре для однозначного матчинга.
     * enforce_outgoing_bank — стоп фиксации банковского платежа перевозчику без токена.
     */
    'payment_token' => [
        'enforce_outgoing_bank' => filter_var(
            env('ONE_C_ENFORCE_OUTGOING_PAYMENT_TOKEN', true),
            FILTER_VALIDATE_BOOL
        ),
    ],

    /**
     * Публикации ИБ по юрлицам. Общие ONE_C_USERNAME / ONE_C_PASSWORD.
     * date_filter_mode=client — если OData ИБ падает на Date+AUTOORDER (Гросс/Профсфера).
     */
    'publications' => [
        'autalliance' => [
            'label' => 'Автоальянс-Смоленск',
            'base_url' => rtrim((string) env(
                'ONE_C_AUTALLIANCE_BASE_URL',
                (string) env('ONE_C_BASE_URL', 'https://avtoalyns-crm.case-it.ru/Avtoalians_4nYnMmRSab')
            ), '/'),
            'organization_ref' => (string) env(
                'ONE_C_AUTALLIANCE_ORG_REF',
                (string) env('ONE_C_ORGANIZATION_REF', '19b37fca-5d84-11f1-8bf4-fa163ea037a3')
            ),
            'organization_inn' => (string) env('ONE_C_AUTALLIANCE_ORG_INN', '6732110940'),
            'bank_account_number' => (string) env(
                'ONE_C_AUTALLIANCE_BANK_ACCOUNT',
                (string) env('ONE_C_BANK_ACCOUNT_NUMBER', '40702810959710001997')
            ),
            'service_nomenclature_ref' => (string) env(
                'ONE_C_AUTALLIANCE_SERVICE_NOMENCLATURE_REF',
                (string) env('ONE_C_SERVICE_NOMENCLATURE_REF', '9ec829b8-632e-11f1-8745-fa163ea037a3')
            ),
            'service_nomenclature_code' => (string) env(
                'ONE_C_AUTALLIANCE_SERVICE_NOMENCLATURE_CODE',
                (string) env('ONE_C_SERVICE_NOMENCLATURE_CODE', '00-00000001')
            ),
            'currency_ref' => (string) env(
                'ONE_C_AUTALLIANCE_CURRENCY_REF',
                (string) env('ONE_C_CURRENCY_REF', '69e038af-320f-11f1-acc9-b69a48ddb3f4')
            ),
            'date_filter_mode' => 'odata',
            'enabled' => filter_var(env('ONE_C_AUTALLIANCE_ENABLED', true), FILTER_VALIDATE_BOOL),
            'include_in_sync' => true,
        ],
        'gross' => [
            'label' => 'Гросс',
            'base_url' => rtrim((string) env(
                'ONE_C_GROSS_BASE_URL',
                'https://avtoalyns-crm.case-it.ru/Gross_44N8sTPEXf'
            ), '/'),
            'organization_ref' => (string) env(
                'ONE_C_GROSS_ORG_REF',
                '13d87b6e-bae2-11ef-89a3-dc68443ee9e4'
            ),
            'organization_inn' => (string) env('ONE_C_GROSS_ORG_INN', '6345031755'),
            'bank_account_number' => (string) env(
                'ONE_C_GROSS_BANK_ACCOUNT',
                '40702810629940001726'
            ),
            // В ИБ Гросс ТЭУ = 00-00000001 (Ref другой, чем у Автоальянса — иначе «Объект не найден»).
            'service_nomenclature_ref' => (string) env(
                'ONE_C_GROSS_SERVICE_NOMENCLATURE_REF',
                'b35e5374-bae4-11ef-89a3-dc68443ee9e4'
            ),
            'service_nomenclature_code' => (string) env(
                'ONE_C_GROSS_SERVICE_NOMENCLATURE_CODE',
                '00-00000001'
            ),
            // Рубль в ИБ Гросс — другой Ref_Key, чем у АА/Профсферы.
            'currency_ref' => (string) env(
                'ONE_C_GROSS_CURRENCY_REF',
                '0601b6db-556c-11eb-8132-0050569f5448'
            ),
            'date_filter_mode' => 'client',
            'enabled' => filter_var(env('ONE_C_GROSS_ENABLED', true), FILTER_VALIDATE_BOOL),
            'include_in_sync' => true,
        ],
        'profsfera' => [
            'label' => 'Профсфера',
            'base_url' => rtrim((string) env(
                'ONE_C_PROFSFERA_BASE_URL',
                'https://avtoalyns-crm.case-it.ru/ProSfera_gRLXXFMK8M'
            ), '/'),
            'organization_ref' => (string) env(
                'ONE_C_PROFSFERA_ORG_REF',
                '68778110-58ca-11f1-8af0-fa163eafb81d'
            ),
            'organization_inn' => (string) env('ONE_C_PROFSFERA_ORG_INN', '6321213940'),
            'bank_account_number' => (string) env(
                'ONE_C_PROFSFERA_BANK_ACCOUNT',
                '40702810508470000001'
            ),
            // В ИБ Профсфера ТЭУ = 00-00000002 (00-00000001 — помещение).
            'service_nomenclature_ref' => (string) env(
                'ONE_C_PROFSFERA_SERVICE_NOMENCLATURE_REF',
                'af537684-63c4-11f1-8ae7-fa163eafb81d'
            ),
            'service_nomenclature_code' => (string) env(
                'ONE_C_PROFSFERA_SERVICE_NOMENCLATURE_CODE',
                '00-00000002'
            ),
            'currency_ref' => (string) env(
                'ONE_C_PROFSFERA_CURRENCY_REF',
                (string) env('ONE_C_CURRENCY_REF', '69e038af-320f-11f1-acc9-b69a48ddb3f4')
            ),
            'date_filter_mode' => 'client',
            'enabled' => filter_var(env('ONE_C_PROFSFERA_ENABLED', true), FILTER_VALIDATE_BOOL),
            'include_in_sync' => true,
        ],
        /**
         * Тестовая ИБ Автоальянс (AvtoAl_test2 на avtoalyns-crm).
         * При one_c.epd.pilot_sandbox=true — единственная ИБ для ЭПД (push + sync реестра).
         * Иначе: push только при user override; include_in_sync=false (не в hourly банк/реестр).
         * organization_inn пустой — чтобы не перехватывать forOrder по ИНН АА.
         */
        'sandbox' => [
            'label' => 'Автоальянс (тест / песочница)',
            'base_url' => rtrim((string) env(
                'ONE_C_SANDBOX_BASE_URL',
                'https://avtoalyns-crm.case-it.ru/AvtoAl_test2_34QG7659eH'
            ), '/'),
            /**
             * Отдельная учётка публикации (пилот ЭПД): у Odata на test2 нет прав на КлассификаторОКОПФ.
             * Пусто → fallback на ONE_C_USERNAME / ONE_C_PASSWORD.
             */
            'username' => (string) env('ONE_C_SANDBOX_USERNAME', ''),
            'password' => (string) env('ONE_C_SANDBOX_PASSWORD', ''),
            'organization_ref' => (string) env(
                'ONE_C_SANDBOX_ORG_REF',
                (string) env(
                    'ONE_C_AUTALLIANCE_ORG_REF',
                    (string) env('ONE_C_ORGANIZATION_REF', '19b37fca-5d84-11f1-8bf4-fa163ea037a3')
                )
            ),
            'organization_inn' => '',
            'bank_account_number' => '',
            'service_nomenclature_ref' => (string) env(
                'ONE_C_SANDBOX_SERVICE_NOMENCLATURE_REF',
                (string) env(
                    'ONE_C_AUTALLIANCE_SERVICE_NOMENCLATURE_REF',
                    (string) env('ONE_C_SERVICE_NOMENCLATURE_REF', '9ec829b8-632e-11f1-8745-fa163ea037a3')
                )
            ),
            'service_nomenclature_code' => (string) env(
                'ONE_C_SANDBOX_SERVICE_NOMENCLATURE_CODE',
                (string) env(
                    'ONE_C_AUTALLIANCE_SERVICE_NOMENCLATURE_CODE',
                    (string) env('ONE_C_SERVICE_NOMENCLATURE_CODE', '00-00000001')
                )
            ),
            'currency_ref' => (string) env(
                'ONE_C_SANDBOX_CURRENCY_REF',
                (string) env(
                    'ONE_C_AUTALLIANCE_CURRENCY_REF',
                    (string) env('ONE_C_CURRENCY_REF', '69e038af-320f-11f1-acc9-b69a48ddb3f4')
                )
            ),
            'date_filter_mode' => 'odata',
            'enabled' => filter_var(env('ONE_C_SANDBOX_ENABLED', true), FILTER_VALIDATE_BOOL),
            'include_in_sync' => false,
        ],
    ],
];
