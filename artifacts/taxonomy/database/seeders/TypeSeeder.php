<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Taxonomy\Database\Seeders;

use Heritage\Database\Seeder;
use Ugarit\Artifacts\Taxonomy\Models\Type;

/**
 * Database seeder for Type entities across domain models.
 */
class TypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        foreach ($this->records() as $record) {
            $type = Type::firstOrNew([
                'model' => $record['model'],
                'slug' => $record['slug'],
            ]);

            $type->active = $record['active'];

            // Populate translatable attributes using dictionary assignment for available locales
            $type->setTranslation('name', $record['name']);
            $type->setTranslation('description', $record['description']);

            $type->save();
        }
    }

    /**
     * The canonical domain types seeded for core artifacts.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function records(): array
    {
        return [
            // --- Entity Types ------------------------------------------------
            [
                'model' => 'entity',
                'slug' => 'individual',
                'active' => true,
                'name' => [
                    'en' => 'Individual Person',
                    'ar' => 'فرد طبيعي',
                ],
                'description' => [
                    'en' => 'Human individual representing a user, employee, or independent actor.',
                    'ar' => 'شخص طبيعي يمثل مستخدماً، أو موظفاً، أو طرفاً مستقلاً.',
                ],
            ],
            [
                'model' => 'entity',
                'slug' => 'store',
                'active' => true,
                'name' => [
                    'en' => 'Commercial Store',
                    'ar' => 'متجر تجاري',
                ],
                'description' => [
                    'en' => 'Business establishment or merchant branch operating within the system.',
                    'ar' => 'منشأة تجارية أو متجر يعمل ضمن المنظومة.',
                ],
            ],
            [
                'model' => 'entity',
                'slug' => 'service',
                'active' => true,
                'name' => [
                    'en' => 'System Service',
                    'ar' => 'خدمة نظام',
                ],
                'description' => [
                    'en' => 'Automated integration service or internal platform agent.',
                    'ar' => 'خدمة برمجية مؤتمتة أو طرف تكاملي مع المنظومة.',
                ],
            ],
            [
                'model' => 'entity',
                'slug' => 'company',
                'active' => true,
                'name' => [
                    'en' => 'Company',
                    'ar' => 'شركة',
                ],
                'description' => [
                    'en' => 'Commercial company or corporate legal entity operating in the system.',
                    'ar' => 'شركة تجارية أو كيان اعتباري مسجل يعمل ضمن المنظومة.',
                ],
            ],
            [
                'model' => 'entity',
                'slug' => 'institution',
                'active' => true,
                'name' => [
                    'en' => 'Institution',
                    'ar' => 'مؤسسة',
                ],
                'description' => [
                    'en' => 'Formal establishment or institutional entity with defined operations.',
                    'ar' => 'مؤسسة رسمية أو كيان مؤسسي ذو أنشطة وعمليات محددة.',
                ],
            ],
            [
                'model' => 'entity',
                'slug' => 'organization',
                'active' => true,
                'name' => [
                    'en' => 'Organization',
                    'ar' => 'منظمة',
                ],
                'description' => [
                    'en' => 'Structured organization or body uniting members under shared objectives.',
                    'ar' => 'منظمة أو هيئة منظمة تجمع الأعضاء ضمن أهداف مشتركة.',
                ],
            ],
            [
                'model' => 'entity',
                'slug' => 'ngo',
                'active' => true,
                'name' => [
                    'en' => 'Non-Governmental Organization (NGO)',
                    'ar' => 'جمعية / منظمة غير ربحية',
                ],
                'description' => [
                    'en' => 'Non-profit association or civil society organization.',
                    'ar' => 'جمعية أهلية أو منظمة غير ربحية تعمل في إطار المجتمع المدني.',
                ],
            ],

            // --- Contact Types -----------------------------------------------
            [
                'model' => 'contact',
                'slug' => 'email',
                'active' => true,
                'name' => [
                    'en' => 'Email Address',
                    'ar' => 'بريد إلكتروني',
                ],
                'description' => [
                    'en' => 'Electronic mail channel for notifications, authentication, and communication.',
                    'ar' => 'قناة بريد إلكتروني للإشعارات، والمصادقة، والتواصل.',
                ],
            ],
            [
                'model' => 'contact',
                'slug' => 'phone',
                'active' => true,
                'name' => [
                    'en' => 'Phone Number',
                    'ar' => 'رقم هاتف',
                ],
                'description' => [
                    'en' => 'Mobile or landline phone number for calls and SMS verification.',
                    'ar' => 'رقم هاتف محمول أو أرضي للاتصال والتحقق عبر الرسائل النصية.',
                ],
            ],

            // --- Actor Types -------------------------------------------------
            [
                'model' => 'actor',
                'slug' => 'store_owner',
                'active' => true,
                'name' => [
                    'en' => 'Store Owner',
                    'ar' => 'مالك المتجر',
                ],
                'description' => [
                    'en' => 'Legal and commercial owner with primary authority over store operations.',
                    'ar' => 'المالك القانوني والتجاري الذي يملك السلطة الأساسية على المتجر.',
                ],
            ],
            [
                'model' => 'actor',
                'slug' => 'store_manager',
                'active' => true,
                'name' => [
                    'en' => 'Store Manager',
                    'ar' => 'مدير المتجر',
                ],
                'description' => [
                    'en' => 'Operational manager responsible for day-to-day store administration.',
                    'ar' => 'المدير التشغيلي المسؤول عن إدارة العمليات اليومية في المتجر.',
                ],
            ],
            [
                'model' => 'actor',
                'slug' => 'cashier',
                'active' => true,
                'name' => [
                    'en' => 'Cashier',
                    'ar' => 'أمين الصندوق',
                ],
                'description' => [
                    'en' => 'Point-of-sale operator handling transactions and billing.',
                    'ar' => 'مشغل نقطة البيع ومعالجة الفواتير والتحصيل.',
                ],
            ],
            [
                'model' => 'actor',
                'slug' => 'owner',
                'active' => true,
                'name' => [
                    'en' => 'Entity Owner',
                    'ar' => 'مالك الجهة',
                ],
                'description' => [
                    'en' => 'Primary owner holding full governance authority over an entity context.',
                    'ar' => 'المالك الرئيسي وصاحب الصلاحية الكاملة على سياق الجهة.',
                ],
            ],
            [
                'model' => 'actor',
                'slug' => 'employee',
                'active' => true,
                'name' => [
                    'en' => 'Employee',
                    'ar' => 'موظف',
                ],
                'description' => [
                    'en' => 'Staff member acting on behalf of an entity within an assigned operational context.',
                    'ar' => 'موظف يعمل ضمن سياق تشغيلي محدد لجهة داخل المنظومة.',
                ],
            ],
            [
                'model' => 'actor',
                'slug' => 'member',
                'active' => true,
                'name' => [
                    'en' => 'Member',
                    'ar' => 'عضو',
                ],
                'description' => [
                    'en' => 'General member affiliated with an organization or entity context.',
                    'ar' => 'عضو عام منتسب إلى منظمة أو جهة داخل المنظومة.',
                ],
            ],

            // --- Employment Types --------------------------------------------
            [
                'model' => 'employment',
                'slug' => 'full_time',
                'active' => true,
                'name' => [
                    'en' => 'Full-Time',
                    'ar' => 'دوام كامل',
                ],
                'description' => [
                    'en' => 'Permanent or standard full-time employment arrangement.',
                    'ar' => 'توظيف رسمي بنظام الدوام الكامل.',
                ],
            ],
            [
                'model' => 'employment',
                'slug' => 'part_time',
                'active' => true,
                'name' => [
                    'en' => 'Part-Time',
                    'ar' => 'دوام جزئي',
                ],
                'description' => [
                    'en' => 'Reduced-hours employment arrangement.',
                    'ar' => 'توظيف بنظام ساعات عمل جزئية.',
                ],
            ],
            [
                'model' => 'employment',
                'slug' => 'contract',
                'active' => true,
                'name' => [
                    'en' => 'Contract',
                    'ar' => 'تعاقد مؤقت',
                ],
                'description' => [
                    'en' => 'Fixed-term or project-based contractual engagement.',
                    'ar' => 'تعاقد لفترة محددة أو على أساس المشروع.',
                ],
            ],
            [
                'model' => 'employment',
                'slug' => 'intern',
                'active' => true,
                'name' => [
                    'en' => 'Internship',
                    'ar' => 'تدريب',
                ],
                'description' => [
                    'en' => 'Supervised training or internship placement.',
                    'ar' => 'فترة تدريب عملي أو تطوع إشرافي.',
                ],
            ],

            // --- Credential Types --------------------------------------------
            [
                'model' => 'credential',
                'slug' => 'password',
                'active' => true,
                'name' => [
                    'en' => 'Password',
                    'ar' => 'كلمة مرور',
                ],
                'description' => [
                    'en' => 'Hashed secret passphrase for primary user authentication.',
                    'ar' => 'عبارة سرية مشفرة تستخدم كوسيلة مصادقة أساسية للمستخدم.',
                ],
            ],
            [
                'model' => 'credential',
                'slug' => 'passkey',
                'active' => true,
                'name' => [
                    'en' => 'Passkey / Biometric',
                    'ar' => 'مفتاح مرور بيومتري',
                ],
                'description' => [
                    'en' => 'FIDO2 / WebAuthn cryptographic key pair for passwordless sign-in.',
                    'ar' => 'زوج مفاتيح تشفير وفق بروتوكول FIDO2 للدخول دون كلمة مرور.',
                ],
            ],
            [
                'model' => 'credential',
                'slug' => 'magic_link',
                'active' => true,
                'name' => [
                    'en' => 'Magic Link',
                    'ar' => 'رابط دخول سحري',
                ],
                'description' => [
                    'en' => 'Time-limited signed token delivered via email or SMS for one-click access.',
                    'ar' => 'رمز موقع مؤقت يرسل عبر البريد أو الرسائل للدخول بنقرة واحدة.',
                ],
            ],
            [
                'model' => 'credential',
                'slug' => 'oauth_google',
                'active' => true,
                'name' => [
                    'en' => 'Google OAuth',
                    'ar' => 'تسجيل دخول عبر جوجل',
                ],
                'description' => [
                    'en' => 'Third-party federated identity provider through Google Sign-In.',
                    'ar' => 'مزود هوية خارجي موثوق عبر حساب جوجل.',
                ],
            ],
            [
                'model' => 'credential',
                'slug' => 'api_token',
                'active' => true,
                'name' => [
                    'en' => 'Personal API Token',
                    'ar' => 'رمز وصول API شخصي',
                ],
                'description' => [
                    'en' => 'Bearer token for programmatic service-to-service or developer access.',
                    'ar' => 'رمز وصول مخصص لتكامل الأنظمة والخدمات البرمجية.',
                ],
            ],
        ];
    }
}
