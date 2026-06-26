<div dir="rtl" align="right" style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">

# 📊 Vendora POS - نظام نقاط البيع متعدد المتاجر

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" />
  <img src="https://img.shields.io/badge/Filament-FDBA74?style=for-the-badge&logo=laravel&logoColor=black" />
  <img src="https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white" />
  <img src="https://img.shields.io/badge/Vue.js-35495E?style=for-the-badge&logo=vue.js&logoColor=4FC08D" />
  <img src="https://img.shields.io/badge/Tailwind-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white" />
</p>

---

## 💡 نظرة عامة على المشروع

**Vendora POS** هو نظام نقاط بيع (POS) متعدد المتاجر (Multi-tenant) مبني باستخدام أحدث التقنيات الحديثة. يوفر النظام حلولاً متكاملة لإدارة المبيعات، المخزون، المنتجات، والعملاء لكل متجر بشكل مستقل تماماً.

### المميزات الرئيسية
- ✅ **نظام SaaS متعدد المستأجرين** - كل متجر يمتلك قاعدة بيانات مستقلة
- ✅ **لوحة تحكم Filament** - واجهة إدارة حديثة وسهلة الاستخدام
- ✅ **نقطة بيع سريعة** - واجهة كاشير متجاوبة وسريعة
- ✅ **إدارة المخزون** - تتبع دقيق للمخزون والمنتجات
- ✅ **إدارة العملاء** - قاعدة بيانات للعملاء وتاريخ الشراء
- ✅ **تقارير وإحصائيات** - رسوم بيانية تفاعلية للمبيعات والأرباح

---

## 🏗️ البنية التقنية

### التقنيات المستخدمة
- **Backend:** Laravel 11.x
- **Admin Panel:** Filament 3.x
- **Frontend:** Vue.js + Livewire/Volt
- **Database:** MySQL
- **Multi-tenancy:** stancl/tenancy (Database per tenant)
- **Styling:** TailwindCSS

---

## 👥 أدوار المستخدمين والصلاحيات

يحتوي النظام على 3 مستويات من المستخدمين لضمان إدارة متكاملة وآمنة:

| 🛡️ الدور | 📧 البريد الإلكتروني | 🔑 كلمة المرور | 📝 الصلاحيات |
| :--- | :--- | :--- | :--- |
| **سوبر أدمن** | `superadmin@admin.com` | `password` | إدارة النظام المركزي، إنشاء/حذف المتاجر، إدارة الاشتراكات |
| **مدير المتجر** | `admin@admin.com` | `password` | إدارة المنتجات، المخزون، الموظفين، الإحصائيات والأرباح |
| **الكاشير** | `cashier@admin.com` | `password` | إنشاء الفواتير، إدارة نقطة البيع، إتمام عمليات الدفع |

---

## 🛒 دورة حياة عملية البيع

```mermaid
graph TD
    A([العميل يختار المنتجات]) --> B(الكاشير يضيف المنتجات للفاتورة)
    B --> C{هل العميل مسجل؟}
    C -->|نعم| D[اختيار العميل من القائمة]
    C -->|لا| E[إضافة عميل جديد - اختياري]
    D --> F[تطبيق الخصم إن وجد]
    E --> F
    F --> G(إتمام الدفع وطباعة الفاتورة)
    G --> H([تحديث المخزون والإحصائيات فوراً])
```

---

## 📈 الهيكل التوضيحي للبيانات

```mermaid
erDiagram
    TENANT ||--o{ ADMINISTRATEUR : يدير
    ADMINISTRATEUR ||--o{ CAISSIER : يعين
    CAISSIER ||--o{ VENTE : ينفذ
    VENTE }|--|{ PRODUIT : يحتوي
    PRODUIT }o--|| CATEGORIE : ينتمي_إلى
    VENTE }o--o| CLIENT : يشتري_من
```

---

## 🚀 خطوات التثبيت والتشغيل

### المتطلبات الأساسية
- **PHP:** 8.4 أو أحدث
- **MySQL:** 8.0 أو أحدث
- **Composer:** أحدث إصدار
- **Node.js & NPM:** أحدث إصدار
- **Git:** للتحكم في النسخ

### خطوات التثبيت

#### 1. استنساخ المشروع
```bash
git clone <repository-url>
cd Vendora
```

#### 2. تثبيت المكتبات
```bash
composer install
npm install
```

#### 3. إعداد ملف البيئة
```bash
cp .env.example .env
php artisan key:generate
```

#### 4. إعداد قاعدة البيانات
قم بتحرير ملف `.env` وتعديل إعدادات قاعدة البيانات:
```env
DB_DATABASE=vendora
DB_USERNAME=root
DB_PASSWORD=your_password
```

#### 5. تشغيل الترحيلات والبيانات الأولية
```bash
php artisan migrate --path=database/migrations/tenant --seed
php artisan filament:assets
php artisan livewire:publish --assets
```

#### 6. إنشاء رابط التخزين
```bash
php artisan storage:link
```

#### 7. بناء الأصول الأمامية
```bash
npm run dev          # للتطوير
npm run build        # للإنتاج
```

#### 8. تشغيل الخادم
```bash
php artisan serve
```

الآن يمكنك الوصول إلى المشروع عبر: `http://localhost:8000`

---

## 🎯 كيفية الدخول وتجربة النظام

1. **للوصول للوحة التحكم المركزية:**
   - استخدم حساب **Super Admin** (`superadmin@admin.com` / `password`)

2. **لإدارة متجر محدد:**
   - استخدم حساب **Administrateur** (`admin@admin.com` / `password`)
   - يمكنك إدارة المنتجات، المخزون، الموظفين، ورؤية الإحصائيات

3. **لنقطة البيع:**
   - استخدم حساب **Caissier** (`cashier@admin.com` / `password`)
   - افتح واجهة الكاشير السريعة لإصدار الفواتير

---

## 📚 الميزات المتقدمة

### إدارة المنتجات
- إضافة وتعديل وحذف المنتجات
- تصنيف المنتجات حسب الفئات
- إدارة الصور والمواصفات
- تتبع المخزون في الوقت الفعلي

### إدارة المبيعات
- إنشاء فواتير سريعة
- تطبيق الخصومات والعروض
- دعم طرق دفع متعددة
- طباعة الفواتير

### التقارير والإحصائيات
- رسوم بيانية تفاعلية للمبيعات
- تقارير الأرباح والخسائر
- تحليل أداء المنتجات
- تتبع أداء الموظفين

---

<br/>
<p align="center">
  <b>تم تطوير هذا المشروع باستخدام أحدث التقنيات لضمان الأداء العالي وسهولة الاستخدام 🚀</b>
</p>

</div>
