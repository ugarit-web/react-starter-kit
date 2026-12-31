<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authorization\Database\Seeders;

use Heritage\Database\Seeder;
use Ugarit\Artifacts\Authorization\Models\Permission;

/**
 * Database seeder for canonical system permissions across all core artifacts.
 */
class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        foreach ($this->records() as $record) {
            $permission = Permission::firstOrNew([
                'name' => $record['name'],
            ]);

            $permission->artifact = $record['artifact'];
            $permission->resource = $record['resource'];
            $permission->action = $record['action'];

            $permission->setTranslation('display_name', $record['display_name']);
            $permission->setTranslation('description', $record['description']);

            $permission->save();
        }
    }

    /**
     * The canonical system permissions across artifacts.
     *
     * @return array<int, array<string, mixed>>
     */
    public function records(): array
    {
        return [
            // --- Taxonomy Artifact -------------------------------------------
            [
                'name' => 'taxonomy.type.view',
                'artifact' => 'taxonomy',
                'resource' => 'type',
                'action' => 'view',
                'display_name' => [
                    'en' => 'View Taxonomy Types',
                    'ar' => 'عرض تصنيفات التاكسونومي',
                ],
                'description' => [
                    'en' => 'Ability to browse and view taxonomy types and metadata.',
                    'ar' => 'صلاحية استعراض وقراءة أنواع وتصنيفات التاكسونومي.',
                ],
            ],
            [
                'name' => 'taxonomy.type.manage',
                'artifact' => 'taxonomy',
                'resource' => 'type',
                'action' => 'manage',
                'display_name' => [
                    'en' => 'Manage Taxonomy Types',
                    'ar' => 'إدارة تصنيفات التاكسونومي',
                ],
                'description' => [
                    'en' => 'Ability to create, edit, and toggle taxonomy types.',
                    'ar' => 'صلاحية إنشاء وتعديل وتفعيل تصنيفات التاكسونومي.',
                ],
            ],

            // --- Identity Artifact -------------------------------------------
            [
                'name' => 'identity.entity.view',
                'artifact' => 'identity',
                'resource' => 'entity',
                'action' => 'view',
                'display_name' => [
                    'en' => 'View Entities',
                    'ar' => 'عرض الكيانات',
                ],
                'description' => [
                    'en' => 'Ability to view entities and their profile summaries.',
                    'ar' => 'صلاحية استعراض الكيانات وملفاتها التعريفية.',
                ],
            ],
            [
                'name' => 'identity.entity.create',
                'artifact' => 'identity',
                'resource' => 'entity',
                'action' => 'create',
                'display_name' => [
                    'en' => 'Create Entities',
                    'ar' => 'إنشاء كيانات',
                ],
                'description' => [
                    'en' => 'Ability to register new human or commercial entities.',
                    'ar' => 'صلاحية تسجيل كيانات جديدة سواء كانت بشرية أو تجارية.',
                ],
            ],
            [
                'name' => 'identity.entity.update',
                'artifact' => 'identity',
                'resource' => 'entity',
                'action' => 'update',
                'display_name' => [
                    'en' => 'Update Entities',
                    'ar' => 'تعديل الكيانات',
                ],
                'description' => [
                    'en' => 'Ability to update entity metadata and operational status.',
                    'ar' => 'صلاحية تعديل بيانات الكيانات وحالتها التشغيلية.',
                ],
            ],
            [
                'name' => 'identity.entity.delete',
                'artifact' => 'identity',
                'resource' => 'entity',
                'action' => 'delete',
                'display_name' => [
                    'en' => 'Delete Entities',
                    'ar' => 'حذف الكيانات',
                ],
                'description' => [
                    'en' => 'Ability to soft-delete or remove entities from the system.',
                    'ar' => 'صلاحية حذف الكيانات من المنظومة.',
                ],
            ],
            [
                'name' => 'identity.user.manage',
                'artifact' => 'identity',
                'resource' => 'user',
                'action' => 'manage',
                'display_name' => [
                    'en' => 'Manage Users',
                    'ar' => 'إدارة المستخدمين',
                ],
                'description' => [
                    'en' => 'Ability to manage usernames, identities, and profiles.',
                    'ar' => 'صلاحية إدارة حسابات المستخدمين وأسمائهم وملفاتهم.',
                ],
            ],
            [
                'name' => 'identity.store.manage',
                'artifact' => 'identity',
                'resource' => 'store',
                'action' => 'manage',
                'display_name' => [
                    'en' => 'Manage Stores',
                    'ar' => 'إدارة المتاجر',
                ],
                'description' => [
                    'en' => 'Ability to configure store domains, currency, and commercial details.',
                    'ar' => 'صلاحية ضبط المتاجر ونطاقاتها والعملات والبيانات التجارية.',
                ],
            ],
            [
                'name' => 'identity.contact.manage',
                'artifact' => 'identity',
                'resource' => 'contact',
                'action' => 'manage',
                'display_name' => [
                    'en' => 'Manage Contacts',
                    'ar' => 'إدارة قنوات الاتصال',
                ],
                'description' => [
                    'en' => 'Ability to add, verify, and modify entity phone numbers and emails.',
                    'ar' => 'صلاحية إضافة وتعديل والتحقق من قنوات الاتصال من هواتف وإيميلات.',
                ],
            ],
            [
                'name' => 'identity.actor.view',
                'artifact' => 'identity',
                'resource' => 'actor',
                'action' => 'view',
                'display_name' => [
                    'en' => 'View Actors',
                    'ar' => 'عرض الفاعلين',
                ],
                'description' => [
                    'en' => 'Ability to view operational actor representations and contexts.',
                    'ar' => 'صلاحية استعراض الفاعلين وأدوارهم التشغيلية في النطاقات.',
                ],
            ],
            [
                'name' => 'identity.actor.manage',
                'artifact' => 'identity',
                'resource' => 'actor',
                'action' => 'manage',
                'display_name' => [
                    'en' => 'Manage Actors',
                    'ar' => 'إدارة الفاعلين',
                ],
                'description' => [
                    'en' => 'Ability to create, update, and manage actor personas and context links.',
                    'ar' => 'صلاحية إنشاء وتعديل وإدارة الفاعلين وربطهم بنطاقات العمل.',
                ],
            ],

            // --- Authentication Artifact --------------------------------------
            [
                'name' => 'authentication.password.manage',
                'artifact' => 'authentication',
                'resource' => 'password',
                'action' => 'manage',
                'display_name' => [
                    'en' => 'Manage Passwords',
                    'ar' => 'إدارة كلمات المرور',
                ],
                'description' => [
                    'en' => 'Ability to set, reset, and enforce password policies.',
                    'ar' => 'صلاحية تعيين وإعادة ضبط وتطبيق سياسات كلمات المرور.',
                ],
            ],
            [
                'name' => 'authentication.credential.manage',
                'artifact' => 'authentication',
                'resource' => 'credential',
                'action' => 'manage',
                'display_name' => [
                    'en' => 'Manage Credentials',
                    'ar' => 'إدارة بطاقات المصادقة',
                ],
                'description' => [
                    'en' => 'Ability to register and toggle user credentials and passkeys.',
                    'ar' => 'صلاحية تسجيل وتعطيل بطاقات المصادقة ومفاتيح المرور.',
                ],
            ],
            [
                'name' => 'authentication.token.manage',
                'artifact' => 'authentication',
                'resource' => 'token',
                'action' => 'manage',
                'display_name' => [
                    'en' => 'Manage API Tokens',
                    'ar' => 'إدارة رموز API',
                ],
                'description' => [
                    'en' => 'Ability to issue and revoke personal access tokens.',
                    'ar' => 'صلاحية إصدار وإلغاء رموز الوصول الشخصية.',
                ],
            ],
            [
                'name' => 'authentication.audit.view',
                'artifact' => 'authentication',
                'resource' => 'audit',
                'action' => 'view',
                'display_name' => [
                    'en' => 'View Login Audits',
                    'ar' => 'عرض سجلات تسجيل الدخول',
                ],
                'description' => [
                    'en' => 'Ability to view user authentication history and security logs.',
                    'ar' => 'صلاحية تتبع سجلات المصادقة ومحاولات الدخول الأمنية.',
                ],
            ],

            // --- Authorization Artifact --------------------------------------
            [
                'name' => 'authorization.role.view',
                'artifact' => 'authorization',
                'resource' => 'role',
                'action' => 'view',
                'display_name' => [
                    'en' => 'View Roles',
                    'ar' => 'عرض الأدوار',
                ],
                'description' => [
                    'en' => 'Ability to view available roles and their scope.',
                    'ar' => 'صلاحية استعراض الأدوار المتاحة ونطاقاتها.',
                ],
            ],
            [
                'name' => 'authorization.role.manage',
                'artifact' => 'authorization',
                'resource' => 'role',
                'action' => 'manage',
                'display_name' => [
                    'en' => 'Manage Roles',
                    'ar' => 'إدارة الأدوار',
                ],
                'description' => [
                    'en' => 'Ability to create, update, and manage system roles.',
                    'ar' => 'صلاحية إنشاء وتعديل وإدارة الأدوار والصلاحيات المنسوبة إليها.',
                ],
            ],
            [
                'name' => 'authorization.permission.view',
                'artifact' => 'authorization',
                'resource' => 'permission',
                'action' => 'view',
                'display_name' => [
                    'en' => 'View Permissions',
                    'ar' => 'عرض الصلاحيات',
                ],
                'description' => [
                    'en' => 'Ability to view permissions catalog across artifacts.',
                    'ar' => 'صلاحية استعراض قائمة الصلاحيات عبر مختلف الموديولات.',
                ],
            ],
            [
                'name' => 'authorization.permission.manage',
                'artifact' => 'authorization',
                'resource' => 'permission',
                'action' => 'manage',
                'display_name' => [
                    'en' => 'Manage Permissions',
                    'ar' => 'إدارة الصلاحيات',
                ],
                'description' => [
                    'en' => 'Ability to register and modify permissions metadata.',
                    'ar' => 'صلاحية تسجيل وتعديل بيانات الصلاحيات في النظام.',
                ],
            ],
            [
                'name' => 'authorization.assignment.manage',
                'artifact' => 'authorization',
                'resource' => 'assignment',
                'action' => 'manage',
                'display_name' => [
                    'en' => 'Manage Access Assignments',
                    'ar' => 'إدارة تعيين الصلاحيات',
                ],
                'description' => [
                    'en' => 'Ability to assign roles and grant/deny permission overrides to actors in contexts.',
                    'ar' => 'صلاحية تعيين الأدوار ومنح أو حجب الصلاحيات المباشرة للفاعلين في سياقاتهم.',
                ],
            ],
        ];
    }
}
