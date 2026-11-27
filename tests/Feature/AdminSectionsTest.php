<?php

use App\Models\Admin;
use App\Models\Category;
use App\Models\CategoryFilm;
use App\Models\Country;
use App\Models\Film;
use App\Models\Gender;
use App\Models\Rating;
use App\Models\Review;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

test('guest visiting any admin section page is redirected to login', function (string $uri) {
    $this->get($uri)
        ->assertRedirect(route('admin.login'));
})->with([
    '/admin/films',
    '/admin/categories',
    '/admin/countries',
    '/admin/genders',
    '/admin/users',
    '/admin/reviews',
    '/admin/ratings',
]);

test('database seeder populates realistic data and all seven section pages render cleanly', function () {
    $admin = Admin::where('email', 'admin@kinotower.loc')->firstOrFail();

    expect(Film::count())->toBe(15)
        ->and(User::count())->toBe(18)
        ->and(Review::count())->toBe(35)
        ->and(Review::where('is_approved', true)->count())->toBeGreaterThan(0)
        ->and(Review::where('is_approved', false)->count())->toBeGreaterThan(0)
        ->and(Rating::count())->toBe(50)
        ->and(Category::count())->toBe(19)
        ->and(Country::count())->toBe(13)
        ->and(Gender::count())->toBe(2);

    $films = Film::withCount('categories')->get();
    foreach ($films as $seededFilm) {
        expect($seededFilm->categories_count)->toBeGreaterThanOrEqual(2)
            ->and($seededFilm->categories_count)->toBeLessThanOrEqual(3)
            ->and(file_exists(public_path(ltrim((string) $seededFilm->link_img, '/'))))->toBeTrue();
    }

    $interstellar = Film::where('name', 'Интерстеллар')->firstOrFail();
    $interstellarAvg = number_format((float) $interstellar->ratings()->avg('ball'), 1);

    $this->actingAs($admin, 'admin')
        ->get(route('admin.films.index'))
        ->assertStatus(200)
        ->assertSee('Брат');

    $this->actingAs($admin, 'admin')
        ->get(route('admin.films.index', ['page' => 2]))
        ->assertStatus(200)
        ->assertSee('Интерстеллар')
        ->assertSee('src="/images/posters/interstellar.svg"', false)
        ->assertSee('https://www.kinopoisk.ru/film/258687/', false)
        ->assertSee('https://www.youtube.com/watch?v=zSWdZVtXT7E', false)
        ->assertSee($interstellarAvg)
        ->assertSee('(' . $interstellar->ratings()->count() . ')')
        ->assertSee((string) $interstellar->reviews()->count());

    $this->actingAs($admin, 'admin')
        ->get(route('admin.categories.index'))
        ->assertStatus(200)
        ->assertSee('Криминал')
        ->assertSee('Биография')
        ->assertSee('—');

    $this->actingAs($admin, 'admin')
        ->get(route('admin.categories.index', ['page' => 2]))
        ->assertStatus(200)
        ->assertSee('Боевик')
        ->assertSee('Супергероика');

    $this->actingAs($admin, 'admin')
        ->get(route('admin.countries.index'))
        ->assertStatus(200)
        ->assertSee('Казахстан')
        ->assertSee('Россия');

    $this->actingAs($admin, 'admin')
        ->get(route('admin.genders.index'))
        ->assertStatus(200)
        ->assertSee('Мужской')
        ->assertSee('Женский');

    $this->actingAs($admin, 'admin')
        ->get(route('admin.users.index'))
        ->assertStatus(200)
        ->assertSee('Алихан Нурланов')
        ->assertSee('alikhan.nurlanov@example.kz');

    $this->actingAs($admin, 'admin')
        ->get(route('admin.reviews.index'))
        ->assertStatus(200)
        ->assertSee('Одобрен')
        ->assertSee('На модерации');

    $this->actingAs($admin, 'admin')
        ->get(route('admin.ratings.index'))
        ->assertStatus(200)
        ->assertSee('/ 10');
});

test('empty sections display empty state message when tables have no records', function () {
    $admin = Admin::where('email', 'admin@kinotower.loc')->firstOrFail();

    Rating::query()->delete();
    Review::query()->forceDelete();
    Film::query()->forceDelete();
    User::query()->forceDelete();

    foreach ([
        'admin.films.index',
        'admin.users.index',
        'admin.reviews.index',
        'admin.ratings.index',
    ] as $routeName) {
        $this->actingAs($admin, 'admin')
            ->get(route($routeName))
            ->assertStatus(200)
            ->assertSee('Записей пока нет');
    }
});

test('authenticated admin sees newly created films, users, reviews, and ratings records', function () {
    $admin = Admin::where('email', 'admin@kinotower.loc')->firstOrFail();
    $country = Country::where('name', 'Казахстан')->firstOrFail();
    $category = Category::where('name', 'Боевик')->firstOrFail();
    $gender = Gender::where('name', 'Мужской')->firstOrFail();

    $user = User::factory()->create([
        'fio' => 'Алихан Сериков',
        'email' => 'alikhan.serikov@example.com',
        'gender_id' => $gender->id,
    ]);

    $film = Film::create([
        'name' => 'Томирис',
        'country_id' => $country->id,
        'duration' => 156,
        'year_of_issue' => 2019,
        'age' => 16,
        'link_img' => 'https://example.com/tomiris.jpg',
        'link_kinopoisk' => 'https://www.kinopoisk.ru/film/111111/',
        'link_video' => 'https://example.com/tomiris.mp4',
    ]);

    CategoryFilm::create([
        'category_id' => $category->id,
        'film_id' => $film->id,
    ]);

    Review::create([
        'film_id' => $film->id,
        'user_id' => $user->id,
        'message' => 'Сильная историческая драма.',
        'is_approved' => 1,
    ]);

    Rating::create([
        'film_id' => $film->id,
        'user_id' => $user->id,
        'ball' => 9,
    ]);

    $this->actingAs($admin, 'admin')
        ->get(route('admin.films.index'))
        ->assertStatus(200)
        ->assertSee('Томирис')
        ->assertSee('Казахстан')
        ->assertSee('Боевик')
        ->assertSee('156 мин.')
        ->assertSee('2019')
        ->assertSee('16+');

    $this->actingAs($admin, 'admin')
        ->get(route('admin.users.index'))
        ->assertStatus(200)
        ->assertSee('Алихан Сериков')
        ->assertSee('alikhan.serikov@example.com')
        ->assertSee('Мужской');

    $this->actingAs($admin, 'admin')
        ->get(route('admin.reviews.index'))
        ->assertStatus(200)
        ->assertSee('Томирис')
        ->assertSee('Алихан Сериков')
        ->assertSee('Сильная историческая драма.')
        ->assertSee('Одобрен');

    $this->actingAs($admin, 'admin')
        ->get(route('admin.ratings.index'))
        ->assertStatus(200)
        ->assertSee('Томирис')
        ->assertSee('Алихан Сериков')
        ->assertSee('9 / 10');
});

test('dashboard links directly to section routes with no anchor links', function () {
    $admin = Admin::where('email', 'admin@kinotower.loc')->firstOrFail();

    $response = $this->actingAs($admin, 'admin')
        ->get(route('admin.dashboard'))
        ->assertStatus(200);

    foreach ([
        route('admin.films.index'),
        route('admin.categories.index'),
        route('admin.countries.index'),
        route('admin.genders.index'),
        route('admin.users.index'),
        route('admin.reviews.index'),
        route('admin.ratings.index'),
    ] as $url) {
        $response->assertSee($url, false);
    }

    $response->assertDontSee('href="#', false)
        ->assertDontSee('#categories-section', false)
        ->assertDontSee('#countries-section', false)
        ->assertDontSee('#stats-section', false);
});
