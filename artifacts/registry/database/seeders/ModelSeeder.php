<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Registry\Database\Seeders;

use Heritage\Database\Seeder;
use Ugarit\Artifacts\Registry\Models\Artifact;
use Ugarit\Artifacts\Registry\Models\Model;

/**
 * Class ModelSeeder
 *
 * Seeds the canonical system models representing active Eloquent entities
 * grouped by their parent modular artifact in the Ugarit architecture.
 */
class ModelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        foreach ($this->records() as $record) {
            $artifact = Artifact::query()->where('slug', $record['artifact_slug'])->first();

            if (! $artifact) {
                continue;
            }

            $model = Model::query()->firstOrNew([
                'artifact_id' => $artifact->id,
                'name'        => $record['name'],
            ]);

            $model->fill([
                'artifact_id' => $artifact->id,
                'name'        => $record['name'],
                'class_path'  => $record['class_path'],
                'is_active'   => $record['is_active'],
            ]);

            $model->setTranslation('display_name', $record['display_name']);
            $model->setTranslation('description', $record['description']);

            $model->save();
        }
    }

    /**
     * The canonical real entity models mapped to their respective artifacts.
     *
     * @return array<int, array<string, mixed>>
     */
    public function records(): array
    {
        return [
            // Registry Models
            [
                'artifact_slug' => 'registry',
                'name'          => 'Artifact',
                'class_path'    => 'Ugarit\\Artifacts\\Registry\\Models\\Artifact',
                'is_active'     => true,
                'display_name'  => [
                    'en'    => 'Software Artifact',
                    'ar'    => 'المصنوعة البرمجية',
                    'ar-PS' => 'المصنوعة البرمجية',
                ],
                'description'   => [
                    'en'    => 'Architectural metadata entity representing an autonomous domain artifact in the Ugarit ecosystem.',
                    'ar'    => 'كيان السجل المعماري الذي يمثل مصنوعة برمجية مستقلة داخل بيئة أوغاريت.',
                    'ar-PS' => 'كيان السجل المعماري الذي يمثل مصنوعة برمجية مستقلة داخل بيئة أوغاريت.',
                ],
            ],
            [
                'artifact_slug' => 'registry',
                'name'          => 'Model',
                'class_path'    => 'Ugarit\\Artifacts\\Registry\\Models\\Model',
                'is_active'     => true,
                'display_name'  => [
                    'en'    => 'Domain Model',
                    'ar'    => 'النموذج البرمجي',
                    'ar-PS' => 'النموذج البرمجي',
                ],
                'description'   => [
                    'en'    => 'Registry entry tracking Eloquent domain entities, morph maps, and system-level relationships.',
                    'ar'    => 'سجل تتبع نماذج الكيانات البرمجية وخرائط العلاقات الهيكلية في النظام.',
                    'ar-PS' => 'سجل تتبع نماذج الكيانات البرمجية وخرائط العلاقات الهيكلية في النظام.',
                ],
            ],

            // i18n Models
            [
                'artifact_slug' => 'i18n',
                'name'          => 'Language',
                'class_path'    => 'Ugarit\\Artifacts\\I18n\\Models\\Language',
                'is_active'     => true,
                'display_name'  => [
                    'en'    => 'Language',
                    'ar'    => 'اللغة',
                    'ar-PS' => 'اللغة',
                ],
                'description'   => [
                    'en'    => 'Global language catalog defining ISO 639 codes, directionality, and native naming.',
                    'ar'    => 'فهرس اللغات المعتمدة ورموز ISO القياسية واتجاه النص والتسمية الأصلية.',
                    'ar-PS' => 'فهرس اللغات المعتمدة ورموز ISO القياسية واتجاه النص والتسمية الأصلية.',
                ],
            ],
            [
                'artifact_slug' => 'i18n',
                'name'          => 'Locale',
                'class_path'    => 'Ugarit\\Artifacts\\I18n\\Models\\Locale',
                'is_active'     => true,
                'display_name'  => [
                    'en'    => 'Locale',
                    'ar'    => 'الإعداد الإقليمي',
                    'ar-PS' => 'الإعداد الإقليمي',
                ],
                'description'   => [
                    'en'    => 'Regional locale mapping combining language and country with default status.',
                    'ar'    => 'تعريف الإعداد الإقليمي الرابط بين اللغة والدولة وتحديد الحالة الافتراضية والتفعيل.',
                    'ar-PS' => 'تعريف الإعداد الإقليمي الرابط بين اللغة والدولة وتحديد الحالة الافتراضية والتفعيل.',
                ],
            ],

            // Identity Models
            [
                'artifact_slug' => 'identity',
                'name'          => 'User',
                'class_path'    => 'Ugarit\\Artifacts\\Identity\\Models\\User',
                'is_active'     => true,
                'display_name'  => [
                    'en'    => 'User Account',
                    'ar'    => 'حساب المستخدم',
                    'ar-PS' => 'حساب المستخدم',
                ],
                'description'   => [
                    'en'    => 'Canonical user account entity managing authentication credentials, security profile, and roles.',
                    'ar'    => 'كيان حساب المستخدم الكنسي لإدارة بيانات الاعتماد والأمان والصلاحيات والملف الشخصي.',
                    'ar-PS' => 'كيان حساب المستخدم الكنسي لإدارة بيانات الاعتماد والأمان والصلاحيات والملف الشخصي.',
                ],
            ],

            // Geography Models
            [
                'artifact_slug' => 'geography',
                'name'          => 'Country',
                'class_path'    => 'Ugarit\\Artifacts\\Geography\\Models\\Country',
                'is_active'     => true,
                'display_name'  => [
                    'en'    => 'Country',
                    'ar'    => 'الدولة',
                    'ar-PS' => 'الدولة',
                ],
                'description'   => [
                    'en'    => 'Sovereign nation entity with ISO-3166 codes, dialing prefixes, and flags.',
                    'ar'    => 'كيان الدولة السيادية مع رموز ISO-3166 ومفاتيح الاتصال والأعلام.',
                    'ar-PS' => 'كيان الدولة السيادية مع رموز ISO-3166 ومفاتيح الاتصال والأعلام.',
                ],
            ],
            [
                'artifact_slug' => 'geography',
                'name'          => 'Governorate',
                'class_path'    => 'Ugarit\\Artifacts\\Geography\\Models\\Governorate',
                'is_active'     => true,
                'display_name'  => [
                    'en'    => 'Governorate',
                    'ar'    => 'المحافظة / الإقليم',
                    'ar-PS' => 'المحافظة / الإقليم',
                ],
                'description'   => [
                    'en'    => 'Primary sub-national administrative divisions, governorates, and provinces.',
                    'ar'    => 'التقسيمات الإدارية الفرعية الأولى، المحافظات، الولايات، والمناطق الإقليمية.',
                    'ar-PS' => 'التقسيمات الإدارية الفرعية الأولى، المحافظات، الولايات، والمناطق الإقليمية.',
                ],
            ],
            [
                'artifact_slug' => 'geography',
                'name'          => 'City',
                'class_path'    => 'Ugarit\\Artifacts\\Geography\\Models\\City',
                'is_active'     => true,
                'display_name'  => [
                    'en'    => 'City',
                    'ar'    => 'المدينة',
                    'ar-PS' => 'المدينة',
                ],
                'description'   => [
                    'en'    => 'Urban municipality or town within a governorate or country.',
                    'ar'    => 'المراكز الحضرية والبلديات والمدن التابعة للمحافظة أو الدولة.',
                    'ar-PS' => 'المراكز الحضرية والبلديات والمدن التابعة للمحافظة أو الدولة.',
                ],
            ],
            [
                'artifact_slug' => 'geography',
                'name'          => 'District',
                'class_path'    => 'Ugarit\\Artifacts\\Geography\\Models\\District',
                'is_active'     => true,
                'display_name'  => [
                    'en'    => 'District',
                    'ar'    => 'الحي السكني',
                    'ar-PS' => 'الحي السكني',
                ],
                'description'   => [
                    'en'    => 'Municipal district, quarter, or localized neighborhood zone.',
                    'ar'    => 'الأحياء السكنية والقطاعات البلدية المحددة داخل المدينة.',
                    'ar-PS' => 'الأحياء السكنية والقطاعات البلدية المحددة داخل المدينة.',
                ],
            ],
            [
                'artifact_slug' => 'geography',
                'name'          => 'Location',
                'class_path'    => 'Ugarit\\Artifacts\\Geography\\Models\\Location',
                'is_active'     => true,
                'display_name'  => [
                    'en'    => 'Geographic Location',
                    'ar'    => 'الموقع الجغرافي',
                    'ar-PS' => 'الموقع الجغرافي',
                ],
                'description'   => [
                    'en'    => 'Geospatial coordinates, latitude/longitude points, and address spatial references.',
                    'ar'    => 'إحداثيات جغرافية دقيقة (خطوط الطول والعرض) والعناوين المكانية.',
                    'ar-PS' => 'إحداثيات جغرافية دقيقة (خطوط الطول والعرض) والعناوين المكانية.',
                ],
            ],

            // Company Models
            [
                'artifact_slug' => 'company',
                'name'          => 'Branch',
                'class_path'    => 'Ugarit\\Artifacts\\Company\\Models\\Branch',
                'is_active'     => true,
                'display_name'  => [
                    'en'    => 'Corporate Branch',
                    'ar'    => 'فرع المنشأة',
                    'ar-PS' => 'فرع المنشأة',
                ],
                'description'   => [
                    'en'    => 'Commercial operational branch, facility, or localized office of the organization.',
                    'ar'    => 'فرع تشغيلي أو تجاري، مركز خدمة، أو مكتب ميداني للمنشأة.',
                    'ar-PS' => 'فرع تشغيلي أو تجاري، مركز خدمة، أو مكتب ميداني للمنشأة.',
                ],
            ],
            [
                'artifact_slug' => 'company',
                'name'          => 'Department',
                'class_path'    => 'Ugarit\\Artifacts\\Company\\Models\\Department',
                'is_active'     => true,
                'display_name'  => [
                    'en'    => 'Department',
                    'ar'    => 'القسم الإداري',
                    'ar-PS' => 'القسم الإداري',
                ],
                'description'   => [
                    'en'    => 'Functional organizational department or administrative division.',
                    'ar'    => 'قسم إداري أو وحدة وظيفية تنظيمية داخل هيكل المنشأة.',
                    'ar-PS' => 'قسم إداري أو وحدة وظيفية تنظيمية داخل هيكل المنشأة.',
                ],
            ],

            // Taxonomy Models
            [
                'artifact_slug' => 'taxonomy',
                'name'          => 'Classification',
                'class_path'    => 'Ugarit\\Artifacts\\Taxonomy\\Models\\Classification',
                'is_active'     => true,
                'display_name'  => [
                    'en'    => 'Classification',
                    'ar'    => 'التصنيف الأساسي',
                    'ar-PS' => 'التصنيف الأساسي',
                ],
                'description'   => [
                    'en'    => 'Primary multi-domain categorization taxonomy for business entities.',
                    'ar'    => 'التصنيف الأساسي المعتمد لتبويب مختلف الكيانات والأنشطة.',
                    'ar-PS' => 'التصنيف الأساسي المعتمد لتبويب مختلف الكيانات والأنشطة.',
                ],
            ],
            [
                'artifact_slug' => 'taxonomy',
                'name'          => 'Type',
                'class_path'    => 'Ugarit\\Artifacts\\Taxonomy\\Models\\Type',
                'is_active'     => true,
                'display_name'  => [
                    'en'    => 'Entity Type',
                    'ar'    => 'النوع / الصنف',
                    'ar-PS' => 'النوع / الصنف',
                ],
                'description'   => [
                    'en'    => 'Categorical typing entity determining operational behavior and metadata schema.',
                    'ar'    => 'تحديد نوع وصنف الكيان لتوجيه الخصائص والعمليات المرتبطة به.',
                    'ar-PS' => 'تحديد نوع وصنف الكيان لتوجيه الخصائص والعمليات المرتبطة به.',
                ],
            ],
            [
                'artifact_slug' => 'taxonomy',
                'name'          => 'Group',
                'class_path'    => 'Ugarit\\Artifacts\\Taxonomy\\Models\\Group',
                'is_active'     => true,
                'display_name'  => [
                    'en'    => 'Taxonomy Group',
                    'ar'    => 'مجموعة التصنيف',
                    'ar-PS' => 'مجموعة التصنيف',
                ],
                'description'   => [
                    'en'    => 'Logical grouping container clustering related categories and classifications.',
                    'ar'    => 'حاوية تجميع منطقية تجمع التصنيفات والأنواع المترابطة معاً.',
                    'ar-PS' => 'حاوية تجميع منطقية تجمع التصنيفات والأنواع المترابطة معاً.',
                ],
            ],
            [
                'artifact_slug' => 'taxonomy',
                'name'          => 'Behavior',
                'class_path'    => 'Ugarit\\Artifacts\\Taxonomy\\Models\\Behavior',
                'is_active'     => true,
                'display_name'  => [
                    'en'    => 'Behavior Trait',
                    'ar'    => 'سمة السلوك',
                    'ar-PS' => 'سمة السلوك',
                ],
                'description'   => [
                    'en'    => 'Dynamic behavioral flag indicating workflow constraints, permissions, or system traits.',
                    'ar'    => 'سمة سلوك برمجية تحدد مسارات العمل والضوابط التلقائية للنظام.',
                    'ar-PS' => 'سمة سلوك برمجية تحدد مسارات العمل والضوابط التلقائية للنظام.',
                ],
            ],

            // Library Models
            [
                'artifact_slug' => 'library',
                'name'          => 'Book',
                'class_path'    => 'Ugarit\\Artifacts\\Library\\Models\\Book',
                'is_active'     => true,
                'display_name'  => [
                    'en'    => 'Book',
                    'ar'    => 'الكتاب',
                    'ar-PS' => 'الكتاب',
                ],
                'description'   => [
                    'en'    => 'Cataloged publication, manuscript, or digital book volume.',
                    'ar'    => 'المؤلف أو المصنف المطبوع أو الرقمي المفهرس في المكتبة.',
                    'ar-PS' => 'المؤلف أو المصنف المطبوع أو الرقمي المفهرس في المكتبة.',
                ],
            ],
            [
                'artifact_slug' => 'library',
                'name'          => 'Author',
                'class_path'    => 'Ugarit\\Artifacts\\Library\\Models\\Author',
                'is_active'     => true,
                'display_name'  => [
                    'en'    => 'Author',
                    'ar'    => 'المؤلف / الكاتب',
                    'ar-PS' => 'المؤلف / الكاتب',
                ],
                'description'   => [
                    'en'    => 'Intellectual creator, author, editor, or scholar profile.',
                    'ar'    => 'المؤلف أو الباحث أو الكاتب صاحب النتاج الفكري والأدبي.',
                    'ar-PS' => 'المؤلف أو الباحث أو الكاتب صاحب النتاج الفكري والأدبي.',
                ],
            ],
            [
                'artifact_slug' => 'library',
                'name'          => 'Genre',
                'class_path'    => 'Ugarit\\Artifacts\\Library\\Models\\Genre',
                'is_active'     => true,
                'display_name'  => [
                    'en'    => 'Literary Genre',
                    'ar'    => 'الجنس الأدبي / التخصص',
                    'ar-PS' => 'الجنس الأدبي / التخصص',
                ],
                'description'   => [
                    'en'    => 'Disciplinary subject, literary genre, or thematic categorization of library works.',
                    'ar'    => 'التخصص العلمي أو الجنس الأدبي أو التصنيف الموضوعي لأوعية المعلومات.',
                    'ar-PS' => 'التخصص العلمي أو الجنس الأدبي أو التصنيف الموضوعي لأوعية المعلومات.',
                ],
            ],
        ];
    }
}
