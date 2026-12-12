---
source_pdf: quick-reference.md, MASTER-REFERENCE.md#ch43, MASTER-REFERENCE.md#ch45
part: all
keywords: quick reference, cheat sheet, commands, glossary
---

# مرجع سريع (Quick Reference)

#dashboard #laravel

## Status Codes → [[HTTP and the Web]]
| Code | المعنى | Code | المعنى |
|---|---|---|---|
| 200 | OK | 403 | ممنوع (Policy) |
| 201 | Created | 404 | غير موجود |
| 204 | No Content | 419 | CSRF / الجلسة انتهت |
| 302 | Redirect | 422 | Validation (API) |
| 401 | غير مصادق (API) | 429 | Rate limit |
| | | 500 | خطأ سيرفر |

## أوامر البيئة → [[Composer and Git]] · [[Laravel Environment and Lifecycle]]
```powershell
php -v ; where.exe php ; php --ini ; php -m
composer install
php artisan about
php artisan route:list --path=students
php artisan migrate:status
php artisan tinker
php artisan storage:link
php artisan optimize:clear
php -l app/Http/Controllers/StudentController.php
```
> ☠️ `migrate:fresh` يحذف **كل** الجداول. لا تشغّله على بياناتك → [[Migrations]]

## Routes → [[Routing]]
```php
Route::middleware('auth')->group(fn () => Route::resource('students', StudentController::class));
Route::middleware(['auth:sanctum'])->group(fn () => Route::apiResource('students', Api\StudentController::class));
```
`index · create · store · show · edit · update · destroy`

## Blade → [[Blade]]
```blade
{{ $x }}  @csrf  @method('PUT')  old('name')  @error('name') {{ $message }} @enderror
@can('update', $student) ... @endcan   {{ $students->links() }}   @vite([...])
```

## Validation → [[Validation and Form Requests]]
```php
'email' => ['required', 'email', Rule::unique('students', 'email')->ignore($student->id)],
'stage' => ['required', Rule::in(['First','Second','Third','Fourth'])],
'image' => ['nullable', 'image', 'max:2048'],
```

## Eloquent → [[Eloquent Models]] · [[Eloquent Relationships]] · [[Eager Loading and Performance]]
```php
Student::find(1);  Student::findOrFail(1);
Student::with(['user','card'])->paginate(5);   $student->load('books');
Student::withCount('books');
$student->courses()->sync([1, 2]);   // ⚠️ يغيّر الروابط
```

## Query Builder → [[Query Builder and Transactions]]
```php
DB::table('students')->whereIn('stage', [...])->whereBetween('age', [18, 25])->get();
->select('stage', DB::raw('COUNT(*) as total'))->groupBy('stage')->having('total', '>', 1)
(clone $base)->count();
DB::transaction(fn () => ...);   // COMMIT أو ROLLBACK
```
| `WHERE` | قبل التجميع | `HAVING` | بعد التجميع |
|---|---|---|---|

## Files → [[File Storage]]
```php
$path = $request->file('image')->store('students', 'public');
Storage::disk('public')->delete($student->image);
asset('storage/' . $student->image);
```

## Authorization → [[Policies and Gates]] · [[Policy before]]
```php
return $user->id === $student->user_id;               // Policy
$this->authorize('update', $student);                 // 403 عند الرفض
Gate::forUser($user)->allows('update', $student);     // bool
```
| `before()` | `true` سماح | `false` رفض | `null` كمّل |
|---|---|---|---|

## API وSanctum → [[REST API and Resources]] · [[Sanctum]]
```php
$user->createToken('postman')->plainTextToken;
return StudentResource::collection(Student::where('user_id', $request->user()->id)->paginate(10));
```
**Headers:** `Accept: application/json` · `Authorization: Bearer <token>`

## Services → [[Service Container and DI]] · [[Cache and Rate Limiting]]
```php
$this->app->bind(I::class, Impl::class);      // register()
$this->app->singleton(I::class, Impl::class);
Cache::remember('key', 300, fn () => ...);  Cache::forget('key');
```

## Async → [[Jobs and Queues]] · [[Scheduling and Commands]]
```bash
php artisan queue:work ; php artisan queue:failed ; php artisan queue:restart
php artisan schedule:list ; php artisan schedule:work
```

## Production → [[Deployment]]
```bash
npm run build ; php artisan optimize ; php artisan migrate --force
```
`APP_DEBUG=false` · `config()` مو `env()` بالكود

## دليل تشخيص → [[Error Handling and Debugging]]
| العرض | افحص |
|---|---|
| 404 | Route و Binding و ID |
| 403 | Policy و Ability و `user_id` |
| 419 | `@csrf` |
| Parse error | السطر السابق، حروف مخفية، `php -l` |
| `authorize` unknown | Trait `AuthorizesRequests` |
| صورة ما تظهر | `storage:link` |
| API يرجع HTML login | `Accept: application/json` + التوكن |

## معجم مختصر (من الفصل 45)
| المصطلح | المعنى |
|---|---|
| Framework | إطار ينظم بناء التطبيق |
| Middleware | طبقة تفحص الطلب |
| ORM | تحويل صفوف DB لـ Objects |
| Pivot | جدول وسيط لعلاقة Many-to-Many |
| Eager Loading | تحميل العلاقات مقدماً ضد N+1 |
| Trait | Methods قابلة لإعادة الاستخدام داخل Classes |
| Interface/Contract | تعهّد بوجود Methods |
| Dependency Injection | تمرير التبعيات بدل إنشائها |
| API Resource | تحديد شكل JSON |
| Factory/Seeder | بيانات اختبار / بيانات أولية |

**التوثيق الرسمي:** https://laravel.com/docs/12.x

## Must-know Patterns
| النمط | الملاحظة |
|---|---|
| authorize → validate → save → redirect | [[Policies and Gates]] |
| `user_id` من `$request->user()->id` | [[Authentication]] |
| `with()` قبل · `load()` بعد | [[Eager Loading and Performance]] |
| blocked قبل admin بـ `before()` | [[Policy before]] |
| خزّن جديد → DB → احذف قديم | [[File Storage]] |
| `Accept: application/json` بالـ API | [[Sanctum]] |
| جدول كامل للأزواج | [[Confusing Pairs]] |
| الفخاخ المتكررة | [[Exam Traps]] |
