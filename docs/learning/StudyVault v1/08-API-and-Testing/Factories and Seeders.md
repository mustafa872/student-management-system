---
source_pdf: MASTER-REFERENCE.md#ch36
part: 36
keywords: factories, seeders, faker, states, test data
---

# Factories وSeeders وDatabase Tests (★★)

#api-testing #factories #concept

> **حالة الدراسة:** ⬜

## نظرة سريعة
| المصطلح | المعنى |
|---|---|
| **Factory** | وصفة لإنشاء بيانات اختبار وهمية قابلة للتكرار |
| **Seeder** | يملأ قاعدة **التطوير** ببيانات مبدئية |
| **Faker** / `fake()` | يولّد أسماء وإيميلات وهمية |
| **State** | نسخة معدّلة من الوصفة: `->blocked()` |
| `HasFactory` | Trait بالـ Model يضيف `::factory()` |

```bash
php artisan make:factory StudentFactory --model=Student
php artisan make:seeder StudentsSeeder
```

## Factory
```php
class StudentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name'    => fake()->name(),
            'email'   => fake()->unique()->safeEmail(),
            'age'     => fake()->numberBetween(6, 30),
            'stage'   => fake()->randomElement(['First', 'Second', 'Third', 'Fourth']),
        ];
    }

    public function fourth(): static
    {
        return $this->state(fn () => ['stage' => 'Fourth']);
    }
}
```

## الاستخدام
| الكود | النتيجة |
|---|---|
| `Student::factory()->create()` | طالب بالـ DB |
| `Student::factory()->make()` | طالب **بالذاكرة بس** (ما ينحفظ) |
| `Student::factory()->count(5)->create()` | 5 طلاب |
| `Student::factory()->for($user)->create()` | لمالك محدد (belongsTo) |
| `Student::factory()->has(Book::factory()->count(2))->create()` | مع كتابين (hasMany) |
| `Student::factory()->fourth()->create()` | باستخدام State |
| `->hasAttached(Course::factory()->count(3))` | مع 3 دورات (Pivot) |

## Seeder
```php
public function run(): void
{
    $user = User::factory()->create(['email' => 'demo@example.test']);
    Student::factory()->count(10)->for($user)->create();
}
```
```bash
php artisan db:seed --class=StudentsSeeder
```

> [!danger] على أي قاعدة؟
> `db:seed` يكتب على الاتصال الحالي. افحص `APP_ENV` و`DB_CONNECTION` قبل التشغيل.
> `migrate:fresh --seed` **يحذف كل الجداول أولاً**.

> [!warning] Faker مو كل الحالات
> البيانات العشوائية ما تغطي الـ Edge Cases. اكتب الحالات الحدّية صراحةً (عمر 0، اسم حرفين...).

## أنماط الأسئلة
| السيناريو | الجواب |
|---|---|
| طالب بدون حفظ | **`make()`** |
| طالب لمستخدم معيّن | **`for($user)`** |
| بيانات demo لقاعدة التطوير | **Seeder** |
| ليش ما نختبر على DB اليومية؟ | الاختبارات **تمسح وتكتب** بيانات |

## Related Notes
- [[Testing]] · [[Migrations]] · [[Eloquent Relationships]]
- تدريب: [[API and Testing Practice]]
