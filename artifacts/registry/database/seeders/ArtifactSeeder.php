<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Registry\Database\Seeders;

use Heritage\Database\Seeder;
use Ugarit\Artifacts\Registry\Models\Artifact;

/**
 * Class ArtifactSeeder
 *
 * Seeds the canonical system artifacts representing the core architecture and domains
 * installed in the Ugarit application.
 */
class ArtifactSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        foreach ($this->records() as $record) {
            $artifact = Artifact::query()->firstOrNew(['slug' => $record['slug']]);

            $artifact->fill([
                'slug'          => $record['slug'],
                'artifact_type' => $record['artifact_type'],
                'version'       => $record['version'],
                'is_enabled'    => $record['is_enabled'],
            ]);

            $artifact->setTranslation('name', $record['name']);
            $artifact->setTranslation('description', $record['description']);

            $artifact->save();
        }
    }

    /**
     * The canonical real artifacts registered across the Ugarit ecosystem.
     *
     * @return array<int, array<string, mixed>>
     */
    public function records(): array
    {
        return [
            [
                'slug'          => 'registry',
                'artifact_type' => 'core',
                'version'       => '1.00.00',
                'is_enabled'    => true,
                'name'          => [
                    'en'    => 'Architecture & Model Registry',
                    'ar'    => 'سجل المعمارية والنماذج البرمجية',
                    'ar-PS' => 'سجل المعمارية والنماذج البرمجية',
                ],
                'description'   => [
                    'en'    => 'System architecture metadata registry for all installed modular artifacts, models, and capabilities.',
                    'ar'    => 'السجل المرجعي المعماري لكافة المصنوعات البرمجية والنماذج والقدرات المثبتة في بنية النظام.',
                    'ar-PS' => 'السجل المرجعي المعماري لكافة المصنوعات البرمجية والنماذج والقدرات المثبتة في بنية النظام.',
                ],
            ],
            [
                'slug'          => 'i18n',
                'artifact_type' => 'core',
                'version'       => '1.00.00',
                'is_enabled'    => true,
                'name'          => [
                    'en'    => 'Internationalization & Localization',
                    'ar'    => 'التدويل والتعريب وإدارة اللغات',
                    'ar-PS' => 'التدويل والتعريب وإدارة اللغات',
                ],
                'description'   => [
                    'en'    => 'Dynamic entity translations, multilingual dictionaries, locale resolution, and bidirectional RTL/LTR layout management.',
                    'ar'    => 'ترجمة الكيانات الديناميكية، قواميس اللغات المتعددة، وتحديد اللغة النشطة ودعم الاتجاهين RTL و LTR.',
                    'ar-PS' => 'ترجمة الكيانات الديناميكية، قواميس اللغات المتعددة، وتحديد اللغة النشطة ودعم الاتجاهين RTL و LTR.',
                ],
            ],
            [
                'slug'          => 'identity',
                'artifact_type' => 'core',
                'version'       => '1.00.00',
                'is_enabled'    => true,
                'name'          => [
                    'en'    => 'Identity & Authentication',
                    'ar'    => 'الهوية والمصادقة وإدارة الحسابات',
                    'ar-PS' => 'الهوية والمصادقة وإدارة الحسابات',
                ],
                'description'   => [
                    'en'    => 'Security credentials, canonical user identity, authentication sessions, and access profiles.',
                    'ar'    => 'بيانات الأمان، هوية المستخدم الكنسية، جلسات المصادقة، وملفات التعريف والصلاحيات.',
                    'ar-PS' => 'بيانات الأمان، هوية المستخدم الكنسية، جلسات المصادقة، وملفات التعريف والصلاحيات.',
                ],
            ],
            [
                'slug'          => 'geography',
                'artifact_type' => 'domain',
                'version'       => '1.00.00',
                'is_enabled'    => true,
                'name'          => [
                    'en'    => 'Geography & Locations',
                    'ar'    => 'الجغرافيا والمواقع الإقليمية',
                    'ar-PS' => 'الجغرافيا والمواقع الإقليمية',
                ],
                'description'   => [
                    'en'    => 'Spatial hierarchy, sovereign countries, governorates, cities, municipal districts, and geolocation coordinates.',
                    'ar'    => 'التسلسل الهرمي المكاني، الدول، المحافظات، المدن، البلديات، والأحياء وإحداثيات الخرائط.',
                    'ar-PS' => 'التسلسل الهرمي المكاني، الدول، المحافظات، المدن، البلديات، والأحياء وإحداثيات الخرائط.',
                ],
            ],
            [
                'slug'          => 'company',
                'artifact_type' => 'domain',
                'version'       => '1.00.00',
                'is_enabled'    => true,
                'name'          => [
                    'en'    => 'Company & Organization',
                    'ar'    => 'الشركة والهيكل التنظيمي المؤسسي',
                    'ar-PS' => 'الشركة والهيكل التنظيمي المؤسسي',
                ],
                'description'   => [
                    'en'    => 'Enterprise organizational architecture, physical branches, departments, operations, and corporate units.',
                    'ar'    => 'الهيكل المؤسسي للمنشأة، الفروع الميدانية، الأقسام الإدارية، والوحدات التشغيلية.',
                    'ar-PS' => 'الهيكل المؤسسي للمنشأة، الفروع الميدانية، الأقسام الإدارية، والوحدات التشغيلية.',
                ],
            ],
            [
                'slug'          => 'taxonomy',
                'artifact_type' => 'domain',
                'version'       => '1.00.00',
                'is_enabled'    => true,
                'name'          => [
                    'en'    => 'Taxonomy & Classifications',
                    'ar'    => 'التصنيفات والتبويبات الشجرية',
                    'ar-PS' => 'التصنيفات والتبويبات الشجرية',
                ],
                'description'   => [
                    'en'    => 'Extensible categorization, behavioral traits, entity grouping, and hierarchical semantic vocabularies.',
                    'ar'    => 'منظومة التصنيف الشجري، سمات السلوك الوظيفية، التجميع، والمفردات الدلالية للكيانات.',
                    'ar-PS' => 'منظومة التصنيف الشجري، سمات السلوك الوظيفية، التجميع، والمفردات الدلالية للكيانات.',
                ],
            ],
            [
                'slug'          => 'library',
                'artifact_type' => 'domain',
                'version'       => '1.00.00',
                'is_enabled'    => true,
                'name'          => [
                    'en'    => 'Library & Publications',
                    'ar'    => 'المكتبة والمنشورات والمؤلفات',
                    'ar-PS' => 'المكتبة والمنشورات والمؤلفات',
                ],
                'description'   => [
                    'en'    => 'Digital repository for books, authors, literary genres, publications, and scholarly citations.',
                    'ar'    => 'المستودع الرقمي للكتب، المؤلفين، الأجناس الأدبية، المنشورات، والاستشهادات التوثيقية.',
                    'ar-PS' => 'المستودع الرقمي للكتب، المؤلفين، الأجناس الأدبية، المنشورات، والاستشهادات التوثيقية.',
                ],
            ],
        ];
    }
}
